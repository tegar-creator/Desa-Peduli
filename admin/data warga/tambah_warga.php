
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

// Ambil data form
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validasi data
if (
    $nama === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($password) < 8
) {
    kembali('Data tidak valid. Password minimal 8 karakter.');
}

try {
    // Periksa apakah email sudah digunakan
    $cek = $db->sql(
        "SELECT id FROM db_login WHERE email = ?",
        [$email]
    );

    if (count($cek) > 0) {
        kembali('Email sudah digunakan.');
    }

    // Enkripsi password
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // Tambahkan akun warga
    $db->sql(
        "INSERT INTO db_login (nama, email, password, role)
         VALUES (?, ?, ?, ?)",
        [$nama, $email, $hash, 'warga']
    );

    kembali('Akun warga berhasil ditambahkan.');

} catch (PDOException $e) {
    kembali('Gagal menambahkan akun warga.');
}
