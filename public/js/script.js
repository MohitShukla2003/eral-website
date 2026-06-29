/* ============================================================
   ERAL Aluminium Industries — Main JavaScript (jQuery)
   ============================================================ */


  /* ── 3. HERO COUNTER ANIMATION ── */
  function animateHeroCounters() {
    $('.stat-number[data-target]').each(function () {
      var $el = $(this);
      var target = parseInt($el.data('target'));
      if ($el.data('animated')) return;
      $el.data('animated', true);
      $({ count: 0 }).animate({ count: target }, {
        duration: 1800,
        easing: 'swing',
        step: function () {
          $el.text(Math.floor(this.count));
        },
        complete: function () {
          $el.text(target);
        }
      });
    });
  }
  // Start hero counters after short delay
  setTimeout(animateHeroCounters, 600);

  /* ── 4. SCROLL-TRIGGERED SECTION FADE-IN (Intersection Observer) ── */
  var fadeObserver = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        $(entry.target).addClass('visible');
        fadeObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -60px 0px' });

  $('.fade-section').each(function () {
    fadeObserver.observe(this);
  });

  /* ── 5. WHY CHOOSE US — COUNTER ANIMATION ON SCROLL ── */
  var countersAnimated = false;
  var counterObserver = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting && !countersAnimated) {
        countersAnimated = true;
        animateCounters();
        counterObserver.disconnect();
      }
    });
  }, { threshold: 0.3 });

  var whySection = document.getElementById('why');
  if (whySection) counterObserver.observe(whySection);

  function animateCounters() {
    $('.counter-num').each(function () {
      var $el = $(this);
      var target = parseInt($el.data('target'));
      $({ count: 0 }).animate({ count: target }, {
        duration: 1600,
        easing: 'swing',
        step: function () {
          $el.text(Math.floor(this.count));
        },
        complete: function () {
          $el.text(target);
        }
      });
    });
  }

  /* ── 6. PRODUCT CARD HOVER EFFECTS (jQuery enhancement) ── */
  $(document).on('mouseenter', '.product-card', function () {
    $(this).find('.product-overlay').stop(true).animate({ opacity: 0.8 }, 200);
  }).on('mouseleave', '.product-card', function () {
    $(this).find('.product-overlay').stop(true).animate({ opacity: 0 }, 200);
  });

  /* ── 7. SERVICE CARD TILT EFFECT ── */
  $(document).on('mouseenter', '.service-card', function (e) {
    $(this).css('transition', 'all 0.2s ease');
  });

  /* ── 8. CONTACT FORM VALIDATION & SUBMIT ── */
  $('#contactForm').on('submit', function (e) {
    e.preventDefault();
    var valid = true;

    // Clear previous
    $(this).find('.contact-input').removeClass('is-invalid is-valid');

    // Validate Name
    var name = $('#fname').val().trim();
    if (name.length < 2) {
      $('#fname').addClass('is-invalid');
      valid = false;
    } else {
      $('#fname').addClass('is-valid');
    }

    // Validate Email
    var email = $('#femail').val().trim();
    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      $('#femail').addClass('is-invalid');
      valid = false;
    } else {
      $('#femail').addClass('is-valid');
    }

    // Validate Phone
    var phone = $('#fphone').val().trim();
    if (phone.length < 7) {
      $('#fphone').addClass('is-invalid');
      valid = false;
    } else {
      $('#fphone').addClass('is-valid');
    }

    // Validate Message
    var message = $('#fmessage').val().trim();
    if (message.length < 10) {
      $('#fmessage').addClass('is-invalid');
      valid = false;
    } else {
      $('#fmessage').addClass('is-valid');
    }

    if (!valid) return;

    // Show spinner
    $('.submit-text').addClass('d-none');
    $('.submit-spinner').removeClass('d-none');
    $('button[type="submit"]').prop('disabled', true);

    // Simulate async submit
    setTimeout(function () {
      $('.submit-text').removeClass('d-none');
      $('.submit-spinner').addClass('d-none');
      $('button[type="submit"]').prop('disabled', false);
      $('#formSuccess').removeClass('d-none').hide().slideDown(300);
      $('#contactForm')[0].reset();
      $('#contactForm').find('.contact-input').removeClass('is-valid is-invalid');
      // Hide success message after 5s
      setTimeout(function () {
        $('#formSuccess').slideUp(300);
      }, 5000);
    }, 1500);
  });

  
  

  /* ============================================================
   ERAL — Blog Page jQuery Script
   ============================================================ */

