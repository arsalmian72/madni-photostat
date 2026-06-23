<?= $this->extend('layout/public') ?>
<?= $this->section('content') ?>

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
            --gradient-dark: linear-gradient(135deg, #070a13 0%, #0f172a 100%);
        }

        /* Intro Section Styling */
        .intro-section {
            padding: 6.5rem 0 4.5rem;
            background: #f8fafc;
            border-bottom: 1px solid rgba(202, 138, 4, 0.1);
            position: relative;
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

        /* Premium Gallery Card Styles */
        .gallery-card {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(212, 175, 55, 0.15);
            cursor: pointer;
            aspect-ratio: 1 / 1;
            background: #0f172a;
        }

        .gallery-card-inner {
            width: 100%;
            height: 100%;
            position: relative;
        }

        .gallery-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(9, 13, 22, 0.9) 0%, rgba(30, 58, 138, 0.4) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 1.5rem;
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            transform: translateY(10px);
        }

        .gallery-card:hover .gallery-img {
            transform: scale(1.08);
        }

        .gallery-card:hover .gallery-overlay {
            opacity: 1;
            transform: translateY(0);
        }

        .gallery-icon-circle {
            width: 46px;
            height: 46px;
            background: var(--gradient-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0f172a;
            font-size: 1.1rem;
            margin-bottom: auto;
            align-self: flex-end;
            box-shadow: 0 4px 15px rgba(202, 138, 4, 0.3);
            transform: scale(0.8);
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1) 0.1s;
        }

        .gallery-card:hover .gallery-icon-circle {
            transform: scale(1);
        }

        .gallery-title {
            color: white;
            font-family: var(--font-subheading);
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 0.25rem;
        }

        .gallery-category {
            color: #fef08a;
            font-size: 0.8rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Lightbox modal styles */
        #galleryLightbox .modal-content {
            background: rgba(7, 10, 19, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            border: 1px solid rgba(212, 175, 55, 0.2);
        }

        #lightboxImage {
            border-radius: 16px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            animation: zoomIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        #lightboxCaption {
            font-family: var(--font-heading);
            font-size: 1.25rem;
            letter-spacing: 0.5px;
            color: #fef08a !important;
        }

        @keyframes zoomIn {
            from { transform: scale(0.9); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        @media (max-width: 768px) {
            .intro-section { padding: 4.5rem 0 3.5rem; }
            .service-card { padding: 1.75rem 1.5rem; }
            .service-icon { width: 55px; height: 55px; font-size: 1.3rem; }
            .service-title { font-size: 1.2rem; }
            .service-desc { font-size: 0.9rem; min-height: auto; }
            .service-cta { opacity: 1; transform: none; }
            .service-card:hover { transform: translateY(-5px); }
            .gallery-image { height: 200px !important; }
        }
    </style>
    <section class="intro-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <!-- Left Side: Interactive Premium Graphic/Collage -->
                <div class="col-lg-6">
                    <div class="position-relative pe-lg-4">
                        <!-- Background Gold Glow -->
                        <div class="position-absolute translate-middle opacity-25" style="top: 50%; left: 50%; width: 300px; height: 300px; background: radial-gradient(circle, var(--secondary) 0%, transparent 70%); filter: blur(30px); z-index: 1;"></div>
                        
                        <!-- Image Stack/Collage -->
                        <div class="row g-3 position-relative" style="z-index: 2;">
                            <div class="col-8">
                                <img src="/uploads/laser_printing_machine.jpg" 
                                     alt="Photostat Machinery" 
                                     class="img-fluid rounded-4 shadow-lg border border-2 border-white" 
                                     style="height: 320px; width: 100%; object-fit: cover;">
                            </div>
                            <div class="col-4">
                                <div class="h-100 d-flex flex-column gap-3">
                                    <img src="/uploads/studio_dslr_camera.jpg" 
                                         alt="Studio Camera" 
                                         class="img-fluid rounded-4 shadow-md border border-2 border-white flex-grow-1" 
                                         style="height: 150px; object-fit: cover;">
                                    <div class="bg-dark text-white p-4 rounded-4 shadow-lg border border-2 border-white flex-grow-1 d-flex flex-column justify-content-center text-center" style="background: var(--gradient-dark) !important;">
                                        <span class="fs-1 fw-bold text-warning d-block" style="background: var(--gradient-gold); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">10+</span>
                                        <span class="small text-uppercase tracking-wider" style="font-size: 0.75rem; color: #94a3b8;">Years Quality</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Floating Badge -->
                        <div class="position-absolute bg-white rounded-4 shadow-lg p-3 border border-1 border-warning d-flex align-items-center gap-3" style="bottom: -20px; left: 30px; z-index: 3; max-width: 250px;">
                            <div class="bg-warning rounded-3 p-2 text-dark d-flex align-items-center justify-content-center" style="background: var(--gradient-gold) !important; width: 44px; height: 44px; box-shadow: 0 5px 15px rgba(202, 138, 4, 0.25);">
                                <i class="fas fa-crown text-dark"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0" style="font-size: 0.95rem; color: #090d16;">Premium Press</h6>
                                <small class="text-muted" style="font-size: 0.8rem;">ISO Grade Output</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side: Detailed Story & Value Propositions -->
                <div class="col-lg-6">
                    <span class="section-badge"><i class="fas fa-crown"></i> Faisalabad's Choice Since 2015</span>
                    <h2 class="display-5 fw-bold mb-4" style="line-height: 1.2; color: var(--dark);">Excellence in <span style="background: var(--gradient-gold); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Print & Studio</span> Art</h2>
                    <p class="text-muted mb-4" style="font-size: 1.05rem; line-height: 1.8;">
                        At Madni Photostat, we combine state-of-the-art laser machinery with artistic precision to deliver premium document press and studio services. From students at local universities to corporate organizations across Faisalabad, we are the trusted partner for fast, clear, and durable printing.
                    </p>
                    
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(202, 138, 4, 0.08) !important; color: var(--secondary);">
                                    <i class="fas fa-print"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0" style="color: #090d16;">Ultra-HD Copiers</h6>
                                    <small class="text-muted">600 DPI laser printing</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(202, 138, 4, 0.08) !important; color: var(--secondary);">
                                    <i class="fas fa-camera-retro"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0" style="color: #090d16;">Instant Photo Studio</h6>
                                    <small class="text-muted">Passport photo in 5 mins</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(202, 138, 4, 0.08) !important; color: var(--secondary);">
                                    <i class="fas fa-book-open"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0" style="color: #090d16;">Thesis & Book Binding</h6>
                                    <small class="text-muted">Perfect & comb binding</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(202, 138, 4, 0.08) !important; color: var(--secondary);">
                                    <i class="fas fa-id-badge"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0" style="color: #090d16;">PVC & Card Printing</h6>
                                    <small class="text-muted">Waterproof smart cards</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 services-section" id="services">
        <div class="container">
            <!-- Section Header -->
            <div class="text-center mb-5">
            <span class="section-badge">
                <i class="fas fa-star"></i> Our Services
            </span>
                <h2 class="fw-bold display-6 mb-3">What We Offer</h2>
                <p class="text-muted mx-auto" style="max-width: 600px;">
                    Professional printing, photocopying, and photo studio services with quality guarantee.
                </p>
            </div>

            <!-- Services Grid -->
            <div class="row g-4">
                <?php foreach ($services as $s): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="service-card">
                            <!-- Animated Icon Badge -->
                            <div class="service-icon-wrapper">
                                <div class="service-icon">
                                    <i class="<?= esc($s['icon']) ?>"></i>
                                </div>
                                <div class="service-icon-glow"></div>
                            </div>

                            <!-- Card Content -->
                            <div class="service-content">
                                <h5 class="service-title"><?= esc($s['title']) ?></h5>
                                <p class="service-desc"><?= esc($s['description'] ?? 'High-quality professional service with fast delivery.') ?></p>

                                <!-- Hover Reveal Button -->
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
            </div>

            <div class="text-center mt-5">
                <a href="/service" class="btn btn-outline-primary rounded-pill px-5 py-2">
                    View All Services <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>

<!-- Gallery Section -->
<section class="py-5" style="background: #f1f5f9; border-top: 1px solid rgba(202, 138, 4, 0.1); border-bottom: 1px solid rgba(202, 138, 4, 0.1);">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-badge">
                <i class="fas fa-images"></i> Recent Work
            </span>
            <h2 class="fw-bold display-6 mb-3">Gallery Showcase</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">
                Take a look at some of our high-quality printing, photostat, and card design projects.
            </p>
        </div>

        <!-- Gallery Grid Loop -->
        <div class="row g-4">
            <?php foreach ($gallery as $img): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                    <div class="gallery-card" onclick="openLightbox('/uploads/<?= esc($img['image_path']) ?>', '<?= esc(addslashes($img['caption'] ?? '')) ?>')">
                        <div class="gallery-card-inner">
                            <img src="/uploads/<?= esc($img['image_path']) ?>" alt="<?= esc($img['caption']) ?>" class="gallery-img">
                            <div class="gallery-overlay">
                                <div class="gallery-icon-circle">
                                    <i class="fas fa-search-plus"></i>
                                </div>
                                <h5 class="gallery-title"><?= esc($img['caption']) ?></h5>
                                <span class="gallery-category">Showcase</span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5">
            <a href="/gallery" class="btn btn-outline-primary rounded-pill px-5 py-2">
                View All Work <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- ✅ MODAL: YAHAN PASTE KAREIN (endSection se PEHLE) -->
<div class="modal fade" id="galleryLightbox" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body text-center p-0 position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute end-0 top-0 m-3 z-3"
                        data-bs-dismiss="modal" aria-label="Close" style="z-index: 1050;"></button>
                <img src="" alt="Full view" class="img-fluid rounded-3 shadow-lg"
                     id="lightboxImage" style="max-height: 90vh; object-fit: contain;">
                <p class="text-white mt-3 fw-medium" id="lightboxCaption"></p>
            </div>
        </div>
    </div>
</div>

<!-- ✅ SCRIPT: YAHAN PASTE KAREIN (endSection se PEHLE) -->
<script>
    // Lightbox Open Function
    function openLightbox(src, caption) {
        document.getElementById('lightboxImage').src = src;
        document.getElementById('lightboxCaption').textContent = caption;

        var myModal = new bootstrap.Modal(document.getElementById('galleryLightbox'));
        myModal.show();
    }

    // Close modal when clicking on the image itself
    document.getElementById('lightboxImage')?.addEventListener('click', function() {
        var modal = bootstrap.Modal.getInstance(document.getElementById('galleryLightbox'));
        if(modal) modal.hide();
    });

    // Clear image source when modal closes
    document.getElementById('galleryLightbox')?.addEventListener('hidden.bs.modal', function () {
        document.getElementById('lightboxImage').src = '';
    });
</script>

<?= $this->endSection() ?>
