<?php
/**
 * Theme Setup
 *
 * @package AuraAudio
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function aura_theme_setup() {
    // Make theme available for translation
    load_theme_textdomain( 'aura-audio', AURA_THEME_DIR . '/languages' );

    // Add default posts and comments RSS feed links to head
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails
    add_theme_support( 'post-thumbnails' );

    // Custom image sizes
    add_image_size( 'aura-product-card', 400, 400, true );
    add_image_size( 'aura-product-large', 800, 800, true );
    add_image_size( 'aura-hero', 1920, 1080, true );
    add_image_size( 'aura-testimonial', 80, 80, true );

    // Register navigation menus
    register_nav_menus( array(
        'primary'    => esc_html__( 'Primary Menu', 'aura-audio' ),
        'footer'     => esc_html__( 'Footer Menu', 'aura-audio' ),
        'mobile'     => esc_html__( 'Mobile Menu', 'aura-audio' ),
    ) );

    // Switch default core markup to output valid HTML5
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Custom logo
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // WooCommerce support
    add_theme_support( 'woocommerce', array(
        'thumbnail_image_width' => 400,
        'gallery_thumbnail_image_width' => 100,
        'single_image_width' => 800,
        'product_grid' => array(
            'default_rows'    => 3,
            'min_rows'        => 1,
            'default_columns' => 3,
            'min_columns'     => 1,
            'max_columns'     => 4,
        ),
    ) );

    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    // Responsive embeds
    add_theme_support( 'responsive-embeds' );

    // Wide and full alignment for Gutenberg
    add_theme_support( 'align-wide' );

    // Editor styles
    add_theme_support( 'editor-styles' );
}
add_action( 'after_setup_theme', 'aura_theme_setup' );

/**
 * Register widget areas.
 */
function aura_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 1', 'aura-audio' ),
        'id'            => 'footer-1',
        'description'   => esc_html__( 'Footer widget area column 1.', 'aura-audio' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 2', 'aura-audio' ),
        'id'            => 'footer-2',
        'description'   => esc_html__( 'Footer widget area column 2.', 'aura-audio' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 3', 'aura-audio' ),
        'id'            => 'footer-3',
        'description'   => esc_html__( 'Footer widget area column 3.', 'aura-audio' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 4', 'aura-audio' ),
        'id'            => 'footer-4',
        'description'   => esc_html__( 'Footer widget area column 4.', 'aura-audio' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Shop Sidebar', 'aura-audio' ),
        'id'            => 'shop-sidebar',
        'description'   => esc_html__( 'Sidebar for shop pages.', 'aura-audio' ),
        'before_widget' => '<div id="%1$s" class="widget shop-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );
}
add_action( 'widgets_init', 'aura_widgets_init' );

/**
 * Add preconnect for Google Fonts.
 */
function aura_resource_hints( $urls, $relation_type ) {
    if ( 'preconnect' === $relation_type ) {
        $urls[] = array(
            'href' => 'https://fonts.googleapis.com',
            'crossorigin',
        );
        $urls[] = array(
            'href' => 'https://fonts.gstatic.com',
            'crossorigin',
        );
    }
    return $urls;
}
add_filter( 'wp_resource_hints', 'aura_resource_hints', 10, 2 );

/**
 * Add custom body classes
 */
function aura_body_classes( $classes ) {
    $classes[] = 'aura-dark-theme';

    if ( is_front_page() ) {
        $classes[] = 'aura-front-page';
    }

    if ( class_exists( 'WooCommerce' ) ) {
        $classes[] = 'aura-woo-active';
    }

    // Check for reduced motion preference
    $classes[] = 'aura-animations-enabled';

    return $classes;
}
add_filter( 'body_class', 'aura_body_classes' );
