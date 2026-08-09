<x-app-layout>
    <x-slot name="header">
        {{ __('Buat Pengaduan Baru') }}
    </x-slot>

    <div class="max-w-xl mx-auto space-y-6">
        <!-- Form Card Container -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">
            <div class="border-b border-gray-100 dark:border-gray-800/80 px-6 py-5 bg-gray-50/50 dark:bg-gray-900/50">
                <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font">Informasi Pengaduan</h3>
                <p class="text-xs text-gray-500 mt-1">Lengkapi identitas pelapor dan lampirkan bukti pendukung</p>
            </div>

            <div class="p-6 sm:p-8" x-data="asnSearch()">
                <!-- NIP Search Bar -->
                <div class="mb-8 p-5 bg-indigo-50/50 dark:bg-indigo-900/10 border border-indigo-100 dark:border-indigo-800/30 rounded-xl relative">
                    <label for="search_nip" class="block text-xs font-semibold text-indigo-900 dark:text-indigo-300 uppercase tracking-wider mb-2">Cari NIP ASN (Opsional)</label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="h-4.5 w-4.5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.637 10.637z" />
                            </svg>
                        </div>
                        <input id="search_nip" type="text" x-model="query" @input.debounce.500ms="search()" autocomplete="off" placeholder="Ketik NIP..." class="block w-full rounded-lg border border-indigo-200 dark:border-indigo-700/50 bg-white dark:bg-gray-950 py-2.5 pl-10 pr-10 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm">
                        
                        <!-- Loading Spinner -->
                        <div x-show="isLoading" class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <svg class="animate-spin h-4.5 w-4.5 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Dropdown Results -->
                    <div x-show="isOpen" @click.outside="isOpen = false" class="absolute z-10 mt-1 w-full rounded-lg bg-white dark:bg-gray-800 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none overflow-hidden" style="display: none;">
                        <ul class="max-h-60 overflow-auto py-1 text-sm leading-6">
                            <template x-for="asn in results" :key="asn.nip">
                                <li @click="selectAsn(asn)" class="cursor-pointer px-4 py-2 text-gray-900 dark:text-gray-100 hover:bg-indigo-50 dark:hover:bg-indigo-900/50 transition">
                                    <div class="font-bold text-indigo-600 dark:text-indigo-400 text-xs font-mono" x-text="asn.nip"></div>
                                    <div class="font-semibold text-sm" x-text="asn.nama"></div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5" x-text="asn.instansi_opd"></div>
                                </li>
                            </template>
                            <li x-show="results.length === 0 && !isLoading && query.length >= 3" class="px-4 py-3 text-sm text-gray-500">
                                NIP tidak ditemukan.
                            </li>
                        </ul>
                    </div>
                    <p class="text-[11px] text-indigo-600/70 dark:text-indigo-400/70 font-medium mt-2">Ketik minimal 3 digit NIP. Data nama dan instansi akan terisi otomatis.</p>
                </div>

                <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Pelapor Nama -->
                    <div class="space-y-1.5">
                        <label for="pelapor_nama" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Nama ASN <span class="text-rose-500">*</span></label>
                        <input id="pelapor_nama" name="pelapor_nama" type="text" x-model="pelapor_nama" required class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm">
                        @if($errors->has('pelapor_nama'))
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('pelapor_nama') }}</p>
                        @endif
                    </div>

                    <!-- Pelapor Instansi -->
                    <div class="space-y-1.5">
                        <label for="pelapor_instansi" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Instansi / OPD (Opsional)</label>
                        <input id="pelapor_instansi" name="pelapor_instansi" type="text" x-model="pelapor_instansi" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm">
                        <p class="text-[11px] text-gray-500 mt-1">💡 Anda dapat mengedit nama instansi secara manual jika ASN tersebut sudah dimutasi atau ada perubahan.</p>
                        @if($errors->has('pelapor_instansi'))
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('pelapor_instansi') }}</p>
                        @endif
                    </div>

                    <!-- Pelapor Kontak -->
                    <div class="space-y-1.5">
                        <label for="pelapor_kontak" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Nomor Kontak (HP / WA / Email) <span class="text-rose-500">*</span></label>
                        <input id="pelapor_kontak" name="pelapor_kontak" type="text" x-model="pelapor_kontak" required placeholder="Misal: 08123456789 atau email@domain.com" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm">
                        @if($errors->has('pelapor_kontak'))
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('pelapor_kontak') }}</p>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6" x-data="pegawaiSelector()">
                        <!-- Kategori Pengaduan -->
                        <div class="space-y-1.5">
                            <label for="kategori_id" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Kategori Pengaduan <span class="text-rose-500">*</span></label>
                            <select id="kategori_id" name="kategori_id" class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-sm font-semibold text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm cursor-pointer" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                                @endforeach
                                <option value="lainnya">📌 Lainnya / Kategori Lainnya</option>
                            </select>
                            @if($errors->has('kategori_id'))
                                <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('kategori_id') }}</p>
                            @endif
                        </div>

                        <!-- Bidang Tujuan -->
                        <div class="space-y-1.5">
                            <label for="bidang_tujuan_id" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Bidang Tujuan <span class="text-rose-500">*</span></label>
                            <select id="bidang_tujuan_id" name="bidang_tujuan_id" x-model="bidangId" @change="fetchPegawais" class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-sm font-semibold text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm cursor-pointer" required>
                                <option value="">-- Pilih Bidang --</option>
                                <option value="disposisi" class="font-bold text-indigo-600 dark:text-indigo-400">❓ Belum Jelas (Butuh Disposisi Pimpinan)</option>
                                @foreach($bidangs as $bidang)
                                    <option value="{{ $bidang->id }}">{{ $bidang->nama_bidang }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('bidang_tujuan_id'))
                                <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('bidang_tujuan_id') }}</p>
                            @endif
                        </div>

                        <!-- Pegawai Tujuan -->
                        <div class="space-y-1.5 sm:col-span-2" x-show="bidangId !== 'disposisi'">
                            <label for="pegawai_id" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Tugaskan ke Pegawai <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <select id="pegawai_id" name="pegawai_id" :disabled="pegawais.length === 0 || isLoading || bidangId === 'disposisi'" :required="bidangId !== 'disposisi'" class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-sm font-semibold text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm cursor-pointer disabled:opacity-50 disabled:bg-gray-100 dark:disabled:bg-gray-800">
                                    <option value="">-- Pilih Pegawai --</option>
                                    <template x-for="pegawai in pegawais" :key="pegawai.id">
                                        <option :value="pegawai.id" x-text="pegawai.nama + (pegawai.jabatan ? ' (' + pegawai.jabatan + ')' : '')"></option>
                                    </template>
                                </select>
                                <div x-show="isLoading" class="absolute inset-y-0 right-8 flex items-center">
                                    <svg class="animate-spin h-4 w-4 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-[11px] text-gray-500 mt-1">Pilih pegawai yang spesifik untuk mengecek bentrok jadwal.</p>
                            @if($errors->has('pegawai_id'))
                                <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('pegawai_id') }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Jadwal Pertemuan -->
                    <div class="space-y-1.5">
                        <label for="waktu_pertemuan" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Jadwal Kedatangan / Konsultasi <span class="text-rose-500">*</span></label>
                        <input id="waktu_pertemuan" name="waktu_pertemuan" type="text" required x-init="flatpickr($el, { enableTime: true, time_24hr: true, dateFormat: 'Y-m-d H:i', altInput: true, altFormat: 'l, j F Y H:i', minDate: 'today', defaultDate: $el.value || new Date() })" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm bg-white dark:bg-gray-900">
                        <p class="text-[11px] text-gray-500 mt-1" x-text="bidangId === 'disposisi' ? 'Jadwal ini akan diverifikasi oleh Pimpinan saat disposisi.' : 'Jadwal ini akan otomatis dimasukkan ke dalam daftar Janji Temu yang Disetujui.'"></p>
                        @if($errors->has('waktu_pertemuan'))
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('waktu_pertemuan') }}</p>
                        @endif
                    </div>

                    <!-- Rincian Aduan -->
                    <div class="space-y-1.5">
                        <label for="isi_aduan" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Rincian Aduan / Permasalahan <span class="text-rose-500">*</span></label>
                        <textarea id="isi_aduan" name="isi_aduan" rows="5" required placeholder="Jelaskan secara rinci aduan Anda..." class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:outline-none transition shadow-sm">{{ old('isi_aduan') }}</textarea>
                        @if($errors->has('isi_aduan'))
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('isi_aduan') }}</p>
                        @endif
                    </div>

                    <!-- Lampiran berkas -->
                    <div class="space-y-1.5">
                        <label for="lampiran" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Unggah Dokumen Lampiran Pendukung (Bisa multi-select)</label>
                        <div class="flex items-center justify-center w-full">
                            <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 dark:border-gray-700 rounded-xl cursor-pointer bg-gray-50/50 dark:bg-gray-900 hover:bg-gray-100/50 dark:hover:bg-gray-800/50 transition">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-8 h-8 mb-3 text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2l2 2"/>
                                    </svg>
                                    <p class="mb-1 text-xs text-gray-500 dark:text-gray-400"><span class="font-bold">Klik untuk mengunggah berkas</span> atau seret & lepas</p>
                                    <p class="text-[11px] text-gray-400 mt-0.5">JPG, PNG, PDF, DOCX, XLSX (Max. 5MB per file)</p>
                                </div>
                                <input id="lampiran" name="lampiran[]" type="file" multiple class="hidden" />
                            </label>
                        </div>
                        @if($errors->has('lampiran.*'))
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('lampiran.*') }}</p>
                        @endif
                    </div>

                    <!-- Actions buttons -->
                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100 dark:border-gray-800">
                        <a href="{{ route('pengaduan.index') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-xs font-semibold text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition">
                            Kirim Pengaduan
                        </button>
                    </div>
                </form>
            </div>
            <script>
                function asnSearch() {
                    return {
                        query: '',
                        results: [],
                        isLoading: false,
                        isOpen: false,
                        pelapor_nama: '{{ old('pelapor_nama') }}',
                        pelapor_instansi: '{{ old('pelapor_instansi') }}',
                        pelapor_kontak: '{{ old('pelapor_kontak') }}',
                        
                        search() {
                            if (this.query.length < 3) {
                                this.results = [];
                                this.isOpen = false;
                                return;
                            }
                            this.isLoading = true;
                            fetch(`/api/asn/search?q=${this.query}`)
                                .then(res => res.json())
                                .then(data => {
                                    this.results = data;
                                    this.isOpen = data.length > 0;
                                    this.isLoading = false;
                                })
                                .catch(err => {
                                    this.isLoading = false;
                                });
                        },
                        
                        selectAsn(asn) {
                            this.pelapor_nama = asn.nama;
                            this.pelapor_instansi = asn.instansi_opd;
                            this.pelapor_kontak = asn.no_hp;
                            this.query = asn.nip;
                            this.isOpen = false;
                        }
                    }
                }

                function pegawaiSelector() {
                    return {
                        bidangId: '{{ old('bidang_tujuan_id') }}',
                        pegawais: [],
                        isLoading: false,

                        init() {
                            if (this.bidangId) {
                                this.fetchPegawais();
                            }
                        },

                        fetchPegawais() {
                            if (!this.bidangId) {
                                this.pegawais = [];
                                return;
                            }
                            
                            this.isLoading = true;
                            fetch(`/api/bidang/${this.bidangId}/pegawai`)
                                .then(res => res.json())
                                .then(data => {
                                    this.pegawais = data;
                                    this.isLoading = false;
                                })
                                .catch(err => {
                                    console.error('Error fetching pegawais:', err);
                                    this.pegawais = [];
                                    this.isLoading = false;
                                });
                        }
                    }
                }
            </script>
        </div>
    </div>
</x-app-layout>
