<!DOCTYPE html>
<html lang="id" class="dark overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if(session('success'))<meta name="flash-success" content="{{ session('success') }}">@endif
    @if(session('error'))<meta name="flash-error" content="{{ session('error') }}">@endif
    <title>@yield('title', 'Admin - Siapel Kominfo Sumut')</title>
    <!-- Brand Favicons & Web App Icons -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#0284c7">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Leaflet CSS & JS globally pre-loaded for reliable geofencing maps -->
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}"  />
    <script src="{{ asset('vendor/leaflet/leaflet.js') }}" ></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <!-- Zero-Flicker Theme Detection & Application Script -->
    <script>
        (function() {
            const serverTheme = '{{ \App\Models\AppSetting::get('tema_sistem', 'dark') }}';
            const savedTheme = localStorage.getItem('siapel_theme') || serverTheme;
            if (savedTheme === 'light') {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
            } else {
                document.documentElement.classList.remove('light');
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        :root, html.dark, html:not(.light) {
            color-scheme: dark !important;
        }
        html.light {
            color-scheme: light !important;
        }

        body {
            background-color: #090D16;
            background-image: radial-gradient(ellipse at top left, rgba(6,182,212,0.08) 0%, transparent 50%), radial-gradient(ellipse at bottom right, rgba(59,130,246,0.08) 0%, transparent 50%);
            overflow-x: hidden;
            -webkit-tap-highlight-color: transparent;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        /* ── Theme Toggle Icons Visibility ── */
        html.dark .sun-icon { display: block !important; }
        html.dark .moon-icon { display: none !important; }
        html.light .sun-icon { display: none !important; }
        html.light .moon-icon { display: block !important; }

        /* ── Comprehensive Light Mode Theme Overrides ── */
        html.light body {
            background-color: #f8fafc !important;
            background-image: radial-gradient(ellipse at top left, rgba(6,182,212,0.06) 0%, transparent 50%), radial-gradient(ellipse at bottom right, rgba(59,130,246,0.06) 0%, transparent 50%) !important;
            color: #0f172a !important;
        }

        /* Sidebar in Light Mode */
        html.light aside {
            background: #ffffff !important;
            border-right: 1px solid #e2e8f0 !important;
            color: #0f172a !important;
            box-shadow: 2px 0 16px rgba(0,0,0,0.03) !important;
        }
        html.light aside .border-b,
        html.light aside .border-t {
            border-color: #e2e8f0 !important;
        }
        html.light aside a.text-slate-400 {
            color: #64748b !important;
        }
        html.light aside a.text-slate-400:hover {
            background-color: #f1f5f9 !important;
            color: #0f172a !important;
        }

        /* Header in Light Mode */
        html.light header {
            background: rgba(255, 255, 255, 0.92) !important;
            border-bottom: 1px solid #e2e8f0 !important;
            color: #0f172a !important;
            backdrop-filter: blur(16px);
        }

        /* High Contrast Action Buttons & Accents in Light Mode */
        html.light .text-cyan-300,
        html.light .text-cyan-400 {
            color: #0369a1 !important;
            font-weight: 700 !important;
        }
        html.light .bg-cyan-400\/5,
        html.light .bg-cyan-400\/10,
        html.light .bg-cyan-400\/15,
        html.light .bg-cyan-400\/20,
        html.light .bg-cyan-500\/10,
        html.light .bg-cyan-500\/20 {
            background-color: #e0f2fe !important;
            border-color: #0284c7 !important;
        }
        html.light button.bg-cyan-400\/10:hover,
        html.light a.bg-cyan-400\/10:hover {
            background-color: #bae6fd !important;
            color: #0c4a6e !important;
        }
        html.light button.bg-cyan-400,
        html.light a.bg-cyan-400,
        html.light button.bg-sky-400,
        html.light a.bg-sky-400,
        html.light button.btn-primary-action,
        html.light .btn-primary {
            background-color: #0284c7 !important;
            color: #ffffff !important;
        }
        html.light button.bg-cyan-400 *,
        html.light a.bg-cyan-400 *,
        html.light button.bg-sky-400 *,
        html.light a.bg-sky-400 *,
        html.light button.btn-primary-action *,
        html.light .btn-primary * {
            color: #ffffff !important;
        }
        html.light button.bg-cyan-400:hover,
        html.light a.bg-cyan-400:hover,
        html.light button.bg-sky-400:hover,
        html.light a.bg-sky-400:hover,
        html.light button.btn-primary-action:hover,
        html.light .btn-primary:hover {
            background-color: #0369a1 !important;
            color: #ffffff !important;
        }

        /* Cards and containers in Light Mode */
        html.light [style*="background: rgba(15,23,42"],
        html.light [style*="background: rgba(15, 23, 42"] {
            background: #ffffff !important;
            border-color: #e2e8f0 !important;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.02) !important;
        }

        /* Sub-cards and nested containers */
        html.light .bg-white\/5,
        html.light .bg-white\/\[0\.02\],
        html.light .bg-slate-900\/60,
        html.light .bg-slate-900\/80,
        html.light .bg-slate-950 {
            background-color: #f8fafc !important;
            border-color: #e2e8f0 !important;
        }

        html.light .bg-white\/10 {
            background-color: #f1f5f9 !important;
            color: #0f172a !important;
        }
        html.light .bg-white\/10:hover {
            background-color: #e2e8f0 !important;
        }
        /* Dividers in Light Mode (Ensure mobile cards & tables have crisp lines) */
        html.light .divide-white\/5 > :not([hidden]) ~ :not([hidden]),
        html.light .divide-white\/10 > :not([hidden]) ~ :not([hidden]),
        html.light .divide-white\/15 > :not([hidden]) ~ :not([hidden]),
        html.light .divide-white\/20 > :not([hidden]) ~ :not([hidden]),
        html.light .divide-slate-800 > :not([hidden]) ~ :not([hidden]),
        html.light .divide-slate-700 > :not([hidden]) ~ :not([hidden]),
        html.light [class*="divide-white"] > :not([hidden]) ~ :not([hidden]),
        html.light [class*="divide-slate"] > :not([hidden]) ~ :not([hidden]),
        html.light [class*="divide-gray"] > :not([hidden]) ~ :not([hidden]) {
            border-color: #e2e8f0 !important;
        }

        html.light select option {
            background-color: #ffffff !important;
            color: #0f172a !important;
        }

        /* Typography & High-Contrast Borders in Light Mode */
        html.light .text-white {
            color: #0f172a !important;
        }
        html.light .text-slate-100 {
            color: #0f172a !important;
        }
        html.light .text-slate-200 {
            color: #1e293b !important;
        }
        html.light .text-slate-300 {
            color: #334155 !important;
        }
        html.light .text-slate-400 {
            color: #64748b !important;
        }
        html.light .text-slate-500 {
            color: #64748b !important;
        }
        html.light .border-white\/10,
        html.light .border-white\/5,
        html.light .border-white\/15,
        html.light .border-white\/20,
        html.light .border-gray-800,
        html.light .border-gray-700,
        html.light .border-slate-800,
        html.light .border-slate-700,
        html.light [class*="border-white\/"] {
            border-color: #e2e8f0 !important;
        }

        /* Hide Leaflet watermark & attribution bar */
        .leaflet-control-attribution {
            display: none !important;
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
        }

        /* Form Controls in Light Mode */
        html.light input,
        html.light select,
        html.light textarea {
            background-color: #ffffff !important;
            border-color: #cbd5e1 !important;
            color: #0f172a !important;
            color-scheme: light !important;
        }
        html.light input[type="time"],
        html.light input[type="date"] {
            color-scheme: light !important;
            color: #0f172a !important;
        }
        html.light input[type="time"]:not(.time-input-field)::-webkit-calendar-picker-indicator,
        html.light input[type="date"]:not(.time-input-field)::-webkit-calendar-picker-indicator {
            filter: none !important;
            opacity: 0.65 !important;
            cursor: pointer !important;
        }
        html.light .time-input-field::-webkit-calendar-picker-indicator {
            opacity: 0 !important;
            position: absolute !important;
            right: 0 !important;
            top: 0 !important;
            width: 40px !important;
            height: 100% !important;
            cursor: pointer !important;
            z-index: 2 !important;
        }
        html.light input[type="time"]::-webkit-datetime-edit,
        html.light input[type="time"]::-webkit-datetime-edit-fields-wrapper,
        html.light input[type="time"]::-webkit-datetime-edit-text,
        html.light input[type="time"]::-webkit-datetime-edit-hour,
        html.light input[type="time"]::-webkit-datetime-edit-minute,
        html.light input[type="time"]::-webkit-datetime-edit-ampm-field {
            color: #0f172a !important;
        }
        html.light input:focus,
        html.light select:focus,
        html.light textarea:focus {
            border-color: #06b6d4 !important;
            box-shadow: 0 0 0 1px #06b6d4 !important;
        }
        html.light input::placeholder {
            color: #94a3b8 !important;
        }

        /* Form Controls in Dark Mode */
        html:not(.light) input[type="time"],
        html.dark input[type="time"],
        html:not(.light) input[type="date"],
        html.dark input[type="date"] {
            color-scheme: dark !important;
            color: #f8fafc !important;
        }
        html:not(.light) input[type="time"]:not(.time-input-field),
        html.dark input[type="time"]:not(.time-input-field) {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' stroke='%23ffffff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' viewBox='0 0 24 24'%3E%3Ccircle cx='12' cy='12' r='9'/%3E%3Cpath d='M12 7v5l3 3'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 10px center !important;
            background-size: 16px 16px !important;
        }
        html:not(.light) input[type="time"]:not(.time-input-field)::-webkit-calendar-picker-indicator,
        html.dark input[type="time"]:not(.time-input-field)::-webkit-calendar-picker-indicator {
            opacity: 0 !important;
            cursor: pointer !important;
        }
        html:not(.light) input[type="date"]::-webkit-calendar-picker-indicator,
        html.dark input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1) brightness(1.3) !important;
            opacity: 0.9 !important;
            cursor: pointer !important;
        }
        html:not(.light) input[type="time"]::-webkit-datetime-edit,
        html:not(.light) input[type="time"]::-webkit-datetime-edit-fields-wrapper,
        html:not(.light) input[type="time"]::-webkit-datetime-edit-text,
        html:not(.light) input[type="time"]::-webkit-datetime-edit-hour,
        html:not(.light) input[type="time"]::-webkit-datetime-edit-minute,
        html:not(.light) input[type="time"]::-webkit-datetime-edit-ampm-field,
        html.dark input[type="time"]::-webkit-datetime-edit,
        html.dark input[type="time"]::-webkit-datetime-edit-fields-wrapper,
        html.dark input[type="time"]::-webkit-datetime-edit-text,
        html.dark input[type="time"]::-webkit-datetime-edit-hour,
        html.dark input[type="time"]::-webkit-datetime-edit-minute,
        html.dark input[type="time"]::-webkit-datetime-edit-ampm-field {
            color: #f8fafc !important;
        }

        /* Tables in Light Mode */
        html.light thead {
            background-color: #f1f5f9 !important;
        }
        html.light th {
            color: #475569 !important;
        }
        html.light td {
            border-color: #e2e8f0 !important;
            color: #1e293b !important;
        }
        html.light tbody tr:hover {
            background-color: #f8fafc !important;
        }

        /* Leaflet Map in Light Mode (Full-Color OSM Tiles) */
        html.light .leaflet-container {
            background-color: #f8fafc !important;
        }
        html.light .leaflet-tile {
            filter: none !important; /* Full-color, crisp, normal OSM tiles in light mode */
        }
        html.light .leaflet-popup-content-wrapper,
        html.light .leaflet-popup-tip {
            background: #ffffff !important;
            color: #0f172a !important;
            border: 1px solid #cbd5e1 !important;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1) !important;
        }
        html.light .leaflet-control-zoom a {
            background: #ffffff !important;
            color: #0284c7 !important;
            border: 1px solid #cbd5e1 !important;
        }

        /* Modal & Dialog Containers in Light Mode */
        html.light [style*="background: #0f172a"],
        html.light [style*="background:#0f172a"] {
            background: #ffffff !important;
            border-color: #e2e8f0 !important;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15) !important;
        }

        /* Mobile Bottom Nav (Strict Horizontal Layout & Dual Theme) */
        .admin-mobile-nav {
            display: flex;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: space-around !important;
            width: 100% !important;
        }
        @media (min-width: 1024px) {
            .admin-mobile-nav {
                display: none !important;
            }
        }
        .admin-mobile-nav .admin-nav-item {
            flex: 1 1 0% !important;
            min-width: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
        }
        html.light .admin-mobile-nav {
            background: rgba(255, 255, 255, 0.96) !important;
            border-top: 1px solid #e2e8f0 !important;
            box-shadow: 0 -4px 16px rgba(0,0,0,0.03) !important;
        }
        html.light .admin-mobile-nav .admin-nav-item {
            color: #64748b !important;
        }
        html.light .admin-mobile-nav .admin-nav-item:hover {
            color: #0284c7 !important;
        }
        html.light .admin-mobile-nav .admin-nav-item.text-cyan-400 {
            color: #0284c7 !important;
        }

        /* Mobile Bottom Nav in Light Mode */
        html.light nav.fixed.bottom-0 {
            background: rgba(255, 255, 255, 0.96) !important;
            border-top: 1px solid #e2e8f0 !important;
            box-shadow: 0 -4px 16px rgba(0,0,0,0.03) !important;
        }
        html.light nav.fixed.bottom-0 a.text-slate-500 {
            color: #64748b !important;
        }
        html.light nav.fixed.bottom-0 a:hover {
            color: #0284c7 !important;
        }

        /* Custom Confirm Dialog in Light Mode */
        html.light #sc-box {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.15) !important;
        }
        html.light #sc-title {
            color: #0f172a !important;
        }
        html.light #sc-msg {
            color: #475569 !important;
        }
        html.light #sc-cancel {
            border: 1px solid #cbd5e1 !important;
            color: #475569 !important;
            background: #f8fafc !important;
        }
        html.light #sc-cancel:hover {
            background: #f1f5f9 !important;
        }

        /* ── Admin Logout Button (Unified High-Contrast in 2 Modes) ── */
        .admin-logout-btn {
            background-color: rgba(244, 63, 94, 0.1);
            border: 1px solid rgba(244, 63, 94, 0.25);
            color: #fb7185;
            transition: all 0.2s ease;
        }
        .admin-logout-btn:hover {
            background-color: rgba(244, 63, 94, 0.2);
            color: #fda4af;
        }
        html.light .admin-logout-btn {
            background-color: #fff1f2 !important;
            border: 1px solid #fecdd3 !important;
            color: #e11d48 !important;
            box-shadow: 0 1px 3px rgba(225, 29, 72, 0.08) !important;
        }
        html.light .admin-logout-btn:hover {
            background-color: #ffe4e6 !important;
            border-color: #fda4af !important;
            color: #be123c !important;
        }
    </style>
