@extends('layouts.app')

@section('title', 'Daftar - Siapel Kominfo Sumut')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4 py-8">
    <div class="w-full" style="max-width: 440px;">

        <!-- Header -->
        <div class="text-center mb-6">
            <div class="w-16 h-16 rounded-2xl bg-cyan-500/20 border border-cyan-400/30 flex items-center justify-center mx-auto mb-3 shadow-xl shadow-cyan-500/10">
                <svg class="w-8 h-8 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold text-white">Buat Akun</h1>
            <p class="text-slate-400 text-xs mt-1">Siapel - Kominfo Sumut</p>
        </div>

        <div
            x-data="{
                type: null,
                setType(t) { this.type = t; }
            }"
            class="space-y-4"
        >
            <!-- Type selector -->
            <div class="grid grid-cols-2 gap-3">
                <button
                    @click="setType('pegawai')"
                    :class="type === 'pegawai' ? 'border-cyan-400/60 bg-cyan-400/15 text-cyan-300' : 'border-white/10 bg-white/5 text-slate-400 hover:border-white/20 hover:text-slate-200'"
                    class="flex flex-col items-center gap-2 p-4 rounded-2xl border transition-all"
                >
                    <div :class="type === 'pegawai' ? 'bg-cyan-400/20' : 'bg-white/5'" class="w-10 h-10 rounded-xl flex items-center justify-center transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <span class="text-xs font-semibold">Pegawai</span>
                </button>
                <button
                    @click="setType('pemagang')"
                    :class="type === 'pemagang' ? 'border-cyan-400/60 bg-cyan-400/15 text-cyan-300' : 'border-white/10 bg-white/5 text-slate-400 hover:border-white/20 hover:text-slate-200'"
                    class="flex flex-col items-center gap-2 p-4 rounded-2xl border transition-all"
                >
                    <div :class="type === 'pemagang' ? 'bg-cyan-400/20' : 'bg-white/5'" class="w-10 h-10 rounded-xl flex items-center justify-center transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <span class="text-xs font-semibold">Pemagang</span>
                </button>
            </div>

            <!-- Error display -->
            @if($errors->any())
                <div class="px-4 py-3 rounded-xl border border-rose-400/40 bg-rose-400/10">
                    <ul class="space-y-1">
                        @foreach($errors->all() as $error)
                            <li class="text-xs text-rose-300 flex items-start gap-2">
                                <span class="text-rose-400 mt-0.5">•</span>{{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Pegawai -->
            <div x-show="type === 'pegawai'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="rounded-2xl border border-white/10 shadow-2xl p-5" style="background: rgba(15,20,35,0.7); backdrop-filter: blur(24px);">
                    <h3 class="font-bold text-white text-sm mb-4 flex items-center gap-2">
                        <span class="w-5 h-5 rounded bg-cyan-400/20 flex items-center justify-center text-cyan-400 text-xs">P</span>
                        Form Registrasi Pegawai
                    </h3>
                    <form method="POST" action="{{ route('register.pegawai') }}" class="space-y-3">
                        @csrf
                        <input type="hidden" name="tipe_user" value="pegawai">

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama sesuai identitas" class="w-full px-3 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/50 transition-all">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">NIP</label>
                            <input type="text" name="nip" value="{{ old('nip') }}" placeholder="Nomor Induk Pegawai" class="w-full px-3 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/50 transition-all">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Email (opsional)</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="email@kominfo.go.id" class="w-full px-3 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/50 transition-all">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Bidang / UPT</label>
                            <input type="text" name="bidang" value="{{ old('bidang') }}" placeholder="Contoh: Bidang IKP" class="w-full px-3 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/50 transition-all">
                        </div>

                        <div x-data="{ show: false }">
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Password</label>
                            <div class="relative">
                                <input :type="show ? 'text' : 'password'" name="password" placeholder="Min. 8 karakter" class="w-full px-3 pr-10 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/50 transition-all">
                                <button type="button" @click="show = !show" class="absolute inset-y-0 right-3 text-slate-500 hover:text-slate-300">
                                    <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" placeholder="Ulangi password" class="w-full px-3 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/50 transition-all">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Kode Akses</label>
                            <input type="password" name="kode_akses" placeholder="Kode yang diberikan admin" class="w-full px-3 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/50 transition-all">
                            <p class="text-xs text-slate-500 mt-1">Hubungi administrator untuk mendapatkan kode akses</p>
                        </div>

                        <button type="submit" class="w-full py-3 rounded-xl font-semibold text-sm text-slate-900 mt-2 transition-all hover:opacity-90 active:scale-[0.98]" style="background: linear-gradient(135deg, #22d3ee, #06b6d4);">
                            Daftar sebagai Pegawai
                        </button>
                    </form>
                </div>
            </div>

            <!-- Form Pemagang -->
            <div x-show="type === 'pemagang'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="rounded-2xl border border-white/10 shadow-2xl p-5" style="background: rgba(15,20,35,0.7); backdrop-filter: blur(24px);">
                    <h3 class="font-bold text-white text-sm mb-4 flex items-center gap-2">
                        <span class="w-5 h-5 rounded bg-amber-400/20 flex items-center justify-center text-amber-400 text-xs">M</span>
                        Form Registrasi Pemagang
                    </h3>
                    <form method="POST" action="{{ route('register.pemagang') }}" class="space-y-3">
                        @csrf
                        <input type="hidden" name="tipe_user" value="pemagang">

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama sesuai identitas" class="w-full px-3 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/50 transition-all">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">NIM / NISN</label>
                            <input type="text" name="nim_nisn" value="{{ old('nim_nisn') }}" placeholder="Nomor Induk Mahasiswa/Siswa" class="w-full px-3 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/50 transition-all">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Email (opsional)</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="email@example.com" class="w-full px-3 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/50 transition-all">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Asal Sekolah / Kampus</label>
                            <input type="text" name="asal_sekolah" value="{{ old('asal_sekolah') }}" placeholder="Universitas / Sekolah" class="w-full px-3 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/50 transition-all">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Bidang Penempatan</label>
                            <input type="text" name="bidang" value="{{ old('bidang') }}" placeholder="Contoh: Bidang IKP" class="w-full px-3 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/50 transition-all">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Tanggal Mulai</label>
                                <input type="date" name="tanggal_mulai_magang" value="{{ old('tanggal_mulai_magang') }}" class="w-full px-3 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/50 transition-all [color-scheme:dark]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai_magang" value="{{ old('tanggal_selesai_magang') }}" class="w-full px-3 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/50 transition-all [color-scheme:dark]">
                            </div>
                        </div>

                        <div x-data="{ show: false }">
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Password</label>
                            <div class="relative">
                                <input :type="show ? 'text' : 'password'" name="password" placeholder="Min. 8 karakter" class="w-full px-3 pr-10 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/50 transition-all">
                                <button type="button" @click="show = !show" class="absolute inset-y-0 right-3 text-slate-500 hover:text-slate-300">
                                    <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" placeholder="Ulangi password" class="w-full px-3 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-400/40 focus:border-cyan-400/50 transition-all">
                        </div>

                        <button type="submit" class="w-full py-3 rounded-xl font-semibold text-sm text-slate-900 mt-2 transition-all hover:opacity-90 active:scale-[0.98]" style="background: linear-gradient(135deg, #22d3ee, #06b6d4);">
                            Daftar sebagai Pemagang
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <p class="text-center text-xs text-slate-500 mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-cyan-400 hover:text-cyan-300 font-medium transition-colors">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
