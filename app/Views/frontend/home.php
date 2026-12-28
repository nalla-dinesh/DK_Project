<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<?php
$siteName   = $settings['site_name'] ?? 'SHHIMMERSIP AQUA';
$company    = $settings['company_name'] ?? 'Vishwapream Foods pvt ltd';
$phoneClean = preg_replace('/[^0-9+]/', '', (string) ($settings['phone'] ?? ''));
$slideCount = is_array($sliders ?? null) ? count($sliders) : 0;
$packCount  = max((int) ($totalProducts ?? 0), is_array($products ?? null) ? count($products) : 0);
?>

<!-- Hero Slider 2.0 (Dynamic from sliders table — uncropped + auto-play) -->
<?php if ($slideCount > 0): ?>
<section class="hero-carousel" aria-label="Featured highlights">
  <div id="homeHeroCarousel"
       class="carousel slide carousel-fade"
       data-bs-ride="carousel"
       data-bs-interval="4000"
       data-bs-pause="false"
       data-bs-touch="true">

    <div class="carousel-inner">
      <?php foreach ($sliders as $i => $s): ?>
        <?php
        $isDark     = ($s['theme'] ?? 'light') === 'dark';
        $themeClass = $isDark ? 'hero-slide-dark' : 'hero-slide-light';
        $imgUrl     = base_url('uploads/sliders/' . $s['image']);
        $imgRatio   = upload_image_ratio('sliders', $s['image']);
        $fitClass   = ($imgRatio !== null && $imgRatio > 2.35) ? 'hero-fit-cover' : 'hero-fit-contain';
        $btn1Href   = safe_internal_or_http_url($s['btn1_link'] ?? '', '#');
        $btn2Href   = safe_internal_or_http_url($s['btn2_link'] ?? '', '#');
        $btn2Class  = $isDark ? 'btn-outline-light-soft' : 'btn-outline-brand';
        $headingTag = $i === 0 ? 'h1' : 'h2';
        ?>
        <div class="carousel-item <?= $i === 0 ? 'active ' : '' ?><?= esc($themeClass, 'attr') ?>">
          <!-- Color-matched ambient backdrop (fills wide monitors seamlessly with zero hard seams) -->
          <img src="<?= esc($imgUrl, 'attr') ?>" alt="" class="hero-bg-blur" aria-hidden="true" loading="<?= $i === 0 ? 'eager' : 'lazy' ?>" decoding="async">
          <!-- Crisp uncropped primary slide photo -->
          <img src="<?= esc($imgUrl, 'attr') ?>"
               alt="<?= esc($s['title'], 'attr') ?>"
               class="hero-bg-img <?= esc($fitClass, 'attr') ?>"
               <?= $imgRatio !== null ? 'data-img-ratio="' . esc((string) $imgRatio, 'attr') . '"' : '' ?>
               loading="<?= $i === 0 ? 'eager' : 'lazy' ?>"
               decoding="async">
          <!-- Directional readability scrim -->
          <div class="hero-scrim" aria-hidden="true"></div>

          <div class="container hero-inner">
            <div class="hero-content">
              <?php if (! empty($s['eyebrow'])): ?>
                <div class="hero-anim hero-anim-1">
                  <span class="hero-eyebrow-pill">
                    <i class="bi bi-droplet-fill"></i><?= esc($s['eyebrow']) ?>
                  </span>
                </div>
              <?php endif; ?>

              <<?= $headingTag ?> class="hero-title hero-anim hero-anim-2"><?= esc($s['title']) ?></<?= $headingTag ?>>
              <div class="hero-accent-bar hero-anim hero-anim-2"></div>

              <?php if (! empty($s['subtitle'])): ?>
                <p class="hero-subtitle hero-anim hero-anim-3"><?= esc($s['subtitle']) ?></p>
              <?php endif; ?>

              <?php if (! empty($s['show_badges'])): ?>
                <div class="hero-badges hero-anim hero-anim-4">
                  <div class="hero-badge-item">
                    <div class="hero-badge-circle"><i class="bi bi-droplet"></i></div>
                    <div class="hero-badge-label">Purified<br>&amp; Safe</div>
                  </div>
                  <div class="hero-badge-item">
                    <div class="hero-badge-circle"><i class="bi bi-shield-check"></i></div>
                    <div class="hero-badge-label">Hygienic<br>Bottling</div>
                  </div>
                  <div class="hero-badge-item">
                    <div class="hero-badge-circle"><i class="bi bi-hexagon"></i></div>
                    <div class="hero-badge-label">Added<br>Minerals</div>
                  </div>
                  <div class="hero-badge-item">
                    <div class="hero-badge-circle"><i class="bi bi-flower2"></i></div>
                    <div class="hero-badge-label">Refreshingly<br>Pure</div>
                  </div>
                </div>
              <?php endif; ?>

              <?php if (! empty($s['btn1_text']) || ! empty($s['btn2_text'])): ?>
                <div class="d-flex flex-wrap gap-2 gap-sm-3 mt-3 hero-anim hero-anim-5">
                  <?php if (! empty($s['btn1_text'])): ?>
                    <a href="<?= esc($btn1Href, 'attr') ?>" class="btn btn-brand btn-lg-hero rounded-pill">
                      <?= esc($s['btn1_text']) ?> <i class="bi bi-arrow-right ms-1 btn-arrow"></i>
                    </a>
                  <?php endif; ?>
                  <?php if (! empty($s['btn2_text'])): ?>
                    <a href="<?= esc($btn2Href, 'attr') ?>" class="btn <?= esc($btn2Class, 'attr') ?> btn-lg-hero rounded-pill">
                      <?= esc($s['btn2_text']) ?>
                    </a>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if ($slideCount > 1): ?>
      <button class="carousel-control-prev hero-nav-wrap" type="button" data-bs-target="#homeHeroCarousel" data-bs-slide="prev" aria-label="Previous slide">
        <span class="hero-nav-btn"><i class="bi bi-chevron-left"></i></span>
      </button>
      <button class="carousel-control-next hero-nav-wrap" type="button" data-bs-target="#homeHeroCarousel" data-bs-slide="next" aria-label="Next slide">
        <span class="hero-nav-btn"><i class="bi bi-chevron-right"></i></span>
      </button>

      <!-- Progress-bar indicator dock + Play/Pause -->
      <div class="hero-controls-dock">
        <div class="carousel-indicators hero-indicators m-0 position-static">
          <?php foreach ($sliders as $i => $s): ?>
            <button type="button"
                    data-bs-target="#homeHeroCarousel"
                    data-bs-slide-to="<?= $i ?>"
                    class="<?= $i === 0 ? 'active' : '' ?>"
                    <?= $i === 0 ? 'aria-current="true"' : '' ?>
                    aria-label="Slide <?= $i + 1 ?>">
              <span class="indicator-fill"></span>
            </button>
          <?php endforeach; ?>
        </div>
        <span class="hero-dock-sep" aria-hidden="true"></span>
        <span class="hero-slide-counter" id="heroSlideCounter">01 / <?= str_pad((string) $slideCount, 2, '0', STR_PAD_LEFT) ?></span>
        <button type="button" class="hero-play-btn" id="heroTogglePlay" aria-label="Pause slideshow" title="Pause slideshow">
          <i class="bi bi-pause-fill"></i>
        </button>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<!-- Floating 4-Column Feature Strip -->
