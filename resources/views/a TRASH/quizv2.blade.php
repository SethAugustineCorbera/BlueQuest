<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKAGTECH - Select a Game</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --primary: #0077B6;
            --secondary: #00B4D8;
            --accent: #FF7B54;
            --background: #F7F9FB;
            --surface: #FFFFFF;
            --text-primary: #1A1A1A;
            --text-secondary: #5C677D;
            --border: #E0E6ED;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--background);
            color: var(--text-primary);
            margin: 0;
            padding: 0;
            line-height: 1.6;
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
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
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
            background: var(--accent);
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
            background: var(--surface);
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            min-width: 160px;
            overflow: hidden;
            animation: slideDown 0.3s ease;
            border: 1px solid var(--border);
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
            color: var(--primary);
            border-bottom: 1px solid var(--border);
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

        body {
            padding-top: 70px;
        }

        /* ======== HERO SECTION ======== */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 80px 20px;
            text-align: center;
            margin-bottom: 60px;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
        }

        .hero p {
            font-size: 1.25rem;
            max-width: 700px;
            margin: 0 auto 40px;
            font-weight: 400;
            opacity: 0.9;
        }

        .hero-btn {
            background: var(--surface);
            color: var(--primary);
            border: none;
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .hero-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        /* ======== GAME CARDS ======== */
        .games-section {
            padding: 60px 20px;
            background-color: var(--background);
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 50px;
        }

        .games-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .game-card {
            background: var(--surface);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
            border: 1px solid var(--border);
            cursor: pointer;
        }

        .game-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
        }

        .game-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #f3f4f6;
            border-bottom: 1px solid var(--border);
        }

        .game-content {
            padding: 24px;
        }

        .game-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 12px;
        }

        .game-description {
            font-size: 1rem;
            color: var(--text-secondary);
            margin-bottom: 0;
        }

        /* ======== LEADERBOARD ======== */
        .leaderboard-section {
            padding: 80px 20px;
            background-color: var(--secondary);
            background: linear-gradient(135deg, rgba(0, 180, 216, 0.05) 0%, rgba(0, 119, 182, 0.05) 100%);
        }

        .leaderboard {
            background: var(--surface);
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            padding: 40px 30px;
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
        }

        .leaderboard-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 30px;
            text-align: center;
            letter-spacing: 0.02em;
        }

        .leaderboard-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .leaderboard-list li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 12px;
            background: var(--background);
            font-size: 1.1rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .leaderboard-list li:hover {
            background: rgba(0, 180, 216, 0.08);
        }

        .leaderboard-list li.top {
            background: linear-gradient(90deg, rgba(255, 123, 84, 0.15) 0%, rgba(255, 123, 84, 0.05) 100%);
            font-weight: 700;
            color: var(--text-primary);
            font-size: 1.2rem;
        }

        .leaderboard-rank {
            font-weight: 700;
            margin-right: 20px;
            color: var(--primary);
            font-size: 1.2rem;
            min-width: 30px;
            text-align: center;
        }

        .leaderboard-name {
            flex: 1;
            color: var(--text-primary);
        }

        .leaderboard-score {
            font-weight: 700;
            color: var(--accent);
            font-size: 1.1rem;
        }

        /* ======== MODALS ======== */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .modal.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: var(--surface);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            padding: 40px;
            width: 90%;
            max-width: 450px;
            text-align: center;
            transform: translateY(20px);
            transition: transform 0.3s ease;
        }

        .modal.active .modal-content {
            transform: translateY(0);
        }

        .modal-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 30px;
        }

        .difficulty-btn {
            display: block;
            width: 100%;
            padding: 14px;
            margin-bottom: 16px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .difficulty-easy {
            background: var(--primary);
            color: white;
        }

        .difficulty-medium {
            background: var(--secondary);
            color: white;
        }

        .difficulty-hard {
            background: var(--accent);
            color: white;
        }

        .difficulty-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }

        .modal-cancel {
            margin-top: 20px;
            color: var(--text-secondary);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            transition: color 0.2s ease;
        }

        .modal-cancel:hover {
            color: var(--text-primary);
        }

        /* ======== RESPONSIVE DESIGN ======== */
        @media (max-width: 1024px) {
            .nav-links {
                gap: 25px;
            }

            nav {
                padding: 18px 30px;
            }

            .hero h1 {
                font-size: 2.8rem;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            nav {
                padding: 15px 20px;
            }

            .hero {
                padding: 60px 20px;
            }

            .hero h1 {
                font-size: 2.2rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .games-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .hero h1 {
                font-size: 1.8rem;
            }

            .section-title {
                font-size: 1.8rem;
            }

            .modal-content {
                padding: 30px 20px;
            }
        }

        .leaderboard {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 1.5rem;
            box-shadow: 0 4px 24px rgba(59, 130, 246, 0.10);
            margin-top: 3rem;
            padding: 2rem 1.5rem;
            max-width: 600px;
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        .leaderboard-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2563eb;
            margin-bottom: 1.5rem;
            letter-spacing: 0.02em;
            text-align: center;
        }

        .leaderboard-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .leaderboard-list li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.2rem;
            border-radius: 1rem;
            margin-bottom: 0.7rem;
            background: linear-gradient(90deg, #e0e7ff 0%, #f0fdfa 100%);
            font-size: 1.1rem;
            font-weight: 500;
            box-shadow: 0 1px 4px rgba(59, 130, 246, 0.04);
            transition: background 0.2s;
        }

        .leaderboard-list li.top {
            background: linear-gradient(90deg, #facc15 0%, #fde68a 100%);
            font-weight: 700;
            color: #b45309;
            font-size: 1.2rem;
        }

        .leaderboard-rank {
            font-weight: 700;
            margin-right: 1.2rem;
            color: #3b82f6;
            font-size: 1.2rem;
        }

        .leaderboard-name {
            flex: 1;
            color: #1e293b;
        }

        .leaderboard-score {
            font-weight: 700;
            color: #059669;
            font-size: 1.1rem;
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
        <a href="/quize" class="game-card">
            <img src="{{ asset('images/effects/butuan.jpg') }}" alt="Quiz Game">
            <div class="game-title">Quiz Game</div>
            <div class="game-description">Test your ocean knowledge with engaging multiple-choice questions</div>
        </a>

        <a href="/quizm" class="game-card">
            <img src="{{ asset('images/effects/butuan.jpg') }}" alt="4 Pics 1 Word Game">
            <div class="game-title">4 Pics 1 Word</div>
            <div class="game-description">Identify marine life and concepts from visual clues</div>
        </a>

        <a href="/quizh" class="game-card">
            <img src="{{ asset('images/effects/butuan.jpg') }}" alt="Crossword Game">
            <div class="game-title">Crossword Puzzle</div>
            <div class="game-description">Solve ocean-themed crossword puzzles and expand your vocabulary</div>
        </a>
    </div>

    <!-- Modern Leaderboard -->
    <div class="leaderboard mx-auto">
        <div class="leaderboard-title">🏆 Leaderboard</div>
        <ul class="leaderboard-list">
            @if(isset($leaders) && $leaders->count() > 0)
                @foreach($leaders as $i => $leader)
                    <li class="{{ $i === 0 ? 'top' : '' }}">
                        <span class="leaderboard-rank">{{ $i + 1 }}</span>
                        <span class="leaderboard-name">{{ $leader->user_name }}</span>
                        <span class="leaderboard-score">{{ $leader->overall_score }}</span>
                    </li>
                @endforeach
            @else
                <li style="justify-content: center; color: #6b7280;">
                    No scores on the leaderboard yet.
                </li>
            @endif
        </ul>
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

        // Modal functions
        function openModal(id) {
            var modal = document.getElementById(id);
            if (modal) {
                modal.classList.add("active");
            }
        }

        function closeModal(id) {
            var modal = document.getElementById(id);
            if (modal) {
                modal.classList.remove("active");
            }
        }

        // Close modals when clicking outside
        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('modal')) {
                e.target.classList.remove('active');
            }
        });


    </script>
</body>

</html>