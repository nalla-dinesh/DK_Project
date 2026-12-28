<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row">
  <div class="col-lg-6">
    <div class="admin-card">
      <div class="admin-card-header"><h6 class="mb-0 fw-bold">Change Admin Password</h6></div>
      <form action="<?= esc(site_url('admin/password'), 'attr') ?>" method="post" class="p-4">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Account Email</label>
          <input type="email" class="form-control bg-light" value="<?= esc($adminEmail ?? '', 'attr') ?>" readonly>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Current Password *</label>
          <input type="password" name="current_password" class="form-control" required autocomplete="current-password">
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">New Password * (min 8 characters)</label>
          <input type="password" name="new_password" class="form-control" minlength="8" maxlength="72" required autocomplete="new-password">
        </div>
        <div class="mb-4">
          <label class="form-label small fw-semibold">Confirm New Password *</label>
          <input type="password" name="confirm_password" class="form-control" minlength="8" maxlength="72" required autocomplete="new-password">
        </div>
        <button type="submit" class="btn btn-brand px-4"><i class="bi bi-key me-1"></i>Update Password</button>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
