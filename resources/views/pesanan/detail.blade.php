<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - GoRent Admin Dashboard</title>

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

        /* NAVBAR & TOP PROFILE */
        .navbar-custom {
            background: white;
            border-radius: 30px;
            padding: 15px 30px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }
        .top-menu { text-decoration: none; color: var(--secondary); text-align: center; transition: .3s; opacity: 0.6; }
        .top-menu:hover, .top-menu.active { opacity: 1; color: #0d6efd; font-weight: 700; }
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

        /* SIDEBAR */
        .offcanvas { border-top-right-radius: 25px; border-bottom-right-radius: 25px; width: 280px !important; }
        .menu-link {
            text-decoration: none; display: flex; align-items: center; gap: 14px;
            padding: 15px 18px; border-radius: 18px; margin-bottom: 10px;
            color: #5d6d86; font-weight: 500; transition: .3s;
        }
        .menu-link:hover, .menu-link.active { background: var(--primary-soft); color: var(--secondary); }

        /* MAIN WEB CONTAINER CARD */
        .web-detail-card {
            background: white;
            border-radius: 35px;
            padding: 40px;
            box-shadow: var(--shadow);
            position: relative;
        }

        /* HEADER DETAIL ROW */
        .detail-header-action {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #F1F5F9;
            padding-bottom: 20px;
            margin-bottom: 35px;
        }
        .btn-back-web {
            background: var(--secondary);
            color: white;
            border-radius: 15px;
            padding: 10px 20px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.2s;
        }
        .btn-back-web:hover { background: #0d6efd; color: white; }

        .status-badge-web {
            background: #4DE0DC;
            color: var(--secondary);
            font-weight: 800;
            padding: 10px 40px;
            border-radius: 50px;
            font-size: 15px;
            box-shadow: 0 4px 12px rgba(77, 224, 220, 0.3);
        }

        /* CUSTOMER PROFILE BOX (LEFT ROW) */
        .customer-side-profile {
            background: #F8FAFC;
            border-radius: 25px;
            padding: 25px;
            text-align: center;
            border: 1px solid #E2E8F0;
        }
        .customer-web-avatar {
            width: 120px; height: 120px; border-radius: 25px;
            object-fit: cover; margin-bottom: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        }

        /* DATA TABLE GRID */
        .web-info-table { width: 100%; }
        .web-info-table td { padding: 10px 5px; font-size: 15px; vertical-align: top; }
        .td-label { width: 180px; color: var(--muted); font-weight: 400; }
        .td-value { color: var(--text); font-weight: 600; }

        /* PILL RENTAL DURATION */
        .web-pill-box {
            background: white;
            border: 2px solid #4DE0DC;
            border-radius: 20px;
            padding: 12px 10px;
            text-align: center;
            font-weight: 700;
            color: var(--secondary);
        }
        .web-pill-label { font-size: 12px; color: var(--muted); font-weight: 500; margin-bottom: 4px; display: block; }

        /* CAR PRESENTATION RIGHT BLOCK */
        .car-web-display {
            background: #F8FAFC;
            border-radius: 25px;
            padding: 30px;
            text-align: center;
            border: 1px solid #E2E8F0;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .car-web-img {
            max-width: 85%;
            object-fit: contain;
            margin: 0 auto;
            filter: drop-shadow(0 10px 15px rgba(0,0,0,0.08));
        }
        .car-web-title { font-size: 24px; font-weight: 800; color: var(--secondary); margin-top: 15px; line-height: 1.3; }

        /* ALERT ACTION BUTTON */
        .btn-warning-web {
            background: #4E5457;
            color: white;
            border: none;
            width: 100%;
            padding: 14px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: 0.3s;
            margin-top: 20px;
        }
        .btn-warning-web:hover { background: #DC2626; }
    </style>
</head>
<body>

<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMenu">
    <div class="offcanvas-header">
        <div class="sidebar-logo fw-bold fs-4 text-primary-emphasis">🚗 GoRent Admin</div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div class="text-secondary small mb-3">MENU ADMIN</div>
        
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
                <h3 class="m-0 fw-bold" style="color: var(--secondary);">Detail Pesanan</h3>
                <p class="text-muted m-0 small">Dashboard Manajemen GoRent</p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-4">
            <div class="d-flex align-items-center gap-4 me-2">
                <a href="{{ route('admin.dashboard') }}" class="top-menu"><i class="bi bi-house-door-fill"></i><small>Beranda</small></a>
                <a href="{{ route('notifikasi.index') }}" class="top-menu"><i class="bi bi-bell-fill"></i><small>Notifikasi</small></a>
                <a href="{{ route('pesanan.index') }}" class="top-menu active"><i class="bi bi-calendar-check-fill"></i><small>Pesanan</small></a>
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

    <div class="web-detail-card">

        <div class="detail-header-action">
            <a href="{{ route('pesanan.index') }}" class="btn-back-web">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar
            </a>
            <span class="status-badge-web">Selesai</span>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="customer-side-profile">
                            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=200" class="customer-web-avatar" alt="Avatar">
                            <div class="text-muted small fw-bold">ID CUSTOMER</div>
                            <div class="fw-bold text-dark" style="font-size: 14px;">PALU-CUS-25-3004</div>
                        </div>
                    </div>
                    <div class="col-md-8 d-flex align-items-center">
                        <table class="web-info-table">
                            <tr><td class="td-label">Nama Lengkap</td><td class="td-value">: Narsya Fitri</td></tr>
                            <tr><td class="td-label">NIK (KTP)</td><td class="td-value">: 74302587286034</td></tr>
                            <tr><td class="td-label">No. Telepon</td><td class="td-value">: 082626263633</td></tr>
                            <tr><td class="td-label">Alamat Rumah</td><td class="td-value">: Jl. Samratulangi No. 14</td></tr>
                            <tr><td class="td-label">Lokasi Pengambilan</td><td class="td-value">: Jl. Tomblotutu No. 078</td></tr>
                            <tr><td class="td-label">Kapasitas Muatan</td><td class="td-value">: 5 orang</td></tr>
                            <tr><td class="td-label">Bahan Bakar Minyak</td><td class="td-value">: Pertamax</td></tr>
                            <tr><td class="td-label">Sistem Pilihan Sewa</td><td class="td-value">: Tanpa Supir (Lepas Kunci)</td></tr>
                        </table>
                    </div>
                </div>

                <div class="row g-3 pt-3 border-top">
                    <div class="col-md-4">
                        <span class="web-pill-label">Tanggal Ambil</span>
                        <div class="web-pill-box">16 Nov 2025</div>
                    </div>
                    <div class="col-md-4">
                        <span class="web-pill-label">Tanggal Kembali</span>
                        <div class="web-pill-box">20 Nov 2025</div>
                    </div>
                    <div class="col-md-4">
                        <span class="web-pill-label">Total Durasi</span>
                        <div class="web-pill-box" style="border-color: #173A70; background: var(--primary-soft);">5 Hari</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="car-web-display">
                    <div>
                        <div class="text-muted small fw-bold text-start mb-2"><i class="bi bi-car-front"></i> ARMADA UNIT</div>
                        <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=600" class="car-web-img" alt="Honda Civic">
                        <h3 class="car-web-title">Honda<br>Civic Sedan</h3>
                    </div>

                    <button class="btn-warning-web" onclick="alert('Peringatan bahaya berhasil dikirim ke customer Narsya Fitri!')">
                        <i class="bi bi-exclamation-triangle-fill"></i> Beri Peringatan Customer
                    </button>
                </div>
            </div>
        </div>

    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>