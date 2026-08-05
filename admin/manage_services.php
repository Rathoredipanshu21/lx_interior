<?php
// Include the database configuration file
require_once '../config/db.php';

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_service'])) {
    
    // Check if $conn exists from db.php
    if (!isset($conn) || $conn->connect_error) {
        die("Database connection error. Please check your db.php file.");
    }

    $service_name = $conn->real_escape_string($_POST['service_name']);
    $short_desc = $conn->real_escape_string($_POST['short_desc']);
    $benefits = $conn->real_escape_string($_POST['benefits']);
    $best_for = $conn->real_escape_string($_POST['best_for']);
    $long_desc = $conn->real_escape_string($_POST['long_desc']);
    $key_speciality = $conn->real_escape_string($_POST['key_speciality']);
    
    // Image Upload Handling
    $targetDir = "../uploads/service-images/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    
    $uploadedImages = [];
    if(isset($_FILES['images']['name'])){
        $totalFiles = count($_FILES['images']['name']);
        for($i = 0; $i < $totalFiles; $i++) {
            $fileName = time() . "_" . basename($_FILES['images']['name'][$i]);
            $targetFilePath = $targetDir . $fileName;
            
            if(move_uploaded_file($_FILES["images"]["tmp_name"][$i], $targetFilePath)){
                $uploadedImages[] = $fileName;
            }
        }
    }
    
    $imagesJson = json_encode($uploadedImages);
    
    $sql = "INSERT INTO services (service_name, short_desc, benefits, best_for, long_desc, key_speciality, images) 
            VALUES ('$service_name', '$short_desc', '$benefits', '$best_for', '$long_desc', '$key_speciality', '$imagesJson')";
            
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Service added successfully'); window.location.href='manage_Services.php';</script>";
    } else {
        echo "<script>alert('Error adding service');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Services | Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-gold: #96703C;
            --dark-olive: #3D3B11;
            --bg-gray: #F4F6F9;
            --white: #FFFFFF;
            --border-color: #E2E8F0;
            --text-muted: #64748B;
        }

        /* STRICT RESET & LAYOUT FIX */
        *, *::before, *::after {
            box-sizing: border-box;
        }

        body, html {
            margin: 0; 
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-gray);
            overflow-x: hidden;
            font-style: normal;
        }

        .admin-container {
            width: 100%;
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Header Styles */
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            background: var(--white);
            padding: 15px 25px;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .admin-title {
            color: var(--dark-olive);
            margin: 0;
            font-size: 1.3rem;
            font-weight: 600;
            font-style: normal;
        }

        .btn-add {
            background-color: var(--primary-gold);
            color: var(--white);
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background-color 0.3s;
            font-style: normal;
        }

        .btn-add:hover { background-color: #7A5B31; }

        /* Table Styles */
        .table-wrapper {
            background: var(--white);
            border-radius: 6px;
            padding: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background-color: var(--bg-gray);
            color: var(--dark-olive);
            padding: 12px 15px;
            font-weight: 600;
            font-size: 0.85rem;
            border-bottom: 2px solid var(--border-color);
            font-style: normal;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--border-color);
            color: #475569;
            font-size: 0.85rem;
            vertical-align: middle;
            font-style: normal;
        }

        .img-thumbnail {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid var(--border-color);
        }

        /* --- REDESIGNED MODAL BOX --- */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(2px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .modal-box {
            background: var(--white);
            width: 100%;
            max-width: 650px;
            border-radius: 6px;
            padding: 25px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            position: relative;
            margin: auto; /* Ensures centering if it grows taller than viewport */
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 12px;
        }

        .modal-title {
            color: var(--dark-olive);
            font-size: 1.15rem;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
            font-style: normal;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 1.2rem;
            color: var(--text-muted);
            cursor: pointer;
            transition: color 0.2s;
            padding: 5px;
        }

        .close-btn:hover { color: #EF4444; }

        /* --- PROFESSIONAL FORM GRID --- */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-group-full {
            grid-column: 1 / -1;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label, .form-group-full label {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 6px;
            color: var(--dark-olive);
            font-weight: 500;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-style: normal;
        }

        .form-group label span, .form-group-full label span {
            color: var(--primary-gold);
            font-size: 0.85rem;
        }

        .form-control {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.85rem;
            color: #333;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-gold);
            box-shadow: 0 0 0 3px rgba(150, 112, 60, 0.1);
        }

        textarea.form-control { 
            resize: vertical; 
            min-height: 60px; 
        }

        textarea.large-textarea {
            min-height: 90px;
        }
        
        .btn-submit {
            grid-column: 1 / -1;
            background-color: var(--primary-gold);
            color: var(--white);
            border: none;
            padding: 10px;
            border-radius: 4px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.3s;
            font-family: 'Poppins', sans-serif;
            font-style: normal;
        }

        .btn-submit:hover {
            background-color: #7A5B31;
        }

        /* Custom File Input Styling */
        input[type="file"] {
            padding: 5px;
            font-size: 0.8rem;
            background: #F8FAFC;
        }
        
        input[type="file"]::file-selector-button {
            background: #E2E8F0;
            border: none;
            padding: 4px 8px;
            border-radius: 3px;
            color: var(--dark-olive);
            cursor: pointer;
            margin-right: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.8rem;
            font-weight: 500;
        }

    </style>
</head>
<body>

<div class="admin-container">
    <div class="admin-header">
        <h2 class="admin-title">
            <span class="fa-solid fa-list-check" style="color: var(--primary-gold); margin-right: 8px;"></span> 
            Manage Services
        </h2>
        <button class="btn-add" onclick="openModal()">
            <span class="fa-solid fa-plus"></span> Add New Service
        </button>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Service Name</th>
                    <th>Best For</th>
                    <th>Key Speciality</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Only run query if connection is established
                if (isset($conn) && !$conn->connect_error) {
                    $fetch_sql = "SELECT * FROM services ORDER BY id DESC";
                    $result = $conn->query($fetch_sql);
                    
                    if ($result && $result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $imgs = json_decode($row['images'], true);
                            $firstImg = (!empty($imgs)) ? "../uploads/service-images/".$imgs[0] : "placeholder.jpg";
                            
                            echo "<tr>
                                <td>#{$row['id']}</td>
                                <td><img src='{$firstImg}' class='img-thumbnail' alt='Service'></td>
                                <td><strong>{$row['service_name']}</strong></td>
                                <td>{$row['best_for']}</td>
                                <td>{$row['key_speciality']}</td>
                                <td>
                                    <span class='fa-solid fa-pen-to-square' style='color:var(--primary-gold); cursor:pointer; margin-right:12px;' title='Edit'></span>
                                    <span class='fa-solid fa-trash' style='color:#EF4444; cursor:pointer;' title='Delete'></span>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center; padding: 20px;'>No services added yet.</td></tr>";
                    }
                } else {
                     echo "<tr><td colspan='6' style='text-align:center; padding: 20px; color: #EF4444;'>Database connection missing. Cannot load records.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Service Modal -->
<div class="modal-overlay" id="serviceModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title">
                <span class="fa-solid fa-layer-group"></span> Add New Service
            </h3>
            <button class="close-btn" onclick="closeModal()"><span class="fa-solid fa-xmark"></span></button>
        </div>
        
        <form action="" method="POST" enctype="multipart/form-data" class="form-grid">
            
            <div class="form-group-full">
                <label><span class="fa-solid fa-heading"></span> Service Name</label>
                <input type="text" name="service_name" class="form-control" placeholder="Enter service name..." required>
            </div>
            
            <div class="form-group-full">
                <label><span class="fa-solid fa-align-left"></span> Short Description</label>
                <textarea name="short_desc" class="form-control" placeholder="Max 50 words..." required></textarea>
            </div>
            
            <div class="form-group">
                <label><span class="fa-solid fa-building"></span> Best For</label>
                <input type="text" name="best_for" class="form-control" placeholder="e.g. Corporate Offices" required>
            </div>
            
            <div class="form-group">
                <label><span class="fa-solid fa-star"></span> Key Speciality</label>
                <input type="text" name="key_speciality" class="form-control" placeholder="e.g. Modern Aesthetics" required>
            </div>

            <div class="form-group-full">
                <label><span class="fa-solid fa-list-check"></span> Benefits</label>
                <input type="text" name="benefits" class="form-control" placeholder="Comma separated values..." required>
            </div>

            <div class="form-group-full">
                <label><span class="fa-solid fa-file-lines"></span> Long Description</label>
                <textarea name="long_desc" class="form-control large-textarea" placeholder="Detailed explanation of the service..." required></textarea>
            </div>

            <div class="form-group-full">
                <label><span class="fa-solid fa-images"></span> Service Images</label>
                <input type="file" name="images[]" class="form-control" multiple accept="image/*" required>
            </div>

            <button type="submit" name="add_service" class="btn-submit">
                <span class="fa-solid fa-cloud-arrow-up"></span> Save Service Record
            </button>
            
        </form>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('serviceModal').style.display = 'flex';
        // Prevent body scroll when modal is open
        document.body.style.overflow = 'hidden';
    }
    function closeModal() {
        document.getElementById('serviceModal').style.display = 'none';
        // Restore body scroll
        document.body.style.overflow = 'auto';
        document.body.style.overflowX = 'hidden';
    }
    
    // Close on outside click
    window.onclick = function(event) {
        var modal = document.getElementById('serviceModal');
        if (event.target == modal) {
            closeModal();
        }
    }
</script>

</body>
</html>