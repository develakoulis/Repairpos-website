<?php
$nichePages = json_decode(file_get_contents(__DIR__ . '/niche-pages.json'), true, 512, JSON_THROW_ON_ERROR);
$niche = $nichePages[$nicheId];
$pageTitle = $niche['title'];
$pageDescription = $niche['description'];
$bannerPath = '/assets/images/industry-banners/' . $niche['file'] . '.webp';
$bannerUrl = $bannerPath . '?v=' . filemtime(__DIR__ . '/..' . $bannerPath);
$escape = static fn($value) => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/head.php'; ?>
<body>
<?php include __DIR__ . '/header.php'; ?>
<main class="industry-page niche-page">
  <section class="contact-banner niche-banner" style="--niche-banner-image: url('<?= $escape($bannerUrl) ?>')">
    <div class="container px-4 px-lg-5">
      <div class="contact-banner-content">
        <div class="eyebrow"><?= $escape($niche['name']) ?> software</div>
        <h1><?= $escape($niche['headline']) ?></h1>
        <p><?= $escape($niche['intro']) ?></p>
        <a class="btn btn-primary btn-lg mt-4" href="/contact?intent=demo" data-cta-type="demo" data-cta-placement="niche_hero">Book a Demo</a>
      </div>
    </div>
  </section>

  <section class="section-padding service-panel service-panel-alt" aria-labelledby="niche-features-title">
    <div class="container px-4 px-lg-5">
      <div class="section-title mb-4">
        <h2 id="niche-features-title"><?= $escape($niche['featuresTitle']) ?></h2>
        <p><?= $escape($niche['context']) ?></p>
      </div>
      <div class="row g-3 g-lg-4">
        <?php foreach ($niche['features'] as $feature): ?>
          <div class="col-md-6 col-xl-4">
            <div class="how-basic-card h-100 d-flex flex-column">
              <div class="feature-icon mb-3"><i class="bi bi-<?= $escape($feature['icon']) ?>" aria-hidden="true"></i></div>
              <h3><?= $escape($feature['title']) ?></h3>
              <p class="mb-0"><?= $escape($feature['text']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section-padding service-panel" aria-labelledby="niche-faq-title">
    <div class="container px-4 px-lg-5">
      <div class="section-title mb-4"><h2 id="niche-faq-title"><?= $escape($niche['name']) ?> software questions</h2></div>
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <?php foreach ($niche['faqs'] as $faq): ?>
            <div class="how-basic-card mb-3">
              <h3><?= $escape($faq[0]) ?></h3>
              <p class="mb-0"><?= $escape($faq[1]) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <section class="service-panel service-panel-alt">
    <div class="container px-4 px-lg-5">
      <div class="cta-bar d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
        <div><h2><?= $escape($niche['ctaTitle']) ?></h2><p><?= $escape($niche['ctaText']) ?></p></div>
        <a class="btn btn-primary btn-lg flex-shrink-0" href="/contact?intent=demo" data-cta-type="demo" data-cta-placement="niche_footer">Book a Demo</a>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
