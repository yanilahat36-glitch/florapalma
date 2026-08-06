<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="mb-4">
  <a href="<?= base_url('kebun') ?>" class="btn btn-soft-pink btn-sm mb-2"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Data Kebun</a>
  <h4 class="fw-bold brand-font m-0" style="color: #0f172a;"><?= esc($title) ?></h4>
</div>

<div class="card-glass p-4" style="max-width: 680px;">
  <form action="<?= $kebun ? base_url('kebun/update/' . $kebun['id']) : base_url('kebun/store') ?>" method="POST">
    <?= csrf_field() ?>

    <div class="mb-3">
      <label for="name" class="form-label fw-semibold" style="font-size: 13px;">Nama Kebun <span class="text-danger">*</span></label>
      <input type="text" class="form-control form-control-flora" id="name" name="name" value="<?= old('name', $kebun['name'] ?? '') ?>" placeholder="Contoh: Kebun Roselle Utama" required>
    </div>

    <div class="mb-3">
      <label for="location" class="form-label fw-semibold" style="font-size: 13px;">Lokasi Kebun <span class="text-danger">*</span></label>
      <input type="text" class="form-control form-control-flora" id="location" name="location" value="<?= old('location', $kebun['location'] ?? '') ?>" placeholder="Contoh: Kampar, Riau" required>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label for="area_hectares" class="form-label fw-semibold" style="font-size: 13px;">Luas Lahan (Hektar / Ha) <span class="text-danger">*</span></label>
        <input type="number" step="0.01" class="form-control form-control-flora" id="area_hectares" name="area_hectares" value="<?= old('area_hectares', $kebun['area_hectares'] ?? '') ?>" placeholder="Contoh: 150.50" required>
      </div>

      <div class="col-md-6 mb-3">
        <label for="tahun_tanam" class="form-label fw-semibold" style="font-size: 13px;">Tahun Tanam / Berdiri</label>
        <?php 
          $tahunDef = !empty($kebun['established_date']) ? date('Y', strtotime($kebun['established_date'])) : date('Y');
        ?>
        <input type="number" min="1970" max="2099" class="form-control form-control-flora" id="tahun_tanam" name="tahun_tanam" value="<?= old('tahun_tanam', $tahunDef) ?>" placeholder="Contoh: 2020">
      </div>
    </div>

    <div class="mb-3">
      <label for="status" class="form-label fw-semibold" style="font-size: 13px;">Status Kebun</label>
      <select class="form-select form-select-flora" id="status" name="status">
        <option value="active" <?= (isset($kebun['status']) && $kebun['status'] == 'active') ? 'selected' : '' ?>>Aktif Operasional</option>
        <option value="inactive" <?= (isset($kebun['status']) && $kebun['status'] == 'inactive') ? 'selected' : '' ?>>Non-Aktif / Replanting</option>
      </select>
    </div>

    <div class="mb-4">
      <label for="notes" class="form-label fw-semibold" style="font-size: 13px;">Keterangan Kebun</label>
      <textarea class="form-control form-control-flora" id="notes" name="notes" rows="3" placeholder="Catatan opsional mengenai kebun ini..."><?= old('notes', $kebun['notes'] ?? '') ?></textarea>
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-rose px-4">
        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Data Kebun
      </button>
      <a href="<?= base_url('kebun') ?>" class="btn btn-soft-pink px-4">Batal</a>
    </div>
  </form>
</div>

<?= $this->endSection() ?>
