<?php
/**
 * 404 Template
 * @package AuraAudio
 */
get_header(); ?>
<main id="primary" class="aura-404">
    <div class="aura-container" style="text-align:center;">
        <div class="aura-404__code">404</div>
        <h1 class="aura-404__title">Lost in the Beat</h1>
        <p class="aura-404__text">The page you're looking for doesn't exist or has been moved.</p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="aura-btn aura-btn--primary aura-btn--lg aura-btn--glow">
            Back to Home <?php echo aura_icon( 'arrow-right' ); ?>
        </a>
    </div>
</main>
<?php get_footer();
