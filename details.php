<!-- Fonts, AOS Animation & Icons Library -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --primary-gold: #96703C;
        --gold-soft: #B08D5B;
        --white: #FFFFFF;
        --cream: #FBF8F3;
        --dark-olive: #3D3B11;
        --deep-olive: #211F0A;
        --sage: #767F5E;
        --text-gray: #5C5A52;
        --line: rgba(61, 59, 17, 0.12);
    }

    .details-page, .details-page * {
        box-sizing: border-box;
    }

    .details-page {
        overflow-x: hidden;
        font-family: 'Poppins', sans-serif;
        background-color: var(--white);
    }

    .details-page img { max-width: 100%; }

    /* --- Shared dotted "lining box" texture used across the page --- */
    .dots-light, .dots-dark {
        position: relative;
    }

    .dots-light::before, .dots-dark::before {
        content: '';
        position: absolute;
        inset: 0;
        background-size: 30px 30px;
        z-index: 0;
        pointer-events: none;
    }

    .dots-light::before {
        background-image: radial-gradient(rgba(85, 85, 85, 0.14) 2px, transparent 2px);
    }

    .dots-dark::before {
        background-image: radial-gradient(rgba(255, 255, 255, 0.08) 2px, transparent 2px);
    }

    .details-container {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 5%;
    }

    /* --- Section eyebrow / heading kit, reused across sections --- */
    .section-eyebrow {
        font-family: 'Poppins', sans-serif;
        color: var(--primary-gold);
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-eyebrow::after {
        content: '';
        height: 1px;
        width: 34px;
        background: var(--primary-gold);
        display: inline-block;
    }

    .section-heading {
        font-family: 'Playfair Display', serif;
        color: var(--dark-olive);
        font-size: 2.1rem;
        font-weight: 700;
        line-height: 1.24;
        margin-bottom: 14px;
    }

    .section-heading em {
        font-style: italic;
        color: var(--primary-gold);
        font-weight: 600;
    }

    .section-sub {
        font-family: 'Poppins', sans-serif;
        color: var(--text-gray);
        font-size: 0.95rem;
        line-height: 1.65;
        max-width: 62ch;
    }

    .section-heading-center {
        text-align: center;
        margin: 0 auto 16px auto;
    }

    .section-sub-center {
        text-align: center;
        margin: 0 auto;
    }

    /* ============================================================
       1. PAGE HERO
    ============================================================ */
    .details-hero {
        position: relative;
        width: 100%;
        min-height: 55vh;
        display: flex;
        align-items: flex-end;
        background: linear-gradient(rgba(30, 29, 10, 0.72), rgba(20, 19, 6, 0.88)),
                    url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&q=80&w=1600') center/cover no-repeat;
        padding: 140px 5% 60px;
    }

    .hero-breadcrumb {
        font-family: 'Poppins', sans-serif;
        font-size: 0.85rem;
        font-weight: 500;
        letter-spacing: 1px;
        color: rgba(255, 255, 255, 0.85);
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
        text-transform: uppercase;
    }

    .hero-breadcrumb span { color: var(--gold-soft); }

    .details-hero h1 {
        font-family: 'Playfair Display', serif;
        color: var(--white);
        font-size: 2.6rem;
        font-weight: 700;
        line-height: 1.2;
        max-width: 700px;
        margin-bottom: 14px;
    }

    .hero-sub {
        font-family: 'Poppins', sans-serif;
        color: rgba(255, 255, 255, 0.82);
        font-size: 0.98rem;
        max-width: 520px;
        line-height: 1.6;
    }

    /* ============================================================
       2. OUR STORY — Collage Variant A (overlapping album)
    ============================================================ */
    .details-story {
        background-color: var(--cream);
        padding: 90px 0;
    }

    .story-grid {
        display: flex;
        align-items: center;
        gap: 60px;
    }

    .story-collage {
        flex: 1;
        position: relative;
        height: 480px;
    }

    .story-img-a {
        position: absolute;
        top: 2%;
        left: 0;
        width: 68%;
        height: 72%;
        object-fit: cover;
        border: 8px solid var(--white);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.10);
        border-radius: 4px;
        z-index: 2;
    }

    .story-img-b {
        position: absolute;
        bottom: 2%;
        right: 0;
        width: 58%;
        height: 58%;
        object-fit: cover;
        border: 8px solid var(--white);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.14);
        border-radius: 4px;
        z-index: 3;
    }

    .story-badge {
        position: absolute;
        left: 2%;
        bottom: 4%;
        z-index: 4;
        width: 104px;
        height: 104px;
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

    .story-badge .badge-num {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: 1.5rem;
        color: var(--primary-gold);
        line-height: 1;
    }

    .story-badge .badge-txt {
        font-size: 0.58rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--dark-olive);
        margin-top: 4px;
        line-height: 1.3;
    }

    .story-content { flex: 1; }

    .story-list {
        list-style: none;
        padding: 0;
        margin: 20px 0 0 0;
    }

    .story-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 0.9rem;
        color: var(--dark-olive);
        font-weight: 500;
        margin-bottom: 14px;
    }

    .story-list li i {
        color: var(--primary-gold);
        margin-top: 3px;
    }

    /* ============================================================
       3. WHY INTERIOR DESIGN MATTERS
    ============================================================ */
    .details-why {
        background-color: var(--white);
        padding: 90px 0;
    }

    .why-grid {
        margin-top: 46px;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 26px;
    }

    .why-card {
        background: var(--cream);
        border: 1px solid var(--line);
        border-radius: 6px;
        padding: 32px 24px;
        text-align: left;
        transition: transform 0.35s ease, box-shadow 0.35s ease;
    }

    .why-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 30px rgba(61, 59, 17, 0.08);
    }

    .why-icon {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        background: rgba(150, 112, 60, 0.12);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 18px;
    }

    .why-icon i { color: var(--primary-gold); font-size: 1.3rem; }

    .why-card h3 {
        font-family: 'Playfair Display', serif;
        font-size: 1.15rem;
        color: var(--dark-olive);
        font-weight: 700;
        margin-bottom: 10px;
    }

    .why-card p {
        font-size: 0.86rem;
        color: var(--text-gray);
        line-height: 1.6;
    }

    /* ============================================================
       4. WHY CHOOSE US — Collage Variant C (framed + floating stat)
    ============================================================ */
    .details-choose {
        background-color: var(--cream);
        padding: 90px 0;
    }

    .choose-grid {
        display: flex;
        align-items: center;
        gap: 60px;
    }

    .choose-visual {
        flex: 1;
        position: relative;
        height: 460px;
    }

    .choose-img-main {
        position: absolute;
        top: 0;
        right: 0;
        width: 82%;
        height: 88%;
        object-fit: cover;
        border-radius: 4px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        z-index: 2;
    }

    .choose-img-accent {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 46%;
        height: 42%;
        object-fit: cover;
        border: 6px solid var(--cream);
        outline: 2px solid var(--primary-gold);
        outline-offset: -2px;
        border-radius: 4px;
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        z-index: 3;
    }

    .choose-stat-card {
        position: absolute;
        top: 8%;
        left: -6%;
        z-index: 4;
        background: var(--white);
        border-left: 4px solid var(--primary-gold);
        padding: 16px 20px;
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
        border-radius: 4px;
        max-width: 190px;
    }

    .choose-stat-card .stat-num {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: 1.6rem;
        color: var(--dark-olive);
        line-height: 1;
    }

    .choose-stat-card .stat-txt {
        font-size: 0.72rem;
        color: var(--text-gray);
        margin-top: 4px;
    }

    .choose-content { flex: 1; }

    .choose-checklist {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
        margin-top: 24px;
    }

    .choose-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .choose-item .check-wrap {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: var(--dark-olive);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .choose-item .check-wrap i { color: var(--white); font-size: 0.7rem; }

    .choose-item h4 {
        font-family: 'Poppins', sans-serif;
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--dark-olive);
        margin-bottom: 3px;
    }

    .choose-item p {
        font-size: 0.8rem;
        color: var(--text-gray);
        line-height: 1.5;
    }

    /* ============================================================
       5. HOW WE WORK — Process Timeline
    ============================================================ */
    .details-process {
        background-color: var(--white);
        padding: 90px 0;
    }

    .process-track {
        position: relative;
        margin-top: 56px;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
    }

    .process-track::before {
        content: '';
        position: absolute;
        top: 28px;
        left: 6%;
        right: 6%;
        height: 1px;
        background: var(--line);
        z-index: 0;
    }

    .process-step {
        position: relative;
        z-index: 1;
        text-align: center;
    }

    .process-num {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: var(--white);
        border: 1.5px solid var(--primary-gold);
        color: var(--primary-gold);
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px auto;
    }

    .process-step h3 {
        font-family: 'Playfair Display', serif;
        font-size: 1.05rem;
        color: var(--dark-olive);
        font-weight: 700;
        margin-bottom: 8px;
    }

    .process-step p {
        font-size: 0.83rem;
        color: var(--text-gray);
        line-height: 1.6;
        padding: 0 6px;
    }

    /* ============================================================
       6. CRAFTSMANSHIP — Collage Variant B (mosaic grid)
    ============================================================ */
    .details-craft {
        background-color: var(--cream);
        padding: 90px 0;
    }

    .craft-mosaic {
        margin-top: 40px;
        display: grid;
        grid-template-columns: 1.1fr 1fr;
        grid-template-rows: 230px 230px;
        gap: 16px;
    }

    .craft-mosaic img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 4px;
        box-shadow: 0 12px 26px rgba(0, 0, 0, 0.1);
    }

    .craft-item-1 { grid-row: 1 / 3; grid-column: 1 / 2; }
    .craft-item-2 { grid-row: 1 / 2; grid-column: 2 / 3; }
    .craft-item-3 {
        grid-row: 2 / 3;
        grid-column: 2 / 3;
        position: relative;
    }

    .craft-quote {
        position: absolute;
        inset: 0;
        background: rgba(33, 31, 10, 0.55);
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 16px;
    }

    .craft-quote p {
        font-family: 'Playfair Display', serif;
        font-style: italic;
        color: var(--white);
        font-size: 0.95rem;
        line-height: 1.4;
    }

    /* ============================================================
       7. IMPACT STATS BAND
    ============================================================ */
    .details-stats {
        background-color: var(--deep-olive);
        padding: 64px 0;
    }

    .stats-band-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
        text-align: center;
    }

    .stats-band-grid .band-item .band-num {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: 2.3rem;
        color: var(--gold-soft);
        line-height: 1;
    }

    .stats-band-grid .band-item .band-label {
        font-size: 0.8rem;
        color: rgba(255, 255, 255, 0.75);
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin-top: 8px;
    }

    /* ============================================================
       8. TESTIMONIALS
    ============================================================ */
    .details-testimonials {
        background-color: var(--white);
        padding: 90px 0;
    }

    .testimonial-grid {
        margin-top: 46px;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 26px;
    }

    .testimonial-card {
        background: var(--cream);
        border-radius: 6px;
        padding: 34px 28px;
        position: relative;
    }

    .testimonial-card i.fa-quote-left {
        color: var(--primary-gold);
        font-size: 1.4rem;
        opacity: 0.5;
        margin-bottom: 14px;
        display: block;
    }

    .testimonial-stars { color: var(--primary-gold); font-size: 0.8rem; margin-bottom: 12px; }

    .testimonial-card p.t-text {
        font-size: 0.87rem;
        color: var(--text-gray);
        line-height: 1.65;
        margin-bottom: 22px;
    }

    .t-author {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .t-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: var(--dark-olive);
        color: var(--white);
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: 0.95rem;
        flex-shrink: 0;
    }

    .t-author h5 {
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--dark-olive);
    }

    .t-author span {
        font-size: 0.74rem;
        color: var(--text-gray);
    }

    /* ============================================================
       9. CTA BANNER
    ============================================================ */
    .details-cta {
        background-color: var(--primary-gold);
        padding: 70px 0;
        text-align: center;
    }

    .details-cta h2 {
        font-family: 'Playfair Display', serif;
        color: var(--white);
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .details-cta p {
        color: rgba(255, 255, 255, 0.88);
        font-size: 0.95rem;
        max-width: 480px;
        margin: 0 auto 26px auto;
        line-height: 1.6;
    }

    .btn-cta-outline {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background-color: var(--white);
        color: var(--primary-gold);
        padding: 14px 32px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: 2px solid var(--white);
        border-radius: 2px;
        transition: all 0.3s ease;
    }

    .btn-cta-outline:hover {
        background-color: transparent;
        color: var(--white);
    }

    /* ============================================================
       RESPONSIVE
    ============================================================ */
    @media (max-width: 991px) {
        .details-hero { min-height: 42vh; padding: 120px 6% 50px; }
        .details-hero h1 { font-size: 2rem; }

        .details-story, .details-why, .details-choose,
        .details-process, .details-craft, .details-testimonials { padding: 64px 0; }

        .details-container { padding: 0 6%; }

        .story-grid, .choose-grid { flex-direction: column; gap: 40px; }
        .story-collage, .choose-visual { width: 100%; max-width: 460px; height: 380px; }

        .why-grid { grid-template-columns: 1fr 1fr; }

        .choose-checklist { grid-template-columns: 1fr; }

        .process-track { grid-template-columns: 1fr; gap: 34px; }
        .process-track::before { display: none; }

        .craft-mosaic { grid-template-rows: 200px 200px; }

        .stats-band-grid { grid-template-columns: 1fr 1fr; row-gap: 30px; }

        .testimonial-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 640px) {
        .details-hero h1 { font-size: 1.7rem; }
        .section-heading { font-size: 1.65rem; }

        .story-collage, .choose-visual { height: 320px; max-width: 340px; }
        .choose-stat-card { left: 0; top: -6%; max-width: 160px; padding: 12px 16px; }

        .why-grid { grid-template-columns: 1fr; }

        .craft-mosaic {
            grid-template-columns: 1fr;
            grid-template-rows: 180px 180px 180px;
        }
        .craft-item-1 { grid-row: auto; grid-column: auto; }
        .craft-item-3 { grid-row: auto; grid-column: auto; }
    }
</style>

<div class="details-page">

    <!-- ============================================================
         1. PAGE HERO
    ============================================================ -->
    <section class="details-hero dots-light">
        <div class="details-container">
            
            <h1 data-aos="fade-up" data-aos-delay="100">Designing Spaces That Feel Like You</h1>
            <p class="hero-sub" data-aos="fade-up" data-aos-delay="200">
                From first sketch to final handover, LX Interior brings architectural precision and warm craftsmanship to every room we touch.
            </p>
        </div>
    </section>

   

    <!-- ============================================================
         3. WHY INTERIOR DESIGN MATTERS
    ============================================================ -->
    <section class="details-why dots-light">
        <div class="details-container">
            <div class="section-heading-center" style="max-width:640px;" data-aos="fade-up">
                <div class="section-eyebrow" style="justify-content:center;"><i class="fa-solid fa-lightbulb"></i> The Value Of Good Design</div>
                <h2 class="section-heading">Why Interior Design <em>Matters</em></h2>
            </div>
            <p class="section-sub section-sub-center" style="max-width:600px;" data-aos="fade-up" data-aos-delay="100">
                A thoughtfully designed space does more than look good — it shapes daily comfort, efficiency, and how people feel the moment they walk in.
            </p>

            <div class="why-grid">
                <div class="why-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="why-icon"><i class="fa-solid fa-house-chimney-window"></i></div>
                    <h3>Function Meets Beauty</h3>
                    <p>Every layout is planned around how you actually use the space, not just how it photographs.</p>
                </div>
                <div class="why-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="why-icon"><i class="fa-solid fa-fingerprint"></i></div>
                    <h3>Reflects Your Identity</h3>
                    <p>Materials, colour and form are chosen to express your taste, not a generic showroom look.</p>
                </div>
                <div class="why-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="why-icon"><i class="fa-solid fa-chart-line"></i></div>
                    <h3>Adds Real Value</h3>
                    <p>Well-executed interiors improve resale value and long-term durability of a property.</p>
                </div>
                <div class="why-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="why-icon"><i class="fa-solid fa-mug-hot"></i></div>
                    <h3>Enhances Daily Life</h3>
                    <p>Smart storage, lighting and flow quietly make everyday routines easier and calmer.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         4. WHY CHOOSE US
    ============================================================ -->
    <section class="details-choose dots-light">
        <div class="details-container">
            <div class="choose-grid">

                <div class="choose-visual" data-aos="fade-right" data-aos-duration="1000">
                    <img src="https://images.unsplash.com/photo-1615874959474-d609969a20ed?auto=format&fit=crop&q=80&w=900" alt="LX Interior premium finish" class="choose-img-main">
                    <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&q=80&w=600" alt="LX Interior material detail" class="choose-img-accent">
                    <div class="choose-stat-card">
                        <div class="stat-num">98%</div>
                        <div class="stat-txt">Clients who refer us to others</div>
                    </div>
                </div>

                <div class="choose-content" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="150">
                    <div class="section-eyebrow"><i class="fa-solid fa-award"></i> Why Choose Us</div>
                    <h2 class="section-heading">Built On <em>Trust</em>, Delivered On Time</h2>
                    <p class="section-sub">
                        We manage design and execution under one roof, so nothing gets lost between the drawing board and the final finish.
                    </p>

                    <div class="choose-checklist">
                        <div class="choose-item" data-aos="fade-up" data-aos-delay="100">
                            <div class="check-wrap"><i class="fa-solid fa-check"></i></div>
                            <div><h4>Dedicated Design Team</h4><p>One point of contact from concept to completion.</p></div>
                        </div>
                        <div class="choose-item" data-aos="fade-up" data-aos-delay="150">
                            <div class="check-wrap"><i class="fa-solid fa-check"></i></div>
                            <div><h4>Transparent Pricing</h4><p>Itemised quotes, no hidden costs at handover.</p></div>
                        </div>
                        <div class="choose-item" data-aos="fade-up" data-aos-delay="200">
                            <div class="check-wrap"><i class="fa-solid fa-check"></i></div>
                            <div><h4>On-Time Delivery</h4><p>Project timelines tracked and shared weekly.</p></div>
                        </div>
                        <div class="choose-item" data-aos="fade-up" data-aos-delay="250">
                            <div class="check-wrap"><i class="fa-solid fa-check"></i></div>
                            <div><h4>Premium Material Sourcing</h4><p>Vetted vendors for furniture, stone & lighting.</p></div>
                        </div>
                        <div class="choose-item" data-aos="fade-up" data-aos-delay="300">
                            <div class="check-wrap"><i class="fa-solid fa-check"></i></div>
                            <div><h4>Full Project Management</h4><p>Civil, electrical & carpentry coordinated for you.</p></div>
                        </div>
                        <div class="choose-item" data-aos="fade-up" data-aos-delay="350">
                            <div class="check-wrap"><i class="fa-solid fa-check"></i></div>
                            <div><h4>Post-Installation Support</h4><p>We stay reachable long after handover day.</p></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ============================================================
         5. HOW WE WORK
    ============================================================ -->
    <section class="details-process dots-light">
        <div class="details-container">
            <div class="section-heading-center" style="max-width:640px;" data-aos="fade-up">
                <div class="section-eyebrow" style="justify-content:center;"><i class="fa-solid fa-diagram-project"></i> Our Process</div>
                <h2 class="section-heading">How We <em>Work</em></h2>
            </div>
            <p class="section-sub section-sub-center" style="max-width:560px;" data-aos="fade-up" data-aos-delay="100">
                A clear four-step process keeps every project on track, from your first phone call to the final walkthrough.
            </p>

            <div class="process-track">
                <div class="process-step" data-aos="zoom-in" data-aos-delay="100">
                    <div class="process-num">01</div>
                    <h3>Consultation</h3>
                    <p>We visit your space, understand your needs, budget and timeline.</p>
                </div>
                <div class="process-step" data-aos="zoom-in" data-aos-delay="200">
                    <div class="process-num">02</div>
                    <h3>Concept & Design</h3>
                    <p>Mood boards, 3D layouts and material palettes for your approval.</p>
                </div>
                <div class="process-step" data-aos="zoom-in" data-aos-delay="300">
                    <div class="process-num">03</div>
                    <h3>Execution</h3>
                    <p>Civil, carpentry and finishing work managed with weekly updates.</p>
                </div>
                <div class="process-step" data-aos="zoom-in" data-aos-delay="400">
                    <div class="process-num">04</div>
                    <h3>Handover & Support</h3>
                    <p>Final walkthrough, styling touches, and ongoing after-care.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         6. CRAFTSMANSHIP — Mosaic Collage
    ============================================================ -->
    <section class="details-craft dots-light">
        <div class="details-container">
            <div class="section-heading-center" style="max-width:640px;" data-aos="fade-up">
                <div class="section-eyebrow" style="justify-content:center;"><i class="fa-solid fa-swatchbook"></i> Our Craftsmanship</div>
                <h2 class="section-heading">Detail Is Where <em>Craft</em> Lives</h2>
            </div>

            <div class="craft-mosaic">
                <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&q=80&w=700" alt="Craftsmanship detail one" class="craft-item-1" data-aos="fade-up" data-aos-delay="100">
                <img src="https://images.unsplash.com/photo-1616137466211-f939a420be84?auto=format&fit=crop&q=80&w=700" alt="Craftsmanship detail two" class="craft-item-2" data-aos="fade-up" data-aos-delay="200">
                <div class="craft-item-3" data-aos="fade-up" data-aos-delay="300">
                    <img src="https://images.unsplash.com/photo-1615529182904-14819c35db37?auto=format&fit=crop&q=80&w=700" alt="Craftsmanship detail three">
                    <div class="craft-quote">
                        <p>"Every joint, every finish — considered twice before it's approved once."</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         7. IMPACT STATS BAND
    ============================================================ -->
    <section class="details-stats dots-dark">
        <div class="details-container">
            <div class="stats-band-grid">
                <div class="band-item" data-aos="fade-up" data-aos-delay="100">
                    <div class="band-num">250+</div>
                    <div class="band-label">Projects Completed</div>
                </div>
                <div class="band-item" data-aos="fade-up" data-aos-delay="200">
                    <div class="band-num">12+</div>
                    <div class="band-label">Years Experience</div>
                </div>
                <div class="band-item" data-aos="fade-up" data-aos-delay="300">
                    <div class="band-num">98%</div>
                    <div class="band-label">Client Satisfaction</div>
                </div>
                <div class="band-item" data-aos="fade-up" data-aos-delay="400">
                    <div class="band-num">6+</div>
                    <div class="band-label">Cities Served</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         8. TESTIMONIALS
    ============================================================ -->
    <section class="details-testimonials dots-light">
        <div class="details-container">
            <div class="section-heading-center" style="max-width:640px;" data-aos="fade-up">
                <div class="section-eyebrow" style="justify-content:center;"><i class="fa-solid fa-comments"></i> Client Words</div>
                <h2 class="section-heading">What Our Clients <em>Say</em></h2>
            </div>

            <div class="testimonial-grid">
                <div class="testimonial-card" data-aos="fade-up" data-aos-delay="100">
                    <i class="fa-solid fa-quote-left"></i>
                    <div class="testimonial-stars">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <p class="t-text">LX Interior turned our 3BHK into something we look forward to coming home to. They stuck to the timeline and the budget didn't move once.</p>
                    <div class="t-author">
                        <div class="t-avatar">RK</div>
                        <div><h5>Rohit Kumar</h5><span>Homeowner, Dhanbad</span></div>
                    </div>
                </div>

                <div class="testimonial-card" data-aos="fade-up" data-aos-delay="200">
                    <i class="fa-solid fa-quote-left"></i>
                    <div class="testimonial-stars">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <p class="t-text">Our showroom fit-out needed to open on a fixed date. The team planned around it and delivered a design our customers keep complimenting.</p>
                    <div class="t-author">
                        <div class="t-avatar">SP</div>
                        <div><h5>Sunita Prasad</h5><span>Retail Owner</span></div>
                    </div>
                </div>

                <div class="testimonial-card" data-aos="fade-up" data-aos-delay="300">
                    <i class="fa-solid fa-quote-left"></i>
                    <div class="testimonial-stars">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <p class="t-text">What stood out was the communication — weekly photos and honest timelines. No chasing them for updates, ever.</p>
                    <div class="t-author">
                        <div class="t-avatar">AM</div>
                        <div><h5>Ankit Mishra</h5><span>Homeowner, Bokaro</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         9. CTA BANNER
    ============================================================ -->
    <section class="details-cta dots-dark">
        <div class="details-container">
            <h2 data-aos="fade-up">Ready To Begin Your Design Journey?</h2>
            <p data-aos="fade-up" data-aos-delay="100">Tell us about your space and we'll get back with a free initial consultation, no obligation.</p>
            <a href="enquiry" class="btn-cta-outline" data-aos="fade-up" data-aos-delay="200">
                Book A Free Consultation <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </section>

</div>

<!-- AOS INITIALIZATION -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        AOS.init({
            once: true,
            offset: 50,
            duration: 800
        });
    });
</script>