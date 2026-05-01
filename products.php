<?php include 'navbar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exquisite Collections | Vrikaya</title>
    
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

        /* --- PROFESSIONAL HERO SECTION (60vh) --- */
        .products-hero {
            height: 60vh;
            width: 100%;
            /* Specific Requested Background Image */
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=1600');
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

        .hero-overlay-content h1 {
            font-size: clamp(30px, 6vw, 60px);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 12px; /* Increased for premium look */
            margin-bottom: 15px;
        }

        .hero-overlay-content p {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 4px;
            color: var(--v-gold);
            font-weight: 600;
        }

        /* Elegant Separator */
        .elegant-divider {
            width: 100%;
            height: 1px;
            background: linear-gradient(to right, transparent, #eee, transparent);
            margin: 40px 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-header h2 {
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 28px;
            display: inline-block;
            position: relative;
            padding-bottom: 15px;
        }

        .section-header h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 2px;
            background: var(--v-gold);
        }

        /* --- BRAND PHILOSOPHY STYLING --- */
        .brand-philosophy {
            padding: 100px 0;
            background: #fafafa;
            text-align: center;
        }

        .philosophy-card {
            background: #fff;
            padding: 50px 40px;
            border-radius: 4px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.03);
            border-bottom: 3px solid var(--v-gold);
            height: 100%;
            transition: 0.3s ease;
        }

        .philosophy-card:hover {
            transform: translateY(-10px);
        }

        .philosophy-card i {
            font-size: 40px;
            color: var(--v-gold);
            margin-bottom: 25px;
        }

        .philosophy-card h3 {
            font-weight: 800;
            font-size: 18px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .philosophy-card p {
            font-size: 14px;
            color: #777;
            line-height: 1.7;
        }

        @media (max-width: 768px) {
            .products-hero { height: 45vh; }
            .hero-overlay-content h1 { letter-spacing: 5px; }
            .section-header h2 { font-size: 22px; }
        }
    </style>
</head>
<body>
<?php include 'CTA.php'; ?>
    <section class="products-hero">
        <div class="hero-overlay-content">
            <h1 data-aos="zoom-out-up" data-aos-duration="1500">The Signature Series</h1>
            <p data-aos="fade-up" data-aos-duration="1500" data-aos-delay="400">Architectural Masterpieces by Vrikaya</p>
        </div>
    </section>

    <div class="elegant-divider"></div>

    <div class="container py-5">
        <div class="section-header" data-aos="fade-up">
            <h2>Our Curated Portfolio</h2>
        </div>
        <?php include 'product.php'; ?>
    </div>

    <section class="brand-philosophy">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                    <div class="philosophy-card">
                        <i class="fas fa-fingerprint"></i>
                        <h3>Unique Textures</h3>
                        <p>Our charcoal louvers feature natively generated patterns that ensure no two panels are exactly alike, providing a signature look for your space.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                    <div class="philosophy-card">
                        <i class="fas fa-shield-heart"></i>
                        <h3>Enduring Quality</h3>
                        <p>Engineered for longevity, our plywood and louvers are resistant to environmental wear, maintaining their gold-standard finish for years.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
                    <div class="philosophy-card">
                        <i class="fas fa-wand-magic-sparkles"></i>
                        <h3>Motion Design</h3>
                        <p>We prioritize high-interactivity and visual flow in every material, bringing an Apple-style minimalist aesthetic to your architecture.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1200,
            once: true,
            offset: 100
        });
    </script>
</body>
</html>