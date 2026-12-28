<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<section class="page-banner banner-green" style="background-image: url('<?= esc(base_url('assets/images/banner-sustainability.jpg'), 'attr') ?>');">
  <div class="container">
    <h1>Sustainability</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= esc(site_url('/'), 'attr') ?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Sustainability</li>
      </ol>
    </nav>
  </div>
</section>

<section class="section-pad">
  <div class="container">
    <div class="row align-items-center g-5 mb-5">
      <div class="col-lg-6">
        <div class="section-bar" style="background:var(--brand-green);"></div>
        <h2 class="mb-3">Care for People and the Planet</h2>
        <p class="mb-3" style="line-height:1.75;">
          We are committed to responsible operations that reduce environmental impact and promote a cleaner, healthier future for the communities we serve.
        </p>
        <p class="text-muted mb-4" style="line-height:1.75;">
          Every <?= esc($settings['site_name'] ?? 'SHHIMMERSIP AQUA') ?> bottle is made from recyclable PET plastic and displays clear recycling guidance including <strong>Recycle value Rs. 15/kg in Maharashtra</strong> and our reminder to <strong>crush the bottle after use</strong>.
        </p>
        <div class="p-3 rounded-3 border border-success-subtle bg-success-subtle text-success-emphasis small fw-semibold">
          <i class="bi bi-recycle me-2"></i>Crush the bottle after use &amp; dispose of it in a recycling bin to support Swachh Bharat.
        </div>
      </div>
      <div class="col-lg-6">
        <div class="feature-photo-frame eco">
          <img src="<?= esc(base_url('assets/images/eco-bottle.jpg'), 'attr') ?>" alt="Recyclable PET Bottle" class="img-fluid rounded-4 shadow-lg w-100" style="aspect-ratio:16/11;object-fit:cover;">
        </div>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-sm-6 col-lg-3"><div class="info-card text-center"><div class="info-icon-box eco mx-auto"><i class="bi bi-recycle"></i></div><h5>Recyclable Packaging</h5><p class="text-muted small mb-0">Bottles made from food-grade recyclable PET material.</p></div></div>
      <div class="col-sm-6 col-lg-3"><div class="info-card text-center"><div class="info-icon-box eco mx-auto"><i class="bi bi-tree"></i></div><h5>Reduced Waste</h5><p class="text-muted small mb-0">Continuous efforts to minimize plastic waste and encourage recycling.</p></div></div>
      <div class="col-sm-6 col-lg-3"><div class="info-card text-center"><div class="info-icon-box eco mx-auto"><i class="bi bi-droplet"></i></div><h5>Water Conservation</h5><p class="text-muted small mb-0">Efficient and responsible water usage across plant operations.</p></div></div>
      <div class="col-sm-6 col-lg-3"><div class="info-card text-center"><div class="info-icon-box eco mx-auto"><i class="bi bi-globe2"></i></div><h5>Greener Operations</h5><p class="text-muted small mb-0">Environment-friendly manufacturing and distribution practices.</p></div></div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
