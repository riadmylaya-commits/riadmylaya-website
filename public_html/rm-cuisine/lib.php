<?php
/**
 * Riad Mylaya — Module « Cours de cuisine marocaine » (API autonome PHP).
 * Reproduit à l'identique le module de réservation de Riad Bilkis,
 * adapté aux coordonnées, e-mails et WhatsApp du Riad Mylaya.
 */

if (!defined('RMCC_ENTRY')) {
    http_response_code(403);
    exit;
}

date_default_timezone_set('Africa/Casablanca');

const RMCC_LANGS = array('fr', 'en', 'es');
const RMCC_CATEGORIES = array('starters', 'mains', 'desserts');

function rmcc_settings() {
    return array(
        'price'         => 45,
        'currency'      => '€',
        'min_people'    => 2,
        'max_people'    => 6,
        'slots'         => array('10:30', '14:30'),
        'weekdays'      => array(1, 2, 3, 4, 5, 6, 7),
        'closed'        => array(),
        'lead_hours'    => 24,
        'horizon_days'  => 120,
        'mode'          => 'private',
        'slot_capacity' => 6,
        'pending_holds' => 1,
        'quota'         => array('starters' => 3, 'mains' => 1, 'desserts' => 1),
        'whatsapp'      => '212661351989',
        'notify_emails' => array('contact@riadmylaya.com', 'riadmylaya@gmail.com'),
        'from_name'     => 'Riad Mylaya',
        'from_email'    => 'contact@riadmylaya.com',
        'domain'        => 'riadmylaya.com',
        'stay_urls'     => array(
            'fr' => 'https://riadmylaya.com/preparer-mon-sejour',
            'en' => 'https://riadmylaya.com/en/prepare-your-stay',
            'es' => 'https://riadmylaya.com/es/preparar-mi-estancia',
        ),
        'duration'      => array(
            'fr' => 'environ 4 heures',
            'en' => 'about 4 hours',
            'es' => 'unas 4 horas',
        ),
    );
}

