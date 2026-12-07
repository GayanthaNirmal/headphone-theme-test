<?php
/**
 * Enqueue scripts and styles
 *
 * @package AuraAudio
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enqueue theme styles
 */
function aura_enqueue_styles() {
    // Google Fonts - Inter + Space Grotesk + Playfair Display
    wp_enqueue_style(
        'aura-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&display=swap',
        array(),
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'aura-main',
        AURA_THEME_URI . '/assets/css/main.css',
        array(),
        AURA_THEME_VERSION
    );

    // Component styles
    wp_enqueue_style(
        'aura-components',
        AURA_THEME_URI . '/assets/css/components.css',
        array( 'aura-main' ),
        AURA_THEME_VERSION
    );

    // Responsive stylesheet
    wp_enqueue_style(
        'aura-responsive',
        AURA_THEME_URI . '/assets/css/responsive.css',
        array( 'aura-main' ),
        AURA_THEME_VERSION
    );

    // WooCommerce stylesheet (only if WooCommerce is active)
    if ( class_exists( 'WooCommerce' ) ) {
        wp_enqueue_style(
            'aura-woocommerce',
            AURA_THEME_URI . '/assets/css/woocommerce.css',
            array( 'aura-main' ),
            AURA_THEME_VERSION
        );
    }

    // Theme base stylesheet
    wp_enqueue_style(
        'aura-style',
        get_stylesheet_uri(),
        array( 'aura-main' ),
        AURA_THEME_VERSION
    );
}
add_action( 'wp_enqueue_scripts', 'aura_enqueue_styles' );

/**
 * Enqueue theme scripts
 */
function aura_enqueue_scripts() {
    // GSAP Core
    wp_enqueue_script(
        'gsap',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
        array(),
        '3.12.5',
        true
    );

    // GSAP ScrollTrigger
    wp_enqueue_script(
        'gsap-scrolltrigger',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',
        array( 'gsap' ),
        '3.12.5',
        true
    );

    // GSAP ScrollToPlugin
    wp_enqueue_script(
        'gsap-scrollto',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollToPlugin.min.js',
        array( 'gsap' ),
        '3.12.5',
        true
    );

    // Three.js - only on front page and single product pages
    if ( is_front_page() || ( class_exists( 'WooCommerce' ) && is_product() ) ) {
        wp_enqueue_script(
            'three-js',
            'https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js',
            array(),
            'r128',
            true
        );

        // Three.js Scene (hero 3D headphone)
        if ( is_front_page() ) {
            wp_enqueue_script(
                'aura-three-scene',
                AURA_THEME_URI . '/assets/js/three-scene.js',
                array( 'three-js' ),
                AURA_THEME_VERSION,
                true
            );
        }

        // Product viewer on single product
        if ( class_exists( 'WooCommerce' ) && is_product() ) {
            wp_enqueue_script(
                'aura-product-viewer',
                AURA_THEME_URI . '/assets/js/product-viewer.js',
                array( 'three-js' ),
                AURA_THEME_VERSION,
                true
            );
        }
    }

    // GSAP Animations
    wp_enqueue_script(
        'aura-gsap-animations',
        AURA_THEME_URI . '/assets/js/gsap-animations.js',
        array( 'gsap', 'gsap-scrolltrigger' ),
        AURA_THEME_VERSION,
        true
    );

    // Main theme script
    wp_enqueue_script(
        'aura-main',
        AURA_THEME_URI . '/assets/js/main.js',
        array( 'jquery' ),
        AURA_THEME_VERSION,
        true
    );

    // Localize script for AJAX
    wp_localize_script( 'aura-main', 'auraAjax', array(
        'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
        'nonce'     => wp_create_nonce( 'aura_nonce' ),
        'themeUri'  => AURA_THEME_URI,
        'homeUrl'   => home_url(),
        'isWoo'     => class_exists( 'WooCommerce' ) ? 'true' : 'false',
    ) );

    // Comment reply script
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'aura_enqueue_scripts' );

/**
 * Add async/defer attributes to scripts
 */
function aura_script_attributes( $tag, $handle, $src ) {
    $async_scripts = array( 'gsap', 'gsap-scrolltrigger', 'three-js' );

    if ( in_array( $handle, $async_scripts, true ) ) {
        return str_replace( ' src', ' defer src', $tag );
    }

    return $tag;
}
add_filter( 'script_loader_tag', 'aura_script_attributes', 10, 3 );

/**
 * Preload critical assets
 */
function aura_preload_assets() {
    if ( is_front_page() ) {
        echo '<link rel="preload" href="' . esc_url( AURA_THEME_URI . '/assets/css/main.css' ) . '" as="style">' . "\n";
        echo '<link rel="preload" href="' . esc_url( AURA_THEME_URI . '/assets/js/three-scene.js' ) . '" as="script">' . "\n";
    }
}
add_action( 'wp_head', 'aura_preload_assets', 1 );
