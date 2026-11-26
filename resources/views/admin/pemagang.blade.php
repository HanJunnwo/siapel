@extends('layouts.admin')

@section('title', 'Monitoring Pemagang - Siapel Admin')
@section('page-title', 'Monitoring Pemagang')
@section('page-subtitle', 'Kelola data peserta magang, status biometrik wajah, masa aktif, dan auto-cleanup berkas')

@section('content')
<div class="space-y-5" x-data="{ modalOpen: false, modalImg: '', modalName: '', modalDetails: '' }">

    <!-- Header & Info Banner (Matching Pegawai ASN Design) -->
    <div class="p-3 sm:p-4 rounded-2xl sm:rounded-3xl border border-cyan-400/20 bg-cyan-400/5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2.5 sm:gap-3 shadow-lg" style="backdrop-filter: blur(20px);">
        <div class="flex items-center gap-2.5 sm:gap-3">
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-cyan-400/15 border border-cyan-400/30 flex items-center justify-center text-cyan-400 flex-shrink-0">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold text-white">Data Master Pemagang & Siswa Magang</p>
                <p class="text-[10px] sm:text-[11px] text-slate-400 mt-0.5">Peserta magang memiliki kewajiban absensi harian serta acara Hari Penting kedinasan.</p>
            </div>
        </div>
        <div class="flex items-center gap-2 flex-shrink-0">
            <span class="text-[10px] sm:text-xs font-semibold px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-cyan-400/20 text-cyan-300 border border-cyan-400/30">
                Total: {{ $pemagang->total() }} Pemagang
            </span>
        </div>
    </div>

    <!-- Search & Filter Card (Consistent with Pegawai View) -->
    <div class="rounded-2xl sm:rounded-3xl border border-white/10 p-3 sm:p-4 shadow-xl" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
        <form method="GET" action="{{ route('admin.pemagang') }}" class="flex flex-col sm:flex-row gap-2.5 sm:gap-3">
            <div class="relative flex-1">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama pemagang, NIM, asal instansi, atau bidang..."
                    class="w-full pl-9 sm:pl-10 pr-3.5 sm:pr-4 py-2 sm:py-2.5 rounded-xl sm:rounded-2xl border border-white/10 bg-white/5 text-xs text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all"
                >
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 sm:px-5 py-2 sm:py-2.5 rounded-xl sm:rounded-2xl bg-cyan-400 hover:bg-cyan-300 text-slate-900 font-bold text-xs transition-all shadow-lg shadow-cyan-500/20 shrink-0">
                    Cari Pemagang
                </button>
                @if(request()->filled('search'))
                    <a href="{{ route('admin.pemagang') }}" class="px-2.5 sm:px-3 py-2 sm:py-2.5 rounded-xl sm:rounded-2xl border border-white/10 bg-white/5 text-slate-400 hover:text-white text-xs flex items-center justify-center shrink-0">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Container Card (Responsive Dual View) -->
    <div class="rounded-2xl sm:rounded-3xl border border-white/10 shadow-xl overflow-hidden" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
        @if($pemagang->isEmpty())
            <div class="text-center py-12 sm:py-16 text-slate-500">
                <svg class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-2.5 sm:mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <p class="text-sm sm:text-base font-semibold text-white">Tidak Ada Data Pemagang</p>
                <p class="text-[11px] sm:text-xs text-slate-400 mt-1">Belum ada peserta magang yang sesuai dengan kata kunci pencarian.</p>
            </div>
        @else
            <!-- ── MOBILE CARD VIEW (No sideways scroll, 100% full width) ── -->
            <div class="block lg:hidden divide-y divide-white/5">
                @foreach($pemagang as $intern)
                @php $sisaHari = $intern->sisaHariMagang(); @endphp
                <div class="p-3 sm:p-4 space-y-2.5 sm:space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0 flex-1">
                            @if($intern->face_photo_path)
                                <button
                                    @click="modalImg = '{{ asset('storage/' . $intern->face_photo_path) }}'; modalName = '{{ addslashes($intern->name) }}'; modalDetails = 'NIM: {{ $intern->nim_nisn ?? '-' }} • Kampus: {{ addslashes($intern->asal_sekolah ?? '-') }}'; modalOpen = true"
                                    class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl sm:rounded-2xl overflow-hidden border border-amber-400/30 shrink-0 relative group"
                                >
                                    <img src="{{ asset('storage/' . $intern->face_photo_path) }}" class="w-full h-full object-cover" alt="Foto Wajah" onerror="this.style.display='none'">
                                </button>
                            @else
                                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl sm:rounded-2xl bg-amber-400/15 border border-amber-400/30 flex items-center justify-center text-amber-300 font-bold text-xs sm:text-sm shrink-0">
                                    {{ strtoupper(substr($intern->name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="min-w-0 flex-1">
                                <h3 class="font-bold text-white text-xs sm:text-sm leading-tight truncate">{{ $intern->name }}</h3>
                                <p class="text-[10px] sm:text-xs text-slate-400 font-mono mt-0.5 truncate">NIM: {{ $intern->nim_nisn ?? '-' }}</p>
                            </div>
                        </div>

                        <!-- Sisa Hari Badge -->
                        <div class="shrink-0 pl-1">
                            @if($sisaHari === null)
                                <span class="text-[10px] sm:text-xs text-slate-500 shrink-0 whitespace-nowrap">-</span>
                            @elseif($sisaHari === 0)
                                <span class="inline-flex items-center px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[9px] sm:text-[10px] font-bold bg-rose-400/20 text-rose-300 border border-rose-400/30 shrink-0 whitespace-nowrap">
                                    Masa Habis
                                </span>
                            @elseif($sisaHari <= 7)
                                <span class="inline-flex items-center px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[9px] sm:text-[10px] font-bold bg-amber-400/20 text-amber-300 border border-amber-400/30 shrink-0 whitespace-nowrap">
                                    Sisa {{ $sisaHari }} Hari
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[9px] sm:text-[10px] font-bold bg-emerald-400/20 text-emerald-300 border border-emerald-400/30 shrink-0 whitespace-nowrap">
                                    Sisa {{ $sisaHari }} Hari
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Details Box -->
                    <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-slate-900/60 border border-white/5 space-y-1 sm:space-y-1.5 text-[11px] sm:text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Asal Instansi:</span>
                            <span class="text-white font-medium text-right truncate max-w-[170px]">{{ $intern->asal_sekolah ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Bidang Penempatan:</span>
                            <span class="text-cyan-400 font-semibold text-right">{{ $intern->bidang }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Periode Magang:</span>
                            <span class="text-slate-300 font-mono text-[10px] sm:text-[11px] text-right">
                                {{ $intern->tanggal_mulai_magang ? $intern->tanggal_mulai_magang->format('d/m/y') : '-' }} s/d {{ $intern->tanggal_selesai_magang ? $intern->tanggal_selesai_magang->format('d/m/y') : '-' }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Status Wajah:</span>
                            <span class="text-right">
                                @if($intern->hasFaceRegistered())
                                    <span class="text-emerald-400 font-bold">Terdaftar</span>
                                @else
                                    <span class="text-amber-400">Belum Rekam</span>
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Total Absen:</span>
                            <span class="text-emerald-400 font-bold">{{ $intern->attendances_count }} kali hadir</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="grid grid-cols-2 gap-2 pt-0.5 sm:pt-1">
                        @if($intern->hasFaceRegistered())
                            <form method="POST" action="{{ route('admin.users.reset-face', $intern->id) }}" data-siapel-confirm data-confirm-type="reset" data-confirm-title="Reset Biometrik Wajah" data-confirm-msg="Reset rekaman wajah pemagang {{ $intern->name }}? Peserta akan diminta merekam wajah baru saat presensi berikutnya." data-confirm-ok="Ya, Reset Wajah">
                                @csrf
                                <button type="submit" class="w-full py-1.5 sm:py-2.5 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-semibold text-amber-300 border border-amber-400/30 bg-amber-400/10 hover:bg-amber-400/20 transition-all text-center">
                                    Reset Wajah
                                </button>
                            </form>
                        @else
                            <div class="py-1.5 sm:py-2.5 text-center text-[10px] sm:text-[11px] text-slate-500 italic">Wajah belum ada</div>
                        @endif

                        <form method="POST" action="{{ route('admin.pemagang.delete', $intern->id) }}" data-siapel-confirm data-confirm-type="danger" data-confirm-title="Hapus Akun Pemagang" data-confirm-msg="Hapus permanen pemagang {{ $intern->name }}? Seluruh foto dan riwayat absensi akan dibersihkan dari server." data-confirm-ok="Ya, Hapus Pemagang">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full py-1.5 sm:py-2.5 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-semibold text-rose-400 border border-rose-400/30 bg-rose-400/10 hover:bg-rose-400/20 transition-all text-center">
                                Hapus Pemagang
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
                            <th class="py-3 px-4">Nama Pemagang</th>
                            <th class="py-3 px-4">Institusi & Bidang</th>
                            <th class="py-3 px-4">Periode Magang</th>
                            <th class="py-3 px-4">Sisa Masa Aktif</th>
                            <th class="py-3 px-4 text-center">Total Absen</th>
                            <th class="py-3 px-4 text-center">Aksi Pengelolaan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-sm">
                        @foreach($pemagang as $intern)
                        @php $sisaHari = $intern->sisaHariMagang(); @endphp
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2.5">
                                    @if($intern->face_photo_path)
                                        <button
                                            @click="modalImg = '{{ asset('storage/' . $intern->face_photo_path) }}'; modalName = '{{ addslashes($intern->name) }}'; modalDetails = 'NIM: {{ $intern->nim_nisn ?? '-' }} • Kampus: {{ addslashes($intern->asal_sekolah ?? '-') }}'; modalOpen = true"
                                            class="w-9 h-9 rounded-xl overflow-hidden border border-amber-400/30 flex-shrink-0 relative group"
                                            title="Klik untuk melihat foto wajah terdaftar"
                                        >
                                            <img src="{{ asset('storage/' . $intern->face_photo_path) }}" class="w-full h-full object-cover" onerror="this.style.display='none'">
                                        </button>
                                    @else
                                        <div class="w-9 h-9 rounded-xl bg-amber-400/15 border border-amber-400/30 flex items-center justify-center text-amber-300 font-bold text-xs flex-shrink-0">
                                            {{ strtoupper(substr($intern->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-bold text-white text-xs">{{ $intern->name }}</p>
                                        <p class="text-[11px] text-slate-400 font-mono">NIM: {{ $intern->nim_nisn ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="text-xs font-medium text-white">{{ $intern->asal_sekolah ?? '-' }}</p>
                                <p class="text-[11px] text-cyan-400 mt-0.5">{{ $intern->bidang }}</p>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-xs text-slate-300">
                                <div>{{ $intern->tanggal_mulai_magang ? $intern->tanggal_mulai_magang->format('d/m/Y') : '-' }}</div>
                                <div class="text-slate-500 text-[11px]">s.d. {{ $intern->tanggal_selesai_magang ? $intern->tanggal_selesai_magang->format('d/m/Y') : '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($sisaHari === null)
                                    <span class="text-xs text-slate-500">-</span>
                                @elseif($sisaHari === 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-400/20 text-rose-300 border border-rose-400/30">
                                        Masa Habis (Siap Hapus)
                                    </span>
                                @elseif($sisaHari <= 7)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-400/20 text-amber-300 border border-amber-400/30">
                                        Sisa {{ $sisaHari }} Hari
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-400/20 text-emerald-300 border border-emerald-400/30">
                                        Sisa {{ $sisaHari }} Hari
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center font-mono text-xs font-semibold text-white">
                                <span class="bg-emerald-400/10 text-emerald-400 px-2 py-1 rounded-lg">
                                    {{ $intern->attendances_count }} kali
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    @if($intern->hasFaceRegistered())
                                        <form method="POST" action="{{ route('admin.users.reset-face', $intern->id) }}" data-siapel-confirm data-confirm-type="reset" data-confirm-title="Reset Biometrik Wajah" data-confirm-msg="Reset rekaman wajah {{ $intern->name }}? Peserta akan diminta merekam wajah baru saat absensi berikutnya." data-confirm-ok="Ya, Reset Wajah">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-semibold text-amber-300 border border-amber-400/25 bg-amber-400/10 hover:bg-amber-400/20 transition-all" title="Reset Biometrik Wajah">
                                                Reset Wajah
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('admin.pemagang.delete', $intern->id) }}" data-siapel-confirm data-confirm-type="danger" data-confirm-title="Hapus Akun Pemagang" data-confirm-msg="Hapus permanen pemagang {{ $intern->name }}? Seluruh foto dan riwayat absensi akan dibersihkan dari server." data-confirm-ok="Ya, Hapus Pemagang">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-rose-400/10 transition-colors" title="Hapus Pemagang">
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

            <!-- Pagination -->
            @if($pemagang->hasPages())
                <div class="p-4 border-t border-white/5 flex justify-center">
                    {{ $pemagang->links() }}
                </div>
            @endif
        @endif
    </div>

    <!-- Modal Preview Foto Selfie Wajah Terdaftar -->
    <div
        x-show="modalOpen"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm"
        @keydown.escape.window="modalOpen = false"
    >
        <div class="relative max-w-sm w-full rounded-3xl p-5 border border-white/10 shadow-2xl space-y-4" style="background: rgba(15,23,42,0.95);" @click.outside="modalOpen = false">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-white text-sm" x-text="modalName"></h3>
                    <p class="text-[11px] text-slate-400 mt-0.5" x-text="modalDetails"></p>
                </div>
                <button @click="modalOpen = false" class="p-1 rounded-xl text-slate-400 hover:text-white hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="aspect-square rounded-2xl overflow-hidden border border-white/15 bg-black">
                <img :src="modalImg" class="w-full h-full object-cover" alt="Foto Wajah">
            </div>
            <button @click="modalOpen = false" class="w-full py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold transition">
                Tutup Pratinjau
            </button>
        </div>
    </div>
</div>
@endsection
