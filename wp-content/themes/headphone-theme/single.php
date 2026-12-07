<?php
/**
 * Single Post Template
 * @package AuraAudio
 */
get_header(); ?>
<main id="primary" class="aura-page">
    <div class="aura-container">
        <?php aura_breadcrumb(); ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'aura-single' ); ?>>
                <header class="aura-single__header">
                    <span class="aura-section-tag"><?php the_category( ', ' ); ?></span>
                    <h1 class="aura-page__title"><?php the_title(); ?></h1>
                    <div class="aura-single__meta">
                        <span>By <?php the_author(); ?></span>
                        <span>&middot;</span>
                        <span><?php echo get_the_date(); ?></span>
                        <span>&middot;</span>
                        <span><?php echo aura_excerpt( 0 ); comments_number( 'No comments', '1 comment', '% comments' ); ?></span>
                    </div>
                </header>
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="aura-single__featured"><?php the_post_thumbnail( 'large' ); ?></div>
                <?php endif; ?>
                <div class="aura-single__content entry-content"><?php the_content(); ?></div>
                <div class="aura-single__tags"><?php the_tags( '<span class="aura-badge">', '</span><span class="aura-badge">', '</span>' ); ?></div>
                <nav class="aura-single__nav">
                    <div><?php previous_post_link( '%link', '&larr; %title' ); ?></div>
                    <div><?php next_post_link( '%link', '%title &rarr;' ); ?></div>
                </nav>
            </article>
            <?php if ( comments_open() || get_comments_number() ) : comments_template(); endif; ?>
        <?php endwhile; ?>
    </div>
</main>
<?php get_footer();
