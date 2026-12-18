
<?php
session_start();

if (
    !isset($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: ../../index.php");
    exit;
}

require_once __DIR__ . '/../../config.php';

$db = new Database();

function kembali($pesan) {
    header(
        "Location: ../dashboard.php?page=warga&pesan=" .
        urlencode($pesan)
    );
    exit;
}

// Pastikan permintaan menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    kembali('Permintaan tidak valid.');
}

// Validasi CSRF
if (
    !isset($_POST['csrf_token']) ||
    !hash_equals(
        $_SESSION['csrf_warga'] ?? '',
        $_POST['csrf_token']
    )
) {
    kembali('Permintaan tidak valid.');
}

// Ambil ID warga
$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    kembali('ID akun tidak valid.');
}

try {
    // Pastikan akun yang akan dihapus adalah warga
    $cek = $db->sql(
        "SELECT id FROM db_login
         WHERE id = ? AND role = ?",
        [$id, 'warga']
    );

    if (count($cek) === 0) {
        kembali('Akun warga tidak ditemukan.');
    }

    // Periksa riwayat pengaduan
    $pengaduan = $db->sql(
        "SELECT COUNT(*) AS total
         FROM pengaduan
         WHERE user_id = ?",
        [$id]
    );

    // Periksa riwayat pengajuan surat
    $surat = $db->sql(
        "SELECT COUNT(*) AS total
         FROM pengajuan_surat
         WHERE user_id = ?",
        [$id]
    );

    // Jangan hapus akun jika masih memiliki riwayat
    if (
        (int) $pengaduan[0]['total'] > 0 ||
        (int) $surat[0]['total'] > 0
    ) {
        kembali(
            'Akun tidak dapat dihapus karena masih memiliki riwayat pengaduan atau pengajuan surat.'
        );
    }

    // Hapus akun warga
    $db->sql(
        "DELETE FROM db_login
         WHERE id = ? AND role = ?",
        [$id, 'warga']
    );

    kembali('Akun warga berhasil dihapus.');

} catch (PDOException $e) {
    kembali('Gagal menghapus akun warga.');
}
