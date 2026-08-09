<x-guest-layout>
    <div class="w-full relative overflow-x-hidden">
        
        <!-- Hero Header Success -->
        <section class="relative bg-white min-h-[320px] lg:min-h-[360px] flex items-center overflow-hidden py-16">
            <div class="absolute inset-0 w-full h-full pointer-events-none z-0">
                <svg class="w-full h-full" viewBox="0 0 1440 360" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M 0 0 H 1440 V 360 H 1020 C 820 360 580 320 400 240 C 200 160 360 90 180 50 C 90 30 40 15 0 0 Z" fill="#93c5fd" fill-opacity="0.8"/>
                    <path d="M 0 0 H 1440 V 360 H 1160 C 960 360 680 300 500 220 C 300 140 440 80 260 40 C 160 20 80 10 0 0 Z" fill="#3b82f6" fill-opacity="0.9"/>
                    <path d="M 0 0 H 1440 V 360 H 1300 C 1100 360 780 280 600 200 C 400 120 520 60 340 30 C 230 10 130 0 0 0 Z" fill="url(#success-hero-grad)"/>
                    <defs>
                        <linearGradient id="success-hero-grad" x1="400" y1="0" x2="1440" y2="360" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#285392"/>
                            <stop offset="0.5" stop-color="#1d4ed8"/>
                            <stop offset="1" stop-color="#1e3a8a"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10 text-right text-white">
                <h1 class="text-3xl sm:text-5xl font-extrabold heading-font tracking-tight drop-shadow-sm">
                    Survei Terkirim
                </h1>
                <p class="text-sm sm:text-base text-slate-100 mt-2 font-normal">
                    Terima kasih atas partisipasi dan kontribusi Anda.
                </p>
            </div>
        </section>

        <!-- Main Card Success -->
        <section class="py-12 px-4 max-w-lg mx-auto relative z-10 -mt-12 lg:-mt-16">
            <div class="bg-white rounded-3xl shadow-xl border border-slate-200/80 p-8 sm:p-10 text-center space-y-6">
                <!-- Checkmark Icon -->
                <div class="flex justify-center">
                    <div class="h-20 w-20 bg-emerald-50 rounded-full border border-emerald-200 flex items-center justify-center text-emerald-600 shadow-sm">
                        <svg class="h-10 w-10 stroke-current" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>
                
                <div>
                    <h2 class="text-2xl font-extrabold text-slate-900 heading-font">Terima Kasih Banyak!</h2>
                    <p class="text-sm text-slate-600 mt-3 leading-relaxed">
                        Jawaban survei Anda telah sukses disimpan. Masukan Anda sangat berarti bagi komitmen kami dalam meningkatkan kualitas pelayanan publik di BKPSDM Kabupaten Banjarnegara.
                    </p>
                </div>
                
                <div class="pt-4 border-t border-slate-100">
                    <a href="{{ route('landing') }}" class="w-full inline-flex items-center justify-center gap-2 py-3.5 px-6 rounded-xl text-sm font-bold text-white bg-[#2b5c8f] hover:bg-[#1d4ed8] transition-all shadow-md">
                        <span>Kembali ke Beranda</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </section>

    </div>
</x-guest-layout>
