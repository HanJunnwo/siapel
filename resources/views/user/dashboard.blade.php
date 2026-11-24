<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Beranda – SIAPEL Diskominfo Sumut</title>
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
            --border: #e2e8f0;
        }
        html.light body {
            background-color: var(--bg) !important;
            color: #0f172a !important;
        }

        /* ── THEMED CARDS ────────────────────────────────────────── */
        .home-hero-card {
            background: #0f172a;
            border: 1px solid #1e293b;
        }
        html.light .home-hero-card {
            background: #ffffff !important;
            border-color: #e2e8f0 !important;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05) !important;
        }

        .home-card {
            background: #0f172a;
            border: 1px solid #1e293b;
        }
        html.light .home-card {
            background: #ffffff !important;
            border-color: #e2e8f0 !important;
            box-shadow: 0 2px 10px -2px rgba(0, 0, 0, 0.04) !important;
        }

        .home-inner-card {
            background: #111827;
            border: 1px solid #1f2937;
        }
        html.light .home-inner-card {
            background: #f8fafc !important;
            border-color: #e2e8f0 !important;
        }

        /* ── TYPOGRAPHY IN LIGHT MODE ────────────────────────────── */
        html.light .text-white { color: #0f172a !important; }
        html.light .text-gray-100 { color: #0f172a !important; }
        html.light .text-gray-200 { color: #1e293b !important; }
        html.light .text-gray-300 { color: #334155 !important; }
        html.light .text-gray-400 { color: #64748b !important; }
        html.light .text-gray-500 { color: #64748b !important; }
        html.light .border-gray-800 { border-color: #e2e8f0 !important; }
        html.light header.border-b { border-bottom-color: #e2e8f0 !important; }

        /* ── STATUS PILLS IN LIGHT MODE ──────────────────────────── */
        .status-pill-hadir {
            background: rgba(16, 185, 129, 0.12);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.25);
        }
        html.light .status-pill-hadir {
            background: #ecfdf5 !important;
            color: #047857 !important;
            border-color: #a7f3d0 !important;
        }

        .status-pill-belum {
            background: rgba(14, 165, 233, 0.12);
            color: #38bdf8;
            border: 1px solid rgba(14, 165, 233, 0.25);
        }
        html.light .status-pill-belum {
            background: #e0f2fe !important;
            color: #0284c7 !important;
            border-color: #bae6fd !important;
        }

        /* ── BUTTON TEXT PRESERVATION ────────────────────────────── */
        html.light .btn-cta-absen,
        html.light .btn-cta-absen *,
        html.light .nav-center-btn,
        html.light .nav-center-btn *,
        html.light .header-user-avatar,
        html.light .header-user-avatar * {
            color: #ffffff !important;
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
            border-top: 1px solid #e2e8f0 !important;
            box-shadow: 0 -4px 16px rgba(0,0,0,0.03) !important;
        }
        .nav-item {
            display: flex; flex-direction: column; align-items: center; gap: 3px;
            padding: 6px 10px; cursor: pointer; text-decoration: none; transition: color .15s;
        }
        .nav-item span { font-size: .68rem; font-weight: 600; }
        html.light .nav-item { color: #64748b !important; }
        html.light .nav-item.active { color: #0284c7 !important; }

        .nav-center-btn {
            width: 58px; height: 58px; border-radius: 50%;
            background: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 50%, #14b8a6 100%);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 24px rgba(6, 182, 212, .5), 0 4px 16px rgba(0, 0, 0, .4);
            margin-top: -24px;
            position: relative;
            transition: transform .15s, box-shadow .15s;
        }
        .nav-center-btn:active { transform: scale(.93); }

        .pulse-green {
            animation: pulse-ring 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes pulse-ring {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.15); }
        }
    </style>
</head>
<body class="min-h-screen pb-28">

<div class="max-w-4xl mx-auto px-4 sm:px-6 pt-5">

    <!-- ── 1. TOP HEADER & SALAM DINAS ──────────────────────────────────── -->
    <header class="flex items-center justify-between pb-4 mb-5 border-b border-gray-800">
        <div class="flex items-center gap-3">
            <div class="header-user-avatar w-11 h-11 rounded-2xl flex items-center justify-center font-bold text-sm text-white shadow-md flex-shrink-0"
                 style="background:linear-gradient(135deg,#0ea5e9,#06b6d4,#14b8a6);">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <h1 class="font-bold text-base sm:text-lg text-white leading-tight">
                        @php
                            $jamSekarang = (int) $now->format('H');
                            $salam = 'Selamat Datang';
                            if ($jamSekarang >= 5 && $jamSekarang < 11) $salam = 'Selamat Pagi';
                            elseif ($jamSekarang >= 11 && $jamSekarang < 15) $salam = 'Selamat Siang';
                            elseif ($jamSekarang >= 15 && $jamSekarang < 18) $salam = 'Selamat Sore';
                            else $salam = 'Selamat Malam';
                        @endphp
                        {{ $salam }}, {{ explode(' ', $user->name)[0] }}
                    </h1>
                    <span class="text-xs px-2.5 py-0.5 rounded-full font-semibold"
                          style="background:#0c1f33;color:#38bdf8;border:1px solid #0ea5e940;">
                        {{ $user->isPegawai() ? 'Pegawai ASN' : 'Pemagang' }}
                    </span>
                </div>
                <p class="text-xs text-gray-400 mt-0.5">
                    {{ $user->isPegawai() ? 'NIP: ' . ($user->nip ?? '-') : 'NIM: ' . ($user->nim_nisn ?? '-') }} · Diskominfo Prov. Sumatera Utara
                </p>
            </div>
        </div>

        <!-- Header Right: Clock & Date -->
        <div class="hidden sm:flex flex-col items-end">
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-xl text-xs font-medium home-inner-card">
                <span class="w-2 h-2 rounded-full bg-green-400 pulse-green"></span>
                <span class="text-gray-300 font-mono">{{ $now->format('H:i') }} WIB</span>
            </div>
            <p class="text-[11px] text-gray-400 mt-1">
                {{ $now->locale('id')->translatedFormat('l, d F Y') }}
            </p>
        </div>
    </header>

    <!-- ── 2. QUICK PRESENSI STATUS HERO CARD (CLEAN & THEMED) ─────────── -->
    <div class="home-hero-card rounded-2xl p-5 sm:p-6 mb-5 transition-colors">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold mb-2 {{ $todayAttendances->count() ? 'status-pill-hadir' : 'status-pill-belum' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $todayAttendances->count() ? 'bg-emerald-400' : 'bg-cyan-400 animate-pulse' }}"></span>
                    <span>{{ $todayAttendances->count() ? 'Presensi Hari Ini Tercatat' : 'Belum Absen Masuk' }}</span>
                </div>

                <h2 class="text-base sm:text-lg font-bold text-white leading-snug">
                    @if($todayAttendances->count())
                        Presensi Anda Telah Tercatat
                    @else
                        Sesi Presensi Siap Digunakan
                    @endif
                </h2>

                <p class="text-xs text-gray-400 mt-1 max-w-lg leading-relaxed">
                    @if($todayAttendances->count())
                        Tercatat pada pukul <strong class="text-gray-300">{{ \Carbon\Carbon::parse($todayAttendances->first()->checked_in_at)->setTimezone('Asia/Jakarta')->format('H:i:s') }} WIB</strong>. Tetap semangat menjalankan aktivitas dinas.
                    @else
                        Tekan tombol di bawah untuk verifikasi wajah dan GPS di area kantor Diskominfo Sumut.
                    @endif
                </p>
            </div>

            <!-- Direct CTA Button -->
            <div class="flex-shrink-0">
                <a href="{{ route('user.presensi') }}"
                   class="btn-cta-absen inline-flex items-center gap-2 px-5 py-3 rounded-xl text-xs sm:text-sm font-bold text-white shadow-md transition hover:opacity-95 active:scale-95"
                   style="background:linear-gradient(135deg, #0ea5e9 0%, #06b6d4 50%, #14b8a6 100%);">
                    <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 8V6a2 2 0 0 1 2-2h2"/><path d="M4 16v2a2 2 0 0 0 2 2h2"/><path d="M16 4h2a2 2 0 0 1 2 2v2"/><path d="M16 20h2a2 2 0 0 0 2-2v-2"/>
                    </svg>
                    <span>{{ $todayAttendances->count() ? 'Buka Terminal Absen' : 'Absen Sekarang' }}</span>
                </a>
            </div>
        </div>

        <!-- Single-line clean summary footer -->
        <div class="mt-4 pt-3 border-t border-gray-800 flex items-center justify-between text-xs text-gray-400 flex-wrap gap-2">
            <div>
                Tingkat Hadir: <strong class="text-cyan-400 font-bold">{{ $stats['rate'] }}%</strong> · {{ $stats['totalHadir'] }} Hadir dari {{ $stats['totalHariKerja'] }} Hari Kerja
            </div>
            <a href="{{ route('user.riwayat') }}" class="text-cyan-400 font-semibold hover:underline flex items-center gap-1">
                <span>Rincian Absen</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>

    <!-- ── 3. PUSAT INFORMASI & PENGUMUMAN KEDINASAN ─────────────────────── -->
    <div class="mb-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Informasi & Pengumuman Kedinasan</h2>
            <span class="text-[11px] text-gray-500">Diskominfo Prov. Sumut</span>
        </div>

        <!-- 3 Info Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

            <!-- Card 1: Biometrik -->
            <div class="home-card rounded-2xl p-4 flex flex-col justify-between">
                <div>
                    <span class="text-[10px] font-bold text-cyan-500 uppercase tracking-wider">Proteksi Sistem</span>
                    <h3 class="text-xs sm:text-sm font-bold text-white mt-1">Biometrik Wajah & Radius 40m</h3>
                    <p class="text-xs text-gray-400 mt-1 leading-relaxed">
                        Verifikasi gerakan wajah liveness dan geofence GPS kantor 40 meter untuk menjamin kehadiran asli.
                    </p>
                </div>
                <p class="text-[11px] text-cyan-400 font-medium mt-3 pt-2.5 border-t border-gray-800">
                    Aktif & Terintegrasi
                </p>
            </div>

            <!-- Card 2: Apel Pagi -->
            <div class="home-card rounded-2xl p-4 flex flex-col justify-between">
                <div>
                    <span class="text-[10px] font-bold text-amber-500 uppercase tracking-wider">Jadwal Mingguan</span>
                    <h3 class="text-xs sm:text-sm font-bold text-white mt-1">Apel Pagi Gabungan</h3>
                    <p class="text-xs text-gray-400 mt-1 leading-relaxed">
                        Setiap Senin pukul 07:30 – 08:00 WIB di Halaman Kantor Diskominfo Sumut. Seluruh ASN & Pemagang wajib hadir.
                    </p>
                </div>
                <p class="text-[11px] text-amber-400 font-medium mt-3 pt-2.5 border-t border-gray-800">
                    Senin · 07:30 WIB
                </p>
            </div>

            <!-- Card 3: Jam Kerja -->
            <div class="home-card rounded-2xl p-4 flex flex-col justify-between">
                <div>
                    <span class="text-[10px] font-bold text-emerald-500 uppercase tracking-wider">Ketentuan Dinas</span>
                    <h3 class="text-xs sm:text-sm font-bold text-white mt-1">Jam Operasional Dinas</h3>
                    <p class="text-xs text-gray-400 mt-1 leading-relaxed">
                        Senin s/d Kamis pukul 07:30 – 16:00 WIB, dan Jumat pukul 07:30 – 16:30 WIB.
                    </p>
                </div>
                <p class="text-[11px] text-emerald-400 font-medium mt-3 pt-2.5 border-t border-gray-800">
                    Senin – Jumat
                </p>
            </div>

        </div>
    </div>

    <!-- ── 4. TATA TERTIB SERAGAM (DRESS CODE) ───────────────────────────── -->
    <div class="home-card rounded-2xl p-4 sm:p-5 mb-5">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Ketentuan Seragam (Dress Code)</h2>
                <p class="text-xs text-gray-400 mt-0.5">Panduan pakaian dinas harian pegawai dan pemagang</p>
            </div>
            <span class="text-xs px-2.5 py-1 rounded-xl bg-cyan-500/10 text-cyan-400 font-semibold border border-cyan-500/20">
                Hari Ini: {{ $now->locale('id')->translatedFormat('l') }}
            </span>
        </div>

        @php $todayDayNum = $now->dayOfWeek; @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-2.5">

            <!-- Senin -->
            <div class="home-inner-card rounded-xl p-3 flex flex-col justify-between"
                 style="border-color: {{ $todayDayNum === 1 ? '#06b6d4' : '' }};">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-bold text-white">Senin</span>
                        @if($todayDayNum === 1)
                            <span class="text-[9px] px-1.5 py-0.5 rounded bg-cyan-500 text-white font-bold">HARI INI</span>
                        @endif
                    </div>
                    <p class="text-xs font-bold text-cyan-400">Putih & Hitam</p>
                    <p class="text-[11px] text-gray-400 mt-0.5">Kemeja putih formal, bawahan hitam (Apel).</p>
                </div>
            </div>

            <!-- Selasa - Rabu -->
            <div class="home-inner-card rounded-xl p-3 flex flex-col justify-between"
                 style="border-color: {{ in_array($todayDayNum, [2, 3]) ? '#06b6d4' : '' }};">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-bold text-white">Selasa & Rabu</span>
                        @if(in_array($todayDayNum, [2, 3]))
                            <span class="text-[9px] px-1.5 py-0.5 rounded bg-cyan-500 text-white font-bold">HARI INI</span>
                        @endif
                    </div>
                    <p class="text-xs font-bold text-teal-400">PDH / Kemeja Rapi</p>
                    <p class="text-[11px] text-gray-400 mt-0.5">Pakaian dinas harian atau kemeja rapi.</p>
                </div>
            </div>

            <!-- Kamis -->
            <div class="home-inner-card rounded-xl p-3 flex flex-col justify-between"
                 style="border-color: {{ $todayDayNum === 4 ? '#06b6d4' : '' }};">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-bold text-white">Kamis</span>
                        @if($todayDayNum === 4)
                            <span class="text-[9px] px-1.5 py-0.5 rounded bg-cyan-500 text-white font-bold">HARI INI</span>
                        @endif
                    </div>
                    <p class="text-xs font-bold text-amber-400">Batik</p>
                    <p class="text-[11px] text-gray-400 mt-0.5">Kemeja batik nusantara / batik daerah.</p>
                </div>
            </div>

            <!-- Jumat -->
            <div class="home-inner-card rounded-xl p-3 flex flex-col justify-between"
                 style="border-color: {{ $todayDayNum === 5 ? '#06b6d4' : '' }};">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-bold text-white">Jumat</span>
                        @if($todayDayNum === 5)
                            <span class="text-[9px] px-1.5 py-0.5 rounded bg-cyan-500 text-white font-bold">HARI INI</span>
                        @endif
                    </div>
                    <p class="text-xs font-bold text-emerald-400">Olahraga / Casual Rapi</p>
                    <p class="text-[11px] text-gray-400 mt-0.5">Pakaian olahraga senam, lalu busana rapi.</p>
                </div>
            </div>

        </div>
    </div>

    <!-- ── 5. SESI HARI INI & AGENDA TERDEKAT ────────────────────────────── -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

        <!-- Sesi Hari Ini -->
        <div class="home-card rounded-2xl p-4">
            <div class="flex items-center justify-between mb-2.5">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Sesi Absensi Hari Ini</h3>
                <span class="text-xs text-cyan-400 font-mono">{{ $now->format('H:i') }} WIB</span>
            </div>
            <div class="space-y-2">
                @forelse($activeSchedules as $sch)
                <div class="home-inner-card rounded-xl p-2.5 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-2 h-2 rounded-full {{ $sch['sudah_absen'] ? 'bg-emerald-400' : ($sch['is_active'] ? 'bg-cyan-400 pulse-green' : 'bg-gray-600') }}"></div>
                        <div>
                            <p class="text-xs font-bold text-white">{{ $sch['label'] }}</p>
                            <p class="text-[11px] text-gray-400">{{ $sch['jam_mulai'] }} – {{ $sch['jam_selesai'] }} WIB</p>
                        </div>
                    </div>
                    @if($sch['sudah_absen'])
                        <span class="text-[10px] px-2 py-0.5 rounded-full font-bold bg-green-500/20 text-green-400">Hadir</span>
                    @elseif($sch['is_active'])
                        <a href="{{ route('user.presensi') }}" class="text-[10px] px-2.5 py-1 rounded-full font-bold bg-cyan-500 text-white hover:bg-cyan-400 transition">Absen</a>
                    @else
                        <span class="text-[10px] text-gray-500">Terkunci</span>
                    @endif
                </div>
                @empty
                <p class="text-xs text-gray-500 py-3 text-center">Tidak ada sesi absensi aktif saat ini.</p>
                @endforelse
            </div>
        </div>

        <!-- Agenda Mendatang -->
        <div class="home-card rounded-2xl p-4">
            <div class="flex items-center justify-between mb-2.5">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Agenda Kegiatan</h3>
                <a href="{{ route('user.agenda') }}" class="text-xs text-cyan-400 hover:underline">Semua →</a>
            </div>
            <div class="space-y-2">
                @forelse($upcomingAgendas as $agenda)
                <div class="home-inner-card rounded-xl p-2.5 flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold text-white">{{ $agenda->nama_acara }}</p>
                        <p class="text-[11px] text-gray-400">{{ \Carbon\Carbon::parse($agenda->tanggal)->locale('id')->translatedFormat('d M Y') }} · {{ substr($agenda->jam_mulai,0,5) }} WIB</p>
                    </div>
                    <span class="text-[9px] px-1.5 py-0.5 rounded font-semibold {{ $agenda->target_user === 'pegawai_saja' ? 'bg-blue-500/15 text-blue-300' : 'bg-emerald-500/15 text-emerald-300' }}">
                        {{ $agenda->target_user === 'pegawai_saja' ? 'ASN' : 'Semua' }}
                    </span>
                </div>
                @empty
                <p class="text-xs text-gray-500 py-3 text-center">Belum ada agenda mendatang.</p>
                @endforelse
            </div>
        </div>

    </div>

</div>

{{-- ══════════════════════════════════════════════════════════
     BOTTOM NAVIGATION (Mobile Native App Bar)
══════════════════════════════════════════════════════════ --}}
<nav class="bottom-nav fixed bottom-0 left-0 right-0 z-50">
    <div class="max-w-md mx-auto flex items-center justify-around px-2 pt-2 pb-safe" style="padding-bottom:max(10px,env(safe-area-inset-bottom));">
        <!-- Beranda Active -->
        <a href="{{ route('user.dashboard') }}" class="nav-item active text-cyan-400">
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

        <!-- Riwayat -->
        <a href="{{ route('user.riwayat') }}" class="nav-item text-gray-400 hover:text-gray-200">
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