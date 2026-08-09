<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($title)): ?>
                <?php echo html_entity_decode(trim(strip_tags((string) $title)), ENT_QUOTES, 'UTF-8'); ?> - <?php echo e(config('app.name', 'BKPSDM Banjarnegara')); ?>

            <?php else: ?>
                <?php echo e(config('app.name', 'BKPSDM Banjarnegara')); ?>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </title>

        <!-- Favicon Logo BKPSDM di Title Tab Browser -->
        <link rel="icon" type="image/png" href="<?php echo e(asset('logo.png')); ?>?v=<?php echo e(file_exists(public_path('logo.png')) ? filemtime(public_path('logo.png')) : time()); ?>">
        <link rel="shortcut icon" type="image/png" href="<?php echo e(asset('logo.png')); ?>?v=<?php echo e(file_exists(public_path('logo.png')) ? filemtime(public_path('logo.png')) : time()); ?>">

        <!-- Fonts (Inter & Outfit) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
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
            body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
            .heading-font { font-family: 'Outfit', sans-serif; }

            /* 1. Form Inputs Focus & Outline Overrides for Login / Guest forms */
            input:focus, select:focus, textarea:focus {
                border-color: var(--theme-primary) !important;
                outline: none !important;
                box-shadow: 0 0 0 3px var(--theme-ring) !important;
            }

            [type='checkbox']:checked, [type='radio']:checked {
                background-color: var(--theme-primary) !important;
                border-color: var(--theme-primary) !important;
            }

            .focus\:border-indigo-500:focus,
            .focus\:border-indigo-600:focus,
            .focus\:border-blue-500:focus {
                border-color: var(--theme-primary) !important;
            }

            .focus\:ring-indigo-500\/20:focus,
            .focus\:ring-indigo-500:focus,
            .focus\:ring-indigo-600:focus {
                --tw-ring-color: var(--theme-ring) !important;
                box-shadow: 0 0 0 3px var(--theme-ring) !important;
            }

            .focus-visible\:outline-indigo-600:focus-visible {
                outline-color: var(--theme-primary) !important;
            }

            /* 2. Dynamic Theme Utility Classes */
            .bg-theme-primary, .bg-indigo-600, .bg-indigo-500 { background-color: var(--theme-primary) !important; }
            .hover\:bg-indigo-500:hover, .hover\:bg-indigo-600:hover { background-color: var(--theme-hover) !important; }
            .from-indigo-400, .from-indigo-500, .from-indigo-600 { --tw-gradient-from: var(--theme-gradient-from) !important; }
            .to-indigo-600, .to-indigo-700, .to-blue-600 { --tw-gradient-to: var(--theme-gradient-to) !important; }
            .text-indigo-200 { color: var(--theme-light) !important; }
            .text-indigo-600, .text-indigo-500, .text-indigo-400 { color: var(--theme-primary) !important; }
            .hover\:text-indigo-500:hover, .hover\:text-indigo-600:hover { color: var(--theme-hover) !important; }
            .border-indigo-600, .border-indigo-500 { border-color: var(--theme-primary) !important; }
        </style>
    </head>
    <body class="h-full bg-gray-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100 antialiased">
        <!-- Splash Screen Loading -->
        <div id="splash-screen" class="fixed inset-0 z-[100] flex items-center justify-center transition-opacity duration-1000 overflow-hidden bg-gray-950">
            <!-- Blurred Background Video for Seamless Blending (Desktop only) -->
            <video id="splash-video-bg" src="<?php echo e(asset('bkdsdmanimation.mp4')); ?>" class="absolute inset-0 h-full w-full object-cover blur-3xl scale-125 opacity-40 hidden md:block" muted playsinline></video>
            
            <!-- Device Mockup Container (iPhone style on desktop, fullscreen on mobile) -->
            <div class="relative z-10 w-full h-full md:w-auto md:h-[85vh] md:aspect-[9/16] md:max-h-[900px] md:bg-black md:rounded-[3.5rem] md:border-[12px] md:border-gray-900 md:shadow-[0_0_60px_rgba(0,0,0,0.6)] md:ring-1 md:ring-gray-700 overflow-hidden transition-all duration-700 flex items-center justify-center">
                
                <!-- iPhone Dynamic Island / Notch (Desktop only) -->
                <div class="hidden md:flex absolute top-0 inset-x-0 justify-center z-20 pointer-events-none">
                    <div class="w-36 h-7 bg-gray-900 rounded-b-3xl shadow-inner"></div>
                </div>
                
                <!-- Side Buttons Mockup (Desktop only) -->
                <div class="hidden md:block absolute -left-[14px] top-32 w-1 h-8 bg-gray-800 rounded-l-md"></div>
                <div class="hidden md:block absolute -left-[14px] top-48 w-1 h-14 bg-gray-800 rounded-l-md"></div>
                <div class="hidden md:block absolute -left-[14px] top-64 w-1 h-14 bg-gray-800 rounded-l-md"></div>
                <div class="hidden md:block absolute -right-[14px] top-48 w-1 h-20 bg-gray-800 rounded-r-md"></div>
                
                <!-- iPhone Home Indicator (Desktop only) -->
                <div class="hidden md:flex absolute bottom-2 inset-x-0 justify-center z-20 pointer-events-none">
                    <div class="w-32 h-[5px] bg-white/50 backdrop-blur-sm rounded-full"></div>
                </div>
                
                <!-- Main Video -->
                <video id="splash-video" src="<?php echo e(asset('bkdsdmanimation.mp4')); ?>" class="h-full w-full object-cover md:rounded-[2.5rem]" autoplay muted playsinline preload="auto"></video>
            </div>
        </div>
        <script>
            if (sessionStorage.getItem('splash_shown')) {
                document.getElementById('splash-screen').style.display = 'none';
            } else {
                const splash = document.getElementById('splash-screen');
                const video = document.getElementById('splash-video');
                const videoBg = document.getElementById('splash-video-bg');
                
                const endSplash = () => {
                    sessionStorage.setItem('splash_shown', 'true');
                    splash.style.opacity = '0';
                    setTimeout(() => { splash.style.display = 'none'; }, 1000);
                };

                // Tunggu dokumen siap
                document.addEventListener('DOMContentLoaded', () => {
                    // Coba jalankan secara manual jika autoplay gagal
                    const playPromise = video.play();
                    if (videoBg) videoBg.play().catch(() => {});
                    
                    if (playPromise !== undefined) {
                        playPromise.catch((error) => {
                            // Jangan langsung endSplash jika gagal autoplay, biarkan fallback timeout yang bekerja
                            console.log("Autoplay dicegah oleh browser, menunggu interaksi/fallback.");
                        });
                    }
                    
                    video.addEventListener('ended', endSplash);
                    
                    // Fallback timeout: Jika video macet, tutup layar otomatis setelah 5.5 detik
                    setTimeout(endSplash, 5500);
                });
            }
        </script>

        <div class="min-h-screen flex">
            <!-- Left Panel - Branding (hidden on mobile) -->
            <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-gray-50 dark:bg-gray-950">
                <!-- Multi-Layer Concentric Waves SVG (Symmetrical Convex Arc - Vertically Aligned & Shifted Right) -->
                <div class="absolute inset-0 w-full h-full pointer-events-none z-0">
                    <svg class="w-full h-full" viewBox="0 0 1440 840" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Layer 1: Outermost Soft Light Blue Wave Ribbon -->
                        <path d="M 0 0 H 1110 C 1360 150 1440 280 1440 420 C 1440 580 1360 720 1110 840 H 0 Z" fill="#93c5fd" fill-opacity="0.8"/>
                        
                        <!-- Layer 2: Middle Royal Blue Wave Ribbon -->
                        <path d="M 0 0 H 1030 C 1280 150 1380 280 1380 420 C 1380 580 1280 720 1030 840 H 0 Z" fill="#3b82f6" fill-opacity="0.9"/>
                        
                        <!-- Layer 3: Main Inner Deep Royal Blue Area -->
                        <path d="M 0 0 H 950 C 1200 150 1300 280 1300 420 C 1300 580 1200 720 950 840 H 0 Z" fill="url(#skm-hero-grad)"/>

                        <defs>
                            <linearGradient id="skm-hero-grad" x1="0" y1="0" x2="1440" y2="840" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#285392"/>
                                <stop offset="0.5" stop-color="#1d4ed8"/>
                                <stop offset="1" stop-color="#1e3a8a"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>

                <div class="relative z-10 flex flex-col justify-center px-16 xl:px-20">
                    <!-- Logo -->
                    <div class="flex items-center gap-4 mb-12">
                        <div class="h-14 w-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center shadow-lg ring-1 ring-white/20 overflow-hidden p-1">
                            <img src="<?php echo e(asset('logo.png')); ?>?v=<?php echo e(file_exists(public_path('logo.png')) ? filemtime(public_path('logo.png')) : time()); ?>" alt="Logo" class="h-full w-full object-contain">
                        </div>
                        <div>
                            <span class="text-white heading-font text-2xl font-bold block tracking-tight">BKPSDM</span>
                            <span class="text-indigo-200 text-sm font-medium block">Kabupaten Banjarnegara</span>
                        </div>
                    </div>

                    <h1 class="text-white heading-font text-4xl xl:text-5xl font-bold leading-tight mb-6">
                        Sistem Informasi<br>
                        <span class="text-indigo-200">Tamu & Pengaduan</span>
                    </h1>

                    <p class="text-indigo-200/80 text-base leading-relaxed max-w-md mb-10">
                        Kelola buku tamu, janji temu, dan pengaduan ASN secara digital, terintegrasi, dan transparan.
                    </p>

                    <!-- Feature highlights -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-3 text-sm text-indigo-100">
                            <div class="h-8 w-8 rounded-lg bg-white/10 flex items-center justify-center">
                                <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                                </svg>
                            </div>
                            <span class="font-medium">Pencatatan Kunjungan Tamu Digital</span>
                        </div>
                        <div class="flex items-center gap-3 text-sm text-indigo-100">
                            <div class="h-8 w-8 rounded-lg bg-white/10 flex items-center justify-center">
                                <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                </svg>
                            </div>
                            <span class="font-medium">Penjadwalan Janji Temu Online</span>
                        </div>
                        <div class="flex items-center gap-3 text-sm text-indigo-100">
                            <div class="h-8 w-8 rounded-lg bg-white/10 flex items-center justify-center">
                                <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l3.255-4.143a.636.636 0 01.866-.501 43.89 43.89 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                                </svg>
                            </div>
                            <span class="font-medium">Penanganan Pengaduan Transparan</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Panel - Form -->
            <div class="flex-1 flex flex-col justify-center px-4 sm:px-12 lg:px-16 xl:px-24 relative pt-10 pb-8 lg:py-0">
                <!-- Mobile Top Wave Header (Poni Gelombang 50vh Setengah Layar) -->
                <div class="lg:hidden absolute top-0 inset-x-0 h-[48vh] sm:h-[50vh] overflow-hidden pointer-events-none z-0">
                    <svg class="w-full h-full" viewBox="0 0 500 400" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Layer 1: Outermost Soft Light Blue Wave Ribbon -->
                        <path d="M 0 0 H 500 V 330 C 380 385 260 290 140 350 C 70 375 0 325 0 325 Z" fill="#93c5fd" fill-opacity="0.8"/>
                        
                        <!-- Layer 2: Middle Royal Blue Wave Ribbon -->
                        <path d="M 0 0 H 500 V 295 C 380 350 260 255 140 315 C 70 340 0 290 0 290 Z" fill="#3b82f6" fill-opacity="0.9"/>
                        
                        <!-- Layer 3: Main Inner Deep Royal Blue Area -->
                        <path d="M 0 0 H 500 V 260 C 380 315 260 220 140 280 C 70 305 0 255 0 255 Z" fill="url(#mobile-hero-grad)"/>

                        <defs>
                            <linearGradient id="mobile-hero-grad" x1="0" y1="0" x2="500" y2="400" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#285392"/>
                                <stop offset="0.5" stop-color="#1d4ed8"/>
                                <stop offset="1" stop-color="#1e3a8a"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>

                <!-- Mobile Logo (visible only on small screens) -->
                <div class="lg:hidden flex items-center justify-center sm:justify-start gap-3 mb-8 relative z-10 pt-2 px-2">
                    <div class="h-11 w-11 rounded-xl bg-white/20 backdrop-blur-md border border-white/30 flex items-center justify-center shadow-lg overflow-hidden p-1">
                        <img src="<?php echo e(asset('logo.png')); ?>?v=<?php echo e(file_exists(public_path('logo.png')) ? filemtime(public_path('logo.png')) : time()); ?>" alt="Logo" class="h-full w-full object-contain">
                    </div>
                    <div>
                        <span class="font-bold text-white heading-font text-base block tracking-tight">BKPSDM</span>
                        <span class="text-xs text-blue-100 font-medium block">Kabupaten Banjarnegara</span>
                    </div>
                </div>

                <!-- Card Container (Floating White Card for Form & Header) -->
                <div class="w-full max-w-md mx-auto lg:mx-0 relative z-10 bg-white dark:bg-gray-900 rounded-3xl p-6 sm:p-8 shadow-2xl border border-gray-100 dark:border-gray-800 lg:shadow-none lg:border-none lg:bg-transparent lg:p-0">
                    <?php echo e($slot); ?>

                </div>

                <!-- Footer -->
                <div class="mt-8 lg:mt-16 text-center lg:text-left relative z-10">
                    <p class="text-xs text-gray-400">&copy; <?php echo e(date('Y')); ?> BKPSDM Kabupaten Banjarnegara. All rights reserved.</p>
                </div>
            </div>
        </div>
    </body>
</html>
<?php /**PATH D:\BKPSDM TAMU DAN ADUAN\Data Tamu dan Aduan\resources\views/layouts/guest.blade.php ENDPATH**/ ?>