<section class="hero-feature-strip"<?= $slideCount === 0 ? ' style="margin-top:2rem;"' : '' ?>>
  <div class="container">
    <div class="feature-strip-card">
      <div class="row g-0">
        <div class="col-md-6 col-lg-3 feature-strip-item">
          <div class="feature-strip-icon"><i class="bi bi-cup-straw"></i></div>
          <div>
            <div class="feature-strip-title">Multiple Pack Sizes</div>
            <div class="feature-strip-sub">250 ml to 2 L Range</div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 feature-strip-item">
          <div class="feature-strip-icon"><i class="bi bi-award"></i></div>
          <div>
            <div class="feature-strip-title">Strict Quality Control</div>
            <div class="feature-strip-sub">Lab-Tested Every Batch</div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 feature-strip-item">
          <div class="feature-strip-icon"><i class="bi bi-droplet-half"></i></div>
          <div>
            <div class="feature-strip-title">Essential Minerals</div>
            <div class="feature-strip-sub">Balanced Crisp Taste</div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 feature-strip-item">
          <div class="feature-strip-icon"><i class="bi bi-recycle"></i></div>
          <div>
            <div class="feature-strip-title">Eco-Friendly PET</div>
            <div class="feature-strip-sub">100% Recyclable</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- About Snapshot -->
