<?php
/**
 * Aura Audio Theme Functions
 *
 * @package AuraAudio
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Theme constants
define( 'AURA_THEME_VERSION', '1.0.0' );
define( 'AURA_THEME_DIR', get_template_directory() );
define( 'AURA_THEME_URI', get_template_directory_uri() );

/**
 * Include theme files
 */
require_once AURA_THEME_DIR . '/inc/theme-setup.php';
require_once AURA_THEME_DIR . '/inc/enqueue.php';
require_once AURA_THEME_DIR . '/inc/customizer.php';
require_once AURA_THEME_DIR . '/inc/helper-functions.php';
require_once AURA_THEME_DIR . '/inc/ajax.php';

// WooCommerce functions (only if WooCommerce is active)
if ( class_exists( 'WooCommerce' ) ) {
    require_once AURA_THEME_DIR . '/inc/woocommerce-functions.php';
}
