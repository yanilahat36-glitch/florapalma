<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
  <div>
    <h4 class="fw-bold brand-font m-0" style="color: #0f172a;"><i class="fa-solid fa-basket-shopping text-pink me-2"></i> Data Hasil Panen Sawit</h4>
    <small class="text-muted">Rekapitulasi pencatatan hasil panen (Kg), lokasi kebun, blok, dan tanggal panen</small>
  </div>
  <div class="d-flex gap-2">
    <div class="position-relative">
      <input type="text" id="panenSearch" class="form-control form-control-flora ps-5" placeholder="Cari hasil panen..." style="font-size: 13px; min-width: 200px;">
      <i class="fa-solid fa-magnifying-glass position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 13px;"></i>
    </div>
    <a href="<?= base_url('panen/create') ?>" class="btn btn-rose text-nowrap">
      <i class="fa-solid fa-plus me-1"></i> Catat Panen Baru
    </a>
  </div>
</div>

<div class="card-glass p-4 mb-4">
  <div class="table-responsive">
    <table class="table-flora align-middle" id="panenTable">
      <thead>
        <tr>
          <th>No</th>
          <th>Tanggal Panen</th>
          <th>Nama Kebun</th>
          <th>Kode / Nama Blok</th>
          <th>Jumlah Panen (Kg)</th>
          <th>Janjang</th>
          <th>Keterangan</th>
          <th class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($panen)) : ?>
          <?php $no = 1; foreach ($panen as $item) : ?>
            <tr>
              <td class="fw-bold text-muted"><?= $no++ ?></td>
              <td class="fw-bold" style="color: #be185d;">
                <i class="fa-regular fa-calendar me-1"></i> <?= date('d M Y', strtotime($item['harvest_date'])) ?>
              </td>
              <td class="fw-semibold text-dark">
                <i class="fa-solid fa-tree me-1 text-emerald"></i> <?= esc($item['farm_name'] ?? 'N/A') ?>
              </td>
              <td>
                <span class="badge badge-rose me-1"><?= esc($item['zone_code'] ?? '-') ?></span>
                <span><?= esc($item['zone_name'] ?? '-') ?></span>
              </td>
              <td class="fw-bold fs-6" style="color: #047857;">
                <i class="fa-solid fa-weight-hanging me-1"></i> <?= number_format($item['weight_harvested_kg'], 2) ?> Kg
              </td>
              <td class="fw-semibold" style="color: #b45309;">
                <?= number_format($item['bunches_harvested'] ?? 0) ?> Janjang
              </td>
              <td class="text-muted" style="font-size: 13px; max-width: 200px;"><?= esc($item['notes'] ?? '-') ?></td>
              <td class="text-center text-nowrap">
                <a href="<?= base_url('panen/edit/' . $item['id']) ?>" class="btn btn-soft-pink btn-sm me-1" title="Edit Panen">
                  <i class="fa-solid fa-pen-to-square"></i> Edit
                </a>
                <a href="<?= base_url('panen/delete/' . $item['id']) ?>" class="btn btn-outline-danger btn-sm rounded-3" title="Hapus Panen" onclick="return confirm('Apakah Anda yakin ingin menghapus catatan hasil panen ini?')">
                  <i class="fa-solid fa-trash"></i> Hapus
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else : ?>
          <tr>
            <td colspan="8" class="text-center py-4 text-muted">Belum ada data hasil panen. Silakan tambah data hasil panen baru.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  document.getElementById('panenSearch')?.addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#panenTable tbody tr');
    rows.forEach(row => {
      const text = row.textContent.toLowerCase();
      row.style.display = text.includes(filter) ? '' : 'none';
    });
  });
</script>
<?= $this->endSection() ?>
