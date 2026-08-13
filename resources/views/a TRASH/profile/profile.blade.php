<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - Blue Quest</title>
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

        /* ======== PROFILE CONTAINER ======== */
        .profile-container {
            max-width: 900px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .profile-card {
            background: #FFFFFF;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0, 119, 182, 0.12);
            border: 1px solid #E0E6ED;
            overflow: hidden;
            animation: fadeInUp 0.6s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Header Section with Avatar */
        .profile-header {
            background: linear-gradient(135deg, #0077B6 0%, #00B4D8 100%);
            padding: 50px 40px 30px;
            text-align: center;
            position: relative;
        }

        .profile-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 6px solid #FFFFFF;
            object-fit: cover;
            margin: 0 auto 20px;
            display: block;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        }

        .profile-name {
            font-size: 32px;
            font-weight: 800;
            color: #FFFFFF;
            margin-bottom: 8px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .profile-ids {
            display: flex;
            justify-content: center;
            gap: 24px;
            margin-top: 16px;
            flex-wrap: wrap;
        }

        .id-badge {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            color: #FFFFFF;
            font-weight: 600;
        }

        .id-badge span {
            opacity: 0.9;
            margin-right: 6px;
        }

        /* Profile Body */
        .profile-body {
            padding: 40px;
        }

        .profile-section {
            margin-bottom: 32px;
        }

        .profile-section:last-child {
            margin-bottom: 0;
        }

        .section-label {
            font-size: 14px;
            font-weight: 700;
            color: #5C677D;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-label::before {
            content: '';
            width: 4px;
            height: 16px;
            background: #0077B6;
            border-radius: 2px;
        }

        .section-content {
            font-size: 18px;
            color: #1A1A1A;
            line-height: 1.6;
            padding: 16px 20px;
            background: #F7F9FB;
            border-radius: 12px;
            border: 1px solid #E0E6ED;
        }

        .bio-content {
            font-size: 16px;
            color: #5C677D;
            line-height: 1.8;
        }

        /* Action Buttons */
        .profile-actions {
            display: flex;
            gap: 16px;
            margin-top: 32px;
            padding-top: 32px;
            border-top: 1px solid #E0E6ED;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #0077B6;
            color: #FFFFFF;
            box-shadow: 0 6px 20px rgba(0, 119, 182, 0.25);
        }

        .btn-primary:hover {
            background: #005f8d;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 119, 182, 0.35);
        }

        .btn-secondary {
            background: transparent;
            color: #0077B6;
            border: 2px solid #0077B6;
        }

        .btn-secondary:hover {
            background: #0077B6;
            color: #FFFFFF;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 119, 182, 0.25);
        }

        .btn-accent {
            background: #FF7B54;
            color: #FFFFFF;
            box-shadow: 0 6px 20px rgba(255, 123, 84, 0.3);
        }

        .btn-accent:hover {
            background: #e66943;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(255, 123, 84, 0.4);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-top: 32px;
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(0, 119, 182, 0.05), rgba(0, 180, 216, 0.05));
            padding: 20px;
            border-radius: 16px;
            text-align: center;
            border: 1px solid #E0E6ED;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 119, 182, 0.1);
            border-color: #00B4D8;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 800;
            color: #0077B6;
            margin-bottom: 8px;
        }

        .stat-label {
            font-size: 14px;
            color: #5C677D;
            font-weight: 600;
        }

        /* ======== RESPONSIVE ======== */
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

            .profile-container {
                margin: 40px auto;
            }

            .profile-header {
                padding: 40px 20px 20px;
            }

            .profile-avatar {
                width: 120px;
                height: 120px;
            }

            .profile-name {
                font-size: 26px;
            }

            .profile-ids {
                gap: 12px;
            }

            .id-badge {
                font-size: 12px;
                padding: 6px 12px;
            }

            .profile-body {
                padding: 30px 20px;
            }

            .section-content {
                font-size: 16px;
                padding: 14px 16px;
            }

            .profile-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
                gap: 16px;
            }

            #settingsBtn span {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .profile-name {
                font-size: 22px;
            }

            .stat-value {
                font-size: 24px;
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

    <!-- Profile Container -->
    <div class="profile-container">
        <div class="profile-card">
            <!-- Profile Header -->
            <div class="profile-header">
                <img src="https://i.pravatar.cc/300?img=33" alt="User Avatar" class="profile-avatar" id="profileAvatar">
                <h1 class="profile-name" id="profileName">John Michael Doe</h1>
                <div class="profile-ids">
                    <div class="id-badge">
                        <span>Profile ID:</span>
                        <strong id="profileId">P-2024-001</strong>
                    </div>
                    <div class="id-badge">
                        <span>User ID:</span>
                        <strong id="userId">USR-12345</strong>
                    </div>
                </div>
            </div>

            <!-- Profile Body -->
            <div class="profile-body">
                <!-- Birth Date Section -->
                <div class="profile-section">
                    <div class="section-label">
                        📅 Birth Date
                    </div>
                    <div class="section-content" id="birthDate">
                        January 15, 1995
                    </div>
                </div>

                <!-- Bio Section -->
                <div class="profile-section">
                    <div class="section-label">
                        📝 Biography
                    </div>
                    <div class="section-content bio-content" id="userBio">
                        Passionate ocean conservationist and marine biology enthusiast. Dedicated to raising awareness
                        about protecting our oceans and marine ecosystems. Love exploring underwater worlds and
                        educating others about the importance of sustainable fishing practices and coral reef
                        preservation.
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-value">127</div>
                        <div class="stat-label">Games Played</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">89%</div>
                        <div class="stat-label">Success Rate</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">2,450</div>
                        <div class="stat-label">Total Points</div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="profile-actions">
                    <button class="btn btn-primary">Edit Profile</button>
                    <button class="btn btn-secondary">View Achievements</button>
                    <button class="btn btn-accent">Share Profile</button>
                </div>
            </div>
        </div>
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

        // Example: Dynamic profile data loading
        // In a real application, you would fetch this from your Laravel backend
        const profileData = {
            profileId: 'P-2024-001',
            userId: 'USR-12345',
            fullName: 'John Michael Doe',
            birthDate: 'January 15, 1995',
            avatar: 'https://i.pravatar.cc/300?img=33',
            bio: 'Passionate ocean conservationist and marine biology enthusiast. Dedicated to raising awareness about protecting our oceans and marine ecosystems. Love exploring underwater worlds and educating others about the importance of sustainable fishing practices and coral reef preservation.'
        };

        // Populate profile data (you can replace this with Laravel blade syntax or AJAX)
        function loadProfileData(data) {
            document.getElementById('profileId').textContent = data.profileId;
            document.getElementById('userId').textContent = data.userId;
            document.getElementById('profileName').textContent = data.fullName;
            document.getElementById('birthDate').textContent = data.birthDate;
            document.getElementById('profileAvatar').src = data.avatar;
            document.getElementById('userBio').textContent = data.bio;
        }

        // Load profile on page load
        // loadProfileData(profileData);
    </script>
</body>

</html>