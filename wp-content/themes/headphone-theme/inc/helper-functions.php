<?php
/**
 * Helper Functions
 * @package AuraAudio
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function aura_excerpt( $length = 20 ) {
    $words = explode( ' ', get_the_excerpt() );
    return count( $words ) > $length ? implode( ' ', array_slice( $words, 0, $length ) ) . '&hellip;' : get_the_excerpt();
}

function aura_icon( $name, $class = '' ) {
    $icons = array(
        'cart' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>',
        'search' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" xmlns="http://www.w3.org/2000/svg"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
        'user' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" xmlns="http://www.w3.org/2000/svg"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
        'heart' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" xmlns="http://www.w3.org/2000/svg"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>',
        'menu' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" xmlns="http://www.w3.org/2000/svg"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>',
        'close' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" xmlns="http://www.w3.org/2000/svg"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
        'arrow-right' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" xmlns="http://www.w3.org/2000/svg"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
        'star' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
        'star-empty' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" xmlns="http://www.w3.org/2000/svg"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
        'headphones' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" xmlns="http://www.w3.org/2000/svg"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>',
        'chevron-up' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" xmlns="http://www.w3.org/2000/svg"><polyline points="18 15 12 9 6 15"/></svg>',
    );
    if ( ! isset( $icons[ $name ] ) ) return '';
    $cls = 'aura-icon aura-icon--' . esc_attr( $name ) . ( $class ? ' ' . esc_attr( $class ) : '' );
    return '<span class="' . $cls . '">' . $icons[ $name ] . '</span>';
}

function aura_star_rating( $rating = 5 ) {
    $out = '<div class="aura-stars">';
    for ( $i = 1; $i <= 5; $i++ ) $out .= $i <= $rating ? aura_icon( 'star' ) : aura_icon( 'star-empty' );
    return $out . '</div>';
}

function aura_get_wishlist() {
    if ( is_user_logged_in() ) {
        $w = get_user_meta( get_current_user_id(), 'aura_wishlist', true );
    } else {
        $w = isset( $_COOKIE['aura_wishlist'] ) ? json_decode( sanitize_text_field( wp_unslash( $_COOKIE['aura_wishlist'] ) ), true ) : array();
    }
    return is_array( $w ) ? $w : array();
}

function aura_is_in_wishlist( $id ) {
    return in_array( (int) $id, aura_get_wishlist(), true );
}

function aura_breadcrumb() {
    if ( is_front_page() ) return;
    echo '<nav class="aura-breadcrumb" aria-label="Breadcrumb"><a href="' . esc_url( home_url() ) . '">Home</a><span class="breadcrumb-sep">/</span>';
    if ( is_page() ) echo '<span>' . esc_html( get_the_title() ) . '</span>';
    elseif ( is_single() ) {
        $cats = get_the_category();
        if ( $cats ) echo '<a href="' . esc_url( get_category_link( $cats[0]->term_id ) ) . '">' . esc_html( $cats[0]->name ) . '</a><span class="breadcrumb-sep">/</span>';
        echo '<span>' . esc_html( get_the_title() ) . '</span>';
    } elseif ( is_archive() ) echo '<span>' . esc_html( get_the_archive_title() ) . '</span>';
    elseif ( is_search() ) echo '<span>Search Results</span>';
    elseif ( is_404() ) echo '<span>404</span>';
    echo '</nav>';
}

function aura_lazy_load_images( $content ) {
    if ( is_admin() ) return $content;
    return str_replace( '<img ', '<img loading="lazy" ', $content );
}
add_filter( 'the_content', 'aura_lazy_load_images' );
