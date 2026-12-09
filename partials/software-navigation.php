<?php
require_once __DIR__ . '/software-catalogue.php';
$softwareNavEscape = static fn($value) => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$softwareNavFiles = [
    'shoe-repair-shop-software',
    'bag-repair-shop-software',
    'tailor-shop-software',
    'watch-repair-shop-software',
    'jewellery-repair-shop-software',
    'dry-cleaning-pos-software',
    'bike-repair-shop-software',
    'mobile-phone-repair-shop-software',
    'computer-repair-shop-software',
    'appliance-repair-shop-software',
    'camera-repair-shop-software',
    'electronics-repair-shop-software',
    'game-console-repair-shop-software',
    'musical-instrument-repair-shop-software',
    'power-tool-repair-shop-software',
];
$softwareNavPages = [];
foreach (rp_software_catalogue() as $group) {
    foreach ($group['pages'] as $page) $softwareNavPages[$page['file']] = $page;
}
?>
<div class="dropdown-menu dropdown-menu-dark software-menu" aria-labelledby="industriesDropdown">
  <a class="dropdown-item fw-semibold" href="/software">View all industries <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
  <hr class="dropdown-divider">
  <div role="group" aria-labelledby="software-nav-main">
    <p class="dropdown-header mb-2" id="software-nav-main">Main industries</p>
    <ul class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-0 list-unstyled mb-0">
      <?php foreach ($softwareNavFiles as $file): ?>
        <?php $page = $softwareNavPages[$file]; ?>
        <li class="col"><a class="dropdown-item" href="/<?= $softwareNavEscape($page['file']) ?>"><?= $softwareNavEscape($page['name']) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>
