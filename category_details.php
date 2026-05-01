<?php 
include 'config/db.php'; 

// Get Category ID from URL
if(!isset($_GET['id'])) {
    header("Location: product.php");
    exit();
}

$cat_id = intval($_GET['id']);

// Fetch Current Category Info
$cat_query = "SELECT * FROM categories WHERE id = $cat_id";
$cat_res = mysqli_query($conn, $cat_query);
$current_cat = mysqli_fetch_assoc($cat_res);

if(!$current_cat) {
    header("Location: product.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $current_cat['category_name']; ?> | Vrikaya Collections</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        /* GLOBAL RESET FOR OVERFLOW */
        .vrikaya-details-page {
            overflow-x: hidden !important;
            width: 100%;
            font-family: 'Montserrat', sans-serif;
            background-color: #fff;
        }

        /* BANNER SECTION */
        .cat-detail-banner {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('uploads/category/<?php echo $current_cat['category_image']; ?>');
            background-size: cover;
            background-position: center;
            height: 350px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff;
            margin-bottom: 60px;
        }

        .cat-detail-banner h1 {
            font-size: 50px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 5px;
        }

        .section-header {
            margin-bottom: 40px;
            border-left: 5px solid #AA864C;
            padding-left: 20px;
        }

        .section-header h2 {
            font-weight: 800;
            text-transform: uppercase;
            font-size: 24px;
            letter-spacing: 1px;
        }

        /* PRODUCT CARD - MATCHING YOUR PREVIOUS DESIGN */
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
            margin-bottom: 20px;
        }
        
        .product-card:hover { 
            border-color: #AA864C; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.08); 
        }

        .img-container { 
            position: relative; 
            height: 250px; 
            width: 100%;
            overflow: hidden; 
            border-radius: 25px;
            background: #f9f9f9;
            margin-bottom: 15px;
        }
        
        .img-container img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
        .img-hover { position: absolute; top: 0; left: 0; opacity: 0; }
        .product-card:hover .img-main { opacity: 0; }
        .product-card:hover .img-hover { opacity: 1; }

        .product-info { text-align: center; flex-grow: 1; }
        .product-name { 
            font-size: 13px; font-weight: 700; 
            text-transform: uppercase; color: #1B1B1B; margin-bottom: 8px; 
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; 
            overflow: hidden; height: 38px;
        }

        .product-price { font-size: 18px; font-weight: 800; color: #AA864C; }

        /* BUTTONS ROW */
        .btn-row { display: flex; gap: 8px; margin-top: 15px; }
        .btn-action { 
            flex: 1; padding: 10px 5px; font-size: 9px; 
            font-weight: 700; text-transform: uppercase; 
            letter-spacing: 1px; transition: 0.3s; 
            text-align: center; border: 1px solid #1B1B1B;
        }
        .btn-buy { background: #1B1B1B; color: #fff; }
        .btn-buy:hover { background: #AA864C; border-color: #AA864C; }
        .btn-view { background: #fff; color: #1B1B1B; }

        /* EMPTY STATE - PROFESSIONAL & FUNNY */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            background: #fdfdfd;
            border: 2px dashed #eee;
            border-radius: 20px;
        }
        .empty-state i { font-size: 60px; color: #AA864C; margin-bottom: 20px; }
        .empty-state h3 { font-weight: 800; text-transform: uppercase; }
        .empty-state p { color: #777; max-width: 500px; margin: 0 auto 30px; }

        @media (max-width: 768px) {
            .cat-detail-banner h1 { font-size: 30px; }
            .img-container { height: 180px; }
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="vrikaya-details-page">
    
    <section class="cat-detail-banner" data-aos="zoom-out">
        <div class="container">
            <h1 data-aos="fade-up"><?php echo $current_cat['category_name']; ?></h1>
            <p data-aos="fade-up" data-aos-delay="200">Exclusive Wall Panel Solutions</p>
        </div>
    </section>

    <div class="container mb-5">
        
        <div class="section-header" data-aos="fade-right">
            <h2>Collection: <?php echo $current_cat['category_name']; ?></h2>
        </div>

        <div class="row g-3 mb-5">
            <?php
            // Fetching products of the selected category
            $prod_query = "SELECT * FROM products WHERE category_id = $cat_id ORDER BY id DESC";
            $prod_res = mysqli_query($conn, $prod_query);

            if (mysqli_num_rows($prod_res) > 0) {
                while ($row = mysqli_fetch_assoc($prod_res)) {
                    $imgs = json_decode($row['images'], true);
                    $main_img = !empty($imgs[0]) ? $imgs[0] : 'default.jpg';
                    $hover_img = !empty($imgs[1]) ? $imgs[1] : $main_img;
            ?>
            <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up">
                <a href="product_details?id=<?php echo $row['id']; ?>" class="product-link">
                    <div class="product-card">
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
                            <div class="btn-action btn-view">Details</div>
                        </div>
                    </div>
                </a>
            </div>
            <?php 
                }
            } else {
            ?>
            <div class="col-12" data-aos="fade-up">
                <div class="empty-state">
                    <i class="fas fa-ghost"></i>
                    <h3>Oh No! It's Empty.</h3>
                    <p>It looks like our products are playing hide and seek, and they are winning! We haven't added items to this specific shelf yet, but our designers are working harder than a caffeinated squirrel to fix that.</p>
                    <a href="product" class="btn btn-dark px-5 py-3 rounded-0">Explore Other Shelves</a>
                </div>
            </div>
            <?php } ?>
        </div>

        <hr class="my-5">

        <div class="section-header" data-aos="fade-right">
            <h2>Explore More Collections</h2>
        </div>

        <div class="row g-3">
            <?php
            // Fetching products from all other categories except current one
            $other_query = "SELECT * FROM products WHERE category_id != $cat_id ORDER BY RAND() LIMIT 8";
            $other_res = mysqli_query($conn, $other_query);

            while ($row = mysqli_fetch_assoc($other_res)) {
                $imgs = json_decode($row['images'], true);
                $main_img = !empty($imgs[0]) ? $imgs[0] : 'default.jpg';
                $hover_img = !empty($imgs[1]) ? $imgs[1] : $main_img;
            ?>
            <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up">
                <a href="product_details?id=<?php echo $row['id']; ?>" class="product-link">
                    <div class="product-card" style="opacity: 0.9;">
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
                            <div class="btn-action btn-view">Details</div>
                        </div>
                    </div>
                </a>
            </div>
            <?php } ?>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
</script>
</body>
</html>