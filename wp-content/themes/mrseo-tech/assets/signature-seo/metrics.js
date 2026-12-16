(() => {
    const values = Array.from(document.querySelectorAll('.signature-seo-value'), element => ({
        element,
        target: Number.parseInt(element.textContent, 10),
    }));
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (!values.length || reducedMotion.matches) return;

    const duration = 1200;
    let start;
    for (const {element} of values) element.textContent = '+0%';

    function update(time) {
        start ??= time;
        const progress = reducedMotion.matches ? 1 : Math.min((time - start) / duration, 1);
        const eased = 1 - (1 - progress) ** 3;
        for (const {element, target} of values) {
            const display = progress === 1 ? target : Math.min(target - 1, Math.floor(target * eased));
            element.textContent = '+' + display + '%';
        }
        if (progress < 1) window.requestAnimationFrame(update);
    }

    window.requestAnimationFrame(update);
})();
