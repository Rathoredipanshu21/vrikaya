<?php include 'config/db.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700;800&display=swap" rel="stylesheet">

<style>
    /* ROOT-LEVEL PROTECTION USING UNIQUE ID */
    #hero-main-container {
        --h-primary-dark: #1B1B1B;
        --h-wood-gold: #AA864C;
        --h-gray-bg: #F9F9F9;
        --h-font: 'Montserrat', sans-serif;
        
        background-color: #fff;
        width: 100%;
        overflow: hidden;
        position: relative;
        font-family: var(--h-font);
    }

    #hero-main-container .hero-main-wrapper {
        min-height: 70vh;
        display: flex;
        align-items: center;
    }

    #hero-main-container .swiper {
        width: 100%;
        height: 100%;
    }

    /* TEXT CONTENT STYLING */
    #hero-main-container .hero-text-side {
        max-width: 600px;
        padding-right: 30px;
    }

    #hero-main-container .hero-main-title {
        font-size: clamp(32px, 5vw, 52px);
        font-weight: 300;
        color: var(--h-primary-dark);
        line-height: 1.1;
        letter-spacing: -1px;
        margin-bottom: 25px;
        text-transform: uppercase;
    }

    #hero-main-container .hero-main-title span {
        font-weight: 800;
        color: var(--h-wood-gold);
        display: block;
    }

    #hero-main-container .hero-main-desc {
        color: #666;
        font-size: 15px;
        line-height: 1.8;
        margin-bottom: 35px;
        border-left: 3px solid var(--h-wood-gold);
        padding-left: 20px;
    }

    #hero-main-container .hero-main-btn {
        display: inline-flex;
        align-items: center;
        padding: 15px 40px;
        background: var(--h-primary-dark);
        color: #fff !important;
        text-decoration: none;
        font-size: 13px;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-weight: 600;
        transition: 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        border: none;
    }

    #hero-main-container .hero-main-btn:hover {
        background: var(--h-wood-gold);
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(170, 134, 76, 0.3);
    }

    /* IMAGE STYLING */
    #hero-main-container .hero-img-side {
        position: relative;
        padding: 20px;
    }

    #hero-main-container .hero-main-img {
        width: 100%;
        height: 450px;
        object-fit: cover;
        border-radius: 4px;
        box-shadow: 25px 25px 0px var(--h-gray-bg);
        transition: 0.5s ease;
    }

    /* SWIPER BULLETS */
    #hero-main-container .swiper-pagination-bullet {
        width: 12px;
        height: 12px;
        background: var(--h-primary-dark);
        opacity: 0.3;
    }

    #hero-main-container .swiper-pagination-bullet-active {
        background: var(--h-wood-gold) !important;
        width: 30px;
        border-radius: 20px;
        opacity: 1 !important;
    }

    /* RESPONSIVE FIXES */
    @media (max-width: 991px) {
        #hero-main-container .hero-main-wrapper {
            padding: 60px 0;
            text-align: center;
        }
        #hero-main-container .hero-text-side {
            padding-right: 0;
            margin-bottom: 50px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        #hero-main-container .hero-main-img {
            height: 350px;
            box-shadow: 15px 15px 0px var(--h-gray-bg);
        }
        #hero-main-container .hero-main-desc {
            border-left: none;
            border-top: 3px solid var(--h-wood-gold);
            padding-left: 0;
            padding-top: 15px;
        }
    }
</style>

<section id="hero-main-container">
    <div class="swiper heroSwiper">
        <div class="swiper-wrapper">
            <?php
            $query = "SELECT * FROM hero_slides ORDER BY id DESC";
            $result = mysqli_query($conn, $query);
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="swiper-slide">
                <div class="container hero-main-wrapper">
                    <div class="row align-items-center w-100 m-0">
                        <div class="col-lg-6 order-2 order-lg-1">
                            <div class="hero-text-side" data-aos="fade-up" data-aos-delay="100">
                                <h1 class="hero-main-title"><?php echo $row['title']; ?></h1>
                                <p class="hero-main-desc"><?php echo $row['description']; ?></p>
                                <a href="<?php echo $row['btn_link']; ?>" class="hero-main-btn">Explore Collection</a>
                            </div>
                        </div>
                        <div class="col-lg-6 order-1 order-lg-2">
                            <div class="hero-img-side" data-aos="zoom-in" data-aos-delay="300">
                                <img src="uploads/hero-banner/<?php echo $row['image_path']; ?>" alt="Collection Banner" class="hero-main-img">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                }
            } else {
                echo "<div class='swiper-slide'><div class='container text-center py-5'><h1>No Banners Found</h1></div></div>";
            }
            ?>
        </div>
        <div class="swiper-pagination"></div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    // Initialize AOS
    AOS.init({ 
        duration: 1200, 
        once: true,
        mirror: false 
    });

    // Initialize Swiper with unique variable name to prevent JS conflicts
    var heroMainSwiper = new Swiper(".heroSwiper", {
        loop: true,
        speed: 1200,
        effect: 'fade',
        fadeEffect: { crossFade: true },
        autoplay: { 
            delay: 5000,
            disableOnInteraction: false 
        },
        pagination: { 
            el: ".swiper-pagination", 
            clickable: true 
        },
        on: {
            slideChangeTransitionStart: function () {
                // Refresh AOS animations on slide change
                AOS.refresh();
            }
        }
    });
</script>