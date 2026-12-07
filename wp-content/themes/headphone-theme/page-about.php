<?php
/**
 * Template Name: About
 * @package AuraAudio
 */
get_header(); ?>
<main id="primary" class="aura-page">
    <!-- Hero -->
    <section class="aura-about-hero" style="padding:160px 0 80px;text-align:center;">
        <div class="aura-container">
            <span class="aura-section-tag" data-aura-reveal>Our Story</span>
            <h1 class="aura-page__title" data-aura-reveal style="font-size:clamp(36px,6vw,56px);">Crafting the Future of <span class="aura-text-accent">Sound</span></h1>
            <p class="aura-section-subtitle" data-aura-reveal style="max-width:640px;margin:16px auto 0;">Founded with a passion for audio excellence, Aura Audio creates headphones that blend cutting-edge technology with timeless design.</p>
        </div>
    </section>

    <!-- Mission -->
    <section style="padding:80px 0;">
        <div class="aura-container">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center;" data-aura-reveal>
                <div>
                    <span class="aura-section-tag">Our Mission</span>
                    <h2 class="aura-section-title" style="text-align:left;">Sound Without <span class="aura-text-accent">Compromise</span></h2>
                    <p style="color:var(--text-secondary);line-height:1.8;margin-top:16px;">We believe everyone deserves to experience music as it was meant to be heard. Our team of audio engineers, designers, and musicians work together to create headphones that deliver studio-quality sound in every environment.</p>
                    <p style="color:var(--text-secondary);line-height:1.8;margin-top:16px;">Every Aura Audio product is meticulously engineered, tested across thousands of tracks, and refined until every note, every beat, and every whisper comes through with perfect clarity.</p>
                </div>
                <div style="background:var(--bg-card);border:1px solid var(--glass-border);border-radius:var(--radius-lg);padding:60px;text-align:center;">
                    <div style="font-size:80px;margin-bottom:16px;"><?php echo aura_icon( 'headphones' ); ?></div>
                    <p style="font-family:var(--font-display);font-size:24px;font-weight:600;">Est. 2020</p>
                    <p style="color:var(--text-muted);margin-top:8px;">San Francisco, CA</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Technology -->
    <section style="padding:80px 0;background:var(--bg-secondary);">
        <div class="aura-container">
            <div class="aura-section-header" data-aura-reveal>
                <span class="aura-section-tag">Technology</span>
                <h2 class="aura-section-title">Audio <span class="aura-text-accent">Innovation</span></h2>
            </div>
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:32px;">
                <?php
                $tech = array(
                    array( 'Custom Drivers', '40mm neodymium drivers designed in-house for unparalleled clarity across the full frequency spectrum.' ),
                    array( 'Adaptive ANC', 'AI-powered noise cancellation that adapts in real-time to your environment for optimal silence.' ),
                    array( 'Spatial Audio', 'Immersive 3D sound stage with head tracking for a truly cinematic listening experience.' ),
                );
                foreach ( $tech as $i => $t ) : ?>
                    <div class="aura-feature-card" data-aura-reveal data-delay="<?php echo $i * 0.15; ?>">
                        <h3 class="aura-feature-card__title"><?php echo esc_html( $t[0] ); ?></h3>
                        <p class="aura-feature-card__desc"><?php echo esc_html( $t[1] ); ?></p>
                        <div class="aura-feature-card__glow"></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section style="padding:80px 0;">
        <div class="aura-container" style="text-align:center;">
            <div class="aura-section-header" data-aura-reveal>
                <span class="aura-section-tag">Why Aura</span>
                <h2 class="aura-section-title">Why Choose <span class="aura-text-accent">Us</span></h2>
            </div>
            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:32px;" data-aura-reveal>
                <?php
                $reasons = array( array('5M+', 'Units Sold'), array('98%', 'Satisfaction'), array('40+', 'Countries'), array('24/7', 'Support') );
                foreach ( $reasons as $r ) : ?>
                    <div style="padding:32px;background:var(--bg-card);border:1px solid var(--glass-border);border-radius:var(--radius-lg);">
                        <div style="font-family:var(--font-display);font-size:36px;font-weight:700;background:var(--gradient-accent);-webkit-background-clip:text;-webkit-text-fill-color:transparent;"><?php echo esc_html( $r[0] ); ?></div>
                        <p style="color:var(--text-secondary);margin-top:8px;font-size:14px;"><?php echo esc_html( $r[1] ); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php the_content(); ?>
</main>
<?php get_footer();
