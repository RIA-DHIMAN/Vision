<?php
/* Template Name: Modern Blog Grid */
get_header(); ?>

<div id="primary" class="content-area blog-main-wrapper">
    <!-- === HERO / BANNER SECTION === -->
    <div class="hero-section">
        <main class="container px-4 hero-main">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="vision-wrapper">
                        <span class="reveal reveal-scale">B</span>
                        <span class="reveal reveal-scale delay-100">L</span>
                        <div class="vision-o reveal reveal-scale delay-200"></div>
                        <span class="reveal reveal-scale delay-300">G</span>
                        <span class="reveal reveal-scale delay-300">S</span>
                    </div>
                </div>
            </div>
        </main>

        <div class="container px-4 bottom-content">
            <div class="row align-items-end px-md-5">
                <div class="col-md-7 col-lg-6 mb-4 mb-md-0 reveal reveal-left">
                    <p class="mb-0 text-dark" style="font-size: 1.1rem; line-height: 1.6; max-width: 500px;">
                        Discover stories, thinking, and expertise from our team.
                    </p>
                </div>
                <div class="col-md-5 col-lg-6 text-md-end reveal reveal-right">
                    <a href="#blog-content" class="btn-light-action">Explore Articles <span class="icon-circle-blue"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><line x1="12" y1="5" x2="12" y2="19"></line><polyline points="19 12 12 19 5 12"></polyline></svg></span></a>
                </div>
            </div>
        </div>
    </div>

    <!-- === INNER BLOG CONTENT SECTION === -->
    <div id="blog-content" class="blog-inner-section">
        <div class="container px-4 px-md-5">
            <?php
            $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
            $posts_per_page = 6;
            $args = array(
                'post_type'      => 'post',
                'posts_per_page' => $posts_per_page,
                'paged'          => $paged,
            );
            $blog_query = new WP_Query( $args );

            if ( $blog_query->have_posts() ) :
                $post_index = 0;
                $featured_left = null;
                $featured_right = array();
                $latest_posts = array();

                while ( $blog_query->have_posts() ) : $blog_query->the_post();
                    $post_index++;
                    if ( $paged == 1 ) {
                        if ( $post_index == 1 ) {
                            $featured_left = get_post();
                        } elseif ( $post_index == 2 || $post_index == 3 ) {
                            $featured_right[] = get_post();
                        } else {
                            $latest_posts[] = get_post();
                        }
                    } else {
                        $latest_posts[] = get_post();
                    }
                endwhile;
                wp_reset_postdata();
            ?>

                <?php if ( $paged == 1 ) : ?>
                    <!-- FEATURED FOR MEMBERS SECTION -->
                    <div class="featured-section-wrap mb-5">
                        <div class="blog-section-header-wrap">
                            <h2 class="blog-section-title">Featured for members</h2>
                        </div>
                        
                        <div class="row g-5">
                            <!-- Left: Large Featured Post -->
                            <div class="col-lg-7 col-md-12 reveal reveal-left">
                                <?php 
                                if ( $featured_left ) :
                                    global $post;
                                    $post = $featured_left;
                                    setup_postdata( $post );
                                    $categories = get_the_category( $featured_left->ID );
                                    $category_name = ! empty( $categories ) ? $categories[0]->name : 'Writing';
                                    $thumbnail_url = has_post_thumbnail( $featured_left->ID ) ? get_the_post_thumbnail_url( $featured_left->ID, 'large' ) : 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?q=80&w=800&auto=format&fit=crop';
                                ?>
                                    <article class="large-featured-card">
                                        <div class="large-card-thumbnail">
                                            <a href="<?php the_permalink(); ?>">
                                                <img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php the_title_attribute(); ?>">
                                            </a>
                                        </div>
                                        <div class="large-card-body mt-4">
                                            <h3 class="large-card-title">
                                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                            </h3>
                                            <p class="large-card-excerpt text-muted mt-2">
                                                <?php echo wp_trim_words( get_the_excerpt(), 25 ); ?>
                                            </p>
                                            <div class="large-card-meta mt-3 d-flex justify-content-between align-items-end">
                                                <div class="meta-left">
                                                    <div class="meta-author-row mb-1">
                                                        <span class="meta-author fw-medium"><?php the_author(); ?></span>
                                                        <span class="meta-in text-muted"> in </span>
                                                        <span class="meta-publication fw-semibold"><?php echo esc_html( $category_name ); ?></span>
                                                    </div>
                                                    <div class="meta-details text-muted small">
                                                        <span class="meta-date"><?php echo get_the_date('M j'); ?></span>
                                                        <span class="meta-sep">·</span>
                                                        <span class="meta-read-time"><?php echo vision_estimated_read_time(); ?></span>
                                                        <span class="meta-star">★</span>
                                                    </div>
                                                </div>
                                                <div class="meta-right">
                                                    <button class="bookmark-btn" aria-label="Bookmark this post">
                                                        <svg class="bookmark-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                <?php 
                                    wp_reset_postdata();
                                endif; 
                                ?>
                            </div>

                            <!-- Right: 2 Smaller Featured Posts -->
                            <div class="col-lg-5 col-md-12">
                                <div class="featured-right-stack d-flex flex-column gap-4">
                                     <?php 
                                     $right_index = 0;
                                     foreach ( $featured_right as $post_obj ) :
                                         $right_index++;
                                         $delay_class = $right_index == 2 ? ' delay-200' : '';
                                         global $post;
                                         $post = $post_obj;
                                         setup_postdata( $post );
                                         $categories = get_the_category( $post_obj->ID );
                                         $category_name = ! empty( $categories ) ? $categories[0]->name : 'Writing';
                                         $thumbnail_url_small = has_post_thumbnail( $post_obj->ID ) ? get_the_post_thumbnail_url( $post_obj->ID, 'thumbnail' ) : 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?q=80&w=150&auto=format&fit=crop';
                                     ?>
                                         <article class="small-featured-card d-flex align-items-start gap-3 reveal reveal-right<?php echo $delay_class; ?>">
                                            <div class="small-card-thumbnail">
                                                <a href="<?php the_permalink(); ?>">
                                                    <img src="<?php echo esc_url( $thumbnail_url_small ); ?>" alt="<?php the_title_attribute(); ?>">
                                                </a>
                                            </div>
                                            <div class="small-card-body flex-grow-1">
                                                <h4 class="small-card-title">
                                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                                </h4>
                                                <p class="small-card-excerpt text-muted small mt-1 mb-2">
                                                    <?php echo wp_trim_words( get_the_excerpt(), 12 ); ?>
                                                </p>
                                                <div class="small-card-meta d-flex justify-content-between align-items-end">
                                                    <div class="meta-left">
                                                        <div class="meta-author-row mb-0 small">
                                                            <span class="meta-author fw-medium"><?php the_author(); ?></span>
                                                            <span class="meta-in text-muted"> in </span>
                                                            <span class="meta-publication fw-semibold"><?php echo esc_html( $category_name ); ?></span>
                                                        </div>
                                                        <div class="meta-details text-muted xxs mt-1">
                                                            <span class="meta-date"><?php echo get_the_date('M j'); ?></span>
                                                            <span class="meta-sep">·</span>
                                                            <span class="meta-read-time"><?php echo vision_estimated_read_time(); ?></span>
                                                            <span class="meta-star">★</span>
                                                        </div>
                                                    </div>
                                                    <div class="meta-right">
                                                        <button class="bookmark-btn" aria-label="Bookmark this post">
                                                            <svg class="bookmark-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    <?php 
                                    endforeach; 
                                    wp_reset_postdata();
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- LATEST POSTS SECTION -->
                <div class="latest-section-wrap mt-5">
                    <div class="blog-section-header-wrap">
                        <h2 class="blog-section-title">Latest Posts</h2>
                    </div>

                    <div class="row g-5">
                        <?php 
                        if ( ! empty( $latest_posts ) ) :
                            $latest_index = 0;
                            foreach ( $latest_posts as $post_obj ) :
                                $latest_index++;
                                $delay_class = ( $latest_index % 2 == 0 ) ? ' delay-200' : '';
                                global $post;
                                $post = $post_obj;
                                setup_postdata( $post );
                                $categories = get_the_category( $post_obj->ID );
                                $category_name = ! empty( $categories ) ? $categories[0]->name : 'Writing';
                                $thumbnail_url = has_post_thumbnail( $post_obj->ID ) ? get_the_post_thumbnail_url( $post_obj->ID, 'medium_large' ) : 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?q=80&w=800&auto=format&fit=crop';
                        ?>
                                <div class="col-lg-6 col-md-6 col-12 reveal reveal-scale<?php echo $delay_class; ?>">
                                    <article class="latest-post-card">
                                        <div class="latest-card-thumbnail">
                                            <a href="<?php the_permalink(); ?>">
                                                <img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php the_title_attribute(); ?>">
                                            </a>
                                        </div>
                                        <div class="latest-card-body mt-4">
                                            <h3 class="latest-card-title">
                                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                            </h3>
                                            <p class="latest-card-excerpt text-muted mt-2">
                                                <?php echo wp_trim_words( get_the_excerpt(), 20 ); ?>
                                            </p>
                                            <div class="latest-card-meta mt-3 d-flex justify-content-between align-items-end">
                                                <div class="meta-left">
                                                    <div class="meta-author-row mb-1">
                                                        <span class="meta-author fw-medium"><?php the_author(); ?></span>
                                                        <span class="meta-in text-muted"> in </span>
                                                        <span class="meta-publication fw-semibold"><?php echo esc_html( $category_name ); ?></span>
                                                    </div>
                                                    <div class="meta-details text-muted small">
                                                        <span class="meta-date"><?php echo get_the_date('M j'); ?></span>
                                                        <span class="meta-sep">·</span>
                                                        <span class="meta-read-time"><?php echo vision_estimated_read_time(); ?></span>
                                                        <span class="meta-star">★</span>
                                                    </div>
                                                </div>
                                                <div class="meta-right">
                                                    <button class="bookmark-btn" aria-label="Bookmark this post">
                                                        <svg class="bookmark-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                        <?php 
                            endforeach; 
                            wp_reset_postdata();
                        else:
                        ?>
                            <div class="col-12">
                                <p class="text-muted">No further posts to show.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- PAGINATION SYSTEM -->
                    <nav class="modern-pagination mt-5" aria-label="Blog Pagination">
                        <?php 
                        echo paginate_links( array(
                            'total'     => $blog_query->max_num_pages,
                            'current'   => $paged,
                            'mid_size'  => 2,
                            'prev_text' => __( '← Older Posts', 'vision' ),
                            'next_text' => __( 'Newer Posts →', 'vision' ),
                        ) ); 
                        ?>
                    </nav>
                </div>

            <?php 
            else : 
            ?>
                <div class="no-posts-found text-center py-5">
                    <h3>No posts found</h3>
                    <p class="text-muted">We couldn't find any articles matching your request.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
get_footer(); ?>