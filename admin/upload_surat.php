
<?php
session_start();

// Periksa hak akses admin
if (
    !isset($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: ../index.php");
    exit;
}

require_once __DIR__ . '/../config.php';

$db = new Database();

// Pastikan menggunakan metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php?page=surat");
    exit;
}

// Ambil ID pengajuan
$id_surat = filter_input(INPUT_POST, 'id_surat', FILTER_VALIDATE_INT);

if (!$id_surat || $id_surat <= 0 || !isset($_FILES['file_surat'])) {
    die("Data upload tidak valid.");
}

$file = $_FILES['file_surat'];

// Periksa error upload
if ($file['error'] !== UPLOAD_ERR_OK) {
    die("Gagal mengunggah file.");
}

// Maksimal 5 MB
if ($file['size'] > 5 * 1024 * 1024) {
    die("Ukuran file maksimal 5 MB.");
}

// Pastikan file benar-benar PDF
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);

if ($mime !== 'application/pdf') {
    die("File harus berformat PDF.");
}

try {
    // Pastikan pengajuan surat tersedia
    $data = $db->sql(
        "SELECT file_surat
         FROM pengajuan_surat
         WHERE id_surat = ?",
        [$id_surat]
    );

    if (empty($data)) {
        die("Data pengajuan tidak ditemukan.");
    }

    // Simpan nama file lama
    $file_lama = $data[0]['file_surat'];

    // Buat nama file unik
    $nama_file = 'surat_' . $id_surat . '_' . bin2hex(random_bytes(8)) . '.pdf';

    // Folder penyimpanan PDF
    $folder = __DIR__ . '/../uploads/surat/';

    if (!is_dir($folder) && !mkdir($folder, 0755, true)) {
        die("Folder penyimpanan gagal dibuat.");
    }

    $tujuan = $folder . $nama_file;

    // Pindahkan file ke folder penyimpanan
    if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
        die("Gagal menyimpan file surat.");
    }

    try {
        // Simpan nama file ke database
        $db->sql(
            "UPDATE pengajuan_surat
             SET file_surat = ?
             WHERE id_surat = ?",
            [$nama_file, $id_surat]
        );

        // Hapus file lama setelah file baru berhasil disimpan
        if (!empty($file_lama)) {
            $lokasi_file_lama = $folder . basename($file_lama);

            if (is_file($lokasi_file_lama)) {
                unlink($lokasi_file_lama);
            }
        }

        header("Location: dashboard.php?page=surat");
        exit;

    } catch (PDOException $e) {
        // Jika database gagal diperbarui, hapus file baru
        if (is_file($tujuan)) {
            unlink($tujuan);
        }

        die("Gagal menyimpan nama file ke database.");
    }

} catch (PDOException $e) {
    die("Terjadi kesalahan saat memproses pengajuan surat.");
}
