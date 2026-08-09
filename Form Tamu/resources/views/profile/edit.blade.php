<x-app-layout>
    <x-slot name="header">
        {{ __('Pengaturan Profil') }}
    </x-slot>

    <div class="space-y-6">
        <div class="max-w-xl mx-auto space-y-6">
            <!-- Update Profile Info Card -->
            <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">
                <div class="border-b border-gray-100 dark:border-gray-800/80 px-6 py-5 bg-gray-50/50 dark:bg-gray-900/50">
                    <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font">Informasi Profil</h3>
                    <p class="text-xs text-gray-500 mt-1">Perbarui informasi profil dan alamat email akun Anda.</p>
                </div>
                <div class="p-6 sm:p-8">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password Card -->
            <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">
                <div class="border-b border-gray-100 dark:border-gray-800/80 px-6 py-5 bg-gray-50/50 dark:bg-gray-900/50">
                    <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font">Ubah Password</h3>
                    <p class="text-xs text-gray-500 mt-1">Pastikan akun Anda menggunakan kata sandi yang panjang dan acak agar tetap aman.</p>
                </div>
                <div class="p-6 sm:p-8">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete Account Card -->
            <div class="rounded-xl border border-rose-200 dark:border-rose-900/50 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">
                <div class="border-b border-rose-100 dark:border-rose-900/50 px-6 py-5 bg-rose-50/50 dark:bg-rose-950/20">
                    <h3 class="text-base font-bold text-rose-600 dark:text-rose-400 heading-font">Hapus Akun</h3>
                    <p class="text-xs text-rose-500 mt-1">Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen.</p>
                </div>
                <div class="p-6 sm:p-8">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
