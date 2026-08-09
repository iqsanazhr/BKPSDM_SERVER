<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($title)): ?>
                <?php echo html_entity_decode(trim(strip_tags((string) $title)), ENT_QUOTES, 'UTF-8'); ?> - <?php echo e(config('app.name', 'BKPSDM Banjarnegara')); ?>

            <?php elseif(isset($header)): ?>
                <?php echo html_entity_decode(trim(strip_tags((string) $header)), ENT_QUOTES, 'UTF-8'); ?> - <?php echo e(config('app.name', 'BKPSDM Banjarnegara')); ?>

            <?php else: ?>
                <?php echo e(config('app.name', 'BKPSDM Banjarnegara')); ?>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </title>

        <!-- Favicon Logo BKPSDM di Title Tab Browser -->
        <link rel="icon" type="image/png" href="<?php echo e(asset('logo.png')); ?>?v=<?php echo e(file_exists(public_path('logo.png')) ? filemtime(public_path('logo.png')) : time()); ?>">
        <link rel="shortcut icon" type="image/png" href="<?php echo e(asset('logo.png')); ?>?v=<?php echo e(file_exists(public_path('logo.png')) ? filemtime(public_path('logo.png')) : time()); ?>">

        <!-- Fonts (Inter & Outfit) & Font Awesome -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <!-- Scripts & Styles -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
        
        <?php
            $theme = $themeConfig ?? \App\Services\ThemeService::getThemeConfig();
        ?>
        <style>
            :root {
                --theme-primary: <?php echo e($theme['hex']); ?>;
                --theme-hover: <?php echo e($theme['hover']); ?>;
                --theme-light: <?php echo e($theme['light']); ?>;
                --theme-dark-light: <?php echo e($theme['dark_light'] ?? 'rgba(79, 70, 229, 0.15)'); ?>;
                --theme-gradient-from: <?php echo e($theme['gradient_from']); ?>;
                --theme-gradient-to: <?php echo e($theme['gradient_to']); ?>;
                --theme-ring: <?php echo e($theme['hex']); ?>33;
            }

            [x-cloak] { display: none !important; }
            body {
                font-family: 'Inter', sans-serif;
            }
            .heading-font {
                font-family: 'Outfit', sans-serif;
            }

            /* 1. Global Input & Form Controls Outline / Focus Ring Override */
            input:focus, select:focus, textarea:focus {
                border-color: var(--theme-primary) !important;
                outline: none !important;
                box-shadow: 0 0 0 3px var(--theme-ring) !important;
            }

            [type='checkbox']:checked, [type='radio']:checked {
                background-color: var(--theme-primary) !important;
                border-color: var(--theme-primary) !important;
            }

            /* 2. Tailwind Focus & Ring Classes Override */
            .focus\:border-indigo-500:focus,
            .focus\:border-indigo-600:focus,
            .focus\:border-blue-500:focus,
            .focus\:border-blue-600:focus,
            .focus-within\:border-indigo-500:focus-within {
                border-color: var(--theme-primary) !important;
            }

            .focus\:ring-indigo-500\/20:focus,
            .focus\:ring-indigo-500:focus,
            .focus\:ring-indigo-600:focus,
            .focus\:ring-indigo-600\/20:focus,
            .focus\:ring-blue-500:focus,
            .focus\:ring-blue-600:focus {
                --tw-ring-color: var(--theme-ring) !important;
                box-shadow: 0 0 0 3px var(--theme-ring) !important;
            }

            .focus-visible\:outline-indigo-600:focus-visible,
            .focus-visible\:outline-indigo-500:focus-visible {
                outline-color: var(--theme-primary) !important;
            }

            /* 3. Text & Hover Classes Override */
            .text-indigo-400,
            .text-indigo-500,
            .text-indigo-600,
            .text-indigo-700,
            .text-blue-500,
            .text-blue-600 {
                color: var(--theme-primary) !important;
            }

            .hover\:text-indigo-500:hover,
            .hover\:text-indigo-600:hover,
            .hover\:text-indigo-700:hover,
            .group:hover .group-hover\:text-indigo-600,
            .group:hover .group-hover\:text-indigo-500,
            .group:hover .group-hover\:text-indigo-400 {
                color: var(--theme-hover) !important;
            }

            /* 4. Background & Soft Highlights Override */
            .bg-theme-primary,
            .bg-indigo-500,
            .bg-indigo-600,
            .bg-indigo-700,
            .bg-blue-600 {
                background-color: var(--theme-primary) !important;
            }

            .bg-indigo-50,
            .bg-indigo-100 {
                background-color: var(--theme-light) !important;
            }

            .hover\:bg-indigo-500:hover,
            .hover\:bg-indigo-600:hover,
            .hover\:bg-indigo-700:hover {
                background-color: var(--theme-hover) !important;
            }

            /* Dark Mode Adjustments */
            .dark .dark\:bg-indigo-950\/30,
            .dark .dark\:bg-indigo-900\/30,
            .dark .dark\:bg-indigo-950\/50,
            .dark .dark\:bg-indigo-900\/50 {
                background-color: var(--theme-dark-light) !important;
            }

            .dark .dark\:text-indigo-400,
            .dark .dark\:text-indigo-300 {
                color: var(--theme-primary) !important;
            }

            /* 5. Border & Ring Overrides */
            .border-theme-primary,
            .border-indigo-200,
            .border-indigo-300,
            .border-indigo-500,
            .border-indigo-600,
            .ring-indigo-500,
            .ring-indigo-600,
            .ring-indigo-600\/20,
            .ring-indigo-700\/10 {
                border-color: var(--theme-primary) !important;
                --tw-ring-color: var(--theme-primary) !important;
            }

            /* 6. Gradients Overrides */
            .from-indigo-400,
            .from-indigo-500,
            .from-indigo-600,
            .from-indigo-700 {
                --tw-gradient-from: var(--theme-gradient-from) !important;
                --tw-gradient-stops: var(--tw-gradient-via-stops, var(--theme-gradient-from), var(--theme-gradient-to)) !important;
            }

            .to-blue-500,
            .to-blue-600,
            .to-indigo-500,
            .to-indigo-600,
            .to-indigo-700 {
                --tw-gradient-to: var(--theme-gradient-to) !important;
            }

            .via-indigo-500,
            .via-indigo-600 {
                --tw-gradient-to: var(--theme-gradient-to) !important;
                --tw-gradient-stops: var(--tw-gradient-from), var(--theme-primary), var(--theme-gradient-to) !important;
            }
        </style>
        <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    </head>
    <body class="h-full bg-gray-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100 antialiased" x-data="{ sidebarOpen: false }">
        <div class="flex min-h-screen">
            <!-- Sidebar Navigation -->
            <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- Main Content Container -->
            <div class="flex-1 flex flex-col min-w-0 pl-0 lg:pl-72 transition-all duration-300">
                <!-- Topbar Header -->
                <header class="sticky top-0 z-40 flex h-16 shrink-0 items-center justify-between border-b border-gray-200 dark:border-gray-800 bg-white/85 dark:bg-gray-900/85 backdrop-blur-md px-4 sm:px-6 lg:px-8 shadow-sm">
                    <!-- Left: Toggle & Page Title -->
                    <div class="flex items-center gap-4">
                        <button type="button" @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-gray-500 hover:text-gray-600 dark:text-gray-400 dark:hover:text-gray-300 focus:outline-none">
                            <span class="sr-only">Open sidebar</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                        </button>
                        
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-gray-900 dark:text-white heading-font text-lg md:text-xl tracking-tight">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($header)): ?>
                                    <?php echo e($header); ?>

                                <?php else: ?>
                                    <?php echo e(__('BKPSDM Banjarnegara')); ?>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </span>
                        </div>
                    </div>

                    <!-- Right: Notifications, User Dropdown -->
                    <div class="flex items-center gap-x-4 lg:gap-x-6">
                        <!-- Notifications Dropdown (Filament 5 Style) -->
                        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                            <button @click="open = !open" class="relative p-2 text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 focus:outline-none rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800/50 transition">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                                </svg>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->unreadNotifications->count() > 0): ?>
                                    <span class="absolute top-1.5 right-1.5 block h-2.5 w-2.5 rounded-full bg-indigo-600 ring-2 ring-white dark:ring-gray-900"></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute right-0 mt-2.5 w-80 origin-top-right rounded-xl bg-white dark:bg-gray-900 py-2 shadow-xl ring-1 ring-gray-950/5 dark:ring-white/10 focus:outline-none z-50 divide-y divide-gray-100 dark:divide-gray-800"
                                 style="display: none;">
                                <div class="px-4 py-2.5 flex justify-between items-center bg-gray-50 dark:bg-gray-800/40">
                                    <span class="font-bold text-sm text-gray-900 dark:text-white heading-font">Notifikasi Baru</span>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->unreadNotifications->count() > 0): ?>
                                        <form action="<?php echo e(route('notifications.mark-all-read')); ?>" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="text-xs text-indigo-600 dark:text-indigo-400 hover:underline font-medium">Tandai dibaca</button>
                                        </form>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <div class="max-h-64 overflow-y-auto divide-y divide-gray-100 dark:divide-gray-800">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = auth()->user()->unreadNotifications->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <?php
                                            $link = '#';
                                            if (($notification->data['type'] ?? '') === 'disposisi') {
                                                $link = route('pengaduan.show', $notification->data['pengaduan_id'] ?? 1);
                                            } elseif (($notification->data['type'] ?? '') === 'appointment') {
                                                $link = route('appointments.index');
                                            }
                                        ?>
                                        <a href="<?php echo e($link); ?>" class="block px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-800/40 transition">
                                            <span class="inline-flex items-center rounded-md bg-indigo-50 dark:bg-indigo-900/30 px-1.5 py-0.5 text-[10px] font-medium text-indigo-700 dark:text-indigo-400 ring-1 ring-inset ring-indigo-700/10">
                                                <?php echo e(($notification->data['type'] ?? '') === 'disposisi' ? 'Disposisi' : 'Janji Temu'); ?>

                                            </span>
                                            <p class="text-xs text-gray-700 dark:text-gray-300 font-semibold mt-1"><?php echo e($notification->data['title'] ?? 'Notifikasi'); ?></p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 line-clamp-2 leading-relaxed"><?php echo e($notification->data['message'] ?? ''); ?></p>
                                            <span class="text-[10px] text-gray-400 dark:text-gray-500 mt-1 block"><?php echo e($notification->created_at->diffForHumans()); ?></span>
                                        </a>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        <div class="py-8 text-center text-xs text-gray-500 dark:text-gray-400">
                                            Tidak ada notifikasi baru
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- User Profile Dropdown (Filament 5 Style) -->
                        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                            <button @click="open = !open" class="flex items-center gap-2 p-1.5 focus:outline-none rounded-xl hover:bg-gray-100 dark:hover:bg-gray-800/50 transition">
                                <div class="h-8 w-8 rounded-full bg-indigo-600 text-white font-bold text-sm flex items-center justify-center border-2 border-indigo-200 dark:border-indigo-800 shadow-sm uppercase">
                                    <?php echo e(substr(Auth::user()->name, 0, 2)); ?>

                                </div>
                                <span class="hidden md:flex md:items-center">
                                    <span class="text-sm font-semibold leading-6 text-gray-900 dark:text-gray-200" aria-hidden="true"><?php echo e(Auth::user()->name); ?></span>
                                    <svg class="ms-1.5 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </span>
                            </button>

                            <!-- Dropdown Panel -->
                            <div x-show="open"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute right-0 mt-2.5 w-52 origin-top-right rounded-xl bg-white dark:bg-gray-900 py-2 shadow-xl ring-1 ring-gray-950/5 dark:ring-white/10 focus:outline-none z-50 divide-y divide-gray-100 dark:divide-gray-800"
                                 style="display: none;">
                                <div class="px-4 py-2 text-xs text-gray-500 dark:text-gray-400">
                                    <p class="font-medium text-gray-900 dark:text-white truncate"><?php echo e(Auth::user()->name); ?></p>
                                    <p class="truncate mt-0.5"><?php echo e(Auth::user()->email); ?></p>
                                </div>
                                <div class="py-1">
                                    <a href="<?php echo e(route('profile.edit')); ?>" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/40 transition">
                                        Edit Profil
                                    </a>
                                </div>
                                <div class="py-1">
                                    <!-- Authentication -->
                                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/10 transition font-medium">
                                            Log Out
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Page Content Section -->
                <main class="flex-1 py-8 px-4 sm:px-6 lg:px-8 bg-[#f9fafb] dark:bg-[#070913]">
                    <div class="max-w-7xl mx-auto space-y-6">
                        <?php echo e($slot); ?>

                    </div>
                </main>
            </div>
        </div>

        <!-- Global Confirmation Modal -->
        <div x-data="globalConfirm()" 
             @open-confirm.window="open($event.detail)" 
             x-show="isOpen" 
             style="display: none;"
             class="relative z-[100]" 
             aria-labelledby="modal-title" 
             role="dialog" 
             aria-modal="true">
             
            <!-- Backdrop -->
            <div x-show="isOpen" 
                 x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0" 
                 x-transition:enter-end="opacity-100" 
                 x-transition:leave="ease-in duration-200" 
                 x-transition:leave-start="opacity-100" 
                 x-transition:leave-end="opacity-0" 
                 class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"></div>

            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <!-- Modal Panel -->
                    <div x-show="isOpen" 
                         @click.outside="close()"
                         x-transition:enter="ease-out duration-300" 
                         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                         x-transition:leave="ease-in duration-200" 
                         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                         class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-gray-900 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-gray-200 dark:border-gray-800">
                        
                        <div class="bg-white dark:bg-gray-900 px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <!-- Dynamic Icon -->
                                <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full sm:mx-0 sm:h-10 sm:w-10"
                                     :class="{
                                         'bg-rose-100 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400': type === 'danger',
                                         'bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400': type === 'info',
                                         'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400': type === 'success',
                                         'bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400': type === 'warning'
                                     }">
                                     
                                    <template x-if="type === 'danger' || type === 'warning'">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    </template>
                                    <template x-if="type === 'info' || type === 'success'">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                                        </svg>
                                    </template>
                                </div>
                                
                                <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                    <h3 class="text-base font-bold leading-6 text-gray-900 dark:text-white heading-font" id="modal-title" x-text="title">
                                        Konfirmasi Aksi
                                    </h3>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-500 dark:text-gray-400" x-text="message">
                                            Apakah Anda yakin ingin melanjutkan?
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-gray-50/50 dark:bg-gray-800/40 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100 dark:border-gray-800">
                            <button @click="confirm()" type="button" 
                                    class="inline-flex w-full justify-center rounded-lg px-3 py-2 text-sm font-semibold text-white shadow-sm sm:ml-3 sm:w-auto transition"
                                    :class="{
                                        'bg-rose-600 hover:bg-rose-500': type === 'danger',
                                        'bg-indigo-600 hover:bg-indigo-500': type === 'info',
                                        'bg-emerald-600 hover:bg-emerald-500': type === 'success',
                                        'bg-amber-600 hover:bg-amber-500': type === 'warning'
                                    }"
                                    x-text="confirmText">
                                Ya, Lanjutkan
                            </button>
                            <button @click="close()" type="button" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white dark:bg-gray-800 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-gray-300 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 sm:mt-0 sm:w-auto transition" x-text="cancelText">
                                Batal
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('globalConfirm', () => ({
                    isOpen: false,
                    title: 'Konfirmasi',
                    message: 'Apakah Anda yakin ingin melanjutkan?',
                    confirmText: 'Lanjutkan',
                    cancelText: 'Batal',
                    type: 'info', // danger, info, success, warning
                    formElement: null,

                    open(detail) {
                        this.title = detail.title || this.title;
                        this.message = detail.message || this.message;
                        this.confirmText = detail.confirmText || this.confirmText;
                        this.cancelText = detail.cancelText || this.cancelText;
                        this.type = detail.type || this.type;
                        this.formElement = detail.formElement || null;
                        this.isOpen = true;
                    },

                    close() {
                        this.isOpen = false;
                        setTimeout(() => {
                            this.formElement = null;
                        }, 300);
                    },

                    confirm() {
                        if (this.formElement) {
                            this.formElement.submit();
                        }
                        this.close();
                    }
                }));
            });
        </script>
        
        <!-- Global iOS Toast & macOS Modal Dialog Components -->
        <?php if (isset($component)) { $__componentOriginal6165429ec99f6f7373e987dd5505077b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6165429ec99f6f7373e987dd5505077b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ios-toast','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ios-toast'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6165429ec99f6f7373e987dd5505077b)): ?>
<?php $attributes = $__attributesOriginal6165429ec99f6f7373e987dd5505077b; ?>
<?php unset($__attributesOriginal6165429ec99f6f7373e987dd5505077b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6165429ec99f6f7373e987dd5505077b)): ?>
<?php $component = $__componentOriginal6165429ec99f6f7373e987dd5505077b; ?>
<?php unset($__componentOriginal6165429ec99f6f7373e987dd5505077b); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginald0bbce098c270dca46fc90f99a5a8158 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0bbce098c270dca46fc90f99a5a8158 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.mac-modal','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('mac-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0bbce098c270dca46fc90f99a5a8158)): ?>
<?php $attributes = $__attributesOriginald0bbce098c270dca46fc90f99a5a8158; ?>
<?php unset($__attributesOriginald0bbce098c270dca46fc90f99a5a8158); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0bbce098c270dca46fc90f99a5a8158)): ?>
<?php $component = $__componentOriginald0bbce098c270dca46fc90f99a5a8158; ?>
<?php unset($__componentOriginald0bbce098c270dca46fc90f99a5a8158); ?>
<?php endif; ?>
        
        <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

        <?php echo $__env->yieldPushContent('scripts'); ?>
    </body>
</html>
<?php /**PATH D:\BKPSDM TAMU DAN ADUAN\Data Tamu dan Aduan\resources\views/layouts/app.blade.php ENDPATH**/ ?>