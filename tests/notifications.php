<?php
// Capture local mail in a fake sendmail executable. Never sends an external email.
$dir = sys_get_temp_dir() . '/repairpos-mail-test-' . bin2hex(random_bytes(6));
mkdir($dir, 0700);
putenv('REPAIRPOS_DB_PATH=' . $dir . '/leads.sqlite');
putenv('REPAIRPOS_SMTP_USER='); putenv('REPAIRPOS_SMTP_PASSWORD=');
putenv('REPAIRPOS_MAIL_TRANSPORT'); putenv('REPAIRPOS_MAIL_FROM'); putenv('REPAIRPOS_NOTIFY_EMAIL');
require_once __DIR__ . '/../includes/marketing.php';
$checks = 0;
function check($condition, $description) { global $checks; if (!$condition) throw new RuntimeException($description); $checks++; }
function deliver($id, $dir, $acknowledge = false) {
    $code = 'require ' . var_export(__DIR__ . '/../includes/marketing.php', true) . '; ' . ($acknowledge ? 'rp_acknowledge' : 'rp_notify') . '($argv[1]);';
    exec(escapeshellarg(PHP_BINARY) . ' -d pcre.jit=0 -d ' . escapeshellarg('sendmail_path=' . $dir . '/sendmail') . ' -r ' . escapeshellarg($code) . ' ' . escapeshellarg($id), $output, $status);
    check($status === 0, 'Notification process completed');
}
try {
    $input = ['submission_key' => bin2hex(random_bytes(32)), 'name' => '<script>test</script>', 'business' => 'Test & Co', 'email' => 'test@example.com', 'message' => "Hello — please arrange a demo.\nThank you.", 'intent' => 'demo'];
    $lead = rp_create_lead($input, ['v' => 1, 'analytics' => false, 'ads' => false, 'at' => null]);
    $capture = $dir . '/message.eml';
    rp_db()->exec('DROP TABLE lead_acknowledgements'); // Simulate a pre-acknowledgement database.
    file_put_contents($dir . '/sendmail', "#!/bin/sh\ncat > " . escapeshellarg($capture) . "\nexit 1\n");
    chmod($dir . '/sendmail', 0700);
    deliver($lead['id'], $dir);
    check(rp_lead($lead['id'])['notification_status'] === 'failed', 'Transport failure preserves saved lead for retry');
    check((int)rp_db()->query('SELECT COUNT(*) FROM lead_acknowledgements')->fetchColumn() === 0, 'Existing database gains acknowledgement storage without losing leads');
    file_put_contents($dir . '/sendmail', "#!/bin/sh\ncat > " . escapeshellarg($capture) . "\nexit 0\n");
    deliver($lead['id'], $dir);
    check(rp_lead($lead['id'])['notification_status'] === 'sent', 'Local mail accepts retry without SMTP or PHPMailer');
    $message = file_get_contents($capture);
    check(strpos($message, 'To: hello@repairpos.co') !== false, 'Notification goes to the RepairPOS inbox');
    check(strpos($message, 'From: RepairPOS <hello@repairpos.co>') !== false, 'Notification uses the domain sender');
    check(strpos($message, 'Reply-To: test@example.com') !== false, 'Reply goes to the enquirer');
    $parts = preg_split('/\r?\n\r?\n/', $message, 2);
    $body = base64_decode($parts[1], true);
    check($body !== false && strpos($body, 'Hello — please arrange a demo.') !== false, 'UTF-8 message survives mail encoding');
    check(strpos($body, '&lt;script&gt;test&lt;/script&gt;') !== false && strpos($body, '<script>') === false, 'Email HTML escapes enquiry fields');
    unlink($capture);
    deliver($lead['id'], $dir);
    check(!file_exists($capture), 'Already sent enquiry is not emailed twice');
    file_put_contents($dir . '/sendmail', "#!/bin/sh\ncat > " . escapeshellarg($capture) . "\nexit 1\n");
    deliver($lead['id'], $dir, true);
    check(rp_db()->query('SELECT status FROM lead_acknowledgements')->fetchColumn() === 'failed', 'Acknowledgement failures are recorded for retry');
    check(rp_lead($lead['id'])['notification_status'] === 'sent', 'Acknowledgement failure does not change the team notification');
    file_put_contents($dir . '/sendmail', "#!/bin/sh\ncat > " . escapeshellarg($capture) . "\nexit 0\n");
    deliver($lead['id'], $dir, true);
    check(rp_db()->query('SELECT status FROM lead_acknowledgements')->fetchColumn() === 'sent', 'Acknowledgement can be retried independently');
    $acknowledgement = file_get_contents($capture);
    check(strpos($acknowledgement, 'To: test@example.com') !== false && strpos($acknowledgement, 'Reply-To: hello@repairpos.co') !== false, 'Acknowledgement goes to enquirer and replies return to RepairPOS');
    check(strpos($acknowledgement, 'Auto-Submitted: auto-replied') !== false && strpos($acknowledgement, 'X-Auto-Response-Suppress: All') !== false, 'Automatic replies are identified to other mail systems');
    $ackParts = preg_split('/\r?\n\r?\n/', $acknowledgement, 2);
    $ackBody = base64_decode($ackParts[1], true);
    check(strpos($ackBody, 'Product Specialist') === false && strpos($ackBody, 'Repair Management Software') !== false && strpos($ackBody, 'https://www.repairpos.co') !== false, 'Acknowledgement uses a simple RepairPOS signature without a job title');
    check(strpos($acknowledgement, 'Content-Type: text/plain; charset=UTF-8') !== false && strpos($ackBody, '<html') === false && strpos($ackBody, '<table') === false, 'Acknowledgement is a genuine plain-text email without a layout container');
    check(strpos($ackBody, 'please arrange a demo') === false, 'Acknowledgement does not repeat submitted message content');
    unlink($capture);
    deliver($lead['id'], $dir, true);
    check(!file_exists($capture) && (int)rp_db()->query('SELECT COUNT(*) FROM lead_acknowledgements')->fetchColumn() === 1, 'Retry does not send duplicate acknowledgements');
    $second = rp_create_lead(array_merge($input, ['submission_key' => bin2hex(random_bytes(32))]), ['v' => 1, 'analytics' => false, 'ads' => false, 'at' => null]);
    putenv("REPAIRPOS_NOTIFY_EMAIL=hello@repairpos.co\r\nBcc: other@example.com");
    deliver($second['id'], $dir);
    check(!file_exists($capture) && rp_lead($second['id'])['notification_status'] === 'failed', 'Invalid recipient headers are rejected before delivery');
    echo "Passed $checks notification checks.\n";
} finally {
    foreach (glob($dir . '/*') as $file) unlink($file);
    rmdir($dir);
}
