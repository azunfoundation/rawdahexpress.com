<?php
/**
 * Rawdah Express — Footer Template
 *
 * Luxury 4-column footer with pre-footer CTA, newsletter signup,
 * dynamic package links, contact info, and floating WhatsApp button.
 *
 * @package    Rawdah_Express
 * @author     Rawdah Express, LLC
 * @copyright  2026 Rawdah Express, LLC
 * @version    1.0.0
 */

defined( 'ABSPATH' ) || exit;
?>

</main><!-- /.re-main -->

<!-- ========== FOOTER ========== -->
<footer class="re-footer" role="contentinfo">

    <!-- Pre-Footer CTA Band with Newsletter -->
    <div class="re-footer__cta-band">
        <div class="re-container">
            <div class="re-footer__cta-grid">
                <div class="re-footer__cta-content">
                    <h3 class="re-footer__cta-title">Ready to Begin Your Sacred Journey?</h3>
                    <p class="re-footer__cta-text">
                        Book your Umrah package today and experience a spiritually enriching pilgrimage
                        with premium accommodations, expert guidance, and seamless logistics.
                    </p>
                    <a href="<?php echo esc_url( home_url( '/book-now' ) ); ?>" class="re-btn re-btn--secondary re-btn--lg">
                        Start Booking
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                </div>
                <div class="re-footer__cta-newsletter">
                    <h4 class="re-footer__cta-newsletter-title">Stay Updated</h4>
                    <p class="re-footer__cta-newsletter-text">Get the latest Umrah packages and exclusive offers delivered to your inbox.</p>
                    <form class="re-newsletter" id="newsletter-form" novalidate>
                        <div class="re-newsletter__field">
                            <input type="email"
                                   class="re-newsletter__input"
                                   name="email"
                                   placeholder="Enter your email address"
                                   required
                                   aria-label="<?php esc_attr_e( 'Email address for newsletter', 'rawdah-express' ); ?>">
                            <button type="submit" class="re-newsletter__btn" aria-label="<?php esc_attr_e( 'Subscribe', 'rawdah-express' ); ?>">
                                <span class="re-newsletter__btn-text">Subscribe</span>
                                <svg class="re-newsletter__btn-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                            </button>
                        </div>
                        <div class="re-newsletter__message" id="newsletter-message" aria-live="polite"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Footer -->
    <div class="re-footer__main">
        <div class="re-container">
            <div class="re-footer__grid">

                <!-- Column 1: About -->
                <div class="re-footer__col re-footer__col--about">
                    <div class="re-footer__logo">
                        <?php
                        $custom_logo_id = get_theme_mod( 'custom_logo' );
                        if ( $custom_logo_id ) {
                            echo wp_get_attachment_image(
                                $custom_logo_id,
                                'medium',
                                false,
                                array(
                                    'class' => 're-footer__logo-img',
                                    'alt'   => esc_attr( get_bloginfo( 'name' ) ),
                                )
                            );
                        } else {
                            ?>
                            <span class="re-footer__logo-text">Rawdah Express</span>
                            <?php
                        }
                        ?>
                    </div>
                    <p class="re-footer__about-text">
                        Rawdah Express is a boutique Umrah service provider dedicated to organizing
                        seamless, personalized, and spiritually fulfilling journeys. We elevate your
                        pilgrimage with premium accommodations and expert guidance.
                    </p>
                    <div class="re-footer__social">
                        <?php rawdah_social_links(); ?>
                    </div>
                </div>

                <!-- Column 2: Quick Links -->
                <div class="re-footer__col">
                    <h4 class="re-footer__heading">Quick Links</h4>
                    <ul class="re-footer__links">
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="re-footer__link">Home</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="re-footer__link">About Us</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/umrah-packages' ) ); ?>" class="re-footer__link">Umrah Packages</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/reviews' ) ); ?>" class="re-footer__link">Reviews</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/faq' ) ); ?>" class="re-footer__link">FAQ</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="re-footer__link">Contact</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/book-now' ) ); ?>" class="re-footer__link re-footer__link--cta">Book Now</a></li>
                    </ul>
                </div>

                <!-- Column 3: Our Packages (dynamic) -->
                <div class="re-footer__col">
                    <h4 class="re-footer__heading">Our Packages</h4>
                    <ul class="re-footer__links">
                        <?php
                        $footer_packages = new WP_Query( array(
                            'post_type'      => 'umrah_package',
                            'posts_per_page' => 6,
                            'meta_key'       => 're_package_start_date',
                            'orderby'        => 'meta_value',
                            'order'          => 'ASC',
                            'meta_query'     => array(
                                array(
                                    'key'     => 're_package_status',
                                    'value'   => array( 'open', 'coming_soon' ),
                                    'compare' => 'IN',
                                ),
                            ),
                        ) );

                        if ( $footer_packages->have_posts() ) :
                            while ( $footer_packages->have_posts() ) :
                                $footer_packages->the_post();
                                ?>
                                <li>
                                    <a href="<?php the_permalink(); ?>" class="re-footer__link">
                                        <?php echo esc_html( get_the_title() ); ?>
                                    </a>
                                </li>
                                <?php
                            endwhile;
                            wp_reset_postdata();
                        else :
                            ?>
                            <li><span class="re-footer__link re-footer__link--muted">Packages coming soon</span></li>
                            <?php
                        endif;
                        ?>
                    </ul>
                </div>

                <!-- Column 4: Contact Us -->
                <div class="re-footer__col">
                    <h4 class="re-footer__heading">Contact Us</h4>
                    <ul class="re-footer__contact-list">
                        <li class="re-footer__contact-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                            <a href="tel:<?php echo esc_attr( RAWDAH_PHONE_RAW ); ?>" class="re-footer__contact-link">
                                <?php echo esc_html( RAWDAH_PHONE ); ?>
                            </a>
                        </li>
                        <li class="re-footer__contact-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            <a href="mailto:<?php echo esc_attr( RAWDAH_EMAIL ); ?>" class="re-footer__contact-link">
                                <?php echo esc_html( RAWDAH_EMAIL ); ?>
                            </a>
                        </li>
                        <li class="re-footer__contact-item re-footer__contact-item--address">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span class="re-footer__contact-text">
                                <?php echo esc_html( RAWDAH_ADDRESS ); ?>
                            </span>
                        </li>
                    </ul>

                    <!-- Business Hours -->
                    <div class="re-footer__hours">
                        <h5 class="re-footer__hours-title">Business Hours</h5>
                        <p class="re-footer__hours-text">Mon – Fri: 9:00 AM – 6:00 PM EST</p>
                        <p class="re-footer__hours-text">Sat: 10:00 AM – 4:00 PM EST</p>
                        <p class="re-footer__hours-text">Sun: Closed</p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Footer Bottom Bar -->
    <div class="re-footer__bottom">
        <div class="re-container re-footer__bottom-inner">
            <p class="re-footer__copyright">
                &copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php echo esc_html( RAWDAH_COMPANY ); ?> All rights reserved.
            </p>
            <nav class="re-footer__legal" aria-label="<?php esc_attr_e( 'Legal links', 'rawdah-express' ); ?>">
                <a href="<?php echo esc_url( home_url( '/privacy-policy' ) ); ?>" class="re-footer__legal-link">Privacy Policy</a>
                <span class="re-footer__legal-divider" aria-hidden="true">|</span>
                <a href="<?php echo esc_url( home_url( '/terms-and-conditions' ) ); ?>" class="re-footer__legal-link">Terms &amp; Conditions</a>
                <span class="re-footer__legal-divider" aria-hidden="true">|</span>
                <a href="<?php echo esc_url( home_url( '/refund-policy' ) ); ?>" class="re-footer__legal-link">Refund Policy</a>
            </nav>
        </div>
    </div>

</footer>

<!-- ========== FLOATING WHATSAPP BUTTON ========== -->
<?php rawdah_whatsapp_button(); ?>

<!-- ========== BACK TO TOP ========== -->
<button class="re-back-to-top" id="back-to-top" type="button" aria-label="<?php esc_attr_e( 'Back to top', 'rawdah-express' ); ?>">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
</button>

<?php wp_footer(); ?>
</body>
</html>
