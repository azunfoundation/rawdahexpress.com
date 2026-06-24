<?php
/**
 * Template Name: Contact Us
 *
 * Contact page template for Rawdah Express.
 * Features AJAX contact form, contact info cards, WhatsApp CTA, and Google Maps.
 *
 * @package Rawdah_Express
 * @since 1.0.0
 */

get_header(); ?>

<!-- ============================================
     PAGE HERO
     ============================================ -->
<section class="re-page-hero" style="background-image: url('<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-contact.jpg' ) ); ?>');">
    <div class="re-page-hero__overlay"></div>
    <div class="re-container">
        <div class="re-page-hero__content">
            <h1 class="re-page-hero__title"><?php esc_html_e( 'Get In Touch', 'rawdah-express' ); ?></h1>
            <p class="re-page-hero__subtitle"><?php esc_html_e( 'We\'re here to help you plan your perfect Umrah journey', 'rawdah-express' ); ?></p>
            <nav class="re-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'rawdah-express' ); ?>">
                <ol class="re-breadcrumbs__list">
                    <li class="re-breadcrumbs__item">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="re-breadcrumbs__link"><?php esc_html_e( 'Home', 'rawdah-express' ); ?></a>
                    </li>
                    <li class="re-breadcrumbs__item re-breadcrumbs__item--active">
                        <span class="re-breadcrumbs__current"><?php esc_html_e( 'Contact', 'rawdah-express' ); ?></span>
                    </li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- ============================================
     CONTACT GRID
     ============================================ -->
