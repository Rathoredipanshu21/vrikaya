<?php
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $p_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $cat_id = intval($_POST['category_id']);
    $mrp = floatval($_POST['mrp']);
    $mrp_sqft = mysqli_real_escape_string($conn, $_POST['mrp_sqft']);
    $thick = mysqli_real_escape_string($conn, $_POST['thickness']);
    $len = mysqli_real_escape_string($conn, $_POST['length']);
    $bre = mysqli_real_escape_string($conn, $_POST['breadth']);
    $s_desc = mysqli_real_escape_string($conn, $_POST['short_desc']);

    $img_names = [];
    $target_dir = "../uploads/products-image/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);

    foreach ($_FILES['prod_imgs']['tmp_name'] as $key => $tmp_name) {
        $file_name = time() . "_" . $_FILES['prod_imgs']['name'][$key];
        if (move_uploaded_file($tmp_name, $target_dir . $file_name)) {
            $img_names[] = $file_name;
        }
    }

    $imgs_json = json_encode($img_names);
    $sql = "INSERT INTO products (category_id, product_name, mrp, mrp_sqft, thickness, length, breadth, short_desc, images) 
            VALUES ($cat_id, '$p_name', $mrp, '$mrp_sqft', '$thick', '$len', '$bre', '$s_desc', '$imgs_json')";
    
    if ($conn->query($sql)) echo "Success";
}
?>