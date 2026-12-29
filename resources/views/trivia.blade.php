<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ocean Trivia & Education | Blue Quest</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --primary: #0077B6;
            --primary-dark: #005f8d;
            --secondary: #00B4D8;
            --accent: #FF7B54;
            --accent-dark: #e66943;
            --light-bg: #f0f9fc;
            --white: #ffffff;
            --text-dark: #023047;
            --text-light: #64748b;
            --card-bg: #ffffff;
            --border-color: rgba(0, 180, 216, 0.15);
            --shadow: 0 10px 30px rgba(0, 119, 182, 0.1);
            --shadow-hover: 0 20px 50px rgba(0, 119, 182, 0.15);
            --radius: 16px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body.dark-mode {
            --primary: #58a6ff;
            --primary-dark: #0077B6;
            --secondary: #7dd3fc;
            --accent: #FF7B54;
            --light-bg: #0d1117;
            --white: #161b22;
            --text-dark: #e6edf3;
            --text-light: #8b949e;
            --card-bg: #1a2635;
            --border-color: rgba(88, 166, 255, 0.15);
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            --shadow-hover: 0 20px 50px rgba(0, 0, 0, 0.4);
        }

        html,
        body {
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            background: #ffffff;
            color: #1e293b;
            overflow-x: hidden;
            transition: background 0.3s ease, color 0.3s ease;
        }

        /* ======== NAVBAR ======== */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 60px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
            box-shadow: 0 4px 20px rgba(0, 119, 182, 0.15);
            transition: var(--transition);
            z-index: 1000;
        }

        nav.scrolled {
            background: linear-gradient(90deg, var(--primary-dark) 0%, var(--primary) 100%);
            box-shadow: 0 6px 30px rgba(0, 119, 182, 0.25);
            padding: 12px 60px;
        }

        .logo {
            font-family: 'Poppins', sans-serif;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 1.2px;
            color: var(--white);
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logo i {
            color: var(--accent);
        }

        .nav-toggle {
            display: none;
            background: transparent;
            border: none;
            font-size: 26px;
            color: var(--white);
            cursor: pointer;
            transition: var(--transition);
        }

        .nav-toggle:hover {
            transform: scale(1.1);
        }

        .nav-links {
            display: flex;
            gap: 40px;
            font-size: 16px;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        .nav-links a {
            color: var(--white);
            text-decoration: none;
            font-weight: 600;
            position: relative;
            padding: 8px 16px;
            border-radius: 8px;
            transition: var(--transition);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 3px;
            background: var(--accent);
            border-radius: 2px;
            transition: width 0.3s ease;
        }

        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .nav-links a:hover::after {
            width: 80%;
        }

        .settings-menu {
            position: relative;
            display: flex;
            gap: 12px;
            align-items: center;
        }

        #settingsBtn {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 10px 18px;
            border-radius: 10px;
            cursor: pointer;
            color: var(--white);
            font-weight: 600;
            font-size: 15px;
            transition: var(--transition);
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        #settingsBtn:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        #theme-toggle {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            width: 48px;
            height: 48px;
            border-radius: 50%;
            cursor: pointer;
            color: var(--white);
            font-size: 20px;
            transition: var(--transition);
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #theme-toggle:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px) rotate(15deg);
        }

        #settingsDropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 60px;
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            min-width: 180px;
            overflow: hidden;
            animation: slideDown 0.3s ease;
            z-index: 1001;
        }

        body.dark-mode #settingsDropdown {
            background: var(--card-bg);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #settingsDropdown a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 20px;
            text-decoration: none;
            transition: var(--transition);
            font-weight: 500;
            font-size: 15px;
            color: var(--text-dark);
            border-bottom: 1px solid var(--border-color);
        }

        body.dark-mode #settingsDropdown a {
            color: var(--text-dark);
        }

        #settingsDropdown a:last-child {
            border-bottom: none;
            color: #ef4444;
        }

        body.dark-mode #settingsDropdown a:last-child {
            color: #ff6b6b;
        }

        #settingsDropdown a:hover {
            background: rgba(0, 119, 182, 0.08);
        }

        body.dark-mode #settingsDropdown a:hover {
            background: rgba(88, 166, 255, 0.1);
        }

        body.dark-mode .nav-links a:hover {
            background: rgba(88, 166, 255, 0.1);
            color: #000000;
        }

        body {
            padding-top: 88px;
        }

        /* ------------------------------------------------------------------ */
        /* HERO SECTION (ORIGINAL - KEPT AS IS) */
        /* ------------------------------------------------------------------ */
        .hero-section {
            padding: 80px 20px 60px;
            margin-top: -55px;
        }

        .hero-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #0077B6;
            text-align: center;
            margin-bottom: 2rem;
            text-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            line-height: 1.2;
        }

        .video-container {
            max-width: 1000px;
            margin: 0 auto;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
            border: 4px solid rgba(255, 255, 255, 0.9);
            aspect-ratio: 16/9;
            margin-top: -10px;
        }

        .hero-description {
            max-width: 900px;
            margin: 2.5rem auto 0;
            text-align: center;
            font-size: 1.125rem;
            color: #ffffff;
            line-height: 1.7;
            font-weight: 500;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        /* ------------------------------------------------------------------ */
        /* SECTION HEADERS (NEW - NatGeo Style) */
        /* ------------------------------------------------------------------ */
        .section-header {
            text-align: center;
            padding: 80px 40px 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            font-size: 3.5rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: var(--accent);
        }

        .section-subtitle {
            font-size: 1.25rem;
            color: #64748b;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.7;
        }

        /* ------------------------------------------------------------------ */
        /* TRIVIA CAROUSEL - NatGeo Card Style */
        /* ------------------------------------------------------------------ */
        .trivia-section {
            background: #f8fafc;
            padding: 60px 20px 100px;
        }

        .swiper {
            padding: 20px 0 60px;
        }

        .trivia-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            height: 500px;
            display: flex;
            flex-direction: column;
        }

        .trivia-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .trivia-image {
            height: 250px;
            width: 100%;
            object-fit: cover;
        }

        .trivia-content {
            padding: 30px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .trivia-tag {
            display: inline-block;
            background: var(--primary);
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            align-self: flex-start;
        }

        .trivia-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .trivia-text {
            color: #64748b;
            line-height: 1.7;
            margin-bottom: 20px;
            flex: 1;
        }

        .trivia-meta {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--deep-teal);
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* ------------------------------------------------------------------ */
        /* SPECIES SPOTLIGHT - Scientific Presentation */
        /* ------------------------------------------------------------------ */
        .species-section {
            padding: 80px 40px;
            background: white;
        }

        .species-grid {
            max-width: 1400px;
            margin: 60px auto 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
        }

        .species-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
        }

        .species-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }

        .species-image {
            height: 250px;
            width: 100%;
            object-fit: cover;
        }

        .species-content {
            padding: 30px;
        }

        .species-name {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .species-scientific {
            font-size: 1rem;
            color: var(--earth-brown);
            font-style: italic;
            margin-bottom: 20px;
        }

        .species-description {
            color: #475569;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .species-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        .species-stat {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            background: var(--secondary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }

        .stat-info h4 {
            font-size: 0.85rem;
            color: #64748b;
            font-weight: 500;
            margin-bottom: 4px;
        }

        .stat-info p {
            font-size: 1rem;
            font-weight: 600;
            color: #1e293b;
        }

        /* ------------------------------------------------------------------ */
        /* THREATS SECTION - Impactful Visualization */
        /* ------------------------------------------------------------------ */
        .threats-section {
            padding: 80px 40px;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        }

        .threats-grid {
            max-width: 1200px;
            margin: 60px auto 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .threat-card {
            background: white;
            border-radius: 12px;
            padding: 40px 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border-top: 5px solid var(--accent);
            transition: all 0.3s ease;
        }

        .threat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        }

        .threat-icon {
            font-size: 2.5rem;
            color: var(--accent);
            margin-bottom: 20px;
        }

        .threat-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 15px;
        }

        .threat-description {
            color: #475569;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .threat-stat {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .threat-stat span {
            font-weight: 700;
            color: var(--primary);
            font-size: 1.2rem;
        }

        /* ------------------------------------------------------------------ */
        /* OCEAN FACTS - Infographic Style */
        /* ------------------------------------------------------------------ */
        .facts-section {
            padding: 80px 40px;
            background: white;
        }

        .facts-grid {
            max-width: 1400px;
            margin: 60px auto 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .fact-card {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 40px 30px;
            border-radius: 12px;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .fact-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }

        .fact-card:hover::before {
            transform: translateY(0);
        }

        .fact-number {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 15px;
            line-height: 1;
            color: var(--accent);
        }

        .fact-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .fact-description {
            font-size: 1rem;
            line-height: 1.6;
            opacity: 0.9;
        }

        /* ------------------------------------------------------------------ */
        /* DID YOU KNOW - Standout Section */
        /* ------------------------------------------------------------------ */
        .didyouknow-section {
            padding: 100px 40px;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: white;
            position: relative;
        }

        .didyouknow-content {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .didyouknow-icon {
            font-size: 4rem;
            color: var(--accent);
            margin-bottom: 30px;
        }

        .didyouknow-text {
            font-size: 2.5rem;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 30px;
        }

        .didyouknow-source {
            font-size: 1rem;
            color: #cbd5e1;
            font-style: italic;
            margin-top: 20px;
        }

        /* ------------------------------------------------------------------ */
        /* FOOTER */
        /* ------------------------------------------------------------------ */
        footer {
            background: #1e293b;
            color: white;
            padding: 60px 40px 30px;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-column h3 {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--secondary);
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 10px;
        }

        .footer-column ul li a {
            color: #cbd5e1;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-column ul li a:hover {
            color: var(--accent);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid #334155;
            color: #94a3b8;
            font-size: 0.9rem;
        }

        /* ------------------------------------------------------------------ */
        /* RESPONSIVE DESIGN */
        /* ------------------------------------------------------------------ */
        @media (max-width: 1024px) {
            .game-container {
                grid-template-columns: repeat(2, 1fr);
                max-width: 800px;
            }
        }

        @media (max-width: 768px) {
            nav {
                padding: 15px 30px;
            }

            .nav-links {
                gap: 25px;
                font-size: 14px;
            }

            .page-header h1 {
                font-size: 36px;
            }

            .game-container {
                grid-template-columns: 1fr;
                max-width: 400px;
            }

            .nav-toggle {
                display: block;
                background: transparent;
                border: none;
                font-size: 26px;
                color: #fff;
                cursor: pointer;
                margin-left: -200px;
                margin-right: 210px;
            }

            .nav-links {
                position: absolute;
                top: 64px;
                left: 0;
                right: 0;
                background: linear-gradient(180deg, #0077B6 0%, #005f8d 100%);
                color: #fff;
                display: flex;
                flex-direction: column;
                padding: 0;
                gap: 0;
                max-height: 0;
                overflow: hidden;
                transition: max-height 260ms ease;
                transform: none;
                z-index: 999;
            }

            .nav-links a {
                padding: 12px 18px;
                display: block;
                color: #fff;
            }

            .nav-links.active {
                max-height: 360px;
            }

            #settingsBtn span {
                display: none;
            }
        }

        @media (max-width: 640px) {
            nav {
                padding: 12px 20px;
            }

            .logo {
                font-size: 20px;
            }

            .page-header h1 {
                font-size: 32px;
            }

            .page-header p {
                font-size: 16px;
            }

            .nav-toggle {
                margin-right: auto;
                margin-left: auto;
            }
        }

        /* ------------------------------------------------------------------ */
        /* DARK MODE */
        /* ------------------------------------------------------------------ */
        body.dark-mode {
            background: #0f172a;
            color: #e2e8f0;
        }


        body.dark-mode .trivia-section {
            background: #1e293b;
        }

        body.dark-mode .trivia-card {
            background: #334155;
            border-color: #475569;
        }

        body.dark-mode .trivia-title {
            color: #f1f5f9;
        }

        body.dark-mode .trivia-text {
            color: #cbd5e1;
        }

        body.dark-mode .species-section {
            background: #0f172a;
        }

        body.dark-mode .species-card {
            background: #1e293b;
            border-color: #334155;
        }

        body.dark-mode .species-description {
            color: #cbd5e1;
        }

        body.dark-mode .threats-section {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        }

        body.dark-mode .threat-card {
            background: #334155;
        }

        body.dark-mode .threat-description {
            color: #cbd5e1;
        }

        body.dark-mode .facts-section {
            background: #0f172a;
        }

        body.dark-mode .logo,
        .nav-links a,
        .settings-menu #settingsBtn,
        #theme-toggle {
            color: #ffffff;
        }

        /* ------------------------------------------------------------------ */
        /* THEME TOGGLE BUTTON - Icon Version */
        /* ------------------------------------------------------------------ */
        #theme-toggle {
            background: rgba(255, 255, 255, 0.15);
            cursor: pointer;
            color: white;
            font-size: 20px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid rgba(255, 255, 255, 0.2);
            padding: 0;
            margin: 0;
        }

        #theme-toggle:hover {
            transform: rotate(15deg) scale(1.1);
            background: rgba(255, 255, 255, 0.25);
        }
    </style>
