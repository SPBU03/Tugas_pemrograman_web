<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendapatan Admin - GoRent</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
            font-weight: 700;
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
            padding: 10px 0 20px 0;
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

        /* --- GRAPH & BRAND CARDS --- */
        .main-card-render {
            background: white;
            border-radius: 24px;
            padding: 25px;
            box-shadow: var(--shadow);
            margin-bottom: 20px;
        }
        .chart-container {
            position: relative;
            height: 280px;
            width: 100%;
            margin-top: 15px;
        }
        .brand-logo-card {
            background: white;
            border-radius: 18px;
            padding: 15px 10px;
            text-align: center;
            box-shadow: 0 6px 15px rgba(0,0,0,0.03);
            border: 1px solid #EBF1F6;
        }
        .brand-logo-card img {
            height: 35px;
            width: auto;
            object-fit: contain;
            margin-bottom: 8px;
        }
        .brand-income-badge {
            background: var(--secondary);
            color: white;
            font-size: 13px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 10px;
            display: inline-block;
            margin-top: 8px;
        }

        /* --- INCOME CAR VISUAL CARD --- */
        .income-car-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            border: 1px solid #EBF1F6;
            margin-bottom: 15px;
        }
        .car-image-bg {
            background: #f8f9fa;
            padding: 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 140px;
        }
        .car-image-bg img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
        }
        .car-detail-body {
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .car-brand-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--secondary);
        }
        .brand-mini-logo {
            width: 35px;
            height: 35px;
            object-fit: contain;
            background: #fff;
            border-radius: 8px;
            padding: 4px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
            border: 1px solid #EBF1F6;
        }
        .unit-count-badge {
            background: var(--secondary);
            color: white;
            font-weight: 700;
            font-size: 13px;
            padding: 6px 14px;
            border-radius: 30px;
        }

        /* --- BOTTOM NAV BAR MOBILE --- */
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
                <h4>Pendapatan Hari Ini</h4>
                <span>Dashboard Manajemen GoRent</span>
            </div>
        </div>

        <div class="navbar-right">
            <a href="{{ route('admin.dashboard') }}" class="nav-link-item"><i class="bi bi-house-door-fill"></i><span>Beranda</span></a>
            <a href="{{ route('notifikasi.index') }}" class="nav-link-item"><i class="bi bi-bell-fill"></i><span>Notifikasi</span></a>
            <a href="{{ route('pesanan.index') }}" class="nav-link-item"><i class="bi bi-calendar-check-fill"></i><span>Pesanan</span></a>
            <a href="{{ route('profil.index') }}" class="nav-link-item"><i class="bi bi-person-fill"></i><span>Profil</span></a>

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
            <a href="{{ route('laporan.index') }}" class="menu-link"><i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan</a>
            <a href="{{ route('pembaruan.index') }}" class="menu-link"><i class="bi bi-megaphone-fill"></i> Pembaruan Info</a>
            <hr>
            <a href="#" class="menu-link text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</a>
        </div>
    </div>

    <div class="header-action">
        <a href="{{ route('laporan.index') }}" class="btn-circle-back">
            <i class="bi bi-arrow-left fs-5"></i>
        </a>
        <h5 class="page-title-text">Pendapatan</h5>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="main-card-render">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold m-0" style="color: var(--secondary)">Aliran Pendapatan per Jam (Rp)</h6>
                    <span class="badge bg-light text-dark fw-normal">Live</span>
                </div>
                <div class="chart-container">
                    <canvas id="incomeChart"></canvas>
                </div>
            </div>

            <div class="main-card-render p-3">
                <div class="row g-2">
                    <div class="col-4">
                        <div class="brand-logo-card">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/9/9d/Toyota_carlogo.svg" alt="Toyota">
                            <div class="fw-bold text-muted" style="font-size: 11px;">Toyota</div>
                            <div class="brand-income-badge">6.8M</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="brand-logo-card">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/5/5a/Mitsubishi_logo.svg" alt="Mitsubishi">
                            <div class="fw-bold text-muted" style="font-size: 11px;">Mitsubishi</div>
                            <div class="brand-income-badge">1.5M</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="brand-logo-card">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/3/38/Honda.svg" alt="Honda">
                            <div class="fw-bold text-muted" style="font-size: 11px;">Honda</div>
                            <div class="brand-income-badge">5.0M</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="main-card-render">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold m-0" style="color: var(--secondary)">Mobil Peminatan Hari Ini</h6>
                    <small class="text-muted" style="font-size: 11px;">18 Mei 2026</small>
                </div>

                <div class="income-car-card">
                    <div class="car-image-bg">
                        <img src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341?w=1200" alt="Toyota Avanza">
                    </div>
                    <div class="car-detail-body">
                        <div class="d-flex align-items-center gap-2">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/9/9d/Toyota_carlogo.svg" class="brand-mini-logo" alt="Logo Toyota">
                            <span class="car-brand-title">Avanza</span>
                        </div>
                        <span class="unit-count-badge">6 Unit</span>
                    </div>
                </div>

                <div class="income-car-card">
                    <div class="car-image-bg">
                        <img src="https://imgcdn.oto.com/medium/gallery/exterior/28/1635/mitsubishi-xpander-17705.jpg" alt="Mitsubishi Xpander">
                    </div>
                    <div class="car-detail-body">
                        <div class="d-flex align-items-center gap-2">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/5/5a/Mitsubishi_logo.svg" class="brand-mini-logo" alt="Logo Mitsubishi">
                            <span class="car-brand-title">Xpander</span>
                        </div>
                        <span class="unit-count-badge">2 Unit</span>
                    </div>
                </div>

                <div class="income-car-card">
                    <div class="car-image-bg">
                        <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=1200" alt="Honda Brio">
                    </div>
                    <div class="car-detail-body">
                        <div class="d-flex align-items-center gap-2">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/3/38/Honda.svg" class="brand-mini-logo" alt="Logo Honda">
                            <span class="car-brand-title">Brio</span>
                        </div>
                        <span class="unit-count-badge">4 Unit</span>
                    </div>
                </div>

                <button class="btn w-100 mt-2 fw-semibold text-white d-flex align-items-center justify-content-center gap-2"
                        style="background: var(--secondary); border-radius: 12px; padding: 12px 0;"
                        onclick="loadPreviousDayData()">
                    <i class="bi bi-chevron-left"></i> Hari Sebelumnya
                </button>
            </div>
        </div>
    </div>

    <div class="app-bottom-nav d-lg-none">
        <a href="{{ route('admin.dashboard') }}" class="nav-item-app text-decoration-none"><i class="bi bi-house-door-fill"></i><span>Beranda</span></a>
        <a href="{{ route('notifikasi.index') }}" class="nav-item-app text-decoration-none"><i class="bi bi-bell-fill"></i><span>Notifikasi</span></a>
        <a href="{{ route('pesanan.index') }}" class="nav-item-app text-decoration-none"><i class="bi bi-calendar-check-fill"></i><span>Pesanan</span></a>
        <a href="{{ route('profil.index') }}" class="nav-item-app text-decoration-none"><i class="bi bi-person-fill"></i><span>Profil</span></a>
    </div>

    <script>
        // Inisialisasi Grafik Batang Interaktif (Chart.js)
        const ctx = document.getElementById('incomeChart').getContext('2d');
        const incomeChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['08', '09', '10', '11', '12', '13', '14', '15', '16'],
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: [120000, 180000, 150000, 200000, 248000, 300000, 220000, 278000, 310000],
                    backgroundColor: '#173A70',
                    borderRadius: 4,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { color: '#7C8BA1', font: { family: 'Poppins', size: 11 } },
                        grid: { color: '#EBF1F6' }
                    },
                    x: {
                        ticks: { color: '#7C8BA1', font: { family: 'Poppins', size: 11 } },
                        grid: { display: false }
                    }
                }
            }
        });

        function loadPreviousDayData() {
            alert("Memuat arsitektur data transaksi pendapatan dari hari sebelumnya...");
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>