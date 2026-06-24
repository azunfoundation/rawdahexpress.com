<?php
/**
 * Rawdah Express — Booking System
 *
 * Handles: database creation, AJAX booking submission,
 * email notifications, admin booking management page.
 *
 * @package Rawdah_Express
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* ========================================
   DATABASE TABLE CREATION
   ======================================== */

/**
 * Create the bookings table on theme activation.
 */
function rawdah_create_bookings_table() {
    global $wpdb;
    $table_name      = $wpdb->prefix . 're_bookings';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS {$table_name} (
        id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        booking_id varchar(20) NOT NULL,
        package_id bigint(20) UNSIGNED NOT NULL DEFAULT 0,
        package_name varchar(255) NOT NULL DEFAULT '',
        room_type varchar(20) NOT NULL DEFAULT '',
        price_per_person decimal(10,2) NOT NULL DEFAULT 0.00,
        num_travelers int(11) NOT NULL DEFAULT 1,
        total_price decimal(10,2) NOT NULL DEFAULT 0.00,
        full_name varchar(255) NOT NULL DEFAULT '',
        email varchar(255) NOT NULL DEFAULT '',
        phone varchar(50) NOT NULL DEFAULT '',
        address text NOT NULL DEFAULT '',
        special_notes text NOT NULL DEFAULT '',
        accessibility_needs varchar(500) NOT NULL DEFAULT '',
        payment_method varchar(50) NOT NULL DEFAULT '',
        payment_status varchar(20) NOT NULL DEFAULT 'pending',
        booking_status varchar(20) NOT NULL DEFAULT 'pending',
        admin_notes text NOT NULL DEFAULT '',
        created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY booking_id (booking_id),
        KEY package_id (package_id),
        KEY booking_status (booking_status),
        KEY created_at (created_at)
    ) {$charset_collate};";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );

    update_option( 're_db_version', '1.0.0' );
}
add_action( 'after_switch_theme', 'rawdah_create_bookings_table' );

// Also run on init if table doesn't exist (safety net)
add_action( 'init', function() {
    if ( get_option( 're_db_version' ) !== '1.0.0' ) {
        rawdah_create_bookings_table();
    }
});

/* ========================================
   BOOKING ID GENERATION
   ======================================== */

/**
 * Generate a unique booking ID in format RE-XXXXXX.
 */
function rawdah_generate_booking_id() {
    global $wpdb;
    $table = $wpdb->prefix . 're_bookings';
    $attempts = 0;

    do {
        $id = 'RE-' . strtoupper( wp_generate_password( 6, false ) );
        $exists = $wpdb->get_var( $wpdb->prepare(
            "SELECT COUNT(*) FROM {$table} WHERE booking_id = %s",
            $id
        ) );
        $attempts++;
    } while ( $exists && $attempts < 20 );

    return $id;
}

/* ========================================
   AJAX: SUBMIT BOOKING
   ======================================== */

add_action( 'wp_ajax_rawdah_submit_booking',        'rawdah_ajax_submit_booking' );
add_action( 'wp_ajax_nopriv_rawdah_submit_booking', 'rawdah_ajax_submit_booking' );

