<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($pageTitle ?? ($settings['site_name'] ?? 'SHHIMMERSIP AQUA')) ?></title>
  <meta name="description" content="<?= esc($metaDesc ?? ($settings['description'] ?? '')) ?>">
  <meta name="theme-color" content="#0b2559" media="(prefers-color-scheme: light)">
  <meta name="theme-color" content="#0a1228" media="(prefers-color-scheme: dark)">
  <!-- Apply saved/system theme before first paint to avoid a flash of the wrong theme -->
  <script>
    (function () {
      try {
        var saved = localStorage.getItem('shhimmersip-theme');
        var theme = saved || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        var root = document.documentElement;
        root.dataset.bsTheme = theme;
        root.dataset.theme = theme;
      } catch (e) {}
    })();
  </script>
  <?php if (! empty($settings['favicon'])): ?>
    <link rel="icon" type="image/png" href="<?= esc(base_url('uploads/branding/' . $settings['favicon']), 'attr') ?>">
  <?php else: ?>
    <link rel="icon" type="image/png" href="<?= esc(base_url('assets/images/v-mark.png'), 'attr') ?>">
  <?php endif; ?>
  <!-- Optional Google Font (graceful fallback to system-ui / Segoe UI offline) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Local Bootstrap 5.3.3 & Bootstrap Icons 1.11.3 -->
  <link rel="stylesheet" href="<?= esc(base_url('assets/vendor/bootstrap.min.css'), 'attr') ?>">
  <link rel="stylesheet" href="<?= esc(base_url('assets/vendor/bootstrap-icons.min.css'), 'attr') ?>">
  <link rel="stylesheet" href="<?= esc(base_url('assets/css/style.css') . '?v=2.0', 'attr') ?>">
</head>
<body>

<?php
$siteName   = $settings['site_name'] ?? 'SHHIMMERSIP AQUA';
$company    = $settings['company_name'] ?? 'Vishwapream Foods pvt ltd';
$logoSrc    = ! empty($settings['logo'])
    ? base_url('uploads/branding/' . $settings['logo'])
    : base_url('assets/images/logo-full.png');
$phoneClean = preg_replace('/[^0-9+]/', '', (string) ($settings['phone'] ?? ''));
$currentNav = $activeNav ?? '';
$socials    = [
    'facebook_url'  => ['icon' => 'bi-facebook',  'label' => 'Facebook'],
    'instagram_url' => ['icon' => 'bi-instagram', 'label' => 'Instagram'],
    'youtube_url'   => ['icon' => 'bi-youtube',   'label' => 'YouTube'],
    'linkedin_url'  => ['icon' => 'bi-linkedin',  'label' => 'LinkedIn'],
    'twitter_url'   => ['icon' => 'bi-twitter-x', 'label' => 'Twitter / X'],
];
?>

