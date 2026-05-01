<?php
include '../config/db.php';

// 1. AJAX LOGIC: SAVE OR UPDATE PRODUCT
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajax_action'])) {
    $action = $_POST['ajax_action'];
    $p_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $cat_id = intval($_POST['category_id']);
    $mrp = floatval($_POST['mrp']);
    $mrp_sqft = mysqli_real_escape_string($conn, $_POST['mrp_sqft']);
    $min_qty = mysqli_real_escape_string($conn, $_POST['min_order_qty']);
    $thick = mysqli_real_escape_string($conn, $_POST['thickness']);
    $len = mysqli_real_escape_string($conn, $_POST['length']);
    $bre = mysqli_real_escape_string($conn, $_POST['breadth']);
    $s_desc = mysqli_real_escape_string($conn, $_POST['short_desc']);
    $l_desc = mysqli_real_escape_string($conn, $_POST['long_desc']);

    $target_dir = "../uploads/products-image/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);

    $final_images = [];

    // If Editing, handle existing images
    if ($action == 'update_product') {
        $pid = intval($_POST['product_id']);
        if(isset($_POST['existing_images'])) {
            $final_images = $_POST['existing_images']; // These are the ones user kept
        }
    }

    // Handle New Image Uploads
    if (isset($_FILES['prod_imgs'])) {
        foreach ($_FILES['prod_imgs']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['prod_imgs']['error'][$key] == 0) {
                $file_name = time() . "_" . basename($_FILES['prod_imgs']['name'][$key]);
                if (move_uploaded_file($tmp_name, $target_dir . $file_name)) {
                    $final_images[] = $file_name;
                }
            }
        }
    }

    $imgs_json = json_encode($final_images);

    if ($action == 'save_product') {
        $sql = "INSERT INTO products (category_id, product_name, mrp, mrp_sqft, min_order_qty, thickness, length, breadth, short_desc, long_desc, images) 
                VALUES ($cat_id, '$p_name', $mrp, '$mrp_sqft', '$min_qty', '$thick', '$len', '$bre', '$s_desc', '$l_desc', '$imgs_json')";
    } else {
        $sql = "UPDATE products SET category_id=$cat_id, product_name='$p_name', mrp=$mrp, mrp_sqft='$mrp_sqft', min_order_qty='$min_qty', 
                thickness='$thick', length='$len', breadth='$bre', short_desc='$s_desc', long_desc='$l_desc', images='$imgs_json' WHERE id=$pid";
    }
    
    if ($conn->query($sql)) echo "Success"; else echo "Error: " . $conn->error;
    exit();
}

