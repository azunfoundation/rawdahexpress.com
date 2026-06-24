<?php
/**
 * Rawdah Express — Custom Post Types & Meta Boxes
 *
 * Registers the Umrah Package custom post type and all
 * associated meta boxes for managing package details
 * from the WordPress admin dashboard.
 *
 * @package Rawdah_Express
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* ========================================
   REGISTER UMRAH PACKAGE CPT
   ======================================== */

add_action( 'init', 'rawdah_register_umrah_package_cpt' );

function rawdah_register_umrah_package_cpt() {
    $labels = array(
        'name'                  => _x( 'Umrah Packages', 'Post Type General Name', 'rawdah-express' ),
        'singular_name'         => _x( 'Umrah Package', 'Post Type Singular Name', 'rawdah-express' ),
        'menu_name'             => __( 'Umrah Packages', 'rawdah-express' ),
        'name_admin_bar'        => __( 'Umrah Package', 'rawdah-express' ),
        'add_new'               => __( 'Add New Package', 'rawdah-express' ),
        'add_new_item'          => __( 'Add New Umrah Package', 'rawdah-express' ),
        'edit_item'             => __( 'Edit Package', 'rawdah-express' ),
        'new_item'              => __( 'New Package', 'rawdah-express' ),
        'view_item'             => __( 'View Package', 'rawdah-express' ),
        'view_items'            => __( 'View Packages', 'rawdah-express' ),
        'search_items'          => __( 'Search Packages', 'rawdah-express' ),
        'not_found'             => __( 'No packages found.', 'rawdah-express' ),
        'not_found_in_trash'    => __( 'No packages found in Trash.', 'rawdah-express' ),
        'all_items'             => __( 'All Packages', 'rawdah-express' ),
        'archives'              => __( 'Package Archive', 'rawdah-express' ),
    );

    $args = array(
        'label'               => __( 'Umrah Package', 'rawdah-express' ),
        'labels'              => $labels,
        'description'         => __( 'Umrah travel packages offered by Rawdah Express.', 'rawdah-express' ),
        'public'              => true,
        'publicly_queryable'  => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'query_var'           => true,
        'rewrite'             => array( 'slug' => 'umrah-packages', 'with_front' => false ),
        'capability_type'     => 'post',
        'has_archive'         => 'umrah-packages',
        'hierarchical'        => false,
        'menu_position'       => 5,
        'menu_icon'           => 'dashicons-airplane',
        'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'show_in_rest'        => false,
    );

    register_post_type( 'umrah_package', $args );
}

/* ========================================
   FLUSH REWRITE RULES ON THEME SWITCH
   ======================================== */

add_action( 'after_switch_theme', function() {
    rawdah_register_umrah_package_cpt();
    flush_rewrite_rules();
});

/* ========================================
   REGISTER META BOXES
   ======================================== */

add_action( 'add_meta_boxes', 'rawdah_register_meta_boxes' );

function rawdah_register_meta_boxes() {
    $screens = array( 'umrah_package' );

    add_meta_box( 're-package-details',    '📋 Package Details',      'rawdah_mb_package_details',    $screens, 'normal', 'high' );
    add_meta_box( 're-pricing',            '💰 Pricing',              'rawdah_mb_pricing',            $screens, 'normal', 'high' );
    add_meta_box( 're-hotels',             '🏨 Hotel Information',    'rawdah_mb_hotels',             $screens, 'normal', 'default' );
    add_meta_box( 're-transportation',     '🚌 Transportation',       'rawdah_mb_transportation',     $screens, 'normal', 'default' );
    add_meta_box( 're-inclusions',         '✅ Inclusions',           'rawdah_mb_inclusions',         $screens, 'normal', 'default' );
    add_meta_box( 're-exclusions',         '❌ Exclusions',           'rawdah_mb_exclusions',         $screens, 'normal', 'default' );
    add_meta_box( 're-itinerary',          '📅 Itinerary',            'rawdah_mb_itinerary',          $screens, 'normal', 'default' );
    add_meta_box( 're-visa',               '📄 Visa Information',     'rawdah_mb_visa',               $screens, 'normal', 'default' );
    add_meta_box( 're-package-status',     '⚙️ Package Status',       'rawdah_mb_status',             $screens, 'side',   'high' );
}

