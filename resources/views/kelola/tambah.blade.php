<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Unit Baru - GoRent</title>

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

        /* --- ACTION HEADER --- */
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

        /* --- FORM SECTION CARDS --- */
        .section-form-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin: 0 20px 15px 20px;
            box-shadow: var(--shadow);
        }
        .form-card-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .form-card-title i {
            color: var(--primary);
            font-size: 18px;
        }

        /* Form Inputs */
        .form-label {
            font-size: 12px;
            font-weight: 500;
            color: var(--muted);
            margin-bottom: 6px;
        }
        .form-control, .form-select {
            border-radius: 12px;
            padding: 10px 15px;
            font-size: 14px;
            border: 1px solid #e2e8f0;
            color: var(--text);
            background-color: #f8fafc;
        }
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 3px var(--primary-soft);
            border-color: var(--primary);
            background-color: white;
        }

        /* Image Upload Box */
        .upload-placeholder-box {
            border: 2px dashed #cbd5e1;
            border-radius: 15px;
            padding: 30px 20px;
            text-align: center;
            cursor: pointer;
            background: #f8fafc;
            transition: 0.2s;
        }
        .upload-placeholder-box:hover {
            border-color: var(--primary);
            background: var(--primary-soft);
        }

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
                <h4>Tambah Unit</h4>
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
        <h5 class="page-title-text">Tambah Unit Mobil Baru</h5>
    </div>

    <form id="formTambahMobil" action="#" method="POST">

        <div class="section-form-card">
            <div class="form-card-title"><i class="bi bi-image"></i> Foto Unit Mobil</div>
            <div class="upload-placeholder-box" onclick="document.getElementById('foto_mobil').click()">
                <i class="bi bi-cloud-arrow-up fs-1 text-muted"></i>
                <p class="mb-1 fw-semibold small mt-2">Pilih atau Drop Foto Mobil di sini</p>
                <small class="text-muted d-block" style="font-size: 10px;">Format JPG, PNG (Maks. 2MB)</small>
                <input type="file" id="foto_mobil" class="d-none" accept="image/*">
            </div>
        </div>

        <div class="section-form-card">
            <div class="form-card-title"><i class="bi bi-tags-fill"></i> Kategori Pabrikan</div>
            <div class="mb-2">
                <label class="form-label">Brand Mobil</label>
                <select class="form-select" required>
                    <option value="" disabled selected>-- Pilih Brand Mobil --</option>
                    <option value="toyota">Toyota</option>
                    <option value="mitsubishi">Mitsubishi</option>
                    <option value="honda">Honda</option>
                    <option value="daihatsu">Daihatsu</option>
                    <option value="suzuki">Suzuki</option>
                </select>
            </div>
        </div>

        <div class="section-form-card">
            <div class="form-card-title"><i class="bi bi-card-text"></i> Informasi & Harga</div>
            <div class="mb-3">
                <label class="form-label">Nama Model / Tipe Mobil</label>
                <input type="text" class="form-control" placeholder="Contoh: Avanza, Xpander, Brio" required>
            </div>
            <div class="row g-2">
                <div class="col-6 mb-2">
                    <label class="form-label">Harga Sewa (Per Hari)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted small" style="border-top-left-radius:12px; border-bottom-left-radius:12px;">Rp</span>
                        <input type="number" class="form-control border-start-0" style="border-top-left-radius:0; border-bottom-left-radius:0;" placeholder="200000" required>
                    </div>
                </div>
                <div class="col-6 mb-2">
                    <label class="form-label">Keterangan Tarif</label>
                    <input type="text" class="form-control" placeholder="Contoh: Sesuai Jarak / Lepas Kunci">
                </div>
            </div>
        </div>

        <div class="section-form-card">
            <div class="form-card-title"><i class="bi bi-gear-wide-connected"></i> Spesifikasi Teknis</div>
            <div class="row g-2">
                <div class="col-6 mb-2">
                    <label class="form-label">Nomor Plat (TNKB)</label>
                    <input type="text" class="form-control" placeholder="Contoh: DD 1234 AB" required>
                </div>
                <div class="col-6 mb-2">
                    <label class="form-label">Tahun Pembuatan</label>
                    <input type="number" class="form-control" placeholder="2023" required>
                </div>
                <div class="col-6 mb-2">
                    <label class="form-label">Warna Mobil</label>
                    <input type="text" class="form-control" placeholder="Hitam / Putih / Silver">
                </div>
                <div class="col-6 mb-2">
                    <label class="form-label">Jumlah Kursi (Seat)</label>
                    <input type="number" class="form-control" placeholder="7" required>
                </div>
                <div class="col-6">
                    <label class="form-label">Sistem Transmisi</label>
                    <select class="form-select" required>
                        <option value="automatic">Automatic</option>
                        <option value="manual">Manual</option>
                    </select>
                </div>
                <div class="col-6">
                    <label class="form-label">Bahan Bakar (BBM)</label>
                    <input type="text" class="form-control" placeholder="Bensin / Diesel">
                </div>
            </div>
        </div>

        <div class="section-form-card">
            <div class="form-card-title"><i class="bi bi-sliders"></i> Fitur & Fasilitas Interior</div>
            <div class="mb-1">
                <label class="form-label">Daftar Fitur Mobil (Pisahkan dengan baris baru / Enter)</label>
                <textarea class="form-control" rows="5" placeholder="Contoh:&#10;AC / Climate Control&#10;Jok Kulit Nyaman&#10;Navigasi GPS Layar Sentuh&#10;Konektivitas Bluetooth & Audio"></textarea>
            </div>
        </div>

        <div class="section-form-card">
            <div class="form-card-title"><i class="bi bi-file-earmark-check"></i> Kelengkapan Dokumen Admin</div>
            <div class="mb-3">
                <label class="form-label">Catatan Legalitas Dokumen</label>
                <input type="text" class="form-control" placeholder="Contoh: STNK Aktif, Asuransi All Risk, Pajak Hidup">
            </div>
            <div>
                <label class="form-label">Upload Scan Berkas Gabungan (Opsional)</label>
                <input type="file" class="form-control">
            </div>
        </div>

        <div class="section-form-card">
            <div class="form-card-title"><i class="bi bi-info-circle"></i> Status Operasional Awal</div>
            <div class="mb-1">
                <label class="form-label">Status Unit Saat Masuk Sistem</label>
                <select class="form-select">
                    <option value="tersedia">Tersedia (Ready Beroperasi)</option>
                    <option value="service">Diservice (Dalam Maintenance)</option>
                    <option value="tidak_aktif">Tidak Aktif</option>
                </select>
            </div>
        </div>

        <div class="d-flex gap-3 px-3 mt-4 mb-4">
            <button type="button" id="btnBatal" class="btn-action-danger">
                Batal
            </button>
            <button type="submit" id="btnSimpan" class="btn-action-success">
                Tambahkan Unit
            </button>
        </div>

    </form>

    <div class="app-bottom-nav d-lg-none">
        <a href="{{ route('admin.dashboard') }}" class="nav-item-app text-decoration-none"><i class="bi bi-house-door-fill"></i><span>Beranda</span></a>
        <a href="{{ route('notifikasi.index') }}" class="nav-item-app text-decoration-none"><i class="bi bi-bell-fill"></i><span>Notifikasi</span></a>
        <a href="{{ route('pesanan.index') }}" class="nav-item-app text-decoration-none"><i class="bi bi-calendar-check-fill"></i><span>Pesanan</span></a>
        <a href="{{ route('profil.index') }}" class="nav-item-app text-decoration-none"><i class="bi bi-person-fill"></i><span>Profil</span></a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Aksi Tombol Batal Dialihkan ke Rute Laravel Kelola Indeks
        document.getElementById('btnBatal').addEventListener('click', function() {
            window.location.href = "{{ route('kelola.index') }}";
        });

        // Aksi Submit Form Menggunakan SweetAlert2 Keren
        document.getElementById('formTambahMobil').addEventListener('submit', function(event) {
            event.preventDefault(); // Mencegah reload halaman default

            Swal.fire({
                title: 'Berhasil Didaftarkan!',
                text: 'Unit mobil baru sukses dimasukkan ke sistem data dummy GoRent.',
                icon: 'success',
                confirmButtonColor: '#173A70', 
                confirmButtonText: 'Selesai',
                background: '#FFFFFF',
                customClass: {
                    popup: 'border-radius-20'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('kelola.index') }}";
                }
            });
        });
    </script>
</body>
</html>