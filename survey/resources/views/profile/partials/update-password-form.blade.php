<section>
    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <div class="space-y-1.5">
            <label for="update_password_current_password" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Password Saat Ini</label>
            <input id="update_password_current_password" name="current_password" type="password" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm" autocomplete="current-password" />
            @if($errors->updatePassword->has('current_password'))
                <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->updatePassword->first('current_password') }}</p>
            @endif
        </div>

        <div class="space-y-1.5">
            <label for="update_password_password" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Password Baru</label>
            <input id="update_password_password" name="password" type="password" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm" autocomplete="new-password" />
            @if($errors->updatePassword->has('password'))
                <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->updatePassword->first('password') }}</p>
            @endif
        </div>

        <div class="space-y-1.5">
            <label for="update_password_password_confirmation" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Konfirmasi Password Baru</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm" autocomplete="new-password" />
            @if($errors->updatePassword->has('password_confirmation'))
                <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $errors->updatePassword->first('password_confirmation') }}</p>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-4">
            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-indigo-500 transition">
                Update Password
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-semibold text-emerald-600 dark:text-emerald-400"
                >Berhasil diperbarui.</p>
            @endif
        </div>
    </form>
</section>
