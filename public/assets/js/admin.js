/* ==========================================================================
   SHHIMMERSIP AQUA — Admin Panel jQuery (CodeIgniter 4 Production)
   ========================================================================== */

$(function () {
  // 1. Mobile sidebar toggle
  $('#sidebarToggle, #sidebarBackdrop').on('click', function () {
    $('#adminSidebar').toggleClass('open');
    $('#sidebarBackdrop').toggleClass('show');
  });

  // 2. Shared POST+CSRF Delete Confirmation Modal
  $(document).on('click', '.js-delete-btn', function () {
    var url = $(this).data('delete-url');
    var name = $(this).data('item-name') || 'this item';
    $('#deleteConfirmForm').attr('action', url);
    $('#deleteItemName').text(name);
    var el = document.getElementById('confirmDeleteModal');
    if (el) bootstrap.Modal.getOrCreateInstance(el).show();
  });

  // 3. Single-image live preview before upload
  $(document).on('change', '.js-img-input', function () {
    var target = $(this).data('preview');
    var file = this.files && this.files[0];
    if (!file || !target) return;
    if (!/^image\/(jpeg|png|webp)$/.test(file.type)) {
      alert('Please choose a valid JPG, PNG, or WebP image.');
      $(this).val('');
      return;
    }
    var reader = new FileReader();
    reader.onload = function (ev) {
      $(target).attr('src', ev.target.result).removeClass('d-none');
    };
    reader.readAsDataURL(file);
  });

  // 4. YouTube URL live ID & thumbnail parser
  function extractYoutubeId(url) {
    if (!url) return null;
    var m = url.trim().match(/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/);
    return m ? m[1] : null;
  }

  function updateYtPreview($input) {
    var val = $input.val();
    var ytId = extractYoutubeId(val);
    var $idOut = $($input.data('id-target'));
    var $thumbOut = $($input.data('thumb-target'));
    var $wrap = $($input.data('wrap-target'));
    if (ytId) {
      $idOut.text('Valid YouTube ID: ' + ytId).removeClass('text-danger').addClass('text-success');
      if ($thumbOut.length) $thumbOut.attr('src', 'https://img.youtube.com/vi/' + ytId + '/hqdefault.jpg');
      if ($wrap.length) $wrap.removeClass('d-none');
    } else if (val.trim() !== '') {
      $idOut.text('Invalid YouTube URL. Paste a youtube.com/watch?v=... or youtu.be/... link.').removeClass('text-success').addClass('text-danger');
      if ($wrap.length) $wrap.addClass('d-none');
    } else {
      $idOut.text('');
      if ($wrap.length) $wrap.addClass('d-none');
    }
  }

  $(document).on('input blur', '.js-yt-input', function () {
    updateYtPreview($(this));
  });
  $('.js-yt-input').each(function () {
    if ($(this).val().trim()) updateYtPreview($(this));
  });

  // 5. Settings — Live WhatsApp link preview
  function updateWaPreview() {
    var num = ($('#waNumberInput').val() || '').replace(/\D/g, '');
    var msg = $('#waMsgInput').val() || '';
    if (!num) {
      $('#waLinkPreview').text('Enter WhatsApp number with country code (e.g. 918055807523)').attr('href', '#');
      return;
    }
    var url = 'https://wa.me/' + num + (msg ? '?text=' + encodeURIComponent(msg) : '');
    $('#waLinkPreview').text(url).attr('href', url);
  }
  $('#waNumberInput, #waMsgInput').on('input', updateWaPreview);
  if ($('#waNumberInput').length) updateWaPreview();

  // 6. Product Form — auto-slugify on create (or until manually edited)
  $('#prodNameInput').on('input', function () {
    var $slug = $('#prodSlugInput');
    if ($slug.data('manual')) return;
    var slug = $(this).val()
      .toLowerCase()
      .trim()
      .replace(/[^a-z0-9\s-]/g, '')
      .replace(/\s+/g, '-')
      .replace(/-+/g, '-');
    $slug.val(slug);
  });
  $('#prodSlugInput').on('input', function () {
    $(this).data('manual', true);
  });

  // 7. Product Form — PDF client-side check & badge
  $('#prodPdfInput').on('change', function () {
    var file = this.files && this.files[0];
    if (!file) return;
    if (file.type !== 'application/pdf' && !/\.pdf$/i.test(file.name)) {
      alert('Only .pdf files are allowed for attachments.');
      $(this).val('');
      return;
    }
    var kb = Math.max(1, Math.round(file.size / 1024));
    $('#pdfSelectedBadge').html(
      '<i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i>' +
      $('<span>').text(file.name).html() +
      ' <span class="text-muted">(' + kb + ' KB — ready to upload)</span>'
    ).removeClass('d-none');
  });

  // 8. Product Form — preview newly selected multi-gallery images
  $('#prodMultiImgInput').on('change', function () {
    var $prev = $('#prodNewGalleryPreview').empty();
    Array.from(this.files || []).forEach(function (file) {
      if (!/^image\/(jpeg|png|webp)$/.test(file.type)) return;
      var reader = new FileReader();
      reader.onload = function (ev) {
        $prev.append(
          '<div class="multi-thumb-item border-primary">' +
            '<img src="' + ev.target.result + '" alt="Pending upload">' +
          '</div>'
        );
      };
      reader.readAsDataURL(file);
    });
  });

  // 9. Product Form — dynamic Add/Remove new YouTube video rows
  $('#addProductVideoRow').on('click', function () {
    $('#newProductVideos').append(
      '<div class="row g-2 align-items-center mb-2 prod-video-row">' +
        '<div class="col-md-5">' +
          '<input type="text" name="video_titles[]" class="form-control form-control-sm" placeholder="Video title" required>' +
        '</div>' +
        '<div class="col-md-6">' +
          '<input type="url" name="video_urls[]" class="form-control form-control-sm" placeholder="https://www.youtube.com/watch?v=..." required>' +
        '</div>' +
        '<div class="col-md-1 text-end">' +
          '<button type="button" class="btn btn-sm btn-outline-danger remove-video-row" title="Remove row"><i class="bi bi-x-lg"></i></button>' +
        '</div>' +
      '</div>'
    );
  });

  $(document).on('click', '.remove-video-row', function () {
    $(this).closest('.prod-video-row').remove();
  });

  // 10. Auto-open Bootstrap tab if URL has hash
  if (/^#[a-zA-Z0-9_-]+$/.test(window.location.hash)) {
    var $tb = $('[data-bs-toggle="tab"][data-bs-target="' + window.location.hash + '"]');
    if ($tb.length) bootstrap.Tab.getOrCreateInstance($tb[0]).show();
  }

  // 11. Image gallery client-side category filter (when showing all)
  $('#adminImgCatFilter').on('change', function () {
    var cat = $(this).val();
    if (cat === 'all') $('#adminImgTable tbody tr').show();
    else {
      $('#adminImgTable tbody tr').hide();
      $('#adminImgTable tbody tr[data-category="' + cat + '"]').show();
    }
  });
});