</head>
<body class="min-h-screen font-jakarta text-slate-100 antialiased overflow-x-hidden">

    <!-- ── Brief Modern Loading Screen (Diskominfo Enterprise, Non-AI) ── -->
    <div id="siapel-page-loader" class="siapel-loader-overlay">
        <div class="siapel-loader-top-bar"></div>
        <div class="siapel-loader-content">
            <div class="siapel-spinner-box">
                <svg class="siapel-spinner-ring" viewBox="0 0 50 50">
                    <circle class="siapel-spinner-track" cx="25" cy="25" r="20" fill="none" stroke-width="3.5"/>
                    <circle class="siapel-spinner-thumb" cx="25" cy="25" r="20" fill="none" stroke-width="3.5" stroke-linecap="round"/>
                </svg>
                <div class="siapel-spinner-logo">
                    <img src="{{ asset('favicon.svg') }}" alt="Logo" class="w-6 h-6 object-contain">
                </div>
            </div>
            <div class="siapel-loader-text">
                <span class="siapel-loader-title">SIAPEL SUMUT</span>
                <span class="siapel-loader-subtitle">Memuat data presensi...</span>
            </div>
        </div>
    </div>

<div x-data="{ sidebarOpen: false }" class="min-h-screen flex w-full overflow-x-hidden">

    <!-- Overlay mobile -->
    <div
        x-show="sidebarOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="sidebarOpen = false"
        class="fixed inset-0 bg-black/70 backdrop-blur-sm z-40 lg:hidden"
    ></div>

    <!-- Sidebar (Desktop Mode - Always Visible on Left) -->
    <aside
        class="hidden lg:flex lg:fixed lg:inset-y-0 lg:left-0 lg:z-30 w-64 flex-col justify-between overflow-y-auto"
        style="background: rgba(9,13,22,0.98); border-right: 1px solid rgba(255,255,255,0.08);"
    >
        <div>
            <!-- Brand -->
            <div class="p-6 border-b border-white/10 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-cyan-500/20 flex items-center justify-center border border-cyan-400/30">
                        <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-white text-sm">Siapel Admin</p>
                        <p class="text-[11px] text-slate-400">Kominfo Sumut</p>
                    </div>
                </div>
                <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="p-4 space-y-1.5">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider px-3 mb-2">Menu Utama</p>

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-cyan-500/20 text-cyan-400 border border-cyan-400/30' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                    </svg>
                    <span class="text-sm font-medium">Dashboard</span>
                </a>

                <a href="{{ route('admin.rekap') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.rekap') ? 'bg-cyan-500/20 text-cyan-400 border border-cyan-400/30' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span class="text-sm font-medium">Rekap Presensi</span>
                </a>

                <a href="{{ route('admin.hari-penting.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.hari-penting.*') ? 'bg-cyan-500/20 text-cyan-400 border border-cyan-400/30' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="text-sm font-medium">Hari Penting</span>
                </a>

                <a href="{{ route('admin.personel') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.personel*') ? 'bg-cyan-500/20 text-cyan-400 border border-cyan-400/30' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span class="text-sm font-medium">Data SDM</span>
                </a>

                <a href="{{ route('admin.pengaturan') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.pengaturan') ? 'bg-cyan-500/20 text-cyan-400 border border-cyan-400/30' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="text-sm font-medium">Pengaturan Sistem</span>
                </a>
            </nav>
        </div>

        <!-- Footer User & Logout -->
        <div class="p-4 border-t border-white/10">
            <div class="flex items-center gap-3 px-3 py-2 mb-2">
                @if(auth()->user()->face_photo_path)
                    <div class="w-8 h-8 rounded-full overflow-hidden ring-1 ring-cyan-400/40 flex-shrink-0">
                        <img src="{{ asset('storage/' . auth()->user()->face_photo_path) }}" class="w-full h-full object-cover" alt="Avatar">
                    </div>
                @else
                    <div class="w-8 h-8 rounded-full bg-cyan-500/20 text-cyan-400 font-bold text-xs flex items-center justify-center border border-cyan-400/30 flex-shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                @endif
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-slate-400">Administrator</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" data-turbo="false" data-siapel-confirm data-confirm-type="logout" data-confirm-title="Keluar dari SIAPEL" data-confirm-msg="Anda yakin ingin logout dari sesi admin? Sesi aktif akan diakhiri." data-confirm-ok="Ya, Logout">
                @csrf
                <button type="submit" class="admin-logout-btn w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-x-hidden lg:pl-64">

        <!-- Top Header -->
        <header class="h-14 sm:h-16 border-b border-white/10 px-3.5 sm:px-6 flex items-center justify-between flex-shrink-0" style="background: rgba(9,13,22,0.85); backdrop-filter: blur(16px);">
            <div class="flex items-center gap-2.5 sm:gap-3">
                <button class="hidden lg:hidden text-slate-400 p-1" aria-hidden="true">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div>
                    <h1 class="text-xs sm:text-base font-bold text-white leading-tight">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-[10px] sm:text-[11px] text-slate-400 hidden sm:block">@yield('page-subtitle', 'Siapel Diskominfo Sumut')</p>
                </div>
            </div>
            <div class="flex items-center gap-1.5 sm:gap-2">
                <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-emerald-400 animate-pulse" title="Sistem Aktif"></span>
                <span class="text-[10px] sm:text-xs font-mono font-medium text-slate-300">{{ now('Asia/Jakarta')->format('d/m/Y') }}</span>
            </div>
        </header>

        <!-- Main Body Content -->
        <main class="flex-1 p-3 sm:p-5 lg:p-6 pb-24 sm:pb-28 lg:pb-8 overflow-x-hidden">
            @yield('content')
        </main>
    </div>
