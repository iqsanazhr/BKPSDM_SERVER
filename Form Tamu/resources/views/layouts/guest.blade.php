<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>
            @if(isset($title))
                {!! html_entity_decode(trim(strip_tags((string) $title)), ENT_QUOTES, 'UTF-8') !!} - {{ config('app.name', 'Form Tamu Digital BKPSDM') }}
            @else
                Formulir Pendaftaran Tamu — BKPSDM Kab. Banjarnegara
            @endif
        </title>

        <!-- Favicon Logo BKPSDM -->
        <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
        <link rel="shortcut icon" type="image/png" href="{{ asset('logo.png') }}">

        <!-- Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <!-- Tailwind CSS & AlpineJS CDN for Self-Contained Rendering -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <style>
            body { font-family: 'Inter', 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
            .heading-font { font-family: 'Outfit', sans-serif; }
        </style>
    </head>
    <body class="min-h-screen bg-[#f8fafc] text-slate-800 antialiased font-sans relative flex flex-col selection:bg-blue-600 selection:text-white overflow-x-hidden">
        
        <!-- Header / Navbar -->
        <header class="sticky top-0 z-50 w-full bg-white border-b border-slate-100 shadow-sm">
            <div class="w-full px-4 sm:px-8 lg:px-12 py-3.5 flex justify-between items-center">
                
                <!-- Single Logo & Branding -->
                <a href="{{ url('/') }}" class="flex items-center gap-3 group no-underline shrink-0">
                    <img src="{{ asset('logo.png') }}" alt="Logo BKPSDM" class="h-10 sm:h-12 w-auto object-contain transition-transform duration-300 group-hover:scale-105 shrink-0">
                    <div class="flex flex-col">
                        <span class="font-extrabold text-slate-900 text-base sm:text-lg tracking-tight leading-tight">BKPSDM</span>
                        <span class="text-[10px] text-slate-500 font-semibold tracking-wider">Kabupaten Banjarnegara</span>
                    </div>
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 w-full relative z-10">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="relative z-10 bg-[#0b1329] text-white py-6 border-t border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative">
                <p class="text-xs text-slate-400 font-medium tracking-wide">
                    &copy; {{ date('Y') }} BKPSDM Kabupaten Banjarnegara. All rights reserved.
                </p>
            </div>
        </footer>
        <!-- Global iOS Toast & macOS Modal Dialog Components -->
        <x-ios-toast />
        <x-mac-modal />
    </body>
</html>
