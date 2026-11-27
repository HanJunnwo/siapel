@extends('layouts.admin')

@section('title', 'Rekap Presensi - Siapel Admin')
@section('page-title', 'Rekapitulasi Presensi')
@section('page-subtitle', 'Laporan dan verifikasi kehadiran seluruh pegawai ASN, pemagang, dan tenaga ahli')

@push('styles')
<style>
.rekap-tab-btn {
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}
.rekap-tab-active {
    background: rgba(6, 182, 212, 0.15) !important;
    border-color: #22d3ee !important;
    color: #67e8f9 !important;
    box-shadow: 0 2px 10px rgba(6, 182, 212, 0.12) !important;
    font-weight: 700 !important;
}
.rekap-tab-inactive {
    background: rgba(255, 255, 255, 0.04) !important;
    border-color: rgba(255, 255, 255, 0.08) !important;
    color: #94a3b8 !important;
    font-weight: 500 !important;
}
.rekap-tab-inactive:hover {
    background: rgba(255, 255, 255, 0.08) !important;
    color: #ffffff !important;
    border-color: rgba(255, 255, 255, 0.15) !important;
}

/* Light mode overrides */
html.light .rekap-tab-active {
    background: #e0f2fe !important;
    border-color: #0284c7 !important;
    color: #0369a1 !important;
    box-shadow: 0 2px 8px rgba(2, 132, 199, 0.15) !important;
}
html.light .rekap-tab-inactive {
    background: #f8fafc !important;
    border-color: #e2e8f0 !important;
    color: #64748b !important;
}
html.light .rekap-tab-inactive:hover {
    background: #f1f5f9 !important;
    color: #0f172a !important;
    border-color: #cbd5e1 !important;
}

@media print {
    aside, header, nav, .no-print {
        display: none !important;
    }
    body, main {
        background: white !important;
        color: black !important;
    }
    table {
        color: black !important;
        border: 1px solid #ddd !important;
    }
    th, td {
        border: 1px solid #ddd !important;
        color: black !important;
    }
}
</style>
@endpush

