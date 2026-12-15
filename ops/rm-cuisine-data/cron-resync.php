<?php
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
define('RMCC_ENTRY', true);
require_once '/home/riaductd/public_html/rm-cuisine/lib.php';
rmcc_cron_touch_heartbeat();
$stats = rmcc_resync_pending();
if (!empty($stats['synced']) || !empty($stats['conflicts'])) {
    rmcc_sync_log('INFO', 'cron_resync', 'synced=' . (int) $stats['synced'] . ' conflicts=' . (int) $stats['conflicts'] . ' pending=' . (int) $stats['pending']);
}
// Surveillance croisée : la veille (cron-veille.php, toutes les 30 min) doit avoir tourné depuis moins de 2 h.
// À déployer après cron-veille.php et sa première exécution (sinon veille_stalled immédiat).
$vf = rmcc_data_dir() . '/veille-heartbeat.txt';
$vt = is_readable($vf) ? (int) trim((string) @file_get_contents($vf)) : 0;
if ($vt <= 0) rmcc_sync_alert('veille_stalled', 'Fichier veille-heartbeat.txt absent ou illisible');
elseif (time() - $vt > 7200) rmcc_sync_alert('veille_stalled', 'Dernière exécution de cron-veille.php il y a ' . round((time() - $vt) / 60) . ' min (seuil : 120 min)');
else rmcc_sync_alert_clear('veille_stalled');
