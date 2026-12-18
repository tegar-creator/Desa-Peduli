
<?php
// Menggunakan Database Class
require_once __DIR__ . '/../config.php';

$db = new Database();

$user_id = (int) $_SESSION['user_id'];

// Ambil data profil warga
$data_profil = $db->sql(
    "SELECT nama, email, alamat, jenis_kelamin
     FROM db_login
     WHERE id = ?",
    [$user_id]
);

$profil = $data_profil[0] ?? null;

if (!$profil) {
    echo '<div class="alert alert-danger">Data profil tidak ditemukan.</div>';
    return;
}

// Amankan data untuk ditampilkan
$nama = htmlspecialchars($profil['nama'], ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($profil['email'], ENT_QUOTES, 'UTF-8');
$alamat = htmlspecialchars($profil['alamat'] ?? '', ENT_QUOTES, 'UTF-8');
$jenis_kelamin = $profil['jenis_kelamin'] ?? '';

?>

<div class="container-fluid">

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h4 class="mb-4">Profil Saya</h4>

            <div class="d-flex align-items-center mb-4">
                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3"
                     style="width: 85px; height: 85px;">
                    <i class="bi bi-person-fill text-secondary"
                       style="font-size: 45px;"></i>
                </div>

                <div>
                    <h5 class="mb-1"><?= $nama; ?></h5>
                    <p class="text-muted mb-0"><?= $email; ?></p>
                </div>
            </div>

            <hr>

            <h5 class="mb-3">Informasi Profil</h5>

            <div class="row mb-3">
                <div class="col-md-3 text-muted">Nama Lengkap</div>
                <div class="col-md-9 fw-semibold"><?= $nama; ?></div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 text-muted">Email</div>
                <div class="col-md-9 fw-semibold"><?= $email; ?></div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 text-muted">Alamat</div>
                <div class="col-md-9 fw-semibold">
                    <?= $alamat !== '' ? nl2br($alamat) : '<span class="text-muted">Belum diisi</span>'; ?>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 text-muted">Jenis Kelamin</div>
                <div class="col-md-9 fw-semibold">
                    <?= $jenis_kelamin !== ''
                        ? htmlspecialchars($jenis_kelamin, ENT_QUOTES, 'UTF-8')
                        : '<span class="text-muted">Belum diisi</span>'; ?>
                </div>
            </div>

            <hr>

            <h5 class="mb-3">Pengaturan Akun</h5>

            <div class="d-flex flex-wrap gap-2">

                <button type="button"
                        class="btn btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#modalEditProfil">
                    <i class="bi bi-pencil-square"></i>
                    Edit Profil
                </button>

                <button type="button"
                        class="btn btn-outline-secondary"
                        data-bs-toggle="modal"
                        data-bs-target="#modalUbahPassword">
                    <i class="bi bi-lock"></i>
                    Ubah Password
                </button>

            </div>

        </div>
    </div>

</div>


<!-- MODAL EDIT PROFIL -->
<div class="modal fade" id="modalEditProfil" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="profil/proses_edit_profil.php" method="POST">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Profil</h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text"
                               name="nama"
                               class="form-control"
                               value="<?= $nama; ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="<?= $email; ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Masukkan alamat lengkap"><?= $alamat; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki"
                                <?= $jenis_kelamin === 'Laki-laki' ? 'selected' : ''; ?>>
                                Laki-laki
                            </option>
                            <option value="Perempuan"
                                <?= $jenis_kelamin === 'Perempuan' ? 'selected' : ''; ?>>
                                Perempuan
                            </option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


<!-- MODAL UBAH PASSWORD -->
<div class="modal fade" id="modalUbahPassword" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="profil/proses_ubah_password.php" method="POST">

                <div class="modal-header">
                    <h5 class="modal-title">Ubah Password</h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Password Lama</label>
                        <input type="password"
                               name="password_lama"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password"
                               name="password_baru"
                               class="form-control"
                               minlength="8"
                               required>
                        <small class="text-muted">
                            Minimal 8 karakter.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password"
                               name="konfirmasi_password"
                               class="form-control"
                               minlength="8"
                               required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-lock"></i> Simpan Password
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
