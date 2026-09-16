/**
 * Mobile navigation.
 */

(function () {
  'use strict';

  var toggle = document.querySelector('[data-nav-toggle]');
  var panel = document.querySelector('[data-nav-panel]');

  if (!toggle || !panel) {
    return;
  }

  var label = toggle.querySelector('[data-nav-toggle-label]');
  var icon = toggle.querySelector('[data-nav-toggle-icon]');

  var FOCUSABLE = 'a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])';

  var strings = {
    open: toggle.getAttribute('data-nav-toggle-open') || (label ? label.textContent : ''),
    close: toggle.getAttribute('data-nav-toggle-close') || ''
  };

  function isOpen() {
    return 'true' === toggle.getAttribute('aria-expanded');
  }

  function focusableItems() {
    return Array.prototype.slice.call(panel.querySelectorAll(FOCUSABLE)).filter(function (element) {
      return null !== element.offsetParent;
    });
  }

  function open() {
    panel.removeAttribute('hidden');
    toggle.setAttribute('aria-expanded', 'true');

    if (label) {
      label.textContent = strings.close;
    }

    if (icon) {
      icon.classList.remove('fa-bars');
      icon.classList.add('fa-xmark');
    }

    document.addEventListener('keydown', onKeydown);
    document.addEventListener('click', onDocumentClick);
  }

  function close(returnFocus) {
    panel.setAttribute('hidden', '');
    toggle.setAttribute('aria-expanded', 'false');

    if (label) {
      label.textContent = strings.open;
    }

    if (icon) {
      icon.classList.remove('fa-xmark');
      icon.classList.add('fa-bars');
    }

    document.removeEventListener('keydown', onKeydown);
    document.removeEventListener('click', onDocumentClick);

    if (returnFocus) {
      toggle.focus();
    }
  }

  function onKeydown(event) {
    if ('Escape' === event.key) {
      close(true);

      return;
    }

    if ('Tab' !== event.key) {
      return;
    }

    var items = focusableItems();

    if (!items.length) {
      return;
    }

    var first = items[0];
    var last = items[items.length - 1];

    if (event.shiftKey && (document.activeElement === first || document.activeElement === toggle)) {
      event.preventDefault();
      last.focus();

      return;
    }

    if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      toggle.focus();
    }
  }

  function onDocumentClick(event) {
    if (!panel.contains(event.target) && !toggle.contains(event.target)) {
      close(false);
    }
  }

  toggle.addEventListener('click', function () {
    if (isOpen()) {
      close(false);
    } else {
      open();
    }
  });

  var resizePending = false;

  window.addEventListener('resize', function () {
    if (resizePending) {
      return;
    }

    resizePending = true;

    window.requestAnimationFrame(function () {
      resizePending = false;

      if (isOpen() && window.innerWidth >= 768) {
        close(false);
      }
    });
  });
})();