function rawdah_ajax_submit_booking() {
    // Verify nonce
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'rawdah_nonce' ) ) {
        wp_send_json_error( 'Security check failed. Please refresh and try again.' );
    }

    // Sanitize inputs
    $package_id          = absint( $_POST['package_id'] ?? 0 );
    $package_name        = sanitize_text_field( $_POST['package_name'] ?? '' );
    $room_type           = sanitize_key( $_POST['room_type'] ?? '' );
    $price_per_person    = floatval( $_POST['price'] ?? 0 );
    $full_name           = sanitize_text_field( $_POST['full_name'] ?? '' );
    $email               = sanitize_email( $_POST['email'] ?? '' );
    $phone               = sanitize_text_field( $_POST['phone'] ?? '' );
    $address             = sanitize_textarea_field( $_POST['address'] ?? '' );
    $num_travelers       = max( 1, absint( $_POST['num_travelers'] ?? 1 ) );
    $special_notes       = sanitize_textarea_field( $_POST['special_notes'] ?? '' );
    $accessibility_needs = sanitize_text_field( $_POST['accessibility_needs'] ?? '' );
    $payment_method      = sanitize_key( $_POST['payment_method'] ?? '' );

    // Validate required fields
    if ( empty( $package_id ) || empty( $package_name ) || empty( $room_type ) ||
         empty( $full_name ) || empty( $email ) || empty( $phone ) || empty( $payment_method ) ) {
        wp_send_json_error( 'Please fill in all required fields.' );
    }

    if ( ! is_email( $email ) ) {
        wp_send_json_error( 'Please provide a valid email address.' );
    }

    // Validate room type
    $allowed_room_types = array( 'quad', 'triple', 'double' );
    if ( ! in_array( $room_type, $allowed_room_types, true ) ) {
        wp_send_json_error( 'Invalid room type selected.' );
    }

    // Calculate total
    $total_price = $price_per_person * $num_travelers;

    // Generate booking ID
    $booking_id = rawdah_generate_booking_id();

    // Insert into database
    global $wpdb;
    $table = $wpdb->prefix . 're_bookings';

    $inserted = $wpdb->insert(
        $table,
        array(
            'booking_id'         => $booking_id,
            'package_id'         => $package_id,
            'package_name'       => $package_name,
            'room_type'          => $room_type,
            'price_per_person'   => $price_per_person,
            'num_travelers'      => $num_travelers,
            'total_price'        => $total_price,
            'full_name'          => $full_name,
            'email'              => $email,
            'phone'              => $phone,
            'address'            => $address,
            'special_notes'      => $special_notes,
            'accessibility_needs'=> $accessibility_needs,
            'payment_method'     => $payment_method,
            'booking_status'     => 'pending',
            'payment_status'     => 'pending',
        ),
        array( '%s','%d','%s','%s','%f','%d','%f','%s','%s','%s','%s','%s','%s','%s','%s','%s' )
    );

    if ( ! $inserted ) {
        wp_send_json_error( 'Booking could not be saved. Please try again or contact us directly.' );
    }

    // Send emails
    rawdah_send_customer_email( $booking_id, compact(
        'package_name','room_type','price_per_person','num_travelers','total_price',
        'full_name','email','phone','address','special_notes','accessibility_needs','payment_method'
    ) );
    rawdah_send_admin_notification( $booking_id, compact(
        'package_name','room_type','price_per_person','num_travelers','total_price',
        'full_name','email','phone','address','special_notes','accessibility_needs','payment_method'
    ) );

    wp_send_json_success( array( 'booking_id' => $booking_id ) );
}

/* ========================================
   EMAIL: CUSTOMER CONFIRMATION
   ======================================== */

