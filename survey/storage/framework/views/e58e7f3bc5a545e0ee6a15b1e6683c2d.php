<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="h-full scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title>
            <?php if(isset($title)): ?>
                <?php echo html_entity_decode(trim(strip_tags((string) $title)), ENT_QUOTES, 'UTF-8'); ?> - <?php echo e(config('app.name', 'Survei Kepuasan BKPSDM')); ?>

            <?php else: ?>
                Survei Kepuasan Masyarakat — BKPSDM Kab. Banjarnegara
            <?php endif; ?>
        </title>

        <!-- Favicon Logo BKPSDM di Title Tab Browser -->
        <link rel="icon" type="image/png" href="<?php echo e(asset('logo.png')); ?>?v=<?php echo e(file_exists(public_path('logo.png')) ? filemtime(public_path('logo.png')) : time()); ?>">
        <link rel="shortcut icon" type="image/png" href="<?php echo e(asset('logo.png')); ?>?v=<?php echo e(file_exists(public_path('logo.png')) ? filemtime(public_path('logo.png')) : time()); ?>">
        <meta name="description" content="Portal Resmi Survei Kepuasan Masyarakat BKPSDM Kabupaten Banjarnegara Berdasarkan Permen PANRB No. 14 Tahun 2017 & No. 9 Tahun 2024.">

        <!-- Fonts (Inter & Plus Jakarta Sans & Outfit) & Font Awesome -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <!-- Scripts & Styles -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

        <style>
            body { font-family: 'Inter', 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
            .heading-font { font-family: 'Outfit', sans-serif; }
        </style>
    </head>
    <body class="min-h-screen bg-[#f8fafc] text-slate-800 antialiased font-sans relative flex flex-col selection:bg-blue-600 selection:text-white overflow-x-hidden" x-data="{ mobileMenuOpen: false }">
        
        <!-- ============================================
             Navbar Full-Width Transparan / Clean White
             ============================================ -->
        <header class="sticky top-0 z-50 w-full bg-white border-b border-slate-100 shadow-sm">
            <div class="w-full px-4 sm:px-8 lg:px-12 py-3.5 flex justify-between items-center">
                
                <!-- Pojok Kiri Maksimal: Logo & Branding BKPSDM -->
                <a href="<?php echo e(route('landing')); ?>" class="flex items-center gap-3.5 group no-underline shrink-0">
                    <img src="<?php echo e(asset('logo.png')); ?>" alt="Logo BKPSDM" class="h-10 sm:h-12 w-auto object-contain transition-transform duration-300 group-hover:scale-105 shrink-0">
                    <div class="flex flex-col">
                        <span class="font-extrabold text-slate-900 text-lg tracking-tight leading-tight">BKPSDM</span>
                        <span class="text-[10px] text-slate-500 font-semibold tracking-wider">Kabupaten Banjarnegara</span>
                    </div>
                </a>

                <!-- Tengah: Navlink ala skm.go.id -->
                <nav class="hidden md:flex items-center gap-8 lg:gap-10">
                    <a href="<?php echo e(route('landing')); ?>#ikm-section" class="text-slate-700 hover:text-blue-600 font-semibold text-sm transition-colors duration-200">
                        IKM
                    </a>
                    <a href="<?php echo e(route('landing')); ?>#syarat-ketentuan" class="text-slate-700 hover:text-blue-600 font-semibold text-sm transition-colors duration-200">
                        Syarat & Ketentuan
                    </a>
                    <a href="<?php echo e(route('landing')); ?>#kebijakan-privasi" class="text-slate-700 hover:text-blue-600 font-semibold text-sm transition-colors duration-200">
                        Kebijakan Privasi
                    </a>
                    <a href="<?php echo e(route('survey.index')); ?>" class="text-slate-700 hover:text-blue-600 font-semibold text-sm transition-colors duration-200">
                        Form Survei
                    </a>
                </nav>

                <!-- Pojok Kanan Maksimal: Button Isi Survei (Outline Hitam, Teks Hitam, Tanpa Warna BG) -->
                <div class="flex items-center gap-3 shrink-0">
                    <a href="<?php echo e(route('survey.index')); ?>" class="hidden sm:inline-flex items-center justify-center gap-2 px-5 py-2 text-xs font-extrabold text-slate-900 bg-transparent border border-slate-900 hover:bg-slate-900 hover:text-white rounded-xl transition-all">
                        <span>Isi Survei</span>
                    </a>

                    <!-- Mobile Menu Toggle Button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="md:hidden p-2 rounded-xl bg-slate-100 text-slate-700 hover:text-blue-600 focus:outline-none" aria-label="Toggle Navigation">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" x-show="!mobileMenuOpen">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" x-show="mobileMenuOpen" style="display: none;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation Dropdown -->
            <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4" class="md:hidden bg-white border-b border-slate-200 px-4 pt-3 pb-6 space-y-2 shadow-xl" style="display: none;">
                <a href="<?php echo e(route('landing')); ?>#ikm-section" @click="mobileMenuOpen = false" class="block px-4 py-2.5 rounded-xl font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-600">
                    IKM
                </a>
                <a href="<?php echo e(route('landing')); ?>#syarat-ketentuan" @click="mobileMenuOpen = false" class="block px-4 py-2.5 rounded-xl font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-600">
                    Syarat & Ketentuan
                </a>
                <a href="<?php echo e(route('landing')); ?>#kebijakan-privasi" @click="mobileMenuOpen = false" class="block px-4 py-2.5 rounded-xl font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-600">
                    Kebijakan Privasi
                </a>
                <a href="<?php echo e(route('survey.index')); ?>" @click="mobileMenuOpen = false" class="block px-4 py-2.5 rounded-xl font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-600">
                    Form Survei
                </a>
                <div class="pt-2">
                    <a href="<?php echo e(route('survey.index')); ?>" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-extrabold text-slate-900 bg-transparent border border-slate-900 hover:bg-slate-900 hover:text-white rounded-xl transition-all">
                        Mulai Isi Survei
                    </a>
                </div>
            </div>
        </header>

        <!-- ============================================
             Main Content Container
             ============================================ -->
        <main class="flex-1 w-full relative z-10">
            <?php echo e($slot); ?>

        </main>

        <!-- ============================================
             Footer Dark (#0b1329)
             ============================================ -->
        <footer class="relative z-10 bg-[#0b1329] text-white py-8 border-t border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative">
                
                <!-- Copyright Text -->
                <p class="text-xs text-slate-400 font-medium tracking-wide">
                    &copy; Copyright <?php echo e(date('Y')); ?>. All rights reserved. BKPSDM Kabupaten Banjarnegara.
                </p>

                <!-- Scroll to Top Button -->
                <a href="#top" class="fixed bottom-6 right-6 z-50 h-10 w-10 rounded-xl bg-blue-600 text-white flex items-center justify-center shadow-lg hover:bg-blue-700 transition-colors" aria-label="Scroll to top">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7" />
                    </svg>
                </a>
            </div>
        </footer>
    </body>
</html>
<?php /**PATH D:\BKPSDM TAMU DAN ADUAN\survey\resources\views/layouts/guest.blade.php ENDPATH**/ ?>