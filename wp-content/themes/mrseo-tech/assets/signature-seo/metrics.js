(() => {
    const figure = document.querySelector('.signature-seo-figure');
    if (!figure) return;

    const control = figure.querySelector('.signature-seo-motion');
    const figures = Array.from(figure.querySelectorAll('.signature-seo-value'), element => ({
        element,
        base: Number(element.textContent),
        amplitude: Number(element.dataset.amplitude),
    }));
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let paused = false;
    let frame = 0;
    let elapsed = 0;
    let previous;

    function render(time) {
        if (previous !== undefined) elapsed += time - previous;
        previous = time;
        const cycle = elapsed / 2200;
        figures.forEach(({element, base, amplitude}, index) => {
            const value = base + Math.round(Math.sin(cycle * (1 + index / 9)) * amplitude);
            if (element.textContent !== String(value)) element.textContent = value;
        });
        frame = requestAnimationFrame(render);
    }

    function sync() {
        cancelAnimationFrame(frame);
        previous = undefined;
        const playing = !paused && !reducedMotion.matches && !document.hidden;
        figure.dataset.motion = playing ? 'playing' : 'paused';
        control.hidden = reducedMotion.matches;
        control.textContent = paused ? 'Відновити анімацію' : 'Призупинити анімацію';
        if (reducedMotion.matches) {
            figures.forEach(({element, base}) => { element.textContent = base; });
        }
        if (playing) frame = requestAnimationFrame(render);
    }

    control.addEventListener('click', () => {
        paused = !paused;
        sync();
    });
    document.addEventListener('visibilitychange', sync);
    reducedMotion.addEventListener('change', sync);
    sync();
})();
