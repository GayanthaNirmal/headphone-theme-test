<?php
/**
 * WooCommerce Content Product (product card in loop)
 * @package AuraAudio
 */
defined( 'ABSPATH' ) || exit;
global $product;
if ( empty( $product ) || ! $product->is_visible() ) return;

$image = wp_get_attachment_url( $product->get_image_id() );
$gallery = $product->get_gallery_image_ids();
$hover_img = ! empty( $gallery ) ? wp_get_attachment_url( $gallery[0] ) : $image;
?>

<li <?php wc_product_class( 'aura-product-card', $product ); ?>>
    <div class="aura-product-card__image">
        <a href="<?php the_permalink(); ?>">
            <?php if ( $image ) : ?>
                <img src="<?php echo esc_url( $image ); ?>" alt="<?php the_title_attribute(); ?>" class="aura-product-card__img aura-product-card__img--primary" loading="lazy">
                <img src="<?php echo esc_url( $hover_img ); ?>" alt="<?php the_title_attribute(); ?>" class="aura-product-card__img aura-product-card__img--hover" loading="lazy">
            <?php else : ?>
                <div class="aura-product-card__placeholder"><?php echo aura_icon( 'headphones' ); ?></div>
            <?php endif; ?>
        </a>

        <div class="aura-product-card__badges">
            <?php if ( $product->is_on_sale() ) : ?>
                <span class="aura-badge aura-badge--sale">Sale</span>
            <?php endif; ?>
            <?php if ( $product->is_featured() ) : ?>
                <span class="aura-badge aura-badge--featured">Featured</span>
            <?php endif; ?>
        </div>

        <div class="aura-product-card__overlay">
            <button class="aura-product-card__action aura-quick-view-btn" data-product-id="<?php echo $product->get_id(); ?>" aria-label="Quick view">
                <?php echo aura_icon( 'search' ); ?>
            </button>
            <button class="aura-product-card__action aura-wishlist-btn <?php echo aura_is_in_wishlist( $product->get_id() ) ? 'active' : ''; ?>" data-product-id="<?php echo $product->get_id(); ?>" aria-label="Wishlist">
                <?php echo aura_icon( 'heart' ); ?>
            </button>
        </div>
    </div>

    <div class="aura-product-card__info">
        <?php if ( $product->get_average_rating() > 0 ) echo aura_star_rating( round( $product->get_average_rating() ) ); ?>
        <h2 class="aura-product-card__title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h2>
        <div class="aura-product-card__price"><?php echo $product->get_price_html(); ?></div>
        <?php if ( $product->is_type( 'simple' ) && $product->is_in_stock() ) : ?>
            <a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" class="aura-btn aura-btn--sm aura-btn--primary aura-add-to-cart" data-product-id="<?php echo $product->get_id(); ?>">
                Add to Cart
            </a>
        <?php else : ?>
            <a href="<?php the_permalink(); ?>" class="aura-btn aura-btn--sm aura-btn--outline">View Options</a>
        <?php endif; ?>
    </div>
</li>
