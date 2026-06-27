<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php or front-page.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Vision
 */

get_header(); ?>

<div id="primary" class="content-area index-fallback-wrapper py-5 bg-light">
    <main id="main" class="site-main container" role="main">
        
        <?php if ( have_posts() ) : ?>

            <header class="page-header mb-5 text-center">
                <h1 class="page-title display-4 fw-bold text-dark">
                    <?php
                    if ( is_home() && ! is_front_page() ) {
                        single_post_title();
                    } else {
                        esc_html_e( 'Latest Articles', 'vision' );
                    }
                    ?>
                </h1>
            </header>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <?php
                /* Start the Loop */
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <div class="col">
                        <article id="post-<?php the_ID(); ?>" <?php post_class( 'card h-100 border-0 shadow-sm rounded-4 overflow-hidden' ); ?>>
                            <?php if ( has_post_thumbnail() ) : ?>
                                <div class="ratio ratio-16x9 overflow-hidden">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail( 'medium_large', array( 'class' => 'card-img-top w-100 h-100 object-fit-cover transition-img' ) ); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                            <div class="card-body p-4 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="entry-meta text-muted small mb-2">
                                        <span><?php echo get_the_date(); ?></span>
                                        <span>•</span>
                                        <span>By <?php the_author(); ?></span>
                                    </div>
                                    <h2 class="card-title h4 fw-bold mb-3">
                                        <a href="<?php the_permalink(); ?>" class="text-dark text-decoration-none hover-primary">
                                            <?php the_title(); ?>
                                        </a>
                                    </h2>
                                    <div class="card-text text-muted small mb-4">
                                        <?php the_excerpt(); ?>
                                    </div>
                                </div>
                                <a href="<?php the_permalink(); ?>" class="btn btn-outline-primary rounded-pill align-self-start py-2 px-4 small fw-semibold">
                                    Read More
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <div class="mt-5 d-flex justify-content-center">
                <?php
                the_posts_pagination( array(
                    'mid_size'  => 2,
                    'prev_text' => __( '← Newer', 'vision' ),
                    'next_text' => __( 'Older →', 'vision' ),
                    'class'     => 'pagination-wrapper',
                ) );
                ?>
            </div>

        <?php else : ?>

            <div class="no-posts-found text-center py-5">
                <h3 class="fw-bold text-dark mb-3"><?php esc_html_e( 'Nothing Found', 'vision' ); ?></h3>
                <p class="text-muted"><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'vision' ); ?></p>
                <div class="mx-auto mt-4" style="max-width: 400px;">
                    <?php get_search_form(); ?>
                </div>
            </div>

        <?php endif; ?>

    </main>
</div>

<?php
get_footer();