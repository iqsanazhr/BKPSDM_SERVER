<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Portal Layanan ASN — BKPSDM Banjarnegara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    @livewireStyles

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
        [x-cloak] { display: none !important; }
        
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

                <!-- Middle Nav Links (Centered) -->
                <nav class="hidden md:flex items-center gap-8 text-xs sm:text-sm font-semibold text-white drop-shadow-sm absolute left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2 z-10">
                    <a href="{{ route('landing') }}#beranda" class="hover:text-blue-200 transition-colors py-2">Beranda</a>
                    @if(session()->has('asn_auth'))
                        <a href="{{ route('asn.dashboard') }}" class="hover:text-blue-200 transition-colors py-2 font-extrabold text-blue-200">Dashboard</a>
                    @endif
                    <a href="{{ route('landing') }}#cek-tiket" class="hover:text-blue-200 transition-colors py-2">Cek Tiket</a>
                    <a href="{{ route('landing') }}#statistik-pelayanan" class="hover:text-blue-200 transition-colors py-2">Statistik</a>
                    <a href="{{ route('landing') }}#layanan-fitur" class="hover:text-blue-200 transition-colors py-2">Fasilitas</a>
                </nav>

                <!-- Right Profile & Action Buttons -->
                <div class="flex items-center gap-2 sm:gap-3 shrink-0 z-10">
                    <a href="{{ route('konsultasi.pilih') }}" class="px-3.5 sm:px-5 py-2 sm:py-2.5 bg-white hover:bg-blue-50 text-[#2b4bab] font-extrabold text-[11px] sm:text-xs rounded-xl shadow-lg transition flex items-center gap-1.5 sm:gap-2">
                        <i class="fa-solid fa-plus text-[10px] sm:text-xs"></i>
                        <span>Konsultasi Baru</span>
                    </a>

                    <!-- Profile Circle Avatar with Dropdown Menu (Alpine.js) -->
                    <div x-data="{ openProfile: false }" @click.outside="openProfile = false" class="relative">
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
                                <p class="text-[10px] text-slate-400 font-medium truncate pt-1">{{ $asnUser['instansi'] }}</p>
                            </div>

                            <!-- Menu Items -->
                            <div class="space-y-1">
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

                </div>
            </div>
        </header>

        <!-- Premium Welcome Hero Content Area -->
        <div class="relative z-10 pt-2 sm:pt-8 pb-4 px-4 sm:px-8 lg:px-12 max-w-7xl mx-auto w-full my-auto space-y-3 sm:space-y-4">
            
            <div class="inline-flex items-center gap-1.5 sm:gap-2 bg-white/15 backdrop-blur-md px-3 sm:px-3.5 py-1 sm:py-1.5 rounded-full border border-white/20 text-white shadow-xs">
                <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="text-[10px] sm:text-xs font-bold uppercase tracking-widest">Portal Layanan Konsultasi ASN</span>
            </div>

            <h1 class="hero-anim-title text-2xl sm:text-5xl lg:text-6xl font-extrabold heading-font tracking-tight text-white leading-tight drop-shadow-md">
                Selamat Datang, {{ $asnUser['nama'] }}
            </h1>

            <div class="flex flex-wrap items-center gap-2 sm:gap-3 text-xs sm:text-sm text-blue-100 font-medium">
                <span class="bg-white/10 backdrop-blur-md px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-xl border border-white/15 inline-flex items-center gap-1.5 sm:gap-2 shadow-xs text-[11px] sm:text-xs">
                    <i class="fa-solid fa-building-columns text-blue-200"></i>
                    <span>{{ $asnUser['instansi'] }}</span>
                </span>
                <span class="bg-white/10 backdrop-blur-md px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-xl border border-white/15 inline-flex items-center gap-1.5 sm:gap-2 shadow-xs text-[11px] sm:text-xs">
                    <i class="fa-solid fa-id-card text-amber-300"></i>
                    <span>NIP: <code class="font-mono text-amber-300 font-bold">{{ $asnUser['nip'] }}</code></span>
                </span>
            </div>

        </div>

        <!-- Crisp Solid Ultra-Tall Multi-Ribbon S-Curve Wave Separator -->
        <div class="w-full overflow-hidden leading-none absolute bottom-0 left-0 right-0 pointer-events-none bg-[#2b4bab]">
            <svg class="relative block w-full h-[150px] sm:h-[400px] lg:h-[500px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" preserveAspectRatio="none">
                <rect width="1440" height="320" fill="#f8fafc"/>
                <path d="M 0 0 C 420 280, 720 20, 1100 280 C 1280 340, 1380 260, 1440 280 L 1440 0 L 0 0 Z" fill="#93c5fd"/>
                <path d="M 0 0 C 380 230, 680 -20, 1020 220 C 1220 290, 1350 210, 1440 230 L 1440 0 L 0 0 Z" fill="#4d74e6"/>
                <path d="M 0 0 C 340 170, 640 -60, 940 160 C 1150 230, 1320 150, 1440 170 L 1440 0 L 0 0 Z" fill="#2b4bab"/>
            </svg>
        </div>

    </section>

    <!-- ============================================
         MAIN CONTENT SECTION (OVERLAPPING METRIC CARDS & RESPONSIVE CHAT PANEL)
         ============================================ -->
    <main class="flex-1 max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 w-full relative z-30 -mt-56 sm:-mt-80 lg:-mt-[460px] space-y-6 sm:space-y-8 mb-12 sm:mb-16">

        <!-- Summary Statistics Overlapping Cards Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-6">
            
            <!-- Card 1: Total Konsultasi -->
            <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-6 border border-slate-200/90 shadow-xl space-y-2 sm:space-y-3 hover:-translate-y-1 transition duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] sm:text-xs font-extrabold text-slate-400 uppercase tracking-wider block">Total Konsultasi</span>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-blue-50 text-[#2b4bab] flex items-center justify-center text-sm sm:text-lg shadow-inner shrink-0">
                        <i class="fa-solid fa-comments"></i>
                    </div>
                </div>
                <div>
                    <span class="text-2xl sm:text-4xl font-extrabold text-slate-900 heading-font block leading-none">{{ $stats['total'] }}</span>
                    <span class="text-[9px] sm:text-[11px] text-slate-400 block font-medium mt-1 truncate">Seluruh permohonan</span>
                </div>
            </div>

            <!-- Card 2: Sesi Chat Aktif -->
            <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-6 border border-slate-200/90 shadow-xl space-y-2 sm:space-y-3 hover:-translate-y-1 transition duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] sm:text-xs font-extrabold text-[#2b4bab] uppercase tracking-wider block">Sesi Chat Aktif</span>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-blue-50 text-[#2b4bab] flex items-center justify-center text-sm sm:text-lg shadow-inner shrink-0">
                        <i class="fa-solid fa-message"></i>
                    </div>
                </div>
                <div>
                    <span class="text-2xl sm:text-4xl font-extrabold text-[#2b4bab] heading-font block leading-none">{{ $stats['aktif'] }}</span>
                    <span class="text-[9px] sm:text-[11px] text-slate-400 block font-medium mt-1 truncate">Sedang ditangani staf</span>
                </div>
            </div>

            <!-- Card 3: Jadwal Pertemuan -->
            <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-6 border border-slate-200/90 shadow-xl space-y-2 sm:space-y-3 hover:-translate-y-1 transition duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] sm:text-xs font-extrabold text-purple-600 uppercase tracking-wider block">Jadwal Pertemuan</span>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-purple-50 text-purple-700 flex items-center justify-center text-sm sm:text-lg shadow-inner shrink-0">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                </div>
                <div>
                    <span class="text-2xl sm:text-4xl font-extrabold text-purple-700 heading-font block leading-none">{{ $stats['terjadwal'] }}</span>
                    <span class="text-[9px] sm:text-[11px] text-slate-400 block font-medium mt-1 truncate">GMeet / Tatap Muka</span>
                </div>
            </div>

            <!-- Card 4: Konsultasi Selesai -->
            <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-6 border border-slate-200/90 shadow-xl space-y-2 sm:space-y-3 hover:-translate-y-1 transition duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] sm:text-xs font-extrabold text-emerald-600 uppercase tracking-wider block">Konsultasi Selesai</span>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-sm sm:text-lg shadow-inner shrink-0">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                </div>
                <div>
                    <span class="text-2xl sm:text-4xl font-extrabold text-emerald-700 heading-font block leading-none">{{ $stats['selesai'] }}</span>
                    <span class="text-[9px] sm:text-[11px] text-slate-400 block font-medium mt-1 truncate">Sudah ditutup &amp; dievaluasi</span>
                </div>
            </div>

        </div>

        <!-- ============================================
             MOBILE-OPTIMIZED SPLIT LIVE CHAT INTERFACE (TELEGRAM/WHATSAPP STYLE)
             ============================================ -->
        @php
            $selectedTiket = request('tiket');
            $firstTiket = $selectedTiket ? $selectedTiket : ($konsultasiList->first() ? $konsultasiList->first()->kode_tiket : '');
            $initialMobileView = $selectedTiket ? 'chat' : 'list';
        @endphp

        <div x-data="{ activeTiket: '{{ $firstTiket }}', filterTab: 'all', mobileView: '{{ $initialMobileView }}' }" class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-6 border border-slate-200/90 shadow-xl space-y-4 sm:space-y-6">
            
            <!-- Section Header -->
            <div class="pb-3 sm:pb-4 border-b border-slate-100 space-y-1">
                <div class="inline-flex items-center gap-2 text-[11px] sm:text-xs font-extrabold text-[#2b4bab] uppercase tracking-wider mb-0.5">
                    <i class="fa-solid fa-paper-plane text-[#2b4bab]"></i>
                    <span>Pusat Layanan Live Chat Online</span>
                </div>
                <h2 class="text-lg sm:text-2xl font-extrabold text-slate-900 heading-font tracking-tight">
                    Riwayat Konsultasi &amp; Ruang Chat Interaktif
                </h2>
                <p class="text-[11px] sm:text-xs text-slate-500">Pilih permohonan konsultasi untuk langsung berkomunikasi dengan Staf BKPSDM.</p>
            </div>

            @if($konsultasiList->isEmpty())
                <div class="py-12 sm:py-16 text-center space-y-4">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-blue-50 text-[#2b4bab] mx-auto flex items-center justify-center text-xl sm:text-2xl shadow-inner border border-blue-100">
                        <i class="fa-solid fa-comments"></i>
                    </div>
                    <div class="space-y-1">
                        <h4 class="font-extrabold text-sm sm:text-base text-slate-800 heading-font">Belum Ada Riwayat Konsultasi</h4>
                        <p class="text-xs text-slate-400 max-w-sm mx-auto">Anda belum pernah mengajukan permohonan konsultasi kepegawaian. Klik tombol di bawah untuk memulai.</p>
                    </div>
                    <a href="{{ route('konsultasi.pilih') }}" class="btn-skm-primary inline-flex items-center gap-2 px-5 py-2.5 sm:px-6 sm:py-3 rounded-2xl font-extrabold text-xs shadow-md">
                        <span>Ajukan Konsultasi Sekarang</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            @else
                <!-- Responsive Split Layout Container (FIXED HEIGHT CONTAINER - NO EXPANSION) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-5 items-stretch h-[600px] sm:h-[680px] overflow-hidden">
                    
                    <!-- LEFT COLUMN: Chat List Sidebar (4 / 12) -->
                    <div :class="{ 'hidden lg:flex': mobileView === 'chat', 'flex': mobileView === 'list' }"
                         class="lg:col-span-4 bg-slate-50 rounded-2xl p-3 sm:p-4 border border-slate-200/80 flex flex-col justify-between h-full overflow-hidden w-full">
                        
                        <!-- Top Filter Header -->
                        <div class="space-y-2.5 shrink-0">
                            <div class="flex items-center justify-between text-xs px-1">
                                <span class="font-extrabold text-slate-700 uppercase tracking-wider text-[10px] sm:text-[11px]">Daftar Tiket ({{ $konsultasiList->count() }})</span>
                                <span class="text-[10px] text-slate-400 font-medium">Klik untuk buka chat</span>
                            </div>

                            <!-- Tabs Filter -->
                            <div class="grid grid-cols-3 gap-1 bg-slate-200/70 p-1 rounded-xl text-[10px] sm:text-[11px] font-extrabold text-slate-600">
                                <button type="button" @click="filterTab = 'all'" :class="{ 'bg-white text-[#2b4bab] shadow-xs': filterTab === 'all' }" class="py-1.5 rounded-lg transition text-center cursor-pointer">Semua</button>
                                <button type="button" @click="filterTab = 'active'" :class="{ 'bg-white text-[#2b4bab] shadow-xs': filterTab === 'active' }" class="py-1.5 rounded-lg transition text-center cursor-pointer">Aktif</button>
                                <button type="button" @click="filterTab = 'done'" :class="{ 'bg-white text-[#2b4bab] shadow-xs': filterTab === 'done' }" class="py-1.5 rounded-lg transition text-center cursor-pointer">Selesai</button>
                            </div>
                        </div>

                        <!-- Chat List Scrollable Items -->
                        <div class="flex-1 overflow-y-auto space-y-2 pr-1 min-h-0 mt-3">
                            @foreach($konsultasiList as $item)
                                @php
                                    $isClosed = $item->status === 'closed';
                                    $tabType = $isClosed ? 'done' : 'active';
                                @endphp
                                <div x-show="filterTab === 'all' || (filterTab === 'active' && '{{ $tabType }}' === 'active') || (filterTab === 'done' && '{{ $tabType }}' === 'done')"
                                     @click="activeTiket = '{{ $item->kode_tiket }}'; mobileView = 'chat'; window.dispatchEvent(new CustomEvent('scroll-chat-to-bottom'))"
                                     :class="{ 'bg-white border-[#2b4bab] ring-2 ring-blue-500/20 shadow-md': activeTiket === '{{ $item->kode_tiket }}', 'bg-white/80 border-slate-200 hover:bg-white hover:shadow-xs': activeTiket !== '{{ $item->kode_tiket }}' }"
                                     class="p-3 sm:p-3.5 rounded-2xl border transition-all cursor-pointer space-y-1.5 sm:space-y-2 relative group">
                                    
                                    <!-- Header: Badge & Date -->
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-mono text-[10px] sm:text-[11px] font-extrabold text-[#2b4bab] bg-blue-50 px-2 py-0.5 rounded border border-blue-100">
                                            {{ $item->kode_tiket }}
                                        </span>
                                        <span class="text-[9px] sm:text-[10px] font-medium text-slate-400">
                                            {{ $item->updated_at ? $item->updated_at->format('H:i') : $item->created_at->format('H:i') }}
                                        </span>
                                    </div>

                                    <!-- Title & Category -->
                                    <div class="space-y-0.5">
                                        <span class="text-[9px] sm:text-[10px] font-extrabold text-blue-600 uppercase tracking-wider block truncate">
                                            {{ $item->kategori->nama_kategori ?? 'Umum' }}
                                        </span>
                                        <h4 class="font-extrabold text-slate-900 text-xs leading-snug line-clamp-1 group-hover:text-[#2b4bab] transition">
                                            {{ $item->judul }}
                                        </h4>
                                    </div>

                                    <!-- Staff & Status Footer -->
                                    <div class="flex items-center justify-between pt-1 border-t border-slate-100 text-[9px] sm:text-[10px]">
                                        <span class="text-slate-500 font-medium truncate max-w-[120px] sm:max-w-[140px]">
                                            <i class="fa-solid fa-user-tie text-slate-400 mr-1"></i>
                                            {{ $item->staff->name ?? 'Staf BKPSDM' }}
                                        </span>
                                        
                                        <span class="px-2 py-0.5 rounded-full font-bold shrink-0
                                            @if($item->status == 'submitted') bg-amber-100 text-amber-800
                                            @elseif($item->status == 'in_chat') bg-blue-100 text-blue-800
                                            @elseif($item->status == 'scheduled_gmeet') bg-sky-100 text-sky-800
                                            @elseif($item->status == 'scheduled_office') bg-purple-100 text-purple-800
                                            @else bg-emerald-100 text-emerald-800 @endif">
                                            {{ strtoupper($item->status == 'in_chat' ? 'Aktif' : str_replace('_', ' ', $item->status)) }}
                                        </span>
                                    </div>

                                </div>
                            @endforeach
                        </div>

                    </div>

                    <!-- RIGHT COLUMN: Live Interactive Chat Canvas (8 / 12) -->
                    <div :class="{ 'flex': mobileView === 'chat', 'hidden lg:flex': mobileView === 'list' }"
                         class="lg:col-span-8 bg-slate-50 rounded-2xl p-2 sm:p-3 border border-slate-200/80 flex flex-col justify-between overflow-hidden relative w-full h-full min-h-0">
                        
                        <!-- Mobile Back Button to Ticket List -->
                        <div class="lg:hidden mb-2 shrink-0">
                            <button type="button" @click="mobileView = 'list'" class="w-full py-2 px-3 bg-slate-200 hover:bg-slate-300 text-slate-700 font-extrabold text-xs rounded-xl flex items-center justify-center gap-2 transition cursor-pointer">
                                <i class="fa-solid fa-arrow-left"></i>
                                <span>Kembali ke Daftar Tiket</span>
                            </button>
                        </div>

                        @foreach($konsultasiList as $item)
                            <div x-show="activeTiket === '{{ $item->kode_tiket }}'" x-cloak class="w-full h-full flex flex-col flex-1 min-h-0 overflow-hidden">
                                @livewire('asn-chat-room', ['kodeTiket' => $item->kode_tiket], key($item->kode_tiket))
                            </div>
                        @endforeach

                    </div>

                </div>
            @endif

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
        });
    </script>
    @livewireScripts

</body>
</html>
