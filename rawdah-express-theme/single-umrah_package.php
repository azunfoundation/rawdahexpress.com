<?php
/**
 * Single Package Template
 * @package Rawdah_Express
 */
get_header();

if ( ! have_posts() ) { wp_redirect( home_url('/umrah-packages/') ); exit; }
the_post();

$meta        = rawdah_get_package_meta( get_the_ID() );
$status      = $meta['package_status'] ?: 'open';
$dates       = rawdah_format_dates( $meta['start_date'], $meta['end_date'] );
$is_open     = $status === 'open';
$thumb_url   = get_the_post_thumbnail_url( get_the_ID(), 'package-banner' ) ?: get_template_directory_uri() . '/images/package-placeholder.jpg';
$inclusions  = $meta['inclusions'] ? array_filter( array_map( 'trim', explode( "\n", $meta['inclusions'] ) ) ) : array();
$exclusions  = $meta['exclusions'] ? array_filter( array_map( 'trim', explode( "\n", $meta['exclusions'] ) ) ) : array();
$highlights  = $meta['highlights'] ? array_filter( array_map( 'trim', explode( "\n", $meta['highlights'] ) ) ) : array();
$itinerary   = $meta['itinerary']  ? array_filter( array_map( 'trim', explode( "\n", $meta['itinerary'] ) ) ) : array();

$min_price = 0;
foreach ( array('price_quad','price_triple','price_double') as $f ) {
    if ( $meta[$f] > 0 ) { $min_price = $meta[$f]; break; }
}
?>

<!-- PACKAGE HERO BANNER -->
<div class="re-package-hero" style="position:relative;height:480px;overflow:hidden;">
    <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php the_title_attribute(); ?>"
        style="width:100%;height:100%;object-fit:cover;object-position:center;" loading="eager">
    <div style="position:absolute;inset:0;background:linear-gradient(to bottom,rgba(6,30,22,.3) 0%,rgba(6,30,22,.75) 100%);"></div>
    <div style="position:absolute;inset:0;display:flex;flex-direction:column;justify-content:flex-end;padding:3rem;" class="re-container">
        <nav class="re-breadcrumbs" style="justify-content:flex-start;margin-bottom:1rem;" aria-label="Breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>" style="color:rgba(255,255,255,.7);">Home</a>
            <span class="re-breadcrumbs__sep">›</span>
            <a href="<?php echo esc_url(home_url('/umrah-packages/')); ?>" style="color:rgba(255,255,255,.7);">Packages</a>
            <span class="re-breadcrumbs__sep">›</span>
            <span class="re-breadcrumbs__current"><?php the_title(); ?></span>
        </nav>
        <?php echo rawdah_get_status_badge($status); ?>
        <h1 style="font-family:'Playfair Display',serif;font-size:clamp(1.8rem,4vw,3rem);color:#fff;margin:.5rem 0;line-height:1.2;"><?php the_title(); ?></h1>
        <?php if ( $meta['subtitle'] ) : ?>
            <p style="color:rgba(255,255,255,.85);font-size:1.05rem;margin:0;"><?php echo esc_html($meta['subtitle']); ?></p>
        <?php endif; ?>
    </div>
</div>

