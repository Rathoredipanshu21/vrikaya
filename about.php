<?php include 'navbar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Story | Vrikaya Luxury Interiors</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --v-gold: #AA864C;
            --v-dark: #1B1B1B;
            --v-white: #FFFFFF;
            --v-light: #f9f9f9;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            overflow-x: hidden !important; /* Global horizontal lock */
            background-color: var(--v-white);
            color: var(--v-dark);
        }

        /* --- INTERACTIVE IMAGE HERO --- */
        .about-hero {
            height: 70vh;
            width: 100%;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=1600');
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--v-white);
            overflow: hidden;
            --mouse-x: 50%;
            --mouse-y: 50%;
        }

        .about-hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: radial-gradient(circle at var(--mouse-x) var(--mouse-y), rgba(170, 134, 76, 0.3) 0%, transparent 60%);
            pointer-events: none;
            z-index: 1;
        }

        .hero-title-wrap { position: relative; z-index: 2; }
        .hero-title-wrap h1 { font-size: clamp(35px, 7vw, 75px); font-weight: 900; text-transform: uppercase; letter-spacing: 12px; margin: 0; }
        .hero-title-wrap p { font-size: 14px; text-transform: uppercase; letter-spacing: 5px; color: var(--v-gold); margin-top: 15px; }

        /* --- CONTENT WRAPPERS --- */
        .section-padding { padding: 100px 0; }
        
        /* Company Info with Image */
        .about-img-frame {
            position: relative;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .about-img-frame img { width: 100%; height: 500px; object-fit: cover; }

        .brand-story h2 { font-weight: 800; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 30px; color: var(--v-dark); }
        .brand-story p { font-size: 16px; line-height: 1.9; color: #555; margin-bottom: 25px; }

        /* FULL WIDTH BANNER */
        .full-banner {
            height: 40vh;
            width: 100%;
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* PHILOSOPHY SECTION (Beautiful content after MVS) */
        .philosophy-wrap {
            background: var(--v-light);
            text-align: center;
            padding: 120px 0;
        }
        .philosophy-content { max-width: 800px; margin: 0 auto; }
        .philosophy-content i { font-size: 40px; color: var(--v-gold); margin-bottom: 30px; opacity: 0.5; }
        .philosophy-content h3 { font-size: 28px; font-weight: 400; font-style: italic; line-height: 1.6; color: #444; }

        /* MVS BOXES */
        .mvs-card {
            background: #fff;
            padding: 45px;
            border: 1px solid #eee;
            transition: 0.4s ease;
            text-align: center;
            height: 100%;
        }
        .mvs-card:hover { border-color: var(--v-gold); transform: translateY(-10px); }
        .mvs-icon { font-size: 35px; color: var(--v-gold); margin-bottom: 20px; }
        .mvs-card h4 { font-weight: 800; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px; }

        @media (max-width: 991px) {
            .section-padding { padding: 60px 0; }
            .about-img-frame img { height: 350px; margin-bottom: 40px; }
        }
    </style>
</head>
<body>
<?php include 'CTA.php'; ?>
    <section class="about-hero" id="interactiveHero">
        <div class="hero-title-wrap" data-aos="zoom-out">
            <h1>Defining Space</h1>
            <p>The Art of Interior Evolution</p>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="about-img-frame">
                        <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&q=80&w=800" alt="Vrikaya Interiors">
                    </div>
                </div>
                <div class="col-lg-6 ps-lg-5" data-aos="fade-left">
                    <div class="brand-story">
                        <h2>Crafting Your Sanctuary</h2>
                        <p>We believe a residence is more than just a structure; it is a warm, intimate haven designed for connection. While the concept of achieving true tranquility and home comfort is poetic, the actual realization is a complex craft—one that we dedicate ourselves to perfecting for you.</p>
                        <p>Since our inception, Vrikaya has focused on bridging the gap between raw materials and refined living. Our curated selection of Charcoal Louvers and luxury panels are chosen not just for their durability, but for their ability to evoke emotion in every corner of your home.</p>
                        <div class="d-flex align-items-center gap-4 mt-4">
                            <div><h3 class="fw-900 m-0" style="color:var(--v-gold);">5+</h3><small class="fw-bold">YEARS</small></div>
                            <div style="width: 1px; height: 40px; background: #ddd;"></div>
                            <div><h3 class="fw-900 m-0" style="color:var(--v-gold);">650+</h3><small class="fw-bold">PROJECTS</small></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="full-banner" style="background-image: url('https://images.unsplash.com/photo-1616137422495-1e9e46e2aa77?auto=format&fit=crop&q=80&w=1600');" data-aos="fade-up"></div>

    <section class="section-padding" style="background: #fafafa;">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="mvs-card">
                        <div class="mvs-icon"><i class="fas fa-gem"></i></div>
                        <h4>Our Mission</h4>
                        <p>To redefine modern interiors by delivering world-class charcoal louvers that blend technology with timeless aesthetics.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="mvs-card">
                        <div class="mvs-icon"><i class="fas fa-lightbulb"></i></div>
                        <h4>Our Vision</h4>
                        <p>To be the global benchmark for high-interactivity wall solutions and premium decorative materials.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="mvs-card">
                        <div class="mvs-icon"><i class="fas fa-chart-line"></i></div>
                        <h4>Our Scope</h4>
                        <p>Serving residential dreamers and commercial giants with equal passion and unparalleled craftsmanship.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="philosophy-wrap" data-aos="fade-up">
        <div class="container">
            <div class="philosophy-content">
                <i class="fas fa-quote-right"></i>
                <h3>"Our philosophy is simple: Every texture tells a story. We don't just sell panels; we provide the backdrop for your life's most precious gatherings and quietest retreats."</h3>
                <p class="mt-4 fw-bold text-uppercase small" style="letter-spacing: 3px;">— The Vrikaya Promise</p>
            </div>
        </div>
    </section>

    <div class="full-banner" style="background-image: url('https://images.unsplash.com/photo-1618219908412-a29a1bb7b86e?auto=format&fit=crop&q=80&w=1600');" data-aos="fade-up"></div>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1200, once: true });

        // HERO CURSOR ANIMATION
        const hero = document.getElementById('interactiveHero');
        hero.addEventListener('mousemove', e => {
            const rect = hero.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            hero.style.setProperty('--mouse-x', `${x}%`);
            hero.style.setProperty('--mouse-y', `${y}%`);
        });
    </script>
</body>
</html>