function rmcc_menu() {
    $img = '/rm-cuisine/img/';
    return array(
        'starters' => array(
            array(
                'id' => 'carottes', 'active' => 1, 'photo' => $img . 'cours-cuisine-entree-01-carottes-768x576.webp',
                'name' => array('fr' => 'Salade de carottes à la marocaine', 'en' => 'Moroccan carrot salad', 'es' => 'Ensalada marroquí de zanahoria'),
                'desc' => array('fr' => '', 'en' => '', 'es' => ''),
                'alt'  => array('fr' => '', 'en' => '', 'es' => ''),
            ),
            array(
                'id' => 'zaalouk', 'active' => 1, 'photo' => $img . 'cours-cuisine-entree-02-zaalouk-768x576.webp',
                'name' => array('fr' => 'Zaalouk d’aubergines', 'en' => 'Eggplant zaalouk', 'es' => 'Zaalouk de berenjena'),
                'desc' => array('fr' => 'aubergines grillées', 'en' => 'roasted eggplant', 'es' => 'berenjena asada'),
                'alt'  => array('fr' => '', 'en' => '', 'es' => ''),
            ),
            array(
                'id' => 'courgettes', 'active' => 1, 'photo' => $img . 'cours-cuisine-entree-03-courgettes-768x576.webp',
                'name' => array('fr' => 'Salade de courgettes', 'en' => 'Zucchini salad', 'es' => 'Ensalada de calabacín'),
                'desc' => array('fr' => '', 'en' => '', 'es' => ''),
                'alt'  => array('fr' => '', 'en' => '', 'es' => ''),
            ),
            array(
                'id' => 'haricots-verts', 'active' => 1, 'photo' => $img . 'cours-cuisine-entree-04-haricots-verts-768x576.webp',
                'name' => array('fr' => 'Salade de haricots verts à la chermoula', 'en' => 'Green bean salad with chermoula', 'es' => 'Ensalada de judías verdes con chermoula'),
                'desc' => array('fr' => '', 'en' => '', 'es' => ''),
                'alt'  => array('fr' => '', 'en' => '', 'es' => ''),
            ),
            array(
                'id' => 'betteraves', 'active' => 1, 'photo' => $img . 'cours-cuisine-entree-05-betteraves-768x576.webp',
                'name' => array('fr' => 'Salade de betteraves', 'en' => 'Beetroot salad', 'es' => 'Ensalada de remolacha'),
                'desc' => array('fr' => '', 'en' => '', 'es' => ''),
                'alt'  => array('fr' => '', 'en' => '', 'es' => ''),
            ),
            array(
                'id' => 'marocaine', 'active' => 1, 'photo' => $img . 'cours-cuisine-entree-06-marocaine-768x576.webp',
                'name' => array('fr' => 'Salade marocaine traditionnelle', 'en' => 'Traditional Moroccan salad', 'es' => 'Ensalada marroquí tradicional'),
                'desc' => array('fr' => 'tomate, concombre, oignon', 'en' => 'tomato, cucumber, onion', 'es' => 'tomate, pepino y cebolla'),
                'alt'  => array('fr' => '', 'en' => '', 'es' => ''),
            ),
            array(
                'id' => 'pommes-de-terre', 'active' => 1, 'photo' => $img . 'cours-cuisine-entree-07-pommes-de-terre-768x576.webp',
                'name' => array('fr' => 'Salade de pommes de terre aux herbes et aux épices', 'en' => 'Potato salad with herbs and spices', 'es' => 'Ensalada de patata con hierbas y especias'),
                'desc' => array('fr' => '', 'en' => '', 'es' => ''),
                'alt'  => array('fr' => '', 'en' => '', 'es' => ''),
            ),
            array(
                'id' => 'poivrons', 'active' => 1, 'photo' => $img . 'cours-cuisine-entree-08-poivrons-768x576.webp',
                'name' => array('fr' => 'Salade de poivrons multicolores', 'en' => 'Mixed pepper salad', 'es' => 'Ensalada de pimientos variados'),
                'desc' => array('fr' => '', 'en' => 'multicolored peppers', 'es' => 'pimientos de varios colores'),
                'alt'  => array('fr' => '', 'en' => '', 'es' => ''),
            ),
            array(
                'id' => 'concombre-orange-menthe', 'active' => 1, 'photo' => $img . 'cours-cuisine-entree-09-concombre-orange-menthe-768x576.webp',
                'name' => array('fr' => 'Salade de concombre, d’orange et de menthe', 'en' => 'Cucumber, orange and mint salad', 'es' => 'Ensalada de pepino, naranja y menta'),
                'desc' => array('fr' => '', 'en' => '', 'es' => ''),
                'alt'  => array('fr' => '', 'en' => '', 'es' => ''),
            ),
            array(
                'id' => 'taktouka', 'active' => 1, 'photo' => $img . 'cours-cuisine-entree-10-taktouka-768x576.webp',
                'name' => array('fr' => 'Taktouka', 'en' => 'Taktouka', 'es' => 'Taktouka'),
                'desc' => array('fr' => 'poivrons grillés et tomates', 'en' => 'roasted peppers and tomatoes', 'es' => 'pimientos asados y tomates'),
                'alt'  => array(
                    'fr' => 'Taktouka marocaine – poivrons grillés et tomates – Cours de cuisine à Marrakech.',
                    'en' => 'Moroccan taktouka – roasted peppers and tomatoes – Cooking class in Marrakech.',
                    'es' => 'Taktouka marroquí – pimientos asados y tomates – Clase de cocina en Marrakech.',
                ),
            ),
            array(
                'id' => 'soupe', 'active' => 1, 'photo' => $img . 'cours-cuisine-entree-11-soupe-768x576.webp',
                'name' => array('fr' => 'Soupe de légumes de saison', 'en' => 'Seasonal vegetable soup', 'es' => 'Sopa de verduras de temporada'),
                'desc' => array('fr' => '', 'en' => '', 'es' => ''),
                'alt'  => array(
                    'fr' => 'Soupe de légumes de saison – Cours de cuisine à Marrakech.',
                    'en' => 'Seasonal vegetable soup – Cooking class in Marrakech.',
                    'es' => 'Sopa de verduras de temporada – Clase de cocina en Marrakech.',
                ),
            ),
        ),
        'mains' => array(
            array(
                'id' => 'poulet-citron', 'active' => 1, 'photo' => $img . 'cours-cuisine-plat-poulet-citron-768x576.webp',
                'name' => array('fr' => 'Tajine de poulet au citron confit et aux olives', 'en' => 'Chicken tagine with preserved lemon and olives', 'es' => 'Tajine de pollo con limón confitado y aceitunas'),
                'desc' => array('fr' => '', 'en' => '', 'es' => ''),
                'alt'  => array('fr' => '', 'en' => '', 'es' => ''),
            ),
            array(
                'id' => 'poulet-orange', 'active' => 1, 'photo' => $img . 'cours-cuisine-plat-poulet-orange-768x576.webp',
                'name' => array('fr' => 'Tajine de poulet à l’orange', 'en' => 'Chicken tagine with orange', 'es' => 'Tajine de pollo con naranja'),
                'desc' => array('fr' => '', 'en' => '', 'es' => ''),
                'alt'  => array('fr' => '', 'en' => '', 'es' => ''),
            ),
            array(
                'id' => 'kefta', 'active' => 1, 'photo' => $img . 'cours-cuisine-plat-kefta-768x576.webp',
                'name' => array('fr' => 'Tajine de kefta', 'en' => 'Kefta tagine', 'es' => 'Tajine de kefta'),
                'desc' => array('fr' => 'boulettes de viande en sauce tomate, avec œufs', 'en' => 'meatballs in tomato sauce with eggs', 'es' => 'albóndigas en salsa de tomate con huevo'),
                'alt'  => array('fr' => '', 'en' => '', 'es' => ''),
            ),
            array(
                'id' => 'boeuf-legumes', 'active' => 1, 'photo' => $img . 'cours-cuisine-plat-boeuf-legumes-768x576.webp',
                'name' => array('fr' => 'Tajine de bœuf ou d’agneau aux légumes de saison', 'en' => 'Beef or lamb tagine with seasonal vegetables', 'es' => 'Tajine de ternera o cordero con verduras de temporada'),
                'desc' => array('fr' => '', 'en' => '', 'es' => ''),
                'alt'  => array('fr' => '', 'en' => '', 'es' => ''),
            ),
            array(
                'id' => 'boeuf-pruneaux', 'active' => 1, 'photo' => $img . 'cours-cuisine-plat-boeuf-pruneaux-768x576.webp',
                'name' => array('fr' => 'Tajine de bœuf ou d’agneau aux pruneaux et aux amandes', 'en' => 'Beef or lamb tagine with prunes and almonds', 'es' => 'Tajine de ternera o cordero con ciruelas y almendras'),
                'desc' => array('fr' => '', 'en' => '', 'es' => ''),
                'alt'  => array(
                    'fr' => 'Tajine marocain de bœuf ou d’agneau aux pruneaux et aux amandes – Cours de cuisine à Marrakech.',
                    'en' => 'Traditional Moroccan beef or lamb tagine with prunes and almonds – Marrakech cooking class.',
                    'es' => 'Tajín marroquí de ternera o cordero con ciruelas pasas y almendras – Clase de cocina en Marrakech.',
                ),
            ),
        ),
        'desserts' => array(
            array(
                'id' => 'poires', 'active' => 1, 'photo' => '',
                'name' => array('fr' => 'Poires pochées à l’orange', 'en' => 'Pears poached with orange', 'es' => 'Peras escalfadas con naranja'),
                'desc' => array('fr' => 'à la cannelle et à la fleur d’oranger', 'en' => 'with cinnamon and orange blossom', 'es' => 'con canela y agua de azahar'),
                'alt'  => array('fr' => '', 'en' => '', 'es' => ''),
            ),
            array(
                'id' => 'pastilla-lait', 'active' => 1, 'photo' => '',
                'name' => array('fr' => 'Pastilla au lait (Warqa)', 'en' => 'Milk pastilla (Jawhara)', 'es' => 'Pastela de leche (Jawhara)'),
                'desc' => array('fr' => 'pâtisserie croustillante à la crème de lait', 'en' => 'crispy pastry with creamy milk', 'es' => 'hojaldre crujiente con crema de leche'),
                'alt'  => array('fr' => '', 'en' => '', 'es' => ''),
            ),
            array(
                'id' => 'oranges-cannelle', 'active' => 1, 'photo' => '',
                'name' => array('fr' => 'Oranges à la cannelle', 'en' => 'Oranges with cinnamon', 'es' => 'Naranjas con canela'),
                'desc' => array('fr' => 'un classique marocain rafraîchissant', 'en' => 'a refreshing Moroccan classic', 'es' => 'un clásico marroquí refrescante'),
                'alt'  => array('fr' => '', 'en' => '', 'es' => ''),
            ),
            array(
                'id' => 'flan', 'active' => 1, 'photo' => '',
                'name' => array('fr' => 'Flan maison', 'en' => 'Homemade flan', 'es' => 'Flan casero'),
                'desc' => array('fr' => 'léger et savoureux', 'en' => 'light and delicious', 'es' => 'ligero y delicioso'),
                'alt'  => array('fr' => '', 'en' => '', 'es' => ''),
            ),
            array(
                'id' => 'pastilla-pommes', 'active' => 1, 'photo' => '',
                'name' => array('fr' => 'Pastilla aux pommes caramélisées', 'en' => 'Caramelized apple pastilla', 'es' => 'Pastela de manzana caramelizada'),
                'desc' => array('fr' => 'pâtisserie croustillante aux pommes et aux épices', 'en' => 'crispy pastry with spiced apples', 'es' => 'hojaldre crujiente con manzanas especiadas'),
                'alt'  => array('fr' => '', 'en' => '', 'es' => ''),
            ),
        ),
    );
}