<!-- PACKAGE QUICK INFO BAR -->
<div class="re-package-quickinfo-bar">
    <div class="re-container">
        <div class="re-package-quickinfo">
            <?php if ($dates): ?>
                <div class="re-package-quickinfo__item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <div><span>Dates</span><strong><?php echo esc_html($dates); ?></strong></div>
                </div>
            <?php endif; ?>
            <?php if ($meta['duration']): ?>
                <div class="re-package-quickinfo__item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <div><span>Duration</span><strong><?php echo esc_html($meta['duration']); ?></strong></div>
                </div>
            <?php endif; ?>
            <?php if ($meta['hotel_makkah_name']): ?>
                <div class="re-package-quickinfo__item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                    <div><span>Makkah Hotel</span><strong><?php echo esc_html($meta['hotel_makkah_name']); ?></strong></div>
                </div>
            <?php endif; ?>
            <?php if ($meta['group_size']): ?>
                <div class="re-package-quickinfo__item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
                    <div><span>Group Size</span><strong><?php echo esc_html($meta['group_size']); ?></strong></div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<section class="re-section" style="padding-top:3rem;">
    <div class="re-container">
        <div class="re-package-layout">

            <!-- LEFT: MAIN CONTENT -->
            <div class="re-package-main">

                <!-- TABS -->
                <div class="re-package-tabs" role="tablist">
                    <?php
                    $tabs = array('overview'=>'Overview','itinerary'=>'Itinerary','hotels'=>'Hotels','inclusions'=>'What\'s Included');
                    $first = true;
                    foreach($tabs as $id=>$label):
                    ?>
                        <button class="re-package-tab<?php echo $first?' re-package-tab--active':''; ?>" role="tab"
                            data-tab="re-tab-<?php echo esc_attr($id); ?>"
                            aria-selected="<?php echo $first?'true':'false'; ?>">
                            <?php echo esc_html($label); ?>
                        </button>
                    <?php $first=false; endforeach; ?>
                </div>

                <!-- TAB: OVERVIEW -->
                <div id="re-tab-overview" class="re-package-tab-content" style="display:block;">
                    <?php if ( $highlights ) : ?>
                        <div class="re-package-highlights">
                            <h3>Package Highlights</h3>
                            <ul class="re-package-highlights__list">
                                <?php foreach ($highlights as $h): ?>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0A6847" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                        <?php echo esc_html($h); ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <?php if ( get_the_content() ) : ?>
                        <div class="re-package-description">
                            <h3>About This Package</h3>
                            <div class="re-wysiwyg"><?php the_content(); ?></div>
                        </div>
                    <?php endif; ?>
                    <?php if ( $meta['transportation_details'] ) : ?>
                        <div class="re-package-section">
                            <h3>Transportation</h3>
                            <div class="re-package-transport-info">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#0A6847" stroke-width="1.5"><rect x="2" y="7" width="20" height="13" rx="2"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2M12 12v4"/></svg>
                                <div>
                                    <?php if ($meta['airport_info']): ?>
                                        <strong><?php echo esc_html($meta['airport_info']); ?></strong><br>
                                    <?php endif; ?>
                                    <p><?php echo esc_html($meta['transportation_details']); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if ( $meta['visa_info'] || $meta['visa_included'] === '1' ) : ?>
                        <div class="re-package-section">
                            <h3>Visa Information</h3>
                            <div class="re-package-visa-info">
                                <?php if ($meta['visa_included']==='1'): ?>
                                    <div class="re-badge re-badge--success" style="margin-bottom:.75rem;"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" style="display:inline-block; vertical-align:middle; margin-right:4px;"><polyline points="20 6 9 17 4 12"/></svg> eVisa Assistance Included</div>
                                <?php endif; ?>
                                <?php if ($meta['visa_info']): ?>
                                    <p><?php echo esc_html($meta['visa_info']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- TAB: ITINERARY -->
                <div id="re-tab-itinerary" class="re-package-tab-content" style="display:none;">
                    <h3>Day-by-Day Itinerary</h3>
                    <?php if ($itinerary): ?>
                        <div class="re-itinerary">
                            <?php foreach ($itinerary as $i => $day):
                                $parts = explode('|', $day, 2);
                                $title = trim($parts[0]);
                                $desc  = isset($parts[1]) ? trim($parts[1]) : '';
                            ?>
                                <div class="re-itinerary__item">
                                    <div class="re-itinerary__day">
                                        <span><?php echo esc_html(preg_replace('/Day\s*/i','',$title)); ?></span>
                                        <small>Day</small>
                                    </div>
                                    <div class="re-itinerary__content">
                                        <h4><?php echo esc_html($title); ?></h4>
                                        <?php if ($desc): ?><p><?php echo esc_html($desc); ?></p><?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p style="color:#7A7A8A;">Detailed itinerary will be provided upon booking confirmation. <a href="/contact" style="color:#0A6847;">Contact us</a> for more details.</p>
                    <?php endif; ?>
                </div>

                <!-- TAB: HOTELS -->
                <div id="re-tab-hotels" class="re-package-tab-content" style="display:none;">
                    <h3>Hotel Accommodations</h3>
                    <?php foreach (array('makkah','madinah') as $city):
                        $name  = $meta["hotel_{$city}_name"];
                        $stars = $meta["hotel_{$city}_stars"];
                        $dist  = $meta["hotel_{$city}_distance"];
                        $desc  = $meta["hotel_{$city}_description"];
                        $nights= $meta["hotel_{$city}_nights"];
                        if (!$name) continue;
                        $city_name = ucfirst($city) === 'Makkah' ? 'Makkah' : 'Madinah';
                    ?>
                        <div class="re-hotel-card">
                            <div class="re-hotel-card__header">
                                <div>
                                    <div class="re-hotel-card__city"><?php echo esc_html($city_name); ?></div>
                                    <h4 class="re-hotel-card__name"><?php echo esc_html($name); ?></h4>
                                    <?php if ($stars): ?>
                                        <div class="re-hotel-card__stars" style="color:#C5A572; display:flex; align-items:center; gap:2px; margin-top:0.25rem;">
                                            <?php for($s=0; $s<absint($stars); $s++): ?>
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" stroke="none" style="color:var(--re-color-secondary);"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                                            <?php endfor; ?>
                                            <span style="color:#666;font-size:.8rem; margin-left:4px;"> (<?php echo absint($stars); ?>-Star)</span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <?php if ($nights): ?>
                                    <div class="re-hotel-card__nights"><?php echo absint($nights); ?><small>Nights</small></div>
                                <?php endif; ?>
                            </div>
                            <?php if ($dist): ?>
                                <p class="re-hotel-card__distance">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0A6847" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    <?php echo esc_html($dist); ?>
                                </p>
                            <?php endif; ?>
                            <?php if ($desc): ?><p class="re-hotel-card__desc"><?php echo esc_html($desc); ?></p><?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- TAB: INCLUSIONS -->
                <div id="re-tab-inclusions" class="re-package-tab-content" style="display:none;">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:2rem;">
                        <div>
                            <h3 style="color:#0A6847;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0A6847" stroke-width="2.5" style="vertical-align:middle;margin-right:6px;"><polyline points="20 6 9 17 4 12"/></svg>
                                What's Included
                            </h3>
                            <?php if ($inclusions): ?>
                                <ul class="re-inclusions-list">
                                    <?php foreach ($inclusions as $item): ?>
                                        <li><?php echo esc_html($item); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p style="color:#7A7A8A;">Contact us for full inclusions details.</p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <h3 style="color:#DC3545;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#DC3545" stroke-width="2.5" style="vertical-align:middle;margin-right:6px;"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                Not Included
                            </h3>
                            <?php if ($exclusions): ?>
                                <ul class="re-exclusions-list">
                                    <?php foreach ($exclusions as $item): ?>
                                        <li><?php echo esc_html($item); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p style="color:#7A7A8A;">Contact us for details.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </div><!-- /re-package-main -->

            <!-- RIGHT: SIDEBAR -->
            <aside class="re-package-sidebar" aria-label="Booking sidebar">
                <div class="re-sidebar-card">
                    <div class="re-sidebar-card__status"><?php echo rawdah_get_status_badge($status); ?></div>

                    <!-- PRICING TABLE -->
                    <div class="re-sidebar-pricing">
                        <h3>Choose Your Room</h3>
                        <?php
                        $room_types = array(
                            'quad'   => array('Quad','4/room',$meta['price_quad'],$meta['price_early_bird_quad']),
                            'triple' => array('Triple','3/room',$meta['price_triple'],$meta['price_early_bird_triple']),
                            'double' => array('Double','2/room',$meta['price_double'],$meta['price_early_bird_double']),
                        );
                        foreach ($room_types as $type => list($label,$occ,$price,$eb)):
                            if (!$price) continue;
                            $is_eb = $eb && (!$meta['early_bird_deadline'] || strtotime($meta['early_bird_deadline']) > time());
                        ?>
                            <div class="re-sidebar-pricing__row">
                                <div>
                                    <strong><?php echo esc_html($label); ?></strong>
                                    <span class="re-sidebar-pricing__occ"><?php echo esc_html($occ); ?></span>
                                </div>
                                <div style="text-align:right;">
                                    <?php if ($is_eb && $eb): ?>
                                        <del style="color:#aaa;font-size:.85rem;"><?php echo esc_html(rawdah_format_price($price)); ?></del>
                                        <div class="re-sidebar-pricing__price re-sidebar-pricing__price--eb"><?php echo esc_html(rawdah_format_price($eb)); ?></div>
                                    <?php else: ?>
                                        <div class="re-sidebar-pricing__price"><?php echo esc_html(rawdah_format_price($price)); ?></div>
                                    <?php endif; ?>
                                    <span style="font-size:.75rem;color:#7A7A8A;">/ person</span>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <?php if ($meta['early_bird_deadline'] && strtotime($meta['early_bird_deadline']) > time()): ?>
                            <div class="re-sidebar-pricing__eb-notice">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                Early bird pricing ends <?php echo esc_html(gmdate('M j, Y', strtotime($meta['early_bird_deadline']))); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($meta['deposit_amount']): ?>
                        <p class="re-sidebar-deposit">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            <?php echo esc_html(rawdah_format_price($meta['deposit_amount'])); ?> deposit to secure your spot
                        </p>
                    <?php endif; ?>

                    <?php if ($is_open): ?>
                        <a href="/book-now" class="re-btn re-btn--primary re-btn--large" style="width:100%;text-align:center;display:block;">
                            Book This Package
                        </a>
                        <p style="text-align:center;font-size:.8rem;color:#7A7A8A;margin-top:.75rem;">No full payment required now</p>
                    <?php else: ?>
                        <a href="/contact" class="re-btn re-btn--outline" style="width:100%;text-align:center;display:block;">
                            Inquire About This Package
                        </a>
                    <?php endif; ?>

                    <!-- CONTACT BLOCK -->
                    <div class="re-sidebar-contact">
                        <p>Have questions?</p>
                        <a href="tel:+15617107979" class="re-sidebar-contact__phone">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                            +1 (561) 710-7979
                        </a>
                        <a href="mailto:info@rawdahexpress.com" class="re-sidebar-contact__email">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            info@rawdahexpress.com
                        </a>
                    </div>

                    <!-- TRUST BADGES -->
                    <div class="re-sidebar-trust">
                        <div class="re-sidebar-trust__item" style="display:flex; align-items:center; gap:8px; margin-bottom:8px;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color:var(--re-color-primary); flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg> Licensed Travel Agency</div>
                        <div class="re-sidebar-trust__item" style="display:flex; align-items:center; gap:8px; margin-bottom:8px;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--re-color-primary); flex-shrink:0;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg> Secure Booking</div>
                        <div class="re-sidebar-trust__item" style="display:flex; align-items:center; gap:8px;"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" stroke="none" style="color:var(--re-color-secondary); flex-shrink:0;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg> 5-Star Hotels Guaranteed</div>
                    </div>
                </div>
            </aside>

        </div><!-- /re-package-layout -->
    </div>
</section>

<!-- MOBILE BOOKING BAR -->
<div class="re-mobile-booking-bar" aria-label="Mobile booking bar">
    <div>
        <div class="re-mobile-booking-bar__label">Starting from</div>
        <div class="re-mobile-booking-bar__price"><?php echo $min_price ? esc_html(rawdah_format_price($min_price)) : 'Contact Us'; ?></div>
    </div>
    <?php if ($is_open): ?>
        <a href="/book-now" class="re-btn re-btn--primary">Book Now</a>
    <?php else: ?>
        <a href="/contact" class="re-btn re-btn--outline">Inquire</a>
    <?php endif; ?>
</div>

<!-- TAB SWITCHER SCRIPT -->
<script>
document.querySelectorAll('.re-package-tab').forEach(tab => {
    tab.addEventListener('click', () => {
        document.querySelectorAll('.re-package-tab').forEach(t => {
            t.classList.remove('re-package-tab--active');
            t.setAttribute('aria-selected','false');
        });
        document.querySelectorAll('.re-package-tab-content').forEach(c => c.style.display='none');
        tab.classList.add('re-package-tab--active');
        tab.setAttribute('aria-selected','true');
        const target = document.getElementById(tab.getAttribute('data-tab'));
        if(target) target.style.display='block';
    });
});
</script>

<?php get_footer(); ?>
