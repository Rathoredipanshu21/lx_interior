<?php
// Include the database configuration file
require_once 'config/db.php';

// Fetch service details based on ID
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Ensure connection exists
    if (!isset($conn) || $conn->connect_error) {
        die("<h2 style='text-align:center; font-family:sans-serif; padding:50px;'>Database connection error. Please check your db.php file.</h2>");
    }

    $sql = "SELECT * FROM services WHERE id = $id";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $service = $result->fetch_assoc();
        $images = json_decode($service['images'], true);
        
        // Define the main hero image (first image in the array)
        $mainImage = (!empty($images) && isset($images[0])) ? "uploads/service-images/" . $images[0] : "placeholder.jpg";
    } else {
        die("<h2 style='text-align:center; font-family:sans-serif; padding:50px;'>Service not found.</h2>");
    }
} else {
    die("<h2 style='text-align:center; font-family:sans-serif; padding:50px;'>Invalid Request. No Service ID provided.</h2>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($service['service_name']); ?> | LX Interior</title>
    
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

        /* --- LINING BOX BACKGROUND DESIGN --- */
        .lining-bg {
            background-image: 
                linear-gradient(var(--line-color) 1px, transparent 1px),
                linear-gradient(90deg, var(--line-color) 1px, transparent 1px);
            background-size: 50px 50px;
            background-position: center center;
            position: relative;
        }

        /* --- NEW BANNER HERO SECTION (50vh) --- */
        .service-banner {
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
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* Dark Overlay for Image */
        .service-banner::before {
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

        .banner-accent {
            width: 60px;
            height: 4px;
            background-color: var(--primary-gold);
            border-radius: 2px;
        }

        /* --- CONTENT SECTION --- */
        .service-details-section {
            padding: 80px 5%;
            width: 100%;
        }

        .details-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            gap: 50px;
            position: relative;
            z-index: 2;
        }

        .main-content {
            flex: 2;
        }

        .section-heading {
            font-family: 'Playfair Display', serif;
            color: var(--dark-olive);
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0 0 20px 0;
            font-style: normal;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section-heading .fa-solid {
            color: var(--primary-gold);
            font-size: 1.4rem;
        }

        .short-description {
            color: var(--dark-olive);
            font-size: 1.1rem;
            font-weight: 500;
            line-height: 1.6;
            margin-bottom: 25px;
            padding-left: 15px;
            border-left: 3px solid var(--primary-gold);
            font-style: normal;
        }

        .long-description {
            color: var(--text-gray);
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 40px;
            font-style: normal;
        }

        /* Benefits Grid */
        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .benefit-item {
            background: var(--white);
            padding: 15px 20px;
            border-radius: 4px;
            border: 1px solid var(--line-color);
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--dark-olive);
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            font-style: normal;
        }

        .benefit-item .fa-solid {
            color: var(--primary-gold);
            font-size: 1rem;
        }

        /* Sidebar */
        .sidebar {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .info-card {
            background: var(--white);
            padding: 30px;
            border-radius: 4px;
            border-top: 4px solid var(--primary-gold);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .info-card h4 {
            color: var(--dark-olive);
            font-size: 1.1rem;
            margin: 0 0 10px 0;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            font-style: normal;
        }

        .info-card p {
            color: var(--text-gray);
            font-size: 0.9rem;
            line-height: 1.5;
            margin: 0;
            font-style: normal;
        }

        /* --- GALLERY SECTION --- */
        .gallery-section {
            padding: 0 5% 80px 5%;
            width: 100%;
        }

        .gallery-container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .gallery-img-wrap {
            width: 100%;
            height: 250px;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border: 4px solid var(--white);
        }

        .gallery-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
            display: block;
        }

        .gallery-img-wrap:hover img {
            transform: scale(1.05);
        }

        /* --- RESPONSIVE ADJUSTMENTS --- */
        @media (max-width: 991px) {
            .details-container {
                flex-direction: column;
            }
            .banner-title {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 576px) {
            .service-banner {
                height: 40vh;
                min-height: 300px;
            }
            .banner-title {
                font-size: 2rem;
            }
            .service-details-section, .gallery-section {
                padding: 60px 5%;
            }
            .section-heading {
                font-size: 1.5rem;
            }
            .benefits-grid {
                grid-template-columns: 1fr;
            }
            .gallery-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- NAVBAR INCLUDE -->
    <?php include 'navbar.php'; ?>
        <?php include 'CTA.php'; ?>

    <!-- NEW 50vh BANNER HERO SECTION -->
    <section class="service-banner" style="background-image: url('<?php echo htmlspecialchars($mainImage); ?>');">
        <div data-aos="fade-up" data-aos-duration="1000" style="display: flex; flex-direction: column; align-items: center;">
            <div class="banner-breadcrumb">
                <span class="highlight">HOME</span> 
                <span class="fa-solid fa-chevron-right"></span> 
                <span>SERVICES</span>
            </div>
            
            <h1 class="banner-title"><?php echo htmlspecialchars($service['service_name']); ?></h1>
            
            <div class="banner-accent"></div>
        </div>
    </section>

    <!-- CONTENT & DETAILS SECTION -->
    <section class="service-details-section lining-bg">
        <div class="details-container">
            
            <div class="main-content" data-aos="fade-up" data-aos-duration="1000">
                <h2 class="section-heading">
                    <span class="fa-solid fa-file-lines"></span> Service Overview
                </h2>
                
                <div class="short-description">
                    <?php echo htmlspecialchars($service['short_desc']); ?>
                </div>

                <div class="long-description">
                    <p><?php echo nl2br(htmlspecialchars($service['long_desc'])); ?></p>
                </div>

                <h2 class="section-heading" style="margin-top: 50px;">
                    <span class="fa-solid fa-list-check"></span> Key Benefits
                </h2>
                <div class="benefits-grid">
                    <?php
                    // Display benefits as individual cards
                    if (!empty($service['benefits'])) {
                        $benefitsArray = explode(',', $service['benefits']);
                        foreach ($benefitsArray as $benefit) {
                            $cleanBenefit = trim($benefit);
                            if (!empty($cleanBenefit)) {
                                echo '
                                <div class="benefit-item">
                                    <span class="fa-solid fa-circle-check"></span> 
                                    ' . htmlspecialchars($cleanBenefit) . '
                                </div>';
                            }
                        }
                    }
                    ?>
                </div>
            </div>

            <div class="sidebar" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <div class="info-card">
                    <h4><span class="fa-solid fa-building"></span> Best For</h4>
                    <p><?php echo htmlspecialchars($service['best_for']); ?></p>
                </div>
                
                <div class="info-card">
                    <h4><span class="fa-solid fa-star"></span> Key Speciality</h4>
                    <p><?php echo htmlspecialchars($service['key_speciality']); ?></p>
                </div>
                
                <div class="info-card" style="background-color: var(--primary-gold); border: none;">
                    <h4 style="color: var(--white);"><span class="fa-solid fa-phone-volume"></span> Need Consultation?</h4>
                    <p style="color: var(--cream);">Contact our experts today to discuss your vision and get a personalized interior design plan.</p>
                </div>
            </div>

        </div>
    </section>

    <!-- FULL GALLERY SECTION -->
    <?php if (!empty($images) && count($images) > 0): ?>
    <section class="gallery-section lining-bg">
        <div class="gallery-container" data-aos="fade-up" data-aos-duration="1000">
            <h2 class="section-heading">
                <span class="fa-solid fa-images"></span> Project Gallery
            </h2>
            <div class="gallery-grid">
                <?php
                // Loop through all uploaded images
                foreach ($images as $img) {
                    echo '
                    <div class="gallery-img-wrap">
                        <img src="uploads/service-images/' . htmlspecialchars($img) . '" alt="Gallery Image">
                    </div>';
                }
                ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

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