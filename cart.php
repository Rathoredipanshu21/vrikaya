<?php 
include 'config/db.php'; 
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// --- COUPON LOGIC START ---
if(!isset($_SESSION['discount'])) { $_SESSION['discount'] = 0; $_SESSION['applied_coupon'] = ''; }

// AJAX: Apply Coupon
if(isset($_POST['apply_coupon_ajax'])) {
    $code = mysqli_real_escape_string($conn, $_POST['coupon_code']);
    $today = date('Y-m-d'); // Current Indian Date (Server Time)
    
    $query = "SELECT * FROM coupons WHERE coupon_code = '$code' LIMIT 1";
    $res = $conn->query($query);
    
    if($res->num_rows > 0) {
        $data = $res->fetch_assoc();
        // Date range validation
        if($today < $data['valid_from'] || $today > $data['valid_to']) {
            echo "expired";
        } else {
            $_SESSION['discount'] = $data['discount_amount'];
            $_SESSION['applied_coupon'] = $code;
            echo $data['discount_amount'];
        }
    } else {
        echo "invalid";
    }
    exit();
}
// --- COUPON LOGIC END ---

// 1. AJAX HANDLER: Update Quantity
if(isset($_POST['update_cart_ajax'])) {
    $p_id = intval($_POST['p_id']);
    $new_qty = intval($_POST['new_qty']);
    if($new_qty > 0) {
        $_SESSION['cart'][$p_id] = $new_qty;
    } else {
        unset($_SESSION['cart'][$p_id]);
    }
    exit();
}

