<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan - GoRent Admin</title>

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
            --shadow: 0 8px 20px rgba(0,0,0,.05);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: var(--bg);
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            padding-bottom: 120px;
        }

        .main-content { padding: 30px; }

        /* NAVBAR - Highlight Pesanan */
        .navbar-custom {
            background: white;
            border-radius: 30px;
            padding: 20px 25px;
            box-shadow: var(--shadow);
        }
        .top-menu { text-decoration: none; color: var(--secondary); text-align: center; transition: .3s; opacity: 0.6; }
        .top-menu:hover, .top-menu.active { opacity: 1; color: #0d6efd; font-weight: 700; }
        .top-menu i { font-size: 22px; }
        .top-menu small { display: block; font-size: 12px; }

        /* SIDEBAR */
        .offcanvas { border-top-right-radius: 25px; border-bottom-right-radius: 25px; width: 280px !important; }
        .menu-link {
            text-decoration: none; display: flex; align-items: center; gap: 14px;
            padding: 15px 18px; border-radius: 18px; margin-bottom: 10px;
            color: #5d6d86; font-weight: 500; transition: .3s;
        }
        .menu-link:hover, .menu-link.active { background: var(--primary-soft); color: var(--secondary); }

        /* ADMIN PROFILE BOX */
        .admin-profile-box {
            background: white; border-radius: 28px; padding: 20px;
            box-shadow: var(--shadow); margin-top: 25px;
        }
        .admin-avatar { width: 70px; height: 70px; border-radius: 15px; object-fit: cover; }

        /* FILTER TABS */
        .order-filter-row {
            display: flex; gap: 12px; margin-top: 25px; overflow-x: auto; padding: 5px 5px 15px 5px;
        }
        .filter-btn {
            background: white; border: 2px solid transparent; padding: 10px 25px; border-radius: 20px;
            font-weight: 600; color: var(--secondary); box-shadow: var(--shadow); white-space: nowrap;
            transition: 0.3s;
        }
        .filter-btn.active {
            background: var(--primary);
            border-color: var(--secondary);
            box-shadow: 0 4px 15px rgba(84, 224, 222, 0.4);
        }

        /* ORDER CARD */
        .order-card {
            background: white; border-radius: 35px; padding: 25px;
            box-shadow: var(--shadow); margin-bottom: 25px; position: relative;
            border: 1px solid rgba(0,0,0,0.02);
            transition: 0.4s;
        }
        .order-status-badge {
            background: #D9FBFA; color: #173A70; border-radius: 20px;
            padding: 6px 20px; font-weight: 700; position: absolute; right: 25px; top: 25px;
            font-size: 12px;
        }
        .status-berjalan { background: #FFF4E5; color: #D97706; }

        .customer-photo { width: 90px; height: 90px; border-radius: 20px; object-fit: cover; border: 3px solid var(--bg); }

        .order-id-label { font-size: 10px; color: var(--muted); font-weight: 700; letter-spacing: 1px; }
        .order-id-val { font-size: 15px; font-weight: 800; color: var(--secondary); }

        .detail-row { display: flex; margin-bottom: 5px; font-size: 13px; }
        .detail-label { width: 140px; color: var(--muted); font-weight: 400; }
        .detail-value { color: var(--text); font-weight: 600; flex: 1; }

        .rent-info-grid {
            background: #F8FAFC; border-radius: 25px; padding: 15px;
            display: flex; justify-content: space-around; text-align: center; margin: 20px 0;
            border: 1px solid #EEF4F7;
        }
        .rent-box-item p { font-size: 10px; color: var(--muted); margin: 0; font-weight: 600; }
        .rent-box-item h6 { font-size: 13px; font-weight: 700; color: var(--secondary); margin: 0; }
        .pill-duration {
            background: white; border: 1.5px solid var(--primary); padding: 2px 15px;
            border-radius: 20px; font-size: 11px; font-weight: 700; margin-top: 5px; display: inline-block;
        }

        /* Car Preview Footer & Action Buttons */
        .car-preview-footer {
            display: flex; align-items: center; justify-content: space-between;
            margin-top: 10px; border-top: 1px solid #F1F5F9; padding-top: 15px;
        }
        .car-img-sm { width: 140px; object-fit: contain; filter: drop-shadow(0 5px 5px rgba(0,0,0,0.1)); }
        .car-name-sm { font-size: 17px; font-weight: 800; color: var(--secondary); text-align: right; line-height: 1.2; }

        /* ACTION BUTTONS STYLE */
        .action-button-group {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }
        .btn-warning-custom {
            background: white; border: 1px solid #E2E8F0; border-radius: 12px;
            padding: 8px 14px; font-size: 11px; font-weight: 700; color: #173A70;
            transition: 0.2s;
        }
        .btn-warning-custom:hover { background: #FFF1F1; border-color: #FCA5A5; color: #DC2626; }

        .btn-detail-custom {
            background: var(--secondary); border: 1px solid var(--secondary); border-radius: 12px;
            padding: 8px 14px; font-size: 11px; font-weight: 600; color: white;
            transition: 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-detail-custom:hover {
            background: #0d6efd;
            border-color: #0d6efd;
            color: white;
        }

        @media(max-width:768px){
            .navbar-custom { flex-direction: column; align-items: flex-start !important; gap: 15px; }
            .top-navbar-menu { width: 100%; justify-content: space-between; }
            .car-preview-footer { flex-direction: column; align-items: flex-end; gap: 10px; }
        }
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

<main class="main-content container-fluid pt-4">
    <div class="navbar-custom d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <button class="btn border-0 p-0" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
                <i class="bi bi-list fs-1 text-dark"></i>
            </button>
            <div class="welcome-text">
                <h3>Daftar Pesanan</h3>
                <p class="text-muted m-0 small">Rental Mobil Online</p>
            </div>
        </div>
        
        <div class="d-flex align-items-center gap-4 top-navbar-menu">
            <a href="{{ route('admin.dashboard') }}" class="top-menu"><i class="bi bi-house-door-fill"></i><small>Beranda</small></a>
            <a href="{{ route('notifikasi.index') }}" class="top-menu"><i class="bi bi-bell-fill"></i><small>Notifikasi</small></a>
            <a href="{{ route('pesanan.index') }}" class="top-menu active"><i class="bi bi-calendar-check-fill"></i><small>Pesanan</small></a>
            <a href="{{ route('profil.index') }}" class="top-menu"><i class="bi bi-person-fill"></i><small>Profil</small></a>
        </div>
    </div>

    <div class="admin-profile-box">
        <div class="d-flex align-items-center gap-3">
            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=256" alt="Daeng Alif" class="admin-avatar">
            <div>
                <h4 class="fw-bold m-0" style="color: var(--secondary);">Daeng Alif</h4>
                <p class="text-muted m-0 small mb-1">Admin</p>
                <small class="fw-medium text-secondary bg-light px-2 py-1 rounded">ID : GoRent-Alif-001</small>
            </div>
        </div>
    </div>

    <div class="order-filter-row">
        <button class="filter-btn active" onclick="filterData('all', this)">Semua Pesanan</button>
        <button class="filter-btn" onclick="filterData('berjalan', this)">Sedang Berjalan</button>
        <button class="filter-btn" onclick="filterData('selesai', this)">Selesai</button>
    </div>

    <div id="containerPesanan">

        <div class="order-card" data-status="selesai">
            <span class="order-status-badge">Selesai</span>
            <div class="text-center mb-3"><i class="bi bi-chevron-down fs-4 text-muted"></i></div>
            <div class="d-flex align-items-center gap-4 mb-4">
                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=200" class="customer-photo" alt="User">
                <div>
                    <span class="order-id-label">ID CUSTOMER</span><br>
                    <span class="order-id-val">PALU-CUS-25-3004</span>
                </div>
            </div>
            <div class="order-details-info">
                <div class="detail-row"><div class="detail-label">Nama</div><div class="detail-value">: Narsyah Fitri</div></div>
                <div class="detail-row"><div class="detail-label">NIK</div><div class="detail-value">: 74302587286034</div></div>
                <div class="detail-row"><div class="detail-label">Tipe sewa</div><div class="detail-value">: Lepas Kunci</div></div>
            </div>
            <div class="rent-info-grid">
                <div class="rent-box-item"><p>Ambil</p><h6>16 Nov 2025</h6></div>
                <div class="rent-box-item"><p>Kembali</p><h6>21 Nov 2025</h6></div>
                <div class="rent-box-item"><p>Durasi</p><div class="pill-duration">5 Hari</div></div>
            </div>
            <div class="car-preview-footer">
                <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=400" class="car-img-sm" alt="Civic">
                <div>
                    <div class="car-name-sm mb-2">Honda<br>Civic Sedan</div>
                    <div class="action-button-group">
                        <button class="btn-warning-custom">! Peringatan</button>
                        <a href="{{ route('pesanan.detail') }}?id=3004" class="btn-detail-custom"><i class="bi bi-file-earmark-text-fill"></i> Detail</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="order-card" data-status="berjalan">
            <span class="order-status-badge status-berjalan">Berjalan</span>
            <div class="text-center mb-3"><i class="bi bi-chevron-down fs-4 text-muted"></i></div>
            <div class="d-flex align-items-center gap-4 mb-4">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200" class="customer-photo" alt="User">
                <div>
                    <span class="order-id-label">ID CUSTOMER</span><br>
                    <span class="order-id-val">PALU-CUS-25-3009</span>
                </div>
            </div>
            <div class="order-details-info">
                <div class="detail-row"><div class="detail-label">Nama</div><div class="detail-value">: Saparuddin</div></div>
                <div class="detail-row"><div class="detail-label">NIK</div><div class="detail-value">: 74309991283300</div></div>
                <div class="detail-row"><div class="detail-label">Tipe sewa</div><div class="detail-value">: Dengan Supir</div></div>
            </div>
            <div class="rent-info-grid">
                <div class="rent-box-item"><p>Ambil</p><h6>20 Nov 2025</h6></div>
                <div class="rent-box-item"><p>Kembali</p><h6>23 Nov 2025</h6></div>
                <div class="rent-box-item"><p>Durasi</p><div class="pill-duration">3 Hari</div></div>
            </div>
            <div class="car-preview-footer">
                <img src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341?w=400" class="car-img-sm" alt="Veloz">
                <div>
                    <div class="car-name-sm mb-2">Toyota<br>Veloz 2021</div>
                    <div class="action-button-group">
                        <button class="btn-warning-custom">! Peringatan</button>
                        <a href="{{ route('pesanan.detail') }}?id=3009" class="btn-detail-custom"><i class="bi bi-file-earmark-text-fill"></i> Detail</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="order-card" data-status="berjalan">
            <span class="order-status-badge status-berjalan">Berjalan</span>
            <div class="text-center mb-3"><i class="bi bi-chevron-down fs-4 text-muted"></i></div>
            <div class="d-flex align-items-center gap-4 mb-4">
                <img src="https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?w=200" class="customer-photo" alt="User">
                <div>
                    <span class="order-id-label">ID CUSTOMER</span><br>
                    <span class="order-id-val">PALU-CUS-25-4110</span>
                </div>
            </div>
            <div class="order-details-info">
                <div class="detail-row"><div class="detail-label">Nama</div><div class="detail-value">: Moh. Ruhel</div></div>
                <div class="detail-row"><div class="detail-label">NIK</div><div class="detail-value">: 74301122883344</div></div>
                <div class="detail-row"><div class="detail-label">Tipe sewa</div><div class="detail-value">: Lepas Kunci</div></div>
            </div>
            <div class="rent-info-grid">
                <div class="rent-box-item"><p>Ambil</p><h6>22 Nov 2025</h6></div>
                <div class="rent-box-item"><p>Kembali</p><h6>24 Nov 2025</h6></div>
                <div class="rent-box-item"><p>Durasi</p><div class="pill-duration">2 Hari</div></div>
            </div>
            <div class="car-preview-footer">
                <img src="https://imgcdn.oto.com/medium/gallery/exterior/28/1635/mitsubishi-xpander-17705.jpg" class="car-img-sm" alt="Xpander">
                <div>
                    <div class="car-name-sm mb-2">Mitsubishi<br>Xpander Cross</div>
                    <div class="action-button-group">
                        <button class="btn-warning-custom">! Peringatan</button>
                        <a href="{{ route('pesanan.detail') }}?id=4110" class="btn-detail-custom"><i class="bi bi-file-earmark-text-fill"></i> Detail</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>

<div class="app-bottom-nav">
    <a href="{{ route('admin.dashboard') }}" class="nav-item-app"><i class="bi bi-house-door-fill"></i><span>Beranda</span></a>
    <a href="{{ route('notifikasi.index') }}" class="nav-item-app"><i class="bi bi-bell-fill"></i><span>Notifikasi</span></a>
    <a href="{{ route('pesanan.index') }}" class="nav-item-app active"><i class="bi bi-calendar-check-fill"></i><span>Pesanan</span></a>
    <a href="{{ route('profil.index') }}" class="nav-item-app"><i class="bi bi-person-fill"></i><span>Profil</span></a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Fungsi Manajemen Filter Status Pesanan secara Realtime
    function filterData(status, btn) {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const cards = document.querySelectorAll('.order-card');
        cards.forEach(card => {
            if (status === 'all') {
                card.style.display = 'block';
            } else {
                if (card.getAttribute('data-status') === status) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            }
        });
    }
</script>

</body>
</html>