/**
 * Catalog
 */

(function () {
  'use strict';

  function setHidden(element, hidden) {
    if (!element) {
      return;
    }

    element.classList.toggle('hidden', hidden);

    if (hidden) {
      element.setAttribute('hidden', '');
    } else {
      element.removeAttribute('hidden');
    }
  }

  var grid = document.querySelector('[data-grid]');
  var count = document.querySelector('[data-count]');
  var empty = document.querySelector('[data-empty]');

  var input = document.querySelector('[data-search-input]');

  if (input && grid) {
    var results = Array.prototype.slice.call(grid.querySelectorAll('[data-cat]')).map(function (card) {
      return {
        element: card,
        haystack: (card.textContent + ' ' + (card.getAttribute('data-keywords') || '')).toLowerCase()
      };
    });

    var echoes = Array.prototype.slice.call(document.querySelectorAll('[data-query-echo]'));
    var clear = document.querySelector('[data-search-clear]');

    var run = function () {
      var query = input.value.trim().toLowerCase();
      var shown = 0;

      results.forEach(function (card) {
        var match = !query || -1 !== card.haystack.indexOf(query);

        setHidden(card.element, !match);

        if (match) {
          shown++;
        }
      });

      if (count) {
        count.textContent = String(shown);
      }

      setHidden(empty, shown > 0);

      echoes.forEach(function (element) {
        element.textContent = input.value.trim();
      });

      if (clear) {
        setHidden(clear, '' === input.value);
      }
    };

    var pending = 0;

    var runSoon = function () {
      window.clearTimeout(pending);
      pending = window.setTimeout(run, 120);
    };

    input.addEventListener('input', runSoon);

    if (clear) {
      clear.addEventListener('click', function () {
        input.value = '';
        run();
        input.focus();
      });
    }

    Array.prototype.slice.call(document.querySelectorAll('[data-search-term]')).forEach(function (button) {
      button.addEventListener('click', function () {
        input.value = button.getAttribute('data-search-term');
        run();
        input.focus();
      });
    });

    run();
  }

  var thumbs = Array.prototype.slice.call(document.querySelectorAll('[data-shot]'));
  var main = document.querySelector('[data-shot-main]');

  if (thumbs.length && main) {
    thumbs.forEach(function (thumb) {
      thumb.addEventListener('click', function () {
        thumbs.forEach(function (other) {
          other.setAttribute('aria-pressed', String(other === thumb));
        });

        main.setAttribute('src', thumb.getAttribute('data-shot'));
        main.setAttribute('alt', thumb.getAttribute('data-alt') || '');

        main.removeAttribute('srcset');
        main.removeAttribute('sizes');
      });
    });
  }
})();
