/**
 * Rawdah Express - Main JavaScript
 * Premium Umrah Travel Website
 * 
 * Handles: Preloader, Sticky Header, Mobile Menu, Smooth Scrolling,
 * Scroll Animations, Parallax, Counter Animations, Accordion,
 * Lightbox Gallery, Testimonial Slider, Contact Form
 */

(function() {
    'use strict';

    /* ========================================
     * PRELOADER
     * ======================================== */
    const Preloader = {
        init() {
            const preloader = document.getElementById('preloader');
            if (!preloader) return;
            
            window.addEventListener('load', () => {
                preloader.classList.add('re-preloader--hidden');
                setTimeout(() => {
                    preloader.style.display = 'none';
                    document.body.classList.add('re-loaded');
                }, 600);
            });

            // Fallback: hide after 4 seconds regardless
            setTimeout(() => {
                if (preloader && !preloader.classList.contains('re-preloader--hidden')) {
                    preloader.classList.add('re-preloader--hidden');
                    setTimeout(() => {
                        preloader.style.display = 'none';
                        document.body.classList.add('re-loaded');
                    }, 600);
                }
            }, 4000);
        }
    };

    /* ========================================
     * STICKY HEADER
     * ======================================== */
    const StickyHeader = {
        header: null,
        lastScroll: 0,
        scrollThreshold: 80,

        init() {
            this.header = document.getElementById('site-header');
            if (!this.header) return;

            window.addEventListener('scroll', () => this.onScroll(), { passive: true });
            this.onScroll(); // Check initial state
        },

        onScroll() {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > this.scrollThreshold) {
                this.header.classList.add('re-header--scrolled');
            } else {
                this.header.classList.remove('re-header--scrolled');
            }

            // Hide/show on scroll direction (desktop only)
            if (window.innerWidth > 1023) {
                if (currentScroll > this.lastScroll && currentScroll > 300) {
                    this.header.classList.add('re-header--hidden');
                } else {
                    this.header.classList.remove('re-header--hidden');
                }
            }

            this.lastScroll = currentScroll;
        }
    };

    /* ========================================
     * MOBILE MENU
     * ======================================== */
    const MobileMenu = {
        menu: null,
        toggle: null,
        overlay: null,
        closeBtn: null,
        isOpen: false,

        init() {
            this.menu = document.getElementById('mobile-menu');
            this.toggle = document.getElementById('menu-toggle');
            if (!this.menu || !this.toggle) return;

            this.overlay = this.menu.querySelector('.re-mobile-menu__overlay');
            this.closeBtn = this.menu.querySelector('.re-mobile-menu__close');

            this.toggle.addEventListener('click', () => this.open());
            if (this.overlay) this.overlay.addEventListener('click', () => this.close());
            if (this.closeBtn) this.closeBtn.addEventListener('click', () => this.close());

            // Close on link click
            const links = this.menu.querySelectorAll('.re-mobile-menu__nav a');
            links.forEach(link => {
                link.addEventListener('click', () => this.close());
            });

            // Close on escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && this.isOpen) this.close();
            });
        },

        open() {
            this.isOpen = true;
            this.menu.classList.add('re-mobile-menu--open');
            this.toggle.classList.add('re-header__hamburger--active');
            document.body.style.overflow = 'hidden';
            // Focus trap
            const firstLink = this.menu.querySelector('.re-mobile-menu__nav a');
            if (firstLink) firstLink.focus();
        },

        close() {
            this.isOpen = false;
            this.menu.classList.remove('re-mobile-menu--open');
            this.toggle.classList.remove('re-header__hamburger--active');
            document.body.style.overflow = '';
            this.toggle.focus();
        }
    };

    /* ========================================
     * SMOOTH SCROLLING
     * ======================================== */
    const SmoothScroll = {
        init() {
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', (e) => {
                    const targetId = anchor.getAttribute('href');
                    if (targetId === '#') return;

                    const target = document.querySelector(targetId);
                    if (!target) return;

                    e.preventDefault();
                    const headerOffset = 80;
                    const elementPosition = target.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                });
            });
        }
    };

    /* ========================================
     * SCROLL ANIMATIONS (Intersection Observer)
     * ======================================== */
    const ScrollAnimations = {
        observer: null,

        init() {
            if (!('IntersectionObserver' in window)) {
                // Fallback: show all elements
                document.querySelectorAll('.re-animate').forEach(el => {
                    el.classList.add('re-animate--visible');
                });
                return;
            }

            const options = {
                root: null,
                rootMargin: '0px 0px -60px 0px',
                threshold: 0.1
            };

            this.observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('re-animate--visible');
                        this.observer.unobserve(entry.target);
                    }
                });
            }, options);

            document.querySelectorAll('.re-animate').forEach(el => {
                this.observer.observe(el);
            });
        }
    };

    /* ========================================
     * STAGGER ANIMATION (children animate sequentially)
     * ======================================== */
    const StaggerAnimation = {
        init() {
            if (!('IntersectionObserver' in window)) return;

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const children = entry.target.querySelectorAll('.re-animate');
                        children.forEach((child, index) => {
                            setTimeout(() => {
                                child.classList.add('re-animate--visible');
                            }, index * 120);
                        });
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.re-stagger-parent').forEach(el => {
                observer.observe(el);
            });
        }
    };

    /* ========================================
     * COUNTER ANIMATION
     * ======================================== */
    const CounterAnimation = {
        init() {
            if (!('IntersectionObserver' in window)) return;

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        this.animateCounter(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });

            document.querySelectorAll('[data-counter]').forEach(el => {
                observer.observe(el);
            });
        },

        animateCounter(el) {
            const target = parseInt(el.getAttribute('data-counter'), 10);
            const suffix = el.getAttribute('data-counter-suffix') || '';
            const prefix = el.getAttribute('data-counter-prefix') || '';
            const duration = 2000;
            const start = 0;
            const startTime = performance.now();

            const animate = (currentTime) => {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                
                // Ease out cubic
                const eased = 1 - Math.pow(1 - progress, 3);
                const current = Math.floor(eased * (target - start) + start);
                
                el.textContent = prefix + current.toLocaleString() + suffix;
                
                if (progress < 1) {
                    requestAnimationFrame(animate);
                } else {
                    el.textContent = prefix + target.toLocaleString() + suffix;
                }
            };

            requestAnimationFrame(animate);
        }
    };

    /* ========================================
     * ACCORDION
     * ======================================== */
    const Accordion = {
        init() {
            document.querySelectorAll('.re-accordion').forEach(accordion => {
                const items = accordion.querySelectorAll('.re-accordion__header');
                
                items.forEach(header => {
                    header.addEventListener('click', () => {
                        const item = header.parentElement;
                        const isActive = item.classList.contains('re-accordion__item--active');
                        const body = item.querySelector('.re-accordion__body');
                        const inner = body ? body.querySelector('.re-accordion__body-inner') : null;
                        
                        // Close all items in this accordion (optional: for single-open behavior)
                        const siblings = accordion.querySelectorAll('.re-accordion__item--active');
                        siblings.forEach(sibling => {
                            if (sibling !== item) {
                                sibling.classList.remove('re-accordion__item--active');
                                const sibBody = sibling.querySelector('.re-accordion__body');
                                if (sibBody) sibBody.style.maxHeight = '0';
                                sibling.querySelector('.re-accordion__header').setAttribute('aria-expanded', 'false');
                            }
                        });
                        
                        // Toggle current item
                        if (isActive) {
                            item.classList.remove('re-accordion__item--active');
                            if (body) body.style.maxHeight = '0';
                            header.setAttribute('aria-expanded', 'false');
                        } else {
                            item.classList.add('re-accordion__item--active');
                            if (body && inner) {
                                body.style.maxHeight = inner.scrollHeight + 40 + 'px';
                            }
                            header.setAttribute('aria-expanded', 'true');
                        }
                    });

                    // Keyboard support
                    header.addEventListener('keydown', (e) => {
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            header.click();
                        }
                    });
                });
            });
        }
    };

    /* ========================================
     * TESTIMONIAL SLIDER
     * ======================================== */
    const TestimonialSlider = {
        currentSlide: 0,
        totalSlides: 0,
        slider: null,
        track: null,
        dots: null,
        autoplayInterval: null,
        autoplayDelay: 6000,

        init() {
            this.slider = document.querySelector('.re-testimonial-slider');
            if (!this.slider) return;

            this.track = this.slider.querySelector('.re-slider__track');
            if (!this.track) return;

            this.totalSlides = this.track.children.length;
            if (this.totalSlides <= 1) return;

            this.createControls();
            this.updateSlide();
            this.startAutoplay();

            // Pause autoplay on hover
            this.slider.addEventListener('mouseenter', () => this.stopAutoplay());
            this.slider.addEventListener('mouseleave', () => this.startAutoplay());

            // Touch support
            let touchStartX = 0;
            let touchEndX = 0;
            this.slider.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });
            this.slider.addEventListener('touchend', (e) => {
                touchEndX = e.changedTouches[0].screenX;
                const diff = touchStartX - touchEndX;
                if (Math.abs(diff) > 50) {
                    if (diff > 0) this.next();
                    else this.prev();
                }
            }, { passive: true });
        },

        createControls() {
            // Dots
            const dotsContainer = document.createElement('div');
            dotsContainer.className = 're-slider__dots';
            for (let i = 0; i < this.totalSlides; i++) {
                const dot = document.createElement('button');
                dot.className = 're-slider__dot';
                dot.setAttribute('aria-label', `Go to slide ${i + 1}`);
                dot.addEventListener('click', () => this.goTo(i));
                dotsContainer.appendChild(dot);
            }
            this.slider.appendChild(dotsContainer);
            this.dots = dotsContainer.querySelectorAll('.re-slider__dot');

            // Arrows
            const prevBtn = document.createElement('button');
            prevBtn.className = 're-slider__arrow re-slider__arrow--prev';
            prevBtn.innerHTML = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15,18 9,12 15,6"/></svg>';
            prevBtn.setAttribute('aria-label', 'Previous testimonial');
            prevBtn.addEventListener('click', () => this.prev());

            const nextBtn = document.createElement('button');
            nextBtn.className = 're-slider__arrow re-slider__arrow--next';
            nextBtn.innerHTML = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9,6 15,12 9,18"/></svg>';
            nextBtn.setAttribute('aria-label', 'Next testimonial');
            nextBtn.addEventListener('click', () => this.next());

            this.slider.appendChild(prevBtn);
            this.slider.appendChild(nextBtn);
        },

        goTo(index) {
            this.currentSlide = index;
            this.updateSlide();
        },

        next() {
            this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
            this.updateSlide();
        },

        prev() {
            this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
            this.updateSlide();
        },

        updateSlide() {
            if (!this.track) return;
            this.track.style.transform = `translateX(-${this.currentSlide * 100}%)`;
            
            if (this.dots) {
                this.dots.forEach((dot, i) => {
                    dot.classList.toggle('re-slider__dot--active', i === this.currentSlide);
                });
            }
        },

        startAutoplay() {
            this.stopAutoplay();
            this.autoplayInterval = setInterval(() => this.next(), this.autoplayDelay);
        },

        stopAutoplay() {
            if (this.autoplayInterval) {
                clearInterval(this.autoplayInterval);
                this.autoplayInterval = null;
            }
        }
    };

    /* ========================================
     * LIGHTBOX GALLERY
     * ======================================== */
    const Lightbox = {
        lightbox: null,
        images: [],
        currentIndex: 0,

        init() {
            const galleryItems = document.querySelectorAll('.re-gallery__item[data-lightbox]');
            if (!galleryItems.length) return;

            this.images = Array.from(galleryItems).map(item => ({
                src: item.getAttribute('data-lightbox'),
                caption: item.getAttribute('data-caption') || ''
            }));

            this.createLightbox();

            galleryItems.forEach((item, index) => {
                item.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.open(index);
                });
                item.style.cursor = 'pointer';
            });
        },

        createLightbox() {
            this.lightbox = document.createElement('div');
            this.lightbox.className = 're-lightbox';
            this.lightbox.id = 'lightbox';
            this.lightbox.setAttribute('role', 'dialog');
            this.lightbox.setAttribute('aria-modal', 'true');
            this.lightbox.innerHTML = `
                <div class="re-lightbox__overlay"></div>
                <button class="re-lightbox__close" aria-label="Close lightbox">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
                <button class="re-lightbox__prev" aria-label="Previous image">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="15,18 9,12 15,6"/>
                    </svg>
                </button>
                <button class="re-lightbox__next" aria-label="Next image">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9,6 15,12 9,18"/>
                    </svg>
                </button>
                <div class="re-lightbox__content">
                    <img class="re-lightbox__image" src="" alt="">
                    <p class="re-lightbox__caption"></p>
                </div>
                <div class="re-lightbox__counter"></div>
            `;
            document.body.appendChild(this.lightbox);

            // Event listeners
            this.lightbox.querySelector('.re-lightbox__close').addEventListener('click', () => this.close());
            this.lightbox.querySelector('.re-lightbox__overlay').addEventListener('click', () => this.close());
            this.lightbox.querySelector('.re-lightbox__prev').addEventListener('click', () => this.prev());
            this.lightbox.querySelector('.re-lightbox__next').addEventListener('click', () => this.next());

            document.addEventListener('keydown', (e) => {
                if (!this.lightbox.classList.contains('re-lightbox--open')) return;
                if (e.key === 'Escape') this.close();
                if (e.key === 'ArrowLeft') this.prev();
                if (e.key === 'ArrowRight') this.next();
            });
        },

        open(index) {
            this.currentIndex = index;
            this.updateImage();
            this.lightbox.classList.add('re-lightbox--open');
            document.body.style.overflow = 'hidden';
        },

        close() {
            this.lightbox.classList.remove('re-lightbox--open');
            document.body.style.overflow = '';
        },

        prev() {
            this.currentIndex = (this.currentIndex - 1 + this.images.length) % this.images.length;
            this.updateImage();
        },

        next() {
            this.currentIndex = (this.currentIndex + 1) % this.images.length;
            this.updateImage();
        },

        updateImage() {
            const img = this.lightbox.querySelector('.re-lightbox__image');
            const caption = this.lightbox.querySelector('.re-lightbox__caption');
            const counter = this.lightbox.querySelector('.re-lightbox__counter');

            img.src = this.images[this.currentIndex].src;
            img.alt = this.images[this.currentIndex].caption;
            caption.textContent = this.images[this.currentIndex].caption;
            counter.textContent = `${this.currentIndex + 1} / ${this.images.length}`;
        }
    };

    /* ========================================
     * PARALLAX EFFECT
     * ======================================== */
    const Parallax = {
        elements: [],

        init() {
            this.elements = document.querySelectorAll('[data-parallax]');
            if (!this.elements.length) return;
            
            // Only enable on desktop
            if (window.innerWidth < 1024) return;

            window.addEventListener('scroll', () => this.onScroll(), { passive: true });
        },

        onScroll() {
            const scrollY = window.pageYOffset;
            this.elements.forEach(el => {
                const speed = parseFloat(el.getAttribute('data-parallax')) || 0.3;
                const rect = el.getBoundingClientRect();
                const visible = rect.top < window.innerHeight && rect.bottom > 0;
                if (visible) {
                    const yPos = -(scrollY * speed);
                    el.style.transform = `translate3d(0, ${yPos}px, 0)`;
                }
            });
        }
    };

    /* ========================================
     * CONTACT FORM HANDLER
     * ======================================== */
    const ContactForm = {
        init() {
            const form = document.getElementById('contact-form');
            if (!form) return;

            form.addEventListener('submit', (e) => {
                e.preventDefault();
                this.submitForm(form);
            });
        },

        async submitForm(form) {
            const submitBtn = form.querySelector('[type="submit"]');
            const originalText = submitBtn.textContent;
            const messageDiv = form.querySelector('.re-form-message');

            // Validate
            if (!this.validate(form)) return;

            // Show loading
            submitBtn.textContent = 'Sending...';
            submitBtn.disabled = true;

            try {
                const formData = new FormData(form);
                formData.append('action', 'rawdah_contact_form');
                formData.append('nonce', rawdahAjax.nonce);

                const response = await fetch(rawdahAjax.ajaxurl, {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    if (messageDiv) {
                        messageDiv.className = 're-form-message re-form-message--success';
                        messageDiv.textContent = 'Thank you for your message! We will get back to you within 24-48 hours.';
                        messageDiv.style.display = 'block';
                    }
                    form.reset();
                    Toast.show('Message sent successfully!', 'success');
                } else {
                    if (messageDiv) {
                        messageDiv.className = 're-form-message re-form-message--error';
                        messageDiv.textContent = data.data || 'Something went wrong. Please try again.';
                        messageDiv.style.display = 'block';
                    }
                    Toast.show('Failed to send message. Please try again.', 'error');
                }
            } catch (error) {
                if (messageDiv) {
                    messageDiv.className = 're-form-message re-form-message--error';
                    messageDiv.textContent = 'Network error. Please check your connection and try again.';
                    messageDiv.style.display = 'block';
                }
            } finally {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }
        },

        validate(form) {
            let valid = true;
            const required = form.querySelectorAll('[required]');
            
            // Clear previous errors
            form.querySelectorAll('.re-form-error').forEach(el => el.remove());
            form.querySelectorAll('.re-form-input--error').forEach(el => {
                el.classList.remove('re-form-input--error');
            });

            required.forEach(field => {
                if (!field.value.trim()) {
                    valid = false;
                    field.classList.add('re-form-input--error');
                    const error = document.createElement('span');
                    error.className = 're-form-error';
                    error.textContent = 'This field is required';
                    field.parentNode.appendChild(error);
                }

                // Email validation
                if (field.type === 'email' && field.value.trim()) {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(field.value.trim())) {
                        valid = false;
                        field.classList.add('re-form-input--error');
                        const error = document.createElement('span');
                        error.className = 're-form-error';
                        error.textContent = 'Please enter a valid email address';
                        field.parentNode.appendChild(error);
                    }
                }
            });

            return valid;
        }
    };

    /* ========================================
     * NEWSLETTER FORM HANDLER
     * ======================================== */
    const Newsletter = {
        init() {
            const forms = document.querySelectorAll('.re-newsletter-form');
            forms.forEach(form => {
                form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    this.submit(form);
                });
            });
        },

        async submit(form) {
            const emailInput = form.querySelector('input[type="email"]');
            const submitBtn = form.querySelector('button');
            if (!emailInput || !emailInput.value.trim()) return;

            submitBtn.disabled = true;
            submitBtn.textContent = '...';

            try {
                const formData = new FormData();
                formData.append('action', 'rawdah_newsletter');
                formData.append('email', emailInput.value.trim());
                formData.append('nonce', rawdahAjax.nonce);

                const response = await fetch(rawdahAjax.ajaxurl, {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();
                if (data.success) {
                    Toast.show('Thank you for subscribing!', 'success');
                    emailInput.value = '';
                } else {
                    Toast.show('Could not subscribe. Please try again.', 'error');
                }
            } catch (error) {
                Toast.show('Network error. Please try again.', 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Subscribe';
            }
        }
    };

    /* ========================================
     * TOAST NOTIFICATIONS
     * ======================================== */
    const Toast = {
        show(message, type = 'success', duration = 4000) {
            const toast = document.createElement('div');
            toast.className = `re-toast re-toast--${type}`;
            toast.innerHTML = `
                <span class="re-toast__icon">${type === 'success' ? '✓' : '✕'}</span>
                <span class="re-toast__message">${message}</span>
                <button class="re-toast__close" aria-label="Close notification">&times;</button>
            `;
            
            document.body.appendChild(toast);

            // Trigger animation
            requestAnimationFrame(() => {
                toast.classList.add('re-toast--visible');
            });

            // Close button
            toast.querySelector('.re-toast__close').addEventListener('click', () => {
                this.dismiss(toast);
            });

            // Auto dismiss
            setTimeout(() => this.dismiss(toast), duration);
        },

        dismiss(toast) {
            toast.classList.remove('re-toast--visible');
            toast.classList.add('re-toast--hiding');
            setTimeout(() => {
                if (toast.parentNode) toast.parentNode.removeChild(toast);
            }, 300);
        }
    };

    /* ========================================
     * HERO SCROLL INDICATOR
     * ======================================== */
    const HeroScroll = {
        init() {
            const indicator = document.querySelector('.re-hero__scroll-indicator');
            if (!indicator) return;

            indicator.addEventListener('click', () => {
                const hero = document.querySelector('.re-hero');
                if (hero) {
                    const nextSection = hero.nextElementSibling;
                    if (nextSection) {
                        nextSection.scrollIntoView({ behavior: 'smooth' });
                    }
                }
            });

            // Fade out on scroll
            window.addEventListener('scroll', () => {
                if (window.pageYOffset > 200) {
                    indicator.style.opacity = '0';
                    indicator.style.pointerEvents = 'none';
                } else {
                    indicator.style.opacity = '1';
                    indicator.style.pointerEvents = 'auto';
                }
            }, { passive: true });
        }
    };

    /* ========================================
     * BACK TO TOP BUTTON
     * ======================================== */
    const BackToTop = {
        button: null,

        init() {
            this.button = document.createElement('button');
            this.button.className = 're-back-to-top';
            this.button.setAttribute('aria-label', 'Back to top');
            this.button.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="18,15 12,9 6,15"/></svg>';
            document.body.appendChild(this.button);

            this.button.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });

            window.addEventListener('scroll', () => {
                if (window.pageYOffset > 600) {
                    this.button.classList.add('re-back-to-top--visible');
                } else {
                    this.button.classList.remove('re-back-to-top--visible');
                }
            }, { passive: true });
        }
    };

    /* ========================================
     * FORM INPUT FOCUS EFFECTS
     * ======================================== */
    const FormEffects = {
        init() {
            // Floating label effect
            document.querySelectorAll('.re-form-input, .re-form-select, .re-form-textarea').forEach(input => {
                // Add focus class to parent
                input.addEventListener('focus', () => {
                    input.parentElement.classList.add('re-form-group--focused');
                });
                input.addEventListener('blur', () => {
                    input.parentElement.classList.remove('re-form-group--focused');
                    if (input.value) {
                        input.parentElement.classList.add('re-form-group--filled');
                    } else {
                        input.parentElement.classList.remove('re-form-group--filled');
                    }
                });
                // Check initial state
                if (input.value) {
                    input.parentElement.classList.add('re-form-group--filled');
                }
            });
        }
    };

    /* ========================================
     * GALLERY MASONRY LAYOUT
     * ======================================== */
    const MasonryGallery = {
        init() {
            const gallery = document.querySelector('.re-gallery');
            if (!gallery) return;

            // Simple CSS-based masonry using column-count
            // No JS layout needed - handled by CSS
            // But we do add lazy loading
            const images = gallery.querySelectorAll('img');
            images.forEach(img => {
                img.setAttribute('loading', 'lazy');
            });
        }
    };

    /* ========================================
     * WHATSAPP BUTTON
     * ======================================== */
    const WhatsAppButton = {
        init() {
            const btn = document.querySelector('.re-whatsapp-float');
            if (!btn) return;

            // Show after scrolling
            window.addEventListener('scroll', () => {
                if (window.pageYOffset > 400) {
                    btn.classList.add('re-whatsapp-float--visible');
                } else {
                    btn.classList.remove('re-whatsapp-float--visible');
                }
            }, { passive: true });

            // Tooltip toggle on mobile
            btn.addEventListener('click', (e) => {
                const tooltip = btn.querySelector('.re-whatsapp-float__tooltip');
                if (tooltip && window.innerWidth < 768) {
                    // On mobile, first click shows tooltip, second click follows link
                    if (!tooltip.classList.contains('re-whatsapp-float__tooltip--visible')) {
                        e.preventDefault();
                        tooltip.classList.add('re-whatsapp-float__tooltip--visible');
                        setTimeout(() => {
                            tooltip.classList.remove('re-whatsapp-float__tooltip--visible');
                        }, 3000);
                    }
                }
            });
        }
    };

    /* ========================================
     * HEADER TOP BAR HIDE ON SCROLL
     * ======================================== */
    const TopBarScroll = {
        init() {
            const topBar = document.querySelector('.re-header__top-bar');
            if (!topBar) return;

            window.addEventListener('scroll', () => {
                if (window.pageYOffset > 50) {
                    topBar.classList.add('re-header__top-bar--hidden');
                } else {
                    topBar.classList.remove('re-header__top-bar--hidden');
                }
            }, { passive: true });
        }
    };

    /* ========================================
     * LAZY LOAD IMAGES
     * ======================================== */
    const LazyLoad = {
        init() {
            if ('loading' in HTMLImageElement.prototype) {
                // Browser supports native lazy loading
                document.querySelectorAll('img[data-src]').forEach(img => {
                    img.src = img.getAttribute('data-src');
                    img.removeAttribute('data-src');
                });
            } else {
                // Fallback with IntersectionObserver
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            img.src = img.getAttribute('data-src');
                            img.removeAttribute('data-src');
                            observer.unobserve(img);
                        }
                    });
                });

                document.querySelectorAll('img[data-src]').forEach(img => {
                    observer.observe(img);
                });
            }
        }
    };

    /* ========================================
     * INITIALIZE ALL MODULES
     * ======================================== */
    document.addEventListener('DOMContentLoaded', () => {
        Preloader.init();
        StickyHeader.init();
        MobileMenu.init();
        SmoothScroll.init();
        ScrollAnimations.init();
        StaggerAnimation.init();
        CounterAnimation.init();
        Accordion.init();
        TestimonialSlider.init();
        Lightbox.init();
        Parallax.init();
        ContactForm.init();
        Newsletter.init();
        HeroScroll.init();
        BackToTop.init();
        FormEffects.init();
        MasonryGallery.init();
        WhatsAppButton.init();
        TopBarScroll.init();
        LazyLoad.init();
    });

    // Expose Toast globally for other scripts
    window.RawdahToast = Toast;

})();