$(document).ready(function () {

  /* ── Navbar scroll effect ── */
  $(window).on('scroll', function () {
    if ($(this).scrollTop() > 60) {
      $('#mainNavbar').addClass('scrolled');
    } else {
      $('#mainNavbar').removeClass('scrolled');
    }
  });

  /* ── Scroll fade-in ── */
  var fadeObserver = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        $(entry.target).addClass('visible');
        fadeObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.06, rootMargin: '0px 0px -50px 0px' });

  $('.fade-section').each(function () {
    fadeObserver.observe(this);
  });

  /* ── Category filter ── */
  function applyFilter(cat) {
    var $cards = $('.blog-card-wrap');
    var visible = 0;
    $cards.each(function () {
      var cardCat = $(this).data('cat');
      var match = (cat === 'all' || cardCat === cat);
      if (match) {
        $(this).removeClass('d-none').css('animation', 'fadeInUp 0.4s ease both');
        visible++;
      } else {
        $(this).addClass('d-none');
      }
    });
    if (visible === 0) {
      $('#noResults').removeClass('d-none');
    } else {
      $('#noResults').addClass('d-none');
    }
  }

  $('.blog-cat').on('click', function () {
    $('.blog-cat').removeClass('active');
    $(this).addClass('active');
    var cat = $(this).data('cat');
    applyFilter(cat);
    /* Reset search */
    $('#blogSearch').val('');
  });

  /* Topic tag filter (sidebar) */
  $('.topic-tag[data-cat]').on('click', function (e) {
    e.preventDefault();
    var cat = $(this).data('cat');
    $('.blog-cat').removeClass('active');
    $('.blog-cat[data-cat="' + cat + '"]').addClass('active');
    applyFilter(cat);
    $('html, body').animate({ scrollTop: $('#blogGrid').offset().top - 100 }, 500);
  });

  /* ── Live search ── */
  $('#blogSearch').on('input', function () {
    var query = $(this).val().toLowerCase().trim();
    var visible = 0;
    var activeCat = $('.blog-cat.active').data('cat');

    $('.blog-card-wrap').each(function () {
      var cardCat = $(this).data('cat');
      var catMatch = (activeCat === 'all' || !activeCat || cardCat === activeCat);
      var text = $(this).find('.bc-title, .bc-excerpt').text().toLowerCase();
      var textMatch = !query || text.indexOf(query) !== -1;
      if (catMatch && textMatch) {
        $(this).removeClass('d-none');
        visible++;
      } else {
        $(this).addClass('d-none');
      }
    });

    if (visible === 0) {
      $('#noResults').removeClass('d-none');
    } else {
      $('#noResults').addClass('d-none');
    }
  });

  /* ── Sort ── */
  $('#blogSort').on('change', function () {
    var sortBy = $(this).val();
    var $grid = $('#blogCardGrid');
    var $items = $grid.find('.blog-card-wrap').toArray();

    $items.sort(function (a, b) {
      if (sortBy === 'newest') {
        return new Date($(b).data('date')) - new Date($(a).data('date'));
      } else if (sortBy === 'oldest') {
        return new Date($(a).data('date')) - new Date($(b).data('date'));
      } else if (sortBy === 'popular') {
        return parseInt($(b).data('views')) - parseInt($(a).data('views'));
      }
      return 0;
    });

    $.each($items, function (i, item) {
      $grid.append(item);
    });
  });

  /* ── Load More (hide extras initially, reveal on click) ── */
  var initialVisible = 6;
  var $allCards = $('.blog-card-wrap');

  function updateLoadMore() {
    var visible = $allCards.filter(':not(.d-none)').length;
    if (visible <= initialVisible) {
      $('#loadMoreWrap').hide();
    } else {
      $('#loadMoreWrap').show();
    }
  }

  $allCards.each(function (i) {
    if (i >= initialVisible) {
      $(this).addClass('hidden-card d-none');
    }
  });

  updateLoadMore();

  $('#loadMoreBtn').on('click', function () {
    var $hidden = $('.blog-card-wrap.hidden-card.d-none');
    var toShow = $hidden.slice(0, 3);
    toShow.removeClass('d-none').css('animation', 'fadeInUp 0.5s ease both');
    if ($('.blog-card-wrap.hidden-card.d-none').length === 0) {
      $('#loadMoreWrap').fadeOut(300);
    }
  });

  /* ── Newsletter form ── */
  $('#nlForm').on('submit', function (e) {
    e.preventDefault();
    var email = $.trim($('#nlEmail').val());
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return;

    $(this).slideUp(300);
    $('#nlSuccess').removeClass('d-none').hide().slideDown(300);
  });

  /* ── Button ripple ── */
  $(document).on('click', '.btn-orange', function (e) {
    var $btn = $(this);
    var ripple = $('<span style="position:absolute;width:6px;height:6px;background:rgba(255,255,255,0.5);border-radius:50%;transform:scale(0);animation:rippleAnim 0.6s linear;pointer-events:none;"></span>');
    var off = $btn.offset();
    ripple.css({ left: e.pageX - off.left, top: e.pageY - off.top });
    $btn.css({ position: 'relative', overflow: 'hidden' }).append(ripple);
    setTimeout(function () { ripple.remove(); }, 600);
  });

  /* ── Inject fadeInUp keyframe ── */
  if (!$('#blog-anim-styles').length) {
    $('<style id="blog-anim-styles">\
      @keyframes fadeInUp {\
        from { opacity: 0; transform: translateY(20px); }\
        to   { opacity: 1; transform: translateY(0); }\
      }\
    </style>').appendTo('head');
  }

});



