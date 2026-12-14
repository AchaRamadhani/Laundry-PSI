(() => {
    const isMobileOrTablet = () => {
        const userAgent = navigator.userAgent || '';
        const userAgentData = navigator.userAgentData;
        const isIPadDesktopMode = navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1;

        return userAgentData?.mobile === true
            || /Android|iPhone|iPad|iPod|Mobile|Tablet|Windows Phone/i.test(userAgent)
            || isIPadDesktopMode;
    };

    const parseWhatsAppLink = (href) => {
        let url;
        try {
            url = new URL(href, window.location.href);
        } catch {
            return null;
        }

        const phone = url.searchParams.get('phone')
            || url.pathname.split('/').filter(Boolean).at(-1)
            || '';
        const message = url.searchParams.get('text') || '';
        const digits = phone.replace(/\D/g, '');

        if (!digits || !message) return null;

        const encodedMessage = encodeURIComponent(message);

        return {
            appUrl: `whatsapp://send?phone=${digits}&text=${encodedMessage}`,
            fallbackUrl: `https://wa.me/${digits}?text=${encodedMessage}`,
        };
    };

    document.addEventListener('click', (event) => {
        const link = event.target instanceof Element
            ? event.target.closest('a[data-whatsapp-choice]')
            : null;

        if (!link || !isMobileOrTablet()) return;

        const whatsappLinks = parseWhatsAppLink(link.href);
        if (!whatsappLinks) return;

        event.preventDefault();

        let appWasOpened = false;
        const markAppOpened = () => {
            if (document.visibilityState === 'hidden') appWasOpened = true;
        };
        const cleanup = () => {
            document.removeEventListener('visibilitychange', markAppOpened);
            window.removeEventListener('pagehide', markAppOpened);
        };

        document.addEventListener('visibilitychange', markAppOpened);
        window.addEventListener('pagehide', markAppOpened, { once: true });
        window.location.href = whatsappLinks.appUrl;

        window.setTimeout(() => {
            if (!appWasOpened && document.visibilityState === 'visible') {
                window.location.href = whatsappLinks.fallbackUrl;
            }
            cleanup();
        }, 1500);
    });
})();
