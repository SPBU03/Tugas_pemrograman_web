<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembaruan Info - GoRent</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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

        /* --- PAGE HEADER ACTION --- */
        .header-action {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 20px;
        }
        .btn-circle-back {
            background: var(--secondary); color: white;
            width: 40px; height: 40px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none; box-shadow: 0 4px 10px rgba(23, 58, 112, 0.2);
        }
        .page-title-text {
            font-size: 18px;
            font-weight: 700;
            color: var(--secondary);
            margin: 0;
        }

        /* --- ROBOT ANNOUNCEMENT BOX --- */
        .robot-box {
            background: #CCF8F7;
            border-radius: 25px;
            padding: 15px 20px;
            margin: 0 20px 25px 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 8px 20px rgba(84, 224, 222, 0.15);
        }
        .robot-avatar {
            width: 65px; height: 65px;
            background: white; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 32px; flex-shrink: 0;
            box-shadow: inset 0 0 10px rgba(0,0,0,0.05);
        }
        .robot-text {
            font-size: 12px; font-weight: 500;
            color: #173A70; line-height: 1.5; margin: 0;
        }

        /* --- GRID CARDS PEMBARUAN --- */
        .info-grid-container {
            padding: 0 20px;
        }
        .info-card {
            background: white;
            border-radius: 25px;
            padding: 20px 15px;
            text-align: center;
            box-shadow: var(--shadow);
            border: 1px solid transparent;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.2s, border-color 0.2s;
        }
        .info-card:hover {
            transform: translateY(-3px);
            border-color: var(--primary);
        }
        .info-card h6 {
            font-size: 15px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 15px;
        }
        .info-card-icon {
            font-size: 45px;
            color: var(--secondary);
            margin-bottom: 15px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .btn-ubah-info {
            background: #173A70;
            color: white;
            border: none;
            padding: 6px 20px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            transition: background 0.2s;
        }
        .btn-ubah-info:hover {
            background: #112B54;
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
                <h4>Pembaruan Info</h4>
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
            <a href="{{ route('laporan.index') }}" class="menu-link"><i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan</a>
            <a href="{{ route('pembaruan.index') }}" class="menu-link active"><i class="bi bi-megaphone-fill"></i> Pembaruan Info</a>
            <hr>
            <a href="#" class="menu-link text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</a>
        </div>
    </div>

    <div class="header-action">
        <a href="{{ route('admin.dashboard') }}" class="btn-circle-back">
            <i class="bi bi-arrow-left fs-5"></i>
        </a>
        <h5 class="page-title-text">Pembaruan Info</h5>
    </div>

    <div class="robot-box">
        <div class="robot-avatar">🤖</div>
        <div>
            <p class="robot-text">“Halo Admin, yuk cek kembali dan perbarui informasi yang perlu diperbarui agar sistem tetap berjalan lancar dan informasi untuk pelanggan tersampaikan dengan baik.”</p>
        </div>
    </div>

    <div class="info-grid-container mb-4">
        <div class="row g-3">

            <div class="col-6">
                <div class="info-card">
                    <h6>Informasi Mobil</h6>
                    <div class="info-card-icon"><i class="bi bi-car-front"></i></div>
                    <button class="btn-ubah-info" data-bs-toggle="modal" data-bs-target="#modMobil">Ubah Info</button>
                </div>
            </div>

            <div class="col-6">
                <div class="info-card">
                    <h6>Informasi Pemesanan</h6>
                    <div class="info-card-icon"><i class="bi bi-journal-text"></i></div>
                    <button class="btn-ubah-info" data-bs-toggle="modal" data-bs-target="#modPesanan">Ubah Info</button>
                </div>
            </div>

            <div class="col-6">
                <div class="info-card">
                    <h6>Informasi Customer</h6>
                    <div class="info-card-icon"><i class="bi bi-people"></i></div>
                    <button class="btn-ubah-info" data-bs-toggle="modal" data-bs-target="#modCustomer">Ubah Info</button>
                </div>
            </div>

            <div class="col-6">
                <div class="info-card">
                    <h6>Informasi Promo</h6>
                    <div class="info-card-icon"><i class="bi bi-ticket-perforated"></i></div>
                    <button class="btn-ubah-info" data-bs-toggle="modal" data-bs-target="#modPromo">Ubah Info</button>
                </div>
            </div>

            <div class="col-6">
                <div class="info-card">
                    <h6>Informasi Perawatan</h6>
                    <div class="info-card-icon"><i class="bi bi-wrench-adjustable-circle"></i></div>
                    <button class="btn-ubah-info" data-bs-toggle="modal" data-bs-target="#modRawat">Ubah Info</button>
                </div>
            </div>

            <div class="col-6">
                <div class="info-card">
                    <h6>Informasi Perusahaan</h6>
                    <div class="info-card-icon"><i class="bi bi-building"></i></div>
                    <button class="btn-ubah-info" data-bs-toggle="modal" data-bs-target="#modCompany">Ubah Info</button>
                </div>
            </div>

        </div>
    </div>

    <div class="modal fade" id="modMobil" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold"><i class="bi bi-car-front me-2"></i> Edit Data Unit Mobil</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body fs-13">
                    <div class="mb-3">
                        <label class="form-label fw-semibold mb-1">Status Ketersediaan</label>
                        <select class="form-select form-select-sm">
                            <option>Ready (Tersedia)</option>
                            <option>Disewa</option>
                            <option>Masuk Bengkel</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold mb-1">Harga Sewa per Hari (Rp)</label>
                        <input type="number" class="form-control form-control-sm" value="350000">
                    </div>
                    <button class="btn btn-sm w-100 text-white" style="background: var(--secondary);" data-bs-dismiss="modal" onclick="showSwalNotification('Info mobil berhasil diperbarui!')">Simpan Pembaruan</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modPesanan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold"><i class="bi bi-journal-text me-2"></i> Edit Status Pemesanan</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body fs-13">
                    <div class="mb-3">
                        <label class="form-label fw-semibold mb-1">ID Transaksi / Booking</label>
                        <input type="text" class="form-control form-control-sm" value="TRX-2026-0041" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold mb-1">Status Pesanan</label>
                        <select class="form-select form-select-sm">
                            <option>Menunggu Pembayaran</option>
                            <option selected>Pembayaran Berhasil / Selesai</option>
                            <option>Mobil Sudah Diambil</option>
                            <option>Dibatalkan</option>
                        </select>
                    </div>
                    <button class="btn btn-sm w-100 text-white" style="background: var(--secondary);" data-bs-dismiss="modal" onclick="showSwalNotification('Status pesanan berhasil diupdate!')">Simpan Status</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modCustomer" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold"><i class="bi bi-people me-2"></i> Kelola Verifikasi Akun Customer</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body fs-13">
                    <div class="mb-3">
                        <label class="form-label fw-semibold mb-1">Nama Pengguna</label>
                        <input type="text" class="form-control form-control-sm" value="Narsyah Fitri" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold mb-1">Status Validasi KTP & SIM</label>
                        <select class="form-select form-select-sm">
                            <option selected>Verified (Disetujui)</option>
                            <option>Pending (Sedang Dicek)</option>
                            <option>Ditolak (Foto Blur)</option>
                        </select>
                    </div>
                    <button class="btn btn-sm w-100 text-white" style="background: var(--secondary);" data-bs-dismiss="modal" onclick="showSwalNotification('Status verifikasi customer diperbarui!')">Perbarui Akun</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modPromo" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold"><i class="bi bi-ticket-perforated me-2"></i> Atur Voucher & Promo GoRent</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body fs-13">
                    <div class="mb-3">
                        <label class="form-label fw-semibold mb-1">Kode Promo Baru</label>
                        <input type="text" class="form-control form-control-sm" value="GORENTPALU">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold mb-1">Potongan Harga (%)</label>
                        <input type="number" class="form-control form-control-sm" value="15">
                    </div>
                    <button class="btn btn-sm w-100 text-white" style="background: var(--secondary);" data-bs-dismiss="modal" onclick="showSwalNotification('Kode promo baru berhasil diaktifkan!')">Aktifkan Voucher</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modRawat" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold"><i class="bi bi-wrench-adjustable-circle me-2"></i> Log Bengkel Berkala</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body fs-13">
                    <div class="mb-3">
                        <label class="form-label fw-semibold mb-1">Pilih Unit Armada</label>
                        <select class="form-select form-select-sm">
                            <option>Toyota Veloz (DN 1234 PA)</option>
                            <option>Honda Civic Sedan (DN 9999 AA)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold mb-1">Jenis Perawatan Teknis</label>
                        <input type="text" class="form-control form-control-sm" value="Ganti Oli Mesin & Filter">
                    </div>
                    <button class="btn btn-sm w-100 text-white" style="background: var(--secondary);" data-bs-dismiss="modal" onclick="showSwalNotification('Log service berhasil masuk sistem!')">Catat Log Perawatan</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modCompany" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold"><i class="bi bi-building me-2"></i> Profil & Identitas Rental</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body fs-13">
                    <div class="mb-3">
                        <label class="form-label fw-semibold mb-1">Nomor WhatsApp CS Admin</label>
                        <input type="text" class="form-control form-control-sm" value="082299xxxxxx">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold mb-1">Alamat Kantor Pusat</label>
                        <textarea class="form-control form-control-sm" rows="2">Jl. Inpres Manonda, Palu, Sulawesi Tengah</textarea>
                    </div>
                    <button class="btn btn-sm w-100 text-white" style="background: var(--secondary);" data-bs-dismiss="modal" onclick="showSwalNotification('Data identitas GoRent berhasil disimpan!')">Simpan Profil</button>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function showSwalNotification(messageText) {
            Swal.fire({
                title: 'Pemberitahuan',
                text: messageText,
                icon: 'success',
                confirmButtonColor: '#173A70',
                confirmButtonText: 'Selesai',
                background: '#FFFFFF',
                customClass: {
                    popup: 'border-radius-20'
                }
            });
        }
    </script>
</body>
</html>