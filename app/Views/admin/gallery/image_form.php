<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$isEdit = ! empty($item);
$action = $isEdit ? site_url('admin/gallery/images/update/' . $item['id']) : site_url('admin/gallery/images/store');
?>

<div class="mb-3">
  <a href="<?= esc(site_url('admin/gallery/images'), 'attr') ?>" class="btn btn-sm btn-light border"><i class="bi bi-arrow-left me-1"></i>Back to Image Gallery</a>
</div>

<div class="admin-card">
  <div class="admin-card-header"><h6 class="mb-0 fw-bold"><?= $isEdit ? 'Edit Gallery Image' : 'Upload Gallery Image' ?></h6></div>
  <form action="<?= esc($action, 'attr') ?>" method="post" enctype="multipart/form-data" class="p-4">
    <?= csrf_field() ?>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Title / Caption *</label>
        <input type="text" name="title" class="form-control" value="<?= esc(old('title', $item['title'] ?? ''), 'attr') ?>" required>
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Category *</label>
        <?php $catVal = old('category', $item['category'] ?? 'products'); ?>
        <select name="category" class="form-select" required>
          <?php foreach ($categories as $slug => $label): ?>
            <option value="<?= esc($slug, 'attr') ?>" <?= $catVal === $slug ? 'selected' : '' ?>><?= esc($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Sort Order</label>
        <input type="number" name="sort_order" class="form-control" value="<?= esc(old('sort_order', $item['sort_order'] ?? 0), 'attr') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Image File <?= $isEdit ? '(optional to replace)' : '*' ?> (JPG/PNG/WebP, max 4 MB)</label>
        <input type="file" name="image" class="form-control js-img-input" accept="image/jpeg,image/png,image/webp" data-preview="#galImgPrev" <?= $isEdit ? '' : 'required' ?>>
      </div>
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Preview</label>
        <div class="preview-box">
          <?php if ($isEdit && ! empty($item['image'])): ?>
            <img id="galImgPrev" src="<?= esc(base_url('uploads/gallery/' . $item['image']), 'attr') ?>" alt="Preview" style="max-height:130px;border-radius:6px;">
          <?php else: ?>
            <img id="galImgPrev" src="" alt="Preview" class="d-none" style="max-height:130px;border-radius:6px;">
          <?php endif; ?>
        </div>
      </div>
      <div class="col-12">
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" id="imgStatus" name="status" value="1" <?= ! $isEdit || ! empty(old('status', $item['status'] ?? 1)) ? 'checked' : '' ?>>
          <label class="form-check-label small" for="imgStatus">Active (visible on website)</label>
        </div>
      </div>
    </div>

    <div class="mt-4 pt-3 border-top">
      <button type="submit" class="btn btn-brand px-4"><i class="bi bi-check2-circle me-1"></i><?= $isEdit ? 'Update Image' : 'Upload Image' ?></button>
    </div>
  </form>
</div>

<?= $this->endSection() ?>
