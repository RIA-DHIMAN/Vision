<?php
// Load WordPress bootstrap
require_once( __DIR__ . '/../../../../wp-load.php' );

$posts = get_posts( array(
    'post_type'   => 'post',
    'numberposts' => -1,
) );

echo "=== POSTS AND THUMBNAILS CHECK ===\n";
foreach ( $posts as $p ) {
    $has_thumb = has_post_thumbnail( $p->ID );
    $thumb_id = get_post_thumbnail_id( $p->ID );
    $thumb_url = $has_thumb ? get_the_post_thumbnail_url( $p->ID, 'full' ) : 'NONE';
    echo "Post ID: {$p->ID} | Title: '{$p->post_title}' | Has Thumbnail: " . ($has_thumb ? 'YES' : 'NO') . " | Thumbnail ID: {$thumb_id} | URL: {$thumb_url}\n";
}
echo "==================================\n";
