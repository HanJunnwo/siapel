@extends('layouts.admin')

@section('title', 'Rekap Presensi - Siapel Admin')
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

    <!-- Action & Filter Bar (Fully Responsive) -->
    <div class="rounded-3xl border border-white/10 p-4 sm:p-5 space-y-4 no-print shadow-xl" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-sm sm:text-base font-bold text-white">Filter & Pencarian Laporan</h2>
                <p class="text-xs text-slate-400">Pilih rentang tanggal, jenis kegiatan, atau cari identitas</p>
            </div>
            <!-- Export & Print Buttons -->
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('admin.rekap.export', request()->query()) }}" class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl text-xs font-bold text-slate-900 bg-emerald-400 hover:bg-emerald-300 transition-all shadow-lg shadow-emerald-500/10">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Export CSV / Excel
                </a>
                <button onclick="window.print()" class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl text-xs font-semibold text-slate-200 border border-white/15 bg-white/5 hover:bg-white/10 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Cetak
                </button>
            </div>
        </div>

        <!-- Filter Form Grid (Wraps seamlessly on mobile) -->
        <form method="GET" action="{{ route('admin.rekap') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 pt-2 border-t border-white/5">
            <div>
                <label class="block text-[11px] font-semibold text-slate-400 mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" class="w-full px-3 py-2 rounded-xl border border-white/10 bg-white/5 text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all [color-scheme:dark]">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-slate-400 mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" class="w-full px-3 py-2 rounded-xl border border-white/10 bg-white/5 text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all [color-scheme:dark]">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-slate-400 mb-1">Jenis Absen</label>
                <select name="jenis" class="w-full px-3 py-2 rounded-xl border border-white/10 bg-white/5 text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all [color-scheme:dark]">
                    <option value="">Semua Jenis</option>
                    <option value="apel" {{ request('jenis') === 'apel' ? 'selected' : '' }}>Apel Senin</option>
                    <option value="hari_penting" {{ request('jenis') === 'hari_penting' ? 'selected' : '' }}>Hari Penting</option>
                    <option value="harian" {{ request('jenis') === 'harian' ? 'selected' : '' }}>Absen Harian</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-slate-400 mb-1">Tipe Peserta</label>
                <select name="tipe_user" class="w-full px-3 py-2 rounded-xl border border-white/10 bg-white/5 text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all [color-scheme:dark]">
                    <option value="">Semua Peserta</option>
                    <option value="pegawai" {{ request('tipe_user') === 'pegawai' ? 'selected' : '' }}>Pegawai ASN</option>
                    <option value="pemagang" {{ request('tipe_user') === 'pemagang' ? 'selected' : '' }}>Pemagang</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-slate-400 mb-1">Cari Nama / NIP / NIM</label>
                <div class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Kata kunci..." class="w-full px-3 py-2 rounded-xl border border-white/10 bg-white/5 text-xs text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-900 font-bold text-xs transition-all flex-shrink-0">
                        Cari
                    </button>
                    @if(request()->anyFilled(['tanggal_dari', 'tanggal_sampai', 'jenis', 'tipe_user', 'search']))
                        <a href="{{ route('admin.rekap') }}" class="px-2.5 py-2 rounded-xl border border-white/15 bg-white/5 text-slate-400 hover:text-white text-xs flex items-center justify-center" title="Reset Filter">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Data Container (Responsive Dual-view, Zero Sideways Scroll) -->
    <div class="rounded-3xl border border-white/10 shadow-xl overflow-hidden" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
        @if($attendances->isEmpty())
            <div class="text-center py-16 text-slate-500">
                <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p class="text-base font-semibold text-white">Tidak Ada Data Ditemukan</p>
                <p class="text-xs text-slate-400 mt-1">Coba sesuaikan filter atau rentang tanggal pencarian Anda.</p>
            </div>
        @else
            <!-- ── MOBILE CARD VIEW (No sideways scroll, 100% full width) ── -->
            <div class="block lg:hidden divide-y divide-white/5">
                @foreach($attendances as $att)
                <div class="p-4 space-y-3">
                    <div class="flex items-start gap-3">
                        <!-- Selfie Thumbnail -->
                        @if($att->foto_path)
                            <button
                                @click="modalImg = '{{ asset('storage/' . $att->foto_path) }}'; modalName = '{{ addslashes($att->user->name ?? '-') }}'; modalDetails = '{{ $att->tanggal->format('d/m/Y') }} • {{ $att->checked_in_at->format('H:i:s') }} WIB (Radius: {{ number_format($att->jarak_meter, 1) }}m)'; modalOpen = true"
                                class="w-14 h-14 rounded-2xl overflow-hidden border border-white/15 flex-shrink-0 relative group"
                            >
                                <img src="{{ asset('storage/' . $att->foto_path) }}" class="w-full h-full object-cover" alt="Selfie" onerror="this.style.display='none'">
                            </button>
                        @else
                            <div class="w-14 h-14 rounded-2xl bg-slate-800 border border-white/10 flex items-center justify-center font-bold text-xs text-cyan-400 flex-shrink-0">
                                {{ strtoupper(substr($att->user->name ?? 'U', 0, 1)) }}
                            </div>
                        @endif

                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-bold text-white text-sm leading-tight truncate">{{ $att->user->name ?? '-' }}</h3>
                                <!-- Badge Jenis -->
                                @switch($att->jenis)
                                    @case('apel')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-cyan-400/20 text-cyan-300 border border-cyan-400/30 flex-shrink-0">Apel</span>
                                        @break
                                    @case('hari_penting')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-400/20 text-amber-300 border border-amber-400/30 flex-shrink-0">Hari Penting</span>
                                        @break
                                    @case('harian')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-400/20 text-blue-300 border border-blue-400/30 flex-shrink-0">Harian</span>
                                        @break
                                @endswitch
                            </div>

                            <p class="text-xs text-slate-400 mt-0.5">
                                {{ $att->user?->isPegawai() ? 'ASN: ' . ($att->user->nip ?? '-') : 'NIM: ' . ($att->user->nim_nisn ?? '-') }}
                            </p>
                            <p class="text-[11px] text-cyan-400 mt-0.5">{{ $att->user->bidang ?? '-' }}</p>
                        </div>
                    </div>

                    <!-- Meta & Actions Bar -->
                    <div class="rounded-2xl p-2.5 bg-slate-900/60 border border-white/5 flex items-center justify-between text-xs">
                        <div>
                            <span class="text-white font-mono font-bold">{{ $att->checked_in_at->format('H:i:s') }} WIB</span>
                            <span class="text-slate-400 text-[11px] ml-1.5 font-mono">({{ $att->tanggal->format('d/m/Y') }})</span>
                            <span class="text-slate-500 text-[11px] ml-1 font-mono">· {{ number_format($att->jarak_meter, 0) }}m</span>
                        </div>
                        <form method="POST" action="{{ route('admin.rekap.delete', $att->id) }}" onsubmit="return confirm('Hapus data absensi ini?')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-rose-400 hover:text-rose-300 font-semibold px-2 py-1 rounded-lg hover:bg-rose-500/10 transition">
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
                            <th class="py-3 px-4">Foto</th>
                            <th class="py-3 px-4">Identitas Peserta</th>
                            <th class="py-3 px-4">Tipe & Bidang</th>
                            <th class="py-3 px-4">Jenis Presensi</th>
                            <th class="py-3 px-4">Tanggal & Jam (WIB)</th>
                            <th class="py-3 px-4">Jarak GPS</th>
                            <th class="py-3 px-4 text-center no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-sm">
                        @foreach($attendances as $att)
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <td class="py-3 px-4">
                                @if($att->foto_path)
                                    <button
                                        @click="modalImg = '{{ asset('storage/' . $att->foto_path) }}'; modalName = '{{ addslashes($att->user->name ?? '-') }}'; modalDetails = '{{ $att->tanggal->format('d/m/Y') }} • {{ $att->checked_in_at->format('H:i:s') }} WIB (Radius: {{ number_format($att->jarak_meter, 1) }}m)'; modalOpen = true"
                                        class="w-10 h-10 rounded-xl overflow-hidden border border-white/15 hover:border-cyan-400 transition-all block relative group"
                                    >
                                        <img src="{{ asset('storage/' . $att->foto_path) }}" class="w-full h-full object-cover" onerror="this.style.display='none'">
                                    </button>
                                @else
                                    <div class="w-10 h-10 rounded-xl bg-slate-800 border border-white/10 flex items-center justify-center font-bold text-xs text-cyan-400">
                                        {{ strtoupper(substr($att->user->name ?? 'U', 0, 1)) }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <p class="font-bold text-white text-xs">{{ $att->user->name ?? '-' }}</p>
                                <p class="text-[11px] text-slate-400 font-mono">
                                    {{ $att->user?->isPegawai() ? 'NIP: ' . ($att->user->nip ?? '-') : 'NIM: ' . ($att->user->nim_nisn ?? '-') }}
                                </p>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $att->user?->isPegawai() ? 'bg-purple-400/20 text-purple-300 border border-purple-400/30' : 'bg-cyan-400/20 text-cyan-300 border border-cyan-400/30' }}">
                                    {{ $att->user?->isPegawai() ? 'ASN' : 'Pemagang' }}
                                </span>
                                <p class="text-[11px] text-slate-400 mt-1">{{ $att->user->bidang ?? '-' }}</p>
                            </td>
                            <td class="py-3 px-4">
                                @switch($att->jenis)
                                    @case('apel')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-cyan-400/10 text-cyan-400 border border-cyan-400/20">Apel Pagi</span>
                                        @break
                                    @case('hari_penting')
                                        <div>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-400/10 text-amber-400 border border-amber-400/20">Hari Penting</span>
                                            @if($att->importantDay)
                                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $att->importantDay->nama_acara }}</p>
                                            @endif
                                        </div>
                                        @break
                                    @case('harian')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-400/10 text-blue-400 border border-blue-400/20">Harian</span>
                                        @break
                                @endswitch
                            </td>
                            <td class="py-3 px-4 font-mono text-xs">
                                <div class="text-white font-bold">{{ $att->checked_in_at->format('H:i:s') }} WIB</div>
                                <div class="text-slate-500 text-[11px]">{{ $att->tanggal->format('d/m/Y') }}</div>
                            </td>
                            <td class="py-3 px-4 font-mono text-xs text-slate-300">
                                <div>{{ number_format($att->jarak_meter, 1) }}m</div>
                                <div class="text-[10px] text-emerald-400 font-semibold flex items-center gap-1">
                                    <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span>Valid Geofence</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-center no-print">
                                <form method="POST" action="{{ route('admin.rekap.delete', $att->id) }}" onsubmit="return confirm('Hapus permanen data kehadiran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-rose-400/10 transition-colors" title="Hapus Presensi">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-white/5 no-print">
                {{ $attendances->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Preview Foto Selfie -->
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md" @click.self="modalOpen = false">
        <div class="rounded-3xl border border-white/10 p-5 max-w-sm w-full space-y-4 shadow-2xl" style="background: rgba(15,23,42,0.95);">
            <div class="flex items-center justify-between pb-2 border-b border-white/10">
                <div>
                    <h3 class="font-bold text-white text-sm" x-text="modalName"></h3>
                    <p class="text-xs text-slate-400 mt-0.5" x-text="modalDetails"></p>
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
@endsection