/* ========================================
   META BOX: PACKAGE DETAILS
   ======================================== */

function rawdah_mb_package_details( $post ) {
    wp_nonce_field( 're_package_meta', 're_package_nonce' );
    $start      = get_post_meta( $post->ID, 're_package_start_date', true );
    $end        = get_post_meta( $post->ID, 're_package_end_date', true );
    $duration   = get_post_meta( $post->ID, 're_package_duration', true );
    $subtitle   = get_post_meta( $post->ID, 're_package_subtitle', true );
    $group_size = get_post_meta( $post->ID, 're_package_group_size', true );
    $highlights = get_post_meta( $post->ID, 're_package_highlights', true );
    ?>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;padding:0.5rem 0;">
        <div>
            <label style="display:block;font-weight:600;margin-bottom:4px;" for="re_package_subtitle">Package Subtitle / Tagline</label>
            <input type="text" id="re_package_subtitle" name="re_package_subtitle" value="<?php echo esc_attr( $subtitle ); ?>"
                style="width:100%;" placeholder="e.g. Umrah Elevated — Spring Edition">
        </div>
        <div>
            <label style="display:block;font-weight:600;margin-bottom:4px;" for="re_package_group_size">Group Size</label>
            <input type="text" id="re_package_group_size" name="re_package_group_size" value="<?php echo esc_attr( $group_size ); ?>"
                style="width:100%;" placeholder="e.g. Limited to 20 Travelers">
        </div>
        <div>
            <label style="display:block;font-weight:600;margin-bottom:4px;" for="re_package_start_date">Departure Date</label>
            <input type="date" id="re_package_start_date" name="re_package_start_date" value="<?php echo esc_attr( $start ); ?>" style="width:100%;">
        </div>
        <div>
            <label style="display:block;font-weight:600;margin-bottom:4px;" for="re_package_end_date">Return Date</label>
            <input type="date" id="re_package_end_date" name="re_package_end_date" value="<?php echo esc_attr( $end ); ?>" style="width:100%;">
        </div>
        <div style="grid-column:1/-1;">
            <label style="display:block;font-weight:600;margin-bottom:4px;" for="re_package_duration">Duration</label>
            <input type="text" id="re_package_duration" name="re_package_duration" value="<?php echo esc_attr( $duration ); ?>"
                style="width:100%;" placeholder="e.g. 10 Days / 9 Nights">
        </div>
        <div style="grid-column:1/-1;">
            <label style="display:block;font-weight:600;margin-bottom:4px;" for="re_package_highlights">
                Package Highlights <small style="font-weight:400;color:#888;">(One per line — shown on package cards)</small>
            </label>
            <textarea id="re_package_highlights" name="re_package_highlights" rows="5" style="width:100%;"
                placeholder="5-Star Hotel Accommodations&#10;Guided Umrah Rituals&#10;eVisa Assistance&#10;Dual Jumu'ah Experience&#10;Ground Transportation"><?php echo esc_textarea( $highlights ); ?></textarea>
        </div>
    </div>
    <?php
}

/* ========================================
   META BOX: PRICING
   ======================================== */

