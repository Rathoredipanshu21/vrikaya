<?php 
include 'config/db.php'; 
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Redirect if cart is empty
if(empty($_SESSION['cart'])) { header("Location: product.php"); exit(); }

// 1. DATA FETCHING & AUTO-FILL LOGIC
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$auto_fill = [
    'name' => '', 'contact' => '', 'alt_contact' => '', 
    'house_no' => '', 'area' => '', 'district' => '', 'state' => '', 'pincode' => ''
];

if($user_id) {
    // Fetch from Database for logged in user
    $addr_res = $conn->query("SELECT * FROM user_addresses WHERE user_id = $user_id AND is_default = 1 LIMIT 1");
    if($addr_res->num_rows > 0) {
        $data = $addr_res->fetch_assoc();
        $auto_fill = [
            'name' => $data['full_name'], 'contact' => $data['contact'], 'alt_contact' => $data['alt_contact'],
            'house_no' => $data['house_no'], 'area' => $data['area'], 'district' => $data['district'], 
            'state' => $data['state'], 'pincode' => $data['pincode']
        ];
    }
} elseif(isset($_SESSION['last_order_info'])) {
    // Fetch from Session for guest user
    $auto_fill = $_SESSION['last_order_info'];
}

// 2. CALCULATE TOTALS
$subtotal = 0;
foreach($_SESSION['cart'] as $id => $qty) {
    $res = $conn->query("SELECT mrp FROM products WHERE id = $id");
    $p = $res->fetch_assoc();
    $subtotal += ($p['mrp'] * $qty);
}
$ship_res = $conn->query("SELECT amount FROM shipping_rates LIMIT 1");
$shipping = ($ship_res->num_rows > 0) ? $ship_res->fetch_assoc()['amount'] : 99;
$discount = isset($_SESSION['discount']) ? $_SESSION['discount'] : 0;
$final_total = $subtotal + $shipping - $discount;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Vrikaya Luxury</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <style>
        :root { --v-gold: #AA864C; --v-dark: #1B1B1B; --v-light-gold: #fdfaf5; }
        body { font-family: 'Montserrat', sans-serif; background: #fff; color: var(--v-dark); overflow-x: hidden; }
        
        /* HEADER PROGRESS */
        .checkout-progress-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 0;
            background: #fff;
            gap: 20px;
        }
        .progress-step {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #bdc3c7;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
            text-decoration: none;
        }
        .progress-step i { font-size: 16px; }
        .progress-step.active { color: var(--v-gold); }
        .progress-step.active::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--v-gold);
        }
        .step-line {
            width: 80px;
            height: 1px;
            border-top: 2px dashed #eee;
        }

        /* AUTH PROMO */
        .auth-banner { background: var(--v-light-gold); border: 1px dashed var(--v-gold); padding: 20px; border-radius: 12px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; }
        .auth-banner h5 { font-size: 14px; font-weight: 800; margin: 0; }
        .auth-btn { background: var(--v-dark); color: #fff; padding: 8px 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; border: none; text-decoration: none; transition: 0.3s; }
        .auth-btn:hover { background: var(--v-gold); }

        /* FORM STYLING */
        .checkout-box { background: #fff; border: 1px solid #eee; border-radius: 15px; padding: 35px; margin-bottom: 25px; }
        .box-title { font-weight: 800; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 25px; font-size: 16px; border-left: 4px solid var(--v-gold); padding-left: 15px; }
        .form-label { font-size: 10px; font-weight: 800; text-transform: uppercase; color: #999; letter-spacing: 1px; }
        .form-control { border-radius: 4px; border: 1px solid #eee; padding: 14px; font-size: 14px; }
        .form-control:focus { border-color: var(--v-gold); box-shadow: none; background: var(--v-light-gold); }

        /* PAYMENT SELECTION */
        .pay-card { border: 2px solid #f8f8f8; padding: 20px; border-radius: 12px; cursor: pointer; transition: 0.3s; display: flex; align-items: center; gap: 15px; margin-bottom: 12px; }
        .pay-card.selected { border-color: var(--v-gold); background: var(--v-light-gold); }
        .pay-card input { display: none; }
        .pay-icon { font-size: 20px; color: var(--v-gold); }

        /* SUMMARY BOX */
        .summary-sticky { position: sticky; top: 120px; background: #fff; border: 1px solid #eee; border-radius: 20px; padding: 35px; box-shadow: 0 20px 50px rgba(0,0,0,0.05); }
        .summary-header { display: flex; align-items: center; gap: 12px; margin-bottom: 30px; }
        .summary-header i { background: var(--v-light-gold); color: var(--v-gold); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px; }
        .summary-header h4 { font-size: 18px; font-weight: 800; text-transform: uppercase; margin: 0; letter-spacing: 1px; }

        .price-line { display: flex; justify-content: space-between; margin-bottom: 18px; font-size: 14px; font-weight: 600; color: #555; }
        .total-line { border-top: 1px dashed #ddd; margin-top: 25px; padding-top: 25px; display: flex; justify-content: space-between; align-items: center; }
        .total-label { font-weight: 800; text-transform: uppercase; font-size: 16px; }
        .total-price { font-size: 26px; font-weight: 900; color: var(--v-gold); }
        
        .purchase-btn { width: 100%; background: var(--v-dark); color: #fff; border: none; padding: 20px; font-weight: 800; text-transform: uppercase; letter-spacing: 3px; margin-top: 30px; border-radius: 5px; transition: 0.4s; }
        .purchase-btn:hover { background: var(--v-gold); transform: translateY(-5px); box-shadow: 0 10px 20px rgba(170, 134, 76, 0.3); }

        #success-msg { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: #fff; z-index: 99999; display: none; flex-direction: column; align-items: center; justify-content: center; text-align: center; }

        @media (max-width: 991px) { 
            .summary-sticky { position: relative; top: 0; margin-top: 30px; }
            .checkout-progress-container { gap: 5px; padding: 20px 10px; }
            .step-line { width: 30px; }
            .progress-step { font-size: 10px; gap: 8px; }
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="checkout-progress-container">
    <a href="cart" class="progress-step"><i class="fas fa-shopping-bag"></i> Cart</a>
    <div class="step-line"></div>
    <div class="progress-step active"><i class="fas fa-map-marker-alt"></i> Checkout</div>
    <div class="step-line"></div>
    <div class="progress-step"><i class="fas fa-credit-card"></i> Payment</div>
</div>

<div id="success-msg">
    <div class="mb-4"><i class="fas fa-check-circle text-success" style="font-size: 100px;"></i></div>
    <h1 style="font-weight: 900; text-transform: uppercase;">Order Confirmed!</h1>
    <p class="text-muted px-4">Your premium selection is being processed.<br>Redirecting you shortly...</p>
</div>

<div class="container pb-5">
    <form id="checkoutForm">
        <div class="row g-4">
            <div class="col-lg-7">
                <?php if(!$user_id): ?>
                <div class="auth-banner">
                    <div>
                        <h5>EXISTING CUSTOMER?</h5>
                        <p class="small text-muted mb-0">Login to use your saved addresses and track orders.</p>
                    </div>
                    <a href="login" class="auth-btn">Login Now</a>
                </div>
                <?php endif; ?>

                <div class="checkout-box">
                    <h4 class="box-title">Shipping Address</h4>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?php echo $auto_fill['name']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile Number</label>
                            <input type="tel" name="contact" class="form-control" value="<?php echo $auto_fill['contact']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Alternate Number</label>
                            <input type="tel" name="alt_contact" class="form-control" value="<?php echo $auto_fill['alt_contact']; ?>">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Flat / House / Apartment No.</label>
                            <input type="text" name="house_no" class="form-control" value="<?php echo $auto_fill['house_no']; ?>" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Area / Street / Sector</label>
                            <textarea name="area" class="form-control" rows="2" required><?php echo $auto_fill['area']; ?></textarea>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">District</label>
                            <input type="text" name="district" class="form-control" value="<?php echo $auto_fill['district']; ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">State</label>
                            <input type="text" name="state" class="form-control" value="<?php echo $auto_fill['state']; ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Pincode</label>
                            <input type="number" name="pincode" class="form-control" value="<?php echo $auto_fill['pincode']; ?>" required>
                        </div>
                    </div>
                </div>

                <div class="checkout-box">
                    <h4 class="box-title">Payment Method</h4>
                    <label class="pay-card selected" onclick="selPay(this)">
                        <input type="radio" name="pay_method" value="COD" checked>
                        <div class="pay-icon"><i class="fas fa-truck-loading"></i></div>
                        <div>
                            <div style="font-weight: 800; font-size: 13px;">CASH ON DELIVERY</div>
                            <div class="small text-muted">Pay at your doorstep</div>
                        </div>
                    </label>
                    <label class="pay-card" onclick="selPay(this)">
                        <input type="radio" name="pay_method" value="Online">
                        <div class="pay-icon"><i class="fas fa-shield-alt"></i></div>
                        <div>
                            <div style="font-weight: 800; font-size: 13px;">ONLINE PAYMENT</div>
                            <div class="small text-muted">Secure Razorpay (UPI, Cards)</div>
                        </div>
                    </label>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="summary-sticky">
                    <div class="summary-header">
                        <i class="fas fa-shopping-bag"></i>
                        <h4>Your Order</h4>
                    </div>

                    <div class="price-line">
                        <span>Items Subtotal</span>
                        <span>₹<?php echo number_format($subtotal); ?></span>
                    </div>
                    <div class="price-line">
                        <span>Delivery Charges</span>
                        <span class="text-success">+ ₹<?php echo number_format($shipping); ?></span>
                    </div>
                    <?php if($discount > 0): ?>
                    <div class="price-line">
                        <span>Coupon Savings</span>
                        <span class="text-success">- ₹<?php echo number_format($discount); ?></span>
                    </div>
                    <?php endif; ?>

                    <div class="total-line">
                        <span class="total-label">Total Payable</span>
                        <span class="total-price">₹<?php echo number_format($final_total); ?></span>
                    </div>

                    <button type="submit" class="purchase-btn">Complete Purchase</button>
                    
                    <div class="text-center mt-4 pt-3" style="border-top: 1px solid #f9f9f9;">
                        <span class="small text-muted text-uppercase" style="letter-spacing: 1px; font-size: 9px; font-weight: 800;">
                            <i class="fas fa-lock me-1"></i> SSL Encrypted Checkout
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    function selPay(el) {
        document.querySelectorAll('.pay-card').forEach(c => c.classList.remove('selected'));
        el.classList.add('selected');
    }

    document.getElementById('checkoutForm').onsubmit = function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const method = formData.get('pay_method');

        if(method === 'COD') {
            submitOrder('COD', 'COD_TID_NA');
        } else {
            var options = {
                "key": "rzp_test_9pW5nP82d6jtnl", 
                "amount": <?php echo ($final_total * 100); ?>, 
                "currency": "INR",
                "name": "Vrikaya Luxury",
                "handler": function (response){
                    submitOrder('Online', response.razorpay_payment_id);
                },
                "theme": { "color": "#AA864C" }
            };
            var rzp = new Razorpay(options);
            rzp.open();
        }
    };

    function submitOrder(method, payId) {
        const formData = new FormData(document.getElementById('checkoutForm'));
        formData.append('pay_id', payId);
        formData.append('method', method);
        formData.append('final_amount', <?php echo $final_total; ?>);

        fetch('save_order_logic.php', { method: 'POST', body: formData })
        .then(res => res.text())
        .then(data => {
            if(data.trim() === 'success') {
                confetti({ particleCount: 150, spread: 70, origin: { y: 0.6 } });
                document.getElementById('success-msg').style.display = 'flex';
                setTimeout(() => { window.location.href = 'index'; }, 3000);
            } else {
                alert('Error: ' + data);
            }
        });
    }
</script>

<?php include 'footer.php'; ?>
</body>
</html>