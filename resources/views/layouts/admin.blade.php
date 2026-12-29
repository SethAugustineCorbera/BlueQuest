<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard - Blue Quest')</title>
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
            padding-top: 90px;
        }

        /* Dark Mode Styles */
        body.dark-mode,
        .dark body {
            background: #121212;
            color: #E0E0E0;
        }

        body.dark-mode .stat-card,
        .dark .stat-card {
            background: #1e1e1e;
            border-color: #333;
            color: #E0E0E0;
        }

        body.dark-mode .table-card,
        .dark .table-card {
            background: #1e1e1e;
            border-color: #333;
        }

        body.dark-mode .chart-card,
        .dark .chart-card {
            background: #1e1e1e;
            border-color: #333;
        }

        body.dark-mode th,
        body.dark-mode td,
        .dark th,
        .dark td {
            color: #E0E0E0;
            border-color: #333;
        }

        body.dark-mode .sidebar,
        .dark .sidebar {
            background: #1e1e1e;
            border-color: #333;
        }

        body.dark-mode .sidebar-menu a,
        .dark .sidebar-menu a {
            color: #E0E0E0;
        }

        body.dark-mode .page-title,
        .dark .page-title {
            color: #58a6ff;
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

        body.dark-mode nav {
            background: linear-gradient(90deg, #005f8d 0%, #0077B6 100%);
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

        nav.scrolled #theme-toggle {
            color: white;
        }

        body.dark-mode #theme-toggle {
            color: #ffffff;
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

        body.dark-mode .stat-value {
            font-size: 36px;
            font-weight: 800;
            color: #0077B6;
            margin-bottom: 8px;
        }

        #theme-toggle {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid #ffffff;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            cursor: pointer;
            color: #ffffff;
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

        /* ======== NAVBAR ======== */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            padding: 18px 60px;
            background: linear-gradient(90deg, #0077B6 0%, #00B4D8 100%);
            box-shadow: 0 4px 20px rgba(0, 119, 182, 0.15);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .nav-toggle {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            background: rgba(255, 255, 255, 0.15);
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 6px;
            cursor: pointer;
            margin-right: 20px;
            transition: background 0.3s ease, transform 0.2s ease;
            color: white;
        }

        .nav-toggle span {
            width: 20px;
            height: 2px;
            background: currentColor;
            border-radius: 10px;
            transition: transform 0.3s ease;
        }

        .nav-toggle:focus {
            outline: 3px solid rgba(255, 255, 255, 0.5);
            outline-offset: 3px;
        }

        .nav-toggle:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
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
            display: flex;
            margin-left: auto;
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

        .btn-edit,
        .btn-delete {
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

        /* ======== SIDEBAR ======== */
        .sidebar {
            position: fixed;
            left: 0;
            top: 90px;
            width: 260px;
            height: calc(100vh - 90px);
            background: #FFFFFF;
            border-right: 1px solid #E0E6ED;
            padding: 30px 0;
            overflow-y: auto;
            z-index: 900;
            transition: transform 0.3s ease;
        }

        .sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 850;
            display: none;
        }

        body.mobile-sidebar-open {
            overflow: hidden;
        }

        body.mobile-sidebar-open .sidebar-overlay {
            display: block;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin: 8px 20px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            color: #5C677D;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: linear-gradient(135deg, rgba(0, 119, 182, 0.1), rgba(0, 180, 216, 0.1));
            color: #0077B6;
        }

        .sidebar-menu a .icon {
            font-size: 20px;
        }

        /* ======== MAIN CONTENT ======== */
        .main-content {
            margin-left: 260px;
            padding: 40px;
            min-height: calc(100vh - 90px);
        }

        .section {
            display: none;
        }

        .section.active {
            display: block;
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-title {
            font-size: 32px;
            font-weight: 800;
            color: #0077B6;
            margin-bottom: 30px;
        }

        /* ======== STATS CARDS ======== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: #FFFFFF;
            border-radius: 16px;
            padding: 28px;
            border: 1px solid #E0E6ED;
            box-shadow: 0 4px 20px rgba(0, 119, 182, 0.06);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0, 119, 182, 0.12);
            border-color: #00B4D8;
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .stat-label {
            font-size: 14px;
            color: #5C677D;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-icon.blue {
            background: linear-gradient(135deg, rgba(0, 119, 182, 0.1), rgba(0, 180, 216, 0.1));
            color: #0077B6;
        }

        .stat-icon.orange {
            background: rgba(255, 123, 84, 0.1);
            color: #FF7B54;
        }

        .stat-value {
            font-size: 36px;
            font-weight: 800;
            color: #1A1A1A;
            margin-bottom: 8px;
        }


        .stat-change {
            font-size: 13px;
            font-weight: 600;
        }

        .stat-change.positive {
            color: #10b981;
        }

        .stat-change.negative {
            color: #ef4444;
        }

        /* ======== CHART CARD ======== */
        .chart-card {
            background: #FFFFFF;
            border-radius: 16px;
            padding: 28px;
            border: 1px solid #E0E6ED;
            box-shadow: 0 4px 20px rgba(0, 119, 182, 0.06);
            margin-bottom: 40px;
        }

        .chart-header {
            font-size: 20px;
            font-weight: 700;
            color: #0077B6;
            margin-bottom: 24px;
        }

        .simple-chart {
            display: flex;
            align-items: flex-end;
            gap: 12px;
            height: 200px;
            padding: 20px 0;
        }

        .chart-bar {
            flex: 1;
            background: linear-gradient(180deg, #0077B6, #00B4D8);
            border-radius: 8px 8px 0 0;
            position: relative;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .chart-bar:hover {
            opacity: 0.8;
            transform: translateY(-4px);
        }

        .chart-label {
            position: absolute;
            bottom: -30px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 12px;
            color: #5C677D;
            font-weight: 600;
            white-space: nowrap;
        }

        /* ======== TABLE ======== */
        .table-card {
            background: transparent;
            border-radius: 16px;
            padding: 28px;
            border: 1px solid #E0E6ED;
            box-shadow: 0 4px 20px rgba(0, 119, 182, 0.06);
            overflow-x: auto;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .table-title {
            font-size: 20px;
            font-weight: 700;
            color: #0077B6;
        }

        .search-box {
            padding: 10px 16px;
            border: 2px solid #E0E6ED;
            border-radius: 8px;
            font-size: 14px;
            color: #1A1A1A;
            font-family: 'Poppins', sans-serif;
            transition: border-color 0.3s ease;
        }

        .search-box:focus {
            outline: none;
            border-color: #0077B6;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: linear-gradient(135deg, rgba(0, 119, 182, 0.05), rgba(0, 180, 216, 0.05));
        }

        th {
            padding: 16px;
            text-align: left;
            font-size: 13px;
            font-weight: 700;
            color: #5C677D;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #E0E6ED;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #E0E6ED;
            color: #1A1A1A;
            font-size: 14px;
        }

        tbody tr {
            transition: background 0.2s ease;
        }

        tbody tr:hover {
            background: #696a6a;
        }

        .action-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-right: 8px;
        }

        .btn-edit {

            background: #0077B6;
            color: white;
        }

        .btn-edit:hover {
            background: #005f8d;
            transform: translateY(-2px);
        }

        .btn-delete {
            background: #ef4444;
            color: white;
        }

        .btn-delete:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }

        /* ======== FORM ======== */
        .form-card {
            background: #FFFFFF;
            border-radius: 16px;
            padding: 32px;
            border: 1px solid #E0E6ED;
            box-shadow: 0 4px 20px rgba(0, 119, 182, 0.06);
            max-width: 800px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #1A1A1A;
            margin-bottom: 8px;
        }

        .form-input,
        .form-textarea,
        .form-select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #E0E6ED;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            color: #1A1A1A;
            transition: border-color 0.3s ease;
        }

        .form-input:focus,
        .form-textarea:focus,
        .form-select:focus {
            outline: none;
            border-color: #0077B6;
        }

        .form-textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-actions {
            display: flex;
            gap: 16px;
            margin-top: 32px;
        }

        .btn-primary {
            padding: 14px 32px;
            background: #0077B6;
            color: white;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: #005f8d;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 119, 182, 0.25);
        }

        .btn-secondary {
            padding: 14px 32px;
            background: transparent;
            color: #0077B6;
            border: 2px solid #0077B6;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: #0077B6;
            color: white;
            transform: translateY(-2px);
        }

        /* ======== TABS ======== */
        .tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 24px;
            border-bottom: 2px solid #E0E6ED;
            padding-bottom: 0;
        }

        .tab {
            padding: 12px 24px;
            background: transparent;
            border: none;
            border-bottom: 3px solid transparent;
            color: #5C677D;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            bottom: -2px;
        }

        .tab:hover {
            color: #0077B6;
        }

        .tab.active {
            color: #0077B6;
            border-bottom-color: #0077B6;
        }

        /* ======== RESPONSIVE ======== */
        @media (max-width: 1024px) {
            nav {
                justify-content: space-between;
                padding: 16px 24px;
            }

            .nav-toggle {
                display: flex;
            }

            .logo {
                font-size: 24px;
            }

            .sidebar {
                transform: translateX(-260px);
            }

            .sidebar.mobile-open {
                transform: translateX(0);
                box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
            }

            .main-content {
                margin-left: 0;
                padding: 30px 20px;
            }

            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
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
                display: none;
            }

            .page-title {
                font-size: 24px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .table-card {
                padding: 20px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn-primary,
            .btn-secondary {
                width: 100%;
            }
        }

        .tabs {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .tab {
            padding: 10px 18px;
            border-radius: 8px;
            border: 1px solid #0077B6;
            background: transparent;
            color: #0077B6;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .tab.active {
            background: #0077B6;
            color: white;
        }

        .game-panel {
            display: none;
        }

        .game-panel.active {
            display: table;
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
            margin-left: auto;
            margin-right: auto;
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
            justify-content: center;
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

        /* ======== GAME MANAGEMENT ======== */
        .game-management-block {
            display: none;
        }

        .game-management-block.active {
            display: block;
        }

        .management-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .management-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0077B6;
        }

        .difficulty-section {
            margin-bottom: 40px;
            padding: 20px;
            background: transparent;
            border-radius: 12px;
        }

        .difficulty-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #0077B6;
            margin-bottom: 20px;
        }

        .question-card,
        .puzzle-card,
        .crossword-card {
            background: white;
            border: 1px solid #E0E6ED;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0, 119, 182, 0.06);
        }

        .question-header,
        .puzzle-header,
        .crossword-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 2px solid #E0E6ED;
        }

        .question-order,
        .puzzle-order {
            font-weight: 700;
            color: #0077B6;
            font-size: 1.1rem;
        }

        .difficulty-badge {
            padding: 6px 12px;
            background: linear-gradient(135deg, rgba(0, 119, 182, 0.1), rgba(0, 180, 216, 0.1));
            color: #0077B6;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .question-content,
        .puzzle-content,
        .crossword-content {
            color: #1A1A1A;
        }

        .question-content p,
        .puzzle-content p,
        .crossword-content p {
            margin: 8px 0;
            font-size: 14px;
        }

        .question-content ul,
        .puzzle-content ul {
            margin: 8px 0;
            padding-left: 20px;
        }

        .no-data {
            color: #6b7280;
            font-style: italic;
            text-align: center;
            padding: 20px;
        }

        /* ======== MODAL ======== */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 0;
            border: none;
            border-radius: 16px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            animation: modalSlideIn 0.3s ease;
        }

        @keyframes modalSlideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 24px 28px;
            border-bottom: 1px solid #E0E6ED;
            background: linear-gradient(135deg, rgba(0, 119, 182, 0.05), rgba(0, 180, 216, 0.05));
            border-radius: 16px 16px 0 0;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
            color: #0077B6;
        }

        .close {
            color: #6b7280;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.2s;
        }

        .close:hover {
            color: #ef4444;
        }

        .modal-content form {
            padding: 28px;
        }

        .modal-content .form-group {
            margin-bottom: 20px;
        }

        .modal-content small {
            display: block;
            margin-top: 5px;
            font-size: 12px;
            color: #6b7280;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav id="navbar">
        <div class="logo">ADMIN PANEL</div>

        <div class="settings-menu">
            <button id="settingsBtn">
                <span>Settings</span>
                <i class="fas fa-user-circle"></i>
            </button>
            <button id="theme-toggle" title="Toggle Dark Mode">
                <i id="theme-icon" class="fas fa-moon"></i>
            </button>
            <div id="settingsDropdown">
                <a href="/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <ul class="sidebar-menu">
            <li><a href="#" class="active" data-section="dashboard">
                    <span class="icon">📊</span>
                    <span>Dashboard</span>
                </a></li>
            <li><a href="#" data-section="users">
                    <span class="icon">👥</span>
                    <span>Users</span>
                </a></li>
            <li><a href="#" data-section="leaderboard">
                    <span class="icon">🏆</span>
                    <span>Leaderboard</span>
                </a></li>
            <li><a href="#" data-section="games">
                    <span class="icon">🎮</span>
                    <span>Game Management</span>
                </a></li>
        </ul>
    </aside>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <script>
        // Theme toggle (update icon class, keep existing logic compatible)
        (function () {
            function applyTheme() {
                const theme = localStorage.getItem('theme') || 'light';
                const body = document.body;
                const html = document.documentElement;
                const themeIcon = document.getElementById('theme-icon');

                if (theme === 'dark') {
                    body.classList.add('dark-mode');
                    html.classList.add('dark');
                    if (themeIcon) {
                        themeIcon.className = 'fas fa-sun';
                    }
                } else {
                    body.classList.remove('dark-mode');
                    html.classList.remove('dark');
                    if (themeIcon) {
                        themeIcon.className = 'fas fa-moon';
                    }
                }
            }

            applyTheme();

            document.addEventListener('click', function (e) {
                if (e.target && (e.target.id === 'theme-toggle' || e.target.closest('#theme-toggle'))) {
                    const currentTheme = localStorage.getItem('theme') || 'light';
                    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                    localStorage.setItem('theme', newTheme);
                    // allow existing handlers to run first, then update icon
                    setTimeout(applyTheme, 40);
                }
            });
        })();

        document.addEventListener('DOMContentLoaded', function () {
            const settingsBtn = document.getElementById('settingsBtn');
            const settingsDropdown = document.getElementById('settingsDropdown');
            const sidebarLinks = document.querySelectorAll('.sidebar-menu a');
            const sections = document.querySelectorAll('.section');
            const sidebar = document.getElementById('sidebar');
            const menuToggle = document.getElementById('menu-toggle');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            const body = document.body;

            function setSidebarState(open) {
                if (!sidebar) return;
                sidebar.classList.toggle('mobile-open', open);
                body.classList.toggle('mobile-sidebar-open', open);
                if (menuToggle) {
                    menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                }
            }

            function closeSidebarOnMobile() {
                if (window.innerWidth <= 1024) {
                    setSidebarState(false);
                }
            }

            // Settings Dropdown
            settingsBtn.addEventListener('click', () => {
                settingsDropdown.style.display = settingsDropdown.style.display === 'block' ? 'none' : 'block';
            });

            document.addEventListener('click', (e) => {
                if (!settingsBtn.contains(e.target) && !settingsDropdown.contains(e.target)) {
                    settingsDropdown.style.display = 'none';
                }
            });

            if (menuToggle) {
                menuToggle.addEventListener('click', () => {
                    const willOpen = !sidebar.classList.contains('mobile-open');
                    setSidebarState(willOpen);
                });
            }

            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', () => setSidebarState(false));
            }

            // Sidebar Navigation
            sidebarLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();

                    // Deactivate all links and sections
                    sidebarLinks.forEach(l => l.classList.remove('active'));
                    sections.forEach(s => s.classList.remove('active'));

                    // Activate clicked link and corresponding section
                    link.classList.add('active');
                    const sectionId = link.getAttribute('data-section');
                    document.getElementById(sectionId).classList.add('active');

                    closeSidebarOnMobile();
                });
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth > 1024) {
                    setSidebarState(false);
                }
            });
        });
    </script>
    <script>
        const tabs = document.querySelectorAll(".tab");
        const tables = document.querySelectorAll(".game-panel");

        tabs.forEach(tab => {
            tab.addEventListener("click", () => {

                // Remove active state from all tabs
                tabs.forEach(btn => btn.classList.remove("active"));
                tab.classList.add("active");

                // Hide all tables
                tables.forEach(tbl => tbl.classList.remove("active"));

                // Show selected table
                const tableToShow = document.getElementById(tab.dataset.game);
                tableToShow.classList.add("active");
            });
        });
    </script>
    <script>
        // Ensure the theme toggle shows an icon in both light and dark modes
        (function () {
            const svgSun = `
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <circle cx="12" cy="12" r="5"></circle>
                    <line x1="12" y1="1" x2="12" y2="3"></line>
                    <line x1="12" y1="21" x2="12" y2="23"></line>
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                    <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                    <line x1="1" y1="12" x2="3" y2="12"></line>
                    <line x1="21" y1="12" x2="23" y2="12"></line>
                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                    <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                </svg>`;

            const svgMoon = `
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"></path>
                </svg>`;

            function showInlineIcon(mode) {
                // mode: 'light' or 'dark' where 'light' means the page is light and toggle should show moon icon (to switch to dark)
                const btn = document.getElementById('theme-toggle');
                if (!btn) return;

                // Remove previously injected inline icons we created
                btn.querySelectorAll('.inline-theme-icon').forEach(n => n.remove());

                const span = document.createElement('span');
                span.className = 'inline-theme-icon';
                span.style.display = 'inline-flex';
                span.style.alignItems = 'center';
                span.style.justifyContent = 'center';
                span.style.width = '20px';
                span.style.height = '20px';
                span.style.lineHeight = '0';
                span.style.margin = '0';
                span.style.padding = '0';
                span.style.color = getComputedStyle(document.documentElement).getPropertyValue('--theme-icon-color') || (document.body.classList.contains('dark-mode') ? '#fff' : '#111');

                // Show sun when currently dark (sun indicates switch to light), show moon when currently light
                span.innerHTML = (mode === 'dark') ? svgSun : svgMoon;
                btn.appendChild(span);
            }

            function updateInlineIcon() {
                const isDark = document.body.classList.contains('dark-mode') || document.documentElement.classList.contains('dark');
                // If Font Awesome icon exists and is visible, we prefer it — but still ensure inline fallback if it's empty
                const faIcon = document.getElementById('theme-icon');
                if (faIcon) {
                    // If FA seems to render (has bounding box), don't override; but if it's empty (0x0), inject inline icon
                    const rect = faIcon.getBoundingClientRect ? faIcon.getBoundingClientRect() : { width: 0, height: 0 };
                    if (rect.width > 0 && rect.height > 0) {
                        // FA icon present — remove any inline fallback
                        const btn = document.getElementById('theme-toggle');
                        if (btn) btn.querySelectorAll('.inline-theme-icon').forEach(n => n.remove());
                        return;
                    }
                }
                showInlineIcon(isDark ? 'dark' : 'light');
            }

            document.addEventListener('DOMContentLoaded', function () {
                updateInlineIcon();

                // Observe theme-related class changes on <html> and <body>
                const obs = new MutationObserver(function () { updateInlineIcon(); });
                if (document.documentElement) obs.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
                if (document.body) obs.observe(document.body, { attributes: true, attributeFilter: ['class'] });

                // If theme toggle is clicked, update after a short delay to allow other theme handlers to run
                const btn = document.getElementById('theme-toggle');
                if (btn) btn.addEventListener('click', function () { setTimeout(updateInlineIcon, 80); });
            });
        })();
    </script>
</body>

</html>