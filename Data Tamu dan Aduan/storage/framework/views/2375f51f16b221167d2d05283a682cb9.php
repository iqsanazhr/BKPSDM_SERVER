<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-bold text-2xl text-gray-900 dark:text-gray-100 leading-tight tracking-tight">
            <?php echo e(__('Hasil & Rekap Jawaban Survei Kepuasan')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12" x-data="{ selectedResponse: null, exportModalOpen: false, exportServiceId: '<?php echo e(request('survey_service_id', '')); ?>' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Alert Success -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
                <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center gap-3 backdrop-blur-md shadow-lg">
                    <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="font-semibold text-sm"><?php echo e(session('success')); ?></span>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <!-- Ringkasan Statistik IKM (Indeks Kepuasan Masyarakat) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <!-- Card 1: Total Responden -->
                <div class="relative overflow-hidden bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl p-6 rounded-3xl border border-white/40 dark:border-gray-700/50 shadow-xl flex items-center gap-5">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0 border border-indigo-100 dark:border-indigo-800">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest">Total Responden</p>
                        <h4 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-1 heading-font"><?php echo e(number_format($totalResponses)); ?></h4>
                    </div>
                </div>

                <!-- Card 2: Rata-Rata Skala Kepuasan -->
                <div class="relative overflow-hidden bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl p-6 rounded-3xl border border-white/40 dark:border-gray-700/50 shadow-xl flex items-center gap-5">
                    <div class="w-14 h-14 rounded-2xl bg-amber-50 dark:bg-amber-950 text-amber-500 flex items-center justify-center shrink-0 border border-amber-100 dark:border-amber-800">
                        <svg class="w-7 h-7 fill-current" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest">Rata-Rata Skala</p>
                        <h4 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-1 heading-font"><?php echo e($avgScore); ?> <span class="text-sm text-gray-400 font-medium">/ 4.0</span></h4>
                    </div>
                </div>

                <!-- Card 3: Skor IKM & Mutu Pelayanan -->
                <div class="relative overflow-hidden bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl p-6 rounded-3xl border border-white/40 dark:border-gray-700/50 shadow-xl flex items-center gap-5">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-50 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 border border-emerald-100 dark:border-emerald-800">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest">Indeks Kepuasan (IKM)</p>
                        <h4 class="text-3xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-1 heading-font"><?php echo e($ikmScore); ?>%</h4>
                        <span class="text-[11px] font-bold text-gray-500 block leading-none mt-1"><?php echo e($ikmGrade); ?></span>
                    </div>
                </div>

            </div>

            <!-- Pengaturan Visibilitas IKM di Web Survei Publik -->
            <div class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl rounded-3xl border border-white/40 dark:border-gray-700/50 shadow-xl overflow-hidden">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 px-6 py-5">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 border <?php echo e($showIkm ? 'bg-emerald-50 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 border-emerald-100 dark:border-emerald-800' : 'bg-gray-100 dark:bg-gray-800 text-gray-400 border-gray-200 dark:border-gray-700'); ?>">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo e($showIkm ? 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z' : 'M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21'); ?>" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-gray-900 dark:text-white">Tampilkan IKM di Web Survei Publik</h4>
                            <p class="text-xs text-gray-500 mt-0.5">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showIkm): ?>
                                    Saat ini IKM <span class="font-bold text-emerald-600">ditampilkan</span> di halaman publik web survei (section Indeks Kepuasan Masyarakat & navigasi IKM).
                                <?php else: ?>
                                    Saat ini IKM <span class="font-bold text-rose-600">disembunyikan</span> dari halaman publik web survei. Pengunjung tidak melihat data IKM.
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                        </div>
                    </div>
                    <form action="<?php echo e(route('survey_admin.toggle_ikm')); ?>" method="POST" class="shrink-0">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold shadow-sm transition <?php echo e($showIkm ? 'bg-rose-50 dark:bg-rose-950/30 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-rose-800 hover:bg-rose-100' : 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100'); ?>">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showIkm): ?>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                                Sembunyikan IKM
                            <?php else: ?>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                Tampilkan IKM
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Filter & Action Bar -->
            <div class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl p-6 rounded-3xl border border-white/40 dark:border-gray-700/50 shadow-xl relative z-30">
                <form method="GET" action="<?php echo e(route('survey_admin.responses.index')); ?>" class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
                    
                    <!-- Filter Layanan SKM -->
                    <div class="sm:col-span-4" :class="open ? 'relative z-50' : 'relative z-20'" x-data="{
                        open: false,
                        selectedId: '<?php echo e(request('survey_service_id', '')); ?>',
                        selectedName: '<?php echo e(request('survey_service_id') ? ($services->firstWhere('id', request('survey_service_id'))->jenis_layanan ?? 'Semua Jenis Layanan') : 'Semua Jenis Layanan'); ?>',
                        search: '',
                        services: [
                            { id: '', name: 'Semua Jenis Layanan' },
                            <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $srv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                { id: '<?php echo e($srv->id); ?>', name: '<?php echo e(addslashes($srv->jenis_layanan)); ?>' },
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        ],
                        get filteredServices() {
                            if (!this.search) return this.services;
                            return this.services.filter(s => s.name.toLowerCase().includes(this.search.toLowerCase()));
                        }
                    }" @click.outside="open = false">
                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-1">Pilih Jenis Layanan SKM</label>
                        <input type="hidden" name="survey_service_id" :value="selectedId">
                        
                        <div class="relative">
                            <button type="button" @click="open = !open" class="w-full bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-xl px-4 py-2.5 text-sm text-left font-semibold text-gray-900 dark:text-gray-100 flex items-center justify-between shadow-sm hover:border-indigo-500 focus:outline-none transition">
                                <span class="flex items-center gap-2.5 truncate">
                                    <i class="fa-solid text-indigo-500 text-xs" :class="selectedId ? 'fa-building-user' : 'fa-layer-group'"></i>
                                    <span x-text="selectedName" class="truncate"></span>
                                </span>
                                <i class="fa-solid fa-chevron-down text-gray-400 text-xs transition-transform" :class="{'rotate-180': open}"></i>
                            </button>

                            <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95 -translate-y-2" x-transition:enter-end="opacity-100 scale-100 translate-y-0" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 scale-100 translate-y-0" x-transition:leave-end="opacity-0 scale-95 -translate-y-2" class="absolute left-0 top-full z-[100] mt-2 w-full bg-white dark:bg-gray-900 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-800 p-2 space-y-2 max-h-72 flex flex-col">
                                <!-- Search Box -->
                                <div class="relative px-1 pt-1">
                                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                                    <input type="text" x-model="search" placeholder="Cari layanan..." class="w-full bg-gray-50 dark:bg-gray-950 border border-gray-200 dark:border-gray-800 rounded-xl pl-9 pr-3 py-1.5 text-xs text-gray-900 dark:text-gray-100 focus:outline-none focus:border-indigo-500">
                                </div>

                                <!-- List Options -->
                                <div class="overflow-y-auto space-y-1 max-h-56 pr-1 custom-scrollbar">
                                    <template x-for="item in filteredServices" :key="item.id">
                                        <button type="button" @click="selectedId = item.id; selectedName = item.name; open = false;" class="w-full text-left px-3 py-2 rounded-xl text-xs font-medium flex items-center justify-between transition" :class="selectedId == item.id ? 'bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400 font-bold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'">
                                            <span class="flex items-center gap-2 truncate">
                                                <i class="fa-solid text-xs" :class="item.id ? 'fa-building-user text-indigo-400' : 'fa-layer-group text-indigo-500'"></i>
                                                <span x-text="item.name" class="truncate"></span>
                                            </span>
                                            <i class="fa-solid fa-check text-indigo-600 dark:text-indigo-400 text-xs" x-show="selectedId == item.id"></i>
                                        </button>
                                    </template>
                                    <div x-show="filteredServices.length === 0" class="p-3 text-center text-xs text-gray-400">Layanan tidak ditemukan</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Search Input -->
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-1">Cari Responden / Instansi</label>
                        <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Ketik nama atau instansi..." class="w-full bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-xl px-4 py-2.5 text-sm text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:outline-none focus:border-indigo-500 shadow-sm">
                    </div>

                    <!-- Tanggal Mulai -->
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-1">Dari Tanggal</label>
                        <input type="date" name="start_date" value="<?php echo e(request('start_date')); ?>" class="w-full bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-xl px-3 py-2.5 text-sm text-gray-900 dark:text-gray-100 focus:outline-none focus:border-indigo-500 shadow-sm">
                    </div>

                    <!-- Tanggal Sampai -->
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-1">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="<?php echo e(request('end_date')); ?>" class="w-full bg-white dark:bg-gray-950 border border-gray-300 dark:border-gray-700 rounded-xl px-3 py-2.5 text-sm text-gray-900 dark:text-gray-100 focus:outline-none focus:border-indigo-500 shadow-sm">
                    </div>

                    <!-- Buttons Filter -->
                    <div class="sm:col-span-1 flex gap-2 justify-end">
                        <button type="submit" class="w-full py-2.5 px-3 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl font-bold text-xs shadow-md transition flex items-center justify-center" title="Terapkan Filter">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                            </svg>
                        </button>
                    </div>

                </form>

                <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-800 flex justify-between items-center flex-wrap gap-4">
                    <p class="text-xs text-gray-400 font-medium">Menampilkan <?php echo e($responses->firstItem() ?? 0); ?> - <?php echo e($responses->lastItem() ?? 0); ?> dari <?php echo e($responses->total()); ?> total jawaban</p>
                    
                    <div class="flex items-center gap-2 flex-wrap">
                        <button @click="exportModalOpen = true" type="button" class="inline-flex items-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs rounded-xl shadow-md transition">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            Ekspor Data (Excel)...
                        </button>
                    </div>
                </div>
            </div>

            <!-- Grid Kartu Jawaban Responden -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $responses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl rounded-3xl border border-white/40 dark:border-gray-700/50 p-6 shadow-xl flex flex-col justify-between space-y-4 hover:border-indigo-500/50 transition">
                    
                    <!-- Responden Header -->
                    <div>
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400 font-bold text-sm flex items-center justify-center border border-indigo-100 dark:border-indigo-800">
                                    <?php echo e(strtoupper(substr($res->tamu ? $res->tamu->nama : 'A', 0, 1))); ?>

                                </div>
                                <div>
                                    <h4 class="font-extrabold text-sm text-gray-900 dark:text-white leading-tight">
                                        <?php echo e($res->tamu ? $res->tamu->nama : 'Responden Anonim'); ?>

                                    </h4>
                                    <span class="text-[11px] text-gray-400 font-semibold block mt-0.5">
                                        <?php echo e($res->tamu ? $res->tamu->instansi_opd : 'ASN / Umum'); ?>

                                    </span>
                                    <span class="inline-flex items-center mt-1.5 px-2.5 py-0.5 bg-indigo-50 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-300 font-bold text-[10px] rounded-md border border-indigo-200 dark:border-indigo-800">
                                        <i class="fa-solid fa-file-signature text-indigo-600 dark:text-indigo-400 mr-1.5"></i>
                                        <span><?php echo e($res->service->jenis_layanan ?? 'Semua Layanan'); ?></span>
                                    </span>
                                </div>
                            </div>

                            <span class="text-[10px] font-bold text-gray-400 dark:text-gray-500 bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded-md">
                                <?php echo e($res->created_at->format('d M Y, H:i')); ?>

                            </span>
                        </div>

                        <!-- Snippet Jawaban Singkat -->
                        <div class="space-y-2.5 my-4 pt-3 border-t border-gray-100 dark:border-gray-800">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $res->answers->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ans): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="text-xs">
                                <span class="text-gray-400 block truncate text-[10px] uppercase font-bold"><?php echo e($ans->question->pertanyaan ?? 'Pertanyaan'); ?></span>
                                <span class="font-bold text-gray-800 dark:text-gray-200">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ans->question && in_array($ans->question->tipe, ['rating', 'emoticons']) && is_numeric($ans->nilai)): ?>
                                        <span class="text-amber-500 font-black"><?php echo e($ans->nilai); ?> ⭐</span>
                                    <?php else: ?>
                                        <?php echo e($ans->nilai); ?>

                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </span>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($res->answers->count() > 3): ?>
                                <p class="text-[10px] text-indigo-500 font-bold">+<?php echo e($res->answers->count() - 3); ?> jawaban lainnya...</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <!-- Saran Masukan Preview -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($res->saran_masukan): ?>
                        <div class="p-3 bg-gray-50/70 dark:bg-gray-800/50 rounded-xl border border-gray-100 dark:border-gray-700/50 text-xs">
                            <span class="text-[10px] font-bold text-indigo-600 dark:text-indigo-400 uppercase">Saran & Masukan:</span>
                            <p class="text-gray-700 dark:text-gray-300 italic mt-0.5 line-clamp-2">"<?php echo e($res->saran_masukan); ?>"</p>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Action Footer -->
                    <div class="pt-3 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between gap-2">
                        
                        <!-- Detail Modal Opener -->
                        <button 
                            type="button"
                            @click='selectedResponse = <?php echo e(json_encode($res->load(["answers.question", "tamu", "service"]), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP)); ?>'
                            class="px-3 py-1.5 bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-100 dark:hover:bg-indigo-900 rounded-xl text-xs font-bold transition flex items-center cursor-pointer">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Lihat Detail
                        </button>

                        <div class="flex items-center gap-1">
                            <!-- Toggle Featured -->
                            <form method="POST" action="<?php echo e(route('survey_admin.responses.toggle_featured', $res->id)); ?>">
                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="p-1.5 rounded-lg border transition <?php echo e($res->is_featured ? 'border-amber-500 bg-amber-50 text-amber-600' : 'border-gray-200 text-gray-400 hover:bg-gray-50'); ?>" title="<?php echo e($res->is_featured ? 'Hapus Featured' : 'Jadikan Featured'); ?>">
                                    <svg class="w-4 h-4 <?php echo e($res->is_featured ? 'fill-current text-amber-500' : ''); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                    </svg>
                                </button>
                            </form>

                            <!-- Delete Response -->
                            <form method="POST" action="<?php echo e(route('survey_admin.responses.destroy', $res->id)); ?>" onsubmit="return confirm('Hapus data jawaban survei ini?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-lg transition" title="Hapus Jawaban">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div class="col-span-full py-16 text-center text-gray-400 bg-white/50 dark:bg-gray-900/50 rounded-3xl border border-dashed border-gray-300 dark:border-gray-800">
                    Belum ada data jawaban survei yang ditemukan.
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Paginasi -->
            <div class="pt-4">
                <?php echo e($responses->links()); ?>

            </div>

            <!-- MODAL DETAIL JAWABAN LENGKAP -->
            <template x-teleport="body">
                <div x-show="selectedResponse" x-cloak class="fixed inset-0 z-[9999] overflow-y-auto flex items-center justify-center p-4 sm:p-6" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                    <!-- Full screen backdrop overlay -->
                    <div x-show="selectedResponse" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="selectedResponse = null" class="fixed inset-0 bg-gray-950/70 backdrop-blur-md transition-opacity" aria-hidden="true"></div>

                    <!-- Modal Dialog Card -->
                    <template x-if="selectedResponse">
                        <div x-show="selectedResponse" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative bg-white dark:bg-gray-900 rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl border border-gray-200 dark:border-gray-800 space-y-6 max-h-[90vh] overflow-y-auto z-10">
                            
                            <!-- Modal Header -->
                            <div class="flex justify-between items-start border-b border-gray-100 dark:border-gray-800 pb-4">
                                <div>
                                    <h3 class="text-xl font-extrabold text-gray-900 dark:text-white heading-font" x-text="selectedResponse.tamu ? selectedResponse.tamu.nama : 'Responden Anonim'"></h3>
                                    <p class="text-xs text-indigo-600 dark:text-indigo-400 font-bold mt-1" x-text="selectedResponse.service ? selectedResponse.service.jenis_layanan : 'Semua Layanan'"></p>
                                    <p class="text-xs text-gray-500 font-semibold mt-0.5" x-text="selectedResponse.tamu ? selectedResponse.tamu.instansi_opd : 'Pelanggan Umum'"></p>
                                </div>
                                <button type="button" @click="selectedResponse = null" class="w-9 h-9 rounded-full bg-gray-100 hover:bg-rose-100 text-gray-500 hover:text-rose-600 dark:bg-gray-800 dark:hover:bg-rose-950 dark:text-gray-400 dark:hover:text-rose-400 flex items-center justify-center transition-all shadow-sm group cursor-pointer focus:outline-none" title="Tutup Modal">
                                    <svg class="w-5 h-5 transition-transform group-hover:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>

                            <!-- Info Kontak & Demografi -->
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-4 bg-gray-50 dark:bg-gray-800/50 rounded-2xl border border-gray-100 dark:border-gray-700/50 text-xs">
                                <div>
                                    <span class="text-gray-400 block font-bold uppercase text-[10px]">Email:</span>
                                    <span class="font-bold text-gray-900 dark:text-gray-100 truncate block" x-text="selectedResponse.tamu ? (selectedResponse.tamu.email || '-') : '-'"></span>
                                </div>
                                <div>
                                    <span class="text-gray-400 block font-bold uppercase text-[10px]">No. Handphone:</span>
                                    <span class="font-bold text-gray-900 dark:text-gray-100" x-text="selectedResponse.tamu ? selectedResponse.tamu.no_hp : '-'"></span>
                                </div>
                                <div>
                                    <span class="text-gray-400 block font-bold uppercase text-[10px]">Tanggal Layanan:</span>
                                    <span class="font-bold text-gray-900 dark:text-gray-100" x-text="selectedResponse.tanggal_layanan || '-'"></span>
                                </div>
                                <div>
                                    <span class="text-gray-400 block font-bold uppercase text-[10px]">Pendidikan:</span>
                                    <span class="font-bold text-gray-900 dark:text-gray-100" x-text="selectedResponse.pendidikan || '-'"></span>
                                </div>
                                <div>
                                    <span class="text-gray-400 block font-bold uppercase text-[10px]">Usia:</span>
                                    <span class="font-bold text-gray-900 dark:text-gray-100" x-text="selectedResponse.usia ? selectedResponse.usia + ' Tahun' : '-'"></span>
                                </div>
                                <div>
                                    <span class="text-gray-400 block font-bold uppercase text-[10px]">Pekerjaan:</span>
                                    <span class="font-bold text-gray-900 dark:text-gray-100" x-text="selectedResponse.pekerjaan || '-'"></span>
                                </div>
                                <div>
                                    <span class="text-gray-400 block font-bold uppercase text-[10px]">Disabilitas:</span>
                                    <span class="font-bold text-gray-900 dark:text-gray-100" x-text="selectedResponse.disabilitas || 'Tidak Ada'"></span>
                                </div>
                                <div>
                                    <span class="text-gray-400 block font-bold uppercase text-[10px]">Kepercayaan Pusat:</span>
                                    <span class="font-black text-indigo-600 dark:text-indigo-400" x-text="selectedResponse.kepercayaan_pusat ? selectedResponse.kepercayaan_pusat + ' / 10' : '-'"></span>
                                </div>
                                <div>
                                    <span class="text-gray-400 block font-bold uppercase text-[10px]">Kepercayaan Daerah:</span>
                                    <span class="font-black text-emerald-600 dark:text-emerald-400" x-text="selectedResponse.kepercayaan_daerah ? selectedResponse.kepercayaan_daerah + ' / 10' : '-'"></span>
                                </div>
                            </div>

                            <!-- Rincian Jawaban Per Pertanyaan -->
                            <div class="space-y-4">
                                <h4 class="text-xs font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-widest">Rincian Jawaban Pertanyaan:</h4>
                                
                                <template x-for="(ans, idx) in selectedResponse.answers" :key="ans.id">
                                    <div class="p-4 bg-gray-50/70 dark:bg-gray-800/40 rounded-2xl border border-gray-100 dark:border-gray-800 space-y-1.5">
                                        <p class="text-xs font-bold text-gray-700 dark:text-gray-300">
                                            <span class="text-indigo-500 font-extrabold" x-text="(idx + 1) + '.'"></span>
                                            <span x-text="ans.question ? ans.question.pertanyaan : 'Pertanyaan Telah Dihapus'"></span>
                                        </p>
                                        <p class="text-sm font-extrabold text-gray-900 dark:text-white pl-4">
                                            <span x-text="ans.nilai"></span>
                                        </p>
                                    </div>
                                </template>
                            </div>

                            <!-- Saran & Masukan -->
                            <template x-if="selectedResponse.saran_masukan">
                                <div class="p-4 bg-indigo-50/50 dark:bg-indigo-950/40 rounded-2xl border border-indigo-100 dark:border-indigo-900/50 text-xs">
                                    <span class="text-xs font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider block">Saran & Masukan Tambahan:</span>
                                    <p class="text-gray-800 dark:text-gray-200 mt-1 italic" x-text="selectedResponse.saran_masukan"></p>
                                </div>
                            </template>

                            <div class="flex justify-end pt-4 border-t border-gray-100 dark:border-gray-800">
                                <button type="button" @click="selectedResponse = null" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl font-bold text-xs shadow-md transition">
                                    Tutup
                                </button>
                            </div>

                        </div>
                    </template>
                </div>
            </template>

            <!-- Modal Options Export Excel -->
            <template x-teleport="body">
                <div x-show="exportModalOpen" x-cloak class="fixed inset-0 z-[9999] overflow-y-auto flex items-center justify-center p-4 sm:p-6" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                    <!-- Full screen backdrop overlay -->
                    <div x-show="exportModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="exportModalOpen = false" class="fixed inset-0 bg-gray-950/70 backdrop-blur-md transition-opacity" aria-hidden="true"></div>

                    <!-- Modal Content Container -->
                    <div x-show="exportModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative bg-white dark:bg-gray-900 rounded-3xl text-left overflow-visible shadow-2xl transform transition-all sm:my-8 sm:max-w-lg sm:w-full border border-gray-100 dark:border-gray-800 z-10">
                        
                        <div class="p-6">
                            <div class="flex justify-between items-center pb-4 border-b border-gray-100 dark:border-gray-800">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 flex items-center justify-center font-bold border border-emerald-100 dark:border-emerald-900">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-base font-extrabold text-gray-900 dark:text-white">Ekspor Data Survei (Excel)</h3>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Pilih target layanan SKM yang ingin di-ekspor</p>
                                    </div>
                                </div>
                                <button type="button" @click="exportModalOpen = false" class="w-9 h-9 rounded-full bg-gray-100 hover:bg-rose-100 text-gray-500 hover:text-rose-600 dark:bg-gray-800 dark:hover:bg-rose-950 dark:text-gray-400 dark:hover:text-rose-400 flex items-center justify-center transition-all shadow-sm group cursor-pointer focus:outline-none" title="Tutup Modal">
                                    <svg class="w-5 h-5 transition-transform group-hover:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>

                            <form method="GET" :action="'<?php echo e(route('survey_admin.responses.export')); ?>'" class="mt-5 space-y-4">
                                
                                <!-- Pilihan Layanan SKM -->
                                <div x-data="{
                                    open: false,
                                    selectedId: exportServiceId,
                                    selectedName: 'Semua Layanan SKM (16 Layanan)',
                                    search: '',
                                    services: [
                                        { id: '', name: 'Semua Layanan SKM (16 Layanan)' },
                                        <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $srv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            { id: '<?php echo e($srv->id); ?>', name: '<?php echo e(addslashes($srv->jenis_layanan)); ?>' },
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    ],
                                    init() {
                                        this.$watch('exportServiceId', val => {
                                            this.selectedId = val;
                                            const match = this.services.find(s => s.id == val);
                                            this.selectedName = match ? match.name : 'Semua Layanan SKM (16 Layanan)';
                                        });
                                        const match = this.services.find(s => s.id == this.selectedId);
                                        if (match) this.selectedName = match.name;
                                    },
                                    get filteredServices() {
                                        if (!this.search) return this.services;
                                        return this.services.filter(s => s.name.toLowerCase().includes(this.search.toLowerCase()));
                                    }
                                }" @click.outside="open = false" :class="open ? 'relative z-[60]' : 'relative z-10'">
                                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-2">Pilih Layanan SKM</label>
                                    <input type="hidden" name="survey_service_id" :value="selectedId">
                                    
                                    <button type="button" @click="open = !open" class="w-full bg-gray-50 dark:bg-gray-950 border border-gray-200 dark:border-gray-800 rounded-xl px-4 py-3 text-sm text-left font-bold text-gray-900 dark:text-gray-100 flex items-center justify-between shadow-sm hover:border-emerald-500 focus:outline-none transition">
                                        <span class="flex items-center gap-2.5 truncate">
                                            <i class="fa-solid text-emerald-500 text-sm" :class="selectedId ? 'fa-building-user' : 'fa-layer-group'"></i>
                                            <span x-text="selectedName" class="truncate"></span>
                                        </span>
                                        <i class="fa-solid fa-chevron-down text-gray-400 text-xs transition-transform" :class="{'rotate-180': open}"></i>
                                    </button>

                                    <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95 -translate-y-2" x-transition:enter-end="opacity-100 scale-100 translate-y-0" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 scale-100 translate-y-0" x-transition:leave-end="opacity-0 scale-95 -translate-y-2" class="absolute left-0 top-full z-[100] mt-2 w-full bg-white dark:bg-gray-900 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-800 p-2 space-y-2 max-h-72 flex flex-col">
                                        <!-- Search Box -->
                                        <div class="relative px-1 pt-1">
                                            <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                                            <input type="text" x-model="search" placeholder="Cari layanan..." class="w-full bg-gray-50 dark:bg-gray-950 border border-gray-200 dark:border-gray-800 rounded-xl pl-9 pr-3 py-2 text-xs text-gray-900 dark:text-gray-100 focus:outline-none focus:border-emerald-500">
                                        </div>

                                        <!-- Options List -->
                                        <div class="overflow-y-auto space-y-1 max-h-56 pr-1 custom-scrollbar">
                                            <template x-for="item in filteredServices" :key="item.id">
                                                <button type="button" @click="selectedId = item.id; selectedName = item.name; exportServiceId = item.id; open = false;" class="w-full text-left px-3 py-2.5 rounded-xl text-xs font-semibold flex items-center justify-between transition" :class="selectedId == item.id ? 'bg-emerald-50 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 font-extrabold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'">
                                                    <span class="flex items-center gap-2.5 truncate">
                                                        <i class="fa-solid text-xs" :class="item.id ? 'fa-building-user text-emerald-500' : 'fa-layer-group text-emerald-600'"></i>
                                                        <span x-text="item.name" class="truncate"></span>
                                                    </span>
                                                    <i class="fa-solid fa-check text-emerald-600 dark:text-emerald-400 text-xs" x-show="selectedId == item.id"></i>
                                                </button>
                                            </template>
                                            <div x-show="filteredServices.length === 0" class="p-3 text-center text-xs text-gray-400">Layanan tidak ditemukan</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Filter Tanggal (Opsional) -->
                                <div class="grid grid-cols-2 gap-3 pt-2">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-1">Dari Tanggal</label>
                                        <input type="date" name="start_date" value="<?php echo e(request('start_date')); ?>" class="w-full bg-gray-50 dark:bg-gray-950 border border-gray-200 dark:border-gray-800 rounded-xl px-3 py-2.5 text-sm text-gray-900 dark:text-gray-100 focus:outline-none focus:border-emerald-500">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-1">Sampai Tanggal</label>
                                        <input type="date" name="end_date" value="<?php echo e(request('end_date')); ?>" class="w-full bg-gray-50 dark:bg-gray-950 border border-gray-200 dark:border-gray-800 rounded-xl px-3 py-2.5 text-sm text-gray-900 dark:text-gray-100 focus:outline-none focus:border-emerald-500">
                                    </div>
                                </div>

                                <div class="pt-5 border-t border-gray-100 dark:border-gray-800 flex justify-end gap-3">
                                    <button type="button" @click="exportModalOpen = false" class="px-4 py-2.5 text-xs font-bold text-gray-600 dark:text-gray-400 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-xl transition">
                                        Batal
                                    </button>
                                    <button type="submit" @click="exportModalOpen = false" class="px-5 py-2.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-500 rounded-xl shadow-lg shadow-emerald-600/30 transition flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                        </svg>
                                        Download Excel (.xlsx)
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </template>

        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH D:\BKPSDM TAMU DAN ADUAN\Data Tamu dan Aduan\resources\views/survey_admin/responses.blade.php ENDPATH**/ ?>