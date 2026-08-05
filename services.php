<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services | LX Interior</title>
    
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
            width: 100%;
            overflow: hidden;
        }

        /* --- BANNER HERO SECTION (50vh) --- */
        .services-banner {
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
        .services-banner::before {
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
            max-width: 650px;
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

        /* --- INTRO SECTION --- */
        .intro-box {
            background: var(--white);
            padding: 50px;
            border-radius: 6px;
            border: 1px solid var(--line-color);
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            text-align: center;
            max-width: 900px;
            margin: 0 auto;
        }

        /* --- ABOUT OUR SERVICES SECTION --- */
        .about-services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .about-service-card {
            background: var(--white);
            padding: 35px 30px;
            border-radius: 6px;
            border: 1px solid var(--line-color);
            border-top: 4px solid var(--primary-gold);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .about-service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
        }

        .card-icon-wrap {
            width: 55px;
            height: 55px;
            background: rgba(150, 112, 60, 0.1);
            color: var(--primary-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 20px;
        }

        .card-heading {
            font-family: 'Playfair Display', serif;
            color: var(--dark-olive);
            font-size: 1.3rem;
            font-weight: 700;
            margin: 0 0 12px 0;
            font-style: normal;
        }

        /* --- RESPONSIVE ADJUSTMENTS --- */
        @media (max-width: 991px) {
            .banner-title {
                font-size: 2.5rem;
            }
            .intro-box {
                padding: 35px 25px;
            }
        }

        @media (max-width: 576px) {
            .services-banner {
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
            .about-services-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- NAVBAR INCLUDE -->
    <?php include 'navbar.php'; ?>

    <!-- HERO BANNER SECTION (50vh) -->
    <section class="services-banner">
        <div data-aos="fade-up" data-aos-duration="1000" style="display: flex; flex-direction: column; align-items: center; padding: 0 20px;">
            <div class="banner-breadcrumb">
                <span class="highlight">HOME</span> 
                <span class="fa-solid fa-chevron-right"></span> 
                <span>SERVICES</span>
            </div>
            
            <h1 class="banner-title">Our Interior Services</h1>
            
            <p class="banner-subtitle">Explore tailored, high-performance architectural and interior solutions designed for modern residences, corporate hubs, and commercial environments.</p>
            
            <div class="banner-accent"></div>
        </div>
    </section>

    <div class="lining-bg">

        <!-- INTRO CONTENT SECTION -->
        <section class="content-section">
            <div class="container" data-aos="fade-up" data-aos-duration="1000">
                <div class="intro-box">
                    <div class="section-badge" style="justify-content: center;">
                        <span class="fa-solid fa-layer-group"></span> Comprehensive Solutions
                    </div>
                    <h2 class="heading-main">Architectural Precision & Design Excellence</h2>
                    <p class="text-body" style="margin-bottom: 0;">
                        At LX Interior, we offer an extensive suite of interior design services engineered to meet your specific lifestyle and business goals. From structural space planning to custom modular integrations, our designs prioritize spatial efficiency, ergonomic comfort, and long-term durability.
                    </p>
                </div>
            </div>
        </section>

        <!-- DYNAMIC SERVICES DISPLAY (INCLUDES home-services.php) -->
        <?php include 'home-services.php'; ?>

        <!-- ABOUT OUR SERVICES SECTION -->
        <section class="content-section" style="padding-top: 20px;">
            <div class="container">
                <div style="text-align: center; max-width: 750px; margin: 0 auto;" data-aos="fade-up" data-aos-duration="800">
                    <div class="section-badge" style="justify-content: center;">
                        <span class="fa-solid fa-circle-info"></span> Our Philosophy
                    </div>
                    <h2 class="heading-main">How We Deliver Our Services</h2>
                    <p class="text-body">
                        Every service we offer is grounded in rigorous technical standards, premium material selection, and transparent execution.
                    </p>
                </div>

                <div class="about-services-grid">
                    
                    <div class="about-service-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                        <div class="card-icon-wrap">
                            <span class="fa-solid fa-compass-drafting"></span>
                        </div>
                        <h3 class="card-heading">Tailored Planning</h3>
                        <p class="text-body" style="margin-bottom: 0;">
                            We develop customized layout configurations tailored to the unique dimensions of your space, ensuring maximum functionality and smooth traffic flow.
                        </p>
                    </div>

                    <div class="about-service-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                        <div class="card-icon-wrap">
                            <span class="fa-solid fa-box-archive"></span>
                        </div>
                        <h3 class="card-heading">Quality Materials</h3>
                        <p class="text-body" style="margin-bottom: 0;">
                            We partner with top suppliers to source moisture-resistant, termite-proof, and high-durability materials that preserve structural integrity over time.
                        </p>
                    </div>

                    <div class="about-service-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
                        <div class="card-icon-wrap">
                            <span class="fa-solid fa-clipboard-check"></span>
                        </div>
                        <h3 class="card-heading">Turnkey Execution</h3>
                        <p class="text-body" style="margin-bottom: 0;">
                            Our dedicated project managers oversee every step of installation, delivering complete turnkey completion strictly within agreed timelines.
                        </p>
                    </div>

                </div>
            </div>
        </section>

    </div> <!-- End Lining Background Wrapper -->

    <!-- FLOATING CALL TO ACTION INCLUDE -->
    <?php include 'CTA.php'; ?>

    <!-- FOOTER INCLUDE -->
    <?php include 'footer.php'; ?>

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