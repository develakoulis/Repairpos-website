<?php
$nichePages = json_decode(file_get_contents(__DIR__ . '/niche-pages.json'), true, 512, JSON_THROW_ON_ERROR);
$niche = $nichePages[$nicheId];
$pageTitle = $niche['title'];
$pageDescription = $niche['description'];
$escape = static fn($value) => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/head.php'; ?>
<body>
<?php include __DIR__ . '/header.php'; ?>
<main class="industry-page niche-page">
  <section class="contact-banner service-banner">
    <div class="container px-4 px-lg-5">
      <div class="contact-banner-content">
        <div class="eyebrow"><?= $escape($niche['name']) ?> software</div>
        <h1><?= $escape($niche['headline']) ?></h1>
        <p><?= $escape($niche['intro']) ?></p>
        <a class="btn btn-primary btn-lg mt-4" href="/contact?intent=demo" data-cta-type="demo" data-cta-placement="niche_hero">Book a Demo</a>
      </div>
    </div>
  </section>

  <?php
  $walkthroughShop = $niche['walkthroughShop'];
  $walkthroughIntro = $niche['walkthroughIntro'];
  include __DIR__ . '/product-preview.php';
  ?>

  <section class="section-padding service-panel service-panel-alt" id="service-features" aria-labelledby="niche-features-title">
    <div class="container px-4 px-lg-5">
      <div class="section-title mb-4">
        <h2 id="niche-features-title">Features for your workshop</h2>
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
      <div class="text-center mt-4">
        <a class="btn btn-outline-light" href="/features">See all RepairPOS features</a>
      </div>
    </div>
  </section>

  <?php
  $serviceFaqTitle = 'Frequently Asked Questions';
  $serviceFaqs = $niche['faqs'];
  include __DIR__ . '/service-faqs.php';
  ?>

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
