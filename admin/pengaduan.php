
<?php
require_once __DIR__ . '/../config.php';

$db = new Database();

// Ambil data pengaduan
try {
    $query = $db->sql("
        SELECT pengaduan.*, db_login.nama AS nama_warga
        FROM pengaduan
        LEFT JOIN db_login
            ON pengaduan.user_id = db_login.id
        ORDER BY pengaduan.tanggal_pengaduan DESC
    ");
} catch (PDOException $e) {
    die("Gagal mengambil data pengaduan.");
}
?>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Data Pengaduan Warga</h3>
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Warga</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php $no = 1; ?>

                <?php foreach ($query as $data) : ?>

                    <tr>
                        <td><?= $no++; ?></td>

                        <td>
                            <?= htmlspecialchars($data["nama_warga"] ?? "Tidak diketahui"); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($data["judul_pengaduan"]); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($data["kategori"]); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($data["lokasi"]); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($data["tanggal_kejadian"]); ?>
                        </td>

                        <td>
                            <?php if ($data["status"] === "Menunggu") : ?>
                                <span class="badge text-bg-warning">Menunggu</span>
                            <?php elseif ($data["status"] === "Diproses") : ?>
                                <span class="badge text-bg-primary">Diproses</span>
                            <?php elseif ($data["status"] === "Selesai") : ?>
                                <span class="badge text-bg-success">Selesai</span>
                            <?php else : ?>
                                <span class="badge text-bg-secondary">
                                    <?= htmlspecialchars($data["status"]); ?>
                                </span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <div class="d-flex gap-1">

                                <!-- Tombol detail -->
                                <button
                                    type="button"
                                    class="btn btn-info btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#detail<?= (int)$data["id_pengaduan"]; ?>">
                                    <i class="bi bi-eye"></i> detail
                                </button>

                                <!-- Tombol hapus -->
                                <form action="hapus_pengaduan.php" method="post"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus ini? Data yang dihapus tidak dapat dikembalikan.');">

                                    <input type="hidden"
                                        name="id_pengaduan"
                                        value="<?= (int)$data["id_pengaduan"]; ?>">

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i> hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                    <!-- MODAL DETAIL -->
                    <div class="modal fade"
                        id="detail<?= (int)$data["id_pengaduan"]; ?>"
                        tabindex="-1">

                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title">Detail Pengaduan</h5>
                                    <button type="button" class="btn-close"
                                        data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">

                                    <p><strong>Nama Warga:</strong>
                                        <?= htmlspecialchars($data["nama_warga"] ?? "Tidak diketahui"); ?>
                                    </p>

                                    <p><strong>Judul:</strong>
                                        <?= htmlspecialchars($data["judul_pengaduan"]); ?>
                                    </p>

                                    <p><strong>Kategori:</strong>
                                        <?= htmlspecialchars($data["kategori"]); ?>
                                    </p>

                                    <p><strong>Lokasi:</strong>
                                        <?= htmlspecialchars($data["lokasi"]); ?>
                                    </p>

                                    <p><strong>Tanggal Kejadian:</strong>
                                        <?= htmlspecialchars($data["tanggal_kejadian"]); ?>
                                    </p>

                                    <p><strong>Isi Pengaduan:</strong></p>

                                    <div class="border rounded p-3 mb-3">
                                        <?= nl2br(htmlspecialchars($data["isi_pengaduan"])); ?>
                                    </div>

                                    <?php if (!empty($data["foto"])) : ?>
                                        <p><strong>Foto Bukti:</strong></p>
                                        <img
                                            src="../uploads/pengaduan/<?= rawurlencode(basename($data["foto"])); ?>"
                                            class="img-fluid rounded mb-3"
                                            style="max-width: 350px;"
                                            alt="Foto bukti pengaduan">
                                    <?php else : ?>
                                        <p class="text-muted">Tidak ada foto bukti.</p>
                                    <?php endif; ?>

                                    <hr>

                                    <form action="proses_status_pengaduan.php" method="POST">

                                        <input type="hidden"
                                            name="id_pengaduan"
                                            value="<?= (int)$data["id_pengaduan"]; ?>">

                                        <label class="form-label">
                                            Ubah Status Pengaduan
                                        </label>

                                        <select name="status" class="form-select mb-3" required>
                                            <option value="Menunggu"
                                                <?= $data["status"] === "Menunggu" ? "selected" : ""; ?>>
                                                Menunggu
                                            </option>

                                            <option value="Diproses"
                                                <?= $data["status"] === "Diproses" ? "selected" : ""; ?>>
                                                Diproses
                                            </option>

                                            <option value="Selesai"
                                                <?= $data["status"] === "Selesai" ? "selected" : ""; ?>>
                                                Selesai
                                            </option>
                                        </select>

                                        <button type="submit" class="btn btn-primary">
                                            Simpan Status
                                        </button>

                                    </form>

                                </div>

                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>

                <?php if (count($query) === 0) : ?>
                    <tr>
                        <td colspan="8" class="text-center">
                            Belum ada pengaduan warga.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>
        </table>

    </div>
</div>
