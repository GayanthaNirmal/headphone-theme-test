<?php
/**
 * WooCommerce Functions
 *
 * @package AuraAudio
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Remove default WooCommerce wrappers
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

function aura_woo_wrapper_start() {
    echo '<main id="primary" class="aura-woo-main"><div class="aura-container">';
}
add_action( 'woocommerce_before_main_content', 'aura_woo_wrapper_start', 10 );

function aura_woo_wrapper_end() {
    echo '</div></main>';
}
add_action( 'woocommerce_after_main_content', 'aura_woo_wrapper_end', 10 );

/**
 * Remove default WooCommerce sidebar
 */
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/**
 * Change number of products per row
 */
function aura_woo_loop_columns() {
    return 3;
}
add_filter( 'loop_shop_columns', 'aura_woo_loop_columns' );

/**
 * Change number of products per page
 */
function aura_woo_products_per_page() {
    return 12;
}
add_filter( 'loop_shop_per_page', 'aura_woo_products_per_page' );

/**
 * Change related products count
 */
function aura_woo_related_products( $args ) {
    $args['posts_per_page'] = 4;
    $args['columns'] = 4;
    return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'aura_woo_related_products' );

/**
 * Add custom product badges
 */
function aura_woo_product_badge() {
    global $product;
    if ( $product->is_on_sale() ) {
        $regular = (float) $product->get_regular_price();
        $sale = (float) $product->get_sale_price();
        if ( $regular > 0 ) {
            $percentage = round( ( ( $regular - $sale ) / $regular ) * 100 );
            echo '<span class="aura-badge aura-badge--sale">-' . esc_html( $percentage ) . '%</span>';
        }
    }
    if ( $product->is_featured() ) {
        echo '<span class="aura-badge aura-badge--featured">Featured</span>';
    }
    if ( $product->get_date_created() ) {
        $created = $product->get_date_created()->getTimestamp();
        $now = time();
        if ( ( $now - $created ) < ( 30 * DAY_IN_SECONDS ) ) {
            echo '<span class="aura-badge aura-badge--new">New</span>';
        }
    }
}
add_action( 'woocommerce_before_shop_loop_item_title', 'aura_woo_product_badge', 9 );

/**
 * Customize add to cart button text
 */
function aura_woo_add_to_cart_text( $text, $product ) {
    if ( $product->is_type( 'simple' ) ) {
        return __( 'Add to Cart', 'aura-audio' );
    }
    return $text;
}
add_filter( 'woocommerce_product_add_to_cart_text', 'aura_woo_add_to_cart_text', 10, 2 );

/**
 * AJAX add to cart for single product
 */
function aura_woo_ajax_add_to_cart() {
    check_ajax_referer( 'aura_nonce', 'nonce' );

    $product_id = absint( $_POST['product_id'] );
    $quantity = isset( $_POST['quantity'] ) ? absint( $_POST['quantity'] ) : 1;

    if ( $product_id <= 0 ) {
        wp_send_json_error( array( 'message' => 'Invalid product.' ) );
    }

    $added = WC()->cart->add_to_cart( $product_id, $quantity );

    if ( $added ) {
        $count = WC()->cart->get_cart_contents_count();
        $total = WC()->cart->get_cart_total();
        wp_send_json_success( array(
            'message' => 'Product added to cart!',
            'count'   => $count,
            'total'   => $total,
        ) );
    } else {
        wp_send_json_error( array( 'message' => 'Could not add to cart.' ) );
    }
}
add_action( 'wp_ajax_aura_add_to_cart', 'aura_woo_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_aura_add_to_cart', 'aura_woo_ajax_add_to_cart' );

/**
 * Update cart count fragment
 */
function aura_woo_cart_count_fragment( $fragments ) {
    $count = WC()->cart->get_cart_contents_count();
    $fragments['.aura-cart-count'] = '<span class="aura-cart-count">' . esc_html( $count ) . '</span>';
    return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'aura_woo_cart_count_fragment' );

/**
 * Quick view AJAX handler
 */
function aura_woo_quick_view() {
    check_ajax_referer( 'aura_nonce', 'nonce' );

    $product_id = absint( $_POST['product_id'] );
    $product = wc_get_product( $product_id );

    if ( ! $product ) {
        wp_send_json_error( 'Product not found.' );
    }

    $data = array(
        'id'          => $product->get_id(),
        'name'        => $product->get_name(),
        'price_html'  => $product->get_price_html(),
        'image'       => wp_get_attachment_url( $product->get_image_id() ),
        'description' => $product->get_short_description(),
        'permalink'   => $product->get_permalink(),
        'in_stock'    => $product->is_in_stock(),
        'rating'      => $product->get_average_rating(),
    );

    wp_send_json_success( $data );
}
add_action( 'wp_ajax_aura_quick_view', 'aura_woo_quick_view' );
add_action( 'wp_ajax_nopriv_aura_quick_view', 'aura_woo_quick_view' );

/**
 * Customize WooCommerce breadcrumb
 */
function aura_woo_breadcrumb_defaults( $defaults ) {
    $defaults['delimiter']   = ' <span class="breadcrumb-sep">/</span> ';
    $defaults['wrap_before'] = '<nav class="aura-breadcrumb">';
    $defaults['wrap_after']  = '</nav>';
    return $defaults;
}
add_filter( 'woocommerce_breadcrumb_defaults', 'aura_woo_breadcrumb_defaults' );

/**
 * Remove product meta (category/tags on single product)
 * We'll display them in a custom way
 */
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );

/**
 * Add product schema markup
 */
function aura_woo_product_schema() {
    if ( ! is_product() ) return;
    global $product;
    $schema = array(
        '@context'    => 'https://schema.org',
        '@type'       => 'Product',
        'name'        => $product->get_name(),
        'description' => wp_strip_all_tags( $product->get_short_description() ),
        'image'       => wp_get_attachment_url( $product->get_image_id() ),
        'offers'      => array(
            '@type'         => 'Offer',
            'price'         => $product->get_price(),
            'priceCurrency' => get_woocommerce_currency(),
            'availability'  => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        ),
    );
    echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>';
}
add_action( 'wp_head', 'aura_woo_product_schema' );
