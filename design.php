<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vrikaya | Premium Reveal Section</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Scoped Container to prevent affecting other pages */
        .design-vrikaya-outer {
            position: relative;
            width: 100%;
            /* 300vh total scroll depth for 3 slides at 100% each */
            height: 300vh; 
            background: #000;
        }

        .vrikaya-sticky-container {
            position: sticky;
            top: 0;
            width: 100%;
            /* Locked Height */
            height: 80vh; 
            overflow: hidden;
        }

        .v-panel {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            align-items: flex-end;
            will-change: transform;
            /* Smooth horizontal slide transition */
            transition: transform 0.7s cubic-bezier(0.19, 1, 0.22, 1);
        }

        /* Depth Shadow for the "Overlay" effect */
        .v-panel::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to right, rgba(0,0,0,0.7) 0%, transparent 15%, transparent 85%, rgba(0,0,0,0.3) 100%);
            z-index: 1;
        }

        /* Content Styling */
        .v-content-box {
            position: relative;
            z-index: 10;
            padding: 0 0 60px 8%;
            color: #fff;
            width: 100%;
        }

        .v-subtitle {
            color: #AA864C;
            font-weight: 400;
            letter-spacing: 6px;
            text-transform: uppercase;
            font-size: 12px;
            display: block;
            margin-bottom: 10px;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.6s ease 0.4s;
        }

        .v-title {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: clamp(2rem, 5vw, 5rem); /* Responsive font sizing */
            line-height: 0.9;
            text-transform: uppercase;
            letter-spacing: -2px;
            margin: 0;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.5s;
        }

        /* Active State Animations */
        .v-panel.is-visible .v-subtitle {
            opacity: 1;
            transform: translateY(0);
        }

        .v-panel.is-visible .v-title {
            opacity: 1;
            transform: translateY(0);
        }

        /* Responsive Breakpoints */
        @media (max-width: 1024px) {
            .v-content-box { padding: 0 0 50px 6%; }
        }

        @media (max-width: 768px) {
            .vrikaya-sticky-container { height: 70vh; }
            .v-subtitle { letter-spacing: 3px; font-size: 10px; }
            .v-content-box { padding: 0 5% 40px 5%; text-align: center; }
            .v-title { letter-spacing: 0; }
        }
    </style>
</head>
<body>

    <div class="design-vrikaya-outer" id="triggerArea">
        <div class="vrikaya-sticky-container">
            
            <section class="v-panel" id="p3" style="background-image: url('Assets/5.jpg'); z-index: 1;">
                <div class="v-content-box">
                    <span class="v-subtitle">Built for Strength</span>
                    <h1 class="v-title">Premium Plywood</h1>
                </div>
            </section>

            <section class="v-panel" id="p2" style="background-image: url('Assets/1.jpg'); z-index: 2;">
                <div class="v-content-box">
                    <span class="v-subtitle">Architectural Style</span>
                    <h1 class="v-title">Ceiling Panels</h1>
                </div>
            </section>

            <section class="v-panel is-visible" id="p1" style="background-image: url('Assets/2.jpeg'); z-index: 3;">
                <div class="v-content-box">
                    <span class="v-subtitle">Luxury Finishes</span>
                    <h1 class="v-title">Stylish Laminates</h1>
                </div>
            </section>

        </div>
    </div>

    <script>
        document.addEventListener('scroll', () => {
            const container = document.getElementById('triggerArea');
            const p1 = document.getElementById('p1');
            const p2 = document.getElementById('p2');
            const p3 = document.getElementById('p3');
            
            const scrollPos = window.scrollY;
            const containerTop = container.offsetTop;
            const viewH = window.innerHeight;
            const relativeScroll = scrollPos - containerTop;

            if (relativeScroll >= 0) {
                // Calculation for Panel 1 Peeling away
                let progress1 = (relativeScroll / viewH) * 100;
                
                if (progress1 <= 100) {
                    p1.style.transform = `translateX(-${progress1}%)`;
                    p1.classList.add('is-visible');
                    p2.classList.remove('is-visible');
                } else {
                    p1.style.transform = `translateX(-100%)`;
                    p1.classList.remove('is-visible');
                }

                // Calculation for Panel 2 Peeling away
                if (relativeScroll > viewH) {
                    let progress2 = ((relativeScroll - viewH) / viewH) * 100;
                    if (progress2 <= 100) {
                        p2.style.transform = `translateX(-${progress2}%)`;
                        p2.classList.add('is-visible');
                        p3.classList.remove('is-visible');
                    } else {
                        p2.style.transform = `translateX(-100%)`;
                        p2.classList.remove('is-visible');
                        p3.classList.add('is-visible'); // Final panel visible
                    }
                } else if (progress1 > 50) {
                    // Show Panel 2 text when Panel 1 is halfway gone
                    p2.classList.add('is-visible');
                }
            } else {
                // Reset to default
                p1.style.transform = `translateX(0%)`;
                p2.style.transform = `translateX(0%)`;
                p1.classList.add('is-visible');
            }
        });
    </script>

</body>
</html>