</div>

<!-- Mobile Bottom Navigation (Strict 5 items horizontal row with SDM in center) -->
<nav class="admin-mobile-nav fixed bottom-0 left-0 right-0 z-30 flex lg:hidden border-t border-white/10" style="flex-direction: row !important; align-items: center !important; justify-content: space-around !important; background: rgba(9,13,22,0.96); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); padding-top: 6px; padding-bottom: max(10px, env(safe-area-inset-bottom));">
    <!-- 1. Beranda -->
    <a href="{{ route('admin.dashboard') }}" class="admin-nav-item flex-1 flex flex-col items-center justify-center py-1 text-center transition-all {{ request()->routeIs('admin.dashboard') ? 'text-cyan-400 font-bold' : 'text-slate-400 hover:text-white' }}">
        <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
        <span class="text-[10px] leading-tight">Beranda</span>
    </a>

    <!-- 2. Rekap -->
    <a href="{{ route('admin.rekap') }}" class="admin-nav-item flex-1 flex flex-col items-center justify-center py-1 text-center transition-all {{ request()->routeIs('admin.rekap*') ? 'text-cyan-400 font-bold' : 'text-slate-400 hover:text-white' }}">
        <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <span class="text-[10px] leading-tight">Rekap</span>
    </a>

    <!-- 3. SDM (Tepat di Tengah) -->
    <a href="{{ route('admin.personel') }}" class="admin-nav-item flex-1 flex flex-col items-center justify-center py-1 text-center transition-all {{ request()->routeIs('admin.personel*') ? 'text-cyan-400 font-bold' : 'text-slate-400 hover:text-white' }}">
        <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        <span class="text-[10px] leading-tight font-bold">SDM</span>
    </a>

    <!-- 4. Acara -->
    <a href="{{ route('admin.hari-penting.index') }}" class="admin-nav-item flex-1 flex flex-col items-center justify-center py-1 text-center transition-all {{ request()->routeIs('admin.hari-penting.*') ? 'text-cyan-400 font-bold' : 'text-slate-400 hover:text-white' }}">
        <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <span class="text-[10px] leading-tight">Acara</span>
    </a>

    <!-- 5. Setelan -->
    <a href="{{ route('admin.pengaturan') }}" class="admin-nav-item flex-1 flex flex-col items-center justify-center py-1 text-center transition-all {{ request()->routeIs('admin.pengaturan*') ? 'text-cyan-400 font-bold' : 'text-slate-400 hover:text-white' }}">
        <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        <span class="text-[10px] leading-tight">Setelan</span>
    </a>
