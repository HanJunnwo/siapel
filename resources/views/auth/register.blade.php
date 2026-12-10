@extends('layouts.app')

@section('title', 'Daftar Akun - Siapel Kominfo Sumut')

@push('styles')
<style>
    .auth-date-input {
        min-height: 20px;
    }
    .auth-date-input.date-is-empty::-webkit-datetime-edit,
    html.light .auth-date-input.date-is-empty::-webkit-datetime-edit,
    html.dark .auth-date-input.date-is-empty::-webkit-datetime-edit,
    html.light .auth-date-input.date-is-empty::-webkit-datetime-edit-fields-wrapper,
    html.light .auth-date-input.date-is-empty::-webkit-datetime-edit-text,
    html.light .auth-date-input.date-is-empty::-webkit-datetime-edit-month-field,
    html.light .auth-date-input.date-is-empty::-webkit-datetime-edit-day-field,
    html.light .auth-date-input.date-is-empty::-webkit-datetime-edit-year-field,
    html.dark .auth-date-input.date-is-empty::-webkit-datetime-edit-fields-wrapper,
    html.dark .auth-date-input.date-is-empty::-webkit-datetime-edit-text,
    html.dark .auth-date-input.date-is-empty::-webkit-datetime-edit-month-field,
    html.dark .auth-date-input.date-is-empty::-webkit-datetime-edit-day-field,
    html.dark .auth-date-input.date-is-empty::-webkit-datetime-edit-year-field {
        color: transparent !important;
    }
    .auth-date-placeholder {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
        color: #94a3b8;
        font-size: 0.75rem;
        line-height: 1rem;
        z-index: 1;
    }
    @media (min-width: 640px) {
        .auth-date-placeholder {
            font-size: 0.875rem;
            line-height: 1.25rem;
        }
    }
</style>
@endpush

