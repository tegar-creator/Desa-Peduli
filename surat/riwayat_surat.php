
<?php
// Menggunakan Database Class
require_once __DIR__ . '/../config.php';

$db = new Database();

$user_id = (int) $_SESSION['user_id'];

// Ambil riwayat pengajuan surat milik warga
$data_surat = $db->sql(
    "SELECT * FROM pengajuan_surat
     WHERE user_id = ?
     ORDER BY tanggal_pengajuan DESC",
    [$user_id]
);
?>

<div class="card card-primary card-outline">

    <div class="card-header">
        <h3 class="card-title">Riwayat Pengajuan Surat</h3>
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Jenis Surat</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($data_surat) > 0): ?>
                    <?php $no = 1; ?>

                    <?php foreach ($data_surat as $data): ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td>
                                <?= htmlspecialchars($data['jenis_surat']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['tanggal_pengajuan']); ?>
                            </td>

                            <td>
                                <?php
                                $warna = 'secondary';

                                if ($data['status'] === 'Menunggu') {
                                    $warna = 'warning';
                                } elseif ($data['status'] === 'Diproses') {
                                    $warna = 'primary';
                                } elseif (
                                    $data['status'] === 'Disetujui' ||
                                    $data['status'] === 'Selesai'
                                ) {
                                    $warna = 'success';
                                } elseif ($data['status'] === 'Ditolak') {
                                    $warna = 'danger';
                                }
                                ?>

                                <span class="badge text-bg-<?= $warna; ?>">
                                    <?= htmlspecialchars($data['status']); ?>
                                </span>
                            </td>

                            <td>
                                <?php if (
                                    $data['status'] === 'Selesai' &&
                                    !empty($data['file_surat'])
                                ): ?>

                                    <a href="surat/unduh_surat.php?id=<?= (int)$data['id_surat']; ?>"
                                       class="btn btn-success btn-sm">
                                        <i class="bi bi-download"></i> Unduh PDF
                                    </a>

                                <?php else: ?>

                                    <span class="text-muted">
                                        Belum tersedia
                                    </span>

                                <?php endif; ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada pengajuan surat.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>
</div>
