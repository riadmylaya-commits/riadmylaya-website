<?php
define('RMCC_ENTRY', true);
require_once __DIR__ . '/lib.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rmcc_json(array('ok' => false, 'error' => 'method'), 405);
}

$raw = file_get_contents('php://input');
$p = json_decode($raw, true);
if (!is_array($p)) $p = $_POST;
if (!is_array($p)) rmcc_json(array('ok' => false, 'error' => 'invalid'), 400);

$s = rmcc_settings();
$lang = rmcc_lang(isset($p['lang']) ? (string) $p['lang'] : 'fr');

if (!empty($p['website'])) rmcc_json(array('ok' => false, 'error' => 'invalid'), 400);
$elapsed = isset($p['elapsed']) ? (int) $p['elapsed'] : 0;
if ($elapsed < 4) rmcc_json(array('ok' => false, 'error' => 'too_fast'), 400);

$f = array(
    'first_name' => rmcc_clean_text(isset($p['first_name']) ? $p['first_name'] : '', 100),
    'last_name'  => rmcc_clean_text(isset($p['last_name']) ? $p['last_name'] : '', 100),
    'whatsapp'   => rmcc_clean_text(isset($p['whatsapp']) ? $p['whatsapp'] : '', 40),
    'email'      => rmcc_clean_email(isset($p['email']) ? $p['email'] : ''),
    'allergies'  => rmcc_clean_textarea(isset($p['allergies']) ? $p['allergies'] : '', 1000),
    'people'     => isset($p['people']) ? (int) $p['people'] : 0,
    'date'       => rmcc_clean_date(isset($p['date']) ? $p['date'] : ''),
    'time'       => rmcc_clean_time(isset($p['time']) ? $p['time'] : ''),
);

$missing = array();
if ($f['first_name'] === '') $missing[] = 'first_name';
if ($f['last_name'] === '') $missing[] = 'last_name';
if ($f['email'] === '') $missing[] = 'email';
if (strlen(preg_replace('/\D/', '', $f['whatsapp'])) < 8) $missing[] = 'whatsapp';
if ($f['date'] === '') $missing[] = 'date';
if ($f['time'] === '') $missing[] = 'time';
if ($missing) rmcc_json(array('ok' => false, 'error' => 'fields', 'fields' => $missing), 400);
if ($f['people'] < $s['min_people'] || $f['people'] > $s['max_people']) {
    rmcc_json(array('ok' => false, 'error' => 'people'), 400);
}

$menu = rmcc_menu();
$snapshot = array();
foreach (RMCC_CATEGORIES as $cat) {
    $ids = isset($p[$cat]) ? array_values(array_unique(array_map('strval', (array) $p[$cat]))) : array();
    if (count($ids) !== (int) $s['quota'][$cat]) {
        rmcc_json(array('ok' => false, 'error' => 'menu_' . $cat), 400);
    }
    $snapshot[$cat] = array();
    foreach ($ids as $id) {
        $found = null;
        foreach ($menu[$cat] as $it) {
            if ($it['id'] === $id && !empty($it['active'])) { $found = $it; break; }
        }
        if (!$found) rmcc_json(array('ok' => false, 'error' => 'menu_' . $cat), 400);
        $snapshot[$cat][] = array('id' => $found['id'], 'name' => $found['name']);
    }
}

$ip = rmcc_client_ip_hash();
if (!rmcc_rate_ok($ip)) rmcc_json(array('ok' => false, 'error' => 'rate'), 429);

$lockFile = rmcc_data_dir() . '/requests.lock';

// Quick pre-check for duplicate & local slot rules before calling Bilkis coordinator
$allPre = rmcc_load_requests();
foreach ($allPre as $existing) {
    if (!is_array($existing)) continue;
    $st = isset($existing['status']) ? $existing['status'] : '';
    if (!in_array($st, array('pending', 'confirmed'), true)) continue;
    if (strtolower((string) ($existing['email'] ?? '')) === strtolower($f['email'])
        && ($existing['course_date'] ?? '') === $f['date']
        && ($existing['course_time'] ?? '') === $f['time']) {
        rmcc_json(array('ok' => false, 'error' => 'duplicate', 'ref' => $existing['ref']), 409);
    }
}
if (rmcc_slot_remaining($s, $f['date'], $f['time'], array(), null) < $f['people']) {
    rmcc_json(array('ok' => false, 'error' => 'slot_unavailable', 'availability' => rmcc_availability($allPre)), 409);
}

