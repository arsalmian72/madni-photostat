<?= $this->extend('layout/public') ?>
<?= $this->section('content') ?>

    <!-- Gallery Page Styles -->
    <style>
        :root {
            --primary: #1e3a8a;
            --primary-glow: rgba(30, 58, 138, 0.3);
            --primary-dark: #0f172a;
            --secondary: #ca8a04;
            --secondary-glow: rgba(202, 138, 4, 0.25);
            --gradient-primary: linear-gradient(135deg, #1e3a8a 0%, #ca8a04 100%);
            --gradient-secondary: linear-gradient(135deg, #ca8a04 0%, #d4af37 100%);
            --gradient-gold: linear-gradient(135deg, #fef08a 0%, #d4af37 50%, #aa7c11 100%);
        }

        /* Gallery Card Base */
        .gallery-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(202, 138, 4, 0.1);
            box-shadow: 0 10px 30px rgba(202, 138, 4, 0.02);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        /* Image Styling */
        .gallery-image {
            width: 100%;
            height: 250px !important;
            object-fit: cover !important;
            object-position: center !important;
            border-radius: 20px 20px 0 0 !important;
            cursor: pointer !important;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1) !important;
            display: block;
        }

        /* Caption Container - Full Width & Centered */
        .gallery-caption {
            width: 100%;
            padding: 1.25rem 1.5rem;
            text-align: center;
            background: white;
            border-top: 1px solid #f2efe9;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 64px;
        }

        /* Caption Text - Centered */
        .gallery-caption p {
            color: #1e293b;
            font-weight: 600;
            font-size: 0.9rem;
            line-height: 1.5;
            margin: 0;
            text-align: center;
            width: 100%;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Cards WITHOUT caption - Full rounded */
        .gallery-card.no-caption {
            padding: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            border: none !important;
        }

        .gallery-card.no-caption .gallery-image {
            border-radius: 20px !important;
            box-shadow: 0 10px 30px rgba(202, 138, 4, 0.03) !important;
            border: 1px solid rgba(202, 138, 4, 0.1) !important;
            height: 100%;
        }

        /* Hover Effects */
        .gallery-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(202, 138, 4, 0.15);
            border-color: rgba(202, 138, 4, 0.25);
        }

        .gallery-card:hover .gallery-image {
            transform: scale(1.03) !important;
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

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .gallery-image {
                height: 190px !important;
            }
            .gallery-caption {
                padding: 0.85rem 1rem;
                min-height: 54px;
            }
            .gallery-caption p {
                font-size: 0.85rem;
                -webkit-line-clamp: 1;
            }
        }
    </style>
    <!-- Page Header -->
    <section class="py-5 border-bottom" style="background: #f8fafc;">
        <div class="container text-center">
            <span class="section-badge"><i class="fas fa-images"></i> Creative Showcase</span>
            <h1 class="display-5 fw-bold mb-3">Our Complete Gallery</h1>
            <p class="text-muted mb-4" style="max-width: 600px; margin: 0 auto;">
                Explore all our recent work, printing samples, and photo studio projects.
            </p>
            <a href="/" class="btn btn-outline-primary rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i>Back to Home
            </a>
        </div>
    </section>

    <!-- Gallery Grid Section -->
    <section class="py-5" style="background: #f1f5f9;">
        <div class="container">
            <div class="row g-4">
                <?php if (!empty($gallery)): ?>
                    <?php foreach ($gallery as $img): ?>
                        <?php
                        // Strict check for caption
                        $caption = isset($img['caption']) ? trim($img['caption']) : '';
                        $hasCaption = (strlen($caption) > 0);
                        ?>
                        <!-- ✅ YAHAN CLASS ADD KAREIN: agar caption nahi hai to 'no-caption' lagayein -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="gallery-card <?= !$hasCaption ? 'no-caption' : '' ?>">

                                <img src="/uploads/<?= esc($img['image_path']) ?>"
                                     class="img-fluid shadow gallery-image"
                                     alt="<?= esc($img['caption'] ?? 'Gallery image') ?>"
                                     style="cursor: pointer;"
                                     onclick="openLightbox(this.src, '<?= esc(addslashes($img['caption'] ?? '')) ?>')">

                                <?php if ($hasCaption): ?>
                                    <div class="gallery-caption">
                                        <p class="mb-0 small"><?= esc($caption) ?></p>
                                    </div>
                                <?php endif; ?>

                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Empty State -->
                <?php endif; ?>
            </div>
        </div>
    </section>
    <!-- ✅ LIGHTBOX MODAL: YAHAN PASTE KAREIN (endSection se PEHLE) -->
    <div class="modal fade" id="galleryLightbox" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-transparent border-0">
                <div class="modal-body text-center p-0 position-relative">
                    <!-- Close Button -->
                    <button type="button" class="btn-close btn-close-white position-absolute end-0 top-0 m-3 z-3"
                            data-bs-dismiss="modal" aria-label="Close" style="z-index: 1050;"></button>

                    <!-- Full Size Image -->
                    <img src="" alt="Full view" class="img-fluid rounded-3 shadow-lg"
                         id="lightboxImage" style="max-height: 90vh; object-fit: contain;">

                    <!-- Caption -->
                    <p class="text-white mt-3 fw-medium" id="lightboxCaption"></p>
                </div>
            </div>
        </div>
    </div>

    <!-- ✅ JAVASCRIPT: YAHAN PASTE KAREIN (endSection se PEHLE) -->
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