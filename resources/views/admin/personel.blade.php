@extends('layouts.admin')

@section('title', 'Data SDM - Siapel Admin')
@section('page-title', 'Data SDM')
@section('page-subtitle', 'Manajemen data ASN, Pemagang, dan Tenaga Ahli Bidang Diskominfo Sumut')

@push('styles')
<style>
    .sdm-tab-btn {
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .sdm-tab-active {
        background: rgba(6, 182, 212, 0.15) !important;
        border-color: #22d3ee !important;
        color: #67e8f9 !important;
        box-shadow: 0 2px 10px rgba(6, 182, 212, 0.12) !important;
        font-weight: 700 !important;
    }
    .sdm-tab-inactive {
        background: rgba(255, 255, 255, 0.04) !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
        color: #94a3b8 !important;
        font-weight: 500 !important;
    }
    .sdm-tab-inactive:hover {
        background: rgba(255, 255, 255, 0.08) !important;
        color: #ffffff !important;
        border-color: rgba(255, 255, 255, 0.15) !important;
    }

    /* Light mode high-contrast overrides */
    html.light .sdm-tab-active {
        background: #e0f2fe !important;
        border-color: #0284c7 !important;
        color: #0369a1 !important;
        box-shadow: 0 2px 8px rgba(2, 132, 199, 0.15) !important;
    }
    html.light .sdm-tab-inactive {
        background: #f8fafc !important;
        border-color: #e2e8f0 !important;
        color: #64748b !important;
    }
    html.light .sdm-tab-inactive:hover {
        background: #f1f5f9 !important;
        color: #0f172a !important;
        border-color: #cbd5e1 !important;
    }
    html.light .sdm-search-input {
        background: #ffffff !important;
        border-color: #e2e8f0 !important;
        color: #0f172a !important;
    }
    html.light .sdm-search-input::placeholder {
        color: #94a3b8 !important;
    }
    html.light .sdm-glass-card {
        background: #ffffff !important;
        border-color: #e2e8f0 !important;
        box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05) !important;
    }
</style>
@endpush

