
<?php
require_once __DIR__ . '/config.php';

$db = new Database();

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $alamat = trim($_POST["alamat"] ?? "");
    $jenis_kelamin = trim($_POST["jenis_kelamin"] ?? "");

    if (
        $nama === "" ||
        $email === "" ||
        $password === "" ||
        $alamat === "" ||
        $jenis_kelamin === ""
    ) {
        $pesan = "Semua kolom wajib diisi.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Format email tidak valid.";

    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";

    } elseif (!in_array($jenis_kelamin, ['Laki-laki', 'Perempuan'], true)) {
        $pesan = "Jenis kelamin tidak valid.";

    } else {
        try {
            $cek = $db->sql(
                "SELECT id FROM db_login WHERE email = ?",
                [$email]
            );

            if (count($cek) > 0) {
                $pesan = "Email sudah terdaftar.";

            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);

                $db->sql(
                    "INSERT INTO db_login
                    (nama, email, password, alamat, jenis_kelamin, role)
                    VALUES (?, ?, ?, ?, ?, 'warga')",
                    [$nama, $email, $hash, $alamat, $jenis_kelamin]
                );

                header("Location: index.php?daftar=berhasil");
                exit;
            }

        } catch (PDOException $e) {
            $pesan = "Pendaftaran gagal. Coba lagi.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Desa Peduli+</title>

    <!-- AdminLTE 4 -->
    <link rel="stylesheet" href="Adminlte/css/adminlte.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- CSS Tambahan -->
    <link rel="stylesheet" href="style.css">
</head>

<body class="register-page bg-body-secondary">

    <main class="register-box">

        <!-- LOGO DAN IDENTITAS -->
        <div class="register-logo">
            <img src="logo.png" alt="Logo Desa">
            <h2>Desa Peduli</h2>
            <p>Portal Pelayanan Warga Desa Karangsari</p>
        </div>

        <!-- FORM PENDAFTARAN -->
        <div class="card">
            <div class="card-body register-card-body">

                <p class="register-message">
                    Silakan isi data untuk membuat akun baru
                </p>

                <?php if ($pesan !== ""): ?>
                    <div class="register-error">
                        <i class="bi bi-exclamation-circle"></i>
                        <?= htmlspecialchars($pesan); ?>
                    </div>
                <?php endif; ?>

                <form action="daftar.php" method="POST">

                    <!-- NAMA -->
                    <div class="input-group mb-3">
                        <input
                            type="text"
                            name="nama"
                            class="form-control"
                            placeholder="Nama lengkap"
                            required
                        >
                        <div class="input-group-text">
                            <i class="bi bi-person"></i>
                        </div>
                    </div>

                    <!-- EMAIL -->
                    <div class="input-group mb-3">
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Email"
                            required
                        >
                        <div class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </div>
                    </div>

                    <!-- ALAMAT -->
                    <div class="mb-3">
                        <textarea
                            name="alamat"
                            class="form-control"
                            placeholder="Alamat lengkap"
                            rows="3"
                            required
                        ></textarea>
                    </div>

                    <!-- JENIS KELAMIN -->
                    <div class="input-group mb-3">
                        <select
                            name="jenis_kelamin"
                            class="form-select"
                            required
                        >
                            <option value="">Pilih jenis kelamin</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                        <div class="input-group-text">
                            <i class="bi bi-gender-ambiguous"></i>
                        </div>
                    </div>

                    <!-- PASSWORD -->
                    <div class="input-group mb-3">
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Password (minimal 8 karakter)"
                            minlength="8"
                            required
                        >
                        <div class="input-group-text">
                            <i class="bi bi-lock-fill"></i>
                        </div>
                    </div>

                    <!-- TOMBOL DAFTAR -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary register-btn">
                            Daftar
                        </button>
                    </div>

                    <!-- LINK LOGIN -->
                    <p class="login-link">
                        Sudah punya akun?
                        <a href="index.php">Login sekarang</a>
                    </p>

                </form>

            </div>
        </div>

    </main>

    <script src="Adminlte/js/adminlte.min.js"></script>

</body>
</html>