</nav>

<script>
    window.setSiapelTheme = function(theme) {
        if (theme === 'light') {
            document.documentElement.classList.remove('dark');
            document.documentElement.classList.add('light');
        } else {
            document.documentElement.classList.remove('light');
            document.documentElement.classList.add('dark');
        }
        localStorage.setItem('siapel_theme', theme);
        window.dispatchEvent(new CustomEvent('siapel-theme-changed', { detail: { theme: theme } }));
    };

    window.toggleSiapelTheme = function() {
        const isLight = document.documentElement.classList.contains('light');
        window.setSiapelTheme(isLight ? 'dark' : 'light');
    };
</script>

<!-- ═══ SIAPEL CUSTOM CONFIRM DIALOG ═══ -->
<div id="sc-backdrop" style="display:none;position:fixed;inset:0;z-index:99998;background:rgba(0,0,0,0.65);backdrop-filter:blur(6px);align-items:center;justify-content:center;padding:1rem" onclick="if(event.target===this)window._scReject&&window._scReject()">
    <div id="sc-box" style="max-width:360px;width:100%;transform:scale(0.92);transition:transform 0.18s cubic-bezier(.34,1.56,.64,1);background:rgba(13,18,30,0.98);border-radius:1.25rem;padding:1.5rem;box-shadow:0 25px 60px rgba(0,0,0,.7);border:1px solid rgba(255,255,255,.08)">
        <div style="display:flex;align-items:flex-start;gap:0.75rem;margin-bottom:1.25rem">
            <div id="sc-icon" style="width:2.5rem;height:2.5rem;border-radius:0.75rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.1rem"></div>
            <div style="flex:1;min-width:0">
                <p id="sc-title" style="font-weight:700;font-size:0.875rem;color:#f1f5f9;line-height:1.3;margin:0"></p>
                <p id="sc-msg" style="font-size:0.75rem;color:#94a3b8;margin-top:0.25rem;line-height:1.5;margin-bottom:0"></p>
            </div>
        </div>
        <div style="display:flex;gap:0.625rem">
            <button id="sc-cancel" onclick="window._scReject&&window._scReject()" style="flex:1;padding:0.625rem 1rem;border-radius:0.75rem;border:1px solid rgba(255,255,255,.12);background:transparent;font-size:0.75rem;font-weight:600;color:#cbd5e1;cursor:pointer;transition:all 0.15s" onmouseover="this.style.background='rgba(255,255,255,.07)'" onmouseout="this.style.background='transparent'">Batal</button>
            <button id="sc-ok" style="flex:1;padding:0.625rem 1rem;border-radius:0.75rem;border:none;font-size:0.75rem;font-weight:700;color:#fff;cursor:pointer;transition:all 0.15s"></button>
        </div>
    </div>
