<section class="space-y-6">
    <div class="text-sm text-rose-600/80 dark:text-rose-400/80 font-medium">
        {{ __('Perhatian: Tindakan ini tidak dapat dibatalkan. Pastikan Anda mengunduh semua data atau informasi yang ingin Anda pertahankan sebelum menghapus akun ini.') }}
    </div>

    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex items-center justify-center rounded-lg bg-rose-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-rose-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-600 transition"
    >
        <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
        </svg>
        {{ __('Hapus Akun Permanen') }}
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 sm:p-8 border border-rose-200 dark:border-rose-900 bg-white dark:bg-gray-900 rounded-xl">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-gray-950 dark:text-white heading-font">
                {{ __('Apakah Anda yakin ingin menghapus akun ini?') }}
            </h2>

            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400 font-medium">
                {{ __('Setelah dihapus, akun Anda beserta semua sumber daya dan datanya akan hilang selamanya. Silakan masukkan password Anda untuk mengkonfirmasi bahwa Anda benar-benar ingin menghapus akun ini.') }}
            </p>

            <div class="mt-6 space-y-1.5">
                <label for="password" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider sr-only">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="block w-full sm:w-3/4 rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-rose-500 focus:ring-rose-500/20 focus:outline-none transition shadow-sm"
                    placeholder="{{ __('Password Saat Ini') }}"
                />

                @if($errors->userDeletion->has('password'))
                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->userDeletion->first('password') }}</p>
                @endif
            </div>

            <div class="mt-8 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')" class="inline-flex items-center justify-center rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-xs font-semibold text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                    {{ __('Batal') }}
                </button>

                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-rose-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-rose-500 transition">
                    {{ __('Konfirmasi Hapus Akun') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
