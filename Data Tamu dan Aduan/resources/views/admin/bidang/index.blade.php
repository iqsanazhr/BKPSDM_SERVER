<x-app-layout>
    <x-slot name="header">
        {{ __('Kelola Bidang / Unit Kerja') }}
    </x-slot>

    <div class="space-y-6">

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-50 dark:bg-indigo-950/30">
                        <svg class="h-5 w-5 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $bidangs->count() }}</p>
                        <p class="text-xs text-gray-500 font-medium">Total Bidang</p>
                    </div>
                </div>
            </div>
            <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-50 dark:bg-emerald-950/30">
                        <svg class="h-5 w-5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $bidangs->where('is_active', true)->count() }}</p>
                        <p class="text-xs text-gray-500 font-medium">Bidang Aktif</p>
                    </div>
                </div>
            </div>
            <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-50 dark:bg-amber-950/30">
                        <svg class="h-5 w-5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalPegawai }}</p>
                        <p class="text-xs text-gray-500 font-medium">Total Pegawai</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Table Card --}}
        <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">
            <!-- Header -->
            <div class="border-b border-gray-150 dark:border-gray-800/80 px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gray-50/50 dark:bg-gray-900/50">
                <div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Daftar Bidang / Unit Kerja</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Kelola struktur organisasi bidang dan kepala bidang</p>
                </div>
                <div>
                    <button type="button" onclick="document.getElementById('modal-create').classList.remove('hidden')" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-700 bg-theme-primary px-4 py-2 text-xs font-bold text-white shadow-md transition cursor-pointer">
                        <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        Tambah Bidang
                    </button>
                </div>
            </div>

            <!-- Table -->
            @if($bidangs->isEmpty())
                <div class="py-16 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                    <p class="mt-4 text-xs font-semibold text-gray-500 dark:text-gray-400">Belum ada data bidang.</p>
                    <p class="text-xs text-gray-400 mt-1">Klik "Tambah Bidang" untuk menambahkan bidang baru.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-800/40 border-b border-gray-100 dark:border-gray-800 text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                <th class="px-6 py-3.5 whitespace-nowrap w-10">#</th>
                                <th class="px-6 py-3.5 whitespace-nowrap">Nama Bidang</th>
                                <th class="px-6 py-3.5 whitespace-nowrap">Kepala Bidang</th>
                                <th class="px-6 py-3.5 whitespace-nowrap text-center">Jumlah Pegawai</th>
                                <th class="px-6 py-3.5 whitespace-nowrap text-center">Status</th>
                                <th class="px-6 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800/60 text-sm text-gray-700 dark:text-gray-300">
                            @foreach($bidangs as $index => $bidang)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/20 transition">
                                    <td class="px-6 py-4 text-xs text-gray-400 font-mono">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 text-xs font-bold">
                                                {{ strtoupper(substr($bidang->nama_bidang, 0, 2)) }}
                                            </div>
                                            <div>
                                                <div class="font-bold text-gray-950 dark:text-white">{{ $bidang->nama_bidang }}</div>
                                                <div class="text-[10px] text-gray-400 mt-0.5">ID: {{ $bidang->id }} · Dibuat {{ $bidang->created_at->format('d M Y') }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($bidang->kepalaBidang)
                                            <div class="font-semibold text-gray-700 dark:text-gray-300">{{ $bidang->kepalaBidang->nama }}</div>
                                            <div class="text-[11px] text-gray-500 mt-0.5">{{ $bidang->kepalaBidang->jabatan ?? 'Kepala Bidang' }}</div>
                                        @else
                                            <span class="text-xs text-gray-400 italic">Belum ditentukan</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="inline-flex items-center rounded-md bg-sky-50 dark:bg-sky-900/30 px-2.5 py-1 text-xs font-bold text-sky-700 dark:text-sky-400 ring-1 ring-inset ring-sky-600/20">
                                            {{ $bidang->pegawais_count }} orang
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <form action="{{ route('admin.bidang.toggle', $bidang) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" title="Klik untuk toggle status">
                                                @if($bidang->is_active)
                                                    <span class="inline-flex items-center rounded-md bg-emerald-50 dark:bg-emerald-900/30 px-2 py-1 text-[11px] font-medium text-emerald-700 dark:text-emerald-400 ring-1 ring-inset ring-emerald-600/20 cursor-pointer hover:bg-emerald-100 transition">Aktif</span>
                                                @else
                                                    <span class="inline-flex items-center rounded-md bg-gray-50 dark:bg-gray-800 px-2 py-1 text-[11px] font-medium text-gray-600 dark:text-gray-400 ring-1 ring-inset ring-gray-500/10 cursor-pointer hover:bg-gray-100 transition">Nonaktif</span>
                                                @endif
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="flex items-center justify-end gap-3">
                                            <button type="button" onclick="openStaffModal({{ $bidang->id }}, '{{ addslashes($bidang->nama_bidang) }}')" class="inline-flex items-center text-xs font-semibold text-sky-600 dark:text-sky-400 hover:text-sky-500 transition">
                                                <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" /></svg>
                                                Staff
                                            </button>
                                            <button type="button" onclick="openEditModal({{ $bidang->id }}, '{{ addslashes($bidang->nama_bidang) }}', {{ $bidang->kepala_bidang_id ?? 'null' }}, {{ $bidang->is_active ? 'true' : 'false' }})" class="inline-flex items-center text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 transition">
                                                <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.83 20.013a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" /></svg>
                                                Edit
                                            </button>
                                            <form action="{{ route('admin.bidang.destroy', $bidang) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" @click="$dispatch('open-confirm', { title: 'Hapus Bidang', message: 'Apakah Anda yakin ingin menghapus bidang &quot;{{ addslashes($bidang->nama_bidang) }}&quot;? Pegawai yang terkait tidak akan terhapus namun relasi bidangnya akan dilepas.', confirmText: 'Hapus Bidang', type: 'danger', formElement: $el.closest('form') })" class="inline-flex items-center text-xs font-semibold text-rose-600 dark:text-rose-400 hover:text-rose-500 transition">
                                                    <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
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
            @endif
        </div>
    </div>

    {{-- Modal: Tambah Bidang --}}
    <div id="modal-create" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm" onclick="if(event.target===this) this.classList.add('hidden')">
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-2xl w-full max-w-lg border border-gray-200 dark:border-gray-800 overflow-visible" onclick="event.stopPropagation()">
            <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900/50 rounded-t-2xl">
                <h3 class="text-base font-bold text-gray-900 dark:text-white">Tambah Bidang Baru</h3>
                <p class="text-xs text-gray-500 mt-0.5">Isi data bidang / unit kerja baru</p>
            </div>
            <form action="{{ route('admin.bidang.store') }}" method="POST">
                @csrf
                <div class="p-6 space-y-4">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Nama Bidang <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_bidang" required placeholder="Contoh: Bidang Pengembangan SDM" class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 sm:py-3 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm">
                    </div>
                    
                    <!-- Kepala Bidang (Custom Floating Popover Dropdown) -->
                    <div class="space-y-1.5" x-data="{
                        openKepala: false,
                        selectedKepala: '',
                        selectedKepalaLabel: '-- Pilih Kepala Bidang (Opsional) --'
                    }">
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Kepala Bidang</label>
                        <input type="hidden" name="kepala_bidang_id" :value="selectedKepala">
                        <div class="relative">
                            <button type="button" @click="openKepala = !openKepala" @click.outside="openKepala = false"
                                    class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 sm:py-3 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                                <span class="text-sm font-semibold truncate text-gray-900 dark:text-white" x-text="selectedKepalaLabel"></span>
                                <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="openKepala ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="openKepala"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                                 class="absolute z-50 w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 max-h-60 overflow-y-auto space-y-0.5"
                                 style="display: none;">
                                <div @click="selectedKepala = ''; selectedKepalaLabel = '-- Pilih Kepala Bidang (Opsional) --'; openKepala = false;"
                                     class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 transition flex items-center justify-between cursor-pointer">
                                    <span>-- Pilih Kepala Bidang (Opsional) --</span>
                                    <svg x-show="selectedKepala === ''" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                @foreach($pegawais as $pegawai)
                                    <div @click="selectedKepala = '{{ $pegawai->id }}'; selectedKepalaLabel = '{{ addslashes($pegawai->nama) }} {{ $pegawai->jabatan ? '- '.addslashes($pegawai->jabatan) : '' }}'; openKepala = false;"
                                         class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                        <span>{{ $pegawai->nama }} {{ $pegawai->jabatan ? '- '.$pegawai->jabatan : '' }}</span>
                                        <svg x-show="selectedKepala == '{{ $pegawai->id }}'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <p class="text-[11px] text-gray-500 mt-1 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.516 0c.85.493 1.508 1.333 1.508 2.316V18"/></svg>
                            <span>Pilih dari daftar pegawai yang sudah terdaftar di database</span>
                        </p>
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-800 flex justify-end gap-3 bg-gray-50/30 dark:bg-gray-900/30 rounded-b-2xl">
                    <button type="button" onclick="document.getElementById('modal-create').classList.add('hidden')" class="inline-flex items-center justify-center rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2 text-xs font-bold text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 transition">
                        Batal
                    </button>
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-700 bg-theme-primary px-5 py-2 text-xs font-bold text-white shadow-md transition cursor-pointer">
                        Simpan Bidang
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal: Edit Bidang (Custom Floating Popovers) --}}
    <div id="modal-edit" 
         x-data="{
             isOpen: false,
             actionUrl: '',
             nama: '',
             kepalaId: '',
             kepalaLabel: '-- Pilih Kepala Bidang (Opsional) --',
             openKepala: false,
             isActive: '1',
             openStatus: false,
             pegawaiMap: {{ json_encode($pegawais->mapWithKeys(fn($p) => [$p->id => $p->nama . ($p->jabatan ? ' - ' . $p->jabatan : '')])) }},
             initEdit(id, namaVal, kId, activeVal) {
                 this.actionUrl = '/admin/bidang/' + id;
                 this.nama = namaVal;
                 this.kepalaId = kId || '';
                 this.kepalaLabel = (kId && this.pegawaiMap[kId]) ? this.pegawaiMap[kId] : '-- Pilih Kepala Bidang (Opsional) --';
                 this.isActive = (activeVal === true || activeVal === 1 || activeVal === '1') ? '1' : '0';
                 this.isOpen = true;
             }
         }"
         @open-edit-bidang.window="initEdit($event.detail.id, $event.detail.nama, $event.detail.kepalaId, $event.detail.isActive)"
         x-show="isOpen"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
         style="display: none;">
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-2xl w-full max-w-lg border border-gray-200 dark:border-gray-800 overflow-visible" @click.outside="isOpen = false">
            <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900/50 rounded-t-2xl">
                <h3 class="text-base font-bold text-gray-900 dark:text-white">Edit Bidang</h3>
                <p class="text-xs text-gray-500 mt-0.5">Perbarui data bidang / unit kerja</p>
            </div>
            <form :action="actionUrl" method="POST">
                @csrf
                @method('PUT')
                <div class="p-6 space-y-4">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Nama Bidang <span class="text-rose-500">*</span></label>
                        <input type="text" id="edit-nama" name="nama_bidang" x-model="nama" required class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 sm:py-3 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm">
                    </div>
                    
                    <!-- Edit Kepala Bidang (Custom Floating Popover Dropdown) -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Kepala Bidang</label>
                        <input type="hidden" name="kepala_bidang_id" :value="kepalaId">
                        <div class="relative">
                            <button type="button" @click="openKepala = !openKepala" @click.outside="openKepala = false"
                                    class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 sm:py-3 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                                <span class="text-sm font-semibold truncate text-gray-900 dark:text-white" x-text="kepalaLabel"></span>
                                <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="openKepala ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="openKepala"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                                 class="absolute z-50 w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 max-h-60 overflow-y-auto space-y-0.5"
                                 style="display: none;">
                                <div @click="kepalaId = ''; kepalaLabel = '-- Pilih Kepala Bidang (Opsional) --'; openKepala = false;"
                                     class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 transition flex items-center justify-between cursor-pointer">
                                    <span>-- Pilih Kepala Bidang (Opsional) --</span>
                                    <svg x-show="kepalaId === ''" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                @foreach($pegawais as $pegawai)
                                    <div @click="kepalaId = '{{ $pegawai->id }}'; kepalaLabel = '{{ addslashes($pegawai->nama) }} {{ $pegawai->jabatan ? '- '.addslashes($pegawai->jabatan) : '' }}'; openKepala = false;"
                                         class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                        <span>{{ $pegawai->nama }} {{ $pegawai->jabatan ? '- '.$pegawai->jabatan : '' }}</span>
                                        <svg x-show="kepalaId == '{{ $pegawai->id }}'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    
                    <!-- Edit Status (Custom Floating Popover Dropdown) -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Status</label>
                        <input type="hidden" name="is_active" :value="isActive">
                        <div class="relative">
                            <button type="button" @click="openStatus = !openStatus" @click.outside="openStatus = false"
                                    class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 sm:py-3 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                                <span class="text-sm font-semibold truncate text-gray-900 dark:text-white" x-text="isActive === '1' ? 'Aktif' : 'Nonaktif'"></span>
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
                                <div @click="isActive = '1'; openStatus = false;"
                                     class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                    <span class="text-emerald-600 dark:text-emerald-400 font-bold">Aktif</span>
                                    <svg x-show="isActive === '1'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div @click="isActive = '0'; openStatus = false;"
                                     class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                    <span class="text-rose-600 dark:text-rose-400 font-bold">Nonaktif</span>
                                    <svg x-show="isActive === '0'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-800 flex justify-end gap-3 bg-gray-50/30 dark:bg-gray-900/30 rounded-b-2xl">
                    <button type="button" @click="isOpen = false" class="inline-flex items-center justify-center rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2 text-xs font-bold text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 transition">
                        Batal
                    </button>
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-700 bg-theme-primary px-5 py-2 text-xs font-bold text-white shadow-md transition cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal: Kelola Staff Bidang --}}
    <div id="modal-staff" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm" onclick="if(event.target===this) this.classList.add('hidden')">
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-2xl w-full max-w-xl border border-gray-200 dark:border-gray-800 overflow-hidden" onclick="event.stopPropagation()">
            <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900/50">
                <h3 class="text-base font-bold text-gray-900 dark:text-white">
                    <svg class="inline h-5 w-5 mr-1 text-sky-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" /></svg>
                    Kelola Anggota Staff
                </h3>
                <p class="text-xs text-gray-500 mt-0.5" id="staff-modal-subtitle">Pilih pegawai yang menjadi anggota bidang ini</p>
            </div>
            <form id="form-staff" method="POST">
                @csrf
                @method('PUT')
                <div class="p-6 space-y-4">
                    {{-- Search --}}
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                        <input type="text" id="staff-search" placeholder="Cari nama pegawai..." oninput="filterStaffList()" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 pl-10 pr-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-sky-500 focus:outline-none transition shadow-sm">
                    </div>

                    {{-- Counter --}}
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-500">Terpilih: <span id="staff-count" class="font-bold text-sky-600">0</span> orang</span>
                        <span class="text-[10px] text-amber-600 dark:text-amber-400 font-medium">⚠️ 1 orang hanya bisa di 1 bidang</span>
                    </div>

                    {{-- Staff List --}}
                    <div id="staff-list" class="max-h-72 overflow-y-auto space-y-1 rounded-lg border border-gray-200 dark:border-gray-800 p-2">
                        @foreach($allUsers as $staffUser)
                            <label data-user-id="{{ $staffUser->id }}" data-name="{{ strtolower($staffUser->name) }}" data-bidang="{{ $staffUser->bidang_id }}" class="staff-item flex items-center gap-3 rounded-lg px-3 py-2.5 hover:bg-gray-50 dark:hover:bg-gray-800/40 cursor-pointer transition group">
                                <input type="checkbox" name="staff_ids[]" value="{{ $staffUser->id }}" onchange="updateStaffCount()" class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 text-sky-600 focus:ring-sky-500 transition">
                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $staffUser->name }}</div>
                                    <div class="text-[11px] text-gray-500 flex items-center gap-2">
                                        <span>{{ $staffUser->getRoleNames()->first() ?? 'Pegawai' }}</span>
                                        @if($staffUser->bidang)
                                            <span class="text-amber-600 dark:text-amber-400">· {{ $staffUser->bidang->nama_bidang }}</span>
                                        @else
                                            <span class="text-gray-400">· Belum ada bidang</span>
                                        @endif
                                    </div>
                                </div>
                                @if($staffUser->bidang)
                                    <span class="staff-bidang-badge hidden shrink-0 inline-flex items-center rounded-md bg-amber-50 dark:bg-amber-900/30 px-1.5 py-0.5 text-[10px] font-medium text-amber-700 dark:text-amber-400 ring-1 ring-inset ring-amber-600/20" data-other-bidang="true">
                                        Bidang lain
                                    </span>
                                @endif
                            </label>
                        @endforeach
                    </div>

                    @if($allUsers->isEmpty())
                        <p class="text-xs text-gray-400 text-center py-4">Tidak ada data pegawai yang tersedia.</p>
                    @endif
                </div>
                <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-800 flex justify-end gap-3 bg-gray-50/30 dark:bg-gray-900/30">
                    <button type="button" onclick="document.getElementById('modal-staff').classList.add('hidden')" class="inline-flex items-center justify-center rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2 text-xs font-semibold text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 transition">
                        Batal
                    </button>
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-700 bg-theme-primary px-5 py-2 text-xs font-bold text-white shadow-md transition cursor-pointer">
                        <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        Simpan Anggota Staff
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(id, nama, kepalaId, isActive) {
            window.dispatchEvent(new CustomEvent('open-edit-bidang', {
                detail: { id, nama, kepalaId, isActive }
            }));
        }

        function openStaffModal(bidangId, namaBidang) {
            document.getElementById('form-staff').action = '/admin/bidang/' + bidangId + '/staff';
            document.getElementById('staff-modal-subtitle').textContent = 'Pilih pegawai yang menjadi anggota "' + namaBidang + '"';
            document.getElementById('staff-search').value = '';

            // Reset semua checkbox
            document.querySelectorAll('#staff-list input[type="checkbox"]').forEach(cb => {
                cb.checked = false;
            });

            // Update badge "Bidang lain"
            document.querySelectorAll('.staff-item').forEach(item => {
                const userBidangId = item.dataset.bidang;
                const badge = item.querySelector('.staff-bidang-badge');
                if (badge) {
                    if (userBidangId && userBidangId != bidangId && userBidangId != 'null' && userBidangId !== '') {
                        badge.classList.remove('hidden');
                    } else {
                        badge.classList.add('hidden');
                    }
                }
                item.classList.remove('hidden');
            });

            // Load current staff via AJAX
            fetch('/admin/bidang/' + bidangId + '/staff-data')
                .then(res => res.json())
                .then(data => {
                    if (data.staff_ids) {
                        data.staff_ids.forEach(id => {
                            const cb = document.querySelector('#staff-list input[value="' + id + '"]');
                            if (cb) cb.checked = true;
                        });
                    }
                    updateStaffCount();
                })
                .catch(err => console.error('Failed to load staff:', err));

            document.getElementById('modal-staff').classList.remove('hidden');
            updateStaffCount();
        }

        function filterStaffList() {
            const query = document.getElementById('staff-search').value.toLowerCase();
            document.querySelectorAll('.staff-item').forEach(item => {
                const name = item.dataset.name;
                item.classList.toggle('hidden', !name.includes(query));
            });
        }

        function updateStaffCount() {
            const count = document.querySelectorAll('#staff-list input[type="checkbox"]:checked').length;
            document.getElementById('staff-count').textContent = count;
        }
    </script>

</x-app-layout>
