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
        <?php echo e(__('Buat Konsultasi Tamu atau Aduan Baru')); ?>

     <?php $__env->endSlot(); ?>

    <div class="max-w-7xl mx-auto" x-data="checkinForm()">
        <form method="POST" action="<?php echo e(route('kunjungan.store-checkin')); ?>" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <?php echo csrf_field(); ?>

            <!-- Left Column: Data Tamu -->
            <div class="lg:col-span-5 rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm sticky top-6">
                <div class="rounded-t-xl border-b border-gray-100 dark:border-gray-800/80 px-6 py-5 bg-gray-50/50 dark:bg-gray-900/50">
                    <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font" x-text="inputMode === 'terdaftar' ? 'Data Tamu Terdaftar' : (inputMode === 'asn' ? 'Form Data ASN Baru' : 'Form Data Tamu Baru (Umum)')">Data Tamu Terdaftar</h3>
                    <p class="text-xs text-gray-500 mt-1" x-text="inputMode === 'terdaftar' ? 'Wajib menggunakan data tamu yang sudah terdaftar di database' : (inputMode === 'asn' ? 'Isi data ASN baru (NIP, Nama, Instansi/OPD) yang belum terdaftar' : 'Isi data tamu umum / masyarakat baru')">Wajib menggunakan data tamu yang sudah terdaftar di database</p>
                </div>

                <div class="p-6">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedAppointment): ?>
                        <div class="flex items-start gap-3 rounded-lg border border-blue-500/20 bg-blue-50/50 p-4 text-sm text-blue-800 dark:bg-blue-950/20 dark:text-blue-400 mb-6">
                            <svg class="h-5 w-5 text-blue-600 dark:text-blue-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 111.063.852l-.708.283a.75.75 0 00-.475.692v.187a.75.75 0 01-1.5 0v-.188c0-.987.616-1.859 1.54-2.228.026-.011.052-.023.078-.036zM12 15h.008v.008H12V15zM21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <span class="font-bold">Info Janji Temu:</span> Check-in ini mengkonfirmasi janji temu terjadwal atas nama <strong class="underline"><?php echo e($selectedAppointment->tamu->nama); ?></strong>.
                                <input type="hidden" name="appointment_id" value="<?php echo e($selectedAppointment->id); ?>">
                                <input type="hidden" name="tamu_id" value="<?php echo e($selectedAppointment->tamu_id); ?>">
                            </div>
                        </div>

                        <!-- Static Tamu Card -->
                        <div class="rounded-xl border border-indigo-500/20 bg-indigo-50/30 dark:bg-indigo-950/20 p-5">
                            <h4 class="text-xs font-bold text-indigo-700 dark:text-indigo-400 uppercase tracking-wider">Identitas Tamu:</h4>
                            <div class="mt-3 grid grid-cols-1 gap-y-3 text-sm text-gray-600 dark:text-gray-300">
                                <div>
                                    <span class="text-xs text-gray-500 block">Nama Lengkap:</span>
                                    <span class="font-semibold text-gray-900 dark:text-white block mt-0.5"><?php echo e($selectedAppointment->tamu->nama); ?></span>
                                </div>
                                <div>
                                    <span class="text-xs text-gray-500 block">NIP / NIK:</span>
                                    <span class="font-semibold text-gray-900 dark:text-white font-mono block mt-0.5"><?php echo e($selectedAppointment->tamu->nip ?? '-'); ?></span>
                                </div>
                                <div>
                                    <span class="text-xs text-gray-500 block">No. HP:</span>
                                    <span class="font-semibold text-gray-900 dark:text-white block mt-0.5"><?php echo e($selectedAppointment->tamu->no_hp); ?></span>
                                </div>
                                <div>
                                    <span class="text-xs text-gray-500 block">Instansi / OPD:</span>
                                    <span class="font-semibold text-gray-900 dark:text-white block mt-0.5"><?php echo e($selectedAppointment->tamu->instansi_opd ?? '-'); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Mode Selector Tabs (3 Tabs - Royal Blue App Theme) -->
                        <div class="mb-6 grid grid-cols-3 gap-1 p-1.5 bg-gray-100 dark:bg-gray-800 rounded-xl border border-gray-200/80 dark:border-gray-700/80">
                            <button type="button" @click="setMode('terdaftar')" 
                                :class="inputMode === 'terdaftar' ? 'bg-[#2b4bab] dark:bg-indigo-600 text-white shadow-md font-bold' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-200/60 dark:hover:bg-gray-700/60 font-semibold'" 
                                class="py-2 px-1.5 text-[11px] sm:text-xs rounded-lg transition-all duration-200 text-center leading-tight flex items-center justify-center gap-1 border border-transparent">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s-8 1.79-8-4"></path></svg>
                                <span class="truncate">Tamu Terdaftar</span>
                            </button>

                            <button type="button" @click="setMode('asn')" 
                                :class="inputMode === 'asn' ? 'bg-[#2b4bab] dark:bg-indigo-600 text-white shadow-md font-bold' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-200/60 dark:hover:bg-gray-700/60 font-semibold'" 
                                class="py-2 px-1.5 text-[11px] sm:text-xs rounded-lg transition-all duration-200 text-center leading-tight flex items-center justify-center gap-1 border border-transparent">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                <span class="truncate">ASN Baru</span>
                            </button>

                            <button type="button" @click="setMode('umum')" 
                                :class="inputMode === 'umum' ? 'bg-[#2b4bab] dark:bg-indigo-600 text-white shadow-md font-bold' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-200/60 dark:hover:bg-gray-700/60 font-semibold'" 
                                class="py-2 px-1.5 text-[11px] sm:text-xs rounded-lg transition-all duration-200 text-center leading-tight flex items-center justify-center gap-1 border border-transparent">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                <span class="truncate">Tamu Baru</span>
                            </button>
                        </div>
                        <input type="hidden" name="jenis_tamu" :value="inputMode">
                        <input type="hidden" name="tamu_id" :value="tamu_id">

                        <!-- Mode: Terdaftar -->
                        <div x-show="inputMode === 'terdaftar'" class="space-y-4" x-transition>
                            <!-- Search Tamu (Local DB) -->
                            <div class="space-y-1.5" x-show="!tamu_id">
                                <label for="tamu_search" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Cari Database Tamu <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                        <svg class="h-4.5 w-4.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.637 10.637z" />
                                        </svg>
                                    </div>
                                    <input id="tamu_search" type="text" x-model="searchQuery" @input.debounce.300ms="searchTamu" placeholder="Ketik NIP, Nama, atau No. HP..." class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-3 pl-10 text-sm text-gray-900 dark:text-gray-200 placeholder:text-gray-400 focus:border-indigo-500 focus:outline-none transition shadow-sm">
                                    
                                    <!-- Dropdown Suggestion Box -->
                                    <div x-show="searchResults.length > 0" @click.outside="searchResults = []" class="absolute z-20 w-full mt-1 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl shadow-lg max-h-60 overflow-y-auto divide-y divide-gray-100 dark:divide-gray-800" style="display: none;">
                                        <template x-for="tamu in searchResults" :key="tamu.id">
                                            <button type="button" @click="selectTamu(tamu)" class="w-full text-left px-4 py-3 hover:bg-indigo-50/50 dark:hover:bg-indigo-950/20 transition group block">
                                                <div class="flex justify-between items-start gap-2">
                                                    <div class="truncate">
                                                        <div class="font-bold text-sm text-gray-950 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition truncate" x-text="tamu.nama"></div>
                                                        <div class="text-[11px] text-gray-500 mt-0.5 truncate" x-text="(tamu.instansi_opd || 'Masyarakat Umum')"></div>
                                                    </div>
                                                    <div class="text-right shrink-0">
                                                        <div class="font-mono text-[10px] text-gray-600 dark:text-gray-300 font-semibold bg-gray-100 dark:bg-gray-800 px-1.5 py-0.5 rounded inline-block" x-text="tamu.nip || '-'"></div>
                                                        <div class="text-[11px] text-gray-500 mt-1" x-text="tamu.no_hp"></div>
                                                    </div>
                                                </div>
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Isian / Detail Tamu (Untuk Tamu Baru Umum, ASN Baru, atau Terdaftar Terpilih) -->
                        <div x-show="inputMode === 'umum' || inputMode === 'asn' || (inputMode === 'terdaftar' && tamu_id)" class="mt-5 pt-5 border-t border-gray-100 dark:border-gray-800 space-y-4" style="display: none;">
                            
                            <div class="flex justify-between items-center mb-2" x-show="inputMode === 'terdaftar' && tamu_id">
                                <h4 class="text-xs font-bold text-indigo-700 dark:text-indigo-400 uppercase tracking-wider flex items-center gap-1.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Tamu Terpilih</h4>
                                <button type="button" @click="clearTamu()" class="text-[10px] font-bold text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 uppercase tracking-wider bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded">Ganti Tamu</button>
                            </div>

                            <div class="space-y-1.5">
                                <label for="nama" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                    <span x-text="inputMode === 'asn' ? 'Nama Lengkap ASN' : 'Nama Lengkap'">Nama Lengkap</span> <span class="text-rose-500">*</span>
                                </label>
                                <input id="nama" name="nama" type="text" x-model="nama" :required="inputMode !== 'terdaftar'" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm bg-white dark:bg-gray-900" :readonly="inputMode === 'terdaftar' && tamu_id">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->has('nama')): ?>
                                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium"><?php echo e($errors->first('nama')); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="space-y-1.5" x-show="inputMode !== 'umum'">
                                <label for="nip" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                    <span x-text="inputMode === 'asn' ? 'NIP ASN' : 'NIP / NIK'">NIP / NIK</span> <span class="text-rose-500" x-show="inputMode === 'asn'">*</span>
                                </label>
                                <input id="nip" name="nip" type="text" x-model="nip" :required="inputMode === 'asn'" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm font-mono bg-white dark:bg-gray-900" :readonly="inputMode === 'terdaftar' && tamu_id">
                            </div>

                            <div class="space-y-1.5">
                                <label for="no_hp" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">No. WhatsApp <span class="text-rose-500">*</span></label>
                                <input id="no_hp" name="no_hp" type="text" x-model="no_hp" required class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm font-mono bg-white dark:bg-gray-900">
                                <p class="text-[10px] text-gray-500 mt-1">💡 Nomor WhatsApp aktif untuk pengiriman notifikasi janji temu.</p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->has('no_hp')): ?>
                                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium"><?php echo e($errors->first('no_hp')); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="space-y-1.5">
                                <label for="instansi_opd" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                    <span x-text="inputMode === 'asn' ? 'Instansi / OPD / Unit Kerja' : 'Instansi / OPD / Asal'">Instansi / OPD / Asal</span> <span class="text-rose-500" x-show="inputMode !== 'umum'">*</span>
                                </label>
                                <input id="instansi_opd" name="instansi_opd" type="text" x-model="instansi_opd" :required="inputMode !== 'umum'" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm bg-white dark:bg-gray-900">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->has('instansi_opd')): ?>
                                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium"><?php echo e($errors->first('instansi_opd')); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <!-- Right Column: Tujuan & Informasi Kunjungan -->
            <div class="lg:col-span-7 rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm">
                <div class="rounded-t-xl border-b border-gray-100 dark:border-gray-800/80 px-6 py-5 bg-gray-50/50 dark:bg-gray-900/50">
                    <h3 class="text-base font-bold text-gray-950 dark:text-white heading-font">Tujuan & Informasi Kunjungan</h3>
                    <p class="text-xs text-gray-500 mt-1">Lengkapi detail jenis layanan dan tujuan tamu</p>
                </div>
                
                <div class="p-6 space-y-6">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$selectedAppointment): ?>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Jenis Kunjungan -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Jenis Kunjungan <span class="text-rose-500">*</span></label>
                                <select id="jenis_kunjungan" name="jenis_kunjungan" x-model="jenisKunjungan" required class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-sm font-semibold text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition shadow-sm cursor-pointer">
                                    <option value="konsultasi">Konsultasi / Bertamu Biasa</option>
                                    <option value="pengaduan">Pengajuan Aduan</option>
                                </select>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->has('jenis_kunjungan')): ?>
                                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium"><?php echo e($errors->first('jenis_kunjungan')); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <!-- Jadwal / Waktu -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Waktu Pertemuan / Jadwal <span class="text-rose-500">*</span></label>
                                <input type="text" name="waktu_diajukan" x-model="waktuDiajukan" required x-init="flatpickr($el, { enableTime: true, time_24hr: true, dateFormat: 'Y-m-d H:i', altInput: true, altFormat: 'l, j F Y H:i', minDate: 'today', defaultDate: $el.value || new Date() })" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm bg-white dark:bg-gray-900">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->has('waktu_diajukan')): ?>
                                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium"><?php echo e($errors->first('waktu_diajukan')); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <!-- Pilih Masalah / Kategori Layanan (Custom Floating Dropdown Component) -->
                    <div class="space-y-1.5" x-data="{ open: false, selectedId: '<?php echo e(old('masalah_id')); ?>', selectedText: '' }" x-init="
                        <?php $__currentLoopData = $masalahs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            if (selectedId == '<?php echo e($m->id); ?>') selectedText = '<?php echo e(addslashes($m->nama_kategori . ($m->bidang ? ' ('.$m->bidang->nama_bidang.')' : ''))); ?>';
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        if (selectedId == 'lainnya') selectedText = 'Lainnya / Topik Lainnya';
                    ">
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                            Pilih Masalah / Kategori Layanan <span class="text-rose-500">*</span>
                        </label>

                        <input type="hidden" name="masalah_id" :value="selectedId" required>

                        <div class="relative">
                            <!-- Trigger Button -->
                            <button type="button" @click="open = !open" @click.outside="open = false"
                                    class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-3 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                                <span class="text-sm font-semibold truncate"
                                      :class="selectedId ? 'text-gray-900 dark:text-white' : 'text-gray-400'"
                                      x-text="selectedText || '-- Pilih Masalah / Topik Konsultasi --'">
                                </span>
                                <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="open ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Floating Popover Card -->
                            <div x-show="open"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                                 class="absolute z-50 w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 max-h-64 overflow-y-auto space-y-0.5"
                                 style="display: none;">
                                
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $masalahs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $masalah): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <?php
                                        $fullText = $masalah->nama_kategori . ($masalah->bidang ? ' ('.$masalah->bidang->nama_bidang.')' : '');
                                    ?>
                                    <div @click="selectedId = '<?php echo e($masalah->id); ?>'; selectedText = '<?php echo e(addslashes($fullText)); ?>'; open = false;"
                                         class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                        <div class="flex items-center gap-2 truncate">
                                            <span class="truncate"><?php echo e($masalah->nama_kategori); ?></span>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($masalah->bidang): ?>
                                                <span class="px-2 py-0.5 text-[10px] font-mono font-medium rounded-md bg-gray-100 dark:bg-gray-800 text-gray-500 group-hover:bg-indigo-100 group-hover:text-indigo-700 dark:group-hover:bg-indigo-900/50 dark:group-hover:text-indigo-300 transition shrink-0">
                                                    <?php echo e($masalah->bidang->nama_bidang); ?>

                                                </span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                        <svg x-show="selectedId == '<?php echo e($masalah->id); ?>'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                                <!-- Option: Lainnya / Topik Lainnya (Clean Text No Emoji) -->
                                <div @click="selectedId = 'lainnya'; selectedText = 'Lainnya / Topik Lainnya'; open = false;"
                                     class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer border-t border-gray-100 dark:border-gray-800 mt-1 pt-2">
                                    <span class="truncate">Lainnya / Topik Lainnya</span>
                                    <svg x-show="selectedId == 'lainnya'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->has('masalah_id')): ?>
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium"><?php echo e($errors->first('masalah_id')); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Keperluan (Hanya Tampil jika Jenis Kunjungan Konsultasi) -->
                    <div class="space-y-1.5" x-show="jenisKunjungan !== 'pengaduan'">
                        <label for="keperluan" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Maksud & Keperluan Kunjungan <span class="text-rose-500">*</span></label>
                        <textarea id="keperluan" name="keperluan" rows="3" :required="jenisKunjungan !== 'pengaduan'" class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-4 py-2.5 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm"><?php echo e(old('keperluan', $selectedAppointment->keperluan ?? '')); ?></textarea>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->has('keperluan')): ?>
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium"><?php echo e($errors->first('keperluan')); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Pengaduan Extra Fields -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$selectedAppointment): ?>
                        <div x-show="jenisKunjungan === 'pengaduan'" class="pt-2" x-transition style="display: none;">
                            <div class="p-6 rounded-2xl border border-rose-200 dark:border-rose-900/50 bg-rose-50/40 dark:bg-rose-950/20 shadow-xs space-y-6">
                                <h4 class="text-xs font-bold text-rose-700 dark:text-rose-400 uppercase tracking-wider pb-3 border-b border-rose-200/60 dark:border-rose-900/40 flex items-center gap-2.5">
                                    <svg class="w-5 h-5 shrink-0 text-rose-600 dark:text-rose-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    <span>Detail Aduan Masyarakat</span>
                                </h4>
                                
                                <!-- Kategori Aduan (Custom Floating Dropdown Component) -->
                                <div class="space-y-2" x-data="{ open: false, selectedId: '<?php echo e(old('kategori_id')); ?>', selectedText: '' }" x-init="
                                    <?php $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        if (selectedId == '<?php echo e($k->id); ?>') selectedText = '<?php echo e(addslashes($k->nama_kategori)); ?>';
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    if (selectedId == 'lainnya') selectedText = 'Lainnya / Kategori Lainnya';
                                ">
                                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                        Kategori Aduan <span class="text-rose-500">*</span>
                                    </label>

                                    <input type="hidden" name="kategori_id" :value="selectedId" :required="jenisKunjungan === 'pengaduan'">

                                    <div class="relative">
                                        <!-- Trigger Button -->
                                        <button type="button" @click="open = !open" @click.outside="open = false"
                                                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-3 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                                            <span class="text-sm font-semibold truncate"
                                                  :class="selectedId ? 'text-gray-900 dark:text-white' : 'text-gray-400'"
                                                  x-text="selectedText || '-- Pilih Kategori --'">
                                            </span>
                                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="open ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>

                                        <!-- Floating Popover Card -->
                                        <div x-show="open"
                                             x-transition:enter="transition ease-out duration-200"
                                             x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                             x-transition:leave="transition ease-in duration-150"
                                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                             x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                                             class="absolute z-50 w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 max-h-64 overflow-y-auto space-y-0.5"
                                             style="display: none;">
                                            
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <div @click="selectedId = '<?php echo e($kategori->id); ?>'; selectedText = '<?php echo e(addslashes($kategori->nama_kategori)); ?>'; open = false;"
                                                     class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer">
                                                    <span class="truncate"><?php echo e($kategori->nama_kategori); ?></span>
                                                    <svg x-show="selectedId == '<?php echo e($kategori->id); ?>'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                                            <!-- Option: Lainnya / Kategori Lainnya (Clean Text No Emoji) -->
                                            <div @click="selectedId = 'lainnya'; selectedText = 'Lainnya / Kategori Lainnya'; open = false;"
                                                 class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer border-t border-gray-100 dark:border-gray-800 mt-1 pt-2">
                                                <span class="truncate">Lainnya / Kategori Lainnya</span>
                                                <svg x-show="selectedId == 'lainnya'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->has('kategori_id')): ?>
                                        <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium"><?php echo e($errors->first('kategori_id')); ?></p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>

                                <!-- Isi Aduan -->
                                <div class="space-y-2 pt-1">
                                    <label for="isi_aduan" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Penjelasan / Isi Aduan <span class="text-rose-500">*</span></label>
                                    <textarea id="isi_aduan" name="isi_aduan" rows="5" :required="jenisKunjungan === 'pengaduan'" placeholder="Tuliskan detail penjelasan aduan Anda..." class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-4 py-3 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none transition shadow-sm"><?php echo e(old('isi_aduan')); ?></textarea>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->has('isi_aduan')): ?>
                                        <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium"><?php echo e($errors->first('isi_aduan')); ?></p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    
                    <div class="pt-6 mt-6 border-t border-gray-100 dark:border-gray-800 flex justify-end gap-3">
                        <a href="<?php echo e(route('kunjungan.index')); ?>" class="inline-flex items-center justify-center rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-2.5 text-xs font-semibold text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                            Batal
                        </a>
                        <button type="submit" :disabled="inputMode === 'terdaftar' && !tamu_id && !'<?php echo e($selectedAppointment ? true : ''); ?>'" :class="(inputMode === 'terdaftar' && !tamu_id && !'<?php echo e($selectedAppointment ? true : ''); ?>') ? 'opacity-50 cursor-not-allowed' : 'hover:opacity-90'" class="inline-flex items-center justify-center rounded-lg bg-[#2b4bab] dark:bg-indigo-600 px-5 py-2.5 text-xs font-bold text-white shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition">
                            Simpan Registrasi
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Alpine.js Page Script -->
    <script>
        function checkinForm() {
            return {
                inputMode: 'terdaftar',
                searchQuery: '',
                searchResults: [],
                
                // Form Data
                tamu_id: '<?php echo e(old('tamu_id')); ?>',
                nama: '<?php echo e(old('nama')); ?>',
                nip: '<?php echo e(old('nip')); ?>',
                no_hp: '<?php echo e(old('no_hp')); ?>',
                instansi_opd: '<?php echo e(old('instansi_opd')); ?>',

                selectedBidang: '<?php echo e($selectedAppointment->bidang_tujuan_id ?? old('bidang_tujuan_id', '')); ?>',
                pegawais: [],
                
                // Unified form state
                jenisKunjungan: 'konsultasi',
                waktuDiajukan: '',

                init() {
                    // Set current time for waktu_diajukan (strip seconds and milliseconds)
                    const now = new Date();
                    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
                    this.waktuDiajukan = now.toISOString().slice(0, 16);
                    
                    if (this.selectedBidang) {
                        this.fetchPegawais();
                    }
                },

                setMode(mode) {
                    this.inputMode = mode;
                    this.clearTamu();
                },

                searchTamu() {
                    if (this.searchQuery.length < 2) {
                        this.searchResults = [];
                        return;
                    }
                    fetch(`/api/tamu/search?q=${this.searchQuery}`)
                        .then(res => res.json())
                        .then(data => {
                            this.searchResults = data;
                        });
                },

                selectTamu(tamu) {
                    this.tamu_id = tamu.id;
                    this.nama = tamu.nama;
                    this.nip = tamu.nip;
                    this.no_hp = tamu.no_hp;
                    this.instansi_opd = tamu.instansi_opd || '';
                    this.searchResults = [];
                    this.searchQuery = '';
                },

                clearTamu() {
                    this.tamu_id = '';
                    this.nama = '';
                    this.nip = '';
                    this.no_hp = '';
                    this.instansi_opd = '';
                    this.searchQuery = '';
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
<?php /**PATH D:\BKPSDM TAMU DAN ADUAN\Data Tamu dan Aduan\resources\views/kunjungan/checkin.blade.php ENDPATH**/ ?>