<?php
$aboutDesc    = trim((string) ($about['description'] ?? ''));
$aboutParts   = preg_split('/\R{2,}/', $aboutDesc) ?: [$aboutDesc];
$aboutExcerpt = $aboutParts[0] ?? '';
$aboutImg     = ! empty($about['feature_image'])
    ? base_url('uploads/about/' . $about['feature_image'])
    : base_url('assets/images/banner-ripple.jpg');
?>
<section class="section-pad">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal-item">
        <div class="about-frame">
          <div class="about-frame-accent" aria-hidden="true"></div>
          <div class="about-frame-dots" aria-hidden="true"></div>
          <div class="about-frame-media">
            <img src="<?= esc($aboutImg, 'attr') ?>" alt="<?= esc($siteName, 'attr') ?> Facility" loading="lazy">
          </div>
          <div class="about-float-chip">
            <span class="about-chip-icon"><i class="bi bi-shield-fill-check"></i></span>
            <div class="lh-sm">
              <div class="fw-bold small" style="color:var(--brand-navy);">UV + O<sub>3</sub></div>
              <div class="text-muted" style="font-size:0.72rem;">Treated &amp; Sealed</div>
            </div>
          </div>
          <div class="about-brand-card">
            <img src="<?= esc(base_url('assets/images/v-mark.png'), 'attr') ?>" alt="V" style="height:30px;">
            <div class="lh-sm">
              <div class="fw-bold small" style="color:var(--brand-navy);"><?= esc($company) ?></div>
              <div class="text-muted" style="font-size:0.74rem;"><?= esc($settings['tagline'] ?? 'Love For Purity') ?></div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-6 reveal-item">
        <div class="section-eyebrow">About <?= esc($siteName) ?></div>
        <div class="section-bar"></div>
        <?php if ($slideCount === 0): ?>
          <h1 class="h2 section-heading mb-3"><?= esc($about['heading'] ?? 'Delivering Pure & Safe Drinking Water') ?></h1>
        <?php else: ?>
          <h2 class="section-heading mb-3"><?= esc($about['heading'] ?? 'Delivering Pure & Safe Drinking Water') ?></h2>
        <?php endif; ?>
        <p class="mb-4 text-secondary" style="line-height:1.8;font-size:0.99rem;"><?= esc($aboutExcerpt) ?></p>
        <div class="row g-2 g-sm-3 mb-4">
          <div class="col-6">
            <div class="check-tile"><i class="bi bi-check-circle-fill"></i><span>6-Stage Purification</span></div>
          </div>
          <div class="col-6">
            <div class="check-tile"><i class="bi bi-check-circle-fill"></i><span>Balanced Minerals</span></div>
          </div>
          <div class="col-6">
            <div class="check-tile"><i class="bi bi-check-circle-fill"></i><span>Tamper-Evident Seals</span></div>
          </div>
          <div class="col-6">
            <div class="check-tile"><i class="bi bi-check-circle-fill"></i><span>100% Recyclable PET</span></div>
          </div>
        </div>
        <div class="d-flex flex-wrap gap-2 gap-sm-3">
          <a href="<?= esc(site_url('about'), 'attr') ?>" class="btn btn-brand rounded-pill px-4">
            Know More <i class="bi bi-arrow-right ms-1 btn-arrow"></i>
          </a>
          <a href="<?= esc(site_url('quality'), 'attr') ?>" class="btn btn-outline-brand rounded-pill px-4">
            Quality Standards
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Factual Purity & Highlights Band -->
<section class="stats-band">
  <div class="container position-relative" style="z-index:2;">
    <div class="row g-4 text-center">
      <div class="col-6 col-lg-3 stats-col">
        <div class="stats-value">6-Stage</div>
        <div class="stats-label">Multi-Step Purification</div>
      </div>
      <div class="col-6 col-lg-3 stats-col">
        <div class="stats-value"><?= $packCount ?> Sizes</div>
        <div class="stats-label">Convenient PET Packs</div>
      </div>
      <div class="col-6 col-lg-3 stats-col">
        <div class="stats-value">100%</div>
        <div class="stats-label">Recyclable PET Bottles</div>
      </div>
      <div class="col-6 col-lg-3 stats-col">
        <div class="stats-value">UV + O<sub>3</sub></div>
        <div class="stats-label">Dual Disinfection</div>
      </div>
    </div>
  </div>
