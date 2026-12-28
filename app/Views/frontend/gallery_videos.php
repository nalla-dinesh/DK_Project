<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<section class="page-banner" style="background-image: url('<?= esc(base_url('assets/images/banner-splash.jpg'), 'attr') ?>');">
  <div class="container">
    <h1>Video Gallery</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= esc(site_url('/'), 'attr') ?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Video Gallery</li>
      </ol>
    </nav>
  </div>
</section>

<section class="section-pad">
  <div class="container">
    <div class="d-flex justify-content-center gap-2 mb-5">
      <a href="<?= esc(site_url('gallery/images'), 'attr') ?>" class="gallery-switch-btn"><i class="bi bi-images me-2"></i>Photo Gallery</a>
      <a href="<?= esc(site_url('gallery/videos'), 'attr') ?>" class="gallery-switch-btn active"><i class="bi bi-play-btn me-2"></i>Video Gallery</a>
    </div>

    <?php if (empty($videos)): ?>
      <div class="alert alert-light border text-center py-5">No videos added yet.</div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($videos as $vid): ?>
          <?php
          $fallback = 'https://img.youtube.com/vi/' . $vid['youtube_id'] . '/hqdefault.jpg';
          $thumb    = ! empty($vid['thumbnail']) ? base_url('uploads/videos/' . $vid['thumbnail']) : $fallback;
          ?>
          <div class="col-md-6 col-lg-4">
            <div class="video-card h-100" role="button" data-youtube-id="<?= esc($vid['youtube_id'], 'attr') ?>" data-video-title="<?= esc($vid['title'], 'attr') ?>">
              <div class="video-thumb-wrap">
                <img src="<?= esc($thumb, 'attr') ?>" onerror="this.onerror=null;this.src='<?= esc($fallback, 'attr') ?>'" alt="<?= esc($vid['title'], 'attr') ?>" loading="lazy">
                <div class="video-play-btn"><i class="bi bi-play-fill"></i></div>
                <?php if (! empty($vid['duration'])): ?>
                  <span class="video-duration"><?= esc($vid['duration']) ?></span>
                <?php endif; ?>
              </div>
              <div class="p-3">
                <h6 class="fw-bold mb-1"><?= esc($vid['title']) ?></h6>
                <?php if (! empty($vid['description'])): ?>
                  <p class="small text-muted mb-0"><?= esc($vid['description']) ?></p>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?= $this->endSection() ?>
