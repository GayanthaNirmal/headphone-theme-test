<?php
/**
 * Front Page Template
 * @package AuraAudio
 */
get_header(); ?>

<main id="primary" class="aura-front-page">

    <?php get_template_part( 'template-parts/hero' ); ?>

    <?php get_template_part( 'template-parts/product-features' ); ?>

    <?php get_template_part( 'template-parts/featured-products' ); ?>

    <?php get_template_part( 'template-parts/testimonials' ); ?>

    <?php get_template_part( 'template-parts/cta' ); ?>

</main>

<?php get_footer();
