
<?php
session_start();

// Pastikan hanya admin yang bisa menghapus
if (
    !isset($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: ../index.php");
    exit;
}

require_once __DIR__ . '/../config.php';

$db = new Database();

// Pastikan menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php?page=pengaduan");
    exit;
}

// Ambil ID pengaduan
$id_pengaduan = filter_input(
    INPUT_POST,
    'id_pengaduan',
    FILTER_VALIDATE_INT
);

if (!$id_pengaduan || $id_pengaduan <= 0) {
    header("Location: dashboard.php?page=pengaduan");
    exit;
}

try {
    // Ambil nama foto sebelum data dihapus
    $data = $db->sql(
        "SELECT foto FROM pengaduan
         WHERE id_pengaduan = ?",
        [$id_pengaduan]
    );

    if (count($data) === 0) {
        header("Location: dashboard.php?page=pengaduan");
        exit;
    }

    // Hapus data pengaduan
    $db->sql(
        "DELETE FROM pengaduan
         WHERE id_pengaduan = ?",
        [$id_pengaduan]
    );

    // Hapus file foto jika tersedia
    if (!empty($data[0]['foto'])) {
        $nama_foto = basename($data[0]['foto']);

        $lokasi_foto = __DIR__ .
            '/../uploads/pengaduan/' . $nama_foto;

        if (is_file($lokasi_foto)) {
            unlink($lokasi_foto);
        }
    }

    header("Location: dashboard.php?page=pengaduan&hapus=berhasil");
    exit;

} catch (PDOException $e) {
    header("Location: dashboard.php?page=pengaduan&hapus=gagal");
    exit;
}
