@extends('layouts.admin')

@section('title', 'Rekap Presensi - Siapel Admin')
@section('page-title', 'Rekapitulasi Presensi')
@section('page-subtitle', 'Pusat monitoring presensi apel rutin, kehadiran harian, dan agenda upacara kedinasan')

@push('styles')
<style>
/* Status Pill Buttons in Detail Views */
.rekap-status-btn {
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}
.rekap-status-active-all {
    background: #0284c7 !important;
    border-color: #0284c7 !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    box-shadow: 0 2px 10px rgba(2, 132, 199, 0.25) !important;
}
.rekap-status-active-hadir {
    background: #10b981 !important;
    border-color: #10b981 !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    box-shadow: 0 2px 10px rgba(16, 185, 129, 0.25) !important;
}
.rekap-status-active-belum {
    background: #f43f5e !important;
    border-color: #f43f5e !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    box-shadow: 0 2px 10px rgba(244, 63, 94, 0.25) !important;
}
.rekap-status-inactive {
    background: rgba(255, 255, 255, 0.04) !important;
    border-color: rgba(255, 255, 255, 0.08) !important;
    color: #94a3b8 !important;
    font-weight: 600 !important;
}
.rekap-status-inactive:hover {
    background: rgba(255, 255, 255, 0.08) !important;
    color: #ffffff !important;
}

/* ── Rekap Action Button (100% Identical in Dark & Light Mode) ── */
.rekap-action-btn {
    background-color: #22d3ee !important; /* cyan-400 */
    color: #0f172a !important;            /* slate-900 */
    box-shadow: 0 4px 14px rgba(6, 182, 212, 0.25) !important;
    border: none !important;
}
.rekap-action-btn:hover {
    background-color: #67e8f9 !important; /* cyan-300 */
    color: #0f172a !important;
}
.rekap-action-btn svg,
.rekap-action-btn span {
    color: #0f172a !important;
}

/* Light Mode Overrides for Action Button */
html.light .rekap-action-btn,
html.light a.rekap-action-btn {
    background-color: #0284c7 !important; /* sky-600 */
    color: #ffffff !important;
    box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25) !important;
    border: none !important;
}
html.light .rekap-action-btn:hover,
html.light a.rekap-action-btn:hover {
    background-color: #0369a1 !important; /* sky-700 */
    color: #ffffff !important;
}
html.light .rekap-action-btn span,
html.light .rekap-action-btn svg,
html.light a.rekap-action-btn span,
html.light a.rekap-action-btn svg {
    color: #ffffff !important;
}

/* ── Badge Coming (Green) ── */
.badge-coming {
    background-color: rgba(16, 185, 129, 0.15) !important;
    border: 1px solid rgba(16, 185, 129, 0.35) !important;
    color: #34d399 !important;
}
html.light .badge-coming {
    background-color: #ecfdf5 !important;
    border-color: #a7f3d0 !important;
    color: #059669 !important;
}

/* ── Badge Has Passed (Red) ── */
.badge-passed {
    background-color: rgba(244, 63, 94, 0.15) !important;
    border: 1px solid rgba(244, 63, 94, 0.35) !important;
    color: #fb7185 !important;
}
html.light .badge-passed {
    background-color: #fff1f2 !important;
    border-color: #fecdd3 !important;
    color: #e11d48 !important;
}

/* Light Mode Overrides for Cards & Inputs */
html.light [style*="background: rgba(15,23,42"],
html.light [style*="background:rgba(15,23,42"],
html.light .rekap-card-box {
    background: #ffffff !important;
    border-color: #e2e8f0 !important;
    box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.02) !important;
}
html.light .bg-slate-900\/60,
html.light .bg-slate-900\/80 {
    background-color: #f8fafc !important;
    border-color: #e2e8f0 !important;
}
html.light select,
html.light input[type="date"],
html.light input[type="text"] {
    background-color: #ffffff !important;
    border-color: #cbd5e1 !important;
    color: #0f172a !important;
    color-scheme: light !important;
}
html.light .rekap-status-inactive {
    background: #f8fafc !important;
    border-color: #e2e8f0 !important;
    color: #64748b !important;
}
html.light .rekap-status-inactive:hover {
    background: #f1f5f9 !important;
    color: #0f172a !important;
}
</style>
@endpush

