<?php
$walkthroughOnServicePage = isset($walkthroughShop);
$walkthroughShopLabel = htmlspecialchars($walkthroughShop ?? 'repair shop', ENT_QUOTES, 'UTF-8');
$walkthroughIntroText = htmlspecialchars($walkthroughIntro ?? 'Every repair shop has its own way of working.', ENT_QUOTES, 'UTF-8');
?>
<section class="section-padding <?= $walkthroughOnServicePage ? 'service-panel' : 'home-panel home-panel-alt' ?>" id="product-preview" aria-labelledby="product-preview-title">
  <div class="container px-4 px-lg-5">
    <div class="row align-items-center gx-lg-4 gx-xl-5 gy-4">
      <div class="col-lg-6">
        <?php include __DIR__ . '/walkthrough-video.php'; ?>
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
