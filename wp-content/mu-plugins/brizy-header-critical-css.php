<?php
/*
Plugin Name: Brizy Header Critical CSS
Description: Prevents desktop/mobile Brizy menu flash before full styles finish loading.
*/

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_head', function () {
    if (!is_front_page()) {
        return;
    }
    ?>
<style id="razak-brizy-header-critical-css">
.brz .brz-menu__container .brz-menu__mmenu,
.brz .brz-menu__container .brz-mm-menu__icon {
    display: none !important;
}

@media (max-width: 991px) {
    .brz .brz-menu__container > .brz-menu__preview:not(.brz-menu__mmenu) {
        display: none !important;
    }

    .brz .brz-menu__container .brz-menu__mmenu,
    .brz .brz-menu__container .brz-mm-menu__icon {
        display: flex !important;
    }

    .brz .brz-menu__container nav.brz-menu__mmenu {
        display: block !important;
    }
}
</style>
    <?php
}, 0);
