<?php
/**
 * Theme Customizer
 *
 * @package AuraAudio
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function aura_customize_register( $wp_customize ) {

    $wp_customize->add_panel( 'aura_theme_options', array(
        'title'    => esc_html__( 'Aura Audio Settings', 'aura-audio' ),
        'priority' => 30,
    ) );

    // Brand Settings
    $wp_customize->add_section( 'aura_brand', array(
        'title' => esc_html__( 'Brand Settings', 'aura-audio' ),
        'panel' => 'aura_theme_options',
    ) );

    $wp_customize->add_setting( 'aura_accent_color', array( 'default' => '#00d4ff', 'sanitize_callback' => 'sanitize_hex_color', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'aura_accent_color', array( 'label' => 'Accent Color', 'section' => 'aura_brand' ) ) );

    $wp_customize->add_setting( 'aura_accent_secondary', array( 'default' => '#7b2ff7', 'sanitize_callback' => 'sanitize_hex_color', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'aura_accent_secondary', array( 'label' => 'Secondary Accent', 'section' => 'aura_brand' ) ) );

    $wp_customize->add_setting( 'aura_footer_text', array( 'default' => 'Immersive Sound. Elevated Design.', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'aura_footer_text', array( 'label' => 'Footer Tagline', 'section' => 'aura_brand', 'type' => 'text' ) );

    // Hero Section
    $wp_customize->add_section( 'aura_hero', array( 'title' => 'Hero Section', 'panel' => 'aura_theme_options' ) );

    $hero_fields = array(
        'aura_hero_title'    => array( 'Experience Pure Sound', 'text', 'Hero Title' ),
        'aura_hero_subtitle' => array( 'Precision-engineered headphones with active noise cancellation, 40-hour battery life, and studio-grade audio quality.', 'textarea', 'Hero Subtitle' ),
        'aura_hero_cta_text' => array( 'Shop Now', 'text', 'CTA Button Text' ),
        'aura_hero_cta_link' => array( '/shop', 'url', 'CTA Button Link' ),
        'aura_hero_video'    => array( '', 'url', 'Hero Video URL (MP4/WebM)' ),
        'aura_hero_3d_model' => array( '', 'url', '3D Model URL (.glb)' ),
    );
    foreach ( $hero_fields as $id => $data ) {
        $sanitize = $data[1] === 'textarea' ? 'sanitize_textarea_field' : ( $data[1] === 'url' ? 'esc_url_raw' : 'sanitize_text_field' );
        $wp_customize->add_setting( $id, array( 'default' => $data[0], 'sanitize_callback' => $sanitize ) );
        $wp_customize->add_control( $id, array( 'label' => $data[2], 'section' => 'aura_hero', 'type' => $data[1] ) );
    }

    $wp_customize->add_setting( 'aura_hero_3d_enabled', array( 'default' => true, 'sanitize_callback' => 'aura_sanitize_checkbox' ) );
    $wp_customize->add_control( 'aura_hero_3d_enabled', array( 'label' => 'Enable 3D Model', 'section' => 'aura_hero', 'type' => 'checkbox' ) );

    $wp_customize->add_setting( 'aura_hero_fallback', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'aura_hero_fallback', array( 'label' => 'Hero Fallback Image', 'section' => 'aura_hero' ) ) );

    // Features Section
    $wp_customize->add_section( 'aura_features', array( 'title' => 'Product Features', 'panel' => 'aura_theme_options' ) );

    $features = array(
        1 => array( 'Studio-Grade Sound', '40mm custom drivers deliver crystal-clear highs, rich mids, and deep bass.', '40mm', 'Driver Size' ),
        2 => array( 'Adaptive Noise Cancellation', 'Advanced ANC blocks up to 98% of ambient noise with three adaptive modes.', '98%', 'Noise Blocked' ),
        3 => array( 'All-Day Battery Life', 'Up to 40 hours of playtime. Fast-charge gives 5 hours in just 10 minutes.', '40h', 'Battery Life' ),
    );
    foreach ( $features as $i => $f ) {
        foreach ( array( 'title' => $f[0], 'desc' => $f[1], 'stat' => $f[2], 'stat_label' => $f[3] ) as $key => $default ) {
            $type = $key === 'desc' ? 'textarea' : 'text';
            $sanitize = $key === 'desc' ? 'sanitize_textarea_field' : 'sanitize_text_field';
            $wp_customize->add_setting( "aura_feature{$i}_{$key}", array( 'default' => $default, 'sanitize_callback' => $sanitize ) );
            $wp_customize->add_control( "aura_feature{$i}_{$key}", array( 'label' => "Feature {$i} " . ucfirst( str_replace( '_', ' ', $key ) ), 'section' => 'aura_features', 'type' => $type ) );
        }
    }

    // Testimonials
    $wp_customize->add_section( 'aura_testimonials', array( 'title' => 'Testimonials', 'panel' => 'aura_theme_options' ) );

    $testimonials_defaults = array(
        1 => array( 'Sarah Chen', 'Music Producer', 'The sound quality is absolutely phenomenal. These are the best headphones I have ever used in my studio.', 5 ),
        2 => array( 'Marcus Rivera', 'Audio Engineer', 'The noise cancellation is on another level. I can focus completely in any environment.', 5 ),
        3 => array( 'Emma Thompson', 'DJ & Performer', 'Comfortable enough for 8-hour sessions. The battery life is incredible.', 5 ),
    );
    foreach ( $testimonials_defaults as $i => $t ) {
        $wp_customize->add_setting( "aura_testimonial{$i}_name", array( 'default' => $t[0], 'sanitize_callback' => 'sanitize_text_field' ) );
        $wp_customize->add_control( "aura_testimonial{$i}_name", array( 'label' => "Testimonial {$i} Name", 'section' => 'aura_testimonials', 'type' => 'text' ) );
        $wp_customize->add_setting( "aura_testimonial{$i}_role", array( 'default' => $t[1], 'sanitize_callback' => 'sanitize_text_field' ) );
        $wp_customize->add_control( "aura_testimonial{$i}_role", array( 'label' => "Testimonial {$i} Role", 'section' => 'aura_testimonials', 'type' => 'text' ) );
        $wp_customize->add_setting( "aura_testimonial{$i}_text", array( 'default' => $t[2], 'sanitize_callback' => 'sanitize_textarea_field' ) );
        $wp_customize->add_control( "aura_testimonial{$i}_text", array( 'label' => "Testimonial {$i} Text", 'section' => 'aura_testimonials', 'type' => 'textarea' ) );
        $wp_customize->add_setting( "aura_testimonial{$i}_rating", array( 'default' => $t[3], 'sanitize_callback' => 'absint' ) );
        $wp_customize->add_control( "aura_testimonial{$i}_rating", array( 'label' => "Testimonial {$i} Rating", 'section' => 'aura_testimonials', 'type' => 'number', 'input_attrs' => array( 'min' => 1, 'max' => 5 ) ) );
    }

    // CTA Section
    $wp_customize->add_section( 'aura_cta', array( 'title' => 'Call to Action', 'panel' => 'aura_theme_options' ) );

    $wp_customize->add_setting( 'aura_cta_heading', array( 'default' => 'Ready to Elevate Your Sound?', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'aura_cta_heading', array( 'label' => 'CTA Heading', 'section' => 'aura_cta', 'type' => 'text' ) );
    $wp_customize->add_setting( 'aura_cta_subheading', array( 'default' => 'Join thousands of audiophiles who have discovered the Aura Audio difference.', 'sanitize_callback' => 'sanitize_textarea_field' ) );
    $wp_customize->add_control( 'aura_cta_subheading', array( 'label' => 'CTA Subheading', 'section' => 'aura_cta', 'type' => 'textarea' ) );
    $wp_customize->add_setting( 'aura_cta_button_text', array( 'default' => 'Explore Collection', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'aura_cta_button_text', array( 'label' => 'CTA Button Text', 'section' => 'aura_cta', 'type' => 'text' ) );
    $wp_customize->add_setting( 'aura_cta_button_link', array( 'default' => '/shop', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( 'aura_cta_button_link', array( 'label' => 'CTA Button Link', 'section' => 'aura_cta', 'type' => 'url' ) );

    // Social Links
    $wp_customize->add_section( 'aura_social', array( 'title' => 'Social Media', 'panel' => 'aura_theme_options' ) );
    foreach ( array( 'instagram' => 'Instagram', 'twitter' => 'Twitter / X', 'youtube' => 'YouTube', 'facebook' => 'Facebook', 'tiktok' => 'TikTok' ) as $key => $label ) {
        $wp_customize->add_setting( "aura_social_{$key}", array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
        $wp_customize->add_control( "aura_social_{$key}", array( 'label' => $label, 'section' => 'aura_social', 'type' => 'url' ) );
    }
}
add_action( 'customize_register', 'aura_customize_register' );

function aura_sanitize_checkbox( $checked ) {
    return ( isset( $checked ) && true == $checked ) ? true : false;
}

function aura_customizer_css() {
    $accent = get_theme_mod( 'aura_accent_color', '#00d4ff' );
    $accent2 = get_theme_mod( 'aura_accent_secondary', '#7b2ff7' );
    $css = ":root{--accent:{$accent};--accent-secondary:{$accent2};--accent-glow:0 0 20px {$accent}4d;--gradient-accent:linear-gradient(135deg,{$accent},{$accent2});}";
    wp_add_inline_style( 'aura-main', $css );
}
add_action( 'wp_enqueue_scripts', 'aura_customizer_css', 20 );