<nav class="navbar navbar-expand-lg site-navbar sticky-top">
  <div class="container">
    <a class="brand-lockup" href="<?= esc(site_url('/'), 'attr') ?>">
      <img src="<?= esc($logoSrc, 'attr') ?>" alt="<?= esc($siteName, 'attr') ?>" class="logo-wordmark">
      <span class="brand-divider d-none d-xl-inline-block"></span>
      <img src="<?= esc(base_url('assets/images/logo-tagline.png'), 'attr') ?>" alt="<?= esc($settings['tagline'] ?? 'Love For Purity', 'attr') ?>" class="logo-tagline d-none d-xl-block">
    </a>

    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link<?= is_active_nav('home', $currentNav) ?>" href="<?= esc(site_url('/'), 'attr') ?>">Home</a></li>
        <li class="nav-item"><a class="nav-link<?= is_active_nav('about', $currentNav) ?>" href="<?= esc(site_url('about'), 'attr') ?>">About Us</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle<?= is_active_nav('products', $currentNav) ?>" href="<?= esc(site_url('products'), 'attr') ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">Products</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item fw-semibold" href="<?= esc(site_url('products'), 'attr') ?>">All Products</a></li>
            <?php if (! empty($navProducts)): ?>
              <li><hr class="dropdown-divider my-1"></li>
              <?php foreach ($navProducts as $np): ?>
                <li><a class="dropdown-item" href="<?= esc(site_url('products/' . $np['slug']), 'attr') ?>"><?= esc($np['pack_size']) ?> Bottle</a></li>
              <?php endforeach; ?>
            <?php endif; ?>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link<?= is_active_nav('quality', $currentNav) ?>" href="<?= esc(site_url('quality'), 'attr') ?>">Quality</a></li>
        <li class="nav-item"><a class="nav-link<?= is_active_nav('sustainability', $currentNav) ?>" href="<?= esc(site_url('sustainability'), 'attr') ?>">Sustainability</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle<?= is_active_nav('gallery', $currentNav) ?>" href="<?= esc(site_url('gallery/images'), 'attr') ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">Media</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?= esc(site_url('gallery/images'), 'attr') ?>"><i class="bi bi-images me-2 text-primary"></i>Image Gallery</a></li>
            <li><a class="dropdown-item" href="<?= esc(site_url('gallery/videos'), 'attr') ?>"><i class="bi bi-play-btn me-2 text-primary"></i>Video Gallery</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link<?= is_active_nav('contact', $currentNav) ?>" href="<?= esc(site_url('contact'), 'attr') ?>">Contact Us</a></li>
      </ul>

      <div class="d-flex align-items-center gap-2 gap-xl-3 mt-3 mt-lg-0">
        <button type="button" id="themeToggleBtn" class="theme-toggle-btn" aria-label="Switch to dark theme" title="Switch to dark theme">
          <i class="bi bi-moon-stars-fill"></i>
        </button>
        <?php if (! empty($settings['phone'])): ?>
          <a href="tel:<?= esc($phoneClean, 'attr') ?>" class="nav-phone d-none d-xl-inline-flex align-items-center gap-2" title="Customer Care">
            <span class="nav-phone-dot"><i class="bi bi-telephone-fill"></i></span>
            <span><?= esc($settings['phone']) ?></span>
          </a>
        <?php endif; ?>
        <a href="<?= esc(site_url('contact') . '#enquiry', 'attr') ?>" class="btn btn-brand btn-sm nav-cta-btn rounded-pill">
          Enquiry Now <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>
    </div>
  </div>
  <div class="nav-scroll-progress" id="navScrollProgress" aria-hidden="true"></div>
</nav>

<main>
  <?= $this->renderSection('content') ?>
</main>

<footer class="site-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="d-flex align-items-center gap-2 mb-3">
          <img src="<?= esc(base_url('assets/images/logo-wordmark-white.png'), 'attr') ?>" alt="<?= esc($siteName, 'attr') ?>" style="height:34px;">
        </div>
        <p class="small mb-3" style="line-height:1.65;">
          <?= esc($settings['description'] ?? '') ?>
          <?php if ($company !== ''): ?>
            <br>Manufactured &amp; marketed by <strong class="text-white"><?= esc($company) ?></strong>.
          <?php endif; ?>
        </p>
        <?php if (! empty($settings['fssai_no'])): ?>
          <div class="small mb-3">
            <span class="badge bg-white bg-opacity-10 text-light border border-light border-opacity-25 fw-normal px-2 py-1">
              FSSAI Lic. No.: <?= esc($settings['fssai_no']) ?>
            </span>
          </div>
        <?php endif; ?>

        <div class="d-flex gap-2">
          <?php foreach ($socials as $field => $meta): ?>
            <?php $href = safe_internal_or_http_url($settings[$field] ?? '', ''); ?>
            <?php if ($href !== '' && str_starts_with($href, 'http')): ?>
              <a href="<?= esc($href, 'attr') ?>" target="_blank" rel="noopener noreferrer" class="social-circle" aria-label="<?= esc($meta['label'], 'attr') ?>">
                <i class="bi <?= esc($meta['icon'], 'attr') ?>"></i>
              </a>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="col-6 col-lg-2">
        <h6>Quick Links</h6>
        <ul class="footer-links">
          <li><a href="<?= esc(site_url('/'), 'attr') ?>">Home</a></li>
          <li><a href="<?= esc(site_url('about'), 'attr') ?>">About Us</a></li>
          <li><a href="<?= esc(site_url('quality'), 'attr') ?>">Quality &amp; Purity</a></li>
          <li><a href="<?= esc(site_url('sustainability'), 'attr') ?>">Sustainability</a></li>
          <li><a href="<?= esc(site_url('gallery/images'), 'attr') ?>">Image Gallery</a></li>
          <li><a href="<?= esc(site_url('gallery/videos'), 'attr') ?>">Video Gallery</a></li>
          <li><a href="<?= esc(site_url('contact'), 'attr') ?>">Contact Us</a></li>
        </ul>
      </div>

      <div class="col-6 col-lg-2">
        <h6>Our Products</h6>
        <ul class="footer-links">
          <?php foreach (array_slice($navProducts ?? [], 0, 5) as $np): ?>
            <li><a href="<?= esc(site_url('products/' . $np['slug']), 'attr') ?>"><?= esc($np['pack_size']) ?> Bottle</a></li>
          <?php endforeach; ?>
          <li><a href="<?= esc(site_url('products'), 'attr') ?>">View Full Range</a></li>
        </ul>
      </div>

      <div class="col-lg-4">
        <h6>Contact &amp; Branches</h6>
        <ul class="footer-links small">
          <?php foreach ($footerBranches ?? [] as $fb): ?>
            <li class="d-flex gap-2 mb-2">
              <i class="bi <?= ! empty($fb['is_primary']) ? 'bi-geo-alt-fill' : 'bi-building-fill' ?> text-info mt-1"></i>
              <span>
                <strong class="text-white"><?= esc($fb['label_badge'] ?: $fb['title']) ?>:</strong>
                <?= esc($fb['address']) ?><?= ! empty($fb['pincode']) ? ' – ' . esc($fb['pincode']) : '' ?><?= ! empty($fb['state']) ? ', ' . esc($fb['state']) : '' ?>
              </span>
            </li>
          <?php endforeach; ?>
          <?php if (! empty($settings['phone'])): ?>
            <li class="d-flex gap-2 mb-2">
              <i class="bi bi-telephone-fill text-info"></i>
              <a href="tel:<?= esc($phoneClean, 'attr') ?>"><?= esc($settings['phone']) ?></a>
            </li>
          <?php endif; ?>
          <?php if (! empty($settings['email'])): ?>
            <li class="d-flex gap-2">
              <i class="bi bi-envelope-fill text-info"></i>
              <a href="mailto:<?= esc($settings['email'], 'attr') ?>"><?= esc($settings['email']) ?></a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>

    <div class="footer-bottom d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
      <div>&copy; <?= date('Y') ?> <strong><?= esc($siteName) ?></strong><?= $company !== '' ? ' — ' . esc($company) : '' ?>. All rights reserved.</div>
      <div class="d-flex align-items-center gap-3">
        <?php if (! empty($brochurePdf)): ?>
          <a href="<?= esc(base_url('uploads/products/pdfs/' . $brochurePdf), 'attr') ?>" target="_blank" rel="noopener">
            <i class="bi bi-file-earmark-pdf me-1"></i>Product Brochure
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</footer>

