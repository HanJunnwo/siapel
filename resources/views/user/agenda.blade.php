<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Agenda & Jadwal – SIAPEL Diskominfo Sumut</title>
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
        :root { --bg: #090d16; --card: #0f172a; --border: #1e293b; }
        body { background-color: var(--bg); font-family: 'Plus Jakarta Sans', system-ui, sans-serif; transition: background-color 0.25s ease, color 0.25s ease; }
        html.light { --bg: #f8fafc; --card: #ffffff; --border: #e2e8f0; }
        html.light body { background-color: #f8fafc !important; color: #0f172a !important; }
        html.light [style*="background:#0f172a"], html.light [style*="background: #0f172a"] { background: #ffffff !important; border-color: #e2e8f0 !important; box-shadow: 0 4px 20px -2px rgba(0,0,0,0.05) !important; }
        html.light .text-white { color: #0f172a !important; }
        html.light .text-gray-200, html.light .text-gray-300 { color: #1e293b !important; }
        html.light .text-gray-400, html.light .text-gray-500 { color: #475569 !important; }
        html.light .border-gray-800 { border-color: #e2e8f0 !important; }
        html.light .bottom-nav { background: rgba(255, 255, 255, 0.96) !important; border-top: 1px solid #e2e8f0 !important; }
        html.light .bottom-nav .nav-item { color: #64748b !important; }
        html.light .bottom-nav .nav-item.text-cyan-400 { color: #0284c7 !important; }
        html.light .badge-target-pegawai {
            background-color: #dbeafe !important;
            color: #1d4ed8 !important;
            border: 1px solid #bfdbfe !important;
        }
        html.light .badge-target-semua {
            background-color: #d1fae5 !important;
            color: #047857 !important;
            border: 1px solid #a7f3d0 !important;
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
        .bottom-nav { background: rgba(13, 17, 23, .95); backdrop-filter: blur(20px); border-top: 1px solid #1f2937; }
        .nav-item { display: flex; flex-direction: column; align-items: center; gap: 2px; padding: 4px 6px; cursor: pointer; text-decoration: none; }
        .nav-item span { font-size: .62rem; font-weight: 600; }
        .nav-item svg { width: 1.25rem; height: 1.25rem; }
        .nav-center-btn {
            width: 48px; height: 48px; border-radius: 50%;
            background: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 50%, #14b8a6 100%);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 16px rgba(6, 182, 212, .45), 0 3px 12px rgba(0, 0, 0, .35);
            margin-top: -18px;
        }
        .nav-center-btn svg { width: 1.35rem; height: 1.35rem; }
    </style>
</head>
<body class="text-white min-h-screen pb-24 md:pb-12 lg:pl-64">
    @include('user.partials.desktop-sidebar')

<div class="max-w-4xl mx-auto px-3.5 sm:px-6 pt-3.5 sm:pt-5">

    <!-- Header -->
    <div class="flex items-center justify-between mb-3.5 sm:mb-5 pb-3 sm:pb-4 border-b border-gray-800">
        <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
            <a href="{{ route('user.dashboard') }}"
               class="header-back-btn w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl flex items-center justify-center transition flex-shrink-0"
               title="Kembali ke Beranda">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div class="min-w-0">
                <h1 class="text-base sm:text-xl font-bold text-white leading-tight">Agenda & Jadwal Presensi</h1>
                <p class="text-[11px] sm:text-xs text-gray-400 mt-0.5 truncate">Kalender Upacara & Jam Masuk Dinas Kominfo Provsu</p>
            </div>
        </div>
    </div>

    <!-- Reguler Weekly Schedule Overview -->
    <div class="mb-5 sm:mb-8">
        <h2 class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase tracking-wider mb-2.5 sm:mb-3">Jadwal Reguler Mingguan</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5 sm:gap-4">
            <!-- Apel Pagi Gabungan -->
            <div class="rounded-xl sm:rounded-2xl p-3.5 sm:p-5" style="background:#0f172a;border:1px solid #1e293b;">
                <div class="flex items-center gap-2.5 sm:gap-3 mb-2.5 sm:mb-3">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-cyan-500/15 flex items-center justify-center text-cyan-400 flex-shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-xs sm:text-sm text-white">Apel Pagi Gabungan</h3>
                        <p class="text-[11px] sm:text-xs text-cyan-400 font-semibold">Setiap Hari Senin</p>
                    </div>
                </div>
                <div class="space-y-1 sm:space-y-1.5 text-[11px] sm:text-xs text-gray-400">
                    <div class="flex justify-between">
                        <span>Rentang Absen:</span>
                        <strong class="text-white">{{ $settings['apel_jam_mulai'] ?? '07:30' }} – {{ $settings['apel_jam_selesai'] ?? '08:00' }} WIB</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Waktu Apel:</span>
                        <span class="text-gray-300">08:00 – 09:00 WIB</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Target Peserta:</span>
                        <span class="text-emerald-400 font-medium">Seluruh SDM Dinas</span>
                    </div>
                </div>
            </div>

            <!-- Absen Masuk Harian -->
            <div class="rounded-xl sm:rounded-2xl p-3.5 sm:p-5" style="background:#0f172a;border:1px solid #1e293b;">
                <div class="flex items-center gap-2.5 sm:gap-3 mb-2.5 sm:mb-3">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-teal-500/15 flex items-center justify-center text-teal-400 flex-shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-xs sm:text-sm text-white">Absen Masuk Harian</h3>
                        <p class="text-[11px] sm:text-xs text-teal-400 font-semibold">Senin s/d Jumat (Hari Kerja)</p>
                    </div>
                </div>
                <div class="space-y-1 sm:space-y-1.5 text-[11px] sm:text-xs text-gray-400">
                    <div class="flex justify-between">
                        <span>Rentang Absen:</span>
                        <strong class="text-white">{{ $settings['jam_absen_harian_mulai'] ?? '08:00' }} – {{ $settings['jam_absen_harian_selesai'] ?? '09:00' }} WIB</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Aturan Senin:</span>
                        <span class="text-gray-300">Aktif setelah Apel selesai</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Target Peserta:</span>
                        <span class="text-amber-400 font-medium">Khusus Pemagang</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Hari Penting / Acara Besar -->
    <div class="mb-6 sm:mb-8">
        <h2 class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase tracking-wider mb-2.5 sm:mb-3">Agenda Hari Penting & Upacara Khusus</h2>
        <div class="space-y-2.5 sm:space-y-3">
            @forelse($upcomingDays as $day)
            <div class="rounded-xl sm:rounded-2xl p-3 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3"
                 style="background:#0f172a;border:1px solid #1e293b;">
                <div class="flex items-start gap-2.5 sm:gap-3">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-amber-500/15 flex flex-col items-center justify-center flex-shrink-0 text-amber-400 font-bold leading-tight">
                        <span class="text-xs sm:text-sm">{{ \Carbon\Carbon::parse($day->tanggal)->format('d') }}</span>
                        <span class="text-[9px] sm:text-[10px] uppercase font-semibold">{{ \Carbon\Carbon::parse($day->tanggal)->format('M') }}</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-xs sm:text-sm text-white">{{ $day->nama_acara }}</h3>
                        <p class="text-[11px] sm:text-xs text-gray-400 mt-0.5">
                            Jam Sesi: {{ substr($day->jam_mulai,0,5) }} – {{ substr($day->jam_selesai,0,5) }} WIB
                        </p>
                        @if($day->keterangan)
                            <p class="text-[11px] sm:text-xs text-gray-500 mt-0.5">{{ $day->keterangan }}</p>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-1.5 sm:gap-2 self-start sm:self-center">
                    <span class="text-[10px] sm:text-xs px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full font-semibold {{ $day->target_user === 'pegawai_saja' ? 'badge-target-pegawai' : 'badge-target-semua' }}"
                          style="background:{{ $day->target_user === 'pegawai_saja' ? '#1e293b' : '#064e3b' }};
                                 color:{{ $day->target_user === 'pegawai_saja' ? '#93c5fd' : '#6ee7b7' }};">
                        {{ $day->target_user === 'pegawai_saja' ? 'Pegawai ASN Saja' : 'Seluruh SDM' }}
                    </span>
                    @if(\Carbon\Carbon::parse($day->tanggal)->isToday())
                        <span class="text-[10px] sm:text-xs px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/40">Hari Ini</span>
                    @endif
                </div>
            </div>
            @empty
            <div class="rounded-xl sm:rounded-2xl p-6 sm:p-8 text-center" style="background:#0f172a;border:1px solid #1e293b;">
                <svg class="w-10 h-10 sm:w-12 sm:h-12 text-gray-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p class="text-xs sm:text-sm font-semibold text-gray-400">Belum ada agenda hari penting mendatang</p>
                <p class="text-[11px] sm:text-xs text-gray-600 mt-0.5">Admin akan menambahkan jadwal acara upacara atau peringatan resmi di sini.</p>
            </div>
            @endforelse
        </div>
    </div>

</div>

<!-- Bottom Navigation Bar -->
<nav class="bottom-nav fixed bottom-0 left-0 right-0 z-50 lg:hidden">
    <div class="max-w-md mx-auto flex items-center justify-around px-2 pt-2 pb-safe" style="padding-bottom:max(10px,env(safe-area-inset-bottom));">
        <!-- Beranda -->
        <a href="{{ route('user.dashboard') }}" class="nav-item text-gray-400 hover:text-gray-200">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
            <span>Beranda</span>
        </a>

        <!-- Agenda Active -->
        <a href="{{ route('user.agenda') }}" class="nav-item text-cyan-400">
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