function rmcc_lang($lang) {
    $l = strtolower(trim((string) $lang));
    return in_array($l, RMCC_LANGS, true) ? $l : 'fr';
}

function rmcc_tr($value, $lang) {
    if (!is_array($value)) return (string) $value;
    if (!empty($value[$lang])) return (string) $value[$lang];
    return isset($value['fr']) ? (string) $value['fr'] : '';
}

function rmcc_truncate($s, $max) {
    $max = (int) $max;
    if (function_exists('mb_substr')) return mb_substr($s, 0, $max, 'UTF-8');
    if (preg_match('/^.{0,' . $max . '}/us', $s, $m)) return $m[0];
    return substr($s, 0, $max);
}

function rmcc_clean_text($s, $max = 200) {
    $s = trim(preg_replace('/[\r\n\t]+/', ' ', strip_tags((string) $s)));
    return rmcc_truncate($s, $max);
}

function rmcc_clean_textarea($s, $max = 1000) {
    $s = trim(strip_tags((string) $s));
    return rmcc_truncate($s, $max);
}

function rmcc_clean_email($s) {
    $s = trim((string) $s);
    return filter_var($s, FILTER_VALIDATE_EMAIL) ? $s : '';
}

function rmcc_clean_time($t) {
    $t = trim((string) $t);
    if (!preg_match('/^(\d{1,2})[:hH](\d{2})$/', $t, $m)) return '';
    $h = (int) $m[1];
    $i = (int) $m[2];
    if ($h > 23 || $i > 59) return '';
    return sprintf('%02d:%02d', $h, $i);
}

function rmcc_clean_date($d) {
    $d = trim((string) $d);
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) return '';
    $p = explode('-', $d);
    return checkdate((int) $p[1], (int) $p[2], (int) $p[0]) ? $d : '';
}

function rmcc_tz() {
    return new DateTimeZone('Africa/Casablanca');
}

function rmcc_slot_start_ts($date, $time) {
    $dt = DateTimeImmutable::createFromFormat('Y-m-d H:i', $date . ' ' . $time, rmcc_tz());
    return $dt ? $dt->getTimestamp() : 0;
}

function rmcc_data_dir() {
    $env = getenv('RMCC_DATA_DIR');
    if ($env && is_string($env)) {
        $dir = rtrim($env, '/');
    } else {
        $dir = dirname(__DIR__, 2) . '/rm-cuisine-data';
    }
    if (!is_dir($dir)) {
        @mkdir($dir, 0750, true);
    }
    return $dir;
}

function rmcc_load_requests() {
    $file = rmcc_data_dir() . '/requests.json';
    if (!is_readable($file)) return array();
    $raw = @file_get_contents($file);
    if ($raw === false || $raw === '') return array();
    $data = json_decode($raw, true);
    return is_array($data) ? $data : array();
}

function rmcc_save_requests(array $rows) {
    $file = rmcc_data_dir() . '/requests.json';
    $tmp = $file . '.tmp.' . getmypid();
    $flags = JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT;
    if (defined('JSON_INVALID_UTF8_SUBSTITUTE')) $flags |= JSON_INVALID_UTF8_SUBSTITUTE;
    $json = json_encode($rows, $flags);
    if ($json === false || $json === '') return false;
    if (@file_put_contents($tmp, $json, LOCK_EX) === false) {
        @unlink($tmp);
        return false;
    }
    return @rename($tmp, $file);
}

function rmcc_blocking_statuses($s = null) {
    $s = $s ? $s : rmcc_settings();
    return $s['pending_holds'] ? array('pending', 'confirmed') : array('confirmed');
}

function rmcc_booked_map($from, $to, array $statuses, $rows = null) {
    if ($rows === null) $rows = rmcc_load_requests();
    $map = array();
    foreach ($rows as $r) {
        if (!is_array($r)) continue;
        $st = isset($r['status']) ? $r['status'] : '';
        if (!in_array($st, $statuses, true)) continue;
        $d = isset($r['course_date']) ? $r['course_date'] : '';
        $t = isset($r['course_time']) ? $r['course_time'] : '';
        if ($d < $from || $d > $to || $t === '') continue;
        if (!isset($map[$d][$t])) $map[$d][$t] = array('groups' => 0, 'people' => 0);
        $map[$d][$t]['groups'] += 1;
        $map[$d][$t]['people'] += (int) (isset($r['people']) ? $r['people'] : 0);
    }
    return $map;
}

function rmcc_sync_secret() {
    $file = rmcc_data_dir() . '/sync-secret.php';
    if (!is_readable($file)) return '';
    $cfg = include $file;
    return (is_array($cfg) && !empty($cfg['secret']) && is_string($cfg['secret'])) ? $cfg['secret'] : '';
}

function rmcc_bilkis_cache_invalidate() {
    $file = rmcc_data_dir() . '/bilkis-avail-cache.json';
    if (is_file($file)) @unlink($file);
}

function rmcc_sync_log($level, $event, $detail = '') {
    $file = rmcc_data_dir() . '/sync.log';
    if (is_file($file) && @filesize($file) > 524288) {
        @rename($file, $file . '.1');
    }
    $clean = trim(preg_replace('/[\r\n]+/', ' ', (string) $detail));
    $line = sprintf("[%s] [MYLAYA] [%s] %s%s\n", date('Y-m-d H:i:s'), strtoupper((string) $level), (string) $event, $clean !== '' ? ' ' . $clean : '');
    @file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
}

