<?php include 'navbar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Vrikaya Luxury Interiors</title>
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
            --v-light: #f9f9f9;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            overflow-x: hidden !important; /* Strict overflow control */
            background-color: var(--v-white);
        }

        /* --- STYLISH HERO SECTION --- */
        .contact-hero {
            height: 60vh;
            width: 100%;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=1600');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--v-white);
        }

        .hero-title h1 {
            font-size: clamp(35px, 8vw, 70px);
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

        /* --- CONTACT CONTENT SECTION --- */
        .contact-section { padding: 100px 0; }

        .info-card {
            background: var(--v-light);
            padding: 40px;
            border-radius: 15px;
            height: 100%;
            border: 1px solid #eee;
        }

        .info-item {
            display: flex;
            gap: 20px;
            margin-bottom: 35px;
        }

        .info-icon {
            width: 50px;
            height: 50px;
            background: var(--v-dark);
            color: var(--v-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            border-radius: 10px;
            flex-shrink: 0;
        }

        .info-content h5 {
            font-weight: 800;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .info-content p {
            font-size: 14px;
            color: #666;
            margin: 0;
            line-height: 1.6;
        }

        /* --- CONTACT FORM --- */
        .form-wrap {
            padding: 20px;
        }

        .form-wrap h2 {
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 30px;
        }

        .v-input {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            background: #fff;
            margin-bottom: 20px;
            font-family: inherit;
            outline: none;
            transition: 0.3s;
        }

        .v-input:focus { border-color: var(--v-gold); }

        .submit-btn {
            background: var(--v-dark);
            color: #fff;
            border: none;
            padding: 15px 40px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: 0.4s;
        }

        .submit-btn:hover { background: var(--v-gold); transform: translateY(-5px); }

        /* --- MAP SECTION --- */
        .map-container {
            height: 450px;
            width: 100%;
            filter: grayscale(1);
            transition: 0.5s;
        }

        .map-container:hover { filter: grayscale(0); }

        @media (max-width: 991px) {
            .contact-section { padding: 60px 0; }
            .info-card { margin-bottom: 50px; }
        }
    </style>
</head>
<body>

    <section class="contact-hero">
        <div class="hero-title" data-aos="zoom-out" data-aos-duration="1500">
            <h1>Connect With Us</h1>
            <p>Your Vision, Our Expertise</p>
        </div>
    </section>

    <section class="contact-section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="info-card">
                        <div class="info-item">
                            <div class="info-icon"><i class="fas fa-location-dot"></i></div>
                            <div class="info-content">
                                <h5>Our Headquarters</h5>
                                <p>Dhanbad, Jharkhand, India</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon"><i class="fas fa-phone-volume"></i></div>
                            <div class="info-content">
                                <h5>Direct Line</h5>
                                <p>+91 98355 96072</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon"><i class="fas fa-envelope-open-text"></i></div>
                            <div class="info-content">
                                <h5>Email Inquiry</h5>
                                <p>info@vrikaya.com</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon"><i class="fas fa-clock"></i></div>
                            <div class="info-content">
                                <h5>Business Hours</h5>
                                <p>Mon - Sat: 10:00 AM - 07:00 PM</p>
                            </div>
                        </div>
                        
                        <div class="mt-5">
                            <h6 class="fw-800 text-uppercase small mb-3">Follow Our Journey</h6>
                            <div class="d-flex gap-3">
                                <a href="#" style="color:var(--v-dark); font-size: 18px;"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" style="color:var(--v-dark); font-size: 18px;"><i class="fab fa-instagram"></i></a>
                                <a href="#" style="color:var(--v-dark); font-size: 18px;"><i class="fab fa-whatsapp"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7" data-aos="fade-left">
                    <div class="form-wrap">
                        <h2>Send an Inquiry</h2>
                        <form action="#">
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" class="v-input" placeholder="Full Name" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="email" class="v-input" placeholder="Email Address" required>
                                </div>
                                <div class="col-12">
                                    <input type="text" class="v-input" placeholder="Subject / Nature of Inquiry">
                                </div>
                                <div class="col-12">
                                    <textarea class="v-input" rows="5" placeholder="Your Message" required></textarea>
                                </div>
                                <div class="col-12 mt-2">
                                    <button type="submit" class="submit-btn">Send Message <i class="fas fa-paper-plane ms-2"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="map-section" data-aos="fade-up">
        <iframe class="map-container" 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d116834.009777953!2d86.3531327!3d23.7807085!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f6bc9dad1b1d1d%3A0xd647e305e584f23b!2sDhanbad%2C%20Jharkhand!5e0!3m2!1sen!2sin!4v1714000000000" 
            style="border:0;" allowfullscreen="" loading="lazy">
        </iframe>
    </section>

    <?php include 'footer.php'; ?>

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