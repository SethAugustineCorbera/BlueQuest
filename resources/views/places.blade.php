<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Mindanao Coastal Explorer — Life Below Water (SDG 14)</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

        body {
            min-height: 100vh;
            font-family: 'Inter', 'Poppins', sans-serif;
            background: var(--light-bg);
            color: var(--text-dark);
            overflow-x: hidden;
            transition: var(--transition);
            line-height: 1.6;
        }

        /* Theme Toggle Button */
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
        }

        #theme-toggle:hover {
            transform: rotate(15deg) scale(1.1);
            background: rgba(255, 255, 255, 0.25);
        }

        .nav-toggle {
            display: none;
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
            margin-right: 30px;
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

        body {
            padding-top: 88px;
        }
 



        /* ======== HERO SECTION ======== */
        .hero {
            padding: 40px 60px 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .hero-content {
            text-align: center;
            max-width: 800px;
            margin: 0 auto 30px;
        }

        .hero-badge {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--white);
            padding: 8px 20px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 119, 182, 0.2);
        }

        .hero h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 42px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 15px;
            line-height: 1.2;
        }

        body.dark-mode .hero h1 {
            color: var(--text-dark);
        }

        .hero p {
            font-size: 18px;
            color: var(--text-light);
            max-width: 700px;
            margin: 0 auto 30px;
        }

        .stats-container {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--white);
            padding: 20px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            text-align: center;
            min-width: 180px;
            transition: var(--transition);
            border: 1px solid var(--border-color);
        }

        body.dark-mode .stat-card {
            background: var(--card-bg);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .stat-number {
            font-family: 'Poppins', sans-serif;
            font-size: 36px;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 5px;
        }

        body.dark-mode .stat-number {
            color: var(--primary);
        }

        .stat-label {
            font-size: 14px;
            color: var(--text-light);
            font-weight: 500;
        }

        /* ======== MAIN LAYOUT ======== */
        .app {
            display: flex;
            gap: 30px;
            padding: 0 60px 40px;
            max-width: 1600px;
            margin: 0 auto;
        }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        /* ======== MAP PANEL ======== */
        .map-panel {
            position: relative;
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            background: var(--white);
            transition: var(--transition);
            height: 500px;
            border: 1px solid var(--border-color);
        }

        body.dark-mode .map-panel {
            background: var(--card-bg);
        }

        .map-panel:hover {
            box-shadow: var(--shadow-hover);
        }

        #mapPanel {
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            width: 100%;
            height: 100%;
            position: relative;
        }

        .svg-wrap {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(135deg, rgba(0, 119, 182, 0.03), rgba(0, 180, 216, 0.03));
        }

        .svg-wrap img {
            max-width: 100%;
            max-height: 100%;
            border-radius: 12px;
            object-fit: contain;
        }

        /* ======== INFO BOX ======== */
        .info-box {
            position: absolute;
            bottom: 30px;
            left: 30px;
            right: 30px;
            background: transparent;
            backdrop-filter: blur(1px);
            padding: 25px 30px;
            border-radius: var(--radius);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border-color);
            transition: var(--transition);
        }

        body.dark-mode .info-box {
            background: transparent;
        }

        .info-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--white);
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 15px;
        }

        .info-badge i {
            font-size: 14px;
        }

        .info-box h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 24px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 10px;
        }

        body.dark-mode .info-box h3 {
            color: var(--text-dark);
        }

        .info-meta {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 14px;
            color: white;
            font-weight: 500;
        }

        #infoTitle {
            color: white;

        }

        .info-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
            color: white;
        }

        .info-text {
            line-height: 1.7;
            color: white;
            font-size: 15px;
            margin-bottom: 15px;
        }

        body.dark-mode .info-text {
            color: var(--text-dark);
        }

        .info-sources {
            font-size: 13px;
            color: white;
            padding-top: 15px;
            border-top: 1px solid var(--border-color);
            font-weight: 400;
        }

        /* ======== SIDE PANEL ======== */
        .side-panel {
            width: 400px;
            background: var(--white);
            border-radius: var(--radius);
            padding: 25px;
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            gap: 20px;
            border: 1px solid var(--border-color);
            height: fit-content;
        }

        body.dark-mode .side-panel {
            background: var(--card-bg);
        }

        body.dark-mode .logo,
        .nav-links a,
        .settings-menu #settingsBtn,
        #theme-toggle {
            color: #ffffff;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 5px;
        }

        .panel-header h2 {
            font-family: 'Poppins', sans-serif;
            color: var(--primary);
            font-size: 24px;
            font-weight: 700;
        }

        .places-count {
            background: var(--accent);
            color: var(--white);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .panel-subtitle {
            font-size: 14px;
            color: var(--text-light);
            line-height: 1.5;
            margin-bottom: 15px;
        }

        .search-box {
            position: relative;
            margin-bottom: 10px;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
        }

        .search-box input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border-radius: 10px;
            border: 2px solid var(--border-color);
            background: var(--white);
            color: var(--text-dark);
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            transition: var(--transition);
        }

        body.dark-mode .search-box input {
            background: rgba(22, 27, 34, 0.5);
            color: var(--text-dark);
            border-color: rgba(88, 166, 255, 0.2);
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(0, 180, 216, 0.1);
        }

        .places-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-height: 500px;
            overflow-y: auto;
            padding-right: 5px;
        }

        .places-list::-webkit-scrollbar {
            width: 6px;
        }

        .places-list::-webkit-scrollbar-track {
            background: rgba(0, 119, 182, 0.05);
            border-radius: 10px;
        }

        .places-list::-webkit-scrollbar-thumb {
            background: var(--secondary);
            border-radius: 10px;
        }

        .places-list::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }

        .place-card {
            padding: 18px 20px;
            border-radius: 12px;
            background: var(--white);
            border: 2px solid var(--border-color);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        body.dark-mode .place-card {
            background: rgba(22, 27, 34, 0.5);
        }

        .place-card:hover {
            background: rgba(0, 119, 182, 0.05);
            border-color: var(--secondary);
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0, 180, 216, 0.1);
        }

        body.dark-mode .place-card:hover {
            background: rgba(88, 166, 255, 0.1);
        }

        .place-card.active {
            background: linear-gradient(135deg, rgba(0, 119, 182, 0.1), rgba(0, 180, 216, 0.1));
            border-color: var(--primary);
            box-shadow: 0 5px 15px rgba(0, 119, 182, 0.15);
        }

        .place-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 20px;
            flex-shrink: 0;
        }

        .place-info {
            flex: 1;
        }

        .place-info h4 {
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 5px;
        }

        body.dark-mode .place-info h4 {
            color: var(--text-dark);
        }

        .place-region {
            font-size: 13px;
            color: var(--text-light);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .place-arrow {
            color: var(--text-light);
            font-size: 18px;
            transition: var(--transition);
        }

        .place-card:hover .place-arrow {
            color: var(--primary);
            transform: translateX(3px);
        }

        .panel-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
        }

        .tip-text {
            font-size: 13px;
            color: var(--text-light);
            font-weight: 500;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 10px;
            border: 2px solid var(--secondary);
            background: var(--white);
            color: var(--primary);
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 15px;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        body.dark-mode .btn {
            background: var(--card-bg);
            color: var(--primary);
            border-color: var(--primary);
        }

        .btn:hover {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 119, 182, 0.25);
            border-color: transparent;
        }

        .btn:active {
            transform: translateY(0);
        }

        /* ======== FOOTER ======== */
        .footer {
            text-align: center;
            padding: 25px;
            margin-top: 40px;
            border-top: 1px solid var(--border-color);
            color: var(--text-light);
            font-size: 14px;
        }

        .footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        /* ======== RESPONSIVE ======== */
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

        /* Animation for place selection */
        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        .pulse {
            animation: pulse 0.5s ease;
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

    <!-- ======== HERO SECTION ======== -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-fish"></i> SDG 14: LIFE BELOW WATER
            </div>
            <h1>Mindanao Coastal Explorer</h1>
            <p>Discover the beautiful coastal regions of Mindanao and learn about marine conservation efforts to protect
                our oceans for future generations.</p>

            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-number">13</div>
                    <div class="stat-label">Coastal Locations</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">2,600+</div>
                    <div class="stat-label">KM of Coastline</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">250+</div>
                    <div class="stat-label">Marine Species</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">15</div>
                    <div class="stat-label">Protected Areas</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ======== MAIN CONTENT ======== -->
    <div class="app">
        <div class="main-content">
            <div class="map-panel" id="mapPanel">
                <div class="svg-wrap" id="mindanaoImgWrap">
                    <img id="mindanaoImg" src="/images/mindanao.png" alt="Mindanao Map" />
                </div>
                <div class="info-box" id="infoBox">
                    <div class="info-badge" id="infoBadge">
                        <i class="fas fa-info-circle"></i> SDG 14 HIGHLIGHT
                    </div>
                    <h3 id="infoTitle">Select a Coastal Location</h3>
                    <div class="info-meta" id="infoRegion">
                        <span><i class="fas fa-map-marker-alt"></i> Click a marker or choose a place from the
                            list</span>
                        <span><i class="fas fa-water"></i> Marine Conservation Area</span>
                    </div>
                    <p class="info-text" id="infoText">Explore Mindanao's coastal gems by selecting a location. Learn
                        about local conservation efforts, marine biodiversity, and sustainable practices that protect
                        our oceans.</p>
                    <div class="info-sources" id="infoSources">
                        <i class="fas fa-lightbulb"></i> Suggested actions: support MPAs, reduce pollution, mangrove
                        restoration, sustainable fisheries.
                    </div>
                </div>
            </div>
        </div>

        <aside class="side-panel">
            <div class="panel-header">
                <h2>Coastal Locations</h2>
                <div class="places-count" id="placesCount">13 places</div>
            </div>
            <div class="panel-subtitle">
                Click a place on the map or select from the list to view detailed information about marine conservation.
            </div>

            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="placeSearch" placeholder="Search coastal locations...">
            </div>

            <div class="places-list" id="placeList"></div>

            <div class="panel-controls">
                <div class="tip-text">
                    <i class="fas fa-lightbulb"></i> Tip: Click marker or list item
                </div>
                <button class="btn" id="resetBtn">
                    <i class="fas fa-sync-alt"></i> Reset View
                </button>
            </div>
        </aside>
    </div>

    <!-- ======== FOOTER ======== -->
    <footer class="footer">
        <p>&copy; 2025 SKAGTECH Coastal Conservation Initiative. All rights reserved.</p>
        <p>This interactive map supports <a href="https://sdgs.un.org/goals/goal14" target="_blank">UN Sustainable
                Development Goal 14: Life Below Water</a>.</p>
    </footer>

    <script>
        // Constants and Data
        const FALLBACK_IMG = "https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1400&q=80";

        const placeInfo = {
            "Davao City": {
                region: "Davao Region",
                title: "Davao City",
                summary: "The Davao City Coastal Road stands as a point of pride for Davaoeños, showcasing the city's commitment to cleanliness and care for its coastal environment. With its refreshing seaside views, well-maintained waters, and wide open spaces for leisure, it has become a favorite spot for students, families, and locals alike. More than just a road, it reflects how Davao values both community spaces and the protection of its natural surroundings.",
                image: "images/effects/Davao.jpg",
                icon: "fa-city"
            },
            "Island Garden City of Samal": {
                region: "Davao del Norte",
                title: "Island Garden City of Samal",
                summary: "Samal Island is a true gem just a short ride from Davao City, known for its crystal-clear waters, lush greenery, and pristine white-sand beaches. The island's clean and vibrant marine environment reflects the community's dedication to protecting its natural beauty, making it a paradise for snorkeling, diving, and relaxation. With its unspoiled shores and thriving underwater life, Samal offers both locals and visitors a refreshing escape where nature is cared for and celebrated.",
                image: "images/effects/samal.jpg",
                icon: "fa-ship"
            },
            "Panabo City": {
                region: "Davao del Norte",
                title: "Panabo City",
                summary: "Panabo City takes pride in its clean and well-kept coastal areas, where the blue waters and refreshing breeze reflect the community's care for the environment. Known as the 'Banana Capital of the Philippines,' the city is not only rich in agriculture but also in natural beauty, offering spaces where locals and visitors can enjoy the sea while appreciating a healthy and thriving marine ecosystem. Panabo shows how progress and nature can go hand in hand, creating a place that's both vibrant and sustainable.",
                image: "images/effects/panabo.jpg",
                icon: "fa-seedling"
            },
            "General Santos City": {
                region: "SOCCSKSARGEN",
                title: "General Santos City",
                summary: "General Santos City, famously known as the 'Tuna Capital of the Philippines,' showcases its strength not only in trade and industry but also in its clean and well-preserved coastal waters. The city's dedication to maintaining a healthy marine environment reflects its deep connection to the sea, supporting both livelihood and biodiversity. With its vibrant shores, fresh ocean breeze, and thriving marine life, General Santos offers a perfect balance of progress and care for nature, making it a proud home for both its people and its waters.",
                image: "images/effects/gensan.webp",
                icon: "fa-fish"
            },
            "Zamboanga City": {
                region: "Zamboanga Peninsula",
                title: "Zamboanga City",
                summary: "Zamboanga City, the 'Asia's Latin City,' is blessed with stunning coastlines and crystal-clear waters that mirror the community's care for the environment. From the world-famous pink sands of Sta. Cruz Island to its thriving marine sanctuaries, the city takes pride in keeping its seas clean and vibrant. Zamboanga beautifully blends culture, progress, and nature, offering a destination where people can enjoy unspoiled beaches and a flourishing marine life that continues to be nurtured and protected.",
                image: "images/effects/zamboanga.jpg",
                icon: "fa-umbrella-beach"
            },
            "Surigao City": {
                region: "Caraga",
                title: "Surigao City",
                summary: "Surigao City, the 'Gateway to Mindanao,' shines with its pristine waters and breathtaking seascapes that reflect the community's respect for nature. Known for its enchanting islands, white-sand beaches, and rich marine life, the city takes pride in keeping its coastal environment clean and thriving. Whether it's island-hopping, diving, or simply enjoying the clear blue sea, Surigao offers an experience where progress and care for the ocean go hand in hand, making it a true paradise for both locals and visitors.",
                image: "images/effects/surigao.webp",
                icon: "fa-ship"
            },
            "Butuan City": {
                region: "Caraga",
                title: "Butuan City",
                summary: "Butuan City, the historic heart of Caraga, is not only rich in culture and heritage but also in natural beauty. With its clean rivers flowing into vibrant coastal waters, the city reflects a strong commitment to protecting its environment and marine life. Locals take pride in maintaining a balance between progress and nature, offering visitors a refreshing escape where they can enjoy the beauty of clear waters, lush landscapes, and a community that values sustainability.",
                image: "images/effects/butuan.jpg",
                icon: "fa-history"
            },
            "Cagayan de Oro City": {
                region: "Northern Mindanao",
                title: "Cagayan de Oro City",
                summary: "Cagayan de Oro City, the 'City of Golden Friendship,' is more than just a hub for adventure and progress—it's also home to clean and thriving coastal waters that highlight the community's care for nature. From its refreshing rivers that meet the sea to its well-kept shores, the city reflects a balance of urban growth and environmental protection. Locals and visitors alike can enjoy a vibrant coastal experience where the beauty of marine life and the warmth of the people come together.",
                image: "images/effects/cagayan.jpg",
                icon: "fa-handshake"
            },
            "Dipolog City": {
                region: "Zamboanga Peninsula",
                title: "Dipolog City",
                summary: "Dipolog City, known as the 'Gateway to Western Mindanao,' takes pride in its clean and serene coastal waters that mirror the community's dedication to preserving nature. With its long stretch of shoreline, breathtaking sunsets, and thriving marine life, the city offers both locals and visitors a refreshing seaside escape. Dipolog beautifully blends progress with care for the environment, making it a place where people can enjoy unspoiled beaches and the vibrant life of the sea.",
                image: "images/effects/dipolog.jpg",
                icon: "fa-sun"
            },
            "Iligan City": {
                region: "Lanao / Iligan Bay",
                title: "Iligan City",
                summary: "Iligan City, the 'City of Majestic Waterfalls,' is not only blessed with stunning cascades but also with clean coastal waters that reflect its people's respect for nature. The city's well-preserved shores and refreshing sea breeze provide a serene escape, while its thriving marine environment shows how progress and care for the ocean go hand in hand. Iligan offers locals and visitors a place where natural beauty, from rivers to seas, continues to be nurtured and celebrated.",
                image: "images/effects/iligan.jpg",
                icon: "fa-water"
            },
            "Tandag": {
                region: "Surigao del Sur",
                title: "Tandag",
                summary: "Tandag City, the capital of Surigao del Sur, is a coastal gem where clean waters and vibrant marine life reflect the community's care for the environment. With its unspoiled beaches, fresh sea breeze, and rich fishing grounds, the city offers both locals and visitors a refreshing escape by the sea. Tandag beautifully balances progress and preservation, making it a place where people can enjoy the coast while nature continues to thrive.",
                image: "images/effects/tandag.webp",
                icon: "fa-gem"
            },
            "Glan, Sarangani": {
                region: "Sarangani",
                title: "Glan (Sarangani)",
                summary: "Glan (Sarangani), known for its powdery white-sand beaches and crystal-clear waters, is a paradise that reflects the community's dedication to keeping the coast clean and thriving. As one of Mindanao's top beach destinations, Glan offers visitors a chance to enjoy unspoiled shores, vibrant marine life, and the warm hospitality of its people. It's a place where nature is cared for and celebrated, making every visit a refreshing seaside escape.",
                image: "images/effects/glan.jpg",
                icon: "fa-umbrella-beach"
            },
            "Siargao & nearby islands": {
                region: "Surigao",
                title: "Siargao & nearby islands",
                summary: "Siargao and its nearby islands, known as the surfing capital of the Philippines, are treasured for their pristine waters, lush landscapes, and vibrant marine life. Beyond the famous waves, the islands boast clean white-sand beaches, crystal-clear lagoons, and thriving coral reefs that reflect the community's respect for nature. Visitors can enjoy both adventure and serenity, experiencing a paradise where the beauty of the sea is protected and celebrated.",
                image: "images/effects/siargao.jpg",
                icon: "fa-fish"
            }
        };

        // DOM Elements
        const placeListEl = document.getElementById('placeList');
        const mapPanel = document.getElementById('mapPanel');
        const infoTitle = document.getElementById('infoTitle');
        const infoRegion = document.getElementById('infoRegion');
        const infoText = document.getElementById('infoText');
        const infoSources = document.getElementById('infoSources');
        const resetBtn = document.getElementById('resetBtn');
        const placeSearch = document.getElementById('placeSearch');
        const placesCount = document.getElementById('placesCount');

        // Initialize
        document.addEventListener('DOMContentLoaded', function () {
            populatePlaceList();
            setupEventListeners();
            updateNavScroll();
        });

        // Populate place list
        function populatePlaceList() {
            placeListEl.innerHTML = '';
            Object.keys(placeInfo).forEach(name => {
                const data = placeInfo[name];
                const card = document.createElement('div');
                card.className = 'place-card';
                card.tabIndex = 0;
                card.innerHTML = `
                    <div class="place-icon">
                        <i class="fas ${data.icon || 'fa-map-marker-alt'}"></i>
                    </div>
                    <div class="place-info">
                        <h4>${data.title}</h4>
                        <div class="place-region">
                            <i class="fas fa-map"></i> ${data.region}
                        </div>
                    </div>
                    <div class="place-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                `;

                card.addEventListener('click', () => selectPlace(name));
                card.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') selectPlace(name);
                });

                placeListEl.appendChild(card);
            });

            placesCount.textContent = `${Object.keys(placeInfo).length} places`;
        }

        // Select a place
        function selectPlace(key) {
            const data = placeInfo[key];
            if (!data) return;

            // Update info box
            infoTitle.textContent = data.title;
            infoRegion.innerHTML = `
                <span><i class="fas fa-map-marker-alt"></i> ${data.region}</span>
                <span><i class="fas fa-water"></i> Marine Conservation Area</span>
            `;
            infoText.textContent = data.summary;
            infoSources.innerHTML = `
                <i class="fas fa-lightbulb"></i> Suggested actions: support MPAs, reduce pollution, mangrove restoration, sustainable fisheries.
            `;

            // Change background image
            const img = data.image || FALLBACK_IMG;
            mapPanel.style.backgroundImage = `linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('${img}')`;

            // Hide default map image
            const mindanaoImgWrap = document.getElementById('mindanaoImgWrap');
            if (mindanaoImgWrap) mindanaoImgWrap.style.display = 'none';

            // Highlight selected place in list
            document.querySelectorAll('.place-card').forEach(card => {
                card.classList.remove('active');
            });

            // Find and highlight the selected card
            const cards = document.querySelectorAll('.place-card');
            for (let card of cards) {
                if (card.querySelector('h4').textContent === data.title) {
                    card.classList.add('active');
                    card.classList.add('pulse');
                    setTimeout(() => card.classList.remove('pulse'), 500);
                    break;
                }
            }

            // Scroll selected card into view
            const activeCard = document.querySelector('.place-card.active');
            if (activeCard) {
                activeCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

        // Reset view
        function resetView() {
            mapPanel.style.backgroundImage = '';
            const mindanaoImgWrap = document.getElementById('mindanaoImgWrap');
            if (mindanaoImgWrap) mindanaoImgWrap.style.display = 'flex';

            // Reset info box
            infoTitle.textContent = 'Select a Coastal Location';
            infoRegion.innerHTML = `
                <span><i class="fas fa-map-marker-alt"></i> Click a marker or choose a place from the list</span>
                <span><i class="fas fa-water"></i> Marine Conservation Area</span>
            `;
            infoText.textContent = "Explore Mindanao's coastal gems by selecting a location. Learn about local conservation efforts, marine biodiversity, and sustainable practices that protect our oceans.";
            infoSources.innerHTML = `
                <i class="fas fa-lightbulb"></i> Suggested actions: support MPAs, reduce pollution, mangrove restoration, sustainable fisheries.
            `;

            // Remove active class from all cards
            document.querySelectorAll('.place-card').forEach(card => {
                card.classList.remove('active');
            });

            // Clear search
            if (placeSearch) placeSearch.value = '';
        }

        // Setup event listeners
        function setupEventListeners() {
            // Reset button
            resetBtn.addEventListener('click', resetView);

            // Search functionality
            placeSearch.addEventListener('input', function (e) {
                const searchTerm = e.target.value.toLowerCase();
                const cards = document.querySelectorAll('.place-card');

                cards.forEach(card => {
                    const title = card.querySelector('h4').textContent.toLowerCase();
                    const region = card.querySelector('.place-region').textContent.toLowerCase();

                    if (title.includes(searchTerm) || region.includes(searchTerm)) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });

            // Keyboard shortcuts
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') resetView();
                if (e.key === 'r' || e.key === 'R') resetView();
            });
        }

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