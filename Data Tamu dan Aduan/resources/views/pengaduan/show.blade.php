<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <span class="heading-font text-lg md:text-xl font-bold text-gray-950 dark:text-white">Detail Pengaduan: {{ $pengaduan->nomor_tiket }}</span>
            <a href="{{ route('pengaduan.index') }}" class="inline-flex items-center text-xs font-semibold text-gray-500 hover:text-gray-950 dark:text-gray-400 dark:hover:text-white transition">
                <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left columns: Details & Log -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Complaint Details Card -->
                <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden p-6 sm:p-8 space-y-8">
                    <div class="flex justify-between items-start pb-5 border-b border-gray-100 dark:border-gray-800">
                        <div>
                            <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider block">ID Pengaduan (No. Tiket)</span>
                            <span class="text-xl font-bold text-gray-950 dark:text-white mt-1 block heading-font">{{ $pengaduan->nomor_tiket }}</span>
                            <span class="text-xs text-gray-500 mt-1 block font-medium">Tanggal Lapor: {{ $pengaduan->created_at->format('d M Y, H:i') }} WIB</span>
                        </div>
                        <div>
                            @php
                                $statusClasses = [
                                    'pending' => 'bg-amber-50 dark:bg-amber-950/30 text-amber-700 dark:text-amber-400 ring-amber-600/20',
                                    'diproses' => 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-700 dark:text-indigo-400 ring-indigo-600/20',
                                    'selesai' => 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 ring-emerald-600/20',
                                    'ditolak' => 'bg-rose-50 dark:bg-rose-950/30 text-rose-700 dark:text-rose-400 ring-rose-600/20',
                                ];
                                $class = $statusClasses[$pengaduan->status] ?? 'bg-gray-50 text-gray-700 ring-gray-600/20';
                            @endphp
                            <span class="inline-flex items-center rounded-md px-3 py-1.5 text-xs font-bold uppercase tracking-wider ring-1 ring-inset {{ $class }}">
                                {{ $pengaduan->status }}
                            </span>
                        </div>
                    </div>

                    <!-- Pelapor Profile Box -->
                    <div class="rounded-xl border border-gray-100 dark:border-gray-800/80 bg-gray-50/50 dark:bg-gray-950 p-5">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Profil Identitas Pelapor</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                            <div>
                                <span class="text-[11px] text-gray-500 block font-semibold uppercase">Nama Lengkap</span>
                                <span class="text-sm font-semibold text-gray-950 dark:text-white block mt-1">{{ $pengaduan->pelapor_nama }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-gray-500 block font-semibold uppercase">NIP / NIK</span>
                                <span class="text-sm font-semibold text-gray-950 dark:text-white font-mono block mt-1">{{ $pengaduan->pelapor_nip ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-gray-500 block font-semibold uppercase">Instansi / OPD</span>
                                <span class="text-sm font-semibold text-gray-950 dark:text-white block mt-1">{{ $pengaduan->pelapor_instansi ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-gray-500 block font-semibold uppercase">Kontak / No. HP</span>
                                <span class="text-sm font-semibold text-gray-950 dark:text-white font-mono block mt-1">{{ $pengaduan->pelapor_kontak }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Complaint Info & Content -->
                    <div class="space-y-5">
                        <div class="space-y-1.5">
                            <span class="text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider block">Kategori Pengaduan</span>
                            <span class="inline-flex items-center rounded-md bg-indigo-50 dark:bg-indigo-950/30 px-3 py-1 text-xs font-bold text-indigo-700 dark:text-indigo-400 ring-1 ring-inset ring-indigo-700/10">
                                {{ $pengaduan->kategori->nama_kategori ?? '-' }}
                            </span>
                        </div>

                        <div class="space-y-1.5">
                            <span class="text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider block">Isi Pengaduan / Masalah</span>
                            <p class="text-sm text-gray-700 dark:text-gray-300 bg-gray-50/50 dark:bg-gray-950 p-5 rounded-xl border border-gray-100 dark:border-gray-800 leading-relaxed whitespace-pre-line font-medium">
                                {{ $pengaduan->isi_aduan }}
                            </p>
                        </div>
                    </div>

                    <!-- Attachments -->
                    <div class="space-y-4 pt-5 border-t border-gray-100 dark:border-gray-800">
                        <span class="text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider block">Dokumen Lampiran Pendukung</span>
                        @if($pengaduan->lampirans->isEmpty())
                            <p class="text-xs text-gray-500 italic">Tidak ada lampiran dokumen pendukung yang diunggah.</p>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach($pengaduan->lampirans as $lampiran)
                                    <div class="flex items-center justify-between p-3 rounded-lg border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-950 shadow-sm text-xs font-semibold">
                                        <div class="flex items-center gap-2 truncate">
                                            <svg class="h-5 w-5 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                            </svg>
                                            <span class="truncate text-gray-700 dark:text-gray-300" title="{{ $lampiran->nama_file }}">{{ $lampiran->nama_file }}</span>
                                        </div>
                                        <a href="{{ Storage::url($lampiran->path_file) }}" target="_blank" class="inline-flex items-center text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 hover:underline shrink-0 pl-2">
                                            Unduh
                                            <svg class="h-3.5 w-3.5 ml-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                            </svg>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Timeline / History of Handling -->
                <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden p-6 sm:p-8">
                    <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font border-b border-gray-100 dark:border-gray-800 pb-4 mb-6">Log Riwayat Penanganan Pengaduan</h3>

                    <div class="relative border-s-2 border-gray-100 dark:border-gray-800 ml-4 space-y-8">
                        <!-- Submission Log -->
                        <div class="relative pl-6">
                            <span class="absolute -left-[13px] top-1 bg-amber-500 rounded-full h-6 w-6 flex items-center justify-center text-white ring-4 ring-white dark:ring-gray-900 shadow-sm">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                            </span>
                            <div class="space-y-1.5">
                                <h4 class="font-bold text-sm text-gray-900 dark:text-white uppercase tracking-wider">Aduan Masuk (Pending)</h4>
                                <p class="text-xs text-gray-500 font-semibold">{{ $pengaduan->created_at->format('d M Y, H:i') }} WIB</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mt-2 font-medium">Pengaduan ASN berhasil dibuat dan didaftarkan ke sistem.</p>
                            </div>
                        </div>

                        <!-- Disposisi History -->
                        @foreach($pengaduan->disposisis as $disposisi)
                            <div class="relative pl-6">
                                <span class="absolute -left-[13px] top-1 bg-indigo-600 rounded-full h-6 w-6 flex items-center justify-center text-white ring-4 ring-white dark:ring-gray-900 shadow-sm">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                                    </svg>
                                </span>
                                <div class="space-y-2">
                                    <h4 class="font-bold text-sm text-gray-950 dark:text-white uppercase tracking-wider">Disposisi ke Bidang: <span class="text-indigo-600 dark:text-indigo-400">{{ $disposisi->keBidang->nama_bidang ?? '-' }}</span></h4>
                                    <p class="text-xs text-gray-500 font-semibold">{{ $disposisi->created_at->format('d M Y, H:i') }} WIB | Oleh: {{ $disposisi->dariUser->name ?? '-' }}</p>
                                    <p class="text-sm text-gray-700 dark:text-gray-300 bg-gray-50/50 dark:bg-gray-950 p-4 rounded-xl border border-gray-100 dark:border-gray-800 italic font-medium leading-relaxed mt-2">
                                        &ldquo;{{ $disposisi->catatan }}&rdquo;
                                    </p>
                                </div>
                            </div>
                        @endforeach

                        <!-- Tindak Lanjut History -->
                        @foreach($pengaduan->tindakLanjuts as $tindakLanjut)
                            <div class="relative pl-6">
                                @php
                                    $iconBg = 'bg-indigo-600';
                                    if ($tindakLanjut->status_baru === 'selesai') $iconBg = 'bg-emerald-600';
                                    if ($tindakLanjut->status_baru === 'ditolak') $iconBg = 'bg-rose-600';
                                @endphp
                                <span class="absolute -left-[13px] top-1 {{ $iconBg }} rounded-full h-6 w-6 flex items-center justify-center text-white ring-4 ring-white dark:ring-gray-900 shadow-sm">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 11.65a3.75 3.75 0 11-5.3 0 3.75 3.75 0 015.3 0zm0 0a3.75 3.75 0 015.3 0m-5.3 0v4.875" />
                                    </svg>
                                </span>
                                <div class="space-y-2">
                                    <h4 class="font-bold text-sm text-gray-950 dark:text-white uppercase tracking-wider flex items-center">
                                        Tindak Lanjut &bull; Status Baru: 
                                        @php
                                            $badgeClass = [
                                                'diproses' => 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-700 dark:text-indigo-400 ring-indigo-600/20',
                                                'selesai' => 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 ring-emerald-600/20',
                                                'ditolak' => 'bg-rose-50 dark:bg-rose-950/30 text-rose-700 dark:text-rose-400 ring-rose-600/20',
                                                'pertemuan_lanjutan' => 'bg-amber-50 dark:bg-amber-950/30 text-amber-700 dark:text-amber-400 ring-amber-600/20',
                                            ];
                                            $bc = $badgeClass[$tindakLanjut->status_baru] ?? 'bg-gray-50 text-gray-700 ring-gray-600/20';
                                        @endphp
                                        <span class="ml-2 inline-flex items-center rounded-md px-2 py-0.5 text-[11px] font-bold uppercase tracking-wide ring-1 ring-inset {{ $bc }}">
                                            {{ str_replace('_', ' ', $tindakLanjut->status_baru) }}
                                        </span>
                                    </h4>
                                    <p class="text-xs text-gray-500 font-semibold">{{ $tindakLanjut->created_at->format('d M Y, H:i') }} WIB | Oleh: {{ $tindakLanjut->user->name ?? '-' }}</p>
                                    <p class="text-sm text-gray-700 dark:text-gray-300 bg-gray-50/50 dark:bg-gray-950 p-4 rounded-xl border border-gray-100 dark:border-gray-800 font-medium leading-relaxed mt-2">
                                        {{ $tindakLanjut->catatan_tindakan }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Column: Tindak Lanjut Action Cards -->
            <div class="space-y-6">
                <!-- DISPOSISI PANEL (Super Admin / Kepala BKPSDM) -->
                @if(
                    (auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Kepala BKPSDM')) &&
                    $pengaduan->status === 'pending' &&
                    is_null($pengaduan->bidang_tujuan_id)
                )
                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden p-6 border-t-4 border-amber-500" x-data="disposisiSelector()">
                        <div class="mb-5">
                            <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font">Panel Disposisi Pimpinan</h3>
                            <p class="text-xs text-gray-500 mt-1">Tentukan Bidang, Pegawai, dan setujui Jadwal pertemuan untuk aduan ini.</p>
                        </div>
                        
                        <form action="{{ route('pengaduan.disposisi', $pengaduan) }}" method="POST" class="space-y-5">
                            @csrf
                            
                            <!-- Disposisikan ke Bidang (Custom Floating Popover Dropdown) -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Disposisikan ke Bidang <span class="text-rose-500">*</span></label>
                                <input type="hidden" name="ke_bidang_id" :value="bidangId" required>
                                <div class="relative">
                                    <button type="button" @click="openBidang = !openBidang" @click.outside="openBidang = false"
                                            class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                                        <span class="text-sm font-semibold truncate text-gray-900 dark:text-white" x-text="bidangMap[bidangId] || '-- Pilih Bidang Tujuan --'"></span>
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
                                        <div @click="selectBidang(''); openBidang = false;"
                                             class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 transition flex items-center justify-between cursor-pointer">
                                            <span>-- Pilih Bidang Tujuan --</span>
                                            <svg x-show="bidangId === ''" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                        @foreach($bidangs as $bidang)
                                            <div @click="selectBidang('{{ $bidang->id }}'); openBidang = false;"
                                                 class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                                <span>{{ $bidang->nama_bidang }}</span>
                                                <svg x-show="bidangId == '{{ $bidang->id }}'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!-- Tugaskan ke Pegawai (Custom Floating Popover Dropdown) -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Tugaskan ke Pegawai <span class="text-rose-500">*</span></label>
                                <input type="hidden" name="pegawai_id" :value="selectedPegawai" required>
                                <div class="relative">
                                    <button type="button" @click="if(pegawais.length > 0 && !isLoading) openPegawai = !openPegawai" @click.outside="openPegawai = false"
                                            :disabled="pegawais.length === 0 || isLoading"
                                            class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer disabled:opacity-50 disabled:bg-gray-100 dark:disabled:bg-gray-800 disabled:cursor-not-allowed">
                                        <span class="text-sm font-semibold truncate text-gray-900 dark:text-white" x-text="selectedPegawaiLabel || (isLoading ? 'Memuat daftar pegawai...' : (pegawais.length === 0 ? 'Pilih Bidang Terlebih Dahulu' : '-- Pilih Pegawai --'))"></span>
                                        <div class="flex items-center gap-2">
                                            <div x-show="isLoading" class="animate-spin h-4 w-4 text-amber-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                            </div>
                                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="openPegawai ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </div>
                                    </button>
                                    <div x-show="openPegawai"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                         x-transition:leave="transition ease-in duration-150"
                                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                         x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                                         class="absolute z-50 w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 max-h-60 overflow-y-auto space-y-0.5"
                                         style="display: none;">
                                        <div @click="selectedPegawai = ''; selectedPegawaiLabel = '-- Pilih Pegawai --'; openPegawai = false;"
                                             class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 transition flex items-center justify-between cursor-pointer">
                                            <span>-- Pilih Pegawai --</span>
                                            <svg x-show="selectedPegawai === ''" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                        <template x-for="pegawai in pegawais" :key="pegawai.id">
                                            <div @click="selectedPegawai = pegawai.id; selectedPegawaiLabel = pegawai.nama + (pegawai.jabatan ? ' (' + pegawai.jabatan + ')' : ''); openPegawai = false;"
                                                 class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                                <span x-text="pegawai.nama + (pegawai.jabatan ? ' (' + pegawai.jabatan + ')' : '')"></span>
                                                <svg x-show="selectedPegawai == pegawai.id" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Verifikasi Jadwal Konsultasi <span class="text-rose-500">*</span></label>
                                <input name="waktu_pertemuan" type="text" value="{{ $pengaduan->appointment ? \Carbon\Carbon::parse($pengaduan->appointment->waktu_diajukan)->format('Y-m-d H:i') : '' }}" required x-init="flatpickr($el, { enableTime: true, time_24hr: true, dateFormat: 'Y-m-d H:i', altInput: true, altFormat: 'l, j F Y H:i', minDate: 'today', defaultDate: $el.value || new Date() })" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm bg-white dark:bg-gray-900">
                                @if($errors->has('waktu_pertemuan'))
                                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('waktu_pertemuan') }}</p>
                                @endif
                            </div>

                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Catatan Disposisi</label>
                                <textarea name="catatan" rows="3" required class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm" placeholder="Berikan instruksi tambahan..."></textarea>
                            </div>

                            <button type="submit" class="w-full inline-flex items-center justify-center rounded-lg bg-amber-500 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-amber-400 transition">
                                <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                </svg>
                                Disposisikan & Setujui
                            </button>
                        </form>
                    </div>
                @endif

                <!-- TINDAK LANJUT PANEL (Admin Bidang / Pegawai of the assigned Bidang) -->
                @php
                    $canTindakLanjut = false;
                    $user = auth()->user();
                    if ($pengaduan->status === 'diproses') {
                        if ($user->hasRole('Admin Bidang') && $pengaduan->bidang_tujuan_id == $user->bidang_id) {
                            $canTindakLanjut = true;
                        } elseif ($user->hasRole('Pegawai') && $pengaduan->bidang_tujuan_id == $user->bidang_id) {
                            $pegawai = \App\Models\Pegawai::where('nip', $user->nip)->orWhere('user_id', $user->id)->first();
                            if ($pegawai && $pengaduan->appointment && $pengaduan->appointment->pegawai_id === $pegawai->id) {
                                $canTindakLanjut = true;
                            }
                        }
                    }
                @endphp
                @if($canTindakLanjut)
                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden p-6 border-t-4 border-emerald-600">
                        <div class="mb-5">
                            <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font">Panel Penyelesaian Pengaduan</h3>
                            <p class="text-xs text-gray-500 mt-1">Berikan keputusan akhir untuk menutup pengaduan ini</p>
                        </div>
                        
                        <form action="{{ route('pengaduan.tindak-lanjut', $pengaduan) }}" method="POST" class="space-y-5">
                            @csrf
                            
                            <!-- Status Keputusan (Custom Floating Popover Dropdown) -->
                            <div class="space-y-1.5" x-data="{
                                openStatus: false,
                                selectedStatus: 'selesai',
                                statusLabels: {
                                    'selesai': 'Selesai (Ditutup & Masalah Tuntas)',
                                    'ditolak': 'Ditolak (Gugur / Tidak Valid)'
                                }
                            }">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Status Keputusan</label>
                                <input type="hidden" name="status_baru" :value="selectedStatus" required>
                                <div class="relative">
                                    <button type="button" @click="openStatus = !openStatus" @click.outside="openStatus = false"
                                            class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                                        <span class="text-sm font-semibold truncate text-gray-900 dark:text-white" x-text="statusLabels[selectedStatus]"></span>
                                        <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="openStatus ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                    <div x-show="openStatus"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                         x-transition:leave="transition ease-in duration-150"
                                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                         x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                                         class="absolute z-50 w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 space-y-0.5"
                                         style="display: none;">
                                        <template x-for="(label, val) in statusLabels" :key="val">
                                            <div @click="selectedStatus = val; openStatus = false;"
                                                 class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                                <span x-text="label"></span>
                                                <svg x-show="selectedStatus === val" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Uraian Tindakan / Catatan</label>
                                <textarea name="catatan_tindakan" rows="5" required class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm" placeholder="Tuliskan detail penanganan yang telah dilakukan..."></textarea>
                            </div>

                            <button type="submit" class="w-full inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-emerald-500 transition">
                                <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                                Simpan Tindak Lanjut
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <script>
        function disposisiSelector() {
            return {
                bidangId: '{{ old('ke_bidang_id', '') }}',
                openBidang: false,
                bidangMap: {
                    @foreach($bidangs as $bidang)
                        '{{ $bidang->id }}': '{{ addslashes($bidang->nama_bidang) }}',
                    @endforeach
                },
                pegawais: [],
                isLoading: false,
                openPegawai: false,
                selectedPegawai: '{{ old('pegawai_id', '') }}',
                selectedPegawaiLabel: '',

                init() {
                    if (this.bidangId) {
                        this.fetchPegawais();
                    }
                },

                selectBidang(id) {
                    this.bidangId = id;
                    this.selectedPegawai = '';
                    this.selectedPegawaiLabel = '';
                    if (id) {
                        this.fetchPegawais();
                    } else {
                        this.pegawais = [];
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
                            if (this.selectedPegawai) {
                                const found = data.find(p => p.id == this.selectedPegawai);
                                if (found) {
                                    this.selectedPegawaiLabel = found.nama + (found.jabatan ? ' (' + found.jabatan + ')' : '');
                                }
                            }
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
</x-app-layout>
