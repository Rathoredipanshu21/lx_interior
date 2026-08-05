<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | LX Interior</title>
    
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
        .contact-banner {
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
            background-image: url('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w=1920');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* Dark Overlay for Hero Image */
        .contact-banner::before {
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

        /* --- CONTACT SPLIT LAYOUT --- */
        .contact-wrapper {
            display: flex;
            gap: 50px;
            align-items: flex-start;
        }

        .contact-info-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .contact-form-area {
            flex: 1.5;
            background: var(--white);
            padding: 40px;
            border-radius: 6px;
            border: 1px solid var(--line-color);
            box-shadow: 0 10px 40px rgba(0,0,0,0.05);
            border-top: 4px solid var(--primary-gold);
        }

        /* --- INFO CARDS --- */
        .info-card {
            background: var(--white);
            padding: 30px;
            border-radius: 6px;
            border: 1px solid var(--line-color);
            display: flex;
            align-items: flex-start;
            gap: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
            transition: transform 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.06);
        }

        .info-icon {
            width: 50px;
            height: 50px;
            background: rgba(150, 112, 60, 0.1);
            color: var(--primary-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .info-content h4 {
            color: var(--dark-olive);
            font-size: 1.1rem;
            font-weight: 600;
            margin: 0 0 8px 0;
            font-style: normal;
        }

        .info-content p, .info-content a {
            color: var(--text-gray);
            font-size: 0.95rem;
            margin: 0;
            text-decoration: none;
            line-height: 1.5;
            font-style: normal;
            transition: color 0.3s ease;
        }

        .info-content a:hover {
            color: var(--primary-gold);
        }

        /* --- FORM STYLES --- */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group-full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--dark-olive);
            font-weight: 500;
            font-size: 0.9rem;
            font-style: normal;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-soft);
            border-radius: 4px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            color: var(--dark-olive);
            background: #FAFAFA;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-gold);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(150, 112, 60, 0.1);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        .btn-submit {
            background-color: var(--primary-gold);
            color: var(--white);
            border: none;
            padding: 14px 30px;
            border-radius: 4px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: background-color 0.3s ease;
            font-style: normal;
        }

        .btn-submit:hover {
            background-color: #7A5B31;
        }

        /* --- MAP SECTION --- */
        .map-section {
            width: 100%;
            height: 450px;
            border-top: 1px solid var(--border-soft);
            background: #EEE;
            position: relative;
            z-index: 2;
        }
        
        .map-section iframe {
            width: 100%;
            height: 100%;
            border: 0;
        }

        /* --- RESPONSIVE ADJUSTMENTS --- */
        @media (max-width: 991px) {
            .contact-wrapper {
                flex-direction: column;
            }
            .contact-info-area {
                width: 100%;
                flex-direction: row;
                flex-wrap: wrap;
            }
            .info-card {
                flex: 1;
                min-width: 300px;
            }
            .contact-form-area {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .contact-banner {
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
            .form-grid {
                grid-template-columns: 1fr;
            }
            .info-card {
                min-width: 100%;
            }
            .contact-form-area {
                padding: 25px 20px;
            }
            .map-section {
                height: 300px;
            }
        }
    </style>
</head>
<body>

    <!-- NAVBAR INCLUDE -->
    <?php include 'navbar.php'; ?>

    <!-- HERO BANNER SECTION (50vh) -->
    <section class="contact-banner">
        <div data-aos="fade-up" data-aos-duration="1000" style="display: flex; flex-direction: column; align-items: center; padding: 0 20px;">
            <div class="banner-breadcrumb">
                <span class="highlight">HOME</span> 
                <span class="fa-solid fa-chevron-right"></span> 
                <span>CONTACT</span>
            </div>
            
            <h1 class="banner-title">Get In Touch</h1>
            
            <p class="banner-subtitle">Ready to transform your space? Contact our expert team today to schedule a consultation and discuss your interior design requirements.</p>
            
            <div class="banner-accent"></div>
        </div>
    </section>

    <!-- CONTENT WRAPPER WITH LINING BACKGROUND -->
    <div class="lining-bg">

        <section class="content-section">
            <div class="container">
                
                <div class="contact-wrapper">
                    
                    <!-- LEFT: CONTACT INFO CARDS -->
                    <div class="contact-info-area">
                        
                        <div class="info-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                            <div class="info-icon">
                                <span class="fa-solid fa-location-dot"></span>
                            </div>
                            <div class="info-content">
                                <h4>Office Location</h4>
                                <p>LX Interior Studio, Main Road,<br>Dhanbad, Jharkhand 826001</p>
                            </div>
                        </div>

                        <div class="info-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                            <div class="info-icon">
                                <span class="fa-solid fa-phone-volume"></span>
                            </div>
                            <div class="info-content">
                                <h4>Direct Contact</h4>
                                <p>Phone: <a href="tel:+917666687070">+91 76666 87070</a></p>
                                <p>WhatsApp Available</p>
                            </div>
                        </div>

                        <div class="info-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
                            <div class="info-icon">
                                <span class="fa-solid fa-envelope-open-text"></span>
                            </div>
                            <div class="info-content">
                                <h4>Email Address</h4>
                                <p><a href="mailto:info@lxinterior.com">info@lxinterior.com</a></p>
                                <p>Support: 24/7 Online</p>
                            </div>
                        </div>

                    </div>

                    <!-- RIGHT: CONTACT FORM -->
                    <div class="contact-form-area" data-aos="fade-left" data-aos-duration="1000">
                        <div class="section-badge">
                            <span class="fa-solid fa-paper-plane"></span> Send A Message
                        </div>
                        <h2 class="heading-main" style="font-size: 1.8rem; margin-bottom: 25px;">Request A Free Consultation</h2>
                        
                        <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Your message has been sent successfully. We will contact you soon.');">
                            <div class="form-grid">
                                
                                <div class="form-group form-group-full">
                                    <label>Full Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Enter your complete name" required>
                                </div>
                                
                                <div class="form-group">
                                    <label>Phone Number</label>
                                    <input type="tel" name="phone" class="form-control" placeholder="+91 00000 00000" required>
                                </div>

                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                                </div>

                                <div class="form-group form-group-full">
                                    <label>Project Type</label>
                                    <select name="service_type" class="form-control" required style="appearance: none; background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%233D3B11%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E'); background-repeat: no-repeat; background-position: right 15px top 50%; background-size: 12px auto;">
                                        <option value="" disabled selected>Select a service...</option>
                                        <option value="Residential Space Planning">Residential Space Planning</option>
                                        <option value="Corporate Workspace">Corporate Workspace Interiors</option>
                                        <option value="Premium Modular Kitchen">Premium Modular Kitchen Design</option>
                                        <option value="Retail & Showroom">Commercial Retail & Showroom Design</option>
                                        <option value="Other">Other Query</option>
                                    </select>
                                </div>

                                <div class="form-group form-group-full">
                                    <label>Message Requirements</label>
                                    <textarea name="message" class="form-control" placeholder="Describe your project, floor plan details, or any specific requirements..." required></textarea>
                                </div>

                                <div class="form-group form-group-full" style="margin-top: 10px;">
                                    <button type="submit" class="btn-submit">
                                        Submit Inquiry <span class="fa-solid fa-arrow-right"></span>
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </section>

    </div> <!-- End Lining Background Wrapper -->

    <!-- FULL WIDTH GOOGLE MAP -->
    <section class="map-section" data-aos="fade-in" data-aos-duration="1000">
        <!-- Embedded map for Dhanbad area -->
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d116812.86438753232!2d86.36868661640625!3d23.799793100000004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f6a74cb43a41e9%3A0x6b5a3f1eb96d910!2sDhanbad%2C%20Jharkhand!5e0!3m2!1sen!2sin!4v1689531123456!5m2!1sen!2sin" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </section>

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