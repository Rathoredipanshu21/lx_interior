<?php
// Connect to Database
require_once '../config/db.php';

// Create Upload Directory if it doesn't exist
$uploadDir = '../uploads/hero-banner/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$message = '';
$msgType = '';

// --- HANDLE FORM SUBMISSION (ADD NEW BANNER) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_banner') {
    $heading = trim($_POST['heading']);
    $sub_heading = trim($_POST['sub_heading']);
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = $_FILES['image']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (in_array($fileExtension, $allowedExtensions)) {
            $newFileName = time() . '_' . uniqid() . '.' . $fileExtension;
            $destPath = $uploadDir . $newFileName;
            
            if (move_uploaded_file($fileTmpPath, $destPath)) {
                // PDO or MySQLi Execution
                if ($conn instanceof PDO) {
                    $stmt = $conn->prepare("INSERT INTO hero_banners (heading, sub_heading, image) VALUES (:heading, :sub_heading, :image)");
                    $stmt->execute([':heading' => $heading, ':sub_heading' => $sub_heading, ':image' => $newFileName]);
                } else {
                    $stmt = $conn->prepare("INSERT INTO hero_banners (heading, sub_heading, image) VALUES (?, ?, ?)");
                    $stmt->bind_param("sss", $heading, $sub_heading, $newFileName);
                    $stmt->execute();
                }
                $message = "Hero banner added successfully!";
                $msgType = "success";
            } else {
                $message = "Error moving the uploaded file.";
                $msgType = "danger";
            }
        } else {
            $message = "Invalid file format! Only JPG, JPEG, PNG, and WEBP allowed.";
            $msgType = "danger";
        }
    } else {
        $message = "Please select a valid image.";
        $msgType = "danger";
    }
}

// --- HANDLE DELETE BANNER ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Fetch image to delete from folder
    if ($conn instanceof PDO) {
        $stmt = $conn->prepare("SELECT image FROM hero_banners WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $res = mysqli_query($conn, "SELECT image FROM hero_banners WHERE id = $id");
        $row = mysqli_fetch_assoc($res);
    }
    
    if ($row) {
        @unlink($uploadDir . $row['image']);
        if ($conn instanceof PDO) {
            $delStmt = $conn->prepare("DELETE FROM hero_banners WHERE id = :id");
            $delStmt->execute([':id' => $id]);
        } else {
            mysqli_query($conn, "DELETE FROM hero_banners WHERE id = $id");
        }
        header("Location: manage_hero.php?msg=deleted");
        exit;
    }
}

// --- HANDLE STATUS TOGGLE ---
if (isset($_GET['toggle_status'])) {
    $id = intval($_GET['toggle_status']);
    if ($conn instanceof PDO) {
        $stmt = $conn->prepare("UPDATE hero_banners SET status = IF(status='active', 'inactive', 'active') WHERE id = :id");
        $stmt->execute([':id' => $id]);
    } else {
        mysqli_query($conn, "UPDATE hero_banners SET status = IF(status='active', 'inactive', 'active') WHERE id = $id");
    }
    header("Location: manage_hero.php");
    exit;
}

