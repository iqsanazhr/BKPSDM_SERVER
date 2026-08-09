<x-app-layout>
    <x-slot name="header">
        {{ __('Tambah Tamu Baru') }}
    </x-slot>

    <div class="max-w-xl mx-auto space-y-6">
        <!-- Form Card Container -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">
            <div class="border-b border-gray-100 dark:border-gray-800/80 px-6 py-5 bg-gray-50/50 dark:bg-gray-900/50">
                <h3 class="text-base font-bold text-gray-900 dark:text-white heading-font">Informasi Profil Tamu</h3>
                <p class="text-xs text-gray-500 mt-1">Masukkan data identitas tamu secara lengkap</p>
            </div>

            <div class="p-6 sm:p-8">
                <form method="POST" action="{{ route('tamu.store') }}" class="space-y-6"
                    x-data="{
                        jenisTamu: '{{ old('jenis_tamu', 'asn') }}',
                        nama: '{{ old('nama') }}',
                        nip: '{{ old('nip') }}',
                        instansi_opd: '{{ old('instansi_opd') }}'
                    }"
                    @click.away="showDropdown = false"
                >
                    @csrf

                    <!-- Jenis Tamu Radio Buttons -->
                    <div class="space-y-2 pb-4 border-b border-gray-100 dark:border-gray-800">
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Kategori Tamu</label>
                        <div class="flex gap-4">
                            <label class="relative flex cursor-pointer rounded-lg border bg-white p-3 shadow-sm focus:outline-none dark:border-gray-700 dark:bg-gray-900" :class="jenisTamu === 'asn' ? 'border-indigo-500 ring-1 ring-indigo-500' : 'border-gray-300'">
                                <input type="radio" name="jenis_tamu" value="asn" x-model="jenisTamu" class="sr-only">
                                <span class="flex items-center">
                                    <span class="flex flex-col">
                                        <span class="block text-sm font-medium text-gray-900 dark:text-gray-100">ASN / Pegawai Instansi</span>
                                    </span>
                                </span>
                                <svg class="h-5 w-5 text-indigo-600 ml-3" :class="jenisTamu === 'asn' ? 'block' : 'hidden'" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                </svg>
                            </label>
                            
                            <label class="relative flex cursor-pointer rounded-lg border bg-white p-3 shadow-sm focus:outline-none dark:border-gray-700 dark:bg-gray-900" :class="jenisTamu === 'umum' ? 'border-indigo-500 ring-1 ring-indigo-500' : 'border-gray-300'">
                                <input type="radio" name="jenis_tamu" value="umum" x-model="jenisTamu" class="sr-only">
                                <span class="flex items-center">
                                    <span class="flex flex-col">
                                        <span class="block text-sm font-medium text-gray-900 dark:text-gray-100">Masyarakat Umum</span>
                                    </span>
                                </span>
                                <svg class="h-5 w-5 text-indigo-600 ml-3" :class="jenisTamu === 'umum' ? 'block' : 'hidden'" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                </svg>
                            </label>
                        </div>
                    </div>

                    <!-- Pencarian otomatis telah dinonaktifkan -->

                    <!-- Nama -->
                    <div class="space-y-1.5">
                        <label for="nama" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input id="nama" name="nama" type="text" x-model="nama" required class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm">
                        @if($errors->has('nama'))
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('nama') }}</p>
                        @endif
                    </div>

                    <!-- NIP -->
                    <div class="space-y-1.5" x-show="jenisTamu === 'asn'" x-transition>
                        <label for="nip" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">NIP <span class="text-rose-500">*</span></label>
                        <input id="nip" name="nip" type="text" x-model="nip" :required="jenisTamu === 'asn'" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm font-mono">
                        @if($errors->has('nip'))
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('nip') }}</p>
                        @endif
                    </div>

                    <!-- Instansi / OPD -->
                    <div class="space-y-1.5">
                        <label for="instansi_opd" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Instansi / OPD / Perusahaan</label>
                        <input id="instansi_opd" name="instansi_opd" type="text" x-model="instansi_opd" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm">
                        <p class="text-[11px] text-gray-500 mt-1" x-show="jenisTamu === 'asn'" x-transition>💡 Anda dapat mengedit nama instansi secara manual jika ASN tersebut sudah dimutasi (Database belum update).</p>
                        @if($errors->has('instansi_opd'))
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('instansi_opd') }}</p>
                        @endif
                    </div>

                    <!-- No HP -->
                    <div class="space-y-1.5">
                        <label for="no_hp" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Nomor HP / WhatsApp <span class="text-rose-500">*</span></label>
                        <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp') }}" required class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm font-mono">
                        @if($errors->has('no_hp'))
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('no_hp') }}</p>
                        @endif
                    </div>

                    <!-- Alamat -->
                    <div class="space-y-1.5">
                        <label for="alamat" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Alamat Lengkap</label>
                        <textarea id="alamat" name="alamat" rows="4" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm">{{ old('alamat') }}</textarea>
                        @if($errors->has('alamat'))
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->first('alamat') }}</p>
                        @endif
                    </div>

                    <!-- Actions Buttons -->
                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100 dark:border-gray-800">
                        <a href="{{ route('tamu.index') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-xs font-semibold text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition">
                            Simpan Tamu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
