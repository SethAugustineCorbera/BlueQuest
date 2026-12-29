<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Protect Our Oceans - Blue Quest Conservation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #F7F9FB;
            color: #1A1A1A;
            overflow-x: hidden;
            padding-top: 0;
            transition: background 0.3s ease, color 0.3s ease;
        }

        /* Dark Mode Styles */
        body.dark-mode {
            background: #0f1720;
            color: #E0E0E0;
        }

        body.dark-mode nav {
            background: #161b22;
            box-shadow: 0 2px 10px rgba(255, 255, 255, 0.05);
        }

        body.dark-mode .logo {
            color: #58a6ff;
        }

        body.dark-mode .nav-links a {
            color: #e6edf3;
        }

        body.dark-mode .nav-links a:hover {
            background: rgba(88, 166, 255, 0.1);
            color: #58a6ff;
        }

        body.dark-mode .nav-toggle {
            color: white;
        }

        body.dark-mode .section-title {
            color: #7dd3fc;
        }

        body.dark-mode .section-subtitle {
            color: #B0B7C3;
        }

        /* Theme Toggle Button */
        #theme-toggle {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid #0077B6;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            cursor: pointer;
            color: #0077B6;
            font-size: 20px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #theme-toggle:hover {
            transform: rotate(15deg) scale(1.05);
            background: rgba(255, 255, 255, 0.25);
        }


        nav.scrolled #theme-toggle {
            color: white;
        }

        body.dark-mode #theme-toggle {
            color: #58a6ff;
        }

        html {
            scroll-behavior: smooth;
        }

        /* Container for consistent width */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Section Header Styles */
        .section-header {
            text-align: center;
            margin-bottom: 70px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .section-subtitle {
            display: inline-block;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #0077B6;
            background: rgba(0, 119, 182, 0.1);
            padding: 8px 20px;
            border-radius: 30px;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 42px;
            font-weight: 800;
            color: #0A2E5C;
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .section-description {
            font-size: 18px;
            color: #5C677D;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* NAVBAR */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 13px 40px;
            background: #FFFFFF;
            box-shadow: 0 2px 10px rgba(0, 119, 182, 0.08);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        nav.scrolled {
            padding: 10px 40px;
            box-shadow: 0 4px 20px rgba(0, 119, 182, 0.12);
            background: #0077B6;
            backdrop-filter: blur(10px);
        }

        nav.scrolled .logo {
            color: #FFFFFF;
        }

        .logo {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #0077B6;
            text-decoration: none;
        }

        .nav-toggle {
            display: none;
            cursor: pointer;
            background: none;
            border: none;
            font-size: 24px;
            color: #0077B6;
        }

        nav.scrolled .nav-toggle {
            color: white;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            font-size: 16px;
            align-items: center;
        }

        .nav-links a {
            color: #0077B6;
            text-decoration: none;
            font-weight: 600;
            position: relative;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        nav.scrolled .nav-links a {
            color: #FFFFFF;

        }

        nav.scrolled #theme-toggle {
            color: #FFFFFF;

        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 3px;
            background: #0077B6;
            border-radius: 2px;
            transition: width 0.3s ease;
        }

        nav.scrolled .nav-links a::after {
            background: white;
        }

        .nav-links a:hover {
            color: #005f8d;
            background: rgba(0, 119, 182, 0.1);
        }

        nav.scrolled .nav-links a:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }

        .nav-links a:hover::after {
            width: 70%;
        }

        /* =============================================== */
        /* HERO SECTION - FIXED VIDEO */
        /* =============================================== */
        .hero-section {
            position: relative;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: linear-gradient(135deg, #0A2E5C 0%, #0077B6 100%);
        }

        .hero-video-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 40, 85, 0.7);
            z-index: 2;
        }

        /* FIXED VIDEO CONTAINER */
        .hero-video-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            overflow: hidden;
        }

        /* YouTube iframe styles for background video */
        .hero-video {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            min-width: 100%;
            min-height: 100%;
            width: 177.78vh;
            /* 16:9 aspect ratio */
            height: 56.25vw;
            /* 16:9 aspect ratio */
            object-fit: cover;
            z-index: 1;
            border: none;
        }

        /* Fallback background if video doesn't load */
        .hero-video-fallback {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #0A2E5C 0%, #0077B6 100%);
            z-index: 0;
        }

        .hero-content {
            position: relative;
            z-index: 3;
            text-align: center;
            color: white;
            max-width: 800px;
            padding: 0 20px;
        }

        .hero-title {
            font-size: 72px;
            font-weight: 900;
            margin-bottom: 20px;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            line-height: 1.1;
        }

        .hero-subtitle {
            font-size: 24px;
            font-weight: 500;
            margin-bottom: 40px;
            opacity: 0.9;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero-cta {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .btn-primary {
            padding: 18px 40px;
            font-size: 18px;
            font-weight: 700;
            border: none;
            border-radius: 50px;
            background: #FF7B54;
            color: #FFFFFF;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(255, 123, 84, 0.3);
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary:hover {
            background: #e66943;
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(255, 123, 84, 0.4);
        }

        .btn-secondary {
            padding: 18px 40px;
            font-size: 18px;
            font-weight: 700;
            border: 2px solid white;
            border-radius: 50px;
            background: transparent;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-secondary:hover {
            background: white;
            color: #0077B6;
            transform: translateY(-3px);
        }

        /* =============================================== */
        /* STATS TICKER - Redesigned */
        /* =============================================== */
        .stats-ticker-section {
            background: #0A2E5C;
            color: white;
            padding: 30px 0;
            position: relative;
            overflow: hidden;
        }

        .stats-ticker {
            display: flex;
            justify-content: space-around;
            align-items: center;
            flex-wrap: wrap;
            gap: 40px;
        }

        .stat-item {
            text-align: center;
            padding: 0 20px;
        }

        .stat-number {
            font-size: 42px;
            font-weight: 800;
            color: #7dd3fc;
            margin-bottom: 5px;
            line-height: 1;
        }

        .stat-label {
            font-size: 16px;
            font-weight: 500;
            opacity: 0.9;
            max-width: 200px;
            margin: 0 auto;
        }

        /* =============================================== */
        /* THREATS CAROUSEL - Redesigned */
        /* =============================================== */
        .threats-section {
            padding: 100px 0;
            background: #F8FAFD;
        }

        body.dark-mode .threats-section {
            background: #0f1720;
        }

        .threats-carousel {
            position: relative;
            max-width: 1000px;
            margin: 0 auto;
            overflow: hidden;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 119, 182, 0.15);
        }

        .carousel-track {
            display: flex;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .carousel-slide {
            min-width: 100%;
            position: relative;
            height: 500px;
        }

        .carousel-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .slide-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 50px;
            background: linear-gradient(to top, rgba(0, 40, 85, 0.95) 0%, transparent 100%);
            color: white;
            z-index: 2;
        }

        .slide-number {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 3px;
            margin-bottom: 15px;
            opacity: 0.7;
        }

        .slide-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 15px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .slide-description {
            font-size: 18px;
            line-height: 1.6;
            max-width: 700px;
            opacity: 0.9;
        }

        .carousel-nav {
            position: absolute;
            top: 50%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 0 20px;
            transform: translateY(-50%);
            z-index: 3;
        }

        .carousel-btn {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 10px 30px rgba(0, 119, 182, 0.15);
            transition: all 0.3s ease;
            color: #0077B6;
        }

        .carousel-btn:hover {
            background: #0077B6;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0, 119, 182, 0.25);
        }

        .carousel-dots {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 30px;
        }

        .carousel-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(0, 119, 182, 0.2);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .carousel-dot.active {
            background: #0077B6;
            width: 32px;
            border-radius: 6px;
        }

        /* =============================================== */
        /* SOLUTIONS SECTION - Redesigned */
        /* =============================================== */
        .solutions-section {
            padding: 100px 0;
            background: white;
        }

        body.dark-mode .solutions-section {
            background: #1a2635;
        }

        .solutions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .solution-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 40px -20px rgba(0, 119, 182, 0.1);
            border: 1px solid #E0E6ED;
            transition: all 0.4s ease;
            height: 100%;
        }

        body.dark-mode .solution-card {
            background: #2D3748;
            border-color: #4A5568;
        }

        .solution-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px -20px rgba(0, 119, 182, 0.2);
        }

        .solution-icon {
            height: 200px;
            background: linear-gradient(135deg, #0077B6 0%, #00B4D8 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 48px;
        }

        .solution-content {
            padding: 40px 30px;
            text-align: center;
        }

        .solution-title {
            font-size: 24px;
            font-weight: 700;
            color: #0A2E5C;
            margin-bottom: 15px;
        }

        body.dark-mode .solution-title {
            color: #E0E6ED;
        }

        .solution-description {
            font-size: 16px;
            color: #5C677D;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        body.dark-mode .solution-description {
            color: #B0B7C3;
        }

        .solution-btn {
            padding: 12px 32px;
            border: 2px solid #0077B6;
            border-radius: 50px;
            background: transparent;
            color: #0077B6;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .solution-btn:hover {
            background: #0077B6;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 119, 182, 0.2);
        }

        body.dark-mode .solution-btn {
            border-color: #58a6ff;
            color: #58a6ff;
        }

        body.dark-mode .solution-btn:hover {
            background: #58a6ff;
            color: #0d1117;
        }

        /* =============================================== */
        /* CALL TO ACTION SECTION */
        /* =============================================== */
        .cta-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #0A2E5C 0%, #0077B6 100%);
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        }

        .cta-title {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .cta-description {
            font-size: 20px;
            opacity: 0.9;
            max-width: 700px;
            margin: 0 auto 40px;
            line-height: 1.6;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* =============================================== */
        /* FOOTER - Redesigned */
        /* =============================================== */
        .footer-modern {
            background: #1A1A1A;
            color: #FFFFFF;
            padding: 80px 0 40px;
        }

        body.dark-mode .footer-modern {
            background: #0d1117;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 50px;
            max-width: 1400px;
            margin: 0 auto 60px;
            padding: 0 40px;
        }

        .footer-brand h2 {
            font-size: 28px;
            color: #00B4D8;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .footer-brand p {
            font-size: 16px;
            color: #E0E6ED;
            line-height: 1.6;
        }

        .footer-contact h3,
        .footer-social h3 {
            font-size: 18px;
            margin-bottom: 20px;
            color: #00B4D8;
            font-weight: 700;
        }

        .footer-contact ul {
            list-style: none;
        }

        .footer-contact ul li {
            margin-bottom: 12px;
            color: #E0E6ED;
            font-size: 16px;
        }

        .footer-social-icons {
            display: flex;
            gap: 16px;
            margin-top: 12px;
        }

        .footer-social-icons a {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 180, 216, 0.1);
            border: 2px solid #00B4D8;
            border-radius: 50%;
            color: #00B4D8;
            font-size: 18px;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .footer-social-icons a:hover {
            background: #00B4D8;
            color: #1A1A1A;
            transform: translateY(-4px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 40px;
            border-top: 1px solid rgba(224, 230, 237, 0.1);
            color: #E0E6ED;
            font-size: 15px;
        }

        /* =============================================== */
        /* RESPONSIVE DESIGN */
        /* =============================================== */
        @media (max-width: 1024px) {
            nav {
                padding: 15px 30px;
            }

            .hero-title {
                font-size: 56px;
            }

            .section-title {
                font-size: 36px;
            }

            .stats-ticker {
                gap: 30px;
            }

            .stat-number {
                font-size: 36px;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                position: absolute;
                top: 70px;
                left: 0;
                right: 0;
                background: linear-gradient(180deg, #0077B6 0%, #005f8d 100%);
                flex-direction: column;
                gap: 0;
                padding: 0;
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.3s ease;
                z-index: 999;
            }

            .nav-links.active {
                max-height: 400px;
                padding: 20px 0;
            }

            .nav-links a {
                width: 100%;
                text-align: center;
                padding: 15px 20px;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
            }

            .nav-links a:first-child {
                border-top: none;
            }

            .nav-toggle {
                display: block;
            }

            .hero-title {
                font-size: 42px;
            }

            .hero-subtitle {
                font-size: 20px;
            }

            .hero-cta {
                flex-direction: column;
                align-items: center;
            }

            .btn-primary,
            .btn-secondary {
                width: 100%;
                max-width: 300px;
                text-align: center;
            }

            .section-title {
                font-size: 32px;
            }

            .stats-ticker {
                flex-direction: column;
                gap: 30px;
            }

            .stat-item {
                padding: 0;
            }

            .solutions-grid {
                grid-template-columns: 1fr;
            }

            .carousel-slide {
                height: 400px;
            }

            .slide-content {
                padding: 30px;
            }

            .slide-title {
                font-size: 26px;
            }

            .cta-title {
                font-size: 36px;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
        }

        @media (max-width: 480px) {
            nav {
                padding: 12px 20px;
            }

            .hero-title {
                font-size: 36px;
            }

            .hero-subtitle {
                font-size: 18px;
            }

            .section-title {
                font-size: 28px;
            }

            .carousel-slide {
                height: 350px;
            }

            .slide-content {
                padding: 20px;
            }

            .slide-title {
                font-size: 22px;
            }

            .cta-title {
                font-size: 32px;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
                padding: 0 20px;
            }

            .nav-links a {
                color: white;
            }

            #theme-toggle {
                color: white;
            }
        }

        /* Video Loading Indicator - Updated for iframe */
        .video-loading {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 18px;
            z-index: 4;
            display: none;
        }

        .hero-video-container.loading .video-loading {
            display: block;
        }
    </style>
</head>

<body>
    <nav id="navbar">
        <div class="logo">SKAGTECH</div>
        <button class="nav-toggle" aria-label="Toggle navigation">☰</button>
        <div class="nav-links">
            <a href="/">Home</a>
            <a href="/#trivia">Trivia</a>
            <a href="/#aspects">Features</a>
            <a href="/#mission">Mission</a>
            <a href="/#contact">Contact</a>
            <a href="/protect">Protect</a>
            <button id="theme-toggle" type="button" @click="toggleTheme" aria-label="Toggle dark mode"
                title="Toggle Dark Mode"><i :class="themeIcon"></i></button>

        </div>
    </nav>

    <!-- =============================================== -->
    <!-- HERO SECTION WITH FIXED YOUTUBE VIDEO -->
    <!-- =============================================== -->
    <section class="hero-section" id="home">
        <!-- Video Container with YouTube iframe -->
        <div class="hero-video-container">
            <div class="video-loading">Loading ocean video...</div>
            <!-- YouTube iframe with autoplay, mute, loop, and no controls -->
            <iframe class="hero-video" id="heroVideo"
                src="https://www.youtube.com/embed/HQTUWK7CM-Y?autoplay=1&mute=1&loop=1&playlist=HQTUWK7CM-Y&controls=0&modestbranding=1&rel=0&showinfo=0&disablekb=1&playsinline=1"
                title="Ocean Conservation Video" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen>
            </iframe>
            <!-- Fallback background in case video doesn't load -->
            <div class="hero-video-fallback"></div>
        </div>

        <!-- Gradient Overlay -->
        <div class="hero-video-overlay"></div>

        <!-- Hero Content -->
        <div class="hero-content container">
            <h1 class="hero-title">Protect Our Oceans</h1>
            <p class="hero-subtitle">Join the global movement to preserve marine ecosystems and ensure a sustainable
                future for our planet's blue heart.</p>
            <div class="hero-cta">
                <a href="#solutions" class="btn-primary">Take Action Now</a>
                <a href="#threats" class="btn-secondary">Learn About Threats</a>
            </div>
        </div>
    </section>

    <!-- =============================================== -->
    <!-- STATS TICKER -->
    <!-- =============================================== -->
    <section class="stats-ticker-section">
        <div class="stats-ticker container">
            <div class="stat-item">
                <div class="stat-number">8M+</div>
                <div class="stat-label">Tons of plastic enter oceans yearly</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">90%</div>
                <div class="stat-label">Of coral reefs could vanish by 2050</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">1/3</div>
                <div class="stat-label">Of fish species are overfished</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">50%</div>
                <div class="stat-label">Of marine life lost in last 40 years</div>
            </div>
        </div>
    </section>

    <!-- =============================================== -->
    <!-- THREATS CAROUSEL -->
    <!-- =============================================== -->
    <section class="threats-section" id="threats">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle">Critical Threats</span>
                <h2 class="section-title">The Damage We've Done</h2>
                <p class="section-description">Major environmental threats harming marine ecosystems worldwide</p>
            </div>

            <div class="threats-carousel">
                <div class="carousel-track" id="carouselTrack">
                    <!-- Slide 1 -->
                    <div class="carousel-slide">
                        <img src="/images/protect/pollution.jpg" alt="Plastic Pollution">
                        <div class="slide-content">
                            <div class="slide-number">01</div>
                            <h3 class="slide-title">Plastic Pollution</h3>
                            <p class="slide-description">Over 8 million tons of plastic waste enter our oceans every
                                year, choking marine life and disrupting entire ecosystems. Microplastics have been
                                found in the deepest ocean trenches and most remote locations.</p>
                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="carousel-slide">
                        <img src="/images/protect/oil.jpg" alt="Oil Spill">
                        <div class="slide-content">
                            <div class="slide-number">02</div>
                            <h3 class="slide-title">Oil Spills & Pollution</h3>
                            <p class="slide-description">Major oil spills poison marine environments for decades,
                                destroying habitats and affecting coastal communities' livelihoods. Chemical runoff from
                                land further contaminates delicate marine ecosystems.</p>
                        </div>
                    </div>

                    <!-- Slide 3 -->
                    <div class="carousel-slide">
                        <img src="/images/protect/overfishing.jpg" alt="Overfishing">
                        <div class="slide-content">
                            <div class="slide-number">03</div>
                            <h3 class="slide-title">Overfishing</h3>
                            <p class="slide-description">Unsustainable fishing practices threaten marine biodiversity
                                and food security for billions. One-third of fish populations are harvested at
                                biologically unsustainable levels, risking collapse of entire fisheries.</p>
                        </div>
                    </div>

                    <!-- Slide 4 -->
                    <div class="carousel-slide">
                        <img src="/images/protect/habitatloss.jpg" alt="Habitat Loss">
                        <div class="slide-content">
                            <div class="slide-number">04</div>
                            <h3 class="slide-title">Habitat Destruction</h3>
                            <p class="slide-description">Coastal development, deep-sea mining, and coral bleaching
                                destroy critical marine habitats. Mangrove forests and seagrass beds—vital carbon sinks
                                and nurseries for marine life—are disappearing at alarming rates.</p>
                        </div>
                    </div>
                </div>

                <div class="carousel-nav">
                    <button class="carousel-btn prev-btn">‹</button>
                    <button class="carousel-btn next-btn">›</button>
                </div>

                <div class="carousel-dots">
                    <span class="carousel-dot active" data-index="0"></span>
                    <span class="carousel-dot" data-index="1"></span>
                    <span class="carousel-dot" data-index="2"></span>
                    <span class="carousel-dot" data-index="3"></span>
                </div>
            </div>
        </div>
    </section>

    <!-- =============================================== -->
    <!-- SOLUTIONS SECTION -->
    <!-- =============================================== -->
    <section class="solutions-section" id="solutions">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle">Take Action</span>
                <h2 class="section-title">How You Can Help</h2>
                <p class="section-description">Start creating meaningful change today with these actionable steps</p>
            </div>

            <div class="solutions-grid">
                <!-- Card 1 -->
                <div class="solution-card">
                    <div class="solution-icon">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <path d="M19 21l-7-5-7 5V5a2 2 0 012-2h10a2 2 0 012 2z" />
                            <path d="M12 3v18" />
                        </svg>
                    </div>
                    <div class="solution-content">
                        <h3 class="solution-title">Reduce Plastic Consumption</h3>
                        <p class="solution-description">Commit to a plastic-free lifestyle. Use reusable bags, bottles,
                            and containers. Support businesses that minimize packaging and participate in local
                            zero-waste initiatives.</p>
                        <a href="https://www.endplasticwaste.org/what-we-do/projects/plastic-flamingo-planks-of-promise"
                            target="_blank" class="solution-btn">Learn More</a>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="solution-card">
                    <div class="solution-icon">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <path d="M12 2v20" />
                            <path d="M2 12h20" />
                            <circle cx="12" cy="12" r="10" />
                        </svg>
                    </div>
                    <div class="solution-content">
                        <h3 class="solution-title">Join Coastal Cleanups</h3>
                        <p class="solution-description">Participate in regular beach and coastal cleanup drives. Every
                            piece of trash removed is one less threat to marine life. Organize or join events in your
                            community.</p>
                        <a href="https://www.meralcopowergen.com.ph/mgen-volunteers-collect-2200-kg-of-waste-in-coastal-cleanup-drives/"
                            target="_blank" class="solution-btn">Find Events</a>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="solution-card">
                    <div class="solution-icon">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" />
                            <path d="M13 8H7" />
                            <path d="M17 12H7" />
                        </svg>
                    </div>
                    <div class="solution-content">
                        <h3 class="solution-title">Spread Ocean Awareness</h3>
                        <p class="solution-description">Educate others about marine conservation. Share facts, support
                            ocean literacy programs, and use social media to amplify conservation messages. Knowledge
                            drives change.</p>
                        <a href="https://www.savephilippineseas.org/home" target="_blank" class="solution-btn">Share
                            Resources</a>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="solution-card">
                    <div class="solution-icon">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <path d="M22 11.08V12a10 10 0 11-5.93-9.14" />
                            <path d="M22 4L12 14.01l-3-3" />
                        </svg>
                    </div>
                    <div class="solution-content">
                        <h3 class="solution-title">Support Sustainable Seafood</h3>
                        <p class="solution-description">Choose sustainably sourced seafood. Look for MSC or ASC
                            certifications. Support local fisheries that use responsible practices and avoid endangered
                            species.</p>
                        <a href="https://www.worldwildlife.org/industries/sustainable-seafood" target="_blank"
                            class="solution-btn">Sustainable Guide</a>
                    </div>
                </div>

                <!-- Card 5 -->
                <div class="solution-card">
                    <div class="solution-icon">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M16 12l-4-4-4 4" />
                            <path d="M12 16V8" />
                        </svg>
                    </div>
                    <div class="solution-content">
                        <h3 class="solution-title">Advocate for Policy Change</h3>
                        <p class="solution-description">Support legislation that protects marine environments. Vote for
                            leaders who prioritize ocean conservation and advocate for marine protected areas and
                            pollution regulations.</p>
                        <a href="https://www.oceanconservancy.org/advocacy/" target="_blank" class="solution-btn">Take
                            Action</a>
                    </div>
                </div>

                <!-- Card 6 -->
                <div class="solution-card">
                    <div class="solution-icon">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <path d="M12 2v4" />
                            <path d="M12 18v4" />
                            <path d="M4.93 4.93l2.83 2.83" />
                            <path d="M16.24 16.24l2.83 2.83" />
                            <path d="M2 12h4" />
                            <path d="M18 12h4" />
                            <path d="M4.93 19.07l2.83-2.83" />
                            <path d="M16.24 7.76l2.83-2.83" />
                        </svg>
                    </div>
                    <div class="solution-content">
                        <h3 class="solution-title">Reduce Carbon Footprint</h3>
                        <p class="solution-description">Climate change threatens ocean health through acidification and
                            warming. Use renewable energy, reduce transportation emissions, and support climate action
                            initiatives.</p>
                        <a href="https://www.climate.gov/" target="_blank" class="solution-btn">Calculate Footprint</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =============================================== -->
    <!-- CALL TO ACTION SECTION -->
    <!-- =============================================== -->
    <section class="cta-section">
        <div class="container">
            <h2 class="cta-title">Join the Ocean Protection Movement</h2>
            <p class="cta-description">Every action counts. Whether you're reducing plastic, volunteering for cleanups,
                or spreading awareness, you're contributing to a healthier ocean for future generations.</p>
            <div class="cta-buttons">
                <a href="/" class="btn-primary">Explore Blue Quest</a>
                <a href="#threats" class="btn-secondary">Learn More About Threats</a>
            </div>
        </div>
    </section>

    <!-- =============================================== -->
    <!-- FOOTER -->
    <!-- =============================================== -->
    <footer class="footer-modern">
        <div class="footer-content">
            <div class="footer-brand">
                <h2>Blue Quest</h2>
                <p>Empowering ocean awareness and conservation through interactive education and community action.</p>
            </div>
            <div class="footer-contact">
                <h3>Contact</h3>
                <ul>
                    <li>📧 protect@bluequest.com</li>
                    <li>📱 +63 912 345 6789</li>
                    <li>📍 Manila, Philippines</li>
                </ul>
            </div>
            <div class="footer-social">
                <h3>Follow Our Mission</h3>
                <div class="footer-social-icons">
                    <a href="#" title="Facebook">f</a>
                    <a href="#" title="Instagram">📷</a>
                    <a href="#" title="Twitter">🐦</a>
                    <a href="#" title="YouTube">▶️</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; <span id="footer-year"></span> Blue Quest Ocean Protection Initiative. All rights reserved.
        </div>
    </footer>

    <!-- Vue Navbar Component -->
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script>
        const { createApp, ref, onMounted } = Vue;

        // Create navbar Vue app
        const navbarApp = createApp({
            setup() {
                const mobileMenu = ref(false);
                const isScrolled = ref(false);
                const themeIcon = ref('fa-solid fa-moon');


                // Theme management
                const applyTheme = () => {
                    const theme = localStorage.getItem('theme') || 'light';
                    const body = document.body;
                    const html = document.documentElement;

                    if (theme === 'dark') {
                        body.classList.add('dark-mode');
                        html.classList.add('dark');
                        themeIcon.value = 'fa-solid fa-sun';

                    } else {
                        body.classList.remove('dark-mode');
                        html.classList.remove('dark');
                        themeIcon.value = 'fa-solid fa-moon';

                    }
                };

                const toggleTheme = () => {
                    const currentTheme = localStorage.getItem('theme') || 'light';
                    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                    localStorage.setItem('theme', newTheme);
                    applyTheme();
                };

                const toggleMobileMenu = () => {
                    mobileMenu.value = !mobileMenu.value;
                    const navLinks = document.querySelector('.nav-links');
                    if (navLinks) {
                        navLinks.classList.toggle('active');
                    }
                };

                // Smooth scroll for anchor links
                const smoothScroll = (target) => {
                    const element = document.querySelector(target);
                    if (element) {
                        element.scrollIntoView({ behavior: 'smooth' });
                        mobileMenu.value = false;
                        const navLinks = document.querySelector('.nav-links');
                        if (navLinks) {
                            navLinks.classList.remove('active');
                        }
                    }
                };

                // Scroll detection
                const handleScroll = () => {
                    const navbar = document.getElementById('navbar');
                    if (navbar) {
                        if (window.scrollY > 50) {
                            navbar.classList.add('scrolled');
                            isScrolled.value = true;
                        } else {
                            navbar.classList.remove('scrolled');
                            isScrolled.value = false;
                        }
                    }
                };

                onMounted(() => {
                    applyTheme();
                    window.addEventListener('scroll', handleScroll);
                    handleScroll();

                    // Add click event to nav toggle button
                    const navToggle = document.querySelector('.nav-toggle');
                    if (navToggle) {
                        navToggle.addEventListener('click', toggleMobileMenu);
                    }

                    // Theme toggle is handled by Vue's @click on the button.
                    // We intentionally avoid adding a raw DOM click listener here to prevent duplicate calls.

                    // Close mobile menu when clicking on a link
                    const navLinks = document.querySelectorAll('.nav-links a');
                    navLinks.forEach(link => {
                        link.addEventListener('click', () => {
                            mobileMenu.value = false;
                            const navLinksEl = document.querySelector('.nav-links');
                            if (navLinksEl) {
                                navLinksEl.classList.remove('active');
                            }
                        });
                    });
                });

                return {
                    mobileMenu,
                    isScrolled,
                    themeIcon,
                    toggleTheme,
                    toggleMobileMenu,
                    smoothScroll,
                };
            }
        });

        // Mount navbar app
        const navbarEl = document.getElementById('navbar');
        if (navbarEl) {
            navbarApp.mount('#navbar');
        }
    </script>

    <script>
        // Carousel functionality
        document.addEventListener('DOMContentLoaded', function () {
            const carouselTrack = document.getElementById('carouselTrack');
            const slides = document.querySelectorAll('.carousel-slide');
            const dots = document.querySelectorAll('.carousel-dot');
            const prevBtn = document.querySelector('.prev-btn');
            const nextBtn = document.querySelector('.next-btn');
            let currentIndex = 0;
            let autoSlideInterval;

            function updateCarousel() {
                carouselTrack.style.transform = `translateX(-${currentIndex * 100}%)`;

                // Update dots
                dots.forEach((dot, index) => {
                    dot.classList.toggle('active', index === currentIndex);
                });
            }

            function nextSlide() {
                currentIndex = (currentIndex + 1) % slides.length;
                updateCarousel();
            }

            function prevSlide() {
                currentIndex = (currentIndex - 1 + slides.length) % slides.length;
                updateCarousel();
            }

            function goToSlide(index) {
                currentIndex = index;
                updateCarousel();
            }

            function startAutoSlide() {
                autoSlideInterval = setInterval(nextSlide, 5000);
            }

            function resetAutoSlide() {
                clearInterval(autoSlideInterval);
                startAutoSlide();
            }

            // Event listeners
            if (prevBtn) {
                prevBtn.addEventListener('click', () => {
                    prevSlide();
                    resetAutoSlide();
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', () => {
                    nextSlide();
                    resetAutoSlide();
                });
            }

            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    goToSlide(index);
                    resetAutoSlide();
                });
            });

            // Pause auto-slide on hover
            const carousel = document.querySelector('.threats-carousel');
            if (carousel) {
                carousel.addEventListener('mouseenter', () => {
                    clearInterval(autoSlideInterval);
                });

                carousel.addEventListener('mouseleave', () => {
                    startAutoSlide();
                });
            }

            // Initialize
            updateCarousel();
            startAutoSlide();

            // Set current year in footer
            const yearSpan = document.getElementById('footer-year');
            if (yearSpan) {
                yearSpan.textContent = new Date().getFullYear();
            }

            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;

                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // VIDEO FIX: YouTube iframe should autoplay automatically with the parameters in the src
            // The YouTube iframe will handle its own loading and autoplay
            const heroVideo = document.getElementById('heroVideo');
            const videoContainer = document.querySelector('.hero-video-container');

            // YouTube iframe API event listener
            if (heroVideo) {
                // Remove loading indicator after iframe loads
                heroVideo.addEventListener('load', function () {
                    if (videoContainer) {
                        videoContainer.classList.remove('loading');
                    }
                });

                // If iframe errors, hide loading indicator
                heroVideo.addEventListener('error', () => {
                    if (videoContainer) {
                        videoContainer.classList.remove('loading');
                    }
                    console.log('YouTube iframe failed to load, using fallback background');
                });
            }
        });
    </script>
</body>

</html>