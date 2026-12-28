<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<section class="page-banner" style="background-image: url('<?= esc(base_url('assets/images/banner-splash.jpg'), 'attr') ?>');">
  <div class="container">
    <h1>Our Products</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= esc(site_url('/'), 'attr') ?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Products</li>
      </ol>
    </nav>
  </div>
</section>

<section class="section-pad section-soft">
  <div class="container">
    <div class="text-center mx-auto mb-5" style="max-width:650px;">
      <div class="section-eyebrow">Packaged Drinking Water · With Added Minerals</div>
      <div class="section-bar mx-auto"></div>
      <h2 class="mb-2">Choose Your Ideal Pack Size</h2>
      <p class="text-muted mb-0">UV treated &amp; ozonised drinking water available in hygienic, recyclable PET bottles. Click any pack for gallery, videos, specs &amp; PDF brochure.</p>
    </div>

    <?php if (empty($products)): ?>
      <div class="alert alert-light border text-center py-5">No products available right now. Please check back soon.</div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($products as $p): ?>
          <?php $cover = ! empty($p['cover_image']) ? base_url('uploads/products/covers/' . $p['cover_image']) : base_url('assets/images/v-mark.png'); ?>
          <div class="col-sm-6 col-lg-3">
            <a href="<?= esc(site_url('products/' . $p['slug']), 'attr') ?>" class="product-card">
              <div class="product-card-img-wrap">
                <?php if (! empty($p['badge_label'])): ?>
                  <span class="product-badge-chip"><?= esc($p['badge_label']) ?></span>
                <?php endif; ?>
                <img src="<?= esc($cover, 'attr') ?>" alt="<?= esc($p['name'], 'attr') ?>" class="<?= esc($p['bottle_scale'] ?: 'bottle-scale-lg', 'attr') ?>" loading="lazy">
              </div>
              <div class="product-card-body">
                <div class="product-size-title"><?= esc($p['pack_size']) ?></div>
                <div class="product-tagline"><?= esc($p['short_tagline'] ?: $p['name']) ?></div>
                <div class="d-flex align-items-center justify-content-center gap-2 mt-1">
                  <span class="product-link-cue">View Details <i class="bi bi-arrow-right btn-arrow"></i></span>
                  <?php if (! empty($p['pdf_file'])): ?>
                    <span class="product-pdf-chip" title="PDF Brochure available"><i class="bi bi-file-earmark-pdf-fill"></i> PDF</span>
                  <?php endif; ?>
                </div>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Quick Comparison Table -->
    <?php if (! empty($products)): ?>
      <div class="card border-0 shadow-sm rounded-4 mt-5 overflow-hidden">
        <div class="card-header bg-white py-3 px-4 border-bottom">
          <h5 class="mb-0 fw-bold" style="color:var(--brand-navy);">Quick Pack-Size Comparison</h5>
        </div>
        <div class="table-responsive">
          <table class="table align-middle mb-0 small">
            <thead class="table-light">
              <tr>
                <th class="ps-4">Product</th>
                <th>Pack Size</th>
                <th>Case Pack</th>
                <th>Best For</th>
                <th>Brochure</th>
                <th class="pe-4 text-end">Details</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($products as $p): ?>
                <tr>
                  <td class="ps-4 fw-semibold"><?= esc($p['name']) ?></td>
                  <td><span class="badge text-bg-primary bg-opacity-10 text-primary"><?= esc($p['pack_size']) ?></span></td>
                  <td><?= esc($p['case_pack'] ?: '—') ?></td>
                  <td class="text-muted"><?= esc($p['best_for'] ?: '—') ?></td>
                  <td>
                    <?php if (! empty($p['pdf_file'])): ?>
                      <a href="<?= esc(base_url('uploads/products/pdfs/' . $p['pdf_file']), 'attr') ?>" target="_blank" rel="noopener" class="text-danger fw-semibold text-decoration-none">
                        <i class="bi bi-file-earmark-pdf-fill me-1"></i>Download
                      </a>
                    <?php else: ?>
                      <span class="text-muted">—</span>
                    <?php endif; ?>
                  </td>
                  <td class="pe-4 text-end">
                    <a href="<?= esc(site_url('products/' . $p['slug']), 'attr') ?>" class="btn btn-sm btn-outline-brand">View</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?= $this->endSection() ?>
