<?php 
include 'navbar.php'; 
include 'config/db.php'; 

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) { 
    header("Location: login"); 
    exit(); 
}

$u_id = $_SESSION['user_id'];
$res = $conn->query("SELECT * FROM users WHERE id = $u_id");
$user = $res->fetch_assoc();

// Get Order Count for Stats
$order_res = $conn->query("SELECT COUNT(id) as total FROM orders WHERE user_details LIKE '%\"name\":\"".$user['full_name']."\"%'");
$order_count = $order_res->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Luxury Dashboard | Vrikaya</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root { --v-gold: #AA864C; --v-dark: #1B1B1B; --v-white: #FFFFFF; --v-gray: #f9f9f9; }
        body { font-family: 'Montserrat', sans-serif; background-color: var(--v-gray); overflow-x: hidden !important; }

        /* --- PROFILE HEADER --- */
        .profile-hero {
            background: var(--v-dark);
            padding: 80px 0 140px;
            color: #fff;
            text-align: center;
            position: relative;
        }

        .user-big-avatar {
            width: 120px;
            height: 120px;
            background: var(--v-gold);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
            font-weight: 900;
            margin: 0 auto 20px;
            border: 5px solid rgba(255,255,255,0.1);
        }

        /* --- DASHBOARD CARDS --- */
        .dashboard-container { margin-top: -80px; position: relative; z-index: 10; padding-bottom: 80px; }
        
        .profile-card {
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            border: 1px solid #eee;
            height: 100%;
            box-shadow: 0 15px 45px rgba(0,0,0,0.05);
        }

        .stat-box {
            background: var(--v-gray);
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            border-left: 4px solid var(--v-gold);
        }

        .stat-box h3 { font-weight: 900; font-size: 28px; margin: 0; color: var(--v-dark); }
        .stat-box span { font-size: 10px; font-weight: 800; text-transform: uppercase; color: #888; letter-spacing: 1px; }

        .info-row { display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #f2f2f2; }
        .info-row:last-child { border: none; }
        .info-label { font-size: 11px; font-weight: 800; text-transform: uppercase; color: #aaa; }
        .info-value { font-weight: 700; color: var(--v-dark); font-size: 14px; }

        /* --- ACTION BUTTONS --- */
        .action-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 18px 25px;
            background: #fff;
            border: 1px solid #eee;
            text-decoration: none;
            color: var(--v-dark);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
            margin-bottom: 15px;
            border-radius: 12px;
            transition: 0.3s;
        }

        .action-link:hover {
            border-color: var(--v-gold);
            background: var(--v-gold);
            color: #fff;
            transform: translateX(10px);
        }

        .logout-btn { background: #fee; color: #c0392b; border-color: #fcc; }
        .logout-btn:hover { background: #c0392b; border-color: #c0392b; }

        @media (max-width: 768px) {
            .profile-hero { padding: 60px 0 100px; }
            .dashboard-container { margin-top: -50px; }
            .profile-card { padding: 25px; }
        }
    </style>
</head>
<body>

    <section class="profile-hero">
        <div class="container" data-aos="fade-down">
            <div class="user-big-avatar">
                <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
            </div>
            <h2 class="fw-900 text-uppercase tracking-tighter">Welcome, <?php echo $user['full_name']; ?></h2>
            <p class="small opacity-50 text-uppercase tracking-widest">Premium Member since <?php echo date('M Y', strtotime($user['created_at'])); ?></p>
        </div>
    </section>

    <div class="container dashboard-container">
        <div class="row g-4">
            <div class="col-lg-7" data-aos="fade-right">
                <div class="profile-card">
                    <h5 class="fw-800 text-uppercase mb-4" style="letter-spacing: 2px;"><i class="fas fa-user-shield me-2 text-gold"></i> Account Details</h5>
                    
                    <div class="row mb-4">
                        <div class="col-6">
                            <div class="stat-box">
                                <h3><?php echo $order_count; ?></h3>
                                <span>Total Orders</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <h3>Active</h3>
                                <span>Membership</span>
                            </div>
                        </div>
                    </div>

                    <div class="info-row">
                        <span class="info-label">Full Name</span>
                        <span class="info-value"><?php echo $user['full_name']; ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Username</span>
                        <span class="info-value">@<?php echo $user['username']; ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Contact</span>
                        <span class="info-value">+91 <?php echo $user['contact_number']; ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email Address</span>
                        <span class="info-value"><?php echo $user['username']; ?>@vrikaya.com</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-5" data-aos="fade-left">
                <div class="profile-card">
                    <h5 class="fw-800 text-uppercase mb-4" style="letter-spacing: 2px;"><i class="fas fa-th-large me-2"></i> Quick Actions</h5>
                    
                    <a href="cart" class="action-link">
                        <i class="fas fa-shopping-bag"></i> View My Bag
                    </a>
                    <a href="orders" class="action-link">
                        <i class="fas fa-box-open"></i> Track My Orders
                    </a>
                    <a href="edit-profile" class="action-link">
                        <i class="fas fa-pen-nib"></i> Edit Account Info
                    </a>
                    <a href="gallery" class="action-link">
                        <i class="fas fa-heart"></i> Saved Inspirations
                    </a>
                    <a href="logout" class="action-link logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Secure Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1200, once: true });
    </script>
</body>
</html>