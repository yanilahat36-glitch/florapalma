<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - FloraPalma Plantation Manager</title>
  
  <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🌸</text></svg>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link rel="stylesheet" href="<?= base_url('css/florapalma.css') ?>">
  
  <style>
    body {
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      background: linear-gradient(135deg, #fff5f8 0%, #fdf2f8 35%, #fff7ed 70%, #f0fdf4 100%);
      padding: 20px;
    }
    .login-card {
      max-width: 440px;
      width: 100%;
      border-radius: 28px;
      padding: 40px 35px;
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(251, 207, 232, 0.8);
      box-shadow: 0 20px 40px -15px rgba(236, 72, 153, 0.15);
    }
  </style>
</head>
<body>

  <div class="login-card">
    <div class="text-center mb-4">
      <div class="d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; border-radius: 22px; background: linear-gradient(135deg, #ec4899 0%, #f472b6 100%); color: #fff; font-size: 32px; box-shadow: 0 10px 25px rgba(236, 72, 153, 0.35);">
        <i class="fa-solid fa-spa"></i>
      </div>
      <h3 class="fw-bold brand-font" style="color: #be185d; margin-bottom: 4px;">FloraPalma</h3>
      <p class="text-muted" style="font-size: 13px;">Sistem Informasi Manajemen Kebun Sawit Modern</p>
    </div>

    <!-- Alert Notifications -->
    <?php if (session()->getFlashdata('error')) : ?>
      <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4 py-2 px-3" role="alert" style="background: #ffe4e6; color: #be123c; font-size: 13px;">
        <i class="fa-solid fa-circle-exclamation me-1"></i> <?= session()->getFlashdata('error') ?>
      </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')) : ?>
      <div class="alert alert-success border-0 rounded-4 shadow-sm mb-4 py-2 px-3" role="alert" style="background: #d1fae5; color: #047857; font-size: 13px;">
        <i class="fa-solid fa-circle-check me-1"></i> <?= session()->getFlashdata('success') ?>
      </div>
    <?php endif; ?>

    <form action="<?= base_url('auth/login') ?>" method="POST">
      <?= csrf_field() ?>

      <div class="mb-3">
        <label for="email" class="form-label fw-semibold" style="font-size: 13px; color: #475569;">Alamat Email</label>
        <div class="input-group">
          <span class="input-group-text bg-white border-end-0 rounded-start-4" style="border-color: rgba(251, 207, 232, 0.8); color: #ec4899;">
            <i class="fa-regular fa-envelope"></i>
          </span>
          <input type="email" class="form-control form-control-flora border-start-0 rounded-end-4" id="email" name="email" value="<?= old('email', 'admin@florapalma.com') ?>" placeholder="nama@domain.com" required style="font-size: 14px;">
        </div>
      </div>

      <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-1">
          <label for="password" class="form-label fw-semibold mb-0" style="font-size: 13px; color: #475569;">Kata Sandi</label>
        </div>
        <div class="input-group">
          <span class="input-group-text bg-white border-end-0 rounded-start-4" style="border-color: rgba(251, 207, 232, 0.8); color: #ec4899;">
            <i class="fa-solid fa-lock"></i>
          </span>
          <input type="password" class="form-control form-control-flora border-start-0 border-end-0" id="password" name="password" value="password123" placeholder="Masukkan kata sandi" required style="font-size: 14px;">
          <button class="btn btn-outline-light border border-start-0 rounded-end-4 text-muted bg-white" type="button" id="togglePassword" style="border-color: rgba(251, 207, 232, 0.8) !important;">
            <i class="fa-regular fa-eye" id="eyeIcon"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn btn-rose w-100 py-3 mb-3 text-uppercase fw-bold" style="letter-spacing: 0.5px; font-size: 14px;">
        Masuk ke Sistem <i class="fa-solid fa-arrow-right-to-bracket ms-2"></i>
      </button>
    </form>

    <!-- Pre-filled Credential Tip -->
    <div class="p-3 rounded-4 mt-2 text-center" style="background: #fdf2f8; border: 1px dashed #fbcfe8;">
      <small class="d-block text-muted" style="font-size: 11px;">Akun Demo Default:</small>
      <small class="fw-bold d-block" style="color: #be185d; font-size: 12px;">admin@florapalma.com | password123</small>
    </div>

    <div class="text-center mt-4">
      <span class="text-muted" style="font-size: 13px;">Belum punya akun?</span>
      <a href="<?= base_url('auth/register') ?>" class="fw-bold ms-1" style="color: #be185d; text-decoration: none;">Daftar Akun Baru</a>
    </div>
  </div>

  <script>
    document.getElementById('togglePassword')?.addEventListener('click', function() {
      const passwordInput = document.getElementById('password');
      const eyeIcon = document.getElementById('eyeIcon');
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
      } else {
        passwordInput.type = 'password';
        eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
      }
    });
  </script>
</body>
</html>