function rawdah_mb_pricing( $post ) {
    $quad           = get_post_meta( $post->ID, 're_price_quad', true );
    $triple         = get_post_meta( $post->ID, 're_price_triple', true );
    $double         = get_post_meta( $post->ID, 're_price_double', true );
    $eb_quad        = get_post_meta( $post->ID, 're_price_early_bird_quad', true );
    $eb_triple      = get_post_meta( $post->ID, 're_price_early_bird_triple', true );
    $eb_double      = get_post_meta( $post->ID, 're_price_early_bird_double', true );
    $eb_deadline    = get_post_meta( $post->ID, 're_early_bird_deadline', true );
    ?>
    <p style="color:#666;font-size:0.85rem;margin-top:0;">Enter prices in USD per person. Leave Early Bird blank if not applicable.</p>
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:#f0f0f0;">
                <th style="padding:0.5rem;text-align:left;border:1px solid #ddd;">Room Type</th>
                <th style="padding:0.5rem;text-align:left;border:1px solid #ddd;">Regular Price ($)</th>
                <th style="padding:0.5rem;text-align:left;border:1px solid #ddd;">Early Bird Price ($)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding:0.5rem;border:1px solid #ddd;font-weight:600;">👥 Quad (4 per room)</td>
                <td style="padding:0.5rem;border:1px solid #ddd;">
                    <input type="number" name="re_price_quad" value="<?php echo esc_attr( $quad ); ?>" min="0" step="1" style="width:100%;" placeholder="2799">
                </td>
                <td style="padding:0.5rem;border:1px solid #ddd;">
                    <input type="number" name="re_price_early_bird_quad" value="<?php echo esc_attr( $eb_quad ); ?>" min="0" step="1" style="width:100%;" placeholder="Optional">
                </td>
            </tr>
            <tr>
                <td style="padding:0.5rem;border:1px solid #ddd;font-weight:600;">👥 Triple (3 per room)</td>
                <td style="padding:0.5rem;border:1px solid #ddd;">
                    <input type="number" name="re_price_triple" value="<?php echo esc_attr( $triple ); ?>" min="0" step="1" style="width:100%;" placeholder="2999">
                </td>
                <td style="padding:0.5rem;border:1px solid #ddd;">
                    <input type="number" name="re_price_early_bird_triple" value="<?php echo esc_attr( $eb_triple ); ?>" min="0" step="1" style="width:100%;" placeholder="Optional">
                </td>
            </tr>
            <tr>
                <td style="padding:0.5rem;border:1px solid #ddd;font-weight:600;">👫 Double (2 per room)</td>
                <td style="padding:0.5rem;border:1px solid #ddd;">
                    <input type="number" name="re_price_double" value="<?php echo esc_attr( $double ); ?>" min="0" step="1" style="width:100%;" placeholder="3199">
                </td>
                <td style="padding:0.5rem;border:1px solid #ddd;">
                    <input type="number" name="re_price_early_bird_double" value="<?php echo esc_attr( $eb_double ); ?>" min="0" step="1" style="width:100%;" placeholder="Optional">
                </td>
            </tr>
        </tbody>
    </table>
    <div style="margin-top:1rem;">
        <label style="display:block;font-weight:600;margin-bottom:4px;" for="re_early_bird_deadline">Early Bird Deadline Date</label>
        <input type="date" id="re_early_bird_deadline" name="re_early_bird_deadline" value="<?php echo esc_attr( $eb_deadline ); ?>" style="width:220px;">
        <p style="color:#888;font-size:0.8rem;margin:4px 0 0;">Leave blank if no early bird pricing.</p>
    </div>
    <?php
}

/* ========================================
   META BOX: HOTELS
   ======================================== */

