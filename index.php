
<?php
session_start();

$pesan = "";

if (isset($_SESSION["pesan_login"])) {
    $pesan = $_SESSION["pesan_login"];
    unset($_SESSION["pesan_login"]);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Desa Peduli+</title>

    <!-- AdminLTE 4 -->
    <link rel="stylesheet" href="Adminlte/css/adminlte.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- CSS Tambahan -->
    <link rel="stylesheet" href="style.css">
</head>

<body class="login-page bg-body-secondary">

    <main class="login-box">

        <!-- LOGO DAN IDENTITAS -->
        <div class="login-logo">
            <img src="logo.png" alt="Logo Desa">
            <h2>Desa Peduli</h2>
            <p>Portal Pelayanan Warga Desa Karangsari</p>
        </div>

        <!-- FORM LOGIN -->
        <div class="card">
            <div class="card-body login-card-body">

                <p class="login-box-msg">
                    Silakan login untuk mengakses layanan
                </p>

                <?php if ($pesan !== ""): ?>
                    <div class="login-error">
                        <i class="bi bi-exclamation-circle"></i>
                        <?= htmlspecialchars($pesan) ?>
                    </div>
                <?php endif; ?>

                <form action="proses_login.php" method="POST">

                    <!-- EMAIL -->
                    <div class="input-group mb-3">
                        <input
                            type="email"
                            class="form-control"
                            placeholder="Email"
                            name="email"
                            required
                        >
                        <div class="input-group-text">
                            <span class="bi bi-envelope"></span>
                        </div>
                    </div>

                    <!-- PASSWORD -->
                    <div class="input-group mb-3">
                        <input
                            type="password"
                            class="form-control"
                            placeholder="Password"
                            name="password"
                            required
                        >
                        <div class="input-group-text">
                            <span class="bi bi-lock-fill"></span>
                        </div>
                    </div>

                    <!-- REMEMBER DAN LUPA PASSWORD -->
                    <div class="login-links">
                        <label>
                            <input type="checkbox" name="remember">
                            Remember me
                        </label>

                        <a href="lupa_password.php">
                            Lupa Password?
                        </a>
                    </div>

                    <!-- TOMBOL LOGIN -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary login-btn">
                            Masuk
                        </button>
                    </div>

                    <!-- DAFTAR -->
                    <p class="register-link">
                        Belum punya akun?
                        <a href="daftar.php">Daftar sekarang</a>
                    </p>

                </form>

            </div>
        </div>

    </main>

    <!-- AdminLTE JS -->
    <script src="Adminlte/js/adminlte.min.js"></script>

</body>
</html>
