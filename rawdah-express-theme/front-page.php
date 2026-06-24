<?php
/**
 * Template Name: Home
 */
get_header(); 
$theme_uri = get_template_directory_uri();
?>

<!-- 1. HERO SECTION -->
<section class="re-hero">
    <div class="re-hero__bg" style="background-image: url('<?php echo esc_url($theme_uri); ?>/assets/images/hero-kaaba.jpg');"></div>
    <div class="re-hero__overlay"></div>
    <div class="re-container re-hero__content">
        <span class="re-hero__label">Umrah Elevated</span>
        <h1 class="re-hero__title">Experience Umrah With<br>Comfort, Confidence & Spiritual Guidance</h1>
        <p class="re-hero__subtitle">Expertly planned Umrah packages for families across America, with trusted support from booking to blessed return.</p>
        <div class="re-hero__actions">
            <a href="/umrah-packages/" class="re-btn re-btn--primary">View Packages</a>
            <a href="/contact/" class="re-btn re-btn--outline-white">Speak With Us</a>
        </div>
    </div>
</section>

<!-- 2. PACKAGES SECTION -->
<section class="re-section re-section--surface" id="packages">
    <div class="re-container">
        <div class="re-section-header">
            <span class="re-section-header__label">Spiritual Journeys</span>
            <h2 class="re-section-header__title">Our Premium Packages</h2>
            <p class="re-section-header__subtitle">Thoughtfully designed journeys for every family and budget.</p>
            <div class="re-section-header__line"></div>
        </div>
        <div class="re-packages-grid">
            <!-- Package 1 -->
            <article class="re-card re-package-card" aria-label="Economy Umrah package">
                <div class="re-card__image-wrap" style="height:220px; position:relative; overflow:hidden;">
                    <img src="<?php echo esc_url($theme_uri); ?>/assets/images/gallery/kaaba.jpg" alt="Economy Umrah" style="width:100%; height:100%; object-fit:cover;">
                </div>
                <div class="re-card__content">
                    <h3 class="re-card__title re-package-card__title">Economy Umrah Package</h3>
                    <p class="re-package-card__subtitle">A comfortable and affordable journey without compromising on the spiritual experience.</p>
                    <ul class="re-package-card__highlights">
                        <li>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0A6847" stroke-width="2.5" style="flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg>
                            4-Star Hotels in Makkah & Madinah
                        </li>
                        <li>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0A6847" stroke-width="2.5" style="flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg>
                            Tourist Visa Processing
                        </li>
                        <li>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0A6847" stroke-width="2.5" style="flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg>
                            Shared Transport
                        </li>
                        <li>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0A6847" stroke-width="2.5" style="flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg>
                            Basic Guided Ziyarat
                        </li>
                    </ul>
                </div>
                <div class="re-card__footer">
                    <a href="/book-now/" class="re-btn re-btn--primary re-btn--block">Book Now</a>
                </div>
            </article>

            <!-- Package 2 -->
            <article class="re-card re-package-card re-package-card--featured" aria-label="Premium Umrah package">
                <div class="re-card__image-wrap" style="height:220px; position:relative; overflow:hidden;">
                    <img src="<?php echo esc_url($theme_uri); ?>/assets/images/gallery/hotel.jpg" alt="Premium Umrah" style="width:100%; height:100%; object-fit:cover;">
                    <div class="re-card__badge" style="background:var(--re-color-secondary); color:var(--re-color-text-primary); font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; padding:0.375rem 0.875rem; border-radius:4px; position:absolute; top:1rem; right:1rem; z-index:10;">Most Popular</div>
                </div>
                <div class="re-card__content">
                    <h3 class="re-card__title re-package-card__title">Premium Umrah Package</h3>
                    <p class="re-package-card__subtitle">Our highly recommended package featuring luxury stays and exclusive guidance.</p>
                    <ul class="re-package-card__highlights">
                        <li>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0A6847" stroke-width="2.5" style="flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg>
                            5-Star Hotels (Steps from Haram)
                        </li>
                        <li>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0A6847" stroke-width="2.5" style="flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg>
                            Umrah Visa & Flights Included
                        </li>
                        <li>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0A6847" stroke-width="2.5" style="flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg>
                            Private VIP Transport
                        </li>
                        <li>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0A6847" stroke-width="2.5" style="flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg>
                            Exclusive Scholar Guided Ziyarat
                        </li>
                    </ul>
                </div>
                <div class="re-card__footer">
                    <a href="/book-now/" class="re-btn re-btn--secondary re-btn--block">Reserve Package</a>
                </div>
            </article>

            <!-- Package 3 -->
            <article class="re-card re-package-card" aria-label="Family Umrah package">
                <div class="re-card__image-wrap" style="height:220px; position:relative; overflow:hidden;">
                    <img src="<?php echo esc_url($theme_uri); ?>/assets/images/gallery/nabawi-sunset.jpg" alt="Family Umrah" style="width:100%; height:100%; object-fit:cover;">
                </div>
                <div class="re-card__content">
                    <h3 class="re-card__title re-package-card__title">Family Umrah Package</h3>
                    <p class="re-package-card__subtitle">Custom tailored for families, offering maximum comfort and childcare friendly options.</p>
                    <ul class="re-package-card__highlights">
                        <li>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0A6847" stroke-width="2.5" style="flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg>
                            Connecting Family Suites
                        </li>
                        <li>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0A6847" stroke-width="2.5" style="flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg>
                            Childcare & Wheelchair Assist
                        </li>
                        <li>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0A6847" stroke-width="2.5" style="flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg>
                            Family Private SUV Transport
                        </li>
                        <li>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0A6847" stroke-width="2.5" style="flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg>
                            Flexible Custom Itinerary
                        </li>
                    </ul>
                </div>
                <div class="re-card__footer">
                    <a href="/book-now/" class="re-btn re-btn--primary re-btn--block">Book Now</a>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- 3. WHY CHOOSE US -->
