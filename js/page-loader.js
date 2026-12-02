(() => {
  const loader = document.getElementById('page-loader');
  if (!loader) return;

  const startedAt = performance.now();
  const root = document.documentElement;
  let dismissing = false;

  loader.hidden = false;
  root.classList.add('page-loading');
  document.body.setAttribute('aria-busy', 'true');

  const clearLoadingState = () => {
    root.classList.remove('page-loading');
    document.body.removeAttribute('aria-busy');
  };

  const dismissLoader = () => {
    if (dismissing) return;
    dismissing = true;
    clearTimeout(safetyTimeout);

    // Keep quick loads from flashing the logo for only a single frame.
    const remainingTime = Math.max(0, 400 - (performance.now() - startedAt));
    setTimeout(() => {
      loader.classList.add('is-leaving');
      clearLoadingState();
      loader.addEventListener('transitionend', (event) => {
        if (event.target === loader && event.propertyName === 'opacity') loader.remove();
      });
      setTimeout(() => loader.remove(), 300);
    }, remainingTime);
  };

  // A slow external resource should not leave the page covered indefinitely.
  const safetyTimeout = setTimeout(dismissLoader, 6000);

  if (document.readyState === 'complete') {
    dismissLoader();
  } else {
    window.addEventListener('load', dismissLoader, { once: true });
  }

  window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
      clearTimeout(safetyTimeout);
      clearLoadingState();
      loader.remove();
    }
  });
})();
