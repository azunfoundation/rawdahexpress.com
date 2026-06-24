<?php
/**
 * Template Name: About Us
 *
 * About page template for Rawdah Express.
 * Displays company story, mission/vision/values, differentiators, stats, and CTA.
 *
 * @package suspended Rawdah_Express
 * @since 1.0.0
 */

get_header(); ?>

<!-- ============================================
     PAGE HERO
     ============================================ -->
<section class="re-page-hero" style="background-image: url('<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-about.jpg' ) ); ?>');">
    <div class="re-page-hero__overlay"></div>
    <div class="re-container">
        <div class="re-page-hero__content">
            <h1 class="re-page-hero__title"><?php esc_html_e( 'About Rawdah Express', 'rawdah-express' ); ?></h1>
            <nav class="re-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'rawdah-express' ); ?>">
                <ol class="re-breadcrumbs__list">
                    <li class="re-breadcrumbs__item">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="re-breadcrumbs__link"><?php esc_html_e( 'Home', 'rawdah-express' ); ?></a>
                    </li>
                    <li class="re-breadcrumbs__item re-breadcrumbs__item--active">
                        <span class="re-breadcrumbs__current"><?php esc_html_e( 'About Us', 'rawdah-express' ); ?></span>
                    </li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- ============================================
     OUR STORY
     ============================================ -->
<section class="re-section re-about-story">
    <div class="re-container">
        <div class="re-about-story__grid">
            <div class="re-about-story__content" data-animate="fade-right">
                <span class="re-section-label"><?php esc_html_e( 'Our Story', 'rawdah-express' ); ?></span>
                <h2 class="re-section-title"><?php esc_html_e( 'A Journey Born from Faith', 'rawdah-express' ); ?></h2>
                <div class="re-about-story__text">
                    <p><?php esc_html_e( 'Rawdah Express is a boutique Umrah service provider founded in 2026, dedicated to organizing seamless, personalized, and spiritually fulfilling Umrah journeys for Muslims across North America.', 'rawdah-express' ); ?></p>
                    <p><?php esc_html_e( 'Based in West Palm Beach, Florida, we believe that every pilgrim deserves an Umrah experience that is free from logistical stress, allowing them to focus entirely on worship and spiritual reflection.', 'rawdah-express' ); ?></p>
                    <p><?php esc_html_e( 'Our name, "Rawdah," refers to the sacred garden in Masjid an-Nabawi — a place of profound peace and blessing. This is the feeling we strive to create for every traveler who journeys with us.', 'rawdah-express' ); ?></p>
                </div>
                <div class="re-about-story__signature">
                    <span class="re-about-story__signature-text"><?php esc_html_e( 'Founded 2026 · West Palm Beach, Florida', 'rawdah-express' ); ?></span>
                </div>
            </div>
            <div class="re-about-story__image" data-animate="fade-left">
                <div class="re-about-story__image-wrapper">
                    <?php
                    $story_image = get_theme_file_uri( 'assets/images/about-story.jpg' );
                    ?>
                    <img src="<?php echo esc_url( $story_image ); ?>"
                         alt="<?php esc_attr_e( 'Rawdah Express team assisting pilgrims', 'rawdah-express' ); ?>"
                         class="re-about-story__img"
                         loading="lazy"
                         width="600"
                         height="700">
                    <div class="re-about-story__image-accent"></div>
                </div>
                <div class="re-about-story__image-badge">
                    <span class="re-about-story__badge-text"><?php esc_html_e( 'Umrah Elevated', 'rawdah-express' ); ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     MISSION · VISION · VALUES
     ============================================ -->
<section class="re-section re-section--surface re-mvv">
    <div class="re-container">
        <div class="re-section-header re-section-header--center">
            <span class="re-section-label"><?php esc_html_e( 'What Drives Us', 'rawdah-express' ); ?></span>
            <h2 class="re-section-title"><?php esc_html_e( 'Mission, Vision & Values', 'rawdah-express' ); ?></h2>
        </div>
        <div class="re-mvv__grid">
            <!-- Mission Card -->
            <div class="re-mvv__card" data-animate="fade-up" data-delay="0">
                <div class="re-mvv__card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                </div>
                <h3 class="re-mvv__card-title"><?php esc_html_e( 'Our Mission', 'rawdah-express' ); ?></h3>
                <p class="re-mvv__card-text"><?php esc_html_e( 'To provide premium, personalized Umrah experiences that remove the burden of logistics, enabling pilgrims to focus fully on their spiritual journey.', 'rawdah-express' ); ?></p>
            </div>

            <!-- Vision Card -->
            <div class="re-mvv__card" data-animate="fade-up" data-delay="200">
                <div class="re-mvv__card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                </div>
                <h3 class="re-mvv__card-title"><?php esc_html_e( 'Our Vision', 'rawdah-express' ); ?></h3>
                <p class="re-mvv__card-text"><?php esc_html_e( 'To become the most trusted and preferred Umrah travel service for North American Muslims, known for excellence, care, and spiritual guidance.', 'rawdah-express' ); ?></p>
            </div>

            <!-- Values Card -->
            <div class="re-mvv__card" data-animate="fade-up" data-delay="400">
                <div class="re-mvv__card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                </div>
                <h3 class="re-mvv__card-title"><?php esc_html_e( 'Our Values', 'rawdah-express' ); ?></h3>
                <ul class="re-mvv__values-list">
                    <li><?php esc_html_e( 'Faith-Centered', 'rawdah-express' ); ?></li>
                    <li><?php esc_html_e( 'Excellence', 'rawdah-express' ); ?></li>
                    <li><?php esc_html_e( 'Personal Attention', 'rawdah-express' ); ?></li>
                    <li><?php esc_html_e( 'Transparency', 'rawdah-express' ); ?></li>
                    <li><?php esc_html_e( 'Family-Friendly', 'rawdah-express' ); ?></li>
                    <li><?php esc_html_e( 'Comfort', 'rawdah-express' ); ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     WHY WE'RE DIFFERENT
     ============================================ -->