function rawdah_mb_hotels( $post ) {
    $mak_name = get_post_meta( $post->ID, 're_hotel_makkah_name', true );
    $mak_stars = get_post_meta( $post->ID, 're_hotel_makkah_stars', true );
    $mak_dist = get_post_meta( $post->ID, 're_hotel_makkah_distance', true );
    $mak_desc = get_post_meta( $post->ID, 're_hotel_makkah_description', true );
    $mak_nights = get_post_meta( $post->ID, 're_hotel_makkah_nights', true );
    $mad_name = get_post_meta( $post->ID, 're_hotel_madinah_name', true );
    $mad_stars = get_post_meta( $post->ID, 're_hotel_madinah_stars', true );
    $mad_dist = get_post_meta( $post->ID, 're_hotel_madinah_distance', true );
    $mad_desc = get_post_meta( $post->ID, 're_hotel_madinah_description', true );
    $mad_nights = get_post_meta( $post->ID, 're_hotel_madinah_nights', true );

    foreach ( array( 'makkah' => array($mak_name,$mak_stars,$mak_dist,$mak_desc,$mak_nights), 'madinah' => array($mad_name,$mad_stars,$mad_dist,$mad_desc,$mad_nights) ) as $city => $vals ) :
        $label = ucfirst( $city );
        list($name, $stars, $dist, $desc, $nights) = $vals;
    ?>
    <div style="background:#f9f9f9;border:1px solid #e5e5e5;border-radius:6px;padding:1rem;margin-bottom:1rem;">
        <h4 style="margin:0 0 1rem;color:#0A6847;font-size:1rem;">🕌 <?php echo esc_html( $label ); ?> Hotel</h4>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
            <div style="grid-column:1/-1;">
                <label style="display:block;font-weight:600;margin-bottom:4px;">Hotel Name</label>
                <input type="text" name="re_hotel_<?php echo esc_attr($city); ?>_name" value="<?php echo esc_attr($name); ?>" style="width:100%;"
                    placeholder="e.g. Conrad Jabal Omar">
            </div>
            <div>
                <label style="display:block;font-weight:600;margin-bottom:4px;">Star Rating</label>
                <select name="re_hotel_<?php echo esc_attr($city); ?>_stars" style="width:100%;">
                    <?php for ( $i = 5; $i >= 3; $i-- ) : ?>
                        <option value="<?php echo $i; ?>" <?php selected( $stars, $i ); ?>><?php echo $i; ?> Stars</option>
                    <?php endfor; ?>
                </select>
            </div>
            <div>
                <label style="display:block;font-weight:600;margin-bottom:4px;">Nights</label>
                <input type="number" name="re_hotel_<?php echo esc_attr($city); ?>_nights" value="<?php echo esc_attr($nights); ?>"
                    min="1" max="30" style="width:100%;" placeholder="4">
            </div>
            <div style="grid-column:1/-1;">
                <label style="display:block;font-weight:600;margin-bottom:4px;">Distance to Haram</label>
                <input type="text" name="re_hotel_<?php echo esc_attr($city); ?>_distance" value="<?php echo esc_attr($dist); ?>" style="width:100%;"
                    placeholder="e.g. 5-minute walk to Masjid al-Haram">
            </div>
            <div style="grid-column:1/-1;">
                <label style="display:block;font-weight:600;margin-bottom:4px;">Hotel Description</label>
                <textarea name="re_hotel_<?php echo esc_attr($city); ?>_description" rows="3" style="width:100%;"
                    placeholder="Brief description of the hotel amenities and features."><?php echo esc_textarea($desc); ?></textarea>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php
}

/* ========================================
   META BOX: TRANSPORTATION
   ======================================== */

function rawdah_mb_transportation( $post ) {
    $details = get_post_meta( $post->ID, 're_transportation_details', true );
    $type    = get_post_meta( $post->ID, 're_transportation_type', true );
    $airport = get_post_meta( $post->ID, 're_airport_info', true );
    ?>
    <div style="display:grid;gap:0.75rem;">
        <div>
            <label style="display:block;font-weight:600;margin-bottom:4px;">Transportation Type</label>
            <select name="re_transportation_type" style="width:100%;">
                <?php
                $types = array( 'private-bus' => 'Private Bus', 'private-van' => 'Private Van', 'haramain-train' => 'Haramain High-Speed Train', 'mixed' => 'Mixed (Bus + Train)' );
                foreach ( $types as $val => $label ) :
                ?>
                    <option value="<?php echo esc_attr($val); ?>" <?php selected( $type, $val ); ?>><?php echo esc_html($label); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label style="display:block;font-weight:600;margin-bottom:4px;">Airport & Transfer Info</label>
            <input type="text" name="re_airport_info" value="<?php echo esc_attr($airport); ?>" style="width:100%;"
                placeholder="e.g. Jeddah (JED) or Madinah (MED) — Airport pickup included">
        </div>
        <div>
            <label style="display:block;font-weight:600;margin-bottom:4px;">Transportation Details</label>
            <textarea name="re_transportation_details" rows="4" style="width:100%;"
                placeholder="Describe all transportation arrangements including airport pickup, intercity travel, and Ziyarat transportation."><?php echo esc_textarea($details); ?></textarea>
        </div>
    </div>
    <?php
}

