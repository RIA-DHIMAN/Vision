<?php
/**
 * The template for displaying all single posts
 *
 * @package Vision
 */

get_header();

while ( have_posts() ) :
    the_post();
    
    // Parse content for TOC
    $toc_data = vision_generate_toc_and_content( get_the_content() );
    $content = apply_filters( 'the_content', $toc_data['content'] );
    $toc = $toc_data['toc'];
    $has_toc = ! empty( $toc );
    $content_col_class = $has_toc ? 'col-lg-9 col-md-8 col-12' : 'col-12';
    ?>

    <article id="post-<?php the_ID(); ?>" <?php post_class('single-post-wrapper'); ?>>
        
        <!-- === HERO BANNER: Heading and Meta === -->
        <header class="blog-single-hero py-5 text-center">
            <div class="container px-4 hero-main">
                <div class="row">
                    <div class="col-12 reveal reveal-scale">
                        <div class="entry-meta text-uppercase tracking-wider text-primary fw-bold mb-3 small" style="font-size: 0.8rem; letter-spacing: 0.08em;">
                            <?php
                            $categories = get_the_category();
                            if ( ! empty( $categories ) ) {
                                echo esc_html( $categories[0]->name ) . ' · ';
                            }
                            echo get_the_date();
                            ?>
                        </div>
                        <h1 class="entry-title display-4 fw-bold text-dark mb-4 px-md-5" style="letter-spacing: -1.5px; line-height: 1.15; max-width: 950px; margin: 0 auto; font-family: 'Inter', sans-serif;"><?php the_title(); ?></h1>
                        <div class="author-meta d-flex justify-content-center align-items-center gap-2">
                            <span class="fw-medium text-dark">By <?php the_author(); ?></span>
                            <span class="text-muted">·</span>
                            <span class="text-muted"><?php echo vision_estimated_read_time(); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- === MAIN CONTENT AREA === -->
        <div class="single-blog-content-area py-5 bg-white border-top border-bottom border-primary-blue border-opacity-10">
            <div class="container px-4 px-md-5">
                <div class="row g-5">
                    
                    <!-- Left Column: Table of Contents -->
                    <?php if ( $has_toc ) : ?>
                        <div class="col-lg-3 col-md-4 d-none d-md-block sticky-top reveal reveal-left" style="top: 100px; z-index: 10; align-self: start;">
                            <aside class="toc-sidebar">
                                <!-- Back Navigation Link -->
                                <div class="mb-4">
                                    <a href="<?php echo vision_get_page_link('blog', '/blog/'); ?>" class="text-decoration-none fw-semibold text-muted hover-primary d-inline-flex align-items-center gap-2" style="font-size: 0.9rem;">
                                        <svg class="back-arrow-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="transition: transform 0.2s ease;"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                                        Back to all blogs
                                    </a>
                                </div>
                                <h5 class="fw-bold mb-3 pb-2 text-dark border-bottom border-2 border-dark" style="font-size: 0.9rem; letter-spacing: 0.05em; text-transform: uppercase;">Table of Contents</h5>
                                <ul class="toc-list list-unstyled mb-0">
                                    <?php foreach ( $toc as $item ) : ?>
                                        <li class="toc-item toc-level-<?php echo esc_attr( $item['level'] ); ?> mb-2">
                                            <a href="#<?php echo esc_attr( $item['slug'] ); ?>" class="toc-link text-decoration-none text-muted transition-all">
                                                <?php echo esc_html( $item['title'] ); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </aside>
                        </div>
                    <?php endif; ?>

                    <!-- Right Column: Content Part -->
                    <div class="<?php echo esc_attr( $content_col_class ); ?> reveal reveal-right">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="post-featured-image-wrapper mb-5 overflow-hidden rounded-4">
                                <?php the_post_thumbnail( 'large', array( 'class' => 'w-100 h-auto object-fit-cover' ) ); ?>
                            </div>
                        <?php endif; ?>

                        <div class="entry-content fs-5 text-dark" style="line-height: 1.8;">
                            <?php echo $content; ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </article>

<?php
endwhile; // End of the loop.

