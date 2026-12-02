<?php
// Shared PHP helpers; no external services or credentials are required to save a lead.
function rp_env($key, $default = '') {
    $value = getenv('REPAIRPOS_' . $key);
    return $value === false ? $default : $value;
}
function rp_tracking_config() {
    $ids = require __DIR__ . '/tracking-config.php';
    $adsId = rp_env('ADS_ID', $ids['google_ads_id']);
    $adsLabel = rp_env('ADS_LABEL', $ids['google_ads_label']);
    $ga4Id = rp_env('GA4_ID', $ids['ga4_id']);
    $gtmId = rp_env('GTM_ID');
    // Direct Ads and GTM are mutually exclusive, including incomplete Ads setup.
    $direct = $adsId !== '' || $adsLabel !== '' || $gtmId === '';
    return [
        'trackingMode' => $direct ? 'direct' : 'gtm',
        'gtmId' => preg_match('/^GTM-[A-Z0-9]+$/', $gtmId) ? $gtmId : '',
        'adsId' => preg_match('/^AW-[0-9]+$/', $adsId) ? $adsId : '',
        'adsLabel' => preg_match('/^[A-Za-z0-9_-]{1,150}$/', $adsLabel) ? $adsLabel : '',
        'ga4Id' => preg_match('/^G-[A-Z0-9]+$/', $ga4Id) ? $ga4Id : '',
    ];
}
function rp_escape($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function rp_now() { return gmdate('Y-m-d\TH:i:s\Z'); }
function rp_https() { return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || rp_env('HTTPS') === '1'; }
function rp_session() {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    ini_set('session.use_strict_mode', '1');
    session_name('repairpos_session');
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => rp_https(), 'httponly' => true, 'samesite' => 'Lax']);
    session_start();
    header('Cache-Control: private, no-store');
}
function rp_csrf() {
    rp_session();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function rp_check_csrf($token) {
    return is_string($token) && hash_equals(rp_csrf(), $token);
}
function rp_db_path() {
    $path = rp_env('DB_PATH');
    // cPanel deploys into public_html; keep runtime data beside it, never inside it.
    return $path !== '' ? $path : dirname(__DIR__, 2) . '/repairpos-private/leads.sqlite';
}
function rp_db() {
    static $db;
    if ($db) return $db;
    $path = rp_db_path();
    if ($path === '' || $path[0] !== '/') throw new RuntimeException('Set an absolute REPAIRPOS_DB_PATH outside the public web directory.');
    $oldMask = umask(0077);
    try {
        $parent = dirname($path);
        // Resolve before creating anything: neither the database nor its parent may be public.
        $ancestor = $parent;
        while (!is_dir($ancestor) && dirname($ancestor) !== $ancestor) $ancestor = dirname($ancestor);
        $resolved = realpath($ancestor);
        $roots = [realpath(__DIR__ . '/..'), realpath($_SERVER['DOCUMENT_ROOT'] ?? __DIR__ . '/..')];
        foreach ($roots as $root) {
            if ($root && ($resolved === $root || strpos($resolved . '/', $root . '/') === 0)) throw new RuntimeException('Database directory is public.');
        }
        if (!is_dir($parent) && !mkdir($parent, 0700, true)) throw new RuntimeException('Cannot create private database directory.');
        $realParent = realpath($parent);
        foreach ($roots as $root) {
            $target = file_exists($path) ? realpath($path) : $realParent . '/' . basename($path);
            if ($root && ($target === $root || strpos($target, $root . '/') === 0)) throw new RuntimeException('Database file is public.');
        }
        $connection = new PDO('sqlite:' . $path, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
        chmod($path, 0600);
        $connection->exec('PRAGMA foreign_keys = ON; PRAGMA busy_timeout = 5000;');
        $connection->exec(file_get_contents(__DIR__ . '/../migrations/001_leads.sql'));
        $db = $connection;
    } finally { umask($oldMask); }
    return $db;
}
function rp_json($value) { return json_encode($value, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR); }
function rp_decode($value) {
    if (!is_string($value) || strlen($value) > 16000) return [];
    $data = json_decode($value, true);
    return is_array($data) ? $data : [];
}
function rp_consent($cookie = null) {
    $data = rp_decode($cookie ?? ($_COOKIE['rp_consent'] ?? ''));
    $valid = ($data['v'] ?? null) === 1 && is_numeric($data['at'] ?? null) && $data['at'] > time() - 180 * 86400 && $data['at'] <= time() + 300;
    return ['v' => 1, 'analytics' => $valid && ($data['analytics'] ?? false) === true, 'ads' => $valid && ($data['ads'] ?? false) === true, 'at' => $valid ? (int)$data['at'] : null];
}
function rp_text($value, $max = 150) {
    return is_string($value) ? substr(trim(preg_replace('/[\x00-\x1F\x7F]/', '', $value)), 0, $max) : '';
}
function rp_page_path($value) {
    $path = parse_url(rp_text($value, 500), PHP_URL_PATH);
    if (!is_string($path)) return '';
    if ($path === '/') return '/';
    $relative = trim($path, '/');
    if (!preg_match('~^[a-z0-9/-]+$~', $relative)) return '';
    if (preg_match('~^(admin-leads|send-contact|privacy)$~', $relative)) return '';
    $base = realpath(__DIR__ . '/..');
    $file = realpath($base . '/' . $relative . '.php');
    if (!$file) $file = realpath($base . '/' . $relative . '/index.php');
    return $file && strpos($file, $base . '/') === 0 ? '/' . $relative : '';
}
function rp_touch($touch, $ads = false) {
    if (!is_array($touch) || !is_numeric($touch['at'] ?? null)) return [];
    $ttl = max(1, min(90, (int)rp_env('ATTRIBUTION_DAYS', '90'))) * 86400;
    if ($touch['at'] < time() - $ttl || $touch['at'] > time() + 300) return [];
    $clean = ['at' => (int)$touch['at'], 'landing_page' => rp_page_path($touch['landing_page'] ?? '')];
    if ($ads) {
        foreach (['gclid', 'gbraid', 'wbraid'] as $key) {
            $value = rp_text($touch[$key] ?? '', 500);
            if ($value !== '' && preg_match('/^[A-Za-z0-9_-]{1,500}$/', $value)) $clean[$key] = $value;
        }
    } else {
        foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'] as $key) $clean[$key] = rp_text($touch[$key] ?? '', 150);
        $host = parse_url(rp_text($touch['referrer'] ?? '', 500), PHP_URL_HOST);
        $clean['referrer'] = $host && preg_match('/^[a-z0-9.-]+$/i', $host) ? strtolower($host) : '';
        $clean['source'] = $clean['utm_source'] ?: ($clean['referrer'] ?: 'direct');
        $clean['medium'] = $clean['utm_medium'] ?: ($clean['referrer'] ? 'referral' : 'none');
    }
    return $clean;
}
function rp_attribution($raw, $consent) {
    $data = rp_decode($raw);
    $clean = [];
    foreach (['analytics', 'ads'] as $category) {
        if (!$consent[$category]) continue;
        foreach (['first', 'latest'] as $touch) {
            $value = rp_touch($data[$category][$touch] ?? [], $category === 'ads');
            if ($value) $clean[$category][$touch] = $value;
        }
    }
    return $clean;
}
function rp_intents() { return ['demo' => 'Request a demo', 'trial' => 'Request a free trial', 'enquiry' => 'General enquiry']; }
function rp_industries() { return ['Dry cleaning', 'Shoe repair', 'Bag or leather repair', 'Tailoring or alterations', 'Computer repair', 'iPhone or phone repair', 'Watch repair', 'Jewellery repair', 'Bike repair', 'Other repair business']; }
function rp_stages() { return ['New', 'Contacted', 'Qualified', 'Demo Booked', 'Trial', 'Won', 'Lost']; }
function rp_lead($id) {
    $q = rp_db()->prepare('SELECT * FROM leads WHERE id = ?'); $q->execute([$id]); return $q->fetch();
}
function rp_milestone($db, $id, $event, $when, $value = null, $currency = null) {
    $q = $db->prepare('INSERT OR IGNORE INTO milestones(id, lead_id, event, occurred_at, value_minor, currency) VALUES (?, ?, ?, ?, ?, ?)');
    $q->execute([$id . ':' . $event, $id, $event, $when, $value, $currency]);
}
function rp_create_lead($input, $consent) {
    $db = rp_db();
    $token = $input['submission_key'] ?? '';
    if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/', $token)) throw new InvalidArgumentException('Please reload the form and try again.');
    $key = hash('sha256', $token);
    $q = $db->prepare('SELECT id FROM leads WHERE submission_key = ?'); $q->execute([$key]);
    if ($id = $q->fetchColumn()) return ['id' => $id, 'created' => false];
    $fields = [];
    foreach (['name' => 120, 'business' => 160, 'email' => 254, 'phone' => 50, 'industry' => 100, 'message' => 5000, 'intent' => 20] as $field => $limit) {
        if (!is_string($input[$field] ?? '') || strlen($input[$field] ?? '') > $limit) throw new InvalidArgumentException('Please check the length of your details.');
        $fields[$field] = $field === 'message' ? trim($input[$field] ?? '') : rp_text($input[$field] ?? '', $limit);
    }
    foreach (['name', 'business', 'email', 'message'] as $field) if ($fields[$field] === '') throw new InvalidArgumentException('Please complete all required fields.');
    if (!filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) throw new InvalidArgumentException('Please enter a valid email address.');
    if (!isset(rp_intents()[$fields['intent']])) throw new InvalidArgumentException('Please choose an enquiry type.');
    if ($fields['industry'] !== '' && !in_array($fields['industry'], rp_industries(), true)) throw new InvalidArgumentException('Please choose a business type from the list.');
    $id = bin2hex(random_bytes(16)); $now = rp_now();
    $db->beginTransaction();
    try {
        $q = $db->prepare('INSERT INTO leads(id, submission_key, name, business, email, phone, industry, message, intent, attribution, consent, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $q->execute([$id, $key, $fields['name'], $fields['business'], $fields['email'], $fields['phone'], $fields['industry'], $fields['message'], $fields['intent'], rp_json(rp_attribution($input['attribution'] ?? '', $consent)), rp_json($consent), $now, $now]);
        rp_milestone($db, $id, 'generate_lead', $now);
        $db->prepare('INSERT INTO stage_history(lead_id, stage, occurred_at) VALUES (?, ?, ?)')->execute([$id, 'New', $now]);
        $db->commit();
    } catch (Throwable $e) {
        $db->rollBack();
        // A concurrent retry of the same form must return the existing lead.
        $q = $db->prepare('SELECT id FROM leads WHERE submission_key = ?'); $q->execute([$key]);
        if ($existing = $q->fetchColumn()) return ['id' => $existing, 'created' => false];
        throw $e;
    }
    return ['id' => $id, 'created' => true];
}
function rp_date($value) {
    if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $value)) throw new InvalidArgumentException('Enter the confirmed date and time in UTC.');
    $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $value, new DateTimeZone('UTC'));
    if (!$date || $date->format('Y-m-d\TH:i') !== $value) throw new InvalidArgumentException('Invalid date.');
    return $date->format('Y-m-d\TH:i:s\Z');
}
function rp_money($value, $required = false) {
    if ($value === '' && !$required) return null;
    if (!is_string($value) || !preg_match('/^\d{1,8}(\.\d{1,2})?$/', $value)) throw new InvalidArgumentException('Enter an amount with up to two decimal places.');
    $parts = explode('.', $value);
    return (int)$parts[0] * 100 + (int)str_pad($parts[1] ?? '', 2, '0');
}
function rp_update_stage($id, $input) {
    $stage = $input['stage'] ?? '';
    if (!in_array($stage, rp_stages(), true)) throw new InvalidArgumentException('Invalid sales stage.');
    $db = rp_db(); $now = rp_now();
    $db->beginTransaction();
    try {
        $lead = rp_lead($id);
        if (!$lead) throw new InvalidArgumentException('Lead not found.');
        $event = ['Qualified' => 'qualify_lead', 'Demo Booked' => 'demo_booked', 'Won' => 'close_convert_lead'][$stage] ?? null;
        $q = $db->prepare('SELECT occurred_at FROM milestones WHERE lead_id = ? AND event = ?'); $q->execute([$id, $event]);
        $existing = $q->fetchColumn();
        if ($event && !$existing && ($input['confirmed'] ?? '') !== '1') throw new InvalidArgumentException('Confirm that this milestone has actually happened.');
        $when = $now; $value = null; $currency = $lead['currency']; $plan = $lead['plan']; $mrr = $lead['mrr_minor']; $converted = $lead['converted_at'];
        if ($stage === 'Demo Booked' && !$existing) $when = rp_date($input['demo_confirmed_at'] ?? '');
        if ($stage === 'Won') {
            $plan = rp_text($input['plan'] ?? '', 100);
            $currency = strtoupper(rp_text($input['currency'] ?? '', 3));
            $mrr = rp_money($input['mrr'] ?? '', true);
            if ($plan === '' || !preg_match('/^[A-Z]{3}$/', $currency) || $mrr <= 0) throw new InvalidArgumentException('A paying customer needs a plan, positive MRR and a three-letter currency.');
            if (!$existing) {
                $converted = rp_date($input['converted_at'] ?? ''); $when = $converted;
                $value = rp_money($input['first_payment'] ?? '');
            }
        }
        if ($when > $now) throw new InvalidArgumentException('Use the time the booking was confirmed or payment occurred, not a future appointment date.');
        $db->prepare('UPDATE leads SET stage = ?, plan = ?, mrr_minor = ?, currency = ?, converted_at = ?, updated_at = ? WHERE id = ?')->execute([$stage, $plan, $mrr, $currency, $converted, $now, $id]);
        if ($stage !== $lead['stage']) $db->prepare('INSERT INTO stage_history(lead_id, stage, occurred_at) VALUES (?, ?, ?)')->execute([$id, $stage, $now]);
        if ($event) rp_milestone($db, $id, $event, $when, $value, $value !== null ? $currency : null);
        $db->commit();
    } catch (Throwable $e) { $db->rollBack(); throw $e; }
}
function rp_notify($id) {
    $lead = rp_lead($id);
    if (!$lead || $lead['notification_status'] === 'sent') return;
    $status = 'failed';
    try {
        $to = rp_env('NOTIFY_EMAIL', 'hello@repairpos.co');
        if (!filter_var($to, FILTER_VALIDATE_EMAIL) || !filter_var($lead['email'], FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Invalid notification address.');
        $body = '<h2>New RepairPOS enquiry</h2>';
        foreach (['id', 'intent', 'name', 'business', 'email', 'phone', 'industry', 'message'] as $key) $body .= '<p><strong>' . ucfirst($key) . ':</strong> ' . nl2br(rp_escape($lead[$key])) . '</p>';
        // cPanel provides local mail delivery without separate SMTP credentials or PHPMailer.
        // An explicitly configured SMTP account keeps using the existing SMTP transport.
        $transport = rp_env('MAIL_TRANSPORT', rp_env('SMTP_USER') !== '' || rp_env('SMTP_PASSWORD') !== '' ? 'smtp' : 'mail');
        if ($transport === 'mail') {
            $from = rp_env('MAIL_FROM', 'hello@repairpos.co');
            if (!filter_var($from, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Invalid sender address.');
            $headers = ['From' => 'RepairPOS <' . $from . '>', 'Reply-To' => $lead['email'], 'MIME-Version' => '1.0', 'Content-Type' => 'text/html; charset=UTF-8', 'Content-Transfer-Encoding' => 'base64'];
            if (!mail($to, 'New RepairPOS enquiry', chunk_split(base64_encode($body)), $headers, '-f' . escapeshellarg($from))) throw new RuntimeException('Local mail delivery failed.');
        } elseif ($transport === 'smtp') {
            $path = rp_env('MAILER_PATH', __DIR__ . '/../pos/PHPMailer');
            foreach (['PHPMailer', 'SMTP', 'Exception'] as $file) {
                if (!is_file($path . '/' . $file . '.php')) throw new RuntimeException('Mailer unavailable.');
                require_once $path . '/' . $file . '.php';
            }
            if (rp_env('SMTP_PASSWORD') === '' || rp_env('SMTP_USER') === '') throw new RuntimeException('SMTP not configured.');
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            $mail->SMTPDebug = 0;
            $mail->isSMTP(); $mail->Host = rp_env('SMTP_HOST', 'smtp.gmail.com'); $mail->SMTPAuth = true;
            $mail->Username = rp_env('SMTP_USER'); $mail->Password = rp_env('SMTP_PASSWORD');
            $mail->SMTPSecure = rp_env('SMTP_SECURITY', 'ssl'); $mail->Port = (int)rp_env('SMTP_PORT', '465');
            $mail->CharSet = 'UTF-8';
            $mail->setFrom(rp_env('SMTP_FROM', rp_env('SMTP_USER')), 'RepairPOS');
            $mail->addAddress($to);
            $mail->addReplyTo($lead['email'], $lead['name']);
            $mail->isHTML(true); $mail->Subject = 'New RepairPOS Enquiry from ' . $lead['business'];
            $mail->Body = $body; $mail->AltBody = strip_tags(str_replace('</p>', "\n", $body)); $mail->send();
        } else { throw new RuntimeException('Unknown mail transport.'); }
        $status = 'sent';
    } catch (Throwable $e) { error_log('RepairPOS notification failed; inspect private configuration. Lead: ' . $id); }
    rp_db()->prepare('UPDATE leads SET notification_status = ? WHERE id = ?')->execute([$status, $id]);
}
function rp_csv_cell($value) {
    $value = (string)($value ?? '');
    return preg_match('/^[\s]*[=+@-]/u', $value) ? "'" . $value : $value;
}
function rp_csv_row($stream, $values) { fputcsv($stream, array_map('rp_csv_cell', $values), ',', '"', ''); }
function rp_offline_rows($leads, $milestones, $includeEnhanced = false) {
    $tracking = rp_tracking_config();
    $directEnquiries = $tracking['trackingMode'] === 'direct' && $tracking['adsId'] !== '' && $tracking['adsLabel'] !== '';
    $byId = []; foreach ($leads as $lead) $byId[$lead['id']] = $lead;
    $names = ['generate_lead' => 'RepairPOS Enquiry', 'qualify_lead' => 'RepairPOS Qualified Lead', 'demo_booked' => 'RepairPOS Demo Booked', 'close_convert_lead' => 'RepairPOS Paying Customer'];
    $rows = [];
    foreach ($milestones as $milestone) {
        if ($directEnquiries && $milestone['event'] === 'generate_lead') continue;
        $lead = $byId[$milestone['lead_id']] ?? null;
        if (!$lead || !isset($names[$milestone['event']])) continue;
        $consent = rp_decode($lead['consent']);
        if (empty($consent['ads'])) continue;
        $attr = rp_decode($lead['attribution']);
        $first = $attr['ads']['first'] ?? []; $latest = $attr['ads']['latest'] ?? [];
        // A later campaign without a Google identifier must not erase an eligible original click.
        $click = $latest ?: $first;
        $eligible = !empty($click['at']) && $click['at'] <= strtotime($milestone['occurred_at']) && $click['at'] >= time() - 90 * 86400;
        if (!$eligible) $click = [];
        $hasClick = !empty($click['gclid']) || !empty($click['gbraid']) || !empty($click['wbraid']);
        if (!$hasClick && !$includeEnhanced) continue;
        if (strtotime($milestone['occurred_at']) < time() - 63 * 86400) continue;
        // Explicitly opt-in only; this hashed value is never sent to GA4 or the browser dataLayer.
        $email = '';
        if ($includeEnhanced) {
            $email = strtolower(trim($lead['email']));
            $parts = explode('@', $email);
            if (count($parts) === 2 && in_array($parts[1], ['gmail.com', 'googlemail.com'], true)) $email = str_replace('.', '', $parts[0]) . '@' . $parts[1];
            $email = hash('sha256', $email);
        }
        $rows[] = [$milestone['id'], $lead['id'], $names[$milestone['event']], $milestone['occurred_at'], $milestone['value_minor'] === null ? '' : number_format($milestone['value_minor'] / 100, 2, '.', ''), $milestone['currency'] ?? '', $click['gclid'] ?? '', $click['gbraid'] ?? '', $click['wbraid'] ?? '', 'GRANTED', 'DENIED', $email];
    }
    return $rows;
}
