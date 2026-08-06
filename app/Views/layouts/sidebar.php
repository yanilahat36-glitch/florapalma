<aside class="flora-sidebar" id="floraSidebar">
  <!-- Brand Logo & Header -->
  <div class="flora-brand">
    <div class="flora-logo-icon">
      <i class="fa-solid fa-spa"></i>
    </div>
    <div>
      <h5 class="m-0 fw-bold brand-font" style="color: #be185d; font-size: 19px;">FloraPalma</h5>
      <span class="badge badge-rose" style="font-size: 10px; padding: 2px 8px;">Plantation System</span>
    </div>
  </div>

  <!-- Menu Navigasi -->
  <div class="mt-4">
    <div class="px-4 mb-2 text-uppercase fw-bold" style="font-size: 11px; color: #94a3b8; letter-spacing: 1px;">
      Menu Utama
    </div>

    <!-- Dashboard -->
    <a href="<?= base_url('dashboard') ?>" class="nav-link-flora <?= (uri_string() == 'dashboard' || uri_string() == '') ? 'active' : '' ?>">
      <i class="fa-solid fa-chart-pie"></i>
      <span>Dashboard</span>
    </a>

    <!-- Data Kebun -->
    <a href="<?= base_url('kebun') ?>" class="nav-link-flora <?= (strpos(uri_string(), 'kebun') === 0) ? 'active' : '' ?>">
      <i class="fa-solid fa-seedling"></i>
      <span>Data Kebun</span>
    </a>

    <!-- Data Blok Kebun -->
    <a href="<?= base_url('blok') ?>" class="nav-link-flora <?= (strpos(uri_string(), 'blok') === 0) ? 'active' : '' ?>">
      <i class="fa-solid fa-cubes"></i>
      <span>Data Blok Kebun</span>
    </a>

    <!-- Data Hasil Panen -->
    <a href="<?= base_url('panen') ?>" class="nav-link-flora <?= (strpos(uri_string(), 'panen') === 0) ? 'active' : '' ?>">
      <i class="fa-solid fa-basket-shopping"></i>
      <span>Data Hasil Panen</span>
    </a>

    <div class="px-4 mt-4 mb-2 text-uppercase fw-bold" style="font-size: 11px; color: #94a3b8; letter-spacing: 1px;">
      Pengaturan & Akses
    </div>

    <!-- Logout -->
    <a href="<?= base_url('auth/logout') ?>" class="nav-link-flora text-danger">
      <i class="fa-solid fa-right-from-bracket text-danger"></i>
      <span>Keluar (Logout)</span>
    </a>
  </div>

  <!-- Cute Footer Card inside Sidebar -->
  <div class="position-absolute bottom-0 start-0 end-0 p-3">
    <div class="p-3 rounded-4" style="background: linear-gradient(135deg, #fce7f3 0%, #fff7ed 100%); border: 1px solid #fbcfe8;">
      <div class="d-flex align-items-center gap-2">
        <span class="fs-4">🌸</span>
        <div>
          <h6 class="m-0 fw-bold" style="color: #9d174d; font-size: 13px;">FloraPalma v2.0</h6>
          <small class="text-muted" style="font-size: 11px;">TIF 2B Project Edition</small>
        </div>
      </div>
    </div>
  </div>
</aside>
