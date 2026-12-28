<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row g-3 mb-4">
  <div class="col-6 col-md-4 col-xl-2">
    <a href="<?= esc(site_url('admin/products'), 'attr') ?>" class="kpi-card">
      <div><div class="kpi-val"><?= (int) $counts['products'] ?></div><div class="kpi-lbl">Products</div></div>
      <div class="kpi-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-box-seam"></i></div>
    </a>
  </div>
  <div class="col-6 col-md-4 col-xl-2">
    <a href="<?= esc(site_url('admin/sliders'), 'attr') ?>" class="kpi-card">
      <div><div class="kpi-val"><?= (int) $counts['sliders'] ?></div><div class="kpi-lbl">Home Sliders</div></div>
      <div class="kpi-icon bg-info bg-opacity-10 text-info"><i class="bi bi-collection-play"></i></div>
    </a>
  </div>
  <div class="col-6 col-md-4 col-xl-2">
    <a href="<?= esc(site_url('admin/gallery/images'), 'attr') ?>" class="kpi-card">
      <div><div class="kpi-val"><?= (int) $counts['images'] ?></div><div class="kpi-lbl">Gallery Photos</div></div>
      <div class="kpi-icon bg-success bg-opacity-10 text-success"><i class="bi bi-images"></i></div>
    </a>
  </div>
  <div class="col-6 col-md-4 col-xl-2">
    <a href="<?= esc(site_url('admin/gallery/videos'), 'attr') ?>" class="kpi-card">
      <div><div class="kpi-val"><?= (int) $counts['videos'] ?></div><div class="kpi-lbl">Videos</div></div>
      <div class="kpi-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-youtube"></i></div>
    </a>
  </div>
  <div class="col-6 col-md-4 col-xl-2">
    <a href="<?= esc(site_url('admin/settings') . '#branches-tab-pane', 'attr') ?>" class="kpi-card">
      <div><div class="kpi-val"><?= (int) $counts['branches'] ?></div><div class="kpi-lbl">Branches</div></div>
      <div class="kpi-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-geo-alt"></i></div>
    </a>
  </div>
  <div class="col-6 col-md-4 col-xl-2">
    <a href="<?= esc(site_url('admin/enquiries'), 'attr') ?>" class="kpi-card">
      <div><div class="kpi-val"><?= (int) $counts['enquiries'] ?></div><div class="kpi-lbl">Enquiries</div></div>
      <div class="kpi-icon bg-secondary bg-opacity-10 text-secondary"><i class="bi bi-envelope"></i></div>
    </a>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-5">
    <div class="admin-card h-100">
      <div class="admin-card-header"><h6 class="mb-0 fw-bold">Quick Actions (5 Modules)</h6></div>
      <div class="p-3 d-grid gap-2">
        <a href="<?= esc(site_url('admin/settings'), 'attr') ?>" class="btn btn-light border text-start d-flex align-items-center justify-content-between">
          <span><i class="bi bi-gear text-primary me-2"></i>1. Website Details, Branches &amp; WhatsApp</span>
          <i class="bi bi-chevron-right small text-muted"></i>
        </a>
        <a href="<?= esc(site_url('admin/gallery/images'), 'attr') ?>" class="btn btn-light border text-start d-flex align-items-center justify-content-between">
          <span><i class="bi bi-images text-success me-2"></i>2A. Manage Image Gallery</span>
          <i class="bi bi-chevron-right small text-muted"></i>
        </a>
        <a href="<?= esc(site_url('admin/gallery/videos'), 'attr') ?>" class="btn btn-light border text-start d-flex align-items-center justify-content-between">
          <span><i class="bi bi-youtube text-danger me-2"></i>2B. Manage Video Gallery (YouTube)</span>
          <i class="bi bi-chevron-right small text-muted"></i>
        </a>
        <a href="<?= esc(site_url('admin/about'), 'attr') ?>" class="btn btn-light border text-start d-flex align-items-center justify-content-between">
          <span><i class="bi bi-info-circle text-info me-2"></i>3. Edit About Us Page</span>
          <i class="bi bi-chevron-right small text-muted"></i>
        </a>
        <a href="<?= esc(site_url('admin/sliders'), 'attr') ?>" class="btn btn-light border text-start d-flex align-items-center justify-content-between">
          <span><i class="bi bi-collection-play text-warning me-2"></i>4. Manage Home Page Sliders</span>
          <i class="bi bi-chevron-right small text-muted"></i>
        </a>
        <a href="<?= esc(site_url('admin/products'), 'attr') ?>" class="btn btn-light border text-start d-flex align-items-center justify-content-between">
          <span><i class="bi bi-box-seam text-primary me-2"></i>5. Manage Products (Gallery, Videos &amp; PDF)</span>
          <i class="bi bi-chevron-right small text-muted"></i>
        </a>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="admin-card h-100">
      <div class="admin-card-header">
        <h6 class="mb-0 fw-bold">Recent Enquiries</h6>
        <a href="<?= esc(site_url('admin/enquiries'), 'attr') ?>" class="btn btn-sm btn-outline-primary">View All</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
          <thead class="table-light">
            <tr><th>Name</th><th>Mobile</th><th>Subject</th><th>Status</th></tr>
          </thead>
          <tbody>
            <?php if (empty($recentEnquiries)): ?>
              <tr><td colspan="4" class="text-center text-muted py-4">No enquiries received yet.</td></tr>
            <?php else: ?>
              <?php foreach ($recentEnquiries as $eq): ?>
                <tr>
                  <td><strong><?= esc($eq['name']) ?></strong></td>
                  <td><?= esc($eq['mobile']) ?></td>
                  <td><?= esc($eq['subject']) ?></td>
                  <td>
                    <?php if (empty($eq['is_read'])): ?>
                      <span class="badge text-bg-primary">New</span>
                    <?php else: ?>
                      <span class="badge text-bg-secondary">Read</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
