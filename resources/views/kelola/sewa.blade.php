<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoRent Admin - Mobil Disewa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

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
            color: var(--text);
            overflow-x: hidden;
            padding-bottom: 60px;
        }

        .main-content { padding: 30px; }

        /* --- NAVBAR CUSTOM --- */
        .navbar-custom {
            background: white;
            border-radius: 30px;
            padding: 15px 30px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }
        .welcome-text h3 { color: var(--secondary); font-weight: 700; margin: 0; }
        .welcome-text p { color: var(--muted); margin: 0; font-size: 14px; }

        /* BUTTON BACK INTERAKTIF */
        .btn-back-dashboard {
            width: 42px;
            height: 42px;
            background-color: var(--bg);
            color: var(--secondary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-back-dashboard:hover {
            background-color: var(--secondary);
            color: var(--white);
            transform: scale(1.05);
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

        /* --- SIDEBAR --- */
        .offcanvas { border-top-right-radius: 25px; border-bottom-right-radius: 25px; width: 280px !important; }
        .menu-link {
            text-decoration: none; display: flex; align-items: center; gap: 14px;
            padding: 15px 18px; border-radius: 18px; margin-bottom: 10px;
            color: #5d6d86; font-weight: 500; transition: .3s;
        }
        .menu-link:hover, .menu-link.active { background: var(--primary-soft); color: var(--secondary); }

        /* --- NAVIGATION TABS RENTED --- */
        .nav-tabs-custom {
            border-bottom: 2px solid #EAF2F5;
            margin-bottom: 25px;
            gap: 10px;
        }
        .nav-tabs-custom .nav-link {
            border: none;
            color: var(--muted);
            font-weight: 600;
            font-size: 16px;
            padding: 12px 30px;
            position: relative;
            transition: 0.3s;
        }
        .nav-tabs-custom .nav-link:hover { color: var(--secondary); }
        .nav-tabs-custom .nav-link.active {
            color: var(--secondary);
            background: transparent;
            font-weight: 700;
        }
        .nav-tabs-custom .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 3px;
            background-color: #54E0DE;
            border-radius: 3px;
        }

        /* --- BADGE TOTAL UNIT --- */
        .total-unit-badge {
            background-color: var(--secondary);
            color: var(--white);
            font-weight: 600;
            padding: 8px 25px;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 25px;
            font-size: 14px;
        }

        /* --- CAR LISTING CARDS --- */
        .car-rent-card {
            background: var(--white);
            border-radius: 30px;
            padding: 25px 35px;
            box-shadow: var(--shadow);
            margin-bottom: 20px;
            border: 1px solid #EAF2F5;
            transition: transform 0.3s, opacity 0.3s, margin 0.3s;
        }
        .car-rent-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(23, 58, 112, 0.08);
        }
        .car-image-container {
            background: #f8f9fa;
            border-radius: 20px;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .car-image-container img {
            max-width: 100%;
            height: 140px;
            object-fit: contain;
            filter: drop-shadow(0 10px 10px rgba(0,0,0,0.05));
        }
        .brand-logo {
            width: 40px;
            height: 40px;
            object-fit: contain;
            background: #fff;
            border-radius: 10px;
            padding: 4px;
            box-shadow: var(--shadow);
        }
        .car-title { color: var(--secondary); font-weight: 700; font-size: 22px; margin: 0; }

        .service-info-grid { color: var(--muted); font-size: 13px; margin-top: 15px; }
        .service-info-grid i { color: var(--secondary); margin-right: 8px; font-size: 16px; }

        /* --- INTERACTIVE BUTTON --- */
        .btn-status-selesai {
            background-color: var(--secondary);
            color: var(--white);
            font-weight: 600;
            padding: 12px 35px;
            border-radius: 15px;
            border: none;
            transition: 0.3s;
        }
        .btn-status-selesai:hover {
            background-color: #1e4a8d;
            box-shadow: 0 4px 15px rgba(23, 58, 112, 0.2);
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
        <div class="text-secondary small mb-3">MENU UTAMA</div>
        <a href="{{ route('kelola.index') }}" class="menu-link active"><i class="bi bi-car-front-fill"></i> Kelola Mobil</a>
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

            <a href="{{ route('kelola.index') }}" class="btn-back-dashboard" title="Kembali ke Manajemen Mobil">
                <i class="bi bi-arrow-left fs-5"></i>
            </a>

            <div class="welcome-text">
                <h3>Mobil Disewa</h3>
                <p>Status Penggunaan Armada Aktif</p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-4 d-none d-md-flex">
            <div class="d-flex align-items-center gap-4 me-3 d-none d-md-flex">
                <a href="{{ route('admin.dashboard') }}" class="top-menu"><i class="bi bi-house-door-fill"></i><small>Beranda</small></a>
                <a href="{{ route('notifikasi.index') }}" class="top-menu"><i class="bi bi-bell-fill"></i><small>Notifikasi</small></a>
                <a href="{{ route('pesanan.index') }}" class="top-menu"><i class="bi bi-calendar-event-fill"></i><small>Pesanan</small></a>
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

    <ul class="nav nav-tabs nav-tabs-custom" id="carBrandTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all-cars" type="button" role="tab">Semua</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="toyota-tab" data-bs-toggle="tab" data-bs-target="#toyota" type="button" role="tab">Toyota</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="honda-tab" data-bs-toggle="tab" data-bs-target="#honda" type="button" role="tab">Honda</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="mitsubishi-tab" data-bs-toggle="tab" data-bs-target="#mitsubishi" type="button" role="tab">Mitsubishi</button>
        </li>
    </ul>

    <div class="tab-content" id="carBrandTabsContent">

        <div class="tab-pane fade show active" id="all-cars" role="tabpanel">
            <div class="total-unit-badge badge-counter">3 Unit Sedang Disewa</div>

            <div class="car-rent-card" data-car-name="Avanza">
                <div class="row align-items-center g-4">
                    <div class="col-md-4 text-center">
                        <div class="car-image-container">
                            <img src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341?w=1200" alt="Toyota Avanza">
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/9/9d/Toyota_carlogo.svg" class="brand-logo">
                            <div>
                                <h3 class="car-title">Avanza</h3>
                                <small class="text-muted">Toyota • 2021</small>
                            </div>
                        </div>
                        <div class="service-info-grid">
                            <div class="row g-2">
                                <div class="col-6"><i class="bi bi-people-fill"></i> 7 Kursi</div>
                                <div class="col-6"><i class="bi bi-gear-wide-connected"></i> Automatic</div>
                                <div class="col-6"><i class="bi bi-hash"></i> DD 1234 AB</div>
                                <div class="col-6"><i class="bi bi-tag-fill"></i> Rp 200rb</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 text-md-end text-start">
                        <button class="btn btn-status-selesai" onclick="selesaikanSewa(this, 'Avanza')">Selesai</button>
                    </div>
                </div>
            </div>

            <div class="car-rent-card" data-car-name="Xpander">
                <div class="row align-items-center g-4">
                    <div class="col-md-4 text-center">
                        <div class="car-image-container">
                            <img src="https://imgcdn.oto.com/medium/gallery/exterior/28/1635/mitsubishi-xpander-17705.jpg" alt="Mitsubishi Xpander">
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/5/5a/Mitsubishi_logo.svg" class="brand-logo">
                            <div>
                                <h3 class="car-title">Xpander</h3>
                                <small class="text-muted">Mitsubishi • 2022</small>
                            </div>
                        </div>
                        <div class="service-info-grid">
                            <div class="row g-2">
                                <div class="col-6"><i class="bi bi-people-fill"></i> 7 Kursi</div>
                                <div class="col-6"><i class="bi bi-gear-wide-connected"></i> Manual</div>
                                <div class="col-6"><i class="bi bi-hash"></i> DD 5678 CD</div>
                                <div class="col-6"><i class="bi bi-tag-fill"></i> Rp 250rb</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 text-md-end text-start">
                        <button class="btn btn-status-selesai" onclick="selesaikanSewa(this, 'Xpander')">Selesai</button>
                    </div>
                </div>
            </div>

            <div class="car-rent-card" data-car-name="Brio">
                <div class="row align-items-center g-4">
                    <div class="col-md-4 text-center">
                        <div class="car-image-container">
                            <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=1200" alt="Honda Brio">
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/3/38/Honda.svg" class="brand-logo">
                            <div>
                                <h3 class="car-title">Brio</h3>
                                <small class="text-muted">Honda • 2023</small>
                            </div>
                        </div>
                        <div class="service-info-grid">
                            <div class="row g-2">
                                <div class="col-6"><i class="bi bi-people-fill"></i> 5 Kursi</div>
                                <div class="col-6"><i class="bi bi-gear-wide-connected"></i> Automatic</div>
                                <div class="col-6"><i class="bi bi-hash"></i> DD 9101 EF</div>
                                <div class="col-6"><i class="bi bi-tag-fill"></i> Rp 150rb</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 text-md-end text-start">
                        <button class="btn btn-status-selesai" onclick="selesaikanSewa(this, 'Brio')">Selesai</button>
                    </div>
                </div>
            </div>

        </div>

        <div class="tab-pane fade" id="toyota" role="tabpanel">
            <div class="text-center py-5 text-muted">Gunakan tab utama "Semua" untuk manajemen interaktif.</div>
        </div>
        <div class="tab-pane fade" id="honda" role="tabpanel">
            <div class="text-center py-5 text-muted">Gunakan tab utama "Semua" untuk manajemen interaktif.</div>
        </div>
        <div class="tab-pane fade" id="mitsubishi" role="tabpanel">
            <div class="text-center py-5 text-muted">Gunakan tab utama "Semua" untuk manajemen interaktif.</div>
        </div>

    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let totalMobilAktif = 3;

    function selesaikanSewa(buttonElement, namaMobil) {
        Swal.fire({
            title: 'Selesaikan Sewa?',
            text: `Apakah armada ${namaMobil} sudah dikembalikan oleh pelanggan?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#173A70',
            cancelButtonColor: '#7C8BA1',
            confirmButtonText: 'Ya, Selesai!',
            cancelButtonText: 'Batal',
            borderRadius: '25px'
        }).then((result) => {
            if (result.isConfirmed) {
                const carCard = buttonElement.closest('.car-rent-card');

                carCard.style.opacity = '0';
                carCard.style.transform = 'scale(0.9)';

                setTimeout(() => {
                    carCard.remove();

                    totalMobilAktif--;
                    const badgeCounter = document.querySelector('.badge-counter');

                    if (totalMobilAktif > 0) {
                        badgeCounter.innerText = `${totalMobilAktif} Unit Sedang Disewa`;
                    } else {
                        badgeCounter.innerText = `Semua Sewa Selesai`;
                        document.getElementById('all-cars').innerHTML += `
                            <div class="text-center py-5 text-muted">
                                <i class="bi bi-check-circle-fill text-success fs-1 d-block mb-3"></i>
                                <h5 class="fw-bold">Semua Mobil Selesai Disewa</h5>
                                <p class="small">Saat ini tidak ada armada aktif di jalan.</p>
                            </div>`;
                    }

                    Swal.fire({
                        title: 'Berhasil!',
                        text: `Status armada ${namaMobil} sekarang kembali 'Tersedia'.`,
                        icon: 'success',
                        confirmButtonColor: '#173A70'
                    });
                }, 300);
            }
        });
    }
</script>
</body>
</html>