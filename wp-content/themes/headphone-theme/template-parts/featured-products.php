<?php
/**
 * Featured Products (Ravi Klaassens Inspired)
 * @package AuraAudio
 */
?>

<section id="aura-products" class="aura-featured-products">

    <!-- Scattered Dots -->
    <div class="aura-dot" style="top:3%;left:12%;"></div>
    <div class="aura-dot aura-dot--sm aura-dot--white" style="top:40%;right:6%;"></div>
    <div class="aura-dot aura-dot--purple" style="bottom:8%;left:30%;"></div>

    <div class="aura-container">

        <!-- Statement Text -->
        <div class="aura-products__statement" data-aura-reveal>
            <p class="aura-products__statement-text">
                <em>Settling is easy</em><br>
                <strong>the work here isn't built for that</strong>
            </p>
        </div>

        <!-- Section Header with label -->
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:48px;" data-aura-reveal>
            <div>
                <span class="aura-section-tag">Our Collection</span>
                <h2 class="aura-section-title" style="text-align:left;">Featured <span class="aura-text-accent">Products</span></h2>
            </div>
            <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                <div class="aura-magnetic">
                    <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="aura-btn aura-btn--outline">
                        View All →
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Products Grid -->
        <div class="aura-products__grid" data-aura-reveal>
            <?php
            if ( class_exists( 'WooCommerce' ) ) :
                $args = array(
                    'post_type' => 'product', 'posts_per_page' => 6,
                    'tax_query' => array( array( 'taxonomy' => 'product_visibility', 'field' => 'name', 'terms' => 'featured' ) ),
                );
                $featured = new WP_Query( $args );
                if ( ! $featured->have_posts() ) {
                    $args = array( 'post_type' => 'product', 'posts_per_page' => 6, 'orderby' => 'date', 'order' => 'DESC' );
                    $featured = new WP_Query( $args );
                }
                if ( $featured->have_posts() ) :
                    while ( $featured->have_posts() ) : $featured->the_post();
                        global $product;
                        $image = wp_get_attachment_url( $product->get_image_id() );
                        $gallery = $product->get_gallery_image_ids();
                        $hover_img = ! empty( $gallery ) ? wp_get_attachment_url( $gallery[0] ) : $image;
                        ?>
                        <div class="aura-product-card" data-product-id="<?php echo $product->get_id(); ?>">
                            <div class="aura-product-card__image aura-img-reveal">
                                <?php if ( $image ) : ?>
                                    <img src="<?php echo esc_url( $image ); ?>" alt="<?php the_title_attribute(); ?>" class="aura-product-card__img aura-product-card__img--primary" loading="lazy">
                                    <img src="<?php echo esc_url( $hover_img ); ?>" alt="<?php the_title_attribute(); ?>" class="aura-product-card__img aura-product-card__img--hover" loading="lazy">
                                <?php else : ?>
                                    <div class="aura-product-card__placeholder"><?php echo aura_icon( 'headphones' ); ?></div>
                                <?php endif; ?>
                                <div class="aura-product-card__badges">
                                    <?php if ( $product->is_on_sale() ) : ?><span class="aura-badge aura-badge--sale">Sale</span><?php endif; ?>
                                    <?php if ( $product->is_featured() ) : ?><span class="aura-badge aura-badge--featured">Featured</span><?php endif; ?>
                                </div>
                                <div class="aura-product-card__overlay">
                                    <button class="aura-product-card__action aura-quick-view-btn" data-product-id="<?php echo $product->get_id(); ?>"><?php echo aura_icon( 'search' ); ?></button>
                                    <button class="aura-product-card__action aura-wishlist-btn <?php echo aura_is_in_wishlist( $product->get_id() ) ? 'active' : ''; ?>" data-product-id="<?php echo $product->get_id(); ?>"><?php echo aura_icon( 'heart' ); ?></button>
                                </div>
                            </div>
                            <div class="aura-product-card__info">
                                <h3 class="aura-product-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <div class="aura-product-card__price"><?php echo $product->get_price_html(); ?></div>
                            </div>
                        </div>
                    <?php endwhile; wp_reset_postdata();
                endif;
            else : ?>
                <?php
                $demos = array(
                    array( 'Aura Pro Max', '$349', 'Wireless' ),
                    array( 'Aura Studio', '$249', 'Studio' ),
                    array( 'Aura Sport', '$199', 'Gaming' ),
                    array( 'Aura Zen', '$299', 'Noise Cancelling' ),
                    array( 'Aura Classic', '$149', 'Wired' ),
                    array( 'Aura Elite', '$449', 'Premium' ),
                );
                foreach ( $demos as $dp ) : ?>
                    <div class="aura-product-card">
                        <div class="aura-product-card__image">
                            <div class="aura-product-card__placeholder"><?php echo aura_icon( 'headphones' ); ?></div>
                            <div class="aura-product-card__badges"><span class="aura-badge aura-badge--featured"><?php echo esc_html( $dp[2] ); ?></span></div>
                        </div>
                        <div class="aura-product-card__info">
                            <h3 class="aura-product-card__title"><a href="#"><?php echo esc_html( $dp[0] ); ?></a></h3>
                            <div class="aura-product-card__price"><?php echo esc_html( $dp[1] ); ?></div>
                        </div>
                    </div>
                <?php endforeach;
            endif; ?>
        </div>
    </div>
</section>
