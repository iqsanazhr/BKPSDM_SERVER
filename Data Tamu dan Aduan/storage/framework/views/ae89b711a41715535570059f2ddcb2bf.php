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
     <?php $__env->slot('header', null, []); ?> 
        <?php echo e(__('Janji Temu / Appointment')); ?>

     <?php $__env->endSlot(); ?>

    <div class="space-y-6" x-data="appointmentView()">

        <!-- Toggle & Legend -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <!-- View Toggle -->
            <div class="flex p-1 bg-gray-100/80 dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 w-full md:w-auto">
                <button @click="setView('calendar')" :class="viewMode === 'calendar' ? 'bg-white dark:bg-gray-800 text-indigo-600 dark:text-indigo-400 shadow-sm border border-gray-200/50 dark:border-gray-700' : 'text-gray-500 hover:text-gray-900 dark:hover:text-gray-300'" class="flex-1 md:flex-none text-center py-2 px-4 text-xs font-bold rounded-lg transition">
                    <div class="flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Kalender
                    </div>
                </button>
                <button @click="setView('table')" :class="viewMode === 'table' ? 'bg-white dark:bg-gray-800 text-indigo-600 dark:text-indigo-400 shadow-sm border border-gray-200/50 dark:border-gray-700' : 'text-gray-500 hover:text-gray-900 dark:hover:text-gray-300'" class="flex-1 md:flex-none text-center py-2 px-4 text-xs font-bold rounded-lg transition">
                    <div class="flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                        Daftar Tabel
                    </div>
                </button>
            </div>

            <!-- Legend for Calendar -->
            <div x-show="viewMode === 'calendar'" x-cloak class="flex flex-wrap gap-3 text-[10px] font-bold uppercase tracking-wider bg-white dark:bg-gray-900 px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm">
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-amber-500 shadow-inner"></span> Pending</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-emerald-500 shadow-inner"></span> Disetujui</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-blue-500 shadow-inner"></span> Diproses</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-gray-500 shadow-inner"></span> Selesai</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-red-500 shadow-inner"></span> Ditolak</span>
            </div>
        </div>

        <!-- KALENDER VIEW -->
        <div x-show="viewMode === 'calendar'" x-cloak class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden p-4">
            <div id="calendar" class="min-h-[600px] w-full"></div>
        </div>

        <!-- TABEL VIEW -->
        <div x-show="viewMode === 'table'" x-cloak class="space-y-4">
            <!-- Filament 5 Style Tabs Filter -->
            <div class="flex flex-wrap gap-2 p-1 bg-gray-100/80 dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 max-w-lg">
                <a href="<?php echo e(route('appointments.index', ['status' => 'pending'])); ?>" class="flex-1 text-center py-2 px-3 text-xs font-bold rounded-lg transition <?php echo e($status === 'pending' ? 'bg-white dark:bg-gray-800 text-indigo-600 dark:text-indigo-400 shadow-sm border border-gray-200/50 dark:border-gray-700' : 'text-gray-500 hover:text-gray-900 dark:hover:text-gray-300'); ?>">
                    Pending
                    <?php
                        $pendingCount = App\Models\Appointment::where('status', 'pending')->count();
                    ?>
                    <?php if($pendingCount > 0): ?>
                        <span class="ml-1.5 inline-flex items-center rounded-full bg-amber-50 dark:bg-amber-900/30 px-1.5 py-0.5 text-[10px] font-bold text-amber-800 dark:text-amber-400 ring-1 ring-inset ring-amber-600/20"><?php echo e($pendingCount); ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?php echo e(route('appointments.index', ['status' => 'disetujui'])); ?>" class="flex-1 text-center py-2 px-3 text-xs font-bold rounded-lg transition <?php echo e($status === 'disetujui' ? 'bg-white dark:bg-gray-800 text-indigo-600 dark:text-indigo-400 shadow-sm border border-gray-200/50 dark:border-gray-700' : 'text-gray-500 hover:text-gray-900 dark:hover:text-gray-300'); ?>">
                    Disetujui
                </a>
                <a href="<?php echo e(route('appointments.index', ['status' => 'ditolak'])); ?>" class="flex-1 text-center py-2 px-3 text-xs font-bold rounded-lg transition <?php echo e($status === 'ditolak' ? 'bg-white dark:bg-gray-800 text-indigo-600 dark:text-indigo-400 shadow-sm border border-gray-200/50 dark:border-gray-700' : 'text-gray-500 hover:text-gray-900 dark:hover:text-gray-300'); ?>">
                    Ditolak
                </a>
            </div>

            <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">
                <?php if($appointments->isEmpty()): ?>
                    <div class="py-16 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                        <p class="mt-4 text-xs font-semibold text-gray-500 dark:text-gray-400">Tidak ada janji temu dengan status <span class="uppercase font-bold text-indigo-600 dark:text-indigo-400"><?php echo e($status); ?></span>.</p>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-800/40 border-b border-gray-100 dark:border-gray-800 text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    <th class="px-6 py-3.5 whitespace-nowrap">Tamu & NIP/NIK</th>
                                    <th class="px-6 py-3.5 whitespace-nowrap">Nomor Tiket</th>
                                    <th class="px-6 py-3.5 whitespace-nowrap">Instansi / OPD</th>
                                    <th class="px-6 py-3.5 whitespace-nowrap">Bidang & Pegawai Tujuan</th>
                                    <th class="px-6 py-3.5 whitespace-nowrap text-center">Tipe</th>
                                    <th class="px-6 py-3.5 whitespace-nowrap">Waktu Rencana Temu</th>
                                    <th class="px-6 py-3.5 whitespace-nowrap">Keperluan</th>
                                    <th class="px-6 py-3.5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800/60 text-sm text-gray-700 dark:text-gray-300">
                                <?php $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-850/10 transition">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="font-bold text-gray-950 dark:text-white"><?php echo e($appointment->tamu->nama); ?></div>
                                            <div class="text-[11px] text-gray-500 dark:text-gray-400 mt-0.5 font-mono"><?php echo e($appointment->tamu->nip ?? 'Tidak ada NIP/NIK'); ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-gray-200 font-mono text-xs font-bold">
                                            <?php echo e($appointment->nomor_tiket ?? '-'); ?>

                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400 font-medium">
                                            <?php echo e($appointment->tamu->instansi_opd ?? '-'); ?>

                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap whitespace-nowrap">
                                            <div class="font-semibold text-indigo-600 dark:text-indigo-400"><?php echo e($appointment->bidangTujuan->nama_bidang ?? '-'); ?></div>
                                            <div class="text-[11px] text-gray-400 dark:text-gray-500 mt-0.5"><?php echo e($appointment->pegawai->nama ?? 'Semua Pegawai'); ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <?php if($appointment->pengaduan_id): ?>
                                                <span class="inline-flex items-center rounded-md bg-rose-50 dark:bg-rose-900/30 px-2 py-1 text-[11px] font-medium text-rose-700 dark:text-rose-400 ring-1 ring-inset ring-rose-600/20">Aduan</span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center rounded-md bg-blue-50 dark:bg-blue-900/30 px-2 py-1 text-[11px] font-medium text-blue-700 dark:text-blue-400 ring-1 ring-inset ring-blue-600/20">Konsultasi</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400 font-medium">
                                            <?php echo e(\Carbon\Carbon::parse($appointment->waktu_diajukan)->format('d M Y')); ?>

                                            <span class="block text-xs font-mono text-gray-400 mt-0.5"><?php echo e(\Carbon\Carbon::parse($appointment->waktu_diajukan)->format('H:i')); ?> WIB</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400 max-w-xs truncate font-medium">
                                            <?php echo e($appointment->keperluan); ?>

                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                <?php if($appointment->status === 'pending'): ?>
                                                    <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'Super Admin|Admin Bidang')): ?>
                                                    <!-- Approve Button -->
                                                    <form action="<?php echo e(route('appointments.update-status', $appointment)); ?>" method="POST" class="inline">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('PATCH'); ?>
                                                        <input type="hidden" name="status" value="disetujui">
                                                        <button type="button" @click="$dispatch('open-confirm', { title: 'Setujui Janji Temu', message: 'Apakah Anda yakin ingin menyetujui janji temu ini?', confirmText: 'Setujui', type: 'success', formElement: $el.closest('form') })" class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-emerald-500 transition">
                                                            <svg class="h-3.5 w-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                                            </svg>
                                                            Setujui
                                                        </button>
                                                    </form>

                                                    <!-- Reject Button -->
                                                    <form action="<?php echo e(route('appointments.update-status', $appointment)); ?>" method="POST" class="inline">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('PATCH'); ?>
                                                        <input type="hidden" name="status" value="ditolak">
                                                        <button type="button" @click="$dispatch('open-confirm', { title: 'Tolak Janji Temu', message: 'Apakah Anda yakin ingin menolak janji temu ini? Ini akan membatalkan rencana temu dan tidak dapat diurungkan.', confirmText: 'Tolak', type: 'danger', formElement: $el.closest('form') })" class="inline-flex items-center justify-center rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-rose-500 transition">
                                                            <svg class="h-3.5 w-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                            Tolak
                                                        </button>
                                                    </form>
                                                    <?php endif; ?>
                                                <?php endif; ?>

                                                <?php if($appointment->status === 'disetujui'): ?>
                                                    <span class="inline-flex items-center rounded-md bg-emerald-50 dark:bg-emerald-950/30 px-2 py-1 text-xs font-medium text-emerald-700 dark:text-emerald-400 ring-1 ring-inset ring-emerald-600/20">Disetujui</span>
                                                <?php endif; ?>
                                                
                                                <button type="button" @click="selectedEvent = {
                                                    id: <?php echo e($appointment->id); ?>,
                                                    title: '<?php echo e(addslashes($appointment->tamu->nama)); ?> - <?php echo e(addslashes($appointment->bidangTujuan->nama_bidang ?? 'Belum Ditentukan')); ?>',
                                                    tamu: '<?php echo e(addslashes($appointment->tamu->nama)); ?>',
                                                    nip: '<?php echo e(addslashes($appointment->tamu->nip ?? '-')); ?>',
                                                    instansi: '<?php echo e(addslashes($appointment->tamu->instansi_opd ?? '-')); ?>',
                                                    bidang: '<?php echo e(addslashes($appointment->bidangTujuan->nama_bidang ?? 'Menunggu Disposisi')); ?>',
                                                    pegawai: '<?php echo e(addslashes($appointment->pegawai->nama ?? 'Semua Pegawai')); ?>',
                                                    keperluan: '<?php echo e(addslashes(str_replace(array("\r", "\n"), '', $appointment->keperluan))); ?>',
                                                    status: '<?php echo e($appointment->status); ?>',
                                                    waktu: '<?php echo e(\Carbon\Carbon::parse($appointment->waktu_diajukan)->translatedFormat('l, d F Y H:i')); ?> WIB',
                                                    is_pengaduan: <?php echo e($appointment->pengaduan_id ? 'true' : 'false'); ?>

                                                }; isModalOpen = true" class="inline-flex items-center justify-center rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3.5 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                                    <svg class="h-3.5 w-3.5 mr-1 text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                    Detail
                                                </button>

                                                <?php if($appointment->pengaduan_id): ?>
                                                    <a href="<?php echo e(route('pengaduan.show', $appointment->pengaduan_id)); ?>" class="inline-flex items-center justify-center rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3.5 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                                        <svg class="h-3.5 w-3.5 mr-1 text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        </svg>
                                                        Lihat Aduan
                                                    </a>
                                                <?php endif; ?>

                                                <?php if($appointment->status === 'ditolak'): ?>
                                                    <span class="inline-flex items-center rounded-md bg-rose-50 dark:bg-rose-950/30 px-2 py-1 text-xs font-medium text-rose-700 dark:text-rose-400 ring-1 ring-inset ring-rose-600/20">Ditolak</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="border-t border-gray-100 dark:border-gray-800 px-6 py-4 bg-gray-50/30 dark:bg-gray-900/20">
                        <?php echo e($appointments->appends(request()->input())->links()); ?>

                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- EVENT MODAL (CALENDAR CLICK) -->
        <div x-show="isModalOpen" x-cloak class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div x-show="isModalOpen" x-transition.opacity class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"></div>
            
            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div x-show="isModalOpen" 
                         x-transition:enter="ease-out duration-300" 
                         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                         x-transition:leave="ease-in duration-200" 
                         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                         @click.outside="closeModal()"
                         class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-gray-900 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-200 dark:border-gray-800">
                        
                        <!-- Modal Header -->
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800 flex justify-between items-center bg-gray-50/50 dark:bg-gray-800/40">
                            <h3 class="text-base font-bold text-gray-900 dark:text-white heading-font" id="modal-title">
                                Detail Janji Temu
                            </h3>
                            <button @click="closeModal()" type="button" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 focus:outline-none">
                                <span class="sr-only">Close</span>
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                        
                        <!-- Modal Body -->
                        <div class="px-6 py-5 space-y-4 text-sm" x-show="selectedEvent">
                            <div class="grid grid-cols-3 gap-4 border-b border-gray-100 dark:border-gray-800 pb-3">
                                <div class="col-span-1 text-gray-500 dark:text-gray-400 font-medium">Status</div>
                                <div class="col-span-2 font-bold uppercase tracking-wider text-xs"
                                     :class="{
                                        'text-amber-600 dark:text-amber-400': selectedEvent?.status === 'pending',
                                        'text-emerald-600 dark:text-emerald-400': selectedEvent?.status === 'disetujui',
                                        'text-blue-600 dark:text-blue-400': selectedEvent?.status === 'diproses',
                                        'text-gray-600 dark:text-gray-400': selectedEvent?.status === 'selesai',
                                        'text-red-600 dark:text-red-400': selectedEvent?.status === 'ditolak',
                                     }" x-text="selectedEvent?.status"></div>
                            </div>
                            
                            <div class="grid grid-cols-3 gap-4 border-b border-gray-100 dark:border-gray-800 pb-3">
                                <div class="col-span-1 text-gray-500 dark:text-gray-400 font-medium">Tamu</div>
                                <div class="col-span-2">
                                    <div class="font-semibold text-gray-900 dark:text-white" x-text="selectedEvent?.tamu"></div>
                                    <div class="text-xs text-gray-500 font-mono mt-0.5" x-text="selectedEvent?.nip"></div>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-3 gap-4 border-b border-gray-100 dark:border-gray-800 pb-3">
                                <div class="col-span-1 text-gray-500 dark:text-gray-400 font-medium">Instansi</div>
                                <div class="col-span-2 text-gray-900 dark:text-gray-200" x-text="selectedEvent?.instansi"></div>
                            </div>

                            <div class="grid grid-cols-3 gap-4 border-b border-gray-100 dark:border-gray-800 pb-3">
                                <div class="col-span-1 text-gray-500 dark:text-gray-400 font-medium">Bidang</div>
                                <div class="col-span-2 text-indigo-600 dark:text-indigo-400 font-semibold" x-text="selectedEvent?.bidang"></div>
                            </div>
                            
                            <div class="grid grid-cols-3 gap-4 border-b border-gray-100 dark:border-gray-800 pb-3">
                                <div class="col-span-1 text-gray-500 dark:text-gray-400 font-medium">Waktu</div>
                                <div class="col-span-2 text-gray-900 dark:text-gray-200 font-medium" x-text="selectedEvent?.waktu"></div>
                            </div>

                            <div class="grid grid-cols-3 gap-4">
                                <div class="col-span-1 text-gray-500 dark:text-gray-400 font-medium">Keperluan</div>
                                <div class="col-span-2 text-gray-900 dark:text-gray-200" x-text="selectedEvent?.keperluan"></div>
                            </div>
                        </div>

                        <!-- Modal Actions -->
                        <div class="bg-gray-50/50 dark:bg-gray-800/40 px-6 py-4 flex flex-row-reverse gap-3" x-show="selectedEvent">
                            <!-- Tombol Dinamis Berdasarkan Status -->
                            <template x-if="selectedEvent?.status === 'pending'">
                                <div class="flex gap-2">
                                    <form :action="'/appointments/' + selectedEvent.id + '/status'" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <input type="hidden" name="status" value="disetujui">
                                        <button type="button" @click="$dispatch('open-confirm', { title: 'Setujui Janji Temu', message: 'Apakah Anda yakin ingin menyetujui janji temu ini?', confirmText: 'Setujui', type: 'success', formElement: $el.closest('form') })" class="inline-flex w-full justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-500 sm:w-auto">Setujui</button>
                                    </form>
                                    <form :action="'/appointments/' + selectedEvent.id + '/status'" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <input type="hidden" name="status" value="ditolak">
                                        <button type="button" @click="$dispatch('open-confirm', { title: 'Tolak Janji Temu', message: 'Apakah Anda yakin ingin menolak janji temu ini? Ini akan membatalkan rencana temu dan tidak dapat diurungkan.', confirmText: 'Tolak', type: 'danger', formElement: $el.closest('form') })" class="inline-flex w-full justify-center rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-rose-500 sm:w-auto">Tolak</button>
                                    </form>
                                </div>
                            </template>



                            <button @click="closeModal()" type="button" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white dark:bg-gray-800 px-4 py-2 text-sm font-semibold text-gray-900 dark:text-gray-300 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 sm:mt-0 sm:w-auto">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Script FullCalendar -->
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js'></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('appointmentView', () => ({
                viewMode: localStorage.getItem('appointmentViewMode') || 'calendar',
                calendar: null,
                isModalOpen: false,
                selectedEvent: null,

                init() {
                    // Cek di awal apakah start sebagai calendar
                    if (this.viewMode === 'calendar') {
                        this.$nextTick(() => {
                            this.initCalendar();
                        });
                    }
                },
                
                setView(mode) {
                    this.viewMode = mode;
                    localStorage.setItem('appointmentViewMode', mode);
                    
                    if (mode === 'calendar') {
                        this.$nextTick(() => {
                            if (!this.calendar) {
                                this.initCalendar();
                            } else {
                                this.calendar.render();
                            }
                        });
                    }
                },
                
                initCalendar() {
                    let calendarEl = document.getElementById('calendar');
                    if(!calendarEl) return;
                    
                    this.calendar = new FullCalendar.Calendar(calendarEl, {
                        initialView: 'dayGridMonth',
                        themeSystem: 'standard',
                        headerToolbar: {
                            left: 'prev,next',
                            center: 'title',
                            right: 'dayGridMonth,timeGridWeek,timeGridDay'
                        },
                        buttonText: {
                            month: 'Bulan',
                            week: 'Minggu',
                            day: 'Hari'
                        },
                        locale: 'id',
                        events: '/appointments/events',
                        height: 'auto',
                        slotMinTime: '08:00:00',
                        slotMaxTime: '16:00:00',
                        hiddenDays: [0, 6], // Hide Sunday and Saturday
                        allDaySlot: false,
                        slotLabelFormat: {
                            hour: '2-digit',
                            minute: '2-digit',
                            omitZeroMinute: false,
                            meridiem: 'short'
                        },
                        eventDisplay: 'block', // PAKSA agar event dengan jam tetap dirender sebagai block (dengan warna solid) di bulan
                        eventContent: function(arg) {
                            // Cek is_pengaduan dari API jika ada, default false
                            let isPengaduan = arg.event.extendedProps.is_pengaduan;
                            let icon = isPengaduan 
                                ? '<svg class="w-3.5 h-3.5 mr-1 inline-block shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>'
                                : '<svg class="w-3.5 h-3.5 mr-1 inline-block shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>';
                            
                            let timeText = arg.timeText ? `<span class="font-bold opacity-90">${arg.timeText}</span>` : '';
                            
                            return {
                                html: `
                                    <div class="px-1.5 py-0.5 w-full flex flex-col justify-start items-start overflow-hidden leading-tight text-white" title="${arg.event.title} - ${arg.event.extendedProps.keperluan}">
                                        <div class="flex items-center w-full truncate text-[10px]">
                                            ${timeText}
                                        </div>
                                        <div class="font-semibold text-xs mt-0.5 flex items-center w-full truncate">
                                            ${icon}
                                            <span class="truncate">${arg.event.title}</span>
                                        </div>
                                    </div>
                                `
                            };
                        },
                        eventClick: (info) => {
                            this.selectedEvent = {
                                id: info.event.id,
                                title: info.event.title,
                                tamu: info.event.extendedProps.tamu,
                                nip: info.event.extendedProps.nip,
                                instansi: info.event.extendedProps.instansi,
                                bidang: info.event.extendedProps.bidang,
                                pegawai: info.event.extendedProps.pegawai,
                                keperluan: info.event.extendedProps.keperluan,
                                status: info.event.extendedProps.status,
                                waktu: info.event.start.toLocaleString('id-ID', { dateStyle: 'full', timeStyle: 'short' }) + ' WIB',
                                is_pengaduan: info.event.extendedProps.is_pengaduan
                            };
                            this.isModalOpen = true;
                        }
                    });
                    
                    this.calendar.render();
                },
                
                closeModal() {
                    this.isModalOpen = false;
                    setTimeout(() => {
                        this.selectedEvent = null;
                    }, 300);
                }
            }));
        });
    </script>
    <style>
        [x-cloak] { display: none !important; }
        
        /* FullCalendar Custom Theme Overrides to match Filament/Tailwind */
        .fc { 
            --fc-page-bg-color: transparent; 
            --fc-neutral-bg-color: transparent; 
            font-family: inherit;
        }
        
        /* Toolbar Buttons */
        .fc .fc-button-primary {
            background-color: #ffffff;
            color: #374151;
            border-color: #d1d5db;
            text-transform: capitalize;
            font-weight: 600;
            font-size: 0.75rem;
            padding: 0.4rem 0.75rem;
            border-radius: 0.375rem;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }
        .fc .fc-button-primary:hover {
            background-color: #f9fafb;
            color: #111827;
            border-color: #d1d5db;
        }
        .fc .fc-button-primary:not(:disabled):active,
        .fc .fc-button-primary:not(:disabled).fc-button-active {
            background-color: #f3f4f6;
            color: #4f46e5;
            border-color: #d1d5db;
        }
        .fc .fc-button-primary:focus {
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.25);
        }
        
        /* Headers & Grid */
        .fc-theme-standard th {
            padding: 0.5rem 0;
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 700;
            color: #6b7280;
            background-color: #f9fafb;
            border-color: #f3f4f6;
        }
        .fc-theme-standard td, .fc-theme-standard th {
            border-color: #f3f4f6;
        }
        
        /* Events */
        .fc-event {
            border-radius: 6px;
            border: none;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05), inset 0 0 0 1px rgba(255, 255, 255, 0.2);
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            margin: 1px;
        }
        .fc-event:hover {
            opacity: 0.95;
            transform: translateY(-1px) scale(1.01);
            z-index: 10 !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06), inset 0 0 0 1px rgba(255, 255, 255, 0.3);
        }
        
        /* Time Grid specific adjustments */
        .fc-timegrid-event .fc-event-main {
            padding: 2px;
        }
        .fc-v-event .fc-event-main-frame {
            padding-bottom: 2px;
        }
        
        /* Dark Mode Overrides */
        .dark .fc .fc-button-primary {
            background-color: #1f2937;
            color: #d1d5db;
            border-color: #374151;
        }
        .dark .fc .fc-button-primary:hover {
            background-color: #374151;
            color: #ffffff;
            border-color: #4b5563;
        }
        .dark .fc .fc-button-primary:not(:disabled):active,
        .dark .fc .fc-button-primary:not(:disabled).fc-button-active {
            background-color: #374151;
            color: #818cf8;
            border-color: #4b5563;
        }
        .dark .fc-theme-standard th {
            background-color: #111827;
            border-color: #1f2937;
            color: #9ca3af;
        }
        .dark .fc-theme-standard td, .dark .fc-theme-standard th, .dark .fc-theme-standard .fc-scrollgrid {
            border-color: #1f2937;
        }
        .dark .fc-timegrid-slot-label-cushion, .dark .fc-daygrid-day-number {
            color: #9ca3af;
        }
        .dark .fc-col-header-cell-cushion {
            color: #d1d5db;
        }
    </style>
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
<?php /**PATH D:\lokal bkpsdm\Data Tamu dan Aduan\resources\views/appointments/index.blade.php ENDPATH**/ ?>