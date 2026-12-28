@extends('layouts.admin')

@section('title', 'Edit Hari Penting - Siapel Admin')
@section('page-title', 'Edit Hari Penting')
@section('page-subtitle', 'Perbarui detail jadwal upacara atau hari besar')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">

    <div class="flex items-center gap-3">
        <a href="{{ route('admin.hari-penting.index') }}" class="p-2 rounded-xl text-slate-400 hover:text-white hover:bg-white/5 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h2 class="text-base font-bold text-white">Edit: {{ $hariPenting->nama_acara }}</h2>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-xl border border-rose-400/40 bg-rose-400/10 space-y-1">
            @foreach($errors->all() as $err)
                <p class="text-xs text-rose-300">• {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <div class="rounded-2xl border border-white/10 p-6 shadow-xl" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
        <form method="POST" action="{{ route('admin.hari-penting.update', $hariPenting) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Nama Acara / Upacara</label>
                <input type="text" name="nama_acara" value="{{ old('nama_acara', $hariPenting->nama_acara) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Tanggal Acara</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', $hariPenting->tanggal->format('Y-m-d')) }}" min="{{ now('Asia/Jakarta')->toDateString() }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all [color-scheme:dark]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Jam Buka Absen (WIB)</label>
                    <input type="time" name="jam_mulai" value="{{ old('jam_mulai', substr($hariPenting->jam_mulai, 0, 5)) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all [color-scheme:dark]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Jam Tutup Absen (WIB)</label>
                    <input type="time" name="jam_selesai" value="{{ old('jam_selesai', substr($hariPenting->jam_selesai, 0, 5)) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all [color-scheme:dark]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Target Peserta</label>
                <select name="target_user" required class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all [color-scheme:dark]">
                    <option value="semua" {{ old('target_user', $hariPenting->target_user) === 'semua' ? 'selected' : '' }}>Seluruh SDM (ASN, Pemagang & Tenaga Ahli)</option>
                    <option value="pegawai_saja" {{ old('target_user', $hariPenting->target_user) === 'pegawai_saja' ? 'selected' : '' }}>Khusus Pegawai ASN Saja</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Pengingat Email Otomatis</label>
                @php
                    $selectedReminder = old('reminder_days', $hariPenting->reminder_days ?? '1');
                @endphp
                <select name="reminder_days" class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all [color-scheme:dark]">
                    <option value="1" {{ $selectedReminder === '1' ? 'selected' : '' }}>H-1 (1 Hari Sebelum Acara)</option>
                    <option value="2" {{ $selectedReminder === '2' ? 'selected' : '' }}>H-2 (2 Hari Sebelum Acara)</option>
                    <option value="2,1" {{ $selectedReminder === '2,1' ? 'selected' : '' }}>H-2 &amp; H-1 (2 Hari &amp; 1 Hari Sebelumnya)</option>
                    <option value="none" {{ $selectedReminder === 'none' ? 'selected' : '' }}>Tidak Ada Pengingat Otomatis</option>
                </select>
                <p class="text-[11px] text-slate-500 mt-1">User yang memiliki email terdaftar akan otomatis dikirimi email pengingat sebelum tanggal acara.</p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Keterangan / Dresscode (Opsional)</label>
                <textarea name="keterangan" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all">{{ old('keterangan', $hariPenting->keterangan) }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-white/5">
                <a href="{{ route('admin.hari-penting.index') }}" class="px-4 py-2.5 rounded-xl border border-white/10 text-xs font-semibold text-slate-300 hover:text-white transition-all">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-900 font-bold text-xs transition-all shadow-lg shadow-cyan-500/10">
                    Perbarui Jadwal
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
