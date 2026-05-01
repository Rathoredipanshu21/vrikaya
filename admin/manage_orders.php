<?php
include '../config/db.php';

// 1. UPDATE ORDER STATUS LOGIC
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_order_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['status_value']);
    
    $update_sql = "UPDATE orders SET order_status = '$new_status' WHERE id = $order_id";
    if ($conn->query($update_sql)) {
        echo "Success";
    } else {
        echo "Error: " . $conn->error;
    }
    exit();
}

// 2. DATE FILTER LOGIC
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
$date_filter = "WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date'";

// 3. FETCH DASHBOARD STATS
$stats_res = $conn->query("SELECT COUNT(id) as total_orders, SUM(final_amount) as total_revenue FROM orders $date_filter");
$stats = $stats_res->fetch_assoc();
$pending_res = $conn->query("SELECT COUNT(id) as pending FROM orders $date_filter AND order_status = 'Pending'");
$pending_count = $pending_res->fetch_assoc()['pending'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management | Vrikaya Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --v-gold: #AA864C; --v-dark: #1B1B1B; --v-bg: #F8F9FA; }
        body { font-family: 'Montserrat', sans-serif; background: var(--v-bg); padding: 30px; }
        
        .stat-card { background: #fff; padding: 25px; border-radius: 12px; border: 1px solid #eee; transition: 0.3s; }
        .stat-icon { width: 45px; height: 45px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 15px; }
        .icon-rev { background: #e8f5e9; color: #2e7d32; }
        .icon-ord { background: #e3f2fd; color: #1565c0; }
        .icon-pen { background: #fce4ec; color: #c2185b; }
        .stat-value { font-size: 24px; font-weight: 900; color: var(--v-dark); display: block; }

        .order-table-card { background: #fff; padding: 30px; border-radius: 12px; border: 1px solid #eee; }
        .order-row { cursor: pointer; transition: 0.2s; border-bottom: 1px solid #f8f8f8; }
        .order-row:hover { background: #fdfaf5; }
        
        .prod-img { width: 70px; height: 70px; border-radius: 8px; object-fit: cover; background: #eee; border: 1px solid #eee; }
        .prod-item { display: flex; align-items: center; gap: 20px; padding: 15px 0; border-bottom: 1px solid #f8f8f8; }

        .modal-header { background: var(--v-dark); color: #fff; }
        .status-badge { font-size: 10px; font-weight: 800; padding: 5px 15px; border-radius: 20px; text-transform: uppercase; }
        
        .status-select { font-size: 12px; font-weight: 700; border-radius: 4px; padding: 10px; border: 1px solid var(--v-gold); background: var(--v-bg); }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="font-weight: 800; text-transform: uppercase; margin: 0;">Business Stats</h2>
        <form class="d-flex gap-2 align-items-center bg-white p-2 rounded shadow-sm">
            <input type="date" name="start_date" class="form-control form-control-sm" value="<?php echo $start_date; ?>">
            <input type="date" name="end_date" class="form-control form-control-sm" value="<?php echo $end_date; ?>">
            <button type="submit" class="btn btn-sm btn-dark px-3">Filter</button>
        </form>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon icon-rev"><i class="fas fa-indian-rupee-sign"></i></div>
                <span class="small fw-bold text-muted text-uppercase">Revenue</span>
                <span class="stat-value">₹<?php echo number_format($stats['total_revenue'] ?: 0); ?></span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon icon-ord"><i class="fas fa-shopping-bag"></i></div>
                <span class="small fw-bold text-muted text-uppercase">Total Orders</span>
                <span class="stat-value"><?php echo $stats['total_orders']; ?></span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon icon-pen"><i class="fas fa-clock"></i></div>
                <span class="small fw-bold text-muted text-uppercase">Pending</span>
                <span class="stat-value"><?php echo $pending_count; ?></span>
            </div>
        </div>
    </div>

    <div class="order-table-card">
        <h5 class="fw-800 text-uppercase mb-4">Order History</h5>
        <table class="table align-middle">
            <thead class="text-muted small text-uppercase">
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = $conn->query("SELECT * FROM orders $date_filter ORDER BY id DESC");
                while($row = $res->fetch_assoc()):
                    $user = json_decode($row['user_details'], true);
                ?>
                <tr class="order-row" onclick='openOrderDetails(<?php echo json_encode($row); ?>)'>
                    <td class="fw-bold">#VRK-<?php echo $row['id']; ?></td>
                    <td><?php echo $user['name']; ?></td>
                    <td class="fw-bold">₹<?php echo number_format($row['final_amount']); ?></td>
                    <td><span class="badge bg-light text-dark border"><?php echo $row['payment_method']; ?></span></td>
                    <td class="text-muted small"><?php echo date('d M, Y', strtotime($row['created_at'])); ?></td>
                    <td><span class="badge bg-warning text-dark status-badge"><?php echo $row['order_status']; ?></span></td>
                    <td class="text-end"><button class="btn btn-sm btn-dark px-3 rounded-0" style="font-size: 10px;">VIEW</button></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="orderModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header border-0 py-3">
                <h5 class="modal-title fw-800" id="m-id">ORDER DETAILS</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" style="max-height: 85vh; overflow-y: auto;">
                
                <div class="row g-4 mb-4">
                    <div class="col-md-6 border-end">
                        <label class="small fw-800 text-muted text-uppercase d-block mb-3 border-bottom pb-2">Shipping Information</label>
                        <p class="mb-1 small">NAME: <b id="m-name"></b></p>
                        <p class="mb-1 small">PHONE: <b id="m-phone"></b></p>
                        <p class="mb-3 small">ADDRESS: <b id="m-addr"></b></p>
                        
                        <label class="small fw-800 text-muted text-uppercase d-block mb-2 mt-4">Update Order Status</label>
                        <input type="hidden" id="current_order_id">
                        <select id="status_updater" class="form-select status-select">
                            <option value="Pending">Pending</option>
                            <option value="Confirmed">Confirmed</option>
                            <option value="Shipped">Shipped</option>
                            <option value="Delivered">Delivered</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                        <button onclick="saveStatus()" class="btn btn-sm btn-dark w-100 mt-2 py-2 fw-bold">SAVE STATUS</button>
                    </div>

                    <div class="col-md-6">
                        <label class="small fw-800 text-muted text-uppercase d-block mb-3 border-bottom pb-2">Payment Details</label>
                        <div class="d-flex justify-content-between mb-2 small"><span>Subtotal:</span><b id="m-sub"></b></div>
                        <div class="d-flex justify-content-between mb-2 small"><span>Shipping:</span><b id="m-ship"></b></div>
                        <div class="d-flex justify-content-between mb-2 small"><span>Discount:</span><b id="m-disc" class="text-success"></b></div>
                        <div class="d-flex justify-content-between pt-3 border-top mt-2">
                            <span class="fw-800">Total Paid:</span>
                            <h4 class="fw-900" style="color:var(--v-gold);" id="m-final"></h4>
                        </div>
                    </div>
                </div>

                <label class="small fw-800 text-muted text-uppercase d-block mb-3 border-bottom pb-2">Purchased Products</label>
                <div id="m-items">
                    </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function openOrderDetails(data) {
        const user = JSON.parse(data.user_details);
        const cart = JSON.parse(data.cart_details);

        document.getElementById('m-id').innerText = 'ORDER #VRK-' + data.id;
        document.getElementById('current_order_id').value = data.id;
        document.getElementById('m-name').innerText = user.name;
        document.getElementById('m-phone').innerText = user.contact;
        document.getElementById('m-addr').innerText = `${user.house_no}, ${user.area}, ${user.district}, ${user.state} - ${user.pincode}`;

        document.getElementById('m-sub').innerText = '₹' + parseFloat(data.subtotal).toLocaleString();
        document.getElementById('m-ship').innerText = '₹' + parseFloat(data.shipping).toLocaleString();
        document.getElementById('m-disc').innerText = '- ₹' + parseFloat(data.discount).toLocaleString();
        document.getElementById('m-final').innerText = '₹' + parseFloat(data.final_amount).toLocaleString();
        
        document.getElementById('status_updater').value = data.order_status;

        let itemsHtml = "";
        cart.forEach(item => {
            let imgName = 'no-image.jpg';
            
            // Handle the case where item.images is a JSON string of an array
            if (item.images) {
                try {
                    // Try parsing in case it's double-encoded or stored as a stringified array
                    let parsedImages = (typeof item.images === 'string') ? JSON.parse(item.images) : item.images;
                    if (Array.isArray(parsedImages) && parsedImages.length > 0) {
                        imgName = parsedImages[0];
                    } else if (typeof parsedImages === 'string' && parsedImages.trim() !== '') {
                        imgName = parsedImages;
                    }
                } catch (e) {
                    // fallback if it's just a plain string already
                    imgName = item.images;
                }
            }

            itemsHtml += `
                <div class="prod-item">
                    <img src="../uploads/products-image/${imgName}" class="prod-img" onerror="this.src='../uploads/products-image/no-image.jpg'">
                    <div class="flex-grow-1">
                        <div class="fw-bold text-uppercase small">${item.name}</div>
                        <div class="text-muted" style="font-size:11px;">Qty: ${item.qty} × ₹${parseFloat(item.price_per_unit).toLocaleString()}</div>
                    </div>
                    <div class="fw-900 text-dark">₹${parseFloat(item.total).toLocaleString()}</div>
                </div>
            `;
        });
        document.getElementById('m-items').innerHTML = itemsHtml;

        new bootstrap.Modal(document.getElementById('orderModal')).show();
    }

    function saveStatus() {
        const oid = document.getElementById('current_order_id').value;
        const val = document.getElementById('status_updater').value;

        const formData = new FormData();
        formData.append('update_order_status', '1');
        formData.append('order_id', oid);
        formData.append('status_value', val);

        fetch('manage_orders.php', { method: 'POST', body: formData })
        .then(res => res.text())
        .then(data => {
            if(data.trim() === 'Success') {
                alert('Status Updated!');
                location.reload();
            } else {
                alert('Update Failed: ' + data);
            }
        });
    }
</script>
</body>
</html>