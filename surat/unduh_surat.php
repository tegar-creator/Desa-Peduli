
<?php
session_start();

// Pastikan warga sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

// Hubungkan ke Database Class
require_once __DIR__ . '/../config.php';

$db = new Database();

$user_id = (int) $_SESSION['user_id'];
$id_surat = (int) ($_GET['id'] ?? 0);

if ($id_surat <= 0) {
    die("Permintaan unduhan tidak valid.");
}

try {
    // Ambil surat milik warga yang sedang login
    $data_surat = $db->sql(
        "SELECT file_surat, status
         FROM pengajuan_surat
         WHERE id_surat = ? AND user_id = ?",
        [$id_surat, $user_id]
    );

    $data = $data_surat[0] ?? null;

    if (!$data) {
        die("Surat tidak ditemukan atau bukan milik akun kamu.");
    }

    if ($data['status'] !== 'Selesai' || empty($data['file_surat'])) {
        die("Surat belum tersedia untuk diunduh.");
    }

    // Lokasi file PDF
    $nama_file = basename($data['file_surat']);
    $lokasi_file = __DIR__ . '/../uploads/surat/' . $nama_file;

    if (!is_file($lokasi_file)) {
        die("File surat tidak ditemukan.");
    }

    // Kirim file sebagai unduhan PDF
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $nama_file . '"');
    header('Content-Length: ' . filesize($lokasi_file));

    readfile($lokasi_file);
    exit;

} catch (PDOException $e) {
    die("Terjadi kesalahan saat mengambil data surat.");
}