/* ========================================
   META BOX: INCLUSIONS
   ======================================== */

function rawdah_mb_inclusions( $post ) {
    $inclusions = get_post_meta( $post->ID, 're_inclusions', true );
    $default = "Roundtrip airfare from the USA\n5-star hotel accommodations in Makkah and Madinah\nBreakfast daily\nGuided Umrah rituals\nZiyarat tours to sacred historical sites\nSaudi eVisa processing assistance\nGround transportation throughout the journey\n24/7 concierge support\nDual Jumu'ah experience (Makkah & Madinah)";
    ?>
    <label style="display:block;font-weight:600;margin-bottom:8px;">What's Included <small style="font-weight:400;color:#888;">(One item per line)</small></label>
    <textarea name="re_inclusions" rows="10" style="width:100%;font-family:monospace;font-size:0.85rem;"
        placeholder="<?php echo esc_attr($default); ?>"><?php echo esc_textarea( $inclusions ); ?></textarea>
    <p style="color:#888;font-size:0.8rem;margin:4px 0 0;">Each line will appear as a checkmark item on the package detail page.</p>
    <?php
}

/* ========================================
   META BOX: EXCLUSIONS
   ======================================== */

function rawdah_mb_exclusions( $post ) {
    $exclusions = get_post_meta( $post->ID, 're_exclusions', true );
    $default = "Personal expenses and shopping\nMeals beyond daily breakfast\nTravel insurance (strongly recommended)\nOptional add-on activities\nItems not listed in inclusions";
    ?>
    <label style="display:block;font-weight:600;margin-bottom:8px;">What's NOT Included <small style="font-weight:400;color:#888;">(One item per line)</small></label>
    <textarea name="re_exclusions" rows="6" style="width:100%;font-family:monospace;font-size:0.85rem;"
        placeholder="<?php echo esc_attr($default); ?>"><?php echo esc_textarea( $exclusions ); ?></textarea>
    <?php
}

/* ========================================
   META BOX: ITINERARY
   ======================================== */

function rawdah_mb_itinerary( $post ) {
    $itinerary = get_post_meta( $post->ID, 're_itinerary', true );
    ?>
    <label style="display:block;font-weight:600;margin-bottom:8px;">
        Itinerary <small style="font-weight:400;color:#888;">Format: Day 1 Title | Day description. One day per line.</small>
    </label>
    <textarea name="re_itinerary" rows="12" style="width:100%;font-family:monospace;font-size:0.85rem;"
        placeholder="Day 1: Departure | Board your flight and prepare for your spiritual journey.&#10;Day 2: Arrival in Madinah | Arrive, check in, and settle into your hotel near Masjid an-Nabawi.&#10;Day 3: Madinah Ziyarat | Guided visits to historic sites including Masjid Quba, Mount Uhud, and more.&#10;Day 4: Jumu'ah in Madinah | Attend Friday prayer at Masjid an-Nabawi.&#10;Day 5: Travel to Makkah | Transfer by private transport or Haramain Train.&#10;Day 6: Umrah | Perform Umrah with our experienced guide.&#10;Day 7: Makkah Ziyarat | Visit the Cave of Hira, Jabal ar-Rahmah, and other sacred sites.&#10;Day 8: Jumu'ah in Makkah | Attend Friday prayer at Masjid al-Haram.&#10;Day 9: Free Day | Rest, worship, and personal reflection.&#10;Day 10: Return Home | Transfer to airport and farewell."><?php echo esc_textarea($itinerary); ?></textarea>
    <?php
}

/* ========================================
   META BOX: VISA
   ======================================== */

