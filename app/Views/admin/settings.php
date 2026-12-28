<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<ul class="nav nav-tabs mb-4" id="settingsTabs" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active fw-semibold" id="general-tab" data-bs-toggle="tab" data-bs-target="#general-tab-pane" type="button" role="tab">
      <i class="bi bi-building me-1"></i>General &amp; Branding
    </button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link fw-semibold" id="whatsapp-tab" data-bs-toggle="tab" data-bs-target="#whatsapp-tab-pane" type="button" role="tab">
      <i class="bi bi-whatsapp me-1 text-success"></i>WhatsApp Button
    </button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link fw-semibold" id="social-tab" data-bs-toggle="tab" data-bs-target="#social-tab-pane" type="button" role="tab">
      <i class="bi bi-share me-1"></i>Social Media
    </button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link fw-semibold" id="branches-tab" data-bs-toggle="tab" data-bs-target="#branches-tab-pane" type="button" role="tab">
      <i class="bi bi-geo-alt me-1 text-primary"></i>Branches <span class="badge text-bg-primary ms-1"><?= count($branches) ?></span>
    </button>
  </li>
</ul>

<form action="<?= esc(site_url('admin/settings'), 'attr') ?>" method="post" enctype="multipart/form-data" novalidate>
  <?= csrf_field() ?>

  <div class="tab-content" id="settingsTabsContent">
    <!-- Tab 1: General & Branding -->
    <div class="tab-pane fade show active" id="general-tab-pane" role="tabpanel">
      <div class="admin-card">
        <div class="admin-card-header"><h6 class="mb-0 fw-bold">Basic Website Details &amp; Logo</h6></div>
        <div class="p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Site / Brand Name *</label>
              <input type="text" name="site_name" class="form-control" value="<?= esc(old('site_name', $settings['site_name'] ?? ''), 'attr') ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Tagline</label>
              <input type="text" name="tagline" class="form-control" value="<?= esc(old('tagline', $settings['tagline'] ?? ''), 'attr') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Company Legal Name</label>
              <input type="text" name="company_name" class="form-control" value="<?= esc(old('company_name', $settings['company_name'] ?? ''), 'attr') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">FSSAI License No.</label>
              <input type="text" name="fssai_no" class="form-control" value="<?= esc(old('fssai_no', $settings['fssai_no'] ?? ''), 'attr') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Primary Phone / Customer Care</label>
              <input type="text" name="phone" class="form-control" value="<?= esc(old('phone', $settings['phone'] ?? ''), 'attr') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Primary Email</label>
              <input type="email" name="email" class="form-control" value="<?= esc(old('email', $settings['email'] ?? ''), 'attr') ?>">
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Website / Footer Description</label>
              <textarea name="description" class="form-control" rows="3"><?= esc(old('description', $settings['description'] ?? '')) ?></textarea>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-semibold">Header Logo (PNG/WebP/JPG, max 2 MB)</label>
              <input type="file" name="logo" class="form-control js-img-input" accept="image/png,image/jpeg,image/webp" data-preview="#logoPreview">
              <div class="preview-box mt-2">
                <?php if (! empty($settings['logo'])): ?>
                  <img id="logoPreview" src="<?= esc(base_url('uploads/branding/' . $settings['logo']), 'attr') ?>" alt="Logo" style="max-height:56px;">
                <?php else: ?>
                  <img id="logoPreview" src="" alt="Logo" class="d-none" style="max-height:56px;">
                <?php endif; ?>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-semibold">Favicon (PNG/ICO, max 512 KB)</label>
              <input type="file" name="favicon" class="form-control js-img-input" accept="image/png,image/jpeg,image/webp,image/x-icon" data-preview="#favPreview">
              <div class="preview-box mt-2">
                <?php if (! empty($settings['favicon'])): ?>
                  <img id="favPreview" src="<?= esc(base_url('uploads/branding/' . $settings['favicon']), 'attr') ?>" alt="Favicon" style="max-height:40px;">
                <?php else: ?>
                  <img id="favPreview" src="" alt="Favicon" class="d-none" style="max-height:40px;">
                <?php endif; ?>
              </div>
            </div>
          </div>

          <div class="mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-brand px-4"><i class="bi bi-check2-circle me-1"></i>Save Settings</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab 2: WhatsApp -->
    <div class="tab-pane fade" id="whatsapp-tab-pane" role="tabpanel">
      <div class="admin-card">
        <div class="admin-card-header"><h6 class="mb-0 fw-bold">Floating Right-Side WhatsApp Button</h6></div>
        <div class="p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">WhatsApp Number (with country code, digits only)</label>
              <input type="text" id="waNumberInput" name="whatsapp_number" class="form-control" value="<?= esc(old('whatsapp_number', $settings['whatsapp_number'] ?? ''), 'attr') ?>" placeholder="918055807523">
              <div class="form-text">Example: <code>918055807523</code> (leave blank to hide the button).</div>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Visibility</label>
              <div class="form-check form-switch mt-2">
                <input class="form-check-input" type="checkbox" role="switch" id="waHomeOnly" name="whatsapp_home_only" value="1" <?= ! empty(old('whatsapp_home_only', $settings['whatsapp_home_only'] ?? 0)) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="waHomeOnly">Show floating button on <strong>Home page only</strong> (off = all pages)</label>
              </div>
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Default Pre-filled WhatsApp Message</label>
              <input type="text" id="waMsgInput" name="whatsapp_message" class="form-control" value="<?= esc(old('whatsapp_message', $settings['whatsapp_message'] ?? ''), 'attr') ?>">
            </div>
            <div class="col-12">
              <div class="p-3 rounded-3 bg-light border small">
                <div class="text-muted mb-1">Generated link preview:</div>
                <a id="waLinkPreview" href="#" target="_blank" rel="noopener noreferrer" class="text-break fw-semibold"></a>
              </div>
            </div>
          </div>
          <div class="mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-brand px-4"><i class="bi bi-check2-circle me-1"></i>Save Settings</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab 3: Social Media -->
    <div class="tab-pane fade" id="social-tab-pane" role="tabpanel">
      <div class="admin-card">
        <div class="admin-card-header"><h6 class="mb-0 fw-bold">Social Media Links</h6></div>
        <div class="p-4">
          <p class="small text-muted mb-3">Only filled URLs (starting with <code>https://</code>) appear as icons in the website footer.</p>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold"><i class="bi bi-facebook text-primary me-1"></i>Facebook URL</label>
              <input type="url" name="facebook_url" class="form-control" value="<?= esc(old('facebook_url', $settings['facebook_url'] ?? ''), 'attr') ?>" placeholder="https://facebook.com/...">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold"><i class="bi bi-instagram text-danger me-1"></i>Instagram URL</label>
              <input type="url" name="instagram_url" class="form-control" value="<?= esc(old('instagram_url', $settings['instagram_url'] ?? ''), 'attr') ?>" placeholder="https://instagram.com/...">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold"><i class="bi bi-youtube text-danger me-1"></i>YouTube Channel URL</label>
              <input type="url" name="youtube_url" class="form-control" value="<?= esc(old('youtube_url', $settings['youtube_url'] ?? ''), 'attr') ?>" placeholder="https://youtube.com/...">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold"><i class="bi bi-linkedin text-primary me-1"></i>LinkedIn URL</label>
              <input type="url" name="linkedin_url" class="form-control" value="<?= esc(old('linkedin_url', $settings['linkedin_url'] ?? ''), 'attr') ?>" placeholder="https://linkedin.com/...">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold"><i class="bi bi-twitter-x me-1"></i>Twitter / X URL</label>
              <input type="url" name="twitter_url" class="form-control" value="<?= esc(old('twitter_url', $settings['twitter_url'] ?? ''), 'attr') ?>" placeholder="https://x.com/...">
            </div>
          </div>
          <div class="mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-brand px-4"><i class="bi bi-check2-circle me-1"></i>Save Settings</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab 4: Multiple Branches -->
    <div class="tab-pane fade" id="branches-tab-pane" role="tabpanel">
      <div class="admin-card">
        <div class="admin-card-header">
          <h6 class="mb-0 fw-bold">Multiple Branches / Addresses</h6>
          <a href="<?= esc(site_url('admin/branches/create'), 'attr') ?>" class="btn btn-sm btn-brand"><i class="bi bi-plus-lg me-1"></i>Add Branch</a>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
              <tr>
                <th class="ps-3">Order</th>
                <th>Branch Title</th>
                <th>Address</th>
                <th>Phone</th>
                <th>Status</th>
                <th class="text-end pe-3">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($branches)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No branches added yet.</td></tr>
              <?php else: ?>
                <?php foreach ($branches as $b): ?>
                  <tr>
                    <td class="ps-3"><?= (int) $b['sort_order'] ?></td>
                    <td>
                      <div class="fw-semibold"><?= esc($b['title']) ?></div>
                      <span class="badge text-bg-light border text-dark"><?= esc($b['label_badge']) ?></span>
                      <?php if (! empty($b['is_primary'])): ?>
                        <span class="badge text-bg-primary">Primary</span>
                      <?php endif; ?>
                    </td>
                    <td class="text-muted"><?= esc($b['address']) ?><?= ! empty($b['city']) ? ', ' . esc($b['city']) : '' ?><?= ! empty($b['pincode']) ? ' – ' . esc($b['pincode']) : '' ?></td>
                    <td><?= esc($b['phone'] ?: '—') ?></td>
                    <td>
                      <?= ! empty($b['status']) ? '<span class="badge text-bg-success">Active</span>' : '<span class="badge text-bg-secondary">Hidden</span>' ?>
                    </td>
                    <td class="text-end pe-3 text-nowrap">
                      <a href="<?= esc(site_url('admin/branches/edit/' . $b['id']), 'attr') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                      <button type="button" class="btn btn-sm btn-outline-danger js-delete-btn"
                              data-delete-url="<?= esc(site_url('admin/branches/delete/' . $b['id']), 'attr') ?>"
                              data-item-name="<?= esc($b['title'], 'attr') ?>">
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
    </div>
  </div>
</form>

<?= $this->endSection() ?>
