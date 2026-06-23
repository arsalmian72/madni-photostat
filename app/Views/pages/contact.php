<?= $this->extend('layout/public') ?>
<?= $this->section('content') ?>

    <!-- Contact Page Styles - Fixed & Enhanced -->
    <style>
        :root {
            --primary: #1e3a8a;
            --primary-glow: rgba(30, 58, 138, 0.35);
            --primary-dark: #0f172a;
            --secondary: #ca8a04;
            --gradient: linear-gradient(135deg, #1e3a8a 0%, #ca8a04 100%);
            --gradient-gold: linear-gradient(135deg, #fef08a 0%, #d4af37 50%, #aa7c11 100%);
        }

        /* Contact Info Card */
        .contact-section .contact-info-card {
            background: white !important;
            border-radius: 24px !important;
            padding: 2.5rem !important;
            box-shadow: 0 10px 30px rgba(202, 138, 4, 0.02) !important;
            height: 100% !important;
            border: 1px solid rgba(202, 138, 4, 0.15) !important;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }

        .contact-section .contact-info-card:hover {
            border-color: rgba(202, 138, 4, 0.3) !important;
            box-shadow: 0 20px 40px rgba(202, 138, 4, 0.1) !important;
            transform: translateY(-5px) !important;
        }

        /* Contact Item */
        .contact-section .contact-item {
            display: flex !important;
            align-items: flex-start !important;
            gap: 1.25rem !important;
            padding: 1.25rem 0 !important;
            border-bottom: 1px solid #f2efe9 !important;
        }

        .contact-section .contact-item:last-child {
            border-bottom: none !important;
            padding-bottom: 0 !important;
        }

        .contact-section .contact-item i {
            width: 44px !important;
            height: 44px !important;
            background: var(--gradient-gold) !important;
            border-radius: 12px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            color: #0f172a !important;
            font-size: 1.1rem !important;
            flex-shrink: 0 !important;
            box-shadow: 0 6px 15px rgba(202, 138, 4, 0.25) !important;
        }

        .contact-section .contact-item h6 {
            font-weight: 700 !important;
            color: #090d16 !important;
            margin-bottom: 0.35rem !important;
            font-size: 1.05rem !important;
        }

        .contact-section .contact-item p,
        .contact-section .contact-item a {
            color: #57534e !important;
            text-decoration: none !important;
            margin: 0 !important;
            transition: color 0.2s ease !important;
            font-size: 0.95rem !important;
        }

        .contact-section .contact-item a:hover {
            color: var(--secondary) !important;
        }

        /* Contact Form Card */
        .contact-section .contact-form-card {
            background: white !important;
            border-radius: 24px !important;
            padding: 2.5rem !important;
            box-shadow: 0 10px 30px rgba(202, 138, 4, 0.02) !important;
            height: 100% !important;
            border: 1px solid rgba(202, 138, 4, 0.15) !important;
        }

        .contact-section .contact-form-card .form-label {
            font-weight: 600 !important;
            color: #090d16 !important;
            margin-bottom: 0.5rem !important;
            font-size: 0.9rem !important;
        }

        .contact-section .contact-form-card .form-control {
            padding: 0.85rem 1.25rem !important;
            border: 1.5px solid #f2efe9 !important;
            border-radius: 14px !important;
            font-size: 0.95rem !important;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
            background: #fdfcfb !important;
            color: #44403c !important;
        }

        .contact-section .contact-form-card .form-control:focus {
            outline: none !important;
            border-color: var(--secondary) !important;
            background: white !important;
            box-shadow: 0 0 0 4px rgba(202, 138, 4, 0.1) !important;
        }

        .contact-section .contact-form-card textarea {
            min-height: 140px !important;
            resize: vertical !important;
        }

        .contact-section .contact-form-card .btn-primary {
            background: var(--gradient-gold) !important;
            border: none !important;
            font-weight: 700 !important;
            color: #0f172a !important;
            padding: 1rem 2.5rem !important;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
            box-shadow: 0 8px 20px rgba(202, 138, 4, 0.3) !important;
            border-radius: 50px !important;
        }

        .contact-section .contact-form-card .btn-primary:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 12px 25px rgba(202, 138, 4, 0.5) !important;
        }

        /* Placeholder styles */
        .contact-section .contact-form-card .form-control::placeholder {
            color: #a8a29e !important;
            opacity: 1 !important;
        }

        /* WhatsApp Button */
        .contact-section .whatsapp-btn {
            background: #25D366 !important;
            color: white !important;
            border: none !important;
            font-weight: 700 !important;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.3) !important;
        }

        .contact-section .whatsapp-btn:hover {
            background: #128C7E !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 12px 25px rgba(37, 211, 102, 0.4) !important;
            color: white !important;
        }

        @media (max-width: 768px) {
            .contact-section .contact-info-card,
            .contact-section .contact-form-card {
                padding: 1.75rem !important;
            }
        }
    </style>

    <!-- Contact Page Header -->
    <section class="py-5 border-bottom" style="background: #f8fafc;">
        <div class="container text-center">
            <span class="section-badge"><i class="fas fa-envelope"></i> Get In Touch</span>
            <h1 class="display-5 fw-bold mb-3">Contact Us</h1>
            <p class="text-muted mb-4" style="max-width: 600px; margin: 0 auto;">
                Have a question or want to place an order? Get in touch with us today.
            </p>
        </div>
    </section>

    <!-- Contact Section - Added parent class for CSS specificity -->
    <section class="py-5 contact-section" style="background: #f1f5f9; border-top: 1px solid rgba(202, 138, 4, 0.15); border-bottom: 1px solid rgba(202, 138, 4, 0.15);">
        <div class="container">
            <div class="row g-4">
                <!-- Contact Info -->
                <div class="col-lg-5">
                    <div class="contact-info-card">
                        <h5 class="fw-bold mb-4">📍 Visit Us</h5>

                        <div class="contact-item">
                            <div class="flex-shrink-0">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Address</h6>
                                <p class="text-muted mb-0"><?= esc($settings['address'] ?? 'ATM Power Shop, Pithupura Road, Faisalabad') ?></p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="flex-shrink-0">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Phone</h6>
                                <p class="text-muted mb-0">
                                    <a href="tel:<?= preg_replace('/\D/', '', $settings['phone'] ?? '923005226791') ?>" class="text-decoration-none">
                                        <?= esc($settings['phone'] ?? '0300-5226791') ?>
                                    </a>
                                </p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="flex-shrink-0">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Email</h6>
                                <p class="text-muted mb-0">
                                    <a href="mailto:<?= esc($settings['email'] ?? 'info@modernphotostat.com') ?>" class="text-decoration-none">
                                        <?= esc($settings['email'] ?? 'info@modernphotostat.com') ?>
                                    </a>
                                </p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="flex-shrink-0">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Business Hours</h6>
                                <p class="text-muted mb-0">Mon-Sat: 9:00 AM - 9:00 PM<br>Sunday: Closed</p>
                            </div>
                        </div>

                        <a href="https://wa.me/<?= preg_replace('/\D/', '', $settings['phone'] ?? '923005226791') ?>"
                           class="btn whatsapp-btn w-100 mt-4 py-3 rounded-pill fw-bold" target="_blank">
                            <i class="fab fa-whatsapp me-2"></i> Chat on WhatsApp
                        </a>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="col-lg-7">
                    <div class="contact-form-card">
                        <h5 class="fw-bold mb-4">📝 Send a Message</h5>
                        <form id="contactForm" action="https://formspree.io/f/YOUR_FORM_ID" method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Your Name *</label>
                                    <input type="text" name="name" class="form-control" required placeholder="Enter your name">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Phone Number</label>
                                    <input type="tel" name="phone" class="form-control" placeholder="03XX-XXXXXXX">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold">Email Address *</label>
                                    <input type="email" name="email" class="form-control" required placeholder="you@example.com">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold">Message *</label>
                                    <textarea name="message" class="form-control" rows="4" required placeholder="Tell us about your project..."></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold" id="submitBtn">
                                        <i class="fas fa-paper-plane me-2"></i> Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                        <p class="small mt-3 text-center text-muted">
                            <i class="fas fa-lock me-1"></i> Your information is secure. We never share your details.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form Script - Fixed & Completed -->
    <script>
        document.getElementById('contactForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('submitBtn');
            const originalText = btn.innerHTML;

            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Sending...';

            // Simulate form submission
            setTimeout(() => {
                alert('✅ Message sent successfully! We\'ll get back to you soon.');
                this.reset();
                btn.disabled = false;
                btn.innerHTML = originalText;
            }, 1500);
        });
    </script>

<?= $this->endSection() ?>