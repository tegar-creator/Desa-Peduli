
<?php
session_start();

if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    header("Location: ../index.php");
    exit;
}

require_once __DIR__ . "/../config.php";

$db = new Database();

// Pastikan menggunakan metode POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dashboard.php?page=pengaduan");
    exit;
}

// Ambil data dari form
$id = filter_input(INPUT_POST, "id_pengaduan", FILTER_VALIDATE_INT);
$status = $_POST["status"] ?? "";

// Status yang diizinkan
$status_diizinkan = ["Menunggu", "Diproses", "Selesai"];

// Validasi data
if (!$id || !in_array($status, $status_diizinkan, true)) {
    header("Location: dashboard.php?page=pengaduan");
    exit;
}

try {
    // Update status pengaduan
    $db->sql(
        "UPDATE pengaduan
         SET status = ?
         WHERE id_pengaduan = ?",
        [$status, $id]
    );

} catch (PDOException $e) {
    header("Location: dashboard.php?page=pengaduan&pesan=gagal");
    exit;
}

// Kembali ke halaman pengaduan
header("Location: dashboard.php?page=pengaduan");
exit;
