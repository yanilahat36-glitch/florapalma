<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
  <div>
    <h4 class="fw-bold brand-font m-0" style="color: #0f172a;"><i class="fa-solid fa-tree text-pink me-2"></i> Data Kebun Sawit</h4>
    <small class="text-muted">Kelola lokasi perkebunan, total luas hektar, dan tahun tanam</small>
  </div>
  <div class="d-flex gap-2">
    <div class="position-relative">
      <input type="text" id="kebunSearch" class="form-control form-control-flora ps-5" placeholder="Cari kebun..." style="font-size: 13px; min-width: 200px;">
      <i class="fa-solid fa-magnifying-glass position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 13px;"></i>
    </div>
    <a href="<?= base_url('kebun/create') ?>" class="btn btn-rose text-nowrap">
      <i class="fa-solid fa-plus me-1"></i> Kebun Baru
    </a>
  </div>
</div>

<div class="card-glass p-4 mb-4">
  <div class="table-responsive">
    <table class="table-flora align-middle" id="kebunTable">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Kebun</th>
          <th>Lokasi</th>
          <th>Luas Lahan (Ha)</th>
          <th>Tahun Tanam</th>
          <th>Keterangan</th>
          <th>Status</th>
          <th class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($kebun)) : ?>
          <?php $no = 1; foreach ($kebun as $item) : ?>
            <tr>
              <td class="fw-bold text-muted"><?= $no++ ?></td>
              <td class="fw-bold" style="color: #be185d; font-size: 15px;">
                <i class="fa-solid fa-seedling me-2 text-pink"></i> <?= esc($item['name']) ?>
              </td>
              <td><i class="fa-solid fa-location-dot me-1 text-muted"></i> <?= esc($item['location']) ?></td>
              <td class="fw-bold" style="color: #047857;"><?= number_format($item['area_hectares'], 2) ?> Ha</td>
              <td>
                <span class="badge badge-gold">
                  <?= !empty($item['established_date']) ? date('Y', strtotime($item['established_date'])) : '-' ?>
                </span>
              </td>
              <td class="text-muted" style="font-size: 13px; max-width: 200px;"><?= esc($item['notes'] ?? '-') ?></td>
              <td>
                <?php if ($item['status'] == 'active') : ?>
                  <span class="badge badge-emerald"><i class="fa-solid fa-circle-check me-1"></i> Aktif</span>
                <?php else : ?>
                  <span class="badge badge-rose"><i class="fa-solid fa-circle-pause me-1"></i> Non-Aktif</span>
                <?php endif; ?>
              </td>
              <td class="text-center text-nowrap">
                <a href="<?= base_url('kebun/edit/' . $item['id']) ?>" class="btn btn-soft-pink btn-sm me-1" title="Edit Kebun">
                  <i class="fa-solid fa-pen-to-square"></i> Edit
                </a>
                <a href="<?= base_url('kebun/delete/' . $item['id']) ?>" class="btn btn-outline-danger btn-sm rounded-3" title="Hapus Kebun" onclick="return confirm('Apakah Anda yakin ingin menghapus data kebun ini?')">
                  <i class="fa-solid fa-trash"></i> Hapus
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else : ?>
          <tr>
            <td colspan="8" class="text-center py-4 text-muted">Belum ada data kebun. Silakan tambah data kebun baru.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  document.getElementById('kebunSearch')?.addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#kebunTable tbody tr');
    rows.forEach(row => {
      const text = row.textContent.toLowerCase();
      row.style.display = text.includes(filter) ? '' : 'none';
    });
  });
</script>
<?= $this->endSection() ?>
