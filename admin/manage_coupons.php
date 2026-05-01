<?php
include '../config/db.php';

// Handle Coupon Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_coupon'])) {
    $code = mysqli_real_escape_string($conn, $_POST['coupon_code']);
    $amount = floatval($_POST['discount_amount']);
    $from = $_POST['valid_from'];
    $to = $_POST['valid_to'];

    $sql = "INSERT INTO coupons (coupon_code, discount_amount, valid_from, valid_to) VALUES ('$code', $amount, '$from', '$to')";
    if ($conn->query($sql)) {
        echo "<script>alert('Coupon Added!'); window.location='manage_coupons.php';</script>";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM coupons WHERE id = $id");
    header("Location: manage_coupons.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Coupons | Vrikaya Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --v-gold: #AA864C; --v-dark: #1B1B1B; }
        body { font-family: 'Montserrat', sans-serif; background: #f8f9fa; padding: 40px; }
        .admin-card { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .btn-gold { background: var(--v-dark); color: #fff; border: none; padding: 10px 25px; text-transform: uppercase; font-weight: 800; font-size: 11px; letter-spacing: 1px; }
        .btn-gold:hover { background: var(--v-gold); color: #fff; }
        table th { text-transform: uppercase; font-size: 11px; letter-spacing: 1px; color: #888; }
    </style>
</head>
<body>

<div class="container admin-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="font-weight: 800; text-transform: uppercase;"><i class="fas fa-ticket-alt me-2"></i> Coupons</h2>
        <button class="btn-gold" data-bs-toggle="modal" data-bs-target="#couponModal">+ Add Coupon</button>
    </div>

    <table class="table align-middle">
        <thead>
            <tr>
                <th>Code</th>
                <th>Discount</th>
                <th>Validity</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $today = date('Y-m-d');
            $res = $conn->query("SELECT * FROM coupons ORDER BY id DESC");
            while($row = $res->fetch_assoc()):
                $status = ($today >= $row['valid_from'] && $today <= $row['valid_to']) ? 
                          '<span class="badge bg-success">Active</span>' : 
                          '<span class="badge bg-danger">Expired</span>';
            ?>
            <tr>
                <td class="fw-bold"><?php echo $row['coupon_code']; ?></td>
                <td>₹<?php echo $row['discount_amount']; ?></td>
                <td class="small"><?php echo $row['valid_from']; ?> to <?php echo $row['valid_to']; ?></td>
                <td><?php echo $status; ?></td>
                <td><a href="?delete=<?php echo $row['id']; ?>" class="text-danger" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="couponModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-0">
            <div class="modal-body p-4">
                <h5 class="fw-bold mb-4">CREATE NEW COUPON</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="small fw-bold">COUPON CODE</label>
                        <input type="text" name="coupon_code" class="form-control rounded-0" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">DISCOUNT AMOUNT (₹)</label>
                        <input type="number" name="discount_amount" class="form-control rounded-0" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="small fw-bold">VALID FROM</label>
                            <input type="date" name="valid_from" class="form-control rounded-0" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="small fw-bold">VALID TO</label>
                            <input type="date" name="valid_to" class="form-control rounded-0" required>
                        </div>
                    </div>
                    <button type="submit" name="add_coupon" class="btn btn-dark w-100 rounded-0 py-3">SAVE COUPON</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>