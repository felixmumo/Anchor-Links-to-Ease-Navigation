<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excellence College | Home</title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* ===== RESET & BASE ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Roboto, system-ui, -apple-system, sans-serif;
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
            /* deeper navy */
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(2px);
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
            /* gold accent */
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
            min-width: 240px;
            border-radius: 16px;
            padding: 0.5rem 0;
            box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(4px);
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

        /* ===== HERO ===== */
        .hero {
            height: 85vh;
            min-height: 500px;
            background: linear-gradient(135deg, rgba(10, 42, 68, 0.80) 0%, rgba(10, 42, 68, 0.40) 100%),
                url('college.jpg') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
            position: relative;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 30%;
            background: linear-gradient(to top, #f9fafc, transparent);
            pointer-events: none;
        }

        .hero-content {
            max-width: 820px;
            position: relative;
            z-index: 2;
            animation: fadeUp 1s ease-out;
        }

        @keyframes fadeUp {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-content h1 {
            font-size: clamp(2.8rem, 8vw, 5rem);
            font-weight: 800;
            letter-spacing: -1px;
            line-height: 1.1;
            margin-bottom: 1.2rem;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .hero-content h1 span {
            color: #facc15;
        }

        .hero-content p {
            font-size: clamp(1.1rem, 2.5vw, 1.5rem);
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto 2rem;
            font-weight: 300;
            letter-spacing: 0.3px;
        }

        .hero-btn {
            display: inline-block;
            background: #facc15;
            color: #0a2a44;
            font-weight: 600;
            padding: 0.9rem 2.8rem;
            border-radius: 60px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 8px 24px rgba(250, 204, 21, 0.3);
            border: 2px solid transparent;
        }

        .hero-btn:hover {
            background: #ffffff;
            transform: scale(1.03);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2);
            border-color: #facc15;
        }

        /* ===== MAIN CONTENT ===== */
        .content {
            max-width: 1100px;
            margin: 3rem auto 4rem;
            padding: 0 2rem;
            text-align: center;
        }

        .content h2 {
            color: #0a2a44;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            letter-spacing: -0.5px;
        }

        .content h2 i {
            color: #facc15;
            margin-right: 12px;
        }

        .content p {
            font-size: 1.2rem;
            color: #334155;
            max-width: 750px;
            margin: 0 auto 2rem;
            line-height: 1.8;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 2.5rem;
        }

        .feature-item {
            background: #ffffff;
            padding: 2rem 1.5rem;
            border-radius: 28px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.04);
            transition: all 0.3s ease;
            border: 1px solid #f1f5f9;
        }

        .feature-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px -12px rgba(10, 42, 68, 0.12);
            border-color: #e2e8f0;
        }

        .feature-item i {
            font-size: 2.8rem;
            color: #0a2a44;
            background: #eef2ff;
            padding: 1rem;
            border-radius: 60px;
            margin-bottom: 1rem;
        }

        .feature-item h3 {
            font-size: 1.3rem;
            font-weight: 600;
            color: #0a2a44;
            margin-bottom: 0.4rem;
        }

        .feature-item p {
            font-size: 0.95rem;
            color: #64748b;
            margin: 0;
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

            .hero {
                height: 70vh;
                min-height: 400px;
            }

            .hero-content h1 {
                font-size: 2.6rem;
            }
        }

        @media (max-width: 480px) {
            .menu {
                flex-wrap: wrap;
                gap: 0.3rem;
            }

            .menu li a {
                padding: 0.4rem 0.7rem;
                font-size: 0.8rem;
            }

            .logo {
                font-size: 1.4rem;
            }

            .hero-btn {
                padding: 0.7rem 2rem;
                font-size: 1rem;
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
                        <a href="aboutus.php#mission"><i class="fas fa-bullseye"></i> Mission</a>
                        <a href="aboutus.php#vision"><i class="fas fa-eye"></i> Vision</a>
                        <a href="aboutus.php#strategic-goals"><i class="fas fa-flag"></i> Strategic Goals</a>
                    </div>
                </li>
                <li><a href="#"><i class="fas fa-book-open"></i> Courses</a></li>
                <li><a href="#"><i class="fas fa-user-plus"></i> Admissions</a></li>
                <li><a href="#"><i class="fas fa-envelope"></i> Contact</a></li>
            </ul>
        </div>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h1>Welcome to <span>Excellence</span> College</h1>
            <p>Providing quality education, innovation, research, and professional training to shape tomorrow's leaders.</p>
            <a href="#" class="hero-btn"><i class="fas fa-arrow-right"></i> Explore Programs</a>
        </div>
    </section>

    <section class="content">
        <h2><i class="fas fa-star"></i> Why Choose Us?</h2>
        <p>Excellence College is dedicated to nurturing future leaders through a dynamic blend of academic rigor, modern facilities, skilled lecturers, and a strong commitment to community engagement.</p>

        <div class="features-grid">
            <div class="feature-item">
                <i class="fas fa-chalkboard-teacher"></i>
                <h3>Expert Faculty</h3>
                <p>Learn from industry professionals and researchers.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-microscope"></i>
                <h3>Research & Innovation</h3>
                <p>Cutting-edge labs and collaborative projects.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-users"></i>
                <h3>Community & Inclusivity</h3>
                <p>A diverse, welcoming environment for all students.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-laptop-code"></i>
                <h3>Modern Learning</h3>
                <p>Digital classrooms and hands-on training.</p>
            </div>
        </div>
    </section>

    <footer>
        &copy; <?php echo date('Y'); ?> <span>Excellence College</span> — All Rights Reserved.
        <br><small style="opacity:0.6; font-size:0.8rem;">Built with passion for education.</small>
    </footer>

</body>
</html>