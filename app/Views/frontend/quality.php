<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<section class="page-banner" style="background-image: url('<?= esc(base_url('assets/images/banner-ripple.jpg'), 'attr') ?>');">
  <div class="container">
    <h1>Quality &amp; Purity</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= esc(site_url('/'), 'attr') ?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Quality &amp; Purity</li>
      </ol>
    </nav>
  </div>
</section>

<section class="section-pad">
  <div class="container">
    <div class="row align-items-center g-5 mb-5">
      <div class="col-lg-6">
        <div class="section-bar"></div>
        <h2 class="mb-3">Purity You Can Trust</h2>
        <p class="mb-3" style="line-height:1.75;">
          Our water goes through a multi-stage purification process with stringent quality checks at every step, ensuring safe, clean, and great-tasting drinking water in every sealed bottle.
        </p>
        <p class="text-muted mb-4" style="line-height:1.75;">
          <?= esc($settings['site_name'] ?? 'SHHIMMERSIP AQUA') ?> is UV treated and ozonised and conforms to FSSAI norms and quality tests. Essential mineral salts of Sodium, Potassium, Magnesium, and Calcium are carefully added for balanced hydration and crisp taste.
        </p>
        <div class="d-flex flex-wrap gap-3">
          <div class="px-3 py-2 rounded-3 border bg-light small fw-semibold"><i class="bi bi-patch-check-fill text-primary me-1"></i>FSSAI Licensed</div>
          <div class="px-3 py-2 rounded-3 border bg-light small fw-semibold"><i class="bi bi-shield-fill-check text-primary me-1"></i>UV + Ozonised</div>
          <div class="px-3 py-2 rounded-3 border bg-light small fw-semibold"><i class="bi bi-calendar-check text-primary me-1"></i>6-Month Shelf Life</div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="feature-photo-frame">
          <img src="<?= esc(base_url('assets/images/quality-lab.jpg'), 'attr') ?>" alt="Water Quality Testing Laboratory" class="img-fluid rounded-4 shadow-lg w-100" style="aspect-ratio:16/10;object-fit:cover;">
        </div>
      </div>
    </div>

    <div class="pt-4">
      <div class="section-eyebrow">Step by Step</div>
      <div class="section-bar"></div>
      <h3 class="section-heading mb-4">Our Purification Process</h3>
      <div class="process-track-wrap">
        <div class="process-track-line d-none d-lg-block" aria-hidden="true"></div>
        <div class="process-grid">
          <div class="process-step"><span class="process-num">01</span><div class="process-icon"><i class="bi bi-droplet"></i></div><div class="process-title">Raw Water Intake</div><div class="process-desc">Controlled source screening</div></div>
          <div class="process-step"><span class="process-num">02</span><div class="process-icon"><i class="bi bi-funnel"></i></div><div class="process-title">Multi-Stage Filtration</div><div class="process-desc">Sand &amp; carbon clarity</div></div>
          <div class="process-step"><span class="process-num">03</span><div class="process-icon"><i class="bi bi-layers"></i></div><div class="process-title">RO Purification</div><div class="process-desc">Fine membrane treatment</div></div>
          <div class="process-step"><span class="process-num">04</span><div class="process-icon"><i class="bi bi-sun"></i></div><div class="process-title">UV Sterilization</div><div class="process-desc">Ultraviolet protection</div></div>
          <div class="process-step"><span class="process-num">05</span><div class="process-icon"><span class="fw-bold fs-5">O<sub>3</sub></span></div><div class="process-title">Ozonation</div><div class="process-desc">Freshness &amp; disinfection</div></div>
          <div class="process-step"><span class="process-num">06</span><div class="process-icon"><i class="bi bi-clipboard2-check"></i></div><div class="process-title">Quality Testing</div><div class="process-desc">Lab-checked each batch</div></div>
        </div>
      </div>
    </div>

    <div class="row g-4 mt-4">
      <div class="col-md-4"><div class="info-card"><div class="info-icon-box"><i class="bi bi-thermometer-half"></i></div><h5>In-House Lab Testing</h5><p class="text-muted small mb-0">Routine physical, chemical, and microbiological checks conducted on treated batches prior to dispatch.</p></div></div>
      <div class="col-md-4"><div class="info-card"><div class="info-icon-box"><i class="bi bi-lock"></i></div><h5>Tamper-Evident Sealing</h5><p class="text-muted small mb-0">Automated capping ensures untouched hygiene. Each bottle carries clear batch, manufacturing date, and expiry details.</p></div></div>
      <div class="col-md-4"><div class="info-card"><div class="info-icon-box"><i class="bi bi-box-seam"></i></div><h5>Safe Storage Advice</h5><p class="text-muted small mb-0">Store in a cool, dry, and hygienic place away from direct sunlight. Do not buy if the seal is tampered with.</p></div></div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
