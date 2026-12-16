(() => {
    const observers = new WeakMap();

    function watchTable(scope) {
        const scroll = scope.querySelector('.xw-table-overflow');
        const table = scroll?.querySelector('table');
        if (!table || observers.has(scroll)) return;

        const update = () => {
            if (!scroll.isConnected) {
                observer.disconnect();
                observers.delete(scroll);
                return;
            }
            const canScroll = getComputedStyle(scroll).overflowX === 'auto' && scroll.scrollWidth > scroll.clientWidth;
            if (canScroll) {
                scroll.tabIndex = 0;
                scroll.setAttribute('role', 'region');
                scroll.setAttribute('aria-label', scroll.dataset.scrollLabel);
            } else {
                scroll.removeAttribute('tabindex');
                scroll.removeAttribute('role');
                scroll.removeAttribute('aria-label');
            }
        };
        const observer = new ResizeObserver(update);
        observers.set(scroll, observer);
        observer.observe(scroll);
        observer.observe(table);
        update();
    }

    window.jQuery(window).on('elementor/frontend/init', () => {
        window.elementorFrontend.hooks.addAction('frontend/element_ready/xw-table.default', scope => watchTable(scope[0]));
    });
})();
