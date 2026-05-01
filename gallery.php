<?php include 'navbar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inspiration Gallery | Vrikaya Luxury</title>
   <link rel="icon" type="image/png" href="Assets/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --v-gold: #AA864C;
            --v-dark: #1B1B1B;
            --v-white: #FFFFFF;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            overflow-x: hidden !important; 
            background-color: var(--v-white);
        }

        /* --- STYLISH HERO SECTION (60vh) --- */
        .gallery-hero {
            height: 60vh;
            width: 100%;
            background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)), url('https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&q=80&w=1600');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--v-white);
            position: relative;
        }

        .hero-title h1 {
            font-size: clamp(30px, 7vw, 70px);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 12px;
            margin-bottom: 15px;
        }

        .hero-title p {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 5px;
            color: var(--v-gold);
            font-weight: 600;
        }

        /* --- MASONRY GALLERY GRID --- */
        .gallery-container { padding: 80px 0; }

        .masonry-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            grid-auto-rows: 250px;
            gap: 20px;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 20px; /* Matching your "squircle" preference */
            background: #eee;
            transition: 0.5s ease;
        }

        /* Create varied heights for masonry look */
        .gallery-item:nth-child(3n+1) { grid-row: span 2; }
        .gallery-item:nth-child(5n+2) { grid-column: span 2; }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.8s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .gallery-overlay {
            position: absolute;
            bottom: 0; left: 0; width: 100%;
            padding: 30px;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            color: #fff;
            opacity: 0;
            transform: translateY(20px);
            transition: 0.4s;
        }

        .gallery-item:hover .gallery-overlay { opacity: 1; transform: translateY(0); }
        .gallery-item:hover img { transform: scale(1.1); }

        .gallery-overlay h4 {
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
        }

        @media (max-width: 991px) {
            .masonry-grid { grid-template-columns: repeat(2, 1fr); grid-auto-rows: 200px; }
            .gallery-item:nth-child(5n+2) { grid-column: span 1; }
        }

        @media (max-width: 576px) {
            .masonry-grid { grid-template-columns: 1fr; }
            .gallery-hero { height: 45vh; }
        }
    </style>
</head>
<body>
<?php include 'CTA.php'; ?>
    <section class="gallery-hero">
        <div class="hero-title" data-aos="zoom-out" data-aos-duration="1500">
            <h1>Design Legacy</h1>
            <p>Visualizing your dream interiors</p>
        </div>
    </section>

    <div class="container gallery-container">
        <div class="masonry-grid">
            <?php
            include 'config/db.php';
            $res = $conn->query("SELECT * FROM gallery ORDER BY id DESC");
            
            if ($res->num_rows > 0) {
                while($row = $res->fetch_assoc()):
            ?>
            <div class="gallery-item" data-aos="fade-up">
                <img src="uploads/gallery/<?php echo $row['image_path']; ?>" alt="<?php echo htmlspecialchars($row['heading']); ?>">
                <div class="gallery-overlay">
                    <h4><?php echo $row['heading'] ?: 'Exclusive Design'; ?></h4>
                </div>
            </div>
            <?php 
                endwhile; 
            } else {
                echo '<div class="col-12 text-center py-5"><p class="text-muted">Stay tuned! Our designers are updating the collection.</p></div>';
            }
            ?>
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