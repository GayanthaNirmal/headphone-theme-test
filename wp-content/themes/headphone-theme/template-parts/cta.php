<?php
/**
 * CTA (Ravi Klaassens Inspired)
 * @package AuraAudio
 */
$heading    = get_theme_mod( 'aura_cta_heading', 'Ready to Elevate Your Sound?' );
$subheading = get_theme_mod( 'aura_cta_subheading', 'Join thousands of audiophiles who have discovered the Aura Audio difference.' );
$btn_text   = get_theme_mod( 'aura_cta_button_text', 'Explore Collection' );
$btn_link   = get_theme_mod( 'aura_cta_button_link', '/shop' );
?>

<section id="aura-cta" class="aura-cta">

    <!-- Decorative dots -->
    <div class="aura-dot" style="top:20%;left:15%;"></div>
    <div class="aura-dot aura-dot--sm aura-dot--white" style="top:70%;right:12%;"></div>
    <div class="aura-dot aura-dot--purple" style="bottom:15%;left:40%;"></div>

    <div class="aura-cta__bg">
        <div class="aura-cta__orb aura-cta__orb--1"></div>
        <div class="aura-cta__orb aura-cta__orb--2"></div>
    </div>
    <div class="aura-container">
        <div class="aura-cta__inner" data-aura-reveal>
            <h2 class="aura-cta__title"><?php echo esc_html( $heading ); ?></h2>
            <p class="aura-cta__text"><?php echo esc_html( $subheading ); ?></p>
            <div class="aura-cta__actions">
                <div class="aura-magnetic">
                    <a href="<?php echo esc_url( $btn_link ); ?>" class="aura-btn aura-btn--primary aura-btn--lg">
                        <?php echo esc_html( $btn_text ); ?> →
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
