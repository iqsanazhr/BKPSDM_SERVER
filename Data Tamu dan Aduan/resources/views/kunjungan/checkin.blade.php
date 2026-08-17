<x-app-layout>
    <x-slot name="header">
        {{ __('Buat Konsultasi Tamu atau Aduan Baru') }}
    </x-slot>

    <div class="max-w-7xl mx-auto" x-data="checkinForm()">
        <form method="POST" action="{{ route('kunjungan.store-checkin') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            @csrf

            <!-- Left Column: Data Tamu -->
            <div class="lg:col-span-5 rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm sticky top-6">
                <div class="rounded-t-xl border-b border-gray-100 dark:border-gray-800/80 px-6 py-5 bg-gray-50/50 dark:bg-gray-900/50">
                    <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font" x-text="inputMode === 'terdaftar' ? 'Data Tamu Terdaftar' : (inputMode === 'asn' ? 'Form Data ASN Baru' : 'Form Data Tamu Baru (Umum)')">Data Tamu Terdaftar</h3>
                    <p class="text-xs text-gray-500 mt-1" x-text="inputMode === 'terdaftar' ? 'Wajib menggunakan data tamu yang sudah terdaftar di database' : (inputMode === 'asn' ? 'Isi data ASN baru (NIP, Nama, Instansi/OPD) yang belum terdaftar' : 'Isi data tamu umum / masyarakat baru')">Wajib menggunakan data tamu yang sudah terdaftar di database</p>
                </div>

                <div class="p-6">
                    @if($selectedAppointment)
                        <div class="flex items-start gap-3 rounded-lg border border-blue-500/20 bg-blue-50/50 p-4 text-sm text-blue-800 dark:bg-blue-950/20 dark:text-blue-400 mb-6">
                            <svg class="h-5 w-5 text-blue-600 dark:text-blue-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 111.063.852l-.708.283a.75.75 0 00-.475.692v.187a.75.75 0 01-1.5 0v-.188c0-.987.616-1.859 1.54-2.228.026-.011.052-.023.078-.036zM12 15h.008v.008H12V15zM21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <span class="font-bold">Info Janji Temu:</span> Check-in ini mengkonfirmasi janji temu terjadwal atas nama <strong class="underline">{{ $selectedAppointment->tamu->nama }}</strong>.
                                <input type="hidden" name="appointment_id" value="{{ $selectedAppointment->id }}">
                                <input type="hidden" name="tamu_id" value="{{ $selectedAppointment->tamu_id }}">
                            </div>
                        </div>

                        <!-- Static Tamu Card -->
                        <div class="rounded-xl border border-indigo-500/20 bg-indigo-50/30 dark:bg-indigo-950/20 p-5">
                            <h4 class="text-xs font-bold text-indigo-700 dark:text-indigo-400 uppercase tracking-wider">Identitas Tamu:</h4>
                            <div class="mt-3 grid grid-cols-1 gap-y-3 text-sm text-gray-600 dark:text-gray-300">
                                <div>
                                    <span class="text-xs text-gray-500 block">Nama Lengkap:</span>
                                    <span class="font-semibold text-gray-900 dark:text-white block mt-0.5">{{ $selectedAppointment->tamu->nama }}</span>
                                </div>
                                <div>
                                    <span class="text-xs text-gray-500 block">NIP / NIK:</span>
                                    <span class="font-semibold text-gray-900 dark:text-white font-mono block mt-0.5">{{ $selectedAppointment->tamu->nip ?? '-' }}</span>
                                </div>
                                <div>
                                    <span class="text-xs text-gray-500 block">No. HP:</span>
                                    <span class="font-semibold text-gray-900 dark:text-white block mt-0.5">{{ $selectedAppointment->tamu->no_hp }}</span>
                                </div>
                                <div>
                                    <span class="text-xs text-gray-500 block">Instansi / OPD:</span>
                                    <span class="font-semibold text-gray-900 dark:text-white block mt-0.5">{{ $selectedAppointment->tamu->instansi_opd ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Mode Selector Tabs (3 Tabs - Dynamic Theme) -->
                        <div class="mb-6 grid grid-cols-3 gap-1 p-1.5 bg-gray-100 dark:bg-gray-800 rounded-xl border border-gray-200/80 dark:border-gray-700/80">
                            <button type="button" @click="setMode('terdaftar')" 
                                :class="inputMode === 'terdaftar' ? 'bg-indigo-600 bg-theme-primary text-white shadow-md font-bold' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-200/60 dark:hover:bg-gray-700/60 font-semibold'" 
                                class="py-2 px-1.5 text-[11px] sm:text-xs rounded-lg transition-all duration-200 text-center leading-tight flex items-center justify-center gap-1 border border-transparent">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s-8 1.79-8-4"></path></svg>
                                <span class="truncate">Tamu Terdaftar</span>
                            </button>

                            <button type="button" @click="setMode('asn')" 
                                :class="inputMode === 'asn' ? 'bg-indigo-600 bg-theme-primary text-white shadow-md font-bold' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-200/60 dark:hover:bg-gray-700/60 font-semibold'" 
                                class="py-2 px-1.5 text-[11px] sm:text-xs rounded-lg transition-all duration-200 text-center leading-tight flex items-center justify-center gap-1 border border-transparent">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                <span class="truncate">ASN Baru</span>
                            </button>

                            <button type="button" @click="setMode('umum')" 
                                :class="inputMode === 'umum' ? 'bg-indigo-600 bg-theme-primary text-white shadow-md font-bold' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-200/60 dark:hover:bg-gray-700/60 font-semibold'" 
                                class="py-2 px-1.5 text-[11px] sm:text-xs rounded-lg transition-all duration-200 text-center leading-tight flex items-center justify-center gap-1 border border-transparent">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                <span class="truncate">Tamu Baru</span>
                            </button>
                        </div>
                        <input type="hidden" name="jenis_tamu" :value="inputMode">
                        <input type="hidden" name="tamu_id" :value="tamu_id">

                        <!-- Mode: Terdaftar -->
                        <div x-show="inputMode === 'terdaftar'" class="space-y-4" x-transition>
                            <!-- Search Tamu (Local DB) -->
                            <div class="space-y-1.5" x-show="!tamu_id">
                                <label for="tamu_search" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Cari Database Tamu <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                        <svg class="h-4.5 w-4.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.637 10.637z" />
                                        </svg>
                                    </div>
                                    <input id="tamu_search" type="text" x-model="searchQuery" @input.debounce.300ms="searchTamu" placeholder="Ketik NIP, Nama, atau No. HP..." class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-3 pl-10 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:outline-none transition shadow-sm">
                                    
                                    <!-- Dropdown Suggestion Box -->
                                    <div x-show="searchResults.length > 0" @click.outside="searchResults = []" class="absolute z-20 w-full mt-1 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl shadow-lg max-h-60 overflow-y-auto divide-y divide-gray-100 dark:divide-gray-800" style="display: none;">
                                        <template x-for="tamu in searchResults" :key="tamu.id">
                                            <button type="button" @click="selectTamu(tamu)" class="w-full text-left px-4 py-3 hover:bg-indigo-50/50 dark:hover:bg-indigo-950/20 transition group block">
                                                <div class="flex justify-between items-start gap-2">
                                                    <div class="truncate">
                                                        <div class="font-bold text-sm text-gray-950 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition truncate" x-text="tamu.nama"></div>
                                                        <div class="text-[11px] text-gray-500 mt-0.5 truncate" x-text="(tamu.instansi_opd || 'Masyarakat Umum')"></div>
                                                    </div>
                                                    <div class="text-right shrink-0">
                                                        <div class="font-mono text-[10px] text-gray-600 dark:text-gray-300 font-semibold bg-gray-100 dark:bg-gray-800 px-1.5 py-0.5 rounded inline-block" x-text="tamu.nip || '-'"></div>
                                                        <div class="text-[11px] text-gray-500 mt-1" x-text="tamu.no_hp"></div>
                                                    </div>
                                                </div>
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Isian / Detail Tamu (Untuk Tamu Baru Umum, ASN Baru, atau Terdaftar Terpilih) -->
                        <div x-show="inputMode === 'umum' || inputMode === 'asn' || (inputMode === 'terdaftar' && tamu_id)" class="mt-5 pt-5 border-t border-gray-100 dark:border-gray-800 space-y-4" style="display: none;">
                            
                            <div class="flex justify-between items-center mb-2" x-show="inputMode === 'terdaftar' && tamu_id">
                                <h4 class="text-xs font-bold text-indigo-700 dark:text-indigo-400 uppercase tracking-wider flex items-center gap-1.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Tamu Terpilih</h4>
                                <button type="button" @click="clearTamu()" class="text-[10px] font-bold text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 uppercase tracking-wider bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded">Ganti Tamu</button>
                            </div>

                            <div class="space-y-1.5">
                                <label for="nama" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                    <span x-text="inputMode === 'asn' ? 'Nama Lengkap ASN' : 'Nama Lengkap'">Nama Lengkap</span> <span class="text-rose-500">*</span>
                                </label>
                                <input id="nama" name="nama" type="text" x-model="nama" :required="inputMode !== 'terdaftar'" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm bg-white dark:bg-gray-900" :readonly="inputMode === 'terdaftar' && tamu_id">
                                @if($errors->has('nama'))
                                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('nama') }}</p>
                                @endif
                            </div>

                            <div class="space-y-1.5" x-show="inputMode !== 'umum'">
                                <label for="nip" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                    <span x-text="inputMode === 'asn' ? 'NIP ASN' : 'NIP / NIK'">NIP / NIK</span> <span class="text-gray-400 font-normal lowercase">(opsional)</span>
                                </label>
                                <input id="nip" name="nip" type="text" x-model="nip" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm font-mono bg-white dark:bg-gray-900" :readonly="inputMode === 'terdaftar' && tamu_id">
                            </div>

                            <div class="space-y-1.5">
                                <label for="no_hp" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">No. WhatsApp <span class="text-rose-500">*</span></label>
                                <input id="no_hp" name="no_hp" type="text" x-model="no_hp" required class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm font-mono bg-white dark:bg-gray-900">
                                <p class="text-[10px] text-gray-500 mt-1">💡 Nomor WhatsApp aktif untuk pengiriman notifikasi janji temu.</p>
                                @if($errors->has('no_hp'))
                                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('no_hp') }}</p>
                                @endif
                            </div>

                            <div class="space-y-1.5">
                                <label for="instansi_opd" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                    <span x-text="inputMode === 'asn' ? 'Instansi / OPD / Unit Kerja' : 'Instansi / OPD / Asal'">Instansi / OPD / Asal</span> <span class="text-rose-500" x-show="inputMode !== 'umum'">*</span>
                                </label>
                                <input id="instansi_opd" name="instansi_opd" type="text" x-model="instansi_opd" :required="inputMode !== 'umum'" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm bg-white dark:bg-gray-900">
                                @if($errors->has('instansi_opd'))
                                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('instansi_opd') }}</p>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column: Tujuan & Informasi Kunjungan -->
            <div class="lg:col-span-7 rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm">
                <div class="rounded-t-xl border-b border-gray-100 dark:border-gray-800/80 px-6 py-5 bg-gray-50/50 dark:bg-gray-900/50">
                    <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font">Tujuan & Informasi Kunjungan</h3>
                    <p class="text-xs text-gray-500 mt-1">Lengkapi detail jenis layanan dan tujuan tamu</p>
                </div>
                
                <div class="p-6 space-y-6">
                    @if(!$selectedAppointment)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Jenis Kunjungan (Custom Floating Popover Dropdown) -->
                            <div class="space-y-1.5" x-data="{ openJenis: false }">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Jenis Kunjungan <span class="text-rose-500">*</span></label>
                                <input type="hidden" name="jenis_kunjungan" :value="jenisKunjungan" required>
                                
                                <div class="relative">
                                    <button type="button" @click="openJenis = !openJenis" @click.outside="openJenis = false"
                                            class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                                        <div class="flex items-center gap-2.5 truncate">
                                            <template x-if="jenisKunjungan === 'konsultasi'">
                                                <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a.75.75 0 01-1.018-.802c.135-.826.43-1.63.856-2.355C3.89 16.368 3 14.28 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
                                            </template>
                                            <template x-if="jenisKunjungan === 'pengaduan'">
                                                <svg class="w-4 h-4 text-rose-600 dark:text-rose-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535m0 0A23.74 23.74 0 0018.795 3m.38 1.125a23.91 23.91 0 011.01 5.395m-1.01-5.395c.356.362.687.747.99 1.151m-.99-1.151a24.015 24.015 0 00-1.01 5.395m1.01-5.395l.178.181m0 0a24.364 24.364 0 011.012 5.214m-1.012-5.214a23.95 23.95 0 00-.99 1.15m.99-1.15l.178.181"/></svg>
                                            </template>
                                            <span class="text-sm font-semibold truncate text-gray-900 dark:text-white" x-text="jenisKunjungan === 'konsultasi' ? 'Konsultasi / Bertamu Biasa' : 'Pengajuan Aduan'"></span>
                                        </div>
                                        <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="openJenis ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>

                                    <div x-show="openJenis"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                         x-transition:leave="transition ease-in duration-150"
                                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                         x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                                         class="absolute z-50 w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 space-y-0.5"
                                         style="display: none;">
                                        <div @click="jenisKunjungan = 'konsultasi'; openJenis = false;"
                                             class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                            <div class="flex items-center gap-2.5 truncate">
                                                <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a.75.75 0 01-1.018-.802c.135-.826.43-1.63.856-2.355C3.89 16.368 3 14.28 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
                                                <span>Konsultasi / Bertamu Biasa</span>
                                            </div>
                                            <svg x-show="jenisKunjungan === 'konsultasi'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                        <div @click="jenisKunjungan = 'pengaduan'; openJenis = false;"
                                             class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                            <div class="flex items-center gap-2.5 truncate">
                                                <svg class="w-4 h-4 text-rose-600 dark:text-rose-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535m0 0A23.74 23.74 0 0018.795 3m.38 1.125a23.91 23.91 0 011.01 5.395m-1.01-5.395c.356.362.687.747.99 1.151m-.99-1.151a24.015 24.015 0 00-1.01 5.395m1.01-5.395l.178.181m0 0a24.364 24.364 0 011.012 5.214m-1.012-5.214a23.95 23.95 0 00-.99 1.15m.99-1.15l.178.181"/></svg>
                                                <span>Pengajuan Aduan</span>
                                            </div>
                                            <svg x-show="jenisKunjungan === 'pengaduan'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                @if($errors->has('jenis_kunjungan'))
                                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('jenis_kunjungan') }}</p>
                                @endif
                            </div>

                            <!-- Jadwal / Waktu -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Waktu Pertemuan / Jadwal <span class="text-rose-500">*</span></label>
                                <input type="text" name="waktu_diajukan" x-model="waktuDiajukan" required x-init="flatpickr($el, { enableTime: true, time_24hr: true, dateFormat: 'Y-m-d H:i', altInput: true, altFormat: 'l, j F Y H:i', minDate: 'today', defaultDate: $el.value || new Date() })" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm bg-white dark:bg-gray-900">
                                @if($errors->has('waktu_diajukan'))
                                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('waktu_diajukan') }}</p>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Pilih Masalah / Kategori Layanan (Custom Floating Dropdown Component) -->
                    <div class="space-y-1.5" x-data="{ open: false, selectedId: '{{ old('masalah_id') }}', selectedText: '' }" x-init="
                        @foreach($masalahs as $m)
                            if (selectedId == '{{ $m->id }}') selectedText = '{{ addslashes($m->nama_kategori . ($m->bidang ? ' ('.$m->bidang->nama_bidang.')' : '')) }}';
                        @endforeach
                        if (selectedId == 'lainnya') selectedText = 'Lainnya / Topik Lainnya';
                    ">
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                            Pilih Masalah / Kategori Layanan <span class="text-rose-500">*</span>
                        </label>

                        <input type="hidden" name="masalah_id" :value="selectedId" required>

                        <div class="relative">
                            <!-- Trigger Button -->
                            <button type="button" @click="open = !open" @click.outside="open = false"
                                    class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-3 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                                <span class="text-sm font-semibold truncate"
                                      :class="selectedId ? 'text-gray-900 dark:text-white' : 'text-gray-400'"
                                      x-text="selectedText || '-- Pilih Masalah / Topik Konsultasi --'">
                                </span>
                                <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="open ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Floating Popover Card -->
                            <div x-show="open"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                                 class="absolute z-50 w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 max-h-64 overflow-y-auto space-y-0.5"
                                 style="display: none;">
                                
                                @foreach($masalahs as $masalah)
                                    @php
                                        $fullText = $masalah->nama_kategori . ($masalah->bidang ? ' ('.$masalah->bidang->nama_bidang.')' : '');
                                    @endphp
                                    <div @click="selectedId = '{{ $masalah->id }}'; selectedText = '{{ addslashes($fullText) }}'; open = false;"
                                         class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                        <div class="flex items-center gap-2 truncate">
                                            <span class="truncate">{{ $masalah->nama_kategori }}</span>
                                            @if($masalah->bidang)
                                                <span class="px-2 py-0.5 text-[10px] font-mono font-medium rounded-md bg-gray-100 dark:bg-gray-800 text-gray-500 group-hover:bg-indigo-100 group-hover:text-indigo-700 dark:group-hover:bg-indigo-900/50 dark:group-hover:text-indigo-300 transition shrink-0">
                                                    {{ $masalah->bidang->nama_bidang }}
                                                </span>
                                            @endif
                                        </div>
                                        <svg x-show="selectedId == '{{ $masalah->id }}'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                @endforeach

                                <!-- Option: Lainnya / Topik Lainnya (Clean Text No Emoji) -->
                                <div @click="selectedId = 'lainnya'; selectedText = 'Lainnya / Topik Lainnya'; open = false;"
                                     class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer border-t border-gray-100 dark:border-gray-800 mt-1 pt-2">
                                    <span class="truncate">Lainnya / Topik Lainnya</span>
                                    <svg x-show="selectedId == 'lainnya'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        @if($errors->has('masalah_id'))
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('masalah_id') }}</p>
                        @endif
                    </div>

                    <!-- Keperluan (Hanya Tampil jika Jenis Kunjungan Konsultasi) -->
                    <div class="space-y-1.5" x-show="jenisKunjungan !== 'pengaduan'">
                        <label for="keperluan" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Maksud & Keperluan Kunjungan <span class="text-rose-500">*</span></label>
                        <textarea id="keperluan" name="keperluan" rows="3" :required="jenisKunjungan !== 'pengaduan'" class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-4 py-2.5 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm">{{ old('keperluan', $selectedAppointment->keperluan ?? '') }}</textarea>
                        @if($errors->has('keperluan'))
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('keperluan') }}</p>
                        @endif
                    </div>

                    <!-- Pengaduan Extra Fields -->
                    @if(!$selectedAppointment)
                        <div x-show="jenisKunjungan === 'pengaduan'" class="pt-2" x-transition style="display: none;">
                            <div class="p-6 rounded-2xl border border-rose-200 dark:border-rose-900/50 bg-rose-50/40 dark:bg-rose-950/20 shadow-xs space-y-6">
                                <h4 class="text-xs font-bold text-rose-700 dark:text-rose-400 uppercase tracking-wider pb-3 border-b border-rose-200/60 dark:border-rose-900/40 flex items-center gap-2.5">
                                    <svg class="w-5 h-5 shrink-0 text-rose-600 dark:text-rose-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    <span>Detail Aduan Masyarakat</span>
                                </h4>
                                
                                <!-- Kategori Aduan (Custom Floating Dropdown Component) -->
                                <div class="space-y-2" x-data="{ open: false, selectedId: '{{ old('kategori_id') }}', selectedText: '' }" x-init="
                                    @foreach($kategoris as $k)
                                        if (selectedId == '{{ $k->id }}') selectedText = '{{ addslashes($k->nama_kategori) }}';
                                    @endforeach
                                    if (selectedId == 'lainnya') selectedText = 'Lainnya / Kategori Lainnya';
                                ">
                                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                        Kategori Aduan <span class="text-rose-500">*</span>
                                    </label>

                                    <input type="hidden" name="kategori_id" :value="selectedId" :required="jenisKunjungan === 'pengaduan'">

                                    <div class="relative">
                                        <!-- Trigger Button -->
                                        <button type="button" @click="open = !open" @click.outside="open = false"
                                                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-3 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                                            <span class="text-sm font-semibold truncate"
                                                  :class="selectedId ? 'text-gray-900 dark:text-white' : 'text-gray-400'"
                                                  x-text="selectedText || '-- Pilih Kategori --'">
                                            </span>
                                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="open ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>

                                        <!-- Floating Popover Card -->
                                        <div x-show="open"
                                             x-transition:enter="transition ease-out duration-200"
                                             x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                             x-transition:leave="transition ease-in duration-150"
                                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                             x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                                             class="absolute z-50 w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 max-h-64 overflow-y-auto space-y-0.5"
                                             style="display: none;">
                                            
                                            @foreach($kategoris as $kategori)
                                                <div @click="selectedId = '{{ $kategori->id }}'; selectedText = '{{ addslashes($kategori->nama_kategori) }}'; open = false;"
                                                     class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer">
                                                    <span class="truncate">{{ $kategori->nama_kategori }}</span>
                                                    <svg x-show="selectedId == '{{ $kategori->id }}'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                </div>
                                            @endforeach

                                            <!-- Option: Lainnya / Kategori Lainnya (Clean Text No Emoji) -->
                                            <div @click="selectedId = 'lainnya'; selectedText = 'Lainnya / Kategori Lainnya'; open = false;"
                                                 class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer border-t border-gray-100 dark:border-gray-800 mt-1 pt-2">
                                                <span class="truncate">Lainnya / Kategori Lainnya</span>
                                                <svg x-show="selectedId == 'lainnya'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                    @if($errors->has('kategori_id'))
                                        <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('kategori_id') }}</p>
                                    @endif
                                </div>

                                <!-- Isi Aduan -->
                                <div class="space-y-2 pt-1">
                                    <label for="isi_aduan" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Penjelasan / Isi Aduan <span class="text-rose-500">*</span></label>
                                    <textarea id="isi_aduan" name="isi_aduan" rows="5" :required="jenisKunjungan === 'pengaduan'" placeholder="Tuliskan detail penjelasan aduan Anda..." class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-4 py-3 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm">{{ old('isi_aduan') }}</textarea>
                                    @if($errors->has('isi_aduan'))
                                        <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('isi_aduan') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <div class="pt-6 mt-6 border-t border-gray-100 dark:border-gray-800 flex justify-end gap-3">
                        <a href="{{ route('kunjungan.index') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-xs font-semibold text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                            Batal
                        </a>
                        <button type="submit" :disabled="inputMode === 'terdaftar' && !tamu_id && !'{{ $selectedAppointment ? true : '' }}'" :class="(inputMode === 'terdaftar' && !tamu_id && !'{{ $selectedAppointment ? true : '' }}') ? 'opacity-50 cursor-not-allowed' : 'hover:opacity-90'" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-700 bg-theme-primary px-5 py-2.5 text-xs font-bold text-white shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition cursor-pointer">
                            Simpan Registrasi
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Alpine.js Page Script -->
    <script>
        function checkinForm() {
            return {
                inputMode: 'terdaftar',
                searchQuery: '',
                searchResults: [],
                
                // Form Data
                tamu_id: '{{ old('tamu_id') }}',
                nama: '{{ old('nama') }}',
                nip: '{{ old('nip') }}',
                no_hp: '{{ old('no_hp') }}',
                instansi_opd: '{{ old('instansi_opd') }}',

                selectedBidang: '{{ $selectedAppointment->bidang_tujuan_id ?? old('bidang_tujuan_id', '') }}',
                pegawais: [],
                
                // Unified form state
                jenisKunjungan: 'konsultasi',
                waktuDiajukan: '',

                init() {
                    // Set current time for waktu_diajukan (strip seconds and milliseconds)
                    const now = new Date();
                    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
                    this.waktuDiajukan = now.toISOString().slice(0, 16);
                    
                    if (this.selectedBidang) {
                        this.fetchPegawais();
                    }
                },

                setMode(mode) {
                    this.inputMode = mode;
                    this.clearTamu();
                },

                searchTamu() {
                    if (this.searchQuery.length < 2) {
                        this.searchResults = [];
                        return;
                    }
                    fetch(`/api/tamu/search?q=${this.searchQuery}`)
                        .then(res => res.json())
                        .then(data => {
                            this.searchResults = data;
                        });
                },

                selectTamu(tamu) {
                    this.tamu_id = tamu.id;
                    this.nama = tamu.nama;
                    this.nip = tamu.nip;
                    this.no_hp = tamu.no_hp;
                    this.instansi_opd = tamu.instansi_opd || '';
                    this.searchResults = [];
                    this.searchQuery = '';
                },

                clearTamu() {
                    this.tamu_id = '';
                    this.nama = '';
                    this.nip = '';
                    this.no_hp = '';
                    this.instansi_opd = '';
                    this.searchQuery = '';
                },

                fetchPegawais() {
                    if (!this.selectedBidang) {
                        this.pegawais = [];
                        return;
                    }
                    fetch(`/api/bidang/${this.selectedBidang}/pegawai`)
                        .then(res => res.json())
                        .then(data => {
                            this.pegawais = data;
                        });
                }
            }
        }
    </script>
</x-app-layout>
