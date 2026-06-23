<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

    <style>

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-header h2 {
            font-weight: 700;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 0;
        }

        .page-stats {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: white;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .page-stats span {
            font-weight: 600;
            color: var(--primary);
            font-size: 1.25rem;
        }

        /* Upload Card */
        .upload-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
            border: 2px dashed #cbd5e1;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .upload-card:hover, .upload-card.dragover {
            border-color: var(--primary);
            background: #fdfcf9;
        }

        .upload-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-gold);
        }

        .upload-icon {
            width: 80px;
            height: 80px;
            background: var(--gradient-gold);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: #0f172a !important;
            font-size: 2rem;
            box-shadow: 0 10px 30px rgba(202, 138, 4, 0.25);
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .upload-card h5 {
            text-align: center;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .upload-card p {
            text-align: center;
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }

        .upload-form-row {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 1rem;
            align-items: end;
        }

        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
        }

        .file-input-wrapper input[type="file"] {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-input-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.875rem 1.5rem;
            background: var(--light);
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            color: var(--dark);
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
        }

        .file-input-wrapper:hover .file-input-label {
            border-color: #ca8a04;
            background: #fdfcf9;
        }

        .file-name {
            margin-top: 0.5rem;
            font-size: 0.85rem;
            color: #64748b;
            display: none;
        }

        .file-name.show { display: block; }

        .caption-input input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: border-color 0.2s ease;
        }

        .caption-input input:focus {
            outline: none;
            border-color: var(--primary);
        }

        .upload-btn {
            background: var(--gradient-gold);
            color: #0f172a;
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            white-space: nowrap;
            box-shadow: 0 4px 15px rgba(202, 138, 4, 0.2);
        }

        .upload-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(202, 138, 4, 0.35);
            color: #0f172a;
        }

        .upload-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .preview-area {
            margin-top: 1.5rem;
            display: none;
        }

        .preview-area.show { display: block; }
        .preview-image {
            max-width: 100%;
            max-height: 200px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            object-fit: contain;
        }

        /* Table Section */
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .table-search {
            position: relative;
            max-width: 300px;
        }

        .table-search input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            border: 2px solid #e2e8f0;
            border-radius: 50px;
            font-size: 0.9rem;
            transition: border-color 0.2s ease;
        }

        .table-search input:focus {
            outline: none;
            border-color: var(--primary);
        }

        .table-search i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }
        /* Admin Table mein thumbnails same size ke hon */
        .gallery-thumb {
            width: 100px;       /* 👈 Fixed width */
            height: 75px;       /* 👈 Fixed height */
            object-fit: cover;  /*  Image stretch nahi hogi, crop hogi */
            object-position: center;
            border-radius: 8px;
        }
        .gallery-table-wrapper {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .gallery-table {
            margin: 0;
            width: 100%;
        }

        .gallery-table thead {
            background: var(--gradient);
            color: white;
        }

        .gallery-table th {
            font-weight: 600;
            padding: 1.25rem 1.5rem;
            border: none;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .gallery-table td {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .gallery-table tr:hover {
            background: #f8fafc;
        }

        .gallery-table tr:last-child td {
            border-bottom: none;
        }

        /* Image Thumbnail */
        .gallery-thumb {
            width: 80px;
            height: 60px;
            border-radius: 10px;
            object-fit: cover;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .gallery-thumb:hover {
            transform: scale(1.05);
        }

        /* Caption */
        .gallery-caption-cell {
            max-width: 200px;
        }

        .gallery-caption {
            font-weight: 500;
            color: var(--dark);
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .gallery-caption-empty {
            color: #94a3b8;
            font-style: italic;
            font-size: 0.9rem;
        }

        /* File Info */
        .file-info {
            font-size: 0.85rem;
            color: #64748b;
        }

        .file-info strong {
            color: var(--dark);
        }

        /* Actions */
        .table-actions {
            display: flex;
            gap: 0.5rem;
            justify-content: flex-end;
        }

        .action-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 0.9rem;
        }

        .action-btn.edit { background: rgba(37, 99, 235, 0.9); }
        .action-btn.delete { background: rgba(239, 68, 68, 0.9); }
        .action-btn:hover { transform: scale(1.1); }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #64748b;
        }

        .empty-state i {
            font-size: 4rem;
            color: #cbd5e1;
            margin-bottom: 1rem;
            display: block;
        }

        .empty-state h5 {
            color: var(--dark);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        /* Modal Styles */
        .modal-content {
            border: none;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.25);
        }

        .modal-header {
            border-bottom: none;
            padding: 1.5rem 2rem 0;
        }

        .modal-body {
            padding: 1.5rem 2rem;
            text-align: center;
        }

        .modal-footer {
            border-top: none;
            padding: 0 2rem 1.5rem;
            justify-content: center;
            gap: 1rem;
        }

        .modal-img-preview {
            max-width: 100%;
            max-height: 250px;
            border-radius: 12px;
            margin: 1rem 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .btn-modal-delete {
            background: var(--gradient-danger);
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-modal-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(239, 68, 68, 0.4);
        }

        .btn-modal-cancel {
            background: var(--light);
            color: var(--dark);
            border: 2px solid #e2e8f0;
            padding: 0.75rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-modal-cancel:hover {
            border-color: var(--dark);
        }

        /* Edit Modal Form */
        .edit-form .form-group {
            margin-bottom: 1.25rem;
            text-align: left;
        }

        .edit-form label {
            display: block;
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .edit-form input,
        .edit-form textarea {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: border-color 0.2s ease;
        }

        .edit-form input:focus,
        .edit-form textarea:focus {
            outline: none;
            border-color: var(--primary);
        }

        .edit-form textarea {
            min-height: 80px;
            resize: vertical;
            font-family: inherit;
        }

        .edit-preview {
            background: var(--light);
            border-radius: 12px;
            padding: 1rem;
            margin-top: 1rem;
        }

        .edit-preview img {
            max-width: 100%;
            max-height: 150px;
            border-radius: 8px;
            object-fit: contain;
        }

        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            inset: 0;
            background: rgba(255,255,255,0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .loading-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #e2e8f0;
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 991px) {
            .upload-form-row { grid-template-columns: 1fr; }
            .upload-btn { justify-content: center; }
        }

        @media (max-width: 768px) {
            .page-header { flex-direction: column; align-items: flex-start; }
            .table-search { max-width: 100%; }
            .gallery-table-wrapper { overflow-x: auto; }
            .gallery-table { min-width: 700px; }
            .gallery-thumb { width: 60px; height: 45px; }
        }
    </style>

    <!-- Page Header -->
    <div class="page-header">
        <h2><i class="fas fa-images"></i> Manage Gallery</h2>
        <div class="page-stats">
            <i class="fas fa-photo-video"></i>
            <span><?= count($images ?? []) ?></span>
            <small class="text-muted">images uploaded</small>
        </div>
    </div>

    <!-- Upload Card -->
    <div class="upload-card" id="uploadCard">
        <div class="upload-icon">
            <i class="fas fa-cloud-upload-alt"></i>
        </div>
        <h5>Upload New Image</h5>
        <p>Drag & drop or click to select an image (JPG, PNG, WebP)</p>

        <form action="/admin/gallery/upload" method="post" enctype="multipart/form-data" id="uploadForm">
            <?= csrf_field() ?>
            <div class="upload-form-row">
                <div>
                    <div class="file-input-wrapper">
                        <input type="file" name="image" id="imageInput" accept="image/*" required>
                        <label for="imageInput" class="file-input-label">
                            <i class="fas fa-folder-open"></i>
                            <span>Choose File</span>
                        </label>
                    </div>
                    <div class="file-name" id="fileName">No file selected</div>
                </div>
                <div class="caption-input">
                    <input type="text" name="caption" placeholder="Add a caption (optional)">
                </div>
                <button type="submit" class="upload-btn" id="uploadBtn">
                    <i class="fas fa-upload"></i> Upload
                </button>
            </div>
        </form>

        <div class="preview-area" id="previewArea">
            <p class="text-center text-muted small mb-2">Preview:</p>
            <img src="" alt="Preview" class="preview-image" id="previewImage">
        </div>
    </div>

    <!-- Table Section -->
    <div class="table-header">
        <h5 class="fw-bold mb-0">📸 Uploaded Images</h5>
        <div class="table-search">
            <i class="fas fa-search"></i>
            <input type="text" id="tableSearch" placeholder="Search by caption...">
        </div>
    </div>

<?php if (!empty($images)): ?>
    <div class="gallery-table-wrapper">
        <table class="gallery-table">
            <thead>
            <tr>
                <th style="width: 100px;">Preview</th>
                <th>Caption</th>
                <th>File Info</th>
                <th>Uploaded</th>
                <th style="width: 120px;">Actions</th>
            </tr>
            </thead>
            <tbody id="galleryTableBody">
            <?php foreach($images as $img):
                $filePath = ROOTPATH . 'public/uploads/' . $img['image_path'];
                $size = file_exists($filePath) ? filesize($filePath) : 0;
                $sizeText = $size > 1048576 ? round($size / 1048576, 2) . ' MB' : round($size / 1024, 2) . ' KB';
                ?>
                <tr data-id="<?= $img['id'] ?>" data-caption="<?= esc(strtolower($img['caption'] ?? '')) ?>">
                    <td>
                        <img src="/uploads/<?= esc($img['image_path']) ?>"
                             alt="<?= esc($img['caption'] ?? 'Gallery image') ?>"
                             class="gallery-thumb"
                             onclick="viewImage('<?= esc($img['image_path']) ?>', '<?= esc(addslashes($img['caption'] ?? '')) ?>')">
                    </td>
                    <td class="gallery-caption-cell">
                        <p class="gallery-caption"><?= esc($img['caption'] ?? '<span class="gallery-caption-empty">No caption</span>') ?></p>
                    </td>
                    <td>
                        <div class="file-info">
                            <strong><?= esc($img['image_path']) ?></strong><br>
                            <?= $sizeText ?>
                        </div>
                    </td>
                    <td>
                        <small class="text-muted">
                            <?= date('M d, Y', strtotime($img['created_at'])) ?><br>
                            <?= date('h:i A', strtotime($img['created_at'])) ?>
                        </small>
                    </td>
                    <td>
                        <div class="table-actions">
                            <button class="action-btn edit"
                                    onclick="editImage(<?= $img['id'] ?>, '<?= esc(addslashes($img['caption'] ?? '')) ?>', '<?= esc($img['image_path']) ?>')"
                                    title="Edit Caption">
                                <i class="fas fa-pen"></i>
                            </button>
                            <button class="action-btn delete"
                                    onclick="confirmDelete(<?= $img['id'] ?>, '<?= esc($img['caption'] ?? 'this image') ?>')"
                                    title="Delete Image">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="empty-state">
        <i class="fas fa-images"></i>
        <h5>No Images Yet</h5>
        <p>Upload your first image to get started!</p>
    </div>
<?php endif; ?>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">🗑️ Delete Image</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong id="deleteItemName">this image</strong>?</p>
                    <p class="text-muted small">This action cannot be undone.</p>
                    <img src="" alt="Preview" class="modal-img-preview" id="deleteModalPreview">
                </div>
                <div class="modal-footer">
                    <button class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="post" style="display: inline;">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn-modal-delete">Yes, Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Caption Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">✏️ Edit Image</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editForm" method="post" action="/admin/gallery/update">
                    <div class="modal-body edit-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" id="editId">
                        <input type="hidden" name="image_path" id="editImagePath">

                        <div class="form-group">
                            <label>Caption</label>
                            <textarea name="caption" id="editCaption" placeholder="Add a description..."></textarea>
                        </div>

                        <div class="edit-preview">
                            <small class="text-muted d-block mb-2">Current Image:</small>
                            <img src="" alt="Preview" id="editImagePreview">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="upload-btn" style="padding: 0.75rem 2rem;">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Image Modal -->
    <div class="modal fade" id="viewModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-transparent border-0">
                <div class="modal-body text-center p-0">
                    <button type="button" class="btn-close btn-close-white position-absolute end-0 top-0 m-3 z-3"
                            data-bs-dismiss="modal"></button>
                    <img src="" alt="Full size" class="img-fluid rounded-3 shadow-lg"
                         id="viewModalImage" style="max-height: 85vh;">
                    <p class="text-white mt-3" id="viewModalCaption"></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
    </div>

    <script>
        // File Input Preview
        const imageInput = document.getElementById('imageInput');
        const fileName = document.getElementById('fileName');
        const previewArea = document.getElementById('previewArea');
        const previewImage = document.getElementById('previewImage');
        const uploadCard = document.getElementById('uploadCard');

        imageInput?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                fileName.textContent = file.name.length > 30 ? file.name.substring(0, 27) + '...' : file.name;
                fileName.classList.add('show');

                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewArea.classList.add('show');
                }
                reader.readAsDataURL(file);
            }
        });

        // Drag & Drop
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadCard?.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) { e.preventDefault(); e.stopPropagation(); }

        ['dragenter', 'dragover'].forEach(eventName => {
            uploadCard?.addEventListener(eventName, () => uploadCard.classList.add('dragover'), false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            uploadCard?.addEventListener(eventName, () => uploadCard.classList.remove('dragover'), false);
        });

        uploadCard?.addEventListener('drop', function(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            if (files[0]) {
                imageInput.files = files;
                imageInput.dispatchEvent(new Event('change'));
            }
        });

        // Table Search Filter
        const tableSearch = document.getElementById('tableSearch');
        const tableRows = document.querySelectorAll('#galleryTableBody tr');

        tableSearch?.addEventListener('input', function() {
            const term = this.value.toLowerCase();
            tableRows.forEach(row => {
                const caption = row.dataset.caption || '';
                row.style.display = caption.includes(term) ? '' : 'none';
            });
        });

        // Edit Image
        function editImage(id, caption, imagePath) {
            document.getElementById('editId').value = id;
            document.getElementById('editCaption').value = caption;
            document.getElementById('editImagePath').value = imagePath;
            document.getElementById('editImagePreview').src = '/uploads/' + imagePath;

            document.getElementById('editForm').action = '/admin/gallery/update/' + id;
            new bootstrap.Modal(document.getElementById('editModal')).show();
        }

        // Delete Confirmation
        function confirmDelete(id, name) {
            document.getElementById('deleteItemName').textContent = name;
            document.getElementById('deleteForm').action = '/admin/gallery/delete/' + id;

            const row = document.querySelector(`tr[data-id="${id}"]`);
            if (row) {
                const img = row.querySelector('.gallery-thumb');
                document.getElementById('deleteModalPreview').src = img.src;
            }

            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }

        // View Full Image
        function viewImage(path, caption) {
            document.getElementById('viewModalImage').src = '/uploads/' + path;
            document.getElementById('viewModalCaption').textContent = caption || 'Image Preview';
            new bootstrap.Modal(document.getElementById('viewModal')).show();
        }

        // Form Submit Loading
        document.getElementById('uploadForm')?.addEventListener('submit', function(e) {
            const btn = document.getElementById('uploadBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
            document.getElementById('loadingOverlay').classList.add('active');
        });

        document.getElementById('editForm')?.addEventListener('submit', function(e) {
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
        });

        // Auto-dismiss alerts
        document.querySelectorAll('.alert').forEach(alert => {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    </script>

<?= $this->endSection() ?>