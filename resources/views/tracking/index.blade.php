@extends('layouts.app')

@section('title', 'Pelacakan')
@section('page-title', 'Linimasa Pelacakan Global')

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
<div class="space-y-5">
    <!-- Live Corridor Map -->
    <div class="bg-white rounded-xl border border-slate-200/90 p-5 shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-3.5">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-sm font-bold text-slate-900">Peta Pengiriman Global Langsung</h2>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 border border-emerald-200/60 text-emerald-700 text-[10px] font-bold tracking-wide">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        LANGSUNG
                    </span>
                </div>
                <p class="text-[11px] text-slate-500 mt-0.5">Pembaruan otomatis setiap 15 detik • <span id="tracking-map-updated" class="font-mono tabular-nums">Diperbarui {{ now()->format('H:i:s') }}</span></p>
            </div>
            <div class="flex items-center gap-2">
                <select id="tracking-map-scope" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs bg-slate-50 text-slate-700 font-medium focus:outline-none focus:border-sky-500">
                    <option value="all">Semua Koridor</option>
                    <option value="active">Dalam Perjalanan / Dijemput</option>
                    <option value="delayed">Hanya Terlambat</option>
                </select>
                <button type="button" id="tracking-map-refresh" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Muat Ulang
                </button>
            </div>
        </div>
        <div id="tracking-live-map" class="h-72 sm:h-96 lg:h-[26rem] w-full rounded-lg border border-slate-200 z-10"></div>
        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500">
            <div class="flex flex-wrap items-center gap-4">
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>Pelabuhan Asal</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-slate-400"></span>Titik Transit</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>Aktif / Dalam Perjalanan</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-600"></span>Terlambat</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>Pelabuhan Tujuan</span>
            </div>
            <span class="text-slate-400">Arahkan kursor untuk ringkasan • Klik untuk detail lengkap</span>
        </div>
    </div>

    <!-- Filter & Quick Jump -->
    <form method="GET" action="{{ route('tracking.index') }}" class="bg-white rounded-xl border border-slate-200/90 p-4 shadow-xs flex flex-wrap items-end justify-between gap-4">
        <div class="flex flex-wrap items-end gap-3 flex-1">
            <div class="min-w-[220px] flex-1">
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Cari No. Pengiriman / Lokasi / Deskripsi</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="contoh: CT-2026 atau Singapura"
                       class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/70 text-sm focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Status</label>
                <select name="status" class="px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/70 text-sm focus:bg-white focus:border-sky-500 outline-none">
                    <option value="">Semua Status</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('tracking.index') }}" class="px-3.5 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">Atur Ulang</a>
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#0F4C81] hover:bg-[#0B3B66] text-white text-xs font-semibold shadow-xs transition">Filter Kejadian</button>
        </div>
    </form>

    <!-- Active Shipments Quick Links -->
    <div class="bg-white rounded-xl border border-slate-200/90 p-4 shadow-xs">
        <h2 class="text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-3">Akses Cepat Peta & Linimasa Pengiriman</h2>
        <div class="flex flex-wrap gap-2">
            @forelse($activeShipments as $ship)
                <a href="{{ route('shipments.show', $ship) }}"
                   class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-50/50 hover:border-sky-300 hover:bg-sky-50/60 text-xs transition">
                    <span class="font-mono font-bold text-[#0F4C81]">{{ $ship->shipment_number }}</span>
                    <span class="text-slate-500 font-mono text-[11px]">{{ $ship->originLocation->code }} → {{ $ship->destinationLocation->code }}</span>
                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold {{ $ship->current_status === 'DELIVERED' ? 'bg-emerald-50 text-emerald-700' : ($ship->is_delayed ? 'bg-rose-50 text-rose-700' : 'bg-sky-50 text-sky-700') }}">{{ $ship->current_status }}</span>
                </a>
            @empty
                <span class="text-xs text-slate-500">Tidak ada pengiriman tersedia.</span>
            @endforelse
        </div>
    </div>

    <!-- Chronological Events Table -->
    <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200/80">
            <h2 class="text-sm font-bold text-slate-900">Riwayat Kejadian Pelacakan</h2>
            <p class="text-[11px] text-slate-500 mt-0.5">Catatan titik pergerakan historis diurutkan dari yang terbaru</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3">Waktu Kejadian</th>
                        <th class="px-5 py-3">No. Pengiriman</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Lokasi</th>
                        <th class="px-5 py-3">Deskripsi</th>
                        <th class="px-5 py-3">Dicatat Oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-[13px]">
                    @forelse($events as $event)
                        @php
                            $badgeClass = match($event->status) {
                                'DELIVERED' => 'bg-emerald-50 border-emerald-200/70 text-emerald-700',
                                'EXCEPTION_LOGGED' => 'bg-rose-50 border-rose-200/70 text-rose-700',
                                'IN_TRANSIT', 'PICKED_UP' => 'bg-sky-50 border-sky-200/70 text-sky-700',
                                default => 'bg-slate-100 border-slate-200/70 text-slate-700',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3 font-mono text-xs text-slate-600 tabular-nums">{{ $event->occurred_at->format('Y-m-d H:i') }}</td>
                            <td class="px-5 py-3">
                                <a href="{{ route('shipments.show', $event->shipment_id) }}" class="font-mono font-semibold text-[#0F4C81] hover:underline">
                                    {{ $event->shipment->shipment_number }}
                                </a>
                            </td>
                            <td class="px-5 py-3">
                                <span class="px-2 py-0.5 rounded-md border text-[10px] font-bold uppercase tracking-wide {{ $badgeClass }}">{{ $event->status }}</span>
                            </td>
                            <td class="px-5 py-3 text-slate-800 font-medium">{{ $event->location_name }}</td>
                            <td class="px-5 py-3 text-slate-600 max-w-md">{{ $event->description }}</td>
                            <td class="px-5 py-3 text-xs text-slate-500">{{ $event->creator?->name ?? 'System' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-sm text-slate-500">Tidak ada kejadian pelacakan ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $events->links() }}</div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@include('partials.leaflet-map-helpers')
<script>
    const trackingMap = L.map('tracking-live-map', { attributionControl: false }).setView([15, 60], 2);
    CargoTraceMap.addBaseLayers(trackingMap);

    const trackingLayer = L.layerGroup().addTo(trackingMap);

    function renderTrackingMap(shipments, shouldFitBounds = false) {
        CargoTraceMap.renderCorridorShipments(trackingMap, trackingLayer, shipments, shouldFitBounds, 5);
    }

    renderTrackingMap(@json($mapShipments), true);

    async function refreshTrackingMap(fitBounds = false) {
        const scope = document.getElementById('tracking-map-scope').value;
        try {
            const res = await fetch(`{{ route('dashboard.map-data') }}?scope=${encodeURIComponent(scope)}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const payload = await res.json();
            renderTrackingMap(payload.shipments || [], fitBounds);
            document.getElementById('tracking-map-updated').textContent = `Updated ${payload.updated_at}`;
        } catch (err) {
            // Keep existing map state
        }
    }

    document.getElementById('tracking-map-scope').addEventListener('change', () => refreshTrackingMap(true));
    document.getElementById('tracking-map-refresh').addEventListener('click', () => refreshTrackingMap(true));
    setInterval(() => refreshTrackingMap(false), 15000);
</script>
@endpush
