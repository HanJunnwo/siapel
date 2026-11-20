@extends('layouts.admin')

@section('title', 'Monitoring Pemagang - Siapel Admin')
@section('page-title', 'Monitoring Pemagang')
@section('page-subtitle', 'Kelola data peserta magang, masa aktif, dan auto-cleanup berkas')

@section('content')
<div class="space-y-5">

    <!-- Header & Info Banner -->
    <div class="p-4 rounded-2xl border border-cyan-400/20 bg-cyan-400/5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-cyan-400/15 border border-cyan-400/30 flex items-center justify-center text-cyan-400 flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-white">Mekanisme Auto-Delete Aktif (00:00 WIB & Fallback)</p>
                <p class="text-[11px] text-slate-400">Pemagang yang masa magangnya berakhir akan otomatis dihapus permanen beserta seluruh berkas foto selfienya demi efisiensi storage.</p>
            </div>
        </div>
        <span class="text-xs font-semibold px-3 py-1 rounded-full bg-cyan-400/20 text-cyan-300 border border-cyan-400/30 flex-shrink-0">
            Total: {{ $pemagang->total() }} Peserta
        </span>
    </div>

    <!-- Data Table Card -->
    <div class="rounded-2xl border border-white/10 shadow-xl overflow-hidden" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
        @if($pemagang->isEmpty())
            <div class="text-center py-16 text-slate-500">
                <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <p class="text-base font-semibold text-white">Tidak Ada Pemagang Aktif</p>
                <p class="text-xs text-slate-400 mt-1">Belum ada peserta magang yang terdaftar di sistem.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-[11px] uppercase tracking-wider text-slate-400 bg-white/[0.02]">
                            <th class="py-3 px-4">Nama Pemagang</th>
                            <th class="py-3 px-4">Institusi & Bidang</th>
                            <th class="py-3 px-4">Periode Magang</th>
                            <th class="py-3 px-4">Sisa Masa Aktif</th>
                            <th class="py-3 px-4 text-center">Total Absen</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-sm">
                        @foreach($pemagang as $intern)
                        @php
                            $sisaHari = $intern->sisaHariMagang();
                        @endphp
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <!-- Nama -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg bg-amber-400/15 border border-amber-400/30 flex items-center justify-center text-amber-300 font-bold text-xs flex-shrink-0">
                                        {{ strtoupper(substr($intern->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-white">{{ $intern->name }}</p>
                                        <p class="text-xs text-slate-400 font-mono">NIM: {{ $intern->nim_nisn ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Asal & Bidang -->
                            <td class="py-3.5 px-4">
                                <p class="text-xs font-medium text-white">{{ $intern->asal_sekolah ?? '-' }}</p>
                                <p class="text-[11px] text-cyan-400 mt-0.5">{{ $intern->bidang }}</p>
                            </td>

                            <!-- Periode -->
                            <td class="py-3.5 px-4 font-mono text-xs text-slate-300">
                                <div>{{ $intern->tanggal_mulai_magang ? $intern->tanggal_mulai_magang->format('d/m/Y') : '-' }}</div>
                                <div class="text-slate-500 text-[11px]">s.d. {{ $intern->tanggal_selesai_magang ? $intern->tanggal_selesai_magang->format('d/m/Y') : '-' }}</div>
                            </td>

                            <!-- Sisa Hari -->
                            <td class="py-3.5 px-4">
                                @if($sisaHari === null)
                                    <span class="text-xs text-slate-500">-</span>
                                @elseif($sisaHari === 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-400/20 text-rose-300 border border-rose-400/30">
                                        Masa Habis (Siap Hapus)
                                    </span>
                                @elseif($sisaHari <= 7)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-400/20 text-amber-300 border border-amber-400/30">
                                        ⚠️ Sisa {{ $sisaHari }} Hari
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-400/20 text-emerald-300 border border-emerald-400/30">
                                        Sisa {{ $sisaHari }} Hari
                                    </span>
                                @endif
                            </td>

                            <!-- Total Absen -->
                            <td class="py-3.5 px-4 text-center font-mono text-xs font-semibold text-white">
                                {{ $intern->attendances_count }} kali
                            </td>

                            <!-- Aksi -->
                            <td class="py-3.5 px-4 text-center">
                                <form method="POST" action="{{ route('admin.pemagang.delete', $intern) }}" onsubmit="return confirm('Hapus permanen pemagang {{ $intern->name }}? Seluruh foto dan riwayat absensi akan dibersihkan dari server.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-semibold text-rose-400 border border-rose-400/30 bg-rose-400/10 hover:bg-rose-400/20 transition-all" title="Hapus Pemagang">
                                        Hapus Manual
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-white/5">
                {{ $pemagang->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
