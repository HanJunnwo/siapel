<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if(session('success'))<meta name="flash-success" content="{{ session('success') }}">@endif
    @if(session('error'))<meta name="flash-error" content="{{ session('error') }}">@endif
    <title>@yield('title', 'Siapel - Absensi Kominfo Sumut')</title>
    <!-- Brand Favicons & Web App Icons -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#0284c7">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <!-- Zero-Flicker Theme Detection & Application Script -->
    <script>
        (function() {
            const serverTheme = '{{ \App\Models\AppSetting::get('tema_sistem', 'dark') }}';
            const savedTheme = localStorage.getItem('siapel_theme') || serverTheme;
            if (savedTheme === 'light') {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
            } else {
                document.documentElement.classList.remove('light');
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        html.light body {
            background-color: #f8fafc !important;
            background-image: radial-gradient(ellipse at top left, rgba(6,182,212,0.06) 0%, transparent 50%), radial-gradient(ellipse at bottom right, rgba(59,130,246,0.06) 0%, transparent 50%) !important;
            color: #0f172a !important;
        }
        html.light .text-white { color: #0f172a !important; }
        html.light .text-slate-100 { color: #0f172a !important; }
        html.light .text-slate-200 { color: #1e293b !important; }
        html.light .text-slate-300 { color: #334155 !important; }
        html.light .text-slate-400 { color: #64748b !important; }
        html.light .border-white\/10, html.light .border-white\/5, html.light .border-white\/20 {
            border-color: #e2e8f0 !important;
        }
        html.light .divide-white\/5 > :not([hidden]) ~ :not([hidden]),
        html.light .divide-white\/10 > :not([hidden]) ~ :not([hidden]),
        html.light [class*="divide-white"] > :not([hidden]) ~ :not([hidden]),
        html.light [class*="divide-slate"] > :not([hidden]) ~ :not([hidden]) {
            border-color: #e2e8f0 !important;
        }
        html.light [style*="background: rgba(15,23,42"],
        html.light [style*="background: rgba(15, 23, 42"],
        html.light [style*="background: rgba(15,20,35"],
        html.light [style*="background: rgba(15, 20, 35"],
        html.light [style*="background:rgba(15,20,35"] {
            background: #ffffff !important;
            border-color: #e2e8f0 !important;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05) !important;
        }
        html.light input:not(.auth-input-group input),
        html.light select:not(.auth-input-group select),
        html.light textarea:not(.auth-input-group textarea) {
            background-color: #ffffff !important;
            border-color: #cbd5e1 !important;
            color: #0f172a !important;
            color-scheme: light !important;
        }
        html.light input[type="date"],
        html.light input[type="time"] {
            color-scheme: light !important;
            color: #0f172a !important;
        }
        html.dark input[type="date"],
        html.dark input[type="time"] {
            color-scheme: dark !important;
            color: #f8fafc !important;
        }

        /* Custom Confirm Dialog in Light Mode */
        html.light #sc-box {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.15) !important;
        }
        html.light #sc-title {
            color: #0f172a !important;
        }
        html.light #sc-msg {
            color: #475569 !important;
        }
        html.light #sc-cancel {
            border: 1px solid #cbd5e1 !important;
            color: #475569 !important;
            background: #f8fafc !important;
        }
        html.light #sc-cancel:hover {
            background: #f1f5f9 !important;
        }
        .auth-input-group input,
        .auth-input-group select,
        .auth-input-group textarea {
            border: none !important;
            border-width: 0 !important;
            outline: none !important;
            box-shadow: none !important;
            background: transparent !important;
        }
    </style>
</head>
<body class="min-h-screen font-jakarta" style="background-color: #090D16; background-image: radial-gradient(ellipse at top left, rgba(6,182,212,0.08) 0%, transparent 50%), radial-gradient(ellipse at bottom right, rgba(59,130,246,0.08) 0%, transparent 50%);">

    <!-- ── Brief Modern Loading Screen (Diskominfo Enterprise, Non-AI) ── -->
    <div id="siapel-page-loader" class="siapel-loader-overlay">
        <div class="siapel-loader-top-bar"></div>
        <div class="siapel-loader-content">
            <div class="siapel-spinner-box">
                <svg class="siapel-spinner-ring" viewBox="0 0 50 50">
                    <circle class="siapel-spinner-track" cx="25" cy="25" r="20" fill="none" stroke-width="3.5"/>
                    <circle class="siapel-spinner-thumb" cx="25" cy="25" r="20" fill="none" stroke-width="3.5" stroke-linecap="round"/>
                </svg>
                <div class="siapel-spinner-logo">
                    <img src="{{ asset('favicon.svg') }}" alt="Logo" class="w-6 h-6 object-contain">
                </div>
            </div>
            <div class="siapel-loader-text">
                <span class="siapel-loader-title">SIAPEL SUMUT</span>
                <span class="siapel-loader-subtitle">Memuat sistem...</span>
            </div>
        </div>
    </div>
    @if(auth()->check() && !auth()->user()->isAdmin())
    <!-- Sidebar (Desktop Mode - Fixed on Left for User) -->
    <aside
        class="hidden lg:flex lg:fixed lg:inset-y-0 lg:left-0 lg:z-30 w-64 flex-col justify-between overflow-y-auto"
        style="background: rgba(9,13,22,0.98); border-right: 1px solid rgba(255,255,255,0.08);"
    >
        <div>
            <!-- Brand -->
            <div class="p-6 border-b border-white/10 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-cyan-500/20 flex items-center justify-center border border-cyan-400/30">
                    <img src="{{ asset('favicon.svg') }}" alt="Logo" class="w-5 h-5 object-contain">
                </div>
                <div>
                    <p class="font-bold text-white text-sm">SIAPEL</p>
                    <p class="text-[11px] text-slate-400">Kominfo Sumut</p>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="p-4 space-y-1.5">
                <p class="px-3 text-[10px] font-bold tracking-wider text-slate-500 uppercase mb-2">Menu Utama</p>
                <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('user.dashboard') ? 'bg-cyan-500/15 text-cyan-400 border border-cyan-400/30 font-semibold' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('user.agenda') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('user.agenda') ? 'bg-cyan-500/15 text-cyan-400 border border-cyan-400/30 font-semibold' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Agenda</span>
                </a>
                <a href="{{ route('user.presensi') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('user.presensi') ? 'bg-cyan-500/15 text-cyan-400 border border-cyan-400/30 font-semibold' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Presensi</span>
                </a>
                <a href="{{ route('user.riwayat') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('user.riwayat') ? 'bg-cyan-500/15 text-cyan-400 border border-cyan-400/30 font-semibold' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Riwayat</span>
                </a>
                <a href="{{ route('user.profil') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('user.profil') ? 'bg-cyan-500/15 text-cyan-400 border border-cyan-400/30 font-semibold' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Profil</span>
                </a>
            </nav>
        </div>

        <!-- Bottom: Account & Logout -->
        <div class="p-4 border-t border-white/10 space-y-3">
            <div class="flex items-center gap-3 px-2">
                <div class="w-9 h-9 rounded-full bg-cyan-500/20 border border-cyan-400/30 flex items-center justify-center text-cyan-300 font-bold text-xs shrink-0">
                    {{ strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-slate-400 truncate">{{ auth()->user()->tipe_user_label }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" data-turbo="false">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-rose-400 bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/25 transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </aside>
    @endif

    <div class="min-h-screen flex flex-col {{ (auth()->check() && !auth()->user()->isAdmin()) ? 'lg:pl-64' : '' }}">
        @yield('content')
    </div>

    <!-- Toast Notification -->
    <div
        x-data="toastManager()"
        x-on:toast.window="show($event.detail)"
        class="fixed top-4 right-4 z-50 flex flex-col gap-2 pointer-events-none"
        style="max-width: 320px;"
    >
        <template x-for="toast in toasts" :key="toast.id">
            <div
                x-show="toast.visible"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-[-10px]"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 translate-y-[-10px]"
                :class="{
                    'border-emerald-400/40 bg-emerald-400/10': toast.type === 'success',
                    'border-rose-400/40 bg-rose-400/10': toast.type === 'error',
                    'border-cyan-400/40 bg-cyan-400/10': toast.type === 'info',
                    'border-amber-400/40 bg-amber-400/10': toast.type === 'warning'
                }"
                class="pointer-events-auto flex items-start gap-3 px-4 py-3 rounded-xl border backdrop-blur-xl shadow-xl"
            >
                <template x-if="toast.type === 'success'">
                    <svg class="w-5 h-5 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </template>
                <template x-if="toast.type === 'error'">
                    <svg class="w-5 h-5 text-rose-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </template>
                <template x-if="toast.type === 'warning'">
                    <svg class="w-5 h-5 text-amber-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </template>
                <template x-if="toast.type === 'info' || !toast.type">
                    <svg class="w-5 h-5 text-cyan-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </template>
                <div class="flex-1 min-w-0">
                    <p x-text="toast.message" class="text-sm text-white font-medium break-words"></p>
                </div>
                <button @click="dismiss(toast.id)" class="text-slate-400 hover:text-white flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </template>
    </div>

    @stack('scripts')
    <script>
        function toastManager() {
            return {
                toasts: [],
                show(detail) {
                    const id = Date.now();
                    this.toasts.push({ id, message: detail.message, type: detail.type || 'info', visible: true });
                    setTimeout(() => this.dismiss(id), detail.duration || 1000);
                },
                dismiss(id) {
                    const toast = this.toasts.find(t => t.id === id);
                    if (toast) toast.visible = false;
                    setTimeout(() => { this.toasts = this.toasts.filter(t => t.id !== id); }, 300);
                }
            }
        }
    </script>

    @stack('scripts')

<!-- ═══ SIAPEL CUSTOM CONFIRM DIALOG ═══ -->
<div id="sc-backdrop" style="display:none;position:fixed;inset:0;z-index:99998;background:rgba(0,0,0,0.65);backdrop-filter:blur(6px);display:none;align-items:center;justify-content:center;padding:1rem" onclick="if(event.target===this)window._scReject&&window._scReject()">
    <div id="sc-box" style="max-width:360px;width:100%;transform:scale(0.92);transition:transform 0.18s cubic-bezier(.34,1.56,.64,1);background:rgba(13,18,30,0.98);border-radius:1.25rem;padding:1.5rem;box-shadow:0 25px 60px rgba(0,0,0,.7);border:1px solid rgba(255,255,255,.08)">
        <div style="display:flex;align-items:flex-start;gap:0.75rem;margin-bottom:1.25rem">
            <div id="sc-icon" style="width:2.5rem;height:2.5rem;border-radius:0.75rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.1rem"></div>
            <div style="flex:1;min-width:0">
                <p id="sc-title" style="font-weight:700;font-size:0.875rem;color:#f1f5f9;line-height:1.3;margin:0"></p>
                <p id="sc-msg" style="font-size:0.75rem;color:#94a3b8;margin-top:0.25rem;line-height:1.5;margin-bottom:0"></p>
            </div>
        </div>
        <div style="display:flex;gap:0.625rem">
            <button id="sc-cancel" onclick="window._scReject&&window._scReject()" style="flex:1;padding:0.625rem 1rem;border-radius:0.75rem;border:1px solid rgba(255,255,255,.12);background:transparent;font-size:0.75rem;font-weight:600;color:#cbd5e1;cursor:pointer;transition:all 0.15s" onmouseover="this.style.background='rgba(255,255,255,.07)'" onmouseout="this.style.background='transparent'">Batal</button>
            <button id="sc-ok" style="flex:1;padding:0.625rem 1rem;border-radius:0.75rem;border:none;font-size:0.75rem;font-weight:700;color:#fff;cursor:pointer;transition:all 0.15s"></button>
        </div>
    </div>
</div>

<!-- ═══ SIAPEL CONFIRM + TOAST JS ═══ -->
<script>
(function(){
    // ── Custom Confirm ──────────────────────────────────────────────
    var bd=document.getElementById('sc-backdrop'),
        box=document.getElementById('sc-box'),
        ico=document.getElementById('sc-icon'),
        ttl=document.getElementById('sc-title'),
        msg=document.getElementById('sc-msg'),
        okBtn=document.getElementById('sc-ok');

    function closeConfirm(){
        bd.style.display='none';
        box.style.transform='scale(0.92)';
        document.removeEventListener('keydown',_esc);
    }
    function _esc(e){ if(e.key==='Escape'){ window._scReject&&window._scReject(); }}

    window._scReject=null;
    window.siapelConfirm=function(opts){
        opts=opts||{};
        var icons={danger:'🗑️',warning:'⚠️',reset:'🔄',logout:'🚪',info:'ℹ️'};
        var iconBg={danger:'rgba(239,68,68,.15)',warning:'rgba(245,158,11,.15)',reset:'rgba(245,158,11,.15)',logout:'rgba(239,68,68,.15)',info:'rgba(99,102,241,.15)'};
        var okBg={danger:'#dc2626',warning:'#d97706',reset:'#d97706',logout:'#dc2626',info:'#4f46e5'};
        var okHover={danger:'#b91c1c',warning:'#b45309',reset:'#b45309',logout:'#b91c1c',info:'#4338ca'};
        var t=opts.type||'danger';
        ico.textContent=icons[t]||'⚠️';
        ico.style.background=iconBg[t]||iconBg.danger;
        ttl.textContent=opts.title||'Konfirmasi';
        msg.textContent=opts.message||'Yakin ingin melanjutkan?';
        okBtn.textContent=opts.okLabel||'Ya, Lanjutkan';
        okBtn.style.background=okBg[t]||okBg.danger;
        okBtn.onmouseover=function(){this.style.background=okHover[t];};
        okBtn.onmouseout=function(){this.style.background=okBg[t];};
        bd.style.display='flex';
        setTimeout(function(){box.style.transform='scale(1)';},10);
        document.addEventListener('keydown',_esc);
        window._scReject=function(){closeConfirm();opts.onCancel&&opts.onCancel();};
        okBtn.onclick=function(){closeConfirm();opts.onConfirm&&opts.onConfirm();};
    };

    // ── Form Submit Interceptor ─────────────────────────────────────
    document.addEventListener('submit',function(e){
        var f=e.target;
        if(!f.dataset.siapelConfirm) return;
        e.preventDefault();
        window.siapelConfirm({
            type:f.dataset.confirmType||'danger',
            title:f.dataset.confirmTitle||'Konfirmasi Aksi',
            message:f.dataset.confirmMsg||'Yakin ingin melanjutkan?',
            okLabel:f.dataset.confirmOk||'Ya, Lanjutkan',
            onConfirm:function(){f.removeAttribute('data-siapel-confirm');f.submit();}
        });
    },true);

    // ── Toast System ────────────────────────────────────────────────
    // ── High-Contrast Dynamic Toast System (Light & Dark Mode) ────
    var tw=document.createElement('div');
    tw.setAttribute('style','position:fixed;top:1rem;right:1rem;z-index:99999;display:flex;flex-direction:column;gap:0.5rem;pointer-events:none;max-width:320px;width:calc(100vw - 2rem)');
    document.body.appendChild(tw);
    window.siapelToast=function(message,type,duration){
        type=type||'success';duration=duration||1000;
        var isLight=document.documentElement.classList.contains('light');
        var s={
            success: isLight 
                ? { b: '#059669', bg: '#ecfdf5', i: '✓', c: '#065f46', icBg: '#d1fae5', shadow: '0 8px 24px rgba(5,150,105,.2)' }
                : { b: 'rgba(52,211,153,.4)', bg: 'rgba(6,78,59,.92)', i: '✓', c: '#34d399', icBg: 'rgba(52,211,153,.2)', shadow: '0 8px 24px rgba(0,0,0,.5)' },
            error: isLight
                ? { b: '#e11d48', bg: '#fff1f2', i: '✕', c: '#9f1239', icBg: '#ffe4e6', shadow: '0 8px 24px rgba(225,29,72,.2)' }
                : { b: 'rgba(248,113,113,.4)', bg: 'rgba(136,19,55,.92)', i: '✕', c: '#f87171', icBg: 'rgba(248,113,113,.2)', shadow: '0 8px 24px rgba(0,0,0,.5)' },
            warning: isLight
                ? { b: '#d97706', bg: '#fffbeb', i: '!', c: '#78350f', icBg: '#fef3c7', shadow: '0 8px 24px rgba(217,119,6,.2)' }
                : { b: 'rgba(251,191,36,.4)', bg: 'rgba(120,53,15,.92)', i: '!', c: '#fbbf24', icBg: 'rgba(251,191,36,.2)', shadow: '0 8px 24px rgba(0,0,0,.5)' },
            info: isLight
                ? { b: '#0284c7', bg: '#f0f9ff', i: 'ℹ', c: '#0c4a6e', icBg: '#e0f2fe', shadow: '0 8px 24px rgba(2,132,199,.2)' }
                : { b: 'rgba(56,189,248,.4)', bg: 'rgba(12,74,110,.92)', i: 'ℹ', c: '#38bdf8', icBg: 'rgba(56,189,248,.2)', shadow: '0 8px 24px rgba(0,0,0,.5)' }
        }[type] || { b: '#0284c7', bg: '#f0f9ff', i: 'ℹ', c: '#0c4a6e', icBg: '#e0f2fe', shadow: '0 8px 24px rgba(2,132,199,.2)' };

        var el=document.createElement('div');
        el.setAttribute('style','pointer-events:auto;display:flex;align-items:center;gap:0.625rem;padding:0.75rem 1rem;border-radius:0.875rem;border:1.5px solid '+s.b+';background:'+s.bg+';backdrop-filter:blur(16px);box-shadow:'+s.shadow+';opacity:0;transform:translateX(110%);transition:opacity 0.22s,transform 0.22s cubic-bezier(.34,1.56,.64,1)');
        var txtColor = isLight ? s.c : '#f8fafc';
        el.innerHTML='<span style="width:1.35rem;height:1.35rem;border-radius:50%;background:'+s.icBg+';display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:900;color:'+s.c+';flex-shrink:0">'+s.i+'</span><span style="font-size:0.75rem;font-weight:700;color:'+txtColor+';flex:1;line-height:1.4">'+message+'</span>';
        tw.appendChild(el);
        requestAnimationFrame(function(){requestAnimationFrame(function(){el.style.opacity='1';el.style.transform='translateX(0)';});});
        setTimeout(function(){
            el.style.opacity='0';el.style.transform='translateX(110%)';
            setTimeout(function(){el.parentNode&&el.parentNode.removeChild(el);},280);
        },duration);
    };

    // ── Fast Dismissal for Page Loader ──
    function dismissSiapelLoader() {
        var el = document.getElementById('siapel-page-loader');
        if (!el || el.classList.contains('siapel-loader-hidden')) return;
        el.classList.add('siapel-loader-hidden');
        setTimeout(function() {
            if (el && el.parentNode) el.parentNode.removeChild(el);
        }, 320);
    }
    if (document.readyState === 'complete') {
        dismissSiapelLoader();
    } else {
        window.addEventListener('load', function() {
            setTimeout(dismissSiapelLoader, 100);
        });
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(dismissSiapelLoader, 150);
        });
    }
    setTimeout(dismissSiapelLoader, 450); // Safety fallback

    // Flash session toasts
    document.addEventListener('DOMContentLoaded',function(){
        var sf=document.querySelector('meta[name="flash-success"]');
        var ef=document.querySelector('meta[name="flash-error"]');
        if(sf&&sf.getAttribute('content')) setTimeout(function(){window.siapelToast(sf.getAttribute('content'),'success',1000);},200);
        if(ef&&ef.getAttribute('content')) setTimeout(function(){window.siapelToast(ef.getAttribute('content'),'error',1000);},200);
    });
})();
</script>
</body>
</html>
