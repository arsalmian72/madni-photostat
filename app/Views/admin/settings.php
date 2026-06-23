<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

    <style>

        .settings-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .settings-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid #e2e8f0;
        }

        .settings-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: var(--gradient-gold);
            border-radius: 20px 20px 0 0;
        }

        .form-group { margin-bottom: 1.5rem; }
        .form-group label {
            font-weight: 500;
            color: #0f172a;
            margin-bottom: 0.5rem;
            display: block;
        }
        .form-group input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: border-color 0.2s ease;
        }
        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
        }

        /* Profile Picture Upload */
        .profile-upload {
            text-align: center;
            padding: 2rem;
            background: var(--light);
            border-radius: 16px;
            border: 2px dashed #cbd5e1;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .profile-upload:hover {
            border-color: var(--primary);
            background: #fefdfa;
        }
        .profile-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            margin-bottom: 1rem;
        }
        .profile-upload input[type="file"] {
            display: none;
        }
        .profile-upload-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: var(--gradient-gold);
            color: #0f172a;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease;
        }
        .profile-upload-label:hover {
            transform: translateY(-2px);
        }

        .save-btn {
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
            box-shadow: 0 4px 15px rgba(202, 138, 4, 0.2);
        }
        .save-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(202, 138, 4, 0.35);
            color: #0f172a;
        }

        @media (max-width: 991px) {
            .settings-grid { grid-template-columns: 1fr; }
        }
    </style>

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0"><i class="fas fa-cog me-2"></i>Account Settings</h2>
        <span class="badge bg-primary bg-gradient px-3 py-2 rounded-pill">
        <i class="fas fa-user-shield me-1"></i> Admin
    </span>
    </div>

    <div class="settings-grid">

        <!-- Shop Settings Card -->
        <div class="settings-card position-relative">
            <h5 class="fw-bold mb-4 pb-2 border-bottom">🏪 Shop Information</h5>
            <form action="/admin/settings/update" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= esc($settings['id'] ?? '') ?>">

                <div class="form-group">
                    <label><i class="fas fa-store me-2 text-primary"></i>Shop Name *</label>
                    <input type="text" name="shop_name" value="<?= esc($settings['shop_name'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-phone me-2 text-primary"></i>Phone Number</label>
                    <input type="tel" name="phone" value="<?= esc($settings['phone'] ?? '') ?>" placeholder="0300-5226791">
                </div>

                <div class="form-group">
                    <label><i class="fas fa-envelope me-2 text-primary"></i>Email Address</label>
                    <input type="email" name="email" value="<?= esc($settings['email'] ?? '') ?>" placeholder="info@shop.com">
                </div>

                <div class="form-group">
                    <label><i class="fas fa-map-marker-alt me-2 text-primary"></i>Shop Address</label>
                    <textarea name="address" rows="3" placeholder="Full address for contact page"><?= esc($settings['address'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="save-btn">
                    <i class="fas fa-save"></i> Save Shop Settings
                </button>
            </form>
        </div>

        <!-- Admin Profile Card -->
        <div class="settings-card position-relative">
            <h5 class="fw-bold mb-4 pb-2 border-bottom">👤 Admin Profile</h5>

            <!-- Profile Picture Upload -->
            <!-- Profile Picture Upload -->
            <div class="profile-upload" onclick="document.getElementById('profileInput').click()">
                <?php
                $avatarUrl = !empty($admin['profile_picture'])
                        ? '/uploads/admin/' . esc($admin['profile_picture'])
                        : 'https://ui-avatars.com/api/?name=' . urlencode($admin['username'] ?? 'Admin') . '&background=2563eb&color=fff';
                ?>
                <img src="<?= $avatarUrl ?>"
                     alt="Profile"
                     class="profile-preview"
                     id="profilePreview">
                <br>
                <label for="profileInput" class="profile-upload-label">
                    <i class="fas fa-camera"></i> Change Photo
                </label>
                <input type="file" id="profileInput" name="profile_picture" accept="image/*" onchange="previewImage(this)">
                <p class="text-muted small mt-2 mb-0">Click to upload (JPG, PNG, WebP)</p>
            </div>

            <!-- Password Change Form -->
            <form action="/admin/settings/change-password" method="post" class="mt-4" id="passwordForm">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label><i class="fas fa-lock me-2 text-primary"></i>Current Password</label>
                    <input type="password" name="current_password" required placeholder="Enter current password">
                </div>

                <div class="form-group">
                    <label><i class="fas fa-key me-2 text-primary"></i>New Password</label>
                    <input type="password" name="new_password" id="newPassword" required placeholder="Min 8 characters" minlength="8">
                </div>

                <div class="form-group">
                    <label><i class="fas fa-lock me-2 text-primary"></i>Confirm New Password</label>
                    <input type="password" name="confirm_password" required placeholder="Re-enter new password">
                    <small class="text-muted" id="passwordMatch"></small>
                </div>

                <button type="submit" class="save-btn">
                    <i class="fas fa-key"></i> Change Password
                </button>
            </form>

            <!-- Profile Picture Form (Hidden, submitted via JS) -->
            <form id="profileForm" action="/admin/settings/update-profile" method="post" enctype="multipart/form-data" style="display: none;">
                <?= csrf_field() ?>
                <input type="hidden" name="admin_id" value="<?= session()->get('admin_id') ?>">
                <input type="file" name="profile_picture" id="profileFile">
            </form>
        </div>

    </div>

    <script>
        // Profile Picture Preview
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profilePreview').src = e.target.result;
                    // Auto-submit profile form
                    document.getElementById('profileFile').files = input.files;
                    document.getElementById('profileForm').submit();
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Password Match Validation
        const newPassword = document.getElementById('newPassword');
        const confirmPassword = document.querySelector('input[name="confirm_password"]');
        const passwordMatch = document.getElementById('passwordMatch');

        confirmPassword?.addEventListener('input', function() {
            if (this.value !== newPassword.value) {
                passwordMatch.textContent = '❌ Passwords do not match';
                passwordMatch.style.color = '#ef4444';
                this.setCustomValidity('Passwords do not match');
            } else {
                passwordMatch.textContent = '✅ Passwords match';
                passwordMatch.style.color = '#22c55e';
                this.setCustomValidity('');
            }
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