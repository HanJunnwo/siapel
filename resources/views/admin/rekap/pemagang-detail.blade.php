@extends('layouts.admin')

@section('title', 'Rincian Presensi Pemagang: ' . $pemagang->name . ' - Siapel Diskominfo')
@section('page-title', 'Rincian Presensi Pemagang')
@section('page-subtitle', 'Monitoring riwayat dan akumulasi absensi masa magang peserta')

@push('styles')
<style>
    .period-card {
        background: #0f172a;
        border: 1px solid #1e293b;
    }
    html.light .period-card {
        background: #ffffff !important;
        border: 1.5px solid #cbd5e1 !important;
        box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.08) !important;
    }

    .badge-sisa-magang {
        background: rgba(16, 185, 129, 0.15);
        color: #34d399;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    html.light .badge-sisa-magang {
        background: #dcfce7 !important;
        color: #15803d !important;
        border: 1px solid #86efac !important;
        font-weight: 700 !important;
    }

    .kpi-card {
        background: #0f172a;
        border: 1px solid #1e293b;
    }
    html.light .kpi-card {
        background: #ffffff !important;
        border: 1.5px solid #cbd5e1 !important;
        box-shadow: 0 4px 12px -2px rgba(15, 23, 42, 0.06) !important;
    }

    .log-row-card {
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(16px);
    }
    html.light .log-row-card {
        background: #ffffff !important;
        border: 1.5px solid #cbd5e1 !important;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04) !important;
    }
    html.light .log-row-card.is-alpa {
        border: 1.5px solid #fca5a5 !important;
        background: #fff8f8 !important;
    }

    .date-box-hadir {
        background: rgba(34, 197, 94, 0.12);
        border: 1px solid rgba(34, 197, 94, 0.35);
        color: #4ade80;
    }
    html.light .date-box-hadir {
        background: #ecfdf5 !important;
        border: 1.5px solid #86efac !important;
        color: #15803d !important;
        font-weight: 800 !important;
    }

    .date-box-alpa {
        background: rgba(239, 68, 68, 0.12);
        border: 1px solid rgba(239, 68, 68, 0.35);
        color: #f87171;
    }
    html.light .date-box-alpa {
        background: #fef2f2 !important;
        border: 1.5px solid #fca5a5 !important;
        color: #b91c1c !important;
        font-weight: 800 !important;
    }

    .date-box-ongoing {
        background: rgba(6, 182, 212, 0.12);
        border: 1px solid rgba(6, 182, 212, 0.35);
        color: #22d3ee;
    }
    html.light .date-box-ongoing {
        background: #f0fdfa !important;
        border: 1.5px solid #67e8f9 !important;
        color: #0e7490 !important;
        font-weight: 800 !important;
    }

    .date-box-neutral {
        background: rgba(100, 116, 139, 0.12);
        border: 1px solid rgba(100, 116, 139, 0.35);
        color: #94a3b8;
    }
    html.light .date-box-neutral {
        background: #f8fafc !important;
        border: 1.5px solid #cbd5e1 !important;
        color: #475569 !important;
        font-weight: 800 !important;
    }

    .badge-session-apel {
        background: rgba(168, 85, 247, 0.15);
        color: #c084fc;
        border: 1px solid rgba(168, 85, 247, 0.3);
    }
    html.light .badge-session-apel {
        background: #f3e8ff !important;
        color: #7e22ce !important;
        border: 1px solid #d8b4fe !important;
        font-weight: 700 !important;
    }

    .badge-session-harian {
        background: rgba(20, 184, 166, 0.15);
        color: #2dd4bf;
        border: 1px solid rgba(20, 184, 166, 0.3);
    }
    html.light .badge-session-harian {
        background: #ccfbf1 !important;
        color: #0f766e !important;
        border: 1px solid #5eead4 !important;
        font-weight: 700 !important;
    }

    .badge-session-hari-penting {
        background: rgba(245, 158, 11, 0.15);
        color: #fbbf24;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }
    html.light .badge-session-hari-penting {
        background: #fef3c7 !important;
        color: #b45309 !important;
        border: 1px solid #fcd34d !important;
        font-weight: 700 !important;
    }

    /* Vibrant numbers in Light Mode */
    html.light .text-white { color: #0f172a !important; }
    html.light .kpi-val-cyan { color: #0284c7 !important; }
    html.light .kpi-val-emerald { color: #16a34a !important; }
    html.light .kpi-val-rose { color: #dc2626 !important; }
    html.light .kpi-val-neutral { color: #0f172a !important; }

    /* ── UNIFIED HEADER BACK BUTTON ──────────────────────────── */
    .header-back-btn {
        background: #0f172a;
        border: 1px solid #1e293b;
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
</style>
@endpush

@section('content')
<div class="space-y-4 sm:space-y-6" x-data="{ modalOpen: false, modalImg: '', modalName: '', modalDetails: '' }">

    <!-- ── 1. NAVIGATION & USER HEADER ─────────────────────────────────── -->
    <div class="flex items-center justify-between pb-3 sm:pb-4 border-b border-slate-800">
        <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
            <a href="{{ route('admin.rekap', ['sesi' => 'harian']) }}"
               class="header-back-btn w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl flex items-center justify-center transition shrink-0"
               title="Kembali ke Rekap Presensi Harian">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            @if($pemagang->face_photo_path)
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl overflow-hidden border border-white/10 shrink-0">
                    <img src="{{ asset('storage/' . $pemagang->face_photo_path) }}" class="w-full h-full object-cover" alt="Foto">
                </div>
            @else
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-slate-800 text-slate-300 flex items-center justify-center font-bold text-sm shrink-0 border border-white/10">
                    {{ strtoupper(substr($pemagang->name, 0, 1)) }}
                </div>
            @endif
            <div class="min-w-0">
                <h1 class="text-sm sm:text-base font-bold text-white leading-tight truncate">{{ $pemagang->name }}</h1>
                <p class="text-[11px] sm:text-xs text-slate-400 mt-0.5 truncate">
                    {{ $pemagang->asal_sekolah ?? $pemagang->instansi_asal ?? 'Universitas / Sekolah Mitra' }}
                </p>
            </div>
        </div>
    </div>

    <!-- ── 2. PERIODE MAGANG CARD (PERSIS GAMBAR 2) ──────────────────────── -->
    <div class="period-card rounded-xl sm:rounded-2xl p-4 sm:p-5 transition-colors">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <!-- Row 1: Label Periode + Sisa Hari Badge -->
                <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                    <span class="text-[10px] sm:text-[11px] font-bold text-cyan-400 uppercase tracking-wider">
                        Periode Magang
                    </span>
                    @if($pemagang->hasContractPeriod())
                        @if($pemagang->isMagangBelumMulai())
                            <span class="text-[10px] sm:text-[11px] px-2.5 py-0.5 rounded-full font-bold bg-amber-500/15 text-amber-300 border border-amber-500/30">
                                Mulai {{ Carbon\Carbon::today('Asia/Jakarta')->diffInDays($pemagang->tanggal_mulai_magang) }} Hari Lagi
                            </span>
                        @elseif($pemagang->isMagangSelesai())
                            <span class="text-[10px] sm:text-[11px] px-2.5 py-0.5 rounded-full font-bold bg-rose-500/15 text-rose-300 border border-rose-500/30">
                                Masa Magang Selesai
                            </span>
                        @elseif($analytics['sisaHariMagang'] !== null)
                            <span class="badge-sisa-magang text-[10px] sm:text-[11px] px-2.5 py-0.5 rounded-full font-bold">
                                Sisa {{ $analytics['sisaHariMagang'] }} Hari Lagi
                            </span>
                        @endif
                    @endif
                </div>

                <!-- Row 2: Rentang Tanggal Besar -->
                <div class="flex items-center gap-1.5 sm:gap-2">
                    <span class="text-lg sm:text-2xl font-black text-white">
                        {{ $analytics['fullStart']->locale('id')->translatedFormat('d M Y') }}
                    </span>
                    <span class="text-sm text-slate-400 font-bold">—</span>
                    <span class="text-lg sm:text-2xl font-black text-white">
                        {{ $analytics['fullEnd']->locale('id')->translatedFormat('d M Y') }}
                    </span>
                </div>

                <!-- Row 3: Subtitle Asal Sekolah & Bidang -->
                <p class="text-[11px] sm:text-xs text-slate-400 mt-1">
                    {{ $pemagang->asal_sekolah ?? 'Universitas / Sekolah Mitra' }}
                    @if($pemagang->bidang)
                        · <span class="text-slate-300 font-medium">Bidang {{ preg_replace('/^bidang\s+/i', '', $pemagang->bidang) }}</span>
                    @endif
                </p>

                <!-- Row 4: Tag Hari Kerja Berjalan -->
                <div class="mt-3">
                    <span class="inline-block text-[10px] sm:text-xs px-2.5 py-1 rounded-lg font-bold bg-slate-800/80 border border-slate-700/80 text-slate-300">
                        {{ $analytics['totalHariKerja'] }} Hari Kerja Berjalan
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- ── 3. 4 KPI METRIC CARDS (PERSIS GAMBAR 2) ─────────────────────── -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3">
        <!-- KPI 1: Tingkat Hadir (%) -->
        <div class="kpi-card rounded-xl sm:rounded-2xl p-3 sm:p-4 flex flex-col justify-between">
            <div>
                <p class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1 sm:mb-2">Tingkat Hadir</p>
                <div class="flex items-baseline gap-1 sm:gap-1.5 flex-wrap">
                    <p class="text-xl sm:text-3xl font-black text-cyan-400 kpi-val-cyan leading-none">
                        {{ $analytics['rate'] }}%
                    </p>
                    @if($pemagang->isMagangBelumMulai())
                        <span class="text-[9px] sm:text-[10px] text-amber-400 font-semibold">(Belum Mulai)</span>
                    @endif
                </div>
            </div>
            <div class="w-full h-1 rounded-full bg-slate-800 overflow-hidden mt-2.5 sm:mt-3" style="background:#1e293b;">
                <div class="h-full rounded-full transition-all duration-300"
                     style="width: {{ min(100, $analytics['rate']) }}%; background: #06b6d4;"></div>
            </div>
        </div>

        <!-- KPI 2: Total Hadir -->
        <div class="kpi-card rounded-xl sm:rounded-2xl p-3 sm:p-4 flex flex-col justify-between">
            <div>
                <p class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1 sm:mb-2">Total Hadir</p>
                <div class="flex items-baseline gap-1">
                    <span class="text-xl sm:text-3xl font-black text-emerald-400 kpi-val-emerald leading-none">
                        {{ $analytics['totalHadir'] }}
                    </span>
                    <span class="text-[11px] sm:text-xs font-semibold text-slate-400">Sesi</span>
                </div>
            </div>
            <p class="text-[9px] sm:text-[10px] text-slate-500 mt-2 sm:mt-3 font-medium">Presensi tercatat</p>
        </div>

        <!-- KPI 3: Tidak Hadir -->
        <div class="kpi-card rounded-xl sm:rounded-2xl p-3 sm:p-4 flex flex-col justify-between">
            <div>
                <p class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1 sm:mb-2">Tidak Hadir</p>
                <div class="flex items-baseline gap-1">
                    <span class="text-xl sm:text-3xl font-black text-rose-400 kpi-val-rose leading-none">
                        {{ $analytics['totalAlpa'] }}
                    </span>
                    <span class="text-[11px] sm:text-xs font-semibold text-slate-400">Sesi</span>
                </div>
            </div>
            <p class="text-[9px] sm:text-[10px] text-slate-500 mt-2 sm:mt-3 font-medium">Tanpa presensi (Alpa)</p>
        </div>

        <!-- KPI 4: Hari Kerja -->
        <div class="kpi-card rounded-xl sm:rounded-2xl p-3 sm:p-4 flex flex-col justify-between">
            <div>
                <p class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1 sm:mb-2">Hari Kerja</p>
                <div class="flex items-baseline gap-1">
                    <span class="text-xl sm:text-3xl font-black text-white kpi-val-neutral leading-none">
                        {{ $analytics['totalHariKerja'] }}
                    </span>
                    <span class="text-[11px] sm:text-xs font-semibold text-slate-400">Hari</span>
                </div>
            </div>
            <p class="text-[9px] sm:text-[10px] text-slate-500 mt-2 sm:mt-3 font-medium">Senin – Jumat</p>
        </div>
    </div>

    <!-- ── 3. FILTER BULAN & HEADER LOG RINCIAN ────────────────────────── -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 pb-1">
        <div>
            <h2 class="text-xs sm:text-sm font-bold text-white uppercase tracking-wider">Log Rincian Presensi Harian</h2>
            <p class="text-[10px] sm:text-[11px] text-slate-400">Daftar kehadiran dan ketidakhadiran harian selama masa magang</p>
        </div>

        <!-- Dropdown Filter Bulan -->
        <form method="GET" action="{{ route('admin.rekap.pemagang-detail', $pemagang->id) }}" class="flex items-center gap-1.5 self-start sm:self-auto">
            <select name="periode" onchange="this.form.submit()"
                    class="px-3 py-1.5 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-slate-900 text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition [color-scheme:dark]">
                <option value="">Seluruh Periode Magang</option>
                @foreach($analytics['filterMonths'] as $fm)
                    <option value="{{ $fm['value'] }}" {{ $selectedPeriode === $fm['value'] ? 'selected' : '' }}>
                        Bulan {{ $fm['label'] }}
                    </option>
                @endforeach
            </select>
            @if($selectedPeriode)
                <a href="{{ route('admin.rekap.pemagang-detail', $pemagang->id) }}"
                   class="px-2.5 py-1.5 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white text-xs font-semibold transition"
                   title="Reset ke Seluruh Periode">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- ── 4. TIMELINE / DAY-BY-DAY ATTENDANCE LOG (PERSIS GAMBAR 3) ───── -->
    <div class="space-y-2.5 sm:space-y-3">
        @forelse($dailyLogs as $item)
        @php
            $isHadir      = ($item['status'] === 'hadir');
            $isLibur      = ($item['status'] === 'libur');
            $isBelumAbsen = ($item['status'] === 'belum_absen');
            $isAlpa       = ($item['status'] === 'tidak_hadir');
            $dateCarbon   = $item['carbon'];
            $firstAtt     = $isHadir ? $item['attendances']->first() : null;
        @endphp

        <div class="log-row-card rounded-xl sm:rounded-2xl p-3 sm:p-4 flex items-center justify-between gap-2.5 sm:gap-3.5 transition {{ $isAlpa ? 'is-alpa' : '' }}">

            <!-- Left: Foto Presensi / Status Box & Information -->
            <div class="flex items-center gap-2.5 sm:gap-3.5 min-w-0 flex-1">
                @if($isHadir)
                    @php
                        $itemPhoto = $firstAtt->foto_path ? asset('storage/' . $firstAtt->foto_path) : ($pemagang->face_photo_path ? asset('storage/' . $pemagang->face_photo_path) : null);
                    @endphp
                    @if($itemPhoto)
                        <button type="button"
                            @click="modalImg = '{{ $itemPhoto }}'; modalName = '{{ addslashes($pemagang->name) }}'; modalDetails = '{{ $dateCarbon->translatedFormat('l, d F Y') }} • {{ \Carbon\Carbon::parse($firstAtt->checked_in_at)->setTimezone('Asia/Jakarta')->format('H:i:s') }} WIB (Jarak: {{ number_format($firstAtt->jarak_meter, 2) }} m)'; modalOpen = true"
                            class="w-12 h-12 rounded-2xl overflow-hidden border border-emerald-400/50 hover:scale-105 transition-all block relative shrink-0 ring-1 ring-emerald-500/20 shadow-md cursor-pointer"
                            title="Klik untuk perbesar foto selfie">
                            <img src="{{ $itemPhoto }}" class="w-full h-full object-cover" alt="Foto">
                        </button>
                    @else
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 border border-emerald-500/40 bg-emerald-950/40 text-emerald-400 shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                    @endif
                @elseif($isLibur)
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 border border-amber-500/40 bg-amber-950/40 text-amber-400 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                @elseif($isBelumAbsen)
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 border border-cyan-500/40 bg-cyan-950/30 text-cyan-400 shadow-sm">
                        <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                @elseif($isTidakAda ?? false)
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 border border-slate-700 bg-slate-900 text-slate-400 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                    </div>
                @else
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 border border-rose-500/40 bg-rose-950/40 text-rose-400 shadow-sm">
                        <svg class="w-6 h-6 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                @endif

                <!-- Middle Content -->
                <div class="min-w-0 flex-1">
                    <!-- Row 1: Tanggal -->
                    <h3 class="text-xs sm:text-sm font-bold text-white leading-tight truncate">
                        {{ $dateCarbon->translatedFormat('l, d F Y') }}
                    </h3>

                    <!-- Row 2: Badge Sesi (Baris Tersendiri) -->
                    @if(!empty($item['session_title']))
                        @php
                            $sessionBadgeStyle = match($item['session_type'] ?? 'default') {
                                'apel'         => 'badge-session-apel',
                                'harian'       => 'badge-session-harian',
                                'hari_penting' => 'badge-session-hari-penting',
                                'libur'        => 'bg-amber-500/15 text-amber-400 border border-amber-500/30',
                                default        => 'bg-slate-800 text-slate-300 border border-slate-700',
                            };
                        @endphp
                        <div class="mt-1">
                            <span class="inline-block text-[10px] sm:text-[11px] font-bold px-2 py-0.5 rounded-md {{ $sessionBadgeStyle }}">
                                {{ $item['session_title'] }}
                            </span>
                        </div>
                    @endif

                    <!-- Row 3: Rincian Presensi / Jam / Status (1 Baris Ringkas & Konsisten) -->
                    @if($isHadir)
                        <div class="mt-1 flex items-center gap-1 sm:gap-1.5 text-[10px] sm:text-[11px] text-slate-300 min-w-0 truncate">
                            <span class="font-semibold text-cyan-400 shrink-0">
                                @switch($firstAtt->jenis)
                                    @case('apel') Apel Pagi @break
                                    @case('harian') Absen Masuk @break
                                    @case('hari_penting') {{ $firstAtt->importantDay?->nama_acara ?? 'Hari Penting' }} @break
                                    @default {{ ucfirst($firstAtt->jenis) }}
                                @endswitch
                            </span>
                            <span class="text-slate-500 shrink-0">&bull;</span>
                            <span class="font-mono font-medium shrink-0">
                                {{ \Carbon\Carbon::parse($firstAtt->checked_in_at)->setTimezone('Asia/Jakarta')->format('H:i') }} WIB
                            </span>
                            @if($firstAtt->jarak_meter)
                                <span class="text-slate-500 shrink-0">&bull;</span>
                                <span class="text-teal-400 font-semibold font-mono truncate">Jarak: {{ number_format($firstAtt->jarak_meter, 2) }} m</span>
                            @endif
                        </div>
                    @elseif($isLibur)
                        <p class="mt-1 text-[10px] sm:text-[11px] text-amber-400 flex items-center gap-1 font-semibold truncate">
                            <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span class="truncate">Libur: {{ $item['holiday_name'] ?? 'Hari Libur Resmi' }}</span>
                        </p>
                    @elseif($isBelumAbsen)
                        <p class="mt-1 text-[10px] sm:text-[11px] text-cyan-400 flex items-center gap-1 font-medium truncate">
                            <svg class="w-3 h-3 flex-shrink-0 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span class="truncate">{{ $item['session_desc'] ?? 'Belum presensi' }}</span>
                        </p>
                    @elseif($isTidakAda ?? false)
                        <p class="mt-1 text-[10px] sm:text-[11px] text-slate-400 flex items-center gap-1 font-medium truncate">
                            <svg class="w-3 h-3 flex-shrink-0 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                            <span class="truncate">{{ $item['session_desc'] ?? 'Tidak ada agenda' }}</span>
                        </p>
                    @else
                        <p class="mt-1 text-[10px] sm:text-[11px] text-rose-400 flex items-center gap-1 font-medium truncate">
                            <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <span class="truncate">{{ $item['session_desc'] ?? 'Tidak ada presensi (Alpa) · Melewati batas waktu' }}</span>
                        </p>
                    @endif
                </div>
            </div>

            <!-- Right: Status Badge (Persis Desain Detail Admin) -->
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @if($isHadir)
                    <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[10px] sm:text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-sm shrink-0">
                        <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Hadir</span>
                    </span>
                @elseif($isLibur)
                    <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[10px] sm:text-xs font-bold bg-amber-500/10 text-amber-300 border border-amber-500/30 shrink-0">
                        Libur
                    </span>
                @elseif($isBelumAbsen)
                    <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[10px] sm:text-xs font-bold bg-cyan-500/10 text-cyan-300 border border-cyan-500/30 shrink-0">
                        Belum
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[10px] sm:text-xs font-bold bg-rose-500/20 text-rose-300 border border-rose-500/40 shadow-sm shrink-0">
                        <svg class="w-3.5 h-3.5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span>Alpa</span>
                    </span>
                @endif
            </div>
        </div>
        @empty
        <div class="rounded-2xl border border-white/10 p-12 text-center text-slate-500">
            <svg class="w-12 h-12 mx-auto mb-2 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <p class="text-sm font-semibold text-white">Tidak Ada Catatan Presensi</p>
            <p class="text-xs text-slate-400 mt-1">Tidak ditemukan hari kerja berjalan pada rentang waktu yang dipilih.</p>
        </div>
        @endforelse
    </div>

    <!-- ── 5. PAGINATION ───────────────────────────────────────────────── -->
    @if($dailyLogs->hasPages())
        <div class="p-3 sm:p-4 rounded-xl sm:rounded-2xl border border-white/10 bg-slate-900/60 shadow-xl">
            {{ $dailyLogs->links() }}
        </div>
    @endif

    <!-- ── 6. UNIVERSAL MODAL PREVIEW FOTO SELFIE PRESENSI ─────────────── -->
    <div
        x-show="modalOpen"
        x-cloak
        @keydown.escape.window="modalOpen = false"
        class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-950/80 backdrop-blur-md"
        style="display: none;"
    >
        <div
            @click.away="modalOpen = false"
            class="relative w-full max-w-sm rounded-2xl sm:rounded-3xl border border-white/20 p-4 shadow-2xl space-y-3"
            style="background: #0f172a;"
        >
            <div class="flex items-center justify-between pb-2 border-b border-white/10">
                <div class="min-w-0 pr-2">
                    <h3 class="font-bold text-white text-xs sm:text-sm truncate" x-text="modalName"></h3>
                    <p class="text-[10px] text-slate-400 truncate mt-0.5" x-text="modalDetails"></p>
                </div>
                <button @click="modalOpen = false" class="w-7 h-7 rounded-lg flex items-center justify-center text-slate-400 hover:text-white bg-white/5 hover:bg-white/10 transition shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="w-full aspect-square rounded-xl overflow-hidden border border-white/10 bg-slate-950 flex items-center justify-center">
                <img :src="modalImg" class="w-full h-full object-cover" alt="Selfie Presensi">
            </div>
            <button @click="modalOpen = false" class="w-full py-2 rounded-xl text-xs font-bold text-slate-900 bg-cyan-400 hover:bg-cyan-300 transition">
                Tutup
            </button>
        </div>
    </div>

</div>
@endsection
