<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | <?= esc($settings['shop_name'] ?? 'Modern Photostat') ?></title>
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none'%3E%3Cpath d='M2 4L5 12L12 6L19 12L22 4L17 7L12 2L7 7L2 4Z' fill='%23d4af37'/%3E%3Cpath d='M4 17H20V20C20 21.1 19.1 22 18 22H6C4.9 22 4 21.1 4 20V17Z' fill='%23aa7c11'/%3E%3Crect x='6' y='14' width='12' height='3' rx='1.5' fill='%23ffffff'/%3E%3C/svg%3E">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #ca8a04;
            --primary-dark: #aa7c11;
            --secondary: #1e3a8a;
            --accent: #ca8a04;
            --success: #10b981;
            --danger: #ef4444;
            --dark: #0f172a;
            --light: #fdfbf7;
            --gradient: linear-gradient(135deg, #1e3a8a 0%, #090d16 100%);
            --gradient-gold: linear-gradient(135deg, #fef08a 0%, #d4af37 50%, #aa7c11 100%);
            --gradient-success: linear-gradient(135deg, #10b981 0%, #059669 100%);
            --gradient-danger: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            --gradient-purple: linear-gradient(135deg, #7c3aed 0%, #c084fc 100%);
            --sidebar-width: 260px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #fbf9f4;
            overflow-x: hidden;
        }

        /* Modern Navbar - Same as Landing Page */
        .admin-navbar {
            background: rgba(9, 13, 22, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            padding: 0.75rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1030;
            height: 70px;
            border-bottom: 1px solid rgba(212, 175, 55, 0.15);
        }

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            font-size: 1.3rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            background: var(--gradient);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.3rem;
            -webkit-text-fill-color: white;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
            animation: pulse 2s infinite;
            flex-shrink: 0;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .logout-btn {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            padding: 0.5rem 1.25rem;
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
            color: white;
        }

        /* Modern Sidebar */
        .admin-sidebar {
            width: var(--sidebar-width);
            background: white;
            border-right: 1px solid #e2e8f0;
            position: fixed;
            top: 70px;
            left: 0;
            bottom: 0;
            padding: 1.5rem 1rem;
            overflow-y: auto;
            z-index: 1020;
            transition: transform 0.3s ease;
        }

        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-item {
            margin-bottom: 0.5rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1.25rem;
            color: #475569;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.2s ease;
            position: relative;
        }

        .sidebar-link:hover {
            background: #f1f5f9;
            color: var(--primary);
        }

        .sidebar-link.active {
            background: var(--gradient-gold);
            color: #0f172a;
            box-shadow: 0 4px 15px rgba(202, 138, 4, 0.25);
            font-weight: 600;
        }

        .sidebar-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 70%;
            background: #0f172a;
            border-radius: 0 4px 4px 0;
        }

        .sidebar-link i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
            color: inherit;
        }

        .sidebar-link.active i {
            color: #0f172a !important;
            -webkit-text-fill-color: #0f172a !important;
        }

        /* Main Content Area */
        .admin-main {
            margin-left: var(--sidebar-width);
            padding: 1.5rem 2rem;
            min-height: calc(100vh - 70px);
        }

        /* Flash Messages */
        .alert {
            border: none;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideIn 0.3s ease;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border-left: 4px solid #22c55e;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Mobile Toggle */
        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.5rem;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .admin-sidebar {
                transform: translateX(-100%);
                box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            }
            .admin-sidebar.open {
                transform: translateX(0);
            }
            .admin-main {
                margin-left: 0;
            }
            .sidebar-toggle {
                display: block;
            }
            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.5);
                z-index: 1015;
            }
            .sidebar-overlay.active {
                display: block;
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        /* Profile Dropdown Styles */
        .admin-navbar .dropdown-toggle::after {
            display: none !important;
        }

        .admin-navbar .dropdown-menu {
            margin-top: 12px !important;
            animation: dropdownSlide 0.2s ease;
            overflow: hidden; /* ✅ Hover background ko box ke andar rakhega */
            padding: 8px; /* ✅ Items ke liye spacing */
        }

        @keyframes dropdownSlide {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Dropdown Items - Fixed hover styling */
        .admin-navbar .dropdown-item {
            font-size: 0.9rem;
            padding: 0.6rem 1rem !important;
            border-radius: 8px !important;
            margin: 2px 0 !important; /* ✅ Right side margin hata diya */
            transition: all 0.2s ease;
            position: relative; /* ✅ Background containment ke liye */
            overflow: hidden; /* ✅ Extra safety */
        }

        /* Hover effect - ab box ke bahar nahi jayega */
        .admin-navbar .dropdown-item:hover {
            background: var(--light) !important;
            transform: translateX(3px);
        }

        /* Active/Focus state */
        .admin-navbar .dropdown-item:active,
        .admin-navbar .dropdown-item:focus {
            background: var(--light) !important;
            color: var(--primary) !important;
        }

        /* Icons styling */
        .admin-navbar .dropdown-item i {
            width: 18px;
            text-align: center;
            flex-shrink: 0;
        }

        /* Danger/Logout item hover */
        .admin-navbar .dropdown-item.text-danger:hover {
            background: #fef2f2 !important;
            color: #dc2626 !important;
        }

        /* Dropdown header (Signed in as) */
        .admin-navbar .dropdown-header {
            padding: 0.5rem 1rem !important;
            margin: 0 !important;
            border-radius: 8px !important;
        }

        /* Custom card styling for the theme */
        .card {
            border-radius: 20px !important;
            border: 1px solid rgba(212, 175, 55, 0.15) !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04) !important;
            background: white !important;
            overflow: hidden;
        }

        .card-header {
            background: #090d16 !important;
            color: white !important;
            border-bottom: 1px solid rgba(212, 175, 55, 0.15) !important;
            padding: 1rem 1.5rem !important;
        }

        .card-header h5, .card-header h6, .card-header .card-title {
            margin: 0;
            color: #fef08a !important;
            font-weight: 600;
        }

        /* Buttons custom overrides */
        .btn-primary {
            background: var(--gradient-gold) !important;
            color: #0f172a !important;
            border: none !important;
            font-weight: 600 !important;
            box-shadow: 0 4px 15px rgba(202, 138, 4, 0.2) !important;
            transition: all 0.3s ease !important;
            border-radius: 30px !important;
            padding: 0.5rem 1.5rem !important;
        }

        .btn-primary:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 20px rgba(202, 138, 4, 0.35) !important;
            color: #0f172a !important;
        }

        .btn-outline-primary {
            border: 1.5px solid #ca8a04 !important;
            color: #ca8a04 !important;
            background: transparent !important;
            font-weight: 600 !important;
            border-radius: 30px !important;
            padding: 0.5rem 1.5rem !important;
            transition: all 0.3s ease !important;
        }

        .btn-outline-primary:hover {
            background: var(--gradient-gold) !important;
            color: #0f172a !important;
            border-color: transparent !important;
            transform: translateY(-2px) !important;
        }

        /* Forms styling */
        .form-control:focus, .form-select:focus {
            border-color: #ca8a04 !important;
            box-shadow: 0 0 0 3px rgba(202, 138, 4, 0.15) !important;
        }

        /* Tables styling */
        .table {
            border-color: #f2efe9 !important;
        }
        .table th {
            background: #f7f4eb !important;
            color: #0f172a !important;
            font-weight: 600 !important;
            border-bottom: 2px solid rgba(212, 175, 55, 0.15) !important;
        }
        .table td {
            vertical-align: middle !important;
        }

        /* Admin Layout Specific styles */
        .admin-sidebar {
            background: #090d16 !important;
            border-right: 1px solid rgba(212, 175, 55, 0.15) !important;
        }

        .sidebar-link {
            color: #94a3b8 !important;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.05) !important;
            color: #fef08a !important;
        }

        .sidebar-link.active {
            background: var(--gradient-gold) !important;
            color: #0f172a !important;
        }

        .sidebar-link.active i {
            color: #0f172a !important;
        }
    </style>
</head>
<body>

<!-- Embedded Gradients Definition -->
<svg style="width:0; height:0; position:absolute;" aria-hidden="true" focusable="false">
  <linearGradient id="goldGradLayout" x1="0%" y1="0%" x2="100%" y2="100%">
    <stop offset="0%" stop-color="#fef08a"/>
    <stop offset="50%" stop-color="#d4af37"/>
    <stop offset="100%" stop-color="#aa7c11"/>
  </linearGradient>
</svg>

<!-- Modern Navbar with Profile Dropdown -->
<nav class="admin-navbar navbar navbar-expand-lg">
    <div class="d-flex align-items-center w-100">
        <!-- Mobile Toggle -->
        <button class="sidebar-toggle me-2" id="sidebarToggle" aria-label="Toggle sidebar">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Logo -->
        <a class="admin-brand" href="/admin/dashboard" style="text-decoration: none; display: flex; align-items: center; gap: 10px;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 4px;">
                <path d="M2 4L5 12L12 6L19 12L22 4L17 7L12 2L7 7L2 4Z" fill="url(#goldGradLayout)"/>
                <path d="M4 17H20V20C20 21.1 19.1 22 18 22H6C4.9 22 4 21.1 4 20V17Z" fill="url(#goldGradLayout)" opacity="0.85"/>
                <rect x="6" y="14" width="12" height="3" rx="1.5" fill="white"/>
            </svg>
            <span style="font-weight: 700; color: white; background: none; -webkit-text-fill-color: white; font-size: 1.3rem;"><?= esc($settings['shop_name'] ?? 'Madni Photostat') ?></span>
        </a>

        <!-- Right Side: Profile Dropdown -->
        <div class="ms-auto d-flex align-items-center">
            <div class="dropdown">
                <button class="btn dropdown-toggle d-flex align-items-center gap-2 p-0"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        style="background: transparent; border: none;">

                    <!-- Admin Profile Picture -->
                    <img src="<?= !empty(session()->get('admin_profile')) ? '/uploads/admin/'.esc(session()->get('admin_profile')) : 'https://ui-avatars.com/api/?name='.urlencode(session()->get('admin_username') ?? 'Admin').'&background=2563eb&color=fff' ?>"
                         alt="Admin"
                         class="rounded-circle"
                         width="40"
                         height="40"
                         style="object-fit: cover; border: 2px solid white; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">

                    <span class="d-none d-sm-inline text-white fw-medium"><?= esc(session()->get('admin_username') ?? 'Admin') ?></span>
                    <i class="fas fa-chevron-down text-white small"></i>
                </button>

                <!-- Dropdown Menu -->
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="min-width: 200px; border-radius: 16px;">
                    <li class="px-3 py-2 border-bottom">
                        <small class="text-muted d-block">Signed in as</small>
                        <strong class="d-block text-dark"><?= esc(session()->get('admin_username') ?? 'Admin') ?></strong>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="/admin/settings">
                            <i class="fas fa-cog text-primary"></i>
                            <span>Settings</span>
                        </a>
                    </li>

                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger" href="/admin/logout">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- Sidebar Overlay (Mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Modern Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
    <ul class="sidebar-nav">
        <li class="sidebar-item">
            <a class="sidebar-link <?= uri_string() === 'admin/dashboard' ? 'active' : '' ?>" href="/admin/dashboard">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a class="sidebar-link <?= uri_string() === 'admin/settings' ? 'active' : '' ?>" href="/admin/settings">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a class="sidebar-link <?= uri_string() === 'admin/services' ? 'active' : '' ?>" href="/admin/services">
                <i class="fas fa-list"></i>
                <span>Services</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a class="sidebar-link <?= uri_string() === 'admin/gallery' ? 'active' : '' ?>" href="/admin/gallery">
                <i class="fas fa-images"></i>
                <span>Gallery</span>
            </a>
        </li>
    </ul>

    <!-- Sidebar Footer -->
    <div class="mt-auto pt-4 px-3">
        <div class="p-3 rounded-3" style="background: rgba(212, 175, 55, 0.08); border: 1px solid rgba(212, 175, 55, 0.15);">
            <small class="d-block mb-2" style="color: #fef08a; font-weight: 600;"><i class="far fa-lightbulb"></i> Quick Tip</small>
            <small class="d-block" style="color: #94a3b8; font-size: 0.8rem;">
                Use <strong>WebP</strong> images for faster loading!
            </small>
        </div>
    </div>
</aside>

<!-- Main Content -->
<main class="admin-main">
    <!-- Flash Messages -->
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i>
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i>
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Page Content -->
    <?= $this->renderSection('content') ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Mobile Sidebar Toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');

    function toggleSidebar() {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('active');
    }

    sidebarToggle?.addEventListener('click', toggleSidebar);
    overlay?.addEventListener('click', toggleSidebar);

    // Close sidebar when clicking a link (mobile)
    document.querySelectorAll('.sidebar-link').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 992) {
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
            }
        });
    });

    // Auto-hide alerts after 5 seconds
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Active link detection (fallback if PHP doesn't catch it)
    document.addEventListener('DOMContentLoaded', () => {
        const currentPath = window.location.pathname;
        document.querySelectorAll('.sidebar-link').forEach(link => {
            link.classList.remove('active');
            if (link.href.includes(currentPath)) {
                link.classList.add('active');
            }
        });
    });
</script>
</body>
</html>