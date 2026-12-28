<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$isEdit = ! empty($branch);
$action = $isEdit ? site_url('admin/branches/update/' . $branch['id']) : site_url('admin/branches/store');
?>

<div class="mb-3">
  <a href="<?= esc(site_url('admin/settings') . '#branches-tab-pane', 'attr') ?>" class="btn btn-sm btn-light border"><i class="bi bi-arrow-left me-1"></i>Back to Branches</a>
</div>

<div class="admin-card">
  <div class="admin-card-header"><h6 class="mb-0 fw-bold"><?= $isEdit ? 'Edit Branch' : 'Add New Branch / Location' ?></h6></div>
  <form action="<?= esc($action, 'attr') ?>" method="post" class="p-4">
    <?= csrf_field() ?>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Branch Title *</label>
        <input type="text" name="title" class="form-control" value="<?= esc(old('title', $branch['title'] ?? ''), 'attr') ?>" placeholder="e.g. Head Office — Latur" required>
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Badge Label</label>
        <input type="text" name="label_badge" class="form-control" value="<?= esc(old('label_badge', $branch['label_badge'] ?? 'Branch'), 'attr') ?>" placeholder="Head Office / Plant / Branch">
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold">Sort Order</label>
        <input type="number" name="sort_order" class="form-control" value="<?= esc(old('sort_order', $branch['sort_order'] ?? 0), 'attr') ?>">
      </div>
      <div class="col-12">
        <label class="form-label small fw-semibold">Street Address *</label>
        <textarea name="address" class="form-control" rows="2" required><?= esc(old('address', $branch['address'] ?? '')) ?></textarea>
      </div>
      <div class="col-md-4">
        <label class="form-label small fw-semibold">City</label>
        <input type="text" name="city" class="form-control" value="<?= esc(old('city', $branch['city'] ?? ''), 'attr') ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label small fw-semibold">State</label>
        <input type="text" name="state" class="form-control" value="<?= esc(old('state', $branch['state'] ?? 'Maharashtra'), 'attr') ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label small fw-semibold">PIN Code</label>
        <input type="text" name="pincode" class="form-control" value="<?= esc(old('pincode', $branch['pincode'] ?? ''), 'attr') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Phone</label>
        <input type="text" name="phone" class="form-control" value="<?= esc(old('phone', $branch['phone'] ?? ''), 'attr') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" value="<?= esc(old('email', $branch['email'] ?? ''), 'attr') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Map Search Query</label>
        <input type="text" name="map_query" class="form-control" value="<?= esc(old('map_query', $branch['map_query'] ?? ''), 'attr') ?>" placeholder="e.g. Latur Maharashtra 413512">
        <div class="form-text">Used automatically if no exact Google Maps embed URL is supplied.</div>
      </div>
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Google Maps Embed URL (optional)</label>
        <input type="url" name="map_embed_url" class="form-control" value="<?= esc(old('map_embed_url', $branch['map_embed_url'] ?? ''), 'attr') ?>" placeholder="https://www.google.com/maps/embed?pb=...">
        <div class="form-text">Paste only the <code>src</code> URL starting with <code>https://www.google.com/maps/embed</code>.</div>
      </div>
      <div class="col-md-6">
        <div class="form-check form-switch mt-2">
          <input class="form-check-input" type="checkbox" id="isPrimary" name="is_primary" value="1" <?= ! empty(old('is_primary', $branch['is_primary'] ?? 0)) ? 'checked' : '' ?>>
          <label class="form-check-label small" for="isPrimary">Set as Primary Branch (shown first on Contact &amp; Footer)</label>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-check form-switch mt-2">
          <input class="form-check-input" type="checkbox" id="branchStatus" name="status" value="1" <?= ! $isEdit || ! empty(old('status', $branch['status'] ?? 1)) ? 'checked' : '' ?>>
          <label class="form-check-label small" for="branchStatus">Active (visible on website)</label>
        </div>
      </div>
    </div>

    <div class="mt-4 pt-3 border-top">
      <button type="submit" class="btn btn-brand px-4"><i class="bi bi-check2-circle me-1"></i><?= $isEdit ? 'Update Branch' : 'Save Branch' ?></button>
    </div>
  </form>
</div>

<?= $this->endSection() ?>
