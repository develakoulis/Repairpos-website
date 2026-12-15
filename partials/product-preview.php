<?php
$walkthroughOnServicePage = isset($walkthroughShop);
$walkthroughShopLabel = htmlspecialchars($walkthroughShop ?? 'repair shop', ENT_QUOTES, 'UTF-8');
$walkthroughIntroText = htmlspecialchars($walkthroughIntro ?? 'Every repair shop has its own way of working.', ENT_QUOTES, 'UTF-8');
?>
<section class="section-padding <?= $walkthroughOnServicePage ? 'service-panel' : 'home-panel home-panel-alt' ?>" id="product-preview" aria-labelledby="product-preview-title">
  <div class="container px-4 px-lg-5">
    <div class="row align-items-center gx-lg-4 gx-xl-5 gy-4">
      <div class="col-lg-6">
        <div class="position-relative w-100">
          <video id="home-preview-video" class="home-preview-video d-block w-100" width="1280" height="720" loop muted playsinline preload="none" poster="/assets/images/repairpos-walkthrough.webp?v=<?= filemtime(__DIR__ . '/../assets/images/repairpos-walkthrough.webp') ?>" aria-label="Booking a repair and saving a quote in RepairPOS">
            <source src="/assets/videos/repairpos-walkthrough.mp4?v=<?= filemtime(__DIR__ . '/../assets/videos/repairpos-walkthrough.mp4') ?>" type="video/mp4">
            <a href="/assets/videos/repairpos-walkthrough.mp4">Download the RepairPOS walkthrough</a>.
          </video>
          <button class="home-preview-toggle position-absolute top-0 start-0 w-100 h-100 bg-transparent border-0 p-0" type="button" aria-controls="home-preview-video" aria-label="Play video" hidden>
            <span class="home-preview-play align-items-center justify-content-center rounded-circle bg-dark bg-opacity-75 text-white fs-3" aria-hidden="true" hidden><i class="bi bi-play-fill"></i></span>
          </button>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="home-preview-copy text-start p-4 p-xl-5">
          <h2 id="product-preview-title">Tailored to how your <?= $walkthroughShopLabel ?>&nbsp;works</h2>
          <p class="mb-4"><?= $walkthroughIntroText ?> With RepairPOS, you can record what matters for each job, keep quotes and photos on the same ticket, and track repairs from drop-off to collection.</p>
          <a class="btn btn-primary" href="<?= $walkthroughOnServicePage ? '#service-features' : '/features' ?>">View Features <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>
<script src="/js/home-preview.js?v=<?= filemtime(__DIR__ . '/../js/home-preview.js') ?>" defer></script>
