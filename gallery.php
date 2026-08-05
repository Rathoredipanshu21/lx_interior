<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Gallery | LX Interior</title>
    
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
        .gallery-banner {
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
            background-image: url('https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&q=80&w=1920');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* Dark Overlay for Hero Image */
        .gallery-banner::before {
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

        /* --- TYPOGRAPHY & HEADERS --- */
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

        /* --- GALLERY SECTION --- */
        .gallery-section {
            padding: 80px 5%;
            width: 100%;
            position: relative;
            z-index: 2;
        }

        .container {
            max-width: 1300px;
            margin: 0 auto;
        }

        .gallery-header {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 50px auto;
        }

        /* --- MASONRY/GRID STYLING --- */
        .image-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }

        .gallery-item {
            position: relative;
            height: 350px;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            background: var(--white);
            border: 6px solid var(--white);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.6s ease;
        }

        .gallery-item::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(61, 59, 17, 0.2); /* Soft Olive Tint */
            opacity: 0;
            transition: opacity 0.4s ease;
            pointer-events: none;
        }

        .gallery-item:hover img {
            transform: scale(1.08);
        }

        .gallery-item:hover::after {
            opacity: 1;
        }

        .zoom-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.5);
            color: var(--white);
            font-size: 2rem;
            opacity: 0;
            transition: transform 0.4s ease, opacity 0.4s ease;
            z-index: 2;
            pointer-events: none;
        }

        .gallery-item:hover .zoom-icon {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1);
        }

        /* --- RESPONSIVE ADJUSTMENTS --- */
        @media (max-width: 991px) {
            .banner-title {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 576px) {
            .gallery-banner {
                height: 40vh;
                min-height: 300px;
            }
            .banner-title {
                font-size: 2rem;
            }
            .gallery-section {
                padding: 60px 5%;
            }
            .heading-main {
                font-size: 1.8rem;
            }
            .image-grid {
                grid-template-columns: 1fr;
            }
            .gallery-item {
                height: 280px;
            }
        }
    </style>
</head>
<body>

    <!-- NAVBAR INCLUDE -->
    <?php include 'navbar.php'; ?>

    <!-- HERO BANNER SECTION (50vh) -->
    <section class="gallery-banner">
        <div data-aos="fade-up" data-aos-duration="1000" style="display: flex; flex-direction: column; align-items: center; padding: 0 20px;">
            <div class="banner-breadcrumb">
                <span class="highlight">HOME</span> 
                <span class="fa-solid fa-chevron-right"></span> 
                <span>GALLERY</span>
            </div>
            
            <h1 class="banner-title">Our Portfolio</h1>
            
            <p class="banner-subtitle">Browse through our meticulously curated collection of completed interior design and architectural execution projects.</p>
            
            <div class="banner-accent"></div>
        </div>
    </section>

    <!-- GALLERY CONTAINER WITH LINING BACKGROUND -->
    <div class="lining-bg">

        <section class="gallery-section">
            <div class="container">
                
                <div class="gallery-header" data-aos="fade-up" data-aos-duration="800">
                    <div class="section-badge" style="justify-content: center;">
                        <span class="fa-solid fa-camera"></span> Visual Excellence
                    </div>
                    <h2 class="heading-main">Explore Our Recent Work</h2>
                </div>

                <div class="image-grid">
                    <!-- Image 1 -->
                    <div class="gallery-item" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
                        <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=800" alt="Modern Living Room">
                        <span class="fa-solid fa-magnifying-glass zoom-icon"></span>
                    </div>

                    <!-- Image 2 -->
                    <div class="gallery-item" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="150">
                        <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&q=80&w=800" alt="Office Setup">
                        <span class="fa-solid fa-magnifying-glass zoom-icon"></span>
                    </div>

                    <!-- Image 3 -->
                    <div class="gallery-item" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                        <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&q=80&w=800" alt="Minimalist Bedroom">
                        <span class="fa-solid fa-magnifying-glass zoom-icon"></span>
                    </div>

                    <!-- Image 4 -->
                    <div class="gallery-item" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="250">
                        <img src="https://images.unsplash.com/photo-1593696140826-c58b021acf8b?auto=format&fit=crop&q=80&w=800" alt="Luxury Lounge">
                        <span class="fa-solid fa-magnifying-glass zoom-icon"></span>
                    </div>

                    <!-- Image 5 -->
                    <div class="gallery-item" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
                        <img src="https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?auto=format&fit=crop&q=80&w=800" alt="Contemporary Kitchen">
                        <span class="fa-solid fa-magnifying-glass zoom-icon"></span>
                    </div>

                    <!-- Image 6 -->
                    <div class="gallery-item" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
                        <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&q=80&w=800" alt="Corporate Conference Room">
                        <span class="fa-solid fa-magnifying-glass zoom-icon"></span>
                    </div>

                   

                    <!-- Image 8 -->
                    <div class="gallery-item" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&q=80&w=800" alt="Elegant Hallway">
                        <span class="fa-solid fa-magnifying-glass zoom-icon"></span>
                    </div>

                    <!-- Image 9 -->
                    <div class="gallery-item" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="250">
                        <img src="https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&q=80&w=800" alt="Cozy Library Nook">
                        <span class="fa-solid fa-magnifying-glass zoom-icon"></span>
                    </div>

                    <!-- Image 10 -->
                    <div class="gallery-item" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
                        <img src="https://images.unsplash.com/photo-1600210491369-e753d80a41f3?auto=format&fit=crop&q=80&w=800" alt="Master Bathroom Design">
                        <span class="fa-solid fa-magnifying-glass zoom-icon"></span>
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