<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* STICKY NAV FIX: We use a wrapper for overflow instead of body/html */
    .vrikaya-page-wrapper {
        overflow-x: hidden;
        width: 100%;
    }

    #vrikaya-footer-wrapper {
        --f-dark: #1B1B1B;
        --f-gold: #AA864C;
        --f-white: #FFFFFF;
        --f-gray: #777777;
        --f-font: 'Montserrat', sans-serif;
        
        background-color: var(--f-dark);
        color: var(--f-white);
        font-family: var(--f-font);
        padding-top: 80px;
        position: relative;
        /* Removed global overflow-x hidden to keep Navbar Sticky */
    }

    /* BRANDING SECTION */
    #vrikaya-footer-wrapper .footer-brand-box {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        text-decoration: none;
    }
    #vrikaya-footer-wrapper .footer-brand-name {
        color: var(--f-white);
        font-size: 24px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 3px;
    }

    #vrikaya-footer-wrapper .footer-title {
        font-size: 15px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 30px;
        color: var(--f-gold);
    }

    #vrikaya-footer-wrapper .footer-about p {
        font-size: 14px;
        line-height: 1.8;
        color: #bbb;
        margin-bottom: 25px;
    }

    /* SOCIAL ICONS */
    #vrikaya-footer-wrapper .social-icons {
        display: flex;
        gap: 12px;
    }
    #vrikaya-footer-wrapper .social-icons a {
        width: 38px;
        height: 38px;
        background: rgba(255,255,255,0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        text-decoration: none;
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(255,255,255,0.1);
    }
    #vrikaya-footer-wrapper .social-icons a:hover {
        background: var(--f-gold);
        border-color: var(--f-gold);
        transform: translateY(-5px);
    }

    /* LINKS */
    #vrikaya-footer-wrapper .quick-links ul {
        list-style: none;
        padding: 0;
    }
    #vrikaya-footer-wrapper .quick-links ul li { margin-bottom: 12px; }
    #vrikaya-footer-wrapper .quick-links ul li a {
        color: #bbb;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
    }
    #vrikaya-footer-wrapper .quick-links ul li a:hover {
        color: var(--f-gold);
        padding-left: 8px;
    }

    /* NEWSLETTER */
    #vrikaya-footer-wrapper .newsletter-input {
        width: 100%;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        padding: 14px;
        color: #fff;
        font-size: 13px;
        margin-bottom: 10px;
    }
    #vrikaya-footer-wrapper .newsletter-btn {
        background: var(--f-gold);
        color: #fff;
        border: none;
        padding: 14px;
        width: 100%;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
    }

    /* BOTTOM BAR */
    #vrikaya-footer-wrapper .footer-bottom {
        border-top: 1px solid rgba(255,255,255,0.08);
        margin-top: 60px;
        padding: 30px 0;
        font-size: 12px;
        color: #888;
    }
    #vrikaya-footer-wrapper .credit-link {
        color: var(--f-gold);
        text-decoration: none;
        font-weight: 700;
    }

    @media (max-width: 768px) {
        #vrikaya-footer-wrapper { text-align: center; }
        #vrikaya-footer-wrapper .social-icons { justify-content: center; }
        #vrikaya-footer-wrapper .footer-brand-box { justify-content: center; }
    }
</style>

<div class="vrikaya-page-wrapper">
    
    <footer id="vrikaya-footer-wrapper">
        <div class="container">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-4 footer-about">
                    <a href="index.php" class="footer-brand-box">
                        <img src="Assets/logo.png" alt="Vrikaya" style="height: 50px; filter: brightness(0) invert(1);">
                        <span class="footer-brand-name">Vrikaya</span>
                    </a>
                    <p>Experience the pinnacle of interior luxury with our premium Charcoal Louvers. We bring high-end tech aesthetics and motion design to your living spaces.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-6 quick-links">
                    <h4 class="footer-title">Navigation</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="product.php">Products</a></li>
                        <li><a href="about.php">Our Story</a></li>
                        <li><a href="contact.php">Get in Touch</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-6">
                    <h4 class="footer-title">Office</h4>
                    <p style="font-size: 14px; color: #bbb; line-height: 1.8;">
                        Dhanbad, Jharkhand<br>
                        India - 826001<br><br>
                        <i class="fas fa-phone-alt" style="color:var(--f-gold);"></i> +91 98355 96072<br>
                        <i class="fas fa-envelope" style="color:var(--f-gold);"></i> info@vrikaya.com
                    </p>
                </div>

                <div class="col-lg-3">
                    <h4 class="footer-title">Newsletter</h4>
                    <form action="#">
                        <input type="email" class="newsletter-input" placeholder="Email Address" required>
                        <button type="submit" class="newsletter-btn">Subscribe</button>
                    </form>
                    <div class="mt-4">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/8/89/Razorpay_logo.svg" alt="Razorpay" style="height: 20px; filter: brightness(0) invert(1); opacity: 0.6;">
                        <p style="font-size: 10px; margin-top: 5px; color: #666;">SECURE RAZORPAY GATEWAY</p>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="m-0">&copy; <?php echo date('Y'); ?> Vrikaya. Built for luxury.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                        <p class="m-0">Designed & Developed by <a href="https://akcsgroup.com/" target="_blank" class="credit-link">AK Consulting and Services</a></p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

</div>