function rmcc_sync_alert($event, $detail = '') {
    rmcc_sync_log('ERROR', $event, $detail);
    $tf = rmcc_data_dir() . '/sync-alert-throttle.json';
    $now = time();
    $map = is_readable($tf) ? json_decode((string) @file_get_contents($tf), true) : array();
    if (!is_array($map)) $map = array();
    // Incidents persistants : un seul e-mail par 6 h tant qu'ils durent ; les autres alertes restent à 15 min.
    $window = in_array($event, array('cron_stalled', 'availability_uncertain', 'sync_pending_stuck', 'veille_stalled'), true) ? 21600 : 900;
    if (isset($map[$event]) && ($now - (int) $map[$event]) < $window) return false;
    $map[$event] = $now;
    @file_put_contents($tf, json_encode($map), LOCK_EX);

    $s = rmcc_settings();
    $to = array_values(array_filter(array_map('rmcc_clean_email', $s['notify_emails'])));
    if (!$to) return false;
    $subj = '[ALERTE SYNCHRO CUISINE] Riad Mylaya ↔ Riad Bilkis — ' . $event;
    $inner = '<p style="margin:0 0 12px;"><strong>Alerte automatique de synchronisation des cours de cuisine :</strong></p>'
        . '<p style="margin:0 0 10px;">Site : Riad Mylaya<br>'
        . 'Date : ' . rmcc_esc(date('Y-m-d H:i:s')) . '<br>'
        . 'Événement : <code>' . rmcc_esc($event) . '</code><br>'
        . 'Détail : ' . rmcc_esc($detail !== '' ? $detail : '—') . '</p>'
        . '<p style="margin:12px 0 0;">Par sécurité, tout créneau dont la disponibilité réelle est incertaine est bloqué temporairement afin d\'éviter toute double réservation.<br>'
        . 'Journal : <code>rm-cuisine-data/sync.log</code></p>';
    list($ok) = rmcc_send_html($to, $subj, rmcc_mail_layout('Alerte de synchronisation', $inner), $s['from_email'], true);
    return (bool) $ok;
}

// Fin d'incident : réarme l'alerte pour qu'un nouvel incident soit signalé immédiatement.
function rmcc_sync_alert_clear($event) {
    $tf = rmcc_data_dir() . '/sync-alert-throttle.json';
    $map = is_readable($tf) ? json_decode((string) @file_get_contents($tf), true) : array();
    if (!is_array($map) || !isset($map[$event])) return;
    unset($map[$event]);
    @file_put_contents($tf, json_encode($map), LOCK_EX);
    rmcc_sync_log('INFO', $event . '_recovered');
}

function rmcc_cron_heartbeat_file() {
    return rmcc_data_dir() . '/cron-heartbeat.txt';
}

function rmcc_cron_touch_heartbeat() {
    @file_put_contents(rmcc_cron_heartbeat_file(), (string) time(), LOCK_EX);
}

function rmcc_check_cron_health($max_age = 1200) {
    $file = rmcc_cron_heartbeat_file();
    if (!is_readable($file)) {
        rmcc_sync_alert('cron_stalled', 'Fichier heartbeat Cron absent ou illisible');
        return array('ok' => false, 'last_run' => null, 'age_sec' => null);
    }
    $last = (int) trim((string) @file_get_contents($file));
    if ($last <= 0) {
        rmcc_sync_alert('cron_stalled', 'Fichier heartbeat Cron vide ou invalide');
        return array('ok' => false, 'last_run' => null, 'age_sec' => null);
    }
    $age = max(0, time() - $last);
    if ($age > $max_age) {
        rmcc_sync_alert(
            'cron_stalled',
            'Dernière exécution de la tâche Cron il y a ' . round($age / 60) . ' min (seuil : ' . round($max_age / 60) . ' min)'
        );
        return array('ok' => false, 'last_run' => $last, 'age_sec' => $age);
    }
    rmcc_sync_alert_clear('cron_stalled');
    return array('ok' => true, 'last_run' => $last, 'age_sec' => $age);
}

function rmcc_resync_pending() {
    $lockFp = @fopen(rmcc_data_dir() . '/requests.lock', 'c+');
    if (!$lockFp || !flock($lockFp, LOCK_EX | LOCK_NB)) {
        if ($lockFp) fclose($lockFp);
        return array('synced' => 0, 'conflicts' => 0, 'pending' => 0);
    }
    $rows = rmcc_load_requests();
    $changed = false;
    $stats = array('synced' => 0, 'conflicts' => 0, 'pending' => 0);
    foreach ($rows as &$r) {
        if (!is_array($r) || empty($r['sync_pending'])) continue;
        $st = isset($r['status']) ? (string) $r['status'] : '';
        if (!in_array($st, array('pending', 'confirmed'), true)) {
            $r['sync_pending'] = false;
            $changed = true;
            continue;
        }
        $res = rmcc_bilkis_sync_hold($r);
        if ($res['state'] === 'ok') {
            $r['sync_pending'] = false;
            $r['updated_at'] = date('Y-m-d H:i:s');
            $changed = true;
            $stats['synced']++;
            rmcc_sync_log('INFO', 'resync_ok', 'ref=' . ($r['ref'] ?? '') . ' slot=' . ($r['course_date'] ?? '') . ' ' . ($r['course_time'] ?? ''));
        } elseif ($res['state'] === 'conflict') {
            $r['status'] = 'cancelled';
            $r['sync_pending'] = false;
            $r['sync_conflict'] = true;
            $r['updated_at'] = date('Y-m-d H:i:s');
            $changed = true;
            $stats['conflicts']++;
            rmcc_sync_alert('resync_conflict', 'ref=' . ($r['ref'] ?? '') . ' slot=' . ($r['course_date'] ?? '') . ' ' . ($r['course_time'] ?? '') . ' err=' . ($res['error'] ?? 'conflict'));
        } else {
            $stats['pending']++;
            break;
        }
    }
    unset($r);
    if ($changed) rmcc_save_requests($rows);
    flock($lockFp, LOCK_UN);
    fclose($lockFp);
    return $stats;
}

function rmcc_slot_lock($date, $time) {
    $key = preg_replace('/[^0-9]/', '', $date . $time);
    $fp = @fopen(rmcc_data_dir() . '/slot-' . $key . '.lock', 'c+');
    if (!$fp) return null;
    if (!flock($fp, LOCK_EX)) {
        fclose($fp);
        return null;
    }
    return $fp;
}

function rmcc_slot_unlock($fp) {
    if (is_resource($fp)) {
        flock($fp, LOCK_UN);
        fclose($fp);
    }
}

