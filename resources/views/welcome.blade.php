<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue Quest - Ocean Conservation Adventure</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        :root {
            --bg: #ffffff;
            --fg: #111111;
            --accent: #0b84ff;
        }

        .dark {
            --bg: #0f1720;
            --fg: #f3f4f6;
            --accent: #7dd3fc;
        }

        .modal-manual-open {
            display: flex !important;
        }

        .modal-manual-open .login-modal-content {
            display: flex;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #bebebe;
            color: #1A1A1A;
            overflow-x: hidden;
            line-height: 1.6;
            padding-top: 80px;
        }

        /* Scroll reveal animation */
        .scroll-reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1), transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .scroll-reveal.visible {
            opacity: 1;
            transform: none;
        }

        [x-cloak] {
            display: none !important
        }

        .password-toggle-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 4px;
            font-size: 16px;
            color: #374151;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            line-height: 1;
        }

        .modal-content input[type="password"],
        .login-modal-content input[type="password"],
        #registerModalContent input[type="password"] {
            padding-right: 52px;
        }

        /* Make sure any password input has enough space for the toggle on small screens */
        input[type="password"] {
            padding-right: 52px;
        }

        @media (max-width: 500px) {
            input[type="password"] {
                padding-right: 68px;
            }

            .password-toggle-btn {
                right: 18px;
                font-size: 20px;
            }
        }

        /* Visual focus state for accessibility */
        .password-toggle-btn:focus {
            outline: 2px solid rgba(59, 130, 246, 0.6);
            outline-offset: 2px;
        }

        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */
        /* NAVBAR */
        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */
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
        }

        .nav-toggle {
            display: none;
            cursor: pointer;
            background: none;
            border: none;
        }

        .nav-toggle svg {
            width: 28px;
            height: 28px;
            color: #1A1A1A;
        }

        nav.scrolled .nav-toggle svg {
            color: #FFFFFF;
        }

        .nav-links {
            display: flex;
            gap: 40px;
            font-size: 16px;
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

        .nav-links a:hover {
            color: #005f8d;
            background: rgb(255, 255, 255);
        }

        nav.scrolled .nav-links a:hover {
            color: #000;
            background: rgba(0, 119, 182, 0.05);
        }

        .nav-links a:hover::after {
            width: 70%;
        }

        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */




        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */
        /* HERO SECTION */
        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */
        .hero {
            margin-top: -12px;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            background: url('/images/hero.jpg') no-repeat center/cover;
            text-align: center;
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom,
                    rgba(66, 66, 66, 0.5),
                    rgb(255, 255, 255));
            z-index: 0;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 900px;
            animation: fadeInUp 1s ease;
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

        .hero h1 {
            font-size: clamp(3rem, 10vw, 6.875rem);
            font-weight: 900;
            letter-spacing: 2px;
            color: #FFFFFF;
            margin-bottom: -30px;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        .hero p {
            font-size: 22px;
            color: rgba(255, 255, 255, 0.95);
            margin-bottom: 20px;
            font-weight: 500;
        }

        .btn-primary {
            padding: 16px 48px;
            font-size: 18px;
            font-weight: 700;
            border: none;
            border-radius: 50px;
            background: #FF7B54;
            color: #FFFFFF;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(255, 123, 84, 0.3);
        }

        .btn-primary:hover {
            background: #e66943;
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(255, 123, 84, 0.4);
        }

        .btn-primary:active {
            transform: translateY(-1px);
        }

        /* ----- BUBBLES ANIMATION ----- */
        .bubbles {
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
            pointer-events: none;
        }

        .bubbles span {
            position: absolute;
            bottom: -150px;
            width: 20px;
            height: 20px;
            background: rgb(255, 255, 255);
            border-radius: 50%;
            animation: rise 15s infinite ease-in;
        }

        @keyframes rise {
            0% {
                transform: translateY(0) scale(0.8);
                opacity: 1;
            }

            100% {
                transform: translateY(-1200px) scale(1.2);
                opacity: 0;
            }
        }

        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */



        /* =============================================== */
        /* REDESIGNED SECTIONS CSS */
        /* =============================================== */

        /* Section Header Styles (common for all sections) */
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

        /* Dark mode adjustments */
        body.dark-mode .section-title {
            color: #E0E6ED;
        }

        body.dark-mode .section-description {
            color: #B0B7C3;
        }

        /* =============================================== */
        /* MINI-TRIVIA SECTION */
        /* =============================================== */
        .trivia-section {
            padding: 100px 60px;
            background: #F8FAFD;
            position: relative;
            overflow: hidden;
        }

        .trivia-section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(0, 119, 182, 0.3), transparent);
        }

        .trivia-container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
        }

        .trivia-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 119, 182, 0.15);
            position: relative;
            height: 500px;
            display: none;
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }

        .trivia-card.active {
            display: block;
            animation: fadeInUp 0.8s ease-out;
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

        .trivia-card-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            z-index: 1;
            transition: transform 8s ease;
        }

        .trivia-card:hover .trivia-card-bg {
            transform: scale(1.05);
        }

        .trivia-content {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 50px;
            color: white;
            background: linear-gradient(to top, rgba(0, 40, 85, 0.9) 0%, rgba(0, 40, 85, 0.3) 50%, transparent 100%);
        }

        .trivia-counter {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 3px;
            margin-bottom: 15px;
            opacity: 0.7;
        }

        .trivia-content h3 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.3;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .trivia-content p {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 25px;
            opacity: 0.9;
            max-width: 700px;
        }

        .trivia-tag {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 8px 20px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            align-self: flex-start;
        }

        .trivia-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 40px;
        }

        .trivia-nav-btn {
            background: white;
            border: none;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 10px 30px rgba(0, 119, 182, 0.15);
            transition: all 0.3s ease;
            color: #0077B6;
        }

        .trivia-nav-btn:hover {
            background: #0077B6;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0, 119, 182, 0.25);
        }

        .trivia-dots {
            display: flex;
            gap: 12px;
        }

        .trivia-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(0, 119, 182, 0.2);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .trivia-dot.active {
            background: #0077B6;
            width: 32px;
            border-radius: 6px;
        }

        .trivia-dot:hover {
            background: #0077B6;
        }

        /* Dark mode for trivia */
        body.dark-mode .trivia-section {
            background: #0f1720;
        }

        body.dark-mode .trivia-card {
            background: #1a2635;
            border-color: rgba(255, 255, 255, 0.05);
        }

        /* =============================================== */
        /* ASPECT CARDS SECTION */
        /* =============================================== */
        .aspect-cards-section {
            padding: 100px 60px;
            background: white;
        }

        .aspect-cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .aspect-card {
            position: relative;
            height: 420px;
            perspective: 1500px;
            border-radius: 24px;
        }

        .aspect-card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            text-align: center;
            transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            transform-style: preserve-3d;
            border-radius: 24px;
        }

        .aspect-card:hover .aspect-card-inner {
            transform: rotateY(180deg);
        }

        .aspect-card-front,
        .aspect-card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            border-radius: 24px;
            padding: 40px 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .aspect-card-front {
            background: white;
            border: 1px solid #E0E6ED;
            box-shadow: 0 20px 40px -20px rgba(0, 119, 182, 0.1);
            transition: all 0.4s ease;
        }

        .aspect-card:hover .aspect-card-front {
            box-shadow: 0 30px 60px -20px rgba(0, 119, 182, 0.2);
        }

        .aspect-card-back {
            background: linear-gradient(135deg, #0077B6 0%, #005f8d 100%);
            color: white;
            transform: rotateY(180deg);
        }

        .aspect-card-icon {
            margin-bottom: 25px;
            padding: 20px;
            background: rgba(0, 119, 182, 0.08);
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .aspect-card:hover .aspect-card-front .aspect-card-icon {
            transform: scale(1.1);
            background: rgba(0, 119, 182, 0.15);
        }

        .aspect-card h3 {
            font-size: 28px;
            font-weight: 700;
            color: #0A2E5C;
            margin-bottom: 15px;
        }

        .aspect-card-front p {
            font-size: 16px;
            color: #5C677D;
            line-height: 1.6;
            margin-bottom: 30px;
            max-width: 280px;
        }

        .aspect-card-btn {
            padding: 12px 32px;
            border: 2px solid #0077B6;
            border-radius: 50px;
            background: transparent;
            color: #0077B6;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .aspect-card-btn:hover {
            background: #0077B6;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 119, 182, 0.2);
        }

        .aspect-card-back h4 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .aspect-card-back p {
            font-size: 16px;
            opacity: 0.9;
            line-height: 1.6;
            margin-bottom: 25px;
            max-width: 280px;
        }

        .aspect-card-features {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 30px;
            width: 100%;
            max-width: 280px;
        }

        .aspect-card-features span {
            background: rgba(255, 255, 255, 0.1);
            padding: 10px 15px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
        }

        .aspect-card-back-btn {
            padding: 12px 32px;
            border: 2px solid white;
            border-radius: 50px;
            background: transparent;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .aspect-card-back-btn:hover {
            background: white;
            color: #0077B6;
            transform: translateY(-2px);
        }

        .aspect-card-glow {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: 24px;
            background: radial-gradient(circle at center, rgba(0, 119, 182, 0.1) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.6s ease;
            pointer-events: none;
            z-index: -1;
        }

        .aspect-card:hover .aspect-card-glow {
            opacity: 1;
        }

        /* Dark mode for aspect cards */
        body.dark-mode .aspect-cards-section {
            background: #0f1720;
        }

        body.dark-mode .aspect-card-front {
            background: #1a2635;
            border-color: #2D3748;
        }

        body.dark-mode .aspect-card h3 {
            color: #E0E6ED;
        }

        body.dark-mode .aspect-card-front p {
            color: #B0B7C3;
        }

        /* =============================================== */
        /* MISSION & VISION SECTION */
        /* =============================================== */
        .mission-vision-section {
            padding: 100px 60px;
            background: #F8FAFD;
            position: relative;
            overflow: hidden;
        }

        .mission-vision-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            position: relative;
        }

        .mission-card,
        .vision-card {
            border-radius: 24px;
            overflow: hidden;
            position: relative;
            padding: 50px 40px;
            min-height: 500px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .mission-card {
            background: linear-gradient(135deg, #0077B6 0%, #005f8d 100%);
            color: white;
        }

        .vision-card {
            background: linear-gradient(135deg, #0A2E5C 0%, #082045 100%);
            color: white;
        }

        .mission-card-decoration,
        .vision-card-decoration {
            position: absolute;
            top: 0;
            right: 0;
            width: 200px;
            height: 200px;
            overflow: hidden;
        }

        .mission-wave,
        .vision-wave {
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
        }

        .mission-wave::before,
        .vision-wave::before {
            content: "";
            position: absolute;
            top: 30px;
            right: 30px;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }

        .mission-icon,
        .vision-icon {
            position: absolute;
            top: 70px;
            right: 70px;
            z-index: 2;
        }

        .mission-label,
        .vision-label {
            display: inline-block;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            background: rgba(255, 255, 255, 0.15);
            padding: 8px 20px;
            border-radius: 30px;
            margin-bottom: 20px;
        }

        .mission-card h2,
        .vision-card h2 {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 25px;
            line-height: 1.2;
        }

        .mission-card p,
        .vision-card p {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 40px;
            opacity: 0.9;
        }

        .mission-card p strong,
        .vision-card p strong {
            opacity: 1;
            font-weight: 700;
        }

        .mission-stats {
            display: flex;
            gap: 40px;
            margin-top: 30px;
        }

        .stat {
            text-align: center;
        }

        .stat-value {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 14px;
            opacity: 0.8;
        }

        .vision-features {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 30px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .feature-icon {
            width: 30px;
            height: 30px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .feature-text {
            font-size: 16px;
            font-weight: 500;
        }

        .mission-watermark,
        .vision-watermark {
            position: absolute;
            bottom: 30px;
            left: 40px;
            font-size: 18px;
            font-weight: 800;
            opacity: 0.1;
            letter-spacing: 2px;
        }

        .mission-vision-connector {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .connector-line {
            width: 1px;
            height: 100px;
            background: linear-gradient(to bottom, transparent, #0077B6, transparent);
        }

        .connector-text {
            background: white;
            padding: 10px 25px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            color: #0077B6;
            margin-top: 20px;
            box-shadow: 0 10px 30px rgba(0, 119, 182, 0.15);
            white-space: nowrap;
        }

        /* Dark mode for mission/vision */
        body.dark-mode .mission-vision-section {
            background: #0f1720;
        }

        body.dark-mode .connector-text {
            background: #1a2635;
            color: #7dd3fc;
        }

        /* =============================================== */
        /* RESPONSIVE ADJUSTMENTS */
        /* =============================================== */
        @media (max-width: 1024px) {
            .mission-vision-container {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .mission-vision-connector {
                display: none;
            }

            .trivia-section,
            .aspect-cards-section,
            .mission-vision-section {
                padding: 80px 40px;
            }

            .section-title {
                font-size: 36px;
            }
        }

        @media (max-width: 768px) {

            .trivia-section,
            .aspect-cards-section,
            .mission-vision-section {
                padding: 60px 20px;
            }

            .aspect-cards-container {
                grid-template-columns: 1fr;
            }

            .trivia-card {
                height: 450px;
            }

            .trivia-content {
                padding: 30px;
            }

            .trivia-content h3 {
                font-size: 26px;
            }

            .mission-card,
            .vision-card {
                padding: 40px 30px;
                min-height: 450px;
            }

            .section-title {
                font-size: 32px;
            }

            .section-header {
                margin-bottom: 50px;
            }
        }

        @media (max-width: 480px) {
            .trivia-card {
                height: 400px;
            }

            .mission-stats {
                flex-direction: column;
                gap: 20px;
            }

            .aspect-card {
                height: 380px;
            }

            .aspect-card-front,
            .aspect-card-back {
                padding: 30px 20px;
            }
        }

        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */



        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */
        /* FOOTER */
        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */
        .footer-modern {
            background: #1A1A1A;
            color: #FFFFFF;
            padding: 80px 60px 40px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 50px;
            max-width: 1400px;
            margin: 0 auto 60px;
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

        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */



        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */
        /* MODALS FOR LOGIN, REGISTER AND ABOUT INFO*/
        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(26, 26, 26, 0.7);
            backdrop-filter: blur(4px);
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-content {
            background: #FFFFFF;
            border-radius: 24px;
            padding: 50px;
            max-width: 900px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            display: flex;
            gap: 40px;
            position: relative;
        }

        .modal-side {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .modal-side.bordered {
            border-left: 1px solid #E0E6ED;
            padding-left: 40px;
        }

        .modal-content h2 {
            font-size: 32px;
            color: #0077B6;
            margin-bottom: 20px;
            font-weight: 700;
            text-align: center;
        }

        .modal-content input {
            width: 100%;
            padding: 14px 20px;
            margin-bottom: 16px;
            border-radius: 12px;
            border: 2px solid #E0E6ED;
            background: #FFFFFF;
            color: #1A1A1A;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            transition: border-color 0.3s ease;
        }

        .modal-content input:focus {
            outline: none;
            border-color: #0077B6;
        }

        .password-toggle-btn img {
            background-color: white;
        }

        .modal-content button[type="submit"] {
            width: 100%;
            padding: 14px;
            border-radius: 50px;
            background: #0077B6;
            color: #FFFFFF;
            font-weight: 600;
            font-size: 16px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 8px;
        }

        .modal-content button[type="submit"]:hover {
            background: #005f8d;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 119, 182, 0.3);
        }

        .modal-link {
            margin-top: 20px;
            q text-align: center;
            font-size: 14px;
            color: #5C677D;
        }

        .modal-link button {
            color: #0077B6;
            background: none;
            border: none;
            cursor: pointer;
            font-weight: 600;
            text-decoration: underline;
        }

        .error-message {
            font-size: 13px;
            color: #FF7B54;
            margin-top: -10px;
            margin-bottom: 10px;
            display: block;
        }

        .success-message {
            font-size: 13px;
            color: #10b981;
            margin-top: -10px;
            margin-bottom: 10px;
            display: block;
        }

        /* Guest button in modal */
        .btn-guest {
            width: 100%;
            max-width: 280px;
            padding: 14px;
            border-radius: 50px;
            background: transparent;
            border: 2px solid #0077B6;
            color: #0077B6;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-guest:hover {
            background: #0077B6;
            color: #FFFFFF;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Simple modals for cards */
        .simple-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.7);
            justify-content: center;
            align-items: center;
            z-index: 2000;
        }

        .simple-modal-content {
            background: #FFFFFF;
            color: #1A1A1A;
            padding: 40px;
            border-radius: 20px;
            width: 90%;
            max-width: 500px;
            text-align: center;
            position: relative;
        }

        .simple-modal-content h2 {
            color: #0077B6;
            font-size: 28px;
            margin-bottom: 16px;
        }

        .simple-modal-content p {
            color: #5C677D;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .simple-modal-content button {
            padding: 12px 32px;
            background: #0077B6;
            color: white;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .simple-modal-content button:hover {
            background: #005f8d;
            transform: translateY(-2px);
        }

        .close {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 28px;
            cursor: pointer;
            color: #5C677D;
        }

        #phone {
            display: none;
        }

        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */



        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */
        /*  RESPONSIVE  */
        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */
        @media (max-width: 1024px) {
            nav {
                padding: 15px 40px;
            }

            .hero h1 {
                font-size: 56px;
            }

            #res {
                margin-top: 20px;
                margin-bottom: 10px;
            }
        }

        @media (max-width: 768px) {
            #not {
                display: none;
            }

            #phone {
                display: block;
            }

            nav {
                padding: 12px 18px;
            }

            .logo {
                font-size: 22px;
            }

            .hero {
                margin-top: -20px;
            }

            #res {
                margin-top: 20px;
            }

            .modal-content {
                padding: 30px 20px;
                max-height: 90vh;
                overflow-y: auto;
            }

            .modal-content h2 {
                font-size: 24px;
            }

            .modal-side.bordered {
                border-left: none;
                border-top: 1px solid #E0E6ED;
                padding-left: 0;
                padding-top: 40px;
            }

            .footer-modern {
                padding: 60px 20px 30px;
            }

            .nav-toggle {
                display: block;
                background: transparent;
                border: none;
                font-size: 26px;
                color: var(--fg, #1A1A1A);
                cursor: pointer;
                padding: 6px 10px;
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
                gap: 0;
                padding: 0;
                max-height: 0;
                overflow: hidden;
                transform: translateY(-6px);
                transition: max-height 280ms ease, transform 280ms ease;
                z-index: 999;
            }

            .nav-links a {
                padding: 14px 20px;
                color: #fff;
                text-decoration: none;
                width: 100%;
                display: block;
                border-top: 1px solid rgba(255, 255, 255, 0.06);
                font-weight: 600;
            }

            .nav-links a:first-child {
                border-top: 0;
            }

            .nav-links.active {
                max-height: 420px;
                transform: translateY(0);
            }

            nav {
                padding: 12px 18px;
            }

            .logo {
                font-size: 20px;
            }

            .modal-content.login-modal-content,
            .login-modal-content {
                width: 94% !important;
                max-width: 940px;
                padding: 18px !important;
                border-radius: 14px !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: stretch !important;
                gap: 12px;
            }

            .modal-side,
            .modal-side.bordered {
                width: 100% !important;
                max-width: none !important;
                padding: 18px !important;
                border-left: none !important;
                border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
            }

            .modal-side.bordered {
                border-top: 1px solid rgba(255, 255, 255, 0.12) !important;
            }

            .modal-content .modal-side h2,
            .modal-content .modal-side h3 {
                font-size: 20px !important;
                margin-bottom: 8px !important;
            }

            .modal-content input,
            .modal-content textarea,
            .modal-content button {
                width: 100% !important;
                box-sizing: border-box !important;
            }

            .modal-content,
            .login-modal-content {
                box-shadow: none !important;
                backdrop-filter: none !important;
            }
        }

        @media (max-width: 500px) {

            .modal-content.login-modal-content,
            .login-modal-content {
                width: calc(100% - 20px) !important;
                max-width: 100% !important;
                padding: 14px !important;
                border-radius: 10px !important;
                backdrop-filter: blur(25px) !important;
            }

            .modal-side,
            .modal-side.bordered {
                padding: 12px !important;
            }

            .modal-content input,
            .modal-content textarea {
                padding: 12px !important;
                font-size: 15px !important;
            }

            .modal-content button {
                padding: 12px 14px !important;
                font-size: 15px !important;
            }

            #login {

                display: none;
            }

            .password-toggle-btn {
                background: transparent;
                margin-right: 0;
                right: 18px;
                width: 36px;
                height: 36px;
            }

            #loginModalContent .password-toggle-btn img {
                margin-right: -210px;
                margin-left: 20px;
                background-color: white;
            }
        }

        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */



        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */
        /* DARK MODE */
        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */
        body.dark-mode {
            background: rgb(13, 17, 23);
            color: #e6edf3;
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

        /* HERO SECTION */
        body.dark-mode .hero {
            background: url('/images/hero.jpg') no-repeat center/cover;
        }

        body.dark-mode .hero::after {
            background: linear-gradient(to bottom,
                    rgba(13, 17, 23, 0.7),
                    rgba(0, 0, 0, 0.95));
        }

        body.dark-mode .hero h1 {
            color: #e6edf3;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
        }

        body.dark-mode .hero p {
            color: rgba(230, 237, 243, 0.9);
        }

        body.dark-mode .btn-primary {
            background: #58a6ff;
            color: #0d1117;
            box-shadow: 0 8px 20px rgba(88, 166, 255, 0.3);
        }

        body.dark-mode .btn-primary:hover {
            background: #1f6feb;
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(88, 166, 255, 0.5);
        }

        /* Sections */
        body.dark-mode .trivia-section,
        body.dark-mode .aspect-cards-section,
        body.dark-mode .mission-vision-section {
            background: #0f1720;
        }

        /* Footer */
        body.dark-mode .footer-modern {
            background: #0d1117;
            color: #e6edf3;
        }

        /* Popups & Modals */
        body.dark-mode .login-modal-content,
        body.dark-mode .simple-modal-content {
            background: rgba(40, 44, 52, 0.95);
            color: #e6edf3;
            border: 1px solid #30363d;
        }

        body.dark-mode input {
            background: #161b22;
            color: #e6edf3;
            border: 1px solid #30363d;
        }

        body.dark-mode input::placeholder {
            color: #8b949e;
        }

        body.dark-mode .login-modal-content {
            background: rgba(40, 44, 52, 0.95);
            color: #545454;
        }

        body.dark-mode .login-modal-content input {
            background: #161b22;
            color: #e6edf3;
        }

        body.dark-mode .login-modal-content button {
            background: #58a6ff;
            color: #0d1117;
        }

        body.dark-mode .theme-toggle svg {
            color: #ffffff;
        }

        .modal-manual-open,
        .modal-overlay {
            position: fixed;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 9999;
            background: rgba(0, 0, 0, 0.5);
        }

        .modal-content,
        .login-modal-content {
            margin: 0 auto !important;
            max-width: 900px !important;
            width: 100% !important;
        }

        .modal-content,
        .login-modal-content {
            align-self: center;
            max-height: calc(100vh - 120px);
            overflow-y: auto;
        }

        [x-show="openRegister"]>div {
            width: 420px !important;
            max-width: 90% !important;
            margin: 0 auto !important;
        }

        body.dark-mode .password-toggle-btn {
            background: transparent;
            color: #343434;
            filter: none;
        }

        /* Login-modal specific adjustments to ensure visibility in dark mode */
        #loginModalContent .password-toggle-btn {
            right: 14px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: none;
        }

        #loginModalContent input[type="password"] {
            padding-right: 76px;
        }

        body.dark-mode #loginModalContent .password-toggle-btn {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.08);
        }



        /* Invert the PNGs a bit in dark mode if they're dark icons */
        body.dark-mode #loginModalContent .password-toggle-btn img {
            color: black;
            background-color: white;

        }

        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */



        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */
        /* THEME TOGGLE BUTTON */
        /* ----------------------------------------------------------------------------------------------------------------------------------------------- */
        .card {
            border-radius: 10px;
            padding: 24px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.04), rgba(0, 0, 0, 0.02));
            width: 320px;
            text-align: center;
        }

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

        .btn-loading {
            opacity: 0.8;
            pointer-events: none;
        }

        /* Small-screen mobile nav: center the menu in the middle for <=500px */
        @media (max-width: 600px) {
            .nav-toggle {
                display: block;
                position: absolute;
                right: 14px;
                top: 12px;
                background: transparent;
                border: none;
                font-size: 26px;
                color: #003b5c;
                z-index: 1100;
                cursor: pointer;
            }

            .logo {
                padding-left: 12px;
                z-index: 1110;
            }

            .nav-links {
                display: none;
            }

            .nav-links.active {
                display: flex;
                position: fixed;
                left: 0;
                right: 0;
                top: 56px;
                /* keep a small top gap for the navbar */
                background: linear-gradient(180deg, #0077B6 0%, #005f8d 100%);
                flex-direction: column;
                align-items: center;
                justify-content: flex-start;
                gap: 10px;
                padding: 18px 0 28px;
                z-index: 1200;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
                max-height: calc(100vh - 56px);
                overflow: auto;
            }

            .nav-links.active a {
                font-size: 16px;
                padding: 16px 18px;
                width: 100%;
                text-align: center;
                color: #ffffff;
                font-weight: 700;
                border-bottom: 1px solid rgba(255, 255, 255, 0.06);
                background: transparent;
            }

            .nav-links.active a:last-of-type {
                border-bottom: none;
            }

            /* Theme toggle inside mobile menu: small rounded pill with centered icon */
            #theme-toggle {
                margin-top: 12px;
                width: 46px;
                height: 30px;
                border-radius: 20px;
                background: rgba(255, 255, 255, 0.12);
                border: none;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            #theme-toggle i {
                font-size: 14px;
                color: #ffffff;
            }
        }
    </style>
</head>

<body x-data="{ openLogin: false, openRegister: false }"
    x-on:open-register.window="openLogin = false; openRegister = true"
    x-on:open-login.window="openRegister = false; openLogin = true">

    {{--NAVBAR (from protect - responsive + theme toggle)
    ------------------------------------------------------------------}}
    <nav id="navbar">
        <div class="logo">SKAGTECH</div>

        <button class="nav-toggle" @click="toggleMobileMenu" :aria-expanded="mobileMenu" aria-controls="mobile-nav"
            aria-label="Toggle navigation">☰</button>

        <div id="mobile-nav" class="nav-links" :class="{ 'active': mobileMenu }" :aria-hidden="!mobileMenu">
            <a href="#home" @click.prevent="smoothScroll('#home')">Home</a>
            <a href="#trivia" @click.prevent="smoothScroll('#trivia')">Trivia</a>
            <a href="#aspects" @click.prevent="smoothScroll('#aspects')">Features</a>
            <a href="#mission" @click.prevent="smoothScroll('#mission')">Mission</a>
            <a href="#contact" @click.prevent="smoothScroll('#contact')">Contact</a>
            <a href="/protect">Protect</a>
            <button id="theme-toggle" @click="toggleTheme" title="Toggle Dark Mode"><i :class="themeIcon"></i></button>
        </div>
    </nav>
    {{--END-NAVBAR---------------------------------------------------------------------------------------------------------------------------------------}}

    {{--VUE----------------------------------------------------------------------------------------------------------------------------------------------}}
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script>
        const { createApp, ref, onMounted } = Vue;

        // -----DARK MODE----- \\
        const navbarApp = createApp({
            setup() {
                const mobileMenu = ref(false);
                const isScrolled = ref(false);
                const themeIcon = ref('fas fa-moon');


                const applyTheme = () => {
                    const theme = localStorage.getItem('theme') || 'light';
                    const body = document.body;
                    const html = document.documentElement;

                    if (theme === 'dark') {
                        body.classList.add('dark-mode');
                        html.classList.add('dark');
                        themeIcon.value = 'fas fa-sun';
                    } else {
                        body.classList.remove('dark-mode');
                        html.classList.remove('dark');
                        themeIcon.value = 'fas fa-moon';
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
                };
                //--------------------\\

                // -----Smooth scroll----- \\ 
                const smoothScroll = (target) => {
                    const element = document.querySelector(target);
                    if (element) {
                        element.scrollIntoView({ behavior: 'smooth' });
                        mobileMenu.value = false;
                    } else if (target.startsWith('#')) {
                        const url = window.location.pathname + target;
                        navigate(url);
                    }
                };
                //--------------------\\

                // -----Smooth navigation with fade effect----- \\ 
                const navigate = async (url) => {
                    if (url.includes('/logout') || url.startsWith('http')) {
                        window.location.href = url;
                        return;
                    }

                    if (url.startsWith('#')) {
                        smoothScroll(url);
                        return;
                    }

                    try {
                        document.body.style.opacity = '0.7';
                        document.body.style.transition = 'opacity 0.2s ease';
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

                    // Handle browser back/forward buttons
                    window.addEventListener('popstate', () => {
                        window.location.reload();
                    });
                });

                return {
                    mobileMenu,
                    isScrolled,
                    themeIcon,
                    toggleTheme,
                    toggleMobileMenu,
                    smoothScroll,
                    navigate,
                };
            }
        });

        // Mount navbar app
        const navbarEl = document.getElementById('navbar');
        if (navbarEl) {
            navbarApp.mount('#navbar');
        }
    </script>
    {{--END-VUE-------------------------------------------------------------------------------------------------------------------------------------------}}

    {{--HERO-SECTION--------------------------------------------------------------------------------------------------------------------------------------}}
    <section
        class="hero relative flex min-h-[calc(100vh-80px)] flex-col items-center justify-center overflow-hidden bg-gradient-to-r from-[#0077B6] to-[#00B4D8] p-5 text-center md:p-20"
        id="home">
        <div class="hero-content">
            <h1>BLUE QUEST</h1>
            <p id="res">Embark on an adventure to save the ocean</p>
            <div class="flex justify-center gap-4">
                <button id="get-started-btn" @click="openLogin = true" class="btn-primary">Get Started</button>

            </div>
        </div>

        <!-- Bubbles Animation -->
        <div class="bubbles">
            <span style="left:10%; width:25px; height:25px; animation-delay:0s;"></span>
            <span style="left:90%; animation-delay:1s;"></span>
            <span style="left:30%; width:30px; height:30px; animation-delay:2s;"></span>
            <span style="left:50%; animation-delay:3s;"></span>
            <span style="left:80%; width:18px; height:18px; animation-delay:4s;"></span>
            <span style="left:60%; animation-delay:5s;"></span>
            <span style="left:20%; width:30px; height:30px; animation-delay:6s;"></span>
            <span style="left:40%; animation-delay:7s;"></span>
            <span style="left:70%; width:18px; height:18px; animation-delay:8s;"></span>

            <span style="left:5%; width:25px; height:25px; animation-delay:9s;"></span>
            <span style="left:95%; animation-delay:10s;"></span>
            <span style="left:25%; width:30px; height:30px; animation-delay:12s;"></span>
            <span style="left:55%; animation-delay:13s;"></span>
            <span style="left:85%; width:18px; height:18px; animation-delay:14s;"></span>
            <span style="left:65%; animation-delay:15s;"></span>
            <span style="left:15%; width:30px; height:30px; animation-delay:16s;"></span>
            <span style="left:45%; animation-delay:17s;"></span>
            <span style="left:75%; width:18px; height:18px; animation-delay:18s;"></span>
        </div>
    </section>

    {{--END-HERO-SECTION----------------------------------------------------------------------------------------------------------------------------------}}

    <!-- =============================================== -->
    <!-- REDESIGNED MINI-TRIVIA SECTION (replaces carousel) -->
    <!-- =============================================== -->
    <section class="trivia-section" id="trivia">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle">Did You Know?</span>
                <h2 class="section-title">Ocean Mysteries</h2>
                <p class="section-description">Fascinating facts about our planet's blue heart</p>
            </div>

            <div class="trivia-container">
                <!-- Trivia Card 1 -->
                <div class="trivia-card active" data-index="0">
                    <div class="trivia-card-bg"
                        style="background-image: linear-gradient(rgba(0, 40, 85, 0.7), rgba(0, 40, 85, 0.9)), url('/images/river.png');">
                    </div>
                    <div class="trivia-content">
                        <div class="trivia-counter">01</div>
                        <h3>The ocean has "rivers" underwater</h3>
                        <p>In some parts of the ocean, dense, salty water flows along the seafloor like a river, carving
                            canyons and moving sediments. These underwater currents are so powerful that they can carry
                            more water than all the world's rivers combined.</p>
                        <div class="trivia-tag">Geography</div>
                    </div>
                </div>

                <!-- Trivia Card 2 -->
                <div class="trivia-card" data-index="1">
                    <div class="trivia-card-bg"
                        style="background-image: linear-gradient(rgba(0, 40, 85, 0.7), rgba(0, 40, 85, 0.9)), url('/images/octu.png');">
                    </div>
                    <div class="trivia-content">
                        <div class="trivia-counter">02</div>
                        <h3>Octopuses are legit geniuses</h3>
                        <p>These cephalopods can solve puzzles, open jars, and even use tools. Plus, they have three
                            hearts and blue blood. If stressed, they can regrow a lost arm — talk about resilience.</p>
                        <div class="trivia-tag">Biology</div>
                    </div>
                </div>

                <!-- Trivia Card 3 -->
                <div class="trivia-card" data-index="2">
                    <div class="trivia-card-bg"
                        style="background-image: linear-gradient(rgba(0, 40, 85, 0.7), rgba(0, 40, 85, 0.9)), url('/images/walk.png');">
                    </div>
                    <div class="trivia-content">
                        <div class="trivia-counter">03</div>
                        <h3>Some fish can walk on land</h3>
                        <p>Like the mudskipper, which uses its fins to "walk" and even breathe through its skin while
                            out of water — nature's multitasker.</p>
                        <div class="trivia-tag">Adaptation</div>
                    </div>
                </div>

                <!-- Trivia Card 4 -->
                <div class="trivia-card" data-index="3">
                    <div class="trivia-card-bg"
                        style="background-image: linear-gradient(rgba(0, 40, 85, 0.7), rgba(0, 40, 85, 0.9)), url('/images/deep.png');">
                    </div>
                    <div class="trivia-content">
                        <div class="trivia-counter">04</div>
                        <h3>The deepest fish ever found</h3>
                        <p>Scientists discovered a fish living at 8,178 meters (26,800 feet) in the Mariana Trench.
                            That's deeper than Mount Everest is tall! Life finds a way even in crushing pressure and
                            darkness.</p>
                        <div class="trivia-tag">Exploration</div>
                    </div>
                </div>

                <!-- Trivia Navigation -->
                <div class="trivia-nav">
                    <button class="trivia-nav-btn prev-btn">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M15 18l-6-6 6-6" />
                        </svg>
                    </button>

                    <div class="trivia-dots">
                        <span class="trivia-dot active" data-index="0"></span>
                        <span class="trivia-dot" data-index="1"></span>
                        <span class="trivia-dot" data-index="2"></span>
                        <span class="trivia-dot" data-index="3"></span>
                    </div>

                    <button class="trivia-nav-btn next-btn">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M9 18l6-6-6-6" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- =============================================== -->
    <!-- REDESIGNED ASPECT CARDS SECTION -->
    <!-- =============================================== -->
    <section class="aspect-cards-section" id="aspects">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle">Explore & Engage</span>
                <h2 class="section-title">Interactive Experiences</h2>
                <p class="section-description">Dive into our immersive ocean conservation modules</p>
            </div>

            <div class="aspect-cards-container">
                <!-- Card 1: Games -->
                <div class="aspect-card" data-card="1">
                    <div class="aspect-card-inner">
                        <div class="aspect-card-front">
                            <div class="aspect-card-icon">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#0077B6"
                                    stroke-width="1.5">
                                    <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3>Games</h3>
                            <p>Test your knowledge while having fun with exciting challenges and mini-games!</p>
                            <button class="aspect-card-btn">Learn More</button>
                        </div>
                        <div class="aspect-card-back">
                            <h4>Interactive Simulations</h4>
                            <p>Experience ocean conservation through engaging gameplay mechanics and realistic
                                scenarios.</p>
                            <div class="aspect-card-features">
                                <span>Ocean quiz</span>
                                <span>Ocean garbage coll</span>
                                <span>Marine Rescue Mission</span>
                            </div>
                            <button class="aspect-card-back-btn" onclick="window.location.href='/games'">Start
                                Playing</button>
                        </div>
                    </div>
                    <div class="aspect-card-glow"></div>
                </div>

                <!-- Card 2: Trivia -->
                <div class="aspect-card" data-card="2">
                    <div class="aspect-card-inner">
                        <div class="aspect-card-front">
                            <div class="aspect-card-icon">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#0077B6"
                                    stroke-width="1.5">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M9.09 9a3 3 0 015.83 1c0 2-3 3-3 3m.08 4h.01" />
                                </svg>
                            </div>
                            <h3>Trivia</h3>
                            <p>Learn fascinating facts about the ocean and beyond as you sharpen your mind!</p>
                            <button class="aspect-card-btn">Learn More</button>
                        </div>
                        <div class="aspect-card-back">
                            <h4>Knowledge Base</h4>
                            <p>Expand your understanding of marine ecosystems with our curated collection of ocean
                                facts.</p>
                            <div class="aspect-card-features">
                                <span>Daily Ocean Facts</span>
                                <span>Species Identification</span>
                                <span>Conservation Milestones</span>
                            </div>
                            <button class="aspect-card-back-btn" onclick="window.location.href='/trivia'">Start
                                Learning</button>
                        </div>
                    </div>
                    <div class="aspect-card-glow"></div>
                </div>

                <!-- Card 3: Places -->
                <div class="aspect-card" data-card="3">
                    <div class="aspect-card-inner">
                        <div class="aspect-card-front">
                            <div class="aspect-card-icon">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#0077B6"
                                    stroke-width="1.5">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                            </div>
                            <h3>Places</h3>
                            <p>Explore beautiful seaside spots and must-see destinations across Mindanao!</p>
                            <button class="aspect-card-btn">Learn More</button>
                        </div>
                        <div class="aspect-card-back">
                            <h4>Virtual Expeditions</h4>
                            <p>Discover stunning coastal locations and learn about local conservation efforts.</p>
                            <div class="aspect-card-features">
                                <span>Mindanao Coastlines</span>
                                <span>Marine Sanctuaries</span>
                                <span>Conservation Sites</span>
                            </div>
                            <button class="aspect-card-back-btn" onclick="window.location.href='/places'">Start
                                Exploring</button>
                        </div>
                    </div>
                    <div class="aspect-card-glow"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- =============================================== -->
    <!-- MISSION & VISION SECTION -->
    <!-- =============================================== -->
    <section class="mission-vision-section" id="mission">
        <div class="container">
            <div class="mission-vision-container">
                <!-- Mission Card -->
                <div class="mission-card">
                    <div class="mission-card-decoration">
                        <div class="mission-wave"></div>
                        <div class="mission-icon">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF"
                                stroke-width="1.5">
                                <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M23 21v-2a4 4 0 00-3-3.87m-4-12a4 4 0 010 7.75" />
                            </svg>
                        </div>
                    </div>
                    <div class="mission-content">
                        <span class="mission-label">Our Purpose</span>
                        <h2>Mission</h2>
                        <p>Blue Quest is designed to raise awareness about marine conservation through <strong>fun and
                                interactive experiences</strong>. We're committed to transforming how people connect
                            with ocean preservation.</p>
                        <div class="mission-stats">
                            <div class="stat">
                                <div class="stat-value">10K+</div>
                                <div class="stat-label">Active Learners</div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">500+</div>
                                <div class="stat-label">Conservation Facts</div>
                            </div>
                        </div>
                    </div>
                    <div class="mission-watermark">BLUE QUEST</div>
                </div>

                <!-- Vision Card -->
                <div class="vision-card">
                    <div class="vision-card-decoration">
                        <div class="vision-wave"></div>
                        <div class="vision-icon">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF"
                                stroke-width="1.5">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 6v6l4 2" />
                            </svg>
                        </div>
                    </div>
                    <div class="vision-content">
                        <span class="vision-label">Our Future</span>
                        <h2>Vision</h2>
                        <p>We combine learning and gaming, allowing players to <strong>enjoy while gaining
                                knowledge</strong> about ocean sustainability. Our goal is to create a generation of
                            ocean advocates through immersive education.</p>
                        <div class="vision-features">
                            <div class="feature">
                                <div class="feature-icon">✓</div>
                                <div class="feature-text">Interactive Learning</div>
                            </div>
                            <div class="feature">
                                <div class="feature-icon">✓</div>
                                <div class="feature-text">Gamified Conservation</div>
                            </div>
                            <div class="feature">
                                <div class="feature-icon">✓</div>
                                <div class="feature-text">Real-world Impact</div>
                            </div>
                        </div>
                    </div>
                    <div class="vision-watermark">OCEAN FUTURE</div>
                </div>

                <!-- Connecting Element -->
                <div class="mission-vision-connector">
                    <div class="connector-line"></div>
                    <div class="connector-text">Together for our oceans</div>
                </div>
            </div>
        </div>
    </section>

    {{--FOOTER-SECTION-------------------------------------------------------------------------------------------------------------------------------------}}
    <footer class="footer-modern" id="contact">
        <div class="footer-content">
            <div class="footer-brand">
                <h2>Blue Quest</h2>
                <p>Empowering ocean awareness and adventure through interactive education.</p>
            </div>
            <div class="footer-contact">
                <h3>Contact</h3>
                <ul>
                    <li>📧 info@bluequest.com</li>
                    <li>📱 +63 912 345 6789</li>
                </ul>
            </div>
            <div class="footer-social">
                <h3>Follow Us</h3>
                <div class="footer-social-icons">
                    <a href="#" title="Facebook">f</a>
                    <a href="#" title="Instagram">📷</a>
                    <a href="#" title="Twitter">🐦</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; <span id="footer-year"></span> Blue Quest. All rights reserved.
        </div>
    </footer>
    {{--END-FOOTER-SECTION--------------------------------------------------------------------------------------------------------------------------}}

    {{--LOGIN-MODAL---------------------------------------------------------------------------------------------------------------------------------}}
    <div id="not" x-show="openLogin" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
        @keydown.escape.window="openLogin=false" style="position:fixed;
        left:0;
        top:0;
        right:0;
        bottom:0;
        display:flex;
        align-items:center;
        justify-content:center;
        background:rgba(0,0,0,0.5);
        z-index:9999;">

        <div id="loginModalContent" @click.away="openLogin=false"
            class="modal-content login-modal-content overflow-hidden rounded-[25px]" style="
            background:rgba(255,255,255,0.12);
            backdrop-filter:blur(25px);
            border:1px solid rgba(255,255,255,0.3);
            box-shadow:0 10px 30px rgba(0,0,0,0.3);
            top:100px;
        ">

            <!-- LEFT SIDE: LOGIN -->
            <div class="modal-side" style="
            padding:50px 30px;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            flex:1;
        ">
                <h2 class="text-3xl font-bold text-center mb-4" style="color:white;
                    font-size:32px;
                    font-weight:700;
                    margin-bottom:15px;">
                    Welcome Back
                </h2>

                <form id="loginForm" @submit.prevent="submitLogin" action="/login" method="POST" class="space-y-4"
                    style="width:100%;
                    max-width:300px;
                    margin-top:10px;">
                    @csrf

                    <input v-model="email" @input="errorEmail = ''" type="email" id="login-email" name="email"
                        placeholder="Email" required style="width:100%;
                        padding:14px 18px;
                        margin-bottom:10px;
                        border-radius:10px;
                        border:none;
                        outline:none;
                        background:white;
                        color:black;
                        font-size:15px;">
                    <span v-if="errorEmail" style="font-size:13px;color:red">@{{ errorEmail }}</span>


                    <div style="position:relative;width:100%;margin-bottom:10px;">
                        <input v-model="password" @input="errorPassword = ''" type="password" id="login-password"
                            name="password" placeholder="Password" required minlength="8" maxlength="18" style="width:100%;
                        padding:14px 18px;
                        margin-bottom:5px;
                        border-radius:10px;
                        border:none;
                        outline:none;
                        background:white;
                        color:black;
                        font-size:15px;">
                    </div>
                    <span v-if="errorPassword" style="font-size:13px;color:red">@{{ errorPassword }}</span>

                    <button type="submit" id="btnn" style="width:100%;
                        padding:13px;
                        border-radius:50px;
                        background:#2f66b8;
                        color:white;
                        font-weight:600;
                        font-size:15px;
                        border:none;
                        cursor:pointer;
                        transition:0.3s;
                        margin-top:10px;">
                        Login
                    </button>
                </form>

                <p class="mt-6 text-center text-sm" style="color:white;margin-top:18px;font-size:14px;">
                    Don't have an account?
                    <button type="button" onclick="openRegisterFromLogin()"
                        style="color:#2f66b8;background:none;border:none;cursor:pointer;font-weight:600;">Register</button>
                </p>
            </div>

            <!-- RIGHT SIDE: GUEST -->
            <div class="modal-side bordered" style="
            padding:50px 40px;
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;
            flex:1;
            border-left:1px solid rgba(255,255,255,0.2);
        ">
                <h3 class="text-2xl font-bold mb-3" style="color:white;font-size:26px;margin-bottom:15px;">
                    Continue as Guest
                </h3>
                <p class="text-sm mb-6 text-center"
                    style="color:rgba(255,255,255,0.85);font-size:14px;margin-bottom:25px;">
                    Explore the simulator without an account.
                </p>
                <button id="guestEnterBtn" type="button" style="width:80%;
                    max-width:260px;
                    padding:13px;
                    border-radius:50px;
                    background:#2f66b8;
                    color:white;
                    font-weight:600;
                    font-size:15px;
                    border:none;
                    cursor:pointer;
                    transition:0.3s;">
                    Enter as Guest
                </button>
            </div>
        </div>
    </div>

    <!-- REGISTER -->
    <div x-show="openRegister" x-cloak class="fixed inset-0 z-50 flex items-center justify-center" style="
    background:rgba(0,0,0,0.5);
    padding:20px;
    position:fixed; 
    left:0; 
    top:0; 
    right:0; 
    bottom:0; 
    display:flex; 
    align-items:center; 
    justify-content:center; 
    z-index:9999;
    ">

        <div id="registerModalContent" @click.away="openRegister=false" style="
        padding:40px 35px;
        top:100px;
        border-radius:25px;
        box-shadow:0 10px 30px rgba(0,0,0,0.3);
        width:420px;
        max-width:90%;
        background:rgba(255,255,255,0.12);
        backdrop-filter: blur(25px);
        border:1px solid rgba(255,255,255,0.3);
        
    ">

            <h2 style="font-size:28px;font-weight:700;text-align:center;color:white;margin-bottom:10px;">
                Create your account
            </h2>
            <p style="text-align:center;font-size:14px;color:rgba(255,255,255,0.85);margin-bottom:18px;">
                It's fast and easy
            </p>

            <form id="registerForm" @submit.prevent="submitRegister" method="POST" action="/register" class="space-y-4"
                style="width:100%;margin-top:10px;">
                @csrf

                <input type="text" id="username" name="username" v-model="username"
                    @input="username = $event.target.value" placeholder="Username" required minlength="5" maxlength="18"
                    value="{{ old('username') }}" style="width:100%;
                    padding:14px 18px;
                    border-radius:10px;
                    border:none;
                    background:white;
                    color:black;
                    font-size:15px;
                    outline:none;
                    margin-bottom:10px;">
                <span v-if="errors.username" style="font-size:13px;color:red">@{{ errors.username }}</span>

                <input type="email" id="email" name="email" v-model="email" @input="email = $event.target.value"
                    placeholder="Email" value="{{ old('email') }}" required style="width:100%;
                    padding:14px 18px;
                    border-radius:10px;
                    border:none;
                    background:white;
                    color:black;
                    font-size:15px;
                    outline:none;
                    margin-bottom:10px;">
                <span v-if="errors.email" style="font-size:13px;color:red">@{{ errors.email }}</span>

                <div style="position:relative;width:100%;margin-bottom:10px;">
                    <input type="password" id="password" name="password" v-model="password"
                        @input="password = $event.target.value" placeholder="Password" required minlength="8"
                        maxlength="18" style="width:100%;
                        padding:14px 18px;
                        border-radius:10px;
                        border:none;
                        background:white;
                        color:black;
                        font-size:15px;
                        outline:none;">
                </div>

                <div style="position:relative;width:100%;margin-bottom:15px;">
                    <input type="password" id="passwordconfirm" name="password_confirmation" v-model="passwordconfirm"
                        @input="passwordconfirm = $event.target.value" placeholder="Confirm Password" required
                        minlength="8" maxlength="18" style="width:100%;
                        padding:14px 18px;
                        border-radius:10px;
                        border:none;
                        background:white;
                        color:black;
                        font-size:15px;
                        outline:none;">
                </div>
                <span v-if="errors.password" style="font-size:13px;color:red">@{{ errors.password }}</span>

                <button type="submit" id="register-btn" style="width:100%;
                    padding:13px;
                    border-radius:50px;
                    background:#2f66b8;
                    color:white;
                    font-weight:600;
                    font-size:15px;
                    border:none;
                    cursor:pointer;
                    transition:0.3s;">
                    Register
                </button>
            </form>

            <p class="mt-4 text-center text-sm" style="color:white;margin-top:18px;">
                Already have an account?
                <button type="button" onclick="openLoginFromRegister()"
                    style="color:#2f66b8;background:none;border:none;cursor:pointer;font-weight:600;">
                    Log In
                </button>
            </p>
        </div>
    </div>
    {{--END-LOGIN-MODAL-----------------------------------------------------------------------------------------------------------------------------------}}


    {{--CARD-MODALS-----------------------------------------------------------------------------------------------------------------------------------}}
    <div class="simple-modal" id="modal1">
        <div class="simple-modal-content">
            <span class="close" onclick="closeModal(1)">&times;</span>
            <h2>Games</h2>
            <p>Test your knowledge while having fun with exciting challenges and mini-games!</p>
            <button onclick="window.location.href='/games'">Start Playing</button>
        </div>
    </div>
    <div class="simple-modal" id="modal2">
        <div class="simple-modal-content">
            <span class="close" onclick="closeModal(2)">&times;</span>
            <h2>Trivia</h2>
            <p>Learn fascinating facts about the ocean and beyond as you sharpen your mind!</p>
            <button onclick="window.location.href='/trivia'">Start Learning</button>
        </div>
    </div>
    <div class="simple-modal" id="modal3">
        <div class="simple-modal-content">
            <span class="close" onclick="closeModal(3)">&times;</span>
            <h2>Places</h2>
            <p>Explore beautiful seaside spots and must-see destinations across Mindanao!</p>
            <button onclick="window.location.href='/places'">Start Exploring</button>
        </div>
    </div>
    {{--END-CARD-MODALS-----------------------------------------------------------------------------------------------------------------------------------}}


    <script>
        // Cross-framework helpers (dispatch Alpine-friendly CustomEvents)
        function openRegisterFromLogin() {
            try { window.dispatchEvent(new CustomEvent('open-register')); } catch (e) { /* ignore */ }
        }

        function openLoginFromRegister() {
            try { window.dispatchEvent(new CustomEvent('open-login')); } catch (e) { /* ignore */ }
        }

        // Use small, modal-scoped Vue apps so we can submit without page refresh and surface validation errors
        (function () {
            const { createApp } = Vue;

            // Login app
            createApp({
                data() {
                    return {
                        email: document.getElementById('login-email')?.value || '',
                        password: '',
                        errorEmail: '',
                        errorPassword: '',
                        token: ''
                    };
                },
                mounted() {
                    const form = document.getElementById('loginForm');
                    this.token = form ? (form.querySelector('input[name="_token"]')?.value || '') : '';
                },
                methods: {
                    async submitLogin() {
                        this.errorEmail = '';
                        this.errorPassword = '';

                        try {
                            const res = await fetch('/login', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': this.token
                                },
                                body: JSON.stringify({ email: this.email, password: this.password })
                            });

                            const data = await res.json();
                            if (data.status === 'not_found') {
                                this.errorEmail = '❌ This account does not exist!';
                            } else if (data.status === 'wrong_password') {
                                this.errorPassword = '❌ Wrong password!';
                            } else if (data.status === 'ok') {
                                // If server marks user as admin, send to admin dashboard
                                if (data.is_admin) {
                                    window.location.href = '/admin2';
                                } else {
                                    window.location.href = '/games';
                                }
                            } else {
                                console.error('Unexpected response:', data);
                            }
                        } catch (err) {
                            console.error('Login check failed:', err);
                        }
                    }
                }
            }).mount('#loginModalContent');

            // Register app
            createApp({
                data() {
                    return {
                        username: document.getElementById('username')?.value || '',
                        email: document.getElementById('email')?.value || '',
                        password: '',
                        passwordconfirm: '',
                        errors: { username: '', email: '', password: '' },
                        token: ''
                    };
                },
                mounted() {
                    const form = document.getElementById('registerForm');
                    this.token = form ? (form.querySelector('input[name="_token"]')?.value || '') : '';
                },
                methods: {
                    validatePasswords() {
                        if (!this.password || !this.passwordconfirm) {
                            this.errors.password = '';
                            return;
                        }
                        this.errors.password = (this.password !== this.passwordconfirm) ? '❌ Passwords do not match!' : '';
                    },
                    async submitRegister() {
                        // clear server errors
                        this.errors.username = '';
                        this.errors.email = '';

                        // client-side password check
                        this.validatePasswords();
                        if (this.errors.password) return;

                        // Debug: log payload before sending
                        try { console.log('Register payload', { username: this.username, email: this.email, password: this.password, password_confirmation: this.passwordconfirm }); } catch (e) { }

                        try {
                            const res = await fetch('/register', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': this.token
                                },
                                body: JSON.stringify({
                                    username: this.username,
                                    email: this.email,
                                    password: this.password,
                                    password_confirmation: this.passwordconfirm
                                })
                            });

                            const data = await res.json();
                            if (data.errors) {
                                if (data.errors.username) this.errors.username = '❌ ' + data.errors.username[0];
                                if (data.errors.email) this.errors.email = '❌ ' + data.errors.email[0];
                                if (data.errors.password) this.errors.password = '❌ ' + data.errors.password[0];
                            } else if (data.success) {
                                window.location.href = '/games';
                            } else {
                                console.error('Unexpected response:', data);
                            }
                        } catch (err) {
                            console.error('Register failed:', err);
                        }
                    }
                }
            }).mount('#registerModalContent');

        })();
    </script>

    <script>
        // Navbar scroll effect
        window.addEventListener("scroll", function () {
            const nav = document.getElementById("navbar");
            if (window.scrollY > 50) nav.classList.add("scrolled");
            else nav.classList.remove("scrolled");
        });

        // Trivia Carousel Functionality
        (function () {
            const triviaCards = document.querySelectorAll('.trivia-card');
            const triviaDots = document.querySelectorAll('.trivia-dot');
            const prevBtn = document.querySelector('.prev-btn');
            const nextBtn = document.querySelector('.next-btn');
            let currentIndex = 0;
            let autoSlideInterval;

            function showTriviaCard(index) {
                // Hide all cards
                triviaCards.forEach(card => {
                    card.classList.remove('active');
                });

                // Remove active from all dots
                triviaDots.forEach(dot => {
                    dot.classList.remove('active');
                });

                // Show selected card
                triviaCards[index].classList.add('active');
                triviaDots[index].classList.add('active');
                currentIndex = index;
            }

            function nextTriviaCard() {
                let nextIndex = currentIndex + 1;
                if (nextIndex >= triviaCards.length) {
                    nextIndex = 0;
                }
                showTriviaCard(nextIndex);
            }

            function prevTriviaCard() {
                let prevIndex = currentIndex - 1;
                if (prevIndex < 0) {
                    prevIndex = triviaCards.length - 1;
                }
                showTriviaCard(prevIndex);
            }

            function startAutoSlide() {
                autoSlideInterval = setInterval(nextTriviaCard, 5000);
            }

            function resetAutoSlide() {
                clearInterval(autoSlideInterval);
                startAutoSlide();
            }

            // Event Listeners
            if (prevBtn) {
                prevBtn.addEventListener('click', () => {
                    prevTriviaCard();
                    resetAutoSlide();
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', () => {
                    nextTriviaCard();
                    resetAutoSlide();
                });
            }

            // Dot click events
            triviaDots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    showTriviaCard(index);
                    resetAutoSlide();
                });
            });

            // Initialize
            showTriviaCard(0);
            startAutoSlide();

            // Pause auto-slide on hover
            const triviaContainer = document.querySelector('.trivia-container');
            if (triviaContainer) {
                triviaContainer.addEventListener('mouseenter', () => {
                    clearInterval(autoSlideInterval);
                });

                triviaContainer.addEventListener('mouseleave', () => {
                    startAutoSlide();
                });
            }
        })();

        // Aspect Cards Hover Effects Enhancement
        (function () {
            const aspectCards = document.querySelectorAll('.aspect-card');

            aspectCards.forEach(card => {
                card.addEventListener('mouseenter', function () {
                    this.style.transform = 'translateY(-10px)';
                });

                card.addEventListener('mouseleave', function () {
                    this.style.transform = 'translateY(0)';
                });

                // Add click event to "Learn More" buttons
                const btn = this.querySelector('.aspect-card-btn');
                if (btn) {
                    btn.addEventListener('click', function (e) {
                        e.stopPropagation();
                        const cardInner = this.closest('.aspect-card').querySelector('.aspect-card-inner');
                        cardInner.style.transform = 'rotateY(180deg)';
                    });
                }
            });
        })();

        // Scroll Reveal Animation for New Sections
        (function () {
            const revealElements = document.querySelectorAll('.trivia-section, .aspect-cards-section, .mission-vision-section');

            const revealOnScroll = () => {
                revealElements.forEach(element => {
                    const elementTop = element.getBoundingClientRect().top;
                    const elementVisible = 150;

                    if (elementTop < window.innerHeight - elementVisible) {
                        element.classList.add('scroll-reveal', 'visible');
                    }
                });
            };

            // Initial check
            revealOnScroll();

            // Check on scroll
            window.addEventListener('scroll', revealOnScroll);
        })();

        // Modals (for backward compatibility)
        function openModal(i) { document.getElementById("modal" + i).style.display = "flex"; }
        function closeModal(i) { document.getElementById("modal" + i).style.display = "none"; }

        // Scroll reveal animation
        const reveals = document.querySelectorAll('.scroll-reveal');
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });
        reveals.forEach(el => observer.observe(el));

        // Auto year
        if (document.getElementById("footer-year")) {
            document.getElementById("footer-year").textContent = new Date().getFullYear();
        }

    </script>

    {{--
    END-CARD-MODALS-----------------------------------------------------------------------------------------------------------------------------------
    --}}

    <script>



        (function () {
            const btn = document.getElementById('get-started-btn');
            if (!btn) return;

            const loginModal = document.querySelector('[x-show="openLogin"]');
            if (!loginModal) return;


            function openManual() {

                if (loginModal.hasAttribute('x-cloak')) loginModal.removeAttribute('x-cloak');
                loginModal.classList.add('modal-manual-open');
            }
            function closeManual() {
                loginModal.classList.remove('modal-manual-open');

                loginModal.setAttribute('x-cloak', '');
            }

            btn.addEventListener('click', function (e) {

                setTimeout(() => {
                    const isVisible = getComputedStyle(loginModal).display !== 'none';
                    if (!isVisible) openManual();
                }, 100);
            });

            // close when clicking the overlay area
            loginModal.addEventListener('click', function (e) {
                if (e.target === loginModal && loginModal.classList.contains('modal-manual-open')) {
                    closeManual();
                }
            });

            // close on Esc key
            window.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && loginModal.classList.contains('modal-manual-open')) closeManual();
            });
        })();
    </script>

    <script>

        (function () {
            function makeToggleForInput(input) {
                if (!input) return;
                const parent = input.parentElement || input.closest('div') || document.body;
                try {
                    const style = window.getComputedStyle(parent);
                    if (style.position === 'static') parent.style.position = 'relative';
                } catch (e) { /* ignore */ }

                // to avoid inserting twice
                if (parent.querySelector('.password-toggle-btn')) return;

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'password-toggle-btn';
                btn.tabIndex = 0;
                btn.style.zIndex = '3';
                btn.setAttribute('aria-label', 'Toggle password visibility');
                btn.title = '';
                // create img element for icons (use project images)
                const img = document.createElement('img');
                img.src = '/images/view.png';
                img.alt = '';
                img.style.width = '18px';
                img.style.height = '18px';
                img.style.display = 'block';
                img.style.pointerEvents = 'none';
                btn.appendChild(img);

                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (input.type === 'password') {
                        input.type = 'text';
                        btn.setAttribute('aria-label', 'Hide password');
                        if (img) img.src = '/images/hide.png';
                    } else {
                        input.type = 'password';
                        btn.setAttribute('aria-label', 'Show password');
                        if (img) img.src = '/images/view.png';
                    }
                    input.focus();
                });

                parent.appendChild(btn);
            }

            function init() {
                // Attach toggle to all password inputs (modals + inline forms)
                const selectors = ['input[type="password"]', '#loginModalContent input[type="password"]', '#registerModalContent input[type="password"]'];
                selectors.forEach(sel => {
                    document.querySelectorAll(sel).forEach(makeToggleForInput);
                });

                const observer = new MutationObserver((mutations) => {
                    mutations.forEach(m => {
                        m.addedNodes.forEach(node => {
                            if (!(node instanceof Element)) return;
                            node.querySelectorAll && node.querySelectorAll('input[type="password"]').forEach(makeToggleForInput);
                            if (node.matches && node.matches('input[type="password"]')) makeToggleForInput(node);
                        });
                    });
                });
                observer.observe(document.body, { childList: true, subtree: true });
            }

            if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
            else init();
        })();
    </script>

    <script>

        (function () {
            const loadingButtons = new Set();
            // Button loading JS
            function setLoading(btn, loading) {
                if (!btn) return;
                if (loading) {
                    if (!btn.dataset.origHtml) btn.dataset.origHtml = btn.innerHTML;
                    btn.disabled = true;
                    btn.classList.add('btn-loading');
                    btn.innerHTML = 'Loading...';
                    loadingButtons.add(btn);
                } else {
                    if (btn.dataset.origHtml) btn.innerHTML = btn.dataset.origHtml;
                    btn.disabled = false;
                    btn.classList.remove('btn-loading');
                    loadingButtons.delete(btn);
                }
            }

            function clearAllLoading() {
                loadingButtons.forEach(b => {
                    try { setLoading(b, false); } catch (e) { /* ignore */ }
                });
                loadingButtons.clear();
            }

            // loading stopper 
            if (window.axios && axios.interceptors) {
                axios.interceptors.response.use(function (resp) {
                    clearAllLoading();
                    return resp;
                }, function (err) {
                    clearAllLoading();
                    return Promise.reject(err);
                });
            }

            // Mo allow ang other codes na ma cancel ang loading state
            window.addEventListener('login-success', clearAllLoading);
            window.addEventListener('login-error', clearAllLoading);
            window.addEventListener('register-success', clearAllLoading);
            window.addEventListener('register-error', clearAllLoading);

            document.addEventListener('DOMContentLoaded', function () {
                // Login button
                const loginForm = document.getElementById('loginForm');
                const loginBtn = document.getElementById('btnn');
                if (loginForm && loginBtn) {
                    loginForm.addEventListener('submit', function () {
                        setLoading(loginBtn, true);
                        // Loading stopper after 3s = 3000ms
                        setTimeout(function () { setLoading(loginBtn, false); }, 3000);
                    });
                }

                // Register button
                const registerForm = document.getElementById('registerForm');
                const registerBtn = document.getElementById('register-btn');
                if (registerForm && registerBtn) {
                    registerForm.addEventListener('submit', function () {
                        setLoading(registerBtn, true);
                        setTimeout(function () { setLoading(registerBtn, false); }, 3000);
                    });
                }

                // Guest button
                const guestBtn = document.getElementById('guestEnterBtn');
                if (guestBtn) {
                    guestBtn.addEventListener('click', function (e) {
                        setLoading(guestBtn, true);
                        // small delay 
                        setTimeout(function () { window.location.href = '/games'; }, 160);
                    });
                }
            });
        })();
    </script>



</body>

</html>