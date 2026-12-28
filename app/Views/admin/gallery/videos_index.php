<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="admin-card">
  <div class="admin-card-header">
    <h6 class="mb-0 fw-bold">Video Gallery — YouTube Embeds (<?= count($videos) ?>)</h6>
    <a href="<?= esc(site_url('admin/gallery/videos/create'), 'attr') ?>" class="btn btn-sm btn-brand"><i class="bi bi-plus-lg me-1"></i>Add YouTube Video</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0 small">
      <thead class="table-light">
        <tr>
          <th class="ps-3">Order</th>
          <th>Thumbnail</th>
          <th>Title &amp; YouTube ID</th>
          <th>Duration</th>
          <th>Status</th>
          <th class="text-end pe-3">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($videos)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">No YouTube videos added yet.</td></tr>
        <?php else: ?>
          <?php foreach ($videos as $v): ?>
            <?php $thumb = ! empty($v['thumbnail']) ? base_url('uploads/videos/' . $v['thumbnail']) : 'https://img.youtube.com/vi/' . $v['youtube_id'] . '/hqdefault.jpg'; ?>
            <tr>
              <td class="ps-3"><?= (int) $v['sort_order'] ?></td>
              <td><img src="<?= esc($thumb, 'attr') ?>" alt="Thumb" style="width:88px;height:50px;object-fit:cover;border-radius:6px;"></td>
              <td>
                <div class="fw-semibold"><?= esc($v['title']) ?></div>
                <div class="text-muted">ID: <code><?= esc($v['youtube_id']) ?></code></div>
              </td>
              <td><?= esc($v['duration'] ?: '—') ?></td>
              <td><?= ! empty($v['status']) ? '<span class="badge text-bg-success">Active</span>' : '<span class="badge text-bg-secondary">Hidden</span>' ?></td>
              <td class="text-end pe-3 text-nowrap">
                <a href="<?= esc(site_url('admin/gallery/videos/edit/' . $v['id']), 'attr') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <button type="button" class="btn btn-sm btn-outline-danger js-delete-btn"
                        data-delete-url="<?= esc(site_url('admin/gallery/videos/delete/' . $v['id']), 'attr') ?>"
                        data-item-name="<?= esc($v['title'], 'attr') ?>">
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
