<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | LX Interior</title>
    
    <!-- Fonts, AOS Animation & Icons Library -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-gold: #96703C;
            --white: #FFFFFF;
            --cream: #FBF8F3;
            --dark-olive: #3D3B11;
            --text-gray: #5C5A52;
            --line-color: rgba(61, 59, 17, 0.08);
            --border-soft: #E2E8F0;
        }

        /* --- STRICT LAYOUT CONSTRAINTS & RESET --- */
        *, *::before, *::after {
            box-sizing: border-box;
        }

        body, html {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            font-family: 'Poppins', sans-serif;
            background-color: var(--cream);
            font-style: normal;
        }

        /* --- GLOBAL LINING BOX BACKGROUND --- */
        .lining-bg {
            background-image: 
                linear-gradient(var(--line-color) 1px, transparent 1px),
                linear-gradient(90deg, var(--line-color) 1px, transparent 1px);
            background-size: 50px 50px;
            background-position: center center;
            position: relative;
        }

        /* --- BANNER HERO SECTION (50vh) --- */
        .about-banner {
            position: relative;
            width: 100%;
            height: 50vh;
            min-height: 350px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            z-index: 1;
            background-image: url('https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=1920');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* Dark Overlay for Hero Image */
        .about-banner::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(10, 10, 10, 0.75);
            z-index: -1;
        }

        .banner-breadcrumb {
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--white);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-style: normal;
        }

        .banner-breadcrumb .highlight {
            color: var(--primary-gold);
        }

        .banner-breadcrumb .fa-chevron-right {
            font-size: 0.65rem;
            opacity: 0.7;
        }

        .banner-title {
            font-family: 'Poppins', sans-serif;
            color: var(--white);
            font-size: 3.2rem;
            font-weight: 800;
            margin: 0 0 20px 0;
            line-height: 1.1;
            font-style: normal;
        }
        
        .banner-subtitle {
            color: #D1D5DB;
            font-size: 1rem;
            max-width: 600px;
            margin: 0 auto 20px auto;
            line-height: 1.6;
            font-weight: 400;
            font-style: normal;
        }

        .banner-accent {
            width: 60px;
            height: 4px;
            background-color: var(--primary-gold);
            border-radius: 2px;
        }

        /* --- TYPOGRAPHY & COMMON ELEMENTS --- */
        .section-badge {
            color: var(--primary-gold);
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 15px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-style: normal;
        }

        .section-badge::after {
            content: '';
            height: 1px;
            width: 40px;
            background: var(--primary-gold);
            display: inline-block;
        }

        .heading-main {
            font-family: 'Playfair Display', serif;
            color: var(--dark-olive);
            font-size: 2.4rem;
            font-weight: 700;
            line-height: 1.25;
            margin: 0 0 20px 0;
            font-style: normal;
        }

        .text-body {
            color: var(--text-gray);
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 20px;
            font-style: normal;
        }

        .content-section {
            padding: 80px 5%;
            width: 100%;
            position: relative;
            z-index: 2;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* --- ABOUT LX INTERIOR (Split Layout) --- */
        .about-split {
            display: flex;
            align-items: center;
            gap: 50px;
        }

        .about-content-area {
            flex: 1;
        }

        .about-image-area {
            flex: 1;
            position: relative;
            height: 450px;
            width: 100%;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border: 8px solid var(--white);
        }

        .about-image-area img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* --- MISSION, VISION, SCOPE GRID --- */
        .mvs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .mvs-card {
            background: var(--white);
            padding: 40px 30px;
            border-radius: 6px;
            border: 1px solid var(--line-color);
            position: relative;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            z-index: 1;
            overflow: hidden;
        }

        .mvs-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 4px;
            background-color: var(--primary-gold);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
        }

        .mvs-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        }

        .mvs-card:hover::before {
            transform: scaleX(1);
        }

        .mvs-icon {
            width: 60px;
            height: 60px;
            background: rgba(150, 112, 60, 0.1);
            color: var(--primary-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        .mvs-card h3 {
            color: var(--dark-olive);
            font-size: 1.3rem;
            font-weight: 600;
            margin: 0 0 15px 0;
            font-style: normal;
        }

        /* --- MORE ABOUT THE COMPANY (Stats & Details) --- */
        .company-details-section {
            background-color: var(--white);
            border-top: 1px solid var(--border-soft);
            border-bottom: 1px solid var(--border-soft);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 40px;
            border-top: 1px solid var(--line-color);
            padding-top: 40px;
        }

        .stat-box {
            text-align: center;
            padding: 20px;
        }

        .stat-number {
            font-family: 'Playfair Display', serif;
            color: var(--primary-gold);
            font-size: 2.5rem;
            font-weight: 700;
            display: block;
            margin-bottom: 5px;
            font-style: normal;
        }

        .stat-label {
            color: var(--dark-olive);
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-style: normal;
        }

        /* --- RESPONSIVE ADJUSTMENTS --- */
        @media (max-width: 991px) {
            .about-split {
                flex-direction: column;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 576px) {
            .about-banner {
                height: 40vh;
                min-height: 300px;
            }
            .banner-title {
                font-size: 2rem;
            }
            .content-section {
                padding: 60px 5%;
            }
            .heading-main {
                font-size: 1.8rem;
            }
            .about-image-area {
                height: 300px;
            }
            .mvs-grid {
                grid-template-columns: 1fr;
            }
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
    </style>
</head>
<body>

    <!-- NAVBAR INCLUDE -->
    <?php include 'navbar.php'; ?>

    <!-- HERO BANNER SECTION -->
    <section class="about-banner">
        <div data-aos="fade-up" data-aos-duration="1000" style="display: flex; flex-direction: column; align-items: center; padding: 0 20px;">
            <div class="banner-breadcrumb">
                <span class="highlight">HOME</span> 
                <span class="fa-solid fa-chevron-right"></span> 
                <span>ABOUT</span>
            </div>
            
            <h1 class="banner-title">Who We Are</h1>
            
            <p class="banner-subtitle">Discover the passion, expertise, and commitment that drives LX Interior to deliver uncompromising architectural and spatial excellence.</p>
            
            <div class="banner-accent"></div>
        </div>
    </section>

    <div class="lining-bg">

        <!-- ABOUT LX INTERIOR SECTION -->
        <section class="content-section">
            <div class="container about-split">
                <div class="about-content-area" data-aos="fade-right" data-aos-duration="1000">
                    <div class="section-badge">
                        <span class="fa-solid fa-building"></span> The Studio
                    </div>
                    <h2 class="heading-main">Designing Spaces That Define Your Lifestyle</h2>
                    <p class="text-body">LX Interior is a premier architectural and interior design firm based in Dhanbad, dedicated to transforming ordinary environments into extraordinary living and working spaces. We believe that professional design requires a perfect balance of aesthetic appeal and structural functionality.</p>
                    <p class="text-body">With a robust team of experienced designers, project managers, and execution specialists, we handle every detail from the initial blueprint to the final finishing touches. We strictly avoid cluttered designs, focusing entirely on clean, modern, and highly optimized layouts tailored to your exact requirements.</p>
                    
                    <ul style="list-style: none; padding: 0; margin: 30px 0 0 0;">
                        <li style="margin-bottom: 15px; font-weight: 500; color: var(--dark-olive); display: flex; align-items: center; gap: 12px; font-size: 0.95rem;">
                            <span class="fa-solid fa-circle-check" style="color: var(--primary-gold); font-size: 1.1rem;"></span> Tailored Spatial Planning
                        </li>
                        <li style="margin-bottom: 15px; font-weight: 500; color: var(--dark-olive); display: flex; align-items: center; gap: 12px; font-size: 0.95rem;">
                            <span class="fa-solid fa-circle-check" style="color: var(--primary-gold); font-size: 1.1rem;"></span> Premium Material Sourcing
                        </li>
                        <li style="margin-bottom: 0; font-weight: 500; color: var(--dark-olive); display: flex; align-items: center; gap: 12px; font-size: 0.95rem;">
                            <span class="fa-solid fa-circle-check" style="color: var(--primary-gold); font-size: 1.1rem;"></span> Flawless Turnkey Execution
                        </li>
                    </ul>
                </div>
                
                <div class="about-image-area" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
                    <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&q=80&w=800" alt="LX Interior Office Setup">
                </div>
            </div>
        </section>

        <!-- MISSION, VISION, SCOPE SECTION -->
        <section class="content-section" style="padding-top: 20px;">
            <div class="container">
                <div style="text-align: center; max-width: 700px; margin: 0 auto;" data-aos="fade-up" data-aos-duration="800">
                    <div class="section-badge" style="justify-content: center;">
                        <span class="fa-solid fa-compass"></span> Our Directives
                    </div>
                    <h2 class="heading-main">Mission, Vision & Scope</h2>
                </div>

                <div class="mvs-grid">
                    <!-- Mission -->
                    <div class="mvs-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                        <div class="mvs-icon">
                            <span class="fa-solid fa-bullseye"></span>
                        </div>
                        <h3>Our Mission</h3>
                        <p class="text-body" style="margin-bottom: 0;">To deliver high-performance, aesthetically pleasing, and deeply functional spaces that enhance the daily lives of our clients through meticulous planning and premium execution. We commit to zero-compromise quality on every project.</p>
                    </div>

                    <!-- Vision -->
                    <div class="mvs-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                        <div class="mvs-icon">
                            <span class="fa-solid fa-eye"></span>
                        </div>
                        <h3>Our Vision</h3>
                        <p class="text-body" style="margin-bottom: 0;">To be recognized as the most trusted and innovative interior design studio in the region, constantly setting new benchmarks in architectural design, material sustainability, and ultimate client satisfaction.</p>
                    </div>

                    <!-- Scope -->
                    <div class="mvs-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
                        <div class="mvs-icon">
                            <span class="fa-solid fa-layer-group"></span>
                        </div>
                        <h3>Our Scope</h3>
                        <p class="text-body" style="margin-bottom: 0;">From comprehensive residential makeovers to large-scale corporate environments, our scope covers 2D/3D spatial planning, custom furniture design, modular kitchen integrations, and complete end-to-end turnkey solutions.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- MORE ABOUT THE COMPANY SECTION -->
        <section class="content-section company-details-section">
            <div class="container" data-aos="fade-up" data-aos-duration="1000">
                <div style="max-width: 800px; margin: 0 auto; text-align: center;">
                    <div class="section-badge" style="justify-content: center;">
                        <span class="fa-solid fa-chart-line"></span> Track Record
                    </div>
                    <h2 class="heading-main">A Legacy of Excellence</h2>
                    <p class="text-body">Over the past decade, LX Interior has built a reputation grounded in trust, transparency, and superior craftsmanship. We do not just build spaces; we build long-term relationships with our clients by consistently delivering projects on time and strictly within the agreed budget parameters.</p>
                </div>

                <div class="stats-grid">
                    <div class="stat-box" data-aos="zoom-in" data-aos-duration="800" data-aos-delay="100">
                        <span class="stat-number">250+</span>
                        <span class="stat-label">Projects Completed</span>
                    </div>
                    <div class="stat-box" data-aos="zoom-in" data-aos-duration="800" data-aos-delay="200">
                        <span class="stat-number">12+</span>
                        <span class="stat-label">Years of Experience</span>
                    </div>
                    <div class="stat-box" data-aos="zoom-in" data-aos-duration="800" data-aos-delay="300">
                        <span class="stat-number">35+</span>
                        <span class="stat-label">Expert Professionals</span>
                    </div>
                    <div class="stat-box" data-aos="zoom-in" data-aos-duration="800" data-aos-delay="400">
                        <span class="stat-number">98%</span>
                        <span class="stat-label">Client Satisfaction</span>
                    </div>
                </div>
            </div>
        </section>

    </div> <!-- End Lining Background Wrapper -->

    <!-- FLOATING CALL TO ACTION -->
    <?php include 'CTA.php'; ?>

    <!-- FOOTER INCLUDE -->
    <?php include 'footer.php'; ?>
    <?php include 'CTA.php'; ?>

    <!-- AOS INITIALIZATION -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            AOS.init({
                once: true,
                offset: 50
            });
        });
    </script>

</body>
</html>