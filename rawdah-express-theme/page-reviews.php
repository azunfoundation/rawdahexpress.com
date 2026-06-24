<?php
/**
 * Template Name: Reviews
 *
 * Testimonials and reviews page for Rawdah Express.
 * Displays trust stats, review cards, video review section, and share-your-story CTA.
 *
 * @package Rawdah_Express
 * @since 1.0.0
 */

get_header();

/**
 * Testimonial data.
 * In a production environment, these could come from a CPT or plugin.
 */
$reviews = array(
    array(
        'name'     => __( 'Ahmad & Family', 'rawdah-express' ),
        'location' => __( 'New York', 'rawdah-express' ),
        'rating'   => 5,
        'text'     => __( 'Traveling with three children for Umrah seemed daunting, but Rawdah Express made it absolutely seamless. From the moment we landed in Jeddah, everything was taken care of — transfers, hotel check-in, even a welcome package for the kids. The hotels were stunning and steps away from the Haram. Our guide was knowledgeable, patient, and made sure our little ones were comfortable at every step. This was truly a family experience we will cherish forever.', 'rawdah-express' ),
        'avatar'   => 'avatar-ahmad.jpg',
    ),
    array(
        'name'     => __( 'Fatima S.', 'rawdah-express' ),
        'location' => __( 'Florida', 'rawdah-express' ),
        'rating'   => 5,
        'text'     => __( 'As a solo female traveler, I had many concerns about performing Umrah on my own. Rawdah Express addressed every single one. I was paired with a wonderful group of sisters, and the team ensured I felt safe and supported throughout the entire journey. The spiritual guidance provided during Ziyarat visits was deeply moving. I returned home feeling spiritually renewed and grateful for choosing such a caring provider.', 'rawdah-express' ),
        'avatar'   => 'avatar-fatima.jpg',
    ),
    array(
        'name'     => __( 'Omar & Aisha', 'rawdah-express' ),
        'location' => __( 'New Jersey', 'rawdah-express' ),
        'rating'   => 5,
        'text'     => __( 'We\'ve performed Umrah twice before with larger tour operators, and the difference with Rawdah Express is night and day. The small group size meant we never felt rushed or lost in a crowd. Our guide knew us by name and tailored the experience to our pace. The hotel in Makkah had a direct Haram view — something we never imagined at this price point. We are already planning our next trip with them.', 'rawdah-express' ),
        'avatar'   => 'avatar-omar.jpg',
    ),
    array(
        'name'     => __( 'Muhammad R.', 'rawdah-express' ),
        'location' => __( 'Texas', 'rawdah-express' ),
        'rating'   => 5,
        'text'     => __( 'The boutique experience is what sets Rawdah Express apart. From the very first phone call, I could tell this was not a mass-market operation. Every detail was handled with care — the 5-star hotels were magnificent, the transportation was always on time, and the concierge-level service made me feel like a VIP throughout the entire trip. This is how Umrah should be experienced.', 'rawdah-express' ),
        'avatar'   => 'avatar-muhammad.jpg',
    ),
    array(
        'name'     => __( 'Sarah & Kareem', 'rawdah-express' ),
        'location' => __( 'California', 'rawdah-express' ),
        'rating'   => 5,
        'text'     => __( 'The guided Ziyarat with Rawdah Express transformed our understanding of the holy sites. Our guide shared the history, significance, and prophetic traditions at each location, turning what could have been simple sightseeing into a deeply spiritual experience. We visited places we didn\'t even know existed. The impact on our faith and connection to our Deen has been lasting and profound.', 'rawdah-express' ),
        'avatar'   => 'avatar-sarah.jpg',
    ),
    array(
        'name'     => __( 'Hassan Family', 'rawdah-express' ),
        'location' => __( 'Virginia', 'rawdah-express' ),
        'rating'   => 5,
        'text'     => __( 'We were nervous about traveling with our elderly parents, but Rawdah Express went above and beyond to accommodate them. They arranged wheelchair assistance at every stage, ensured our rooms were easily accessible, and even had a team member check in on my parents daily. Watching my 75-year-old father complete his Umrah with dignity and comfort was the greatest gift. JazakAllahu Khairan to the entire team.', 'rawdah-express' ),
        'avatar'   => 'avatar-hassan.jpg',
    ),
);
?>

<!-- ============================================
     PAGE HERO
     ============================================ -->
<section class="re-page-hero" style="background-image: url('<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-reviews.jpg' ) ); ?>');">
    <div class="re-page-hero__overlay"></div>
    <div class="re-container">
        <div class="re-page-hero__content">
            <h1 class="re-page-hero__title"><?php esc_html_e( 'What Our Travelers Say', 'rawdah-express' ); ?></h1>
            <p class="re-page-hero__subtitle"><?php esc_html_e( 'Real stories from real pilgrims who journeyed with Rawdah Express', 'rawdah-express' ); ?></p>
            <nav class="re-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'rawdah-express' ); ?>">
                <ol class="re-breadcrumbs__list">
                    <li class="re-breadcrumbs__item">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="re-breadcrumbs__link"><?php esc_html_e( 'Home', 'rawdah-express' ); ?></a>
                    </li>
                    <li class="re-breadcrumbs__item re-breadcrumbs__item--active">
                        <span class="re-breadcrumbs__current"><?php esc_html_e( 'Reviews', 'rawdah-express' ); ?></span>
                    </li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- ============================================
     TRUST SUMMARY BAR
     ============================================ -->
