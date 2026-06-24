<?php
/**
 * Template Name: Payment Failed
 *
 * Displayed when payment fails or booking cannot be processed.
 *
 * @package Rawdah_Express
 * @since 1.0.0
 */

get_header();

$error_code = isset( $_GET['error'] ) ? sanitize_text_field( wp_unslash( $_GET['error'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>

<!-- ============================================
     PAGE HERO (minimal)
     ============================================ -->
<section class="re-page-hero re-page-hero--compact" style="background-image: url('<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-error.jpg' ) ); ?>');">
    <div class="re-page-hero__overlay"></div>
    <div class="re-container">
        <div class="re-page-hero__content">
            <h1 class="re-page-hero__title"><?php esc_html_e( 'Payment Issue', 'rawdah-express' ); ?></h1>
            <nav class="re-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'rawdah-express' ); ?>">
                <ol class="re-breadcrumbs__list">
                    <li class="re-breadcrumbs__item">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="re-breadcrumbs__link"><?php esc_html_e( 'Home', 'rawdah-express' ); ?></a>
                    </li>
                    <li class="re-breadcrumbs__item re-breadcrumbs__item--active">
                        <span class="re-breadcrumbs__current"><?php esc_html_e( 'Payment Failed', 'rawdah-express' ); ?></span>
                    </li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- ============================================
     FAILURE CONTENT
     ============================================ -->
<section class="re-section re-status-page">
    <div class="re-container re-container--narrow">
        <div class="re-status-page__card re-status-page__card--error" data-animate="fade-up">
            <!-- Error Icon -->
            <div class="re-status-page__icon re-status-page__icon--error">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="15" y1="9" x2="9" y2="15"/>
                    <line x1="9" y1="9" x2="15" y2="15"/>
                </svg>
            </div>

            <h2 class="re-status-page__title"><?php esc_html_e( 'Payment Could Not Be Processed', 'rawdah-express' ); ?></h2>
            <p class="re-status-page__message"><?php esc_html_e( 'We were unable to process your payment. Don\'t worry — your booking information has been saved. Please try again or contact our team for assistance.', 'rawdah-express' ); ?></p>

            <?php if ( $error_code ) : ?>
            <div class="re-status-page__error-code">
                <span><?php esc_html_e( 'Error Reference:', 'rawdah-express' ); ?></span>
                <code><?php echo esc_html( $error_code ); ?></code>
            </div>
            <?php endif; ?>

            <!-- Common Issues -->
            <div class="re-status-page__help">
                <h3 class="re-status-page__help-title"><?php esc_html_e( 'Common Reasons for Payment Issues', 'rawdah-express' ); ?></h3>
                <ul class="re-status-page__help-list">
                    <li><?php esc_html_e( 'Incorrect payment details or account information', 'rawdah-express' ); ?></li>
                    <li><?php esc_html_e( 'Payment was sent to the wrong recipient', 'rawdah-express' ); ?></li>
                    <li><?php esc_html_e( 'Insufficient funds in your payment account', 'rawdah-express' ); ?></li>
                    <li><?php esc_html_e( 'Technical connection issue during submission', 'rawdah-express' ); ?></li>
                    <li><?php esc_html_e( 'Payment service temporary outage', 'rawdah-express' ); ?></li>
                </ul>
            </div>

            <!-- Actions -->
            <div class="re-status-page__actions">
                <a href="<?php echo esc_url( home_url( '/book-now/' ) ); ?>" class="re-btn re-btn--primary re-btn--lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                    <?php esc_html_e( 'Try Again', 'rawdah-express' ); ?>
                </a>
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="re-btn re-btn--outline re-btn--lg">
                    <?php esc_html_e( 'Contact Support', 'rawdah-express' ); ?>
                </a>
            </div>

            <!-- Urgent Contact -->
            <div class="re-status-page__contact">
                <p><?php esc_html_e( 'Need immediate help? Reach us directly:', 'rawdah-express' ); ?></p>
                <div class="re-status-page__contact-links">
                    <a href="tel:+15617107979">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>
                        <?php esc_html_e( '+1 (561) 710-7979', 'rawdah-express' ); ?>
                    </a>
                    <a href="mailto:info@rawdahexpress.com">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        <?php esc_html_e( 'info@rawdahexpress.com', 'rawdah-express' ); ?>
                    </a>
                    <a href="https://wa.me/15617107979" target="_blank" rel="noopener noreferrer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        <?php esc_html_e( 'WhatsApp', 'rawdah-express' ); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
