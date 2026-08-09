<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal ASN — Layanan Online BKPSDM Banjarnegara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('logo.png') }}">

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
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 antialiased font-sans min-h-screen flex flex-col justify-between selection:bg-blue-600 selection:text-white overflow-x-hidden">

    <!-- ============================================
         TOP HERO BANNER SECTION (Royal Blue #2b4bab - Solid Color & Seamless Waves)
         ============================================ -->
    <section class="relative bg-[#2b4bab] text-white pb-72 sm:pb-[440px] lg:pb-[520px] min-h-[620px] sm:min-h-[800px] flex flex-col justify-between overflow-hidden">
        
        <!-- Floating Transparent Navbar (Identical to Landing Page) -->
        <header class="relative z-50 bg-transparent w-full gsap-anim-header">
            <div class="w-full px-4 sm:px-8 lg:px-12 h-20 sm:h-24 flex items-center justify-between relative">
                
                <!-- Branding Logo -->
                <a href="{{ route('landing') }}" class="flex items-center gap-2.5 sm:gap-3.5 group no-underline shrink-0 z-10">
                    <img src="{{ asset('logo.png') }}" alt="Logo BKPSDM BKD" class="h-9 sm:h-12 w-auto object-contain transition-transform duration-300 group-hover:scale-105 drop-shadow-md">
                    <div class="flex flex-col">
                        <span class="font-extrabold text-white text-sm sm:text-lg tracking-tight leading-tight group-hover:text-blue-200 transition">LAYANAN ONLINE</span>
                        <span class="text-[9px] sm:text-[11px] text-blue-200 font-bold uppercase tracking-wider leading-none">BKPSDM KAB. BANJARNEGARA</span>
                    </div>
                </a>

                <!-- Middle Nav Links (Mathematical 100% Center Alignment) -->
                <nav class="hidden md:flex items-center gap-8 text-xs sm:text-sm font-semibold text-white drop-shadow-sm absolute left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2 z-10">
                    <a href="{{ route('landing') }}#beranda" class="hover:text-blue-200 transition-colors py-2">Beranda</a>
                    <a href="{{ route('landing') }}#cek-tiket" class="hover:text-blue-200 transition-colors py-2">Cek Tiket</a>
                    <a href="{{ route('landing') }}#statistik-pelayanan" class="hover:text-blue-200 transition-colors py-2">Statistik</a>
                    <a href="{{ route('landing') }}#layanan-fitur" class="hover:text-blue-200 transition-colors py-2">Fasilitas</a>
                </nav>

                <!-- Right Action Button -->
                <a href="{{ route('landing') }}" class="px-3.5 sm:px-5 py-2 sm:py-2.5 bg-white hover:bg-blue-50 text-[#2b4bab] font-extrabold text-[11px] sm:text-xs rounded-xl shadow-lg transition flex items-center gap-1.5 sm:gap-2 z-10">
                    <i class="fa-solid fa-arrow-left text-[10px] sm:text-xs"></i>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </header>

        <!-- Banner Header Titles -->
        <div class="relative z-10 pt-2 sm:pt-6 pb-6 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto text-center space-y-3 my-auto">
            <h1 class="hero-anim-title text-3xl sm:text-5xl lg:text-6xl font-extrabold heading-font tracking-tight text-white leading-tight drop-shadow-md">
                Portal Akun Pegawai ASN
            </h1>
            <p class="hero-anim-sub text-xs sm:text-base text-blue-100 font-normal max-w-xl mx-auto drop-shadow-xs">
                Masuk menggunakan NIP dan Password SIMPEG untuk mengakses layanan konsultasi kepegawaian secara langsung.
            </p>
        </div>

        <!-- Crisp Solid Mega-Tall Multi-Ribbon S-Curve Wave Separator -->
        <div class="w-full overflow-hidden leading-none absolute bottom-0 left-0 right-0 pointer-events-none bg-[#2b4bab]">
            <svg class="relative block w-full h-[380px] sm:h-[540px] lg:h-[650px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" preserveAspectRatio="none">
                <rect width="1440" height="320" fill="#f8fafc"/>
                <path d="M 0 0 C 420 280, 720 20, 1100 280 C 1280 340, 1380 260, 1440 280 L 1440 0 L 0 0 Z" fill="#93c5fd"/>
                <path d="M 0 0 C 380 230, 680 -20, 1020 220 C 1220 290, 1350 210, 1440 230 L 1440 0 L 0 0 Z" fill="#4d74e6"/>
                <path d="M 0 0 C 340 170, 640 -60, 940 160 C 1150 230, 1320 150, 1440 170 L 1440 0 L 0 0 Z" fill="#2b4bab"/>
            </svg>
        </div>

    </section>

    <!-- ============================================
         MAIN FORM CARD (OVERLAPS UPWARDS -mt-56 sm:-mt-80 lg:-mt-[460px])
         ============================================ -->
    <main class="flex-1 max-w-md mx-auto w-full relative z-30 -mt-56 sm:-mt-80 lg:-mt-[460px] px-4 mb-12 sm:mb-16">
        
        <div class="login-card bg-white rounded-3xl p-6 sm:p-8 shadow-2xl border border-slate-200/90 space-y-6">

            <!-- Card Header -->
            <div class="text-center space-y-2">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-[#2b4bab] mx-auto flex items-center justify-center text-xl shadow-inner border border-blue-100">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <h2 class="text-xl font-extrabold text-slate-900 heading-font tracking-tight">Otentikasi Akun ASN</h2>
                <p class="text-xs text-slate-500">Isi kredensial akun ASN Anda secara lengkap di bawah ini.</p>
            </div>

            <!-- Flash Error -->
            @if(session('error'))
                <div class="p-4 bg-red-50 text-red-700 rounded-2xl text-xs font-semibold border border-red-200 flex items-start gap-2.5 shadow-xs">
                    <i class="fa-solid fa-circle-exclamation text-red-500 text-sm shrink-0 mt-0.5"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Flash Info -->
            @if(session('info'))
                <div class="p-4 bg-amber-50 text-amber-800 rounded-2xl text-xs font-semibold border border-amber-200 flex items-start gap-2.5 shadow-xs">
                    <i class="fa-solid fa-circle-info text-amber-600 text-sm shrink-0 mt-0.5"></i>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            <!-- Form Login -->
            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                
                <!-- NIP Input -->
                <div class="space-y-1">
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider">NIP (Nomor Induk Pegawai)</label>
                    <div class="relative">
                        <i class="fa-solid fa-id-card absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="text" name="nip" required placeholder="Contoh: 199005122019031002" class="w-full pl-10 pr-3.5 py-3 bg-slate-50 text-slate-900 placeholder:text-slate-400 rounded-xl text-xs font-mono font-semibold focus:outline-none focus:ring-2 focus:ring-[#2b4bab] border border-slate-200 transition">
                    </div>
                </div>

                <!-- Password Input -->
                <div class="space-y-1">
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider">Password</label>
                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="password" name="password" required placeholder="••••••••" class="w-full pl-10 pr-3.5 py-3 bg-slate-50 text-slate-900 placeholder:text-slate-400 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#2b4bab] border border-slate-200 transition">
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-skm-primary w-full py-3.5 rounded-2xl font-extrabold text-sm inline-flex items-center justify-center gap-2.5 shadow-md">
                    <span>Masuk</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

        </div>
    </main>

    <!-- ============================================
         EXACT LANDING PAGE CLEAN WHITE FOOTER
         ============================================ -->
    <footer class="bg-[#f8fafc] text-slate-600 py-8 sm:py-12 border-t border-slate-200/80 text-xs relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6 pb-6 sm:pb-8 border-b border-slate-200/80 text-center md:text-left">
                <div class="flex flex-col sm:flex-row items-center gap-3">
                    <img src="{{ asset('logo.png') }}" alt="Logo BKPSDM BKD" class="h-10 w-auto object-contain">
                    <div>
                        <span class="font-extrabold text-slate-900 text-sm sm:text-base block leading-tight">BKPSDM Kabupaten Banjarnegara</span>
                        <span class="text-slate-500 text-[11px] sm:text-xs font-medium">Badan Kepegawaian dan Pengembangan Sumber Daya Manusia</span>
                    </div>
                </div>
                <div class="flex flex-wrap justify-center items-center gap-4 sm:gap-6 text-xs text-slate-600 font-semibold">
                    <a href="{{ route('landing') }}#beranda" class="hover:text-[#2b4bab] transition">Beranda</a>
                    <a href="{{ route('landing') }}#cek-tiket" class="hover:text-[#2b4bab] transition">Cek Tiket</a>
                    <a href="{{ route('login') }}" class="hover:text-[#2b4bab] transition">Login ASN</a>
                    <a href="{{ session()->has('asn_auth') ? route('konsultasi.pilih') : route('login') }}" class="hover:text-[#2b4bab] transition">Ajukan Konsultasi</a>
                </div>
            </div>

            <div class="flex flex-col md:flex-row items-center justify-between gap-3 text-center md:text-right">
                <p class="font-medium text-[11px] sm:text-xs">&copy; 2026 BKPSDM Kabupaten Banjarnegara. All rights reserved.</p>
                <p class="text-slate-400 font-medium text-[11px] sm:text-xs">Sistem Terintegrasi Buku Tamu, Layanan Online &amp; SKM.</p>
            </div>
        </div>
    </footer>

    <!-- GSAP Entrance Animations -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            gsap.from('.gsap-anim-header', { y: -20, opacity: 0, duration: 0.8, ease: 'power3.out' });
            gsap.from('.hero-anim-title', { y: 25, opacity: 0, duration: 0.9, delay: 0.2, ease: 'power3.out' });
            gsap.from('.login-card', { y: 35, opacity: 0, duration: 1, delay: 0.35, ease: 'power3.out' });
        });
    </script>

</body>
</html>
