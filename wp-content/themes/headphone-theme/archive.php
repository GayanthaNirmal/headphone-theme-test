<?php
/**
 * Archive Template
 * @package AuraAudio
 */
get_header(); ?>
<main id="primary" class="aura-page">
    <div class="aura-container">
        <?php aura_breadcrumb(); ?>
        <div class="aura-page__header">
            <?php the_archive_title( '<h1 class="aura-page__title">', '</h1>' ); ?>
            <?php the_archive_description( '<p class="aura-section-subtitle">', '</p>' ); ?>
        </div>
        <div class="aura-posts-grid">
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                <article <?php post_class( 'aura-post-card' ); ?>>
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="aura-post-card__image"><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium_large' ); ?></a></div>
                    <?php endif; ?>
                    <div class="aura-post-card__content">
                        <span class="aura-post-card__date"><?php echo get_the_date(); ?></span>
                        <h2 class="aura-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <p class="aura-post-card__excerpt"><?php echo aura_excerpt( 20 ); ?></p>
                    </div>
                </article>
            <?php endwhile;
                the_posts_pagination( array( 'prev_text' => '&larr;', 'next_text' => '&rarr;' ) );
            else : ?>
                <p>No posts found.</p>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php get_footer();
