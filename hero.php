<?php
// Connect to Database
require_once 'config/db.php';

// Fetch Active Hero Banners
$activeBanners = [];
if (isset($conn)) {
    if ($conn instanceof PDO) {
        $stmt = $conn->query("SELECT * FROM hero_banners WHERE status = 'active' ORDER BY id DESC");
        $activeBanners = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $res = mysqli_query($conn, "SELECT * FROM hero_banners WHERE status = 'active' ORDER BY id DESC");
        while ($row = mysqli_fetch_assoc($res)) {
            $activeBanners[] = $row;
        }
    }
}
?>

<!-- AOS Animation Library -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

<style>
    :root {
        --hero-gold: #96703C;
        --hero-dark: #3D3B11;
        --hero-white: #FFFFFF;
    }

    /* --- STRICT OVERFLOW LOCK & SIZING --- */
    .hero-slider-section, 
    .hero-slider-section * {
        box-sizing: border-box;
    }

    /* --- HERO CONTAINER FIXED AT 80VH --- */
    .hero-slider-section {
        position: relative;
        width: 100%;
        height: 80vh !important;
        max-height: 80vh !important;
        overflow: hidden !important;
        background-color: var(--hero-dark);
    }

    /* Slides Wrapper */
    .hero-slide {
        position: absolute;
        top: 0; left: 0;
        width: 100%; 
        height: 100%;
        opacity: 0;
        visibility: hidden;
        transition: opacity 1.2s ease-in-out;
        display: flex;
        align-items: center;
        overflow: hidden;
    }

    .hero-slide.active-slide {
        opacity: 1;
        visibility: visible;
    }

    /* Background Image Zoom Animation */
    .hero-bg-img {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        object-fit: cover;
        z-index: 1;
        transform: scale(1.08);
        transition: transform 1.5s ease-in-out;
    }

    .hero-slide.active-slide .hero-bg-img {
        transform: scale(1);
    }

    .hero-overlay {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, rgba(30, 29, 10, 0.88) 0%, rgba(30, 29, 10, 0.6) 65%, rgba(0, 0, 0, 0.3) 100%);
        z-index: 2;
    }

    /* Hero Content Box */
    .hero-content-container {
        position: relative;
        z-index: 3;
        width: 90%;
        max-width: 1200px;
        margin: 0 auto;
        color: var(--hero-white);
        padding: 0;
    }

    .hero-text-content {
        max-width: 750px;
    }

    /* Heading Typography */
    .hero-heading {
        font-family: 'Playfair Display', serif;
        font-size: clamp(1.8rem, 3.8vw, 3.2rem);
        font-weight: 700;
        line-height: 1.2;
        color: var(--hero-white);
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 1px;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    /* Subheading Typography */
    .hero-subheading {
        font-family: 'Poppins', sans-serif;
        font-size: clamp(0.85rem, 1.4vw, 1.05rem);
        font-weight: 300;
        line-height: 1.5;
        color: #E0DDDA;
        margin-bottom: 25px;
        border-left: 3px solid var(--hero-gold);
        padding-left: 15px;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    /* Buttons Group */
    .hero-btn-group {
        display: flex;
        gap: 15px;
        align-items: center;
        flex-wrap: wrap;
    }

    .btn-hero-primary {
        background-color: var(--hero-gold);
        color: var(--hero-white) !important;
        padding: 12px 26px;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: 2px solid var(--hero-gold);
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
    }

    .btn-hero-primary:hover {
        background-color: transparent;
        color: var(--hero-gold) !important;
    }

    .btn-hero-secondary {
        background-color: transparent;
        color: var(--hero-white) !important;
        padding: 12px 26px;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: 2px solid var(--hero-white);
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
    }

    .btn-hero-secondary:hover {
        background-color: var(--hero-white);
        color: var(--hero-dark) !important;
    }

    /* Slide Navigation Dots */
    .hero-nav-dots {
        position: absolute;
        bottom: 20px;
        right: 5%;
        z-index: 10;
        display: flex;
        gap: 10px;
    }

    .hero-dot {
        width: 12px;
        height: 12px;
        border: 2px solid var(--hero-gold);
        background: transparent;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .hero-dot.active-dot {
        background: var(--hero-gold);
        width: 32px;
    }

    /* --- RESPONSIVE MOBILE FIXES FOR STRICT 80VH HEIGHT --- */
    @media (max-width: 991px) {
        .hero-slider-section {
            height: 80vh !important;
            max-height: 80vh !important;
            min-height: auto !important;
        }

        .hero-overlay {
            background: linear-gradient(180deg, rgba(30, 29, 10, 0.85) 0%, rgba(30, 29, 10, 0.75) 100%);
        }
    }

    @media (max-width: 576px) {
        .hero-slider-section {
            height: 80vh !important;
            max-height: 80vh !important;
        }

        .hero-heading {
            font-size: clamp(1.35rem, 5vw, 1.75rem);
            line-height: 1.25;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
        }

        .hero-subheading {
            font-size: 0.82rem;
            line-height: 1.45;
            margin-bottom: 18px;
            padding-left: 10px;
        }

        .hero-btn-group {
            flex-direction: column;
            width: 100%;
            gap: 10px;
        }

        .btn-hero-primary, .btn-hero-secondary {
            width: 100%;
            justify-content: center;
            padding: 10px 16px;
            font-size: 0.8rem;
        }

        .hero-nav-dots {
            bottom: 12px;
            right: 50%;
            transform: translateX(50%);
        }
    }
</style>

<!-- HERO SECTION HTML -->
<section class="hero-slider-section" id="hero-banner-carousel">

    <?php if (!empty($activeBanners)): ?>
        <?php foreach ($activeBanners as $index => $banner): ?>
            <div class="hero-slide <?= $index === 0 ? 'active-slide' : ''; ?>" id="hero-banner-item-<?= $banner['id']; ?>" data-index="<?= $index; ?>">
                
                <!-- Background Image -->
                <img src="uploads/hero-banner/<?= htmlspecialchars($banner['image']); ?>" class="hero-bg-img" alt="LX Interior Design">
                <div class="hero-overlay"></div>

                <!-- Content Area -->
                <div class="hero-content-container">
                    <div class="hero-text-content">
                        
                        <?php if (!empty($banner['heading'])): ?>
                            <h1 class="hero-heading" data-aos="fade-up" data-aos-duration="1000">
                                <?= htmlspecialchars($banner['heading']); ?>
                            </h1>
                        <?php endif; ?>

                        <?php if (!empty($banner['sub_heading'])): ?>
                            <p class="hero-subheading" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
                                <?= htmlspecialchars($banner['sub_heading']); ?>
                            </p>
                        <?php endif; ?>

                        <!-- 2 Buttons -->
                        <div class="hero-btn-group" data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000">
                            <a href="#portfolio" class="btn-hero-primary">
                                Explore Portfolio <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                            <a href="#contact" class="btn-hero-secondary">
                                Get In Touch <i class="fa-regular fa-paper-plane"></i>
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        <?php endforeach; ?>

        <!-- Slide Indicators -->
        <div class="hero-nav-dots">
            <?php foreach ($activeBanners as $index => $banner): ?>
                <button class="hero-dot <?= $index === 0 ? 'active-dot' : ''; ?>" onclick="goToSlide(<?= $index; ?>)"></button>
            <?php endforeach; ?>
        </div>

    <?php else: ?>
        <!-- Default Fallback Banner -->
        <div class="hero-slide active-slide">
            <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=1920" class="hero-bg-img" alt="LX Interior">
            <div class="hero-overlay"></div>
            <div class="hero-content-container">
                <div class="hero-text-content">
                    <h1 class="hero-heading">Crafting Architectural Interior Excellence</h1>
                    <p class="hero-subheading">Transforming residential and luxury commercial spaces into timeless visual masterpieces.</p>
                    <div class="hero-btn-group">
                        <a href="#portfolio" class="btn-hero-primary">Explore Portfolio <i class="fa-solid fa-arrow-right-long"></i></a>
                        <a href="#contact" class="btn-hero-secondary">Enquire Now <i class="fa-regular fa-paper-plane"></i></a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

</section>

<!-- AUTOMATED CAROUSEL & AOS INITIALIZATION -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Initialize AOS animations
        AOS.init({
            once: false,
            mirror: true
        });

        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.hero-dot');
        let currentSlide = 0;
        const slideInterval = 5500; // Auto-slide time interval (5.5s)
        let autoSlideTimer;

        window.goToSlide = function(index) {
            slides[currentSlide].classList.remove('active-slide');
            if (dots.length) dots[currentSlide].classList.remove('active-dot');

            currentSlide = index;

            slides[currentSlide].classList.add('active-slide');
            if (dots.length) dots[currentSlide].classList.add('active-dot');

            // Refresh AOS animations on active slide elements
            AOS.refresh();

            // Reset Timer
            resetTimer();
        };

        function nextSlide() {
            if (!slides.length) return;
            let nextIndex = (currentSlide + 1) % slides.length;
            goToSlide(nextIndex);
        }

        function resetTimer() {
            clearInterval(autoSlideTimer);
            autoSlideTimer = setInterval(nextSlide, slideInterval);
        }

        // Start Auto Slider
        if (slides.length > 1) {
            autoSlideTimer = setInterval(nextSlide, slideInterval);
        }
    });
</script>