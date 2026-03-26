<?php

function razak_get_gold_price_myr() {

    $cached = get_transient('razak_gold_myr');
    if ($cached !== false) return $cached;

    $apiKey = 'YOUR_METALPRICEAPI_KEY';

    $url = "https://api.metalpriceapi.com/v1/latest?api_key={$apiKey}&base=USD&symbols=XAU";

    $response = wp_remote_get($url, ['timeout' => 10]);
    if (is_wp_error($response)) return false;

    $body = json_decode(wp_remote_retrieve_body($response), true);
    if (!isset($body['rates']['XAU'])) return false;

    $usdPerOz = $body['rates']['XAU'];

    // USD → MYR (keep fixed or replace later with FX API)
    $usdToMyr = 4.70;

    // Troy oz → gram
    $myrPerGram = ($usdPerOz * $usdToMyr) / 31.1035;

    set_transient('razak_gold_myr', $myrPerGram, 30);

    return $myrPerGram;
}