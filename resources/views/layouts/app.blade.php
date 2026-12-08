<!DOCTYPE html>
<html lang="id" class="h-full bg-[#EFF4FA]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CargoTrace') — Visibilitas Pengiriman Global</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        .tabular-nums { font-variant-numeric: tabular-nums; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
    @stack('styles')
</head>
<body class="h-full font-sans text-slate-800 antialiased selection:bg-amber-100 selection:text-slate-900">
<div class="min-h-screen flex bg-[#EFF4FA]">
    <!-- Sidebar (LoadSwift Dark Charcoal Style) -->
    <aside id="mobile-sidebar" class="w-64 bg-[#111318] text-slate-300 flex-shrink-0 hidden lg:flex flex-col border-r border-slate-800/70 fixed lg:static inset-y-0 left-0 z-40">
        <div class="h-16 px-5 flex items-center gap-3 border-b border-white/[0.06]">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-amber-400 to-amber-500 flex items-center justify-center shadow-md shadow-amber-500/20 text-slate-950">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M3.27 6.96L12 12.01l8.73-5.05M12 22.08V12"/>
                </svg>
            </div>
            <div>
                <div class="font-extrabold tracking-tight text-white text-[15px] leading-none">CargoTrace</div>
                <div class="text-[10px] font-mono uppercase tracking-[0.16em] text-amber-400/90 mt-1">Control Tower</div>
            </div>
        </div>

        <nav class="flex-1 px-3 py-5 space-y-1 text-[13px] overflow-y-auto">
            <div class="px-3 pb-1.5 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">Operasional</div>

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('dashboard') ? 'bg-amber-400/15 text-amber-300 font-semibold ring-1 ring-amber-400/30' : 'text-slate-400 hover:bg-white/[0.05] hover:text-slate-100' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('dashboard') ? 'text-amber-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                Dasbor
            </a>

            <a href="{{ route('shipments.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('shipments.*') ? 'bg-amber-400/15 text-amber-300 font-semibold ring-1 ring-amber-400/30' : 'text-slate-400 hover:bg-white/[0.05] hover:text-slate-100' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('shipments.*') ? 'text-amber-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                Pengiriman
            </a>

            <a href="{{ route('tracking.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('tracking.*') ? 'bg-amber-400/15 text-amber-300 font-semibold ring-1 ring-amber-400/30' : 'text-slate-400 hover:bg-white/[0.05] hover:text-slate-100' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('tracking.*') ? 'text-amber-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                Pelacakan
            </a>

            <a href="{{ route('exceptions.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('exceptions.*') ? 'bg-amber-400/15 text-amber-300 font-semibold ring-1 ring-amber-400/30' : 'text-slate-400 hover:bg-white/[0.05] hover:text-slate-100' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('exceptions.*') ? 'text-amber-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                Kendala / Eksepsi
            </a>

            @if(auth()->user()->isAdmin() || auth()->user()->isOperator())
                <a href="{{ route('carriers.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('carriers.*') ? 'bg-amber-400/15 text-amber-300 font-semibold ring-1 ring-amber-400/30' : 'text-slate-400 hover:bg-white/[0.05] hover:text-slate-100' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('carriers.*') ? 'text-amber-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    Armada / Kurir
                </a>

                <a href="{{ route('reports.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('reports.*') ? 'bg-amber-400/15 text-amber-300 font-semibold ring-1 ring-amber-400/30' : 'text-slate-400 hover:bg-white/[0.05] hover:text-slate-100' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('reports.*') ? 'text-amber-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Laporan
                </a>
            @endif

            @if(auth()->user()->isAdmin())
                <div class="px-3 pt-5 pb-1.5 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">Administrasi</div>

                <a href="{{ route('locations.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('locations.*') ? 'bg-amber-400/15 text-amber-300 font-semibold ring-1 ring-amber-400/30' : 'text-slate-400 hover:bg-white/[0.05] hover:text-slate-100' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('locations.*') ? 'text-amber-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Lokasi & Pelabuhan
                </a>

                <a href="{{ route('admin.settings') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.settings') ? 'bg-amber-400/15 text-amber-300 font-semibold ring-1 ring-amber-400/30' : 'text-slate-400 hover:bg-white/[0.05] hover:text-slate-100' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.settings') ? 'text-amber-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Pengaturan Keterlambatan & KPI
                </a>

                <a href="{{ route('admin.audit-logs') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.audit-logs') ? 'bg-amber-400/15 text-amber-300 font-semibold ring-1 ring-amber-400/30' : 'text-slate-400 hover:bg-white/[0.05] hover:text-slate-100' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.audit-logs') ? 'text-amber-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Log Audit
                </a>

                <a href="{{ route('admin.users') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.users') ? 'bg-amber-400/15 text-amber-300 font-semibold ring-1 ring-amber-400/30' : 'text-slate-400 hover:bg-white/[0.05] hover:text-slate-100' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.users') ? 'text-amber-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Pengguna & Peran
                </a>
            @endif
        </nav>

        <div class="p-3.5 border-t border-white/[0.06] bg-[#0C0E12]">
            <div class="flex items-center gap-3 px-2 py-1.5 rounded-xl bg-white/[0.03]">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-teal-400 to-sky-600 text-white flex items-center justify-center font-bold text-xs tracking-wider shadow-sm">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[13px] font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                    <div class="text-[10px] font-mono uppercase tracking-widest text-amber-400/90">{{ auth()->user()->role }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}" title="Keluar">
                    @csrf
                    <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:bg-white/10 hover:text-white transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar (LogiSphere Clean Floating Header) -->
        <header class="h-16 bg-white/85 backdrop-blur-md border-b border-slate-200/70 px-6 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div class="flex items-center gap-3.5">
                <button type="button" onclick="document.getElementById('mobile-sidebar').classList.toggle('hidden'); document.getElementById('mobile-sidebar').classList.toggle('flex');"
                        class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div>
                    <h1 class="text-[17px] font-extrabold text-slate-900 tracking-tight leading-tight">@yield('page-title', 'Menara Kontrol')</h1>
                </div>
                <span class="hidden xl:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100/90 border border-slate-200/70 font-mono text-[11px] font-medium text-slate-600 tabular-nums">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    UTC <span id="utc-clock">{{ now('UTC')->format('H:i:s') }}</span>
                </span>
            </div>

            <div class="flex items-center gap-3">
                <!-- Global Pill Search (LogiSphere Style) -->
                <form method="GET" action="{{ route('shipments.index') }}" class="hidden md:block">
                    <div class="relative">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input id="global-shipment-search" type="text" name="search" value="{{ request('search') }}" placeholder="Cari no. pengiriman..."
                               class="w-60 lg:w-72 pl-10 pr-9 py-2 rounded-full border border-slate-200/90 bg-slate-50/90 text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:border-teal-500 focus:ring-2 focus:ring-teal-500/15 outline-none transition">
                        <kbd class="hidden lg:inline-block absolute right-3 top-1/2 -translate-y-1/2 px-1.5 py-0.5 text-[10px] font-mono text-slate-400 bg-white border border-slate-200 rounded-md">/</kbd>
                    </div>
                </form>
                @php
                    $unreadNotifications = auth()->user()->appNotifications()->whereNull('read_at')->latest()->take(6)->get();
                    $unreadCount = auth()->user()->appNotifications()->whereNull('read_at')->count();
                @endphp

                <!-- In-App Notifications Dropdown -->
                <div class="relative">
                    <button type="button" onclick="document.getElementById('notif-dropdown').classList.toggle('hidden')"
                            class="relative p-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @if($unreadCount > 0)
                            <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center">
                                {{ $unreadCount }}
                            </span>
                        @endif
                    </button>

                    <div id="notif-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl border border-slate-200 z-50 overflow-hidden">
                        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Notifikasi ({{ $unreadCount }})</span>
                            @if($unreadCount > 0)
                                <form method="POST" action="{{ route('notifications.read-all') }}">
                                    @csrf
                                    <button type="submit" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Tandai semua dibaca</button>
                                </form>
                            @endif
                        </div>
                        <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                            @forelse($unreadNotifications as $notif)
                                <div class="p-3.5 hover:bg-slate-50 transition">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="text-xs font-semibold text-slate-900">{{ $notif->title }}</div>
                                        <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-slate-100 text-slate-600">{{ $notif->type }}</span>
                                    </div>
                                    <p class="text-xs text-slate-600 mt-1">{{ $notif->message }}</p>
                                    <div class="mt-2 flex items-center justify-between">
                                        @if($notif->shipment_id)
                                            <a href="{{ route('shipments.show', $notif->shipment_id) }}" class="text-[11px] font-semibold text-indigo-600 hover:underline">Lihat Pengiriman →</a>
                                        @else
                                            <span></span>
                                        @endif
                                        <form method="POST" action="{{ route('notifications.read', $notif) }}">
                                            @csrf
                                            <button type="submit" class="text-[11px] text-slate-500 hover:text-slate-800 font-medium">Tandai dibaca</button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="p-6 text-center text-xs text-slate-500">Semua sudah terbaca! Tidak ada notifikasi baru.</div>
                            @endforelse
                        </div>
                        <a href="{{ route('notifications.index') }}" class="block px-4 py-2.5 text-center text-xs font-semibold text-indigo-600 bg-slate-50 border-t border-slate-100 hover:bg-slate-100">
                            Lihat Semua Notifikasi →
                        </a>
                    </div>
                </div>

                @if(auth()->user()->isAdmin() || auth()->user()->isOperator())
                    <a href="{{ route('shipments.create') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold shadow-sm shadow-teal-600/20 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Pengiriman Baru
                    </a>
                @endif

                <!-- User Profile Pill -->
                <div class="hidden sm:flex items-center gap-2.5 pl-3 border-l border-slate-200/80">
                    <div class="w-8 h-8 rounded-full bg-[#111318] text-amber-300 flex items-center justify-center text-xs font-bold ring-2 ring-slate-100">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <span class="text-xs font-semibold text-slate-700 max-w-[130px] truncate">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        <!-- Content -->
        <main class="flex-1 p-6 max-w-[1600px] w-full mx-auto">
            @if(session('success'))
                <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <div class="font-semibold mb-1">Mohon periksa kesalahan berikut:</div>
                    <ul class="list-disc list-inside space-y-0.5 text-xs">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
<script>
    (function () {
        const clockEl = document.getElementById('utc-clock');
        if (clockEl) {
            setInterval(() => {
                const now = new Date();
                clockEl.textContent = now.toISOString().slice(11, 19);
            }, 1000);
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) {
                const search = document.getElementById('global-shipment-search');
                if (search) {
                    e.preventDefault();
                    search.focus();
                }
            }
        });
    })();
</script>
</body>
</html>
