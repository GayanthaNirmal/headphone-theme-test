<?php
/**
 * Hero Section (Ravi Klaassens Inspired)
 * @package AuraAudio
 */
$hero_title    = get_theme_mod( 'aura_hero_title', 'Experience Pure Sound' );
$hero_subtitle = get_theme_mod( 'aura_hero_subtitle', 'Precision-engineered headphones with active noise cancellation, 40-hour battery life, and studio-grade audio quality.' );
$hero_cta_text = get_theme_mod( 'aura_hero_cta_text', 'Shop Now' );
$hero_cta_link = get_theme_mod( 'aura_hero_cta_link', '/shop' );
$hero_video    = get_theme_mod( 'aura_hero_video', '' );
$hero_3d       = get_theme_mod( 'aura_hero_3d_enabled', true );
$hero_fallback = get_theme_mod( 'aura_hero_fallback', '' );
?>

<section id="aura-hero" class="aura-hero">

    <!-- Scattered Decorative Dots -->
    <div class="aura-dot" style="top:15%;left:12%;"></div>
    <div class="aura-dot aura-dot--sm" style="top:25%;left:85%;"></div>
    <div class="aura-dot aura-dot--white" style="top:70%;left:8%;"></div>
    <div class="aura-dot" style="top:80%;left:45%;"></div>
    <div class="aura-dot aura-dot--sm aura-dot--purple" style="top:60%;left:90%;"></div>
    <div class="aura-dot aura-dot--white" style="top:40%;left:50%;"></div>
    <div class="aura-dot aura-dot--sm" style="top:88%;left:75%;"></div>
    <div class="aura-dot" style="top:10%;left:55%;"></div>
    <div class="aura-dot aura-dot--white aura-dot--sm" style="top:50%;left:20%;"></div>

    <!-- Video Background -->
    <?php if ( $hero_video ) : ?>
        <div class="aura-hero__video-wrap">
            <video class="aura-hero__video" autoplay muted loop playsinline>
                <source src="<?php echo esc_url( $hero_video ); ?>" type="video/mp4">
            </video>
        </div>
    <?php endif; ?>

    <!-- Gradient Overlay -->
    <div class="aura-hero__gradient"></div>

    <!-- 3D Canvas -->
    <?php if ( $hero_3d ) : ?>
        <canvas id="aura-hero-canvas" class="aura-hero__canvas"></canvas>
    <?php elseif ( $hero_fallback ) : ?>
        <div class="aura-hero__fallback">
            <img src="<?php echo esc_url( $hero_fallback ); ?>" alt="Headphone" loading="eager">
        </div>
    <?php endif; ?>

    <!-- Hero Content — Centered -->
    <div class="aura-hero__content">
        <div class="aura-container">
            <div class="aura-hero__text">

                <div class="aura-hero__badge" data-hero-reveal>
                    <span class="aura-hero__badge-dot"></span>
                    <span>Premium Audio Technology</span>
                </div>

                <h1 class="aura-hero__title" data-hero-reveal>
                    <?php
                    // Split into lines for creative typography
                    $lines = explode( ' ', $hero_title );
                    $total = count( $lines );
                    foreach ( $lines as $i => $word ) {
                        // Last word gets accent
                        if ( $i === $total - 1 ) {
                            echo '<span class="aura-hero__title-word aura-hero__title-word--accent">' . esc_html( $word ) . '</span>';
                        } else {
                            echo '<span class="aura-hero__title-word">' . esc_html( $word ) . '</span> ';
                        }
                    }
                    ?>
                </h1>

                <p class="aura-hero__subtitle" data-hero-reveal><?php echo esc_html( $hero_subtitle ); ?></p>

                <div class="aura-hero__actions" data-hero-reveal>
                    <div class="aura-magnetic">
                        <a href="<?php echo esc_url( $hero_cta_link ); ?>" class="aura-btn aura-btn--primary aura-btn--lg">
                            <span><?php echo esc_html( $hero_cta_text ); ?></span>
                            <?php echo aura_icon( 'arrow-right' ); ?>
                        </a>
                    </div>
                    <div class="aura-magnetic">
                        <a href="#aura-features" class="aura-btn aura-btn--outline aura-btn--lg">
                            <span>Discover More</span>
                        </a>
                    </div>
                </div>

                <!-- Hero Stats -->
                <div class="aura-hero__stats" data-hero-reveal>
                    <div class="aura-hero__stat">
                        <span class="aura-hero__stat-num" data-count="40">0</span><span class="aura-hero__stat-unit">mm</span>
                        <span class="aura-hero__stat-label">Driver Size</span>
                    </div>
                    <div class="aura-hero__stat">
                        <span class="aura-hero__stat-num" data-count="40">0</span><span class="aura-hero__stat-unit">hrs</span>
                        <span class="aura-hero__stat-label">Battery Life</span>
                    </div>
                    <div class="aura-hero__stat">
                        <span class="aura-hero__stat-num" data-count="98">0</span><span class="aura-hero__stat-unit">%</span>
                        <span class="aura-hero__stat-label">Noise Blocked</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Year Badge (Ravi style) -->
    <div class="aura-hero__year" data-hero-reveal>2024—Future</div>

    <!-- Scroll Indicator -->
    <div class="aura-hero__scroll" data-hero-reveal>
        <span>Scroll</span>
        <div class="aura-hero__scroll-line"></div>
    </div>
</section>
