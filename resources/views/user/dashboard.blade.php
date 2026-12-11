<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Beranda – SIAPEL Diskominfo Sumut</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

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

            @if(isset($floatingNotices) && $floatingNotices->count() > 0)
            const sessionNoticeKey = 'siapel_announcement_closed_user_{{ auth()->id() }}';
            try {
                if (sessionStorage.getItem(sessionNoticeKey) !== '1') {
                    document.documentElement.classList.add('has-notice-modal');
                }
            } catch(e) {}
            @endif
        })();
    </script>

    <style>
        [x-cloak] { display: none !important; }
        :root {
            --bg: #090d16;
            --card: #0f172a;
            --border: #1e293b;
        }
        body {
            background-color: var(--bg);
            font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
            color: #f3f4f6;
            min-height: 100dvh;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        html.light {
            --bg: #f8fafc;
            --card: #ffffff;
            --border: #e2e8f0;
        }
        html.light body {
            background-color: var(--bg) !important;
            color: #0f172a !important;
        }

        /* ── THEMED CARDS ────────────────────────────────────────── */
        .home-hero-card {
            background: #0f172a;
            border: 1px solid #1e293b;
        }
        html.light .home-hero-card {
            background: #ffffff !important;
            border-color: #e2e8f0 !important;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05) !important;
        }

        .home-card {
            background: #0f172a;
            border: 1px solid #1e293b;
        }
        html.light .home-card {
            background: #ffffff !important;
            border-color: #e2e8f0 !important;
            box-shadow: 0 2px 10px -2px rgba(0, 0, 0, 0.04) !important;
        }

        .home-inner-card {
            background: #111827;
            border: 1px solid #1f2937;
        }
        html.light .home-inner-card {
            background: #f8fafc !important;
            border-color: #e2e8f0 !important;
        }

        /* ── TYPOGRAPHY IN LIGHT MODE ────────────────────────────── */
        html.light .text-white { color: #0f172a !important; }
        html.light .text-gray-100 { color: #0f172a !important; }
        html.light .text-gray-200 { color: #1e293b !important; }
        html.light .text-gray-300 { color: #334155 !important; }
        html.light .text-gray-400 { color: #64748b !important; }
        html.light .text-gray-500 { color: #64748b !important; }
        html.light .border-gray-800 { border-color: #e2e8f0 !important; }
        html.light header.border-b { border-bottom-color: #e2e8f0 !important; }

        /* ── SESSION CARDS LIGHT MODE ─────────────────────────────── */
        /* "Terkunci" text — clearly readable dark gray in light mode */
        html.light .text-gray-500.flex-shrink-0 { color: #475569 !important; font-weight: 600 !important; }
        /* "Hadir" badge inside session card */
        html.light .bg-green-500\/20.text-green-400 {
            background: #dcfce7 !important;
            color: #15803d !important;
            border-color: #86efac !important;
        }
        /* User role pill in page header */
        html.light .user-role-pill {
            background: #e0f2fe !important;
            color: #0369a1 !important;
            border: 1px solid #bae6fd !important;
        }
        /* Status indicator dot for locked sessions */
        html.light .bg-gray-600 { background: #cbd5e1 !important; }

        /* ── STATUS PILLS IN LIGHT MODE ──────────────────────────── */
        .status-pill-hadir {
            background: rgba(16, 185, 129, 0.12);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.25);
        }
        html.light .status-pill-hadir {
            background: #ecfdf5 !important;
            color: #047857 !important;
            border-color: #a7f3d0 !important;
        }

        .status-pill-belum {
            background: rgba(14, 165, 233, 0.12);
            color: #38bdf8;
            border: 1px solid rgba(14, 165, 233, 0.25);
        }
        html.light .status-pill-belum {
            background: #e0f2fe !important;
            color: #0284c7 !important;
            border-color: #bae6fd !important;
        }

        /* ── ZERO-FLICKER MODAL ISOLATION (HIDES NAV BAR & LOCKS SCROLL) ── */
        html.has-notice-modal #user-bottom-nav {
            display: none !important;
        }
        html.has-notice-modal body {
            overflow: hidden !important;
        }

        /* ── INTERSTITIAL MODAL POPUP (IKLAN/PERINGATAN DINAS) ───── */
        .popup-notice-backdrop {
            background-color: rgba(9, 13, 22, 0.85);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }
        .popup-notice-card {
            background: #0f172a;
            border-color: #334155;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.9), 0 0 30px rgba(6, 182, 212, 0.15);
        }
        .popup-title {
            color: #ffffff;
        }
        .popup-desc {
            color: #94a3b8;
        }
        .popup-info-well {
            background: #111827;
            border: 1px solid #1f2937;
        }
        .popup-time {
            color: #ffffff;
        }
        .popup-close-btn {
            background: rgba(255, 255, 255, 0.08);
            color: #94a3b8;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .popup-close-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
        }
        .popup-btn-dismiss {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #94a3b8;
        }
        .popup-btn-dismiss:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }
        .popup-divider {
            border-color: #1e293b;
        }

        .floating-badge-rose {
            background: rgba(244, 63, 94, 0.2);
            color: #fda4af;
            border: 1px solid rgba(244, 63, 94, 0.4);
        }
        .floating-badge-amber {
            background: rgba(245, 158, 11, 0.2);
            color: #fcd34d;
            border: 1px solid rgba(245, 158, 11, 0.4);
        }
        .floating-badge-cyan {
            background: rgba(6, 182, 212, 0.2);
            color: #67e8f9;
            border: 1px solid rgba(6, 182, 212, 0.4);
        }

        /* Light Mode Styling for Simple Announcement */
        html.light .popup-notice-backdrop {
            background-color: rgba(15, 23, 42, 0.65) !important;
            backdrop-filter: blur(14px) !important;
            -webkit-backdrop-filter: blur(14px) !important;
        }
        html.light .popup-notice-card {
            background: #ffffff !important;
            border: 1.5px solid #cbd5e1 !important;
            box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.28), 0 10px 25px -5px rgba(15, 23, 42, 0.12) !important;
        }
        html.light .popup-title {
            color: #0f172a !important;
        }
        html.light .popup-desc {
            color: #475569 !important;
        }
        html.light .popup-info-well {
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
        }
        html.light .popup-time {
            color: #0f172a !important;
        }
        html.light .popup-close-btn {
            background: #f1f5f9 !important;
            color: #475569 !important;
            border: 1px solid #e2e8f0 !important;
        }
        html.light .popup-close-btn:hover {
            background: #e2e8f0 !important;
            color: #0f172a !important;
        }
        html.light .popup-btn-dismiss {
            background: #f1f5f9 !important;
            border: 1px solid #e2e8f0 !important;
            color: #475569 !important;
        }
        html.light .popup-btn-dismiss:hover {
            background: #e2e8f0 !important;
            color: #0f172a !important;
        }
        html.light .popup-divider {
            border-color: #e2e8f0 !important;
        }

        html.light .floating-badge-rose {
            background: #fee2e2 !important;
            color: #b91c1c !important;
            border: 1px solid #fca5a5 !important;
        }
        html.light .floating-badge-amber {
            background: #fef3c7 !important;
            color: #b45309 !important;
            border: 1px solid #fcd34d !important;
        }
        html.light .floating-badge-cyan {
            background: #e0f2fe !important;
            color: #0369a1 !important;
            border: 1px solid #7dd3fc !important;
        }
            color: #b45309 !important;
            border: 1px solid #fcd34d !important;
        }
        html.light .floating-badge-cyan {
            background: #e0f2fe !important;
            color: #0369a1 !important;
            border: 1px solid #7dd3fc !important;
        }

        /* ── BUTTON TEXT PRESERVATION ────────────────────────────── */
        html.light .btn-cta-absen,
        html.light .btn-cta-absen *,
        html.light .nav-center-btn,
        html.light .nav-center-btn *,
        html.light .header-user-avatar,
        html.light .header-user-avatar * {
            color: #ffffff !important;
        }

        /* ── BOTTOM NAVIGATION ───────────────────────────────────── */
        .bottom-nav {
            background: rgba(13, 17, 23, .95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-top: 1px solid var(--border);
        }
        html.light .bottom-nav {
            background: rgba(255, 255, 255, 0.96) !important;
            border-top: 1px solid #e2e8f0 !important;
            box-shadow: 0 -4px 16px rgba(0,0,0,0.03) !important;
        }
        .nav-item {
            display: flex; flex-direction: column; align-items: center; gap: 2px;
            padding: 4px 6px; cursor: pointer; text-decoration: none; transition: color .15s;
        }
        .nav-item span { font-size: .62rem; font-weight: 600; }
        .nav-item svg { width: 1.25rem; height: 1.25rem; }
        html.light .nav-item { color: #64748b !important; }
        html.light .nav-item.active { color: #0284c7 !important; }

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

        .pulse-green {
            animation: pulse-ring 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes pulse-ring {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.15); }
        }
    </style>
</head>
<body class="min-h-screen pb-24 sm:pb-28 lg:pl-64">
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
                <span class="siapel-loader-subtitle">Memuat beranda...</span>
            </div>
        </div>
    </div>

<div class="max-w-4xl mx-auto px-3.5 sm:px-6 pt-3.5 sm:pt-5">

    <!-- ── 1. TOP HEADER & SALAM DINAS ──────────────────────────────────── -->
    <header class="flex items-center justify-between pb-3 sm:pb-4 mb-3.5 sm:mb-5 border-b border-gray-800">
        <div class="flex items-center gap-2.5 sm:gap-3">
            @if($user->face_photo_path)
                <div class="relative w-9 h-9 sm:w-11 sm:h-11 rounded-xl sm:rounded-2xl overflow-hidden ring-2 ring-cyan-500/40 shadow-md flex-shrink-0">
                    <img src="{{ asset('storage/' . $user->face_photo_path) }}" class="profil-face-avatar w-full h-full object-cover" alt="Foto Profil" onerror="this.style.display='none'">
                </div>
            @else
                <div class="header-user-avatar w-9 h-9 sm:w-11 sm:h-11 rounded-xl sm:rounded-2xl flex items-center justify-center font-bold text-xs sm:text-sm text-white shadow-md flex-shrink-0"
                     style="background:linear-gradient(135deg,#0ea5e9,#06b6d4,#14b8a6);">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
            @endif
            <div>
                <div class="flex items-center gap-1.5 sm:gap-2 flex-wrap">
                    <h1 class="font-bold text-sm sm:text-lg text-white leading-tight">
                        @php
                            $jamSekarang = (int) $now->format('H');
                            $salam = 'Selamat Datang';
                            if ($jamSekarang >= 5 && $jamSekarang < 11) $salam = 'Selamat Pagi';
                            elseif ($jamSekarang >= 11 && $jamSekarang < 15) $salam = 'Selamat Siang';
                            elseif ($jamSekarang >= 15 && $jamSekarang < 18) $salam = 'Selamat Sore';
                            else $salam = 'Selamat Malam';
                        @endphp
                        {{ $salam }}, {{ explode(' ', $user->name)[0] }}
                    </h1>
                    <span class="user-role-pill text-[10px] sm:text-xs px-2 py-0.5 rounded-full font-semibold"
                          style="background:#0c1f33;color:#38bdf8;border:1px solid #0ea5e940;">
                        {{ $user->tipe_user_label }}
                    </span>
                </div>
                <p class="text-[11px] sm:text-xs text-gray-400 mt-0.5">
                    @if($user->isPegawai())
                        NIP: {{ $user->nip ?? '-' }}
                    @elseif($user->isAhliBidang())
                        No. Kontrak: {{ $user->nomor_kontrak ?? $user->nim_nisn ?? '-' }} @if($user->posisi_ahli)· {{ $user->posisi_ahli }}@endif
                    @else
                        NIM: {{ $user->nim_nisn ?? '-' }}
                    @endif
                    · Diskominfo Sumut
                </p>
            </div>
        </div>

        <!-- Header Right: Clock & Date -->
        <div class="hidden sm:flex flex-col items-end">
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-xl text-xs font-medium home-inner-card">
                <span class="w-2 h-2 rounded-full bg-green-400 pulse-green"></span>
                <span class="text-gray-300 font-mono">{{ $now->format('H:i') }} WIB</span>
            </div>
            <p class="text-[11px] text-gray-400 mt-1">
                {{ $now->locale('id')->translatedFormat('l, d F Y') }}
            </p>
        </div>
    </header>

    <!-- ── 2. QUICK PRESENSI STATUS HERO CARD (CLEAN & THEMED) ─────────── -->
    <div class="home-hero-card rounded-2xl p-3.5 sm:p-5 mb-3.5 sm:mb-5 transition-colors">
        @if($isMagangBelumMulai)
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] sm:text-xs font-semibold mb-1.5"
                         style="background:rgba(245,158,11,0.12);color:#f59e0b;border:1px solid rgba(245,158,11,0.25);">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                        <span>{{ $user->isAhliBidang() ? 'Masa Kontrak Belum Dimulai' : 'Masa Magang Belum Dimulai' }}</span>
                    </div>

                    <h2 class="text-sm sm:text-base font-bold text-white leading-snug">
                        Akun Aktif — Menunggu Tanggal Mulai
                    </h2>

                    <p class="text-[11px] sm:text-xs text-gray-400 mt-1 max-w-lg leading-relaxed">
                        Periode {{ $user->isAhliBidang() ? 'kontrak' : 'magang' }} dijadwalkan <strong class="text-gray-200">{{ $user->tanggal_mulai_magang ? $user->tanggal_mulai_magang->locale('id')->translatedFormat('d F Y') : '-' }}</strong> (Sisa {{ $user->tanggal_mulai_magang ? Carbon\Carbon::today('Asia/Jakarta')->diffInDays($user->tanggal_mulai_magang) : 0 }} hari).
                        @if($user->hasFaceRegistered())
                            <span class="text-emerald-400 font-semibold block sm:inline mt-0.5 sm:mt-0">Data wajah biometrik telah siap.</span>
                        @else
                            <span class="text-amber-400 font-semibold block sm:inline mt-0.5 sm:mt-0">Silakan daftarkan wajah biometrik sekarang.</span>
                        @endif
                    </p>
                </div>

                <!-- Direct CTA Button -->
                <div class="flex-shrink-0">
                    <a href="{{ $user->hasFaceRegistered() ? route('user.profil') : route('user.profil', ['register_face' => 1]) }}"
                       class="btn-cta-absen inline-flex items-center gap-2 px-3.5 py-2.5 sm:px-5 sm:py-3 rounded-xl text-xs sm:text-sm font-bold text-white shadow-md transition hover:opacity-95 active:scale-95"
                       style="background:linear-gradient(135deg, #0ea5e9 0%, #06b6d4 50%, #14b8a6 100%);">
                        <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 8V6a2 2 0 0 1 2-2h2"/><path d="M4 16v2a2 2 0 0 0 2 2h2"/><path d="M16 4h2a2 2 0 0 1 2 2v2"/><path d="M16 20h2a2 2 0 0 0 2-2v-2"/>
                            <line x1="9" y1="10" x2="9.01" y2="10" stroke-width="3"/><line x1="15" y1="10" x2="15.01" y2="10" stroke-width="3"/><path d="M9.5 15a3.5 3.5 0 0 0 5 0"/>
                        </svg>
                        <span>{{ $user->hasFaceRegistered() ? 'Cek Biometrik' : 'Daftarkan Wajah' }}</span>
                    </a>
                </div>
            </div>

            <!-- Single-line clean summary footer for Pre-intern -->
            <div class="mt-3 pt-2.5 border-t border-gray-800 flex items-center justify-between text-[11px] sm:text-xs text-gray-400 flex-wrap gap-2">
                <div>
                    Biometrik: 
                    @if($user->hasFaceRegistered())
                        <strong class="text-emerald-400 font-bold">Siap Digunakan</strong>
                    @else
                        <strong class="text-amber-400 font-bold">Belum Terdaftar</strong>
                    @endif
                </div>
                <a href="{{ route('user.riwayat') }}" class="text-cyan-400 font-semibold hover:underline flex items-center gap-1">
                    <span>Rincian Absen</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        @elseif($isMagangSelesai)
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] sm:text-xs font-semibold mb-1.5"
                         style="background:rgba(239,68,68,0.12);color:#ef4444;border:1px solid rgba(239,68,68,0.25);">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>
                        <span>{{ $user->isAhliBidang() ? 'Masa Kontrak Telah Berakhir' : 'Masa Magang Telah Berakhir' }}</span>
                    </div>

                    <h2 class="text-sm sm:text-base font-bold text-white leading-snug">
                        Periode {{ $user->isAhliBidang() ? 'Kontrak' : 'Magang' }} Telah Berakhir
                    </h2>

                    <p class="text-[11px] sm:text-xs text-gray-400 mt-1 max-w-lg leading-relaxed">
                        Selesai pada <strong class="text-gray-200">{{ $user->tanggal_selesai_magang ? $user->tanggal_selesai_magang->locale('id')->translatedFormat('d F Y') : '-' }}</strong>. Terima kasih atas dedikasi Anda.
                    </p>
                </div>
            </div>
            <div class="mt-3 pt-2.5 border-t border-gray-800 flex items-center justify-between text-[11px] sm:text-xs text-gray-400 flex-wrap gap-2">
                <div>
                    Total Hadir: <strong class="text-cyan-400 font-bold">{{ $stats['totalHadir'] }} Hari</strong> ({{ $stats['rate'] }}%)
                </div>
                <a href="{{ route('user.riwayat') }}" class="text-cyan-400 font-semibold hover:underline flex items-center gap-1">
                    <span>Lihat Rekap</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        @else
            @if(isset($todayHoliday) && $todayHoliday)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
                    <div>
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] sm:text-xs font-bold mb-1.5 bg-amber-500/15 text-amber-400 border border-amber-500/30">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                            <span>Hari Libur Nasional: {{ $todayHoliday->nama }}</span>
                        </div>
                        <h2 class="text-sm sm:text-base font-bold text-white leading-snug">
                            Hari Libur Resmi Nasional
                        </h2>
                        <p class="text-[11px] sm:text-xs text-gray-400 mt-1 max-w-lg leading-relaxed">
                            Presensi harian dan apel pagi hari ini otomatis ditiadakan tanpa catatan alpa.
                        </p>
                    </div>
                    <div class="flex-shrink-0">
                        <span class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold text-amber-300 bg-amber-500/10 border border-amber-500/30">
                            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Libur Resmi</span>
                        </span>
                    </div>
                </div>
                <div class="mt-3 pt-2.5 border-t border-gray-800 flex items-center justify-between text-[11px] sm:text-xs text-gray-400 flex-wrap gap-2">
                    <div>
                        Hari Kerja Efektif: <strong class="text-cyan-400 font-bold">{{ $stats['totalHariKerja'] }} Hari</strong> (Hari Libur Tidak Dihitung Alpa)
                    </div>
                    <a href="{{ route('user.riwayat') }}" class="text-cyan-400 font-semibold hover:underline flex items-center gap-1">
                        <span>Rincian Absen</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            @else
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] sm:text-xs font-semibold mb-1.5 {{ $todayAttendances->count() ? 'status-pill-hadir' : 'status-pill-belum' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $todayAttendances->count() ? 'bg-emerald-400' : 'bg-cyan-400 animate-pulse' }}"></span>
                        <span>{{ $todayAttendances->count() ? 'Presensi Hari Ini Tercatat' : 'Belum Absen Masuk' }}</span>
                    </div>

                    <h2 class="text-sm sm:text-base font-bold text-white leading-snug">
                        @if($todayAttendances->count())
                            Presensi Anda Telah Tercatat
                        @else
                            Sesi Presensi Siap Digunakan
                        @endif
                    </h2>

                    <p class="text-[11px] sm:text-xs text-gray-400 mt-1 max-w-lg leading-relaxed">
                        @if($todayAttendances->count())
                            Tercatat pukul <strong class="text-gray-300">{{ \Carbon\Carbon::parse($todayAttendances->first()->checked_in_at)->setTimezone('Asia/Jakarta')->format('H:i') }} WIB</strong>. Tetap semangat bertugas.
                        @else
                            Verifikasi wajah dan GPS di area kantor Diskominfo Sumut.
                        @endif
                    </p>
                </div>

                <!-- Direct CTA Button -->
                <div class="flex-shrink-0">
                    <a href="{{ $user->hasFaceRegistered() ? route('user.presensi') : route('user.profil', ['register_face' => 1]) }}"
                       class="btn-cta-absen inline-flex items-center gap-2 px-3.5 py-2.5 sm:px-5 sm:py-3 rounded-xl text-xs sm:text-sm font-bold text-white shadow-md transition hover:opacity-95 active:scale-95"
                       style="background:linear-gradient(135deg, #0ea5e9 0%, #06b6d4 50%, #14b8a6 100%);">
                        <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 8V6a2 2 0 0 1 2-2h2"/><path d="M4 16v2a2 2 0 0 0 2 2h2"/><path d="M16 4h2a2 2 0 0 1 2 2v2"/><path d="M16 20h2a2 2 0 0 0 2-2v-2"/>
                        </svg>
                        <span>{{ $todayAttendances->count() ? 'Buka Absensi' : 'Absen Sekarang' }}</span>
                    </a>
                </div>
            </div>

            <!-- Single-line clean summary footer -->
            <div class="mt-3 pt-2.5 border-t border-gray-800 flex items-center justify-between text-[11px] sm:text-xs text-gray-400 flex-wrap gap-2">
                <div>
                    Hadir: <strong class="text-cyan-400 font-bold">{{ $stats['rate'] }}%</strong> · {{ $stats['totalHadir'] }} dari {{ $stats['totalHariKerja'] }} Hari Kerja
                </div>
                <a href="{{ route('user.riwayat') }}" class="text-cyan-400 font-semibold hover:underline flex items-center gap-1">
                    <span>Rincian Absen</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            @endif
        @endif
    </div>

    <!-- ── 3. PUSAT INFORMASI & PENGUMUMAN KEDINASAN ─────────────────────── -->
    <div class="mb-3.5 sm:mb-5">
        <div class="flex items-center justify-between mb-2 sm:mb-3">
            <h2 class="text-[11px] sm:text-xs font-bold text-gray-400 uppercase tracking-wider">Informasi & Pengumuman Dinas</h2>
            <span class="text-[10px] sm:text-[11px] text-gray-500">Diskominfo Sumut</span>
        </div>

        <!-- 3 Info Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5 sm:gap-3">

            <!-- Card 1: Biometrik -->
            <div class="home-card rounded-xl sm:rounded-2xl p-3 sm:p-4 flex flex-col justify-between">
                <div>
                    <span class="text-[9px] sm:text-[10px] font-bold text-cyan-500 uppercase tracking-wider">Proteksi Sistem</span>
                    <h3 class="text-xs sm:text-sm font-bold text-white mt-0.5 sm:mt-1">Biometrik Wajah & Radius 40m</h3>
                    <p class="text-[11px] sm:text-xs text-gray-400 mt-1 leading-relaxed">
                        Verifikasi gerakan wajah liveness dan geofence GPS kantor 40 meter untuk menjamin kehadiran asli.
                    </p>
                </div>
                <p class="text-[10px] sm:text-[11px] text-cyan-400 font-medium mt-2.5 pt-2 border-t border-gray-800">
                    Aktif & Terintegrasi
                </p>
            </div>

            <!-- Card 2: Apel Pagi -->
            <div class="home-card rounded-xl sm:rounded-2xl p-3 sm:p-4 flex flex-col justify-between">
                <div>
                    <span class="text-[9px] sm:text-[10px] font-bold text-amber-500 uppercase tracking-wider">Jadwal Mingguan</span>
                    <h3 class="text-xs sm:text-sm font-bold text-white mt-0.5 sm:mt-1">Apel Pagi Gabungan</h3>
                    <p class="text-[11px] sm:text-xs text-gray-400 mt-1 leading-relaxed">
                        Setiap Senin pukul 07:30 – 08:00 WIB di Halaman Kantor Diskominfo Sumut. Seluruh ASN & Pemagang wajib hadir.
                    </p>
                </div>
                <p class="text-[10px] sm:text-[11px] text-amber-400 font-medium mt-2.5 pt-2 border-t border-gray-800">
                    Senin · 07:30 WIB
                </p>
            </div>

            <!-- Card 3: Jam Kerja -->
            <div class="home-card rounded-xl sm:rounded-2xl p-3 sm:p-4 flex flex-col justify-between">
                <div>
                    <span class="text-[9px] sm:text-[10px] font-bold text-emerald-500 uppercase tracking-wider">Ketentuan Dinas</span>
                    <h3 class="text-xs sm:text-sm font-bold text-white mt-0.5 sm:mt-1">Jam Operasional Dinas</h3>
                    <p class="text-[11px] sm:text-xs text-gray-400 mt-1 leading-relaxed">
                        Senin s/d Kamis pukul 07:30 – 16:00 WIB, dan Jumat pukul 07:30 – 16:30 WIB.
                    </p>
                </div>
                <p class="text-[10px] sm:text-[11px] text-emerald-400 font-medium mt-2.5 pt-2 border-t border-gray-800">
                    Senin – Jumat
                </p>
            </div>

        </div>
    </div>



    <!-- ── 5. SESI HARI INI & AGENDA TERDEKAT ────────────────────────────── -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5 sm:gap-4 mb-5 sm:mb-6">

        <!-- Sesi Hari Ini -->
        <div class="home-card rounded-xl sm:rounded-2xl p-3 sm:p-4">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-[11px] sm:text-xs font-bold text-gray-400 uppercase tracking-wider">Sesi Absensi Hari Ini</h3>
                <span class="text-[11px] sm:text-xs text-cyan-400 font-mono">{{ $now->format('H:i') }} WIB</span>
            </div>
            <div class="space-y-1.5 sm:space-y-2">
                @forelse($activeSchedules as $sch)
                <div class="home-inner-card rounded-xl p-2 sm:p-2.5 flex items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full {{ $sch['sudah_absen'] ? 'bg-emerald-400' : ($sch['is_active'] ? 'bg-cyan-400 pulse-green' : 'bg-gray-600') }} flex-shrink-0"></div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-white truncate">{{ $sch['label'] }}</p>
                            <p class="text-[10px] sm:text-[11px] text-gray-400">{{ $sch['jam_mulai'] }} – {{ $sch['jam_selesai'] }} WIB</p>
                        </div>
                    </div>
                    @if($isMagangBelumMulai)
                        <span class="text-[9px] sm:text-[10px] px-2 py-0.5 rounded-full font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/20 flex-shrink-0">Belum Mulai</span>
                    @elseif($sch['sudah_absen'])
                        <span class="text-[9px] sm:text-[10px] px-2 py-0.5 rounded-full font-bold bg-green-500/20 text-green-400 flex-shrink-0">Hadir</span>
                    @elseif($sch['is_active'])
                        <a href="{{ route('user.presensi') }}" class="text-[9px] sm:text-[10px] px-2.5 py-1 rounded-full font-bold bg-cyan-500 text-white hover:bg-cyan-400 transition flex-shrink-0">Absen</a>
                    @else
                        <span class="text-[9px] sm:text-[10px] text-gray-500 flex-shrink-0">Terkunci</span>
                    @endif
                </div>
                @empty
                <p class="text-[11px] text-gray-500 py-3 text-center">Tidak ada sesi absensi aktif saat ini.</p>
                @endforelse
            </div>
        </div>

        <!-- Agenda Mendatang -->
        <div class="home-card rounded-xl sm:rounded-2xl p-3 sm:p-4">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-[11px] sm:text-xs font-bold text-gray-400 uppercase tracking-wider">Agenda Kegiatan</h3>
                <a href="{{ route('user.agenda') }}" class="text-[11px] sm:text-xs text-cyan-400 hover:underline">Semua →</a>
            </div>
            <div class="space-y-1.5 sm:space-y-2">
                @forelse($upcomingAgendas as $agenda)
                <div class="home-inner-card rounded-xl p-2 sm:p-2.5 flex items-center justify-between gap-2.5">
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-white truncate">{{ $agenda->nama_acara }}</p>
                        <p class="text-[10px] sm:text-[11px] text-gray-400">{{ \Carbon\Carbon::parse($agenda->tanggal)->locale('id')->translatedFormat('d M Y') }} · {{ substr($agenda->jam_mulai,0,5) }} WIB</p>
                    </div>
                    <span class="text-[9px] px-1.5 py-0.5 rounded font-semibold flex-shrink-0 {{ $agenda->target_user === 'pegawai_saja' ? 'bg-blue-500/15 text-blue-300' : 'bg-emerald-500/15 text-emerald-300' }}">
                        {{ $agenda->target_user === 'pegawai_saja' ? 'ASN' : 'Seluruh SDM' }}
                    </span>
                </div>
                @empty
                <p class="text-[11px] text-gray-500 py-3 text-center">Belum ada agenda mendatang.</p>
                @endforelse
            </div>
        </div>

    </div>

</div>

{{-- ══════════════════════════════════════════════════════════
     POPUP INTERSTITIAL (IKLAN/PERINGATAN RESMI DINAS): HARI PENTING & APEL PAGI
     - Background full-screen blur (backdrop-filter: blur(12px))
     - Card fokus di tengah layar (Centered modal)
     - Sentuh/klik area di luar card langsung menutup popup
     - Tombol Tutup & navigasi multi-pengumuman
══════════════════════════════════════════════════════════ --}}
@if(isset($floatingNotices) && $floatingNotices->count() > 0)
<div x-data="{
        notices: {{ Js::from($floatingNotices) }},
        currentIndex: 0,
        dismissed: false,
        sessionKey: 'siapel_announcement_closed_user_{{ auth()->id() }}',
        dismiss() {
            this.dismissed = true;
            try {
                sessionStorage.setItem(this.sessionKey, '1');
            } catch(e){}
            document.documentElement.classList.remove('has-notice-modal');
            document.body.classList.remove('overflow-hidden');
            const bottomNav = document.getElementById('user-bottom-nav');
            if (bottomNav) bottomNav.style.display = 'block';
        },
        init() {
            try {
                if (sessionStorage.getItem(this.sessionKey) === '1') {
                    this.dismissed = true;
                    document.documentElement.classList.remove('has-notice-modal');
                }
            } catch(e){}
            if (!this.dismissed && this.notices && this.notices.length > 0) {
                document.documentElement.classList.add('has-notice-modal');
                document.body.classList.add('overflow-hidden');
                const bottomNav = document.getElementById('user-bottom-nav');
                if (bottomNav) bottomNav.style.display = 'none';
            }
        }
     }"
     x-show="!dismissed && notices.length > 0"
     x-cloak
     @click.self="dismiss()"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="popup-notice-backdrop fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6 overflow-hidden"
     style="background-color: rgba(9, 13, 22, 0.85); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);"
     role="dialog"
     aria-modal="true">

    <!-- Compact Clean Card Container (Zero Scroll, Fits 1 Screen) -->
    <div @click.stop
         x-show="!dismissed"
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="opacity-0 scale-95 translate-y-3"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-3"
         class="popup-notice-card w-full max-w-sm sm:max-w-md rounded-3xl p-5 sm:p-6 relative shadow-2xl overflow-hidden my-auto border">

        <!-- Top Right Close Button -->
        <button @click="dismiss()"
                type="button"
                class="popup-close-btn absolute top-4 right-4 w-8 h-8 rounded-full flex items-center justify-center transition active:scale-95"
                title="Tutup Notifikasi">
            <svg class="w-4 h-4 text-gray-400 hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <!-- Badge & Multi-notice Pagination Header -->
        <div class="flex items-center gap-2 mb-2.5 pr-8">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider shadow-sm"
                  :class="{
                      'floating-badge-rose': notices[currentIndex].badge_color === 'rose',
                      'floating-badge-amber': notices[currentIndex].badge_color === 'amber',
                      'floating-badge-cyan': notices[currentIndex].badge_color === 'cyan'
                  }">
                <span class="w-2 h-2 rounded-full"
                      :class="{
                          'bg-rose-500 animate-ping': notices[currentIndex].badge_color === 'rose',
                          'bg-amber-400': notices[currentIndex].badge_color === 'amber',
                          'bg-cyan-400': notices[currentIndex].badge_color === 'cyan'
                      }"></span>
                <span x-text="notices[currentIndex].badge_label"></span>
            </span>

            <template x-if="notices.length > 1">
                <span class="text-xs text-gray-500 dark:text-gray-400 font-bold"
                      x-text="'(Agenda ' + (currentIndex + 1) + ' dari ' + notices.length + ')'"></span>
            </template>
        </div>

        <!-- Title Header -->
        <div class="mb-3">
            <p class="text-[10px] sm:text-[11px] font-bold text-cyan-500 dark:text-cyan-400 uppercase tracking-wider">Pengumuman Resmi Kedinasan</p>
            <h3 class="popup-title font-extrabold text-lg sm:text-xl leading-tight mt-0.5 text-slate-900 dark:text-white"
                x-text="notices[currentIndex].nama_acara"></h3>
        </div>

        <!-- Jadwal & Waktu Box (Single Compact Well) -->
        <div class="popup-info-well rounded-2xl p-3 mb-3 flex items-center gap-3">
            <div class="w-8 h-8 rounded-xl bg-cyan-500/10 flex items-center justify-center shrink-0 text-cyan-500 dark:text-cyan-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-[10px] text-gray-500 dark:text-gray-400 font-medium">Jadwal & Waktu Pelaksanaan</p>
                <p class="popup-time text-xs sm:text-sm font-bold mt-0.5 text-slate-800 dark:text-white" x-text="notices[currentIndex].waktu"></p>
            </div>
        </div>

        <!-- Description Note -->
        <p class="popup-desc text-xs leading-relaxed mb-4 text-slate-600 dark:text-slate-300"
           x-text="notices[currentIndex].keterangan"></p>

        <!-- Multi-item Carousel Navigation (if > 1) -->
        <template x-if="notices.length > 1">
            <div class="flex items-center justify-between mb-3.5 pb-2.5 border-b popup-divider">
                <span class="text-xs text-gray-500 dark:text-gray-400 font-medium">Agenda lainnya:</span>
                <div class="flex items-center gap-1.5">
                    <button @click="currentIndex = (currentIndex > 0 ? currentIndex - 1 : notices.length - 1)"
                            type="button"
                            class="px-2.5 py-1 rounded-lg text-xs font-bold text-gray-600 dark:text-gray-300 hover:text-cyan-500 bg-gray-100 dark:bg-white/5 hover:bg-gray-200 dark:hover:bg-white/10 transition flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        <span>Sebelumnya</span>
                    </button>
                    <button @click="currentIndex = (currentIndex < notices.length - 1 ? currentIndex + 1 : 0)"
                            type="button"
                            class="px-2.5 py-1 rounded-lg text-xs font-bold text-gray-600 dark:text-gray-300 hover:text-cyan-500 bg-gray-100 dark:bg-white/5 hover:bg-gray-200 dark:hover:bg-white/10 transition flex items-center gap-1">
                        <span>Berikutnya</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </template>

        <!-- CTA Action Buttons -->
        <div class="space-y-2">
            <template x-if="notices[currentIndex].is_today">
                <a href="{{ route('user.presensi') }}"
                   class="w-full py-3 px-4 rounded-xl font-bold text-xs sm:text-sm text-slate-900 bg-cyan-400 hover:bg-cyan-300 shadow-lg shadow-cyan-500/20 text-center flex items-center justify-center gap-2 transition active:scale-95">
                    <span>Lakukan Presensi Sekarang</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </template>
            <template x-if="!notices[currentIndex].is_today">
                <a href="{{ route('user.agenda') }}"
                   class="w-full py-3 px-4 rounded-xl font-bold text-xs sm:text-sm text-slate-900 bg-cyan-400 hover:bg-cyan-300 shadow-lg shadow-cyan-500/20 text-center flex items-center justify-center gap-2 transition active:scale-95">
                    <span>Lihat di Agenda Kegiatan</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </template>
            <button type="button"
                    @click="dismiss()"
                    class="popup-btn-dismiss w-full py-2.5 px-4 rounded-xl text-xs font-semibold text-center active:scale-95 transition">
                <span>Tutup & Lanjutkan ke Beranda</span>
            </button>
        </div>

    </div>
</div>@endif

{{-- ══════════════════════════════════════════════════════════
     BOTTOM NAVIGATION (Mobile Native App Bar)
══════════════════════════════════════════════════════════ --}}
<nav id="user-bottom-nav" class="bottom-nav fixed bottom-0 left-0 right-0 z-50 lg:hidden">
    <div class="max-w-md mx-auto flex items-center justify-around px-2 pt-2 pb-safe" style="padding-bottom:max(10px,env(safe-area-inset-bottom));">
        <!-- Beranda Active -->
        <a href="{{ route('user.dashboard') }}" class="nav-item active text-cyan-400">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
            <span>Beranda</span>
        </a>

        <!-- Agenda -->
        <a href="{{ route('user.agenda') }}" class="nav-item text-gray-400 hover:text-gray-200">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>Agenda</span>
        </a>

        <!-- Absen Center Button -->
        <div class="flex flex-col items-center gap-1" style="margin-top:-6px;">
            <a href="{{ route('user.presensi') }}" class="nav-center-btn" title="Buka Kamera Presensi">
                <svg class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 8V6a2 2 0 0 1 2-2h2"/><path d="M4 16v2a2 2 0 0 0 2 2h2"/><path d="M16 4h2a2 2 0 0 1 2 2v2"/><path d="M16 20h2a2 2 0 0 0 2-2v-2"/>
                    <line x1="9" y1="10" x2="9.01" y2="10" stroke-width="3"/><line x1="15" y1="10" x2="15.01" y2="10" stroke-width="3"/><path d="M9.5 15a3.5 3.5 0 0 0 5 0"/>
                </svg>
            </a>
            <span class="text-xs font-bold text-cyan-400">Absen</span>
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

<script>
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