<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 dark:text-gray-100 leading-tight tracking-tight">
            {{ __('Pengaturan Pertanyaan Survei & Layanan SKM') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="questionSortManager({{ json_encode($questions) }})">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Toast Notification Floating -->
            <div x-show="toastMessage" x-transition 
                 class="fixed bottom-6 right-6 z-50 p-4 rounded-2xl bg-emerald-600 text-white font-bold text-sm shadow-2xl flex items-center gap-3 backdrop-blur-md">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
                <span x-text="toastMessage"></span>
            </div>

            <!-- SECTION 1: DAFTAR 16 LAYANAN SURVEI SKM -->
            <div class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl shadow-2xl sm:rounded-3xl border border-white/40 dark:border-gray-700/50 overflow-hidden">
                <div class="p-6 sm:p-8 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center flex-wrap gap-4">
                    <div>
                        <h3 class="text-xl font-extrabold text-gray-900 dark:text-white heading-font flex items-center gap-2">
                            <span>Daftar Layanan Survei Kepuasan Masyarakat (SKM)</span>
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            Kelola 16 jenis layanan publik kepegawaian yang disurvei. Setiap layanan memiliki rekap responden dan pengaturan pertanyaan masing-masing.
                        </p>
                    </div>
                    <span class="px-3.5 py-1.5 bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400 font-extrabold text-xs rounded-full border border-indigo-100 dark:border-indigo-900">
                        Total: {{ $services->count() }} Layanan
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                        <thead class="bg-gray-50/70 dark:bg-gray-800/60 text-xs uppercase tracking-wider text-gray-700 dark:text-gray-300 font-bold border-b border-gray-100 dark:border-gray-800">
                            <tr>
                                <th class="px-4 py-4 w-12 text-center">No</th>
                                <th class="px-6 py-4">Nama Survei</th>
                                <th class="px-6 py-4">Jenis Layanan</th>
                                <th class="px-6 py-4 text-center">Jumlah Responden</th>
                                <th class="px-6 py-4">Instansi</th>
                                <th class="px-6 py-4 text-center">Tahun</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @foreach($services as $index => $srv)
                            <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition">
                                <td class="px-4 py-4 text-center font-bold text-gray-400">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 font-bold text-gray-900 dark:text-white">
                                    {{ $srv->nama_survei }}
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-700 dark:text-gray-300">
                                    {{ $srv->jenis_layanan }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 rounded-full text-xs font-black {{ $srv->jumlah_responden > 0 ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400' }}">
                                        {{ $srv->jumlah_responden }} Responden
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500 dark:text-gray-400 max-w-xs truncate" title="{{ $srv->instansi }}">
                                    {{ $srv->instansi }}
                                </td>
                                <td class="px-6 py-4 text-center font-semibold text-gray-700 dark:text-gray-300">
                                    {{ $srv->tahun }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($srv->status === 'On Progress')
                                        <span class="px-3 py-1 bg-emerald-500/10 text-emerald-600 border border-emerald-500/20 rounded-full text-xs font-extrabold uppercase">
                                            On Progress
                                        </span>
                                    @else
                                        <span class="px-3 py-1 bg-amber-500/10 text-amber-600 border border-amber-500/20 rounded-full text-xs font-extrabold uppercase">
                                            Belum Ada Responden
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <!-- Filter Pertanyaan Layanan Ini -->
                                        <a href="{{ route('survey_admin.index', ['survey_service_id' => $srv->id]) }}" 
                                           class="px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-950 dark:hover:bg-indigo-900 text-indigo-600 dark:text-indigo-400 rounded-xl text-xs font-bold transition flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Kelola Pertanyaan
                                        </a>

                                        <!-- Toggle Status Aktif Service -->
                                        <form action="{{ route('survey_admin.services.toggle', $srv->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="p-1.5 rounded-xl text-xs font-semibold border transition {{ $srv->is_active ? 'text-rose-600 border-rose-200 hover:bg-rose-50' : 'text-emerald-600 border-emerald-200 hover:bg-emerald-50' }}" title="{{ $srv->is_active ? 'Nonaktifkan Layanan' : 'Aktifkan Layanan' }}">
                                                {{ $srv->is_active ? 'Nonaktif' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- SECTION 2: FORM TAMBAH PERTANYAAN SURVEI -->
            <div class="relative z-30 overflow-visible bg-white dark:bg-gray-900 shadow-2xl sm:rounded-3xl border border-gray-100 dark:border-gray-800 p-6 sm:p-8">
                <div class="mb-6 border-b border-gray-100 dark:border-gray-800 pb-4">
                    <h3 class="text-xl font-extrabold text-gray-900 dark:text-white heading-font">
                        Buat Pertanyaan Survei <span class="text-indigo-600 dark:text-indigo-400">& Format Jawaban</span>
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 font-medium">
                        Atur pertanyaan untuk layanan tertentu atau buat pertanyaan global yang berlaku untuk semua jenis layanan.
                    </p>
                </div>

                <form method="POST" action="{{ route('survey_admin.questions.store') }}" x-data="{ tipe: 'rating' }" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                        <!-- Layanan Target -->
                        <div class="md:col-span-12 space-y-1.5" x-data="{
                            openSrv: false,
                            selectedSrv: '{{ $serviceId ?: '' }}',
                            selectedSrvLabel: '{{ $serviceId ? ($services->find($serviceId)?->jenis_layanan ?? 'Semua Layanan (Pertanyaan Global / Umum)') : 'Semua Layanan (Pertanyaan Global / Umum)' }}'
                        }" :class="openSrv ? 'relative z-[100]' : 'relative z-30'">
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Target Layanan SKM <span class="text-rose-500">*</span></label>
                            <input type="hidden" name="survey_service_id" :value="selectedSrv">
                            <div class="relative">
                                <button type="button" @click="openSrv = !openSrv" @click.outside="openSrv = false"
                                        class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 sm:py-3 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                                    <span class="text-sm font-semibold truncate text-gray-900 dark:text-white" x-text="selectedSrvLabel"></span>
                                    <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="openSrv ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="openSrv"
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                     x-transition:leave="transition ease-in duration-150"
                                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                     x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                                     class="absolute z-[100] w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 max-h-60 overflow-y-auto space-y-0.5"
                                     style="display: none;">
                                    <div @click="selectedSrv = ''; selectedSrvLabel = 'Semua Layanan (Pertanyaan Global / Umum)'; openSrv = false;"
                                         class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                        <span>Semua Layanan (Pertanyaan Global / Umum)</span>
                                        <svg x-show="selectedSrv === ''" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    @foreach($services as $srv)
                                        <div @click="selectedSrv = '{{ $srv->id }}'; selectedSrvLabel = '{{ addslashes($srv->jenis_layanan) }} ({{ addslashes($srv->nama_survei) }})'; openSrv = false;"
                                             class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                            <span>{{ $srv->jenis_layanan }} ({{ $srv->nama_survei }})</span>
                                            <svg x-show="selectedSrv == '{{ $srv->id }}'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-1">
                                Jika memilih "Semua Layanan", pertanyaan ini akan muncul pada formulir survei semua jenis layanan.
                            </p>
                        </div>

                        <!-- Teks Pertanyaan -->
                        <div class="md:col-span-7 space-y-1.5 relative z-10">
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Teks Pertanyaan <span class="text-rose-500">*</span></label>
                            <input type="text" name="pertanyaan" required placeholder="Contoh: Bagaimana kesesuaian persyaratan pelayanan dengan jenis pelayanannya?" class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 sm:py-3 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm">
                        </div>

                        <!-- Tipe / Format Jawaban -->
                        <div class="md:col-span-5 space-y-1.5" x-data="{
                            openTipe: false,
                            tipeLabels: {
                                'rating': 'Rating Skala Bintang (1 - 5)',
                                'emoticons': 'Ikon Kepuasan (Sangat Tidak Puas s.d Sangat Puas)',
                                'choice': 'Pilihan Ganda (Opsi Custom)',
                                'boolean': 'Ya / Tidak',
                                'text': 'Teks Bebas / Esai'
                            }
                        }" :class="openTipe ? 'relative z-[100]' : 'relative z-20'">
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Format Jawaban <span class="text-rose-500">*</span></label>
                            <input type="hidden" name="tipe" :value="tipe" required>
                            <div class="relative">
                                <button type="button" @click="openTipe = !openTipe" @click.outside="openTipe = false"
                                        class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 sm:py-3 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                                    <span class="text-sm font-semibold truncate text-gray-900 dark:text-white" x-text="tipeLabels[tipe] || 'Pilih Format Jawaban'"></span>
                                    <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="openTipe ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="openTipe"
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                     x-transition:leave="transition ease-in duration-150"
                                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                     x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                                     class="absolute z-[100] w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 space-y-0.5"
                                     style="display: none;">
                                    <template x-for="(label, key) in tipeLabels" :key="key">
                                        <div @click="tipe = key; openTipe = false;"
                                             class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                            <span x-text="label"></span>
                                            <svg x-show="tipe === key" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Input for Choice Options -->
                    <div x-show="tipe === 'choice'" x-transition class="bg-indigo-50/50 dark:bg-indigo-950/30 p-5 rounded-2xl border border-indigo-100 dark:border-indigo-900/50 space-y-1.5 relative z-10">
                        <label class="block text-xs font-semibold text-indigo-900 dark:text-indigo-300 uppercase tracking-wider">
                            Opsi Pilihan Ganda (Pisahkan dengan koma) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="opsi_jawaban_raw" placeholder="Contoh: Sangat Sesuai, Sesuai, Kurang Sesuai, Tidak Sesuai" class="block w-full rounded-xl border border-indigo-200 dark:border-indigo-800 bg-white dark:bg-gray-900 px-4 py-2.5 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm">
                    </div>

                    <div class="flex justify-end relative z-10">
                        <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 bg-theme-primary text-white font-bold text-xs rounded-xl shadow-md hover:shadow-lg transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Tambah Pertanyaan</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- SECTION 3: DAFTAR PERTANYAAN SURVEI (Interactive Drag and Drop) -->
            <div class="relative z-10 bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl shadow-2xl sm:rounded-3xl border border-white/40 dark:border-gray-700/50 overflow-visible">
                <div class="p-6 sm:p-8 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center flex-wrap gap-4">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white heading-font flex items-center gap-2">
                            <span>Daftar Pertanyaan Survei</span>
                            <span class="text-xs bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400 px-3 py-1 rounded-full font-bold border border-indigo-100 dark:border-indigo-900">
                                ⇄ Drag & Drop Aktif
                            </span>
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            Tarik (drag) ikon <span class="font-bold text-indigo-600 dark:text-indigo-400">⋮⋮ Grip</span> untuk mengubah urutan posisi pertanyaan.
                        </p>
                    </div>

                    <!-- Filter Dropdown Layanan -->
                    <div class="flex items-center gap-3" x-data="{ 
                        openFilter: false,
                        activeFilterLabel: '{{ $serviceId === 'global' ? 'Pertanyaan Global (Semua Layanan)' : ($serviceId ? ($services->find($serviceId)?->jenis_layanan ?? 'Tampilkan Semua Pertanyaan') : 'Tampilkan Semua Pertanyaan') }}'
                    }" :class="openFilter ? 'relative z-[100]' : 'relative z-10'">
                        <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Filter Layanan:</label>
                        <div class="relative min-w-[220px]">
                            <button type="button" @click="openFilter = !openFilter" @click.outside="openFilter = false"
                                    class="w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl px-3.5 py-2 text-xs font-bold text-gray-800 dark:text-gray-200 shadow-sm hover:border-indigo-500 focus:outline-none transition flex items-center justify-between cursor-pointer">
                                <span class="truncate" x-text="activeFilterLabel"></span>
                                <svg class="w-3.5 h-3.5 text-gray-400 transition-transform duration-200 shrink-0 ml-1.5" :class="openFilter ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="openFilter"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                                 class="absolute right-0 z-[100] w-64 mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 max-h-60 overflow-y-auto space-y-0.5"
                                 style="display: none;">
                                <a href="{{ route('survey_admin.index') }}"
                                   class="px-3.5 py-2 rounded-xl text-xs font-semibold {{ !$serviceId ? 'bg-indigo-50/80 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400' : 'text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800' }} transition flex items-center justify-between">
                                    <span>Tampilkan Semua Pertanyaan</span>
                                    @if(!$serviceId)
                                        <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                    @endif
                                </a>
                                <a href="{{ route('survey_admin.index', ['survey_service_id' => 'global']) }}"
                                   class="px-3.5 py-2 rounded-xl text-xs font-semibold {{ $serviceId === 'global' ? 'bg-indigo-50/80 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400' : 'text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800' }} transition flex items-center justify-between">
                                    <span>Pertanyaan Global (Semua Layanan)</span>
                                    @if($serviceId === 'global')
                                        <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                    @endif
                                </a>
                                @foreach($services as $srv)
                                    <a href="{{ route('survey_admin.index', ['survey_service_id' => $srv->id]) }}"
                                       class="px-3.5 py-2 rounded-xl text-xs font-semibold {{ $serviceId == $srv->id ? 'bg-indigo-50/80 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400' : 'text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800' }} transition flex items-center justify-between">
                                        <span>{{ $srv->jenis_layanan }}</span>
                                        @if($serviceId == $srv->id)
                                            <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-b-3xl">
                    <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                        <thead class="bg-gray-50/70 dark:bg-gray-800/60 text-xs uppercase tracking-wider text-gray-700 dark:text-gray-300 font-bold border-b border-gray-100 dark:border-gray-800">
                            <tr>
                                <th class="px-4 py-4 w-12 text-center">Urutan</th>
                                <th class="px-6 py-4">Target Layanan</th>
                                <th class="px-6 py-4">Pertanyaan</th>
                                <th class="px-6 py-4 text-center">Format Jawaban</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            <template x-for="(q, index) in questions" :key="q.id">
                                <tr 
                                    draggable="true"
                                    @dragstart="onDragStart($event, index)"
                                    @dragover.prevent="onDragOver($event, index)"
                                    @drop="onDrop($event, index)"
                                    @dragend="onDragEnd"
                                    :class="{
                                        'bg-indigo-500/10 border-2 border-indigo-500 scale-[1.01]': draggedIndex === index,
                                        'hover:bg-gray-50/80 dark:hover:bg-gray-800/40': draggedIndex !== index
                                    }"
                                    class="transition-all duration-150 cursor-move group">
                                    
                                    <!-- Grip Icon & Drag Handle -->
                                    <td class="px-4 py-4 text-center font-bold text-gray-400">
                                        <div class="flex items-center justify-center gap-2">
                                            <span class="text-gray-300 dark:text-gray-600 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 text-lg cursor-grab active:cursor-grabbing font-black" title="Tarik untuk memindahkan">
                                                ⋮⋮
                                            </span>
                                            <span class="text-xs text-gray-500 dark:text-gray-400 font-extrabold" x-text="index + 1"></span>
                                        </div>
                                    </td>

                                    <!-- Target Layanan -->
                                    <td class="px-6 py-4">
                                        <template x-if="!q.survey_service_id">
                                            <span class="inline-flex items-center px-2.5 py-1 bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-lg text-xs font-bold border border-gray-200 dark:border-gray-700">
                                                Semua Layanan (Global)
                                            </span>
                                        </template>
                                        <template x-if="q.survey_service_id">
                                            <span class="inline-flex items-center px-2.5 py-1 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:blue-400 rounded-lg text-xs font-bold border border-blue-200 dark:border-blue-800" x-text="q.service ? q.service.jenis_layanan : 'Layanan Spesifik'">
                                            </span>
                                        </template>
                                    </td>

                                    <!-- Teks Pertanyaan -->
                                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white max-w-md">
                                        <span x-text="q.pertanyaan"></span>
                                        <template x-if="q.tipe === 'choice' && q.opsi_jawaban && q.opsi_jawaban.length > 0">
                                            <div class="mt-2 flex flex-wrap gap-1.5">
                                                <template x-for="op in q.opsi_jawaban" :key="op">
                                                    <span class="inline-block px-2.5 py-0.5 bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 rounded-md text-[11px] font-medium border border-gray-200 dark:border-gray-700" x-text="op"></span>
                                                </template>
                                            </div>
                                        </template>
                                    </td>

                                    <!-- Format Jawaban Badge -->
                                    <td class="px-6 py-4 text-center">
                                        <template x-if="q.tipe === 'rating'">
                                            <span class="inline-flex items-center px-3 py-1 bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 rounded-full text-xs font-bold border border-amber-200 dark:border-amber-800">
                                                Rating Bintang (1-5)
                                            </span>
                                        </template>
                                        <template x-if="q.tipe === 'emoticons'">
                                            <span class="inline-flex items-center px-3 py-1 bg-sky-50 dark:bg-sky-900/30 text-sky-700 dark:text-sky-400 rounded-full text-xs font-bold border border-sky-200 dark:border-sky-800">
                                                Ikon Kepuasan
                                            </span>
                                        </template>
                                        <template x-if="q.tipe === 'choice'">
                                            <span class="inline-flex items-center px-3 py-1 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full text-xs font-bold border border-indigo-200 dark:border-indigo-800">
                                                Pilihan Ganda
                                            </span>
                                        </template>
                                        <template x-if="q.tipe === 'boolean'">
                                            <span class="inline-flex items-center px-3 py-1 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 rounded-full text-xs font-bold border border-emerald-200 dark:border-emerald-800">
                                                Ya / Tidak
                                            </span>
                                        </template>
                                        <template x-if="q.tipe === 'text'">
                                            <span class="inline-flex items-center px-3 py-1 bg-purple-50 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 rounded-full text-xs font-bold border border-purple-200 dark:border-purple-800">
                                                Teks Esai
                                            </span>
                                        </template>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-6 py-4 text-center">
                                        <span :class="q.is_active ? 'bg-emerald-500/10 text-emerald-600 border-emerald-500/20' : 'bg-rose-500/10 text-rose-600 border-rose-500/20'" class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider border" x-text="q.is_active ? 'Aktif' : 'Nonaktif'"></span>
                                    </td>

                                    <!-- Aksi -->
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end items-center gap-2">
                                            <!-- Edit -->
                                            <button 
                                                @click="editingQuestion = {
                                                    id: q.id,
                                                    pertanyaan: q.pertanyaan,
                                                    tipe: q.tipe,
                                                    survey_service_id: q.survey_service_id || '',
                                                    opsi_jawaban_raw: Array.isArray(q.opsi_jawaban) ? q.opsi_jawaban.join(', ') : ''
                                                }"
                                                class="p-2 text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-200 hover:bg-indigo-50 dark:hover:bg-indigo-950 rounded-xl transition" title="Edit Pertanyaan">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </button>

                                            <!-- Toggle Status -->
                                            <form :action="'/admin/survey/questions/' + q.id + '/toggle'" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" :class="q.is_active ? 'text-amber-600 hover:bg-amber-50 dark:text-amber-400 dark:hover:bg-amber-950' : 'text-emerald-600 hover:bg-emerald-50 dark:text-emerald-400 dark:hover:bg-emerald-950'" class="p-2 rounded-xl transition cursor-pointer" :title="q.is_active ? 'Nonaktifkan' : 'Aktifkan'">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                                    </svg>
                                                </button>
                                            </form>

                                            <!-- Hapus -->
                                            <form :action="'/admin/survey/questions/' + q.id" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pertanyaan survei ini?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 text-rose-600 hover:text-rose-900 dark:text-rose-400 dark:hover:text-rose-200 hover:bg-rose-50 dark:hover:bg-rose-950 rounded-xl transition cursor-pointer" title="Hapus Pertanyaan">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            </template>

                            <template x-if="questions.length === 0">
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                        Belum ada pertanyaan survei yang dibuat untuk filter ini.
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- MODAL EDIT PERTANYAAN -->
            <template x-if="editingQuestion">
                <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-950/50 backdrop-blur-sm">
                    <div class="bg-white dark:bg-gray-900 rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl border border-gray-200 dark:border-gray-800 space-y-6 overflow-visible" @click.away="editingQuestion = null">
                        <div class="flex justify-between items-center border-b border-gray-100 dark:border-gray-800 pb-4">
                            <h4 class="text-lg font-bold text-gray-900 dark:text-white heading-font">Edit Pertanyaan Survei</h4>
                            <button @click="editingQuestion = null" class="text-gray-400 hover:text-gray-600">&times;</button>
                        </div>

                        <form :action="'/admin/survey/questions/' + editingQuestion.id" method="POST" class="space-y-4">
                            @csrf
                            @method('PUT')

                            <!-- Modal Edit: Target Layanan (Custom Floating Popover) -->
                            <div class="space-y-1.5" x-data="{ openEditSrv: false }" :class="openEditSrv ? 'relative z-[100]' : 'relative z-20'">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Target Layanan SKM</label>
                                <div class="relative">
                                    <button type="button" @click="openEditSrv = !openEditSrv" @click.outside="openEditSrv = false"
                                            class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 sm:py-3 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                                        <span class="text-sm font-semibold truncate text-gray-900 dark:text-white" x-text="!editingQuestion.survey_service_id ? 'Semua Layanan (Global)' : ({{ json_encode($services->pluck('jenis_layanan', 'id')) }}[editingQuestion.survey_service_id] || 'Semua Layanan (Global)')"></span>
                                        <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="openEditSrv ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                    <div x-show="openEditSrv"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                         x-transition:leave="transition ease-in duration-150"
                                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                         x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                                         class="absolute z-[100] w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 max-h-60 overflow-y-auto space-y-0.5"
                                         style="display: none;">
                                        <div @click="editingQuestion.survey_service_id = ''; openEditSrv = false;"
                                             class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                            <span>Semua Layanan (Global)</span>
                                            <svg x-show="!editingQuestion.survey_service_id" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                        @foreach($services as $srv)
                                            <div @click="editingQuestion.survey_service_id = '{{ $srv->id }}'; openEditSrv = false;"
                                                 class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                                <span>{{ $srv->jenis_layanan }}</span>
                                                <svg x-show="editingQuestion.survey_service_id == '{{ $srv->id }}'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Teks Pertanyaan</label>
                                <input type="text" name="pertanyaan" x-model="editingQuestion.pertanyaan" required class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 sm:py-3 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm">
                            </div>

                            <!-- Modal Edit: Format Jawaban (Custom Floating Popover) -->
                            <div class="space-y-1.5" x-data="{ 
                                openEditTipe: false,
                                editTipeLabels: {
                                    'rating': 'Rating Skala Bintang (1 - 5)',
                                    'emoticons': 'Ikon Kepuasan (Sangat Tidak Puas s.d Sangat Puas)',
                                    'choice': 'Pilihan Ganda (Opsi Custom)',
                                    'boolean': 'Ya / Tidak',
                                    'text': 'Teks Bebas / Esai'
                                }
                            }" :class="openEditTipe ? 'relative z-[100]' : 'relative z-10'">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Format Jawaban</label>
                                <div class="relative">
                                    <button type="button" @click="openEditTipe = !openEditTipe" @click.outside="openEditTipe = false"
                                            class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 sm:py-3 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                                        <span class="text-sm font-semibold truncate text-gray-900 dark:text-white" x-text="editTipeLabels[editingQuestion.tipe] || 'Pilih Format Jawaban'"></span>
                                        <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="openEditTipe ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                    <div x-show="openEditTipe"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                         x-transition:leave="transition ease-in duration-150"
                                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                         x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                                         class="absolute z-[100] w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 space-y-0.5"
                                         style="display: none;">
                                        <template x-for="(label, key) in editTipeLabels" :key="key">
                                            <div @click="editingQuestion.tipe = key; openEditTipe = false;"
                                                 class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                                <span x-text="label"></span>
                                                <svg x-show="editingQuestion.tipe === key" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <div x-show="editingQuestion.tipe === 'choice'" class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Opsi Pilihan (Pisahkan Koma)</label>
                                <input type="text" name="opsi_jawaban_raw" x-model="editingQuestion.opsi_jawaban_raw" placeholder="Sangat Baik, Baik, Kurang Baik" class="block w-full rounded-xl border border-indigo-200 dark:border-indigo-800 bg-white dark:bg-gray-900 px-4 py-2.5 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm">
                            </div>

                            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                                <button type="button" @click="editingQuestion = null" class="px-5 py-2.5 bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-xl text-xs font-bold hover:bg-gray-200 transition">Batal</button>
                                <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 bg-theme-primary text-white rounded-xl text-xs font-bold shadow-md transition cursor-pointer">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>

        </div>
    </div>

    @push('scripts')
    <script>
        function questionSortManager(initialQuestions) {
            return {
                questions: initialQuestions || [],
                editingQuestion: null,
                draggedIndex: null,
                toastMessage: null,

                onDragStart(event, index) {
                    this.draggedIndex = index;
                    event.dataTransfer.effectAllowed = 'move';
                    event.dataTransfer.setData('text/plain', index);
                },

                onDragOver(event, index) {
                    event.preventDefault();
                },

                onDrop(event, targetIndex) {
                    event.preventDefault();
                    if (this.draggedIndex === null || this.draggedIndex === targetIndex) return;

                    // Swap / Move item in array
                    const itemToMove = this.questions.splice(this.draggedIndex, 1)[0];
                    this.questions.splice(targetIndex, 0, itemToMove);

                    // Re-assign order numbers
                    const ordersPayload = this.questions.map((q, idx) => ({
                        id: q.id,
                        urutan: idx + 1
                    }));

                    this.draggedIndex = null;
                    this.saveOrder(ordersPayload);
                },

                onDragEnd() {
                    this.draggedIndex = null;
                },

                async saveOrder(ordersPayload) {
                    try {
                        const response = await fetch("{{ route('survey_admin.questions.reorder') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({ orders: ordersPayload })
                        });

                        const data = await response.json();
                        if (data.success) {
                            this.showToast('Urutan pertanyaan berhasil disimpan!');
                        }
                    } catch (error) {
                        console.error('Gagal menyimpan urutan:', error);
                    }
                },

                showToast(msg) {
                    this.toastMessage = msg;
                    setTimeout(() => {
                        this.toastMessage = null;
                    }, 3000);
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