/* ============================================================
   ERAL — Contact Page jQuery Script
   ============================================================ */

$(document).ready(function () {

  /* ── Navbar scroll effect ── */
  $(window).on('scroll', function () {
    if ($(this).scrollTop() > 60) {
      $('#mainNavbar').addClass('scrolled');
    } else {
      $('#mainNavbar').removeClass('scrolled');
    }
  });

  /* ── Scroll fade-in ── */
  var fadeObserver = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        $(entry.target).addClass('visible');
        fadeObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.08, rootMargin: '0px 0px -50px 0px' });

  $('.fade-section').each(function () {
    fadeObserver.observe(this);
  });

  /* ── File input — show selected filename ── */
  $('#cf_file').on('change', function () {
    var fileName = this.files && this.files[0] ? this.files[0].name : 'Click to attach DXF / DWG / PDF / JPG (max 10 MB)';
    $('#cf_file_name').text(fileName);
  });

  /* ── Contact Form Validation & Submit ── */
  $('#contactForm').on('submit', function (e) {
    e.preventDefault();
    e.stopPropagation();

    var valid = true;

    /* Name */
    var name = $.trim($('#cf_name').val());
    if (!name) {
      $('#cf_name').addClass('is-invalid');
      valid = false;
    } else {
      $('#cf_name').removeClass('is-invalid').addClass('is-valid');
    }

    /* Company */
    var company = $.trim($('#cf_company').val());
    if (!company) {
      $('#cf_company').addClass('is-invalid');
      valid = false;
    } else {
      $('#cf_company').removeClass('is-invalid').addClass('is-valid');
    }

    /* Phone */
    var phone = $.trim($('#cf_phone').val());
    if (!phone || phone.replace(/\D/g, '').length < 10) {
      $('#cf_phone').addClass('is-invalid');
      valid = false;
    } else {
      $('#cf_phone').removeClass('is-invalid').addClass('is-valid');
    }

    /* Email */
    var email = $.trim($('#cf_email').val());
    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email || !emailRegex.test(email)) {
      $('#cf_email').addClass('is-invalid');
      valid = false;
    } else {
      $('#cf_email').removeClass('is-invalid').addClass('is-valid');
    }

    /* Message */
    var message = $.trim($('#cf_message').val());
    if (!message) {
      $('#cf_message').addClass('is-invalid');
      valid = false;
    } else {
      $('#cf_message').removeClass('is-invalid').addClass('is-valid');
    }

    if (!valid) return;

    /* Show spinner */
    $('#cf_btn_text').addClass('d-none');
    $('#cf_btn_spin').removeClass('d-none');
    $('#cf_submit').prop('disabled', true);

    /* Simulate send (replace with real AJAX/API call) */
    setTimeout(function () {
      $('#cf_btn_text').removeClass('d-none');
      $('#cf_btn_spin').addClass('d-none');
      $('#cf_submit').prop('disabled', false);

      /* Hide form, show success */
      $('#contactForm').slideUp(400);
      $('#cf_success').removeClass('d-none').hide().slideDown(400);

      /* Scroll to success */
      $('html, body').animate({ scrollTop: $('#cf_success').offset().top - 120 }, 500);
    }, 1800);
  });

  /* ── Remove invalid class on input ── */
  $('.cf-input').on('input change', function () {
    if ($(this).hasClass('is-invalid')) {
      $(this).removeClass('is-invalid');
    }
  });

  /* ── Button ripple effect ── */
  $(document).on('click', '.btn-orange', function (e) {
    var $btn = $(this);
    var ripple = $('<span style="position:absolute;width:6px;height:6px;background:rgba(255,255,255,0.5);border-radius:50%;transform:scale(0);animation:rippleAnim 0.6s linear;pointer-events:none;"></span>');
    var off = $btn.offset();
    ripple.css({ left: e.pageX - off.left, top: e.pageY - off.top });
    $btn.css({ position: 'relative', overflow: 'hidden' }).append(ripple);
    setTimeout(function () { ripple.remove(); }, 600);
  });

});