<section class="re-trust-bar">
    <div class="re-container">
        <div class="re-trust-bar__grid">
            <div class="re-trust-bar__item">
                <span class="re-trust-bar__number">100+</span>
                <span class="re-trust-bar__label"><?php esc_html_e( 'Happy Travelers', 'rawdah-express' ); ?></span>
            </div>
            <div class="re-trust-bar__divider" aria-hidden="true"></div>
            <div class="re-trust-bar__item">
                <span class="re-trust-bar__number">5-Star</span>
                <span class="re-trust-bar__label"><?php esc_html_e( 'Service', 'rawdah-express' ); ?></span>
            </div>
            <div class="re-trust-bar__divider" aria-hidden="true"></div>
            <div class="re-trust-bar__item">
                <span class="re-trust-bar__number">100%</span>
                <span class="re-trust-bar__label"><?php esc_html_e( 'Satisfaction Goal', 'rawdah-express' ); ?></span>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     REVIEW CARDS
     ============================================ -->
<section class="re-section re-reviews">
    <div class="re-container">
        <div class="re-section-header re-section-header--center">
            <span class="re-section-label"><?php esc_html_e( 'Testimonials', 'rawdah-express' ); ?></span>
            <h2 class="re-section-title"><?php esc_html_e( 'Stories from Our Pilgrims', 'rawdah-express' ); ?></h2>
        </div>

        <div class="re-reviews__grid">
            <?php
            $review_index = 0;
            foreach ( $reviews as $review ) :
                $review_index++;
            ?>
            <article class="re-review-card" data-animate="fade-up" data-delay="<?php echo esc_attr( ( $review_index - 1 ) * 100 ); ?>">
                <div class="re-review-card__header">
                    <div class="re-review-card__avatar">
                        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/' . $review['avatar'] ) ); ?>"
                             alt="<?php echo esc_attr( $review['name'] ); ?>"
                             width="60"
                             height="60"
                             loading="lazy">
                    </div>
                    <div class="re-review-card__meta">
                        <h3 class="re-review-card__name"><?php echo esc_html( $review['name'] ); ?></h3>
                        <span class="re-review-card__location">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            <?php echo esc_html( $review['location'] ); ?>
                        </span>
                    </div>
                    <div class="re-review-card__quote" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor" opacity="0.15"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                    </div>
                </div>

                <div class="re-review-card__stars" role="img" aria-label="<?php echo esc_attr( sprintf( __( '%d out of 5 stars', 'rawdah-express' ), $review['rating'] ) ); ?>">
                    <?php for ( $i = 0; $i < $review['rating']; $i++ ) : ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    <?php endfor; ?>
                </div>

                <blockquote class="re-review-card__text">
                    <p><?php echo esc_html( $review['text'] ); ?></p>
                </blockquote>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================
     VIDEO REVIEWS
     ============================================ -->
<section class="re-section re-section--surface re-video-reviews">
    <div class="re-container">
        <div class="re-section-header re-section-header--center">
            <span class="re-section-label"><?php esc_html_e( 'Video Testimonials', 'rawdah-express' ); ?></span>
            <h2 class="re-section-title"><?php esc_html_e( 'Hear It Directly', 'rawdah-express' ); ?></h2>
            <p class="re-section-subtitle"><?php esc_html_e( 'Watch our travelers share their Umrah experiences in their own words.', 'rawdah-express' ); ?></p>
        </div>

        <div class="re-video-reviews__grid">
            <?php
            $video_slots = array(
                array(
                    'title'     => __( 'The Ahmad Family\'s First Umrah', 'rawdah-express' ),
                    'thumbnail' => 'video-thumb-1.jpg',
                ),
                array(
                    'title'     => __( 'A Solo Traveler\'s Spiritual Journey', 'rawdah-express' ),
                    'thumbnail' => 'video-thumb-2.jpg',
                ),
                array(
                    'title'     => __( 'Why We Chose Rawdah Express', 'rawdah-express' ),
                    'thumbnail' => 'video-thumb-3.jpg',
                ),
            );

            foreach ( $video_slots as $index => $video ) :
            ?>
            <div class="re-video-card" data-animate="fade-up" data-delay="<?php echo esc_attr( $index * 150 ); ?>">
                <div class="re-video-card__thumbnail">
                    <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/' . $video['thumbnail'] ) ); ?>"
                         alt="<?php echo esc_attr( $video['title'] ); ?>"
                         width="400"
                         height="225"
                         loading="lazy">
                    <button class="re-video-card__play" type="button" aria-label="<?php echo esc_attr( sprintf( __( 'Play video: %s', 'rawdah-express' ), $video['title'] ) ); ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                    </button>
                </div>
                <h3 class="re-video-card__title"><?php echo esc_html( $video['title'] ); ?></h3>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================
     SHARE YOUR STORY CTA
     ============================================ -->
<section class="re-section re-cta-banner">
    <div class="re-container">
        <div class="re-cta-banner__content" data-animate="fade-up">
            <h2 class="re-cta-banner__title"><?php esc_html_e( 'Share Your Story', 'rawdah-express' ); ?></h2>
            <p class="re-cta-banner__subtitle"><?php esc_html_e( 'Traveled with us? We\'d love to hear about your experience. Your story could inspire someone else\'s journey.', 'rawdah-express' ); ?></p>
            <div class="re-cta-banner__buttons">
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>?subject=review" class="re-btn re-btn--primary re-btn--lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    <?php esc_html_e( 'Submit Your Review', 'rawdah-express' ); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
