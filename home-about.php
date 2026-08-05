<!-- Fonts, AOS Animation & Icons Library -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --primary-gold: #96703C;
        --gold-soft: #B08D5B;
        --white: #FFFFFF;
        --cream: #FBF8F3;
        --dark-olive: #3D3B11;
        --sage: #767F5E;
        --text-gray: #5C5A52;
        --line: rgba(61, 59, 17, 0.12);
    }

    body, html { 
        overflow-x: hidden; 
        font-family: 'Poppins', sans-serif;
    }

    .home-about-section {
        position: relative;
        width: 100%;
        height: 80vh;
        overflow: hidden;
        background-color: var(--cream);
        display: flex;
        align-items: center;
        padding: 0 5%;
        box-sizing: border-box;
    }

    .home-about-section::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: radial-gradient(rgba(85, 85, 85, 0.15) 2px, transparent 2px);
        background-size: 30px 30px;
        z-index: 1;
    }

    /* Vertical brand label - desktop only, decorative structure */
    .side-label {
        display: none;
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%) rotate(-90deg);
        transform-origin: left center;
        white-space: nowrap;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: var(--text-gray);
        opacity: 0.55;
        z-index: 2;
        font-style: normal;
    }

    @media (min-width: 1200px) {
        .side-label { display: block; }
    }

    .about-wrapper {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 50px;
        height: 100%;
    }

    /* --- COLLAGE (shared structure for desktop + mobile) --- */
    .about-collage-container {
        flex: 1;
        position: relative;
        height: 62vh;
        box-sizing: border-box;
        display: block;
    }

    .collage-img-primary {
        position: absolute;
        top: 4%;
        left: 0;
        width: 70%;
        height: 74%;
        object-fit: cover;
        border: 8px solid var(--white);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.10);
        border-radius: 4px;
        z-index: 2;
        display: block;
    }

    .collage-img-secondary {
        position: absolute;
        bottom: 4%;
        right: 0;
        width: 62%;
        height: 62%;
        object-fit: cover;
        border: 8px solid var(--white);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.14);
        border-radius: 4px;
        z-index: 3;
        display: block;
    }

    /* Floating experience badge overlapping the collage */
    .experience-badge {
        position: absolute;
        left: 4%;
        bottom: 6%;
        z-index: 4;
        width: 108px;
        height: 108px;
        border-radius: 50%;
        background: var(--white);
        border: 1.5px solid var(--primary-gold);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .experience-badge .badge-number {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: 1.6rem;
        color: var(--primary-gold);
        line-height: 1;
        font-style: normal;
    }

    .experience-badge .badge-label {
        font-size: 0.6rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--dark-olive);
        line-height: 1.3;
        margin-top: 4px;
        font-style: normal;
    }

    /* --- CONTENT AREA & TYPOGRAPHY --- */
    .about-content-area {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
    }

    .about-badge {
        color: var(--primary-gold);
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-style: normal;
    }

    .about-badge::after {
        content: '';
        height: 1px;
        width: 34px;
        background: var(--primary-gold);
        display: inline-block;
    }

    .about-heading {
        position: relative;
        font-family: 'Playfair Display', serif;
        color: var(--dark-olive);
        font-size: 2.1rem;
        font-weight: 700;
        line-height: 1.22;
        margin-bottom: 14px;
        font-style: normal;
    }

    .about-heading .highlight-text {
        color: var(--primary-gold);
        font-weight: 600;
        font-style: normal;
    }

    .about-description {
        color: var(--text-gray);
        font-size: 0.92rem;
        line-height: 1.62;
        margin-bottom: 16px;
        max-width: 52ch;
        font-style: normal;
    }

    /* --- STAT STRIP --- */
    .about-stats {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 18px;
        padding-bottom: 18px;
        border-bottom: 1px solid var(--line);
    }

    .stat-item {
        display: flex;
        flex-direction: column;
    }

    .stat-item .stat-number {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: 1.4rem;
        color: var(--dark-olive);
        line-height: 1;
        font-style: normal;
    }

    .stat-item .stat-label {
        font-size: 0.68rem;
        color: var(--text-gray);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 4px;
        font-style: normal;
    }

    .stat-divider {
        width: 1px;
        height: 30px;
        background: var(--line);
        flex-shrink: 0;
    }

    /* --- ICON LIST --- */
    .about-highlights {
        list-style: none;
        padding: 0;
        margin: 0 0 22px 0;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 13px;
    }

    .about-highlights li {
        font-size: 0.88rem;
        color: var(--dark-olive);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 10px;
        font-style: normal;
    }

    .about-highlights li .icon-wrap {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: rgba(150, 112, 60, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .about-highlights li span.fa-solid {
        color: var(--primary-gold);
        font-size: 0.85rem;
    }

    /* --- ACTIONS --- */
    .about-actions {
        display: flex;
        align-items: center;
        gap: 24px;
        flex-wrap: wrap;
    }

    .btn-about-action {
        background-color: var(--primary-gold);
        color: var(--white);
        padding: 12px 28px;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: 2px solid var(--primary-gold);
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        border-radius: 2px;
        font-style: normal;
    }

    .btn-about-action:hover {
        background-color: transparent;
        color: var(--primary-gold);
    }

    .link-about-secondary {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--dark-olive);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border-bottom: 1.5px solid var(--sage);
        padding-bottom: 2px;
        transition: color 0.3s ease, border-color 0.3s ease;
        font-style: normal;
    }

    .link-about-secondary:hover {
        color: var(--sage);
        border-color: var(--primary-gold);
    }

    /* --- RESPONSIVE MOBILE ADJUSTMENTS --- */
    @media (max-width: 991px) {
        .home-about-section {
            height: auto !important;
            padding: 70px 6% 60px;
            overflow: hidden !important; 
        }

        .about-wrapper {
            flex-direction: column;
            gap: 34px;
            display: block; 
        }

        /* Explicit height and block display fixes the collapsing container issue */
        .about-collage-container {
            display: block;
            width: 100%;
            max-width: 420px;
            height: 380px; 
            margin: 0 auto 40px auto;
        }

        .collage-img-primary {
            width: 74%;
            height: 78%;
            top: 0;
            left: 0;
            border-width: 5px;
        }

        .collage-img-secondary {
            width: 62%;
            height: 62%;
            bottom: 0;
            right: 0;
            border-width: 5px;
        }

        .experience-badge {
            width: 84px;
            height: 84px;
            left: 2%;
            bottom: 2%;
        }

        .experience-badge .badge-number { font-size: 1.2rem; }
        .experience-badge .badge-label { font-size: 0.52rem; }

        .about-content-area { 
            text-align: left; 
            display: block;
        }

        .about-heading { font-size: 1.65rem; margin-bottom: 10px; }

        .about-description { font-size: 0.86rem; margin-bottom: 16px; max-width: none; }

        .about-stats { gap: 14px; margin-bottom: 16px; padding-bottom: 16px; }
        .stat-item .stat-number { font-size: 1.2rem; }
        .stat-item .stat-label { font-size: 0.6rem; }

        .about-highlights { margin-bottom: 20px; gap: 11px; }
        .about-highlights li { font-size: 0.85rem; }

        .about-actions { gap: 18px; }
        .btn-about-action { padding: 10px 22px; font-size: 0.8rem; }
        .link-about-secondary { font-size: 0.8rem; }
    }

    @media (max-width: 576px) {
        .about-collage-container { max-width: 340px; height: 320px; }
        .experience-badge { width: 72px; height: 72px; }
        .experience-badge .badge-number { font-size: 1rem; }
        .experience-badge .badge-label { font-size: 0.48rem; }
        .about-stats { flex-wrap: wrap; row-gap: 12px; }
        .about-highlights { grid-template-columns: 1fr; }
        .about-actions { flex-direction: column; align-items: flex-start; gap: 14px; }
    }
</style>

<section class="home-about-section" id="about">

    <div class="side-label">LX Interior &mdash; Dhanbad</div>

    <div class="about-wrapper">

        <!-- Collage Album -->
        <div class="about-collage-container" data-aos="fade-up" data-aos-duration="1000">
            <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=800" alt="LX Interior Room Setup" class="collage-img-primary">
            <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&q=80&w=800" alt="LX Interior Decor Details" class="collage-img-secondary">
            <div class="experience-badge">
                <span class="badge-number">12+</span>
                <span class="badge-label">Years of<br>Excellence</span>
            </div>
        </div>

        <!-- Content Area -->
        <div class="about-content-area" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">

            <div class="about-badge">
                <span class="fa-solid fa-gem"></span> About LX Interior
            </div>

            <h2 class="about-heading">Transforming Spaces With <span class="highlight-text">Unmatched</span> Expertise</h2>

            <p class="about-description">
                Welcome to LX Interior, where we build environments that reflect your vision and functional needs. Recognized as the best interior service in Dhanbad, our dedicated team manages every phase of structural planning and spatial execution. If you are searching for the best interior service near me, we provide optimized, high-performance architectural solutions tailored strictly for modern living and corporate spaces.
            </p>

            <div class="about-stats">
                <div class="stat-item">
                    <span class="stat-number">250+</span>
                    <span class="stat-label">Projects Done</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-number">12+</span>
                    <span class="stat-label">Years Experience</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-number">98%</span>
                    <span class="stat-label">Client Satisfaction</span>
                </div>
            </div>

            <ul class="about-highlights">
                <li><span class="icon-wrap"><span class="fa-solid fa-pen-ruler"></span></span> Custom Floor Plans</li>
                <li><span class="icon-wrap"><span class="fa-solid fa-couch"></span></span> Premium Furniture</li>
                <li><span class="icon-wrap"><span class="fa-solid fa-swatchbook"></span></span> Material Selection</li>
                <li><span class="icon-wrap"><span class="fa-solid fa-lightbulb"></span></span> Smart Lighting</li>
            </ul>

            

        </div>
    </div>
</section>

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