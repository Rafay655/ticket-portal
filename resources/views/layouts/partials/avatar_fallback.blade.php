<script>
  (function () {
    const fallback = @json(asset('assets/img/default-avatar.svg'));
    document.addEventListener('error', function (event) {
      const image = event.target;
      if (!(image instanceof HTMLImageElement) || image.dataset.avatarFallbackApplied) return;
      const source = image.currentSrc || image.src || '';
      if (!image.hasAttribute('data-avatar') && !source.includes('/images/profile/')) return;
      image.dataset.avatarFallbackApplied = 'true';
      image.removeAttribute('srcset');
      image.src = fallback;
    }, true);
  })();
</script>
