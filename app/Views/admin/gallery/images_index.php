<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="admin-card">
  <div class="admin-card-header flex-wrap gap-2">
    <h6 class="mb-0 fw-bold">Image Gallery (<?= count($images) ?>)</h6>
    <div class="d-flex align-items-center gap-2">
      <select id="adminImgCatFilter" class="form-select form-select-sm" style="width:auto;">
        <option value="all">All Categories</option>
        <?php foreach ($categories as $slug => $label): ?>
          <option value="<?= esc($slug, 'attr') ?>"><?= esc($label) ?></option>
        <?php endforeach; ?>
      </select>
      <a href="<?= esc(site_url('admin/gallery/images/create'), 'attr') ?>" class="btn btn-sm btn-brand"><i class="bi bi-plus-lg me-1"></i>Add Image</a>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0 small" id="adminImgTable">
      <thead class="table-light">
        <tr>
          <th class="ps-3">Order</th>
          <th>Photo</th>
          <th>Title</th>
          <th>Category</th>
          <th>Status</th>
          <th class="text-end pe-3">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($images)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">No gallery images yet.</td></tr>
        <?php else: ?>
          <?php foreach ($images as $img): ?>
            <tr data-category="<?= esc($img['category'], 'attr') ?>">
              <td class="ps-3"><?= (int) $img['sort_order'] ?></td>
              <td><img src="<?= esc(base_url('uploads/gallery/' . $img['image']), 'attr') ?>" alt="<?= esc($img['title'], 'attr') ?>" class="thumb-sm" style="width:72px;height:50px;object-fit:cover;border-radius:6px;"></td>
              <td class="fw-semibold"><?= esc($img['title']) ?></td>
              <td><span class="badge text-bg-light border text-dark"><?= esc($categories[$img['category']] ?? ucfirst($img['category'])) ?></span></td>
              <td><?= ! empty($img['status']) ? '<span class="badge text-bg-success">Active</span>' : '<span class="badge text-bg-secondary">Hidden</span>' ?></td>
              <td class="text-end pe-3 text-nowrap">
                <a href="<?= esc(site_url('admin/gallery/images/edit/' . $img['id']), 'attr') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <button type="button" class="btn btn-sm btn-outline-danger js-delete-btn"
                        data-delete-url="<?= esc(site_url('admin/gallery/images/delete/' . $img['id']), 'attr') ?>"
                        data-item-name="<?= esc($img['title'], 'attr') ?>">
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
