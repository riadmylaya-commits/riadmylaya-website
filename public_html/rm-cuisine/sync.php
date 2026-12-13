<?php
define('RMCC_ENTRY', true);
require_once __DIR__ . '/lib.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rmcc_json(array('ok' => false, 'error' => 'method'), 405);
}

$sec = rmcc_sync_secret();
$hdr = isset($_SERVER['HTTP_X_RMCC_SYNC_TOKEN']) ? (string) $_SERVER['HTTP_X_RMCC_SYNC_TOKEN'] : '';
if ($sec === '' || $hdr === '' || !hash_equals($sec, $hdr)) {
    rmcc_json(array('ok' => false, 'error' => 'forbidden'), 403);
}

$p = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($p)) rmcc_json(array('ok' => false, 'error' => 'invalid'), 400);

$action = isset($p['action']) ? (string) $p['action'] : '';
rmcc_bilkis_cache_invalidate();

if ($action === 'invalidate') {
    rmcc_json(array('ok' => true));
}

if ($action === 'resync') {
    $stats = rmcc_resync_pending();
    rmcc_json(array('ok' => true, 'resync' => $stats));
}

if ($action === 'health') {
    $dir = realpath(rmcc_data_dir());
    $testLock = $dir . '/slot-health.lock';
    $fp = @fopen($testLock, 'c+');
    $ino = null;
    if ($fp && flock($fp, LOCK_EX)) {
        $st = fstat($fp);
        $ino = isset($st['ino']) ? (int) $st['ino'] : null;
        flock($fp, LOCK_UN);
        fclose($fp);
    } elseif ($fp) {
        fclose($fp);
    }
    $logFile = $dir . '/sync.log';
    $tail = array();
    if (is_readable($logFile)) {
        $lines = @file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (is_array($lines)) $tail = array_slice($lines, -10);
    }
    rmcc_json(array(
        'ok'       => true,
        'site'     => 'mylaya',
        'data_dir' => $dir,
        'lock_ino' => $ino,
        'cron'     => rmcc_check_cron_health(),
        'log_tail' => $tail,
    ));
}

if ($action === 'status') {
    $ref = isset($p['ref']) ? trim((string) $p['ref']) : '';
    $st  = isset($p['status']) ? trim((string) $p['status']) : '';
    $allowed = array('pending', 'confirmed', 'refused', 'cancelled');
    if ($ref === '' || !in_array($st, $allowed, true)) {
        rmcc_json(array('ok' => false, 'error' => 'fields'), 400);
    }
    $lockFp = @fopen(rmcc_data_dir() . '/requests.lock', 'c+');
    if (!$lockFp || !flock($lockFp, LOCK_EX)) {
        if ($lockFp) fclose($lockFp);
        rmcc_sync_alert('status_sync_failed', 'ref=' . $ref . ' status=' . $st . ' reason=lock_failed');
        rmcc_json(array('ok' => false, 'error' => 'busy'), 503);
    }
    $rows = rmcc_load_requests();
    $updated = false;
    foreach ($rows as &$row) {
        if (is_array($row) && isset($row['ref']) && $row['ref'] === $ref) {
            $row['status'] = $st;
            $row['sync_pending'] = false;
            $row['updated_at'] = date('Y-m-d H:i:s');
            $updated = true;
            break;
        }
    }
    unset($row);
    $saved = true;
    if ($updated) $saved = rmcc_save_requests($rows);
    flock($lockFp, LOCK_UN);
    fclose($lockFp);
    if (!$saved) {
        rmcc_sync_alert('status_sync_failed', 'ref=' . $ref . ' status=' . $st . ' reason=save_failed');
        rmcc_json(array('ok' => false, 'error' => 'save_failed'), 500);
    }
    rmcc_sync_log('INFO', 'status_sync_ok', 'ref=' . $ref . ' status=' . $st . ' updated=' . ($updated ? '1' : '0'));
    rmcc_json(array('ok' => true, 'ref' => $ref, 'status' => $st, 'updated' => $updated));
}

rmcc_json(array('ok' => false, 'error' => 'unknown_action'), 400);
