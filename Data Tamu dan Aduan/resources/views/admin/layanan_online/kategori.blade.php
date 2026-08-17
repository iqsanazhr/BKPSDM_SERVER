<x-app-layout>
    <x-slot name="header">
        {{ __('Kelola Masalah (Master Data Kategori Layanan)') }}
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl rounded-3xl border border-gray-100 dark:border-gray-700/50 shadow-sm overflow-hidden mb-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 px-6 py-5">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 border {{ $showKonsultasiStats ? 'bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400 border-indigo-100 dark:border-indigo-800' : 'bg-emerald-50 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 border-emerald-100 dark:border-emerald-800' }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-gray-900 dark:text-white">Tampilan Statistik Web Layanan Online</h4>
                            <p class="text-xs text-gray-500 mt-0.5">
                                @if($showKonsultasiStats)
                                    Saat ini menampilkan <span class="font-bold text-indigo-600">Statistik Konsultasi</span> (Total Konsultasi, Selesai, Proses).
                                @else
                                    Saat ini menampilkan <span class="font-bold text-emerald-600">Statistik Institusi</span> (Total Bidang, Layanan Online, Staff Layanan).
                                @endif
                            </p>
                        </div>
                    </div>
                    <form action="{{ route('admin.layanan-online.toggle_stats') }}" method="POST" class="shrink-0">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold shadow-sm transition {{ $showKonsultasiStats ? 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100' : 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-700 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-800 hover:bg-indigo-100' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" /></svg>
                            Ganti Mode Statistik
                        </button>
                    </form>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl overflow-hidden border border-gray-100 dark:border-gray-700">
                
                <!-- Card Header dengan Tombol Tambah Kategori -->
                <div class="p-4 sm:px-6 border-b border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-gray-50/50 dark:bg-gray-800/50">
                    <div>
                        <h3 class="font-bold text-base text-gray-900 dark:text-white">Daftar Topik Masalah Layanan</h3>
                        <p class="text-xs text-gray-500">Kelola master topik masalah untuk Buku Tamu & Layanan Online beserta pemetaan otomatis ke bidang/staf penanggung jawab.</p>
                    </div>
                    <button type="button" onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs rounded-xl transition shadow-sm flex items-center justify-center gap-1.5 shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Tambah Kategori Baru</span>
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-700/50 text-gray-500 font-bold border-b border-gray-100 dark:border-gray-700 uppercase text-[11px] tracking-wider">
                                <th class="p-4">No</th>
                                <th class="p-4">Nama Kategori Masalah</th>
                                <th class="p-4">Deskripsi</th>
                                <th class="p-4">Bidang Tujuan</th>
                                <th class="p-4">Default Staff Penanggung Jawab</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach($kategoriList as $index => $kat)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/50">
                                    <td class="p-4 font-semibold text-gray-500">{{ $index + 1 }}</td>
                                    <td class="p-4 font-bold text-gray-900 dark:text-white">{{ $kat->nama_kategori }}</td>
                                    <td class="p-4 text-gray-600 dark:text-gray-300 max-w-xs text-xs">{{ $kat->deskripsi ?? '-' }}</td>
                                    <td class="p-4">
                                        <span class="px-2.5 py-1 bg-blue-50 text-blue-700 font-medium text-xs rounded-md border border-blue-100">
                                            {{ $kat->bidang->nama_bidang ?? 'Umum' }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-gray-700 dark:text-gray-300 font-medium text-xs">
                                        {{ $kat->defaultStaff->name ?? 'Belum Ditentukan' }}
                                    </td>
                                    <td class="p-4">
                                        <form action="{{ route('admin.layanan-online.kategori.toggle', $kat->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-3 py-1 rounded-full text-xs font-semibold {{ $kat->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $kat->is_active ? 'Aktif' : 'Non-Aktif' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="p-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <button type="button" onclick='openModalEdit(@json($kat))' class="px-2.5 py-1 bg-amber-50 hover:bg-amber-100 text-amber-700 font-bold text-xs rounded-lg border border-amber-200 transition">
                                                Edit
                                            </button>
                                            <form action="{{ route('admin.layanan-online.kategori.destroy', $kat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1 bg-red-50 hover:bg-red-100 text-red-700 font-bold text-xs rounded-lg border border-red-200 transition">
                                                    Hapus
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

        </div>
    </div>

    <!-- Modal Tambah Kategori -->
    <div id="modalTambah" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-50 flex items-center justify-center hidden">
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 w-full max-w-md shadow-2xl border border-gray-100 dark:border-gray-700 space-y-4">
            <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <h3 class="font-bold text-base text-gray-900 dark:text-white">Tambah Kategori Layanan Baru</h3>
                <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">✕</button>
            </div>
            <form action="{{ route('admin.layanan-online.kategori.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Nama Kategori Masalah <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_kategori" required placeholder="Contoh: Permohonan Cuti ASN" class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 sm:py-3 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm">
                </div>
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Deskripsi Ringkas</label>
                    <textarea name="deskripsi" rows="3" placeholder="Penjelasan singkat mengenai kategori..." class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 sm:py-3 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm"></textarea>
                </div>
                
                <!-- Bidang Tujuan Penanganan (Custom Floating Popover Dropdown) -->
                <div class="space-y-1.5" x-data="{
                    openBidang: false,
                    selectedBidang: '',
                    selectedBidangLabel: '-- Pilih Bidang Tujuan --'
                }">
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Bidang Tujuan Penanganan</label>
                    <input type="hidden" name="bidang_id" :value="selectedBidang">
                    <div class="relative">
                        <button type="button" @click="openBidang = !openBidang" @click.outside="openBidang = false"
                                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 sm:py-3 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                            <span class="text-sm font-semibold truncate text-gray-900 dark:text-white" x-text="selectedBidangLabel"></span>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="openBidang ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="openBidang"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                             class="absolute z-50 w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 max-h-60 overflow-y-auto space-y-0.5"
                             style="display: none;">
                            <div @click="selectedBidang = ''; selectedBidangLabel = '-- Pilih Bidang Tujuan --'; openBidang = false;"
                                 class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 transition flex items-center justify-between cursor-pointer">
                                <span>-- Pilih Bidang Tujuan --</span>
                                <svg x-show="selectedBidang === ''" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            @foreach($bidangList as $b)
                                <div @click="selectedBidang = '{{ $b->id }}'; selectedBidangLabel = '{{ addslashes($b->nama_bidang) }}'; openBidang = false;"
                                     class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                    <span>{{ $b->nama_bidang }}</span>
                                    <svg x-show="selectedBidang == '{{ $b->id }}'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Default Staf Penanggung Jawab (Custom Floating Popover Dropdown) -->
                <div class="space-y-1.5" x-data="{
                    openStaff: false,
                    selectedStaff: '',
                    selectedStaffLabel: '-- Pilih Staf --'
                }">
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Default Staf Penanggung Jawab</label>
                    <input type="hidden" name="default_staff_id" :value="selectedStaff">
                    <div class="relative">
                        <button type="button" @click="openStaff = !openStaff" @click.outside="openStaff = false"
                                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 sm:py-3 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                            <span class="text-sm font-semibold truncate text-gray-900 dark:text-white" x-text="selectedStaffLabel"></span>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="openStaff ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="openStaff"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                             class="absolute z-50 w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 max-h-60 overflow-y-auto space-y-0.5"
                             style="display: none;">
                            <div @click="selectedStaff = ''; selectedStaffLabel = '-- Pilih Staf --'; openStaff = false;"
                                 class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 transition flex items-center justify-between cursor-pointer">
                                <span>-- Pilih Staf --</span>
                                <svg x-show="selectedStaff === ''" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            @foreach($staffList as $staf)
                                <div @click="selectedStaff = '{{ $staf->id }}'; selectedStaffLabel = '{{ addslashes($staf->name) }} ({{ addslashes($staf->bidang->nama_bidang ?? 'Umum') }})'; openStaff = false;"
                                     class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                    <span>{{ $staf->name }} ({{ $staf->bidang->nama_bidang ?? 'Umum' }})</span>
                                    <svg x-show="selectedStaff == '{{ $staf->id }}'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-gray-100 dark:border-gray-700">
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-bold rounded-xl hover:bg-gray-200 transition">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-md transition">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Kategori (Custom Floating Popover Dropdowns) -->
    <div id="modalEdit" 
         x-data="{
             isOpen: false,
             actionUrl: '',
             namaKategori: '',
             deskripsi: '',
             bidangId: '',
             bidangLabel: '-- Pilih Bidang Tujuan --',
             openBidang: false,
             staffId: '',
             staffLabel: '-- Pilih Staf --',
             openStaff: false,
             bidangMap: {{ json_encode($bidangList->pluck('nama_bidang', 'id')) }},
             staffMap: {{ json_encode($staffList->mapWithKeys(fn($s) => [$s->id => $s->name . ' (' . ($s->bidang->nama_bidang ?? 'Umum') . ')'])) }},
             initEdit(data) {
                 this.actionUrl = '{{ route('admin.layanan-online.kategori.update', ':id') }}'.replace(':id', data.id);
                 this.namaKategori = data.nama_kategori || '';
                 this.deskripsi = data.deskripsi || '';
                 this.bidangId = data.bidang_id || '';
                 this.bidangLabel = (data.bidang_id && this.bidangMap[data.bidang_id]) ? this.bidangMap[data.bidang_id] : '-- Pilih Bidang Tujuan --';
                 this.staffId = data.default_staff_id || '';
                 this.staffLabel = (data.default_staff_id && this.staffMap[data.default_staff_id]) ? this.staffMap[data.default_staff_id] : '-- Pilih Staf --';
                 this.isOpen = true;
             }
         }"
         @open-edit-kategori.window="initEdit($event.detail)"
         x-show="isOpen"
         x-cloak
         class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4"
         style="display: none;">
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 w-full max-w-md shadow-2xl border border-gray-100 dark:border-gray-700 space-y-4" @click.outside="isOpen = false">
            <div class="flex justify-between items-center border-b border-gray-100 dark:border-gray-700 pb-3">
                <h3 class="font-bold text-base text-gray-900 dark:text-white">Edit Kategori Layanan</h3>
                <button type="button" @click="isOpen = false" class="text-gray-400 hover:text-gray-600">✕</button>
            </div>
            <form :action="actionUrl" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Nama Kategori Masalah <span class="text-rose-500">*</span></label>
                    <input type="text" id="edit_nama_kategori" name="nama_kategori" x-model="namaKategori" required class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 sm:py-3 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm">
                </div>
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Deskripsi Ringkas</label>
                    <textarea id="edit_deskripsi" name="deskripsi" x-model="deskripsi" rows="3" class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 sm:py-3 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm"></textarea>
                </div>
                
                <!-- Edit Bidang Tujuan Penanganan (Custom Floating Popover Dropdown) -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Bidang Tujuan Penanganan</label>
                    <input type="hidden" name="bidang_id" :value="bidangId">
                    <div class="relative">
                        <button type="button" @click="openBidang = !openBidang" @click.outside="openBidang = false"
                                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 sm:py-3 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                            <span class="text-sm font-semibold truncate text-gray-900 dark:text-white" x-text="bidangLabel"></span>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="openBidang ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="openBidang"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                             class="absolute z-50 w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 max-h-60 overflow-y-auto space-y-0.5"
                             style="display: none;">
                            <div @click="bidangId = ''; bidangLabel = '-- Pilih Bidang Tujuan --'; openBidang = false;"
                                 class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 transition flex items-center justify-between cursor-pointer">
                                <span>-- Pilih Bidang Tujuan --</span>
                                <svg x-show="bidangId === ''" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            @foreach($bidangList as $b)
                                <div @click="bidangId = '{{ $b->id }}'; bidangLabel = '{{ addslashes($b->nama_bidang) }}'; openBidang = false;"
                                     class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                    <span>{{ $b->nama_bidang }}</span>
                                    <svg x-show="bidangId == '{{ $b->id }}'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Edit Default Staf Penanggung Jawab (Custom Floating Popover Dropdown) -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Default Staf Penanggung Jawab</label>
                    <input type="hidden" name="default_staff_id" :value="staffId">
                    <div class="relative">
                        <button type="button" @click="openStaff = !openStaff" @click.outside="openStaff = false"
                                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 sm:py-3 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                            <span class="text-sm font-semibold truncate text-gray-900 dark:text-white" x-text="staffLabel"></span>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="openStaff ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="openStaff"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                             class="absolute z-50 w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 max-h-60 overflow-y-auto space-y-0.5"
                             style="display: none;">
                            <div @click="staffId = ''; staffLabel = '-- Pilih Staf --'; openStaff = false;"
                                 class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 transition flex items-center justify-between cursor-pointer">
                                <span>-- Pilih Staf --</span>
                                <svg x-show="staffId === ''" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            @foreach($staffList as $staf)
                                <div @click="staffId = '{{ $staf->id }}'; staffLabel = '{{ addslashes($staf->name) }} ({{ addslashes($staf->bidang->nama_bidang ?? 'Umum') }})'; openStaff = false;"
                                     class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                    <span>{{ $staf->name }} ({{ $staf->bidang->nama_bidang ?? 'Umum' }})</span>
                                    <svg x-show="staffId == '{{ $staf->id }}'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-gray-100 dark:border-gray-700">
                    <button type="button" @click="isOpen = false" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-bold rounded-xl hover:bg-gray-200 transition">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl shadow-md transition">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModalEdit(data) {
            window.dispatchEvent(new CustomEvent('open-edit-kategori', {
                detail: data
            }));
        }

        function closeModalEdit() {
            document.getElementById('modalEdit').classList.add('hidden');
        }
    </script>
</x-app-layout>
