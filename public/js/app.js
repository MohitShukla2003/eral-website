

$(document).ready(function () {

  /* ── 1. STICKY NAVBAR SCROLL EFFECT ── */
  $(window).on('scroll', function () {
    if ($(this).scrollTop() > 60) {
      $('#mainNavbar').addClass('scrolled');
    } else {
      $('#mainNavbar').removeClass('scrolled');
    }
  });

  /* ── READING PROGRESS BAR ── */
var $progressBar = $('<div id="readingProgress"></div>').css({
  position: 'fixed',
  top: 0,
  left: 0,
  height: '3px',
  background: 'var(--orange)',
  zIndex: 9999,
  width: '0%',
  transition: 'width 0.1s linear',
  boxShadow: '0 0 8px rgba(249,115,22,0.6)'
});
$('body').prepend($progressBar);

$(window).on('scroll.progress', function () {
  var scrollTop = $(this).scrollTop();
  var docHeight = $(document).height() - $(window).height();
  var progress  = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
  $progressBar.css('width', progress + '%');
});


  
  /* ── 2. SMOOTH SCROLL FOR ANCHOR LINKS ── */
  $('a[href^="#"]').on('click', function (e) {
    var target = $(this).attr('href');
    if ($(target).length) {
      e.preventDefault();
      var offset = $(target).offset().top - 75;
      $('html, body').animate({ scrollTop: offset }, 700, 'swing');
      // Close mobile menu if open
      $('#navbarNav').collapse('hide');
    }
  });

  /* ── 9. NAVBAR ACTIVE LINK HIGHLIGHT ON SCROLL ── */
  var sections = $('section[id]');
  $(window).on('scroll.nav', function () {
    var scrollPos = $(this).scrollTop() + 100;
    sections.each(function () {
      var top = $(this).offset().top;
      var bottom = top + $(this).outerHeight();
      var id = $(this).attr('id');
      if (scrollPos >= top && scrollPos < bottom) {
        $('.navbar-nav .nav-link').removeClass('active');
        $('.navbar-nav .nav-link[href="#' + id + '"]').addClass('active');
      }
    });
  });

  /* ── 10. SCROLL-TO-TOP ON LOGO CLICK ── */
  $('.navbar-brand').on('click', function (e) {
    e.preventDefault();
    $('html, body').animate({ scrollTop: 0 }, 700);
  });

  /* ── 11. BUTTON RIPPLE EFFECT ── */
  $(document).on('click', '.btn-orange, .btn-product', function (e) {
    var $btn = $(this);
    var ripple = $('<span class="btn-ripple"></span>');
    var btnOffset = $btn.offset();
    var x = e.pageX - btnOffset.left;
    var y = e.pageY - btnOffset.top;
    ripple.css({ left: x, top: y });
    $btn.css('position', 'relative').css('overflow', 'hidden').append(ripple);
    setTimeout(function () { ripple.remove(); }, 600);
  });

});

/* ── RIPPLE CSS (injected) ── */
(function () {
  var style = document.createElement('style');
  style.textContent = `
    .btn-ripple {
      position: absolute;
      width: 6px; height: 6px;
      background: rgba(255,255,255,0.5);
      border-radius: 50%;
      transform: scale(0);
      animation: rippleAnim 0.6s linear;
      pointer-events: none;
    }
    @keyframes rippleAnim {
      to { transform: scale(50); opacity: 0; }
    }
    .navbar-nav .nav-link.active { color: var(--orange) !important; }
  `;
  document.head.appendChild(style);
})();

