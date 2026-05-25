<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Area Service - Admin Rental Mobil</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #54E0DE;
            --primary-soft: #D9FBFA;
            --secondary: #173A70;
            --bg: #EEF4F7;
            --text: #1C2B4A;
            --muted: #7C8BA1;
            --shadow: 0 8px 20px rgba(0,0,0,.05);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: var(--bg);
            font-family: 'Poppins', sans-serif;
        }

        /* NAVBAR */
        .navbar-custom {
            background: white;
            border-radius: 30px;
            padding: 20px 25px;
            box-shadow: var(--shadow);
        }

        .welcome-text h3 { color: var(--secondary); font-weight: 700; margin-bottom: 3px; }
        .welcome-text p { color: var(--muted); margin: 0; }

        .top-menu { text-decoration: none; color: var(--secondary); text-align: center; opacity: 0.6; transition: .3s; }
        .top-menu:hover, .top-menu.active { opacity: 1; color: #0d6efd; }
        .top-menu i { font-size: 22px; }
        .top-menu small { display: block; font-size: 12px; }

        /* MAIN */
        .main-content { padding: 30px; }

        /* BRAND TAB */
        .brand-tabs { display: flex; gap: 15px; overflow-x: auto; margin: 25px 0; padding-bottom: 5px; }
        .brand-btn {
            background: white; border: none; border-radius: 20px; padding: 12px 25px;
            font-weight: 600; color: var(--secondary); box-shadow: var(--shadow); white-space: nowrap;
            transition: .3s;
        }
        .brand-btn.active { background: var(--primary); }
        .brand-btn:hover { transform: translateY(-3px); }

        /* CARD */
        .service-card {
            background: white; border-radius: 30px; overflow: hidden;
            box-shadow: var(--shadow); transition: .3s; height: 100%;
        }
        .service-card:hover { transform: translateY(-5px); }

        .car-image { width: 100%; height: 220px; object-fit: cover; }
        .card-body-custom { padding: 22px; }

        .brand-logo {
            width: 55px; height: 55px; object-fit: contain; background: #fff;
            border-radius: 15px; padding: 8px; box-shadow: var(--shadow);
        }

        .car-title { font-size: 22px; font-weight: 700; color: var(--secondary); }

        .service-info { color: var(--muted); font-size: 14px; margin-top: 10px; }
        .service-info i { color: var(--secondary); margin-right: 8px; }

        .badge-open {
            background: #DDF8EE; color: #14995D; border-radius: 30px;
            padding: 8px 18px; font-size: 12px;
        }

        .btn-contact {
            background: var(--primary); color: var(--secondary); border: none;
            border-radius: 30px; padding: 10px 22px; font-weight: 600;
        }

        /* SIDEBAR */
        .offcanvas { border-top-right-radius: 25px; border-bottom-right-radius: 25px; width: 280px !important; }
        .menu-link {
            text-decoration: none; display: flex; align-items: center; gap: 14px;
            padding: 15px 18px; border-radius: 18px; margin-bottom: 10px;
            color: #5d6d86; font-weight: 500; transition: .3s;
        }
        .menu-link:hover, .menu-link.active { background: var(--primary-soft); color: var(--secondary); }

        .service-item { transition: all 0.4s ease; }

        @media(max-width:768px){
            .navbar-custom { flex-direction: column; gap: 20px; align-items: flex-start !important; }
        }
    </style>
</head>
<body>

<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMenu">
    <div class="offcanvas-header">
        <h5 class="fw-bold text-primary-emphasis">🚗 GoRent Admin</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div class="text-secondary small mb-3">MENU UTAMA</div>
        
        <a href="{{ route('kelola.index') }}" class="menu-link"><i class="bi bi-car-front-fill"></i> Kelola Mobil</a>
        <a href="{{ route('service.index') }}" class="menu-link active"><i class="bi bi-tools"></i> Area Service</a>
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
                <i class="bi bi-list fs-1"></i>
            </button>
            <div class="welcome-text">
                <h3>Area Service</h3>
                <p>Lokasi Bengkel Resmi Rental Mobil</p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-4 d-none d-md-flex">
            <a href="{{ route('admin.dashboard') }}" class="top-menu"><i class="bi bi-house-door-fill"></i><small>Beranda</small></a>
            <a href="{{ route('notifikasi.index') }}" class="top-menu"><i class="bi bi-bell-fill"></i><small>Notifikasi</small></a>
            <a href="{{ route('pesanan.index') }}" class="top-menu"><i class="bi bi-calendar-check-fill"></i><small>Pesanan</small></a>
            <a href="{{ route('profil.index') }}" class="top-menu"><i class="bi bi-person-fill"></i><small>Profil</small></a>
        </div>
    </div>

    <div class="brand-tabs">
        <button class="brand-btn active" data-filter="all">Semua</button>
        <button class="brand-btn" data-filter="toyota">Toyota</button>
        <button class="brand-btn" data-filter="honda">Honda</button>
        <button class="brand-btn" data-filter="mitsubishi">Mitsubishi</button>
    </div>

    <div class="row g-4" id="service-list">

        <div class="col-lg-6 service-item" data-brand="toyota">
            <div class="service-card">
                <img src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341?w=1200" class="car-image">
                <div class="card-body-custom">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/9/9d/Toyota_carlogo.svg" class="brand-logo">
                        <div>
                            <div class="car-title">Toyota Avanza</div>
                            <span class="badge-open">Buka</span>
                        </div>
                    </div>
                    <div class="service-info">
                        <i class="bi bi-geo-alt-fill"></i> Toyota Auto2000 Palembang, Jl. Kolonel H. Burlian
                    </div>
                    <div class="service-info">
                        <i class="bi bi-clock-fill"></i> 08:00 - 17:00 WIB
                    </div>
                    <button class="btn-contact mt-3">Hubungi Bengkel</button>
                </div>
            </div>
        </div>

        <div class="col-lg-6 service-item" data-brand="honda">
            <div class="service-card">
                <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=1200" class="car-image">
                <div class="card-body-custom">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/3/38/Honda.svg" class="brand-logo">
                        <div>
                            <div class="car-title">Honda Brio</div>
                            <span class="badge-open">Buka</span>
                        </div>
                    </div>
                    <div class="service-info">
                        <i class="bi bi-geo-alt-fill"></i> Honda Maju Motor, Jl. Soekarno Hatta
                    </div>
                    <div class="service-info">
                        <i class="bi bi-clock-fill"></i> 08:00 - 16:30 WIB
                    </div>
                    <button class="btn-contact mt-3">Hubungi Bengkel</button>
                </div>
            </div>
        </div>

        <div class="col-lg-6 service-item" data-brand="mitsubishi">
            <div class="service-card">
                <img src="https://imgcdn.oto.com/medium/gallery/exterior/28/1635/mitsubishi-xpander-17705.jpg" class="car-image">
                <div class="card-body-custom">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/5/5a/Mitsubishi_logo.svg" class="brand-logo">
                        <div>
                            <div class="car-title">Mitsubishi Xpander</div>
                            <span class="badge-open">Buka</span>
                        </div>
                    </div>
                    <div class="service-info">
                        <i class="bi bi-geo-alt-fill"></i> Mitsubishi Berlian Motor
                    </div>
                    <div class="service-info">
                        <i class="bi bi-clock-fill"></i> 08:00 - 17:00 WIB
                    </div>
                    <button class="btn-contact mt-3">Hubungi Bengkel</button>
                </div>
            </div>
        </div>

    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Logika Filter Brand Kartu
    document.querySelectorAll('.brand-btn').forEach(button => {
        button.addEventListener('click', () => {
            document.querySelectorAll('.brand-btn').forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');

            const filter = button.getAttribute('data-filter');
            const items = document.querySelectorAll('.service-item');

            items.forEach(item => {
                if (filter === 'all' || item.getAttribute('data-brand') === filter) {
                    item.classList.remove('d-none');
                    item.style.opacity = '0';
                    setTimeout(() => { item.style.opacity = '1'; }, 50);
                } else {
                    item.classList.add('d-none');
                }
            });
        });
    });
</script>

</body>
</html>