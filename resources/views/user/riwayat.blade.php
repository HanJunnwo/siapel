<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Riwayat Presensi – SIAPEL Diskominfo Sumut</title>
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
        html.light .badge-jenis-apel {
            background-color: #e0f2fe !important;
            color: #0369a1 !important;
        }
        html.light .badge-jenis-harian {
            background-color: #f3e8ff !important;
            color: #7e22ce !important;
        }
        html.light .badge-jenis-hari_penting {
            background-color: #fef3c7 !important;
            color: #b45309 !important;
        }
        .bottom-nav { background: rgba(13, 17, 23, .95); backdrop-filter: blur(20px); border-top: 1px solid #1f2937; }
        .nav-item { display: flex; flex-direction: column; align-items: center; gap: 3px; padding: 6px 10px; cursor: pointer; text-decoration: none; }
        .nav-item span { font-size: .68rem; font-weight: 600; }
        .nav-center-btn {
            width: 58px; height: 58px; border-radius: 50%;
            background: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 50%, #14b8a6 100%);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 24px rgba(6, 182, 212, .5), 0 4px 16px rgba(0, 0, 0, .4);
            margin-top: -24px;
        }
    </style>
</head>
<body class="text-white min-h-screen pb-28">

<div class="max-w-4xl mx-auto px-4 sm:px-6 pt-6">

    <!-- Header -->
    <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-800">
        <div class="flex items-center gap-3">
            <a href="{{ route('user.dashboard') }}" class="w-10 h-10 rounded-2xl bg-white/10 flex items-center justify-center hover:bg-white/20 transition">
                <svg class="w-5 h-5 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-white">Riwayat Presensi</h1>
                <p class="text-xs text-gray-400">{{ auth()->user()->name }} · {{ auth()->user()->isPegawai() ? 'Pegawai ASN' : 'Pemagang' }}</p>
            </div>
        </div>
        <span class="header-role-badge text-xs px-3 py-1.5 rounded-xl font-semibold" style="background:#0c1f33;color:#38bdf8;border:1px solid #0ea5e940;">
            {{ $attendances->total() }} Catatan
        </span>
    </div>

    <!-- Filter Form -->
    <form method="GET" class="flex flex-wrap gap-2.5 mb-6">
        <div class="flex-1 min-w-[140px]">
            <select name="bulan" class="w-full rounded-2xl px-4 py-3 text-sm font-medium text-white focus:outline-none focus:ring-2 focus:ring-cyan-500" style="background:#0f172a;border:1px solid #1e293b;">
                <option value="">Semua Bulan</option>
                @foreach(range(1,12) as $m)
                <option value="{{ $m }}" {{ request('bulan') == $m ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::create()->month($m)->locale('id')->translatedFormat('F') }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="flex-1 min-w-[110px]">
            <select name="tahun" class="w-full rounded-2xl px-4 py-3 text-sm font-medium text-white focus:outline-none focus:ring-2 focus:ring-cyan-500" style="background:#0f172a;border:1px solid #1e293b;">
                @foreach(range(date('Y'), date('Y')-2) as $y)
                <option value="{{ $y }}" {{ request('tahun', date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-6 py-3 rounded-2xl text-sm font-bold text-white shadow-lg transition" style="background:linear-gradient(135deg,#0ea5e9,#06b6d4);">
            Filter
        </button>
    </form>

    <!-- Attendance List / Cards -->
    <div class="space-y-3 mb-6">
        @forelse($attendances as $att)
        @php
            $jenis = match($att->jenis) {
                'apel'        => ['label' => 'Apel Pagi',    'color' => '#38bdf8', 'bg' => '#083344'],
                'harian'      => ['label' => 'Absen Harian', 'color' => '#a78bfa', 'bg' => '#1e1b4b'],
                'hari_penting'=> ['label' => $att->importantDay?->nama_acara ?? 'Hari Penting', 'color' => '#fbbf24', 'bg' => '#292014'],
                default       => ['label' => ucfirst($att->jenis), 'color' => '#9ca3af', 'bg' => '#1f2937'],
            };
            $checkinWib = \Carbon\Carbon::parse($att->checked_in_at)->setTimezone('Asia/Jakarta');
        @endphp
        <div class="rounded-2xl p-4 flex items-center gap-4 transition hover:bg-slate-900/80" style="background:#0f172a;border:1px solid #1e293b;">
            <!-- Selfie Thumbnail -->
            @if($att->foto_path)
            <div class="w-16 h-16 rounded-2xl overflow-hidden flex-shrink-0 bg-gray-800 ring-1 ring-cyan-500/30">
                <img src="{{ asset('storage/' . $att->foto_path) }}" class="w-full h-full object-cover" alt="Foto selfie" onerror="this.style.display='none'">
            </div>
            @else
            <div class="w-16 h-16 rounded-2xl bg-gray-800 flex items-center justify-center flex-shrink-0 text-gray-600">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            @endif

            <!-- Details -->
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-xs font-bold px-2.5 py-0.5 rounded-full badge-jenis-{{ $att->jenis }}" style="background:{{ $jenis['bg'] }};color:{{ $jenis['color'] }};">
                        {{ $jenis['label'] }}
                    </span>
                    <span class="text-xs text-gray-500 hidden sm:inline">
                        {{ $checkinWib->locale('id')->translatedFormat('l, d F Y') }}
                    </span>
                </div>
                <p class="text-base font-bold text-white leading-tight">{{ $checkinWib->format('H:i:s') }} WIB</p>
                <p class="text-xs text-gray-400 mt-0.5 sm:hidden">
                    {{ $checkinWib->locale('id')->translatedFormat('d M Y') }}
                </p>
                <p class="text-xs text-gray-500 mt-0.5">
                    Jarak: {{ $att->jarak_meter ?? 0 }}m dari kantor
                </p>
            </div>

            <!-- Status Check Badge -->
            <div class="flex-shrink-0 text-right">
                <span class="attendance-status-badge text-xs font-bold px-3 py-1 rounded-full inline-flex items-center gap-1" style="background:#0f2d1a;color:#4ade80;border:1px solid #22c55e40;">
                    Hadir
                </span>
            </div>
        </div>
        @empty
        <div class="rounded-3xl p-12 text-center" style="background:#0f172a;border:1px solid #1e293b;">
            <div class="w-16 h-16 rounded-full bg-gray-800/60 flex items-center justify-center mx-auto mb-3 text-gray-500">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="font-bold text-white text-base">Belum Ada Catatan Absensi</p>
            <p class="text-xs text-gray-400 mt-1">Riwayat kehadiran Anda akan otomatis tercatat dan tersimpan di sini.</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($attendances->hasPages())
    <div class="flex justify-center gap-2 mt-6">
        @if($attendances->onFirstPage())
            <span class="px-4 py-2.5 rounded-2xl text-xs font-semibold text-gray-600 bg-gray-900 border border-gray-800">← Sebelumnya</span>
        @else
            <a href="{{ $attendances->previousPageUrl() }}" class="px-4 py-2.5 rounded-2xl text-xs font-semibold text-cyan-400 bg-gray-900 border border-gray-800 hover:bg-gray-800 transition">← Sebelumnya</a>
        @endif
        <span class="px-4 py-2.5 rounded-2xl text-xs font-semibold text-gray-400 bg-gray-900 border border-gray-800">
            Hal. {{ $attendances->currentPage() }} dari {{ $attendances->lastPage() }}
        </span>
        @if($attendances->hasMorePages())
            <a href="{{ $attendances->nextPageUrl() }}" class="px-4 py-2.5 rounded-2xl text-xs font-semibold text-cyan-400 bg-gray-900 border border-gray-800 hover:bg-gray-800 transition">Selanjutnya →</a>
        @else
            <span class="px-4 py-2.5 rounded-2xl text-xs font-semibold text-gray-600 bg-gray-900 border border-gray-800">Selanjutnya →</span>
        @endif
    </div>
    @endif

</div>

<!-- Bottom Navigation Bar -->
<nav class="bottom-nav fixed bottom-0 left-0 right-0 z-50">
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
            <a href="{{ route('user.dashboard') }}" class="nav-center-btn">
                <svg class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 8V6a2 2 0 0 1 2-2h2"/><path d="M4 16v2a2 2 0 0 0 2 2h2"/><path d="M16 4h2a2 2 0 0 1 2 2v2"/><path d="M16 20h2a2 2 0 0 0 2-2v-2"/>
                    <line x1="9" y1="10" x2="9.01" y2="10" stroke-width="3"/><line x1="15" y1="10" x2="15.01" y2="10" stroke-width="3"/><path d="M9.5 15a3.5 3.5 0 0 0 5 0"/>
                </svg>
            </a>
            <span class="text-xs font-bold text-cyan-400">Absen</span>
        </div>

        <!-- Riwayat Active -->
        <a href="{{ route('user.riwayat') }}" class="nav-item text-cyan-400">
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
