<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Ulasan - GoRent</title>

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

        /* --- ACTION HEADER & NAV TABS --- */
        .header-ulasan-bg {
            background: linear-gradient(180deg, #54E0DE 0%, #EEF4F7 100%);
            padding-top: 10px;
            border-radius: 20px;
        }
        .header-action {
            display: flex;
            align-items: center;
            padding: 10px 20px;
        }
        .btn-circle-back {
            background: var(--secondary); color: white;
            width: 40px; height: 40px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none; box-shadow: 0 4px 10px rgba(23, 58, 112, 0.2);
            z-index: 2;
        }
        .page-title-text {
            font-size: 20px;
            font-weight: 700;
            color: var(--secondary);
            margin: 0;
            flex-grow: 1;
            text-align: center;
            transform: translateX(-20px);
        }

        /* Nav Tabs Style */
        .nav-tabs-custom {
            display: flex;
            border-bottom: 2px solid #E2E8F0;
            background: transparent;
            margin-top: 15px;
        }
        .tab-item {
            flex: 1;
            text-align: center;
            padding: 12px 0;
            font-size: 14px;
            font-weight: 600;
            color: var(--muted);
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: 0.2s;
        }
        .tab-item.active {
            color: #173A70;
            border-bottom-color: #173A70;
        }

        /* --- FILTERS SCROLL --- */
        .filter-container {
            display: flex;
            gap: 10px;
            padding: 15px 20px;
            overflow-x: auto;
        }
        .filter-container::-webkit-scrollbar { display: none; }

        .btn-filter-pill {
            background: white;
            border: 2px solid #E2E8F0;
            padding: 6px 14px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 6px;
            transition: 0.2s;
        }
        .btn-filter-pill select {
            border: none;
            background: transparent;
            outline: none;
            color: inherit;
            font-weight: inherit;
            font-size: inherit;
            cursor: pointer;
            padding: 0;
        }
        .btn-filter-pill.active {
            border-color: #2CD1CE;
            color: #173A70;
        }

        /* --- REVIEW CARD --- */
        .review-card {
            background: white;
            padding: 20px;
            margin-bottom: 12px;
            border-radius: 16px;
            border: 1px solid #E2E8F0;
            transition: all 0.3s ease;
        }
        .user-avatar { width: 45px; height: 45px; border-radius: 50%; object-fit: cover; }
        .user-info h6 { font-size: 14px; font-weight: 700; color: #1C2B4A; margin: 0; }
        .user-info span { font-size: 11px; color: var(--muted); }
        .review-date { font-size: 11px; color: var(--muted); }

        .car-variation-box {
            background: #F8FAFC;
            padding: 10px 15px;
            border-radius: 10px;
            font-size: 13px;
            margin: 12px 0;
        }
        .review-text { font-size: 13px; line-height: 1.6; color: var(--text); margin-bottom: 15px; }

        .review-images-grid { display: flex; gap: 10px; margin-bottom: 15px; }
        .review-img { width: 200px; border-radius: 12px; object-fit: cover; aspect-ratio: 4/3; }

        .btn-hapus-ulasan {
            background: #173A70; color: white; border: none;
            padding: 8px 24px; border-radius: 10px;
            font-size: 13px; font-weight: 600; float: right; transition: 0.2s;
        }
        .btn-hapus-ulasan:hover { background: #112B54; }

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
                <h4>Ulasan</h4>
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
            <a href="{{ route('ulasan.index') }}" class="menu-link active"><i class="bi bi-chat-left-text-fill"></i> Lihat Ulasan</a>
            <a href="{{ route('laporan.index') }}" class="menu-link"><i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan</a>
            <a href="{{ route('pembaruan.index') }}" class="menu-link"><i class="bi bi-megaphone-fill"></i> Pembaruan Info</a>
            <hr>
            <a href="#" class="menu-link text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</a>
        </div>
    </div>

    <div class="header-ulasan-bg">
        <div class="header-action">
            <a href="{{ route('admin.dashboard') }}" class="btn-circle-back">
                <i class="bi bi-arrow-left fs-5"></i>
            </a>
            <h5 class="page-title-text">Daftar Ulasan</h5>
        </div>

        <div class="nav-tabs-custom">
            <div class="tab-item active" id="tabMobil" onclick="gantiTab('mobil')">Penilaian Mobil</div>
            <div class="tab-item" id="tabSopir" onclick="gantiTab('sopir')">Penilaian Dengan Sopir</div>
        </div>
    </div>

    <div class="filter-container">
        <button class="btn-filter-pill active" id="filterSemua" onclick="resetFilter()">Semua</button>

        <div class="btn-filter-pill" id="filterBintangContainer">
            <span>Bintang ⭐</span>
            <select id="filterBintang" onchange="filterData()">
                <option value="semua">Semua</option>
                <option value="5">5 Bintang</option>
                <option value="4">4 Bintang</option>
            </select>
        </div>

        <div class="btn-filter-pill" id="filterVariasiContainer">
            <span id="labelVariasi">Variasi 🚗</span>
            <select id="filterVariasi" onchange="filterData()">
            </select>
        </div>
    </div>

    <div id="ulasanContainer" class="px-1"></div>

    <div class="app-bottom-nav d-lg-none">
        <a href="{{ route('admin.dashboard') }}" class="nav-item-app text-decoration-none"><i class="bi bi-house-door-fill"></i><span>Beranda</span></a>
        <a href="{{ route('notifikasi.index') }}" class="nav-item-app text-decoration-none"><i class="bi bi-bell-fill"></i><span>Notifikasi</span></a>
        <a href="{{ route('pesanan.index') }}" class="nav-item-app text-decoration-none"><i class="bi bi-calendar-check-fill"></i><span>Pesanan</span></a>
        <a href="{{ route('profil.index') }}" class="nav-item-app text-decoration-none"><i class="bi bi-person-fill"></i><span>Profil</span></a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // DATA DUMMY COMBINED (MOBIL & SOPIR)
        const databaseUlasan = [
            {
                id: "ulasan-1",
                kategori: "mobil",
                nama: "NARSYAH FITRI",
                uid: "ID.PALU-CUS-25-3004",
                tanggal: "21 Nov 2025",
                variasi: "Toyota Veloz",
                durasi: "5 Hari",
                bintang: 5,
                teks: "Mobilnya bersih banget dan wangi, mesinnya juga halus. Saya pakai untuk perjalanan ke luar kota dan nggak ada masalah sama sekali. Adminnya fast respon, proses ambil and pengembalian juga gampang. Mantap, bakal sewa lagi kalau butuh!",
                gambar: [
                    "https://images.unsplash.com/photo-1617469767053-d3b523a0b982?auto=format&fit=crop&q=80&w=400",
                    "https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&q=80&w=400"
                ]
            },
            {
                id: "ulasan-2",
                kategori: "mobil",
                nama: "Saparuddin",
                uid: "ID.PALU-CUS-25-3006",
                tanggal: "21 Nov 2025",
                variasi: "Honda Civic Sedan",
                durasi: "3 Hari",
                bintang: 4,
                teks: "Pelayanan mantap, unit Civic-nya sangat terawat dan tarikannya responsif. Sangat direkomendasikan untuk area kota Palu!",
                gambar: []
            },
            {
                id: "ulasan-3",
                kategori: "sopir",
                nama: "Budi Santoso",
                uid: "ID.PALU-CUS-25-4112",
                tanggal: "18 Nov 2025",
                variasi: "Pak Slamet",
                durasi: "2 Hari",
                bintang: 5,
                teks: "Pak Slamet sangat ramah, hapal rute jalan tikus di Palu jadi terhindar macet parah. Mengemudinya juga tenang dan tidak ugal-ugalan.",
                gambar: []
            },
            {
                id: "ulasan-4",
                kategori: "sopir",
                nama: "Andi Wijaya",
                uid: "ID.PALU-CUS-25-4009",
                tanggal: "15 Nov 2025",
                variasi: "Pak Andi",
                durasi: "4 Hari",
                bintang: 4,
                teks: "Sopir datang tepat waktu sebelum jam sewa dimulai. Komunikasi asyik dan sangat profesional membantu angkat barang bawaan.",
                gambar: []
            }
        ];

        let tipeKategoriAktif = 'mobil';

        function updateDropdownVariasi() {
            const selectVariasi = document.getElementById('filterVariasi');
            const labelVariasi = document.getElementById('labelVariasi');

            selectVariasi.innerHTML = '';

            if (tipeKategoriAktif === 'mobil') {
                labelVariasi.innerHTML = 'Variasi 🚗';
                selectVariasi.innerHTML = `
                    <option value="semua">Semua Mobil</option>
                    <option value="Veloz">Toyota Veloz</option>
                    <option value="Civic">Honda Civic</option>
                `;
            } else {
                labelVariasi.innerHTML = 'Sopir 🤵';
                selectVariasi.innerHTML = `
                    <option value="semua">Semua Sopir</option>
                    <option value="Slamet">Pak Slamet</option>
                    <option value="Andi">Pak Andi</option>
                `;
            }
        }

        function gantiTab(kategori) {
            tipeKategoriAktif = kategori;
            document.getElementById('tabMobil').classList.toggle('active', kategori === 'mobil');
            document.getElementById('tabSopir').classList.toggle('active', kategori === 'sopir');

            updateDropdownVariasi();
            resetFilter();
        }

        function renderUlasan(data) {
            const container = document.getElementById('ulasanContainer');
            container.innerHTML = "";

            if (data.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-chat-left-x fs-1"></i>
                        <p class="mt-2">Tidak ada ulasan yang cocok dengan filter.</p>
                    </div>`;
                return;
            }

            data.forEach(item => {
                let starIcons = '';
                for(let i=0; i<5; i++) {
                    starIcons += `<i class="bi bi-star-fill me-1" style="color: ${i < item.bintang ? '#FFC107' : '#E2E8F0'}"></i>`;
                }

                let imageHtml = '';
                if(item.gambar && item.gambar.length > 0) {
                    imageHtml += `<div class="review-images-grid">`;
                    item.gambar.forEach(img => {
                        imageHtml += `<img src="${img}" class="review-img" alt="Bukti">`;
                    });
                    imageHtml += `</div>`;
                }

                let labelVariasiCard = item.kategori === 'mobil' ? 'Variasi Mobil' : 'Nama Sopir';

                container.innerHTML += `
                    <div class="review-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="d-flex gap-3">
                                <img src="https://www.w3schools.com/howto/img_avatar.png" class="user-avatar" alt="Avatar">
                                <div class="user-info">
                                    <h6>${item.nama}</h6>
                                    <span>${item.uid}</span>
                                </div>
                            </div>
                            <span class="review-date">${item.tanggal}</span>
                        </div>
                        <div class="car-variation-box">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="mb-1">${labelVariasiCard} : <strong style="color: var(--secondary);">${item.variasi}</strong></div>
                                    <div>Durasi : <strong style="color: var(--secondary);">${item.durasi}</strong></div>
                                </div>
                                <div class="d-flex">${starIcons}</div>
                            </div>
                        </div>
                        <p class="review-text">${item.teks}</p>
                        ${imageHtml}
                        <div class="overflow-hidden">
                            <button type="button" class="btn-hapus-ulasan" onclick="hapusUlasanData('${item.id}', '${item.nama}')">Hapus Ulasan</button>
                        </div>
                    </div>`;
            });
        }

        function filterData() {
            const bintangTerpilih = document.getElementById('filterBintang').value;
            const variasiTerpilih = document.getElementById('filterVariasi').value;

            document.getElementById('filterSemua').classList.remove('active');
            document.getElementById('filterBintangContainer').classList.toggle('active', bintangTerpilih !== 'semua');
            document.getElementById('filterVariasiContainer').classList.toggle('active', variasiTerpilih !== 'semua');

            let hasilFilter = databaseUlasan.filter(item => item.kategori === tipeKategoriAktif);

            if (bintangTerpilih !== 'semua') {
                hasilFilter = hasilFilter.filter(item => item.bintang == bintangTerpilih);
            }

            if (variasiTerpilih !== 'semua') {
                hasilFilter = hasilFilter.filter(item => item.variasi.toLowerCase().includes(variasiTerpilih.toLowerCase()));
            }

            renderUlasan(hasilFilter);
        }

        function resetFilter() {
            document.getElementById('filterBintang').value = 'semua';
            document.getElementById('filterVariasi').value = 'semua';

            document.getElementById('filterSemua').classList.add('active');
            document.getElementById('filterBintangContainer').classList.remove('active');
            document.getElementById('filterVariasiContainer').classList.remove('active');

            let dataAwal = databaseUlasan.filter(item => item.kategori === tipeKategoriAktif);
            renderUlasan(dataAwal);
        }

        function hapusUlasanData(idCard, namaUser) {
            if (confirm(`Apakah Anda yakin ingin menghapus ulasan dari ${namaUser}?`)) {
                const index = databaseUlasan.findIndex(item => item.id === idCard);
                if (index !== -1) {
                    databaseUlasan.splice(index, 1);
                    alert(`Ulasan ${namaUser} berhasil dihapus.`);
                    filterData();
                }
            }
        }

        window.onload = function() {
            updateDropdownVariasi();
            resetFilter();
        };
    </script>
</body>
</html>