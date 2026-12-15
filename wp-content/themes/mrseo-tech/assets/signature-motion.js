(() => {
  const page = document.querySelector('[data-signature-preview]');
  if (!page || !('IntersectionObserver' in window)) return;

  const scenes = page.querySelectorAll('.msp-shield, .msp-diagram');
  const observer = new IntersectionObserver(entries => {
    for (const entry of entries) {
      if (!entry.isIntersecting) continue;
      entry.target.dataset.signatureMotion = 'visible';
      observer.unobserve(entry.target);
    }
  }, { threshold: 0.15 });

  for (const scene of scenes) {
    scene.dataset.signatureMotion = 'waiting';
    observer.observe(scene);
  }
})();