<section class="re-section">
    <div class="re-container">
        <div class="re-section-header">
            <span class="re-section-header__label">Our Strengths</span>
            <h2 class="re-section-header__title">Why Families Choose Us</h2>
            <p class="re-section-header__subtitle">Decades of experience delivering trusted, peaceful journeys.</p>
            <div class="re-section-header__line"></div>
        </div>
        <div class="re-features-grid">
            <div class="re-feature-card">
                <div class="re-feature-card__icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></div>
                <h4 class="re-feature-card__title">Experienced Team</h4>
                <p class="re-feature-card__text">Guided by scholars and logistics experts who know every step.</p>
            </div>
            <div class="re-feature-card">
                <div class="re-feature-card__icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg></div>
                <h4 class="re-feature-card__title">Visa Assistance</h4>
                <p class="re-feature-card__text">Hassle-free, guaranteed visa processing and document handling.</p>
            </div>
            <div class="re-feature-card">
                <div class="re-feature-card__icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect><path d="M9 22v-4h6v4"></path><path d="M8 6h.01"></path><path d="M16 6h.01"></path><path d="M12 6h.01"></path><path d="M12 10h.01"></path><path d="M12 14h.01"></path><path d="M16 10h.01"></path><path d="M16 14h.01"></path><path d="M8 10h.01"></path><path d="M8 14h.01"></path></svg></div>
                <h4 class="re-feature-card__title">Premium Hotels</h4>
                <p class="re-feature-card__text">Curated 4 and 5-star stays within walking distance of the Haram.</p>
            </div>
            <div class="re-feature-card">
                <div class="re-feature-card__icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon></svg></div>
                <h4 class="re-feature-card__title">Guided Experience</h4>
                <p class="re-feature-card__text">Spiritual guidance throughout your entire rituals and Ziyarat.</p>
            </div>
            <div class="re-feature-card">
                <div class="re-feature-card__icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg></div>
                <h4 class="re-feature-card__title">Family Support</h4>
                <p class="re-feature-card__text">Specialized assistance for elderly, children, and large groups.</p>
            </div>
            <div class="re-feature-card">
                <div class="re-feature-card__icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg></div>
                <h4 class="re-feature-card__title">24/7 Support</h4>
                <p class="re-feature-card__text">Round-the-clock dedicated support team while you are in Saudi.</p>
            </div>
        </div>
    </div>
</section>

