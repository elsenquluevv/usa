<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="USA International Experts offers professional certification and training programs to enhance global career opportunities and professional growth.">
    
    <title>USA International Experts | Certification Center</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #0066cc; /* Apple Blue */
            --dark: #1d1d1f;    /* Apple Dark */
            --white: #ffffff;
            --bg-soft: #f5f5f7;
            --border-light: rgba(0, 0, 0, 0.08);
            --glass: rgba(255, 255, 255, 0.72);
            --transition: all 0.5s cubic-bezier(0.25, 0.1, 0.25, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            -webkit-font-smoothing: antialiased;
            background-color: var(--white);
            color: var(--dark);
        }
        
        #main-site-header { width: 100%; position: sticky; top: 0; z-index: 1000; transition: var(--transition); }

        /* --- MODERN TOPBAR --- */
        .topbar {
            background: #000;
            color: rgba(255, 255, 255, 0.9);
            padding: 8px 10%;
            font-size: 11px;
            font-weight: 400;
            display: flex;
            justify-content: space-between;
            align-items: center;
            letter-spacing: 0.3px;
        }
        .topbar-info { display: flex; gap: 25px; }
        .topbar-info div { display: flex; align-items: center; gap: 6px; }
        .topbar-info i { color: var(--primary); font-size: 10px; }
        .topbar-social a { color: white; opacity: 0.5; margin-left: 15px; text-decoration: none; transition: 0.3s; }
        .topbar-social a:hover { opacity: 1; color: var(--primary); }

        /* --- NAV HOLDER --- */
        .nav-holder {
            background: var(--glass);
            backdrop-filter: saturate(180%) blur(20px);
            border-bottom: 1px solid var(--border-light);
            transition: var(--transition);
        }

        nav {
            max-width: 1600px;
            margin: 0 auto;
            padding: 0 10%;
            height: 90px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: var(--transition);
        }

        .scrolled nav { height: 70px; }

        .logo-img { height: 90px; width: auto; transition: var(--transition); }

        /* --- PC MENU --- */
        .nav-menu { display: flex; align-items: center; gap: 35px; list-style: none; }
        .nav-menu li { position: relative; }
        .nav-menu li a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            font-size: 13.5px;
            transition: var(--transition);
            display: flex;
            align-items: center; gap: 4px;
            padding: 20px 0;
            opacity: 0.8;
        }
        
        .nav-menu li a:hover, .nav-menu li a.active { color: var(--primary); opacity: 1; }

        /* --- ANIMATED DROPDOWN (NEW) --- */
        .dropdown-menu {
            position: absolute; 
            top: 100%; 
            left: 50%;
            transform: translateX(-50%) translateY(15px);
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(15px);
            min-width: 220px;
            border-radius: 16px; 
            box-shadow: 0 20px 50px rgba(0,0,0,0.12);
            padding: 10px; 
            list-style: none;
            z-index: 100; 
            border: 1px solid var(--border-light);
            
            /* Animasiya üçün başlanğıc vəziyyəti */
            display: block; /* Görünürlük üçün opacity istifadə edirik */
            visibility: hidden;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.4s cubic-bezier(0.4, 0, 0.2, 1), 
                        transform 0.4s cubic-bezier(0.4, 0, 0.2, 1),
                        visibility 0.4s;
        }

        .dropdown:hover .dropdown-menu { 
            visibility: visible;
            opacity: 1; 
            transform: translateX(-50%) translateY(0px); 
            pointer-events: auto;
        }

        .dropdown-menu li a { 
            padding: 12px 18px; 
            font-size: 13px; 
            font-weight: 500; 
            border-radius: 10px; 
            transition: 0.2s;
            display: block;
            width: 100%;
            opacity: 1; /* Dropdown-un öz opacity-si idarə edir */
        }
        .dropdown-menu li a:hover { background: var(--bg-soft); color: var(--primary); }

        .nav-right { display: flex; align-items: center; gap: 20px; }
        
        .btn-quote {
            background: var(--dark);
            color: white !important;
            padding: 10px 24px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 13px;
            text-decoration: none;
            transition: var(--transition);
            border: 1px solid var(--dark);
        }
        .btn-quote:hover { background: transparent; color: var(--dark) !important; transform: scale(1.02); }

        /* --- MOBILE ELEMENTS --- */
        .mobile-trigger {
            display: none;
            cursor: pointer;
            width: 40px; height: 40px;
            background: var(--bg-soft);
            border-radius: 12px;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 5px;
            border: none;
        }
        .mobile-trigger span { width: 20px; height: 1.5px; background: var(--dark); border-radius: 2px; }

        .mobile-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: #fff;
            z-index: 2000;
            transform: translateY(-100%);
            transition: var(--transition);
            overflow-y: auto;
            padding: 20px 6%;
        }
        .mobile-overlay.active { transform: translateY(0); }

        .m-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .m-close { 
            width: 40px; height: 40px; border-radius: 50%; background: var(--bg-soft); 
            border: none; font-size: 18px; color: var(--dark); cursor: pointer;
        }

        .m-tabs { display: flex; gap: 20px; border-bottom: 2px solid #eee; margin-bottom: 25px; }
        .m-tab { padding: 10px 0; font-weight: 800; font-size: 14px; color: #999; cursor: pointer; position: relative; }
        .m-tab.active { color: var(--dark); }
        .m-tab.active::after { content: ''; position: absolute; bottom: -2px; left: 0; width: 100%; height: 2px; background: var(--primary); }

        .m-nav-section { margin-bottom: 20px; }
        .m-item-head {
            display: flex; justify-content: space-between; align-items: center;
            padding: 15px 0; font-size: 17px; font-weight: 700; color: var(--dark);
            border-bottom: 1px solid #eee; text-decoration: none;
        }
        .m-item-head.active { color: var(--primary); }

        .m-sub-box { background: var(--bg-soft); border-radius: 15px; padding: 10px; margin-top: 15px; }
        .m-sub-link {
            display: flex; justify-content: space-between; align-items: center;
            padding: 15px; text-decoration: none; border-radius: 10px;
        }
        .m-sub-link.active { background: #eaeff5; }
        .m-sub-info h4 { font-size: 15px; color: var(--dark); margin-bottom: 3px; }
        .m-sub-info p { font-size: 12px; color: #777; }
        .m-sub-link i { font-size: 12px; color: #ccc; }

        .m-footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; }
        .m-f-item { display: flex; align-items: center; gap: 10px; font-size: 13px; color: #777; margin-bottom: 10px; }

        @media (max-width: 1024px) {
            .topbar { display: none; }
            .nav-menu { display: none; }
            .mobile-trigger { display: flex; }
            .nav-holder { padding: 0 5%; }
            nav { padding: 0; height: 80px; }
            .logo-img { height: 80px; }
        }
    </style>
</head>
<body>

<header id="main-site-header">
    <div class="topbar">
        <div class="topbar-info">
            <div><i class="far fa-envelope"></i> info@usainternationalexperts.com</div>
            <div><i class="far fa-map"></i> Sheridan, WY 82801</div>
        </div>
        <div class="topbar-social">
            <a href="https://www.instagram.com/ukgcc.official/"><i class="fab fa-instagram"></i></a>
            
        </div>
    </div>

    <div class="nav-holder">
        <nav>
            <div class="nav-left">
                <a href="/"><img src="/images/sitelogo.png" alt="Logo" class="logo-img"></a>
            </div>

            <ul class="nav-menu">
                <li><a href="/">Home</a></li>
                <li class="dropdown">
                    <a href="javascript:void(0)">About <i class="fas fa-chevron-down" style="font-size: 9px; opacity: 0.5;"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="/about">Who we are</a></li>
                        <li><a href="/team">Our team</a></li>
                    </ul>
                </li>
                <li><a href="/instructors">Instructors</a></li>
                <li><a href="/blog">Blog</a></li>
                <li><a href="/contact">Contact</a></li>
                <li><a href="/certificate">Certificate ID</a></li>
                <li><a href="/accreditation">Accreditation</a></li>
            </ul>

            <div class="nav-right">
                <a href="/contact" class="btn-quote">Apply Now</a>
                <button class="mobile-trigger" id="open-mobile-btn" aria-label="Menyunu aç">
  <span class="sr-only">Menyu aç</span>
  ☰
</button>
<style>
.mobile-trigger {
  font-size: 30px;
}
</style>
</button>
            </div>
        </nav>
    </div>
</header>

<div class="mobile-overlay" id="mobile-menu">
    <div class="m-top">
        <img src="/images/sitelogo.png" alt="Logo" style="height: 90px;">
        <button class="m-close" id="close-mobile-btn"><i class="fas fa-times"></i></button>
    </div>

    <div class="m-tabs">
        <div class="m-tab active">Menu</div>
    </div>

    <div class="m-content">
        <div class="m-nav-section">
            <div class="m-sub-box">
                <p style="font-size: 11px; font-weight: 800; color: #94a3b8; padding: 0 15px 10px; text-transform: uppercase;">About</p>
                <a href="/about" class="m-sub-link">
                    <div class="m-sub-info"><h4>Who We Are</h4><p>Learn about our global mission and values.</p></div>
                    <i class="fas fa-chevron-right"></i>
                </a>
                <a href="/team" class="m-sub-link">
                    <div class="m-sub-info"><h4>Our Team</h4><p>Certified professionals driving excellence.</p></div>
                    <i class="fas fa-chevron-right"></i>
                </a>
            </div>
        </div>

        <a href="/instructors" class="m-item-head">Instructors <i class="fas fa-chevron-right" style="font-size: 12px; color:#ccc"></i></a>
        <a href="/certificate" class="m-item-head">Verify Certificate <i class="fas fa-chevron-right" style="font-size: 12px; color:#ccc"></i> </a>
        <a href="/blog" class="m-item-head">Resources & Blog <i class="fas fa-chevron-right" style="font-size: 12px; color:#ccc"></i></a>
        <a href="/contact" class="m-item-head">Contact Support <i class="fas fa-chevron-right" style="font-size: 12px; color:#ccc"></i></a>
        <a href="/accreditation" class="m-item-head">Accreditation <i class="fas fa-chevron-right" style="font-size: 12px; color:#ccc"></i></a>

        <div class="m-footer">
            <div class="m-f-item"><i class="fas fa-envelope" style="color: var(--primary);"></i> info@usainternationalexperts.com</div>
            <div class="m-f-item"><i class="fas fa-map-marker-alt" style="color: var(--primary);"></i> Sheridan, WY 82801, USA</div>
        </div>
    </div>
</div>

<script>
    function setActiveMenu() {
        const currentPath = window.location.pathname;
        const allLinks = document.querySelectorAll('.nav-menu a, .m-content a, .m-item-head');

        allLinks.forEach(link => {
            const linkPath = link.getAttribute('href');
            if (!linkPath || linkPath === "javascript:void(0)") return;

            const isActive = (currentPath === linkPath) || (currentPath === "/" && linkPath === "/index.php");
            
            if (isActive) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    }

    document.addEventListener('DOMContentLoaded', setActiveMenu);

    window.addEventListener('scroll', () => {
        const header = document.getElementById('main-site-header');
        window.scrollY > 40 ? header.classList.add('scrolled') : header.classList.remove('scrolled');
    });

    const openBtn = document.getElementById('open-mobile-btn');
    const closeBtn = document.getElementById('close-mobile-btn');
    const mobileOverlay = document.getElementById('mobile-menu');

    openBtn.onclick = () => {
        mobileOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    };

    closeBtn.onclick = () => {
        mobileOverlay.classList.remove('active');
        document.body.style.overflow = 'auto';
    };

    document.querySelectorAll('.m-content a').forEach(link => {
        link.onclick = () => {
            mobileOverlay.classList.remove('active');
            document.body.style.overflow = 'auto';
        };
    });
</script>

</body>
</html>