</section>

<!-- Products Showcase -->
<?php if (! empty($products)): ?>
<section class="section-pad section-soft">
  <div class="container">
    <div class="text-center mx-auto mb-5 reveal-item" style="max-width:620px;">
      <div class="section-eyebrow">Our Product Range</div>
      <div class="section-bar mx-auto"></div>
      <h2 class="section-heading mb-2">Packaged Drinking Water Range</h2>
      <p class="text-muted mb-0">A range of convenient, hygienic pack sizes to keep you hydrated at home, work, travel, and celebrations.</p>
    </div>

    <div class="row g-4">
      <?php foreach ($products as $p): ?>
        <?php $cover = ! empty($p['cover_image']) ? base_url('uploads/products/covers/' . $p['cover_image']) : base_url('assets/images/v-mark.png'); ?>
        <div class="col-sm-6 col-lg-3 reveal-item">
          <a href="<?= esc(site_url('products/' . $p['slug']), 'attr') ?>" class="product-card">
            <div class="product-card-img-wrap">
              <?php if (! empty($p['badge_label'])): ?>
                <span class="product-badge-chip"><?= esc($p['badge_label']) ?></span>
              <?php endif; ?>
              <img src="<?= esc($cover, 'attr') ?>" alt="<?= esc($p['name'], 'attr') ?>" class="<?= esc($p['bottle_scale'] ?: 'bottle-scale-lg', 'attr') ?>" loading="lazy">
            </div>
            <div class="product-card-body">
              <div class="product-size-title"><?= esc($p['pack_size']) ?></div>
              <div class="product-tagline"><?= esc($p['short_tagline'] ?: $p['badge_label']) ?></div>
              <div class="d-flex align-items-center justify-content-center gap-2">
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

    <div class="text-center mt-5">
      <a href="<?= esc(site_url('products'), 'attr') ?>" class="btn btn-outline-brand rounded-pill px-4">
        Explore All Pack Sizes <i class="bi bi-arrow-right ms-1 btn-arrow"></i>
      </a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Quality & 6-Step Purification Strip -->
