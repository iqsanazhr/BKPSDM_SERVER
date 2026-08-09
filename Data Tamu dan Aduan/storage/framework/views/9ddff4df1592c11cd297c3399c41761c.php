<!-- iOS Dynamic Island Style Global Floating Toast -->
<div id="ios-toast-container" class="fixed top-5 left-1/2 -translate-x-1/2 z-[99999] pointer-events-none transition-all duration-500 ease-out opacity-0 -translate-y-8 scale-95 flex flex-col items-center">
    <div id="ios-toast-card" class="pointer-events-auto flex items-center gap-3.5 px-5 py-3 rounded-full bg-white/85 dark:bg-gray-900/85 backdrop-blur-2xl border border-white/60 dark:border-gray-700/60 shadow-2xl shadow-black/15 text-xs font-bold text-gray-900 dark:text-white min-w-[280px] max-w-md">
        
        <!-- Status Icon -->
        <div id="ios-toast-icon-wrapper" class="h-7 w-7 rounded-full flex items-center justify-center shrink-0">
            <svg id="ios-toast-icon-success" class="w-4 h-4 text-emerald-600 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg>
            <svg id="ios-toast-icon-error" class="w-4 h-4 text-rose-600 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <svg id="ios-toast-icon-warning" class="w-4 h-4 text-amber-600 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
            </svg>
            <svg id="ios-toast-icon-info" class="w-4 h-4 text-blue-600 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
            </svg>
        </div>

        <!-- Message Body -->
        <span id="ios-toast-message" class="flex-1 leading-snug"></span>

        <!-- Close Button -->
        <button type="button" onclick="hideToast()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition p-1 shrink-0">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
</div>

<script>
    let toastTimeout = null;

    function showToast(type, message, duration = 4000) {
        const container = document.getElementById('ios-toast-container');
        const msgEl = document.getElementById('ios-toast-message');
        const iconWrapper = document.getElementById('ios-toast-icon-wrapper');

        if (!container || !msgEl) return;

        // Reset Icons
        document.getElementById('ios-toast-icon-success').classList.add('hidden');
        document.getElementById('ios-toast-icon-error').classList.add('hidden');
        document.getElementById('ios-toast-icon-warning').classList.add('hidden');
        document.getElementById('ios-toast-icon-info').classList.add('hidden');

        // Set Icon & Background Accent
        if (type === 'success') {
            iconWrapper.className = "h-7 w-7 rounded-full bg-emerald-100 dark:bg-emerald-950/60 flex items-center justify-center shrink-0";
            document.getElementById('ios-toast-icon-success').classList.remove('hidden');
        } else if (type === 'error') {
            iconWrapper.className = "h-7 w-7 rounded-full bg-rose-100 dark:bg-rose-950/60 flex items-center justify-center shrink-0";
            document.getElementById('ios-toast-icon-error').classList.remove('hidden');
        } else if (type === 'warning') {
            iconWrapper.className = "h-7 w-7 rounded-full bg-amber-100 dark:bg-amber-950/60 flex items-center justify-center shrink-0";
            document.getElementById('ios-toast-icon-warning').classList.remove('hidden');
        } else {
            iconWrapper.className = "h-7 w-7 rounded-full bg-blue-100 dark:bg-blue-950/60 flex items-center justify-center shrink-0";
            document.getElementById('ios-toast-icon-info').classList.remove('hidden');
        }

        msgEl.textContent = message;

        // Animate Show
        container.classList.remove('opacity-0', '-translate-y-8', 'scale-95');
        container.classList.add('opacity-100', 'translate-y-0', 'scale-100');

        if (toastTimeout) clearTimeout(toastTimeout);
        toastTimeout = setTimeout(() => {
            hideToast();
        }, duration);
    }

    function hideToast() {
        const container = document.getElementById('ios-toast-container');
        if (!container) return;
        container.classList.remove('opacity-100', 'translate-y-0', 'scale-100');
        container.classList.add('opacity-0', '-translate-y-8', 'scale-95');
    }

    // Auto-detect Laravel Flash Sessions on Load
    document.addEventListener('DOMContentLoaded', () => {
        <?php if(session('success')): ?>
            showToast('success', <?php echo json_encode(session('success'), 15, 512) ?>);
        <?php elseif(session('error')): ?>
            showToast('error', <?php echo json_encode(session('error'), 15, 512) ?>);
        <?php elseif(session('warning')): ?>
            showToast('warning', <?php echo json_encode(session('warning'), 15, 512) ?>);
        <?php elseif(session('info')): ?>
            showToast('info', <?php echo json_encode(session('info'), 15, 512) ?>);
        <?php endif; ?>
    });
</script>
<?php /**PATH D:\BKPSDM TAMU DAN ADUAN\Data Tamu dan Aduan\resources\views/components/ios-toast.blade.php ENDPATH**/ ?>