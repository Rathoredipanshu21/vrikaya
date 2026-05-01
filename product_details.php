<?php 
include 'config/db.php'; 
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// HANDLE ADD TO CART ACTION
if(isset($_POST['add_to_cart_action'])) {
    $p_id = intval($_POST['prod_id']);
    // If cart doesn't exist, create it
    if(!isset($_SESSION['cart'])) { $_SESSION['cart'] = array(); }
    
    // Add product to cart session
    if(isset($_SESSION['cart'][$p_id])) {
        $_SESSION['cart'][$p_id] += 1;
    } else {
        $_SESSION['cart'][$p_id] = 1;
    }
    // Set a flag to show the notification after refresh
    $_SESSION['show_cart_msg'] = true;
    header("Location: product_details?id=".$p_id);
    exit();
}

if(!isset($_GET['id'])) { header("Location: product"); exit(); }
$id = intval($_GET['id']);
$res = $conn->query("SELECT p.*, c.category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = $id");
$product = $res->fetch_assoc();
$images = json_decode($product['images'], true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['product_name']; ?> | Vrikaya</title>
    <link rel="icon" type="image/png" href="Assets/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Montserrat', sans-serif; background: #fff; }
        
        /* LAYOUT: LEFT FIXED, RIGHT SCROLL */
        .details-wrapper { padding: 40px 0; }
        .left-gallery { position: sticky; top: 120px; }
        .main-img-wrap { width: 100%; border: 1px solid #eee; margin-bottom: 15px; }
        .main-img-wrap img { width: 100%; height: auto; display: block; }
        
        .thumb-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; }
        .thumb-box { border: 1px solid #eee; cursor: pointer; transition: 0.3s; }
        .thumb-box:hover { border-color: #AA864C; }
        .thumb-box img { width: 100%; height: 60px; object-fit: cover; }

        .right-content { padding-left: 30px; }
        .cat-tag { color: #AA864C; font-weight: 700; font-size: 12px; text-transform: uppercase; letter-spacing: 2px; }
        .prod-name { font-size: 32px; font-weight: 800; margin: 10px 0; color: #1b1b1b; }
        .prod-price { font-size: 28px; font-weight: 800; color: #AA864C; margin-bottom: 25px; }
        
        .spec-box { background: #f9f9f9; padding: 20px; margin-bottom: 30px; border-radius: 4px; }
        .spec-item { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; font-size: 14px; }
        .spec-item:last-child { border: none; }
        .spec-label { font-weight: 700; color: #555; }

        /* TRUST BADGES */
        .trust-badges { 
            display: grid; 
            grid-template-columns: 1fr 1fr; 
            gap: 15px; 
            margin-top: 30px; 
            padding-top: 30px; 
            border-top: 1px solid #eee; 
        }
        .trust-item { display: flex; align-items: center; gap: 10px; font-size: 12px; font-weight: 600; color: #444; }
        .trust-item i { color: #AA864C; font-size: 16px; }

        .add-to-cart-btn { 
            width: 100%; 
            background: #1B1B1B; 
            color: #fff; 
            border: none; 
            padding: 18px; 
            font-weight: 800; 
            text-transform: uppercase; 
            letter-spacing: 2px; 
            transition: 0.3s; 
            margin-top: 20px;
        }
        .add-to-cart-btn:hover { background: #AA864C; }

        /* NOTIFICATION TWISTER */
        #notification {
            position: fixed; top: 120px; right: 20px; 
            background: #1B1B1B; color: #fff; padding: 15px 25px;
            z-index: 10000; border-left: 5px solid #AA864C;
            display: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            font-weight: 700; text-transform: uppercase; font-size: 12px;
        }

        @media (max-width: 991px) {
            .left-gallery { position: relative; top: 0; margin-bottom: 40px; }
            .right-content { padding-left: 15px; }
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>
<?php include 'CTA.php'; ?>
<div id="notification">Item Added to Cart!</div>

<div class="container details-wrapper">
    <div class="row">
        <div class="col-lg-6">
            <div class="left-gallery">
                <div class="main-img-wrap">
                    <img id="mainImage" src="uploads/products-image/<?php echo $images[0]; ?>" alt="Product">
                </div>
                <div class="thumb-grid">
                    <?php foreach($images as $img): ?>
                    <div class="thumb-box" onclick="changeImage('uploads/products-image/<?php echo $img; ?>')">
                        <img src="uploads/products-image/<?php echo $img; ?>">
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-6 right-content">
            <span class="cat-tag"><?php echo $product['category_name']; ?></span>
            <h1 class="prod-name"><?php echo $product['product_name']; ?></h1>
            <div class="prod-price">₹<?php echo number_format($product['mrp']); ?></div>

            <p class="text-muted" style="line-height: 1.8;"><?php echo $product['short_desc']; ?></p>

            <div class="spec-box">
                <div class="spec-item"><span class="spec-label">Thickness:</span><span><?php echo $product['thickness']; ?></span></div>
                <div class="spec-item"><span class="spec-label">Dimensions:</span><span><?php echo $product['length']." x ".$product['breadth']; ?></span></div>
                <?php if($product['mrp_sqft']): ?>
                <div class="spec-item"><span class="spec-label">Price/Sqft:</span><span><?php echo $product['mrp_sqft']; ?></span></div>
                <?php endif; ?>
                <div class="spec-item"><span class="spec-label">Min Qty:</span><span><?php echo $product['min_order_qty'] ?: '1 Unit'; ?></span></div>
            </div>

            <form action="" method="POST">
                <input type="hidden" name="prod_id" value="<?php echo $product['id']; ?>">
                <button type="submit" name="add_to_cart_action" class="add-to-cart-btn">Add to Cart</button>
            </form>

            <div class="trust-badges">
                <div class="trust-item"><i class="fas fa-certificate"></i> 100% Original Products</div>
                <div class="trust-item"><i class="fas fa-award"></i> Top Brand</div>
                <div class="trust-item"><i class="fas fa-hand-holding-usd"></i> Pay On Delivery</div>
                <div class="trust-item"><i class="fas fa-truck-fast"></i> Safe Delivery by Vrikaya</div>
                <div class="trust-item"><i class="fas fa-rotate-left"></i> 48 hours Replacement</div>
                <div class="trust-item"><i class="fas fa-shield-halved"></i> Secure Packaging</div>
            </div>

            <div class="mt-5">
                <h5 style="font-weight: 800; text-transform: uppercase;">Product Details</h5>
                <hr style="width: 50px; height: 3px; background: #AA864C; opacity: 1;">
                <p style="line-height: 2; font-size: 14px;"><?php echo nl2br($product['long_desc']); ?></p>
            </div>
        </div>
    </div>
</div>

<script>
    function changeImage(src) {
        document.getElementById('mainImage').src = src;
    }

    // Check if we need to show the notification after refresh
    <?php if(isset($_SESSION['show_cart_msg'])): ?>
        window.onload = function() {
            const notify = document.getElementById('notification');
            notify.style.display = 'block';
            setTimeout(() => {
                notify.style.display = 'none';
                // Remove the flag so it doesn't show again on manual refresh
                <?php unset($_SESSION['show_cart_msg']); ?>
            }, 3000);
        };
    <?php endif; ?>
</script>
</body>
</html>