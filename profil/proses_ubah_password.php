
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

$password_lama = $_POST['password_lama'] ?? '';
$password_baru = $_POST['password_baru'] ?? '';
$konfirmasi = $_POST['konfirmasi_password'] ?? '';

// Validasi input password
if (
    $password_lama === '' ||
    strlen($password_baru) < 8 ||
    $password_baru !== $konfirmasi
) {
    echo "<script>
        alert('Periksa kembali data password yang kamu masukkan.');
        window.location='../dashboard.php?page=profil';
    </script>";
    exit;
}

try {
    // Ambil password lama dari database
    $result = $db->sql(
        "SELECT password FROM db_login WHERE id = ?",
        [$user_id]
    );

    $data = $result[0] ?? null;

    // Periksa password lama
    if (!$data || !password_verify($password_lama, $data['password'])) {
        echo "<script>
            alert('Password lama yang kamu masukkan salah.');
            window.location='../dashboard.php?page=profil';
        </script>";
        exit;
    }

    // Hash password baru
    $hash_password = password_hash($password_baru, PASSWORD_DEFAULT);

    // Simpan password baru
    $db->sql(
        "UPDATE db_login SET password = ? WHERE id = ?",
        [$hash_password, $user_id]
    );

    echo "<script>
        alert('Password berhasil diubah.');
        window.location='../dashboard.php?page=profil';
    </script>";

} catch (PDOException $e) {
    echo "<script>
        alert('Gagal mengubah password.');
        window.location='../dashboard.php?page=profil';
    </script>";
}

exit;
