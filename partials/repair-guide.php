<?php
require __DIR__ . '/repair-guide-data.php';

$startPages = [
  'how-it-works' => [
    'label' => 'How it works',
    'title' => 'How RepairPOS works',
    'pageTitle' => 'How RepairPOS Works | Booking to Collection',
    'intro' => 'Follow a repair from booking to collection. Keep the customer’s items, workshop notes, payments and messages together on one order.',
    'video' => [
      'label' => 'RepairPOS walkthrough from booking and quoting to photos, order completion and individual item tracking',
    ],
  ],
  'repairpos-guides' => [
    'label' => 'All user guides',
    'title' => 'RepairPOS user guides',
    'pageTitle' => 'RepairPOS User Guides | Repairs, Payments and Daily Tasks',
    'intro' => 'Find step-by-step help with repairs and the day-to-day work of running your shop.',
  ],
];
$docPages = $startPages + $repairGuides;
$guide = $docPages[$guideId];
$isOverview = $guideId === 'how-it-works';
$isArticle = isset($repairGuides[$guideId]);
$pageTitle = $guide['pageTitle'] ?? ($guide['title'] . ' | RepairPOS User Guide');
$pageDescription = $guide['intro'];
$escape = static fn ($value) => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');

$docGroups = ['Getting started' => array_keys($startPages)];
foreach ($repairGuides as $id => $entry) {
  $docGroups[$entry['group']][] = $id;
}

$sequence = array_keys($repairGuides);
$position = array_search($guideId, $sequence, true);
$previous = $isArticle ? ($sequence[$position - 1] ?? 'how-it-works') : null;
$next = $isArticle ? ($sequence[$position + 1] ?? null) : $sequence[0];
$groupAnchors = ['Repair workflow' => 'workflow', 'Running the shop' => 'dashboard'];
$overviewAnchors = [
  'book-in' => 'create', 'quotes-and-payments' => 'payment',
  'repair-photos' => 'photos', 'customer-updates' => 'communications',
  'complete-repairs' => 'complete', 'collection-and-finalisation' => 'collect',
];
$sections = $isArticle ? ($guide['sections'] ?? array_merge(
  [['id' => 'instructions', 'title' => 'Step by step', 'steps' => $guide['steps']]],
  $guide['extra'] ?? []
)) : [];
$contents = $isArticle
  ? array_column($sections, 'title', 'id')
  : array_flip($groupAnchors);
?>

<!DOCTYPE html>
<html lang="en">

<?php include __DIR__ . '/head.php'; ?>

<body>

<?php include __DIR__ . '/header.php'; ?>

