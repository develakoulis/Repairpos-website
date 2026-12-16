const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)');

document.querySelectorAll('[data-walkthrough-player]').forEach((player) => {
  const previewVideo = player.querySelector('video');
  const previewToggle = player.querySelector('.home-preview-toggle');
  const previewPlayIcon = player.querySelector('.home-preview-play');
  let isPreviewVisible = false;
  let playbackPreference;

  function updatePreviewToggle() {
    const paused = previewVideo.paused;
    previewToggle.setAttribute('aria-label', paused ? 'Play video' : 'Pause video');
    previewPlayIcon.hidden = !paused;
  }

  function syncPreviewPlayback() {
    const wantsPlayback = playbackPreference ?? !reduceMotion.matches;
    if (isPreviewVisible && wantsPlayback) {
      previewVideo.play().catch(updatePreviewToggle);
    } else {
      previewVideo.pause();
      updatePreviewToggle();
    }
  }

  previewToggle.addEventListener('click', () => {
    playbackPreference = previewVideo.paused;
    syncPreviewPlayback();
  });
  previewVideo.addEventListener('play', updatePreviewToggle);
  previewVideo.addEventListener('pause', updatePreviewToggle);
  reduceMotion.addEventListener('change', syncPreviewPlayback);

  const previewObserver = new IntersectionObserver(([entry]) => {
    isPreviewVisible = entry.isIntersecting;
    syncPreviewPlayback();
  });
  previewObserver.observe(previewVideo);
  previewToggle.hidden = false;
});
