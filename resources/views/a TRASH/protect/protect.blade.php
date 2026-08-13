<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Protect Our Oceans - Marine Life Awareness</title>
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
            line-height: 1.6;
        }

        /* ======== HERO SECTION ======== */
        .hero {
            position: relative;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
            background: linear-gradient(135deg, #0077B6 0%, #00B4D8 100%);
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url('https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=1920') center/cover;
            opacity: 0.3;
            z-index: 0;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 900px;
            padding: 0 20px;
            animation: fadeInUp 1s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero h1 {
            font-size: 64px;
            font-weight: 800;
            color: #FFFFFF;
            margin-bottom: 24px;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            line-height: 1.2;
        }

        .hero p {
            font-size: 24px;
            color: rgba(255, 255, 255, 0.95);
            margin-bottom: 40px;
            font-weight: 500;
        }

        .hero-btn {
            padding: 18px 48px;
            background: #FF7B54;
            color: #FFFFFF;
            border: none;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 30px rgba(255, 123, 84, 0.4);
            text-decoration: none;
            display: inline-block;
        }

        .hero-btn:hover {
            background: #e66943;
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(255, 123, 84, 0.5);
        }

        /* Wave Divider */
        .wave {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
        }

        .wave svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 80px;
        }

        .wave .shape-fill {
            fill: #F7F9FB;
        }

        /* ======== IMPACT SECTION ======== */
        .impact-section {
            padding: 100px 60px;
            background: #F7F9FB;
        }

        .section-title {
            text-align: center;
            font-size: 48px;
            font-weight: 800;
            color: #0077B6;
            margin-bottom: 20px;
        }

        .section-subtitle {
            text-align: center;
            font-size: 20px;
            color: #5C677D;
            margin-bottom: 60px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .impact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 32px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .impact-card {
            background: #FFFFFF;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            border: 1px solid #E0E6ED;
            box-shadow: 0 8px 30px rgba(0, 119, 182, 0.08);
            transition: all 0.3s ease;
        }

        .impact-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 16px 50px rgba(0, 119, 182, 0.15);
            border-color: #00B4D8;
        }

        .impact-icon {
            font-size: 64px;
            margin-bottom: 24px;
        }

        .impact-card h3 {
            font-size: 24px;
            font-weight: 700;
            color: #0077B6;
            margin-bottom: 16px;
        }

        .impact-card p {
            font-size: 16px;
            color: #5C677D;
            line-height: 1.8;
        }

        /* ======== HOW TO HELP SECTION ======== */
        .help-section {
            padding: 100px 60px;
            background: linear-gradient(135deg, rgba(0, 119, 182, 0.03), rgba(0, 180, 216, 0.03));
        }

        .help-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .help-card {
            background: #FFFFFF;
            border-radius: 20px;
            padding: 48px;
            text-align: center;
            border: 2px solid #E0E6ED;
            transition: all 0.3s ease;
        }

        .help-card:hover {
            border-color: #00B4D8;
            transform: translateY(-8px);
            box-shadow: 0 16px 50px rgba(0, 119, 182, 0.12);
        }

        .help-card h3 {
            font-size: 28px;
            font-weight: 700;
            color: #0077B6;
            margin-bottom: 20px;
        }

        .help-card p {
            font-size: 16px;
            color: #5C677D;
            margin-bottom: 32px;
            line-height: 1.8;
        }

        .help-btn {
            padding: 14px 32px;
            background: transparent;
            color: #0077B6;
            border: 2px solid #0077B6;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .help-btn:hover {
            background: #0077B6;
            color: #FFFFFF;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 119, 182, 0.25);
        }

        .help-btn.accent {
            background: #FF7B54;
            color: #FFFFFF;
            border-color: #FF7B54;
        }

        .help-btn.accent:hover {
            background: #e66943;
            border-color: #e66943;
        }

        /* ======== GALLERY SECTION ======== */
        .gallery-section {
            padding: 100px 60px;
            background: #F7F9FB;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .gallery-item {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            height: 350px;
            cursor: pointer;
            box-shadow: 0 8px 30px rgba(0, 119, 182, 0.1);
            transition: all 0.3s ease;
        }

        .gallery-item:hover {
            transform: scale(1.05);
            box-shadow: 0 16px 50px rgba(0, 119, 182, 0.2);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 119, 182, 0.95), transparent);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 32px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .gallery-overlay h3 {
            font-size: 24px;
            font-weight: 700;
            color: #FFFFFF;
            margin-bottom: 8px;
        }

        .gallery-overlay p {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.6;
        }

        /* ======== SIGNUP SECTION ======== */
        .signup-section {
            padding: 100px 60px;
            background: linear-gradient(135deg, #0077B6 0%, #00B4D8 100%);
            text-align: center;
        }

        .signup-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .signup-section h2 {
            font-size: 48px;
            font-weight: 800;
            color: #FFFFFF;
            margin-bottom: 20px;
        }

        .signup-section p {
            font-size: 20px;
            color: rgba(255, 255, 255, 0.95);
            margin-bottom: 48px;
        }

        .signup-form {
            background: #FFFFFF;
            border-radius: 20px;
            padding: 48px;
            box-shadow: 0 16px 50px rgba(0, 0, 0, 0.2);
        }

        .form-group {
            margin-bottom: 24px;
            text-align: left;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #1A1A1A;
            margin-bottom: 8px;
        }

        .form-input,
        .form-textarea {
            width: 100%;
            padding: 14px 20px;
            border: 2px solid #E0E6ED;
            border-radius: 12px;
            font-size: 16px;
            font-family: 'Poppins', sans-serif;
            color: #1A1A1A;
            transition: border-color 0.3s ease;
        }

        .form-input:focus,
        .form-textarea:focus {
            outline: none;
            border-color: #0077B6;
        }

        .form-textarea {
            resize: vertical;
            min-height: 120px;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: #FF7B54;
            color: #FFFFFF;
            border: none;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 16px;
        }

        .submit-btn:hover {
            background: #e66943;
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(255, 123, 84, 0.4);
        }

        /* ======== FOOTER ======== */
        footer {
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

        .footer-section h3 {
            font-size: 20px;
            font-weight: 700;
            color: #00B4D8;
            margin-bottom: 20px;
        }

        .footer-section p,
        .footer-section a {
            font-size: 16px;
            color: #E0E6ED;
            line-height: 1.8;
            text-decoration: none;
            display: block;
            margin-bottom: 12px;
            transition: color 0.3s ease;
        }

        .footer-section a:hover {
            color: #00B4D8;
        }

        .social-icons {
            display: flex;
            gap: 16px;
            margin-top: 20px;
        }

        .social-icon {
            width: 48px;
            height: 48px;
            background: rgba(0, 180, 216, 0.1);
            border: 2px solid #00B4D8;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #00B4D8;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-icon:hover {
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

        /* ======== RESPONSIVE ======== */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 42px;
            }

            .hero p {
                font-size: 18px;
            }

            .section-title {
                font-size: 36px;
            }

            .section-subtitle {
                font-size: 18px;
            }

            .impact-section,
            .help-section,
            .gallery-section,
            .signup-section,
            footer {
                padding: 60px 20px;
            }

            .signup-form {
                padding: 32px 24px;
            }

            .gallery-item {
                height: 280px;
            }
        }

        @media (max-width: 480px) {
            .hero h1 {
                font-size: 32px;
            }

            .hero-btn {
                padding: 14px 32px;
                font-size: 16px;
            }
        }

        /* ======== SMOOTH SCROLL ======== */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Protect Our Oceans.<br>Preserve Our Future.</h1>
            <p>Every action counts. Join us in saving marine life from pollution, overfishing, and habitat destruction.
            </p>
            <a href="#signup" class="hero-btn">Join the Movement</a>
        </div>

        <!-- Wave Divider -->
        <div class="wave">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120"
                preserveAspectRatio="none">
                <path
                    d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z"
                    class="shape-fill"></path>
            </svg>
        </div>
    </section>

    <!-- Impact Section -->
    <section class="impact-section" id="impact">
        <h2 class="section-title">The Damage We've Done</h2>
        <p class="section-subtitle">Human activities are threatening marine ecosystems worldwide. Here's how we're
            harming our oceans.</p>

        <div class="impact-grid">
            <div class="impact-card">
                <div class="impact-icon">🌊</div>
                <h3>Plastic Pollution</h3>
                <p>Over 8 million tons of plastic enter our oceans every year, harming marine life and contaminating
                    food chains.</p>
            </div>

            <div class="impact-card">
                <div class="impact-icon">🛢️</div>
                <h3>Oil Spills</h3>
                <p>Devastating oil spills destroy marine habitats, kill wildlife, and take decades for ecosystems to
                    recover.</p>
            </div>

            <div class="impact-card">
                <div class="impact-icon">🐟</div>
                <h3>Overfishing</h3>
                <p>Unsustainable fishing practices deplete fish populations and disrupt the delicate balance of marine
                    ecosystems.</p>
            </div>

            <div class="impact-card">
                <div class="impact-icon">🪸</div>
                <h3>Coral Bleaching</h3>
                <p>Rising ocean temperatures cause coral bleaching, destroying reefs that support 25% of all marine
                    species.</p>
            </div>
        </div>
    </section>

    <!-- How You Can Help Section -->
    <section class="help-section" id="help">
        <h2 class="section-title">How You Can Make a Difference</h2>
        <p class="section-subtitle">Small actions lead to big changes. Here's how you can protect our oceans today.</p>

        <div class="help-grid">
            <div class="help-card">
                <h3>Volunteer</h3>
                <p>Join beach clean-ups and conservation projects in your local community. Every piece of trash removed
                    saves marine life.</p>
                <a href="#" class="help-btn">Get Involved</a>
            </div>

            <div class="help-card">
                <h3>Donate</h3>
                <p>Support organizations fighting to protect marine ecosystems and endangered species around the world.
                </p>
                <a href="#" class="help-btn accent">Donate Now</a>
            </div>

            <div class="help-card">
                <h3>Share Awareness</h3>
                <p>Spread the message on social media and educate others about the importance of ocean conservation.</p>
                <a href="#" class="help-btn">Share Now</a>
            </div>

            <div class="help-card">
                <h3>Reduce Plastic</h3>
                <p>Switch to reusable bags, bottles, and straws. Say no to single-use plastics and choose sustainable
                    alternatives.</p>
                <a href="#" class="help-btn">Learn More</a>
            </div>
        </div>
    </section>

    <!-- Marine Life Gallery -->
    <section class="gallery-section" id="gallery">
        <h2 class="section-title">Discover Marine Life</h2>
        <p class="section-subtitle">Explore the beauty and diversity of ocean creatures we're fighting to protect.</p>

        <div class="gallery-grid">
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1559825481-12a05cc00344?w=600" alt="Sea Turtle">
                <div class="gallery-overlay">
                    <h3>Sea Turtles</h3>
                    <p>Endangered species threatened by plastic pollution and fishing nets. 6 of 7 species are at risk
                        of extinction.</p>
                </div>
            </div>

            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1583212292454-1fe6229603b7?w=600" alt="Coral Reef">
                <div class="gallery-overlay">
                    <h3>Coral Reefs</h3>
                    <p>Home to 25% of all marine species. Coral reefs are dying due to ocean acidification and warming
                        waters.</p>
                </div>
            </div>

            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1568430462989-44163eb1752f?w=600" alt="Whale">
                <div class="gallery-overlay">
                    <h3>Whales</h3>
                    <p>The largest animals on Earth face threats from ship strikes, entanglement, and ocean noise
                        pollution.</p>
                </div>
            </div>

            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1535591273668-578e31182c4f?w=600" alt="Tropical Fish">
                <div class="gallery-overlay">
                    <h3>Tropical Fish</h3>
                    <p>Vibrant reef fish populations decline due to habitat destruction and unsustainable aquarium
                        trade.</p>
                </div>
            </div>

            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=600" alt="Jellyfish">
                <div class="gallery-overlay">
                    <h3>Jellyfish</h3>
                    <p>Ancient creatures thriving in changing ocean conditions while other species struggle to adapt.
                    </p>
                </div>
            </div>

            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1591025207163-942350e47db2?w=600" alt="Dolphins">
                <div class="gallery-overlay">
                    <h3>Dolphins</h3>
                    <p>Intelligent marine mammals threatened by pollution, fishing bycatch, and habitat loss.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Signup Section -->
    <section class="signup-section" id="signup">
        <div class="signup-content">
            <h2>Join the Movement</h2>
            <p>Take the pledge to protect our oceans. Together, we can make a difference.</p>

            <form class="signup-form" id="pledgeForm">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" class="form-input" placeholder="Enter your name" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" class="form-input" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Your Message (Optional)</label>
                    <textarea class="form-textarea"
                        placeholder="Share why ocean conservation matters to you..."></textarea>
                </div>

                <button type="submit" class="submit-btn">Take the Pledge</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>About Us</h3>
                <p>We're dedicated to protecting marine life and raising awareness about ocean conservation through
                    education and action.</p>
            </div>

            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="#impact">The Impact</a>
                <a href="#help">How to Help</a>
                <a href="#gallery">Marine Life</a>
                <a href="#signup">Join Us</a>
            </div>

            <div class="footer-section">
                <h3>Contact</h3>
                <p>📧 info@oceanprotection.org</p>
                <p>📱 +1 (555) 123-4567</p>
                <p>📍 Ocean Conservation Center</p>
            </div>

            <div class="footer-section">
                <h3>Follow Us</h3>
                <p>Spread awareness on social media</p>
                <div class="social-icons">
                    <a href="#" class="social-icon">f</a>
                    <a href="#" class="social-icon">📷</a>
                    <a href="#" class="social-icon">🐦</a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            &copy; 2024 Ocean Protection Initiative. All rights reserved.
        </div>
    </footer>

    <script>
        // Form submission handler
        document.getElementById('pledgeForm').addEventListener('submit', function (e) {
            e.preventDefault();
            alert('Thank you for taking the pledge! Together, we can protect our oceans.');
            this.reset();
        });

        // Smooth scroll for navigation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>

</html>