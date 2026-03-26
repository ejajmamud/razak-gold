<?php

function razak_calculate_region_price($region) {

    $regions = include __DIR__ . '/gold-regions.php';

    if (!isset($regions[$region])) return false;

    $spotMYR = razak_get_gold_price_myr(); // MYR per gram
    if (!$spotMYR) return false;

    $r = $regions[$region];

    $buy  = $spotMYR - $r['buy_fixed'];
    $sell = $spotMYR + $r['sell_fixed'];

    return [
        'region'    => $region,
        'label'     => $r['label'],
        'currency'  => 'MYR',
        'spot'      => round($spotMYR, 2),
        'buy'       => round($buy, 2),
        'sell'      => round($sell, 2),
        'timestamp' => current_time('mysql')
    ];
}
