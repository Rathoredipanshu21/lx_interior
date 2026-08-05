<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts for Elegant Typography -->
     <link rel="shortcut icon" href="Assets/icon.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* CSS Variables */
        :root {
            --primary-gold: #96703C; 
            --white: #FFFFFF;
            --dark-olive: #3D3B11;
            --text-gray: #555555;
            --transition-speed: 0.4s;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            overflow-x: hidden;
            font-family: 'Poppins', sans-serif;
            background-color: var(--white);
        }

        /* --- TOP HEADER WITH TREE BACKGROUND --- */
        .top-header {
            /* Elegant dark overlay + high quality tree silhouette background */
            background: linear-gradient(rgba(30, 29, 10, 0.88), rgba(30, 29, 10, 0.88)), 
                        url('https://images.unsplash.com/photo-1542273917363-3b1817f69a2d?auto=format&fit=crop&q=80&w=1600') center/cover no-repeat;
            color: var(--white);
            font-size: 0.85rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 5%;
            transition: transform var(--transition-speed) ease-in-out, height var(--transition-speed);
            height: 45px;
            overflow: hidden;
            border-bottom: 2px solid var(--primary-gold);
        }

        .top-header .contact-info, 
        .top-header .social-icons {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .top-header i {
            color: var(--primary-gold);
            margin-right: 8px;
        }

        .social-icons a {
            color: var(--white);
            text-decoration: none;
            transition: color 0.3s;
            font-size: 1rem;
        }

        .social-icons a:hover {
            color: var(--primary-gold);
        }

        /* --- MAIN NAVBAR --- */
        .main-navbar {
            background-color: var(--white);
            padding: 10px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            transition: padding var(--transition-speed) ease-in-out, box-shadow var(--transition-speed);
            position: relative;
            z-index: 999;
        }

        /* Brand / Logo Section */
        .brand-container {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
            background: transparent;
        }

        .brand-container img {
            height: 65px;
            width: auto;
            object-fit: contain;
            background: transparent;
            transition: height var(--transition-speed);
        }

        /* Stacked Brand Text */
        .brand-text {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark-olive);
            text-transform: uppercase;
            letter-spacing: 2px;
            line-height: 1.1;
        }

        .brand-slogan {
            font-family: 'Playfair Display', serif;
            font-size: 0.95rem;
            font-style: normal;
            color: var(--primary-gold);
            letter-spacing: 0.5px;
            margin-top: 2px;
        }

        /* Navigation Links */
        .nav-links {
            display: flex;
            align-items: center;
            gap: 35px;
            list-style: none;
        }

        .nav-links li a:not(.btn-enquiry) {
            text-decoration: none;
            color: var(--dark-olive);
            font-weight: 500;
            font-size: 0.95rem;
            position: relative;
            transition: color 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding-bottom: 5px;
        }

        .nav-links li a:not(.btn-enquiry):hover, 
        .nav-links li a:not(.btn-enquiry).active {
            color: var(--primary-gold);
        }

        /* Professional Underline Effect */
        .nav-links li a:not(.btn-enquiry)::after {
            content: '';
            position: absolute;
            width: 0%;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--primary-gold);
            transition: width 0.3s ease-in-out;
        }

        .nav-links li a:not(.btn-enquiry):hover::after, 
        .nav-links li a:not(.btn-enquiry).active::after {
            width: 100%;
        }

        /* Solid Professional Enquiry Button */
        .btn-enquiry {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: var(--primary-gold);
            color: var(--white) !important;
            padding: 10px 24px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: 1px solid var(--primary-gold);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-enquiry i {
            font-size: 1rem;
        }

        .btn-enquiry:hover {
            background-color: transparent;
            color: var(--primary-gold) !important;
        }

        /* --- STICKY HEADER WRAPPER --- */
        .header-wrapper {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            transition: transform var(--transition-speed) ease;
        }

        /* Scroll Animation Logic */
        body.scrolled .header-wrapper {
            transform: translateY(-45px); /* Hides top-header precisely */
        }
        
        body.scrolled .main-navbar {
            padding: 10px 5%;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            background-color: rgba(255, 255, 255, 0.98);
        }
        
        body.scrolled .brand-container img {
            height: 55px;
        }

        /* --- CUSTOM MENU ICON matching image_defa03.png --- */
        .menu-toggle {
            display: none;
            background: transparent;
            border: none;
            width: 34px;
            height: 22px;
            cursor: pointer;
            position: relative;
            z-index: 1001;
            flex-direction: column;
            justify-content: space-between;
            align-items: flex-end; /* Right align the staggered bars */
        }

        .menu-toggle span {
            display: block;
            height: 3.5px;
            background-color: var(--dark-olive);
            border-radius: 10px; /* Rounded pill ends like image */
            transition: all 0.35s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        /* Staggered bar lengths matching image_defa03.png */
        .menu-toggle span:nth-child(1) { width: 100%; }
        .menu-toggle span:nth-child(2) { width: 72%; }
        .menu-toggle span:nth-child(3) { width: 45%; }

        /* Bounce Animation */
        @keyframes subtleBounce {
            0% { transform: scale(1); }
            50% { transform: scale(0.85); }
            100% { transform: scale(1); }
        }

        .menu-toggle.bounce {
            animation: subtleBounce 0.4s ease-in-out;
        }

        /* Active State Animation into 'X' */
        .menu-toggle.active span:nth-child(1) {
            width: 100%;
            transform: translateY(9px) rotate(45deg);
            background-color: var(--primary-gold);
        }
        .menu-toggle.active span:nth-child(2) {
            opacity: 0;
            transform: translateX(-10px);
        }
        .menu-toggle.active span:nth-child(3) {
            width: 100%;
            transform: translateY(-9px) rotate(-45deg);
            background-color: var(--primary-gold);
        }

        /* --- RESPONSIVE DESIGN --- */
        @media (max-width: 1100px) {
            .nav-links { gap: 20px; }
        }

        @media (max-width: 991px) {
            .top-header { display: none; }
            
            body.scrolled .header-wrapper {
                transform: translateY(0); 
            }

            .menu-toggle { display: flex; }

            .nav-links {
                position: fixed;
                top: 0;
                right: -100%;
                width: 100vw;
                height: 100vh;
                background-color: var(--white);
                flex-direction: column;
                justify-content: center;
                align-items: center;
                gap: 40px;
                transition: right 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
                z-index: 1000;
                box-shadow: -5px 0 20px rgba(0,0,0,0.05);
            }

            .nav-links.active { right: 0; }

            .nav-links li a:not(.btn-enquiry) {
                color: var(--dark-olive);
                font-size: 1.5rem;
                font-family: 'Playfair Display', serif;
            }

            .nav-links li a:not(.btn-enquiry):hover,
            .nav-links li a:not(.btn-enquiry).active {
                color: var(--primary-gold);
            }
            
            .nav-links li a:not(.btn-enquiry)::after {
                background-color: var(--primary-gold);
                bottom: -5px;
            }

            .btn-enquiry {
                font-size: 1.2rem;
                padding: 12px 30px;
            }
        }
        
        @media (max-width: 500px) {
            .brand-name { font-size: 1.3rem; }
            .brand-slogan { font-size: 0.75rem; }
            .brand-container img { height: 45px; }
            body.scrolled .brand-container img { height: 40px; }
        }
        
        .header-spacer { height: 130px; }

        /* On mobile the top-header (contact bar) is hidden, so the fixed
           header-wrapper is shorter than 130px. Shrink the spacer to match
           the actual navbar height so no extra white gap is left behind. */
        @media (max-width: 991px) {
            .header-spacer { height: 90px; }
        }

        @media (max-width: 500px) {
            .header-spacer { height: 72px; }
        }
    </style>
</head>
<body>

    <!-- STICKY HEADER WRAPPER -->
    <div class="header-wrapper">
        
        <!-- TOP CONTACT HEADER WITH TREE BACKGROUND -->
        <div class="top-header">
            <div class="contact-info">
                <span><i class="fa-solid fa-location-dot"></i>Dhanbad , Jharkhand ,826001</span>
                <span><i class="fa-solid fa-phone"></i> +91 9876543210</span>
                <span><i class="fa-solid fa-envelope"></i> hello@lxinterior.com</span>
            </div>
            <div class="social-icons">
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-pinterest-p"></i></a>
                <a href="#"><i class="fa-brands fa-houzz"></i></a>
            </div>
        </div>

        <!-- MAIN NAVBAR -->
        <nav class="main-navbar">
            
            <!-- Logo & Stacked Brand Name -->
            <a href="index" class="brand-container">
                <img src="Assets/logo.png" alt="LX Interior Logo">
                <div class="brand-text">
                    <span class="brand-name">LX interior</span>
                    <span class="brand-slogan">Inspired by Luxury</span>
                </div>
            </a>

            <!-- Navigation Links -->
            <ul class="nav-links">
                <!-- Hardcoded class="active" has been removed -->
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="contact.php">Contact</a></li>
                <!-- Solid Professional Enquiry Button -->
                <li><a href="enquiry.php" class="btn-enquiry"><i class="fa-regular fa-paper-plane"></i> Enquiry</a></li>
            </ul>

            <!-- Custom Staggered Menu Toggle Icon (image_defa03.png style) -->
            <button class="menu-toggle" id="mobile-menu-btn" aria-label="Toggle Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

        </nav>
    </div>

    <!-- spacer to offset the fixed header -->
    <div class="header-spacer"></div>

    <!-- Javascript for Scroll and Menu Animation -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const body = document.body;
            const menuBtn = document.getElementById('mobile-menu-btn');
            const navLinks = document.querySelector('.nav-links');
            const links = document.querySelectorAll('.nav-links li a:not(.btn-enquiry)');

            // --- Set Active Page Class on Load ---
            const currentLocation = window.location.href;
            let isMatched = false;
            
            links.forEach(link => {
                link.classList.remove('active');
                if (currentLocation.includes(link.getAttribute('href'))) {
                    link.classList.add('active');
                    isMatched = true;
                }
            });

            // Default to Home if root path or no match
            if (!isMatched) {
                const homeLink = document.querySelector('.nav-links li a[href="index"]');
                if (homeLink) homeLink.classList.add('active');
            }

            // --- Sticky Header Scroll Logic ---
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    body.classList.add('scrolled');
                } else {
                    body.classList.remove('scrolled');
                }
            });

            // --- Mobile Menu Toggle Logic ---
            menuBtn.addEventListener('click', (e) => {
                menuBtn.classList.add('bounce');
                
                menuBtn.classList.toggle('active');
                navLinks.classList.toggle('active');
                
                if(navLinks.classList.contains('active')) {
                    document.body.style.overflowY = 'hidden';
                } else {
                    document.body.style.overflowY = 'auto';
                }

                setTimeout(() => {
                    menuBtn.classList.remove('bounce');
                }, 400);
            });
            
            // Close menu when clicking a link (mobile) & update active class on click
            links.forEach(link => {
                link.addEventListener('click', function() {
                    links.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');

                    if (window.innerWidth <= 991) {
                        menuBtn.classList.remove('active');
                        navLinks.classList.remove('active');
                        document.body.style.overflowY = 'auto';
                    }
                });
            });
        });
    </script>

</body>
</html>