// 2. FETCH SHIPPING CHARGE
$ship_res = $conn->query("SELECT amount FROM shipping_rates LIMIT 1");
$shipping_charge = ($ship_res->num_rows > 0) ? $ship_res->fetch_assoc()['amount'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Vrikaya Luxury</title>
           <link rel="icon" type="image/png" href="Assets/logo.png">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    <style>
        :root { --v-gold: #AA864C; --v-dark: #1B1B1B; --v-light-gold: #fdfaf5; --v-success: #27ae60; }
        body { font-family: 'Montserrat', sans-serif; background: #fff; overflow-x: hidden; color: var(--v-dark); }
        
        /* --- MULTI-STEP PROGRESS HEADER --- */
        .checkout-steps {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 0;
            background: #fff;
            gap: 20px;
        }
        .step-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #bdc3c7;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
        }
        .step-item.active { color: #AA864C; }
        .step-item.active::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 0;
            width: 100%;
            height: 3px;
            background: #AA864C;
        }
        .step-divider {
            width: 80px;
            height: 1px;
            border-top: 2px dashed #eee;
        }

        /* --- REWARD ALERT --- */
        .reward-alert {
            background: #f9fff9;
            border: 1px solid #d4efdf;
            padding: 15px 25px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 40px;
        }
        .reward-icon {
            background: #f1c40f;
            color: #fff;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }
        .reward-alert span {
            color: #1e8449;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* --- PRODUCT CARDS --- */
        .cart-card {
            border: 1px solid #f0f0f0;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            background: #fff;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .cart-card:hover { box-shadow: 0 10px 30px rgba(0,0,0,0.04); border-color: var(--v-gold); }
        
        .p-img-wrap {
            width: 130px;
            height: 130px;
            border-radius: 20px;
            overflow: hidden;
            flex-shrink: 0;
        }
        .p-img-wrap img { width: 100%; height: 100%; object-fit: cover; }

        .p-details { flex-grow: 1; }
        .p-details h4 { font-size: 14px; font-weight: 800; text-transform: uppercase; margin-bottom: 5px; color: var(--v-dark); }
        .p-meta { font-size: 11px; color: #999; font-weight: 600; margin-bottom: 10px; display: block; }

        /* QTY SELECTOR */
        .qty-wrap {
            display: flex;
            align-items: center;
            border: 1px solid #eee;
            border-radius: 5px;
            width: fit-content;
        }
        .qty-btn { border: none; background: none; padding: 5px 15px; font-weight: 800; cursor: pointer; }
        .qty-val { width: 40px; text-align: center; font-weight: 700; border-left: 1px solid #eee; border-right: 1px solid #eee; }

        /* SUMMARY BOX */
        .price-details-card {
            background: #fff;
            border: 1px solid #f0f0f0;
            border-radius: 15px;
            padding: 30px;
            position: sticky;
            top: 120px;
        }
        .price-details-card h3 {
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #999;
            margin-bottom: 25px;
            border-bottom: 1px solid #f5f5f5;
            padding-bottom: 15px;
        }
        .price-row { display: flex; justify-content: space-between; margin-bottom: 15px; font-weight: 600; font-size: 14px; }
        .total-row { border-top: 1px dashed #ddd; margin-top: 20px; padding-top: 20px; font-size: 20px; font-weight: 800; }

        .checkout-cta {
            width: 100%;
            background: var(--v-dark);
            color: #fff;
            border: none;
            padding: 18px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 30px;
            transition: 0.3s;
        }
        .checkout-cta:hover { background: var(--v-gold); }

        /* --- COUPON STYLE --- */
        .coupon-box {
            background: #fdfaf5;
            border: 1px dashed var(--v-gold);
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
        }
        .coupon-input-group { display: flex; gap: 10px; margin-top: 10px; }
        .coupon-input { 
            flex-grow: 1; border: 1px solid #ddd; padding: 8px 12px; 
            font-size: 12px; text-transform: uppercase; font-weight: 700; 
        }
        .coupon-btn { 
            background: var(--v-dark); color: #fff; border: none; padding: 0 15px; 
            font-size: 10px; font-weight: 800; text-transform: uppercase; 
        }
        #coupon-msg { font-size: 10px; font-weight: 700; margin-top: 8px; display: block; }

        @media (max-width: 991px) {
            .checkout-steps { gap: 5px; padding: 20px 10px; }
            .step-divider { width: 30px; }
            .step-item { font-size: 10px; }
            .cart-card { flex-direction: column; text-align: center; }
            .qty-wrap { margin: 10px auto; }
            .p-img-wrap { width: 100%; height: 200px; }
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>
<?php include 'CTA.php'; ?>
<div class="checkout-steps" data-aos="fade-down">
    <div class="step-item active"><i class="fas fa-shopping-bag"></i> Cart</div>
    <div class="step-divider"></div>
    <div class="step-item">Checkout</div>
    <div class="step-divider"></div>
    <div class="step-item">Payment</div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        
        <?php if(!empty($_SESSION['cart'])): ?>
        <div class="col-lg-8">
            
            <div class="reward-alert" data-aos="fade-right">
                <div class="reward-icon"><i class="fas fa-gift"></i></div>
                <span>You are getting 10% reward points on this order</span>
            </div>

            <div class="cart-scroll-area">
                <?php 
                $subtotal = 0;
                foreach($_SESSION['cart'] as $id => $qty):
                    $res = $conn->query("SELECT * FROM products WHERE id = $id");
                    $product = $res->fetch_assoc();
                    $imgs = json_decode($product['images'], true);
                    $item_total = $product['mrp'] * $qty;
                    $subtotal += $item_total;
                ?>
                <div class="cart-card" data-aos="fade-up">
                    <div class="p-img-wrap">
                        <img src="uploads/products-image/<?php echo $imgs[0]; ?>">
                    </div>
                    <div class="p-details">
                        <span class="p-meta">Thickness: <?php echo $product['thickness']; ?></span>
                        <h4><?php echo $product['product_name']; ?></h4>
                        <div class="d-flex align-items-center gap-3 mt-2">
                            <span style="font-weight: 800; color: var(--v-gold);">₹<?php echo number_format($product['mrp'], 2); ?></span>
                            <span class="text-muted" style="font-size: 12px;">/ Unit</span>
                        </div>
                        <div class="qty-wrap mt-3">
                            <button class="qty-btn" onclick="updateQty(<?php echo $id; ?>, 'down')">-</button>
                            <div class="qty-val" id="qty_<?php echo $id; ?>"><?php echo $qty; ?></div>
                            <button class="qty-btn" onclick="updateQty(<?php echo $id; ?>, 'up')">+</button>
                        </div>
                    </div>
                    <div class="text-lg-end">
                        <div style="font-size: 20px; font-weight: 800;">₹<?php echo number_format($item_total, 2); ?></div>
                        <a href="product_details?id=<?php echo $id; ?>&remove=1" style="color: #c0392b; font-size: 10px; font-weight: 800; text-decoration: none; text-transform: uppercase; letter-spacing: 1px;">Remove</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="coupon-box" data-aos="fade-left">
                <label style="font-size: 11px; font-weight: 800; text-transform: uppercase;"><i class="fas fa-ticket-alt me-2"></i> Apply Coupon</label>
                <div class="coupon-input-group">
                    <input type="text" id="coupon_code" class="coupon-input" placeholder="Enter Code" value="<?php echo $_SESSION['applied_coupon']; ?>">
                    <button class="coupon-btn" onclick="applyCoupon()">Apply</button>
                </div>
                <span id="coupon-msg"></span>
            </div>

            <div class="price-details-card" data-aos="fade-left">
                <h3>Price Details</h3>
                <div class="price-row">
                    <span class="text-muted">Bag Total</span>
                    <span>₹<?php echo number_format($subtotal, 2); ?></span>
                </div>
                <div class="price-row">
                    <span class="text-muted">Delivery Charges</span>
                    <span style="color: var(--v-success);">₹<?php echo number_format($shipping_charge, 2); ?></span>
                </div>
                <div class="price-row">
                    <span class="text-muted">Coupon Discount</span>
                    <span style="color: var(--v-success);">- ₹<?php echo number_format($_SESSION['discount'], 2); ?></span>
                </div>
                
                <div class="total-row">
                    <span>Order Total</span>
                    <span>₹<?php echo number_format($subtotal + $shipping_charge - $_SESSION['discount'], 2); ?></span>
                </div>

                <button class="checkout-cta" onclick="location.href='checkout'">Proceed to Checkout</button>                
                <div class="mt-4 text-center">
                    <p style="font-size: 10px; color: #bbb; text-transform: uppercase; font-weight: 700; letter-spacing: 1px;">Secure Payments</p>
                    <img src="https://upload.wikimedia.org/wikipedia/commons/8/89/Razorpay_logo.svg" style="height: 18px; filter: grayscale(1); opacity: 0.5;">
                </div>
            </div>
        </div>

        <?php else: ?>
        <div class="col-12 text-center py-5">
            <i class="fas fa-shopping-bag fa-5x mb-4" style="color: #f1f1f1;"></i>
            <h2 style="font-weight: 800; letter-spacing: 2px;">YOUR BAG IS EMPTY</h2>
            <p class="text-muted">Luxury awaits. Start adding items to your bag.</p>
            <a href="products" class="btn btn-dark rounded-0 px-5 py-3 mt-3">Continue Shopping</a>
        </div>
        <?php endif; ?>

    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });

    function applyCoupon() {
        let code = document.getElementById('coupon_code').value;
        if(!code) return;

        const xhr = new XMLHttpRequest();
        xhr.open("POST", "cart", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                let res = xhr.responseText.trim();
                let msg = document.getElementById('coupon-msg');
                
                if(res === "invalid") {
                    msg.innerHTML = "❌ INVALID COUPON CODE";
                    msg.style.color = "red";
                } else if(res === "expired") {
                    msg.innerHTML = "⚠️ COUPON EXPIRED";
                    msg.style.color = "orange";
                } else {
                    msg.innerHTML = "✅ COUPON APPLIED! SAVED ₹" + res;
                    msg.style.color = "green";
                    
                    // Celebration Animation
                    confetti({ particleCount: 150, spread: 70, origin: { y: 0.6 } });
                    
                    setTimeout(() => { location.reload(); }, 2000);
                }
            }
        };
        xhr.send("apply_coupon_ajax=1&coupon_code=" + code);
    }

    function updateQty(p_id, direction) {
        let qtyElement = document.getElementById('qty_' + p_id);
        let currentQty = parseInt(qtyElement.innerText);
        let newQty = (direction === 'up') ? currentQty + 1 : currentQty - 1;

        if(newQty < 1) {
            if(!confirm("Remove this item?")) return;
            newQty = 0;
        }

        const xhr = new XMLHttpRequest();
        xhr.open("POST", "cart", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) { location.reload(); }
        };
        xhr.send("update_cart_ajax=1&p_id=" + p_id + "&new_qty=" + newQty);
    }
</script>

<?php include 'footer.php'; ?>
</body>
</html>