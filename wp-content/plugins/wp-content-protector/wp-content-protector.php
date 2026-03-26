<?php
/*
Plugin Name: WP Content Protector
Plugin URI: https://rankngmatter.com
Description: Protects your pages from right-click, view-source, and DevTools inspection.
Version: 1.0
Author: Ranking Matter
*/

if (!defined('ABSPATH')) exit; // Exit if accessed directly

// -----------------------------
// 1. Enqueue JS script
// -----------------------------
function wcp_enqueue_scripts() {
    wp_enqueue_script('wcp-protect-js', plugin_dir_url(__FILE__) . 'protect.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'wcp_enqueue_scripts');