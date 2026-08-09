<!-- Global Modern Dialog Modal Container (Identical to Kelola Pengguna Modal) -->
<div id="mac-modal-backdrop" class="fixed inset-0 z-[999999] bg-gray-900/60 backdrop-blur-sm transition-all duration-300 ease-out opacity-0 pointer-events-none flex items-center justify-center p-4">
    <div id="mac-modal-card" class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-2xl max-w-md w-full overflow-hidden transition-all duration-300 ease-out scale-90 translate-y-4">
        
        <!-- Header & Icon Badge Body -->
        <div class="p-6">
            <div class="sm:flex sm:items-start gap-4">
                <!-- Icon Circle Badge -->
                <div id="mac-modal-icon-bg" class="mx-auto sm:mx-0 h-10 w-10 rounded-full bg-rose-100 dark:bg-rose-900/30 flex items-center justify-center shrink-0">
                    <svg id="mac-modal-icon-danger" class="h-6 w-6 text-rose-600 dark:text-rose-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <svg id="mac-modal-icon-info" class="h-6 w-6 text-indigo-600 dark:text-indigo-400 hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                    </svg>
                </div>

                <!-- Title & Message Text -->
                <div class="mt-3 sm:mt-0 text-center sm:text-left flex-1 space-y-1">
                    <h3 id="mac-modal-title" class="text-base font-bold leading-6 text-gray-900 dark:text-white"></h3>
                    <p id="mac-modal-message" class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed"></p>
                </div>
            </div>
        </div>

        <!-- Horizontal Divider & Action Buttons (Identical to Kelola Pengguna Modal) -->
        <div class="bg-gray-50/50 dark:bg-gray-800/40 px-6 py-3.5 border-t border-gray-100 dark:border-gray-800 flex items-center justify-end gap-3">
            <button id="mac-modal-btn-cancel" type="button" onclick="closeMacModal(false)" class="inline-flex justify-center rounded-lg bg-white dark:bg-gray-800 px-4 py-2 text-xs font-semibold text-gray-900 dark:text-gray-300 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                Batal
            </button>
            <button id="mac-modal-btn-confirm" type="button" onclick="closeMacModal(true)" class="inline-flex justify-center rounded-lg bg-rose-600 hover:bg-rose-500 px-4 py-2 text-xs font-semibold text-white shadow-sm transition">
                OK
            </button>
        </div>
    </div>
</div>

