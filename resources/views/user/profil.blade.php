<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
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
        html.light .border-gray-800 {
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
<body class="text-white min-h-screen pb-24 sm:pb-32" x-data="userSettings()">

<div class="max-w-2xl mx-auto px-3.5 sm:px-6 pt-3.5 sm:pt-5 space-y-3.5 sm:space-y-6">

    <!-- Header Navigation -->
    <div class="flex items-center gap-2.5 sm:gap-3 pb-3 sm:pb-4 border-b border-gray-800">
        <a href="{{ route('user.dashboard') }}" class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-white/10 flex items-center justify-center hover:bg-white/20 transition flex-shrink-0" title="Kembali ke Beranda">
            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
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
        <div class="relative w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-2.5 sm:mb-3">
            @if(auth()->user()->face_photo_path)
                <img src="{{ asset('storage/' . auth()->user()->face_photo_path) }}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-full object-cover ring-4 ring-cyan-500/40 mx-auto" alt="Foto Wajah" onerror="this.style.display='none'">
            @else
                <div class="user-profile-avatar w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-gradient-to-br from-cyan-500 to-teal-600 flex items-center justify-center text-xl sm:text-2xl font-bold mx-auto shadow-lg text-white">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
            @endif
            <div class="absolute bottom-0 right-0 w-4 h-4 sm:w-5 sm:h-5 rounded-full border-2 border-white dark:border-slate-900 bg-emerald-400 shadow-sm" title="Akun Aktif"></div>
        </div>

        <h2 class="text-base sm:text-lg font-bold text-white">{{ auth()->user()->name }}</h2>
        <p class="text-[11px] sm:text-xs text-gray-400 mt-0.5">
            {{ auth()->user()->isPegawai() ? 'NIP: ' . auth()->user()->nip : 'NIM: ' . auth()->user()->nim_nisn }}
        </p>
        <div class="mt-2.5 sm:mt-3 flex items-center justify-center gap-1.5 sm:gap-2 flex-wrap">
            <span class="user-role-badge text-[10px] sm:text-xs px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full font-semibold border"
                  style="background:#0c1f33;color:#38bdf8;border-color:#0ea5e940;">
                {{ auth()->user()->isPegawai() ? 'Pegawai ASN' : 'Pemagang' }}
            </span>
            @if(auth()->user()->hasFaceRegistered())
                <span class="user-face-badge text-[10px] sm:text-xs px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full font-semibold border inline-flex items-center gap-1 sm:gap-1.5">
                    <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span>Biometrik Aktif</span>
                </span>
            @endif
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
                    @if(auth()->user()->face_photo_path)
                        <div class="w-10 h-10 rounded-xl overflow-hidden flex-shrink-0 ring-2 ring-emerald-500/40 shadow-sm">
                            <img src="{{ asset('storage/' . auth()->user()->face_photo_path) }}" class="w-full h-full object-cover" alt="Foto Wajah" onerror="this.style.display='none'">
                        </div>
                    @else
                        <div class="biometric-avatar-box w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 8V6a2 2 0 0 1 2-2h2"/><path d="M4 16v2a2 2 0 0 0 2 2h2"/><path d="M16 4h2a2 2 0 0 1 2 2v2"/><path d="M16 20h2a2 2 0 0 0 2-2v-2"/>
                                <circle cx="12" cy="12" r="3.2"/>
                            </svg>
                        </div>
                    @endif
                    <div class="min-w-0">
                        <h4 class="text-xs sm:text-sm font-bold text-white leading-tight">Verifikasi Wajah</h4>
                        <p class="text-[11px] text-gray-400 font-medium mt-0.5 truncate">
                            {{ auth()->user()->hasFaceRegistered() ? 'Biometrik Terverifikasi' : 'Sistem Pengenalan Wajah' }}
                        </p>
                    </div>
                </div>

                <!-- Status Badge (Single line, Never squashed or wrapped) -->
                @if(auth()->user()->hasFaceRegistered())
                    <span class="biometric-pill-active shrink-0 whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Aktif
                    </span>
                @else
                    <span class="biometric-pill-inactive shrink-0 whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                        Belum Terdaftar
                    </span>
                @endif
            </div>

            <div class="pt-2.5 border-t border-gray-800/80 text-xs text-gray-400 leading-relaxed">
                @if(auth()->user()->hasFaceRegistered())
                    <div class="flex items-center justify-between gap-2 flex-wrap">
                        <div class="flex items-center gap-1.5 text-emerald-400 font-medium">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Terdaftar pada {{ auth()->user()->face_registered_at?->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span>
                        </div>
                        <a href="{{ route('user.presensi', ['register_face' => 1]) }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-cyan-300 border border-cyan-400/30 bg-cyan-500/10 hover:bg-cyan-500/20 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>Perbarui Wajah</span>
                        </a>
                    </div>
                @else
                    <div class="space-y-2.5">
                        <p class="text-[11px] sm:text-xs text-amber-300/90">
                            Wajah Anda belum direkam atau baru saja di-reset oleh Admin. Silakan daftarkan foto wajah biometrik sekarang.
                        </p>
                        <a href="{{ route('user.presensi', ['register_face' => 1]) }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-white shadow-lg shadow-cyan-500/25 transition active:scale-95"
                           style="background: linear-gradient(135deg, #0284c7 0%, #06b6d4 100%);">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Daftarkan Wajah Biometrik Sekarang</span>
                        </a>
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

<!-- Bottom Navigation Bar -->
<nav class="bottom-nav fixed bottom-0 left-0 right-0 z-50">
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
        }
    }
}
</script>
</body>
</html>