@section('content')
<div class="space-y-3.5 sm:space-y-5" x-data="{
    currentTipe: '{{ $currentTipe }}',
    counts: {{ Js::from($counts) }},
    search: '{{ addslashes(request('search', '')) }}',
    isLoading: false,
    modalPhotoOpen: false,
    modalPhotoImg: '',
    modalPhotoName: '',
    modalEditOpen: false,
    editPerson: {
        id: '',
        name: '',
        tipe_user: 'pegawai',
        nip: '',
        nim_nisn: '',
        nomor_kontrak: '',
        posisi_ahli: '',
        bidang: '',
        asal_sekolah: '',
        instansi_asal: '',
        tanggal_mulai_magang: '',
        tanggal_selesai_magang: '',
        email: ''
    },
    openEdit(p) {
        this.editPerson = {
            id: p.id,
            name: p.name || '',
            tipe_user: p.tipe_user || 'pegawai',
            nip: p.nip || '',
            nim_nisn: p.nim_nisn || '',
            nomor_kontrak: p.nomor_kontrak || p.nim_nisn || '',
            posisi_ahli: p.posisi_ahli || '',
            bidang: p.bidang || '',
            asal_sekolah: p.asal_sekolah || '',
            instansi_asal: p.instansi_asal || p.asal_sekolah || '',
            tanggal_mulai_magang: p.tanggal_mulai_magang ? p.tanggal_mulai_magang.substring(0, 10) : '',
            tanggal_selesai_magang: p.tanggal_selesai_magang ? p.tanggal_selesai_magang.substring(0, 10) : '',
            email: p.email || ''
        };
        this.modalEditOpen = true;
    },
    async switchTab(tipe) {
        if (this.currentTipe === tipe && !this.isLoading) return;
        this.currentTipe = tipe;
        const url = new URL('{{ route('admin.personel') }}', window.location.origin);
        url.searchParams.set('tipe', tipe);
        if (this.search && this.search.trim()) {
            url.searchParams.set('search', this.search.trim());
        }
        await this.fetchData(url.toString(), true);
    },
    async performSearch() {
        const url = new URL('{{ route('admin.personel') }}', window.location.origin);
        url.searchParams.set('tipe', this.currentTipe);
        if (this.search && this.search.trim()) {
            url.searchParams.set('search', this.search.trim());
        }
        await this.fetchData(url.toString(), true);
    },
    async clearSearch() {
        this.search = '';
        const url = new URL('{{ route('admin.personel') }}', window.location.origin);
        url.searchParams.set('tipe', this.currentTipe);
        await this.fetchData(url.toString(), true);
    },
    async fetchData(targetUrl, pushState = true) {
        this.isLoading = true;
        try {
            const res = await fetch(targetUrl, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-SDM-Fetch': '1'
                }
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const html = await res.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            const newContent = doc.getElementById('sdm-content-container');
            const currentContainer = document.getElementById('sdm-content-container');
            if (newContent && currentContainer) {
                currentContainer.innerHTML = newContent.innerHTML;
                if (window.Alpine) {
                    window.Alpine.initTree(currentContainer);
                }
            }

            // Sync counts
            const metaEl = doc.getElementById('sdm-meta-counts');
            if (metaEl && metaEl.dataset.counts) {
                try {
                    this.counts = JSON.parse(metaEl.dataset.counts);
                } catch (e) {}
            }

            // Sync total SDM header
            const newTotal = doc.getElementById('sdm-total-header');
            const currentTotal = document.getElementById('sdm-total-header');
            if (newTotal && currentTotal) {
                currentTotal.innerHTML = newTotal.innerHTML;
            }

            if (pushState) {
                window.history.pushState({ tipe: this.currentTipe, search: this.search }, '', targetUrl);
            }
        } catch (err) {
            console.error('Gagal memuat data SDM:', err);
            if (window.siapelToast) {
                window.siapelToast('Gagal memuat data. Silakan coba lagi.', 'error');
            }
        } finally {
            this.isLoading = false;
        }
    },
    init() {
        // Intercept pagination clicks inside container for anti-reload pagination
        const container = document.getElementById('sdm-content-container');
        if (container) {
            container.addEventListener('click', (e) => {
                const link = e.target.closest('a');
                if (!link) return;
                if (link.closest('nav') || link.href.includes('page=')) {
                    e.preventDefault();
                    e.stopPropagation();
                    this.fetchData(link.href, true);
                    container.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        }

        // Handle browser Back / Forward buttons without reload
        window.addEventListener('popstate', (e) => {
            const params = new URLSearchParams(window.location.search);
            const tipe = params.get('tipe') || 'pegawai';
            const search = params.get('search') || '';
            this.currentTipe = tipe;
            this.search = search;
            this.fetchData(window.location.href, false);
        });
    }
}">

    <!-- Hidden Meta Counts for Anti-Reload Synchronization -->
    <div id="sdm-meta-counts" data-counts="{{ json_encode($counts) }}" class="hidden"></div>

    <!-- Header (Clean, Pure Enterprise Info) -->
    <div class="flex items-center justify-between gap-2">
        <div class="min-w-0">
            <h2 class="text-xs sm:text-base font-bold text-white truncate">Daftar SDM Dinas</h2>
            <p id="sdm-total-header" class="text-[10px] sm:text-xs text-slate-400 truncate">
                Total: <span x-text="counts.total">{{ $counts['total'] }}</span> SDM terdaftar
            </p>
        </div>
    </div>

    <!-- 3 Sub-Selection Tabs: ASN, Pemagang, Ahli Bidang (Symmetrical Grid, Clean Typography, Zero Circles) -->
    <div class="grid grid-cols-3 gap-1.5 sm:gap-2.5">
        <!-- Tab 1: Pegawai ASN -->
        <a href="{{ route('admin.personel', ['tipe' => 'pegawai', 'search' => request('search')]) }}"
           @click.prevent="switchTab('pegawai')"
           :class="currentTipe === 'pegawai' ? 'sdm-tab-active' : 'sdm-tab-inactive'"
           class="sdm-tab-btn py-2.5 sm:py-3 px-1 sm:px-3 rounded-xl sm:rounded-2xl border text-center flex items-center justify-center gap-1 sm:gap-1.5 select-none cursor-pointer">
            <span class="text-[11px] sm:text-xs md:text-sm font-bold truncate">ASN</span>
            <span class="text-[10px] sm:text-xs md:text-sm font-medium opacity-75 shrink-0" x-text="'(' + counts.pegawai + ')'">({{ $counts['pegawai'] }})</span>
        </a>

        <!-- Tab 2: Pemagang -->
        <a href="{{ route('admin.personel', ['tipe' => 'pemagang', 'search' => request('search')]) }}"
           @click.prevent="switchTab('pemagang')"
           :class="currentTipe === 'pemagang' ? 'sdm-tab-active' : 'sdm-tab-inactive'"
           class="sdm-tab-btn py-2.5 sm:py-3 px-1 sm:px-3 rounded-xl sm:rounded-2xl border text-center flex items-center justify-center gap-1 sm:gap-1.5 select-none cursor-pointer">
            <span class="text-[11px] sm:text-xs md:text-sm font-bold truncate">Pemagang</span>
            <span class="text-[10px] sm:text-xs md:text-sm font-medium opacity-75 shrink-0" x-text="'(' + counts.pemagang + ')'">({{ $counts['pemagang'] }})</span>
        </a>

        <!-- Tab 3: Ahli Bidang -->
        <a href="{{ route('admin.personel', ['tipe' => 'ahli_bidang', 'search' => request('search')]) }}"
           @click.prevent="switchTab('ahli_bidang')"
           :class="currentTipe === 'ahli_bidang' ? 'sdm-tab-active' : 'sdm-tab-inactive'"
           class="sdm-tab-btn py-2.5 sm:py-3 px-1 sm:px-3 rounded-xl sm:rounded-2xl border text-center flex items-center justify-center gap-1 sm:gap-1.5 select-none cursor-pointer">
            <span class="text-[11px] sm:text-xs md:text-sm font-bold truncate">Ahli Bidang</span>
            <span class="text-[10px] sm:text-xs md:text-sm font-medium opacity-75 shrink-0" x-text="'(' + counts.ahli_bidang + ')'">({{ $counts['ahli_bidang'] }})</span>
        </a>
    </div>

    <!-- Search & Filter Card (Anti-Reload Form) -->
    <div class="rounded-2xl sm:rounded-3xl border border-white/10 p-2.5 sm:p-3.5 shadow-xl sdm-glass-card" style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);">
        <form method="GET" action="{{ route('admin.personel') }}" @submit.prevent="performSearch()" class="flex gap-2">
            <input type="hidden" name="tipe" :value="currentTipe">
            <div class="relative flex-1">
                <input
                    type="text"
                    name="search"
                    x-model="search"
                    placeholder="Cari nama, NIP / NIM / No. Kontrak, bidang..."
                    class="sdm-search-input w-full pl-9 pr-3.5 py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-xs text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400 transition-all"
                >
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <button type="submit" class="px-4 py-2 rounded-lg sm:rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-900 font-bold text-xs transition-all shadow-md shadow-cyan-500/15 shrink-0 cursor-pointer flex items-center gap-1.5">
                <span x-show="!isLoading">Cari</span>
                <span x-show="isLoading" class="inline-block w-3.5 h-3.5 border-2 border-slate-900 border-t-transparent rounded-full animate-spin"></span>
            </button>
            <button
                type="button"
                x-show="search.length > 0"
                @click="clearSearch()"
                class="px-2.5 py-2 rounded-lg sm:rounded-xl border border-white/10 bg-white/5 text-slate-400 hover:text-white text-xs flex items-center justify-center shrink-0 cursor-pointer"
                title="Reset Pencarian"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </form>
    </div>

    <!-- Container Card (Responsive Dual View with Anti-Reload Transition) -->
    <div id="sdm-content-container"
         :class="{ 'opacity-60 pointer-events-none transition-opacity duration-150': isLoading }"
         class="rounded-2xl sm:rounded-3xl border border-white/10 shadow-xl overflow-hidden sdm-glass-card"
         style="background: rgba(15,23,42,0.6); backdrop-filter: blur(24px);"
         data-turbo="false">
        @if($personel->isEmpty())
            <div class="text-center py-12 sm:py-16 text-slate-500">
                <svg class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-2.5 sm:mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <p class="text-sm sm:text-base font-semibold text-white">Tidak Ada Data SDM Ditemukan</p>
                <p class="text-[11px] sm:text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                    @if(request()->filled('search'))
                        Tidak ada SDM {{ $currentTipe === 'pegawai' ? 'ASN' : ($currentTipe === 'ahli_bidang' ? 'Ahli Bidang' : 'Pemagang') }} yang cocok dengan pencarian "{{ request('search') }}".
                    @else
                        Belum ada data SDM kategori ini yang terdaftar dalam sistem.
                    @endif
                </p>
            </div>
        @else
            <!-- Desktop Table View (Hidden on mobile) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-white/10 bg-white/5 text-slate-400 uppercase tracking-wider text-[10px]">
                            <th class="px-4 py-3">Nama & Identitas</th>
                            <th class="px-4 py-3">Bidang / Posisi</th>
                            <th class="px-4 py-3">Status Biometrik</th>
                            @if($currentTipe !== 'pegawai')
                                <th class="px-4 py-3">Masa Kontrak / Magang</th>
                            @endif
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-slate-300">
                        @foreach($personel as $p)
                            <tr class="hover:bg-white/[0.03] transition-colors">
                                <!-- Col 1: Nama & Foto -->
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2.5">
                                        @if($p->face_photo_path)
                                            <button type="button" @click="modalPhotoImg='{{ asset('storage/' . $p->face_photo_path) }}'; modalPhotoName='{{ $p->name }}'; modalPhotoOpen=true" class="w-8 h-8 rounded-full overflow-hidden ring-1 ring-cyan-400/40 shrink-0 hover:opacity-80 transition cursor-pointer">
                                                <img src="{{ asset('storage/' . $p->face_photo_path) }}" class="w-full h-full object-cover" alt="Foto">
                                            </button>
                                        @else
                                            <div class="w-8 h-8 rounded-full bg-slate-800 text-slate-400 flex items-center justify-center font-bold text-xs shrink-0 border border-white/10">
                                                {{ strtoupper(substr($p->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-bold text-white text-xs truncate">{{ $p->name }}</p>
                                            <p class="text-[11px] text-slate-400 font-mono mt-0.5">
                                                @if($p->isPegawai())
                                                    NIP: {{ $p->nip ?? '-' }}
                                                @elseif($p->isAhliBidang())
                                                    Kontrak: {{ $p->nomor_kontrak ?? $p->nim_nisn ?? '-' }}
                                                @else
                                                    NIM: {{ $p->nim_nisn ?? '-' }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <!-- Col 2: Bidang & Posisi -->
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-white/5 text-slate-300 border border-white/10">
                                        {{ $p->bidang ?? 'Diskominfo Provsu' }}
                                    </span>
                                    @if($p->posisi_ahli)
                                        <p class="text-[10px] text-indigo-400 mt-1 font-medium">{{ $p->posisi_ahli }}</p>
                                    @endif
                                    @if($p->asal_sekolah && !$p->isAhliBidang())
                                        <p class="text-[10px] text-slate-500 mt-1 truncate">{{ $p->asal_sekolah }}</p>
                                    @endif
                                    @if($p->instansi_asal && $p->isAhliBidang())
                                        <p class="text-[10px] text-slate-500 mt-1 truncate">{{ $p->instansi_asal }}</p>
                                    @endif
                                </td>

                                <!-- Col 3: Status Biometrik Wajah -->
                                <td class="px-4 py-3">
                                    @if($p->hasFaceRegistered())
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                            Wajah Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-500/15 text-amber-400 border border-amber-500/30">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                            Belum Ada
                                        </span>
                                    @endif
                                </td>

                                <!-- Col 4: Masa Kontrak / Magang (jika ada) -->
                                @if($currentTipe !== 'pegawai')
                                    <td class="px-4 py-3">
                                        @if($p->tanggal_mulai_magang && $p->tanggal_selesai_magang)
                                            <p class="text-[10px] text-slate-300 font-mono">
                                                {{ $p->tanggal_mulai_magang->format('d/m/Y') }} – {{ $p->tanggal_selesai_magang->format('d/m/Y') }}
                                            </p>
                                            <p class="text-[10px] mt-0.5 font-bold {{ $p->isMagangAktif() ? 'text-emerald-400' : ($p->isMagangBelumMulai() ? 'text-sky-400' : 'text-rose-400') }}">
                                                @if($p->isMagangBelumMulai())
                                                    Belum Mulai
                                                @elseif($p->isMagangSelesai())
                                                    Berakhir
                                                @else
                                                    Sisa {{ $p->sisaHariMagang() }} hari
                                                @endif
                                            </p>
                                        @else
                                            <span class="text-slate-500 text-[10px]">-</span>
                                        @endif
                                    </td>
                                @endif

                                <!-- Col 5: Actions -->
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <!-- Edit Action -->
                                        <button
                                            type="button"
                                            @click="openEdit({{ Js::from($p) }})"
                                            class="p-1.5 rounded-lg border border-white/10 bg-white/5 text-slate-300 hover:text-cyan-400 hover:bg-white/10 transition"
                                            title="Edit Data SDM"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>

                                        <!-- Reset Face Action -->
                                        @if($p->hasFaceRegistered())
                                            <form method="POST" action="{{ route('admin.users.reset-face', $p->id) }}" data-siapel-confirm data-confirm-type="warning" data-confirm-title="Reset Wajah" data-confirm-msg="Reset data biometrik wajah {{ $p->name }}? User harus registrasi wajah ulang." data-confirm-ok="Ya, Reset" class="inline">
                                                @csrf
                                                <button type="submit" class="p-1.5 rounded-lg border border-amber-500/20 bg-amber-500/10 text-amber-400 hover:bg-amber-500/20 transition" title="Reset Biometrik Wajah">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Delete Action -->
                                        <form method="POST" action="{{ route('admin.personel.delete', $p->id) }}" data-siapel-confirm data-confirm-type="danger" data-confirm-title="Hapus Data SDM" data-confirm-msg="Hapus {{ $p->name }} beserta seluruh riwayat absensinya secara permanen?" data-confirm-ok="Ya, Hapus" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg border border-rose-500/20 bg-rose-500/10 text-rose-400 hover:bg-rose-500/20 transition" title="Hapus Data SDM">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View (Hidden on desktop) -->
            <div class="block md:hidden divide-y divide-white/5">
                @foreach($personel as $p)
                    <div class="p-3 sm:p-3.5 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                @if($p->face_photo_path)
                                    <button type="button" @click="modalPhotoImg='{{ asset('storage/' . $p->face_photo_path) }}'; modalPhotoName='{{ $p->name }}'; modalPhotoOpen=true" class="w-9 h-9 rounded-full overflow-hidden ring-1 ring-cyan-400/40 shrink-0">
                                        <img src="{{ asset('storage/' . $p->face_photo_path) }}" class="w-full h-full object-cover" alt="Foto">
                                    </button>
                                @else
                                    <div class="w-9 h-9 rounded-full bg-slate-800 text-slate-400 flex items-center justify-center font-bold text-xs shrink-0 border border-white/10">
                                        {{ strtoupper(substr($p->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="font-bold text-white text-xs truncate leading-tight">{{ $p->name }}</p>
                                    <p class="text-[10px] text-slate-400 font-mono mt-0.5 truncate">
                                        @if($p->isPegawai())
                                            NIP: {{ $p->nip ?? '-' }}
                                        @elseif($p->isAhliBidang())
                                            Kontrak: {{ $p->nomor_kontrak ?? $p->nim_nisn ?? '-' }}
                                        @else
                                            NIM: {{ $p->nim_nisn ?? '-' }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <!-- Face Badge -->
                            @if($p->hasFaceRegistered())
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 shrink-0">
                                    Biometrik Aktif
                                </span>
                            @else
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-amber-500/15 text-amber-400 border border-amber-500/30 shrink-0">
                                    Belum Foto
                                </span>
                            @endif
                        </div>

                        <!-- Info details -->
                        <div class="flex items-center justify-between text-[10px] text-slate-400 pt-1 border-t border-white/5">
                            <span class="truncate">{{ $p->bidang ?? 'Diskominfo' }} @if($p->posisi_ahli)· <span class="text-indigo-400 font-bold">{{ $p->posisi_ahli }}</span>@endif</span>
                            @if($currentTipe !== 'pegawai' && $p->tanggal_selesai_magang)
                                <span class="font-bold shrink-0 {{ $p->isMagangAktif() ? 'text-emerald-400' : ($p->isMagangBelumMulai() ? 'text-sky-400' : 'text-rose-400') }}">
                                    @if($p->isMagangBelumMulai())
                                        Belum Mulai
                                    @elseif($p->isMagangSelesai())
                                        Berakhir
                                    @else
                                        Sisa {{ $p->sisaHariMagang() }} hr
                                    @endif
                                </span>
                            @endif
                        </div>

                        <!-- Action Buttons Row -->
                        <div class="flex items-center justify-end gap-1.5 pt-1.5 border-t border-white/5">
                            <button
                                type="button"
                                @click="openEdit({{ Js::from($p) }})"
                                class="px-2.5 py-1 rounded-lg border border-white/10 bg-white/5 text-slate-300 hover:text-cyan-400 text-[10px] font-semibold flex items-center gap-1"
                            >
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                <span>Edit</span>
                            </button>

                            @if($p->hasFaceRegistered())
                                <form method="POST" action="{{ route('admin.users.reset-face', $p->id) }}" data-siapel-confirm data-confirm-type="warning" data-confirm-title="Reset Wajah" data-confirm-msg="Reset data wajah {{ $p->name }}?" data-confirm-ok="Ya, Reset" class="inline">
                                    @csrf
                                    <button type="submit" class="px-2 py-1 rounded-lg border border-amber-500/20 bg-amber-500/10 text-amber-400 text-[10px] font-semibold flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                        <span>Reset</span>
                                    </button>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('admin.personel.delete', $p->id) }}" data-siapel-confirm data-confirm-type="danger" data-confirm-title="Hapus Data SDM" data-confirm-msg="Hapus {{ $p->name }} permanen?" data-confirm-ok="Ya, Hapus" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2 py-1 rounded-lg border border-rose-500/20 bg-rose-500/10 text-rose-400 text-[10px] font-semibold flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination Bar -->
            @if($personel->hasPages())
                <div class="px-3.5 py-3 border-t border-white/5 bg-white/[0.02]">
                    {{ $personel->links() }}
                </div>
            @endif
        @endif
    </div>

    <!-- ── MODAL EDIT PERSONEL ── -->
    <div x-show="modalEditOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-250"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/80 backdrop-blur-md overflow-y-auto">

        <div @click.stop
             class="w-full max-w-lg rounded-2xl sm:rounded-3xl border border-white/10 p-5 sm:p-6 relative shadow-2xl overflow-hidden my-auto"
             style="background: #0f172a; max-height: 90vh; overflow-y: auto;">

            <!-- Header Modal -->
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-white/10">
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-white">Edit Data SDM</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5" x-text="'Kategori: ' + (editPerson.tipe_user === 'pegawai' ? 'Pegawai ASN' : (editPerson.tipe_user === 'ahli_bidang' ? 'Ahli Bidang' : 'Pemagang'))"></p>
                </div>
                <button @click="modalEditOpen = false" class="p-1 rounded-lg text-slate-400 hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form :action="'{{ url('/admin/personel') }}/' + editPerson.id" method="POST" class="space-y-3.5">
                @csrf
                @method('PUT')

                <!-- Input Nama -->
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" x-model="editPerson.name" required class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 text-xs sm:text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400">
                </div>

                <!-- Input Pegawai: NIP -->
                <div x-show="editPerson.tipe_user === 'pegawai'">
                    <label class="block text-xs font-bold text-slate-300 mb-1">NIP (Nomor Induk Pegawai)</label>
                    <input type="text" name="nip" x-model="editPerson.nip" :required="editPerson.tipe_user === 'pegawai'" class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 text-xs sm:text-sm text-white placeholder-slate-500 font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400">
                </div>

                <!-- Input Pemagang: NIM & Asal Sekolah -->
                <div x-show="editPerson.tipe_user === 'pemagang'" class="space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">NIM / NISN</label>
                        <input type="text" name="nim_nisn" x-model="editPerson.nim_nisn" :required="editPerson.tipe_user === 'pemagang'" class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 text-xs sm:text-sm text-white placeholder-slate-500 font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Asal Sekolah / Universitas</label>
                        <input type="text" name="asal_sekolah" x-model="editPerson.asal_sekolah" :required="editPerson.tipe_user === 'pemagang'" class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 text-xs sm:text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400">
                    </div>
                </div>

                <!-- Input Ahli Bidang: No Kontrak & Posisi -->
                <div x-show="editPerson.tipe_user === 'ahli_bidang'" class="space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Nomor Kontrak / SPK / ID Ahli</label>
                        <input type="text" name="nomor_kontrak" x-model="editPerson.nomor_kontrak" :required="editPerson.tipe_user === 'ahli_bidang'" class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 text-xs sm:text-sm text-white placeholder-slate-500 font-mono focus:outline-none focus:ring-1 focus:ring-cyan-400">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Posisi / Keahlian Khusus</label>
                        <input type="text" name="posisi_ahli" x-model="editPerson.posisi_ahli" :required="editPerson.tipe_user === 'ahli_bidang'" class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 text-xs sm:text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Instansi Asal / Perusahaan</label>
                        <input type="text" name="instansi_asal" x-model="editPerson.instansi_asal" class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 text-xs sm:text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400">
                    </div>
                </div>

                <!-- Bidang Penempatan -->
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1">Bidang / Unit Kerja</label>
                    <input type="text" name="bidang" x-model="editPerson.bidang" required class="w-full px-3.5 py-2.5 rounded-xl border border-white/10 bg-white/5 text-xs sm:text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400">
                </div>

                <!-- Tanggal Mulai & Selesai (Pemagang & Ahli Bidang) -->
                <div x-show="editPerson.tipe_user !== 'pegawai'" class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Mulai Magang / Kontrak</label>
                        <input type="date" name="tanggal_mulai_magang" x-model="editPerson.tanggal_mulai_magang" :required="editPerson.tipe_user !== 'pegawai'" class="w-full px-3 py-2 rounded-xl border border-white/10 bg-white/5 text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 [color-scheme:dark]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Selesai Magang / Kontrak</label>
                        <input type="date" name="tanggal_selesai_magang" x-model="editPerson.tanggal_selesai_magang" :required="editPerson.tipe_user !== 'pegawai'" class="w-full px-3 py-2 rounded-xl border border-white/10 bg-white/5 text-xs text-white focus:outline-none focus:ring-1 focus:ring-cyan-400 [color-scheme:dark]">
                    </div>
                </div>

                <!-- Email & Ganti Password -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Email</label>
                        <input type="email" name="email" x-model="editPerson.email" class="w-full px-3.5 py-2 rounded-xl border border-white/10 bg-white/5 text-xs text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Ganti Password (Opsional)</label>
                        <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full px-3.5 py-2 rounded-xl border border-white/10 bg-white/5 text-xs text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-400">
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-3 flex items-center justify-end gap-2 border-t border-white/10">
                    <button type="button" @click="modalEditOpen = false" class="px-4 py-2.5 rounded-xl border border-white/10 bg-white/5 text-xs font-semibold text-slate-400 hover:text-white transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-900 font-bold text-xs transition-all shadow-md shadow-cyan-500/20 active:scale-95">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ── MODAL PREVIEW FOTO BIOMETRIK ── -->
    <div x-show="modalPhotoOpen"
         x-cloak
         @click="modalPhotoOpen = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/85 backdrop-blur-md">
        <div @click.stop class="max-w-xs sm:max-w-sm w-full rounded-2xl sm:rounded-3xl border border-white/15 p-4 text-center shadow-2xl relative" style="background:#0f172a;">
            <button @click="modalPhotoOpen = false" class="absolute top-3 right-3 text-slate-400 hover:text-white p-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="w-40 h-40 sm:w-48 sm:h-48 rounded-2xl overflow-hidden mx-auto ring-2 ring-cyan-400/50 shadow-xl my-2">
                <img :src="modalPhotoImg" class="w-full h-full object-cover" alt="Foto Biometrik">
            </div>
            <h4 class="font-bold text-white text-sm mt-2" x-text="modalPhotoName"></h4>
            <p class="text-[11px] text-slate-400">Foto Biometrik Wajah Terdaftar</p>
        </div>
    </div>

</div>
@endsection
