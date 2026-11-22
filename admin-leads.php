<?php
require_once __DIR__ . '/includes/marketing.php';
$disableMarketing = true;
$pageTitle = 'Leads | RepairPOS'; $pageDescription = 'Private lead management';
header('X-Robots-Tag: noindex, nofollow'); header('X-Frame-Options: DENY'); header('Referrer-Policy: no-referrer'); header('X-Content-Type-Options: nosniff');
rp_session();
$error = ''; $notice = '';
$configured = rp_env('ADMIN_PASSWORD_HASH') !== '' && rp_env('DB_PATH') !== '';
if (rp_env('ENV', 'production') === 'production' && !rp_https()) { http_response_code(403); exit('Use HTTPS to access lead management.'); }
if (!$configured) { http_response_code(503); $error = 'Lead management is not configured. See the private deployment instructions.'; }
$authenticated = $configured && !empty($_SESSION['admin']) && ($_SESSION['admin_last'] ?? 0) > time() - 1800;
if (!$authenticated) unset($_SESSION['admin']);
try {
    if ($configured && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        if (!rp_check_csrf($_POST['csrf'] ?? null)) throw new InvalidArgumentException('Your session expired. Reload and try again.');
        $action = $_POST['action'] ?? '';
        if ($action === 'login' && !$authenticated) {
            $db = rp_db();
            $bucket = hash_hmac('sha256', $_SERVER['REMOTE_ADDR'] ?? 'unknown', rp_env('ADMIN_PASSWORD_HASH'));
            $db->prepare('DELETE FROM login_attempts WHERE occurred_at < ?')->execute([time() - 900]);
            $q = $db->prepare('SELECT COUNT(*) FROM login_attempts WHERE bucket = ?'); $q->execute([$bucket]);
            if ((int)$q->fetchColumn() >= 5) throw new InvalidArgumentException('Too many attempts. Try again in 15 minutes.');
            $db->prepare('INSERT INTO login_attempts(bucket, occurred_at) VALUES (?, ?)')->execute([$bucket, time()]);
            $user = is_string($_POST['username'] ?? null) ? $_POST['username'] : '';
            $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
            $validPassword = password_verify($password, rp_env('ADMIN_PASSWORD_HASH'));
            if (!$validPassword || !hash_equals(rp_env('ADMIN_USER', 'admin'), $user)) throw new InvalidArgumentException('Sign-in details were not recognised.');
            session_regenerate_id(true); $_SESSION['admin'] = true; $_SESSION['admin_last'] = time(); $_SESSION['csrf'] = bin2hex(random_bytes(32));
            $db->prepare('DELETE FROM login_attempts WHERE bucket = ?')->execute([$bucket]);
            header('Location: /admin-leads', true, 303); exit;
        }
        if ($authenticated) {
            $id = is_string($_POST['id'] ?? null) ? $_POST['id'] : '';
            if ($action === 'logout') { unset($_SESSION['admin'], $_SESSION['admin_last']); session_regenerate_id(true); }
            elseif ($action === 'update') { rp_update_stage($id, $_POST); $_SESSION['admin_notice'] = 'Lead updated. Existing milestone IDs and times are preserved.'; }
            elseif ($action === 'notify') { rp_notify($id); $_SESSION['admin_notice'] = 'Notification attempt finished. Check its status below.'; }
            elseif ($action === 'clear-marketing') {
                rp_db()->prepare('UPDATE leads SET attribution = ?, consent = ?, updated_at = ? WHERE id = ?')->execute(['{}', rp_json(['v' => 1, 'analytics' => false, 'ads' => false, 'at' => time()]), rp_now(), $id]);
                $_SESSION['admin_notice'] = 'Marketing data cleared. This lead is excluded from future conversion exports.';
            }
            elseif ($action === 'delete' && ($_POST['confirm_delete'] ?? '') === '1') {
                rp_db()->prepare('DELETE FROM leads WHERE id = ?')->execute([$id]); $_SESSION['admin_notice'] = 'Lead and milestone records deleted.';
            }
            header('Location: /admin-leads', true, 303); exit;
        }
    }
    if ($authenticated) {
        $_SESSION['admin_last'] = time();
        $notice = $_SESSION['admin_notice'] ?? ''; unset($_SESSION['admin_notice']);
        $leads = rp_db()->query('SELECT * FROM leads ORDER BY created_at DESC')->fetchAll();
        $milestones = rp_db()->query('SELECT * FROM milestones ORDER BY occurred_at')->fetchAll();
        $filters = [];
        foreach (['source', 'campaign', 'industry', 'stage', 'from', 'to'] as $field) $filters[$field] = rp_text($_GET[$field] ?? '', 150);
        $leads = array_values(array_filter($leads, static function ($lead) use ($filters) {
            $attr = rp_decode($lead['attribution']); $touch = $attr['analytics']['first'] ?? [];
            foreach (['source' => $touch['source'] ?? 'unknown', 'campaign' => $touch['utm_campaign'] ?? '', 'industry' => $lead['industry'], 'stage' => $lead['stage']] as $key => $value) {
                if ($filters[$key] !== '' && stripos($value, $filters[$key]) === false) return false;
            }
            $date = substr($lead['created_at'], 0, 10);
            return ($filters['from'] === '' || $date >= $filters['from']) && ($filters['to'] === '' || $date <= $filters['to']);
        }));
        $download = $_GET['export'] ?? '';
        if (in_array($download, ['leads', 'offline', 'enhanced'], true)) {
            if ($download === 'enhanced' && rp_env('ENHANCED_EXPORT') !== '1') throw new InvalidArgumentException('Enhanced conversion export is disabled until its account setup is complete.');
            header('Content-Type: text/csv; charset=UTF-8'); header('Content-Disposition: attachment; filename="repairpos-' . $download . '-' . gmdate('Y-m-d') . '.csv"');
            $out = fopen('php://output', 'w');
            if ($download === 'leads') {
                $columns = ['lead_id', 'created_at_utc', 'updated_at_utc', 'name', 'business', 'email', 'phone', 'business_category', 'intent', 'stage', 'notification_status', 'first_source', 'first_medium', 'first_campaign', 'first_content', 'first_term', 'first_landing_page', 'first_referrer', 'latest_source', 'latest_medium', 'latest_campaign', 'latest_landing_page', 'plan', 'mrr', 'currency', 'converted_at_utc', 'qualified_at_utc', 'demo_confirmed_at_utc', 'analytics_consent', 'ads_consent'];
                rp_csv_row($out, $columns);
                $byLead = []; foreach ($milestones as $m) $byLead[$m['lead_id']][$m['event']] = $m['occurred_at'];
                foreach ($leads as $lead) {
                    $attr = rp_decode($lead['attribution']); $first = $attr['analytics']['first'] ?? []; $last = $attr['analytics']['latest'] ?? []; $consent = rp_decode($lead['consent']);
                    rp_csv_row($out, [$lead['id'], $lead['created_at'], $lead['updated_at'], $lead['name'], $lead['business'], $lead['email'], $lead['phone'], $lead['industry'], $lead['intent'], $lead['stage'], $lead['notification_status'], $first['source'] ?? 'unknown', $first['medium'] ?? '', $first['utm_campaign'] ?? '', $first['utm_content'] ?? '', $first['utm_term'] ?? '', $first['landing_page'] ?? '', $first['referrer'] ?? '', $last['source'] ?? '', $last['medium'] ?? '', $last['utm_campaign'] ?? '', $last['landing_page'] ?? '', $lead['plan'], $lead['mrr_minor'] === null ? '' : number_format($lead['mrr_minor'] / 100, 2, '.', ''), $lead['currency'], $lead['converted_at'], $byLead[$lead['id']]['qualify_lead'] ?? '', $byLead[$lead['id']]['demo_booked'] ?? '', !empty($consent['analytics']) ? 'granted' : 'denied', !empty($consent['ads']) ? 'granted' : 'denied']);
                }
            } else {
                rp_csv_row($out, ['order_id', 'lead_id', 'conversion_name', 'conversion_time', 'conversion_value', 'currency', 'gclid', 'gbraid', 'wbraid', 'ad_user_data', 'ad_personalization', 'hashed_email']);
                foreach (rp_offline_rows($leads, $milestones, $download === 'enhanced') as $row) rp_csv_row($out, $row);
            }
            fclose($out); exit;
        }
        $selectedId = is_string($_GET['lead'] ?? null) ? $_GET['lead'] : '';
        $selected = $selectedId !== '' ? rp_lead($selectedId) : null;
    }
} catch (InvalidArgumentException $e) { $error = $e->getMessage();
} catch (Throwable $e) { http_response_code(503); $error = 'Lead management is unavailable. Check the private database and server configuration.'; }
?>
<!DOCTYPE html><html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body class="d-flex flex-column min-vh-100">
<?php include __DIR__ . '/partials/header.php'; ?>
<main class="container px-4 px-lg-5 py-5 flex-grow-1">
  <h1 class="mb-4">RepairPOS leads</h1>
  <?php if ($error): ?><div class="alert alert-danger"><?= rp_escape($error) ?></div><?php endif; ?>
  <?php if ($notice): ?><div class="alert alert-success"><?= rp_escape($notice) ?></div><?php endif; ?>
  <?php if (!$authenticated && $configured): ?>
  <form method="post" class="pricing-card col-lg-5">
    <input type="hidden" name="csrf" value="<?= rp_escape(rp_csrf()) ?>"><input type="hidden" name="action" value="login">
    <label class="form-label" for="username">Username</label><input class="form-control mb-3" name="username" id="username" autocomplete="username" required>
    <label class="form-label" for="password">Password</label><input class="form-control mb-3" type="password" name="password" id="password" autocomplete="current-password" required>
    <button class="btn btn-primary">Sign in</button>
  </form>
  <?php elseif ($authenticated && isset($leads)): ?>
  <form method="post" class="mb-4"><input type="hidden" name="csrf" value="<?= rp_escape(rp_csrf()) ?>"><button class="btn btn-outline-light" name="action" value="logout">Sign out</button></form>
  <form method="get" class="row g-3 mb-4">
    <?php foreach (['source' => 'Original source', 'campaign' => 'Original campaign', 'industry' => 'Business category', 'stage' => 'Current stage', 'from' => 'Created from (UTC)', 'to' => 'Created to (UTC)'] as $key => $label): ?>
    <div class="col-md-4"><label class="form-label" for="filter-<?= $key ?>"><?= $label ?></label><input class="form-control" type="<?= in_array($key, ['from','to']) ? 'date' : 'text' ?>" name="<?= $key ?>" id="filter-<?= $key ?>" value="<?= rp_escape($filters[$key]) ?>"></div>
    <?php endforeach; ?><div class="col-12 d-flex gap-2"><button class="btn btn-primary">Filter</button><a class="btn btn-outline-light" href="/admin-leads">Clear</a></div>
  </form>
  <div class="d-flex flex-wrap gap-2 mb-3">
    <?php foreach (['leads' => 'Export leads', 'offline' => 'Export Ads conversions'] + (rp_env('ENHANCED_EXPORT') === '1' ? ['enhanced' => 'Export enhanced conversions'] : []) as $type => $label): ?>
    <a class="btn btn-outline-light" href="?<?= rp_escape(http_build_query($filters + ['export' => $type])) ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </div>
  <p class="text-muted-custom">Exports follow these filters and include private customer data. Import conversion files manually using the documented Data Manager field mapping. All times are UTC.</p>
  <?php
    $included = array_fill_keys(array_column($leads, 'id'), true); $counts = ['qualify_lead' => 0, 'demo_booked' => 0, 'close_convert_lead' => 0];
    foreach ($milestones as $m) if (isset($included[$m['lead_id']], $counts[$m['event']])) $counts[$m['event']]++;
    $revenue = [];
    foreach ($leads as $lead) if ($lead['stage'] === 'Won') { $a = rp_decode($lead['attribution']); $key = ($a['analytics']['first']['source'] ?? 'unknown') . ' / ' . $lead['currency']; $revenue[$key] = ($revenue[$key] ?? 0) + $lead['mrr_minor']; }
  ?>
  <p><?= count($leads) ?> enquiries · <?= $counts['qualify_lead'] ?> qualified · <?= $counts['demo_booked'] ?> confirmed demos · <?= $counts['close_convert_lead'] ?> customers acquired</p>
  <?php if ($revenue): ?><p>Current MRR by original source: <?php foreach ($revenue as $label => $minor): ?><span class="me-3"><?= rp_escape($label) ?>: <?= number_format($minor / 100, 2) ?></span><?php endforeach; ?></p><?php endif; ?>
  <?php if ($selected): $a = rp_decode($selected['attribution']); ?>
  <section class="pricing-card mb-4" aria-labelledby="lead-title">
    <h2 class="h4" id="lead-title"><?= rp_escape($selected['business']) ?></h2>
    <p><?= rp_escape($selected['name']) ?> · <?= rp_escape($selected['email']) ?> · <?= rp_escape($selected['phone']) ?></p>
    <p><?= nl2br(rp_escape($selected['message'])) ?></p>
    <p class="small">Lead <?= rp_escape($selected['id']) ?> · <?= rp_escape($selected['industry']) ?> · <?= rp_escape(rp_intents()[$selected['intent']] ?? '') ?> · Email notification: <?= rp_escape($selected['notification_status']) ?></p>
    <form method="post" class="row g-3">
      <input type="hidden" name="csrf" value="<?= rp_escape(rp_csrf()) ?>"><input type="hidden" name="id" value="<?= rp_escape($selected['id']) ?>"><input type="hidden" name="action" value="update">
      <div class="col-md-4"><label class="form-label" for="stage">Sales stage</label><select class="form-select" name="stage" id="stage"><?php foreach (rp_stages() as $stage): ?><option <?= $stage === $selected['stage'] ? 'selected' : '' ?>><?= $stage ?></option><?php endforeach; ?></select></div>
      <div class="col-md-4"><label class="form-label" for="demo-confirmed">Booking confirmed at (UTC)</label><input class="form-control" type="datetime-local" name="demo_confirmed_at" id="demo-confirmed"><div class="form-text text-muted-custom">When the appointment was agreed, not the future demo time.</div></div>
      <div class="col-md-4"><label class="form-label" for="converted">First payment at (UTC)</label><input class="form-control" type="datetime-local" name="converted_at" id="converted" value="<?= rp_escape(substr($selected['converted_at'] ?? '', 0, 16)) ?>"></div>
      <?php foreach (['plan' => 'Subscription plan', 'mrr' => 'Monthly recurring revenue', 'currency' => 'Currency (e.g. USD)', 'first_payment' => 'Actual first payment (optional)'] as $key => $label): ?>
      <div class="col-md-3"><label class="form-label" for="edit-<?= $key ?>"><?= $label ?></label><input class="form-control" id="edit-<?= $key ?>" name="<?= $key ?>" value="<?= rp_escape($key === 'mrr' ? ($selected['mrr_minor'] === null ? '' : number_format($selected['mrr_minor'] / 100, 2, '.', '')) : ($selected[$key] ?? '')) ?>"></div>
      <?php endforeach; ?>
      <div class="col-12"><label><input class="form-check-input me-2" type="checkbox" name="confirmed" value="1">I confirm this lead meets our qualification criteria, has an agreed demo appointment, or has actually become a paying customer, as applicable.</label></div>
      <div class="col-12"><button class="btn btn-primary">Save lead</button></div>
    </form>
    <details class="mt-4"><summary>Recorded attribution and stage history</summary><pre class="small mt-3 text-white text-wrap"><?= rp_escape(json_encode($a, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) ?></pre>
      <?php $q = rp_db()->prepare('SELECT stage, occurred_at FROM stage_history WHERE lead_id = ? ORDER BY id'); $q->execute([$selected['id']]); foreach ($q as $history): ?><p class="small mb-1"><?= rp_escape($history['occurred_at'] . ' — ' . $history['stage']) ?></p><?php endforeach; ?>
    </details>
    <form method="post" class="d-flex flex-wrap align-items-center gap-3 mt-4">
      <input type="hidden" name="csrf" value="<?= rp_escape(rp_csrf()) ?>"><input type="hidden" name="id" value="<?= rp_escape($selected['id']) ?>">
      <?php if ($selected['notification_status'] !== 'sent'): ?><button class="btn btn-outline-light" name="action" value="notify">Retry notification</button><?php endif; ?>
      <button class="btn btn-outline-light" name="action" value="clear-marketing">Clear marketing data</button>
      <label><input type="checkbox" class="form-check-input me-2" name="confirm_delete" value="1">Confirm deletion</label><button class="btn btn-outline-light" name="action" value="delete">Delete lead</button>
    </form>
  </section>
  <?php endif; ?>
  <div class="table-responsive"><table class="table rp-leads-table"><thead><tr><th>Created (UTC)</th><th>Business</th><th>Category</th><th>Original source / campaign</th><th>Stage</th><th>Notification</th></tr></thead><tbody>
    <?php foreach (array_slice($leads, 0, 200) as $lead): $a = rp_decode($lead['attribution']); $first = $a['analytics']['first'] ?? []; ?>
    <tr><td><?= rp_escape(substr($lead['created_at'], 0, 10)) ?></td><td><a href="?lead=<?= rp_escape($lead['id']) ?>"><?= rp_escape($lead['business']) ?></a></td><td><?= rp_escape($lead['industry']) ?></td><td><?= rp_escape(($first['source'] ?? 'unknown') . ' / ' . ($first['utm_campaign'] ?? '')) ?></td><td><?= rp_escape($lead['stage']) ?></td><td><?= rp_escape($lead['notification_status']) ?></td></tr>
    <?php endforeach; ?>
  </tbody></table></div><p class="small text-muted-custom">Showing up to 200 leads. Exports include all matching leads. Milestone totals reflect events recorded for this enquiry cohort; MRR includes only current Won leads. Visitors without measurement consent appear as unknown.</p>
  <?php endif; ?>
</main>
<?php include __DIR__ . '/partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