<?php
$waNumber    = trim((string) ($settings['whatsapp_number'] ?? ''));
$waHomeOnly  = ! empty($settings['whatsapp_home_only']);
$showWaFloat = $waNumber !== '' && (! $waHomeOnly || ! empty($isHomePage));
?>
<!-- Back to Top & Floating WhatsApp Stack -->
<div class="floating-dock">
  <button type="button" id="backToTopBtn" class="back-to-top-btn" aria-label="Back to top" title="Back to top">
    <i class="bi bi-arrow-up"></i>
  </button>
  <?php if ($showWaFloat): ?>
    <a href="<?= esc(whatsapp_url($waNumber, (string) ($settings['whatsapp_message'] ?? '')), 'attr') ?>"
       target="_blank"
       rel="noopener noreferrer"
       class="whatsapp-float"
       aria-label="Chat on WhatsApp">
      <i class="bi bi-whatsapp"></i>
      <span class="wa-tooltip">Chat on WhatsApp</span>
    </a>
  <?php endif; ?>
</div>

<!-- Shared Image Lightbox Modal -->
<div class="modal fade" id="imageLightboxModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-dark border-0 rounded-4 overflow-hidden">
      <div class="modal-header border-0 py-2 px-3">
        <p class="modal-title text-white small mb-0" id="lightboxCaption"></p>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-2 text-center">
        <img id="lightboxImg" src="" alt="Preview" class="img-fluid rounded-3" style="max-height:78vh;object-fit:contain;">
      </div>
    </div>
  </div>
</div>

<!-- Shared YouTube Video Modal -->
<div class="modal fade" id="videoPlayerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-dark border-0 rounded-4 overflow-hidden">
      <div class="modal-header border-0 py-2 px-3">
        <h6 class="modal-title text-white mb-0" id="videoModalTitle">Video</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <div class="ratio ratio-16x9">
          <iframe id="videoModalIframe" src="" title="YouTube video player" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->renderSection('modals') ?>

<script src="<?= esc(base_url('assets/vendor/jquery.min.js'), 'attr') ?>"></script>
<script src="<?= esc(base_url('assets/vendor/bootstrap.bundle.min.js'), 'attr') ?>"></script>
<script src="<?= esc(base_url('assets/js/main.js') . '?v=2.0', 'attr') ?>"></script>
</body>
</html>
