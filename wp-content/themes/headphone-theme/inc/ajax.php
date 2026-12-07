<?php
/**
 * AJAX Handlers
 *
 * @package AuraAudio
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Newsletter signup AJAX
 */
function aura_newsletter_signup() {
    check_ajax_referer( 'aura_nonce', 'nonce' );

    $email = isset( $_POST['email'] ) ? sanitize_email( $_POST['email'] ) : '';

    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => 'Please enter a valid email address.' ) );
    }

    // Store in options (basic implementation - can be extended with Mailchimp, etc.)
    $subscribers = get_option( 'aura_newsletter_subscribers', array() );

    if ( in_array( $email, $subscribers, true ) ) {
        wp_send_json_error( array( 'message' => 'This email is already subscribed.' ) );
    }

    $subscribers[] = $email;
    update_option( 'aura_newsletter_subscribers', $subscribers );

    wp_send_json_success( array( 'message' => 'Thank you for subscribing!' ) );
}
add_action( 'wp_ajax_aura_newsletter', 'aura_newsletter_signup' );
add_action( 'wp_ajax_nopriv_aura_newsletter', 'aura_newsletter_signup' );

/**
 * Contact form AJAX
 */
function aura_contact_form() {
    check_ajax_referer( 'aura_nonce', 'nonce' );

    $name    = isset( $_POST['name'] ) ? sanitize_text_field( $_POST['name'] ) : '';
    $email   = isset( $_POST['email'] ) ? sanitize_email( $_POST['email'] ) : '';
    $subject = isset( $_POST['subject'] ) ? sanitize_text_field( $_POST['subject'] ) : '';
    $message = isset( $_POST['message'] ) ? sanitize_textarea_field( $_POST['message'] ) : '';

    if ( empty( $name ) || empty( $email ) || empty( $message ) ) {
        wp_send_json_error( array( 'message' => 'Please fill in all required fields.' ) );
    }

    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => 'Please enter a valid email address.' ) );
    }

    $to = get_option( 'admin_email' );
    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . $name . ' <' . $email . '>',
        'Reply-To: ' . $email,
    );

    $body = sprintf(
        '<h3>New Contact Form Submission</h3><p><strong>Name:</strong> %s</p><p><strong>Email:</strong> %s</p><p><strong>Subject:</strong> %s</p><p><strong>Message:</strong></p><p>%s</p>',
        esc_html( $name ),
        esc_html( $email ),
        esc_html( $subject ),
        nl2br( esc_html( $message ) )
    );

    $sent = wp_mail( $to, 'Contact: ' . $subject, $body, $headers );

    if ( $sent ) {
        wp_send_json_success( array( 'message' => 'Your message has been sent successfully!' ) );
    } else {
        wp_send_json_error( array( 'message' => 'Failed to send message. Please try again.' ) );
    }
}
add_action( 'wp_ajax_aura_contact', 'aura_contact_form' );
add_action( 'wp_ajax_nopriv_aura_contact', 'aura_contact_form' );

/**
 * Wishlist toggle AJAX
 */
function aura_wishlist_toggle() {
    check_ajax_referer( 'aura_nonce', 'nonce' );

    $product_id = absint( $_POST['product_id'] );

    if ( ! is_user_logged_in() ) {
        // Store in cookie for guests
        $wishlist = isset( $_COOKIE['aura_wishlist'] ) ? json_decode( sanitize_text_field( wp_unslash( $_COOKIE['aura_wishlist'] ) ), true ) : array();
    } else {
        $user_id = get_current_user_id();
        $wishlist = get_user_meta( $user_id, 'aura_wishlist', true );
        if ( ! is_array( $wishlist ) ) $wishlist = array();
    }

    $action_taken = '';
    if ( in_array( $product_id, $wishlist, true ) ) {
        $wishlist = array_diff( $wishlist, array( $product_id ) );
        $action_taken = 'removed';
    } else {
        $wishlist[] = $product_id;
        $action_taken = 'added';
    }

    $wishlist = array_values( $wishlist );

    if ( is_user_logged_in() ) {
        update_user_meta( get_current_user_id(), 'aura_wishlist', $wishlist );
    } else {
        setcookie( 'aura_wishlist', wp_json_encode( $wishlist ), time() + ( 30 * DAY_IN_SECONDS ), COOKIEPATH, COOKIE_DOMAIN );
    }

    wp_send_json_success( array(
        'action' => $action_taken,
        'count'  => count( $wishlist ),
    ) );
}
add_action( 'wp_ajax_aura_wishlist', 'aura_wishlist_toggle' );
add_action( 'wp_ajax_nopriv_aura_wishlist', 'aura_wishlist_toggle' );
