
<?php
session_start();

// Proteksi halaman admin
if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../index.php");
    exit;
}

// Menggunakan Database Class
require_once __DIR__ . "/../config.php";

$db = new Database();

$nama = htmlspecialchars($_SESSION["nama"] ?? "Admin", ENT_QUOTES, "UTF-8");

// Menentukan halaman yang dibuka
$page = $_GET["page"] ?? "dashboard";

$halaman_diizinkan = ["dashboard", "pengaduan", "surat", "warga"];

if (!in_array($page, $halaman_diizinkan, true)) {
    $page = "dashboard";
}

// Menghitung total pengaduan
$q_pengaduan = $db->sql(
    "SELECT COUNT(*) AS total FROM pengaduan"
);
$total_pengaduan = $q_pengaduan[0]["total"] ?? 0;

// Menghitung total pengajuan surat
$q_surat = $db->sql(
    "SELECT COUNT(*) AS total FROM pengajuan_surat"
);
$total_surat = $q_surat[0]["total"] ?? 0;

// Menghitung pengaduan menunggu
$q_menunggu = $db->sql(
    "SELECT COUNT(*) AS total
     FROM pengaduan
     WHERE status = ?",
    ["Menunggu"]
);
$total_menunggu = $q_menunggu[0]["total"] ?? 0;


