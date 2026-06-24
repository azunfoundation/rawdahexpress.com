<?php
/**
 * Template Name: Book Now
 * Multi-step booking form for Rawdah Express Umrah packages.
 * @package Rawdah_Express
 */
get_header();

/* Fetch open packages for step 1 */
$open_packages = new WP_Query( array(
    'post_type'      => 'umrah_package',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'meta_query'     => array(
        array( 'key' => 're_package_status', 'value' => 'open', 'compare' => '=' ),
    ),
    'meta_key'  => 're_package_start_date',
    'orderby'   => 'meta_value',
    'order'     => 'ASC',
) );
?>

<!-- PAGE HERO -->
<section class="re-page-hero">
    <div class="re-container re-page-hero__content">
        <span class="re-page-hero__label">Begin Your Journey</span>
        <h1 class="re-page-hero__title">Book Your Umrah Package</h1>
        <p class="re-page-hero__subtitle">Complete the form below to secure your spot. Our team will confirm your booking within 24–48 hours.</p>
    </div>
</section>

<!-- BOOKING SECTION -->
<section class="re-section" style="background:#F8F9FA;">
    <div class="re-container">
        <div class="re-booking-wrapper">

            <!-- STEP INDICATOR -->
            <div class="re-steps re-animate" id="booking-steps">
                <?php
                $steps = array('Select Package','Room Type','Your Info','Summary','Payment','Confirmation');
                foreach ( $steps as $i => $label ) :
                    $num = $i + 1;
                ?>
                    <div class="re-step" data-step-indicator="<?php echo $num; ?>">
                        <div class="re-step__number"><?php echo $num; ?></div>
                        <span class="re-step__label"><?php echo esc_html($label); ?></span>
                    </div>
                    <?php if ( $num < count($steps) ) : ?>
                        <div class="re-steps__line"></div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <!-- BOOKING FORM -->
            <form id="booking-form" class="re-booking-form" novalidate>
                <?php wp_nonce_field( 'rawdah_nonce', 'nonce' ); ?>

                <!-- ============ STEP 1: SELECT PACKAGE ============ -->
                <div class="re-booking-step" data-step="1" style="display:block;">
                    <div class="re-booking-step__header">
                        <h2>Select Your Package</h2>
                        <p>Choose the Umrah journey that's right for you and your family.</p>
                    </div>

                    <?php if ( $open_packages->have_posts() ) : ?>
                        <div class="re-booking-packages-grid">
                            <?php while ( $open_packages->have_posts() ) : $open_packages->the_post();
                                $meta      = rawdah_get_package_meta( get_the_ID() );
                                $dates     = rawdah_format_dates( $meta['start_date'], $meta['end_date'] );
                                $price     = rawdah_format_price( $meta['price_quad'] );
                                $thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'package-card' ) ?: get_template_directory_uri() . '/images/package-placeholder.jpg';
                            ?>
                                <label class="re-booking-package re-hover-lift"
                                    data-package-id="<?php echo get_the_ID(); ?>"
                                    data-package-name="<?php echo esc_attr( get_the_title() ); ?>"
                                    data-price-quad="<?php echo esc_attr( $meta['price_quad'] ); ?>"
                                    data-price-triple="<?php echo esc_attr( $meta['price_triple'] ); ?>"
                                    data-price-double="<?php echo esc_attr( $meta['price_double'] ); ?>">
                                    <input type="radio" name="package_id" value="<?php echo get_the_ID(); ?>" style="display:none;">
                                    <div class="re-booking-package__image">
                                        <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                                        <?php echo rawdah_get_status_badge('open'); ?>
                                    </div>
                                    <div class="re-booking-package__info">
                                        <h3 class="re-booking-package__title"><?php the_title(); ?></h3>
                                        <?php if ( $dates ) : ?>
                                            <p class="re-booking-package__dates">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                                <?php echo esc_html($dates); ?>
                                            </p>
                                        <?php endif; ?>
                                        <?php if ( $meta['duration'] ) : ?>
                                            <p class="re-booking-package__duration">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                                <?php echo esc_html($meta['duration']); ?>
                                            </p>
                                        <?php endif; ?>
                                        <p class="re-booking-package__price">
                                            <span class="re-booking-package__price-label">Starting from</span>
                                            <strong><?php echo esc_html($price); ?></strong>
                                            <span class="re-booking-package__price-note">/person</span>
                                        </p>
                                    </div>
                                    <div class="re-booking-package__check">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                    </div>
                                </label>
                            <?php endwhile; wp_reset_postdata(); ?>
                        </div>

                        <p style="text-align:center;margin-top:1.5rem;font-size:.9rem;color:#7A7A8A;">
                            Don't see the package you want? <a href="/contact" style="color:#0A6847;font-weight:600;">Contact us</a> for custom arrangements.
                        </p>

                    <?php else : ?>
                        <div class="re-booking-empty">
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#C5A572" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            <h3>No Packages Currently Open</h3>
                            <p>New packages will be announced soon. Please check back or contact us to be notified when booking opens.</p>
                            <a href="/contact" class="re-btn re-btn--primary">Contact Us</a>
                        </div>
                    <?php endif; ?>

                    <div class="re-booking-step__actions" style="justify-content:flex-end;">
                        <button type="button" class="re-btn re-btn--primary re-btn--large" data-step-next>
                            Continue
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 6 15 12 9 18"/></svg>
                        </button>
                    </div>
                </div>

                <!-- ============ STEP 2: ROOM TYPE ============ -->
                <div class="re-booking-step" data-step="2" style="display:none;">
                    <div class="re-booking-step__header">
                        <h2>Choose Your Room Type</h2>
                        <p>Select the occupancy that best suits your group. Prices shown are per person.</p>
                    </div>
                    <div class="re-booking-rooms-grid">
                        <?php
                        $rooms = array(
                            'quad'   => array('Quad','4 per room','Most economical option. Share a room with up to 3 other travelers. Ideal for groups, solo travelers, or those seeking the best value.','<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--re-color-primary);"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>'),
                            'triple' => array('Triple','3 per room','A balanced option for small groups or families of 3. Comfortable accommodations with a great balance of privacy and value.','<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--re-color-primary);"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><circle cx="19" cy="11" r="2"/></svg>'),
                            'double' => array('Double','2 per room','Perfect for couples or friends. Private room for two with full amenities and maximum comfort.','<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--re-color-primary);"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>'),
                        );
                        foreach ( $rooms as $type => $info ) :
                        ?>
                            <label class="re-booking-room re-hover-lift" data-room-type="<?php echo esc_attr($type); ?>">
                                <input type="radio" name="room_type" value="<?php echo esc_attr($type); ?>" style="display:none;">
                                <div class="re-booking-room__icon"><?php echo $info[3]; ?></div>
                                <h3 class="re-booking-room__type"><?php echo esc_html($info[0]); ?></h3>
                                <p class="re-booking-room__occupancy"><?php echo esc_html($info[1]); ?></p>
                                <p class="re-booking-room__desc"><?php echo esc_html($info[2]); ?></p>
                                <div class="re-booking-room__price">—</div>
                                <span class="re-booking-room__price-label">per person</span>
                                <div class="re-booking-room__check">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <div class="re-booking-step__actions">
                        <button type="button" class="re-btn re-btn--outline" data-step-prev>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
                            Back
                        </button>
                        <button type="button" class="re-btn re-btn--primary re-btn--large" data-step-next>
                            Continue
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 6 15 12 9 18"/></svg>
                        </button>
                    </div>
                </div>

                <!-- ============ STEP 3: TRAVELER INFO ============ -->
                <div class="re-booking-step" data-step="3" style="display:none;">
                    <div class="re-booking-step__header">
                        <h2>Traveler Information</h2>
                        <p>Please provide your details so we can prepare your booking.</p>
                    </div>
                    <div class="re-booking-info-grid">
                        <div class="re-form-group">
                            <label class="re-form-label" for="full-name">Full Name <span style="color:#DC3545;">*</span></label>
                            <input type="text" id="full-name" name="full_name" class="re-form-input" placeholder="As it appears on your passport" required autocomplete="name">
                        </div>
                        <div class="re-form-group">
                            <label class="re-form-label" for="email">Email Address <span style="color:#DC3545;">*</span></label>
                            <input type="email" id="email" name="email" class="re-form-input" placeholder="your@email.com" required autocomplete="email">
                        </div>
                        <div class="re-form-group">
                            <label class="re-form-label" for="phone">Phone Number <span style="color:#DC3545;">*</span></label>
                            <input type="tel" id="phone" name="phone" class="re-form-input" placeholder="+1 (555) 000-0000" required autocomplete="tel">
                        </div>
                        <div class="re-form-group">
                            <label class="re-form-label" for="num-travelers">Number of Travelers <span style="color:#DC3545;">*</span></label>
                            <input type="number" id="num-travelers" name="num_travelers" class="re-form-input" value="1" min="1" max="50" required>
                        </div>
                        <div class="re-form-group" style="grid-column:1/-1;">
                            <label class="re-form-label" for="address">Home Address</label>
                            <textarea id="address" name="address" class="re-form-input" rows="2" placeholder="Street, City, State, ZIP" autocomplete="street-address"></textarea>
                        </div>
                        <div class="re-form-group" style="grid-column:1/-1;">
                            <label class="re-form-label" for="special-notes">Special Notes / Requests</label>
                            <textarea id="special-notes" name="special_notes" class="re-form-input" rows="3" placeholder="Any dietary requirements, special requests, or additional information..."></textarea>
                        </div>
                        <div class="re-form-group" style="grid-column:1/-1;">
                            <label class="re-form-label">Accessibility & Special Needs</label>
                            <p style="font-size:.85rem;color:#7A7A8A;margin-bottom:.75rem;">Please check all that apply so we can make appropriate arrangements.</p>
                            <div class="re-accessibility-grid">
                                <?php
                                $needs = array(
                                    'wheelchair' => 'Wheelchair / Mobility Assistance',
                                    'hearing'    => 'Hearing Assistance',
                                    'visual'     => 'Visual Assistance',
                                    'medical'    => 'Medical Condition Support',
                                    'other'      => 'Other Special Needs',
                                );
                                foreach ( $needs as $val => $label ) :
                                ?>
                                    <label class="re-form-checkbox-label">
                                        <input type="checkbox" name="accessibility[]" value="<?php echo esc_attr($label); ?>" class="re-form-checkbox">
                                        <span><?php echo esc_html($label); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div class="re-booking-step__actions">
                        <button type="button" class="re-btn re-btn--outline" data-step-prev>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
                            Back
                        </button>
                        <button type="button" class="re-btn re-btn--primary re-btn--large" data-step-next>
                            Review Summary
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 6 15 12 9 18"/></svg>
                        </button>
                    </div>
                </div>

                <!-- ============ STEP 4: SUMMARY ============ -->
                <div class="re-booking-step" data-step="4" style="display:none;">
                    <div class="re-booking-step__header">
                        <h2>Booking Summary</h2>
                        <p>Please review your details before confirming.</p>
                    </div>
                    <div class="re-booking-summary"><!-- Populated by JS --></div>
                    <div class="re-form-group" style="margin-top:1.5rem;">
                        <label class="re-form-checkbox-label re-form-checkbox-label--large">
                            <input type="checkbox" id="agree-terms" name="agree_terms" value="1" class="re-form-checkbox">
                            <span>I have read and agree to the <a href="/terms-and-conditions" target="_blank" style="color:#0A6847;font-weight:600;">Terms &amp; Conditions</a> of Rawdah Express, LLC.</span>
                        </label>
                    </div>
                    <div class="re-booking-step__actions">
                        <button type="button" class="re-btn re-btn--outline" data-step-prev>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
                            Back
                        </button>
                        <button type="button" class="re-btn re-btn--primary re-btn--large" data-step-next>
                            Proceed to Payment
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 6 15 12 9 18"/></svg>
                        </button>
                    </div>
                </div>

                <!-- ============ STEP 5: PAYMENT ============ -->
                <div class="re-booking-step" data-step="5" style="display:none;">
                    <div class="re-booking-step__header">
                        <h2>Select Payment Method</h2>
                        <p>Choose your preferred payment method. Your booking will be confirmed once payment is received.</p>
                    </div>
                    <div class="re-booking-payment-grid">
                        <?php
                        $methods = array(
                            'zelle'   => array('Zelle','Instant transfer via Zelle. Send to info@rawdahexpress.com','#6C35DE','<svg width="28" height="28" viewBox="0 0 50 50" fill="none"><rect width="50" height="50" rx="25" fill="#6C35DE"/><path d="M14 33l14-16H16m4 16h14L20 17" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>'),
                            'cashapp' => array('Cash App','Send via Cash App. Contact us for our $Cashtag.','#00D632','<svg width="28" height="28" viewBox="0 0 50 50" fill="none"><rect width="50" height="50" rx="25" fill="#00D632"/><text x="25" y="33" text-anchor="middle" fill="white" font-size="22" font-weight="bold" font-family="Arial">$</text></svg>'),
                            'venmo'   => array('Venmo','Send via Venmo. Contact us for our Venmo username.','#3D95CE','<svg width="28" height="28" viewBox="0 0 50 50" fill="none"><rect width="50" height="50" rx="25" fill="#3D95CE"/><path d="M13 17c1.5 2.5 2.5 5.5 3.5 10L26 17c1 1.5 1.5 3.5 2 5.5L31 17h6l-8 16h-6.5c-1-4-2-7-3.5-10.5L13 17z" fill="white"/></svg>'),
                            'check'   => array('Check / Money Order','Mail to Rawdah Express LLC. Include your name and package on the memo.','#4A4A5A','<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><rect x="2" y="6" width="20" height="13" rx="2"/><path d="M6 10h.01M10 10h8M6 14h4"/></svg>'),
                        );
                        foreach ( $methods as $val => $m ) :
                        ?>
                            <label class="re-booking-payment re-hover-lift" data-payment-method="<?php echo esc_attr($val); ?>">
                                <input type="radio" name="payment_method" value="<?php echo esc_attr($val); ?>" style="display:none;">
                                <div class="re-booking-payment__icon"><?php echo $m[3]; ?></div>
                                <div class="re-booking-payment__info">
                                    <strong class="re-booking-payment__name"><?php echo esc_html($m[0]); ?></strong>
                                    <p class="re-booking-payment__desc"><?php echo esc_html($m[1]); ?></p>
                                </div>
                                <div class="re-booking-payment__check">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <!-- Payment instructions (populated by JS) -->
                    <div class="re-payment-instructions" style="display:none;"></div>

                    <!-- Stripe placeholder -->
                    <div class="re-stripe-placeholder">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                        <span>Credit/Debit card payments coming soon via Stripe.</span>
                    </div>

                    <div class="re-booking-step__actions">
                        <button type="button" class="re-btn re-btn--outline" data-step-prev>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
                            Back
                        </button>
                        <button type="button" id="confirm-booking" class="re-btn re-btn--secondary re-btn--large">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            Submit Booking Request
                        </button>
                    </div>
                </div>

                <!-- ============ STEP 6: CONFIRMATION ============ -->
                <div class="re-booking-step" data-step="6" style="display:none;">
                    <div class="re-booking-confirmation"><!-- Populated by JS --></div>
                </div>

            </form><!-- /booking-form -->
        </div><!-- /booking-wrapper -->

        <!-- BOOKING TRUST STRIP -->
        <div class="re-booking-trust re-animate re-animate--delay-2">
            <?php
            $trusts = array(
                array('<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--re-color-secondary);"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>','Secure Booking','Your data is protected'),
                array('<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--re-color-secondary);"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>','24/7 Support','+1 (561) 710-7979'),
                array('<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--re-color-secondary);"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>','Quick Response','Within 24–48 hours'),
                array('<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--re-color-secondary);"><polyline points="20 6 9 17 4 12"/></svg>','No Hidden Fees','Transparent pricing'),
            );
            foreach ( $trusts as $t ) :
            ?>
                <div class="re-booking-trust__item">
                    <span class="re-booking-trust__icon"><?php echo $t[0]; ?></span>
                    <div>
                        <strong><?php echo esc_html($t[1]); ?></strong>
                        <span><?php echo esc_html($t[2]); ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
