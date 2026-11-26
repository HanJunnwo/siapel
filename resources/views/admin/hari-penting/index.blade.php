@extends('layouts.admin')

@section('title', 'Kalender Hari Penting - Siapel Admin')
@section('page-title', 'Kalender Hari Penting')
@section('page-subtitle', 'Manajemen jadwal upacara hari besar, apel khusus, dan event dinas')

@section('content')
<div class="space-y-3.5 sm:space-y-5">

    <!-- Header Actions (Compact & Inline on Mobile) -->
    <div class="flex items-center justify-between gap-2">
        <div class="min-w-0">
            <h2 class="text-xs sm:text-base font-bold text-white truncate">Daftar Agenda Hari Besar</h2>
            <p class="text-[10px] sm:text-xs text-slate-400 truncate flex items-center gap-1.5">
                <span>Atur upacara & jam presensi</span>
                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full text-[9px] font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 shrink-0">
                    <span class="w-1 h-1 rounded-full bg-emerald-400 animate-pulse"></span>
                    Auto-clean aktif
                </span>
            </p>
        </div>
        <a href="{{ route('admin.hari-penting.create') }}" class="inline-flex items-center gap-1 px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-lg sm:rounded-xl text-[10px] sm:text-xs font-bold text-slate-900 bg-cyan-400 hover:bg-cyan-300 transition-all shadow-md shadow-cyan-500/15 shrink-0 whitespace-nowrap">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Jadwal</span>
        </a>
    </div>

    <!-- Filter Card (Compact & Symmetrical) -->
    <div class="rounded-xl sm:rounded-2xl border border-white/10 p-2.5 sm:p-3.5 shadow-xl" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
        <form method="GET" action="{{ route('admin.hari-penting.index') }}" class="space-y-2 sm:space-y-0 sm:flex sm:gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama acara..." class="w-full sm:flex-1 px-2.5 py-1.5 sm:px-3 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-xs text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all">
            <div class="flex gap-1.5 sm:shrink-0">
                <select name="target_user" class="flex-1 sm:w-48 px-2.5 py-1.5 sm:px-3 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-slate-900 text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all [color-scheme:dark]">
                    <option value="">Semua Target</option>
                    <option value="semua" {{ request('target_user') === 'semua' ? 'selected' : '' }}>Semua (ASN & Magang)</option>
                    <option value="pegawai_saja" {{ request('target_user') === 'pegawai_saja' ? 'selected' : '' }}>Khusus ASN</option>
                </select>
                <button type="submit" class="px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-lg sm:rounded-xl bg-white/10 hover:bg-white/15 text-white text-xs font-bold transition-all shrink-0">
                    Filter
                </button>
                @if(request()->anyFilled(['search', 'target_user']))
                    <a href="{{ route('admin.hari-penting.index') }}" class="px-2 py-1.5 sm:px-2.5 sm:py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-slate-400 hover:text-white text-xs flex items-center justify-center shrink-0" title="Reset Filter">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table / Card Container (Responsive Dual-view, Zero Sideways Scroll) -->
    <div class="rounded-2xl sm:rounded-3xl border border-white/10 shadow-xl overflow-hidden" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
        @if($events->isEmpty())
            <div class="text-center py-12 sm:py-16 text-slate-500">
                <svg class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-2.5 sm:mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p class="text-sm sm:text-base font-semibold text-white">Belum Ada Agenda Hari Penting</p>
                <p class="text-[11px] sm:text-xs text-slate-400 mt-1">Tambahkan jadwal upacara atau peringatan hari besar baru.</p>
            </div>
        @else
            <!-- ── MOBILE CARD VIEW (No sideways scroll, 100% full width) ── -->
            <div class="block lg:hidden divide-y divide-white/5">
                @foreach($events as $event)
                <div class="p-3 sm:p-4 space-y-2.5 sm:space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <a href="{{ route('admin.hari-penting.show', $event) }}" class="font-bold text-white text-xs sm:text-sm leading-tight hover:text-cyan-400 transition block">
                                {{ $event->nama_acara }}
                            </a>
                            @if($event->keterangan)
                                <p class="text-[11px] sm:text-xs text-slate-400 mt-1 line-clamp-2">{{ $event->keterangan }}</p>
                            @endif
                        </div>
                        <span class="inline-flex items-center px-2 sm:px-2.5 py-0.5 rounded-full text-[9px] sm:text-[10px] font-bold {{ $event->target_user === 'pegawai_saja' ? 'bg-purple-400/20 text-purple-300 border border-purple-400/30' : 'bg-cyan-400/20 text-cyan-300 border border-cyan-400/30' }} flex-shrink-0">
                            {{ $event->target_user === 'pegawai_saja' ? 'Khusus ASN' : 'Semua' }}
                        </span>
                    </div>

                    <!-- Meta Details -->
                    <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-slate-900/60 border border-white/5 space-y-1 text-[11px] sm:text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Tanggal:</span>
                            <span class="text-white font-medium">{{ $event->tanggal->translatedFormat('l, d F Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Jam Presensi:</span>
                            <span class="text-cyan-400 font-mono font-semibold">{{ substr($event->jam_mulai, 0, 5) }} - {{ substr($event->jam_selesai, 0, 5) }} WIB</span>
                        </div>
                        <div class="flex justify-between items-center pt-0.5 sm:pt-1">
                            <span class="text-slate-400">Kehadiran:</span>
                            <span class="inline-flex items-center px-1.5 sm:px-2 py-0.5 rounded-full text-[10px] sm:text-[11px] font-bold bg-emerald-400/10 text-emerald-400 border border-emerald-400/20">
                                {{ $event->attendances_count }} Hadir
                            </span>
                        </div>
                    </div>

                    <!-- Actions (Equal 3-column Symmetrical Grid) -->
                    <div class="grid grid-cols-3 gap-1.5 pt-1">
                        <a href="{{ route('admin.hari-penting.show', $event) }}" class="py-1.5 px-2 rounded-lg text-[10px] sm:text-xs font-bold text-slate-900 bg-cyan-400 hover:bg-cyan-300 transition-all flex items-center justify-center gap-1 shadow-sm shadow-cyan-500/20 shrink-0 whitespace-nowrap">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <span>Presensi</span>
                        </a>
                        <a href="{{ route('admin.hari-penting.edit', $event) }}" class="py-1.5 px-2 rounded-lg text-[10px] sm:text-xs font-semibold text-slate-300 bg-white/5 hover:bg-white/10 border border-white/10 transition-all flex items-center justify-center shrink-0 whitespace-nowrap">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.hari-penting.destroy', $event) }}" data-siapel-confirm data-confirm-type="danger" data-confirm-title="Hapus Jadwal Hari Penting" data-confirm-msg="Anda yakin ingin menghapus jadwal kegiatan '{{ $event->nama_acara }}'? Seluruh catatan presensi terkait juga akan dibersihkan." data-confirm-ok="Ya, Hapus Jadwal" class="w-full">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full py-1.5 px-2 rounded-lg text-[10px] sm:text-xs font-semibold text-rose-400 bg-rose-400/10 hover:bg-rose-400/20 border border-rose-400/30 transition-all flex items-center justify-center shrink-0 whitespace-nowrap">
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
                            <th class="py-3 px-4">Nama Acara</th>
                            <th class="py-3 px-4">Tanggal Upacara</th>
                            <th class="py-3 px-4">Rentang Jam Buka Absen</th>
                            <th class="py-3 px-4">Target Peserta</th>
                            <th class="py-3 px-4 text-center">Kehadiran</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-sm">
                        @foreach($events as $event)
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <td class="py-3.5 px-4">
                                <a href="{{ route('admin.hari-penting.show', $event) }}" class="font-bold text-white hover:text-cyan-400 transition block">
                                    {{ $event->nama_acara }}
                                </a>
                                @if($event->keterangan)
                                    <p class="text-xs text-slate-400 mt-0.5 line-clamp-1">{{ $event->keterangan }}</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-mono text-xs text-slate-300">
                                {{ $event->tanggal->translatedFormat('l, d F Y') }}
                            </td>
                            <td class="py-3.5 px-4 font-mono text-xs text-cyan-400 font-semibold">
                                {{ substr($event->jam_mulai, 0, 5) }} - {{ substr($event->jam_selesai, 0, 5) }} WIB
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $event->target_user === 'pegawai_saja' ? 'bg-purple-400/20 text-purple-300 border border-purple-400/30' : 'bg-cyan-400/20 text-cyan-300 border border-cyan-400/30' }}">
                                    {{ $event->target_user === 'pegawai_saja' ? 'Khusus ASN' : 'Semua Peserta' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <a href="{{ route('admin.hari-penting.show', $event) }}" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-400/10 text-emerald-400 border border-emerald-400/20 hover:bg-emerald-400/25 transition cursor-pointer" title="Lihat daftar presensi peserta">
                                    {{ $event->attendances_count }} Hadir
                                </a>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.hari-penting.show', $event) }}" class="p-1.5 rounded-lg text-slate-400 hover:text-cyan-400 hover:bg-white/5 transition-colors" title="Lihat Presensi Peserta">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('admin.hari-penting.edit', $event) }}" class="p-1.5 rounded-lg text-slate-400 hover:text-cyan-400 hover:bg-white/5 transition-colors" title="Edit Jadwal">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.hari-penting.destroy', $event) }}" data-siapel-confirm data-confirm-type="danger" data-confirm-title="Hapus Jadwal Hari Penting" data-confirm-msg="Anda yakin ingin menghapus jadwal kegiatan '{{ $event->nama_acara }}'? Seluruh catatan presensi terkait juga akan dibersihkan." data-confirm-ok="Ya, Hapus Jadwal">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-rose-400/10 transition-colors" title="Hapus Jadwal">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-white/5">
                {{ $events->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