/* ============================================================
   ERAL — Products Page jQuery Script
   ============================================================ */

$(document).ready(function () {

  /* ── Filter Tabs ── */
  $('.filter-btn').on('click', function () {
    var filter = $(this).data('filter');

    // Active state
    $('.filter-btn').removeClass('active');
    $(this).addClass('active');

    if (filter === 'all') {
      $('.prod-item').removeClass('hidden').hide().fadeIn(300);
      $('.prod-category-header').show();
    } else {
      // Hide all first
      $('.prod-item').addClass('hidden');
      $('.prod-category-header').hide();

      // Show matching
      $('.prod-item[data-cat="' + filter + '"]').removeClass('hidden').hide().fadeIn(300);

      // Show matching category header
      $('#' + filter).show();
    }
  });

  /* ── Scroll Fade-in ── */
  var fadeObserver = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        $(entry.target).addClass('visible');
        fadeObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.08 });

  $('.fade-section').each(function () {
    fadeObserver.observe(this);
  });

  /* ── Navbar scroll ── */
  $(window).on('scroll', function () {
    if ($(this).scrollTop() > 60) {
      $('#mainNavbar').addClass('scrolled');
    } else {
      $('#mainNavbar').removeClass('scrolled');
    }
  });

  /* ── Smooth scroll ── */
  $('a[href^="#"]').on('click', function (e) {
    var target = $(this).attr('href');
    if ($(target).length) {
      e.preventDefault();
      $('html, body').animate({ scrollTop: $(target).offset().top - 110 }, 600);
    }
  });

  /* ── Ripple on buttons ── */
  $(document).on('click', '.btn-orange, .btn-outline-prod', function (e) {
    var $btn = $(this);
    var ripple = $('<span style="position:absolute;width:6px;height:6px;background:rgba(255,255,255,0.5);border-radius:50%;transform:scale(0);animation:rippleAnim 0.6s linear;pointer-events:none;"></span>');
    var off = $btn.offset();
    ripple.css({ left: e.pageX - off.left, top: e.pageY - off.top });
    $btn.css({ position: 'relative', overflow: 'hidden' }).append(ripple);
    setTimeout(function () { ripple.remove(); }, 600);
  });

});


/**
 * Wire Rod Page - Content Interaction Scripts
 */
