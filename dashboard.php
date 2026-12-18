
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

// Menggunakan Database Class
require_once __DIR__ . '/config.php';

$db = new Database();

$nama = htmlspecialchars($_SESSION["nama"] ?? "Warga", ENT_QUOTES, "UTF-8");
$user_id = (int) $_SESSION["user_id"];

// ===================================
// HALAMAN YANG DIIZINKAN
// ===================================

$halaman = [
    'dashboard'     => ['judul' => 'Dashboard', 'file' => null],
    'pengaduan'     => ['judul' => 'Pengaduan Warga', 'file' => 'pengaduan/pengaduan.php'],
    'layanan_surat' => ['judul' => 'Layanan Surat', 'file' => 'surat/layanan_surat.php'],
    'riwayat_surat' => ['judul' => 'Riwayat Pengajuan', 'file' => 'surat/riwayat_surat.php'],
    'profil'        => ['judul' => 'Profil Saya', 'file' => 'profil/profil.php'],
];

$page = $_GET['page'] ?? 'dashboard';

if (!isset($halaman[$page])) {
    $page = 'dashboard';
}

$judul_halaman = $halaman[$page]['judul'];

function aktif(string $page, string $menu): string
{
    return $page === $menu ? 'active' : '';
}

// ===================================
// DATA RINGKASAN DASHBOARD
// ===================================

// Statistik pengaduan warga
$data_pengaduan = $db->sql(
    "SELECT
        COUNT(*) AS total,
        COALESCE(SUM(status = 'Diproses'), 0) AS diproses,
        COALESCE(SUM(status = 'Selesai'), 0) AS selesai
     FROM pengaduan
     WHERE user_id = ?",
    [$user_id]
);

// Statistik pengajuan surat warga
$data_surat = $db->sql(
    "SELECT COUNT(*) AS total
     FROM pengajuan_surat
     WHERE user_id = ?",
    [$user_id]
);

// Data ringkasan
$stat = [
    'pengaduan_total'    => (int) ($data_pengaduan[0]['total'] ?? 0),
    'pengaduan_diproses' => (int) ($data_pengaduan[0]['diproses'] ?? 0),
    'pengaduan_selesai'  => (int) ($data_pengaduan[0]['selesai'] ?? 0),
    'surat_diajukan'     => (int) ($data_surat[0]['total'] ?? 0),
];

// ===================================
// AKTIVITAS TERBARU
// ===================================

$aktivitas = $db->sql(
    "SELECT jenis, judul, tanggal, status
     FROM (
        SELECT
            'Pengaduan Warga' AS jenis,
            judul_pengaduan AS judul,
            tanggal_pengaduan AS tanggal,
            status
        FROM pengaduan
        WHERE user_id = ?

        UNION ALL

        SELECT
            'Pengajuan Surat' AS jenis,
            jenis_surat AS judul,
            tanggal_pengajuan AS tanggal,
            status
        FROM pengajuan_surat
        WHERE user_id = ?
     ) AS semua_aktivitas
     ORDER BY tanggal DESC
     LIMIT 5",
    [$user_id, $user_id]
);

// Format tanggal aktivitas
foreach ($aktivitas as &$data) {
    $data['tanggal'] = date(
        'd M Y',
        strtotime($data['tanggal'])
    );
}
unset($data);

// ===================================
// WARNA STATUS
// ===================================