@section('content')
<div class="min-h-screen flex items-center justify-center p-4 py-8 relative overflow-hidden" x-data="{
    theme: localStorage.getItem('siapel_theme') || '{{ \App\Models\AppSetting::get('tema_sistem', 'dark') }}',
    type: '{{ old('tipe_user', 'pegawai') }}',
    setType(t) { this.type = t; },
    toggleTheme() {
        this.theme = this.theme === 'light' ? 'dark' : 'light';
        if (this.theme === 'light') {
            document.documentElement.classList.remove('dark');
            document.documentElement.classList.add('light');
        } else {
            document.documentElement.classList.remove('light');
            document.documentElement.classList.add('dark');
        }
        localStorage.setItem('siapel_theme', this.theme);
    }
}">

    <!-- Floating Background Ambient Light Orbs -->
    <div class="auth-ambient-orb-1"></div>
    <div class="auth-ambient-orb-2"></div>

    <!-- Floating Theme Switcher Button -->
    <div class="absolute top-4 right-4 sm:top-6 sm:right-6 z-30">
        <button
            type="button"
            @click="toggleTheme()"
            class="auth-theme-toggle p-2.5 rounded-2xl flex items-center justify-center transition-all active:scale-95 shadow-md"
            title="Ganti Tema Tampilan (Light / Dark Mode)"
        >
            <!-- Sun icon (shown in dark mode) -->
            <svg x-show="theme === 'dark'" class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="5" stroke-width="2"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
            </svg>
            <!-- Moon icon (shown in light mode) -->
            <svg x-show="theme === 'light'" class="w-5 h-5 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
            </svg>
        </button>
    </div>

    <div class="w-full relative z-10 auth-card-animate" style="max-width: 520px;">

        <!-- Brand Header (Clean, Premium & Modern Typography) -->
        <div class="text-center mb-6 sm:mb-8">
            <h1 class="auth-gradient-text text-4xl sm:text-5xl font-black tracking-widest uppercase">
                SIAPEL
            </h1>
            <p class="text-xs sm:text-sm font-semibold text-cyan-600 dark:text-cyan-400 tracking-wide mt-1.5">
                Pendaftaran Akun Presensi Baru
            </p>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                Dinas Komunikasi dan Informatika
            </p>
        </div>

        <div class="space-y-4">
            <!-- Modern Category Selector (3 Pilihan: ASN, Pemagang, Ahli Bidang) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-2 text-center">Pilih Kategori SDM</label>
                <div class="grid grid-cols-3 gap-2 sm:gap-2.5">
                    <!-- ASN Option -->
                    <button
                        type="button"
                        @click="setType('pegawai')"
                        :class="type === 'pegawai' ? 'is-active ring-2 ring-sky-500 dark:ring-cyan-400' : ''"
                        class="auth-type-btn p-2.5 sm:p-3 rounded-2xl border transition-all text-left flex items-start justify-between gap-1.5"
                    >
                        <div class="min-w-0">
                            <span class="block text-xs sm:text-sm font-bold text-slate-900 dark:text-white leading-tight">ASN</span>
                            <span class="block text-[10px] text-slate-500 dark:text-slate-400 mt-0.5 truncate">PNS / PPPK</span>
                        </div>
                        <div class="w-3.5 h-3.5 sm:w-4 sm:h-4 rounded-full border border-slate-300 dark:border-slate-600 flex items-center justify-center flex-shrink-0 mt-0.5" :class="type === 'pegawai' ? 'border-sky-500 bg-sky-500 dark:border-cyan-400 dark:bg-cyan-400' : ''">
                            <div x-show="type === 'pegawai'" class="w-1.5 h-1.5 rounded-full bg-white"></div>
                        </div>
                    </button>

                    <!-- Pemagang Option -->
                    <button
                        type="button"
                        @click="setType('pemagang')"
                        :class="type === 'pemagang' ? 'is-active ring-2 ring-sky-500 dark:ring-cyan-400' : ''"
                        class="auth-type-btn p-2.5 sm:p-3 rounded-2xl border transition-all text-left flex items-start justify-between gap-1.5"
                    >
                        <div class="min-w-0">
                            <span class="block text-xs sm:text-sm font-bold text-slate-900 dark:text-white leading-tight">Pemagang</span>
                            <span class="block text-[10px] text-slate-500 dark:text-slate-400 mt-0.5 truncate">Siswa / PKL</span>
                        </div>
                        <div class="w-3.5 h-3.5 sm:w-4 sm:h-4 rounded-full border border-slate-300 dark:border-slate-600 flex items-center justify-center flex-shrink-0 mt-0.5" :class="type === 'pemagang' ? 'border-sky-500 bg-sky-500 dark:border-cyan-400 dark:bg-cyan-400' : ''">
                            <div x-show="type === 'pemagang'" class="w-1.5 h-1.5 rounded-full bg-white"></div>
                        </div>
                    </button>

                    <!-- Ahli Bidang Option -->
                    <button
                        type="button"
                        @click="setType('ahli_bidang')"
                        :class="type === 'ahli_bidang' ? 'is-active ring-2 ring-indigo-500 dark:ring-indigo-400' : ''"
                        class="auth-type-btn p-2.5 sm:p-3 rounded-2xl border transition-all text-left flex items-start justify-between gap-1.5"
                    >
                        <div class="min-w-0">
                            <span class="block text-xs sm:text-sm font-bold text-slate-900 dark:text-white leading-tight">Ahli Bidang</span>
                            <span class="block text-[10px] text-slate-500 dark:text-slate-400 mt-0.5 truncate">Tenaga Ahli</span>
                        </div>
                        <div class="w-3.5 h-3.5 sm:w-4 sm:h-4 rounded-full border border-slate-300 dark:border-slate-600 flex items-center justify-center flex-shrink-0 mt-0.5" :class="type === 'ahli_bidang' ? 'border-indigo-500 bg-indigo-500 dark:border-indigo-400 dark:bg-indigo-400' : ''">
                            <div x-show="type === 'ahli_bidang'" class="w-1.5 h-1.5 rounded-full bg-white"></div>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Error Notification -->
            @if($errors->any())
                <div class="px-4 py-3 rounded-xl border border-rose-400/40 bg-rose-400/10 dark:bg-rose-950/40">
                    <ul class="space-y-1">
                        @foreach($errors->all() as $error)
                            <li class="text-xs text-rose-600 dark:text-rose-300 flex items-start gap-2">
                                <span class="text-rose-500 mt-0.5 font-bold">•</span>
                                <span>{{ $error }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form ASN -->
            <div x-show="type === 'pegawai'" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="auth-card p-5 sm:p-6 space-y-4">
                    <div class="pb-3 border-b border-slate-200 dark:border-white/10">
                        <h3 class="font-bold text-slate-900 dark:text-white text-sm">Formulir Registrasi ASN</h3>
                    </div>

                    <form method="POST" action="{{ route('register.pegawai') }}" class="space-y-3.5">
                        @csrf
                        <input type="hidden" name="tipe_user" value="pegawai">

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nama Lengkap</label>
                            <div class="auth-input-group rounded-xl px-3.5 py-2.5">
                                <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nomor Induk Pegawai (NIP)</label>
                            <div class="auth-input-group rounded-xl px-3.5 py-2.5">
                                <input type="text" name="nip" value="{{ old('nip') }}" placeholder="Masukkan NIP" required class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 font-mono">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Email (opsional)</label>
                            <div class="auth-input-group rounded-xl px-3.5 py-2.5">
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0">
                            </div>
                        </div>

                        <div x-data="otpBox('{{ old('no_hp') }}')" class="space-y-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nomor HP (WhatsApp / SMS)</label>
                                <div class="flex gap-2">
                                    <div class="auth-input-group rounded-xl px-3.5 py-2.5 flex-1">
                                        <input type="tel" name="no_hp" x-model="phone" placeholder="08xxxxxxxxxx" required class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 font-mono">
                                    </div>
                                    <button type="button" @click="sendOtp()" :disabled="loading || countdown > 0" class="px-3.5 py-2.5 rounded-xl text-xs font-bold text-white bg-sky-600 hover:bg-sky-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors whitespace-nowrap cursor-pointer">
                                        <span x-show="!loading && countdown === 0">Kirim OTP</span>
                                        <span x-show="loading" x-cloak>Mengirim...</span>
                                        <span x-show="!loading && countdown > 0" x-cloak x-text="countdown + 'd'"></span>
                                    </button>
                                </div>
                                <p x-show="statusMsg" x-cloak x-text="statusMsg" :class="isError ? 'text-rose-500' : 'text-emerald-600 dark:text-emerald-400'" class="text-[11px] mt-1 font-medium"></p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Kode OTP</label>
                                <div class="auth-input-group rounded-xl px-3.5 py-2.5">
                                    <input type="text" name="otp" value="{{ old('otp') }}" maxlength="6" inputmode="numeric" placeholder="Masukkan 6 digit kode OTP" required class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 font-mono tracking-widest">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Bidang / UPT Penempatan</label>
                            <div class="auth-input-group rounded-xl px-3.5 py-2.5">
                                <select name="bidang" required class="w-full bg-transparent text-sm text-slate-900 dark:text-white border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 cursor-pointer">
                                    <option value="" disabled {{ old('bidang') ? '' : 'selected' }} class="text-slate-400 dark:bg-slate-800">Pilih bidang penempatan</option>
                                    <option value="Bidang Sekretariat" {{ old('bidang') == 'Bidang Sekretariat' ? 'selected' : '' }} class="dark:bg-slate-800">Bidang Sekretariat</option>
                                    <option value="Bidang IKP" {{ old('bidang') == 'Bidang IKP' ? 'selected' : '' }} class="dark:bg-slate-800">Bidang IKP</option>
                                    <option value="Bidang Statistik" {{ old('bidang') == 'Bidang Statistik' ? 'selected' : '' }} class="dark:bg-slate-800">Bidang Statistik</option>
                                    <option value="Bidang Persandian" {{ old('bidang') == 'Bidang Persandian' ? 'selected' : '' }} class="dark:bg-slate-800">Bidang Persandian </option>
                                </select>
                            </div>
                        </div>

                        <div x-data="{ show: false }">
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Password</label>
                            <div class="auth-input-group rounded-xl px-3.5 py-2.5 flex items-center">
                                <input :type="show ? 'text' : 'password'" name="password" placeholder="Masukkan password" required class="flex-1 min-w-0 bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0">
                                <button type="button" @click="show = !show" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 ml-2 p-1 flex-shrink-0 flex items-center justify-center" title="Tampilkan / Sembunyikan Password">
                                    <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                        </div>

                        <div x-data="{ show: false }">
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Konfirmasi Password</label>
                            <div class="auth-input-group rounded-xl px-3.5 py-2.5 flex items-center">
                                <input :type="show ? 'text' : 'password'" name="password_confirmation" placeholder="Ulangi password" required class="flex-1 min-w-0 bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0">
                                <button type="button" @click="show = !show" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 ml-2 p-1 flex-shrink-0 flex items-center justify-center" title="Tampilkan / Sembunyikan Password">
                                    <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="w-full py-3.5 rounded-xl font-bold text-sm text-white shadow-lg shadow-cyan-500/25 transition-all duration-200 hover:shadow-cyan-500/40 hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98] cursor-pointer mt-3"
                            style="background: linear-gradient(135deg, #0284c7 0%, #06b6d4 100%);"
                        >
                            Daftar sebagai ASN
                        </button>
                    </form>
                </div>
            </div>

            <!-- Form Non ASN -->
            <div x-show="type === 'pemagang'" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="auth-card p-5 sm:p-6 space-y-4">
                    <div class="pb-3 border-b border-slate-200 dark:border-white/10">
                        <h3 class="font-bold text-slate-900 dark:text-white text-sm">Formulir Registrasi Non ASN</h3>
                    </div>

                    <form method="POST" action="{{ route('register.pemagang') }}" class="space-y-3.5">
                        @csrf
                        <input type="hidden" name="tipe_user" value="pemagang">

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nama Lengkap</label>
                            <div class="auth-input-group rounded-xl px-3.5 py-2.5">
                                <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">NIM / NISN</label>
                            <div class="auth-input-group rounded-xl px-3.5 py-2.5">
                                <input type="text" name="nim_nisn" value="{{ old('nim_nisn') }}" placeholder="Masukkan NIM / NISN" required class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 font-mono">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Email</label>
                            <div class="auth-input-group rounded-xl px-3.5 py-2.5">
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0">
                            </div>
                        </div>

                        <div x-data="otpBox('{{ old('no_hp') }}')" class="space-y-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nomor HP (WhatsApp / SMS)</label>
                                <div class="flex gap-2">
                                    <div class="auth-input-group rounded-xl px-3.5 py-2.5 flex-1">
                                        <input type="tel" name="no_hp" x-model="phone" placeholder="08xxxxxxxxxx" required class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 font-mono">
                                    </div>
                                    <button type="button" @click="sendOtp()" :disabled="loading || countdown > 0" class="px-3.5 py-2.5 rounded-xl text-xs font-bold text-white bg-teal-600 hover:bg-teal-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors whitespace-nowrap cursor-pointer">
                                        <span x-show="!loading && countdown === 0">Kirim OTP</span>
                                        <span x-show="loading" x-cloak>Mengirim...</span>
                                        <span x-show="!loading && countdown > 0" x-cloak x-text="countdown + 'd'"></span>
                                    </button>
                                </div>
                                <p x-show="statusMsg" x-cloak x-text="statusMsg" :class="isError ? 'text-rose-500' : 'text-emerald-600 dark:text-emerald-400'" class="text-[11px] mt-1 font-medium"></p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Kode OTP</label>
                                <div class="auth-input-group rounded-xl px-3.5 py-2.5">
                                    <input type="text" name="otp" value="{{ old('otp') }}" maxlength="6" inputmode="numeric" placeholder="Masukkan 6 digit kode OTP" required class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 font-mono tracking-widest">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Asal Kampus / Sekolah</label>
                            <div class="auth-input-group rounded-xl px-3.5 py-2.5">
                                <input type="text" name="asal_sekolah" value="{{ old('asal_sekolah') }}" placeholder="Masukkan asal kampus / sekolah" required class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Bidang Penempatan</label>
                            <div class="auth-input-group rounded-xl px-3.5 py-2.5">
                                <input type="text" name="bidang" value="{{ old('bidang') }}" placeholder="Masukkan bidang penempatan" class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div x-data="{ val: '{{ old('tanggal_mulai_magang') }}' }">
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Tanggal Mulai</label>
                                <div class="auth-input-group auth-date-wrapper rounded-xl px-3 py-2.5 flex items-center justify-between relative overflow-hidden" onclick="try{ this.querySelector('input').showPicker(); }catch(e){ this.querySelector('input').focus(); }">
                                    <span x-show="!val" class="auth-date-placeholder">dd/mm/yyyy</span>
                                    <input type="date" name="tanggal_mulai_magang" x-model="val" :class="!val ? 'date-is-empty' : ''" required class="auth-date-input flex-1 min-w-0 bg-transparent text-xs sm:text-sm text-slate-900 dark:text-white border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 cursor-pointer">
                                    <div class="auth-date-icon pointer-events-none ml-2 flex-shrink-0 text-sky-600 dark:text-cyan-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <div x-data="{ val: '{{ old('tanggal_selesai_magang') }}' }">
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Tanggal Selesai</label>
                                <div class="auth-input-group auth-date-wrapper rounded-xl px-3 py-2.5 flex items-center justify-between relative overflow-hidden" onclick="try{ this.querySelector('input').showPicker(); }catch(e){ this.querySelector('input').focus(); }">
                                    <span x-show="!val" class="auth-date-placeholder">dd/mm/yyyy</span>
                                    <input type="date" name="tanggal_selesai_magang" x-model="val" :class="!val ? 'date-is-empty' : ''" required class="auth-date-input flex-1 min-w-0 bg-transparent text-xs sm:text-sm text-slate-900 dark:text-white border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 cursor-pointer">
                                    <div class="auth-date-icon pointer-events-none ml-2 flex-shrink-0 text-sky-600 dark:text-cyan-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div x-data="{ show: false }">
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Password</label>
                            <div class="auth-input-group rounded-xl px-3.5 py-2.5 flex items-center">
                                <input :type="show ? 'text' : 'password'" name="password" placeholder="Masukkan password" required class="flex-1 min-w-0 bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0">
                                <button type="button" @click="show = !show" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 ml-2 p-1 flex-shrink-0 flex items-center justify-center" title="Tampilkan / Sembunyikan Password">
                                    <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                        </div>

                        <div x-data="{ show: false }">
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Konfirmasi Password</label>
                            <div class="auth-input-group rounded-xl px-3.5 py-2.5 flex items-center">
                                <input :type="show ? 'text' : 'password'" name="password_confirmation" placeholder="Ulangi password" required class="flex-1 min-w-0 bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0">
                                <button type="button" @click="show = !show" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 ml-2 p-1 flex-shrink-0 flex items-center justify-center" title="Tampilkan / Sembunyikan Password">
                                    <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="w-full py-3.5 rounded-xl font-bold text-sm text-white shadow-lg shadow-teal-500/25 transition-all duration-200 hover:shadow-teal-500/40 hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98] cursor-pointer mt-3"
                            style="background: linear-gradient(135deg, #0d9488 0%, #06b6d4 100%);"
                        >
                            Daftar sebagai Pemagang
                        </button>
                    </form>
                </div>
            </div>

            <!-- Form Ahli Bidang -->
            <div x-show="type === 'ahli_bidang'" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="auth-card p-5 sm:p-6 space-y-4">
                    <div class="pb-3 border-b border-slate-200 dark:border-white/10">
                        <h3 class="font-bold text-slate-900 dark:text-white text-sm">Formulir Registrasi Ahli Bidang</h3>
                    </div>

                    <form method="POST" action="{{ route('register.ahli-bidang') }}" class="space-y-3.5">
                        @csrf
                        <input type="hidden" name="tipe_user" value="ahli_bidang">

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nama Lengkap</label>
                            <div class="auth-input-group rounded-xl px-3.5 py-2.5">
                                <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">No. Kontrak / ID Ahli</label>
                            <div class="auth-input-group rounded-xl px-3.5 py-2.5">
                                <input type="text" name="nomor_kontrak" value="{{ old('nomor_kontrak') }}" placeholder="Masukkan nomor kontrak / ID" required class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 font-mono">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Posisi / Keahlian</label>
                            <div class="auth-input-group rounded-xl px-3.5 py-2.5">
                                <input type="text" name="posisi_ahli" value="{{ old('posisi_ahli') }}" placeholder="Contoh: Programmer / Jaringan" required class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Bidang Penempatan</label>
                            <div class="auth-input-group rounded-xl px-3.5 py-2.5">
                                <input type="text" name="bidang" value="{{ old('bidang') }}" placeholder="Masukkan bidang penempatan" required class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div x-data="{ val: '{{ old('tanggal_mulai_kontrak') }}' }">
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Mulai Kontrak</label>
                                <div class="auth-input-group auth-date-wrapper rounded-xl px-3 py-2.5 flex items-center justify-between relative overflow-hidden" onclick="try{ this.querySelector('input').showPicker(); }catch(e){ this.querySelector('input').focus(); }">
                                    <span x-show="!val" class="auth-date-placeholder">dd/mm/yyyy</span>
                                    <input type="date" name="tanggal_mulai_kontrak" x-model="val" :class="!val ? 'date-is-empty' : ''" required class="auth-date-input flex-1 min-w-0 bg-transparent text-xs sm:text-sm text-slate-900 dark:text-white border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 cursor-pointer">
                                    <div class="auth-date-icon pointer-events-none ml-2 flex-shrink-0 text-sky-600 dark:text-cyan-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <div x-data="{ val: '{{ old('tanggal_selesai_kontrak') }}' }">
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Selesai Kontrak</label>
                                <div class="auth-input-group auth-date-wrapper rounded-xl px-3 py-2.5 flex items-center justify-between relative overflow-hidden" onclick="try{ this.querySelector('input').showPicker(); }catch(e){ this.querySelector('input').focus(); }">
                                    <span x-show="!val" class="auth-date-placeholder">dd/mm/yyyy</span>
                                    <input type="date" name="tanggal_selesai_kontrak" x-model="val" :class="!val ? 'date-is-empty' : ''" required class="auth-date-input flex-1 min-w-0 bg-transparent text-xs sm:text-sm text-slate-900 dark:text-white border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 cursor-pointer">
                                    <div class="auth-date-icon pointer-events-none ml-2 flex-shrink-0 text-sky-600 dark:text-cyan-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Email (opsional)</label>
                            <div class="auth-input-group rounded-xl px-3.5 py-2.5">
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0">
                            </div>
                        </div>

                        <div x-data="otpBox('{{ old('no_hp') }}')" class="space-y-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nomor HP (WhatsApp / SMS)</label>
                                <div class="flex gap-2">
                                    <div class="auth-input-group rounded-xl px-3.5 py-2.5 flex-1">
                                        <input type="tel" name="no_hp" x-model="phone" placeholder="08xxxxxxxxxx" required class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 font-mono">
                                    </div>
                                    <button type="button" @click="sendOtp()" :disabled="loading || countdown > 0" class="px-3.5 py-2.5 rounded-xl text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors whitespace-nowrap cursor-pointer">
                                        <span x-show="!loading && countdown === 0">Kirim OTP</span>
                                        <span x-show="loading" x-cloak>Mengirim...</span>
                                        <span x-show="!loading && countdown > 0" x-cloak x-text="countdown + 'd'"></span>
                                    </button>
                                </div>
                                <p x-show="statusMsg" x-cloak x-text="statusMsg" :class="isError ? 'text-rose-500' : 'text-emerald-600 dark:text-emerald-400'" class="text-[11px] mt-1 font-medium"></p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Kode OTP</label>
                                <div class="auth-input-group rounded-xl px-3.5 py-2.5">
                                    <input type="text" name="otp" value="{{ old('otp') }}" maxlength="6" inputmode="numeric" placeholder="Masukkan 6 digit kode OTP" required class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 font-mono tracking-widest">
                                </div>
                            </div>
                        </div>

                        <div x-data="{ show: false }">
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Password</label>
                            <div class="auth-input-group rounded-xl px-3.5 py-2.5 flex items-center">
                                <input :type="show ? 'text' : 'password'" name="password" placeholder="Masukkan password" required class="flex-1 min-w-0 bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0">
                                <button type="button" @click="show = !show" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 ml-2 p-1 flex-shrink-0 flex items-center justify-center" title="Tampilkan / Sembunyikan Password">
                                    <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                        </div>

                        <div x-data="{ show: false }">
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Konfirmasi Password</label>
                            <div class="auth-input-group rounded-xl px-3.5 py-2.5 flex items-center">
                                <input :type="show ? 'text' : 'password'" name="password_confirmation" placeholder="Ulangi password" required class="flex-1 min-w-0 bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0">
                                <button type="button" @click="show = !show" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 ml-2 p-1 flex-shrink-0 flex items-center justify-center" title="Tampilkan / Sembunyikan Password">
                                    <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="w-full py-3.5 rounded-xl font-bold text-sm text-white shadow-lg shadow-indigo-500/25 transition-all duration-200 hover:shadow-indigo-500/40 hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98] cursor-pointer mt-3"
                            style="background: linear-gradient(135deg, #4f46e5 0%, #06b6d4 100%);"
                        >
                            Daftar sebagai Ahli Bidang
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <script>
            function otpBox(initialPhone = '') {
                return {
                    phone: initialPhone,
                    loading: false,
                    countdown: 0,
                    statusMsg: '',
                    isError: false,
                    timer: null,
                    async sendOtp() {
                        if (!this.phone || this.phone.trim().length < 9) {
                            this.isError = true;
                            this.statusMsg = 'Masukkan nomor HP yang valid terlebih dahulu.';
                            return;
                        }
                        this.loading = true;
                        this.statusMsg = '';
                        this.isError = false;
                        try {
                            const res = await fetch('{{ route('register.send-otp') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ no_hp: this.phone })
                            });
                            const data = await res.json();
                            if (!res.ok) {
                                this.isError = true;
                                this.statusMsg = data.message || 'Gagal mengirim kode OTP.';
                                return;
                            }
                            this.isError = false;
                            this.statusMsg = data.dev_otp
                                ? `${data.message} (OTP Dev: ${data.dev_otp})`
                                : data.message;
                            this.countdown = 60;
                            clearInterval(this.timer);
                            this.timer = setInterval(() => {
                                if (this.countdown > 0) this.countdown--;
                                else clearInterval(this.timer);
                            }, 1000);
                        } catch (e) {
                            this.isError = true;
                            this.statusMsg = 'Terjadi kesalahan jaringan saat mengirim OTP.';
                        } finally {
                            this.loading = false;
                        }
                    }
                };
            }
        </script>

        <!-- Login Link -->
        <p class="text-center text-xs text-slate-500 dark:text-slate-400 mt-6 font-medium">
            Sudah memiliki akun terdaftar?
            <a href="{{ route('login') }}" class="text-sky-600 dark:text-cyan-400 hover:underline font-bold transition-colors ml-1">Masuk di sini</a>
        </p>

    </div>
</div>
@endsection
