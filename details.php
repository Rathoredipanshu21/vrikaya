
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Impact & Excellence | Vrikaya</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --v-gold: #AA864C;
            --v-dark: #1B1B1B;
            --v-white: #FFFFFF;
            --v-gray: #f8f9fa;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            overflow-x: hidden !important; /* Global horizontal lock */
            background-color: var(--v-white);
        }

        /* --- IMPACT STATS SECTION --- */
        .stats-banner {
            background: var(--v-dark);
            padding: 80px 0;
            color: var(--v-white);
            position: relative;
        }

        .stat-box {
            text-align: center;
            padding: 20px;
        }

        .stat-number {
            font-size: 48px;
            font-weight: 900;
            color: var(--v-gold);
            display: block;
            margin-bottom: 10px;
        }

        .stat-text {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #888;
        }

        .stat-icon-top {
            font-size: 24px;
            margin-bottom: 15px;
            color: rgba(255,255,255,0.2);
        }

        /* --- COLLAGE ALBUM DESIGN --- */
        .collage-section {
            padding: 100px 0;
            background: var(--v-white);
        }

        .masonry-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-auto-rows: 200px;
            gap: 20px;
        }

        .masonry-item {
            position: relative;
            overflow: hidden;
            border-radius: 4px;
        }

        .masonry-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.8s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .masonry-item:hover img {
            transform: scale(1.1);
        }

        /* Span settings for collage effect */
        .masonry-item.wide { grid-column: span 2; }
        .masonry-item.tall { grid-row: span 2; }

        /* --- TESTIMONIALS --- */
        .testimonial-section {
            background: var(--v-gray);
            padding: 100px 0;
        }

        .testi-card {
            background: #fff;
            padding: 40px;
            border: 1px solid #eee;
            position: relative;
            transition: 0.3s;
            height: 100%;
        }

        .testi-card:hover {
            border-color: var(--v-gold);
            box-shadow: 0 15px 40px rgba(0,0,0,0.05);
        }

        .testi-quote {
            color: var(--v-gold);
            font-size: 30px;
            margin-bottom: 20px;
        }

        .testi-text {
            font-size: 15px;
            line-height: 1.8;
            color: #555;
            font-style: italic;
            margin-bottom: 25px;
        }

        .testi-author {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .author-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #ddd;
        }

        .author-info h5 {
            font-size: 14px;
            font-weight: 800;
            margin: 0;
            text-transform: uppercase;
        }

        .verified-badge {
            color: #2ecc71;
            font-size: 10px;
            font-weight: 700;
        }

        /* --- SECTION TITLES --- */
        .premium-heading {
            text-align: center;
            margin-bottom: 60px;
        }

        .premium-heading h2 {
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 5px;
            font-size: 32px;
            position: relative;
            display: inline-block;
        }

        .premium-heading h2::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 2px;
            background: var(--v-gold);
        }

        @media (max-width: 992px) {
            .masonry-grid { grid-template-columns: repeat(2, 1fr); }
            .stat-number { font-size: 32px; }
        }

        @media (max-width: 576px) {
            .masonry-grid { grid-template-columns: 1fr; }
            .stats-banner { padding: 40px 0; }
        }
    </style>
</head>
<body>

    <section class="stats-banner">
        <div class="container">
            <div class="row g-4">
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-box">
                        <i class="fas fa-truck-fast stat-icon-top"></i>
                        <span class="stat-number">650+</span>
                        <span class="stat-text">Orders Delivered</span>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-box">
                        <i class="fas fa-users stat-icon-top"></i>
                        <span class="stat-number">600+</span>
                        <span class="stat-text">Satisfied Clients</span>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-box">
                        <i class="fas fa-store stat-icon-top"></i>
                        <span class="stat-number">6+</span>
                        <span class="stat-text">Stores in India</span>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-box">
                        <i class="fas fa-award stat-icon-top"></i>
                        <span class="stat-number">100%</span>
                        <span class="stat-text">Original Quality</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="collage-section">
        <div class="container">
            <div class="premium-heading" data-aos="fade-down">
                <h2>Design Gallery</h2>
            </div>
            
            <div class="masonry-grid">
                <div class="masonry-item tall" data-aos="zoom-in">
                    <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=800" alt="Interior">
                </div>
                <div class="masonry-item wide" data-aos="zoom-in" data-aos-delay="100">
                    <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&q=80&w=800" alt="Louver Design">
                </div>
                <div class="masonry-item" data-aos="zoom-in" data-aos-delay="200">
                    <img src="https://images.unsplash.com/photo-1615529182904-14819c35db37?auto=format&fit=crop&q=80&w=800" alt="Wall Panel">
                </div>
                <div class="masonry-item" data-aos="zoom-in" data-aos-delay="300">
                    <img src="https://images.unsplash.com/photo-1649083048770-82e8ffd80431?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OHx8bW9kZXJuJTIwaG9tZXxlbnwwfHwwfHx8MA%3D%3D" alt="Modern Home">
                </div>
                <div class="masonry-item tall wide" data-aos="zoom-in" data-aos-delay="400">
                    <img src="https://images.unsplash.com/photo-1616137422495-1e9e46e2aa77?auto=format&fit=crop&q=80&w=800" alt="Luxury Finish">
                </div>
                <div class="masonry-item" data-aos="zoom-in" data-aos-delay="500">
                    <img src="https://images.unsplash.com/photo-1618219908412-a29a1bb7b86e?auto=format&fit=crop&q=80&w=800" alt="Detail View">
                </div>
            </div>
        </div>
    </section>

    <section class="testimonial-section">
        <div class="container">
            <div class="premium-heading" data-aos="fade-down">
                <h2>Voices of Trust</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="testi-card">
                        <div class="testi-quote"><i class="fas fa-quote-left"></i></div>
                        <p class="testi-text">"The charcoal louvers from Vrikaya completely transformed my living room. The 3D texture is premium and exactly what I saw in the gallery."</p>
                        <div class="testi-author">
                            <div class="author-img" style="background: url('https://i.pravatar.cc/150?u=1') center/cover;"></div>
                            <div class="author-info">
                                <h5>Rahul Sharma</h5>
                                <span class="verified-badge"><i class="fas fa-check-circle"></i> Verified Buyer</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="testi-card">
                        <div class="testi-quote"><i class="fas fa-quote-left"></i></div>
                        <p class="testi-text">"Fastest delivery I've ever experienced for home decor. The safe packaging ensured not a single panel was damaged. Highly recommended!"</p>
                        <div class="testi-author">
                            <div class="author-img" style="background: url('https://i.pravatar.cc/150?u=2') center/cover;"></div>
                            <div class="author-info">
                                <h5>Anjali Verma</h5>
                                <span class="verified-badge"><i class="fas fa-check-circle"></i> Verified Buyer</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="testi-card">
                        <div class="testi-quote"><i class="fas fa-quote-left"></i></div>
                        <p class="testi-text">"I visited their store in Dhanbad and was blown away by the variety. The staff helped me pick the perfect panels for my office cabin."</p>
                        <div class="testi-author">
                            <div class="author-img" style="background: url('https://i.pravatar.cc/150?u=3') center/cover;"></div>
                            <div class="author-info">
                                <h5>Sanjay Mehta</h5>
                                <span class="verified-badge"><i class="fas fa-check-circle"></i> Verified Buyer</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1200,
            once: true,
        });
    </script>
</body>
</html>