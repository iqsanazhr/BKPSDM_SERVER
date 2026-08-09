<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('asn-users.index') }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            </a>
            {{ __('Tambah Akun ASN Layanan Online') }}
        </div>
    </x-slot>

    <div class="max-w-4xl">
        <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">
            <div class="p-6 sm:p-8">
                <form method="POST" action="{{ route('asn-users.store') }}" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- NIP -->
                        <div>
                            <label for="nip" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">NIP (Nomor Induk Pegawai) <span class="text-rose-500">*</span></label>
                            <div class="mt-2">
                                <input type="text" name="nip" id="nip" value="{{ old('nip') }}" placeholder="Contoh: 198501012010011001" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 py-2.5 px-3 text-sm text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500/20" required>
                                @error('nip') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <!-- Nama Lengkap -->
                        <div>
                            <label for="nama" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Nama Lengkap ASN <span class="text-rose-500">*</span></label>
                            <div class="mt-2">
                                <input type="text" name="nama" id="nama" value="{{ old('nama') }}" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 py-2.5 px-3 text-sm text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500/20" required>
                                @error('nama') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Email</label>
                            <div class="mt-2">
                                <input type="email" name="email" id="email" value="{{ old('email') }}" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 py-2.5 px-3 text-sm text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500/20">
                                @error('email') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <!-- Instansi / OPD -->
                        <div>
                            <label for="instansi_opd" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Instansi / Unit Kerja (OPD)</label>
                            <div class="mt-2">
                                <input type="text" name="instansi_opd" id="instansi_opd" value="{{ old('instansi_opd', 'BKPSDM Banjarnegara') }}" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 py-2.5 px-3 text-sm text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500/20">
                                @error('instansi_opd') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Password <span class="text-rose-500">*</span></label>
                            <div class="mt-2">
                                <input type="password" name="password" id="password" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 py-2.5 px-3 text-sm text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500/20" required>
                                <p class="mt-1 text-[11px] text-gray-500">Password awal bawaan biasa menggunakan: <code>password123</code></p>
                                @error('password') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <!-- Konfirmasi Password -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Konfirmasi Password <span class="text-rose-500">*</span></label>
                            <div class="mt-2">
                                <input type="password" name="password_confirmation" id="password_confirmation" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 py-2.5 px-3 text-sm text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500/20" required>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Kontak & WA -->
                    <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-800">
                        <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Informasi Kontak & Integrasi WhatsApp</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="no_hp" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Nomor WhatsApp / HP</label>
                                <div class="mt-2">
                                    <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 08123456789" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 py-2.5 px-3 text-sm text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500/20">
                                    @error('no_hp') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div>
                                <label for="wa_id" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">ID WhatsApp (Meta WA / @lid)</label>
                                <div class="mt-2">
                                    <input type="text" name="wa_id" id="wa_id" value="{{ old('wa_id') }}" placeholder="Contoh: 628123456789 atau @lid" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 py-2.5 px-3 text-sm text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500/20">
                                    <p class="mt-1 text-[11px] text-gray-500">ID unik WhatsApp perangkat saat fitur TAUTKAN WA diaktifkan.</p>
                                    @error('wa_id') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-end gap-x-4 pt-6 border-t border-gray-100 dark:border-gray-800">
                        <a href="{{ route('asn-users.index') }}" class="text-sm font-semibold leading-6 text-gray-900 dark:text-white hover:text-gray-700 dark:hover:text-gray-300">Batal</a>
                        <button type="submit" class="rounded-lg bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition">
                            Simpan Akun ASN
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
