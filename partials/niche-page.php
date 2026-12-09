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
  <header class="contact-banner niche-banner">
    <div class="container px-4 px-lg-5">
      <div class="row align-items-center g-4 g-lg-5">
        <div class="col-lg-8">
          <div class="eyebrow mb-3"><?= $escape($niche['name']) ?> software</div>
          <h1><?= $escape($niche['headline']) ?></h1>
          <p><?= $escape($niche['intro']) ?></p>
          <div class="d-flex flex-column flex-sm-row gap-3 mt-4">
            <a class="btn btn-primary btn-lg" href="/contact?intent=demo" data-cta-type="demo" data-cta-placement="niche_hero">Book a Demo</a>
            <a class="btn btn-outline-light btn-lg" href="/pricing">View Pricing</a>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="how-basic-card">
            <div class="feature-icon mb-3"><i class="bi bi-<?= $escape($niche['icon']) ?>" aria-hidden="true"></i></div>
            <h2 class="h5">The work your shop handles</h2>
            <ul class="check-list mb-0">
              <?php foreach ($niche['jobs'] as $job): ?>
                <li><i class="bi bi-check-circle" aria-hidden="true"></i><?= $escape($job) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </header>

  <section class="section-padding" aria-labelledby="niche-features-title">
    <div class="container px-4 px-lg-5">
      <div class="section-title mb-4">
        <h2 id="niche-features-title"><?= $escape($niche['featuresTitle']) ?></h2>
        <p><?= $escape($niche['context']) ?></p>
      </div>
      <div class="row g-3 g-lg-4">
        <?php foreach ($niche['features'] as $feature): ?>
          <div class="col-md-6">
            <div class="how-basic-card h-100 d-flex flex-column">
              <h3><?= $escape($feature[0]) ?></h3>
              <p><?= $escape($feature[1]) ?></p>
              <a class="how-guide-link mt-auto mb-0" href="/<?= $escape($feature[2]) ?>">View guide<span class="visually-hidden">: <?= $escape($feature[0]) ?></span> <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section-padding pt-0" aria-labelledby="niche-workflow-title">
    <div class="container px-4 px-lg-5">
      <div class="section-title mb-4">
        <h2 id="niche-workflow-title"><?= $escape($niche['workflowTitle']) ?></h2>
        <p><?= $escape($niche['example']) ?></p>
      </div>
      <ol class="row g-3 g-lg-4 list-unstyled mb-0">
        <?php foreach ($niche['workflow'] as $stepIndex => $step): ?>
          <li class="col-md-6 col-xl-3">
            <div class="how-basic-card h-100">
              <div class="workflow-number mb-3" aria-hidden="true"><?= $stepIndex + 1 ?></div>
              <h3><?= $escape($step[0]) ?></h3>
              <p class="mb-0"><?= $escape($step[1]) ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <section class="section-padding pt-0" aria-labelledby="niche-faq-title">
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

  <section class="pb-5" aria-labelledby="niche-related-title">
    <div class="container px-4 px-lg-5">
      <h2 class="h4 mb-3" id="niche-related-title">Related software and guides</h2>
      <div class="d-flex flex-wrap gap-3">
        <?php foreach ($niche['related'] as $related): ?>
          <a class="how-guide-link mb-0" href="/<?= $escape($related[0]) ?>"><?= $escape($related[1]) ?> <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        <?php endforeach; ?>
        <a class="how-guide-link mb-0" href="/software">All industries <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
      </div>
    </div>
  </section>

  <section class="pb-5">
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
