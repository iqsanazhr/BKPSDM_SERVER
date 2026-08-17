<x-app-layout>
    <x-slot name="header">
        {{ __('Rekap & Pelaporan') }}
    </x-slot>

    <div class="space-y-6">
        <!-- Filter Card -->
        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm p-6">
            <div class="mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-gray-100 dark:border-gray-800/80 pb-4">
                <div>
                    <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font">Filter & Parameter Rekapitulasi</h3>
                    <p class="text-xs text-gray-500 mt-0.5 font-medium">Tentukan parameter rentang tanggal dan modul layanan yang ingin ditampilkan atau diekspor</p>
                </div>
                <div>
                    @if(auth()->user()->hasRole('Pegawai'))
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-300 text-xs font-bold border border-indigo-200/80 dark:border-indigo-800">
                            <svg class="w-3.5 h-3.5 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                            <span>Cakupan: Tugas Pribadi ({{ auth()->user()->name }})</span>
                        </span>
                    @elseif(auth()->user()->hasRole('Admin Bidang'))
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-sky-50 dark:bg-sky-950/40 text-sky-700 dark:text-sky-300 text-xs font-bold border border-sky-200/80 dark:border-sky-800">
                            <svg class="w-3.5 h-3.5 text-sky-600 dark:text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
                            <span>Cakupan: {{ auth()->user()->bidang->nama_bidang ?? 'Bidang Kerja' }}</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 text-xs font-bold border border-emerald-200/80 dark:border-emerald-800">
                            <svg class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/></svg>
                            <span>Cakupan: Seluruh BKPSDM</span>
                        </span>
                    @endif
                </div>
            </div>

            <form method="GET" action="{{ route('laporan.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                <!-- Custom Styled Dropdown: Jenis Laporan (Matching Form Kunjungan) -->
                <div class="space-y-1.5" x-data="{ 
                    open: false, 
                    selectedValue: '{{ $jenis_laporan }}', 
                    selectedLabel: '{{ $jenis_laporan === 'tamu' ? 'Buku Tamu & Kunjungan Tatap Muka' : ($jenis_laporan === 'konsultasi' ? 'Layanan Online ASN' : ($jenis_laporan === 'pengaduan' ? 'Pengaduan Masyarakat' : 'Semua Jenis Layanan')) }}' 
                }">
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                        Jenis Laporan <span class="text-rose-500">*</span>
                    </label>

                    <input type="hidden" name="jenis_laporan" :value="selectedValue" required>

                    <div class="relative">
                        <!-- Trigger Button -->
                        <button type="button" @click="open = !open" @click.outside="open = false"
                                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                            <div class="flex items-center gap-2.5 truncate">
                                <!-- Dynamic Icon -->
                                <template x-if="selectedValue === 'semua' || selectedValue === 'all'">
                                    <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                                </template>
                                <template x-if="selectedValue === 'tamu'">
                                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
                                </template>
                                <template x-if="selectedValue === 'konsultasi'">
                                    <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a.75.75 0 01-1.018-.802c.135-.826.43-1.63.856-2.355C3.89 16.368 3 14.28 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
                                </template>
                                <template x-if="selectedValue === 'pengaduan'">
                                    <svg class="w-4 h-4 text-rose-600 dark:text-rose-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535m0 0A23.74 23.74 0 0018.795 3m.38 1.125a23.91 23.91 0 011.01 5.395m-1.01-5.395c.356.362.687.747.99 1.151m-.99-1.151a24.015 24.015 0 00-1.01 5.395m1.01-5.395l.178.181m0 0a24.364 24.364 0 011.012 5.214m-1.012-5.214a23.95 23.95 0 00-.99 1.15m.99-1.15l.178.181"/></svg>
                                </template>
                                <span class="text-sm font-semibold truncate text-gray-900 dark:text-white" x-text="selectedLabel"></span>
                            </div>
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
                             class="absolute z-50 w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 space-y-0.5"
                             style="display: none;">
                            
                            <!-- Option 1: Semua -->
                            <div @click="selectedValue = 'semua'; selectedLabel = 'Semua Jenis Layanan'; open = false;"
                                 class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                <div class="flex items-center gap-2.5 truncate">
                                    <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                                    <span>Semua Jenis Layanan</span>
                                </div>
                                <svg x-show="selectedValue === 'semua' || selectedValue === 'all'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>

                            <!-- Option 2: Tamu -->
                            <div @click="selectedValue = 'tamu'; selectedLabel = 'Buku Tamu & Kunjungan Tatap Muka'; open = false;"
                                 class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                <div class="flex items-center gap-2.5 truncate">
                                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
                                    <span>Buku Tamu & Kunjungan Tatap Muka</span>
                                </div>
                                <svg x-show="selectedValue === 'tamu'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>

                            <!-- Option 3: Konsultasi -->
                            <div @click="selectedValue = 'konsultasi'; selectedLabel = 'Layanan Online ASN'; open = false;"
                                 class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                <div class="flex items-center gap-2.5 truncate">
                                    <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a.75.75 0 01-1.018-.802c.135-.826.43-1.63.856-2.355C3.89 16.368 3 14.28 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
                                    <span>Layanan Online ASN</span>
                                </div>
                                <svg x-show="selectedValue === 'konsultasi'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>

                            <!-- Option 4: Pengaduan -->
                            <div @click="selectedValue = 'pengaduan'; selectedLabel = 'Pengaduan Masyarakat'; open = false;"
                                 class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                <div class="flex items-center gap-2.5 truncate">
                                    <svg class="w-4 h-4 text-rose-600 dark:text-rose-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535m0 0A23.74 23.74 0 0018.795 3m.38 1.125a23.91 23.91 0 011.01 5.395m-1.01-5.395c.356.362.687.747.99 1.151m-.99-1.151a24.015 24.015 0 00-1.01 5.395m1.01-5.395l.178.181m0 0a24.364 24.364 0 011.012 5.214m-1.012-5.214a23.95 23.95 0 00-.99 1.15m.99-1.15l.178.181"/></svg>
                                    <span>Pengaduan Masyarakat</span>
                                </div>
                                <svg x-show="selectedValue === 'pengaduan'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Periode Mulai -->
                <div class="space-y-1.5">
                    <label for="periode_mulai" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Mulai Tanggal</label>
                    <input id="periode_mulai" name="periode_mulai" type="date" value="{{ $periode_mulai }}" required class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-sm font-semibold text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm">
                </div>

                <!-- Periode Selesai -->
                <div class="space-y-1.5">
                    <label for="periode_selesai" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Sampai Tanggal</label>
                    <input id="periode_selesai" name="periode_selesai" type="date" value="{{ $periode_selesai }}" required class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-sm font-semibold text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm">
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 bg-theme-primary px-5 py-2.5 text-xs font-bold text-white shadow-md hover:shadow-lg transition cursor-pointer">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.637 10.637z" />
                        </svg>
                        <span>Tampilkan Rekap</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Summary Metric Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-4 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                </div>
                <div>
                    <span class="text-xs text-gray-500 dark:text-gray-400 font-semibold block">Total Semua Layanan</span>
                    <span class="text-xl font-extrabold text-gray-950 dark:text-white">{{ $totalAll ?? 0 }}</span>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-4 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
                </div>
                <div>
                    <span class="text-xs text-gray-500 dark:text-gray-400 font-semibold block">Buku Tamu / Kunjungan</span>
                    <span class="text-xl font-extrabold text-blue-600 dark:text-blue-400">{{ $countTamu ?? 0 }}</span>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-4 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center font-bold shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a.75.75 0 01-1.018-.802c.135-.826.43-1.63.856-2.355C3.89 16.368 3 14.28 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
                </div>
                <div>
                    <span class="text-xs text-gray-500 dark:text-gray-400 font-semibold block">Layanan Online ASN</span>
                    <span class="text-xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ $countKonsultasi ?? 0 }}</span>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-4 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 flex items-center justify-center font-bold shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535m0 0A23.74 23.74 0 0018.795 3m.38 1.125a23.91 23.91 0 011.01 5.395m-1.01-5.395c.356.362.687.747.99 1.151m-.99-1.151a24.015 24.015 0 00-1.01 5.395m1.01-5.395l.178.181m0 0a24.364 24.364 0 011.012 5.214m-1.012-5.214a23.95 23.95 0 00-.99 1.15m.99-1.15l.178.181"/></svg>
                </div>
                <div>
                    <span class="text-xs text-gray-500 dark:text-gray-400 font-semibold block">Aduan Masyarakat</span>
                    <span class="text-xl font-extrabold text-rose-600 dark:text-rose-400">{{ $countPengaduan ?? 0 }}</span>
                </div>
            </div>
        </div>

        <!-- Preview Card Table -->
        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">
            <div class="border-b border-gray-150 dark:border-gray-800/80 px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gray-50/50 dark:bg-gray-900/50">
                <div>
                    <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font">
                        Pratinjau Data: {{ $jenis_laporan === 'semua' ? 'Semua Jenis Layanan' : ($jenis_laporan === 'tamu' ? 'Buku Tamu & Kunjungan Tatap Muka' : ($jenis_laporan === 'pengaduan' ? 'Pengaduan Masyarakat' : 'Layanan Online ASN')) }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-0.5 font-medium">Periode: <span class="font-bold text-indigo-600 dark:text-indigo-400">{{ \Carbon\Carbon::parse($periode_mulai)->format('d/m/Y') }}</span> s.d. <span class="font-bold text-indigo-600 dark:text-indigo-400">{{ \Carbon\Carbon::parse($periode_selesai)->format('d/m/Y') }}</span></p>
                </div>
                
                <!-- Export Actions -->
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('laporan.export.excel', ['jenis_laporan' => $jenis_laporan, 'periode_mulai' => $periode_mulai, 'periode_selesai' => $periode_selesai]) }}" class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-emerald-300 dark:border-emerald-700/60 bg-emerald-50 dark:bg-emerald-950/30 px-4 py-2 text-xs font-bold text-emerald-700 dark:text-emerald-300 shadow-xs hover:bg-emerald-100 transition no-underline">
                        <svg class="h-4 w-4 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        <span>Ekspor Excel (.csv)</span>
                    </a>
                    <a href="{{ route('laporan.export.pdf', ['jenis_laporan' => $jenis_laporan, 'periode_mulai' => $periode_mulai, 'periode_selesai' => $periode_selesai]) }}" target="_blank" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 px-4 py-2 text-xs font-bold text-white shadow-xs transition no-underline">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.82l2.6-2.6m0 0a3 3 0 10-4.24-4.24m4.24 4.24L15.64 12m0 0l2.6 2.6m0 0a3 3 0 104.24-4.24m-4.24 4.24l-7.07-7.07m0 0l2.6-2.6m0 0a3 3 0 114.24 4.24m-4.24-4.24l-7.07 7.07m0 0a3 3 0 11-4.24-4.24m0 4.24l2.6-2.6" />
                        </svg>
                        <span>Cetak PDF</span>
                    </a>
                </div>
            </div>

            @if($jenis_laporan === 'semua')
                <!-- TAB / SECTION 1: BUKU TAMU & KUNJUNGAN -->
                <div class="p-6 border-b border-gray-150 dark:border-gray-800 bg-gray-50/30 dark:bg-gray-900/30">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                            <span>Data Buku Tamu & Kunjungan Tatap Muka</span>
                        </h4>
                        <span class="text-xs font-semibold px-2.5 py-1 bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-400 rounded-lg">
                            Total: {{ $records->total() }} Data
                        </span>
                    </div>

                    @if($records->isEmpty())
                        <div class="py-8 text-center text-xs text-gray-400 font-medium">Tidak ada data buku tamu pada periode ini.</div>
                    @else
                        <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="bg-gray-50 dark:bg-gray-800/60 border-b border-gray-100 dark:border-gray-800 uppercase tracking-wider text-gray-500 font-bold">
                                        <th class="px-4 py-3">No</th>
                                        <th class="px-4 py-3">Tiket & Tipe</th>
                                        <th class="px-4 py-3">Nama & NIK/NIP</th>
                                        <th class="px-4 py-3">Kontak & Instansi</th>
                                        <th class="px-4 py-3">Topik Masalah</th>
                                        <th class="px-4 py-3">Bidang & Petugas</th>
                                        <th class="px-4 py-3">Keperluan</th>
                                        <th class="px-4 py-3">Check-In / Out</th>
                                        <th class="px-4 py-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-800/60 text-gray-700 dark:text-gray-300">
                                    @foreach($records as $index => $row)
                                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/20 transition">
                                            <td class="px-4 py-3 font-bold text-gray-400">{{ $records->firstItem() + $index }}</td>
                                            <td class="px-4 py-3">
                                                <span class="inline-flex items-center rounded-md {{ ($row->appointment && $row->appointment->pengaduan_id) ? 'bg-rose-50 text-rose-700' : 'bg-blue-50 text-blue-700' }} px-1.5 py-0.5 text-[10px] font-bold mb-0.5">
                                                    {{ ($row->appointment && $row->appointment->pengaduan_id) ? 'Aduan' : 'Konsultasi' }}
                                                </span>
                                                <div class="font-mono font-bold text-indigo-600 text-[11px]">{{ $row->appointment->nomor_tiket ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="font-bold text-gray-950 dark:text-white">{{ $row->tamu->nama }}</div>
                                                <div class="text-[10px] text-gray-400">{{ $row->tamu->nip ?? $row->tamu->nik ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="font-semibold">{{ $row->tamu->no_hp ?? '-' }}</div>
                                                <div class="text-[10px] text-gray-400">{{ $row->tamu->instansi_opd ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-3">
                                                @php
                                                    $topikNama = $row->appointment->kategoriMasalah->nama_kategori ?? ($row->appointment->pengaduan->kategori->nama_kategori ?? 'Konsultasi Umum');
                                                @endphp
                                                <span class="font-semibold text-indigo-600 dark:text-indigo-400">{{ $topikNama }}</span>
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="font-bold text-indigo-700 dark:text-indigo-300">{{ $row->bidangTujuan->nama_bidang ?? 'Sekretariat' }}</div>
                                                <div class="text-[10px] text-gray-400">{{ $row->pegawai->nama ?? ($row->appointment->pegawai->nama ?? 'Semua Petugas') }}</div>
                                            </td>
                                            <td class="px-4 py-3 max-w-xs truncate" title="{{ $row->keperluan }}">
                                                {{ $row->keperluan }}
                                            </td>
                                            <td class="px-4 py-3 text-[11px]">
                                                <div>In: <span class="font-semibold">{{ \Carbon\Carbon::parse($row->waktu_checkin)->format('d/m/Y H:i') }}</span></div>
                                                @if($row->waktu_checkout)
                                                    <div class="text-emerald-600 font-semibold">Out: {{ \Carbon\Carbon::parse($row->waktu_checkout)->format('d/m/Y H:i') }}</div>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3">
                                                <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold {{ $row->waktu_checkout ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                                    {{ $row->waktu_checkout ? 'SELESAI' : 'AKTIF' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $records->appends(request()->input())->links() }}
                        </div>
                    @endif
                </div>

                <!-- TAB / SECTION 2: LAYANAN ONLINE ASN -->
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                            <span>Data Layanan Online ASN (Konsultasi Digital)</span>
                        </h4>
                        <span class="text-xs font-semibold px-2.5 py-1 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 rounded-lg">
                            Total: {{ $konsultasiRecords->total() }} Data
                        </span>
                    </div>

                    @if($konsultasiRecords->isEmpty())
                        <div class="py-8 text-center text-xs text-gray-400 font-medium">Tidak ada data layanan online ASN pada periode ini.</div>
                    @else
                        <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="bg-gray-50 dark:bg-gray-800/60 border-b border-gray-100 dark:border-gray-800 uppercase tracking-wider text-gray-500 font-bold">
                                        <th class="px-4 py-3">No</th>
                                        <th class="px-4 py-3">Kode Tiket</th>
                                        <th class="px-4 py-3">Nama ASN & NIP</th>
                                        <th class="px-4 py-3">Kontak & Instansi</th>
                                        <th class="px-4 py-3">Kategori & Bidang</th>
                                        <th class="px-4 py-3">Petugas Staff</th>
                                        <th class="px-4 py-3">Judul Konsultasi</th>
                                        <th class="px-4 py-3">Status</th>
                                        <th class="px-4 py-3">Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-800/60 text-gray-700 dark:text-gray-300">
                                    @foreach($konsultasiRecords as $index => $row)
                                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/20 transition">
                                            <td class="px-4 py-3 font-bold text-gray-400">{{ $konsultasiRecords->firstItem() + $index }}</td>
                                            <td class="px-4 py-3 font-mono font-bold text-indigo-600 text-xs">{{ $row->kode_tiket }}</td>
                                            <td class="px-4 py-3">
                                                <div class="font-bold text-gray-950 dark:text-white">{{ $row->nama_pemohon }}</div>
                                                <div class="text-[10px] text-gray-400">NIP: {{ $row->nip_pemohon ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="font-semibold">{{ $row->no_hp_pemohon ?? '-' }}</div>
                                                <div class="text-[10px] text-gray-400">{{ $row->instansi_pemohon ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="font-semibold text-blue-700 dark:text-blue-300">{{ $row->kategori->nama_kategori ?? '-' }}</div>
                                                <div class="text-[10px] text-gray-400">{{ $row->bidang->nama_bidang ?? 'Umum' }}</div>
                                            </td>
                                            <td class="px-4 py-3 font-semibold text-gray-700 dark:text-gray-300">
                                                {{ $row->staff->name ?? 'Belum Ditentukan' }}
                                            </td>
                                            <td class="px-4 py-3 max-w-xs truncate" title="{{ $row->judul }}">
                                                {{ $row->judul }}
                                            </td>
                                            <td class="px-4 py-3">
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $row->status === 'closed' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800' }}">
                                                    {{ $row->status }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-[11px] text-gray-500">
                                                {{ \Carbon\Carbon::parse($row->created_at)->format('d/m/Y H:i') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $konsultasiRecords->appends(request()->input())->links() }}
                        </div>
                    @endif
                </div>

            @else
                <!-- Single Mode Table View -->
                @if($records->isEmpty())
                    <div class="py-16 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 13.5h3.86a2.25 2.25 0 012.008 1.24l.885 1.77a2.25 2.25 0 002.007 1.24h1.98a2.25 2.25 0 002.007-1.24l.885-1.77a2.25 2.25 0 012.007-1.24h3.86m-18 0a2.25 2.25 0 00-2.25 2.25v3a2.25 2.25 0 002.25 2.25h16.5a2.25 2.25 0 002.25-2.25v-3a2.25 2.25 0 00-2.25-2.25m-18 0V7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v2.25" />
                        </svg>
                        <p class="mt-4 text-xs font-semibold text-gray-500 dark:text-gray-400">Tidak ada data untuk rentang tanggal dan kategori yang dipilih.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        @if($jenis_laporan === 'tamu')
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 dark:bg-gray-800/40 border-b border-gray-100 dark:border-gray-800 text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        <th class="px-6 py-3.5 whitespace-nowrap">No</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">Kode Tiket & Tipe</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">Nama & NIK/NIP</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">Kontak & Instansi</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">Topik Masalah</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">Bidang & Petugas</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">Detail Keperluan / Rincian</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">Check-In / Out</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-800/60 text-sm text-gray-700 dark:text-gray-300">
                                    @foreach($records as $index => $row)
                                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/20 transition">
                                            <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-500">
                                                {{ $records->firstItem() + $index }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($row->appointment && $row->appointment->pengaduan_id)
                                                    <span class="inline-flex items-center rounded-md bg-rose-50 dark:bg-rose-900/30 px-2 py-0.5 text-[10px] font-bold text-rose-700 dark:text-rose-400 ring-1 ring-inset ring-rose-600/20 mb-1">Aduan</span>
                                                @else
                                                    <span class="inline-flex items-center rounded-md bg-blue-50 dark:bg-blue-900/30 px-2 py-0.5 text-[10px] font-bold text-blue-700 dark:text-blue-400 ring-1 ring-inset ring-blue-600/20 mb-1">Konsultasi</span>
                                                @endif
                                                <div class="font-mono text-xs text-indigo-600 dark:text-indigo-400 font-bold">{{ $row->appointment->nomor_tiket ?? '-' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="font-bold text-gray-950 dark:text-white">{{ $row->tamu->nama }}</div>
                                                <div class="text-[11px] text-gray-400">NIP/NIK: {{ $row->tamu->nip ?? $row->tamu->nik ?? '-' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="font-semibold text-gray-900 dark:text-white text-xs">{{ $row->tamu->no_hp ?? '-' }}</div>
                                                <div class="text-[11px] text-gray-400">{{ $row->tamu->instansi_opd ?? '-' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @php
                                                    $topikNama = null;
                                                    $kategoriAduanNama = null;
                                                    if ($row->appointment && $row->appointment->kategoriMasalah) {
                                                        $topikNama = $row->appointment->kategoriMasalah->nama_kategori;
                                                    }
                                                    if ($row->appointment && $row->appointment->pengaduan && $row->appointment->pengaduan->kategori) {
                                                        $kategoriAduanNama = $row->appointment->pengaduan->kategori->nama_kategori;
                                                    }
                                                @endphp
                                                <span class="inline-flex items-center rounded-md bg-indigo-50 dark:bg-indigo-950/40 px-2 py-1 text-[11px] font-bold text-indigo-700 dark:text-indigo-300 ring-1 ring-inset ring-indigo-600/20">
                                                    {{ $topikNama ?? ($kategoriAduanNama ?? 'Konsultasi Umum') }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-xs font-bold text-indigo-600 dark:text-indigo-400">
                                                    {{ $row->bidangTujuan->nama_bidang ?? 'Sekretariat' }}
                                                </div>
                                                <div class="text-[11px] text-gray-500 dark:text-gray-400">
                                                    {{ $row->pegawai->nama ?? ($row->appointment->pegawai->nama ?? 'Semua Petugas') }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400 max-w-xs truncate font-medium">
                                                {{ $row->keperluan }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400 font-medium text-xs">
                                                <div>In: <span class="font-semibold text-gray-800 dark:text-gray-200">{{ \Carbon\Carbon::parse($row->waktu_checkin)->format('d/m/Y H:i') }}</span></div>
                                                @if($row->waktu_checkout)
                                                    <div class="text-[11px] text-emerald-600 dark:text-emerald-400 font-semibold">Out: {{ \Carbon\Carbon::parse($row->waktu_checkout)->format('d/m/Y H:i') }}</div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($row->waktu_checkout)
                                                    <span class="inline-flex items-center rounded-md bg-emerald-50 dark:bg-emerald-950/30 px-1.5 py-0.5 text-[10px] font-bold text-emerald-700 dark:text-emerald-400 ring-1 ring-inset ring-emerald-600/20 uppercase">SELESAI</span>
                                                @else
                                                    <span class="inline-flex items-center rounded-md bg-amber-50 dark:bg-amber-950/30 px-1.5 py-0.5 text-[10px] font-bold text-amber-700 dark:text-amber-400 ring-1 ring-inset ring-amber-600/20 uppercase">AKTIF</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @elseif($jenis_laporan === 'pengaduan')
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 dark:bg-gray-800/40 border-b border-gray-100 dark:border-gray-800 text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        <th class="px-6 py-3.5 whitespace-nowrap">No</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">No. Tiket</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">Nama Pelapor</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">Kategori & Bidang</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">Isi Aduan</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">Status</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-800/60 text-sm text-gray-700 dark:text-gray-300">
                                    @foreach($records as $index => $row)
                                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/20 transition">
                                            <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-500">
                                                {{ $records->firstItem() + $index }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap font-mono font-bold text-indigo-600 dark:text-indigo-400 text-xs">
                                                {{ $row->nomor_tiket }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-950 dark:text-white">
                                                {{ $row->pelapor_nama }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center rounded-md bg-gray-50 dark:bg-gray-800 px-2 py-0.5 text-[10px] font-semibold text-gray-600 dark:text-gray-300 ring-1 ring-inset ring-gray-500/10">
                                                    {{ $row->kategori->nama_kategori ?? '-' }}
                                                </span>
                                                <div class="text-[11px] text-indigo-500 dark:text-indigo-400 font-semibold mt-1">
                                                    {{ $row->bidang->nama_bidang ?? 'Belum Didisposisi' }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400 max-w-xs truncate font-medium">
                                                {{ $row->isi_aduan }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center rounded-md px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider ring-1 ring-inset bg-amber-50 text-amber-700">
                                                    {{ $row->status }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-gray-500 font-medium text-xs">
                                                {{ \Carbon\Carbon::parse($row->created_at)->format('d/m/Y H:i') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 dark:bg-gray-800/40 border-b border-gray-100 dark:border-gray-800 text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        <th class="px-6 py-3.5 whitespace-nowrap">No</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">Kode Tiket</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">Nama ASN / Pemohon</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">Kategori & Bidang</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">Petugas Staff</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">Judul Konsultasi</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">Status</th>
                                        <th class="px-6 py-3.5 whitespace-nowrap">Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-800/60 text-sm text-gray-700 dark:text-gray-300">
                                    @foreach($records as $index => $row)
                                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/20 transition">
                                            <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-500">
                                                {{ $records->firstItem() + $index }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap font-mono font-bold text-indigo-600 dark:text-indigo-400 text-xs">
                                                {{ $row->kode_tiket }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="font-bold text-gray-950 dark:text-white">{{ $row->nama_pemohon }}</div>
                                                <div class="text-[11px] text-gray-400">NIP: {{ $row->nip_pemohon ?? '-' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center rounded-md bg-blue-50 dark:bg-blue-950/40 px-2 py-0.5 text-[10px] font-semibold text-blue-700 dark:text-blue-300 ring-1 ring-inset ring-blue-600/20">
                                                    {{ $row->kategori->nama_kategori ?? '-' }}
                                                </span>
                                                <div class="text-[11px] text-indigo-500 dark:text-indigo-400 font-semibold mt-1">
                                                    {{ $row->bidang->nama_bidang ?? 'Umum' }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-xs font-semibold text-gray-700 dark:text-gray-300">
                                                {{ $row->staff->name ?? 'Belum Ditentukan' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400 max-w-xs truncate font-medium">
                                                <div class="font-semibold text-gray-900 dark:text-white truncate">{{ $row->judul }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center rounded-md px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider ring-1 ring-inset bg-blue-50 text-blue-700">
                                                    {{ str_replace('_', ' ', $row->status) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-gray-500 font-medium text-xs">
                                                {{ \Carbon\Carbon::parse($row->created_at)->format('d/m/Y H:i') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>

                    <div class="border-t border-gray-100 dark:border-gray-800 px-6 py-4 bg-gray-50/30 dark:bg-gray-900/20">
                        {{ $records->appends(request()->input())->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
