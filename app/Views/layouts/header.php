<header class="flora-navbar">
  <div class="d-flex align-items-center gap-3">
    <!-- Mobile Toggle Button -->
    <button class="btn btn-soft-pink d-lg-none" id="mobileSidebarToggle">
      <i class="fa-solid fa-bars"></i>
    </button>
    <div>
      <h5 class="m-0 fw-bold brand-font" style="color: #0f172a;"><?= esc($title ?? 'Dashboard') ?></h5>
      <small class="text-muted" style="font-size: 12px;">Selamat datang di Sistem Informasi Kebun FloraPalma</small>
    </div>
  </div>

  <div class="d-flex align-items-center gap-3">
    <!-- Search Bar -->
    <div class="d-none d-md-flex align-items-center px-3 py-1 bg-white rounded-4 border" style="border-color: #fbcfe8 !important;">
      <i class="fa-solid fa-magnifying-glass text-muted me-2" style="font-size: 13px;"></i>
      <input type="text" class="form-control border-0 p-1 shadow-none" placeholder="Cari data..." style="font-size: 13px; width: 160px; background: transparent;">
    </div>

    <!-- User Profile Dropdown -->
    <div class="dropdown">
      <button class="btn p-0 d-flex align-items-center gap-2 border-0 bg-transparent" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <div class="user-avatar-badge">
          <?= strtoupper(substr(session()->get('user_name') ?? 'A', 0, 1)) ?>
        </div>
        <div class="text-start d-none d-sm-block">
          <span class="d-block fw-bold" style="font-size: 13px; color: #0f172a;"><?= esc(session()->get('user_name') ?? 'Administrator') ?></span>
          <small class="text-muted d-block" style="font-size: 11px; margin-top: -2px;">Staff Kebun</small>
        </div>
        <i class="fa-solid fa-chevron-down text-muted ms-1" style="font-size: 11px;"></i>
      </button>
      <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-4 mt-2" style="background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); min-width: 200px;">
        <li class="px-3 py-2 border-bottom mb-1">
          <span class="fw-bold d-block" style="font-size: 13px; color: #be185d;"><?= esc(session()->get('user_name') ?? 'Administrator') ?></span>
          <small class="text-muted d-block" style="font-size: 11px;"><?= esc(session()->get('user_email') ?? 'admin@florapalma.com') ?></small>
        </li>
        <li><a class="dropdown-menu-item dropdown-item rounded-3 py-2" href="<?= base_url('dashboard') ?>"><i class="fa-solid fa-sliders me-2 text-pink"></i> Dashboard</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-menu-item dropdown-item rounded-3 py-2 text-danger" href="<?= base_url('auth/logout') ?>"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a></li>
      </ul>
    </div>
  </div>
</header>
