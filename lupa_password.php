
<?php
session_start();

require_once __DIR__ . '/config.php';

$db = new Database();

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Format email tidak valid.";

    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";

    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak cocok.";

    } else {
        try {
            // Periksa apakah email terdaftar
            $cek = $db->sql(
                "SELECT id FROM db_login WHERE email = ?",
                [$email]
            );

            if (count($cek) > 0) {

                // Enkripsi password baru
                $hash = password_hash($password, PASSWORD_DEFAULT);

                // Perbarui password
                $db->sql(
                    "UPDATE db_login SET password = ? WHERE email = ?",
                    [$hash, $email]
                );

                header("Location: index.php?reset=berhasil");
                exit;

            } else {
                $pesan = "Email belum terdaftar.";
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
    <title>Lupa Password - Desa Peduli+</title>

    <!-- AdminLTE 4 -->
    <link rel="stylesheet" href="Adminlte/css/adminlte.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- CSS Tambahan -->
    <link rel="stylesheet" href="style.css">
</head>

<body class="forgot-page bg-body-secondary">

    <main class="forgot-box">

        <!-- LOGO DAN IDENTITAS -->
        <div class="forgot-logo">
            <img src="logo.png" alt="Logo Desa">
            <h2>Desa Peduli</h2>
            <p>Portal Pelayanan Warga Desa Karangsari</p>
        </div>

        <!-- FORM LUPA PASSWORD -->
        <div class="card">
            <div class="card-body forgot-card-body">

                <p class="forgot-message">
                    Masukkan email dan password baru Anda
                </p>

                <?php if ($pesan !== ""): ?>
                    <div class="forgot-error">
                        <i class="bi bi-exclamation-circle"></i>
                        <?= htmlspecialchars($pesan); ?>
                    </div>
                <?php endif; ?>

                <form action="lupa_password.php" method="POST">

                    <!-- EMAIL -->
                    <div class="input-group mb-3">
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Email terdaftar"
                            required
                        >
                        <div class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </div>
                    </div>

                    <!-- PASSWORD BARU -->
                    <div class="input-group mb-3">
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Password baru (minimal 8 karakter)"
                            minlength="8"
                            required
                        >
                        <div class="input-group-text">
                            <i class="bi bi-lock-fill"></i>
                        </div>
                    </div>

                    <!-- KONFIRMASI PASSWORD -->
                    <div class="input-group mb-3">
                        <input
                            type="password"
                            name="konfirmasi"
                            class="form-control"
                            placeholder="Konfirmasi password baru"
                            required
                        >
                        <div class="input-group-text">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                    </div>

                    <!-- TOMBOL UBAH PASSWORD -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary forgot-btn">
                            Ubah Password
                        </button>
                    </div>

                    <!-- KEMBALI KE LOGIN -->
                    <p class="forgot-link">
                        <a href="index.php">
                            <i class="bi bi-arrow-left"></i>
                            Kembali ke Login
                        </a>
                    </p>

                </form>

            </div>
        </div>

    </main>

    <script src="Adminlte/js/adminlte.min.js"></script>

</body>
</html>
