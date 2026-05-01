<?php
include '../config/db.php'; 

// 1. HANDLE IMAGE UPLOAD (Combined logic from upload_handler)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_banner'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['desc']);
    $link = mysqli_real_escape_string($conn, $_POST['btn_link']);

    $target_dir = "../uploads/hero-banner/";
    
    // Ensure directory exists
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_name = time() . "_" . basename($_FILES["hero_img"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["hero_img"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO hero_slides (title, description, image_path, btn_link) 
                VALUES ('$title', '$desc', '$file_name', '$link')";
        
        if ($conn->query($sql)) {
            echo "<script>alert('Banner Added Successfully'); window.location='manage_hero.php';</script>";
        }
    } else {
        echo "<script>alert('Error uploading file');</script>";
    }
}

// 2. HANDLE DELETE REQUEST
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Get image path to remove file from server
    $get_img = $conn->query("SELECT image_path FROM hero_slides WHERE id = $id");
    $img_data = $get_img->fetch_assoc();
    if($img_data) { 
        $path = "../uploads/hero-banner/".$img_data['image_path'];
        if(file_exists($path)) { unlink($path); } 
    }

    $conn->query("DELETE FROM hero_slides WHERE id = $id");
    header("Location: manage_hero.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Hero Section | Vrikaya Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --brand-dark: #1B1B1B; --brand-gold: #AA864C; --brand-gray: #4E4E4E; }
        body { font-family: 'Montserrat', sans-serif; background: #f4f4f4; padding: 40px; }
        .admin-card { background: white; max-width: 1000px; margin: 0 auto; padding: 40px; border-radius: 4px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .header-flex { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid var(--brand-gold); padding-bottom: 10px; margin-bottom: 30px; }
        h2 { color: var(--brand-dark); text-transform: uppercase; letter-spacing: 2px; margin: 0; }
        .add-new-btn { background: var(--brand-dark); color: white; padding: 10px 20px; font-weight: bold; text-transform: uppercase; font-size: 12px; border: none; cursor: pointer; transition: 0.3s; }
        .add-new-btn:hover { background: var(--brand-gold); }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; background: #f9f9f9; padding: 15px; font-size: 12px; color: var(--brand-gray); text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid #eee; font-size: 14px; }
        .preview-img { width: 100px; height: 60px; object-fit: cover; border-radius: 2px; }
        .delete-link { color: #ff4d4d; text-decoration: none; font-size: 18px; transition: 0.3s; }
        .delete-link:hover { color: black; }
        
        /* Modal Styles */
        .modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); backdrop-filter: blur(5px); }
        .modal-content { background: white; margin: 5% auto; padding: 40px; width: 500px; border-radius: 4px; position: relative; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--brand-gray); font-size: 13px; text-transform: uppercase; }
        input[type="text"], textarea, input[type="file"] { width: 100%; padding: 12px; border: 1px solid #ddd; font-family: inherit; }
        .save-btn { background: var(--brand-gold); color: white; border: none; padding: 15px 40px; cursor: pointer; width: 100%; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; }
        .close-modal { position: absolute; top: 20px; right: 20px; font-size: 24px; cursor: pointer; }
    </style>
</head>
<body>

<div class="admin-card">
    <div class="header-flex">
        <h2><i class="fas fa-images"></i> Hero Banners</h2>
        <button class="add-new-btn" onclick="openModal()">+ Add New Banner</button>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Heading</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = $conn->query("SELECT * FROM hero_slides ORDER BY id DESC");
            if ($res && $res->num_rows > 0) {
                while($row = $res->fetch_assoc()):
            ?>
            <tr>
                <td><img src="../uploads/hero-banner/<?php echo $row['image_path']; ?>" class="preview-img"></td>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td><?php echo htmlspecialchars(substr($row['description'], 0, 50)); ?>...</td>
                <td>
                    <a href="manage_hero.php?delete=<?php echo $row['id']; ?>" class="delete-link" onclick="return confirm('Delete this slide?')"><i class="fas fa-trash-alt"></i></a>
                </td>
            </tr>
            <?php endwhile; } else { echo "<tr><td colspan='4' style='text-align:center;'>No banners found.</td></tr>"; } ?>
        </tbody>
    </table>
</div>

<div id="heroModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <h2 style="margin-bottom:20px; font-size:20px;">Add Hero Slide</h2>
        <form action="manage_hero.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Heading</label>
                <input type="text" name="title" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="desc" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Hero Image</label>
                <input type="file" name="hero_img" required>
            </div>
            <div class="form-group">
                <label>Button Link</label>
                <input type="text" name="btn_link" value="product.php">
            </div>
            <input type="hidden" name="add_banner" value="1">
            <button type="submit" class="save-btn">Upload to Hero Section</button>
        </form>
    </div>
</div>

<script>
    function openModal() { document.getElementById("heroModal").style.display = "block"; }
    function closeModal() { document.getElementById("heroModal").style.display = "none"; }
    window.onclick = function(event) {
        if (event.target == document.getElementById("heroModal")) closeModal();
    }
</script>
</body>
</html>