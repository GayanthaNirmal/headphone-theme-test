<?php
/**
 * Product Features (Ravi Klaassens Inspired)
 * Statement typography + feature cards
 * @package AuraAudio
 */
$features = array();
for ( $i = 1; $i <= 3; $i++ ) {
    $features[] = array(
        'title'      => get_theme_mod( "aura_feature{$i}_title", '' ),
        'desc'       => get_theme_mod( "aura_feature{$i}_desc", '' ),
        'stat'       => get_theme_mod( "aura_feature{$i}_stat", '' ),
        'stat_label' => get_theme_mod( "aura_feature{$i}_stat_label", '' ),
    );
}
if ( empty( $features[0]['title'] ) ) {
    $features = array(
        array( 'title' => 'Studio-Grade Sound', 'desc' => '40mm custom drivers deliver crystal-clear highs, rich mids, and deep bass. Experience every note as the artist intended.', 'stat' => '40mm', 'stat_label' => 'Driver Size' ),
        array( 'title' => 'Adaptive Noise Cancellation', 'desc' => 'Advanced ANC blocks up to 98% of ambient noise with three adaptive modes — Focus, Aware, and Transparent.', 'stat' => '98%', 'stat_label' => 'Noise Blocked' ),
        array( 'title' => 'All-Day Battery Life', 'desc' => 'Up to 40 hours of playtime on a single charge. Fast-charge gives you 5 hours of listening in just 10 minutes.', 'stat' => '40h', 'stat_label' => 'Battery Life' ),
    );
}
?>

<section id="aura-features" class="aura-features">

    <!-- Scattered Dots -->
    <div class="aura-dot aura-dot--sm" style="top:5%;right:15%;"></div>
    <div class="aura-dot aura-dot--white" style="top:50%;left:5%;"></div>
    <div class="aura-dot aura-dot--purple" style="bottom:10%;right:8%;"></div>

    <div class="aura-container">

        <!-- Statement Typography (Ravi style) -->
        <div class="aura-features__statement" data-aura-reveal>
            <p class="aura-features__statement-text">
                <em>Sound shapes the world</em><br>
                not as decoration, but as a<br>
                <strong>force that leaves a mark.</strong>
            </p>
        </div>

        <!-- Section Label -->
        <div class="aura-section-header" data-aura-reveal>
            <span class="aura-section-tag">Why Aura Audio</span>
            <h2 class="aura-section-title">Engineered for <span class="aura-text-accent">Perfection</span></h2>
        </div>

        <!-- Feature Cards Grid -->
        <div class="aura-features__grid">
            <?php foreach ( $features as $idx => $feature ) : ?>
                <div class="aura-feature-card" data-aura-reveal data-delay="<?php echo $idx * 0.15; ?>">
                    <div class="aura-feature-card__stat">
                        <span class="aura-feature-card__stat-num"><?php echo esc_html( $feature['stat'] ); ?></span>
                        <span class="aura-feature-card__stat-label"><?php echo esc_html( $feature['stat_label'] ); ?></span>
                    </div>
                    <h3 class="aura-feature-card__title"><?php echo esc_html( $feature['title'] ); ?></h3>
                    <p class="aura-feature-card__desc"><?php echo esc_html( $feature['desc'] ); ?></p>
                    <div class="aura-feature-card__glow"></div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Second Statement -->
        <div style="text-align:center;margin-top:120px;" data-aura-reveal>
            <p class="aura-statement">
                It defines how your<br>
                <strong>brand is perceived</strong> and<br>
                how it's <em>experienced.</em>
            </p>
        </div>

    </div>
</section>
