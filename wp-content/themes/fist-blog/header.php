<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    
    <!-- Fixed Background Grid -->
    <div class="grid-overlay"></div>

    <header class="container">
        <nav class="navbar navbar-expand-lg custom-navbar">
            <div class="container">
                <a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/images/logo.png" alt="Vision Logo" style="height: 38px; width: auto; vertical-align: middle;">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                    <?php
                    if ( has_nav_menu( 'primary' ) ) {
                        wp_nav_menu( array(
                            'theme_location' => 'primary',
                            'container'      => false,
                            'menu_class'     => 'navbar-nav',
                            'fallback_cb'    => '__return_false',
                            'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                        ) );
                    } else {
                        ?>
                        <ul class="navbar-nav">
                            <li class="nav-item"><a class="nav-link active" href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?php echo vision_get_page_link( 'about-us', '/about-us/' ); ?>">About Us</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?php echo vision_get_page_link( 'services', '/services/' ); ?>">Services</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?php echo vision_get_page_link( array( 'our-teams', 'team', 'our-team' ), '/team/' ); ?>">Team</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?php echo vision_get_page_link( 'blog', '/blog/' ); ?>">Blog</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?php echo vision_get_page_link( array( 'contact-us', 'contact' ), '/contact/' ); ?>">Contact</a></li>
                        </ul>
                        <?php
                    }
                    ?>
                </div>
                <div class="d-none d-lg-block">
                    <a href="#" class="btn-action">View All Services <span class="icon-circle"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg></span></a>
                </div>
            </div>
        </nav>
    </header>