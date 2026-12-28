<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — SHHIMMERSIP AQUA</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="stylesheet" href="<?= esc(base_url('assets/vendor/bootstrap.min.css'), 'attr') ?>">
  <link rel="stylesheet" href="<?= esc(base_url('assets/vendor/bootstrap-icons.min.css'), 'attr') ?>">
  <link rel="stylesheet" href="<?= esc(base_url('assets/css/admin.css'), 'attr') ?>">
</head>
<body class="login-wrap">

  <div class="login-card">
    <div class="text-center mb-4">
      <img src="<?= esc(base_url('assets/images/logo-full.png'), 'attr') ?>" alt="SHHIMMERSIP AQUA" style="max-height:64px;" class="mb-2">
      <h1 class="h5 fw-bold mb-1" style="color:#0b2559;">Admin Panel Sign In</h1>
      <p class="small text-muted mb-0">Authorized personnel only</p>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success small py-2"><i class="bi bi-check-circle me-1"></i><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger small py-2"><i class="bi bi-exclamation-circle me-1"></i><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <form action="<?= esc(site_url('admin/login'), 'attr') ?>" method="post">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Email Address</label>
        <input type="email" name="email" class="form-control" value="<?= esc(old('email'), 'attr') ?>" placeholder="name@example.com" required autofocus autocomplete="username">
      </div>
      <div class="mb-4">
        <label class="form-label small fw-semibold">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Enter your password" required autocomplete="current-password">
      </div>
      <button type="submit" class="btn btn-brand w-100 py-2">
        <i class="bi bi-shield-lock me-2"></i>Sign In
      </button>
    </form>

    <div class="text-center mt-4 pt-3 border-top">
      <a href="<?= esc(site_url('/'), 'attr') ?>" class="small text-decoration-none text-muted">
        <i class="bi bi-arrow-left me-1"></i>Back to Website
      </a>
    </div>
  </div>

</body>
</html>
