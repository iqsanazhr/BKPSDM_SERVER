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
        Kelola Penyimpanan Media Chat
     <?php $__env->endSlot(); ?>

    <div class="space-y-6">
        
        <!-- Toast Notification -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
            <div class="flex items-center gap-3 rounded-2xl border border-emerald-500/25 bg-emerald-50/50 p-4 text-sm text-emerald-800 dark:bg-emerald-950/20 dark:text-emerald-400 shadow-sm">
                <svg class="h-5 w-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-bold"><?php echo e(session('success')); ?></span>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
            <div class="flex items-center gap-3 rounded-2xl border border-rose-500/25 bg-rose-50/50 p-4 text-sm text-rose-800 dark:bg-rose-950/20 dark:text-rose-400 shadow-sm">
                <svg class="h-5 w-5 text-rose-600 dark:text-rose-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span class="font-bold"><?php echo e(session('error')); ?></span>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Banner Informasi Modul -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1">
                <h3 class="text-lg font-black text-gray-900 dark:text-white flex items-center gap-2">
                    <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    Manajemen Penyimpanan & Pembersihan Media Chat
                </h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Otomatisasi dan kelola penghapusan berkas foto/gambar & video dari room chat pada permohonan konsultasi yang <strong>statusnya sudah SELESAI</strong>.
                </p>
            </div>
            <div class="shrink-0 flex items-center gap-2">
                <span class="px-3.5 py-1.5 rounded-full text-xs font-bold border <?php echo e($autoEnabled ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-400' : 'bg-gray-100 text-gray-600 border-gray-200 dark:bg-gray-800 dark:text-gray-400'); ?>">
                    Status Auto-Clean: <?php echo e($autoEnabled ? 'AKTIF' : 'NON-AKTIF'); ?>

                </span>
            </div>
        </div>

        <!-- Metric Cards Statistics -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            
            <!-- Total Berkas Media -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Media (Selesai)</span>
                    <div class="h-9 w-9 rounded-xl bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
                <div>
                    <h4 class="text-2xl font-black text-gray-900 dark:text-white">
                        <?php echo e(number_format($totalFiles)); ?> <span class="text-xs font-semibold text-gray-400">berkas</span>
                    </h4>
                    <p class="text-xs font-bold text-blue-600 dark:text-blue-400 mt-1">
                        <?php echo e(round($totalBytes / 1048576, 2)); ?> MB Total Ukuran
                    </p>
                </div>
            </div>

            <!-- Berkas Foto / Gambar -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Foto & Gambar</span>
                    <div class="h-9 w-9 rounded-xl bg-indigo-50 dark:bg-indigo-950/50 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
                <div>
                    <h4 class="text-2xl font-black text-gray-900 dark:text-white">
                        <?php echo e(number_format($imageFiles)); ?> <span class="text-xs font-semibold text-gray-400">foto</span>
                    </h4>
                    <p class="text-xs font-bold text-indigo-600 dark:text-indigo-400 mt-1">
                        <?php echo e(round($imageBytes / 1048576, 2)); ?> MB
                    </p>
                </div>
            </div>

            <!-- Berkas Video -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Video Chat</span>
                    <div class="h-9 w-9 rounded-xl bg-purple-50 dark:bg-purple-950/50 text-purple-600 dark:text-purple-400 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
                <div>
                    <h4 class="text-2xl font-black text-gray-900 dark:text-white">
                        <?php echo e(number_format($videoFiles)); ?> <span class="text-xs font-semibold text-gray-400">video</span>
                    </h4>
                    <p class="text-xs font-bold text-purple-600 dark:text-purple-400 mt-1">
                        <?php echo e(round($videoBytes / 1048576, 2)); ?> MB
                    </p>
                </div>
            </div>

            <!-- Berkas Melewati Retensi (Siap Dibersihkan) -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-amber-200 dark:border-amber-900/40 p-5 shadow-sm space-y-3 bg-gradient-to-br from-amber-50/50 to-transparent dark:from-amber-950/10">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-amber-700 dark:text-amber-400 uppercase tracking-wider">Melewati <?php echo e($retentionDays); ?> Hari</span>
                    <div class="h-9 w-9 rounded-xl bg-amber-100 dark:bg-amber-950/80 text-amber-700 dark:text-amber-300 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </div>
                </div>
                <div>
                    <h4 class="text-2xl font-black text-amber-900 dark:text-amber-100">
                        <?php echo e(number_format($cleanableCount)); ?> <span class="text-xs font-semibold text-amber-600">berkas</span>
                    </h4>
                    <p class="text-xs font-bold text-amber-700 dark:text-amber-400 mt-1">
                        ~<?php echo e(round($cleanableBytes / 1048576, 2)); ?> MB Siap Dihemat
                    </p>
                </div>
            </div>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            
            <!-- Left: Pengaturan Auto-Cleanup Form -->
            <div class="lg:col-span-6 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 space-y-5 shadow-sm">
                <div>
                    <h4 class="text-base font-extrabold text-gray-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        </svg>
                        Pengaturan Pembersihan Otomatis (Auto-Clean)
                    </h4>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Sistem akan otomatis menghapus berkas media dari konsultasi yang berstatus <strong>SELESAI</strong> secara periodik.
                    </p>
                </div>

                <form method="POST" action="<?php echo e(route('admin.chat-storage.settings')); ?>" class="space-y-4">
                    <?php echo csrf_field(); ?>

                    <!-- Toggle Enable Auto Clean -->
                    <div class="p-4 bg-gray-50 dark:bg-gray-800/50 rounded-xl border border-gray-200 dark:border-gray-700 flex items-center justify-between">
                        <div>
                            <span class="block text-xs font-bold text-gray-900 dark:text-white">Aktifkan Pembersihan Otomatis</span>
                            <span class="block text-[11px] text-gray-500 dark:text-gray-400">Jalankan tugas jadwal pembersihan otomatis di background</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="chat_cleanup_auto_enabled" value="1" <?php echo e($autoEnabled ? 'checked' : ''); ?> class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:after:border-gray-600 peer-checked:bg-indigo-600"></div>
                        </label>
                    </div>

                    <!-- Retention Days Option -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Periode Retensi Berkas (Batas Umur Tiket Selesai)</label>
                        <select name="chat_cleanup_retention_days" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white px-3.5 py-2.5 font-semibold focus:ring-2 focus:ring-indigo-500">
                            <option value="7" <?php echo e($retentionDays == 7 ? 'selected' : ''); ?>>1 Minggu (7 Hari)</option>
                            <option value="14" <?php echo e($retentionDays == 14 ? 'selected' : ''); ?>>2 Minggu (14 Hari)</option>
                            <option value="30" <?php echo e($retentionDays == 30 ? 'selected' : ''); ?>>1 Bulan (30 Hari - Default)</option>
                            <option value="90" <?php echo e($retentionDays == 90 ? 'selected' : ''); ?>>3 Bulan (90 Hari)</option>
                            <option value="180" <?php echo e($retentionDays == 180 ? 'selected' : ''); ?>>6 Bulan (180 Hari)</option>
                            <option value="365" <?php echo e($retentionDays == 365 ? 'selected' : ''); ?>>1 Tahun (365 Hari)</option>
                        </select>
                    </div>

                    <!-- File Types Option -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Tipe Berkas yang Dibersihkan</label>
                        <select name="chat_cleanup_file_types" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white px-3.5 py-2.5 font-semibold focus:ring-2 focus:ring-indigo-500">
                            <option value="all" <?php echo e($fileTypes == 'all' ? 'selected' : ''); ?>>Semua Berkas Media & Dokumen</option>
                            <option value="image_video" <?php echo e($fileTypes == 'image_video' ? 'selected' : ''); ?>>Hanya Foto / Gambar & Video</option>
                            <option value="video_only" <?php echo e($fileTypes == 'video_only' ? 'selected' : ''); ?>>Hanya Video Chat (Hemat Terbesar)</option>
                        </select>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow-sm transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Pengaturan Auto-Clean
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right: Panel Eksekusi Manual -->
            <div class="lg:col-span-6 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 space-y-5 shadow-sm">
                <div>
                    <h4 class="text-base font-extrabold text-gray-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-rose-600 dark:text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Eksekusi Pembersihan Manual (Purge Now)
                    </h4>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Jalankan pembersihan berkas media secara langsung tanpa menunggu jadwal otomatis.
                    </p>
                </div>

                <form id="purge-form" method="POST" action="<?php echo e(route('admin.chat-storage.clean')); ?>" class="space-y-4" onsubmit="event.preventDefault(); showMacModal({ title: 'Konfirmasi Pembersihan Media', message: 'Apakah Anda yakin ingin menghapus berkas media chatroom yang terpilih? Berkas fisik di storage akan dihapus secara permanen.', type: 'danger', confirmText: 'Ya, Hapus Sekarang', onConfirm: () => document.getElementById('purge-form').submit() });">
                    <?php echo csrf_field(); ?>

                    <div class="space-y-3">
                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Cakupan Pembersihan</label>
                        
                        <label class="flex items-start gap-3 p-3.5 bg-gray-50 dark:bg-gray-800/40 rounded-xl border border-gray-200 dark:border-gray-700 cursor-pointer">
                            <input type="radio" name="scope" value="retention_only" checked class="mt-0.5 text-indigo-600">
                            <div>
                                <span class="block text-xs font-bold text-gray-900 dark:text-white">Sesuai Periode Retensi (Melewati <?php echo e($retentionDays); ?> Hari)</span>
                                <span class="block text-[11px] text-gray-500 dark:text-gray-400">Hanya menghapus berkas pada konsultasi selesai yang di-close sebelum <?php echo e(\Carbon\Carbon::now()->subDays($retentionDays)->format('d M Y')); ?>.</span>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 p-3.5 bg-gray-50 dark:bg-gray-800/40 rounded-xl border border-gray-200 dark:border-gray-700 cursor-pointer">
                            <input type="radio" name="scope" value="all_completed" class="mt-0.5 text-rose-600">
                            <div>
                                <span class="block text-xs font-bold text-rose-600 dark:text-rose-400">Bersihkan SELURUH Konsultasi Selesai (Instan)</span>
                                <span class="block text-[11px] text-gray-500 dark:text-gray-400">Menghapus seluruh berkas media foto/video dari SEMUA permohonan berstatus SELESAI tanpa melihat tanggal.</span>
                            </div>
                        </label>
                    </div>

                    <input type="hidden" name="retention_days" value="<?php echo e($retentionDays); ?>">
                    <input type="hidden" name="file_types" value="<?php echo e($fileTypes); ?>">

                    <div class="pt-2">
                        <button type="submit" class="w-full py-3 bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs rounded-xl shadow-md transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Bersihkan Media Terpilih Sekarang
                        </button>
                    </div>
                </form>

                <div class="p-3.5 bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-900/50 rounded-xl text-xs text-amber-800 dark:text-amber-300 space-y-1">
                    <p class="font-bold flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Catatan Keamanan Data:
                    </p>
                    <p class="text-[11px] leading-relaxed font-medium">
                        Pembersihan ini <strong>hanya menghapus berkas lampiran media (foto/video)</strong>. Seluruh riwayat pesan teks percakapan dan status tiket tetap tersimpan utuh di sistem.
                    </p>
                </div>
            </div>

        </div>

        <!-- Tabel Daftar Permohonan Konsultasi Selesai Terbaru Yang Memiliki Lampiran -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 space-y-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="text-base font-extrabold text-gray-900 dark:text-white">Daftar Konsultasi Selesai Dengan Lampiran Media</h4>
                    <p class="text-xs text-gray-500 dark:text-gray-400">15 Tiket selesai terbaru yang memiliki berkas media aktif</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-600 dark:text-gray-300">
                    <thead class="bg-gray-50 dark:bg-gray-800/60 uppercase font-bold text-[11px] text-gray-400 border-b border-gray-200 dark:border-gray-700">
                        <tr>
                            <th class="px-4 py-3">Kode Tiket</th>
                            <th class="px-4 py-3">Pemohon</th>
                            <th class="px-4 py-3">Bidang</th>
                            <th class="px-4 py-3">Tgl Selesai</th>
                            <th class="px-4 py-3 text-center">Jumlah Lampiran</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800 font-medium">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentTickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/30 transition">
                                <td class="px-4 py-3 font-mono font-bold text-indigo-600 dark:text-indigo-400">
                                    <?php echo e($ticket->kode_tiket); ?>

                                </td>
                                <td class="px-4 py-3">
                                    <span class="font-bold text-gray-900 dark:text-white block"><?php echo e($ticket->nama_pemohon); ?></span>
                                    <span class="text-[10px] text-gray-400 block"><?php echo e($ticket->instansi_pemohon ?? 'ASN Pemkab'); ?></span>
                                </td>
                                <td class="px-4 py-3">
                                    <?php echo e($ticket->bidang ? $ticket->bidang->nama_bidang : '-'); ?>

                                </td>
                                <td class="px-4 py-3 font-mono">
                                    <?php echo e($ticket->closed_at ? $ticket->closed_at->format('d M Y H:i') : ($ticket->updated_at ? $ticket->updated_at->format('d M Y H:i') : '-')); ?>

                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300 text-[11px] font-bold">
                                        <?php echo e($ticket->media_count); ?> file
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="<?php echo e(route('staff.konsultasi.show', $ticket->id)); ?>" target="_blank" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg text-xs font-bold transition inline-flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        Buka Chat
                                    </a>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-400">
                                    Tidak ada data permohonan konsultasi selesai yang memiliki berkas media.
                                </td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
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
<?php /**PATH D:\BKPSDM TAMU DAN ADUAN\Data Tamu dan Aduan\resources\views/admin/chat_storage/index.blade.php ENDPATH**/ ?>