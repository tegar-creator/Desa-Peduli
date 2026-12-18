
<?php
session_start();

require_once __DIR__ . '/config.php';

$db = new Database();

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

try {
    // Ambil data pengguna berdasarkan email
    $hasil = $db->sql(
        "SELECT id, nama, email, password, role
         FROM db_login
         WHERE email = ?",
        [$email]
    );

    $user = $hasil[0] ?? null;

    // Verifikasi password
    if ($user && password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["nama"] = $user["nama"];
        $_SESSION["email"] = $user["email"];
        $_SESSION["role"] = $user["role"];

        // Arahkan berdasarkan role
        if ($user["role"] === "admin") {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: dashboard.php");
        }

        exit;

    } else {
        $_SESSION["pesan_login"] = "Email atau password salah.";

        header("Location: index.php");
        exit;
    }

} catch (PDOException $e) {
    $_SESSION["pesan_login"] = "Terjadi kesalahan saat login.";

    header("Location: index.php");
    exit;
}
