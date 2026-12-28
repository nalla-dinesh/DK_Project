<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<?php
$firstBranch = $branches[0] ?? null;
$initQuery   = $firstBranch ? ($firstBranch['map_query'] ?: $firstBranch['title']) : 'Latur Maharashtra';
$initEmbed   = ($firstBranch && ! empty($firstBranch['map_embed_url']) && preg_match('/^https:\/\/www\.google\.com\/maps\/embed/i', $firstBranch['map_embed_url']))
    ? $firstBranch['map_embed_url']
    : 'https://maps.google.com/maps?q=' . rawurlencode($initQuery) . '&t=&z=14&ie=UTF8&iwloc=&output=embed';
?>

<section class="page-banner" style="background-image: url('<?= esc(base_url('assets/images/banner-ripple.jpg'), 'attr') ?>');">
  <div class="container">
    <h1>Contact Us</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= esc(site_url('/'), 'attr') ?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
      </ol>
    </nav>
  </div>
</section>

<section class="section-pad">
  <div class="container">
    <div class="row g-5">
      <!-- Left: Enquiry Form -->
      <div class="col-lg-6" id="enquiry">
        <div class="contact-form-card">
          <div class="section-bar"></div>
          <h3 class="mb-1">Send Us an Enquiry</h3>
          <p class="text-muted small mb-4">For bulk orders, distributorship, events, or retail supply, fill out the form below.</p>

          <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success small"><i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?></div>
          <?php endif; ?>
          <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger small"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?></div>
          <?php endif; ?>
          <?php if ($errs = session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger small">
              <?php foreach ($errs as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?>
            </div>
          <?php endif; ?>

          <form action="<?= esc(site_url('contact/submit'), 'attr') ?>" method="post" class="needs-validation" novalidate>
            <?= csrf_field() ?>
            <div class="d-none"><input type="text" name="website_hp" tabindex="-1" autocomplete="off"></div>

            <div class="mb-3">
              <label class="form-label small fw-semibold">Full Name *</label>
              <input type="text" name="name" class="form-control" value="<?= esc(old('name'), 'attr') ?>" required>
            </div>
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Mobile Number *</label>
                <input type="tel" name="mobile" class="form-control" value="<?= esc(old('mobile'), 'attr') ?>" placeholder="+91 98XXXXXXXX" required>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Email Address</label>
                <input type="email" name="email" class="form-control" value="<?= esc(old('email'), 'attr') ?>" placeholder="you@example.com">
              </div>
            </div>
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Subject / Enquiry Type</label>
                <select name="subject" class="form-select">
                  <?php
                  $subs = ['General Enquiry', 'Bulk / Event Order', 'Distributorship / Wholesale', 'Retail / Hotel Supply', 'Feedback'];
                  $oldSub = old('subject') ?: 'General Enquiry';
                  foreach ($subs as $sub):
                  ?>
                    <option value="<?= esc($sub, 'attr') ?>" <?= $oldSub === $sub ? 'selected' : '' ?>><?= esc($sub) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Product (Optional)</label>
                <select name="product_id" class="form-select">
                  <option value="">All / Multiple Sizes</option>
                  <?php foreach ($products as $p): ?>
                    <option value="<?= (int) $p['id'] ?>" <?= (string) old('product_id') === (string) $p['id'] ? 'selected' : '' ?>><?= esc($p['name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="mb-4">
              <label class="form-label small fw-semibold">Message / Requirement *</label>
              <textarea name="message" class="form-control" rows="4" placeholder="Share quantity, location, or any questions..." required><?= esc(old('message')) ?></textarea>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <button type="submit" class="btn btn-brand rounded-pill px-4">Submit Enquiry <i class="bi bi-arrow-right ms-1 btn-arrow"></i></button>
              <?php if (! empty($settings['whatsapp_number'])): ?>
                <a href="<?= esc(whatsapp_url($settings['whatsapp_number'], (string) ($settings['whatsapp_message'] ?? '')), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success rounded-pill px-4">
                  <i class="bi bi-whatsapp me-1"></i>Chat on WhatsApp
                </a>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>

      <!-- Right: Multiple Branches & Direct Contact -->
      <div class="col-lg-6">
        <div class="section-bar"></div>
        <h3 class="mb-1">Our Branches &amp; Locations</h3>
        <p class="text-muted small mb-4">Reach out to any of our active offices, plant, or distribution desks.</p>

        <div class="d-flex flex-column gap-3 mb-4">
          <?php if (empty($branches)): ?>
            <div class="alert alert-light border small">Branch addresses will be updated shortly.</div>
          <?php else: ?>
            <?php foreach ($branches as $i => $b): ?>
              <?php $q = $b['map_query'] ?: trim($b['title'] . ' ' . $b['city'] . ' ' . $b['pincode']); ?>
              <div class="branch-card<?= $i === 0 ? ' is-active' : '' ?>">
                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                  <div>
                    <span class="badge <?= ! empty($b['is_primary']) ? 'text-bg-primary' : 'text-bg-light border text-dark' ?> mb-1"><?= esc($b['label_badge'] ?: 'Branch') ?></span>
                    <h6 class="fw-bold mb-0"><?= esc($b['title']) ?></h6>
                  </div>
                  <button type="button"
                          class="btn btn-sm branch-map-btn <?= $i === 0 ? 'btn-brand' : 'btn-outline-secondary' ?>"
                          data-branch-title="<?= esc($b['title'], 'attr') ?>"
                          data-branch-embed="<?= esc($b['map_embed_url'] ?? '', 'attr') ?>"
                          data-branch-query="<?= esc($q, 'attr') ?>">
                    <i class="bi bi-map me-1"></i>Map
                  </button>
                </div>
                <p class="small text-muted mb-2">
                  <i class="bi bi-geo-alt-fill text-primary me-1"></i>
                  <?= esc($b['address']) ?><?= ! empty($b['city']) ? ', ' . esc($b['city']) : '' ?><?= ! empty($b['state']) ? ', ' . esc($b['state']) : '' ?><?= ! empty($b['pincode']) ? ' – ' . esc($b['pincode']) : '' ?>
                </p>
                <div class="d-flex flex-wrap gap-3 small">
                  <?php if (! empty($b['phone'])): ?>
                    <a href="tel:<?= esc(preg_replace('/[^0-9+]/', '', $b['phone']), 'attr') ?>" class="text-decoration-none"><i class="bi bi-telephone-fill text-primary me-1"></i><?= esc($b['phone']) ?></a>
                  <?php endif; ?>
                  <?php if (! empty($b['email'])): ?>
                    <a href="mailto:<?= esc($b['email'], 'attr') ?>" class="text-decoration-none"><i class="bi bi-envelope-fill text-primary me-1"></i><?= esc($b['email']) ?></a>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <!-- Dynamic Branch Google Map -->
        <div class="card border rounded-4 overflow-hidden shadow-sm">
          <div class="card-header bg-light py-2 px-3 d-flex align-items-center justify-content-between small">
            <span class="fw-semibold"><i class="bi bi-pin-map-fill text-primary me-1"></i><span id="mapBranchLabel"><?= esc($firstBranch['title'] ?? 'Location Map') ?></span></span>
            <a id="branchMapExternal" href="<?= esc('https://www.google.com/maps/search/?api=1&query=' . rawurlencode($initQuery), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="text-decoration-none">Open in Maps <i class="bi bi-box-arrow-up-right"></i></a>
          </div>
          <div class="ratio ratio-16x9">
            <iframe id="branchMapFrame" src="<?= esc($initEmbed, 'attr') ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Branch location map" style="border:0;"></iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
