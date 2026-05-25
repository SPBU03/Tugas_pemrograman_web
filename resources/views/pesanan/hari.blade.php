<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoRent Admin - Pemesanan Hari Ini</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
        .welcome-text h3 { color: var(--secondary); font-weight: 700; margin: 0; font-size: 22px; }
        .welcome-text p { color: var(--muted); margin: 0; font-size: 13px; }

        .btn-back-nav {
            width: 40px; height: 40px; background: var(--bg);
            color: var(--secondary); border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none; transition: 0.3s;
        }
        .btn-back-nav:hover { background: var(--secondary); color: white; }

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

        /* --- SIDEBAR CUSTOM --- */
        .offcanvas { border-top-right-radius: 25px; border-bottom-right-radius: 25px; width: 280px !important; border: none; }
        .sidebar-brand { padding: 25px 20px; font-size: 24px; font-weight: 800; color: var(--secondary); }
        .menu-link {
            text-decoration: none; display: flex; align-items: center; gap: 14px;
            padding: 15px 18px; border-radius: 18px; margin-bottom: 10px;
            color: #5d6d86; font-weight: 500; transition: .3s;
        }
        .menu-link:hover, .menu-link.active { background: var(--primary-soft); color: var(--secondary); font-weight: 600; }
        .menu-link i { font-size: 20px; }

        /* --- KALENDER AREA --- */
        .calendar-card {
            background: white; border-radius: 35px; padding: 30px; box-shadow: var(--shadow); height: fit-content;
        }
        .calendar-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .month-pill {
            background: var(--secondary); color: white; padding: 6px 25px; border-radius: 50px; font-weight: 600; font-size: 14px; min-width: 160px; text-align: center;
        }
        .calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); text-align: center; gap: 10px; }
        .day-name { font-size: 12px; font-weight: 700; color: var(--muted); padding-bottom: 10px; }
        .day-num { font-size: 14px; font-weight: 500; padding: 10px 0; border-radius: 12px; cursor: pointer; transition: 0.2s; position: relative; }
        .day-num:hover:not(.empty) { background: var(--primary-soft); color: var(--secondary); }
        .day-num.active { background: var(--primary); color: var(--secondary); font-weight: 700; }
        .day-num.has-event::after { content: ''; position: absolute; bottom: 6px; left: 50%; transform: translateX(-50%); width: 5px; height: 5px; background: var(--secondary); border-radius: 50%; }
        .day-num.empty { color: #cbd5e1; cursor: default; }

        /* --- ORDER CARDS --- */
        .order-section-title { font-size: 18px; font-weight: 800; color: var(--secondary); margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .order-card {
            background: white; border-radius: 30px; padding: 25px; box-shadow: var(--shadow); margin-bottom: 20px; border: 1px solid #EAF2F5; display: flex; gap: 20px; transition: 0.3s; position: relative;
        }
        .order-card:hover { transform: translateY(-5px); border-color: var(--primary); }

        .order-details { flex: 1; }
        .order-details table { width: 100%; font-size: 13px; }
        .order-details td { padding: 4px 0; }
        .label-col { width: 150px; color: var(--muted); font-weight: 500; }
        .value-col { color: var(--text); font-weight: 700; }

        .order-visual-box { width: 220px; text-align: center; display: flex; flex-direction: column; justify-content: space-between; align-items: center; }
        .car-preview-img { width: 100%; object-fit: contain; max-height: 110px; filter: drop-shadow(0 8px 12px rgba(0,0,0,0.08)); }
        .price-badge-dark { background: var(--secondary); color: white; padding: 8px 25px; border-radius: 15px; font-weight: 800; font-size: 16px; }

        .btn-view-more { background: none; border: none; color: var(--muted); font-size: 12px; font-weight: 700; text-decoration: underline; padding: 0; margin-top: 15px; cursor: pointer; display: block; }

        .scrollable-orders { max-height: 580px; overflow-y: auto; padding-right: 15px; }
        .scrollable-orders::-webkit-scrollbar { width: 5px; }
        .scrollable-orders::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

        /* --- MODAL DETAIL STYLING --- */
        .modal-content-custom { border-radius: 35px; border: none; overflow: hidden; box-shadow: var(--shadow); }
        .modal-header-custom { background: var(--secondary); color: white; padding: 22px 30px; border: none; }
        .modal-body-custom { padding: 35px; background: #fff; }
        .info-card-pill { background: var(--bg); border-radius: 20px; padding: 18px; margin-bottom: 20px; border-left: 6px solid var(--primary); }
    </style>
</head>
<body>

<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMenu">
    <div class="sidebar-brand">🚗 GoRent Admin</div>
    <div class="offcanvas-body pt-0">
        <div class="text-secondary small mb-3 fw-bold">MENU UTAMA</div>
        
        <a href="{{ route('kelola.index') }}" class="menu-link"><i class="bi bi-car-front-fill"></i> Kelola Mobil</a>
        <a href="{{ route('service.index') }}" class="menu-link"><i class="bi bi-tools"></i> Area Service</a>
        <a href="{{ route('ulasan.index') }}" class="menu-link"><i class="bi bi-chat-left-text-fill"></i> Lihat Ulasan</a>
        <a href="{{ route('laporan.index') }}" class="menu-link"><i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan</a>
        <a href="{{ route('pembaruan.index') }}" class="menu-link"><i class="bi bi-megaphone-fill"></i> Pembaruan Info</a>
        <hr class="text-muted">
        <a href="#" class="menu-link text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</a>
    </div>
</div>

<main class="main-content container-fluid">

    <div class="navbar-custom d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <button class="btn border-0 p-0" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
                <i class="bi bi-list fs-1 text-dark"></i>
            </button>
            <a href="{{ route('admin.dashboard') }}" class="btn-back-nav" title="Kembali ke Beranda"><i class="bi bi-arrow-left"></i></a>
            <div class="welcome-text">
                <h3>Pemesanan Hari Ini</h3>
                <p>Manajemen data & sinkronisasi jadwal harian armada GoRent</p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-4">
            <div class="d-flex align-items-center gap-4 me-3 d-none d-md-flex">
                <a href="{{ route('admin.dashboard') }}" class="top-menu"><i class="bi bi-house-door-fill"></i><small>Beranda</small></a>
                <a href="{{ route('notifikasi.index') }}" class="top-menu"><i class="bi bi-bell-fill"></i><small>Notifikasi</small></a>
                <a href="{{ route('pesanan.index') }}" class="top-menu active"><i class="bi bi-calendar-event-fill"></i><small>Pesanan</small></a>
                <a href="{{ route('profil.index') }}" class="top-menu"><i class="bi bi-person-fill"></i><small>Profil</small></a>
            </div>
            <div class="admin-mini-profile">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=256" class="admin-avatar-nav">
                <div>
                    <h6 class="fw-bold m-0" style="color: var(--secondary); font-size:14px;">Daeng Alif</h6>
                    <small class="text-muted" style="font-size: 11px;">Admin Regional</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 px-2">
        <div class="col-xl-4 col-lg-5">
            <div class="calendar-card">
                <div class="calendar-header">
                    <i class="bi bi-chevron-left fs-5 text-muted cursor-pointer" onclick="changeMonth(-1)"></i>
                    <div class="month-pill" id="calendarMonthYear">November 2025</div>
                    <i class="bi bi-chevron-right fs-5 text-muted cursor-pointer" onclick="changeMonth(1)"></i>
                </div>
                <div class="calendar-grid" id="calendarDaysBox"></div>
                <div class="mt-4 pt-3 border-top d-flex align-items-center gap-2">
                    <div style="width: 8px; height: 8px; background: var(--secondary); border-radius: 50%;"></div>
                    <small class="text-muted" style="font-size: 11px; font-weight: 600;">Titik menandakan ada jadwal sewa</small>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-lg-7">
            <div class="scrollable-orders">
                <div class="order-section-title"><i class="bi bi-clock-history text-primary"></i> Hari Ini</div>

                <div class="order-card">
                    <div class="order-details">
                        <table>
                            <tr><td class="label-col">Nama Pelanggan</td><td class="value-col">: Saparuddin</td></tr>
                            <tr><td class="label-col">ID Booking</td><td class="value-col">: ID.PALU-CUS-25-3006</td></tr>
                            <tr><td class="label-col">Unit Mobil</td><td class="value-col">: Toyota Avanza (2021)</td></tr>
                            <tr><td class="label-col">Lokasi Ambil</td><td class="value-col">: Jl. Tomblotutu No. 078, Palu</td></tr>
                        </table>
                        <button class="btn-view-more" onclick="openDetailModal('avanza')">Selengkapnya</button>
                    </div>
                    <div class="order-visual-box">
                        <img src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341?w=1200" class="car-preview-img" alt="Avanza">
                        <div class="price-badge-dark">Rp 450.000</div>
                    </div>
                </div>

                <div class="order-card">
                    <div class="order-details">
                        <table>
                            <tr><td class="label-col">Nama Pelanggan</td><td class="value-col">: Narsyah Fitri</td></tr>
                            <tr><td class="label-col">ID Booking</td><td class="value-col">: ID.PALU-CUS-25-3004</td></tr>
                            <tr><td class="label-col">Unit Mobil</td><td class="value-col">: Honda Brio Satya (2023)</td></tr>
                            <tr><td class="label-col">Lokasi Ambil</td><td class="value-col">: Jl. Juanda No. 12, Palu</td></tr>
                        </table>
                        <button class="btn-view-more" onclick="openDetailModal('brio')">Selengkapnya</button>
                    </div>
                    <div class="order-visual-box">
                        <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=600" class="car-preview-img" alt="Brio">
                        <div class="price-badge-dark">Rp 350.000</div>
                    </div>
                </div>

                <div class="order-section-title mt-4"><i class="bi bi-archive-fill text-muted"></i> Hari Sebelumnya</div>

                <div class="order-card" style="opacity: 0.75;">
                    <div class="order-details">
                        <table>
                            <tr><td class="label-col">Nama Pelanggan</td><td class="value-col">: Hj Kisar</td></tr>
                            <tr><td class="label-col">ID Booking</td><td class="value-col">: ID.PALU-CUS-25-3001</td></tr>
                            <tr><td class="label-col">Unit Mobil</td><td class="value-col">: Mitsubishi Xpander (2022)</td></tr>
                            <tr><td class="label-col">Lokasi Ambil</td><td class="value-col">: Jl. Inpres Manonda, Palu</td></tr>
                        </table>
                        <button class="btn-view-more" onclick="openDetailModal('xpander')">Selengkapnya</button>
                    </div>
                    <div class="order-visual-box">
                        <img src="https://imgcdn.oto.com/medium/gallery/exterior/28/1635/mitsubishi-xpander-17705.jpg" class="car-preview-img" alt="Xpander">
                        <div class="price-badge-dark">Rp 550.000</div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>

<div class="modal fade" id="modalDetailOrder" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-content-custom">
            <div class="modal-header modal-header-custom">
                <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-text-fill me-2"></i>Rincian Pemesanan Lengkap</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body modal-body-custom">
                <div class="row g-4">
                    <div class="col-md-7">
                        <h6 class="fw-bold mb-3 text-secondary">INFORMASI PELANGGAN</h6>
                        <div class="info-card-pill">
                            <table class="w-100">
                                <tr><td class="label-col" width="140">Nama Lengkap</td><td id="m_nama" class="value-col">: -</td></tr>
                                <tr><td class="label-col">ID Pelanggan</td><td id="m_id" class="value-col">: -</td></tr>
                                <tr><td class="label-col">No. WhatsApp</td><td id="m_wa" class="value-col">: -</td></tr>
                            </table>
                        </div>

                        <h6 class="fw-bold mb-3 text-secondary">DETAIL PENYEWAAN ARMADA</h6>
                        <div class="info-card-pill" style="border-left-color: var(--secondary); background: #f0f4f8;">
                            <table class="w-100">
                                <tr><td class="label-col" width="140">Nama Mobil</td><td id="m_mobil" class="value-col">: -</td></tr>
                                <tr><td class="label-col">Nomor Plat</td><td id="m_plat" class="value-col">: -</td></tr>
                                <tr><td class="label-col">Kapasitas Kursi</td><td id="m_kapasitas" class="value-col">: -</td></tr>
                                <tr><td class="label-col">Lokasi Jemput</td><td id="m_lokasi" class="value-col">: -</td></tr>
                                <tr><td class="label-col">Jam Pengambilan</td><td id="m_ambil" class="value-col">: -</td></tr>
                                <tr><td class="label-col">Jam Pengembalian</td><td id="m_kembali" class="value-col">: -</td></tr>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-5 text-center d-flex flex-column justify-content-center align-items-center">
                        <div class="p-4 rounded-4 bg-light w-100 border h-100 d-flex flex-column justify-content-center align-items-center">
                            <img id="m_img" src="" class="img-fluid mb-4" style="max-height: 110px; object-fit: contain;">
                            <div class="w-100 p-3 rounded-4" style="background: var(--secondary);">
                                <small class="text-white-50 d-block mb-1">TOTAL HARGA SEWA</small>
                                <h3 id="m_harga" class="fw-bold text-white m-0" style="font-size: 24px;">-</h3>
                            </div>
                            <span class="badge bg-success mt-3 px-3 py-2 rounded-pill"><i class="bi bi-check-circle-fill me-1"></i> STATUS: LUNAS</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const dataPemesanan = {
        avanza: {
            nama: ": Saparuddin", id: ": ID.PALU-CUS-25-3006", wa: ": 0822-9182-8812",
            mobil: ": Toyota Avanza (2021)", plat: ": DN 1184 AE", kapasitas: ": 7 Kursi",
            lokasi: ": Jl. Tomblotutu No. 078, Palu", ambil: ": 08.00 WITA", kembali: ": 21.43 WITA",
            harga: "Rp 450.000", img: "https://images.unsplash.com/photo-1549399542-7e3f8b79c341?w=1200"
        },
        brio: {
            nama: ": Narsyah Fitri", id: ": ID.PALU-CUS-25-3004", wa: ": 0853-4122-9901",
            mobil: ": Honda Brio Satya (2023)", plat: ": DN 1902 AB", kapasitas: ": 5 Kursi",
            lokasi: ": Jl. Juanda No. 12, Palu", ambil: ": 09.00 WITA", kembali: ": 18.00 WITA",
            harga: "Rp 350.000", img: "https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=600"
        },
        xpander: {
            nama: ": Hj Kisar", id: ": ID.PALU-CUS-25-3001", wa: ": 0811-456-789",
            mobil: ": Mitsubishi Xpander Ultimate", plat: ": DN 777 KK", kapasitas: ": 7 Kursi",
            lokasi: ": Jl. Inpres Manonda, Palu", ambil: ": 07.30 WITA", kembali: ": 20.00 WITA",
            harga: "Rp 550.000", img: "https://imgcdn.oto.com/medium/gallery/exterior/28/1635/mitsubishi-xpander-17705.jpg"
        }
    };

    function openDetailModal(key) {
        const data = dataPemesanan[key];
        if(!data) return;

        document.getElementById('m_nama').innerText = data.nama;
        document.getElementById('m_id').innerText = data.id;
        document.getElementById('m_wa').innerText = data.wa;
        document.getElementById('m_mobil').innerText = data.mobil;
        document.getElementById('m_plat').innerText = data.plat;
        document.getElementById('m_kapasitas').innerText = data.kapasitas;
        document.getElementById('m_lokasi').innerText = data.lokasi;
        document.getElementById('m_ambil').innerText = data.ambil;
        document.getElementById('m_kembali').innerText = data.kembali;
        document.getElementById('m_harga').innerText = data.harga;
        document.getElementById('m_img').src = data.img;

        const myModal = new bootstrap.Modal(document.getElementById('modalDetailOrder'));
        myModal.show();
    }

    let currentMonthIndex = 10;
    let currentYear = 2025;
    const monthsName = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

    function renderCalendar() {
        const monthYearLabel = document.getElementById("calendarMonthYear");
        const daysBox = document.getElementById("calendarDaysBox");

        monthYearLabel.innerText = `${monthsName[currentMonthIndex]} ${currentYear}`;
        daysBox.innerHTML = '';

        const daysNameHTML = `
            <div class="day-name">Mo</div><div class="day-name">Tu</div><div class="day-name">We</div>
            <div class="day-name">Th</div><div class="day-name">Fr</div><div class="day-name">Sa</div><div class="day-name">Su</div>
        `;
        daysBox.innerHTML = daysNameHTML;

        const firstDayIndex = new Date(currentYear, currentMonthIndex, 1).getDay();
        const totalDays = new Date(currentYear, currentMonthIndex + 1, 0).getDate();

        let emptyCells = firstDayIndex === 0 ? 6 : firstDayIndex - 1;

        for(let i=0; i < emptyCells; i++) {
            daysBox.innerHTML += `<div class="day-num empty"></div>`;
        }

        for(let day=1; day<=totalDays; day++) {
            let activeClass = (day === 16 && currentMonthIndex === 10 && currentYear === 2025) ? 'active' : '';
            let eventClass = (day === 3 || day === 10 || day === 17 || day === 24) && currentMonthIndex === 10 ? 'has-event' : '';

            daysBox.innerHTML += `<div class="day-num ${activeClass} ${eventClass}" onclick="clickDate(${day})">${day}</div>`;
        }
    }

    function changeMonth(direction) {
        currentMonthIndex += direction;
        if(currentMonthIndex < 0) {
            currentMonthIndex = 11;
            currentYear--;
        } else if(currentMonthIndex > 11) {
            currentMonthIndex = 0;
            currentYear++;
        }
        renderCalendar();
    }

    function clickDate(day) {
        document.querySelectorAll('.day-num').forEach(el => el.classList.remove('active'));
        event.target.classList.add('active');

        Swal.fire({
            title: 'Memuat Jadwal...',
            text: `Mencari antrean sewa tanggal ${day} ${monthsName[currentMonthIndex]} ${currentYear}`,
            timer: 700,
            showConfirmButton: false,
            didOpen: () => { Swal.showLoading(); }
        });
    }

    document.addEventListener("DOMContentLoaded", renderCalendar);
</script>

</body>
</html>