<?php
/**
 * Footer Template (Ravi Klaassens Inspired)
 * @package AuraAudio
 */
$footer_text = get_theme_mod( 'aura_footer_text', 'Immersive Sound. Elevated Design.' );
$newsletter_heading = get_theme_mod( 'aura_newsletter_heading', 'Stay in the Loop' );
$newsletter_text = get_theme_mod( 'aura_newsletter_text', 'Get exclusive drops, deals, and audio insights — straight to your inbox.' );
?>

<!-- Newsletter -->
<section class="aura-newsletter" data-aura-reveal>
    <div class="aura-container">
        <div class="aura-newsletter__inner">
            <div class="aura-newsletter__content">
                <h3 class="aura-newsletter__title"><?php echo esc_html( $newsletter_heading ); ?></h3>
                <p class="aura-newsletter__text"><?php echo esc_html( $newsletter_text ); ?></p>
            </div>
            <form id="aura-newsletter-form" class="aura-newsletter__form" method="post">
                <div class="aura-newsletter__input-wrap">
                    <input type="email" name="email" placeholder="Your email address" required class="aura-newsletter__input">
                    <button type="submit" class="aura-newsletter__btn">Subscribe →</button>
                </div>
                <p class="aura-newsletter__status" aria-live="polite"></p>
            </form>
        </div>
    </div>
</section>

<!-- Footer -->
<footer id="aura-footer" class="aura-footer">
    <div class="aura-container">
        <div class="aura-footer__grid">
            <div class="aura-footer__col aura-footer__brand">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="aura-logo">
                    <span class="aura-logo__icon"><?php echo aura_icon( 'headphones' ); ?></span>
                    <span class="aura-logo__text">
                        <span class="aura-logo__brand">AURA</span>
                        <span class="aura-logo__sub">AUDIO</span>
                    </span>
                </a>
                <p class="aura-footer__tagline"><?php echo esc_html( $footer_text ); ?></p>
                <div class="aura-footer__social">
                    <?php
                    $socials = array(
                        'instagram' => 'M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4c0 3.2-2.6 5.8-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8C2 4.6 4.6 2 7.8 2zm8.2 2H8C5.8 4 4 5.8 4 8v8c0 2.2 1.8 4 4 4h8c2.2 0 4-1.8 4-4V8c0-2.2-1.8-4-4-4zm-4 3.5A4.5 4.5 0 1 1 7.5 12 4.5 4.5 0 0 1 12 7.5zm0 2A2.5 2.5 0 1 0 14.5 12 2.5 2.5 0 0 0 12 9.5zM17 6.5a1 1 0 1 1-1 1 1 1 0 0 1 1-1z',
                        'twitter'   => 'M23 3a10.9 10.9 0 0 1-3.14 1.53A4.48 4.48 0 0 0 22.43.36a9 9 0 0 1-2.83 1.1A4.52 4.52 0 0 0 12 4.77v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z',
                        'youtube'   => 'M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19.1c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.35 29 29 0 0 0-.46-5.33zM9.75 15.02V8.48l5.75 3.27-5.75 3.27z',
                    );
                    foreach ( $socials as $key => $path ) :
                        $url = get_theme_mod( "aura_social_{$key}", '' );
                        if ( $url ) : ?>
                            <a href="<?php echo esc_url( $url ); ?>" class="aura-footer__social-link" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst( $key ) ); ?>">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="<?php echo $path; ?>"/></svg>
                            </a>
                        <?php endif;
                    endforeach; ?>
                </div>
            </div>
            <?php for ( $i = 1; $i <= 3; $i++ ) : ?>
                <?php if ( is_active_sidebar( "footer-{$i}" ) ) : ?>
                    <div class="aura-footer__col"><?php dynamic_sidebar( "footer-{$i}" ); ?></div>
                <?php else : ?>
                    <div class="aura-footer__col">
                        <?php if ( $i === 1 ) : ?>
                            <h4 class="widget-title">Directory</h4>
                            <ul class="aura-footer__links">
                                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                                <?php if ( class_exists('WooCommerce') ) : ?><li><a href="<?php echo esc_url( wc_get_page_permalink('shop') ); ?>">Shop</a></li><?php endif; ?>
                                <li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>">About</a></li>
                                <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Contact</a></li>
                            </ul>
                        <?php elseif ( $i === 2 ) : ?>
                            <h4 class="widget-title">Support</h4>
                            <ul class="aura-footer__links">
                                <li><a href="<?php echo esc_url( home_url( '/warranty' ) ); ?>">Warranty</a></li>
                                <li><a href="#">FAQ</a></li>
                                <li><a href="<?php echo esc_url( home_url( '/privacy-policy' ) ); ?>">Privacy</a></li>
                            </ul>
                        <?php else : ?>
                            <h4 class="widget-title">Connect</h4>
                            <ul class="aura-footer__links aura-footer__contact">
                                <li><a href="mailto:support@auraaudio.com">support@auraaudio.com →</a></li>
                                <li><a href="tel:+15551234567">+1 (555) 123-4567 →</a></li>
                                <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Start collaboration →</a></li>
                            </ul>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endfor; ?>
        </div>

        <div class="aura-footer__bottom">
            <p>&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</p>
            <p>Building for audiophiles & brands</p>
        </div>
    </div>
</footer>

<!-- Back to Top -->
<button id="aura-back-to-top" class="aura-back-to-top" aria-label="Back to top">
    <?php echo aura_icon( 'chevron-up' ); ?>
</button>

<!-- ═══ BOTTOM DOCK (Ravi-inspired toolbar) ═══ -->
<div class="aura-dock" id="aura-dock">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="aura-dock__item">
        <?php echo aura_icon( 'headphones' ); ?>
    </a>
    <div class="aura-dock__sep"></div>
    <button class="aura-dock__item" data-section="#aura-hero">Home</button>
    <button class="aura-dock__item" data-section="#aura-features">Features</button>
    <button class="aura-dock__item" data-section="#aura-products">Shop</button>
    <button class="aura-dock__item" data-section="#aura-testimonials">Reviews</button>
    <div class="aura-dock__sep"></div>
    <button class="aura-dock__item" id="aura-dock-sound" onclick="this.classList.toggle('active')">
        Sound
    </button>
</div>

<!-- Quick View Modal -->
<div id="aura-quick-view" class="aura-modal" aria-hidden="true">
    <div class="aura-modal__backdrop"></div>
    <div class="aura-modal__content">
        <button class="aura-modal__close"><?php echo aura_icon( 'close' ); ?> Close</button>
        <div class="aura-modal__body"><div class="aura-modal__loading">Loading...</div></div>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