function rawdah_mb_visa( $post ) {
    $info     = get_post_meta( $post->ID, 're_visa_info', true );
    $included = get_post_meta( $post->ID, 're_visa_included', true );
    ?>
    <div style="display:grid;gap:0.75rem;">
        <div style="display:flex;align-items:center;gap:0.5rem;">
            <input type="checkbox" id="re_visa_included" name="re_visa_included" value="1" <?php checked($included, '1'); ?>>
            <label for="re_visa_included" style="font-weight:600;">eVisa Assistance Included in Package</label>
        </div>
        <div>
            <label style="display:block;font-weight:600;margin-bottom:4px;">Visa Information / Notes</label>
            <textarea name="re_visa_info" rows="4" style="width:100%;"
                placeholder="Saudi eVisa processing is included in this package. Our team handles all documentation and submission. Processing typically takes 3-5 business days."><?php echo esc_textarea($info); ?></textarea>
        </div>
    </div>
    <?php
}

/* ========================================
   META BOX: STATUS
   ======================================== */

function rawdah_mb_status( $post ) {
    $status   = get_post_meta( $post->ID, 're_package_status', true ) ?: 'open';
    $featured = get_post_meta( $post->ID, 're_package_featured', true );
    $deposit  = get_post_meta( $post->ID, 're_deposit_amount', true );
    ?>
    <div style="display:grid;gap:1rem;">
        <div>
            <label style="display:block;font-weight:600;margin-bottom:6px;">Booking Status</label>
            <?php
            $statuses = array(
                'open'        => array( 'Open — Accepting Bookings', '#27ae60' ),
                'coming-soon' => array( 'Coming Soon', '#3498db' ),
                'closed'      => array( 'Closed — Bookings Ended', '#e67e22' ),
                'sold-out'    => array( 'Sold Out', '#e74c3c' ),
            );
            foreach ( $statuses as $val => list($label, $color) ) :
            ?>
                <label style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.5rem;cursor:pointer;">
                    <input type="radio" name="re_package_status" value="<?php echo esc_attr($val); ?>" <?php checked($status, $val); ?>>
                    <span style="display:inline-flex;align-items:center;gap:0.4rem;">
                        <span style="width:10px;height:10px;border-radius:50%;background:<?php echo esc_attr($color); ?>;display:inline-block;"></span>
                        <?php echo esc_html($label); ?>
                    </span>
                </label>
            <?php endforeach; ?>
        </div>
        <div style="border-top:1px solid #e5e5e5;padding-top:1rem;">
            <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;">
                <input type="checkbox" name="re_package_featured" value="1" <?php checked($featured, '1'); ?>>
                <span style="font-weight:600;">⭐ Feature on Homepage</span>
            </label>
            <p style="color:#888;font-size:0.8rem;margin:4px 0 0;">Shows in the Featured Package section on the homepage.</p>
        </div>
        <div style="border-top:1px solid #e5e5e5;padding-top:1rem;">
            <label style="display:block;font-weight:600;margin-bottom:4px;">Deposit Amount ($)</label>
            <input type="number" name="re_deposit_amount" value="<?php echo esc_attr($deposit); ?>" min="0" step="1" style="width:100%;" placeholder="500">
            <p style="color:#888;font-size:0.8rem;margin:4px 0 0;">Required deposit to secure a booking. Leave blank to use default.</p>
        </div>
    </div>
    <?php
}

/* ========================================
   SAVE META BOX DATA
   ======================================== */

add_action( 'save_post_umrah_package', 'rawdah_save_package_meta' );

