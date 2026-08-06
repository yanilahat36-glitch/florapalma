<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Welcome Banner -->
<div class="card-glass p-4 mb-4 position-relative overflow-hidden" style="background: linear-gradient(135deg, rgba(253, 242, 248, 0.95) 0%, rgba(255, 247, 237, 0.95) 100%);">
  <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 relative-z">
    <div>
      <span class="badge badge-rose mb-2"><i class="fa-solid fa-sparkles me-1"></i> Dashboard FloraPalma</span>
      <h3 class="fw-bold brand-font text-dark mb-1">Halo, <?= esc($user_name ?? 'Administrator') ?>! 🌸</h3>
      <p class="text-muted m-0" style="font-size: 14px;">Berikut ringkasan statistik perkebunan sawit & hasil panen Anda hari ini.</p>
    </div>
    <div>
      <a href="<?= base_url('panen/create') ?>" class="btn btn-rose text-nowrap">
        <i class="fa-solid fa-plus me-1"></i> Catat Hasil Panen
      </a>
    </div>
  </div>
</div>

<!-- 3 Stat Cards Utama (Tugas 1 Requirement) -->
<div class="row g-4 mb-4">
  <!-- Stat 1: Total Kebun -->
  <div class="col-12 col-sm-6 col-xl-4">
    <div class="card-glass p-4 d-flex align-items-center justify-content-between">
      <div>
        <span class="text-muted text-uppercase fw-semibold" style="font-size: 12px; letter-spacing: 0.5px;">Total Kebun</span>
        <h2 class="fw-bold brand-font my-1" style="color: #be185d;"><?= number_format($total_kebun) ?> <span style="font-size: 16px; font-weight: normal; color: #64748b;">Lokasi</span></h2>
        <small class="text-success"><i class="fa-solid fa-square-check me-1"></i> Kebun Aktif Terdaftar</small>
      </div>
      <div class="stat-card-icon stat-icon-rose">
        <i class="fa-solid fa-tree"></i>
      </div>
    </div>
  </div>

  <!-- Stat 2: Total Luas Lahan -->
  <div class="col-12 col-sm-6 col-xl-4">
    <div class="card-glass p-4 d-flex align-items-center justify-content-between">
      <div>
        <span class="text-muted text-uppercase fw-semibold" style="font-size: 12px; letter-spacing: 0.5px;">Total Luas Lahan</span>
        <h2 class="fw-bold brand-font my-1" style="color: #047857;"><?= number_format($total_luas_lahan, 2) ?> <span style="font-size: 16px; font-weight: normal; color: #64748b;">Ha</span></h2>
        <small class="text-muted"><i class="fa-solid fa-map-location-dot me-1 text-emerald"></i> Hektar Lahan Terkelola</small>
      </div>
      <div class="stat-card-icon stat-icon-emerald">
        <i class="fa-solid fa-vector-square"></i>
      </div>
    </div>
  </div>

  <!-- Stat 3: Total Produksi Bulan Ini -->
  <div class="col-12 col-sm-12 col-xl-4">
    <div class="card-glass p-4 d-flex align-items-center justify-content-between">
      <div>
        <span class="text-muted text-uppercase fw-semibold" style="font-size: 12px; letter-spacing: 0.5px;">Produksi Bulan Ini</span>
        <h2 class="fw-bold brand-font my-1" style="color: #b45309;"><?= number_format($total_produksi_bulan, 2) ?> <span style="font-size: 16px; font-weight: normal; color: #64748b;">Kg</span></h2>
        <small class="text-warning"><i class="fa-solid fa-weight-hanging me-1"></i> Total Tonase Panen</small>
      </div>
      <div class="stat-card-icon stat-icon-gold">
        <i class="fa-solid fa-scale-balanced"></i>
      </div>
    </div>
  </div>
</div>

