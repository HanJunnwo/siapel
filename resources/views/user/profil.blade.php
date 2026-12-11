<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pengaturan & Profil – SIAPEL Diskominfo Sumut</title>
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
        })();
    </script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        :root {
            --bg: #090d16;
            --card: #0f172a;
            --border: #1e293b;
        }
        body {
            background-color: var(--bg);
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        /* ── Comprehensive Light Mode High-Contrast Rules ── */
        html.light {
            --bg: #f8fafc;
            --card: #ffffff;
            --border: #e2e8f0;
        }
        html.light body {
            background-color: #f8fafc !important;
            color: #0f172a !important;
        }
        html.light .card-box {
            background: #ffffff !important;
            border-color: #e2e8f0 !important;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.02) !important;
        }
        html.light .card-inner {
            background-color: #f8fafc !important;
            border-color: #e2e8f0 !important;
        }
        html.light .text-white {
            color: #0f172a !important;
        }
        html.light .text-gray-200 {
            color: #1e293b !important;
        }
        html.light .text-gray-300 {
            color: #334155 !important;
        }
        html.light .text-gray-400,
        html.light .text-gray-500 {
            color: #475569 !important;
        }
        html.light .border-gray-800,
        html.light .border-gray-700,
        html.light [style*="border:1px solid #1e293b"],
        html.light [style*="border: 1px solid #1e293b"] {
            border-color: #e2e8f0 !important;
        }
        html.light input,
        html.light select {
            background-color: #ffffff !important;
            border-color: #cbd5e1 !important;
            color: #0f172a !important;
            color-scheme: light !important;
        }
        html.light input:focus,
        html.light select:focus {
            border-color: #0284c7 !important;
            box-shadow: 0 0 0 1px #0284c7 !important;
        }
        html.light input::placeholder {
            color: #94a3b8 !important;
        }
        /* Date picker wrapper — white bg with clean border */
        html.light .auth-date-wrapper {
            background: #ffffff !important;
            border-color: #cbd5e1 !important;
            border-width: 1.5px !important;
        }
        html.light .auth-date-wrapper:hover {
            border-color: #94a3b8 !important;
        }
        html.light .auth-date-input {
            color: #0f172a !important;
            color-scheme: light !important;
        }
        html.light .auth-date-icon {
            color: #0369a1 !important;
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

        /* Bottom Nav */
        .bottom-nav {
            background: rgba(13, 17, 23, .95);
            backdrop-filter: blur(20px);
            border-top: 1px solid #1f2937;
        }
        html.light .bottom-nav {
            background: rgba(255, 255, 255, 0.96) !important;
            border-top: 1px solid #e2e8f0 !important;
            box-shadow: 0 -4px 16px rgba(0,0,0,0.03) !important;
        }
        html.light .bottom-nav .nav-item {
            color: #64748b !important;
        }
        html.light .bottom-nav .nav-item.active {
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

        /* Foto Ulang Button Light & Dark mode high contrast */
        .btn-retake-photo {
            background-color: #1e293b;
            color: #cbd5e1;
            border: 1px solid #334155;
        }
        .btn-retake-photo:hover {
            background-color: #334155;
            color: #ffffff;
        }
        html.light .btn-retake-photo {
            background-color: #f1f5f9 !important;
            color: #334155 !important;
            border: 1px solid #cbd5e1 !important;
        }
        html.light .btn-retake-photo:hover {
            background-color: #e2e8f0 !important;
            color: #0f172a !important;
        }
        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
            padding: 4px 6px;
            cursor: pointer;
            text-decoration: none;
        }
        .nav-item span {
            font-size: .62rem;
            font-weight: 600;
        }
        .nav-item svg {
            width: 1.25rem;
            height: 1.25rem;
        }
        .nav-center-btn {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 50%, #14b8a6 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 16px rgba(6, 182, 212, .45), 0 3px 12px rgba(0, 0, 0, .35);
            margin-top: -18px;
        }
        .nav-center-btn svg {
            width: 1.35rem;
            height: 1.35rem;
        }
    </style>
</head>
<body class="text-white min-h-screen pb-24 sm:pb-32 lg:pl-64" x-data="userSettings()" x-init="init()">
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
                <span class="siapel-loader-subtitle">Memuat profil...</span>
            </div>
        </div>
    </div>
    <script>
        (function() {
            var loader = document.getElementById('siapel-page-loader');
            function closeLdr() {
                if (!loader || loader.classList.contains('siapel-loader-hidden')) return;
                loader.classList.add('siapel-loader-hidden');
                setTimeout(function() { if (loader && loader.parentNode) loader.parentNode.removeChild(loader); }, 320);
            }
            if (document.readyState === 'complete') {
                setTimeout(closeLdr, 50);
            } else {
                window.addEventListener('load', closeLdr);
                document.addEventListener('DOMContentLoaded', closeLdr);
            }
            setTimeout(closeLdr, 450);
        })();
    </script>

<div class="max-w-2xl mx-auto px-3.5 sm:px-6 pt-3.5 sm:pt-5 space-y-3.5 sm:space-y-6">

    <!-- Header Navigation -->
    <div class="flex items-center gap-2.5 sm:gap-3 pb-3 sm:pb-4 border-b border-gray-800">
        <a href="{{ route('user.dashboard') }}"
           class="header-back-btn w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl flex items-center justify-center transition flex-shrink-0"
           title="Kembali ke Beranda">
            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div class="min-w-0">
            <h1 class="text-base sm:text-xl font-bold text-white leading-tight">Pengaturan & Profil</h1>
            <p class="text-[11px] sm:text-xs text-gray-400 truncate">Kelola preferensi tema dan koreksi informasi akun</p>
        </div>
    </div>

    <!-- Feedback Alerts -->
    @if(session('success'))
        <div class="flex items-center gap-2.5 sm:gap-3 px-3.5 py-2.5 sm:px-4 sm:py-3.5 rounded-xl sm:rounded-2xl border border-emerald-400/40 bg-emerald-400/10 shadow-lg" style="background-color: rgba(16, 185, 129, 0.1);">
            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <p class="text-xs sm:text-sm font-semibold text-emerald-300">{{ session('success') }}</p>
        </div>
    @endif

    @if($errors->any())
        <div class="p-3 sm:p-4 rounded-xl sm:rounded-2xl border border-rose-400/40 bg-rose-400/10 space-y-1 sm:space-y-1.5 shadow-lg" style="background-color: rgba(244, 63, 94, 0.1);">
            <p class="text-[11px] sm:text-xs font-bold text-rose-300">Mohon periksa kembali formulir:</p>
            @foreach($errors->all() as $err)
                <p class="text-[11px] sm:text-xs text-rose-300">• {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <!-- User Identity Overview Card -->
    <div class="card-box rounded-2xl sm:rounded-3xl p-4 sm:p-6 text-center" style="background:#0f172a;border:1px solid #1e293b;">
        <div class="relative w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-2.5 sm:mb-3" id="profil-avatar-top-container">
            <img id="profil-top-avatar-img"
                 src="{{ auth()->user()->face_photo_path ? asset('storage/' . auth()->user()->face_photo_path) . '?v=' . (auth()->user()->face_registered_at?->timestamp ?? time()) : '' }}"
                 class="profil-face-avatar w-16 h-16 sm:w-20 sm:h-20 rounded-full object-cover ring-4 ring-cyan-500/40 mx-auto {{ auth()->user()->face_photo_path ? '' : 'hidden' }}"
                 alt="Foto Wajah"
                 onerror="this.classList.add('hidden'); document.getElementById('profil-avatar-fallback').classList.remove('hidden');">
            <div id="profil-avatar-fallback" class="user-profile-avatar w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-gradient-to-br from-cyan-500 to-teal-600 flex items-center justify-center text-xl sm:text-2xl font-bold mx-auto shadow-lg text-white {{ auth()->user()->face_photo_path ? 'hidden' : '' }}">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div class="absolute bottom-0 right-0 w-4 h-4 sm:w-5 sm:h-5 rounded-full border-2 border-white dark:border-slate-900 bg-emerald-400 shadow-sm" title="Akun Aktif"></div>
        </div>

        <h2 class="text-base sm:text-lg font-bold text-white">{{ auth()->user()->name }}</h2>
        <p class="text-[11px] sm:text-xs text-gray-400 mt-0.5">
            @if(auth()->user()->isPegawai())
                NIP: {{ auth()->user()->nip ?? '-' }}
            @elseif(auth()->user()->isAhliBidang())
                No. Kontrak: {{ auth()->user()->nomor_kontrak ?? auth()->user()->nim_nisn ?? '-' }} @if(auth()->user()->posisi_ahli)· {{ auth()->user()->posisi_ahli }}@endif
            @else
                NIM: {{ auth()->user()->nim_nisn ?? '-' }}
            @endif
        </p>
        <div class="mt-2.5 sm:mt-3 flex items-center justify-center gap-1.5 sm:gap-2 flex-wrap">
            <span class="user-role-badge text-[10px] sm:text-xs px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full font-semibold border"
                  style="background:#0c1f33;color:#38bdf8;border-color:#0ea5e940;">
                {{ auth()->user()->tipe_user_label }}
            </span>
            <span id="profil-top-face-badge-wrapper">
                @if(auth()->user()->hasFaceRegistered())
                    <span class="user-face-badge text-[10px] sm:text-xs px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full font-semibold border inline-flex items-center gap-1 sm:gap-1.5">
                        <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Biometrik Aktif</span>
                    </span>
                @endif
            </span>
        </div>
    </div>

    <!-- Section 1: Pengaturan Mode Tampilan (Dark & Light Mode) -->
    <div class="card-box rounded-3xl p-5 sm:p-6 space-y-4" style="background:#0f172a;border:1px solid #1e293b;">
        <div class="pb-3 border-b border-gray-800">
            <h3 class="text-sm font-bold text-white flex items-center gap-2">
                <svg class="w-4 h-4 text-amber-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                </svg>
                Tema Tampilan Sistem
            </h3>
            <p class="text-xs text-gray-400 mt-0.5">Pilih mode tampilan antarmuka (Light Mode atau Dark Mode)</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <!-- Option 1: Mode Terang (Light Mode) with Sun SVG Icon -->
            <button
                type="button"
                @click="setTheme('light')"
                class="theme-option-card"
                :class="theme === 'light' ? 'is-active' : 'is-inactive'"
            >
                <div class="option-icon sun-badge w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="5" stroke-width="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-1">
                        <span class="option-title text-xs sm:text-sm font-bold">Mode Terang</span>
                        <div class="option-radio w-4 h-4 rounded-full border flex items-center justify-center">
                            <div x-show="theme === 'light'" class="option-radio-dot w-1.5 h-1.5 rounded-full"></div>
                        </div>
                    </div>
                    <p class="option-desc text-[11px] mt-1 leading-relaxed">
                        Latar belakang putih bersih dengan kontras tinggi, ideal untuk suasana siang hari.
                    </p>
                </div>
            </button>

            <!-- Option 2: Mode Gelap (Dark Mode) with Moon SVG Icon -->
            <button
                type="button"
                @click="setTheme('dark')"
                class="theme-option-card"
                :class="theme === 'dark' ? 'is-active' : 'is-inactive'"
            >
                <div class="option-icon moon-badge w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-1">
                        <span class="option-title text-xs sm:text-sm font-bold">Mode Gelap</span>
                        <div class="option-radio w-4 h-4 rounded-full border flex items-center justify-center">
                            <div x-show="theme === 'dark'" class="option-radio-dot w-1.5 h-1.5 rounded-full"></div>
                        </div>
                    </div>
                    <p class="option-desc text-[11px] mt-1 leading-relaxed">
                        Tampilan gelap modern Siapel Kominfo, nyaman di mata dan hemat daya perangkat.
                    </p>
                </div>
            </button>
        </div>
    </div>

    <!-- Section 2: Form Edit Profil & Koreksi Data Registrasi -->
    <div class="card-box rounded-xl sm:rounded-3xl p-3.5 sm:p-6 space-y-3.5 sm:space-y-5" style="background:#0f172a;border:1px solid #1e293b;">
        <div class="pb-2.5 sm:pb-3 border-b border-gray-800">
            <h3 class="text-xs sm:text-sm font-bold text-white flex items-center gap-2">
                <svg class="w-4 h-4 text-cyan-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Koreksi & Edit Data Profil
            </h3>
            <p class="text-[11px] sm:text-xs text-gray-400 mt-0.5">Perbarui informasi jika terdapat kesalahan penginputan saat pendaftaran awal</p>
        </div>

        <form method="POST" action="{{ route('user.profil.update') }}" class="space-y-3 sm:space-y-4">
            @csrf
            @method('PUT')

            <!-- Nama Lengkap -->
            <div>
                <label class="block text-[11px] sm:text-xs font-semibold text-gray-300 mb-1">Nama Lengkap</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', auth()->user()->name) }}"
                    required
                    class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 rounded-lg sm:rounded-xl border border-gray-800 bg-gray-900/50 text-xs sm:text-sm text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition"
                    placeholder="Nama lengkap sesuai identitas"
                >
            </div>

            @if(auth()->user()->isPegawai())
                <!-- NIP Pegawai -->
                <div>
                    <label class="block text-[11px] sm:text-xs font-semibold text-gray-300 mb-1">Nomor Induk Pegawai (NIP)</label>
                    <input
                        type="text"
                        name="nip"
                        value="{{ old('nip', auth()->user()->nip) }}"
                        required
                        class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 rounded-lg sm:rounded-xl border border-gray-800 bg-gray-900/50 text-xs sm:text-sm text-white font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400 transition"
                        placeholder="Contoh: 199001012020011001"
                    >
                </div>
            @elseif(auth()->user()->isAhliBidang())
                <!-- Nomor Kontrak Ahli Bidang -->
                <div>
                    <label class="block text-[11px] sm:text-xs font-semibold text-gray-300 mb-1">Nomor Kontrak Kerja / SK</label>
                    <input
                        type="text"
                        name="nomor_kontrak"
                        value="{{ old('nomor_kontrak', auth()->user()->nomor_kontrak ?? auth()->user()->nim_nisn) }}"
                        required
                        class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 rounded-lg sm:rounded-xl border border-gray-800 bg-gray-900/50 text-xs sm:text-sm text-white font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400 transition"
                        placeholder="Contoh: 027/SPK/DISKOMINFO/2026"
                    >
                </div>

                <!-- Posisi / Keahlian Bidang -->
                <div>
                    <label class="block text-[11px] sm:text-xs font-semibold text-gray-300 mb-1">Posisi / Keahlian</label>
                    <input
                        type="text"
                        name="posisi_ahli"
                        value="{{ old('posisi_ahli', auth()->user()->posisi_ahli) }}"
                        class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 rounded-lg sm:rounded-xl border border-gray-800 bg-gray-900/50 text-xs sm:text-sm text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition"
                        placeholder="Contoh: Tenaga Ahli IT / Programmer"
                    >
                </div>

                <!-- Periode Kontrak -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 sm:gap-3">
                    <div>
                        <label class="block text-[11px] sm:text-xs font-semibold text-gray-300 mb-1">Tanggal Mulai Kontrak</label>
                        <div class="auth-date-wrapper relative flex items-center justify-between px-3 py-2 sm:px-3.5 sm:py-2.5 rounded-lg sm:rounded-xl border border-gray-800 bg-gray-900/50 cursor-pointer" onclick="try{ this.querySelector('input').showPicker(); }catch(e){ this.querySelector('input').focus(); }">
                            <input
                                type="date"
                                name="tanggal_mulai_magang"
                                value="{{ old('tanggal_mulai_magang', optional(auth()->user()->tanggal_mulai_magang)->format('Y-m-d')) }}"
                                required
                                class="auth-date-input w-full bg-transparent text-xs text-white border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 cursor-pointer"
                            >
                            <div class="auth-date-icon pointer-events-none ml-1.5 flex-shrink-0 text-cyan-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] sm:text-xs font-semibold text-gray-300 mb-1">Tanggal Selesai Kontrak</label>
                        <div class="auth-date-wrapper relative flex items-center justify-between px-3 py-2 sm:px-3.5 sm:py-2.5 rounded-lg sm:rounded-xl border border-gray-800 bg-gray-900/50 cursor-pointer" onclick="try{ this.querySelector('input').showPicker(); }catch(e){ this.querySelector('input').focus(); }">
                            <input
                                type="date"
                                name="tanggal_selesai_magang"
                                value="{{ old('tanggal_selesai_magang', optional(auth()->user()->tanggal_selesai_magang)->format('Y-m-d')) }}"
                                required
                                class="auth-date-input w-full bg-transparent text-xs text-white border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 cursor-pointer"
                            >
                            <div class="auth-date-icon pointer-events-none ml-1.5 flex-shrink-0 text-cyan-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- NIM / NISN Pemagang -->
                <div>
                    <label class="block text-[11px] sm:text-xs font-semibold text-gray-300 mb-1">Nomor Induk Mahasiswa / Siswa (NIM / NISN)</label>
                    <input
                        type="text"
                        name="nim_nisn"
                        value="{{ old('nim_nisn', auth()->user()->nim_nisn) }}"
                        required
                        class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 rounded-lg sm:rounded-xl border border-gray-800 bg-gray-900/50 text-xs sm:text-sm text-white font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400 transition"
                        placeholder="Contoh: 2024001"
                    >
                </div>

                <!-- Asal Kampus / Sekolah -->
                <div>
                    <label class="block text-[11px] sm:text-xs font-semibold text-gray-300 mb-1">Asal Kampus / Sekolah</label>
                    <input
                        type="text"
                        name="asal_sekolah"
                        value="{{ old('asal_sekolah', auth()->user()->asal_sekolah) }}"
                        required
                        class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 rounded-lg sm:rounded-xl border border-gray-800 bg-gray-900/50 text-xs sm:text-sm text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition"
                        placeholder="Nama perguruan tinggi atau sekolah"
                    >
                </div>

                <!-- Periode Magang -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 sm:gap-3">
                    <div>
                        <label class="block text-[11px] sm:text-xs font-semibold text-gray-300 mb-1">Tanggal Mulai Magang</label>
                        <div class="auth-date-wrapper relative flex items-center justify-between px-3 py-2 sm:px-3.5 sm:py-2.5 rounded-lg sm:rounded-xl border border-gray-800 bg-gray-900/50 cursor-pointer" onclick="try{ this.querySelector('input').showPicker(); }catch(e){ this.querySelector('input').focus(); }">
                            <input
                                type="date"
                                name="tanggal_mulai_magang"
                                value="{{ old('tanggal_mulai_magang', optional(auth()->user()->tanggal_mulai_magang)->format('Y-m-d')) }}"
                                required
                                class="auth-date-input w-full bg-transparent text-xs text-white border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 cursor-pointer"
                            >
                            <div class="auth-date-icon pointer-events-none ml-1.5 flex-shrink-0 text-cyan-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] sm:text-xs font-semibold text-gray-300 mb-1">Tanggal Selesai Magang</label>
                        <div class="auth-date-wrapper relative flex items-center justify-between px-3 py-2 sm:px-3.5 sm:py-2.5 rounded-lg sm:rounded-xl border border-gray-800 bg-gray-900/50 cursor-pointer" onclick="try{ this.querySelector('input').showPicker(); }catch(e){ this.querySelector('input').focus(); }">
                            <input
                                type="date"
                                name="tanggal_selesai_magang"
                                value="{{ old('tanggal_selesai_magang', optional(auth()->user()->tanggal_selesai_magang)->format('Y-m-d')) }}"
                                required
                                class="auth-date-input w-full bg-transparent text-xs text-white border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 cursor-pointer"
                            >
                            <div class="auth-date-icon pointer-events-none ml-1.5 flex-shrink-0 text-cyan-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Bidang / Unit Kerja -->
            <div>
                <label class="block text-[11px] sm:text-xs font-semibold text-gray-300 mb-1">Bidang / Unit Penempatan</label>
                <input
                    type="text"
                    name="bidang"
                    value="{{ old('bidang', auth()->user()->bidang) }}"
                    required
                    class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 rounded-lg sm:rounded-xl border border-gray-800 bg-gray-900/50 text-xs sm:text-sm text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition"
                    placeholder="Contoh: Bidang Aptika / Sekretariat / Bidang IKP"
                >
            </div>

            <!-- Email (Opsional) -->
            <div>
                <label class="block text-[11px] sm:text-xs font-semibold text-gray-300 mb-1">Alamat Email (Opsional)</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email', auth()->user()->email) }}"
                    class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 rounded-lg sm:rounded-xl border border-gray-800 bg-gray-900/50 text-xs sm:text-sm text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition"
                    placeholder="alamat@email.com"
                >
            </div>

            <!-- Ubah Password (Opsional) -->
            <div class="pt-2.5 sm:pt-3 border-t border-gray-800/80 space-y-2.5 sm:space-y-3">
                <p class="text-[11px] sm:text-xs font-semibold text-cyan-400">Ganti Password (Kosongkan jika tidak ingin mengubah)</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 sm:gap-3">
                    <div>
                        <label class="block text-[10px] sm:text-[11px] text-gray-400 mb-1">Password Baru</label>
                        <input
                            type="password"
                            name="password"
                            autocomplete="new-password"
                            class="w-full px-3 py-2 sm:px-3.5 sm:py-2 rounded-lg sm:rounded-xl border border-gray-800 bg-gray-900/50 text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition"
                            placeholder="Min. 6 karakter"
                        >
                    </div>
                    <div>
                        <label class="block text-[10px] sm:text-[11px] text-gray-400 mb-1">Ulangi Password Baru</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            autocomplete="new-password"
                            class="w-full px-3 py-2 sm:px-3.5 sm:py-2 rounded-lg sm:rounded-xl border border-gray-800 bg-gray-900/50 text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition"
                            placeholder="Konfirmasi password"
                        >
                    </div>
                </div>
            </div>

            <!-- Submit Button (High Contrast) -->
            <div class="pt-2.5 sm:pt-3 flex justify-end">
                <button
                    type="submit"
                    class="w-full sm:w-auto px-5 py-2.5 sm:px-7 sm:py-3 rounded-xl sm:rounded-2xl text-xs sm:text-sm font-bold text-slate-900 bg-cyan-400 hover:bg-cyan-300 transition-all shadow-lg shadow-cyan-500/20 active:scale-95"
                >
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>

    <!-- Section 3: Status Biometrik Wajah -->
    <div class="card-box rounded-xl sm:rounded-3xl p-3.5 sm:p-6 space-y-3 sm:space-y-4" style="background:#0f172a;border:1px solid #1e293b;">
        <div class="pb-2.5 sm:pb-3 border-b border-gray-800">
            <h3 class="text-xs sm:text-sm font-bold text-white flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                Status Biometrik Wajah
            </h3>
            <p class="text-[11px] sm:text-xs text-gray-400 mt-0.5">Sistem verifikasi presensi berbasis pengenalan wajah</p>
        </div>

        <div class="p-4 sm:p-4.5 rounded-2xl card-inner border border-gray-800 space-y-3" style="background-color:rgba(15,23,42,0.4);">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div id="profil-biometric-avatar-box" class="shrink-0">
                        <div class="w-10 h-10 rounded-xl overflow-hidden flex-shrink-0 ring-2 ring-emerald-500/40 shadow-sm relative">
                            <img id="profil-section3-avatar-img"
                                 src="{{ auth()->user()->face_photo_path ? asset('storage/' . auth()->user()->face_photo_path) . '?v=' . (auth()->user()->face_registered_at?->timestamp ?? time()) : '' }}"
                                 class="profil-face-avatar w-full h-full object-cover {{ auth()->user()->face_photo_path ? '' : 'hidden' }}"
                                 alt="Foto Wajah"
                                 onerror="this.classList.add('hidden'); document.getElementById('profil-section3-avatar-fallback').classList.remove('hidden');">
                            <div id="profil-section3-avatar-fallback" class="biometric-avatar-box w-10 h-10 rounded-xl flex items-center justify-center {{ auth()->user()->face_photo_path ? 'hidden' : '' }}">
                                <svg class="w-5 h-5 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 8V6a2 2 0 0 1 2-2h2"/><path d="M4 16v2a2 2 0 0 0 2 2h2"/><path d="M16 4h2a2 2 0 0 1 2 2v2"/><path d="M16 20h2a2 2 0 0 0 2-2v-2"/>
                                    <circle cx="12" cy="12" r="3.2"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-xs sm:text-sm font-bold text-white leading-tight">Verifikasi Wajah</h4>
                        <p id="profil-biometric-subtext" class="text-[11px] text-gray-400 font-medium mt-0.5 truncate">
                            {{ auth()->user()->hasFaceRegistered() ? 'Biometrik Terverifikasi' : 'Sistem Pengenalan Wajah' }}
                        </p>
                    </div>
                </div>

                <!-- Status Badge -->
                <div id="profil-biometric-pill-container" class="shrink-0">
                @if(!auth()->user()->hasFaceRegistered())
                    <span class="biometric-pill-inactive shrink-0 whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                        Belum Terdaftar
                    </span>
                @else
                    <span class="shrink-0 whitespace-nowrap inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        Aktif
                    </span>
                @endif
                </div>
            </div>

            <div id="profil-face-action-section" class="pt-2.5 border-t border-gray-800/80 text-xs text-gray-400 leading-relaxed">
                @if(auth()->user()->hasFaceRegistered())
                    <div class="flex items-center gap-1.5 text-emerald-400 font-medium">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span id="profil-face-status-text">Terdaftar: {{ auth()->user()->face_registered_at?->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span>
                    </div>
                    <button type="button"
                            @click="openFaceRegistrationModal()"
                            class="mt-3 w-full py-2.5 px-4 rounded-xl sm:rounded-2xl text-xs sm:text-sm font-semibold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-slate-900/80 border border-amber-200 dark:border-white/10 hover:bg-amber-100 dark:hover:bg-amber-400/10 active:scale-95 transition-all text-center flex items-center justify-center gap-2 cursor-pointer shadow-sm">
                        Perbarui Data Wajah
                    </button>
                @else
                    <div class="space-y-2.5">
                        <p class="text-[11px] sm:text-xs text-amber-300/90">
                            Wajah Anda belum direkam atau baru saja di-reset oleh Admin. Silakan daftarkan foto wajah biometrik sekarang.
                        </p>
                        <button type="button"
                                @click="openFaceRegistrationModal()"
                                class="w-full py-2.5 sm:py-3 px-4 rounded-xl sm:rounded-2xl text-xs sm:text-sm font-bold text-white shadow-lg shadow-cyan-500/25 active:scale-95 transition-all text-center flex items-center justify-center gap-2 cursor-pointer"
                                style="background: linear-gradient(135deg, #0284c7 0%, #06b6d4 100%);">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Daftarkan Wajah Biometrik Sekarang</span>
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Section 4: Logout Action -->
    <form method="POST" action="{{ route('logout') }}" data-turbo="false" data-siapel-confirm data-confirm-type="logout" data-confirm-title="Keluar dari SIAPEL" data-confirm-msg="Anda yakin ingin logout dari akun ini? Sesi aktif akan diakhiri." data-confirm-ok="Ya, Logout">
        @csrf
        <button
            type="submit"
            class="w-full py-3.5 rounded-2xl font-bold text-rose-400 text-xs sm:text-sm transition-all border border-rose-500/30 bg-rose-500/10 hover:bg-rose-500/20 active:scale-95"
        >
            Keluar dari Akun (Logout)
        </button>
    </form>

</div>

    <!-- ── Modal Registrasi Wajah Biometrik (Tanpa GPS) ── -->
    <div x-show="showFaceModal"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/85 backdrop-blur-md"
         style="touch-action:none;">
        
        <div class="relative w-full max-w-sm rounded-3xl p-4 sm:p-5 flex flex-col items-center border border-slate-200 dark:border-gray-700/80 shadow-2xl overflow-hidden bg-white dark:bg-slate-900"
             @click.away="!isSubmittingFace && closeFaceRegistrationModal()">
            
            <!-- Modal Header -->
            <div class="w-full flex items-center justify-between pb-3 border-b border-slate-200 dark:border-gray-800">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 animate-pulse"></span>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white tracking-wide">Perekaman Wajah Biometrik</h3>
                </div>
                <button type="button"
                        :disabled="isSubmittingFace"
                        @click="closeFaceRegistrationModal()"
                        class="w-7 h-7 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-slate-500 hover:text-slate-900 dark:text-gray-400 dark:hover:text-white border border-slate-200 dark:border-transparent flex items-center justify-center transition">
                    ✕
                </button>
            </div>

            <!-- VIEW 1: PREVIEW & KONFIRMASI -->
            <template x-if="previewPhoto">
                <div class="w-full flex flex-col items-center py-3 space-y-3.5">
                    <div class="relative w-44 h-56 rounded-3xl overflow-hidden border-2 border-emerald-500/50 shadow-lg shadow-emerald-500/10">
                        <img :src="previewPhoto" class="w-full h-full object-cover" alt="Pratinjau Foto Wajah">
                        <div class="absolute top-2 right-2 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/30 text-emerald-300 border border-emerald-500/40 backdrop-blur-sm">
                            ✓ Lolos Uji
                        </div>
                    </div>

                    <div class="text-center px-2">
                        <h4 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white">Konfirmasi Foto Wajah</h4>
                        <p class="text-[11px] text-slate-500 dark:text-gray-400 mt-1 leading-relaxed">
                            Pastikan foto wajah Anda terlihat jelas, tegak, dan tidak ada benda/tangan yang menutupi.
                        </p>
                    </div>

                    <div class="w-full grid grid-cols-2 gap-2 pt-1">
                        <button type="button"
                                :disabled="isSubmittingFace"
                                @click="retakeFacePhoto()"
                                class="btn-retake-photo w-full py-2.5 rounded-xl text-xs font-bold active:scale-95 transition">
                            Foto Ulang
                        </button>
                        <button type="button"
                                :disabled="isSubmittingFace"
                                @click="submitRegisteredFace()"
                                class="w-full py-2.5 rounded-xl text-xs font-bold text-white shadow-lg shadow-emerald-500/25 active:scale-95 transition flex items-center justify-center gap-1.5"
                                style="background:linear-gradient(135deg, #059669 0%, #10b981 100%);">
                            <span x-show="!isSubmittingFace">Simpan Wajah</span>
                            <span x-show="isSubmittingFace" class="flex items-center gap-1">
                                <svg class="animate-spin w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/></svg>
                                Menyimpan...
                            </span>
                        </button>
                    </div>
                </div>
            </template>

            <!-- VIEW 2: KAMERA SCANNER LIVE -->
            <template x-if="!previewPhoto">
                <div class="w-full flex flex-col items-center pt-3 pb-1">
                    <!-- Video Frame with Oval Overlay -->
                    <div class="relative w-full aspect-[3/4] max-h-[320px] rounded-2xl overflow-hidden bg-black flex items-center justify-center">
                        <video id="profil-face-video"
                               playsinline
                               autoplay
                               muted
                               class="w-full h-full object-cover"
                               style="transform: scaleX(-1);"></video>

                        <!-- Oval Guide Overlay -->
                        <div class="absolute inset-0 pointer-events-none flex items-center justify-center">
                            <div class="w-[66%] h-[78%] rounded-[50%/60%] border-2 transition-all duration-300"
                                 :class="faceOk ? 'border-emerald-400 shadow-[0_0_20px_rgba(52,211,153,0.5)]' : (faceOccluded ? 'border-rose-500 shadow-[0_0_20px_rgba(244,63,94,0.4)]' : 'border-cyan-400/80 animate-pulse')"></div>
                        </div>

                        <!-- Live Status Badge on Video -->
                        <div class="absolute top-2.5 inset-x-3 flex justify-center pointer-events-none">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold backdrop-blur-md shadow-md border transition-all"
                                  :class="faceOk ? 'bg-emerald-500/30 text-emerald-300 border-emerald-400/50' : (faceOccluded ? 'bg-rose-500/40 text-rose-200 border-rose-400/60' : 'bg-black/60 text-cyan-300 border-cyan-400/30')">
                                <span x-text="faceOk ? 'Wajah Terdeteksi — Tahan Posisi' : (faceOccluded ? 'Wajah Terhalang / Masker / Tangan' : 'Posisikan Wajah di Lingkaran')"></span>
                            </span>
                        </div>
                    </div>

                    <!-- Guidance & Progress Bar -->
                    <div class="w-full mt-3 space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-500 dark:text-gray-400 text-[11px]" x-text="faceSubGuidance"></span>
                            <span class="font-mono text-[10px] font-bold text-cyan-500 dark:text-cyan-400" x-text="holdProgress + '%'"></span>
                        </div>
                        <div class="w-full h-1.5 bg-slate-200 dark:bg-gray-800 rounded-full overflow-hidden">
                            <div class="h-full transition-all duration-150 rounded-full"
                                 :class="faceOk ? 'bg-emerald-400' : 'bg-cyan-400'"
                                 :style="'width:' + holdProgress + '%'"></div>
                        </div>
                    </div>

                    <p class="text-[10px] text-slate-500 dark:text-gray-400 mt-2.5 text-center">
                        Tanpa GPS · Pastikan wajah terlihat jelas tanpa masker, tangan, atau benda lain.
                    </p>
                </div>
            </template>

            <!-- Hidden Canvas for Pixel Analysis -->
            <canvas id="profil-face-canvas" class="hidden"></canvas>
        </div>
    </div>

    <!-- Bottom Navigation Bar -->
<nav class="bottom-nav fixed bottom-0 left-0 right-0 z-50 lg:hidden">
    <div class="max-w-md mx-auto flex items-center justify-around px-2 pt-2" style="padding-bottom:max(10px,env(safe-area-inset-bottom));">
        <!-- Beranda -->
        <a href="{{ route('user.dashboard') }}" class="nav-item text-gray-400 hover:text-gray-200">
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

        <!-- Profil / Pengaturan Active -->
        <a href="{{ route('user.profil') }}" class="nav-item active text-cyan-400">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Pengaturan</span>
        </a>
    </div>
</nav>

<script>
function userSettings() {
    return {
        theme: localStorage.getItem('siapel_theme') || '{{ \App\Models\AppSetting::get('tema_sistem', 'dark') }}',
        showFaceModal: false,
        faceStream: null,
        faceLoopId: null,
        previewPhoto: null,
        isSubmittingFace: false,
        faceDetected: false,
        faceOccluded: false,
        eyesOpen: false,
        faceOk: false,
        holdFrames: 0,
        holdProgress: 0,
        faceGuidance: 'Posisikan wajah di dalam lingkaran oval',
        faceSubGuidance: 'Buka kedua mata dan jangan tutupi wajah',
        _sampleCanvas: null,
        _sampleCtx: null,

        init() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('register_face') === '1' || window.location.hash === '#biometrik-modal') {
                setTimeout(() => {
                    this.openFaceRegistrationModal();
                }, 400);
            }
        },

        setTheme(mode) {
            this.theme = mode;
            if (mode === 'light') {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
            } else {
                document.documentElement.classList.remove('light');
                document.documentElement.classList.add('dark');
            }
            localStorage.setItem('siapel_theme', mode);
        },

        async openFaceRegistrationModal() {
            this.previewPhoto = null;
            this.isSubmittingFace = false;
            this.holdFrames = 0;
            this.holdProgress = 0;
            this.faceDetected = false;
            this.faceOccluded = false;
            this.eyesOpen = false;
            this.faceOk = false;
            this.faceGuidance = 'Posisikan wajah di dalam lingkaran oval';
            this.faceSubGuidance = 'Buka kedua mata dan jangan tutupi wajah';
            this.showFaceModal = true;

            if ('FaceDetector' in window && !this.faceDetectorObj) {
                try {
                    this.faceDetectorObj = new window.FaceDetector({ fastMode: true, maxDetectedFaces: 2 });
                } catch(e) {
                    this.faceDetectorObj = null;
                }
            }

            await this.$nextTick();
            try {
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: 'user', width: { ideal: 720 }, height: { ideal: 960 } },
                    audio: false
                });
                this.faceStream = stream;
                const v = document.getElementById('profil-face-video');
                if (v) {
                    v.srcObject = stream;
                    await v.play();
                    this.startFaceScanner();
                }
            } catch (err) {
                this.closeFaceRegistrationModal();
                if (window.siapelToast) {
                    window.siapelToast('Gagal mengakses kamera. Izinkan akses kamera pada browser Anda.', 'error');
                } else {
                    alert('Gagal mengakses kamera. Izinkan akses kamera pada browser Anda.');
                }
            }
        },

        closeFaceRegistrationModal() {
            this.stopFaceScanner();
            if (this.faceStream) {
                this.faceStream.getTracks().forEach(t => t.stop());
                this.faceStream = null;
            }
            this.showFaceModal = false;
            this.previewPhoto = null;
        },

        retakeFacePhoto() {
            this.previewPhoto = null;
            this.holdFrames = 0;
            this.holdProgress = 0;
            this.faceOk = false;
            this.$nextTick(async () => {
                const v = document.getElementById('profil-face-video');
                if (v && this.faceStream) {
                    v.srcObject = this.faceStream;
                    await v.play();
                    this.startFaceScanner();
                } else {
                    this.openFaceRegistrationModal();
                }
            });
        },

        startFaceScanner() {
            this.stopFaceScanner();
            this.faceLoopId = setInterval(() => {
                this.analyzeFaceFrame();
            }, 90);
        },

        stopFaceScanner() {
            if (this.faceLoopId) {
                clearInterval(this.faceLoopId);
                this.faceLoopId = null;
            }
        },

        analyzeFaceFrame() {
            const video = document.getElementById('profil-face-video');
            if (!video || video.readyState < 2) return;

            if (!this._sampleCanvas) {
                this._sampleCanvas = document.createElement('canvas');
                this._sampleCanvas.width = 120;
                this._sampleCanvas.height = 160;
                this._sampleCtx = this._sampleCanvas.getContext('2d', { willReadFrequently: true });
            }

            const vW = video.videoWidth || 640;
            const vH = video.videoHeight || 480;
            const cropX = vW * 0.22;
            const cropY = vH * 0.16;
            const cropW = vW * 0.56;
            const cropH = vH * 0.68;

            this._sampleCtx.drawImage(video, cropX, cropY, cropW, cropH, 0, 0, 120, 160);
            const data = this._sampleCtx.getImageData(0, 0, 120, 160).data;
            const pixelCount = 120 * 160;

            let totalSkin = 0;
            let totalLuma = 0;
            let upperSkin = 0;
            let upperTotal = 0;
            let lowerSkin = 0;
            let lowerTotal = 0;
            let maskColorPixels = 0;
            let leftEyeMin = 255, leftEyeMax = 0, leftEyeSum = 0, leftEyeCount = 0;
            let rightEyeMin = 255, rightEyeMax = 0, rightEyeSum = 0, rightEyeCount = 0;

            for (let y = 0; y < 160; y++) {
                for (let x = 0; x < 120; x++) {
                    const idx = (y * 120 + x) * 4;
                    const r = data[idx], g = data[idx+1], b = data[idx+2];
                    const luma = 0.299 * r + 0.587 * g + 0.114 * b;
                    const cb = 128 - 0.168736 * r - 0.331264 * g + 0.5 * b;
                    const cr = 128 + 0.5 * r - 0.418688 * g - 0.081312 * b;

                    totalLuma += luma;
                    const isSkin = (cb >= 77 && cb <= 127 && cr >= 133 && cr <= 173 && luma > 30 && luma < 240);
                    if (isSkin) totalSkin++;

                    if (y >= 20 && y <= 65 && x >= 20 && x <= 100) {
                        upperTotal++;
                        if (isSkin) upperSkin++;
                    }

                    if (y >= 92 && y <= 148 && x >= 24 && x <= 96) {
                        lowerTotal++;
                        if (isSkin) {
                            lowerSkin++;
                        } else {
                            const isBlueMask = (b > r + 18 && b > g - 10);
                            const isGreenMask = (g > r + 22 && g > b - 10);
                            const isWhiteMask = (r > 195 && g > 195 && b > 195);
                            const isDarkMask = (luma < 40);
                            if (isBlueMask || isGreenMask || isWhiteMask || isDarkMask) maskColorPixels++;
                        }
                    }

                    if (y >= 48 && y <= 74 && x >= 24 && x <= 52) {
                        leftEyeCount++;
                        leftEyeSum += luma;
                        if (luma < leftEyeMin) leftEyeMin = luma;
                        if (luma > leftEyeMax) leftEyeMax = luma;
                    }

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

            const leftAvg = leftEyeCount > 0 ? (leftEyeSum / leftEyeCount) : 128;
            const rightAvg = rightEyeCount > 0 ? (rightEyeSum / rightEyeCount) : 128;

            let leftDark = 0, rightDark = 0;
            for (let y = 48; y <= 74; y++) {
                for (let x = 24; x <= 52; x++) {
                    const idx = (y * 120 + x) * 4;
                    const luma = 0.299 * data[idx] + 0.587 * data[idx+1] + 0.114 * data[idx+2];
                    if (luma < leftAvg * 0.78) leftDark++;
                }
                for (let x = 68; x <= 96; x++) {
                    const idx = (y * 120 + x) * 4;
                    const luma = 0.299 * data[idx] + 0.587 * data[idx+1] + 0.114 * data[idx+2];
                    if (luma < rightAvg * 0.78) rightDark++;
                }
            }

            const leftContrast = leftEyeMax - leftEyeMin;
            const rightContrast = rightEyeMax - rightEyeMin;
            // Validasi KEDUA MATA secara terpisah (anti-jari/tangan yang menutupi salah satu mata)
            const leftEyeOk  = (leftDark >= 2 && leftContrast >= 16);
            const rightEyeOk = (rightDark >= 2 && rightContrast >= 16);
            const bothEyesOpen = (leftEyeOk && rightEyeOk);

            // ── Analisis Mulut / Bagian Bawah Wajah (Anti-Tangan & Anti-Masker) ──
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

            // Deteksi Masker / Tangan / Objek Ketat
            const lowSkinDeficit = (upperSkinRatio > 0.28 && lowerSkinRatio < 0.22);
            const veryLowSkin = (lowerSkinRatio < 0.14 && upperSkinRatio > 0.18);
            const highMaskColor = (maskRatio >= 0.18);
            const lowerNonSkinRatio = lowerTotal > 0 ? (1 - lowerSkin/lowerTotal) : 0;
            const objectCovering = (lowerNonSkinRatio > 0.65 && upperSkinRatio > 0.20);

            // Cek Asimetri Pipi (jika ditutup tangan / benda)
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

            const isOccluded = highMaskColor || lowSkinDeficit || veryLowSkin || objectCovering || cheekAsymmetry || handFingersOnFace || mouthCovered;
            const faceDetected = (totalSkinRatio >= 0.14 && totalSkinRatio <= 0.88 && upperSkinRatio >= 0.18 && avgLuma >= 25 && avgLuma <= 245);

            this.faceDetected = faceDetected;
            this.faceOccluded = isOccluded || !bothEyesOpen;
            this.eyesOpen     = bothEyesOpen;
            this.faceOk       = (faceDetected && !isOccluded && bothEyesOpen);

            // Sesi Perekaman Wajah: tenang & terukur (~1.5 detik)
            const REQUIRED_REGISTRATION_FRAMES = 18;

            if (!faceDetected) {
                this.faceSubGuidance = 'Posisikan wajah di tengah lingkaran oval';
                this.holdFrames = Math.max(0, this.holdFrames - 2);
            } else if (handFingersOnFace || mouthCovered) {
                this.faceSubGuidance = 'Wajah terhalang tangan! Jauhkan tangan dari wajah';
                this.holdFrames = 0; // Reset langsung jika ada tangan di wajah
            } else if (isOccluded) {
                this.faceSubGuidance = 'Wajah terhalang masker atau benda penutup';
                this.holdFrames = 0; // Reset langsung jika ada penutup
            } else if (!bothEyesOpen) {
                this.faceSubGuidance = 'Kedua mata wajib terbuka jelas (tidak terpejam / terhalang)';
                this.holdFrames = Math.max(0, this.holdFrames - 2);
            } else {
                this.holdFrames++;
                const persen = Math.min(100, Math.round((this.holdFrames / REQUIRED_REGISTRATION_FRAMES) * 100));
                this.faceSubGuidance = 'Wajah bersih & terdeteksi — tahan posisi (' + persen + '%)...';
            }

            this.holdProgress = Math.min(100, Math.round((this.holdFrames / REQUIRED_REGISTRATION_FRAMES) * 100));

            // Ketika sudah stabil 26 frame (~2.5 detik) dengan wajah bersih:
            if (this.holdFrames >= REQUIRED_REGISTRATION_FRAMES) {
                this.stopFaceScanner();
                this.takeSnapshot();
            }
        },

        takeSnapshot() {
            const video = document.getElementById('profil-face-video');
            const canvas = document.getElementById('profil-face-canvas');
            if (!video || !canvas) return;

            canvas.width = video.videoWidth || 640;
            canvas.height = video.videoHeight || 480;
            const ctx = canvas.getContext('2d');
            ctx.save();
            ctx.translate(canvas.width, 0);
            ctx.scale(-1, 1);
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            ctx.restore();

            this.previewPhoto = canvas.toDataURL('image/webp', 0.90);
            if (navigator.vibrate) navigator.vibrate([40, 60, 40]);
        },

        async submitRegisteredFace() {
            if (!this.previewPhoto || this.isSubmittingFace) return;
            this.isSubmittingFace = true;

            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.content;
                const resp = await fetch('{{ route('user.face.register') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        photo: this.previewPhoto,
                        eyes_open: true,
                        face_not_occluded: true
                    })
                });

                const data = await resp.json();
                if (data.success) {
                    const immediateSrc = this.previewPhoto || ((data.face_url || '') + (data.face_url ? ('?t=' + Date.now()) : ''));
                    const fallbackSrc = (data.face_url || '') + (data.face_url ? ('?t=' + Date.now()) : '');

                    // 1. Update Top Identity Card Avatar
                    const topAvatarContainer = document.getElementById('profil-avatar-top-container');
                    if (topAvatarContainer) {
                        topAvatarContainer.innerHTML = `
                            <img src="${immediateSrc}" class="profil-face-avatar w-16 h-16 sm:w-20 sm:h-20 rounded-full object-cover ring-4 ring-cyan-500/40 mx-auto" alt="Foto Wajah" onerror="if(this.src!=='${fallbackSrc}'){this.src='${fallbackSrc}';}else{this.style.display='none';}">
                            <div class="absolute bottom-0 right-0 w-4 h-4 sm:w-5 sm:h-5 rounded-full border-2 border-white dark:border-slate-900 bg-emerald-400 shadow-sm" title="Akun Aktif"></div>
                        `;
                    }

                    // 2. Update Section 3 Biometric Box Avatar
                    const bioAvatarBox = document.getElementById('profil-biometric-avatar-box');
                    if (bioAvatarBox) {
                        bioAvatarBox.innerHTML = `
                            <div class="w-10 h-10 rounded-xl overflow-hidden flex-shrink-0 ring-2 ring-emerald-500/40 shadow-sm">
                                <img src="${immediateSrc}" class="profil-face-avatar w-full h-full object-cover" alt="Foto Wajah" onerror="if(this.src!=='${fallbackSrc}'){this.src='${fallbackSrc}';}else{this.style.display='none';}">
                            </div>
                        `;
                    }

                    // 3. Update Top Card Biometric Badge
                    const faceBadgeWrapper = document.getElementById('profil-top-face-badge-wrapper');
                    if (faceBadgeWrapper) {
                        faceBadgeWrapper.innerHTML = `
                            <span class="user-face-badge text-[10px] sm:text-xs px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full font-semibold border inline-flex items-center gap-1 sm:gap-1.5">
                                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Biometrik Aktif</span>
                            </span>
                        `;
                    }

                    // 4. Update Section 3 Subtext
                    const bioSubtext = document.getElementById('profil-biometric-subtext');
                    if (bioSubtext) {
                        bioSubtext.textContent = 'Biometrik Terverifikasi';
                    }

                    // 5. Update Section 3 Pill Container
                    const pillContainer = document.getElementById('profil-biometric-pill-container');
                    if (pillContainer) {
                        pillContainer.innerHTML = `
                            <span class="shrink-0 whitespace-nowrap inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                Aktif
                            </span>
                        `;
                    }

                    // 6. Update Section 3 Action Section
                    const actionSection = document.getElementById('profil-face-action-section');
                    if (actionSection) {
                        actionSection.innerHTML = `
                            <div class="flex items-center gap-1.5 text-emerald-400 font-medium">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span id="profil-face-status-text">Terdaftar: Baru saja</span>
                            </div>
                            <button type="button"
                                    @click="openFaceRegistrationModal()"
                                    class="mt-3 w-full py-2.5 px-4 rounded-xl sm:rounded-2xl text-xs sm:text-sm font-semibold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-slate-900/80 border border-amber-200 dark:border-white/10 hover:bg-amber-100 dark:hover:bg-amber-400/10 active:scale-95 transition-all text-center flex items-center justify-center gap-2 cursor-pointer shadow-sm">
                                Perbarui Data Wajah
                            </button>
                        `;
                    }

                    // 7. Update all .profil-face-avatar elements
                    document.querySelectorAll('.profil-face-avatar').forEach(img => {
                        img.src = immediateSrc;
                        img.style.display = 'block';
                    });

                    this.closeFaceRegistrationModal();
                    if (window.siapelToast) {
                        window.siapelToast(data.message || 'Data biometrik wajah berhasil diperbarui!', 'success', 1000);
                    }
                } else {
                    if (window.siapelToast) {
                        window.siapelToast(data.message || 'Registrasi wajah gagal.', 'error', 1000);
                    } else {
                        alert(data.message || 'Registrasi wajah gagal.');
                    }
                    this.isSubmittingFace = false;
                }
            } catch (err) {
                this.isSubmittingFace = false;
                if (window.siapelToast) {
                    window.siapelToast('Terjadi kesalahan jaringan saat menyimpan wajah.', 'error', 1000);
                }
            }
        }
    };
}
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

