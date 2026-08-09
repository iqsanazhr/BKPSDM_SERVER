<li>
    <span class="text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest px-3 mb-2 block">Utama</span>
    <ul class="-mx-2 space-y-1">
        <li>
            <a href="{{ route('dashboard') }}" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition {{ request()->routeIs('dashboard') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium' }}">
                <svg class="h-6 w-6 shrink-0 {{ request()->routeIs('dashboard') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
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
            <a href="{{ route('kunjungan.index') }}" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition {{ request()->routeIs('kunjungan.*') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium' }}">
                <svg class="h-6 w-6 shrink-0 {{ request()->routeIs('kunjungan.*') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                </svg>
                Buku Tamu / Kunjungan
            </a>
        </li>

        <!-- Data Tamu -->
        <li>
            <a href="{{ route('tamu.index') }}" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition {{ request()->routeIs('tamu.*') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium' }}">
                <svg class="h-6 w-6 shrink-0 {{ request()->routeIs('tamu.*') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                </svg>
                Database Tamu
            </a>
        </li>

        <!-- Janji Temu -->
        <li>
            <a href="{{ route('appointments.index') }}" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition {{ request()->routeIs('appointments.*') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium' }}">
                <svg class="h-6 w-6 shrink-0 {{ request()->routeIs('appointments.*') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z" />
                </svg>
                Janji Temu / Appointment
            </a>
        </li>
    </ul>
</li>

@hasanyrole('Super Admin|Kepala BKPSDM|Admin Bidang')
<li>
    <span class="text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest px-3 mb-2 block">Pengaduan & Analitik</span>
    <ul class="-mx-2 space-y-1">


        <!-- Laporan (Filtered by Roles) -->
        <li>
            <a href="{{ route('laporan.index') }}" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition {{ request()->routeIs('laporan.*') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium' }}">
                <svg class="h-6 w-6 shrink-0 {{ request()->routeIs('laporan.*') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                Rekap & Laporan
            </a>
        </li>
    </ul>
</li>
@endhasanyrole


@hasrole('Super Admin')
<li>
    <span class="text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest px-3 mb-2 block">Sistem & Pengaturan</span>
    <ul class="-mx-2 space-y-1">
        <li>
            <a href="{{ route('users.index') }}" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition {{ request()->routeIs('users.*') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium' }}">
                <svg class="h-6 w-6 shrink-0 {{ request()->routeIs('users.*') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
                Kelola Pengguna
            </a>
        </li>
        <li>
            <a href="{{ route('admin.whatsapp.config') }}" class="group flex gap-x-3 rounded-lg p-2.5 text-sm leading-6 transition {{ request()->routeIs('admin.whatsapp.*') ? 'bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/30 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium' }}">
                <svg class="h-6 w-6 shrink-0 {{ request()->routeIs('admin.whatsapp.*') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6.5 3.09 1.35 4.3l-1.12 3.32 3.42-1.1c1.17.8 2.58 1.25 4.1 1.25 4.14 0 7.5-3.36 7.5-7.5S14.14 5.26 10 5.26c-4.14 0-7.5 3.36-7.5 7.5zM7.25 10.75h5.5M7.25 13.5h3" />
                </svg>
                Konfigurasi WhatsApp
            </a>
        </li>
    </ul>
</li>
@endhasrole
