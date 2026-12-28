<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$isEdit = ! empty($item);
$action = $isEdit ? site_url('admin/gallery/videos/update/' . $item['id']) : site_url('admin/gallery/videos/store');
?>

<div class="mb-3">
  <a href="<?= esc(site_url('admin/gallery/videos'), 'attr') ?>" class="btn btn-sm btn-light border"><i class="bi bi-arrow-left me-1"></i>Back to Video Gallery</a>
</div>

<div class="admin-card">
  <div class="admin-card-header"><h6 class="mb-0 fw-bold"><?= $isEdit ? 'Edit YouTube Video' : 'Add YouTube Video' ?></h6></div>
  <form action="<?= esc($action, 'attr') ?>" method="post" enctype="multipart/form-data" class="p-4">
    <?= csrf_field() ?>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Video Title *</label>
        <input type="text" name="title" class="form-control" value="<?= esc(old('title', $item['title'] ?? ''), 'attr') ?>" required>
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Duration (optional)</label>
        <input type="text" name="duration" class="form-control" value="<?= esc(old('duration', $item['duration'] ?? ''), 'attr') ?>" placeholder="02:15">
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Sort Order</label>
        <input type="number" name="sort_order" class="form-control" value="<?= esc(old('sort_order', $item['sort_order'] ?? 0), 'attr') ?>">
      </div>
      <div class="col-12">
        <label class="form-label small fw-semibold">YouTube Video URL *</label>
        <input type="url" name="youtube_url" class="form-control js-yt-input"
               value="<?= esc(old('youtube_url', $item['youtube_url'] ?? ''), 'attr') ?>"
               placeholder="https://www.youtube.com/watch?v=... or https://youtu.be/..."
               data-id-target="#ytIdStatus"
               data-thumb-target="#ytThumbPrev"
               data-wrap-target="#ytThumbWrap"
               required>
        <div id="ytIdStatus" class="form-text fw-semibold"></div>
        <div id="ytThumbWrap" class="mt-2 d-none">
          <img id="ytThumbPrev" src="" alt="YouTube thumbnail" style="max-height:110px;border-radius:8px;border:1px solid #dee2e6;">
        </div>
      </div>
      <div class="col-12">
        <label class="form-label small fw-semibold">Short Description</label>
        <textarea name="description" class="form-control" rows="2"><?= esc(old('description', $item['description'] ?? '')) ?></textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Custom Thumbnail (optional — uses YouTube thumbnail if blank)</label>
        <input type="file" name="thumbnail" class="form-control js-img-input" accept="image/jpeg,image/png,image/webp" data-preview="#vidCustomPrev">
        <?php if ($isEdit && ! empty($item['thumbnail'])): ?>
          <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" id="removeThumb" name="remove_thumbnail" value="1">
            <label class="form-check-label small text-danger" for="removeThumb">Remove current custom thumbnail</label>
          </div>
        <?php endif; ?>
      </div>
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Custom Thumbnail Preview</label>
        <div class="preview-box">
          <?php if ($isEdit && ! empty($item['thumbnail'])): ?>
            <img id="vidCustomPrev" src="<?= esc(base_url('uploads/videos/' . $item['thumbnail']), 'attr') ?>" alt="Custom thumb" style="max-height:100px;border-radius:6px;">
          <?php else: ?>
            <img id="vidCustomPrev" src="" alt="Custom thumb" class="d-none" style="max-height:100px;border-radius:6px;">
          <?php endif; ?>
        </div>
      </div>
      <div class="col-12">
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" id="vidStatus" name="status" value="1" <?= ! $isEdit || ! empty(old('status', $item['status'] ?? 1)) ? 'checked' : '' ?>>
          <label class="form-check-label small" for="vidStatus">Active (visible on website)</label>
        </div>
      </div>
    </div>

    <div class="mt-4 pt-3 border-top">
      <button type="submit" class="btn btn-brand px-4"><i class="bi bi-check2-circle me-1"></i><?= $isEdit ? 'Update Video' : 'Save Video' ?></button>
    </div>
  </form>
</div>

<?= $this->endSection() ?>