@section('content')
<div class="space-y-3.5 sm:space-y-5" x-data="{
    modalOpen: false,
    modalImg: '',
    modalName: '',
    modalDetails: ''
}">

    {{-- ════════════════════════════════════════════════════════════════════ --}}
    {{-- CASE 1: OVERVIEW DAFTAR KARTU SESI REKAP (KETIKA TANPA ?sesi=...)     --}}
    {{-- ════════════════════════════════════════════════════════════════════ --}}
    @if(!$sesi)
        <!-- Header Overview -->
        <div class="flex items-center justify-between gap-2 no-print">
            <div class="min-w-0">
                <h2 class="text-xs sm:text-base font-bold text-white truncate">Rekapitulasi Presensi</h2>
                <p class="text-[10px] sm:text-xs text-slate-400 truncate">Pusat monitoring presensi apel, kehadiran harian, dan agenda upacara</p>
            </div>
        </div>

        <!-- Filter Pencarian Agenda Acara -->
        <div class="rounded-xl sm:rounded-2xl border border-white/10 p-2 sm:p-3 no-print shadow-xl" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <form method="GET" action="{{ route('admin.rekap') }}" class="flex gap-1.5 sm:gap-2">
                <div class="relative flex-1">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari agenda upacara atau hari penting..."
                           class="w-full pl-7 sm:pl-8 pr-2.5 sm:pr-3 py-1.5 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-[11px] sm:text-xs text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400 transition">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2 sm:left-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <button type="submit" class="px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg sm:rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-900 font-bold text-[11px] sm:text-xs transition shadow-sm shadow-cyan-500/20 shrink-0">
                    Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.rekap') }}" class="px-2 sm:px-2.5 py-1.5 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-slate-400 hover:text-white text-xs flex items-center justify-center shrink-0" title="Reset">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                @endif
            </form>
        </div>

        <!-- ── 3 KARTU UTAMA PALING ATAS (APEL, HARIAN, HARI PENTING TERDEKAT) ─ -->
        <div class="space-y-3 sm:space-y-4">

            <!-- ── CARD 1: APEL PAGI GABUNGAN ────────────────────────────────── -->
            <div class="rounded-2xl sm:rounded-3xl border border-white/10 p-3.5 sm:p-5 shadow-xl relative overflow-hidden transition hover:border-white/20" style="background: rgba(15,23,42,0.65); backdrop-filter: blur(24px);">
                <div class="pb-2.5 sm:pb-3 border-b border-white/10">
                    <h3 class="font-bold text-white text-xs sm:text-base leading-tight truncate">Apel Pagi Gabungan</h3>
                    <p class="text-[10px] sm:text-xs text-slate-400 mt-1 line-clamp-2">Apel rutin kedinasan awal pekan untuk ASN, Pemagang, dan Tenaga Ahli Dinas Kominfo Provsu.</p>
                </div>

                <!-- Meta Details (Bersih: Jadwal & Jam Presensi) -->
                <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-slate-900/60 border border-white/5 space-y-1.5 text-[10px] sm:text-xs my-2.5 sm:my-3">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Jadwal Rutin:</span>
                        <span class="text-white font-medium">Setiap Hari Senin (Awal Pekan)</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Jam Presensi:</span>
                        <span class="text-cyan-400 font-mono font-semibold">07:30 – 08:30 WIB</span>
                    </div>
                </div>

                <!-- Action Button: Buka Presensi Apel -->
                <a href="{{ route('admin.rekap', ['sesi' => 'apel']) }}" class="rekap-action-btn w-full py-2 sm:py-2.5 px-3 rounded-xl text-xs sm:text-sm font-bold flex items-center justify-center gap-1.5 active:scale-[0.99] transition-all">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span>Buka Presensi Apel</span>
                </a>
            </div>

            <!-- ── CARD 2: PRESENSI MASUK HARIAN ─────────────────────────────── -->
            <div class="rounded-2xl sm:rounded-3xl border border-white/10 p-3.5 sm:p-5 shadow-xl relative overflow-hidden transition hover:border-white/20" style="background: rgba(15,23,42,0.65); backdrop-filter: blur(24px);">
                <div class="pb-2.5 sm:pb-3 border-b border-white/10">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-bold text-white text-xs sm:text-base leading-tight truncate">Presensi Masuk Harian</h3>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-bold bg-cyan-500/10 text-cyan-300 border border-cyan-500/30 shrink-0">
                            Khusus Pemagang
                        </span>
                    </div>
                    <p class="text-[10px] sm:text-xs text-slate-400 mt-1 line-clamp-2">Presensi harian kerja dinas (Senin–Jumat) khusus peserta magang Dinas Kominfo Provsu.</p>
                </div>

                <!-- Meta Details (Bersih: Jadwal & Jam Presensi) -->
                <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-slate-900/60 border border-white/5 space-y-1.5 text-[10px] sm:text-xs my-2.5 sm:my-3">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Jadwal Harian:</span>
                        <span class="text-white font-medium">Senin s/d Jumat (Hari Kerja Dinas)</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Jam Presensi:</span>
                        <span class="text-cyan-400 font-mono font-semibold">{{ $jamHarianMulai ?? '08:00' }} – {{ $jamHarianSelesai ?? '09:00' }} WIB</span>
                    </div>
                </div>

                <!-- Action Button: Buka Presensi Harian -->
                <a href="{{ route('admin.rekap', ['sesi' => 'harian']) }}" class="rekap-action-btn w-full py-2 sm:py-2.5 px-3 rounded-xl text-xs sm:text-sm font-bold flex items-center justify-center gap-1.5 active:scale-[0.99] transition-all">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span>Buka Presensi Harian</span>
                </a>
            </div>

            <!-- ── CARD 2B: PRESENSI KELUAR HARIAN ────────────────────────────── -->
            <div class="rounded-2xl sm:rounded-3xl border border-white/10 p-3.5 sm:p-5 shadow-xl relative overflow-hidden transition hover:border-white/20" style="background: rgba(15,23,42,0.65); backdrop-filter: blur(24px);">
                <div class="pb-2.5 sm:pb-3 border-b border-white/10">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-bold text-white text-xs sm:text-base leading-tight truncate">Presensi Keluar Harian</h3>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-bold bg-cyan-500/10 text-cyan-300 border border-cyan-500/30 shrink-0">
                            Khusus Pemagang
                        </span>
                    </div>
                    <p class="text-[10px] sm:text-xs text-slate-400 mt-1 line-clamp-2">Presensi keluar harian kerja dinas (Senin–Jumat) khusus peserta magang Dinas Kominfo Provsu.</p>
                </div>

                <!-- Meta Details (Bersih: Jadwal & Jam Presensi) -->
                <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-slate-900/60 border border-white/5 space-y-1.5 text-[10px] sm:text-xs my-2.5 sm:my-3">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Jadwal Harian:</span>
                        <span class="text-white font-medium">Senin s/d Jumat (Hari Kerja Dinas)</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Jam Presensi:</span>
                        <span class="text-cyan-400 font-mono font-semibold">{{ $jamKeluarMulai ?? '16:00' }} – {{ $jamKeluarSelesai ?? '17:30' }} WIB</span>
                    </div>
                </div>

                <!-- Action Button: Buka Presensi Keluar Harian -->
                <a href="{{ route('admin.rekap', ['sesi' => 'harian_keluar']) }}" class="rekap-action-btn w-full py-2 sm:py-2.5 px-3 rounded-xl text-xs sm:text-sm font-bold flex items-center justify-center gap-1.5 active:scale-[0.99] transition-all">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span>Buka Presensi Keluar Harian</span>
                </a>
            </div>

            <!-- ── CARD 3: HARI PENTING MENDATANG PALING DEKAT ───────────────── -->
            @if($nextEvent)
            <div class="rounded-2xl sm:rounded-3xl border border-white/10 p-3.5 sm:p-5 shadow-xl relative overflow-hidden transition hover:border-white/20" style="background: rgba(15,23,42,0.65); backdrop-filter: blur(24px);">
                <div class="flex items-start justify-between gap-2 pb-2.5 sm:pb-3 border-b border-white/10">
                    <div class="min-w-0 flex-1">
                        <h3 class="font-bold text-white text-xs sm:text-base leading-tight truncate">{{ $nextEvent->nama_acara }}</h3>
                        @if($nextEvent->keterangan)
                            <p class="text-[10px] sm:text-xs text-slate-400 mt-1 line-clamp-2">{{ $nextEvent->keterangan }}</p>
                        @endif
                    </div>
                    <!-- Badge Coming Hijau Sesuai Arahan -->
                    <span class="badge-coming inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold shrink-0">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        Coming
                    </span>
                </div>

                <!-- Meta Details (Bersih: Tanggal & Jam Presensi) -->
                <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-slate-900/60 border border-white/5 space-y-1.5 text-[10px] sm:text-xs my-2.5 sm:my-3">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Tanggal Upacara:</span>
                        <span class="text-white font-medium">{{ $nextEvent->tanggal->translatedFormat('l, d F Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Jam Presensi:</span>
                        <span class="text-cyan-400 font-mono font-semibold">{{ substr($nextEvent->jam_mulai, 0, 5) }} – {{ substr($nextEvent->jam_selesai, 0, 5) }} WIB</span>
                    </div>
                </div>

                <!-- Action Button: Buka Presensi Acara -->
                <a href="{{ route('admin.rekap', ['sesi' => 'acara', 'id' => $nextEvent->id]) }}" class="rekap-action-btn w-full py-2 sm:py-2.5 px-3 rounded-xl text-xs sm:text-sm font-bold flex items-center justify-center gap-1.5 active:scale-[0.99] transition-all">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span>Buka Presensi Acara</span>
                </a>
            </div>
            @endif

        </div>

        <!-- ── SECTION BAWAH: REKAP YANG SUDAH LEWAT (HAS PASSED) ───────────── -->
        @if($pastEvents && $pastEvents->isNotEmpty())
        <div class="pt-3 sm:pt-4 space-y-3">
            <div class="flex items-center justify-between gap-2 pb-2 border-b border-white/10">
                <div class="min-w-0">
                    <h3 class="text-xs sm:text-sm font-bold text-white truncate">Rekap Agenda yang Telah Lewat</h3>
                    <p class="text-[10px] sm:text-xs text-slate-400 truncate">Riwayat kehadiran upacara dan hari besar dinas</p>
                </div>
                <span class="px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-bold bg-white/5 text-slate-400 border border-white/10 shrink-0">
                    {{ $pastEvents->count() }} Kegiatan
                </span>
            </div>

            <div class="space-y-3 sm:space-y-3.5">
                @foreach($pastEvents as $pastEvent)
                <div class="rounded-2xl sm:rounded-3xl border border-white/10 p-3.5 sm:p-5 shadow-xl relative overflow-hidden transition hover:border-white/20" style="background: rgba(15,23,42,0.65); backdrop-filter: blur(24px);">
                    <div class="flex items-start justify-between gap-2 pb-2.5 sm:pb-3 border-b border-white/10">
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold text-white text-xs sm:text-base leading-tight truncate">{{ $pastEvent->nama_acara }}</h3>
                            @if($pastEvent->keterangan)
                                <p class="text-[10px] sm:text-xs text-slate-400 mt-1 line-clamp-2">{{ $pastEvent->keterangan }}</p>
                            @endif
                        </div>
                        <!-- Badge Has Passed Merah Sesuai Arahan -->
                        <span class="badge-passed inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold shrink-0">
                            Has Passed
                        </span>
                    </div>

                    <!-- Meta Details (Bersih: Tanggal & Jam Presensi) -->
                    <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-slate-900/60 border border-white/5 space-y-1.5 text-[10px] sm:text-xs my-2.5 sm:my-3">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Tanggal Upacara:</span>
                            <span class="text-white font-medium">{{ $pastEvent->tanggal->translatedFormat('l, d F Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Jam Presensi:</span>
                            <span class="text-cyan-400 font-mono font-semibold">{{ substr($pastEvent->jam_mulai, 0, 5) }} – {{ substr($pastEvent->jam_selesai, 0, 5) }} WIB</span>
                        </div>
                    </div>

                    <!-- Action Button: Buka Presensi Acara -->
                    <a href="{{ route('admin.rekap', ['sesi' => 'acara', 'id' => $pastEvent->id]) }}" class="rekap-action-btn w-full py-2 sm:py-2.5 px-3 rounded-xl text-xs sm:text-sm font-bold flex items-center justify-center gap-1.5 active:scale-[0.99] transition-all">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span>Buka Presensi Acara</span>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- ── SECTION JIKA ADA AGENDA MENDATANG LAINNYA ─────────────────────── -->
        @if(isset($otherUpcoming) && $otherUpcoming->isNotEmpty())
        <div class="pt-3 sm:pt-4 space-y-3">
            <div class="flex items-center justify-between gap-2 pb-2 border-b border-white/10">
                <div class="min-w-0">
                    <h3 class="text-xs sm:text-sm font-bold text-white truncate">Agenda Mendatang Lainnya</h3>
                    <p class="text-[10px] sm:text-xs text-slate-400 truncate">Jadwal upacara & hari penting berikutnya</p>
                </div>
                <span class="px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 shrink-0">
                    {{ $otherUpcoming->count() }} Agenda
                </span>
            </div>

            <div class="space-y-3 sm:space-y-3.5">
                @foreach($otherUpcoming as $otherEv)
                <div class="rounded-2xl sm:rounded-3xl border border-white/10 p-3.5 sm:p-5 shadow-xl relative overflow-hidden transition hover:border-white/20" style="background: rgba(15,23,42,0.65); backdrop-filter: blur(24px);">
                    <div class="flex items-start justify-between gap-2 pb-2.5 sm:pb-3 border-b border-white/10">
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold text-white text-xs sm:text-base leading-tight truncate">{{ $otherEv->nama_acara }}</h3>
                            @if($otherEv->keterangan)
                                <p class="text-[10px] sm:text-xs text-slate-400 mt-1 line-clamp-2">{{ $otherEv->keterangan }}</p>
                            @endif
                        </div>
                        <span class="badge-coming inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold shrink-0">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            Coming
                        </span>
                    </div>

                    <!-- Meta Details -->
                    <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-slate-900/60 border border-white/5 space-y-1.5 text-[10px] sm:text-xs my-2.5 sm:my-3">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Tanggal Upacara:</span>
                            <span class="text-white font-medium">{{ $otherEv->tanggal->translatedFormat('l, d F Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Jam Presensi:</span>
                            <span class="text-cyan-400 font-mono font-semibold">{{ substr($otherEv->jam_mulai, 0, 5) }} – {{ substr($otherEv->jam_selesai, 0, 5) }} WIB</span>
                        </div>
                    </div>

                    <!-- Action Button -->
                    <a href="{{ route('admin.rekap', ['sesi' => 'acara', 'id' => $otherEv->id]) }}" class="rekap-action-btn w-full py-2 sm:py-2.5 px-3 rounded-xl text-xs sm:text-sm font-bold flex items-center justify-center gap-1.5 active:scale-[0.99] transition-all">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span>Buka Presensi Acara</span>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    @endif

    {{-- ════════════════════════════════════════════════════════════════════ --}}
    {{-- CASE 2: DETAIL SESI 1: PRESENSI APEL PAGI GABUNGAN (?sesi=apel)       --}}
    {{-- ════════════════════════════════════════════════════════════════════ --}}
    @if($sesi === 'apel')
        <!-- Hero Header Card with Back Button & Date Selector -->
        <div class="rounded-2xl sm:rounded-3xl border border-white/10 p-3 sm:p-5 shadow-xl relative overflow-hidden" style="background: rgba(15,23,42,0.65); backdrop-filter: blur(24px);">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 pb-2.5 sm:pb-3 border-b border-white/10">
                <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                    <a href="{{ route('admin.rekap') }}" class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 flex items-center justify-center text-slate-300 hover:text-white transition shrink-0" title="Kembali ke Daftar Rekap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                    <div class="min-w-0">
                        <h1 class="text-xs sm:text-base font-bold text-white leading-tight truncate">Presensi Apel Pagi Gabungan</h1>
                    </div>
                </div>

                <!-- Date Dropdown Selector -->
                <form method="GET" action="{{ route('admin.rekap') }}" class="flex items-center gap-1.5 shrink-0 w-full sm:w-auto">
                    <input type="hidden" name="sesi" value="apel">
                    <input type="hidden" name="tipe_user" value="{{ request('tipe_user') }}">
                    <input type="hidden" name="status" value="{{ request('status') }}">
                    <select name="tanggal_apel" onchange="this.form.submit()" class="w-full sm:w-auto px-2.5 py-1.5 rounded-lg sm:rounded-xl border border-white/10 bg-slate-900 text-[10px] sm:text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition [color-scheme:dark]">
                        @foreach($recentApelDates as $rDate)
                            <option value="{{ $rDate }}" {{ $selectedApelDate === $rDate ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::parse($rDate)->translatedFormat('l, d F Y') }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>

            <!-- Date & Time Sub-bar -->
            <div class="flex items-center justify-between text-[10px] sm:text-xs pt-2 text-slate-300 flex-wrap gap-2">
                <span class="inline-flex items-center gap-1.5 text-slate-300">
                    <svg class="w-3.5 h-3.5 text-cyan-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span class="font-medium">{{ \Carbon\Carbon::parse($selectedApelDate)->translatedFormat('l, d F Y') }}</span>
                </span>
                <span class="inline-flex items-center gap-1 font-mono text-cyan-300 font-semibold bg-white/5 px-2 py-0.5 rounded-md border border-white/5">
                    <svg class="w-3.5 h-3.5 text-cyan-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>07:30 – 08:30 WIB</span>
                </span>
            </div>
            <p class="text-[10px] sm:text-xs text-slate-400 mt-1.5 leading-relaxed">Apel gabungan seluruh aparatur sipil, peserta magang, dan tenaga ahli dinas.</p>
        </div>

        <!-- 4 Symmetrical Summary Metric Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3">
            <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-slate-900/60 border border-white/10">
                <span class="text-[10px] sm:text-xs text-slate-400 block font-semibold truncate">Total Target</span>
                <span class="text-sm sm:text-xl font-black text-white mt-0.5 block truncate">{{ $apelStats['totalTarget'] }}</span>
                <span class="text-[9px] sm:text-[10px] text-slate-500 truncate block">Wajib apel</span>
            </div>
            <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-emerald-500/10 border border-emerald-500/20">
                <span class="text-[10px] sm:text-xs text-emerald-400 block font-semibold truncate">Hadir</span>
                <span class="text-sm sm:text-xl font-black text-emerald-300 mt-0.5 block truncate">{{ $apelStats['totalHadir'] }}</span>
                <span class="text-[9px] sm:text-[10px] text-emerald-400/80 truncate block">Presensi tercatat</span>
            </div>
            <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-rose-500/10 border border-rose-500/20">
                <span class="text-[10px] sm:text-xs text-rose-400 block font-semibold truncate">Belum Absen</span>
                <span class="text-sm sm:text-xl font-black text-rose-300 mt-0.5 block truncate">{{ $apelStats['totalBelum'] }}</span>
                <span class="text-[9px] sm:text-[10px] text-rose-400/80 truncate block">Tanpa kehadiran</span>
            </div>
            <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-cyan-500/10 border border-cyan-500/20">
                <span class="text-[10px] sm:text-xs text-cyan-400 block font-semibold truncate">Tingkat Hadir</span>
                <span class="text-sm sm:text-xl font-black text-cyan-300 mt-0.5 block truncate">{{ $apelStats['rate'] }}%</span>
                <span class="text-[9px] sm:text-[10px] text-cyan-400/80 truncate block">Persentase apel</span>
            </div>
        </div>

        <!-- Search & Filter Controls -->
        <div class="rounded-xl sm:rounded-2xl border border-white/10 p-2 sm:p-3.5 no-print shadow-xl space-y-2 sm:space-y-2.5" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <form method="GET" action="{{ route('admin.rekap') }}" class="space-y-2 sm:space-y-0 sm:flex sm:gap-2">
                <input type="hidden" name="sesi" value="apel">
                <input type="hidden" name="tanggal_apel" value="{{ $selectedApelDate }}">
                <input type="hidden" name="status" value="{{ request('status') }}">

                <div class="relative flex-1">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama, NIP, NIM, instansi..."
                           class="w-full pl-7 sm:pl-8 pr-2.5 sm:pr-3 py-1.5 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-[11px] sm:text-xs text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400 transition">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2 sm:left-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>

                <div class="flex gap-1.5 sm:shrink-0">
                    <select name="tipe_user" onchange="this.form.submit()" class="flex-1 sm:w-44 px-2.5 py-1.5 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-slate-900 text-[11px] sm:text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition [color-scheme:dark]">
                        <option value="">Semua Peran</option>
                        <option value="pegawai" {{ request('tipe_user') === 'pegawai' ? 'selected' : '' }}>Pegawai ASN</option>
                        <option value="pemagang" {{ request('tipe_user') === 'pemagang' ? 'selected' : '' }}>Pemagang</option>
                        <option value="ahli_bidang" {{ request('tipe_user') === 'ahli_bidang' ? 'selected' : '' }}>Ahli Bidang</option>
                    </select>
                    <button type="submit" class="px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-lg sm:rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-900 font-bold text-[11px] sm:text-xs transition shadow-sm shadow-cyan-500/20 shrink-0">
                        Cari
                    </button>
                    @if(request()->anyFilled(['search', 'tipe_user', 'status']))
                        <a href="{{ route('admin.rekap', ['sesi' => 'apel', 'tanggal_apel' => $selectedApelDate]) }}" class="px-2 py-1.5 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-slate-400 hover:text-white text-xs flex items-center justify-center shrink-0" title="Reset">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    @endif
                </div>
            </form>

            <!-- Status Pills: Symmetrical 3 Columns -->
            @php
                $apelStatusQuery = request()->except(['page', 'status']);
                $apelExportQuery = [
                    'tanggal_apel' => $selectedApelDate,
                    'tipe_user'    => request('tipe_user'),
                    'status'       => request('status'),
                    'search'       => request('search'),
                ];
            @endphp
            <div class="grid grid-cols-3 gap-1 sm:gap-1.5 pt-1 border-t border-white/5">
                <a href="{{ route('admin.rekap', array_merge($apelStatusQuery, ['status' => ''])) }}"
                   class="rekap-status-btn py-1.5 px-1.5 sm:px-2 rounded-lg border text-center text-[10px] sm:text-xs font-bold transition select-none cursor-pointer truncate {{ !request('status') ? 'rekap-status-active-all' : 'rekap-status-inactive' }}">
                    Semua ({{ $apelStats['totalTarget'] }})
                </a>
                <a href="{{ route('admin.rekap', array_merge($apelStatusQuery, ['status' => 'hadir'])) }}"
                   class="rekap-status-btn py-1.5 px-1.5 sm:px-2 rounded-lg border text-center text-[10px] sm:text-xs font-bold transition select-none cursor-pointer truncate {{ request('status') === 'hadir' ? 'rekap-status-active-hadir' : 'rekap-status-inactive' }}">
                    Hadir ({{ $apelStats['totalHadir'] }})
                </a>
                <a href="{{ route('admin.rekap', array_merge($apelStatusQuery, ['status' => 'belum'])) }}"
                   class="rekap-status-btn py-1.5 px-1.5 sm:px-2 rounded-lg border text-center text-[10px] sm:text-xs font-bold transition select-none cursor-pointer truncate {{ request('status') === 'belum' ? 'rekap-status-active-belum' : 'rekap-status-inactive' }}">
                    Belum ({{ $apelStats['totalBelum'] }})
                </a>
            </div>

            <!-- Export Laporan Hari Ini (CSV, Excel, PDF) -->
            <div class="flex flex-wrap items-center justify-between gap-2 pt-1.5 border-t border-white/5">
                <span class="text-[10px] sm:text-xs text-slate-400 font-medium">Export Laporan ({{ \Carbon\Carbon::parse($selectedApelDate)->translatedFormat('d M Y') }}):</span>
                <div class="flex items-center gap-1.5">
                    <a href="{{ route('admin.rekap.apel.export', array_merge($apelExportQuery, ['format' => 'excel'])) }}"
                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-emerald-500/30 bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-300 text-[10px] sm:text-xs font-semibold transition">
                        Export Laporan CSV/Excel
                    </a>
                    <a href="{{ route('admin.rekap.apel.export', array_merge($apelExportQuery, ['format' => 'pdf'])) }}"
                       target="_blank"
                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-rose-500/30 bg-rose-500/10 hover:bg-rose-500/20 text-rose-300 text-[10px] sm:text-xs font-semibold transition">
                        Export Laporan PDF
                    </a>
                </div>
            </div>
        </div>

        <!-- Participant Cards List -->
        <div class="rounded-2xl sm:rounded-3xl border border-white/10 shadow-xl overflow-hidden" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            @if($apelUsers->isEmpty())
                <div class="text-center py-12 sm:py-16 text-slate-500">
                    <svg class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-2 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <p class="text-sm font-semibold text-white">Tidak Ada Peserta</p>
                    <p class="text-xs text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian atau filter status.</p>
                </div>
            @else
                <div class="divide-y divide-white/5">
                    @foreach($apelUsers as $u)
                    @php
                        $att = $u->attendances->first();
                        $isHadir = !is_null($att);
                    @endphp
                    <div class="p-2.5 sm:p-3.5 flex items-center justify-between gap-2.5 sm:gap-3 hover:bg-white/[0.02] transition">
                        <div class="flex items-center gap-2 sm:gap-3 min-w-0 flex-1">
                            <!-- Foto Wajah / Selfie -->
                            @if($isHadir && $att->foto_path)
                                <button @click="modalImg = '{{ asset('storage/' . $att->foto_path) }}'; modalName = '{{ addslashes($u->name) }}'; modalDetails = 'Hadir Apel • {{ $att->checked_in_at->format('H:i:s') }} WIB'; modalOpen = true"
                                        class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl overflow-hidden border border-emerald-400/40 shrink-0 relative hover:scale-105 transition"
                                        title="Klik untuk perbesar foto">
                                    <img src="{{ asset('storage/' . $att->foto_path) }}" class="w-full h-full object-cover" alt="Selfie" onerror="this.style.display='none'">
                                </button>
                            @elseif($u->face_photo_path)
                                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl overflow-hidden border border-white/10 shrink-0">
                                    <img src="{{ asset('storage/' . $u->face_photo_path) }}" class="w-full h-full object-cover" alt="Foto Profil" onerror="this.style.display='none'">
                                </div>
                            @else
                                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-slate-800 text-slate-400 flex items-center justify-center font-bold text-xs shrink-0 border border-white/10">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                            @endif

                            <div class="min-w-0 flex-1">
                                <h4 class="font-bold text-white text-[11px] sm:text-xs leading-snug truncate">{{ $u->name }}</h4>
                                <div class="flex items-center gap-1 mt-0.5 flex-wrap">
                                    <span class="px-1.5 py-0.2 rounded text-[9px] font-bold shrink-0 {{ $u->isPegawai() ? 'bg-sky-500/20 text-sky-300' : ($u->isAhliBidang() ? 'bg-indigo-500/20 text-indigo-300' : 'bg-emerald-500/20 text-emerald-300') }}">
                                        {{ $u->tipe_user_label }}
                                    </span>
                                    <span class="text-[9px] sm:text-[10px] text-slate-400 font-mono truncate">
                                        @if($u->isPegawai()) NIP: {{ $u->nip ?? '-' }}
                                        @elseif($u->isAhliBidang()) Kontrak: {{ $u->nomor_kontrak ?? '-' }}
                                        @else NIM: {{ $u->nim_nisn ?? '-' }}
                                        @endif
                                    </span>
                                </div>
                                <p class="text-[9px] sm:text-[10px] text-slate-400 mt-0.5 truncate">{{ $u->asal_sekolah ?? $u->bidang ?? '-' }}</p>
                            </div>
                        </div>

                        <!-- Status Badge Kanan (Hadir vs Terlambat vs Belum Absen) -->
                        <div class="text-right shrink-0">
                            @if($isHadir)
                                @php
                                    $apelTutupStr = \App\Models\AppSetting::get('apel_jam_selesai', '08:00');
                                    $isTerlambat = $att->checked_in_at && $att->checked_in_at->format('H:i') > $apelTutupStr;
                                    $menitTerlambat = 0;
                                    if ($isTerlambat) {
                                        $tutupCarbon = \Carbon\Carbon::createFromFormat('H:i', $apelTutupStr, 'Asia/Jakarta')->setDateFrom($att->checked_in_at);
                                        $menitTerlambat = max(1, (int) $tutupCarbon->diffInMinutes($att->checked_in_at));
                                    }
                                @endphp
                                @if($isTerlambat)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[10px] sm:text-xs font-bold bg-amber-400/15 text-amber-300 border border-amber-400/35">
                                        <svg class="w-3 h-3 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>Terlambat {{ $menitTerlambat }} menit</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[10px] sm:text-xs font-bold bg-emerald-400/10 text-emerald-300 border border-emerald-400/30">
                                        <svg class="w-3 h-3 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span>Hadir</span>
                                    </span>
                                @endif
                                <p class="text-[9px] sm:text-[10px] font-mono text-cyan-300 mt-0.5">{{ $att->checked_in_at->format('H:i') }} WIB</p>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[10px] sm:text-xs font-bold bg-rose-400/10 text-rose-300 border border-rose-400/30">
                                    <svg class="w-3 h-3 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    <span>Belum Absen</span>
                                </span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="p-3 sm:p-4 border-t border-white/5">
                    {{ $apelUsers->links() }}
                </div>
            @endif
        </div>
    @endif

    {{-- ════════════════════════════════════════════════════════════════════ --}}
    {{-- CASE 3: DETAIL SESI 2: PRESENSI MASUK / KELUAR HARIAN (?sesi=harian | ?sesi=harian_keluar) --}}
    {{-- ════════════════════════════════════════════════════════════════════ --}}
    @if($sesi === 'harian' || $sesi === 'harian_keluar')
        <!-- Hero Header Card with Back Button (Desain Identik Rekap Apel / Acara) -->
        <div class="rounded-2xl sm:rounded-3xl border border-white/10 p-3.5 sm:p-5 shadow-xl relative overflow-hidden" style="background: rgba(15,23,42,0.65); backdrop-filter: blur(24px);">
            <div class="flex items-center justify-between gap-2 pb-2.5 sm:pb-3 border-b border-white/10">
                <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                    <a href="{{ route('admin.rekap') }}" class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 flex items-center justify-center text-slate-300 hover:text-white transition shrink-0" title="Kembali ke Daftar Rekap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <h1 class="text-xs sm:text-base font-bold text-white leading-tight truncate">{{ $sesi === 'harian_keluar' ? 'Presensi Keluar Harian' : 'Presensi Masuk Harian' }}</h1>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-bold bg-cyan-500/10 text-cyan-300 border border-cyan-500/30 shrink-0">
                                Khusus Pemagang
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Date & Time Sub-bar -->
            <div class="flex items-center justify-between text-[10px] sm:text-xs pt-2.5 text-slate-300 flex-wrap gap-2">
                <span class="inline-flex items-center gap-1.5 text-slate-300">
                    <svg class="w-3.5 h-3.5 text-cyan-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span class="font-medium">{{ $now->translatedFormat('l, d F Y') }}</span>
                    @if($now->isToday())
                        <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-cyan-400/20 text-cyan-300 border border-cyan-400/30">HARI INI</span>
                    @endif
                </span>
                <span class="inline-flex items-center gap-1 font-mono text-cyan-300 font-semibold bg-white/5 px-2 py-0.5 rounded-md border border-white/5">
                    <svg class="w-3.5 h-3.5 text-cyan-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ $sesi === 'harian_keluar' ? ($jamKeluarMulai ?? '16:00') . ' – ' . ($jamKeluarSelesai ?? '17:30') . ' WIB' : ($jamHarianMulai ?? '08:00') . ' – ' . ($jamHarianSelesai ?? '09:00') . ' WIB' }}</span>
                </span>
            </div>
            <p class="text-[10px] sm:text-xs text-slate-400 mt-1.5 leading-relaxed">
                Presensi harian kerja dinas (Senin–Jumat) khusus peserta magang Dinas Komunikasi dan Informatika Provinsi Sumatera Utara.
            </p>
        </div>

        <!-- 4 Symmetrical Summary Metric Cards (Identik Gambar 2) -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3">
            <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-slate-900/60 border border-white/10">
                <span class="text-[10px] sm:text-xs text-slate-400 block font-semibold truncate">Total Target</span>
                <span class="text-sm sm:text-xl font-black text-white mt-0.5 block truncate">{{ $harianStats['totalTarget'] }}</span>
                <span class="text-[9px] sm:text-[10px] text-slate-500 truncate block">Wajib hadir</span>
            </div>
            <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-emerald-500/10 border border-emerald-500/20">
                <span class="text-[10px] sm:text-xs text-emerald-400 block font-semibold truncate">Hadir</span>
                <span class="text-sm sm:text-xl font-black text-emerald-300 mt-0.5 block truncate">{{ $harianStats['totalHadir'] }}</span>
                <span class="text-[9px] sm:text-[10px] text-emerald-400/80 truncate block">Presensi tercatat</span>
            </div>
            <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-rose-500/10 border border-rose-500/20">
                <span class="text-[10px] sm:text-xs text-rose-400 block font-semibold truncate">Belum Absen</span>
                <span class="text-sm sm:text-xl font-black text-rose-300 mt-0.5 block truncate">{{ $harianStats['totalBelum'] }}</span>
                <span class="text-[9px] sm:text-[10px] text-rose-400/80 truncate block">Tanpa kehadiran</span>
            </div>
            <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-cyan-500/10 border border-cyan-500/20">
                <span class="text-[10px] sm:text-xs text-cyan-400 block font-semibold truncate">Tingkat Hadir</span>
                <span class="text-sm sm:text-xl font-black text-cyan-300 mt-0.5 block truncate">{{ $harianStats['rate'] }}%</span>
                <span class="text-[9px] sm:text-[10px] text-cyan-400/80 truncate block">Persentase harian</span>
            </div>
        </div>

        <!-- Search Controls & 3 Status Filter Tabs (Identik Gambar 2) -->
        <div class="rounded-xl sm:rounded-2xl border border-white/10 p-2 sm:p-3.5 no-print shadow-xl space-y-2" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <form method="GET" action="{{ route('admin.rekap') }}" class="space-y-2 sm:space-y-0 sm:flex sm:gap-2">
                <input type="hidden" name="sesi" value="{{ $sesi }}">

                <div class="relative flex-1">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama, NIM, asal kampus/sekolah..."
                           class="w-full pl-7 sm:pl-8 pr-2.5 sm:pr-3 py-1.5 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-[11px] sm:text-xs text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400 transition">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2 sm:left-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>

                <div class="flex gap-1.5 sm:shrink-0">
                    <button type="submit" class="px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-lg sm:rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-900 font-bold text-[11px] sm:text-xs transition shadow-sm shadow-cyan-500/20 shrink-0">
                        Cari
                    </button>
                    @if(request()->anyFilled(['search', 'status']))
                        <a href="{{ route('admin.rekap', ['sesi' => $sesi]) }}" class="px-2 py-1.5 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-slate-400 hover:text-white text-xs flex items-center justify-center shrink-0" title="Reset">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    @endif
                </div>
            </form>

            <!-- Status Pills: Symmetrical 3 Columns -->
            @php $harianStatusQuery = request()->except(['page', 'status']); @endphp
            <div class="grid grid-cols-3 gap-1 sm:gap-1.5 pt-1 border-t border-white/5">
                <a href="{{ route('admin.rekap', array_merge($harianStatusQuery, ['status' => ''])) }}"
                   class="rekap-status-btn py-1.5 px-1.5 sm:px-2 rounded-lg border text-center text-[10px] sm:text-xs font-bold transition select-none cursor-pointer truncate {{ !request('status') ? 'rekap-status-active-all' : 'rekap-status-inactive' }}">
                    Semua ({{ $harianStats['totalTarget'] }})
                </a>
                <a href="{{ route('admin.rekap', array_merge($harianStatusQuery, ['status' => 'hadir'])) }}"
                   class="rekap-status-btn py-1.5 px-1.5 sm:px-2 rounded-lg border text-center text-[10px] sm:text-xs font-bold transition select-none cursor-pointer truncate {{ request('status') === 'hadir' ? 'rekap-status-active-hadir' : 'rekap-status-inactive' }}">
                    Hadir ({{ $harianStats['totalHadir'] }})
                </a>
                <a href="{{ route('admin.rekap', array_merge($harianStatusQuery, ['status' => 'belum'])) }}"
                   class="rekap-status-btn py-1.5 px-1.5 sm:px-2 rounded-lg border text-center text-[10px] sm:text-xs font-bold transition select-none cursor-pointer truncate {{ request('status') === 'belum' ? 'rekap-status-active-belum' : 'rekap-status-inactive' }}">
                    Belum ({{ $harianStats['totalBelum'] }})
                </a>
            </div>
        </div>

        <!-- Pemagang Attendance List for Today -->
        <div class="rounded-2xl sm:rounded-3xl border border-white/10 shadow-xl overflow-hidden" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            @if($harianUsers->isEmpty())
                <div class="text-center py-12 sm:py-16 text-slate-500">
                    <svg class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-2 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <p class="text-sm font-semibold text-white">Tidak Ada Peserta Pemagang</p>
                    <p class="text-xs text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian atau filter status.</p>
                </div>
            @else
                <div class="divide-y divide-white/5">
                    @foreach($harianUsers as $u)
                    @php
                        $att = $u->attendances->first();
                        $isHadir = !is_null($att);
                    @endphp
                    <a href="{{ route('admin.rekap.pemagang-detail', $u->id) }}"
                       class="p-2.5 sm:p-3.5 flex items-center justify-between gap-2.5 sm:gap-3 hover:bg-white/[0.04] transition group block"
                       title="Lihat Log Rincian Magang {{ $u->name }}">
                        <div class="flex items-center gap-2 sm:gap-3 min-w-0 flex-1">
                            <!-- Foto Wajah / Avatar Profil -->
                            @if($isHadir && $att->foto_path)
                                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl overflow-hidden border border-emerald-400/40 shrink-0 relative group-hover:scale-105 group-hover:ring-2 group-hover:ring-cyan-400/50 transition">
                                    <img src="{{ asset('storage/' . $att->foto_path) }}" class="w-full h-full object-cover" alt="Foto Absen" onerror="this.style.display='none'">
                                </div>
                            @elseif($u->face_photo_path)
                                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl overflow-hidden border border-white/10 shrink-0 group-hover:scale-105 group-hover:border-cyan-400/50 transition">
                                    <img src="{{ asset('storage/' . $u->face_photo_path) }}" class="w-full h-full object-cover" alt="Foto Profil" onerror="this.style.display='none'">
                                </div>
                            @else
                                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-slate-800 text-slate-400 flex items-center justify-center font-bold text-xs shrink-0 border border-white/10 group-hover:text-cyan-300 group-hover:border-cyan-400/50 transition">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                            @endif

                            <div class="min-w-0 flex-1">
                                <h4 class="font-bold text-white text-[11px] sm:text-xs leading-snug truncate group-hover:text-cyan-300 group-hover:underline transition-colors">{{ $u->name }}</h4>
                                <div class="flex items-center gap-1 mt-0.5 flex-wrap">
                                    <span class="px-1.5 py-0.2 rounded text-[9px] font-bold shrink-0 bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                        Pemagang
                                    </span>
                                    <span class="text-[9px] sm:text-[10px] text-slate-400 font-mono truncate">
                                        NIM: {{ $u->nim_nisn ?? '-' }}
                                    </span>
                                </div>
                                <p class="text-[9px] sm:text-[10px] text-slate-400 mt-0.5 truncate">{{ $u->asal_sekolah ? $u->asal_sekolah . ' · ' : '' }}{{ $u->bidang ? 'Bidang ' . $u->bidang : 'Dinas Kominfo Sumut' }}</p>
                            </div>
                        </div>

                        <!-- Status Badge Kanan (Hadir vs Belum Absen) -->
                        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                            <div class="text-right">
                                @if($isHadir)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[10px] sm:text-xs font-bold bg-emerald-400/10 text-emerald-300 border border-emerald-400/30">
                                        <svg class="w-3 h-3 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span>Hadir</span>
                                    </span>
                                    <p class="text-[9px] sm:text-[10px] font-mono text-cyan-300 mt-0.5">{{ $att->checked_in_at->format('H:i') }} WIB</p>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[10px] sm:text-xs font-bold bg-rose-400/10 text-rose-300 border border-rose-400/30">
                                        <svg class="w-3 h-3 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        <span>Belum Absen</span>
                                    </span>
                                    <p class="text-[9px] sm:text-[10px] font-mono text-slate-500 mt-0.5">Hari Ini</p>
                                @endif
                            </div>
                            <svg class="w-4 h-4 text-slate-500 group-hover:text-cyan-400 group-hover:translate-x-0.5 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </a>
                    @endforeach
                </div>

                <div class="p-3 sm:p-4 border-t border-white/5">
                    {{ $harianUsers->links() }}
                </div>
            @endif
        </div>
    @endif

    {{-- ════════════════════════════════════════════════════════════════════ --}}
    {{-- CASE 4: DETAIL SESI 3: PRESENSI HARI PENTING / ACARA (?sesi=acara)   --}}
    {{-- ════════════════════════════════════════════════════════════════════ --}}
    @if($sesi === 'acara')
        <!-- Hero Header Card with Back Button -->
        <div class="rounded-2xl sm:rounded-3xl border border-white/10 p-3 sm:p-5 shadow-xl relative overflow-hidden" style="background: rgba(15,23,42,0.65); backdrop-filter: blur(24px);">
            <div class="flex items-center justify-between gap-2 pb-2.5 sm:pb-3 border-b border-white/10">
                <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                    <a href="{{ route('admin.rekap') }}" class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 flex items-center justify-center text-slate-300 hover:text-white transition shrink-0" title="Kembali ke Daftar Rekap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                    <div class="min-w-0">
                        <h1 class="text-xs sm:text-base font-bold text-white leading-tight truncate">{{ $hariPenting->nama_acara }}</h1>
                    </div>
                </div>
            </div>

            <!-- Date & Time Sub-bar -->
            <div class="flex items-center justify-between text-[10px] sm:text-xs pt-2 text-slate-300 flex-wrap gap-2">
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
                <p class="text-[10px] sm:text-xs text-slate-400 mt-1.5 leading-relaxed">{{ $hariPenting->keterangan }}</p>
            @endif
        </div>

        <!-- 4 Symmetrical Summary Metric Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3">
            <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-slate-900/60 border border-white/10">
                <span class="text-[10px] sm:text-xs text-slate-400 block font-semibold truncate">Total Target</span>
                <span class="text-sm sm:text-xl font-black text-white mt-0.5 block truncate">{{ $stats['totalTarget'] }}</span>
                <span class="text-[9px] sm:text-[10px] text-slate-500 truncate block">Wajib hadir</span>
            </div>
            <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-emerald-500/10 border border-emerald-500/20">
                <span class="text-[10px] sm:text-xs text-emerald-400 block font-semibold truncate">Hadir</span>
                <span class="text-sm sm:text-xl font-black text-emerald-300 mt-0.5 block truncate">{{ $stats['totalHadir'] }}</span>
                <span class="text-[9px] sm:text-[10px] text-emerald-400/80 truncate block">Presensi tercatat</span>
            </div>
            <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-rose-500/10 border border-rose-500/20">
                <span class="text-[10px] sm:text-xs text-rose-400 block font-semibold truncate">Belum Absen</span>
                <span class="text-sm sm:text-xl font-black text-rose-300 mt-0.5 block truncate">{{ $stats['totalBelum'] }}</span>
                <span class="text-[9px] sm:text-[10px] text-rose-400/80 truncate block">Tanpa kehadiran</span>
            </div>
            <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-cyan-500/10 border border-cyan-500/20">
                <span class="text-[10px] sm:text-xs text-cyan-400 block font-semibold truncate">Tingkat Hadir</span>
                <span class="text-sm sm:text-xl font-black text-cyan-300 mt-0.5 block truncate">{{ $stats['rate'] }}%</span>
                <span class="text-[9px] sm:text-[10px] text-cyan-400/80 truncate block">Persentase upacara</span>
            </div>
        </div>

        <!-- Search & Filter Controls -->
        <div class="rounded-xl sm:rounded-2xl border border-white/10 p-2 sm:p-3.5 no-print shadow-xl space-y-2 sm:space-y-2.5" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <form method="GET" action="{{ route('admin.rekap') }}" class="space-y-2 sm:space-y-0 sm:flex sm:gap-2">
                <input type="hidden" name="sesi" value="acara">
                <input type="hidden" name="id" value="{{ $hariPenting->id }}">
                <input type="hidden" name="status" value="{{ request('status') }}">

                <div class="relative flex-1">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama, NIP, NIM, instansi..."
                           class="w-full pl-7 sm:pl-8 pr-2.5 sm:pr-3 py-1.5 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-[11px] sm:text-xs text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400 transition">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2 sm:left-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>

                <div class="flex gap-1.5 sm:shrink-0">
                    @if($hariPenting->target_user === 'semua')
                    <select name="tipe_user" onchange="this.form.submit()" class="flex-1 sm:w-44 px-2.5 py-1.5 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-slate-900 text-[11px] sm:text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition [color-scheme:dark]">
                        <option value="">Semua Peran</option>
                        <option value="pegawai" {{ request('tipe_user') === 'pegawai' ? 'selected' : '' }}>Pegawai ASN</option>
                        <option value="pemagang" {{ request('tipe_user') === 'pemagang' ? 'selected' : '' }}>Pemagang</option>
                        <option value="ahli_bidang" {{ request('tipe_user') === 'ahli_bidang' ? 'selected' : '' }}>Ahli Bidang</option>
                    </select>
                    @endif
                    <button type="submit" class="px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-lg sm:rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-900 font-bold text-[11px] sm:text-xs transition shadow-sm shadow-cyan-500/20 shrink-0">
                        Cari
                    </button>
                    @if(request()->anyFilled(['search', 'tipe_user', 'status']))
                        <a href="{{ route('admin.rekap', ['sesi' => 'acara', 'id' => $hariPenting->id]) }}" class="px-2 py-1.5 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-slate-400 hover:text-white text-xs flex items-center justify-center shrink-0" title="Reset">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    @endif
                </div>
            </form>

            <!-- Status Pills: Symmetrical 3 Columns -->
            @php $evStatusQuery = request()->except(['page', 'status']); @endphp
            <div class="grid grid-cols-3 gap-1 sm:gap-1.5 pt-1 border-t border-white/5">
                <a href="{{ route('admin.rekap', array_merge($evStatusQuery, ['status' => ''])) }}"
                   class="rekap-status-btn py-1.5 px-1.5 sm:px-2 rounded-lg border text-center text-[10px] sm:text-xs font-bold transition select-none cursor-pointer truncate {{ !request('status') ? 'rekap-status-active-all' : 'rekap-status-inactive' }}">
                    Semua ({{ $stats['totalTarget'] }})
                </a>
                <a href="{{ route('admin.rekap', array_merge($evStatusQuery, ['status' => 'hadir'])) }}"
                   class="rekap-status-btn py-1.5 px-1.5 sm:px-2 rounded-lg border text-center text-[10px] sm:text-xs font-bold transition select-none cursor-pointer truncate {{ request('status') === 'hadir' ? 'rekap-status-active-hadir' : 'rekap-status-inactive' }}">
                    Hadir ({{ $stats['totalHadir'] }})
                </a>
                <a href="{{ route('admin.rekap', array_merge($evStatusQuery, ['status' => 'belum'])) }}"
                   class="rekap-status-btn py-1.5 px-1.5 sm:px-2 rounded-lg border text-center text-[10px] sm:text-xs font-bold transition select-none cursor-pointer truncate {{ request('status') === 'belum' ? 'rekap-status-active-belum' : 'rekap-status-inactive' }}">
                    Belum ({{ $stats['totalBelum'] }})
                </a>
            </div>
        </div>

        <!-- Participants List -->
        <div class="rounded-2xl sm:rounded-3xl border border-white/10 shadow-xl overflow-hidden" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            @if($users->isEmpty())
                <div class="text-center py-12 sm:py-16 text-slate-500">
                    <svg class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-2 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <p class="text-sm font-semibold text-white">Tidak Ada Peserta</p>
                    <p class="text-xs text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian atau filter status.</p>
                </div>
            @else
                <div class="divide-y divide-white/5">
                    @foreach($users as $u)
                    @php
                        $att = $u->attendances->first();
                        $isHadir = !is_null($att);
                    @endphp
                    <div class="p-2.5 sm:p-3.5 flex items-center justify-between gap-2.5 sm:gap-3 hover:bg-white/[0.02] transition">
                        <div class="flex items-center gap-2 sm:gap-3 min-w-0 flex-1">
                            <!-- Foto Wajah / Selfie -->
                            @if($isHadir && $att->foto_path)
                                <button @click="modalImg = '{{ asset('storage/' . $att->foto_path) }}'; modalName = '{{ addslashes($u->name) }}'; modalDetails = '{{ addslashes($hariPenting->nama_acara) }} • {{ $att->checked_in_at->format('H:i:s') }} WIB'; modalOpen = true"
                                        class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl overflow-hidden border border-emerald-400/40 shrink-0 relative hover:scale-105 transition"
                                        title="Klik untuk perbesar foto">
                                    <img src="{{ asset('storage/' . $att->foto_path) }}" class="w-full h-full object-cover" alt="Selfie" onerror="this.style.display='none'">
                                </button>
                            @elseif($u->face_photo_path)
                                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl overflow-hidden border border-white/10 shrink-0">
                                    <img src="{{ asset('storage/' . $u->face_photo_path) }}" class="w-full h-full object-cover" alt="Foto Profil" onerror="this.style.display='none'">
                                </div>
                            @else
                                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-slate-800 text-slate-400 flex items-center justify-center font-bold text-xs shrink-0 border border-white/10">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                            @endif

                            <div class="min-w-0 flex-1">
                                <h4 class="font-bold text-white text-[11px] sm:text-xs leading-snug truncate">{{ $u->name }}</h4>
                                <div class="flex items-center gap-1 mt-0.5 flex-wrap">
                                    <span class="px-1.5 py-0.2 rounded text-[9px] font-bold shrink-0 {{ $u->isPegawai() ? 'bg-sky-500/20 text-sky-300' : ($u->isAhliBidang() ? 'bg-indigo-500/20 text-indigo-300' : 'bg-emerald-500/20 text-emerald-300') }}">
                                        {{ $u->tipe_user_label }}
                                    </span>
                                    <span class="text-[9px] sm:text-[10px] text-slate-400 font-mono truncate">
                                        @if($u->isPegawai()) NIP: {{ $u->nip ?? '-' }}
                                        @elseif($u->isAhliBidang()) Kontrak: {{ $u->nomor_kontrak ?? '-' }}
                                        @else NIM: {{ $u->nim_nisn ?? '-' }}
                                        @endif
                                    </span>
                                </div>
                                <p class="text-[9px] sm:text-[10px] text-slate-400 mt-0.5 truncate">{{ $u->asal_sekolah ?? $u->bidang ?? '-' }}</p>
                            </div>
                        </div>

                        <!-- Status Badge Kanan (Hadir vs Terlambat vs Belum Absen) -->
                        <div class="text-right shrink-0">
                            @if($isHadir)
                                @php
                                    $apelTutupStr = \App\Models\AppSetting::get('apel_jam_selesai', '08:00');
                                    $isTerlambat = $att->checked_in_at && $att->checked_in_at->format('H:i') > $apelTutupStr;
                                    $menitTerlambat = 0;
                                    if ($isTerlambat) {
                                        $tutupCarbon = \Carbon\Carbon::createFromFormat('H:i', $apelTutupStr, 'Asia/Jakarta')->setDateFrom($att->checked_in_at);
                                        $menitTerlambat = max(1, (int) $tutupCarbon->diffInMinutes($att->checked_in_at));
                                    }
                                @endphp
                                @if($isTerlambat)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[10px] sm:text-xs font-bold bg-amber-400/15 text-amber-300 border border-amber-400/35">
                                        <svg class="w-3 h-3 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>Terlambat {{ $menitTerlambat }} menit</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[10px] sm:text-xs font-bold bg-emerald-400/10 text-emerald-300 border border-emerald-400/30">
                                        <svg class="w-3 h-3 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span>Hadir</span>
                                    </span>
                                @endif
                                <p class="text-[9px] sm:text-[10px] font-mono text-cyan-300 mt-0.5">{{ $att->checked_in_at->format('H:i') }} WIB</p>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[10px] sm:text-xs font-bold bg-rose-400/10 text-rose-300 border border-rose-400/30">
                                    <svg class="w-3 h-3 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    <span>Belum Absen</span>
                                </span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="p-3 sm:p-4 border-t border-white/5">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    @endif

    <!-- ── UNIVERSAL MODAL PREVIEW FOTO SELFIE PRESENSI ─────────────────── -->
    <div
        x-show="modalOpen"
        x-cloak
        @keydown.escape.window="modalOpen = false"
        class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/80 backdrop-blur-sm"
        style="display: none;"
    >
        <div
            @click.away="modalOpen = false"
            class="relative w-full max-w-sm rounded-2xl sm:rounded-3xl border border-white/20 p-3 sm:p-4 shadow-2xl space-y-3"
            style="background: #0f172a;"
        >
            <div class="flex items-center justify-between">
                <div class="min-w-0 pr-2">
                    <h3 class="font-bold text-white text-xs sm:text-sm truncate" x-text="modalName"></h3>
                    <p class="text-[10px] sm:text-xs text-slate-400 truncate" x-text="modalDetails"></p>
                </div>
                <button @click="modalOpen = false" class="p-1 rounded-lg text-slate-400 hover:text-white bg-white/5 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="w-full aspect-square rounded-xl overflow-hidden border border-white/10 bg-slate-950 flex items-center justify-center">
                <img :src="modalImg" class="w-full h-full object-cover" alt="Preview Foto">
            </div>
            <button @click="modalOpen = false" class="w-full py-2 rounded-xl text-xs font-bold text-slate-900 bg-cyan-400 hover:bg-cyan-300 transition">
                Tutup Preview
            </button>
        </div>
    </div>

</div>
@endsection
