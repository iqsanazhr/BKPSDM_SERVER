<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Online BKPSDM — Kabupaten Banjarnegara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo e(asset('logo.png')); ?>">
    <link rel="shortcut icon" type="image/png" href="<?php echo e(asset('logo.png')); ?>">

    <!-- Fonts (Inter, Plus Jakarta Sans, Outfit) & FontAwesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body { font-family: 'Inter', 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        .heading-font { font-family: 'Outfit', sans-serif; }
        
        .btn-skm-primary {
            background-color: #2b4bab;
            color: #ffffff;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .btn-skm-primary:hover {
            background-color: #1e3b8a;
            box-shadow: 0 10px 20px -5px rgba(43, 75, 171, 0.4);
            transform: translateY(-1px);
        }

        /* 3D CardSwap Styles (Optimized for Desktop & Mobile) */
        .card-swap-viewport {
            position: relative;
            width: 100%;
            min-height: 380px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-swap-container {
            position: absolute;
            width: 340px;
            height: 250px;
            perspective: 900px;
            overflow: visible;
        }

        .card-swap-item {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%;
            height: 100%;
            border-radius: 20px;
            transform-style: preserve-3d;
            will-change: transform;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
            box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.25), 0 0 0 1px rgba(255, 255, 255, 0.3) inset;
            cursor: pointer;
            user-select: none;
            transition: border-color 0.3s;
        }

        /* Infinite Marquee CSS Animation */
        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: flex;
            width: 200%;
            animation: marquee 25s linear infinite;
        }
        .animate-marquee:hover {
            animation-play-state: paused;
        }

        /* Full-Width FlowingMenu Component CSS (Royal Blue Theme) */
        .flowing-menu-wrap {
            width: 100%;
            background-color: #2b4bab;
            overflow: hidden;
        }
        .flowing-menu {
            display: flex;
            flex-direction: column;
            width: 100%;
            margin: 0;
            padding: 0;
            gap: 0.5rem;
        }
        .flowing-menu-item {
            position: relative;
            overflow: hidden;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 20px;
        }
        .flowing-menu-item:first-child {
            border-top: none;
        }
        .flowing-menu-link {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.75rem 1.25rem;
            position: relative;
            cursor: pointer;
            text-decoration: none;
            white-space: normal;
            text-align: center;
            font-weight: 800;
            font-size: 1.35rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #ffffff;
            transition: color 0.3s;
        }
        .flowing-marquee {
            position: absolute;
            top: 0;
            left: 0;
            overflow: hidden;
            width: 100%;
            height: 100%;
            pointer-events: none;
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2);
            transform: translate3d(0, 101%, 0);
        }
        .flowing-marquee-inner-wrap {
            height: 100%;
            width: 100%;
            overflow: hidden;
            display: flex;
            align-items: center;
            border-radius: 20px;
        }
        .flowing-marquee-inner {
            display: flex;
            align-items: center;
            position: relative;
            height: 100%;
            width: fit-content;
            will-change: transform;
        }
        .flowing-marquee-part {
            display: flex;
            align-items: center;
            flex-shrink: 0;
            color: #2b4bab;
            font-weight: 900;
            font-size: 1.35rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .flowing-marquee-part span {
            padding: 0 1.25rem;
            white-space: nowrap;
        }
        .flowing-marquee-img {
            width: 64px;
            height: 40px;
            margin: 0 0.85rem;
            border-radius: 12px;
            background-size: cover;
            background-position: center;
            border: 2px solid #2b4bab;
            box-shadow: 0 4px 12px rgba(43, 75, 171, 0.25);
        }

        /* Responsive Breakpoints for Mobile View */
        @media (max-width: 640px) {
            .card-swap-viewport {
                min-height: 260px;
            }
            .card-swap-container {
                width: 255px;
                height: 185px;
                transform: translate(0, 0);
            }
            .flowing-menu-link {
                padding: 1.25rem 0.85rem;
                font-size: 0.95rem;
                line-height: 1.3;
            }
            .flowing-marquee-part {
                font-size: 0.95rem;
            }
            .flowing-marquee-img {
                width: 48px;
                height: 30px;
                margin: 0 0.5rem;
            }
            .flowing-marquee, .flowing-menu-item {
                border-radius: 14px;
            }
        }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 antialiased font-sans min-h-screen flex flex-col justify-between selection:bg-blue-600 selection:text-white overflow-x-hidden">

    <!-- ============================================
         HERO SECTION (Top-to-Bottom Wave Flow & Responsive Navbar)
         ============================================ -->
    <section id="beranda" class="relative bg-[#2b4bab] text-white min-h-[640px] lg:min-h-[760px] flex flex-col justify-between overflow-hidden">
        
        <!-- Subtle Glow Overlay -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[950px] h-[450px] bg-blue-300/15 blur-[130px] pointer-events-none rounded-full"></div>

        <!-- Floating Transparent Navbar (Mobile-Optimized & Perfectly Centered Nav) -->
        <header class="relative z-50 bg-transparent w-full gsap-anim-header">
            <div class="w-full px-4 sm:px-8 lg:px-12 h-20 sm:h-24 flex items-center justify-between relative">
                
                <!-- Branding Logo -->
                <a href="<?php echo e(route('landing')); ?>" class="flex items-center gap-2.5 sm:gap-3.5 group no-underline shrink-0 z-10">
                    <img src="<?php echo e(asset('logo.png')); ?>" alt="Logo BKPSDM BKD" class="h-9 sm:h-12 w-auto object-contain transition-transform duration-300 group-hover:scale-105 drop-shadow-md">
                    <div class="flex flex-col">
                        <span class="font-extrabold text-white text-sm sm:text-lg tracking-tight leading-tight group-hover:text-blue-200 transition">LAYANAN ONLINE</span>
                        <span class="text-[9px] sm:text-[11px] text-blue-200 font-bold uppercase tracking-wider leading-none">BKPSDM KAB. BANJARNEGARA</span>
                    </div>
                </a>

                <!-- Middle Nav Links (Mathematical 100% Center Alignment) -->
                <nav class="hidden md:flex items-center gap-8 text-xs sm:text-sm font-semibold text-white drop-shadow-sm absolute left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2 z-10">
                    <a href="#beranda" class="hover:text-blue-200 transition-colors py-2">Beranda</a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('asn_auth')): ?>
                        <a href="<?php echo e(route('asn.dashboard')); ?>" class="hover:text-blue-200 transition-colors py-2">Dashboard</a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <a href="#cek-tiket" class="hover:text-blue-200 transition-colors py-2">Cek Tiket</a>
                    <a href="#statistik-pelayanan" class="hover:text-blue-200 transition-colors py-2">Statistik</a>
                    <a href="#layanan-fitur" class="hover:text-blue-200 transition-colors py-2">Fasilitas</a>
                </nav>

                <!-- Right Action Buttons -->
                <div class="flex items-center gap-2 sm:gap-3 shrink-0 z-10">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('asn_auth')): ?>
                        <?php $asnUser = session('asn_auth'); ?>
                        <a href="<?php echo e(route('konsultasi.pilih')); ?>" class="px-3.5 sm:px-5 py-2 sm:py-2.5 bg-white hover:bg-blue-50 text-[#2b4bab] font-extrabold text-[11px] sm:text-xs rounded-xl shadow-lg transition flex items-center gap-1.5 sm:gap-2">
                            <i class="fa-solid fa-plus text-[10px] sm:text-xs"></i>
                            <span>Konsultasi Baru</span>
                        </a>

                        <!-- Profile Circle Avatar with Dropdown Menu (Alpine.js) -->
                        <div x-data="{ openProfile: false }" @click.outside="openProfile = false" class="relative z-10">
                            <button type="button" @click="openProfile = !openProfile" class="flex items-center gap-1.5 p-0.5 sm:p-1 bg-white/10 hover:bg-white/20 rounded-full transition border border-white/20 backdrop-blur-md focus:outline-none cursor-pointer" title="Profil ASN">
                                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white text-[#2b4bab] font-extrabold text-xs sm:text-sm flex items-center justify-center shadow-md uppercase border-2 border-blue-200">
                                    <?php echo e(strtoupper(substr($asnUser['nama'] ?? 'ASN', 0, 2))); ?>

                                </div>
                                <i class="fa-solid fa-chevron-down text-white text-[9px] sm:text-[10px] pr-1.5 sm:pr-2 transition-transform duration-200" :class="{ 'rotate-180': openProfile }"></i>
                            </button>

                            <!-- Dropdown Menu Box -->
                            <div x-show="openProfile"
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                                 x-cloak
                                 class="absolute right-0 mt-2 w-60 sm:w-64 bg-white text-slate-800 rounded-2xl p-3.5 sm:p-4 shadow-2xl border border-slate-200/90 z-50 space-y-3">
                                
                                <!-- Profile User Info Header -->
                                <div class="space-y-1 border-b border-slate-100 pb-3">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full bg-blue-50 text-[#2b4bab] font-extrabold text-xs flex items-center justify-center border border-blue-100 shrink-0">
                                            <?php echo e(strtoupper(substr($asnUser['nama'] ?? 'ASN', 0, 2))); ?>

                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <span class="font-extrabold text-slate-900 text-xs block truncate"><?php echo e($asnUser['nama']); ?></span>
                                            <span class="text-[10px] sm:text-[11px] font-mono text-slate-500 block truncate">NIP: <?php echo e($asnUser['nip']); ?></span>
                                        </div>
                                    </div>
                                    <p class="text-[10px] text-slate-400 font-medium truncate pt-1"><?php echo e($asnUser['instansi'] ?? 'ASN Banjarnegara'); ?></p>
                                </div>

                                <!-- Menu Items -->
                                <div class="space-y-1">
                                    <a href="<?php echo e(route('asn.dashboard')); ?>" class="w-full px-3 py-2 text-xs font-bold text-slate-700 hover:text-[#2b4bab] hover:bg-blue-50 rounded-xl transition flex items-center gap-2">
                                        <i class="fa-solid fa-gauge-high text-blue-600 text-xs"></i>
                                        <span>Dashboard ASN</span>
                                    </a>

                                    <a href="<?php echo e(route('konsultasi.pilih')); ?>" class="w-full px-3 py-2 text-xs font-bold text-slate-700 hover:text-[#2b4bab] hover:bg-blue-50 rounded-xl transition flex items-center gap-2">
                                        <i class="fa-solid fa-comments text-blue-600 text-xs"></i>
                                        <span>Konsultasi Baru</span>
                                    </a>

                                    <form action="<?php echo e(route('logout')); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="w-full px-3 py-2 text-xs font-bold text-red-600 hover:bg-red-50 rounded-xl transition flex items-center gap-2 text-left cursor-pointer">
                                            <i class="fa-solid fa-right-from-bracket text-red-500 text-xs"></i>
                                            <span>Logout Akun ASN</span>
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Saat Belum Login: Button Login ASN & Ajukan Konsultasi -->
                        <a href="<?php echo e(route('login')); ?>" class="px-3.5 sm:px-5 py-2 sm:py-2.5 bg-white hover:bg-blue-50 text-[#2b4bab] font-extrabold text-[11px] sm:text-xs rounded-xl shadow-lg transition flex items-center gap-1.5 sm:gap-2">
                            <span>Ajukan Konsultasi</span>
                            <i class="fa-solid fa-arrow-right text-[10px] sm:text-xs"></i>
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </header>

        <!-- Hero Content Area -->
        <div class="relative z-10 pt-10 sm:pt-20 pb-8 sm:pb-14 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto text-center space-y-6 sm:space-y-8 my-auto">

            <!-- Headline -->
            <h1 class="hero-anim-title text-3xl sm:text-6xl lg:text-7xl font-extrabold heading-font tracking-tight text-white leading-[1.15] drop-shadow-md">
                Layanan Konsultasi Digital ASN <br>
                <span class="text-blue-200 drop-shadow-sm">BKPSDM Banjarnegara</span>
            </h1>

            <!-- Subtitle -->
            <p class="hero-anim-sub text-xs sm:text-xl text-slate-100 font-normal leading-relaxed max-w-3xl mx-auto drop-shadow-xs">
                Solusi cepat, tepat, dan responsif untuk konsultasi SIMPEG, Penilaian Kinerja (SKP), Cuti, Mutasi, dan permasalahan kepegawaian ASN secara online.
            </p>

            <!-- Form Cek Tiket -->
            <div id="cek-tiket" class="hero-anim-form pt-2 max-w-xl mx-auto space-y-3.5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
                    <div class="bg-red-600/90 backdrop-blur-xl text-white p-3.5 rounded-2xl text-xs font-bold shadow-2xl flex items-center justify-between border border-red-300 animate-bounce">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-circle-exclamation text-amber-200 text-sm"></i>
                            <span><?php echo e(session('error')); ?></span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-white/80 hover:text-white text-xs px-2 py-1 rounded-lg">✕</button>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
                    <div class="bg-emerald-600/90 backdrop-blur-xl text-white p-3.5 rounded-2xl text-xs font-bold shadow-2xl flex items-center justify-between border border-emerald-300">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-circle-check text-emerald-200 text-sm"></i>
                            <span><?php echo e(session('success')); ?></span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-white/80 hover:text-white text-xs px-2 py-1 rounded-lg">✕</button>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <form action="<?php echo e(route('check.tiket')); ?>" method="POST" class="bg-white/95 backdrop-blur-xl p-2 sm:p-3 rounded-2xl border border-white/40 shadow-2xl flex flex-col sm:flex-row gap-2 items-center">
                    <?php echo csrf_field(); ?>
                    <div class="relative w-full flex-1">
                        <i class="fa-solid fa-ticket absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs sm:text-sm"></i>
                        <input type="text" name="kode_tiket" required placeholder="Masukkan Kode Tiket (LKN-202607-XXXX)..." class="w-full pl-10 pr-3.5 py-2.5 sm:py-3 bg-slate-50 text-slate-900 placeholder:text-slate-400 rounded-xl text-xs sm:text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-blue-600 border border-slate-200 transition">
                    </div>
                    
                    <button type="submit" class="btn-skm-primary w-full sm:w-auto px-5 py-2.5 sm:py-3 font-extrabold text-xs sm:text-sm rounded-xl transition flex items-center justify-center gap-2 shrink-0">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span>Cek Tiket</span>
                    </button>
                </form>

                <p class="text-[11px] sm:text-xs text-white/95 flex items-center justify-center gap-1.5 font-medium drop-shadow-xs">
                    <i class="fa-solid fa-shield-halved text-blue-200"></i>
                    <span>Privasi Identitas Pemohon Terjamin (Ter-Sensor Aman)</span>
                </p>
            </div>

        </div>

        <!-- Wave Separator -->
        <div class="w-full overflow-hidden leading-none z-10 relative mt-auto pointer-events-none bg-[#2b4bab]">
            <svg class="relative block w-full h-[120px] sm:h-[260px] lg:h-[320px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" preserveAspectRatio="none">
                <rect width="1440" height="320" fill="#f8fafc"/>
                <path d="M 0 0 C 420 280, 720 20, 1100 280 C 1280 340, 1380 260, 1440 280 L 1440 0 L 0 0 Z" fill="#93c5fd"/>
                <path d="M 0 0 C 380 230, 680 -20, 1020 220 C 1220 290, 1350 210, 1440 230 L 1440 0 L 0 0 Z" fill="#4d74e6"/>
                <path d="M 0 0 C 340 170, 640 -60, 940 160 C 1150 230, 1320 150, 1440 170 L 1440 0 L 0 0 Z" fill="#2b4bab"/>
            </svg>
        </div>
    </section>

    <main class="flex-1">
        <!-- ============================================
             SECTION 2: REKAPITULASI STATISTIK (MOBILE-OPTIMIZED)
             ============================================ -->
        <section id="statistik-pelayanan" class="py-8 sm:py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto relative z-10 space-y-8">
            
            <div class="sec2-title text-center max-w-3xl mx-auto space-y-2">
                <div class="inline-flex items-center gap-2 bg-blue-50 px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full border border-blue-100">
                    <span class="relative flex h-2 w-2 sm:h-2.5 sm:w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 sm:h-2.5 sm:w-2.5 bg-emerald-500"></span>
                    </span>
                    <span class="text-[10px] sm:text-xs font-bold text-blue-700 uppercase tracking-widest">Pemantauan Real-Time</span>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showKonsultasiStats): ?>
                    <h2 class="text-xl sm:text-4xl font-extrabold text-[#2b4bab] heading-font tracking-tight">Statistik Layanan Konsultasi</h2>
                <?php else: ?>
                    <h2 class="text-xl sm:text-4xl font-extrabold text-[#2b4bab] heading-font tracking-tight">Statistik Bidang & Layanan</h2>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Open Minimalist Metrics Grid (Mobile Responsive Stack/Grid) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 sm:gap-0 items-center justify-center bg-white sm:bg-transparent p-6 sm:p-0 rounded-2xl sm:rounded-none border border-slate-200/80 sm:border-none shadow-xs sm:shadow-none">
                           <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showKonsultasiStats): ?>
                    <!-- Metric 1 -->
                    <div class="sec2-metric flex flex-col items-center text-center px-4 sm:border-r sm:border-slate-200/80 space-y-1.5">
                        <div class="flex items-baseline gap-1">
                            <span class="counter-number text-3xl sm:text-5xl font-extrabold text-slate-900 heading-font leading-none" data-target="<?php echo e($totalKonsultasi); ?>">0</span>
                            <span class="text-xs sm:text-sm font-bold text-blue-600">+</span>
                        </div>
                        <span class="text-xs font-extrabold text-slate-700 uppercase tracking-wider block">Total Konsultasi</span>
                        <span class="text-[11px] text-slate-400 font-medium">Permohonan diajukan</span>
                    </div>

                    <!-- Metric 2 -->
                    <div class="sec2-metric flex flex-col items-center text-center px-4 sm:border-r sm:border-slate-200/80 space-y-1.5 border-t border-slate-100 sm:border-t-0 pt-4 sm:pt-0">
                        <div class="flex items-baseline gap-1">
                            <span class="counter-number text-3xl sm:text-5xl font-extrabold text-slate-900 heading-font leading-none" data-target="<?php echo e($totalSelesai); ?>">0</span>
                            <span class="text-[11px] sm:text-xs font-bold text-emerald-500">Tiket</span>
                        </div>
                        <span class="text-xs font-extrabold text-slate-700 uppercase tracking-wider block">Konsultasi Selesai</span>
                        <span class="text-[11px] text-slate-400 font-medium">Telah terselesaikan</span>
                    </div>

                    <!-- Metric 3 -->
                    <div class="sec2-metric flex flex-col items-center text-center px-4 space-y-1.5 border-t border-slate-100 sm:border-t-0 pt-4 sm:pt-0">
                        <div class="flex items-baseline gap-1">
                            <span class="counter-number text-3xl sm:text-5xl font-extrabold text-slate-900 heading-font leading-none" data-target="<?php echo e($totalProses); ?>">0</span>
                            <span class="text-[11px] sm:text-xs font-bold text-amber-500">Proses</span>
                        </div>
                        <span class="text-xs font-extrabold text-slate-700 uppercase tracking-wider block">Dalam Penanganan</span>
                        <span class="text-[11px] text-slate-400 font-medium">Sedang diproses staff</span>
                    </div>
                <?php else: ?>
                    <!-- Alternate Metric 1 -->
                    <div class="sec2-metric flex flex-col items-center text-center px-4 sm:border-r sm:border-slate-200/80 space-y-1.5">
                        <div class="flex items-baseline gap-1">
                            <span class="counter-number text-3xl sm:text-5xl font-extrabold text-slate-900 heading-font leading-none" data-target="<?php echo e($totalBidang); ?>">0</span>
                            <span class="text-xs sm:text-sm font-bold text-indigo-600">+</span>
                        </div>
                        <span class="text-xs font-extrabold text-slate-700 uppercase tracking-wider block">Total Bidang</span>
                        <span class="text-[11px] text-slate-400 font-medium">Unit Kerja Tersedia</span>
                    </div>

                    <!-- Alternate Metric 2 -->
                    <div class="sec2-metric flex flex-col items-center text-center px-4 sm:border-r sm:border-slate-200/80 space-y-1.5 border-t border-slate-100 sm:border-t-0 pt-4 sm:pt-0">
                        <div class="flex items-baseline gap-1">
                            <span class="counter-number text-3xl sm:text-5xl font-extrabold text-slate-900 heading-font leading-none" data-target="<?php echo e($totalLayananOnline); ?>">0</span>
                            <span class="text-[11px] sm:text-xs font-bold text-blue-500">Kategori</span>
                        </div>
                        <span class="text-xs font-extrabold text-slate-700 uppercase tracking-wider block">Total Layanan Online</span>
                        <span class="text-[11px] text-slate-400 font-medium">Layanan yang dilayani</span>
                    </div>

                    <!-- Alternate Metric 3 -->
                    <div class="sec2-metric flex flex-col items-center text-center px-4 space-y-1.5 border-t border-slate-100 sm:border-t-0 pt-4 sm:pt-0">
                        <div class="flex items-baseline gap-1">
                            <span class="counter-number text-3xl sm:text-5xl font-extrabold text-slate-900 heading-font leading-none" data-target="<?php echo e($totalStaff); ?>">0</span>
                            <span class="text-[11px] sm:text-xs font-bold text-teal-500">Orang</span>
                        </div>
                        <span class="text-xs font-extrabold text-slate-700 uppercase tracking-wider block">Total Staff Layanan</span>
                        <span class="text-[11px] text-slate-400 font-medium">Tim siap melayani</span>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Pita Informasi Resmi Instansi (Marquee Ticker) -->
            <div class="sec2-ticker bg-gradient-to-r from-blue-900 via-[#2b4bab] to-blue-900 text-white rounded-2xl p-2.5 sm:p-3 shadow-md overflow-hidden border border-blue-700/50">
                <div class="flex items-center gap-2.5 sm:gap-3">
                    <div class="shrink-0 bg-white/20 backdrop-blur-md px-2.5 sm:px-3.5 py-1 rounded-xl text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-blue-100 flex items-center gap-1.5 border border-white/20">
                        <i class="fa-solid fa-bullhorn text-amber-300 text-[10px] sm:text-xs"></i>
                        <span>Info Terkini</span>
                    </div>

                    <div class="overflow-hidden relative w-full">
                        <div class="animate-marquee whitespace-nowrap text-[11px] sm:text-xs font-medium text-blue-50 flex items-center gap-6 sm:gap-8">
                            <span class="inline-flex items-center gap-2">
                                <i class="fa-solid fa-circle text-[7px] text-emerald-400"></i>
                                Layanan Konsultasi Digital BKPSDM Banjarnegara Beroperasional Normal (Aktif 24 Jam)
                            </span>
                            <span class="inline-flex items-center gap-2">
                                <i class="fa-solid fa-circle text-[7px] text-blue-300"></i>
                                Layanan Utama: SIMPEG, Penilaian Kinerja e-SKP, Cuti &amp; Mutasi Kepegawaian ASN
                            </span>
                            <span class="inline-flex items-center gap-2">
                                <i class="fa-solid fa-circle text-[7px] text-amber-300"></i>
                                Privasi &amp; Kerahasiaan Identitas Pemohon Terjamin Ditangani Oleh Tim Teknis Resmi
                            </span>

                            <span class="inline-flex items-center gap-2">
                                <i class="fa-solid fa-circle text-[7px] text-emerald-400"></i>
                                Layanan Konsultasi Digital BKPSDM Banjarnegara Beroperasional Normal (Aktif 24 Jam)
                            </span>
                            <span class="inline-flex items-center gap-2">
                                <i class="fa-solid fa-circle text-[7px] text-blue-300"></i>
                                Layanan Utama: SIMPEG, Penilaian Kinerja e-SKP, Cuti &amp; Mutasi Kepegawaian ASN
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </section>

        <!-- ============================================
             SECTION 3: FASILITAS UTAMA LAYANAN (GENEROUS MOBILE TOP MARGIN & LOWER POSITION)
             ============================================ -->
        <section id="layanan-fitur" class="py-10 sm:py-20 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
            <div class="flex flex-col lg:grid lg:grid-cols-12 gap-6 lg:gap-10 items-center">
                
                <!-- Title & Description Header (Always Top - Relative Z-20 Layer) -->
                <div class="w-full lg:col-span-6 space-y-4 sm:space-y-5 text-center lg:text-left order-1 relative z-20">
                    <h2 class="sec3-title text-2xl sm:text-5xl font-extrabold text-[#2b4bab] heading-font tracking-tight leading-tight">
                        Layanan kepegawaian <br class="hidden sm:inline">
                        kini lebih mudah &amp; cepat.
                    </h2>
                    
                    <!-- Paragraph Hidden on Mobile -->
                    <p class="sec3-desc hidden sm:block text-slate-600 text-xs sm:text-base font-medium leading-relaxed max-w-lg mx-auto lg:mx-0">
                        Nikmati kemudahan pengajuan konsultasi SIMPEG, penilaian kinerja e-SKP, permohonan cuti, hingga usulan mutasi karir secara digital. Solusi cepat dan tepat diberikan langsung oleh tim teknis analis kepegawaian BKPSDM Kabupaten Banjarnegara.
                    </p>

                    <!-- CTA Button (Desktop Only Location) -->
                    <div class="sec3-btn hidden lg:block pt-2">
                        <a href="<?php echo e(session()->has('asn_auth') ? route('konsultasi.pilih') : route('login')); ?>" class="btn-skm-primary px-6 py-3.5 rounded-2xl font-extrabold text-xs inline-flex items-center justify-center gap-2.5 shadow-md">
                            <span>Ajukan Konsultasi Sekarang</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- 3D Animated CardSwap Stack (Order 2 - Placed Lower on Mobile with mt-16 & pt-4) -->
                <div class="w-full lg:col-span-6 flex justify-center items-center sec3-cards order-2 relative z-10 mt-16 mb-8 sm:my-0 pt-4 sm:pt-0">
                    <div class="card-swap-viewport">
                        <div class="card-swap-container">
                            
                            <!-- Card 1: SIMPEG & Data Mandiri -->
                            <div class="card-swap-item bg-gradient-to-br from-[#2b4bab] to-[#1e3a8a] text-white p-5 sm:p-6 flex flex-col justify-between">
                                <div class="flex items-center justify-between">
                                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-lg sm:text-xl text-white">
                                        <i class="fa-solid fa-user-gear"></i>
                                    </div>
                                    <span class="px-2.5 py-1 bg-white/20 backdrop-blur-md rounded-full text-[9px] sm:text-[10px] font-bold text-blue-100 uppercase tracking-wider">
                                        Sinkronisasi Sistem
                                    </span>
                                </div>
                                <div class="space-y-1">
                                    <h3 class="font-extrabold text-base sm:text-lg text-white heading-font">SIMPEG &amp; Data Mandiri</h3>
                                    <p class="text-blue-100 text-[11px] sm:text-xs leading-relaxed line-clamp-2">
                                        Pembaruan data pribadi, kendala login SIMPEG, perbaikan riwayat keluarga.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between pt-1.5 text-[10px] sm:text-[11px] text-blue-200 border-t border-white/15">
                                    <span>Modul Kepegawaian #1</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </div>
                            </div>

                            <!-- Card 2: Penilaian Kinerja SKP -->
                            <div class="card-swap-item bg-gradient-to-br from-blue-700 to-indigo-900 text-white p-5 sm:p-6 flex flex-col justify-between">
                                <div class="flex items-center justify-between">
                                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-lg sm:text-xl text-white">
                                        <i class="fa-solid fa-chart-line"></i>
                                    </div>
                                    <span class="px-2.5 py-1 bg-white/20 backdrop-blur-md rounded-full text-[9px] sm:text-[10px] font-bold text-blue-100 uppercase tracking-wider">
                                        e-Kinerja BKN
                                    </span>
                                </div>
                                <div class="space-y-1">
                                    <h3 class="font-extrabold text-base sm:text-lg text-white heading-font">Penilaian Kinerja (SKP)</h3>
                                    <p class="text-blue-100 text-[11px] sm:text-xs leading-relaxed line-clamp-2">
                                        Penyusunan SKP tahunan/periodik, penilaian sasaran kinerja pegawai.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between pt-1.5 text-[10px] sm:text-[11px] text-blue-200 border-t border-white/15">
                                    <span>Modul Kepegawaian #2</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </div>
                            </div>

                            <!-- Card 3: Cuti, Mutasi & Karir -->
                            <div class="card-swap-item bg-gradient-to-br from-sky-700 to-blue-900 text-white p-5 sm:p-6 flex flex-col justify-between">
                                <div class="flex items-center justify-between">
                                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-lg sm:text-xl text-white">
                                        <i class="fa-solid fa-calendar-check"></i>
                                    </div>
                                    <span class="px-2.5 py-1 bg-white/20 backdrop-blur-md rounded-full text-[9px] sm:text-[10px] font-bold text-blue-100 uppercase tracking-wider">
                                        Layanan Utama
                                    </span>
                                </div>
                                <div class="space-y-1">
                                    <h3 class="font-extrabold text-base sm:text-lg text-white heading-font">Cuti, Mutasi &amp; Karir</h3>
                                    <p class="text-blue-100 text-[11px] sm:text-xs leading-relaxed line-clamp-2">
                                        Pengajuan cuti tahunan, mutasi unit &amp; usulan kenaikan pangkat.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between pt-1.5 text-[10px] sm:text-[11px] text-blue-200 border-t border-white/15">
                                    <span>Modul Kepegawaian #3</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </div>
                            </div>

                            <!-- Card 4: Diklat & Pengembangan Kompetensi -->
                            <div class="card-swap-item bg-gradient-to-br from-indigo-700 to-slate-900 text-white p-5 sm:p-6 flex flex-col justify-between">
                                <div class="flex items-center justify-between">
                                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-lg sm:text-xl text-white">
                                        <i class="fa-solid fa-graduation-cap"></i>
                                    </div>
                                    <span class="px-2.5 py-1 bg-white/20 backdrop-blur-md rounded-full text-[9px] sm:text-[10px] font-bold text-blue-100 uppercase tracking-wider">
                                        Pengembangan ASN
                                    </span>
                                </div>
                                <div class="space-y-1">
                                    <h3 class="font-extrabold text-base sm:text-lg text-white heading-font">Diklat &amp; Kompetensi</h3>
                                    <p class="text-blue-100 text-[11px] sm:text-xs leading-relaxed line-clamp-2">
                                        Konsultasi Jam Pelajaran (JP) &amp; sertifikasi kompetensi pegawai.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between pt-1.5 text-[10px] sm:text-[11px] text-blue-200 border-t border-white/15">
                                    <span>Modul Kepegawaian #4</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- CTA Button (Mobile View - Below 3D Cards - Order 3 - Relative Z-20 Layer) -->
                <div class="sec3-btn-mobile lg:hidden w-full text-center order-3 relative z-20 pt-2 sm:pt-0">
                    <a href="<?php echo e(session()->has('asn_auth') ? route('konsultasi.pilih') : route('login')); ?>" class="btn-skm-primary w-full max-w-xs px-6 py-3.5 rounded-2xl font-extrabold text-xs inline-flex items-center justify-center gap-2.5 shadow-md">
                        <span>Ajukan Konsultasi Sekarang</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

            </div>
        </section>

        <!-- ============================================
             SECTION 4: TOP 5 RANKING KATEGORI DENGAN FLOWING MENU (MOBILE RESPONSIVE)
             ============================================ -->
        <section class="relative bg-[#2b4bab] text-white mt-10 sm:mt-20 overflow-hidden">
            
            <!-- SINGLE CLEAN DEEP EXPRESSIVE WAVE TRANSITION -->
            <div class="w-full overflow-hidden leading-none relative pointer-events-none bg-[#f8fafc]">
                <svg class="relative block w-full h-[120px] sm:h-[220px] lg:h-[260px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" preserveAspectRatio="none">
                    <path d="M 0 320 C 320 60, 640 280, 960 70 C 1200 -30, 1360 130, 1440 90 L 1440 320 L 0 320 Z" fill="#2b4bab"/>
                </svg>
            </div>

            <!-- Content Area -->
            <div class="py-4 sm:py-10">
                
                <!-- Section Header -->
                <div class="max-w-4xl mx-auto px-4 text-center space-y-2.5 mb-6 sm:mb-12">
                    <div class="inline-flex items-center gap-1.5 bg-white/20 backdrop-blur-md px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full border border-white/30">
                        <i class="fa-solid fa-trophy text-amber-300 text-[10px] sm:text-xs"></i>
                        <span class="text-[10px] sm:text-xs font-bold text-white uppercase tracking-widest">Top 5 Kategori Terbanyak</span>
                    </div>
                    <h2 class="text-xl sm:text-4xl lg:text-5xl font-extrabold text-white heading-font tracking-tight">Ranking Topik Konsultasi ASN</h2>
                    <p class="text-blue-100 text-xs sm:text-base max-w-2xl mx-auto">Tekan atau arahkan kursor pada daftar ranking di bawah untuk pratinjau interaktif.</p>
                </div>

                <?php
                    $top5List = [
                        ['rank' => '#1', 'text' => '#1 SIMPEG & DATA MANDIRI ASN', 'sub' => 'Permohonan pembaruan profil & kendala login SIMPEG', 'img' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=400&q=80'],
                        ['rank' => '#2', 'text' => '#2 PENILAIAN KINERJA (E-SKP)', 'sub' => 'Penyusunan SKP & e-Kinerja BKN Banjarnegara', 'img' => 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=400&q=80'],
                        ['rank' => '#3', 'text' => '#3 CUTI & MUTASI KEPEGAWAIAN', 'sub' => 'Pengajuan cuti tahunan, alasan penting & mutasi unit', 'img' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=400&q=80'],
                        ['rank' => '#4', 'text' => '#4 KENAIKAN PANGKAT & KARIR', 'sub' => 'Pengusulan kenaikan pangkat & penyesuaian ijazah', 'img' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=400&q=80'],
                        ['rank' => '#5', 'text' => '#5 DIKLAT & KOMPETENSI ASN', 'sub' => 'Konsultasi Jam Pelajaran (JP) & sertifikasi kompetensi', 'img' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=400&q=80'],
                    ];
                ?>

                <!-- FlowingMenu (Mobile Optimized) -->
                <div class="flowing-menu-wrap max-w-5xl mx-auto px-3 sm:px-4">
                    <div class="flowing-menu">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $top5List; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="flowing-menu-item" data-text="<?php echo e($item['text']); ?> — <?php echo e(strtoupper($item['sub'])); ?>" data-img="<?php echo e($item['img']); ?>">
                                <a class="flowing-menu-link" href="<?php echo e(session()->has('asn_auth') ? route('konsultasi.pilih') : route('login')); ?>">
                                    <span><?php echo e($item['text']); ?></span>
                                </a>
                                <div class="flowing-marquee">
                                    <div class="flowing-marquee-inner-wrap">
                                        <div class="flowing-marquee-inner">
                                            <!-- Dynamically filled with repetitions -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>

            </div>

            <!-- BOTTOM HERO MATCHING WAVE SEPARATOR -->
            <div class="w-full overflow-hidden leading-none relative pointer-events-none bg-[#2b4bab]">
                <svg class="relative block w-full h-[120px] sm:h-[260px] lg:h-[320px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" preserveAspectRatio="none">
                    <rect width="1440" height="320" fill="#f8fafc"/>
                    <path d="M 0 0 C 420 280, 720 20, 1100 280 C 1280 340, 1380 260, 1440 280 L 1440 0 L 0 0 Z" fill="#93c5fd"/>
                    <path d="M 0 0 C 380 230, 680 -20, 1020 220 C 1220 290, 1350 210, 1440 230 L 1440 0 L 0 0 Z" fill="#4d74e6"/>
                    <path d="M 0 0 C 340 170, 640 -60, 940 160 C 1150 230, 1320 150, 1440 170 L 1440 0 L 0 0 Z" fill="#2b4bab"/>
                </svg>
            </div>

        </section>
    </main>

    <!-- ============================================
         Clean White Footer (Mobile Responsive)
         ============================================ -->
    <footer class="bg-[#f8fafc] text-slate-600 py-8 sm:py-12 border-t border-slate-200/80 text-xs relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6 pb-6 sm:pb-8 border-b border-slate-200/80 text-center md:text-left">
                <div class="flex flex-col sm:flex-row items-center gap-3">
                    <img src="<?php echo e(asset('logo.png')); ?>" alt="Logo BKPSDM BKD" class="h-10 w-auto object-contain">
                    <div>
                        <span class="font-extrabold text-slate-900 text-sm sm:text-base block leading-tight">BKPSDM Kabupaten Banjarnegara</span>
                        <span class="text-slate-500 text-[11px] sm:text-xs font-medium">Badan Kepegawaian dan Pengembangan Sumber Daya Manusia</span>
                    </div>
                </div>
                <div class="flex flex-wrap justify-center items-center gap-4 sm:gap-6 text-xs text-slate-600 font-semibold">
                    <a href="#beranda" class="hover:text-[#2b4bab] transition">Beranda</a>
                    <a href="#cek-tiket" class="hover:text-[#2b4bab] transition">Cek Tiket</a>
                    <a href="<?php echo e(route('login')); ?>" class="hover:text-[#2b4bab] transition">Login ASN</a>
                    <a href="<?php echo e(session()->has('asn_auth') ? route('konsultasi.pilih') : route('login')); ?>" class="hover:text-[#2b4bab] transition">Ajukan Konsultasi</a>
                </div>
            </div>

            <div class="flex flex-col md:flex-row items-center justify-between gap-3 text-center md:text-right">
                <p class="font-medium text-[11px] sm:text-xs">&copy; 2026 BKPSDM Kabupaten Banjarnegara. All rights reserved.</p>
                <p class="text-slate-400 font-medium text-[11px] sm:text-xs">Sistem Terintegrasi Buku Tamu, Layanan Online &amp; SKM.</p>
            </div>
        </div>
    </footer>

    <!-- ============================================
         GSAP ANIMATIONS & TOUCH LOGIC FOR FLOWING MENU
         ============================================ -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            gsap.registerPlugin(ScrollTrigger);

            // 1. Hero Load Entrance Animations
            const heroTl = gsap.timeline({ defaults: { ease: 'power3.out', duration: 1.2 } });
            heroTl
                .from('.gsap-anim-header', { y: -30, opacity: 0, duration: 1 })
                .from('.hero-anim-title', { y: 40, opacity: 0 }, '-=0.6')
                .from('.hero-anim-sub', { y: 30, opacity: 0 }, '-=0.8')
                .from('.hero-anim-form', { y: 25, opacity: 0, scale: 0.97 }, '-=0.8');

            // 2. Section 2 Scroll Reveal
            gsap.from('.sec2-title', {
                scrollTrigger: { trigger: '.sec2-title', start: 'top 85%' },
                y: 35,
                opacity: 0,
                duration: 1,
                ease: 'power3.out'
            });

            gsap.from('.sec2-metric', {
                scrollTrigger: { trigger: '#statistik-pelayanan', start: 'top 80%' },
                y: 40,
                opacity: 0,
                duration: 1,
                stagger: 0.15,
                ease: 'power3.out'
            });

            gsap.from('.sec2-ticker', {
                scrollTrigger: { trigger: '.sec2-ticker', start: 'top 90%' },
                y: 30,
                opacity: 0,
                duration: 1,
                ease: 'power3.out'
            });

            // 3. Counter-Up Animation
            const counterEls = document.querySelectorAll('.counter-number');
            let hasAnimatedCounters = false;

            function animateCounters() {
                counterEls.forEach(el => {
                    const target = parseInt(el.getAttribute('data-target') || '0', 10);
                    if (isNaN(target)) return;

                    const obj = { val: 0 };
                    gsap.to(obj, {
                        val: target,
                        duration: 1.8,
                        ease: 'power2.out',
                        onUpdate: () => {
                            el.textContent = Math.floor(obj.val);
                        }
                    });
                });
            }

            const statsSection = document.getElementById('statistik-pelayanan');
            if (statsSection) {
                ScrollTrigger.create({
                    trigger: statsSection,
                    start: 'top 80%',
                    onEnter: () => {
                        if (!hasAnimatedCounters) {
                            hasAnimatedCounters = true;
                            animateCounters();
                        }
                    }
                });
            }

            // 4. Section 3 Scroll Reveal
            gsap.from('.sec3-title', {
                scrollTrigger: { trigger: '.sec3-title', start: 'top 85%' },
                y: 40,
                opacity: 0,
                duration: 1,
                ease: 'power3.out'
            });

            gsap.from('.sec3-desc', {
                scrollTrigger: { trigger: '.sec3-desc', start: 'top 85%' },
                y: 30,
                opacity: 0,
                duration: 1,
                delay: 0.15,
                ease: 'power3.out'
            });

            gsap.from('.sec3-btn', {
                scrollTrigger: { trigger: '.sec3-btn', start: 'top 90%' },
                y: 25,
                opacity: 0,
                duration: 0.9,
                delay: 0.25,
                ease: 'power3.out'
            });

            gsap.from('.sec3-cards', {
                scrollTrigger: { trigger: '.sec3-cards', start: 'top 85%' },
                scale: 0.9,
                opacity: 0,
                duration: 1.2,
                ease: 'power3.out'
            });

            // 5. REACT BITS FLOWING MENU INTERACTIVE LOGIC (DESKTOP HOVER & MOBILE TOUCH)
            const menuItems = document.querySelectorAll('.flowing-menu-item');
            
            const distMetric = (x, y, x2, y2) => {
                const xDiff = x - x2;
                const yDiff = y - y2;
                return xDiff * xDiff + yDiff * yDiff;
            };

            const findClosestEdge = (mouseX, mouseY, width, height) => {
                const topEdgeDist = distMetric(mouseX, mouseY, width / 2, 0);
                const bottomEdgeDist = distMetric(mouseX, mouseY, width / 2, height);
                return topEdgeDist < bottomEdgeDist ? 'top' : 'bottom';
            };

            menuItems.forEach(item => {
                const text = item.getAttribute('data-text');
                const img = item.getAttribute('data-img');
                const marqueeInner = item.querySelector('.flowing-marquee-inner');
                const marquee = item.querySelector('.flowing-marquee');
                const link = item.querySelector('.flowing-menu-link');

                if (!marqueeInner || !text) return;

                let partsHtml = '';
                for (let i = 0; i < 6; i++) {
                    partsHtml += `
                        <div class="flowing-marquee-part">
                            <span>${text}</span>
                            <div class="flowing-marquee-img" style="background-image: url('${img}')"></div>
                        </div>
                    `;
                }
                marqueeInner.innerHTML = partsHtml;

                let marqueeAnimation = null;

                const setupMarquee = () => {
                    const firstPart = marqueeInner.querySelector('.flowing-marquee-part');
                    if (!firstPart) return;
                    const contentWidth = firstPart.offsetWidth;
                    if (!contentWidth) return;

                    if (marqueeAnimation) marqueeAnimation.kill();

                    marqueeAnimation = gsap.to(marqueeInner, {
                        x: -contentWidth,
                        duration: 12,
                        ease: 'none',
                        repeat: -1
                    });
                };

                setTimeout(setupMarquee, 100);

                const animDefaults = { duration: 0.5, ease: 'power2.out' };

                // Desktop Mouse Events
                link.addEventListener('mouseenter', (ev) => {
                    const rect = item.getBoundingClientRect();
                    const x = ev.clientX - rect.left;
                    const y = ev.clientY - rect.top;
                    const edge = findClosestEdge(x, y, rect.width, rect.height);

                    gsap.timeline({ defaults: animDefaults })
                        .set(marquee, { y: edge === 'top' ? '-101%' : '101%' }, 0)
                        .set(marqueeInner, { y: edge === 'top' ? '101%' : '-101%' }, 0)
                        .to([marquee, marqueeInner], { y: '0%' }, 0);
                });

                link.addEventListener('mouseleave', (ev) => {
                    const rect = item.getBoundingClientRect();
                    const x = ev.clientX - rect.left;
                    const y = ev.clientY - rect.top;
                    const edge = findClosestEdge(x, y, rect.width, rect.height);

                    gsap.timeline({ defaults: animDefaults })
                        .to(marquee, { y: edge === 'top' ? '-101%' : '101%' }, 0)
                        .to(marqueeInner, { y: edge === 'top' ? '101%' : '-101%' }, 0);
                });

                // Mobile Touch Events Support
                link.addEventListener('touchstart', () => {
                    gsap.timeline({ defaults: animDefaults })
                        .set(marquee, { y: '101%' }, 0)
                        .set(marqueeInner, { y: '-101%' }, 0)
                        .to([marquee, marqueeInner], { y: '0%' }, 0);
                }, { passive: true });

                link.addEventListener('touchend', () => {
                    setTimeout(() => {
                        gsap.timeline({ defaults: animDefaults })
                            .to(marquee, { y: '101%' }, 0)
                            .to(marqueeInner, { y: '-101%' }, 0);
                    }, 1200);
                }, { passive: true });
            });

            // 6. 3D CardSwap Animation for Section 3 (Snappy & Moderate Drop Distance)
            const container = document.querySelector('.card-swap-container');
            if (!container) return;

            const cardEls = Array.from(container.querySelectorAll('.card-swap-item'));
            if (cardEls.length < 2) return;

            const isMobile = window.innerWidth < 640;
            const cardDistance = isMobile ? 24 : 42;
            const verticalDistance = isMobile ? 24 : 48; // Moderate vertical offset on mobile so top cards stay low
            const skewAmount = isMobile ? 2.5 : 5;
            const delay = 4000;
            const total = cardEls.length;

            let order = cardEls.map((_, i) => i);
            let intervalId = null;
            let currentTl = null;

            const config = {
                ease: 'power2.out',
                durDrop: 1.1,
                durMove: 1.1,
                durReturn: 1.1,
                promoteOverlap: 0.85,
                returnDelay: 0.05
            };

            function makeSlot(i, distX, distY, totalCount) {
                return {
                    x: i * distX,
                    y: -i * distY,
                    z: -i * distX * 1.5,
                    zIndex: totalCount - i
                };
            }

            function placeNow(el, slot, skew) {
                gsap.set(el, {
                    x: slot.x,
                    y: slot.y,
                    z: slot.z,
                    xPercent: -50,
                    yPercent: -50,
                    skewY: skew,
                    transformOrigin: 'center center',
                    zIndex: slot.zIndex,
                    force3D: true
                });
            }

            cardEls.forEach((el, i) => {
                placeNow(el, makeSlot(i, cardDistance, verticalDistance, total), skewAmount);
            });

            function swap() {
                if (order.length < 2) return;

                const front = order[0];
                const rest = order.slice(1);
                const elFront = cardEls[front];

                const tl = gsap.timeline();
                currentTl = tl;

                // Moderate Drop Distance Downwards (180px on Mobile, 240px on Desktop)
                const dropDistance = isMobile ? '+=180' : '+=240';

                tl.to(elFront, {
                    y: dropDistance,
                    duration: config.durDrop,
                    ease: config.ease
                });

                tl.addLabel('promote', `-=${config.durDrop * config.promoteOverlap}`);
                rest.forEach((idx, i) => {
                    const el = cardEls[idx];
                    const slot = makeSlot(i, cardDistance, verticalDistance, total);
                    tl.set(el, { zIndex: slot.zIndex }, 'promote');
                    tl.to(el, {
                        x: slot.x,
                        y: slot.y,
                        z: slot.z,
                        duration: config.durMove,
                        ease: config.ease
                    }, `promote+=${i * 0.12}`);
                });

                const backSlot = makeSlot(total - 1, cardDistance, verticalDistance, total);
                tl.addLabel('return', `promote+=${config.durMove * config.returnDelay}`);
                tl.call(() => {
                    gsap.set(elFront, { zIndex: backSlot.zIndex });
                }, null, 'return');

                tl.to(elFront, {
                    x: backSlot.x,
                    y: backSlot.y,
                    z: backSlot.z,
                    duration: config.durReturn,
                    ease: config.ease
                }, 'return');

                tl.call(() => {
                    order = [...rest, front];
                });
            }

            intervalId = setInterval(swap, delay);

            container.addEventListener('mouseenter', () => {
                if (currentTl) currentTl.pause();
                clearInterval(intervalId);
            });
            container.addEventListener('mouseleave', () => {
                if (currentTl) currentTl.play();
                intervalId = setInterval(swap, delay);
            });
        });
    </script>

</body>
</html>
<?php /**PATH D:\BKPSDM TAMU DAN ADUAN\Layanan Online\resources\views/landing.blade.php ENDPATH**/ ?>