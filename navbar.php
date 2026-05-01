<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Determine Current Page for Active List
$current_page = basename($_SERVER['PHP_SELF'], ".php");

// Calculate total items in cart
$cart_count = 0;
if(isset($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $qty) {
        $cart_count += $qty;
    }
}

// User Logic: Get first character
$user_initial = "";
if(isset($_SESSION['username'])) {
    $user_initial = strtoupper(substr($_SESSION['username'], 0, 1));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* UNIQUE WRAPPER TO PREVENT GLOBAL STYLE LEAKS */
        #vrikaya-main-nav-wrapper {
            --nav-dark: #1B1B1B;
            --nav-gold: #AA864C;
            --nav-gray: #EAEAEA;
            --nav-white: #FFFFFF;
            --nav-font: 'Montserrat', sans-serif;
            --nav-speed: 0.4s;
            
            position: sticky;
            top: 0;
            z-index: 9999; 
            width: 100%;
            background: var(--nav-white);
            font-family: var(--nav-font);
        }

        /* --- Top Header --- */
        #vrikaya-main-nav-wrapper .top-bar-black {
            background-color: var(--nav-dark);
            color: var(--nav-white);
            padding: 8px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            letter-spacing: 1px;
        }
        #vrikaya-main-nav-wrapper .top-bar-black a { color: #fff; text-decoration: none; margin-left: 15px; }
        #vrikaya-main-nav-wrapper .top-bar-black i { color: var(--nav-gold); margin-right: 5px; }

        /* --- Main Navbar Container --- */
        #vrikaya-main-nav-wrapper .vrikaya-nav-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 6%;
            background: #fff;
            border-bottom: 1px solid #f2f2f2;
        }

        #vrikaya-main-nav-wrapper .nav-brand-box {
            display: flex;
            align-items: center;
            text-decoration: none;
        }
        #vrikaya-main-nav-wrapper .nav-brand-box img { height: 45px; margin-right: 15px; }
        #vrikaya-main-nav-wrapper .nav-brand-name { 
            color: var(--nav-gold);
            font-size: 24px; 
            font-weight: 500; 
            text-transform: uppercase; 
            letter-spacing: 4px; 
            line-height: 1.1;
        }
        #vrikaya-main-nav-wrapper .nav-brand-slogan { 
            display: block;
            color: var(--nav-dark); 
            font-size: 10px; 
            text-transform: uppercase; 
            letter-spacing: 2px; 
            font-weight: 700;
        }

        /* Desktop Menu */
        #vrikaya-main-nav-wrapper .desktop-menu-list {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        #vrikaya-main-nav-wrapper .desktop-menu-list li { margin: 0 15px; }
        #vrikaya-main-nav-wrapper .desktop-menu-list a { 
            text-decoration: none; 
            color: var(--nav-dark); 
            font-size: 13px; 
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 500;
            padding: 5px 0;
            transition: 0.3s;
            position: relative;
        }
        
        /* Active Underline Logic */
        #vrikaya-main-nav-wrapper .desktop-menu-list a:hover,
        #vrikaya-main-nav-wrapper .desktop-menu-list a.active {
            color: var(--nav-gold);
        }
        #vrikaya-main-nav-wrapper .desktop-menu-list a.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--nav-gold);
        }

        /* User Initial Style */
        .user-avatar-initial {
            width: 35px;
            height: 35px;
            background: var(--nav-gold);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
            margin-left: 20px;
            text-decoration: none;
        }

        /* Actions Area */
        #vrikaya-main-nav-wrapper .nav-right-actions { display: flex; align-items: center; }
        #vrikaya-main-nav-wrapper .btn-enquiry {
            background: var(--nav-gold);
            color: #fff !important;
            padding: 10px 22px;
            text-decoration: none;
            font-size: 11px;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-weight: 700;
            margin-right: 15px;
            border-radius: 0;
        }
        #vrikaya-main-nav-wrapper .icon-btn { color: var(--nav-dark); font-size: 18px; margin-left: 20px; text-decoration: none; position: relative; }

        /* CART COUNT BADGE */
        #vrikaya-main-nav-wrapper .cart-badge {
            position: absolute;
            top: -8px;
            right: -10px;
            background: var(--nav-gold);
            color: #fff;
            font-size: 10px;
            font-weight: 800;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        /* --- MOBILE DRAWER CSS --- */
        #vrikaya-main-nav-wrapper #v-menu-toggle { display: none; }
        #vrikaya-main-nav-wrapper .v-menu-btn { font-size: 24px; cursor: pointer; color: var(--nav-dark); display: none; }

        #vrikaya-main-nav-wrapper .v-drawer {
            position: fixed;
            top: 0;
            left: -100%;
            width: 300px;
            height: 100vh;
            background: #fff;
            z-index: 10000;
            transition: var(--nav-speed);
            padding: 40px 0;
            box-shadow: 10px 0 30px rgba(0,0,0,0.1);
        }

        #vrikaya-main-nav-wrapper #v-menu-toggle:checked ~ .v-drawer { left: 0; }
        
        #vrikaya-main-nav-wrapper .v-drawer-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            visibility: hidden;
            opacity: 0;
            z-index: 9999;
            transition: var(--nav-speed);
        }
        #vrikaya-main-nav-wrapper #v-menu-toggle:checked ~ .v-drawer-overlay { visibility: visible; opacity: 1; }

        #vrikaya-main-nav-wrapper .v-close-drawer {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 30px;
            cursor: pointer;
        }

        #vrikaya-main-nav-wrapper .v-drawer-list { list-style: none; padding: 0; margin-top: 30px; }
        #vrikaya-main-nav-wrapper .v-drawer-list li { border-bottom: 1px solid var(--nav-gray); }
        #vrikaya-main-nav-wrapper .v-drawer-list a {
            display: block;
            padding: 20px 40px;
            text-decoration: none;
            color: var(--nav-dark);
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        #vrikaya-main-nav-wrapper .v-drawer-list a.active { color: var(--nav-gold); border-left: 5px solid var(--nav-gold); }

        /* Tablet/Mobile Breakpoint */
        @media (max-width: 1024px) {
            #vrikaya-main-nav-wrapper .top-bar-black, 
            #vrikaya-main-nav-wrapper .desktop-menu-list, 
            #vrikaya-main-nav-wrapper .btn-enquiry { display: none; }
            #vrikaya-main-nav-wrapper .v-menu-btn { display: block; margin-right: 20px; }
            #vrikaya-main-nav-wrapper .vrikaya-nav-container { justify-content: space-between; }
        }
    </style>
