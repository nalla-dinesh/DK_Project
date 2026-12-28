<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($adminTitle ?? 'Admin') ?> — SHHIMMERSIP Admin</title>
  <?php if (! empty($settings['favicon'])): ?>
    <link rel="icon" type="image/png" href="<?= esc(base_url('uploads/branding/' . $settings['favicon']), 'attr') ?>">
  <?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= esc(base_url('assets/vendor/bootstrap.min.css'), 'attr') ?>">
  <link rel="stylesheet" href="<?= esc(base_url('assets/vendor/bootstrap-icons.min.css'), 'attr') ?>">
  <link rel="stylesheet" href="<?= esc(base_url('assets/css/admin.css') . '?v=2.0', 'attr') ?>">
</head>
<body class="admin-body">

<?php
$cur = $activeAdmin ?? '';
$initials = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $adminName ?? 'AD') ?: 'AD', 0, 2));
?>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<aside class="admin-sidebar" id="adminSidebar">
  <a href="<?= esc(site_url('admin/dashboard'), 'attr') ?>" class="admin-brand">
    <img src="<?= esc(base_url('assets/images/v-mark.png'), 'attr') ?>" alt="V">
    <div class="lh-sm">
      <div class="fw-bold small text-white">SHHIMMERSIP</div>
      <div class="admin-brand-sub">Admin Panel</div>
    </div>
  </a>

  <nav class="admin-nav">
    <div class="admin-nav-label">Overview</div>
    <a href="<?= esc(site_url('admin/dashboard'), 'attr') ?>" class="admin-nav-link<?= is_active_nav('dashboard', $cur) ?>"><i class="bi bi-speedometer2"></i>Dashboard</a>

    <div class="admin-nav-label">Website Content</div>
    <a href="<?= esc(site_url('admin/settings'), 'attr') ?>" class="admin-nav-link<?= is_active_nav('settings', $cur) ?>"><i class="bi bi-gear"></i>Basic Details &amp; Branches</a>
    <a href="<?= esc(site_url('admin/sliders'), 'attr') ?>" class="admin-nav-link<?= is_active_nav('sliders', $cur) ?>"><i class="bi bi-collection-play"></i>Home Page Sliders</a>
    <a href="<?= esc(site_url('admin/about'), 'attr') ?>" class="admin-nav-link<?= is_active_nav('about', $cur) ?>"><i class="bi bi-info-circle"></i>About Us Page</a>

    <div class="admin-nav-label">Catalog &amp; Media</div>
    <a href="<?= esc(site_url('admin/products'), 'attr') ?>" class="admin-nav-link<?= is_active_nav('products', $cur) ?>"><i class="bi bi-box-seam"></i>Products</a>
    <a href="<?= esc(site_url('admin/gallery/images'), 'attr') ?>" class="admin-nav-link<?= is_active_nav('gallery_images', $cur) ?>"><i class="bi bi-images"></i>Image Gallery</a>
    <a href="<?= esc(site_url('admin/gallery/videos'), 'attr') ?>" class="admin-nav-link<?= is_active_nav('gallery_videos', $cur) ?>"><i class="bi bi-youtube"></i>Video Gallery</a>

    <div class="admin-nav-label">Inbox &amp; Account</div>
    <a href="<?= esc(site_url('admin/enquiries'), 'attr') ?>" class="admin-nav-link<?= is_active_nav('enquiries', $cur) ?>">
      <i class="bi bi-envelope-paper"></i>Enquiries
      <?php if (! empty($unreadCount)): ?>
        <span class="badge bg-info text-dark ms-auto"><?= (int) $unreadCount ?></span>
      <?php endif; ?>
    </a>
    <a href="<?= esc(site_url('admin/password'), 'attr') ?>" class="admin-nav-link<?= is_active_nav('password', $cur) ?>"><i class="bi bi-key"></i>Change Password</a>
  </nav>

  <div class="admin-sidebar-foot d-flex flex-column gap-2">
    <a href="<?= esc(site_url('/'), 'attr') ?>" target="_blank" class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-up-right me-1"></i>View Live Website</a>
    <form action="<?= esc(site_url('admin/logout'), 'attr') ?>" method="post" class="m-0">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-sm btn-danger bg-opacity-75 border-0 w-100"><i class="bi bi-box-arrow-left me-1"></i>Logout</button>
    </form>
  </div>
</aside>

<div class="admin-main">
  <header class="admin-topbar">
    <div class="d-flex align-items-center gap-3">
      <button type="button" class="btn btn-sm btn-light border d-lg-none" id="sidebarToggle" aria-label="Menu">
        <i class="bi bi-list fs-5"></i>
      </button>
      <h1 class="h5 mb-0 fw-bold" style="color:#0b2559;"><?= esc($adminTitle ?? 'Dashboard') ?></h1>
    </div>
    <div class="d-flex align-items-center gap-3">
      <div class="d-flex align-items-center gap-2 small">
        <div class="rounded-circle bg-primary text-white fw-bold d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;font-size:0.8rem;"><?= esc($initials) ?></div>
        <span class="fw-semibold d-none d-md-inline"><?= esc($adminName ?? 'Admin') ?></span>
      </div>
    </div>
  </header>

  <main class="admin-content">
    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success alert-dismissible fade show small" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger alert-dismissible fade show small" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>
    <?php if ($errs = session()->getFlashdata('errors')): ?>
      <div class="alert alert-danger alert-dismissible fade show small" role="alert">
        <strong>Please fix the following:</strong>
        <ul class="mb-0 mt-1 ps-3">
          <?php foreach ($errs as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
  </main>
</div>

<!-- Shared POST + CSRF Delete Confirmation Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content border-0 rounded-4">
      <div class="modal-body text-center p-4">
        <div class="text-danger fs-1 mb-2"><i class="bi bi-exclamation-triangle-fill"></i></div>
        <h6 class="fw-bold mb-1">Confirm Delete</h6>
        <p class="small text-muted mb-3">Are you sure you want to permanently delete <strong id="deleteItemName">this item</strong>?</p>
        <form id="deleteConfirmForm" action="" method="post" class="d-flex gap-2 justify-content-center m-0">
          <?= csrf_field() ?>
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-sm btn-danger px-3">Delete</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="<?= esc(base_url('assets/vendor/jquery.min.js'), 'attr') ?>"></script>
<script src="<?= esc(base_url('assets/vendor/bootstrap.bundle.min.js'), 'attr') ?>"></script>
<script src="<?= esc(base_url('assets/js/admin.js') . '?v=2.0', 'attr') ?>"></script>
</body>
</html>
