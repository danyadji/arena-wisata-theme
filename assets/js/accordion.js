(function () {
  'use strict';

  document.querySelectorAll('[data-awm-accordion]').forEach(function (trigger) {
    var panel = document.getElementById(trigger.getAttribute('aria-controls'));

    if (!panel) {
      return;
    }

    var open = trigger.hasAttribute('data-default-open');
    trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
    panel.dataset.collapsed = open ? 'false' : 'true';

    trigger.addEventListener('click', function () {
      var isOpen = trigger.getAttribute('aria-expanded') === 'true';
      trigger.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
      panel.dataset.collapsed = isOpen ? 'true' : 'false';
    });
  });
})();
