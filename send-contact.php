<?php
require_once __DIR__ . '/includes/marketing.php';
rp_session();
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { header('Location: /contact', true, 303); exit; }
try {
    if (!rp_check_csrf($_POST['csrf'] ?? null)) throw new InvalidArgumentException('Your form expired. Please try again.');
    $token = $_POST['submission_key'] ?? '';
    if (!is_string($token) || !isset($_SESSION['contact_tokens'][$token]) || $_SESSION['contact_tokens'][$token] < time() - 7200) throw new InvalidArgumentException('Your form expired. Please try again.');
    if (!empty($_POST['website'])) throw new InvalidArgumentException('Please try again or email hello@repairpos.co.');
    // Retries with the same key remain safe even during the brief submission cooldown.
    $q = rp_db()->prepare('SELECT id FROM leads WHERE submission_key = ?'); $q->execute([hash('sha256', $token)]);
    $existing = $q->fetchColumn();
    if (!$existing && ($_SESSION['last_contact'] ?? 0) > time() - 15) throw new InvalidArgumentException('Please wait a moment before sending another enquiry.');
    $result = rp_create_lead($_POST, rp_consent());
    if ($result['created']) {
        $_SESSION['last_contact'] = time();
        $_SESSION['lead_receipt'] = ['lead_id' => $result['id'], 'intent' => $_POST['intent']];
        rp_notify($result['id']);
        $acknowledged = rp_acknowledge($result['id']);
        $_SESSION['contact_confirmation'] = ['email' => rp_lead($result['id'])['email'], 'acknowledged' => $acknowledged];
    }
    $_SESSION['contact_success'] = true;
} catch (InvalidArgumentException $e) { $_SESSION['contact_error'] = $e->getMessage();
} catch (Throwable $e) {
    error_log('RepairPOS lead submission failed; check private database configuration.');
    $_SESSION['contact_error'] = 'We could not save your enquiry. Please try again or email hello@repairpos.co.';
}
header('Location: /contact#contact-result', true, 303);