</head>
<body>

<header id="vrikaya-main-nav-wrapper">
    <div class="top-bar-black">
        <div>
            <span><i class="fas fa-phone-alt"></i> +91 98355 96072</span>
            <span class="ms-4"><i class="fas fa-envelope"></i> info@vrikaya.com</span>
        </div>
        <div>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-whatsapp"></i></a>
        </div>
    </div>

    <nav class="vrikaya-nav-container">
        <input type="checkbox" id="v-menu-toggle">
        <label for="v-menu-toggle" class="v-menu-btn">
            <i class="fas fa-bars-staggered"></i>
        </label>

        <div class="v-drawer">
            <label for="v-menu-toggle" class="v-close-drawer">&times;</label>
            <div class="px-4 mb-4">
                <img src="Assets/logo.png" alt="Logo" style="height: 50px;">
                <div class="nav-brand-name" style="font-size: 20px; margin-top: 10px;">Vrikaya</div>
            </div>
            <ul class="v-drawer-list">
                <li><a href="index" class="<?php echo ($current_page == 'index') ? 'active' : ''; ?>">Home</a></li>
                <li><a href="about" class="<?php echo ($current_page == 'about') ? 'active' : ''; ?>">About</a></li>
                <li><a href="products" class="<?php echo ($current_page == 'products') ? 'active' : ''; ?>">products</a></li>
                <li><a href="gallery" class="<?php echo ($current_page == 'gallery') ? 'active' : ''; ?>">Gallery</a></li>
                <li><a href="contact" class="<?php echo ($current_page == 'contact') ? 'active' : ''; ?>">Contact</a></li>
            </ul>
        </div>
        <label for="v-menu-toggle" class="v-drawer-overlay"></label>

        <a href="index" class="nav-brand-box">
            <img src="Assets/logo.png" alt="Vrikaya Logo">
            <div>
                <span class="nav-brand-name">Vrikaya</span>
                <span class="nav-brand-slogan">Charcoal Louvers</span>
            </div>
        </a>

        <ul class="desktop-menu-list">
            <li><a href="index" class="<?php echo ($current_page == 'index') ? 'active' : ''; ?>">Home</a></li>
            <li><a href="about" class="<?php echo ($current_page == 'about') ? 'active' : ''; ?>">About</a></li>
            <li><a href="products" class="<?php echo ($current_page == 'products') ? 'active' : ''; ?>">products</a></li>
            <li><a href="gallery" class="<?php echo ($current_page == 'gallery') ? 'active' : ''; ?>">Gallery</a></li>
            <li><a href="contact" class="<?php echo ($current_page == 'contact') ? 'active' : ''; ?>">Contact</a></li>
        </ul>

        <div class="nav-right-actions">
            <a href="enquiry" class="btn-enquiry">Enquiry</a>
            <a href="cart" class="icon-btn">
                <i class="fa-solid fa-bag-shopping"></i>
                <?php if($cart_count > 0): ?>
                    <span class="cart-badge" id="nav-cart-count"><?php echo $cart_count; ?></span>
                <?php endif; ?>
            </a>

            <?php if($user_initial): ?>
                <a href="profile" class="user-avatar-initial" title="Go to Profile"><?php echo $user_initial; ?></a>
            <?php else: ?>
                <a href="login" class="icon-btn"><i class="fa-regular fa-user"></i></a>
            <?php endif; ?>
        </div>
    </nav>
</header>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>