<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>404 — Page Not Found | SHHIMMERSIP AQUA</title>
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap.min.css') ?>">
  <style>
    body { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%); font-family: system-ui, -apple-system, 'Segoe UI', sans-serif; color: #0b2559; }
    .err-card { max-width: 480px; background: #fff; border-radius: 20px; padding: 2.5rem; text-align: center; box-shadow: 0 20px 50px rgba(11,59,140,.12); }
    .err-code { font-size: 4.5rem; font-weight: 800; line-height: 1; background: linear-gradient(135deg, #0b3b8c, #00c0f8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
  </style>
</head>
<body>
  <div class="err-card">
    <div class="err-code mb-2">404</div>
    <h1 class="h4 fw-bold mb-2">Page Not Found</h1>
    <p class="text-muted small mb-4">
      The page you are looking for might have been moved, deleted, or does not exist.
    </p>
    <a href="<?= site_url('/') ?>" class="btn btn-primary px-4 rounded-pill">Back to Home</a>
  </div>
</body>
</html>