function rawdah_save_package_meta( $post_id ) {
    // Security checks
    if ( ! isset( $_POST['re_package_nonce'] ) ) return;
    if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['re_package_nonce'] ) ), 're_package_meta' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    // Text fields
    $text_fields = array(
        're_package_subtitle', 're_package_duration', 're_package_group_size',
        're_package_start_date', 're_package_end_date',
        're_hotel_makkah_name', 're_hotel_makkah_distance', 're_hotel_makkah_nights',
        're_hotel_madinah_name', 're_hotel_madinah_distance', 're_hotel_madinah_nights',
        're_transportation_type', 're_airport_info',
        're_package_status', 're_early_bird_deadline',
    );

    foreach ( $text_fields as $field ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta( $post_id, $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
        }
    }

    // Textarea fields
    $textarea_fields = array(
        're_package_highlights', 're_hotel_makkah_description', 're_hotel_madinah_description',
        're_transportation_details', 're_inclusions', 're_exclusions', 're_itinerary', 're_visa_info',
    );

    foreach ( $textarea_fields as $field ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta( $post_id, $field, sanitize_textarea_field( wp_unslash( $_POST[ $field ] ) ) );
        }
    }

    // Number fields
    $number_fields = array(
        're_price_quad', 're_price_triple', 're_price_double',
        're_price_early_bird_quad', 're_price_early_bird_triple', 're_price_early_bird_double',
        're_hotel_makkah_stars', 're_hotel_madinah_stars', 're_deposit_amount',
    );

    foreach ( $number_fields as $field ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta( $post_id, $field, floatval( $_POST[ $field ] ) );
        }
    }

    // Checkboxes
    update_post_meta( $post_id, 're_package_featured', isset( $_POST['re_package_featured'] ) ? '1' : '0' );
    update_post_meta( $post_id, 're_visa_included',    isset( $_POST['re_visa_included'] )    ? '1' : '0' );
}

/* ========================================
   ADMIN LIST COLUMNS
   ======================================== */

add_filter( 'manage_umrah_package_posts_columns', 'rawdah_package_columns' );

function rawdah_package_columns( $columns ) {
    $new = array();
    foreach ( $columns as $key => $val ) {
        $new[ $key ] = $val;
        if ( $key === 'title' ) {
            $new['re_dates']    = '📅 Dates';
            $new['re_price']    = '💰 From (Quad)';
            $new['re_status']   = '⚙️ Status';
            $new['re_featured'] = '⭐ Featured';
        }
    }
    unset( $new['date'] );
    $new['date'] = 'Added';
    return $new;
}

add_action( 'manage_umrah_package_posts_custom_column', 'rawdah_package_column_content', 10, 2 );

function rawdah_package_column_content( $column, $post_id ) {
    switch ( $column ) {
        case 're_dates':
            $start = get_post_meta( $post_id, 're_package_start_date', true );
            $end   = get_post_meta( $post_id, 're_package_end_date', true );
            if ( $start ) echo esc_html( gmdate( 'M j, Y', strtotime( $start ) ) );
            if ( $end ) echo '<br><span style="color:#888;font-size:0.8rem;">to ' . esc_html( gmdate( 'M j, Y', strtotime( $end ) ) ) . '</span>';
            if ( ! $start ) echo '<span style="color:#888;">—</span>';
            break;

        case 're_price':
            $quad = get_post_meta( $post_id, 're_price_quad', true );
            if ( $quad ) echo '<strong style="color:#0A6847;">$' . esc_html( number_format( (float)$quad ) ) . '</strong>';
            else echo '<span style="color:#888;">—</span>';
            break;

        case 're_status':
            $status = get_post_meta( $post_id, 're_package_status', true ) ?: 'open';
            $colors = array( 'open'=>'#27ae60','coming-soon'=>'#3498db','closed'=>'#e67e22','sold-out'=>'#e74c3c' );
            $labels = array( 'open'=>'Open','coming-soon'=>'Coming Soon','closed'=>'Closed','sold-out'=>'Sold Out' );
            printf(
                '<span style="background:%s;color:white;padding:2px 8px;border-radius:12px;font-size:0.75rem;font-weight:600;">%s</span>',
                esc_attr( $colors[ $status ] ?? '#888' ),
                esc_html( $labels[ $status ] ?? $status )
            );
            break;

        case 're_featured':
            $featured = get_post_meta( $post_id, 're_package_featured', true );
            echo $featured ? '<span style="color:#C5A572;font-size:1.2rem;">⭐</span>' : '<span style="color:#ccc;">—</span>';
            break;
    }
}

/* ========================================
   HELPER FUNCTIONS
   ======================================== */

/**
 * Get all meta for a package post as an array.
 */
