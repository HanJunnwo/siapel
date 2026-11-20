@extends('layouts.admin')

@section('title', 'Rekap Absensi - Siapel Admin')
@section('page-title', 'Rekapitulasi Presensi')
@section('page-subtitle', 'Laporan dan verifikasi kehadiran seluruh pegawai dan pemagang')

@push('styles')
<style>
@media print {
    aside, header, nav, .no-print {
        display: none !important;
    }
    body, main {
        background: white !important;
        color: black !important;
    }
    table {
        color: black !important;
        border: 1px solid #ddd !important;
    }
    th, td {
        border: 1px solid #ddd !important;
        color: black !important;
    }
}
</style>
@endpush

@section('content')
<div class="space-y-5" x-data="{ modalOpen: false, modalImg: '', modalName: '', modalDetails: '' }">

    <!-- Action & Filter Bar -->
    <div class="rounded-2xl border border-white/10 p-5 space-y-4 no-print" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-white">Filter & Pencarian</h2>
                <p class="text-xs text-slate-400">Pilih rentang tanggal, jenis kegiatan, atau cari identitas</p>
            </div>
            <!-- Export & Print Buttons -->
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('admin.rekap.export', request()->query()) }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-900 bg-emerald-400 hover:bg-emerald-300 transition-all shadow-lg shadow-emerald-500/10">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Export ke CSV/Excel
                </a>
                <button onclick="window.print()" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-200 border border-white/15 bg-white/5 hover:bg-white/10 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Cetak Laporan
                </button>
            </div>
        </div>

        <!-- Filter Form -->
        <form method="GET" action="{{ route('admin.rekap') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 pt-2 border-t border-white/5">
            <!-- Dari Tanggal -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-400 mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" class="w-full px-3 py-2 rounded-xl border border-white/10 bg-white/5 text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all [color-scheme:dark]">
            </div>

            <!-- Sampai Tanggal -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-400 mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" class="w-full px-3 py-2 rounded-xl border border-white/10 bg-white/5 text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all [color-scheme:dark]">
            </div>

            <!-- Jenis Absen -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-400 mb-1">Jenis Absen</label>
                <select name="jenis" class="w-full px-3 py-2 rounded-xl border border-white/10 bg-white/5 text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all [color-scheme:dark]">
                    <option value="">Semua Jenis</option>
                    <option value="apel" {{ request('jenis') === 'apel' ? 'selected' : '' }}>Apel Senin</option>
                    <option value="hari_penting" {{ request('jenis') === 'hari_penting' ? 'selected' : '' }}>Hari Penting</option>
                    <option value="harian" {{ request('jenis') === 'harian' ? 'selected' : '' }}>Absen Harian</option>
                </select>
            </div>

            <!-- Tipe User -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-400 mb-1">Tipe Peserta</label>
                <select name="tipe_user" class="w-full px-3 py-2 rounded-xl border border-white/10 bg-white/5 text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all [color-scheme:dark]">
                    <option value="">Semua Peserta</option>
                    <option value="pegawai" {{ request('tipe_user') === 'pegawai' ? 'selected' : '' }}>Pegawai ASN</option>
                    <option value="pemagang" {{ request('tipe_user') === 'pemagang' ? 'selected' : '' }}>Pemagang</option>
                </select>
            </div>

            <!-- Search & Submit -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-400 mb-1">Cari Nama / NIP / NIM</label>
                <div class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik kata kunci..." class="w-full px-3 py-2 rounded-xl border border-white/10 bg-white/5 text-xs text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all">
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-900 font-semibold text-xs transition-all">
                        Cari
                    </button>
                    @if(request()->anyFilled(['tanggal_dari', 'tanggal_sampai', 'jenis', 'tipe_user', 'search']))
                        <a href="{{ route('admin.rekap') }}" class="px-2.5 py-2 rounded-xl border border-white/15 bg-white/5 text-slate-400 hover:text-white text-xs flex items-center justify-center">✕</a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Data Table Card -->
    <div class="rounded-2xl border border-white/10 shadow-xl overflow-hidden" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
        @if($attendances->isEmpty())
            <div class="text-center py-16 text-slate-500">
                <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p class="text-base font-semibold text-white">Tidak Ada Data Ditemukan</p>
                <p class="text-xs text-slate-400 mt-1">Coba sesuaikan filter atau rentang tanggal pencarian Anda.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-[11px] uppercase tracking-wider text-slate-400 bg-white/[0.02]">
                            <th class="py-3 px-4">Foto</th>
                            <th class="py-3 px-4">Identitas Peserta</th>
                            <th class="py-3 px-4">Tipe & Bidang</th>
                            <th class="py-3 px-4">Jenis Presensi</th>
                            <th class="py-3 px-4">Tanggal & Jam (WIB)</th>
                            <th class="py-3 px-4">Jarak Radius</th>
                            <th class="py-3 px-4 text-center no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-sm">
                        @foreach($attendances as $att)
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <!-- Foto -->
                            <td class="py-3 px-4">
                                @if($att->foto_path)
                                    <button
                                        @click="modalImg = '{{ Storage::url($att->foto_path) }}'; modalName = '{{ addslashes($att->user->name ?? '-') }}'; modalDetails = '{{ $att->tanggal->format('d/m/Y') }} • {{ $att->checked_in_at->format('H:i:s') }} WIB (Radius: {{ number_format($att->jarak_meter, 1) }}m)'; modalOpen = true"
                                        class="w-10 h-10 rounded-xl overflow-hidden border border-white/15 hover:border-cyan-400 transition-all group relative block"
                                    >
                                        <img src="{{ Storage::url($att->foto_path) }}" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-cyan-500/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                        </div>
                                    </button>
                                @else
                                    <div class="w-10 h-10 rounded-xl bg-slate-800 border border-white/10 flex items-center justify-center text-slate-600 text-xs">-</div>
                                @endif
                            </td>

                            <!-- Identitas -->
                            <td class="py-3 px-4">
                                <p class="font-bold text-white">{{ $att->user->name ?? '-' }}</p>
                                <p class="text-xs text-slate-400 font-mono">{{ $att->user->nip ?? $att->user->nim_nisn ?? '-' }}</p>
                            </td>

                            <!-- Tipe & Bidang -->
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $att->user?->isPegawai() ? 'bg-cyan-400/15 text-cyan-300 border border-cyan-400/30' : 'bg-amber-400/15 text-amber-300 border border-amber-400/30' }}">
                                    {{ ucfirst($att->user->tipe_user ?? '-') }}
                                </span>
                                <p class="text-xs text-slate-400 mt-1 truncate max-w-[140px]">{{ $att->user->bidang ?? '-' }}</p>
                            </td>

                            <!-- Jenis -->
                            <td class="py-3 px-4">
                                @if($att->jenis === 'apel')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-emerald-400/15 text-emerald-300 border border-emerald-400/30">Apel Senin</span>
                                @elseif($att->jenis === 'hari_penting')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-purple-400/15 text-purple-300 border border-purple-400/30">
                                        {{ $att->importantDay?->nama_acara ?? 'Hari Penting' }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-blue-400/15 text-blue-300 border border-blue-400/30">Absen Harian</span>
                                @endif
                            </td>

                            <!-- Tanggal & Jam -->
                            <td class="py-3 px-4 font-mono text-xs">
                                <p class="text-white">{{ $att->tanggal->format('d/m/Y') }}</p>
                                <p class="text-slate-400">{{ $att->checked_in_at->format('H:i:s') }} WIB</p>
                            </td>

                            <!-- Jarak Radius -->
                            <td class="py-3 px-4">
                                <span class="text-xs font-semibold text-emerald-400 bg-emerald-400/10 border border-emerald-400/20 px-2 py-0.5 rounded-full">
                                    {{ number_format($att->jarak_meter, 1) }}m
                                </span>
                            </td>

                            <!-- Aksi -->
                            <td class="py-3 px-4 text-center no-print">
                                <form method="POST" action="{{ route('admin.rekap.delete', $att) }}" onsubmit="return confirm('Hapus catatan presensi ini permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-slate-500 hover:text-rose-400 hover:bg-rose-400/10 transition-colors" title="Hapus Data">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-4 border-t border-white/5 no-print">
                {{ $attendances->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Preview Foto Selfie -->
    <div
        x-show="modalOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md"
        style="display: none;"
    >
        <div @click.away="modalOpen = false" class="rounded-2xl border border-white/15 bg-slate-900 max-w-sm w-full p-4 space-y-3 shadow-2xl">
            <div class="flex items-center justify-between pb-2 border-b border-white/10">
                <div>
                    <h3 x-text="modalName" class="font-bold text-white text-sm"></h3>
                    <p x-text="modalDetails" class="text-xs text-slate-400"></p>
                </div>
                <button @click="modalOpen = false" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-white/5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="aspect-[3/4] rounded-xl overflow-hidden bg-black border border-white/10">
                <img :src="modalImg" class="w-full h-full object-cover">
            </div>
        </div>
    </div>

</div>
@endsection
