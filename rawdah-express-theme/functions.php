<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/**
 * Rawdah Express Theme Functions
 *
 * Core theme functionality including setup, asset management,
 * helper functions, AJAX handlers, and utility methods.
 *
 * @package    Rawdah_Express
 * @author     Rawdah Express, LLC
 * @copyright  2026 Rawdah Express, LLC
 * @license    GPL-2.0-or-later
 * @version    1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme constants.
 */
define( 'RAWDAH_VERSION', time() );
define( 'RAWDAH_DIR', get_template_directory() );
define( 'RAWDAH_URI', get_template_directory_uri() );
define( 'RAWDAH_PHONE', '+1 561-710-7979' );
define( 'RAWDAH_PHONE_RAW', '+15617107979' );
define( 'RAWDAH_EMAIL', 'info@rawdahexpress.com' );
define( 'RAWDAH_ADDRESS', '700 S Rosemary Ave, Suite 204 #2047, West Palm Beach, FL 33401, USA' );
define( 'RAWDAH_COMPANY', 'Rawdah Express, LLC' );
define( 'RAWDAH_TAGLINE', 'Umrah Elevated' );

/* ==========================================================================
   1. THEME SETUP
   ========================================================================== */

add_action( 'after_setup_theme', 'rawdah_theme_setup' );

/**
 * Set up theme defaults and register support for WordPress features.
 *
 * @return void
 */
function rawdah_theme_setup() {

    /* Let WordPress handle the <title> tag. */
    add_theme_support( 'title-tag' );

    /* Elementor Pro Theme Builder compatibility. */
    add_theme_support( 'elementor-header-footer' );

    /* Enable featured images. */
    add_theme_support( 'post-thumbnails' );

    /* HTML5 markup for core elements. */
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    /* Custom logo support. */
    add_theme_support( 'custom-logo', array(
        'width'       => 300,
        'height'      => 100,
        'flex-width'  => true,
        'flex-height' => true,
    ) );

    /* Editor color palette matching the design system. */
    add_theme_support( 'editor-color-palette', array(
        array( 'name' => 'Deep Emerald',  'slug' => 'primary',   'color' => '#0A6847' ),
        array( 'name' => 'Luxury Gold',   'slug' => 'secondary', 'color' => '#C5A572' ),
        array( 'name' => 'Soft Cream',    'slug' => 'accent',    'color' => '#FDF6EC' ),
        array( 'name' => 'Dark Charcoal', 'slug' => 'text',      'color' => '#1A1A2E' ),
        array( 'name' => 'Dark BG',       'slug' => 'dark',      'color' => '#0C1821' ),
    ) );

    /* Navigation menus. */
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Navigation', 'rawdah-express' ),
        'footer'  => esc_html__( 'Footer Navigation', 'rawdah-express' ),
    ) );

    /* Custom image sizes for the theme. */
    add_image_size( 'package-card',   600,  400, true );
    add_image_size( 'package-banner', 1920, 600, true );
    add_image_size( 'gallery-thumb',  400,  300, true );

    /* Content width for oEmbeds and large images. */
    if ( ! isset( $GLOBALS['content_width'] ) ) {
        $GLOBALS['content_width'] = 1200;
    }
}

/* ==========================================================================
   2. ENQUEUE SCRIPTS & STYLES
   ========================================================================== */

add_action( 'wp_enqueue_scripts', 'rawdah_enqueue_assets' );

/**
 * Enqueue front-end scripts and styles.
 *
 * @return void
 */
