<style>
    /* Scoped container for the Vrikaya Floating CTA */
    .vrikaya-cta-wrapper {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .whatsapp-floating-btn {
        width: 65px;
        height: 65px;
        background-color: #25d366; /* Official WhatsApp Green */
        color: #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        text-decoration: none;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        position: relative;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    /* Vrikaya Professional Gold Glowing Effect */
    .whatsapp-floating-btn::before {
        content: '';
        position: absolute;
        inset: -5px;
        border: 2px solid #AA864C; /* Vrikaya Brand Gold */
        border-radius: 50%;
        animation: vrikaya-gold-glow 2s infinite;
        opacity: 0;
    }

    .whatsapp-floating-btn:hover {
        transform: scale(1.1) translateY(-10px);
        background-color: #1B1B1B; /* Vrikaya Dark */
        color: #AA864C; /* Vrikaya Gold */
    }

    /* Smooth Bouncing Animation */
    .whatsapp-floating-btn i {
        animation: vrikaya-icon-bounce 3s infinite;
    }

    @keyframes vrikaya-gold-glow {
        0% {
            transform: scale(0.9);
            opacity: 1;
            box-shadow: 0 0 0 0 rgba(170, 134, 76, 0.7);
        }
        70% {
            transform: scale(1.2);
            opacity: 0.3;
            box-shadow: 0 0 0 15px rgba(170, 134, 76, 0);
        }
        100% {
            transform: scale(1.3);
            opacity: 0;
        }
    }

    @keyframes vrikaya-icon-bounce {
        0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
        40% {transform: translateY(-6px);}
        60% {transform: translateY(-3px);}
    }

    /* Responsive for smaller devices */
    @media (max-width: 768px) {
        .vrikaya-cta-wrapper {
            bottom: 20px;
            right: 20px;
        }
        .whatsapp-floating-btn {
            width: 58px;
            height: 58px;
            font-size: 28px;
        }
    }
</style>

<div class="vrikaya-cta-wrapper">
    <a href="https://wa.me/919835596072?text=Hello%20Vrikaya,%20I%20am%20interested%20in%20your%20luxury%20interior%20collections." 
       class="whatsapp-floating-btn" 
       target="_blank" 
       title="Consult with Vrikaya on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
</div>