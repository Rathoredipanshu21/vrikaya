<?php
include '../config/db.php'; 

// 1. HANDLE CATEGORY UPLOAD
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_category'])) {
    $cat_name = mysqli_real_escape_string($conn, $_POST['cat_name']);
    $target_dir = "../uploads/category/";
    
    // Create directory if it doesn't exist
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_name = time() . "_" . basename($_FILES["cat_img"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["cat_img"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO categories (category_name, category_image) VALUES ('$cat_name', '$file_name')";
        if ($conn->query($sql)) {
            echo "<script>alert('Category Added Successfully'); window.location='manage-categories.php';</script>";
        }
    } else {
        echo "<script>alert('Error uploading image');</script>";
    }
}

// 2. HANDLE DELETE
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $get_img = $conn->query("SELECT category_image FROM categories WHERE id = $id");
    $img_data = $get_img->fetch_assoc();
    
    if($img_data) { 
        $path = "../uploads/category/".$img_data['category_image'];
        if(file_exists($path)) { unlink($path); } 
    }

    $conn->query("DELETE FROM categories WHERE id = $id");
    header("Location: manage-categories.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories | Vrikaya Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root { --brand-dark: #1B1B1B; --brand-gold: #AA864C; --brand-gray: #4E4E4E; }
        body { font-family: 'Montserrat', sans-serif; background: #f8f9fa; padding: 40px; margin: 0; }
        
        .admin-wrapper {
            background: #fff;
            max-width: 1100px;
            margin: 0 auto;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
            border-radius: 4px;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--brand-gold);
            padding-bottom: 15px;
            margin-bottom: 35px;
        }

        h2 { color: var(--brand-dark); text-transform: uppercase; letter-spacing: 2px; margin: 0; font-size: 22px; }

        .add-btn {
            background: var(--brand-dark);
            color: #fff;
            padding: 12px 25px;
            border: none;
            text-transform: uppercase;
            font-weight: 800;
            font-size: 11px;
            letter-spacing: 1.5px;
            cursor: pointer;
            transition: 0.3s;
        }
        .add-btn:hover { background: var(--brand-gold); transform: translateY(-2px); }

        /* Table Design */
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; background: #fdfdfd; padding: 18px; font-size: 11px; color: var(--brand-gray); text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid #eee; }
        td { padding: 18px; border-bottom: 1px solid #f2f2f2; font-size: 14px; color: #333; }
        
        .cat-thumb { width: 70px; height: 70px; object-fit: cover; border-radius: 4px; border: 1px solid #eee; }
        .action-links a { color: #ff4d4d; font-size: 18px; transition: 0.3s; }
        .action-links a:hover { color: var(--brand-dark); }

        /* Modal Center Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.85);
            backdrop-filter: blur(8px);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        
        .modal-box {
            background: #fff;
            width: 100%;
            max-width: 500px;
            padding: 40px;
            border-radius: 2px;
            position: relative;
            animation: modalSlide 0.4s ease;
        }

        @keyframes modalSlide {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .close-modal { position: absolute; top: 20px; right: 20px; font-size: 28px; cursor: pointer; color: var(--brand-dark); }
        
        .form-group { margin-bottom: 25px; }
        .form-group label { display: block; font-size: 11px; font-weight: 800; text-transform: uppercase; color: var(--brand-gray); margin-bottom: 10px; letter-spacing: 1px; }
        .form-group input { width: 100%; padding: 14px; border: 1px solid #ddd; font-family: inherit; box-sizing: border-box; }
        
        .submit-btn {
            width: 100%;
            padding: 16px;
            background: var(--brand-gold);
            color: #fff;
            border: none;
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 2px;
            cursor: pointer;
            transition: 0.3s;
        }
        .submit-btn:hover { background: var(--brand-dark); }

        @media (max-width: 768px) {
            body { padding: 20px; }
            .admin-wrapper { padding: 20px; }
            .header-section { flex-direction: column; gap: 15px; text-align: center; }
            .modal-box { width: 90%; padding: 25px; }
        }
    </style>
</head>
<body>

<div class="admin-wrapper">
    <div class="header-section">
        <h2><i class="fas fa-th-large"></i> Product Categories</h2>
        <button class="add-btn" onclick="toggleModal(true)">+ New Category</button>
    </div>

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Category Name</th>
                <th>Date Added</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = $conn->query("SELECT * FROM categories ORDER BY id DESC");
            if ($res->num_rows > 0) {
                while($row = $res->fetch_assoc()):
            ?>
            <tr>
                <td><img src="../uploads/category/<?php echo $row['category_image']; ?>" class="cat-thumb"></td>
                <td style="font-weight: 600;"><?php echo htmlspecialchars($row['category_name']); ?></td>
                <td style="color: #888; font-size: 12px;"><?php echo date('d M, Y', strtotime($row['created_at'])); ?></td>
                <td class="action-links">
                    <a href="manage-categories.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this category?')">
                        <i class="fas fa-trash-alt"></i>
                    </a>
                </td>
            </tr>
            <?php endwhile; } else { ?>
            <tr><td colspan="4" style="text-align:center; padding: 50px; color: #aaa;">No categories found. Click "New Category" to begin.</td></tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<div class="modal-overlay" id="catModal">
    <div class="modal-box">
        <span class="close-modal" onclick="toggleModal(false)">&times;</span>
        <h2 style="margin-bottom: 30px;">Add New Category</h2>
        
        <form action="manage-categories.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Category Name</label>
                <input type="text" name="cat_name" placeholder="e.g. Charcoal Louvers" required>
            </div>
            
            <div class="form-group">
                <label>Category Image</label>
                <input type="file" name="cat_img" accept="image/*" required>
            </div>

            <input type="hidden" name="add_category" value="1">
            <button type="submit" class="submit-btn">Save Category</button>
        </form>
    </div>
</div>

<script>
    function toggleModal(show) {
        const modal = document.getElementById('catModal');
        modal.style.display = show ? 'flex' : 'none';
    }

    // Close modal if user clicks on overlay
    window.onclick = function(event) {
        const modal = document.getElementById('catModal');
        if (event.target == modal) {
            toggleModal(false);
        }
    }
</script>

</body>
</html>