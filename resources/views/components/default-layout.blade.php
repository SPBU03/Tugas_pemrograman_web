<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Rental Mobil</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icon -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <style>

        :root{
            --primary: #54E0DE;
            --primary-soft: #D9FBFA;
            --secondary: #173A70;
            --bg: #EEF4F7;
            --card: #FFFFFF;
            --text: #1C2B4A;
            --muted: #7C8BA1;
            --shadow: 0 8px 20px rgba(0,0,0,.05);
        }

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            background: var(--bg);
            font-family:'Poppins', sans-serif;
            overflow-x:hidden;
        }

        /* MAIN CONTENT */

        .main-content{
            padding:30px;
        }

        /* NAVBAR */

        .navbar-custom{
            background:white;
            border-radius:30px;
            padding:20px 25px;
            box-shadow:var(--shadow);
        }

        .welcome-text h3{
            color:var(--secondary);
            font-weight:700;
            margin-bottom:3px;
        }

        .welcome-text p{
            color:var(--muted);
            margin:0;
        }

        .top-menu{
            text-decoration:none;
            color:var(--secondary);
            text-align:center;
            transition:.3s;
        }

        .top-menu:hover{
            color:#0d6efd;
        }

        .top-menu i{
            font-size:22px;
        }

        .top-menu small{
            display:block;
            margin-top:3px;
            font-size:12px;
        }

        /* DASHBOARD CARD */

        .dashboard-card{
            background:white;
            border:none;
            border-radius:28px;
            padding:22px;
            box-shadow:var(--shadow);
            transition:.3s;
        }

        .dashboard-card:hover{
            transform:translateY(-5px);
        }

        .dashboard-card p{
            color:var(--muted);
            margin-bottom:8px;
        }

        .dashboard-card h2{
            color:var(--secondary);
            font-weight:700;
        }

        .icon-box{
            width:60px;
            height:60px;
            border-radius:20px;
            background:var(--primary-soft);
            display:flex;
            align-items:center;
            justify-content:center;
            color:var(--secondary);
            font-size:24px;
        }

        /* SIDEBAR POPUP */

        .offcanvas{
            border-top-right-radius:25px;
            border-bottom-right-radius:25px;
            width:280px !important;
        }

        .sidebar-logo{
            font-size:24px;
            font-weight:700;
            color:var(--secondary);
        }

        .menu-link{
            text-decoration:none;
            display:flex;
            align-items:center;
            gap:14px;
            padding:15px 18px;
            border-radius:18px;
            margin-bottom:10px;
            color:#5d6d86;
            font-weight:500;
            transition:.3s;
        }

        .menu-link:hover{
            background:var(--primary-soft);
            color:var(--secondary);
        }

        .menu-link i{
            font-size:20px;
        }

        /* RESPONSIVE */

        @media(max-width:768px){

            .navbar-custom{
                flex-direction:column;
                align-items:flex-start !important;
                gap:20px;
            }

            .top-navbar-menu{
                width:100%;
                justify-content:space-between;
            }

            .main-content{
                padding:20px;
            }

        }

    </style>
</head>
<body>

<!-- Sidebar Popup -->
<div class="offcanvas offcanvas-start"
     tabindex="-1"
     id="sidebarMenu">

    <div class="offcanvas-header">

        <div class="sidebar-logo">
            🚗 GoRent
        </div>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="offcanvas">
        </button>

    </div>

    <div class="offcanvas-body">

        <div class="text-secondary small mb-3">
            MENU ADMIN
        </div>

        <a href="#" class="menu-link">
            <i class="bi bi-car-front-fill"></i>
            Kelola Mobil
        </a>

        <a href="#" class="menu-link">
            <i class="bi bi-tools"></i>
            Area Service
        </a>

        <a href="#" class="menu-link">
            <i class="bi bi-chat-left-text-fill"></i>
            Lihat Ulasan
        </a>

        <a href="#" class="menu-link">
            <i class="bi bi-file-earmark-bar-graph-fill"></i>
            Laporan
        </a>

        <a href="#" class="menu-link">
            <i class="bi bi-megaphone-fill"></i>
            Pembaruan Info
        </a>

        <hr>

        <a href="#" class="menu-link text-danger">
            <i class="bi bi-box-arrow-right"></i>
            Keluar
        </a>

    </div>
</div>

<!-- Main -->
<main class="main-content">

    <!-- Navbar -->
    <div class="navbar-custom d-flex justify-content-between align-items-center">

        <!-- Left -->
        <div class="d-flex align-items-center gap-3">

            <!-- Button Sidebar -->
            <button class="btn border-0 p-0"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#sidebarMenu">

                <i class="bi bi-list fs-1 text-dark"></i>
            </button>

            <div class="welcome-text">
                <h3>Dashboard Admin</h3>
                <p>Rental Mobil Online</p>
            </div>

        </div>

        <!-- Right Menu -->
        <div class="d-flex align-items-center gap-4 top-navbar-menu">

            <a href="#" class="top-menu">
                <i class="bi bi-house-door-fill"></i>
                <small>Beranda</small>
            </a>

            <a href="#" class="top-menu">
                <i class="bi bi-bell-fill"></i>
                <small>Notifikasi</small>
            </a>

            <a href="#" class="top-menu">
                <i class="bi bi-calendar-check-fill"></i>
                <small>Pesanan</small>
            </a>

            <a href="#" class="top-menu">
                <i class="bi bi-person-fill"></i>
                <small>Profil</small>
            </a>

        </div>

    </div>

    <!-- Dashboard Cards -->
    <div class="row mt-4 g-4">

        <div class="col-lg-3 col-md-6">
            <div class="dashboard-card">

                <div class="d-flex justify-content-between">

                    <div>
                        <p>Mobil Tersedia</p>
                        <h2>24</h2>
                    </div>

                    <div class="icon-box">
                        <i class="bi bi-car-front-fill"></i>
                    </div>

                </div>

            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="dashboard-card">

                <div class="d-flex justify-content-between">

                    <div>
                        <p>Mobil Disewa</p>
                        <h2>12</h2>
                    </div>

                    <div class="icon-box">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>

                </div>

            </div>
        </div>

    </div>

</main>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
