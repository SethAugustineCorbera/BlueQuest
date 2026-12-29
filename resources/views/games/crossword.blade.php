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

        body {
            font-family: 'Poppins', sans-serif;
            background: #F7F9FB;
            color: #1A1A1A;
            overflow-x: hidden;
            padding-top: 90px;
            min-height: 100vh;
            transition: background 0.3s ease, color 0.3s ease;
        }

        /* Dark Mode Styles */
        body.dark-mode {
            background: #121212;
            color: #E0E0E0;
        }

        body.dark-mode .card,
        body.dark-mode .game-container {
            border-color: #333;
        }


        body.dark-mode .logo {
            color: #ffffff;
        }

        body.dark-mode .nav-links a {
            color: #ffffff;
        }

        body.dark-mode .nav-links a:hover {
            background: rgba(88, 166, 255, 0.1);
            color: #58a6ff;
        }

        body.dark-mode #settingsDropdown {
            position: absolute;
            right: 0;
            top: 50px;
            background: #161b22;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            min-width: 160px;
            overflow: hidden;
            animation: slideDown 0.3s ease;
            z-index: 1001;
        }

        #theme-toggle {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            width: 48px;
            height: 48px;
            border-radius: 50%;
            cursor: pointer;
            color: white;
            font-size: 20px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            justify-content: center;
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

        /* hide hamburger by default; only shown in mobile media query */
        .nav-toggle {
            display: none;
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
            font-weight: 700;
            font-size: 20px;
            position: relative;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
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

        /* Tooltip styles */
        .nav-links a::before {
            content: attr(data-tooltip);
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%) translateY(10px);
            background: #005f8d;
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            z-index: 1001;
            margin-top: 8px;
        }

        .nav-links a:hover::before {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        .settings-menu {
            position: relative;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        #settingsBtn {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 10px 18px;
            border-radius: 10px;
            cursor: pointer;
            color: #ffffff;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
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
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            min-width: 180px;
            overflow: hidden;
            animation: slideDown 0.3s ease;
            z-index: 1001;
        }

        body.dark-mode #settingsDropdown {
            background: #161b22;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
        }

        #settingsDropdown a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 20px;
            text-decoration: none;
            transition: all 0.2s ease;
            font-weight: 500;
            font-size: 15px;
            color: #1A1A1A;
            border-bottom: 1px solid rgba(0, 180, 216, 0.15);
        }

        #settingsDropdown a:first-child {
            color: #0077B6;
        }

        #settingsDropdown a:last-child {
            border-bottom: none;
            color: #ef4444;
        }

        #settingsDropdown a:hover {
            background: rgba(0, 119, 182, 0.08);
        }

        body.dark-mode #settingsDropdown a:hover {
            background: rgba(88, 166, 255, 0.1);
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
            margin-top: -13px;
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
            background: transparent;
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
        @media (max-width: 1200px) {
            .app {
                padding: 20px;
                gap: 20px;
            }

            .side {
                width: 320px;
            }

            .hero-title {
                font-size: 2rem;
            }

            nav {
                padding: 15px 40px;
            }

            nav {
                padding: 15px 30px;
            }

            .nav-links {
                gap: 25px;
                font-size: 14px;
            }

            .app {
                flex-direction: column;
                height: auto;
                padding: 16px;
            }

            .side {
                width: 100%;
                order: -1;
            }

            .map-panel {
                min-height: 400px;
            }

            .info-box {
                position: static;
                margin-top: 20px;
            }

            .place-list {
                max-height: 300px;
            }

            /* show hamburger and collapse menu */
            .nav-toggle {
                display: block;
                background: transparent;
                border: none;
                font-size: 26px;
                color: #fff;
                cursor: pointer;
                margin-right: 15px;
            }

            nav {
                padding: 12px 18px;
            }

            .logo {
                font-size: 20px;
                margin-left: 2px;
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
                align-items: center;
                padding: 0;
                gap: 0;
                max-height: 0;
                overflow: hidden;
                transition: max-height 260ms ease;
                /* reset the desktop centering transform so the menu is visible on small screens */
                transform: none;
                z-index: 999;
            }

            .nav-links a {
                padding: 12px 18px;
                display: block;
                color: #fff;
                text-align: center;
                width: 90%;
                max-width: 420px;
                box-sizing: border-box;
                font-size: 16px;
            }

            /* Show full text on mobile, hide tooltips */
            .nav-links a::before {
                content: attr(data-tooltip);
                position: static;
                transform: none;
                background: transparent;
                color: inherit;
                padding: 0;
                border-radius: 0;
                font-size: inherit;
                font-weight: inherit;
                white-space: normal;
                opacity: 1;
                pointer-events: auto;
                box-shadow: none;
                margin: 0;
                display: inline;
            }

            /* Mobile hover/focus/active styles for hamburger menu items */
            .nav-links a {
                transition: background 180ms ease, transform 160ms ease, padding-left 160ms ease;
            }

            .nav-links a:hover,
            .nav-links a:focus {
                background: rgba(255, 255, 255, 0.08);
                transform: translateX(6px);
                outline: none;
            }

            .nav-links a:active {
                background: rgba(255, 255, 255, 0.12);
                transform: translateX(2px);
            }

            .nav-links.active {
                max-height: 360px;
            }

            #settingsBtn {
                font-size: 14px;
                padding: 6px 12px;
            }

            #settingsBtn span {
                display: none;
            }

            nav {
                padding: 12px 20px;
            }

            .logo {
                font-size: 20px;
            }

            .nav-links {
                gap: 15px;
                font-size: 13px;
            }

            .side h2 {
                font-size: 20px;
            }

            .info-box {
                padding: 18px 20px;
            }

            .info-box h3 {
                font-size: 18px;
            }
        }

        .leaderboard {
            background: transparent;
            border-radius: 1.5rem;
            box-shadow: 0 4px 24px rgba(59, 130, 246, 0.10);
            margin-top: -5px;
            padding: 2rem 1.5rem;
            max-width: 700px;
            width: 100%;
            position: relative;
            overflow: hidden;
            margin-left: 25%;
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
    <nav id="navbar" :class="{ 'scrolled': isScrolled }">
        <div class="logo"><a class="logo" href="/games" style="text-decoration: none; ">&lt; GAMES</a></div>
        <button class="nav-toggle" aria-expanded="false" aria-label="Toggle navigation">☰</button>
        <div class="nav-links">
            <a href="/quiz" @click.prevent="navigate('/quiz')" data-tooltip="Quiz">1</a>
            <a href="/picword" @click.prevent="navigate('/picword')" data-tooltip="4 Pics 1 Word">2</a>
            <a href="/crossword" @click.prevent="navigate('/crossword')" data-tooltip="Crossword">3</a>
            <a href="/cleanocean" data-tooltip="Clean the Ocean">4</a>
            <a href="/seaweed" data-tooltip="Seaweeds & Whirlpools">5</a>
            <a href="/cleanup" data-tooltip="Clean Up">6</a>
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

    <!-- Vue Navbar Component -->
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script>
        const { createApp, ref, onMounted, onUnmounted } = Vue;

        const navbarApp = createApp({
            setup() {
                const isScrolled = ref(false);
                const showSettings = ref(false);
                const themeIcon = ref('🌙');

                const applyTheme = () => {
                    const theme = localStorage.getItem('theme') || 'light';
                    const body = document.body;
                    const html = document.documentElement;

                    if (theme === 'dark') {
                        body.classList.add('dark-mode');
                        html.classList.add('dark');
                        themeIcon.value = '☀️';
                    } else {
                        body.classList.remove('dark-mode');
                        html.classList.remove('dark');
                        themeIcon.value = '🌙';
                    }
                };

                const toggleTheme = () => {
                    const currentTheme = localStorage.getItem('theme') || 'light';
                    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                    localStorage.setItem('theme', newTheme);
                    applyTheme();
                };

                const toggleSettings = () => {
                    showSettings.value = !showSettings.value;
                };

                const navigate = async (url) => {
                    showSettings.value = false;

                    // Skip smooth navigation for logout or external links
                    if (url.includes('/logout') || url.startsWith('http')) {
                        window.location.href = url;
                        return;
                    }

                    // Handle anchor-only links
                    if (url.startsWith('#')) {
                        const element = document.querySelector(url);
                        if (element) {
                            element.scrollIntoView({ behavior: 'smooth' });
                        }
                        return;
                    }

                    try {
                        // Add loading state
                        document.body.style.opacity = '0.7';
                        document.body.style.transition = 'opacity 0.2s ease';

                        // Fetch the new page
                        const response = await fetch(url, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'text/html'
                            }
                        });

                        if (response.ok) {
                            const html = await response.text();
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(html, 'text/html');

                            // Update page content
                            document.body.style.opacity = '0';
                            setTimeout(() => {
                                // Update title
                                document.title = doc.title;

                                // Update main content (everything except navbar)
                                const bodyContent = document.body;
                                const newBodyContent = doc.body;

                                // Get all elements except navbar
                                Array.from(bodyContent.children).forEach(child => {
                                    if (child.id !== 'navbar' && child.tagName !== 'SCRIPT') {
                                        child.remove();
                                    }
                                });

                                // Add new content
                                Array.from(newBodyContent.children).forEach(child => {
                                    if (child.id !== 'navbar' && child.tagName !== 'SCRIPT') {
                                        bodyContent.appendChild(child);
                                    }
                                });

                                // Update history
                                window.history.pushState({}, '', url);

                                // Re-initialize any page-specific scripts
                                const scripts = doc.querySelectorAll('script');
                                scripts.forEach(oldScript => {
                                    const newScript = document.createElement('script');
                                    if (oldScript.src) {
                                        newScript.src = oldScript.src;
                                    } else {
                                        newScript.textContent = oldScript.textContent;
                                    }
                                    document.body.appendChild(newScript);
                                });

                                // Fade in
                                document.body.style.opacity = '1';

                                // Scroll to top
                                window.scrollTo({ top: 0, behavior: 'smooth' });
                            }, 200);
                        } else {
                            // Fallback to normal navigation
                            window.location.href = url;
                        }
                    } catch (error) {
                        console.error('Navigation error:', error);
                        // Fallback to normal navigation
                        window.location.href = url;
                    }
                };

                const handleScroll = () => {
                    const navbar = document.getElementById('navbar');
                    if (navbar) {
                        if (window.scrollY > 30) {
                            navbar.classList.add('scrolled');
                            isScrolled.value = true;
                        } else {
                            navbar.classList.remove('scrolled');
                            isScrolled.value = false;
                        }
                    }
                };

                const closeSettings = (e) => {
                    if (!e.target.closest('.settings-menu')) {
                        showSettings.value = false;
                    }
                };

                onMounted(() => {
                    applyTheme();
                    window.addEventListener('scroll', handleScroll);
                    document.addEventListener('click', closeSettings);
                    handleScroll();

                    // Handle browser back/forward buttons
                    window.addEventListener('popstate', () => {
                        window.location.reload();
                    });
                });

                onUnmounted(() => {
                    document.removeEventListener('click', closeSettings);
                });

                return {
                    isScrolled,
                    showSettings,
                    themeIcon,
                    toggleTheme,
                    toggleSettings,
                    navigate,
                };
            }
        });

        const navbarEl = document.getElementById('navbar');
        if (navbarEl) {
            navbarApp.mount('#navbar');
        }
        // Mobile nav toggle (fallback)
        (function () {
            const toggle = document.querySelector('#navbar .nav-toggle');
            const links = document.querySelector('#navbar .nav-links');
            if (!toggle || !links) return;
            toggle.addEventListener('click', function () {
                links.classList.toggle('active');
                toggle.setAttribute('aria-expanded', links.classList.contains('active'));
            });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') { links.classList.remove('active'); toggle.setAttribute('aria-expanded', false); } });
        })();

        // Settings dropdown toggle (plain-js, matches games.blade.php)
        (function () {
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

            // Theme toggle (plain-js)
            function applyThemePlain() {
                const theme = localStorage.getItem('theme') || 'light';
                const body = document.body;
                const html = document.documentElement;
                const themeToggle = document.getElementById('theme-toggle');

                if (theme === 'dark') {
                    body.classList.add('dark-mode');
                    html.classList.add('dark');
                    if (themeToggle) themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
                } else {
                    body.classList.remove('dark-mode');
                    html.classList.remove('dark');
                    if (themeToggle) themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
                }
            }

            applyThemePlain();

            document.addEventListener('click', function (e) {
                if (e.target && (e.target.id === 'theme-toggle' || e.target.closest('#theme-toggle'))) {
                    const currentTheme = localStorage.getItem('theme') || 'light';
                    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                    localStorage.setItem('theme', newTheme);
                    applyThemePlain();
                }
            });
        })();
    </script>

    <!-- Page Header -->
    <section class="page-header">
        <h1>Ocean Crossword</h1>
        <p>Dive into words of the sea! Solve clues and uncover hidden terms about marine life and ocean conservation.
        </p>
    </section>

    <!-- Game Container -->
    <div class="game-container">
        <a href="/crossworde" class="game-card" style="background:rgb(1, 255, 1)">
            <img src="{{ asset('images/Easy.png') }}" alt="Quiz Game">
            <div class="game-title">Easy</div>
            <div class="game-description"></div>
        </a>

        <a href="/crosswordm" class="game-card" style="background: yellow">
            <img src="{{ asset('images/Medium.png') }}" alt="Quiz Game">
            <div class="game-title">Medium</div>
            <div class="game-description"></div>
        </a>

        <a href="/crosswordh" class="game-card" style="background: red">
            <img src="{{ asset('images/LogoD/Hard.jpg') }}" alt="Quiz Game">
            <div class="game-title">Hard</div>
            <div class="game-description"></div>
        </a>
    </div>

    <!-- Real-time leaderboard: Pusher + Laravel Echo -->
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/laravel-echo/1.11.2/echo.iife.min.js"
        integrity="sha512-5oIh5K2y3g2w1r1q3i7GqF4Cnk2v3Zy6m8k9s4v1fM3kqJ6ZtQ8eQkWlqJk1v0k3Y8Q2wQ9pQ2v1Z3jA6m3Gw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        (function () {
            if (typeof Pusher === 'undefined' || typeof Echo === 'undefined') return;

            try {
                const pusherKey = '{{ env("PUSHER_APP_KEY", "") }}';
                const pusherCluster = '{{ env("PUSHER_APP_CLUSTER", "mt1") }}';
                const wsHost = '{{ env("LARAVEL_WEBSOCKETS_HOST", request()->getHost()) }}';
                const wsPort = {{ env("LARAVEL_WEBSOCKETS_PORT", 6001) }};
                const forceTLS = {{ env("PUSHER_APP_ENCRYPTED", false) ? 'true' : 'false' }};

                window.Echo = new Echo.IIFE({
                    broadcaster: 'pusher',
                    key: pusherKey,
                    cluster: pusherCluster,
                    wsHost: wsHost,
                    wsPort: wsPort,
                    forceTLS: forceTLS,
                    disableStats: true,
                    enabledTransports: ['ws', 'wss'],
                });
            } catch (err) {
                console.error('Echo init error', err);
                return;
            }

            const leaderboardList = document.querySelector('.leaderboard-list');

            function escapeHtml(s) {
                return String(s).replace(/[&<>\"']/g, function (c) { return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]; });
            }

            function renderLeaders(leaders) {
                if (!leaderboardList) return;
                if (!leaders || leaders.length === 0) {
                    leaderboardList.innerHTML = '<li style="justify-content: center; color: #6b7280;">No scores on the leaderboard yet.</li>';
                    return;
                }

                leaderboardList.innerHTML = leaders.map(function (l, idx) {
                    var topClass = idx === 0 ? 'top' : '';
                    return '<li class="' + topClass + '">' +
                        '<span class="leaderboard-rank">' + (idx + 1) + '</span>' +
                        '<span class="leaderboard-name">' + escapeHtml(l.user_name || l.user || '') + '</span>' +
                        '<span class="leaderboard-score">' + escapeHtml(String(l.overall_score ?? l.score ?? '0')) + '</span>' +
                        '</li>';
                }).join('');
            }

            try {
                window.Echo.channel('leaderboard').listen('LeaderboardUpdated', function (e) {
                    if (e && e.leaders) {
                        renderLeaders(e.leaders);
                    }
                });
            } catch (e) {
                console.error('Echo listen error', e);
            }

            (function fetchSnapshot() {
                if (!leaderboardList) return;
                fetch('/api/leaderboard')
                    .then(function (r) { if (!r.ok) throw new Error('network'); return r.json(); })
                    .then(function (data) {
                        // admin returns structured payload; try per-game -> overall
                        if (data && Array.isArray(data.crossword)) {
                            renderLeaders(data.crossword);
                        } else if (data && data.leaders) {
                            renderLeaders(data.leaders);
                        }
                    })
                    .catch(function () {
                        // leave server-rendered list as-is if fetch fails
                    });
                // Render helper — safely render leaderboard rows
                function escapeHtml(str) {
                    return String(str || '').replace(/[&<>"']/g, function (s) {
                        return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[s];
                    });
                }

                function renderLeaders(leaders) {
                    if (!leaderboardList) return;
                    leaderboardList.innerHTML = '';
                    if (!Array.isArray(leaders)) return;
                    leaders.forEach(function (l, idx) {
                        const li = document.createElement('li');
                        if (idx === 0) li.className = 'top';
                        const name = escapeHtml(l.user_name || l.username || l.user_name || 'Unknown');
                        const score = escapeHtml(l.overall_score ?? l.total_score ?? l.score ?? 0);
                        li.innerHTML = `<div style="display:flex;align-items:center;gap:12px;"><div class="leaderboard-rank">${idx + 1}</div><div class="leaderboard-name">${name}</div></div><div class="leaderboard-score">${score}</div>`;
                        leaderboardList.appendChild(li);
                    });
                }

                // Subscribe to server broadcasts if Echo is available
                if (window.Echo) {
                    try {
                        window.Echo.channel('leaderboard').listen('LeaderboardUpdated', function (e) {
                            if (e && e.leaders) {
                                renderLeaders(e.leaders);
                            } else if (e && e.game === 'crossword' && e.leaders) {
                                renderLeaders(e.leaders);
                            }
                        });
                    } catch (err) {
                        console.warn('Echo listener error', err);
                    }
                }

                // Periodic snapshot polling as a fallback and to ensure frequent updates
                async function fetchLeaderboardSnapshot() {
                    try {
                        const res = await fetch('/api/leaderboard');
                        if (!res.ok) return;
                        const data = await res.json();
                        const leaders = data.crossword || data.leaders || data;
                        if (leaders) renderLeaders(leaders);
                    } catch (err) {
                        console.warn('Failed to fetch leaderboard snapshot', err);
                    }
                }

                // initial load and interval
                fetchLeaderboardSnapshot();
                const _leaderboardInterval = setInterval(fetchLeaderboardSnapshot, 3000);

            })();
        })();
        }) ();
    </script>

    <!-- Navbar functionality is now handled by Vue component -->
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
</body>

</html>