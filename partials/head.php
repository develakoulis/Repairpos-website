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

  <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-YVQZTXT6XD"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-YVQZTXT6XD');
</script>

  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <meta name="description" content="<?= $pageDescription ?? 'RepairPOS software for repair businesses.' ?>" />

  <title><?= $pageTitle ?? 'RepairPOS' ?></title>

  <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>" />

  <link rel="icon" type="image/x-icon" href="/assets/favicon.ico" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

<link href="/css/styles.css" rel="stylesheet" />
</head>
