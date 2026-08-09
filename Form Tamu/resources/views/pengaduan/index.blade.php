<x-app-layout>
    <x-slot name="header">
        {{ __('Daftar Pengaduan ASN') }}
    </x-slot>

    <div class="space-y-6">
        <!-- Toast Notification (Filament 5 Style) -->
        @if(session('success'))
            <div class="flex items-center gap-3 rounded-xl border border-emerald-500/25 bg-emerald-50/50 p-4 text-sm text-emerald-800 dark:bg-emerald-950/20 dark:text-emerald-400">
                <svg class="h-5 w-5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Filter & Action Bar -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <!-- Filament 5 Style Tabs Filter -->
            <div class="flex flex-wrap gap-2 p-1 bg-gray-100/80 dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800">
                @foreach(['all' => 'Semua', 'pending' => 'Pending', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $key => $label)
                    <a href="{{ route('pengaduan.index', ['status' => $key]) }}" class="px-3 py-1.5 text-xs font-bold rounded-lg transition {{ $status === $key ? 'bg-white dark:bg-gray-800 text-indigo-600 dark:text-indigo-400 shadow-sm border border-gray-200/50 dark:border-gray-700' : 'text-gray-500 hover:text-gray-900 dark:hover:text-gray-300' }}">
                        {{ $label }}
                        @php
                            $queryCount = App\Models\Pengaduan::query();
                            if ($key !== 'all') {
                                $queryCount->where('status', $key);
                            }
                            $count = $queryCount->count();
                        @endphp
                        @if($count > 0)
                            <span class="ml-1 inline-flex items-center rounded-full bg-gray-50 dark:bg-gray-900 px-1.5 py-0.2 text-[9px] font-bold text-gray-700 dark:text-gray-400 ring-1 ring-inset ring-gray-600/10">{{ $count }}</span>
                        @endif
                    </a>
                @endforeach
            </div>

            <!-- Create New Complaint button -->
            @hasanyrole('Super Admin|Resepsionis')
            <div>
                <a href="{{ route('kunjungan.checkin') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition">
                    <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Buat Aduan Baru
                </a>
            </div>
            @endhasanyrole
        </div>

        <!-- Table Card -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">
            @if($pengaduans->isEmpty())
                <div class="py-16 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.083.568.125 1.15.125 1.739 0 4.142-3.358 7.5-7.5 7.5a7.482 7.482 0 01-4.875-1.782A7.472 7.472 0 016.75 18a7.472 7.472 0 01-1.25-1.782A7.482 7.482 0 011.5 10.25c0-4.142 3.358-7.5 7.5-7.5 1.76 0 3.376.607 4.654 1.625M20.25 8.511a7.482 7.482 0 00-4.654-1.625M20.25 8.511h.008v.008h-.008V8.511z" />
                    </svg>
                    <p class="mt-4 text-xs font-semibold text-gray-500 dark:text-gray-400">Tidak ada data pengaduan dengan status <span class="uppercase font-bold text-indigo-600 dark:text-indigo-400">{{ $status }}</span>.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-800/40 border-b border-gray-100 dark:border-gray-800 text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                <th class="px-6 py-3.5 whitespace-nowrap">No. Tiket</th>
                                <th class="px-6 py-3.5 whitespace-nowrap">Identitas Pelapor & NIP/NIK</th>
                                <th class="px-6 py-3.5 whitespace-nowrap">Kategori & Bidang</th>
                                <th class="px-6 py-3.5 whitespace-nowrap">Isi Aduan</th>
                                <th class="px-6 py-3.5 whitespace-nowrap">Status</th>
                                <th class="px-6 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800/60 text-sm text-gray-700 dark:text-gray-300">
                            @foreach($pengaduans as $pengaduan)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-850/10 transition">
                                    <td class="px-6 py-4 whitespace-nowrap font-mono font-bold text-indigo-600 dark:text-indigo-400 text-xs">
                                        {{ $pengaduan->nomor_tiket }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap whitespace-nowrap">
                                        <div class="font-bold text-gray-950 dark:text-white">{{ $pengaduan->pelapor_nama }}</div>
                                        <div class="text-[11px] text-gray-400 mt-0.5 font-mono">{{ $pengaduan->pelapor_nip ?? 'Tidak ada NIP/NIK' }}</div>
                                        <div class="text-[10px] text-gray-500 mt-0.5">{{ $pengaduan->pelapor_instansi ?? 'Masyarakat Umum' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap whitespace-nowrap">
                                        <span class="inline-flex items-center rounded-md bg-gray-50 dark:bg-gray-800 px-2 py-0.5 text-xs font-semibold text-gray-600 dark:text-gray-300 ring-1 ring-inset ring-gray-500/10">
                                            {{ $pengaduan->kategori->nama_kategori ?? '-' }}
                                        </span>
                                        <div class="text-[11px] text-indigo-500 dark:text-indigo-400 font-semibold mt-1">
                                            {{ $pengaduan->bidang->nama_bidang ?? 'Belum Didisposisi' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400 max-w-xs truncate font-medium">
                                        {{ $pengaduan->isi_aduan }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap whitespace-nowrap">
                                        @php
                                            $statusClasses = [
                                                'pending' => 'bg-amber-50 dark:bg-amber-950/30 text-amber-700 dark:text-amber-400 ring-amber-600/20',
                                                'diproses' => 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-700 dark:text-indigo-400 ring-indigo-600/20',
                                                'selesai' => 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 ring-emerald-600/20',
                                                'ditolak' => 'bg-rose-50 dark:bg-rose-950/30 text-rose-700 dark:text-rose-400 ring-rose-600/20',
                                            ];
                                            $class = $statusClasses[$pengaduan->status] ?? 'bg-gray-50 text-gray-700 ring-gray-600/20';
                                        @endphp
                                        <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-bold uppercase tracking-wider ring-1 ring-inset {{ $class }}">
                                            {{ $pengaduan->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <a href="{{ route('pengaduan.show', $pengaduan) }}" class="inline-flex items-center text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 transition">
                                            <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.43 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            Detail & Tindak Lanjut
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-gray-100 dark:border-gray-800 px-6 py-4 bg-gray-50/30 dark:bg-gray-900/20">
                    {{ $pengaduans->appends(request()->input())->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