document.addEventListener('DOMContentLoaded', function() {
    
    // Elements Selection
    const calculateBtn = document.getElementById('calculateWeightBtn');
    const lengthInput = document.getElementById('wireLength');
    const resultBox = document.getElementById('calcResult');
    const weightOutput = document.getElementById('weightOutput');

    // Unit weight density factor for 9.5mm Aluminium Wire Rod
    // Formula approximation: weight per meter ≈ Area * Density 
    // For 9.5mm Al rod, it comes out to roughly ~0.192 kg per meter.
    const WEIGHT_PER_METER = 0.1915;

    if (calculateBtn && lengthInput && resultBox && weightOutput) {
        
        calculateBtn.addEventListener('click', function() {
            const lengthValue = parseFloat(lengthInput.value);

            // Validation check
            if (isNaN(lengthValue) || lengthValue <= 0) {
                alert('Kripya valid total length (meters me) enter karein.');
                resultBox.style.display = 'none';
                return;
            }

            // Calculation
            const estimatedWeight = lengthValue * WEIGHT_PER_METER;

            // Display formatting (upto 2 decimal positions)
            weightOutput.textContent = estimatedWeight.toFixed(2);
            
            // Unhide result block cleanly
            resultBox.style.display = 'block';
        });

        // Clear display instantly if user resets input empty
        lengthInput.addEventListener('input', function() {
            if (lengthInput.value === '') {
                resultBox.style.display = 'none';
            }
        });
    }
});



/* ============================================================
   ERAL — Product Detail Page jQuery Script
   ============================================================ */

$(document).ready(function () {

  /* ── Navbar scroll effect ── */
  $(window).on('scroll', function () {
    if ($(this).scrollTop() > 60) {
      $('#mainNavbar').addClass('scrolled');
    } else {
      $('#mainNavbar').removeClass('scrolled');
    }
  });

  /* ── Scroll fade-in ── */
  var fadeObserver = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        $(entry.target).addClass('visible');
        fadeObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.08, rootMargin: '0px 0px -50px 0px' });

  $('.fade-section').each(function () {
    fadeObserver.observe(this);
  });

  /* ── Thumbnail image switcher ── */
  $('.pd-thumb').on('click', function () {
    var newSrc = $(this).data('img');
    var $mainImg = $('#pdMainImg');

    /* Fade swap */
    $mainImg.css('opacity', 0);
    setTimeout(function () {
      $mainImg.attr('src', newSrc).css('opacity', 1);
    }, 200);

    $('.pd-thumb').removeClass('active');
    $(this).addClass('active');
  });

  /* ── Finish option selector ── */
  $('.finish-opt').on('click', function () {
    $('.finish-opt').removeClass('active');
    $(this).addClass('active');
    var selected = $(this).data('finish');
    $('#selectedFinish').text(selected);
  });

  /* ── Tab navigation ── */
  $('.pd-tab-link').on('click', function (e) {
    e.preventDefault();
    var tabId = $(this).data('tab');

    /* Nav active */
    $('.pd-tab-link').removeClass('active');
    $(this).addClass('active');

    /* Content switch */
    $('.pd-tab-content').removeClass('active');
    $('#tab-' + tabId).addClass('active');

    /* Smooth scroll to tab area */
    var tabTop = $('#productTabs').offset().top - 100;
    $('html, body').animate({ scrollTop: tabTop }, 400);
  });

  /* ── Download button feedback ── */
  $('#pdDownloadBtn').on('click', function (e) {
    e.preventDefault();
    var $btn = $(this);
    $btn.html('<i class="bi bi-hourglass-split me-2"></i>Preparing…').prop('disabled', true);
    setTimeout(function () {
      $btn.html('<i class="bi bi-check-circle-fill me-2"></i>Downloaded!');
      setTimeout(function () {
        $btn.html('<i class="bi bi-download me-2"></i>Download Datasheet').prop('disabled', false);
      }, 2000);
    }, 1500);
  });

  /* ── Download card click feedback ── */
  $('.dl-btn').on('click', function (e) {
    e.preventDefault();
    var $btn = $(this);
    $btn.html('<i class="bi bi-check-lg"></i>');
    setTimeout(function () { $btn.html('<i class="bi bi-download"></i>'); }, 2000);
  });

  /* ── Button ripple effect ── */
  $(document).on('click', '.btn-orange', function (e) {
    var $btn = $(this);
    var ripple = $('<span style="position:absolute;width:6px;height:6px;background:rgba(255,255,255,0.5);border-radius:50%;transform:scale(0);animation:rippleAnim 0.6s linear;pointer-events:none;"></span>');
    var off = $btn.offset();
    ripple.css({ left: e.pageX - off.left, top: e.pageY - off.top });
    $btn.css({ position: 'relative', overflow: 'hidden' }).append(ripple);
    setTimeout(function () { ripple.remove(); }, 600);
  });

});


