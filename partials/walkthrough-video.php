<?php
$videoSource = $walkthroughVideo['source'] ?? '/assets/videos/repairpos-workflow-montage.mp4';
$videoPoster = $walkthroughVideo['poster'] ?? '/assets/images/repairpos-workflow-montage.webp';
$videoLabel = $walkthroughVideo['label'] ?? 'RepairPOS workflow from booking a repair to marking it ready for collection';
$videoId = $walkthroughVideo['id'] ?? 'home-preview-video';
$escapeVideo = static fn ($value) => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<div class="position-relative w-100" data-walkthrough-player>
  <video id="<?= $escapeVideo($videoId) ?>" class="home-preview-video d-block w-100" width="1280" height="720" loop muted playsinline preload="none" poster="<?= $escapeVideo($videoPoster) ?>?v=<?= filemtime(__DIR__ . '/..' . $videoPoster) ?>" aria-label="<?= $escapeVideo($videoLabel) ?>">
    <source src="<?= $escapeVideo($videoSource) ?>?v=<?= filemtime(__DIR__ . '/..' . $videoSource) ?>" type="video/mp4">
    <a href="<?= $escapeVideo($videoSource) ?>">Download the RepairPOS walkthrough</a>.
  </video>
  <button class="home-preview-toggle position-absolute top-0 start-0 w-100 h-100 bg-transparent border-0 p-0" type="button" aria-controls="<?= $escapeVideo($videoId) ?>" aria-label="Play video" hidden>
    <span class="home-preview-play align-items-center justify-content-center rounded-circle bg-dark bg-opacity-75 text-white fs-3" aria-hidden="true" hidden><i class="bi bi-play-fill"></i></span>
  </button>
</div>
<?php if (empty($walkthroughScriptIncluded)): ?>
  <?php $walkthroughScriptIncluded = true; ?>
  <script src="/js/home-preview.js?v=<?= filemtime(__DIR__ . '/../js/home-preview.js') ?>" defer></script>
<?php endif; ?>
