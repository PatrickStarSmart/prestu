document.addEventListener(
  'error',
  (event) => {
    const image = event.target;
    if (!(image instanceof HTMLImageElement) || image.dataset.fallbackApplied) return;

    image.dataset.fallbackApplied = 'true';
    image.src = document.body.dataset.imageFallback;
  },
  true
);
