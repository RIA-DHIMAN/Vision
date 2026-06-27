<?php
// Simulate loading the blog template page
require_once( __DIR__ . '/../../../../wp-load.php' );

// We can query the posts directly and run the blog template's rendering logic to see the generated HTML
$paged = 1;
$posts_per_page = 6;
$args = array(
    'post_type'      => 'post',
    'posts_per_page' => $posts_per_page,
    'paged'          => $paged,
);
$blog_query = new WP_Query( $args );

if ( $blog_query->have_posts() ) {
    $post_index = 0;
    while ( $blog_query->have_posts() ) {
        $blog_query->the_post();
        $post_index++;
        $post_id = get_the_ID();
        $has_thumb = has_post_thumbnail( $post_id );
        $thumb_url = $has_thumb ? get_the_post_thumbnail_url( $post_id, 'large' ) : 'FALLBACK';
        echo "Post Index: {$post_index} | ID: {$post_id} | Title: " . get_the_title() . "\n";
        echo "  - Has Thumbnail: " . ($has_thumb ? 'YES' : 'NO') . "\n";
        echo "  - Resolved URL: {$thumb_url}\n";
    }
} else {
    echo "No posts found.\n";
}
