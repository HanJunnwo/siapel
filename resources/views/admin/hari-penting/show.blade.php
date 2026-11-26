@extends('layouts.admin')

@section('title', 'Presensi Acara: ' . $hariPenting->nama_acara . ' - Siapel Admin')
@section('page-title', 'Presensi ' . $hariPenting->nama_acara)
@section('page-subtitle', 'Monitoring daftar kehadiran peserta yang sudah absen maupun yang belum absen')

@section('content')
<div class="space-y-4 sm:space-y-6" x-data="{ modalOpen: false, modalImg: '', modalName: '', modalDetails: '' }">

    <!-- ── NAVIGATION & EVENT HERO CARD (Compact & Symmetrical) ── -->
    <div class="rounded-2xl sm:rounded-3xl border border-white/10 p-3.5 sm:p-5 shadow-xl relative overflow-hidden" style="background: rgba(15,23,42,0.65); backdrop-filter: blur(24px);">
        <div class="flex items-center justify-between gap-2 pb-3 border-b border-white/10">
            <div class="flex items-center gap-2.5 min-w-0">
                <a href="{{ route('admin.hari-penting.index') }}" class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 flex items-center justify-center text-slate-300 hover:text-white transition shrink-0" title="Kembali ke Kalender Hari Penting">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5">
                        <h1 class="text-sm sm:text-lg font-bold text-white leading-tight truncate">{{ $hariPenting->nama_acara }}</h1>
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[9px] sm:text-[10px] font-bold shrink-0 whitespace-nowrap {{ $hariPenting->target_user === 'pegawai_saja' ? 'bg-purple-400/20 text-purple-300 border border-purple-400/30' : 'bg-cyan-400/20 text-cyan-300 border border-cyan-400/30' }}">
                            {{ $hariPenting->target_user === 'pegawai_saja' ? 'Khusus ASN' : 'Semua' }}
                        </span>
                    </div>
                </div>
            </div>
            <a href="{{ route('admin.hari-penting.edit', $hariPenting->id) }}" class="px-2.5 sm:px-3.5 py-1.5 rounded-lg sm:rounded-xl text-[10px] sm:text-xs font-semibold text-cyan-300 bg-cyan-400/10 hover:bg-cyan-400/20 border border-cyan-400/30 transition flex items-center gap-1 shrink-0 whitespace-nowrap">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                <span class="hidden sm:inline">Edit Jadwal</span>
                <span class="sm:hidden">Edit</span>
            </a>
        </div>

        <!-- Date & Time Sub-bar -->
        <div class="flex items-center justify-between text-[11px] sm:text-xs pt-2.5 text-slate-300 flex-wrap gap-2">
            <span class="inline-flex items-center gap-1.5 text-slate-300">
                <svg class="w-3.5 h-3.5 text-cyan-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span class="font-medium">{{ $hariPenting->tanggal->translatedFormat('l, d F Y') }}</span>
            </span>
            <span class="inline-flex items-center gap-1 font-mono text-cyan-300 font-semibold bg-white/5 px-2 py-0.5 rounded-md border border-white/5">
                <svg class="w-3.5 h-3.5 text-cyan-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ substr($hariPenting->jam_mulai, 0, 5) }} – {{ substr($hariPenting->jam_selesai, 0, 5) }} WIB</span>
            </span>
        </div>

        @if($hariPenting->keterangan)
            <p class="text-[11px] sm:text-xs text-slate-400 mt-2 leading-relaxed">{{ $hariPenting->keterangan }}</p>
        @endif
    </div>

    <!-- ── 4 KPI STATS SUMMARY CARDS (Equal Height & Single-Line Subtext) ── -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-4">
        <!-- KPI 1: Total Target Wajib Hadir -->
        <div class="p-3 sm:p-4 rounded-xl sm:rounded-2xl border border-white/10 shadow-lg flex flex-col justify-between" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(20px);">
            <div class="flex items-center justify-between mb-1.5">
                <span class="text-[9px] sm:text-xs font-bold text-slate-400 uppercase tracking-wider truncate">Wajib Hadir</span>
                <div class="w-6 h-6 sm:w-8 sm:h-8 rounded-md sm:rounded-xl bg-white/5 flex items-center justify-center text-slate-400 shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
            <div>
                <p class="text-xl sm:text-3xl font-black text-white leading-none font-mono">{{ $stats['totalTarget'] }}</p>
                <p class="text-[9px] sm:text-[11px] text-slate-400 mt-1.5 truncate whitespace-nowrap">
                    {{ $stats['countPegawai'] }} ASN{{ $hariPenting->target_user === 'semua' ? ' · ' . $stats['countPemagang'] . ' Magang' : '' }}
                </p>
            </div>
        </div>

        <!-- KPI 2: Sudah Absen (Hadir) -->
        <a href="{{ route('admin.hari-penting.show', array_merge(['id' => $hariPenting->id], request()->except('page', 'status'), ['status' => 'hadir'])) }}"
           class="p-3 sm:p-4 rounded-xl sm:rounded-2xl border transition shadow-lg flex flex-col justify-between {{ request('status') === 'hadir' ? 'border-emerald-400 ring-2 ring-emerald-400/30' : 'border-emerald-500/25 hover:border-emerald-400/50' }}"
           style="background: rgba(16,185,129,0.08); backdrop-filter: blur(20px);">
            <div class="flex items-center justify-between mb-1.5">
                <span class="text-[9px] sm:text-xs font-bold text-emerald-300 uppercase tracking-wider truncate">Sudah Absen</span>
                <div class="w-6 h-6 sm:w-8 sm:h-8 rounded-md sm:rounded-xl bg-emerald-500/20 flex items-center justify-center text-emerald-400 shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </div>
            </div>
            <div>
                <p class="text-xl sm:text-3xl font-black text-emerald-400 leading-none font-mono">{{ $stats['totalHadir'] }}</p>
                <p class="text-[9px] sm:text-[11px] text-emerald-300/80 mt-1.5 font-semibold truncate whitespace-nowrap">
                    Filter Hadir →
                </p>
            </div>
        </a>

        <!-- KPI 3: Belum Absen -->
        <a href="{{ route('admin.hari-penting.show', array_merge(['id' => $hariPenting->id], request()->except('page', 'status'), ['status' => 'belum'])) }}"
           class="p-3 sm:p-4 rounded-xl sm:rounded-2xl border transition shadow-lg flex flex-col justify-between {{ request('status') === 'belum' ? 'border-rose-400 ring-2 ring-rose-400/30' : 'border-rose-500/25 hover:border-rose-400/50' }}"
           style="background: rgba(244,63,94,0.08); backdrop-filter: blur(20px);">
            <div class="flex items-center justify-between mb-1.5">
                <span class="text-[9px] sm:text-xs font-bold text-rose-300 uppercase tracking-wider truncate">Belum Absen</span>
                <div class="w-6 h-6 sm:w-8 sm:h-8 rounded-md sm:rounded-xl bg-rose-500/20 flex items-center justify-center text-rose-400 shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </div>
            </div>
            <div>
                <p class="text-xl sm:text-3xl font-black text-rose-400 leading-none font-mono">{{ $stats['totalBelum'] }}</p>
                <p class="text-[9px] sm:text-[11px] text-rose-300/80 mt-1.5 font-semibold truncate whitespace-nowrap">
                    Filter Belum →
                </p>
            </div>
        </a>

        <!-- KPI 4: Tingkat Kehadiran -->
        <div class="p-3 sm:p-4 rounded-xl sm:rounded-2xl border border-cyan-500/25 shadow-lg flex flex-col justify-between" style="background: rgba(6,182,212,0.08); backdrop-filter: blur(20px);">
            <div class="flex items-center justify-between mb-1.5">
                <span class="text-[9px] sm:text-xs font-bold text-cyan-300 uppercase tracking-wider truncate">Persentase</span>
                <div class="w-6 h-6 sm:w-8 sm:h-8 rounded-md sm:rounded-xl bg-cyan-500/20 flex items-center justify-center text-cyan-400 shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
            </div>
            <div>
                <p class="text-xl sm:text-3xl font-black text-cyan-400 leading-none font-mono">{{ $stats['rate'] }}%</p>
                <div class="w-full h-1.5 rounded-full bg-slate-800 overflow-hidden mt-2">
                    <div class="h-full rounded-full transition-all duration-500 bg-gradient-to-r from-cyan-500 to-emerald-400" style="width: {{ min(100, $stats['rate']) }}%;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── SEARCH & FILTER CONTROLS ── -->
    <div class="rounded-xl sm:rounded-2xl border border-white/10 p-2.5 sm:p-4 shadow-xl space-y-2.5" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
        <form method="GET" action="{{ route('admin.hari-penting.show', $hariPenting->id) }}" class="space-y-2 sm:space-y-0 sm:flex sm:gap-2">

            <!-- Search Field -->
            <div class="relative flex-1">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama, NIP, NIM, instansi..."
                    class="w-full pl-8 pr-3 py-1.5 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-xs text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400 transition"
                >
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <!-- Role Filter Dropdown (Pegawai vs Pemagang) -->
            @if($hariPenting->target_user === 'semua')
            <div class="flex gap-1.5 sm:shrink-0">
                <select name="tipe_user" onchange="this.form.submit()" class="flex-1 sm:w-44 px-2.5 py-1.5 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-slate-900 text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition [color-scheme:dark]">
                    <option value="">Semua Peran</option>
                    <option value="pegawai" {{ request('tipe_user') === 'pegawai' ? 'selected' : '' }}>Pegawai ASN</option>
                    <option value="pemagang" {{ request('tipe_user') === 'pemagang' ? 'selected' : '' }}>Pemagang</option>
                </select>
                <button type="submit" class="px-3.5 py-1.5 sm:py-2 rounded-lg sm:rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-900 font-bold text-xs transition shadow-sm shadow-cyan-500/20 shrink-0">
                    Cari
                </button>
                @if(request()->anyFilled(['search', 'tipe_user', 'status']))
                    <a href="{{ route('admin.hari-penting.show', $hariPenting->id) }}" class="px-2 py-1.5 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white text-xs font-semibold flex items-center justify-center transition shrink-0" title="Reset Filter">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                @endif
            </div>
            @else
            <div class="flex gap-1.5 shrink-0">
                <button type="submit" class="px-3.5 py-1.5 sm:py-2 rounded-lg sm:rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-900 font-bold text-xs transition shadow-sm shadow-cyan-500/20 shrink-0">
                    Cari
                </button>
                @if(request()->anyFilled(['search', 'tipe_user', 'status']))
                    <a href="{{ route('admin.hari-penting.show', $hariPenting->id) }}" class="px-2 py-1.5 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white text-xs font-semibold flex items-center justify-center transition shrink-0" title="Reset Filter">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                @endif
            </div>
            @endif

            <!-- Keep Status parameter on submit -->
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
        </form>

        <!-- Status Filter Tabs: Symmetrical 3-Column Equal Grid -->
        <div class="pt-2 border-t border-white/5">
            <div class="grid grid-cols-3 gap-1.5 w-full">
                <a href="{{ route('admin.hari-penting.show', array_merge(['id' => $hariPenting->id], request()->except('page', 'status'))) }}"
                   class="py-1.5 px-1 rounded-lg sm:rounded-xl text-[10px] sm:text-xs font-bold transition flex items-center justify-center gap-1 shrink-0 whitespace-nowrap {{ !request('status') ? 'bg-cyan-400 text-slate-950 shadow-sm' : 'bg-white/5 text-slate-300 hover:bg-white/10' }}">
                    <span>Semua</span>
                    <span class="opacity-80">({{ $stats['totalTarget'] }})</span>
                </a>

                <a href="{{ route('admin.hari-penting.show', array_merge(['id' => $hariPenting->id], request()->except('page', 'status'), ['status' => 'hadir'])) }}"
                   class="py-1.5 px-1 rounded-lg sm:rounded-xl text-[10px] sm:text-xs font-bold transition flex items-center justify-center gap-1 shrink-0 whitespace-nowrap {{ request('status') === 'hadir' ? 'bg-emerald-500 text-white shadow-sm' : 'bg-emerald-500/10 text-emerald-300 hover:bg-emerald-500/20 border border-emerald-500/20' }}">
                    <span>Hadir</span>
                    <span class="opacity-80">({{ $stats['totalHadir'] }})</span>
                </a>

                <a href="{{ route('admin.hari-penting.show', array_merge(['id' => $hariPenting->id], request()->except('page', 'status'), ['status' => 'belum'])) }}"
                   class="py-1.5 px-1 rounded-lg sm:rounded-xl text-[10px] sm:text-xs font-bold transition flex items-center justify-center gap-1 shrink-0 whitespace-nowrap {{ request('status') === 'belum' ? 'bg-rose-500 text-white shadow-sm' : 'bg-rose-500/10 text-rose-300 hover:bg-rose-500/20 border border-rose-500/20' }}">
                    <span>Belum</span>
                    <span class="opacity-80">({{ $stats['totalBelum'] }})</span>
                </a>
            </div>
        </div>
    </div>

    <!-- ── ATTENDEES TABLE & CARD CONTAINER ── -->
    <div class="rounded-2xl sm:rounded-3xl border border-white/10 shadow-xl overflow-hidden" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
        @if($users->isEmpty())
            <div class="text-center py-12 sm:py-16 text-slate-500">
                <svg class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-2.5 sm:mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <p class="text-sm sm:text-base font-semibold text-white">Tidak Ada Peserta Ditemukan</p>
                <p class="text-[11px] sm:text-xs text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian atau tab status absensi.</p>
            </div>
        @else
            <!-- ── MOBILE CARD VIEW ── -->
            <div class="block lg:hidden divide-y divide-white/5">
                @foreach($users as $user)
                @php
                    $att = $user->attendances->first();
                    $isHadir = ($att !== null);
                    $displayPhoto = $isHadir && $att->foto_path ? asset('storage/' . $att->foto_path) : ($user->face_photo_path ? asset('storage/' . $user->face_photo_path) : null);
                @endphp
                <div class="p-3 sm:p-3.5 space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0 flex-1">
                            <!-- Avatar Thumbnail -->
                            @if($displayPhoto)
                                <button
                                    @click="modalImg = '{{ $displayPhoto }}'; modalName = '{{ addslashes($user->name) }}'; modalDetails = '{{ $user->isPegawai() ? 'Pegawai ASN' : 'Pemagang' }} • {{ $isHadir ? 'Sudah Absen pada ' . $att->checked_in_at->format('H:i:s') . ' WIB (Jarak: ' . number_format($att->jarak_meter, 0) . 'm)' : 'Belum Melakukan Absensi' }}'; modalOpen = true"
                                    class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl overflow-hidden border {{ $isHadir ? 'border-emerald-400/50 ring-1 ring-emerald-500/20' : ($user->isPegawai() ? 'border-indigo-400/40' : 'border-amber-400/40') }} shrink-0 relative group"
                                    title="Klik untuk memperbesar foto"
                                >
                                    <img src="{{ $displayPhoto }}" class="w-full h-full object-cover" alt="Foto" onerror="this.style.display='none'">
                                </button>
                            @else
                                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl {{ $user->isPegawai() ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' }} flex items-center justify-center font-bold text-xs shrink-0">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif

                            <div class="min-w-0 flex-1">
                                <h3 class="font-bold text-white text-xs sm:text-sm leading-tight truncate">{{ $user->name }}</h3>
                                <div class="flex items-center gap-1.5 mt-0.5 shrink-0 whitespace-nowrap">
                                    <span class="inline-flex items-center text-[9px] px-1 py-0.2 rounded font-bold shrink-0 whitespace-nowrap {{ $user->isPegawai() ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' }}">
                                        {{ $user->isPegawai() ? 'ASN' : 'Magang' }}
                                    </span>
                                    <span class="text-[10px] font-mono shrink-0 whitespace-nowrap {{ $user->isPegawai() ? 'text-cyan-300 font-bold' : 'text-slate-400' }}">
                                        {{ $user->isPegawai() ? 'NIP: ' . ($user->nip ?? '-') : 'NIM: ' . ($user->nim_nisn ?? '-') }}
                                    </span>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-0.5 truncate">
                                    {{ $user->isPemagang() && $user->asal_sekolah ? $user->asal_sekolah . ' · ' : '' }}{{ $user->bidang ?? 'Diskominfo Sumut' }}
                                </p>
                            </div>
                        </div>

                        <!-- Status Badge (Strict single line, never wraps!) -->
                        <div class="shrink-0 pl-1">
                            @if($isHadir)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-sm shrink-0 whitespace-nowrap">
                                    <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span>Hadir</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[10px] font-bold bg-rose-500/20 text-rose-300 border border-rose-500/40 shadow-sm shrink-0 whitespace-nowrap">
                                    <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    <span>Belum Absen</span>
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Attendance Details Box (If Hadir) -->
                    @if($isHadir)
                        <div class="rounded-xl p-2 sm:p-2.5 bg-slate-900/60 border border-emerald-500/20 flex items-center justify-between text-[11px] sm:text-xs">
                            <span class="text-white font-mono font-bold flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $att->checked_in_at->format('H:i:s') }} WIB
                            </span>
                            <span class="text-slate-400 font-mono text-[10px] sm:text-[11px]">
                                Jarak: {{ number_format($att->jarak_meter, 0) }}m
                            </span>
                        </div>
                    @endif
                </div>
                @endforeach
            </div>

            <!-- ── DESKTOP TABLE VIEW ── -->
            <div class="hidden lg:block w-full">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-[11px] uppercase tracking-wider text-slate-400 bg-white/[0.02]">
                            <th class="py-3 px-4">Foto</th>
                            <th class="py-3 px-4">Identitas Peserta</th>
                            <th class="py-3 px-4">Peran & Bidang Penempatan</th>
                            <th class="py-3 px-4 text-center">Status Absensi</th>
                            <th class="py-3 px-4">Jam Absen (WIB)</th>
                            <th class="py-3 px-4">Jarak GPS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-sm">
                        @foreach($users as $user)
                        @php
                            $att = $user->attendances->first();
                            $isHadir = ($att !== null);
                            $displayPhoto = $isHadir && $att->foto_path ? asset('storage/' . $att->foto_path) : ($user->face_photo_path ? asset('storage/' . $user->face_photo_path) : null);
                        @endphp
                        <tr class="hover:bg-white/[0.02] transition-colors {{ $isHadir ? 'bg-emerald-500/[0.01]' : '' }}">
                            <td class="py-3 px-4">
                                @if($displayPhoto)
                                    <button
                                        @click="modalImg = '{{ $displayPhoto }}'; modalName = '{{ addslashes($user->name) }}'; modalDetails = '{{ $user->isPegawai() ? 'Pegawai ASN' : 'Pemagang' }} • {{ $isHadir ? 'Sudah Absen pada ' . $att->checked_in_at->format('H:i:s') . ' WIB (Jarak: ' . number_format($att->jarak_meter, 0) . 'm)' : 'Belum Melakukan Absensi' }}'; modalOpen = true"
                                        class="w-10 h-10 rounded-xl overflow-hidden border {{ $isHadir ? 'border-emerald-400/50 ring-2 ring-emerald-500/20' : 'border-white/15' }} hover:scale-105 transition-all block relative group"
                                        title="Klik untuk memperbesar foto"
                                    >
                                        <img src="{{ $displayPhoto }}" class="w-full h-full object-cover" onerror="this.style.display='none'">
                                    </button>
                                @else
                                    <div class="w-10 h-10 rounded-xl {{ $user->isPegawai() ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' }} flex items-center justify-center font-bold text-xs">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <p class="font-bold text-white text-xs leading-tight">{{ $user->name }}</p>
                                <p class="text-[11px] font-mono {{ $user->isPegawai() ? 'text-cyan-300 font-bold' : 'text-slate-400' }} mt-0.5">
                                    {{ $user->isPegawai() ? 'NIP: ' . ($user->nip ?? '-') : 'NIM: ' . ($user->nim_nisn ?? '-') }}
                                </p>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-1.5">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $user->isPegawai() ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' }}">
                                        {{ $user->isPegawai() ? 'Pegawai ASN' : 'Pemagang' }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-300 mt-1">
                                    {{ $user->isPemagang() && $user->asal_sekolah ? $user->asal_sekolah . ' · ' : '' }}{{ $user->bidang ?? 'Dinas Kominfo Sumut' }}
                                </p>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($isHadir)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/40">
                                        <svg class="w-3 h-3 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        Sudah Absen
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-500/20 text-rose-300 border border-rose-500/40">
                                        <svg class="w-3 h-3 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        Belum Absen
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-mono text-xs">
                                @if($isHadir)
                                    <span class="text-white font-bold">{{ $att->checked_in_at->format('H:i:s') }}</span>
                                @else
                                    <span class="text-slate-600">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-mono text-xs">
                                @if($isHadir)
                                    <span class="text-slate-300">{{ number_format($att->jarak_meter, 0) }}m</span>
                                @else
                                    <span class="text-slate-600">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- ── PAGINATION ── -->
            @if($users->hasPages())
                <div class="p-3 sm:p-4 border-t border-white/5 bg-slate-900/40">
                    {{ $users->links() }}
                </div>
            @endif
        @endif
    </div>

    <!-- ── IMAGE PREVIEW MODAL OVERLAY ── -->
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md" @click.self="modalOpen = false">
        <div class="relative max-w-sm w-full rounded-2xl bg-slate-900 border border-white/10 p-4 shadow-2xl space-y-3" x-show="modalOpen" x-transition>
            <div class="flex items-center justify-between">
                <h4 class="text-xs sm:text-sm font-bold text-white truncate" x-text="modalName"></h4>
                <button type="button" @click="modalOpen = false" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="w-full aspect-[3/4] rounded-xl overflow-hidden bg-black flex items-center justify-center">
                <img :src="modalImg" class="w-full h-full object-cover" alt="Foto Pratinjau">
            </div>
            <p class="text-[11px] text-slate-400 leading-relaxed" x-text="modalDetails"></p>
        </div>
    </div>

</div>
@endsection
