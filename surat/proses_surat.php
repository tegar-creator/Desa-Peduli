
<?php
session_start();

// Pastikan warga sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

// Pastikan formulir dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../dashboard.php?page=layanan_surat");
    exit;
}

// Menggunakan Database Class
require_once __DIR__ . '/../config.php';

$db = new Database();

// Ambil data dari formulir
$jenis_surat   = trim($_POST['jenis_surat'] ?? '');
$nama          = trim($_POST['nama'] ?? '');
$nik           = trim($_POST['nik'] ?? '');
$tempat_lahir  = trim($_POST['tempat_lahir'] ?? '');
$tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
$jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
$no_hp         = trim($_POST['no_hp'] ?? '');
$alamat        = trim($_POST['alamat'] ?? '');
$keperluan     = trim($_POST['keperluan'] ?? '');

// Validasi sederhana
if (
    !in_array($jenis_surat, ['SKCK', 'Domisili', 'Usaha', 'SKTM', 'Nikah'], true) ||
    $nama === '' ||
    !preg_match('/^[0-9]{16}$/', $nik) ||
    $tempat_lahir === '' ||
    $tanggal_lahir === '' ||
    !in_array($jenis_kelamin, ['Laki-laki', 'Perempuan'], true) ||
    !preg_match('/^08[0-9]{8,12}$/', $no_hp) ||
    $alamat === '' ||
    $keperluan === ''
) {
    die("Data tidak lengkap atau tidak valid. Silakan kembali dan periksa formulir.");
}

// Ambil ID warga
$user_id = (int) $_SESSION['user_id'];

try {

    // Simpan pengajuan surat menggunakan PDO
    $db->sql(
        "INSERT INTO pengajuan_surat
        (user_id, jenis_surat, nama, nik, tempat_lahir, tanggal_lahir,
         jenis_kelamin, no_hp, alamat, keperluan)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
        [
            $user_id,
            $jenis_surat,
            $nama,
            $nik,
            $tempat_lahir,
            $tanggal_lahir,
            $jenis_kelamin,
            $no_hp,
            $alamat,
            $keperluan
        ]
    );

    echo "<script>
        alert('Pengajuan surat berhasil dikirim!');
        window.location.href = '../dashboard.php?page=layanan_surat';
    </script>";

} catch (PDOException $e) {

    echo "<script>
        alert('Gagal menyimpan pengajuan surat.');
        window.location.href = '../dashboard.php?page=layanan_surat';
    </script>";

}

exit;
