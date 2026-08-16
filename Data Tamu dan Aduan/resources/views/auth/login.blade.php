<x-guest-layout>
    <div x-data="loginHandler()">
        <!-- Header -->
        <div class="mb-6">
            <h2 class="heading-font text-2xl font-bold text-gray-950 dark:text-white tracking-tight">Selamat Datang</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1 font-medium">Masuk ke dashboard Sistem Informasi BKPSDM</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-6" :status="session('status')" />

        <!-- Tab Switcher -->
        <div class="flex p-1 mb-6 bg-gray-100 dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
            <button type="button" @click="tab = 'password'" 
                    :class="tab === 'password' ? 'bg-white dark:bg-gray-900 text-indigo-600 dark:text-indigo-400 shadow font-bold' : 'text-gray-500 dark:text-gray-400 font-medium'"
                    class="flex-1 py-2 text-xs rounded-lg transition-all flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z"></path></svg>
                Password
            </button>
            <button type="button" @click="tab = 'wa'" 
                    :class="tab === 'wa' ? 'bg-white dark:bg-gray-900 text-emerald-600 dark:text-emerald-400 shadow font-bold' : 'text-gray-500 dark:text-gray-400 font-medium'"
                    class="flex-1 py-2 text-xs rounded-lg transition-all flex items-center justify-center gap-2">
                <svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                WhatsApp OTP
            </button>
        </div>

        <!-- Form Password Standard -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5" x-show="tab === 'password'">
            @csrf
            <!-- Username -->
            <div class="space-y-1.5">
                <label for="username" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username"
                       class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition shadow-sm"
                       placeholder="Masukkan username anda...">
                <x-input-error :messages="$errors->get('username')" class="mt-1.5" />
            </div>

            <!-- Password -->
            <div class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <label for="password" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Kata Sandi</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 transition">
                            Lupa password?
                        </a>
                    @endif
                </div>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition shadow-sm"
                       placeholder="••••••••">
                <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <input id="remember_me" type="checkbox" name="remember"
                       class="h-4 w-4 rounded border-gray-300 dark:border-gray-700 text-indigo-600 focus:ring-indigo-500/20 dark:bg-gray-900 transition">
                <label for="remember_me" class="ml-2.5 text-sm text-gray-600 dark:text-gray-400 font-medium select-none">Ingat saya</label>
            </div>

            <!-- Submit -->
            <button type="submit" class="w-full inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition">
                Masuk ke Sistem
            </button>
        </form>

        <!-- Form WhatsApp OTP -->
        <div x-show="tab === 'wa'" class="space-y-5">
            <!-- Step 1: Request OTP -->
            <div x-show="step === 1" class="space-y-4">
                <div class="space-y-1.5">
                    <label for="no_hp" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Nomor WhatsApp Terdaftar</label>
                    <input type="text" x-model="noHp" id="no_hp" placeholder="Contoh: 08xxxxxxxxxx"
                           class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition shadow-sm" />
                </div>

                <div x-show="waError" class="p-3 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 rounded-lg text-xs font-medium" x-text="waError"></div>

                <button type="button" @click="sendOtp()" :disabled="isSending || !noHp"
                        class="w-full inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600 transition disabled:opacity-50 gap-2">
                    <svg x-show="isSending" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span x-text="isSending ? 'Mengirim Kode...' : 'Kirim Kode OTP WhatsApp'"></span>
                </button>
            </div>

            <!-- Step 2: Verify OTP -->
            <div x-show="step === 2" class="space-y-4">
                <div class="p-3 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 rounded-lg text-xs text-emerald-700 dark:text-emerald-300 font-medium" x-text="successMessage"></div>

                <div class="space-y-1.5">
                    <label for="otp_code" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider text-center">Masukkan 6 Digit Kode OTP</label>
                    <input type="text" x-model="otpCode" id="otp_code" maxlength="6" placeholder="123456"
                           class="block w-full text-center tracking-[0.5em] font-mono text-xl font-bold rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-gray-900 dark:text-gray-200 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition shadow-sm" />
                </div>

                <div x-show="waError" class="p-3 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 rounded-lg text-xs font-medium" x-text="waError"></div>

                <button type="button" @click="verifyOtp()" :disabled="isVerifying || otpCode.length !== 6"
                        class="w-full inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600 transition disabled:opacity-50 gap-2">
                    <svg x-show="isVerifying" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span x-text="isVerifying ? 'Memverifikasi...' : 'Verifikasi & Masuk'"></span>
                </button>

                <div class="flex items-center justify-between text-xs pt-2">
                    <button type="button" @click="step = 1; waError = null;" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 underline">Ganti Nomor HP</button>
                    <button type="button" @click="sendOtp()" :disabled="timer > 0" class="text-emerald-600 dark:text-emerald-400 font-semibold hover:underline disabled:opacity-50">
                        <span x-show="timer > 0" x-text="'Kirim ulang (' + timer + 's)'"></span>
                        <span x-show="timer <= 0">Kirim Ulang Kode</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function loginHandler() {
            return {
                tab: 'password', // 'password' or 'wa'
                step: 1,
                noHp: '',
                otpCode: '',
                isSending: false,
                isVerifying: false,
                waError: null,
                successMessage: '',
                timer: 0,
                interval: null,

                async sendOtp() {
                    if (!this.noHp) return;
                    this.isSending = true;
                    this.waError = null;

                    try {
                        const response = await fetch("{{ route('login.wa-otp.send') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({ no_hp: this.noHp })
                        });

                        const data = await response.json();

                        if (response.ok && data.status) {
                            this.successMessage = data.message;
                            this.step = 2;
                            this.startTimer(60);
                        } else {
                            this.waError = data.message || 'Gagal mengirim kode OTP.';
                        }
                    } catch (e) {
                        this.waError = 'Terjadi kesalahan sistem.';
                    } finally {
                        this.isSending = false;
                    }
                },

                async verifyOtp() {
                    if (this.otpCode.length !== 6) return;
                    this.isVerifying = true;
                    this.waError = null;

                    try {
                        const response = await fetch("{{ route('login.wa-otp.verify') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({ no_hp: this.noHp, otp: this.otpCode })
                        });

                        const data = await response.json();

                        if (response.ok && data.status) {
                            window.location.href = data.redirect;
                        } else {
                            this.waError = data.message || 'Kode OTP tidak valid.';
                        }
                    } catch (e) {
                        this.waError = 'Terjadi kesalahan sistem.';
                    } finally {
                        this.isVerifying = false;
                    }
                },

                startTimer(seconds) {
                    this.timer = seconds;
                    if (this.interval) clearInterval(this.interval);
                    this.interval = setInterval(() => {
                        if (this.timer > 0) {
                            this.timer--;
                        } else {
                            clearInterval(this.interval);
                        }
                    }, 1000);
                }
            };
        }
    </script>
</x-guest-layout>

