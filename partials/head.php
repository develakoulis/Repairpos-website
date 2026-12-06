<?php
// Use the PHP page path so query strings and rewritten URLs share one canonical.
$canonicalPath = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
if (basename($canonicalPath) === 'index.php') {
  $canonicalPath = substr($canonicalPath, 0, -strlen('index.php'));
} else {
  $canonicalPath = preg_replace('/\.php$/', '', $canonicalPath);
}
$canonicalUrl = 'https://repairpos.co' . $canonicalPath;
?>
<head>

  <?php if (empty($disableMarketing)): ?>
  <?php
    require_once __DIR__ . '/../includes/marketing.php';
    $marketingConfig = rp_tracking_config() + ['pagePath' => rp_page_path($canonicalPath) ?: '/privacy', 'attributionDays' => (int)rp_env('ATTRIBUTION_DAYS', '90')];
  ?>
  <script>window.repairposConfig = <?= json_encode($marketingConfig, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
  <script src="/js/marketing.js?v=<?= filemtime(__DIR__ . '/../js/marketing.js') ?>"></script>
  <?php endif; ?>

  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <meta name="description" content="<?= $pageDescription ?? 'RepairPOS software for repair businesses.' ?>" />

  <title><?= $pageTitle ?? 'RepairPOS' ?></title>

  <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>" />

  <link rel="icon" type="image/x-icon" href="/assets/favicon.ico" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

<link href="/css/styles.css?v=<?= filemtime(__DIR__ . '/../css/styles.css') ?>" rel="stylesheet" />
</head>
