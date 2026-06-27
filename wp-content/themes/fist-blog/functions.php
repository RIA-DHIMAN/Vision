<?php
/**
 * Vision functions and definitions
 *
 * @package Vision
 */

if ( ! function_exists( 'vision_setup' ) ) :
    /**
     * Sets up theme defaults and registers support for various WordPress features.
     */
    function vision_setup() {
        /*
         * Let WordPress manage the document title.
         * By adding theme support, we declare that this theme does not use a
         * hard-coded <title> tag in the document head, and WordPress will
         * provide it for us.
         */
        add_theme_support( 'title-tag' );

        /*
         * Enable support for Post Thumbnails on posts and pages.
         *
         * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
         */
        add_theme_support( 'post-thumbnails' );

        // This theme uses wp_nav_menu() in one location.
        register_nav_menus(
            array(
                'primary' => esc_html__( 'Primary Menu', 'vision' ),
            )
        );

        /*
         * Switch default core markup for search form, comment form, and comments
         * to output valid HTML5.
         */
        add_theme_support(
            'html5',
            array(
                'search-form',
                'comment-form',
                'comment-list',
                'gallery',
                'caption',
                'style',
                'script',
            )
        );
    }
endif;
add_action( 'after_setup_theme', 'vision_setup' );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function vision_widgets_init() {
    register_sidebar(
        array(
            'name'          => esc_html__( 'Blog Sidebar', 'vision' ),
            'id'            => 'sidebar-1',
            'description'   => esc_html__( 'Add widgets here to appear in your blog sidebar.', 'vision' ),
            'before_widget' => '<section id="%1$s" class="widget %2$s mb-4">',
            'after_widget'  => '</section>',
            'before_title'  => '<h4 class="widget-title mb-3 fw-bold text-dark">',
            'after_title'   => '</h4>',
        )
    );
}
add_action( 'widgets_init', 'vision_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function vision_scripts() {
    // Enqueue Google Fonts (Inter)
    wp_enqueue_style( 'vision-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;0,700;0,900;1,400;1,900&display=swap', array(), null );

    // Enqueue Bootstrap 5 CSS
    wp_enqueue_style( 'bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css', array(), '5.3.0' );

    // Enqueue theme style.css
    wp_enqueue_style( 'vision-style', get_stylesheet_uri(), array( 'bootstrap' ), '1.0.0' );

    // Enqueue blog-specific styles if on blog, single, or archive page
    if ( is_page_template( 'blog.php' ) || is_home() || is_archive() || is_single() ) {
        wp_enqueue_style( 'vision-blog-style', get_template_directory_uri() . '/css/blog.css', array( 'vision-style' ), '1.0.0' );
    }

    // Enqueue Bootstrap 5 JS Bundle
    wp_enqueue_script( 'bootstrap-bundle', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js', array(), '5.3.0', true );

    // Enqueue theme main JavaScript
    wp_enqueue_script( 'vision-main-js', get_template_directory_uri() . '/js/main.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'vision_scripts' );

/**
 * Add Bootstrap 5 classes to navigation menu items and links.
 */
function vision_menu_classes( $classes, $item, $args ) {
    if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
        $classes[] = 'nav-item';
    }
    return $classes;
}
add_filter( 'nav_menu_css_class', 'vision_menu_classes', 10, 3 );

function vision_menu_link_classes( $atts, $item, $args ) {
    if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
        $atts['class'] = isset( $atts['class'] ) ? $atts['class'] . ' nav-link' : 'nav-link';
        // Add active class if this is the current page
        if ( in_array( 'current-menu-item', $item->classes ) ) {
            $atts['class'] .= ' active';
        }
    }
    return $atts;
}
add_filter( 'nav_menu_link_attributes', 'vision_menu_link_classes', 10, 3 );

/**
 * Helper to get page permalink by checking multiple possible slugs.
 */
function vision_get_page_link( $slugs, $fallback = '/' ) {
    if ( ! is_array( $slugs ) ) {
        $slugs = array( $slugs );
    }
    foreach ( $slugs as $slug ) {
        $page = get_page_by_path( $slug );
        if ( $page ) {
            return esc_url( get_permalink( $page->ID ) );
        }
    }
    return esc_url( home_url( $fallback ) );
}

/**
 * Estimate reading time of a post in minutes.
 */
function vision_estimated_read_time( $post_id = null ) {
    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }
    $post = get_post( $post_id );
    if ( ! $post ) {
        return '1 min read';
    }
    $words = str_word_count( strip_tags( strip_shortcodes( $post->post_content ) ) );
    $minutes = ceil( $words / 200 ); // average reading speed: 200 words per minute
    if ( $minutes < 1 ) {
        $minutes = 1;
    }
    return $minutes . ' min read';
}

/**
 * Generate Table of Contents (TOC) and inject IDs into content headings.
 */
function vision_generate_toc_and_content( $content ) {
    // Match all h2 and h3 elements
    $pattern = '/<h([2-3])([^>]*?)>(.*?)<\/h\1>/i';
    
    $toc = array();
    $index = 0;
    
    $content_with_ids = preg_replace_callback( $pattern, function( $matches ) use ( &$toc, &$index ) {
        $level = $matches[1];
        $attrs = $matches[2];
        $title = strip_tags( $matches[3] );
        
        // Create slug from title
        $slug = sanitize_title( $title );
        if ( empty( $slug ) ) {
            $slug = 'heading-' . $index;
        }
        
        $toc[] = array(
            'level' => $level,
            'title' => $title,
            'slug'  => $slug
        );
        
        $index++;
        
        // Rebuild h2/h3 with the id attribute
        if ( preg_match( '/id=["\'](.*?)["\']/i', $attrs ) ) {
            return $matches[0];
        } else {
            return "<h{$level}{$attrs} id=\"{$slug}\">" . $matches[3] . "</h{$level}>";
        }
    }, $content );
    
    return array(
        'content' => $content_with_ids,
        'toc'     => $toc
    );
}

/**
 * Dynamically replace the configured site URL with the current host to prevent port/domain mismatch issues in local environments.
 */
function vision_translate_local_url( $url ) {
    if ( empty( $url ) ) {
        return $url;
    }
    $site_url = get_option( 'siteurl' );
    $site_url_parts = wp_parse_url( $site_url );
    $current_host = isset( $_SERVER['HTTP_HOST'] ) ? $_SERVER['HTTP_HOST'] : '';
    
    if ( ! empty( $current_host ) && isset( $site_url_parts['host'] ) ) {
        $original_port = isset( $site_url_parts['port'] ) ? ':' . $site_url_parts['port'] : '';
        $original_base = $site_url_parts['scheme'] . '://' . $site_url_parts['host'] . $original_port;
        
        $current_scheme = is_ssl() ? 'https' : 'http';
        $replacement_base = $current_scheme . '://' . $current_host;
        
        $url = str_replace( $original_base, $replacement_base, $url );
    }
    return $url;
}
add_filter( 'style_loader_src', 'vision_translate_local_url', 999 );
add_filter( 'script_loader_src', 'vision_translate_local_url', 999 );
add_filter( 'wp_get_attachment_url', 'vision_translate_local_url', 999 );
add_filter( 'theme_file_uri', 'vision_translate_local_url', 999 );
add_filter( 'post_link', 'vision_translate_local_url', 999 );
add_filter( 'page_link', 'vision_translate_local_url', 999 );



