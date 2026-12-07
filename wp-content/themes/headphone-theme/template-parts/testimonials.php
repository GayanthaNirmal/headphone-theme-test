<?php
/**
 * Testimonials Template Part
 * @package AuraAudio
 */
$testimonials = array();
for ( $i = 1; $i <= 3; $i++ ) {
    $name = get_theme_mod( "aura_testimonial{$i}_name", '' );
    if ( $name ) {
        $testimonials[] = array(
            'name'   => $name,
            'role'   => get_theme_mod( "aura_testimonial{$i}_role", '' ),
            'text'   => get_theme_mod( "aura_testimonial{$i}_text", '' ),
            'rating' => get_theme_mod( "aura_testimonial{$i}_rating", 5 ),
        );
    }
}
if ( empty( $testimonials ) ) {
    $testimonials = array(
        array( 'name' => 'Sarah Chen', 'role' => 'Music Producer', 'text' => 'The sound quality is absolutely phenomenal. These are the best headphones I have ever used in my studio. The clarity across all frequencies is unmatched.', 'rating' => 5 ),
        array( 'name' => 'Marcus Rivera', 'role' => 'Audio Engineer', 'text' => 'The noise cancellation is on another level. I can focus completely in any environment. The adaptive modes are a game-changer for my workflow.', 'rating' => 5 ),
        array( 'name' => 'Emma Thompson', 'role' => 'DJ & Performer', 'text' => 'Comfortable enough for 8-hour sessions and the battery life is incredible. I have never had to worry about charging mid-set. Absolute perfection.', 'rating' => 5 ),
    );
}
?>

<section id="aura-testimonials" class="aura-testimonials">
    <div class="aura-container">
        <div class="aura-section-header" data-aura-reveal>
            <span class="aura-section-tag">Reviews</span>
            <h2 class="aura-section-title">What Our <span class="aura-text-accent">Users</span> Say</h2>
        </div>

        <div class="aura-testimonials__slider" data-aura-reveal>
            <?php foreach ( $testimonials as $idx => $t ) : ?>
                <div class="aura-testimonial-card">
                    <div class="aura-testimonial-card__quote">&ldquo;</div>
                    <p class="aura-testimonial-card__text"><?php echo esc_html( $t['text'] ); ?></p>
                    <?php echo aura_star_rating( $t['rating'] ); ?>
                    <div class="aura-testimonial-card__author">
                        <div class="aura-testimonial-card__avatar">
                            <?php echo esc_html( mb_substr( $t['name'], 0, 1 ) ); ?>
                        </div>
                        <div>
                            <strong class="aura-testimonial-card__name"><?php echo esc_html( $t['name'] ); ?></strong>
                            <span class="aura-testimonial-card__role"><?php echo esc_html( $t['role'] ); ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