$warna_status = [
    'Menunggu'  => 'secondary',
    'Diproses'  => 'warning',
    'Selesai'   => 'success',
    'Disetujui' => 'success',
    'Ditolak'   => 'danger',
];
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Desa Peduli | <?= $judul_halaman ?></title>

    <link rel="stylesheet" href="Adminlte/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .brand-image {
            width: 35px;
            height: 35px;
            object-fit: contain;
            margin-right: 8px;
        }

        .welcome-box {
            border: 0;
            border-radius: 12px;
            color: #fff;
            background: linear-gradient(135deg, #1d4ed8 0%, #1e3a8a 100%);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            font-size: 1.4rem;
        }

        .stat-number {
            font-size: 1.75rem;
            font-weight: 700;
            line-height: 1;
        }

        .service-icon {
            font-size: 2rem;
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- NAVBAR -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        <i class="bi bi-list fs-4"></i>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link">
                        Halo, <strong><?= $nama ?></strong>
                    </span>
                </li>
            </ul>
        </div>
    </nav>

    <!-- SIDEBAR -->
    <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="dashboard.php" class="brand-link">
                <img src="logo.png" alt="Logo Desa" class="brand-image">
                <span class="brand-text">
                    <span class="d-block">Desa Peduli</span>
                    <small class="d-block" style="font-size: 10px;">
                        Karangsari, Kembaran
                    </small>
                </span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview" role="menu" data-accordion="false">

                    <li class="nav-header">MENU UTAMA</li>

                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link <?= aktif($page, 'dashboard') ?>">
                            <i class="nav-icon bi bi-house-door"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="dashboard.php?page=pengaduan" class="nav-link <?= aktif($page, 'pengaduan') ?>">
                            <i class="nav-icon bi bi-megaphone"></i>
                            <p>Pengaduan Warga</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="dashboard.php?page=layanan_surat" class="nav-link <?= aktif($page, 'layanan_surat') ?>">
                            <i class="nav-icon bi bi-envelope-paper"></i>
                            <p>Layanan Surat</p>
                        </a>
                    </li>

                    
                        <!-- Menu Riwayat Pengajuan -->
                    <li class="nav-item">
                        <a href="dashboard.php?page=riwayat_surat"
                            class="nav-link <?= aktif($page, 'riwayat_surat') ?>">
                        <i class="nav-icon bi bi-clock-history"></i>
                            <p>Riwayat Pengajuan</p>
                        </a>
                    </li>

                        <!-- MENU AKUN -->
                    <li class="nav-header">AKUN</li>

                    <li class="nav-item">
                        <a href="dashboard.php?page=profil"
                            class="nav-link <?= aktif($page, 'profil') ?>">
                        <i class="nav-icon bi bi-person"></i>
                            <p>Profil Saya</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="logout.php" class="nav-link">
                    <i class="nav-icon bi bi-box-arrow-right"></i>
                        <p>Logout</p>
                        </a>
                    </li>


                </ul>
            </nav>
        </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-0"><?= $judul_halaman ?></h3>
                <p class="text-secondary mb-0">Portal Pelayanan Warga Desa Karangsari</p>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

            <?php if ($halaman[$page]['file'] !== null): ?>

                <?php require_once $halaman[$page]['file']; ?>

            <?php else: ?>

                <!-- SAMBUTAN -->
                <div class="card welcome-box mb-4">
                    <div class="card-body p-4">
                        <h2 class="fw-bold">Selamat Datang, <?= $nama ?>!</h2>
                        <p class="mb-0 opacity-75">
                            Silahkan gunakan menu layanan di halaman ini untuk pengajuan surat
                            dan pengaduan aspirasi masyrakat, pengajuan dan pengaduan akan sampai
                            ke petugas desa Terimakasih.
                        </p>
                    </div>
                </div>

                <!-- RINGKASAN -->
                <h4 class="mb-3">Ringkasan Layanan</h4>

                <div class="row">

                    <div class="col-md-6 col-xl-3 mb-3">
                        <div class="card h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon rounded-circle bg-body-secondary text-body d-flex align-items-center justify-content-center me-3">
                                    <i class="bi bi-megaphone"></i>
                                </div>
                                <div>
                                    <div class="stat-number"><?= $stat['pengaduan_total'] ?></div>
                                    <a href="dashboard.php?page=pengaduan" class="text-secondary text-decoration-none stretched-link">
                                        Total Pengaduan
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3 mb-3">
                        <div class="card h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon rounded-circle bg-body-secondary text-body d-flex align-items-center justify-content-center me-3">
                                    <i class="bi bi-hourglass-split"></i>
                                </div>
                                <div>
                                    <div class="stat-number"><?= $stat['pengaduan_diproses'] ?></div>
                                    <span class="text-secondary">Pengaduan Diproses</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3 mb-3">
                        <div class="card h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon rounded-circle bg-body-secondary text-body d-flex align-items-center justify-content-center me-3">
                                    <i class="bi bi-check-circle"></i>
                                </div>
                                <div>
                                    <div class="stat-number"><?= $stat['pengaduan_selesai'] ?></div>
                                    <span class="text-secondary">Pengaduan Selesai</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3 mb-3">
                        <div class="card h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon rounded-circle bg-body-secondary text-body d-flex align-items-center justify-content-center me-3">
                                    <i class="bi bi-envelope-paper"></i>
                                </div>
                                <div>
                                    <div class="stat-number"><?= $stat['surat_diajukan'] ?></div>
                                    <a href="dashboard.php?page=layanan_surat" class="text-secondary text-decoration-none stretched-link">
                                        Pengajuan Surat
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                

                <!-- AKTIVITAS TERBARU -->
                <h4 class="mb-3 mt-3">Aktivitas Terbaru</h4>

                <div class="card mb-4">

                    <?php if (empty($aktivitas)): ?>

                        <div class="card-body text-center py-5">
                            <i class="bi bi-inbox fs-1 text-secondary"></i>
                            <p class="mt-2 mb-3 text-secondary">
                                Belum ada aktivitas. silahkan gunakan menu layanan 
                            </p>
                            <a href="dashboard.php?page=pengaduan" class="btn btn-primary btn-sm">
                                Buat Pengaduan
                            </a>
                            <a href="dashboard.php?page=layanan_surat" class="btn btn-outline-success btn-sm">
                                Ajukan Surat
                            </a>
                        </div>

                    <?php else: ?>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Jenis</th>
                                        <th>Judul</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($aktivitas as $a): ?>
                                    <?php $warna = $warna_status[$a['status']] ?? 'secondary'; ?>
                                    <tr>
                                        <td><?= htmlspecialchars($a['jenis']) ?></td>
                                        <td><?= htmlspecialchars($a['judul']) ?></td>
                                        <td><?= htmlspecialchars($a['tanggal']) ?></td>
                                        <td>
                                            <span class="badge text-bg-<?= $warna ?>">
                                                <?= htmlspecialchars($a['status']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    <?php endif; ?>

                </div>

            <?php endif; ?>

            </div>
        </div>

    </main>

    

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="Adminlte/js/adminlte.min.js"></script>

</body>
</html>