function rmcc_bilkis_sync_hold(array $row) {
    $sec = rmcc_sync_secret();
    if ($sec === '') return array('state' => 'unreachable', 'error' => 'no_secret');
    $url = 'https://riadbilkis.com/wp-json/rbcc/v1/sync-hold';
    $payload = json_encode($row, JSON_UNESCAPED_UNICODE);
    for ($attempt = 0; $attempt < 2; $attempt++) {
        $code = 0;
        $res = false;
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, array(
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $payload,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 4,
                CURLOPT_CONNECTTIMEOUT => 3,
                CURLOPT_HTTPHEADER     => array(
                    'Content-Type: application/json; charset=UTF-8',
                    'X-RMCC-Sync-Token: ' . $sec,
                ),
                CURLOPT_USERAGENT      => 'RiadMylaya-CuisineSync/1.0',
            ));
            $res = curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
        }
        if ($code === 200 && is_string($res)) {
            $dec = json_decode($res, true);
            if (is_array($dec) && !empty($dec['ok'])) {
                rmcc_bilkis_cache_invalidate();
                rmcc_sync_log('INFO', 'hold_ok', 'ref=' . ($row['ref'] ?? '') . ' slot=' . ($row['course_date'] ?? '') . ' ' . ($row['course_time'] ?? '') . (!empty($dec['already']) ? ' already=1' : ''));
                return array('state' => 'ok', 'already' => !empty($dec['already']));
            }
        }
        if ($code === 409 && is_string($res)) {
            $dec = json_decode($res, true);
            rmcc_bilkis_cache_invalidate();
            $err = (is_array($dec) && !empty($dec['error'])) ? (string) $dec['error'] : 'slot_unavailable';
            rmcc_sync_log('INFO', 'hold_conflict', 'ref=' . ($row['ref'] ?? '') . ' slot=' . ($row['course_date'] ?? '') . ' ' . ($row['course_time'] ?? '') . ' err=' . $err);
            return array(
                'state'        => 'conflict',
                'error'        => $err,
                'availability' => (is_array($dec) && isset($dec['availability']) && is_array($dec['availability'])) ? $dec['availability'] : null,
            );
        }
        if ($attempt === 0) usleep(250000);
    }
    rmcc_sync_alert('hold_unreachable', 'ref=' . ($row['ref'] ?? '') . ' slot=' . ($row['course_date'] ?? '') . ' ' . ($row['course_time'] ?? '') . ' http=' . $code);
    return array('state' => 'unreachable', 'error' => 'bilkis_unreachable');
}

function rmcc_bilkis_sync_status($ref, $status) {
    $sec = rmcc_sync_secret();
    if ($sec === '' || !function_exists('curl_init')) return false;
    $url = 'https://riadbilkis.com/wp-json/rbcc/v1/sync-status';
    $payload = json_encode(array('ref' => (string) $ref, 'status' => (string) $status), JSON_UNESCAPED_UNICODE);
    $ch = curl_init($url);
    curl_setopt_array($ch, array(
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 4,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_HTTPHEADER     => array(
            'Content-Type: application/json; charset=UTF-8',
            'X-RMCC-Sync-Token: ' . $sec,
        ),
        CURLOPT_USERAGENT      => 'RiadMylaya-CuisineSync/1.0',
    ));
    $res = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    rmcc_bilkis_cache_invalidate();
    if ($code === 200 && is_string($res)) {
        $dec = json_decode($res, true);
        return is_array($dec) && !empty($dec['ok']);
    }
    return false;
}

function rmcc_bilkis_availability($force_fresh = false) {
    $cache_file = rmcc_data_dir() . '/bilkis-avail-cache.json';
    $now = time();
    $cached = null;
    if (is_readable($cache_file)) {
        $raw = @file_get_contents($cache_file);
        $dec = $raw ? json_decode($raw, true) : null;
        if (is_array($dec) && isset($dec['fetched_at'], $dec['availability']) && is_array($dec['availability'])) {
            $cached = $dec;
            if (!$force_fresh && ($now - (int) $dec['fetched_at']) < 30) {
                return $dec;
            }
        }
    }
    $url = 'https://riadbilkis.com/wp-json/rbcc/v1/config?lang=fr';
    $body = false;
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 3,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_USERAGENT      => 'RiadMylaya-CuisineSync/1.0',
        ));
        $res = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($code === 200 && is_string($res) && $res !== '') $body = $res;
    } else {
        $ctx = stream_context_create(array('http' => array('timeout' => 3, 'user_agent' => 'RiadMylaya-CuisineSync/1.0')));
        $res = @file_get_contents($url, false, $ctx);
        if (is_string($res) && $res !== '') $body = $res;
    }
    if ($body !== false) {
        $json = json_decode($body, true);
        if (is_array($json) && isset($json['availability']) && is_array($json['availability']) && !empty($json['availability'])) {
            $keys = array_keys($json['availability']);
            sort($keys);
            $payload = array(
                'fetched_at'   => $now,
                'today'        => isset($json['today']) ? (string) $json['today'] : $keys[0],
                'max_date'     => end($keys),
                'availability' => $json['availability'],
            );
            @file_put_contents($cache_file, json_encode($payload), LOCK_EX);
            rmcc_sync_alert_clear('availability_uncertain');
            return $payload;
        }
    }
    if ($cached && ($now - (int) $cached['fetched_at']) < 120) {
        return $cached;
    }
    rmcc_sync_alert('availability_uncertain', 'Bilkis API unreachable and no fresh snapshot (<120s); slots temporarily blocked');
    return null;
}

function rmcc_slot_remaining($s, $date, $time, $booked, $ext = null) {
    if (!in_array($time, $s['slots'], true)) return 0;
    if (in_array($date, $s['closed'], true) || in_array($date . ' ' . $time, $s['closed'], true)) return 0;
    $dt = DateTimeImmutable::createFromFormat('Y-m-d', $date, rmcc_tz());
    if (!$dt) return 0;
    $dow = (int) $dt->format('N');
    if (!in_array($dow, $s['weekdays'], true)) return 0;
    if (rmcc_slot_start_ts($date, $time) < time() + $s['lead_hours'] * 3600) return 0;
    $b = isset($booked[$date][$time]) ? $booked[$date][$time] : array('groups' => 0, 'people' => 0);
    if ($s['mode'] === 'private') {
        $left = $b['groups'] > 0 ? 0 : $s['max_people'];
    } else {
        $left = max(0, min($s['max_people'], $s['slot_capacity'] - $b['people']));
    }
    if ($left <= 0) return 0;
    if (is_array($ext) && !empty($ext['availability'])) {
        $ext_today = isset($ext['today']) ? $ext['today'] : '';
        $ext_max   = isset($ext['max_date']) ? $ext['max_date'] : '';
        if ($ext_today !== '' && $ext_max !== '' && $date >= $ext_today && $date <= $ext_max) {
            $b_left = isset($ext['availability'][$date][$time]) ? (int) $ext['availability'][$date][$time] : 0;
            if ($b_left < $left) $left = $b_left;
        }
    }
    return $left;
}

function rmcc_availability($rows = null, $force_fresh_ext = false) {
    $s = rmcc_settings();
    $tz = rmcc_tz();
    $start = new DateTimeImmutable('today', $tz);
    $end = $start->modify('+' . $s['horizon_days'] . ' days');
    $ext = rmcc_bilkis_availability($force_fresh_ext);
    // Protection fail-closed : en cas de doute sur la disponibilité réelle (API Bilkis injoignable),
    // bloquer temporairement tous les créneaux afin d'empêcher toute double réservation.
    if ($ext === null) {
        return array();
    }
    if ($rows === null) $rows = rmcc_load_requests();
    $local_rows = array_values(array_filter($rows, function ($r) { return is_array($r) && !empty($r['sync_pending']); }));
    $booked = rmcc_booked_map($start->format('Y-m-d'), $end->format('Y-m-d'), rmcc_blocking_statuses($s), $local_rows);
    $out = array();
    for ($d = $start; $d <= $end; $d = $d->modify('+1 day')) {
        $date = $d->format('Y-m-d');
        $slots = array();
        foreach ($s['slots'] as $t) {
            $slots[$t] = rmcc_slot_remaining($s, $date, $t, $booked, $ext);
        }
        if (array_sum($slots) > 0) $out[$date] = $slots;
    }
    return $out;
}

