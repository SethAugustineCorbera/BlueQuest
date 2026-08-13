<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>User Profile - SKAGTECH</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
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
            min-height: 100vh;
            -webkit-text-size-adjust: 100%;
            transition: background 0.3s ease, color 0.3s ease;
        }


        /* Dark Mode Styles */
        body.dark-mode {
            background: rgb(13, 17, 23);
            color: #E0E0E0;
        }

        body.dark-mode .game-card {
            background: #1e1e1e;
            border-color: #333;
        }

        body.dark-mode .game-card:hover {
            background: #2a2a2a;
        }

        body.dark-mode nav {
            background: linear-gradient(90deg, #005f8d 0%, #0077B6 100%);
        }

        body.dark-mode nav {
            background: #161b22;
            box-shadow: 0 2px 10px rgba(255, 255, 255, 0.05);
        }

        body.dark-mode .logo {
            color: #ffffff;
        }

        body.dark-mode .nav-links a {
            color: #e6edf3;
        }

        body.dark-mode .nav-links a:hover {
            background: rgba(88, 166, 255, 0.1);
            color: #58a6ff;
        }

        body.dark-mode #settingsDropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 50px;
            background: #161b22;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            min-width: 160px;
            overflow: hidden;
            animation: slideDown 0.3s ease;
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
            padding: 0;
            margin: 0;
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

        /* ===== SEARCH FORM in NAV ===== */
        .search-form {
            display: flex;
            align-items: center;
            gap: 8px;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1100;
            width: 420px;
            max-width: 60%;
            margin-left: 455px;

        }

        .search-form input[type="search"] {
            width: 300px;
            max-width: 42vw;
            padding: 10px 12px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            outline: none;
            transition: box-shadow 0.15s ease, background 0.15s ease;
        }

        .search-form input[type="search"]::placeholder {
            color: rgba(255, 255, 255, 0.85);
        }

        .search-form input[type="search"]:focus {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
            background: rgba(255, 255, 255, 0.95);
            color: #0b1220;
        }

        .search-btn {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            padding: 9px 12px;
            border-radius: 10px;
            cursor: pointer;
        }

        .search-btn:hover {
            transform: translateY(-1px);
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
            cursor: pointer;
            text-decoration: none;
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
            display: flex;
            gap: 10px;
            align-items: center;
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

        /* Main Container */
        .profile-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 88px 24px 40px;
        }

        /* Main Grid Layout */
        .profile-layout {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 24px;
            align-items: start;
        }

        /* Card Base */
        .card {
            background: #FFFFFF;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
            border: 1px solid #E0E6ED;
            overflow: hidden;
        }

        .card-body {
            padding: 20px;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 14px;
            margin-bottom: 14px;
            border-bottom: 1px solid #E0E6ED;
        }

        .card-icon {
            font-size: 18px;
            flex-shrink: 0;
        }

        .card-title {
            font-weight: 700;
            font-size: 15px;
            color: #0077B6;
        }

        /* Sidebar */
        .profile-sidebar {
            display: flex;
            flex-direction: column;
            gap: 20px;
            position: sticky;
            top: 88px;
        }

        .profile-header-bg {
            background: linear-gradient(135deg, #0077B6, #00B4D8);
            padding: 28px 20px;
            text-align: center;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 4px solid #FFFFFF;
            object-fit: cover;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
        }

        .profile-name {
            color: white;
            font-size: 18px;
            font-weight: 700;
            margin-top: 12px;
            word-break: break-word;
        }

        .id-badge {
            background: rgba(255, 255, 255, 0.2);
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            color: white;
            margin-top: 8px;
            font-weight: 500;
        }

        .sidebar-section {
            padding: 18px;
            border-top: 1px solid #E0E6ED;
        }

        .sidebar-section-title {
            font-size: 11px;
            font-weight: 700;
            color: #5C677D;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }

        .file-input-wrapper input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 2px dashed #E0E6ED;
            border-radius: 8px;
            font-size: 12px;
            background: #F7F9FB;
            cursor: pointer;
            transition: border-color 0.2s;
            margin-bottom: 12px;
        }

        .file-input-wrapper input[type="file"]:hover {
            border-color: #00B4D8;
        }

        /* Main Content */
        .profile-main {
            display: flex;
            flex-direction: column;
            gap: 20px;
            min-width: 0;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .stat-item {
            background: linear-gradient(135deg, #E0F7FA 0%, #F7F9FB 100%);
            border-radius: 12px;
            padding: 16px 10px;
            text-align: center;
            border: 1px solid #E0E6ED;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 119, 182, 0.12);
        }

        .stat-value {
            font-size: 22px;
            font-weight: 800;
            color: #0077B6;
            line-height: 1.2;
        }

        .stat-label {
            font-size: 10px;
            color: #5C677D;
            margin-top: 4px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* Badges Grid */
        .badges-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .badge-item {
            display: flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, #E0F7FA 0%, #F7F9FB 100%);
            border-radius: 12px;
            padding: 14px;
            border: 1px solid #E0E6ED;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .badge-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 119, 182, 0.12);
        }

        .badge-image {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 3px solid #0077B6;
            object-fit: cover;
            flex-shrink: 0;
        }

        .badge-info {
            flex: 1;
            min-width: 0;
        }

        .badge-name {
            font-weight: 700;
            color: #0077B6;
            font-size: 13px;
            margin-bottom: 2px;
        }

        .badge-description {
            font-size: 11px;
            color: #5C677D;
            line-height: 1.4;
            margin-bottom: 4px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .badge-date {
            font-size: 10px;
            color: #9CA3AF;
            font-weight: 600;
        }

        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            color: #5C677D;
            padding: 40px 20px;
            background: #F7F9FB;
            border-radius: 12px;
            border: 2px dashed #E0E6ED;
        }

        .empty-state-icon {
            font-size: 32px;
            margin-bottom: 10px;
        }

        /* Form Elements */
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        input[type="date"],
        textarea {
            width: 100%;
            border: 1px solid #E0E6ED;
            border-radius: 10px;
            padding: 12px 14px;
            font-family: inherit;
            font-size: 14px;
            background: #F7F9FB;
            color: #1A1A1A;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input[type="date"]:focus,
        textarea:focus {
            outline: none;
            border-color: #0077B6;
            box-shadow: 0 0 0 3px rgba(0, 119, 182, 0.1);
            background: #FFFFFF;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        /* Buttons */
        .btn {
            border: none;
            border-radius: 10px;
            padding: 12px 20px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.2s;
            white-space: nowrap;
            text-align: center;
        }

        .btn-primary {
            background: #0077B6;
            color: white;
        }

        .btn-primary:hover {
            background: #005f8d;
        }

        .btn-accent {
            background: #FF7B54;
            color: white;
        }

        .btn-accent:hover {
            background: #e66943;
        }

        .btn-secondary {
            border: 2px solid #0077B6;
            color: #0077B6;
            background: white;
        }

        .btn-secondary:hover {
            background: #0077B6;
            color: white;
        }

        .btn-full {
            width: 100%;
        }

        .btn-sm {
            padding: 10px 16px;
            font-size: 12px;
        }

        .nav-toggle,
        .search-btn1 {
            display: none;
        }

        /* ======== RESPONSIVE ======== */
        @media (max-width: 1024px) {

            nav {
                padding: 15px 40px;
            }

        }



        /* ======== RESPONSIVE ======== */
        @media (max-width: 1200px) {
            .app {
                padding: 20px;
                gap: 20px;
            }

            .hero-title {
                font-size: 2rem;
            }

            .side {
                width: 320px;
            }

            nav {
                padding: 15px 30px;
            }

            .nav-links {
                gap: 25px;
                font-size: 14px;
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

            .nav-toggle,
            .search-btn1 {
                display: block;
            }

            .search-btn {
                display: none;
            }

            /* show hamburger and collapse menu */
            .nav-toggle {
                display: block;
                background: transparent;
                border: none;
                font-size: 26px;
                color: #fff;
                cursor: pointer;
                position: absolute;
                left: 12px;
                top: 12px;
                z-index: 1201;
                padding: 6px 8px;
            }

            nav {
                padding: 12px 18px;
            }

            .logo {
                font-size: 20px;
                margin-left: 56px;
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
                /* reset the desktop centering transform so the menu is visible on small screens */
                transform: none;
                z-index: 999;
            }

            .nav-links a {
                padding: 12px 18px;
                display: block;
                color: #fff;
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

            .search-form {
                margin-left: 7%;
            }


        }

        @media (max-width: 768px) {

            /* show hamburger and collapse menu */
            .nav-toggle {
                display: block;
                background: transparent;
                border: none;
                font-size: 26px;
                color: #fff;
                cursor: pointer;
                position: absolute;
                left: 12px;
                top: 12px;
                z-index: 1201;
                padding: 6px 8px;
                margin-top: -8px;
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
                /* reset the desktop centering transform so the menu is visible on small screens */
                transform: none;
                z-index: 999;
            }

            .nav-links a {
                padding: 12px 18px;
                display: block;
                color: #fff;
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
                color: transparent;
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

            .search-form {
                margin-left: auto;
                margin-right: auto;
            }


        }

        /* Small Tablet / Large Phone */
        @media (max-width: 768px) {
            nav {
                padding: 14px 16px;
            }

            .logo {
                font-size: 20px;
            }

            .nav-links {
                gap: 12px;
            }

            .nav-links a {
                font-size: 13px;
            }

            .profile-container {
                padding: 72px 16px 24px;
            }

            .profile-layout {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .profile-sidebar {
                position: static;
                gap: 16px;
            }

            .profile-header-bg {
                padding: 24px 16px;
            }

            .profile-avatar {
                width: 90px;
                height: 90px;
            }

            .profile-name {
                font-size: 16px;
            }

            .sidebar-section {
                padding: 16px;
            }

            .card-body {
                padding: 16px;
            }

            .stats-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 10px;
            }

            .stat-item {
                padding: 14px 8px;
            }

            .stat-value {
                font-size: 20px;
            }

            .stat-label {
                font-size: 9px;
            }

            .badges-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }


        }

        /* Mobile */
        @media (max-width: 480px) {
            nav {
                padding: 12px 14px;
            }

            .logo {
                font-size: 18px;
                color: white;
            }

            .nav-links {
                gap: 10px;
            }

            .nav-links a {
                font-size: 12px;
            }

            .profile-container {
                padding: 66px 12px 20px;
            }

            .profile-layout {
                gap: 14px;
            }

            .card {
                border-radius: 12px;
            }

            .profile-header-bg {
                padding: 20px 14px;
            }

            .profile-avatar {
                width: 80px;
                height: 80px;
                border-width: 3px;
            }

            .profile-name {
                font-size: 15px;
                margin-top: 10px;
            }

            .id-badge {
                font-size: 10px;
                padding: 4px 10px;
            }

            .sidebar-section {
                padding: 14px;
            }

            .sidebar-section-title {
                font-size: 10px;
                margin-bottom: 10px;
            }

            .file-input-wrapper input[type="file"] {
                font-size: 11px;
                padding: 8px;
            }

            .card-body {
                padding: 14px;
            }

            .card-header {
                padding-bottom: 12px;
                margin-bottom: 12px;
            }

            .card-title {
                font-size: 14px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 8px;
            }

            .stat-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 14px 16px;
                text-align: left;
            }

            .stat-value {
                font-size: 20px;
                order: 2;
            }

            .stat-label {
                font-size: 11px;
                margin-top: 0;
                order: 1;
                text-transform: none;
            }

            .badge-item {
                padding: 12px;
                gap: 10px;
            }

            .badge-image {
                width: 44px;
                height: 44px;
            }

            .badge-name {
                font-size: 12px;
            }

            .badge-description {
                font-size: 10px;
            }

            .badge-date {
                font-size: 9px;
            }

            .empty-state {
                padding: 30px 16px;
            }

            .empty-state-icon {
                font-size: 28px;
            }

            .empty-state p {
                font-size: 13px;
            }

            input[type="date"],
            textarea {
                padding: 10px 12px;
                font-size: 13px;
            }

            textarea {
                min-height: 80px;
            }

            .btn {
                padding: 11px 16px;
                font-size: 12px;
            }

            .btn-sm {
                padding: 9px 14px;
                font-size: 11px;
            }

            .search-form {
                margin-left: 9%;
            }

            .logo {
                color: transparent;
            }

            body.dark-mode .logo {
                color: transparent;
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
            <a href="/places"><i class="fas fa-map-marker-alt"></i> Places</a>
        </div>

        <!-- keep the existing search form (Vue relies on this) -->
        <form class="search-form" action="/search" method="get" role="search">
            <input type="search" name="q" placeholder="Search by ID or username                       🔎"
                value="{{ request('q') ?? '' }}" />
        </form>

        <div class="settings-menu">

            <button id="theme-toggle" title="Toggle Dark Mode">
                <i class="fas fa-moon"></i>
            </button>

        </div>
    </nav>
    <div id="app">
        <div class="profile-container">
            <div class="profile-layout">
                <!-- Sidebar -->
                <aside class="profile-sidebar">
                    <div class="card">
                        <div class="profile-header-bg">
                            <img :src="avatar" alt="Avatar" class="profile-avatar">
                            <div class="profile-name">@{{ username }}</div>
                            <div class="id-badge">ID: @{{ userId }}</div>
                        </div>

                        <div class="sidebar-section">
                            <div class="sidebar-section-title">Update Photo</div>
                            <div class="form-group">
                                <!-- Read-only view when not editing -->
                                <div v-if="!isEditingProfile" style="display:flex;gap:8px;align-items:center;">
                                    <button class="btn btn-accent btn-full btn-sm" @click="startEditProfile">Upload
                                        Photo</button>
                                </div>

                                <!-- Edit view -->
                                <div v-else style="display:flex;flex-direction:column;gap:8px;">
                                    <input id="profileImageInput" name="image" type="file" @change="handleImageUpload"
                                        accept="image/*">
                                    <div style="display:flex;gap:8px;">
                                        <button class="btn btn-accent btn-full btn-sm" @click="updateImage">Upload
                                            Photo</button>
                                        <button class="btn btn-secondary btn-full btn-sm"
                                            @click="cancelEditProfile">Cancel</button>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="sidebar-section">
                            <div class="sidebar-section-title">Birth Date</div>
                            <div class="form-group">
                                <!-- Read-only view when not editing -->
                                <div v-if="!isEditingBirth" style="display:flex;gap:8px;align-items:center;">
                                    <div style="flex:1;color:#0b1220;font-weight:600;">@{{ birthDisplay }}</div>
                                    <button class="btn btn-accent btn-sm" @click="startEditBirth">Edit</button>
                                </div>

                                <!-- Edit view -->
                                <div v-else style="display:flex;flex-direction:column;gap:8px;">
                                    <input type="date" v-model="editedBirth">
                                    <div style="display:flex;gap:8px;">
                                        <button class="btn btn-accent btn-full btn-sm" @click="saveBirth">Save</button>
                                        <button class="btn btn-secondary btn-full btn-sm"
                                            @click="cancelEditBirth">Cancel</button>
                                    </div>
                                </div>
                            </div>
                            <div style="display:flex;gap:8px;align-items:center;margin-top:50px;background:#b96262">
                                <button class="btn btn-success btn-full btn-sm"><a href="/logout"
                                        style="text-decoration: none;font-size:15px;color:rgb(164, 10, 10)">Logout</a></button>
                            </div>
                        </div>
                    </div>
                </aside>

                <!-- Main Content -->
                <main class="profile-main">
                    <!-- Biography Card -->
                    <div class="card">
                        <div class="card-body">
                            <div class="card-header">
                                <span class="card-icon">📝</span>
                                <h2 class="card-title">Bio</h2>
                            </div>
                            <div class="form-group">
                                <!-- show-mode when not editing -->
                                <div v-if="!isEditingBio" style="display:flex;flex-direction:column;gap:10px;">
                                    <div
                                        style="white-space:pre-wrap;color:#111;min-height:48px;padding:10px;background:#f7f9fb;border-radius:8px;border:1px solid #e0e6ed;">
                                        @{{ displayBio }}
                                    </div>
                                    <div style="text-align:right;">
                                        <button class="btn btn-accent" @click="startEditBio">Update Bio</button>
                                    </div>
                                </div>

                                <!-- edit-mode -->
                                <div v-else style="display:flex;flex-direction:column;gap:8px;">
                                    <textarea v-model="editedBio" rows="4"
                                        placeholder="Tell us about yourself..."></textarea>
                                    <div style="display:flex;gap:8px;justify-content:flex-end;">
                                        <button class="btn btn-accent" @click="saveBio">Save</button>
                                        <button class="btn btn-secondary" @click="cancelEditBio">Cancel</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Stats Card -->
                    <div class="card">
                        <div class="card-body">
                            <div class="card-header">
                                <span class="card-icon">📊</span>
                                <h2 class="card-title">Your Statistics</h2>
                            </div>
                            <div class="stats-grid">
                                <div class="stat-item">
                                    <div class="stat-value">@{{ totalScoreQuiz }}</div>
                                    <div class="stat-label">Quiz Score</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value">@{{ totalScorePicword }}</div>
                                    <div class="stat-label">4 Pics 1 Word</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value">@{{ totalScoreCrossword }}</div>
                                    <div class="stat-label">Crossword</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Badges Card -->
                    <div class="card">
                        <div class="card-body">
                            <div class="card-header">
                                <span class="card-icon">🏆</span>
                                <h2 class="card-title">Badges & Achievements</h2>
                                <div style="margin-left:auto;display:flex;gap:8px;align-items:center;">
                                    <button class="btn btn-sm btn-secondary"
                                        @click.prevent="fetchProfileStats">Refresh</button>
                                </div>
                            </div>
                            <div class="badges-grid">
                                <!-- Client-rendered badges: auto-refreshed from /api/profile-stats -->
                                <div v-if="badges.length === 0" class="empty-state">
                                    <div class="empty-state-icon">🎮</div>
                                    <p>No badges earned yet.<br>Keep playing to unlock achievements!</p>
                                </div>

                                <template v-else>
                                    <div v-for="(badge, idx) in badges" :key="idx" class="badge-item">
                                        <img :src="badge.image ? ('/' + String(badge.image).replace(/^\/+/, '') ) : ('https://via.placeholder.com/60x60/0077B6/FFFFFF?text=' + (badge.name ? badge.name.charAt(0) : '?'))"
                                            :alt="badge.name" class="badge-image"
                                            v-on:error="(e)=>{ e.target.src = 'https://via.placeholder.com/60x60/0077B6/FFFFFF?text=' + (badge.name ? badge.name.charAt(0) : '?') }">
                                        <div class="badge-info">
                                            <div class="badge-name">@{{ badge.name }}</div>
                                            <div class="badge-description">@{{ badge.description }}</div>
                                            <div class="badge-date">Unlocked: @{{ badge.unlocked_at ? (new
                                                Date(badge.unlocked_at)).toLocaleDateString() : '' }}</div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </div>

    <!-- Universal Theme Toggle Script -->
    <script>
        (function () {
            // Apply theme on page load
            function applyTheme() {
                const theme = localStorage.getItem('theme') || 'light';
                const body = document.body;
                const html = document.documentElement;

                if (theme === 'dark') {
                    body.classList.add('dark-mode');
                    html.classList.add('dark');
                } else {
                    body.classList.remove('dark-mode');
                    html.classList.remove('dark');
                }

                // Update toggle button (use Font Awesome icons)
                const toggleBtn = document.getElementById('theme-toggle');
                if (toggleBtn) {
                    toggleBtn.innerHTML = theme === 'dark' ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
                }
            }

            // Initialize theme immediately (before DOM ready)
            applyTheme();

            // Also apply when DOM is ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', applyTheme);
            } else {
                applyTheme();
            }

            // Theme toggle handler (robust to clicks on inner <i> element)
            document.addEventListener('click', function (e) {
                if (e.target && e.target.closest && e.target.closest('#theme-toggle')) {
                    const currentTheme = localStorage.getItem('theme') || 'light';
                    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                    localStorage.setItem('theme', newTheme);
                    applyTheme();
                }
            });
        })();
    </script>

    <script>
        // Hamburger / mobile nav toggle
        (function () {
            const navToggle = document.querySelector('.nav-toggle');
            const navLinks = document.querySelector('.nav-links');
            if (!navToggle || !navLinks) return;

            navToggle.addEventListener('click', function (e) {
                e.stopPropagation();
                const expanded = navToggle.getAttribute('aria-expanded') === 'true';
                navToggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
                navLinks.classList.toggle('active');
            });

            // Close the mobile menu when clicking outside or on link
            document.addEventListener('click', function (e) {
                if (!e.target.closest('.nav-links') && !e.target.closest('.nav-toggle')) {
                    navLinks.classList.remove('active');
                    navToggle.setAttribute('aria-expanded', 'false');
                }
            });
        })();
    </script>

    <script>
        // Autofocus the search input on load and add quick-focus with '/'
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.querySelector('.search-form input[name="q"]');
            if (searchInput) searchInput.focus();

            document.addEventListener('keydown', function (e) {
                if (e.key === '/' && document.activeElement && !['INPUT', 'TEXTAREA'].includes(document.activeElement.tagName)) {
                    e.preventDefault();
                    if (searchInput) searchInput.focus();
                }
            });
        });
    </script>

    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        const { createApp, ref, computed, onMounted, onBeforeUnmount } = Vue;

        axios.defaults.headers.common["X-CSRF-TOKEN"] =
            document.querySelector('meta[name="csrf-token"]').content;

        createApp({
            setup() {
                const username = ref(@json($user->username));
                const userId = ref(@json($user->id));
                const birth = ref(@json(optional($user->profile->birth)->format('Y-m-d') ?? ''));
                const bio = ref(@json($user->profile->bio ?? ''));

                // editing states and edited copies
                const isEditingBirth = ref(false);
                const editedBirth = ref(birth.value);

                const isEditingBio = ref(false);
                const editedBio = ref(bio.value);

                // computed displays
                const birthDisplay = computed(() => birth.value ? birth.value : 'Not set');
                const displayBio = computed(() => bio.value ? bio.value : 'No bio yet — add one!');
                // Initialize avatar from database - use the avatarUrl passed from controller
                const avatar = ref(@json($avatarUrl ?? 'https://i.pravatar.cc/300?img=33'));

                // Store original avatar from database for restoration if needed
                const originalAvatar = ref(avatar.value);

                const totalScoreQuiz = ref(@json($quizScore ?? 0));
                const totalScorePicword = ref(@json($picwordScore ?? 0));
                const totalScoreCrossword = ref(@json($crosswordScore ?? 0));

                // Badges: initialize from server-rendered data but keep reactive for polling
                const badges = ref(@json($badges ?? []));

                // Polling handle
                let pollInterval = null;

                const fetchProfileStats = async () => {
                    try {
                        const resp = await axios.get('/api/profile-stats');
                        if (resp && resp.data) {
                            totalScoreQuiz.value = resp.data.quiz_score ?? totalScoreQuiz.value;
                            totalScorePicword.value = resp.data.picword_score ?? totalScorePicword.value;
                            totalScoreCrossword.value = resp.data.crossword_score ?? totalScoreCrossword.value;

                            // replace badges array from server
                            badges.value = Array.isArray(resp.data.badges) ? resp.data.badges : [];
                        }
                    } catch (err) {
                        console.error('Failed to fetch profile stats', err);
                    }
                };

                onMounted(() => {
                    // initial fetch to make sure we have the latest
                    fetchProfileStats();
                    // poll every 15 seconds
                    pollInterval = setInterval(fetchProfileStats, 15000);

                    // also refresh when tab/window gains focus
                    window.addEventListener('focus', fetchProfileStats);
                    document.addEventListener('visibilitychange', () => {
                        if (document.visibilityState === 'visible') fetchProfileStats();
                    });
                });

                onBeforeUnmount(() => {
                    if (pollInterval) clearInterval(pollInterval);
                    window.removeEventListener('focus', fetchProfileStats);
                });

                const selectedImage = ref(null);
                // editing state for profile image upload (controls show/edit modes)
                const isEditingProfile = ref(false);

                const handleImageUpload = (event) => {
                    const file = event.target.files[0];
                    if (file) {
                        selectedImage.value = file;
                        // Optional: Show preview (will be replaced by database image after upload)
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            // Only show preview, but will be replaced by database image after upload
                            avatar.value = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                };

                const updateImage = async () => {
                    if (!selectedImage.value) {
                        alert("⚠️ Please choose an image first!");
                        return;
                    }
                    const formData = new FormData();
                    formData.append("image", selectedImage.value);

                    try {
                        // Step 1: Upload image to server (saves to storage and database)
                        const response = await axios.post("/update-image", formData);

                        // Step 2: Check if upload was successful
                        if (response.data && response.data.success && response.data.image_url) {
                            // Step 3: Get the translated URL from database response
                            const imageUrlFromDatabase = response.data.image_url;

                            // Step 4: Update avatar with the image URL from database
                            avatar.value = imageUrlFromDatabase;

                            // Step 5: Update original avatar reference
                            originalAvatar.value = imageUrlFromDatabase;

                            // Step 6: Clear the selected image after successful upload
                            selectedImage.value = null;

                            // Step 7: Reset file input
                            const fileInput = document.getElementById('profileImageInput') || document.querySelector('input[type="file"]');
                            if (fileInput) {
                                fileInput.value = '';
                            }
                            isEditingProfile.value = false;
                            alert("✅ Profile picture uploaded, saved to database, and displayed!");
                        } else {
                            alert("❌ Image URL not received from server.");
                        }
                    } catch (error) {
                        console.error(error);
                        // Try to display helpful server validation errors
                        if (error.response && error.response.data) {
                            const data = error.response.data;
                            if (data.errors) {
                                // Laravel validation errors
                                const first = Object.values(data.errors)[0][0];
                                alert(`❌ Failed: ${first}`);
                            } else if (data.message) {
                                alert(`❌ Failed: ${data.message}`);
                            } else if (data.error) {
                                alert(`❌ Failed: ${data.error}`);
                            } else {
                                alert("❌ Failed to update image.");
                            }
                        } else {
                            alert("❌ Failed to update image (network error).");
                        }
                    }
                };

                // legacy API: updateBirthDate uses current birth value (kept for compatibility)
                const updateBirthDate = async () => {
                    try {
                        const response = await axios.post("/update-birth", { birth: birth.value });
                        birth.value = response.data.birth ?? birth.value;
                        alert("✅ Birth date updated!");
                    } catch (error) {
                        console.error(error);
                        alert("❌ Failed to update birth date.");
                    }
                };

                // Profile image edit controls
                const startEditProfile = () => {
                    isEditingProfile.value = true;
                };

                const cancelEditProfile = () => {
                    isEditingProfile.value = false;
                    // clear selection and restore original avatar preview
                    selectedImage.value = null;
                    avatar.value = originalAvatar.value;
                    const fileInput = document.getElementById('profileImageInput') || document.querySelector('input[type="file"]');
                    if (fileInput) fileInput.value = '';
                };

                // new save/cancel helpers for birth editing
                const startEditBirth = () => { isEditingBirth.value = true; editedBirth.value = birth.value; };
                const cancelEditBirth = () => { isEditingBirth.value = false; editedBirth.value = birth.value; };
                const saveBirth = async () => {
                    try {
                        const response = await axios.post('/update-birth', { birth: editedBirth.value });
                        birth.value = response.data.birth ?? editedBirth.value;
                        isEditingBirth.value = false;
                        alert('✅ Birth date updated!');
                    } catch (error) {
                        console.error(error);
                        alert('❌ Failed to update birth date.');
                    }
                };

                // legacy API: updateBio uses current bio value (kept for compatibility)
                const updateBio = async () => {
                    try {
                        const response = await axios.post("/update-bio", { bio: bio.value });
                        bio.value = response.data.bio ?? bio.value;
                        alert("✅ Bio updated!");
                    } catch (error) {
                        console.error(error);
                        alert("❌ Failed to update bio.");
                    }
                };

                // new bio edit workflow
                const startEditBio = () => { isEditingBio.value = true; editedBio.value = bio.value; };
                const cancelEditBio = () => { isEditingBio.value = false; editedBio.value = bio.value; };
                const saveBio = async () => {
                    try {
                        const response = await axios.post('/update-bio', { bio: editedBio.value });
                        bio.value = response.data.bio ?? editedBio.value;
                        isEditingBio.value = false;
                        alert('✅ Bio updated!');
                    } catch (error) {
                        console.error(error);
                        alert('❌ Failed to update bio.');
                    }
                };

                return {
                    username,
                    userId,
                    avatar,
                    bio,
                    birth,
                    // editing state
                    isEditingProfile,
                    isEditingBirth,
                    editedBirth,
                    startEditBirth,
                    cancelEditBirth,

                    saveBirth,
                    birthDisplay,

                    isEditingBio,
                    editedBio,
                    startEditBio,
                    cancelEditBio,
                    saveBio,
                    displayBio,
                    totalScoreQuiz,
                    totalScorePicword,
                    totalScoreCrossword,
                    badges,
                    fetchProfileStats,
                    handleImageUpload,
                    updateImage,
                    startEditProfile,
                    cancelEditProfile,
                    updateBirthDate,
                    updateBio,
                };
            },
        }).mount("#app");
    </script>
    <script>
        // Settings dropdown toggle (navbar)
        (function () {
            const settingsBtn = document.getElementById('settingsBtn');
            const settingsDropdown = document.getElementById('settingsDropdown');
            if (!settingsBtn || !settingsDropdown) return;

            settingsBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                const isOpen = settingsDropdown.style.display === 'block';
                settingsDropdown.style.display = isOpen ? 'none' : 'block';
            });

            // close when clicking outside
            document.addEventListener('click', function (e) {
                if (!e.target.closest('#settingsDropdown') && !e.target.closest('#settingsBtn')) {
                    settingsDropdown.style.display = 'none';
                }
            });

            // close on ESC
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') settingsDropdown.style.display = 'none';
            });
        })();
    </script>
</body>

</html>