<section class="re-section re-contact">
    <div class="re-container">
        <div class="re-contact__grid">
            <!-- Contact Form -->
            <div class="re-contact__form-wrapper" data-animate="fade-right">
                <h2 class="re-contact__form-title"><?php esc_html_e( 'Send Us a Message', 'rawdah-express' ); ?></h2>
                <p class="re-contact__form-subtitle"><?php esc_html_e( 'Fill out the form below and our team will respond within 24 hours.', 'rawdah-express' ); ?></p>

                <form id="re-contact-form" class="re-form" method="post" novalidate>
                    <?php wp_nonce_field( 'rawdah_contact_nonce', 'rawdah_contact_nonce_field' ); ?>
                    <input type="hidden" name="action" value="rawdah_handle_contact_form">

                    <!-- Success / Error Messages -->
                    <div id="re-contact-form-messages" class="re-form__messages" role="alert" aria-live="polite"></div>

                    <div class="re-form__row re-form__row--two">
                        <div class="re-form__group">
                            <label for="contact-name" class="re-form__label">
                                <?php esc_html_e( 'Full Name', 'rawdah-express' ); ?>
                                <span class="re-form__required" aria-label="<?php esc_attr_e( 'required', 'rawdah-express' ); ?>">*</span>
                            </label>
                            <input type="text"
                                   id="contact-name"
                                   name="contact_name"
                                   class="re-form__input"
                                   placeholder="<?php esc_attr_e( 'Your full name', 'rawdah-express' ); ?>"
                                   required
                                   autocomplete="name">
                            <span class="re-form__error" data-error="contact_name"></span>
                        </div>
                        <div class="re-form__group">
                            <label for="contact-email" class="re-form__label">
                                <?php esc_html_e( 'Email Address', 'rawdah-express' ); ?>
                                <span class="re-form__required" aria-label="<?php esc_attr_e( 'required', 'rawdah-express' ); ?>">*</span>
                            </label>
                            <input type="email"
                                   id="contact-email"
                                   name="contact_email"
                                   class="re-form__input"
                                   placeholder="<?php esc_attr_e( 'your@email.com', 'rawdah-express' ); ?>"
                                   required
                                   autocomplete="email">
                            <span class="re-form__error" data-error="contact_email"></span>
                        </div>
                    </div>

                    <div class="re-form__row re-form__row--two">
                        <div class="re-form__group">
                            <label for="contact-phone" class="re-form__label">
                                <?php esc_html_e( 'Phone Number', 'rawdah-express' ); ?>
                            </label>
                            <input type="tel"
                                   id="contact-phone"
                                   name="contact_phone"
                                   class="re-form__input"
                                   placeholder="<?php esc_attr_e( '+1 (555) 000-0000', 'rawdah-express' ); ?>"
                                   autocomplete="tel">
                            <span class="re-form__error" data-error="contact_phone"></span>
                        </div>
                        <div class="re-form__group">
                            <label for="contact-subject" class="re-form__label">
                                <?php esc_html_e( 'Subject', 'rawdah-express' ); ?>
                                <span class="re-form__required" aria-label="<?php esc_attr_e( 'required', 'rawdah-express' ); ?>">*</span>
                            </label>
                            <select id="contact-subject" name="contact_subject" class="re-form__select" required>
                                <option value=""><?php esc_html_e( 'Select a subject', 'rawdah-express' ); ?></option>
                                <option value="general"><?php esc_html_e( 'General Inquiry', 'rawdah-express' ); ?></option>
                                <option value="package"><?php esc_html_e( 'Package Information', 'rawdah-express' ); ?></option>
                                <option value="booking"><?php esc_html_e( 'Booking Question', 'rawdah-express' ); ?></option>
                                <option value="other"><?php esc_html_e( 'Other', 'rawdah-express' ); ?></option>
                            </select>
                            <span class="re-form__error" data-error="contact_subject"></span>
                        </div>
                    </div>

                    <div class="re-form__group">
                        <label for="contact-message" class="re-form__label">
                            <?php esc_html_e( 'Message', 'rawdah-express' ); ?>
                            <span class="re-form__required" aria-label="<?php esc_attr_e( 'required', 'rawdah-express' ); ?>">*</span>
                        </label>
                        <textarea id="contact-message"
                                  name="contact_message"
                                  class="re-form__textarea"
                                  rows="6"
                                  placeholder="<?php esc_attr_e( 'How can we help you?', 'rawdah-express' ); ?>"
                                  required></textarea>
                        <span class="re-form__error" data-error="contact_message"></span>
                    </div>

                    <button type="submit" class="re-btn re-btn--primary re-btn--lg re-btn--full" id="re-contact-submit">
                        <span class="re-btn__text"><?php esc_html_e( 'Send Message', 'rawdah-express' ); ?></span>
                        <span class="re-btn__loader" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
                        </span>
                    </button>
                </form>
            </div>

            <!-- Contact Info Sidebar -->
            <div class="re-contact__info" data-animate="fade-left">
                <h2 class="re-contact__info-title"><?php esc_html_e( 'Contact Information', 'rawdah-express' ); ?></h2>
                <p class="re-contact__info-subtitle"><?php esc_html_e( 'Reach out to us through any of these channels.', 'rawdah-express' ); ?></p>

                <!-- Phone -->
                <div class="re-contact__info-card">
                    <div class="re-contact__info-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>
                    </div>
                    <div class="re-contact__info-detail">
                        <h4 class="re-contact__info-label"><?php esc_html_e( 'Phone', 'rawdah-express' ); ?></h4>
                        <a href="tel:+15617107979" class="re-contact__info-value"><?php esc_html_e( '+1 (561) 710-7979', 'rawdah-express' ); ?></a>
                    </div>
                </div>

                <!-- Email -->
                <div class="re-contact__info-card">
                    <div class="re-contact__info-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                    </div>
                    <div class="re-contact__info-detail">
                        <h4 class="re-contact__info-label"><?php esc_html_e( 'Email', 'rawdah-express' ); ?></h4>
                        <a href="mailto:info@rawdahexpress.com" class="re-contact__info-value"><?php esc_html_e( 'info@rawdahexpress.com', 'rawdah-express' ); ?></a>
                    </div>
                </div>

                <!-- Address -->
                <div class="re-contact__info-card">
                    <div class="re-contact__info-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <div class="re-contact__info-detail">
                        <h4 class="re-contact__info-label"><?php esc_html_e( 'Address', 'rawdah-express' ); ?></h4>
                        <address class="re-contact__info-value re-contact__info-value--address">
                            <?php esc_html_e( '700 S Rosemary Ave, Suite 204 #2047', 'rawdah-express' ); ?><br>
                            <?php esc_html_e( 'West Palm Beach, FL 33401', 'rawdah-express' ); ?>
                        </address>
                    </div>
                </div>

                <!-- Business Hours -->
                <div class="re-contact__info-card">
                    <div class="re-contact__info-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div class="re-contact__info-detail">
                        <h4 class="re-contact__info-label"><?php esc_html_e( 'Business Hours', 'rawdah-express' ); ?></h4>
                        <span class="re-contact__info-value">
                            <?php esc_html_e( 'Mon–Fri: 9:00 AM – 6:00 PM EST', 'rawdah-express' ); ?><br>
                            <?php esc_html_e( 'Sat–Sun: By Appointment', 'rawdah-express' ); ?>
                        </span>
                    </div>
                </div>

                <!-- WhatsApp CTA -->
                <a href="https://wa.me/15617107979?text=<?php echo esc_attr( rawurlencode( 'Assalamu Alaikum, I am interested in learning more about Rawdah Express Umrah packages.' ) ); ?>"
                   class="re-btn re-btn--whatsapp re-btn--lg re-btn--full"
                   target="_blank"
                   rel="noopener noreferrer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    <?php esc_html_e( 'Chat on WhatsApp', 'rawdah-express' ); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     GOOGLE MAP
     ============================================ -->
