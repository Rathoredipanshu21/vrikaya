<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Collections | Vrikaya</title>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --v-gold: #AA864C; --v-dark: #1B1B1B; }
        body { font-family: 'Montserrat', sans-serif; background: #fff; }

        /* PRODUCT CARD - FULLY CLICKABLE */
        .product-link { text-decoration: none !important; color: inherit; display: block; height: 100%; }
        
        .product-card { 
            border: 1px solid #e0e0e0; 
            padding: 15px;
            background: #fff;
            transition: 0.3s ease;
            height: 100%;
            position: relative;
            display: flex;
            flex-direction: column;
        }
        
        .product-card:hover { 
            border-color: var(--v-gold); 
            box-shadow: 0 10px 25px rgba(0,0,0,0.08); 
        }

        /* IMAGE CONTAINER - SQUIRCLE STYLE */
        .img-container { 
            position: relative; 
            height: 280px; 
            width: 100%;
            overflow: hidden; 
            border-radius: 30px; /* Matching the rounded corners in screenshot */
            background: #f9f9f9;
            margin-bottom: 20px;
        }
        
        .img-container img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
        .img-hover { position: absolute; top: 0; left: 0; opacity: 0; }
        .product-card:hover .img-main { opacity: 0; }
        .product-card:hover .img-hover { opacity: 1; }

        /* BADGE */
        .new-badge { 
            position: absolute; top: 0; left: 0; 
            background: var(--v-gold); color: #fff; 
            padding: 5px 12px; font-size: 10px; font-weight: 800; 
            z-index: 10; text-transform: uppercase;
        }

        /* TEXT CONTENT */
        .product-info { text-align: center; flex-grow: 1; margin-bottom: 15px; }
        
        .product-name { 
            font-size: 13px; font-weight: 700; 
            text-transform: uppercase; letter-spacing: 0.5px; 
            color: #1B1B1B; margin-bottom: 10px; 
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; 
            overflow: hidden; height: 38px; line-height: 1.5;
        }

        .product-price { font-size: 18px; font-weight: 800; color: var(--v-gold); margin-bottom: 15px; }

        /* BUTTONS ON SAME ROW */
        .btn-row { display: flex; gap: 8px; margin-top: auto; }
        
        .btn-action { 
            flex: 1; padding: 12px 5px; font-size: 10px; 
            font-weight: 700; text-transform: uppercase; 
            letter-spacing: 1px; transition: 0.3s; 
            text-align: center; cursor: pointer; border: 1px solid var(--v-dark);
        }

        .btn-buy { background: var(--v-dark); color: #fff; }
        .btn-buy:hover { background: var(--v-gold); border-color: var(--v-gold); }

        .btn-view { background: #fff; color: var(--v-dark); }
        .btn-view:hover { background: #f8f8f8; }

        @media (max-width: 768px) {
            .img-container { height: 180px; border-radius: 20px; }
            .product-name { font-size: 11px; height: 32px; }
            .btn-action { font-size: 9px; padding: 10px 2px; }
            .product-card { padding: 10px; }
        }
    </style>
</head>
<body>


<div class="container py-5">
    <div class="row g-3"> <?php
        $new_ids = [];
        $get_new = $conn->query("SELECT id FROM products ORDER BY id DESC LIMIT 10");
        while($n = $get_new->fetch_assoc()) $new_ids[] = $n['id'];

        $res = $conn->query("SELECT * FROM products ORDER BY id DESC");
        while($row = $res->fetch_assoc()):
            $imgs = json_decode($row['images'], true);
            $main_img = !empty($imgs[0]) ? $imgs[0] : 'default.jpg';
            $hover_img = !empty($imgs[1]) ? $imgs[1] : $main_img;
        ?>
        <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up">
            <a href="product_details.php?id=<?php echo $row['id']; ?>" class="product-link">
                <div class="product-card">
                    <?php if(in_array($row['id'], $new_ids)) echo '<div class="new-badge">New</div>'; ?>
                    
                    <div class="img-container">
                        <img src="uploads/products-image/<?php echo $main_img; ?>" class="img-main">
                        <img src="uploads/products-image/<?php echo $hover_img; ?>" class="img-hover">
                    </div>

                    <div class="product-info">
                        <h3 class="product-name"><?php echo htmlspecialchars($row['product_name']); ?></h3>
                        <div class="product-price">₹<?php echo number_format($row['mrp']); ?></div>
                    </div>

                    <div class="btn-row">
                        <div class="btn-action btn-buy">Buy Now</div>
                        <div class="btn-action btn-view">View Details</div>
                    </div>
                </div>
            </a>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 1000, once: true });</script>
</body>
</html>