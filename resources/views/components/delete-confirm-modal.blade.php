@once
@push('modals')
<div id="delete-confirm-modal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/60 px-4 py-6 opacity-0 backdrop-blur-sm transition-opacity duration-200" aria-hidden="true">
    <div id="delete-confirm-panel" class="w-full max-w-md translate-y-3 scale-[0.98] border border-slate-200 bg-white shadow-2xl transition duration-200" role="dialog" aria-modal="true" aria-labelledby="delete-confirm-title" aria-describedby="delete-confirm-description">
        <div class="h-1 w-full bg-gradient-to-r from-ukm-merah via-ukm-kuning to-ukm-hijau"></div>
        <div class="p-6 sm:p-7">
            <div class="flex items-start gap-4">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-red-50 text-ukm-merah">
                    <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" aria-hidden="true">
                        <path d="M12 8v5m0 3h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-brand-600">Konfirmasi tindakan</p>
                    <h2 id="delete-confirm-title" class="mt-1 text-xl font-extrabold text-ink-900">Hapus <span id="delete-confirm-type">item</span>?</h2>
                    <p id="delete-confirm-description" class="mt-2 text-sm leading-relaxed text-slate-600">Tindakan ini tidak dapat dibatalkan.</p>
                    <p id="delete-confirm-name" class="mt-3 hidden break-words border-l-2 border-ukm-merah bg-red-50 px-3 py-2 text-sm font-semibold text-ink-900"></p>
                </div>
                <button type="button" id="delete-confirm-close" class="-mr-2 -mt-2 rounded p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup dialog">
                    <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" /></svg>
                </button>
            </div>
            <div class="mt-7 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <button type="button" id="delete-confirm-cancel" class="border border-slate-300 px-5 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2">Batal</button>
                <button type="button" id="delete-confirm-submit" class="inline-flex items-center justify-center gap-2 bg-ukm-merah px-5 py-2.5 text-sm font-bold text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-ukm-merah focus:ring-offset-2">
                    <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" /></svg>
                    Ya, hapus
                </button>
            </div>
        </div>
    </div>
</div>
<script>
(() => {
    const modal = document.getElementById('delete-confirm-modal');
    const panel = document.getElementById('delete-confirm-panel');
    const typeLabel = document.getElementById('delete-confirm-type');
    const itemName = document.getElementById('delete-confirm-name');
    const cancelButton = document.getElementById('delete-confirm-cancel');
    const closeButton = document.getElementById('delete-confirm-close');
    const submitButton = document.getElementById('delete-confirm-submit');
    if (!modal || !panel || !cancelButton || !closeButton || !submitButton) return;

    let pendingForm = null;
    let previousFocus = null;

    const closeModal = () => {
        modal.classList.add('opacity-0');
        panel.classList.add('translate-y-3', 'scale-[0.98]');
        window.setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('overflow-hidden');
            if (previousFocus?.isConnected) previousFocus.focus();
            pendingForm = null;
        }, 180);
    };

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.matches('[data-confirm-delete]')) return;
        event.preventDefault();
        pendingForm = form;
        previousFocus = document.activeElement;
        typeLabel.textContent = form.dataset.itemType || 'item';
        const name = (form.dataset.itemName || '').trim();
        itemName.textContent = name;
        itemName.classList.toggle('hidden', name === '');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('overflow-hidden');
        requestAnimationFrame(() => {
            modal.classList.remove('opacity-0');
            panel.classList.remove('translate-y-3', 'scale-[0.98]');
            cancelButton.focus();
        });
    });

    cancelButton.addEventListener('click', closeModal);
    closeButton.addEventListener('click', closeModal);
    modal.addEventListener('click', (event) => {
        if (event.target === modal) closeModal();
    });
    submitButton.addEventListener('click', () => {
        if (!pendingForm) return;
        const form = pendingForm;
        pendingForm = null;
        HTMLFormElement.prototype.submit.call(form);
    });
    document.addEventListener('keydown', (event) => {
        if (modal.classList.contains('hidden')) return;
        if (event.key === 'Escape') closeModal();
        if (event.key === 'Tab') {
            const focusable = [cancelButton, submitButton, closeButton];
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });
})();
</script>
@endpush
@endonce
