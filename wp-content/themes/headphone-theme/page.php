<?php
/**
 * Generic Page Template
 * @package AuraAudio
 */
get_header(); ?>
<main id="primary" class="aura-page">
    <div class="aura-container">
        <?php aura_breadcrumb(); ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <div class="aura-page__header">
                <h1 class="aura-page__title"><?php the_title(); ?></h1>
            </div>
            <div class="aura-page__content entry-content">
                <?php the_content(); ?>
            </div>
        <?php endwhile; ?>
    </div>
</main>
<?php get_footer();
