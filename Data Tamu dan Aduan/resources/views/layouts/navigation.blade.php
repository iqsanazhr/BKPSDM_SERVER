<!-- Mobile Sidebar Slide-over Overlay -->
<div x-show="sidebarOpen" 
     class="relative z-50 lg:hidden" 
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     style="display: none;">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-gray-950/50 backdrop-blur-sm" @click="sidebarOpen = false"></div>

    <div class="fixed inset-0 flex">
        <!-- Sidebar Panel Mobile -->
        <div x-show="sidebarOpen"
             x-transition:enter="transition ease-in-out duration-300 transform"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in-out duration-300 transform"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             class="relative mr-16 flex w-full max-w-xs flex-1 flex-col bg-white dark:bg-gray-900 border-r border-gray-200 dark:border-gray-800"
             @click.away="sidebarOpen = false">
            
            <!-- Close Button -->
            <div class="absolute left-full top-0 flex w-16 justify-center pt-5">
                <button type="button" @click="sidebarOpen = false" class="-m-2.5 p-2.5 text-white hover:text-gray-200 focus:outline-none">
                    <span class="sr-only">Close sidebar</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Sidebar Content Mobile -->
            <div class="flex h-full min-h-0 flex-col">
                <!-- Branding Header Mobile -->
                <div class="flex h-16 shrink-0 items-center border-b border-gray-200 dark:border-gray-800 px-6 gap-2">
                    <img src="{{ asset('logo.png') }}?v={{ file_exists(public_path('logo.png')) ? filemtime(public_path('logo.png')) : time() }}" alt="Logo" class="h-8 w-8 object-contain">
                    <div>
                        <span class="font-bold text-gray-900 dark:text-white heading-font text-sm tracking-tight block">BKPSDM</span>
                        <span class="text-[10px] text-gray-400 font-medium block">Banjarnegara</span>
                    </div>
                </div>

                <!-- Nav Menu Mobile (Scrollable) -->
                <div class="flex-1 min-h-0 overflow-y-auto px-6 py-4 flex flex-col gap-y-5">
                    <nav class="flex flex-1 flex-col pb-6">
                        <ul role="list" class="flex flex-1 flex-col gap-y-7">
                            @include('layouts.sidebar-links')
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Desktop Sidebar (Fixed & Smooth Scrollable) -->
<div class="hidden lg:fixed lg:inset-y-0 lg:top-0 lg:bottom-0 lg:z-50 lg:flex lg:w-72 lg:flex-col">
    <div class="flex h-full min-h-0 flex-1 flex-col border-r border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900">
        
        <!-- Branding Header (Fixed Top 64px / h-16, Menempel Sempurna di top: 0) -->
        <div class="flex h-16 shrink-0 items-center border-b border-gray-200 dark:border-gray-800 px-6 gap-3 bg-white dark:bg-gray-900">
            <img src="{{ asset('logo.png') }}?v={{ file_exists(public_path('logo.png')) ? filemtime(public_path('logo.png')) : time() }}" alt="Logo" class="h-9 w-9 object-contain">
            <div>
                <span class="font-bold text-gray-950 dark:text-white heading-font text-base tracking-tight block">BKPSDM</span>
                <span class="text-xs text-gray-400 font-semibold block leading-none mt-0.5">Kab. Banjarnegara</span>
            </div>
        </div>

        <!-- Scrollable Sidebar Body (Independent Smooth Scroll) -->
        <div class="flex-1 min-h-0 overflow-y-auto px-6 py-4 flex flex-col gap-y-5">
            <!-- Role Badge -->
            <div class="px-2 py-1.5 rounded-xl bg-gray-50 dark:bg-gray-800/40 border border-gray-100 dark:border-gray-800/60 flex items-center gap-2 shrink-0">
                <div class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></div>
                <div>
                    <p class="text-[11px] text-gray-400 font-semibold uppercase tracking-wider leading-none">Login Sebagai</p>
                    <p class="text-xs text-gray-700 dark:text-gray-300 font-bold mt-1 leading-none">
                        {{ Auth::user()->roles->first()->name ?? 'Pengguna' }}
                    </p>
                </div>
            </div>

            <!-- Nav Menu Desktop Links -->
            <nav class="flex flex-1 flex-col pb-8">
                <ul role="list" class="flex flex-1 flex-col gap-y-7">
                    @include('layouts.sidebar-links')
                </ul>
            </nav>
        </div>
    </div>
</div>
