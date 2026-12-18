<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title">Formulir Pengaduan Warga</h3>
    </div>

    <div class="card-body">
        <form action="pengaduan/proses_pengaduan.php" method="POST" enctype="multipart/form-data" id="formPengaduan" novalidate>

            <!-- A. DETAIL PENGADUAN -->
            <h5 class="mb-3"><b>A. Detail Pengaduan</b></h5>

            <div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label for="kategori">Kategori <span class="text-danger">*</span></label>
                    <select id="kategori" name="kategori" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Infrastruktur">Infrastruktur (jalan, jembatan, drainase)</option>
                        <option value="Kebersihan">Kebersihan dan Lingkungan</option>
                        <option value="Keamanan">Keamanan dan Ketertiban</option>
                        <option value="Pelayanan">Pelayanan Publik</option>
                        <option value="Sosial">Sosial dan Kesehatan</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                    <div class="invalid-feedback">Kategori wajib dipilih.</div>
                </div>

                <div class="col-md-6 form-group mb-3">
                    <label for="tanggal_kejadian">Tanggal Kejadian <span class="text-danger">*</span></label>
                    <input type="date" id="tanggal_kejadian" name="tanggal_kejadian"
                           class="form-control" required>
                    <div class="invalid-feedback">Tanggal kejadian wajib diisi.</div>
                </div>
            </div>

            <div class="form-group mb-3">
                <label for="judul">Judul Pengaduan <span class="text-danger">*</span></label>
                <input type="text" id="judul" name="judul" class="form-control"
                       maxlength="100" placeholder="Contoh: Jalan berlubang di RT 02 RW 01" required>
                <div class="invalid-feedback">Judul wajib diisi.</div>
            </div>

            <div class="form-group mb-3">
                <label for="lokasi">Lokasi Kejadian <span class="text-danger">*</span></label>
                <input type="text" id="lokasi" name="lokasi" class="form-control"
                       placeholder="Dusun/RT/RW atau patokan lokasi" required>
                <div class="invalid-feedback">Lokasi kejadian wajib diisi.</div>
            </div>

            <div class="form-group mb-3">
                <label for="isi">Isi Pengaduan <span class="text-danger">*</span></label>
                <textarea id="isi" name="isi" class="form-control" rows="5"
                          minlength="20" maxlength="1000"
                          placeholder="Jelaskan kejadiannya secara singkat dan jelas" required></textarea>
                <small class="text-muted"><span id="hitung">0</span>/1000 karakter (minimal 20)</small>
                <div class="invalid-feedback">Isi pengaduan minimal 20 karakter.</div>
            </div>

            <hr>

            <!-- B. BUKTI -->
            <h5 class="mb-3"><b>B. Bukti Pendukung</b></h5>

            <div class="form-group mb-3">
                <label for="foto">Foto <span class="text-muted">(opsional)</span></label>
                <input type="file" id="foto" name="foto" class="form-control-file d-block"
                       accept="image/jpeg,image/png">
                <small class="text-muted">Format JPG atau PNG, maksimal 2 MB.</small>
                <div class="text-danger small mt-1 d-none" id="errorFoto"></div>
                <div>
                    <img id="previewFoto" class="img-thumbnail mt-2 d-none" style="max-height: 200px;" alt="Pratinjau foto">
                </div>
                <button type="button" id="hapusFoto" class="btn btn-sm btn-outline-danger mt-2 d-none">
                    Hapus Foto
                </button>
            </div>

            <hr>

            <!-- C. PRIVASI -->
            <h5 class="mb-3"><b>C. Privasi</b></h5>

            <div class="form-check mb-4">
                <input type="checkbox" class="form-check-input" id="anonim" name="anonim" value="1">
                <label class="form-check-label" for="anonim">
                    Sembunyikan identitas saya dari publik (hanya admin desa yang dapat melihat)
                </label>
            </div>

            <button type="submit" class="btn btn-primary">Kirim Pengaduan</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form      = document.getElementById('formPengaduan');
    const isi       = document.getElementById('isi');
    const hitung    = document.getElementById('hitung');
    const foto      = document.getElementById('foto');
    const errorFoto = document.getElementById('errorFoto');
    const preview   = document.getElementById('previewFoto');

    const MAKS_UKURAN = 2 * 1024 * 1024; // 2 MB
    const TIPE_BOLEH  = ['image/jpeg', 'image/png'];

    // Tanggal kejadian tidak boleh di masa depan
    document.getElementById('tanggal_kejadian').max = new Date().toISOString().split('T')[0];

    // Penghitung karakter
    isi.addEventListener('input', () => {
        hitung.textContent = isi.value.length;
    });

    const hapusFoto = document.getElementById('hapusFoto');

    // Batalkan foto yang sudah dipilih
    function resetFoto() {
        foto.value = '';
        if (preview.src) URL.revokeObjectURL(preview.src);
        preview.removeAttribute('src');
        preview.classList.add('d-none');
        hapusFoto.classList.add('d-none');
        errorFoto.classList.add('d-none');
    }

    hapusFoto.addEventListener('click', resetFoto);

    // Validasi dan pratinjau foto
    foto.addEventListener('change', () => {
        const file = foto.files[0];
        errorFoto.classList.add('d-none');
        preview.classList.add('d-none');
        hapusFoto.classList.add('d-none');

        if (!file) return;

        let pesan = '';
        if (!TIPE_BOLEH.includes(file.type)) pesan = 'Format harus JPG atau PNG.';
        else if (file.size > MAKS_UKURAN)    pesan = 'Ukuran foto maksimal 2 MB.';

        if (pesan) {
            foto.value = '';
            errorFoto.textContent = pesan;
            errorFoto.classList.remove('d-none');
            return;
        }

        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
        hapusFoto.classList.remove('d-none');
    });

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