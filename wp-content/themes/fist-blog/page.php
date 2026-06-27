<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on a WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Vision
 */

get_header();
?>

<div id="primary" class="content-area standard-page-wrapper py-5 bg-light">
    <main id="main" class="site-main container" role="main">
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('page-content bg-white p-4 p-md-5 rounded-4 shadow-sm mx-auto'); ?> style="max-width: 900px;">
                <header class="entry-header mb-4 pb-4 border-bottom">
                    <h1 class="entry-title display-4 fw-bold text-dark mb-0"><?php the_title(); ?></h1>
                </header>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-thumbnail text-center mb-5 overflow-hidden rounded-4 shadow-sm">
                        <?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid w-100' ) ); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content fs-5 text-dark" style="line-height: 1.8;">
                    <?php
                    the_content();

                    wp_link_pages( array(
                        'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'vision' ),
                        'after'  => '</div>',
                    ) );
                    ?>
                </div>
            </article>

            <?php
            // If comments are open or we have at least one comment, load up the comment template.
            if ( comments_open() || get_comments_number() ) :
                ?>
                <div class="comments-wrapper mx-auto mt-5" style="max-width: 900px;">
                    <?php comments_template(); ?>
                </div>
                <?php
            endif;

        endwhile; // End of the loop.
        ?>
    </main>
</div>

<?php
get_footer();
