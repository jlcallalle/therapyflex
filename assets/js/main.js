(function () {
  'use strict';

  var script = document.currentScript;
  var base = script && script.getAttribute('data-assets');
  var pending = {};

  function load(name) {
    if (!pending[name]) {
      pending[name] = new Promise(function (resolve, reject) {
        var element = document.createElement('script');
        element.src = base + '/js/' + name;
        element.onload = resolve;
        element.onerror = reject;
        document.head.appendChild(element);
      });
    }
    return pending[name];
  }

  function stylesheet(name) {
    var element = document.createElement('link');
    element.rel = 'stylesheet';
    element.href = base + '/css/' + name;
    document.head.appendChild(element);
  }

  function start() {
    var body = document.body;
    var menu = document.querySelector('.site-mobile-menu');
    var menuBody = document.querySelector('.site-mobile-menu-body');
    var toggles = document.querySelectorAll('.js-menu-toggle');
    function setMenu(open) {
      body.classList.toggle('offcanvas-menu', open);
      toggles.forEach(function (toggle) {
        toggle.classList.toggle('active', open);
        toggle.setAttribute('aria-expanded', String(open));
      });
    }
    if (menuBody && !menuBody.children.length) {
      document.querySelectorAll('.js-clone-nav').forEach(function (original) {
        var clone = original.cloneNode(true);
        clone.className = 'site-nav-wrap';
        // Cloned navigation must not introduce duplicate element IDs.
        clone.removeAttribute('id');
        clone.querySelectorAll('[id]').forEach(function (item) { item.removeAttribute('id'); });
        menuBody.appendChild(clone);
      });
      menuBody.querySelectorAll('.has-children').forEach(function (item, index) {
        var submenu = item.querySelector('ul');
        if (!submenu) return;
        var button = document.createElement('button');
        button.type = 'button';
        button.className = 'arrow-collapse collapsed';
        button.setAttribute('aria-label', 'Mostrar submenú');
        button.setAttribute('aria-expanded', 'false');
        submenu.id = 'tf-mobile-submenu-' + index;
        submenu.classList.add('collapse');
        button.setAttribute('aria-controls', submenu.id);
        item.prepend(button);
        button.addEventListener('click', function () {
          var open = !submenu.classList.contains('show');
          submenu.classList.toggle('show', open);
          button.classList.toggle('active', open);
          button.setAttribute('aria-expanded', String(open));
        });
      });
    }
    toggles.forEach(function (toggle) {
      toggle.addEventListener('click', function (event) {
        event.preventDefault();
        setMenu(!body.classList.contains('offcanvas-menu'));
      });
    });
    setMenu(false);
    document.addEventListener('click', function (event) {
      if (menu && !menu.contains(event.target) && !event.target.closest('.js-menu-toggle')) setMenu(false);
    });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') setMenu(false);
    });
    window.addEventListener('resize', function () {
      if (window.innerWidth >= 1200) setMenu(false);
    });

    // Legacy widgets load their dependencies only when their markup is present.
    var carousel = document.querySelector('.owl-carousel-2, .slide-one-item');
    var popup = document.querySelector('.image-popup, .popup-youtube, .popup-vimeo, .popup-gmaps');
    var datepicker = document.querySelector('.datepicker');
    var countdown = document.querySelector('#date-countdown');
    var counter = document.querySelector('.section-counter');
    var bootstrap = document.querySelector('[data-toggle]:not(.arrow-collapse)');
    if (!base || !(carousel || popup || datepicker || countdown || counter || bootstrap)) return;

    var jquery = window.jQuery ? Promise.resolve() : load('jquery-3.3.1.min.js');
    jquery.then(function () {
      var $ = window.jQuery;
      if (carousel) {
        stylesheet('owl.carousel.min.css');
        stylesheet('owl.theme.default.min.css');
        load('owl.carousel.min.js').then(function () {
          $('.owl-carousel-2').owlCarousel({ items: 1, loop: true, margin: 30, autoplay: true, nav: true,
            navText: ['<span class="icon-arrow_back">', '<span class="icon-arrow_forward">'],
            responsive: { 1000: { items: 2 } } });
          $('.slide-one-item').owlCarousel({ items: 1, loop: true, margin: 0, smartSpeed: 1000, autoplay: true, nav: true,
            navText: ['<span class="icon-keyboard_arrow_left">', '<span class="icon-keyboard_arrow_right">'] });
        }).catch(warn);
      }
      if (popup) {
        stylesheet('magnific-popup.css');
        load('jquery.magnific-popup.min.js').then(function () {
          $('.image-popup').magnificPopup({ type: 'image', gallery: { enabled: true }, image: { verticalFit: true } });
          $('.popup-youtube, .popup-vimeo, .popup-gmaps').magnificPopup({ type: 'iframe', disableOn: 700 });
        }).catch(warn);
      }
      if (datepicker) {
        stylesheet('jquery-ui.css');
        load('jquery-ui.js').then(function () { $('.datepicker').datepicker(); }).catch(warn);
      }
      if (countdown) load('jquery.countdown.min.js').then(function () {
        var date = countdown.getAttribute('data-date');
        if (date) $(countdown).countdown(date, function (event) { $(this).text(event.strftime('%D días %H:%M:%S')); });
      }).catch(warn);
      if (counter) load('jquery.animateNumber.min.js').then(function () {
        var observer = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            $(entry.target).find('.block-counter-1-number').each(function () {
              $(this).animateNumber({ number: Number(this.getAttribute('data-number')) || 0 }, 1200);
            });
            observer.unobserve(entry.target);
          });
        });
        document.querySelectorAll('.section-counter').forEach(function (item) { observer.observe(item); });
      }).catch(warn);
      if (bootstrap) load('popper.min.js').then(function () { return load('bootstrap.min.js'); }).catch(warn);
    }).catch(warn);
  }
  function warn() { console.warn('No se pudo cargar un componente opcional de TherapyFlex.'); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start);
  else start();
})();