<section class="re-section re-section--no-padding re-map">
    <div class="re-map__wrapper">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3565.9076!2d-80.0556!3d26.7112!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x88d8d7a5e5b7c1a1%3A0x1234567890abcdef!2s700+S+Rosemary+Ave%2C+West+Palm+Beach%2C+FL+33401!5e0!3m2!1sen!2sus!4v1700000000000!5m2!1sen!2sus"
            width="100%"
            height="450"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="<?php esc_attr_e( 'Rawdah Express office location on Google Maps', 'rawdah-express' ); ?>">
        </iframe>
    </div>
</section>

<!-- Contact Form AJAX Script -->
<script>
(function() {
    'use strict';

    const form = document.getElementById('re-contact-form');
    if (!form) return;

    const messagesEl = document.getElementById('re-contact-form-messages');
    const submitBtn  = document.getElementById('re-contact-submit');

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        /* Clear previous state */
        messagesEl.innerHTML   = '';
        messagesEl.className   = 're-form__messages';
        form.querySelectorAll('.re-form__error').forEach(function(el) { el.textContent = ''; });
        form.querySelectorAll('.re-form__input, .re-form__select, .re-form__textarea').forEach(function(el) {
            el.classList.remove('re-form__input--error');
        });

        /* Client-side validation */
        var errors = [];
        var name    = form.querySelector('[name="contact_name"]');
        var email   = form.querySelector('[name="contact_email"]');
        var subject = form.querySelector('[name="contact_subject"]');
        var message = form.querySelector('[name="contact_message"]');

        if (!name.value.trim()) {
            errors.push({ field: 'contact_name', msg: '<?php echo esc_js( __( 'Please enter your name.', 'rawdah-express' ) ); ?>' });
        }
        if (!email.value.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
            errors.push({ field: 'contact_email', msg: '<?php echo esc_js( __( 'Please enter a valid email address.', 'rawdah-express' ) ); ?>' });
        }
        if (!subject.value) {
            errors.push({ field: 'contact_subject', msg: '<?php echo esc_js( __( 'Please select a subject.', 'rawdah-express' ) ); ?>' });
        }
        if (!message.value.trim()) {
            errors.push({ field: 'contact_message', msg: '<?php echo esc_js( __( 'Please enter your message.', 'rawdah-express' ) ); ?>' });
        }

        if (errors.length) {
            errors.forEach(function(err) {
                var errEl = form.querySelector('[data-error="' + err.field + '"]');
                var input = form.querySelector('[name="' + err.field + '"]');
                if (errEl) errEl.textContent = err.msg;
                if (input) input.classList.add('re-form__input--error');
            });
            return;
        }

        /* Submit via AJAX */
        submitBtn.classList.add('re-btn--loading');
        submitBtn.disabled = true;

        var formData = new FormData(form);

        fetch('<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', {
            method: 'POST',
            body: formData
        })
        .then(function(response) { return response.json(); })
        .then(function(data) {
            submitBtn.classList.remove('re-btn--loading');
            submitBtn.disabled = false;

            if (data.success) {
                messagesEl.className = 're-form__messages re-form__messages--success';
                messagesEl.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg> ' + data.data.message;
                form.reset();
            } else {
                messagesEl.className = 're-form__messages re-form__messages--error';
                messagesEl.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg> ' + (data.data ? data.data.message : '<?php echo esc_js( __( 'Something went wrong. Please try again.', 'rawdah-express' ) ); ?>');
            }

            messagesEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        })
        .catch(function() {
            submitBtn.classList.remove('re-btn--loading');
            submitBtn.disabled = false;
            messagesEl.className = 're-form__messages re-form__messages--error';
            messagesEl.textContent = '<?php echo esc_js( __( 'A network error occurred. Please check your connection and try again.', 'rawdah-express' ) ); ?>';
        });
    });
})();
</script>

<?php get_footer(); ?>