<!-- 4. JOURNEY PROCESS -->
<section class="re-section re-section--primary">
    <div class="re-container">
        <div class="re-section-header re-section-header--white">
            <span class="re-section-header__label">Our Methodology</span>
            <h2 class="re-section-header__title">A Journey Built on Trust</h2>
            <p class="re-section-header__subtitle">How we guide you from your home to the holy lands and back.</p>
            <div class="re-section-header__line"></div>
        </div>
        <div class="re-process">
            <div class="re-process__step">
                <div class="re-process__num">1</div>
                <h5 class="re-process__title">Consultation</h5>
            </div>
            <div class="re-process__step">
                <div class="re-process__num">2</div>
                <h5 class="re-process__title">Package Selection</h5>
            </div>
            <div class="re-process__step">
                <div class="re-process__num">3</div>
                <h5 class="re-process__title">Visa & Booking</h5>
            </div>
            <div class="re-process__step">
                <div class="re-process__num">4</div>
                <h5 class="re-process__title">Travel Guidance</h5>
            </div>
            <div class="re-process__step">
                <div class="re-process__num">5</div>
                <h5 class="re-process__title">Blessed Return</h5>
            </div>
        </div>
    </div>
</section>

<!-- 5. FEATURED CALLOUT -->
<section class="re-section">
    <div class="re-container">
        <div class="re-callout">
            <img src="<?php echo esc_url($theme_uri); ?>/assets/images/gallery/tawaf.jpg" alt="Thanksgiving Umrah" class="re-callout__image">
            <div class="re-callout__content">
                <h2 class="re-callout__title">Thanksgiving 2026 Group Umrah</h2>
                <p class="re-callout__text">Join our exclusive guided group departing this Thanksgiving. Perfect for families looking to utilize the holiday break for a deeply spiritual experience. Seats are strictly limited to ensure a high-quality, personalized journey.</p>
                <a href="/umrah-packages/" class="re-btn re-btn--secondary">View Details & Pricing</a>
            </div>
        </div>
    </div>
</section>

<!-- 6. TESTIMONIALS -->
<section class="re-section re-section--surface">
    <div class="re-container">
        <div class="re-section-header">
            <span class="re-section-header__label">Testimonials</span>
            <h2 class="re-section-header__title">Trusted by Families Across America</h2>
            <div class="re-section-header__line"></div>
        </div>
        <div class="re-testimonials__grid">
            <!-- Review 1 -->
            <div class="re-review-card">
                <div class="re-review-card__stars">
                    <?php for($i=0; $i<5; $i++): ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" stroke="none" style="color:var(--re-color-secondary);"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                    <?php endfor; ?>
                </div>
                <p class="re-review-card__content">"An absolutely seamless experience. The guides were knowledgeable and the hotels were incredibly close to the Haram."</p>
                <div class="re-review-card__author">
                    <div class="re-review-card__avatar">
                        <img src="<?php echo esc_url($theme_uri); ?>/assets/images/avatar-ahmad.jpg" alt="Ahmad Family">
                    </div>
                    <div>
                        <h4 class="re-review-card__name">Ahmad Family</h4>
                        <p class="re-review-card__location">Chicago, IL</p>
                    </div>
                </div>
            </div>
            <!-- Review 2 -->
            <div class="re-review-card">
                <div class="re-review-card__stars">
                    <?php for($i=0; $i<5; $i++): ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" stroke="none" style="color:var(--re-color-secondary);"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                    <?php endfor; ?>
                </div>
                <p class="re-review-card__content">"They took care of our elderly parents with wheelchair assistance and incredible patience. Highly recommended for families."</p>
                <div class="re-review-card__author">
                    <div class="re-review-card__avatar">
                        <img src="<?php echo esc_url($theme_uri); ?>/assets/images/avatar-fatima.jpg" alt="Fatima S.">
                    </div>
                    <div>
                        <h4 class="re-review-card__name">Fatima S.</h4>
                        <p class="re-review-card__location">New York, NY</p>
                    </div>
                </div>
            </div>
            <!-- Review 3 -->
            <div class="re-review-card">
                <div class="re-review-card__stars">
                    <?php for($i=0; $i<5; $i++): ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" stroke="none" style="color:var(--re-color-secondary);"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                    <?php endfor; ?>
                </div>
                <p class="re-review-card__content">"From visa processing to the flights and VIP transport, everything was 5-star. Rawdah Express exceeded all expectations."</p>
                <div class="re-review-card__author">
                    <div class="re-review-card__avatar">
                        <img src="<?php echo esc_url($theme_uri); ?>/assets/images/avatar-omar.jpg" alt="Omar K.">
                    </div>
                    <div>
                        <h4 class="re-review-card__name">Omar K.</h4>
                        <p class="re-review-card__location">Dallas, TX</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 7. GALLERY -->
