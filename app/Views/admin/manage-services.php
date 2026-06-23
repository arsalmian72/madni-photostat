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

        /* Add Service Card */
        .add-service-card {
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

        .add-service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-gold);
        }

        .add-service-card h5 {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 2fr 3fr 1.5fr auto;
            gap: 1rem;
            align-items: end;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-group label {
            font-size: 0.85rem;
            font-weight: 500;
            color: #475569;
        }

        .form-group input {
            padding: 0.875rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: border-color 0.2s ease;
            width: 100%;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
        }

        /* Icon Picker */
        .icon-picker {
            position: relative;
        }

        .icon-preview {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            width: 36px;
            height: 36px;
            background: var(--gradient-gold);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0f172a !important;
            font-size: 1rem;
            pointer-events: none;
        }

        .icon-picker input {
            padding-left: 3rem !important;
        }

        .icon-helper {
            font-size: 0.75rem;
            color: #94a3b8;
            margin-top: 0.25rem;
        }

        .icon-helper a {
            color: var(--primary);
            text-decoration: none;
        }

        .icon-helper a:hover { text-decoration: underline; }

        /* Add Button */
        .add-btn {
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
            height: fit-content;
            white-space: nowrap;
            box-shadow: 0 4px 15px rgba(202, 138, 4, 0.2);
        }

        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(202, 138, 4, 0.35);
            color: #0f172a;
        }

        /* Services Table */
        .services-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .services-search {
            position: relative;
            max-width: 300px;
        }

        .services-search input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            border: 2px solid #e2e8f0;
            border-radius: 50px;
            font-size: 0.9rem;
            transition: border-color 0.2s ease;
        }

        .services-search input:focus {
            outline: none;
            border-color: var(--primary);
        }

        .services-search i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .services-table-wrapper {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .services-table {
            margin: 0;
            width: 100%;
        }

        .services-table thead {
            background: var(--gradient);
            color: white;
        }

        .services-table th {
            font-weight: 600;
            padding: 1.25rem 1.5rem;
            border: none;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .services-table td {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .services-table tr:hover {
            background: #f8fafc;
        }

        .services-table tr:last-child td {
            border-bottom: none;
        }

        /* Service Title */
        .service-title {
            font-weight: 600;
            color: var(--dark);
            font-size: 1rem;
            margin-bottom: 0.25rem;
        }

        .service-desc {
            color: #64748b;
            font-size: 0.9rem;
            margin: 0;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            max-width: 250px;
        }

        /* Icon Display */
        .service-icon-cell {
            text-align: center;
        }

        .service-icon-badge {
            width: 44px;
            height: 44px;
            background: var(--gradient);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.1rem;
            margin: 0 auto;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        /* Actions */
        .service-actions {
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

        .action-btn.edit {
            background: rgba(37, 99, 235, 0.9);
        }

        .action-btn.delete {
            background: rgba(239, 68, 68, 0.9);
        }

        .action-btn:hover {
            transform: scale(1.1);
        }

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
        }

        .modal-footer {
            border-top: none;
            padding: 0 2rem 1.5rem;
            justify-content: center;
            gap: 1rem;
        }

        .service-preview {
            background: var(--light);
            border-radius: 16px;
            padding: 1.5rem;
            margin: 1rem 0;
            text-align: center;
        }

        .service-preview-icon {
            width: 60px;
            height: 60px;
            background: var(--gradient);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin: 0 auto 1rem;
        }

        .service-preview-title {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.25rem;
        }

        .service-preview-desc {
            color: #64748b;
            font-size: 0.9rem;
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
        .edit-form .form-group { margin-bottom: 1.25rem; }
        .edit-form input, .edit-form textarea {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.95rem;
        }
        .edit-form textarea {
            min-height: 80px;
            resize: vertical;
            font-family: inherit;
        }
        .edit-form input:focus, .edit-form textarea:focus {
            outline: none;
            border-color: var(--primary);
        }

        /* Icon Library Modal */
        .icon-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(50px, 1fr));
            gap: 0.75rem;
            max-height: 300px;
            overflow-y: auto;
            padding: 0.5rem;
        }

        .icon-item {
            aspect-ratio: 1;
            background: var(--light);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            color: #475569;
            font-size: 1.2rem;
        }

        .icon-item:hover, .icon-item.selected {
            background: var(--gradient);
            color: white;
            transform: scale(1.1);
        }

        /* Responsive */
        @media (max-width: 991px) {
            .form-grid {
                grid-template-columns: 1fr 1fr;
            }
            .add-btn {
                grid-column: span 2;
                justify-content: center;
            }
        }

        @media (max-width: 768px) {
            .page-header { flex-direction: column; align-items: flex-start; }
            .form-grid { grid-template-columns: 1fr; }
            .add-btn { grid-column: span 1; }
            .services-table-wrapper { overflow-x: auto; }
            .services-table { min-width: 600px; }
            .service-desc { max-width: 200px; }
        }
    </style>

    <!-- Page Header -->
    <div class="page-header">
        <h2><i class="fas fa-list"></i> Manage Services</h2>
        <div class="page-stats">
            <i class="fas fa-cube"></i>
            <span><?= count($services ?? []) ?></span>
            <small class="text-muted">services listed</small>
        </div>
    </div>

    <!-- Add New Service Card -->
    <div class="add-service-card">
        <h5><i class="fas fa-plus-circle"></i> Add New Service</h5>
        <form action="/admin/services/add" method="post" id="addServiceForm">
            <?= csrf_field() ?>
            <div class="form-grid">
                <div class="form-group">
                    <label>Service Title *</label>
                    <input type="text" name="title" placeholder="e.g., Passport Size Photos" required maxlength="100">
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <input type="text" name="description" placeholder="Short description for customers" maxlength="200">
                </div>
                <div class="form-group icon-picker">
                    <label>Icon</label>
                    <div class="icon-preview"><i class="fas fa-check-circle" id="iconPreview"></i></div>
                    <input type="text" name="icon" id="iconInput" placeholder="fas fa-print" value="fas fa-check-circle">
                    <div class="icon-helper">
                        <a href="https://fontawesome.com/icons" target="_blank"><i class="fas fa-external-link-alt"></i> Browse Icons</a>
                        <button type="button" class="btn btn-link p-0 ms-2" onclick="openIconPicker()" style="font-size: 0.75rem; color: var(--primary);">🎨 Picker</button>
                    </div>
                </div>
                <button type="submit" class="add-btn">
                    <i class="fas fa-plus"></i> Add
                </button>
            </div>
        </form>
    </div>

    <!-- Services Section -->
    <div class="services-header">
        <h5 class="fw-bold mb-0">📋 All Services</h5>
        <div class="services-search">
            <i class="fas fa-search"></i>
            <input type="text" id="servicesSearch" placeholder="Search services...">
        </div>
    </div>

    <!-- Services Table -->
<?php if (!empty($services)): ?>
    <div class="services-table-wrapper">
        <table class="services-table">
            <thead>
            <tr>
                <th style="width: 50px;">Icon</th>
                <th>Service</th>
                <th>Description</th>
                <th style="width: 100px;">Actions</th>
            </tr>
            </thead>
            <tbody id="servicesTableBody">
            <?php foreach($services as $s): ?>
                <tr data-title="<?= esc(strtolower($s['title'])) ?>" data-id="<?= $s['id'] ?>">
                    <td class="service-icon-cell">
                        <div class="service-icon-badge">
                            <i class="<?= esc($s['icon']) ?>"></i>
                        </div>
                    </td>
                    <td>
                        <div class="service-title"><?= esc($s['title']) ?></div>
                        <small class="text-muted">ID: #<?= $s['id'] ?></small>
                    </td>
                    <td>
                        <p class="service-desc"><?= esc($s['description'] ?? '—') ?></p>
                    </td>
                    <td>
                        <div class="service-actions">
                            <button class="action-btn edit" onclick="editService(<?= $s['id'] ?>, '<?= esc(addslashes($s['title'])) ?>', '<?= esc(addslashes($s['description'] ?? '')) ?>', '<?= esc($s['icon']) ?>')" title="Edit">
                                <i class="fas fa-pen"></i>
                            </button>
                            <button class="action-btn delete" onclick="confirmDelete(<?= $s['id'] ?>, '<?= esc($s['title']) ?>')" title="Delete">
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
        <i class="fas fa-clipboard-list"></i>
        <h5>No Services Added</h5>
        <p>Start by adding your first service above!</p>
    </div>
<?php endif; ?>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">🗑️ Delete Service</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong id="deleteServiceName">this service</strong>?</p>
                    <p class="text-muted small">This action cannot be undone.</p>
                    <div class="service-preview">
                        <div class="service-preview-icon" id="deleteServiceIcon">
                            <i class="fas fa-question"></i>
                        </div>
                        <div class="service-preview-title" id="deleteServiceTitle">Service Name</div>
                        <div class="service-preview-desc" id="deleteServiceDesc">Description</div>
                    </div>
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

    <!-- Edit Service Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">✏️ Edit Service</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editForm" method="post" action="/admin/services/update">
                    <div class="modal-body edit-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" id="editId">
                        <div class="form-group">
                            <label>Service Title *</label>
                            <input type="text" name="title" id="editTitle" required maxlength="100">
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" id="editDescription" maxlength="200"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Icon Class</label>
                            <input type="text" name="icon" id="editIcon" placeholder="fas fa-print">
                        </div>
                        <div class="service-preview">
                            <div class="service-preview-icon" id="editIconPreview">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <small class="text-muted">Preview</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="add-btn" style="padding: 0.75rem 2rem;">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Icon Picker Modal -->
    <div class="modal fade" id="iconPickerModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">🎨 Select an Icon</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" id="iconSearch" class="form-control mb-3" placeholder="Search icons (e.g., print, camera, card)...">
                    <div class="icon-grid" id="iconGrid">
                        <!-- Popular icons -->
                        <div class="icon-item" data-icon="fas fa-print" title="Print"><i class="fas fa-print"></i></div>
                        <div class="icon-item" data-icon="fas fa-copy" title="Copy"><i class="fas fa-copy"></i></div>
                        <div class="icon-item" data-icon="fas fa-id-card" title="ID Card"><i class="fas fa-id-card"></i></div>
                        <div class="icon-item" data-icon="fas fa-camera" title="Camera"><i class="fas fa-camera"></i></div>
                        <div class="icon-item" data-icon="fas fa-images" title="Photos"><i class="fas fa-images"></i></div>
                        <div class="icon-item" data-icon="fas fa-file-signature" title="Documents"><i class="fas fa-file-signature"></i></div>
                        <div class="icon-item" data-icon="fas fa-address-card" title="Visiting Card"><i class="fas fa-address-card"></i></div>
                        <div class="icon-item" data-icon="fas fa-stamp" title="Stamp"><i class="fas fa-stamp"></i></div>
                        <div class="icon-item" data-icon="fas fa-keyboard" title="Data Entry"><i class="fas fa-keyboard"></i></div>
                        <div class="icon-item" data-icon="fas fa-car" title="Vehicle"><i class="fas fa-car"></i></div>
                        <div class="icon-item" data-icon="fas fa-syringe" title="Medical"><i class="fas fa-syringe"></i></div>
                        <div class="icon-item" data-icon="fas fa-user-shield" title="Security"><i class="fas fa-user-shield"></i></div>
                        <div class="icon-item" data-icon="fas fa-bullhorn" title="Flyers"><i class="fas fa-bullhorn"></i></div>
                        <div class="icon-item" data-icon="fas fa-scanner" title="Scan"><i class="fas fa-scanner"></i></div>
                        <div class="icon-item" data-icon="fas fa-laptop" title="Digital"><i class="fas fa-laptop"></i></div>
                        <div class="icon-item" data-icon="fas fa-tools" title="Services"><i class="fas fa-tools"></i></div>
                    </div>
                    <p class="text-muted small mt-3">
                        <i class="fas fa-info-circle"></i> More icons at <a href="https://fontawesome.com/icons" target="_blank">Font Awesome</a>
                    </p>
                </div>
                <div class="modal-footer">
                    <button class="btn-modal-cancel" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Icon Preview for Add Form
        const iconInput = document.getElementById('iconInput');
        const iconPreview = document.getElementById('iconPreview');

        iconInput?.addEventListener('input', function() {
            const iconClass = this.value.trim() || 'fas fa-check-circle';
            iconPreview.className = '';
            iconPreview.classList.add(...iconClass.split(' '));
        });

        // Icon Preview for Edit Modal
        const editIconInput = document.getElementById('editIcon');
        const editIconPreview = document.getElementById('editIconPreview');

        editIconInput?.addEventListener('input', function() {
            const iconClass = this.value.trim() || 'fas fa-check-circle';
            editIconPreview.innerHTML = `<i class="${iconClass}"></i>`;
        });

        // Icon Picker
        function openIconPicker() {
            new bootstrap.Modal(document.getElementById('iconPickerModal')).show();
        }

        document.querySelectorAll('.icon-item').forEach(item => {
            item.addEventListener('click', function() {
                const iconClass = this.dataset.icon;

                // Update add form
                if (iconInput) {
                    iconInput.value = iconClass;
                    iconPreview.className = '';
                    iconPreview.classList.add(...iconClass.split(' '));
                }

                // Update edit form if open
                if (editIconInput) {
                    editIconInput.value = iconClass;
                    editIconPreview.innerHTML = `<i class="${iconClass}"></i>`;
                }

                // Close modal
                bootstrap.Modal.getInstance(document.getElementById('iconPickerModal'))?.hide();
            });
        });

        // Icon Search Filter
        const iconSearch = document.getElementById('iconSearch');
        const iconItems = document.querySelectorAll('.icon-item');

        iconSearch?.addEventListener('input', function() {
            const term = this.value.toLowerCase();
            iconItems.forEach(item => {
                const title = item.title.toLowerCase();
                const icon = item.dataset.icon.toLowerCase();
                item.style.display = (title.includes(term) || icon.includes(term)) ? '' : 'none';
            });
        });

        // Services Search Filter
        const servicesSearch = document.getElementById('servicesSearch');
        const serviceRows = document.querySelectorAll('#servicesTableBody tr');

        servicesSearch?.addEventListener('input', function() {
            const term = this.value.toLowerCase();
            serviceRows.forEach(row => {
                const title = row.dataset.title || '';
                row.style.display = title.includes(term) ? '' : 'none';
            });
        });

        // Edit Service
        function editService(id, title, description, icon) {
            document.getElementById('editId').value = id;
            document.getElementById('editTitle').value = title;
            document.getElementById('editDescription').value = description;
            document.getElementById('editIcon').value = icon;

            // Update preview
            editIconPreview.innerHTML = `<i class="${icon}"></i>`;

            // Update form action
            document.getElementById('editForm').action = `/admin/services/update/${id}`;

            new bootstrap.Modal(document.getElementById('editModal')).show();
        }

        // Delete Confirmation
        function confirmDelete(id, name) {
            document.getElementById('deleteServiceName').textContent = name;
            document.getElementById('deleteServiceTitle').textContent = name;
            document.getElementById('deleteForm').action = `/admin/services/delete/${id}`;

            // Get icon from row if possible
            const row = document.querySelector(`tr[data-id="${id}"]`);
            if (row) {
                const icon = row.querySelector('.service-icon-badge i')?.className || 'fas fa-question';
                document.getElementById('deleteServiceIcon').innerHTML = `<i class="${icon}"></i>`;
                document.getElementById('deleteServiceDesc').textContent =
                    row.querySelector('.service-desc')?.textContent || 'No description';
            }

            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }

        // Form Submit Loading State
        document.getElementById('addServiceForm')?.addEventListener('submit', function(e) {
            const btn = this.querySelector('.add-btn');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
        });

        document.getElementById('editForm')?.addEventListener('submit', function(e) {
            const btn = this.querySelector('button[type="submit"]');
            const originalText = btn.innerHTML;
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