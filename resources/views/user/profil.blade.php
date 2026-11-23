<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Profil Saya – SIAPEL Diskominfo Sumut</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root { --bg: #090d16; --card: #0f172a; --border: #1e293b; }
        body { background-color: var(--bg); font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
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

<div class="max-w-2xl mx-auto px-4 sm:px-6 pt-6">

    <!-- Header -->
    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-800">
        <a href="{{ route('user.dashboard') }}" class="w-10 h-10 rounded-2xl bg-white/10 flex items-center justify-center hover:bg-white/20 transition">
            <svg class="w-5 h-5 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-white">Profil Pengguna</h1>
            <p class="text-xs text-gray-400">Informasi Akun & Data Biometrik Presensi</p>
        </div>
    </div>

    <!-- User Identity Card -->
    <div class="rounded-3xl p-6 mb-5 text-center" style="background:#0f172a;border:1px solid #1e293b;">
        <div class="relative w-20 h-20 mx-auto mb-3">
            @if(auth()->user()->face_photo_path)
                <img src="{{ asset('storage/' . auth()->user()->face_photo_path) }}" class="w-20 h-20 rounded-full object-cover ring-4 ring-cyan-500/40 mx-auto" alt="Foto Wajah Terdaftar" onerror="this.style.display='none'">
            @else
                <div class="w-20 h-20 rounded-full bg-gradient-to-br from-cyan-500 to-teal-600 flex items-center justify-center text-2xl font-bold mx-auto shadow-lg">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
            @endif
            <div class="absolute bottom-0 right-0 w-5 h-5 rounded-full border-2 border-slate-900 bg-green-400"></div>
        </div>

        <h2 class="text-lg font-bold text-white">{{ auth()->user()->name }}</h2>
        <p class="text-xs text-gray-400 mt-0.5">
            {{ auth()->user()->isPegawai() ? 'NIP: ' . auth()->user()->nip : 'NIM: ' . auth()->user()->nim_nisn }}
        </p>
        <div class="mt-3 inline-flex items-center gap-2">
            <span class="text-xs px-3 py-1 rounded-full font-semibold"
                  style="background:#0c1f33;color:#38bdf8;border:1px solid #0ea5e940;">
                {{ auth()->user()->isPegawai() ? 'Pegawai ASN' : 'Pemagang' }}
            </span>
            @if(auth()->user()->hasFaceRegistered())
                <span class="text-xs px-3 py-1 rounded-full font-semibold"
                      style="background:#0f2d1a;color:#4ade80;border:1px solid #22c55e40;">
                    ✓ Biometrik Wajah Aktif
                </span>
            @endif
        </div>
    </div>

    <!-- Details Card -->
    <div class="rounded-3xl p-5 mb-5 space-y-4" style="background:#0f172a;border:1px solid #1e293b;">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Detail Informasi</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            @if(auth()->user()->isPegawai())
                <div class="p-3.5 rounded-2xl bg-gray-900/50 border border-gray-800">
                    <p class="text-xs text-gray-500">Nomor Induk Pegawai (NIP)</p>
                    <p class="font-bold text-white mt-1">{{ auth()->user()->nip }}</p>
                </div>
            @else
                <div class="p-3.5 rounded-2xl bg-gray-900/50 border border-gray-800">
                    <p class="text-xs text-gray-500">Nomor Induk Mahasiswa / Siswa (NIM)</p>
                    <p class="font-bold text-white mt-1">{{ auth()->user()->nim_nisn }}</p>
                </div>
                <div class="p-3.5 rounded-2xl bg-gray-900/50 border border-gray-800">
                    <p class="text-xs text-gray-500">Asal Kampus / Sekolah</p>
                    <p class="font-bold text-white mt-1">{{ auth()->user()->asal_sekolah ?? '-' }}</p>
                </div>
                <div class="p-3.5 rounded-2xl bg-gray-900/50 border border-gray-800">
                    <p class="text-xs text-gray-500">Periode Magang</p>
                    <p class="font-bold text-white mt-1">
                        {{ optional(auth()->user()->tanggal_mulai_magang)->format('d M Y') }} s/d {{ optional(auth()->user()->tanggal_selesai_magang)->format('d M Y') }}
                    </p>
                </div>
                @php $sisa = auth()->user()->sisaHariMagang(); @endphp
                <div class="p-3.5 rounded-2xl bg-gray-900/50 border border-gray-800">
                    <p class="text-xs text-gray-500">Sisa Masa Magang</p>
                    <p class="font-bold mt-1" style="color:{{ ($sisa ?? 0) > 0 ? '#4ade80' : '#f87171' }}">
                        {{ ($sisa ?? 0) > 0 ? $sisa . ' Hari Kalender' : 'Periode Magang Berakhir' }}
                    </p>
                </div>
            @endif

            <div class="p-3.5 rounded-2xl bg-gray-900/50 border border-gray-800">
                <p class="text-xs text-gray-500">Bidang / Unit Kerja</p>
                <p class="font-bold text-white mt-1">{{ auth()->user()->bidang ?? 'Dinas Kominfo Prov. Sumut' }}</p>
            </div>

            <div class="p-3.5 rounded-2xl bg-gray-900/50 border border-gray-800">
                <p class="text-xs text-gray-500">Status Wajah Biometrik</p>
                <p class="font-bold text-white mt-1">
                    @if(auth()->user()->hasFaceRegistered())
                        <span class="text-green-400">Terdaftar</span>
                        <span class="text-xs text-gray-500 block font-normal">
                            {{ auth()->user()->face_registered_at?->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                        </span>
                    @else
                        <span class="text-amber-400">Belum Terdaftar</span>
                    @endif
                </p>
            </div>
        </div>
    </div>

    <!-- Logout Action -->
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
                class="w-full py-4 rounded-2xl font-bold text-red-400 text-sm transition hover:bg-red-500/10"
                style="background:#1c131d;border:1px solid #ef444440;">
            Keluar dari Akun (Logout)
        </button>
    </form>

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

        <!-- Riwayat -->
        <a href="{{ route('user.riwayat') }}" class="nav-item text-gray-400 hover:text-gray-200">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Riwayat</span>
        </a>

        <!-- Profil Active -->
        <a href="{{ route('user.profil') }}" class="nav-item text-cyan-400">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Profil</span>
        </a>
    </div>
</nav>

</body>
</html>
