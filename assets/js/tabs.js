(function () {
  'use strict';

  var nav = document.querySelector('[data-awm-tabs]');

  if (!nav) {
    return;
  }

  var links = Array.prototype.slice.call(nav.querySelectorAll('[data-tab-target]'));
  var sections = links
    .map(function (link) {
      return document.getElementById(link.getAttribute('data-tab-target'));
    })
    .filter(Boolean);

  if (!sections.length) {
    return;
  }

  var setActive = function (id) {
    links.forEach(function (link) {
      if (link.getAttribute('data-tab-target') === id) {
        link.setAttribute('aria-current', 'true');
      } else {
        link.removeAttribute('aria-current');
      }
    });
  };

  links.forEach(function (link) {
    link.addEventListener('click', function () {
      setActive(link.getAttribute('data-tab-target'));
    });
  });

  var visible = [];
  var observer = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry) {
        var index = visible.indexOf(entry.target.id);
        if (entry.isIntersecting && index === -1) {
          visible.push(entry.target.id);
        }
        if (!entry.isIntersecting && index !== -1) {
          visible.splice(index, 1);
        }
      });

      var first = sections.filter(function (section) {
        return visible.indexOf(section.id) !== -1;
      })[0];

      if (first) {
        setActive(first.id);
      }
    },
    { rootMargin: '-160px 0px -55% 0px', threshold: 0 }
  );

  sections.forEach(function (section) {
    observer.observe(section);
  });
})();
