
<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title">Formulir Pengajuan Surat Desa</h3>
    </div>

    <div class="card-body">
        <form action="surat/proses_surat.php" method="POST" id="formSurat" novalidate>

            <!-- A. JENIS SURAT -->
            <h5 class="mb-3"><b>A. Pilih Jenis Surat</b></h5>

            <div class="form-group mb-3">
                <label for="jenis_surat">Jenis Surat <span class="text-danger">*</span></label>
                <select name="jenis_surat" id="jenis_surat" class="form-control" required>
                    <option value="">-- Pilih Jenis Surat --</option>
                    <option value="SKCK">Surat Pengantar SKCK</option>
                    <option value="Domisili">Surat Keterangan Domisili</option>
                    <option value="Usaha">Surat Keterangan Usaha</option>
                    <option value="SKTM">Surat Keterangan Tidak Mampu</option>
                    <option value="Nikah">Surat Pengantar Nikah</option>
                </select>
                <div class="invalid-feedback">Jenis surat wajib dipilih.</div>
            </div>

            <div id="keterangan" class="alert alert-info" role="status" aria-live="polite">
                Silakan pilih jenis surat terlebih dahulu.
            </div>

            <hr>

            <!-- B. IDENTITAS PEMOHON -->
            <h5 class="mb-3"><b>B. Identitas Pemohon</b></h5>

            <div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label for="nama">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" id="nama" name="nama" class="form-control"
                           placeholder="Sesuai KTP" autocomplete="name" required>
                    <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
                </div>

                <div class="col-md-6 form-group mb-3">
                    <label for="nik">NIK <span class="text-danger">*</span></label>
                    <input type="text" id="nik" name="nik" class="form-control"
                           inputmode="numeric" maxlength="16" pattern="\d{16}"
                           placeholder="16 digit angka" required>
                    <div class="invalid-feedback">NIK harus 16 digit angka.</div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label for="tempat_lahir">Tempat Lahir <span class="text-danger">*</span></label>
                    <input type="text" id="tempat_lahir" name="tempat_lahir" class="form-control"
                           placeholder="Contoh: Banyumas" required>
                    <div class="invalid-feedback">Tempat lahir wajib diisi.</div>
                </div>

                <div class="col-md-6 form-group mb-3">
                    <label for="tanggal_lahir">Tanggal Lahir <span class="text-danger">*</span></label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control" required>
                    <div class="invalid-feedback">Tanggal lahir wajib diisi.</div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label for="jenis_kelamin">Jenis Kelamin <span class="text-danger">*</span></label>
                    <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                    <div class="invalid-feedback">Jenis kelamin wajib dipilih.</div>
                </div>

                <div class="col-md-6 form-group mb-3">
                    <label for="no_hp">Nomor HP <span class="text-danger">*</span></label>
                    <input type="tel" id="no_hp" name="no_hp" class="form-control"
                           inputmode="numeric" maxlength="14" pattern="08\d{8,12}"
                           placeholder="Contoh: 081234567890" autocomplete="tel" required>
                    <div class="invalid-feedback">Nomor HP harus diawali 08 dan berisi 10–14 digit.</div>
                </div>
            </div>

            <div class="form-group mb-3">
                <label for="alamat">Alamat Lengkap <span class="text-danger">*</span></label>
                <textarea id="alamat" name="alamat" class="form-control" rows="3"
                          placeholder="Dusun/RT/RW, Desa, Kecamatan" required></textarea>
                <div class="invalid-feedback">Alamat lengkap wajib diisi.</div>
            </div>

            <hr>

            <!-- C. KEPERLUAN -->
            <h5 class="mb-3"><b>C. Keperluan Surat</b></h5>

            <div class="form-group mb-4">
                <label for="keperluan">Keperluan <span class="text-danger">*</span></label>
                <textarea id="keperluan" name="keperluan" class="form-control" rows="3"
                          placeholder="Tuliskan keperluan pembuatan surat" required></textarea>
                <div class="invalid-feedback">Keperluan wajib diisi.</div>
            </div>

            <button type="submit" class="btn btn-primary">Ajukan Permohonan</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form        = document.getElementById('formSurat');
    const jenisSurat  = document.getElementById('jenis_surat');
    const keterangan  = document.getElementById('keterangan');
    const nik         = document.getElementById('nik');
    const noHp        = document.getElementById('no_hp');

    const DEFAULT_INFO = 'Silakan pilih jenis surat terlebih dahulu.';
    const INFO_SURAT = {
        SKCK:     'Surat ini digunakan sebagai pengantar untuk pengurusan SKCK.',
        Domisili: 'Surat ini digunakan untuk menerangkan tempat tinggal pemohon.',
        Usaha:    'Surat ini digunakan untuk menerangkan bahwa pemohon memiliki usaha.',
        SKTM:     'Surat ini digunakan sebagai keterangan kondisi ekonomi pemohon.',
        Nikah:    'Surat ini digunakan sebagai pengantar administrasi pernikahan.'
    };

    // Tampilkan keterangan sesuai jenis surat
    jenisSurat.addEventListener('change', () => {
        keterangan.textContent = INFO_SURAT[jenisSurat.value] || DEFAULT_INFO;
    });

    // Hanya angka untuk NIK dan No HP
    [nik, noHp].forEach(input => {
        input.addEventListener('input', () => {
            input.value = input.value.replace(/\D/g, '');
        });
    });

    // Tanggal lahir tidak boleh di masa depan
    document.getElementById('tanggal_lahir').max = new Date().toISOString().split('T')[0];

    // Validasi saat submit
    form.addEventListener('submit', (e) => {
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        form.classList.add('was-validated');
    });
});
</script>