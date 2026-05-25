<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoRent Admin - Kelola Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #54E0DE;
            --secondary: #173A70;
            --bg: #EEF4F7;
            --white: #FFFFFF;
            --text: #1C2B4A;
            --muted: #7C8BA1;
            --shadow: 0 8px 20px rgba(0,0,0,.05);
        }
        body { background: var(--bg); font-family: 'Poppins', sans-serif; }
        .main-content { padding: 30px; }
        .navbar-custom { background: white; border-radius: 30px; padding: 15px 30px; box-shadow: var(--shadow); margin-bottom: 30px; }
        .card-custom { background: white; border-radius: 25px; border: none; box-shadow: var(--shadow); padding: 25px; }
        .top-menu { text-decoration: none; color: var(--secondary); text-align: center; opacity: 0.6; transition: .3s; }
        .top-menu.active { opacity: 1; color: #0d6efd; font-weight: 700; }
        .top-menu small { display: block; font-size: 12px; }
    </style>
</head>
<body>

<main class="main-content container-fluid">
    <div class="navbar-custom d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary border-0 btn-sm rounded-circle">
                <i class="bi bi-arrow-left fs-4"></i>
            </a>
            <div>
                <h3 class="m-0 fw-bold" style="color: var(--secondary);">Kelola Mobil</h3>
                <p class="text-muted m-0 small">Manajemen Armada Kendaraan GoRent</p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-4">
            <div class="d-flex align-items-center gap-4 me-2">
                <a href="{{ route('admin.dashboard') }}" class="top-menu"><i class="bi bi-house-door-fill"></i><small>Beranda</small></a>
                <a href="{{ route('notifikasi.index') }}" class="top-menu"><i class="bi bi-bell-fill"></i><small>Notifikasi</small></a>
                <a href="{{ route('pesanan.index') }}" class="top-menu"><i class="bi bi-calendar-check-fill"></i><small>Pesanan</small></a>
                <a href="{{ route('profil.index') }}" class="top-menu"><i class="bi bi-person-fill"></i><small>Profil</small></a>
            </div>
        </div>
    </div>

    <div class="card-custom">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold m-0" style="color: var(--secondary);">Daftar Armada Kendaraan</h5>
            <a href="{{ route('kelola.tambah') }}" class="btn btn-primary rounded-pill px-4" style="background-color: var(--secondary); border: none;">
                <i class="bi bi-plus-lg me-2"></i> Tambah Mobil Baru
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Mobil</th>
                        <th>Tipe</th>
                        <th>Plat Nomor</th>
                        <th>Harga / Hari</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td class="fw-bold">Toyota Avanza Veloz</td>
                        <td>MPV</td>
                        <td><span class="badge bg-secondary">B 1234 GAP</span></td>
                        <td>Rp 350.000</td>
                        <td><span class="badge bg-success-subtle text-success rounded-pill px-3">Tersedia</span></td>
                        <td>
                            <a href="{{ route('kelola.mobil') }}" class="btn btn-sm btn-light rounded-pill px-3 me-1"><i class="bi bi-eye"></i> Detail</a>
                            <a href="{{ route('kelola.sewa') }}" class="btn btn-sm btn-info text-white rounded-pill px-3"><i class="bi bi-clock-history"></i> Riwayat</a>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td class="fw-bold">Honda Civic RS</td>
                        <td>Sedan</td>
                        <td><span class="badge bg-secondary">D 9999 RNT</span></td>
                        <td>Rp 750.000</td>
                        <td><span class="badge bg-warning-subtle text-warning rounded-pill px-3">Sedang Disewa</span></td>
                        <td>
                            <a href="{{ route('kelola.mobil') }}" class="btn btn-sm btn-light rounded-pill px-3 me-1"><i class="bi bi-eye"></i> Detail</a>
                            <a href="{{ route('kelola.sewa') }}" class="btn btn-sm btn-info text-white rounded-pill px-3"><i class="bi bi-clock-history"></i> Riwayat</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>