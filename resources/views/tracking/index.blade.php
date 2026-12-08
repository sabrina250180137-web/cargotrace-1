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
<div class="space-y-6">
    <!-- LoadSwift-Inspired Split Tracking Hub -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-stretch">
        <!-- Left Panel: Tracking Loads List -->
        <div class="xl:col-span-5 bg-white rounded-2xl border border-slate-200/70 p-4 sm:p-5 shadow-sm flex flex-col">
            <div class="flex items-center justify-between gap-2 mb-3">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Pelacakan Pengiriman</h2>
                    <p class="text-[11px] text-slate-500">Klik kartu pengiriman untuk fokus rute pada peta</p>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-slate-100 text-[11px] font-bold text-slate-700 tabular-nums">{{ $activeShipments->count() }} Rute</span>
            </div>

            <!-- Search & Pill Tabs -->
            <div class="relative mb-3">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input id="quick-load-search" type="text" placeholder="Cari nomor resi atau pelabuhan..."
                       class="w-full pl-10 pr-4 py-2 rounded-full border border-slate-200 bg-slate-50/80 text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 outline-none transition">
            </div>

            <div class="flex flex-wrap items-center gap-1.5 mb-3.5" id="load-filter-pills">
                <button type="button" data-filter="all" class="load-pill px-3 py-1 rounded-full text-xs font-bold bg-amber-400 text-slate-900 shadow-xs transition">Semua</button>
                <button type="button" data-filter="active" class="load-pill px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200/70 transition">Dalam Perjalanan</button>
                <button type="button" data-filter="delivered" class="load-pill px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200/70 transition">Terkirim</button>
                <button type="button" data-filter="delayed" class="load-pill px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200/70 transition">Terlambat</button>
            </div>

            <!-- Scrollable Shipment Cards -->
            <div id="tracking-cards-list" class="space-y-3 overflow-y-auto pr-1 max-h-[430px] flex-1">
                @forelse($activeShipments as $ship)
                    @php
                        $pct = match($ship->current_status) {
                            'CREATED' => 12,
                            'BOOKED' => 28,
                            'PICKED_UP' => 45,
                            'IN_TRANSIT' => 68,
                            'DELIVERED' => 100,
                            default => 50,
                        };
                        $pillClass = $ship->current_status === 'DELIVERED'
                            ? 'bg-emerald-50 text-emerald-700 border-emerald-200/70'
                            : ($ship->is_delayed
                                ? 'bg-rose-50 text-rose-700 border-rose-200/70'
                                : 'bg-sky-50 text-sky-700 border-sky-200/70');
                    @endphp
                    <div class="tracking-load-card group rounded-2xl border border-slate-200/80 bg-slate-50/40 hover:bg-white hover:border-amber-400/80 hover:shadow-sm p-3.5 cursor-pointer transition-all"
                         data-shipment-number="{{ $ship->shipment_number }}"
                         data-status="{{ $ship->current_status }}"
                         data-delayed="{{ $ship->is_delayed ? '1' : '0' }}"
                         data-search="{{ strtolower($ship->shipment_number . ' ' . $ship->originLocation->city . ' ' . $ship->originLocation->code . ' ' . $ship->destinationLocation->city . ' ' . $ship->destinationLocation->code) }}">
                        <div class="flex items-center justify-between gap-2 mb-2.5">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="w-7 h-7 rounded-lg bg-slate-900 text-amber-400 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                </span>
                                <span class="font-mono text-xs font-extrabold text-slate-900 truncate">#{{ $ship->shipment_number }}</span>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-bold uppercase tracking-wide {{ $pillClass }}">
                                {{ $ship->is_delayed && $ship->current_status !== 'DELIVERED' ? 'DELAYED' : str_replace('_', ' ', $ship->current_status) }}
                            </span>
                        </div>

                        <!-- Progress Track (LoadSwift style) -->
                        <div class="relative flex items-center justify-between mb-2 px-1">
                            <span class="w-2.5 h-2.5 rounded-full bg-indigo-600 ring-2 ring-indigo-100 z-10"></span>
                            <div class="flex-1 h-[2px] bg-slate-200 mx-1 relative">
                                <div class="h-full {{ $ship->is_delayed ? 'bg-rose-500' : ($ship->current_status === 'DELIVERED' ? 'bg-emerald-500' : 'bg-slate-900') }} rounded-full" style="width: {{ $pct }}%"></div>
                                <span class="absolute -top-2.5 -translate-x-1/2 w-5 h-5 rounded-full bg-white border border-slate-300 shadow-xs flex items-center justify-center text-[10px]" style="left: {{ $pct }}%">
                                    <svg class="w-3 h-3 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                                </span>
                            </div>
                            <span class="w-2.5 h-2.5 rounded-full {{ $ship->current_status === 'DELIVERED' ? 'bg-emerald-500 ring-emerald-100' : 'bg-slate-300 ring-slate-100' }} ring-2 z-10"></span>
                        </div>

                        <div class="flex items-start justify-between gap-2 text-[11px] mb-2">
                            <div>
                                <div class="font-semibold text-slate-800">{{ $ship->originLocation->city }}</div>
                                <div class="font-mono text-[10px] text-slate-400">{{ $ship->originLocation->code }}</div>
                            </div>
                            <div class="text-right">
                                <div class="font-semibold text-slate-800">{{ $ship->destinationLocation->city }}</div>
                                <div class="font-mono text-[10px] text-slate-400">{{ $ship->destinationLocation->code }}</div>
                            </div>
                        </div>

                        <div class="pt-2 border-t border-slate-200/60 flex items-center justify-between text-[11px]">
                            <span class="text-slate-500 font-mono">ETA: {{ ($ship->estimated_arrival_at ?? $ship->expected_arrival_at)?->format('d M Y') ?? '-' }}</span>
                            <a href="{{ route('shipments.show', $ship) }}" onclick="event.stopPropagation()"
                               class="font-bold text-teal-700 hover:text-teal-900 hover:underline">Detail Pengiriman →</a>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center text-xs text-slate-500">Tidak ada pengiriman tersedia.</div>
                @endforelse
            </div>
        </div>

        <!-- Right Panel: Live Corridor Map + Floating Detail Overlay -->
        <div class="xl:col-span-7 bg-white rounded-2xl border border-slate-200/70 p-4 sm:p-5 shadow-sm flex flex-col">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-3.5">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-sm font-extrabold text-slate-900">Peta Pengiriman Global Langsung</h2>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200/60 text-emerald-700 text-[10px] font-bold tracking-wide">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            LANGSUNG
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-0.5">Pembaruan otomatis setiap 15 detik • <span id="tracking-map-updated" class="font-mono tabular-nums">Diperbarui {{ now()->format('H:i:s') }}</span></p>
                </div>
                <div class="flex items-center gap-2">
                    <select id="tracking-map-scope" class="px-3 py-1.5 rounded-full border border-slate-200 text-xs bg-slate-50 text-slate-700 font-medium focus:outline-none focus:border-teal-500">
                        <option value="all">Semua Koridor</option>
                        <option value="active">Dalam Perjalanan / Dijemput</option>
                        <option value="delayed">Hanya Terlambat</option>
                    </select>
                    <button type="button" id="tracking-map-refresh" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Muat Ulang
                    </button>
                </div>
            </div>

            <div class="relative flex-1 min-h-[380px] sm:min-h-[440px]">
                <div id="tracking-live-map" class="h-full min-h-[380px] sm:min-h-[440px] w-full rounded-xl border border-slate-200/80 z-10 overflow-hidden"></div>

                <!-- Floating LoadSwift Detail Card (when a card is selected) -->
                <div id="tracking-selected-overlay" class="hidden absolute top-3 left-3 z-20 w-72 sm:w-80 bg-white/95 backdrop-blur-md rounded-2xl shadow-xl border border-slate-200/90 p-4">
                    <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-slate-100">
                        <span id="overlay-ship-number" class="font-mono text-xs font-extrabold text-slate-900">No: #-</span>
                        <button type="button" id="overlay-close-btn" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700" title="Tampilkan Semua Rute">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <div id="overlay-ship-meta" class="mt-2.5 text-[11px] text-slate-600 space-y-1"></div>
                    <div id="overlay-ship-timeline" class="mt-3 max-h-40 overflow-y-auto space-y-2 border-t border-slate-100 pt-2.5"></div>
                    <div class="mt-3 pt-2 border-t border-slate-100 flex justify-end">
                        <a id="overlay-ship-link" href="#" class="px-3 py-1.5 rounded-full bg-amber-400 hover:bg-amber-500 text-slate-950 text-[11px] font-bold transition">Buka Detail Lengkap →</a>
                    </div>
                </div>
            </div>

            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500">
                <div class="flex flex-wrap items-center gap-4">
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>Pelabuhan Asal</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-slate-400"></span>Titik Transit</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>Aktif / Dalam Perjalanan</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-600"></span>Terlambat</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>Pelabuhan Tujuan</span>
                </div>
                <span class="text-slate-400">Arahkan kursor untuk ringkasan • Klik kartu untuk fokus rute</span>
            </div>
        </div>
    </div>

    <!-- Filter Events Table -->
    <form method="GET" action="{{ route('tracking.index') }}" class="bg-white rounded-2xl border border-slate-200/70 p-4 shadow-sm flex flex-wrap items-end justify-between gap-4">
        <div class="flex flex-wrap items-end gap-3 flex-1">
            <div class="min-w-[220px] flex-1">
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Cari No. Pengiriman / Lokasi / Deskripsi</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="contoh: CT-2026 atau Singapura"
                       class="w-full px-3.5 py-2 rounded-full border border-slate-200 bg-slate-50/70 text-sm focus:bg-white focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 outline-none transition">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Status</label>
                <select name="status" class="px-3.5 py-2 rounded-full border border-slate-200 bg-slate-50/70 text-sm focus:bg-white focus:border-teal-500 outline-none">
                    <option value="">Semua Status</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('tracking.index') }}" class="px-4 py-2 rounded-full border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">Atur Ulang</a>
            <button type="submit" class="px-5 py-2 rounded-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow-xs transition">Filter Kejadian</button>
        </div>
    </form>

    <!-- Chronological Events Table -->
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="text-sm font-extrabold text-slate-900">Riwayat Kejadian Pelacakan</h2>
            <p class="text-[11px] text-slate-500 mt-0.5">Catatan titik pergerakan historis diurutkan dari yang terbaru</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-200/70 text-[10px] font-bold uppercase tracking-wider text-slate-500">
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
                                <a href="{{ route('shipments.show', $event->shipment_id) }}" class="font-mono font-bold text-teal-700 hover:underline">
                                    {{ $event->shipment->shipment_number }}
                                </a>
                            </td>
                            <td class="px-5 py-3">
                                <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-bold uppercase tracking-wide {{ $badgeClass }}">{{ $event->status }}</span>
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
    let allMapShipments = @json($mapShipments);
    let selectedShipmentNumber = null;

    function renderTrackingMap(shipments, shouldFitBounds = false) {
        CargoTraceMap.renderCorridorShipments(trackingMap, trackingLayer, shipments, shouldFitBounds, 5);
    }

    function escHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    }

    function showOverlayForShipment(s) {
        const overlay = document.getElementById('tracking-selected-overlay');
        if (!s) {
            overlay.classList.add('hidden');
            return;
        }
        document.getElementById('overlay-ship-number').textContent = `No: #${s.shipment_number}`;
        document.getElementById('overlay-ship-meta').innerHTML = `
            <div><span class="text-slate-400">Armada:</span> <strong class="text-slate-800">${escHtml(s.carrier)}</strong></div>
            <div><span class="text-slate-400">Rute:</span> <strong class="text-slate-800">${escHtml(s.origin.city)} (${escHtml(s.origin.code)}) → ${escHtml(s.destination.city)} (${escHtml(s.destination.code)})</strong></div>
            <div><span class="text-slate-400">ETA:</span> <span class="font-mono font-semibold text-slate-800">${escHtml(s.eta)}</span></div>
        `;
        const wps = Array.isArray(s.waypoints) ? s.waypoints : [];
        const timelineHtml = wps.length > 0
            ? wps.slice().reverse().map((wp, i) => `
                <div class="flex items-start gap-2 text-[11px]">
                    <span class="mt-1 w-2 h-2 rounded-full flex-shrink-0 ${i === 0 ? 'bg-blue-600' : 'bg-slate-400'}"></span>
                    <div>
                        <div class="font-semibold text-slate-800">${escHtml(wp.status)} — ${escHtml(wp.location)}</div>
                        <div class="font-mono text-[10px] text-slate-400">${escHtml(wp.occurred_at || '')}</div>
                    </div>
                </div>
            `).join('')
            : '<div class="text-[11px] text-slate-500">Belum ada checkpoint transit tercatat.</div>';
        document.getElementById('overlay-ship-timeline').innerHTML = timelineHtml;
        document.getElementById('overlay-ship-link').href = s.url;
        overlay.classList.remove('hidden');
    }

    function selectShipmentCard(num) {
        selectedShipmentNumber = num;
        document.querySelectorAll('.tracking-load-card').forEach(c => {
            const isSel = c.dataset.shipmentNumber === num;
            c.classList.toggle('border-amber-400', isSel);
            c.classList.toggle('ring-2', isSel);
            c.classList.toggle('ring-amber-400/25', isSel);
            c.classList.toggle('bg-white', isSel);
        });
        const match = allMapShipments.find(s => s.shipment_number === num);
        if (match) {
            renderTrackingMap([match], true);
            showOverlayForShipment(match);
        }
    }

    document.querySelectorAll('.tracking-load-card').forEach(card => {
        card.addEventListener('click', () => selectShipmentCard(card.dataset.shipmentNumber));
    });

    document.getElementById('overlay-close-btn').addEventListener('click', () => {
        selectedShipmentNumber = null;
        document.querySelectorAll('.tracking-load-card').forEach(c => {
            c.classList.remove('border-amber-400', 'ring-2', 'ring-amber-400/25', 'bg-white');
        });
        showOverlayForShipment(null);
        renderTrackingMap(allMapShipments, true);
    });

    // Client-side filter for left panel
    let activePillFilter = 'all';
    function applyLeftListFilters() {
        const q = (document.getElementById('quick-load-search').value || '').trim().toLowerCase();
        document.querySelectorAll('.tracking-load-card').forEach(card => {
            const matchesSearch = !q || (card.dataset.search || '').includes(q);
            const st = card.dataset.status;
            const delayed = card.dataset.delayed === '1';
            let matchesPill = true;
            if (activePillFilter === 'active') matchesPill = (st === 'IN_TRANSIT' || st === 'PICKED_UP');
            else if (activePillFilter === 'delivered') matchesPill = (st === 'DELIVERED');
            else if (activePillFilter === 'delayed') matchesPill = delayed;
            card.style.display = (matchesSearch && matchesPill) ? '' : 'none';
        });
    }

    document.getElementById('quick-load-search').addEventListener('input', applyLeftListFilters);
    document.querySelectorAll('.load-pill').forEach(btn => {
        btn.addEventListener('click', () => {
            activePillFilter = btn.dataset.filter;
            document.querySelectorAll('.load-pill').forEach(b => {
                const active = b === btn;
                b.className = active
                    ? 'load-pill px-3 py-1 rounded-full text-xs font-bold bg-amber-400 text-slate-900 shadow-xs transition'
                    : 'load-pill px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200/70 transition';
            });
            applyLeftListFilters();
        });
    });

    renderTrackingMap(allMapShipments, true);

    async function refreshTrackingMap(fitBounds = false) {
        const scope = document.getElementById('tracking-map-scope').value;
        try {
            const res = await fetch(`{{ route('dashboard.map-data') }}?scope=${encodeURIComponent(scope)}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const payload = await res.json();
            allMapShipments = payload.shipments || [];
            if (selectedShipmentNumber) {
                const match = allMapShipments.find(s => s.shipment_number === selectedShipmentNumber);
                if (match) {
                    renderTrackingMap([match], fitBounds);
                    showOverlayForShipment(match);
                } else {
                    renderTrackingMap(allMapShipments, fitBounds);
                }
            } else {
                renderTrackingMap(allMapShipments, fitBounds);
            }
            document.getElementById('tracking-map-updated').textContent = `Diperbarui ${payload.updated_at}`;
        } catch (err) {
            // Keep existing map state
        }
    }

    document.getElementById('tracking-map-scope').addEventListener('change', () => refreshTrackingMap(true));
    document.getElementById('tracking-map-refresh').addEventListener('click', () => refreshTrackingMap(true));
    setInterval(() => refreshTrackingMap(false), 15000);
</script>
@endpush
