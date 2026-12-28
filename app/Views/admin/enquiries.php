<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="admin-card">
  <div class="admin-card-header">
    <h6 class="mb-0 fw-bold">Contact &amp; Product Enquiries (<?= count($enquiries) ?>)</h6>
    <span class="badge text-bg-primary"><?= (int) $unreadCount ?> Unread</span>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0 small">
      <thead class="table-light">
        <tr>
          <th class="ps-3">Date</th>
          <th>Sender</th>
          <th>Subject / Product</th>
          <th>Message</th>
          <th>Status</th>
          <th class="text-end pe-3">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($enquiries)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">No enquiries received yet.</td></tr>
        <?php else: ?>
          <?php foreach ($enquiries as $eq): ?>
            <tr class="<?= empty($eq['is_read']) ? 'table-primary bg-opacity-10' : '' ?>">
              <td class="ps-3 text-nowrap text-muted"><?= esc(substr((string) $eq['created_at'], 0, 16)) ?></td>
              <td>
                <div class="fw-semibold"><?= esc($eq['name']) ?></div>
                <div><?= esc($eq['mobile']) ?></div>
                <?php if (! empty($eq['email'])): ?>
                  <div class="text-muted"><?= esc($eq['email']) ?></div>
                <?php endif; ?>
              </td>
              <td>
                <div class="fw-semibold"><?= esc($eq['subject']) ?></div>
                <?php if (! empty($eq['product_name'])): ?>
                  <span class="badge text-bg-light border text-dark"><?= esc($eq['product_name']) ?></span>
                <?php endif; ?>
              </td>
              <td style="max-width:340px;"><?= nl2br(esc($eq['message'])) ?></td>
              <td>
                <?= empty($eq['is_read']) ? '<span class="badge text-bg-primary">New</span>' : '<span class="badge text-bg-secondary">Read</span>' ?>
              </td>
              <td class="text-end pe-3 text-nowrap">
                <form action="<?= esc(site_url('admin/enquiries/toggle-read/' . $eq['id']), 'attr') ?>" method="post" class="d-inline">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-outline-secondary" title="<?= empty($eq['is_read']) ? 'Mark Read' : 'Mark Unread' ?>">
                    <i class="bi <?= empty($eq['is_read']) ? 'bi-envelope-open' : 'bi-envelope' ?>"></i>
                  </button>
                </form>
                <button type="button" class="btn btn-sm btn-outline-danger js-delete-btn"
                        data-delete-url="<?= esc(site_url('admin/enquiries/delete/' . $eq['id']), 'attr') ?>"
                        data-item-name="<?= esc('enquiry from ' . $eq['name'], 'attr') ?>">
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
