<?php
/**
 * Plugin Name: Razak Gold Price (Malaysia Regions)
 * Plugin URI: https://razak.com.my
 * Description: MYR-based gold pricing with fixed adjustments by Malaysia region (KL, Penang, Johor, Sarawak)
 * Version: 1.0.0
 * Author: Razak Gold House
 */

if (!defined('ABSPATH')) exit;

define('RAZAK_GOLD_PATH', plugin_dir_path(__FILE__));

require_once RAZAK_GOLD_PATH . 'includes/fetch-gold-myr.php';
require_once RAZAK_GOLD_PATH . 'includes/region-pricing.php';

/**
 * REST API Endpoint
 * /wp-json/razak/v1/gold-price?region=PG
 */
add_action('rest_api_init', function () {
    register_rest_route('razak/v1', '/gold-price', [
        'methods'  => 'GET',
        'callback' => 'razak_gold_api_response',
        'permission_callback' => '__return_true'
    ]);
});

function razak_gold_api_response($request) {

    $region = strtoupper($request->get_param('region') ?? 'KL');

    $data = razak_calculate_region_price($region);

    if (!$data) {
        return new WP_Error(
            'invalid_region',
            'Invalid region code',
            ['status' => 400]
        );
    }

    return $data;
}

/**
 * Shortcode
 * [razak_gold_price region="PG"]
 */
add_shortcode('razak_gold_price', function ($atts) {

    $atts = shortcode_atts([
        'region' => 'KL'
    ], $atts);

    $data = razak_calculate_region_price(strtoupper($atts['region']));
    if (!$data) return '';

    return sprintf(
        '<div class="razak-gold-price">
            <strong>%s</strong><br>
            Spot: RM %s<br>
            Buy: RM %s<br>
            Sell: RM %s
        </div>',
        esc_html($data['label']),
        esc_html($data['spot']),
        esc_html($data['buy']),
        esc_html($data['sell'])
    );
});
