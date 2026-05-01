<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: Login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vrikaya Central | Control Panel</title>
    <link rel="icon" type="image/png" href="../Assets/logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand-dark: #1B1B1B;
            --brand-gold: #AA864C;
            --brand-gray: #4E4E4E;
            --sidebar-bg: #121212;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fcfcfc;
            color: #1e293b;
            overflow: hidden;
        }

        /* --- Sidebar Update --- */
        .sidebar {
            background: var(--sidebar-bg);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100vh;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(170, 134, 76, 0.1);
        }
        
        .sidebar-nav {
            flex-grow: 1;
            overflow-y: auto;
            padding: 1rem 0.75rem;
        }

        .logo-box {
            padding: 1.5rem;
            background: #000;
            border-bottom: 1px solid rgba(170, 134, 76, 0.2);
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: #888;
            font-weight: 500;
            font-size: 0.85rem;
            border-radius: 4px; /* Minimalist wood style */
            transition: all 0.3s ease;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar-link:hover {
            background: rgba(170, 134, 76, 0.05);
            color: var(--brand-gold);
            transform: translateX(5px);
        }

        .sidebar-link.active {
            background: var(--brand-gold);
            color: white;
            box-shadow: 0 10px 15px -3px rgba(170, 134, 76, 0.2);
        }
        
        .sidebar-link i { width: 32px; font-size: 1rem; }

        .nav-label {
            font-size: 0.65rem;
            text-transform: uppercase;
            color: #555;
            padding: 24px 16px 8px;
            font-weight: 800;
            letter-spacing: 0.2em;
        }

        /* --- Header & Content --- */
        .glass-header {
            background: white;
            border-bottom: 1px solid #eee;
        }

        .top-accent {
            height: 3px;
            background: linear-gradient(90deg, var(--brand-dark), var(--brand-gold), var(--brand-gray));
            width: 100%;
        }

        .user-pill {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(170, 134, 76, 0.1);
            padding: 12px;
            border-radius: 4px;
            margin: 12px;
        }

        @media (max-width: 768px) {
            .sidebar { position: fixed; left: -100%; z-index: 100; width: 280px; }
            .sidebar.active { left: 0; }
        }
    </style>
</head>
<body>

    <div id="overlay" class="fixed inset-0 bg-black/60 z-[90] hidden backdrop-blur-sm"></div>

    <div class="flex h-screen">
        <aside id="sidebar" class="sidebar w-72 flex-shrink-0">
            <div class="logo-box">
                <div class="flex items-center gap-4">
                    <img src="../Assets/logo.png" alt="Logo" class="w-10 h-10">
                    <div>
                        <h1 class="text-white font-bold text-lg leading-none tracking-widest">VRIKAYA</h1>
                        <span class="text-[var(--brand-gold)] text-[9px] font-black uppercase tracking-[0.2em]">Management Console</span>
                    </div>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-label">System Overview</div>
                <a href="dashboard.php" class="sidebar-link active" target="content-frame">
                    <i class="fa-solid fa-gauge-high"></i> Dashboard
                </a>

                <div class="nav-label">Store Content</div>
                <a href="manage_hero.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-layer-group"></i> Hero Slides
                </a>
                <a href="manage-categories.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-layer-group"></i> Categories
                </a>
                <a href="manage_products.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-couch"></i> Inventory
                </a>
                <a href="manage_coupons.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-tags"></i> Coupons
                </a>
                <!-- <a href="add_services.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> Louver Range
                </a>-->
                <a href="add_gallery.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-images"></i> Lookbook
                </a> 
                <a href="manage_orders.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-cart-flatbed"></i> Order Queue
                </a>

                <div class="nav-label">CRM & People</div>
                <a href="add_teams.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-users-gear"></i> Our Team
                </a>
                <a href="manage_enquiries.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-envelope-open-text"></i> Enquiries
                </a>

                <div class="nav-label">Privacy</div>
                <a href="change-password.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-key"></i> Security
                </a>
            </nav>

            <div class="user-pill">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <img src="https://ui-avatars.com/api/?name=Vrikaya+Admin&background=AA864C&color=fff" class="w-10 h-10 rounded-sm border border-white/10">
                        <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-[#121212] rounded-full"></span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold text-white truncate">Main Administrator</p>
                        <a href="logout.php" class="text-[9px] text-[var(--brand-gold)] hover:text-white flex items-center gap-1 font-black uppercase tracking-widest transition">
                            <i class="fa-solid fa-power-off"></i> Sign Out
                        </a>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <div class="top-accent"></div>
            <header class="glass-header h-20 flex items-center justify-between px-8">
                <div class="flex items-center gap-6">
                    <button id="menu-toggle" class="md:hidden w-12 h-12 flex items-center justify-center rounded-sm bg-gray-100 text-[var(--brand-dark)]">
                        <i class="fa-solid fa-bars-staggered text-xl"></i>
                    </button>
                    <div class="flex flex-col">
                        <h2 id="page-title" class="text-xl font-extrabold text-[var(--brand-dark)] tracking-tight">Enterprise Dashboard</h2>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Vrikaya Logistics & Management</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <a href="../index.php" target="_blank" class="hidden lg:flex items-center gap-2 text-[10px] font-black text-[var(--brand-dark)] hover:bg-[var(--brand-dark)] hover:text-white transition-all border-2 border-[var(--brand-dark)] px-5 py-2.5 rounded-sm uppercase tracking-wider">
                        <i class="fa-solid fa-globe"></i> Visit Store
                    </a>
                    <button onclick="toggleFullScreen()" class="w-12 h-12 rounded-sm bg-gray-50 border border-gray-200 text-[var(--brand-dark)] flex items-center justify-center transition-all">
                        <i id="fullscreen-icon" class="fa-solid fa-expand"></i>
                    </button>
                </div>
            </header>

            <main class="flex-1 relative overflow-hidden bg-[#fdfdfd]">
                <iframe id="content-frame" name="content-frame" src="dashboard.php" class="w-full h-full border-none" allowfullscreen></iframe>
            </main>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const menuToggle = document.getElementById('menu-toggle');
        const links = document.querySelectorAll('.sidebar-link');
        const pageTitle = document.getElementById('page-title');

        function toggleSidebar() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('hidden');
        }

        menuToggle.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);

        links.forEach(link => {
            link.addEventListener('click', function() {
                links.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
                if(pageTitle) pageTitle.textContent = this.textContent.trim();
                if(window.innerWidth < 768) toggleSidebar();
            });
        });

        function toggleFullScreen() {
            const icon = document.getElementById('fullscreen-icon');
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen();
                icon.classList.replace('fa-expand', 'fa-compress');
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                    icon.classList.replace('fa-compress', 'fa-expand');
                }
            }
        }
    </script>
</body>
</html>