function rawdah_send_customer_email( $booking_id, $data ) {
    $to      = $data['email'];
    $subject = sprintf( 'Booking Confirmation — %s | Rawdah Express', $booking_id );

    $room_label = ucfirst( $data['room_type'] ) . ' Occupancy';
    $total_fmt  = '$' . number_format( $data['total_price'], 2 );
    $pp_fmt     = '$' . number_format( $data['price_per_person'], 2 );

    ob_start();
    ?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Booking Confirmation</title>
<style>
body{font-family:'Inter',Arial,sans-serif;background:#f4f4f4;margin:0;padding:0;color:#1A1A2E}
.wrap{max-width:600px;margin:2rem auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 30px rgba(0,0,0,.08)}
.header{background:linear-gradient(135deg,#064D34,#0A6847);padding:2.5rem 2rem;text-align:center}
.header h1{color:#fff;font-family:Georgia,serif;font-size:1.6rem;margin:0;letter-spacing:1px}
.header .tagline{color:rgba(255,255,255,.7);font-size:.85rem;margin-top:.5rem}
.header .logo-text{color:#C5A572;font-size:1.1rem;font-weight:700;letter-spacing:2px;margin-bottom:.5rem}
.booking-id{background:#C5A572;color:#fff;padding:.75rem 1.5rem;text-align:center;font-size:.85rem;letter-spacing:1px;font-weight:600}
.content{padding:2rem}
.greeting{font-size:1.05rem;margin-bottom:1.5rem;color:#1A1A2E}
.detail-box{background:#f8f9fa;border-radius:8px;padding:1.25rem;margin-bottom:1.5rem}
.detail-box h3{color:#0A6847;font-family:Georgia,serif;font-size:1rem;margin:0 0 1rem;padding-bottom:.5rem;border-bottom:1px solid #e8e8e8}
.row{display:flex;justify-content:space-between;padding:.4rem 0;font-size:.9rem;border-bottom:1px solid #f0f0f0}
.row:last-child{border-bottom:none}
.row .label{color:#7A7A8A}
.row .val{font-weight:600;color:#1A1A2E}
.total-row{background:#0A6847;color:#fff;border-radius:8px;padding:1rem 1.25rem;display:flex;justify-content:space-between;margin-top:1rem;font-weight:700;font-size:1.05rem}
.steps{margin:1.5rem 0}
.steps h3{font-size:1rem;color:#1A1A2E;margin-bottom:1rem}
.step{display:flex;gap:.75rem;margin-bottom:.75rem;font-size:.9rem}
.step-num{background:#0A6847;color:#fff;border-radius:50%;width:22px;height:22px;display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;flex-shrink:0;margin-top:.1rem}
.contact-bar{background:#f8f9fa;border-radius:8px;padding:1rem 1.25rem;display:flex;gap:1.5rem;flex-wrap:wrap;font-size:.85rem;margin-top:1.5rem}
.contact-bar a{color:#0A6847;text-decoration:none;font-weight:600}
.footer{background:#0C1821;color:rgba(255,255,255,.5);text-align:center;padding:1.5rem;font-size:.8rem}
.footer a{color:#C5A572;text-decoration:none}
</style></head>
<body>
<div class="wrap">
  <div class="header">
    <div class="logo-text">RAWDAH EXPRESS</div>
    <h1>Booking Confirmation</h1>
    <div class="tagline">Umrah Elevated</div>
  </div>
  <div class="booking-id">Booking Reference: <?php echo esc_html( $booking_id ); ?></div>
  <div class="content">
    <p class="greeting">As-salamu alaykum <?php echo esc_html( $data['full_name'] ); ?>,<br><br>
    Thank you for booking with Rawdah Express! We have received your booking request and our team will contact you within <strong>24–48 hours</strong> to confirm your reservation and provide payment instructions.</p>

    <div class="detail-box">
      <h3>Package Details</h3>
      <div class="row"><span class="label">Package</span><span class="val"><?php echo esc_html( $data['package_name'] ); ?></span></div>
      <div class="row"><span class="label">Room Type</span><span class="val"><?php echo esc_html( $room_label ); ?></span></div>
      <div class="row"><span class="label">Price Per Person</span><span class="val"><?php echo esc_html( $pp_fmt ); ?></span></div>
      <div class="row"><span class="label">Number of Travelers</span><span class="val"><?php echo esc_html( $data['num_travelers'] ); ?></span></div>
      <div class="row"><span class="label">Payment Method</span><span class="val"><?php echo esc_html( ucfirst( $data['payment_method'] ) ); ?></span></div>
    </div>

    <div class="total-row"><span>Total Amount</span><span><?php echo esc_html( $total_fmt ); ?></span></div>

    <div class="steps">
      <h3>What Happens Next?</h3>
      <div class="step"><span class="step-num">1</span><span>Our team will review your booking and reach out within <strong>24–48 hours</strong>.</span></div>
      <div class="step"><span class="step-num">2</span><span>We'll confirm availability and send you detailed payment instructions.</span></div>
      <div class="step"><span class="step-num">3</span><span>Once payment is received, we'll send your official booking confirmation.</span></div>
      <div class="step"><span class="step-num">4</span><span>We'll guide you through visa processing and pre-departure preparation.</span></div>
    </div>

    <div class="contact-bar">
      <span>📞 <a href="tel:+15617107979">+1 (561) 710-7979</a></span>
      <span>✉️ <a href="mailto:info@rawdahexpress.com">info@rawdahexpress.com</a></span>
    </div>
  </div>
  <div class="footer">
    © <?php echo esc_html( gmdate('Y') ); ?> Rawdah Express, LLC. All rights reserved.<br>
    700 S Rosemary Ave, Suite 204 #2047, West Palm Beach, FL 33401<br>
    <a href="https://rawdahexpress.com">rawdahexpress.com</a>
  </div>
</div>
</body></html>
    <?php
    $message = ob_get_clean();

    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: Rawdah Express <info@rawdahexpress.com>',
    );

    wp_mail( $to, $subject, $message, $headers );
}

/* ========================================
   EMAIL: ADMIN NOTIFICATION
   ======================================== */

function rawdah_send_admin_notification( $booking_id, $data ) {
    $admin_email = get_option( 'admin_email' );
    $to          = 'info@rawdahexpress.com';
    $subject     = sprintf( '[NEW BOOKING] %s — %s', $booking_id, $data['full_name'] );

    $room_label = ucfirst( $data['room_type'] ) . ' Occupancy';
    $total_fmt  = '$' . number_format( $data['total_price'], 2 );
    $admin_url  = admin_url( 'admin.php?page=re-bookings' );

    ob_start();
    ?>
<!DOCTYPE html><html><head><meta charset="UTF-8">
<style>
body{font-family:Arial,sans-serif;background:#f4f4f4;margin:0;padding:0;color:#333}
.wrap{max-width:600px;margin:2rem auto;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,.1)}
.header{background:#0A6847;padding:1.5rem;color:#fff;font-size:1.2rem;font-weight:700}
.content{padding:1.5rem}
.row{padding:.6rem 0;border-bottom:1px solid #f0f0f0;display:flex;gap:1rem;font-size:.9rem}
.label{width:180px;color:#666;flex-shrink:0}
.val{font-weight:600}
.cta{background:#0A6847;color:#fff;display:inline-block;padding:.75rem 1.5rem;border-radius:6px;text-decoration:none;margin-top:1rem;font-weight:600}
</style></head>
<body>
<div class="wrap">
<div class="header">🕌 New Booking — Rawdah Express</div>
<div class="content">
<p>A new booking has been submitted. Booking ID: <strong><?php echo esc_html($booking_id); ?></strong></p>
<div class="row"><span class="label">Name</span><span class="val"><?php echo esc_html($data['full_name']); ?></span></div>
<div class="row"><span class="label">Email</span><span class="val"><?php echo esc_html($data['email']); ?></span></div>
<div class="row"><span class="label">Phone</span><span class="val"><?php echo esc_html($data['phone']); ?></span></div>
<div class="row"><span class="label">Package</span><span class="val"><?php echo esc_html($data['package_name']); ?></span></div>
<div class="row"><span class="label">Room Type</span><span class="val"><?php echo esc_html($room_label); ?></span></div>
<div class="row"><span class="label">Travelers</span><span class="val"><?php echo esc_html($data['num_travelers']); ?></span></div>
<div class="row"><span class="label">Total Amount</span><span class="val"><?php echo esc_html($total_fmt); ?></span></div>
<div class="row"><span class="label">Payment Method</span><span class="val"><?php echo esc_html(ucfirst($data['payment_method'])); ?></span></div>
<?php if ($data['special_notes']): ?>
<div class="row"><span class="label">Special Notes</span><span class="val"><?php echo esc_html($data['special_notes']); ?></span></div>
<?php endif; ?>
<?php if ($data['accessibility_needs']): ?>
<div class="row"><span class="label">Accessibility</span><span class="val"><?php echo esc_html($data['accessibility_needs']); ?></span></div>
<?php endif; ?>
<a href="<?php echo esc_url($admin_url); ?>" class="cta">View in Dashboard →</a>
</div></div>
</body></html>
    <?php
    $message = ob_get_clean();

    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: Rawdah Express Bookings <info@rawdahexpress.com>',
    );

    wp_mail( $to, $subject, $message, $headers );
}

/* ========================================
   AJAX: CONTACT FORM
   ======================================== */

add_action( 'wp_ajax_rawdah_contact_form',        'rawdah_ajax_contact_form' );
add_action( 'wp_ajax_nopriv_rawdah_contact_form', 'rawdah_ajax_contact_form' );

function rawdah_ajax_contact_form() {
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'rawdah_nonce' ) ) {
        wp_send_json_error( 'Security check failed.' );
    }

    $name    = sanitize_text_field( $_POST['name'] ?? '' );
    $email   = sanitize_email( $_POST['email'] ?? '' );
    $phone   = sanitize_text_field( $_POST['phone'] ?? '' );
    $subject = sanitize_text_field( $_POST['subject'] ?? 'General Inquiry' );
    $message = sanitize_textarea_field( $_POST['message'] ?? '' );

    if ( empty( $name ) || empty( $email ) || empty( $message ) ) {
        wp_send_json_error( 'Please fill in all required fields.' );
    }

    if ( ! is_email( $email ) ) {
        wp_send_json_error( 'Please enter a valid email address.' );
    }

    $to      = 'info@rawdahexpress.com';
    $subject_line = sprintf( '[Contact Form] %s — %s', $subject, $name );
    $body    = sprintf(
        "Name: %s\nEmail: %s\nPhone: %s\nSubject: %s\n\nMessage:\n%s",
        $name, $email, $phone, $subject, $message
    );
    $headers = array(
        'From: Rawdah Express Website <info@rawdahexpress.com>',
        'Reply-To: ' . $name . ' <' . $email . '>',
    );

    $sent = wp_mail( $to, $subject_line, $body, $headers );

    if ( $sent ) {
        wp_send_json_success( 'Message sent.' );
    } else {
        wp_send_json_error( 'Could not send message. Please call us directly at +1 (561) 710-7979.' );
    }
}

/* ========================================
   AJAX: NEWSLETTER SIGNUP
   ======================================== */

add_action( 'wp_ajax_rawdah_newsletter',        'rawdah_ajax_newsletter' );
add_action( 'wp_ajax_nopriv_rawdah_newsletter', 'rawdah_ajax_newsletter' );

function rawdah_ajax_newsletter() {
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'rawdah_nonce' ) ) {
        wp_send_json_error( 'Security check failed.' );
    }

    $email = sanitize_email( $_POST['email'] ?? '' );
    if ( ! is_email( $email ) ) {
        wp_send_json_error( 'Invalid email address.' );
    }

    // Store in options as simple list (for basic implementation)
    $subscribers = get_option( 're_newsletter_subscribers', array() );
    if ( ! in_array( $email, $subscribers, true ) ) {
        $subscribers[] = $email;
        update_option( 're_newsletter_subscribers', $subscribers );
    }

    // Notify admin
    wp_mail(
        'info@rawdahexpress.com',
        'New Newsletter Subscriber — Rawdah Express',
        "New subscriber: {$email}",
        array( 'From: Rawdah Express Website <info@rawdahexpress.com>' )
    );

    wp_send_json_success( 'Subscribed.' );
}

/* ========================================
   ADMIN: BOOKINGS PAGE
   ======================================== */

add_action( 'admin_menu', 'rawdah_register_booking_menu' );

function rawdah_register_booking_menu() {
    add_submenu_page(
        'edit.php?post_type=umrah_package',
        'Bookings',
        'Bookings',
        'manage_options',
        're-bookings',
        'rawdah_bookings_page'
    );
}

function rawdah_bookings_page() {
    global $wpdb;
    $table = $wpdb->prefix . 're_bookings';

    // Handle status change
    if ( isset( $_POST['re_action'], $_POST['re_booking_id'], $_POST['re_nonce'] ) &&
         wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['re_nonce'] ) ), 're_booking_action' ) &&
         current_user_can( 'manage_options' ) ) {

        $action     = sanitize_key( $_POST['re_action'] );
        $booking_id = sanitize_text_field( wp_unslash( $_POST['re_booking_id'] ) );

        $status_map = array(
            'confirm' => 'confirmed',
            'cancel'  => 'cancelled',
            'pending' => 'pending',
        );

        if ( isset( $status_map[ $action ] ) ) {
            $wpdb->update( $table, array( 'booking_status' => $status_map[ $action ] ), array( 'booking_id' => $booking_id ), array( '%s' ), array( '%s' ) );
            echo '<div class="notice notice-success"><p>Booking status updated.</p></div>';
        }
    }

    // Filter
    $status_filter = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : '';
    $search        = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';

    $where = '1=1';
    $args  = array();
    if ( $status_filter ) {
        $where .= ' AND booking_status = %s';
        $args[] = $status_filter;
    }
    if ( $search ) {
        $where .= ' AND (full_name LIKE %s OR email LIKE %s OR booking_id LIKE %s)';
        $like   = '%' . $wpdb->esc_like( $search ) . '%';
        $args[] = $like;
        $args[] = $like;
        $args[] = $like;
    }

    $query    = "SELECT * FROM {$table} WHERE {$where} ORDER BY created_at DESC";
    $bookings = $args ? $wpdb->get_results( $wpdb->prepare( $query, $args ) ) : $wpdb->get_results( $query ); // phpcs:ignore

    $counts = $wpdb->get_results( "SELECT booking_status, COUNT(*) as cnt FROM {$table} GROUP BY booking_status" );
    $count_by_status = array();
    foreach ( $counts as $c ) {
        $count_by_status[ $c->booking_status ] = $c->cnt;
    }
    $total = array_sum( $count_by_status );

    $status_colors = array(
        'pending'   => '#f39c12',
        'confirmed' => '#27ae60',
        'cancelled' => '#e74c3c',
    );

    $admin_url = admin_url( 'edit.php?post_type=umrah_package&page=re-bookings' );
    ?>
    <div class="wrap">
        <h1 class="wp-heading-inline">
            <span style="color:#0A6847;">🕌</span> Rawdah Express — Bookings
        </h1>
        <hr class="wp-header-end">

        <!-- Stats Bar -->
        <div style="display:flex;gap:1rem;margin:1.5rem 0;flex-wrap:wrap;">
            <?php
            $all_stats = array(
                'All'       => $total,
                'Pending'   => $count_by_status['pending'] ?? 0,
                'Confirmed' => $count_by_status['confirmed'] ?? 0,
                'Cancelled' => $count_by_status['cancelled'] ?? 0,
            );
            foreach ( $all_stats as $label => $count ) {
                $colors = array( 'All'=>'#0A6847', 'Pending'=>'#f39c12', 'Confirmed'=>'#27ae60', 'Cancelled'=>'#e74c3c' );
                printf(
                    '<div style="background:%s;color:white;padding:0.75rem 1.25rem;border-radius:8px;text-align:center;min-width:120px;"><div style="font-size:1.8rem;font-weight:700;line-height:1;">%d</div><div style="font-size:0.8rem;opacity:0.85;text-transform:uppercase;letter-spacing:1px;">%s</div></div>',
                    esc_attr( $colors[ $label ] ),
                    absint( $count ),
                    esc_html( $label )
                );
            }
            ?>
        </div>

        <!-- Filters -->
        <div style="display:flex;gap:1rem;margin-bottom:1.5rem;align-items:center;flex-wrap:wrap;">
            <a href="<?php echo esc_url( $admin_url ); ?>" class="button <?php echo ! $status_filter ? 'button-primary' : ''; ?>">All</a>
            <a href="<?php echo esc_url( add_query_arg( 'status', 'pending', $admin_url ) ); ?>" class="button <?php echo $status_filter === 'pending' ? 'button-primary' : ''; ?>">Pending</a>
            <a href="<?php echo esc_url( add_query_arg( 'status', 'confirmed', $admin_url ) ); ?>" class="button <?php echo $status_filter === 'confirmed' ? 'button-primary' : ''; ?>">Confirmed</a>
            <a href="<?php echo esc_url( add_query_arg( 'status', 'cancelled', $admin_url ) ); ?>" class="button <?php echo $status_filter === 'cancelled' ? 'button-primary' : ''; ?>">Cancelled</a>

            <form method="get" style="margin-left:auto;">
                <input type="hidden" name="post_type" value="umrah_package">
                <input type="hidden" name="page" value="re-bookings">
                <input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="Search bookings..." class="regular-text">
                <button type="submit" class="button">Search</button>
            </form>
        </div>

        <!-- Table -->
        <table class="wp-list-table widefat fixed striped" style="font-size:0.9rem;">
            <thead>
                <tr>
                    <th style="width:120px;">Booking ID</th>
                    <th>Customer</th>
                    <th>Package</th>
                    <th style="width:100px;">Room</th>
                    <th style="width:80px;">Travelers</th>
                    <th style="width:100px;">Total</th>
                    <th style="width:90px;">Payment</th>
                    <th style="width:100px;">Status</th>
                    <th style="width:120px;">Date</th>
                    <th style="width:140px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ( empty( $bookings ) ) : ?>
                    <tr><td colspan="10" style="text-align:center;padding:2rem;color:#888;">No bookings found.</td></tr>
                <?php else : ?>
                    <?php foreach ( $bookings as $booking ) :
                        $status_color = $status_colors[ $booking->booking_status ] ?? '#888';
                        $nonce        = wp_create_nonce( 're_booking_action' );
                    ?>
                        <tr>
                            <td><strong style="font-family:monospace;color:#0A6847;"><?php echo esc_html( $booking->booking_id ); ?></strong></td>
                            <td>
                                <strong><?php echo esc_html( $booking->full_name ); ?></strong><br>
                                <a href="mailto:<?php echo esc_attr( $booking->email ); ?>" style="font-size:0.8rem;color:#0A6847;"><?php echo esc_html( $booking->email ); ?></a><br>
                                <span style="font-size:0.8rem;color:#666;"><?php echo esc_html( $booking->phone ); ?></span>
                            </td>
                            <td><?php echo esc_html( $booking->package_name ); ?></td>
                            <td><?php echo esc_html( ucfirst( $booking->room_type ) ); ?></td>
                            <td style="text-align:center;"><?php echo absint( $booking->num_travelers ); ?></td>
                            <td><strong>$<?php echo esc_html( number_format( (float)$booking->total_price, 2 ) ); ?></strong></td>
                            <td><?php echo esc_html( ucfirst( $booking->payment_method ) ); ?></td>
                            <td>
                                <span style="background:<?php echo esc_attr( $status_color ); ?>;color:white;padding:.25rem .6rem;border-radius:20px;font-size:.75rem;font-weight:600;text-transform:uppercase;">
                                    <?php echo esc_html( $booking->booking_status ); ?>
                                </span>
                            </td>
                            <td style="font-size:0.8rem;">
                                <?php echo esc_html( gmdate( 'M j, Y', strtotime( $booking->created_at ) ) ); ?>
                            </td>
                            <td>
                                <?php if ( $booking->booking_status !== 'confirmed' ) : ?>
                                    <form method="post" style="display:inline;">
                                        <?php wp_nonce_field( 're_booking_action', 're_nonce' ); ?>
                                        <input type="hidden" name="re_booking_id" value="<?php echo esc_attr( $booking->booking_id ); ?>">
                                        <input type="hidden" name="re_action" value="confirm">
                                        <button type="submit" class="button button-small" style="background:#27ae60;color:white;border-color:#27ae60;">Confirm</button>
                                    </form>
                                <?php endif; ?>
                                <?php if ( $booking->booking_status !== 'cancelled' ) : ?>
                                    <form method="post" style="display:inline;margin-left:4px;">
                                        <?php wp_nonce_field( 're_booking_action', 're_nonce' ); ?>
                                        <input type="hidden" name="re_booking_id" value="<?php echo esc_attr( $booking->booking_id ); ?>">
                                        <input type="hidden" name="re_action" value="cancel">
                                        <button type="submit" class="button button-small" style="background:#e74c3c;color:white;border-color:#e74c3c;"
                                            onclick="return confirm('Cancel this booking?');">Cancel</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <p style="margin-top:1rem;color:#666;font-size:0.85rem;">
            <?php printf( 'Showing %d booking(s).', count( $bookings ) ); ?>
            <?php if ( $status_filter || $search ) : ?>
                <a href="<?php echo esc_url( $admin_url ); ?>" style="margin-left:.5rem;">Clear filters</a>
            <?php endif; ?>
        </p>
    </div>
    <?php
}
