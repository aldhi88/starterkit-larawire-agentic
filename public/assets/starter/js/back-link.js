// Standalone error and guide pages also use this link, without the app runtime.
document.addEventListener('click', event => {
    const link = event.target.closest?.('a[data-starter-back]');
    if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey ||
        event.shiftKey || event.altKey || (link.target && link.target !== '_self')) return;

    // The Navigation API only exposes same-origin entries. A referrer can also
    // identify navigation from a different app subdomain in this tab.
    const crossOriginReferrer = document.referrer && new URL(document.referrer).origin !== location.origin;
    const canGoBack = window.navigation?.canGoBack ||
        (history.length > 1 && (!window.navigation || crossOriginReferrer));
    if (canGoBack) {
        event.preventDefault();
        history.back();
    }
}, true);
