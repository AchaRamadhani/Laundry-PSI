(() => {
    const backdrop = document.getElementById('whatsappChoiceModal');
    if (!backdrop) return;

    const dialog = backdrop.querySelector('.whatsapp-choice-dialog');
    const messageField = document.getElementById('whatsappChoiceMessage');
    const status = document.getElementById('whatsappChoiceStatus');
    const openButton = backdrop.querySelector('[data-whatsapp-open]');
    const copyButton = backdrop.querySelector('[data-whatsapp-copy]');
    let currentUrl = '';
    let previousTrigger = null;

    function closeDialog() {
        backdrop.hidden = true;
        document.body.classList.remove('whatsapp-choice-open');
        currentUrl = '';
        messageField.value = '';
        status.textContent = '';
        previousTrigger?.focus();
        previousTrigger = null;
    }

    function copyWithLegacyApi(text) {
        const temporaryField = document.createElement('textarea');
        temporaryField.value = text;
        temporaryField.setAttribute('readonly', '');
        temporaryField.style.position = 'fixed';
        temporaryField.style.left = '-9999px';
        document.body.appendChild(temporaryField);
        temporaryField.select();

        let copied = false;
        try {
            copied = document.execCommand('copy');
        } finally {
            temporaryField.remove();
        }

        return copied;
    }

    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[data-whatsapp-choice]');
        if (!link) return;

        const whatsappUrl = new URL(link.href, window.location.href);
        const message = whatsappUrl.searchParams.get('text') ?? '';
        if (!message) return;

        event.preventDefault();
        previousTrigger = link;
        currentUrl = link.href;
        messageField.value = message;
        status.textContent = '';
        backdrop.hidden = false;
        document.body.classList.add('whatsapp-choice-open');
        openButton.focus();
    });

    openButton.addEventListener('click', () => {
        if (!currentUrl) return;
        window.open(currentUrl, '_blank', 'noopener,noreferrer');
        closeDialog();
    });

    copyButton.addEventListener('click', async () => {
        const message = messageField.value;
        try {
            if (navigator.clipboard?.writeText) {
                try {
                    await navigator.clipboard.writeText(message);
                } catch {
                    if (!copyWithLegacyApi(message)) throw new Error('Clipboard unavailable');
                }
            } else if (!copyWithLegacyApi(message)) {
                throw new Error('Clipboard unavailable');
            }

            status.textContent = 'Teks pesan berhasil disalin. Tempelkan di WhatsApp.';
        } catch {
            status.textContent = 'Teks belum bisa disalin. Pilih teks pesan lalu salin secara manual.';
            messageField.focus();
            messageField.select();
        }
    });

    backdrop.addEventListener('click', (event) => {
        if (event.target === backdrop || event.target.closest('[data-whatsapp-close]')) {
            closeDialog();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (backdrop.hidden) return;

        if (event.key === 'Escape') {
            event.preventDefault();
            closeDialog();
            return;
        }

        if (event.key === 'Tab') {
            const focusable = [...dialog.querySelectorAll('button:not([disabled]), textarea:not([disabled])')];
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