@section('content')
<div class="space-y-3.5 sm:space-y-5" x-data="{ modalOpen: false, modalImg: '', modalName: '', modalDetails: '' }">

    <!-- Header (Clean, Pure Enterprise Info) -->
    <div class="flex items-center justify-between gap-2 no-print">
        <div class="min-w-0">
            <h2 class="text-xs sm:text-base font-bold text-white truncate">Daftar Rekap Presensi</h2>
            <p class="text-[10px] sm:text-xs text-slate-400 truncate">Total: {{ $counts['total'] }} presensi tercatat</p>
        </div>
    </div>

    <!-- Quick Role Switcher Tabs (Symmetrical 4-Column Equal Grid, No Circle Badges) -->
    @php
        $currentQuery = request()->except(['page', 'tipe_user']);
    @endphp
    <div class="grid grid-cols-4 gap-1.5 sm:gap-2.5 no-print">
        <!-- Semua Peserta Tab -->
        <a href="{{ route('admin.rekap', array_merge($currentQuery, ['tipe_user' => ''])) }}"
           class="rekap-tab-btn py-2 sm:py-2.5 px-1 sm:px-2.5 rounded-xl sm:rounded-2xl border text-center flex items-center justify-center gap-1 sm:gap-1.5 select-none cursor-pointer {{ !request('tipe_user') ? 'rekap-tab-active' : 'rekap-tab-inactive' }}">
            <span class="text-[11px] sm:text-xs md:text-sm font-bold truncate">Semua</span>
            <span class="text-[10px] sm:text-xs md:text-sm font-medium opacity-75 shrink-0">({{ $counts['total'] }})</span>
        </a>

        <!-- Pegawai ASN Tab -->
        <a href="{{ route('admin.rekap', array_merge($currentQuery, ['tipe_user' => 'pegawai'])) }}"
           class="rekap-tab-btn py-2 sm:py-2.5 px-1 sm:px-2.5 rounded-xl sm:rounded-2xl border text-center flex items-center justify-center gap-1 sm:gap-1.5 select-none cursor-pointer {{ request('tipe_user') === 'pegawai' ? 'rekap-tab-active' : 'rekap-tab-inactive' }}">
            <span class="text-[11px] sm:text-xs md:text-sm font-bold truncate">ASN</span>
            <span class="text-[10px] sm:text-xs md:text-sm font-medium opacity-75 shrink-0">({{ $counts['pegawai'] }})</span>
        </a>

        <!-- Pemagang Tab -->
        <a href="{{ route('admin.rekap', array_merge($currentQuery, ['tipe_user' => 'pemagang'])) }}"
           class="rekap-tab-btn py-2 sm:py-2.5 px-1 sm:px-2.5 rounded-xl sm:rounded-2xl border text-center flex items-center justify-center gap-1 sm:gap-1.5 select-none cursor-pointer {{ request('tipe_user') === 'pemagang' ? 'rekap-tab-active' : 'rekap-tab-inactive' }}">
            <span class="text-[11px] sm:text-xs md:text-sm font-bold truncate">Pemagang</span>
            <span class="text-[10px] sm:text-xs md:text-sm font-medium opacity-75 shrink-0">({{ $counts['pemagang'] }})</span>
        </a>

        <!-- Ahli Bidang Tab -->
        <a href="{{ route('admin.rekap', array_merge($currentQuery, ['tipe_user' => 'ahli_bidang'])) }}"
           class="rekap-tab-btn py-2 sm:py-2.5 px-1 sm:px-2.5 rounded-xl sm:rounded-2xl border text-center flex items-center justify-center gap-1 sm:gap-1.5 select-none cursor-pointer {{ request('tipe_user') === 'ahli_bidang' ? 'rekap-tab-active' : 'rekap-tab-inactive' }}">
            <span class="text-[11px] sm:text-xs md:text-sm font-bold truncate">Ahli Bidang</span>
            <span class="text-[10px] sm:text-xs md:text-sm font-medium opacity-75 shrink-0">({{ $counts['ahli_bidang'] }})</span>
        </a>
    </div>

    <!-- Clean, Focused Filter Card (Uncluttered, Single-Purpose) -->
    <div class="rounded-2xl sm:rounded-3xl border border-white/10 p-2.5 sm:p-3.5 no-print shadow-xl" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
        <form method="GET" action="{{ route('admin.rekap') }}" class="space-y-2">
            <input type="hidden" name="tipe_user" value="{{ request('tipe_user') }}">

            <!-- Row 1: Primary Search Bar -->
            <div class="flex gap-2">
                <div class="relative flex-1">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama, NIP / NIM / No. Kontrak, bidang..."
                        class="w-full pl-9 pr-3.5 py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-xs text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all"
                    >
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <button type="submit" class="px-4 py-2 rounded-lg sm:rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-900 font-bold text-xs transition-all shadow-md shadow-cyan-500/15 shrink-0 cursor-pointer">
                    Cari
                </button>
                @if(request()->anyFilled(['tanggal_dari', 'tanggal_sampai', 'jenis', 'search']))
                    <a href="{{ route('admin.rekap', ['tipe_user' => request('tipe_user')]) }}" class="px-2.5 py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-slate-400 hover:text-white text-xs flex items-center justify-center shrink-0" title="Reset Pencarian & Filter">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                @endif
            </div>

            <!-- Row 2: Secondary Quick Filters (Date Range & Activity Type in 3 Compact Cols) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 pt-2 border-t border-white/5 text-xs">
                <!-- Dari Tanggal -->
                <div class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg sm:rounded-xl border border-white/10 bg-white/5">
                    <span class="text-[10px] font-semibold text-slate-400 shrink-0">Dari:</span>
                    <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" onchange="this.form.submit()" class="w-full bg-transparent text-xs text-white border-0 outline-none p-0 focus:ring-0 cursor-pointer [color-scheme:dark]">
                </div>

                <!-- Sampai Tanggal -->
                <div class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg sm:rounded-xl border border-white/10 bg-white/5">
                    <span class="text-[10px] font-semibold text-slate-400 shrink-0">Sampai:</span>
                    <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" onchange="this.form.submit()" class="w-full bg-transparent text-xs text-white border-0 outline-none p-0 focus:ring-0 cursor-pointer [color-scheme:dark]">
                </div>

                <!-- Jenis Presensi -->
                <div class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg sm:rounded-xl border border-white/10 bg-white/5">
                    <span class="text-[10px] font-semibold text-slate-400 shrink-0">Jenis:</span>
                    <select name="jenis" onchange="this.form.submit()" class="w-full bg-transparent text-xs text-white border-0 outline-none p-0 focus:ring-0 cursor-pointer [color-scheme:dark]">
                        <option value="" class="bg-slate-900 text-white">Semua Jenis</option>
                        <option value="apel" class="bg-slate-900 text-white" {{ request('jenis') === 'apel' ? 'selected' : '' }}>Apel Pagi</option>
                        <option value="hari_penting" class="bg-slate-900 text-white" {{ request('jenis') === 'hari_penting' ? 'selected' : '' }}>Hari Penting</option>
                        <option value="harian" class="bg-slate-900 text-white" {{ request('jenis') === 'harian' ? 'selected' : '' }}>Absen Harian</option>
                    </select>
                </div>
            </div>
        </form>
    </div>

    <!-- Data Container (Responsive Dual-view, Zero Sideways Scroll) -->
    <div class="rounded-2xl sm:rounded-3xl border border-white/10 shadow-xl overflow-hidden" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
        @if($attendances->isEmpty())
            <div class="text-center py-12 sm:py-16 text-slate-500">
                <svg class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-2.5 sm:mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p class="text-sm sm:text-base font-semibold text-white">Tidak Ada Data Presensi Ditemukan</p>
                <p class="text-[11px] sm:text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                    @if(request()->anyFilled(['search', 'tanggal_dari', 'tanggal_sampai', 'jenis', 'tipe_user']))
                        Tidak ada catatan presensi yang sesuai dengan filter atau kata kunci pencarian.
                    @else
                        Belum ada riwayat presensi yang tercatat dalam sistem.
                    @endif
                </p>
            </div>
        @else
            <!-- ── MOBILE CARD VIEW (No sideways scroll, 100% full width) ── -->
            <div class="block lg:hidden divide-y divide-white/5">
                @foreach($attendances as $att)
                <div class="p-3 sm:p-4 space-y-2.5 sm:space-y-3">
                    <div class="flex items-start gap-2.5 sm:gap-3">
                        <!-- Selfie / Face Thumbnail -->
                        @if($att->foto_path)
                            <button
                                @click="modalImg = '{{ asset('storage/' . $att->foto_path) }}'; modalName = '{{ addslashes($att->user->name ?? '-') }}'; modalDetails = '{{ $att->user?->isPegawai() ? 'Pegawai ASN' : 'Pemagang' }} • {{ $att->tanggal->format('d/m/Y') }} {{ $att->checked_in_at->format('H:i:s') }} WIB (Radius: {{ number_format($att->jarak_meter, 1) }}m)'; modalOpen = true"
                                class="w-11 h-11 sm:w-14 sm:h-14 rounded-xl sm:rounded-2xl overflow-hidden border {{ $att->user?->isPegawai() ? 'border-indigo-400/40' : 'border-emerald-400/40' }} flex-shrink-0 relative group"
                                title="Foto absensi"
                            >
                                <img src="{{ asset('storage/' . $att->foto_path) }}" class="w-full h-full object-cover" alt="Selfie" onerror="this.style.display='none'">
                            </button>
                        @elseif($att->user?->face_photo_path)
                            <button
                                @click="modalImg = '{{ asset('storage/' . $att->user->face_photo_path) }}'; modalName = '{{ addslashes($att->user->name ?? '-') }} (Foto Terdaftar)'; modalDetails = '{{ $att->user?->isPegawai() ? 'Pegawai ASN' : 'Pemagang' }} • Terdaftar: {{ $att->user->face_registered_at ? $att->user->face_registered_at->format('d/m/Y H:i') : '-' }} WIB'; modalOpen = true"
                                class="w-11 h-11 sm:w-14 sm:h-14 rounded-xl sm:rounded-2xl overflow-hidden border border-cyan-400/40 flex-shrink-0 relative group"
                                title="Foto wajah biometrik terdaftar"
                            >
                                <img src="{{ asset('storage/' . $att->user->face_photo_path) }}" class="w-full h-full object-cover" alt="Foto Wajah" onerror="this.style.display='none'">
                            </button>
                        @else
                            <div class="w-11 h-11 sm:w-14 sm:h-14 rounded-xl sm:rounded-2xl {{ $att->user?->isPegawai() ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' }} flex items-center justify-center font-bold text-xs flex-shrink-0">
                                {{ strtoupper(substr($att->user->name ?? 'U', 0, 1)) }}
                            </div>
                        @endif

                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-1.5">
                                <h3 class="font-bold text-white text-xs sm:text-sm leading-tight truncate flex-1 min-w-0">{{ $att->user->name ?? '-' }}</h3>
                                <!-- Badge Jenis Kegiatan -->
                                @switch($att->jenis)
                                    @case('apel')
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-cyan-400/20 text-cyan-300 border border-cyan-400/30 shrink-0 whitespace-nowrap">Apel</span>
                                        @break
                                    @case('hari_penting')
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-amber-400/20 text-amber-300 border border-amber-400/30 shrink-0 whitespace-nowrap">Hari Penting</span>
                                        @break
                                    @case('harian')
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-blue-400/20 text-blue-300 border border-blue-400/30 shrink-0 whitespace-nowrap">Harian</span>
                                        @break
                                @endswitch
                            </div>

                            <!-- Pembeda Peran Tegas: ASN vs Pemagang vs Ahli Bidang (Strict single line, never wraps) -->
                            <div class="flex items-center gap-1.5 mt-1 shrink-0 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md text-[9px] font-bold shrink-0 whitespace-nowrap {{ $att->user?->isPegawai() ? 'bg-sky-500/20 text-sky-300 border border-sky-500/30' : ($att->user?->isAhliBidang() ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30') }}">
                                    @if($att->user?->isPegawai())
                                        ASN
                                    @elseif($att->user?->isAhliBidang())
                                        Ahli
                                    @else
                                        Magang
                                    @endif
                                </span>
                                <span class="text-[10px] font-mono font-bold shrink-0 whitespace-nowrap {{ $att->user?->isPegawai() ? 'text-sky-300' : ($att->user?->isAhliBidang() ? 'text-indigo-300' : 'text-slate-300') }}">
                                    @if($att->user?->isPegawai())
                                        NIP: {{ $att->user->nip ?? '-' }}
                                    @elseif($att->user?->isAhliBidang())
                                        Kontrak: {{ $att->user->nomor_kontrak ?? $att->user->nim_nisn ?? '-' }}
                                    @else
                                        NIM: {{ $att->user->nim_nisn ?? '-' }}
                                    @endif
                                </span>
                            </div>

                            <p class="text-[10px] sm:text-[11px] text-slate-400 mt-1 truncate">
                                @if($att->user?->isAhliBidang() && $att->user->posisi_ahli)
                                    <span class="text-indigo-400 font-medium">{{ $att->user->posisi_ahli }} · </span>
                                @elseif($att->user?->isPemagang() && $att->user->asal_sekolah)
                                    {{ $att->user->asal_sekolah }} · 
                                @endif
                                {{ $att->user->bidang ?? 'Dinas Kominfo Sumut' }}
                            </p>
                        </div>
                    </div>

                    <!-- Meta & Actions Bar -->
                    <div class="rounded-xl sm:rounded-2xl p-2 sm:p-2.5 bg-slate-900/60 border border-white/5 flex items-center justify-between text-[11px] sm:text-xs">
                        <div>
                            <span class="text-white font-mono font-bold">{{ $att->checked_in_at->format('H:i:s') }} WIB</span>
                            <span class="text-slate-400 text-[10px] sm:text-[11px] ml-1 sm:ml-1.5 font-mono">({{ $att->tanggal->format('d/m/Y') }})</span>
                            <span class="text-slate-500 text-[10px] sm:text-[11px] ml-1 font-mono">· {{ number_format($att->jarak_meter, 0) }}m</span>
                        </div>
                        <form method="POST" action="{{ route('admin.rekap.delete', $att->id) }}" data-siapel-confirm data-confirm-type="danger" data-confirm-title="Hapus Data Kehadiran" data-confirm-msg="Hapus permanen data kehadiran {{ $att->user->name ?? '' }}? Tindakan ini tidak dapat dibatalkan." data-confirm-ok="Ya, Hapus" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-[11px] sm:text-xs text-rose-400 hover:text-rose-300 font-semibold px-2 py-0.5 rounded-lg hover:bg-rose-500/10 transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- ── DESKTOP TABLE VIEW (Full width, no horizontal scroll) ── -->
            <div class="hidden lg:block w-full">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-[11px] uppercase tracking-wider text-slate-400 bg-white/[0.02]">
                            <th class="py-3 px-4">Foto</th>
                            <th class="py-3 px-4">Identitas Peserta</th>
                            <th class="py-3 px-4">Peran & Unit Kerja</th>
                            <th class="py-3 px-4">Jenis Presensi</th>
                            <th class="py-3 px-4">Tanggal & Jam (WIB)</th>
                            <th class="py-3 px-4">Jarak GPS</th>
                            <th class="py-3 px-4 text-center no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-sm">
                        @foreach($attendances as $att)
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <td class="py-3 px-4">
                                @if($att->foto_path)
                                    <button
                                        @click="modalImg = '{{ asset('storage/' . $att->foto_path) }}'; modalName = '{{ addslashes($att->user->name ?? '-') }}'; modalDetails = '{{ $att->user?->isPegawai() ? 'Pegawai ASN' : 'Pemagang' }} • {{ $att->tanggal->format('d/m/Y') }} {{ $att->checked_in_at->format('H:i:s') }} WIB (Radius: {{ number_format($att->jarak_meter, 1) }}m)'; modalOpen = true"
                                        class="w-10 h-10 rounded-xl overflow-hidden border {{ $att->user?->isPegawai() ? 'border-indigo-400/40' : 'border-emerald-400/40' }} hover:scale-105 transition-all block relative group"
                                        title="Klik untuk memperbesar foto absensi"
                                    >
                                        <img src="{{ asset('storage/' . $att->foto_path) }}" class="w-full h-full object-cover" onerror="this.style.display='none'">
                                    </button>
                                @elseif($att->user?->face_photo_path)
                                    <button
                                        @click="modalImg = '{{ asset('storage/' . $att->user->face_photo_path) }}'; modalName = '{{ addslashes($att->user->name ?? '-') }} (Foto Terdaftar)'; modalDetails = '{{ $att->user?->isPegawai() ? 'Pegawai ASN' : 'Pemagang' }} • Terdaftar: {{ $att->user->face_registered_at ? $att->user->face_registered_at->format('d/m/Y H:i') : '-' }} WIB'; modalOpen = true"
                                        class="w-10 h-10 rounded-xl overflow-hidden border border-cyan-400/40 hover:scale-105 transition-all block relative group"
                                        title="Klik untuk melihat foto wajah terdaftar"
                                    >
                                        <img src="{{ asset('storage/' . $att->user->face_photo_path) }}" class="w-full h-full object-cover" onerror="this.style.display='none'">
                                    </button>
                                @else
                                    <div class="w-10 h-10 rounded-xl {{ $att->user?->isPegawai() ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' }} flex items-center justify-center font-bold text-xs">
                                        {{ strtoupper(substr($att->user->name ?? 'U', 0, 1)) }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2.5">
                                    @if($att->user?->face_photo_path)
                                        <div class="w-7 h-7 rounded-lg overflow-hidden border border-cyan-400/30 flex-shrink-0">
                                            <img src="{{ asset('storage/' . $att->user->face_photo_path) }}" class="w-full h-full object-cover" alt="Avatar" onerror="this.style.display='none'">
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-bold text-white text-xs leading-tight">{{ $att->user->name ?? '-' }}</p>
                                        <p class="text-[11px] font-mono {{ $att->user?->isPegawai() ? 'text-sky-300 font-bold' : ($att->user?->isAhliBidang() ? 'text-indigo-300 font-bold' : 'text-slate-400') }}">
                                            @if($att->user?->isPegawai())
                                                NIP: {{ $att->user->nip ?? '-' }}
                                            @elseif($att->user?->isAhliBidang())
                                                Kontrak: {{ $att->user->nomor_kontrak ?? $att->user->nim_nisn ?? '-' }}
                                            @else
                                                NIM: {{ $att->user->nim_nisn ?? '-' }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold {{ $att->user?->isPegawai() ? 'bg-sky-500/20 text-sky-300 border border-sky-500/30' : ($att->user?->isAhliBidang() ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30') }}">
                                    @if($att->user?->isPegawai())
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        Pegawai ASN
                                    @elseif($att->user?->isAhliBidang())
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        Ahli Bidang
                                    @else
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5"/></svg>
                                        Pemagang
                                    @endif
                                </span>
                                <p class="text-[11px] text-slate-300 mt-1 font-medium">{{ $att->user->bidang ?? 'Dinas Kominfo Sumut' }}</p>
                                @if($att->user?->isAhliBidang() && $att->user->posisi_ahli)
                                    <p class="text-[10px] text-indigo-400 truncate max-w-[150px] font-medium">{{ $att->user->posisi_ahli }}</p>
                                @elseif($att->user?->isPemagang() && $att->user->asal_sekolah)
                                    <p class="text-[10px] text-slate-400 truncate max-w-[150px]">{{ $att->user->asal_sekolah }}</p>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                @switch($att->jenis)
                                    @case('apel')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-cyan-400/10 text-cyan-400 border border-cyan-400/20">Apel Pagi</span>
                                        @break
                                    @case('hari_penting')
                                        <div>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-400/10 text-amber-400 border border-amber-400/20">Hari Penting</span>
                                            @if($att->importantDay)
                                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $att->importantDay->nama_acara }}</p>
                                            @endif
                                        </div>
                                        @break
                                    @case('harian')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-400/10 text-blue-400 border border-blue-400/20">Harian</span>
                                        @break
                                @endswitch
                            </td>
                            <td class="py-3 px-4 font-mono text-xs">
                                <div class="text-white font-bold">{{ $att->checked_in_at->format('H:i:s') }} WIB</div>
                                <div class="text-slate-500 text-[11px]">{{ $att->tanggal->format('d/m/Y') }}</div>
                            </td>
                            <td class="py-3 px-4 font-mono text-xs text-slate-300">
                                <div>{{ number_format($att->jarak_meter, 1) }}m</div>
                                <div class="text-[10px] text-emerald-400 font-semibold flex items-center gap-1">
                                    <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span>Valid Geofence</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-center no-print">
                                <form method="POST" action="{{ route('admin.rekap.delete', $att->id) }}" data-siapel-confirm data-confirm-type="danger" data-confirm-title="Hapus Data Kehadiran" data-confirm-msg="Hapus permanen data kehadiran {{ $att->user->name ?? '' }}? Tindakan ini tidak dapat dibatalkan." data-confirm-ok="Ya, Hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-rose-400/10 transition-colors" title="Hapus Presensi">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-white/5 no-print">
                {{ $attendances->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Preview Foto Selfie -->
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md" @click.self="modalOpen = false">
        <div class="rounded-3xl border border-white/10 p-5 max-w-sm w-full space-y-4 shadow-2xl" style="background: rgba(15,23,42,0.95);">
            <div class="flex items-center justify-between pb-2 border-b border-white/10">
                <div>
                    <h3 class="font-bold text-white text-sm" x-text="modalName"></h3>
                    <p class="text-xs text-slate-400 mt-0.5" x-text="modalDetails"></p>
                </div>
                <button @click="modalOpen = false" class="text-slate-400 hover:text-white p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="rounded-2xl overflow-hidden border border-white/10 aspect-[3/4] bg-black">
                <img :src="modalImg" class="w-full h-full object-cover" alt="Preview Foto">
            </div>
        </div>
    </div>

</div>
@endsection
