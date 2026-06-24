<?php
/**
 * Archive Template: Umrah Packages
 * @package Rawdah_Express
 */
get_header();

/* Query all published packages */
$all_packages = new WP_Query( array(
    'post_type'      => 'umrah_package',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'meta_key'       => 're_package_start_date',
    'orderby'        => 'meta_value',
    'order'          => 'ASC',
) );
?>

<!-- PAGE HERO -->
<section class="re-page-hero">
    <div class="re-container re-page-hero__content">
        <span class="re-page-hero__label">Umrah Elevated</span>
        <h1 class="re-page-hero__title">Our Umrah Packages</h1>
        <p class="re-page-hero__subtitle">Carefully curated, all-inclusive journeys to the holy cities of Makkah and Madinah. Every detail handled with care.</p>
        <nav class="re-breadcrumbs" aria-label="Breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <span class="re-breadcrumbs__sep" aria-hidden="true">›</span>
            <span class="re-breadcrumbs__current">Umrah Packages</span>
        </nav>
    </div>
</section>

<!-- FILTER BAR -->
<div class="re-packages-filter-bar">
    <div class="re-container">
        <div class="re-packages-filter-bar__inner">
            <p class="re-packages-filter-bar__count">
                <?php echo $all_packages->found_posts; ?> Package<?php echo $all_packages->found_posts !== 1 ? 's' : ''; ?> Available
            </p>
            <div class="re-packages-filter-bar__filters">
                <button class="re-filter-btn re-filter-btn--active" data-filter="all">All</button>
                <button class="re-filter-btn" data-filter="open">Open</button>
                <button class="re-filter-btn" data-filter="coming-soon">Coming Soon</button>
            </div>
        </div>
    </div>
</div>

<!-- PACKAGES GRID -->
<section class="re-section">
    <div class="re-container">
        <?php if ( $all_packages->have_posts() ) : ?>
            <div class="re-packages-grid re-stagger-parent" id="packages-grid">
                <?php while ( $all_packages->have_posts() ) : $all_packages->the_post();
                    $meta       = rawdah_get_package_meta( get_the_ID() );
                    $status     = $meta['package_status'] ?: 'open';
                    $dates      = rawdah_format_dates( $meta['start_date'], $meta['end_date'] );
                    $price      = rawdah_format_price( $meta['price_quad'] );
                    $highlights = $meta['highlights'] ? array_filter( array_map( 'trim', explode( "\n", $meta['highlights'] ) ) ) : array();
                    $is_open    = $status === 'open';
                    $thumb_url  = get_the_post_thumbnail_url( get_the_ID(), 'package-card' ) ?: get_template_directory_uri() . '/images/package-placeholder.jpg';
                ?>
                    <article class="re-card re-package-card re-animate re-hover-lift" data-status="<?php echo esc_attr($status); ?>" aria-label="<?php the_title_attribute(); ?> package">
                        <div class="re-card__image-wrap" style="height:220px;">
                            <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                            <?php echo rawdah_get_status_badge($status); ?>
                            <?php if ( $meta['package_featured'] ) : ?>
                                <div class="re-card__badge re-card__badge--gold">⭐ Featured</div>
                            <?php endif; ?>
                        </div>
                        <div class="re-card__content">
                            <h2 class="re-card__title re-package-card__title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            <?php if ( $meta['subtitle'] ) : ?>
                                <p class="re-package-card__subtitle"><?php echo esc_html($meta['subtitle']); ?></p>
                            <?php endif; ?>

                            <div class="re-package-card__meta">
                                <?php if ( $dates ) : ?>
                                    <div class="re-package-card__meta-item">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                        <?php echo esc_html($dates); ?>
                                    </div>
                                <?php endif; ?>
                                <?php if ( $meta['duration'] ) : ?>
                                    <div class="re-package-card__meta-item">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        <?php echo esc_html($meta['duration']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if ( ! empty($highlights) ) : ?>
                                <ul class="re-package-card__highlights">
                                    <?php foreach ( array_slice($highlights, 0, 3) as $h ) : ?>
                                        <li>
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0A6847" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                            <?php echo esc_html($h); ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                        <div class="re-card__footer">
                            <div>
                                <div class="re-package-card__price-label">Starting from</div>
                                <div class="re-package-card__price"><?php echo esc_html($price ?: 'Contact Us'); ?></div>
                                <div class="re-package-card__price-note">per person</div>
                            </div>
                            <div style="display:flex;flex-direction:column;gap:.5rem;align-items:flex-end;">
                                <a href="<?php the_permalink(); ?>" class="re-btn re-btn--outline re-btn--small">View Details</a>
                                <?php if ( $is_open ) : ?>
                                    <a href="/book-now" class="re-btn re-btn--primary re-btn--small">Book Now</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>

        <?php else : ?>
            <div class="re-empty-state">
                <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#C5A572" stroke-width="1"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <h2>No Packages Available</h2>
                <p>We're currently preparing our upcoming packages. Check back soon or contact us to be notified when new packages launch.</p>
                <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;margin-top:1.5rem;">
                    <a href="/contact" class="re-btn re-btn--primary">Contact Us</a>
                    <a href="/" class="re-btn re-btn--outline">Go Home</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- WHY BOOK WITH US STRIP -->
<section class="re-section re-section--dark">
    <div class="re-container">
        <div class="re-archive-why re-stagger-parent">
            <?php
            $reasons = array(
                array('<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--re-color-secondary);"><path d="M2 22h20"/><path d="M12 2v20"/><path d="M17 22V10l-5-5-5 5v12"/></svg>','Boutique Service','Small groups, personalized attention, and genuine care for every traveler.'),
                array('<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--re-color-secondary);"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>','5-Star Hotels','Premium accommodations steps from Masjid al-Haram and Masjid an-Nabawi.'),
                array('<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--re-color-secondary);"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>','USA-Based','Serving North American Muslims from West Palm Beach, FL since 2015.'),
                array('<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--re-color-secondary);"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>','24/7 Support','Always reachable before, during, and after your sacred journey.'),
            );
            foreach ( $reasons as $r ) :
            ?>
                <div class="re-archive-why__item re-animate">
                    <div class="re-archive-why__icon"><?php echo $r[0]; ?></div>
                    <h3><?php echo esc_html($r[1]); ?></h3>
                    <p><?php echo esc_html($r[2]); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="re-section" style="text-align:center;">
    <div class="re-container">
        <div class="re-animate">
            <span class="re-section-header__label">Ready to Begin?</span>
            <h2 class="re-section-header__title" style="margin-top:.5rem;">Start Your Umrah Journey Today</h2>
            <p style="color:#7A7A8A;max-width:500px;margin:1rem auto 2rem;">Have questions about a specific package? Our team is always happy to help you choose the right journey.</p>
            <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
                <a href="/book-now" class="re-btn re-btn--primary re-btn--large">Book Now</a>
                <a href="/contact" class="re-btn re-btn--outline re-btn--large">Speak to an Advisor</a>
            </div>
        </div>
    </div>
</section>

<script>
// Simple client-side filter
document.querySelectorAll('.re-filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.re-filter-btn').forEach(b => b.classList.remove('re-filter-btn--active'));
        btn.classList.add('re-filter-btn--active');
        const filter = btn.getAttribute('data-filter');
        document.querySelectorAll('.re-package-card').forEach(card => {
            const status = card.getAttribute('data-status');
            card.style.display = (filter === 'all' || status === filter) ? '' : 'none';
        });
    });
});
</script>

<?php get_footer(); ?>
