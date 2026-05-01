<?php 
include 'config/db.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fluted Panels Collection | Vrikaya</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* ISOLATED SCOPE USING REQUESTED ID AND CLASS */
        #category-slider-container.category-slider-container {
            width: 70%; /* Centered at 60% width */
            margin: 50px auto; /* Centered in the screen */
            font-family: 'Montserrat', sans-serif;
            border-radius: 15px;
            overflow: hidden; /* Important to keep children inside rounded corners */
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        /* TOP BANNER AREA */
        #category-slider-container .cat-slider-banner {
            width: 100%;
            height: auto;
            position: relative;
        }

        #category-slider-container .cat-slider-banner img {
            width: 100%;
            display: block; /* Removes bottom space */
        }

        /* BANNER OVERLAY TEXT */
        #category-slider-container .banner-text {
            position: absolute;
            top: 50%;
            right: 8%;
            transform: translateY(-50%);
            text-align: left;
            max-width: 350px;
        }

        #category-slider-container .banner-text h1 {
            font-size: clamp(24px, 4vw, 36px);
            color: #333;
            font-weight: 300;
            line-height: 1.2;
            margin: 0;
        }

        #category-slider-container .banner-text h1 span {
            font-weight: 800;
            display: block;
        }

        /* BOTTOM SLIDER AREA */
        #category-slider-container .cat-slider-bottom {
            background-color: #555; /* Dark background per image_3.png */
            padding: 20px 0;
        }

        /* SWIPER SETTINGS */
        #category-slider-container .swiper {
            width: 100%;
            padding: 0 4%; /* Some breathing room on sides */
        }

        /* THE CARD STYLE PER image_3.png */
        #category-slider-container .category-card-wrap {
            text-decoration: none;
            display: block;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            transition: transform 0.3s ease;
        }

        #category-slider-container .category-card-wrap:hover {
            transform: translateY(-5px);
        }

        #category-slider-container .card-image {
            width: 100%;
            height: 250px; /* Fixed height for visual consistency */
            overflow: hidden;
        }

        #category-slider-container .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        #category-slider-container .card-label {
            text-align: center;
            padding: 15px 10px;
        }

        #category-slider-container .card-label h3 {
            font-size: 14px;
            color: #333;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
        }

        /* NAVIGATION BUTTONS */
        #category-slider-container .swiper-button-next,
        #category-slider-container .swiper-button-prev {
            color: #fff;
            background: rgba(0,0,0,0.3);
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }

        #category-slider-container .swiper-button-next:after,
        #category-slider-container .swiper-button-prev:after {
            font-size: 18px;
            font-weight: bold;
        }

        /* MOBILE RESPONSIVENESS */
        @media (max-width: 1400px) {
            #category-slider-container.category-slider-container { width: 80%; }
        }

        @media (max-width: 992px) {
            #category-slider-container.category-slider-container { width: 95%; margin: 20px auto; }
            #category-slider-container .banner-text { max-width: 200px; right: 5%; }
            #category-slider-container .card-image { height: 180px; }
        }

        @media (max-width: 576px) {
            #category-slider-container .banner-text { position: static; transform: none; padding: 20px; background: #fff; text-align: center; max-width: 100%; }
            #category-slider-container .banner-text h1 span { display: inline; }
            #category-slider-container .swiper { padding: 0 10%; }
        }
    </style>
</head>
<body>

    <div class="category-slider-container" id="category-slider-container">
        
        <div class="cat-slider-banner">
            <img src="Assets/cat-bc.webp" alt="Interior Design Banner">
            
            <!-- <div class="banner-text">
                <h1>Elevate your Walls <span>with Fluted Panels</span></h1>
            </div> -->
        </div>

        <div class="cat-slider-bottom">
            <div class="swiper catSwiper">
                <div class="swiper-wrapper">
                    
                    <?php
                    // Fetch real categories from the database
                    $query = "SELECT * FROM categories ORDER BY id ASC";
                    $result = mysqli_query($conn, $query);

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <div class="swiper-slide">
                        <a href="category_details.php?id=<?php echo $row['id']; ?>" class="category-card-wrap">
                            <div class="card-image">
                                <img src="uploads/category/<?php echo $row['category_image']; ?>" alt="<?php echo htmlspecialchars($row['category_name']); ?>">
                            </div>
                            <div class="card-label">
                                <h3><?php echo htmlspecialchars($row['category_name']); ?></h3>
                            </div>
                        </a>
                    </div>
                    <?php 
                        }
                    }
                    ?>

                </div>
                
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        var swiper = new Swiper(".catSwiper", {
            slidesPerView: 5, /* Shows 5 per image_3.png */
            spaceBetween: 20,
            loop: true, /* Infinite loop, never ends */
            autoplay: {
                delay: 2000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            breakpoints: {
                320: { slidesPerView: 1.5, spaceBetween: 10 },
                576: { slidesPerView: 2, spaceBetween: 15 },
                768: { slidesPerView: 3, spaceBetween: 20 },
                1200: { slidesPerView: 5, spaceBetween: 20 }
            }
        });
    </script>
</body>
</html>