<section class="re-section re-why-different">
    <div class="re-container">
        <div class="re-why-different__grid">
            <div class="re-why-different__header" data-animate="fade-right">
                <span class="re-section-label"><?php esc_html_e( 'The Rawdah Difference', 'rawdah-express' ); ?></span>
                <h2 class="re-section-title"><?php esc_html_e( 'Why We\'re Different', 'rawdah-express' ); ?></h2>
                <p class="re-section-subtitle"><?php esc_html_e( 'We don\'t just book trips — we craft sacred journeys with meticulous care and personal attention.', 'rawdah-express' ); ?></p>
            </div>
            <div class="re-why-different__features" data-animate="fade-left">
                <?php
                $features = array(
                    array(
                        'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
                        'title' => __( 'Boutique Service', 'rawdah-express' ),
                        'desc'  => __( 'Limited group sizes for a personalized, intimate experience', 'rawdah-express' ),
                    ),
                    array(
                        'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>',
                        'title' => __( 'Sunnah-Based Itinerary', 'rawdah-express' ),
                        'desc'  => __( 'Carefully paced schedule rooted in prophetic traditions', 'rawdah-express' ),
                    ),
                    array(
                        'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/></svg>',
                        'title' => __( 'Concierge-Style Attention', 'rawdah-express' ),
                        'desc'  => __( 'Personal support and care throughout your entire journey', 'rawdah-express' ),
                    ),
                    array(
                        'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><rect width="7" height="5" x="7" y="7" rx="1"/><rect width="7" height="5" x="10" y="12" rx="1"/></svg>',
                        'title' => __( '5-Star Hotels', 'rawdah-express' ),
                        'desc'  => __( 'Premium accommodations near the Haramain', 'rawdah-express' ),
                    ),
                    array(
                        'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>',
                        'title' => __( 'Dual Jumu\'ah', 'rawdah-express' ),
                        'desc'  => __( 'Experience Friday prayers in both Makkah and Madinah', 'rawdah-express' ),
                    ),
                    array(
                        'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>',
                        'title' => __( 'Complete Ground Support', 'rawdah-express' ),
                        'desc'  => __( 'From arrival to departure, we handle every detail', 'rawdah-express' ),
                    ),
                );

                foreach ( $features as $feature ) :
                ?>
                <div class="re-why-different__feature">
                    <div class="re-why-different__feature-icon">
                        <?php echo $feature['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG markup ?>
                    </div>
                    <div class="re-why-different__feature-content">
                        <h4 class="re-why-different__feature-title"><?php echo esc_html( $feature['title'] ); ?></h4>
                        <p class="re-why-different__feature-desc"><?php echo esc_html( $feature['desc'] ); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     STATISTICS COUNTER
     ============================================ -->
<section class="re-section re-stats" style="background-image: url('<?php echo esc_url( get_theme_file_uri( 'assets/images/stats-bg.jpg' ) ); ?>');">
    <div class="re-stats__overlay"></div>
    <div class="re-container">
        <div class="re-stats__grid">
            <div class="re-stats__item" data-animate="fade-up" data-delay="0">
                <span class="re-stats__number" data-counter="100">0</span>
                <span class="re-stats__plus">+</span>
                <span class="re-stats__label"><?php esc_html_e( 'Happy Travelers', 'rawdah-express' ); ?></span>
            </div>
            <div class="re-stats__item" data-animate="fade-up" data-delay="200">
                <span class="re-stats__number">5</span>
                <span class="re-stats__plus">-Star</span>
                <span class="re-stats__label"><?php esc_html_e( 'Hotel Partners', 'rawdah-express' ); ?></span>
            </div>
            <div class="re-stats__item" data-animate="fade-up" data-delay="400">
                <span class="re-stats__number">24</span>
                <span class="re-stats__plus">/7</span>
                <span class="re-stats__label"><?php esc_html_e( 'Support Available', 'rawdah-express' ); ?></span>
            </div>
            <div class="re-stats__item" data-animate="fade-up" data-delay="600">
                <span class="re-stats__number" data-counter="100">0</span>
                <span class="re-stats__plus">%</span>
                <span class="re-stats__label"><?php esc_html_e( 'Satisfaction Goal', 'rawdah-express' ); ?></span>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     CALL TO ACTION
     ============================================ -->
<section class="re-section re-cta-banner">
    <div class="re-container">
        <div class="re-cta-banner__content" data-animate="fade-up">
            <h2 class="re-cta-banner__title"><?php esc_html_e( 'Ready to Experience the Rawdah Express Difference?', 'rawdah-express' ); ?></h2>
            <p class="re-cta-banner__subtitle"><?php esc_html_e( 'Let us craft your perfect Umrah journey — with comfort, care, and spiritual intention.', 'rawdah-express' ); ?></p>
            <div class="re-cta-banner__buttons">
                <a href="<?php echo esc_url( home_url( '/book-now/' ) ); ?>" class="re-btn re-btn--primary re-btn--lg">
                    <?php esc_html_e( 'Book Your Journey', 'rawdah-express' ); ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="re-btn re-btn--outline-light re-btn--lg">
                    <?php esc_html_e( 'Contact Us', 'rawdah-express' ); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
