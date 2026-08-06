<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
  <div>
    <h4 class="fw-bold brand-font m-0" style="color: #0f172a;"><i class="fa-solid fa-cubes text-pink me-2"></i> Data Blok Kebun</h4>
    <small class="text-muted">Kelola kode blok, nama blok, luas hektar, populasi pohon, dan status blok</small>
  </div>
  <div class="d-flex gap-2">
    <div class="position-relative">
      <input type="text" id="blokSearch" class="form-control form-control-flora ps-5" placeholder="Cari blok..." style="font-size: 13px; min-width: 200px;">
      <i class="fa-solid fa-magnifying-glass position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 13px;"></i>
    </div>
    <a href="<?= base_url('blok/create') ?>" class="btn btn-rose text-nowrap">
      <i class="fa-solid fa-plus me-1"></i> Blok Baru
    </a>
  </div>
</div>

<div class="card-glass p-4 mb-4">
  <div class="table-responsive">
    <table class="table-flora align-middle" id="blokTable">
      <thead>
        <tr>
          <th>No</th>
          <th>Kode Blok</th>
          <th>Nama Blok</th>
          <th>Kebun Utama</th>
          <th>Luas Blok (Ha)</th>
          <th>Jumlah Pohon</th>
          <th>Status Blok</th>
          <th class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($blok)) : ?>
          <?php $no = 1; foreach ($blok as $item) : ?>
            <tr>
              <td class="fw-bold text-muted"><?= $no++ ?></td>
              <td>
                <span class="badge badge-rose fs-6" style="padding: 6px 12px;"><?= esc($item['zone_code']) ?></span>
              </td>
              <td class="fw-bold" style="color: #be185d;"><?= esc($item['name']) ?></td>
              <td class="fw-semibold text-dark">
                <i class="fa-solid fa-tree me-1 text-emerald"></i> <?= esc($item['farm_name'] ?? 'N/A') ?>
              </td>
              <td class="fw-bold" style="color: #047857;"><?= number_format($item['area_hectares'], 2) ?> Ha</td>
              <td class="fw-bold" style="color: #b45309;">
                <i class="fa-solid fa-seedling me-1"></i> <?= number_format($item['tree_count']) ?> Pohon
              </td>
              <td>
                <?php 
                  $status = strtolower($item['status']);
                  if ($status == 'active') : 
                ?>
                  <span class="badge badge-emerald"><i class="fa-solid fa-circle-check me-1"></i> Aktif Produktif</span>
                <?php elseif ($status == 'replanting') : ?>
                  <span class="badge badge-gold"><i class="fa-solid fa-arrows-rotate me-1"></i> Peremajaan</span>
                <?php else : ?>
                  <span class="badge badge-rose"><i class="fa-solid fa-wrench me-1"></i> Perawatan</span>
                <?php endif; ?>
              </td>
              <td class="text-center text-nowrap">
                <a href="<?= base_url('blok/edit/' . $item['id']) ?>" class="btn btn-soft-pink btn-sm me-1" title="Edit Blok">
                  <i class="fa-solid fa-pen-to-square"></i> Edit
                </a>
                <a href="<?= base_url('blok/delete/' . $item['id']) ?>" class="btn btn-outline-danger btn-sm rounded-3" title="Hapus Blok" onclick="return confirm('Apakah Anda yakin ingin menghapus data blok ini?')">
                  <i class="fa-solid fa-trash"></i> Hapus
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else : ?>
          <tr>
            <td colspan="8" class="text-center py-4 text-muted">Belum ada data blok kebun. Silakan tambah data blok baru.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  document.getElementById('blokSearch')?.addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#blokTable tbody tr');
    rows.forEach(row => {
      const text = row.textContent.toLowerCase();
      row.style.display = text.includes(filter) ? '' : 'none';
    });
  });
</script>
<?= $this->endSection() ?>
