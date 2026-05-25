<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Admin - GoRent</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #54E0DE;
            --primary-soft: #D9FBFA;
            --secondary: #173A70;
            --bg: #EEF4F7;
            --white: #FFFFFF;
            --text: #1C2B4A;
            --muted: #7C8BA1;
            --shadow: 0 8px 20px rgba(0,0,0,.03);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: var(--bg);
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            padding: 20px;
            padding-bottom: 100px;
        }

        /* --- DASHBOARD WEB TOP NAVBAR --- */
        .top-brand-bar {
            background: white;
            padding: 15px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
            margin-bottom: 20px;
        }
        .navbar-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .brand-title-block h4 {
            font-size: 22px;
            font-weight: 700;
            color: #173A70;
            margin: 0;
        }
        .brand-title-block span {
            font-size: 13px;
            color: var(--muted);
            font-weight: 400;
        }
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 35px;
        }
        .nav-link-item {
            text-decoration: none;
            color: #7C8BA1;
            display: flex;
            flex-direction: column;
            align-items: center;
            font-size: 12px;
            font-weight: 600;
            transition: 0.2s;
            opacity: 0.7;
        }
        .nav-link-item i {
            font-size: 20px;
            margin-bottom: 2px;
        }
        .nav-link-item:hover, .nav-link-item.active {
            opacity: 1;
            color: #0d6efd;
        }
        .user-profile-block {
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 2px solid #E2E8F0;
            padding-left: 25px;
        }
        .user-avatar-nav {
            width: 45px;
            height: 45px;
            border-radius: 14px;
            object-fit: cover;
        }
        .user-meta h6 {
            font-size: 14px;
            font-weight: 700;
            color: #173A70;
            margin: 0;
        }
        .user-meta span {
            font-size: 11px;
            color: var(--muted);
        }

        /* --- SIDEBAR --- */
        .offcanvas { border-top-right-radius: 25px; border-bottom-right-radius: 25px; width: 280px !important; }
        .menu-link {
            text-decoration: none; display: flex; align-items: center; gap: 14px;
            padding: 15px 18px; border-radius: 18px; margin-bottom: 10px;
            color: #5d6d86; font-weight: 500; transition: .3s;
        }
        .menu-link:hover, .menu-link.active { background: var(--primary-soft); color: var(--secondary); }

        /* --- PAGE HEADER --- */
        .header-action {
            display: flex;
            align-items: center;
            padding: 20px 0;
            position: relative;
        }
        .btn-circle-back {
            background: var(--secondary); color: white;
            width: 40px; height: 40px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none; box-shadow: 0 4px 10px rgba(23, 58, 112, 0.2);
        }
        .page-title-text {
            font-size: 22px;
            font-weight: 700;
            color: var(--secondary);
            margin: 0 auto;
            transform: translateX(-20px);
        }

        /* --- ROBOT ANNOUNCEMENT BOX --- */
        .robot-box {
            background: #CCF8F7;
            border-radius: 25px;
            padding: 15px 20px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 8px 20px rgba(84, 224, 222, 0.15);
        }
        .robot-avatar {
            width: 65px;
            height: 65px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            flex-shrink: 0;
            box-shadow: inset 0 0 10px rgba(0,0,0,0.05);
        }
        .robot-text {
            font-size: 12px;
            font-weight: 500;
            color: #173A70;
            line-height: 1.5;
            margin: 0;
        }

        /* --- LAPORAN LIST ROW --- */
        .laporan-container {
            padding: 0;
        }
        .laporan-card {
            background: white;
            border-radius: 20px;
            padding: 18px 22px;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            text-decoration: none;
            color: var(--secondary);
            font-weight: 600;
            font-size: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.02);
            border: 1px solid transparent;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .laporan-card:hover {
            transform: translateY(-2px);
            border-color: var(--primary);
            background: #FAFEFE;
        }
        .btn-download-icon {
            width: 35px;
            height: 35px;
            background: #2CD1CE;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            transition: 0.2s;
        }
        .laporan-card:hover .btn-download-icon {
            background: var(--secondary);
        }

        /* --- BOTTOM NAV --- */
        .app-bottom-nav {
            position: fixed; bottom: 0; left: 0; right: 0;
            background: white; box-shadow: 0 -5px 20px rgba(0,0,0,0.05);
            display: flex; justify-content: space-around; padding: 10px 0; z-index: 999;
        }
        .nav-item-app { text-decoration: none; color: var(--muted); text-align: center; font-size: 11px; font-weight: 500; opacity: 0.6; transition: 0.2s; }
        .nav-item-app:hover, .nav-item-app.active { opacity: 1; color: var(--secondary); }
        .nav-item-app i { font-size: 20px; display: block; margin-bottom: 2px; }
    </style>
