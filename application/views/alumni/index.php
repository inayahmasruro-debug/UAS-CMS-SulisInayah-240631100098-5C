<?php
  $total_alumni = !empty($alumni) ? count($alumni) : 0;
  $kontak_aktif = 0;

  if (!empty($alumni)) {
    foreach ($alumni as $item) {
      if (!empty($item->no_hp) || !empty($item->email)) {
        $kontak_aktif++;
      }
    }
  }
?>

<div class="mb-3">
  <h1 class="page-title">Direktori Alumni</h1>
  <div class="text-muted small">Data kelulusan, pekerjaan saat ini, serta kontak dan email alumni</div>
</div>

<?php if ($this->session->flashdata('sukses')): ?>
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3" role="alert">
    <strong>Berhasil!</strong> <?= htmlspecialchars($this->session->flashdata('sukses')); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<div class="filter-row">
  <input type="text" id="cariAlumni" class="search-box" placeholder="Cari nama, angkatan, atau pekerjaan...">
  <div class="stat-chip">
    Total: <?= $total_alumni; ?> Alumni &bull; Kontak Aktif: <?= $kontak_aktif; ?>
  </div>
</div>

<div class="data-panel">
  <div class="table-responsive">
    <table class="table align-middle mb-0" id="tabelAlumni">
      <thead>
        <tr>
          <th class="text-center" style="width: 55px;">No</th>
          <th>Nama Alumni</th>
          <th class="text-center">Tahun Masuk</th>
          <th class="text-center">Tahun Lulus</th>
          <th>Pekerjaan Saat Ini</th>
          <th>Kontak (No. HP / WA)</th>
          <th>Email</th>
          <th class="text-center" style="width: 145px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($alumni)): ?>
          <?php $no = 1; foreach ($alumni as $row): ?>
            <?php
              $id_alumni = isset($row->id) ? $row->id : (isset($row->id_alumni) ? $row->id_alumni : '');
              $no_hp_val = isset($row->no_hp) ? $row->no_hp : '';
              $email_val = isset($row->email) ? $row->email : '';

              $wa = preg_replace('/[^0-9]/', '', $no_hp_val);
              if (substr($wa, 0, 1) === '0') {
                  $wa = '62' . substr($wa, 1);
              }
            ?>
            <tr>
              <td class="text-center"><?= $no++; ?></td>
              <td class="fw-semibold"><?= htmlspecialchars($row->nama); ?></td>
              <td class="text-center"><?= htmlspecialchars($row->tahun_masuk); ?></td>
              <td class="text-center">
                <span class="badge-tahun"><?= htmlspecialchars($row->tahun_lulus); ?></span>
              </td>
              <td><?= htmlspecialchars($row->pekerjaan); ?></td>
              <td>
                <?php if (!empty($no_hp_val)): ?>
                  <div class="d-flex align-items-center justify-content-between gap-2">
                    <span><?= htmlspecialchars($no_hp_val); ?></span>
                    <?php if (!empty($wa)): ?>
                      <a href="https://wa.me/<?= $wa; ?>" target="_blank" class="wa-tag">WA</a>
                    <?php endif; ?>
                  </div>
                <?php else: ?>
                  <span class="text-muted">&mdash;</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if (!empty($email_val)): ?>
                  <a href="mailto:<?= htmlspecialchars($email_val); ?>" style="color: var(--slate-teal); text-decoration: underline;">
                    <?= htmlspecialchars($email_val); ?>
                  </a>
                <?php else: ?>
                  <span class="text-muted">&mdash;</span>
                <?php endif; ?>
              </td>
              <td class="text-center">
                <a href="http://localhost/alumni/index.php/alumni/edit/<?= $id_alumni; ?>" class="btn btn-edit-ochre btn-sm py-0 px-2">Edit</a>
                <a href="http://localhost/alumni/index.php/alumni/hapus/<?= $id_alumni; ?>"
                   class="btn btn-danger btn-sm py-0 px-2"
                   onclick="return confirm('Yakin ingin menghapus data ini?');">
                  Hapus
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="8" class="text-center text-muted py-4">Belum ada data alumni.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
  document.getElementById('cariAlumni').addEventListener('keyup', function () {
    const keyword = this.value.toLowerCase();
    const rows = document.querySelectorAll('#tabelAlumni tbody tr');

    rows.forEach(row => {
      const text = row.textContent.toLowerCase();
      row.style.display = text.includes(keyword) ? '' : 'none';
    });
  });
</script>