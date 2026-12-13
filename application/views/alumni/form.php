<div class="container py-2">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0 fw-bold text-dark"><?= $judul; ?></h3>
        <a href="http://localhost/alumni/index.php/alumni" class="btn btn-outline-secondary btn-sm">
            ← Kembali ke Daftar
        </a>
    </div>

    <?php if (validation_errors()): ?>
        <div class="alert alert-danger rounded-3 shadow-sm">
            <?= validation_errors(); ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <?= form_open($aksi); ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control"
                           value="<?= set_value('nama', $row ? $row->nama : ''); ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tahun Masuk <span class="text-danger">*</span></label>
                        <input type="number" name="tahun_masuk" class="form-control"
                               placeholder="Contoh: 2018"
                               value="<?= set_value('tahun_masuk', $row ? $row->tahun_masuk : ''); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tahun Lulus <span class="text-danger">*</span></label>
                        <input type="number" name="tahun_lulus" class="form-control"
                               placeholder="Contoh: 2022"
                               value="<?= set_value('tahun_lulus', $row ? $row->tahun_lulus : ''); ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Pekerjaan Saat Ini <span class="text-danger">*</span></label>
                    <input type="text" name="pekerjaan" class="form-control"
                           value="<?= set_value('pekerjaan', $row ? $row->pekerjaan : ''); ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control"
                               placeholder="contoh@email.com"
                               value="<?= set_value('email', ($row && isset($row->email)) ? $row->email : ''); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">No. HP / WhatsApp <span class="text-danger">*</span></label>
                        <input type="text" name="no_hp" class="form-control"
                               placeholder="Contoh: 081234567890"
                               value="<?= set_value('no_hp', ($row && isset($row->no_hp)) ? $row->no_hp : ''); ?>" required>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4">Simpan</button>
                    <a href="http://localhost/alumni/index.php/alumni" class="btn btn-secondary px-4">Batal</a>
                </div>
            <?= form_close(); ?>
        </div>
    </div>
</div>