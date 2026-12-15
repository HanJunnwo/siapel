@php
    $otpChannel = strtolower((string) config('services.otp.channel', 'email')) === 'phone' ? 'phone' : 'email';
@endphp

@if($otpChannel === 'email')
    <div x-data="emailOtpBox('{{ old('email', '') }}')" class="space-y-3">
        <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Email</label>
            <div class="flex gap-2 items-center">
                <div class="auth-input-group rounded-xl px-3.5 py-2.5 flex-1 min-w-0">
                    <input
                        type="email"
                        name="email"
                        x-model="email"
                        autocomplete="email"
                        placeholder="Masukkan email aktif"
                        required
                        class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0"
                    >
                </div>
                <button
                    type="button"
                    @click="sendOtp()"
                    :disabled="loading || countdown > 0"
                    class="px-3 py-2.5 rounded-xl text-xs font-bold text-white {{ $btnClass ?? 'bg-sky-600 hover:bg-sky-500' }} disabled:opacity-50 disabled:cursor-not-allowed transition-colors whitespace-nowrap flex-shrink-0 cursor-pointer"
                >
                    <span x-show="!loading && countdown === 0">Kirim OTP</span>
                    <span x-show="loading" x-cloak>Mengirim...</span>
                    <span x-show="!loading && countdown > 0" x-cloak x-text="countdown + 'd'"></span>
                </button>
            </div>
            <p x-show="statusMsg" x-cloak x-text="statusMsg" :class="isError ? 'text-rose-500' : 'text-emerald-600 dark:text-emerald-400'" class="text-[11px] mt-1 font-medium"></p>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Kode OTP Email</label>
            <div class="auth-input-group rounded-xl px-3.5 py-2.5">
                <input
                    type="text"
                    name="otp"
                    value="{{ preg_replace('/\D+/', '', old('otp', '')) }}"
                    maxlength="6"
                    inputmode="numeric"
                    pattern="[0-9]*"
                    autocomplete="one-time-code"
                    @keydown="onlyDigitKey($event)"
                    @input="$el.value = $el.value.replace(/[^0-9]/g, '').slice(0, 6)"
                    placeholder="Masukkan 6 digit kode OTP"
                    required
                    class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 font-mono tracking-widest"
                >
            </div>
        </div>
    </div>
@else
    <div>
        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Email (opsional)</label>
        <div class="auth-input-group rounded-xl px-3.5 py-2.5">
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0">
        </div>
    </div>

    <div x-data="otpBox('{{ preg_replace('/\D+/', '', old('no_hp', '')) }}')" class="space-y-3">
        <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nomor HP (WhatsApp / SMS)</label>
            <div class="flex gap-2 items-center">
                <div class="auth-input-group rounded-xl px-3 py-2.5 flex items-center justify-center flex-shrink-0 select-none opacity-80">
                    <input
                        type="text"
                        value="08"
                        readonly
                        tabindex="-1"
                        aria-label="Awalan Nomor HP 08"
                        class="w-6 text-center bg-transparent text-sm font-bold text-slate-700 dark:text-slate-200 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 font-mono cursor-not-allowed select-none"
                    >
                </div>
                <div class="auth-input-group rounded-xl px-3 py-2.5 flex-1 min-w-0">
                    <input
                        type="text"
                        x-model="phoneSuffix"
                        inputmode="numeric"
                        pattern="[0-9]{9,11}"
                        minlength="9"
                        maxlength="11"
                        autocomplete="tel-national"
                        @keydown="onlyDigitKey($event)"
                        @paste.prevent="handlePhonePaste($event)"
                        @input="sanitizePhoneSuffix()"
                        placeholder="xxxxxxxxx (9-11 digit)"
                        required
                        class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 font-mono"
                    >
                </div>
                <input type="hidden" name="no_hp" :value="phoneSuffix ? ('08' + phoneSuffix) : ''">
                <button
                    type="button"
                    @click="sendOtp()"
                    :disabled="loading || countdown > 0"
                    class="px-3 py-2.5 rounded-xl text-xs font-bold text-white {{ $btnClass ?? 'bg-sky-600 hover:bg-sky-500' }} disabled:opacity-50 disabled:cursor-not-allowed transition-colors whitespace-nowrap flex-shrink-0 cursor-pointer"
                >
                    <span x-show="!loading && countdown === 0">Kirim OTP</span>
                    <span x-show="loading" x-cloak>Mengirim...</span>
                    <span x-show="!loading && countdown > 0" x-cloak x-text="countdown + 'd'"></span>
                </button>
            </div>
            <p x-show="statusMsg" x-cloak x-text="statusMsg" :class="isError ? 'text-rose-500' : 'text-emerald-600 dark:text-emerald-400'" class="text-[11px] mt-1 font-medium"></p>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Kode OTP</label>
            <div class="auth-input-group rounded-xl px-3.5 py-2.5">
                <input
                    type="text"
                    name="otp"
                    value="{{ preg_replace('/\D+/', '', old('otp', '')) }}"
                    maxlength="6"
                    inputmode="numeric"
                    pattern="[0-9]*"
                    autocomplete="one-time-code"
                    @keydown="onlyDigitKey($event)"
                    @input="$el.value = $el.value.replace(/[^0-9]/g, '').slice(0, 6)"
                    placeholder="Masukkan 6 digit kode OTP"
                    required
                    class="w-full bg-transparent text-sm text-slate-900 dark:text-white placeholder-slate-400 border-0 border-none outline-none ring-0 focus:ring-0 focus:outline-none shadow-none p-0 font-mono tracking-widest"
                >
            </div>
        </div>
    </div>
@endif