// --- FETCH ALL BANNERS ---
$banners = [];
if ($conn instanceof PDO) {
    $stmt = $conn->query("SELECT * FROM hero_banners ORDER BY id DESC");
    $banners = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $res = mysqli_query($conn, "SELECT * FROM hero_banners ORDER BY id DESC");
    while ($row = mysqli_fetch_assoc($res)) {
        $banners[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Hero Banners - LX Interior Admin</title>
    <!-- FontAwesome & Google Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-gold: #96703C;
            --dark-olive: #3D3B11;
            --light-bg: #F8F7F5;
            --white: #FFFFFF;
            --danger: #d9534f;
            --success: #28a745;
        }

        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins', sans-serif; }
        body { background-color: var(--light-bg); color: #333; padding: 30px; }

        .container { max-width: 1200px; margin: 0 auto; }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: var(--white);
            padding: 20px 30px;
            border-left: 5px solid var(--primary-gold);
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }

        .page-title h2 { font-family: 'Playfair Display', serif; color: var(--dark-olive); font-size: 1.8rem; }
        .page-title p { font-size: 0.85rem; color: #666; margin-top: 2px; }

        .btn-add {
            background-color: var(--primary-gold);
            color: var(--white);
            padding: 12px 24px;
            border: none;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
        }

        .btn-add:hover { background-color: var(--dark-olive); }

        /* Alert Messages */
        .alert { padding: 12px 20px; margin-bottom: 20px; font-size: 0.9rem; }
        .alert-success { background: #e8f5e9; color: var(--success); border: 1px solid #c8e6c9; }
        .alert-danger { background: #ffebee; color: var(--danger); border: 1px solid #ffcdd2; }

        /* Banners Grid */
        .banner-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }

        .banner-card {
            background: var(--white);
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            overflow: hidden;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .banner-img-wrap { height: 180px; width: 100%; overflow: hidden; position: relative; }
        .banner-img-wrap img { width: 100%; height: 100%; object-fit: cover; }

        .badge-status {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 4px 12px;
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
            color: #fff;
        }
        .badge-active { background: var(--success); }
        .badge-inactive { background: #777; }

        .banner-details { padding: 20px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .banner-details h4 { font-family: 'Playfair Display', serif; color: var(--dark-olive); margin-bottom: 8px; line-height: 1.3; }
        .banner-details p { font-size: 0.85rem; color: #666; margin-bottom: 15px; line-height: 1.4; }

        .card-actions { display: flex; gap: 10px; border-top: 1px solid #eee; padding-top: 15px; }
        .btn-action { padding: 6px 14px; font-size: 0.8rem; text-decoration: none; font-weight: 500; cursor: pointer; border: none; }
        .btn-toggle { background: #eee; color: #333; }
        .btn-toggle:hover { background: var(--primary-gold); color: #fff; }
        .btn-delete { background: #ffebee; color: var(--danger); }
        .btn-delete:hover { background: var(--danger); color: #fff; }

        /* --- CENTER MODAL --- */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.6);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            backdrop-filter: blur(3px);
        }

        .modal-card {
            background: var(--white);
            width: 100%;
            max-width: 550px;
            padding: 30px;
            position: relative;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            animation: modalFadeIn 0.3s ease;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid var(--primary-gold); padding-bottom: 10px; }
        .modal-header h3 { font-family: 'Playfair Display', serif; color: var(--dark-olive); font-size: 1.4rem; }
        .close-btn { font-size: 1.5rem; cursor: pointer; color: #888; background: none; border: none; }
        .close-btn:hover { color: var(--danger); }

        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 0.85rem; font-weight: 600; color: var(--dark-olive); margin-bottom: 6px; text-transform: uppercase; }
        .form-group input[type="text"], .form-group textarea {
            width: 100%; padding: 10px 14px; border: 1px solid #ccc; font-size: 0.9rem; outline: none;
        }
        .form-group input[type="text"]:focus, .form-group textarea:focus { border-color: var(--primary-gold); }
        .suggestion-text { font-size: 0.75rem; color: var(--primary-gold); margin-top: 4px; font-style: italic; }

        .btn-submit {
            width: 100%; background: var(--primary-gold); color: #fff; padding: 12px; border: none;
            font-weight: 600; text-transform: uppercase; letter-spacing: 1px; cursor: pointer; transition: 0.3s;
        }
        .btn-submit:hover { background: var(--dark-olive); }
    </style>
</head>
<body>

    <div class="container">
        
        <!-- Header -->
        <div class="page-header">
            <div class="page-title">
                <h2>Manage Hero Banners</h2>
                <p>Add and maintain luxury homepage hero sliders</p>
            </div>
            <button class="btn-add" id="openModalBtn"><i class="fa-solid fa-plus"></i> Add New Banner</button>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?= $msgType; ?>"><?= $message; ?></div>
        <?php endif; ?>

        <!-- Banner Cards Grid -->
        <div class="banner-grid">
            <?php if (!empty($banners)): ?>
                <?php foreach ($banners as $b): ?>
                    <div class="banner-card">
                        <div class="banner-img-wrap">
                            <img src="../uploads/hero-banner/<?= htmlspecialchars($b['image']); ?>" alt="Banner">
                            <span class="badge-status badge-<?= $b['status']; ?>"><?= $b['status']; ?></span>
                        </div>
                        <div class="banner-details">
                            <div>
                                <h4><?= htmlspecialchars($b['heading'] ?: 'No Heading Provided'); ?></h4>
                                <p><?= htmlspecialchars($b['sub_heading'] ?: 'No Sub-heading Provided'); ?></p>
                            </div>
                            <div class="card-actions">
                                <a href="manage_hero.php?toggle_status=<?= $b['id']; ?>" class="btn-action btn-toggle">
                                    <i class="fa-solid fa-arrows-rotate"></i> Toggle Status
                                </a>
                                <a href="manage_hero.php?delete=<?= $b['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Delete this hero banner?');">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; text-align: center; color: #888; padding: 40px;">No hero banners found. Click "Add New Banner" above to add your first dynamic slide.</p>
            <?php endif; ?>
        </div>

    </div>

    <!-- CENTER MODAL BOX -->
    <div class="modal-overlay" id="bannerModal">
        <div class="modal-card">
            <div class="modal-header">
                <h3>Add Hero Banner</h3>
                <button class="close-btn" id="closeModalBtn">&times;</button>
            </div>
            <form action="manage_hero.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add_banner">
                
                <div class="form-group">
                    <label>Heading (Optional)</label>
                    <input type="text" name="heading" placeholder="e.g., Timeless Interior Luxury">
                    <div class="suggestion-text"><i class="fa-solid fa-circle-info"></i> Recommendation: 6–10 words (Max 2 lines on desktop).</div>
                </div>

                <div class="form-group">
                    <label>Sub-heading (Optional)</label>
                    <textarea name="sub_heading" rows="3" placeholder="e.g., We design sleek, refined architectural interiors tailored to your modern lifestyle."></textarea>
                    <div class="suggestion-text"><i class="fa-solid fa-circle-info"></i> Recommendation: 15–25 words (Max 2 lines on desktop).</div>
                </div>

                <div class="form-group">
                    <label>Banner Image (Required)</label>
                    <input type="file" name="image" accept="image/*" required>
                    <div class="suggestion-text"><i class="fa-solid fa-circle-info"></i> Dimension: 1920×1080 px (Landscape 16:9), Max size: 2MB.</div>
                </div>

                <button type="submit" class="btn-submit"><i class="fa-solid fa-upload"></i> Save & Publish Banner</button>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('bannerModal');
        const openBtn = document.getElementById('openModalBtn');
        const closeBtn = document.getElementById('closeModalBtn');

        openBtn.onclick = () => modal.style.display = 'flex';
        closeBtn.onclick = () => modal.style.display = 'none';
        window.onclick = (e) => { if (e.target === modal) modal.style.display = 'none'; };
    </script>
</body>
</html>