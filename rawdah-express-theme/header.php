<?php
/**
 * Rawdah Express — Header Template
 *
 * Premium sticky transparent header with preloader, top bar,
 * primary navigation, and mobile menu drawer.
 *
 * @package    Rawdah_Express
 * @author     Rawdah Express, LLC
 * @copyright  2026 Rawdah Express, LLC
 * @version    1.0.0
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="theme-color" content="#0A6847">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php
if ( function_exists( 'wp_body_open' ) ) {
    wp_body_open();
}
?>

<!-- ========== PRELOADER ========== -->
<div class="re-preloader" id="preloader" aria-hidden="true">
    <div class="re-preloader__inner">
        <div class="re-preloader__logo">
            <?php
            $custom_logo_id = get_theme_mod( 'custom_logo' );
            if ( $custom_logo_id ) {
                echo wp_get_attachment_image(
                    $custom_logo_id,
                    'medium',
                    false,
                    array( 'class' => 're-preloader__logo-img', 'alt' => esc_attr( get_bloginfo( 'name' ) ) )
                );
            } else {
                ?>
                <span class="re-preloader__brand"><?php echo esc_html( RAWDAH_COMPANY ); ?></span>
                <?php
            }
            ?>
        </div>
        <div class="re-preloader__spinner">
            <div class="re-preloader__ring"></div>
        </div>
        <span class="re-preloader__tagline"><?php echo esc_html( RAWDAH_TAGLINE ); ?></span>
    </div>
</div>

<!-- ========== SKIP TO CONTENT (Accessibility) ========== -->
<a href="#main-content" class="re-skip-link screen-reader-text">
    <?php esc_html_e( 'Skip to main content', 'rawdah-express' ); ?>
</a>

<?php
// If Elementor Pro Theme Builder handles the header, let it take over.
if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) {
?>

<!-- ========== HEADER ========== -->
<header class="re-header" id="site-header" role="banner">

    <!-- Top Bar (hidden on mobile) -->
    <div class="re-header__top-bar">
        <div class="re-container re-header__top-inner">
            <div class="re-header__top-left">
                <a href="tel:<?php echo esc_attr( RAWDAH_PHONE_RAW ); ?>" class="re-header__top-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                    <span><?php echo esc_html( RAWDAH_PHONE ); ?></span>
                </a>
                <span class="re-header__top-divider" aria-hidden="true">|</span>
                <a href="mailto:<?php echo esc_attr( RAWDAH_EMAIL ); ?>" class="re-header__top-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    <span><?php echo esc_html( RAWDAH_EMAIL ); ?></span>
                </a>
            </div>
            <div class="re-header__top-right">
                <?php rawdah_social_links( 're-social--small' ); ?>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <nav class="re-header__nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'rawdah-express' ); ?>">
        <div class="re-container re-header__inner">

            <!-- Logo -->
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="re-header__logo" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> — Home">
                <?php
                $custom_logo_id = get_theme_mod( 'custom_logo' );
                if ( $custom_logo_id ) {
                    echo wp_get_attachment_image(
                        $custom_logo_id,
                        'medium',
                        false,
                        array(
                            'class' => 're-header__logo-img',
                            'alt'   => esc_attr( get_bloginfo( 'name' ) ),
                        )
                    );
                } else {
                    ?>
                    <span class="re-header__logo-text">
                        <span class="re-header__logo-name">Rawdah Express</span>
                        <span class="re-header__logo-tagline"><?php echo esc_html( RAWDAH_TAGLINE ); ?></span>
                    </span>
                    <?php
                }
                ?>
            </a>

            <!-- Desktop Menu -->
            <?php
            wp_nav_menu( array(
                'theme_location'  => 'primary',
                'container'       => false,
                'menu_class'      => 're-header__nav-menu',
                'menu_id'         => 'primary-menu',
                'walker'          => new Rawdah_Primary_Walker(),
                'fallback_cb'     => 'rawdah_fallback_menu',
                'depth'           => 1,
            ) );
            ?>

            <!-- Header Actions (desktop) -->
            <div class="re-header__actions">
                <a href="tel:<?php echo esc_attr( RAWDAH_PHONE_RAW ); ?>" class="re-header__phone" aria-label="Call us">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                    <span><?php echo esc_html( RAWDAH_PHONE ); ?></span>
                </a>
                <a href="<?php echo esc_url( home_url( '/book-now' ) ); ?>" class="re-btn re-btn--secondary re-header__cta">
                    Book Now
                </a>
            </div>

            <!-- Hamburger Toggle (mobile / tablet) -->
            <button class="re-header__hamburger"
                    id="menu-toggle"
                    type="button"
                    aria-label="<?php esc_attr_e( 'Toggle menu', 'rawdah-express' ); ?>"
                    aria-expanded="false"
                    aria-controls="mobile-menu">
                <span class="re-header__hamburger-line"></span>
                <span class="re-header__hamburger-line"></span>
                <span class="re-header__hamburger-line"></span>
            </button>

        </div>
    </nav>

</header>

<!-- ========== MOBILE MENU DRAWER ========== -->
<div class="re-mobile-menu" id="mobile-menu" aria-hidden="true" role="dialog" aria-label="Mobile navigation">

    <!-- Overlay (click to close) -->
    <div class="re-mobile-menu__overlay" tabindex="-1"></div>

    <!-- Drawer Panel -->
    <div class="re-mobile-menu__drawer">

        <!-- Close Button -->
        <button class="re-mobile-menu__close"
                type="button"
                aria-label="<?php esc_attr_e( 'Close menu', 'rawdah-express' ); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <!-- Brand -->
        <div class="re-mobile-menu__brand">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="re-mobile-menu__logo">
                <?php
                if ( $custom_logo_id ) {
                    echo wp_get_attachment_image(
                        $custom_logo_id,
                        'medium',
                        false,
                        array(
                            'class' => 're-mobile-menu__logo-img',
                            'alt'   => esc_attr( get_bloginfo( 'name' ) ),
                        )
                    );
                } else {
                    echo '<span class="re-mobile-menu__logo-text">Rawdah Express</span>';
                }
                ?>
            </a>
        </div>

        <!-- Navigation Links -->
        <nav class="re-mobile-menu__nav" aria-label="<?php esc_attr_e( 'Mobile navigation', 'rawdah-express' ); ?>">
            <?php
            $mobile_links = array(
                array( 'url' => '/',               'label' => 'Home',      'icon' => 'home' ),
                array( 'url' => '/about',          'label' => 'About Us',  'icon' => 'info' ),
                array( 'url' => '/umrah-packages', 'label' => 'Packages',  'icon' => 'package' ),
                array( 'url' => '/reviews',        'label' => 'Reviews',   'icon' => 'star' ),
                array( 'url' => '/faq',            'label' => 'FAQ',       'icon' => 'help' ),
                array( 'url' => '/contact',        'label' => 'Contact',   'icon' => 'mail' ),
            );

            echo '<ul class="re-mobile-menu__list">';
            foreach ( $mobile_links as $link ) {
                $is_active = trailingslashit( wp_parse_url( $link['url'], PHP_URL_PATH ) ) === trailingslashit( wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) );
                $active_class = $is_active ? ' re-mobile-menu__link--active' : '';
                printf(
                    '<li class="re-mobile-menu__item"><a href="%s" class="re-mobile-menu__link%s">%s</a></li>',
                    esc_url( home_url( $link['url'] ) ),
                    esc_attr( $active_class ),
                    esc_html( $link['label'] )
                );
            }
            echo '</ul>';
            ?>
        </nav>

        <!-- CTA Button -->
        <div class="re-mobile-menu__cta">
            <a href="<?php echo esc_url( home_url( '/book-now' ) ); ?>" class="re-btn re-btn--secondary re-btn--full">
                Book Your Umrah
            </a>
        </div>

        <!-- Contact Info -->
        <div class="re-mobile-menu__contact">
            <a href="tel:<?php echo esc_attr( RAWDAH_PHONE_RAW ); ?>" class="re-mobile-menu__contact-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                <span><?php echo esc_html( RAWDAH_PHONE ); ?></span>
            </a>
            <a href="mailto:<?php echo esc_attr( RAWDAH_EMAIL ); ?>" class="re-mobile-menu__contact-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                <span><?php echo esc_html( RAWDAH_EMAIL ); ?></span>
            </a>
        </div>

        <!-- Social Links -->
        <div class="re-mobile-menu__social">
            <?php rawdah_social_links(); ?>
        </div>

    </div>
</div>

<!-- ========== MAIN CONTENT ========== -->
<main class="re-main" id="main-content" role="main">
<?php
} // End Elementor location check
?>
