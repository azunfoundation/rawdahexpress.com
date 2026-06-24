<?php
/**
 * Template Name: FAQ
 *
 * Frequently Asked Questions page for Rawdah Express.
 * Organized by category with accessible accordion panels.
 *
 * @package Rawdah_Express
 * @since 1.0.0
 */

get_header();

/**
 * FAQ data organized by category.
 * Each category has an icon (SVG), title, and array of Q&A pairs.
 */
$faq_categories = array(
    'general' => array(
        'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
        'title' => __( 'General Information', 'rawdah-express' ),
        'items' => array(
            array(
                'q' => __( 'What is Rawdah Express?', 'rawdah-express' ),
                'a' => __( 'Rawdah Express is a boutique Umrah service provider based in West Palm Beach, Florida, founded in 2026. We specialize in organizing seamless, personalized, and spiritually fulfilling Umrah journeys for Muslims across North America. Our name refers to the sacred garden (Rawdah) in Masjid an-Nabawi — a place of profound peace and blessing — reflecting the tranquil experience we aim to provide for every pilgrim.', 'rawdah-express' ),
            ),
            array(
                'q' => __( 'What makes Rawdah Express different from other Umrah providers?', 'rawdah-express' ),
                'a' => __( 'We offer a boutique, concierge-style experience with limited group sizes, ensuring every traveler receives personal attention. Our itineraries are carefully paced and Sunnah-based, our accommodations are exclusively 5-star properties near the Haramain, and we provide complete ground support from the moment you land until your departure. We don\'t just book trips — we craft sacred journeys.', 'rawdah-express' ),
            ),
            array(
                'q' => __( 'Who can travel with Rawdah Express?', 'rawdah-express' ),
                'a' => __( 'Our packages are designed for individuals, couples, and families of all ages. We welcome solo travelers, small groups, and multi-generational families. We also accommodate travelers with special needs, including wheelchair/mobility support, hearing or visual assistance, and medical conditions. Please let us know your requirements during booking so we can make appropriate arrangements.', 'rawdah-express' ),
            ),
        ),
    ),
    'packages' => array(
        'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>',
        'title' => __( 'Packages & Pricing', 'rawdah-express' ),
        'items' => array(
            array(
                'q' => __( 'What is included in your Umrah packages?', 'rawdah-express' ),
                'a' => __( 'Our comprehensive packages typically include: roundtrip airfare from a designated U.S. gateway city, 5-star hotel accommodations in both Makkah and Madinah (close proximity to the Haramain), private ground transportation including airport transfers and intercity travel, Umrah visa processing (eVisa assistance), daily breakfast at the hotel, guided Ziyarat (religious site visits) in both cities, a dedicated group leader/guide throughout the trip, Zamzam water to bring home, and 24/7 on-ground support.', 'rawdah-express' ),
            ),
            array(
                'q' => __( 'What is NOT included in the packages?', 'rawdah-express' ),
                'a' => __( 'Personal expenses such as shopping and souvenirs, meals beyond the included breakfast, optional add-on activities or excursions, travel insurance (strongly recommended but purchased separately), passport fees or renewals, tips and gratuities for local staff, any PCR tests or medical requirements, and expenses arising from personal emergencies or itinerary changes requested by the traveler.', 'rawdah-express' ),
            ),
            array(
                'q' => __( 'Do you offer different room types?', 'rawdah-express' ),
                'a' => __( 'Yes, we offer three occupancy options to suit different budgets and preferences: Quad Occupancy (4 persons per room — most affordable), Triple Occupancy (3 persons per room — balanced comfort), and Double Occupancy (2 persons per room — premium privacy). All room types are in the same 5-star hotels; only the number of guests sharing the room differs. Pricing varies by occupancy type and is listed on each package page.', 'rawdah-express' ),
            ),
            array(
                'q' => __( 'Do you have an early bird discount?', 'rawdah-express' ),
                'a' => __( 'Yes, we occasionally offer early bird pricing for travelers who book well in advance of the departure date. Early bird discounts are applied automatically when available and are reflected in the package pricing on our website. We recommend booking early not only for savings but also to secure your preferred room type, as our group sizes are limited.', 'rawdah-express' ),
            ),
        ),
    ),
    'booking' => array(
        'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><path d="m9 16 2 2 4-4"/></svg>',
        'title' => __( 'Booking & Payment', 'rawdah-express' ),
        'items' => array(
            array(
                'q' => __( 'How do I book an Umrah package?', 'rawdah-express' ),
                'a' => __( 'Booking with Rawdah Express is simple: (1) Browse our available packages on the website and select the one that suits your dates and preferences. (2) Click "Book Now" and fill out the booking form with your traveler information, room type preference, and any special requirements. (3) Submit your booking request — our team will review it and contact you within 24–48 hours. (4) Confirm your booking by submitting the required deposit via one of our accepted payment methods. (5) Once your deposit clears and we send written confirmation, your spot is secured. You can also call us at +1 (561) 710-7979 or reach us on WhatsApp for personalized assistance.', 'rawdah-express' ),
            ),
            array(
                'q' => __( 'What payment methods do you accept?', 'rawdah-express' ),
                'a' => __( 'We currently accept payments via Zelle (send to info@rawdahexpress.com), Cash App, Venmo, and personal or cashier\'s checks. Checks should be made payable to "Rawdah Express LLC" and mailed to our business address. We are working on adding credit card and online payment options in the near future. All payments must be received and cleared before your booking is fully confirmed.', 'rawdah-express' ),
            ),
            array(
                'q' => __( 'Do you offer installment plans?', 'rawdah-express' ),
                'a' => __( 'Yes, we offer up to 2 installments depending on how far in advance you book relative to the departure date. The first installment (deposit) is required to secure your booking, and the remaining balance must be paid by the deadline specified in your booking confirmation. Exact installment terms and deadlines will be provided when you receive your booking confirmation. Please contact us for specific installment arrangements.', 'rawdah-express' ),
            ),
            array(
                'q' => __( 'What is your cancellation policy?', 'rawdah-express' ),
                'a' => __( 'Cancellation policies vary depending on the timing of your cancellation relative to the departure date. Once visa processing has begun, refunds are generally not available due to non-recoverable costs incurred with our airline, hotel, and ground service partners. We strongly encourage travelers to purchase comprehensive travel insurance to protect against unforeseen cancellations. Please review our full Terms & Conditions for detailed cancellation terms, or contact us directly to discuss your situation.', 'rawdah-express' ),
            ),
        ),
    ),
    'travel' => array(
        'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>',
        'title' => __( 'Travel & Logistics', 'rawdah-express' ),
        'items' => array(
            array(
                'q' => __( 'Do you handle visa processing?', 'rawdah-express' ),
                'a' => __( 'Yes, eVisa assistance is included in all our Umrah packages at no additional cost. We will guide you through the process and handle the application on your behalf. You will need to provide a valid passport (with at least 6 months validity from your travel date), passport-sized photographs, and any other documents required by Saudi authorities. Please ensure your passport is current well before your departure date, as we cannot process visas with an expired or soon-to-expire passport.', 'rawdah-express' ),
            ),
            array(
                'q' => __( 'What about travel insurance?', 'rawdah-express' ),
                'a' => __( 'We strongly recommend that all travelers purchase comprehensive travel insurance before their trip. Travel insurance can protect you against trip cancellations, medical emergencies, lost luggage, flight delays, and other unforeseen events. While travel insurance is not included in our packages, we can recommend reputable providers who offer plans suitable for international religious travel. Investing in travel insurance provides peace of mind and financial protection.', 'rawdah-express' ),
            ),
            array(
                'q' => __( 'What if I have special needs or accessibility requirements?', 'rawdah-express' ),
                'a' => __( 'We are committed to making the Umrah journey accessible for all. We accommodate a range of special needs including wheelchair and mobility support, hearing and visual assistance, medical conditions requiring special arrangements, dietary requirements, and elderly care needs. Please disclose all requirements during the booking process so we can make appropriate arrangements with our hotel and transportation partners. The earlier you inform us, the better we can prepare.', 'rawdah-express' ),
            ),
            array(
                'q' => __( 'How much walking is involved during Umrah?', 'rawdah-express' ),
                'a' => __( 'Umrah involves significant walking, particularly during Tawaf (circling the Kaaba) and Sa\'i (walking between Safa and Marwah). The distances can be substantial, especially during peak times. We recommend that travelers be in reasonable physical condition and disclose any physical limitations during booking. Wheelchair services are available at the Haramain for those who need them, and we can arrange assistance. Our carefully paced itineraries also include adequate rest time between activities.', 'rawdah-express' ),
            ),
        ),
    ),
);
?>