function rawdah_enqueue_assets() {

    /* --- Google Fonts ---------------------------------------------------- */
    wp_enqueue_style(
        'rawdah-google-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400&display=swap',
        array(),
        null
    );

    /* --- Theme CSS -------------------------------------------------------- */
    wp_enqueue_style( 'rawdah-design-system', RAWDAH_URI . '/css/design-system.css', array(), RAWDAH_VERSION );
    wp_enqueue_style( 'rawdah-components',    RAWDAH_URI . '/css/components.css',    array( 'rawdah-design-system' ), RAWDAH_VERSION );
    wp_enqueue_style( 'rawdah-animations',    RAWDAH_URI . '/css/animations.css',    array( 'rawdah-design-system' ), RAWDAH_VERSION );
    wp_enqueue_style( 'rawdah-responsive',    RAWDAH_URI . '/css/responsive.css',    array( 'rawdah-components' ),    RAWDAH_VERSION );
    wp_enqueue_style( 'rawdah-style',         get_stylesheet_uri(),                  array( 'rawdah-responsive' ),    RAWDAH_VERSION );

    /* --- Theme JS --------------------------------------------------------- */
    wp_enqueue_script( 'rawdah-main', RAWDAH_URI . '/js/main.js', array(), RAWDAH_VERSION, true );

    /* Booking JS — only on booking page template or single package pages. */
    if ( is_page_template( 'page-book-now.php' ) || is_singular( 'umrah_package' ) ) {
        wp_enqueue_script( 'rawdah-booking', RAWDAH_URI . '/js/booking.js', array( 'rawdah-main' ), RAWDAH_VERSION, true );
    }

    /* Localize for front-end AJAX & asset paths. */
    wp_localize_script( 'rawdah-main', 'rawdahAjax', array(
        'ajaxurl'  => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'rawdah_nonce' ),
        'themeUrl' => RAWDAH_URI,
    ) );
}

/* ==========================================================================
   3. INCLUDE MODULE FILES
   ========================================================================== */

require_once RAWDAH_DIR . '/inc/custom-post-types.php';
require_once RAWDAH_DIR . '/inc/booking-system.php';
require_once RAWDAH_DIR . '/inc/admin-dashboard.php';
require_once RAWDAH_DIR . '/inc/seo.php';
require_once RAWDAH_DIR . '/inc/auto-deploy.php';
require_once RAWDAH_DIR . '/inc/elementor-header.php';

/* ==========================================================================
   4. HELPER FUNCTIONS — Package Data
   ========================================================================== */



/**
 * Return an HTML status badge for a package.
 *
 * @param  string $status  Package status slug.
 * @return string HTML markup.
 */
function rawdah_get_package_status_badge( $status ) {

    $map = array(
        'open'        => array( 'label' => 'Open',        'class' => 're-badge--success' ),
        'closed'      => array( 'label' => 'Closed',      'class' => 're-badge--error' ),
        'sold_out'    => array( 'label' => 'Sold Out',    'class' => 're-badge--error' ),
        'coming_soon' => array( 'label' => 'Coming Soon', 'class' => 're-badge--warning' ),
    );

    $status = sanitize_key( $status );
    $info   = isset( $map[ $status ] ) ? $map[ $status ] : $map['open'];

    return sprintf(
        '<span class="re-badge %s">%s</span>',
        esc_attr( $info['class'] ),
        esc_html( $info['label'] )
    );
}

/**
 * Query featured packages.
 *
 * @param  int      $limit Number of packages to return. Default 6.
 * @return WP_Query
 */
function rawdah_get_featured_packages( $limit = 6 ) {

    return new WP_Query( array(
        'post_type'      => 'umrah_package',
        'posts_per_page' => absint( $limit ),
        'meta_query'     => array(
            array(
                'key'   => 're_package_featured',
                'value' => '1',
            ),
            array(
                'key'     => 're_package_status',
                'value'   => array( 'open', 'coming_soon' ),
                'compare' => 'IN',
            ),
        ),
        'orderby'        => 'meta_value',
        'meta_key'       => 're_package_start_date',
        'order'          => 'ASC',
    ) );
}



/* ==========================================================================
   5. BREADCRUMBS
   ========================================================================== */

/**
 * Output semantic breadcrumb navigation.
 *
 * @return void
 */
