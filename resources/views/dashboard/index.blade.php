@extends('layouts.app')

@section('title', 'Dasbor')
@section('page-title', 'Menara Kontrol Logistik')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .pulse-marker {
        width: 14px;
        height: 14px;
        border-radius: 9999px;
        background: #2563eb;
        border: 2px solid #ffffff;
        box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.7);
        animation: cargo-pulse 1.8s infinite;
    }
    .pulse-marker.delayed {
        background: #e11d48;
        box-shadow: 0 0 0 0 rgba(225, 29, 72, 0.7);
    }
    @keyframes cargo-pulse {
        0% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.65); }
        70% { box-shadow: 0 0 0 10px rgba(37, 99, 235, 0); }
        100% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0); }
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- 5-Card KPI Strip (LogiSphere Clean Floating Cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/70 p-5 shadow-sm hover:shadow-md transition-all duration-200 relative overflow-hidden">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Pengiriman</span>
                <span class="w-9 h-9 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center ring-1 ring-teal-500/10">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </span>
            </div>
            <div class="mt-3 text-3xl font-extrabold text-slate-900 tabular-nums">{{ $kpis['total_shipments'] }}</div>
            <div class="mt-1.5 text-[11px] text-slate-500">Semua koridor terlacak</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/70 p-5 shadow-sm hover:shadow-md transition-all duration-200">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Dalam Perjalanan</span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-sky-50 border border-sky-200/60 text-sky-700 text-[10px] font-bold tracking-wide">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500 animate-pulse"></span>
                    LANGSUNG
                </span>
            </div>
            <div class="mt-3 text-3xl font-extrabold text-slate-900 tabular-nums">{{ $kpis['in_transit'] }}</div>
            <div class="mt-1.5 text-[11px] text-slate-500">Aktif di rute</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/70 p-5 shadow-sm hover:shadow-md transition-all duration-200">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Terkirim</span>
                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center ring-1 ring-emerald-500/10">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </span>
            </div>
            <div class="mt-3 text-3xl font-extrabold text-emerald-600 tabular-nums">{{ $kpis['delivered'] }}</div>
            <div class="mt-1.5 text-[11px] text-slate-500">Tepat Waktu: <span class="font-semibold text-emerald-700 tabular-nums">{{ $kpis['on_time_delivery_rate'] }}%</span></div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/70 p-5 shadow-sm hover:shadow-md transition-all duration-200">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Terlambat</span>
                <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center ring-1 ring-amber-500/10">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <div class="mt-3 text-3xl font-extrabold text-amber-600 tabular-nums">{{ $kpis['delayed'] }}</div>
            <div class="mt-1.5 text-[11px] text-slate-500">Rata-rata Telat: <span class="font-mono font-semibold text-slate-700 tabular-nums">{{ $kpis['avg_delay_hours'] }}j</span></div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/70 p-5 shadow-sm hover:shadow-md transition-all duration-200">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kendala Terbuka</span>
                <span class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center ring-1 ring-rose-500/10">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </span>
            </div>
            <div class="mt-3 text-3xl font-extrabold text-rose-600 tabular-nums">{{ $kpis['open_exceptions'] }}</div>
            <div class="mt-1.5 text-[11px] text-slate-500">Rasio: <span class="font-mono font-semibold text-slate-700 tabular-nums">{{ $kpis['exception_rate'] }}%</span> • Selesai: <span class="font-mono font-semibold text-slate-700 tabular-nums">{{ $kpis['avg_exception_resolution_hours'] }}j</span></div>
        </div>
    </div>

    <!-- 12-Column Asymmetric Bento: Live Map + Analytics -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">
        <!-- Live Corridor Map (6 cols) -->
        <div class="xl:col-span-6 bg-white rounded-2xl border border-slate-200/70 p-5 shadow-sm flex flex-col">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3.5">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-sm font-extrabold text-slate-900">Peta Koridor Langsung</h2>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200/60 text-emerald-700 text-[10px] font-bold tracking-wide">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            LANGSUNG
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-0.5">Rute real-time • <span id="map-updated-at" class="font-mono tabular-nums">Diperbarui {{ now()->format('H:i:s') }}</span></p>
                </div>
                <div class="flex items-center gap-2">
                    <select id="map-scope-filter" class="px-3 py-1.5 rounded-full border border-slate-200 text-xs bg-slate-50 text-slate-700 font-medium focus:outline-none focus:border-teal-500">
                        <option value="all">Semua Koridor</option>
                        <option value="active">Dalam Perjalanan / Dijemput</option>
                        <option value="delayed">Hanya Terlambat</option>
                    </select>
                    <button type="button" id="map-refresh-btn" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Muat Ulang
                    </button>
                    <a href="{{ route('tracking.index') }}" class="px-3 py-1.5 rounded-full bg-amber-400/20 hover:bg-amber-400/30 text-amber-800 text-xs font-bold transition">Perluas →</a>
                </div>
            </div>
            <div id="dashboard-map" class="h-56 sm:h-64 lg:h-72 w-full rounded-xl border border-slate-200/80 z-10 overflow-hidden"></div>
            <div class="mt-3 flex flex-wrap items-center gap-4 text-[11px] text-slate-500">
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>Asal</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>Dalam Perjalanan</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-600"></span>Terlambat</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>Tujuan</span>
            </div>
        </div>

        <!-- Shipments by Status (3 cols) -->
        <div class="xl:col-span-3 bg-white rounded-2xl border border-slate-200/70 p-5 shadow-sm flex flex-col">
            <div class="mb-3">
                <h2 class="text-sm font-extrabold text-slate-900">Pengiriman per Status</h2>
                <p class="text-[11px] text-slate-500 mt-0.5">Distribusi tahapan pengiriman</p>
            </div>
            <div class="flex-1 min-h-[240px]">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Delay Rate by Carrier (3 cols) -->
        <div class="xl:col-span-3 bg-white rounded-2xl border border-slate-200/70 p-5 shadow-sm flex flex-col">
            <div class="mb-3">
                <h2 class="text-sm font-extrabold text-slate-900">Rasio Keterlambatan Kurir</h2>
                <p class="text-[11px] text-slate-500 mt-0.5">Keandalan jadwal armada</p>
            </div>
            <div class="relative h-44 flex items-center justify-center">
                <canvas id="carrierDelayChart"></canvas>
                <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                    <span class="text-xl font-extrabold text-slate-900 tabular-nums">{{ $kpis['delay_rate'] }}%</span>
                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 text-center leading-tight">Rata-rata Telat</span>
                </div>
            </div>
            <div class="mt-3 space-y-2 text-xs">
                @forelse($carrierPerformance as $idx => $carrier)
                    @php
                        $colors = ['bg-blue-600', 'bg-orange-500', 'bg-slate-600', 'bg-sky-600', 'bg-emerald-500'];
                        $dotColor = $colors[$idx % count($colors)];
                    @endphp
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="w-2 h-2 rounded-full flex-shrink-0 {{ $dotColor }}"></span>
                            <span class="text-slate-700 font-medium truncate" title="{{ $carrier['full_name'] }}">{{ $carrier['full_name'] }}</span>
                        </div>
                        <span class="font-mono font-bold text-slate-900 tabular-nums">{{ $carrier['delay_rate'] }}%</span>
                    </div>
                @empty
                    <div class="text-slate-400">Belum ada data armada.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Shipments Table -->
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-extrabold text-slate-900">Pengiriman Terbaru</h2>
                <p class="text-[11px] text-slate-500 mt-0.5">Ringkasan pergerakan kargo terkini</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <select name="status" onchange="this.form.submit()" class="px-3.5 py-1.5 rounded-full border border-slate-200 text-xs bg-slate-50 text-slate-700 font-medium focus:outline-none focus:border-teal-500">
                        <option value="">Semua Status</option>
                        @foreach(\App\Models\Shipment::STATUSES as $st)
                            <option value="{{ $st }}" @selected(($filters['status'] ?? '') === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                    <select name="delay_status" onchange="this.form.submit()" class="px-3.5 py-1.5 rounded-full border border-slate-200 text-xs bg-slate-50 text-slate-700 font-medium focus:outline-none focus:border-teal-500">
                        <option value="">Filter: Semua</option>
                        <option value="delayed" @selected(($filters['delay_status'] ?? '') === 'delayed')>Hanya Terlambat</option>
                        <option value="on_time" @selected(($filters['delay_status'] ?? '') === 'on_time')>Sesuai Jadwal</option>
                    </select>
                </form>
                @unless(auth()->user()->isCustomer())
                <a href="{{ route('shipments.export', request()->only(['status', 'delay_status'])) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Ekspor CSV
                </a>
                @endunless
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-200/70 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3">No. Pengiriman</th>
                        @unless(auth()->user()->isCustomer())
                        <th class="px-5 py-3">Pelanggan</th>
                        @endunless
                        <th class="px-5 py-3">Armada</th>
                        <th class="px-5 py-3">Koridor</th>
                        <th class="px-5 py-3">Estimasi Tiba</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-[13px]">
                    @forelse($recentShipments as $shipment)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('shipments.show', $shipment) }}" class="font-mono font-bold text-teal-700 hover:text-teal-900 hover:underline">
                                    {{ $shipment->shipment_number }}
                                </a>
                            </td>
                            @unless(auth()->user()->isCustomer())
                            <td class="px-5 py-3.5 text-slate-700 font-medium">{{ $shipment->customer->name }}</td>
                            @endunless
                            <td class="px-5 py-3.5 text-slate-600">
                                <span class="font-medium text-slate-700">{{ $shipment->carrier->name }}</span>
                                <span class="ml-1 px-1.5 py-0.5 rounded bg-slate-100 font-mono text-[10px] text-slate-500">{{ $shipment->carrier->mode }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600">
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-slate-800">{{ $shipment->originLocation->city }}</span>
                                    <span class="inline-flex items-center gap-1 text-slate-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                        <span class="w-6 border-t border-dashed border-slate-300"></span>
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    </span>
                                    <span class="font-medium text-slate-800">{{ $shipment->destinationLocation->city }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-slate-600 tabular-nums">
                                {{ ($shipment->estimated_arrival_at ?? $shipment->expected_arrival_at)?->format('Y-m-d') ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5">
                                @if($shipment->is_delayed && $shipment->current_status !== \App\Models\Shipment::STATUS_DELIVERED)
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide bg-rose-50 border border-rose-200/70 text-rose-700">DELAYED</span>
                                @elseif($shipment->current_status === \App\Models\Shipment::STATUS_DELIVERED)
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide bg-emerald-50 border border-emerald-200/70 text-emerald-700">DELIVERED</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide bg-sky-50 border border-sky-200/70 text-sky-700">{{ str_replace('_', ' ', $shipment->current_status) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isCustomer() ? 5 : 6 }}" class="px-6 py-8 text-center text-sm text-slate-500">Tidak ada pengiriman yang sesuai dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Priority Exceptions -->
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-extrabold text-slate-900">Kendala Prioritas yang Memerlukan Perhatian</h2>
                <p class="text-[11px] text-slate-500 mt-0.5">Diurutkan berdasarkan tingkat keparahan (CRITICAL → LOW)</p>
            </div>
            <a href="{{ route('exceptions.index') }}" class="text-xs font-bold text-teal-700 hover:underline">
                {{ auth()->user()->isCustomer() ? 'Lihat Kendala →' : 'Kelola Semua Kendala →' }}
            </a>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($priorityExceptions as $ex)
                <a href="{{ route('shipments.show', $ex->shipment_id) }}"
                   class="block px-5 py-3.5 border-l-4 hover:bg-slate-50/80 transition {{ $ex->severity === 'CRITICAL' ? 'border-l-rose-500' : ($ex->severity === 'HIGH' ? 'border-l-orange-500' : 'border-l-amber-400') }}">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide
                                {{ $ex->severity === 'CRITICAL' ? 'bg-rose-50 border border-rose-200 text-rose-700' : ($ex->severity === 'HIGH' ? 'bg-orange-50 border border-orange-200 text-orange-700' : 'bg-amber-50 border border-amber-200 text-amber-700') }}">
                                {{ $ex->severity }}
                            </span>
                            <div class="min-w-0">
                                <div class="text-[13px] font-semibold text-slate-900 truncate">{{ $ex->title }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">
                                    <span class="font-mono font-semibold text-teal-700">{{ $ex->shipment->shipment_number }}</span>
                                    • {{ $ex->type }} • {{ $ex->shipment->originLocation->code }} → {{ $ex->shipment->destinationLocation->code }}
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700">{{ $ex->status }}</span>
                            <span class="text-xs font-mono text-slate-400 tabular-nums">{{ $ex->detected_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="px-6 py-8 text-center text-sm text-slate-500">Tidak ada kendala terbuka atau sedang ditangani. Semua koridor beroperasi normal.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@include('partials.leaflet-map-helpers')
<script>
    const statusData = @json($statusDistribution);
    new Chart(document.getElementById('statusChart'), {
        type: 'bar',
        data: {
            labels: Object.keys(statusData),
            datasets: [{
                label: 'Shipments',
                data: Object.values(statusData),
                backgroundColor: ['#94a3b8', '#f59e0b', '#0ea5e9', '#0d9488', '#10b981'],
                borderRadius: 10,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' } }
            }
        }
    });

    const carrierData = @json($carrierPerformance);
    const delayValues = carrierData.map(c => c.delayed > 0 ? c.delayed : 0);
    const hasDelay = delayValues.some(v => v > 0);
    new Chart(document.getElementById('carrierDelayChart'), {
        type: 'doughnut',
        data: {
            labels: hasDelay ? carrierData.map(c => c.full_name) : ['On Schedule'],
            datasets: [{
                data: hasDelay ? delayValues : [1],
                backgroundColor: hasDelay ? ['#0d9488', '#f59e0b', '#0284c7', '#6366f1', '#10b981'] : ['#e2e8f0'],
                borderWidth: 3,
                borderColor: '#ffffff',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '74%',
            plugins: { legend: { display: false } }
        }
    });

    // Dashboard Live Shipment Map
    const initialMapShipments = @json($mapShipments);
    const dashMap = L.map('dashboard-map', { attributionControl: false }).setView([15, 60], 2);
    CargoTraceMap.addBaseLayers(dashMap);

    const mapLayer = L.layerGroup().addTo(dashMap);

    function renderDashboardMap(shipments, shouldFitBounds = false) {
        CargoTraceMap.renderCorridorShipments(dashMap, mapLayer, shipments, shouldFitBounds, 4);
    }

    renderDashboardMap(initialMapShipments, true);

    async function refreshDashboardMap(fitBounds = false) {
        const scope = document.getElementById('map-scope-filter').value;
        try {
            const res = await fetch(`{{ route('dashboard.map-data') }}?scope=${encodeURIComponent(scope)}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const payload = await res.json();
            renderDashboardMap(payload.shipments || [], fitBounds);
            document.getElementById('map-updated-at').textContent = `Updated ${payload.updated_at}`;
        } catch (err) {
            // Keep existing map state if transient network error occurs
        }
    }

    document.getElementById('map-scope-filter').addEventListener('change', () => refreshDashboardMap(true));
    document.getElementById('map-refresh-btn').addEventListener('click', () => refreshDashboardMap(true));
    setInterval(() => refreshDashboardMap(false), 15000);
</script>
@endpush