<!-- ============================================
     PAGE HERO
     ============================================ -->
<section class="re-page-hero" style="background-image: url('<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-faq.jpg' ) ); ?>');">
    <div class="re-page-hero__overlay"></div>
    <div class="re-container">
        <div class="re-page-hero__content">
            <h1 class="re-page-hero__title"><?php esc_html_e( 'Frequently Asked Questions', 'rawdah-express' ); ?></h1>
            <p class="re-page-hero__subtitle"><?php esc_html_e( 'Everything you need to know about your Umrah journey with us', 'rawdah-express' ); ?></p>
            <nav class="re-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'rawdah-express' ); ?>">
                <ol class="re-breadcrumbs__list">
                    <li class="re-breadcrumbs__item">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="re-breadcrumbs__link"><?php esc_html_e( 'Home', 'rawdah-express' ); ?></a>
                    </li>
                    <li class="re-breadcrumbs__item re-breadcrumbs__item--active">
                        <span class="re-breadcrumbs__current"><?php esc_html_e( 'FAQ', 'rawdah-express' ); ?></span>
                    </li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- ============================================
     FAQ SECTIONS
     ============================================ -->
<section class="re-section re-faq">
    <div class="re-container re-container--narrow">

        <?php
        $cat_index = 0;
        foreach ( $faq_categories as $cat_key => $category ) :
            $cat_index++;
        ?>
        <div class="re-faq__category" data-animate="fade-up" data-delay="<?php echo esc_attr( ( $cat_index - 1 ) * 100 ); ?>">
            <div class="re-faq__category-header">
                <div class="re-faq__category-icon">
                    <?php echo $category['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Controlled SVG ?>
                </div>
                <h2 class="re-faq__category-title"><?php echo esc_html( $category['title'] ); ?></h2>
            </div>

            <div class="re-faq__accordion" role="list">
                <?php
                $item_index = 0;
                foreach ( $category['items'] as $item ) :
                    $item_index++;
                    $accordion_id = 're-faq-' . $cat_key . '-' . $item_index;
                ?>
                <div class="re-faq__item" role="listitem">
                    <button class="re-faq__question"
                            type="button"
                            aria-expanded="false"
                            aria-controls="<?php echo esc_attr( $accordion_id ); ?>"
                            id="<?php echo esc_attr( $accordion_id . '-btn' ); ?>">
                        <span class="re-faq__question-text"><?php echo esc_html( $item['q'] ); ?></span>
                        <span class="re-faq__question-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        </span>
                    </button>
                    <div class="re-faq__answer"
                         id="<?php echo esc_attr( $accordion_id ); ?>"
                         role="region"
                         aria-labelledby="<?php echo esc_attr( $accordion_id . '-btn' ); ?>"
                         hidden>
                        <div class="re-faq__answer-content">
                            <p><?php echo esc_html( $item['a'] ); ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>

    </div>
</section>

<!-- ============================================
     STILL HAVE QUESTIONS CTA
     ============================================ -->
<section class="re-section re-section--surface re-faq-cta">
    <div class="re-container">
        <div class="re-faq-cta__content" data-animate="fade-up">
            <h2 class="re-faq-cta__title"><?php esc_html_e( 'Still Have Questions?', 'rawdah-express' ); ?></h2>
            <p class="re-faq-cta__text"><?php esc_html_e( 'Our team is ready to help you with any questions about your Umrah journey. Reach out to us and we\'ll respond within 24 hours.', 'rawdah-express' ); ?></p>
            <div class="re-faq-cta__actions">
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="re-btn re-btn--primary re-btn--lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                    <?php esc_html_e( 'Contact Us', 'rawdah-express' ); ?>
                </a>
                <a href="tel:+15617107979" class="re-btn re-btn--outline re-btn--lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>
                    <?php esc_html_e( '+1 (561) 710-7979', 'rawdah-express' ); ?>
                </a>
                <a href="https://wa.me/15617107979" class="re-btn re-btn--whatsapp re-btn--lg" target="_blank" rel="noopener noreferrer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    <?php esc_html_e( 'WhatsApp', 'rawdah-express' ); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Accordion Script -->
<script>
(function() {
    'use strict';

    document.querySelectorAll('.re-faq__question').forEach(function(button) {
        button.addEventListener('click', function() {
            var expanded = this.getAttribute('aria-expanded') === 'true';
            var panel    = document.getElementById(this.getAttribute('aria-controls'));

            /* Close all in same category */
            var category = this.closest('.re-faq__category');
            category.querySelectorAll('.re-faq__question').forEach(function(btn) {
                btn.setAttribute('aria-expanded', 'false');
                btn.classList.remove('re-faq__question--active');
                var p = document.getElementById(btn.getAttribute('aria-controls'));
                if (p) {
                    p.hidden = true;
                    p.style.maxHeight = null;
                }
            });

            /* Toggle current */
            if (!expanded) {
                this.setAttribute('aria-expanded', 'true');
                this.classList.add('re-faq__question--active');
                panel.hidden = false;
                panel.style.maxHeight = panel.scrollHeight + 'px';
            }
        });
    });
})();
</script>

<?php get_footer(); ?>
