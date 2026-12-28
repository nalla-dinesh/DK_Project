<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<?php
$bannerUrl  = ! empty($about['banner_image']) ? base_url('uploads/about/' . $about['banner_image']) : base_url('assets/images/banner-ripple.jpg');
$featureUrl = ! empty($about['feature_image']) ? base_url('uploads/about/' . $about['feature_image']) : base_url('assets/images/banner-splash.jpg');
$paragraphs = array_filter(array_map('trim', preg_split('/\R{2,}/', (string) ($about['description'] ?? '')) ?: []));
?>

<section class="page-banner" style="background-image: url('<?= esc($bannerUrl, 'attr') ?>');">
  <div class="container">
    <h1><?= esc($about['page_title'] ?: 'About Us') ?></h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= esc(site_url('/'), 'attr') ?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= esc($about['page_title'] ?: 'About Us') ?></li>
      </ol>
    </nav>
  </div>
</section>

<section class="section-pad">
  <div class="container">
    <div class="row align-items-center g-5 mb-5">
      <div class="col-lg-6">
        <div class="feature-photo-frame">
          <img src="<?= esc($featureUrl, 'attr') ?>" alt="<?= esc($about['heading'] ?? 'About Us', 'attr') ?>" class="img-fluid rounded-4 shadow-lg w-100" style="aspect-ratio:16/11;object-fit:cover;">
        </div>
      </div>
      <div class="col-lg-6">
        <div class="section-eyebrow"><?= esc($settings['company_name'] ?? 'Vishwapream Foods pvt ltd') ?></div>
        <div class="section-bar"></div>
        <h2 class="mb-3"><?= esc($about['heading'] ?? 'About Us') ?></h2>
        <?php foreach ($paragraphs as $para): ?>
          <p style="line-height:1.8;"><?= nl2br(esc($para)) ?></p>
        <?php endforeach; ?>
        <div class="d-flex flex-wrap gap-2 mt-4">
          <a href="<?= esc(site_url('products'), 'attr') ?>" class="btn btn-brand rounded-pill px-4">Explore Products <i class="bi bi-arrow-right ms-1 btn-arrow"></i></a>
          <a href="<?= esc(site_url('contact'), 'attr') ?>" class="btn btn-outline-brand rounded-pill px-4">Contact Us</a>
        </div>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="info-card h-100">
          <div class="info-icon-box"><i class="bi bi-bullseye"></i></div>
          <h5>Our Mission</h5>
          <p class="text-muted small mb-0" style="line-height:1.7;"><?= nl2br(esc($about['mission'] ?? '')) ?></p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="info-card h-100">
          <div class="info-icon-box"><i class="bi bi-eye"></i></div>
          <h5>Our Vision</h5>
          <p class="text-muted small mb-0" style="line-height:1.7;"><?= nl2br(esc($about['vision'] ?? '')) ?></p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="info-card h-100">
          <div class="info-icon-box"><i class="bi bi-shield-check"></i></div>
          <h5>Our Values</h5>
          <?php if (! empty($about['values_title'])): ?>
            <div class="small fw-semibold text-primary mb-2"><?= esc($about['values_title']) ?></div>
          <?php endif; ?>
          <p class="text-muted small mb-0" style="line-height:1.7;"><?= nl2br(esc($about['values_text'] ?? '')) ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
