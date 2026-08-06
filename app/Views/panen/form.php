<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="mb-4">
  <a href="<?= base_url('panen') ?>" class="btn btn-soft-pink btn-sm mb-2"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Data Panen</a>
  <h4 class="fw-bold brand-font m-0" style="color: #0f172a;"><?= esc($title) ?></h4>
</div>

<div class="card-glass p-4" style="max-width: 680px;">
  <form action="<?= $panen ? base_url('panen/update/' . $panen['id']) : base_url('panen/store') ?>" method="POST">
    <?= csrf_field() ?>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label for="farm_id" class="form-label fw-semibold" style="font-size: 13px;">Pilih Kebun Induk <span class="text-danger">*</span></label>
        <select class="form-select form-select-flora" id="farm_id" name="farm_id" required>
          <option value="">-- Pilih Kebun --</option>
          <?php foreach ($kebun as $k) : ?>
            <option value="<?= $k['id'] ?>" <?= (isset($panen['farm_id']) && $panen['farm_id'] == $k['id']) ? 'selected' : '' ?>>
              <?= esc($k['name']) ?> (<?= esc($k['location']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-6 mb-3">
        <label for="zone_id" class="form-label fw-semibold" style="font-size: 13px;">Pilih Blok Kebun <span class="text-danger">*</span></label>
        <select class="form-select form-select-flora" id="zone_id" name="zone_id" required>
          <option value="">-- Pilih Blok --</option>
          <?php foreach ($blok as $b) : ?>
            <option value="<?= $b['id'] ?>" data-farm="<?= $b['farm_id'] ?>" <?= (isset($panen['zone_id']) && $panen['zone_id'] == $b['id']) ? 'selected' : '' ?>>
              <?= esc($b['zone_code']) ?> - <?= esc($b['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label for="harvest_date" class="form-label fw-semibold" style="font-size: 13px;">Tanggal Panen <span class="text-danger">*</span></label>
        <input type="date" class="form-control form-control-flora" id="harvest_date" name="harvest_date" value="<?= old('harvest_date', $panen['harvest_date'] ?? date('Y-m-d')) ?>" required>
      </div>

      <div class="col-md-6 mb-3">
        <label for="weight_harvested_kg" class="form-label fw-semibold" style="font-size: 13px;">Jumlah Hasil Panen (Kg) <span class="text-danger">*</span></label>
        <input type="number" step="0.01" class="form-control form-control-flora" id="weight_harvested_kg" name="weight_harvested_kg" value="<?= old('weight_harvested_kg', $panen['weight_harvested_kg'] ?? '') ?>" placeholder="Contoh: 14500.50" required>
      </div>
    </div>

    <div class="mb-3">
      <label for="bunches_harvested" class="form-label fw-semibold" style="font-size: 13px;">Jumlah Janjang (TBS)</label>
      <input type="number" class="form-control form-control-flora" id="bunches_harvested" name="bunches_harvested" value="<?= old('bunches_harvested', $panen['bunches_harvested'] ?? '') ?>" placeholder="Contoh: 725">
    </div>

    <div class="mb-4">
      <label for="notes" class="form-label fw-semibold" style="font-size: 13px;">Catatan Lapangan</label>
      <textarea class="form-control form-control-flora" id="notes" name="notes" rows="3" placeholder="Kualitas buah, cuaca, atau catatan opsional..."><?= old('notes', $panen['notes'] ?? '') ?></textarea>
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-rose px-4">
        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Catatan Panen
      </button>
      <a href="<?= base_url('panen') ?>" class="btn btn-soft-pink px-4">Batal</a>
    </div>
  </form>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const farmSelect = document.getElementById('farm_id');
    const zoneSelect = document.getElementById('zone_id');
    const zoneOptions = Array.from(zoneSelect.querySelectorAll('option'));

    function filterBlok() {
      const selectedFarmId = farmSelect.value;
      
      zoneOptions.forEach(option => {
        if (!option.value) return; // Keep default placeholder
        const farmId = option.getAttribute('data-farm');
        if (!selectedFarmId || farmId === selectedFarmId) {
          option.style.display = '';
        } else {
          option.style.display = 'none';
        }
      });

      // If current selected option is hidden, reset selection
      const currentSelected = zoneSelect.options[zoneSelect.selectedIndex];
      if (currentSelected && currentSelected.style.display === 'none') {
        zoneSelect.value = '';
      }
    }

    farmSelect.addEventListener('change', filterBlok);
    filterBlok(); // Run initial filter
  });
</script>
<?= $this->endSection() ?>
