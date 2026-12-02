<?php
function rp_deliver_email($to, $subject, $body, $replyTo, $automatic = false) {
    if (!filter_var($to, FILTER_VALIDATE_EMAIL) || !filter_var($replyTo, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Invalid email address.');
    $transport = rp_env('MAIL_TRANSPORT', rp_env('SMTP_USER') !== '' || rp_env('SMTP_PASSWORD') !== '' ? 'smtp' : 'mail');
    if ($transport === 'mail') {
        $from = rp_env('MAIL_FROM', 'hello@repairpos.co');
        if (!filter_var($from, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Invalid sender address.');
        $headers = ['From' => 'RepairPOS <' . $from . '>', 'Reply-To' => $replyTo, 'MIME-Version' => '1.0', 'Content-Type' => 'text/html; charset=UTF-8', 'Content-Transfer-Encoding' => 'base64'];
        if ($automatic) { $headers['Auto-Submitted'] = 'auto-replied'; $headers['X-Auto-Response-Suppress'] = 'All'; }
        if (!mail($to, $subject, chunk_split(base64_encode($body)), $headers, '-f' . escapeshellarg($from))) throw new RuntimeException('Local mail delivery failed.');
    } elseif ($transport === 'smtp') {
        $path = rp_env('MAILER_PATH', __DIR__ . '/../pos/PHPMailer');
        foreach (['PHPMailer', 'SMTP', 'Exception'] as $file) {
            if (!is_file($path . '/' . $file . '.php')) throw new RuntimeException('Mailer unavailable.');
            require_once $path . '/' . $file . '.php';
        }
        if (rp_env('SMTP_PASSWORD') === '' || rp_env('SMTP_USER') === '') throw new RuntimeException('SMTP not configured.');
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        $mail->SMTPDebug = 0; $mail->Timeout = 10;
        $mail->isSMTP(); $mail->Host = rp_env('SMTP_HOST', 'smtp.gmail.com'); $mail->SMTPAuth = true;
        $mail->Username = rp_env('SMTP_USER'); $mail->Password = rp_env('SMTP_PASSWORD');
        $mail->SMTPSecure = rp_env('SMTP_SECURITY', 'ssl'); $mail->Port = (int)rp_env('SMTP_PORT', '465');
        $mail->CharSet = 'UTF-8';
        $mail->setFrom(rp_env('SMTP_FROM', rp_env('SMTP_USER')), 'RepairPOS');
        $mail->addAddress($to); $mail->addReplyTo($replyTo);
        if ($automatic) { $mail->addCustomHeader('Auto-Submitted', 'auto-replied'); $mail->addCustomHeader('X-Auto-Response-Suppress', 'All'); }
        $mail->isHTML(true); $mail->Subject = $subject; $mail->Body = $body;
        $mail->AltBody = html_entity_decode(strip_tags(preg_replace('~</(?:p|tr|h[1-6])>~i', "\n", $body)), ENT_QUOTES, 'UTF-8');
        $mail->send();
    } else { throw new RuntimeException('Unknown mail transport.'); }
}
function rp_notify($id) {
    $lead = rp_lead($id);
    if (!$lead || $lead['notification_status'] === 'sent') return;
    $status = 'failed';
    try {
        $body = '<h2>New RepairPOS enquiry</h2>';
        foreach (['id', 'intent', 'name', 'business', 'email', 'phone', 'industry', 'message'] as $key) $body .= '<p><strong>' . ucfirst($key) . ':</strong> ' . nl2br(rp_escape($lead[$key])) . '</p>';
        rp_deliver_email(rp_env('NOTIFY_EMAIL', 'hello@repairpos.co'), 'New RepairPOS enquiry', $body, $lead['email']);
        $status = 'sent';
    } catch (Throwable $e) { error_log('RepairPOS notification failed; inspect private configuration. Lead: ' . $id); }
    rp_db()->prepare('UPDATE leads SET notification_status = ? WHERE id = ?')->execute([$status, $id]);
}
function rp_email_signature() {
    return '<table role="presentation" cellpadding="0" cellspacing="0" style="font-family:Arial,Helvetica,sans-serif;border-top:1px solid #e5e7eb;margin-top:28px;width:100%;max-width:480px">'
        . '<tr><td style="padding-top:24px;font-size:36px;line-height:1.2;font-weight:700;letter-spacing:-1px;color:#111111">Repair<span style="color:#2860ed">POS</span></td></tr>'
        . '<tr><td style="padding-top:10px;font-size:16px;line-height:1.5;color:#777777">Repair Management Software</td></tr>'
        . '<tr><td style="padding-top:12px;padding-bottom:24px;font-size:18px;line-height:1.4;font-weight:700;color:#111111">Product Specialist</td></tr>'
        . '<tr><td style="border-top:1px solid #e5e7eb;padding-top:16px;font-size:16px;line-height:1.5"><a href="mailto:hello@repairpos.co" style="color:#2860ed;text-decoration:none">hello@repairpos.co</a><br><a href="https://www.repairpos.co" style="color:#2860ed;text-decoration:none">www.repairpos.co</a></td></tr></table>';
}
function rp_acknowledgement_body($lead) {
    return '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head><body style="margin:0;padding:24px;background:#ffffff;color:#222222;font-family:Arial,Helvetica,sans-serif;font-size:16px;line-height:1.6"><div style="max-width:600px;margin:0 auto">'
        . '<h1 style="font-size:24px;line-height:1.3;margin:0 0 24px">We’ve received your enquiry</h1>'
        . '<p>Hi ' . rp_escape($lead['name']) . ',</p><p>Thank you for contacting RepairPOS. Your enquiry has been received, and our team will review your message and get back to you.</p>'
        . '<p>If you have anything to add, simply reply to this email.</p>' . rp_email_signature() . '</div></body></html>';
}
function rp_acknowledge($id) {
    $lead = rp_lead($id);
    if (!$lead) return false;
    $db = rp_db();
    $db->prepare('INSERT OR IGNORE INTO lead_acknowledgements(lead_id, status, updated_at) VALUES (?, ?, ?)')->execute([$id, 'pending', rp_now()]);
    // Claim this message before sending so retries cannot send duplicate acknowledgements.
    $claim = $db->prepare("UPDATE lead_acknowledgements SET status = 'sending', updated_at = ? WHERE lead_id = ? AND status IN ('pending', 'failed')");
    $claim->execute([rp_now(), $id]);
    if (!$claim->rowCount()) {
        $query = $db->prepare('SELECT status FROM lead_acknowledgements WHERE lead_id = ?'); $query->execute([$id]);
        return $query->fetchColumn() === 'sent';
    }
    $status = 'failed';
    try {
        rp_deliver_email($lead['email'], 'We have received your RepairPOS enquiry', rp_acknowledgement_body($lead), rp_env('NOTIFY_EMAIL', 'hello@repairpos.co'), true);
        $status = 'sent';
    } catch (Throwable $e) { error_log('RepairPOS acknowledgement failed; inspect private configuration. Lead: ' . $id); }
    $db->prepare('UPDATE lead_acknowledgements SET status = ?, updated_at = ? WHERE lead_id = ?')->execute([$status, rp_now(), $id]);
    return $status === 'sent';
}
