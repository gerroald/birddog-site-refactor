<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <!-- Preload hero image for LCP optimization -->
    <link rel="preload" as="image" href="<?php echo esc_url( get_theme_mod('bd_hero_desktop', get_stylesheet_directory_uri() . '/../../uploads/2025/10/heroes/hero-desktop-1536.jpg') ); ?>" imagesrcset="<?php echo esc_url( get_stylesheet_directory_uri() . '/../../uploads/2025/10/heroes/hero-mobile-768.jpg' ); ?> 768w, <?php echo esc_url( get_stylesheet_directory_uri() . '/../../uploads/2025/10/heroes/hero-desktop-1536.jpg' ); ?> 1536w" imagesizes="100vw" fetchpriority="high">
    <!-- Preconnect to external resources -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- CRITICAL CSS: Inline for instant above-the-fold render -->
    <style><?php echo file_get_contents( get_stylesheet_directory() . '/assets/css/critical.css' ); ?></style>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header header--stuck hdr-classic" role="banner" data-qa="site-header">
    <div class="l-container hdr-grid">
        <div class="hdr-left">
            <a class="hdr-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php bloginfo('name'); ?> - Home">
                <picture>
                    <source media="(max-width: 768px)" srcset="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/logo-icon-white.png' ); ?>">
                    <img
                        src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/bd-white-svg.svg' ); ?>"
                        alt="<?php bloginfo('name'); ?> - Bird Dog Delivery & Moving"
                        width="180"
                        height="36"/>
                </picture>
            </a>

            <a class="book-now-chip" href="<?php echo esc_url(home_url('/contact/')); ?>" aria-hidden="true" tabindex="-1">Book&nbsp;Now</a>

            <button class="nav-toggle hamburger" type="button" aria-controls="drawer" aria-expanded="false">
                <span class="sr-only"><?php esc_html_e('Toggle navigation', 'gp-child-swiftrooter'); ?></span>
                <span class="nav-toggle__bar"></span>
                <span class="nav-toggle__bar"></span>
                <span class="nav-toggle__bar"></span>
            </button>
        </div>

        <nav class="hdr-nav" aria-label="<?php esc_attr_e('Primary', 'gp-child-swiftrooter'); ?>">
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'hdr-nav__list',
                    'depth'          => 2,
                    'fallback_cb'    => false,
                ]);
            } else {
              echo '<ul class="hdr-nav__list"><li><a href="' . esc_url( home_url('/pricing/') ) . '">' . esc_html__( 'Pricing', 'gp-child-swiftrooter' ) . '</a></li></ul>';
            }
            ?>
        </nav>

        <div class="hdr-actions">
            <a class="btn btn--ghost" href="<?php echo esc_url(BUSINESS_PHONE_LINK); ?>" data-qa="secondary-cta">
                <span>(405) 535-4554</span>
            </a>
            <a class="btn btn--accent" href="<?php echo esc_url(home_url('/contact/')); ?>" data-qa="primary-cta"><?php esc_html_e('Get My Free Estimate', 'gp-child-swiftrooter'); ?></a>
        </div>
    </div>
</header>

<aside id="drawer" class="drawer" aria-hidden="true">
    <nav class="drawer__nav" aria-label="<?php esc_attr_e('Mobile Primary', 'gp-child-swiftrooter'); ?>">
        <?php bird_dog_render_mobile_menu(); ?>
    </nav>
</aside>

<main id="main" class="site-main" role="main">