// 2. HANDLE DELETE
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $res = $conn->query("SELECT images FROM products WHERE id = $id");
    $data = $res->fetch_assoc();
    if($data) {
        $images = json_decode($data['images'], true);
        if(is_array($images)) foreach($images as $img) { $path = "../uploads/products-image/".$img; if(file_exists($path)) unlink($path); }
    }
    $conn->query("DELETE FROM products WHERE id = $id");
    header("Location: manage_products.php"); exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Dashboard | Vrikaya</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root { --v-dark: #1B1B1B; --v-gold: #AA864C; --v-bg: #F8F9FA; }
        body { font-family: 'Montserrat', sans-serif; background: var(--v-bg); margin: 0; padding: 40px; }
        
        .dashboard-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; border-bottom: 2px solid var(--v-gold); padding-bottom: 20px; }
        .dashboard-header h2 { text-transform: uppercase; letter-spacing: 3px; font-weight: 800; color: var(--v-dark); margin: 0; }
        
        .btn-main { background: var(--v-dark); color: #fff; padding: 12px 25px; border: none; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; cursor: pointer; transition: 0.3s; }
        .btn-main:hover { background: var(--v-gold); transform: translateY(-3px); }

        /* PRODUCT BOX GRID */
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px; }
        .product-box { background: #fff; border-radius: 4px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: 0.3s; position: relative; }
        .product-box:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .box-img { height: 200px; width: 100%; object-fit: cover; }
        .box-content { padding: 20px; }
        .box-title { font-weight: 700; font-size: 15px; margin-bottom: 5px; color: var(--v-dark); text-transform: uppercase; }
        .box-cat { font-size: 11px; color: var(--v-gold); font-weight: 700; margin-bottom: 10px; }
        .box-price { font-size: 18px; font-weight: 800; color: var(--v-dark); }
        .box-actions { position: absolute; top: 10px; right: 10px; display: flex; gap: 8px; }
        .action-icon { width: 35px; height: 35px; background: rgba(255,255,255,0.9); border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none; font-size: 14px; transition: 0.3s; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .edit-icon { color: #2ecc71; } .del-icon { color: #e74c3c; }
        .action-icon:hover { background: var(--v-dark); color: #fff; }

        /* MODAL */
        .modal-overlay { display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.9); z-index:9999; justify-content:center; align-items:center; padding: 20px; box-sizing: border-box; }
        .modal-box { background: #fff; width: 100%; max-width: 900px; max-height: 90vh; display: flex; flex-direction: column; border-radius: 4px; overflow: hidden; }
        .modal-body { padding: 40px; overflow-y: auto; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group label { display: block; font-size: 10px; font-weight: 800; text-transform: uppercase; margin-bottom: 8px; letter-spacing: 1px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #ddd; font-family: inherit; box-sizing: border-box; }

        /* IMAGE EDITING AREA */
        .image-manager { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px; }
        .img-edit-card { width: 100px; height: 100px; position: relative; border-radius: 4px; border: 2px solid #eee; }
        .img-edit-card img { width: 100%; height: 100%; object-fit: cover; }
        .img-remove { position: absolute; top: -5px; right: -5px; background: #e74c3c; color: #fff; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 10px; cursor: pointer; border: 2px solid #fff; }

        #uploadProgress { display: none; margin-top: 20px; }
        .progress-bar { height: 6px; background: var(--v-gold); width: 0%; transition: 0.3s; }
    </style>
</head>
<body>

<div class="dashboard-header" data-aos="fade-down">
    <h2><i class="fas fa-warehouse"></i> Inventory</h2>
    <button class="btn-main" onclick="openAddModal()">+ Add Product</button>
</div>

<div class="product-grid">
    <?php
    $res = $conn->query("SELECT p.*, c.category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
    while($row = $res->fetch_assoc()):
        $imgs = json_decode($row['images'], true);
        $thumb = (!empty($imgs)) ? $imgs[0] : 'no-image.jpg';
    ?>
    <div class="product-box" data-aos="fade-up">
        <div class="box-actions">
            <a href="javascript:void(0)" class="action-icon edit-icon" onclick='openEditModal(<?php echo json_encode($row); ?>)'><i class="fas fa-edit"></i></a>
            <a href="manage_products.php?delete=<?php echo $row['id']; ?>" class="action-icon del-icon" onclick="return confirm('Delete permanently?')"><i class="fas fa-trash"></i></a>
        </div>
        <img src="../uploads/products-image/<?php echo $thumb; ?>" class="box-img">
        <div class="box-content">
            <div class="box-cat"><?php echo $row['category_name']; ?></div>
            <div class="box-title"><?php echo $row['product_name']; ?></div>
            <div class="box-price">₹<?php echo number_format($row['mrp'], 2); ?></div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<div class="modal-overlay" id="productModal">
    <div class="modal-box">
        <div class="modal-body">
            <h3 id="modalTitle" style="text-transform: uppercase; letter-spacing: 2px; margin-bottom: 30px;">Add Product</h3>
            <form id="productForm">
                <input type="hidden" name="ajax_action" id="formAction" value="save_product">
                <input type="hidden" name="product_id" id="edit_pid">
                
                <div class="form-grid">
                    <div class="form-group" style="grid-column: span 2;">
                        <label>Product Name</label>
                        <input type="text" name="product_name" id="f_name" required>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" id="f_cat" required>
                            <option value="">Select Category</option>
                            <?php $cats = $conn->query("SELECT id, category_name FROM categories");
                            while($c = $cats->fetch_assoc()) echo "<option value='".$c['id']."'>".$c['category_name']."</option>"; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>MRP (Base Price)</label>
                        <input type="number" step="0.01" name="mrp" id="f_mrp" required>
                    </div>
                    <div class="form-group"><label>MRP / Sqft</label><input type="text" name="mrp_sqft" id="f_sqft"></div>
                    <div class="form-group"><label>Min Order Qty</label><input type="text" name="min_order_qty" id="f_qty"></div>
                    <div class="form-group"><label>Thickness</label><input type="text" name="thickness" id="f_thick"></div>
                    <div class="form-group">
                        <label>Dimensions (LxB)</label>
                        <div style="display:flex; gap:10px;"><input type="text" name="length" id="f_len"><input type="text" name="breadth" id="f_bre"></div>
                    </div>
                    
                    <div class="form-group" style="grid-column: span 2;">
                        <label>Current Images (Click X to remove)</label>
                        <div class="image-manager" id="currentImages"></div>
                        <label style="margin-top: 15px;">Add New Images</label>
                        <input type="file" name="prod_imgs[]" multiple accept="image/*">
                    </div>

                    <div class="form-group" style="grid-column: span 2;"><label>Short Description</label><textarea name="short_desc" id="f_sdesc" rows="2"></textarea></div>
                    <div class="form-group" style="grid-column: span 2;"><label>Long Description</label><textarea name="long_desc" id="f_ldesc" rows="4"></textarea></div>
                </div>

                <div id="uploadProgress"><div class="progress-bar" id="pBar"></div><div id="statusText" style="font-size: 11px; text-align: center; margin-top: 5px;"></div></div>
                
                <div style="margin-top: 30px; display: flex; gap: 15px;">
                    <button type="submit" class="btn-main" style="flex: 1; background: var(--v-gold);">Save Changes</button>
                    <button type="button" class="btn-main" onclick="closeModal()" style="flex: 1; background: #eee; color: #333;">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000 });

    function openAddModal() {
        document.getElementById('productForm').reset();
        document.getElementById('modalTitle').innerText = "Add Product";
        document.getElementById('formAction').value = "save_product";
        document.getElementById('currentImages').innerHTML = "";
        document.getElementById('productModal').style.display = 'flex';
    }

    function openEditModal(data) {
        document.getElementById('modalTitle').innerText = "Edit Product";
        document.getElementById('formAction').value = "update_product";
        document.getElementById('edit_pid').value = data.id;
        document.getElementById('f_name').value = data.product_name;
        document.getElementById('f_cat').value = data.category_id;
        document.getElementById('f_mrp').value = data.mrp;
        document.getElementById('f_sqft').value = data.mrp_sqft;
        document.getElementById('f_qty').value = data.min_order_qty;
        document.getElementById('f_thick').value = data.thickness;
        document.getElementById('f_len').value = data.length;
        document.getElementById('f_bre').value = data.breadth;
        document.getElementById('f_sdesc').value = data.short_desc;
        document.getElementById('f_ldesc').value = data.long_desc;

        let imgHtml = "";
        const imgs = JSON.parse(data.images);
        imgs.forEach(img => {
            imgHtml += `<div class="img-edit-card" id="img_${img}">
                <img src="../uploads/products-image/${img}">
                <div class="img-remove" onclick="removeImgRef('${img}')">&times;</div>
                <input type="hidden" name="existing_images[]" value="${img}">
            </div>`;
        });
        document.getElementById('currentImages').innerHTML = imgHtml;
        document.getElementById('productModal').style.display = 'flex';
    }

    function removeImgRef(img) { document.getElementById('img_'+img).remove(); }
    function closeModal() { document.getElementById('productModal').style.display = 'none'; }

    document.getElementById('productForm').onsubmit = function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const xhr = new XMLHttpRequest();
        document.getElementById('uploadProgress').style.display = 'block';

        xhr.upload.addEventListener("progress", function(evt) {
            if (evt.lengthComputable) {
                let percent = Math.round((evt.loaded / evt.total) * 100);
                document.getElementById('pBar').style.width = percent + "%";
                document.getElementById('statusText').innerText = percent + "% Processing";
            }
        });

        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                if(xhr.responseText.trim() === "Success") location.reload(); else alert(xhr.responseText);
            }
        };
        xhr.open("POST", "manage_products.php", true);
        xhr.send(formData);
    };
</script>
</body>
</html>