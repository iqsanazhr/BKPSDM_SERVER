<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="h-full scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title>
            <?php if(isset($title)): ?>
                <?php echo html_entity_decode(trim(strip_tags((string) $title)), ENT_QUOTES, 'UTF-8'); ?> - <?php echo e(config('app.name', 'Form Tamu Digital BKPSDM')); ?>

            <?php else: ?>
                Formulir Pendaftaran Tamu — BKPSDM Kab. Banjarnegara
            <?php endif; ?>
        </title>

        <!-- Favicon Logo BKPSDM -->
        <link rel="icon" type="image/png" href="<?php echo e(asset('logo.png')); ?>">
        <link rel="shortcut icon" type="image/png" href="<?php echo e(asset('logo.png')); ?>">

        <!-- Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <!-- Tailwind CSS & AlpineJS CDN for Self-Contained Rendering -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <style>
            body { font-family: 'Inter', 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
            .heading-font { font-family: 'Outfit', sans-serif; }
        </style>
    </head>
    <body class="min-h-screen bg-[#f8fafc] text-slate-800 antialiased font-sans relative flex flex-col selection:bg-blue-600 selection:text-white overflow-x-hidden">
        
        <!-- Header / Navbar -->
        <header class="sticky top-0 z-50 w-full bg-white border-b border-slate-100 shadow-sm">
            <div class="w-full px-4 sm:px-8 lg:px-12 py-3.5 flex justify-between items-center">
                
                <!-- Single Logo & Branding -->
                <a href="<?php echo e(url('/')); ?>" class="flex items-center gap-3 group no-underline shrink-0">
                    <img src="<?php echo e(asset('logo.png')); ?>" alt="Logo BKPSDM" class="h-10 sm:h-12 w-auto object-contain transition-transform duration-300 group-hover:scale-105 shrink-0">
                    <div class="flex flex-col">
                        <span class="font-extrabold text-slate-900 text-base sm:text-lg tracking-tight leading-tight">BKPSDM</span>
                        <span class="text-[10px] text-slate-500 font-semibold tracking-wider">Kabupaten Banjarnegara</span>
                    </div>
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 w-full relative z-10">
            <?php echo e($slot); ?>

        </main>

        <!-- Footer -->
        <footer class="relative z-10 bg-[#0b1329] text-white py-6 border-t border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative">
                <p class="text-xs text-slate-400 font-medium tracking-wide">
                    &copy; <?php echo e(date('Y')); ?> BKPSDM Kabupaten Banjarnegara. All rights reserved.
                </p>
            </div>
        </footer>
        <!-- Global iOS Toast & macOS Modal Dialog Components -->
        <?php if (isset($component)) { $__componentOriginal6165429ec99f6f7373e987dd5505077b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6165429ec99f6f7373e987dd5505077b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ios-toast','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ios-toast'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6165429ec99f6f7373e987dd5505077b)): ?>
<?php $attributes = $__attributesOriginal6165429ec99f6f7373e987dd5505077b; ?>
<?php unset($__attributesOriginal6165429ec99f6f7373e987dd5505077b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6165429ec99f6f7373e987dd5505077b)): ?>
<?php $component = $__componentOriginal6165429ec99f6f7373e987dd5505077b; ?>
<?php unset($__componentOriginal6165429ec99f6f7373e987dd5505077b); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginald0bbce098c270dca46fc90f99a5a8158 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0bbce098c270dca46fc90f99a5a8158 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.mac-modal','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('mac-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0bbce098c270dca46fc90f99a5a8158)): ?>
<?php $attributes = $__attributesOriginald0bbce098c270dca46fc90f99a5a8158; ?>
<?php unset($__attributesOriginald0bbce098c270dca46fc90f99a5a8158); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0bbce098c270dca46fc90f99a5a8158)): ?>
<?php $component = $__componentOriginald0bbce098c270dca46fc90f99a5a8158; ?>
<?php unset($__componentOriginald0bbce098c270dca46fc90f99a5a8158); ?>
<?php endif; ?>
    </body>
</html>
<?php /**PATH D:\BKPSDM TAMU DAN ADUAN\Form Tamu\resources\views/layouts/guest.blade.php ENDPATH**/ ?>