<?php
include 'config/db.php'; // Include database connection
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services</title>
    
    <!-- Fonts, AOS Animation & Icons Library -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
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
        }

        body, html {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            font-family: 'Poppins', sans-serif;
            font-style: normal;
        }

        /* --- LINING BOX BACKGROUND DESIGN --- */
        .services-section {
            position: relative;
            width: 100%;
            padding: 80px 5%;
            background-color: var(--cream);
            box-sizing: border-box;
            background-image: 
                linear-gradient(var(--line-color) 1px, transparent 1px),
                linear-gradient(90deg, var(--line-color) 1px, transparent 1px);
            background-size: 50px 50px; /* Grid Box Effect */
            background-position: center center;
        }

        .services-header {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
            z-index: 2;
        }

        .section-badge {
            color: var(--primary-gold);
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .section-badge::before, .section-badge::after {
            content: '';
            height: 1px;
            width: 30px;
            background: var(--primary-gold);
            display: inline-block;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            color: var(--dark-olive);
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0;
        }

        /* --- GRID LAYOUT --- */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        /* --- SERVICE CARD & HOVER EFFECT --- */
        .service-card-link {
            text-decoration: none;
            display: block;
            color: inherit;
        }

        .service-card {
            background: var(--white);
            border: 1px solid var(--line-color);
            border-radius: 4px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
        }

        .img-container {
            position: relative;
            width: 100%;
            height: 240px;
            overflow: hidden;
        }

        .img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        /* Hover Swap Logic */
        .img-main {
            position: relative;
            z-index: 1;
        }
        
        .img-hover {
            position: absolute;
            top: 0;
            left: 0;
            z-index: 2;
            opacity: 0;
        }

        .service-card:hover .img-hover { opacity: 1; transform: scale(1.05); }
        .service-card:hover .img-main { opacity: 0; }

        /* --- CARD CONTENT --- */
        .card-content {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .service-name {
            font-family: 'Playfair Display', serif;
            color: var(--dark-olive);
            font-size: 1.4rem;
            font-weight: 700;
            margin: 0 0 10px 0;
        }

        .service-desc {
            color: var(--text-gray);
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 20px;
            flex-grow: 1;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid var(--line-color);
            padding-top: 15px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--dark-olive);
        }

        .card-footer .fa-arrow-right {
            color: var(--primary-gold);
            transition: transform 0.3s ease;
        }

        .service-card:hover .card-footer .fa-arrow-right {
            transform: translateX(5px);
        }

        /* --- RESPONSIVE MOBILE --- */
        @media (max-width: 768px) {
            .services-section { padding: 60px 5%; }
            .section-title { font-size: 2rem; }
            .services-grid { grid-template-columns: 1fr; }
            .img-container { height: 220px; }
        }
    </style>
</head>
<body>

<section class="services-section" id="services">
    <div class="services-header" data-aos="fade-up" data-aos-duration="800">
        <div class="section-badge">
            <span class="fa-solid fa-gem"></span> Our Expertise
        </div>
        <h2 class="section-title">Premium Interior Services</h2>
    </div>

    <div class="services-grid">
        
        <?php
        if($conn) {
            $sql = "SELECT * FROM services ORDER BY id DESC";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                $delay = 100;
                while($row = $result->fetch_assoc()) {
                    
                    // Decode images array
                    $imgs = json_decode($row['images'], true);
                    $img1 = (!empty($imgs) && isset($imgs[0])) ? "uploads/service-images/".$imgs[0] : "placeholder1.jpg";
                    $img2 = (!empty($imgs) && isset($imgs[1])) ? "uploads/service-images/".$imgs[1] : $img1; // Fallback to img1 if no second image

                    // Truncate logic ensuring short descriptions remain clean
                    $desc = strlen($row['short_desc']) > 120 ? substr($row['short_desc'], 0, 120) . "..." : $row['short_desc'];

                    echo '
                    <a href="service_details.php?id='.$row['id'].'" class="service-card-link" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="'.$delay.'">
                        <div class="service-card">
                            <div class="img-container">
                                <img src="'.$img1.'" alt="'.$row['service_name'].'" class="img-main">
                                <img src="'.$img2.'" alt="'.$row['service_name'].' hover" class="img-hover">
                            </div>
                            <div class="card-content">
                                <h3 class="service-name">'.$row['service_name'].'</h3>
                                <p class="service-desc">'.$desc.'</p>
                                
                                <div class="card-footer">
                                    <span><span class="fa-solid fa-check-circle" style="color:var(--primary-gold); margin-right:5px;"></span> Explore Service</span>
                                    <span class="fa-solid fa-arrow-right"></span>
                                </div>
                            </div>
                        </div>
                    </a>';
                    
                    $delay += 100; // Staggered animation
                }
            } else {
                echo "<p style='text-align:center; width:100%; color:var(--text-gray);'>No services available at the moment.</p>";
            }
        }
        ?>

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

</body>
</html>