function rawdah_get_package_meta( $post_id ) {
    $fields = array(
        'subtitle', 'start_date', 'end_date', 'duration', 'group_size', 'highlights',
        'hotel_makkah_name', 'hotel_makkah_stars', 'hotel_makkah_distance', 'hotel_makkah_description', 'hotel_makkah_nights',
        'hotel_madinah_name', 'hotel_madinah_stars', 'hotel_madinah_distance', 'hotel_madinah_description', 'hotel_madinah_nights',
        'transportation_type', 'transportation_details', 'airport_info',
        'price_quad', 'price_triple', 'price_double',
        'price_early_bird_quad', 'price_early_bird_triple', 'price_early_bird_double',
        'early_bird_deadline', 'deposit_amount',
        'inclusions', 'exclusions', 'itinerary', 'visa_info', 'visa_included',
        'package_status', 'package_featured',
    );

    $meta = array();
    foreach ( $fields as $field ) {
        $meta[ $field ] = get_post_meta( $post_id, "re_{$field}", true );
    }
    return $meta;
}

/**
 * Format a price value with $ and commas.
 */
function rawdah_format_price( $price ) {
    if ( ! $price ) return '';
    return '$' . number_format( (float) $price, 0, '.', ',' );
}

/**
 * Return HTML badge for package status.
 */
function rawdah_get_status_badge( $status ) {
    $config = array(
        'open'        => array( 'Accepting Bookings', 're-badge--success', '●' ),
        'coming-soon' => array( 'Coming Soon',        're-badge--info',    '◐' ),
        'closed'      => array( 'Closed',             're-badge--warning', '○' ),
        'sold-out'    => array( 'Sold Out',            're-badge--danger',  '✕' ),
    );
    $cfg = $config[ $status ] ?? $config['open'];
    return sprintf(
        '<span class="re-badge %s"><span class="re-badge__dot">%s</span> %s</span>',
        esc_attr( $cfg[1] ),
        esc_html( $cfg[2] ),
        esc_html( $cfg[0] )
    );
}

/**
 * Query upcoming packages ordered by start date.
 */
function rawdah_get_upcoming_packages( $limit = 3 ) {
    return new WP_Query( array(
        'post_type'      => 'umrah_package',
        'posts_per_page' => $limit,
        'post_status'    => 'publish',
        'meta_key'       => 're_package_start_date',
        'orderby'        => 'meta_value',
        'order'          => 'ASC',
    ) );
}

/**
 * Query the featured package.
 */
function rawdah_get_featured_package() {
    $query = new WP_Query( array(
        'post_type'      => 'umrah_package',
        'posts_per_page' => 1,
        'post_status'    => 'publish',
        'meta_query'     => array(
            array(
                'key'   => 're_package_featured',
                'value' => '1',
            ),
        ),
    ) );
    return $query->have_posts() ? $query : null;
}

/**
 * Get star HTML for hotel ratings.
 */
function rawdah_get_stars( $count ) {
    $count = absint( $count );
    $html  = '';
    for ( $i = 0; $i < $count; $i++ ) {
        $html .= '<span class="re-star">★</span>';
    }
    return $html;
}

/**
 * Format package date range nicely.
 */
function rawdah_format_dates( $start, $end ) {
    if ( ! $start ) return '';
    $start_ts = strtotime( $start );
    $end_ts   = $end ? strtotime( $end ) : null;

    if ( $end_ts && gmdate( 'Y', $start_ts ) === gmdate( 'Y', $end_ts ) ) {
        if ( gmdate( 'M', $start_ts ) === gmdate( 'M', $end_ts ) ) {
            return gmdate( 'M j', $start_ts ) . ' – ' . gmdate( 'j, Y', $end_ts );
        }
        return gmdate( 'M j', $start_ts ) . ' – ' . gmdate( 'M j, Y', $end_ts );
    }
    return gmdate( 'M j, Y', $start_ts ) . ( $end_ts ? ' – ' . gmdate( 'M j, Y', $end_ts ) : '' );
}
