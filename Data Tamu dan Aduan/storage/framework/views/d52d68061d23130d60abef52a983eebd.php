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
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                <?php echo e(__('Workspace Konsultasi Online Staff')); ?>

            </h2>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Filter Status -->
            <div class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-2 overflow-x-auto">
                    <a href="<?php echo e(route('staff.konsultasi.index')); ?>" class="px-4 py-2 rounded-lg text-sm font-medium transition <?php echo e(!request('status') ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300'); ?>">
                        Semua Status
                    </a>
                    <a href="<?php echo e(route('staff.konsultasi.index', ['status' => 'submitted'])); ?>" class="px-4 py-2 rounded-lg text-sm font-medium transition <?php echo e(request('status') == 'submitted' ? 'bg-yellow-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300'); ?>">
                        Permohonan Baru
                    </a>
                    <a href="<?php echo e(route('staff.konsultasi.index', ['status' => 'in_chat'])); ?>" class="px-4 py-2 rounded-lg text-sm font-medium transition <?php echo e(request('status') == 'in_chat' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300'); ?>">
                        Sedang Chat
                    </a>
                    <a href="<?php echo e(route('staff.konsultasi.index', ['status' => 'scheduled_gmeet'])); ?>" class="px-4 py-2 rounded-lg text-sm font-medium transition <?php echo e(request('status') == 'scheduled_gmeet' ? 'bg-sky-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300'); ?>">
                        Jadwal GMeet
                    </a>
                    <a href="<?php echo e(route('staff.konsultasi.index', ['status' => 'scheduled_office'])); ?>" class="px-4 py-2 rounded-lg text-sm font-medium transition <?php echo e(request('status') == 'scheduled_office' ? 'bg-purple-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300'); ?>">
                        Ke Kantor
                    </a>
                    <a href="<?php echo e(route('staff.konsultasi.index', ['status' => 'closed'])); ?>" class="px-4 py-2 rounded-lg text-sm font-medium transition <?php echo e(request('status') == 'closed' ? 'bg-gray-700 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300'); ?>">
                        Selesai
                    </a>
                </div>
            </div>

            <!-- List Card Konsultasi -->
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl overflow-hidden border border-gray-100 dark:border-gray-700">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($konsultasis->isEmpty()): ?>
                    <div class="p-12 text-center text-gray-500">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                        <p class="mt-4 font-semibold text-gray-700 dark:text-gray-300">Belum ada permohonan konsultasi</p>
                        <p class="text-sm text-gray-400 mt-1">Konsultasi dari ASN akan tampil di sini secara real-time.</p>
                    </div>
                <?php else: ?>
                    <div class="divide-y divide-gray-100 dark:divide-gray-700">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $konsultasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="p-6 hover:bg-gray-50/50 dark:hover:bg-gray-700/50 transition flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div class="space-y-2 flex-1">
                                    <div class="flex items-center gap-3">
                                        <span class="font-mono text-xs font-bold text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/40 px-2.5 py-1 rounded-md">
                                            <?php echo e($item->kode_tiket); ?>

                                        </span>
                                        <span class="text-xs font-medium px-2.5 py-1 rounded-full
                                            <?php if($item->status == 'submitted'): ?> bg-yellow-100 text-yellow-800
                                            <?php elseif($item->status == 'in_chat'): ?> bg-blue-100 text-blue-800
                                            <?php elseif($item->status == 'scheduled_gmeet'): ?> bg-sky-100 text-sky-800
                                            <?php elseif($item->status == 'scheduled_office'): ?> bg-purple-100 text-purple-800
                                            <?php else: ?> bg-gray-100 text-gray-700 <?php endif; ?>">
                                            <?php echo e(strtoupper(str_replace('_', ' ', $item->status))); ?>

                                        </span>
                                        <span class="text-xs text-gray-400">
                                            <?php echo e($item->created_at->diffForHumans()); ?>

                                        </span>
                                    </div>
                                    <h3 class="font-bold text-lg text-gray-900 dark:text-white">
                                        <?php echo e($item->judul); ?>

                                    </h3>
                                    <div class="flex flex-wrap items-center gap-4 text-xs text-gray-500">
                                        <div class="flex items-center gap-1">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            <span class="font-medium text-gray-700 dark:text-gray-300"><?php echo e($item->nama_pemohon ?? ($item->asn->name ?? 'ASN')); ?></span>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->nip_pemohon): ?> (NIP: <?php echo e($item->nip_pemohon); ?>) <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                            <span><?php echo e($item->instansi_pemohon ?? 'Instansi Government'); ?></span>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10M7 11h10M7 15h10"/></svg>
                                            <span class="bg-gray-100 dark:bg-gray-700 px-2 py-0.5 rounded"><?php echo e($item->kategori->nama_kategori ?? 'Umum'); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <a href="<?php echo e(route('staff.konsultasi.show', $item->id)); ?>" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm rounded-lg transition shadow-sm">
                                        <span>Buka Chat Room</span>
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </a>
                                </div>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                    <div class="p-4 border-t border-gray-100 dark:border-gray-700">
                        <?php echo e($konsultasis->links()); ?>

                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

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
<?php /**PATH D:\BKPSDM TAMU DAN ADUAN\Data Tamu dan Aduan\resources\views/staff/konsultasi/index.blade.php ENDPATH**/ ?>