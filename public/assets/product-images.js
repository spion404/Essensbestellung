(() => {
    const useFallback = (image) => {
        if (!(image instanceof HTMLImageElement) || !image.dataset.imageFallback) {
            return;
        }
        const fallback = image.dataset.imageFallback;
        delete image.dataset.imageFallback;
        if (image.getAttribute('src') !== fallback) {
            image.src = fallback;
        }
    };

    document.addEventListener('error', (event) => useFallback(event.target), true);
    document.querySelectorAll('img[data-image-fallback]').forEach((image) => {
        if (image.complete && image.naturalWidth === 0) {
            useFallback(image);
        }
    });
})();
