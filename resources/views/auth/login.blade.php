@extends('layouts.app')

@section('title', 'Login - Siapel Kominfo Sumut')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full" style="max-width: 400px;">

        <!-- Logo & Brand -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 rounded-3xl bg-cyan-500/20 border border-cyan-400/30 flex items-center justify-center mx-auto mb-4 shadow-xl shadow-cyan-500/10">
                <svg class="w-10 h-10 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <h1 class="text-3xl font-extrabold text-white tracking-tight">Siapel</h1>
            <p class="text-slate-400 text-sm mt-1">Dinas Kominfo Sumatera Utara</p>
        </div>

        <!-- Card Login -->
        <div class="rounded-2xl border border-white/10 shadow-2xl p-6" style="background: rgba(15,20,35,0.7); backdrop-filter: blur(24px);">
            <h2 class="text-lg font-bold text-white mb-1">Masuk ke Akun</h2>
            <p class="text-slate-400 text-xs mb-6">Gunakan NIP, NIM/NISN, atau Email anda</p>

            @if($errors->any())
                <div class="mb-4 px-4 py-3 rounded-xl border border-rose-400/40 bg-rose-400/10">
                    <ul class="space-y-1">
                        @foreach($errors->all() as $error)
                            <li class="text-xs text-rose-300 flex items-start gap-2">
                                <span class="text-rose-400 mt-0.5">•</span>{{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Identifier -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">NIP / NIM / Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <input
                            type="text"
                            name="login"
                            value="{{ old('login') }}"
                            placeholder="Masukkan NIP / NIM / Email"
                            autocomplete="username"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border text-sm text-white placeholder-slate-500 transition-all focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/50 {{ $errors->has('login') ? 'border-rose-400/50 bg-rose-400/5' : 'border-white/10 bg-white/5' }}"
                        >
                    </div>
                </div>

                <!-- Password -->
                <div x-data="{ show: false }">
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input
                            :type="show ? 'text' : 'password'"
                            name="password"
                            placeholder="••••••••"
                            autocomplete="current-password"
                            class="w-full pl-10 pr-11 py-3 rounded-xl border border-white/10 bg-white/5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/50 transition-all"
                        >
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-3 flex items-center text-slate-500 hover:text-slate-300 transition-colors">
                            <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Remember -->
                <div class="flex items-center">
                    <input type="checkbox" id="remember" name="remember" class="w-4 h-4 rounded border-white/20 bg-white/5 text-cyan-400 focus:ring-cyan-400/40">
                    <label for="remember" class="ml-2 text-xs text-slate-400">Ingat saya</label>
                </div>

                <!-- Submit -->
                <button type="submit"
                    class="w-full py-3 rounded-xl font-semibold text-sm text-slate-900 transition-all focus:outline-none focus:ring-2 focus:ring-cyan-400/40 hover:opacity-90 active:scale-[0.98]"
                    style="background: linear-gradient(135deg, #22d3ee, #06b6d4);">
                    Masuk
                </button>
            </form>
        </div>

        <!-- Register link -->
        <p class="text-center text-xs text-slate-500 mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-cyan-400 hover:text-cyan-300 font-medium transition-colors">Daftar di sini</a>
        </p>
    </div>
</div>
@endsection