/* ============================================================
   ERAL Industries — Blog Details Page JS
   Requires: jQuery (loaded via main script.js setup)
   ============================================================ */

$(document).ready(function () {

  /* ── 1. STICKY NAVBAR ON SCROLL (already in script.js but included for safety) ── */
  $(window).on('scroll.blog', function () {
    if ($(this).scrollTop() > 60) {
      $('#mainNavbar').addClass('scrolled');
    } else {
      $('#mainNavbar').removeClass('scrolled');
    }
  });

  

  /* ── 3. ANIMATE BLOG STEP NUMBERS ON HOVER ── */
  $(document).on('mouseenter', '.blog-step', function () {
    $(this).find('.blog-step-num').css({ opacity: 1, color: 'var(--orange)', transition: 'all 0.25s' });
  }).on('mouseleave', '.blog-step', function () {
    $(this).find('.blog-step-num').css({ opacity: 0.25 });
  });

  /* ── 4. SIDEBAR SEARCH ── */
  $('.sidebar-search-btn').on('click', function () {
    var query = $('.sidebar-search-input').val().trim();
    if (query.length > 0) {
      // Placeholder: replace with actual search URL
      alert('Searching for: "' + query + '"');
    }
  });
  $('.sidebar-search-input').on('keypress', function (e) {
    if (e.which === 13) {
      $('.sidebar-search-btn').trigger('click');
    }
  });

  /* ── 5. SIDEBAR ENQUIRY FORM ── */
  $('.sidebar-enquiry-widget .btn-orange').on('click', function () {
    var name    = $('.sidebar-enquiry-widget input[type="text"]').first().val().trim();
    var phone   = $('.sidebar-enquiry-widget input[type="tel"]').val().trim();
    var product = $('.sidebar-enquiry-widget input[type="text"]').last().val().trim();

    if (!name || !phone) {
      alert('Please fill in your name and phone number.');
      return;
    }
    // Placeholder submission — replace with actual API/form handler
    var $btn = $(this);
    $btn.text('Sending...').prop('disabled', true);
    setTimeout(function () {
      $btn.text('Enquiry Sent!').css('background', '#16a34a');
      setTimeout(function () {
        $btn.text('Send Enquiry').css('background', '').prop('disabled', false);
        $('.sidebar-enquiry-widget input').val('');
      }, 3000);
    }, 1200);
  });

  /* ── 6. SCROLL ANIMATION FOR ARTICLE ELEMENTS ── */
  var articleObserver = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        $(entry.target).css({ opacity: 1, transform: 'translateY(0)', transition: 'opacity 0.5s ease, transform 0.5s ease' });
        articleObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

  // Apply initial hidden state and observe
  $('.blog-step, .blog-infobox, .blog-pullquote, .blog-industry-card, .blog-cta-banner').each(function () {
    $(this).css({ opacity: 0, transform: 'translateY(20px)' });
    articleObserver.observe(this);
  });

  /* ── 7. SHARE BUTTONS ── */
  var pageUrl   = encodeURIComponent(window.location.href);
  var pageTitle = encodeURIComponent(document.title);

  $('.blog-share-btn.linkedin').attr('href',
    'https://www.linkedin.com/sharing/share-offsite/?url=' + pageUrl).attr('target', '_blank');
  $('.blog-share-btn.facebook').attr('href',
    'https://www.facebook.com/sharer/sharer.php?u=' + pageUrl).attr('target', '_blank');
  $('.blog-share-btn.twitter').attr('href',
    'https://twitter.com/intent/tweet?url=' + pageUrl + '&text=' + pageTitle).attr('target', '_blank');
  $('.blog-share-btn.whatsapp').attr('href',
    'https://wa.me/?text=' + pageTitle + '%20' + pageUrl).attr('target', '_blank');

  /* ── 8. SMOOTH BACK-TO-TOP ON BRAND CLICK ── */
  // Inherited from script.js — no duplicate needed

  /* ── 9. HIGHLIGHT ACTIVE CATEGORY (based on hash) ── */
  if (window.location.hash) {
    var hash = window.location.hash;
    $('.sidebar-cat-list a[href="' + hash + '"]').addClass('active').css({ color: 'var(--orange)', fontWeight: '700' });
  }

});
