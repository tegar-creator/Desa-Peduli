
<?php
session_start();

// Pastikan hanya admin yang bisa menghapus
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
    header("Location: dashboard.php?page=surat");
    exit;
}

// Ambil ID pengajuan
$id_surat = filter_input(INPUT_POST, "id_surat", FILTER_VALIDATE_INT);

if (!$id_surat || $id_surat <= 0) {
    header("Location: dashboard.php?page=surat&pesan=gagal");
    exit;
}

try {
    // Ambil nama file PDF sebelum data dihapus
    $data = $db->sql(
        "SELECT file_surat
         FROM pengajuan_surat
         WHERE id_surat = ?",
        [$id_surat]
    );

    if (empty($data)) {
        header("Location: dashboard.php?page=surat&pesan=gagal");
        exit;
    }

    $nama_file = $data[0]["file_surat"];

    // Hapus data pengajuan dari database
    $db->sql(
        "DELETE FROM pengajuan_surat
         WHERE id_surat = ?",
        [$id_surat]
    );

    // Hapus file PDF dari folder uploads/surat
    if (!empty($nama_file)) {
        $file = __DIR__ . "/../uploads/surat/" . basename($nama_file);

        if (is_file($file)) {
            unlink($file);
        }
    }

    header("Location: dashboard.php?page=surat&pesan=hapus");
    exit;

} catch (PDOException $e) {
    header("Location: dashboard.php?page=surat&pesan=gagal");
    exit;
}
