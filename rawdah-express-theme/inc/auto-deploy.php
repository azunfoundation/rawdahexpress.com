<?php
/**
 * Rawdah Express — Auto-Deployment Helper
 * Runs ONCE upon theme activation to build the site structure automatically.
 * Self-destructs after successful execution.
 */

add_action('after_switch_theme', 'rawdah_auto_deploy_site');

function rawdah_auto_deploy_site() {
    // 1. Set Permalinks
    update_option('permalink_structure', '/%postname%/');
    flush_rewrite_rules();

    // 2. Create Pages
    $pages = array(
        'Home' => array('template' => 'front-page.php', 'content' => ''),
        'About Us' => array('template' => 'page-about.php', 'content' => ''),
        'Contact' => array('template' => 'page-contact.php', 'content' => ''),
        'FAQ' => array('template' => 'page-faq.php', 'content' => ''),
        'Reviews' => array('template' => 'page-reviews.php', 'content' => ''),
        'Book Now' => array('template' => 'page-book-now.php', 'content' => ''),
        'Terms & Conditions' => array('template' => 'page-terms.php', 'content' => ''),
        'Privacy Policy' => array('template' => 'page-privacy-policy.php', 'content' => ''),
    );

    $page_ids = array();
    foreach ($pages as $title => $data) {
        $page = get_page_by_title($title);
        if (!$page) {
            $page_id = wp_insert_post(array(
                'post_title'   => $title,
                'post_type'    => 'page',
                'post_status'  => 'publish',
                'post_content' => $data['content']
            ));
        } else {
            $page_id = $page->ID;
        }
        $page_ids[$title] = $page_id;
        if ($data['template']) {
            update_post_meta($page_id, '_wp_page_template', $data['template']);
        }
    }

    // 3. Set Homepage
    if (isset($page_ids['Home'])) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $page_ids['Home']);
    }

    // 4. Create Menus
    $menu_name = 'Primary Menu';
    $menu_exists = wp_get_nav_menu_object($menu_name);
    if (!$menu_exists) {
        $menu_id = wp_create_nav_menu($menu_name);
        
        $menu_items = array('Home', 'About Us', 'Reviews', 'FAQ', 'Contact');
        foreach ($menu_items as $item) {
            if (isset($page_ids[$item])) {
                wp_update_nav_menu_item($menu_id, 0, array(
                    'menu-item-title'     => $item,
                    'menu-item-object-id' => $page_ids[$item],
                    'menu-item-object'    => 'page',
                    'menu-item-status'    => 'publish',
                    'menu-item-type'      => 'post_type'
                ));
            }
        }
        
        // Add packages archive to menu
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title'  => 'Packages',
            'menu-item-url'    => home_url('/umrah-packages/'),
            'menu-item-status' => 'publish',
            'menu-item-type'   => 'custom'
        ));

        // Assign to theme location
        $locations = get_theme_mod('nav_menu_locations');
        if (!is_array($locations)) {
            $locations = array();
        }
        $locations['primary'] = $menu_id;
        set_theme_mod('nav_menu_locations', $locations);
    }

    // 5. Create a Sample Package
    if (!get_page_by_title('Thanksgiving 2026 Umrah Experience', OBJECT, 'umrah_package')) {
        $pkg_id = wp_insert_post(array(
            'post_title'   => 'Thanksgiving 2026 Umrah Experience',
            'post_type'    => 'umrah_package',
            'post_status'  => 'publish',
            'post_content' => 'Join us for an unforgettable spiritual journey during the Thanksgiving holiday.'
        ));
        
        // Add Meta
        update_post_meta($pkg_id, 're_package_subtitle', '10 Days of Spiritual Renewal');
        update_post_meta($pkg_id, 're_package_start_date', '2026-11-20');
        update_post_meta($pkg_id, 're_package_end_date', '2026-11-30');
        update_post_meta($pkg_id, 're_package_duration', '10 Days / 9 Nights');
        update_post_meta($pkg_id, 're_package_group_size', 'Limited to 25 Travelers');
        
        update_post_meta($pkg_id, 're_price_quad', 2799);
        update_post_meta($pkg_id, 're_price_triple', 2999);
        update_post_meta($pkg_id, 're_price_double', 3299);
        update_post_meta($pkg_id, 're_deposit_amount', 500);
        update_post_meta($pkg_id, 're_package_status', 'open');
        update_post_meta($pkg_id, 're_package_featured', '1');
        
        update_post_meta($pkg_id, 're_hotel_makkah_name', 'Swissôtel Makkah');
        update_post_meta($pkg_id, 're_hotel_makkah_stars', 5);
        update_post_meta($pkg_id, 're_hotel_makkah_distance', 'Clock Tower - Steps from Haram');
        update_post_meta($pkg_id, 're_hotel_makkah_nights', 5);
        
        update_post_meta($pkg_id, 're_hotel_madinah_name', 'Pullman Zamzam Madinah');
        update_post_meta($pkg_id, 're_hotel_madinah_stars', 5);
        update_post_meta($pkg_id, 're_hotel_madinah_distance', 'Direct view of Masjid an-Nabawi');
        update_post_meta($pkg_id, 're_hotel_madinah_nights', 4);
    }

    // Generate Booking Tables
    require_once get_template_directory() . '/inc/booking-system.php';
    rawdah_create_bookings_table();

    // Optionally Self Destruct the deploy file or just comment it out.
    // For safety, we'll leave it as it only runs on switch_theme.
}
