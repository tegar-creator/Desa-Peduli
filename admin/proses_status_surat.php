
<?php
session_start();

// Pastikan hanya admin yang bisa mengubah status
if (
    !isset($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: ../index.php");
    exit;
}

require_once __DIR__ . '/../config.php';

$db = new Database();

// Pastikan data dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php?page=surat");
    exit;
}

// Ambil data
$id_surat = filter_input(INPUT_POST, 'id_surat', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';

// Status yang diizinkan
$status_valid = [
    'Menunggu',
    'Diproses',
    'Disetujui',
    'Ditolak',
    'Selesai'
];

// Validasi data
if (
    !$id_surat ||
    $id_surat <= 0 ||
    !in_array($status, $status_valid, true)
) {
    header("Location: dashboard.php?page=surat&pesan=tidak_valid");
    exit;
}

try {
    // Update status pengajuan surat
    $db->sql(
        "UPDATE pengajuan_surat
         SET status = ?
         WHERE id_surat = ?",
        [$status, $id_surat]
    );

    header("Location: dashboard.php?page=surat");
    exit;

} catch (PDOException $e) {
    header("Location: dashboard.php?page=surat&pesan=gagal");
    exit;
}
