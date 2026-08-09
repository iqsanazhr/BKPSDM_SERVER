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
     <?php $__env->slot('title', null, []); ?> 
        Formulir Registrasi Tamu & Konsultasi Digital
     <?php $__env->endSlot(); ?>

    <div class="w-full relative overflow-x-hidden">
        
        <!-- HERO HEADER -->
        <section class="relative bg-gradient-to-r from-blue-900 via-blue-800 to-indigo-900 min-h-[260px] pt-8 pb-28 px-4 overflow-hidden text-center text-white">
            
            <!-- Background Waves SVG -->
            <div class="absolute inset-0 w-full h-full pointer-events-none opacity-30">
                <svg class="w-full h-full" viewBox="0 0 1440 280" preserveAspectRatio="none" fill="none">
                    <path d="M 0 0 H 1440 V 280 H 1020 C 820 280 580 250 400 190 C 200 130 360 80 180 45 C 90 28 40 14 0 0 Z" fill="#93c5fd"/>
                </svg>
            </div>

            <!-- Content Area Header -->
            <div class="max-w-3xl mx-auto relative z-10 space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs font-bold uppercase tracking-wider text-blue-100">
                    🏛️ Portal Buku Tamu Digital Onsite
                </div>
                <h1 class="text-2xl sm:text-4xl font-black heading-font tracking-tight leading-tight">
                    FORMULIR CHECK-IN TAMU & KONSULTASI
                </h1>
                <p class="text-xs sm:text-sm text-blue-100 leading-relaxed font-normal max-w-xl mx-auto">
                    BKPSDM Kabupaten Banjarnegara — Silakan isi formulir di bawah ini untuk pendaftaran kunjungan, konsultasi kepegawaian, maupun pengaduan di lokasi.
                </p>
            </div>
        </section>

        <!-- MAIN FORM CARD -->
        <section class="pb-16 px-4 max-w-2xl mx-auto relative z-20 -mt-20">
            
            <div class="bg-white rounded-3xl shadow-2xl border border-slate-200/90 p-6 sm:p-10 space-y-8">
                
                <!-- Status Badge Header Card -->
                <div class="flex items-center justify-between pb-5 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900 leading-tight">Registrasi Tamu Onsite</h2>
                            <p class="text-xs text-slate-500 font-medium">Sesi terverifikasi scan QR Code lokasi</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold px-3 py-1 bg-blue-50 text-blue-700 rounded-full border border-blue-200 shrink-0">
                        Waktu Otomatis
                    </span>
                </div>

                <?php if(session('error')): ?>
                    <div class="p-4 bg-red-50 border border-red-200 rounded-2xl text-red-700 text-sm font-semibold flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span><?php echo e(session('error')); ?></span>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('form-tamu.store')); ?>" class="space-y-8" x-data="{
                    jenisTamu: 'asn',
                    jenisKunjungan: 'konsultasi',
                    searchQuery: '',
                    searchResults: [],
                    selectedTamu: null,
                    nipInput: '<?php echo e(old('nip')); ?>',
                    namaInput: '<?php echo e(old('nama')); ?>',
                    opdInput: '<?php echo e(old('instansi_opd')); ?>',
                    hpInput: '<?php echo e(old('no_hp')); ?>',

                    fetchTamu() {
                        if (this.searchQuery.trim().length < 2) {
                            this.searchResults = [];
                            return;
                        }
                        fetch(`/api/tamu/search?q=${encodeURIComponent(this.searchQuery)}`)
                            .then(res => res.json())
                            .then(data => {
                                this.searchResults = data;
                            })
                            .catch(() => {
                                this.searchResults = [];
                            });
                    },

                    selectTamu(tamu) {
                        this.selectedTamu = tamu;
                        this.namaInput = tamu.nama || '';
                        this.nipInput = tamu.nip || '';
                        this.opdInput = tamu.instansi_opd || '';
                        this.hpInput = tamu.no_hp || '';
                        if (tamu.nip && tamu.nip.trim() !== '') {
                            this.jenisTamu = 'asn';
                        } else {
                            this.jenisTamu = 'umum';
                        }
                        this.searchResults = [];
                        this.searchQuery = '';
                    },

                    clearSelection() {
                        this.selectedTamu = null;
                        this.namaInput = '';
                        this.nipInput = '';
                        this.opdInput = '';
                        this.hpInput = '';
                        this.searchQuery = '';
                        this.searchResults = [];
                    }
                }">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="token" value="<?php echo e($token); ?>">
                    <input type="hidden" name="int" value="<?php echo e($interval ?? 300); ?>">

                    <!-- 1. KATEGORI PEMOHON / TAMU -->
                    <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                        <label class="block text-xs font-extrabold text-slate-900 uppercase tracking-wider">
                            1. Kategori Tamu / Pengunjung <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="relative flex flex-col items-center justify-center p-3.5 rounded-xl border-2 cursor-pointer transition-all text-center"
                                   :class="jenisTamu === 'asn' ? 'border-blue-600 bg-blue-50/80 text-blue-900 shadow-sm' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300'">
                                <input type="radio" name="jenis_tamu" value="asn" x-model="jenisTamu" class="sr-only">
                                <svg class="w-6 h-6 mb-1" :class="jenisTamu === 'asn' ? 'text-blue-600' : 'text-slate-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                <span class="font-extrabold text-xs">ASN / Pegawai OPD</span>
                                <span class="text-[10px] opacity-75 mt-0.5">PNS / PPPK Banjarnegara</span>
                            </label>

                            <label class="relative flex flex-col items-center justify-center p-3.5 rounded-xl border-2 cursor-pointer transition-all text-center"
                                   :class="jenisTamu === 'umum' ? 'border-blue-600 bg-blue-50/80 text-blue-900 shadow-sm' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300'">
                                <input type="radio" name="jenis_tamu" value="umum" x-model="jenisTamu" class="sr-only">
                                <svg class="w-6 h-6 mb-1" :class="jenisTamu === 'umum' ? 'text-blue-600' : 'text-slate-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <span class="font-extrabold text-xs">Masyarakat Umum</span>
                                <span class="text-[10px] opacity-75 mt-0.5">Non-ASN / Tamu Luar</span>
                            </label>
                        </div>
                    </div>

                    <!-- 2. IDENTITAS PEMOHON -->
                    <div class="space-y-4">
                        <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                            2. Data Identitas Tamu
                        </h3>

                        <?php if($enableAutofill ?? true): ?>
                        <!-- FITUR PENCARIAN / AUTOFILL DARI DATABASE TAMU TERDAFTAR (HANYA DITAMPILKAN JIKA ASN) -->
                        <div x-show="jenisTamu === 'asn'" x-transition class="p-4 bg-blue-50/70 border border-blue-200/80 rounded-2xl space-y-2 relative" @click.away="searchResults = []">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-extrabold text-blue-900 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                                    </svg>
                                    Cari / Isi Data dari Database Tamu Terdaftar (Opsional)
                                </label>
                                <template x-if="selectedTamu">
                                    <button type="button" @click="clearSelection()" class="text-[11px] font-bold text-red-600 hover:text-red-800 bg-white px-2.5 py-1 rounded-lg border border-red-200 shadow-sm transition cursor-pointer">
                                        ✕ Reset / Tamu Baru
                                    </button>
                                </template>
                            </div>
                            
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                    <svg class="h-4 w-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.637 10.637z" />
                                    </svg>
                                </div>
                                <input type="text" 
                                       x-model="searchQuery" 
                                       @input.debounce.250ms="fetchTamu()" 
                                       placeholder="Ketik Nama, NIP, atau OPD/Instansi..." 
                                       class="w-full text-xs rounded-xl border border-blue-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 pl-10 pr-3.5 py-2.5 bg-white font-medium shadow-xs">
                                
                                <!-- DROPDOWN SUGGESTION BOX (HANYA NAMA, NIP, DAN OPD) -->
                                <div x-show="searchResults.length > 0" 
                                     @click.outside="searchResults = []" 
                                     class="absolute left-0 right-0 top-full mt-1 bg-white border border-slate-200 rounded-2xl shadow-2xl max-h-64 overflow-y-auto z-50 divide-y divide-slate-100">
                                    <template x-for="item in searchResults" :key="item.id">
                                        <button type="button" 
                                                @click="selectTamu(item)" 
                                                class="w-full text-left px-4 py-3 hover:bg-blue-50/80 transition flex items-center justify-between gap-3 group cursor-pointer">
                                            <div class="truncate">
                                                <div class="font-bold text-xs text-slate-900 group-hover:text-blue-700 transition truncate" x-text="item.nama"></div>
                                                <div class="text-[11px] text-slate-500 font-medium truncate mt-0.5" x-text="item.instansi_opd ? item.instansi_opd : 'Masyarakat Umum'"></div>
                                            </div>
                                            <div class="text-right shrink-0">
                                                <span x-show="item.nip" x-text="item.nip" class="font-mono bg-slate-100 text-slate-700 font-semibold px-2 py-0.5 rounded-md text-[10px]"></span>
                                                <span x-show="!item.nip" class="text-[10px] text-slate-400 font-semibold italic">Non-ASN</span>
                                            </div>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            <template x-if="selectedTamu">
                                <div class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-xl px-3 py-1.5 flex items-center justify-between">
                                    <span>✓ Data terisi otomatis dari: <strong x-text="selectedTamu.nama"></strong></span>
                                </div>
                            </template>
                            <template x-if="!selectedTamu">
                                <p class="text-[11px] text-slate-500 font-normal">💡 Ketik Nama/NIP/OPD untuk mengisi data otomatis, atau isi manual di bawah jika belum terdaftar.</p>
                            </template>
                        </div>
                        <?php endif; ?>

                        <!-- NIP (JIKA ASN) -->
                        <div x-show="jenisTamu === 'asn'" class="space-y-1">
                            <label class="block text-xs font-extrabold text-slate-700">NIP (Nomor Induk Pegawai) <span class="text-red-500">*</span></label>
                            <input type="text" name="nip" x-model="nipInput" placeholder="Contoh: 198501012010011002" 
                                   class="w-full text-sm rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 px-4 py-2.5 font-mono">
                            <?php $__errorArgs = ['nip'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-xs font-medium"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- NAMA LENGKAP -->
                        <div class="space-y-1">
                            <label class="block text-xs font-extrabold text-slate-700">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="nama" x-model="namaInput" required placeholder="Nama lengkap beserta gelar" 
                                   class="w-full text-sm rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 px-4 py-2.5">
                            <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-xs font-medium"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- INSTANSI / OPD -->
                        <div class="space-y-1">
                            <label class="block text-xs font-extrabold text-slate-700">Instansi / Unit Kerja / OPD</label>
                            <input type="text" name="instansi_opd" x-model="opdInput" placeholder="Contoh: Disdikpora / BKPSDM / Umum" 
                                   class="w-full text-sm rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 px-4 py-2.5">
                        </div>

                        <!-- NOMOR WHATSAPP -->
                        <div class="space-y-1">
                            <label class="block text-xs font-extrabold text-slate-700">Nomor WhatsApp / HP Active</label>
                            <input type="text" name="no_hp" x-model="hpInput" placeholder="Contoh: 081234567890" 
                                   class="w-full text-sm rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 px-4 py-2.5 font-mono">
                        </div>
                    </div>

                    <!-- 3. PILIH MASALAH & KEPERLUAN -->
                    <div class="space-y-4 pt-4 border-t border-slate-100">
                        <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                            3. Topik Layanan & Keperluan
                        </h3>

                        <?php
                            $masalahOptions = [];
                            foreach($masalahs as $m) {
                                $masalahOptions[] = [
                                    'id' => $m->id,
                                    'label' => $m->nama_kategori,
                                    'badge' => $m->bidang ? $m->bidang->nama_bidang : null
                                ];
                            }
                            $kategoriOptions = [];
                            foreach($kategoris as $k) {
                                $kategoriOptions[] = [
                                    'id' => $k->id,
                                    'label' => $k->nama_kategori
                                ];
                            }
                        ?>

                        <!-- DROPDOWN KELOLA MASALAH (Custom Floating Popover) -->
                        <?php if (isset($component)) { $__componentOriginal762b074f33603703ab6a75e5d872ee83 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal762b074f33603703ab6a75e5d872ee83 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.floating-select','data' => ['name' => 'masalah_id','label' => 'Pilih Topik Layanan / Masalah BKPSDM','placeholder' => '-- Pilih Topik Masalah / Layanan (Opsional) --','options' => $masalahOptions,'selected' => old('masalah_id'),'addLainnya' => true,'lainnyaLabel' => 'Lainnya / Topik Lainnya']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('floating-select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'masalah_id','label' => 'Pilih Topik Layanan / Masalah BKPSDM','placeholder' => '-- Pilih Topik Masalah / Layanan (Opsional) --','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($masalahOptions),'selected' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('masalah_id')),'addLainnya' => true,'lainnyaLabel' => 'Lainnya / Topik Lainnya']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal762b074f33603703ab6a75e5d872ee83)): ?>
<?php $attributes = $__attributesOriginal762b074f33603703ab6a75e5d872ee83; ?>
<?php unset($__attributesOriginal762b074f33603703ab6a75e5d872ee83); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal762b074f33603703ab6a75e5d872ee83)): ?>
<?php $component = $__componentOriginal762b074f33603703ab6a75e5d872ee83; ?>
<?php unset($__componentOriginal762b074f33603703ab6a75e5d872ee83); ?>
<?php endif; ?>
                        <p class="text-[11px] text-slate-500 font-normal">Sistem akan otomatis menentukan Bidang dan Staf penanggung jawab sesuai topik yang dipilih.</p>

                        <!-- JENIS KUNJUNGAN -->
                        <div class="space-y-1">
                            <label class="block text-xs font-extrabold text-slate-700">Jenis Layanan / Kunjungan <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-2 gap-3">
                                <label class="flex items-center gap-2 p-3 rounded-xl border cursor-pointer text-xs font-bold transition-all"
                                       :class="jenisKunjungan === 'konsultasi' ? 'border-blue-600 bg-blue-50 text-blue-900' : 'border-slate-200 text-slate-700'">
                                    <input type="radio" name="jenis_kunjungan" value="konsultasi" x-model="jenisKunjungan" class="text-blue-600">
                                    <span>Konsultasi / Kunjungan Biasa</span>
                                </label>
                                <label class="flex items-center gap-2 p-3 rounded-xl border cursor-pointer text-xs font-bold transition-all"
                                       :class="jenisKunjungan === 'pengaduan' ? 'border-blue-600 bg-blue-50 text-blue-900' : 'border-slate-200 text-slate-700'">
                                    <input type="radio" name="jenis_kunjungan" value="pengaduan" x-model="jenisKunjungan" class="text-blue-600">
                                    <span>Pengaduan Pelayanan</span>
                                </label>
                            </div>
                        </div>

                        <!-- IF PENGADUAN: KATEGORI & ISI -->
                        <div x-show="jenisKunjungan === 'pengaduan'" class="space-y-4 p-5 bg-amber-50/60 border border-amber-200 rounded-2xl">
                            <?php if (isset($component)) { $__componentOriginal762b074f33603703ab6a75e5d872ee83 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal762b074f33603703ab6a75e5d872ee83 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.floating-select','data' => ['name' => 'kategori_id','label' => 'Kategori Pengaduan','placeholder' => '-- Pilih Kategori Pengaduan --','options' => $kategoriOptions,'selected' => old('kategori_id'),'addLainnya' => true,'lainnyaLabel' => 'Lainnya / Kategori Lainnya']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('floating-select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'kategori_id','label' => 'Kategori Pengaduan','placeholder' => '-- Pilih Kategori Pengaduan --','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kategoriOptions),'selected' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('kategori_id')),'addLainnya' => true,'lainnyaLabel' => 'Lainnya / Kategori Lainnya']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal762b074f33603703ab6a75e5d872ee83)): ?>
<?php $attributes = $__attributesOriginal762b074f33603703ab6a75e5d872ee83; ?>
<?php unset($__attributesOriginal762b074f33603703ab6a75e5d872ee83); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal762b074f33603703ab6a75e5d872ee83)): ?>
<?php $component = $__componentOriginal762b074f33603703ab6a75e5d872ee83; ?>
<?php unset($__componentOriginal762b074f33603703ab6a75e5d872ee83); ?>
<?php endif; ?>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-extrabold text-amber-900">Rincian Isi Pengaduan <span class="text-red-500">*</span></label>
                                <textarea name="isi_aduan" rows="4" :required="jenisKunjungan === 'pengaduan'" placeholder="Uraikan detail penjelasan pengaduan Anda secara rinci..." 
                                          class="w-full text-sm rounded-xl border border-amber-300 focus:border-amber-500 px-4 py-2.5 bg-white"><?php echo e(old('isi_aduan')); ?></textarea>
                            </div>
                        </div>

                        <!-- KEPERLUAN (Hanya Tampil jika Jenis Kunjungan Konsultasi) -->
                        <div class="space-y-1.5" x-show="jenisKunjungan !== 'pengaduan'">
                            <label class="block text-xs font-extrabold text-slate-700">Maksud & Keperluan Kunjungan <span class="text-red-500">*</span></label>
                            <textarea name="keperluan" rows="3" :required="jenisKunjungan !== 'pengaduan'" placeholder="Jelaskan maksud dan keperluan kedatangan Anda di BKPSDM..." 
                                      class="w-full text-sm rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 px-4 py-2.5 bg-white"><?php echo e(old('keperluan')); ?></textarea>
                            <?php $__errorArgs = ['keperluan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-xs font-medium"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <!-- SUBMIT BUTTON -->
                    <div class="pt-4 space-y-3">
                        <button type="submit" class="w-full py-4 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-black text-base rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer">
                            <span>Kirim Pendaftaran Tamu (Check-In)</span>
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                        <p class="text-center text-[11px] text-slate-400 font-medium">
                            🔒 Dengan menekan tombol kirim, Anda menyetujui pendaftaran kunjungan resmi di BKPSDM Banjarnegara.
                        </p>
                    </div>

                </form>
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
<?php /**PATH D:\BKPSDM TAMU DAN ADUAN\Form Tamu\resources\views/form_tamu/index.blade.php ENDPATH**/ ?>