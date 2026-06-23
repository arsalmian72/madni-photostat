<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($settings['shop_name'] ?? 'Modern Photostat') ?></title>
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none'%3E%3Cpath d='M2 4L5 12L12 6L19 12L22 4L17 7L12 2L7 7L2 4Z' fill='%23d4af37'/%3E%3Cpath d='M4 17H20V20C20 21.1 19.1 22 18 22H6C4.9 22 4 21.1 4 20V17Z' fill='%23aa7c11'/%3E%3Crect x='6' y='14' width='12' height='3' rx='1.5' fill='%23ffffff'/%3E%3C/svg%3E">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1e3a8a;
            --primary-glow: rgba(30, 58, 138, 0.3);
            --primary-light: #3b82f6;
            --primary-dark: #0f172a;
            --secondary: #ca8a04;
            --secondary-glow: rgba(202, 138, 4, 0.25);
            --accent: #ca8a04;
            --dark: #090d16;
            --light: #fafaf9;
            --border-color: rgba(202, 138, 4, 0.15);
            --gradient: linear-gradient(135deg, #1e3a8a 0%, #ca8a04 100%);
            --gradient-royal: linear-gradient(135deg, #090d16 0%, #1e3a8a 100%);
            --gradient-gold: linear-gradient(135deg, #fef08a 0%, #d4af37 50%, #aa7c11 100%);
            --gradient-dark: linear-gradient(135deg, #070a13 0%, #0f172a 100%);
            --font-heading: 'Cormorant Garamond', serif;
            --font-subheading: 'Outfit', sans-serif;
            --font-body: 'Inter', sans-serif;
            
            --shadow-gold: 0 10px 30px rgba(202, 138, 4, 0.08);
            --shadow-gold-lg: 0 20px 50px rgba(202, 138, 4, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-body);
            background: var(--light);
            color: #57534e;
            overflow-x: hidden;
            line-height: 1.7;
        }

        h1, h2, h3, h4 {
            font-family: var(--font-heading);
            color: var(--dark);
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        h5, h6 {
            font-family: var(--font-subheading);
            color: var(--dark);
            font-weight: 600;
        }

        /* Modern Glassmorphic Royal Navbar */
        .navbar {
            background: rgba(7, 10, 19, 0.9) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.15);
            padding: 0.9rem 0;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            font-size: 1.7rem;
            font-family: var(--font-heading);
            background: var(--gradient-gold);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 0.5px;
        }

        .logo-icon {
            width: 44px;
            height: 44px;
            background: var(--gradient-gold);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0f172a;
            font-size: 1.3rem;
            -webkit-text-fill-color: #0f172a;
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.35);
            transition: all 0.3s ease;
        }

        .navbar-brand:hover .logo-icon {
            transform: rotate(15deg) scale(1.05);
            box-shadow: 0 8px 30px rgba(212, 175, 55, 0.5);
        }

        .nav-link {
            color: #cbd5e1 !important;
            font-family: var(--font-subheading);
            font-weight: 500;
            margin: 0 0.75rem;
            position: relative;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            padding: 0.5rem 0;
            letter-spacing: 0.5px;
        }

        .nav-link:hover, .nav-link.active {
            color: #fef08a !important;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gradient-gold);
            transition: width 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .nav-link:hover::after, .nav-link.active::after {
            width: 100%;
        }

        /* Hero Section */
        .hero {
            background: radial-gradient(circle at 10% 20%, rgba(30, 58, 138, 0.4) 0%, transparent 60%),
                        radial-gradient(circle at 90% 80%, rgba(202, 138, 4, 0.25) 0%, transparent 60%),
                        linear-gradient(135deg, #090e1a 0%, #060810 100%);
            color: white;
            padding: 200px 0 160px;
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid rgba(212, 175, 55, 0.15);
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(30, 58, 138, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(202, 138, 4, 0.2) 0%, transparent 50%);
            z-index: 1;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 100px;
            background: linear-gradient(to top, var(--light), transparent);
            z-index: 2;
        }

        .hero-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.05;
            background-image: radial-gradient(var(--secondary) 1.5px, transparent 1.5px);
            background-size: 32px 32px;
            z-index: 1;
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 3;
        }

        .hero h1 {
            font-size: 4.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.1;
            letter-spacing: 0.5px;
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .hero h1 span {
            background: var(--gradient-gold);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero p {
            font-size: 1.35rem;
            margin-bottom: 2.75rem;
            color: #e2e8f0;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            font-weight: 300;
            line-height: 1.8;
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.15s both;
        }

        .hero-btns {
            display: flex;
            gap: 1.25rem;
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.3s both;
        }

        /* Buttons */
        .btn-custom-primary {
            background: var(--gradient-gold);
            color: #0f172a !important;
            padding: 0.95rem 2.5rem;
            border-radius: 50px;
            font-family: var(--font-subheading);
            font-weight: 700;
            border: none;
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.3);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            letter-spacing: 0.5px;
        }

        .btn-custom-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(212, 175, 55, 0.5);
            background: linear-gradient(135deg, #ffffff 0%, #d4af37 100%);
        }

        .btn-custom-outline {
            background: rgba(255, 255, 255, 0.03);
            color: #fef08a !important;
            padding: 0.95rem 2.5rem;
            border-radius: 50px;
            font-family: var(--font-subheading);
            font-weight: 600;
            border: 1px solid rgba(212, 175, 55, 0.4);
            backdrop-filter: blur(5px);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            letter-spacing: 0.5px;
        }

        .btn-custom-outline:hover {
            background: rgba(212, 175, 55, 0.1);
            color: #ffffff !important;
            border-color: #fef08a;
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(212, 175, 55, 0.15);
        }

        /* Floating elements */
        .floating-icon {
            position: absolute;
            opacity: 0.18;
            z-index: 2;
            filter: drop-shadow(0 0 10px rgba(212, 175, 55, 0.25));
            animation: float 8s ease-in-out infinite;
            pointer-events: none;
        }

        .floating-icon:nth-child(1) { top: 22%; left: 8%; animation-delay: 0s; }
        .floating-icon:nth-child(2) { top: 48%; right: 10%; animation-delay: 2s; }
        .floating-icon:nth-child(3) { bottom: 22%; left: 12%; animation-delay: 4.5s; }
        .floating-icon:nth-child(4) { top: 15%; right: 25%; animation-delay: 6s; }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(12deg); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Features deck */
        .features-bar {
            background: white;
            padding: 2.5rem 2rem;
            box-shadow: 0 20px 50px rgba(202, 138, 4, 0.05);
            margin-top: -80px;
            position: relative;
            z-index: 10;
            border-radius: 24px;
            border: 1px solid rgba(212, 175, 55, 0.15);
        }

        .feature-item {
            text-align: center;
            padding: 1rem 1.5rem;
            transition: all 0.3s ease;
        }

        .feature-item i {
            font-size: 2.6rem;
            background: var(--gradient-gold);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1.25rem;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .feature-item:hover i {
            transform: scale(1.15) translateY(-3px);
        }

        .feature-item h5 {
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .feature-item p {
            color: #78716c;
            font-size: 0.95rem;
            margin: 0;
        }

        /* Badges */
        .section-badge {
            background: rgba(202, 138, 4, 0.06);
            color: var(--secondary);
            padding: 0.6rem 1.5rem;
            border-radius: 50px;
            font-family: var(--font-subheading);
            font-weight: 600;
            font-size: 0.8rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: 1px solid rgba(202, 138, 4, 0.2);
            margin-bottom: 1.5rem;
        }

        /* Testimonials Section */
        .testimonials-section {
            background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%) !important;
            color: #57534e !important;
            border-top: 1px solid rgba(202, 138, 4, 0.12);
            border-bottom: 1px solid rgba(202, 138, 4, 0.12);
        }

        .testimonials-section h2 {
            color: var(--dark) !important;
        }

        .testimonials-section p.text-muted {
            color: #78716c !important;
        }

        /* Testimonials Card Redesign */
        .testimonial-card {
            background: white !important;
            border-radius: 24px;
            padding: 2.5rem;
            height: 100%;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            border: 1px solid rgba(202, 138, 4, 0.15) !important;
            box-shadow: 0 10px 30px rgba(202, 138, 4, 0.04) !important;
            display: flex;
            flex-direction: column;
        }

        .testimonial-card::before {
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

        .testimonial-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 45px rgba(202, 138, 4, 0.15) !important;
            border-color: rgba(202, 138, 4, 0.35) !important;
        }

        .testimonial-card:hover::before {
            transform: scaleX(1);
        }

        .testimonial-card.featured {
            background: #ffffff !important;
            border: 1px solid rgba(202, 138, 4, 0.25) !important;
            box-shadow: 0 15px 35px rgba(202, 138, 4, 0.08) !important;
        }

        .testimonial-header {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid #f2efe9 !important;
        }

        .avatar-badge {
            position: relative;
            flex-shrink: 0;
        }

        .avatar-badge img {
            width: 65px;
            height: 65px;
            border: 3px solid white !important;
            box-shadow: 0 5px 15px rgba(202, 138, 4, 0.15);
            position: relative;
            z-index: 2;
        }

        .avatar-ring {
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            background: var(--gradient-gold);
            z-index: 1;
            opacity: 0.6;
        }

        .user-info h5 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            font-family: var(--font-subheading);
            color: var(--dark) !important;
        }

        .user-info small {
            color: #78716c !important;
        }

        .testimonial-body {
            position: relative;
            flex-grow: 1;
            margin-bottom: 1.5rem;
        }

        .quote-icon {
            font-size: 2.2rem;
            background: var(--gradient-gold);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            opacity: 0.12;
            position: absolute;
            top: -20px;
            left: -5px;
        }

        .testimonial-text {
            color: #44403c !important;
            font-size: 1.05rem;
            line-height: 1.8;
            position: relative;
            z-index: 2;
            padding-left: 1.25rem;
        }

        .testimonial-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #f2efe9 !important;
            padding-top: 1.25rem;
            color: #78716c !important;
        }

        .testimonial-footer small {
            color: #78716c !important;
        }

        .rating {
            color: #fbbf24 !important;
            font-size: 0.95rem;
        }

        .testimonial-card.compact {
            background: white !important;
            border: 1px solid rgba(202, 138, 4, 0.12) !important;
            padding: 1.75rem !important;
        }

        .testimonial-header.compact {
            display: flex !important;
            align-items: center !important;
            gap: 1rem !important;
            margin-bottom: 1rem !important;
            padding-bottom: 0.75rem !important;
            border-bottom: 1px solid #f2efe9 !important;
        }

        .testimonial-header.compact h6 {
            color: var(--dark) !important;
            font-family: var(--font-subheading);
            font-weight: 700;
        }

        .testimonial-header.compact img {
            border: 2px solid white !important;
        }

        .testimonial-body.compact {
            margin-bottom: 1rem !important;
        }

        .testimonial-body.compact .testimonial-text {
            font-size: 0.95rem !important;
            line-height: 1.6 !important;
            padding-left: 0 !important;
        }

        .testimonial-footer.compact {
            padding-top: 0.75rem !important;
            border-top: 1px solid #f2efe9 !important;
        }


        /* Why Choose Us Redesign */
        .why-choose-icon {
            width: 48px;
            height: 48px;
            background: rgba(202, 138, 4, 0.08);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--secondary);
            font-size: 1.3rem;
            transition: all 0.3s ease;
        }

        .d-flex:hover .why-choose-icon {
            background: var(--gradient-gold);
            color: #0f172a;
            transform: scale(1.1);
        }

        /* FAQ Redesign */
        .accordion-item {
            border: 1px solid rgba(202, 138, 4, 0.1) !important;
            margin-bottom: 1rem;
            border-radius: 16px !important;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.01);
            transition: all 0.3s ease;
        }

        .accordion-item:hover {
            box-shadow: var(--shadow-gold);
            border-color: rgba(202, 138, 4, 0.3) !important;
        }

        .accordion-button {
            padding: 1.35rem 1.5rem !important;
            font-weight: 600 !important;
            color: var(--dark) !important;
            background: white !important;
            box-shadow: none !important;
            transition: all 0.3s ease;
            font-family: var(--font-subheading);
            font-size: 1.05rem !important;
        }

        .accordion-button:not(.collapsed) {
            color: var(--secondary) !important;
            background: rgba(202, 138, 4, 0.02) !important;
        }

        .accordion-button::after {
            background-size: 1rem !important;
            transition: transform 0.3s ease;
        }

        .accordion-body {
            padding: 1.35rem 1.5rem !important;
            background: white;
            color: #57534e;
            font-size: 0.95rem;
            line-height: 1.7;
            border-top: 1px solid #f2efe9;
        }

        /* Premium Footer */
        footer {
            background: #070a13;
            color: #94a3b8;
            padding: 5.5rem 0 2rem;
            margin-top: 5rem;
            position: relative;
            overflow: hidden;
            border-top: 1px solid rgba(212, 175, 55, 0.15);
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 600px;
            height: 150px;
            background: radial-gradient(circle, rgba(202, 138, 4, 0.08) 0%, transparent 70%);
            z-index: 1;
        }

        .footer-content {
            position: relative;
            z-index: 2;
        }

        .footer-brand-col {
            padding-right: 1.5rem;
        }

        .footer-logo {
            font-size: 2.2rem;
            font-weight: 700;
            font-family: var(--font-heading);
            background: var(--gradient-gold);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1.25rem;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            letter-spacing: 0.5px;
        }

        .footer-title {
            color: white;
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
            font-family: var(--font-subheading);
        }

        .footer-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 35px;
            height: 2px;
            background: var(--gradient-gold);
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 0.85rem;
        }

        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95rem;
        }

        .footer-links a:hover {
            color: #fef08a;
            transform: translateX(4px);
        }

        .footer-contact-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }

        .footer-contact-item i {
            color: var(--secondary);
            margin-top: 5px;
            font-size: 1rem;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(212, 175, 55, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #cbd5e1;
            font-size: 1.05rem;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .social-links a:hover {
            background: var(--gradient-gold);
            border-color: transparent;
            transform: translateY(-4px);
            color: #0f172a;
            box-shadow: 0 8px 20px rgba(212, 175, 55, 0.35);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            margin-top: 4rem;
            padding-top: 2rem;
            font-size: 0.9rem;
            color: #64748b;
        }

        .footer-bottom a {
            color: var(--secondary);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-bottom a:hover {
            color: white;
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 2.75rem; }
            .hero p { font-size: 1.1rem; }
            .navbar-brand { font-size: 1.3rem; }
            .logo-icon { width: 38px; height: 38px; font-size: 1.15rem; }
            .floating-icon { display: none; }
        }
    </style>
</head>
<body>

<!-- Modern Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/">
            <div class="logo-icon" style="background: var(--gradient-gold) !important; padding: 6px;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M2 4L5 12L12 6L19 12L22 4L17 7L12 2L7 7L2 4Z" fill="#0f172a"/>
                    <path d="M4 17H20V20C20 21.1 19.1 22 18 22H6C4.9 22 4 21.1 4 20V17Z" fill="#0f172a" opacity="0.85"/>
                    <rect x="6" y="14" width="12" height="3" rx="1.5" fill="#0f172a"/>
                </svg>
            </div>
            <span><?= esc($settings['shop_name'] ?? 'Modern Photostat') ?></span>
        </a>
        <button class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="/gallery">Gallery</a></li>
                <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
            </ul>
            <a href="https://wa.me/<?= preg_replace('/\D/', '', $settings['phone'] ?? '923005226791') ?>"
               class="btn btn-custom-primary ms-lg-3 mt-3 mt-lg-0" style="padding: 0.5rem 1.5rem; font-size: 0.9rem;">
                <i class="fab fa-whatsapp"></i> Chat
            </a>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-pattern"></div>
    <div class="floating-icon">
        <!-- Photocopy/Stack SVG -->
        <svg width="54" height="54" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M16 12.9V17.1C16 20.25 14.7 21.5 11.55 21.5H6.45C3.3 21.5 2 20.25 2 17.1V12.9C2 9.75 3.3 8.5 6.45 8.5H11.55C14.7 8.5 16 9.75 16 12.9Z" stroke="url(#goldGrad)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M22 6.9V11.1C22 14.25 20.7 15.5 17.55 15.5H16V12.9C16 9.75 14.7 8.5 11.55 8.5H8.5V6.9C8.5 3.75 9.8 2.5 12.95 2.5H18.05C21.2 2.5 22.5 3.75 22.5 6.9Z" stroke="url(#goldGrad)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" opacity="0.5"/>
        </svg>
    </div>
    <div class="floating-icon">
        <!-- Photo Studio Camera SVG -->
        <svg width="54" height="54" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9 3H15L16.2 5H20C21.1 5 22 5.9 22 7V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V7C2 5.9 2.9 5 4 5H7.8L9 3Z" stroke="url(#goldGrad)" stroke-width="1.8" stroke-linejoin="round"/>
            <circle cx="12" cy="13" r="4" stroke="url(#goldGrad)" stroke-width="1.8"/>
            <circle cx="18" cy="8" r="1" fill="url(#goldGrad)"/>
        </svg>
    </div>
    <div class="floating-icon">
        <!-- ID Card SVG -->
        <svg width="54" height="54" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="3" y="4" width="18" height="16" rx="3" stroke="url(#goldGrad)" stroke-width="1.8"/>
            <circle cx="8" cy="10" r="2.5" stroke="url(#goldGrad)" stroke-width="1.8"/>
            <path d="M5 16C5 14 7 13.5 8 13.5C9 13.5 11 14 11 16" stroke="url(#goldGrad)" stroke-width="1.8" stroke-linecap="round"/>
            <line x1="14" y1="9" x2="18" y2="9" stroke="url(#goldGrad)" stroke-width="1.8" stroke-linecap="round"/>
            <line x1="14" y1="12" x2="18" y2="12" stroke="url(#goldGrad)" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
    </div>
    <div class="floating-icon">
        <!-- Print SVG -->
        <svg width="54" height="54" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7.25 7H16.75V4.25C16.75 3.56 16.19 3 15.5 3H8.5C7.81 3 7.25 3.56 7.25 4.25V7Z" stroke="url(#goldGrad)" stroke-width="1.8" stroke-linejoin="round"/>
            <path d="M19 7H5C3.9 7 3 7.9 3 9V15C3 15.55 3.45 16 4 16H7.25V19.75C7.25 20.44 7.81 21 8.5 21H15.5C16.19 21 16.75 20.44 16.75 19.75V16H20C20.55 16 21 15.55 21 15V9C21 7.9 20.1 7 19 7Z" stroke="url(#goldGrad)" stroke-width="1.8" stroke-linejoin="round"/>
            <circle cx="6" cy="10.5" r="1" fill="url(#goldGrad)"/>
        </svg>
    </div>

    <div class="container hero-content">
        <div class="row align-items-center g-5 text-start">
            <div class="col-lg-7">
                <span class="section-badge" style="border-color: rgba(202, 138, 4, 0.4); background: rgba(202, 138, 4, 0.08); color: #fef08a;">
                    <i class="fas fa-crown me-1"></i> Faisalabad's Premium Press
                </span>
                <h1>Your Trusted <span>Photostat & Printing</span> Partner</h1>
                <p>Professional printing, photocopying, and photo studio services in Faisalabad. Quality work, fast turnaround, and affordable prices guaranteed!</p>
                <div class="hero-btns">
                    <a href="/services" class="btn-custom-primary">
                        <i class="fas fa-list"></i> Our Services
                    </a>
                    <a href="tel:<?= preg_replace('/\D/', '', $settings['phone'] ?? '923005226791') ?>" class="btn-custom-outline">
                        <i class="fas fa-phone"></i> Call Now
                    </a>
                </div>
            </div>
            <div class="col-lg-5 text-center d-none d-lg-block">
                <svg class="img-fluid hero-illustration" width="450" height="400" viewBox="0 0 480 420" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <defs>
                    <linearGradient id="goldGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                      <stop offset="0%" stop-color="#fef08a"/>
                      <stop offset="50%" stop-color="#d4af37"/>
                      <stop offset="100%" stop-color="#aa7c11"/>
                    </linearGradient>
                    <linearGradient id="blueGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                      <stop offset="0%" stop-color="#3b82f6"/>
                      <stop offset="100%" stop-color="#1d4ed8"/>
                    </linearGradient>
                    <filter id="goldGlow" x="-20%" y="-20%" width="140%" height="140%">
                      <feGaussianBlur stdDeviation="8" result="blur" />
                      <feComposite in="SourceGraphic" in2="blur" operator="over" />
                    </filter>
                  </defs>
                  <!-- Background Glow Rings -->
                  <circle cx="240" cy="210" r="180" stroke="url(#goldGrad)" stroke-width="1" stroke-dasharray="4 8" opacity="0.2"/>
                  <circle cx="240" cy="210" r="140" stroke="url(#goldGrad)" stroke-width="1" opacity="0.12"/>
                  
                  <!-- Printing / Copy Machine Shape in Gold Lines -->
                  <g filter="url(#goldGlow)" opacity="0.9">
                    <!-- Printer/Copier Body -->
                    <rect x="130" y="150" width="220" height="150" rx="16" stroke="url(#goldGrad)" stroke-width="2.5" fill="rgba(13, 21, 39, 0.4)"/>
                    <rect x="150" y="130" width="180" height="20" rx="4" stroke="url(#goldGrad)" stroke-width="2.5" fill="rgba(13, 21, 39, 0.6)"/>
                    
                    <!-- Scanner ray -->
                    <line x1="160" y1="165" x2="320" y2="165" stroke="url(#blueGrad)" stroke-width="3" opacity="0.9">
                      <animate attributeName="x1" values="160;190;160" dur="3s" repeatCount="indefinite"/>
                      <animate attributeName="x2" values="320;290;320" dur="3s" repeatCount="indefinite"/>
                    </line>
                    
                    <!-- Paper feeding -->
                    <path d="M170,110 L310,110 L290,130 L190,130 Z" stroke="url(#goldGrad)" stroke-width="2" fill="rgba(212, 175, 55, 0.1)"/>
                    <path d="M190,90 L290,90 L280,110 L200,110 Z" stroke="url(#goldGrad)" stroke-width="1.5" stroke-dasharray="2 2" fill="none"/>
                    
                    <!-- Printed sheet ejecting (with print details) -->
                    <path d="M160,300 L320,300 L340,355 L140,355 Z" stroke="url(#goldGrad)" stroke-width="2" fill="rgba(13, 21, 39, 0.5)"/>
                    <!-- Flying glowing document -->
                    <path d="M180,315 L300,315 L310,345 L170,345 Z" fill="rgba(212, 175, 55, 0.2)" stroke="url(#goldGrad)" stroke-width="1"/>
                    <line x1="190" y1="325" x2="290" y2="325" stroke="url(#goldGrad)" stroke-width="1.5" opacity="0.7"/>
                    <line x1="200" y1="335" x2="280" y2="335" stroke="url(#goldGrad)" stroke-width="1.5" opacity="0.7"/>
                    
                    <!-- Buttons and controls -->
                    <circle cx="315" cy="190" r="8" stroke="url(#goldGrad)" stroke-width="2" fill="rgba(212, 175, 55, 0.2)"/>
                    <rect x="290" y="210" width="35" height="15" rx="3" stroke="url(#goldGrad)" stroke-width="1.5" fill="none"/>
                    <circle cx="300" cy="240" r="3" fill="#3b82f6"/>
                    <circle cx="310" cy="240" r="3" fill="#10b981"/>
                    <circle cx="320" cy="240" r="3" fill="#ef4444"/>
                    
                    <!-- Camera (Studio icon) -->
                    <g transform="translate(60, 220)">
                      <circle cx="50" cy="50" r="40" fill="rgba(9, 13, 22, 0.85)" stroke="url(#goldGrad)" stroke-width="2"/>
                      <rect x="25" y="35" width="50" height="30" rx="6" stroke="url(#goldGrad)" stroke-width="2" fill="none"/>
                      <path d="M40,35 L45,27 L55,27 L60,35 Z" stroke="url(#goldGrad)" stroke-width="2" fill="none"/>
                      <circle cx="50" cy="50" r="10" stroke="url(#goldGrad)" stroke-width="2" fill="rgba(212, 175, 55, 0.15)"/>
                      <!-- Small lens reflections -->
                      <circle cx="47" cy="47" r="2" fill="white" opacity="0.8"/>
                    </g>
                
                    <!-- Binding Badge (Comb Binder icon) -->
                    <g transform="translate(320, 80)">
                      <circle cx="40" cy="40" r="30" fill="rgba(9, 13, 22, 0.85)" stroke="url(#goldGrad)" stroke-width="2"/>
                      <rect x="25" y="20" width="30" height="40" rx="3" stroke="url(#goldGrad)" stroke-width="1.5" fill="none"/>
                      <line x1="20" y1="25" x2="26" y2="25" stroke="url(#goldGrad)" stroke-width="2.5"/>
                      <line x1="20" y1="32" x2="26" y2="32" stroke="url(#goldGrad)" stroke-width="2.5"/>
                      <line x1="20" y1="39" x2="26" y2="39" stroke="url(#goldGrad)" stroke-width="2.5"/>
                      <line x1="20" y1="46" x2="26" y2="46" stroke="url(#goldGrad)" stroke-width="2.5"/>
                      <line x1="20" y1="53" x2="26" y2="53" stroke="url(#goldGrad)" stroke-width="2.5"/>
                    </g>
                  </g>
                </svg>
            </div>
        </div>
    </div>
</section>


<!-- Features Bar -->
<div class="container">
    <div class="features-bar">
        <div class="row">
            <div class="col-md-3 col-6 feature-item">
                <i class="fas fa-bolt"></i>
                <h5>Fast Service</h5>
                <p>Quick Turnaround</p>
            </div>
            <div class="col-md-3 col-6 feature-item">
                <i class="fas fa-award"></i>
                <h5>Best Quality</h5>
                <p>Premium Output</p>
            </div>
            <div class="col-md-3 col-6 feature-item">
                <i class="fas fa-tag"></i>
                <h5>Affordable</h5>
                <p>Best Prices</p>
            </div>
            <div class="col-md-3 col-6 feature-item">
                <i class="fas fa-headset"></i>
                <h5>Support</h5>
                <p>24/7 Available</p>
            </div>
        </div>
    </div>
</div>

<?= $this->renderSection('content') ?>

<!-- 1. Testimonials Section - Modern Redesign -->
<section class="py-5 testimonials-section position-relative overflow-hidden" id="testimonials">
    <!-- Decorative Background Elements -->
    <div class="position-absolute top-0 start-0 opacity-10" style="font-size: 8rem; color: var(--primary); transform: translate(-30%, -10%);">
        <i class="fas fa-quote-left"></i>
    </div>
    <div class="position-absolute bottom-0 end-0 opacity-10" style="font-size: 8rem; color: var(--secondary); transform: translate(30%, 10%);">
        <i class="fas fa-quote-right"></i>
    </div>

    <div class="container position-relative" style="z-index: 2;">
        <!-- Section Header -->
        <div class="text-center mb-5">
            <span class="section-badge">
                <i class="fas fa-heart"></i> Testimonials
            </span>
            <h2 class="fw-bold display-6 mb-3">What Our Customers Say</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">
                Don't just take our word for it — hear from our satisfied clients across Faisalabad.
            </p>
        </div>

        <!-- Testimonials Grid - New Layout -->
        <div class="row g-4 align-items-stretch">

            <!-- Testimonial 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <div class="avatar-badge">
                            <img src="https://ui-avatars.com/api/?name=Ahmed+Khan&background=2563eb&color=fff&size=128"
                                 alt="Ahmed Khan" class="rounded-circle">
                            <div class="avatar-ring"></div>
                        </div>
                        <div class="user-info">
                            <h5 class="fw-bold mb-0">Ahmed Khan</h5>
                            <small class="text-muted">Student, UAF</small>
                        </div>
                    </div>

                    <div class="testimonial-body">
                        <i class="fas fa-quote-left quote-icon"></i>
                        <p class="testimonial-text">"Best photostat shop in Faisalabad! Fast service, clear prints, and very affordable. I always come here for my assignment printing. The staff is super helpful and they never miss a deadline!"</p>
                    </div>

                    <div class="testimonial-footer">
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <small class="text-muted"><i class="far fa-calendar me-1"></i> 2 weeks ago</small>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <div class="avatar-badge">
                            <img src="https://ui-avatars.com/api/?name=Fatima+Ali&background=06b6d4&color=fff&size=128"
                                 alt="Fatima Ali" class="rounded-circle">
                            <div class="avatar-ring"></div>
                        </div>
                        <div class="user-info">
                            <h5 class="fw-bold mb-0">Fatima Ali</h5>
                            <small class="text-muted">Business Owner</small>
                        </div>
                    </div>

                    <div class="testimonial-body">
                        <i class="fas fa-quote-left quote-icon"></i>
                        <p class="testimonial-text">"They printed 500 visiting cards for my business. Excellent quality, on-time delivery, and great customer support. Highly recommended!"</p>
                    </div>

                    <div class="testimonial-footer">
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <small class="text-muted"><i class="far fa-calendar me-1"></i> 1 week ago</small>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <div class="avatar-badge">
                            <img src="https://ui-avatars.com/api/?name=Usman+Raza&background=10b981&color=fff&size=128"
                                 alt="Usman Raza" class="rounded-circle">
                            <div class="avatar-ring"></div>
                        </div>
                        <div class="user-info">
                            <h5 class="fw-bold mb-0">Usman Raza</h5>
                            <small class="text-muted">Govt. Employee</small>
                        </div>
                    </div>

                    <div class="testimonial-body">
                        <i class="fas fa-quote-left quote-icon"></i>
                        <p class="testimonial-text">"Got my passport photos and document binding done here. Professional work and very helpful staff. Will definitely visit again!"</p>
                    </div>

                    <div class="testimonial-footer">
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <small class="text-muted"><i class="far fa-calendar me-1"></i> 3 days ago</small>
                    </div>
                </div>
            </div>

        </div>
        
        <!-- Optional: Share Experience CTA -->
        <div class="text-center mt-5">
            <a href="/contact" class="btn btn-outline-primary rounded-pill px-5 py-2">
                <i class="fas fa-comment me-2"></i>Share Your Experience
            </a>
        </div>
    </div>
</section>

<!-- 2. Why Choose Us Section -->
<section class="py-5 why-choose-section" style="background: #f8fafc; border-top: 1px solid rgba(202, 138, 4, 0.1); border-bottom: 1px solid rgba(202, 138, 4, 0.1);">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <!-- Left Side: Interactive Graphic Stack -->
            <div class="col-lg-5">
                <div class="position-relative">
                    <!-- Premium Framed Image -->
                    <div class="p-2 bg-white rounded-4 shadow-lg border border-1 border-warning position-relative" style="z-index: 2; transform: rotate(-1.5deg);">
                        <img src="/uploads/laser_printing_machine.jpg"
                             alt="Our Shop Interior"
                             class="img-fluid rounded-4"
                             style="object-fit: cover; height: 380px; width: 100%; display: block;">
                    </div>
                    
                    <!-- Floating Stat Badge 1 (Bottom Right) -->
                    <div class="position-absolute text-white rounded-4 shadow-2xl p-4 border border-2 border-warning text-center" 
                         style="bottom: -25px; right: -20px; z-index: 3; min-width: 170px; background: var(--gradient-dark) !important; transform: rotate(2deg);">
                        <span class="fs-1 fw-bold text-warning d-block" style="background: var(--gradient-gold); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-family: var(--font-subheading);">5000+</span>
                        <span class="text-uppercase tracking-wider small fw-semibold" style="font-size: 0.7rem; color: #94a3b8;">Happy Customers</span>
                    </div>

                    <!-- Floating Stat Badge 2 (Top Left) -->
                    <div class="position-absolute bg-white text-dark rounded-4 shadow-lg p-3 border border-1 border-warning d-flex align-items-center gap-2" 
                         style="top: -20px; left: -25px; z-index: 3; max-width: 220px; transform: rotate(-3deg);">
                        <div class="bg-warning rounded-3 p-2 text-dark d-flex align-items-center justify-content-center" style="background: var(--gradient-gold) !important; width: 38px; height: 38px;">
                            <i class="fas fa-certificate text-dark"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0" style="font-size: 0.85rem; color: #090d16;">100% Quality Seal</h6>
                            <small class="text-muted" style="font-size: 0.75rem;">Guaranteed Satisfaction</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Value Propositions Checklist -->
            <div class="col-lg-7">
                <span class="section-badge">
                    <i class="fas fa-crown"></i> Why Choose Madni Press
                </span>
                <h2 class="fw-bold display-6 mb-4" style="line-height: 1.2; color: var(--dark);">Uncompromising Quality, <br>Lightning Fast Delivery</h2>
                <p class="text-muted mb-4" style="font-size: 1.05rem;">
                    We are dedicated to offering Faisalabad's most reliable photocopying, design, laminating, and photo studio services. Here is what makes us special:
                </p>

                <!-- Value Checklist Grid -->
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="d-flex gap-3">
                            <div class="flex-shrink-0">
                                <div class="bg-warning rounded-3 d-flex align-items-center justify-content-center" style="background: var(--gradient-gold) !important; width: 44px; height: 44px; box-shadow: 0 5px 15px rgba(202, 138, 4, 0.2);">
                                    <i class="fas fa-bolt text-dark"></i>
                                </div>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1" style="color: #090d16; font-size: 1.05rem;">Same-Day Express</h6>
                                <p class="text-muted small mb-0" style="line-height: 1.5;">Walk in and walk out with your copies, binders, or studio photos in minutes.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex gap-3">
                            <div class="flex-shrink-0">
                                <div class="bg-warning rounded-3 d-flex align-items-center justify-content-center" style="background: var(--gradient-gold) !important; width: 44px; height: 44px; box-shadow: 0 5px 15px rgba(202, 138, 4, 0.2);">
                                    <i class="fas fa-medal text-dark"></i>
                                </div>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1" style="color: #090d16; font-size: 1.05rem;">Precision Prints</h6>
                                <p class="text-muted small mb-0" style="line-height: 1.5;">Sharp laser clarity, premium paper stocks, and high-opacity black copies.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex gap-3">
                            <div class="flex-shrink-0">
                                <div class="bg-warning rounded-3 d-flex align-items-center justify-content-center" style="background: var(--gradient-gold) !important; width: 44px; height: 44px; box-shadow: 0 5px 15px rgba(202, 138, 4, 0.2);">
                                    <i class="fas fa-wallet text-dark"></i>
                                </div>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1" style="color: #090d16; font-size: 1.05rem;">Affordable Rates</h6>
                                <p class="text-muted small mb-0" style="line-height: 1.5;">Competitive student rates and massive discounts on bulk printing projects.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex gap-3">
                            <div class="flex-shrink-0">
                                <div class="bg-warning rounded-3 d-flex align-items-center justify-content-center" style="background: var(--gradient-gold) !important; width: 44px; height: 44px; box-shadow: 0 5px 15px rgba(202, 138, 4, 0.2);">
                                    <i class="fas fa-headset text-dark"></i>
                                </div>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1" style="color: #090d16; font-size: 1.05rem;">Supportive Staff</h6>
                                <p class="text-muted small mb-0" style="line-height: 1.5;">Our staff assists in formatting documents, book layouts, and photo edits.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-2">
                    <a href="/contact" class="btn btn-primary mt-3 px-4 py-2 rounded-pill">
                        Contact Us Today <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. FAQ Section -->
<section class="py-5" style="background: #f1f5f9; border-top: 1px solid rgba(202, 138, 4, 0.15); border-bottom: 1px solid rgba(202, 138, 4, 0.15);">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-badge">
                <i class="fas fa-question-circle"></i> FAQs
            </span>
            <h2 class="fw-bold display-6 mb-3">Frequently Asked Questions</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">
                Got questions? We've got answers. Find quick solutions to common queries about our services.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    <!-- FAQ 1 -->
                    <div class="accordion-item border-0 shadow-sm mb-3 rounded-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                <i class="fas fa-print me-2 text-primary"></i> What services do you offer?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                We offer photocopying (B&W & color), document printing, photo studio services, ID card printing, PVC cards, visiting cards, document binding, lamination, and more. Visit our Services page for the complete list.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="accordion-item border-0 shadow-sm mb-3 rounded-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                <i class="fas fa-clock me-2 text-primary"></i> How fast can you complete my order?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                Most standard jobs like photocopying and passport photos are completed within 15-30 minutes. Larger orders like bulk printing or custom cards may take 24-48 hours. Urgent services are available — just ask!
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="accordion-item border-0 shadow-sm mb-3 rounded-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                <i class="fas fa-file-upload me-2 text-primary"></i> Can I send files via WhatsApp or email?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                Yes! You can send your documents via WhatsApp, email, or bring them on a USB drive. We accept PDF, DOC, JPG, PNG, and other common formats. Our team will confirm receipt and provide a quote.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="accordion-item border-0 shadow-sm mb-3 rounded-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                <i class="fas fa-map-marker-alt me-2 text-primary"></i> Where are you located?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                We're located at ATM Power Shop, Pithupura Road, Faisalabad. Easy to find and accessible by public transport. You can also contact us via phone or WhatsApp for directions.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Modern Footer -->
<footer>
    <div class="container">
        <div class="footer-content">
            <div class="row g-5">
                <!-- Column 1: Brand & Logo -->
                <div class="col-lg-4 col-md-6 footer-brand-col">
                    <a class="footer-logo" href="/">
                        <!-- Crown printer custom SVG icon -->
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 4L5 12L12 6L19 12L22 4L17 7L12 2L7 7L2 4Z" fill="url(#goldGrad)"/>
                            <path d="M4 17H20V20C20 21.1 19.1 22 18 22H6C4.9 22 4 21.1 4 20V17Z" fill="url(#goldGrad)" opacity="0.85"/>
                            <rect x="6" y="14" width="12" height="3" rx="1.5" fill="white"/>
                        </svg>
                        <span><?= esc($settings['shop_name'] ?? 'Madni Photostat') ?></span>
                    </a>
                    <p style="color: #94a3b8; line-height: 1.7; font-size: 0.95rem; margin-bottom: 1.5rem;">
                        Faisalabad's premier printing, copy center, and instant photography studio. Elevating documents and capturing memories with laser sharp precision since 2015.
                    </p>
                    <div class="social-links">
                        <a href="https://wa.me/<?= preg_replace('/\D/', '', $settings['phone'] ?? '923005226791') ?>" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                        <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="mailto:<?= esc($settings['email'] ?? 'info@madniphotostat.com') ?>" title="Email"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>

                <!-- Column 2: Our Services -->
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Our Services</h5>
                    <ul class="footer-links">
                        <li><a href="/services"><i class="fas fa-angle-right"></i> Ultra-HD Photocopying</a></li>
                        <li><a href="/services"><i class="fas fa-angle-right"></i> Laser Document Print</a></li>
                        <li><a href="/services"><i class="fas fa-angle-right"></i> Premium PVC Smart Cards</a></li>
                        <li><a href="/services"><i class="fas fa-angle-right"></i> Perfect Book Binding</a></li>
                        <li><a href="/services"><i class="fas fa-angle-right"></i> Instant Portrait Studio</a></li>
                    </ul>
                </div>

                <!-- Column 3: Quick Navigation -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="/"><i class="fas fa-angle-right"></i> Home</a></li>
                        <li><a href="/services"><i class="fas fa-angle-right"></i> Services</a></li>
                        <li><a href="/gallery"><i class="fas fa-angle-right"></i> Gallery</a></li>
                        <li><a href="/contact"><i class="fas fa-angle-right"></i> Contact Us</a></li>
                        <li><a href="/admin/login"><i class="fas fa-angle-right"></i> Admin Portal</a></li>
                    </ul>
                </div>

                <!-- Column 4: Contact & Hours -->
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Get In Touch</h5>
                    <div class="footer-contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?= esc($settings['address'] ?? 'ATM Power Shop, Pithupura Road, Faisalabad') ?></span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-phone"></i>
                        <span><?= esc($settings['phone'] ?? '0300-5226791') ?></span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-clock"></i>
                        <span>Mon - Sat: 9:00 AM - 9:00 PM<br>Sunday: Closed</span>
                    </div>
                </div>
            </div>

            <!-- Footer Bottom copyright -->
            <div class="footer-bottom text-center">
                <p class="mb-0">&copy; <?= date('Y') ?> <?= esc($settings['shop_name'] ?? 'Madni Photostat') ?>. All rights reserved. | Built with <i class="fas fa-heart text-danger"></i> for Faisalabad</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.style.padding = '0.6rem 0';
            navbar.style.boxShadow = '0 10px 30px rgba(0,0,0,0.2)';
            navbar.style.background = 'rgba(9, 13, 22, 0.95) !important';
        } else {
            navbar.style.padding = '0.85rem 0';
            navbar.style.boxShadow = '0 10px 30px rgba(0,0,0,0.05)';
            navbar.style.background = 'rgba(9, 13, 22, 0.85) !important';
        }
    });

    // Dynamic active class on navigation links
    document.addEventListener("DOMContentLoaded", function() {
        const currentPath = window.location.pathname;
        const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
        navLinks.forEach(link => {
            link.classList.remove('active');
            const href = link.getAttribute('href');
            if (href === currentPath || (currentPath === '/' && href === '/') || (currentPath === '' && href === '/')) {
                link.classList.add('active');
            }
        });
    });
</script>
</body>
</html>