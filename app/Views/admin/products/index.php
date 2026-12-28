<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="admin-card">
  <div class="admin-card-header">
    <h6 class="mb-0 fw-bold">Products (<?= count($products) ?>)</h6>
    <a href="<?= esc(site_url('admin/products/create'), 'attr') ?>" class="btn btn-sm btn-brand"><i class="bi bi-plus-lg me-1"></i>Add Product</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0 small">
      <thead class="table-light">
        <tr>
          <th class="ps-3">Order</th>
          <th>Cover</th>
          <th>Product &amp; Slug</th>
          <th>Pack Size</th>
          <th>Media</th>
          <th>PDF</th>
          <th>Status</th>
          <th class="text-end pe-3">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($products)): ?>
          <tr><td colspan="8" class="text-center text-muted py-4">No products added yet.</td></tr>
        <?php else: ?>
          <?php foreach ($products as $p): ?>
            <tr>
              <td class="ps-3"><?= (int) $p['sort_order'] ?></td>
              <td>
                <?php if (! empty($p['cover_image'])): ?>
                  <img src="<?= esc(base_url('uploads/products/covers/' . $p['cover_image']), 'attr') ?>" alt="<?= esc($p['name'], 'attr') ?>" class="thumb-bottle" style="width:46px;height:58px;object-fit:contain;background:#f8fafc;border-radius:6px;padding:2px;">
                <?php endif; ?>
              </td>
              <td>
                <div class="fw-semibold"><?= esc($p['name']) ?></div>
                <div class="text-muted"><code>/products/<?= esc($p['slug']) ?></code></div>
              </td>
              <td><span class="badge text-bg-primary bg-opacity-10 text-primary"><?= esc($p['pack_size']) ?></span></td>
              <td class="text-nowrap">
                <span class="badge text-bg-light border text-dark me-1"><i class="bi bi-images me-1"></i><?= (int) $p['image_count'] ?></span>
                <span class="badge text-bg-light border text-dark"><i class="bi bi-youtube text-danger me-1"></i><?= (int) $p['video_count'] ?></span>
              </td>
              <td>
                <?php if (! empty($p['pdf_file'])): ?>
                  <a href="<?= esc(base_url('uploads/products/pdfs/' . $p['pdf_file']), 'attr') ?>" target="_blank" class="badge text-bg-danger text-decoration-none"><i class="bi bi-file-earmark-pdf-fill me-1"></i>PDF</a>
                <?php else: ?>
                  <span class="text-muted">—</span>
                <?php endif; ?>
              </td>
              <td>
                <?= ! empty($p['status']) ? '<span class="badge text-bg-success">Active</span>' : '<span class="badge text-bg-secondary">Hidden</span>' ?>
              </td>
              <td class="text-end pe-3 text-nowrap">
                <a href="<?= esc(site_url('products/' . $p['slug']), 'attr') ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="View on site"><i class="bi bi-eye"></i></a>
                <a href="<?= esc(site_url('admin/products/edit/' . $p['id']), 'attr') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <button type="button" class="btn btn-sm btn-outline-danger js-delete-btn"
                        data-delete-url="<?= esc(site_url('admin/products/delete/' . $p['id']), 'attr') ?>"
                        data-item-name="<?= esc($p['name'], 'attr') ?>">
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
