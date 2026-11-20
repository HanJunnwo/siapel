@extends('layouts.app')

@section('title', 'Riwayat Absensi - Siapel')

@section('content')
<div class="min-h-screen flex flex-col pb-12">
    <!-- Header -->
    <header class="sticky top-0 z-10 px-4 py-3 flex items-center justify-between border-b border-white/10" style="background: rgba(9,13,22,0.9); backdrop-filter: blur(16px);">
        <div class="flex items-center gap-3">
            <a href="{{ route('user.dashboard') }}" class="p-2 rounded-xl text-slate-400 hover:text-white hover:bg-white/5 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-sm font-bold text-white">Riwayat Absensi</h1>
                <p class="text-[11px] text-slate-400">{{ $user->name }} • {{ ucfirst($user->tipe_user) }}</p>
            </div>
        </div>
        <a href="{{ route('user.dashboard') }}" class="text-xs text-cyan-400 hover:underline">Dashboard</a>
    </header>

    <div class="flex-1 w-full mx-auto px-4 py-4 space-y-3" style="max-width: 480px;">
        @if($attendances->isEmpty())
            <div class="rounded-2xl border border-white/10 p-8 text-center" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
                <div class="w-12 h-12 rounded-2xl bg-white/5 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <p class="text-sm font-semibold text-white">Belum Ada Riwayat</p>
                <p class="text-xs text-slate-400 mt-1">Anda belum memiliki catatan presensi di sistem.</p>
            </div>
        @else
            <div class="space-y-2.5">
                @foreach($attendances as $att)
                    <div class="rounded-2xl border border-white/10 p-3.5 flex items-center gap-3.5 transition-all hover:border-white/20" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
                        <!-- Foto Selfie -->
                        <div class="relative w-14 h-14 rounded-xl overflow-hidden bg-slate-800 border border-white/10 flex-shrink-0">
                            @if($att->foto_path)
                                <img src="{{ Storage::url($att->foto_path) }}" alt="Foto Selfie" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                            @endif
                        </div>

                        <!-- Info Presensi -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-bold text-white truncate">
                                    @if($att->jenis === 'apel')
                                        Apel Pagi Senin
                                    @elseif($att->jenis === 'hari_penting')
                                        {{ $att->importantDay?->nama_acara ?? 'Hari Penting' }}
                                    @else
                                        Absen Masuk Harian
                                    @endif
                                </span>
                            </div>

                            <p class="text-xs text-slate-400 mt-0.5">
                                {{ $att->tanggal->translatedFormat('l, d M Y') }}
                            </p>

                            <div class="flex items-center gap-2 mt-1 text-[11px] text-slate-500">
                                <span class="text-cyan-400 font-mono font-medium">{{ $att->checked_in_at->format('H:i:s') }} WIB</span>
                                <span>•</span>
                                <span class="text-emerald-400">Radius {{ number_format($att->jarak_meter, 0) }}m</span>
                            </div>
                        </div>

                        <!-- Badge -->
                        <div class="flex-shrink-0 text-right">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-400/15 text-emerald-300 border border-emerald-400/30">
                                ✓ Hadir
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $attendances->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
