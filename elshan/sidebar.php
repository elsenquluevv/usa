<?php
session_start();
// 1. Təhlükəsizlik: Giriş yoxlanışı
if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

// 2. Çıxış (Logout) funksiyası
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Admin Panel</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        :root {
            --primary: #6366f1;
            --primary-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            --secondary: #a855f7;
            --bg-body: #f8fafc;
            --sidebar-width: 280px;
            --sidebar-collapsed-width: 75px;
            --transition: all 0.4s cubic-bezier(0.25, 1, 0.3, 1);
            --glass: rgba(255, 255, 255, 0.7);
        }

        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0; padding: 0; box-sizing: border-box;
        }

        body {
            background-color: var(--bg-body);
            overflow-x: hidden;
            transition: var(--transition);
        }

        /* --- Həndəsi və Dinamik Fon Animasiyası --- */
        .geo-bg {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: -1;
            overflow: hidden;
            background: linear-gradient(120deg, #f8fafc 0%, #eef2ff 100%);
        }

        .circle {
            position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.12;
            animation: float 20s infinite alternate ease-in-out;
        }
        .circle-1 { width: 500px; height: 500px; background: var(--primary); top: -10%; right: -5%; }
        .circle-2 { width: 400px; height: 400px; background: var(--secondary); bottom: -10%; left: -5%; animation-delay: -5s; }
        .circle-3 { width: 300px; height: 300px; background: #0ea5e9; top: 40%; left: 15%; opacity: 0.08; }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(50px, 80px) rotate(15deg); }
        }

        /* --- Modern Glassmorphism Sidebar --- */
        .main-sidebar {
            width: var(--sidebar-width) !important;
            background: var(--glass) !important;
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(0,0,0,0.05) !important;
            box-shadow: 10px 0 30px rgba(0,0,0,0.02) !important;
            transition: var(--transition) !important;
        }

        .brand-link {
            padding: 30px 20px !important;
            border-bottom: 1px solid rgba(0,0,0,0.05) !important;
            text-align: center;
        }

        .brand-text {
            font-weight: 800 !important;
            font-size: 1.4rem !important;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
        }

        /* Nav Linkləri Stilize */
        .nav-sidebar .nav-link {
            border-radius: 14px !important;
            padding: 14px 18px !important;
            margin: 5px 12px;
            color: #64748b !important;
            font-weight: 600;
            transition: var(--transition);
            display: flex; align-items: center;
        }

        .nav-sidebar .nav-link i { font-size: 1.1rem; margin-right: 12px; width: 25px; text-align: center; }

        .nav-sidebar .nav-link:hover {
            background: rgba(99, 102, 241, 0.05) !important;
            color: var(--primary) !important;
            transform: translateX(5px);
        }

        .nav-sidebar .nav-link.active {
            background: var(--primary-gradient) !important;
            color: #fff !important;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.25) !important;
        }

        .nav-sidebar .nav-link.active i { color: #fff !important; }

        /* --- Header & Content --- */
        .main-header {
            background: rgba(255, 255, 255, 0.6) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05) !important;
            margin-left: var(--sidebar-width) !important;
            transition: var(--transition) !important;
            padding: 15px 25px;
        }

        .content-wrapper {
            margin-left: var(--sidebar-width) !important;
            background: transparent !important;
            transition: var(--transition) !important;
            padding: 30px;
        }

        .toggle-btn {
            background: #fff; border: 1px solid #e2e8f0;
            width: 45px; height: 45px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: var(--transition);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }

        .toggle-btn:hover { background: var(--primary); color: #fff; transform: rotate(90deg); }

        /* --- Responsivlik (Mobil Uyğunluq) --- */
        @media (max-width: 991.98px) {
            .main-sidebar { transform: translateX(-100%); }
            .main-header, .content-wrapper { margin-left: 0 !important; }
            body.sidebar-open .main-sidebar { transform: translateX(0); }
            .sidebar-overlay {
                position: fixed; top: 0; left: 0; width: 100%; height: 100%;
                background: rgba(0,0,0,0.15); backdrop-filter: blur(4px);
                z-index: 1040; display: none;
            }
            body.sidebar-open .sidebar-overlay { display: block; }
        }

        /* Desktop Collapse */
        body.sidebar-collapse .main-sidebar { width: var(--sidebar-collapsed-width) !important; }
        body.sidebar-collapse .main-header, 
        body.sidebar-collapse .content-wrapper { margin-left: var(--sidebar-collapsed-width) !important; }
        body.sidebar-collapse .brand-text, body.sidebar-collapse .nav-link p { display: none; }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">

    <div class="geo-bg">
        <div class="circle circle-1"></div>
        <div class="circle circle-2"></div>
        <div class="circle circle-3"></div>
    </div>

    <div class="sidebar-overlay" id="overlay"></div>

    <div class="wrapper">

        <nav class="main-header navbar navbar-expand">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <div id="sidebarToggle" class="toggle-btn">
                        <i class="fas fa-bars-staggered"></i>
                    </div>
                </li>
            </ul>

            <ul class="navbar-nav ml-auto">
                <li class="nav-item d-flex align-items-center">
                    <div class="text-right mr-3 d-none d-sm-block">
                        <span class="d-block font-weight-bold" style="font-size: 0.9rem;"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                        <small class="text-muted">Administrator</small>
                    </div>
                    <a href="?logout" class="btn btn-sm btn-light text-danger shadow-sm border-0" style="border-radius: 10px; padding: 8px 15px;">
                        <i class="fas fa-power-off"></i> Çıxış
                    </a>
                </li>
            </ul>
        </nav>

        <aside class="main-sidebar">
            <a href="dashboard.php" class="brand-link">
                <span class="brand-text">PREMIUM OS</span>
            </a>

            <div class="sidebar">
                <nav class="mt-4">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                        <?php 
                            $current_page = basename($_SERVER['PHP_SELF']); 
                        ?>
                        <li class="nav-item">
                            <a href="dashboard.php" class="nav-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                                <i class="fas fa-chart-pie"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="certificates.php" class="nav-link <?php echo $current_page == 'certificates.php' ? 'active' : ''; ?>">
                                <i class="fas fa-award"></i>
                                <p>Sertifikatlar</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="programes.php" class="nav-link <?php echo $current_page == 'programes.php' ? 'active' : ''; ?>">
                                <i class="fas fa-graduation-cap"></i>
                                <p>Təlimlər</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="blog.php" class="nav-link <?php echo $current_page == 'blog.php' ? 'active' : ''; ?>">
                                <i class="fas fa-newspaper"></i>
                                <p>Blog İdarəetmə</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <div class="content-wrapper">
            <div class="container-fluid">
                <div class="card border-0 shadow-none" style="background: rgba(255,255,255,0.4); border-radius: 24px; backdrop-filter: blur(5px);">
                    <div class="card-body p-4">
                        <h1 style="font-weight: 800; letter-spacing: -1.5px;">Salam, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! 👋</h1>
                        <p class="text-muted" style="font-size: 1.1rem;">Ultra modern idarəetmə panelinə xoş gəldiniz.</p>
                    </div>
                </div>

                </div>
        </div>

    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            const body = $('body');
            const toggleBtn = $('#sidebarToggle');
            const overlay = $('#overlay');

            // Sidebar-ı aç/bağla (Mobil və Desktop dəstəyi ilə)
            toggleBtn.on('click', function() {
                if ($(window).width() > 991) {
                    body.toggleClass('sidebar-collapse');
                } else {
                    body.toggleClass('sidebar-open');
                }
            });

            // Mobildə overlay klikləndikdə bağla
            overlay.on('click', function() {
                body.removeClass('sidebar-open');
            });

            // Ekran ölçüsü dəyişdikdə təmizləmə
            $(window).resize(function() {
                if ($(window).width() > 991) {
                    body.removeClass('sidebar-open');
                }
            });
        });
    </script>
</body>
</html>