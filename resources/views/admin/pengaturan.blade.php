@extends('layouts.admin')

@section('title', 'Pengaturan Sistem - Siapel Admin')
@section('page-title', 'Pengaturan Sistem')
@section('page-subtitle', 'Konfigurasi geofencing kantor, jam kerja, dan kode akses registrasi ASN')

@section('content')
<div class="max-w-3xl mx-auto space-y-6" x-data="officeSettings()">

    @if($errors->any())
        <div class="p-4 rounded-xl border border-rose-400/40 bg-rose-400/10 space-y-1">
            @foreach($errors->all() as $err)
                <p class="text-xs text-rose-300">• {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.pengaturan.update') }}" class="space-y-6">
        @csrf

        <!-- 1. Geofencing & Koordinat Kantor -->
        <div class="rounded-2xl border border-white/10 p-6 shadow-xl space-y-4" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-white/5">
                <div>
                    <h3 class="text-sm font-bold text-white flex items-center gap-2">
                        <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Titik Lokasi Kantor & Geofence
                    </h3>
                    <p class="text-xs text-slate-400">Pusat absensi Dinas Komunikasi dan Informatika Provinsi Sumatera Utara</p>
                </div>

                <!-- Tombol Ambil Lokasi Saya Saat Ini -->
                <button
                    type="button"
                    @click="getCurrentLocation()"
                    :disabled="isLocating"
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold text-cyan-300 border border-cyan-400/30 bg-cyan-400/10 hover:bg-cyan-400/20 transition-all flex-shrink-0"
                >
                    <svg x-show="!isLocating" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <svg x-show="isLocating" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span x-text="isLocating ? 'Mendeteksi GPS...' : '📍 Ambil Lokasi Saya Saat Ini'"></span>
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Latitude Kantor</label>
                    <input type="text" name="kantor_lat" x-model="lat" required class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 font-mono text-sm text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Longitude Kantor</label>
                    <input type="text" name="kantor_lng" x-model="lng" required class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 font-mono text-sm text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Batas Radius Presensi Maksimal (Meter)</label>
                <div class="relative">
                    <input type="number" name="radius_maksimal" value="{{ old('radius_maksimal', $settings['radius_maksimal']) }}" min="5" max="5000" required class="w-full px-3.5 py-2.5 pr-16 rounded-xl border border-white/10 bg-white/5 font-mono text-sm text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 transition-all">
                    <div class="absolute inset-y-0 right-3 flex items-center text-xs text-slate-400 pointer-events-none">Meter</div>
                </div>
                <p class="text-[11px] text-slate-500 mt-1">Default 50 meter. Presensi di luar jarak ini akan otomatis ditolak oleh backend (Haversine).</p>
            </div>
        </div>

        <!-- 2. Kode Akses Registrasi Pegawai -->
        <div class="rounded-2xl border border-white/10 p-6 shadow-xl space-y-4" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <div class="pb-3 border-b border-white/5">
                <h3 class="text-sm font-bold text-white flex items-center gap-2">
                    <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    Kode Akses Pegawai ASN (Token Rahasia)
                </h3>
                <p class="text-xs text-slate-400">Kode verifikasi yang wajib dimasukkan ASN saat mendaftar akun</p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Token Registrasi Pegawai</label>
                <input type="text" name="kode_akses_pegawai" value="{{ old('kode_akses_pegawai', $settings['kode_akses_pegawai']) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-purple-400/30 bg-purple-400/5 font-mono font-bold text-sm text-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-400 transition-all">
                <p class="text-[11px] text-slate-500 mt-1">Hanya berikan kode ini kepada ASN sah di lingkungan Dinas Kominfo Sumut untuk mencegah registrasi liar.</p>
            </div>
        </div>

        <!-- 3. Konfigurasi Jam Kerja Absensi (WIB) -->
        <div class="rounded-2xl border border-white/10 p-6 shadow-xl space-y-4" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <div class="pb-3 border-b border-white/5">
                <h3 class="text-sm font-bold text-white flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Jadwal Jam Absensi Real-Time WIB
                </h3>
                <p class="text-xs text-slate-400">Seluruh waktu mengikuti zona waktu Indonesia Bagian Barat (Asia/Jakarta)</p>
            </div>

            <!-- Jam Apel Pagi -->
            <div class="space-y-2">
                <p class="text-xs font-semibold text-cyan-300 uppercase tracking-wider">Absen Apel Pagi Senin (Pegawai & Pemagang)</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Jam Buka Apel</label>
                        <input type="time" name="apel_jam_mulai" value="{{ old('apel_jam_mulai', $settings['apel_jam_mulai']) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 font-mono text-sm text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 [color-scheme:dark]">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Jam Tutup Apel</label>
                        <input type="time" name="apel_jam_selesai" value="{{ old('apel_jam_selesai', $settings['apel_jam_selesai']) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 font-mono text-sm text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 [color-scheme:dark]">
                    </div>
                </div>
            </div>

            <!-- Jam Harian Pemagang -->
            <div class="space-y-2 pt-2 border-t border-white/5">
                <p class="text-xs font-semibold text-blue-300 uppercase tracking-wider">Absen Harian Masuk (Khusus Pemagang)</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Jam Buka Harian</label>
                        <input type="time" name="jam_absen_harian_mulai" value="{{ old('jam_absen_harian_mulai', $settings['jam_absen_harian_mulai']) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 font-mono text-sm text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 [color-scheme:dark]">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Jam Tutup Harian</label>
                        <input type="time" name="jam_absen_harian_selesai" value="{{ old('jam_absen_harian_selesai', $settings['jam_absen_harian_selesai']) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 font-mono text-sm text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 [color-scheme:dark]">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <button type="submit" class="px-6 py-3 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-900 font-bold text-sm transition-all shadow-lg shadow-cyan-500/10">
                Simpan Seluruh Pengaturan
            </button>
        </div>
    </form>

</div>
@endsection

@push('scripts')
<script>
function officeSettings() {
    return {
        lat: '{{ $settings['kantor_lat'] }}',
        lng: '{{ $settings['kantor_lng'] }}',
        isLocating: false,

        getCurrentLocation() {
            if (!navigator.geolocation) {
                alert('Browser Anda tidak mendukung fitur Geolocation.');
                return;
            }

            this.isLocating = true;
            navigator.geolocation.getCurrentPosition(
                pos => {
                    this.lat = pos.coords.latitude.toFixed(7);
                    this.lng = pos.coords.longitude.toFixed(7);
                    this.isLocating = false;
                },
                err => {
                    this.isLocating = false;
                    alert('Gagal mengambil lokasi GPS: ' + err.message + '. Pastikan izin lokasi aktif.');
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        }
    }
}
</script>
@endpush
