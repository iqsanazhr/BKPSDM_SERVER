<x-app-layout>
    <x-slot name="header">
        {{ __('Database Tamu') }}
    </x-slot>

    <div class="space-y-6">

        <!-- Admin Master Data Saving Settings Card -->
        @hasanyrole('Super Admin|Admin|Resepsionis')
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-800 space-y-4">
            <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-3">
                <div class="flex items-center gap-2">
                    <span class="p-2 bg-indigo-50 dark:bg-indigo-950/50 text-indigo-600 dark:text-indigo-400 rounded-xl">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-gray-900 dark:text-white">Pengaturan Otomatisasi Simpan Master Data Tamu Baru</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Atur apakah tamu baru saat submit kunjungan (Web Admin, Android App, & Form Onsite) otomatis disimpan ke Master Data Tamu ini.</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Toggle Simpan Tamu ASN -->
                <form method="POST" action="{{ route('tamu.toggle-save-settings') }}" class="p-4 rounded-xl border border-gray-150 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-950/50 flex items-center justify-between gap-3">
                    @csrf
                    <input type="hidden" name="save_tamu_asn" value="{{ $saveTamuAsn ? '0' : '1' }}">
                    <div class="space-y-0.5">
                        <div class="text-xs font-bold text-gray-900 dark:text-white flex items-center gap-1.5">
                            📌 <span>Simpan Data Tamu Baru (ASN)</span>
                        </div>
                        <p class="text-[11px] text-gray-500">Otomatis simpan profil ASN baru ke tabel Master Tamu saat buat kunjungan.</p>
                    </div>
                    <button type="submit" class="shrink-0 px-3.5 py-1.5 rounded-lg text-xs font-extrabold transition shadow-xs cursor-pointer {{ $saveTamuAsn ? 'bg-emerald-600 hover:bg-emerald-700 text-white' : 'bg-gray-300 dark:bg-gray-800 text-gray-700 dark:text-gray-300' }}">
                        {{ $saveTamuAsn ? 'ON (Simpan)' : 'OFF (Bypass)' }}
                    </button>
                </form>

                <!-- Toggle Simpan Tamu Umum -->
                <form method="POST" action="{{ route('tamu.toggle-save-settings') }}" class="p-4 rounded-xl border border-gray-150 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-950/50 flex items-center justify-between gap-3">
                    @csrf
                    <input type="hidden" name="save_tamu_umum" value="{{ $saveTamuUmum ? '0' : '1' }}">
                    <div class="space-y-0.5">
                        <div class="text-xs font-bold text-gray-900 dark:text-white flex items-center gap-1.5">
                            👥 <span>Simpan Data Tamu Baru (Tamu Umum)</span>
                        </div>
                        <p class="text-[11px] text-gray-500">Otomatis simpan profil Tamu Umum baru ke tabel Master Tamu saat buat kunjungan.</p>
                    </div>
                    <button type="submit" class="shrink-0 px-3.5 py-1.5 rounded-lg text-xs font-extrabold transition shadow-xs cursor-pointer {{ $saveTamuUmum ? 'bg-emerald-600 hover:bg-emerald-700 text-white' : 'bg-gray-300 dark:bg-gray-800 text-gray-700 dark:text-gray-300' }}">
                        {{ $saveTamuUmum ? 'ON (Simpan)' : 'OFF (Bypass)' }}
                    </button>
                </form>
            </div>
        </div>
        @endhasanyrole

        <!-- Table Card -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">
            <!-- Table Header / Actions bar -->
            <div class="border-b border-gray-150 dark:border-gray-800/80 px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gray-50/50 dark:bg-gray-900/50">
                <form action="{{ route('tamu.index') }}" method="GET" class="relative w-full sm:max-w-xs">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-4.5 w-4.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.637 10.637z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari data tamu..." class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 py-2 pl-10 pr-3 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500/20 focus:outline-none transition">
                </form>

                @hasanyrole('Super Admin|Resepsionis')
                <div>
                    <a href="{{ route('tamu.create') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition">
                        <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Tambah Tamu
                    </a>
                </div>
                @endhasanyrole
            </div>

            <!-- Table content -->
            @if($tamus->isEmpty())
                <div class="py-16 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                    </svg>
                    <p class="mt-4 text-xs font-semibold text-gray-500 dark:text-gray-400">Tidak ada data tamu ditemukan.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-800/40 border-b border-gray-100 dark:border-gray-800 text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                <th class="px-6 py-3.5 whitespace-nowrap">Nama Lengkap</th>
                                <th class="px-6 py-3.5 whitespace-nowrap">NIP</th>
                                <th class="px-6 py-3.5 whitespace-nowrap">Instansi / OPD</th>
                                <th class="px-6 py-3.5 whitespace-nowrap">No. HP</th>
                                <th class="px-6 py-3.5 whitespace-nowrap">Alamat</th>
                                @hasanyrole('Super Admin|Resepsionis')
                                <th class="px-6 py-3.5 text-right">Aksi</th>
                                @endhasanyrole
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800/60 text-sm text-gray-700 dark:text-gray-300">
                            @foreach($tamus as $tamu)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/20 transition">
                                    <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-950 dark:text-white">
                                        {{ $tamu->nama }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400 font-medium">
                                        {{ $tamu->nip ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400 font-medium">
                                        {{ $tamu->instansi_opd ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400 font-mono text-xs">
                                        {{ $tamu->no_hp }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-400 max-w-xs truncate font-medium">
                                        {{ $tamu->alamat ?? '-' }}
                                    </td>
                                    @hasanyrole('Super Admin|Resepsionis')
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="flex items-center justify-end gap-3">
                                            <a href="{{ route('tamu.edit', $tamu) }}" class="inline-flex items-center text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 transition">
                                                <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.83 20.013a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                                                </svg>
                                                Edit
                                            </a>
                                            <form action="{{ route('tamu.destroy', $tamu) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" @click="$dispatch('open-confirm', { title: 'Hapus Data Tamu', message: 'Apakah Anda yakin ingin menghapus data tamu ini? Data yang telah dihapus tidak dapat dikembalikan.', confirmText: 'Hapus Tamu', type: 'danger', formElement: $el.closest('form') })" class="inline-flex items-center text-xs font-semibold text-rose-600 dark:text-rose-400 hover:text-rose-500 transition">
                                                    <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    @endhasanyrole
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-gray-100 dark:border-gray-800 px-6 py-4 bg-gray-50/30 dark:bg-gray-900/20">
                    {{ $tamus->appends(request()->input())->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
