<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin - GoRent Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
            overflow-x: hidden;
            padding-bottom: 60px;
        }

        .main-content { padding: 30px; }

        /* NAVBAR & TOP PROFILE */
        .navbar-custom {
            background: white;
            border-radius: 30px;
            padding: 15px 30px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }
        .top-menu { text-decoration: none; color: var(--secondary); text-align: center; transition: .3s; opacity: 0.6; }
        .top-menu.active { opacity: 1; color: #0d6efd; font-weight: 700; }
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

        /* SIDEBAR */
        .offcanvas { border-top-right-radius: 25px; border-bottom-right-radius: 25px; width: 280px !important; }
        .menu-link {
            text-decoration: none; display: flex; align-items: center; gap: 14px;
            padding: 15px 18px; border-radius: 18px; margin-bottom: 10px;
            color: #5d6d86; font-weight: 500; transition: .3s;
        }
        .menu-link:hover, .menu-link.active { background: var(--primary-soft); color: var(--secondary); }

        /* PROFILE MAIN CARD */
        .profile-main-card {
            background: white;
            border-radius: 35px;
            padding: 35px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .profile-header-box {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 2px solid #F1F5F9;
            margin-bottom: 25px;
            position: relative;
        }
        .profile-avatar-big {
            width: 130px; height: 130px; border-radius: 30px;
            object-fit: cover; box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            margin-bottom: 15px;
        }
        .btn-edit-avatar {
            position: absolute; bottom: 105px; left: 53%;
            background: var(--secondary); color: white; border-radius: 50%;
            width: 32px; height: 32px; display: flex; align-items: center;
            justify-content: center; border: 2px solid white; font-size: 14px;
        }

        /* DATA TABLE INFOS */
        .profile-info-table { width: 100%; }
        .profile-info-table td { padding: 12px 10px; font-size: 15px; }
        .td-label { width: 150px; color: var(--muted); font-weight: 500; }
        .td-value { color: var(--text); font-weight: 600; }

        .btn-security-acc {
            background: var(--secondary);
            color: white;
            border-radius: 15px;
            padding: 10px 24px;
            font-size: 13px;
            font-weight: 600;
            border: none;
            transition: 0.2s;
        }
        .btn-security-acc:hover { background: #0d6efd; color: white; }

        /* FOLDER STORAGE SYSTEM */
        .folder-card {
            background: #D9FBFA;
            border: 1px solid #BCEFEF;
            border-radius: 20px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: 0.3s;
            cursor: pointer;
            height: 100%;
        }
        .folder-card:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(84, 224, 222, 0.3); }
        .folder-icon { font-size: 35px; color: #173A70; }
        .folder-title { font-size: 14px; font-weight: 700; color: var(--secondary); margin: 0; }
        .folder-meta { font-size: 11px; color: var(--muted); margin: 0; }

        /* TEAM LIST CARDS */
        .section-title { font-size: 18px; font-weight: 700; color: var(--secondary); margin-bottom: 20px; }

        .team-scroll-container {
            display: flex; flex-direction: column; gap: 15px;
        }
        .team-member-card {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 22px;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: var(--shadow);
            transition: 0.2s;
        }
        .team-member-card:hover { border-color: var(--primary); }

        .team-avatar { width: 55px; height: 55px; border-radius: 15px; object-fit: cover; }
        .team-name { font-size: 15px; font-weight: 700; color: var(--secondary); margin: 0; }
        .team-id-badge { font-size: 11px; color: var(--muted); margin: 0; }
        .team-location { font-size: 12px; color: #4B5563; font-weight: 500; display: inline-flex; align-items: center; gap: 4px; margin-top: 3px;}

        .btn-wa-team {
            width: 40px; height: 40px; background: #25D366; color: white;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            text-decoration: none; font-size: 20px; box-shadow: 0 4px 10px rgba(37, 211, 102, 0.2);
            position: relative; border: none;
        }
        .wa-notif-pin {
            position: absolute; top: -2px; right: -2px; width: 12px; height: 12px;
            background: #FF4D4D; border-radius: 50%; border: 2px solid white;
        }

        /* CUSTOM CHAT FORM POPUP */
        .chat-room-box {
            background: #E5DDD5;
            border-radius: 15px;
            padding: 15px;
            height: 250px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .bubble-chat-left {
            background: white;
            padding: 10px 14px;
            border-radius: 0px 15px 15px 15px;
            max-width: 80%;
            font-size: 13px;
            align-self: flex-start;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }
        .bubble-chat-right {
            background: #DCF8C6;
            padding: 10px 14px;
            border-radius: 15px 0px 15px 15px;
            max-width: 80%;
            font-size: 13px;
            align-self: flex-end;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }
        .modal-content { border-radius: 25px; border: none; box-shadow: var(--shadow); }
        .modal-header { border-bottom: 1px solid #F1F5F9; padding: 20px 25px; }
        .modal-footer { border-top: 1px solid #F1F5F9; padding: 15px 25px; }
    </style>
</head>
<body>

<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMenu">
    <div class="offcanvas-header">
        <div class="sidebar-logo fw-bold fs-4">🚗 GoRent</div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div class="text-secondary small mb-3">MENU ADMIN</div>
        <a href="{{ route('kelola.index') }}" class="menu-link"><i class="bi bi-car-front-fill"></i> Kelola Mobil</a>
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
            <div class="welcome-text">
                <h3 class="m-0 fw-bold" style="color: var(--secondary);">Profil Pengguna</h3>
                <p class="text-muted m-0 small">Manajemen Akun GoRent Admin</p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-4">
            <div class="d-flex align-items-center gap-4 me-2">
                <a href="{{ route('admin.dashboard') }}" class="top-menu"><i class="bi bi-house-door-fill"></i><small>Beranda</small></a>
                <a href="{{ route('notifikasi.index') }}" class="top-menu"><i class="bi bi-bell-fill"></i><small>Notifikasi</small></a>
                <a href="{{ route('pesanan.index') }}" class="top-menu"><i class="bi bi-calendar-check-fill"></i><small>Pesanan</small></a>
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

    <div class="row g-4">

        <div class="col-xl-7 col-lg-6">
            <div class="profile-main-card">

                <div class="profile-header-box">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=256" class="profile-avatar-big" alt="Daeng Alif">
                    <a href="#" class="btn-edit-avatar" title="Ubah Foto"><i class="bi bi-pencil-fill"></i></a>
                    <h4 class="fw-bold m-0" style="color: var(--secondary);">Daeng Alif</h4>
                    <p class="text-muted small m-0 mt-1">ID : GoRent-Alif-001</p>
                </div>

                <div class="table-responsive mb-4">
                    <table class="profile-info-table">
                        <tr><td class="td-label">Nama</td><td class="td-value">: Daeng Alif Saputra</td></tr>
                        <tr><td class="td-label">Email</td><td class="td-value">: alifmkss001@gorent.id</td></tr>
                        <tr><td class="td-label">Nomor Tlp</td><td class="td-value">: 08575771123</td></tr>
                        <tr><td class="td-label">Kota</td><td class="td-value">: Makassar</td></tr>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <i class="bi bi-text-paragraph text-muted fs-4" style="cursor: pointer;"></i>
                    <button class="btn-security-acc" data-bs-toggle="modal" data-bs-target="#securityModal">Keamanan Akun</button>
                </div>
            </div>

            <div class="mb-3"><h5 class="section-title">Folder Saya</h5></div>
            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="folder-card" data-bs-toggle="modal" data-bs-target="#folderIdentitasModal">
                        <i class="bi bi-folder-fill folder-icon"></i>
                        <div>
                            <h6 class="folder-title">Dokumen Identitas</h6>
                            <p class="folder-meta">Di Perbarui: Hari ini</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="folder-card" data-bs-toggle="modal" data-bs-target="#folderKerjaModal">
                        <i class="bi bi-folder-fill folder-icon"></i>
                        <div>
                            <h6 class="folder-title">Dokumen Kerja</h6>
                            <p class="folder-meta">Di Perbarui: 01 Nov</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-5 col-lg-6">
            <div class="profile-main-card h-100">
                <h5 class="section-title"><i class="bi bi-people-fill me-2"></i>Tim Admin</h5>

                <div class="team-scroll-container">

                    <div class="team-member-card">
                        <div class="d-flex align-items-center gap-3">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150" class="team-avatar" alt="Rahman">
                            <div>
                                <h6 class="team-name">Rahman Ledo</h6>
                                <p class="team-id-badge">GoRent-Rahman-002</p>
                                <span class="team-location"><i class="bi bi-geo-alt-fill text-info"></i> Manado</span>
                            </div>
                        </div>
                        <button class="btn-wa-team" data-bs-toggle="modal" data-bs-target="#chatWaModal" onclick="setChatTarget('Rahman Ledo', 'GoRent-Rahman-002')">
                            <i class="bi bi-whatsapp"></i><span class="wa-notif-pin"></span>
                        </button>
                    </div>

                    <div class="team-member-card">
                        <div class="d-flex align-items-center gap-3">
                            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=150" class="team-avatar" alt="Angga">
                            <div>
                                <h6 class="team-name">Angga Kamaru</h6>
                                <p class="team-id-badge">GoRent-Angga-003</p>
                                <span class="team-location"><i class="bi bi-geo-alt-fill text-info"></i> Palu</span>
                            </div>
                        </div>
                        <button class="btn-wa-team" data-bs-toggle="modal" data-bs-target="#chatWaModal" onclick="setChatTarget('Angga Kamaru', 'GoRent-Angga-003')">
                            <i class="bi bi-whatsapp"></i>
                        </button>
                    </div>

                    <div class="team-member-card">
                        <div class="d-flex align-items-center gap-3">
                            <img src="https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?w=150" class="team-avatar" alt="Fachrul">
                            <div>
                                <h6 class="team-name">Fachrul Akbar</h6>
                                <p class="team-id-badge">GoRent-Arul-004</p>
                                <span class="team-location"><i class="bi bi-geo-alt-fill text-info"></i> Kendari</span>
                            </div>
                        </div>
                        <button class="btn-wa-team" data-bs-toggle="modal" data-bs-target="#chatWaModal" onclick="setChatTarget('Fachrul Akbar', 'GoRent-Arul-004')">
                            <i class="bi bi-whatsapp"></i>
                        </button>
                    </div>

                    <div class="team-member-card">
                        <div class="d-flex align-items-center gap-3">
                            <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=150" class="team-avatar" alt="Doni">
                            <div>
                                <h6 class="team-name">Doni Saputra</h6>
                                <p class="team-id-badge">GoRent-Doni-005</p>
                                <span class="team-location"><i class="bi bi-geo-alt-fill text-info"></i> Gorontalo</span>
                            </div>
                        </div>
                        <button class="btn-wa-team" data-bs-toggle="modal" data-bs-target="#chatWaModal" onclick="setChatTarget('Doni Saputra', 'GoRent-Doni-005')">
                            <i class="bi bi-whatsapp"></i><span class="wa-notif-pin"></span>
                        </button>
                    </div>

                </div>

            </div>
        </div>

    </div>
</main>

<div class="modal fade" id="securityModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" style="color: var(--secondary);"><i class="bi bi-shield-lock-fill me-2 text-warning"></i>Keamanan Akun Admin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form onsubmit="event.preventDefault(); alert('Kata sandi dummy berhasil diperbarui!');">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Kata Sandi Saat Ini</label>
                        <input type="password" class="form-control" value="dummypassword123" style="border-radius:12px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Kata Sandi Baru</label>
                        <input type="password" class="form-control" placeholder="Masukkan sandi baru" style="border-radius:12px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" class="form-control" placeholder="Ulangi sandi baru" style="border-radius:12px;">
                    </div>
                    <div class="p-3 bg-light rounded-4 mb-2">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" checked>
                            <label class="form-check-input-label small fw-bold text-dark" for="flexSwitchCheckChecked">Autentikasi Dua Faktor (2FA)</label>
                        </div>
                        <small class="text-muted d-block mt-1" style="font-size:11px;">Mengamankan akun dengan mengirim kode verifikasi tambahan ke nomor HP.</small>
                    </div>
                    <button type="submit" class="btn-security-acc w-100 mt-3 py-2" style="border-radius:12px;">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="folderIdentitasModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" style="color: var(--secondary);"><i class="bi bi-folder-fill me-2 text-info"></i>Isi Folder: Dokumen Identitas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small">Berikut file arsip dummy identitas legalitas admin yang terverifikasi dalam sistem:</p>
                <div class="table-responsive">
                    <table class="table table-hover align-middle" style="font-size: 14px;">
                        <thead class="table-light">
                            <tr>
                                <th>Nama File</th>
                                <th>Tipe</th>
                                <th>Ukuran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><i class="bi bi-file-earmark-pdf-fill text-danger me-2"></i>KTP_Daeng_Alif.pdf</td>
                                <td class="text-muted">PDF Document</td>
                                <td>1.2 MB</td>
                                <td><button class="btn btn-sm btn-outline-primary" style="border-radius:8px;"><i class="bi bi-eye"></i></button></td>
                            </tr>
                            <tr>
                                <td><i class="bi bi-file-earmark-image-fill text-primary me-2"></i>Foto_Background_Merah.png</td>
                                <td class="text-muted">PNG Image</td>
                                <td>3.4 MB</td>
                                <td><button class="btn btn-sm btn-outline-primary" style="border-radius:8px;"><i class="bi bi-eye"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="folderKerjaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" style="color: var(--secondary);"><i class="bi bi-folder-fill me-2 text-info"></i>Isi Folder: Dokumen Kerja</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small">Berkas dummy riwayat kontrak, SK penugasan, dan surat izin operasional server GoRent:</p>
                <div class="table-responsive">
                    <table class="table table-hover align-middle" style="font-size: 14px;">
                        <thead class="table-light">
                            <tr>
                                <th>Nama File</th>
                                <th>Tipe</th>
                                <th>Ukuran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><i class="bi bi-file-earmark-word-fill text-primary me-2"></i>Surat_Kontrak_Kerja_2026.docx</td>
                                <td class="text-muted">Word Document</td>
                                <td>450 KB</td>
                                <td><button class="btn btn-sm btn-outline-primary" style="border-radius:8px;"><i class="bi bi-eye"></i></button></td>
                            </tr>
                            <tr>
                                <td><i class="bi bi-file-earmark-pdf-fill text-danger me-2"></i>SK_Admin_Regional_Sulawesi.pdf</td>
                                <td class="text-muted">PDF Document</td>
                                <td>2.1 MB</td>
                                <td><button class="btn btn-sm btn-outline-primary" style="border-radius:8px;"><i class="bi bi-eye"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="chatWaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white py-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-whatsapp fs-4"></i>
                    <div>
                        <h6 class="modal-title fw-bold m-0 text-white" id="chatTargetName">Nama Admin</h6>
                        <small style="color: #d1fae5; font-size: 11px;" id="chatTargetId">ID Admin</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="chat-room-box mb-3">
                    <div class="bubble-chat-left">
                        Halo Daeng Alif, ada tugas laporan rental mobil yang perlu dikonfirmasi hari ini?
                    </div>
                    <div class="bubble-chat-right">
                        Halo, iya nanti saya cek di halaman kelola pesanan ya.
                    </div>
                </div>

                <form onsubmit="event.preventDefault(); alert('Pesan dummy WhatsApp berhasil dikirim!'); document.getElementById('chatInputDummy').value='';">
                    <div class="input-group">
                        <input type="text" id="chatInputDummy" class="form-control" placeholder="Ketik pesan internal..." style="border-radius: 12px 0 0 12px;" required>
                        <button class="btn btn-success" type="submit" style="border-radius: 0 12px 12px 0;">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Fungsi sederhana untuk mengganti data teks target chat WhatsApp pop-up secara dinamis
    function setChatTarget(name, id) {
        document.getElementById('chatTargetName').innerText = name;
        document.getElementById('chatTargetId').innerText = "ID: " + id;
    }
</script>
</body>
</html>