function rawdah_breadcrumbs() {

    if ( is_front_page() ) {
        return;
    }

    $items = array();

    /* Home link (always first). */
    $items[] = sprintf(
        '<a href="%s" class="re-breadcrumbs__link">Home</a>',
        esc_url( home_url( '/' ) )
    );

    /* Archive page for the CPT. */
    if ( is_singular( 'umrah_package' ) ) {
        $items[] = sprintf(
            '<a href="%s" class="re-breadcrumbs__link">Umrah Packages</a>',
            esc_url( get_post_type_archive_link( 'umrah_package' ) )
        );
        $items[] = '<span class="re-breadcrumbs__current">' . esc_html( get_the_title() ) . '</span>';

    } elseif ( is_post_type_archive( 'umrah_package' ) ) {
        $items[] = '<span class="re-breadcrumbs__current">Umrah Packages</span>';

    } elseif ( is_page() ) {
        /* Build ancestor chain for nested pages. */
        $ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );
        foreach ( $ancestors as $ancestor_id ) {
            $items[] = sprintf(
                '<a href="%s" class="re-breadcrumbs__link">%s</a>',
                esc_url( get_permalink( $ancestor_id ) ),
                esc_html( get_the_title( $ancestor_id ) )
            );
        }
        $items[] = '<span class="re-breadcrumbs__current">' . esc_html( get_the_title() ) . '</span>';

    } elseif ( is_singular( 'post' ) ) {
        $categories = get_the_category();
        if ( ! empty( $categories ) ) {
            $items[] = sprintf(
                '<a href="%s" class="re-breadcrumbs__link">%s</a>',
                esc_url( get_category_link( $categories[0]->term_id ) ),
                esc_html( $categories[0]->name )
            );
        }
        $items[] = '<span class="re-breadcrumbs__current">' . esc_html( get_the_title() ) . '</span>';

    } elseif ( is_category() ) {
        $items[] = '<span class="re-breadcrumbs__current">' . esc_html( single_cat_title( '', false ) ) . '</span>';

    } elseif ( is_search() ) {
        /* translators: %s: search query string */
        $items[] = '<span class="re-breadcrumbs__current">' . sprintf( esc_html__( 'Search: "%s"', 'rawdah-express' ), get_search_query() ) . '</span>';

    } elseif ( is_404() ) {
        $items[] = '<span class="re-breadcrumbs__current">Page Not Found</span>';
    }

    /* Output. */
    echo '<nav class="re-breadcrumbs" aria-label="Breadcrumb">';
    echo '<div class="re-container">';
    echo '<ol class="re-breadcrumbs__list" itemscope itemtype="https://schema.org/BreadcrumbList">';

    foreach ( $items as $index => $item ) {
        $position = $index + 1;
        echo '<li class="re-breadcrumbs__item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
        echo wp_kses_post( $item );
        echo '<meta itemprop="position" content="' . esc_attr( $position ) . '">';
        if ( $index < count( $items ) - 1 ) {
            echo '<span class="re-breadcrumbs__separator" aria-hidden="true">›</span>';
        }
        echo '</li>';
    }

    echo '</ol>';
    echo '</div>';
    echo '</nav>';
}

/* ==========================================================================
   6. SOCIAL LINKS
   ========================================================================== */

/**
 * Output social-media icon links.
 *
 * Icons are inline SVG for performance and style control.
 *
 * @param  string $class  Optional extra CSS class.
 * @return void
 */
function rawdah_social_links( $class = '' ) {

    $networks = array(
        array(
            'name' => 'Facebook',
            'url'  => 'https://facebook.com/rawdahexpress',
            'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
        ),
        array(
            'name' => 'Instagram',
            'url'  => 'https://instagram.com/rawdahexpress',
            'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>',
        ),
        array(
            'name' => 'YouTube',
            'url'  => 'https://youtube.com/@rawdahexpress',
            'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
        ),
        array(
            'name' => 'TikTok',
            'url'  => 'https://tiktok.com/@rawdahexpress',
            'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>',
        ),
    );

    $extra = $class ? ' ' . esc_attr( $class ) : '';

    echo '<div class="re-social' . $extra . '">';
    foreach ( $networks as $network ) {
        printf(
            '<a href="%s" class="re-social__link" target="_blank" rel="noopener noreferrer" aria-label="%s">%s</a>',
            esc_url( $network['url'] ),
            esc_attr( $network['name'] ),
            $network['svg']
        );
    }
    echo '</div>';
}

/* ==========================================================================
   7. WHATSAPP FLOATING BUTTON
   ========================================================================== */

/**
 * Output a floating WhatsApp chat button (bottom-right corner).
 *
 * @return void
 */
