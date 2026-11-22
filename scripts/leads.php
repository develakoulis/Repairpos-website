<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__ . '/../includes/marketing.php';
$command = $argv[1] ?? '';
if (!in_array($command, ['init', 'purge'], true)) { fwrite(STDERR, "Usage: php scripts/leads.php init|purge\n"); exit(1); }
try {
    $db = rp_db();
    if ($command === 'init') { echo "Private lead database ready (migration 001).\n"; exit; }
    $db->beginTransaction();
    $ttl = max(1, (int)rp_env('LEAD_RETENTION_DAYS', '365'));
    $q = $db->prepare('DELETE FROM leads WHERE updated_at < ?'); $q->execute([gmdate('Y-m-d\TH:i:s\Z', time() - $ttl * 86400)]); $deleted = $q->rowCount();
    $q = $db->prepare('UPDATE leads SET attribution = ? WHERE id = ?');
    foreach ($db->query('SELECT id, attribution FROM leads')->fetchAll() as $lead) {
        $attr = rp_decode($lead['attribution']);
        foreach (['first', 'latest'] as $touch) if (($attr['ads'][$touch]['at'] ?? 0) < time() - 90 * 86400) unset($attr['ads'][$touch]);
        $q->execute([rp_json($attr), $lead['id']]);
    }
    $db->prepare('DELETE FROM login_attempts WHERE occurred_at < ?')->execute([time() - 900]);
    $db->commit();
    $db->exec('PRAGMA secure_delete = ON; VACUUM;');
    echo 'Retention complete; removed ' . $deleted . " inactive lead records.\n";
} catch (Throwable $e) {
    if (isset($db) && $db->inTransaction()) $db->rollBack();
    fwrite(STDERR, "Lead maintenance failed. Check private configuration and filesystem permissions.\n"); exit(1);
}
