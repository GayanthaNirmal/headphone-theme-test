<?php
/**
 * Template Name: Warranty & Support
 * @package AuraAudio
 */
get_header(); ?>
<main id="primary" class="aura-page">
    <div class="aura-container">
        <div style="text-align:center;padding-top:40px;" data-aura-reveal>
            <span class="aura-section-tag">Support</span>
            <h1 class="aura-page__title">Warranty & <span class="aura-text-accent">Support</span></h1>
            <p class="aura-section-subtitle" style="margin:16px auto 60px;">We stand behind every product. Your satisfaction is our priority.</p>
        </div>

        <!-- Warranty Info -->
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:32px;margin-bottom:80px;" data-aura-reveal>
            <?php
            $warranty = array(
                array( '2 Years', 'Standard Warranty', 'Every Aura Audio product comes with a comprehensive 2-year warranty covering manufacturing defects.' ),
                array( 'Free Repair', 'Service Coverage', 'Free repairs for any manufacturing issues. We cover parts, labor, and return shipping.' ),
                array( '30 Days', 'Money-Back Guarantee', 'Not satisfied? Return within 30 days for a full refund. No questions asked.' ),
            );
            foreach ( $warranty as $w ) : ?>
                <div class="aura-feature-card">
                    <div class="aura-feature-card__stat">
                        <span class="aura-feature-card__stat-num"><?php echo esc_html( $w[0] ); ?></span>
                    </div>
                    <h3 class="aura-feature-card__title"><?php echo esc_html( $w[1] ); ?></h3>
                    <p class="aura-feature-card__desc"><?php echo esc_html( $w[2] ); ?></p>
                    <div class="aura-feature-card__glow"></div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Support Process -->
        <div data-aura-reveal>
            <div class="aura-section-header">
                <span class="aura-section-tag">How It Works</span>
                <h2 class="aura-section-title">Support <span class="aura-text-accent">Process</span></h2>
            </div>
            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:24px;margin-bottom:80px;">
                <?php
                $steps = array(
                    array( '01', 'Contact Us', 'Reach out via email or phone with your issue.' ),
                    array( '02', 'Get a Ticket', 'Receive a support ticket for tracking.' ),
                    array( '03', 'Ship or Fix', 'Ship your product or follow remote troubleshooting.' ),
                    array( '04', 'Resolved', 'Get your repaired or replaced product back.' ),
                );
                foreach ( $steps as $s ) : ?>
                    <div style="background:var(--bg-card);border:1px solid var(--glass-border);border-radius:var(--radius-lg);padding:32px;text-align:center;">
                        <div style="font-family:var(--font-display);font-size:32px;font-weight:700;color:var(--accent);opacity:0.4;margin-bottom:12px;"><?php echo esc_html( $s[0] ); ?></div>
                        <h4 style="font-size:16px;font-weight:600;margin-bottom:8px;"><?php echo esc_html( $s[1] ); ?></h4>
                        <p style="font-size:13px;color:var(--text-secondary);"><?php echo esc_html( $s[2] ); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- FAQ -->
        <div data-aura-reveal style="max-width:720px;margin:0 auto 60px;">
            <div class="aura-section-header"><h2 class="aura-section-title">FAQ</h2></div>
            <?php
            $faq = array(
                array( 'How long does the warranty last?', 'All Aura Audio products come with a 2-year manufacturer warranty from the date of purchase.' ),
                array( 'What does the warranty cover?', 'Manufacturing defects in materials and workmanship. It does not cover physical damage, water damage, or unauthorized modifications.' ),
                array( 'How do I start a warranty claim?', 'Contact our support team at support@auraaudio.com with your order number and a description of the issue.' ),
                array( 'Can I extend my warranty?', 'Yes! Aura Audio+ members get an additional year of warranty coverage with their membership.' ),
            );
            foreach ( $faq as $f ) : ?>
                <details style="background:var(--bg-card);border:1px solid var(--glass-border);border-radius:var(--radius);margin-bottom:8px;overflow:hidden;">
                    <summary style="padding:20px 24px;cursor:pointer;font-weight:600;font-size:15px;"><?php echo esc_html( $f[0] ); ?></summary>
                    <div style="padding:0 24px 20px;color:var(--text-secondary);font-size:14px;line-height:1.7;"><?php echo esc_html( $f[1] ); ?></div>
                </details>
            <?php endforeach; ?>
        </div>

        <?php the_content(); ?>
    </div>
</main>
<?php get_footer();
