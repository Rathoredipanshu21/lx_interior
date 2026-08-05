<!-- Fonts & Icons (safe to include again if already loaded elsewhere on the page) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --primary-gold: #96703C;
        --gold-soft: #B08D5B;
        --white: #FFFFFF;
        --cream: #FBF8F3;
        --dark-olive: #3D3B11;
        --deep-olive: #211F0A;
        --footer-bg: #1B190A;
        --text-muted: rgba(255, 255, 255, 0.65);
        --line-soft: rgba(255, 255, 255, 0.12);
    }

    .site-footer, .site-footer * {
        box-sizing: border-box;
    }

    .site-footer {
        overflow-x: hidden;
        position: relative;
        background-color: var(--footer-bg);
        font-family: 'Poppins', sans-serif;
        padding-top: 70px;
    }

    /* dotted lining texture to match the rest of the site */
    .site-footer::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.06) 2px, transparent 2px);
        background-size: 30px 30px;
        pointer-events: none;
        z-index: 0;
    }

    .footer-container {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 5%;
    }

    /* --- TOP GRID --- */
    .footer-grid {
        display: grid;
        grid-template-columns: 1.4fr 1fr 1.1fr 1.2fr;
        gap: 40px;
        padding-bottom: 50px;
        border-bottom: 1px solid var(--line-soft);
    }

    .footer-col h4 {
        font-family: 'Playfair Display', serif;
        color: var(--white);
        font-size: 1.05rem;
        font-weight: 700;
        margin-bottom: 22px;
        position: relative;
        padding-bottom: 12px;
    }

    .footer-col h4::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 32px;
        height: 2px;
        background: var(--primary-gold);
    }

    /* Brand column */
    .footer-brand img {
        height: 58px;
        width: auto;
        object-fit: contain;
        margin-bottom: 18px;
    }

    .footer-brand p {
        color: var(--text-muted);
        font-size: 0.85rem;
        line-height: 1.7;
        max-width: 320px;
        margin-bottom: 22px;
    }

    .footer-socials {
        display: flex;
        gap: 12px;
    }

    .footer-socials a {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 1px solid var(--line-soft);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .footer-socials a:hover {
        background-color: var(--primary-gold);
        border-color: var(--primary-gold);
        transform: translateY(-3px);
    }

    /* Quick links */
    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 13px;
    }

    .footer-links a {
        color: var(--text-muted);
        text-decoration: none;
        font-size: 0.87rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: color 0.3s ease, gap 0.3s ease;
    }

    .footer-links a i {
        color: var(--primary-gold);
        font-size: 0.7rem;
    }

    .footer-links a:hover {
        color: var(--gold-soft);
        gap: 12px;
    }

    /* Contact info */
    .footer-contact-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-contact-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 18px;
        color: var(--text-muted);
        font-size: 0.85rem;
        line-height: 1.5;
    }

    .footer-contact-list li i {
        color: var(--primary-gold);
        margin-top: 3px;
        width: 16px;
        flex-shrink: 0;
    }

    .footer-contact-list li a {
        color: var(--text-muted);
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .footer-contact-list li a:hover {
        color: var(--gold-soft);
    }

    /* Newsletter */
    .footer-newsletter p {
        color: var(--text-muted);
        font-size: 0.85rem;
        line-height: 1.6;
        margin-bottom: 18px;
    }

    .newsletter-form {
        display: flex;
        border-bottom: 1.5px solid var(--primary-gold);
        padding-bottom: 10px;
    }

    .newsletter-form input {
        flex: 1;
        background: transparent;
        border: none;
        outline: none;
        color: var(--white);
        font-family: 'Poppins', sans-serif;
        font-size: 0.85rem;
        padding: 6px 0;
    }

    .newsletter-form input::placeholder {
        color: rgba(255, 255, 255, 0.45);
    }

    .newsletter-form button {
        background: transparent;
        border: none;
        color: var(--gold-soft);
        font-size: 1rem;
        cursor: pointer;
        padding: 0 4px;
        transition: transform 0.3s ease, color 0.3s ease;
    }

    .newsletter-form button:hover {
        color: var(--white);
        transform: translateX(4px);
    }

    .newsletter-note {
        margin-top: 12px;
        font-size: 0.72rem;
        color: rgba(255, 255, 255, 0.4);
    }

    /* --- BOTTOM BAR --- */
    .footer-bottom {
        position: relative;
        z-index: 1;
        padding: 22px 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .footer-bottom p {
        color: rgba(255, 255, 255, 0.55);
        font-size: 0.8rem;
        margin: 0;
    }

    .footer-bottom a {
        color: var(--gold-soft);
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s ease;
    }

    .footer-bottom a:hover {
        color: var(--white);
    }

    .footer-credit {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* --- RESPONSIVE --- */
    @media (max-width: 991px) {
        .footer-grid {
            grid-template-columns: 1fr 1fr;
            row-gap: 40px;
        }
    }

    @media (max-width: 640px) {
        .site-footer { padding-top: 54px; }

        .footer-grid {
            grid-template-columns: 1fr;
            row-gap: 36px;
            padding-bottom: 36px;
        }

        .footer-brand p { max-width: none; }

        .footer-bottom {
            flex-direction: column;
            text-align: center;
            padding: 20px 0 26px;
        }
    }
</style>

<footer class="site-footer">
    <div class="footer-container">

        <div class="footer-grid">

            <!-- Brand / About -->
            <div class="footer-col footer-brand" data-aos="fade-up">
                <img src="Assets/logo.png" alt="LX Interior Logo">
                <p>
                    LX Interior designs and builds residential, commercial and hospitality spaces across Jharkhand — blending architectural precision with warm, liveable craftsmanship.
                </p>
                <div class="footer-socials">
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" aria-label="Pinterest"><i class="fa-brands fa-pinterest-p"></i></a>
                    <a href="#" aria-label="Houzz"><i class="fa-brands fa-houzz"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-col" data-aos="fade-up" data-aos-delay="100">
                <h4>Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="index"><i class="fa-solid fa-angle-right"></i> Home</a></li>
                    <li><a href="about"><i class="fa-solid fa-angle-right"></i> About Us</a></li>
                    <li><a href="services"><i class="fa-solid fa-angle-right"></i> Services</a></li>
                    <li><a href="gallery"><i class="fa-solid fa-angle-right"></i> Gallery</a></li>
                    <li><a href="contact"><i class="fa-solid fa-angle-right"></i> Contact</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="footer-col" data-aos="fade-up" data-aos-delay="200">
                <h4>Contact Info</h4>
                <ul class="footer-contact-list">
                    <li><i class="fa-solid fa-location-dot"></i> <span>Saraidhela, Dhanbad, Jharkhand, 826001</span></li>
                    <li><i class="fa-solid fa-phone"></i> <a href="tel:+919876543210">+91 98765 43210</a></li>
                    <li><i class="fa-solid fa-envelope"></i> <a href="mailto:hello@lxinterior.com">hello@lxinterior.com</a></li>
                    <li><i class="fa-solid fa-clock"></i> <span>Mon &ndash; Sat, 10:00 AM &ndash; 7:00 PM</span></li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div class="footer-col footer-newsletter" data-aos="fade-up" data-aos-delay="300">
                <h4>Stay Updated</h4>
                <p>Subscribe for design ideas, project reveals and studio updates &mdash; no spam, ever.</p>
                <form class="newsletter-form" action="#" method="post">
                    <input type="email" name="subscriber_email" placeholder="Your email address" required>
                    <button type="submit" aria-label="Subscribe"><i class="fa-solid fa-paper-plane"></i></button>
                </form>
                <p class="newsletter-note">We send updates once or twice a month.</p>
            </div>

        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date("Y"); ?> LX Interior. All Rights Reserved.</p>
            <p class="footer-credit">Designed &amp; Developed by <a href="https://akcsgroup.com" target="_blank" rel="noopener">AK Consultancy &amp; Services</a></p>
        </div>

    </div>
</footer>