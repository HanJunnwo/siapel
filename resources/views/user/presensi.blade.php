<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Presensi Mandiri – SIAPEL Diskominfo Sumut</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Leaflet for Geofence Map -->
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}" />
    <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>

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

        .leaflet-container { background-color: #0b1120 !important; font-family: inherit !important; }
        .leaflet-control-attribution { display: none !important; opacity: 0 !important; visibility: hidden !important; pointer-events: none !important; }
        .leaflet-tile { filter: brightness(0.65) invert(1) contrast(2.8) hue-rotate(205deg) saturate(0.2) !important; }
        .user-geo-pin, .office-geo-pin { background: transparent !important; border: none !important; }
        :root {
            --bg: #090d16;
            --card: #111827;
            --border: #1f2937;
            --cyan: #06b6d4;
            --teal: #14b8a6;
            --red: #ef4444;
            --green: #22c55e;
            --amber: #f59e0b;
        }
        html.light {
            --bg: #f8fafc;
            --card: #ffffff;
            --border: #e2e8f0;
        }
        html.light body {
            background-color: var(--bg);
            color: #0f172a;
        }
        /* All Main Container Cards in Light Mode */
        html.light [style*="background:#0f172a"],
        html.light [style*="background: #0f172a"] {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.02) !important;
            color: #0f172a !important;
        }
        /* Inner Sub-cards / Wells in Light Mode */
        html.light [style*="background:#111827"],
        html.light [style*="background: #111827"] {
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            color: #0f172a !important;
        }
        html.light .leaflet-container { background-color: #f8fafc !important; }
        html.light .leaflet-tile { filter: none !important; }
        html.light .bottom-nav {
            background: rgba(255, 255, 255, 0.96) !important;
            border-top: 1px solid #e2e8f0 !important;
            box-shadow: 0 -4px 16px rgba(0,0,0,0.03) !important;
        }
        html.light .bottom-nav .nav-item {
            color: #64748b !important;
        }
        html.light .bottom-nav .nav-item.text-cyan-400 {
            color: #0284c7 !important;
        }

        /* Typography & Headings in Light Mode */
        html.light .text-white { color: #0f172a !important; }
        html.light .text-slate-100 { color: #0f172a !important; }
        html.light .text-slate-200 { color: #1e293b !important; }
        html.light .text-slate-300 { color: #334155 !important; }
        html.light .text-slate-400 { color: #64748b !important; }
        html.light .text-slate-500 { color: #64748b !important; }
        html.light .text-gray-200 { color: #1e293b !important; }
        html.light .text-gray-300 { color: #334155 !important; }
        html.light .text-gray-400 { color: #64748b !important; }
        html.light .text-gray-500 { color: #64748b !important; }
        html.light .text-gray-600 { color: #94a3b8 !important; }
        html.light .bg-slate-900, html.light .bg-slate-950 { background-color: #f1f5f9 !important; }
        html.light .border-white\/10, html.light .border-white\/5, html.light .border-gray-800 { border-color: #e2e8f0 !important; }
        html.light header.border-b { border-bottom-color: #e2e8f0 !important; }

        /* Clock in Light Mode */
        html.light .clock-h { color: #0f172a !important; font-weight: 800; }
        html.light .clock-s { color: #64748b !important; }

        /* White text preservation for buttons, badges, overlays */
        html.light .nav-center-btn,
        html.light .nav-center-btn *,
        html.light button[style*="linear-gradient"],
        html.light button[style*="linear-gradient"] *,
        html.light .header-user-avatar,
        html.light .header-user-avatar *,
        html.light #liveness-overlay,
        html.light #liveness-overlay * {
            color: #ffffff !important;
        }

        /* Header Badges */
        html.light .header-role-badge {
            background: #e0f2fe !important;
            color: #0369a1 !important;
            border-color: #bae6fd !important;
            font-weight: 700 !important;
        }
        html.light .header-sisa-badge {
            background: #dcfce7 !important;
            color: #15803d !important;
            border-color: #bbf7d0 !important;
            font-weight: 700 !important;
        }
        html.light .header-wib-badge {
            background: #f1f5f9 !important;
            border-color: #e2e8f0 !important;
            color: #475569 !important;
        }

        /* Step Chips */
        html.light .chip {
            background: #ffffff !important;
            border-width: 1.5px !important;
        }
        html.light .chip.step-in-radius {
            background: #ecfdf5 !important;
            border-color: #6ee7b7 !important;
            color: #065f46 !important;
        }
        html.light .chip.step-in-radius .chip-num {
            background: #d1fae5 !important;
            color: #047857 !important;
        }
        html.light .chip.step-out-radius {
            background: #fef2f2 !important;
            border-color: #fca5a5 !important;
            color: #991b1b !important;
        }
        html.light .chip.step-out-radius .chip-num {
            background: #fee2e2 !important;
            color: #b91c1c !important;
        }
        html.light .chip.step-face-active {
            background: #f0f9ff !important;
            border-color: #7dd3fc !important;
            color: #0369a1 !important;
        }
        html.light .chip.step-face-active .chip-num {
            background: #e0f2fe !important;
            color: #0284c7 !important;
        }
        html.light .chip.step-face-disabled {
            background: #f8fafc !important;
            border-color: #cbd5e1 !important;
            color: #64748b !important;
        }
        html.light .chip.step-face-disabled .chip-num {
            background: #e2e8f0 !important;
            color: #64748b !important;
        }

        /* Warning Banner */
        html.light [style*="rgba(245,158,11"] {
            background: #fffbeb !important;
            border-color: #fde68a !important;
        }
        html.light [style*="rgba(245,158,11"] p {
            color: #92400e !important;
        }

        /* Location Card & Map Callouts */
        html.light .location-status-badge.in-radius {
            background: #ecfdf5 !important;
            border-color: #a7f3d0 !important;
            color: #065f46 !important;
        }
        html.light .location-status-badge.out-radius {
            background: #fef2f2 !important;
            border-color: #fecaca !important;
            color: #991b1b !important;
        }
        html.light .location-refresh-btn {
            background-color: #f0f9ff !important;
            color: #0369a1 !important;
            font-weight: 700 !important;
            border-top: 1px solid #e2e8f0 !important;
        }
        html.light .location-refresh-btn:hover {
            background-color: #e0f2fe !important;
            color: #0c4a6e !important;
        }
        html.light .map-status-pill {
            background: #ffffff !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08) !important;
        }
        html.light .map-status-pill.in-radius {
            border-color: #059669 !important;
            color: #065f46 !important;
        }
        html.light .map-status-pill.out-radius {
            border-color: #dc2626 !important;
            color: #991b1b !important;
        }

        /* Inactive session banner */
        html.light .no-session-banner {
            background: #f8fafc !important;
            border-color: #cbd5e1 !important;
            color: #64748b !important;
        }

        /* Biometric Icon */
        html.light .biometric-empty-icon {
            background: #fef3c7 !important;
            border-color: #fde68a !important;
        }
        html.light .biometric-empty-icon svg {
            color: #b45309 !important;
        }

        /* ── SESSION CARDS IN LIGHT MODE ───────────────────────── */
        /* "Terkunci" text — make it visible dark slate instead of faded gray-600 */
        html.light .text-gray-600 { color: #64748b !important; }

        /* Session card row (Belum / Terkunci state) in light */
        html.light [style*="background:rgba(6,182,212,.08)"] {
            background: rgba(6, 182, 212, 0.08) !important;
            border-color: rgba(6, 182, 212, 0.35) !important;
        }

        /* "Terkunci" badge text – make readable */
        html.light span.text-gray-600 { color: #475569 !important; font-weight: 600 !important; }

        /* Session card icon bg (inactive/locked clock) */
        html.light [style*="background:rgba(55,65,81,.3)"] {
            background: #f1f5f9 !important;
        }

        /* Attendance status badge (Tercatat) in today feed */
        html.light .attendance-status-badge {
            background: #dcfce7 !important;
            color: #15803d !important;
            border: 1px solid #86efac !important;
        }

        /* "Perbarui Data Wajah" link button in light */
        html.light a[class*="text-amber-700"],
        html.light a[class*="bg-amber-50"] {
            background: #fffbeb !important;
            border-color: #fcd34d !important;
            color: #92400e !important;
            font-weight: 700 !important;
        }
        html.light a[class*="text-amber-700"]:hover,
        html.light a[class*="bg-amber-50"]:hover {
            background: #fef3c7 !important;
        }

        /* Biometric photo ring */
        html.light .ring-teal-500\/40 { --tw-ring-color: rgba(20, 184, 166, 0.5) !important; }

        /* "Lihat Agenda →" link in light */
        html.light a.text-cyan-400 { color: #0284c7 !important; }
        html.light a.text-cyan-400:hover { color: #0369a1 !important; }

        /* Today's attendance card rows */
        html.light [style*="background:#14532d"] {
            background: #dcfce7 !important;
            color: #15803d !important;
        }

        /* Toast Notifications in Light Mode - High Contrast & Thick Border */
        html.light #toast.success {
            background: #ecfdf5 !important;
            border: 2px solid #059669 !important;
            color: #065f46 !important;
            font-weight: 700 !important;
            box-shadow: 0 10px 25px -5px rgba(5, 150, 105, 0.2) !important;
        }
        html.light #toast.error {
            background: #fff1f2 !important;
            border: 2px solid #e11d48 !important;
            color: #9f1239 !important;
            font-weight: 700 !important;
            box-shadow: 0 10px 25px -5px rgba(225, 29, 72, 0.2) !important;
        }
        html.light #toast.info {
            background: #f0f9ff !important;
            border: 2px solid #0284c7 !important;
            color: #0c4a6e !important;
            font-weight: 700 !important;
            box-shadow: 0 10px 25px -5px rgba(2, 132, 199, 0.2) !important;
        }

        /* Result Card in Light Mode */
        html.light .result-card {
            background: #ffffff !important;
            border-color: #e2e8f0 !important;
            box-shadow: 0 25px 60px rgba(0,0,0,.15) !important;
        }
        html.light .result-card h3 {
            color: #0f172a !important;
        }
        html.light .result-card p {
            color: #475569 !important;
        }
        * { -webkit-tap-highlight-color: transparent; }
        body {
            background-color: var(--bg);
            font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
            color: #f3f4f6;
            min-height: 100dvh;
        }

        /* ── UNIFIED HEADER BACK BUTTON ──────────────────────────── */
        .header-back-btn {
            background: #111827;
            border: 1px solid #1f2937;
            color: #94a3b8;
            transition: all 0.2s ease;
        }
        .header-back-btn:hover {
            background: #1e293b;
            color: #ffffff;
            border-color: #334155;
        }
        html.light .header-back-btn {
            background: #f1f5f9 !important;
            border: 1px solid #e2e8f0 !important;
            color: #334155 !important;
            box-shadow: none !important;
        }
        html.light .header-back-btn:hover {
            background: #e2e8f0 !important;
            color: #0f172a !important;
            border-color: #cbd5e1 !important;
        }

        /* ── CLOCK ──────────────────────────────────────────────────── */
        .clock-h { font-size: clamp(2.4rem, 10vw, 4.2rem); font-weight: 800; letter-spacing: -2px; line-height: 1; }
        .clock-s { font-size: clamp(1.2rem, 4.5vw, 2rem); font-weight: 600; color: #6b7280; vertical-align: super; margin-left: 2px; }

        /* ── STEP CHIPS ─────────────────────────────────────────────── */
        .chip { display: flex; align-items: center; gap: 6px; padding: 6px 10px; border-radius: 999px; font-size: .75rem; font-weight: 600; border: 1.5px solid; flex: 1; min-width: 0; transition: all .2s; }
        .chip-num { width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: .68rem; font-weight: 700; flex-shrink: 0; }

        /* ── BOTTOM NAV ─────────────────────────────────────────────── */
        .bottom-nav {
            background: rgba(13, 17, 23, .95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-top: 1px solid var(--border);
        }
        .nav-item {
            display: flex; flex-direction: column; align-items: center; gap: 2px;
            padding: 4px 6px; cursor: pointer; text-decoration: none; transition: color .15s;
        }
        .nav-item span { font-size: .62rem; font-weight: 600; }
        .nav-item svg { width: 1.25rem; height: 1.25rem; }
        .nav-center-btn {
            width: 48px; height: 48px; border-radius: 50%;
            background: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 50%, #14b8a6 100%);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 16px rgba(6, 182, 212, .45), 0 3px 12px rgba(0, 0, 0, .35);
            margin-top: -18px;
            position: relative;
            transition: transform .15s, box-shadow .15s;
        }
        .nav-center-btn svg { width: 1.35rem; height: 1.35rem; }
        .nav-center-btn:active { transform: scale(.93); }
        .nav-center-btn.is-out-radius {
            background: linear-gradient(135deg, #f43f5e 0%, #e11d48 50%, #be123c 100%) !important;
            box-shadow: 0 0 16px rgba(225, 29, 72, .5), 0 3px 12px rgba(0, 0, 0, .35) !important;
        }

        /* ── MAIN ACTION CTA BUTTON ─────────────────────────────────── */
        .btn-main-action {
            position: relative;
            cursor: pointer;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.25);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .btn-main-action:active {
            transform: scale(0.985);
        }
        .btn-main-action * {
            color: #ffffff !important;
        }

        /* 1. Out of Radius (Vibrant Rose-Crimson Gradient) */
        .btn-main-action.is-out-radius {
            background: linear-gradient(135deg, #f43f5e 0%, #e11d48 50%, #be123c 100%) !important;
            box-shadow: 0 8px 25px rgba(225, 29, 72, 0.35), 0 2px 8px rgba(0, 0, 0, 0.2) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
        }
        .btn-main-action.is-out-radius:hover {
            box-shadow: 0 12px 30px rgba(225, 29, 72, 0.5) !important;
            filter: brightness(1.04);
        }

        /* 2. In Radius (Cyan-Teal Gradient) */
        .btn-main-action.is-in-radius {
            background: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 50%, #14b8a6 100%) !important;
            box-shadow: 0 8px 25px rgba(6, 182, 212, 0.35), 0 2px 8px rgba(0, 0, 0, 0.2) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
        }
        .btn-main-action.is-in-radius:hover {
            box-shadow: 0 12px 30px rgba(6, 182, 212, 0.5) !important;
            filter: brightness(1.04);
        }

        /* 3. Locating & Submitting (Deep Ocean Blue Gradient) */
        .btn-main-action.is-locating,
        .btn-main-action.is-submitting {
            background: linear-gradient(135deg, #0284c7 0%, #0891b2 100%) !important;
            box-shadow: 0 8px 20px rgba(8, 145, 178, 0.3) !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
        }

        /* Light Mode Specific Overrides for CTA Button */
        html.light .btn-main-action,
        html.light .btn-main-action * {
            color: #ffffff !important;
        }
        html.light .btn-main-action.is-out-radius {
            background: linear-gradient(135deg, #f43f5e 0%, #e11d48 50%, #be123c 100%) !important;
            box-shadow: 0 8px 25px rgba(225, 29, 72, 0.35) !important;
        }
        html.light .btn-main-action.is-in-radius {
            background: linear-gradient(135deg, #0284c7 0%, #06b6d4 50%, #0d9488 100%) !important;
            box-shadow: 0 8px 25px rgba(2, 132, 199, 0.35) !important;
        }
        html.light .nav-center-btn.is-out-radius {
            box-shadow: 0 0 20px rgba(225, 29, 72, .45), 0 4px 12px rgba(0, 0, 0, .1) !important;
        }

        /* ── LIVENESS OVERLAY ───────────────────────────────────────── */
        #liveness-overlay {
            position: fixed; inset: 0; background: #000; z-index: 9999;
            display: flex; flex-direction: column;
        }
        #liveness-video { width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1); }
        #liveness-canvas { display: none; }
        .camera-corners::before, .camera-corners::after,
        .camera-corners span::before, .camera-corners span::after {
            content: ''; position: absolute; width: 48px; height: 48px; border-color: var(--cyan); border-style: solid; pointer-events: none;
        }
        .camera-corners::before { top: 16px; left: 16px; border-width: 3px 0 0 3px; border-radius: 10px 0 0 0; }
        .camera-corners::after  { bottom: 16px; right: 16px; border-width: 0 3px 3px 0; border-radius: 0 0 10px 0; }
        .camera-corners span::before { top: 16px; right: 16px; border-width: 3px 3px 0 0; border-radius: 0 10px 0 0; }
        .camera-corners span::after  { bottom: 16px; left: 16px; border-width: 0 0 3px 3px; border-radius: 0 0 0 10px; }

        /* ── BIOMETRIC SCANNER (Face ID style) ── */
        .biometric-oval {
            width: 230px;
            height: 300px;
            border-radius: 50%;
            position: relative;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            border: 3px solid rgba(6, 182, 212, 0.8);
            box-shadow: 0 0 25px rgba(6, 182, 212, 0.35) inset, 0 0 20px rgba(6, 182, 212, 0.4);
            overflow: hidden;
        }
        .biometric-oval.is-detected {
            border-color: #22c55e !important;
            box-shadow: 0 0 35px rgba(34, 197, 94, 0.5) inset, 0 0 30px rgba(34, 197, 94, 0.6) !important;
            transform: scale(1.02);
        }
        .biometric-scan-line {
            position: absolute;
            left: 0; right: 0; height: 3px;
            background: linear-gradient(90deg, transparent, #22d3ee, #38bdf8, transparent);
            box-shadow: 0 0 12px #22d3ee;
            animation: bio-scan 2.2s ease-in-out infinite alternate;
        }
        .biometric-oval.is-detected .biometric-scan-line {
            background: linear-gradient(90deg, transparent, #4ade80, #22c55e, transparent);
            box-shadow: 0 0 16px #22c55e;
            animation-duration: 0.8s;
        }
        .biometric-oval.is-warning {
            border-color: #f59e0b !important;
            box-shadow: 0 0 30px rgba(245, 158, 11, 0.45) inset, 0 0 25px rgba(245, 158, 11, 0.5) !important;
        }
        .biometric-oval.is-warning .biometric-scan-line {
            background: linear-gradient(90deg, transparent, #fbbf24, #f59e0b, transparent) !important;
            box-shadow: 0 0 16px #f59e0b !important;
        }
        @keyframes bio-scan {
            0% { top: 5%; opacity: 0.4; }
            50% { opacity: 1; }
            100% { top: 92%; opacity: 0.4; }
        }

        .liveness-dot { width: 8px; height: 8px; border-radius: 50%; background: #374151; transition: all .3s; }
        .liveness-dot.active { background: var(--cyan); transform: scale(1.3); }
        .liveness-dot.done   { background: var(--green); }

        /* ── TOAST ──────────────────────────────────────────────────── */
        #toast {
            position: fixed; top: 1rem; left: 50%; transform: translateX(-50%) translateY(-120%);
            z-index: 10000; min-width: 280px; max-width: 380px;
            padding: 14px 18px; border-radius: 16px;
            font-size: .85rem; font-weight: 600;
            display: flex; align-items: flex-start; gap: 10px;
            transition: transform .35s cubic-bezier(.34, 1.56, .64, 1), opacity .3s;
            opacity: 0; box-shadow: 0 20px 40px rgba(0,0,0,.6);
        }
        #toast.show { transform: translateX(-50%) translateY(0); opacity: 1; }
        #toast.success { background: #0f2d1a; border: 1px solid #22c55e60; color: #4ade80; }
        #toast.error   { background: #2d1515; border: 1px solid #ef444460; color: #fca5a5; }
        #toast.info    { background: #0c1f33; border: 1px solid #38bdf860; color: #7dd3fc; }

        /* ── RESULT OVERLAY ─────────────────────────────────────────── */
        #result-overlay {
            position: fixed; inset: 0; background: rgba(0, 0, 0, .8); z-index: 9998;
            display: flex; align-items: center; justify-content: center;
            backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
        }
        .result-card {
            background: #111827; border-radius: 28px; padding: 32px 24px;
            text-align: center; max-width: 360px; width: 90%;
            border: 1px solid var(--border); box-shadow: 0 25px 60px rgba(0,0,0,.7);
        }

        /* ── PULSE ──────────────────────────────────────────────────── */
        @keyframes pulse-ring {
            0%   { box-shadow: 0 0 0 0 rgba(34, 197, 94, .5); }
            70%  { box-shadow: 0 0 0 10px rgba(34, 197, 94, 0); }
            100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }
        .pulse-green { animation: pulse-ring 1.5s infinite; }
    </style>
</head>
<body x-data="absenPage()" x-init="init()" class="text-white lg:pl-64">
    @include('user.partials.desktop-sidebar')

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
                <span class="siapel-loader-subtitle">Menyiapkan presensi...</span>
            </div>
        </div>
    </div>

{{-- ══════════════════════════════════════════════════════════
     TOAST NOTIFICATION
══════════════════════════════════════════════════════════ --}}
<div id="toast" role="alert">
    <svg id="toast-icon" class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"></svg>
    <p id="toast-msg" class="leading-relaxed"></p>
</div>

{{-- ══════════════════════════════════════════════════════════
     SUCCESS / FAIL RESULT MODAL OVERLAY
══════════════════════════════════════════════════════════ --}}
<div id="result-overlay" x-show="showResult" x-cloak @click.self="closeResultModal()" @keydown.escape.window="if(showResult) closeResultModal()">
    <div class="result-card" x-show="showResult" x-transition>
        <!-- Success Case -->
        <template x-if="resultSuccess">
            <div>
                <div class="result-icon-circle w-20 h-20 rounded-full mx-auto mb-4 flex items-center justify-center pulse-green">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-1" x-text="isMagangBelumMulai ? 'Data Biometrik Terdaftar!' : 'Absensi Berhasil!'"></h3>
                <p class="result-msg text-sm mb-4 leading-relaxed" x-text="resultMessage"></p>
                <div class="result-detail-box rounded-2xl p-4 mb-4 text-left space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="detail-label font-medium" x-text="isMagangBelumMulai ? 'Status Akun:' : 'Waktu Tercatat:'"></span>
                        <span class="detail-val-time font-bold font-mono" x-text="resultCheckinTime"></span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="detail-label font-medium" x-text="isMagangBelumMulai ? 'Verifikasi:' : 'Jarak Lokasi:'"></span>
                        <span class="detail-val-dist font-bold" x-text="resultDistance"></span>
                    </div>
                </div>
                <img x-show="resultFotoUrl" :src="resultFotoUrl" class="result-selfie-img w-24 h-24 rounded-2xl object-cover mx-auto mb-4 shadow-md" alt="Selfie absen" x-on:error="$el.style.display='none'">
                <button @click="closeResultModal()"
                        class="result-btn-submit w-full py-3.5 rounded-2xl font-bold text-sm shadow-lg transition active:scale-95">
                    Selesai & Muat Ulang
                </button>
            </div>
        </template>
        <!-- Error / Mismatch Case -->
        <template x-if="!resultSuccess">
            <div>
                <div class="result-icon-circle-error w-20 h-20 rounded-full mx-auto mb-4 flex items-center justify-center">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-1">Absensi Gagal</h3>
                <p class="result-msg-error text-sm mb-5 leading-relaxed" x-text="resultMessage"></p>
                <button @click="showResult=false"
                        class="result-btn-retry w-full py-3.5 rounded-2xl font-bold text-sm transition active:scale-95">
                    Coba Lagi
                </button>
            </div>
        </template>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════
     LIVENESS CAMERA OVERLAY (Mirip Battuta HRIS Gambar 1)
══════════════════════════════════════════════════════════ --}}
<div id="liveness-overlay" x-show="showLiveness" x-cloak>
    <!-- Top Bar -->
    <div class="flex items-center justify-between px-4 py-3 flex-shrink-0" style="background:rgba(0,0,0,.85);border-bottom:1px solid rgba(255,255,255,.08);">
        <button @click="closeLiveness()" class="w-10 h-10 rounded-full flex items-center justify-center hover:bg-white/10 transition"
                style="background:rgba(255,255,255,.1);">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <div class="text-center">
            <p class="text-sm font-bold text-white" x-text="livenessTitle"></p>
            <p class="text-xs text-cyan-400 font-mono mt-0.5" x-text="clockH+':'+clockM+':'+clockS + ' WIB'"></p>
        </div>
        <div class="w-10"></div>
    </div>

    <!-- Modern Biometric Status Header -->
    <div class="px-4 py-2.5 flex-shrink-0" style="background:rgba(0,0,0,.92);">
        <div class="rounded-2xl px-4 py-3 transition-colors duration-300"
             :style="(isRegistrationOnly ? (faceDetected && faceNotOccluded && eyesOpen) : livenessBlinkDone)
                ? 'background:#062316;border:1px solid rgba(34,197,94,.6);box-shadow:0 0 15px rgba(34,197,94,.2);'
                : ((faceDetected && (!faceNotOccluded || !eyesOpen))
                    ? 'background:#241408;border:1px solid rgba(245,158,11,.6);box-shadow:0 0 15px rgba(245,158,11,.2);'
                    : 'background:#1a1f29;border:1px solid rgba(6,182,212,.35);')">

            <div class="flex items-center gap-3">
                <!-- Biometric Animated Icon Indicator -->
                <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 transition-all duration-300"
                     :style="(isRegistrationOnly ? (faceDetected && faceNotOccluded && eyesOpen) : livenessBlinkDone)
                        ? 'background:rgba(34,197,94,.2);border:1.5px solid #22c55e;'
                        : ((faceDetected && (!faceNotOccluded || !eyesOpen))
                            ? 'background:rgba(245,158,11,.2);border:1.5px solid #f59e0b;'
                            : 'background:rgba(6,182,212,.2);border:1.5px solid rgba(6,182,212,.5);')">
                    <template x-if="(isRegistrationOnly ? (faceDetected && faceNotOccluded && eyesOpen) : livenessBlinkDone)">
                        <svg class="w-5 h-5 text-green-400 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </template>
                    <template x-if="!(isRegistrationOnly ? (faceDetected && faceNotOccluded && eyesOpen) : livenessBlinkDone) && (faceDetected && (!faceNotOccluded || !eyesOpen))">
                        <svg class="w-5 h-5 text-amber-400 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </template>
                    <template x-if="!(isRegistrationOnly ? (faceDetected && faceNotOccluded && eyesOpen) : livenessBlinkDone) && !(faceDetected && (!faceNotOccluded || !eyesOpen))">
                        <svg class="w-5 h-5 text-cyan-300 animate-pulse" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 8V6a2 2 0 0 1 2-2h2"/><path d="M4 16v2a2 2 0 0 0 2 2h2"/><path d="M16 4h2a2 2 0 0 1 2 2v2"/><path d="M16 20h2a2 2 0 0 0 2-2v-2"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </template>
                </div>

                <div class="flex-1 min-w-0">
                    <p class="text-xs sm:text-sm font-bold text-white leading-tight flex items-center gap-2">
                        <span x-text="scannerGuidance"></span>
                    </p>
                    <p class="text-[11px] sm:text-xs text-gray-400 mt-0.5 truncate" x-text="scannerSubGuidance"></p>
                </div>

                <!-- Progress Circle -->
                <div class="flex items-center gap-2 flex-shrink-0">
                    <div class="w-9 h-9 rounded-full relative flex items-center justify-center font-bold text-xs"
                         :class="(isRegistrationOnly ? (faceDetected && faceNotOccluded && eyesOpen) : livenessBlinkDone) ? 'text-green-400' : 'text-slate-500'">
                        <svg class="w-9 h-9 -rotate-90 absolute inset-0" viewBox="0 0 36 36">
                            <path class="text-slate-800" stroke-width="3" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <path :class="(isRegistrationOnly ? (faceDetected && faceNotOccluded && eyesOpen) : livenessBlinkDone) ? 'text-green-400' : 'text-cyan-400'"
                                  :stroke-dasharray="faceHoldProgress + ', 100'"
                                  stroke-width="3.5" stroke-linecap="round" stroke="currentColor" fill="none"
                                  d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        </svg>
                        <span x-text="faceHoldProgress + '%'" class="text-[9px] font-mono"></span>
                    </div>
                </div>
            </div>

            <!-- REGISTRASI WAJAH: 3 Real-time Checklist Badges -->
            <template x-if="isRegistrationOnly || !faceRegistered">
                <div class="grid grid-cols-3 gap-2 mt-2 pt-2 border-t border-white/10 text-[10px] text-center font-bold">
                    <div class="py-1 px-1.5 rounded-lg flex items-center justify-center gap-1 transition-all"
                         :class="faceDetected ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40' : 'bg-white/5 text-slate-400 border border-white/10'">
                        <span x-text="faceDetected ? '✓' : '•'"></span> Wajah Pas
                    </div>
                    <div class="py-1 px-1.5 rounded-lg flex items-center justify-center gap-1 transition-all"
                         :class="faceNotOccluded ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40' : 'bg-rose-500/20 text-rose-300 border border-rose-500/40'">
                        <span x-text="faceNotOccluded ? '✓' : '✕'"></span> Tanpa Masker
                    </div>
                    <div class="py-1 px-1.5 rounded-lg flex items-center justify-center gap-1 transition-all"
                         :class="eyesOpen ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40' : 'bg-amber-500/20 text-amber-300 border border-amber-500/40'">
                        <span x-text="eyesOpen ? '✓' : '✕'"></span> Mata Terbuka
                    </div>
                </div>
            </template>

            <!-- ABSENSI: Active Blink Anti-Spoofing Challenge Banner -->
            <template x-if="!isRegistrationOnly && faceRegistered">
                <div class="mt-2 pt-2 border-t border-white/10 flex items-center justify-between text-xs">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs"
                             :class="livenessBlinkDone ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/40' : 'bg-cyan-500/20 text-cyan-400 border border-cyan-500/40 animate-pulse'">
                            <span x-show="!livenessBlinkDone">•</span>
                            <span x-show="livenessBlinkDone">✓</span>
                        </div>
                        <div>
                            <p class="font-bold text-[11px] sm:text-xs" :class="livenessBlinkDone ? 'text-emerald-400' : 'text-cyan-300'"
                               x-text="livenessBlinkDone ? 'Wajah Terverifikasi (Menghadap Depan)' : (faceDetected ? 'Lihat lurus ke kamera...' : 'Mendeteksi wajah...')"></p>
                        </div>
                    </div>
                    <div class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold"
                         :class="livenessBlinkDone ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-amber-500/20 text-amber-300 border border-amber-500/30'">
                        <span x-text="livenessBlinkDone ? 'LOLOS' : 'ANTI-FOTO'"></span>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Camera Feed Viewfinder -->
    <div class="flex-1 relative overflow-hidden bg-black cursor-pointer" @click="capturePhotoAndProcess()" title="Ketuk layar kamera untuk ambil foto">
        <video id="liveness-video" autoplay playsinline muted></video>
        <canvas id="liveness-canvas"></canvas>
        <!-- Corner brackets -->
        <div class="camera-corners absolute inset-0 pointer-events-none"><span></span></div>
        <!-- Center face oval guide with iPhone Face ID style pulse border & scan line -->
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
            <div class="biometric-oval"
                 :class="{
                    'is-detected': (isRegistrationOnly ? (faceDetected && faceNotOccluded && eyesOpen) : livenessBlinkDone),
                    'is-warning': (faceDetected && (!faceNotOccluded || !eyesOpen))
                 }">
                <!-- Moving Laser Scan Line -->
                <div class="biometric-scan-line"></div>
                <!-- Crosshairs overlay -->
                <div class="absolute inset-0 flex items-center justify-center opacity-30">
                    <div class="w-10 h-0.5 bg-cyan-400"></div>
                </div>
            </div>
        </div>
        <!-- Processing Spinner Overlay -->
        <div x-show="isSubmitting || isRegisteringFace" class="absolute inset-0 flex items-center justify-center" style="background:rgba(0,0,0,.75);backdrop-filter:blur(4px);">
            <div class="text-center px-4">
                <svg class="w-14 h-14 text-cyan-400 animate-spin mx-auto mb-3" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                <p class="text-white font-bold text-base" x-text="isRegisteringFace ? 'Mendaftarkan Wajah Biometrik...' : 'Memverifikasi Biometrik & Jarak...'"></p>
                <p class="text-xs text-gray-400 mt-1">Mohon jangan menutup aplikasi</p>
            </div>
        </div>
    </div>

    <!-- Bottom Action Bar -->
    <div class="flex-shrink-0 px-4 py-3 flex items-center justify-between gap-3" style="background:rgba(0,0,0,.88);border-top:1px solid rgba(255,255,255,.08);">
        <div class="flex items-center gap-2 min-w-0">
            <span class="w-2.5 h-2.5 rounded-full"
                  :class="(isRegistrationOnly ? (faceDetected && faceNotOccluded && eyesOpen) : livenessBlinkDone) ? 'bg-green-400 animate-ping' : ((faceDetected && (!faceNotOccluded || !eyesOpen)) ? 'bg-amber-400 animate-bounce' : 'bg-cyan-400 animate-pulse')"></span>
            <p class="text-xs sm:text-sm text-gray-300 truncate"
               x-text="(isRegistrationOnly ? (faceDetected && faceNotOccluded && eyesOpen) : livenessBlinkDone) ? 'Kriteria lolos! Mengambil foto...' : ((faceDetected && (!faceNotOccluded || !eyesOpen)) ? 'Kriteria belum lengkap' : (isRegistrationOnly ? 'Arahkan wajah ke lingkaran' : 'Menunggu kedipan mata asli...'))"></p>
        </div>
        <!-- Manual Instant Shutter button -->
        <button @click.stop="capturePhotoAndProcess()"
                :disabled="isSubmitting || isRegisteringFace"
                class="px-4 py-2.5 rounded-xl font-bold text-xs sm:text-sm text-white flex items-center gap-2 shadow-lg transition hover:opacity-95 active:scale-95 flex-shrink-0 cursor-pointer"
                :style="(isRegistrationOnly ? (faceDetected && faceNotOccluded && eyesOpen) : livenessBlinkDone) ? 'background:linear-gradient(135deg, #10b981, #059669);' : 'background:linear-gradient(135deg, #0ea5e9, #06b6d4);'">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span x-text="(isRegistrationOnly ? (faceDetected && faceNotOccluded && eyesOpen) : livenessBlinkDone) ? 'Ambil Sekarang' : 'Ambil Foto'"></span>
        </button>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════
     RESPONSIVE MAIN CONTAINER (Mobile full-width, Desktop 2-column)
══════════════════════════════════════════════════════════ --}}
<div class="min-h-screen flex flex-col justify-between pb-24 md:pb-8">
    <div class="max-w-6xl w-full mx-auto px-3.5 sm:px-6 pt-3.5 sm:pt-5 pb-4 sm:pb-6">

        <!-- Top Bar Desktop/Tablet Header -->
        <header class="flex items-center justify-between mb-4 sm:mb-6 pb-3 sm:pb-4 border-b border-gray-800">
            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                <a href="{{ route('user.dashboard') }}"
                   class="header-back-btn w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl flex items-center justify-center transition flex-shrink-0"
                   title="Kembali ke Beranda">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5 sm:gap-2 flex-wrap">
                        <h1 class="font-bold text-sm sm:text-lg text-white leading-tight truncate">{{ auth()->user()->name }}</h1>
                        <span class="header-role-badge text-[10px] sm:text-xs px-2 py-0.5 rounded-full font-semibold flex-shrink-0"
                              style="background:#0c1f33;color:#38bdf8;border:1px solid #0ea5e940;">
                            {{ auth()->user()->tipe_user_label }}
                        </span>
                    </div>
                    <p class="text-[11px] sm:text-xs text-gray-400 mt-0.5 truncate">
                        @if(auth()->user()->isPegawai())
                            NIP: {{ auth()->user()->nip ?? '-' }}
                        @elseif(auth()->user()->isAhliBidang())
                            No. Kontrak: {{ auth()->user()->nomor_kontrak ?? auth()->user()->nim_nisn ?? '-' }}
                        @else
                            NIM: {{ auth()->user()->nim_nisn ?? '-' }}
                        @endif
                        · Terminal Presensi
                    </p>
                </div>
            </div>

            <!-- Header Right Badges -->
            <div class="hidden sm:flex items-center gap-3">
                @if(auth()->user()->hasContractPeriod())
                    @php $sisa = auth()->user()->sisaHariMagang(); @endphp
                    <span class="header-sisa-badge text-xs px-3 py-1.5 rounded-xl font-semibold"
                          style="background:#0f2d1a;color:#4ade80;border:1px solid #22c55e40;">
                        Sisa {{ $sisa ?? 0 }} Hari {{ auth()->user()->isAhliBidang() ? 'Kontrak' : 'Magang' }}
                    </span>
                @endif
            </div>
        </header>

        <!-- Responsive Grid Layout: Left Column = Main Terminal, Right Column = Widgets -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6">

            <!-- ── LEFT COLUMN: Absensi Terminal ──────────────────── -->
            <div class="lg:col-span-7 flex flex-col">
                <div class="rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 md:p-6" style="background:#0f172a;border:1px solid #1e293b;box-shadow:0 20px 40px rgba(0,0,0,.5);">

                    <!-- Clock Section -->
                    <div class="mb-3.5 sm:mb-4">
                        <div class="flex items-baseline gap-0">
                            <span class="clock-h text-white font-mono" x-text="clockH + '.' + clockM"></span>
                            <span class="clock-s font-mono" x-text="'.' + clockS"></span>
                        </div>
                        <p class="text-xs sm:text-sm font-medium mt-1 text-gray-400">
                            @if($todayAttendances->count())
                                <span class="text-emerald-500 font-bold">Sudah absen masuk hari ini</span> · WIB
                            @else
                                <span style="color:#94a3b8;">Belum absen masuk</span> · WIB
                            @endif
                        </p>
                    </div>

                    <!-- Step Chips -->
                    @if($isMagangBelumMulai)
                    <div class="flex gap-2 sm:gap-3 mb-3.5 sm:mb-4">
                        <div class="chip step-face-active border-cyan-500/40 text-cyan-400"
                             style="background:rgba(6,182,212,.08)">
                            <div class="chip-num" style="background:rgba(6,182,212,.2);color:#22d3ee">1</div>
                            <span class="truncate">{{ auth()->user()->hasFaceRegistered() ? 'Wajah Terdaftar' : 'Pendaftaran Biometrik' }}</span>
                        </div>
                        <div class="chip step-face-disabled border-gray-700 text-gray-500"
                             style="background:rgba(55,65,81,.2)">
                            <div class="chip-num" style="background:rgba(55,65,81,.5);color:#4b5563">2</div>
                            <span class="truncate">Mulai: {{ auth()->user()->tanggal_mulai_magang ? auth()->user()->tanggal_mulai_magang->locale('id')->translatedFormat('d M Y') : '-' }}</span>
                        </div>
                    </div>
                    @else
                    <div class="flex gap-2 sm:gap-3 mb-3.5 sm:mb-4">
                        <div class="chip"
                             :class="latitude === null ? 'border-gray-700 text-gray-400' : (inRadius ? 'step-in-radius border-green-500/40 text-green-400' : 'step-out-radius border-red-500/40 text-red-400')"
                             :style="latitude === null ? 'background:rgba(55,65,81,.2)' : (inRadius ? 'background:rgba(34,197,94,.08)' : 'background:rgba(239,68,68,.08)')">
                            <div class="chip-num"
                                 :style="latitude === null ? 'background:rgba(55,65,81,.5);color:#9ca3af' : (inRadius ? 'background:rgba(34,197,94,.2);color:#4ade80' : 'background:rgba(239,68,68,.2);color:#f87171')">1</div>
                            <span class="truncate" x-text="latitude === null ? (isRequestingPermissions ? 'Izin GPS...' : 'Cek lokasi...') : (inRadius ? 'Dalam radius' : 'Di luar radius')"></span>
                        </div>
                        <div class="chip"
                             :class="inRadius ? 'step-face-active border-cyan-500/40 text-cyan-400' : 'step-face-disabled border-gray-700 text-gray-500'"
                             :style="inRadius ? 'background:rgba(6,182,212,.08)' : 'background:rgba(55,65,81,.2)'">
                            <div class="chip-num"
                                 :style="inRadius ? 'background:rgba(6,182,212,.2);color:#22d3ee' : 'background:rgba(55,65,81,.5);color:#4b5563'">2</div>
                            <span class="truncate">Verifikasi wajah</span>
                        </div>
                    </div>
                    @endif

                    <!-- Warning Box jika di luar radius -->
                    <div x-show="!inRadius && distance !== '--' && latitude !== null" x-cloak
                         class="mb-3.5 sm:mb-4 rounded-xl sm:rounded-2xl p-3 sm:p-4 flex items-start gap-2.5 sm:gap-3"
                         style="background:rgba(245,158,11,.08);border:1px solid rgba(245,158,11,.35);">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 mt-0.5 flex-shrink-0" style="color:#f59e0b;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <p class="text-xs sm:text-sm leading-relaxed" style="color:#fcd34d;">
                            Anda terdeteksi <strong x-text="distance + ' m'"></strong> dari titik kantor. Batas radius absen <strong>{{ $settings['radius_maksimal'] ?? 50 }} m</strong>. Absensi akan ditolak di luar radius ini.
                        </p>
                    </div>

                    <!-- Location Card + Live Geofence Mini Map -->
                    <div class="mb-4 sm:mb-5 rounded-xl sm:rounded-2xl overflow-hidden" style="background:#111827;border:1px solid #1f2937;">
                        <!-- Info Row -->
                        <div class="p-3 sm:p-4">
                            <div class="flex items-start gap-2.5 sm:gap-3">
                                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5"
                                     :style="latitude === null ? 'background:rgba(6,182,212,.12)' : (inRadius ? 'background:rgba(20,184,166,.15)' : 'background:rgba(239,68,68,.12)')">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" :class="latitude === null ? 'text-cyan-400' : (inRadius ? 'text-teal-400' : 'text-red-400')"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-bold text-xs sm:text-sm text-white">Dinas Kominfo Provinsi Sumatera Utara</p>
                                    <p class="text-[11px] sm:text-xs text-gray-400 mt-0.5">
                                        <span x-text="gpsPermissionDenied ? 'Izin akses GPS belum aktif di browser' : (latitude === null ? 'Menghubungkan GPS kantor...' : distance + ' m dari titik kantor')"></span>
                                        <span x-show="accuracy !== '--' && latitude !== null" x-cloak class="ml-1">· akurasi ±<span x-text="accuracy"></span> m</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Mini Geofence Map -->
                        <div class="relative" style="border-top:1px solid rgba(255,255,255,.05);">
                            <div id="userGeoMap" style="height:200px;width:100%;background:#0b1120;"></div>

                            <!-- Status Badge saat GPS sedang dicari -->
                            <div class="map-status-pill absolute top-2 left-2 z-10 flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-[10px] font-bold backdrop-blur-md"
                                 style="background:rgba(6,182,212,.2);border:1px solid rgba(6,182,212,.5);color:#22d3ee;"
                                 x-show="latitude === null" x-cloak>
                                <span class="w-2 h-2 rounded-full bg-cyan-400 animate-ping"></span>
                                <span>Mendeteksi Lokasi GPS...</span>
                            </div>

                            <!-- Status Badge saat koordinat GPS terkunci -->
                            <div class="map-status-pill absolute top-2 left-2 z-10 flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-[10px] font-bold backdrop-blur-md"
                                 :class="inRadius ? 'in-radius' : 'out-radius'"
                                 :style="inRadius
                                     ? 'background:rgba(20,184,166,.2);border:1px solid rgba(20,184,166,.5);color:#34d399;'
                                     : 'background:rgba(239,68,68,.2);border:1px solid rgba(239,68,68,.5);color:#f87171;'"
                                 x-show="latitude !== null" x-cloak>
                                <span x-text="inRadius ? 'Dalam Radius' : 'Di Luar Radius'"></span>
                                <span class="opacity-70" x-text="distance + 'm'"></span>
                            </div>

                            <!-- Notifikasi jika izin GPS diblokir di browser -->
                            <div x-show="gpsPermissionDenied" x-cloak
                                 class="absolute top-2 left-2 right-2 z-20 flex items-center justify-between gap-2 px-3 py-1.5 rounded-xl text-[11px] font-medium backdrop-blur-md bg-red-500/20 border border-red-500/40 text-red-300">
                                <span>Izin lokasi diblokir browser. Aktifkan di ikon gembok URL browser.</span>
                                <button @click="startFastGpsLock(true)" class="underline font-bold text-white flex-shrink-0 cursor-pointer">Coba Lagi</button>
                            </div>
                        </div>

                        <!-- Refresh Button -->
                        <div style="border-top:1px solid rgba(255,255,255,.05);">
                            <button @click="refreshLocation()" :disabled="isLocating"
                                    class="location-refresh-btn w-full flex items-center justify-center gap-2 py-3 text-sm font-semibold transition hover:bg-white/5 disabled:opacity-40"
                                    style="color:#9ca3af;">
                                <svg class="w-4 h-4" :class="isLocating ? 'animate-spin' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                <span x-text="isLocating ? 'Memperbarui lokasi GPS...' : 'Perbarui Lokasi GPS'"></span>
                            </button>
                        </div>
                    </div>

                    <!-- Main Action CTA Button (Smiling Face ID Scanner Icon / Out of Radius Alert) -->
                    <div>
                        @if(!auth()->user()->hasFaceRegistered())
                            <div class="space-y-2.5 sm:space-y-3">
                                <button @click="openFaceRegistrationEarly()"
                                        :disabled="isSubmitting || isRegisteringFace"
                                        class="btn-main-action is-in-radius w-full rounded-xl sm:rounded-2xl py-3.5 sm:py-4 flex items-center justify-center gap-2.5 sm:gap-3 font-bold text-white text-xs sm:text-base shadow-lg transition-all cursor-pointer"
                                        style="background: linear-gradient(135deg, #0284c7 0%, #06b6d4 100%);">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 flex-shrink-0 text-white animate-pulse" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 8V6a2 2 0 0 1 2-2h2"/><path d="M4 16v2a2 2 0 0 0 2 2h2"/><path d="M16 4h2a2 2 0 0 1 2 2v2"/><path d="M16 20h2a2 2 0 0 0 2-2v-2"/>
                                        <line x1="9" y1="10" x2="9.01" y2="10" stroke-width="3"/><line x1="15" y1="10" x2="15.01" y2="10" stroke-width="3"/><path d="M9.5 15a3.5 3.5 0 0 0 5 0"/>
                                    </svg>
                                    <span>Daftarkan Wajah Biometrik</span>
                                </button>
                                <p class="text-[11px] sm:text-xs text-center text-amber-400 font-medium leading-relaxed">
                                    Wajah biometrik Anda belum terdaftar atau baru saja di-reset oleh Admin. Silakan daftarkan wajah Anda sekarang agar dapat melakukan presensi.
                                </p>
                            </div>
                        @elseif($isMagangBelumMulai && !$canAbsenNow)
                            <div class="rounded-xl sm:rounded-2xl p-3 sm:p-4 text-center border"
                                 style="background:rgba(6,182,212,.06);border-color:rgba(6,182,212,.3);">
                                    <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] sm:text-xs font-bold mb-1.5"
                                         style="background:rgba(34,197,94,.15);color:#4ade80;border:1px solid rgba(34,197,94,.3);">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span>Wajah Biometrik Siap</span>
                                    </div>
                                    <h4 class="text-xs sm:text-sm font-bold text-white">{{ auth()->user()->isAhliBidang() ? 'Masa Kontrak Belum Dimulai' : 'Masa Magang Belum Dimulai' }}</h4>
                                    <p class="text-[11px] sm:text-xs text-gray-400 mt-1 max-w-sm mx-auto leading-relaxed">
                                        Dimulai pada <strong>{{ auth()->user()->tanggal_mulai_magang ? auth()->user()->tanggal_mulai_magang->locale('id')->translatedFormat('d F Y') : '-' }}</strong> (Sisa {{ auth()->user()->tanggal_mulai_magang ? Carbon\Carbon::today('Asia/Jakarta')->diffInDays(auth()->user()->tanggal_mulai_magang) : 0 }} hari lagi).
                                    </p>
                                </div>
                        @elseif($isMagangSelesai)
                            <div class="rounded-xl sm:rounded-2xl p-3 sm:p-4 text-center border border-red-500/30"
                                 style="background:rgba(239,68,68,.06);">
                                <h4 class="text-xs sm:text-sm font-bold text-red-400">{{ auth()->user()->isAhliBidang() ? 'Masa Kontrak Telah Berakhir' : 'Masa Magang Telah Berakhir' }}</h4>
                                <p class="text-[11px] sm:text-xs text-gray-400 mt-1">
                                    Selesai pada {{ auth()->user()->tanggal_selesai_magang ? auth()->user()->tanggal_selesai_magang->locale('id')->translatedFormat('d F Y') : '-' }}. Terima kasih atas dedikasi Anda.
                                </p>
                            </div>
                        @elseif($canAbsenNow)
                        <button x-show="canAbsen && !sudahAbsenBerhasil"
                                @click="handleMainActionClick()"
                                :disabled="isSubmitting || !canAbsen || sudahAbsenBerhasil"
                                class="btn-main-action w-full rounded-xl sm:rounded-2xl py-3 sm:py-4 flex items-center justify-center gap-2.5 sm:gap-3 font-bold text-white text-xs sm:text-base transition-all"
                                :class="{
                                    'is-submitting': isSubmitting,
                                    'is-locating': !isSubmitting && (isLocating || latitude === null),
                                    'is-out-radius': !isSubmitting && !isLocating && latitude !== null && !inRadius,
                                    'is-in-radius': !isSubmitting && !isLocating && latitude !== null && inRadius
                                }">
                            
                            <!-- State 1: Submitting Spinner -->
                            <template x-if="isSubmitting">
                                <div class="flex items-center gap-2 sm:gap-3">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 animate-spin text-white flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    <span>Memproses Absensi...</span>
                                </div>
                            </template>

                            <!-- State 2: Belum Mendapat Koordinat (Otomatis Mendeteksi GPS) -->
                            <template x-if="!isSubmitting && latitude === null">
                                <div class="flex items-center gap-2 sm:gap-3">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 animate-spin text-white flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    <span x-text="gpsPermissionDenied ? 'Izin Lokasi Belum Aktif' : 'Mendeteksi Lokasi GPS...'"></span>
                                </div>
                            </template>

                            <!-- State 3: Sedang Memperbarui Posisi GPS -->
                            <template x-if="!isSubmitting && latitude !== null && isLocating">
                                <div class="flex items-center gap-2 sm:gap-3">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 animate-spin text-white flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    <span>Memperbarui Lokasi GPS...</span>
                                </div>
                            </template>

                            <!-- State 4: Out of Radius (Vibrant Rose-Crimson Warning Action) -->
                            <template x-if="!isSubmitting && latitude !== null && !isLocating && !inRadius">
                                <div class="flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 flex-shrink-0 text-white animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6"/>
                                    </svg>
                                    <span class="tracking-wide">Di Luar Radius Kantor</span>
                                    <span class="text-[10px] sm:text-xs px-2 py-0.5 rounded-full bg-white/25 text-white font-mono font-bold border border-white/20" x-text="distance + ' m'"></span>
                                </div>
                            </template>

                            <!-- State 5: In Radius (Cyan-Teal Success Action) -->
                            <template x-if="!isSubmitting && latitude !== null && !isLocating && inRadius">
                                <div class="flex items-center gap-2.5 sm:gap-3">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 flex-shrink-0 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 8V6a2 2 0 0 1 2-2h2"/>
                                        <path d="M4 16v2a2 2 0 0 0 2 2h2"/>
                                        <path d="M16 4h2a2 2 0 0 1 2 2v2"/>
                                        <path d="M16 20h2a2 2 0 0 0 2-2v-2"/>
                                        <line x1="9" y1="10" x2="9.01" y2="10" stroke-width="3"/>
                                        <line x1="15" y1="10" x2="15.01" y2="10" stroke-width="3"/>
                                        <path d="M9.5 15a3.5 3.5 0 0 0 5 0"/>
                                    </svg>
                                    <span x-text="{{ auth()->user()->hasFaceRegistered() ? 'false' : 'true' }} ? 'Daftarkan Wajah & Masuk' : 'Verifikasi Wajah & Masuk'"></span>
                                </div>
                            </template>

                        </button>

                        <!-- Banner Saat Berhasil Absen (Langsung Non-Aktif Tanpa Perlu Hard Reload) -->
                        <div x-show="!canAbsen || sudahAbsenBerhasil" x-cloak
                             class="no-session-banner w-full rounded-xl sm:rounded-2xl py-3.5 sm:py-4 flex items-center justify-center gap-2.5 font-bold text-gray-400 text-xs sm:text-base border border-emerald-500/30"
                             style="background:rgba(16,185,129,.06);">
                            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-emerald-400">Presensi Hari Ini Telah Selesai</span>
                        </div>
                        @else
                            @if(isset($todayHoliday) && $todayHoliday)
                            <div class="w-full rounded-xl sm:rounded-2xl p-4 text-center border border-amber-500/30"
                                 style="background:rgba(245,158,11,.08);">
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] sm:text-xs font-bold mb-1.5 bg-amber-500/20 text-amber-300 border border-amber-500/40">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                    <span>Hari Libur Nasional</span>
                                </div>
                                <h4 class="text-xs sm:text-sm font-bold text-white">{{ $todayHoliday->nama }}</h4>
                                <p class="text-[11px] sm:text-xs text-gray-400 mt-1">
                                    Presensi reguler ditiadakan bertepatan dengan Hari Libur Resmi Nasional.
                                </p>
                            </div>
                            @else
                            <div class="no-session-banner w-full rounded-xl sm:rounded-2xl py-3.5 sm:py-4 flex items-center justify-center gap-2.5 font-bold text-gray-500 text-xs sm:text-base"
                                 style="background:#111827;border:1px dashed #374151;">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                <span>Tidak Ada Sesi Absensi Aktif</span>
                            </div>
                            @endif
                        @endif
                    </div>

                </div>
            </div>

            <!-- ── RIGHT COLUMN: Schedule & History Widgets ──────── -->
            <div class="lg:col-span-5 flex flex-col gap-3.5 sm:gap-5">

                <!-- Biometric & Profile Status Card -->
                <div class="rounded-2xl sm:rounded-3xl p-3.5 sm:p-5" style="background:#0f172a;border:1px solid #1e293b;">
                    <h2 class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase tracking-wider mb-2.5 sm:mb-3">Status Biometrik Wajah</h2>
                    <div class="flex items-center gap-3 sm:gap-4">
                        @if(auth()->user()->face_photo_path)
                            <div class="w-11 h-11 sm:w-14 sm:h-14 rounded-xl sm:rounded-2xl overflow-hidden flex-shrink-0 ring-2 ring-teal-500/40">
                                <img src="{{ asset('storage/' . auth()->user()->face_photo_path) }}" class="profil-face-avatar w-full h-full object-cover" alt="Foto Wajah Terdaftar" onerror="this.style.display='none'">
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-green-400"></span>
                                    <p class="text-xs sm:text-sm font-bold text-green-400">Wajah Terdaftar</p>
                                </div>
                                <p class="text-[11px] sm:text-xs text-gray-400 mt-0.5">
                                    Terdaftar: {{ auth()->user()->face_registered_at?->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                </p>
                            </div>
                        @else
                            <div class="biometric-empty-icon w-11 h-11 sm:w-14 sm:h-14 rounded-xl sm:rounded-2xl bg-slate-100 dark:bg-gray-800 flex items-center justify-center flex-shrink-0 border border-slate-200 dark:border-gray-700">
                                <svg class="w-5 h-5 sm:w-7 sm:h-7 text-slate-400 dark:text-gray-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 8V6a2 2 0 0 1 2-2h2"/><path d="M4 16v2a2 2 0 0 0 2 2h2"/><path d="M16 4h2a2 2 0 0 1 2 2v2"/><path d="M16 20h2a2 2 0 0 0 2-2v-2"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs sm:text-sm font-bold text-amber-500 dark:text-amber-400">Belum Terdaftar</p>
                                <p class="text-[11px] sm:text-xs text-slate-500 dark:text-gray-400 mt-0.5">Wajah otomatis didaftarkan pada profil tanpa perlu GPS.</p>
                            </div>
                        @endif
                    </div>
                    @if(auth()->user()->face_photo_path)
                        <a href="{{ route('user.profil') }}?register_face=1"
                           class="mt-3 w-full py-2.5 px-3 rounded-xl sm:rounded-2xl text-xs sm:text-sm font-semibold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-slate-900/80 border border-amber-200 dark:border-white/10 hover:bg-amber-100 dark:hover:bg-amber-400/10 active:scale-95 transition-all text-center flex items-center justify-center gap-1.5 shadow-sm">
                            Perbarui Data Wajah
                        </a>
                    @else
                        <a href="{{ route('user.profil') }}?register_face=1"
                           class="mt-3 w-full py-2.5 px-3 rounded-xl sm:rounded-2xl text-xs sm:text-sm font-bold text-white shadow-md active:scale-95 transition-all text-center flex items-center justify-center gap-1.5"
                           style="background: linear-gradient(135deg, #0284c7 0%, #06b6d4 100%);">
                            Daftarkan Wajah Biometrik
                        </a>
                    @endif
                </div>

                <!-- Active Schedule Cards -->
                <div class="rounded-2xl sm:rounded-3xl p-3.5 sm:p-5" style="background:#0f172a;border:1px solid #1e293b;">
                    <div class="flex items-center justify-between mb-2.5 sm:mb-3">
                        <h2 class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase tracking-wider">Sesi Absensi Hari Ini</h2>
                        <a href="{{ route('user.agenda') }}" class="text-[11px] sm:text-xs text-cyan-400 hover:underline">Lihat Agenda →</a>
                    </div>
                    <div class="space-y-2 sm:space-y-2.5">
                        @forelse($activeSchedules as $sch)
                        @php
                            $isSessionBelumMulai = ($sch['jenis'] === 'harian' && $isMagangBelumMulai);
                            $sessionIsActive = $sch['is_active'] && !$isSessionBelumMulai && !$isMagangSelesai;
                        @endphp
                        <div class="rounded-xl sm:rounded-2xl px-3 py-2 sm:px-4 sm:py-3 flex items-center gap-2.5 sm:gap-3 transition-all {{ $sessionIsActive && !$sch['sudah_absen'] ? 'cursor-pointer hover:border-cyan-400/60' : '' }}"
                             @if($sessionIsActive && !$sch['sudah_absen'])
                             @click="selectSchedule('{{ $sch['jenis'] }}', '{{ $sch['important_day_id'] ?? '' }}')"
                             :class="(activeJenis === '{{ $sch['jenis'] }}' && String(activeHpId) === '{{ $sch['important_day_id'] ?? '' }}') ? 'ring-2 ring-cyan-400' : ''"
                             @endif
                             style="background:{{ $isSessionBelumMulai ? '#111827' : ($sessionIsActive && !$sch['sudah_absen'] ? 'rgba(6,182,212,.08)' : '#111827') }};
                                    border:1px solid {{ $isSessionBelumMulai ? '#1f2937' : ($sch['sudah_absen'] ? 'rgba(34,197,94,.3)' : ($sessionIsActive ? 'rgba(6,182,212,.4)' : '#1f2937')) }};">
                            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full flex items-center justify-center flex-shrink-0"
                                 style="background:{{ $isSessionBelumMulai ? 'rgba(55,65,81,.3)' : ($sch['sudah_absen'] ? 'rgba(34,197,94,.15)' : ($sessionIsActive ? 'rgba(6,182,212,.15)' : 'rgba(55,65,81,.3)')) }};">
                                @if($isSessionBelumMulai)
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                @elseif($sch['sudah_absen'])
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                @elseif($sessionIsActive)
                                    <div class="w-2.5 h-2.5 rounded-full bg-cyan-400 pulse-green"></div>
                                @else
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs sm:text-sm font-semibold {{ $isSessionBelumMulai ? 'text-gray-400' : ($sch['sudah_absen'] ? 'text-green-400' : ($sessionIsActive ? 'text-cyan-300' : 'text-gray-400')) }}">
                                    {{ $sch['label'] }}
                                </p>
                                <p class="text-[10px] sm:text-xs text-gray-500 mt-0.5">{{ $sch['jam_mulai'] }} – {{ $sch['jam_selesai'] }} WIB</p>
                            </div>
                            @if($isSessionBelumMulai)
                                <span class="text-[10px] sm:text-xs font-semibold px-2 py-0.5 rounded-full" style="background:rgba(245,158,11,.15);color:#fbbf24;border:1px solid rgba(245,158,11,.3);">Belum Mulai</span>
                            @elseif($isMagangSelesai)
                                <span class="text-[10px] sm:text-xs font-semibold px-2 py-0.5 rounded-full" style="background:rgba(239,68,68,.15);color:#f87171;border:1px solid rgba(239,68,68,.3);">Selesai</span>
                            @elseif($sch['sudah_absen'])
                                <span class="attendance-status-badge text-[10px] sm:text-xs font-semibold px-2 py-0.5 rounded-full" style="background:rgba(34,197,94,.12);color:#4ade80;border:1px solid rgba(34,197,94,.3);">Hadir</span>
                            @elseif($sessionIsActive)
                                <span class="text-[10px] sm:text-xs font-semibold px-2 py-0.5 rounded-full" style="background:rgba(6,182,212,.15);color:#22d3ee;border:1px solid rgba(6,182,212,.35);">AKTIF</span>
                            @else
                                <span class="text-[10px] sm:text-xs text-gray-600">Terkunci</span>
                            @endif
                        </div>
                        @empty
                        <div class="rounded-xl sm:rounded-2xl p-3 sm:p-4 text-center" style="background:#111827;border:1px solid #1f2937;">
                            <p class="text-xs text-gray-500">Tidak ada sesi absensi untuk hari ini.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Today's Attendance Feed Widget -->
                @if($todayAttendances->count())
                <div class="rounded-2xl sm:rounded-3xl p-3.5 sm:p-5" style="background:#0f172a;border:1px solid #1e293b;">
                    <div class="flex items-center justify-between mb-2.5 sm:mb-3">
                        <h2 class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase tracking-wider">Riwayat Absensi Hari Ini</h2>
                        <a href="{{ route('user.riwayat') }}" class="text-[11px] sm:text-xs text-cyan-400 hover:underline">Semua Riwayat →</a>
                    </div>
                    <div class="space-y-2 sm:space-y-3">
                        @foreach($todayAttendances as $att)
                        <div class="flex items-center gap-2.5 sm:gap-3 p-2.5 sm:p-3 rounded-xl sm:rounded-2xl" style="background:#111827;border:1px solid #1f2937;">
                            @if($att->foto_path)
                            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl overflow-hidden flex-shrink-0 ring-1 ring-green-500/30">
                                <img src="{{ asset('storage/' . $att->foto_path) }}" class="w-full h-full object-cover" alt="Selfie Absensi" onerror="this.style.display='none'">
                            </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <p class="text-xs sm:text-sm font-bold text-white">
                                    @switch($att->jenis)
                                        @case('apel') Apel Pagi @break
                                        @case('harian') Absen Masuk Harian @break
                                        @case('harian_keluar') Absen Keluar Harian @break
                                        @case('hari_penting') {{ $att->importantDay?->nama_acara ?? 'Hari Penting' }} @break
                                    @endswitch
                                </p>
                                <p class="text-[10px] sm:text-xs text-gray-400 mt-0.5">
                                    {{ \Carbon\Carbon::parse($att->checked_in_at)->setTimezone('Asia/Jakarta')->format('H:i') }} WIB
                                    @if($att->jarak_meter) · {{ $att->jarak_meter }}m @endif
                                </p>
                            </div>
                            <span class="attendance-status-badge text-[10px] sm:text-xs font-semibold px-2 py-0.5 rounded-full" style="background:#14532d;color:#4ade80;">Tercatat</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>
        </div>

    </div>
</div>

{{-- ══════════════════════════════════════════════════════════
     BOTTOM NAVIGATION (Mobile Native App Bar)
══════════════════════════════════════════════════════════ --}}
<nav class="bottom-nav fixed bottom-0 left-0 right-0 z-50 lg:hidden">
    <div class="max-w-md mx-auto flex items-center justify-around px-2 pt-2 pb-safe" style="padding-bottom:max(10px,env(safe-area-inset-bottom));">
        <!-- Beranda -->
        <a href="{{ route('user.dashboard') }}" class="nav-item text-gray-400 hover:text-gray-200">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
            <span>Beranda</span>
        </a>

        <!-- Agenda (Pengganti Cuti) -->
        <a href="{{ route('user.agenda') }}" class="nav-item text-gray-400 hover:text-gray-200">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>Agenda</span>
        </a>

        <!-- Absen Center Button (Face ID Smiling Scanner Icon) -->
        <div class="flex flex-col items-center gap-1" style="margin-top:-6px;">
            <div class="nav-center-btn"
                 @click="@if(!auth()->user()->hasFaceRegistered()) openFaceRegistrationEarly() @elseif($isMagangBelumMulai) openFaceRegistrationEarly() @else (canAbsen && !sudahAbsenBerhasil) ? handleMainActionClick() : showToast('Tidak ada sesi absensi yang aktif saat ini.', 'info') @endif"
                 :class="!inRadius && {{ auth()->user()->hasFaceRegistered() ? 'true' : 'false' }} && latitude !== null ? 'is-out-radius' : ''"
                 :style="({{ !auth()->user()->hasFaceRegistered() ? 'true' : 'false' }} || (canAbsen && !sudahAbsenBerhasil)) ? 'cursor:pointer' : 'cursor:not-allowed;opacity:.6;'">
                <!-- Smiling Face ID Icon when inRadius or registering face or waiting GPS -->
                <svg x-show="inRadius || !{{ auth()->user()->hasFaceRegistered() ? 'true' : 'false' }} || latitude === null" class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 8V6a2 2 0 0 1 2-2h2"/>
                    <path d="M4 16v2a2 2 0 0 0 2 2h2"/>
                    <path d="M16 4h2a2 2 0 0 1 2 2v2"/>
                    <path d="M16 20h2a2 2 0 0 0 2-2v-2"/>
                    <line x1="9" y1="10" x2="9.01" y2="10" stroke-width="3"/>
                    <line x1="15" y1="10" x2="15.01" y2="10" stroke-width="3"/>
                    <path d="M9.5 15a3.5 3.5 0 0 0 5 0"/>
                </svg>
                <!-- Location Warning Icon when !inRadius and already registered face and latitude !== null -->
                <svg x-show="!inRadius && {{ auth()->user()->hasFaceRegistered() ? 'true' : 'false' }} && latitude !== null" class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6"/>
                </svg>
            </div>
            <span class="text-xs font-bold"
                  :class="(inRadius || !{{ auth()->user()->hasFaceRegistered() ? 'true' : 'false' }} || latitude === null) ? 'text-cyan-400' : 'text-rose-500'"
                  x-text="!faceRegistered ? 'Daftar' : (sudahAbsenBerhasil || !canAbsen ? 'Selesai' : (latitude === null ? 'GPS' : (inRadius ? 'Absen' : 'Di Luar')))"></span>
        </div>

        <!-- Riwayat -->
        <a href="{{ route('user.riwayat') }}" class="nav-item text-gray-400 hover:text-gray-200">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Riwayat</span>
        </a>

        <!-- Pengaturan -->
        <a href="{{ route('user.profil') }}" class="nav-item text-gray-400 hover:text-gray-200">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0"/></svg>
            <span>Pengaturan</span>
        </a>
    </div>
</nav>

{{-- ══════════════════════════════════════════════════════════
     ALPINE.JS CONTROLLER LOGIC
══════════════════════════════════════════════════════════ --}}
<script>
function absenPage() {
    return {
        // ── GPS Coordinates & Haversine ────────────────────────────
        distance:   '--',
        accuracy:   '--',
        inRadius:   false,
        isLocating: true,
        latitude:   null,
        longitude:  null,
        watchGeoId: null,
        offLat: {{ $settings['kantor_lat'] ?? 3.5952 }},
        offLng: {{ $settings['kantor_lng'] ?? 98.6722 }},
        maxR:   {{ $settings['radius_maksimal'] ?? 50 }},

        // ── Permissions State ──────────────────────────────────────
        gpsPermissionDenied:      false,
        cameraPermissionGranted:  false,
        isRequestingPermissions:  false,

        // ── Leaflet Mini Map ───────────────────────────────────────
        geoMap:         null,
        geoOfficeCircle: null,
        geoOfficeMarker: null,
        geoUserMarker:   null,

        // ── Realtime Clock ─────────────────────────────────────────
        clockH: '--', clockM: '--', clockS: '--',

        // ── Biometric & Face Detection State ───────────────────────
        faceRegistered:     {{ auth()->user()->hasFaceRegistered() ? 'true' : 'false' }},
        isMagangBelumMulai: {{ ($isMagangBelumMulai ?? false) ? 'true' : 'false' }},
        isMagangSelesai:    {{ ($isMagangSelesai ?? false) ? 'true' : 'false' }},
        isRegistrationOnly: false,

        // ── Smart Scanner & Liveness State ─────────────────────────
        showLiveness:       false,
        livenessTitle:      'Presensi Wajah',
        livenessStream:     null,
        capturedPhoto:      null,
        faceDetected:       false,
        faceNotOccluded:    true,
        eyesOpen:           false,
        eyesClosed:         false,
        eyeOpennessScore:   0,
        livenessBlinkStage: 0,
        livenessBlinkDone:  false,
        blinkClosedSeen:    false,
        faceBaselineX:      -1,
        faceBaselineFrames: 0,
        faceMoveFrames:     0,
        clearFrontFacingPhoto: null,
        openEyeFrameCount:  0,
        scannerGuidance:    'Arahkan wajah tegak menghadap kamera di dalam lingkaran',
        scannerSubGuidance: '',
        faceHoldProgress:   0,
        faceDetectorObj:    null,
        scannerLoopId:      null,
        _sampleCanvas:      null,
        _sampleCtx:         null,

        // ── Submission State ───────────────────────────────────────
        isSubmitting:      false,
        isRegisteringFace: false,

        // ── Result Modal ───────────────────────────────────────────
        showResult:        false,
        resultSuccess:     false,
        resultMessage:     '',
        resultCheckinTime: '',
        resultDistance:    '',
        resultFotoUrl:     '',
        sudahAbsenBerhasil: false,

        closeResultModal() {
            this.showResult = false;
            if (this.resultSuccess) {
                window.location.reload();
            }
        },

        // ── Current Active Schedule ────────────────────────────────
        @php
            $currSchedule = collect($activeSchedules)->first(function($s) {
                return ($s['is_active'] ?? false) && !($s['sudah_absen'] ?? false);
            });
        @endphp
        activeJenis: '{{ $currSchedule['jenis'] ?? '' }}',
        activeHpId:  '{{ $currSchedule['important_day_id'] ?? '' }}',
        canAbsen:    {{ $canAbsenNow ? 'true' : 'false' }},

        selectSchedule(jenis, hpId) {
            this.activeJenis = jenis;
            this.activeHpId = hpId || '';
            const jenisName = (jenis === 'hari_penting') ? 'Hari Penting' : (jenis === 'apel' ? 'Apel Pagi' : (jenis === 'harian_keluar' ? 'Absen Keluar Harian' : 'Absen Harian'));
            this.showToast('Sesi absensi dipilih: ' + jenisName, 'info');
        },

        // ── Init ───────────────────────────────────────────────────
        async init() {
            this.startClock();
            this.initGeoMap();

            // 1. Fast Prefill dari Cache Session (instan <10ms jika user baru buka halaman dalam 3 menit)
            try {
                const cachedLat = sessionStorage.getItem('siapel_last_lat');
                const cachedLng = sessionStorage.getItem('siapel_last_lng');
                const cachedTime = sessionStorage.getItem('siapel_last_time');
                if (cachedLat && cachedLng && cachedTime && (Date.now() - parseInt(cachedTime, 10) < 180000)) {
                    this.latitude  = parseFloat(cachedLat);
                    this.longitude = parseFloat(cachedLng);
                    this.accuracy  = parseInt(sessionStorage.getItem('siapel_last_acc') || '15', 10);
                    const d = this.haversine(this.latitude, this.longitude, this.offLat, this.offLng);
                    this.distance  = Math.round(d);
                    this.inRadius  = d <= this.maxR;
                    this.isLocating = false;
                    setTimeout(() => {
                        this.updateGeoMapUserPosition(this.latitude, this.longitude);
                    }, 50);
                }
            } catch(e) {}

            // 2. OTOMATIS LANGSUNG NYALAKAN GPS (tanpa tombol manual)
            this.startFastGpsLock(true);

            // 3. OTOMATIS LANGSUNG NYALAKAN & MINTA IZIN KAMERA DI AWAL
            this.autoPrimeCamera();

            // 4. Monitor status izin via Permissions API (otomatis bereaksi saat user mengizinkan di browser)
            if (navigator.permissions && navigator.permissions.query) {
                try {
                    const geoStatus = await navigator.permissions.query({ name: 'geolocation' });
                    if (geoStatus.state === 'denied') {
                        this.gpsPermissionDenied = true;
                        this.isLocating = false;
                    }
                    geoStatus.onchange = () => {
                        if (geoStatus.state === 'granted') {
                            this.gpsPermissionDenied = false;
                            this.startFastGpsLock(true);
                        } else if (geoStatus.state === 'denied') {
                            this.gpsPermissionDenied = true;
                            this.isLocating = false;
                        }
                    };
                } catch(e) {}

                try {
                    const camStatus = await navigator.permissions.query({ name: 'camera' });
                    if (camStatus.state === 'granted') {
                        this.cameraPermissionGranted = true;
                    }
                    camStatus.onchange = () => {
                        if (camStatus.state === 'granted') {
                            this.cameraPermissionGranted = true;
                        }
                    };
                } catch(e) {}
            }

            // Clear watch saat tinggalkan halaman
            window.addEventListener('beforeunload', () => {
                if (this.watchGeoId !== null && navigator.geolocation) {
                    navigator.geolocation.clearWatch(this.watchGeoId);
                }
            });

            await this.initFaceDetector();

            // Auto buka kamera registrasi jika ada parameter ?register_face=1 atau akun belum punya data wajah
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('register_face') === '1' || (!this.faceRegistered && urlParams.get('auto') === '1')) {
                setTimeout(() => {
                    this.openFaceRegistrationEarly();
                }, 500);
            }
        },

        // ── Otomatis Prime Kamera di Awal ─────────────────────────
        async autoPrimeCamera() {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) return;
            try {
                // Meminta izin kamera secara otomatis saat membuka halaman
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: 'user', width: { ideal: 720 }, height: { ideal: 960 } },
                    audio: false
                });
                // Matikan stream seketika agar kamera tidak memakan baterai / lampu indikator tidak menyala terus
                stream.getTracks().forEach(t => t.stop());
                this.cameraPermissionGranted = true;
            } catch(e) {
                console.log('Camera auto-prime info:', e.name || e.message);
            }
        },

        // ── Init Leaflet Mini Map ──────────────────────────────────
        initGeoMap() {
            const mapEl = document.getElementById('userGeoMap');
            if (!mapEl || this.geoMap) return;

            if (typeof L === 'undefined') {
                setTimeout(() => this.initGeoMap(), 100);
                return;
            }

            this.geoMap = L.map('userGeoMap', {
                center: [this.offLat, this.offLng],
                zoom: 16,
                zoomControl: false,
                dragging: true,
                scrollWheelZoom: false,
                doubleClickZoom: false,
                attributionControl: false
            });

            // Tile OpenStreetMap dengan subdomains a, b, c agar tidak throttle / blank
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                subdomains: ['a', 'b', 'c'],
                maxZoom: 19,
                attribution: ''
            }).addTo(this.geoMap);

            // Office / Kantor marker (pin bangunan kantor - tidak bisa digeser)
            const officeIcon = L.divIcon({
                html: `<div style="
                    width:32px;height:32px;border-radius:50%;
                    background:linear-gradient(135deg,#0ea5e9,#06b6d4);
                    border:2px solid #22d3ee;
                    display:flex;align-items:center;justify-content:center;
                    box-shadow:0 0 12px rgba(6,182,212,.7);
                ">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="white">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                    </svg>
                </div>`,
                className: 'office-geo-pin',
                iconSize: [32, 32],
                iconAnchor: [16, 16]
            });

            this.geoOfficeMarker = L.marker([this.offLat, this.offLng], {
                icon: officeIcon,
                draggable: false,
                interactive: false
            }).addTo(this.geoMap);

            // Geofence circle akurat (radius dari database)
            this.geoOfficeCircle = L.circle([this.offLat, this.offLng], {
                radius: this.maxR,
                color: '#22d3ee',
                fillColor: '#06b6d4',
                fillOpacity: 0.15,
                weight: 2,
                dashArray: '5, 5',
                interactive: false
            }).addTo(this.geoMap);

            // Auto-fit zoom agar seluruh lingkaran terlihat
            this.geoMap.fitBounds(this.geoOfficeCircle.getBounds(), { padding: [20, 20], maxZoom: 18 });

            // Invalidate size bertahap agar tiles langsung digambar browser tanpa jeda/blank
            [50, 150, 300, 600, 1200].forEach(delay => {
                setTimeout(() => {
                    if (this.geoMap) this.geoMap.invalidateSize(true);
                }, delay);
            });

            // ResizeObserver untuk memastikan jika layout bergeser/terbentuk, tiles otomatis re-render
            try {
                if (window.ResizeObserver) {
                    const ro = new ResizeObserver(() => {
                        if (this.geoMap) this.geoMap.invalidateSize();
                    });
                    ro.observe(mapEl);
                }
            } catch(e) {}
        },

        // ── Update User Marker di Mini Map setelah GPS diperoleh ───
        updateGeoMapUserPosition(lat, lng) {
            if (!this.geoMap) {
                this.initGeoMap();
            }
            if (!this.geoMap) return;

            const userIcon = L.divIcon({
                html: `<div style="
                    width:28px;height:28px;border-radius:50%;
                    background:linear-gradient(135deg,#4ade80,#22c55e);
                    border:2px solid #fff;
                    display:flex;align-items:center;justify-content:center;
                    box-shadow:0 0 10px rgba(34,197,94,.8);
                ">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="white">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </div>`,
                className: 'user-geo-pin',
                iconSize: [28, 28],
                iconAnchor: [14, 14]
            });

            if (this.geoUserMarker) {
                this.geoUserMarker.setLatLng([lat, lng]);
            } else {
                this.geoUserMarker = L.marker([lat, lng], { icon: userIcon, interactive: false })
                    .addTo(this.geoMap);
            }

            // Invalidate size seketika
            this.geoMap.invalidateSize(true);

            // Fit peta agar SEMUA terlihat: office + user + geofence circle
            const group = L.featureGroup([this.geoOfficeMarker, this.geoUserMarker, this.geoOfficeCircle]);
            this.geoMap.fitBounds(group.getBounds(), { padding: [30, 30], maxZoom: 17 });

            // Invalidate size sekali lagi agar tiles Leaflet 100% termuat
            setTimeout(() => {
                if (this.geoMap) this.geoMap.invalidateSize(true);
            }, 100);
        },

        startClock() {
            const tick = () => {
                const utc = Date.now() + new Date().getTimezoneOffset() * 60000;
                const wib = new Date(utc + 7 * 3600000);
                this.clockH = String(wib.getHours()).padStart(2, '0');
                this.clockM = String(wib.getMinutes()).padStart(2, '0');
                this.clockS = String(wib.getSeconds()).padStart(2, '0');
            };
            tick(); setInterval(tick, 1000);
        },

        // ── Fast GPS Geolocation & Real-time Auto Tracking ────────
        startFastGpsLock(fromGesture = false) {
            if (!navigator.geolocation) {
                this.isLocating = false;
                this.showToast('Browser Anda tidak mendukung geolokasi GPS.', 'error');
                return;
            }

            this.isLocating = true;

            // Prioritas 1: Kunci koordinat akurat dengan batas waktu 25 detik
            // agar dialog izin sistem browser tidak hang/timeout sebelum user menekan "Allow / Izinkan"
            navigator.geolocation.getCurrentPosition(
                pos => {
                    this.gpsPermissionDenied = false;
                    this.applyGpsPosition(pos, true);
                    this.setupContinuousWatch();
                },
                err => {
                    if (err.code === 1) { // PERMISSION_DENIED
                        this.gpsPermissionDenied = true;
                        this.isLocating = false;
                        if (fromGesture) {
                            this.showToast('Izin lokasi GPS ditolak. Silakan izinkan akses lokasi pada browser Anda.', 'error');
                        }
                    } else {
                        // Sinyal GPS lemah / timeout: coba fallback bantuan jaringan low-accuracy
                        navigator.geolocation.getCurrentPosition(
                            posLow => {
                                this.gpsPermissionDenied = false;
                                this.applyGpsPosition(posLow, false);
                                this.setupContinuousWatch();
                            },
                            errLow => {
                                this.isLocating = false;
                                this.setupContinuousWatch();
                            },
                            { enableHighAccuracy: false, timeout: 8000, maximumAge: 60000 }
                        );
                    }
                },
                { enableHighAccuracy: true, timeout: 25000, maximumAge: 5000 }
            );
        },

        // Active Track: Pembaruan kontinu posisi GPS secara real-time
        setupContinuousWatch() {
            if (!navigator.geolocation) return;

            if (this.watchGeoId !== null) {
                navigator.geolocation.clearWatch(this.watchGeoId);
                this.watchGeoId = null;
            }

            this.watchGeoId = navigator.geolocation.watchPosition(
                pos => {
                    this.gpsPermissionDenied = false;
                    this.applyGpsPosition(pos, true);
                },
                err => {
                    if (err.code === 1) {
                        this.gpsPermissionDenied = true;
                        this.isLocating = false;
                    }
                },
                { enableHighAccuracy: true, timeout: 20000, maximumAge: 2000 }
            );
        },

        // Aktivasi Izin Instan dari Interaksi User (GPS + Pre-flight Kamera)
        async requestPermissionsWithUserGesture() {
            this.isRequestingPermissions = true;
            this.isLocating = true;
            this.gpsPermissionDenied = false;

            // 1. Picu dialog izin GPS melalui gesture langsung
            this.startFastGpsLock(true);

            // 2. Pre-flight izin kamera agar browser menyimpan izin sebelum liveness dibuka
            if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia && !this.cameraPermissionGranted) {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({
                        video: { facingMode: 'user' },
                        audio: false
                    });
                    // Matikan track kamera seketika agar indikator lampu kamera tidak menyala terus
                    stream.getTracks().forEach(t => t.stop());
                    this.cameraPermissionGranted = true;
                } catch(e) {
                    console.log('Camera preflight note:', e.name || e.message);
                }
            }

            setTimeout(() => {
                this.isRequestingPermissions = false;
            }, 3000);
        },

        applyGpsPosition(pos, isHighAccuracy) {
            this.latitude  = pos.coords.latitude;
            this.longitude = pos.coords.longitude;
            this.accuracy  = Math.round(pos.coords.accuracy);
            const d = this.haversine(this.latitude, this.longitude, this.offLat, this.offLng);
            this.distance  = Math.round(d);
            this.inRadius  = d <= this.maxR;
            this.isLocating = false;
            this.gpsPermissionDenied = false;

            // Simpan posisi terakhir ke sessionStorage agar navigasi berikutnya langsung instan
            try {
                sessionStorage.setItem('siapel_last_lat', String(this.latitude));
                sessionStorage.setItem('siapel_last_lng', String(this.longitude));
                sessionStorage.setItem('siapel_last_acc', String(this.accuracy));
                sessionStorage.setItem('siapel_last_time', String(Date.now()));
            } catch(e) {}

            // Update pin posisi user pada mini map
            this.updateGeoMapUserPosition(this.latitude, this.longitude);
        },

        refreshLocation() {
            this.isLocating = true;
            this.startFastGpsLock(true);
            this.showToast('Memperbarui koordinat GPS secara otomatis...', 'info');
        },

        haversine(lat1, lon1, lat2, lon2) {
            const R = 6371000;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat / 2) ** 2 + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon / 2) ** 2;
            return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        },

        // ── Main Action Handler (Klik Tombol Presensi) ────────────
        handleMainActionClick() {
            if (this.isSubmitting) return;
            if (!this.canAbsen || this.sudahAbsenBerhasil) {
                this.showToast('Tidak ada jadwal sesi absensi yang aktif saat ini.', 'error');
                return;
            }
            if (!this.latitude) {
                this.startFastGpsLock(true);
                this.showToast('Sedang mendeteksi koordinat GPS kantor. Mohon tunggu...', 'info');
                return;
            }
            if (this.isLocating) {
                this.showToast('Sedang memperbarui koordinat GPS kantor. Mohon tunggu...', 'info');
                return;
            }
            if (!this.inRadius) {
                this.showToast('Anda terdeteksi ' + this.distance + ' m dari kantor (batas radius ' + this.maxR + ' m). Silakan mendekat ke area kantor.', 'error');
                this.refreshLocation();
                return;
            }
            this.openLiveness();
        },

        // ── Biometric Face Scanner & Liveness Flow ─────────────────
        async initFaceDetector() {
            if ('FaceDetector' in window) {
                try {
                    this.faceDetectorObj = new window.FaceDetector({ fastMode: true, maxDetectedFaces: 1 });
                } catch(e) {
                    this.faceDetectorObj = null;
                }
            }
        },

        openFaceRegistrationEarly() {
            const doOpen = () => {
                this.livenessTitle        = 'Registrasi Wajah Biometrik';
                this.isRegistrationOnly   = true;
                this.showLiveness         = true;
                this.capturedPhoto        = null;
                this.isSubmitting         = false;
                this.isRegisteringFace    = false;
                this.faceDetected         = false;
                this.faceNotOccluded      = true;
                this.eyesOpen             = false;
                this.eyesClosed           = false;
                this.livenessBlinkStage   = 0;
                this.livenessBlinkDone    = false;
                this.faceHoldProgress     = 0;
                this.scannerGuidance      = 'Posisikan wajah di dalam lingkaran oval';
                this.scannerSubGuidance   = 'Buka kedua mata dan pastikan wajah tidak tertutup apapun';
                this.$nextTick(async () => {
                    await this.startCamera();
                });
            };

            // Jika sudah ada data wajah → minta konfirmasi dulu
            if (this.faceRegistered) {
                window.siapelConfirm({
                    type: 'reset',
                    title: 'Ganti Data Wajah?',
                    message: 'Anda sudah memiliki data wajah terdaftar. Mendaftarkan ulang akan mengganti data lama. Lanjutkan?',
                    okLabel: 'Ya, Daftar Ulang',
                    onConfirm: doOpen
                });
            } else {
                doOpen();
            }
        },

        async openLiveness() {
            if (!this.faceRegistered) {
                this.openFaceRegistrationEarly();
                return;
            }
            if (!this.inRadius) {
                this.showToast('Anda harus berada di dalam radius kantor untuk dapat absen.', 'error');
                return;
            }
            if (!this.canAbsen || this.sudahAbsenBerhasil) {
                this.showToast('Tidak ada jadwal sesi absensi yang aktif saat ini.', 'error');
                return;
            }
            this.livenessTitle        = 'Presensi Kehadiran & Liveness';
            this.isRegistrationOnly   = false;
            this.showLiveness         = true;
            this.capturedPhoto        = null;
            this.isSubmitting         = false;
            this.isRegisteringFace    = false;
            this.faceDetected         = false;
            this.faceNotOccluded      = true;
            this.eyesOpen             = false;
            this.eyesClosed           = false;
            this.livenessBlinkStage   = 0;
            this.livenessBlinkDone    = false;
            this.openEyeFrameCount    = 0;
            this.faceBaselineX        = -1;
            this.faceBaselineFrames   = 0;
            this.faceMoveFrames       = 0;
            this.faceHoldProgress     = 0;
            this.scannerGuidance      = 'Posisikan wajah di dalam lingkaran oval';
            this.scannerSubGuidance   = 'Posisikan wajah menghadap lurus ke kamera';
            this.clearFrontFacingPhoto = null;
            this.blinkClosedSeen      = false;
            await this.$nextTick();
            await this.startCamera();
        },

        async startCamera() {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: 'user', width: { ideal: 720 }, height: { ideal: 960 } },
                    audio: false,
                });
                this.cameraPermissionGranted = true;
                this.livenessStream = stream;
                const v = document.getElementById('liveness-video');
                if (v) {
                    v.srcObject = stream;
                    await v.play();
                    this.startFaceScanner();
                }
            } catch(e) {
                this.showLiveness = false;
                const msg = (e.name === 'NotAllowedError' || e.name === 'PermissionDeniedError')
                    ? 'Izin kamera ditolak. Silakan izinkan akses kamera di ikon gembok browser Anda.'
                    : 'Kamera tidak dapat diakses. Pastikan tidak sedang digunakan aplikasi lain.';
                this.showToast(msg, 'error');
            }
        },

        startFaceScanner() {
            this.stopFaceScanner();
            this.faceDetected       = false;
            this.faceNotOccluded    = true;
            this.eyesOpen           = false;
            this.eyesClosed         = false;
            this.livenessBlinkStage = 0;
            this.livenessBlinkDone  = false;
            this.openEyeFrameCount  = 0;
            this.faceBaselineX      = -1;
            this.faceBaselineFrames = 0;
            this.faceMoveFrames     = 0;
            this.clearFrontFacingPhoto = null;
            this.blinkClosedSeen    = false;
            this.faceHoldProgress   = 0;
            let stableFrames        = 0;
            const requiredFrames    = this.isRegistrationOnly ? 26 : 8; // Registrasi: ~2.5s tenang & stabil. Absen: cepat

            const checkFrame = async () => {
                const video = document.getElementById('liveness-video');
                if (!video || video.readyState < 2 || !this.showLiveness || this.isSubmitting || this.isRegisteringFace) return;

                // 1. Hardware FaceDetector detection (Chromium / Android)
                let hardwareFace = null;
                if (this.faceDetectorObj) {
                    try {
                        const faces = await this.faceDetectorObj.detect(video);
                        if (faces && faces.length > 0) {
                            hardwareFace = faces[0];
                        }
                    } catch(e) {}
                }

                // 2. Comprehensive Biometric & Anti-Spoofing Analysis
                const bio = this.analyzeFrameBiometrics(video, hardwareFace);

                this.faceDetected      = bio.faceDetected;
                this.faceNotOccluded   = bio.faceNotOccluded;
                this.eyesOpen          = bio.eyesOpen;
                this.eyesClosed        = bio.eyesClosed;
                this.eyeOpennessScore  = bio.eyeOpennessScore;

                // ── JALUR 1: REGISTRASI WAJAH (Ketat: Tanpa Masker & Wajib Mata Terbuka) ──
                if (this.isRegistrationOnly || !this.faceRegistered) {
                    const allCriteriaMet = (bio.faceDetected && bio.faceNotOccluded && bio.eyesOpen);

                    if (allCriteriaMet) {
                        stableFrames++;
                        this.faceHoldProgress = Math.min(100, Math.round((stableFrames / requiredFrames) * 100));
                        this.scannerGuidance = 'Kriteria terpenuhi! Tahan posisi sejenak...';
                        this.scannerSubGuidance = 'Merekam data wajah biometrik...';

                        if (stableFrames >= requiredFrames) {
                            this.stopFaceScanner();
                            if (navigator.vibrate) navigator.vibrate([40, 50, 40]);
                            this.capturePhotoAndProcess();
                            return;
                        }
                    } else {
                        stableFrames = Math.max(0, stableFrames - 1);
                        this.faceHoldProgress = Math.min(100, Math.round((stableFrames / requiredFrames) * 100));

                        if (!bio.faceDetected) {
                            this.scannerGuidance = 'Arahkan wajah pas ke dalam lingkaran oval';
                            this.scannerSubGuidance = 'Pastikan pencahayaan cukup dan wajah tegak lurus';
                        } else if (!bio.faceNotOccluded) {
                            this.scannerGuidance = 'Wajah Terhalang! Lepaskan penutup wajah';
                            this.scannerSubGuidance = 'Wajah tidak boleh ditutup masker, kain, tangan, atau benda apapun';
                        } else if (!bio.eyesOpen) {
                            this.scannerGuidance = 'Buka Kedua Mata � jangan terpejam';
                            this.scannerSubGuidance = 'Pandang lurus ke lensa kamera';
                        }
                    }
                }
                // ── JALUR 2: ABSENSI (CEPAT, MENGHADAP LURUS KE DEPAN, ANTI-FOTO) ──
                else {
                    if (!bio.faceDetected) {
                        this.faceBaselineFrames = 0;
                        this.scannerGuidance    = 'Posisikan wajah di dalam lingkaran oval';
                        this.scannerSubGuidance = 'Arahkan wajah lurus menghadap kamera...';
                        this.faceHoldProgress   = 0;
                        return;
                    }

                    if (!bio.faceNotOccluded) {
                        this.faceBaselineFrames = 0;
                        this.scannerGuidance    = 'Wajah Terhalang! Lepaskan penutup wajah';
                        this.scannerSubGuidance = 'Wajah harus terlihat jelas tanpa masker, tangan, atau benda';
                        this.faceHoldProgress   = 0;
                        return;
                    }

                    // 1. Simpan foto depan (frontal) terbaik saat wajah tegak lurus & kedua mata terbuka
                    if (bio.eyesOpen && bio.faceNotOccluded) {
                        const v = document.getElementById('liveness-video');
                        const c = document.getElementById('liveness-canvas');
                        if (v && c) {
                            c.width  = v.videoWidth || 640;
                            c.height = v.videoHeight || 480;
                            const ctx = c.getContext('2d');
                            ctx.save();
                            ctx.translate(c.width, 0);
                            ctx.scale(-1, 1);
                            ctx.drawImage(v, 0, 0, c.width, c.height);
                            ctx.restore();
                            this.clearFrontFacingPhoto = c.toDataURL('image/webp', 0.90);
                        }
                    }

                    this.faceBaselineFrames++;

                    // 2. Deteksi Liveness Alami (Kedip atau Wajah Stabil Menghadap Depan ~0.8s)
                    if (bio.eyesClosed) {
                        this.blinkClosedSeen = true;
                    }
                    const blinkPassed = (this.blinkClosedSeen && bio.eyesOpen);
                    const holdPassed  = (this.faceBaselineFrames >= 8 && bio.eyesOpen);

                    const progress = Math.min(100, Math.round((this.faceBaselineFrames / 8) * 100));
                    this.faceHoldProgress = progress;

                    if (blinkPassed || holdPassed) {
                        this.livenessBlinkDone  = true;
                        this.faceHoldProgress   = 100;
                        this.scannerGuidance    = 'Wajah Terverifikasi! Memproses...';
                        this.scannerSubGuidance = 'Wajah menghadap depan tercatat';
                        if (navigator.vibrate) navigator.vibrate([40, 60, 40]);
                        this.stopFaceScanner();
                        setTimeout(() => { this.capturePhotoAndProcess(); }, 80);
                        return;
                    } else {
                        this.scannerGuidance    = 'Wajah terdeteksi — lihat lurus ke kamera';
                        this.scannerSubGuidance = 'Kedipkan mata atau tahan sejenak (' + progress + '%)...';
                    }
                }
            };

            this.scannerLoopId = setInterval(checkFrame, 90);
        },

        stopFaceScanner() {
            if (this.scannerLoopId) {
                clearInterval(this.scannerLoopId);
                this.scannerLoopId = null;
            }
        },

        analyzeFrameBiometrics(video, hardwareFace = null) {
            if (!this._sampleCanvas) {
                this._sampleCanvas = document.createElement('canvas');
                this._sampleCanvas.width = 120;
                this._sampleCanvas.height = 160;
                this._sampleCtx = this._sampleCanvas.getContext('2d', { willReadFrequently: true });
            }
            const vW = video.videoWidth || 640;
            const vH = video.videoHeight || 480;

            let faceCentered = false;
            let cropX = vW * 0.22;
            let cropY = vH * 0.16;
            let cropW = vW * 0.56;
            let cropH = vH * 0.68;

            if (hardwareFace && hardwareFace.boundingBox) {
                const fb = hardwareFace.boundingBox;
                const centerXRel = (fb.x + fb.width / 2) / vW;
                const centerYRel = (fb.y + fb.height / 2) / vH;
                const faceRatio = fb.width / vW;

                faceCentered = (centerXRel >= 0.28 && centerXRel <= 0.72 && centerYRel >= 0.22 && centerYRel <= 0.78 && faceRatio >= 0.20 && faceRatio <= 0.88);

                if (faceCentered) {
                    const padX = fb.width * 0.15;
                    const padY = fb.height * 0.20;
                    cropX = Math.max(0, fb.x - padX);
                    cropY = Math.max(0, fb.y - padY);
                    cropW = Math.min(vW - cropX, fb.width + padX * 2);
                    cropH = Math.min(vH - cropY, fb.height + padY * 2);
                }
            }

            this._sampleCtx.drawImage(video, cropX, cropY, cropW, cropH, 0, 0, 120, 160);
            const imgData = this._sampleCtx.getImageData(0, 0, 120, 160);
            const data = imgData.data;

            let totalSkin = 0;
            let skinCentroidSumX = 0;
            let totalLuma = 0;
            let upperSkin = 0;
            let upperTotal = 0;
            let lowerSkin = 0;
            let lowerTotal = 0;
            let maskColorPixels = 0;

            let leftEyeMin = 255, leftEyeMax = 0, leftEyeSum = 0, leftEyeCount = 0;
            let rightEyeMin = 255, rightEyeMax = 0, rightEyeSum = 0, rightEyeCount = 0;

            const pixelCount = data.length / 4;

            for (let y = 0; y < 160; y++) {
                for (let x = 0; x < 120; x++) {
                    const idx = (y * 120 + x) * 4;
                    const r = data[idx];
                    const g = data[idx + 1];
                    const b = data[idx + 2];

                    const luma = 0.299 * r + 0.587 * g + 0.114 * b;
                    const cb = 128 - 0.168736 * r - 0.331264 * g + 0.5 * b;
                    const cr = 128 + 0.5 * r - 0.418688 * g - 0.081312 * b;

                    totalLuma += luma;

                    const isSkin = (cb >= 77 && cb <= 127 && cr >= 133 && cr <= 173 && luma > 30 && luma < 240);
                    if (isSkin) { totalSkin++; skinCentroidSumX += x; }

                    // Upper face (Dahi & Pipi atas): y = 20 to 65
                    if (y >= 20 && y <= 65 && x >= 20 && x <= 100) {
                        upperTotal++;
                        if (isSkin) upperSkin++;
                    }

                    // Lower face (Mulut, Hidung bawah & Dagu): y = 92 to 148, x = 24 to 96
                    if (y >= 92 && y <= 148 && x >= 24 && x <= 96) {
                        lowerTotal++;
                        if (isSkin) {
                            lowerSkin++;
                        } else {
                            // Masker Medis Biru/Hijau, Putih KN95, atau Hitam pekat
                            const isBlueMask = (b > r + 18 && b > g - 10);
                            const isGreenMask = (g > r + 22 && g > b - 10);
                            const isWhiteMask = (r > 195 && g > 195 && b > 195);
                            const isDarkMask = (luma < 40);
                            if (isBlueMask || isGreenMask || isWhiteMask || isDarkMask) {
                                maskColorPixels++;
                            }
                        }
                    }

                    // Left Eye Box (Mata Kiri): x = 24 to 52, y = 48 to 74
                    if (y >= 48 && y <= 74 && x >= 24 && x <= 52) {
                        leftEyeCount++;
                        leftEyeSum += luma;
                        if (luma < leftEyeMin) leftEyeMin = luma;
                        if (luma > leftEyeMax) leftEyeMax = luma;
                    }

                    // Right Eye Box (Mata Kanan): x = 68 to 96, y = 48 to 74
                    if (y >= 48 && y <= 74 && x >= 68 && x <= 96) {
                        rightEyeCount++;
                        rightEyeSum += luma;
                        if (luma < rightEyeMin) rightEyeMin = luma;
                        if (luma > rightEyeMax) rightEyeMax = luma;
                    }
                }
            }

            const avgLuma = totalLuma / pixelCount;
            const totalSkinRatio = totalSkin / pixelCount;
            const upperSkinRatio = upperTotal > 0 ? (upperSkin / upperTotal) : 0;
            const lowerSkinRatio = lowerTotal > 0 ? (lowerSkin / lowerTotal) : 0;
            const maskRatio = lowerTotal > 0 ? (maskColorPixels / lowerTotal) : 0;

            // ── Analisis Kontras & Fitur Mata (Pupil vs Sklera Putih) ──
            const leftAvg = leftEyeCount > 0 ? (leftEyeSum / leftEyeCount) : 128;
            const rightAvg = rightEyeCount > 0 ? (rightEyeSum / rightEyeCount) : 128;

            let leftDark = 0, leftBright = 0;
            let rightDark = 0, rightBright = 0;

            for (let y = 48; y <= 74; y++) {
                for (let x = 24; x <= 52; x++) {
                    const idx = (y * 120 + x) * 4;
                    const luma = 0.299 * data[idx] + 0.587 * data[idx+1] + 0.114 * data[idx+2];
                    if (luma < leftAvg * 0.74) leftDark++;
                    if (luma > leftAvg * 1.20) leftBright++;
                }
                for (let x = 68; x <= 96; x++) {
                    const idx = (y * 120 + x) * 4;
                    const luma = 0.299 * data[idx] + 0.587 * data[idx+1] + 0.114 * data[idx+2];
                    if (luma < rightAvg * 0.74) rightDark++;
                    if (luma > rightAvg * 1.20) rightBright++;
                }
            }

            const leftContrast = leftEyeMax - leftEyeMin;
            const rightContrast = rightEyeMax - rightEyeMin;
            const leftDarkRatio = leftDark / Math.max(1, leftEyeCount);
            const rightDarkRatio = rightDark / Math.max(1, rightEyeCount);
            const avgDarkRatio = (leftDarkRatio + rightDarkRatio) / 2;

            // Validasi KEDUA MATA secara terpisah (anti-jari/tangan yang menutupi salah satu mata)
            const leftEyeOk  = (leftDarkRatio >= 0.03 && leftContrast >= 16);
            const rightEyeOk = (rightDarkRatio >= 0.03 && rightContrast >= 16);
            const bothEyesOpen = (leftEyeOk && rightEyeOk);

            const eyeOpennessScore = Math.max(0, Math.min(1, (((leftContrast + rightContrast) / 2 - 15) / 40) * 0.6 + ((avgDarkRatio - 0.02) / 0.12) * 0.4));
            const eyesOpen   = bothEyesOpen;
            const eyesClosed = (!bothEyesOpen || eyeOpennessScore < 0.16 || avgDarkRatio < 0.02);

            // ── Analisis Mulut / Bibir (Anti-Tangan & Anti-Masker) ──
            let lipPixels = 0;
            for (let y = 112; y <= 138; y++) {
                for (let x = 38; x <= 82; x++) {
                    const idx = (y * 120 + x) * 4;
                    const r = data[idx], g = data[idx+1], b = data[idx+2];
                    const cr = 128 + 0.5 * r - 0.418688 * g - 0.081312 * b;
                    if (r > g + 10 && cr > 130) lipPixels++;
                }
            }
            const mouthCovered = (lowerSkinRatio < 0.18) || (lipPixels < 2 && lowerSkinRatio < 0.28);

            // ── Deteksi Pola Jari Tangan di Tengah Wajah (Anti-Tangan) ──
            let midfaceFingerLines = 0;
            for (let y = 72; y <= 112; y += 8) {
                let lineTransitions = 0;
                for (let x = 28; x <= 92; x++) {
                    const idx1 = (y * 120 + x) * 4;
                    const idx2 = (y * 120 + x + 2) * 4;
                    const l1 = 0.299 * data[idx1] + 0.587 * data[idx1+1] + 0.114 * data[idx1+2];
                    const l2 = 0.299 * data[idx2] + 0.587 * data[idx2+1] + 0.114 * data[idx2+2];
                    if (Math.abs(l1 - l2) > 22) lineTransitions++;
                }
                if (lineTransitions >= 9) midfaceFingerLines++;
            }
            const handFingersOnFace = (midfaceFingerLines >= 4);

            // ── Analisis Penutup Wajah (Masker / Tangan / Objek) ──
            const lowSkinDeficit = (upperSkinRatio > 0.28 && lowerSkinRatio < 0.22);
            const veryLowSkin    = (lowerSkinRatio < 0.14 && upperSkinRatio > 0.18);
            const highMaskColor  = (maskRatio >= 0.18);
            const lowerNonSkinRatio = lowerTotal > 0 ? (1 - lowerSkin/lowerTotal) : 0;
            const objectCovering    = (lowerNonSkinRatio > 0.65 && upperSkinRatio > 0.20);

            // Cek Asimetri Pipi (jika ditutup tangan / benda di salah satu sisi wajah)
            let leftCheekSkin = 0, rightCheekSkin = 0;
            for (let y = 70; y <= 105; y++) {
                for (let x = 20; x <= 44; x++) {
                    const idx = (y * 120 + x) * 4;
                    const cb = 128 - 0.168736 * data[idx] - 0.331264 * data[idx+1] + 0.5 * data[idx+2];
                    const cr = 128 + 0.5 * data[idx] - 0.418688 * data[idx+1] - 0.081312 * data[idx+2];
                    if (cb >= 77 && cb <= 127 && cr >= 133 && cr <= 173) leftCheekSkin++;
                }
                for (let x = 76; x <= 100; x++) {
                    const idx = (y * 120 + x) * 4;
                    const cb = 128 - 0.168736 * data[idx] - 0.331264 * data[idx+1] + 0.5 * data[idx+2];
                    const cr = 128 + 0.5 * data[idx] - 0.418688 * data[idx+1] - 0.081312 * data[idx+2];
                    if (cb >= 77 && cb <= 127 && cr >= 133 && cr <= 173) rightCheekSkin++;
                }
            }
            const cheekAsymmetry = (leftCheekSkin + rightCheekSkin > 80)
                ? (Math.abs(leftCheekSkin - rightCheekSkin) / Math.max(leftCheekSkin, rightCheekSkin)) > 0.55
                : false;

            const isMasked = highMaskColor || lowSkinDeficit || veryLowSkin || objectCovering || cheekAsymmetry || handFingersOnFace || mouthCovered;
            const faceNotOccluded = !isMasked && bothEyesOpen;

            // ── Keberadaan Wajah Utuh di Frame ──
            const faceDetected = hardwareFace ? faceCentered : (totalSkinRatio >= 0.14 && totalSkinRatio <= 0.88 && upperSkinRatio >= 0.18 && avgLuma >= 25 && avgLuma <= 245);

            const skinCentroidX = totalSkin > 10 ? skinCentroidSumX / totalSkin : 60;
            return {
                faceDetected,
                faceNotOccluded,
                eyesOpen,
                eyesClosed,
                eyeOpennessScore,
                avgLuma,
                skinCentroidX
            };
        },

        capturePhotoAndProcess() {
            if (this.isSubmitting || this.isRegisteringFace) return;

            // Validasi Ketat Mode Registrasi Wajah:
            if (this.isRegistrationOnly || !this.faceRegistered) {
                if (!this.faceDetected || !this.faceNotOccluded || !this.eyesOpen) {
                    let errMsg = 'Registrasi Wajah Ditolak!\n';
                    if (!this.faceDetected) errMsg += '• Wajah harus berada tepat di tengah lingkaran.\n';
                    if (!this.faceNotOccluded) errMsg += '• Wajah tidak boleh ditutup masker atau tangan.\n';
                    if (!this.eyesOpen) errMsg += '• Kedua mata wajib terbuka (tidak boleh terpejam).\n';
                    this.showToast(errMsg, 'error');
                    if (navigator.vibrate) navigator.vibrate([100, 50, 100]);
                    return;
                }
            }
            // Validasi Ketat Mode Absensi (Anti-Spoofing):
            else {
                if (!this.livenessBlinkDone) {
                    this.showToast('Absensi Ditolak! Pastikan wajah lurus menghadap kamera dan tidak terhalang.', 'error');
                    if (navigator.vibrate) navigator.vibrate([100, 50, 100]);
                    return;
                }
            }

            this.stopFaceScanner();
            const video  = document.getElementById('liveness-video');
            const canvas = document.getElementById('liveness-canvas');
            if (!video || !canvas) return;

            canvas.width  = video.videoWidth  || 640;
            canvas.height = video.videoHeight || 480;
            const ctx = canvas.getContext('2d');
            // Cerminkan canvas agar foto selfie tidak terbalik
            ctx.translate(canvas.width, 0);
            ctx.scale(-1, 1);
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

            // Prioritaskan foto depan terbaik yang tegak lurus agar verifikasi biometrik akurat
            if (this.clearFrontFacingPhoto) {
                this.capturedPhoto = this.clearFrontFacingPhoto;
            } else {
                this.capturedPhoto = canvas.toDataURL('image/webp', 0.90);
            }

            // Jalankan proses registrasi wajah jika dalam mode registrasi atau belum terdaftar
            if (this.isRegistrationOnly || !this.faceRegistered) {
                this.doFaceRegistration();
            } else {
                this.doAbsenSubmit();
            }
        },

        async doFaceRegistration() {
            this.isRegisteringFace = true;
            try {
                const resp = await fetch('{{ route('user.face.register') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        photo: this.capturedPhoto,
                        eyes_open: this.eyesOpen ? 1 : 0,
                        face_not_occluded: this.faceNotOccluded ? 1 : 0
                    }),
                });
                const data = await resp.json();
                this.isRegisteringFace = false;

                if (data.success) {
                    this.faceRegistered = true;
                    this.stopCamera();
                    this.showLiveness = false;

                    // Update avatar di DOM seketika
                    const newFaceUrl = (data.face_url || this.capturedPhoto) + (data.face_url ? ('?t=' + Date.now()) : '');
                    document.querySelectorAll('.profil-face-avatar').forEach(img => {
                        img.src = newFaceUrl;
                        img.style.display = 'block';
                    });
                    const bioEmpty = document.querySelector('.biometric-empty-icon');
                    if (bioEmpty && bioEmpty.parentElement) {
                        bioEmpty.parentElement.innerHTML = `
                            <div class="w-11 h-11 sm:w-14 sm:h-14 rounded-xl sm:rounded-2xl overflow-hidden flex-shrink-0 ring-2 ring-teal-500/40">
                                <img src="${newFaceUrl}" class="profil-face-avatar w-full h-full object-cover" alt="Foto Wajah Terdaftar">
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-green-400"></span>
                                    <p class="text-xs sm:text-sm font-bold text-green-400">Wajah Terdaftar</p>
                                </div>
                                <p class="text-[11px] sm:text-xs text-gray-400 mt-0.5">Terdaftar: Baru saja</p>
                            </div>
                        `;
                    }

                    // Jika registrasi mandiri, masa magang belum mulai, di luar radius, atau sesi belum aktif:
                    if (this.isRegistrationOnly || this.isMagangBelumMulai || !this.canAbsen || !this.inRadius) {
                        this.resultSuccess     = true;
                        this.resultMessage     = data.message || 'Wajah Anda berhasil didaftarkan sebagai data biometrik! Akun Anda telah siap untuk presensi.';
                        this.resultCheckinTime = 'Biometrik Aktif';
                        this.resultDistance    = 'Terverifikasi';
                        this.resultFotoUrl     = this.capturedPhoto || data.foto_url || '';
                        this.showResult        = true;
                    } else {
                        // Jika saat sesi aktif dan di dalam radius: lanjut kirim absensi
                        await this.doAbsenSubmit();
                    }
                } else {
                    this.stopCamera();
                    this.showLiveness = false;
                    this.resultSuccess = false;
                    this.resultMessage = data.message || 'Gagal mendaftarkan data wajah.';
                    this.showResult = true;
                }
            } catch(e) {
                this.isRegisteringFace = false;
                this.stopCamera();
                this.showLiveness = false;
                this.showToast('Gagal menghubungi server saat registrasi wajah.', 'error');
            }
        },

        async doAbsenSubmit() {
            this.isSubmitting = true;
            const payload = {
                jenis:             this.activeJenis,
                latitude:          this.latitude,
                longitude:         this.longitude,
                photo:             this.capturedPhoto,
                important_day_id:  this.activeHpId || null,
                liveness_verified: this.livenessBlinkDone ? 1 : 0,
                liveness_method:   'active_blink',
                _token:            document.querySelector('meta[name="csrf-token"]').content,
            };

            try {
                const resp = await fetch('{{ route('user.absen') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const data = await resp.json();
                this.isSubmitting = false;
                this.stopCamera();
                this.showLiveness = false;

                if (data.success) {
                    this.canAbsen          = false;
                    this.sudahAbsenBerhasil = true;
                    this.resultSuccess     = true;
                    this.resultMessage     = data.message;
                    this.resultCheckinTime = data.attendance?.checked_in_at || '';
                    this.resultDistance    = data.attendance?.jarak_meter || '';
                    this.resultFotoUrl     = this.capturedPhoto || data.foto_url || '';
                    this.showResult        = true;
                } else {
                    this.resultSuccess = false;
                    this.resultMessage = data.message || 'Absensi ditolak oleh server.';
                    this.showResult = true;
                }
            } catch(e) {
                this.isSubmitting = false;
                this.stopCamera();
                this.showLiveness = false;
                this.showToast('Gagal mengirim data absensi. Periksa jaringan Anda.', 'error');
            }
        },

        closeLiveness() {
            this.stopFaceScanner();
            this.stopCamera();
            this.showLiveness = false;
            this.isSubmitting = false;
            this.isRegisteringFace = false;
            this.faceDetected = false;
            this.faceHoldProgress = 0;
        },

        stopCamera() {
            this.stopFaceScanner();
            if (this.livenessStream) {
                this.livenessStream.getTracks().forEach(t => t.stop());
                this.livenessStream = null;
            }
        },

        // ── Toast Helper ───────────────────────────────────────────
        showToast(msg, type = 'info') {
            const t   = document.getElementById('toast');
            const m   = document.getElementById('toast-msg');
            const ico = document.getElementById('toast-icon');
            if (!t || !m) return;
            t.className = 'show ' + type;
            m.textContent = msg;
            const icons = {
                success: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>',
                error:   '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/>',
                info:    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
            };
            ico.innerHTML = icons[type] || icons.info;
            clearTimeout(this._toastTimer);
            this._toastTimer = setTimeout(() => { t.className = type; }, 4500);
        },
    };
}

// ── Fast Dismissal for Page Loader ──
(function() {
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
})();
</script>
</body>
</html>