</head>

<body>
    <!-- ======== NAVBAR ======== -->
    <nav id="navbar">
        <a href="/logout" class="logo">
            <div>
                < SKAGTECH</div>
        </a>
        <button class="nav-toggle" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fas fa-bars"></i>
        </button>
        <div class="nav-links">
            <a href="/games"><i class="fas fa-gamepad"></i> Games</a>
            <a href="/trivia"><i class="fas fa-question-circle"></i> Trivias</a>
            <a href="/places" class="active"><i class="fas fa-map-marker-alt"></i> Places</a>
        </div>
        <div class="settings-menu">
            @auth
                <button id="settingsBtn">
                    <span>Settings</span>
                    <i class="fas fa-user-circle"></i>
                </button>
            @endauth
            <button id="theme-toggle" title="Toggle Dark Mode">
                <i class="fas fa-moon"></i>
            </button>
            <div id="settingsDropdown">
                <a href="/Uprofile"><i class="fas fa-user"></i> Profile</a>
                <a href="/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <!-- ======== HERO SECTION (ORIGINAL - KEPT AS IS) ======== -->
    <section class="hero-section">
        <h1 class="hero-title">The Importance of Marine Life & Keeping Our Oceans Safe</h1>
        <div class="video-container">
            <iframe width="100%" height="100%" src="https://www.youtube.com/embed/MfWyzrkFkg8?autoplay=1&loop=1"
                title="Why is the Ocean Important?" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen>
            </iframe>
        </div>
        <p class="hero-description">
            Watch this video to learn why marine life is vital for our planet and how we can all help protect our oceans
            for future generations.
        </p>
    </section>

    <!-- ======== TRIVIA CAROUSEL SECTION ======== -->
    <section class="trivia-section">
        <div class="section-header">
            <h2 class="section-title">Ocean Trivia</h2>
            <p class="section-subtitle">
                Fascinating facts about the marine world that will change how you see our oceans.
            </p>
        </div>

        <div class="swiper mySwiper" style="max-width: 1400px; margin: 0 auto;">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="trivia-card">
                        <img src="/images/trivia/ReefGiant.jpg" alt="Great Barrier Reef" class="trivia-image">
                        <div class="trivia-content">
                            <span class="trivia-tag">Ecosystem</span>
                            <h3 class="trivia-title">The World's Largest Living Structure</h3>
                            <p class="trivia-text">
                                The Great Barrier Reef is so massive it can be seen from space.
                                Spanning over 2,300 kilometers, it's composed of nearly 3,000 individual reefs.
                            </p>
                            <div class="trivia-meta">
                                <i class="fas fa-ruler-combined"></i>
                                <span>2,300 km long</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="trivia-card">
                        <img src="/images/trivia/jellyfish.jpg" alt="Jellyfish" class="trivia-image">
                        <div class="trivia-content">
                            <span class="trivia-tag">Evolution</span>
                            <h3 class="trivia-title">Ancient Ocean Dwellers</h3>
                            <p class="trivia-text">
                                Jellyfish have existed for over 500 million years, surviving five mass extinction
                                events.
                                They have no brain, heart, or bones, yet are highly successful predators.
                            </p>
                            <div class="trivia-meta">
                                <i class="fas fa-clock"></i>
                                <span>500+ million years</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="trivia-card">
                        <img src="/images/trivia/BlueWhale.jpg" alt="Blue Whale" class="trivia-image">
                        <div class="trivia-content">
                            <span class="trivia-tag">Megafauna</span>
                            <h3 class="trivia-title">Earth's Largest Creature</h3>
                            <p class="trivia-text">
                                The blue whale's heart alone weighs as much as a small car, and its tongue can weigh as
                                much as an elephant.
                                Their low-frequency calls can travel hundreds of kilometers underwater.
                            </p>
                            <div class="trivia-meta">
                                <i class="fas fa-weight"></i>
                                <span>Up to 200 tons</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="trivia-card">
                        <img src="/images/trivia/bioluminescent.webp" alt="Bioluminescent Fish" class="trivia-image">
                        <div class="trivia-content">
                            <span class="trivia-tag">Adaptation</span>
                            <h3 class="trivia-title">Nature's Underwater Light Show</h3>
                            <p class="trivia-text">
                                Over 90% of deep-sea creatures produce bioluminescence. This "living light" serves
                                purposes from
                                attracting prey to camouflage in the dark ocean depths.
                            </p>
                            <div class="trivia-meta">
                                <i class="fas fa-lightbulb"></i>
                                <span>90% of deep-sea life</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="trivia-card">
                        <img src="/images/trivia/underwaterRivers.webp" alt="Underwater Rivers" class="trivia-image">
                        <div class="trivia-content">
                            <span class="trivia-tag">Geography</span>
                            <h3 class="trivia-title">Underwater Rivers</h3>
                            <p class="trivia-text">
                                The ocean has underwater rivers created by different water densities.
                                These flow along the seafloor, carving channels just like rivers on land.
                            </p>
                            <div class="trivia-meta">
                                <i class="fas fa-water"></i>
                                <span>Density-driven flows</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="trivia-card">
                        <img src="/images/trivia/ancientPredators.jpg" alt="Sharks" class="trivia-image">
                        <div class="trivia-content">
                            <span class="trivia-tag">Prehistory</span>
                            <h3 class="trivia-title">Prehistoric Hunters</h3>
                            <p class="trivia-text">
                                Sharks existed before trees evolved, making them some of Earth's oldest survivors.
                                They've been swimming in our oceans for over 400 million years.
                            </p>
                            <div class="trivia-meta">
                                <i class="fas fa-history"></i>
                                <span>400+ million years</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </section>

    <!-- ======== SPECIES SPOTLIGHT ======== -->
    <section class="species-section">
        <div class="section-header">
            <h2 class="section-title">Species Spotlight</h2>
            <p class="section-subtitle">
                Meet some of the ocean's most remarkable inhabitants and learn about their unique adaptations.
            </p>
        </div>

        <div class="species-grid">
            <div class="species-card">
                <img src="/images/trivia/BlueWhale.jpg" alt="Blue Whale" class="species-image">
                <div class="species-content">
                    <h3 class="species-name">Blue Whale</h3>
                    <p class="species-scientific">Balaenoptera musculus</p>
                    <p class="species-description">
                        The largest animal to have ever existed on Earth. An adult blue whale can consume up to
                        4 tons of krill per day during feeding season.
                    </p>
                    <div class="species-stats">
                        <div class="species-stat">
                            <div class="stat-icon">
                                <i class="fas fa-ruler"></i>
                            </div>
                            <div class="stat-info">
                                <h4>Length</h4>
                                <p>Up to 30m</p>
                            </div>
                        </div>
                        <div class="species-stat">
                            <div class="stat-icon">
                                <i class="fas fa-weight"></i>
                            </div>
                            <div class="stat-info">
                                <h4>Weight</h4>
                                <p>Up to 200 tons</p>
                            </div>
                        </div>
                        <div class="species-stat">
                            <div class="stat-icon">
                                <i class="fas fa-heart"></i>
                            </div>
                            <div class="stat-info">
                                <h4>Heart Size</h4>
                                <p>Car-sized</p>
                            </div>
                        </div>
                        <div class="species-stat">
                            <div class="stat-icon">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="stat-info">
                                <h4>Status</h4>
                                <p>Endangered</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="species-card">
                <img src="/images/trivia/ReefGiant.jpg" alt="Coral Reef" class="species-image">
                <div class="species-content">
                    <h3 class="species-name">Coral Reef</h3>
                    <p class="species-scientific">Anthozoa colonies</p>
                    <p class="species-description">
                        Often called the "rainforests of the sea," coral reefs support 25% of all marine life
                        while covering less than 1% of the ocean floor.
                    </p>
                    <div class="species-stats">
                        <div class="species-stat">
                            <div class="stat-icon">
                                <i class="fas fa-fish"></i>
                            </div>
                            <div class="stat-info">
                                <h4>Marine Species</h4>
                                <p>25% supported</p>
                            </div>
                        </div>
                        <div class="species-stat">
                            <div class="stat-icon">
                                <i class="fas fa-globe"></i>
                            </div>
                            <div class="stat-info">
                                <h4>Ocean Coverage</h4>
                                <p>&lt; 1%</p>
                            </div>
                        </div>
                        <div class="species-stat">
                            <div class="stat-icon">
                                <i class="fas fa-temperature-high"></i>
                            </div>
                            <div class="stat-info">
                                <h4>Threat</h4>
                                <p>Bleaching</p>
                            </div>
                        </div>
                        <div class="species-stat">
                            <div class="stat-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="stat-info">
                                <h4>Growth Rate</h4>
                                <p>0.3-2cm/year</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="species-card">
                <img src="/images/trivia/turtles.jpg" alt="Sea Turtle" class="species-image">
                <div class="species-content">
                    <h3 class="species-name">Sea Turtle</h3>
                    <p class="species-scientific">Chelonioidea</p>
                    <p class="species-description">
                        Ancient mariners that have existed for over 100 million years. They can migrate thousands
                        of miles between feeding and nesting grounds.
                    </p>
                    <div class="species-stats">
                        <div class="species-stat">
                            <div class="stat-icon">
                                <i class="fas fa-history"></i>
                            </div>
                            <div class="stat-info">
                                <h4>Ancient</h4>
                                <p>100M+ years</p>
                            </div>
                        </div>
                        <div class="species-stat">
                            <div class="stat-icon">
                                <i class="fas fa-route"></i>
                            </div>
                            <div class="stat-info">
                                <h4>Migration</h4>
                                <p>Thousands of km</p>
                            </div>
                        </div>
                        <div class="species-stat">
                            <div class="stat-icon">
                                <i class="fas fa-hourglass"></i>
                            </div>
                            <div class="stat-info">
                                <h4>Breath Hold</h4>
                                <p>Up to 5 hours</p>
                            </div>
                        </div>
                        <div class="species-stat">
                            <div class="stat-icon">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="stat-info">
                                <h4>Status</h4>
                                <p>Vulnerable</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ======== OCEAN THREATS ======== -->
    <section class="threats-section">
        <div class="section-header">
            <h2 class="section-title">Oceans Under Threat</h2>
            <p class="section-subtitle">
                Understanding the critical challenges facing our marine ecosystems today.
            </p>
        </div>

        <div class="threats-grid">
            <div class="threat-card">
                <div class="threat-icon">
                    <i class="fas fa-temperature-high"></i>
                </div>
                <h3 class="threat-title">Ocean Warming</h3>
                <p class="threat-description">
                    Global temperatures are causing coral bleaching, disrupting migration patterns, and threatening
                    cold-water species that cannot adapt quickly enough.
                </p>
                <div class="threat-stat">
                    <span>+0.13°C</span> per decade since 1971
                </div>
            </div>

            <div class="threat-card">
                <div class="threat-icon">
                    <i class="fas fa-trash"></i>
                </div>
                <h3 class="threat-title">Plastic Pollution</h3>
                <p class="threat-description">
                    Over 8 million tons of plastic enter oceans each year, creating garbage patches and harming
                    marine life through ingestion and entanglement.
                </p>
                <div class="threat-stat">
                    <span>8M tons</span> of plastic annually
                </div>
            </div>

            <div class="threat-card">
                <div class="threat-icon">
                    <i class="fas fa-fish"></i>
                </div>
                <h3 class="threat-title">Overfishing</h3>
                <p class="threat-description">
                    90% of global fish stocks are fully exploited or overfished, threatening food security for
                    billions and collapsing marine ecosystems.
                </p>
                <div class="threat-stat">
                    <span>90%</span> of fish stocks exploited
                </div>
            </div>

            <div class="threat-card">
                <div class="threat-icon">
                    <i class="fas fa-tint"></i>
                </div>
                <h3 class="threat-title">Ocean Acidification</h3>
                <p class="threat-description">
                    Increased CO₂ absorption makes oceans more acidic, threatening shellfish, corals, and the entire
                    marine food web that depends on calcium carbonate.
                </p>
                <div class="threat-stat">
                    <span>30%</span> more acidic since 1800
                </div>
            </div>
        </div>
    </section>

    <!-- ======== OCEAN FACTS ======== -->
    <section class="facts-section">
        <div class="section-header">
            <h2 class="section-title">Ocean by Numbers</h2>
            <p class="section-subtitle">
                Key statistics that highlight the importance and scale of our marine ecosystems.
            </p>
        </div>

        <div class="facts-grid">
            <div class="fact-card">
                <div class="fact-number">70%</div>
                <h3 class="fact-title">Earth's Surface</h3>
                <p class="fact-description">
                    The ocean covers nearly three-quarters of our planet, yet less than 20% has been explored.
                </p>
            </div>

            <div class="fact-card">
                <div class="fact-number">50-80%</div>
                <h3 class="fact-title">Oxygen Production</h3>
                <p class="fact-description">
                    Marine phytoplankton produce the majority of Earth's oxygen—every second breath we take comes from
                    the ocean.
                </p>
            </div>

            <div class="fact-card">
                <div class="fact-number">3.5B</div>
                <h3 class="fact-title">People Supported</h3>
                <p class="fact-description">
                    Over 3.5 billion people depend on the ocean as their primary source of protein and livelihood.
                </p>
            </div>

            <div class="fact-card">
                <div class="fact-number">$2.5T</div>
                <h3 class="fact-title">Annual Economic Value</h3>
                <p class="fact-description">
                    Marine ecosystems contribute trillions to the global economy through fisheries, tourism, and
                    transportation.
                </p>
            </div>

            <div class="fact-card">
                <div class="fact-number">93%</div>
                <h3 class="fact-title">Heat Absorption</h3>
                <p class="fact-description">
                    The ocean absorbs 93% of excess heat from climate change, acting as Earth's primary climate
                    regulator.
                </p>
            </div>

            <div class="fact-card">
                <div class="fact-number">95%</div>
                <h3 class="fact-title">Unexplored</h3>
                <p class="fact-description">
                    More than 95% of the ocean remains unexplored and unmapped—we know more about Mars than our own
                    ocean floor.
                </p>
            </div>
        </div>
    </section>

    <!-- ======== DID YOU KNOW SECTION ======== -->
    <section class="didyouknow-section">
        <div class="didyouknow-content">
            <div class="didyouknow-icon">
                <i class="fas fa-lightbulb"></i>
            </div>
            <h2 class="didyouknow-text">
                The ocean's deepest point—the Mariana Trench—reaches down 36,000 feet, deeper than Mount Everest is
                tall.
            </h2>
            <p class="didyouknow-source">
                — National Oceanic and Atmospheric Administration
            </p>
        </div>
    </section>

    <!-- ======== FOOTER ======== -->
    <footer>
        <div class="footer-content">
            <div class="footer-column">
                <h3>Blue Quest</h3>
                <p style="color: #cbd5e1; line-height: 1.7; margin-top: 10px;">
                    Exploring and protecting our planet's oceans through education and engagement.
                </p>
            </div>
            <div class="footer-column">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="/">Home</a></li>
                    <li><a href="/games">Games</a></li>
                    <li><a href="/trivia">Trivia</a></li>
                    <li><a href="/places">Places</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Resources</h3>
                <ul>
                    <li><a href="#">Ocean Conservation</a></li>
                    <li><a href="#">Marine Biology</a></li>
                    <li><a href="#">Educational Materials</a></li>
                    <li><a href="#">Research Papers</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Contact</h3>
                <ul>
                    <li><a href="mailto:info@skagtech.com">info@skagtech.com</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 SKAGTECH. All rights reserved.</p>
        </div>
    </footer>

    <!-- ======== SCRIPTS ======== -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // Initialize Swiper
        const swiper = new Swiper('.mySwiper', {
            slidesPerView: 1,
            spaceBetween: 20,
            centeredSlides: false,
            loop: true,
            speed: 800,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            breakpoints: {
                640: {
                    slidesPerView: 2,
                    spaceBetween: 20
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 30
                }
            }
        });

        // Navbar scroll effect
        function updateNavScroll() {
            window.addEventListener('scroll', function () {
                const nav = document.getElementById('navbar');
                if (window.scrollY > 30) {
                    nav.classList.add('scrolled');
                } else {
                    nav.classList.remove('scrolled');
                }
            });
        }

        // Settings dropdown toggle
        const settingsBtn = document.getElementById('settingsBtn');
        const settingsDropdown = document.getElementById('settingsDropdown');
        if (settingsBtn && settingsDropdown) {
            settingsBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                settingsDropdown.style.display = settingsDropdown.style.display === 'block' ? 'none' : 'block';
            });

            document.addEventListener('click', function () {
                if (settingsDropdown.style.display === 'block') {
                    settingsDropdown.style.display = 'none';
                }
            });
        }

        // Mobile nav toggle
        const navToggle = document.querySelector('.nav-toggle');
        const navLinks = document.querySelector('.nav-links');
        if (navToggle && navLinks) {
            navToggle.addEventListener('click', function () {
                navLinks.classList.toggle('active');
                const expanded = navLinks.classList.contains('active');
                navToggle.setAttribute('aria-expanded', expanded);
                navToggle.innerHTML = expanded ? '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>';
            });

            // Close on escape
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    navLinks.classList.remove('active');
                    navToggle.setAttribute('aria-expanded', false);
                    navToggle.innerHTML = '<i class="fas fa-bars"></i>';
                }
            });
        }

        // Theme toggle
        (function () {
            function applyTheme() {
                const theme = localStorage.getItem('theme') || 'light';
                const body = document.body;
                const html = document.documentElement;
                const themeToggle = document.getElementById('theme-toggle');

                if (theme === 'dark') {
                    body.classList.add('dark-mode');
                    html.classList.add('dark');
                    if (themeToggle) {
                        themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
                    }
                } else {
                    body.classList.remove('dark-mode');
                    html.classList.remove('dark');
                    if (themeToggle) {
                        themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
                    }
                }
            }

            applyTheme();

            document.addEventListener('click', function (e) {
                if (e.target && (e.target.id === 'theme-toggle' || e.target.closest('#theme-toggle'))) {
                    const currentTheme = localStorage.getItem('theme') || 'light';
                    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                    localStorage.setItem('theme', newTheme);
                    applyTheme();
                }
            });
        })();
    </script>
</body>

</html>