<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Rincian Presensi – SIAPEL Diskominfo Sumut</title>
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
        [x-cloak] { display: none !important; }
        :root {
            --bg: #090d16;
            --card: #0f172a;
            --border: #1e293b;
        }
        body {
            background-color: var(--bg);
            font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
            color: #f3f4f6;
            min-height: 100dvh;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        html.light {
            --bg: #f8fafc;
            --card: #ffffff;
            --border: #cbd5e1;
        }
        html.light body {
            background-color: #f8fafc !important;
            color: #0f172a !important;
        }

        /* ── THEMED CARDS ────────────────────────────────────────── */
        .period-card {
            background: #0f172a;
            border: 1px solid #1e293b;
        }
        html.light .period-card {
            background: #ffffff !important;
            border: 1.5px solid #cbd5e1 !important;
            box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.08) !important;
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
            background: #0f172a;
            border: 1px solid #1e293b;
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

        /* ── VIBRANT CONTRAST IN LIGHT MODE (NOT FADED) ──────────── */
        html.light .text-white { color: #0f172a !important; }
        html.light .text-gray-100 { color: #0f172a !important; }
        html.light .text-gray-200 { color: #1e293b !important; }
        html.light .text-gray-300 { color: #334155 !important; }
        html.light .text-gray-400 { color: #475569 !important; }
        html.light .text-gray-500 { color: #475569 !important; }
        html.light .border-gray-800 { border-color: #cbd5e1 !important; }
        html.light select[name="periode"] {
            background-color: #ffffff !important;
            border-color: #cbd5e1 !important;
            color: #0f172a !important;
        }

        /* Metric numbers vibrant in Light Mode */
        html.light .kpi-val-cyan { color: #0284c7 !important; }
        html.light .kpi-val-emerald { color: #16a34a !important; }
        html.light .kpi-val-rose { color: #dc2626 !important; }
        html.light .kpi-val-neutral { color: #0f172a !important; }
        /* Progress bar track: replace dark bg with light gray */
        html.light .kpi-progress-track { background: #e2e8f0 !important; }
        /* Override inline style on progress track in light mode */
        html.light .kpi-progress-track[style*="background:#1e293b"],
        html.light .kpi-progress-track[style*="background: #1e293b"] {
            background: #e2e8f0 !important;
        }

        /* ── BADGES & DATE BOXES ─────────────────────────────────── */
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

        .badge-status-hadir {
            background: rgba(34, 197, 94, 0.15);
            color: #4ade80;
            border: 1px solid rgba(34, 197, 94, 0.35);
        }
        html.light .badge-status-hadir {
            background: #dcfce7 !important;
            color: #15803d !important;
            border: 1px solid #86efac !important;
            font-weight: 700 !important;
        }

        .badge-status-alpa {
            background: rgba(239, 68, 68, 0.15);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.35);
        }
        html.light .badge-status-alpa {
            background: #fee2e2 !important;
            color: #b91c1c !important;
            border: 1px solid #fca5a5 !important;
            font-weight: 700 !important;
        }

        .badge-status-ongoing {
            background: rgba(6, 182, 212, 0.15);
            color: #22d3ee;
            border: 1px solid rgba(6, 182, 212, 0.35);
        }
        html.light .badge-status-ongoing {
            background: #e0f2fe !important;
            color: #0284c7 !important;
            border: 1px solid #7dd3fc !important;
            font-weight: 700 !important;
        }

        .badge-status-neutral {
            background: rgba(100, 116, 139, 0.15);
            color: #94a3b8;
            border: 1px solid rgba(100, 116, 139, 0.35);
        }
        html.light .badge-status-neutral {
            background: #f1f5f9 !important;
            color: #475569 !important;
            border: 1px solid #cbd5e1 !important;
            font-weight: 700 !important;
        }

        .date-box-hadir {
            background: rgba(34, 197, 94, 0.12);
            border: 1px solid rgba(34, 197, 94, 0.3);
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
            border: 1px solid rgba(239, 68, 68, 0.3);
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
            border: 1px solid rgba(6, 182, 212, 0.3);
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
            border: 1px solid rgba(100, 116, 139, 0.3);
            color: #94a3b8;
        }
        html.light .date-box-neutral {
            background: #f8fafc !important;
            border: 1.5px solid #cbd5e1 !important;
            color: #475569 !important;
            font-weight: 800 !important;
        }

        /* ── STATUS BADGES (RIGHT SIDE) LIGHT MODE ───────────────── */
        /* "Hadir" badge — vibrant green */
        html.light .log-row-card .bg-emerald-500\/20 {
            background: #dcfce7 !important;
            color: #15803d !important;
            border-color: #86efac !important;
        }
        html.light .log-row-card .text-emerald-300 { color: #15803d !important; }
        html.light .log-row-card .text-emerald-400 { color: #16a34a !important; }
        /* "Belum" badge — vibrant blue */
        html.light .log-row-card .bg-cyan-500\/10 {
            background: #e0f2fe !important;
            color: #0369a1 !important;
            border-color: #7dd3fc !important;
        }
        html.light .log-row-card .text-cyan-300 { color: #0369a1 !important; }
        html.light .log-row-card .text-cyan-400 { color: #0284c7 !important; }
        /* "Alpa" badge — vibrant red */
        html.light .log-row-card .bg-rose-500\/20 {
            background: #fee2e2 !important;
            color: #b91c1c !important;
            border-color: #fca5a5 !important;
        }
        html.light .log-row-card .text-rose-300 { color: #b91c1c !important; }
        html.light .log-row-card .text-rose-400 { color: #dc2626 !important; }
        /* "Libur" badge */
        html.light .log-row-card .bg-amber-500\/10 {
            background: #fef3c7 !important;
            color: #b45309 !important;
            border-color: #fcd34d !important;
        }
        html.light .log-row-card .text-amber-300 { color: #b45309 !important; }
        html.light .log-row-card .text-amber-400 { color: #d97706 !important; }
        /* "Tidak Ada Agenda" badge */
        html.light .log-row-card .bg-slate-800 {
            background: #f1f5f9 !important;
            color: #475569 !important;
            border-color: #cbd5e1 !important;
        }
        html.light .log-row-card .text-slate-300 { color: #334155 !important; }
        html.light .log-row-card .text-slate-400 { color: #475569 !important; }
        /* Row content text */
        html.light .log-row-card .text-slate-500 { color: #64748b !important; }

        /* ── STATUS ICON BOXES (LEFT SIDE) LIGHT MODE ────────────── */
        /* Hadir icon box */
        html.light .border-emerald-400\/50 {
            border-color: #86efac !important;
        }
        html.light .bg-emerald-950\/40 {
            background: #f0fdf4 !important;
        }
        /* Alpa icon box */
        html.light .border-rose-500\/40 {
            border-color: #fca5a5 !important;
        }
        html.light .bg-rose-950\/40 {
            background: #fff1f2 !important;
        }
        /* Belum icon box */
        html.light .border-cyan-500\/40 {
            border-color: #7dd3fc !important;
        }
        html.light .bg-cyan-950\/30 {
            background: #f0f9ff !important;
        }
        /* Libur icon box */
        html.light .border-amber-500\/40 {
            border-color: #fcd34d !important;
        }
        html.light .bg-amber-950\/40 {
            background: #fffbeb !important;
        }
        /* Neutral icon box */
        html.light .border-slate-700 { border-color: #cbd5e1 !important; }
        html.light .bg-slate-900 { background: #f8fafc !important; }
        html.light .text-slate-400 { color: #64748b !important; }

        /* Period card indicator tag in light mode */
        html.light .period-card span[style*="#111827"] {
            background: #f1f5f9 !important;
            border-color: #cbd5e1 !important;
            color: #475569 !important;
        }

        /* ── UNIFIED HEADER BACK BUTTON ──────────────────────────── */
        .header-back-btn {
            background: #111827;
            border: 1px solid #1f2937;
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

        /* ── PAGINATION CONTROLS (CRISP IN BOTH MODES) ───────────── */
        .btn-page-action {
            background: #1e293b;
            border: 1px solid #334155;
            color: #ffffff;
            transition: all 0.15s ease;
        }
        .btn-page-action:hover {
            background: #334155;
            color: #38bdf8;
        }
        html.light .btn-page-action {
            background: #ffffff !important;
            border: 1.5px solid #cbd5e1 !important;
            color: #0f172a !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08) !important;
            font-weight: 700 !important;
        }
        html.light .btn-page-action:hover {
            background: #f1f5f9 !important;
            border-color: #94a3b8 !important;
            color: #0284c7 !important;
        }

        .btn-page-disabled {
            background: #0f172a;
            border: 1px solid #1e293b;
            color: #475569;
            cursor: not-allowed;
        }
        html.light .btn-page-disabled {
            background: #f1f5f9 !important;
            border: 1.5px solid #e2e8f0 !important;
            color: #94a3b8 !important;
            cursor: not-allowed;
            font-weight: 600 !important;
        }

        .page-indicator-text {
            color: #cbd5e1;
            font-weight: 700;
        }
        html.light .page-indicator-text {
            color: #0f172a !important;
            font-weight: 800 !important;
        }

        /* ── BOTTOM NAVIGATION ───────────────────────────────────── */
        .bottom-nav {
            background: rgba(13, 17, 23, .95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-top: 1px solid var(--border);
        }
        html.light .bottom-nav {
            background: rgba(255, 255, 255, 0.96) !important;
            border-top: 1.5px solid #cbd5e1 !important;
            box-shadow: 0 -4px 16px rgba(0,0,0,0.04) !important;
        }
        .nav-item {
            display: flex; flex-direction: column; align-items: center; gap: 2px;
            padding: 4px 6px; cursor: pointer; text-decoration: none; transition: color .15s;
        }
        .nav-item span { font-size: .62rem; font-weight: 600; }
        .nav-item svg { width: 1.25rem; height: 1.25rem; }
        html.light .nav-item { color: #64748b !important; }
        html.light .nav-item.active { color: #0284c7 !important; font-weight: 700 !important; }

        .nav-center-btn {
            width: 48px; height: 48px; border-radius: 50%;
            background: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 50%, #14b8a6 100%);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 16px rgba(6, 182, 212, .45), 0 3px 12px rgba(0, 0, 0, .35);
            margin-top: -18px;
            position: relative;
            transition: transform .15s, box-shadow .15s;
        }
        .nav-center-btn svg { width: 1.35rem; height: 1.35rem; }
        .nav-center-btn:active { transform: scale(.93); }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen pb-24 sm:pb-28 lg:pl-64" x-data="{ previewPhoto: null, previewTitle: '' }">
    @include('user.partials.desktop-sidebar')

<div class="max-w-4xl mx-auto px-3.5 sm:px-6 pt-3.5 sm:pt-5">

    <!-- ── 1. HEADER & USER INFO ────────────────────────────────────────── -->
    <div class="flex items-center justify-between pb-3 sm:pb-4 mb-3.5 sm:mb-5 border-b border-gray-800">
        <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
            <a href="{{ route('user.dashboard') }}"
               class="header-back-btn w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl flex items-center justify-center transition flex-shrink-0"
               title="Kembali ke Beranda">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div class="min-w-0">
                <h1 class="text-base sm:text-xl font-bold text-white leading-tight">Rincian Presensi</h1>
                <p class="text-[11px] sm:text-xs text-gray-400 mt-0.5 truncate">
                    {{ $user->name }} · {{ $user->tipe_user_label }}
                </p>
            </div>
        </div>
        <div class="hidden sm:flex items-center gap-2">
            <span class="text-xs px-3 py-1.5 rounded-xl font-semibold"
                  style="background:#0c1f33;color:#38bdf8;border:1px solid #0ea5e940;">
                @if($user->isPegawai())
                    NIP: {{ $user->nip ?? '-' }}
                @elseif($user->isAhliBidang())
                    No. Kontrak: {{ $user->nomor_kontrak ?? $user->nim_nisn ?? '-' }}
                @else
                    NIM: {{ $user->nim_nisn ?? '-' }}
                @endif
            </span>
        </div>
    </div>

    <!-- ── 2. PERIODE MAGANG / KONTRAK / TUGAS ──────────────────────────── -->
    <div class="period-card rounded-xl sm:rounded-2xl p-3 sm:p-5 mb-3.5 sm:mb-5 transition-colors">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-[10px] sm:text-[11px] font-bold text-cyan-500 uppercase tracking-wider">
                        @if($user->isPemagang())
                            Periode Magang
                        @elseif($user->isAhliBidang())
                            Periode Kontrak
                        @else
                            Periode Tugas
                        @endif
                    </span>
                    @if($user->hasContractPeriod())
                        @if($user->isMagangBelumMulai())
                            <span class="text-[10px] sm:text-[11px] px-2 py-0.5 rounded-full font-bold"
                                  style="background:rgba(245,158,11,0.15);color:#fbbf24;border:1px solid rgba(245,158,11,0.3);">
                                Mulai {{ Carbon\Carbon::today('Asia/Jakarta')->diffInDays($user->tanggal_mulai_magang) }} Hari Lagi
                            </span>
                        @elseif($user->isMagangSelesai())
                            <span class="text-[10px] sm:text-[11px] px-2 py-0.5 rounded-full font-bold"
                                  style="background:rgba(239,68,68,0.15);color:#f87171;border:1px solid rgba(239,68,68,0.3);">
                                {{ $user->isAhliBidang() ? 'Masa Kontrak Selesai' : 'Masa Magang Selesai' }}
                            </span>
                        @elseif($analytics['sisaHariMagang'] !== null)
                            <span class="badge-sisa-magang text-[10px] sm:text-[11px] px-2 py-0.5 rounded-full">
                                Sisa {{ $analytics['sisaHariMagang'] }} Hari Lagi
                            </span>
                        @endif
                    @endif
                </div>

                <div class="flex items-center gap-1.5 sm:gap-2">
                    <span class="text-sm sm:text-base md:text-lg font-black text-white">
                        {{ $analytics['fullStart']->locale('id')->translatedFormat('d M Y') }}
                    </span>
                    <span class="text-xs text-gray-400 font-bold">—</span>
                    <span class="text-sm sm:text-base md:text-lg font-black text-white">
                        {{ $analytics['fullEnd']->locale('id')->translatedFormat('d M Y') }}
                    </span>
                </div>

                <p class="text-[11px] sm:text-xs text-gray-400 mt-1">
                    @if($user->isPemagang())
                        {{ $user->asal_sekolah ?? 'Universitas / Sekolah Mitra' }}
                        @if($user->bidang) · <span class="text-gray-300 font-medium">{{ $user->bidang }}</span> @endif
                    @elseif($user->isAhliBidang())
                        Dinas Komunikasi dan Informatika Provinsi Sumatera Utara
                        @if($user->posisi_ahli) · <span class="text-gray-300 font-medium">{{ $user->posisi_ahli }}</span> @endif
                    @else
                        Dinas Komunikasi dan Informatika Provinsi Sumatera Utara
                    @endif
                </p>
            </div>

            <!-- Indicator tag -->
            <div class="self-start sm:self-center">
                <span class="text-[10px] sm:text-xs px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-lg sm:rounded-xl font-bold"
                      style="background:#111827;border:1px solid #1f2937;color:#94a3b8;">
                    {{ $analytics['totalHariKerja'] }} {{ $user->isPemagang() ? 'Hari Kerja Berjalan' : 'Agenda Sesi Berjalan' }}
                </span>
            </div>
        </div>
    </div>

    <!-- ── 3. 4 KPI METRIC CARDS (CLEAN & VIBRANT) ──────────────────────── -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3 mb-4 sm:mb-6">

        <!-- KPI 1: Kehadiran (%) -->
        <div class="kpi-card rounded-xl sm:rounded-2xl p-3 sm:p-4 flex flex-col justify-between">
            <div>
                <p class="text-[10px] sm:text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1 sm:mb-2">Tingkat Hadir</p>
                <div class="flex items-baseline gap-1 sm:gap-1.5 flex-wrap">
                    <p class="text-xl sm:text-3xl font-black text-cyan-400 kpi-val-cyan leading-none">
                        {{ $analytics['rate'] }}%
                    </p>
                    @if($user->isMagangBelumMulai())
                        <span class="text-[9px] sm:text-[10px] text-amber-400 font-semibold">(Belum Mulai)</span>
                    @endif
                </div>
            </div>
            <div class="kpi-progress-track w-full h-1 rounded-full bg-gray-800 overflow-hidden mt-2 sm:mt-3">
                <div class="h-full rounded-full transition-all duration-300"
                     style="width: {{ min(100, $analytics['rate']) }}%; background: #06b6d4;"></div>
            </div>
        </div>

        <!-- KPI 2: Total Hadir -->
        <div class="kpi-card rounded-xl sm:rounded-2xl p-3 sm:p-4 flex flex-col justify-between">
            <div>
                <p class="text-[10px] sm:text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1 sm:mb-2">Total Hadir</p>
                <div class="flex items-baseline gap-1">
                    <span class="text-xl sm:text-3xl font-black text-emerald-400 kpi-val-emerald leading-none">
                        {{ $analytics['totalHadir'] }}
                    </span>
                    <span class="text-[11px] sm:text-xs font-semibold text-gray-400">Sesi</span>
                </div>
            </div>
            <p class="text-[9px] sm:text-[10px] text-gray-500 mt-2 sm:mt-3 font-medium">Presensi tercatat</p>
        </div>

        <!-- KPI 3: Tidak Hadir / Alpa -->
        <div class="kpi-card rounded-xl sm:rounded-2xl p-3 sm:p-4 flex flex-col justify-between">
            <div>
                <p class="text-[10px] sm:text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1 sm:mb-2">Tidak Hadir</p>
                <div class="flex items-baseline gap-1">
                    <span class="text-xl sm:text-3xl font-black text-rose-400 kpi-val-rose leading-none">
                        {{ $analytics['totalAlpa'] }}
                    </span>
                    <span class="text-[11px] sm:text-xs font-semibold text-gray-400">Sesi</span>
                </div>
            </div>
            <p class="text-[9px] sm:text-[10px] text-gray-500 mt-2 sm:mt-3 font-medium">Tanpa presensi (Alpa)</p>
        </div>

        <!-- KPI 4: Hari Kerja Efektif / Agenda -->
        <div class="kpi-card rounded-xl sm:rounded-2xl p-3 sm:p-4 flex flex-col justify-between">
            <div>
                <p class="text-[10px] sm:text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1 sm:mb-2">
                    {{ $user->isPemagang() ? 'Hari Kerja' : 'Agenda Sesi' }}
                </p>
                <div class="flex items-baseline gap-1">
                    <span class="text-xl sm:text-3xl font-black text-white kpi-val-neutral leading-none">
                        {{ $analytics['totalHariKerja'] }}
                    </span>
                    <span class="text-[11px] sm:text-xs font-semibold text-gray-400">Hari</span>
                </div>
            </div>
            <p class="text-[9px] sm:text-[10px] text-gray-500 mt-2 sm:mt-3 font-medium">
                {{ $user->isPemagang() ? 'Senin – Jumat' : 'Apel & Upacara' }}
            </p>
        </div>

    </div>

    <!-- ── 4. FILTER RENTANG WAKTU / BULAN ──────────────────────────────── -->
    <div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-sm font-bold text-white uppercase tracking-wider">Log Rincian Presensi Harian</h2>
            <p class="text-xs text-gray-400 mt-0.5">Daftar kehadiran dan ketidakhadiran per agenda kedinasan</p>
        </div>

        <!-- Month Filter Dropdown -->
        <form method="GET" action="{{ route('user.riwayat') }}" class="flex items-center gap-2">
            <select name="periode" onchange="this.form.submit()"
                    class="rounded-xl px-3.5 py-2 text-xs font-bold text-white bg-slate-900 border border-slate-800 focus:outline-none focus:ring-2 focus:ring-cyan-500">
                <option value="">
                    @if($user->isPemagang())
                        Seluruh Periode Magang
                    @elseif($user->isAhliBidang())
                        Seluruh Periode Kontrak
                    @else
                        Seluruh Periode Tugas
                    @endif
                </option>
                @foreach($analytics['filterMonths'] as $fm)
                    <option value="{{ $fm['value'] }}" {{ $selectedPeriode === $fm['value'] ? 'selected' : '' }}>
                        Bulan {{ $fm['label'] }}
                    </option>
                @endforeach
            </select>
            @if($selectedPeriode)
                <a href="{{ route('user.riwayat') }}"
                   class="btn-page-action text-xs px-2.5 py-2 rounded-xl transition"
                   title="Reset ke Seluruh Periode">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- ── 5. TIMELINE / DAY-BY-DAY ATTENDANCE LOG ───────────────────────── -->
    <div class="space-y-2.5 sm:space-y-3 mb-6 sm:mb-8">
        @forelse($dailyLogs as $item)
        @php
            $isHadir      = ($item['status'] === 'hadir');
            $isLibur      = ($item['status'] === 'libur');
            $isBelumAbsen = ($item['status'] === 'belum_absen');
            $isTidakAda   = ($item['status'] === 'tidak_ada_jadwal');
            $isAlpa       = ($item['status'] === 'tidak_hadir');
            $dateCarbon   = $item['carbon'];
            $firstAtt     = $isHadir ? $item['attendances']->first() : null;
        @endphp

        <div class="log-row-card rounded-2xl p-3.5 sm:p-4 flex items-center justify-between gap-3 sm:gap-3.5 transition {{ $isAlpa ? 'is-alpa' : '' }}">

            <!-- Left: Foto Presensi / Status Box & Information -->
            <div class="flex items-center gap-3 sm:gap-3.5 min-w-0 flex-1">
                @if($isHadir)
                    @php
                        $itemPhoto = $firstAtt->foto_path ? asset('storage/' . $firstAtt->foto_path) : (auth()->user()->face_photo_path ? asset('storage/' . auth()->user()->face_photo_path) : null);
                    @endphp
                    @if($itemPhoto)
                        <button type="button"
                                @click="previewPhoto = '{{ $itemPhoto }}'; previewTitle = '{{ $dateCarbon->translatedFormat('l, d F Y') }} · {{ \Carbon\Carbon::parse($firstAtt->checked_in_at)->setTimezone('Asia/Jakarta')->format('H:i') }} WIB'"
                                class="w-12 h-12 rounded-2xl overflow-hidden border border-emerald-400/50 hover:scale-105 transition-all block relative shrink-0 ring-1 ring-emerald-500/20 shadow-md cursor-pointer"
                                title="Klik untuk melihat foto presensi">
                            <img src="{{ $itemPhoto }}" class="w-full h-full object-cover" alt="Foto Presensi" onerror="this.style.display='none'">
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
                @elseif($isTidakAda)
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 border border-slate-700 bg-slate-900 text-slate-400 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                    </div>
                @else
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 border border-rose-500/40 bg-rose-950/40 text-rose-400 shadow-sm">
                        <svg class="w-6 h-6 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                @endif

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
                    @elseif($isTidakAda)
                        <p class="mt-1 text-[10px] sm:text-[11px] text-gray-400 flex items-center gap-1 font-medium truncate">
                            <svg class="w-3 h-3 flex-shrink-0 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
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
                @elseif($isTidakAda)
                    <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[10px] sm:text-xs font-bold bg-slate-800 text-slate-300 border border-slate-700 shrink-0">
                        Tidak Ada Agenda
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
        <div class="log-row-card rounded-xl sm:rounded-2xl p-6 sm:p-8 text-center">
            <p class="text-xs sm:text-sm font-bold text-gray-300">Tidak Ada Rekaman untuk Periode Ini</p>
            <p class="text-[11px] sm:text-xs text-gray-500 mt-1">Belum ada hari kerja yang berjalan pada rentang waktu yang dipilih.</p>
        </div>
        @endforelse
    </div>

    <!-- ── 6. PAGINATION CONTROLS (PERBAIKAN KHUSUS MODE LIGHT & DARK) ──── -->
    @if($dailyLogs->hasPages())
    <div class="flex items-center justify-between mb-6 sm:mb-8 px-1">
        <!-- Tombol Sebelumnya -->
        @if($dailyLogs->onFirstPage())
            <span class="btn-page-disabled px-3 py-1.5 sm:px-4 sm:py-2 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-semibold">
                ← Sebelumnya
            </span>
        @else
            <a href="{{ $dailyLogs->previousPageUrl() }}"
               class="btn-page-action px-3 py-1.5 sm:px-4 sm:py-2 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-bold transition">
                ← Sebelumnya
            </a>
        @endif

        <!-- Text Indikator Halaman -->
        <span class="page-indicator-text text-[11px] sm:text-xs">
            Hal {{ $dailyLogs->currentPage() }} dari {{ $dailyLogs->lastPage() }}
        </span>

        <!-- Tombol Selanjutnya -->
        @if($dailyLogs->hasMorePages())
            <a href="{{ $dailyLogs->nextPageUrl() }}"
               class="btn-page-action px-3 py-1.5 sm:px-4 sm:py-2 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-bold transition">
                Selanjutnya →
            </a>
        @else
            <span class="btn-page-disabled px-3 py-1.5 sm:px-4 sm:py-2 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-semibold">
                Selanjutnya →
            </span>
        @endif
    </div>
    @endif

</div>

<!-- ── 7. MODAL PREVIEW FOTO SELFIE PRESENSI ────────────────────────── -->
<div x-show="previewPhoto" x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm"
     @click.self="previewPhoto = null">
    <div class="rounded-3xl max-w-xs w-full overflow-hidden shadow-2xl relative" style="background:#0f172a;border:1px solid #1e293b;">
        <div class="p-3.5 flex items-center justify-between border-b border-gray-800">
            <div>
                <h3 class="text-xs font-bold text-white">Foto Selfie Presensi</h3>
                <p class="text-[10px] text-gray-400 mt-0.5" x-text="previewTitle"></p>
            </div>
            <button @click="previewPhoto = null" class="w-7 h-7 rounded-full bg-white/10 flex items-center justify-center hover:bg-white/20 transition">
                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="p-3 bg-black flex items-center justify-center">
            <img :src="previewPhoto" class="w-full h-72 object-cover rounded-xl ring-1 ring-cyan-500/30" alt="Selfie Absensi">
        </div>
        <div class="p-3 text-center border-t border-gray-800">
            <button @click="previewPhoto = null" class="w-full py-2 rounded-xl font-bold text-xs text-white bg-slate-800 hover:bg-slate-700 transition border border-gray-700">
                Tutup
            </button>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════
     BOTTOM NAVIGATION (Mobile Native App Bar)
══════════════════════════════════════════════════════════ --}}
<nav class="bottom-nav fixed bottom-0 left-0 right-0 z-50 lg:hidden">
    <div class="max-w-md mx-auto flex items-center justify-around px-2 pt-2 pb-safe" style="padding-bottom:max(10px,env(safe-area-inset-bottom));">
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

        <!-- Riwayat Active -->
        <a href="{{ route('user.riwayat') }}" class="nav-item active text-cyan-400">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Riwayat</span>
        </a>

        <!-- Pengaturan -->
        <a href="{{ route('user.profil') }}" class="nav-item text-gray-400 hover:text-gray-200">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0"/></svg>
            <span>Pengaturan</span>
        </a>
    </div>
</nav>

</body>
</html>