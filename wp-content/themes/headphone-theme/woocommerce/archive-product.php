<?php
/**
 * WooCommerce Archive Product (Shop Page)
 * @package AuraAudio
 */
defined( 'ABSPATH' ) || exit;
get_header(); ?>

<main id="primary" class="aura-page aura-shop">
    <div class="aura-container">

        <!-- Shop Header -->
        <div class="aura-shop__header" data-aura-reveal>
            <?php if ( is_shop() ) : ?>
                <h1 class="aura-page__title">Our <span class="aura-text-accent">Collection</span></h1>
                <p class="aura-section-subtitle">Premium headphones engineered for every listener.</p>
            <?php elseif ( is_product_category() ) : ?>
                <h1 class="aura-page__title"><?php single_cat_title(); ?></h1>
                <?php do_action( 'woocommerce_archive_description' ); ?>
            <?php else : ?>
                <h1 class="aura-page__title"><?php woocommerce_page_title(); ?></h1>
            <?php endif; ?>
        </div>

        <!-- Filters Bar -->
        <div class="aura-shop__toolbar" data-aura-reveal>
            <div class="aura-shop__result-count"><?php woocommerce_result_count(); ?></div>
            <div class="aura-shop__ordering"><?php woocommerce_catalog_ordering(); ?></div>
        </div>

        <!-- Products Grid -->
        <?php if ( woocommerce_product_loop() ) : ?>
            <?php woocommerce_product_loop_start(); ?>
            <?php while ( have_posts() ) : the_post();
                wc_get_template_part( 'content', 'product' );
            endwhile; ?>
            <?php woocommerce_product_loop_end(); ?>
            <?php woocommerce_pagination(); ?>
        <?php else : ?>
            <div class="aura-no-results" style="text-align:center;padding:80px 0;">
                <h2>No products found</h2>
                <p style="color:var(--text-secondary);margin-top:12px;">Try adjusting your filters or search terms.</p>
            </div>
        <?php endif; ?>

    </div>
</main>

<?php get_footer();
