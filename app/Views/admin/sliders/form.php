<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$isEdit = ! empty($slider);
$action = $isEdit ? site_url('admin/sliders/update/' . $slider['id']) : site_url('admin/sliders/store');
?>

<div class="mb-3">
  <a href="<?= esc(site_url('admin/sliders'), 'attr') ?>" class="btn btn-sm btn-light border"><i class="bi bi-arrow-left me-1"></i>Back to Sliders</a>
</div>

<div class="admin-card">
  <div class="admin-card-header"><h6 class="mb-0 fw-bold"><?= $isEdit ? 'Edit Slider Slide' : 'Add New Slider Slide' ?></h6></div>
  <form action="<?= esc($action, 'attr') ?>" method="post" enctype="multipart/form-data" class="p-4">
    <?= csrf_field() ?>
    <div class="row g-3">
      <div class="col-md-8">
        <label class="form-label small fw-semibold">Banner Image <?= $isEdit ? '(optional to replace)' : '*' ?> (JPG/PNG/WebP, max 4 MB)</label>
        <input type="file" name="image" class="form-control js-img-input" accept="image/jpeg,image/png,image/webp" data-preview="#sliderPrev" <?= $isEdit ? '' : 'required' ?>>
        <div class="form-text">Recommended landscape ratio: 1920 × 760 px.</div>
      </div>
      <div class="col-md-4">
        <label class="form-label small fw-semibold">Preview</label>
        <div class="preview-box">
          <?php if ($isEdit && ! empty($slider['image'])): ?>
            <img id="sliderPrev" src="<?= esc(base_url('uploads/sliders/' . $slider['image']), 'attr') ?>" alt="Slide" style="max-height:86px;width:100%;object-fit:cover;border-radius:6px;">
          <?php else: ?>
            <img id="sliderPrev" src="" alt="Slide" class="d-none" style="max-height:86px;width:100%;object-fit:cover;border-radius:6px;">
          <?php endif; ?>
        </div>
      </div>

      <div class="col-md-4">
        <label class="form-label small fw-semibold">Eyebrow (small top text)</label>
        <input type="text" name="eyebrow" class="form-control" value="<?= esc(old('eyebrow', $slider['eyebrow'] ?? ''), 'attr') ?>" placeholder="e.g. Vishwapream Foods pvt ltd">
      </div>
      <div class="col-md-8">
        <label class="form-label small fw-semibold">Main Headline *</label>
        <input type="text" name="title" class="form-control" value="<?= esc(old('title', $slider['title'] ?? ''), 'attr') ?>" required>
      </div>
      <div class="col-12">
        <label class="form-label small fw-semibold">Subtitle</label>
        <textarea name="subtitle" class="form-control" rows="2"><?= esc(old('subtitle', $slider['subtitle'] ?? '')) ?></textarea>
      </div>

      <div class="col-md-3">
        <label class="form-label small fw-semibold">Button 1 Text</label>
        <input type="text" name="btn1_text" class="form-control" value="<?= esc(old('btn1_text', $slider['btn1_text'] ?? ''), 'attr') ?>" placeholder="Explore Products">
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Button 1 Link</label>
        <input type="text" name="btn1_link" class="form-control" value="<?= esc(old('btn1_link', $slider['btn1_link'] ?? ''), 'attr') ?>" placeholder="/products">
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Button 2 Text</label>
        <input type="text" name="btn2_text" class="form-control" value="<?= esc(old('btn2_text', $slider['btn2_text'] ?? ''), 'attr') ?>" placeholder="Contact Us">
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Button 2 Link</label>
        <input type="text" name="btn2_link" class="form-control" value="<?= esc(old('btn2_link', $slider['btn2_link'] ?? ''), 'attr') ?>" placeholder="/contact">
      </div>

      <div class="col-md-3">
        <label class="form-label small fw-semibold">Text Overlay Theme</label>
        <?php $themeVal = old('theme', $slider['theme'] ?? 'light'); ?>
        <select name="theme" class="form-select">
          <option value="light" <?= $themeVal === 'light' ? 'selected' : '' ?>>Light (dark text on bright image)</option>
          <option value="dark" <?= $themeVal === 'dark' ? 'selected' : '' ?>>Dark (white text on dark image)</option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Sort Order</label>
        <input type="number" name="sort_order" class="form-control" value="<?= esc(old('sort_order', $slider['sort_order'] ?? 0), 'attr') ?>">
      </div>
      <div class="col-md-3 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
          <input class="form-check-input" type="checkbox" id="showBadges" name="show_badges" value="1" <?= ! empty(old('show_badges', $slider['show_badges'] ?? 0)) ? 'checked' : '' ?>>
          <label class="form-check-label small" for="showBadges">Show 4 purity badges</label>
        </div>
      </div>
      <div class="col-md-3 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
          <input class="form-check-input" type="checkbox" id="sliderStatus" name="status" value="1" <?= ! $isEdit || ! empty(old('status', $slider['status'] ?? 1)) ? 'checked' : '' ?>>
          <label class="form-check-label small" for="sliderStatus">Active</label>
        </div>
      </div>
    </div>

    <div class="mt-4 pt-3 border-top">
      <button type="submit" class="btn btn-brand px-4"><i class="bi bi-check2-circle me-1"></i><?= $isEdit ? 'Update Slider' : 'Save Slider' ?></button>
    </div>
  </form>
</div>

<?= $this->endSection() ?>