</div>

<!-- ═══ SIAPEL CONFIRM + TOAST JS ═══ -->
<script>
(function(){
    var bd=document.getElementById('sc-backdrop'),
        box=document.getElementById('sc-box'),
        ico=document.getElementById('sc-icon'),
        ttl=document.getElementById('sc-title'),
        msg=document.getElementById('sc-msg'),
        okBtn=document.getElementById('sc-ok');

    function closeConfirm(){bd.style.display='none';box.style.transform='scale(0.92)';document.removeEventListener('keydown',_esc);}
    function _esc(e){if(e.key==='Escape'){window._scReject&&window._scReject();}}

    window._scReject=null;
    window.siapelConfirm=function(opts){
        opts=opts||{};
        var svgIcons={
            danger: '<svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>',
            warning: '<svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>',
            reset: '<svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>',
            logout: '<svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>',
            info: '<svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
        };
        var iconBg={danger:'rgba(239,68,68,.15)',warning:'rgba(245,158,11,.15)',reset:'rgba(245,158,11,.15)',logout:'rgba(239,68,68,.15)',info:'rgba(99,102,241,.15)'};
        var okBg={danger:'#dc2626',warning:'#d97706',reset:'#d97706',logout:'#dc2626',info:'#4f46e5'};
        var okHover={danger:'#b91c1c',warning:'#b45309',reset:'#b45309',logout:'#b91c1c',info:'#4338ca'};
        var t=opts.type||'danger';
        ico.innerHTML=svgIcons[t]||svgIcons.warning;
        ico.style.background=iconBg[t]||iconBg.danger;
        ttl.textContent=opts.title||'Konfirmasi';
        msg.textContent=opts.message||'Yakin ingin melanjutkan?';
        okBtn.textContent=opts.okLabel||'Ya, Lanjutkan';
        okBtn.style.background=okBg[t]||okBg.danger;
        okBtn.onmouseover=function(){this.style.background=okHover[t];};
        okBtn.onmouseout=function(){this.style.background=okBg[t];};
        bd.style.display='flex';
        setTimeout(function(){box.style.transform='scale(1)';},10);
        document.addEventListener('keydown',_esc);
        window._scReject=function(){closeConfirm();opts.onCancel&&opts.onCancel();};
        okBtn.onclick=function(){closeConfirm();opts.onConfirm&&opts.onConfirm();};
    };

    // ── Form Submit Interceptor ─────────────────────────────────────
    document.addEventListener('submit',function(e){
        var f=e.target;
        if(!f.dataset.siapelConfirm) return;
        e.preventDefault();
        window.siapelConfirm({
            type:f.dataset.confirmType||'danger',
            title:f.dataset.confirmTitle||'Konfirmasi Aksi',
            message:f.dataset.confirmMsg||'Yakin ingin melanjutkan?',
            okLabel:f.dataset.confirmOk||'Ya, Lanjutkan',
            onConfirm:function(){f.removeAttribute('data-siapel-confirm');f.submit();}
        });
    },true);

    // ── High-Contrast Dynamic Toast System (Light & Dark Mode) ────
    var tw=document.createElement('div');
    tw.setAttribute('style','position:fixed;top:1rem;right:1rem;z-index:99999;display:flex;flex-direction:column;gap:0.5rem;pointer-events:none;max-width:320px;width:calc(100vw - 2rem)');
    document.body.appendChild(tw);
    window.siapelToast=function(message,type,duration){
        type=type||'success';duration=duration||1000;
        var isLight=document.documentElement.classList.contains('light');
        var s={
            success: isLight 
                ? { b: '#059669', bg: '#059669', i: '✓', c: '#ffffff', icBg: 'rgba(255,255,255,0.25)', shadow: '0 8px 24px rgba(5,150,105,.4)' }
                : { b: 'rgba(52,211,153,.4)', bg: 'rgba(6,78,59,.96)', i: '✓', c: '#34d399', icBg: 'rgba(52,211,153,.2)', shadow: '0 8px 24px rgba(0,0,0,.6)' },
            error: isLight
                ? { b: '#dc2626', bg: '#dc2626', i: '✕', c: '#ffffff', icBg: 'rgba(255,255,255,0.25)', shadow: '0 8px 24px rgba(220,38,38,.4)' }
                : { b: 'rgba(248,113,113,.4)', bg: 'rgba(136,19,55,.96)', i: '✕', c: '#f87171', icBg: 'rgba(248,113,113,.2)', shadow: '0 8px 24px rgba(0,0,0,.6)' },
            warning: isLight
                ? { b: '#d97706', bg: '#d97706', i: '!', c: '#ffffff', icBg: 'rgba(255,255,255,0.25)', shadow: '0 8px 24px rgba(217,119,6,.4)' }
                : { b: 'rgba(251,191,36,.4)', bg: 'rgba(120,53,15,.96)', i: '!', c: '#fbbf24', icBg: 'rgba(251,191,36,.2)', shadow: '0 8px 24px rgba(0,0,0,.6)' },
            info: isLight
                ? { b: '#0284c7', bg: '#0284c7', i: 'ℹ', c: '#ffffff', icBg: 'rgba(255,255,255,0.25)', shadow: '0 8px 24px rgba(2,132,199,.4)' }
                : { b: 'rgba(56,189,248,.4)', bg: 'rgba(12,74,110,.96)', i: 'ℹ', c: '#38bdf8', icBg: 'rgba(56,189,248,.2)', shadow: '0 8px 24px rgba(0,0,0,.6)' }
        }[type] || { b: '#0284c7', bg: '#0284c7', i: 'ℹ', c: '#ffffff', icBg: 'rgba(255,255,255,0.25)', shadow: '0 8px 24px rgba(2,132,199,.4)' };

        var el=document.createElement('div');
        el.setAttribute('style','pointer-events:auto;display:flex;align-items:center;gap:0.625rem;padding:0.75rem 1rem;border-radius:0.875rem;border:1.5px solid '+s.b+';background:'+s.bg+';backdrop-filter:blur(16px);box-shadow:'+s.shadow+';opacity:0;transform:translateX(110%);transition:opacity 0.22s,transform 0.22s cubic-bezier(.34,1.56,.64,1)');
        var txtColor = isLight ? s.c : '#f8fafc';
        el.innerHTML='<span style="width:1.35rem;height:1.35rem;border-radius:50%;background:'+s.icBg+';display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:900;color:'+s.c+';flex-shrink:0">'+s.i+'</span><span style="font-size:0.75rem;font-weight:700;color:'+txtColor+';flex:1;line-height:1.4">'+message+'</span>';
        tw.appendChild(el);
        requestAnimationFrame(function(){requestAnimationFrame(function(){el.style.opacity='1';el.style.transform='translateX(0)';});});
        setTimeout(function(){
            el.style.opacity='0';el.style.transform='translateX(110%)';
            setTimeout(function(){el.parentNode&&el.parentNode.removeChild(el);},280);
        },duration);
    };

    // ── Fast Dismissal for Page Loader ──
    function dismissSiapelLoader() {
        var el = document.getElementById('siapel-page-loader');
        if (!el || el.classList.contains('siapel-loader-hidden')) return;
        el.classList.add('siapel-loader-hidden');
        setTimeout(function() {
            if (el && el.parentNode) el.parentNode.removeChild(el);
        }, 320);
    }
    if (document.readyState === 'complete') {
        dismissSiapelLoader();
    } else {
        window.addEventListener('load', function() {
            setTimeout(dismissSiapelLoader, 100);
        });
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(dismissSiapelLoader, 150);
        });
    }
    setTimeout(dismissSiapelLoader, 450); // Safety fallback

    // Flash session toasts
    document.addEventListener('DOMContentLoaded',function(){
        var sf=document.querySelector('meta[name="flash-success"]');
        var ef=document.querySelector('meta[name="flash-error"]');
        if(sf&&sf.getAttribute('content')) setTimeout(function(){window.siapelToast(sf.getAttribute('content'),'success',1000);},200);
        if(ef&&ef.getAttribute('content')) setTimeout(function(){window.siapelToast(ef.getAttribute('content'),'error',1000);},200);
    });
})();
</script>

@stack('scripts')
</body>
</html>
