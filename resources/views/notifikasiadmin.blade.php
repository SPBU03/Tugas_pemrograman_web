<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Admin - GoRent</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #54E0DE;
            --primary-soft: #D9FBFA;
            --secondary: #173A70;
            --bg: #EEF4F7;
            --card: #FFFFFF;
            --text: #1C2B4A;
            --muted: #7C8BA1;
            --shadow: 0 8px 20px rgba(0,0,0,.05);

            /* Contextual Colors */
            --notif-pusat: #4285F4;
            --notif-pengguna: #34A853;
            --notif-sistem: #FBBC05;
            --notif-driver: #9B51E0;
            --notif-keamanan: #EA4335;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--bg);
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        .main-content {
            padding: 30px;
        }

        /* NAVBAR */
        .navbar-custom {
            background: white;
            border-radius: 30px;
            padding: 20px 25px;
            box-shadow: var(--shadow);
        }

        .welcome-text h3 {
            color: var(--secondary);
            font-weight: 700;
            margin-bottom: 3px;
        }

        .welcome-text p {
            color: var(--muted);
            margin: 0;
        }

        .top-menu {
            text-decoration: none;
            color: var(--secondary);
            text-align: center;
            transition: .3s;
            opacity: 0.6;
        }

        .top-menu:hover, .top-menu.active {
            opacity: 1;
            color: #0d6efd;
            font-weight: 700;
        }

        .top-menu i {
            font-size: 22px;
        }

        .top-menu small {
            display: block;
            margin-top: 3px;
            font-size: 12px;
        }

        /* SIDEBAR */
        .offcanvas {
            border-top-right-radius: 25px;
            border-bottom-right-radius: 25px;
            width: 280px !important;
        }

        .sidebar-logo {
            font-size: 24px;
            font-weight: 700;
            color: var(--secondary);
        }

        .menu-link {
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px 18px;
            border-radius: 18px;
            margin-bottom: 10px;
            color: #5d6d86;
            font-weight: 500;
            transition: .3s;
        }

        .menu-link:hover, .menu-link.active {
            background: var(--primary-soft);
            color: var(--secondary);
        }

        /* ADMIN PROFILE BOX */
        .admin-profile-box {
            background: white;
            border-radius: 28px;
            padding: 20px;
            box-shadow: var(--shadow);
            margin-top: 25px;
        }
        .admin-avatar {
            width: 75px;
            height: 75px;
            border-radius: 15px;
            object-fit: cover;
        }

        /* NEW DROPDOWN FILTER STYLING */
        .filter-container-row {
            margin-top: 25px;
            padding: 0 5px;
            display: flex;
            justify-content: flex-start;
        }
        .btn-dropdown-filter {
            background: white;
            color: var(--secondary);
            font-weight: 600;
            font-size: 14px;
            border: 2px solid #E2E8F0;
            padding: 10px 24px;
            border-radius: 20px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.2s;
        }
        .btn-dropdown-filter:hover, .btn-dropdown-filter:focus {
            background: #F8FAFC;
            border-color: var(--primary);
            color: var(--secondary);
        }
        .dropdown-menu-custom {
            border-radius: 18px;
            padding: 8px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            min-width: 220px;
        }
        .dropdown-item-custom {
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }
        .dropdown-item-custom:hover {
            background: var(--primary-soft);
            color: var(--secondary);
        }
        .item-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
        }

        /* NOTIFICATION CARDS LIST */
        .notif-container-box {
            background: white;
            border-radius: 35px;
            padding: 25px;
            box-shadow: var(--shadow);
            margin-top: 20px;
            max-height: 600px;
            overflow-y: auto;
        }
        .notif-card {
            background: #D9FAFA;
            border-radius: 20px;
            padding: 15px 20px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            transition: 0.2s;
        }
        .notif-card:hover {
            transform: translateX(3px);
        }
        .notif-badge-code {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }

        .badge-pusat { background: #C6ECFF; color: var(--notif-pusat); }
        .badge-pengguna { background: #C6F7D4; color: var(--notif-pengguna); }
        .badge-sistem { background: #FFEEC2; color: var(--notif-sistem); }
        .badge-driver { background: #E8D5FF; color: var(--notif-driver); }
        .badge-keamanan { background: #FFD4D0; color: var(--notif-keamanan); }

        .notif-body-text { flex-grow: 1; }
        .notif-date-stamp { font-size: 12px; font-weight: 600; color: #173A70; margin-bottom: 2px; }
        .notif-desc { font-size: 12px; color: #2C3E50; margin: 0; line-height: 1.4; }

        .btn-notif-action {
            width: 32px;
            height: 32px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--secondary);
            border: none;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }

        @media(max-width:768px){
            .navbar-custom { flex-direction: column; align-items: flex-start !important; gap: 20px; }
            .top-navbar-menu { width: 100%; justify-content: space-between; }
            .main-content { padding: 20px; }
        }
    </style>
</head>
<body>

<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMenu">
    <div class="offcanvas-header">
        <div class="sidebar-logo">🚗 GoRent Admin</div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div class="text-secondary small mb-3">MENU ADMIN</div>
        
        <a href="{{ route('kelola.index') }}" class="menu-link"><i class="bi bi-car-front-fill me-2"></i> Kelola Mobil</a>
        <a href="{{ route('service.index') }}" class="menu-link"><i class="bi bi-tools"></i> Area Service</a>
        <a href="{{ route('ulasan.index') }}" class="menu-link"><i class="bi bi-chat-left-text-fill"></i> Lihat Ulasan</a>
        <a href="{{ route('laporan.index') }}" class="menu-link"><i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan</a>
        <a href="{{ route('pembaruan.index') }}" class="menu-link"><i class="bi bi-megaphone-fill"></i> Pembaruan Info</a>
        <hr>
        <a href="#" class="menu-link text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</a>
    </div>
</div>

<main class="main-content">

    <div class="navbar-custom d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <button class="btn border-0 p-0" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
                <i class="bi bi-list fs-1 text-dark"></i>
            </button>
            <div class="welcome-text">
                <h3>Pusat Notifikasi</h3>
                <p>Pantau Aktivitas GoRent Terkini</p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-4 top-navbar-menu">
            <a href="{{ route('admin.dashboard') }}" class="top-menu"><i class="bi bi-house-door-fill"></i><small>Beranda</small></a>
            <a href="{{ route('notifikasi.index') }}" class="top-menu active"><i class="bi bi-bell-fill"></i><small>Notifikasi</small></a>
            <a href="{{ route('pesanan.index') }}" class="top-menu"><i class="bi bi-calendar-check-fill"></i><small>Pesanan</small></a>
            <a href="{{ route('profil.index') }}" class="top-menu"><i class="bi bi-person-fill"></i><small>Profil</small></a>
        </div>
    </div>

    <div class="admin-profile-box">
        <div class="d-flex align-items-center gap-3">
            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=256" alt="Admin Avatar" class="admin-avatar">
            <div>
                <h4 class="fw-bold m-0" style="color: var(--secondary);">Daeng Alif</h4>
                <p class="text-muted m-0 small mb-1">Admin</p>
                <small class="fw-medium text-secondary bg-light px-2 py-1 rounded">ID : GoRent-Alif-001</small>
            </div>
        </div>
    </div>

    <div class="filter-container-row">
        <div class="dropdown">
            <button class="btn btn-dropdown-filter dropdown-toggle" type="button" id="filterDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-funnel-fill text-primary"></i> Filter Kategori: <span id="selectedFilterText" class="fw-bold text-dark">Semua</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-custom" aria-labelledby="filterDropdownBtn">
                <li>
                    <div class="dropdown-item dropdown-item-custom" onclick="applyDropdownFilter('all', 'Semua')">
                        <span class="item-dot" style="background: var(--secondary)"></span> Semua Notifikasi
                    </div>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <div class="dropdown-item dropdown-item-custom" onclick="applyDropdownFilter('pusat', 'Pusat')">
                        <span class="item-dot" style="background: var(--notif-pusat)"></span> Kategori Pusat
                    </div>
                </li>
                <li>
                    <div class="dropdown-item dropdown-item-custom" onclick="applyDropdownFilter('pengguna', 'Pengguna')">
                        <span class="item-dot" style="background: var(--notif-pengguna)"></span> Kategori Pengguna
                    </div>
                </li>
                <li>
                    <div class="dropdown-item dropdown-item-custom" onclick="applyDropdownFilter('sistem', 'Sistem')">
                        <span class="item-dot" style="background: var(--notif-sistem)"></span> Kategori Sistem
                    </div>
                </li>
                <li>
                    <div class="dropdown-item dropdown-item-custom" onclick="applyDropdownFilter('driver', 'Driver')">
                        <span class="item-dot" style="background: var(--notif-driver)"></span> Kategori Driver
                    </div>
                </li>
                <li>
                    <div class="dropdown-item dropdown-item-custom" onclick="applyDropdownFilter('keamanan', 'Keamanan')">
                        <span class="item-dot" style="background: var(--notif-keamanan)"></span> Kategori Keamanan
                    </div>
                </li>
            </ul>
        </div>
    </div>

    <div class="notif-container-box">

        <div class="notif-card item-notif" data-cat="pengguna">
            <div class="notif-badge-code badge-pengguna">CS06</div>
            <div class="notif-body-text">
                <div class="notif-date-stamp">1 November 2025</div>
                <p class="notif-desc">Pengguna baru dari Makassar telah berhasil mendaftar: MKSR-CUS-25-1006</p>
            </div>
            <button class="btn-notif-action"><i class="bi bi-arrow-right-short fs-4"></i></button>
        </div>

        <div class="notif-card item-notif" data-cat="sistem">
            <div class="notif-badge-code badge-sistem">SM</div>
            <div class="notif-body-text">
                <div class="notif-date-stamp">2 November 2025</div>
                <p class="notif-desc">Sistem mendeteksi lonjakan permintaan transportasi di wilayah Panakkukang Makassar</p>
            </div>
            <button class="btn-notif-action"><i class="bi bi-arrow-right-short fs-4"></i></button>
        </div>

        <div class="notif-card item-notif" data-cat="driver">
            <div class="notif-badge-code badge-driver">DR2</div>
            <div class="notif-body-text">
                <div class="notif-date-stamp">3 November 2025</div>
                <p class="notif-desc">Driver Andi T. mengajukan perubahan jadwal operasional untuk tanggal 7 November</p>
            </div>
            <button class="btn-notif-action"><i class="bi bi-arrow-right-short fs-4"></i></button>
        </div>

        <div class="notif-card item-notif" data-cat="pusat">
            <div class="notif-badge-code badge-pusat">PS</div>
            <div class="notif-body-text">
                <div class="notif-date-stamp">4 November 2025</div>
                <p class="notif-desc">Pusat mengirimkan pembaruan tarif dasar untuk armada mobil Avanza di Makassar</p>
            </div>
            <button class="btn-notif-action"><i class="bi bi-arrow-right-short fs-4"></i></button>
        </div>

        <div class="notif-card item-notif" data-cat="keamanan">
            <div class="notif-badge-code badge-keamanan">KM</div>
            <div class="notif-body-text">
                <div class="notif-date-stamp">7 November 2025</div>
                <p class="notif-desc">Upaya login mencurigakan terdeteksi pada akun admin Makassar</p>
            </div>
            <button class="btn-notif-action"><i class="bi bi-arrow-right-short fs-4"></i></button>
        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function applyDropdownFilter(category, labelName) {
        // Ganti teks label tombol utama secara dinamis
        document.getElementById('selectedFilterText').innerText = labelName;

        // Saring baris kartu notifikasi secara instan
        const items = document.querySelectorAll('.item-notif');
        items.forEach(item => {
            if (category === 'all') {
                item.style.display = 'flex';
            } else {
                if (item.getAttribute('data-cat') === category) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            }
        });
    }
</script>

</body>
</html>