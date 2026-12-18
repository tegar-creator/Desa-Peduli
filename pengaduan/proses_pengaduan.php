
<?php
session_start();

// Pastikan warga sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

// Pastikan data dikirim melalui formulir
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../dashboard.php?page=pengaduan");
    exit;
}

// Menggunakan Database Class
require_once __DIR__ . '/../config.php';

$db = new Database();

// Ambil data formulir
$user_id = (int) $_SESSION['user_id'];
$kategori = trim($_POST['kategori'] ?? '');
$tanggal = $_POST['tanggal_kejadian'] ?? '';
$judul = trim($_POST['judul'] ?? '');
$lokasi = trim($_POST['lokasi'] ?? '');
$isi = trim($_POST['isi'] ?? '');
$anonim = isset($_POST['anonim']) ? 1 : 0;

// Validasi sederhana
if (
    $kategori === '' ||
    $tanggal === '' ||
    $judul === '' ||
    $lokasi === '' ||
    strlen($isi) < 20 ||
    strlen($isi) > 1000
) {
    die("Data belum lengkap atau tidak valid.");
}

// Proses foto (opsional)
$nama_foto = null;
$path_foto = null;

if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        die("Foto gagal diunggah.");
    }

    if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
        die("Ukuran foto maksimal 2 MB.");
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES['foto']['tmp_name']);

    $tipe_foto = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png'
    ];

    if (!isset($tipe_foto[$mime])) {
        die("Foto harus JPG atau PNG.");
    }

    $folder = __DIR__ . '/../uploads/pengaduan/';

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $nama_foto = bin2hex(random_bytes(16)) . '.' . $tipe_foto[$mime];
    $path_foto = $folder . $nama_foto;

    if (!move_uploaded_file($_FILES['foto']['tmp_name'], $path_foto)) {
        die("Foto gagal disimpan.");
    }
}

// Simpan ke database menggunakan PDO
try {

    $db->sql(
        "INSERT INTO pengaduan
        (user_id, judul_pengaduan, kategori, isi_pengaduan,
         lokasi, tanggal_kejadian, foto, anonim)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
        [
            $user_id,
            $judul,
            $kategori,
            $isi,
            $lokasi,
            $tanggal,
            $nama_foto,
            $anonim
        ]
    );

    echo "<script>
        alert('Pengaduan berhasil dikirim!');
        window.location.href = '../dashboard.php?page=pengaduan';
    </script>";

} catch (PDOException $e) {

    // Hapus foto jika penyimpanan database gagal
    if ($path_foto && file_exists($path_foto)) {
        unlink($path_foto);
    }

    echo "<script>
        alert('Gagal menyimpan pengaduan.');
        window.location.href = '../dashboard.php?page=pengaduan';
    </script>";
}

exit;