<section class="section-pad">
  <div class="container">
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-5 gap-3 reveal-item">
      <div>
        <div class="section-eyebrow">Quality &amp; Purity</div>
        <div class="section-bar"></div>
        <h2 class="section-heading mb-1">Our Purification Process</h2>
        <p class="text-muted mb-0">Every drop passes through rigorous purification and testing before tamper-evident sealing.</p>
      </div>
      <a href="<?= esc(site_url('quality'), 'attr') ?>" class="btn btn-outline-brand rounded-pill btn-sm px-4 py-2 align-self-start align-self-md-end">
        View Full Process <i class="bi bi-arrow-right ms-1 btn-arrow"></i>
      </a>
    </div>

    <div class="process-track-wrap reveal-item">
      <div class="process-track-line d-none d-lg-block" aria-hidden="true"></div>
      <div class="process-grid">
        <div class="process-step">
          <span class="process-num">01</span>
          <div class="process-icon"><i class="bi bi-droplet"></i></div>
          <div class="process-title">Raw Water Intake</div>
          <div class="process-desc">Controlled source screening</div>
        </div>
        <div class="process-step">
          <span class="process-num">02</span>
          <div class="process-icon"><i class="bi bi-funnel"></i></div>
          <div class="process-title">Multi-Stage Filtration</div>
          <div class="process-desc">Sand &amp; carbon clarity</div>
        </div>
        <div class="process-step">
          <span class="process-num">03</span>
          <div class="process-icon"><i class="bi bi-layers"></i></div>
          <div class="process-title">RO Purification</div>
          <div class="process-desc">Fine membrane treatment</div>
        </div>
        <div class="process-step">
          <span class="process-num">04</span>
          <div class="process-icon"><i class="bi bi-sun"></i></div>
          <div class="process-title">UV Sterilization</div>
          <div class="process-desc">Ultraviolet protection</div>
        </div>
        <div class="process-step">
          <span class="process-num">05</span>
          <div class="process-icon"><span class="fw-bold fs-5">O<sub>3</sub></span></div>
          <div class="process-title">Ozonation</div>
          <div class="process-desc">Freshness &amp; disinfection</div>
        </div>
        <div class="process-step">
          <span class="process-num">06</span>
          <div class="process-icon"><i class="bi bi-clipboard2-check"></i></div>
          <div class="process-title">Quality Testing</div>
          <div class="process-desc">Lab-checked each batch</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Dynamic Gallery Showcase (synced live with Admin → Image Gallery) -->
<?php if (! empty($galleryPreview)): ?>
<section class="section-pad section-soft">
  <div class="container">
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-5 gap-3 reveal-item">
      <div>
        <div class="section-eyebrow">Media &amp; Gallery</div>
        <div class="section-bar"></div>
        <h2 class="section-heading mb-1">Inside Our Plant &amp; Products</h2>
        <p class="text-muted mb-0">A glimpse into our packaging line, testing standards, and bottle lineup. Click any photo to enlarge.</p>
      </div>
      <div class="d-flex flex-wrap gap-2 align-self-start align-self-md-end">
        <a href="<?= esc(site_url('gallery/videos'), 'attr') ?>" class="btn btn-outline-brand rounded-pill btn-sm px-3 py-2">
          <i class="bi bi-play-btn me-1"></i>Videos
        </a>
        <a href="<?= esc(site_url('gallery/images'), 'attr') ?>" class="btn btn-brand rounded-pill btn-sm px-4 py-2">
          Full Gallery <i class="bi bi-arrow-right ms-1 btn-arrow"></i>
        </a>
      </div>
    </div>

    <div class="row g-4">
      <?php foreach ($galleryPreview as $img): ?>
        <?php
        $src      = base_url('uploads/gallery/' . $img['image']);
        $fitMod   = gallery_fit_class($img['image'], 'gallery');
        $catLabel = $galleryCategories[$img['category']] ?? ucfirst((string) $img['category']);
        ?>
        <div class="col-sm-6 col-lg-4 reveal-item">
          <div class="gallery-photo-card<?= esc($fitMod) ?>"
               role="button"
               tabindex="0"
               data-lightbox-src="<?= esc($src, 'attr') ?>"
               data-lightbox-caption="<?= esc($img['title'], 'attr') ?>">
            <img src="<?= esc($src, 'attr') ?>" alt="<?= esc($img['title'], 'attr') ?>" loading="lazy">
            <div class="gallery-photo-overlay">
              <div>
                <span class="gallery-cat-badge"><?= esc($catLabel) ?></span>
                <div class="fw-semibold text-white small mt-1"><?= esc($img['title']) ?></div>
              </div>
              <span class="gallery-zoom-pill"><i class="bi bi-zoom-in"></i></span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Sustainability Highlight -->
