
<?php
session_start();

require_once __DIR__ . '/config.php';

$db = new Database();

// Pastikan sesi reset password tersedia
if (!isset($_SESSION["email_reset"])) {
    header("Location: lupa_password.php");
    exit;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";

    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak cocok.";

    } else {
        $email = $_SESSION["email_reset"];
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            // Pastikan akun masih tersedia
            $cek = $db->sql(
                "SELECT id FROM db_login WHERE email = ?",
                [$email]
            );

            if (count($cek) > 0) {
                // Perbarui password
                $db->sql(
                    "UPDATE db_login SET password = ? WHERE email = ?",
                    [$hash, $email]
                );

                unset($_SESSION["email_reset"]);

                header("Location: index.php");
                exit;

            } else {
                $pesan = "Akun tidak ditemukan.";
            }

        } catch (PDOException $e) {
            $pesan = "Password gagal diubah. Coba lagi.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <h2>Reset Password</h2>
        <p>Masukkan password baru lu.</p>

        <?php if ($pesan !== ""): ?>
            <p><?php echo htmlspecialchars($pesan); ?></p>
        <?php endif; ?>

        <form action="reset_password.php" method="POST">
            <div class="input-group">
                <input
                    type="password"
                    name="password"
                    placeholder="Password baru (minimal 8 karakter)"
                    minlength="8"
                    required
                >
            </div>

            <div class="input-group">
                <input
                    type="password"
                    name="konfirmasi"
                    placeholder="Konfirmasi password baru"
                    required
                >
            </div>

            <button type="submit" class="login-btn">
                Ubah Password
            </button>
        </form>
    </div>
</body>
</html>
