
<?php
// Memanggil Class Database
require_once __DIR__ . '/../../config.php';

$db = new Database();

// Token keamanan form
if (empty($_SESSION['csrf_warga'])) {
    $_SESSION['csrf_warga'] = bin2hex(random_bytes(32));
}

// Pencarian warga
$cari = trim($_GET['cari'] ?? '');
$keyword = "%" . $cari . "%";

// Mengambil data warga menggunakan Class Database
$query = $db->sql(
    "SELECT id, nama, email, created_at
     FROM db_login
     WHERE role = ?
     AND (nama LIKE ? OR email LIKE ?)
     ORDER BY created_at DESC",
    ['warga', $keyword, $keyword]
);

// Menghitung total warga
$result_total = $db->sql(
    "SELECT COUNT(*) AS total
     FROM db_login
     WHERE role = ?",
    ['warga']
);

$total_warga = $result_total[0]['total'] ?? 0;
?>

<div class="container-fluid">

    <!-- NOTIFIKASI -->
    <?php if (isset($_GET['pesan'])) : ?>
        <div class="alert alert-info alert-dismissible fade show">
            <?= htmlspecialchars($_GET['pesan']); ?>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- RINGKASAN -->
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted">Total Akun Warga</div>
                    <h3 class="fw-bold mb-0">
                        <?= (int)$total_warga; ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- DATA WARGA -->
    <div class="card">

        <div class="card-header">
            <h3 class="card-title">Daftar Akun Warga</h3>

            <div class="card-tools">
                <button type="button"
                        class="btn btn-primary btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTambahWarga">
                    <i class="bi bi-person-plus"></i>
                    Tambah Warga
                </button>
            </div>
        </div>

        <div class="card-body">

            <!-- PENCARIAN -->
            <form action="dashboard.php" method="GET" class="mb-3">
                <input type="hidden" name="page" value="warga">

                <div class="input-group" style="max-width: 400px;">
                    <input type="text"
                           name="cari"
                           class="form-control"
                           placeholder="Cari nama atau email warga..."
                           value="<?= htmlspecialchars($cari); ?>">

                    <button class="btn btn-secondary" type="submit">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <?php if ($cari !== '') : ?>
                        <a href="dashboard.php?page=warga"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    <?php endif; ?>
                </div>
            </form>

            <!-- TABEL -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">

                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Warga</th>
                            <th>Email</th>
                            <th>Tanggal Daftar</th>
                            <th width="110">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php $no = 1; ?>

                    <?php if (count($query) > 0) : ?>

                        <?php foreach ($query as $data) : ?>

                            <tr>
                                <td><?= $no++; ?></td>

                                <td>
                                    <?= htmlspecialchars($data['nama']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($data['email']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($data['created_at'] ?? '-'); ?>
                                </td>

                                <td>
                                    <form action="data%20warga/hapus_warga.php"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus akun warga ini?');">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?= htmlspecialchars($_SESSION['csrf_warga']); ?>">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= (int)$data['id']; ?>">

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else : ?>

                        <tr>
                            <td colspan="5" class="text-center">
                                <?php if ($cari !== '') : ?>
                                    Warga yang dicari tidak ditemukan.
                                <?php else : ?>
                                    Belum ada akun warga yang terdaftar.
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<!-- MODAL TAMBAH WARGA -->
<div class="modal fade" id="modalTambahWarga" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="data%20warga/tambah_warga.php" method="POST">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Akun Warga</h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" name="csrf_token"
                           value="<?= htmlspecialchars($_SESSION['csrf_warga']); ?>">

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password"
                               class="form-control"
                               minlength="8" required>
                        <small class="text-muted">
                            Minimal 8 karakter.
                        </small>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
