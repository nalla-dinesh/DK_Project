<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<?php
$coverUrl = ! empty($product['cover_image'])
    ? base_url('uploads/products/covers/' . $product['cover_image'])
    : base_url('assets/images/v-mark.png');
$descParas = array_filter(array_map('trim', preg_split('/\R{2,}/', (string) ($product['description'] ?? '')) ?: []));
$waText = 'Hello ' . ($settings['site_name'] ?? 'SHHIMMERSIP AQUA') . ', I would like to enquire about ' . $product['name'] . ' (' . $product['pack_size'] . ').';
?>

<section class="py-3 bg-light border-bottom">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="<?= esc(site_url('/'), 'attr') ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= esc(site_url('products'), 'attr') ?>">Products</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= esc($product['name']) ?></li>
      </ol>
    </nav>
  </div>
</section>

<section class="section-pad">
  <div class="container">
    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <!-- Quick Pack-Size Switcher -->
    <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
      <span class="small text-muted fw-semibold me-1">Pack Sizes:</span>
      <?php foreach ($allProducts as $ap): ?>
        <a href="<?= esc(site_url('products/' . $ap['slug']), 'attr') ?>"
           class="btn btn-sm rounded-pill <?= $ap['id'] === $product['id'] ? 'btn-brand' : 'btn-outline-secondary' ?>">
          <?= esc($ap['pack_size']) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <div class="row g-5 align-items-start">
      <!-- Left: Product Image Gallery -->
      <div class="col-lg-5">
        <div class="product-main-stage" id="pdMainStage" role="button" tabindex="0" data-lightbox-src="<?= esc($coverUrl, 'attr') ?>" data-lightbox-caption="<?= esc($product['name'], 'attr') ?>">
          <img id="pdMainImg" src="<?= esc($coverUrl, 'attr') ?>" alt="<?= esc($product['name'], 'attr') ?>">
          <span class="stage-zoom-hint"><i class="bi bi-zoom-in me-1"></i>Zoom</span>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-3">
          <button type="button" class="product-thumb-btn active" data-full-src="<?= esc($coverUrl, 'attr') ?>" data-caption="<?= esc($product['name'], 'attr') ?>">
            <img src="<?= esc($coverUrl, 'attr') ?>" alt="Main">
          </button>
          <?php foreach ($images as $img): ?>
            <?php $gUrl = base_url('uploads/products/gallery/' . $img['image']); ?>
            <button type="button" class="product-thumb-btn" data-full-src="<?= esc($gUrl, 'attr') ?>" data-caption="<?= esc($img['caption'] ?: $product['name'], 'attr') ?>">
              <img src="<?= esc($gUrl, 'attr') ?>" alt="<?= esc($img['caption'] ?: 'Gallery', 'attr') ?>">
            </button>
          <?php endforeach; ?>
        </div>
        <p class="small text-muted mt-2 mb-0"><i class="bi bi-zoom-in me-1"></i>Click main image to zoom</p>
      </div>

      <!-- Right: Product Details & Actions -->
      <div class="col-lg-7">
        <div class="d-flex flex-wrap gap-2 mb-2">
          <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-3 py-2"><?= esc($product['pack_size']) ?></span>
          <?php if (! empty($product['badge_label'])): ?>
            <span class="badge bg-info bg-opacity-10 text-info-emphasis border border-info-subtle px-3 py-2"><?= esc($product['badge_label']) ?></span>
          <?php endif; ?>
        </div>

        <h1 class="h2 fw-bold mb-2" style="color:var(--brand-navy);"><?= esc($product['name']) ?></h1>
        <?php if (! empty($product['short_tagline'])): ?>
          <p class="lead fs-6 text-muted mb-3"><?= esc($product['short_tagline']) ?></p>
        <?php endif; ?>

        <?php foreach ($descParas as $para): ?>
          <p style="line-height:1.75;"><?= nl2br(esc($para)) ?></p>
        <?php endforeach; ?>

        <!-- Action Buttons -->
        <div class="d-flex flex-wrap gap-2 my-4">
          <button type="button" class="btn btn-brand rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#quickEnquiryModal">
            <i class="bi bi-send me-2"></i>Enquire Now
          </button>
          <?php if (! empty($settings['whatsapp_number'])): ?>
            <a href="<?= esc(whatsapp_url($settings['whatsapp_number'], $waText), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success rounded-pill px-4">
              <i class="bi bi-whatsapp me-2"></i>WhatsApp Order
            </a>
          <?php endif; ?>
          <?php if (! empty($product['pdf_file'])): ?>
            <a href="<?= esc(base_url('uploads/products/pdfs/' . $product['pdf_file']), 'attr') ?>" target="_blank" rel="noopener" class="btn btn-outline-danger rounded-pill px-4">
              <i class="bi bi-file-earmark-pdf-fill me-2"></i><?= esc($product['pdf_title'] ?: 'Download PDF Brochure') ?>
            </a>
          <?php endif; ?>
        </div>

        <!-- Specifications Table -->
        <div class="card border rounded-4 overflow-hidden mb-4">
          <div class="card-header bg-light fw-bold small text-uppercase text-muted py-2 px-3">Product Specifications</div>
          <div class="table-responsive">
            <table class="table table-sm mb-0 small">
              <tbody>
                <tr><th class="ps-3 py-2 text-muted" style="width:36%;">Net Quantity</th><td class="pe-3 py-2 fw-semibold"><?= esc($product['pack_size']) ?></td></tr>
                <?php if (! empty($product['case_pack'])): ?>
                  <tr><th class="ps-3 py-2 text-muted">Case Pack</th><td class="pe-3 py-2"><?= esc($product['case_pack']) ?></td></tr>
                <?php endif; ?>
                <?php if (! empty($product['mrp'])): ?>
                  <tr><th class="ps-3 py-2 text-muted">Indicative MRP</th><td class="pe-3 py-2"><?= esc($product['mrp']) ?></td></tr>
                <?php endif; ?>
                <?php if (! empty($product['purification'])): ?>
                  <tr><th class="ps-3 py-2 text-muted">Purification</th><td class="pe-3 py-2"><?= esc($product['purification']) ?></td></tr>
                <?php endif; ?>
                <?php if (! empty($product['ingredients'])): ?>
                  <tr><th class="ps-3 py-2 text-muted">Ingredients</th><td class="pe-3 py-2"><?= esc($product['ingredients']) ?></td></tr>
                <?php endif; ?>
                <?php if (! empty($product['bottle_type'])): ?>
                  <tr><th class="ps-3 py-2 text-muted">Packaging</th><td class="pe-3 py-2"><?= esc($product['bottle_type']) ?></td></tr>
                <?php endif; ?>
                <?php if (! empty($product['shelf_life'])): ?>
                  <tr><th class="ps-3 py-2 text-muted">Shelf Life</th><td class="pe-3 py-2"><?= esc($product['shelf_life']) ?></td></tr>
                <?php endif; ?>
                <?php if (! empty($product['best_for'])): ?>
                  <tr><th class="ps-3 py-2 text-muted">Ideal For</th><td class="pe-3 py-2"><?= esc($product['best_for']) ?></td></tr>
                <?php endif; ?>
                <?php if (! empty($product['recycle_note'])): ?>
                  <tr><th class="ps-3 py-2 text-muted">Recycling</th><td class="pe-3 py-2 text-success fw-medium"><i class="bi bi-recycle me-1"></i><?= esc($product['recycle_note']) ?></td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Mineral Profile -->
        <?php if (! empty($product['sodium_mg']) || ! empty($product['potassium_mg']) || ! empty($product['magnesium_mg']) || ! empty($product['calcium_mg'])): ?>
          <div class="card border rounded-4 p-3 bg-light bg-opacity-50">
            <div class="fw-bold small mb-2" style="color:var(--brand-navy);">Typical Nutritional / Mineral Profile (per 100 ml)*</div>
            <div class="row g-2 text-center">
              <div class="col-6 col-sm-3"><div class="mineral-tile"><div class="mineral-lbl">Sodium</div><div class="mineral-val"><?= esc($product['sodium_mg'] ?: '—') ?></div></div></div>
              <div class="col-6 col-sm-3"><div class="mineral-tile"><div class="mineral-lbl">Potassium</div><div class="mineral-val"><?= esc($product['potassium_mg'] ?: '—') ?></div></div></div>
              <div class="col-6 col-sm-3"><div class="mineral-tile"><div class="mineral-lbl">Magnesium</div><div class="mineral-val"><?= esc($product['magnesium_mg'] ?: '—') ?></div></div></div>
              <div class="col-6 col-sm-3"><div class="mineral-tile"><div class="mineral-lbl">Calcium</div><div class="mineral-val"><?= esc($product['calcium_mg'] ?: '—') ?></div></div></div>
            </div>
            <div class="text-muted mt-2" style="font-size:0.72rem;">*Typical added mineral values as per label. Store in a cool, dry place away from direct sunlight.</div>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Product Video Gallery -->
    <?php if (! empty($videos)): ?>
      <div class="mt-5 pt-4 border-top">
        <div class="section-bar"></div>
        <h3 class="mb-4">Product Videos</h3>
        <div class="row g-4">
          <?php foreach ($videos as $vid): ?>
            <div class="col-md-6 col-lg-4">
              <div class="video-card h-100" role="button" data-youtube-id="<?= esc($vid['youtube_id'], 'attr') ?>" data-video-title="<?= esc($vid['title'], 'attr') ?>">
                <div class="video-thumb-wrap">
                  <img src="<?= esc('https://img.youtube.com/vi/' . $vid['youtube_id'] . '/hqdefault.jpg', 'attr') ?>"
                       onerror="this.onerror=null;this.src='<?= esc($coverUrl, 'attr') ?>'"
                       alt="<?= esc($vid['title'], 'attr') ?>">
                  <div class="video-play-btn"><i class="bi bi-play-fill"></i></div>
                </div>
                <div class="p-3">
                  <h6 class="fw-bold mb-0"><?= esc($vid['title']) ?></h6>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('modals') ?>