function rmcc_check_slot($date, $time, $people, $rows = null, $use_cached_ext = false) {
    $s = rmcc_settings();
    $ext = rmcc_bilkis_availability(!$use_cached_ext);
    if ($ext === null) return 'sync_unavailable';
    if ($rows === null) $rows = rmcc_load_requests();
    $local_rows = array_values(array_filter($rows, function ($r) { return is_array($r) && !empty($r['sync_pending']); }));
    $booked = rmcc_booked_map($date, $date, rmcc_blocking_statuses($s), $local_rows);
    $left = rmcc_slot_remaining($s, $date, $time, $booked, $ext);
    if ($left <= 0) return 'slot_unavailable';
    if ($people > $left) return 'not_enough_places';
    return '';
}

function rmcc_public_menu($lang) {
    $out = array();
    foreach (rmcc_menu() as $cat => $items) {
        $out[$cat] = array();
        foreach ($items as $it) {
            if (empty($it['active'])) continue;
            $out[$cat][] = array(
                'id'    => $it['id'],
                'name'  => rmcc_tr($it['name'], $lang),
                'desc'  => rmcc_tr($it['desc'], $lang),
                'photo' => isset($it['photo']) ? $it['photo'] : '',
                'alt'   => isset($it['alt']) ? rmcc_tr($it['alt'], $lang) : '',
            );
        }
    }
    return $out;
}

function rmcc_texts($lang) {
    $all = array(
        'fr' => array(
            'cat_starters' => 'Entrées', 'cat_mains' => 'Plat principal', 'cat_desserts' => 'Dessert',
            'name' => 'Nom', 'date' => 'Date', 'time' => 'Horaire', 'people' => 'Participants',
            'allergies' => 'Allergies / restrictions', 'none' => 'Aucune', 'total' => 'Total',
            'unit' => 'par personne', 'ref' => 'Référence', 'email' => 'E-mail', 'whatsapp' => 'WhatsApp',
            'wa_intro' => 'Bonjour Riad Mylaya, je souhaite réserver un cours de cuisine marocaine.',
            'wa_outro' => 'Merci de me confirmer la disponibilité.',
            'pending_note' => 'Votre demande est en attente de confirmation : nous vérifions la disponibilité et revenons vers vous rapidement. Le cours se règle sur place en espèces.',
            'ack_subject' => 'Votre demande de cours de cuisine – Riad Mylaya (%s)',
            'ack_title' => 'Nous avons bien reçu votre demande',
            'ack_hello' => 'Bonjour %s,',
            'ack_body' => 'Merci pour votre demande de cours de cuisine marocaine au Riad Mylaya. Voici le récapitulatif :',
            'back_stay' => 'Retour à Préparer mon séjour',
            'sign' => 'À très bientôt au Riad Mylaya !',
        ),
        'en' => array(
            'cat_starters' => 'Starters', 'cat_mains' => 'Main course', 'cat_desserts' => 'Dessert',
            'name' => 'Name', 'date' => 'Date', 'time' => 'Time', 'people' => 'Participants',
            'allergies' => 'Allergies / dietary restrictions', 'none' => 'None', 'total' => 'Total',
            'unit' => 'per person', 'ref' => 'Reference', 'email' => 'E-mail', 'whatsapp' => 'WhatsApp',
            'wa_intro' => 'Hello Riad Mylaya, I would like to book a Moroccan cooking class.',
            'wa_outro' => 'Could you please confirm availability?',
            'pending_note' => 'Your request is awaiting confirmation: we are checking availability and will get back to you shortly. The class is paid on site in cash.',
            'ack_subject' => 'Your cooking class request – Riad Mylaya (%s)',
            'ack_title' => 'We have received your request',
            'ack_hello' => 'Hello %s,',
            'ack_body' => 'Thank you for your Moroccan cooking class request at Riad Mylaya. Here is your summary:',
            'back_stay' => 'Back to Prepare your stay',
            'sign' => 'See you soon at Riad Mylaya!',
        ),
        'es' => array(
            'cat_starters' => 'Entrantes', 'cat_mains' => 'Plato principal', 'cat_desserts' => 'Postre',
            'name' => 'Nombre', 'date' => 'Fecha', 'time' => 'Horario', 'people' => 'Participantes',
            'allergies' => 'Alergias / restricciones', 'none' => 'Ninguna', 'total' => 'Total',
            'unit' => 'por persona', 'ref' => 'Referencia', 'email' => 'E-mail', 'whatsapp' => 'WhatsApp',
            'wa_intro' => 'Hola Riad Mylaya, me gustaría reservar una clase de cocina marroquí.',
            'wa_outro' => 'Gracias por confirmarme la disponibilidad.',
            'pending_note' => 'Su solicitud está pendiente de confirmación: comprobamos la disponibilidad y le respondemos rápidamente. La clase se paga en el riad en efectivo.',
            'ack_subject' => 'Su solicitud de clase de cocina – Riad Mylaya (%s)',
            'ack_title' => 'Hemos recibido su solicitud',
            'ack_hello' => 'Hola %s:',
            'ack_body' => 'Gracias por su solicitud de clase de cocina marroquí en el Riad Mylaya. Este es el resumen:',
            'back_stay' => 'Volver a Preparar mi estancia',
            'sign' => '¡Hasta pronto en el Riad Mylaya!',
        ),
    );
    return $all[rmcc_lang($lang)];
}

function rmcc_format_date($date, $lang) {
    $d = DateTimeImmutable::createFromFormat('Y-m-d', $date, rmcc_tz());
    if (!$d) return $date;
    $days = array(
        'fr' => array('dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'),
        'en' => array('Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'),
        'es' => array('domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'),
    );
    $months = array(
        'fr' => array('janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'),
        'en' => array('January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'),
        'es' => array('enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'),
    );
    $l = rmcc_lang($lang);
    $dow = $days[$l][(int) $d->format('w')];
    $mon = $months[$l][(int) $d->format('n') - 1];
    $day = (int) $d->format('j');
    $y = $d->format('Y');
    if ($l === 'en') return "$dow, $mon $day, $y";
    if ($l === 'es') return "$dow $day de $mon de $y";
    return "$dow $day $mon $y";
}

function rmcc_money($amount, $currency) {
    $v = (float) $amount;
    $s = (floor($v) == $v) ? number_format($v, 0, ',', ' ') : number_format($v, 2, ',', ' ');
    return $s . ' ' . $currency;
}