// Mengambil 5 aktivitas pelayanan terbaru
$aktivitas = $db->sql("
    SELECT
        'Pengaduan' AS jenis,
        judul_pengaduan AS aktivitas,
        tanggal_pengaduan AS tanggal,
        status
    FROM pengaduan

    UNION ALL

    SELECT
        'Pengajuan Surat' AS jenis,
        CONCAT('Pengajuan Surat ', jenis_surat) AS aktivitas,
        tanggal_pengajuan AS tanggal,
        status
    FROM pengajuan_surat

    ORDER BY tanggal DESC
    LIMIT 5
");


// Menghitung surat menunggu
$q_surat_menunggu = $db->sql(
    "SELECT COUNT(*) AS total
     FROM pengajuan_surat
     WHERE status = ?",
    ["Menunggu"]
);
$total_surat_menunggu = $q_surat_menunggu[0]["total"] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Admin - Desa Peduli</title>

    <link rel="stylesheet" href="../Adminlte/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- NAVBAR -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link">
                        <i class="bi bi-person-circle"></i>
                        <?= $nama ?>
                    </span>
                </li>
            </ul>

        </div>
    </nav>

    <!-- SIDEBAR -->
    <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="dashboard.php" class="brand-link">
                <span class="brand-text fw-light">Desa Peduli Admin</span>
            </a>
        </div>

        <div class="sidebar-wrapper">

            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" role="menu">

                    <li class="nav-item">
                        <a href="dashboard.php"
                           class="nav-link <?= $page === 'dashboard' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard Admin</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="dashboard.php?page=pengaduan"
                           class="nav-link <?= $page === 'pengaduan' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-chat-left-text"></i>
                            <p>Data Pengaduan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="dashboard.php?page=surat"
                           class="nav-link <?= $page === 'surat' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-envelope-paper"></i>
                            <p>Pengajuan Surat</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="dashboard.php?page=warga"
                           class="nav-link <?= $page === 'warga' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Data Warga</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link">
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

        <?php if ($page === "dashboard") : ?>

            <!-- HEADER DASHBOARD -->
            <div class="app-content-header">
                <div class="container-fluid">
                    <h3>Dashboard Admin</h3>
                    <p>
                        Selamat datang, <?= $nama ?>.
                        Berikut beberapa ringkasan data dari warga desa karangsari
                    </p>
                </div>
            </div>

            <!-- ISI DASHBOARD -->
            <div class="app-content">
                <div class="container-fluid">

                    <div class="row">

                        <div class="col-lg-3 col-6">
                            <div class="small-box text-bg-primary">
                                <div class="inner">
                                    <h3><?= $total_pengaduan ?></h3>
                                    <p>Total Pengaduan</p>
                                </div>
                                <div class="small-box-icon">
                                    <i class="bi bi-chat-left-text"></i>
                                </div>
                                <a href="dashboard.php?page=pengaduan" class="small-box-footer">
                                    Lihat Detail <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-6">
                            <div class="small-box text-bg-warning">
                                <div class="inner">
                                    <h3><?= $total_menunggu ?></h3>
                                    <p>Pengaduan Menunggu</p>
                                </div>
                                <div class="small-box-icon">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                                <a href="dashboard.php?page=pengaduan" class="small-box-footer">
                                    Lihat Detail <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-6">
                            <div class="small-box text-bg-success">
                                <div class="inner">
                                    <h3><?= $total_surat ?></h3>
                                    <p>Total Pengajuan Surat</p>
                                </div>
                                <div class="small-box-icon">
                                    <i class="bi bi-envelope-paper"></i>
                                </div>
                                <a href="dashboard.php?page=surat" class="small-box-footer">
                                    Lihat Detail <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-6">
                            <div class="small-box text-bg-danger">
                                <div class="inner">
                                    <h3><?= $total_surat_menunggu ?></h3>
                                    <p>Surat Menunggu</p>
                                </div>
                                <div class="small-box-icon">
                                    <i class="bi bi-file-earmark-text"></i>
                                </div>
                                <a href="dashboard.php?page=surat" class="small-box-footer">
                                    Lihat Detail <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                    </div>

                    
            <!-- AKTIVITAS PELAYANAN TERBARU -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-clock-history me-2"></i>
                             Aktivitas Pelayanan Terbaru
                            </h3>
                        </div>

                        <div class="card-body p-0">

                        <?php if (count($aktivitas) > 0) : ?>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">

                                <thead>
                            <tr>
                            <th style="width: 50px;">No</th>
                            <th>Aktivitas</th>
                            <th>Jenis Layanan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($aktivitas as $i => $item) : ?>

                            <?php
                            $jenis = $item["jenis"];

                            $status = $item["status"];

                            $warna_status = [
                                "Menunggu" => "warning",
                                "Diproses" => "info",
                                "Disetujui" => "success",
                                "Ditolak" => "danger",
                                "Selesai" => "success"
                            ];

                            $warna = $warna_status[$status] ?? "secondary";

                            $link = ($jenis === "Pengaduan")
                                ? "dashboard.php?page=pengaduan"
                                : "dashboard.php?page=surat";
                            ?>

                            <tr>
                                <td><?= $i + 1 ?></td>

                                <td>
                                    <strong>
                                        <?= htmlspecialchars($item["aktivitas"]) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?php if ($jenis === "Pengaduan") : ?>
                                        <i class="bi bi-chat-left-text me-1"></i>
                                        Pengaduan
                                    <?php else : ?>
                                        <i class="bi bi-envelope-paper me-1"></i>
                                        Pengajuan Surat
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= date(
                                        "d-m-Y H:i",
                                        strtotime($item["tanggal"])
                                    ) ?>
                                </td>

                                <td>
                                    <span class="badge text-bg-<?= $warna ?>">
                                        <?= htmlspecialchars($status) ?>
                                    </span>
                                </td>

                                <td>
                                    <a href="<?= $link ?>"
                                       class="btn btn-sm btn-outline-primary">
                                        Lihat
                                    </a>
                                </td>
                            </tr>

                                <?php endforeach; ?>

                            </tbody>
                        </table>
                    </div>

                    <?php else : ?>

                            <div class="text-center p-4">
                                <i class="bi bi-inbox fs-1 text-secondary"></i>
                                <p class="text-secondary mb-0 mt-2">
                                 Belum ada aktivitas pelayanan warga.
                            </p>
                        </div>

                    <?php endif; ?>

                        </div>
                    </div>


                </div>
            </div>

        <?php elseif ($page === "pengaduan") : ?>

            <!-- HALAMAN DATA PENGADUAN -->
            <div class="app-content-header">
                <div class="container-fluid">
                    <h3>Data Pengaduan Warga</h3>
                    <p>Kelola laporan pengaduan yang dikirim oleh warga.</p>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">

                    <?php
                    $file_pengaduan = __DIR__ . "/pengaduan.php";

                    if (file_exists($file_pengaduan)) {
                        require $file_pengaduan;
                    } else {
                        echo '<div class="alert alert-warning">
                            File pengaduan.php belum tersedia di folder admin.
                        </div>';
                    }
                    ?>

                </div>
            </div>

        <?php elseif ($page === "surat") : ?>

            <!-- HALAMAN DATA PENGAJUAN SURAT -->
            <div class="app-content-header">
                <div class="container-fluid">
                    <h3>Data Pengajuan Surat Warga</h3>
                    <p>Kelola pengajuan surat yang dikirim oleh warga.</p>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">

                    <?php
                    $file_surat = __DIR__ . "/surat.php";

                    if (file_exists($file_surat)) {
                        require $file_surat;
                    } else {
                        echo '<div class="alert alert-warning">
                            File surat.php belum tersedia di folder admin.
                        </div>';
                    }
                    ?>

                </div>
            </div>

        <?php elseif ($page === "warga") : ?>

            <!-- HALAMAN DATA WARGA -->
            <div class="app-content-header">
                <div class="container-fluid">
                    <h3>Data Warga</h3>
                    <p>Kelola akun warga Desa Peduli.</p>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">

                    <?php
                    $file_warga = __DIR__ . "/data warga/warga.php";

                    if (file_exists($file_warga)) {
                        require $file_warga;
                    } else {
                        echo '<div class="alert alert-warning">
                            File warga.php belum tersedia di folder data warga.
                        </div>';
                    }
                    ?>

                </div>
            </div>

        <?php endif; ?>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../Adminlte/js/adminlte.min.js"></script>

</body>
</html>