<main class="repair-docs container-xl px-4 px-lg-5 py-4 py-lg-5">
  <a class="visually-hidden-focusable position-absolute" href="#guide-article">Skip to the guide</a>
  <div class="row g-4 gx-xl-5 align-items-start">
    <div class="col-lg-3 repair-docs-sidebar">
      <button class="btn btn-outline-light d-lg-none w-100 text-start" type="button" data-bs-toggle="collapse"
              data-bs-target="#guideTopics" aria-expanded="false" aria-controls="guideTopics">
        <i class="bi bi-list me-2" aria-hidden="true"></i> Browse guide topics
      </button>
      <nav class="collapse d-lg-block pt-3 pt-lg-0" id="guideTopics" aria-label="Guide topics">
        <?php foreach ($docGroups as $group => $ids): ?>
          <details class="repair-docs-group"<?= in_array($guideId, $ids, true) ? ' open' : '' ?>>
            <summary><?= $escape($group) ?></summary>
            <ul class="list-unstyled mb-2">
              <?php foreach ($ids as $id): ?>
                <li><a href="/<?= $escape($id) ?>"<?= $id === $guideId ? ' aria-current="page"' : '' ?>><?= $escape($docPages[$id]['label']) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </details>
        <?php endforeach; ?>
      </nav>
    </div>

    <article class="col-lg-7" id="guide-article" tabindex="-1" aria-labelledby="guide-title">
      <header class="mb-4">
        <nav class="mb-3" aria-label="Breadcrumb">
          <ol class="repair-docs-breadcrumb list-unstyled d-flex flex-wrap align-items-baseline gap-2 mb-0">
            <li>
              <?php if ($guideId === 'repairpos-guides'): ?>
                <span aria-current="page">User guides</span>
              <?php else: ?>
                <a href="/repairpos-guides">User guides</a>
              <?php endif; ?>
            </li>
            <?php if ($guideId !== 'repairpos-guides'): ?>
              <li class="d-flex gap-2"><span aria-hidden="true">/</span><span aria-current="page"><?= $escape($guide['label']) ?></span></li>
            <?php endif; ?>
          </ol>
        </nav>
        <h1 id="guide-title"><?= $escape($guide['title']) ?></h1>
        <p class="repair-docs-intro mb-0"><?= $escape($guide['intro']) ?></p>
      </header>

      <?php if (isset($guide['video'])): ?>
        <div class="mb-4">
          <?php
          $walkthroughVideo = $guide['video'];
          include __DIR__ . '/walkthrough-video.php';
          ?>
        </div>
      <?php endif; ?>

      <?php if ($isArticle): ?>
        <?php foreach ($sections as $section): ?>
          <section id="<?= $escape($section['id']) ?>" class="mb-4">
            <h2><?= $escape($section['title']) ?></h2>
            <?php if (isset($section['text'])): ?>
              <p><?= $escape($section['text']) ?></p>
            <?php endif; ?>
            <?php if (isset($section['video'])): ?>
              <div class="my-3">
                <?php
                $walkthroughVideo = $section['video'];
                include __DIR__ . '/walkthrough-video.php';
                ?>
              </div>
            <?php endif; ?>
            <?php if (isset($section['steps'])): ?>
              <?php $stepPrefix = $section['id'] === 'instructions' ? 'step-' : $section['id'] . '-step-'; ?>
              <ol class="repair-docs-steps mb-0">
                <?php foreach ($section['steps'] as $index => $instruction): ?>
                  <li id="<?= $escape($stepPrefix . ($index + 1)) ?>">
                    <h3><?= $escape($instruction['title']) ?></h3>
                    <p class="mb-0"><?= $escape($instruction['text']) ?></p>
                  </li>
                <?php endforeach; ?>
              </ol>
            <?php endif; ?>
          </section>
        <?php endforeach; ?>
      <?php else: ?>
        <?php foreach ($groupAnchors as $group => $anchor): ?>
          <?php
          $ids = $isOverview && $group === 'Running the shop'
            ? ['customer-updates', 'reports']
            : $docGroups[$group];
          ?>
          <section id="<?= $escape($anchor) ?>" class="mb-4">
            <h2><?= $escape($group) ?></h2>
            <ul class="repair-docs-index list-unstyled mb-0">
              <?php foreach ($ids as $id): ?>
                <li<?= $isOverview && isset($overviewAnchors[$id]) ? ' id="' . $escape($overviewAnchors[$id]) . '"' : '' ?>>
                  <a class="d-flex align-items-center justify-content-between gap-3" href="/<?= $escape($id) ?>">
                    <div<?= $isOverview && $id === 'complete-repairs' ? ' id="items"' : '' ?>>
                      <h3><?= $escape($docPages[$id]['label']) ?></h3>
                      <p class="mb-0"><?= $escape($docPages[$id]['intro']) ?></p>
                    </div>
                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
            <?php if ($isOverview && $group === 'Running the shop'): ?>
              <a class="how-guide-link" href="/repairpos-guides#dashboard">Browse all shop guides <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            <?php endif; ?>
          </section>
        <?php endforeach; ?>
      <?php endif; ?>

      <nav class="repair-docs-pagination d-flex flex-wrap justify-content-between gap-3 pt-4" aria-label="Guide pagination">
        <?php if ($previous): ?>
          <a class="btn btn-outline-light text-start" rel="prev" href="/<?= $escape($previous) ?>">
            <span class="d-block small"><i class="bi bi-arrow-left" aria-hidden="true"></i> Previous</span>
            <?= $escape($docPages[$previous]['label']) ?>
          </a>
        <?php endif; ?>
        <?php if ($next): ?>
          <a class="btn btn-outline-light ms-auto text-end" rel="next" href="/<?= $escape($next) ?>">
            <span class="d-block small">Next <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
            <?= $escape($docPages[$next]['label']) ?>
          </a>
        <?php endif; ?>
      </nav>
    </article>

    <aside class="col-lg-2 repair-docs-sidebar repair-docs-aside" aria-label="Guide links and support">
      <nav class="d-none d-lg-block mb-4" aria-label="On this page">
        <h2>On this page</h2>
        <ul class="list-unstyled mb-0">
          <?php foreach ($contents as $anchor => $label): ?>
            <li><a href="#<?= $escape($anchor) ?>"><?= $escape($label) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>
      <h2>More help</h2>
      <ul class="list-unstyled mb-0">
        <li><a href="/contact" data-cta-type="enquiry" data-cta-placement="guide_sidebar">Contact us</a></li>
        <li><a href="/contact?intent=demo" data-cta-type="demo" data-cta-placement="guide_sidebar">Book a demo</a></li>
      </ul>
    </aside>
  </div>
</main>

<?php include __DIR__ . '/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
