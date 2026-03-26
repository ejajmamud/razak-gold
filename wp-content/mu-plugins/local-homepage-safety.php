<?php
/*
Plugin Name: Local Homepage Safety
Description: Local-only cleanup for unsafe third-party script injections and duplicate legacy assets.
*/

if (!defined('ABSPATH')) {
    exit;
}

function razak_is_local_host() {
    $host = $_SERVER['HTTP_HOST'] ?? '';
    return in_array($host, ['localhost', '127.0.0.1', 'localhost:80', '127.0.0.1:80'], true)
        || str_starts_with($host, 'localhost:')
        || str_starts_with($host, '127.0.0.1:');
}

add_action('wp_enqueue_scripts', function () {
    if (!razak_is_local_host() || !is_front_page()) {
        return;
    }

    wp_dequeue_script('razak-gold-script-js');
    wp_deregister_script('razak-gold-script-js');
}, 999);

add_action('template_redirect', function () {
    if (!razak_is_local_host() || !is_front_page()) {
        return;
    }

    ob_start(function ($html) {
        $patterns = [
            '#\s*<script[^>]+src="https://razak\.com\.my/goldprice/scripts\.js\?ver=[^"]+"[^>]*></script>#i',
            '#\s*<script[^>]+src="https://cdnjs\.cloudflare\.com/ajax/libs/jquery/1\.9\.1/jquery\.min\.js"[^>]*></script>#i',
            '#\s*<script[^>]+src="https://analytics\.ahrefs\.com/analytics\.js"[^>]*></script>#i',
            '#\s*<script[^>]+src="https://www\.googletagmanager\.com/gtag/js\?id=[^"]+"[^>]*></script>#i',
            '#\s*<script>\s*window\.dataLayer\s*=\s*window\.dataLayer\s*\|\|\s*\[\];\s*function gtag\(\)\{dataLayer\.push\(arguments\);\}\s*gtag\(\'js\',\s*new Date\(\)\);\s*gtag\(\'config\',\s*\'[^\']+\'\);\s*</script>#is',
        ];

        $html = preg_replace($patterns, '', $html);
        $html = str_replace('src="/goldprice/scripts.js"', 'src="http://localhost/razak/goldprice/scripts.js"', $html);
        $html = str_replace('http://localhost/wp-content/', 'http://localhost/razak/wp-content/', $html);
        if (!str_contains($html, 'function gtag(){')) {
            $html = str_replace(
                '</head>',
                "<script>window.dataLayer=window.dataLayer||[];function gtag(){window.dataLayer.push(arguments);}</script>\n</head>",
                $html
            );
        }

        return $html;
    });
}, 0);