<!-- Section Grafik Hasil Panen (Tugas 1 Requirement) & Table Terkini -->
<div class="row g-4 mb-4">
  <!-- Grafik Panen -->
  <div class="col-12 col-lg-7">
    <div class="card-glass p-4 h-100">
      <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
          <h5 class="fw-bold brand-font m-0" style="color: #0f172a;"><i class="fa-solid fa-chart-line text-pink me-2"></i> Grafik Hasil Panen Sawit</h5>
          <small class="text-muted">Tren volume hasil panen (Kg) berdasarkan tanggal panen</small>
        </div>
        <span class="badge badge-rose">Trend Update</span>
      </div>

      <div style="position: relative; height: 280px; width: 100%;">
        <canvas id="harvestChart"></canvas>
      </div>
    </div>
  </div>

  <!-- Quick Info & Action Panel -->
  <div class="col-12 col-lg-5">
    <div class="card-glass p-4 h-100">
      <h5 class="fw-bold brand-font mb-3" style="color: #0f172a;"><i class="fa-solid fa-rocket me-2 text-pink"></i> Akses Cepat Modul</h5>
      
      <div class="d-flex flex-column gap-3">
        <a href="<?= base_url('kebun') ?>" class="p-3 rounded-4 border text-decoration-none d-flex align-items-center justify-content-between transition-all" style="background: #ffffff; border-color: #fbcfe8 !important;">
          <div class="d-flex align-items-center gap-3">
            <div class="p-2 rounded-3" style="background: #fce7f3; color: #be185d;">
              <i class="fa-solid fa-seedling fs-5"></i>
            </div>
            <div>
              <h6 class="m-0 fw-bold text-dark">Data Kebun Sawit</h6>
              <small class="text-muted">Kelola lokasi, luas, & tahun tanam</small>
            </div>
          </div>
          <i class="fa-solid fa-chevron-right text-muted"></i>
        </a>

        <a href="<?= base_url('blok') ?>" class="p-3 rounded-4 border text-decoration-none d-flex align-items-center justify-content-between transition-all" style="background: #ffffff; border-color: #fbcfe8 !important;">
          <div class="d-flex align-items-center gap-3">
            <div class="p-2 rounded-3" style="background: #d1fae5; color: #047857;">
              <i class="fa-solid fa-cubes fs-5"></i>
            </div>
            <div>
              <h6 class="m-0 fw-bold text-dark">Data Blok Kebun</h6>
              <small class="text-muted">Kelola kode blok, pohon & status</small>
            </div>
          </div>
          <i class="fa-solid fa-chevron-right text-muted"></i>
        </a>

        <a href="<?= base_url('panen') ?>" class="p-3 rounded-4 border text-decoration-none d-flex align-items-center justify-content-between transition-all" style="background: #ffffff; border-color: #fbcfe8 !important;">
          <div class="d-flex align-items-center gap-3">
            <div class="p-2 rounded-3" style="background: #fef3c7; color: #b45309;">
              <i class="fa-solid fa-basket-shopping fs-5"></i>
            </div>
            <div>
              <h6 class="m-0 fw-bold text-dark">Data Hasil Panen</h6>
              <small class="text-muted">Catat & rekap tonase panen harian</small>
            </div>
          </div>
          <i class="fa-solid fa-chevron-right text-muted"></i>
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Tabel Record Panen Terkini -->
<div class="card-glass p-4 mb-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h5 class="fw-bold brand-font m-0" style="color: #0f172a;"><i class="fa-solid fa-clock-rotate-left me-2 text-pink"></i> Catatan Panen Terbaru</h5>
    <a href="<?= base_url('panen') ?>" class="btn btn-soft-pink text-nowrap" style="font-size: 13px;">Lihat Semua <i class="fa-solid fa-arrow-right ms-1"></i></a>
  </div>

  <div class="table-responsive">
    <table class="table-flora align-middle">
      <thead>
        <tr>
          <th>Tanggal Panen</th>
          <th>Nama Kebun</th>
          <th>Kode / Blok</th>
          <th>Jumlah Panen (Kg)</th>
          <th>Janjang</th>
          <th>Catatan</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($recent_harvests)) : ?>
          <?php foreach ($recent_harvests as $row) : ?>
            <tr>
              <td class="fw-bold" style="color: #be185d;">
                <i class="fa-regular fa-calendar me-1"></i> <?= date('d M Y', strtotime($row['harvest_date'])) ?>
              </td>
              <td class="fw-semibold"><?= esc($row['farm_name'] ?? 'N/A') ?></td>
              <td>
                <span class="badge badge-rose"><?= esc($row['zone_code'] ?? '-') ?></span>
                <span class="ms-1"><?= esc($row['zone_name'] ?? '') ?></span>
              </td>
              <td class="fw-bold" style="color: #047857;"><?= number_format($row['weight_harvested_kg'], 2) ?> Kg</td>
              <td><?= number_format($row['bunches_harvested'] ?? 0) ?> Janjang</td>
              <td class="text-muted" style="font-size: 13px;"><?= esc($row['notes'] ?? '-') ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else : ?>
          <tr>
            <td colspan="6" class="text-center py-4 text-muted">Belum ada data hasil panen tercatat.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('harvestChart').getContext('2d');
    
    const labels = <?= $chart_labels ?>;
    const dataValues = <?= $chart_values ?>;

    // Gradient background for chart
    const gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(236, 72, 153, 0.4)');
    gradient.addColorStop(1, 'rgba(236, 72, 153, 0.0)');

    new Chart(ctx, {
      type: 'line',
      data: {
        labels: labels,
        datasets: [{
          label: 'Jumlah Hasil Panen (Kg)',
          data: dataValues,
          borderColor: '#ec4899',
          borderWidth: 3,
          backgroundColor: gradient,
          fill: true,
          tension: 0.4,
          pointBackgroundColor: '#be185d',
          pointBorderColor: '#ffffff',
          pointBorderWidth: 2,
          pointRadius: 5,
          pointHoverRadius: 7
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: true,
            position: 'top',
            labels: {
              font: { family: 'Plus Jakarta Sans', size: 12, weight: 'bold' },
              color: '#475569'
            }
          },
          tooltip: {
            backgroundColor: '#0f172a',
            padding: 12,
            cornerRadius: 10,
            titleFont: { family: 'Plus Jakarta Sans', size: 13, weight: 'bold' },
            bodyFont: { family: 'Plus Jakarta Sans', size: 12 },
            callbacks: {
              label: function(context) {
                return ' Panen: ' + context.parsed.y.toLocaleString('id-ID') + ' Kg';
              }
            }
          }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { font: { family: 'Plus Jakarta Sans', size: 11 }, color: '#64748b' }
          },
          y: {
            grid: { color: 'rgba(251, 207, 232, 0.4)', borderDash: [4, 4] },
            ticks: {
              font: { family: 'Plus Jakarta Sans', size: 11 },
              color: '#64748b',
              callback: function(value) {
                return value.toLocaleString('id-ID') + ' kg';
              }
            }
          }
        }
      }
    });
  });
</script>
<?= $this->endSection() ?>
