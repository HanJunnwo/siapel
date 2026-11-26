@extends('layouts.admin')

@section('title', 'Rekap Presensi - Siapel Admin')
@section('page-title', 'Rekapitulasi Presensi')
@section('page-subtitle', 'Laporan dan verifikasi kehadiran seluruh pegawai ASN dan pemagang')

@push('styles')
<style>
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

    <!-- Action & Filter Bar (Fully Responsive) -->
    <div class="rounded-2xl sm:rounded-3xl border border-white/10 p-3.5 sm:p-5 space-y-3 sm:space-y-4 no-print shadow-xl" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3">
            <div>
                <h2 class="text-xs sm:text-base font-bold text-white">Filter & Pencarian Laporan</h2>
                <p class="text-[11px] sm:text-xs text-slate-400">Pilih rentang tanggal, jenis kegiatan, atau cari identitas</p>
            </div>
            <!-- Export & Print Buttons -->
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('admin.rekap.export', request()->query()) }}" data-turbo="false" class="inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-3.5 py-1.5 sm:py-2.5 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-bold text-slate-900 bg-emerald-400 hover:bg-emerald-300 transition-all shadow-lg shadow-emerald-500/10">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Export CSV / Excel
                </a>
                <button onclick="window.print()" class="inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-3.5 py-1.5 sm:py-2.5 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-semibold text-slate-200 border border-white/15 bg-white/5 hover:bg-white/10 transition-all">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Cetak
                </button>
            </div>
        </div>

        <!-- Quick Role Switcher Tabs (Memudahkan Membedakan ASN & Pemagang) -->
        <div class="flex items-center gap-1.5 sm:gap-2 pt-2 border-t border-white/5 flex-wrap">
            <span class="text-[11px] sm:text-xs font-semibold text-slate-400 mr-1 flex items-center gap-1 sm:gap-1.5">
                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                Peran:
            </span>
            @php
                $currentQuery = request()->except(['page', 'tipe_user']);
            @endphp
            <!-- Semua Peserta Tab -->
            <a href="{{ route('admin.rekap', array_merge($currentQuery, ['tipe_user' => ''])) }}"
               class="px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-bold transition-all flex items-center gap-1.5 sm:gap-2 {{ !request('tipe_user') ? 'bg-cyan-400 text-slate-900 shadow-lg shadow-cyan-400/20' : 'bg-white/5 text-slate-300 hover:bg-white/10 border border-white/10' }}">
                <span>Semua Peserta</span>
                <span class="px-1.5 py-0.5 rounded-md text-[9px] sm:text-[10px] {{ !request('tipe_user') ? 'bg-slate-900/20 text-slate-900 font-black' : 'bg-white/10 text-slate-300' }}">{{ $counts['total'] }}</span>
            </a>

            <!-- Pegawai ASN Tab -->
            <a href="{{ route('admin.rekap', array_merge($currentQuery, ['tipe_user' => 'pegawai'])) }}"
               class="px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-bold transition-all flex items-center gap-1.5 sm:gap-2 {{ request('tipe_user') === 'pegawai' ? 'bg-indigo-500 text-white shadow-lg shadow-indigo-500/25 ring-2 ring-indigo-400/50' : 'bg-indigo-500/10 text-indigo-300 hover:bg-indigo-500/20 border border-indigo-500/20' }}">
                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                <span>Pegawai ASN</span>
                <span class="px-1.5 py-0.5 rounded-md text-[9px] sm:text-[10px] {{ request('tipe_user') === 'pegawai' ? 'bg-white/20 text-white font-black' : 'bg-indigo-500/20 text-indigo-300' }}">{{ $counts['pegawai'] }}</span>
            </a>

            <!-- Pemagang Tab -->
            <a href="{{ route('admin.rekap', array_merge($currentQuery, ['tipe_user' => 'pemagang'])) }}"
               class="px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-bold transition-all flex items-center gap-1.5 sm:gap-2 {{ request('tipe_user') === 'pemagang' ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-500/25 ring-2 ring-emerald-400/50' : 'bg-emerald-500/10 text-emerald-300 hover:bg-emerald-500/20 border border-emerald-500/20' }}">
                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5"/></svg>
                <span>Pemagang</span>
                <span class="px-1.5 py-0.5 rounded-md text-[9px] sm:text-[10px] {{ request('tipe_user') === 'pemagang' ? 'bg-white/20 text-white font-black' : 'bg-emerald-500/20 text-emerald-300' }}">{{ $counts['pemagang'] }}</span>
            </a>
        </div>

        <!-- Filter Form Grid (Wraps seamlessly on mobile) -->
        <form method="GET" action="{{ route('admin.rekap') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2 sm:gap-3 pt-2 border-t border-white/5">
            <div>
                <label class="block text-[10px] sm:text-[11px] font-semibold text-slate-400 mb-1">Dari Tanggal</label>
                <div class="auth-date-wrapper relative flex items-center justify-between px-2.5 py-1.5 sm:px-3 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 cursor-pointer" onclick="try{ this.querySelector('input').showPicker(); }catch(e){ this.querySelector('input').focus(); }">
                    <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" class="auth-date-input w-full bg-transparent text-xs text-white border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 cursor-pointer">
                    <div class="auth-date-icon pointer-events-none ml-1 flex-shrink-0 text-cyan-400">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-[10px] sm:text-[11px] font-semibold text-slate-400 mb-1">Sampai Tanggal</label>
                <div class="auth-date-wrapper relative flex items-center justify-between px-2.5 py-1.5 sm:px-3 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 cursor-pointer" onclick="try{ this.querySelector('input').showPicker(); }catch(e){ this.querySelector('input').focus(); }">
                    <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" class="auth-date-input w-full bg-transparent text-xs text-white border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 cursor-pointer">
                    <div class="auth-date-icon pointer-events-none ml-1 flex-shrink-0 text-cyan-400">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-[10px] sm:text-[11px] font-semibold text-slate-400 mb-1">Jenis Absen</label>
                <select name="jenis" class="w-full px-2.5 py-1.5 sm:px-3 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all">
                    <option value="">Semua Jenis</option>
                    <option value="apel" {{ request('jenis') === 'apel' ? 'selected' : '' }}>Apel Senin</option>
                    <option value="hari_penting" {{ request('jenis') === 'hari_penting' ? 'selected' : '' }}>Hari Penting</option>
                    <option value="harian" {{ request('jenis') === 'harian' ? 'selected' : '' }}>Absen Harian</option>
                </select>
            </div>

            <div>
                <label class="block text-[10px] sm:text-[11px] font-semibold text-slate-400 mb-1">Tipe Peserta</label>
                <select name="tipe_user" class="w-full px-2.5 py-1.5 sm:px-3 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all">
                    <option value="">Semua Peserta</option>
                    <option value="pegawai" {{ request('tipe_user') === 'pegawai' ? 'selected' : '' }}>Pegawai ASN</option>
                    <option value="pemagang" {{ request('tipe_user') === 'pemagang' ? 'selected' : '' }}>Pemagang</option>
                </select>
            </div>

            <div>
                <label class="block text-[10px] sm:text-[11px] font-semibold text-slate-400 mb-1">Cari Nama / NIP / NIM</label>
                <div class="flex gap-1.5 sm:gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Kata kunci..." class="w-full px-2.5 py-1.5 sm:px-3 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-xs text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all">
                    <button type="submit" class="px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg sm:rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-900 font-bold text-xs transition-all flex-shrink-0">
                        Cari
                    </button>
                    @if(request()->anyFilled(['tanggal_dari', 'tanggal_sampai', 'jenis', 'tipe_user', 'search']))
                        <a href="{{ route('admin.rekap') }}" class="px-2 sm:px-2.5 py-1.5 sm:py-2 rounded-lg sm:rounded-xl border border-white/15 bg-white/5 text-slate-400 hover:text-white text-xs flex items-center justify-center" title="Reset Filter">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Data Container (Responsive Dual-view, Zero Sideways Scroll) -->
    <div class="rounded-2xl sm:rounded-3xl border border-white/10 shadow-xl overflow-hidden" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
        @if($attendances->isEmpty())
            <div class="text-center py-12 sm:py-16 text-slate-500">
                <svg class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-2.5 sm:mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p class="text-sm sm:text-base font-semibold text-white">Tidak Ada Data Ditemukan</p>
                <p class="text-[11px] sm:text-xs text-slate-400 mt-1">Coba sesuaikan filter atau rentang tanggal pencarian Anda.</p>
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
                            <div class="flex items-center justify-between gap-1.5 sm:gap-2">
                                <h3 class="font-bold text-white text-xs sm:text-sm leading-tight truncate">{{ $att->user->name ?? '-' }}</h3>
                                <!-- Badge Jenis Kegiatan -->
                                @switch($att->jenis)
                                    @case('apel')
                                        <span class="inline-flex items-center px-1.5 sm:px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-bold bg-cyan-400/20 text-cyan-300 border border-cyan-400/30 flex-shrink-0">Apel</span>
                                        @break
                                    @case('hari_penting')
                                        <span class="inline-flex items-center px-1.5 sm:px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-bold bg-amber-400/20 text-amber-300 border border-amber-400/30 flex-shrink-0">Hari Penting</span>
                                        @break
                                    @case('harian')
                                        <span class="inline-flex items-center px-1.5 sm:px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-bold bg-blue-400/20 text-blue-300 border border-blue-400/30 flex-shrink-0">Harian</span>
                                        @break
                                @endswitch
                            </div>

                            <!-- Pembeda Peran Tegas: ASN vs Pemagang -->
                            <div class="flex items-center gap-1.5 mt-1 flex-wrap">
                                <span class="inline-flex items-center gap-1 px-1.5 sm:px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-bold {{ $att->user?->isPegawai() ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' }}">
                                    @if($att->user?->isPegawai())
                                        <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        Pegawai ASN
                                    @else
                                        <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5"/></svg>
                                        Pemagang
                                    @endif
                                </span>
                                <span class="text-[11px] sm:text-xs font-mono font-bold {{ $att->user?->isPegawai() ? 'text-cyan-300' : 'text-slate-300' }}">
                                    {{ $att->user?->isPegawai() ? 'NIP: ' . ($att->user->nip ?? '-') : 'NIM: ' . ($att->user->nim_nisn ?? '-') }}
                                </span>
                            </div>

                            <p class="text-[10px] sm:text-[11px] text-slate-400 mt-1 truncate">
                                {{ $att->user?->isPemagang() && $att->user->asal_sekolah ? $att->user->asal_sekolah . ' · ' : '' }}{{ $att->user->bidang ?? 'Dinas Kominfo Sumut' }}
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
                                        <p class="text-[11px] font-mono {{ $att->user?->isPegawai() ? 'text-cyan-300 font-bold' : 'text-slate-400' }}">
                                            {{ $att->user?->isPegawai() ? 'NIP: ' . ($att->user->nip ?? '-') : 'NIM: ' . ($att->user->nim_nisn ?? '-') }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold {{ $att->user?->isPegawai() ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' }}">
                                    @if($att->user?->isPegawai())
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        Pegawai ASN
                                    @else
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5"/></svg>
                                        Pemagang
                                    @endif
                                </span>
                                <p class="text-[11px] text-slate-300 mt-1 font-medium">{{ $att->user->bidang ?? 'Dinas Kominfo Sumut' }}</p>
                                @if($att->user?->isPemagang() && $att->user->asal_sekolah)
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
