<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="site-header">
    <div class="container">
        <div class="site-header__inner">

            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">
                <h1><?php bloginfo( 'name' ); ?></h1>
            </a>

            <nav class="site-nav" aria-label="Primary Navigation">
                <ul class="site-nav__links">
                    <li><a href="<?php echo esc_url( home_url( '/work' ) ); ?>" class="site-nav__link">Work</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="site-nav__link">About</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="site-nav__link">Contact</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-nav__link">Resume / CV</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-nav__link">Shop</a></li>
                </ul>
                <button class="menu-toggle" aria-label="Open menu" id="menu-toggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </nav>

        </div>
    </div>
</header>

<!-- Mobile Nav Overlay -->
<nav class="mobile-nav" id="mobile-nav" aria-label="Mobile Navigation">
    <button class="mobile-nav__close" id="mobile-nav-close" aria-label="Close menu">&times;</button>
    <a href="<?php echo esc_url( home_url( '/work' ) ); ?>" class="mobile-nav__link">Work</a>
    <a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="mobile-nav__link">About</a>
    <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="mobile-nav__link">Contact</a>
</nav>
