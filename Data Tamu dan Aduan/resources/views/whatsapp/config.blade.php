<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-900 dark:text-gray-100 leading-tight tracking-tight">
                {{ __('Konfigurasi WhatsApp Bot') }}
            </h2>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300">
                    Microservice v2.1
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-12" x-data="whatsappConfig()" x-init="initPolling()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- ========================================================================= -->
            <!-- 1. TAMPILAN STANDAR (CARD UTAMA) -->
            <!-- ========================================================================= -->
            <div x-show="!showTerminal" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform scale-95"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 class="relative overflow-hidden bg-white/90 dark:bg-gray-900/90 backdrop-blur-xl shadow-2xl sm:rounded-3xl border border-white/60 dark:border-gray-700/50">
                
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
                        
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 mt-8 bg-gray-50/80 dark:bg-gray-800/60 p-5 rounded-2xl border border-gray-100 dark:border-gray-700/50 backdrop-blur-sm shadow-inner">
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
                        
                        <!-- Action Buttons Row -->
                        <div class="pt-6 flex flex-wrap items-center gap-4">
                            <button @click="restartBot" :disabled="isRestarting || status === 'server_mati'" 
                                    class="group relative inline-flex items-center justify-center px-7 py-3 text-sm font-bold text-white transition-all duration-300 bg-blue-600 dark:bg-blue-500 border border-transparent rounded-2xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 hover:bg-blue-700 dark:hover:bg-blue-600 shadow-[0_10px_20px_rgba(37,99,235,0.25)] disabled:opacity-50 disabled:cursor-not-allowed overflow-hidden">
                                
                                <div class="absolute inset-0 w-full h-full bg-gradient-to-br from-white/20 to-transparent dark:from-white/5 rounded-2xl"></div>
                                
                                <svg x-show="isRestarting" class="animate-spin -ml-1 mr-2.5 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                
                                <svg x-show="!isRestarting" class="w-4 h-4 mr-2 transition-transform duration-300 group-hover:-rotate-180 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"></path></svg>
                                
                                <span class="relative tracking-wide text-white" x-text="isRestarting ? 'Merestart Sistem...' : 'Mulai Ulang Bot'"></span>
                            </button>

                            <!-- Button Buka Terminal Mode (Adaptif dengan tema) -->
                            <button @click="showTerminal = true" 
                                    class="relative inline-flex items-center justify-center px-6 py-3 text-sm font-bold transition-all duration-300 border rounded-2xl shadow-lg bg-slate-900 text-emerald-400 hover:bg-slate-800 border-slate-700 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-emerald-400 dark:border-slate-600 gap-2.5">
                                <span class="flex h-2.5 w-2.5 relative">
                                    <span :class="status === 'connected' ? 'bg-emerald-400' : 'bg-amber-400'" class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75"></span>
                                    <span :class="status === 'connected' ? 'bg-emerald-500' : 'bg-amber-500'" class="relative inline-flex rounded-full h-2.5 w-2.5"></span>
                                </span>
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 7.5l3 3-3 3m4.5 0h4.5m-10.5 6h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0018.75 4.5H5.25A2.25 2.25 0 003 6.75v10.5A2.25 2.25 0 005.25 18.75z"></path></svg>
                                <span>Buka Terminal Mode</span>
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


            <!-- ========================================================================= -->
            <!-- 2. TAMPILAN TERMINAL MODE (MENGGANTIKAN CARD & MEMILIKI LIVE QR SCANNER) -->
            <!-- ========================================================================= -->
            <div x-show="showTerminal" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform scale-95"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 class="relative rounded-3xl overflow-hidden shadow-2xl border bg-slate-50 border-slate-200 text-slate-800 dark:bg-[#0B0F19] dark:border-slate-800 dark:text-slate-200 transition-colors duration-300">
                
                <!-- Terminal Window Header (Adaptif Gelap / Terang) -->
                <div class="flex flex-wrap items-center justify-between px-6 py-4 bg-slate-200/80 dark:bg-slate-900/90 border-b border-slate-300 dark:border-slate-800 backdrop-blur-md gap-4">
                    
                    <!-- Left: Window Controls & Title -->
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-2">
                            <span class="w-3.5 h-3.5 rounded-full bg-rose-500 inline-block shadow-sm"></span>
                            <span class="w-3.5 h-3.5 rounded-full bg-amber-500 inline-block shadow-sm"></span>
                            <span class="w-3.5 h-3.5 rounded-full bg-emerald-500 inline-block shadow-sm"></span>
                        </div>
                        <span class="text-xs font-mono font-medium ml-2 select-none flex items-center gap-2">
                            <span class="text-emerald-600 dark:text-emerald-400 font-bold">bkpsdm-bot@node</span>:<span class="text-blue-600 dark:text-blue-400">~</span>$ 
                            <span class="text-[11px] text-slate-500 dark:text-slate-400">live-console.log</span>
                        </span>
                    </div>

                    <!-- Right: Stats & Actions -->
                    <div class="flex items-center gap-3 text-xs font-sans">
                        <template x-if="terminalStats.memoryRssMb">
                            <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-lg bg-white/80 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-[11px] border border-slate-300 dark:border-slate-700 font-mono shadow-sm">
                                RAM: <strong class="ml-1 text-blue-600 dark:text-cyan-400" x-text="terminalStats.memoryRssMb + ' MB'"></strong>
                            </span>
                        </template>

                        <button @click="copyLogs" title="Salin seluruh log" 
                                class="px-3 py-1.5 rounded-xl bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 transition flex items-center gap-1.5 border border-slate-300 dark:border-slate-700 shadow-sm font-semibold">
                            <svg class="w-3.5 h-3.5 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            <span x-text="copied ? 'Tersalin!' : 'Salin Log'"></span>
                        </button>

                        <button @click="clearLogs" title="Bersihkan log" 
                                class="px-3 py-1.5 rounded-xl bg-white dark:bg-slate-800 hover:bg-rose-50 dark:hover:bg-slate-700 text-rose-600 dark:text-rose-400 transition flex items-center gap-1.5 border border-slate-300 dark:border-slate-700 shadow-sm font-semibold">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            <span>Bersihkan</span>
                        </button>

                        <!-- Tombol Tutup Terminal Mode / Kembali -->
                        <button @click="showTerminal = false" 
                                class="px-4 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold transition flex items-center gap-1.5 shadow-md shadow-blue-500/20">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                            <span>Tutup Terminal</span>
                        </button>
                    </div>
                </div>

                <!-- Terminal Content Grid (Left: Console Log, Right: Live QR & Status Box) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-0 divide-y lg:divide-y-0 lg:divide-x divide-slate-200 dark:divide-slate-800">
                    
                    <!-- LEFT COLUMN: Live Terminal Console & CLI Input (7 / 12 cols) -->
                    <div class="lg:col-span-7 flex flex-col justify-between bg-white dark:bg-[#0B0F19] transition-colors duration-300">
                        
                        <!-- Terminal Log Stream -->
                        <div id="terminal-body" 
                             class="p-5 h-[420px] overflow-y-auto space-y-2 text-[12.5px] leading-relaxed select-text font-mono scroll-smooth">
                            
                            <!-- Welcome Banner -->
                            <div class="text-slate-400 dark:text-slate-500 pb-3 border-b border-slate-200 dark:border-slate-800/80 mb-3 select-none text-xs">
                                <div class="font-bold text-slate-700 dark:text-slate-300">=== BKPSDM WHATSAPP BOT ENGINE TERMINAL CONSOLE ===</div>
                                <div>Versi: 2.1.0-release | Mode: Real-time Live Log Stream</div>
                                <div class="text-[11px] text-slate-400 dark:text-slate-600 mt-0.5">Ketik 'help' di bawah atau gunakan tombol perintah cepat.</div>
                            </div>

                            <!-- Logs Feed List -->
                            <template x-for="log in logs" :key="log.id">
                                <div class="flex items-start gap-2.5 font-mono">
                                    <span class="text-slate-400 dark:text-slate-600 shrink-0 text-[11px] select-none" x-text="'[' + log.time + ']'"></span>
                                    
                                    <!-- Command prompt log -->
                                    <template x-if="log.type === 'cmd'">
                                        <span class="text-amber-600 dark:text-amber-300 font-bold" x-text="log.message"></span>
                                    </template>
                                    
                                    <!-- Success log -->
                                    <template x-if="log.type === 'success'">
                                        <span class="text-emerald-600 dark:text-emerald-400 font-semibold flex-1 break-all" x-text="log.message"></span>
                                    </template>

                                    <!-- Error log -->
                                    <template x-if="log.type === 'error'">
                                        <span class="text-rose-600 dark:text-rose-400 font-semibold flex-1 break-all" x-text="log.message"></span>
                                    </template>

                                    <!-- Warn log -->
                                    <template x-if="log.type === 'warn'">
                                        <span class="text-amber-600 dark:text-amber-400 font-medium flex-1 break-all" x-text="log.message"></span>
                                    </template>

                                    <!-- Info log -->
                                    <template x-if="log.type === 'info'">
                                        <span class="text-blue-600 dark:text-sky-300 flex-1 break-all font-medium" x-text="log.message"></span>
                                    </template>
                                </div>
                            </template>

                            <div x-show="logs.length === 0" class="text-slate-400 dark:text-slate-600 italic">
                                Menunggu aktivitas log dari server bot...
                            </div>
                        </div>

                        <!-- CLI Quick Actions & Command Input -->
                        <div class="p-4 bg-slate-100/90 dark:bg-slate-900/95 border-t border-slate-200 dark:border-slate-800 space-y-3 font-sans transition-colors duration-300">
                            
                            <!-- Quick Action Chips -->
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="text-slate-500 font-semibold uppercase tracking-wider text-[10px]">Perintah:</span>
                                <button @click="executeQuickCmd('status')" class="px-2.5 py-1 rounded-lg bg-white dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-blue-700 dark:text-cyan-300 border border-slate-300 dark:border-slate-700 transition font-mono font-bold shadow-sm">
                                    status
                                </button>
                                <button @click="executeQuickCmd('help')" class="px-2.5 py-1 rounded-lg bg-white dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-indigo-700 dark:text-blue-300 border border-slate-300 dark:border-slate-700 transition font-mono font-bold shadow-sm">
                                    help
                                </button>
                                <button @click="executeQuickCmd('clear')" class="px-2.5 py-1 rounded-lg bg-white dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 border border-slate-300 dark:border-slate-700 transition font-mono font-bold shadow-sm">
                                    clear
                                </button>
                                <button @click="promptPing()" class="px-2.5 py-1 rounded-lg bg-white dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-emerald-700 dark:text-emerald-300 border border-slate-300 dark:border-slate-700 transition font-mono font-bold shadow-sm">
                                    ping [no_hp]
                                </button>
                                <button @click="restartBot" :disabled="isRestarting" class="px-2.5 py-1 rounded-lg bg-rose-50 dark:bg-rose-950/40 hover:bg-rose-100 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-rose-800 transition font-mono font-bold shadow-sm disabled:opacity-50">
                                    restart
                                </button>
                            </div>

                            <!-- CLI Input Form -->
                            <form @submit.prevent="submitCommand" class="flex items-center gap-2.5">
                                <div class="flex items-center gap-1.5 text-emerald-600 dark:text-emerald-400 font-mono font-bold text-xs shrink-0 select-none">
                                    <span>bkpsdm-bot:~$</span>
                                </div>
                                <input type="text" 
                                       x-model="commandInput"
                                       placeholder="Ketik perintah (status, ping 0812..., restart, help)..." 
                                       class="flex-1 bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-600 text-xs font-mono rounded-xl border border-slate-300 dark:border-slate-700 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 px-3.5 py-2.5 shadow-inner" />
                                <button type="submit" 
                                        :disabled="isExecutingCmd || !commandInput.trim()"
                                        class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs rounded-xl transition shadow disabled:opacity-40 flex items-center gap-1.5">
                                    <span x-text="isExecutingCmd ? '...' : 'Jalankan'"></span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN: Embedded Live QR Scanner & Status Panel (5 / 12 cols) -->
                    <div class="lg:col-span-5 p-6 md:p-8 flex flex-col items-center justify-center bg-slate-50/50 dark:bg-slate-900/40 backdrop-blur-sm transition-colors duration-300">
                        
                        <div class="w-full max-w-sm text-center">
                            
                            <!-- Header Status Indicator -->
                            <div class="mb-5 flex items-center justify-center gap-2">
                                <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status Live:</span>
                                
                                <template x-if="status === 'connected'">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-800 dark:text-emerald-400 rounded-full text-xs font-bold border border-emerald-200 dark:border-emerald-800">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Terkoneksi
                                    </span>
                                </template>

                                <template x-if="status === 'waiting_for_qr'">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-400 rounded-full text-xs font-bold border border-blue-200 dark:border-blue-800">
                                        <span class="w-2 h-2 rounded-full bg-blue-500 animate-ping"></span> Menunggu Scan QR
                                    </span>
                                </template>

                                <template x-if="status === 'server_mati'">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-rose-100 dark:bg-rose-900/30 text-rose-800 dark:text-rose-400 rounded-full text-xs font-bold border border-rose-200 dark:border-rose-800">
                                        <span class="w-2 h-2 rounded-full bg-rose-500"></span> Server Offline
                                    </span>
                                </template>

                                <template x-if="status === 'initializing' || status === 'loading'">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-100 dark:bg-amber-900/30 text-amber-800 dark:text-amber-400 rounded-full text-xs font-bold border border-amber-200 dark:border-amber-800">
                                        <span class="w-2 h-2 rounded-full bg-amber-500"></span> Memuat...
                                    </span>
                                </template>
                            </div>

                            <!-- QR Mode Switcher Tabs -->
                            <template x-if="status === 'waiting_for_qr'">
                                <div>
                                    <div class="flex items-center justify-center p-1 mb-4 bg-slate-200 dark:bg-slate-800 rounded-2xl shadow-inner">
                                        <button @click="pairingMode = 'qr'" :class="pairingMode === 'qr' ? 'bg-white dark:bg-slate-700 text-blue-600 dark:text-blue-400 shadow-md font-bold' : 'text-slate-600 dark:text-slate-400 font-medium'" class="flex-1 py-1.5 px-3 text-xs rounded-xl transition-all">
                                            Scan QR
                                        </button>
                                        <button @click="pairingMode = 'phone'" :class="pairingMode === 'phone' ? 'bg-white dark:bg-slate-700 text-blue-600 dark:text-blue-400 shadow-md font-bold' : 'text-slate-600 dark:text-slate-400 font-medium'" class="flex-1 py-1.5 px-3 text-xs rounded-xl transition-all">
                                            Tautkan No HP
                                        </button>
                                    </div>

                                    <!-- Mode QR Code di Terminal -->
                                    <div x-show="pairingMode === 'qr'" class="space-y-2">
                                        <div class="relative p-3 bg-white rounded-3xl shadow-xl inline-block border border-slate-200 dark:border-slate-700">
                                            <img :src="qrCode" alt="Scan QR Code" class="w-52 h-52 object-contain rounded-2xl bg-white" />
                                        </div>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Buka WhatsApp > Perangkat Tertaut > Scan QR</p>
                                    </div>

                                    <!-- Mode Phone Pairing Code di Terminal -->
                                    <div x-show="pairingMode === 'phone'" class="space-y-3">
                                        <div x-show="!pairingCode" class="space-y-3">
                                            <input type="text" x-model="pairingPhone" placeholder="Contoh: 08xxxxxxxxxx" 
                                                   class="w-full text-center text-xs font-semibold rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-900 text-slate-900 dark:text-slate-100 focus:border-blue-500 focus:ring-blue-500 py-2" />
                                            <button @click="getPairingCode" :disabled="isRequestingCode || !pairingPhone"
                                                    class="w-full py-2 px-4 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow transition disabled:opacity-50 flex items-center justify-center gap-2">
                                                <svg x-show="isRequestingCode" class="animate-spin h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                                <span x-text="isRequestingCode ? 'Meminta...' : 'Dapatkan Kode Pairing'"></span>
                                            </button>
                                        </div>

                                        <div x-show="pairingCode" class="bg-blue-50 dark:bg-blue-950/60 p-4 rounded-2xl border border-blue-200 dark:border-blue-800 text-center">
                                            <p class="text-[11px] font-semibold text-blue-700 dark:text-blue-300 uppercase tracking-wider">Kode Penautan WhatsApp</p>
                                            <div class="text-2xl font-mono font-black text-blue-600 dark:text-blue-400 tracking-widest my-1 select-all" x-text="pairingCode"></div>
                                            <p class="text-[11px] text-slate-600 dark:text-slate-400 mt-1">Masukkan kode 8 digit di WhatsApp HP Anda.</p>
                                            <button @click="pairingCode = null" class="mt-2 text-[11px] font-bold text-slate-500 hover:text-slate-700 dark:text-slate-400 underline">Gunakan nomor lain</button>
                                        </div>

                                        <div x-show="pairingError" class="p-2.5 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 rounded-xl text-xs font-medium" x-text="pairingError"></div>
                                    </div>
                                </div>
                            </template>

                            <!-- Connected State inside Terminal -->
                            <template x-if="status === 'connected'">
                                <div class="space-y-4">
                                    <div class="w-24 h-24 mx-auto flex items-center justify-center bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-full text-white shadow-xl shadow-emerald-500/20">
                                        <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path></svg>
                                    </div>
                                    <h4 class="text-xl font-extrabold text-slate-900 dark:text-white">Bot Terhubung</h4>
                                    <p class="text-xs text-emerald-600 dark:text-emerald-400 font-semibold">Engine siap mengirim dan menerima pesan.</p>
                                </div>
                            </template>

                            <!-- Offline / Loading States inside Terminal -->
                            <template x-if="status === 'server_mati'">
                                <div class="space-y-3">
                                    <div class="w-20 h-20 mx-auto flex items-center justify-center bg-rose-100 dark:bg-rose-900/30 text-rose-600 rounded-full">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    </div>
                                    <h4 class="text-lg font-bold text-rose-600 dark:text-rose-400">Server Offline</h4>
                                    <p class="text-xs text-slate-500">Pastikan Node.js microservice port 3000 berjalan.</p>
                                </div>
                            </template>

                            <template x-if="status === 'initializing' || status === 'loading'">
                                <div class="space-y-3">
                                    <div class="w-20 h-20 mx-auto flex items-center justify-center bg-blue-100 dark:bg-blue-900/30 text-blue-600 rounded-full">
                                        <svg class="animate-spin w-10 h-10" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    </div>
                                    <h4 class="text-lg font-bold text-slate-900 dark:text-white">Menyiapkan Client...</h4>
                                </div>
                            </template>

                        </div>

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

                // Terminal Mode State (Default false = Card cerah standar)
                showTerminal: false,
                logs: [],
                lastLogId: null,
                logPollingInterval: null,
                commandInput: '',
                isExecutingCmd: false,
                copied: false,
                terminalStats: {
                    memoryRssMb: null,
                    uptime: null
                },

                initPolling() {
                    this.fetchStatus();
                    this.fetchLogs();

                    // Poll status setiap 3 detik
                    this.pollingInterval = setInterval(() => {
                        if (!this.isRestarting) {
                            this.fetchStatus();
                        }
                    }, 3000);

                    // Poll logs setiap 2 detik
                    this.logPollingInterval = setInterval(() => {
                        this.fetchLogs();
                    }, 2000);

                    window.addEventListener('beforeunload', () => {
                        if (this.pollingInterval) clearInterval(this.pollingInterval);
                        if (this.logPollingInterval) clearInterval(this.logPollingInterval);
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
                    if (this.failedCount >= 3) {
                        this.status = 'server_mati';
                        this.qrCode = null;
                    }
                },

                async fetchLogs() {
                    try {
                        const url = "{{ route('admin.whatsapp.logs') }}";
                        const response = await fetch(url);
                        if (!response.ok) return;
                        const data = await response.json();

                        if (data.logs && Array.isArray(data.logs)) {
                            this.logs = data.logs;
                            if (data.memoryRssMb) this.terminalStats.memoryRssMb = data.memoryRssMb;
                            if (data.uptime) this.terminalStats.uptime = data.uptime;
                            this.$nextTick(() => {
                                this.scrollToBottom();
                            });
                        }
                    } catch (e) {}
                },

                scrollToBottom() {
                    const el = document.getElementById('terminal-body');
                    if (el) {
                        el.scrollTop = el.scrollHeight;
                    }
                },

                async submitCommand() {
                    const cmd = this.commandInput.trim();
                    if (!cmd) return;

                    this.isExecutingCmd = true;
                    this.commandInput = '';

                    try {
                        const response = await fetch("{{ route('admin.whatsapp.exec-command') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({ command: cmd })
                        });
                        await response.json();
                        await this.fetchLogs();
                    } catch (e) {
                        console.error(e);
                    } finally {
                        this.isExecutingCmd = false;
                    }
                },

                executeQuickCmd(cmd) {
                    this.commandInput = cmd;
                    this.submitCommand();
                },

                promptPing() {
                    const num = prompt("Masukkan nomor HP WhatsApp untuk tes pesan (contoh: 081234567890):");
                    if (num) {
                        this.commandInput = 'ping ' + num;
                        this.submitCommand();
                    }
                },

                async clearLogs() {
                    try {
                        await fetch("{{ route('admin.whatsapp.clear-logs') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        });
                        this.logs = [];
                    } catch (e) {}
                },

                copyLogs() {
                    const text = this.logs.map(l => `[${l.time}] ${l.message}`).join('\n');
                    navigator.clipboard.writeText(text);
                    this.copied = true;
                    setTimeout(() => { this.copied = false; }, 2000);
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
                    
                    setTimeout(() => {
                        this.isRestarting = false;
                        this.fetchStatus();
                        this.fetchLogs();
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
