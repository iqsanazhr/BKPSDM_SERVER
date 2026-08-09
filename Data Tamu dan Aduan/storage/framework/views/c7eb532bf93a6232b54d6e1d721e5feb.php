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
            <?php echo e(__('Pengaturan Logo & Tema Warna Aplikasi')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12" x-data="logoAndThemeManager(<?php echo e(json_encode($currentTheme)); ?>, <?php echo e(json_encode($themePresets)); ?>)">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Combined Configuration Card -->
            <div class="relative overflow-hidden bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl shadow-2xl sm:rounded-3xl border border-white/40 dark:border-gray-700/50">
                
                <!-- Dynamic Background Glowing Orbs -->
                <div class="absolute top-0 -left-4 w-80 h-80 rounded-full mix-blend-multiply filter blur-3xl opacity-25 animate-pulse transition-all duration-500"
                     :style="`background-color: ${activeHex};`"></div>
                <div class="absolute top-0 -right-4 w-80 h-80 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse transition-all duration-500"
                     :style="`background-color: ${activeHover}; animation-delay: 2s;`"></div>

                <div class="relative p-8 md:p-12">
                    
                    <!-- Header Title Section -->
                    <div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-gray-100 dark:border-gray-800 pb-6">
                        <div>
                            <h3 class="text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white sm:text-4xl heading-font">
                                Branding & <span class="text-transparent bg-clip-text bg-gradient-to-r" :style="`background-image: linear-gradient(to right, ${activeFrom}, ${activeTo});`">Tema Warna</span>
                            </h3>
                            <p class="mt-2 text-base text-gray-500 dark:text-gray-400 font-medium">
                                Kustomisasi identitas visual aplikasi mencakup logo instansi dan skema warna aksen secara real-time.
                            </p>
                        </div>

                        <!-- Reset All Button -->
                        <form action="<?php echo e(route('admin.logo.reset')); ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengembalikan logo dan tema warna ke versi default bawaan?')">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="target" value="all">
                            <button type="submit" class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-rose-600 dark:text-rose-400 bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/20 transition-all shadow-sm">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                Reset Pengaturan Bawaan
                            </button>
                        </form>
                    </div>

                    <!-- Main Form Submit -->
                    <form action="<?php echo e(route('admin.logo.update')); ?>" method="POST" enctype="multipart/form-data" @submit="isSubmitting = true">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="theme_color" :value="selectedTheme">
                        <input type="hidden" name="custom_hex" :value="customHex">

                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                            
                            <!-- Left Column: Form Controls (Logo & Theme Colors) -->
                            <div class="lg:col-span-7 space-y-8">
                                
                                <!-- SECTION 1: LOGO UPLOAD -->
                                <div class="bg-gray-50/50 dark:bg-gray-800/30 rounded-3xl p-6 border border-gray-200/60 dark:border-gray-700/40 space-y-4">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <span class="w-7 h-7 rounded-lg text-white font-bold text-xs flex items-center justify-center shadow-sm" :style="`background-color: ${activeHex}`">1</span>
                                            <h4 class="text-base font-bold text-gray-900 dark:text-white heading-font">
                                                File Logo Aplikasi
                                            </h4>
                                        </div>
                                        <span class="text-xs text-gray-400 font-medium">PNG, JPG, WEBP, SVG</span>
                                    </div>

                                    <!-- Drag & Drop Zone -->
                                    <div 
                                        @dragover.prevent="isDragging = true"
                                        @dragleave.prevent="isDragging = false"
                                        @drop.prevent="handleDrop($event)"
                                        :class="isDragging ? 'border-indigo-500 bg-indigo-500/10' : 'border-gray-300 dark:border-gray-700 bg-white/70 dark:bg-gray-900/50'"
                                        class="relative border-2 border-dashed rounded-2xl p-6 text-center transition-all duration-300 hover:border-indigo-500 group cursor-pointer"
                                        @click="$refs.fileInput.click()">

                                        <input 
                                            type="file" 
                                            name="logo" 
                                            x-ref="fileInput" 
                                            class="hidden" 
                                            accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml" 
                                            @change="previewImage($event)"
                                        >

                                        <div class="flex flex-col items-center justify-center space-y-2">
                                            <div class="w-14 h-14 rounded-2xl border flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-sm"
                                                 :style="`background-color: ${activeLight}; color: ${activeHex}; border-color: ${activeHex}30;`">
                                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-gray-800 dark:text-gray-200">
                                                    Klik untuk memilih logo baru <span class="font-normal text-gray-500">atau drag & drop</span>
                                                </p>
                                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">
                                                    Maksimal 2 MB (Disarankan transparansi PNG 1:1)
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- SECTION 2: THEME COLOR CONFIG -->
                                <div class="bg-gray-50/50 dark:bg-gray-800/30 rounded-3xl p-6 border border-gray-200/60 dark:border-gray-700/40 space-y-5">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <span class="w-7 h-7 rounded-lg text-white font-bold text-xs flex items-center justify-center shadow-sm" :style="`background-color: ${activeHex}`">2</span>
                                            <h4 class="text-base font-bold text-gray-900 dark:text-white heading-font">
                                                Skema Warna Aksen Aplikasi
                                            </h4>
                                        </div>
                                        <span class="text-xs font-semibold text-gray-500 dark:text-gray-400" x-text="`Aktif: ${activeName}`"></span>
                                    </div>

                                    <!-- Swatches Palette Grid -->
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                        <template x-for="(preset, key) in presets" :key="key">
                                            <button 
                                                type="button" 
                                                @click="selectPreset(key)"
                                                :class="selectedTheme === key ? 'ring-2 ring-offset-2 dark:ring-offset-gray-900 border-transparent scale-105 shadow-md' : 'border-gray-200 dark:border-gray-700 opacity-80 hover:opacity-100 hover:scale-102'"
                                                :style="selectedTheme === key ? `ring-color: ${preset.hex}` : ''"
                                                class="relative flex items-center gap-3 p-3 rounded-2xl border bg-white dark:bg-gray-900 transition-all duration-200 text-left group">
                                                
                                                <span class="w-8 h-8 rounded-xl shrink-0 shadow-sm transition-transform group-hover:scale-110"
                                                      :style="`background-image: linear-gradient(to bottom right, ${preset.gradient_from}, ${preset.gradient_to});`"></span>
                                                
                                                <div class="min-w-0 flex-1">
                                                    <p class="text-xs font-bold text-gray-900 dark:text-white truncate" x-text="preset.name.split(' ')[0]"></p>
                                                    <p class="text-[10px] text-gray-400 truncate uppercase font-mono" x-text="preset.hex"></p>
                                                </div>

                                                <template x-if="selectedTheme === key">
                                                    <span class="absolute top-2 right-2 w-2 h-2 rounded-full" :style="`background-color: ${preset.hex}`"></span>
                                                </template>
                                            </button>
                                        </template>

                                        <!-- Custom Color Button Option -->
                                        <button 
                                            type="button" 
                                            @click="selectCustom()"
                                            :class="selectedTheme === 'custom' ? 'ring-2 ring-offset-2 dark:ring-offset-gray-900 border-transparent scale-105 shadow-md' : 'border-gray-200 dark:border-gray-700 opacity-80 hover:opacity-100'"
                                            class="relative flex items-center gap-3 p-3 rounded-2xl border bg-white dark:bg-gray-900 transition-all duration-200 text-left group">
                                            
                                            <div class="w-8 h-8 rounded-xl shrink-0 shadow-sm border border-gray-300 dark:border-gray-700 flex items-center justify-center overflow-hidden relative"
                                                 :style="selectedTheme === 'custom' ? `background-color: ${customHex}` : 'background: conic-gradient(red, yellow, lime, cyan, blue, magenta, red);'">
                                                <input type="color" x-model="customHex" @input="updateCustomLive()" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full">
                                            </div>
                                            
                                            <div class="min-w-0 flex-1">
                                                <p class="text-xs font-bold text-gray-900 dark:text-white truncate">Kustom</p>
                                                <p class="text-[10px] text-gray-400 truncate font-mono uppercase" x-text="customHex"></p>
                                            </div>
                                        </button>
                                    </div>

                                    <!-- Custom Hex Input Field (Shown when custom is picked) -->
                                    <div x-show="selectedTheme === 'custom'" x-transition class="p-4 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 flex items-center gap-4">
                                        <label class="text-xs font-bold text-gray-700 dark:text-gray-300">Pilih Warna Hex Kustom:</label>
                                        <div class="flex items-center gap-2 flex-1">
                                            <input type="color" x-model="customHex" @input="updateCustomLive()" class="w-9 h-9 rounded-xl cursor-pointer border border-gray-300 dark:border-gray-700 p-0.5 bg-transparent">
                                            <input type="text" x-model="customHex" @input="updateCustomLive()" placeholder="#4F46E5" class="w-32 rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-950 px-3 py-1.5 text-xs font-mono font-bold text-gray-900 dark:text-white focus:outline-none uppercase">
                                        </div>
                                    </div>
                                </div>

                                <!-- Form Action Submit Section -->
                                <div class="pt-4 border-t border-gray-200/60 dark:border-gray-800/60 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
                                    <button 
                                        type="submit" 
                                        :disabled="isSubmitting"
                                        class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 text-white font-bold text-sm rounded-2xl shadow-xl transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed hover:scale-[1.02] active:scale-95 shrink-0"
                                        :style="`background-image: linear-gradient(to right, ${activeFrom}, ${activeTo}); box-shadow: 0 10px 25px -5px ${activeHex}50;`">
                                        
                                        <template x-if="isSubmitting">
                                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                        </template>
                                        <template x-if="!isSubmitting">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </template>
                                        <span>Simpan Perubahan</span>
                                    </button>

                                    <div class="flex items-center gap-2 px-1">
                                        <span class="w-2.5 h-2.5 rounded-full shrink-0" :class="hasChanges ? 'bg-amber-500 animate-pulse' : 'bg-emerald-500'"></span>
                                        <span class="text-xs font-semibold" :class="hasChanges ? 'text-amber-600 dark:text-amber-400' : 'text-gray-400 dark:text-gray-500'" x-text="hasChanges ? 'Belum disimpan' : 'Semua tersimpan'"></span>
                                    </div>
                                </div>

                            </div>

                            <!-- Right Column: Interactive Live Preview Card -->
                            <div class="lg:col-span-5 space-y-6">
                                
                                <div class="bg-gray-50/70 dark:bg-gray-800/60 rounded-3xl p-6 border border-gray-100 dark:border-gray-700/50 backdrop-blur-sm shadow-inner space-y-6">
                                    <div class="flex items-center justify-between">
                                        <h4 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest">
                                            Live Preview Tampilan
                                        </h4>
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                                            Real-time
                                        </span>
                                    </div>

                                    <!-- Logo Preview Box -->
                                    <div class="flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-950 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-md relative overflow-hidden group">
                                        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#6b7280_1px,transparent_1px)] [background-size:16px_16px]"></div>

                                        <img 
                                            :src="previewUrl ? previewUrl : '<?php echo e(asset('logo.png')); ?>?v=<?php echo e(time()); ?>'" 
                                            alt="Preview Logo" 
                                            class="h-28 w-auto object-contain relative z-10 transition-all duration-300 group-hover:scale-105"
                                        >

                                        <div class="mt-4 relative z-10 text-center">
                                            <span 
                                                x-text="hasNewImage ? 'Preview Logo Baru' : 'Logo Aktif Saat Ini'"
                                                :style="`background-color: ${activeLight}; color: ${activeHex}; border-color: ${activeHex}30;`"
                                                class="inline-block px-3 py-1 rounded-full text-xs font-bold border">
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Live UI Elements Preview Box -->
                                    <div class="space-y-4 pt-2">
                                        <p class="text-xs font-bold text-gray-700 dark:text-gray-300">Simulasi Komponen UI:</p>
                                        
                                        <!-- Header Gradient Badge Mockup -->
                                        <div class="p-4 rounded-2xl text-white shadow-md transition-all duration-300 flex items-center justify-between"
                                             :style="`background-image: linear-gradient(to right, ${activeFrom}, ${activeTo});`">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center font-bold text-xs">
                                                    BK
                                                </div>
                                                <div>
                                                    <p class="text-xs font-bold leading-none">Header App Gradient</p>
                                                    <p class="text-[10px] text-white/80 mt-0.5 font-medium">Kabupaten Banjarnegara</p>
                                                </div>
                                            </div>
                                            <span class="text-[10px] bg-white/20 px-2 py-0.5 rounded-lg font-bold">Aktif</span>
                                        </div>

                                        <!-- Button & Badge Mockup Grid -->
                                        <div class="grid grid-cols-2 gap-3 text-xs">
                                            <!-- Button Mockup -->
                                            <button type="button" 
                                                    class="px-4 py-2.5 rounded-xl font-bold text-white shadow-sm transition-all text-center"
                                                    :style="`background-color: ${activeHex};`">
                                                Tombol Utama
                                            </button>

                                            <!-- Soft Badge Mockup -->
                                            <div class="px-3 py-2.5 rounded-xl font-bold text-center border flex items-center justify-center"
                                                 :style="`background-color: ${activeLight}; color: ${activeHex}; border-color: ${activeHex}40;`">
                                                Badge Status
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Metadata Details -->
                                    <div class="mt-6 space-y-3 divide-y divide-gray-200 dark:divide-gray-800 text-xs">
                                        <div class="flex justify-between pt-3 text-gray-600 dark:text-gray-400 font-medium">
                                            <span>Ukuran File Logo:</span>
                                            <span class="font-bold text-gray-900 dark:text-white" x-text="newFileSize ? newFileSize : '<?php echo e($logoInfo['size']); ?>'"></span>
                                        </div>
                                        <div class="flex justify-between pt-3 text-gray-600 dark:text-gray-400 font-medium">
                                            <span>Terakhir Logo Diubah:</span>
                                            <span class="font-bold text-gray-900 dark:text-white"><?php echo e($logoInfo['last_modified']); ?></span>
                                        </div>
                                        <div class="flex justify-between pt-3 text-gray-600 dark:text-gray-400 font-medium">
                                            <span>Kode Warna Hex:</span>
                                            <span class="font-bold font-mono uppercase" :style="`color: ${activeHex}`" x-text="activeHex"></span>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
    <script>
        function logoAndThemeManager(currentTheme, presets) {
            return {
                presets: presets,
                selectedTheme: currentTheme.key || 'royal',
                customHex: currentTheme.key === 'custom' ? (currentTheme.hex || '#2b4bab') : '#2b4bab',
                
                activeName: currentTheme.name || 'Royal Blue (Layanan Online Default)',
                activeHex: currentTheme.hex || '#2b4bab',
                activeHover: currentTheme.hover || '#1e3b8a',
                activeLight: currentTheme.light || '#dbeafe',
                activeFrom: currentTheme.gradient_from || '#2b4bab',
                activeTo: currentTheme.gradient_to || '#1e3b8a',

                isDragging: false,
                hasNewImage: false,
                previewUrl: null,
                newFileSize: null,
                isSubmitting: false,
                hasChanges: false,

                init() {
                    this.applyLiveCssVariables();
                },

                selectPreset(key) {
                    this.selectedTheme = key;
                    const preset = this.presets[key];
                    if (preset) {
                        this.activeName = preset.name;
                        this.activeHex = preset.hex;
                        this.activeHover = preset.hover;
                        this.activeLight = preset.light;
                        this.activeFrom = preset.gradient_from;
                        this.activeTo = preset.gradient_to;
                        this.hasChanges = true;
                        this.applyLiveCssVariables();
                    }
                },

                selectCustom() {
                    this.selectedTheme = 'custom';
                    this.updateCustomLive();
                },

                updateCustomLive() {
                    if (!this.customHex.startsWith('#')) {
                        this.customHex = '#' + this.customHex;
                    }
                    if (/^#[a-fA-F0-9]{6}$/.test(this.customHex)) {
                        this.activeName = 'Custom (' + this.customHex.toUpperCase() + ')';
                        this.activeHex = this.customHex;
                        this.activeHover = this.customHex;
                        this.activeLight = this.customHex + '25';
                        this.activeFrom = this.customHex;
                        this.activeTo = this.customHex;
                        this.hasChanges = true;
                        this.applyLiveCssVariables();
                    }
                },

                applyLiveCssVariables() {
                    const root = document.documentElement;
                    root.style.setProperty('--theme-primary', this.activeHex);
                    root.style.setProperty('--theme-hover', this.activeHover);
                    root.style.setProperty('--theme-light', this.activeLight);
                    root.style.setProperty('--theme-gradient-from', this.activeFrom);
                    root.style.setProperty('--theme-gradient-to', this.activeTo);
                },

                previewImage(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.loadFileInfo(file);
                    }
                },

                handleDrop(event) {
                    this.isDragging = false;
                    const file = event.dataTransfer.files[0];
                    if (file && file.type.startsWith('image/')) {
                        this.$refs.fileInput.files = event.dataTransfer.files;
                        this.loadFileInfo(file);
                    }
                },

                loadFileInfo(file) {
                    this.hasNewImage = true;
                    this.hasChanges = true;
                    this.previewUrl = URL.createObjectURL(file);
                    this.newFileSize = (file.size / 1024).toFixed(2) + ' KB';
                }
            };
        }
    </script>
    <?php $__env->stopPush(); ?>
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
<?php /**PATH D:\BKPSDM TAMU DAN ADUAN\Data Tamu dan Aduan\resources\views/admin/logo/index.blade.php ENDPATH**/ ?>