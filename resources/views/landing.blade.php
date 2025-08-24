<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProManage - World-Class Project Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #FF7F33; /* Orange */
            --primary-dark: #e5722b;
            --secondary: #5AB1FF; /* Pale blue */
            --accent: #3a86ff;
            --dark: #1e293b;
            --darker: #0f172a;
            --light: #ffffff; /* Pure white */
            --gray: #64748b;
            --transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            --header-bg: rgba(255, 255, 255, 0.95); /* White header */
        }

        /* Dark mode variables */
        .dark-mode {
            --dark: #f1f5f9;
            --darker: #cbd5e1;
            --header-bg: rgba(30, 41, 59, 0.95);
            --light: #0f172a;
            --gray: #94a3b8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            color: var(--dark);
            background-color: #f8fafc; /* Light background */
            overflow-x: hidden;
            transition: var(--transition);
        }

        .dark-mode body {
            background-color: #0f172a;
        }

        /* Floating header with rounded ends */
        nav {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 95%;
            max-width: 1200px;
            padding: 1.2rem 2.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            transition: var(--transition);
            backdrop-filter: blur(10px);
            background: var(--header-bg);
            border-radius: 50px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .dark-mode nav {
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.3);
        }

        nav.scrolled {
            top: 10px;
            padding: 1rem 2.5rem;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .logo {
            font-size: 1rem;
            font-weight: 800;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .logo span {
            color: var(--primary);
        }

        .logo-icon {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
        }

        .nav-links a {
            color: var(--dark);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            position: relative;
            font-size: 0.95rem;
        }

        .nav-links a:after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: var(--transition);
        }

        .nav-links a:hover:after {
            width: 100%;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        .phone-number {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--dark);
            font-weight: 500;
            font-size: 0.9rem;
        }

        .theme-toggle {
            background: none;
            border: none;
            color: var(--dark);
            cursor: pointer;
            font-size: 1rem;
            width: 35px;
            height: 35px;
            border-radius: 30%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, 0.05);
            transition: var(--transition);
        }

        .dark-mode .theme-toggle {
            background: rgba(255, 255, 255, 0.1);
            color: var(--dark);
        }

        .theme-toggle:hover {
            background: rgba(0, 0, 0, 0.1);
            transform: rotate(15deg);
        }

        .dark-mode .theme-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .btn {
            padding: 0.8rem 1.8rem;
            border-radius: 50px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }

        .btn-login {
            background: transparent;
            color: var(--dark);
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .dark-mode .btn-login {
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-login:hover {
            background: rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
        }

        .dark-mode .btn-login:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .menu-toggle {
            display: none;
            flex-direction: column;
            gap: 5px;
            background: none;
            border: none;
            cursor: pointer;
        }

        .menu-toggle span {
            width: 25px;
            height: 3px;
            background: var(--dark);
            transition: var(--transition);
            border-radius: 3px;
        }

        /* Hero Section */
        .hero {
            position: relative;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
            padding-top: 100px;
        }

        .video-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
        }

        .hero-video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 1;
            transition: opacity 1s ease-in-out;
        }

        .video-controls {
            position: absolute;
            bottom: 30px;
            right: 30px;
            display: flex;
            gap: 10px;
            z-index: 10;
        }

        .video-btn {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: none;
            color: var(--dark);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .video-btn:hover {
            background: var(--primary);
            color: white;
            transform: scale(1.1);
        }

        .hero-content {
            max-width: 900px;
            padding: 2rem;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeUp 1s ease forwards 0.5s;
        }

        .hero-title {
            font-size: 3.8rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            color: var(--dark);
        }
        
        .hero-title span {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            font-size: 1.5rem;
            margin-bottom: 2.5rem;
            font-weight: 400;
            color: var(--light);
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 1.2rem 2.8rem;
            font-size: 1.1rem;
            box-shadow: 0 10px 30px rgba(255, 127, 51, 0.4);
            border: none;
        }

        .btn-primary:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 35px rgba(255, 127, 51, 0.5);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            color: var(--dark);
            padding: 1.2rem 2.8rem;
            font-size: 1.1rem;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .dark-mode .btn-secondary {
            background: rgba(15, 23, 42, 0.8);
            color: var(--dark);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 1);
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
        }

        .dark-mode .btn-secondary:hover {
            background: rgba(15, 23, 42, 1);
        }

        .btn-group {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            margin-top: 2rem;
        }

        /* Stats Section - Reduced Size */
        .stats {
            padding: 2.5rem 4%;
            background: white;
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 1.5rem;
            border-radius: 20px;
            margin: -50px auto 0;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);
            position: relative;
            z-index: 5;
            max-width: 1200px;
        }

        .dark-mode .stats {
            background: #1e293b;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        }

        .stat-item {
            text-align: center;
            opacity: 0;
            transform: translateY(20px);
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1.1rem;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Features Section */
        .features {
            padding: 8rem 5%;
            background: #f8fafc;
        }

        .dark-mode .features {
            background: #0f172a;
        }

        .section-title {
            text-align: center;
            font-size: 2.8rem;
            margin-bottom: 1rem;
            font-weight: 800;
            color: var(--dark);
        }
        
        .section-title span {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .section-subtitle {
            text-align: center;
            font-size: 1.2rem;
            color: var(--gray);
            max-width: 600px;
            margin: 0 auto 5rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2.5rem;
        }

        .feature-card {
            background: white;
            padding: 3rem 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: var(--transition);
            text-align: center;
            opacity: 0;
            transform: translateY(30px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .dark-mode .feature-card {
            background: #1e293b;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .feature-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
            border-color: rgba(255, 127, 51, 0.1);
        }

        .dark-mode .feature-card:hover {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            font-size: 2rem;
            color: white;
            transition: var(--transition);
        }

        .feature-card:hover .feature-icon {
            transform: rotate(15deg) scale(1.1);
        }

        .feature-title {
            font-size: 1.5rem;
            margin-bottom: 1.2rem;
            font-weight: 700;
            color: var(--dark);
        }

        .feature-desc {
            color: var(--gray);
            line-height: 1.6;
        }

        /* CTA Section */
        .cta {
            padding: 8rem 5%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            text-align: center;
            position: relative;
            overflow: hidden;
            border-radius: 30px;
            margin: 0 20px;
        }

        .cta::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="40" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }

        .cta-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .cta-title {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            color: white;
        }

        .cta-text {
            font-size: 1.3rem;
            margin-bottom: 2.5rem;
            opacity: 0.9;
            color: white;
        }

        /* Footer */
        footer {
            background: var(--darker);
            padding: 5rem 5% 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            margin-top: 5rem;
            color: white;
        }

        .footer-content {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-brand {
            flex: 1;
            min-width: 250px;
        }

        .footer-logo {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: white;
            text-decoration: none;
        }

        .footer-logo span {
            color: var(--primary);
        }

        .footer-desc {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 1.5rem;
            line-height: 1.6;
            max-width: 300px;
        }

        .social-links {
            display: flex;
            gap: 1rem;
        }

        .social-links a {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: var(--transition);
        }

        .social-links a:hover {
            background: var(--primary);
            transform: translateY(-5px);
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 3rem;
        }

        .footer-links-column h3 {
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
            color: white;
        }

        .footer-links-column a {
            display: block;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            margin-bottom: 0.8rem;
            transition: var(--transition);
        }

        .footer-links-column a:hover {
            color: var(--primary);
            transform: translateX(5px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            color: rgba(255, 255, 255, 0.7);
        }

        /* Animations */
        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-15px);
            }
        }

        .floating {
            animation: float 8s ease-in-out infinite;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .hero-title {
                font-size: 3rem;
            }
            
            .btn-group {
                flex-direction: column;
                align-items: center;
            }
            
            .phone-number {
                display: none;
            }
        }

        @media (max-width: 768px) {
            nav {
                width: 90%;
                padding: 1rem 1.5rem;
            }
            
            .menu-toggle {
                display: flex;
            }
            
            .nav-links {
                position: fixed;
                top: 90px;
                left: 50%;
                transform: translateX(-50%);
                width: 85%;
                flex-direction: column;
                background: var(--header-bg);
                padding: 2rem;
                gap: 1.5rem;
                border-radius: 20px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                clip-path: polygon(0 0, 100% 0, 100% 0, 0 0);
                transition: var(--transition);
            }
            
            .dark-mode .nav-links {
                background: #1e293b;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            }
            
            .nav-links.active {
                clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
            }
            
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.2rem;
            }
            
            .footer-content {
                flex-direction: column;
                gap: 2rem;
            }
            
            .footer-links {
                width: 100%;
                justify-content: space-between;
            }
            
            .video-controls {
                bottom: 20px;
                right: 20px;
            }
            
            .video-btn {
                width: 40px;
                height: 40px;
            }
            
            .stats {
                margin: -30px 15px 0 15px;
                padding: 3rem 5%;
            }
            
            .cta {
                margin: 0 15px;
                padding: 5rem 5%;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 2.2rem;
            }
            
            .section-title {
                font-size: 2.2rem;
            }
            
            .feature-card {
                padding: 2rem 1.5rem;
            }
            
            .cta-title {
                font-size: 2.2rem;
            }
            
            .cta-text {
                font-size: 1.1rem;
            }
            
            .stats {
                flex-direction: column;
                gap: 2.5rem;
            }
            
            .btn {
                padding: 1rem 1.5rem;
            }
            
            .btn-primary, .btn-secondary {
                padding: 1rem 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav id="navbar">
        <a href="#" class="logo">
            Pro<span>Manage</span>
        </a>
        
        <div class="nav-links">
            <a href="#">Home</a>
            <a href="#">About</a>
            <a href="#">Our Services</a>
            <a href="#">Contact Us</a>
            <a href="{{ route('login') }}">Login</a>
        </div>
        
        <div class="nav-actions">
            <div class="phone-number">
                <i class="fas fa-phone"></i>
                +255714540331
            </div>
            
            <button class="theme-toggle" id="theme-toggle">
                <i class="fas fa-moon"></i>
            </button>
            
            <button class="menu-toggle" id="menu-toggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="video-container">
            <video autoplay muted loop class="hero-video active" id="video1">
                <source src="{{ asset('videos/hero.mp4') }}" type="video/mp4">
            </video>
            <video autoplay muted loop class="hero-video" id="video2">
                <source src="{{ asset('videos/hero1.mp4') }}" type="video/mp4">
            </video>
            <video autoplay muted loop class="hero-video" id="video3">
                <source src="https://assets.mixkit.co/videos/preview/mixkit-abstract-digital-waves-988-large.mp4" type="video/mp4">
            </video>
        </div>
        
        <div class="video-controls">
            <button class="video-btn active" data-video="video1">
                <i class="fas fa-cloud"></i>
            </button>
            <button class="video-btn" data-video="video2">
                <i class="fas fa-city"></i>
            </button>
            <button class="video-btn" data-video="video3">
                <i class="fas fa-wave-square"></i>
            </button>
        </div>
        
        <div class="hero-content">
            <h1 class="hero-title">Organize Your Projects <span class="floating" style="display: inline-block;">Effortlessly</span></h1>
            <p class="hero-subtitle">Track, manage, and complete your projects with ease using our powerful yet simple project management tool</p>
            <div class="btn-group">
                <a href="{{ route('register') }}">
                    <button class="btn btn-primary">
                        <i class="fas fa-rocket"></i> Get Started Free
                    </button>
                </a>
                <button class="btn btn-secondary">
                    <i class="fas fa-play-circle"></i> Watch Demo
                </button>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="stat-item">
            <div class="stat-number" id="stat1">0</div>
            <div class="stat-label">Active Users</div>
        </div>
        
        <div class="stat-item">
            <div class="stat-number" id="stat2">0</div>
            <div class="stat-label">Projects Completed</div>
        </div>
        
        <div class="stat-item">
            <div class="stat-number" id="stat3">0</div>
            <div class="stat-label">5-Star Reviews</div>
        </div>
        
        <div class="stat-item">
            <div class="stat-number" id="stat4">0</div>
            <div class="stat-label">Countries Served</div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <h2 class="section-title">Our <span>Services</span></h2>
        <p class="section-subtitle">Everything you need to manage projects efficiently and boost your team's productivity</p>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#ff6b6b"/>
                                <stop offset="100%" style="stop-color:#ee5a52"/>
                            </linearGradient>
                            <filter id="shadow1">
                                <feDropShadow dx="0" dy="4" stdDeviation="3" flood-opacity="0.3"/>
                            </filter>
                        </defs>
                        <rect x="10" y="15" width="60" height="50" rx="8" fill="url(#grad1)" filter="url(#shadow1)"/>
                        <rect x="18" y="25" width="20" height="3" rx="1.5" fill="rgba(255,255,255,0.9)"/>
                        <rect x="18" y="32" width="35" height="3" rx="1.5" fill="rgba(255,255,255,0.7)"/>
                        <rect x="18" y="39" width="25" height="3" rx="1.5" fill="rgba(255,255,255,0.7)"/>
                        <rect x="18" y="46" width="30" height="3" rx="1.5" fill="rgba(255,255,255,0.7)"/>
                        <circle cx="50" cy="27" r="3" fill="rgba(255,255,255,0.9)"/>
                        <circle cx="58" cy="27" r="3" fill="rgba(255,255,255,0.9)"/>
                        <circle cx="50" cy="35" r="3" fill="rgba(255,255,255,0.7)"/>
                    </svg>
                </div>
                <h3 class="feature-title">Project Management</h3>
                <p class="feature-desc">Create, organize, and track multiple projects with intuitive dashboards and real-time updates.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="grad2" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#4ecdc4"/>
                                <stop offset="100%" style="stop-color:#44a08d"/>
                            </linearGradient>
                            <filter id="shadow2">
                                <feDropShadow dx="0" dy="4" stdDeviation="3" flood-opacity="0.3"/>
                            </filter>
                        </defs>
                        <rect x="15" y="20" width="50" height="40" rx="6" fill="url(#grad2)" filter="url(#shadow2)"/>
                        <polyline points="25,45 30,40 35,48 45,35 55,42" stroke="rgba(255,255,255,0.9)" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="25" cy="45" r="2" fill="rgba(255,255,255,0.9)"/>
                        <circle cx="30" cy="40" r="2" fill="rgba(255,255,255,0.9)"/>
                        <circle cx="35" cy="48" r="2" fill="rgba(255,255,255,0.9)"/>
                        <circle cx="45" cy="35" r="2" fill="rgba(255,255,255,0.9)"/>
                        <circle cx="55" cy="42" r="2" fill="rgba(255,255,255,0.9)"/>
                        <rect x="20" y="25" width="8" height="2" rx="1" fill="rgba(255,255,255,0.7)"/>
                        <rect x="30" y="25" width="12" height="2" rx="1" fill="rgba(255,255,255,0.7)"/>
                        <rect x="45" y="25" width="10" height="2" rx="1" fill="rgba(255,255,255,0.7)"/>
                    </svg>
                </div>
                <h3 class="feature-title">Progress Tracking</h3>
                <p class="feature-desc">Monitor your project progress with detailed analytics and visual reports to keep projects on schedule.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="grad3" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#45b7d1"/>
                                <stop offset="100%" style="stop-color:#2196f3"/>
                            </linearGradient>
                            <filter id="shadow3">
                                <feDropShadow dx="0" dy="4" stdDeviation="3" flood-opacity="0.3"/>
                            </filter>
                        </defs>
                        <circle cx="40" cy="30" r="12" fill="url(#grad3)" filter="url(#shadow3)"/>
                        <circle cx="25" cy="50" r="10" fill="url(#grad3)" filter="url(#shadow3)" opacity="0.8"/>
                        <circle cx="55" cy="50" r="10" fill="url(#grad3)" filter="url(#shadow3)" opacity="0.8"/>
                        <path d="M32 26 C32 26, 35 23, 40 23 C45 23, 48 26, 48 26" stroke="rgba(255,255,255,0.9)" stroke-width="2" fill="none"/>
                        <circle cx="37" cy="28" r="1.5" fill="rgba(255,255,255,0.9)"/>
                        <circle cx="43" cy="28" r="1.5" fill="rgba(255,255,255,0.9)"/>
                        <path d="M37 32 Q40 34 43 32" stroke="rgba(255,255,255,0.9)" stroke-width="2" fill="none"/>
                        <path d="M20 46 C20 46, 22 44, 25 44 C28 44, 30 46, 30 46" stroke="rgba(255,255,255,0.9)" stroke-width="1.5" fill="none"/>
                        <path d="M50 46 C50 46, 52 44, 55 44 C58 44, 60 46, 60 46" stroke="rgba(255,255,255,0.9)" stroke-width="1.5" fill="none"/>
                        <circle cx="23" cy="48" r="1" fill="rgba(255,255,255,0.9)"/>
                        <circle cx="27" cy="48" r="1" fill="rgba(255,255,255,0.9)"/>
                        <circle cx="53" cy="48" r="1" fill="rgba(255,255,255,0.9)"/>
                        <circle cx="57" cy="48" r="1" fill="rgba(255,255,255,0.9)"/>
                    </svg>
                </div>
                <h3 class="feature-title">Team Collaboration</h3>
                <p class="feature-desc">Work together seamlessly with real-time updates, comments, and file sharing for your entire team.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="grad4" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#96ceb4"/>
                                <stop offset="100%" style="stop-color:#85c1a5"/>
                            </linearGradient>
                            <filter id="shadow4">
                                <feDropShadow dx="0" dy="4" stdDeviation="3" flood-opacity="0.3"/>
                            </filter>
                        </defs>
                        <rect x="20" y="15" width="40" height="45" rx="6" fill="url(#grad4)" filter="url(#shadow4)"/>
                        <rect x="25" y="10" width="30" height="8" rx="4" fill="url(#grad4)" filter="url(#shadow4)"/>
                        <rect x="25" y="25" width="25" height="3" rx="1.5" fill="rgba(255,255,255,0.9)"/>
                        <rect x="25" y="32" width="20" height="3" rx="1.5" fill="rgba(255,255,255,0.7)"/>
                        <rect x="25" y="39" width="30" height="3" rx="1.5" fill="rgba(255,255,255,0.7)"/>
                        <rect x="25" y="46" width="15" height="3" rx="1.5" fill="rgba(255,255,255,0.7)"/>
                        <rect x="25" y="53" width="22" height="3" rx="1.5" fill="rgba(255,255,255,0.7)"/>
                        <circle cx="50" cy="26" r="2" fill="rgba(255,255,255,0.9)"/>
                        <rect x="47" y="31" width="6" height="3" rx="1.5" fill="rgba(255,0,0,0.8)"/>
                        <circle cx="45" cy="40" r="2" fill="rgba(0,255,100,0.8)"/>
                    </svg>
                </div>
                <h3 class="feature-title">Task Scheduling</h3>
                <p class="feature-desc">Schedule tasks, set deadlines, and receive automated reminders to stay on track.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="grad5" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#feca57"/>
                                <stop offset="100%" style="stop-color:#ff9f43"/>
                            </linearGradient>
                            <filter id="shadow5">
                                <feDropShadow dx="0" dy="4" stdDeviation="3" flood-opacity="0.3"/>
                            </filter>
                        </defs>
                        <rect x="15" y="20" width="50" height="35" rx="8" fill="url(#grad5)" filter="url(#shadow5)"/>
                        <rect x="20" y="25" width="15" height="10" rx="3" fill="rgba(255,255,255,0.9)"/>
                        <rect x="38" y="25" width="22" height="4" rx="2" fill="rgba(255,255,255,0.7)"/>
                        <rect x="38" y="31" width="18" height="4" rx="2" fill="rgba(255,255,255,0.7)"/>
                        <rect x="20" y="40" width="40" height="10" rx="3" fill="rgba(255,255,255,0.8)"/>
                        <circle cx="25" cy="30" r="3" fill="rgba(255,255,255,0.3)"/>
                        <rect x="23" y="43" width="34" height="2" rx="1" fill="rgba(0,0,0,0.2)"/>
                        <rect x="23" y="46" width="20" height="2" rx="1" fill="rgba(0,0,0,0.2)"/>
                        <circle cx="55" cy="45" r="3" fill="rgba(255,255,255,0.4)"/>
                    </svg>
                </div>
                <h3 class="feature-title">Custom Dashboards</h3>
                <p class="feature-desc">Personalize your workspace with customizable dashboards tailored to your workflow needs.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="grad6" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#ff9ff3"/>
                                <stop offset="100%" style="stop-color:#f093fb"/>
                            </linearGradient>
                            <filter id="shadow6">
                                <feDropShadow dx="0" dy="4" stdDeviation="3" flood-opacity="0.3"/>
                            </filter>
                        </defs>
                        <rect x="25" y="30" width="30" height="20" rx="6" fill="url(#grad6)" filter="url(#shadow6)"/>
                        <circle cx="20" cy="35" r="8" fill="url(#grad6)" filter="url(#shadow6)" opacity="0.8"/>
                        <circle cx="60" cy="45" r="8" fill="url(#grad6)" filter="url(#shadow6)" opacity="0.8"/>
                        <rect x="15" y="32" width="10" height="6" rx="2" fill="rgba(255,255,255,0.9)"/>
                        <rect x="55" y="42" width="10" height="6" rx="2" fill="rgba(255,255,255,0.9)"/>
                        <rect x="30" y="35" width="20" height="3" rx="1.5" fill="rgba(255,255,255,0.9)"/>
                        <rect x="30" y="40" width="15" height="3" rx="1.5" fill="rgba(255,255,255,0.7)"/>
                        <rect x="30" y="45" width="18" height="3" rx="1.5" fill="rgba(255,255,255,0.7)"/>
                        <path d="M28 35 L22 35" stroke="rgba(255,255,255,0.8)" stroke-width="2"/>
                        <path d="M52 40 L58 42" stroke="rgba(255,255,255,0.8)" stroke-width="2"/>
                        <circle cx="17" cy="33" r="1" fill="rgba(255,255,255,0.9)"/>
                        <circle cx="23" cy="33" r="1" fill="rgba(255,255,255,0.9)"/>
                        <circle cx="57" cy="43" r="1" fill="rgba(255,255,255,0.9)"/>
                        <circle cx="63" cy="43" r="1" fill="rgba(255,255,255,0.9)"/>
                    </svg>
                </div>
                <h3 class="feature-title">API Integration</h3>
                <p class="feature-desc">Connect with your favorite tools and services through our robust API and integrations.</p>
            </div>
        </div>

        <style>
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            padding: 0 1rem;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 2.5rem 2rem;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4, #feca57, #ff9ff3);
            background-size: 200% 100%;
            animation: gradientShift 3s ease-in-out infinite;
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 0%; }
            50% { background-position: 100% 0%; }
        }

        .feature-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            position: relative;
            transition: all 0.4s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .feature-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .feature-desc {
            color: #4a5568;
            line-height: 1.6;
            font-size: 1rem;
        }

        @media (max-width: 768px) {
            .features-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .feature-card {
                padding: 2rem 1.5rem;
            }
        }
        </style>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="cta-content">
            <h2 class="cta-title">Ready to Transform Your Workflow?</h2>
            <p class="cta-text">Join thousands of teams already using ProManage to streamline their projects and boost productivity</p>
            <button class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Sign Up Now
            </button>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-brand">
                <a href="#" class="footer-logo">
                    <i class="fas fa-tasks"></i> Pro<span>Manage</span>
                </a>
                <p class="footer-desc">The all-in-one project management solution for teams of all sizes. Streamline your workflow and boost productivity.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            
            <div class="footer-links">
                <div class="footer-links-column">
                    <h3>Product</h3>
                    <a href="#">Features</a>
                    <a href="#">Pricing</a>
                    <a href="#">Use Cases</a>
                    <a href="#">Integrations</a>
                </div>
                
                <div class="footer-links-column">
                    <h3>Company</h3>
                    <a href="#">About</a>
                    <a href="#">Careers</a>
                    <a href="#">Contact</a>
                    <a href="#">Press</a>
                </div>
                
                <div class="footer-links-column">
                    <h3>Support</h3>
                    <a href="#">Help Center</a>
                    <a href="#">Documentation</a>
                    <a href="#">Community</a>
                    <a href="#">Status</a>
                </div>
                
                <div class="footer-links-column">
                    <h3>Legal</h3>
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                    <a href="#">Security</a>
                    <a href="#">Compliance</a>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2023 ProManage. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // DOM Elements
        const body = document.body;
        const navbar = document.getElementById('navbar');
        const menuToggle = document.getElementById('menu-toggle');
        const navLinks = document.querySelector('.nav-links');
        const themeToggle = document.getElementById('theme-toggle');
        const videos = document.querySelectorAll('.hero-video');
        const videoButtons = document.querySelectorAll('.video-btn');
        const featureCards = document.querySelectorAll('.feature-card');
        const statItems = document.querySelectorAll('.stat-item');
        const statNumbers = [
            document.getElementById('stat1'),
            document.getElementById('stat2'),
            document.getElementById('stat3'),
            document.getElementById('stat4')
        ];
        
        // Final values for stats counter
        const statValues = [12500, 38500, 4700, 120];
        
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Mobile menu toggle
        menuToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            
            // Animate hamburger icon
            const spans = menuToggle.querySelectorAll('span');
            if (navLinks.classList.contains('active')) {
                spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
                spans[1].style.opacity = '0';
                spans[2].style.transform = 'rotate(-45deg) translate(7px, -6px)';
            } else {
                spans[0].style.transform = '';
                spans[1].style.opacity = '';
                spans[2].style.transform = '';
            }
        });
        
        // Theme toggle
        themeToggle.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            
            if (body.classList.contains('dark-mode')) {
                themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
                localStorage.setItem('theme', 'dark');
            } else {
                themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
                localStorage.setItem('theme', 'light');
            }
        });
        
        // Check for saved theme preference
        if (localStorage.getItem('theme') === 'dark') {
            body.classList.add('dark-mode');
            themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
        }
        
        // Video background switcher
        videoButtons.forEach(button => {
            button.addEventListener('click', () => {
                const videoId = button.getAttribute('data-video');
                
                // Remove active class from all videos and buttons
                videos.forEach(video => {
                    video.classList.remove('active');
                });
                videoButtons.forEach(btn => {
                    btn.classList.remove('active');
                    btn.style.background = 'rgba(255, 255, 255, 0.9)';
                    btn.style.color = 'var(--dark)';
                });
                
                // Add active class to selected video and button
                document.getElementById(videoId).classList.add('active');
                button.classList.add('active');
                button.style.background = 'var(--primary)';
                button.style.color = 'white';
            });
        });
        
        // Animate elements on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    
                    // If it's a stat item, animate the numbers
                    if (entry.target.classList.contains('stat-item')) {
                        const index = Array.from(statItems).indexOf(entry.target);
                        if (index !== -1) {
                            animateNumber(statNumbers[index], 0, statValues[index], 2000);
                        }
                    }
                    
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        // Observe elements
        featureCards.forEach(card => {
            observer.observe(card);
        });
        
        statItems.forEach(item => {
            observer.observe(item);
        });
        
        // Number animation function
        function animateNumber(element, start, end, duration) {
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                const value = Math.floor(progress * (end - start) + start);
                element.textContent = value.toLocaleString();
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                }
            };
            window.requestAnimationFrame(step);
        }
        
        // Parallax effect for hero section
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const heroSection = document.querySelector('.hero');
            const video = heroSection.querySelector('.hero-video.active');
            
            if (video && scrolled < window.innerHeight) {
                video.style.transform = `translateY(${scrolled * 0.5}px)`;
            }
        });
        
        // Initialize with first video button active
        document.querySelector('.video-btn[data-video="video1"]').style.background = 'var(--primary)';
        document.querySelector('.video-btn[data-video="video1"]').style.color = 'white';
    </script>
</body>
</html>