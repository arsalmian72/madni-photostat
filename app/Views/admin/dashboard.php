<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

    <style>


        /* Dashboard Header */
        .dashboard-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            border-radius: 20px;
            padding: 2.25rem 2rem;
            color: white;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(9, 13, 22, 0.2);
            border: 1px solid rgba(212, 175, 55, 0.15);
        }

        .dashboard-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite;
        }

        .dashboard-header::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-20px) scale(1.1); }
        }

        .dashboard-header h2 {
            position: relative;
            z-index: 2;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .dashboard-header p {
            position: relative;
            z-index: 2;
            opacity: 0.9;
            margin: 0;
        }

        .welcome-badge {
            background: rgba(212, 175, 55, 0.12);
            border: 1px solid rgba(212, 175, 55, 0.25);
            color: #fef08a;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        /* Stats Cards */
        .stat-card {
            background: white;
            border: none;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            height: 100%;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient);
        }

        .stat-card.success::before { background: var(--gradient-success); }
        .stat-card.warning::before { background: var(--gradient-warning); }
        .stat-card.purple::before { background: var(--gradient-purple); }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 1rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        .stat-icon.primary { background: var(--gradient-gold); color: #0f172a !important; }
        .stat-icon.success { background: var(--gradient-success); }
        .stat-icon.warning { background: var(--gradient-gold); color: #0f172a !important; }
        .stat-icon.purple { background: var(--gradient-purple); }
        .stat-icon i { color: inherit !important; }

        .stat-card h5 {
            color: #64748b;
            font-size: 0.95rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-card .count {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--dark);
            line-height: 1;
            margin-bottom: 0.25rem;
        }

        .stat-card .trend {
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .stat-card .trend.up { color: var(--success); }
        .stat-card .trend.down { color: #ef4444; }

        /* Quick Actions */
        .quick-actions {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }

        .quick-actions h5 {
            color: var(--dark);
            font-weight: 600;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .action-btn {
            background: var(--light);
            border: 2px solid transparent;
            border-radius: 16px;
            padding: 1.25rem;
            text-align: center;
            text-decoration: none;
            color: var(--dark);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.75rem;
            height: 100%;
        }

        .action-btn:hover {
            background: white;
            border-color: #ca8a04;
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(202, 138, 4, 0.15);
            color: #ca8a04;
        }

        .action-btn i {
            font-size: 1.75rem;
            background: var(--gradient-gold);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .action-btn span {
            font-weight: 600;
            font-size: 0.95rem;
        }

        .action-btn small {
            color: #94a3b8;
            font-size: 0.8rem;
            font-weight: 400;
        }

        /* Recent Activity */
        .activity-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        .activity-card h5 {
            color: var(--dark);
            font-weight: 600;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .activity-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .activity-item:last-child { border-bottom: none; padding-bottom: 0; }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .activity-icon.add { background: var(--gradient-success); }
        .activity-icon.edit { background: var(--gradient); }
        .activity-icon.upload { background: var(--gradient-purple); }

        .activity-content h6 {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.25rem;
            font-size: 0.95rem;
        }

        .activity-content p {
            color: #64748b;
            font-size: 0.85rem;
            margin: 0;
        }

        .activity-time {
            color: #94a3b8;
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }

        /* System Status */
        .status-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        .status-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .status-item:last-child { border-bottom: none; }

        .status-label {
            color: #64748b;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-value {
            font-weight: 600;
            color: var(--dark);
        }

        .status-badge {
            padding: 0.35rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-badge.online {
            background: #dcfce7;
            color: #166534;
        }

        .status-badge.warning {
            background: #fef3c7;
            color: #92400e;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-header { padding: 1.5rem; }
            .stat-card .count { font-size: 2rem; }
            .action-btn { padding: 1rem; }
            .action-btn i { font-size: 1.5rem; }
        }
    </style>

    <!-- Dashboard Header -->
    <div class="dashboard-header">
    <span class="welcome-badge">
        <i class="fas fa-hand-wave"></i> Welcome back, Admin!
    </span>
        <h2>📊 Dashboard Overview</h2>
        <p>Manage your photostat shop services, gallery, and settings from one place.</p>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon primary">
                    <i class="fas fa-list"></i>
                </div>
                <h5>Total Services</h5>
                <p class="count"><?= esc($services_count ?? 0) ?></p>
                <span class="trend up"><i class="fas fa-arrow-up"></i> Active</span>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="stat-card success">
                <div class="stat-icon success">
                    <i class="fas fa-images"></i>
                </div>
                <h5>Gallery Images</h5>
                <p class="count"><?= esc($gallery_count ?? 0) ?></p>
                <span class="trend up"><i class="fas fa-arrow-up"></i> Uploaded</span>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="stat-card warning">
                <div class="stat-icon warning">
                    <i class="fas fa-users"></i>
                </div>
                <h5>Shop Status</h5>
                <p class="count">Active</p>
                <span class="trend up"><i class="fas fa-check-circle"></i> Online</span>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <h5><i class="fas fa-bolt"></i> Quick Actions</h5>
        <div class="row g-3">
            <div class="col-md-3 col-sm-6">
                <a href="/admin/settings" class="action-btn">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                    <small>Update shop info</small>
                </a>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="/admin/services" class="action-btn">
                    <i class="fas fa-plus-circle"></i>
                    <span>Add Service</span>
                    <small>Create new service</small>
                </a>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="/admin/gallery" class="action-btn">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <span>Upload Image</span>
                    <small>Add to gallery</small>
                </a>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="/" target="_blank" class="action-btn">
                    <i class="fas fa-external-link-alt"></i>
                    <span>View Site</span>
                    <small>Live preview</small>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Activity & System Status -->
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="activity-card">
                <h5><i class="fas fa-history"></i> Recent Activity</h5>

                <div class="activity-item">
                    <div class="activity-icon add">
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="activity-content">
                        <h6>New Service Added</h6>
                        <p>"Visiting Cards" service has been created</p>
                        <span class="activity-time"><i class="far fa-clock"></i> 2 hours ago</span>
                    </div>
                </div>

                <div class="activity-item">
                    <div class="activity-icon upload">
                        <i class="fas fa-upload"></i>
                    </div>
                    <div class="activity-content">
                        <h6>Image Uploaded</h6>
                        <p>3 new photos added to gallery</p>
                        <span class="activity-time"><i class="far fa-clock"></i> 5 hours ago</span>
                    </div>
                </div>

                <div class="activity-item">
                    <div class="activity-icon edit">
                        <i class="fas fa-edit"></i>
                    </div>
                    <div class="activity-content">
                        <h6>Settings Updated</h6>
                        <p>Shop contact information modified</p>
                        <span class="activity-time"><i class="far fa-clock"></i> 1 day ago</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="status-card">
                <h5><i class="fas fa-server"></i> System Status</h5>

                <div class="status-item">
                    <span class="status-label"><i class="fas fa-database"></i> Database</span>
                    <span class="status-badge online">Connected</span>
                </div>
                <div class="status-item">
                    <span class="status-label"><i class="fas fa-folder-open"></i> Uploads Folder</span>
                    <span class="status-badge online">Writable</span>
                </div>
                <div class="status-item">
                    <span class="status-label"><i class="fas fa-shield-alt"></i> Security</span>
                    <span class="status-badge online">Protected</span>
                </div>
                <div class="status-item">
                    <span class="status-label"><i class="fas fa-clock"></i> Last Backup</span>
                    <span class="status-value">Today, 3:00 AM</span>
                </div>
                <div class="status-item">
                    <span class="status-label"><i class="fas fa-code"></i> CI4 Version</span>
                    <span class="status-value">4.4.0</span>
                </div>
            </div>

            <!-- Pro Tip Card -->
            <div class="card border-0 shadow-sm mt-4" style="background: rgba(212, 175, 55, 0.06); border: 1px solid rgba(212, 175, 55, 0.15) !important;">
                <div class="card-body">
                    <h6 class="fw-bold mb-2" style="color: #ca8a04;">💡 Pro Tip</h6>
                    <p class="mb-0 small" style="color: #64748b;">
                        Use <strong>WebP format</strong> for gallery images to reduce file size by 70% without losing quality!
                    </p>
                </div>
            </div>
        </div>
    </div>

<?= $this->endSection() ?>