
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

// Menggunakan Database Class
require_once __DIR__ . '/../config.php';

$db = new Database();

$user_id = (int) $_SESSION['user_id'];

$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');

// Validasi nama dan email
if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>
        alert('Nama atau format email tidak valid.');
        window.location='../dashboard.php?page=profil';
    </script>";
    exit;
}

// Validasi jenis kelamin
if (!in_array($jenis_kelamin, ['', 'Laki-laki', 'Perempuan'], true)) {
    echo "<script>
        alert('Jenis kelamin tidak valid.');
        window.location='../dashboard.php?page=profil';
    </script>";
    exit;
}

try {
    // Periksa apakah email sudah digunakan akun lain
    $cek = $db->sql(
        "SELECT id FROM db_login
         WHERE email = ? AND id != ?",
        [$email, $user_id]
    );

    if (count($cek) > 0) {
        echo "<script>
            alert('Email sudah digunakan akun lain.');
            window.location='../dashboard.php?page=profil';
        </script>";
        exit;
    }

    // Simpan perubahan profil
    $db->sql(
        "UPDATE db_login
         SET nama = ?,
             email = ?,
             alamat = ?,
             jenis_kelamin = ?
         WHERE id = ?",
        [
            $nama,
            $email,
            $alamat,
            $jenis_kelamin !== '' ? $jenis_kelamin : null,
            $user_id
        ]
    );

    // Perbarui session
    $_SESSION['nama'] = $nama;
    $_SESSION['email'] = $email;

    echo "<script>
        alert('Profil berhasil diperbarui.');
        window.location='../dashboard.php?page=profil';
    </script>";

} catch (PDOException $e) {
    echo "<script>
        alert('Gagal memperbarui profil.');
        window.location='../dashboard.php?page=profil';
    </script>";
}

exit;