</head>
<body>

    <div class="top-brand-bar">
        <div class="navbar-left">
            <i class="bi bi-list fs-3" style="color: var(--secondary); cursor: pointer;" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu"></i>
            <div class="brand-title-block">
                <h4>Laporan Laba & Unit</h4>
                <span>Dashboard Manajemen GoRent</span>
            </div>
        </div>

        <div class="navbar-right">
            <a href="{{ route('admin.dashboard') }}" class="nav-link-item">
                <i class="bi bi-house-door-fill"></i>
                <span>Beranda</span>
            </a>
            <a href="{{ route('notifikasi.index') }}" class="nav-link-item">
                <i class="bi bi-bell-fill"></i>
                <span>Notifikasi</span>
            </a>
            <a href="{{ route('pesanan.index') }}" class="nav-link-item">
                <i class="bi bi-calendar-check-fill"></i>
                <span>Pesanan</span>
            </a>
            <a href="{{ route('profil.index') }}" class="nav-link-item">
                <i class="bi bi-person-fill"></i>
                <span>Profil</span>
            </a>

            <div class="user-profile-block">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=200" class="user-avatar-nav" alt="Admin">
                <div class="user-meta">
                    <h6>Daeng Alif</h6>
                    <span>ID: GoRent-Alif-001</span>
                </div>
            </div>
        </div>
    </div>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMenu">
        <div class="offcanvas-header">
            <h5 class="fw-bold">🚗 GoRent Admin</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <a href="{{ route('kelola.index') }}" class="menu-link"><i class="bi bi-car-front-fill"></i> Kelola Mobil</a>
            <a href="{{ route('service.index') }}" class="menu-link"><i class="bi bi-tools"></i> Area Service</a>
            <a href="{{ route('ulasan.index') }}" class="menu-link"><i class="bi bi-chat-left-text-fill"></i> Lihat Ulasan</a>
            <a href="{{ route('laporan.index') }}" class="menu-link active"><i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan</a>
            <a href="{{ route('pembaruan.index') }}" class="menu-link"><i class="bi bi-megaphone-fill"></i> Pembaruan Info</a>
            <hr>
            <a href="#" class="menu-link text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</a>
        </div>
    </div>

    <div class="header-action">
        <a href="{{ route('admin.dashboard') }}" class="btn-circle-back">
            <i class="bi bi-arrow-left fs-5"></i>
        </a>
        <h5 class="page-title-text">Laporan</h5>
    </div>

    <div class="robot-box">
        <div class="robot-avatar">🤖</div>
        <div>
            <p class="robot-text">"Halo Admin, laporan terbaru sudah kami siapkan. Semoga membantu dalam memantau kondisi rental hari ini."</p>
        </div>
    </div>

    <div class="laporan-container">

        <div class="laporan-card" data-bs-toggle="modal" data-bs-target="#modalPendapatan">
            <span>Laporan Pendapatan Bulanan</span>
            <div class="btn-download-icon"><i class="bi bi-download"></i></div>
        </div>

        <div class="laporan-card" data-bs-toggle="modal" data-bs-target="#modalPenyewaan">
            <span>Laporan Penyewaan Mobil</span>
            <div class="btn-download-icon"><i class="bi bi-download"></i></div>
        </div>

        <div class="laporan-card" data-bs-toggle="modal" data-bs-target="#modalServis">
            <span>Laporan Riwayat Servis & Bengkel</span>
            <div class="btn-download-icon"><i class="bi bi-download"></i></div>
        </div>

        <div class="laporan-card" data-bs-toggle="modal" data-bs-target="#modalArmada">
            <span>Laporan Ketersediaan Armada</span>
            <div class="btn-download-icon"><i class="bi bi-download"></i></div>
        </div>

        <div class="laporan-card" data-bs-toggle="modal" data-bs-target="#modalCustomer">
            <span>Laporan Customer</span>
            <div class="btn-download-icon"><i class="bi bi-download"></i></div>
        </div>

    </div>

    <div class="modal fade" id="modalPendapatan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold" style="color: var(--secondary);"><i class="bi bi-cash-coin me-2"></i> Pendapatan Bulanan (Palu)</h6>
                    <button type="button" class="btn-close" data-bs-shadow="none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3 fs-13">
                    <table class="table table-sm table-bordered text-center align-middle">
                        <thead class="table-light">
                            <tr><th>Bulan</th><th>Transaksi</th><th>Total Omset</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>Maret 2026</td><td>45 Sewa</td><td>Rp 22.500.000</td></tr>
                            <tr><td>April 2026</td><td>58 Sewa</td><td>Rp 29.100.000</td></tr>
                            <tr class="fw-bold text-success"><td>Mei 2026 (Berjalan)</td><td>32 Sewa</td><td>Rp 16.800.000</td></tr>
                        </tbody>
                    </table>
                    <button class="btn btn-sm w-100 text-white" style="background: var(--secondary);" onclick="alert('File PDF Laporan Keuangan diunduh!')">Cetak Dokumen Resmi</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalPenyewaan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold" style="color: var(--secondary);"><i class="bi bi-car-front-fill me-2"></i> Unit Paling Sering Disewa</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3">
                    <ul class="list-group list-group-flush mb-3" style="font-size: 14px;">
                        <li class="list-group-item d-flex justify-content-between"><span>🚗 Toyota Veloz</span> <strong class="text-success">24 Kali Sewa</strong></li>
                        <li class="list-group-item d-flex justify-content-between"><span>🚗 Honda Civic Sedan</span> <strong>12 Kali Sewa</strong></li>
                        <li class="list-group-item d-flex justify-content-between"><span>🚗 Daihatsu Xenia</span> <strong>8 Kali Sewa</strong></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalServis" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold" style="color: var(--secondary);"><i class="bi bi-tools me-2"></i> Log Bengkel & Perawatan</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3" style="font-size: 13px;">
                    <div class="border-start border-2 border-warning ps-3 mb-2">
                        <strong>12 Mei 2026</strong> - Ganti Oli Berkala & Kampas Rem (Toyota Veloz - DN 1234 PA)
                    </div>
                    <div class="border-start border-2 border-success ps-3">
                        <strong>08 Mei 2026</strong> - Service AC & Tune Up Ringan (Honda Civic - DN 9999 AA)
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalArmada" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold" style="color: var(--secondary);"><i class="bi bi-check-circle-fill me-2"></i> Status Real-time Unit</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="d-flex justify-content-around text-center fw-bold">
                        <div class="p-2 bg-success-subtle text-success rounded-3 w-25"><h6>8</h6>Ready</div>
                        <div class="p-2 bg-warning-subtle text-warning rounded-3 w-25"><h6>4</h6>Disewa</div>
                        <div class="p-2 bg-danger-subtle text-danger rounded-3 w-25"><h6>1</h6>Servis</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalCustomer" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold" style="color: var(--secondary);"><i class="bi bi-people-fill me-2"></i> Log Pengguna Aktif</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3" style="font-size: 13px;">
                    <ol class="list-group list-group-numbered">
                        <li class="list-group-item">NARSYAH FITRI (Verified KTP Palu)</li>
                        <li class="list-group-item">Saparuddin (Verified Mandiri)</li>
                        <li class="list-group-item">Moh. Ruhel Firmansyah (Admin/Tester)</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-bottom-nav d-lg-none">
        <a href="{{ route('admin.dashboard') }}" class="nav-item-app text-decoration-none"><i class="bi bi-house-door-fill"></i><span>Beranda</span></a>
        <a href="{{ route('notifikasi.index') }}" class="nav-item-app text-decoration-none"><i class="bi bi-bell-fill"></i><span>Notifikasi</span></a>
        <a href="{{ route('pesanan.index') }}" class="nav-item-app text-decoration-none"><i class="bi bi-calendar-check-fill"></i><span>Pesanan</span></a>
        <a href="{{ route('profil.index') }}" class="nav-item-app text-decoration-none"><i class="bi bi-person-fill"></i><span>Profil</span></a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>