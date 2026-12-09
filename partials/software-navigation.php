<?php
require_once __DIR__ . '/software-catalogue.php';
$softwareNavEscape = static fn($value) => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<div class="dropdown-menu dropdown-menu-dark software-menu" aria-labelledby="industriesDropdown">
  <a class="dropdown-item fw-semibold" href="/software">View all industries <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
  <hr class="dropdown-divider">
  <div class="row g-3">
    <?php foreach (rp_software_catalogue() as $groupId => $group): ?>
      <div class="col-12 col-md-6 col-lg-3">
        <div role="group" aria-labelledby="software-nav-<?= $softwareNavEscape($groupId) ?>" class="<?= $groupId === 'main' ? 'software-menu-main' : '' ?>">
          <p class="dropdown-header mb-2" id="software-nav-<?= $softwareNavEscape($groupId) ?>"><?= $softwareNavEscape($group['title']) ?></p>
          <ul class="list-unstyled mb-0">
            <?php foreach ($group['pages'] as $page): ?>
              <li><a class="dropdown-item" href="/<?= $softwareNavEscape($page['file']) ?>"><?= $softwareNavEscape($page['name']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
