<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Neocare | Medical Registration Portal</title>
    <!-- Google Fonts + Font Awesome Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* ---------- REGISTRATION FORM STYLES (ORIGINAL KEPT) ---------- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #e0f0f5 0%, #cbe4ec 100%);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.5rem;
        }

        /* main card */
        .beauty-card {
            max-width: 820px;
            width: 100%;
            background: #ffffff;
            border-radius: 2rem;
            box-shadow: 0 30px 50px -20px rgba(0, 32, 64, 0.3), 0 10px 20px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: transform 0.2s ease;
        }

        /* header */
        .hero-header {
            background: #0f2e3a;
            padding: 2rem 2.5rem 1.8rem;
            color: white;
        }

        .hero-header h1 {
            font-size: 1.9rem;
            font-weight: 700;
            letter-spacing: -0.3px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .hero-header h1 span {
            background: #2e9c8c;
            padding: 0.3rem 0.9rem;
            border-radius: 40px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .hero-header p {
            margin-top: 0.7rem;
            font-size: 0.95rem;
            opacity: 0.85;
            max-width: 85%;
        }

        /* form container */
        .form-container {
            padding: 2rem 2.5rem 2.5rem;
        }

        .welcome-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #eef5f8;
            padding: 0.4rem 1rem;
            border-radius: 60px;
            font-size: 0.8rem;
            font-weight: 500;
            color: #1a6d7c;
            margin-bottom: 1.2rem;
        }

        .welcome-badge i {
            font-size: 0.9rem;
        }

        .intro-headline h2 {
            font-size: 1.65rem;
            font-weight: 600;
            color: #0d3e4c;
            margin-bottom: 0.3rem;
        }

        .intro-headline p {
            color: #577a8a;
            font-size: 0.95rem;
            margin-bottom: 1.8rem;
            border-left: 3px solid #b7dfe8;
            padding-left: 1rem;
        }

        /* modern form fields */
        .medical-form {
            display: flex;
            flex-direction: column;
            gap: 1.4rem;
        }

        .input-field {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .input-field label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #1f6579;
            letter-spacing: 0.2px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .required-asterisk {
            color: #e2574c;
            font-size: 1rem;
        }

        .optional-tag {
            background: #eef2f5;
            font-size: 0.7rem;
            font-weight: 400;
            padding: 0.2rem 0.6rem;
            border-radius: 30px;
            margin-left: 6px;
            color: #5f8b9c;
        }

        .input-field input {
            padding: 0.9rem 1.1rem;
            border: 1.8px solid #e2eef3;
            border-radius: 1.2rem;
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            background: #ffffff;
            transition: all 0.2s;
            outline: none;
            color: #133e4b;
        }

        .input-field input:focus {
            border-color: #2e9c8c;
            box-shadow: 0 0 0 3px rgba(46, 156, 140, 0.2);
        }

        .input-field input::placeholder {
            color: #b7d3de;
            font-weight: 400;
        }

        /* double row layout */
        .row-duo {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .row-duo .input-field {
            flex: 1;
            min-width: 180px;
        }

        /* error message styling */
        .access-error {
            background: #fff3f0;
            border-left: 5px solid #e2574c;
            padding: 0.8rem 1rem;
            border-radius: 1rem;
            font-size: 0.85rem;
            color: #b13e34;
            margin-top: 0.5rem;
            display: none;
            align-items: center;
            gap: 10px;
        }

        .access-error i {
            font-size: 1rem;
        }

        .access-error.show {
            display: flex;
        }

        /* button modernized */
        .access-btn {
            background: linear-gradient(105deg, #0f5c6e 0%, #1b798f 100%);
            border: none;
            padding: 1rem 1.8rem;
            border-radius: 2.5rem;
            font-weight: 600;
            font-size: 1rem;
            color: white;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: 0.25s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            margin-top: 0.5rem;
            box-shadow: 0 6px 14px rgba(15, 92, 110, 0.25);
        }

        .access-btn:hover {
            background: linear-gradient(105deg, #094652 0%, #126277 100%);
            transform: translateY(-2px);
            box-shadow: 0 12px 22px rgba(15, 92, 110, 0.35);
        }

        .access-btn i {
            transition: transform 0.2s;
        }

        .access-btn:hover i {
            transform: translateX(5px);
        }

        .access-footnote {
            background: #fef7e9;
            border-radius: 1rem;
            padding: 0.8rem 1.2rem;
            margin-top: 1.8rem;
            font-size: 0.8rem;
            color: #b87c2e;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .portal-tip {
            text-align: center;
            font-size: 0.7rem;
            color: #89abb9;
            margin-top: 1.2rem;
            border-top: 1px solid #e9f0f4;
            padding-top: 1rem;
        }

        .toast-neo {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%) scale(0.9);
            background: #0f2e3a;
            backdrop-filter: blur(10px);
            background: rgba(15, 46, 58, 0.95);
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 60px;
            font-weight: 500;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 1000;
            transition: all 0.2s;
            opacity: 0;
            pointer-events: none;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .toast-neo.show {
            opacity: 1;
            transform: translateX(-50%) scale(1);
        }

        @media (max-width: 640px) {
            .hero-header, .form-container {
                padding: 1.5rem;
            }
            .hero-header p {
                max-width: 100%;
            }
            .row-duo {
                flex-direction: column;
                gap: 1.2rem;
            }
        }

        /* hide registration container after submission */
        .registration-wrapper {
            width: 100%;
            display: flex;
            justify-content: center;
            transition: all 0.3s ease;
        }
        .registration-wrapper.hide-reg {
            display: none;
        }

        /* ---------- REAL WEBSITE PAGE STYLES (EXACTLY AS PROVIDED) ---------- */
        /* APPOINTMENT OVERLAY (ACCESS GATE) - we reuse but hidden, we'll show main-content directly after reg */
        .main-content {
            display: none;
            width: 100%;
        }

        /* Navigation & rest of your styles */
        header {
            background: var(--white);
            padding: 15px 8%;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo { color: var(--primary-blue); font-size: 28px; font-weight: 800; }
        .nav-links { list-style: none; display: flex; gap: 30px; align-items: center; }
        .nav-links a { text-decoration: none; color: var(--dark-blue); font-weight: 600; font-size: 14px; transition: var(--transition);}
        .nav-links a:hover { color: var(--primary-blue); }

        .dropdown { position: relative; }
        .dropdown-content {
            display: none;
            position: absolute;
            background: white;
            min-width: 200px;
            top: 100%;
            left: 0;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            border-radius: 8px;
            padding: 10px 0;
            z-index: 100;
        }
        .dropdown:hover .dropdown-content { display: block; }
        .dropdown-content li { list-style: none; }
        .dropdown-content li a { padding: 10px 20px; display: block; }

        .menu-icon { display: none; font-size: 24px; cursor: pointer; color: var(--dark-blue); }

        .hero {
            height: 80vh;
            background: var(--overlay-gradient), url('https://images.unsplash.com/photo-1551076805-e1869033e561?q=80&w=2070') no-repeat center center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 0 15px;
        }

        .hero-content h1 { font-size: clamp(2.5rem, 5vw, 4rem); margin-bottom: 20px; }
        .btn-shop {
            padding: 15px 40px;
            background: var(--white);
            color: var(--dark-blue);
            border: none;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
        }
        .btn-shop:hover { transform: translateY(-3px); background: var(--primary-blue); color: white; }

        .section-padding { padding: 80px 8%; }
        .center-text { text-align: center; margin-bottom: 50px; }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }
        .info-card {
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid #eee;
            transition: var(--transition);
        }
        .info-card:hover { border-color: var(--primary-blue); transform: translateY(-5px); }
        .info-card i { font-size: 40px; color: var(--primary-blue); margin-bottom: 20px; }

        .skills-section { background: var(--light-bg); padding: 80px 8%; }
        .skills-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
        }
        .progress-bar { height: 10px; background: #ddd; border-radius: 10px; margin-top: 10px; overflow: hidden; }
        .progress-fill { height: 100%; background: var(--gradient-main); width: 0; transition: width 1.5s ease-in-out; }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .team-item {
            position: relative;
            overflow: hidden;
            background: #fff;
            aspect-ratio: 4 / 5;
            opacity: 0;
            transform: translateX(-50px);
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            filter: blur(5px);
        }
        .team-item.animate-in {
            opacity: 1;
            transform: translateX(0);
            filter: blur(0);
        }
        .team-item:nth-child(2) { transition-delay: 0.1s; }
        .team-item:nth-child(3) { transition-delay: 0.2s; }
        .team-item:nth-child(4) { transition-delay: 0.3s; }
        .team-item:nth-child(5) { transition-delay: 0.4s; }
        .team-item img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .info {
            position: absolute;
            bottom: 0;
            left: 0;
            background: #2563eb;
            color: white;
            padding: 15px 25px;
            width: 70%;
            transition: width 0.3s ease;
        }
        .like-btn {
            background: rgba(255,255,255,0.2);
            border: none;
            border-radius: 30px;
            padding: 4px 12px;
            margin-top: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: white;
        }
        .heart-icon { font-size: 1rem; }
        .like-btn.liked .heart-icon { color: #ff4d6d; }

        .faq-grid { display: grid; gap: 30px; max-width: 1200px; margin: 40px auto; padding: 20px; grid-template-columns: repeat(auto-fit, minmax(280px,1fr)); }
        .faq-question {
            width: 100%;
            display: flex;
            justify-content: space-between;
            background: none;
            border: none;
            font-weight: bold;
            font-size: 1.1rem;
            padding: 15px 0;
            cursor: pointer;
            color: var(--dark-blue);
        }
        .faq-answer { max-height: 0; overflow: hidden; transition: 0.3s; }
        .faq-item.active .faq-answer { max-height: 200px; padding-bottom: 15px; }

        footer {
            background: linear-gradient(135deg, #0a2b3e 0%, #0d3b4f 100%);
            color: #fff;
            padding: 50px 8% 20px;
            margin-top: 60px;
        }
        .footer-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px,1fr)); gap: 40px; }
        .social-links a {
            color: white;
            background: rgba(255,255,255,0.1);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
        }
        .footer-bottom { text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); }

        /* ===== ENHANCED MOBILE RESPONSIVENESS FOR MENU (without changing other styles) ===== */
        @media (max-width: 768px) {
            .menu-icon { 
                display: block; 
                z-index: 1001;
            }
            .nav-links {
                position: fixed;
                top: 0;
                left: -100%;
                width: 75%;
                max-width: 320px;
                height: 100vh;
                background: white;
                flex-direction: column;
                justify-content: flex-start;
                padding: 80px 30px 30px;
                margin: 0;
                gap: 25px;
                box-shadow: 5px 0 25px rgba(0,0,0,0.15);
                transition: left 0.3s ease-in-out;
                z-index: 1000;
                display: flex;
                overflow-y: auto;
            }
            .nav-links.active {
                left: 0;
            }
            .nav-links li {
                width: 100%;
                text-align: left;
            }
            .nav-links a {
                font-size: 1.1rem;
                padding: 8px 0;
                display: block;
                color: var(--dark-blue);
            }
            /* Dropdown on mobile */
            .dropdown {
                position: static;
            }
            .dropdown-content {
                position: static;
                display: none;
                background: #f5f9fc;
                box-shadow: none;
                padding-left: 15px;
                margin-top: 8px;
                width: 100%;
                border-radius: 12px;
            }
            .dropdown.active .dropdown-content {
                display: block;
            }
            .dropdown > a {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .dropdown > a::after {
                content: '\f078';
                font-family: 'Font Awesome 6 Free';
                font-weight: 900;
                font-size: 12px;
                transition: transform 0.2s;
            }
            .dropdown.active > a::after {
                transform: rotate(180deg);
            }
            .team-grid {
                grid-template-columns: 1fr;
                gap: 20px;
                padding: 0 15px;
            }
            .hero {
                height: 60vh;
            }
            .section-padding {
                padding: 50px 5%;
            }
            .skills-section {
                padding: 50px 5%;
            }
            .skills-container {
                grid-template-columns: 1fr;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
            .footer-container {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 30px;
            }
            /* Overlay background when menu is open */
            body.menu-open::before {
                content: '';
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.5);
                z-index: 999;
                pointer-events: auto;
            }
        }
        
        :root {
            --primary-blue: #44a6cc;
            --dark-blue: #003366;
            --gradient-main: linear-gradient(135deg, #1f0bda 0%, #d66efd 100%);
            --overlay-gradient: linear-gradient(45deg, rgba(68, 166, 204, 0.85) 0%, rgba(0, 51, 102, 0.7) 100%);
            --light-bg: #f4f8fb;
            --white: #ffffff;
            --error-red: #ff4d4d;
            --transition: all 0.3s ease-in-out;
        }
        
        body.main-site-active {
            background: var(--white);
            padding: 0;
            display: block;
        }
        .main-content.show {
            display: block;
        }
    </style>
</head>
<body>
    <!-- REGISTRATION FORM (FIRST) -->
    <div class="registration-wrapper" id="regWrapper">
        <div class="beauty-card">
            <div class="hero-header">
                <h1>🏥 Neocare <span>Complete Medical</span></h1>
                <p>Secure your health journey — schedule your visit to access Neocare Complete Medical System.</p>
            </div>
            <div class="form-container">
                <div class="welcome-badge"><i class="fas fa-calendar-check"></i> <span>Patient registration portal</span></div>
                <div class="intro-headline"><h2>Welcome to Neocare</h2><p>Please schedule your visit to access the full medical ecosystem. Fill in your details below.</p></div>
                <form method="POST" action="formhandler.php" id="elegantMedicalForm" > 
                    <div class="input-field"><label><i class="fas fa-user-md"></i> Full Name <span class="required-asterisk">*</span></label><input type="text" name="full_name" id="apptFullName" placeholder="e.g., Dr. Olivia Bennett" autocomplete="off" required></div>
                    <div class="input-field"><label><i class="fas fa-envelope"></i> Email Address <span class="required-asterisk">*</span></label><input type="email" name="email" id="apptEmail" placeholder="hello@neocare.com" autocomplete="off" required></div>
                    <div class="row-duo">
                        <div class="input-field"><label><i class="fas fa-phone-alt"></i> Phone Number <span class="optional-tag">optional</span></label><input type="tel" name="phone" id="apptPhone" placeholder="+1 234 567 8900"></div>
                        <div class="input-field"><label><i class="fas fa-stethoscope"></i> Department <span class="optional-tag">specialty</span></label><input type="text" name="department" id="apptDepartment" placeholder="e.g., Neurology, Dental, Cardiology"></div>
                    </div>
                    <button type="submit" class="access-btn">Visit our system <i class="fas fa-arrow-right"></i></button>
                    <div id="gateError" class="access-error"><i class="fas fa-exclamation-triangle"></i> <span id="errorText">⚠️ Please provide valid name and email.</span></div>
                    <div class="access-footnote"><i class="fas fa-lock"></i><span>After logging in, you'll get full access to our medical portal, e‑records & AI insights.</span></div>
                    <div class="portal-tip"><i class="fas fa-shield-alt"></i> HIPAA-aligned • Encrypted • 24/7 portal access</div>
                </form>
            </div>
        </div>
    </div>

    <!-- REAL WEBSITE (Initially hidden, shows after registration) -->
    <div class="main-content" id="mainSite">
        <header>
            <div class="logo">Neocare</div>
            <div class="menu-icon" id="menu-toggle"><i class="fas fa-bars"></i></div>
            <ul class="nav-links" id="nav-menu">
                <li><a href="#">HOME</a></li>
                <li><a href="#ABOUT">ABOUT</a></li>
                <li class="dropdown"><a href="#medical">Performance <i class="fas fa-chevron-down"></i></a>
                    <ul class="dropdown-content"><li><a href="#registration">Neurology</a></li><li><a href="#registration">Dental Care</a></li><li><a href="#services">Technological services</a></li></ul>
                </li>
                <li><a href="#service">SERVICES</a></li>
                <li><a href="#Contact">CONTACT</a></li>
            </ul>
        </header>
        <section class="hero">
            <div class="hero-content">
                <h1>HEALTHCARE SOLUTIONS</h1>
                <p>Providing world-class medical services with a touch of compassion and the latest technology.</p>
                <br><br>
                <a href="#registration"><button class="btn-shop">Explore Our Services</button></a>
            </div>
        </section>
        <section id="ABOUT"><div class="center-text"><h2>Our Medical<span> Team </span></h2></div><div class="team-grid">
            <div class="team-item">
                <img src="images/Evans.jpeg" alt="A description of Evans">
                <div class="info">
                    <h3>Bamwesigye Evans</h3>
                    <p>Laboratory Technologists</p>
                     <div class="like-container">
                <button class="like-btn" onclick="handleLike(this)">
                    <span class="heart-icon">♥</span>
                    <span class="like-count">0</span>
                </button>
            </div>
        </div>
    </div>

            <div class="team-item">
                <img src="images/abdul.jpg" alt="Team">
                <div class="info">
                    <h3>Kamukama Abdul</h3>
                    <p>Radiologic Technologists</p>
            <div class="like-container">
                <button class="like-btn" onclick="handleLike(this)">
                    <span class="heart-icon">♥</span>
                    <span class="like-count">0</span>
                </button>
            </div>
        </div>
    </div>
            <div class="team-item"><img src="images/adrona.jpg" alt="Team"><div class="info"><h3>Nantongo Adrona</h3><p>Certified Nursing Assistant(CNA)</p><div class="like-container">
                <button class="like-btn" onclick="handleLike(this)">
                    <span class="heart-icon">♥</span>
                    <span class="like-count">0</span>
                </button>
            </div></div></div>
            <div class="team-item"><img src="images/Damm.jpeg" alt="Team"><div class="info"><h3>Musika Damasco</h3><p>Software Engineer</p><div class="like-container">
                <button class="like-btn" onclick="handleLike(this)">
                    <span class="heart-icon">♥</span>
                    <span class="like-count">0</span>
                </button>
            </div></div></div>
            <div class="team-item"><img src="images/mahoro.jpeg" alt="Team"><div class="info"><h3>Mahoro Annah</h3><p>Surgical Technologists</p><div class="like-container">
                <button class="like-btn" onclick="handleLike(this)">
                    <span class="heart-icon">♥</span>
                    <span class="like-count">0</span>
                </button>
            </div></div></div>
            <div class="team-item"><img src="images/WhatsApp Image 2026-03-09 at 4.24.04 PM.jpeg" alt="Team"><div class="info"><h3>Kamukama Abdul</h3><p>Radiologic Technologists</p><div class="like-container">
                <button class="like-btn" onclick="handleLike(this)">
                    <span class="heart-icon">♥</span>
                    <span class="like-count">0</span>
                </button>
            </div></div></div>
        </div></section>
        <section id="services" class="section-padding"><div class="center-text"><h2>Medicare Services <span>To Help</span></h2></div><div class="info-grid">
            <div class="info-card"><i class="fas fa-user-shield"></i><h3>Quality & Safety</h3><p>Highest international standards.</p></div>
            <div class="info-card"><i class="fas fa-microscope"></i><h3>Leading Tech</h3><p>Latest diagnostic tools.</p></div>
            <div class="info-card"><i class="fas fa-heartbeat"></i><h3>Expert Doctors</h3><p>Board-certified specialists.</p></div>
            <div class="info-card"><i class="fas fa-stethoscope"></i><h3>Antenatal Services</h3><p>High standards of care.</p></div>
            <div class="info-card"><i class="fas fa-first-aid"></i><h3>First Aid</h3><p>Emergency initial help.</p></div>
            <div class="info-card"><i class="fas fa-syringe"></i><h3>Injection</h3><p>Quick and effective.</p></div>
        </div></section>
        <section id="medical" class="skills-section"><div class="center-text"><h2>Our Medical <span>Performance Expertise</span></h2></div><div class="skills-container">
            <div class="skill-box"><p>Dental & Oral Health (70%)</p><div class="progress-bar"><div class="progress-fill" data-width="70%"></div></div></div>
            <div class="skill-box"><p>Patient Satisfaction (95%)</p><div class="progress-bar"><div class="progress-fill" data-width="95%"></div></div></div>
            <div class="skill-box"><p>Radiology & Imaging (82%)</p><div class="progress-bar"><div class="progress-fill" data-width="82%"></div></div></div>
            <div class="skill-box"><p>Intensive care Unit(ICU) (67.9%)</p><div class="progress-bar"><div class="progress-fill" data-width="67.9%"></div></div></div>
            <div class="skill-box"><p>Cardiology (84%)</p><div class="progress-bar"><div class="progress-fill" data-width="84%"></div></div></div>
            <div class="skill-box"><p>Mental Health Services (71.6%)</p><div class="progress-bar"><div class="progress-fill" data-width="71.6%"></div></div></div>
        </div></section>


        <div id="service" class="faq-grid">
            <div class="faq-item">
                <button class="faq-question" onclick="toggleFaq(this)">What services does Neocare offer?<span class="icon">+</span></button>
                <div class="faq-answer">Neocare offers a comprehensive range of medical services including Quality & Safety with international standards, 
                    Leading Tech featuring the latest diagnostic tools, Expert Doctors who are board-certified specialists, 
                    Antenatal Services providing high standards of care for mothers, First Aid for emergency initial help, 
                    and Injections delivered quickly and effectively.
                     Additionally, the medical system provides specialized departments such as Neurology,
                      Surgical Technologists, 
                      and outpatient rehabilitation services—all supported by AI insights and electronic health records..

                </div>
            </div>

        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">Do I need a referral?<span class="icon">+</span></button>
            <div class="faq-answer">This means that while a referral is preferred (likely for specialist consultations or insurance purposes), it is not strictly required. You can still book an appointment directly, but Neocare recommends contacting them for specific guidance based on your medical needs or insurance policy.



            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question" onclick="toggleFaq(this)">How to book appointment?<span class="icon">+</span></button>
            <div class="faq-answer">"Online patient portal or direct line."

This means you can book an appointment with Neocare in two ways:

Online patient portal – Through the website's registration and appointment system (the same form you completed to access the portal).

Direct line – By calling their phone number (listed in the footer as +256 769977422)..

            </div>
        </div>
    </div>

        <footer id="Contact"><div class="footer-container"><div class="footer-section"><h3>Neocare</h3><p>Compassionate world-class medical care.</p><div class="social-links"><a href="#"><i class="fab fa-facebook-f"></i></a><a href="#"><i class="fab fa-twitter"></i></a></div></div>
        <div class="footer-section"><h3>Quick Links</h3><p><a href="#" style="color:#d1e0e8;">Home</a></p><p><a href="#ABOUT" style="color:#d1e0e8;">About</a></p></div>
        <div class="footer-section"><h3>Contact</h3><p><i class="fas fa-map-marker-alt"></i> Group 11 website and programming</p><p><i class="fas fa-phone"></i> +256 769977422</p></div>
        <div class="footer-section"><h3>Development Team</h3><p>Bamwesigye Evans</p><p>Kamukama Abdul</p><p>Nantongo Adrona</p><p>Mahoro Annah</p><p>Musika Damasco</p></div></div><div class="footer-bottom"><p>&copy; 2026 Neocare Complete Medical System.</p><p>Group 11 | Kyambogo University</p></div></footer>
    </div>

    <div id="toastNotif" class="toast-neo"><i class="fas fa-check-circle"></i> <span id="toastMsg">Access granted</span></div>

    <script>
        // Registration + website flow: registration shows first, after submit -> show real website
        const regWrapper = document.getElementById('regWrapper');
        const mainSite = document.getElementById('mainSite');
        const form = document.getElementById('elegantMedicalForm');
        const fullNameInput = document.getElementById('apptFullName');
        const emailInput = document.getElementById('apptEmail');
        const errorDiv = document.getElementById('gateError');
        const errorSpan = document.getElementById('errorText');
        const toast = document.getElementById('toastNotif');
        const toastMsgSpan = document.getElementById('toastMsg');
        
        function showToast(message, isError = false) {
            toastMsgSpan.innerHTML = message;
            toast.style.background = isError ? '#b13e34dd' : '#0f2e3ae6';
            toast.classList.add('show');
            setTimeout(() => { toast.classList.remove('show'); }, 3200);
        }
        
        // Save to localStorage test db + simulate formhandler.php POST
        async function saveAppointment(data) {
            const params = new URLSearchParams();
            params.append('full_name', data.full_name);
            params.append('email', data.email);
            params.append('phone', data.phone);
            params.append('department', data.department);
            try { await fetch('formhandler.php', { method: 'POST', body: params }); } catch(e) {}
            let appointments = JSON.parse(localStorage.getItem('neocare_appointments_db') || '[]');
            appointments.push({ id: Date.now(), ...data });
            localStorage.setItem('neocare_appointments_db', JSON.stringify(appointments));
        }
        
        form.addEventListener('submit', async function(event) {
            event.preventDefault();
            const nameVal = fullNameInput.value.trim();
            const emailVal = emailInput.value.trim();
            const emailPattern = /^[^\s@]+@([^\s@]+\.)+[^\s@]+$/;
            if (nameVal.length < 2 || emailVal === '' || !emailPattern.test(emailVal)) {
                let errMessage = '⚠️ Please provide valid full name and email address.';
                errorSpan.innerHTML = errMessage;
                errorDiv.classList.add('show');
                showToast(errMessage, true);
                if (nameVal.length < 2) fullNameInput.style.borderColor = '#e2574c';
                if (!emailPattern.test(emailVal)) emailInput.style.borderColor = '#e2574c';
                return false;
            }
            errorDiv.classList.remove('show');
            const appointmentData = {
                full_name: nameVal,
                email: emailVal,
                phone: document.getElementById('apptPhone').value.trim(),
                department: document.getElementById('apptDepartment').value.trim()
            };
            await saveAppointment(appointmentData);
            sessionStorage.setItem('neocare_access_granted', 'true');
            sessionStorage.setItem('appointmentName', nameVal);
            showToast(`✨ Welcome ${nameVal}! Redirecting to secure portal...`, false);
            setTimeout(() => {
                regWrapper.classList.add('hide-reg');
                document.body.classList.add('main-site-active');
                mainSite.classList.add('show');
                initMainFeatures();
                speakWelcome(nameVal);
            }, 800);
        });
        
        function speakWelcome(name) {
            try { 
                let utterance = new SpeechSynthesisUtterance(`Welcome ${name}, to neocare hospital website.`);
                utterance.rate = 0.9;
                window.speechSynthesis.speak(utterance);
            } catch(e) {}
        }
        
        // Enhanced mobile menu and dropdown handling
        function initMainFeatures() {
            const menuToggle = document.getElementById('menu-toggle');
            const navMenu = document.getElementById('nav-menu');
            const bodyEl = document.body;
            
            if (menuToggle) {
                // Remove existing listeners to avoid duplicates
                const newToggle = menuToggle.cloneNode(true);
                menuToggle.parentNode.replaceChild(newToggle, menuToggle);
                const finalToggle = document.getElementById('menu-toggle');
                
                finalToggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    navMenu.classList.toggle('active');
                    bodyEl.classList.toggle('menu-open');
                    const icon = finalToggle.querySelector('i');
                    if (icon) {
                        if (navMenu.classList.contains('active')) {
                            icon.classList.remove('fa-bars');
                            icon.classList.add('fa-times');
                        } else {
                            icon.classList.remove('fa-times');
                            icon.classList.add('fa-bars');
                        }
                    }
                });
            }
            
            // Close menu when clicking on a link (for mobile)
            const navLinks = document.querySelectorAll('.nav-links a');
            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth <= 768) {
                        navMenu.classList.remove('active');
                        bodyEl.classList.remove('menu-open');
                        const menuIcon = document.getElementById('menu-toggle');
                        if (menuIcon) {
                            const icon = menuIcon.querySelector('i');
                            if (icon) {
                                icon.classList.remove('fa-times');
                                icon.classList.add('fa-bars');
                            }
                        }
                    }
                });
            });
            
            // Mobile dropdown toggle for performance menu
            const dropdowns = document.querySelectorAll('.dropdown');
            dropdowns.forEach(dropdown => {
                const dropLink = dropdown.querySelector('a');
                if (dropLink) {
                    dropLink.addEventListener('click', (e) => {
                        if (window.innerWidth <= 768) {
                            e.preventDefault();
                            dropdown.classList.toggle('active');
                        }
                    });
                }
            });
            
            // Progress bars animation
            const progressObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => { if (entry.isIntersecting) { entry.target.style.width = entry.target.getAttribute('data-width'); } });
            }, { threshold: 0.4 });
            document.querySelectorAll('.progress-fill').forEach(fill => progressObserver.observe(fill));
            
            // Team items animation
            const teamItems = document.querySelectorAll('.team-item');
            const teamObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => { if (entry.isIntersecting) entry.target.classList.add('animate-in'); });
            }, { threshold: 0.2 });
            teamItems.forEach(item => teamObserver.observe(item));
            
            // Close menu on window resize (if screen becomes larger)
            window.addEventListener('resize', () => {
                if (window.innerWidth > 768 && navMenu.classList.contains('active')) {
                    navMenu.classList.remove('active');
                    bodyEl.classList.remove('menu-open');
                    const menuIcon = document.getElementById('menu-toggle');
                    if (menuIcon) {
                        const icon = menuIcon.querySelector('i');
                        if (icon) {
                            icon.classList.remove('fa-times');
                            icon.classList.add('fa-bars');
                        }
                    }
                }
            });
        }
        
        window.toggleFaq = function(element) {
            const item = element.parentElement;
            const icon = element.querySelector('.icon');
            if (item.classList.contains('active')) { item.classList.remove('active'); if(icon) icon.textContent = '+'; } 
            else { item.classList.add('active'); if(icon) icon.textContent = '−'; }
        };
        window.handleLike = function(btn) {
            const countSpan = btn.querySelector('.like-count');
            let count = parseInt(countSpan.textContent);
            if (btn.classList.contains('liked')) { btn.classList.remove('liked'); countSpan.textContent = count - 1; } 
            else { btn.classList.add('liked'); countSpan.textContent = count + 1; }
        };
        
        if (sessionStorage.getItem('neocare_access_granted') === 'true') {
            regWrapper.classList.add('hide-reg');
            document.body.classList.add('main-site-active');
            mainSite.classList.add('show');
            initMainFeatures();
        }
    </script>
</body>
</html>