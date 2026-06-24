<?php
/**
 * Rawdah Express — Elementor Pro Header Integration
 *
 * Creates and manages the Elementor Pro Theme Builder header template.
 *
 * @package Rawdah_Express
 */

defined( 'ABSPATH' ) || exit;

/* ==========================================================================
   1. ELEMENTOR THEME SUPPORT
   ========================================================================== */

add_action( 'elementor/theme/register_locations', 'rawdah_register_elementor_locations' );
function rawdah_register_elementor_locations( $elementor_theme_manager ) {
    $elementor_theme_manager->register_all_core_location();
}

/* ==========================================================================
   2. AUTO-CREATE ELEMENTOR HEADER TEMPLATE
   ========================================================================== */

add_action( 'init', 'rawdah_maybe_create_elementor_header', 20 );
function rawdah_maybe_create_elementor_header() {
    if ( ! class_exists( '\ElementorPro\Plugin' ) ) return;
    if ( get_option( 'rawdah_elementor_header_id' ) ) return;
    rawdah_create_elementor_header_template();
}

function rawdah_create_elementor_header_template() {
    $home_url  = home_url( '/' );
    $phone     = RAWDAH_PHONE;
    $phone_raw = RAWDAH_PHONE_RAW;
    $email     = RAWDAH_EMAIL;
    $book_url  = home_url( '/book-now' );

    // TOP BAR SECTION
    $topbar = array(
        'id'       => 're-topbar',
        'elType'   => 'section',
        'settings' => array(
            'background_background' => 'classic',
            'background_color'      => '#0A1A0F',
            'padding'               => array( 'top' => '7', 'right' => '40', 'bottom' => '7', 'left' => '40', 'unit' => 'px', 'isLinked' => false ),
        ),
        'elements' => array(
            array(
                'id'       => 're-topbar-col',
                'elType'   => 'column',
                'settings' => array( '_column_size' => 100, 'content_position' => 'middle' ),
                'elements' => array(
                    array(
                        'id'       => 're-topbar-row',
                        'elType'   => 'section',
                        'isInner'  => true,
                        'settings' => array( 'content_position' => 'middle', 'gap' => 'no' ),
                        'elements' => array(
                            array(
                                'id'       => 're-topbar-left',
                                'elType'   => 'column',
                                'settings' => array( '_column_size' => 50 ),
                                'elements' => array(
                                    array(
                                        'id'         => 're-topbar-contact',
                                        'elType'     => 'widget',
                                        'widgetType' => 'html',
                                        'settings'   => array(
                                            'html' => sprintf(
                                                '<div class="re-topbar-contact"><a href="tel:%s" class="re-topbar-link"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>%s</a><span class="re-topbar-divider">|</span><a href="mailto:%s" class="re-topbar-link"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>%s</a></div>',
                                                esc_attr( $phone_raw ), esc_html( $phone ),
                                                esc_attr( $email ), esc_html( $email )
                                            ),
                                        ),
                                    ),
                                ),
                            ),
                            array(
                                'id'       => 're-topbar-right',
                                'elType'   => 'column',
                                'settings' => array( '_column_size' => 50, 'align' => 'right' ),
                                'elements' => array(
                                    array(
                                        'id'         => 're-topbar-social',
                                        'elType'     => 'widget',
                                        'widgetType' => 'html',
                                        'settings'   => array(
                                            'html' => '<div class="re-topbar-social"><a href="https://facebook.com/rawdahexpress" target="_blank" rel="noopener noreferrer" class="re-topbar-social__link" aria-label="Facebook"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a><a href="https://instagram.com/rawdahexpress" target="_blank" rel="noopener noreferrer" class="re-topbar-social__link" aria-label="Instagram"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg></a><a href="https://youtube.com/@rawdahexpress" target="_blank" rel="noopener noreferrer" class="re-topbar-social__link" aria-label="YouTube"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg></a><a href="https://tiktok.com/@rawdahexpress" target="_blank" rel="noopener noreferrer" class="re-topbar-social__link" aria-label="TikTok"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg></a></div>',
                                        ),
                                    ),
                                ),
                            ),
                        ),
                    ),
                ),
            ),
        ),
    );

    // NAV SECTION
    $nav = array(
        'id'       => 're-nav',
        'elType'   => 'section',
        'settings' => array(
            'background_background' => 'classic',
            'background_color'      => '#0D1F14',
            'padding'               => array( 'top' => '0', 'right' => '40', 'bottom' => '0', 'left' => '40', 'unit' => 'px', 'isLinked' => false ),
            'custom_css'            => '.elementor-section-wrap{display:flex;align-items:center;}',
            'border_bottom_width'   => array( 'top' => '0', 'right' => '0', 'bottom' => '1', 'left' => '0', 'unit' => 'px', 'isLinked' => false ),
            'border_color'          => 'rgba(197,165,114,0.15)',
        ),
        'elements' => array(
            array(
                'id'       => 're-nav-col',
                'elType'   => 'column',
                'settings' => array( '_column_size' => 100, 'content_position' => 'middle' ),
                'elements' => array(
                    array(
                        'id'       => 're-nav-row',
                        'elType'   => 'section',
                        'isInner'  => true,
                        'settings' => array( 'content_position' => 'middle', 'gap' => 'no' ),
                        'elements' => array(
                            // Logo
                            array(
                                'id'       => 're-logo-col',
                                'elType'   => 'column',
                                'settings' => array( '_column_size' => 20, 'content_position' => 'middle' ),
                                'elements' => array(
                                    array(
                                        'id'         => 're-site-logo',
                                        'elType'     => 'widget',
                                        'widgetType' => 'site-logo',
                                        'settings'   => array(
                                            'width'              => array( 'size' => 150, 'unit' => 'px' ),
                                            'link_to'            => 'home',
                                            'custom_css_classes' => 're-header-logo',
                                        ),
                                    ),
                                ),
                            ),
                            // Nav menu
                            array(
                                'id'       => 're-menu-col',
                                'elType'   => 'column',
                                'settings' => array( '_column_size' => 55, 'content_position' => 'middle', 'align' => 'center' ),
                                'elements' => array(
                                    array(
                                        'id'         => 're-primary-nav',
                                        'elType'     => 'widget',
                                        'widgetType' => 'nav-menu',
                                        'settings'   => array(
                                            'menu'                       => 'primary',
                                            'layout'                     => 'horizontal',
                                            'align_items'                => 'center',
                                            'indicator'                  => 'none',
                                            'heading_typography_typography'  => 'custom',
                                            'heading_typography_font_family' => 'Inter',
                                            'heading_typography_font_size'   => array( 'size' => 13, 'unit' => 'px' ),
                                            'heading_typography_font_weight' => '500',
                                            'heading_typography_letter_spacing' => array( 'size' => 0.8, 'unit' => 'px' ),
                                            'heading_typography_text_transform' => 'uppercase',
                                            'color_menu_item'            => 'rgba(240,235,225,0.85)',
                                            'color_menu_item_hover'      => '#C5A572',
                                            'color_menu_item_active'     => '#C5A572',
                                            'mobile_menu_responsive_breakpoint' => 'tablet',
                                            'toggle_align'               => 'right',
                                            'custom_css_classes'         => 're-primary-nav',
                                        ),
                                    ),
                                ),
                            ),
                            // Actions (phone + CTA)
                            array(
                                'id'       => 're-actions-col',
                                'elType'   => 'column',
                                'settings' => array( '_column_size' => 25, 'content_position' => 'middle', 'align' => 'right' ),
                                'elements' => array(
                                    array(
                                        'id'       => 're-actions-row',
                                        'elType'   => 'section',
                                        'isInner'  => true,
                                        'settings' => array( 'content_position' => 'middle', 'gap' => 'no', 'align' => 'right' ),
                                        'elements' => array(
                                            array(
                                                'id'       => 're-phone-col',
                                                'elType'   => 'column',
                                                'settings' => array( '_column_size' => 50 ),
                                                'elements' => array(
                                                    array(
                                                        'id'         => 're-phone-widget',
                                                        'elType'     => 'widget',
                                                        'widgetType' => 'html',
                                                        'settings'   => array(
                                                            'html' => sprintf(
                                                                '<a href="tel:%s" class="re-nav-phone"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg><span>%s</span></a>',
                                                                esc_attr( $phone_raw ), esc_html( $phone )
                                                            ),
                                                        ),
                                                    ),
                                                ),
                                            ),
                                            array(
                                                'id'       => 're-cta-col',
                                                'elType'   => 'column',
                                                'settings' => array( '_column_size' => 50 ),
                                                'elements' => array(
                                                    array(
                                                        'id'         => 're-cta-button',
                                                        'elType'     => 'widget',
                                                        'widgetType' => 'button',
                                                        'settings'   => array(
                                                            'text'                        => 'Book Now',
                                                            'link'                        => array( 'url' => $book_url ),
                                                            'align'                       => 'right',
                                                            'typography_typography'       => 'custom',
                                                            'typography_font_family'      => 'Inter',
                                                            'typography_font_size'        => array( 'size' => 12, 'unit' => 'px' ),
                                                            'typography_font_weight'      => '700',
                                                            'typography_text_transform'   => 'uppercase',
                                                            'typography_letter_spacing'   => array( 'size' => 1, 'unit' => 'px' ),
                                                            'button_text_color'           => '#0D1F14',
                                                            'background_color'            => '#C5A572',
                                                            'button_hover_background_color' => '#B8935A',
                                                            'border_radius'               => array( 'top' => '4', 'right' => '4', 'bottom' => '4', 'left' => '4', 'unit' => 'px', 'isLinked' => true ),
                                                            'text_padding'                => array( 'top' => '12', 'right' => '22', 'bottom' => '12', 'left' => '22', 'unit' => 'px', 'isLinked' => false ),
                                                            'custom_css_classes'          => 're-cta-btn',
                                                        ),
                                                    ),
                                                ),
                                            ),
                                        ),
                                    ),
                                ),
                            ),
                        ),
                    ),
                ),
            ),
        ),
    );

    $elementor_data = array( $topbar, $nav );

    $post_id = wp_insert_post( array(
        'post_title'   => 'Rawdah Express — Premium Header',
        'post_status'  => 'publish',
        'post_type'    => 'elementor_library',
        'post_author'  => 1,
        'meta_input'   => array(
            '_elementor_edit_mode'      => 'builder',
            '_elementor_template_type' => 'header',
            '_elementor_data'           => wp_json_encode( $elementor_data ),
            '_elementor_version'        => '3.21.0',
            '_wp_page_template'         => 'elementor_header_footer',
        ),
    ) );

    if ( ! $post_id || is_wp_error( $post_id ) ) return;

    // Register display conditions via ElementorPro conditions manager
    if ( class_exists( '\ElementorPro\Modules\ThemeBuilder\Module' ) ) {
        try {
            $module = \ElementorPro\Plugin::instance()->modules_manager->get_modules( 'theme-builder' );
            if ( $module && method_exists( $module, 'get_conditions_manager' ) ) {
                $conditions_manager = $module->get_conditions_manager();
                $conditions_manager->save_conditions( $post_id, array(
                    array( 'type' => 'include', 'name' => 'general', 'sub_name' => '', 'sub_id' => '' ),
                ) );
            }
        } catch ( \Exception $e ) {
            // Silently fail — conditions can be set manually in dashboard
        }
    }

    update_option( 'rawdah_elementor_header_id', $post_id );
}

