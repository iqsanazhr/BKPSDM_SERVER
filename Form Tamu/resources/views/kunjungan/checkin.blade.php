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
                    <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font">Data Tamu Terdaftar</h3>
                    <p class="text-xs text-gray-500 mt-1">Wajib menggunakan data tamu yang sudah terdaftar di database</p>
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
                        <!-- Mode Selector -->
                        <div class="mb-6 flex p-1 bg-gray-100/80 dark:bg-gray-800/80 rounded-lg">
                            <button type="button" @click="setMode('terdaftar')" :class="inputMode === 'terdaftar' ? 'bg-white dark:bg-gray-700 shadow text-gray-900 dark:text-white' : 'text-gray-500 hover:text-gray-700 dark:hover:text-gray-300'" class="flex-1 py-1.5 text-xs font-semibold rounded-md transition">Tamu Terdaftar (Database)</button>
                            <button type="button" @click="setMode('umum')" :class="inputMode === 'umum' ? 'bg-white dark:bg-gray-700 shadow text-gray-900 dark:text-white' : 'text-gray-500 hover:text-gray-700 dark:hover:text-gray-300'" class="flex-1 py-1.5 text-xs font-semibold rounded-md transition">Tamu Baru (Umum)</button>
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

                        <!-- Block Baru ASN dihapus sesuai permintaan -->

                        <!-- Form Isian / Detail Tamu -->
                        <div x-show="inputMode === 'umum' || (inputMode === 'terdaftar' && tamu_id)" class="mt-5 pt-5 border-t border-gray-100 dark:border-gray-800 space-y-4" style="display: none;">
                            
                            <div class="flex justify-between items-center mb-2" x-show="inputMode === 'terdaftar' && tamu_id">
                                <h4 class="text-xs font-bold text-indigo-700 dark:text-indigo-400 uppercase tracking-wider flex items-center gap-1.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Tamu Terpilih</h4>
                                <button type="button" @click="clearTamu()" class="text-[10px] font-bold text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 uppercase tracking-wider bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded">Ganti Tamu</button>
                            </div>

                            <div class="space-y-1.5">
                                <label for="nama" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Nama Lengkap <span class="text-rose-500">*</span></label>
                                <input id="nama" name="nama" type="text" x-model="nama" required class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm bg-white dark:bg-gray-900" :readonly="inputMode === 'terdaftar' && tamu_id">
                                @if($errors->has('nama'))
                                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('nama') }}</p>
                                @endif
                            </div>

                            <div class="space-y-1.5" x-show="inputMode !== 'umum'">
                                <label for="nip" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">NIP / NIK</label>
                                <input id="nip" name="nip" type="text" x-model="nip" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm font-mono bg-white dark:bg-gray-900" :readonly="inputMode === 'terdaftar' && tamu_id">
                            </div>

                            <div class="space-y-1.5">
                                <label for="no_hp" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">No. WhatsApp <span class="text-rose-500">*</span></label>
                                <input id="no_hp" name="no_hp" type="text" x-model="no_hp" required class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm font-mono bg-white dark:bg-gray-900">
                                <p class="text-[10px] text-gray-500 mt-1">💡 Anda dapat memperbarui nomor HP jika tamu berganti nomor.</p>
                                @if($errors->has('no_hp'))
                                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('no_hp') }}</p>
                                @endif
                            </div>

                            <div class="space-y-1.5">
                                <label for="instansi_opd" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Instansi / OPD / Asal <span class="text-rose-500" x-show="inputMode !== 'umum'">*</span></label>
                                <input id="instansi_opd" name="instansi_opd" type="text" x-model="instansi_opd" :required="inputMode !== 'umum'" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm bg-white dark:bg-gray-900">
                                <p class="text-[10px] text-indigo-600 dark:text-indigo-400 mt-1">💡 Dapat langsung diedit jika tamu telah mutasi Instansi (DB belum update).</p>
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
                            <!-- Jenis Kunjungan -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Jenis Kunjungan <span class="text-rose-500">*</span></label>
                                <select id="jenis_kunjungan" name="jenis_kunjungan" x-model="jenisKunjungan" required class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm">
                                    <option value="konsultasi">Konsultasi / Bertamu Biasa</option>
                                    <option value="pengaduan">Pengajuan Aduan</option>
                                </select>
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

                    <!-- Bidang Tujuan -->
                    <div class="space-y-1.5">
                        <label for="bidang_tujuan_id" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Bidang / OPD Tujuan <span class="text-rose-500">*</span></label>
                        <select id="bidang_tujuan_id" name="bidang_tujuan_id" x-model="selectedBidang" @change="fetchPegawais" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm" required>
                            <option value="">-- Pilih Bidang --</option>
                            @foreach($bidangs as $bidang)
                                <option value="{{ $bidang->id }}">{{ $bidang->nama_bidang }}</option>
                            @endforeach
                        </select>
                        @if($errors->has('bidang_tujuan_id'))
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('bidang_tujuan_id') }}</p>
                        @endif
                    </div>

                    <!-- Pegawai Tujuan -->
                    <div class="space-y-1.5">
                        <label for="pegawai_id" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Pegawai Tujuan (Opsional)</label>
                        <select id="pegawai_id" name="pegawai_id" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm">
                            <option value="">Semua Pegawai / Kepala Bidang</option>
                            <template x-for="pegawai in pegawais" :key="pegawai.id">
                                <option :value="pegawai.id" :selected="pegawai.id == '{{ $selectedAppointment->pegawai_id ?? '' }}'" x-text="pegawai.nama + ' (' + pegawai.jabatan + ')'"></option>
                            </template>
                        </select>
                        @if($errors->has('pegawai_id'))
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('pegawai_id') }}</p>
                        @endif
                    </div>

                    <!-- Keperluan -->
                    <div class="space-y-1.5">
                        <label for="keperluan" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Maksud & Keperluan Kunjungan <span class="text-rose-500">*</span></label>
                        <textarea id="keperluan" name="keperluan" rows="3" required class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm">{{ old('keperluan', $selectedAppointment->keperluan ?? '') }}</textarea>
                        @if($errors->has('keperluan'))
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('keperluan') }}</p>
                        @endif
                    </div>

                    <!-- Pengaduan Extra Fields -->
                    @if(!$selectedAppointment)
                        <div x-show="jenisKunjungan === 'pengaduan'" class="space-y-6 pt-2" x-transition style="display: none;">
                            <div class="p-5 rounded-xl border border-rose-500/30 bg-rose-50/50 dark:bg-rose-950/20 shadow-sm">
                                <h4 class="text-xs font-bold text-rose-700 dark:text-rose-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    Detail Aduan Masyarakat
                                </h4>
                                
                                <div class="space-y-5">
                                    <!-- Kategori Aduan -->
                                    <div class="space-y-1.5">
                                        <label for="kategori_id" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Kategori Aduan <span class="text-rose-500">*</span></label>
                                        <select id="kategori_id" name="kategori_id" :required="jenisKunjungan === 'pengaduan'" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm">
                                            <option value="">-- Pilih Kategori --</option>
                                            @foreach($kategoris as $kategori)
                                                <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                                            @endforeach
                                        </select>
                                        @if($errors->has('kategori_id'))
                                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('kategori_id') }}</p>
                                        @endif
                                    </div>

                                    <!-- Isi Aduan -->
                                    <div class="space-y-1.5">
                                        <label for="isi_aduan" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Penjelasan / Isi Aduan <span class="text-rose-500">*</span></label>
                                        <textarea id="isi_aduan" name="isi_aduan" rows="5" :required="jenisKunjungan === 'pengaduan'" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm">{{ old('isi_aduan') }}</textarea>
                                        @if($errors->has('isi_aduan'))
                                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('isi_aduan') }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <div class="pt-6 mt-6 border-t border-gray-100 dark:border-gray-800 flex justify-end gap-3">
                        <a href="{{ route('kunjungan.index') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-xs font-semibold text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                            Batal
                        </a>
                        <button type="submit" :disabled="inputMode === 'terdaftar' && !tamu_id && !'{{ $selectedAppointment ? true : '' }}'" :class="(inputMode === 'terdaftar' && !tamu_id && !'{{ $selectedAppointment ? true : '' }}') ? 'opacity-50 cursor-not-allowed' : 'hover:bg-indigo-500'" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-xs font-semibold text-white shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition">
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
