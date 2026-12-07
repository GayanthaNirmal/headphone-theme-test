<?php
/**
 * Search Results Template
 * @package AuraAudio
 */
get_header(); ?>
<main id="primary" class="aura-page">
    <div class="aura-container">
        <?php aura_breadcrumb(); ?>
        <div class="aura-page__header">
            <h1 class="aura-page__title">Search Results for: <span class="aura-text-accent"><?php echo esc_html( get_search_query() ); ?></span></h1>
        </div>
        <div class="aura-posts-grid">
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                <article <?php post_class( 'aura-post-card' ); ?>>
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="aura-post-card__image"><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium_large' ); ?></a></div>
                    <?php endif; ?>
                    <div class="aura-post-card__content">
                        <span class="aura-post-card__date"><?php echo get_post_type() === 'product' ? 'Product' : get_the_date(); ?></span>
                        <h2 class="aura-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <p class="aura-post-card__excerpt"><?php echo aura_excerpt( 20 ); ?></p>
                    </div>
                </article>
            <?php endwhile;
                the_posts_pagination();
            else : ?>
                <div class="aura-no-results" style="text-align:center;padding:80px 0;">
                    <h2>No Results Found</h2>
                    <p style="color:var(--text-secondary);margin:16px 0 32px;">Try a different search term.</p>
                    <?php get_search_form(); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php get_footer();
