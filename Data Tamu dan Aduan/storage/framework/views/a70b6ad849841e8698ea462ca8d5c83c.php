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
        <?php echo e(__('Dashboard Overview')); ?>

     <?php $__env->endSlot(); ?>

    <!-- Content Area -->
    <div class="space-y-6">
        <!-- Stats Grid (Filament 5 Style) -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Total Tamu -->
            <div class="relative overflow-hidden rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-6 shadow-sm transition hover:shadow-md">
                <div class="flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total Tamu Terdaftar</span>
                        <div class="rounded-lg bg-indigo-50 dark:bg-indigo-950/30 p-2 text-indigo-600 dark:text-indigo-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.577-2.735M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.109A11.386 11.386 0 0110.089 20M3.112 18.919a9.317 9.317 0 012.625-.372 9.337 9.337 0 014.121.952 4.125 4.125 0 00-7.577-2.735M3.112 18.919v-.003c0-1.113.285-2.16.786-3.07M3.112 18.919v.109A11.386 11.386 0 008.084 20M10.089 20c.618 0 1.22-.053 1.805-.155M8.084 20c-.618 0-1.22-.053-1.805-.155m5.41-.155A11.378 11.378 0 0012 15.75c0-1.32-.224-2.584-.632-3.766m5.257 6.41A11.347 11.347 0 0016 15.75c0-1.28-.213-2.512-.605-3.666m-6.41-1.782c1.76 0 3.187-1.427 3.187-3.188 0-1.76-1.427-3.187-3.187-3.187-1.76 0-3.188 1.427-3.188 3.187 0 1.76 1.427 3.188 3.188 3.188zm8.625 0c1.38 0 2.5-1.12 2.5-2.5s-1.12-2.5-2.5-2.5-2.5 1.12-2.5 2.5 1.12 2.5 2.5 2.5zm-14.75 0c1.38 0 2.5-1.12 2.5-2.5s-1.12-2.5-2.5-2.5-2.5 1.12-2.5 2.5 1.12 2.5 2.5 2.5z" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <span class="text-3xl font-bold tracking-tight text-gray-950 dark:text-white heading-font block">
                            <?php echo e($stats['total_tamu']); ?>

                        </span>
                    </div>
                    <div class="flex items-center gap-1.5 text-xs text-indigo-600 dark:text-indigo-400 font-medium">
                        <span>Database tamu terdaftar</span>
                    </div>
                </div>
            </div>

            <!-- Kunjungan Aktif -->
            <div class="relative overflow-hidden rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-6 shadow-sm transition hover:shadow-md">
                <div class="flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Kunjungan Aktif</span>
                        <div class="rounded-lg bg-emerald-50 dark:bg-emerald-950/30 p-2 text-emerald-600 dark:text-emerald-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <span class="text-3xl font-bold tracking-tight text-gray-950 dark:text-white heading-font block">
                            <?php echo e($stats['kunjungan_aktif']); ?>

                        </span>
                    </div>
                    <div class="flex items-center gap-1.5 text-xs text-emerald-600 dark:text-emerald-400 font-medium">
                        <span class="inline-block h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Tamu sedang berada di kantor</span>
                    </div>
                </div>
            </div>

            <!-- Janji Temu Hari Ini -->
            <div class="relative overflow-hidden rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-6 shadow-sm transition hover:shadow-md">
                <div class="flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Janji Temu Hari Ini</span>
                        <div class="rounded-lg bg-blue-50 dark:bg-blue-950/30 p-2 text-blue-600 dark:text-blue-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008z" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <span class="text-3xl font-bold tracking-tight text-gray-950 dark:text-white heading-font block">
                            <?php echo e($stats['janji_hari_ini']); ?>

                        </span>
                    </div>
                    <div class="flex items-center gap-1.5 text-xs text-blue-600 dark:text-blue-400 font-medium">
                        <span>Pertemuan yang terjadwal</span>
                    </div>
                </div>
            </div>

            <!-- Pengaduan Pending -->
            <div class="relative overflow-hidden rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-6 shadow-sm transition hover:shadow-md">
                <div class="flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aduan Belum Diproses</span>
                        <div class="rounded-lg bg-rose-50 dark:bg-rose-950/30 p-2 text-rose-600 dark:text-rose-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <span class="text-3xl font-bold tracking-tight text-gray-950 dark:text-white heading-font block">
                            <?php echo e($stats['aduan_pending']); ?>

                        </span>
                    </div>
                    <div class="flex items-center gap-1.5 text-xs text-rose-600 dark:text-rose-400 font-medium">
                        <span>Memerlukan respon/disposisi</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Active Visits Section (Filament 5 Card) -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">
            <div class="border-b border-gray-100 dark:border-gray-850/60 px-6 py-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font">Kunjungan Tamu Aktif Hari Ini</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Daftar tamu yang telah disetujui atau dalam proses hari ini</p>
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

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recentActive->isEmpty()): ?>
                <div class="py-16 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <p class="mt-4 text-xs font-semibold text-gray-500 dark:text-gray-400">Tidak ada kunjungan tamu aktif saat ini.</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-800/40 border-b border-gray-100 dark:border-gray-800 text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                <th class="px-6 py-3.5 whitespace-nowrap">Nama Tamu</th>
                                <th class="px-6 py-3.5 whitespace-nowrap">Instansi / OPD</th>
                                <th class="px-6 py-3.5 whitespace-nowrap">Bidang Tujuan</th>
                                <th class="px-6 py-3.5 whitespace-nowrap">Waktu Pertemuan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800/60 text-sm text-gray-700 dark:text-gray-300">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $recentActive; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kunjungan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/20 transition">
                                    <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-950 dark:text-white">
                                        <?php echo e($kunjungan->tamu->nama); ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400 font-medium">
                                        <?php echo e($kunjungan->tamu->instansi_opd ?? '-'); ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        <span class="inline-flex items-center rounded-md bg-gray-50 dark:bg-gray-800 px-2 py-1 text-xs font-medium text-gray-600 dark:text-gray-300 ring-1 ring-inset ring-gray-500/10">
                                            <?php echo e($kunjungan->bidangTujuan->nama_bidang ?? '-'); ?>

                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-400 font-medium">
                                        <?php echo e(\Carbon\Carbon::parse($kunjungan->waktu_diajukan)->format('H:i')); ?> WIB
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kunjungan->status == 'diproses'): ?>
                                            <span class="ml-2 inline-flex items-center rounded-md bg-blue-50 dark:bg-blue-900/30 px-2 py-1 text-[10px] font-medium text-blue-700 dark:text-blue-400 ring-1 ring-inset ring-blue-700/10">Aduan</span>
                                        <?php else: ?>
                                            <span class="ml-2 inline-flex items-center rounded-md bg-emerald-50 dark:bg-emerald-900/30 px-2 py-1 text-[10px] font-medium text-emerald-700 dark:text-emerald-400 ring-1 ring-inset ring-emerald-600/20">Konsultasi</span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </td>
                                </tr>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- Charts Grid (Filament 5 Style) -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <!-- Tren Kunjungan Card -->
            <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-6 shadow-sm flex flex-col">
                <div class="mb-6">
                    <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font">Tren Kunjungan Tamu</h3>
                    <p class="text-xs text-gray-400 mt-1">Statistik frekuensi kunjungan tamu 7 hari terakhir</p>
                </div>
                <div class="relative h-64 w-full flex-grow">
                    <canvas id="kunjunganChart"></canvas>
                </div>
            </div>

            <!-- Kategori Pengaduan Card -->
            <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-6 shadow-sm flex flex-col">
                <div class="mb-6">
                    <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font">Kategori Pengaduan</h3>
                    <p class="text-xs text-gray-400 mt-1">Komposisi sebaran kategori pengaduan yang terdaftar</p>
                </div>
                <div class="relative h-64 w-full flex-grow flex items-center justify-center">
                    <canvas id="kategoriChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- ChartJS Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const isDark = document.documentElement.classList.contains('dark') || 
                           window.matchMedia('(prefers-color-scheme: dark)').matches;
            
            const textColor = isDark ? '#9ca3af' : '#4b5563';
            const gridColor = isDark ? 'rgba(75, 85, 99, 0.15)' : 'rgba(229, 231, 235, 0.7)';

            // 1. Kunjungan Chart
            const ctxKunjungan = document.getElementById('kunjunganChart').getContext('2d');
            
            // Gradient Fill
            const gradient = ctxKunjungan.createLinearGradient(0, 0, 0, 240);
            gradient.addColorStop(0, 'rgba(79, 70, 229, 0.35)');
            gradient.addColorStop(1, 'rgba(79, 70, 229, 0.0)');

            new Chart(ctxKunjungan, {
                type: 'line',
                data: {
                    labels: <?php echo json_encode($kunjunganLabels); ?>,
                    datasets: [{
                        label: 'Kunjungan',
                        data: <?php echo json_encode($kunjunganTrend); ?>,
                        borderColor: '#4f46e5',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        pointBackgroundColor: '#4f46e5',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        fill: true,
                        tension: 0.35
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { 
                                color: textColor,
                                font: { family: 'Inter', size: 11 }
                            }
                        },
                        y: {
                            grid: { color: gridColor },
                            ticks: { 
                                color: textColor,
                                font: { family: 'Inter', size: 11 },
                                stepSize: 1,
                                precision: 0
                            }
                        }
                    }
                }
            });

            // 2. Kategori Chart
            const ctxKategori = document.getElementById('kategoriChart').getContext('2d');
            new Chart(ctxKategori, {
                type: 'doughnut',
                data: {
                    labels: <?php echo json_encode($kategoriLabels); ?>,
                    datasets: [{
                        data: <?php echo json_encode($kategoriData); ?>,
                        backgroundColor: ['#6366f1', '#10b981', '#f59e0b', '#f43f5e', '#8b5cf6', '#ec4899'],
                        borderWidth: isDark ? 2 : 1,
                        borderColor: isDark ? '#111827' : '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { 
                                color: textColor,
                                font: { family: 'Inter', size: 11, weight: '500' },
                                boxWidth: 12,
                                padding: 16
                            }
                        }
                    },
                    cutout: '65%'
                }
            });
        });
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
<?php /**PATH D:\BKPSDM TAMU DAN ADUAN\Data Tamu dan Aduan\resources\views/dashboard.blade.php ENDPATH**/ ?>