(function () {
  'use strict';

  var header = document.getElementById('site-header');
  if (header) {
    var onScroll = function () {
      header.classList.toggle('is-scrolled', window.scrollY > 8);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  document.querySelectorAll('.awm-mobile-menu').forEach(function (menu) {
    var summary = menu.querySelector('summary');

    menu.addEventListener('click', function (event) {
      if (event.target.closest('a')) {
        menu.open = false;
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && menu.open) {
        menu.open = false;
        if (summary) {
          summary.focus();
        }
      }
    });

    document.addEventListener('click', function (event) {
      if (menu.open && !menu.contains(event.target)) {
        menu.open = false;
      }
    });
  });

  document.querySelectorAll('.awm-chip').forEach(function (chip) {
    var chipSummary = chip.querySelector('summary');

    chip.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && chip.open) {
        chip.open = false;
        if (chipSummary) {
          chipSummary.focus();
        }
      }
    });
  });

  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var aosNodes = document.querySelectorAll('[data-aos]');

  if (reduce || !window.AOS) {
    aosNodes.forEach(function (node) {
      node.removeAttribute('data-aos');
      node.removeAttribute('data-aos-delay');
    });
  } else {
    window.AOS.init({
      duration: 450,
      easing: 'ease-out',
      once: true,
      offset: 60,
    });
  }

  window.awmToast = function (message, type) {
    if (!message) {
      return;
    }

    var styles = getComputedStyle(document.documentElement);
    var successColor = styles.getPropertyValue('--color-success').trim() || '#15803d';
    var dangerColor = styles.getPropertyValue('--color-danger').trim() || '#b91c1c';
    var background = type === 'error' ? dangerColor : successColor;
    var role = type === 'error' ? 'alert' : 'status';

    if (window.Toastify) {
      window.Toastify({
        text: message,
        duration: 3500,
        close: true,
        gravity: 'top',
        position: 'right',
        offset: { y: 80 },
        style: {
          background: background,
          borderRadius: '12px',
          maxWidth: '360px',
          fontSize: '14px',
          boxShadow: '0 12px 32px rgb(15 23 42 / 0.14)',
        },
      }).showToast();

      var nodes = document.querySelectorAll('.toastify');
      var last = nodes[nodes.length - 1];
      if (last) {
        last.setAttribute('role', role);
      }
      return;
    }

    var fallback = document.createElement('div');
    fallback.className = 'fixed right-4 top-24 z-50 max-w-[360px] rounded-[12px] px-5 py-4 text-sm font-medium text-white shadow-media';
    fallback.style.backgroundColor = background;
    fallback.setAttribute('role', role);
    fallback.textContent = message;
    document.body.appendChild(fallback);
    window.setTimeout(function () {
      fallback.remove();
    }, 4000);
  };
})();
