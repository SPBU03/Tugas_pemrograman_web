<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kelola Mobil - GoRent</title>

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

        /* --- ACTION HEADER --- */
        .header-action {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
        }
        .btn-circle-back {
            background: var(--secondary); color: white;
            width: 40px; height: 40px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none; box-shadow: 0 4px 10px rgba(23, 58, 112, 0.2);
        }
        .btn-status-badge {
            background: white; color: var(--secondary); border-radius: 20px;
            padding: 8px 20px; font-weight: 600; font-size: 14px; box-shadow: var(--shadow);
        }

        /* --- HERO DISPLAY --- */
        .car-hero-section {
            text-align: center; padding: 0 0 20px 0; position: relative;
        }
        .car-main-img { width: 100%; max-width: 320px; object-fit: contain; }
        .car-spec-specs { position: absolute; right: 0; top: 10px; text-align: right; }
        .spec-item-box h5 { color: var(--secondary); font-weight: 700; margin: 0; font-size: 16px; }
        .spec-item-box p { color: var(--muted); font-size: 11px; margin-bottom: 10px; }
        .car-name-display { font-size: 32px; font-weight: 800; color: var(--secondary); text-align: right; margin-top: 5px; }

        /* --- SECTION CARDS --- */
        .section-box-card {
            background: white; border-radius: 20px; padding: 20px;
            margin-bottom: 15px; box-shadow: var(--shadow); position: relative;
        }
        .edit-icon-trigger {
            position: absolute; top: 20px; right: 20px;
            color: #5d6d86; font-size: 18px; cursor: pointer;
            border: none; background: none;
        }
        .box-card-title { font-size: 15px; font-weight: 700; color: var(--secondary); margin-bottom: 15px; }

        /* Grid Data Display */
        .info-grid-row { display: flex; margin-bottom: 6px; font-size: 13px; }
        .info-grid-label { width: 90px; color: var(--muted); }
        .info-grid-value { color: var(--text); font-weight: 500; }

        .feature-list-text { color: var(--muted); font-size: 13px; line-height: 1.6; }

        /* Status Custom Display */
        .status-radio-group { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
        .status-radio-box { display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 500; }
        .dot-status { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }

        /* --- BUTTONS --- */
        .btn-action-danger {
            background: var(--primary); color: var(--secondary);
            border: none; font-weight: 700; padding: 12px 0; border-radius: 25px;
            flex: 1; text-align: center; font-size: 15px;
        }
        .btn-action-success {
            background: #54E0B4; color: var(--secondary);
            border: none; font-weight: 700; padding: 12px 0; border-radius: 25px;
            flex: 1; text-align: center; font-size: 15px;
        }

        /* Modals Form Styling */
        .modal-content { border-radius: 25px; border: none; padding: 10px; }
        .modal-header { border-bottom: none; color: var(--secondary); }
        .modal-footer { border-top: none; }
        .form-control, .form-select { border-radius: 12px; padding: 10px 15px; font-size: 14px; border: 1px solid #e2e8f0; }
        .form-control:focus, .form-select:focus { box-shadow: 0 0 0 3px var(--primary-soft); border-color: var(--primary); }

        /* --- SIDEBAR STYLE --- */
        .offcanvas { border-top-right-radius: 25px; border-bottom-right-radius: 25px; width: 280px !important; }
        .menu-link {
            text-decoration: none; display: flex; align-items: center; gap: 14px;
            padding: 15px 18px; border-radius: 18px; margin-bottom: 10px;
            color: #5d6d86; font-weight: 500; transition: .3s;
        }
        .menu-link:hover, .menu-link.active { background: var(--primary-soft); color: var(--secondary); }

        /* --- BOTTOM NAV --- */
        .app-bottom-nav {
            position: fixed; bottom: 0; left: 0; right: 0;
            background: white; box-shadow: 0 -5px 20px rgba(0,0,0,0.05);
            display: flex; justify-content: space-around; padding: 10px 0; z-index: 999;
        }
        .nav-item-app { text-decoration: none; color: var(--muted); text-align: center; font-size: 11px; font-weight: 500; opacity: 0.6; transition: 0.2s; }
        .nav-item-app:hover, .nav-item-app.active { opacity: 1; color: var(--secondary); }
        .nav-item-app i { font-size: 20px; display: block; margin-bottom: 2px; }
        .nav-item-app.active .nav-icon-wrapper { background: var(--primary-soft); color: var(--secondary); padding: 4px 18px; border-radius: 20px; }
    </style>
</head>
<body>

    <div class="top-brand-bar">
        <div class="navbar-left">
            <i class="bi bi-list fs-3" style="color: var(--secondary); cursor: pointer;" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu"></i>
            <div class="brand-title-block">
                <h4>Detail Mobil</h4>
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
            <a href="{{ route('kelola.index') }}" class="menu-link active"><i class="bi bi-car-front-fill"></i> Kelola Mobil</a>
            <a href="{{ route('service.index') }}" class="menu-link"><i class="bi bi-tools"></i> Area Service</a>
            <a href="{{ route('ulasan.index') }}" class="menu-link"><i class="bi bi-chat-left-text-fill"></i> Lihat Ulasan</a>
            <a href="{{ route('laporan.index') }}" class="menu-link"><i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan</a>
            <a href="{{ route('pembaruan.index') }}" class="menu-link"><i class="bi bi-megaphone-fill"></i> Pembaruan Info</a>
            <hr>
            <a href="#" class="menu-link text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</a>
        </div>
    </div>

    <div class="header-action">
        <a href="{{ route('kelola.index') }}" class="btn-circle-back">
            <i class="bi bi-arrow-left fs-5"></i>
        </a>
        <span class="btn-status-badge">
            Mobil Tersedia <i class="bi bi-chevron-right ms-1"></i>
        </span>
    </div>

    <div class="car-hero-section">
        <div class="car-spec-specs">
            <div class="spec-item-box"><h5>180 km/h</h5><p>kecepatan Max</p></div>
            <div class="spec-item-box"><h5>12 km/l</h5><p>Jarak Tempuh</p></div>
            <div class="spec-item-box"><h5>11.2s</h5><p>Akselerasi<br>0-100 km/jam</p></div>
        </div>
        <img src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341?w=1200" class="car-main-img" alt="Veloz">
        <div class="car-name-display">Veloz</div>
    </div>

    <div class="section-box-card d-flex justify-content-between align-items-center">
        <span class="box-card-title m-0" style="font-size: 16px;">Harga :</span>
        <div class="text-end me-4">
            <span class="fw-bold fs-5" style="color: var(--secondary)">Rp 200Rb/Days</span>
            <small class="text-muted d-block" style="font-size: 10px;">Sesuai Jarak</small>
        </div>
        <button class="edit-icon-trigger" data-bs-toggle="modal" data-bs-target="#modalHarga">
            <i class="bi bi-pencil-square"></i>
        </button>
    </div>

    <div class="row g-3 px-0 mb-2">
        <div class="col-6">
            <div class="section-box-card m-0" style="min-height: 185px;">
                <button class="edit-icon-trigger" data-bs-toggle="modal" data-bs-target="#modalDataMobil">
                    <i class="bi bi-pencil-square"></i>
                </button>
                <div class="box-card-title">Data Mobil</div>
                <div class="info-grid-row"><div class="info-grid-label">Plat</div><div class="info-grid-value">: DD 1234 AB</div></div>
                <div class="info-grid-row"><div class="info-grid-label">Tahun</div><div class="info-grid-value">: 2021</div></div>
                <div class="info-grid-row"><div class="info-grid-label">Warna</div><div class="info-grid-value">: Black Silver</div></div>
                <div class="info-grid-row"><div class="info-grid-label">Seat</div><div class="info-grid-value">: 7</div></div>
                <div class="info-grid-row"><div class="info-grid-label">Transmisi</div><div class="info-grid-value">: Automatic</div></div>
                <div class="info-grid-row"><div class="info-grid-label">BBM</div><div class="info-grid-value">: Bensin</div></div>
            </div>
        </div>
        <div class="col-6">
            <div class="section-box-card m-0" style="min-height: 185px;">
                <button class="edit-icon-trigger" data-bs-toggle="modal" data-bs-target="#modalFiturMobil">
                    <i class="bi bi-pencil-square"></i>
                </button>
                <div class="box-card-title">Fitur Mobil</div>
                <div class="feature-list-text">
                    AC / Climate Control<br>
                    Jok kulit<br>
                    Pengaturan kursi elektrik<br>
                    Armrest depan & belakang<br>
                    Cup holder<br>
                    Navigasi (GPS)<br>
                    Speaker system
                </div>
            </div>
        </div>
    </div>

    <div class="mb-3 text-end">
        <a href="{{ route('ulasan.index') }}" class="btn text-white fw-bold text-center pt-1" style="background: var(--secondary); border-radius: 12px; font-size: 13px; width: 100px; height: 32px; text-decoration: none;">Ulasan</a>
    </div>

    <div class="section-box-card">
        <button class="edit-icon-trigger" data-bs-toggle="modal" data-bs-target="#modalDokumen">
            <i class="bi bi-pencil-square"></i>
        </button>
        <div class="box-card-title">Manajemen Dokumen</div>
        <span class="text-muted" style="font-size: 12px;">STNK, Asuransi, Bukti Service, Tempo Pajak</span>
    </div>

    <div class="section-box-card">
        <button class="edit-icon-trigger" data-bs-toggle="modal" data-bs-target="#modalStatus">
            <i class="bi bi-pencil-square"></i>
        </button>
        <div class="box-card-title">Status & Ketersediaan Mobil</div>
        <div class="status-radio-group">
            <div class="status-radio-box"><span class="dot-status" style="background: #14995D;"></span><span>Tersedia</span></div>
            <div class="status-radio-box"><span class="dot-status" style="background: #2563EB;"></span><span>Disewa</span></div>
            <div class="status-radio-box"><span class="dot-status" style="background: #EA580C;"></span><span>Diservice</span></div>
            <div class="status-radio-box"><span class="dot-status" style="background: #DC2626;"></span><span>Tidak Aktif</span></div>
        </div>
    </div>

    <div class="section-box-card">
        <button class="edit-icon-trigger" data-bs-toggle="modal" data-bs-target="#modalRiwayat">
            <i class="bi bi-pencil-square"></i>
        </button>
        <div class="box-card-title">Riwayat Mobil</div>
        <span class="text-muted" style="font-size: 12px;">Kilometer masuk-keluar, Kerusakan yang pernah terjadi</span>
    </div>

    <div class="d-flex gap-3 mt-3">
        <button class="btn-action-danger">Hapus Mobil</button>
        <button class="btn-action-success" onclick="alert('Semua perubahan berhasil disimpan!')">Simpan Perubahan</button>
    </div>

    <div class="modal fade" id="modalHarga" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title fw-bold">Ubah Tarif Harga</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label font-size-14 text-muted">Tarif Sewa (per Hari)</label><input type="text" class="form-control" value="Rp 200Rb/Days"></div>
                    <div class="mb-3"><label class="form-label font-size-14 text-muted">Keterangan Jarak</label><input type="text" class="form-control" value="Sesuai Jarak"></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary w-25 border-0" style="border-radius:12px;" data-bs-dismiss="modal">Batal</button><button type="button" class="btn text-white w-50" style="background: var(--secondary); border-radius:12px;" data-bs-dismiss="modal">Simpan</button></div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDataMobil" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title fw-bold">Ubah Spesifikasi Data Mobil</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-6 mb-2"><label class="form-label text-muted small">No Plat</label><input type="text" class="form-control" value="DD 1234 AB"></div>
                        <div class="col-6 mb-2"><label class="form-label text-muted small">Tahun</label><input type="number" class="form-control" value="2021"></div>
                        <div class="col-6 mb-2"><label class="form-label text-muted small">Warna</label><input type="text" class="form-control" value="Black Silver"></div>
                        <div class="col-6 mb-2"><label class="form-label text-muted small">Jumlah Seat</label><input type="number" class="form-control" value="7"></div>
                        <div class="col-6 mb-2"><label class="form-label text-muted small">Transmisi</label><select class="form-select"><option selected>Automatic</option><option>Manual</option></select></div>
                        <div class="col-6 mb-2"><label class="form-label text-muted small">Jenis BBM</label><input type="text" class="form-control" value="Bensin"></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary border-0" style="border-radius:12px;" data-bs-dismiss="modal">Batal</button><button type="button" class="btn text-white px-4" style="background: var(--secondary); border-radius:12px;" data-bs-dismiss="modal">Terapkan</button></div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalFiturMobil" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title fw-bold">Kelola Fitur Fasilitas</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <label class="form-label text-muted small mb-2">Tulis daftar fitur (pisahkan dengan baris baru):</label>
                    <textarea class="form-control" rows="6">AC / Climate Control
Jok kulit
Pengaturan kursi elektrik
Armrest depan & belakang
Cup holder
Navigasi (GPS)
Speaker system</textarea>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary border-0" style="border-radius:12px;" data-bs-dismiss="modal">Batal</button><button type="button" class="btn text-white px-4" style="background: var(--secondary); border-radius:12px;" data-bs-dismiss="modal">Simpan Fitur</button></div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDokumen" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title fw-bold">Manajemen & Validasi Dokumen</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label text-muted small">Kelengkapan Dokumen</label><input type="text" class="form-control" value="STNK, Asuransi, Bukti Service, Tempo Pajak"></div>
                    <div class="mb-2"><label class="form-label text-muted small">Upload Scan Dokumen Baru (Opsional)</label><input type="file" class="form-control"></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary border-0" style="border-radius:12px;" data-bs-dismiss="modal">Batal</button><button type="button" class="btn text-white px-4" style="background: var(--secondary); border-radius:12px;" data-bs-dismiss="modal">Simpan</button></div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalStatus" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title fw-bold">Ubah Status Operasional</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <label class="form-label text-muted small mb-2">Pilih Status Saat Ini:</label>
                    <select class="form-select">
                        <option selected>Tersedia (Ready)</option>
                        <option>Disewa (On Trip)</option>
                        <option>Diservice (Maintenance)</option>
                        <option>Tidak Aktif</option>
                    </select>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary border-0" style="border-radius:12px;" data-bs-dismiss="modal">Batal</button><button type="button" class="btn text-white px-4" style="background: var(--secondary); border-radius:12px;" data-bs-dismiss="modal">Update Status</button></div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalRiwayat" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title fw-bold">Perbarui Catatan Riwayat</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label text-muted small">Catatan Penggunaan</label><textarea class="form-control" rows="3">Kilometer masuk-keluar, Kerusakan yang pernah terjadi</textarea></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary border-0" style="border-radius:12px;" data-bs-dismiss="modal">Batal</button><button type="button" class="btn text-white px-4" style="background: var(--secondary); border-radius:12px;" data-bs-dismiss="modal">Simpan Catatan</button></div>
            </div>
        </div>
    </div>

    <div class="app-bottom-nav d-lg-none">
        <a href="{{ route('admin.dashboard') }}" class="nav-item-app active">
            <div class="nav-icon-wrapper"><i class="bi bi-house-door-fill"></i></div>
            <span>Beranda</span>
        </a>
        <a href="{{ route('notifikasi.index') }}" class="nav-item-app"><i class="bi bi-bell-fill"></i><span>Notifikasi</span></a>
        <a href="{{ route('pesanan.index') }}" class="nav-item-app"><i class="bi bi-calendar-check-fill"></i><span>Pesanan</span></a>
        <a href="{{ route('profil.index') }}" class="nav-item-app"><i class="bi bi-person-fill"></i><span>Profil</span></a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>