function rawdah_whatsapp_button() {

    $whatsapp_number = RAWDAH_PHONE_RAW;
    $default_message = rawurlencode( 'Assalamu Alaikum! I am interested in learning more about your Umrah packages.' );
    $url             = 'https://wa.me/' . $whatsapp_number . '?text=' . $default_message;

    ?>
    <div class="re-whatsapp" id="whatsapp-float">
        <a href="<?php echo esc_url( $url ); ?>"
           class="re-whatsapp__btn"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Chat with us on WhatsApp">
            <svg class="re-whatsapp__icon" xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="#fff">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
            <span class="re-whatsapp__tooltip">Chat with us</span>
        </a>
    </div>
    <?php
}

/* ==========================================================================
   8. CONTACT FORM AJAX HANDLER
   ========================================================================== */

add_action( 'wp_ajax_rawdah_contact_form',        'rawdah_handle_contact_form' );
add_action( 'wp_ajax_nopriv_rawdah_contact_form', 'rawdah_handle_contact_form' );

/**
 * Process the contact-form AJAX submission.
 *
 * Expected POST fields: name, email, phone, subject, message.
 *
 * @return void  Sends JSON response and dies.
 */
function rawdah_handle_contact_form() {

    /* Verify nonce. */
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'rawdah_nonce' ) ) {
        wp_send_json_error( array( 'message' => 'Security verification failed. Please refresh and try again.' ) );
    }

    /* Required fields. */
    $required = array( 'name', 'email', 'message' );
    foreach ( $required as $field ) {
        if ( empty( $_POST[ $field ] ) ) {
            wp_send_json_error( array( 'message' => 'Please fill in all required fields.' ) );
        }
    }

    /* Sanitize. */
    $name    = sanitize_text_field( wp_unslash( $_POST['name'] ) );
    $email   = sanitize_email( wp_unslash( $_POST['email'] ) );
    $phone   = isset( $_POST['phone'] )   ? sanitize_text_field( wp_unslash( $_POST['phone'] ) )   : '';
    $subject = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : 'Contact Form Submission';
    $message = sanitize_textarea_field( wp_unslash( $_POST['message'] ) );

    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => 'Please provide a valid email address.' ) );
    }

    /* Build admin email. */
    $to = RAWDAH_EMAIL;

    $email_subject = sprintf( '[Rawdah Express] %s — from %s', $subject, $name );

    $body  = "New contact-form submission:\n\n";
    $body .= "Name:    {$name}\n";
    $body .= "Email:   {$email}\n";
    $body .= "Phone:   {$phone}\n";
    $body .= "Subject: {$subject}\n\n";
    $body .= "Message:\n{$message}\n";

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        "Reply-To: {$name} <{$email}>",
    );

    $sent = wp_mail( $to, $email_subject, $body, $headers );

    if ( $sent ) {
        /* Auto-reply to visitor. */
        $auto_subject = 'Thank you for contacting Rawdah Express';
        $auto_body    = "Assalamu Alaikum {$name},\n\n";
        $auto_body   .= "Thank you for reaching out to Rawdah Express. We have received your message and will respond within 24 hours.\n\n";
        $auto_body   .= "If your inquiry is urgent, please call us directly at " . RAWDAH_PHONE . ".\n\n";
        $auto_body   .= "JazakAllahu Khairan,\nThe Rawdah Express Team\n";
        $auto_headers = array(
            'Content-Type: text/plain; charset=UTF-8',
            'From: Rawdah Express <' . RAWDAH_EMAIL . '>',
        );
        wp_mail( $email, $auto_subject, $auto_body, $auto_headers );

        wp_send_json_success( array( 'message' => 'Your message has been sent successfully! We will get back to you within 24 hours.' ) );
    }

    wp_send_json_error( array( 'message' => 'There was a problem sending your message. Please try again or call us directly.' ) );
}

/* ==========================================================================
   9. NEWSLETTER SIGNUP AJAX HANDLER
   ========================================================================== */

add_action( 'wp_ajax_rawdah_newsletter',        'rawdah_handle_newsletter' );
add_action( 'wp_ajax_nopriv_rawdah_newsletter', 'rawdah_handle_newsletter' );

/**
 * Handle newsletter email subscription.
 *
 * Stores subscriber in options table. A future integration with
 * Mailchimp / SendGrid can replace the storage mechanism.
 *
 * @return void  Sends JSON response and dies.
 */
