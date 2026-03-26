<?php

function razak_calculate_region_price($region) {

    $regionsFile = RAZAK_GOLD_PATH . 'includes/gold-regions.php';

    if (!file_exists($regionsFile)) {
        return false;
    }

    $regions = require $regionsFile;

    if (!is_array($regions) || !isset($regions[$region])) {
        return false;
    }

    $spot = razak_get_gold_price_myr();
    if (!$spot) return false;

    $r = $regions[$region];

    $buy  = max(0, $spot - $r['buy_fixed']);
    $sell = $spot + $r['sell_fixed'];

    return [
        'region'    => $region,
        'label'     => $r['label'],
        'currency'  => 'MYR',
        'spot'      => round($spot, 2),
        'buy'       => round($buy, 2),
        'sell'      => round($sell, 2),
        'timestamp' => current_time('mysql')
    ];
}