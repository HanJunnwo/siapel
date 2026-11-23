@extends('layouts.admin')

@section('title', 'Pengaturan Sistem - Siapel Admin')
@section('page-title', 'Pengaturan Sistem')
@section('page-subtitle', 'Konfigurasi geofencing kantor, jam kerja, dan kode akses registrasi ASN')

@push('styles')
<!-- Leaflet CSS for Map Picker -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<style>
    .leaflet-container {
        background-color: #0b1120 !important;
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif !important;
    }
    /* Dark Cyberpunk Theme Filter for OpenStreetMap Tiles */
    .leaflet-tile {
        filter: brightness(0.6) invert(1) contrast(2.8) hue-rotate(205deg) saturate(0.2) !important;
    }
    .leaflet-popup-content-wrapper, .leaflet-popup-tip {
        background: rgba(15, 23, 42, 0.95) !important;
        backdrop-filter: blur(16px);
        color: #f8fafc !important;
        border: 1px solid rgba(255, 255, 255, 0.15) !important;
        border-radius: 14px !important;
    }
    .leaflet-control-zoom a {
        background: rgba(15, 23, 42, 0.9) !important;
        color: #22d3ee !important;
        border: 1px solid rgba(255, 255, 255, 0.15) !important;
    }
    /* Custom User Pin (No Default Leaflet Border) */
    .admin-user-pin {
        background: transparent !important;
        border: none !important;
    }
    .geofence-tooltip {
        background: rgba(15, 23, 42, 0.95) !important;
        border: 1px solid rgba(34, 211, 238, 0.5) !important;
        color: #22d3ee !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        border-radius: 8px !important;
        padding: 4px 10px !important;
        box-shadow: 0 4px 14px rgba(0,0,0,0.6) !important;
    }
    .geofence-tooltip::before {
        border-top-color: rgba(34, 211, 238, 0.5) !important;
    }

    /* ── Animasi Lingkaran Geofence Utama (Pulse + Putar Garis Putus-putus) ── */
    @keyframes geofenceGlow {
        0% {
            stroke-opacity: 0.95;
            stroke-width: 3.5px;
            fill-opacity: 0.16;
        }
        50% {
            stroke-opacity: 0.45;
            stroke-width: 2px;
            fill-opacity: 0.28;
        }
        100% {
            stroke-opacity: 0.95;
            stroke-width: 3.5px;
            fill-opacity: 0.16;
        }
    }
    @keyframes dashRotate {
        from { stroke-dashoffset: 0; }
        to   { stroke-dashoffset: -48; }
    }
    .geofence-circle-main {
        animation: geofenceGlow 2.5s ease-in-out infinite, dashRotate 4s linear infinite !important;
        stroke: #22d3ee !important;
        fill: #06b6d4 !important;
        stroke-dasharray: 8, 6 !important;
        filter: drop-shadow(0 0 10px rgba(34, 211, 238, 0.75)) !important;
    }

    /* ── Animasi Gelombang Radar Konsentris ── */
    @keyframes radarWaveAnim {
        0% {
            stroke-opacity: 0.85;
            stroke-width: 2.5px;
            fill-opacity: 0.05;
        }
        50% {
            stroke-opacity: 0.25;
            stroke-width: 4px;
            fill-opacity: 0.18;
        }
        100% {
            stroke-opacity: 0.85;
            stroke-width: 2.5px;
            fill-opacity: 0.05;
        }
    }
    .geofence-circle-wave {
        animation: radarWaveAnim 2s ease-in-out infinite !important;
        stroke: #38bdf8 !important;
        fill: #0ea5e9 !important;
        stroke-dasharray: 4, 4 !important;
    }

    /* Distance edge callout pill */
    .distance-callout-pill {
        background: transparent !important;
        border: none !important;
    }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="officeSettings()" x-init="initMap()">

    @if($errors->any())
        <div class="p-4 rounded-2xl border border-rose-400/40 bg-rose-400/10 space-y-1">
            @foreach($errors->all() as $err)
                <p class="text-xs text-rose-300">• {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.pengaturan.update') }}" class="space-y-6">
        @csrf

        <!-- 1. Geofencing & Koordinat Kantor -->
        <div class="rounded-3xl border border-white/10 p-4 sm:p-6 shadow-xl space-y-4" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-white/5">
                <div>
                    <h3 class="text-sm font-bold text-white flex items-center gap-2">
                        <svg class="w-4 h-4 text-cyan-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Titik Lokasi Kantor & Geofence
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Pusat absensi Dinas Komunikasi dan Informatika Provinsi Sumatera Utara</p>
                </div>

                <!-- Tombol Ambil Lokasi Saya Saat Ini -->
                <button
                    type="button"
                    @click="getCurrentLocation()"
                    :disabled="isLocating"
                    class="inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl text-xs font-semibold text-cyan-300 border border-cyan-400/30 bg-cyan-400/10 hover:bg-cyan-400/20 transition-all flex-shrink-0 w-full sm:w-auto"
                >
                    <svg x-show="!isLocating" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <svg x-show="isLocating" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span x-text="isLocating ? 'Mendeteksi GPS...' : '📍 Ambil Lokasi Saya Saat Ini'"></span>
                </button>
            </div>

            <!-- Interactive Map Picker (OpenStreetMap Zero Watermark) -->
            <div class="space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-300 font-semibold flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                        Peta Geofence Interaktif (Geser Pin Orang 👤 untuk Mengubah Titik Kantor)
                    </span>
                    <span class="text-[11px] text-cyan-400 font-mono font-bold">Jangkauan: <span x-text="radius + ' meter'"></span></span>
                </div>

                <div class="relative w-full rounded-2xl overflow-hidden border border-white/15 bg-slate-950 shadow-inner" style="height: 420px; min-height: 420px; width: 100%;">
                    <div id="adminMap" style="height: 420px; min-height: 420px; width: 100%;" class="z-0"></div>

                    <!-- Tombol Cepat: Fokuskan Peta ke Seluruh Lingkaran Radius -->
                    <button
                        type="button"
                        @click="fitToCircle()"
                        title="Sesuaikan zoom peta agar seluruh lingkaran radius terlihat"
                        class="absolute top-2 right-2 z-10 px-3 py-1.5 rounded-xl bg-slate-900/90 border border-cyan-400/40 text-[11px] font-semibold text-cyan-300 hover:bg-cyan-950 hover:border-cyan-300 flex items-center gap-1.5 shadow-lg backdrop-blur-md transition-all active:scale-95"
                    >
                        <svg class="w-3.5 h-3.5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span>Fokuskan ke Lingkaran</span>
                    </button>

                    <!-- Petunjuk Geser Pin di Bawah Kiri -->
                    <div class="absolute bottom-2 left-2 z-10 px-3 py-1.5 rounded-xl bg-slate-900/90 border border-white/10 text-[10px] sm:text-xs text-cyan-300 flex items-center gap-1.5 backdrop-blur-md">
                        <span>💡 Geser pin 👤 atau klik peta untuk memindahkan lokasi pusat</span>
                    </div>

                    <!-- Badge Indikator Jangkauan di Bawah Kanan -->
                    <div class="absolute bottom-2 right-2 z-10 hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-900/90 border border-cyan-500/30 text-[11px] text-slate-200 backdrop-blur-md">
                        <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 animate-ping"></span>
                        <span>Area Sah: <strong class="text-cyan-300 font-mono" x-text="radius + ' m'"></strong></span>
                    </div>
                </div>
            </div>

            <!-- Pengaturan Cepat Preset Radius -->
            <div class="space-y-2 pt-1">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-300 font-semibold flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Pilihan Cepat Radius Presensi
                    </span>
                    <span class="text-slate-400 text-[11px]">Klik untuk langsung terapkan & zoom peta</span>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" @click="setPresetRadius(50)"
                        :class="radius === 50 ? 'bg-cyan-500/25 border-cyan-400 text-cyan-200 font-bold ring-1 ring-cyan-400/50' : 'bg-white/5 border-white/10 text-slate-300 hover:bg-white/10'"
                        class="px-3 py-1.5 rounded-xl border text-xs transition-all flex items-center gap-1.5">
                        <span>🏢</span> 50m (Standar Kantor)
                    </button>
                    <button type="button" @click="setPresetRadius(100)"
                        :class="radius === 100 ? 'bg-cyan-500/25 border-cyan-400 text-cyan-200 font-bold ring-1 ring-cyan-400/50' : 'bg-white/5 border-white/10 text-slate-300 hover:bg-white/10'"
                        class="px-3 py-1.5 rounded-xl border text-xs transition-all flex items-center gap-1.5">
                        <span>🏛️</span> 100m (Kompleks Diskominfo)
                    </button>
                    <button type="button" @click="setPresetRadius(150)"
                        :class="radius === 150 ? 'bg-cyan-500/25 border-cyan-400 text-cyan-200 font-bold ring-1 ring-cyan-400/50' : 'bg-white/5 border-white/10 text-slate-300 hover:bg-white/10'"
                        class="px-3 py-1.5 rounded-xl border text-xs transition-all flex items-center gap-1.5">
                        150m
                    </button>
                    <button type="button" @click="setPresetRadius(200)"
                        :class="radius === 200 ? 'bg-cyan-500/25 border-cyan-400 text-cyan-200 font-bold ring-1 ring-cyan-400/50' : 'bg-white/5 border-white/10 text-slate-300 hover:bg-white/10'"
                        class="px-3 py-1.5 rounded-xl border text-xs transition-all flex items-center gap-1.5">
                        200m
                    </button>
                    <button type="button" @click="setPresetRadius(500)"
                        :class="radius === 500 ? 'bg-cyan-500/25 border-cyan-400 text-cyan-200 font-bold ring-1 ring-cyan-400/50' : 'bg-white/5 border-white/10 text-slate-300 hover:bg-white/10'"
                        class="px-3 py-1.5 rounded-xl border text-xs transition-all flex items-center gap-1.5">
                        500m (Area Luas)
                    </button>
                </div>
            </div>

            <!-- Slider Interaktif Radius -->
            <div class="p-3.5 rounded-2xl bg-white/[0.03] border border-white/5 space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-300 font-medium">Geser Slider untuk Melihat Perubahan Lingkaran di Peta:</span>
                    <span class="text-cyan-400 font-mono font-bold text-sm" x-text="radius + ' Meter'"></span>
                </div>
                <input
                    type="range"
                    min="10"
                    max="1000"
                    step="5"
                    :value="radius <= 1000 ? radius : 1000"
                    @input="onSliderChange($event.target.value)"
                    class="w-full h-2 bg-slate-800 rounded-lg appearance-none cursor-pointer accent-cyan-400"
                >
                <div class="flex justify-between text-[10px] text-slate-500 font-mono">
                    <span>10m (Sangat Ketat)</span>
                    <span>50m (Standar)</span>
                    <span>100m (Kompleks)</span>
                    <span>300m</span>
                    <span>500m</span>
                    <span>1.000m (1 km)</span>
                </div>
            </div>

            <!-- Form Koordinat & Radius (Responsive Grid) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 pt-1">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Latitude Kantor</label>
                    <input
                        type="text"
                        name="kantor_lat"
                        x-model="lat"
                        @input="onManualCoordChange()"
                        required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 text-xs text-white font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all"
                    >
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Longitude Kantor</label>
                    <input
                        type="text"
                        name="kantor_lng"
                        x-model="lng"
                        @input="onManualCoordChange()"
                        required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 text-xs text-white font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all"
                    >
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Batas Radius Presensi (Meter)</label>
                    <div class="relative">
                        <input
                            type="number"
                            name="radius_maksimal"
                            x-model.number="radius"
                            @input="onRadiusChange()"
                            min="1"
                            max="100000"
                            required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 text-xs text-white font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all pr-14"
                        >
                        <span class="absolute right-3.5 top-2.5 text-xs text-slate-500 font-mono">Meter</span>
                    </div>
                </div>
            </div>

            <!-- Penjelasan Cakupan Area Presensi -->
            <div class="p-3.5 sm:p-4 rounded-2xl bg-cyan-950/30 border border-cyan-500/20 text-xs text-slate-300 space-y-1.5">
                <div class="flex items-center gap-2 text-cyan-300 font-bold">
                    <svg class="w-4 h-4 text-cyan-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Informasi Jangkauan Presensi</span>
                </div>
                <p class="leading-relaxed">
                    • <strong>Area Lingkaran Biru:</strong> Menunjukkan area sah presensi sejauh <strong class="text-cyan-300" x-text="radius + ' meter'"></strong> dari titik pin orang 👤 (diameter cakupan $\approx$ <span class="font-mono text-cyan-300" x-text="(radius * 2) + ' m'"></span>).
                </p>
                <p class="leading-relaxed">
                    • <strong>Status Presensi User:</strong> Pegawai / Pemagang yang berada <em>di dalam</em> lingkaran ini dapat melakukan absensi. Di luar batas lingkaran ini, absensi otomatis ditolak oleh sistem.
                </p>
            </div>
        </div>

        <!-- 2. Jam Buka-Tutup Presensi -->
        <div class="rounded-3xl border border-white/10 p-4 sm:p-6 shadow-xl space-y-4" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <div class="pb-3 border-b border-white/5">
                <h3 class="text-sm font-bold text-white flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Jadwal & Jam Presensi (WIB)
                </h3>
                <p class="text-xs text-slate-400 mt-0.5">Konfigurasi waktu buka dan tutup absensi otomatis</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Apel Pagi -->
                <div class="p-4 rounded-2xl border border-white/5 bg-white/[0.02] space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-cyan-300">Apel Pagi Gabungan</span>
                        <span class="text-[10px] text-slate-400 px-2 py-0.5 rounded-full bg-cyan-400/10 border border-cyan-400/20">Hari Senin</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">Jam Buka</label>
                            <input type="time" name="apel_jam_mulai" value="{{ old('apel_jam_mulai', $settings['apel_jam_mulai']) }}" required class="w-full px-3 py-2 rounded-xl border border-white/10 bg-white/5 text-xs text-white font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all [color-scheme:dark]">
                        </div>
                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">Jam Tutup</label>
                            <input type="time" name="apel_jam_selesai" value="{{ old('apel_jam_selesai', $settings['apel_jam_selesai']) }}" required class="w-full px-3 py-2 rounded-xl border border-white/10 bg-white/5 text-xs text-white font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all [color-scheme:dark]">
                        </div>
                    </div>
                </div>

                <!-- Harian Pemagang -->
                <div class="p-4 rounded-2xl border border-white/5 bg-white/[0.02] space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-emerald-300">Absen Harian Pemagang</span>
                        <span class="text-[10px] text-slate-400 px-2 py-0.5 rounded-full bg-emerald-400/10 border border-emerald-400/20">Senin - Jumat</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">Jam Buka</label>
                            <input type="time" name="jam_absen_harian_mulai" value="{{ old('jam_absen_harian_mulai', $settings['jam_absen_harian_mulai']) }}" required class="w-full px-3 py-2 rounded-xl border border-white/10 bg-white/5 text-xs text-white font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all [color-scheme:dark]">
                        </div>
                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">Jam Tutup</label>
                            <input type="time" name="jam_absen_harian_selesai" value="{{ old('jam_absen_harian_selesai', $settings['jam_absen_harian_selesai']) }}" required class="w-full px-3 py-2 rounded-xl border border-white/10 bg-white/5 text-xs text-white font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all [color-scheme:dark]">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Token Registrasi Pegawai ASN -->
        <div class="rounded-3xl border border-white/10 p-4 sm:p-6 shadow-xl space-y-4" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <div class="pb-3 border-b border-white/5">
                <h3 class="text-sm font-bold text-white flex items-center gap-2">
                    <svg class="w-4 h-4 text-purple-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    Kode Akses Registrasi Pegawai ASN
                </h3>
                <p class="text-xs text-slate-400 mt-0.5">Token rahasia yang wajib diisi saat pendaftaran akun ASN untuk mencegah akun liar</p>
            </div>

            <div class="max-w-md">
                <label class="block text-xs font-semibold text-slate-300 mb-1">Kode Akses Token</label>
                <div class="relative">
                    <input
                        type="text"
                        name="kode_akses_pegawai"
                        value="{{ old('kode_akses_pegawai', $settings['kode_akses_pegawai']) }}"
                        required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-purple-400/30 bg-purple-500/5 text-xs text-purple-300 font-mono font-bold focus:outline-none focus:ring-1 focus:ring-purple-400 transition-all tracking-wider"
                    >
                </div>
                <p class="text-[11px] text-slate-400 mt-1">Hanya berikan token ini kepada pegawai resmi Diskominfo Sumut.</p>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end pt-2">
            <button type="submit" class="w-full sm:w-auto px-8 py-3.5 rounded-2xl text-xs sm:text-sm font-bold text-slate-900 bg-cyan-400 hover:bg-cyan-300 transition-all shadow-lg shadow-cyan-500/20">
                Simpan Seluruh Pengaturan
            </button>
        </div>
    </form>

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
function officeSettings() {
    return {
        lat: '{{ old('kantor_lat', $settings['kantor_lat']) }}',
        lng: '{{ old('kantor_lng', $settings['kantor_lng']) }}',
        radius: {{ old('radius_maksimal', $settings['radius_maksimal']) }},
        isLocating: false,

        map: null,
        marker: null,
        circle: null,
        radarWave: null,
        radiusLine: null,
        radiusPillMarker: null,

        calcEdgePoint(centerLat, centerLng, radiusMeters) {
            // 45 derajat Timur Laut (North-East) dari titik pusat
            const dLat = (radiusMeters * 0.7071) / 110574;
            const dLng = (radiusMeters * 0.7071) / (111320 * Math.cos(centerLat * Math.PI / 180));
            return [centerLat + dLat, centerLng + dLng];
        },

        initMap() {
            this.$nextTick(() => {
                const mapEl = document.getElementById('adminMap');
                if (!mapEl || this.map) return;

                const centerLat = parseFloat(this.lat) || 3.5952;
                const centerLng = parseFloat(this.lng) || 98.6722;

                this.map = L.map('adminMap', {
                    center: [centerLat, centerLng],
                    zoom: 17,
                    zoomControl: true
                });

                // OpenStreetMap Standard Tiles (Zero API key required, 100% free uptime)
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors • Diskominfo Sumut',
                    maxZoom: 19
                }).addTo(this.map);

                // Custom User/Person Pin Icon (Pengganti Logo Bangunan)
                const userIconHtml = `
                    <div class="relative flex items-center justify-center cursor-grab active:cursor-grabbing" style="width:44px;height:48px;">
                        <!-- Pulse Outer Ring -->
                        <div class="absolute -top-1 -left-1 w-12 h-12 rounded-full bg-cyan-400/25 animate-ping pointer-events-none"></div>
                        <!-- Person Avatar Pin Container -->
                        <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-cyan-500 via-teal-400 to-emerald-400 p-[2px] shadow-xl shadow-cyan-500/60 backdrop-blur-md flex items-center justify-center hover:scale-110 transition-transform">
                            <div class="w-full h-full rounded-[14px] bg-slate-900 flex items-center justify-center border border-white/20">
                                <!-- User / Person SVG Icon -->
                                <svg class="w-5 h-5 text-cyan-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                </svg>
                            </div>
                        </div>
                        <!-- Pin Pointer Arrow Below -->
                        <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-2.5 h-2.5 bg-cyan-400 rotate-45 border-r border-b border-cyan-200"></div>
                    </div>
                `;
                const userDivIcon = L.divIcon({
                    html: userIconHtml,
                    className: 'admin-user-pin',
                    iconSize: [44, 48],
                    iconAnchor: [22, 46]
                });

                this.marker = L.marker([centerLat, centerLng], {
                    icon: userDivIcon,
                    draggable: true
                }).addTo(this.map);

                this.marker.bindPopup(`
                    <div class="p-1 text-center font-sans">
                        <div class="text-xs font-bold text-cyan-400">Titik Pusat Presensi 👤</div>
                        <div class="text-[10px] text-slate-300 mt-0.5">Geser pin ini untuk memindahkan pusat kantor</div>
                    </div>
                `);

                // 1. Geofence Circle Utama (Animasi Glow & Berputar)
                this.circle = L.circle([centerLat, centerLng], {
                    radius: this.radius,
                    color: '#22d3ee',
                    fillColor: '#06b6d4',
                    fillOpacity: 0.22,
                    weight: 3,
                    dashArray: '8, 6',
                    className: 'geofence-circle-main'
                }).addTo(this.map);

                // 2. Gelombang Radar Konsentris Animasi
                this.radarWave = L.circle([centerLat, centerLng], {
                    radius: Math.max(5, this.radius * 0.75),
                    color: '#38bdf8',
                    fillColor: '#0284c7',
                    fillOpacity: 0.1,
                    weight: 2,
                    dashArray: '4, 4',
                    className: 'geofence-circle-wave'
                }).addTo(this.map);

                // 3. Garis Indikator Jarak dari Pin ke Tepi Lingkaran
                const edgePos = this.calcEdgePoint(centerLat, centerLng, this.radius);
                this.radiusLine = L.polyline([[centerLat, centerLng], edgePos], {
                    color: '#38bdf8',
                    weight: 2,
                    dashArray: '4, 4',
                    opacity: 0.9
                }).addTo(this.map);

                // 4. Badge Jarak di Tepi Lingkaran
                const pillHtml = `
                    <div style="transform: translate(-50%, -50%);" class="px-2.5 py-1 rounded-full bg-slate-900/95 border-2 border-cyan-400 text-cyan-300 font-mono text-[11px] font-bold shadow-xl shadow-cyan-500/40 backdrop-blur-md flex items-center gap-1.5 whitespace-nowrap">
                        <span class="w-2 h-2 rounded-full bg-cyan-400 animate-ping"></span>
                        <span>Radius: <strong class="text-white" id="pillRadiusVal">${this.radius} m</strong></span>
                    </div>
                `;
                this.radiusPillMarker = L.marker(edgePos, {
                    icon: L.divIcon({
                        html: pillHtml,
                        className: 'distance-callout-pill',
                        iconSize: [130, 30],
                        iconAnchor: [65, 15]
                    }),
                    interactive: false
                }).addTo(this.map);

                this.updateCircleTooltip();

                // Event Drag Marker
                this.marker.on('drag', (e) => {
                    const pos = e.target.getLatLng();
                    this.lat = pos.lat.toFixed(7);
                    this.lng = pos.lng.toFixed(7);
                    this.updateRadiusVisuals();
                });

                this.marker.on('dragend', (e) => {
                    const pos = e.target.getLatLng();
                    this.lat = pos.lat.toFixed(7);
                    this.lng = pos.lng.toFixed(7);
                    this.updateRadiusVisuals();
                });

                // Event Click on Map
                this.map.on('click', (e) => {
                    const pos = e.latlng;
                    this.lat = pos.lat.toFixed(7);
                    this.lng = pos.lng.toFixed(7);
                    this.updateRadiusVisuals();
                });

                // Auto-fit zoom to display the entire circle boundary if radius is reasonable
                setTimeout(() => {
                    if (this.map) {
                        this.map.invalidateSize();
                        if (this.radius <= 3000) {
                            this.fitToCircle();
                        }
                    }
                }, 350);
            });
        },

        updateRadiusVisuals() {
            const lat = parseFloat(this.lat) || 3.5952;
            const lng = parseFloat(this.lng) || 98.6722;
            const r = parseFloat(this.radius) || 50;

            if (this.circle) {
                this.circle.setLatLng([lat, lng]);
                this.circle.setRadius(r);
            }
            if (this.radarWave) {
                this.radarWave.setLatLng([lat, lng]);
                this.radarWave.setRadius(Math.max(5, r * 0.75));
            }
            if (this.marker) {
                this.marker.setLatLng([lat, lng]);
            }

            const edge = this.calcEdgePoint(lat, lng, r);
            if (this.radiusLine) {
                this.radiusLine.setLatLngs([[lat, lng], edge]);
            }
            if (this.radiusPillMarker) {
                this.radiusPillMarker.setLatLng(edge);
                const pillVal = document.getElementById('pillRadiusVal');
                if (pillVal) pillVal.textContent = `${r} m`;
            }
            this.updateCircleTooltip();
        },

        fitToCircle() {
            if (this.map && this.circle) {
                const bounds = this.circle.getBounds();
                this.map.fitBounds(bounds, {
                    padding: [45, 45],
                    maxZoom: 18,
                    animate: true
                });
            }
        },

        setPresetRadius(val) {
            this.radius = parseInt(val);
            this.onRadiusChange();
            this.fitToCircle();
        },

        onSliderChange(val) {
            this.radius = parseInt(val);
            this.onRadiusChange();
        },

        onManualCoordChange() {
            this.updateRadiusVisuals();
            const lat = parseFloat(this.lat);
            const lng = parseFloat(this.lng);
            if (!isNaN(lat) && !isNaN(lng) && this.map) {
                this.map.setView([lat, lng], this.map.getZoom(), { animate: true });
            }
        },

        onRadiusChange() {
            this.updateRadiusVisuals();
        },

        updateCircleTooltip() {
            if (this.circle) {
                this.circle.unbindTooltip();
                this.circle.bindTooltip(`Jangkauan Absensi Sah: ${this.radius} Meter dari Pusat`, {
                    permanent: false,
                    direction: 'top',
                    className: 'geofence-tooltip'
                });
            }
        },

        getCurrentLocation() {
            if (!navigator.geolocation) {
                alert('Browser Anda tidak mendukung fitur Geolocation GPS.');
                return;
            }

            this.isLocating = true;
            navigator.geolocation.getCurrentPosition(
                pos => {
                    this.lat = pos.coords.latitude.toFixed(7);
                    this.lng = pos.coords.longitude.toFixed(7);
                    this.isLocating = false;
                    this.updateRadiusVisuals();
                    this.fitToCircle();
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
