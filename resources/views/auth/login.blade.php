@extends('layouts.app')

@section('title', 'Login - Siapel Kominfo Sumut')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4 relative overflow-hidden" x-data="{
    theme: localStorage.getItem('siapel_theme') || '{{ \App\Models\AppSetting::get('tema_sistem', 'dark') }}',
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

    <div class="w-full relative z-10 auth-card-animate" style="max-width: 420px;">

        <!-- Brand Header (Clean, Premium & Modern Typography) -->
        <div class="text-center mb-6 sm:mb-8">
            <h1 class="auth-gradient-text text-4xl sm:text-5xl font-black tracking-widest uppercase">
                SIAPEL
            </h1>
            <p class="text-xs sm:text-sm font-semibold text-cyan-600 dark:text-cyan-400 tracking-wide mt-1.5">
                Sistem Informasi Presensi & Apel Elektronik
            </p>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                Dinas Komunikasi dan Informatika
            </p>
        </div>

        <!-- Auth Card Container -->
        <div class="auth-card p-6 sm:p-7 space-y-5">
            <div class="border-b border-slate-200 dark:border-white/10 pb-4">
                <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white leading-tight">Masuk ke Akun</h2>
                <p class="auth-subtitle text-xs text-slate-500 dark:text-slate-400 mt-1">Gunakan NIP, NIM/NISN, atau Email terdaftar Anda</p>
            </div>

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

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Identifier -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">NIP / NIM / Email</label>
                    <div class="auth-input-group rounded-xl flex items-center px-3.5 py-3 relative {{ $errors->has('login') ? 'border-rose-400/70 bg-rose-400/5' : '' }}">
                        <svg class="w-4 h-4 text-slate-400 dark:text-slate-500 flex-shrink-0 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <input
                            type="text"
                            name="login"
                            value="{{ old('login') }}"
                            placeholder="Masukkan NIP / NIM / Email"
                            autocomplete="username"
                            required
                            class="flex-1 min-w-0 bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0"
                        >
                    </div>
                </div>

                <!-- Password -->
                <div x-data="{ show: false }">
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Password</label>
                    <div class="auth-input-group rounded-xl flex items-center px-3.5 py-3 relative">
                        <svg class="w-4 h-4 text-slate-400 dark:text-slate-500 flex-shrink-0 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <input
                            :type="show ? 'text' : 'password'"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                            class="flex-1 min-w-0 bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0"
                        >
                        <button type="button" @click="show = !show" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors flex-shrink-0 ml-2 p-1 focus:outline-none flex items-center justify-center" title="Tampilkan / Sembunyikan Password">
                            <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center cursor-pointer select-none">
                        <input type="checkbox" id="remember" name="remember" class="w-4 h-4 rounded border-slate-300 dark:border-white/20 text-cyan-600 focus:ring-cyan-500/30">
                        <span class="ml-2 text-slate-600 dark:text-slate-400 font-medium">Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full py-3.5 rounded-xl font-bold text-sm text-white shadow-lg shadow-cyan-500/25 transition-all duration-200 hover:shadow-cyan-500/40 hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98] flex items-center justify-center gap-2 cursor-pointer mt-2"
                    style="background: linear-gradient(135deg, #0284c7 0%, #06b6d4 100%);"
                >
                    <span>Masuk ke Sistem</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </form>
        </div>

        <!-- Register Link -->
        <p class="text-center text-xs text-slate-500 dark:text-slate-400 mt-6 font-medium">
            Belum memiliki akun terdaftar?
            <a href="{{ route('register') }}" class="text-sky-600 dark:text-cyan-400 hover:underline font-bold transition-colors ml-1">Daftar sekarang</a>
        </p>

    </div>
</div>

<script>
    // Reset announcement dismissal flags so fresh logins always see active announcements
    try {
        Object.keys(sessionStorage).forEach(function(k) {
            if (k.indexOf('siapel_announcement_closed_user_') === 0 || k === 'siapel_dismissed_popup_notice') {
                sessionStorage.removeItem(k);
            }
        });
    } catch(e){}
</script>
@endsection
