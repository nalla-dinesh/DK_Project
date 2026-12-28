<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="admin-card">
  <div class="admin-card-header">
    <h6 class="mb-0 fw-bold">Home Page Sliders (<?= count($sliders) ?>)</h6>
    <a href="<?= esc(site_url('admin/sliders/create'), 'attr') ?>" class="btn btn-sm btn-brand"><i class="bi bi-plus-lg me-1"></i>Add Slider</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0 small">
      <thead class="table-light">
        <tr>
          <th class="ps-3">Order</th>
          <th>Banner</th>
          <th>Title &amp; Subtitle</th>
          <th>Theme</th>
          <th>Status</th>
          <th class="text-end pe-3">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($sliders)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">No slider slides added yet.</td></tr>
        <?php else: ?>
          <?php foreach ($sliders as $s): ?>
            <tr>
              <td class="ps-3"><?= (int) $s['sort_order'] ?></td>
              <td><img src="<?= esc(base_url('uploads/sliders/' . $s['image']), 'attr') ?>" alt="Slide" class="thumb-sm" style="width:96px;height:52px;object-fit:cover;border-radius:6px;"></td>
              <td>
                <div class="fw-semibold"><?= esc($s['title']) ?></div>
                <div class="text-muted text-truncate" style="max-width:340px;"><?= esc($s['subtitle']) ?></div>
              </td>
              <td><span class="badge text-bg-light border text-dark"><?= esc(ucfirst($s['theme'])) ?></span></td>
              <td><?= ! empty($s['status']) ? '<span class="badge text-bg-success">Active</span>' : '<span class="badge text-bg-secondary">Hidden</span>' ?></td>
              <td class="text-end pe-3 text-nowrap">
                <a href="<?= esc(site_url('admin/sliders/edit/' . $s['id']), 'attr') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <button type="button" class="btn btn-sm btn-outline-danger js-delete-btn"
                        data-delete-url="<?= esc(site_url('admin/sliders/delete/' . $s['id']), 'attr') ?>"
                        data-item-name="<?= esc($s['title'], 'attr') ?>">
                  <i class="bi bi-trash"></i>
                </button>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
