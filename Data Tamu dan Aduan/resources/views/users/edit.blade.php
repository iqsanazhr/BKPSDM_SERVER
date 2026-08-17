<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('users.index') }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            </a>
            {{ __('Edit Pengguna') }}
        </div>
    </x-slot>

    <div class="max-w-4xl">
        <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">
            <div class="p-6 sm:p-8">
                <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nama -->
                        <div>
                            <label for="name" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <div class="mt-2">
                                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 py-2.5 px-3 text-sm text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500/20" required>
                                @error('name') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <!-- Username -->
                        <div>
                            <label for="username" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Username <span class="text-rose-500">*</span></label>
                            <div class="mt-2">
                                <input type="text" name="username" id="username" value="{{ old('username', $user->username) }}" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 py-2.5 px-3 text-sm text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500/20" required>
                                @error('username') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Email <span class="text-rose-500">*</span></label>
                            <div class="mt-2">
                                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 py-2.5 px-3 text-sm text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500/20" required>
                                @error('email') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <!-- Role -->
                        <div>
                            <label for="role" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Role Pengguna <span class="text-rose-500">*</span></label>
                            <div class="mt-2">
                                <select name="role" id="role" class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-sm font-semibold text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm cursor-pointer" required>
                                    @php $currentRole = $user->roles->first()?->name; @endphp
                                    @foreach($roles as $role)
                                        <option value="{{ $role->name }}" {{ (old('role', $currentRole) == $role->name) ? 'selected' : '' }}>{{ $role->name }}</option>
                                    @endforeach
                                </select>
                                @error('role') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <!-- Status Aktif -->
                        <div class="md:col-span-2">
                            <div class="flex items-center gap-3">
                                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }} class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600">
                                <label for="is_active" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Akun Aktif (Dapat Login)</label>
                            </div>
                        </div>
                    </div>

                    <!-- Password Ganti -->
                    <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-800">
                        <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Ganti Password <span class="text-xs text-gray-400 font-normal ml-2">(Kosongkan jika tidak ingin mengubah password)</span></h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="password" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Password Baru</label>
                                <div class="mt-2">
                                    <input type="password" name="password" id="password" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 py-2.5 px-3 text-sm text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500/20">
                                    @error('password') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Konfirmasi Password Baru</label>
                                <div class="mt-2">
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 py-2.5 px-3 text-sm text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500/20">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Info Tambahan -->
                    <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-800">
                        <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Informasi Tambahan</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="bidang_id" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Bidang</label>
                                <div class="mt-2">
                                    <select name="bidang_id" id="bidang_id" class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-sm font-semibold text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm cursor-pointer">
                                        <option value="">Pilih Bidang (Opsional)...</option>
                                        @foreach($bidangs as $bidang)
                                            <option value="{{ $bidang->id }}" {{ old('bidang_id', $user->bidang_id) == $bidang->id ? 'selected' : '' }}>{{ $bidang->nama_bidang }}</option>
                                        @endforeach
                                    </select>
                                    @error('bidang_id') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div>
                                <label for="nip" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">NIP</label>
                                <div class="mt-2">
                                    <input type="text" name="nip" id="nip" value="{{ old('nip', $user->nip) }}" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 py-2.5 px-3 text-sm text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500/20">
                                    @error('nip') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div>
                                <label for="no_hp" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Nomor HP</label>
                                <div class="mt-2">
                                    <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 py-2.5 px-3 text-sm text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500/20">
                                    @error('no_hp') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div>
                                <label for="wa_id" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">ID WhatsApp / Meta WA (Tertaut)</label>
                                <div class="mt-2">
                                    <input type="text" name="wa_id" id="wa_id" value="{{ old('wa_id', $user->wa_id) }}" placeholder="Kosongkan jika ingin menghapus tautan WA" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-950 py-2.5 px-3 text-sm text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500/20">
                                    <p class="mt-1 text-[11px] text-gray-500 dark:text-gray-400">ID unik dari WhatsApp (misal: 628123456789 atau ID tersembunyi @lid). Kosongkan jika ingin memutus tautan akun dari HP lama.</p>
                                    @error('wa_id') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-end gap-x-4 pt-6 border-t border-gray-100 dark:border-gray-800">
                        <a href="{{ route('users.index') }}" class="text-sm font-semibold leading-6 text-gray-900 dark:text-white hover:text-gray-700 dark:hover:text-gray-300">Batal</a>
                        <button type="submit" class="rounded-lg bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
