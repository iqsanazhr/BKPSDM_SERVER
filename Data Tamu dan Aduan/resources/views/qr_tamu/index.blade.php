<x-app-layout>
    <x-slot name="header">
        Layar QR Code Form Tamu (Onsite Check-In)
    </x-slot>

    <!-- Style Print Standee Mode & Fullscreen Kiosk Theme -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800;900&display=swap');
        .heading-font { font-family: 'Outfit', sans-serif; }

        /* FULLSCREEN KIOSK MODE STYLING (Permanent Royal Blue #2b4bab Theme) */
        #printable-qr-card:fullscreen {
            width: 100vw !important;
            height: 100vh !important;
            max-width: 100vw !important;
            max-height: 100vh !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            background-color: #2b4bab !important;
            background-image: linear-gradient(135deg, #2b4bab 0%, #1e3b8a 100%) !important;
            margin: 0 !important;
            border-radius: 0 !important;
            border: none !important;
            padding: 2rem 1.5rem !important;
            overflow: hidden !important;
            position: relative !important;
        }

        #printable-qr-card:fullscreen .kiosk-wave {
            display: block !important;
            background-color: #2b4bab !important;
        }

        #printable-qr-card:fullscreen .kiosk-top-ribbon {
            display: none !important;
        }

        #printable-qr-card:fullscreen .kiosk-title {
            color: #ffffff !important;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3) !important;
        }

        #printable-qr-card:fullscreen .kiosk-subtitle {
            color: #93c5fd !important;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2) !important;
        }

        #printable-qr-card:fullscreen .kiosk-timer-badge {
            background-color: rgba(255, 255, 255, 0.15) !important;
            color: #ffffff !important;
            border-color: rgba(255, 255, 255, 0.3) !important;
            backdrop-filter: blur(12px) !important;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2) !important;
        }

        #printable-qr-card:fullscreen .kiosk-timer-display {
            color: #fef08a !important;
        }

        #printable-qr-card:fullscreen .kiosk-card-wrapper {
            background-color: rgba(255, 255, 255, 0.98) !important;
            border: 2px solid rgba(255, 255, 255, 0.4) !important;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.5) !important;
        }

        #printable-qr-card:fullscreen .kiosk-footer-text {
            color: #dbeafe !important;
        }

        #printable-qr-card:fullscreen .kiosk-footer-bold {
            color: #ffffff !important;
        }

        #printable-qr-card:fullscreen .kiosk-exit-btn {
            display: inline-flex !important;
            background-color: rgba(255, 255, 255, 0.15) !important;
            color: #ffffff !important;
            border-color: rgba(255, 255, 255, 0.3) !important;
        }

        #printable-qr-card:fullscreen .kiosk-pill-bar {
            background-color: rgba(255, 255, 255, 0.95) !important;
            border-color: rgba(255, 255, 255, 0.6) !important;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2) !important;
        }

        #printable-qr-card:fullscreen .kiosk-pill-btn {
            background-color: #2b4bab !important;
            color: #ffffff !important;
        }

        @media print {
            body * {
                visibility: hidden;
            }
            #printable-qr-card, #printable-qr-card * {
                visibility: visible;
            }
            #printable-qr-card {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                box-shadow: none !important;
                border: none !important;
                background: white !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>

    <div class="space-y-6">
        
        <!-- Header Banner & Action Bar (Dynamic App Theme) -->
        <div class="no-print bg-indigo-600 bg-theme-primary rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-6">
            <!-- Glow background decor -->
            <div class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
            
            <div class="relative z-10 space-y-1">
                <div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-md px-3 py-1 rounded-full border border-white/20 text-white text-[11px] font-extrabold uppercase tracking-wider mb-1">
                    <svg class="w-3.5 h-3.5 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                    </svg>
                    <span>Digital Check-In Kiosk</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold heading-font tracking-tight leading-tight">
                    Layar QR Code Form Tamu (Onsite Check-In)
                </h2>
                <p class="text-xs sm:text-sm text-blue-100 font-medium max-w-xl">
                    Tampilkan di monitor/TV resepsionis agar tamu memindai QR Code & mengisi form pendaftaran langsung di lokasi kantor.
                </p>
            </div>

            <div class="relative z-10 flex items-center gap-3 shrink-0">
                <button type="button" onclick="toggleFullscreen()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-indigo-600 hover:bg-slate-50 font-extrabold text-xs rounded-xl shadow-lg transition cursor-pointer">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-5h-4m4 0v4m0-4l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                    </svg>
                    <span>Layar Penuh (Kiosk)</span>
                </button>
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white/10 hover:bg-white/20 text-white font-bold text-xs rounded-xl transition border border-white/20 backdrop-blur-md shadow-sm cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak Standee QR</span>
                </button>
            </div>
        </div>

        <div class="max-w-3xl mx-auto space-y-6">

            <!-- KARTU PENGATURAN FITUR FORM TAMU ONSITE -->
            <div class="no-print bg-white dark:bg-gray-900 rounded-3xl p-6 shadow-xl border border-gray-100 dark:border-gray-800 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-md bg-blue-50 dark:bg-blue-950/50 text-blue-700 dark:text-blue-300 text-[11px] font-extrabold uppercase">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Pengaturan Form Tamu</span>
                    </div>
                    <h3 class="text-base font-extrabold text-gray-900 dark:text-white">
                        Pencarian Data Tamu Terdaftar (Autofill Database)
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 max-w-lg">
                        Mengizinkan pengunjung di Kios Form Tamu untuk mencari & mengisi data otomatis dari database tamu terdaftar.
                    </p>
                </div>

                <form method="POST" action="{{ route('qr-tamu.toggle-autofill') }}" class="shrink-0">
                    @csrf
                    <input type="hidden" name="enable_autofill" value="{{ $enableAutofill ? '0' : '1' }}">
                    <button type="submit" 
                            class="inline-flex items-center gap-3 px-5 py-2.5 rounded-2xl font-extrabold text-xs transition-all shadow-md cursor-pointer {{ $enableAutofill ? 'bg-emerald-600 hover:bg-emerald-700 text-white ring-4 ring-emerald-100 dark:ring-emerald-950' : 'bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-300' }}">
                        <span class="h-3 w-3 rounded-full {{ $enableAutofill ? 'bg-white animate-pulse' : 'bg-slate-400' }}"></span>
                        <span>{{ $enableAutofill ? 'Status: AKTIF (ON)' : 'Status: NON-AKTIF (OFF)' }}</span>
                    </button>
                </form>
            </div>

            <!-- Card Utama Standee Display (Styled like Layanan Online Hero Card) -->
            <div id="printable-qr-card" class="bg-white dark:bg-gray-900 rounded-3xl shadow-2xl border border-gray-100 dark:border-gray-800 p-8 sm:p-10 text-center relative overflow-hidden flex flex-col justify-between items-center min-h-[600px]">
                
                <!-- Hero Top Color Ribbon Bar -->
                <div class="kiosk-top-ribbon h-2.5 w-full bg-[#2b4bab] absolute top-0 left-0 right-0"></div>

                <!-- Glow Accents -->
                <div class="absolute top-0 right-0 -mt-12 -mr-12 w-64 h-64 bg-blue-50 dark:bg-blue-950/30 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute bottom-0 left-0 -mb-12 -ml-12 w-64 h-64 bg-indigo-50 dark:bg-indigo-950/30 rounded-full blur-3xl pointer-events-none"></div>

                <!-- Floating Exit Fullscreen Button (Shown only in fullscreen kiosk mode) -->
                <button type="button" onclick="toggleFullscreen()" class="kiosk-exit-btn hidden absolute top-4 right-4 z-50 px-4 py-2 bg-black/40 hover:bg-black/60 text-white text-xs font-bold rounded-xl border border-white/20 backdrop-blur-md transition items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>Keluar Kiosk</span>
                </button>

                <!-- Header Info (Title & Branding) -->
                <div class="relative z-10 space-y-3 w-full my-auto">
                    <!-- Header Logo & Branding -->
                    <div class="flex items-center justify-center gap-4 mb-3 pt-2">
                        <img src="{{ asset('logo.png') }}" alt="Logo BKD" class="h-11 sm:h-14 w-auto object-contain drop-shadow-md">
                        <img src="{{ asset('logobanjarnegara.png') }}" alt="Logo Banjarnegara" class="h-10 sm:h-13 w-auto object-contain drop-shadow-md">
                    </div>

                    <h3 class="kiosk-title text-xl sm:text-3xl font-extrabold text-gray-950 dark:text-white tracking-tight leading-snug uppercase heading-font">
                        SELAMAT DATANG DI BKPSDM KABUPATEN BANJARNEGARA
                    </h3>
                    <p class="kiosk-subtitle text-xs sm:text-sm font-semibold text-[#2b4bab] dark:text-indigo-400 max-w-lg mx-auto leading-relaxed">
                        Silakan Scan QR Code di Bawah Ini Untuk Mengisi Form Kunjungan / Konsultasi / Pengaduan Digital
                    </p>

                    <!-- Timer Badge Rotasi Token Dynamic -->
                    <div class="no-print mt-4 inline-flex items-center gap-2.5 px-5 py-2 rounded-full bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-300 text-xs font-extrabold shadow-xs kiosk-timer-badge">
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-amber-500"></span>
                        </span>
                        <span>QR Code Berubah Otomatis Dalam: <span id="timer-display" class="font-mono text-sm text-amber-950 dark:text-amber-100 font-black kiosk-timer-display">--:--</span></span>
                    </div>
                </div>

                <!-- Container QR Code -->
                <div class="relative z-10 my-4 flex flex-col items-center justify-center w-full">
                    <div class="p-5 sm:p-6 bg-white rounded-3xl shadow-xl border-2 border-indigo-100 inline-block relative kiosk-card-wrapper">
                        <img id="qr-image" 
                             src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode($fullQrUrl) }}" 
                             alt="QR Code Tamu" 
                             class="w-52 h-52 sm:w-64 sm:h-64 object-contain rounded-2xl transition-all duration-300">
                        <div class="absolute inset-0 flex items-center justify-center bg-white/90 backdrop-blur-sm rounded-3xl hidden" id="qr-loading">
                            <div class="flex flex-col items-center gap-2">
                                <svg class="animate-spin h-8 w-8 text-indigo-600" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span class="text-xs font-extrabold text-indigo-600">Memperbarui Token...</span>
                            </div>
                        </div>
                    </div>

                    <!-- Direct Link Bar (Unified Centered Pill Capsule) -->
                    <div class="mt-5 mx-auto max-w-md w-full no-print flex items-center justify-center">
                        <div class="w-full flex items-center gap-2 bg-slate-100/90 dark:bg-slate-800/90 p-1.5 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm transition-all hover:border-indigo-500/50 kiosk-pill-bar">
                            <div class="pl-2.5 text-slate-400 shrink-0 flex items-center">
                                <svg class="w-4 h-4 text-slate-400 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                </svg>
                            </div>
                            <input type="text" id="target-url-input" readonly value="{{ $fullQrUrl }}" 
                                   class="w-full text-xs font-mono text-center bg-transparent border-0 text-slate-700 dark:text-slate-200 focus:outline-none focus:ring-0 p-1 tracking-tight truncate kiosk-pill-input">
                            <button type="button" onclick="copyUrl()" class="shrink-0 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 bg-theme-primary text-white text-xs font-extrabold rounded-xl transition flex items-center gap-1.5 shadow-xs cursor-pointer active:scale-95 kiosk-pill-btn">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                                </svg>
                                <span>Salin</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Footer Guidelines -->
                <div class="relative z-10 border-t border-gray-100 dark:border-gray-800/80 pt-4 text-gray-500 dark:text-gray-400 text-xs leading-relaxed max-w-lg mx-auto kiosk-footer-text my-auto">
                    <p class="font-bold text-gray-800 dark:text-gray-200 kiosk-footer-bold">Panduan Tamu Onsite:</p>
                    <p class="font-medium mt-0.5">
                        Arahkan Kamera HP ke QR Code di atas &rarr; Isi formulir identitas & jenis kunjungan &rarr; Tekan <strong>Kirim Pendaftaran</strong>. Data Anda otomatis terdaftar di sistem resepsionis!
                    </p>
                </div>

                <!-- Multi-Ribbon S-Curve Wave SVG (Only displayed in Fullscreen Kiosk Mode) -->
                <div class="kiosk-wave hidden w-full overflow-hidden leading-none absolute bottom-0 left-0 right-0 pointer-events-none bg-[#2b4bab] z-0">
                    <svg class="relative block w-full h-[180px] sm:h-[260px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" preserveAspectRatio="none">
                        <rect width="1440" height="320" fill="#2b4bab"/>
                        <path d="M 0 0 C 420 280, 720 20, 1100 280 C 1280 340, 1380 260, 1440 280 L 1440 320 L 0 320 Z" fill="#93c5fd" opacity="0.3"/>
                        <path d="M 0 0 C 380 230, 680 -20, 1020 220 C 1220 290, 1350 210, 1440 230 L 1440 320 L 0 320 Z" fill="#4d74e6" opacity="0.5"/>
                        <path d="M 0 0 C 340 170, 640 -60, 940 160 C 1150 230, 1320 150, 1440 170 L 1440 320 L 0 320 Z" fill="#1e3b8a" opacity="0.7"/>
                    </svg>
                </div>

            </div>

            <!-- Panel Pengaturan IP Host & Durasi Rotasi Token -->
            <div class="no-print bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 space-y-4 shadow-sm">
                <h4 class="font-bold text-gray-900 dark:text-white text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                    Pengaturan Server & Durasi Rotasi Token QR
                </h4>
                
                <form method="GET" action="{{ route('qr-tamu.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                    
                    <!-- Input IP Host -->
                    <div class="sm:col-span-6">
                        <label class="block text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase mb-1">Host / IP Server WiFi Kantor</label>
                        <input type="text" name="host" value="{{ $host }}" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white px-3.5 py-2 font-mono focus:ring-2 focus:ring-indigo-500" placeholder="192.168.1.100">
                    </div>

                    <!-- Dropdown Durasi Rotasi Token (Custom Floating Popover Dropdown) -->
                    <div class="sm:col-span-4" x-data="{
                        openInterval: false,
                        selectedInterval: '{{ $interval }}',
                        intervalMap: {
                            '60': '1 Menit (60 Detik)',
                            '180': '3 Menit (180 Detik)',
                            '300': '5 Menit (Standard)',
                            '600': '10 Menit',
                            '900': '15 Menit',
                            '1800': '30 Menit',
                            '3600': '1 Jam (60 Menit)'
                        }
                    }">
                        <label class="block text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase mb-1">Durasi Refresh Token</label>
                        <input type="hidden" name="interval" :value="selectedInterval">
                        <div class="relative">
                            <button type="button" @click="openInterval = !openInterval" @click.outside="openInterval = false"
                                    class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white px-3.5 py-2 text-xs font-semibold text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                                <span class="truncate" x-text="intervalMap[selectedInterval] || '5 Menit (Standard)'"></span>
                                <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="openInterval ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="openInterval"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                                 class="absolute z-50 w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 max-h-60 overflow-y-auto space-y-0.5"
                                 style="display: none;">
                                <template x-for="(label, val) in intervalMap" :key="val">
                                    <div @click="selectedInterval = val; openInterval = false;"
                                         class="px-3.5 py-2 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                        <span x-text="label"></span>
                                        <svg x-show="selectedInterval === val" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Pengaturan -->
                    <div class="sm:col-span-2">
                        <button type="submit" class="w-full py-2 bg-indigo-600 hover:bg-indigo-700 bg-theme-primary text-white font-bold text-xs rounded-xl shadow-sm transition text-center cursor-pointer">
                            Terapkan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!-- Script Countdown & Auto-Refresh QR Code -->
    <script>
        let remainingSeconds = {{ $remainingSeconds }};
        let hostParam = "{{ $host }}";
        let intervalParam = {{ $interval }};

        function updateTimerDisplay() {
            let minutes = Math.floor(remainingSeconds / 60);
            let seconds = remainingSeconds % 60;
            let displayStr = String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
            document.getElementById('timer-display').textContent = displayStr;

            if (remainingSeconds <= 0) {
                fetchNewToken();
            } else {
                remainingSeconds--;
            }
        }

        function fetchNewToken() {
            document.getElementById('qr-loading').classList.remove('hidden');
            fetch(`{{ route('qr-tamu.token') }}?host=${encodeURIComponent(hostParam)}&interval=${intervalParam}`)
                .then(res => res.json())
                .then(data => {
                    remainingSeconds = data.remaining_seconds;
                    document.getElementById('target-url-input').value = data.url;
                    
                    // Update QR Code Image
                    let qrImg = document.getElementById('qr-image');
                    qrImg.src = `https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=${encodeURIComponent(data.url)}`;
                    
                    setTimeout(() => {
                        document.getElementById('qr-loading').classList.add('hidden');
                    }, 500);
                })
                .catch(err => {
                    console.error('Error updating token:', err);
                    document.getElementById('qr-loading').classList.add('hidden');
                    remainingSeconds = 10;
                });
        }

        setInterval(updateTimerDisplay, 1000);
        updateTimerDisplay();

        function copyUrl() {
            let copyText = document.getElementById("target-url-input");
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(copyText.value);
            showToast('success', 'Link QR Code berhasil disalin!');
        }

        function toggleFullscreen() {
            let card = document.getElementById('printable-qr-card');
            if (!document.fullscreenElement) {
                card.requestFullscreen().catch(err => {
                    showToast('error', `Gagal memasuki mode layar penuh: ${err.message}`);
                });
            } else {
                document.exitFullscreen();
            }
        }
    </script>
</x-app-layout>