/* ==========================================================================
   3. INJECT PREMIUM HEADER CSS
   ========================================================================== */

add_action( 'wp_head', 'rawdah_elementor_header_inline_css', 5 );
function rawdah_elementor_header_inline_css() {
    if ( ! class_exists( '\ElementorPro\Plugin' ) ) return;
    ?>
<style id="rawdah-elementor-header-css">
/* === ELEMENTOR HEADER WRAPPER === */
.elementor-location-header {
    position: sticky !important;
    top: 0 !important;
    z-index: 9999 !important;
    width: 100% !important;
    transition: box-shadow 0.3s ease;
}
.elementor-location-header.re-sticky {
    box-shadow: 0 4px 30px rgba(0,0,0,0.40) !important;
}

/* === TOP BAR === */
.re-topbar-contact {
    display: flex;
    align-items: center;
    gap: 14px;
}
.re-topbar-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: rgba(240,235,225,0.70);
    font-family: 'Inter', sans-serif;
    font-size: 11.5px;
    font-weight: 400;
    text-decoration: none;
    letter-spacing: 0.3px;
    transition: color 0.2s ease;
}
.re-topbar-link:hover { color: #C5A572; }
.re-topbar-divider { color: rgba(197,165,114,0.3); font-size: 11px; }

/* === TOP BAR SOCIAL === */
.re-topbar-social {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
}
.re-topbar-social__link {
    color: rgba(240,235,225,0.45);
    display: inline-flex;
    align-items: center;
    transition: color 0.2s ease, transform 0.2s ease;
}
.re-topbar-social__link:hover { color: #C5A572; transform: translateY(-1px); }

/* === SITE LOGO === */
.re-header-logo { display: block; }
.re-header-logo img {
    max-height: 56px !important;
    width: auto !important;
    filter: brightness(0) invert(1) !important;
    transition: opacity 0.2s ease, filter 0.3s ease;
}
.re-header-logo img:hover { opacity: 0.80 !important; }

/* === PRIMARY NAV === */
.re-primary-nav .elementor-nav-menu > li > a {
    color: rgba(240,235,225,0.82) !important;
    font-family: 'Inter', sans-serif !important;
    font-size: 12.5px !important;
    font-weight: 500 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.9px !important;
    padding: 24px 15px !important;
    position: relative;
    transition: color 0.25s ease !important;
}
.re-primary-nav .elementor-nav-menu > li > a::after {
    content: '';
    position: absolute;
    bottom: 0; left: 50%;
    transform: translateX(-50%) scaleX(0);
    width: 75%; height: 2px;
    background: #C5A572;
    border-radius: 2px;
    transition: transform 0.3s cubic-bezier(.4,0,.2,1);
}
.re-primary-nav .elementor-nav-menu > li > a:hover,
.re-primary-nav .elementor-nav-menu > li.current-menu-item > a,
.re-primary-nav .elementor-nav-menu > li.current-menu-ancestor > a {
    color: #C5A572 !important;
}
.re-primary-nav .elementor-nav-menu > li > a:hover::after,
.re-primary-nav .elementor-nav-menu > li.current-menu-item > a::after {
    transform: translateX(-50%) scaleX(1);
}

/* === NAV PHONE === */
.re-nav-phone {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: rgba(240,235,225,0.65);
    font-family: 'Inter', sans-serif;
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    letter-spacing: 0.3px;
    white-space: nowrap;
    transition: color 0.2s ease;
}
.re-nav-phone svg { flex-shrink: 0; }
.re-nav-phone:hover { color: #C5A572; }

/* === BOOK NOW CTA === */
.re-cta-btn .elementor-button {
    background: linear-gradient(135deg, #C5A572 0%, #B8935A 100%) !important;
    color: #0D1F14 !important;
    font-family: 'Inter', sans-serif !important;
    font-size: 11.5px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 1.1px !important;
    padding: 12px 22px !important;
    border-radius: 4px !important;
    border: none !important;
    box-shadow: 0 4px 14px rgba(197,165,114,0.28) !important;
    transition: all 0.3s ease !important;
    white-space: nowrap;
}
.re-cta-btn .elementor-button:hover {
    background: linear-gradient(135deg, #D4B882 0%, #C5A572 100%) !important;
    box-shadow: 0 6px 22px rgba(197,165,114,0.45) !important;
    transform: translateY(-2px) !important;
    color: #0D1F14 !important;
}

/* === MOBILE MENU TOGGLE === */
.elementor-menu-toggle {
    color: #F0EBE1 !important;
    padding: 20px 0 !important;
}
.elementor-menu-toggle i { font-size: 22px !important; }

/* === MOBILE NAV OVERLAY === */
.elementor-nav-menu--dropdown {
    background: #0D1F14 !important;
    border-top: 2px solid #C5A572 !important;
    box-shadow: 0 8px 30px rgba(0,0,0,0.5) !important;
}
.elementor-nav-menu--dropdown a {
    color: rgba(240,235,225,0.85) !important;
    font-family: 'Inter', sans-serif !important;
    font-size: 13px !important;
    font-weight: 500 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.8px !important;
    border-bottom: 1px solid rgba(197,165,114,0.10) !important;
    padding: 14px 24px !important;
    transition: background 0.2s ease, color 0.2s ease !important;
}
.elementor-nav-menu--dropdown a:hover {
    background: rgba(197,165,114,0.08) !important;
    color: #C5A572 !important;
}

/* === RESPONSIVE === */
@media (max-width: 767px) {
    .re-topbar-contact,
    .re-topbar-social { display: none !important; }
    .re-nav-phone { display: none !important; }
    /* Keep logo visible */
    .re-header-logo img { max-height: 44px !important; }
}
@media (min-width: 768px) and (max-width: 1024px) {
    .re-nav-phone span { display: none !important; }
    .re-primary-nav .elementor-nav-menu > li > a { padding: 22px 10px !important; font-size: 11.5px !important; }
}
</style>
    <?php
}

/* ==========================================================================
   4. STICKY SCROLL JS
   ========================================================================== */

add_action( 'wp_footer', 'rawdah_elementor_sticky_js' );
function rawdah_elementor_sticky_js() {
    if ( ! class_exists( '\ElementorPro\Plugin' ) ) return;
    ?>
<script>
(function(){
    var h = document.querySelector('.elementor-location-header');
    if(!h) return;
    function tick(){ h.classList.toggle('re-sticky', window.scrollY > 8); }
    window.addEventListener('scroll', tick, {passive:true});
    tick();
})();
</script>
    <?php
}

/* ==========================================================================
   5. ADMIN HELPER
   ========================================================================== */

add_action( 'admin_notices', 'rawdah_elementor_header_admin_notice' );
function rawdah_elementor_header_admin_notice() {
    $id = get_option( 'rawdah_elementor_header_id' );
    if ( $id ) {
        $edit = admin_url( 'post.php?post=' . intval( $id ) . '&action=elementor' );
        echo '<div class="notice notice-success is-dismissible"><p>';
        printf(
            __( '<strong>Rawdah Express:</strong> Elementor header template is active (ID #%d). <a href="%s" target="_blank">Edit in Elementor</a>.', 'rawdah-express' ),
            intval( $id ),
            esc_url( $edit )
        );
        echo '</p></div>';
    } elseif ( ! class_exists( '\ElementorPro\Plugin' ) ) {
        echo '<div class="notice notice-warning"><p><strong>Rawdah Express:</strong> Elementor Pro plugin is not active. Please activate it to use the Elementor header.</p></div>';
    }
}

/* ==========================================================================
   6. RESET OPTION — allow re-creating header via URL param
   ========================================================================== */

add_action( 'init', 'rawdah_maybe_reset_elementor_header' );
function rawdah_maybe_reset_elementor_header() {
    if ( is_admin() && current_user_can( 'manage_options' ) && isset( $_GET['re_reset_header'] ) && $_GET['re_reset_header'] === '1' ) {
        $old_id = get_option( 'rawdah_elementor_header_id' );
        if ( $old_id ) {
            wp_delete_post( intval( $old_id ), true );
        }
        delete_option( 'rawdah_elementor_header_id' );
        wp_safe_redirect( admin_url( '?re_header_reset=1' ) );
        exit;
    }
}