function rawdah_handle_newsletter() {

    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'rawdah_nonce' ) ) {
        wp_send_json_error( array( 'message' => 'Security verification failed.' ) );
    }

    if ( empty( $_POST['email'] ) ) {
        wp_send_json_error( array( 'message' => 'Please enter your email address.' ) );
    }

    $email = sanitize_email( wp_unslash( $_POST['email'] ) );

    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => 'Please provide a valid email address.' ) );
    }

    /* Retrieve existing subscribers list. */
    $subscribers = get_option( 'rawdah_newsletter_subscribers', array() );

    if ( in_array( $email, $subscribers, true ) ) {
        wp_send_json_success( array( 'message' => 'You are already subscribed. JazakAllahu Khairan!' ) );
    }

    $subscribers[] = $email;
    update_option( 'rawdah_newsletter_subscribers', $subscribers );

    /* Admin notification. */
    wp_mail(
        RAWDAH_EMAIL,
        '[Rawdah Express] New Newsletter Subscriber',
        "A new subscriber has joined the newsletter:\n\nEmail: {$email}\nDate: " . current_time( 'F j, Y g:i A' ),
        array( 'Content-Type: text/plain; charset=UTF-8' )
    );

    wp_send_json_success( array( 'message' => 'Welcome aboard! You have been subscribed successfully.' ) );
}

/* ==========================================================================
   10. BODY CLASS ENHANCEMENTS
   ========================================================================== */

add_filter( 'body_class', 'rawdah_body_classes' );

/**
 * Add contextual CSS classes to the <body> element.
 *
 * @param  array $classes Existing body classes.
 * @return array Modified body classes.
 */
function rawdah_body_classes( $classes ) {

    /* Front page gets a transparent-header class. */
    if ( is_front_page() ) {
        $classes[] = 're-page--home';
        $classes[] = 're-header--transparent-mode';
    }

    /* Page templates. */
    if ( is_page_template( 'page-book-now.php' ) ) {
        $classes[] = 're-page--booking';
    }

    if ( is_page_template( 'page-contact.php' ) ) {
        $classes[] = 're-page--contact';
    }

    if ( is_page_template( 'page-about.php' ) ) {
        $classes[] = 're-page--about';
    }

    if ( is_page_template( 'page-faq.php' ) ) {
        $classes[] = 're-page--faq';
    }

    /* Package archive and single views. */
    if ( is_post_type_archive( 'umrah_package' ) ) {
        $classes[] = 're-page--packages-archive';
    }

    if ( is_singular( 'umrah_package' ) ) {
        $classes[] = 're-page--package-single';

        $status = get_post_meta( get_the_ID(), 're_package_status', true );
        if ( $status ) {
            $classes[] = 're-package-status--' . sanitize_html_class( $status );
        }

        if ( get_post_meta( get_the_ID(), 're_package_featured', true ) ) {
            $classes[] = 're-package--featured';
        }
    }

    /* Generic "has-hero" if on front page or single package. */
    if ( is_front_page() || is_singular( 'umrah_package' ) ) {
        $classes[] = 're-has-hero';
    }

    return $classes;
}

/* ==========================================================================
   11. CUSTOM WALKER — Primary Navigation
   ========================================================================== */

/**
 * Custom Walker for the primary navigation menu.
 *
 * Adds BEM-style classes and accessibility enhancements.
 */
class Rawdah_Primary_Walker extends Walker_Nav_Menu {

    /**
     * Starts the element output.
     *
     * @param string   $output Used to append additional content (passed by reference).
     * @param WP_Post  $item   Menu item data object.
     * @param int      $depth  Depth of menu item.
     * @param stdClass $args   An object of wp_nav_menu() arguments.
     * @param int      $id     Current item ID.
     */
    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {

        $classes   = array( 're-header__menu-item' );
        $classes[] = 'menu-item-' . $item->ID;

        if ( in_array( 'current-menu-item', (array) $item->classes, true ) ) {
            $classes[] = 're-header__menu-item--active';
        }

        $class_attr = ' class="' . esc_attr( implode( ' ', $classes ) ) . '"';

        $output .= '<li' . $class_attr . '>';

        $link_classes = 're-header__link';
        if ( in_array( 'current-menu-item', (array) $item->classes, true ) ) {
            $link_classes .= ' re-header__link--active';
        }

        $attributes  = ' class="' . esc_attr( $link_classes ) . '"';
        $attributes .= ' href="' . esc_url( $item->url ) . '"';

        if ( $item->target ) {
            $attributes .= ' target="' . esc_attr( $item->target ) . '"';
        }

        $output .= '<a' . $attributes . '>';
        $output .= esc_html( $item->title );
        $output .= '</a>';
    }