function rmcc_summary_rows(array $r, $lang) {
    $t = rmcc_texts($lang);
    $menu = $r['menu'];
    $names = function ($cat) use ($menu, $lang) {
        $out = array();
        foreach (isset($menu[$cat]) ? (array) $menu[$cat] : array() as $it) {
            $out[] = rmcc_tr(isset($it['name']) ? $it['name'] : '', $lang);
        }
        return $out;
    };
    return array(
        'ref'       => array($t['ref'], $r['ref']),
        'name'      => array($t['name'], trim($r['first_name'] . ' ' . $r['last_name'])),
        'date'      => array($t['date'], rmcc_format_date($r['course_date'], $lang)),
        'time'      => array($t['time'], $r['course_time']),
        'people'    => array($t['people'], (string) (int) $r['people']),
        'starters'  => array($t['cat_starters'], $names('starters')),
        'mains'     => array($t['cat_mains'], $names('mains')),
        'desserts'  => array($t['cat_desserts'], $names('desserts')),
        'allergies' => array($t['allergies'], trim((string) $r['allergies']) !== '' ? $r['allergies'] : $t['none']),
        'total'     => array($t['total'], rmcc_money($r['total'], $r['currency']) . ' (' . (int) $r['people'] . ' × ' . rmcc_money($r['unit_price'], $r['currency']) . ')'),
    );
}

function rmcc_whatsapp_text(array $r, $lang) {
    $t = rmcc_texts($lang);
    $sep = rmcc_lang($lang) === 'fr' ? ' : ' : ': ';
    $lines = array($t['wa_intro'], '');
    foreach (rmcc_summary_rows($r, $lang) as $row) {
        if (is_array($row[1])) {
            $lines[] = '*' . $row[0] . '*' . rtrim($sep);
            foreach ($row[1] as $n) $lines[] = '• ' . $n;
        } else {
            $lines[] = '*' . $row[0] . '*' . $sep . $row[1];
        }
    }
    $lines[] = '';
    $lines[] = $t['wa_outro'];
    return implode("\n", $lines);
}

function rmcc_whatsapp_url(array $r, $lang) {
    $s = rmcc_settings();
    return 'https://wa.me/' . $s['whatsapp'] . '?text=' . rawurlencode(rmcc_whatsapp_text($r, $lang));
}

function rmcc_new_ref() {
    return 'RM-CC-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
}

function rmcc_client_ip_hash() {
    $ip = isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : '';
    return hash_hmac('sha256', $ip, 'rmcc-riadmylaya-salt');
}

function rmcc_rate_ok($hash) {
    $file = rmcc_data_dir() . '/ratelimit.json';
    $fp = @fopen($file, 'c+');
    if (!$fp) return true;
    flock($fp, LOCK_EX);
    $raw = stream_get_contents($fp);
    $data = $raw ? json_decode($raw, true) : array();
    if (!is_array($data)) $data = array();
    $now = time();
    $cutoff = $now - 3600;
    foreach ($data as $k => $hits) {
        $hits = array_values(array_filter((array) $hits, function ($t) use ($cutoff) { return $t > $cutoff; }));
        if ($hits) $data[$k] = $hits;
        else unset($data[$k]);
    }
    $cur = isset($data[$hash]) ? $data[$hash] : array();
    if (count($cur) >= 6) {
        flock($fp, LOCK_UN);
        fclose($fp);
        return false;
    }
    $cur[] = $now;
    $data[$hash] = $cur;
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($data));
    flock($fp, LOCK_UN);
    fclose($fp);
    return true;
}

