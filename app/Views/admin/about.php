<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="admin-card">
  <div class="admin-card-header">
    <h6 class="mb-0 fw-bold">Edit About Us Page Content</h6>
    <a href="<?= esc(site_url('about'), 'attr') ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye me-1"></i>Preview Page</a>
  </div>
  <form action="<?= esc(site_url('admin/about'), 'attr') ?>" method="post" enctype="multipart/form-data" class="p-4">
    <?= csrf_field() ?>
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label small fw-semibold">Banner Page Title *</label>
        <input type="text" name="page_title" class="form-control" value="<?= esc(old('page_title', $about['page_title'] ?? 'About Us'), 'attr') ?>" required>
      </div>
      <div class="col-md-8">
        <label class="form-label small fw-semibold">Main Section Heading *</label>
        <input type="text" name="heading" class="form-control" value="<?= esc(old('heading', $about['heading'] ?? ''), 'attr') ?>" required>
      </div>
      <div class="col-12">
        <label class="form-label small fw-semibold">About Us Description * (separate paragraphs with a blank line)</label>
        <textarea name="description" class="form-control" rows="6" required><?= esc(old('description', $about['description'] ?? '')) ?></textarea>
      </div>

      <div class="col-md-6">
        <label class="form-label small fw-semibold">Top Banner Image (JPG/PNG/WebP, max 4 MB)</label>
        <input type="file" name="banner_image" class="form-control js-img-input" accept="image/jpeg,image/png,image/webp" data-preview="#aboutBannerPrev">
        <div class="preview-box mt-2">
          <?php if (! empty($about['banner_image'])): ?>
            <img id="aboutBannerPrev" src="<?= esc(base_url('uploads/about/' . $about['banner_image']), 'attr') ?>" alt="Banner" style="max-height:110px;width:100%;object-fit:cover;border-radius:6px;">
          <?php else: ?>
            <img id="aboutBannerPrev" src="" alt="Banner" class="d-none" style="max-height:110px;">
          <?php endif; ?>
        </div>
      </div>

      <div class="col-md-6">
        <label class="form-label small fw-semibold">Side Feature / Facility Image (JPG/PNG/WebP, max 4 MB)</label>
        <input type="file" name="feature_image" class="form-control js-img-input" accept="image/jpeg,image/png,image/webp" data-preview="#aboutFeatPrev">
        <div class="preview-box mt-2">
          <?php if (! empty($about['feature_image'])): ?>
            <img id="aboutFeatPrev" src="<?= esc(base_url('uploads/about/' . $about['feature_image']), 'attr') ?>" alt="Facility" style="max-height:110px;width:100%;object-fit:cover;border-radius:6px;">
          <?php else: ?>
            <img id="aboutFeatPrev" src="" alt="Facility" class="d-none" style="max-height:110px;">
          <?php endif; ?>
        </div>
      </div>

      <div class="col-md-6">
        <label class="form-label small fw-semibold">Our Mission</label>
        <textarea name="mission" class="form-control" rows="3"><?= esc(old('mission', $about['mission'] ?? '')) ?></textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Our Vision</label>
        <textarea name="vision" class="form-control" rows="3"><?= esc(old('vision', $about['vision'] ?? '')) ?></textarea>
      </div>
      <div class="col-md-4">
        <label class="form-label small fw-semibold">Core Values Subtitle</label>
        <input type="text" name="values_title" class="form-control" value="<?= esc(old('values_title', $about['values_title'] ?? ''), 'attr') ?>">
      </div>
      <div class="col-md-8">
        <label class="form-label small fw-semibold">Core Values Description</label>
        <textarea name="values_text" class="form-control" rows="2"><?= esc(old('values_text', $about['values_text'] ?? '')) ?></textarea>
      </div>
    </div>

    <div class="mt-4 pt-3 border-top">
      <button type="submit" class="btn btn-brand px-4"><i class="bi bi-check2-circle me-1"></i>Save About Us</button>
    </div>
  </form>
</div>

<?= $this->endSection() ?>
