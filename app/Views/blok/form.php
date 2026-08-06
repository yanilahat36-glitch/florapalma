<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="mb-4">
  <a href="<?= base_url('blok') ?>" class="btn btn-soft-pink btn-sm mb-2"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Data Blok</a>
  <h4 class="fw-bold brand-font m-0" style="color: #0f172a;"><?= esc($title) ?></h4>
</div>

<div class="card-glass p-4" style="max-width: 680px;">
  <form action="<?= $blok ? base_url('blok/update/' . $blok['id']) : base_url('blok/store') ?>" method="POST">
    <?= csrf_field() ?>

    <div class="mb-3">
      <label for="farm_id" class="form-label fw-semibold" style="font-size: 13px;">Pilih Kebun Induk <span class="text-danger">*</span></label>
      <select class="form-select form-select-flora" id="farm_id" name="farm_id" required>
        <option value="">-- Pilih Kebun --</option>
        <?php foreach ($kebun as $k) : ?>
          <option value="<?= $k['id'] ?>" <?= (isset($blok['farm_id']) && $blok['farm_id'] == $k['id']) ? 'selected' : '' ?>>
            <?= esc($k['name']) ?> (<?= esc($k['location']) ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label for="zone_code" class="form-label fw-semibold" style="font-size: 13px;">Kode Blok <span class="text-danger">*</span></label>
        <input type="text" class="form-control form-control-flora" id="zone_code" name="zone_code" value="<?= old('zone_code', $blok['zone_code'] ?? '') ?>" placeholder="Contoh: BLK-A1" required>
      </div>

      <div class="col-md-6 mb-3">
        <label for="name" class="form-label fw-semibold" style="font-size: 13px;">Nama Blok Kebun <span class="text-danger">*</span></label>
        <input type="text" class="form-control form-control-flora" id="name" name="name" value="<?= old('name', $blok['name'] ?? '') ?>" placeholder="Contoh: Blok Mawar Barat" required>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label for="area_hectares" class="form-label fw-semibold" style="font-size: 13px;">Luas Blok (Hektar / Ha) <span class="text-danger">*</span></label>
        <input type="number" step="0.01" class="form-control form-control-flora" id="area_hectares" name="area_hectares" value="<?= old('area_hectares', $blok['area_hectares'] ?? '') ?>" placeholder="Contoh: 120.00" required>
      </div>

      <div class="col-md-6 mb-3">
        <label for="tree_count" class="form-label fw-semibold" style="font-size: 13px;">Jumlah Pohon Sawit <span class="text-danger">*</span></label>
        <input type="number" class="form-control form-control-flora" id="tree_count" name="tree_count" value="<?= old('tree_count', $blok['tree_count'] ?? '') ?>" placeholder="Contoh: 16200" required>
      </div>
    </div>

    <div class="mb-4">
      <label for="status" class="form-label fw-semibold" style="font-size: 13px;">Status Blok Kebun</label>
      <select class="form-select form-select-flora" id="status" name="status">
        <option value="active" <?= (isset($blok['status']) && $blok['status'] == 'active') ? 'selected' : '' ?>>Aktif Produktif</option>
        <option value="replanting" <?= (isset($blok['status']) && $blok['status'] == 'replanting') ? 'selected' : '' ?>>Peremajaan (Replanting)</option>
        <option value="maintenance" <?= (isset($blok['status']) && $blok['status'] == 'maintenance') ? 'selected' : '' ?>>Perawatan Rutin</option>
      </select>
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-rose px-4">
        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Data Blok
      </button>
      <a href="<?= base_url('blok') ?>" class="btn btn-soft-pink px-4">Batal</a>
    </div>
  </form>
</div>

<?= $this->endSection() ?>