<section class="re-section">
    <div class="re-container">
        <div class="re-section-header">
            <span class="re-section-header__label">Visual Highlights</span>
            <h2 class="re-section-header__title">Glimpses of the Journey</h2>
            <div class="re-section-header__line"></div>
        </div>
        <div class="re-gallery__grid">
            <div class="re-gallery__item"><img src="<?php echo esc_url($theme_uri); ?>/assets/images/gallery/kaaba.jpg" alt="Kaaba" class="re-gallery__image"></div>
            <div class="re-gallery__item"><img src="<?php echo esc_url($theme_uri); ?>/assets/images/gallery/nabawi-sunset.jpg" alt="Masjid an-Nabawi" class="re-gallery__image"></div>
            <div class="re-gallery__item"><img src="<?php echo esc_url($theme_uri); ?>/assets/images/gallery/uhud.jpg" alt="Mount Uhud" class="re-gallery__image"></div>
            <div class="re-gallery__item"><img src="<?php echo esc_url($theme_uri); ?>/assets/images/gallery/tawaf.jpg" alt="Tawaf" class="re-gallery__image"></div>
            <div class="re-gallery__item"><img src="<?php echo esc_url($theme_uri); ?>/assets/images/gallery/hotel.jpg" alt="Premium Hotels" class="re-gallery__image"></div>
            <div class="re-gallery__item"><img src="<?php echo esc_url($theme_uri); ?>/assets/images/gallery/ziyarat.jpg" alt="Ziyarat" class="re-gallery__image"></div>
        </div>
    </div>
</section>

<!-- 8. FAQS -->
<section class="re-section re-section--surface">
    <div class="re-container">
        <div class="re-section-header">
            <span class="re-section-header__label">Common Inquiries</span>
            <h2 class="re-section-header__title">Frequently Asked Questions</h2>
            <div class="re-section-header__line"></div>
        </div>
        <div class="re-container--narrow">
            <details class="re-faq__item" style="margin-bottom: 1rem;">
                <summary class="re-faq__question">Do you assist with the Umrah Visa?</summary>
                <div class="re-faq__answer-content">
                    <p>Yes, our team handles the complete visa application process for you, ensuring a guaranteed and smooth approval.</p>
                </div>
            </details>
            <details class="re-faq__item" style="margin-bottom: 1rem;">
                <summary class="re-faq__question">Can I customize my family package?</summary>
                <div class="re-faq__answer-content">
                    <p>Absolutely. We offer tailored packages to accommodate specific hotel requests, connecting rooms, and customized transport.</p>
                </div>
            </details>
            <details class="re-faq__item" style="margin-bottom: 1rem;">
                <summary class="re-faq__question">Are flights included in the price?</summary>
                <div class="re-faq__answer-content">
                    <p>Flights are included in our Premium and Group packages. Economy and custom packages can be structured with or without flights based on your preference.</p>
                </div>
            </details>
            <details class="re-faq__item" style="margin-bottom: 1rem;">
                <summary class="re-faq__question">What kind of support is available in Saudi Arabia?</summary>
                <div class="re-faq__answer-content">
                    <p>We have a dedicated on-ground team in both Makkah and Madinah available 24/7 to assist with any logistical or spiritual needs.</p>
                </div>
            </details>
        </div>
    </div>
</section>

<!-- 9. FINAL CTA -->
<section class="re-cta-section">
    <div class="re-container">
        <h2 class="re-section-header__title" style="color: #fff;">Begin Your Sacred Journey Today</h2>
        <p style="margin-bottom: 2rem; margin-inline: auto;">Let us take care of the details so you can focus on your spiritual connection.</p>
        <div class="re-btn-group re-btn-group--center">
            <a href="/umrah-packages/" class="re-btn re-btn--secondary">View Packages</a>
            <a href="https://wa.me/1234567890" target="_blank" class="re-btn re-btn--outline-white">WhatsApp Us</a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
