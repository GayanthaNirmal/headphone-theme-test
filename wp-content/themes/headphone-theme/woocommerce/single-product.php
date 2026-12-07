<?php
/**
 * WooCommerce Single Product
 * @package AuraAudio
 */
defined( 'ABSPATH' ) || exit;
get_header(); ?>

<main id="primary" class="aura-page aura-single-product">
    <div class="aura-container">
        <?php woocommerce_breadcrumb(); ?>

        <?php while ( have_posts() ) : the_post(); ?>
            <div id="product-<?php the_ID(); ?>" <?php wc_product_class( '', $product ); ?>>

                <div class="aura-sp__grid" data-aura-reveal>
                    <!-- Images -->
                    <div class="aura-sp__images">
                        <?php woocommerce_show_product_images(); ?>
                        <!-- 3D Viewer Toggle -->
                        <div id="aura-product-viewer" class="aura-sp__3d-viewer" style="display:none;aspect-ratio:1;border-radius:var(--radius-lg);overflow:hidden;margin-top:16px;"></div>
                        <button id="aura-toggle-3d" class="aura-btn aura-btn--outline aura-btn--sm" style="margin-top:12px;width:100%;justify-content:center;" onclick="var v=document.getElementById('aura-product-viewer');v.style.display=v.style.display==='none'?'block':'none';">
                            Toggle 3D Viewer
                        </button>
                    </div>

                    <!-- Summary -->
                    <div class="aura-sp__summary">
                        <?php
                        // Product categories
                        $cats = wc_get_product_category_list( $product->get_id(), ', ' );
                        if ( $cats ) echo '<div style="font-size:12px;text-transform:uppercase;letter-spacing:2px;color:var(--accent);margin-bottom:12px;">' . $cats . '</div>';

                        woocommerce_template_single_title();
                        woocommerce_template_single_rating();
                        woocommerce_template_single_price();
                        woocommerce_template_single_excerpt();
                        woocommerce_template_single_add_to_cart();

                        // Wishlist button
                        ?>
                        <button class="aura-wishlist-btn aura-btn aura-btn--outline <?php echo aura_is_in_wishlist( $product->get_id() ) ? 'active' : ''; ?>" data-product-id="<?php echo $product->get_id(); ?>" style="width:100%;justify-content:center;margin-top:12px;">
                            <?php echo aura_icon( 'heart' ); ?> <span>Add to Wishlist</span>
                        </button>

                        <!-- Product Meta -->
                        <div style="margin-top:32px;padding-top:24px;border-top:1px solid var(--glass-border);">
                            <?php echo wc_get_product_category_list( $product->get_id(), ', ', '<div style="font-size:13px;color:var(--text-secondary);margin-bottom:8px;"><strong>Category:</strong> ', '</div>' ); ?>
                            <?php echo wc_get_product_tag_list( $product->get_id(), ', ', '<div style="font-size:13px;color:var(--text-secondary);margin-bottom:8px;"><strong>Tags:</strong> ', '</div>' ); ?>
                            <div style="font-size:13px;color:var(--text-secondary);"><strong>SKU:</strong> <?php echo $product->get_sku() ? esc_html( $product->get_sku() ) : 'N/A'; ?></div>
                        </div>
                    </div>
                </div>

                <!-- Tabs: Description, Specs, Reviews -->
                <?php woocommerce_output_product_data_tabs(); ?>

                <!-- Related Products -->
                <?php woocommerce_output_related_products(); ?>

            </div>
        <?php endwhile; ?>
    </div>
</main>

<style>
.aura-sp__grid { display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: start; }
@media(max-width:768px) { .aura-sp__grid { grid-template-columns: 1fr; } }
</style>

<?php get_footer();
