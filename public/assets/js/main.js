/* ==========================================================================
   SHHIMMERSIP AQUA — Public Frontend jQuery (CodeIgniter 4 Production v2.0)
   ========================================================================== */

$(function () {
  var $win = $(window);

  // 1. Sticky navbar shadow, scroll progress bar & Back-to-Top button
  function handleScroll() {
    var top = $win.scrollTop();
    $('.site-navbar').toggleClass('scrolled', top > 16);
    $('#backToTopBtn').toggleClass('show', top > 400);

    var docHeight = $(document).height() - $win.height();
    var pct = docHeight > 0 ? Math.min(100, Math.max(0, (top / docHeight) * 100)) : 0;
    $('#navScrollProgress').css('width', pct.toFixed(1) + '%');
  }
  handleScroll();
  $win.on('scroll resize', handleScroll);

  $('#backToTopBtn').on('click', function () {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  // 2. Hero Carousel — Manual navigation only (no auto-slide): counter + indicators
  var heroEl = document.getElementById('homeHeroCarousel');
  if (heroEl && typeof bootstrap !== 'undefined' && bootstrap.Carousel) {
    var totalSlides = heroEl.querySelectorAll('.carousel-item').length;

    if (totalSlides > 1) {
      // ride:false + no interval => carousel only moves on user action
      bootstrap.Carousel.getOrCreateInstance(heroEl, {
        interval: false,
        ride: false,
        pause: true,
        wrap: true,
        touch: true
      });

      var $counter = $('#heroSlideCounter');

      function pad2(n) {
        return n < 10 ? '0' + n : String(n);
      }

      heroEl.addEventListener('slide.bs.carousel', function (ev) {
        if (typeof ev.to === 'number' && $counter.length) {
          $counter.text(pad2(ev.to + 1) + ' / ' + pad2(totalSlides));
        }
      });
    }

    // 3. Smart Hero Image Fit (prevents vertical zoom/cropping on desktop)
    function fitHeroImages() {
      var isDesktop = window.innerWidth >= 992;
      var boxW = heroEl.clientWidth || window.innerWidth;
      var activeSlide = heroEl.querySelector('.carousel-item.active');
      var boxH = (activeSlide && activeSlide.clientHeight) ? activeSlide.clientHeight : 580;
      var boxRatio = boxW / Math.max(1, boxH);

      heroEl.querySelectorAll('.hero-bg-img').forEach(function (img) {
        if (!isDesktop) return;
        var natRatio = img.naturalWidth && img.naturalHeight
          ? img.naturalWidth / img.naturalHeight
          : parseFloat(img.getAttribute('data-img-ratio') || '0');
        if (!natRatio) return;

        // If image is wider than or closely matches container, cover edge-to-edge;
        // otherwise anchor flush-right uncropped so bottle caps are never clipped.
        var useCover = natRatio >= boxRatio * 0.94;
        img.classList.toggle('hero-fit-cover', useCover);
        img.classList.toggle('hero-fit-contain', !useCover);
      });
    }

    fitHeroImages();
    heroEl.querySelectorAll('.hero-bg-img').forEach(function (img) {
      if (!img.complete) img.addEventListener('load', fitHeroImages);
    });
    var heroResizeTimer;
    $win.on('resize', function () {
      clearTimeout(heroResizeTimer);
      heroResizeTimer = setTimeout(fitHeroImages, 120);
    });
  }

  // 4. Smart Gallery Image Fit fallback (keeps portrait bottles & wide logos uncropped)
  function applyGalleryFit(img) {
    if (!img.naturalWidth || !img.naturalHeight) return;
    var ratio = img.naturalWidth / img.naturalHeight;
    var card = img.closest('.gallery-photo-card');
    if (!card) return;
    card.classList.remove('fit-contain', 'fit-portrait', 'fit-wide');
    if (ratio < 0.95) {
      card.classList.add('fit-contain', 'fit-portrait');
    } else if (ratio > 2.2) {
      card.classList.add('fit-contain', 'fit-wide');
    }
  }
  document.querySelectorAll('.gallery-photo-card img').forEach(function (img) {
    if (img.complete) applyGalleryFit(img);
    else img.addEventListener('load', function () { applyGalleryFit(img); });
  });

  // 5. Image Gallery category filter pills
  $('.filter-pill').on('click', function () {
    var cat = $(this).data('filter');
    $('.filter-pill').removeClass('active');
    $(this).addClass('active');

    var $items = $('.gallery-item');
    if (cat === 'all') {
      $items.fadeIn(180);
      $('#galleryEmptyState').addClass('d-none');
    } else {
      $items.hide();
      var $matches = $items.filter('[data-category="' + cat + '"]');
      $matches.fadeIn(200);
      $('#galleryEmptyState').toggleClass('d-none', $matches.length > 0);
    }
  });

  // 6. Product Detail thumbnail switcher
  $(document).on('click', '.product-thumb-btn', function () {
    var src = $(this).data('full-src');
    var caption = $(this).data('caption') || '';
    $('.product-thumb-btn').removeClass('active');
    $(this).addClass('active');
    $('#pdMainImg').attr('src', src);
    $('#pdMainStage')
      .attr('data-lightbox-src', src)
      .attr('data-lightbox-caption', caption);
  });

  // 7. Image Lightbox Modal (click + Enter/Space keyboard access)
  function openLightbox($el) {
    var src = $el.attr('data-lightbox-src');
    if (!src) return;
    var caption = $el.attr('data-lightbox-caption') || '';
    $('#lightboxImg').attr('src', src);
    $('#lightboxCaption').text(caption);
    var el = document.getElementById('imageLightboxModal');
    if (el) bootstrap.Modal.getOrCreateInstance(el).show();
  }

  $(document).on('click', '[data-lightbox-src]', function () {
    openLightbox($(this));
  });

  $(document).on('keydown', '[data-lightbox-src]', function (e) {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      openLightbox($(this));
    }
  });

  // 8. YouTube Video Modal (safely builds youtube-nocookie embed URL from 11-char ID)
  $(document).on('click', '[data-youtube-id]', function () {
    var ytId = $(this).attr('data-youtube-id');
    var title = $(this).attr('data-video-title') || 'Video';
    if (!/^[a-zA-Z0-9_-]{11}$/.test(ytId)) return;

    $('#videoModalTitle').text(title);
    $('#videoModalIframe').attr(
      'src',
      'https://www.youtube-nocookie.com/embed/' + ytId + '?autoplay=1&rel=0'
    );
    var el = document.getElementById('videoPlayerModal');
    if (el) bootstrap.Modal.getOrCreateInstance(el).show();
  });

  $('#videoPlayerModal').on('hidden.bs.modal', function () {
    $('#videoModalIframe').attr('src', '');
  });

  // 9. Contact Us — Switch active branch Google Map embed
  $('.branch-map-btn').on('click', function () {
    var title = $(this).data('branch-title');
    var embed = $(this).data('branch-embed');
    var query = $(this).data('branch-query') || title;
    $('.branch-map-btn').removeClass('btn-brand').addClass('btn-outline-secondary');
    $(this).removeClass('btn-outline-secondary').addClass('btn-brand');
    $('.branch-card').removeClass('is-active');
    $(this).closest('.branch-card').addClass('is-active');
    $('#mapBranchLabel').text(title);
    var src = embed && /^https:\/\/www\.google\.com\/maps\/embed/i.test(embed)
      ? embed
      : 'https://maps.google.com/maps?q=' + encodeURIComponent(query) + '&t=&z=14&ie=UTF8&iwloc=&output=embed';
    $('#branchMapFrame').attr('src', src);
    $('#branchMapExternal').attr('href', 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(query));
  });

  // 10. Subtle scroll reveal (only animates elements starting below the fold)
  var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!prefersReduced && 'IntersectionObserver' in window) {
    var revealEls = document.querySelectorAll('.reveal-item');
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });

    revealEls.forEach(function (el) {
      var rect = el.getBoundingClientRect();
      if (rect.top > window.innerHeight * 0.96) {
        el.classList.add('reveal-ready');
        observer.observe(el);
      }
    });
  }

  // 11. Bootstrap client-side validation (server still validates & checks CSRF!)
  $('.needs-validation').on('submit', function (e) {
    if (!this.checkValidity()) {
      e.preventDefault();
      e.stopPropagation();
    }
    $(this).addClass('was-validated');
  });

  // 12. Re-open Quick Enquiry modal automatically if server returned validation errors for it
  if ($('#quickEnquiryModal[data-auto-open="1"]').length) {
    bootstrap.Modal.getOrCreateInstance(document.getElementById('quickEnquiryModal')).show();
  }

  // 13. Theme toggle (Light / Dark) — persisted, respects system preference by default
  var themeBtn = document.getElementById('themeToggleBtn');
  if (themeBtn) {
    var root = document.documentElement;

    function currentTheme() {
      return root.dataset.bsTheme === 'dark' ? 'dark' : 'light';
    }

    function applyTheme(theme) {
      root.dataset.bsTheme = theme;
      root.dataset.theme = theme;
      var icon = themeBtn.querySelector('i');
      if (icon) {
        icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
      }
      themeBtn.setAttribute('aria-label', theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
      themeBtn.title = theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme';
    }

    themeBtn.addEventListener('click', function () {
      var next = currentTheme() === 'dark' ? 'light' : 'dark';
      try { localStorage.setItem('shhimmersip-theme', next); } catch (e) {}
      applyTheme(next);
    });

    applyTheme(currentTheme());
  }
});
