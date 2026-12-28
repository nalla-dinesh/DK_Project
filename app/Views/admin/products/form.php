<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$isEdit = ! empty($product);
$action = $isEdit ? site_url('admin/products/update/' . $product['id']) : site_url('admin/products/store');
?>

<div class="mb-3 d-flex justify-content-between align-items-center">
  <a href="<?= esc(site_url('admin/products'), 'attr') ?>" class="btn btn-sm btn-light border"><i class="bi bi-arrow-left me-1"></i>Back to Products</a>
  <?php if ($isEdit): ?>
    <a href="<?= esc(site_url('products/' . $product['slug']), 'attr') ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-box-arrow-up-right me-1"></i>Preview Product Page</a>
  <?php endif; ?>
</div>

<form action="<?= esc($action, 'attr') ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <!-- Section 1: Basic Details -->
  <div class="admin-card mb-4">
    <div class="admin-card-header"><h6 class="mb-0 fw-bold">1. Basic Product Details</h6></div>
    <div class="p-4">
      <div class="row g-3">
        <div class="col-md-5">
          <label class="form-label small fw-semibold">Product Name *</label>
          <input type="text" id="prodNameInput" name="name" class="form-control" value="<?= esc(old('name', $product['name'] ?? ''), 'attr') ?>" placeholder="e.g. 1 L Water Bottle" required>
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">URL Slug (auto-generated if blank)</label>
          <input type="text" id="prodSlugInput" name="slug" class="form-control" value="<?= esc(old('slug', $product['slug'] ?? ''), 'attr') ?>" data-manual="<?= $isEdit ? 'true' : '' ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label small fw-semibold">Pack Size *</label>
          <input type="text" name="pack_size" class="form-control" value="<?= esc(old('pack_size', $product['pack_size'] ?? ''), 'attr') ?>" placeholder="e.g. 1 Litre" required>
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Badge Label</label>
          <input type="text" name="badge_label" class="form-control" value="<?= esc(old('badge_label', $product['badge_label'] ?? ''), 'attr') ?>" placeholder="e.g. Most Popular">
        </div>
        <div class="col-md-8">
          <label class="form-label small fw-semibold">Short Tagline</label>
          <input type="text" name="short_tagline" class="form-control" value="<?= esc(old('short_tagline', $product['short_tagline'] ?? ''), 'attr') ?>">
        </div>
        <div class="col-12">
          <label class="form-label small fw-semibold">Full Description (separate paragraphs with a blank line)</label>
          <textarea name="description" class="form-control" rows="4"><?= esc(old('description', $product['description'] ?? '')) ?></textarea>
        </div>
        <div class="col-md-3">
          <label class="form-label small fw-semibold">Card Bottle Visual Scale</label>
          <?php $sc = old('bottle_scale', $product['bottle_scale'] ?? 'bottle-scale-lg'); ?>
          <select name="bottle_scale" class="form-select">
            <option value="bottle-scale-sm" <?= $sc === 'bottle-scale-sm' ? 'selected' : '' ?>>Small (200–300 ml)</option>
            <option value="bottle-scale-md" <?= $sc === 'bottle-scale-md' ? 'selected' : '' ?>>Medium (500 ml)</option>
            <option value="bottle-scale-lg" <?= $sc === 'bottle-scale-lg' ? 'selected' : '' ?>>Large (1 L)</option>
            <option value="bottle-scale-xl" <?= $sc === 'bottle-scale-xl' ? 'selected' : '' ?>>Extra Large (2 L+)</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label small fw-semibold">Sort Order</label>
          <input type="number" name="sort_order" class="form-control" value="<?= esc(old('sort_order', $product['sort_order'] ?? 0), 'attr') ?>">
        </div>
        <div class="col-md-3 d-flex align-items-end">
          <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" id="isFeatured" name="is_featured" value="1" <?= ! $isEdit || ! empty(old('is_featured', $product['is_featured'] ?? 1)) ? 'checked' : '' ?>>
            <label class="form-check-label small" for="isFeatured">Show on Home page</label>
          </div>
        </div>
        <div class="col-md-3 d-flex align-items-end">
          <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" id="prodStatus" name="status" value="1" <?= ! $isEdit || ! empty(old('status', $product['status'] ?? 1)) ? 'checked' : '' ?>>
            <label class="form-check-label small" for="prodStatus">Active</label>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Section 2: Specifications & Minerals -->
  <div class="admin-card mb-4">
    <div class="admin-card-header"><h6 class="mb-0 fw-bold">2. Specifications &amp; Mineral Profile</h6></div>
    <div class="p-4">
      <div class="row g-3">
        <div class="col-md-4"><label class="form-label small fw-semibold">Case Pack</label><input type="text" name="case_pack" class="form-control" value="<?= esc(old('case_pack', $product['case_pack'] ?? ''), 'attr') ?>" placeholder="12 Bottles per case"></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Indicative MRP</label><input type="text" name="mrp" class="form-control" value="<?= esc(old('mrp', $product['mrp'] ?? ''), 'attr') ?>" placeholder="Rs. 20"></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Shelf Life</label><input type="text" name="shelf_life" class="form-control" value="<?= esc(old('shelf_life', $product['shelf_life'] ?? 'Best before 6 months from manufacture'), 'attr') ?>"></div>
        <div class="col-md-6"><label class="form-label small fw-semibold">Purification Process</label><input type="text" name="purification" class="form-control" value="<?= esc(old('purification', $product['purification'] ?? 'RO + UV Treated + Ozonised'), 'attr') ?>"></div>
        <div class="col-md-6"><label class="form-label small fw-semibold">Bottle / Packaging Type</label><input type="text" name="bottle_type" class="form-control" value="<?= esc(old('bottle_type', $product['bottle_type'] ?? 'Food-grade 100% recyclable PET'), 'attr') ?>"></div>
        <div class="col-md-6"><label class="form-label small fw-semibold">Ingredients</label><input type="text" name="ingredients" class="form-control" value="<?= esc(old('ingredients', $product['ingredients'] ?? 'Treated Water, Added Minerals'), 'attr') ?>"></div>
        <div class="col-md-6"><label class="form-label small fw-semibold">Best For</label><input type="text" name="best_for" class="form-control" value="<?= esc(old('best_for', $product['best_for'] ?? ''), 'attr') ?>"></div>
        <div class="col-12"><label class="form-label small fw-semibold">Recycling Note</label><input type="text" name="recycle_note" class="form-control" value="<?= esc(old('recycle_note', $product['recycle_note'] ?? 'Crush the bottle after use. Recycle value Rs. 15/kg in Maharashtra.'), 'attr') ?>"></div>

        <div class="col-6 col-md-3"><label class="form-label small fw-semibold">Sodium / 100 ml</label><input type="text" name="sodium_mg" class="form-control" value="<?= esc(old('sodium_mg', $product['sodium_mg'] ?? '0.2 – 0.3 mg'), 'attr') ?>"></div>
        <div class="col-6 col-md-3"><label class="form-label small fw-semibold">Potassium / 100 ml</label><input type="text" name="potassium_mg" class="form-control" value="<?= esc(old('potassium_mg', $product['potassium_mg'] ?? '0.1 mg'), 'attr') ?>"></div>
        <div class="col-6 col-md-3"><label class="form-label small fw-semibold">Magnesium / 100 ml</label><input type="text" name="magnesium_mg" class="form-control" value="<?= esc(old('magnesium_mg', $product['magnesium_mg'] ?? '0.5 – 0.6 mg'), 'attr') ?>"></div>
        <div class="col-6 col-md-3"><label class="form-label small fw-semibold">Calcium / 100 ml</label><input type="text" name="calcium_mg" class="form-control" value="<?= esc(old('calcium_mg', $product['calcium_mg'] ?? '1.2 – 1.5 mg'), 'attr') ?>"></div>
      </div>
    </div>
  </div>

  <!-- Section 3: Cover Image & Product Image Gallery -->
  <div class="admin-card mb-4" id="prod-media">
    <div class="admin-card-header"><h6 class="mb-0 fw-bold">3. Cover Image &amp; Product Image Gallery</h6></div>
    <div class="p-4">
      <div class="row g-4">
        <div class="col-md-5">
          <label class="form-label small fw-semibold">Main Cover Image <?= $isEdit ? '(optional to replace)' : '*' ?> (max 3 MB)</label>
          <input type="file" name="cover_image" class="form-control js-img-input" accept="image/jpeg,image/png,image/webp" data-preview="#prodCoverPrev" <?= $isEdit ? '' : 'required' ?>>
          <div class="preview-box mt-2">
            <?php if ($isEdit && ! empty($product['cover_image'])): ?>
              <img id="prodCoverPrev" src="<?= esc(base_url('uploads/products/covers/' . $product['cover_image']), 'attr') ?>" alt="Cover" style="max-height:130px;object-fit:contain;">
            <?php else: ?>
              <img id="prodCoverPrev" src="" alt="Cover" class="d-none" style="max-height:130px;object-fit:contain;">
            <?php endif; ?>
          </div>
        </div>

        <div class="col-md-7">
          <label class="form-label small fw-semibold">Add Gallery Images (multiple allowed, max 3 MB each)</label>
          <input type="file" id="prodMultiImgInput" name="gallery_images[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple>
          <div id="prodNewGalleryPreview" class="d-flex flex-wrap gap-2 mt-2"></div>

          <?php if (! empty($images)): ?>
            <div class="small fw-semibold text-muted mt-3 mb-2">Saved Gallery Images (<?= count($images) ?>):</div>
            <div class="d-flex flex-wrap gap-2">
              <?php foreach ($images as $img): ?>
                <div class="multi-thumb-item">
                  <img src="<?= esc(base_url('uploads/products/gallery/' . $img['image']), 'attr') ?>" alt="Gallery">
                  <button type="button" class="multi-thumb-remove js-delete-btn"
                          data-delete-url="<?= esc(site_url('admin/products/delete-image/' . $img['id']), 'attr') ?>"
                          data-item-name="this product gallery image"
                          title="Delete image">&times;</button>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Section 4: Product Video Gallery (YouTube) -->
  <div class="admin-card mb-4" id="prod-videos">
    <div class="admin-card-header">
      <h6 class="mb-0 fw-bold">4. Product Video Gallery (YouTube)</h6>
      <button type="button" id="addProductVideoRow" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i>Add Video Row</button>
    </div>
    <div class="p-4">
      <?php if (! empty($videos)): ?>
        <div class="table-responsive mb-3">
          <table class="table table-sm align-middle small mb-0">
            <thead class="table-light"><tr><th>Title</th><th>YouTube URL / ID</th><th class="text-end">Remove</th></tr></thead>
            <tbody>
              <?php foreach ($videos as $v): ?>
                <tr>
                  <td class="fw-semibold"><?= esc($v['title']) ?></td>
                  <td class="text-muted"><code><?= esc($v['youtube_id']) ?></code> — <?= esc($v['youtube_url']) ?></td>
                  <td class="text-end">
                    <button type="button" class="btn btn-sm btn-outline-danger js-delete-btn"
                            data-delete-url="<?= esc(site_url('admin/products/delete-video/' . $v['id']), 'attr') ?>"
                            data-item-name="<?= esc($v['title'], 'attr') ?>">
                      <i class="bi bi-trash"></i>
                    </button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>

      <div id="newProductVideos"></div>
      <div class="form-text">Click <strong>Add Video Row</strong> to attach one or more YouTube links to this product.</div>
    </div>
  </div>

  <!-- Section 5: PDF Attachment -->
  <div class="admin-card mb-4" id="prod-pdf">
    <div class="admin-card-header"><h6 class="mb-0 fw-bold">5. PDF Attachment (Brochure / Spec Sheet)</h6></div>
    <div class="p-4">
      <div class="row g-3 align-items-end">
        <div class="col-md-6">
          <label class="form-label small fw-semibold">PDF Display Label</label>
          <input type="text" name="pdf_title" class="form-control" value="<?= esc(old('pdf_title', $product['pdf_title'] ?? ''), 'attr') ?>" placeholder="e.g. 1 L Product Specification Sheet (PDF)">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Upload PDF File (.pdf only, max 5 MB)</label>
          <input type="file" id="prodPdfInput" name="pdf_file" class="form-control" accept="application/pdf,.pdf">
        </div>
        <div class="col-12">
          <div id="pdfSelectedBadge" class="small d-none p-2 bg-light border rounded"></div>
          <?php if ($isEdit && ! empty($product['pdf_file'])): ?>
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 p-3 bg-light border rounded-3 mt-2 small">
              <div>
                <i class="bi bi-file-earmark-pdf-fill text-danger fs-5 me-2 align-middle"></i>
                <strong>Current PDF:</strong>
                <a href="<?= esc(base_url('uploads/products/pdfs/' . $product['pdf_file']), 'attr') ?>" target="_blank" rel="noopener"><?= esc($product['pdf_file']) ?></a>
              </div>
              <button type="button" class="btn btn-sm btn-outline-danger js-delete-btn"
                      data-delete-url="<?= esc(site_url('admin/products/delete-pdf/' . $product['id']), 'attr') ?>"
                      data-item-name="the attached PDF file">
                <i class="bi bi-trash me-1"></i>Remove PDF
              </button>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="d-flex gap-2 mb-4">
    <button type="submit" class="btn btn-brand px-5 py-2"><i class="bi bi-check2-circle me-2"></i><?= $isEdit ? 'Save All Changes' : 'Create Product' ?></button>
    <a href="<?= esc(site_url('admin/products'), 'attr') ?>" class="btn btn-light border px-4 py-2">Cancel</a>
  </div>
</form>

<?= $this->endSection() ?>
