@extends('layouts.admin')

@section('title', 'Dashboard Admin - Siapel')
@section('page-title', 'Dashboard Monitoring')
@section('page-subtitle', 'Sistem Absensi Terpadu Kominfo Prov. Sumatera Utara')

@section('content')
<div class="space-y-6">

    <!-- KPI Stats Grid (Fully responsive without horizontal scroll) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2 sm:gap-3">
        <!-- Total Hari Ini -->
        <div class="p-3 sm:p-4 rounded-2xl sm:rounded-3xl border border-white/10 shadow-xl relative overflow-hidden" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <p class="text-[11px] sm:text-xs text-slate-400 font-medium truncate">Presensi Hari Ini</p>
            <h3 class="text-xl sm:text-2xl font-black text-white mt-0.5 sm:mt-1 tabular-nums">{{ $stats['total_today'] }}</h3>
            <span class="inline-block mt-1.5 sm:mt-2 text-[9px] sm:text-[10px] text-cyan-400 font-semibold px-1.5 sm:px-2 py-0.5 rounded-full bg-cyan-400/10 border border-cyan-400/20 truncate max-w-full">Semua Jenis</span>
        </div>

        <!-- Apel Pagi -->
        <div class="p-3 sm:p-4 rounded-2xl sm:rounded-3xl border border-white/10 shadow-xl relative overflow-hidden" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <p class="text-[11px] sm:text-xs text-slate-400 font-medium truncate">Apel Senin</p>
            <h3 class="text-xl sm:text-2xl font-black text-emerald-400 mt-0.5 sm:mt-1 tabular-nums">{{ $stats['apel_today'] }}</h3>
            <span class="inline-block mt-1.5 sm:mt-2 text-[9px] sm:text-[10px] text-emerald-400 font-semibold px-1.5 sm:px-2 py-0.5 rounded-full bg-emerald-400/10 border border-emerald-400/20 truncate max-w-full">Upacara</span>
        </div>

        <!-- Hari Penting -->
        <div class="p-3 sm:p-4 rounded-2xl sm:rounded-3xl border border-white/10 shadow-xl relative overflow-hidden" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <p class="text-[11px] sm:text-xs text-slate-400 font-medium truncate">Hari Penting</p>
            <h3 class="text-xl sm:text-2xl font-black text-amber-400 mt-0.5 sm:mt-1 tabular-nums">{{ $stats['hari_penting_today'] }}</h3>
            <span class="inline-block mt-1.5 sm:mt-2 text-[9px] sm:text-[10px] text-amber-400 font-semibold px-1.5 sm:px-2 py-0.5 rounded-full bg-amber-400/10 border border-amber-400/20 truncate max-w-full">Khusus Acara</span>
        </div>

        <!-- Total Pegawai ASN -->
        <a href="{{ route('admin.personel', ['tipe' => 'pegawai']) }}" class="p-3 sm:p-4 rounded-2xl sm:rounded-3xl border border-white/10 shadow-xl relative overflow-hidden block hover:border-sky-400/40 hover:scale-[1.02] transition-all group" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <p class="text-[11px] sm:text-xs text-slate-400 font-medium group-hover:text-sky-300 transition-colors truncate">Pegawai ASN</p>
            <h3 class="text-xl sm:text-2xl font-black text-sky-400 mt-0.5 sm:mt-1 tabular-nums">{{ $stats['total_pegawai'] }}</h3>
            <span class="inline-block mt-1.5 sm:mt-2 text-[9px] sm:text-[10px] text-sky-300 font-semibold px-1.5 sm:px-2 py-0.5 rounded-full bg-sky-500/10 border border-sky-500/20 truncate max-w-full">ASN Terdaftar &rarr;</span>
        </a>

        <!-- Total Pemagang Aktif -->
        <a href="{{ route('admin.personel', ['tipe' => 'pemagang']) }}" class="p-3 sm:p-4 rounded-2xl sm:rounded-3xl border border-white/10 shadow-xl relative overflow-hidden block hover:border-emerald-400/40 hover:scale-[1.02] transition-all group" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <p class="text-[11px] sm:text-xs text-slate-400 font-medium group-hover:text-emerald-300 transition-colors truncate">Pemagang</p>
            <h3 class="text-xl sm:text-2xl font-black text-emerald-400 mt-0.5 sm:mt-1 tabular-nums">{{ $stats['total_pemagang'] }}</h3>
            <span class="inline-block mt-1.5 sm:mt-2 text-[9px] sm:text-[10px] text-emerald-300 font-semibold px-1.5 sm:px-2 py-0.5 rounded-full bg-emerald-500/10 border border-emerald-500/20 truncate max-w-full">Magang Aktif &rarr;</span>
        </a>

        <!-- Total Ahli Bidang -->
        <a href="{{ route('admin.personel', ['tipe' => 'ahli_bidang']) }}" class="p-3 sm:p-4 rounded-2xl sm:rounded-3xl border border-white/10 shadow-xl relative overflow-hidden block hover:border-indigo-400/40 hover:scale-[1.02] transition-all group" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <p class="text-[11px] sm:text-xs text-slate-400 font-medium group-hover:text-indigo-300 transition-colors truncate">Ahli Bidang</p>
            <h3 class="text-xl sm:text-2xl font-black text-indigo-400 mt-0.5 sm:mt-1 tabular-nums">{{ $stats['total_ahli_bidang'] ?? 0 }}</h3>
            <span class="inline-block mt-1.5 sm:mt-2 text-[9px] sm:text-[10px] text-indigo-300 font-semibold px-1.5 sm:px-2 py-0.5 rounded-full bg-indigo-500/10 border border-indigo-500/20 truncate max-w-full">Tenaga Ahli &rarr;</span>
        </a>
    </div>

    <!-- Layout Grid: 2 Columns on desktop -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">

        <!-- Left 2 Cols: Tabel Presensi Terbaru (Dual-view, No Horizontal Scroll) -->
        <div class="lg:col-span-2 space-y-4">
            <div class="rounded-2xl sm:rounded-3xl border border-white/10 shadow-xl p-3.5 sm:p-5" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);" x-data="{ modalOpen: false, modalImg: '', modalName: '', modalTime: '', modalDist: '' }">
                <div class="flex items-center justify-between mb-3 sm:mb-4">
                    <div>
                        <h2 class="text-xs sm:text-base font-bold text-white">Presensi Terbaru Hari Ini</h2>
                        <p class="text-[11px] sm:text-xs text-slate-400">10 data kehadiran terakhir secara real-time</p>
                    </div>
                    <a href="{{ route('admin.rekap') }}" class="text-[11px] sm:text-xs font-semibold text-cyan-400 hover:text-cyan-300 flex items-center gap-1">
                        Lihat Semua
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                @if($recentAttendances->isEmpty())
                    <div class="text-center py-10 sm:py-12 text-slate-500">
                        <svg class="w-8 h-8 sm:w-10 sm:h-10 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-xs sm:text-sm">Belum ada aktivitas presensi hari ini.</p>
                    </div>
                @else
                    <!-- ── MOBILE CARDS VIEW ── -->
                    <div class="block md:hidden divide-y divide-white/5">
                        @foreach($recentAttendances as $att)
                        <div class="py-2.5 sm:py-3.5 flex items-center gap-2.5 sm:gap-3">
                            <!-- Selfie Thumbnail / Face Photo -->
                            @if($att->foto_path)
                                <button
                                    @click="modalImg = '{{ asset('storage/' . $att->foto_path) }}'; modalName = '{{ addslashes($att->user->name ?? '-') }}'; modalTime = '{{ $att->checked_in_at->format('H:i:s') }} WIB'; modalDist = '{{ number_format($att->jarak_meter, 0) }}m'; modalOpen = true"
                                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl overflow-hidden border border-white/15 flex-shrink-0 relative group"
                                >
                                    <img src="{{ asset('storage/' . $att->foto_path) }}" class="w-full h-full object-cover" alt="Selfie" onerror="this.style.display='none'">
                                </button>
                            @elseif($att->user?->face_photo_path)
                                <button
                                    @click="modalImg = '{{ asset('storage/' . $att->user->face_photo_path) }}'; modalName = '{{ addslashes($att->user->name ?? '-') }} (Foto Terdaftar)'; modalTime = '{{ $att->checked_in_at->format('H:i:s') }} WIB'; modalDist = '{{ number_format($att->jarak_meter, 0) }}m'; modalOpen = true"
                                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl overflow-hidden border border-cyan-400/30 flex-shrink-0 relative group"
                                    title="Foto wajah terdaftar"
                                >
                                    <img src="{{ asset('storage/' . $att->user->face_photo_path) }}" class="w-full h-full object-cover" alt="Wajah" onerror="this.style.display='none'">
                                </button>
                            @else
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-slate-800 border border-white/10 flex items-center justify-center font-bold text-xs text-cyan-400 flex-shrink-0">
                                    {{ strtoupper(substr($att->user->name ?? 'U', 0, 1)) }}
                                </div>
                            @endif

                            <div class="flex-1 min-w-0">
                                <p class="text-xs sm:text-sm font-bold text-white leading-tight truncate">{{ $att->user->name ?? '-' }}</p>
                                <div class="flex items-center gap-1 sm:gap-1.5 mt-0.5 sm:mt-1 flex-wrap">
                                    <span class="inline-flex items-center gap-1 text-[9px] sm:text-[10px] px-1.5 py-0.2 sm:px-2 sm:py-0.5 rounded-full font-bold {{ $att->user?->isPegawai() ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' }}">
                                        @if($att->user?->isPegawai())
                                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                            ASN
                                        @else
                                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5"/></svg>
                                            Magang
                                        @endif
                                    </span>
                                    <span class="text-[9px] sm:text-[10px] px-1.5 py-0.2 sm:px-2 sm:py-0.5 rounded-full font-semibold bg-white/5 text-slate-300">
                                        {{ $att->jenis === 'apel' ? 'Apel' : ($att->jenis === 'harian' ? 'Harian' : 'Acara') }}
                                    </span>
                                </div>
                                <p class="text-[10px] sm:text-[11px] font-mono mt-0.5 {{ $att->user?->isPegawai() ? 'text-cyan-300 font-bold' : 'text-slate-400' }}">
                                    {{ $att->user?->isPegawai() ? 'NIP: ' . ($att->user->nip ?? '-') : 'NIM: ' . ($att->user->nim_nisn ?? '-') }}
                                </p>
                                <p class="text-[10px] sm:text-[11px] text-slate-400 mt-0.5 font-mono">
                                    {{ $att->checked_in_at->format('H:i') }} WIB · {{ number_format($att->jarak_meter, 0) }}m
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- ── DESKTOP TABLE VIEW ── -->
                    <div class="hidden md:block w-full">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-white/10 text-[11px] uppercase tracking-wider text-slate-400">
                                    <th class="py-2.5 px-3">Pegawai / Pemagang</th>
                                    <th class="py-2.5 px-3">Jenis</th>
                                    <th class="py-2.5 px-3">Jam (WIB)</th>
                                    <th class="py-2.5 px-3">Jarak</th>
                                    <th class="py-2.5 px-3 text-center">Foto</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5 text-sm">
                                @foreach($recentAttendances as $att)
                                <tr class="hover:bg-white/[0.02] transition-colors">
                                    <td class="py-3 px-3">
                                        <div class="flex items-center gap-2.5">
                                            @if($att->user?->face_photo_path)
                                                <div class="w-8 h-8 rounded-lg overflow-hidden border border-cyan-400/30 flex-shrink-0">
                                                    <img src="{{ asset('storage/' . $att->user->face_photo_path) }}" class="w-full h-full object-cover" alt="Avatar" onerror="this.style.display='none'">
                                                </div>
                                            @else
                                                <div class="w-8 h-8 rounded-lg bg-slate-800 border border-white/10 flex items-center justify-center font-bold text-xs text-cyan-400 flex-shrink-0">
                                                    {{ strtoupper(substr($att->user->name ?? 'U', 0, 1)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <p class="font-bold text-white text-xs">{{ $att->user->name ?? '-' }}</p>
                                                <div class="flex items-center gap-1.5 mt-0.5">
                                                    <span class="inline-flex items-center gap-1 text-[9px] px-1.5 py-0.2 rounded font-bold {{ $att->user?->isPegawai() ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' }}">
                                                        {{ $att->user?->isPegawai() ? 'Pegawai ASN' : 'Pemagang' }}
                                                    </span>
                                                    <span class="text-[11px] font-mono {{ $att->user?->isPegawai() ? 'text-cyan-300 font-bold' : 'text-slate-400' }}">
                                                        {{ $att->user?->isPegawai() ? 'NIP: ' . ($att->user->nip ?? '-') : 'NIM: ' . ($att->user->nim_nisn ?? '-') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-3">
                                        @switch($att->jenis)
                                            @case('apel')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-cyan-400/10 text-cyan-400 border border-cyan-400/20">Apel Pagi</span>
                                                @break
                                            @case('hari_penting')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-400/10 text-amber-400 border border-amber-400/20">Hari Penting</span>
                                                @break
                                            @case('harian')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-400/10 text-blue-400 border border-blue-400/20">Harian</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td class="py-3 px-3 font-mono text-xs text-white">
                                        {{ $att->checked_in_at->format('H:i:s') }}
                                    </td>
                                    <td class="py-3 px-3 font-mono text-xs text-slate-300">
                                        {{ number_format($att->jarak_meter, 0) }}m
                                    </td>
                                    <td class="py-3 px-3 text-center">
                                        @if($att->foto_path)
                                            <button
                                                @click="modalImg = '{{ asset('storage/' . $att->foto_path) }}'; modalName = '{{ addslashes($att->user->name ?? '-') }}'; modalTime = '{{ $att->checked_in_at->format('H:i:s') }} WIB'; modalDist = '{{ number_format($att->jarak_meter, 1) }}m'; modalOpen = true"
                                                class="w-7 h-7 rounded-lg overflow-hidden border border-white/20 hover:border-cyan-400 transition-all inline-block align-middle"
                                                title="Klik untuk memperbesar foto absensi"
                                            >
                                                <img src="{{ asset('storage/' . $att->foto_path) }}" class="w-full h-full object-cover" onerror="this.style.display='none'">
                                            </button>
                                        @elseif($att->user?->face_photo_path)
                                            <button
                                                @click="modalImg = '{{ asset('storage/' . $att->user->face_photo_path) }}'; modalName = '{{ addslashes($att->user->name ?? '-') }} (Foto Terdaftar)'; modalTime = '{{ $att->checked_in_at->format('H:i:s') }} WIB'; modalDist = '{{ number_format($att->jarak_meter, 1) }}m'; modalOpen = true"
                                                class="w-7 h-7 rounded-lg overflow-hidden border border-cyan-400/30 hover:border-cyan-400 transition-all inline-block align-middle"
                                                title="Foto wajah biometrik terdaftar"
                                            >
                                                <img src="{{ asset('storage/' . $att->user->face_photo_path) }}" class="w-full h-full object-cover" onerror="this.style.display='none'">
                                            </button>
                                        @else
                                            <span class="text-slate-600 text-xs">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <!-- Modal Preview Foto Selfie -->
                <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md" @click.self="modalOpen = false">
                    <div class="rounded-3xl border border-white/10 p-5 max-w-sm w-full space-y-4 shadow-2xl" style="background: rgba(15,23,42,0.95);">
                        <div class="flex items-center justify-between pb-2 border-b border-white/10">
                            <div>
                                <h3 class="font-bold text-white text-sm" x-text="modalName"></h3>
                                <p class="text-xs text-slate-400 mt-0.5" x-text="modalTime + ' • Radius: ' + modalDist"></p>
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
        </div>

        <!-- Right 1 Col: Kalender Hari Penting & Aksi Cepat -->
        <div class="space-y-3 sm:space-y-4">
            <!-- Kalender Hari Penting Terdekat -->
            <div class="rounded-2xl sm:rounded-3xl border border-white/10 shadow-xl p-3.5 sm:p-5" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
                <div class="flex items-center justify-between mb-3 sm:mb-4">
                    <h2 class="text-xs sm:text-sm font-bold text-white flex items-center gap-1.5 sm:gap-2">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Kalender Hari Penting
                    </h2>
                    <a href="{{ route('admin.hari-penting.create') }}" class="text-[11px] sm:text-xs text-cyan-400 hover:underline">+ Buat</a>
                </div>

                @if($upcomingEvents->isEmpty())
                    <p class="text-[11px] sm:text-xs text-slate-500 text-center py-5 sm:py-6">Belum ada agenda hari besar terjadwal.</p>
                @else
                    <div class="space-y-2 sm:space-y-2.5">
                        @foreach($upcomingEvents as $ev)
                        <a href="{{ route('admin.hari-penting.show', $ev) }}" class="p-2.5 sm:p-3 rounded-xl sm:rounded-2xl border border-white/5 bg-white/[0.02] hover:bg-white/5 transition flex items-center justify-between gap-2 block group" title="Lihat detail absensi peserta">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-white group-hover:text-cyan-400 transition truncate">{{ $ev->nama_acara }}</p>
                                <p class="text-[10px] sm:text-[11px] text-cyan-400 font-mono mt-0.5">{{ $ev->tanggal->format('d M Y') }} · {{ substr($ev->jam_mulai,0,5) }}-{{ substr($ev->jam_selesai,0,5) }}</p>
                            </div>
                            <span class="text-[9px] sm:text-[10px] px-1.5 sm:px-2 py-0.5 rounded-full font-semibold {{ $ev->target_user === 'pegawai_saja' ? 'bg-purple-400/20 text-purple-300' : 'bg-cyan-400/20 text-cyan-300' }} flex-shrink-0">
                                {{ $ev->target_user === 'pegawai_saja' ? 'ASN' : 'Seluruh SDM' }}
                            </span>
                        </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Quick Action Shortcuts -->
            <div class="rounded-2xl sm:rounded-3xl border border-white/10 shadow-xl p-3.5 sm:p-5 space-y-2.5 sm:space-y-3" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
                <h2 class="text-xs sm:text-sm font-bold text-white flex items-center gap-1.5 sm:gap-2">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Aksi Cepat
                </h2>
                <div class="space-y-2">
                    <a href="{{ route('admin.rekap.export') }}" data-turbo="false" class="w-full flex items-center justify-center gap-1.5 sm:gap-2 py-2 sm:py-2.5 px-3 sm:px-4 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-semibold text-emerald-300 border border-emerald-400/30 bg-emerald-400/10 hover:bg-emerald-400/20 transition-all">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Export Laporan CSV / Excel
                    </a>
                    <a href="{{ route('admin.pengaturan') }}" class="w-full flex items-center justify-center gap-1.5 sm:gap-2 py-2 sm:py-2.5 px-3 sm:px-4 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-semibold text-cyan-300 border border-cyan-400/30 bg-cyan-400/10 hover:bg-cyan-400/20 transition-all">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Ubah Radius & Koordinat GPS
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