$now = date('Y-m-d H:i:s');
$row = array(
    'ref'          => rmcc_new_ref(),
    'created_at'   => $now,
    'updated_at'   => $now,
    'status'       => 'pending',
    'sync_pending' => false,
    'lang'         => $lang,
    'first_name'   => $f['first_name'],
    'last_name'    => $f['last_name'],
    'email'        => $f['email'],
    'whatsapp'     => $f['whatsapp'],
    'people'       => $f['people'],
    'course_date'  => $f['date'],
    'course_time'  => $f['time'],
    'menu'         => $snapshot,
    'allergies'    => $f['allergies'],
    'unit_price'   => (float) $s['price'],
    'total'        => round($s['price'] * $f['people'], 2),
    'currency'     => $s['currency'],
    'ip_hash'      => $ip,
);

// Atomic cross-site reservation hold on Riad Bilkis (shares MySQL GET_LOCK + slot file lock)
$sync = rmcc_bilkis_sync_hold($row);
if ($sync['state'] === 'conflict') {
    rmcc_json(array(
        'ok'           => false,
        'error'        => $sync['error'],
        'availability' => rmcc_availability($allPre, true),
    ), 409);
}

$slotLock = null;
if ($sync['state'] !== 'ok') {
    // Protection en cas d'indisponibilité de l'API Bilkis : verrou fichier partagé + mode sync_pending
    $slotLock = rmcc_slot_lock($f['date'], $f['time']);
    if (!$slotLock) rmcc_json(array('ok' => false, 'error' => 'busy'), 503);
    $row['sync_pending'] = true;
}

$lockFp = @fopen($lockFile, 'c');
if (!$lockFp || !flock($lockFp, LOCK_EX)) {
    if ($lockFp) fclose($lockFp);
    if ($slotLock) rmcc_slot_unlock($slotLock);
    if ($sync['state'] === 'ok') rmcc_bilkis_sync_status($row['ref'], 'cancelled');
    rmcc_json(array('ok' => false, 'error' => 'busy'), 503);
}

$all = rmcc_load_requests();
if ($sync['state'] !== 'ok') {
    $why = rmcc_check_slot($f['date'], $f['time'], $f['people'], $all, true);
    if ($why !== '') {
        $av = rmcc_availability($all, false);
        flock($lockFp, LOCK_UN);
        fclose($lockFp);
        if ($slotLock) rmcc_slot_unlock($slotLock);
        rmcc_json(array('ok' => false, 'error' => $why, 'availability' => $av), 409);
    }
}

$all[] = $row;
$saved = rmcc_save_requests($all);
flock($lockFp, LOCK_UN);
fclose($lockFp);
if ($slotLock) rmcc_slot_unlock($slotLock);

if (!$saved) {
    if ($sync['state'] === 'ok') rmcc_bilkis_sync_status($row['ref'], 'cancelled');
    rmcc_json(array('ok' => false, 'error' => 'server'), 500);
}

$mailLog = rmcc_mail_new_request($row);

// Record mail_log back onto the saved request
$lockFp2 = @fopen($lockFile, 'c');
if ($lockFp2 && flock($lockFp2, LOCK_EX)) {
    $all2 = rmcc_load_requests();
    for ($i = count($all2) - 1; $i >= 0; $i--) {
        if (($all2[$i]['ref'] ?? '') === $row['ref']) {
            $all2[$i]['mail_log'] = implode(' | ', $mailLog);
            break;
        }
    }
    rmcc_save_requests($all2);
    flock($lockFp2, LOCK_UN);
    fclose($lockFp2);
}

$rows = array();
foreach (rmcc_summary_rows($row, $lang) as $k => $v) {
    $rows[] = array('key' => $k, 'label' => $v[0], 'value' => $v[1]);
}
$t = rmcc_texts($lang);

rmcc_json(array(
    'ok'           => true,
    'ref'          => $row['ref'],
    'summary'      => $rows,
    'whatsapp_url' => rmcc_whatsapp_url($row, $lang),
    'pending_note' => $t['pending_note'],
    'email'        => $row['email'],
));