<!-- ═══ SIAPEL CONFIRM + HIGH-CONTRAST TOAST JS ═══ -->
<script>
(function() {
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
        var icons={danger:'🗑️',warning:'⚠️',reset:'🔄',logout:'🚪',info:'ℹ️'};
        var iconBg={danger:'rgba(239,68,68,.15)',warning:'rgba(245,158,11,.15)',reset:'rgba(245,158,11,.15)',logout:'rgba(239,68,68,.15)',info:'rgba(99,102,241,.15)'};
        var okBg={danger:'#dc2626',warning:'#d97706',reset:'#d97706',logout:'#dc2626',info:'#4f46e5'};
        var okHover={danger:'#b91c1c',warning:'#b45309',reset:'#b45309',logout:'#b91c1c',info:'#4338ca'};
        var t=opts.type||'danger';
        ico.textContent=icons[t]||'⚠️';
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

    // ── High-Contrast Dynamic Toast System ──────────────────────────
    var tw = document.createElement('div');
    tw.setAttribute('style', 'position:fixed;top:1rem;right:1rem;z-index:99999;display:flex;flex-direction:column;gap:0.5rem;pointer-events:none;max-width:320px;width:calc(100vw - 2rem)');
    document.body.appendChild(tw);

    window.siapelToast = function(message, type, duration) {
        type = type || 'success'; duration = duration || 1000;
        var isLight = document.documentElement.classList.contains('light');
        var s = {
            success: isLight 
                ? { b: '#059669', bg: '#ecfdf5', i: '✓', c: '#065f46', icBg: '#d1fae5', shadow: '0 8px 24px rgba(5,150,105,.2)' }
                : { b: 'rgba(52,211,153,.4)', bg: 'rgba(6,78,59,.92)', i: '✓', c: '#34d399', icBg: 'rgba(52,211,153,.2)', shadow: '0 8px 24px rgba(0,0,0,.5)' },
            error: isLight
                ? { b: '#e11d48', bg: '#fff1f2', i: '✕', c: '#9f1239', icBg: '#ffe4e6', shadow: '0 8px 24px rgba(225,29,72,.2)' }
                : { b: 'rgba(248,113,113,.4)', bg: 'rgba(136,19,55,.92)', i: '✕', c: '#f87171', icBg: 'rgba(248,113,113,.2)', shadow: '0 8px 24px rgba(0,0,0,.5)' },
            warning: isLight
                ? { b: '#d97706', bg: '#fffbeb', i: '!', c: '#78350f', icBg: '#fef3c7', shadow: '0 8px 24px rgba(217,119,6,.2)' }
                : { b: 'rgba(251,191,36,.4)', bg: 'rgba(120,53,15,.92)', i: '!', c: '#fbbf24', icBg: 'rgba(251,191,36,.2)', shadow: '0 8px 24px rgba(0,0,0,.5)' },
            info: isLight
                ? { b: '#0284c7', bg: '#f0f9ff', i: 'ℹ', c: '#0c4a6e', icBg: '#e0f2fe', shadow: '0 8px 24px rgba(2,132,199,.2)' }
                : { b: 'rgba(56,189,248,.4)', bg: 'rgba(12,74,110,.92)', i: 'ℹ', c: '#38bdf8', icBg: 'rgba(56,189,248,.2)', shadow: '0 8px 24px rgba(0,0,0,.5)' }
        }[type] || { b: '#0284c7', bg: '#f0f9ff', i: 'ℹ', c: '#0c4a6e', icBg: '#e0f2fe', shadow: '0 8px 24px rgba(2,132,199,.2)' };

        var el = document.createElement('div');
        el.setAttribute('style', 'pointer-events:auto;display:flex;align-items:center;gap:0.625rem;padding:0.75rem 1rem;border-radius:0.875rem;border:1.5px solid ' + s.b + ';background:' + s.bg + ';backdrop-filter:blur(16px);box-shadow:' + s.shadow + ';opacity:0;transform:translateX(110%);transition:opacity 0.22s,transform 0.22s cubic-bezier(.34,1.56,.64,1)');
        var txtColor = isLight ? s.c : '#f8fafc';
        el.innerHTML = '<span style="width:1.35rem;height:1.35rem;border-radius:50%;background:' + s.icBg + ';display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:900;color:' + s.c + ';flex-shrink:0">' + s.i + '</span><span style="font-size:0.75rem;font-weight:700;color:' + txtColor + ';flex:1;line-height:1.4">' + message + '</span>';
        tw.appendChild(el);
        requestAnimationFrame(function() { requestAnimationFrame(function() { el.style.opacity = '1'; el.style.transform = 'translateX(0)'; }); });
        setTimeout(function() {
            el.style.opacity = '0'; el.style.transform = 'translateX(110%)';
            setTimeout(function() { el.parentNode && el.parentNode.removeChild(el); }, 280);
        }, duration);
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
})();
</script>
</body>
</html>