    /**
     * Ends the element output.
     *
     * @param string   $output Used to append additional content (passed by reference).
     * @param WP_Post  $item   Menu item data object.
     * @param int      $depth  Depth of menu item.
     * @param stdClass $args   An object of wp_nav_menu() arguments.
     */
    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        $output .= '</li>';
    }
}

/* ==========================================================================
   12. FALLBACK MENU
   ========================================================================== */

/**
 * Render a hard-coded fallback menu when no menu is assigned.
 *
 * @return void
 */
function rawdah_fallback_menu() {

    $links = array(
        array( 'url' => '/',              'label' => 'Home' ),
        array( 'url' => '/about',         'label' => 'About Us' ),
        array( 'url' => '/umrah-packages','label' => 'Packages' ),
        array( 'url' => '/reviews',       'label' => 'Reviews' ),
        array( 'url' => '/faq',           'label' => 'FAQ' ),
        array( 'url' => '/contact',       'label' => 'Contact' ),
    );

    echo '<ul class="re-header__menu" id="primary-menu">';
    foreach ( $links as $link ) {
        $active = '';
        if ( trailingslashit( wp_parse_url( $link['url'], PHP_URL_PATH ) ) === trailingslashit( wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) ) ) {
            $active = ' re-header__menu-item--active';
        }
        printf(
            '<li class="re-header__menu-item%s"><a href="%s" class="re-header__link">%s</a></li>',
            esc_attr( $active ),
            esc_url( home_url( $link['url'] ) ),
            esc_html( $link['label'] )
        );
    }
    echo '</ul>';
}

/* ==========================================================================
   13. MISCELLANEOUS
   ========================================================================== */

/**
 * Modify the excerpt length.
 *
 * @param  int $length Default excerpt length.
 * @return int
 */
add_filter( 'excerpt_length', function ( $length ) {
    return 25;
}, 999 );

/**
 * Custom excerpt "read more" string.
 *
 * @param  string $more Default more string.
 * @return string
 */
add_filter( 'excerpt_more', function ( $more ) {
    return '&hellip;';
} );

/**
 * Remove WordPress version from head for security.
 */
remove_action( 'wp_head', 'wp_generator' );

/**
 * Disable XML-RPC for security.
 */
add_filter( 'xmlrpc_enabled', '__return_false' );

/**
 * Add defer attribute to theme scripts for performance.
 *
 * @param  string $tag    The <script> tag.
 * @param  string $handle The registered handle.
 * @return string Modified tag.
 */
add_filter( 'script_loader_tag', 'rawdah_defer_scripts', 10, 2 );
function rawdah_defer_scripts( $tag, $handle ) {
    $defer_handles = array( 'rawdah-main', 'rawdah-booking' );
    if ( in_array( $handle, $defer_handles, true ) ) {
        return str_replace( ' src', ' defer src', $tag );
    }
    return $tag;
}

/**
 * Register widget areas.
 *
 * @return void
 */
add_action( 'widgets_init', 'rawdah_widgets_init' );
function rawdah_widgets_init() {

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Widget Area', 'rawdah-express' ),
        'id'            => 'footer-widgets',
        'description'   => esc_html__( 'Widgets displayed in the footer area.', 'rawdah-express' ),
        'before_widget' => '<div id="%1$s" class="re-footer__widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="re-footer__widget-title">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Sidebar', 'rawdah-express' ),
        'id'            => 'sidebar-1',
        'description'   => esc_html__( 'Default sidebar.', 'rawdah-express' ),
        'before_widget' => '<div id="%1$s" class="re-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="re-widget__title">',
        'after_title'   => '</h3>',
    ) );
}

/**
 * Flush rewrite rules on theme activation.
 *
 * @return void
 */

