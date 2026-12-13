<?php
define('RMCC_ENTRY', true);
require_once __DIR__ . '/lib.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    rmcc_json(array('ok' => false, 'error' => 'method'), 405);
}

$lang = rmcc_lang(isset($_GET['lang']) ? $_GET['lang'] : 'fr');
$s = rmcc_settings();

rmcc_resync_pending();
rmcc_check_cron_health();

rmcc_json(array(
    'lang'         => $lang,
    'price'        => (float) $s['price'],
    'currency'     => $s['currency'],
    'min_people'   => $s['min_people'],
    'max_people'   => $s['max_people'],
    'quota'        => $s['quota'],
    'slots'        => $s['slots'],
    'duration'     => rmcc_tr($s['duration'], $lang),
    'menu'         => rmcc_public_menu($lang),
    'availability' => rmcc_availability(),
    'today'        => date('Y-m-d'),
));
