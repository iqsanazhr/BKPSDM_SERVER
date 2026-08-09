<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'name',
    'id' => null,
    'label' => null,
    'placeholder' => '-- Pilih Option --',
    'options' => [],
    'selected' => null,
    'required' => false,
    'addLainnya' => false,
    'lainnyaLabel' => 'Lainnya / Topik Lainnya'
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'name',
    'id' => null,
    'label' => null,
    'placeholder' => '-- Pilih Option --',
    'options' => [],
    'selected' => null,
    'required' => false,
    'addLainnya' => false,
    'lainnyaLabel' => 'Lainnya / Topik Lainnya'
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $id = $id ?? $name;
    $selectedVal = old($name, $selected);
    $selectedText = '';
    
    foreach ($options as $opt) {
        $optVal = is_array($opt) ? ($opt['id'] ?? '') : $opt;
        if ((string)$optVal === (string)$selectedVal) {
            $selectedText = is_array($opt) ? ($opt['label'] ?? '') : $opt;
            break;
        }
    }
    if ($selectedVal === 'lainnya') {
        $selectedText = $lainnyaLabel;
    }
?>

<div class="space-y-1.5" x-data="{ open: false, selectedId: '<?php echo e($selectedVal); ?>', selectedText: '<?php echo e(addslashes($selectedText)); ?>' }">
    <?php if($label): ?>
        <label for="<?php echo e($id); ?>" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
            <?php echo e($label); ?> <?php if($required): ?> <span class="text-rose-500">*</span> <?php endif; ?>
        </label>
    <?php endif; ?>

    <input type="hidden" name="<?php echo e($name); ?>" id="<?php echo e($id); ?>" :value="selectedId" <?php if($required): ?> required <?php endif; ?>>

    <div class="relative">
        <!-- Trigger Button -->
        <button type="button" @click="open = !open" @click.outside="open = false"
                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-3 text-left shadow-sm hover:border-blue-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
            <span class="text-sm font-semibold truncate"
                  :class="selectedId ? 'text-gray-900 dark:text-white' : 'text-gray-400'"
                  x-text="selectedText || '<?php echo e(addslashes($placeholder)); ?>'">
            </span>
            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="open ? 'rotate-180 text-blue-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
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
            
            <?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $val = is_array($option) ? ($option['id'] ?? '') : $option;
                    $lbl = is_array($option) ? ($option['label'] ?? '') : $option;
                    $badge = is_array($option) ? ($option['badge'] ?? null) : null;
                ?>
                <div @click="selectedId = '<?php echo e($val); ?>'; selectedText = '<?php echo e(addslashes($lbl)); ?>'; open = false;"
                     class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-blue-50/80 dark:hover:bg-blue-950/40 hover:text-blue-600 dark:hover:text-blue-400 transition flex items-center justify-between cursor-pointer group">
                    <div class="flex items-center gap-2 truncate">
                        <span class="truncate"><?php echo e($lbl); ?></span>
                        <?php if($badge): ?>
                            <span class="px-2 py-0.5 text-[10px] font-mono font-medium rounded-md bg-gray-100 dark:bg-gray-800 text-gray-500 group-hover:bg-blue-100 group-hover:text-blue-700 dark:group-hover:bg-blue-900/50 dark:group-hover:text-blue-300 transition shrink-0">
                                <?php echo e($badge); ?>

                            </span>
                        <?php endif; ?>
                    </div>
                    <svg x-show="selectedId == '<?php echo e($val); ?>'" class="w-4 h-4 text-blue-600 dark:text-blue-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if($addLainnya): ?>
                <!-- Option: Lainnya -->
                <div @click="selectedId = 'lainnya'; selectedText = '<?php echo e(addslashes($lainnyaLabel)); ?>'; open = false;"
                     class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-blue-50/80 dark:hover:bg-blue-950/40 hover:text-blue-600 dark:hover:text-blue-400 transition flex items-center justify-between cursor-pointer border-t border-gray-100 dark:border-gray-800 mt-1 pt-2">
                    <span class="truncate"><?php echo e($lainnyaLabel); ?></span>
                    <svg x-show="selectedId == 'lainnya'" class="w-4 h-4 text-blue-600 dark:text-blue-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH D:\BKPSDM TAMU DAN ADUAN\Form Tamu\resources\views/components/floating-select.blade.php ENDPATH**/ ?>