// === RELATED/RANDOM POSTS SECTION: Display exactly 4 random cards ===
$random_args = array(
    'post_type'      => 'post',
    'posts_per_page' => 4,
    'orderby'        => 'rand',
    'post__not_in'   => array( get_the_ID() ), // Exclude current post
);
$random_query = new WP_Query( $random_args );

if ( $random_query->have_posts() ) :
?>
    <section class="related-posts-section py-5" style="background: rgba(255, 255, 255, 0.45); backdrop-filter: blur(15px); border-top: 1px solid rgba(0, 60, 200, 0.08);">
        <div class="container px-4 px-md-5">
            <div class="blog-section-header-wrap">
                <h2 class="blog-section-title">More Stories For You</h2>
            </div>
            
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                <?php
                $related_index = 0;
                while ( $random_query->have_posts() ) :
                    $random_query->the_post();
                    $related_index++;
                    $delay_class = $related_index > 1 ? ' delay-' . (($related_index - 1) * 100) : '';
                    $categories = get_the_category();
                    $category_name = ! empty( $categories ) ? $categories[0]->name : 'Writing';
                    $thumbnail_url = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'medium' ) : 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?q=80&w=800&auto=format&fit=crop';
                    ?>
                    <div class="col reveal reveal-scale<?php echo $delay_class; ?>">
                        <article class="latest-post-card h-100 d-flex flex-column bg-white p-3 rounded-3 shadow-sm border border-light transition-all" style="transition: transform 0.2s ease, box-shadow 0.2s ease;">
                            <div class="latest-card-thumbnail rounded overflow-hidden" style="position: relative; padding-top: 60%; background-color: #f7f7f7;">
                                <a href="<?php the_permalink(); ?>">
                                    <img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php the_title_attribute(); ?>" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
                                </a>
                            </div>
                            <div class="latest-card-body mt-3 flex-grow-1 d-flex flex-column justify-content-between">
                                <div>
                                    <h3 class="latest-card-title h6 fw-bold mb-2" style="font-size: 1.05rem; line-height: 1.4; font-family: 'Inter', sans-serif;">
                                        <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark hover-primary"><?php the_title(); ?></a>
                                    </h3>
                                    <p class="latest-card-excerpt text-muted mt-2" style="font-size: 0.85rem; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; margin-bottom: 0;">
                                        <?php echo wp_trim_words( get_the_excerpt(), 14 ); ?>
                                    </p>
                                </div>
                                <div class="latest-card-meta mt-3 d-flex justify-content-between align-items-center">
                                    <div class="meta-left">
                                        <div class="meta-details text-muted xxs" style="font-size: 0.75rem;">
                                            <span class="meta-date"><?php echo get_the_date('M j'); ?></span>
                                            <span class="meta-sep">·</span>
                                            <span class="meta-read-time"><?php echo vision_estimated_read_time(); ?></span>
                                        </div>
                                    </div>
                                    <div class="meta-right">
                                        <button class="bookmark-btn" aria-label="Bookmark this post">
                                            <svg class="bookmark-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php
                endwhile;
                wp_reset_postdata();
                ?>
            </div>
        </div>
    </section>
<?php
endif;
?>

<!-- Scrollspy JS for Table of Contents -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const headings = Array.from(document.querySelectorAll('.entry-content h2, .entry-content h3'));
    const tocLinks = Array.from(document.querySelectorAll('.toc-link'));
    
    if (headings.length === 0 || tocLinks.length === 0) return;
    
    function changeActiveLink() {
        let currentActive = null;
        
        for (let i = 0; i < headings.length; i++) {
            const rect = headings[i].getBoundingClientRect();
            if (rect.top <= 150) {
                currentActive = headings[i];
            } else {
                break;
            }
        }
        
        if (!currentActive && headings.length > 0) {
            currentActive = headings[0];
        }
        
        tocLinks.forEach(link => {
            if (currentActive && link.getAttribute('href') === '#' + currentActive.id) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    }
    
    changeActiveLink();
    window.addEventListener('scroll', changeActiveLink);
    window.addEventListener('resize', changeActiveLink);
    
    // Smooth scrolling for TOC anchors
    tocLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                const offsetPosition = targetElement.offsetTop - 90;
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
                
                history.pushState(null, null, targetId);
            }
        });
    });
});
</script>

<?php
get_footer();