function rmcc_esc($s) {
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function rmcc_mime_header($value) {
    if (preg_match('/^[\x20-\x7e]*$/', $value)) return $value;
    return '=?UTF-8?B?' . base64_encode($value) . '?=';
}

function rmcc_smtp_config() {
    $s = rmcc_settings();
    $cfg = array(
        'smtp_host'  => 'mail.privateemail.com',
        'smtp_port'  => 465,
        'smtp_user'  => '',
        'smtp_pass'  => '',
        'from_email' => $s['from_email'],
        'from_name'  => $s['from_name'],
        'ehlo_host'  => $s['domain'],
    );
    $local = dirname(__DIR__) . '/rm-mail-config.php';
    if (is_readable($local)) {
        $ov = include $local;
        if (is_array($ov)) {
            foreach (array('smtp_host', 'smtp_port', 'smtp_user', 'smtp_pass') as $k) {
                if (!empty($ov[$k])) $cfg[$k] = $ov[$k];
            }
        }
    }
    return $cfg;
}

function rmcc_smtp_send($cfg, array $recipients, $headers, $body, &$err) {
    if (empty($cfg['smtp_user']) || empty($cfg['smtp_pass'])) {
        $err = 'missing smtp credentials';
        return false;
    }
    $ctx = stream_context_create(array('ssl' => array('verify_peer' => true, 'verify_peer_name' => true)));
    $fp = @stream_socket_client('ssl://' . $cfg['smtp_host'] . ':' . $cfg['smtp_port'], $eno, $estr, 15, STREAM_CLIENT_CONNECT, $ctx);
    if (!$fp) {
        $err = 'connect: ' . $estr;
        return false;
    }
    stream_set_timeout($fp, 20);
    $read = function () use ($fp) {
        $out = '';
        while (($l = fgets($fp, 1024)) !== false) {
            $out .= $l;
            if (strlen($l) < 4 || $l[3] !== '-') break;
        }
        return $out;
    };
    $cmd = function ($line, $expect) use ($fp, $read, &$err) {
        if ($line !== null) fwrite($fp, $line . "\r\n");
        $res = $read();
        if (strpos($res, (string) $expect) !== 0) {
            $err = trim(($line === null ? 'banner' : preg_replace('/^(AUTH|PASS).*/', '$1 ***', $line)) . ' -> ' . $res);
            return false;
        }
        return true;
    };
    $ok = $cmd(null, 220)
        && $cmd('EHLO ' . $cfg['ehlo_host'], 250)
        && $cmd('AUTH LOGIN', 334)
        && $cmd(base64_encode($cfg['smtp_user']), 334)
        && $cmd(base64_encode($cfg['smtp_pass']), 235)
        && $cmd('MAIL FROM:<' . $cfg['from_email'] . '>', 250);
    if ($ok) {
        foreach ($recipients as $rcpt) {
            if (!$cmd('RCPT TO:<' . $rcpt . '>', 250)) {
                $ok = false;
                break;
            }
        }
    }
    if ($ok && $cmd('DATA', 354)) {
        $data = $headers . "\r\n" . $body;
        $data = preg_replace('/^\./m', '..', str_replace("\n", "\r\n", str_replace("\r\n", "\n", $data)));
        fwrite($fp, $data . "\r\n.\r\n");
        $ok = $cmd(null, 250);
    } else {
        $ok = false;
    }
    @fwrite($fp, "QUIT\r\n");
    @fclose($fp);
    return $ok;
}

function rmcc_mail_table(array $rows) {
    $html = '<table role="presentation" cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;font-size:15px;">';
    foreach ($rows as $row) {
        $val = is_array($row[1])
            ? implode('<br>', array_map(function ($n) { return '• ' . rmcc_esc($n); }, $row[1]))
            : nl2br(rmcc_esc($row[1]));
        $html .= '<tr><td style="padding:9px 10px;border-bottom:1px solid #E6D3C4;color:#4A3B2C;width:38%;vertical-align:top;font-weight:600;">'
            . rmcc_esc($row[0]) . '</td><td style="padding:9px 10px;border-bottom:1px solid #E6D3C4;color:#33291F;">' . $val . '</td></tr>';
    }
    return $html . '</table>';
}

function rmcc_mail_layout($title, $inner) {
    return '<!DOCTYPE html><html><body style="margin:0;background:#F5EDE4;font-family:Helvetica,Arial,sans-serif;color:#33291F;">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F5EDE4;padding:24px 10px;"><tr><td align="center">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#FBF7F2;border:1px solid #E6D3C4;border-radius:12px;overflow:hidden;">'
        . '<tr><td style="background:#C75B39;padding:20px 24px;color:#fff;font-family:Georgia,serif;font-size:22px;">Riad Mylaya · Marrakech</td></tr>'
        . '<tr><td style="padding:24px;"><h1 style="margin:0 0 16px;font-family:Georgia,serif;font-size:24px;color:#A8341C;font-weight:600;">' . rmcc_esc($title) . '</h1>'
        . $inner . '</td></tr></table></td></tr></table></body></html>';
}

function rmcc_btn($href, $label, $bg) {
    return '<a href="' . rmcc_esc($href) . '" style="display:inline-block;margin:6px 6px 0 0;padding:12px 18px;border-radius:8px;background:' . $bg . ';color:#fff;text-decoration:none;font-weight:700;">' . rmcc_esc($label) . '</a>';
}

function rmcc_send_html(array $toList, $subject, $html, $replyTo = '', $autoSubmitted = false) {
    $cfg = rmcc_smtp_config();
    $toHeader = implode(', ', $toList);
    $headers = 'From: ' . rmcc_mime_header($cfg['from_name']) . ' <' . $cfg['from_email'] . ">\r\n"
        . 'To: ' . $toHeader . "\r\n"
        . 'Subject: ' . rmcc_mime_header($subject) . "\r\n"
        . 'Date: ' . date('r') . "\r\n"
        . 'Message-ID: <' . bin2hex(random_bytes(10)) . '@' . $cfg['ehlo_host'] . ">\r\n";
    if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $headers .= 'Reply-To: ' . $replyTo . "\r\n";
    }
    if ($autoSubmitted) {
        $headers .= "Auto-Submitted: auto-replied\r\n";
    }
    $headers .= "MIME-Version: 1.0\r\n"
        . "Content-Type: text/html; charset=UTF-8\r\n"
        . "Content-Transfer-Encoding: base64\r\n";
    $body = chunk_split(base64_encode($html));
    $err = '';
    $ok = rmcc_smtp_send($cfg, $toList, $headers, $body, $err);
    if (!$ok) {
        error_log('[rmcc] SMTP error to ' . $toHeader . ': ' . $err);
    }
    return array($ok, $err);
}

function rmcc_mail_new_request(array $r) {
    $s = rmcc_settings();
    $log = array();
    if (!empty($s['notify_emails'])) {
        $rows = rmcc_summary_rows($r, 'fr');
        $rows['email'] = array('E-mail', $r['email']);
        $rows['whatsapp'] = array('WhatsApp', $r['whatsapp']);
        $rows['lang'] = array('Langue du client', strtoupper($r['lang']));
        $wa = 'https://wa.me/' . preg_replace('/\D/', '', $r['whatsapp']);
        $inner = '<p style="margin:0 0 14px;">Nouvelle demande de cours de cuisine au Riad Mylaya, <strong>en attente de votre confirmation</strong>.</p>'
            . rmcc_mail_table($rows)
            . '<p style="margin:18px 0 0;">' . rmcc_btn($wa, 'Écrire au client sur WhatsApp', '#25d366') . '</p>';
        $subject = 'Cours de cuisine – nouvelle demande ' . $r['ref'] . ' – ' . rmcc_format_date($r['course_date'], 'fr') . ' ' . $r['course_time'];
        list($ok, $err) = rmcc_send_html($s['notify_emails'], $subject, rmcc_mail_layout('Nouvelle demande de cours de cuisine', $inner), $r['email'], false);
        $log[] = ($ok ? 'OK' : 'FAIL(' . $err . ')') . ' team -> ' . implode(', ', $s['notify_emails']);
    }
    $l = rmcc_lang($r['lang']);
    $t = rmcc_texts($l);
    $stayUrl = isset($s['stay_urls'][$l]) ? $s['stay_urls'][$l] : $s['stay_urls']['fr'];
    $inner = '<p style="margin:0 0 12px;">' . rmcc_esc(sprintf($t['ack_hello'], $r['first_name'])) . '</p>'
        . '<p style="margin:0 0 16px;">' . rmcc_esc($t['ack_body']) . '</p>'
        . rmcc_mail_table(rmcc_summary_rows($r, $l))
        . '<p style="margin:16px 0 0;">' . rmcc_esc($t['pending_note']) . '</p>'
        . '<p style="margin:14px 0 0;">'
        . rmcc_btn('https://wa.me/' . $s['whatsapp'], 'WhatsApp', '#25d366')
        . rmcc_btn($stayUrl, $t['back_stay'], '#C75B39')
        . '</p>'
        . '<p style="margin:18px 0 0;color:#4A3B2C;">' . rmcc_esc($t['sign']) . '</p>';
    list($okC, $errC) = rmcc_send_html(array($r['email']), sprintf($t['ack_subject'], $r['ref']), rmcc_mail_layout($t['ack_title'], $inner), $s['from_email'], true);
    $log[] = ($okC ? 'OK' : 'FAIL(' . $errC . ')') . ' client(' . strtoupper($l) . ') -> ' . $r['email'];
    return $log;
}

function rmcc_json(array $payload, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('X-LiteSpeed-Cache-Control: no-cache');
    $flags = JSON_UNESCAPED_UNICODE;
    if (defined('JSON_INVALID_UTF8_SUBSTITUTE')) $flags |= JSON_INVALID_UTF8_SUBSTITUTE;
    echo json_encode($payload, $flags);
    exit;
}
