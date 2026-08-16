<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 dark:text-gray-100 leading-tight tracking-tight">
            {{ __('Konfigurasi WhatsApp Bot') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="whatsappConfig()" x-init="initPolling()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Main Premium Card -->
            <div class="relative overflow-hidden bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl shadow-2xl sm:rounded-3xl border border-white/40 dark:border-gray-700/50">
                
                <!-- Decorative Background Blobs -->
                <div class="absolute top-0 -left-4 w-72 h-72 bg-blue-300 dark:bg-blue-900 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
                <div class="absolute top-0 -right-4 w-72 h-72 bg-sky-300 dark:bg-sky-900 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse" style="animation-delay: 2s;"></div>
                <div class="absolute -bottom-8 left-20 w-72 h-72 bg-cyan-300 dark:bg-cyan-900 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse" style="animation-delay: 4s;"></div>

                <div class="relative p-8 md:p-12 text-gray-900 dark:text-gray-100 flex flex-col md:flex-row items-center justify-between gap-10">
                    
                    <!-- Info Section -->
                    <div class="flex-1 space-y-6 z-10">
                        <div>
                            <h3 class="text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white sm:text-4xl heading-font">
                                Server <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-500 to-cyan-400">Notifikasi</span>
                            </h3>
                            <p class="mt-4 text-lg text-gray-500 dark:text-gray-400 leading-relaxed max-w-2xl font-medium">
                                Sistem ini menggunakan Node.js microservice mandiri. Terbebas dari limitasi pihak ketiga (bebas kuota) dengan data privasi 100% lokal.
                            </p>
                        </div>
                        
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 mt-8 bg-gray-50/70 dark:bg-gray-800/60 p-5 rounded-2xl border border-gray-100 dark:border-gray-700/50 backdrop-blur-sm shadow-inner">
                            <span class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest">Status Engine:</span>
                            
                            <!-- Badges -->
                            <template x-if="status === 'loading'">
                                <div class="flex items-center gap-2 px-4 py-2 bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-full border border-gray-200 dark:border-gray-700 shadow-sm">
                                    <span class="flex h-2.5 w-2.5 relative">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-gray-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-gray-500"></span>
                                    </span>
                                    <span class="text-sm font-semibold">Memeriksa koneksi...</span>
                                </div>
                            </template>
                            
                            <template x-if="status === 'server_mati'">
                                <div class="flex items-center gap-2 px-4 py-2 bg-rose-50 dark:bg-rose-900/30 text-rose-700 dark:text-rose-400 rounded-full border border-rose-200 dark:border-rose-800 shadow-sm">
                                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-rose-500"></span>
                                    <span class="text-sm font-bold">Server Offline</span>
                                </div>
                            </template>

                            <template x-if="status === 'initializing'">
                                <div class="flex items-center gap-2 px-4 py-2 bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 rounded-full border border-amber-200 dark:border-amber-800 shadow-sm">
                                    <svg class="animate-spin h-4 w-4 text-amber-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span class="text-sm font-bold">Memulai Client</span>
                                </div>
                            </template>
                            
                            <template x-if="status === 'waiting_for_qr'">
                                <div class="flex items-center gap-2 px-4 py-2 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-full border border-blue-200 dark:border-blue-800 shadow-sm">
                                    <span class="flex h-2.5 w-2.5 relative">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-blue-500"></span>
                                    </span>
                                    <span class="text-sm font-bold">Menunggu Scan QR</span>
                                </div>
                            </template>

                            <template x-if="status === 'authenticated'">
                                <div class="flex items-center gap-2 px-4 py-2 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full border border-indigo-200 dark:border-indigo-800 shadow-sm">
                                    <svg class="animate-spin h-4 w-4 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span class="text-sm font-bold">QR Scanned - Memuat Sesi...</span>
                                </div>
                            </template>

                            <template x-if="status === 'connected'">
                                <div class="flex items-center gap-2 px-4 py-2 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 rounded-full border border-emerald-200 dark:border-emerald-800 shadow-sm">
                                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.8)]"></span>
                                    <span class="text-sm font-bold tracking-wide">Terkoneksi & Aktif</span>
                                </div>
                            </template>
                            
                            <template x-if="status === 'disconnected'">
                                <div class="flex items-center gap-2 px-4 py-2 bg-orange-50 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400 rounded-full border border-orange-200 dark:border-orange-800 shadow-sm">
                                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-orange-500"></span>
                                    <span class="text-sm font-bold">Sesi Terputus</span>
                                </div>
                            </template>
                        </div>
                        
                        <div class="pt-6">
                            <button @click="restartBot" :disabled="isRestarting || status === 'server_mati'" 
                                    class="group relative inline-flex items-center justify-center px-8 py-3.5 text-base font-bold text-white transition-all duration-300 bg-blue-600 dark:bg-blue-500 border border-transparent rounded-2xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 hover:bg-blue-700 dark:hover:bg-blue-600 shadow-[0_10px_20px_rgba(37,99,235,0.25)] disabled:opacity-50 disabled:cursor-not-allowed overflow-hidden">
                                
                                <div class="absolute inset-0 w-full h-full bg-gradient-to-br from-white/20 to-transparent dark:from-white/5 rounded-2xl"></div>
                                
                                <svg x-show="isRestarting" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                
                                <svg x-show="!isRestarting" class="w-5 h-5 mr-2.5 transition-transform duration-300 group-hover:-rotate-180 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"></path></svg>
                                
                                <span class="relative tracking-wide text-white" x-text="isRestarting ? 'Merestart Sistem...' : 'Mulai Ulang Bot'"></span>
                            </button>
                        </div>
                    </div>

                    <!-- Right Icon / QR Section (Glassmorphism card) -->
                    <div class="w-full md:w-5/12 flex justify-center items-center p-8 bg-white/50 dark:bg-gray-800/50 backdrop-blur-xl rounded-3xl min-h-[350px] border border-white/60 dark:border-gray-700/60 shadow-xl dark:shadow-2xl z-10 relative overflow-hidden group transition-all duration-500 hover:shadow-2xl">
                        
                        <!-- Shine effect on hover -->
                        <div class="absolute inset-0 bg-gradient-to-tr from-white/0 via-white/40 to-white/0 dark:from-white/0 dark:via-white/10 dark:to-white/0 transform -translate-x-full group-hover:translate-x-full transition-transform duration-1000 ease-in-out"></div>

                        <!-- States -->
                        <template x-if="status === 'loading' || status === 'initializing'">
                            <div class="text-center transform transition-all duration-500">
                                <div class="relative w-28 h-28 mx-auto mb-6">
                                    <div class="absolute inset-0 border-4 border-blue-100 dark:border-blue-900/50 rounded-full"></div>
                                    <div class="absolute inset-0 border-4 border-blue-500 rounded-full border-t-transparent animate-spin"></div>
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <svg class="w-10 h-10 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25c4.97 0 9-4.03 9-9s-4.03-9-9-9-9 4.03-9 9 4.03 9 9 9z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v4.5l3 3"></path></svg>
                                    </div>
                                </div>
                                <h4 class="text-2xl font-bold text-gray-900 dark:text-white heading-font">Menyiapkan Engine</h4>
                                <p class="mt-2 text-blue-600 dark:text-blue-400 font-semibold tracking-wide text-sm">Harap tunggu sebentar...</p>
                            </div>
                        </template>

                        <template x-if="status === 'waiting_for_qr'">
                            <div class="text-center transform transition-all duration-500 w-full max-w-sm">
                                <!-- Mode Switcher Tabs -->
                                <div class="flex items-center justify-center p-1 mb-6 bg-gray-200/60 dark:bg-gray-700/60 rounded-2xl">
                                    <button @click="pairingMode = 'qr'" :class="pairingMode === 'qr' ? 'bg-white dark:bg-gray-800 text-blue-600 dark:text-blue-400 shadow-md font-bold' : 'text-gray-600 dark:text-gray-400 font-medium'" class="flex-1 py-2 px-3 text-xs rounded-xl transition-all">
                                        Scan QR Code
                                    </button>
                                    <button @click="pairingMode = 'phone'" :class="pairingMode === 'phone' ? 'bg-white dark:bg-gray-800 text-blue-600 dark:text-blue-400 shadow-md font-bold' : 'text-gray-600 dark:text-gray-400 font-medium'" class="flex-1 py-2 px-3 text-xs rounded-xl transition-all">
                                        Tautkan No HP
                                    </button>
                                </div>

                                <!-- Mode QR Code -->
                                <div x-show="pairingMode === 'qr'">
                                    <div class="relative p-4 bg-white rounded-3xl shadow-2xl inline-block mb-4 border border-gray-100 group-hover:scale-105 transition-transform duration-300">
                                        <div class="absolute -inset-1 bg-gradient-to-br from-blue-400 via-sky-400 to-cyan-400 rounded-3xl blur opacity-30 group-hover:opacity-60 transition duration-500 animate-pulse"></div>
                                        <img :src="qrCode" alt="Scan QR Code" class="relative w-60 h-60 object-contain rounded-2xl bg-white" />
                                    </div>
                                    <h4 class="text-xl font-bold text-gray-900 dark:text-white heading-font">Scan QR Code</h4>
                                    <p class="text-xs mt-1 text-gray-500 dark:text-gray-400 font-medium">Buka WhatsApp > Perangkat Tertaut > Scan Kode QR</p>
                                </div>

                                <!-- Mode Phone Pairing Code -->
                                <div x-show="pairingMode === 'phone'" class="space-y-4">
                                    <div x-show="!pairingCode">
                                        <h4 class="text-xl font-bold text-gray-900 dark:text-white heading-font mb-2">Tautkan dengan Nomor HP</h4>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Masukkan nomor HP akun WhatsApp Bot yang akan ditautkan</p>
                                        
                                        <div class="space-y-3">
                                            <input type="text" x-model="pairingPhone" placeholder="Contoh: 08xxxxxxxxxx" 
                                                   class="w-full text-center text-sm font-semibold rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:border-blue-500 focus:ring-blue-500" />
                                            <button @click="getPairingCode" :disabled="isRequestingCode || !pairingPhone"
                                                    class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md transition disabled:opacity-50 flex items-center justify-center gap-2">
                                                <svg x-show="isRequestingCode" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                                <span x-text="isRequestingCode ? 'Meminta Kode...' : 'Dapatkan Kode Penautan'"></span>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Tampilan Pairing Code -->
                                    <div x-show="pairingCode" class="bg-blue-50/80 dark:bg-blue-950/50 p-5 rounded-2xl border border-blue-200 dark:border-blue-800 text-center">
                                        <p class="text-xs font-semibold text-blue-700 dark:text-blue-300 uppercase tracking-wider mb-2">Kode Penautan WhatsApp</p>
                                        <div class="text-3xl font-mono font-black text-blue-600 dark:text-blue-400 tracking-widest my-2 select-all" x-text="pairingCode"></div>
                                        <p class="text-xs text-gray-600 dark:text-gray-300 mt-2 font-medium">Buka WhatsApp HP > Perangkat Tertaut > Tautkan dengan nomor telepon > Masukkan kode 8 digit di atas.</p>
                                        <button @click="pairingCode = null" class="mt-4 text-xs font-bold text-gray-500 hover:text-gray-700 dark:text-gray-400 underline">Gunakan nomor lain</button>
                                    </div>

                                    <div x-show="pairingError" class="p-3 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 rounded-xl text-xs font-medium" x-text="pairingError"></div>
                                </div>
                            </div>
                        </template>


                        <template x-if="status === 'authenticated'">
                            <div class="text-center transform transition-all duration-500">
                                <div class="relative w-28 h-28 mx-auto mb-6">
                                    <div class="absolute inset-0 border-4 border-indigo-100 dark:border-indigo-900/50 rounded-full"></div>
                                    <div class="absolute inset-0 border-4 border-indigo-500 rounded-full border-t-transparent animate-spin"></div>
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <svg class="w-10 h-10 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                </div>
                                <h4 class="text-2xl font-bold text-gray-900 dark:text-white heading-font">QR Berhasil Di-scan!</h4>
                                <p class="mt-2 text-indigo-600 dark:text-indigo-400 font-semibold tracking-wide text-sm">Sedang menyinkronkan sesi WhatsApp...</p>
                            </div>
                        </template>

                        <template x-if="status === 'connected'">
                            <div class="text-center transform transition-all duration-500">
                                <div class="relative w-36 h-36 mx-auto mb-8">
                                    <div class="absolute inset-0 bg-emerald-200 dark:bg-emerald-900/40 rounded-full animate-ping opacity-60"></div>
                                    <div class="relative flex items-center justify-center w-full h-full bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-full shadow-[0_0_50px_rgba(16,185,129,0.5)] text-white transform group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-16 h-16 drop-shadow-md" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path></svg>
                                    </div>
                                </div>
                                <h4 class="text-3xl font-extrabold text-gray-900 dark:text-white heading-font">Sistem Aktif</h4>
                                <p class="mt-3 text-emerald-600 dark:text-emerald-400 font-semibold tracking-wide">Pusat notifikasi beroperasi normal.</p>
                            </div>
                        </template>

                        <template x-if="status === 'server_mati'">
                            <div class="text-center transform transition-all duration-500">
                                <div class="relative w-32 h-32 mx-auto mb-6 text-rose-500">
                                    <div class="absolute inset-0 bg-rose-100 dark:bg-rose-900/30 rounded-full opacity-60"></div>
                                    <svg class="relative w-full h-full p-7 drop-shadow-lg" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                </div>
                                <h4 class="text-2xl font-bold text-gray-900 dark:text-white heading-font">Server Terputus</h4>
                                <p class="mt-3 text-rose-500 dark:text-rose-400 font-medium max-w-[250px] mx-auto leading-relaxed">Microservice Node.js tidak merespons. Pastikan script berjalan di terminal.</p>
                            </div>
                        </template>

                        <template x-if="status === 'disconnected'">
                            <div class="text-center transform transition-all duration-500">
                                <div class="relative w-32 h-32 mx-auto mb-6 text-orange-500">
                                    <div class="absolute inset-0 bg-orange-100 dark:bg-orange-900/30 rounded-full opacity-60"></div>
                                    <svg class="relative w-full h-full p-7 drop-shadow-lg" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3l1.664 1.664m14.672 14.672L21 21M4.326 4.326A9 9 0 1019.674 19.674M8 8l8 8"></path></svg>
                                </div>
                                <h4 class="text-2xl font-bold text-gray-900 dark:text-white heading-font">Sesi Log Out</h4>
                                <p class="mt-3 text-orange-600 dark:text-orange-400 font-medium">Koneksi ponsel ditutup. Klik Restart untuk menautkan ulang.</p>
                            </div>
                        </template>

                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function whatsappConfig() {
            return {
                status: 'loading',
                qrCode: null,
                isRestarting: false,
                pollingInterval: null,
                failedCount: 0,
                pairingMode: 'qr', // 'qr' or 'phone'
                pairingPhone: '',
                pairingCode: null,
                isRequestingCode: false,
                pairingError: null,

                
                initPolling() {
                    this.fetchStatus();
                    // Poll setiap 3 detik
                    this.pollingInterval = setInterval(() => {
                        if (!this.isRestarting) {
                            this.fetchStatus();
                        }
                    }, 3000);

                    window.addEventListener('beforeunload', () => {
                        if (this.pollingInterval) {
                            clearInterval(this.pollingInterval);
                        }
                    });
                },

                async fetchStatus() {
                    try {
                        const response = await fetch("{{ route('admin.whatsapp.status') }}");
                        if (!response.ok) throw new Error("HTTP error " + response.status);
                        const data = await response.json();
                        
                        if (data.status && data.status !== 'server_mati') {
                            this.failedCount = 0;
                            this.status = data.status;
                            if (data.qr_code) {
                                this.qrCode = data.qr_code;
                            }
                        } else {
                            this.handleFetchError();
                        }
                    } catch (error) {
                        this.handleFetchError();
                    }
                },

                handleFetchError() {
                    this.failedCount++;
                    // Hanya ubah ke status 'server_mati' jika 3x berturut-turut gagal polling (mencegah kedap-kedip akibat delay jaringan)
                    if (this.failedCount >= 3) {
                        this.status = 'server_mati';
                        this.qrCode = null;
                    }
                },

                async restartBot() {
                    this.isRestarting = true;
                    this.status = 'initializing';
                    this.failedCount = 0;
                    
                    try {
                        const response = await fetch("{{ route('admin.whatsapp.restart') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        });
                        await response.json();
                    } catch (error) {
                        console.error("Gagal me-restart", error);
                    }
                    
                    // Tunggu sedikit sebelum polling dilanjutkan agar script bot sempat inisialisasi ulang
                    setTimeout(() => {
                        this.isRestarting = false;
                        this.fetchStatus();
                    }, 2500);
                },

                async getPairingCode() {
                    if (!this.pairingPhone) return;
                    this.isRequestingCode = true;
                    this.pairingError = null;
                    this.pairingCode = null;

                    try {
                        const response = await fetch("{{ route('admin.whatsapp.pairing-code') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({ phone_number: this.pairingPhone })
                        });

                        const data = await response.json();
                        if (data.status && data.code) {
                            this.pairingCode = data.code;
                        } else {
                            this.pairingError = data.error || 'Gagal meminta kode pairing.';
                        }
                    } catch (error) {
                        this.pairingError = 'Terjadi kesalahan jaringan.';
                    } finally {
                        this.isRequestingCode = false;
                    }
                }
            };
        }

    </script>
    @endpush
</x-app-layout>
