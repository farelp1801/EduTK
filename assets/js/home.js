(() => {
  function initHomeReveal() {
    const elements = document.querySelectorAll('[data-reveal]');
    if (!elements.length) {
      return;
    }

    const observer = new IntersectionObserver(
      entries => {
        entries.forEach(entry => {
          if (!entry.isIntersecting) {
            return;
          }
          entry.target.classList.add('reveal-visible');
          observer.unobserve(entry.target);
        });
      },
      {
        threshold: 0.15,
        rootMargin: '0px 0px -10% 0px',
      }
    );

    elements.forEach((element, index) => {
      element.classList.add('reveal-up');
      const explicitDelay = element.dataset.revealDelay;
      const delay = explicitDelay !== undefined ? Number(explicitDelay) : index * 0.08;
      if (!Number.isNaN(delay)) {
        element.style.transitionDelay = `${delay}s`;
      }
      observer.observe(element);
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initHomeReveal);
  } else {
    initHomeReveal();
  }
})();
