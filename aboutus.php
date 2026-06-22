<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>About Us - Excellence College</title>

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"/>

    <style>
        /* ===== RESET & BASE ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', Roboto, system-ui, sans-serif;
            background: #f9fafc;
            color: #1e293b;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        /* ===== HEADER / NAVBAR ===== */
        header {
            background: #0a2a44;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        .navbar {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            min-height: 70px;
        }

        .logo {
            color: #ffffff;
            font-size: 1.7rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo i {
            color: #facc15;
            font-size: 2rem;
        }

        .menu {
            list-style: none;
            display: flex;
            gap: 0.25rem;
            flex-wrap: wrap;
        }

        .menu li {
            position: relative;
        }

        .menu li a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #e2e8f0;
            padding: 0.75rem 1.2rem;
            font-weight: 500;
            border-radius: 40px;
            transition: all 0.25s ease;
            font-size: 1rem;
        }

        .menu li a i {
            font-size: 0.8rem;
            transition: transform 0.25s ease;
        }

        .menu li:hover>a {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }

        .menu li:hover>a i {
            transform: rotate(180deg);
        }

        /* ----- DROPDOWN ----- */
        .dropdown {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background: #ffffff;
            min-width: 220px;
            border-radius: 16px;
            padding: 0.5rem 0;
            box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: slideDown 0.25s ease forwards;
        }

        @keyframes slideDown {
            0% {
                opacity: 0;
                transform: translateY(-8px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown a {
            display: block;
            padding: 0.7rem 1.5rem;
            color: #1e293b !important;
            font-weight: 450;
            border-radius: 0;
            background: transparent;
            border-bottom: 1px solid #f1f5f9;
        }

        .dropdown a:last-child {
            border-bottom: none;
        }

        .dropdown a:hover {
            background: #f1f5f9;
            color: #0a2a44 !important;
            padding-left: 1.8rem;
        }

        .menu li:hover .dropdown {
            display: block;
        }

        /* ===== BANNER ===== */
        .banner {
            margin-top: 70px;
            height: 340px;
            background: linear-gradient(135deg, rgba(10, 42, 68, 0.85) 0%, rgba(10, 42, 68, 0.55) 100%),
                url('college.jpg') center/cover no-repeat;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
            padding: 2rem;
            position: relative;
        }

        .banner::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 40%;
            background: linear-gradient(to top, #f9fafc, transparent);
            pointer-events: none;
        }

        .banner h1 {
            font-size: clamp(2.8rem, 6vw, 4.2rem);
            font-weight: 800;
            letter-spacing: -1px;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 2;
        }

        .banner p {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 600px;
            margin-top: 0.5rem;
            position: relative;
            z-index: 2;
            font-weight: 300;
        }

        .banner .breadcrumb {
            position: relative;
            z-index: 2;
            margin-top: 1rem;
            font-size: 0.95rem;
            background: rgba(255, 255, 255, 0.12);
            padding: 0.4rem 1.2rem;
            border-radius: 40px;
            backdrop-filter: blur(4px);
        }

        .banner .breadcrumb a {
            color: #facc15;
        }

        .banner .breadcrumb span {
            color: #ffffff;
        }

        /* ===== SECTIONS ===== */
        section {
            max-width: 1100px;
            margin: 0 auto;
            padding: 3rem 2rem;
        }

        .section-card {
            background: #ffffff;
            padding: 2.8rem 3rem;
            border-radius: 28px;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.04);
            border: 1px solid #f1f5f9;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .section-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: #facc15;
            border-radius: 28px 0 0 28px;
        }

        .section-card:hover {
            box-shadow: 0 20px 50px -12px rgba(10, 42, 68, 0.10);
            transform: translateY(-3px);
        }

        .section-card h2 {
            color: #0a2a44;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1.2rem;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .section-card h2 i {
            color: #facc15;
            font-size: 1.8rem;
            background: #fef9e7;
            padding: 0.6rem;
            border-radius: 60px;
        }

        .section-card p {
            font-size: 1.1rem;
            color: #334155;
            line-height: 1.9;
            max-width: 800px;
        }

        /* ----- STRATEGIC GOALS (list) ----- */
        .goals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.5rem;
            margin-top: 0.5rem;
        }

        .goal-item {
            background: #f8fafc;
            padding: 1.4rem 1.6rem;
            border-radius: 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            border: 1px solid #eef2f6;
            transition: all 0.25s ease;
        }

        .goal-item:hover {
            background: #ffffff;
            border-color: #facc15;
            box-shadow: 0 8px 24px rgba(250, 204, 21, 0.12);
            transform: translateY(-3px);
        }

        .goal-item i {
            color: #0a2a44;
            font-size: 1.4rem;
            background: #eef2ff;
            padding: 0.6rem;
            border-radius: 40px;
            min-width: 44px;
            text-align: center;
        }

        .goal-item span {
            font-weight: 500;
            color: #1e293b;
        }

        /* ===== FOOTER ===== */
        footer {
            background: #0a2a44;
            color: #e2e8f0;
            text-align: center;
            padding: 2rem 1rem;
            border-top: 4px solid #facc15;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
        }

        footer span {
            color: #facc15;
            font-weight: 500;
        }

        footer small {
            opacity: 0.6;
            font-size: 0.8rem;
            display: block;
            margin-top: 0.3rem;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 820px) {
            .navbar {
                flex-direction: column;
                padding: 0.8rem 1.5rem;
            }

            .menu {
                justify-content: center;
                gap: 0.1rem;
                padding-top: 0.5rem;
                width: 100%;
            }

            .menu li a {
                padding: 0.5rem 0.9rem;
                font-size: 0.9rem;
            }

            .dropdown {
                min-width: 180px;
                left: 50%;
                transform: translateX(-50%);
            }

            section {
                padding: 2rem 1.2rem;
            }

            .section-card {
                padding: 2rem 1.5rem;
            }

            .section-card h2 {
                font-size: 1.6rem;
            }

            .goals-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .menu {
                flex-wrap: wrap;
                gap: 0.2rem;
            }

            .menu li a {
                padding: 0.4rem 0.7rem;
                font-size: 0.8rem;
            }

            .logo {
                font-size: 1.4rem;
            }

            .banner {
                height: 260px;
                margin-top: 60px;
            }

            .banner h1 {
                font-size: 2.2rem;
            }

            .section-card {
                padding: 1.6rem 1.2rem;
                border-radius: 20px;
            }
        }
    </style>
</head>
<body>

    <header>
        <div class="navbar">
            <div class="logo">
                <i class="fas fa-graduation-cap"></i> Excellence
            </div>
            <ul class="menu">
                <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                <li>
                    <a href="#"><i class="fas fa-info-circle"></i> About <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown">
                        <a href="#mission"><i class="fas fa-bullseye"></i> Mission</a>
                        <a href="#vision"><i class="fas fa-eye"></i> Vision</a>
                        <a href="#strategic-goals"><i class="fas fa-flag"></i> Strategic Goals</a>
                    </div>
                </li>
                <li><a href="#"><i class="fas fa-book-open"></i> Courses</a></li>
                <li><a href="#"><i class="fas fa-user-plus"></i> Admissions</a></li>
                <li><a href="#"><i class="fas fa-envelope"></i> Contact</a></li>
            </ul>
        </div>
    </header>

    <!-- ===== BANNER ===== -->
    <div class="banner">
        <h1>About Us</h1>
        <p>Discover the heart and soul of Excellence College — our purpose, our vision, and our commitment to you.</p>
        <div class="breadcrumb">
            <a href="index.php">Home</a> <span> / About</span>
        </div>
    </div>

    <!-- ===== MISSION ===== -->
    <section id="mission">
        <div class="section-card">
            <h2><i class="fas fa-bullseye"></i> Our Mission</h2>
            <p>
                To provide quality education and professional training that equips learners with
                knowledge, skills, values, and innovation necessary for personal growth and
                national development. We are dedicated to fostering an environment where every
                student can thrive and contribute meaningfully to society.
            </p>
        </div>
    </section>

    <!-- ===== VISION ===== -->
    <section id="vision">
        <div class="section-card">
            <h2><i class="fas fa-eye"></i> Our Vision</h2>
            <p>
                To be a leading institution of higher learning recognized globally for excellence
                in education, research, innovation, and community service. We aspire to shape
                future leaders who will drive positive change in their communities and beyond.
            </p>
        </div>
    </section>

    <!-- ===== STRATEGIC GOALS ===== -->
    <section id="strategic-goals">
        <div class="section-card">
            <h2><i class="fas fa-flag"></i> Strategic Goals</h2>
            <div class="goals-grid">
                <div class="goal-item">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Quality &amp; industry-driven education</span>
                </div>
                <div class="goal-item">
                    <i class="fas fa-flask"></i>
                    <span>Promote innovation &amp; research</span>
                </div>
                <div class="goal-item">
                    <i class="fas fa-handshake"></i>
                    <span>Strengthen industry partnerships</span>
                </div>
                <div class="goal-item">
                    <i class="fas fa-heart"></i>
                    <span>Improve student support &amp; welfare</span>
                </div>
                <div class="goal-item">
                    <i class="fas fa-laptop"></i>
                    <span>Enhance digital learning &amp; technology</span>
                </div>
                <div class="goal-item">
                    <i class="fas fa-shield-alt"></i>
                    <span>Promote integrity &amp; accountability</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer>
        &copy; <?php echo date('Y'); ?> <span>Excellence College</span> — All Rights Reserved.
        <small>Built with passion for education.</small>
    </footer>

</body>
</html>