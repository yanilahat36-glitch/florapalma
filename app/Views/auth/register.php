<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun Baru - FloraPalma</title>
  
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
    .register-card {
      max-width: 480px;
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

  <div class="register-card">
    <div class="text-center mb-4">
      <div class="d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; border-radius: 20px; background: linear-gradient(135deg, #ec4899 0%, #f472b6 100%); color: #fff; font-size: 28px; box-shadow: 0 10px 25px rgba(236, 72, 153, 0.35);">
        <i class="fa-solid fa-user-plus"></i>
      </div>
      <h3 class="fw-bold brand-font" style="color: #be185d; margin-bottom: 4px;">Daftar Akun FloraPalma</h3>
      <p class="text-muted" style="font-size: 13px;">Buat akun staff perkebunan sawit baru</p>
    </div>

    <!-- Alert Notifications -->
    <?php if (session()->getFlashdata('error')) : ?>
      <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4 py-2 px-3" role="alert" style="background: #ffe4e6; color: #be123c; font-size: 13px;">
        <i class="fa-solid fa-circle-exclamation me-1"></i> <?= session()->getFlashdata('error') ?>
      </div>
    <?php endif; ?>

    <form action="<?= base_url('auth/register') ?>" method="POST">
      <?= csrf_field() ?>

      <div class="mb-3">
        <label for="name" class="form-label fw-semibold" style="font-size: 13px; color: #475569;">Nama Lengkap</label>
        <input type="text" class="form-control form-control-flora" id="name" name="name" value="<?= old('name') ?>" placeholder="Contoh: Riyan Purwanto" required style="font-size: 14px;">
      </div>

      <div class="mb-3">
        <label for="email" class="form-label fw-semibold" style="font-size: 13px; color: #475569;">Alamat Email</label>
        <input type="email" class="form-control form-control-flora" id="email" name="email" value="<?= old('email') ?>" placeholder="nama@domain.com" required style="font-size: 14px;">
      </div>

      <div class="mb-3">
        <label for="phone" class="form-label fw-semibold" style="font-size: 13px; color: #475569;">No. Telepon / WhatsApp</label>
        <input type="text" class="form-control form-control-flora" id="phone" name="phone" value="<?= old('phone') ?>" placeholder="0812xxxxxxxx" style="font-size: 14px;">
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="password" class="form-label fw-semibold" style="font-size: 13px; color: #475569;">Kata Sandi</label>
          <input type="password" class="form-control form-control-flora" id="password" name="password" placeholder="Minimal 6 karakter" required style="font-size: 14px;">
        </div>
        <div class="col-md-6 mb-4">
          <label for="password_confirm" class="form-label fw-semibold" style="font-size: 13px; color: #475569;">Konfirmasi</label>
          <input type="password" class="form-control form-control-flora" id="password_confirm" name="password_confirm" placeholder="Ulangi password" required style="font-size: 14px;">
        </div>
      </div>

      <button type="submit" class="btn btn-rose w-100 py-3 mb-3 text-uppercase fw-bold" style="letter-spacing: 0.5px; font-size: 14px;">
        Daftar Sekarang <i class="fa-solid fa-check ms-2"></i>
      </button>
    </form>

    <div class="text-center mt-3">
      <span class="text-muted" style="font-size: 13px;">Sudah punya akun?</span>
      <a href="<?= base_url('auth/login') ?>" class="fw-bold ms-1" style="color: #be185d; text-decoration: none;">Masuk disini</a>
    </div>
  </div>

</body>
</html>
