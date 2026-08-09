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
        <?php echo e(__('Buku Tamu / Kunjungan Hari Ini')); ?>

     <?php $__env->endSlot(); ?>

    <div class="space-y-8" x-data="{ ...checkoutModal(), ...rescheduleModal(), activeTab: 'today' }">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'Super Admin|Resepsionis')): ?>
        <!-- Ketentuan Kunjungan Mode Card -->
        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-5 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-start gap-3.5">
                    <div class="p-2.5 rounded-xl bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 shrink-0">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0m-9.75 0H12" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h4 class="text-sm font-bold text-gray-950 dark:text-white heading-font">Ketentuan Kunjungan Tamu</h4>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($modeKunjungan ?? 'checkin_checkout') === 'hanya_checkin'): ?>
                                <span class="inline-flex items-center rounded-md bg-emerald-50 dark:bg-emerald-950/40 px-2 py-0.5 text-xs font-bold text-emerald-700 dark:text-emerald-400 ring-1 ring-inset ring-emerald-600/20">🟢 Mode Hanya Check-In Active</span>
                            <?php else: ?>
                                <span class="inline-flex items-center rounded-md bg-indigo-50 dark:bg-indigo-950/40 px-2 py-0.5 text-xs font-bold text-indigo-700 dark:text-indigo-400 ring-1 ring-inset ring-indigo-600/20">🔄 Mode Check-In & Check-Out Active</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($modeKunjungan ?? 'checkin_checkout') === 'hanya_checkin'): ?>
                                Tamu yang check-in akan langsung dianggap <strong>selesai berkunjung</strong> tanpa memerlukan proses check-out manual.
                            <?php else: ?>
                                Tamu melakukan check-in dan wajib di-check-out secara manual oleh resepsionis saat sesi konsultasi berakhir.
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2 self-start md:self-center shrink-0">
                    <form action="<?php echo e(route('kunjungan.toggle-mode')); ?>" method="POST" class="flex items-center gap-2">
                        <?php echo csrf_field(); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($modeKunjungan ?? 'checkin_checkout') === 'hanya_checkin'): ?>
                            <input type="hidden" name="mode" value="checkin_checkout">
                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-4 py-2 text-xs font-bold text-gray-700 dark:text-gray-200 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <svg class="h-4 w-4 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                </svg>
                                Ubah ke Mode Check-In & Check-Out
                            </button>
                        <?php else: ?>
                            <input type="hidden" name="mode" value="hanya_checkin">
                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white shadow-sm hover:bg-emerald-500 transition">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                Ubah ke Mode Hanya Check-In
                            </button>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Tabs Navigation -->
        <div class="flex space-x-1 rounded-xl bg-gray-200/50 dark:bg-gray-800/50 p-1 w-fit">
            <button @click="activeTab = 'today'"
                :class="activeTab === 'today' ? 'bg-white dark:bg-gray-900 shadow text-indigo-600 dark:text-indigo-400' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200'"
                class="rounded-lg px-5 py-2.5 text-xs font-bold transition-all flex items-center gap-2">
                Jadwal Hari Ini 
                <span class="rounded-md bg-gray-100 dark:bg-gray-800 px-2 py-0.5 text-[10px]"><?php echo e($todayAppointments->count()); ?></span>
            </button>
            <button @click="activeTab = 'missed'"
                :class="activeTab === 'missed' ? 'bg-white dark:bg-gray-900 shadow text-rose-600 dark:text-rose-400' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200'"
                class="rounded-lg px-5 py-2.5 text-xs font-bold transition-all flex items-center gap-2">
                Jadwal Terlewat
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($missedAppointments->count() > 0): ?>
                    <span class="rounded-md bg-rose-100 dark:bg-rose-900/30 text-rose-700 dark:text-rose-400 px-2 py-0.5 text-[10px]"><?php echo e($missedAppointments->count()); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </button>
        </div>

        <div x-show="activeTab === 'today'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
        <!-- Active Visits Card -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden flex flex-col">
            <div class="border-b border-gray-100 dark:border-gray-800/80 px-6 py-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gray-50/50 dark:bg-gray-900/50">
                <div>
                    <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font">Daftar Jadwal & Kunjungan Hari Ini</h3>
                    <p class="text-xs text-gray-500 mt-1">Mengelola check-in dan check-out tamu hari ini</p>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'Super Admin|Resepsionis')): ?>
                <div>
                    <a href="<?php echo e(route('kunjungan.checkin')); ?>" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition">
                        <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Buat Konsultasi Tamu atau Aduan Baru
                    </a>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todayAppointments->isEmpty()): ?>
                <div class="py-16 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
                    <p class="mt-4 text-xs font-semibold text-gray-500 dark:text-gray-400">Tidak ada jadwal kunjungan atau aduan untuk hari ini.</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-800/40 border-b border-gray-100 dark:border-gray-800 text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                <th class="px-6 py-3.5 whitespace-nowrap">Tamu & Tiket</th>
                                <th class="px-6 py-3.5 whitespace-nowrap">Instansi / OPD</th>
                                <th class="px-6 py-3.5 whitespace-nowrap">Tujuan Konsultasi</th>
                                <th class="px-6 py-3.5 whitespace-nowrap">Waktu Rencana Temu</th>
                                <th class="px-6 py-3.5 whitespace-nowrap text-center">Status</th>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'Super Admin|Resepsionis')): ?>
                                <th class="px-6 py-3.5 text-right">Aksi</th>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800/60 text-sm text-gray-700 dark:text-gray-300">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $todayAppointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <?php
                                    $activeKunjungan = $appointment->kunjungans->where('status', 'active')->first();
                                    $completedKunjungan = $appointment->kunjungans->where('status', 'completed')->first();
                                    
                                    $statusBadge = '<span class="inline-flex items-center rounded-md bg-gray-50 dark:bg-gray-800 px-2 py-1 text-[11px] font-medium text-gray-600 dark:text-gray-400 ring-1 ring-inset ring-gray-500/10">Belum Datang</span>';
                                    if ($activeKunjungan) {
                                        $statusBadge = '<span class="inline-flex items-center rounded-md bg-emerald-50 dark:bg-emerald-900/30 px-2 py-1 text-[11px] font-medium text-emerald-700 dark:text-emerald-400 ring-1 ring-inset ring-emerald-600/20">Check-In Aktif</span>';
                                    } elseif ($completedKunjungan) {
                                        $statusBadge = '<span class="inline-flex items-center rounded-md bg-indigo-50 dark:bg-indigo-900/30 px-2 py-1 text-[11px] font-medium text-indigo-700 dark:text-indigo-400 ring-1 ring-inset ring-indigo-600/20">Telah Selesai</span>';
                                    }
                                ?>
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/20 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-bold text-gray-950 dark:text-white"><?php echo e($appointment->tamu->nama); ?></div>
                                        <div class="text-[11px] text-gray-500 dark:text-gray-400 mt-0.5 font-mono"><?php echo e($appointment->nomor_tiket ?? '-'); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400 font-medium">
                                        <?php echo e($appointment->tamu->instansi_opd ?? '-'); ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap whitespace-nowrap">
                                        <div class="font-semibold text-indigo-600 dark:text-indigo-400"><?php echo e($appointment->bidangTujuan->nama_bidang ?? '-'); ?></div>
                                        <div class="text-[11px] text-gray-400 dark:text-gray-500 mt-0.5"><?php echo e($appointment->pegawai->nama ?? 'Semua Pegawai'); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400 font-medium">
                                        <?php
                                            $tglDiajukan = \Carbon\Carbon::parse($appointment->waktu_diajukan);
                                            $isPast = $tglDiajukan->copy()->startOfDay()->isBefore(\Carbon\Carbon::today());
                                        ?>
                                        
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPast): ?>
                                            <span class="text-rose-600 dark:text-rose-400 font-bold">
                                                <?php echo e($tglDiajukan->isoFormat('D MMM YYYY')); ?>

                                            </span>
                                            <br>
                                            <span class="text-xs"><?php echo e($tglDiajukan->format('H:i')); ?> WIB</span>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$activeKunjungan): ?>
                                                <span class="inline-flex items-center rounded bg-rose-50 dark:bg-rose-900/30 px-1.5 py-0.5 text-[9px] font-medium text-rose-700 dark:text-rose-400 ring-1 ring-inset ring-rose-600/10 ml-1 uppercase tracking-wider">Tertunda</span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php else: ?>
                                            Hari ini, <?php echo e($tglDiajukan->format('H:i')); ?> WIB
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <?php echo $statusBadge; ?>

                                    </td>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'Super Admin|Resepsionis')): ?>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeKunjungan): ?>
                                                <!-- Tombol Cetak & Check-Out -->
                                                <a href="<?php echo e(route('kunjungan.print', $activeKunjungan)); ?>" target="_blank" class="inline-flex items-center justify-center rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-[11px] font-semibold text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                                    <svg class="h-3.5 w-3.5 mr-1.5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.82l2.6-2.6m0 0a3 3 0 10-4.24-4.24m4.24 4.24L15.64 12m0 0l2.6 2.6m0 0a3 3 0 104.24-4.24m-4.24 4.24l-7.07-7.07m0 0l2.6-2.6m0 0a3 3 0 114.24 4.24m-4.24-4.24l-7.07 7.07m0 0a3 3 0 11-4.24-4.24m0 4.24l2.6-2.6" />
                                                    </svg>
                                                    Cetak
                                                </a>
                                                <button @click="openCheckout('<?php echo e(route('kunjungan.checkout', $activeKunjungan)); ?>', '<?php echo e($appointment->tamu->nama); ?>', '<?php echo e($appointment->bidang_tujuan_id); ?>', '<?php echo e($appointment->pegawai_id); ?>')" class="inline-flex items-center justify-center rounded-lg bg-rose-600 px-3 py-2 text-[11px] font-semibold text-white shadow-sm hover:bg-rose-500 transition">
                                                    <svg class="h-3.5 w-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                                                    </svg>
                                                    Check-Out
                                                </button>
                                            <?php elseif(!$completedKunjungan): ?>
                                                <!-- Tombol Instant Check-In -->
                                                <form action="<?php echo e(route('kunjungan.instant-checkin', $appointment)); ?>" method="POST">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="button" @click="$dispatch('open-confirm', { title: 'Konfirmasi Check-In', message: 'Apakah Anda yakin ingin memproses Check-In dini untuk tamu ini? Tamu akan dianggap hadir dan waktu kedatangan akan tercatat.', confirmText: 'Proses Check-In', type: 'info', formElement: $el.closest('form') })" class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-3 py-2 text-[11px] font-semibold text-white shadow-sm hover:bg-blue-500 transition">
                                                        <svg class="h-3.5 w-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                                                        </svg>
                                                        Check-In Dini
                                                    </button>
                                                </form>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </td>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </tr>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        </div>

        <!-- TAB 2: MISSED -->
        <div x-show="activeTab === 'missed'" x-cloak style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
            <!-- Missed Visits Card -->
            <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden flex flex-col">
                <div class="border-b border-gray-100 dark:border-gray-800/80 px-6 py-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gray-50/50 dark:bg-gray-900/50">
                    <div>
                        <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font">Daftar Jadwal Terlewat</h3>
                        <p class="text-xs text-gray-500 mt-1">Jadwal dari hari-hari sebelumnya yang belum terselesaikan</p>
                    </div>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($missedAppointments->isEmpty()): ?>
                    <div class="py-16 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="mt-4 text-xs font-semibold text-gray-500 dark:text-gray-400">Tidak ada jadwal terlewat. Semua bersih!</p>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-800/40 border-b border-gray-100 dark:border-gray-800 text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    <th class="px-6 py-3.5 whitespace-nowrap">Tamu & Tiket</th>
                                    <th class="px-6 py-3.5 whitespace-nowrap">Instansi / OPD</th>
                                    <th class="px-6 py-3.5 whitespace-nowrap">Tujuan Konsultasi</th>
                                    <th class="px-6 py-3.5 whitespace-nowrap">Waktu Rencana Temu</th>
                                    <th class="px-6 py-3.5 whitespace-nowrap text-center">Status</th>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'Super Admin|Resepsionis')): ?>
                                    <th class="px-6 py-3.5 text-right">Aksi</th>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800/60 text-sm text-gray-700 dark:text-gray-300">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $missedAppointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <?php
                                        $activeKunjungan = $appointment->kunjungans->where('status', 'active')->first();
                                        $completedKunjungan = $appointment->kunjungans->where('status', 'completed')->first();
                                        
                                        $statusBadge = '<span class="inline-flex items-center rounded-md bg-gray-50 dark:bg-gray-800 px-2 py-1 text-[11px] font-medium text-gray-600 dark:text-gray-400 ring-1 ring-inset ring-gray-500/10">Belum Datang</span>';
                                        if ($activeKunjungan) {
                                            $statusBadge = '<span class="inline-flex items-center rounded-md bg-emerald-50 dark:bg-emerald-900/30 px-2 py-1 text-[11px] font-medium text-emerald-700 dark:text-emerald-400 ring-1 ring-inset ring-emerald-600/20">Check-In Aktif</span>';
                                        } elseif ($completedKunjungan) {
                                            $statusBadge = '<span class="inline-flex items-center rounded-md bg-indigo-50 dark:bg-indigo-900/30 px-2 py-1 text-[11px] font-medium text-indigo-700 dark:text-indigo-400 ring-1 ring-inset ring-indigo-600/20">Telah Selesai</span>';
                                        }
                                    ?>
                                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/20 transition">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="font-bold text-gray-950 dark:text-white"><?php echo e($appointment->tamu->nama); ?></div>
                                            <div class="text-[11px] text-gray-500 dark:text-gray-400 mt-0.5 font-mono"><?php echo e($appointment->nomor_tiket ?? '-'); ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400 font-medium">
                                            <?php echo e($appointment->tamu->instansi_opd ?? '-'); ?>

                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap whitespace-nowrap">
                                            <div class="font-semibold text-indigo-600 dark:text-indigo-400"><?php echo e($appointment->bidangTujuan->nama_bidang ?? '-'); ?></div>
                                            <div class="text-[11px] text-gray-400 dark:text-gray-500 mt-0.5"><?php echo e($appointment->pegawai->nama ?? 'Semua Pegawai'); ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400 font-medium">
                                            <?php
                                                $tglDiajukan = \Carbon\Carbon::parse($appointment->waktu_diajukan);
                                            ?>
                                            <span class="text-rose-600 dark:text-rose-400 font-bold"><?php echo e($tglDiajukan->isoFormat('D MMM YYYY')); ?></span><br>
                                            <span class="text-xs"><?php echo e($tglDiajukan->format('H:i')); ?> WIB</span>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$activeKunjungan): ?>
                                                <span class="inline-flex items-center rounded bg-rose-50 dark:bg-rose-900/30 px-1.5 py-0.5 text-[9px] font-medium text-rose-700 dark:text-rose-400 ring-1 ring-inset ring-rose-600/10 ml-1 uppercase tracking-wider">Tertunda</span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center"><?php echo $statusBadge; ?></td>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'Super Admin|Resepsionis')): ?>
                                        <td class="px-6 py-4 whitespace-nowrap text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeKunjungan): ?>
                                                    <a href="<?php echo e(route('kunjungan.print', $activeKunjungan)); ?>" target="_blank" class="inline-flex items-center justify-center rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-[11px] font-semibold text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-800 transition">Cetak</a>
                                                    <button @click="openCheckout('<?php echo e(route('kunjungan.checkout', $activeKunjungan)); ?>', '<?php echo e($appointment->tamu->nama); ?>', '<?php echo e($appointment->bidang_tujuan_id); ?>', '<?php echo e($appointment->pegawai_id); ?>')" class="inline-flex items-center justify-center rounded-lg bg-rose-600 px-3 py-2 text-[11px] font-semibold text-white shadow-sm hover:bg-rose-500 transition">Check-Out</button>
                                                <?php elseif(!$completedKunjungan): ?>
                                                    <button type="button" @click="openReschedule('<?php echo e(route('appointments.reschedule', $appointment)); ?>', '<?php echo e($appointment->tamu->nama); ?>', '<?php echo e($tglDiajukan->format('Y-m-d\TH:i')); ?>')" class="inline-flex items-center justify-center rounded-lg border border-amber-300 dark:border-amber-700 bg-amber-50 dark:bg-amber-900/30 px-3 py-2 text-[11px] font-semibold text-amber-700 dark:text-amber-400 shadow-sm hover:bg-amber-100 dark:hover:bg-amber-900/50 transition">
                                                        <svg class="h-3.5 w-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                                                        Atur Ulang
                                                    </button>
                                                    <form action="<?php echo e(route('kunjungan.instant-checkin', $appointment)); ?>" method="POST" class="inline-block">
                                                        <?php echo csrf_field(); ?>
                                                        <button type="button" @click="$dispatch('open-confirm', { title: 'Konfirmasi Check-In', message: 'Apakah Anda yakin ingin memproses Check-In untuk jadwal yang terlewat ini?', confirmText: 'Proses Check-In', type: 'warning', formElement: $el.closest('form') })" class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-3 py-2 text-[11px] font-semibold text-white shadow-sm hover:bg-blue-500 transition">Check-In</button>
                                                    </form>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </td>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </tr>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Riwayat Kunjungan Hari Ini Card -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden flex flex-col">
            <div class="border-b border-gray-100 dark:border-gray-800/80 px-6 py-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gray-50/50 dark:bg-gray-900/50">
                <div>
                    <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font">Riwayat Kunjungan Selesai Hari Ini</h3>
                    <p class="text-xs text-gray-500 mt-1">Daftar pengunjung yang telah selesai dan di-checkout hari ini</p>
                </div>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($riwayat) && $riwayat->isEmpty()): ?>
                <div class="py-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="mt-4 text-xs font-semibold text-gray-500 dark:text-gray-400">Belum ada tamu yang check-out hari ini.</p>
                </div>
            <?php elseif(isset($riwayat)): ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-800/40 border-b border-gray-100 dark:border-gray-800 text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                <th class="px-6 py-3.5 whitespace-nowrap">Tamu & Tiket</th>
                                <th class="px-6 py-3.5 whitespace-nowrap">Tujuan Konsultasi</th>
                                <th class="px-6 py-3.5 whitespace-nowrap">Waktu Check-In</th>
                                <th class="px-6 py-3.5 whitespace-nowrap">Waktu Check-Out</th>
                                <th class="px-6 py-3.5 whitespace-nowrap text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800/60 text-sm text-gray-700 dark:text-gray-300">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kunjungan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/20 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-bold text-gray-950 dark:text-white"><?php echo e($kunjungan->tamu->nama); ?></div>
                                        <div class="text-[11px] text-gray-500 dark:text-gray-400 mt-0.5 font-mono"><?php echo e($kunjungan->appointment->nomor_tiket ?? '-'); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap whitespace-nowrap">
                                        <div class="font-semibold text-indigo-600 dark:text-indigo-400"><?php echo e($kunjungan->bidangTujuan->nama_bidang ?? '-'); ?></div>
                                        <div class="text-[11px] text-gray-400 dark:text-gray-500 mt-0.5"><?php echo e($kunjungan->pegawai->nama ?? 'Semua Pegawai'); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400 font-medium">
                                        <?php echo e(\Carbon\Carbon::parse($kunjungan->waktu_checkin)->format('H:i')); ?> WIB
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400 font-medium">
                                        <?php echo e(\Carbon\Carbon::parse($kunjungan->waktu_checkout)->format('H:i')); ?> WIB
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="inline-flex items-center rounded-md bg-indigo-50 dark:bg-indigo-900/30 px-2 py-1 text-[11px] font-medium text-indigo-700 dark:text-indigo-400 ring-1 ring-inset ring-indigo-600/20">Selesai</span>
                                    </td>
                                </tr>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- Reschedule Modal -->
        <div x-show="isRescheduleOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-cloak>
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="isRescheduleOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-950/60 backdrop-blur-sm transition-opacity" @click="closeReschedule"></div>
                <div x-show="isRescheduleOpen" x-transition:enter="ease-out duration-300 transform" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200 transform" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md z-50">
                    <form :action="rescheduleActionUrl" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>
                        <div class="border-b border-gray-100 dark:border-gray-800/80 px-6 py-5 bg-gray-50/50 dark:bg-gray-900/50">
                            <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font">Atur Ulang Jadwal</h3>
                            <p class="text-xs text-gray-500 mt-1">Tamu: <span x-text="rescheduleTamuNama" class="font-bold text-indigo-600 dark:text-indigo-400"></span></p>
                        </div>
                        <div class="px-6 py-6 space-y-4">
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Waktu Diajukan Baru <span class="text-rose-500">*</span></label>
                                <input type="text" name="waktu_diajukan" x-model="rescheduleWaktuBaru" required x-init="flatpickr($el, { enableTime: true, time_24hr: true, dateFormat: 'Y-m-d H:i', altInput: true, altFormat: 'l, j F Y H:i', minDate: 'today', defaultDate: $el.value || new Date() })" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm bg-white dark:bg-gray-900">
                            </div>
                            <div class="rounded-lg bg-amber-50 dark:bg-amber-900/30 p-3 flex items-start gap-3">
                                <svg class="h-5 w-5 text-amber-600 dark:text-amber-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                <p class="text-[11px] text-amber-800 dark:text-amber-300">Sistem akan mengirimkan notifikasi WhatsApp kepada tamu mengenai perubahan jadwal ini.</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900/50">
                            <button type="button" @click="closeReschedule" class="inline-flex items-center justify-center rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-xs font-semibold text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-800 transition">Batal</button>
                            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-indigo-500 transition">Simpan Jadwal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Checkout & Follow-up Modal (Filament 5 Slide-in style) -->
        <div x-show="isOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-cloak>
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <!-- Backdrop -->
                <div x-show="isOpen" 
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-gray-950/60 backdrop-blur-sm transition-opacity" 
                     @click="closeCheckout"></div>

                <!-- Modal box -->
                <div x-show="isOpen"
                     x-transition:enter="ease-out duration-300 transform"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200 transform"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="relative transform overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg z-50">
                    
                    <form :action="actionUrl" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="border-b border-gray-100 dark:border-gray-800/80 px-6 py-5 bg-gray-50/50 dark:bg-gray-900/50">
                            <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font">Check-Out Kunjungan</h3>
                            <p class="text-xs text-gray-500 mt-1">Tamu: <span x-text="tamuNama" class="font-bold text-indigo-600 dark:text-indigo-400"></span></p>
                        </div>

                        <div class="px-6 py-6 space-y-6">
                            <!-- Status Pertemuan -->
                            <div class="space-y-2">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Status Akhir Konsultasi</label>
                                <div class="grid grid-cols-2 gap-4">
                                    <label class="relative flex cursor-pointer rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-4 shadow-sm focus:outline-none hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                                        <input type="radio" name="checkout_status" value="selesai" x-model="checkoutStatus" class="mt-0.5 h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500/20">
                                        <div class="ml-3 flex flex-col">
                                            <span class="block text-sm font-bold text-gray-900 dark:text-white">Selesai</span>
                                            <span class="block text-[11px] text-gray-500 mt-1">Konsultasi telah selesai</span>
                                        </div>
                                    </label>

                                    <label class="relative flex cursor-pointer rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-4 shadow-sm focus:outline-none hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                                        <input type="radio" name="checkout_status" value="pertemuan_lanjutan" x-model="checkoutStatus" class="mt-0.5 h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500/20">
                                        <div class="ml-3 flex flex-col">
                                            <span class="block text-sm font-bold text-gray-900 dark:text-white">Temu Lanjutan</span>
                                            <span class="block text-[11px] text-gray-500 mt-1">Butuh pertemuan ke-2</span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Follow up Fields (Conditional) -->
                            <div x-show="checkoutStatus === 'pertemuan_lanjutan'" class="space-y-4 pt-4 border-t border-gray-100 dark:border-gray-800/60" x-transition>
                                <div class="rounded-lg bg-indigo-50/50 dark:bg-indigo-950/20 border border-indigo-100 dark:border-indigo-900 p-3 mb-2">
                                    <p class="text-xs text-indigo-700 dark:text-indigo-400 font-medium">Sistem akan secara otomatis menjadwalkan janji temu berikutnya dan mengirimkan notifikasi ke bidang terkait.</p>
                                </div>

                                <!-- Topik / Masalah Lanjutan -->
                                <div class="space-y-1.5">
                                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Topik Layanan / Masalah Lanjutan <span class="text-rose-500">*</span></label>
                                    <select name="masalah_selanjutnya_id" required class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm">
                                        <option value="">-- Pilih Topik Masalah / Layanan Lanjutan --</option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $masalahs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <option value="<?php echo e($m->id); ?>"><?php echo e($m->nama_kategori); ?> <?php echo e($m->bidang ? '('.$m->bidang->nama_bidang.')' : ''); ?></option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </select>
                                    <p class="text-[11px] text-gray-500 font-normal">💡 Bidang & Staf penanggung jawab akan ditentukan secara otomatis sesuai masalah yang dipilih.</p>
                                </div>

                                <!-- Keperluan Lanjutan -->
                                <div class="space-y-1.5">
                                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Keperluan Lanjutan <span class="text-rose-500">*</span></label>
                                    <textarea name="keperluan_selanjutnya" rows="3" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm">Konsultasi Lanjutan</textarea>
                                </div>

                                <!-- Tanggal Temu Lanjutan -->
                                <div class="space-y-1.5">
                                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Waktu Pertemuan Selanjutnya <span class="text-rose-500">*</span></label>
                                    <input type="text" name="waktu_pertemuan_selanjutnya" x-init="flatpickr($el, { enableTime: true, time_24hr: true, dateFormat: 'Y-m-d H:i', altInput: true, altFormat: 'l, j F Y H:i', minDate: 'today' })" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm bg-white dark:bg-gray-900">
                                </div>
                            </div>
                        </div>

                        <!-- Modal footer -->
                        <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900/50">
                            <button type="button" @click="closeCheckout" class="inline-flex items-center justify-center rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-xs font-semibold text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                Batal
                            </button>
                            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-rose-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-rose-500 transition">
                                Simpan Check-Out
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine.js Modal Script -->
    <script>
        function rescheduleModal() {
            return {
                isRescheduleOpen: false,
                rescheduleActionUrl: '',
                rescheduleTamuNama: '',
                rescheduleWaktuBaru: '',
                
                openReschedule(url, nama, waktuLama) {
                    this.rescheduleActionUrl = url;
                    this.rescheduleTamuNama = nama;
                    this.rescheduleWaktuBaru = waktuLama;
                    this.isRescheduleOpen = true;
                },
                closeReschedule() {
                    this.isRescheduleOpen = false;
                }
            }
        }

        function checkoutModal() {
            return {
                isOpen: false,
                actionUrl: '',
                tamuNama: '',
                checkoutStatus: 'selesai',
                selectedBidang: '',
                pegawais: [],
                
                openCheckout(url, nama, bidangId, pegawaiId) {
                    this.actionUrl = url;
                    this.tamuNama = nama;
                    this.selectedBidang = bidangId;
                    this.isOpen = true;
                    this.fetchPegawais();
                },
                closeCheckout() {
                    this.isOpen = false;
                    this.checkoutStatus = 'selesai';
                },
                fetchPegawais() {
                    if (!this.selectedBidang) {
                        this.pegawais = [];
                        return;
                    }
                    fetch(`/api/bidang/${this.selectedBidang}/pegawai`)
                        .then(res => res.json())
                        .then(data => {
                            this.pegawais = data;
                        });
                }
            }
        }
    </script>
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
<?php /**PATH D:\BKPSDM TAMU DAN ADUAN\Data Tamu dan Aduan\resources\views/kunjungan/index.blade.php ENDPATH**/ ?>