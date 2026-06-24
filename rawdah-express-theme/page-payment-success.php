<?php
/**
 * Template Name: Payment Success
 *
 * Displayed after successful payment/booking confirmation.
 *
 * @package Rawdah_Express
 * @since 1.0.0
 */

get_header();

$booking_id = isset( $_GET['booking_id'] ) ? sanitize_text_field( wp_unslash( $_GET['booking_id'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>

<!-- ============================================
     PAGE HERO (minimal)
     ============================================ -->
<section class="re-page-hero re-page-hero--compact" style="background-image: url('<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-success.jpg' ) ); ?>');">
    <div class="re-page-hero__overlay"></div>
    <div class="re-container">
        <div class="re-page-hero__content">
            <h1 class="re-page-hero__title"><?php esc_html_e( 'Booking Confirmed', 'rawdah-express' ); ?></h1>
            <nav class="re-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'rawdah-express' ); ?>">
                <ol class="re-breadcrumbs__list">
                    <li class="re-breadcrumbs__item">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="re-breadcrumbs__link"><?php esc_html_e( 'Home', 'rawdah-express' ); ?></a>
                    </li>
                    <li class="re-breadcrumbs__item re-breadcrumbs__item--active">
                        <span class="re-breadcrumbs__current"><?php esc_html_e( 'Payment Success', 'rawdah-express' ); ?></span>
                    </li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- ============================================
     SUCCESS CONTENT
     ============================================ -->
<section class="re-section re-status-page">
    <div class="re-container re-container--narrow">
        <div class="re-status-page__card re-status-page__card--success" data-animate="fade-up">
            <!-- Success Icon -->
            <div class="re-status-page__icon re-status-page__icon--success">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>

            <h2 class="re-status-page__title"><?php esc_html_e( 'JazakAllahu Khairan!', 'rawdah-express' ); ?></h2>
            <p class="re-status-page__message"><?php esc_html_e( 'Your booking has been received and your payment is being processed. We are honored to be part of your sacred journey.', 'rawdah-express' ); ?></p>

            <?php if ( $booking_id ) : ?>
            <div class="re-status-page__booking-id">
                <span class="re-status-page__booking-label"><?php esc_html_e( 'Booking Reference:', 'rawdah-express' ); ?></span>
                <strong class="re-status-page__booking-number"><?php echo esc_html( $booking_id ); ?></strong>
            </div>
            <?php endif; ?>

            <!-- Next Steps -->
            <div class="re-status-page__steps">
                <h3 class="re-status-page__steps-title"><?php esc_html_e( 'What Happens Next?', 'rawdah-express' ); ?></h3>
                <ol class="re-status-page__steps-list">
                    <li>
                        <strong><?php esc_html_e( 'Confirmation Email', 'rawdah-express' ); ?></strong>
                        <span><?php esc_html_e( 'You will receive a confirmation email with your booking details shortly.', 'rawdah-express' ); ?></span>
                    </li>
                    <li>
                        <strong><?php esc_html_e( 'Team Contact', 'rawdah-express' ); ?></strong>
                        <span><?php esc_html_e( 'Our team will contact you within 24–48 hours to confirm your booking and discuss next steps.', 'rawdah-express' ); ?></span>
                    </li>
                    <li>
                        <strong><?php esc_html_e( 'Payment Verification', 'rawdah-express' ); ?></strong>
                        <span><?php esc_html_e( 'Once your payment is verified, your spot will be officially secured.', 'rawdah-express' ); ?></span>
                    </li>
                    <li>
                        <strong><?php esc_html_e( 'Travel Preparation', 'rawdah-express' ); ?></strong>
                        <span><?php esc_html_e( 'We will guide you through visa processing, travel preparation, and everything you need for your journey.', 'rawdah-express' ); ?></span>
                    </li>
                </ol>
            </div>

            <!-- Actions -->
            <div class="re-status-page__actions">
                <button type="button" class="re-btn re-btn--outline re-btn--lg" onclick="window.print();">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
                    <?php esc_html_e( 'Print Confirmation', 'rawdah-express' ); ?>
                </button>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="re-btn re-btn--primary re-btn--lg">
                    <?php esc_html_e( 'Return Home', 'rawdah-express' ); ?>
                </a>
            </div>

            <!-- Contact Info -->
            <div class="re-status-page__contact">
                <p><?php esc_html_e( 'Have questions about your booking?', 'rawdah-express' ); ?></p>
                <div class="re-status-page__contact-links">
                    <a href="tel:+15617107979">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>
                        <?php esc_html_e( '+1 (561) 710-7979', 'rawdah-express' ); ?>
                    </a>
                    <a href="mailto:info@rawdahexpress.com">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        <?php esc_html_e( 'info@rawdahexpress.com', 'rawdah-express' ); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
