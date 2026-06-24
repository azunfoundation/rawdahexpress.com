<?php
/**
 * Rawdah Express — Admin Dashboard Enhancements
 * @package Rawdah_Express
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* Dashboard Widget */
add_action( 'wp_dashboard_setup', function() {
    wp_add_dashboard_widget( 're_overview', '🕌 Rawdah Express Overview', 'rawdah_dashboard_widget' );
});

function rawdah_dashboard_widget() {
    global $wpdb;
    $table = $wpdb->prefix . 're_bookings';
    $table_exists = $wpdb->get_var("SHOW TABLES LIKE '{$table}'") === $table;

    $total     = $table_exists ? (int) $wpdb->get_var("SELECT COUNT(*) FROM {$table}") : 0;
    $pending   = $table_exists ? (int) $wpdb->get_var("SELECT COUNT(*) FROM {$table} WHERE booking_status='pending'") : 0;
    $confirmed = $table_exists ? (int) $wpdb->get_var("SELECT COUNT(*) FROM {$table} WHERE booking_status='confirmed'") : 0;
    $revenue   = $table_exists ? (float) $wpdb->get_var("SELECT SUM(total_price) FROM {$table} WHERE booking_status='confirmed'") : 0;
    $packages  = wp_count_posts('umrah_package')->publish ?? 0;
    $recent    = $table_exists ? $wpdb->get_results("SELECT * FROM {$table} ORDER BY created_at DESC LIMIT 5") : array();
    ?>
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:0.75rem;margin-bottom:1.25rem;">
        <?php
        $stats = array(
            array('Total Bookings', $total, '#0A6847'),
            array('Pending', $pending, '#f39c12'),
            array('Confirmed', $confirmed, '#27ae60'),
            array('Revenue', '$'.number_format($revenue), '#C5A572'),
        );
        foreach($stats as list($label,$val,$color)):?>
        <div style="background:<?php echo esc_attr($color);?>;color:white;padding:0.75rem;border-radius:8px;text-align:center;">
            <div style="font-size:1.6rem;font-weight:700;line-height:1;"><?php echo esc_html($val);?></div>
            <div style="font-size:0.75rem;opacity:.85;text-transform:uppercase;letter-spacing:1px;margin-top:2px;"><?php echo esc_html($label);?></div>
        </div>
        <?php endforeach;?>
    </div>
    <?php if($recent):?>
    <h4 style="margin:0 0 .5rem;font-size:.85rem;color:#444;text-transform:uppercase;letter-spacing:1px;">Recent Bookings</h4>
    <table style="width:100%;font-size:.82rem;border-collapse:collapse;">
        <thead><tr style="border-bottom:1px solid #eee;">
            <th style="text-align:left;padding:.3rem 0;color:#666;">ID</th>
            <th style="text-align:left;padding:.3rem 0;color:#666;">Name</th>
            <th style="text-align:left;padding:.3rem 0;color:#666;">Package</th>
            <th style="text-align:right;padding:.3rem 0;color:#666;">Status</th>
        </tr></thead>
        <tbody>
        <?php foreach($recent as $b):
            $c=array('pending'=>'#f39c12','confirmed'=>'#27ae60','cancelled'=>'#e74c3c')[$b->booking_status]??'#888';?>
            <tr style="border-bottom:1px solid #f5f5f5;">
                <td style="padding:.35rem 0;font-family:monospace;color:#0A6847;"><?php echo esc_html($b->booking_id);?></td>
                <td style="padding:.35rem 0;"><?php echo esc_html($b->full_name);?></td>
                <td style="padding:.35rem 0;color:#666;"><?php echo esc_html(wp_trim_words($b->package_name,3));?></td>
                <td style="padding:.35rem 0;text-align:right;">
                    <span style="background:<?php echo esc_attr($c);?>;color:white;padding:1px 8px;border-radius:10px;font-size:.72rem;"><?php echo esc_html($b->booking_status);?></span>
                </td>
            </tr>
        <?php endforeach;?>
        </tbody>
    </table>
    <?php else:?>
    <p style="color:#888;font-size:.85rem;">No bookings yet. Packages will appear here once travelers start booking.</p>
    <?php endif;?>
    <div style="margin-top:1rem;display:flex;gap:.5rem;flex-wrap:wrap;">
        <a href="<?php echo esc_url(admin_url('post-new.php?post_type=umrah_package'));?>" class="button button-primary" style="font-size:.8rem;">+ Add Package</a>
        <a href="<?php echo esc_url(admin_url('edit.php?post_type=umrah_package&page=re-bookings'));?>" class="button" style="font-size:.8rem;">View All Bookings</a>
        <a href="<?php echo esc_url(admin_url('edit.php?post_type=umrah_package'));?>" class="button" style="font-size:.8rem;">Manage Packages (<?php echo absint($packages);?>)</a>
    </div>
    <?php
}

/* Admin notices for pending bookings */
add_action('admin_notices', function() {
    global $wpdb;
    $table = $wpdb->prefix . 're_bookings';
    if($wpdb->get_var("SHOW TABLES LIKE '{$table}'") !== $table) return;
    $pending = (int)$wpdb->get_var("SELECT COUNT(*) FROM {$table} WHERE booking_status='pending'");
    if($pending > 0 && current_user_can('manage_options')):?>
    <div class="notice notice-warning" style="border-left-color:#C5A572;">
        <p>
            <strong>🕌 Rawdah Express:</strong>
            You have <strong><?php echo absint($pending);?></strong> pending booking<?php echo $pending>1?'s':'';?> awaiting review.
            <a href="<?php echo esc_url(admin_url('edit.php?post_type=umrah_package&page=re-bookings&status=pending'));?>">View Bookings →</a>
        </p>
    </div>
    <?php endif;
});

/* Custom admin footer */
add_filter('admin_footer_text', function($text) {
    if(get_post_type() === 'umrah_package' || (isset($_GET['page']) && strpos($_GET['page'],'re-')!==false)) {
        return '<span>Rawdah Express Admin — <a href="https://rawdahexpress.com" target="_blank">rawdahexpress.com</a></span>';
    }
    return $text;
});

/* Admin CSS for meta boxes */
add_action('admin_head', function() {
    $screen = get_current_screen();
    if(!$screen || $screen->post_type !== 'umrah_package') return;
    ?>
    <style>
    #re-package-status .inside{padding:12px 16px;}
    #re-pricing .inside, #re-hotels .inside, #re-inclusions .inside, #re-exclusions .inside,
    #re-itinerary .inside, #re-transportation .inside, #re-visa .inside, #re-package-details .inside{padding:12px 16px;}
    .re-mb-label{font-weight:600;font-size:.85rem;color:#333;display:block;margin-bottom:4px;}
    #poststuff #post-body-content .postbox .hndle{background:linear-gradient(135deg,#064D34,#0A6847);color:white;border-radius:4px 4px 0 0;}
    #poststuff #post-body-content .postbox .hndle span{color:white;}
    </style>
    <?php
});
