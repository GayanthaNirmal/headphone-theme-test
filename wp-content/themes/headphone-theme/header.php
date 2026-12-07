<?php
/**
 * Header Template (Ravi Klaassens Inspired)
 * @package AuraAudio
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php bloginfo( 'description' ); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Custom Cursor -->
<div class="aura-cursor">
    <div class="aura-cursor__dot"></div>
</div>
<div class="aura-cursor__ring"></div>

<!-- ═══ INTRO ENTRANCE ANIMATION ═══ -->
<?php if ( is_front_page() ) : ?>
<div class="aura-intro" id="aura-intro">
    <div class="aura-intro__content">
        <div class="aura-intro__brand">
            <?php
            $brand = 'AURA AUDIO';
            for ( $i = 0; $i < strlen( $brand ); $i++ ) {
                $char = $brand[$i] === ' ' ? '&nbsp;' : esc_html( $brand[$i] );
                echo '<span>' . $char . '</span>';
            }
            ?>
        </div>
        <p class="aura-intro__sub">Immersive Sound · Elevated Design</p>
        <div class="aura-intro__line"></div>
        <div class="aura-intro__counter">0%</div>
    </div>
</div>
<div class="aura-intro__curtain aura-intro__curtain--left"></div>
<div class="aura-intro__curtain aura-intro__curtain--right"></div>
<?php endif; ?>

<!-- ═══ HEADER ═══ -->
<header id="aura-header" class="aura-header">
    <div class="aura-container">
        <div class="aura-header__inner">

            <!-- Logo -->
            <div class="aura-header__logo">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="aura-logo" aria-label="<?php bloginfo( 'name' ); ?>">
                        <span class="aura-logo__icon"><?php echo aura_icon( 'headphones' ); ?></span>
                        <span class="aura-logo__text">
                            <span class="aura-logo__brand">AURA</span>
                            <span class="aura-logo__sub">AUDIO</span>
                        </span>
                    </a>
                <?php endif; ?>
            </div>

            <!-- Navigation -->
            <nav id="aura-nav" class="aura-header__nav" aria-label="Primary navigation">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'menu_class'     => 'aura-nav__list',
                    'container'      => false,
                    'fallback_cb'    => 'aura_fallback_menu',
                    'depth'          => 2,
                ) );
                ?>
            </nav>

            <!-- Header Actions -->
            <div class="aura-header__actions">
                <button id="aura-search-toggle" class="aura-header__action" aria-label="Search">
                    <?php echo aura_icon( 'search' ); ?>
                </button>
                <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                    <a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="aura-header__action" aria-label="Account">
                        <?php echo aura_icon( 'user' ); ?>
                    </a>
                    <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="aura-header__action aura-header__cart" aria-label="Cart">
                        <?php echo aura_icon( 'cart' ); ?>
                        <span class="aura-cart-count"><?php echo WC()->cart ? WC()->cart->get_cart_contents_count() : 0; ?></span>
                    </a>
                <?php endif; ?>
                <button id="aura-menu-toggle" class="aura-header__action aura-header__menu-toggle" aria-label="Menu" aria-expanded="false">
                    <?php echo aura_icon( 'menu' ); ?>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- ═══ SEARCH OVERLAY (full-screen) ═══ -->
<div id="aura-search-overlay" class="aura-search-overlay" aria-hidden="true">
    <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="aura-search-form">
        <input type="search" name="s" placeholder="What are you looking for?" class="aura-search-input" autocomplete="off">
        <?php if ( class_exists( 'WooCommerce' ) ) : ?>
            <input type="hidden" name="post_type" value="product">
        <?php endif; ?>
        <button type="submit" class="aura-search-submit"><?php echo aura_icon( 'arrow-right' ); ?></button>
    </form>
    <button id="aura-search-close" class="aura-search-close">
        <?php echo aura_icon( 'close' ); ?> <span>Close</span>
    </button>
</div>

<!-- ═══ MOBILE NAV (full-screen slide) ═══ -->
<div id="aura-mobile-nav" class="aura-mobile-nav" aria-hidden="true">
    <div class="aura-mobile-nav__header">
        <button id="aura-mobile-close" class="aura-mobile-nav__close">
            <?php echo aura_icon( 'close' ); ?> <span>Close</span>
        </button>
    </div>
    <nav class="aura-mobile-nav__menu">
        <?php wp_nav_menu( array( 'theme_location' => 'primary', 'menu_class' => 'aura-mobile-list', 'container' => false, 'fallback_cb' => 'aura_fallback_menu' ) ); ?>
    </nav>
    <?php if ( class_exists( 'WooCommerce' ) ) : ?>
    <div class="aura-mobile-nav__actions">
        <a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="aura-btn aura-btn--outline">My Account</a>
        <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="aura-btn aura-btn--primary">View Cart</a>
    </div>
    <?php endif; ?>
</div>
<div id="aura-overlay" class="aura-overlay"></div>

<!-- ═══ FIXED "GET IN TOUCH" BUTTON (Ravi style) ═══ -->
<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="aura-hero__fixed-cta">
    Get in touch →
</a>

<?php
function aura_fallback_menu() {
    echo '<ul class="aura-nav__list">';
    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">Home</a></li>';
    if ( class_exists( 'WooCommerce' ) ) {
        echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">Shop</a></li>';
    }
    echo '<li><a href="' . esc_url( home_url( '/about' ) ) . '">About</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/contact' ) ) . '">Contact</a></li>';
    echo '</ul>';
}
