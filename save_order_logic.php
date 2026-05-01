<?php
include 'config/db.php';

// Ensure session is active
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

// Set plain text header for AJAX response
header('Content-Type: text/plain');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['cart'])) {
    
    // 1. Prepare User Details JSON
    $user_info = [
        'name' => mysqli_real_escape_string($conn, $_POST['name']),
        'contact' => mysqli_real_escape_string($conn, $_POST['contact']),
        'alt_contact' => mysqli_real_escape_string($conn, $_POST['alt_contact']),
        'house_no' => mysqli_real_escape_string($conn, $_POST['house_no']),
        'area' => mysqli_real_escape_string($conn, $_POST['area']),
        'district' => mysqli_real_escape_string($conn, $_POST['district']),
        'state' => mysqli_real_escape_string($conn, $_POST['state']),
        'pincode' => mysqli_real_escape_string($conn, $_POST['pincode'])
    ];
    
    // Save address in session for guest persistence
    $_SESSION['last_order_info'] = $user_info;
    $user_json = json_encode($user_info);

    // 2. Prepare Detailed Cart JSON (Saving snapshots of price/name)
    $full_cart_details = [];
    $calculated_subtotal = 0;

    foreach ($_SESSION['cart'] as $p_id => $qty) {
        $res = $conn->query("SELECT product_name, mrp FROM products WHERE id = $p_id");
        if ($row = $res->fetch_assoc()) {
            $item_total = $row['mrp'] * $qty;
            $calculated_subtotal += $item_total;
            
            $full_cart_details[] = [
                'product_id' => $p_id,
                'name' => $row['product_name'],
                'price_per_unit' => $row['mrp'],
                'qty' => $qty,
                'total' => $item_total
            ];
        }
    }
    $cart_json = json_encode($full_cart_details);

    // 3. Final Financials
    $discount = isset($_SESSION['discount']) ? floatval($_SESSION['discount']) : 0;
    $shipping = floatval($_POST['shipping_amt'] ?? 99); // Default 99 if not sent
    $final_total = ($calculated_subtotal + $shipping) - $discount;

    $method = mysqli_real_escape_string($conn, $_POST['method']);
    $pay_id = mysqli_real_escape_string($conn, $_POST['pay_id']);

    // 4. Database Insertion
    $sql = "INSERT INTO orders (user_details, cart_details, subtotal, discount, shipping, final_amount, payment_method, payment_id) 
            VALUES ('$user_json', '$cart_json', $calculated_subtotal, $discount, $shipping, $final_total, '$method', '$pay_id')";

    if ($conn->query($sql)) {
        // Clear session data only after successful DB entry
        unset($_SESSION['cart']); 
        unset($_SESSION['discount']);
        unset($_SESSION['applied_coupon']);
        echo 'success';
    } else {
        // If DB fails, send the error back to help debug
        echo "Database Error: " . $conn->error;
    }
} else {
    echo "Empty Cart or Invalid Request";
}
?>