<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select a Game - Blue Quest</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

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
            padding-top: 90px;
            min-height: 100vh;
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
            padding: 18px 60px;
            background: linear-gradient(90deg, #0077B6 0%, #00B4D8 100%);
            box-shadow: 0 4px 20px rgba(0, 119, 182, 0.15);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        nav.scrolled {
            background: linear-gradient(90deg, #005f8d 0%, #0096b8 100%);
            box-shadow: 0 6px 30px rgba(0, 119, 182, 0.25);
        }

        .logo {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 1.5px;
            color: #fff;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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
            color: white;
            text-decoration: none;
            font-weight: 600;
            position: relative;
            padding: 6px 12px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 3px;
            background: #FF7B54;
            border-radius: 2px;
            transition: width 0.3s ease;
        }

        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .nav-links a:hover::after {
            width: 80%;
        }

        .settings-menu {
            position: relative;
        }

        #settingsBtn {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            color: white;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            gap: 6px;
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
            top: 50px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            min-width: 160px;
            overflow: hidden;
            animation: slideDown 0.3s ease;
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
            display: block;
            padding: 14px 20px;
            text-decoration: none;
            transition: all 0.2s ease;
            font-weight: 500;
            font-size: 14px;
        }

        #settingsDropdown a:first-child {
            color: #0077B6;
            border-bottom: 1px solid #e8f4f8;
        }

        #settingsDropdown a:first-child:hover {
            background: #e8f4f8;
        }

        #settingsDropdown a:last-child {
            color: #ef4444;
        }

        #settingsDropdown a:last-child:hover {
            background: #fee2e2;
        }

        /* ======== PAGE HEADER ======== */
        .page-header {
            text-align: center;
            padding: 60px 20px 40px;
            background: linear-gradient(135deg, rgba(0, 119, 182, 0.05) 0%, rgba(0, 180, 216, 0.05) 100%);
        }

        .page-header h1 {
            font-size: 48px;
            font-weight: 800;
            color: #0077B6;
            margin-bottom: 12px;
        }

        .page-header p {
            font-size: 18px;
            color: #5C677D;
            max-width: 600px;
            margin: 0 auto;
        }

        /* ======== GAME CONTAINER ======== */
        .game-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 32px;
            max-width: 1400px;
            margin: 0 auto;
            padding: 60px 40px 100px;
        }

        .game-card {
            background: #FFFFFF;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 119, 182, 0.08);
            border: 1px solid #E0E6ED;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: block;
        }

        .game-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 50px rgba(0, 119, 182, 0.2);
            border-color: #00B4D8;
        }

        .game-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .game-card:hover img {
            transform: scale(1.05);
        }

        .game-title {
            padding: 24px;
            font-weight: 700;
            font-size: 20px;
            color: #1A1A1A;
            background: #FFFFFF;
            text-align: center;
            transition: all 0.3s ease;
        }

        .game-card:hover .game-title {
            color: #0077B6;
            background: linear-gradient(135deg, rgba(0, 119, 182, 0.05) 0%, rgba(0, 180, 216, 0.05) 100%);
        }

        .game-description {
            padding: 0 24px 24px;
            font-size: 14px;
            color: #5C677D;
            text-align: center;
            line-height: 1.6;
        }

        /* ======== RESPONSIVE ======== */
        @media (max-width: 1024px) {
            nav {
                padding: 15px 40px;
            }

            .page-header h1 {
                font-size: 40px;
            }

            .game-container {
                padding: 50px 30px 80px;
                gap: 28px;
            }
        }

        @media (max-width: 768px) {
            nav {
                padding: 12px 20px;
            }

            .logo {
                font-size: 22px;
            }

            .nav-links {
                gap: 20px;
                font-size: 14px;
            }

            .nav-links a {
                padding: 4px 8px;
            }

            .page-header {
                padding: 40px 20px 30px;
            }

            .page-header h1 {
                font-size: 32px;
            }

            .page-header p {
                font-size: 16px;
            }

            .game-container {
                grid-template-columns: 1fr;
                padding: 40px 20px 60px;
                gap: 24px;
            }

            #settingsBtn {
                font-size: 14px;
                padding: 6px 12px;
            }

            #settingsBtn span {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .page-header h1 {
                font-size: 28px;
            }

            .game-card img {
                height: 180px;
            }

            .game-title {
                font-size: 18px;
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav id="navbar">
        <div class="logo">SKAGTECH</div>
        <div class="nav-links">
            <a href="/games">Games</a>
            <a href="/trivia">Trivias</a>
            <a href="/places">Places</a>
        </div>
        <div class="settings-menu">
            <button id="settingsBtn">
                <span>Settings</span>
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" />
                    <circle cx="12" cy="10" r="3" />
                    <path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662" />
                </svg>
            </button>
            <div id="settingsDropdown">
                <a href="/Uprofile">Profile</a>
                <a href="/">Logout</a>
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
        <a href="/quiz" class="game-card">
            <img src="{{ asset('images/effects/butuan.jpg') }}" alt="Quiz Game">
            <div class="game-title">Quiz Game</div>
            <div class="game-description">Test your ocean knowledge with engaging multiple-choice questions</div>
        </a>

        <a href="/4pic1word" class="game-card">
            <img src="{{ asset('images/effects/butuan.jpg') }}" alt="4 Pics 1 Word Game">
            <div class="game-title">4 Pics 1 Word</div>
            <div class="game-description">Identify marine life and concepts from visual clues</div>
        </a>

        <a href="/crossword" class="game-card">
            <img src="{{ asset('images/effects/butuan.jpg') }}" alt="Crossword Game">
            <div class="game-title">Crossword Puzzle</div>
            <div class="game-description">Solve ocean-themed crossword puzzles and expand your vocabulary</div>
        </a>
    </div>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function () {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 30) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        // Settings dropdown logic
        const settingsBtn = document.getElementById('settingsBtn');
        const settingsDropdown = document.getElementById('settingsDropdown');

        if (settingsBtn && settingsDropdown) {
            settingsBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                settingsDropdown.style.display = settingsDropdown.style.display === 'block' ? 'none' : 'block';
            });

            document.addEventListener('click', function (e) {
                if (settingsDropdown.style.display === 'block') {
                    settingsDropdown.style.display = 'none';
                }
            });
        }
    </script>
</body>

</html>