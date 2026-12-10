<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExternalApiService
{
    /**
     * Build an HTTP client using the system CA bundle when php.ini leaves curl.cainfo unset on Windows.
     */
    protected function client(int $timeout = 5)
    {
        $pending = Http::timeout($timeout);

        if (! ini_get('curl.cainfo') && ! ini_get('openssl.cafile')) {
            foreach ([
                'C:\\xampp\\apache\\bin\\curl-ca-bundle.crt',
                'C:\\xampp\\perl\\vendor\\lib\\Mozilla\\CA\\cacert.pem',
                'C:\\laragon\\etc\\ssl\\cacert.pem',
            ] as $caPath) {
                if (is_file($caPath)) {
                    $pending = $pending->withOptions(['verify' => $caPath]);
                    break;
                }
            }
        }

        return $pending;
    }

    /**
     * Fetch live operational weather context from Open-Meteo (free, no API key required).
     *
     * @return array<string, mixed>
     */
    public function getWeather(float $latitude, float $longitude): array
    {
        $baseUrl = rtrim((string) config('services.open_meteo.base_url', 'https://api.open-meteo.com/v1'), '/');

        try {
            $response = $this->client(5)->get("{$baseUrl}/forecast", [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'current' => 'temperature_2m,wind_speed_10m,weather_code',
            ]);

            if (! $response->successful()) {
                return [
                    'available' => false,
                    'message' => 'Weather data temporarily unavailable',
                ];
            }

            $current = $response->json('current');

            if (! is_array($current) || ! isset($current['temperature_2m'])) {
                return [
                    'available' => false,
                    'message' => 'Weather data temporarily unavailable',
                ];
            }

            $code = (int) ($current['weather_code'] ?? 0);

            return [
                'available' => true,
                'temperature_c' => (float) $current['temperature_2m'],
                'wind_speed_kmh' => (float) ($current['wind_speed_10m'] ?? 0),
                'weather_code' => $code,
                'condition' => $this->mapWeatherCode($code),
                'observed_at' => $current['time'] ?? null,
                'note' => 'Live operational weather context only — not a predictive delay claim.',
            ];
        } catch (\Throwable $e) {
            Log::warning('Open-Meteo weather fetch failed', ['error' => $e->getMessage()]);

            return [
                'available' => false,
                'message' => 'Weather data temporarily unavailable',
            ];
        }
    }

    /**
     * Geocode a city or port name using Nominatim OpenStreetMap API.
     *
     * @return array{latitude: float, longitude: float, display_name: string}|null
     */
    public function geocode(string $query): ?array
    {
        $baseUrl = rtrim((string) config('services.nominatim.base_url', 'https://nominatim.openstreetmap.org'), '/');
        $userAgent = (string) config('services.nominatim.user_agent', 'CargoTrace/1.0 (contact@cargotrace.local)');

        try {
            $response = $this->client(5)
                ->withHeaders(['User-Agent' => $userAgent])
                ->get("{$baseUrl}/search", [
                    'q' => $query,
                    'format' => 'json',
                    'limit' => 1,
                ]);

            if (! $response->successful()) {
                return null;
            }

            $results = $response->json();

            if (! is_array($results) || empty($results[0]['lat']) || empty($results[0]['lon'])) {
                return null;
            }

            return [
                'latitude' => round((float) $results[0]['lat'], 7),
                'longitude' => round((float) $results[0]['lon'], 7),
                'display_name' => (string) ($results[0]['display_name'] ?? $query),
            ];
        } catch (\Throwable $e) {
            Log::warning('Nominatim geocoding failed', ['query' => $query, 'error' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * Reverse geocode coordinates using Nominatim OpenStreetMap API (cached).
     *
     * @return array{country_code: string|null, country: string|null, city: string|null, display_name: string|null}|null
     */
    public function reverseGeocode(float $latitude, float $longitude): ?array
    {
        $latKey = number_format(round($latitude, 3), 3, '.', '');
        $lngKey = number_format(round($longitude, 3), 3, '.', '');
        $cacheKey = "nominatim_reverse_{$latKey}_{$lngKey}";

        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return $cached['found'] ? $cached['data'] : null;
        }

        $baseUrl = rtrim((string) config('services.nominatim.base_url', 'https://nominatim.openstreetmap.org'), '/');
        $userAgent = (string) config('services.nominatim.user_agent', 'CargoTrace/1.0 (contact@cargotrace.local)');

        try {
            $response = $this->client(6)
                ->withHeaders(['User-Agent' => $userAgent])
                ->get("{$baseUrl}/reverse", [
                    'lat' => $latitude,
                    'lon' => $longitude,
                    'format' => 'jsonv2',
                    'addressdetails' => 1,
                    'accept-language' => 'en',
                    'zoom' => 10,
                ]);

            if (! $response->successful()) {
                return null;
            }

            $payload = $response->json();
            if (! is_array($payload) || isset($payload['error'])) {
                Cache::put($cacheKey, ['found' => false, 'data' => null], now()->addHours(6));

                return null;
            }

            $address = is_array($payload['address'] ?? null) ? $payload['address'] : [];
            $countryCode = isset($address['country_code']) ? strtolower((string) $address['country_code']) : null;
            $country = isset($address['country']) ? (string) $address['country'] : null;
            $city = $address['city']
                ?? $address['town']
                ?? $address['village']
                ?? $address['municipality']
                ?? $address['state']
                ?? null;

            $data = [
                'country_code' => $countryCode ?: null,
                'country' => $country ?: null,
                'city' => is_string($city) ? $city : null,
                'display_name' => isset($payload['display_name']) ? (string) $payload['display_name'] : null,
            ];

            Cache::put($cacheKey, ['found' => true, 'data' => $data], now()->addDays(30));

            return $data;
        } catch (\Throwable $e) {
            Log::warning('Nominatim reverse geocoding failed', [
                'lat' => $latitude,
                'lng' => $longitude,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Return cached reverse-geocoding result without triggering an external HTTP call.
     *
     * @return array{country_code: string|null, country: string|null, city: string|null, display_name: string|null}|null
     */
    public function getCachedReverseGeocode(float $latitude, float $longitude): ?array
    {
        $latKey = number_format(round($latitude, 3), 3, '.', '');
        $lngKey = number_format(round($longitude, 3), 3, '.', '');
        $cached = Cache::get("nominatim_reverse_{$latKey}_{$lngKey}");

        if (is_array($cached) && ($cached['found'] ?? false)) {
            return $cached['data'];
        }

        return null;
    }

    protected function mapWeatherCode(int $code): string
    {
        return match (true) {
            $code === 0 => 'Clear Sky',
            in_array($code, [1, 2, 3], true) => 'Partly Cloudy',
            in_array($code, [45, 48], true) => 'Fog / Mist',
            in_array($code, [51, 53, 55, 61, 63, 65, 80, 81, 82], true) => 'Rain / Showers',
            in_array($code, [71, 73, 75, 77, 85, 86], true) => 'Snow',
            in_array($code, [95, 96, 99], true) => 'Thunderstorm',
            default => 'Variable Conditions',
        };
    }
}
