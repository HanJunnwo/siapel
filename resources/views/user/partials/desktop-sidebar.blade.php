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
