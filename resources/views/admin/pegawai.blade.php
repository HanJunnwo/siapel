@extends('layouts.admin')

@section('title', 'Monitoring Pegawai ASN - Siapel Admin')
@section('page-title', 'Monitoring Pegawai ASN')
@section('page-subtitle', 'Kelola data identitas pegawai, status biometrik wajah, dan riwayat penempatan')

@section('content')
<div class="space-y-5" x-data="{ modalOpen: false, modalImg: '', modalName: '', modalDetails: '' }">

    <!-- Header & Info Banner -->
    <div class="p-3 sm:p-4 rounded-2xl sm:rounded-3xl border border-indigo-500/20 bg-indigo-500/5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2.5 sm:gap-3 shadow-lg" style="backdrop-filter: blur(20px);">
        <div class="flex items-center gap-2.5 sm:gap-3">
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-indigo-500/15 border border-indigo-500/30 flex items-center justify-center text-indigo-400 flex-shrink-0">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold text-white">Data Master Pegawai ASN (PNS & PPPK)</p>
                <p class="text-[10px] sm:text-[11px] text-slate-400 mt-0.5">Pegawai memiliki kewajiban absensi Apel Pagi Gabungan (Senin) serta acara Hari Penting kedinasan.</p>
            </div>
        </div>
        <div class="flex items-center gap-2 flex-shrink-0">
            <span class="text-[10px] sm:text-xs font-semibold px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                Total: {{ $pegawai->total() }} Pegawai
            </span>
        </div>
    </div>

    <!-- Search & Filter Card -->
    <div class="rounded-2xl sm:rounded-3xl border border-white/10 p-3 sm:p-4 shadow-xl" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
        <form method="GET" action="{{ route('admin.pegawai') }}" class="flex flex-col sm:flex-row gap-2.5 sm:gap-3">
            <div class="relative flex-1">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama pegawai, NIP, bidang, atau email..."
                    class="w-full pl-9 sm:pl-10 pr-3.5 sm:pr-4 py-2 sm:py-2.5 rounded-xl sm:rounded-2xl border border-white/10 bg-white/5 text-xs text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all"
                >
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 sm:px-5 py-2 sm:py-2.5 rounded-xl sm:rounded-2xl bg-cyan-400 hover:bg-cyan-300 text-slate-900 font-bold text-xs transition-all shadow-lg shadow-cyan-500/20">
                    Cari Pegawai
                </button>
                @if(request()->filled('search'))
                    <a href="{{ route('admin.pegawai') }}" class="px-2.5 sm:px-3 py-2 sm:py-2.5 rounded-xl sm:rounded-2xl border border-white/10 bg-white/5 text-slate-400 hover:text-white text-xs flex items-center justify-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Container Card (Responsive Dual View) -->
    <div class="rounded-2xl sm:rounded-3xl border border-white/10 shadow-xl overflow-hidden" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
        @if($pegawai->isEmpty())
            <div class="text-center py-12 sm:py-16 text-slate-500">
                <svg class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-2.5 sm:mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <p class="text-sm sm:text-base font-semibold text-white">Tidak Ada Data Pegawai</p>
                <p class="text-[11px] sm:text-xs text-slate-400 mt-1">Belum ada akun pegawai ASN yang sesuai dengan kata kunci pencarian.</p>
            </div>
        @else
            <!-- ── MOBILE CARD VIEW ── -->
            <div class="block lg:hidden divide-y divide-white/5">
                @foreach($pegawai as $p)
                <div class="p-3 sm:p-4 space-y-2.5 sm:space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0 flex-1">
                            @if($p->face_photo_path)
                                <button
                                    @click="modalImg = '{{ asset('storage/' . $p->face_photo_path) }}'; modalName = '{{ addslashes($p->name) }}'; modalDetails = 'NIP: {{ $p->nip ?? '-' }} • Terdaftar: {{ $p->face_registered_at ? $p->face_registered_at->format('d/m/Y H:i') : '-' }} WIB'; modalOpen = true"
                                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl overflow-hidden border border-indigo-400/30 shrink-0 relative group"
                                >
                                    <img src="{{ asset('storage/' . $p->face_photo_path) }}" class="w-full h-full object-cover" alt="Foto Wajah" onerror="this.style.display='none'">
                                </button>
                            @else
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-indigo-500/15 border border-indigo-500/30 flex items-center justify-center text-indigo-300 font-bold text-xs sm:text-sm shrink-0">
                                    {{ strtoupper(substr($p->name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="min-w-0 flex-1">
                                <h3 class="font-bold text-white text-xs sm:text-sm leading-tight truncate">{{ $p->name }}</h3>
                                <p class="text-[10px] sm:text-xs text-cyan-400 font-mono mt-0.5 truncate">NIP: {{ $p->nip ?? '-' }}</p>
                            </div>
                        </div>

                        <!-- Status Biometrik Badge -->
                        <div class="shrink-0 pl-1">
                            @if($p->hasFaceRegistered())
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[9px] sm:text-[10px] font-bold bg-emerald-400/20 text-emerald-300 border border-emerald-400/30 shrink-0 whitespace-nowrap">
                                    <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span>Wajah OK</span>
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[9px] sm:text-[10px] font-semibold bg-amber-400/20 text-amber-300 border border-amber-400/30 shrink-0 whitespace-nowrap">
                                    <span>Belum Wajah</span>
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Details Box -->
                    <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-3 bg-slate-900/60 border border-white/5 space-y-1 sm:space-y-1.5 text-[11px] sm:text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Bidang Penempatan:</span>
                            <span class="text-indigo-300 font-semibold text-right">{{ $p->bidang ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Email:</span>
                            <span class="text-slate-300 font-mono text-[10px] sm:text-[11px] text-right truncate max-w-[180px]">{{ $p->email }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Total Kehadiran:</span>
                            <span class="text-emerald-400 font-bold">{{ $p->attendances_count }} kali hadir</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="grid grid-cols-2 gap-2 pt-0.5 sm:pt-1">
                        @if($p->hasFaceRegistered())
                            <form method="POST" action="{{ route('admin.users.reset-face', $p->id) }}" data-siapel-confirm data-confirm-type="reset" data-confirm-title="Reset Biometrik Wajah" data-confirm-msg="Reset rekaman wajah pegawai {{ $p->name }}? Pegawai akan diminta merekam wajah baru saat absensi berikutnya." data-confirm-ok="Ya, Reset Wajah">
                                @csrf
                                <button type="submit" class="w-full py-1.5 sm:py-2 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-semibold text-amber-300 border border-amber-400/30 bg-amber-400/10 hover:bg-amber-400/20 transition-all text-center">
                                    Reset Wajah
                                </button>
                            </form>
                        @else
                            <div class="py-1.5 sm:py-2 text-center text-[10px] sm:text-[11px] text-slate-500 italic">Wajah belum ada</div>
                        @endif

                        <form method="POST" action="{{ route('admin.pegawai.delete', $p->id) }}" data-siapel-confirm data-confirm-type="danger" data-confirm-title="Hapus Akun Pegawai" data-confirm-msg="Hapus permanen akun pegawai {{ $p->name }}? Seluruh riwayat presensinya akan dibersihkan." data-confirm-ok="Ya, Hapus Pegawai">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full py-1.5 sm:py-2 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-semibold text-rose-400 border border-rose-400/30 bg-rose-400/10 hover:bg-rose-400/20 transition-all text-center">
                                Hapus Pegawai
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- ── DESKTOP TABLE VIEW ── -->
            <div class="hidden lg:block w-full">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-[11px] uppercase tracking-wider text-slate-400 bg-white/[0.02]">
                            <th class="py-3 px-4">Pegawai ASN</th>
                            <th class="py-3 px-4">NIP & Email</th>
                            <th class="py-3 px-4">Bidang Penempatan</th>
                            <th class="py-3 px-4 text-center">Status Wajah Biometrik</th>
                            <th class="py-3 px-4 text-center">Total Absen</th>
                            <th class="py-3 px-4 text-center">Aksi Pengelolaan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-sm">
                        @foreach($pegawai as $p)
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    @if($p->face_photo_path)
                                        <button
                                            @click="modalImg = '{{ asset('storage/' . $p->face_photo_path) }}'; modalName = '{{ addslashes($p->name) }}'; modalDetails = 'NIP: {{ $p->nip ?? '-' }} • Terdaftar: {{ $p->face_registered_at ? $p->face_registered_at->format('d/m/Y H:i') : '-' }} WIB'; modalOpen = true"
                                            class="w-10 h-10 rounded-xl overflow-hidden border border-indigo-400/30 flex-shrink-0 relative group"
                                            title="Klik untuk melihat foto wajah terdaftar"
                                        >
                                            <img src="{{ asset('storage/' . $p->face_photo_path) }}" class="w-full h-full object-cover" onerror="this.style.display='none'">
                                        </button>
                                    @else
                                        <div class="w-10 h-10 rounded-xl bg-indigo-500/15 border border-indigo-500/30 flex items-center justify-center text-indigo-300 font-bold text-xs flex-shrink-0">
                                            {{ strtoupper(substr($p->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-bold text-white text-xs leading-tight">{{ $p->name }}</p>
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-indigo-500/20 text-indigo-300 mt-1">
                                            Pegawai ASN
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <p class="text-xs font-mono font-bold text-cyan-300">{{ $p->nip ?? '-' }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $p->email }}</p>
                            </td>
                            <td class="py-3 px-4">
                                <span class="text-xs text-slate-200 font-medium">{{ $p->bidang ?? 'Dinas Kominfo Sumut' }}</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($p->hasFaceRegistered())
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-400/15 text-emerald-300 border border-emerald-400/25">
                                        <svg class="w-3 h-3 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        Terdaftar
                                    </span>
                                    @if($p->face_registered_at)
                                        <p class="text-[10px] text-slate-500 mt-0.5 font-mono">{{ $p->face_registered_at->format('d/m/Y') }}</p>
                                    @endif
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-amber-400/10 text-amber-300 border border-amber-400/20">
                                        Belum Rekam
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="font-mono text-xs font-bold text-emerald-400 bg-emerald-400/10 px-2 py-1 rounded-lg">
                                    {{ $p->attendances_count }} kehadiran
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    @if($p->hasFaceRegistered())
                                        <form method="POST" action="{{ route('admin.users.reset-face', $p->id) }}" data-siapel-confirm data-confirm-type="reset" data-confirm-title="Reset Biometrik Wajah" data-confirm-msg="Reset rekaman wajah {{ $p->name }}? Pegawai akan diminta merekam wajah baru saat absensi berikutnya." data-confirm-ok="Ya, Reset Wajah">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-semibold text-amber-300 border border-amber-400/25 bg-amber-400/10 hover:bg-amber-400/20 transition-all" title="Reset Biometrik Wajah">
                                                Reset Wajah
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('admin.pegawai.delete', $p->id) }}" data-siapel-confirm data-confirm-type="danger" data-confirm-title="Hapus Akun Pegawai" data-confirm-msg="Hapus permanen pegawai {{ $p->name }}? Seluruh riwayat presensinya akan dibersihkan." data-confirm-ok="Ya, Hapus Pegawai">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-rose-400/10 transition-colors" title="Hapus Pegawai">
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
            @if($pegawai->hasPages())
                <div class="p-4 border-t border-white/5 flex justify-center">
                    {{ $pegawai->links() }}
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