<div class="modal fade" id="quickEnquiryModal" tabindex="-1" aria-hidden="true" data-auto-open="<?= session()->getFlashdata('open_enquiry_modal') ? '1' : '0' ?>">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 overflow-hidden">
      <div class="modal-header text-white" style="background:linear-gradient(135deg,#0b2559,#0080c8);">
        <h5 class="modal-title text-white mb-0"><i class="bi bi-send me-2"></i>Quick Product Enquiry</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <?php if ($errs = session()->getFlashdata('errors')): ?>
          <div class="alert alert-danger small">
            <?php foreach ($errs as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?>
          </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
          <div class="alert alert-danger small"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <form action="<?= esc(site_url('contact/submit'), 'attr') ?>" method="post" class="needs-validation" novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="source" value="modal">
          <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
          <input type="hidden" name="subject" value="<?= esc('Product Enquiry: ' . $product['name'], 'attr') ?>">
          <div class="d-none"><input type="text" name="website_hp" tabindex="-1" autocomplete="off"></div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Product</label>
            <input type="text" class="form-control bg-light" value="<?= esc($product['name'], 'attr') ?>" readonly>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Your Name *</label>
            <input type="text" name="name" class="form-control" value="<?= esc(old('name'), 'attr') ?>" required>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-6">
              <label class="form-label small fw-semibold">Mobile Number *</label>
              <input type="tel" name="mobile" class="form-control" value="<?= esc(old('mobile'), 'attr') ?>" required>
            </div>
            <div class="col-6">
              <label class="form-label small fw-semibold">Email Address</label>
              <input type="email" name="email" class="form-control" value="<?= esc(old('email'), 'attr') ?>">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Message / Quantity *</label>
            <textarea name="message" class="form-control" rows="3" placeholder="e.g. Need 50 cartons for an event..." required><?= esc(old('message')) ?></textarea>
          </div>
          <button type="submit" class="btn btn-brand w-100">Send Enquiry <i class="bi bi-arrow-right ms-1"></i></button>
        </form>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
