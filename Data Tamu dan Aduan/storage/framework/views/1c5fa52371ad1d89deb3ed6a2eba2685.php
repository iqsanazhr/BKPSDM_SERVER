<li>
    <span class="text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest px-3 mb-2 block">Utama</span>
    <ul class="-mx-2 space-y-1">
        <li>
            <a href="<?php echo e(route('dashboard')); ?>" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition <?php echo e(request()->routeIs('dashboard') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium'); ?>">
                <svg class="h-6 w-6 shrink-0 <?php echo e(request()->routeIs('dashboard') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400'); ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                Dashboard
            </a>
        </li>
    </ul>
</li>

<li>
    <span class="text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest px-3 mb-2 block">Pelayanan Tamu</span>
    <ul class="-mx-2 space-y-1">
        <!-- Buku Tamu / Kunjungan -->
        <li>
            <a href="<?php echo e(route('kunjungan.index')); ?>" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition <?php echo e(request()->routeIs('kunjungan.*') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium'); ?>">
                <svg class="h-6 w-6 shrink-0 <?php echo e(request()->routeIs('kunjungan.*') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400'); ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                </svg>
                Buku Tamu / Kunjungan
            </a>
        </li>

        <!-- Display QR Code Tamu Onsite (Khusus Admin & Resepsionis) -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'Super Admin|Admin|Resepsionis')): ?>
        <li>
            <a href="<?php echo e(route('qr-tamu.index')); ?>" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition <?php echo e(request()->routeIs('qr-tamu.*') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium'); ?>">
                <svg class="h-6 w-6 shrink-0 <?php echo e(request()->routeIs('qr-tamu.*') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400'); ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5zM6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h1.5v1.5h-1.5v-1.5zM16.5 13.5h1.5v1.5h-1.5v-1.5zM15 15h1.5v1.5H15V15zM13.5 16.5h1.5v1.5h-1.5v-1.5zM16.5 16.5h1.5v1.5h-1.5v-1.5zM18 18h1.5v1.5H18V18zM15 18h1.5v1.5H15V18z" />
                </svg>
                Layar QR Tamu
            </a>
        </li>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Data Tamu -->
        <li>
            <a href="<?php echo e(route('tamu.index')); ?>" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition <?php echo e(request()->routeIs('tamu.*') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium'); ?>">
                <svg class="h-6 w-6 shrink-0 <?php echo e(request()->routeIs('tamu.*') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400'); ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                </svg>
                Database Tamu
            </a>
        </li>

        <!-- Janji Temu -->
        <li>
            <a href="<?php echo e(route('appointments.index')); ?>" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition <?php echo e(request()->routeIs('appointments.*') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium'); ?>">
                <svg class="h-6 w-6 shrink-0 <?php echo e(request()->routeIs('appointments.*') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400'); ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z" />
                </svg>
                Janji Temu / Appointment
            </a>
        </li>

        <!-- Workspace Konsultasi Online Staff -->
        <li>
            <a href="<?php echo e(route('staff.konsultasi.index')); ?>" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition <?php echo e(request()->routeIs('staff.konsultasi.*') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium'); ?>">
                <svg class="h-6 w-6 shrink-0 <?php echo e(request()->routeIs('staff.konsultasi.*') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400'); ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a.75.75 0 01-1.018-.802c.135-.826.43-1.63.856-2.355C3.89 16.368 3 14.28 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                </svg>
                Konsultasi Online (Chat)
            </a>
        </li>
    </ul>
</li>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'Super Admin|Kepala BKPSDM|Admin Bidang')): ?>
<li>
    <span class="text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest px-3 mb-2 block">Pengaduan & Analitik</span>
    <ul class="-mx-2 space-y-1">


        <!-- Laporan (Filtered by Roles) -->
        <li>
            <a href="<?php echo e(route('laporan.index')); ?>" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition <?php echo e(request()->routeIs('laporan.*') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium'); ?>">
                <svg class="h-6 w-6 shrink-0 <?php echo e(request()->routeIs('laporan.*') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400'); ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                Rekap & Laporan
            </a>
        </li>
    </ul>
</li>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'Super Admin|Admin|Admin Bidang|Kepala BKPSDM')): ?>
<li>
    <span class="text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest px-3 mb-2 block">Sistem & Pengaturan</span>
    <ul class="-mx-2 space-y-1">
        <li>
            <a href="<?php echo e(route('users.index')); ?>" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition <?php echo e(request()->routeIs('users.*') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium'); ?>">
                <svg class="h-6 w-6 shrink-0 <?php echo e(request()->routeIs('users.*') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400'); ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
                Kelola Pengguna
            </a>
        </li>
        <li>
            <a href="<?php echo e(route('asn-users.index')); ?>" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition <?php echo e(request()->routeIs('asn-users.*') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium'); ?>">
                <svg class="h-6 w-6 shrink-0 <?php echo e(request()->routeIs('asn-users.*') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400'); ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Akun ASN Layanan Online
            </a>
        </li>
        <li>
            <a href="<?php echo e(route('admin.bidang.index')); ?>" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition <?php echo e(request()->routeIs('admin.bidang.*') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium'); ?>">
                <svg class="h-6 w-6 shrink-0 <?php echo e(request()->routeIs('admin.bidang.*') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400'); ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                </svg>
                Kelola Bidang
            </a>
        </li>
        <li>
            <a href="<?php echo e(route('admin.layanan-online.kategori.index')); ?>" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition <?php echo e(request()->routeIs('admin.layanan-online.kategori.*') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium'); ?>">
                <svg class="h-6 w-6 shrink-0 <?php echo e(request()->routeIs('admin.layanan-online.kategori.*') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400'); ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.28z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Kelola Masalah
            </a>
        </li>
        <li>
            <a href="<?php echo e(route('admin.whatsapp.config')); ?>" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition <?php echo e(request()->routeIs('admin.whatsapp.*') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium'); ?>">
                <svg class="h-6 w-6 shrink-0 <?php echo e(request()->routeIs('admin.whatsapp.*') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400'); ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6.5 3.09 1.35 4.3l-1.12 3.32 3.42-1.1c1.17.8 2.58 1.25 4.1 1.25 4.14 0 7.5-3.36 7.5-7.5S14.14 5.26 10 5.26c-4.14 0-7.5 3.36-7.5 7.5zM7.25 10.75h5.5M7.25 13.5h3" />
                </svg>
                Konfigurasi WhatsApp
            </a>
        </li>
        <li>
            <a href="<?php echo e(route('survey_admin.index')); ?>" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition <?php echo e(request()->routeIs('survey_admin.index') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium'); ?>">
                <svg class="h-6 w-6 shrink-0 <?php echo e(request()->routeIs('survey_admin.index') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400'); ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                </svg>
                Pertanyaan Survei
            </a>
        </li>
        <li>
            <a href="<?php echo e(route('survey_admin.responses.index')); ?>" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition <?php echo e(request()->routeIs('survey_admin.responses.*') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium'); ?>">
                <svg class="h-6 w-6 shrink-0 <?php echo e(request()->routeIs('survey_admin.responses.*') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400'); ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602c-.38-.325-.178-.948.32-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
                </svg>
                Jawaban & Hasil Survei
            </a>
        </li>
        <li>
            <a href="<?php echo e(route('admin.chat-storage.index')); ?>" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition <?php echo e(request()->routeIs('admin.chat-storage.*') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium'); ?>">
                <svg class="h-6 w-6 shrink-0 <?php echo e(request()->routeIs('admin.chat-storage.*') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400'); ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m6 4.125l2.25 2.25m0 0l2.25-2.25M12 13.875V8.25M3.75 7.5h16.5M6.75 7.5V4.875c0-.621.504-1.125 1.125-1.125h8.25c.621 0 1.125.504 1.125 1.125V7.5" />
                </svg>
                Penyimpanan Chat
            </a>
        </li>
        <li>
            <a href="<?php echo e(route('admin.logo.index')); ?>" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition <?php echo e(request()->routeIs('admin.logo.*') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium'); ?>">
                <svg class="h-6 w-6 shrink-0 <?php echo e(request()->routeIs('admin.logo.*') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400'); ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
                Kelola Logo Aplikasi
            </a>
        </li>
    </ul>
</li>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH D:\BKPSDM TAMU DAN ADUAN\Data Tamu dan Aduan\resources\views/layouts/sidebar-links.blade.php ENDPATH**/ ?>