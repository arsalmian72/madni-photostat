<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | <?= esc($settings['shop_name'] ?? 'Modern Photostat') ?></title>
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none'%3E%3Cpath d='M2 4L5 12L12 6L19 12L22 4L17 7L12 2L7 7L2 4Z' fill='%23d4af37'/%3E%3Cpath d='M4 17H20V20C20 21.1 19.1 22 18 22H6C4.9 22 4 21.1 4 20V17Z' fill='%23aa7c11'/%3E%3Crect x='6' y='14' width='12' height='3' rx='1.5' fill='%23ffffff'/%3E%3C/svg%3E">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #1e3a8a;
            --primary-glow: rgba(30, 58, 138, 0.35);
            --primary-dark: #0f172a;
            --secondary: #ca8a04;
            --gradient: linear-gradient(135deg, #1e3a8a 0%, #ca8a04 100%);
            --gradient-gold: linear-gradient(135deg, #fef08a 0%, #d4af37 50%, #aa7c11 100%);
            --gradient-dark: linear-gradient(135deg, #070a13 0%, #0f172a 100%);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: radial-gradient(circle at 15% 15%, rgba(30, 58, 138, 0.2) 0%, transparent 60%),
                        radial-gradient(circle at 85% 85%, rgba(202, 138, 4, 0.12) 0%, transparent 60%),
                        #070a13;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            overflow-x: hidden;
            position: relative;
        }

        /* Background Dot Pattern (Matches Hero Section) */
        .login-bg-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.04;
            background-image: radial-gradient(var(--secondary) 1.5px, transparent 1.5px);
            background-size: 32px 32px;
            z-index: 1;
            pointer-events: none;
        }

        /* Container Card */
        .login-container {
            max-width: 920px;
            width: 100%;
            background: white;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.35);
            border: 1px solid rgba(212, 175, 55, 0.15);
            display: flex;
            min-height: 540px;
            animation: cardSlideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes cardSlideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Banner Left Side */
        .login-banner {
            flex: 1.1;
            background: var(--gradient-dark);
            padding: 3.5rem 3rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            border-right: 1px solid rgba(212, 175, 55, 0.15);
            color: white;
        }

        .login-banner::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: radial-gradient(circle at 20% 20%, rgba(30, 58, 138, 0.25) 0%, transparent 60%);
            z-index: 1;
        }

        .banner-pattern {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            opacity: 0.05;
            background-image: radial-gradient(var(--secondary) 1.5px, transparent 1.5px);
            background-size: 24px 24px;
            z-index: 1;
        }

        .banner-content {
            position: relative;
            z-index: 2;
            margin-top: auto;
            margin-bottom: auto;
        }

        .banner-logo-wrapper {
            margin-bottom: 2rem;
        }

        .banner-logo {
            width: 72px;
            height: 72px;
            background: var(--gradient-gold);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.35);
        }

        .banner-title {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 2rem;
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .banner-title span {
            background: var(--gradient-gold);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .banner-desc {
            color: #94a3b8;
            font-size: 0.95rem;
            line-height: 1.6;
            font-weight: 300;
        }

        .banner-footer {
            position: relative;
            z-index: 2;
            font-size: 0.8rem;
            color: #64748b;
        }

        /* Form Right Side */
        .login-form-side {
            flex: 1.2;
            padding: 3.5rem 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
        }

        .form-header {
            margin-bottom: 2.25rem;
        }

        .form-header h3 {
            font-weight: 700;
            color: #090d16;
            font-size: 1.6rem;
            margin-bottom: 0.35rem;
        }

        .form-header p {
            color: #78716c;
            font-size: 0.9rem;
        }

        /* Form Elements */
        .form-label {
            font-weight: 600;
            color: #090d16;
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .input-icon-wrapper {
            position: relative;
        }

        .input-icon-wrapper i {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: #a8a29e;
            transition: color 0.3s ease;
        }

        .form-control {
            padding: 0.9rem 1.25rem 0.9rem 3rem !important;
            border: 1.5px solid #f2efe9 !important;
            border-radius: 14px !important;
            font-size: 0.95rem !important;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
            background: #fdfcfb !important;
            color: #44403c !important;
            width: 100%;
        }

        .form-control:focus {
            outline: none !important;
            border-color: var(--secondary) !important;
            background: white !important;
            box-shadow: 0 0 0 4px rgba(202, 138, 4, 0.1) !important;
        }

        .form-control:focus + i {
            color: var(--secondary);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            font-size: 0.85rem;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-check-input {
            width: 18px;
            height: 18px;
            border: 2px solid #d6d3d1;
            border-radius: 6px;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: var(--secondary);
            border-color: var(--secondary);
        }

        .form-check-label {
            color: #78716c;
            cursor: pointer;
            margin: 0;
        }

        .forgot-link {
            color: var(--secondary);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .forgot-link:hover {
            color: #854d0e;
        }

        /* Action Button */
        .login-btn {
            background: var(--gradient-gold) !important;
            color: #0f172a !important;
            border: none !important;
            padding: 1rem !important;
            border-radius: 50px !important;
            font-weight: 700 !important;
            font-size: 1rem !important;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 8px 20px rgba(202, 138, 4, 0.3) !important;
        }

        .login-btn:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 12px 25px rgba(202, 138, 4, 0.5) !important;
        }

        .login-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none !important;
        }

        .login-btn .spinner { display: none; }
        .login-btn.loading .btn-text { display: none; }
        .login-btn.loading .spinner { display: inline-block; }

        /* Alert Styles */
        .alert {
            border: none;
            border-radius: 14px;
            padding: 1rem;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: alertSlide 0.4s ease;
            margin-bottom: 1.5rem;
        }

        .alert-danger {
            background: #fff5f5;
            color: #c53030;
            border-left: 4px solid #f56565;
        }

        .alert-success {
            background: #f0fff4;
            color: #276749;
            border-left: 4px solid #48bb78;
        }

        /* Back to Site Link */
        .back-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #f2efe9;
        }

        .back-link a {
            color: #78716c;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s ease;
        }

        .back-link a:hover {
            color: var(--secondary);
        }

        .back-link a:hover i {
            transform: translateX(-3px);
        }

        /* Responsive Breakpoints */
        @media (max-width: 900px) {
            .login-container {
                max-width: 480px;
                flex-direction: column;
                min-height: auto;
            }
            .login-banner {
                display: none;
            }
            .login-form-side {
                padding: 3rem 2rem;
            }
        }

        /* Dark Mode Preferences */
        @media (prefers-color-scheme: dark) {
            .login-container {
                background: #0f172a;
                border-color: rgba(212, 175, 55, 0.25);
            }
            .login-form-side {
                background: #0f172a;
            }
            .form-header h3 {
                color: #f8fafc;
            }
            .form-header p {
                color: #94a3b8;
            }
            .form-label {
                color: #f8fafc;
            }
            .form-control {
                background: #1e293b !important;
                border-color: #334155 !important;
                color: #cbd5e1 !important;
            }
            .form-control:focus {
                background: #0f172a !important;
                border-color: var(--secondary) !important;
            }
            .form-check-label {
                color: #cbd5e1;
            }
            .back-link {
                border-top-color: #334155;
            }
            .back-link a {
                color: #cbd5e1;
            }
            .back-link a:hover {
                color: #fef08a;
            }
        }

        /* Floating background elements */
        .login-bg-icons .floating-svg-bg {
            position: absolute;
            opacity: 0.16;
            z-index: 1;
            filter: drop-shadow(0 0 15px rgba(212, 175, 55, 0.25));
            pointer-events: none;
        }

        .login-bg-icons .floating-svg-bg:nth-child(1) {
            top: 10%;
            left: 6%;
            animation: float-shape-1 14s ease-in-out infinite;
        }
        .login-bg-icons .floating-svg-bg:nth-child(2) {
            bottom: 12%;
            left: 8%;
            animation: float-shape-2 16s ease-in-out infinite;
        }
        .login-bg-icons .floating-svg-bg:nth-child(3) {
            top: 14%;
            right: 6%;
            animation: float-shape-3 12s ease-in-out infinite;
        }
        .login-bg-icons .floating-svg-bg:nth-child(4) {
            bottom: 15%;
            right: 8%;
            animation: float-shape-4 18s ease-in-out infinite;
        }

        @keyframes float-shape-1 {
            0%, 100% { transform: translateY(0px) rotate(0deg) scale(1); }
            50% { transform: translateY(-25px) rotate(8deg) scale(1.05); }
        }
        @keyframes float-shape-2 {
            0%, 100% { transform: translateY(0px) rotate(0deg) scale(1.05); }
            50% { transform: translateY(-35px) rotate(-12deg) scale(0.95); }
        }
        @keyframes float-shape-3 {
            0%, 100% { transform: translateY(0px) rotate(0deg) scale(0.95); }
            50% { transform: translateY(-30px) rotate(15deg) scale(1.1); }
        }
        @keyframes float-shape-4 {
            0%, 100% { transform: translateY(0px) rotate(0deg) scale(1); }
            50% { transform: translateY(-20px) rotate(-8deg) scale(1.05); }
        }
    </style>
</head>
<body>

<!-- Background Dot Pattern (Matches Hero Section) -->
<div class="login-bg-pattern"></div>

<!-- Embedded Gradients Definition -->
<svg style="width:0; height:0; position:absolute;" aria-hidden="true" focusable="false">
  <linearGradient id="goldGrad" x1="0%" y1="0%" x2="100%" y2="100%">
    <stop offset="0%" stop-color="#fef08a"/>
    <stop offset="50%" stop-color="#d4af37"/>
    <stop offset="100%" stop-color="#aa7c11"/>
  </linearGradient>
</svg>

<!-- Floating Background SVGs -->
<div class="login-bg-icons">
    <div class="floating-svg-bg">
        <!-- Copy Page SVG -->
        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M16 12.9V17.1C16 20.25 14.7 21.5 11.55 21.5H6.45C3.3 21.5 2 20.25 2 17.1V12.9C2 9.75 3.3 8.5 6.45 8.5H11.55C14.7 8.5 16 9.75 16 12.9Z" stroke="url(#goldGrad)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M22 6.9V11.1C22 14.25 20.7 15.5 17.55 15.5H16V12.9C16 9.75 14.7 8.5 11.55 8.5H8.5V6.9C8.5 3.75 9.8 2.5 12.95 2.5H18.05C21.2 2.5 22.5 3.75 22.5 6.9Z" stroke="url(#goldGrad)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" opacity="0.5"/>
        </svg>
    </div>
    <div class="floating-svg-bg">
        <!-- Camera SVG -->
        <svg width="70" height="70" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9 3H15L16.2 5H20C21.1 5 22 5.9 22 7V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V7C2 5.9 2.9 5 4 5H7.8L9 3Z" stroke="url(#goldGrad)" stroke-width="1.5" stroke-linejoin="round"/>
            <circle cx="12" cy="13" r="4" stroke="url(#goldGrad)" stroke-width="1.5"/>
            <circle cx="18" cy="8" r="1" fill="url(#goldGrad)"/>
        </svg>
    </div>
    <div class="floating-svg-bg">
        <!-- ID Card SVG -->
        <svg width="70" height="70" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="3" y="4" width="18" height="16" rx="3" stroke="url(#goldGrad)" stroke-width="1.5"/>
            <circle cx="8" cy="10" r="2.5" stroke="url(#goldGrad)" stroke-width="1.5"/>
            <path d="M5 16C5 14 7 13.5 8 13.5C9 13.5 11 14 11 16" stroke="url(#goldGrad)" stroke-width="1.5" stroke-linecap="round"/>
            <line x1="14" y1="9" x2="18" y2="9" stroke="url(#goldGrad)" stroke-width="1.5"/>
            <line x1="14" y1="12" x2="18" y2="12" stroke="url(#goldGrad)" stroke-width="1.5"/>
        </svg>
    </div>
    <div class="floating-svg-bg">
        <!-- Printer SVG -->
        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7.25 7H16.75V4.25C16.75 3.56 16.19 3 15.5 3H8.5C7.81 3 7.25 3.56 7.25 4.25V7Z" stroke="url(#goldGrad)" stroke-width="1.5" stroke-linejoin="round"/>
            <path d="M19 7H5C3.9 7 3 7.9 3 9V15C3 15.55 3.45 16 4 16H7.25V19.75C7.25 20.44 7.81 21 8.5 21H15.5C16.19 21 16.75 20.44 16.75 19.75V16H20C20.55 16 21 15.55 21 15V9C21 7.9 20.1 7 19 7Z" stroke="url(#goldGrad)" stroke-width="1.5" stroke-linejoin="round"/>
            <circle cx="6" cy="10.5" r="1" fill="url(#goldGrad)"/>
        </svg>
    </div>
</div>

<div class="login-container" style="position: relative; z-index: 2;">
    <!-- Left Column: Branding Banner (Hidden on Mobile) -->
    <div class="login-banner">
        <div class="banner-pattern"></div>
        
        <a class="footer-logo" href="/" style="text-decoration: none;">
            <!-- Crown SVG -->
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2 4L5 12L12 6L19 12L22 4L17 7L12 2L7 7L2 4Z" fill="url(#goldGrad)"/>
                <path d="M4 17H20V20C20 21.1 19.1 22 18 22H6C4.9 22 4 21.1 4 20V17Z" fill="url(#goldGrad)" opacity="0.85"/>
                <rect x="6" y="14" width="12" height="3" rx="1.5" fill="white"/>
            </svg>
            <span style="font-family: var(--font-heading); font-weight: 700; color: white; font-size: 1.5rem; margin-left: 10px;"><?= esc($settings['shop_name'] ?? 'Madni Photostat') ?></span>
        </a>

        <div class="banner-content">
            <div class="banner-logo-wrapper">
                <div class="banner-logo">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L2 7L12 12L22 7L12 2Z" fill="#0f172a"/>
                        <path d="M2 17L12 22L22 17" stroke="#0f172a" stroke-width="2" stroke-linejoin="round"/>
                        <path d="M2 12L12 17L22 12" stroke="#0f172a" stroke-width="2" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>
            <h1 class="banner-title">Welcome to the <br><span>Admin Portal</span></h1>
            <p class="banner-desc">Manage shop settings, adjust service details, view creative showcases in the gallery, and handle contact requests.</p>
        </div>

        <div class="banner-footer">
            <p class="mb-0">&copy; <?= date('Y') ?> <?= esc($settings['shop_name'] ?? 'Madni Photostat') ?>. All rights reserved.</p>
        </div>
    </div>

    <!-- Right Column: Login Form -->
    <div class="login-form-side">
        <div class="form-header">
            <h3>Admin Login</h3>
            <p>Enter credentials to access control panel</p>
        </div>

        <!-- Flash Messages -->
        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i>
                <div><?= session()->getFlashdata('error') ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i>
                <div><?= session()->getFlashdata('success') ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form id="loginForm" action="/admin/login/auth" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <div class="input-icon-wrapper">
                    <input type="text" class="form-control" id="username" name="username"
                           required autocomplete="username" placeholder="Enter username">
                    <i class="fas fa-user"></i>
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <div class="input-icon-wrapper">
                    <input type="password" class="form-control" id="password" name="password"
                           required autocomplete="current-password" placeholder="Enter password">
                    <i class="fas fa-lock"></i>
                </div>
            </div>

            <div class="form-options">
                <label class="form-check">
                    <input type="checkbox" class="form-check-input" id="remember">
                    <span class="form-check-label">Remember me</span>
                </label>
                <a href="#" class="forgot-link">Forgot password?</a>
            </div>

            <button type="submit" class="login-btn" id="loginBtn">
                <span class="btn-text"><i class="fas fa-sign-in-alt"></i> Login</span>
                <span class="spinner"><i class="fas fa-spinner fa-spin"></i></span>
            </button>
        </form>

        <!-- Back to Website -->
        <div class="back-link">
            <a href="/">
                <i class="fas fa-arrow-left"></i> Back to Website
            </a>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Login Script -->
<script>
    document.getElementById('loginForm')?.addEventListener('submit', function(e) {
        const btn = document.getElementById('loginBtn');
        btn.classList.add('loading');
        btn.disabled = true;
        setTimeout(() => {
            btn.classList.remove('loading');
            btn.disabled = false;
        }, 5000);
    });

    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
</script>
</body>
</html>