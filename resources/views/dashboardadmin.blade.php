<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoRent Admin - Dashboard Beranda</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #54E0DE;
            --primary-soft: #D9FBFA;
            --secondary: #173A70;
            --bg: #EEF4F7;
            --white: #FFFFFF;
            --text: #1C2B4A;
            --muted: #7C8BA1;
            --shadow: 0 8px 20px rgba(0,0,0,.05);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: var(--bg);
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            padding-bottom: 60px;
        }

        .main-content { padding: 30px; }

        /* TOP NAVBAR WEB */
        .navbar-custom {
            background: white;
            border-radius: 30px;
            padding: 15px 30px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }
        .top-menu { text-decoration: none; color: var(--secondary); text-align: center; transition: .3s; opacity: 0.6; }
        .top-menu.active { opacity: 1; color: #0d6efd; font-weight: 700; }
        .top-menu i { font-size: 22px; }
        .top-menu small { display: block; font-size: 12px; }

        .admin-mini-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 2px solid #EEF4F7;
            padding-left: 20px;
        }
        .admin-avatar-nav { width: 45px; height: 45px; border-radius: 10px; object-fit: cover; }

        /* SIDEBAR OFFCANVAS */
        .offcanvas { border-top-right-radius: 25px; border-bottom-right-radius: 25px; width: 280px !important; }
        .menu-link {
            text-decoration: none; display: flex; align-items: center; gap: 14px;
            padding: 15px 18px; border-radius: 18px; margin-bottom: 10px;
            color: #5d6d86; font-weight: 500; transition: .3s;
        }
        .menu-link:hover, .menu-link.active { background: var(--primary-soft); color: var(--secondary); }

        /* GRID DASHBOARD CARDS */
        .dashboard-card-web {
            background: white;
            border-radius: 30px;
            padding: 25px;
            box-shadow: var(--shadow);
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid #EAF2F5;
        }
        .dashboard-card-web:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(84, 224, 222, 0.15);
        }
        .card-icon-box-web {
            width: 50px; height: 50px; background: #F1F5F9;
            color: var(--secondary); border-radius: 15px; display: flex;
            align-items: center; justify-content: center; font-size: 22px;
        }
        .card-label-web { font-size: 14px; color: var(--muted); font-weight: 500; margin-bottom: 5px; }
        .card-value-web { font-size: 32px; font-weight: 800; color: var(--secondary); margin: 0; }

        .btn-selengkapnya-web {
            display: flex; justify-content: space-between; align-items: center;
            text-decoration: none; color: var(--secondary); font-size: 13px;
            font-weight: 600; padding-top: 15px; border-top: 1px solid #F1F5F9;
            margin-top: 15px; transition: 0.2s;
        }
        .btn-selengkapnya-web:hover { color: #0d6efd; }
    </style>
</head>
<body>

<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMenu">
    <div class="offcanvas-header">
        <div class="sidebar-logo fw-bold fs-4 text-primary-emphasis">🚗 GoRent Admin</div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div class="text-secondary small mb-3">MENU UTAMA</div>
        
        <a href="{{ route('kelola.index') }}" class="menu-link"><i class="bi bi-car-front-fill"></i> Kelola Mobil</a>
        <a href="{{ route('service.index') }}" class="menu-link"><i class="bi bi-tools"></i> Area Service</a>
        <a href="{{ route('ulasan.index') }}" class="menu-link"><i class="bi bi-chat-left-text-fill"></i> Lihat Ulasan</a>
        <a href="{{ route('laporan.index') }}" class="menu-link"><i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan</a>
        <a href="{{ route('pembaruan.index') }}" class="menu-link"><i class="bi bi-megaphone-fill"></i> Pembaruan Info</a>
        <hr>
        <a href="#" class="menu-link text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</a>
    </div>
</div>

<main class="main-content container-fluid">

    <div class="navbar-custom d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <button class="btn border-0 p-0" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
                <i class="bi bi-list fs-1 text-dark"></i>
            </button>
            <div class="welcome-text">
                <h3 class="m-0 fw-bold" style="color: var(--secondary);">Beranda Utama</h3>
                <p class="text-muted m-0 small">Dashboard Management GoRent</p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-4">
            <div class="d-flex align-items-center gap-4 me-2">
                <a href="{{ route('admin.dashboard') }}" class="top-menu active"><i class="bi bi-house-door-fill"></i><small>Beranda</small></a>
                <a href="{{ route('notifikasi.index') }}" class="top-menu"><i class="bi bi-bell-fill"></i><small>Notifikasi</small></a>
                <a href="{{ route('pesanan.index') }}" class="top-menu"><i class="bi bi-calendar-check-fill"></i><small>Pesanan</small></a>
                <a href="{{ route('profil.index') }}" class="top-menu"><i class="bi bi-person-fill"></i><small>Profil</small></a>
            </div>

            <div class="admin-mini-profile">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=256" alt="Daeng Alif" class="admin-avatar-nav">
                <div>
                    <h6 class="fw-bold m-0" style="color: var(--secondary); font-size:14px;">Daeng Alif</h6>
                    <small class="text-muted" style="font-size: 11px;">ID: GoRent-Alif-001</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card-web">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="card-label-web">Mobil Tersedia</p>
                        <h2 class="card-value-web">24 <span style="font-size:16px; font-weight:500; color:var(--muted);">Unit</span></h2>
                    </div>
                    <div class="card-icon-box-web" style="background-color: #E0F2FE; color: #0369a1;">
                        <i class="bi bi-car-front-fill"></i>
                    </div>
                </div>
                <a href="{{ route('kelola.mobil') }}" class="btn-selengkapnya-web">
                    <span>Selengkapnya</span>
                    <i class="bi bi-arrow-right-short fs-5"></i>
                </a>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card-web">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="card-label-web">Mobil Disewa</p>
                        <h2 class="card-value-web">12 <span style="font-size:16px; font-weight:500; color:var(--muted);">Unit</span></h2>
                    </div>
                    <div class="card-icon-box-web" style="background-color: var(--primary-soft); color: var(--secondary);">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
                <a href="{{ route('kelola.sewa') }}" class="btn-selengkapnya-web">
                    <span>Selengkapnya</span>
                    <i class="bi bi-arrow-right-short fs-5"></i>
                </a>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card-web">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="card-label-web">Pemesanan Hari Ini</p>
                        <h2 class="card-value-web">11 <span style="font-size:16px; font-weight:500; color:var(--muted);">Sewa</span></h2>
                    </div>
                    <div class="card-icon-box-web" style="background-color: #FEF3C7; color: #d97706;">
                        <i class="bi bi-calendar-range-fill"></i>
                    </div>
                </div>
                {{-- <a href="{{ route('pesanan.hari') }}" class="btn-selengkapnya-web"> --}}
                    <span>Selengkapnya</span>
                    <i class="bi bi-arrow-right-short fs-5"></i>
                </a>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card-web">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="card-label-web">Pendapatan Hari Ini</p>
                        <h2 class="card-value-web" style="font-size: 24px; margin-top: 8px;">Rp 12.876K</h2>
                    </div>
                    <div class="card-icon-box-web" style="background-color: #DCFCE7; color: #15803d;">
                        <i class="bi bi-wallet2"></i>
                    </div>
                </div>
                <a href="{{ route('pendapatan.index') }}" class="btn-selengkapnya-web">
                    <span>Selengkapnya</span>
                    <i class="bi bi-arrow-right-short fs-5"></i>
                </a>
            </div>
        </div>

    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>