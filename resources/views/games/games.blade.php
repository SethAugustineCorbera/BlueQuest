<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select a Game - Blue Quest</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #F7F9FB 0%, #EFF6FF 100%);
            color: #1A1A1A;
            overflow-x: hidden;
            padding-top: 90px;
            min-height: 100vh;
            transition: background 0.3s ease, color 0.3s ease;
        }

        /* Dark Mode Styles */
        body.dark-mode {
            background: linear-gradient(135deg, #0a1128 0%, #001845 100%);
            color: #E0E0E0;
        }

        body.dark-mode .game-card {
            background: rgba(30, 30, 46, 0.9);
            border-color: rgba(0, 180, 216, 0.2);
        }

        body.dark-mode .game-card:hover {
            background: rgba(40, 40, 60, 0.95);
            border-color: var(--accent);
        }




        body.dark-mode .nav-links a:hover {
            background: rgba(88, 166, 255, 0.1);
            color: rgb(0, 0, 0);
        }

        body.dark-mode #settingsDropdown {
            background: #161b22;
        }

        body.dark-mode .page-header h1 {
            color: #58a6ff;
        }

        body.dark-mode .page-header p {
            color: rgba(224, 224, 224, 0.8);
        }

        body.dark-mode .game-title {
            color: #ffffff;
        }

        body.dark-mode .game-description {
            color: rgba(224, 224, 224, 0.8);
        }

        body.dark-mode .game-age {
            color: #FF9E7A;
            background: rgba(255, 123, 84, 0.15);
        }

        body.dark-mode .game-stat {
            color: rgba(224, 224, 224, 0.7);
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

        /* ======== PAGE HEADER ======== */
        .page-header {
            text-align: center;
            padding: 60px 20px 40px;
            max-width: 800px;
            margin: 0 auto;
        }

        .page-header h1 {
            font-size: 48px;
            font-weight: 800;
            color: #0077B6;
            margin-bottom: 15px;
        }

        .page-header p {
            font-size: 18px;
            color: #5C677D;
            line-height: 1.6;
        }

        /* ======== ENHANCED GAME CARDS ======== */
        .game-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px 80px;
        }

        .game-card {
            background: #FFFFFF;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 119, 182, 0.1);
            border: 2px solid rgba(0, 119, 182, 0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            text-decoration: none;
            display: block;
            position: relative;
        }

        .game-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }

        .game-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 119, 182, 0.2);
            border-color: var(--accent);
        }

        .game-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .game-card:hover img {
            transform: scale(1.05);
        }

        .game-content {
            padding: 25px;
        }

        .game-title {
            font-size: 24px;
            font-weight: 700;
            color: #1A1A1A;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .game-icon {
            color: var(--accent);
            font-size: 20px;
        }

        .game-description {
            font-size: 14px;
            color: #5C677D;
            line-height: 1.6;
            margin-bottom: 15px;
            min-height: 60px;
        }

        /* Age Scope */
        .game-age {
            display: inline-block;
            background: rgba(255, 123, 84, 0.1);
            color: var(--accent);
            font-weight: 600;
            font-size: 13px;
            padding: 6px 15px;
            border-radius: 20px;
            border: 1px solid rgba(255, 123, 84, 0.2);
            margin-bottom: 15px;
        }

        /* Game Stats */
        .game-stats {
            display: flex;
            gap: 20px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid rgba(0, 119, 182, 0.1);
        }

        .game-stat {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
        }

        .stat-icon {
            color: var(--primary);
            font-size: 16px;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 12px;
            color: #5C677D;
            font-weight: 500;
            margin-bottom: 3px;
        }

        .stat-value {
            font-size: 14px;
            font-weight: 600;
            color: #1A1A1A;
        }

        /* Difficulty Badge */
        .difficulty-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            z-index: 2;
        }

        .difficulty-challenging {
            background: rgba(255, 123, 84, 0.2);
            color: var(--accent);
            border: 1px solid rgba(255, 123, 84, 0.3);
        }

        .difficulty-easy {
            background: rgba(0, 180, 216, 0.2);
            color: var(--secondary);
            border: 1px solid rgba(0, 180, 216, 0.3);
        }

        /* Play Button */
        .play-btn {
            position: absolute;
            bottom: -20px;
            right: 25px;
            width: 50px;
            height: 50px;
            background: linear-gradient(45deg, var(--accent), #ff9e7a);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            box-shadow: 0 5px 15px rgba(255, 123, 84, 0.3);
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s ease;
        }

        .game-card:hover .play-btn {
            opacity: 1;
            transform: translateY(0);
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 30px 20px;
            color: #64748b;
            font-size: 14px;
            border-top: 1px solid rgba(0, 119, 182, 0.1);
            margin-top: 40px;
        }

        /* Animations */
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

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ------------------------------------------------------------------ */
        /* DARK MODE */
        /* ------------------------------------------------------------------ */
        body.dark-mode {
            background: #0f172a;
            color: #e2e8f0;
        }

        body.dark-mode .logo,
        .nav-links a,
        .settings-menu #settingsBtn,
        #theme-toggle {
            color: #ffffff;
        }

        /* Responsive Design */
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

    <!-- Page Header -->
    <section class="page-header">
        <h1>Choose Your Adventure</h1>
        <p>Test your knowledge and skills with our interactive ocean conservation games</p>
    </section>

    <!-- Game Container -->
    <div class="game-container">
        <!-- Quiz Game -->
        <a href="/quiz" class="game-card">
            <div class="difficulty-badge difficulty-challenging">Challenging</div>
            <img src="{{ asset('images/picgames/quiz.png') }}" alt="Quiz Game">
            <div class="game-content">
                <div class="game-title">
                    <i class="fas fa-question-circle game-icon"></i>
                    Quiz Game
                </div>
                <div class="game-description">Test your ocean knowledge with engaging multiple-choice questions</div>
                <div class="game-age">Age Scope: 10–15 years</div>
                <div class="game-stats">
                    <div class="game-stat">
                        <i class="fas fa-user stat-icon"></i>
                        <div class="stat-label">Player/s</div>
                        <div class="stat-value">1</div>
                    </div>
                    <div class="game-stat">
                        <i class="fas fa-clock stat-icon"></i>
                        <div class="stat-label">Duration</div>
                        <div class="stat-value">2 min</div>
                    </div>
                    <div class="game-stat">
                        <i class="fas fa-brain stat-icon"></i>
                        <div class="stat-label">Level</div>
                        <div class="stat-value">Hard</div>
                    </div>
                </div>
            </div>
            <div class="play-btn">
                <i class="fas fa-play"></i>
            </div>
        </a>

        <!-- 4 Pics 1 Word -->
        <a href="/picword" class="game-card">
            <div class="difficulty-badge difficulty-challenging">Challenging</div>
            <img src="{{ asset('images/picgames/picword.png') }}" alt="4 Pics 1 Word Game">
            <div class="game-content">
                <div class="game-title">
                    <i class="fas fa-images game-icon"></i>
                    4 Pics 1 Word
                </div>
                <div class="game-description">Identify marine life and concepts from visual clues</div>
                <div class="game-age">Age Scope: 6–12 years</div>
                <div class="game-stats">
                    <div class="game-stat">
                        <i class="fas fa-user stat-icon"></i>
                        <div class="stat-label">Player/s</div>
                        <div class="stat-value">1</div>
                    </div>
                    <div class="game-stat">
                        <i class="fas fa-clock stat-icon"></i>
                        <div class="stat-label">Duration</div>
                        <div class="stat-value">3 min</div>
                    </div>
                    <div class="game-stat">
                        <i class="fas fa-brain stat-icon"></i>
                        <div class="stat-label">Level</div>
                        <div class="stat-value">Hard</div>
                    </div>
                </div>
            </div>
            <div class="play-btn">
                <i class="fas fa-play"></i>
            </div>
        </a>

        <!-- Crossword Puzzle -->
        <a href="/crossword" class="game-card">
            <div class="difficulty-badge difficulty-challenging">Challenging</div>
            <img src="{{ asset('images/picgames/crossword.png') }}" alt="Crossword Game">
            <div class="game-content">
                <div class="game-title">
                    <i class="fas fa-puzzle-piece game-icon"></i>
                    Crossword Puzzle
                </div>
                <div class="game-description">Solve ocean-themed crossword puzzles and expand your vocabulary</div>
                <div class="game-age">Age Scope: 12–18 years</div>
                <div class="game-stats">
                    <div class="game-stat">
                        <i class="fas fa-user stat-icon"></i>
                        <div class="stat-label">Player/s</div>
                        <div class="stat-value">1</div>
                    </div>
                    <div class="game-stat">
                        <i class="fas fa-clock stat-icon"></i>
                        <div class="stat-label">Duration</div>
                        <div class="stat-value">7 min</div>
                    </div>
                    <div class="game-stat">
                        <i class="fas fa-brain stat-icon"></i>
                        <div class="stat-label">Level</div>
                        <div class="stat-value">Hard</div>
                    </div>
                </div>
            </div>
            <div class="play-btn">
                <i class="fas fa-play"></i>
            </div>
        </a>

        <!-- Clean The Ocean -->
        <a href="/cleanocean" class="game-card">
            <div class="difficulty-badge difficulty-easy">Easy</div>
            <img src="{{ asset('images/picgames/CleanOcean.png') }}" alt="Clean The Ocean Game">
            <div class="game-content">
                <div class="game-title">
                    <i class="fas fa-trash game-icon"></i>
                    Clean The Ocean
                </div>
                <div class="game-description">A fast-paced duel where one player throws trash and the other races to
                    clean the ocean</div>
                <div class="game-age">Age Scope: 8–14 years</div>
                <div class="game-stats">
                    <div class="game-stat">
                        <i class="fas fa-users stat-icon"></i>
                        <div class="stat-label">Player/s</div>
                        <div class="stat-value">2</div>
                    </div>
                    <div class="game-stat">
                        <i class="fas fa-clock stat-icon"></i>
                        <div class="stat-label">Duration</div>
                        <div class="stat-value">5 min</div>
                    </div>
                    <div class="game-stat">
                        <i class="fas fa-brain stat-icon"></i>
                        <div class="stat-label">Level</div>
                        <div class="stat-value">Easy</div>
                    </div>
                </div>
            </div>
            <div class="play-btn">
                <i class="fas fa-play"></i>
            </div>
        </a>

        <!-- Seaweeds & Whirlpools -->
        <a href="/seaweed" class="game-card">
            <div class="difficulty-badge difficulty-easy">Easy</div>
            <img src="{{ asset('images/picgames/Seaweed.png') }}" alt="Seaweeds & Whirlpools Game">
            <div class="game-content">
                <div class="game-title">
                    <i class="fas fa-dice game-icon"></i>
                    Seaweeds & Whirlpools
                </div>
                <div class="game-description">A classic snakes-and-ladders adventure reimagined beneath the waves</div>
                <div class="game-age">Age Scope: 5–10 years</div>
                <div class="game-stats">
                    <div class="game-stat">
                        <i class="fas fa-users stat-icon"></i>
                        <div class="stat-label">Player/s</div>
                        <div class="stat-value">2</div>
                    </div>
                    <div class="game-stat">
                        <i class="fas fa-clock stat-icon"></i>
                        <div class="stat-label">Duration</div>
                        <div class="stat-value">5 min</div>
                    </div>
                    <div class="game-stat">
                        <i class="fas fa-brain stat-icon"></i>
                        <div class="stat-label">Level</div>
                        <div class="stat-value">Easy</div>
                    </div>
                </div>
            </div>
            <div class="play-btn">
                <i class="fas fa-play"></i>
            </div>
        </a>

        <!-- Clean Up Challenge -->
        <a href="/cleanup" class="game-card">
            <div class="difficulty-badge difficulty-easy">Easy</div>
            <img src="{{ asset('images/picgames/TrashCatch.png') }}" alt="Clean Up Challenge Game">
            <div class="game-content">
                <div class="game-title">
                    <i class="fas fa-recycle game-icon"></i>
                    Clean Up Challenge
                </div>
                <div class="game-description">Face off to see who can collect the most falling trash and save the sea
                </div>
                <div class="game-age">Age Scope: 6–12 years</div>
                <div class="game-stats">
                    <div class="game-stat">
                        <i class="fas fa-users stat-icon"></i>
                        <div class="stat-label">Player/s</div>
                        <div class="stat-value">2</div>
                    </div>
                    <div class="game-stat">
                        <i class="fas fa-clock stat-icon"></i>
                        <div class="stat-label">Duration</div>
                        <div class="stat-value">5 min</div>
                    </div>
                    <div class="game-stat">
                        <i class="fas fa-brain stat-icon"></i>
                        <div class="stat-label">Level</div>
                        <div class="stat-value">Easy</div>
                    </div>
                </div>
            </div>
            <div class="play-btn">
                <i class="fas fa-play"></i>
            </div>
        </a>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 SKAGTECH. All rights reserved.</p>
    </footer>

    <script>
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