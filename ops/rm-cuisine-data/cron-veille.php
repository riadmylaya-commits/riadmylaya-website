<?php
// Veille permanente de la synchro « Cours de cuisine » (Riad Mylaya ↔ Riad Bilkis).
// Tâche Cron distincte, lancée par un autre binaire PHP que cron-resync.php (fonctionne en CLI comme en CGI) :
// elle signale un arrêt du Cron principal, une indisponibilité de Bilkis, une demande bloquée en attente
// de synchronisation et un SMTP inutilisable, sans attendre qu'un visiteur ouvre une page cuisine.
// Lecture seule sur les demandes : aucune réservation n'est créée ni modifiée.
define('RMCC_ENTRY', true);
require_once getenv('RMCC_LIB') ?: '/home/riaductd/public_html/rm-cuisine/lib.php';

$dir = rmcc_data_dir();
@file_put_contents($dir . '/veille-heartbeat.txt', (string) time(), LOCK_EX);

// 1. Cron principal (heartbeat > 20 min → cron_stalled, 1 e-mail / 6 h ; réarmé au retour)
rmcc_check_cron_health(1200);

// 2. Disponibilités Bilkis (injoignable → availability_uncertain ; réarmé au retour)
rmcc_bilkis_availability(true);

// 3. Demandes restées en attente de synchronisation plus de 30 min
$stuck = array();
foreach (rmcc_load_requests() as $r) {
    if (!is_array($r) || empty($r['sync_pending'])) continue;
    $ts = strtotime((string) ($r['updated_at'] ?? $r['created_at'] ?? ''));
    if ($ts && time() - $ts > 1800) $stuck[] = (string) ($r['ref'] ?? '?');
}
if ($stuck) rmcc_sync_alert('sync_pending_stuck', count($stuck) . ' demande(s) non synchronisée(s) depuis plus de 30 min : ' . implode(', ', $stuck));
else rmcc_sync_alert_clear('sync_pending_stuck');

// 4. Une fois par jour : le SMTP des alertes accepte encore la connexion (sans envoyer d'e-mail)
$sf = $dir . '/veille-smtp.json';
$st = is_readable($sf) ? (json_decode((string) @file_get_contents($sf), true) ?: array()) : array();
if (time() - (int) ($st['checked'] ?? 0) > 86400) {
    $err = '';
    $ok = rmcc_veille_smtp_probe(rmcc_smtp_config(), $err);
    $st['checked'] = time();
    if ($ok) {
        if (!empty($st['failed'])) rmcc_sync_log('INFO', 'smtp_unavailable_recovered');
        $st['failed'] = 0;
    } else {
        rmcc_sync_log('ERROR', 'smtp_unavailable', $err);
        // Le SMTP habituel ne peut pas porter cette alerte : secours par mail() du serveur, 1 fois / jour au plus.
        $s = rmcc_settings();
        $to = implode(', ', array_values(array_filter(array_map('rmcc_clean_email', $s['notify_emails']))));
        @mail($to, '=?UTF-8?B?' . base64_encode('[ALERTE SYNCHRO CUISINE] Riad Mylaya — smtp_unavailable') . '?=',
            "Les alertes de synchronisation des cours de cuisine ne peuvent plus être envoyées par le SMTP habituel ($err).\n"
            . "Vérifier le mot de passe de la boîte d'envoi dans public_html/rm-mail-config.php.\nJournal : rm-cuisine-data/sync.log",
            "From: " . $s['from_email'] . "\r\nContent-Type: text/plain; charset=UTF-8\r\nAuto-Submitted: auto-generated");
        $st['failed'] = 1;
    }
    @file_put_contents($sf, json_encode($st), LOCK_EX);
}

function rmcc_veille_smtp_probe($cfg, &$err) {
    if (empty($cfg['smtp_user']) || empty($cfg['smtp_pass'])) { $err = 'identifiants SMTP absents'; return false; }
    $ctx = stream_context_create(array('ssl' => array('verify_peer' => true, 'verify_peer_name' => true)));
    $fp = @stream_socket_client('ssl://' . $cfg['smtp_host'] . ':' . $cfg['smtp_port'], $eno, $estr, 15, STREAM_CLIENT_CONNECT, $ctx);
    if (!$fp) { $err = 'connexion : ' . $estr; return false; }
    stream_set_timeout($fp, 20);
    $read = function () use ($fp) { $o = ''; while (($l = fgets($fp, 1024)) !== false) { $o .= $l; if (strlen($l) < 4 || $l[3] !== '-') break; } return $o; };
    $step = function ($line, $code, $label) use ($fp, $read, &$err) {
        if ($line !== null) fwrite($fp, $line . "\r\n");
        $res = $read();
        if (strpos($res, (string) $code) !== 0) { $err = $label . ' : ' . trim($res); return false; }
        return true;
    };
    $ok = $step(null, 220, 'accueil') && $step('EHLO ' . $cfg['ehlo_host'], 250, 'EHLO') && $step('AUTH LOGIN', 334, 'AUTH')
        && $step(base64_encode($cfg['smtp_user']), 334, 'identifiant') && $step(base64_encode($cfg['smtp_pass']), 235, 'mot de passe');
    @fwrite($fp, "QUIT\r\n"); @fclose($fp);
    return $ok;
}
