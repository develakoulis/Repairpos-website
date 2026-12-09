<?php
$pageTitle = 'Repair Shop Software by Industry | RepairPOS';
$pageDescription = 'Explore RepairPOS software for repair shops, garment care and specialist workshops. Find your trade and see how to organise items, jobs and payments.';
require_once __DIR__ . '/partials/software-catalogue.php';
$escape = static fn($value) => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<main class="industry-page">
  <header class="contact-banner niche-banner">
    <div class="container px-4 px-lg-5">
      <div class="contact-banner-content">
        <div class="eyebrow mb-3">Software for your trade</div>
        <h1>Repair shop software by industry.</h1>
        <p>Find the work your business handles. Explore item records, workshop instructions, quotes and collection workflows for your trade.</p>
      </div>
      <nav class="how-flow-nav" aria-label="Industry groups">
        <ul class="how-flow-links list-unstyled justify-content-start mb-0">
          <?php foreach (rp_software_catalogue() as $groupId => $group): ?>
            <li><a href="#<?= $escape($groupId) ?>"><?= $escape($group['title']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>
    </div>
  </header>
  <?php foreach (rp_software_catalogue() as $groupId => $group): ?>
    <section class="section-padding" id="<?= $escape($groupId) ?>" aria-labelledby="<?= $escape($groupId) ?>-title">
      <div class="container px-4 px-lg-5">
        <div class="section-title mb-4"><h2 id="<?= $escape($groupId) ?>-title"><?= $escape($group['title']) ?></h2></div>
        <div class="row g-3 g-lg-4">
          <?php foreach ($group['pages'] as $page): ?>
            <div class="col-md-6 col-xl-4">
              <div class="how-basic-card h-100 d-flex flex-column">
                <h3><a href="/<?= $escape($page['file']) ?>"><?= $escape($page['name']) ?></a></h3>
                <p><?= $escape($page['description']) ?></p>
                <a class="how-guide-link mt-auto mb-0" href="/<?= $escape($page['file']) ?>">Explore software<span class="visually-hidden"> for <?= $escape($page['name']) ?></span> <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endforeach; ?>
  <section class="pb-5">
    <div class="container px-4 px-lg-5">
      <div class="cta-bar d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
        <div><h2>Talk through your workshop</h2><p>Bring an example order and we’ll show you the relevant item, service and payment records in RepairPOS.</p></div>
        <a class="btn btn-primary btn-lg flex-shrink-0" href="/contact?intent=demo" data-cta-type="demo" data-cta-placement="software_directory">Book a Demo</a>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
