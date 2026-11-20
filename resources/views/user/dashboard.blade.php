@extends('layouts.app')

@section('title', 'Dashboard Absensi - Siapel Kominfo Sumut')

@section('content')
<div class="min-h-screen flex flex-col pb-12">

    <!-- Top App Bar (Mobile-First) -->
    <header class="sticky top-0 z-20 px-4 py-3 flex items-center justify-between border-b border-white/10" style="background: rgba(9,13,22,0.92); backdrop-filter: blur(20px);">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-xl bg-cyan-500/20 border border-cyan-400/30 flex items-center justify-center shadow-lg shadow-cyan-500/10">
                <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <span class="font-extrabold text-white text-sm tracking-tight">Siapel</span>
                <span class="text-[10px] text-cyan-400 ml-1 font-mono">Sumut</span>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('user.riwayat') }}" class="p-2 rounded-xl text-slate-400 hover:text-white hover:bg-white/5 transition-all flex items-center gap-1.5 text-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="hidden sm:inline">Riwayat</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="p-2 rounded-xl text-slate-400 hover:text-rose-400 hover:bg-rose-400/10 transition-all" title="Keluar">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>
        </div>
    </header>

    <!-- Main Container: max-w-480px di tengah layar desktop, full-width di HP -->
    <div class="flex-1 w-full mx-auto px-4 py-4 space-y-3.5" style="max-width: 480px;">

        <!-- ═══════════════════════════════════════════════════════════════════ -->
        <!-- BLOK 1: HEADER PROFIL                                               -->
        <!-- ═══════════════════════════════════════════════════════════════════ -->
        <div class="rounded-2xl border border-white/10 shadow-xl p-4 relative overflow-hidden" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <div class="absolute -right-4 -bottom-4 w-20 h-20 bg-cyan-500/10 rounded-full blur-xl pointer-events-none"></div>

            <div class="flex items-center gap-3">
                <!-- Avatar Inisial -->
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-cyan-400/20 to-blue-500/20 border border-cyan-400/30 flex items-center justify-center flex-shrink-0 shadow-lg shadow-cyan-500/10">
                    <span class="text-base font-extrabold text-cyan-300">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                </div>

                <!-- Info User -->
                <div class="flex-1 min-w-0">
                    <p class="font-bold text-white text-sm truncate leading-snug">{{ $user->name }}</p>
                    <div class="flex items-center gap-1.5 flex-wrap mt-0.5">
                        @if($user->isPegawai())
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-cyan-400/15 text-cyan-300 border border-cyan-400/30">
                                ASN Pegawai
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-400/15 text-amber-300 border border-amber-400/30">
                                Pemagang
                            </span>
                            @if($user->sisaHariMagang() !== null)
                                <span class="text-[10px] font-semibold text-amber-400 bg-amber-400/10 px-1.5 py-0.5 rounded-md border border-amber-400/20">
                                    Sisa {{ $user->sisaHariMagang() }} hari
                                </span>
                            @endif
                        @endif
                        <span class="text-[11px] text-slate-400 truncate max-w-[120px]">{{ $user->bidang }}</span>
                    </div>
                </div>

                <!-- Jam Server WIB Real-Time -->
                <div x-data="serverClock()" x-init="init()" class="text-right flex-shrink-0 pl-2">
                    <div class="flex items-center justify-end gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <p x-text="time" class="text-cyan-400 font-mono font-extrabold text-sm tabular-nums tracking-wider"></p>
                    </div>
                    <p class="text-[10px] font-semibold text-slate-400 mt-0.5 uppercase tracking-wider">WIB</p>
                </div>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════════════════════════ -->
        <!-- BLOK 2: STATUS LOKASI & JADWAL AKTIF                               -->
        <!-- ═══════════════════════════════════════════════════════════════════ -->
        <div
            x-data="locationTracker()"
            x-init="startTracking()"
            class="rounded-2xl border border-white/10 shadow-xl p-4 space-y-3"
            style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);"
        >
            <!-- GPS Radius Indicator Pill -->
            <div class="flex items-center justify-between">
                <div
                    :class="inRadius ? 'border-emerald-400/40 bg-emerald-400/10 text-emerald-300' : 'border-rose-400/40 bg-rose-400/10 text-rose-300'"
                    class="flex items-center gap-2 px-3 py-1.5 rounded-full border text-xs font-bold transition-all shadow-sm"
                >
                    <div :class="inRadius ? 'bg-emerald-400' : 'bg-rose-400'" class="w-2 h-2 rounded-full animate-pulse"></div>
                    <span x-text="gpsStatusText"></span>
                </div>

                <div class="flex items-center gap-1.5 text-[11px] text-slate-400">
                    <svg class="w-3.5 h-3.5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Maks. {{ $settings['radius_maksimal'] }}m</span>
                </div>
            </div>

            <!-- Kartu Jadwal Hari Ini -->
            @if(count($activeSchedules) > 0)
                <div class="space-y-2 pt-1">
                    @foreach($activeSchedules as $sch)
                        <div class="p-3 rounded-xl border transition-all {{ $sch['is_active'] && !$sch['sudah_absen'] ? 'bg-cyan-400/10 border-cyan-400/30' : 'bg-white/5 border-white/5 opacity-80' }}">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    @if($sch['jenis'] === 'apel')
                                        <span class="w-6 h-6 rounded-lg bg-emerald-400/20 text-emerald-400 flex items-center justify-center text-xs">🏛️</span>
                                    @elseif($sch['jenis'] === 'hari_penting')
                                        <span class="w-6 h-6 rounded-lg bg-purple-400/20 text-purple-400 flex items-center justify-center text-xs">⭐</span>
                                    @else
                                        <span class="w-6 h-6 rounded-lg bg-blue-400/20 text-blue-400 flex items-center justify-center text-xs">📋</span>
                                    @endif
                                    <div>
                                        <p class="text-xs font-bold text-white leading-tight">{{ $sch['label'] }}</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $sch['jam_mulai'] }} - {{ $sch['jam_selesai'] }} WIB</p>
                                    </div>
                                </div>

                                <div>
                                    @if($sch['sudah_absen'])
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-400 bg-emerald-400/10 border border-emerald-400/20 px-2 py-0.5 rounded-full">
                                            ✓ Sudah Hadir
                                        </span>
                                    @elseif($sch['is_active'])
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-cyan-300 bg-cyan-400/20 border border-cyan-400/40 px-2 py-0.5 rounded-full animate-pulse">
                                            🟢 Buka Sekarang
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[11px] font-medium text-slate-400 bg-white/5 border border-white/10 px-2 py-0.5 rounded-full">
                                            🔒 Tertutup
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-3 px-3 rounded-xl bg-white/5 border border-white/5 text-center">
                    <p class="text-xs text-slate-400">Tidak ada jadwal absensi yang berlaku hari ini.</p>
                </div>
            @endif
        </div>

        <!-- ═══════════════════════════════════════════════════════════════════ -->
        <!-- BLOK 3: LIVE CAMERA VIEWFINDER (3:4) & TOMBOL AMBIL FOTO & ABSEN   -->
        <!-- ═══════════════════════════════════════════════════════════════════ -->
        <div
            x-data="cameraCapture()"
            x-init="initCamera()"
            class="rounded-2xl border border-white/10 shadow-xl p-4 space-y-3"
            style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);"
        >
            <div class="flex items-center justify-between">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-300 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full" :class="streamReady ? 'bg-emerald-400' : 'bg-slate-500'"></span>
                    Live Camera Viewfinder
                </h3>
                <span class="text-[11px] text-slate-400 font-mono">Anti-Curang WebRTC</span>
            </div>

            <!-- Viewfinder Bingkai Rasio 3:4 -->
            <div class="relative w-full rounded-2xl overflow-hidden bg-slate-950 border border-white/10 shadow-inner" style="aspect-ratio: 3/4;">
                <!-- Live Video Feed -->
                <video
                    x-show="!capturedImage"
                    x-ref="video"
                    class="w-full h-full object-cover transform scale-x-[-1]"
                    autoplay
                    playsinline
                    muted
                ></video>

                <!-- Hidden Canvas untuk capture & kompresi webp -->
                <canvas x-ref="canvas" class="hidden"></canvas>

                <!-- Snapshot Image Preview -->
                <img
                    x-show="capturedImage"
                    :src="capturedImage"
                    class="w-full h-full object-cover"
                >

                <!-- Overlay Grid & Guide Saat Belum Ambil Foto -->
                <div x-show="!capturedImage && streamReady" class="absolute inset-0 pointer-events-none">
                    <!-- Rule-of-thirds grid -->
                    <div class="absolute inset-0 opacity-20">
                        <div class="absolute left-1/3 top-0 bottom-0 border-l border-white"></div>
                        <div class="absolute right-1/3 top-0 bottom-0 border-r border-white"></div>
                        <div class="absolute top-1/3 left-0 right-0 border-t border-white"></div>
                        <div class="absolute bottom-1/3 left-0 right-0 border-b border-white"></div>
                    </div>
                    <!-- Oval Face Guide -->
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-48 h-64 border-2 border-dashed border-cyan-400/40 rounded-[50%]"></div>
                    <!-- Live Tag -->
                    <div class="absolute top-3 left-3 flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-black/60 border border-white/10 backdrop-blur-md">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-ping"></span>
                        <span class="text-[10px] font-bold text-white tracking-wider">LIVE</span>
                    </div>
                </div>

                <!-- Indikator Loading Kamera -->
                <div x-show="!streamReady && !capturedImage" class="absolute inset-0 flex flex-col items-center justify-center p-4 text-center space-y-2 bg-slate-950">
                    <svg class="w-8 h-8 text-cyan-400 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <p class="text-xs text-slate-300 font-medium">Mengaktifkan kamera selfie...</p>
                    <p class="text-[11px] text-slate-500">Mohon berikan izin akses kamera pada peramban Anda.</p>
                </div>
            </div>

            <!-- Jika Foto Sudah Diambil: Form Verifikasi & Kirim -->
            <div x-show="capturedImage" x-transition class="space-y-3 pt-1">
                @php
                    $availableActive = collect($activeSchedules)->filter(fn($s) => $s['is_active'] && !$s['sudah_absen']);
                @endphp

                @if($availableActive->count() > 1)
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-300 mb-1">Pilih Jenis Absensi</label>
                        <select x-model="selectedJenis" class="w-full px-3 py-2 rounded-xl border border-white/10 bg-white/5 text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 [color-scheme:dark]">
                            @foreach($availableActive as $sch)
                                <option value="{{ $sch['jenis'] }}" data-hp-id="{{ $sch['important_day_id'] ?? '' }}">
                                    {{ $sch['label'] }} ({{ $sch['jam_mulai'] }}-{{ $sch['jam_selesai'] }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="flex gap-2">
                    <button
                        type="button"
                        @click="submitAttendance()"
                        :disabled="isSubmitting"
                        class="flex-1 py-3.5 rounded-xl font-extrabold text-sm text-slate-900 transition-all flex items-center justify-center gap-2 shadow-lg shadow-cyan-500/20"
                        style="background: linear-gradient(135deg, #22d3ee, #06b6d4);"
                    >
                        <span x-show="!isSubmitting" class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Kirim & Konfirmasi Presensi
                        </span>
                        <span x-show="isSubmitting" class="flex items-center gap-2">
                            <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            Memverifikasi GPS & Wajah...
                        </span>
                    </button>
                    <button
                        type="button"
                        @click="retake()"
                        :disabled="isSubmitting"
                        class="px-4 py-3.5 rounded-xl border border-white/10 bg-white/5 hover:bg-white/10 text-xs font-semibold text-slate-300 transition-all"
                    >
                        Ulang
                    </button>
                </div>
            </div>

            <!-- Tombol Utama: Ambil Foto & Absen (Disabled Otomatis jika di luar radius atau di luar jam absen) -->
            <button
                x-show="!capturedImage"
                type="button"
                @click="capture()"
                :disabled="isCaptureDisabled"
                :class="isCaptureDisabled ? 'opacity-50 cursor-not-allowed bg-slate-800 text-slate-400 border border-white/5' : 'hover:opacity-90 active:scale-[0.98] shadow-lg shadow-cyan-500/20 text-slate-900 font-extrabold'"
                class="w-full py-3.5 rounded-xl text-sm flex items-center justify-center gap-2 transition-all"
                :style="!isCaptureDisabled ? 'background: linear-gradient(135deg, #22d3ee, #06b6d4);' : ''"
            >
                <span x-text="buttonLabel"></span>
            </button>
        </div>

        <!-- ═══════════════════════════════════════════════════════════════════ -->
        <!-- BLOK 4: RIWAYAT HARI INI                                            -->
        <!-- ═══════════════════════════════════════════════════════════════════ -->
        <div class="rounded-2xl border border-white/10 shadow-xl p-4 space-y-3" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
            <div class="flex items-center justify-between">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-300">Presensi Hari Ini</h3>
                <span class="text-[11px] text-slate-500">{{ $todayAttendances->count() }} Terverifikasi</span>
            </div>

            @if($todayAttendances->isEmpty())
                <div class="text-center py-6 text-slate-500 border border-white/5 rounded-xl bg-white/[0.01]">
                    <svg class="w-8 h-8 mx-auto mb-1.5 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-xs">Belum ada catatan presensi hari ini.</p>
                </div>
            @else
                <div class="space-y-2">
                    @foreach($todayAttendances as $att)
                    <div class="flex items-center gap-3 p-2.5 rounded-xl bg-white/5 border border-white/5 hover:border-white/10 transition-all">
                        <!-- Thumbnail Foto Selfie -->
                        <div class="w-11 h-11 rounded-lg overflow-hidden bg-slate-800 border border-white/10 flex-shrink-0">
                            @if($att->foto_path)
                                <img src="{{ Storage::url($att->foto_path) }}" alt="Foto Selfie" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-600 text-xs">📷</div>
                            @endif
                        </div>

                        <!-- Keterangan Presensi -->
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold text-white leading-tight">
                                @if($att->jenis === 'apel')
                                    Apel Pagi Senin
                                @elseif($att->jenis === 'hari_penting')
                                    {{ $att->importantDay?->nama_acara ?? 'Hari Penting' }}
                                @else
                                    Absen Masuk Harian
                                @endif
                            </p>
                            <p class="text-[11px] text-slate-400 mt-0.5 font-mono">
                                {{ $att->checked_in_at->format('H:i:s') }} WIB • Radius {{ number_format($att->jarak_meter, 0) }}m
                            </p>
                        </div>

                        <!-- Status Hadir -->
                        <span class="text-emerald-400 text-xs font-bold flex items-center gap-1 flex-shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Hadir
                        </span>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
// Jam Server Realtime WIB
function serverClock() {
    return {
        time: '--:--:--',
        init() {
            this.update();
            setInterval(() => this.update(), 1000);
        },
        update() {
            const now = new Date();
            this.time = now.toLocaleTimeString('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour12: false,
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            }).replace(/\./g, ':');
        }
    }
}

// Global state container
window.SiapelGPS = {
    lat: null,
    lng: null,
    distance: null,
    inRadius: false,
    ready: false
};

// Location Tracker with Haversine GPS
function locationTracker() {
    return {
        lat: null,
        lng: null,
        distance: '--',
        inRadius: false,
        officeLat: {{ $settings['kantor_lat'] }},
        officeLng: {{ $settings['kantor_lng'] }},
        maxRadius: {{ $settings['radius_maksimal'] }},

        get gpsStatusText() {
            if (this.distance === '--') return 'Mendeteksi Posisi GPS...';
            if (this.distance === 'Error') return 'GPS Tidak Tersedia';
            return this.inRadius ? `Dalam Radius • ${this.distance}m` : `Di Luar Radius • ${this.distance}m`;
        },

        startTracking() {
            if (!navigator.geolocation) {
                this.distance = 'Error';
                return;
            }

            const watcher = navigator.geolocation.watchPosition(
                pos => {
                    this.lat = pos.coords.latitude;
                    this.lng = pos.coords.longitude;
                    const d = this.haversine(this.lat, this.lng, this.officeLat, this.officeLng);
                    this.distance = Math.round(d);
                    this.inRadius = (d <= this.maxRadius);

                    // Update global state
                    window.SiapelGPS.lat = this.lat;
                    window.SiapelGPS.lng = this.lng;
                    window.SiapelGPS.distance = this.distance;
                    window.SiapelGPS.inRadius = this.inRadius;
                    window.SiapelGPS.ready = true;

                    // Trigger event to notify camera component
                    window.dispatchEvent(new CustomEvent('gps-updated', {
                        detail: { inRadius: this.inRadius, distance: this.distance }
                    }));
                },
                err => {
                    this.distance = 'Error';
                    console.warn('Geolocation error:', err.message);
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 3000 }
            );
        },

        haversine(lat1, lon1, lat2, lon2) {
            const R = 6371000; // Radius bumi (meter)
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                      Math.sin(dLon/2) * Math.sin(dLon/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            return R * c;
        }
    }
}

// Live Camera & Geofencing Anti-Curang Component
function cameraCapture() {
    return {
        stream: null,
        streamReady: false,
        capturedImage: null,
        isSubmitting: false,
        inRadius: false,
        gpsDistance: '--',
        canAbsenNow: {{ $canAbsenNow ? 'true' : 'false' }},
        selectedJenis: '{{ $activeSchedules[0]["jenis"] ?? "harian" }}',
        importantDayId: '{{ $activeSchedules[0]["important_day_id"] ?? "" }}',

        initCamera() {
            // Listen to GPS updates
            window.addEventListener('gps-updated', e => {
                this.inRadius = e.detail.inRadius;
                this.gpsDistance = e.detail.distance;
            });

            // Start WebRTC camera (Live only, facing user)
            navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: 'user',
                    width: { ideal: 640 },
                    height: { ideal: 853 }
                },
                audio: false
            }).then(stream => {
                this.stream = stream;
                this.$refs.video.srcObject = stream;
                this.streamReady = true;
            }).catch(err => {
                console.error('Camera access error:', err);
                this.streamReady = false;
            });
        },

        get isCaptureDisabled() {
            return !this.streamReady || !this.canAbsenNow || !this.inRadius;
        },

        get buttonLabel() {
            if (!this.canAbsenNow) return '🔒 Di Luar Jam Absen / Sudah Hadir';
            if (!this.inRadius) return `📍 Di Luar Radius Kantor (${this.gpsDistance}m)`;
            if (!this.streamReady) return '📷 Menyiapkan Kamera...';
            return '📸 Ambil Foto & Absen';
        },

        capture() {
            if (this.isCaptureDisabled) return;

            const video = this.$refs.video;
            const canvas = this.$refs.canvas;

            canvas.width = video.videoWidth || 640;
            canvas.height = video.videoHeight || 853;

            const ctx = canvas.getContext('2d');
            // Cerminkan kembali seperti preview selfie
            ctx.translate(canvas.width, 0);
            ctx.scale(-1, 1);
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

            // Kompresi client-side menjadi .webp max ~200-250KB
            this.capturedImage = canvas.toDataURL('image/webp', 0.72);
        },

        retake() {
            this.capturedImage = null;
        },

        async submitAttendance() {
            if (!this.capturedImage) return;

            if (!window.SiapelGPS.lat || !window.SiapelGPS.lng) {
                alert('Koordinat GPS belum siap. Pastikan izin lokasi aktif.');
                return;
            }

            this.isSubmitting = true;

            try {
                const res = await fetch('{{ route("user.absen.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        jenis: this.selectedJenis,
                        latitude: window.SiapelGPS.lat,
                        longitude: window.SiapelGPS.lng,
                        foto: this.capturedImage,
                        important_day_id: this.importantDayId || null
                    })
                });

                const data = await res.json();

                if (res.ok && data.success) {
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { type: 'success', message: data.message || 'Presensi berhasil dicatat!' }
                    }));
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { type: 'error', message: data.message || 'Gagal menyimpan presensi.' }
                    }));
                    this.capturedImage = null;
                }
            } catch (err) {
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { type: 'error', message: 'Terjadi kesalahan jaringan atau server.' }
                }));
            } finally {
                this.isSubmitting = false;
            }
        }
    }
}
</script>
@endpush