<script>
    let macModalCallback = null;

    function showMacModal(options = {}) {
        const backdrop = document.getElementById('mac-modal-backdrop');
        const card = document.getElementById('mac-modal-card');
        const titleEl = document.getElementById('mac-modal-title');
        const msgEl = document.getElementById('mac-modal-message');
        const cancelBtn = document.getElementById('mac-modal-btn-cancel');
        const confirmBtn = document.getElementById('mac-modal-btn-confirm');
        const iconBg = document.getElementById('mac-modal-icon-bg');
        const iconDanger = document.getElementById('mac-modal-icon-danger');
        const iconInfo = document.getElementById('mac-modal-icon-info');

        if (!backdrop || !card) return;

        titleEl.textContent = options.title || 'Konfirmasi';
        msgEl.textContent = options.message || 'Apakah Anda yakin ingin melanjutkan aksi ini?';
        cancelBtn.textContent = options.cancelText || 'Batal';
        confirmBtn.textContent = options.confirmText || 'OK';

        // Visibility of Cancel button
        if (options.isAlert) {
            cancelBtn.classList.add('hidden');
        } else {
            cancelBtn.classList.remove('hidden');
        }

        // Icon Badge & Color Theme
        if (options.type === 'info') {
            iconBg.className = "mx-auto sm:mx-0 h-10 w-10 rounded-full bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center shrink-0";
            iconDanger.classList.add('hidden');
            iconInfo.classList.remove('hidden');
            confirmBtn.className = "inline-flex justify-center rounded-lg bg-indigo-600 hover:bg-indigo-500 px-4 py-2 text-xs font-semibold text-white shadow-sm transition";
        } else {
            iconBg.className = "mx-auto sm:mx-0 h-10 w-10 rounded-full bg-rose-100 dark:bg-rose-900/30 flex items-center justify-center shrink-0";
            iconDanger.classList.remove('hidden');
            iconInfo.classList.add('hidden');
            confirmBtn.className = "inline-flex justify-center rounded-lg bg-rose-600 hover:bg-rose-500 px-4 py-2 text-xs font-semibold text-white shadow-sm transition";
        }

        macModalCallback = options.onConfirm || null;

        // Show Animation
        backdrop.classList.remove('opacity-0', 'pointer-events-none');
        backdrop.classList.add('opacity-100');
        card.classList.remove('scale-90', 'translate-y-4');
        card.classList.add('scale-100', 'translate-y-0');
    }

    function closeMacModal(isConfirmed) {
        const backdrop = document.getElementById('mac-modal-backdrop');
        const card = document.getElementById('mac-modal-card');

        if (!backdrop || !card) return;

        card.classList.remove('scale-100', 'translate-y-0');
        card.classList.add('scale-90', 'translate-y-4');
        backdrop.classList.remove('opacity-100');
        backdrop.classList.add('opacity-0', 'pointer-events-none');

        if (isConfirmed && typeof macModalCallback === 'function') {
            macModalCallback();
        }
        macModalCallback = null;
    }

    // Global Native Alert Override
    window.originalAlert = window.alert;
    window.alert = function(msg) {
        showMacModal({
            title: 'Pemberitahuan',
            message: msg,
            isAlert: true,
            confirmText: 'OK',
            type: 'info'
        });
    };

    // Global Interceptor for all forms with onsubmit confirm(...)
    document.addEventListener('submit', function(e) {
        const form = e.target;
        const onsubmitAttr = form.getAttribute('onsubmit');

        if (onsubmitAttr && onsubmitAttr.includes('confirm(') && !form.dataset.macConfirmed) {
            e.preventDefault();
            e.stopImmediatePropagation();

            let msg = 'Apakah Anda yakin ingin melanjutkan aksi ini?';
            const match = onsubmitAttr.match(/confirm\((['"])(.*?)\1\)/);
            if (match && match[2]) {
                msg = match[2];
            }

            showMacModal({
                title: 'Konfirmasi Tindakan',
                message: msg,
                type: 'danger',
                confirmText: 'Ya, Lanjutkan',
                cancelText: 'Batal',
                onConfirm: function() {
                    form.dataset.macConfirmed = 'true';
                    form.submit();
                }
            });
            return false;
        }
    }, true);

    // Global Interceptor for clickable links/buttons with inline onclick confirm(...)
    document.addEventListener('click', function(e) {
        const link = e.target.closest('a[onclick*="confirm("], button[onclick*="confirm("]');
        if (link && !link.dataset.macConfirmed) {
            const onclickAttr = link.getAttribute('onclick');
            if (onclickAttr && onclickAttr.includes('confirm(')) {
                e.preventDefault();
                e.stopImmediatePropagation();

                let msg = 'Apakah Anda yakin ingin melanjutkan aksi ini?';
                const match = onclickAttr.match(/confirm\((['"])(.*?)\1\)/);
                if (match && match[2]) {
                    msg = match[2];
                }

                showMacModal({
                    title: 'Konfirmasi Tindakan',
                    message: msg,
                    type: 'danger',
                    confirmText: 'Ya, Lanjutkan',
                    cancelText: 'Batal',
                    onConfirm: function() {
                        link.dataset.macConfirmed = 'true';
                        link.click();
                    }
                });
                return false;
            }
        }
    }, true);
</script>
<?php /**PATH D:\BKPSDM TAMU DAN ADUAN\Data Tamu dan Aduan\resources\views/components/mac-modal.blade.php ENDPATH**/ ?>