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
            universalUrl: `https://wa.me/${digits}?text=${encodedMessage}`,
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

        window.location.href = whatsappLinks.universalUrl;
    });
})();
