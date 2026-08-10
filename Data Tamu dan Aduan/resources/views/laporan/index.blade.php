<x-app-layout>
    <x-slot name="header">
        {{ __('Rekap & Pelaporan') }}
    </x-slot>

    <div class="space-y-6">
        <!-- Filter Card -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm p-6">
            <div class="mb-4">
                <h3 class="text-sm font-bold text-gray-950 dark:text-white heading-font">Filter Laporan</h3>
                <p class="text-xs text-gray-400 mt-0.5 font-medium">Tentukan parameter rentang tanggal dan modul yang ingin diekspor</p>
            </div>

            <form method="GET" action="{{ route('laporan.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <!-- Jenis Laporan -->
                <div class="space-y-1">
                    <label for="jenis_laporan" class="text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider block">Jenis Laporan</label>
                    <select id="jenis_laporan" name="jenis_laporan" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-950 px-3 py-2 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm">
                        <option value="tamu" {{ $jenis_laporan === 'tamu' ? 'selected' : '' }}>Buku Tamu & Kunjungan</option>
                        <option value="konsultasi" {{ $jenis_laporan === 'konsultasi' ? 'selected' : '' }}>Layanan Online ASN</option>
                    </select>
                </div>

                <!-- Periode Mulai -->
                <div class="space-y-1">
                    <label for="periode_mulai" class="text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider block">Mulai Tanggal</label>
                    <input id="periode_mulai" name="periode_mulai" type="date" value="{{ $periode_mulai }}" required class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-950 px-3 py-2 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm">
                </div>

                <!-- Periode Selesai -->
                <div class="space-y-1">
                    <label for="periode_selesai" class="text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider block">Sampai Tanggal</label>
                    <input id="periode_selesai" name="periode_selesai" type="date" value="{{ $periode_selesai }}" required class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-950 px-3 py-2 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm">
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" class="w-full inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-indigo-500 transition">
                        <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.637 10.637z" />
                        </svg>
                        Tampilkan
                    </button>
                </div>
            </form>
        </div>

        <!-- Preview Card Table -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">
            <div class="border-b border-gray-150 dark:border-gray-800/80 px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gray-50/50 dark:bg-gray-900/50">
                <div>
                    <h3 class="text-sm font-bold text-gray-950 dark:text-white heading-font">Pratinjau Data Laporan</h3>
                    <p class="text-xs text-gray-400 mt-0.5 font-medium">Periode: <span class="font-bold text-indigo-600 dark:text-indigo-400">{{ \Carbon\Carbon::parse($periode_mulai)->format('d/m/Y') }}</span> s.d. <span class="font-bold text-indigo-600 dark:text-indigo-400">{{ \Carbon\Carbon::parse($periode_selesai)->format('d/m/Y') }}</span></p>
                </div>
                
                <!-- Export Actions -->
                @if($records->isNotEmpty())
                    <div class="flex items-center gap-2">
                        <a href="{{ route('laporan.export.excel', ['jenis_laporan' => $jenis_laporan, 'periode_mulai' => $periode_mulai, 'periode_selesai' => $periode_selesai]) }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 px-3.5 py-2 text-xs font-semibold text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                            <svg class="h-3.5 w-3.5 mr-1.5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>
                            Ekspor Excel
                        </a>
                        <a href="{{ route('laporan.export.pdf', ['jenis_laporan' => $jenis_laporan, 'periode_mulai' => $periode_mulai, 'periode_selesai' => $periode_selesai]) }}" target="_blank" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-indigo-500 transition">
                            <svg class="h-3.5 w-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.82l2.6-2.6m0 0a3 3 0 10-4.24-4.24m4.24 4.24L15.64 12m0 0l2.6 2.6m0 0a3 3 0 104.24-4.24m-4.24 4.24l-7.07-7.07m0 0l2.6-2.6m0 0a3 3 0 114.24 4.24m-4.24-4.24l-7.07 7.07m0 0a3 3 0 11-4.24-4.24m0 4.24l2.6-2.6" />
                            </svg>
                            Cetak PDF
                        </a>
                    </div>
                @endif
            </div>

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
                                            @if($kategoriAduanNama && $topikNama)
                                                <div class="mt-1">
                                                    <span class="inline-flex items-center rounded-md bg-rose-50 dark:bg-rose-950/40 px-2 py-0.5 text-[10px] font-bold text-rose-700 dark:text-rose-300 ring-1 ring-inset ring-rose-600/20">
                                                        Aduan: {{ $kategoriAduanNama }}
                                                    </span>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-xs font-bold text-indigo-600 dark:text-indigo-400">
                                                {{ $row->bidangTujuan->nama_bidang ?? 'Sekretariat' }}
                                            </div>
                                            @php
                                                $petugasNama = null;
                                                if ($row->appointment && $row->appointment->kategoriMasalah && $row->appointment->kategoriMasalah->defaultStaff) {
                                                    $petugasNama = $row->appointment->kategoriMasalah->defaultStaff->name;
                                                } elseif ($row->pegawai) {
                                                    $petugasNama = $row->pegawai->nama;
                                                } elseif ($row->appointment && $row->appointment->pegawai) {
                                                    $petugasNama = $row->appointment->pegawai->nama;
                                                }
                                            @endphp
                                            <div class="text-[11px] text-gray-500 dark:text-gray-400">
                                                {{ $petugasNama ?? 'Semua Petugas' }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400 max-w-xs truncate font-medium">
                                            @php
                                                $rincianTeks = ($row->appointment && $row->appointment->pengaduan) ? $row->appointment->pengaduan->isi_aduan : $row->keperluan;
                                            @endphp
                                            <div class="font-semibold text-gray-900 dark:text-white truncate" title="{{ $rincianTeks }}">{{ $rincianTeks }}</div>
                                            <div class="text-[10px] text-gray-400 uppercase font-bold">
                                                @if($row->appointment && $row->appointment->pengaduan_id)
                                                    <span class="text-rose-600 dark:text-rose-400">Pengaduan Onsite</span>
                                                @else
                                                    <span class="text-indigo-600 dark:text-indigo-400">Konsultasi Onsite</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400 font-medium text-xs">
                                            <div>In: <span class="font-semibold text-gray-800 dark:text-gray-200">{{ \Carbon\Carbon::parse($row->waktu_checkin)->format('d/m/Y H:i') }}</span></div>
                                            @if($row->waktu_checkout)
                                                <div class="text-[11px] text-emerald-600 dark:text-emerald-400 font-semibold">Out: {{ \Carbon\Carbon::parse($row->waktu_checkout)->format('d/m/Y H:i') }}</div>
                                            @else
                                                <div class="text-[11px] text-amber-500 font-medium">- Belum Out -</div>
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
                                        <td class="px-6 py-4 whitespace-nowrap whitespace-nowrap">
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
                                        <td class="px-6 py-4 whitespace-nowrap whitespace-nowrap">
                                            @php
                                                $statusClasses = [
                                                    'pending' => 'bg-amber-50 dark:bg-amber-950/30 text-amber-700 dark:text-amber-400 ring-amber-600/20',
                                                    'diproses' => 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-700 dark:text-indigo-400 ring-indigo-600/20',
                                                    'selesai' => 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 ring-emerald-600/20',
                                                    'ditolak' => 'bg-rose-50 dark:bg-rose-950/30 text-rose-700 dark:text-rose-400 ring-rose-600/20',
                                                ];
                                                $class = $statusClasses[$row->status] ?? 'bg-gray-50 text-gray-700 ring-gray-600/20';
                                            @endphp
                                            <span class="inline-flex items-center rounded-md px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider ring-1 ring-inset {{ $class }}">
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
                                    <th class="px-6 py-3.5 whitespace-nowrap">Judul & Metode</th>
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
                                            <div class="text-[10px] text-gray-400 uppercase font-bold">{{ str_replace('_', ' ', $row->metode_penanganan ?? 'Chat') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $statusClasses = [
                                                    'submitted' => 'bg-amber-50 dark:bg-amber-950/30 text-amber-700 dark:text-amber-400 ring-amber-600/20',
                                                    'in_chat' => 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-700 dark:text-indigo-400 ring-indigo-600/20',
                                                    'scheduled_gmeet' => 'bg-purple-50 dark:bg-purple-950/30 text-purple-700 dark:text-purple-400 ring-purple-600/20',
                                                    'scheduled_office' => 'bg-purple-50 dark:bg-purple-950/30 text-purple-700 dark:text-purple-400 ring-purple-600/20',
                                                    'closed' => 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 ring-emerald-600/20',
                                                ];
                                                $class = $statusClasses[$row->status] ?? 'bg-gray-50 text-gray-700 ring-gray-600/20';
                                            @endphp
                                            <span class="inline-flex items-center rounded-md px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider ring-1 ring-inset {{ $class }}">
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
        </div>
    </div>
</x-app-layout>
