<?php
// Mock WP functions
function add_action() {}
function remove_action() {}
function add_filter() {}
function add_theme_support() {}
function add_shortcode() {}
function register_nav_menus() {}
function get_template_directory() { return __DIR__ . '/rawdah-express-theme'; }
function get_template_directory_uri() { return 'http://localhost/wp-content/themes/rawdah-express-theme'; }
function wp_enqueue_style() {}
function wp_enqueue_script() {}
function add_image_size() {}
function get_option() { return false; }
function update_option() {}
function flush_rewrite_rules() {}
function get_page_by_title() { return null; }
function wp_insert_post() { return 1; }
function update_post_meta() {}
function wp_get_nav_menu_object() { return false; }
function wp_create_nav_menu() { return 1; }
function wp_update_nav_menu_item() {}
function get_theme_mod() { return false; }
function set_theme_mod() {}
function wp_verify_nonce() { return true; }
function sanitize_text_field($v) { return $v; }
function wp_unslash($v) { return $v; }
function wp_send_json_error() { die(); }
function wp_send_json_success() { die(); }
function sanitize_key($v) { return $v; }
function sanitize_email($v) { return $v; }
function sanitize_textarea_field($v) { return $v; }
function is_email() { return true; }
function wp_mail() { return true; }
function current_time() { return '2026-06-21'; }
function absint($v) { return (int)$v; }
function get_the_ID() { return 1; }
function get_post_meta() { return ''; }
function wp_create_nonce() { return 'nonce'; }
function admin_url() { return ''; }
function esc_html($v) { return $v; }
function esc_attr($v) { return $v; }
function esc_url($v) { return $v; }

function home_url() { return ''; }
function get_post_thumbnail_id() { return 1; }
function wp_get_attachment_image_src() { return array('url'); }
function is_active_sidebar() { return true; }
function dynamic_sidebar() {}
function get_custom_logo() { return ''; }
function has_nav_menu() { return true; }
function wp_nav_menu() {}
function wp_get_theme() { 
    $t = new stdClass(); 
    $t->get = function() { return '1.0'; }; 
    return $t; 
}
function register_sidebar() {}
function is_front_page() { return true; }
function have_posts() { return false; }
function the_post() {}
function the_title() {}
function the_content() {}
function get_footer() {}
function get_header() {}
function _x($a) { return $a; }
function __($a) { return $a; }
function register_post_type() {}
function flush_rewrite_rules_hard() {}

class Walker_Nav_Menu {}

// Constants
define( 'ABSPATH', __DIR__ . '/' );
define( 'OBJECT', 'OBJECT' );

$wpdb = new stdClass();
$wpdb->prefix = 'wp_';
$wpdb->get_charset_collate = function() { return ''; };
$wpdb->prepare = function() { return ''; };
$wpdb->get_var = function() { return null; };
$wpdb->insert = function() { return true; };
$wpdb->update = function() { return true; };
$wpdb->get_results = function() { return array(); };

function dbDelta() {}

try {
    require_once __DIR__ . '/rawdah-express-theme/functions.php';
    echo "Functions.php loaded successfully.\n";

    // Simulate activation
    require_once __DIR__ . '/rawdah-express-theme/inc/auto-deploy.php';
    rawdah_auto_deploy_site();
    echo "Auto deploy ran successfully.\n";

} catch (Throwable $e) {
    echo "FATAL ERROR: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine() . "\n";
}
