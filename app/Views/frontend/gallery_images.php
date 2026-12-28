<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<section class="page-banner" style="background-image: url('<?= esc(base_url('assets/images/banner-ripple.jpg'), 'attr') ?>');">
  <div class="container">
    <h1>Image Gallery</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= esc(site_url('/'), 'attr') ?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Image Gallery</li>
      </ol>
    </nav>
  </div>
</section>

<section class="section-pad">
  <div class="container">
    <!-- Switcher -->
    <div class="d-flex justify-content-center gap-2 mb-4">
      <a href="<?= esc(site_url('gallery/images'), 'attr') ?>" class="gallery-switch-btn active"><i class="bi bi-images me-2"></i>Photo Gallery</a>
      <a href="<?= esc(site_url('gallery/videos'), 'attr') ?>" class="gallery-switch-btn"><i class="bi bi-play-btn me-2"></i>Video Gallery</a>
    </div>

    <!-- Category Filter Pills -->
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
      <button type="button" class="filter-pill active" data-filter="all">All Photos</button>
      <?php foreach ($categories as $slug => $label): ?>
        <button type="button" class="filter-pill" data-filter="<?= esc($slug, 'attr') ?>"><?= esc($label) ?></button>
      <?php endforeach; ?>
    </div>

    <?php if (empty($images)): ?>
      <div class="alert alert-light border text-center py-5">No gallery photos uploaded yet.</div>
    <?php else: ?>
      <div class="row g-4" id="galleryGrid">
        <?php foreach ($images as $img): ?>
          <?php
          $src    = base_url('uploads/gallery/' . $img['image']);
          $fitMod = gallery_fit_class($img['image'], 'gallery');
          ?>
          <div class="col-sm-6 col-lg-4 gallery-item" data-category="<?= esc($img['category'], 'attr') ?>">
            <div class="gallery-photo-card<?= esc($fitMod) ?>" role="button" tabindex="0" data-lightbox-src="<?= esc($src, 'attr') ?>" data-lightbox-caption="<?= esc($img['title'], 'attr') ?>">
              <img src="<?= esc($src, 'attr') ?>" alt="<?= esc($img['title'], 'attr') ?>" loading="lazy">
              <div class="gallery-photo-overlay">
                <div>
                  <span class="gallery-cat-badge"><?= esc($categories[$img['category']] ?? ucfirst($img['category'])) ?></span>
                  <div class="fw-semibold text-white small mt-1"><?= esc($img['title']) ?></div>
                </div>
                <span class="gallery-zoom-pill"><i class="bi bi-zoom-in"></i></span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div id="galleryEmptyState" class="alert alert-light border text-center py-4 mt-4 d-none">
        No photos in this category yet.
      </div>
    <?php endif; ?>
  </div>
</section>

<?= $this->endSection() ?>
