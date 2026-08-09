<x-guest-layout>
    <style>
        .survey-section-gap > * + * {
            margin-top: 2rem;
        }
        .survey-card-gap > * + * {
            margin-top: 1.75rem;
        }
        @media (min-width: 640px) {
            .survey-section-gap > * + * {
                margin-top: 2.5rem;
            }
            .survey-card-gap > * + * {
                margin-top: 2rem;
            }
        }
    </style>
    <div class="w-full relative overflow-x-hidden">
        
        <!-- ============================================
             HERO HEADER SURVEI SKM
             ============================================ -->
        <section class="relative bg-[#285392] min-h-[320px] flex items-center overflow-hidden pt-6 pb-32 sm:pb-36 lg:pt-10 lg:pb-24">
            
            <!-- Concentric Diagonal Waves SVG -->
            <div class="absolute inset-0 w-full h-full pointer-events-none z-0">
                <svg class="w-full h-full" viewBox="0 0 1440 280" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M 0 0 H 1440 V 280 H 1020 C 820 280 580 250 400 190 C 200 130 360 80 180 45 C 90 28 40 14 0 0 Z" fill="#93c5fd" fill-opacity="0.8"/>
                    <path d="M 0 0 H 1440 V 280 H 1160 C 960 280 680 230 500 170 C 300 110 440 70 260 35 C 160 18 80 8 0 0 Z" fill="#3b82f6" fill-opacity="0.9"/>
                    <path d="M 0 0 H 1440 V 280 H 1300 C 1100 280 780 210 600 150 C 400 90 520 45 340 22 C 230 10 130 0 0 0 Z" fill="url(#form-hero-grad)"/>
                    <defs>
                        <linearGradient id="form-hero-grad" x1="400" y1="0" x2="1440" y2="280" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#285392"/>
                            <stop offset="0.5" stop-color="#1d4ed8"/>
                            <stop offset="1" stop-color="#1e3a8a"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>

            <!-- Content Area -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-4 items-center">
                <div class="hidden lg:block lg:col-span-4"></div>
                <div class="lg:col-span-8 space-y-2 text-right text-white">
                    <h1 class="text-2xl sm:text-4xl font-extrabold heading-font tracking-tight leading-tight drop-shadow-sm">
                        SURVEY KEPUASAN MASYARAKAT (SKM)
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-100 leading-relaxed font-normal max-w-xl ml-auto">
                        BKPSDM Kabupaten Banjarnegara — Opini dan evaluasi Anda menjadi acuan utama perbaikan mutu pelayanan publik kepegawaian secara berkelanjutan.
                    </p>
                    <div class="pt-1 flex items-center justify-end gap-3 sm:gap-4 pb-1">
                        <img src="{{ asset('logo.png') }}" alt="Logo BKD" class="h-7 sm:h-10 w-auto object-contain drop-shadow-md">
                        <img src="{{ asset('logobanjarnegara.png') }}" alt="Logo Banjarnegara" class="h-6 sm:h-9 w-auto object-contain drop-shadow-md">
                    </div>
                </div>
            </div>
        </section>

        <!-- ============================================
             MAIN FORM CARD (4 BAGIAN STANDAR SKM)
             ============================================ -->
        <section class="pb-16 pt-0 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto relative z-20 -mt-28 sm:-mt-32 lg:-mt-22">
            
            <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-blue-900/15 border border-slate-200/80 p-8 sm:p-12 space-y-10 overflow-hidden">
                
                <!-- Profil Header Responden -->
                <div class="flex items-center justify-between pb-6 border-b border-slate-100">
                    <div class="flex items-center gap-4">
                        <div class="h-14 w-14 rounded-full bg-blue-50 text-[#2b5c8f] flex items-center justify-center font-extrabold text-xl shrink-0 border border-blue-100/80 shadow-inner">
                            @if($tamu && $tamu->nama)
                                {{ strtoupper(substr($tamu->nama, 0, 1)) }}
                            @else
                                <svg class="w-6 h-6 text-[#2b5c8f]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            @endif
                        </div>
                        <div>
                            <h2 class="text-lg font-extrabold text-slate-900 leading-tight">
                                {{ $tamu ? $tamu->nama : 'Responden Survei' }}
                            </h2>
                            <span class="text-xs text-slate-400 font-extrabold uppercase tracking-widest block mt-0.5">
                                {{ $tamu ? $tamu->instansi_opd : 'ASN / UMUM' }}
                            </span>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('survey.store') }}" class="space-y-16 sm:space-y-20" x-data="{
                    pendidikan: '',
                    pekerjaan: '',
                    kepercayaanPusat: 0,
                    kepercayaanDaerah: 0
                }">
                    @csrf
                    <input type="hidden" name="tamu_id" value="{{ $tamu ? $tamu->id : '' }}">

                    <!-- PILIHAN JENIS LAYANAN SKM (Custom Dropdown Card) -->
                    <div class="p-6 sm:p-8 bg-white rounded-[2rem] border-2 border-blue-200/90 shadow-sm space-y-4 hover:border-blue-400 transition-colors">
                        <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-file-signature text-[#2b5c8f] text-lg"></i>
                                <span class="text-xs font-black text-[#2b5c8f] uppercase tracking-wider">
                                    NAMA SURVEI SKM TERPILIH <span class="text-rose-500">*</span>
                                </span>
                            </div>

                            @if($selectedService)
                                <span class="px-3.5 py-1.5 bg-emerald-100 text-emerald-800 rounded-full font-extrabold text-xs shrink-0 flex items-center gap-1.5 shadow-xs">
                                    <i class="fa-solid fa-calendar-check text-emerald-700"></i>
                                    <span>Tahun {{ $selectedService->tahun }}</span>
                                </span>
                            @endif
                        </div>

                        <!-- Custom Dropdown with Alpine.js -->
                        <div x-data="{
                            open: false,
                            search: '',
                            selectedId: '{{ $selectedServiceId ?? '' }}',
                            selectedText: '{{ $selectedService ? $selectedService->nama_survei : '' }}',
                            services: [
                                @foreach($services as $srv)
                                { id: '{{ $srv->id }}', nama: '{{ addslashes($srv->nama_survei) }}' },
                                @endforeach
                            ],
                            get filteredServices() {
                                if (!this.search) return this.services;
                                return this.services.filter(s => s.nama.toLowerCase().includes(this.search.toLowerCase()));
                            },
                            selectService(service) {
                                this.selectedId = service.id;
                                this.selectedText = service.nama;
                                this.open = false;
                                this.search = '';
                                window.location.href = '?survey_service_id=' + service.id + '{{ $tamu ? "&tamu_id=" . $tamu->id : "" }}';
                            }
                        }" 
                        x-on:keydown.escape.window="open = false"
                        class="relative">

                            <!-- Hidden input for form submission -->
                            <input type="hidden" name="survey_service_id" :value="selectedId" required>

                            <!-- Dropdown Trigger Button -->
                            <button type="button" 
                                @click="open = !open"
                                class="w-full flex items-center justify-between gap-3 bg-gradient-to-r from-slate-50 to-blue-50/50 hover:from-blue-50 hover:to-blue-100/50 border-2 rounded-2xl px-5 py-4 text-left transition-all duration-300 group"
                                :class="open ? 'border-[#2b5c8f] ring-4 ring-[#2b5c8f]/10 shadow-lg' : (selectedId ? 'border-blue-300 shadow-sm' : 'border-slate-300 shadow-xs')">
                                
                                <div class="flex items-center gap-3 min-w-0">
                                    <!-- Icon -->
                                    <div class="shrink-0 w-10 h-10 rounded-xl flex items-center justify-center transition-colors duration-300"
                                         :class="selectedId ? 'bg-[#2b5c8f] text-white' : 'bg-slate-200 text-slate-500'">
                                        <i class="fa-solid fa-building-columns text-sm"></i>
                                    </div>
                                    
                                    <!-- Selected Text -->
                                    <div class="min-w-0">
                                        <span x-show="!selectedId" class="text-sm sm:text-base font-bold text-slate-400">
                                            -- Pilih Jenis Layanan SKM --
                                        </span>
                                        <span x-show="selectedId" x-text="selectedText" class="text-sm sm:text-base font-extrabold text-slate-800 block truncate"></span>
                                    </div>
                                </div>

                                <!-- Chevron -->
                                <div class="shrink-0 w-8 h-8 rounded-lg flex items-center justify-center transition-all duration-300"
                                     :class="open ? 'bg-[#2b5c8f] text-white rotate-180' : 'bg-slate-100 text-slate-500 group-hover:bg-blue-100 group-hover:text-blue-600'">
                                    <svg class="w-4 h-4 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </button>

                            <!-- Dropdown Panel -->
                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.98]"
                                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                 x-transition:leave-end="opacity-0 -translate-y-2 scale-[0.98]"
                                 @click.outside="open = false"
                                 class="absolute z-50 left-0 right-0 mt-2 bg-white rounded-2xl border-2 border-blue-200 shadow-2xl shadow-blue-900/15 overflow-hidden"
                                 style="display: none;">
                                
                                <!-- Search Box -->
                                <div class="p-3 border-b border-slate-100 bg-slate-50/80">
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 flex items-center pointer-events-none" style="padding-left: 14px;">
                                            <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                        </div>
                                        <input type="text" 
                                               x-model="search" 
                                               x-ref="searchInput"
                                               @keydown.stop
                                               placeholder="Cari layanan..."
                                               class="w-full bg-white border border-slate-200 rounded-xl pr-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                                               style="padding-left: 42px;">
                                    </div>
                                </div>

                                <!-- Options List -->
                                <div class="max-h-72 overflow-y-auto overscroll-contain" style="scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent;">
                                    <template x-for="(service, index) in filteredServices" :key="service.id">
                                        <button type="button" 
                                                @click="selectService(service)"
                                                class="w-full flex items-center gap-3 px-4 py-3.5 text-left transition-all duration-150 border-b border-slate-50 last:border-b-0"
                                                :class="selectedId == service.id 
                                                    ? 'bg-gradient-to-r from-blue-50 to-blue-100/50 text-[#2b5c8f]' 
                                                    : 'hover:bg-gradient-to-r hover:from-slate-50 hover:to-blue-50/30 text-slate-700'">
                                            
                                            <!-- Item Icon -->
                                            <div class="shrink-0 w-8 h-8 rounded-lg flex items-center justify-center text-xs font-black transition-colors"
                                                 :class="selectedId == service.id 
                                                    ? 'bg-[#2b5c8f] text-white' 
                                                    : 'bg-slate-100 text-slate-500'">
                                                <span x-text="index + 1"></span>
                                            </div>

                                            <!-- Item Text -->
                                            <span class="text-sm font-bold flex-1 min-w-0 truncate" x-text="service.nama"></span>
                                            
                                            <!-- Check Icon -->
                                            <div x-show="selectedId == service.id" class="shrink-0">
                                                <svg class="w-5 h-5 text-[#2b5c8f]" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                        </button>
                                    </template>

                                    <!-- Empty State -->
                                    <div x-show="filteredServices.length === 0" class="px-4 py-8 text-center">
                                        <div class="w-12 h-12 mx-auto bg-slate-100 rounded-full flex items-center justify-center mb-3">
                                            <svg class="w-6 h-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                        </div>
                                        <p class="text-sm font-bold text-slate-500">Tidak ditemukan</p>
                                        <p class="text-xs text-slate-400 mt-0.5">Coba kata kunci lain</p>
                                    </div>
                                </div>

                                <!-- Footer Info -->
                                <div class="px-4 py-2.5 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between">
                                    <span class="text-[11px] font-bold text-slate-400">
                                        <span x-text="filteredServices.length"></span> layanan tersedia
                                    </span>
                                    <span class="text-[11px] font-bold text-slate-400 flex items-center gap-1">
                                        <kbd class="px-1.5 py-0.5 bg-white border border-slate-200 rounded text-[10px] font-mono">ESC</kbd> tutup
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ============================================
                         BAGIAN 1: IDENTITAS RESPONDEN
                         ============================================ -->
                    <div class="bg-slate-50/70 rounded-[2rem] p-6 sm:p-9 border border-slate-200/80 space-y-8" style="margin-top: 3rem;">
                        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
                            <div>
                                <span class="px-3 py-1 bg-[#2b5c8f] text-white font-extrabold text-[10px] rounded-full uppercase tracking-widest">BAGIAN 1</span>
                                <h3 class="text-base font-extrabold text-slate-900 uppercase tracking-wider mt-2">Identitas & Demografi Responden</h3>
                                <p class="text-xs text-slate-500 font-normal mt-0.5">Bagian ini digunakan untuk mengetahui profil demografi responden survei</p>
                            </div>
                        </div>

                        <!-- Data Diri Kontak (Jika Guest) -->
                        @if(!$tamu)
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pb-4 border-b border-slate-200/60">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Lengkap <span class="text-rose-500">*</span></label>
                                <input type="text" name="nama" required placeholder="Masukkan nama lengkap" class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Email <span class="text-rose-500">*</span></label>
                                <input type="email" name="email" required placeholder="contoh@email.com" class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nomor Handphone <span class="text-rose-500">*</span></label>
                                <input type="text" name="no_hp" required placeholder="Contoh: 08123456789" class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Instansi / Asal <span class="text-rose-500">*</span></label>
                                <input type="text" name="instansi_opd" required placeholder="Contoh: BKPSDM / Umum" class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                            </div>
                        </div>
                        @endif

                        <div class="space-y-6">
                            <!-- 1. Tanggal Menerima Layanan -->
                            <div>
                                <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                                    1. Tanggal Menerima Layanan <span class="text-rose-500">*</span>
                                </label>
                                <input type="date" name="tanggal_layanan" required value="{{ date('Y-m-d') }}" class="w-full sm:w-1/2 bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                            </div>

                            <!-- 2. Pendidikan Terakhir -->
                            <div>
                                <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                                    2. Pendidikan Terakhir <span class="text-rose-500">*</span>
                                </label>
                                @php
                                    $pendidikanList = ['Tidak Sekolah', 'SD/Sederajat', 'SMP/Sederajat', 'SMA/Sederajat', 'D1/D2/D3', 'D4/S1', 'S2', 'S3'];
                                @endphp
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                    @foreach($pendidikanList as $p)
                                    <label class="flex items-center gap-2 p-3 rounded-xl border cursor-pointer transition text-xs font-bold"
                                           :class="pendidikan === '{{ $p }}' ? 'border-blue-600 bg-blue-50 text-blue-900 shadow-sm' : 'border-slate-200 bg-white text-slate-700 hover:border-blue-300'">
                                        <input type="radio" name="pendidikan" value="{{ $p }}" x-model="pendidikan" required class="text-blue-600 focus:ring-blue-500">
                                        <span>{{ $p }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- 3. Usia -->
                            <div>
                                <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                                    3. Usia <span class="text-rose-500">*</span>
                                </label>
                                <div class="flex items-center gap-3">
                                    <input type="number" name="usia" required min="10" max="120" placeholder="Contoh: 35" class="w-32 bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm font-bold text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                                    <span class="text-sm font-bold text-slate-600">Tahun</span>
                                </div>
                            </div>

                            <!-- 4. Pekerjaan -->
                            <div>
                                <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                                    4. Pekerjaan <span class="text-rose-500">*</span>
                                </label>
                                @php
                                    $pekerjaanList = ['ASN (PNS/PPPK)', 'TNI/POLRI', 'SWASTA', 'WIRASWASTA', 'Ibu Rumah Tangga', 'Pelajar/Mahasiswa', 'Petani/Nelayan', 'Pekerja Lepas/Freelance', 'Pensiunan', 'Tidak Bekerja', 'Lain-lain'];
                                @endphp
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                                    @foreach($pekerjaanList as $pek)
                                    <label class="flex items-center gap-2 p-3 rounded-xl border cursor-pointer transition text-xs font-bold"
                                           :class="pekerjaan === '{{ $pek }}' ? 'border-blue-600 bg-blue-50 text-blue-900 shadow-sm' : 'border-slate-200 bg-white text-slate-700 hover:border-blue-300'">
                                        <input type="radio" name="pekerjaan" value="{{ $pek }}" x-model="pekerjaan" required class="text-blue-600 focus:ring-blue-500">
                                        <span>{{ $pek }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- 5. Disabilitas (Opsional) -->
                            <div>
                                <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-1">
                                    5. Disabilitas <span class="text-slate-400 font-normal normal-case">(Tidak Wajib Diisi / Opsional)</span>
                                </label>
                                <p class="text-[11px] text-slate-500 mb-2">Apakah Anda merupakan penyandang disabilitas atau pendamping penyandang disabilitas?</p>
                                @php
                                    $disabilitasList = ['Disabilitas Fisik', 'Disabilitas Intelektual', 'Disabilitas Mental', 'Disabilitas Sensorik'];
                                @endphp
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                    @foreach($disabilitasList as $d)
                                    <label class="flex items-center gap-2 p-3 bg-white rounded-xl border border-slate-200 hover:border-blue-300 cursor-pointer transition text-xs font-medium text-slate-700">
                                        <input type="checkbox" name="disabilitas[]" value="{{ $d }}" class="rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                                        <span>{{ $d }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- ============================================
                         BAGIAN 2: PENILAIAN LAYANAN (SKALA LIKERT 1-4)
                         ============================================ -->
                    <div class="survey-section-gap" style="margin-top: 3.5rem;">
                        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
                            <div>
                                <span class="px-3.5 py-1.5 bg-[#2b5c8f] text-white font-extrabold text-[10px] rounded-full uppercase tracking-widest">BAGIAN 2</span>
                                <h3 class="text-base font-extrabold text-slate-900 uppercase tracking-wider mt-2">Penilaian Kualitas Pelayanan</h3>
                                <p class="text-xs text-slate-500 font-normal mt-0.5">Petunjuk: Pilih angka 1 sampai 4 yang paling sesuai dengan pengalaman Anda.</p>
                            </div>
                        </div>

                        <!-- Legend Keterangan Skala Likert 1-4 -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 p-4 sm:p-5 bg-blue-50/70 rounded-2xl border border-blue-100 text-xs text-center font-bold text-slate-700 shadow-xs">
                            <div class="p-2.5 bg-white rounded-xl border border-slate-200 shadow-2xs"><span class="text-rose-600 font-black">1</span> = Sangat Tidak Setuju</div>
                            <div class="p-2.5 bg-white rounded-xl border border-slate-200 shadow-2xs"><span class="text-amber-600 font-black">2</span> = Tidak Setuju</div>
                            <div class="p-2.5 bg-white rounded-xl border border-slate-200 shadow-2xs"><span class="text-sky-600 font-black">3</span> = Setuju</div>
                            <div class="p-2.5 bg-white rounded-xl border border-slate-200 shadow-2xs"><span class="text-emerald-600 font-black">4</span> = Sangat Setuju</div>
                        </div>

                        @php
                            $bagian2Questions = $questions->filter(function($q) {
                                return $q->urutan <= 11;
                            })->values();
                        @endphp

                        @foreach($bagian2Questions as $q)
                        <div class="bg-slate-50/60 hover:bg-slate-50 rounded-[2rem] p-6 sm:p-9 border border-slate-200/80 transition-all duration-200 shadow-xs" style="margin-top: 1.75rem;">
                            <label class="block text-base sm:text-lg font-extrabold text-slate-800 leading-snug">
                                <span class="text-[#2b5c8f] font-black mr-2">{{ $loop->iteration + 5 }}.</span> {{ $q->pertanyaan }}
                                <span class="text-rose-500 ml-1 text-sm">*</span>
                            </label>
                            
                            <!-- Rating Skala Likert 1-4 Buttons -->
                            <div x-data="{ likertVal: 0 }" class="pt-2">
                                <div class="grid grid-cols-4 gap-2 sm:gap-4 max-w-xl">
                                    @php
                                        $likert4Options = [
                                            ['val' => 1, 'num' => '1', 'label' => 'Sangat Tidak Setuju', 'color' => 'hover:border-rose-400 hover:bg-rose-50 text-rose-700'],
                                            ['val' => 2, 'num' => '2', 'label' => 'Tidak Setuju', 'color' => 'hover:border-amber-400 hover:bg-amber-50 text-amber-700'],
                                            ['val' => 3, 'num' => '3', 'label' => 'Setuju', 'color' => 'hover:border-sky-400 hover:bg-sky-50 text-sky-700'],
                                            ['val' => 4, 'num' => '4', 'label' => 'Sangat Setuju', 'color' => 'hover:border-emerald-400 hover:bg-emerald-50 text-emerald-700'],
                                        ];
                                    @endphp
                                    @foreach($likert4Options as $opt)
                                    <button type="button" 
                                        @click="likertVal = {{ $opt['val'] }}"
                                        :class="likertVal === {{ $opt['val'] }} ? 'border-[#2b5c8f] bg-blue-100/80 ring-2 ring-[#2b5c8f]/30 scale-105 shadow-md' : 'border-slate-200 bg-white {{ $opt['color'] }}'"
                                        class="flex flex-col items-center justify-center p-3 sm:p-4 rounded-2xl border-2 transition-all duration-200">
                                        <span class="text-xl sm:text-2xl font-black mb-1">( {{ $opt['num'] }} )</span>
                                        <span class="text-[10px] sm:text-xs font-extrabold text-center leading-tight">{{ $opt['label'] }}</span>
                                    </button>
                                    @endforeach
                                </div>
                                <input type="hidden" name="answers[{{ $q->id }}]" :value="likertVal" required>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- ============================================
                         BAGIAN 3: INTEGRITAS PELAYANAN (SKALA LIKERT 1-4)
                         ============================================ -->
                    <div class="survey-section-gap" style="margin-top: 3.5rem;">
                        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
                            <div>
                                <span class="px-3.5 py-1.5 bg-emerald-700 text-white font-extrabold text-[10px] rounded-full uppercase tracking-widest">BAGIAN 3</span>
                                <h3 class="text-base font-extrabold text-slate-900 uppercase tracking-wider mt-2">Integritas Pelayanan</h3>
                                <p class="text-xs text-slate-500 font-normal mt-0.5">Petunjuk: Pilih angka 1 sampai 4 yang paling sesuai dengan pengalaman Anda.</p>
                            </div>
                        </div>

                        @php
                            $bagian3Questions = $questions->filter(function($q) {
                                return $q->urutan >= 12;
                            })->values();
                            $b2Count = count($bagian2Questions);
                        @endphp

                        @foreach($bagian3Questions as $q)
                        <div class="bg-emerald-50/40 hover:bg-emerald-50/70 rounded-[2rem] p-6 sm:p-9 border border-emerald-200/70 transition-all duration-200 shadow-xs" style="margin-top: 1.75rem;">
                            <label class="block text-base sm:text-lg font-extrabold text-slate-800 leading-snug">
                                <span class="text-emerald-700 font-black mr-2">{{ $loop->iteration + 5 + $b2Count }}.</span> {{ $q->pertanyaan }}
                                <span class="text-rose-500 ml-1 text-sm">*</span>
                            </label>
                            
                            <!-- Rating Skala Likert 1-4 Buttons -->
                            <div x-data="{ likertVal: 0 }" class="pt-2">
                                <div class="grid grid-cols-4 gap-2 sm:gap-4 max-w-xl">
                                    @foreach($likert4Options as $opt)
                                    <button type="button" 
                                        @click="likertVal = {{ $opt['val'] }}"
                                        :class="likertVal === {{ $opt['val'] }} ? 'border-emerald-700 bg-emerald-100/90 ring-2 ring-emerald-700/30 scale-105 shadow-md' : 'border-slate-200 bg-white {{ $opt['color'] }}'"
                                        class="flex flex-col items-center justify-center p-3 sm:p-4 rounded-2xl border-2 transition-all duration-200">
                                        <span class="text-xl sm:text-2xl font-black mb-1">( {{ $opt['num'] }} )</span>
                                        <span class="text-[10px] sm:text-xs font-extrabold text-center leading-tight">{{ $opt['label'] }}</span>
                                    </button>
                                    @endforeach
                                </div>
                                <input type="hidden" name="answers[{{ $q->id }}]" :value="likertVal" required>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- ============================================
                         BAGIAN 4: PENUTUP & TINGKAT KEPERCAYAAN PUBLIK
                         ============================================ -->
                    @php
                        $b3Count = count($bagian3Questions);
                        $noStartB4 = 5 + $b2Count + $b3Count;
                    @endphp
                    <div class="survey-section-gap" style="margin-top: 3.5rem;">
                        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
                            <div>
                                <span class="px-3 py-1 bg-amber-600 text-white font-extrabold text-[10px] rounded-full uppercase tracking-widest">BAGIAN 4</span>
                                <h3 class="text-base font-extrabold text-slate-900 uppercase tracking-wider mt-2">Penutup & Tingkat Kepercayaan Publik</h3>
                                <p class="text-xs text-slate-500 font-normal mt-0.5">Silakan berikan kritik, saran, dan nilai tingkat kepercayaan Anda</p>
                            </div>
                        </div>

                        <!-- 22. Kritik & Saran -->
                        <div class="bg-slate-50/70 rounded-[2rem] p-6 sm:p-8 border border-slate-200/80" style="margin-top: 1.75rem;">
                            <label class="block text-sm font-extrabold text-slate-800 uppercase tracking-wider">
                                {{ $noStartB4 + 1 }}. Kritik dan Saran <span class="text-rose-500">*</span>
                            </label>
                            <p class="text-xs text-slate-500">Silakan tuliskan kritik, saran, atau masukan Anda terkait layanan kami.</p>
                            <textarea name="saran_masukan" rows="4" required placeholder="Tuliskan masukan konstruktif Anda di sini..." class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all"></textarea>
                        </div>

                        <!-- 23. Kepercayaan Pemerintah Pusat (Skala 1 - 10) -->
                        <div class="bg-slate-50/70 rounded-[2rem] p-6 sm:p-8 border border-slate-200/80" style="margin-top: 1.75rem;">
                            <div>
                                <label class="block text-sm font-extrabold text-slate-800 uppercase tracking-wider">
                                    {{ $noStartB4 + 2 }}. Tingkat Kepercayaan Terhadap Pemerintah Pusat <span class="text-rose-500">*</span>
                                </label>
                                <p class="text-xs text-slate-500 mt-1">
                                    Pada skala 1 sampai 10, di mana 1 berarti "Tidak percaya sama sekali" dan 10 berarti "Sangat percaya".
                                </p>
                            </div>

                            <div class="space-y-2">
                                <div class="grid grid-cols-5 sm:grid-cols-10 gap-2">
                                    @for($num = 1; $num <= 10; $num++)
                                    <button type="button"
                                        @click="kepercayaanPusat = {{ $num }}"
                                        :class="kepercayaanPusat === {{ $num }} ? 'border-blue-700 bg-blue-600 text-white font-black scale-105 shadow-md' : 'border-slate-200 bg-white text-slate-800 hover:border-blue-400 hover:bg-blue-50'"
                                        class="py-3 rounded-xl border-2 font-bold text-sm transition-all flex justify-center items-center">
                                        ({{ $num }})
                                    </button>
                                    @endfor
                                </div>
                                <input type="hidden" name="kepercayaan_pusat" :value="kepercayaanPusat" required>

                                <div class="flex justify-between text-[11px] font-bold text-slate-500 px-1 pt-1">
                                    <span>1 = Tidak percaya sama sekali</span>
                                    <span>10 = Sangat percaya</span>
                                </div>
                            </div>
                        </div>

                        <!-- 24. Kepercayaan Pemerintah Daerah (Skala 1 - 10) -->
                        <div class="bg-slate-50/70 rounded-[2rem] p-6 sm:p-8 border border-slate-200/80" style="margin-top: 1.75rem;">
                            <div>
                                <label class="block text-sm font-extrabold text-slate-800 uppercase tracking-wider">
                                    {{ $noStartB4 + 3 }}. Tingkat Kepercayaan Terhadap Pemerintah Daerah <span class="text-rose-500">*</span>
                                </label>
                                <p class="text-xs text-slate-500 mt-1">
                                    Pada skala 1 sampai 10, di mana 1 berarti "Tidak percaya sama sekali" dan 10 berarti "Sangat percaya".
                                </p>
                            </div>

                            <div class="space-y-2">
                                <div class="grid grid-cols-5 sm:grid-cols-10 gap-2">
                                    @for($num = 1; $num <= 10; $num++)
                                    <button type="button"
                                        @click="kepercayaanDaerah = {{ $num }}"
                                        :class="kepercayaanDaerah === {{ $num }} ? 'border-blue-700 bg-blue-600 text-white font-black scale-105 shadow-md' : 'border-slate-200 bg-white text-slate-800 hover:border-blue-400 hover:bg-blue-50'"
                                        class="py-3 rounded-xl border-2 font-bold text-sm transition-all flex justify-center items-center">
                                        ({{ $num }})
                                    </button>
                                    @endfor
                                </div>
                                <input type="hidden" name="kepercayaan_daerah" :value="kepercayaanDaerah" required>

                                <div class="flex justify-between text-[11px] font-bold text-slate-500 px-1 pt-1">
                                    <span>1 = Tidak percaya sama sekali</span>
                                    <span>10 = Sangat percaya</span>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- SUBMIT BUTTON -->
                    <div class="pt-4">
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-3 py-4 px-8 rounded-2xl text-base font-bold text-white bg-[#2b5c8f] hover:bg-[#1d4ed8] active:bg-[#1e40af] transition-all duration-200 shadow-md hover:shadow-lg">
                            <span>Kirim Tanggapan Survei SKM</span>
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </div>

                </form>

            </div>
        </section>

    </div>
</x-guest-layout>
