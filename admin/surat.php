
<?php
require_once __DIR__ . '/../config.php';

$db = new Database();

// Ambil semua data pengajuan surat
try {
    $query = $db->sql("
        SELECT pengajuan_surat.*, db_login.nama AS nama_akun
        FROM pengajuan_surat
        LEFT JOIN db_login
            ON pengajuan_surat.user_id = db_login.id
        ORDER BY pengajuan_surat.tanggal_pengajuan DESC
    ");
} catch (PDOException $e) {
    die("Gagal mengambil data pengajuan surat.");
}
?>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Data Pengajuan Surat Warga</h3>
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pemohon</th>
                    <th>Jenis Surat</th>
                    <th>NIK</th>
                    <th>Tanggal Pengajuan</th>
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
                            <?= htmlspecialchars($data["nama"]); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($data["jenis_surat"]); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($data["nik"]); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($data["tanggal_pengajuan"]); ?>
                        </td>

                        <td>
                            <?php if ($data["status"] === "Menunggu") : ?>
                                <span class="badge text-bg-warning">Menunggu</span>
                            <?php elseif ($data["status"] === "Diproses") : ?>
                                <span class="badge text-bg-primary">Diproses</span>
                            <?php elseif ($data["status"] === "Disetujui") : ?>
                                <span class="badge text-bg-success">Disetujui</span>
                            <?php elseif ($data["status"] === "Ditolak") : ?>
                                <span class="badge text-bg-danger">Ditolak</span>
                            <?php elseif ($data["status"] === "Selesai") : ?>
                                <span class="badge text-bg-success">Selesai</span>
                            <?php else : ?>
                                <span class="badge text-bg-secondary">
                                    <?= htmlspecialchars($data["status"]); ?>
                                </span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <button
                                type="button"
                                class="btn btn-info btn-sm mb-1"
                                data-bs-toggle="modal"
                                data-bs-target="#detailSurat<?= (int)$data["id_surat"]; ?>">
                                <i class="bi bi-eye"></i> Detail
                            </button>

                            <form action="hapus_surat.php" method="POST"
                                style="display:inline;"
                                onsubmit="return confirm('Yakin ingin menghapus pengajuan surat ini? Data yang dihapus tidak dapat dikembalikan.');">

                                <input type="hidden" name="id_surat"
                                    value="<?= (int)$data["id_surat"]; ?>">

                                <button type="submit" class="btn btn-danger btn-sm mb-1">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                    <!-- MODAL DETAIL SURAT -->
                    <div class="modal fade"
                        id="detailSurat<?= (int)$data["id_surat"]; ?>"
                        tabindex="-1">

                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title">Detail Pengajuan Surat</h5>
                                    <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">

                                    <h6 class="fw-bold mb-3">A. Informasi Pengajuan</h6>

                                    <p><strong>Jenis Surat:</strong>
                                        <?= htmlspecialchars($data["jenis_surat"]); ?>
                                    </p>

                                    <p><strong>Tanggal Pengajuan:</strong>
                                        <?= htmlspecialchars($data["tanggal_pengajuan"]); ?>
                                    </p>

                                    <hr>

                                    <h6 class="fw-bold mb-3">B. Identitas Pemohon</h6>

                                    <p><strong>Nama Lengkap:</strong>
                                        <?= htmlspecialchars($data["nama"]); ?>
                                    </p>

                                    <p><strong>NIK:</strong>
                                        <?= htmlspecialchars($data["nik"]); ?>
                                    </p>

                                    <p><strong>Tempat, Tanggal Lahir:</strong>
                                        <?= htmlspecialchars($data["tempat_lahir"]); ?>,
                                        <?= htmlspecialchars($data["tanggal_lahir"]); ?>
                                    </p>

                                    <p><strong>Jenis Kelamin:</strong>
                                        <?= htmlspecialchars($data["jenis_kelamin"]); ?>
                                    </p>

                                    <p><strong>Nomor HP:</strong>
                                        <?= htmlspecialchars($data["no_hp"]); ?>
                                    </p>

                                    <p><strong>Alamat:</strong></p>

                                    <div class="border rounded p-3 mb-3">
                                        <?= nl2br(htmlspecialchars($data["alamat"])); ?>
                                    </div>

                                    <hr>

                                    <h6 class="fw-bold mb-3">C. Keperluan Surat</h6>

                                    <div class="border rounded p-3 mb-3">
                                        <?= nl2br(htmlspecialchars($data["keperluan"])); ?>
                                    </div>

                                    <h6 class="fw-bold mb-3">D. Unggah File Surat</h6>

                                    <?php if (!empty($data["file_surat"])) : ?>
                                        <div class="alert alert-success">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                            File surat sudah tersedia.
                                        </div>
                                    <?php else : ?>
                                        <div class="alert alert-warning">
                                            Belum ada file surat yang diunggah.
                                        </div>
                                    <?php endif; ?>

                                    <form action="upload_surat.php"
                                        method="POST"
                                        enctype="multipart/form-data">

                                        <input type="hidden" name="id_surat"
                                            value="<?= (int)$data["id_surat"]; ?>">

                                        <label class="form-label">Pilih File PDF Surat</label>

                                        <input type="file"
                                            name="file_surat"
                                            class="form-control mb-3"
                                            accept=".pdf,application/pdf"
                                            required>

                                        <button type="submit" class="btn btn-success">
                                            <i class="bi bi-upload"></i> Upload Surat
                                        </button>

                                    </form>

                                    <hr>

                                    <form action="proses_status_surat.php" method="POST">

                                        <input type="hidden"
                                            name="id_surat"
                                            value="<?= (int)$data["id_surat"]; ?>">

                                        <label class="form-label fw-bold">
                                            Ubah Status Pengajuan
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

                                            <option value="Disetujui"
                                                <?= $data["status"] === "Disetujui" ? "selected" : ""; ?>>
                                                Disetujui
                                            </option>

                                            <option value="Ditolak"
                                                <?= $data["status"] === "Ditolak" ? "selected" : ""; ?>>
                                                Ditolak
                                            </option>

                                            <option value="Selesai"
                                                <?= $data["status"] === "Selesai" ? "selected" : ""; ?>>
                                                Selesai
                                            </option>

                                        </select>

                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-save"></i> Simpan Status
                                        </button>

                                    </form>

                                </div>

                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>

                <?php if (count($query) === 0) : ?>
                    <tr>
                        <td colspan="7" class="text-center">
                            Belum ada pengajuan surat dari warga.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>
        </table>

    </div>
</div>
