<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Cek Tiket {{ $tiket->kode_tiket }} — BKPSDM Banjarnegara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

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
         HERO SECTION (Identical to Landing Page Hero Layout - Solid Royal Blue #2b4bab)
         ============================================ -->
    <section id="beranda" class="relative bg-[#2b4bab] text-white pb-72 sm:pb-[440px] lg:pb-[520px] min-h-[620px] sm:min-h-[800px] flex flex-col justify-between overflow-hidden">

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

                <!-- Middle Nav Links (Centered) -->
                <nav class="hidden md:flex items-center gap-8 text-xs sm:text-sm font-semibold text-white drop-shadow-sm absolute left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2 z-10">
                    <a href="{{ route('landing') }}#beranda" class="hover:text-blue-200 transition-colors py-2">Beranda</a>
                    @if(session()->has('asn_auth'))
                        <a href="{{ route('asn.dashboard') }}" class="hover:text-blue-200 transition-colors py-2">Dashboard</a>
                    @endif
                    <a href="{{ route('landing') }}#cek-tiket" class="hover:text-blue-200 transition-colors py-2">Cek Tiket</a>
                    <a href="{{ route('landing') }}#statistik-pelayanan" class="hover:text-blue-200 transition-colors py-2">Statistik</a>
                    <a href="{{ route('landing') }}#layanan-fitur" class="hover:text-blue-200 transition-colors py-2">Fasilitas</a>
                </nav>

                <!-- Right Action Buttons -->
                <div class="flex items-center gap-2 sm:gap-3 shrink-0 z-10">
                    @if(session()->has('asn_auth'))
                        @php $asnUser = session('asn_auth'); @endphp
                        <!-- Profile Circle Avatar with Dropdown Menu (Alpine.js) -->
                        <div x-data="{ openProfile: false }" @click.outside="openProfile = false" class="relative z-10">
                            <button type="button" @click="openProfile = !openProfile" class="flex items-center gap-1.5 p-0.5 sm:p-1 bg-white/10 hover:bg-white/20 rounded-full transition border border-white/20 backdrop-blur-md focus:outline-none cursor-pointer" title="Profil ASN">
                                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white text-[#2b4bab] font-extrabold text-xs sm:text-sm flex items-center justify-center shadow-md uppercase border-2 border-blue-200">
                                    {{ strtoupper(substr($asnUser['nama'] ?? 'ASN', 0, 2)) }}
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
                                            {{ strtoupper(substr($asnUser['nama'] ?? 'ASN', 0, 2)) }}
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <span class="font-extrabold text-slate-900 text-xs block truncate">{{ $asnUser['nama'] }}</span>
                                            <span class="text-[10px] sm:text-[11px] font-mono text-slate-500 block truncate">NIP: {{ $asnUser['nip'] }}</span>
                                        </div>
                                    </div>
                                    <p class="text-[10px] text-slate-400 font-medium truncate pt-1">{{ $asnUser['instansi'] ?? 'ASN Banjarnegara' }}</p>
                                </div>

                                <!-- Menu Items -->
                                <div class="space-y-1">
                                    <a href="{{ route('asn.dashboard') }}" class="w-full px-3 py-2 text-xs font-bold text-slate-700 hover:text-[#2b4bab] hover:bg-blue-50 rounded-xl transition flex items-center gap-2">
                                        <i class="fa-solid fa-gauge-high text-blue-600 text-xs"></i>
                                        <span>Dashboard ASN</span>
                                    </a>

                                    <a href="{{ route('konsultasi.pilih') }}" class="w-full px-3 py-2 text-xs font-bold text-slate-700 hover:text-[#2b4bab] hover:bg-blue-50 rounded-xl transition flex items-center gap-2">
                                        <i class="fa-solid fa-comments text-blue-600 text-xs"></i>
                                        <span>Konsultasi Baru</span>
                                    </a>

                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full px-3 py-2 text-xs font-bold text-red-600 hover:bg-red-50 rounded-xl transition flex items-center gap-2 text-left cursor-pointer">
                                            <i class="fa-solid fa-right-from-bracket text-red-500 text-xs"></i>
                                            <span>Logout Akun ASN</span>
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    @else
                        <a href="{{ route('landing') }}" class="px-3.5 sm:px-5 py-2 sm:py-2.5 bg-white hover:bg-blue-50 text-[#2b4bab] font-extrabold text-[11px] sm:text-xs rounded-xl shadow-lg transition flex items-center gap-1.5 sm:gap-2">
                            <i class="fa-solid fa-arrow-left text-[10px] sm:text-xs"></i>
                            <span>Kembali ke Beranda</span>
                        </a>
                    @endif
                </div>
            </div>
        </header>

        <!-- Hero Content Area -->
        <div class="relative z-10 pt-2 sm:pt-6 pb-6 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto text-center space-y-3 my-auto">
            <h1 class="hero-anim-title text-3xl sm:text-5xl lg:text-6xl font-extrabold heading-font tracking-tight text-white leading-tight drop-shadow-md">
                Hasil Cek Status Tiket
            </h1>

            <p class="hero-anim-sub text-xs sm:text-base text-blue-100 font-normal max-w-2xl mx-auto drop-shadow-xs">
                Pantau riwayat progres dan informasi penanganan konsultasi kepegawaian Anda secara akurat dan transparan.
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
         MAIN CONTENT SECTION (Card FLOATS & OVERLAPS UPWARDS -mt-56 sm:-mt-80 lg:-mt-[460px])
         ============================================ -->
    <main class="flex-1 max-w-4xl mx-auto w-full relative z-30 -mt-56 sm:-mt-80 lg:-mt-[460px] px-4 sm:px-6 lg:px-8 mb-12 sm:mb-16">
        
        <div class="result-card bg-white rounded-3xl p-6 sm:p-10 shadow-2xl border border-slate-200/90 space-y-8">

            <!-- Banner Header Tiket -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
                <div class="space-y-2">
                    <div class="inline-flex items-center gap-2 bg-blue-50 px-3.5 py-1 rounded-full border border-blue-100/80">
                        <i class="fa-solid fa-ticket text-[#2b4bab] text-xs"></i>
                        <span class="text-xs font-extrabold text-[#2b4bab] uppercase tracking-wider">Kode Tiket: {{ $tiket->kode_tiket }}</span>
                    </div>
                    <h2 class="text-xl sm:text-3xl font-extrabold text-slate-900 heading-font tracking-tight leading-snug">
                        {{ $tiket->judul }}
                    </h2>
                </div>

                <div class="shrink-0">
                    @php
                        $statusColors = [
                            'submitted' => 'bg-amber-50 text-amber-800 border-amber-200/80',
                            'in_chat' => 'bg-blue-50 text-[#2b4bab] border-blue-200/80',
                            'scheduled_gmeet' => 'bg-sky-50 text-sky-800 border-sky-200/80',
                            'scheduled_office' => 'bg-purple-50 text-purple-800 border-purple-200/80',
                            'closed' => 'bg-emerald-50 text-emerald-800 border-emerald-200/80',
                        ];
                        $statusDotColors = [
                            'submitted' => 'text-amber-500',
                            'in_chat' => 'text-[#2b4bab]',
                            'scheduled_gmeet' => 'text-sky-500',
                            'scheduled_office' => 'text-purple-500',
                            'closed' => 'text-emerald-500',
                        ];
                        $statusLabels = [
                            'submitted' => 'Permohonan Baru',
                            'in_chat' => 'Sesi Chat Aktif',
                            'scheduled_gmeet' => 'Google Meet Online',
                            'scheduled_office' => 'Tatap Muka di Kantor',
                            'closed' => 'Konsultasi Selesai',
                        ];
                    @endphp
                    <span class="px-4 py-2 rounded-2xl text-xs font-extrabold tracking-wide uppercase inline-flex items-center gap-2 shadow-xs border {{ $statusColors[$tiket->status] ?? 'bg-slate-50 text-slate-700' }}">
                        <i class="fa-solid fa-circle text-[7px] {{ $statusDotColors[$tiket->status] ?? 'text-slate-400' }}"></i>
                        <span>{{ $statusLabels[$tiket->status] ?? strtoupper($tiket->status) }}</span>
                    </span>
                </div>
            </div>

            <!-- Identitas Ter-Sensor (Privacy Safe Card) -->
            <div class="bg-gradient-to-br from-slate-50 to-blue-50/40 p-5 sm:p-6 rounded-2xl border border-slate-200/80 space-y-4 shadow-xs">
                <div class="flex items-center gap-2 text-xs font-extrabold text-slate-700 uppercase tracking-wider">
                    <i class="fa-solid fa-shield-halved text-emerald-600 text-sm"></i>
                    <span>Identitas Pemohon (Privasi Ter-Sensor Safe)</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 text-xs">
                    <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-xs space-y-1.5">
                        <span class="text-slate-400 font-medium block text-[11px] flex items-center gap-1.5">
                            <i class="fa-solid fa-user text-slate-400 text-[10px]"></i>
                            <span>Nama Pemohon</span>
                        </span>
                        <span class="font-extrabold text-slate-800 text-sm block leading-snug">{{ $tiket->nama_masked }}</span>
                    </div>
                    <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-xs space-y-1.5">
                        <span class="text-slate-400 font-medium block text-[11px] flex items-center gap-1.5">
                            <i class="fa-solid fa-id-card text-slate-400 text-[10px]"></i>
                            <span>NIP Pemohon</span>
                        </span>
                        <span class="font-mono font-extrabold text-slate-800 text-sm block leading-snug">{{ $tiket->nip_masked }}</span>
                    </div>
                    <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-xs space-y-1.5">
                        <span class="text-slate-400 font-medium block text-[11px] flex items-center gap-1.5">
                            <i class="fa-solid fa-building-columns text-slate-400 text-[10px]"></i>
                            <span>Instansi / Unit Kerja</span>
                        </span>
                        <span class="font-bold text-slate-800 text-xs sm:text-sm block leading-relaxed break-words">{{ $tiket->instansi_masked }}</span>
                    </div>
                </div>
            </div>

            <!-- Timeline Progress Penanganan -->
            <div class="space-y-5 pt-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-blue-50 text-[#2b4bab] flex items-center justify-center text-sm font-bold shadow-inner border border-blue-100">
                        <i class="fa-solid fa-timeline"></i>
                    </div>
                    <h3 class="font-extrabold text-base text-slate-900 heading-font">Timeline Progress Penanganan Tiket</h3>
                </div>

                <div class="relative pl-6 sm:pl-8 space-y-6 before:absolute before:left-3 sm:before:left-4 before:top-3 before:bottom-3 before:w-0.5 before:bg-slate-200 text-xs">
                    
                    <!-- Step 1: Permohonan Diajukan -->
                    <div class="relative flex items-start gap-4">
                        <div class="absolute -left-6 sm:-left-8 top-0 w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center font-bold text-[10px] ring-4 ring-white shadow-sm">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div class="bg-slate-50 p-4 sm:p-5 rounded-2xl border border-slate-200/80 w-full space-y-1">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                <span class="font-extrabold text-slate-900 text-sm">Permohonan Konsultasi Diajukan</span>
                                <span class="text-[11px] font-bold text-slate-400">{{ $tiket->created_at->format('d M Y - H:i') }} WIB</span>
                            </div>
                            <p class="text-slate-500 leading-relaxed text-xs">Tiket konsultasi berhasil dibuat dan terdaftar dalam antrean pelayanan BKPSDM.</p>
                        </div>
                    </div>

                    <!-- Step 2: Ditangani Staff -->
                    @if(in_array($tiket->status, ['in_chat', 'scheduled_office', 'scheduled_gmeet', 'closed']))
                        <div class="relative flex items-start gap-4">
                            <div class="absolute -left-6 sm:-left-8 top-0 w-6 h-6 rounded-full bg-[#2b4bab] text-white flex items-center justify-center font-bold text-[10px] ring-4 ring-white shadow-sm">
                                <i class="fa-solid fa-user-gear"></i>
                            </div>
                            <div class="bg-blue-50/60 p-4 sm:p-5 rounded-2xl border border-blue-100 w-full space-y-1">
                                <span class="font-extrabold text-[#2b4bab] text-sm block">Diterima &amp; Ditangani oleh Staff Spesialis BKPSDM</span>
                                <p class="text-slate-600 leading-relaxed text-xs">Tim teknis analis kepegawaian BKPSDM telah memproses dan siap memberikan solusi konsultasi.</p>
                            </div>
                        </div>
                    @endif

                    <!-- Step 3: Jadwal Pertemuan / Google Meet -->
                    @if($tiket->jadwal_pertemuan)
                        <div class="relative flex items-start gap-4">
                            <div class="absolute -left-6 sm:-left-8 top-0 w-6 h-6 rounded-full bg-purple-600 text-white flex items-center justify-center font-bold text-[10px] ring-4 ring-white shadow-sm">
                                <i class="fa-solid fa-calendar-check"></i>
                            </div>
                            <div class="bg-purple-50/70 p-4 sm:p-5 rounded-2xl border border-purple-100 w-full space-y-2">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1.5">
                                    <span class="font-extrabold text-purple-950 text-sm">Jadwal Pertemuan Terjadwal</span>
                                    <span class="text-[11px] font-bold text-purple-800 bg-white px-3 py-1 rounded-lg border border-purple-200 shadow-xs inline-block w-fit">
                                        🗓️ {{ $tiket->jadwal_pertemuan->format('d M Y - H:i') }} WIB
                                    </span>
                                </div>
                                <p class="text-slate-600 text-xs leading-relaxed">
                                    Pertemuan telah dijadwalkan oleh staf BKPSDM. Demi keamanan, tautan Google Meet hanya dapat diakses melalui Dashboard ASN Pemohon yang terautentikasi.
                                </p>
                            </div>
                        </div>
                    @endif

                    <!-- Step 4: Selesai -->
                    @if($tiket->status == 'closed')
                        <div class="relative flex items-start gap-4">
                            <div class="absolute -left-6 sm:-left-8 top-0 w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-[10px] ring-4 ring-white shadow-sm">
                                <i class="fa-solid fa-flag-checkered"></i>
                            </div>
                            <div class="bg-slate-100 p-4 sm:p-5 rounded-2xl border border-slate-200 w-full space-y-1">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                    <span class="font-extrabold text-slate-900 text-sm">Konsultasi Telah Selesai</span>
                                    <span class="text-[11px] font-bold text-slate-500">{{ $tiket->closed_at ? $tiket->closed_at->format('d M Y - H:i') : '' }} WIB</span>
                                </div>
                                <p class="text-slate-500 leading-relaxed text-xs">Permasalahan konsultasi kepegawaian telah terselesaikan dengan baik.</p>
                            </div>
                        </div>
                    @endif

                </div>
            </div>

            <!-- Pesan Keamanan Akses Chat & GMeet -->
            <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-xs text-slate-500 font-medium text-center sm:text-left flex items-center gap-2">
                    <i class="fa-solid fa-shield-halved text-[#2b4bab] text-sm"></i>
                    <span>Demi keamanan &amp; privasi data, fitur Live Chat dan Link Google Meet hanya dapat diakses setelah Login ke Dashboard ASN Pemohon.</span>
                </p>

                <a href="{{ session()->has('asn_auth') ? route('asn.dashboard') : route('login') }}" class="btn-skm-primary w-full sm:w-auto px-5 py-2.5 rounded-xl font-extrabold text-xs inline-flex items-center justify-center gap-2 shadow-md shrink-0">
                    <i class="fa-solid {{ session()->has('asn_auth') ? 'fa-gauge-high' : 'fa-right-to-bracket' }}"></i>
                    <span>{{ session()->has('asn_auth') ? 'Ke Dashboard ASN' : 'Login ASN' }}</span>
                </a>
            </div>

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
            gsap.from('.result-card', { y: 35, opacity: 0, duration: 1, delay: 0.35, ease: 'power3.out' });
        });
    </script>

</body>
</html>
