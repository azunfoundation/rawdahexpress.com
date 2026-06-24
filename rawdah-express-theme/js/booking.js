/**
 * Rawdah Express - Booking System JavaScript
 * Multi-step booking form with validation, AJAX submission, and price calculation
 */

(function() {
    'use strict';

    const BookingForm = {
        currentStep: 1,
        totalSteps: 6,
        formData: {
            packageId: null,
            packageName: '',
            roomType: '',
            price: 0,
            fullName: '',
            email: '',
            phone: '',
            address: '',
            numTravelers: 1,
            specialNotes: '',
            accessibilityNeeds: [],
            paymentMethod: '',
            agreeTerms: false
        },
        packagePrices: {},

        init() {
            const form = document.getElementById('booking-form');
            if (!form) return;

            this.form = form;
            this.collectPackagePrices();
            this.bindEvents();
            this.showStep(1);
        },

        /* ========================================
         * COLLECT PACKAGE PRICES FROM DATA ATTRS
         * ======================================== */
        collectPackagePrices() {
            const packageCards = document.querySelectorAll('.re-booking-package');
            packageCards.forEach(card => {
                const id = card.getAttribute('data-package-id');
                this.packagePrices[id] = {
                    name: card.getAttribute('data-package-name') || '',
                    quad: parseFloat(card.getAttribute('data-price-quad')) || 0,
                    triple: parseFloat(card.getAttribute('data-price-triple')) || 0,
                    double: parseFloat(card.getAttribute('data-price-double')) || 0
                };
            });
        },

        /* ========================================
         * EVENT BINDINGS
         * ======================================== */
        bindEvents() {
            // Next/Prev buttons
            this.form.querySelectorAll('[data-step-next]').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    if (this.validateCurrentStep()) {
                        this.collectStepData();
                        this.nextStep();
                    }
                });
            });

            this.form.querySelectorAll('[data-step-prev]').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.prevStep();
                });
            });

            // Package selection
            this.form.querySelectorAll('.re-booking-package').forEach(card => {
                card.addEventListener('click', () => {
                    this.form.querySelectorAll('.re-booking-package').forEach(c => {
                        c.classList.remove('re-booking-package--selected');
                    });
                    card.classList.add('re-booking-package--selected');
                    const radio = card.querySelector('input[type="radio"]');
                    if (radio) radio.checked = true;
                    this.formData.packageId = card.getAttribute('data-package-id');
                    this.formData.packageName = card.getAttribute('data-package-name');
                    this.updateRoomPrices();
                });
            });

            // Room type selection
            this.form.querySelectorAll('.re-booking-room').forEach(card => {
                card.addEventListener('click', () => {
                    this.form.querySelectorAll('.re-booking-room').forEach(c => {
                        c.classList.remove('re-booking-room--selected');
                    });
                    card.classList.add('re-booking-room--selected');
                    const radio = card.querySelector('input[type="radio"]');
                    if (radio) radio.checked = true;
                    this.formData.roomType = card.getAttribute('data-room-type');
                    this.updateSelectedPrice();
                });
            });

            // Payment method selection
            this.form.querySelectorAll('.re-booking-payment').forEach(card => {
                card.addEventListener('click', () => {
                    this.form.querySelectorAll('.re-booking-payment').forEach(c => {
                        c.classList.remove('re-booking-payment--selected');
                    });
                    card.classList.add('re-booking-payment--selected');
                    const radio = card.querySelector('input[type="radio"]');
                    if (radio) radio.checked = true;
                    this.formData.paymentMethod = card.getAttribute('data-payment-method');
                    this.showPaymentInstructions(this.formData.paymentMethod);
                });
            });

            // Confirm booking button
            const confirmBtn = this.form.querySelector('#confirm-booking');
            if (confirmBtn) {
                confirmBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.submitBooking();
                });
            }

            // Terms checkbox
            const termsCheckbox = this.form.querySelector('#agree-terms');
            if (termsCheckbox) {
                termsCheckbox.addEventListener('change', (e) => {
                    this.formData.agreeTerms = e.target.checked;
                });
            }

            // Number of travelers input
            const travelersInput = this.form.querySelector('#num-travelers');
            if (travelersInput) {
                travelersInput.addEventListener('change', () => {
                    this.formData.numTravelers = parseInt(travelersInput.value, 10) || 1;
                });
            }
        },

        /* ========================================
         * STEP NAVIGATION
         * ======================================== */
        showStep(step) {
            // Hide all steps
            this.form.querySelectorAll('.re-booking-step').forEach(s => {
                s.classList.remove('re-booking-step--active');
                s.style.display = 'none';
            });

            // Show target step
            const targetStep = this.form.querySelector(`[data-step="${step}"]`);
            if (targetStep) {
                targetStep.classList.add('re-booking-step--active');
                targetStep.style.display = 'block';
                
                // Animate in
                targetStep.style.opacity = '0';
                targetStep.style.transform = 'translateY(20px)';
                requestAnimationFrame(() => {
                    targetStep.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                    targetStep.style.opacity = '1';
                    targetStep.style.transform = 'translateY(0)';
                });
            }

            // Update step indicator
            this.updateStepIndicator(step);

            // Scroll to top of form
            const formTop = this.form.getBoundingClientRect().top + window.pageYOffset - 120;
            window.scrollTo({ top: formTop, behavior: 'smooth' });

            this.currentStep = step;
        },

        nextStep() {
            if (this.currentStep < this.totalSteps) {
                this.showStep(this.currentStep + 1);
            }
        },

        prevStep() {
            if (this.currentStep > 1) {
                this.showStep(this.currentStep - 1);
            }
        },

        updateStepIndicator(activeStep) {
            this.form.querySelectorAll('.re-step').forEach((step, index) => {
                const stepNum = index + 1;
                step.classList.remove('re-step--active', 're-step--completed');
                
                if (stepNum < activeStep) {
                    step.classList.add('re-step--completed');
                } else if (stepNum === activeStep) {
                    step.classList.add('re-step--active');
                }
            });

            // Update connecting lines
            this.form.querySelectorAll('.re-steps__line').forEach((line, index) => {
                if (index < activeStep - 1) {
                    line.classList.add('re-steps__line--completed');
                } else {
                    line.classList.remove('re-steps__line--completed');
                }
            });
        },

        /* ========================================
         * PRICE CALCULATIONS
         * ======================================== */
        updateRoomPrices() {
            if (!this.formData.packageId || !this.packagePrices[this.formData.packageId]) return;

            const prices = this.packagePrices[this.formData.packageId];
            
            const quadPrice = this.form.querySelector('.re-booking-room[data-room-type="quad"] .re-booking-room__price');
            const triplePrice = this.form.querySelector('.re-booking-room[data-room-type="triple"] .re-booking-room__price');
            const doublePrice = this.form.querySelector('.re-booking-room[data-room-type="double"] .re-booking-room__price');

            if (quadPrice) quadPrice.textContent = '$' + prices.quad.toLocaleString();
            if (triplePrice) triplePrice.textContent = '$' + prices.triple.toLocaleString();
            if (doublePrice) doublePrice.textContent = '$' + prices.double.toLocaleString();
        },

        updateSelectedPrice() {
            if (!this.formData.packageId || !this.formData.roomType) return;

            const prices = this.packagePrices[this.formData.packageId];
            if (!prices) return;

            this.formData.price = prices[this.formData.roomType] || 0;
        },

        /* ========================================
         * DATA COLLECTION
         * ======================================== */
        collectStepData() {
            switch (this.currentStep) {
                case 3:
                    this.formData.fullName = (this.form.querySelector('#full-name') || {}).value || '';
                    this.formData.email = (this.form.querySelector('#email') || {}).value || '';
                    this.formData.phone = (this.form.querySelector('#phone') || {}).value || '';
                    this.formData.address = (this.form.querySelector('#address') || {}).value || '';
                    this.formData.numTravelers = parseInt((this.form.querySelector('#num-travelers') || {}).value, 10) || 1;
                    this.formData.specialNotes = (this.form.querySelector('#special-notes') || {}).value || '';
                    
                    // Accessibility needs
                    this.formData.accessibilityNeeds = [];
                    this.form.querySelectorAll('input[name="accessibility[]"]:checked').forEach(cb => {
                        this.formData.accessibilityNeeds.push(cb.value);
                    });
                    break;
            }

            // Update summary on step 4
            if (this.currentStep === 3) {
                this.updateSummary();
            }
        },

        /* ========================================
         * BOOKING SUMMARY
         * ======================================== */
        updateSummary() {
            const summary = this.form.querySelector('.re-booking-summary');
            if (!summary) return;

            const totalPrice = this.formData.price * this.formData.numTravelers;

            summary.innerHTML = `
                <div class="re-booking-summary__section">
                    <h4 class="re-booking-summary__heading">Package Details</h4>
                    <div class="re-booking-summary__row">
                        <span>Package</span>
                        <strong>${this.escapeHtml(this.formData.packageName)}</strong>
                    </div>
                    <div class="re-booking-summary__row">
                        <span>Room Type</span>
                        <strong>${this.capitalize(this.formData.roomType)} Occupancy</strong>
                    </div>
                    <div class="re-booking-summary__row">
                        <span>Price Per Person</span>
                        <strong>$${this.formData.price.toLocaleString()}</strong>
                    </div>
                </div>
                <div class="re-booking-summary__section">
                    <h4 class="re-booking-summary__heading">Traveler Information</h4>
                    <div class="re-booking-summary__row">
                        <span>Full Name</span>
                        <strong>${this.escapeHtml(this.formData.fullName)}</strong>
                    </div>
                    <div class="re-booking-summary__row">
                        <span>Email</span>
                        <strong>${this.escapeHtml(this.formData.email)}</strong>
                    </div>
                    <div class="re-booking-summary__row">
                        <span>Phone</span>
                        <strong>${this.escapeHtml(this.formData.phone)}</strong>
                    </div>
                    <div class="re-booking-summary__row">
                        <span>Number of Travelers</span>
                        <strong>${this.formData.numTravelers}</strong>
                    </div>
                    ${this.formData.specialNotes ? `
                    <div class="re-booking-summary__row">
                        <span>Special Notes</span>
                        <strong>${this.escapeHtml(this.formData.specialNotes)}</strong>
                    </div>` : ''}
                    ${this.formData.accessibilityNeeds.length > 0 ? `
                    <div class="re-booking-summary__row">
                        <span>Accessibility Needs</span>
                        <strong>${this.formData.accessibilityNeeds.map(n => this.escapeHtml(n)).join(', ')}</strong>
                    </div>` : ''}
                </div>
                <div class="re-booking-summary__total">
                    <div class="re-booking-summary__row re-booking-summary__row--total">
                        <span>Total (${this.formData.numTravelers} traveler${this.formData.numTravelers > 1 ? 's' : ''})</span>
                        <strong>$${totalPrice.toLocaleString()}</strong>
                    </div>
                </div>
            `;
        },

        /* ========================================
         * PAYMENT INSTRUCTIONS
         * ======================================== */
        showPaymentInstructions(method) {
            const container = this.form.querySelector('.re-payment-instructions');
            if (!container) return;

            const instructions = {
                zelle: `
                    <h4>Payment via Zelle</h4>
                    <p>Please send your payment to:</p>
                    <div class="re-payment-detail">
                        <strong>Email:</strong> info@rawdahexpress.com
                    </div>
                    <p>Include your full name and package name in the memo/notes field.</p>
                    <p>After sending payment, click "I Have Completed Payment" below.</p>
                `,
                cashapp: `
                    <h4>Payment via Cash App</h4>
                    <p>Please send your payment via Cash App.</p>
                    <p>Contact us at <a href="tel:+15617107979">+1 (561) 710-7979</a> for the Cash App details.</p>
                    <p>Include your full name in the notes field.</p>
                `,
                venmo: `
                    <h4>Payment via Venmo</h4>
                    <p>Please send your payment via Venmo.</p>
                    <p>Contact us at <a href="tel:+15617107979">+1 (561) 710-7979</a> for the Venmo details.</p>
                    <p>Include your full name in the notes field.</p>
                `,
                check: `
                    <h4>Payment via Check</h4>
                    <p>Please make your check or money order payable to:</p>
                    <div class="re-payment-detail">
                        <strong>Rawdah Express, LLC</strong>
                    </div>
                    <p>Mail to:</p>
                    <div class="re-payment-detail">
                        700 S Rosemary Ave, Suite 204 #2047<br>
                        West Palm Beach, FL 33401
                    </div>
                    <p>Include your full name and package name on the check memo.</p>
                `
            };

            container.innerHTML = instructions[method] || '';
            container.style.display = method ? 'block' : 'none';
        },

        /* ========================================
         * VALIDATION
         * ======================================== */
        validateCurrentStep() {
            this.clearErrors();
            let valid = true;

            switch (this.currentStep) {
                case 1: // Package selection
                    if (!this.formData.packageId) {
                        this.showStepError('Please select a package to continue.');
                        valid = false;
                    }
                    break;

                case 2: // Room type
                    if (!this.formData.roomType) {
                        this.showStepError('Please select a room type to continue.');
                        valid = false;
                    }
                    break;

                case 3: // Traveler info
                    const name = this.form.querySelector('#full-name');
                    const email = this.form.querySelector('#email');
                    const phone = this.form.querySelector('#phone');
                    const travelers = this.form.querySelector('#num-travelers');

                    if (!name || !name.value.trim()) {
                        this.showFieldError(name, 'Full name is required');
                        valid = false;
                    }

                    if (!email || !email.value.trim()) {
                        this.showFieldError(email, 'Email address is required');
                        valid = false;
                    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
                        this.showFieldError(email, 'Please enter a valid email address');
                        valid = false;
                    }

                    if (!phone || !phone.value.trim()) {
                        this.showFieldError(phone, 'Phone number is required');
                        valid = false;
                    }

                    if (travelers && (parseInt(travelers.value, 10) < 1)) {
                        this.showFieldError(travelers, 'At least 1 traveler is required');
                        valid = false;
                    }
                    break;

                case 4: // Summary & terms
                    if (!this.formData.agreeTerms) {
                        this.showStepError('Please agree to the Terms & Conditions to continue.');
                        valid = false;
                    }
                    break;

                case 5: // Payment
                    if (!this.formData.paymentMethod) {
                        this.showStepError('Please select a payment method.');
                        valid = false;
                    }
                    break;
            }

            if (!valid) {
                // Shake animation on the step content
                const activeStep = this.form.querySelector('.re-booking-step--active');
                if (activeStep) {
                    activeStep.classList.add('re-shake');
                    setTimeout(() => activeStep.classList.remove('re-shake'), 600);
                }
            }

            return valid;
        },

        showFieldError(field, message) {
            if (!field) return;
            field.classList.add('re-form-input--error');
            const error = document.createElement('span');
            error.className = 're-form-error';
            error.textContent = message;
            field.parentNode.appendChild(error);
        },

        showStepError(message) {
            const activeStep = this.form.querySelector('.re-booking-step--active');
            if (!activeStep) return;

            let errorDiv = activeStep.querySelector('.re-step-error');
            if (!errorDiv) {
                errorDiv = document.createElement('div');
                errorDiv.className = 're-step-error';
                activeStep.prepend(errorDiv);
            }
            errorDiv.textContent = message;
            errorDiv.style.display = 'block';
        },

        clearErrors() {
            this.form.querySelectorAll('.re-form-error').forEach(el => el.remove());
            this.form.querySelectorAll('.re-form-input--error').forEach(el => {
                el.classList.remove('re-form-input--error');
            });
            this.form.querySelectorAll('.re-step-error').forEach(el => {
                el.style.display = 'none';
            });
        },

        /* ========================================
         * SUBMIT BOOKING VIA AJAX
         * ======================================== */
        async submitBooking() {
            if (!this.validateCurrentStep()) return;

            const confirmBtn = this.form.querySelector('#confirm-booking');
            if (confirmBtn) {
                confirmBtn.disabled = true;
                confirmBtn.innerHTML = '<span class="re-spinner re-spinner--small"></span> Processing...';
            }

            try {
                const formData = new FormData();
                formData.append('action', 'rawdah_submit_booking');
                formData.append('nonce', rawdahAjax.nonce);
                formData.append('package_id', this.formData.packageId);
                formData.append('package_name', this.formData.packageName);
                formData.append('room_type', this.formData.roomType);
                formData.append('price', this.formData.price);
                formData.append('full_name', this.formData.fullName);
                formData.append('email', this.formData.email);
                formData.append('phone', this.formData.phone);
                formData.append('address', this.formData.address);
                formData.append('num_travelers', this.formData.numTravelers);
                formData.append('special_notes', this.formData.specialNotes);
                formData.append('accessibility_needs', this.formData.accessibilityNeeds.join(', '));
                formData.append('payment_method', this.formData.paymentMethod);

                const response = await fetch(rawdahAjax.ajaxurl, {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    this.showConfirmation(data.data);
                } else {
                    if (window.RawdahToast) {
                        window.RawdahToast.show(data.data || 'Booking failed. Please try again.', 'error');
                    }
                    if (confirmBtn) {
                        confirmBtn.disabled = false;
                        confirmBtn.innerHTML = 'Confirm & Submit Booking';
                    }
                }
            } catch (error) {
                console.error('Booking submission error:', error);
                if (window.RawdahToast) {
                    window.RawdahToast.show('Network error. Please check your connection and try again.', 'error');
                }
                if (confirmBtn) {
                    confirmBtn.disabled = false;
                    confirmBtn.innerHTML = 'Confirm & Submit Booking';
                }
            }
        },

        /* ========================================
         * SHOW CONFIRMATION (STEP 6)
         * ======================================== */
        showConfirmation(data) {
            this.showStep(6);

            const confirmationContent = this.form.querySelector('.re-booking-confirmation');
            if (confirmationContent) {
                const totalPrice = this.formData.price * this.formData.numTravelers;
                
                confirmationContent.innerHTML = `
                    <div class="re-booking-confirmation__icon">
                        <svg width="80" height="80" viewBox="0 0 80 80" fill="none">
                            <circle cx="40" cy="40" r="38" stroke="#0A6847" stroke-width="3" fill="#E8F5E9"/>
                            <path d="M24 40L35 51L56 30" stroke="#0A6847" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h2 class="re-booking-confirmation__title">Booking Submitted Successfully!</h2>
                    <p class="re-booking-confirmation__subtitle">Your booking has been received and is being processed.</p>
                    
                    <div class="re-booking-confirmation__id">
                        <span>Booking Reference</span>
                        <strong>${data.booking_id || 'RE-PENDING'}</strong>
                    </div>
                    
                    <div class="re-booking-confirmation__details">
                        <div class="re-booking-summary__section">
                            <div class="re-booking-summary__row">
                                <span>Package</span>
                                <strong>${this.escapeHtml(this.formData.packageName)}</strong>
                            </div>
                            <div class="re-booking-summary__row">
                                <span>Room Type</span>
                                <strong>${this.capitalize(this.formData.roomType)} Occupancy</strong>
                            </div>
                            <div class="re-booking-summary__row">
                                <span>Travelers</span>
                                <strong>${this.formData.numTravelers}</strong>
                            </div>
                            <div class="re-booking-summary__row">
                                <span>Payment Method</span>
                                <strong>${this.capitalize(this.formData.paymentMethod)}</strong>
                            </div>
                            <div class="re-booking-summary__row re-booking-summary__row--total">
                                <span>Total Amount</span>
                                <strong>$${totalPrice.toLocaleString()}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="re-booking-confirmation__next-steps">
                        <h4>What Happens Next?</h4>
                        <ol>
                            <li>Our team will review your booking and contact you within <strong>24-48 hours</strong>.</li>
                            <li>A confirmation email has been sent to <strong>${this.escapeHtml(this.formData.email)}</strong>.</li>
                            <li>Complete your payment using your selected method to secure your spot.</li>
                            <li>Once payment is confirmed, you'll receive your official booking confirmation.</li>
                        </ol>
                    </div>

                    <div class="re-booking-confirmation__contact">
                        <p>Have questions? Contact us:</p>
                        <p><strong>Phone:</strong> <a href="tel:+15617107979">+1 (561) 710-7979</a></p>
                        <p><strong>Email:</strong> <a href="mailto:info@rawdahexpress.com">info@rawdahexpress.com</a></p>
                    </div>

                    <div class="re-booking-confirmation__actions">
                        <button onclick="window.print()" class="re-btn re-btn--outline">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/>
                                <rect x="6" y="14" width="12" height="8"/>
                            </svg>
                            Print Confirmation
                        </button>
                        <a href="/" class="re-btn re-btn--primary">Return to Homepage</a>
                    </div>
                `;
            }
        },

        /* ========================================
         * UTILITY FUNCTIONS
         * ======================================== */
        escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        },

        capitalize(str) {
            if (!str) return '';
            return str.charAt(0).toUpperCase() + str.slice(1);
        }
    };

    /* ========================================
     * SINGLE PACKAGE PAGE - STICKY SIDEBAR
     * ======================================== */
    const StickySidebar = {
        init() {
            const sidebar = document.querySelector('.re-package-sidebar');
            if (!sidebar || window.innerWidth < 1024) return;

            const mainContent = document.querySelector('.re-package-main');
            if (!mainContent) return;

            const sidebarTop = sidebar.getBoundingClientRect().top + window.pageYOffset;
            const headerHeight = 100;

            window.addEventListener('scroll', () => {
                const scrollY = window.pageYOffset;
                const mainBottom = mainContent.getBoundingClientRect().bottom + scrollY;
                const sidebarHeight = sidebar.offsetHeight;

                if (scrollY + headerHeight > sidebarTop) {
                    if (scrollY + headerHeight + sidebarHeight < mainBottom) {
                        sidebar.style.position = 'fixed';
                        sidebar.style.top = headerHeight + 'px';
                        sidebar.style.width = sidebar.parentElement.offsetWidth + 'px';
                    } else {
                        sidebar.style.position = 'absolute';
                        sidebar.style.top = (mainBottom - sidebarHeight - sidebarTop) + 'px';
                        sidebar.style.width = '100%';
                    }
                } else {
                    sidebar.style.position = 'relative';
                    sidebar.style.top = '0';
                    sidebar.style.width = '100%';
                }
            }, { passive: true });
        }
    };

    /* ========================================
     * MOBILE BOOKING BAR
     * ======================================== */
    const MobileBookingBar = {
        init() {
            const bar = document.querySelector('.re-mobile-booking-bar');
            if (!bar || window.innerWidth >= 1024) return;

            window.addEventListener('scroll', () => {
                if (window.pageYOffset > 400) {
                    bar.classList.add('re-mobile-booking-bar--visible');
                } else {
                    bar.classList.remove('re-mobile-booking-bar--visible');
                }
            }, { passive: true });
        }
    };

    /* ========================================
     * PACKAGE GALLERY (on single package page)
     * ======================================== */
    const PackageGallery = {
        init() {
            const tabBtns = document.querySelectorAll('.re-package-tab');
            if (!tabBtns.length) return;

            tabBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const target = btn.getAttribute('data-tab');
                    
                    // Update buttons
                    tabBtns.forEach(b => b.classList.remove('re-package-tab--active'));
                    btn.classList.add('re-package-tab--active');

                    // Update content
                    document.querySelectorAll('.re-package-tab-content').forEach(content => {
                        content.style.display = 'none';
                    });
                    const targetContent = document.getElementById(target);
                    if (targetContent) targetContent.style.display = 'block';
                });
            });
        }
    };

    /* ========================================
     * INITIALIZE
     * ======================================== */
    document.addEventListener('DOMContentLoaded', () => {
        BookingForm.init();
        StickySidebar.init();
        MobileBookingBar.init();
        PackageGallery.init();
    });

})();