<section class="section-pad">
  <div class="container">
    <div class="sustain-banner reveal-item"
         style="background-image: linear-gradient(100deg, rgba(6, 40, 20, 0.94) 0%, rgba(13, 68, 35, 0.84) 54%, rgba(13, 68, 35, 0.45) 100%), url('<?= esc(base_url('assets/images/banner-sustainability.jpg'), 'attr') ?>');">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <span class="sustain-pill-badge"><i class="bi bi-recycle me-1"></i>Care for People &amp; Planet</span>
          <h2 class="text-white section-heading mt-3 mb-3">Committed to Responsible Packaging</h2>
          <p class="mb-4" style="color:rgba(236, 253, 245, 0.85);line-height:1.75;max-width:560px;">
            Our bottles are made from recyclable PET with a printed recycle value of <strong class="text-white">Rs. 15/kg in Maharashtra</strong>. Please crush the bottle after use to help support a cleaner future.
          </p>
          <a href="<?= esc(site_url('sustainability'), 'attr') ?>" class="btn btn-light rounded-pill fw-semibold text-success px-4 py-2">
            Our Sustainability Efforts <i class="bi bi-arrow-right ms-1 btn-arrow"></i>
          </a>
        </div>
        <div class="col-lg-5">
          <div class="row g-3">
            <div class="col-4 col-lg-6">
              <div class="sustain-glass-stat">
                <div class="sustain-stat-val">Rs. 15/kg</div>
                <div class="sustain-stat-lbl">Recycle Value (MH)</div>
              </div>
            </div>
            <div class="col-4 col-lg-6">
              <div class="sustain-glass-stat">
                <div class="sustain-stat-val">100%</div>
                <div class="sustain-stat-lbl">Recyclable PET</div>
              </div>
            </div>
            <div class="col-4 col-lg-12">
              <div class="sustain-glass-stat d-flex align-items-center gap-3 text-start justify-content-center justify-content-lg-start">
                <span class="sustain-stat-icon d-none d-lg-inline-flex"><i class="bi bi-tree"></i></span>
                <div>
                  <div class="sustain-stat-val">Crush After Use</div>
                  <div class="sustain-stat-lbl">Dispose responsibly in a recycling bin</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Bulk Orders & Distributorship CTA -->
<section class="pb-5">
  <div class="container">
    <div class="cta-banner reveal-item">
      <div class="row align-items-center g-4 position-relative" style="z-index:2;">
        <div class="col-lg-7">
          <div class="cta-eyebrow">Wholesale · Events · Retail · Offices</div>
          <h2 class="text-white mb-2 fw-bold">Need Bulk Supply or Distributorship?</h2>
          <p class="mb-0" style="color:rgba(224, 242, 254, 0.88);">
            Partner with <?= esc($siteName) ?> for reliable packaged drinking water supply across events, hospitality, corporate offices, and retail counters.
          </p>
        </div>
        <div class="col-lg-5 d-flex flex-wrap gap-2 gap-sm-3 justify-content-lg-end">
          <a href="<?= esc(site_url('contact') . '#enquiry', 'attr') ?>" class="btn btn-light rounded-pill fw-bold px-4 py-2" style="color:var(--brand-navy);">
            Request a Quote <i class="bi bi-arrow-right ms-1 btn-arrow"></i>
          </a>
          <?php if (! empty($settings['whatsapp_number'])): ?>
            <a href="<?= esc(whatsapp_url($settings['whatsapp_number'], (string) ($settings['whatsapp_message'] ?? '')), 'attr') ?>"
               target="_blank" rel="noopener noreferrer"
               class="btn btn-cta-wa rounded-pill fw-semibold px-4 py-2">
              <i class="bi bi-whatsapp me-1"></i>WhatsApp Us
            </a>
          <?php elseif (! empty($settings['phone'])): ?>
            <a href="tel:<?= esc($phoneClean, 'attr') ?>" class="btn btn-outline-light-soft rounded-pill px-4 py-2">
              <i class="bi bi-telephone-fill me-1"></i><?= esc($settings['phone']) ?>
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
