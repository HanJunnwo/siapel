<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
    <div class="min-h-screen flex flex-col">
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
                    setTimeout(() => this.dismiss(id), detail.duration || 4000);
                },
                dismiss(id) {
                    const toast = this.toasts.find(t => t.id === id);
                    if (toast) toast.visible = false;
                    setTimeout(() => { this.toasts = this.toasts.filter(t => t.id !== id); }, 300);
                }
            }
        }
    </script>
</body>
</html>
