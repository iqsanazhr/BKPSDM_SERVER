<?php if (isset($component)) { $__componentOriginal69dc84650370d1d4dc1b42d016d7226b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b = $attributes; } ?>
<?php $component = App\View\Components\GuestLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('guest-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GuestLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="w-full relative overflow-x-hidden">
        
        <!-- ============================================
             SECTION 1: HERO "TENTANG KAMI"
             Exact Replikasi Gelombang SVG skm.go.id
             3 Lapisan Pita Gelombang Konsentris (Diagonal S-Curves)
             ============================================ -->
        <section id="beranda" class="relative bg-white min-h-[720px] lg:min-h-[840px] flex items-center overflow-hidden py-20 lg:py-36">
            
            <!-- Multi-Layer Concentric Diagonal Waves SVG -->
            <div class="absolute inset-0 w-full h-full pointer-events-none z-0">
                <svg class="w-full h-full" viewBox="0 0 1440 840" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Layer 1: Outermost Soft Light Blue Wave Ribbon (#93c5fd / #80b3e6) -->
                    <path d="M 0 0 H 1440 V 840 H 1020 C 820 840 580 770 400 590 C 200 410 360 250 180 150 C 90 100 40 45 0 0 Z" fill="#93c5fd" fill-opacity="0.8"/>
                    
                    <!-- Layer 2: Middle Royal Blue Wave Ribbon (#3b82f6 / #4285f4) -->
                    <path d="M 0 0 H 1440 V 840 H 1160 C 960 840 680 740 500 550 C 300 360 440 210 260 110 C 160 60 80 20 0 0 Z" fill="#3b82f6" fill-opacity="0.9"/>
                    
                    <!-- Layer 3: Main Inner Deep Royal Blue Area (#285392) -->
                    <path d="M 0 0 H 1440 V 840 H 1300 C 1100 840 780 700 600 510 C 400 320 520 170 340 70 C 230 25 130 0 0 0 Z" fill="url(#skm-hero-grad)"/>

                    <defs>
                        <linearGradient id="skm-hero-grad" x1="400" y1="0" x2="1440" y2="840" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#285392"/>
                            <stop offset="0.5" stop-color="#1d4ed8"/>
                            <stop offset="1" stop-color="#1e3a8a"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>

            <!-- Content Area (Aligned Right) -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                
                <!-- Spacer Left Area (White Space) -->
                <div class="hidden lg:block lg:col-span-3"></div>

                <!-- Right Content Column: Heading, Paragraph & Logos -->
                <div class="lg:col-span-9 space-y-6 sm:space-y-8 text-right sm:text-right text-white">
                    
                    <h1 class="text-3xl sm:text-6xl lg:text-7xl font-extrabold heading-font tracking-tight leading-tight drop-shadow-sm">
                        Tentang Kami
                    </h1>

                    <p class="text-[11px] sm:text-lg lg:text-xl text-slate-100 leading-relaxed font-normal max-w-[62%] sm:max-w-xl lg:max-w-3xl ml-auto">
                        Survei Kepuasan Masyarakat digunakan oleh Kementerian PANRB bersama BKPSDM Kabupaten Banjarnegara untuk mengukur tingkat kepuasan publik terhadap kualitas pelayanan serta mengidentifikasi area perbaikan secara berkelanjutan.
                    </p>

                    <!-- Logos Dibawah Teks -->
                    <div class="pt-4 sm:pt-6 flex items-center justify-end gap-4 sm:gap-8">
                        <img src="<?php echo e(asset('logo.png')); ?>" alt="Logo BKD BKPSDM" class="h-12 sm:h-20 lg:h-28 w-auto object-contain drop-shadow-lg transition-transform hover:scale-105">
                        <img src="<?php echo e(asset('logobanjarnegara.png')); ?>" alt="Logo Kabupaten Banjarnegara" class="h-12 sm:h-20 lg:h-26 w-auto object-contain drop-shadow-lg transition-transform hover:scale-105">
                    </div>

                </div>
            </div>
        </section>

        <?php if($showIkm): ?>
        <!-- ============================================
             SECTION 2: INDEKS KEPUASAN MASYARAKAT (IKM) - DINAMIS REAL-TIME
             ============================================ -->
        <section id="ikm-section" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto relative z-10">
            
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-10">
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#2b5c8f] heading-font tracking-tight mb-3">
                    Indeks Kepuasan Masyarakat BKPSDM
                </h2>
                <p class="text-slate-500 text-sm sm:text-base font-normal">
                    Kalkulasi Real-Time Berdasarkan <?php echo e($totalResponses); ?> Responden & <?php echo e($N); ?> Unsur Pertanyaan Evaluasi.
                </p>
            </div>

            <!-- Main White Card Container (skm.go.id style) -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200/80 p-6 sm:p-10 space-y-8 max-w-6xl mx-auto">
                
                <!-- Header Toolbar & Year Selector -->
                <div class="flex items-center justify-between border-b border-slate-100 pb-6 flex-wrap gap-4">
                    <div class="flex items-center gap-3">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Tahun Pelaksanaan:</label>
                        <select onchange="window.location.href='?tahun=' + this.value" class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-xs font-bold text-slate-800 focus:outline-none focus:border-blue-600">
                            <option value="2026" <?php echo e($selectedYear == 2026 ? 'selected' : ''); ?>>2026</option>
                            <option value="2025" <?php echo e($selectedYear == 2025 ? 'selected' : ''); ?>>2025</option>
                        </select>
                    </div>

                    <a href="<?php echo e(route('survey.index', ['tamu_id' => $tamu_id])); ?>" class="inline-flex items-center gap-2 px-5 py-2.5 text-xs font-bold text-white btn-skm-primary rounded-xl shadow-md">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Mulai Isi Survei
                    </a>
                </div>

                <!-- Live Metrics Summary Bar -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-5 bg-gradient-to-r from-blue-50/80 via-indigo-50/50 to-blue-50/80 rounded-2xl border border-blue-100/80">
                    
                    <div class="text-center sm:text-left">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Total Sampel Responden</span>
                        <span class="text-2xl font-black text-slate-900 heading-font"><?php echo e(number_format($totalResponses)); ?> <span class="text-xs text-slate-500 font-normal">Orang</span></span>
                    </div>

                    <div class="text-center sm:text-left border-y sm:border-y-0 sm:border-x border-blue-100/80 py-3 sm:py-0 sm:px-6">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Rata-Rata Skala (1 - 4)</span>
                        <span class="text-2xl font-black text-blue-600 heading-font"><?php echo e($averageRating); ?> <span class="text-xs text-slate-400 font-medium">/ 4.0</span></span>
                    </div>

                    <div class="text-center sm:text-left sm:pl-2">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Skor IKM & Mutu Pelayanan</span>
                        <div class="flex items-center justify-center sm:justify-start gap-2">
                            <span class="text-2xl font-black text-emerald-600 heading-font"><?php echo e($ikmScore); ?>%</span>
                            <span class="px-2.5 py-0.5 bg-emerald-500/10 text-emerald-600 font-bold text-xs rounded-full border border-emerald-500/20">
                                <?php echo e($ikmGrade); ?>

                            </span>
                        </div>
                    </div>

                </div>

                <!-- Charts Grid 2 Columns -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    
                    <!-- Left: Trend Bar Chart Visual Dinamis -->
                    <div class="lg:col-span-7 bg-slate-50/70 rounded-2xl p-6 border border-slate-200/60">
                        <h3 class="text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-6">Tren Nilai IKM Trimester Tahun <?php echo e($selectedYear); ?></h3>
                        
                        <div class="space-y-4">
                            <?php $__currentLoopData = $trimesterData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div>
                                <div class="flex justify-between text-xs font-semibold text-slate-600 mb-1">
                                    <span><?php echo e($tri['label']); ?></span>
                                    <span class="font-bold text-blue-600"><?php echo e($tri['avg']); ?> / 4.0 (<?php echo e($tri['percent']); ?>%)</span>
                                </div>
                                <div class="w-full bg-slate-200 h-3 rounded-full overflow-hidden">
                                    <div class="bg-blue-600 h-full rounded-full transition-all duration-500" style="width: <?php echo e(min(100, max(5, $tri['percent']))); ?>%"></div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    <!-- Right: Donut Chart Breakdown Dinamis -->
                    <div class="lg:col-span-5 bg-slate-50/70 rounded-2xl p-6 border border-slate-200/60 flex flex-col items-center">
                        <h3 class="text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-4 w-full text-center">Persentase Berdasarkan Kategori</h3>
                        
                        <!-- SVG Donut Chart Multi-Segment -->
                        <div class="relative w-44 h-44 my-2">
                            <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                                <!-- Background Track (Soft Light Slate) -->
                                <path stroke="#e2e8f0" stroke-width="4" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                
                                <!-- Segmen 1: Sangat Baik (#1d4ed8 - Deep Blue) -->
                                <?php if($kategoriPercent['Sangat Baik'] > 0): ?>
                                <path stroke="#1d4ed8" stroke-dasharray="<?php echo e($kategoriPercent['Sangat Baik']); ?>, 100" stroke-dashoffset="0" stroke-width="4" fill="none" class="transition-all duration-500" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                <?php endif; ?>
                                
                                <!-- Segmen 2: Baik (#3b82f6 - Royal Blue) -->
                                <?php if($kategoriPercent['Baik'] > 0): ?>
                                <path stroke="#3b82f6" stroke-dasharray="<?php echo e($kategoriPercent['Baik']); ?>, 100" stroke-dashoffset="-<?php echo e($kategoriPercent['Sangat Baik']); ?>" stroke-width="4" fill="none" class="transition-all duration-500" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                <?php endif; ?>

                                <!-- Segmen 3: Kurang Baik (#38bdf8 - Sky Blue) -->
                                <?php if($kategoriPercent['Kurang Baik'] > 0): ?>
                                <path stroke="#38bdf8" stroke-dasharray="<?php echo e($kategoriPercent['Kurang Baik']); ?>, 100" stroke-dashoffset="-<?php echo e($kategoriPercent['Sangat Baik'] + $kategoriPercent['Baik']); ?>" stroke-width="4" fill="none" class="transition-all duration-500" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                <?php endif; ?>

                                <!-- Segmen 4: Tidak Baik (#f43f5e - Rose Red) -->
                                <?php if($kategoriPercent['Tidak Baik'] > 0): ?>
                                <path stroke="#f43f5e" stroke-dasharray="<?php echo e($kategoriPercent['Tidak Baik']); ?>, 100" stroke-dashoffset="-<?php echo e($kategoriPercent['Sangat Baik'] + $kategoriPercent['Baik'] + $kategoriPercent['Kurang Baik']); ?>" stroke-width="4" fill="none" class="transition-all duration-500" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                <?php endif; ?>
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                                <span class="text-2xl font-extrabold text-slate-900 leading-none"><?php echo e($kategoriPercent['Sangat Baik']); ?>%</span>
                                <span class="text-[10px] text-blue-700 font-bold uppercase mt-1"><?php echo e($ikmLabel); ?></span>
                            </div>
                        </div>

                        <!-- Donut Legend -->
                        <div class="grid grid-cols-2 gap-3 w-full pt-4 border-t border-slate-200/60 text-xs">
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full bg-blue-700 inline-block"></span>
                                <span class="text-slate-600 font-semibold">Sangat Baik: <strong class="text-slate-900"><?php echo e($kategoriPercent['Sangat Baik']); ?>%</strong></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full bg-blue-500 inline-block"></span>
                                <span class="text-slate-600 font-semibold">Baik: <strong class="text-slate-900"><?php echo e($kategoriPercent['Baik']); ?>%</strong></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full bg-sky-400 inline-block"></span>
                                <span class="text-slate-600 font-semibold">Kurang Baik: <strong class="text-slate-900"><?php echo e($kategoriPercent['Kurang Baik']); ?>%</strong></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full bg-rose-500 inline-block"></span>
                                <span class="text-slate-600 font-semibold">Tidak Baik: <strong class="text-slate-900"><?php echo e($kategoriPercent['Tidak Baik']); ?>%</strong></span>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>
        <?php endif; ?>

        <!-- ============================================
             SECTION 3: SYARAT & KETENTUAN (Latar Abu Soft #f1f5f9)
             ============================================ -->
        <section id="syarat-ketentuan" class="bg-[#f1f5f9] py-16 sm:py-24 px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-4xl mx-auto space-y-6 text-center">
                
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#2b5c8f] heading-font tracking-tight mb-6">
                    Syarat & Ketentuan
                </h2>

                <div class="space-y-4 text-xs sm:text-sm text-slate-600 leading-relaxed text-justify sm:text-center font-normal max-w-3xl mx-auto">
                    <p>
                        Dengan mengakses dan menggunakan portal Survei Kepuasan Masyarakat ini, Anda menyatakan telah membaca, memahami, dan menyetujui seluruh Syarat dan Ketentuan penggunaan layanan ini.
                    </p>
                    <p>
                        Syarat dan Ketentuan ini mengatur penggunaan seluruh fitur dan konten yang berada di bawah tata kelola Kementerian PANRB dan BKPSDM Kabupaten Banjarnegara bagi seluruh masyarakat maupun pemohon layanan kepegawaian.
                    </p>
                    <p>
                        Tanggapan yang disampaikan harus didasarkan pada pengalaman pribadi secara obyektif tanpa mengandung unsur SARA, kebencian, maupun fitnah. Data masukan akan dianalisis secara agregat demi perbaikan mutu pelayanan publik.
                    </p>
                    <p>
                        Dengan mengisi survei ini, Anda memberikan persetujuan penuh untuk menggunakan informasi yang diberikan secara umum dalam penyusunan laporan evaluasi pelayanan publik.
                    </p>
                </div>

            </div>
        </section>

        <!-- ============================================
             SECTION 4: KEBIJAKAN PRIVASI (Royal Blue Gradient + Wavy Dividers)
             ============================================ -->
        <div class="relative w-full overflow-hidden leading-none z-20 -mb-1">
            <svg class="relative block w-full h-12 sm:h-20 text-[#2b5c8f]" viewBox="0 0 1200 120" preserveAspectRatio="none" fill="currentColor">
                <path d="M0,0 C150,90 350,-40 500,65 C650,170 900,10 1200,40 L1200,120 L0,120 Z"></path>
            </svg>
        </div>

        <section id="kebijakan-privasi" class="bg-gradient-to-r from-[#214c7c] via-[#2b5c8f] to-[#3a78b4] text-white py-16 sm:py-20 px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-4xl mx-auto space-y-6 text-center">
                
                <h2 class="text-2xl sm:text-4xl font-extrabold text-white heading-font tracking-tight mb-6">
                    Kebijakan Privasi
                </h2>

                <div class="space-y-4 text-xs sm:text-sm text-slate-100 leading-relaxed text-justify sm:text-center font-normal max-w-3xl mx-auto">
                    <p>
                        Aplikasi Survei Kepuasan Masyarakat berkomitmen untuk melindungi secara penuh privasi dan keamanan data identitas responden yang diberikan saat mengisi formulir evaluasi pelayanan publik.
                    </p>
                    <p>
                        Kami mengelola secara transparan tentang cara kami menggunakan tanggapan Anda. Data responden digunakan sepenuhnya secara internal untuk evaluasi berkala dan tidak pernah dijual atau dibagikan kepada pihak manapun untuk kepentingan komersial.
                    </p>
                    <p>
                        Informasi yang Anda berikan disimpan dalam database terenkripsi dengan protokol keamanan siber yang ketat sesuai dengan peraturan perundang-undangan yang berlaku.
                    </p>
                </div>

            </div>
        </section>

        <div class="relative w-full overflow-hidden leading-none z-20 -mt-1">
            <svg class="relative block w-full h-12 sm:h-20 text-[#2b5c8f] rotate-180" viewBox="0 0 1200 120" preserveAspectRatio="none" fill="currentColor">
                <path d="M0,0 C150,90 350,-40 500,65 C650,170 900,10 1200,40 L1200,120 L0,120 Z"></path>
            </svg>
        </div>

        <!-- ============================================
             SECTION 5: DIKELOLA OLEH
             ============================================ -->
        <section class="bg-white py-12 px-4 text-center">
            <div class="max-w-4xl mx-auto">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-6">Dikelola oleh:</span>
                
                <div class="flex items-center justify-center gap-8">
                    <div class="flex items-center gap-3">
                        <img src="<?php echo e(asset('logo.png')); ?>" alt="Logo BKPSDM" class="h-10 w-auto object-contain">
                        <div class="text-left">
                            <span class="text-xs font-extrabold text-slate-800 uppercase block">BKPSDM</span>
                            <span class="text-[10px] text-slate-500 font-semibold block">Kab. Banjarnegara</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $attributes = $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $component = $__componentOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php /**PATH D:\BKPSDM TAMU DAN ADUAN\survey\resources\views/survey/landing.blade.php ENDPATH**/ ?>