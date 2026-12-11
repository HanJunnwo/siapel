@extends('layouts.admin')

@section('title', 'Pengaturan Sistem - Siapel Admin')
@section('page-title', 'Pengaturan Sistem')
@section('page-subtitle', 'Konfigurasi geofencing kantor, jam kerja, dan kode akses registrasi ASN')

@push('styles')
<!-- Leaflet CSS for Map Picker -->
<link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}" />
<script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
<style>
    .leaflet-container {
        background-color: #0b1120 !important;
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif !important;
    }
    /* Dark Cyberpunk Theme Filter for OpenStreetMap Tiles */
    .leaflet-tile {
        filter: brightness(0.6) invert(1) contrast(2.8) hue-rotate(205deg) saturate(0.2) !important;
    }
    /* Light Mode Tile Filter & Container */
    html.light .leaflet-tile {
        filter: none !important;
    }
    html.light .leaflet-container {
        background-color: #f8fafc !important;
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
    /* Admin Map User Pin (Dark Mode Default) */
    .admin-pin-inner {
        background-color: #0b1120;
        border-color: rgba(255, 255, 255, 0.2);
    }
    .admin-pin-icon {
        color: #67e8f9;
    }
    .admin-pin-arrow {
        background-color: #22d3ee;
        border-color: #a5f3fc;
    }

    /* Admin Map User Pin (Light Mode - Bright, Clean & High-Contrast) */
    html.light .admin-pin-border {
        background: linear-gradient(135deg, #0284c7, #06b6d4, #10b981) !important;
        box-shadow: 0 4px 16px rgba(2, 132, 199, 0.4) !important;
    }
    html.light .admin-pin-inner {
        background-color: #ffffff !important;
        border-color: #cbd5e1 !important;
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.06) !important;
    }
    html.light .admin-pin-icon {
        color: #0284c7 !important;
    }
    html.light .admin-pin-arrow {
        background-color: #0284c7 !important;
        border-color: #ffffff !important;
    }
    html.light .admin-pin-pulse {
        background-color: rgba(2, 132, 199, 0.25) !important;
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
    .geofence-distance-pill {
        background: rgba(15, 23, 42, 0.96) !important;
        border: 2px solid #22d3ee !important;
        color: #67e8f9 !important;
        box-shadow: 0 4px 14px rgba(0,0,0,0.6), 0 0 12px rgba(34,211,238,0.25) !important;
    }
    .geofence-distance-pill .pill-val {
        color: #ffffff !important;
    }
    .geofence-distance-pill .pill-dot {
        background-color: #22d3ee !important;
    }
    html.light .geofence-distance-pill {
        background: #ffffff !important;
        border: 2px solid #0284c7 !important;
        color: #0369a1 !important;
        box-shadow: 0 4px 16px rgba(2, 132, 199, 0.25) !important;
    }
    html.light .geofence-distance-pill .pill-val {
        color: #0f172a !important;
    }
    html.light .geofence-distance-pill .pill-dot {
        background-color: #0284c7 !important;
    }

    /* Light Mode Overrides for Geofence UI */
    html.light .btn-get-location {
        background-color: #f0f9ff !important;
        border-color: #0284c7 !important;
        color: #0369a1 !important;
        font-weight: 700 !important;
    }
    html.light .btn-get-location:hover {
        background-color: #e0f2fe !important;
        color: #0c4a6e !important;
    }
    html.light .btn-fit-circle {
        background: rgba(255, 255, 255, 0.95) !important;
        border: 1px solid #cbd5e1 !important;
        color: #0369a1 !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06) !important;
    }
    html.light .btn-fit-circle:hover {
        background: #f8fafc !important;
        border-color: #0284c7 !important;
    }
    html.light .admin-map-area-badge {
        background: rgba(255, 255, 255, 0.95) !important;
        border: 1px solid #0284c7 !important;
        color: #0369a1 !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06) !important;
    }
    html.light .admin-map-area-badge strong {
        color: #0f172a !important;
    }
    html.light .geofence-tooltip {
        background: #ffffff !important;
        border: 1px solid #0284c7 !important;
        color: #0369a1 !important;
        box-shadow: 0 4px 14px rgba(2,132,199,0.15) !important;
    }
    html.light .geofence-tooltip::before {
        border-top-color: #0284c7 !important;
    }
    html.light .btn-primary-action {
        background: #0284c7 !important;
        color: #ffffff !important;
        box-shadow: 0 4px 16px rgba(2, 132, 199, 0.3) !important;
    }
    html.light .btn-primary-action:hover {
        background: #0369a1 !important;
        color: #ffffff !important;
    }

    /* Hide Leaflet watermark & attribution bar permanently */
    .leaflet-control-attribution {
        display: none !important;
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
    }

    /* ── Time & Date Input Styling (Dark & Light Mode) ── */
    .time-input-wrapper {
        position: relative;
        display: block;
        width: 100%;
    }
    .time-input-field {
        color-scheme: dark !important;
        color: #f8fafc !important;
        position: relative;
        cursor: pointer;
    }
    /* Indicator MUST be completely invisible in ALL modes so only our custom SVG icon shows */
    .time-input-field::-webkit-calendar-picker-indicator,
    html.dark .time-input-field::-webkit-calendar-picker-indicator,
    html:not(.light) .time-input-field::-webkit-calendar-picker-indicator,
    html.light .time-input-field::-webkit-calendar-picker-indicator,
    html.light input[type="time"].time-input-field::-webkit-calendar-picker-indicator {
        position: absolute !important;
        right: 0 !important;
        top: 0 !important;
        width: 40px !important;
        height: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        opacity: 0 !important;
        background: transparent !important;
        color: transparent !important;
        cursor: pointer !important;
        z-index: 2 !important;
        -webkit-appearance: none !important;
    }
    .time-input-field::-webkit-datetime-edit,
    .time-input-field::-webkit-datetime-edit-fields-wrapper,
    .time-input-field::-webkit-datetime-edit-text,
    .time-input-field::-webkit-datetime-edit-hour,
    .time-input-field::-webkit-datetime-edit-minute,
    .time-input-field::-webkit-datetime-edit-ampm-field {
        color: #f8fafc !important;
    }
    .time-input-field:focus {
        border-color: #22d3ee !important;
        box-shadow: 0 0 0 1px #22d3ee !important;
    }
    .time-picker-icon-btn {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff !important;
        transition: color 0.2s ease;
    }
    .time-picker-icon-btn svg {
        stroke: #ffffff !important;
    }
    .time-input-wrapper:hover .time-picker-icon-btn,
    .time-input-wrapper:focus-within .time-picker-icon-btn {
        color: #38bdf8 !important;
    }
    .time-input-wrapper:hover .time-picker-icon-btn svg,
    .time-input-wrapper:focus-within .time-picker-icon-btn svg {
        stroke: #38bdf8 !important;
    }

    html.light .time-input-field {
        background-color: #ffffff !important;
        border-color: #cbd5e1 !important;
        color: #0f172a !important;
        color-scheme: light !important;
    }
    html.light .time-input-field::-webkit-datetime-edit,
    html.light .time-input-field::-webkit-datetime-edit-fields-wrapper,
    html.light .time-input-field::-webkit-datetime-edit-text,
    html.light .time-input-field::-webkit-datetime-edit-hour,
    html.light .time-input-field::-webkit-datetime-edit-minute,
    html.light .time-input-field::-webkit-datetime-edit-ampm-field {
        color: #0f172a !important;
    }
    html.light .time-picker-icon-btn {
        color: #0284c7 !important;
    }
    html.light .time-picker-icon-btn svg {
        stroke: #0284c7 !important;
    }
    html.light .time-input-wrapper:hover .time-picker-icon-btn,
    html.light .time-input-wrapper:focus-within .time-picker-icon-btn {
        color: #0369a1 !important;
    }
    html.light .time-input-wrapper:hover .time-picker-icon-btn svg,
    html.light .time-input-wrapper:focus-within .time-picker-icon-btn svg {
        stroke: #0369a1 !important;
    }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto space-y-4 sm:space-y-6" x-data="officeSettings()" x-init="initMap(); initThemeListener()">

    @if($errors->any())
        <div class="p-3 sm:p-4 rounded-xl sm:rounded-2xl border border-rose-400/40 bg-rose-400/10 space-y-1">
            @foreach($errors->all() as $err)
                <p class="text-xs text-rose-300">• {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.pengaturan.update') }}" class="space-y-4 sm:space-y-6">
        @csrf

        <!-- 1. Geofencing & Koordinat Kantor -->
        <div class="rounded-2xl sm:rounded-3xl border border-white/10 p-3.5 sm:p-6 shadow-xl space-y-3 sm:space-y-4" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3 pb-3 border-b border-white/5">
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-white flex items-center gap-1.5 sm:gap-2">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-cyan-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Titik Lokasi Kantor & Geofence
                    </h3>
                    <p class="text-[11px] sm:text-xs text-slate-400 mt-0.5">Pusat absensi Dinas Komunikasi dan Informatika Provinsi Sumatera Utara</p>
                </div>

                <!-- Tombol Ambil Lokasi Saya Saat Ini -->
                <button
                    type="button"
                    @click="getCurrentLocation()"
                    :disabled="isLocating"
                    class="btn-get-location inline-flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-3.5 py-2 sm:py-2.5 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-semibold text-cyan-300 border border-cyan-400/30 bg-cyan-400/10 hover:bg-cyan-400/20 transition-all flex-shrink-0 w-full sm:w-auto"
                >
                    <svg x-show="!isLocating" class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <svg x-show="isLocating" class="w-3.5 h-3.5 sm:w-4 sm:h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span x-text="isLocating ? 'Mendeteksi GPS...' : 'Ambil Lokasi Saat Ini'"></span>
                </button>
            </div>

            <!-- Interactive Map Picker (OpenStreetMap Zero Watermark) -->
            <div class="space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-300 font-semibold flex items-center gap-1.5 sm:gap-2">
                        <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                        Peta Geofence Presensi Kantor
                    </span>
                    <span class="text-[10px] sm:text-[11px] text-cyan-400 font-mono font-bold">Jangkauan: <span x-text="radius + ' meter'"></span></span>
                </div>

                <div class="relative w-full rounded-xl sm:rounded-2xl overflow-hidden border border-white/15 bg-slate-950 shadow-inner h-[280px] min-h-[280px] sm:h-[400px] sm:min-h-[400px]">
                    <div id="adminMap" class="w-full h-full z-0"></div>

                    <!-- Tombol Cepat: Fokuskan Peta ke Seluruh Lingkaran Radius -->
                    <button
                        type="button"
                        @click="fitToCircle()"
                        title="Sesuaikan zoom peta agar seluruh lingkaran radius terlihat"
                        class="btn-fit-circle absolute top-2 right-2 z-10 px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-lg sm:rounded-xl bg-slate-900/90 border border-cyan-400/40 text-[10px] sm:text-[11px] font-semibold text-cyan-300 hover:bg-cyan-950 hover:border-cyan-300 flex items-center gap-1.5 shadow-lg backdrop-blur-md transition-all active:scale-95"
                    >
                        <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span>Fokuskan ke Lingkaran</span>
                    </button>

                    <!-- Badge Indikator Jangkauan di Bawah Kanan -->
                    <div class="admin-map-area-badge absolute bottom-2 right-2 z-10 hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-900/90 border border-cyan-500/30 text-[11px] text-slate-200 backdrop-blur-md">
                        <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 animate-ping"></span>
                        <span>Area Sah: <strong class="text-cyan-300 font-mono" x-text="radius + ' m'"></strong></span>
                    </div>
                </div>
            </div>

            <!-- Form Koordinat & Radius (Responsive Grid) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5 sm:gap-3.5 pt-1">
                <div>
                    <label class="block text-[11px] sm:text-xs font-semibold text-slate-300 mb-1">Latitude Kantor</label>
                    <input
                        type="text"
                        name="kantor_lat"
                        x-model="lat"
                        @input="onManualCoordChange()"
                        required
                        class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-xs text-white font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all"
                    >
                </div>
                <div>
                    <label class="block text-[11px] sm:text-xs font-semibold text-slate-300 mb-1">Longitude Kantor</label>
                    <input
                        type="text"
                        name="kantor_lng"
                        x-model="lng"
                        @input="onManualCoordChange()"
                        required
                        class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-xs text-white font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all"
                    >
                </div>
                <div>
                    <label class="block text-[11px] sm:text-xs font-semibold text-slate-300 mb-1">Batas Radius Presensi (Meter)</label>
                    <div class="relative">
                        <input
                            type="number"
                            name="radius_maksimal"
                            x-model.number="radius"
                            @input="onRadiusChange()"
                            min="1"
                            max="100000"
                            required
                            class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-xs text-white font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all pr-14"
                        >
                        <span class="absolute right-3.5 top-2 text-xs text-slate-500 font-mono">Meter</span>
                    </div>
                </div>
            </div>
            <p class="text-[10px] sm:text-[11px] text-slate-400">Presensi di luar radius ini otomatis ditolak oleh validasi sistem backend.</p>
        </div>

        <!-- 2. Jam Buka-Tutup Presensi -->
        <div class="rounded-2xl sm:rounded-3xl border border-white/10 p-3.5 sm:p-6 shadow-xl space-y-3 sm:space-y-4" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <div class="pb-2.5 sm:pb-3 border-b border-white/5">
                <h3 class="text-xs sm:text-sm font-bold text-white flex items-center gap-1.5 sm:gap-2">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Jadwal & Jam Presensi (WIB)
                </h3>
                <p class="text-[11px] sm:text-xs text-slate-400 mt-0.5">Konfigurasi waktu buka dan tutup absensi otomatis</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
                <!-- Apel Pagi -->
                <div class="p-3 sm:p-4 rounded-xl sm:rounded-2xl border border-white/5 bg-white/[0.02] space-y-2.5 sm:space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-cyan-300">Apel Pagi Gabungan</span>
                        <span class="text-[9px] sm:text-[10px] text-cyan-300 font-semibold px-2 py-0.5 rounded-full bg-cyan-400/10 border border-cyan-400/25">Hari Senin</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[10px] sm:text-[11px] text-slate-300 font-medium mb-1">Jam Buka</label>
                            <div class="time-input-wrapper relative">
                                <input type="time" name="apel_jam_mulai" value="{{ old('apel_jam_mulai', $settings['apel_jam_mulai']) }}" required class="time-input-field w-full px-2.5 py-1.5 sm:px-3 sm:py-2 pr-8 sm:pr-9 rounded-lg sm:rounded-xl border border-white/10 bg-slate-900/70 text-xs text-white font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all cursor-pointer">
                                <div class="time-picker-icon-btn">
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 3"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] sm:text-[11px] text-slate-300 font-medium mb-1">Jam Tutup</label>
                            <div class="time-input-wrapper relative">
                                <input type="time" name="apel_jam_selesai" value="{{ old('apel_jam_selesai', $settings['apel_jam_selesai']) }}" required class="time-input-field w-full px-2.5 py-1.5 sm:px-3 sm:py-2 pr-8 sm:pr-9 rounded-lg sm:rounded-xl border border-white/10 bg-slate-900/70 text-xs text-white font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all cursor-pointer">
                                <div class="time-picker-icon-btn">
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 3"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pt-2 border-t border-white/5">
                        <label class="block text-[10px] sm:text-[11px] text-amber-300 font-medium mb-1">Waktu Tenggang / Toleransi Terlambat (Menit)</label>
                        <div class="flex items-center gap-2">
                            <input type="number" name="apel_tenggang_menit" min="0" max="120" value="{{ old('apel_tenggang_menit', $settings['apel_tenggang_menit'] ?? 15) }}" required class="w-24 px-2.5 py-1.5 sm:px-3 sm:py-2 rounded-lg sm:rounded-xl border border-amber-400/25 bg-slate-900/70 text-xs text-amber-300 font-mono focus:outline-none focus:ring-1 focus:ring-amber-400 transition-all">
                            <span class="text-[10px] sm:text-[11px] text-slate-400">menit setelah Jam Tutup (0 = tanpa tenggang)</span>
                        </div>
                    </div>
                </div>

                <!-- Harian Pemagang (Absen Masuk & Absen Keluar) -->
                <div class="p-3 sm:p-4 rounded-xl sm:rounded-2xl border border-white/5 bg-white/[0.02] space-y-3 sm:space-y-3.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-emerald-300">Absen Harian Pemagang</span>
                        <span class="text-[9px] sm:text-[10px] text-emerald-300 font-semibold px-2 py-0.5 rounded-full bg-emerald-400/10 border border-emerald-400/25">Senin - Jumat</span>
                    </div>

                    <!-- Absen Masuk -->
                    <div class="space-y-1.5">
                        <span class="block text-[10px] sm:text-[11px] font-semibold text-emerald-300/90">Absen Masuk</span>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[10px] sm:text-[11px] text-slate-300 font-medium mb-1">Jam Buka</label>
                                <div class="time-input-wrapper relative">
                                    <input type="time" name="jam_absen_harian_mulai" value="{{ old('jam_absen_harian_mulai', $settings['jam_absen_harian_mulai']) }}" required class="time-input-field w-full px-2.5 py-1.5 sm:px-3 sm:py-2 pr-8 sm:pr-9 rounded-lg sm:rounded-xl border border-white/10 bg-slate-900/70 text-xs text-white font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all cursor-pointer">
                                    <div class="time-picker-icon-btn">
                                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 3"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] sm:text-[11px] text-slate-300 font-medium mb-1">Jam Tutup</label>
                                <div class="time-input-wrapper relative">
                                    <input type="time" name="jam_absen_harian_selesai" value="{{ old('jam_absen_harian_selesai', $settings['jam_absen_harian_selesai']) }}" required class="time-input-field w-full px-2.5 py-1.5 sm:px-3 sm:py-2 pr-8 sm:pr-9 rounded-lg sm:rounded-xl border border-white/10 bg-slate-900/70 text-xs text-white font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all cursor-pointer">
                                    <div class="time-picker-icon-btn">
                                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 3"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Absen Keluar -->
                    <div class="space-y-1.5 pt-2 border-t border-white/5">
                        <span class="block text-[10px] sm:text-[11px] font-semibold text-cyan-300/90">Absen Keluar</span>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[10px] sm:text-[11px] text-slate-300 font-medium mb-1">Jam Buka</label>
                                <div class="time-input-wrapper relative">
                                    <input type="time" name="jam_absen_keluar_mulai" value="{{ old('jam_absen_keluar_mulai', $settings['jam_absen_keluar_mulai']) }}" required class="time-input-field w-full px-2.5 py-1.5 sm:px-3 sm:py-2 pr-8 sm:pr-9 rounded-lg sm:rounded-xl border border-white/10 bg-slate-900/70 text-xs text-white font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all cursor-pointer">
                                    <div class="time-picker-icon-btn">
                                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 3"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] sm:text-[11px] text-slate-300 font-medium mb-1">Jam Tutup</label>
                                <div class="time-input-wrapper relative">
                                    <input type="time" name="jam_absen_keluar_selesai" value="{{ old('jam_absen_keluar_selesai', $settings['jam_absen_keluar_selesai']) }}" required class="time-input-field w-full px-2.5 py-1.5 sm:px-3 sm:py-2 pr-8 sm:pr-9 rounded-lg sm:rounded-xl border border-white/10 bg-slate-900/70 text-xs text-white font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all cursor-pointer">
                                    <div class="time-picker-icon-btn">
                                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 3"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Token Registrasi Pegawai ASN -->
        <div class="rounded-2xl sm:rounded-3xl border border-white/10 p-3.5 sm:p-6 shadow-xl space-y-3 sm:space-y-4" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <div class="pb-2.5 sm:pb-3 border-b border-white/5">
                <h3 class="text-xs sm:text-sm font-bold text-white flex items-center gap-1.5 sm:gap-2">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-purple-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    Kode Akses Registrasi Pegawai ASN
                </h3>
                <p class="text-[11px] sm:text-xs text-slate-400 mt-0.5">Token rahasia yang wajib diisi saat pendaftaran akun ASN untuk mencegah akun liar</p>
            </div>

            <div class="max-w-md">
                <label class="block text-[11px] sm:text-xs font-semibold text-slate-300 mb-1">Kode Akses Token</label>
                <div class="relative">
                    <input
                        type="text"
                        name="kode_akses_pegawai"
                        value="{{ old('kode_akses_pegawai', $settings['kode_akses_pegawai']) }}"
                        required
                        class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 rounded-lg sm:rounded-xl border border-purple-400/30 bg-purple-500/5 text-xs text-purple-300 font-mono font-bold focus:outline-none focus:ring-1 focus:ring-purple-400 transition-all tracking-wider"
                    >
                </div>
                <p class="text-[10px] sm:text-[11px] text-slate-400 mt-1">Hanya berikan token ini kepada pegawai resmi Diskominfo Sumut.</p>
            </div>
        </div>

        <!-- 4. Preferensi Tema Tampilan Sistem (Dark Mode & Light Mode) -->
        <div class="rounded-2xl sm:rounded-3xl border border-white/10 p-3.5 sm:p-6 shadow-xl space-y-3 sm:space-y-4" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <div class="pb-2.5 sm:pb-3 border-b border-white/5">
                <h3 class="text-xs sm:text-sm font-bold text-white flex items-center gap-1.5 sm:gap-2">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-amber-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                    </svg>
                    Tema Tampilan Sistem
                </h3>
                <p class="text-[11px] sm:text-xs text-slate-400 mt-0.5">Pilih mode tampilan antarmuka (Light Mode / Dark Mode) sesuai kebutuhan operasional</p>
            </div>

            <!-- Hidden Input for Form Submission -->
            <input type="hidden" name="tema_sistem" :value="theme">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                <!-- Option 1: Mode Terang (Light Mode) with Sun SVG Icon (No Emoji) -->
                <button
                    type="button"
                    @click="setTheme('light')"
                    class="theme-option-card !p-3 sm:!p-4"
                    :class="theme === 'light' ? 'is-active' : 'is-inactive'"
                >
                    <!-- Sun SVG Icon Container -->
                    <div class="option-icon sun-badge w-10 h-10 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="5" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
                        </svg>
                    </div>

                    <div class="flex-1 min-w-0 text-left">
                        <div class="flex items-center justify-between gap-2">
                            <span class="option-title text-xs sm:text-sm font-bold">Mode Terang</span>
                            <div class="option-radio w-3.5 h-3.5 sm:w-4 sm:h-4 rounded-full border flex items-center justify-center">
                                <div x-show="theme === 'light'" class="option-radio-dot w-1.5 h-1.5 rounded-full"></div>
                            </div>
                        </div>
                        <p class="option-desc text-[11px] sm:text-xs mt-1 leading-relaxed">
                            Latar belakang putih bersih dengan kontras tajam dan peta berwarna alami untuk lingkungan kerja terang.
                        </p>
                    </div>
                </button>

                <!-- Option 2: Mode Gelap (Dark Mode) with Moon SVG Icon (No Emoji) -->
                <button
                    type="button"
                    @click="setTheme('dark')"
                    class="theme-option-card !p-3 sm:!p-4"
                    :class="theme === 'dark' ? 'is-active' : 'is-inactive'"
                >
                    <!-- Moon SVG Icon Container -->
                    <div class="option-icon moon-badge w-10 h-10 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                    </div>

                    <div class="flex-1 min-w-0 text-left">
                        <div class="flex items-center justify-between gap-2">
                            <span class="option-title text-xs sm:text-sm font-bold">Mode Gelap</span>
                            <div class="option-radio w-3.5 h-3.5 sm:w-4 sm:h-4 rounded-full border flex items-center justify-center">
                                <div x-show="theme === 'dark'" class="option-radio-dot w-1.5 h-1.5 rounded-full"></div>
                            </div>
                        </div>
                        <p class="option-desc text-[11px] sm:text-xs mt-1 leading-relaxed">
                            Nuansa elegan futuristik gelap khas Siapel Kominfo, mengurangi kelelahan mata dan hemat daya layar.
                        </p>
                    </div>
                </button>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end pt-1 sm:pt-2">
            <button type="submit" class="btn-primary-action w-full sm:w-auto px-6 sm:px-8 py-2.5 sm:py-3.5 rounded-xl sm:rounded-2xl text-xs sm:text-sm font-bold text-slate-900 bg-cyan-400 hover:bg-cyan-300 transition-all shadow-lg shadow-cyan-500/20 cursor-pointer">
                Simpan Seluruh Pengaturan
            </button>
        </div>
    </form>

    <!-- Tombol Logout Khusus Mobile (Disembunyikan pada Mode Desktop / lg:hidden) -->
    <div class="lg:hidden pt-1">
        <form method="POST" action="{{ route('logout') }}" data-turbo="false" data-siapel-confirm data-confirm-type="logout" data-confirm-title="Keluar dari SIAPEL" data-confirm-msg="Anda yakin ingin keluar dari sesi admin? Sesi aktif Anda akan ditutup." data-confirm-ok="Ya, Keluar">
            @csrf
            <button
                type="submit"
                class="admin-logout-btn w-full py-3.5 rounded-2xl font-bold text-xs sm:text-sm transition-all flex items-center justify-center gap-2 active:scale-95 cursor-pointer shadow-sm"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                <span>Keluar dari Akun (Logout)</span>
            </button>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
function officeSettings() {
    return {
        lat: '{{ old('kantor_lat', $settings['kantor_lat']) }}',
        lng: '{{ old('kantor_lng', $settings['kantor_lng']) }}',
        radius: {{ old('radius_maksimal', $settings['radius_maksimal']) }},
        theme: localStorage.getItem('siapel_theme') || '{{ old('tema_sistem', $settings['tema_sistem'] ?? 'dark') }}',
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
            const tryInit = (attempt = 0) => {
                const mapEl = document.getElementById('adminMap');
                if (!mapEl || this.map) return;

                if (typeof L === 'undefined') {
                    if (attempt < 100) {
                        setTimeout(() => tryInit(attempt + 1), 50);
                    }
                    return;
                }

                const centerLat = parseFloat(this.lat) || 3.5952;
                const centerLng = parseFloat(this.lng) || 98.6722;

                this.map = L.map('adminMap', {
                    center: [centerLat, centerLng],
                    zoom: 17,
                    zoomControl: true,
                    attributionControl: false
                });

                // OpenStreetMap Standard Tiles (Zero API key required, 100% free uptime with subdomains)
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    subdomains: ['a', 'b', 'c'],
                    maxZoom: 19,
                    attribution: ''
                }).addTo(this.map);

                // Custom User/Person Pin Icon (Pengganti Logo Bangunan)
                const userIconHtml = `
                    <div class="relative flex items-center justify-center cursor-grab active:cursor-grabbing admin-pin-wrapper" style="width:44px;height:48px;">
                        <!-- Pulse Outer Ring -->
                        <div class="admin-pin-pulse absolute -top-1 -left-1 w-12 h-12 rounded-full bg-cyan-400/25 animate-ping pointer-events-none"></div>
                        <!-- Person Avatar Pin Container -->
                        <div class="admin-pin-border w-11 h-11 rounded-2xl bg-gradient-to-tr from-cyan-500 via-teal-400 to-emerald-400 p-[2px] shadow-xl shadow-cyan-500/60 backdrop-blur-md flex items-center justify-center hover:scale-110 transition-transform">
                            <div class="admin-pin-inner w-full h-full rounded-[14px] bg-slate-900 flex items-center justify-center border border-white/20 transition-colors">
                                <!-- User / Person SVG Icon -->
                                <svg class="admin-pin-icon w-5 h-5 text-cyan-300 transition-colors" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                </svg>
                            </div>
                        </div>
                        <!-- Pin Pointer Arrow Below -->
                        <div class="admin-pin-arrow absolute bottom-0 left-1/2 -translate-x-1/2 w-2.5 h-2.5 bg-cyan-400 rotate-45 border-r border-b border-cyan-200 transition-colors"></div>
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
                        <div class="text-xs font-bold text-cyan-400">Titik Pusat Presensi Kantor</div>
                        <div class="text-[10px] text-slate-300 mt-0.5">Koordinat pusat presensi resmi</div>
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
                    <div style="transform: translate(-50%, -50%);" class="geofence-distance-pill px-2.5 py-1 rounded-full font-mono text-[11px] font-bold backdrop-blur-md flex items-center gap-1.5 whitespace-nowrap">
                        <span class="pill-dot w-2 h-2 rounded-full animate-ping"></span>
                        <span>Radius: <strong class="pill-val" id="pillRadiusVal">${this.radius} m</strong></span>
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

                // Auto-fit zoom and stagger invalidateSize to ensure 100% instant rendering on first load
                const refreshMap = () => {
                    if (this.map) {
                        this.map.invalidateSize();
                    }
                };
                setTimeout(refreshMap, 80);
                setTimeout(refreshMap, 200);
                setTimeout(refreshMap, 500);
                setTimeout(() => {
                    refreshMap();
                    if (this.radius <= 3000) {
                        this.fitToCircle();
                    }
                }, 850);
                window.addEventListener('resize', refreshMap);

                // ResizeObserver & IntersectionObserver to guarantee zero-refresh immediate rendering
                if (window.ResizeObserver) {
                    const ro = new ResizeObserver(() => refreshMap());
                    ro.observe(mapEl);
                }
                if (window.IntersectionObserver) {
                    const io = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                refreshMap();
                                if (this.radius <= 3000) this.fitToCircle();
                            }
                        });
                    });
                    io.observe(mapEl);
                }
            };

            this.$nextTick(() => {
                tryInit();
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
        },

        initThemeListener() {
            window.addEventListener('siapel-theme-changed', (e) => {
                if (e.detail && e.detail.theme) {
                    this.theme = e.detail.theme;
                }
            });
        },

        setTheme(mode) {
            this.theme = mode;
            if (typeof window.setSiapelTheme === 'function') {
                window.setSiapelTheme(mode);
            }
        }
    }
}
</script>
@endpush
