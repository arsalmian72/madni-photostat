<?= $this->extend('layout/public') ?>
<?= $this->section('content') ?>

    <!-- Re-use same CSS from home.php -->
    <style>
        :root {
            --primary: #1e3a8a;
            --primary-glow: rgba(30, 58, 138, 0.35);
            --primary-dark: #0f172a;
            --secondary: #ca8a04;
            --secondary-glow: rgba(202, 138, 4, 0.25);
            --gradient-primary: linear-gradient(135deg, #1e3a8a 0%, #ca8a04 100%);
            --gradient-secondary: linear-gradient(135deg, #ca8a04 0%, #d4af37 100%);
            --gradient-gold: linear-gradient(135deg, #fef08a 0%, #d4af37 50%, #aa7c11 100%);
        }

        /* Dark Royal Services Section Background */
        .services-section {
            background: #070a13 !important;
            border-top: 1px solid rgba(212, 175, 55, 0.15);
            border-bottom: 1px solid rgba(212, 175, 55, 0.15);
            padding: 5.5rem 0;
        }

        .services-section h2 {
            color: white !important;
        }

        .services-section p.text-muted {
            color: #94a3b8 !important;
        }

        .service-card {
            position: relative;
            background: rgba(13, 21, 39, 0.7);
            border-radius: 24px;
            padding: 2.25rem 2rem;
            height: 100%;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            border: 1px solid rgba(202, 138, 4, 0.15);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            cursor: pointer;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-gold);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 45px rgba(202, 138, 4, 0.15);
            border-color: rgba(202, 138, 4, 0.35);
        }

        .service-card:hover::before {
            transform: scaleX(1);
        }

        .service-icon-wrapper {
            position: relative;
            width: 70px;
            height: 70px;
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .service-icon {
            position: relative;
            width: 60px;
            height: 60px;
            background: var(--gradient-gold);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0f172a;
            font-size: 1.5rem;
            z-index: 2;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 8px 20px rgba(202, 138, 4, 0.3);
        }

        .service-card:hover .service-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 12px 25px rgba(202, 138, 4, 0.5);
        }

        .service-icon-glow {
            position: absolute;
            width: 100%;
            height: 100%;
            background: var(--gradient-gold);
            border-radius: 50%;
            opacity: 0.2;
            animation: pulse-glow 2s infinite;
            z-index: 1;
        }

        @keyframes pulse-glow {
            0%, 100% { transform: scale(1); opacity: 0.2; }
            50% { transform: scale(1.25); opacity: 0.4; }
        }

        /* Content Styling */
        .service-content {
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .service-title {
            font-weight: 700;
            color: white;
            font-size: 1.3rem;
            margin-bottom: 0.75rem;
            transition: color 0.3s ease;
        }

        .service-card:hover .service-title {
            color: #fef08a;
        }

        .service-desc {
            color: #cbd5e1;
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 1.5rem;
            min-height: 48px;
        }

        .service-cta {
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .service-card:hover .service-cta {
            opacity: 1;
            transform: translateY(0);
        }

        .service-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--secondary);
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            padding: 0.5rem 1.25rem;
            border-radius: 50px;
            background: rgba(202, 138, 4, 0.06);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            border: 1px solid rgba(202, 138, 4, 0.15);
        }

        .service-link:hover {
            background: var(--gradient-gold);
            color: #0f172a !important;
            border-color: transparent;
            transform: translateX(3px);
            box-shadow: 0 5px 15px rgba(202, 138, 4, 0.3);
        }

        .service-link i {
            transition: transform 0.3s ease;
        }

        .service-link:hover i {
            transform: translateX(3px);
        }

        .service-corner {
            position: absolute;
            top: 0;
            right: 0;
            width: 80px;
            height: 80px;
            background: var(--gradient-secondary);
            opacity: 0.05;
            border-radius: 0 24px 0 100%;
            transition: opacity 0.3s ease;
        }

        .service-card:hover .service-corner {
            opacity: 0.12;
        }

        @media (max-width: 768px) {
            .service-card {
                padding: 1.75rem 1.5rem;
            }
            .service-icon {
                width: 55px;
                height: 55px;
                font-size: 1.3rem;
            }
            .service-title {
                font-size: 1.2rem;
            }
            .service-desc {
                font-size: 0.9rem;
                min-height: auto;
            }
            .service-cta {
                opacity: 1;
                transform: none;
            }
            .service-card:hover {
                transform: translateY(-5px);
            }
        }
    </style>
    <!-- Page Header -->
    <section class="py-5 border-bottom" style="background: #f8fafc;">
        <div class="container text-center">
            <span class="section-badge"><i class="fas fa-list"></i> Service Catalogue</span>
            <h1 class="display-5 fw-bold mb-3">All Our Services</h1>
            <p class="text-muted mb-4" style="max-width: 600px; margin: 0 auto;">
                Explore our complete range of professional photostat, printing, and photo studio services.
            </p>
            <a href="/" class="btn btn-outline-primary rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i>Back to Home
            </a>
        </div>
    </section>

    <!-- Services Grid (Same stylish cards) -->
    <section class="py-5 services-section">
        <div class="container">
            <div class="row g-4">
                <?php if (!empty($services)): ?>
                    <?php foreach ($services as $s): ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="service-card">
                                <div class="service-icon-wrapper">
                                    <div class="service-icon">
                                        <i class="<?= esc($s['icon']) ?>"></i>
                                    </div>
                                    <div class="service-icon-glow"></div>
                                </div>

                                <div class="service-content">
                                    <h5 class="service-title"><?= esc($s['title']) ?></h5>
                                    <p class="service-desc"><?= esc($s['description'] ?? 'High-quality professional service with fast delivery.') ?></p>

                                    <div class="service-cta">
                                        <a href="https://wa.me/<?= preg_replace('/\D/', '', $settings['phone'] ?? '923005226791') ?>?text=I'm interested in: <?= urlencode($s['title']) ?>"
                                           class="service-link" target="_blank">
                                            <span>Get Service</span>
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="service-corner"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <p class="text-muted fs-5">No services available yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?= $this->endSection() ?>