/**
 * Repeater rows in the Theme Details meta box.
 */

(function () {
  'use strict';

  var strings =
    'undefined' !== typeof window.themegalleryAdmin && window.themegalleryAdmin.strings
      ? window.themegalleryAdmin.strings
      : {
          mediaTitle: '',
          mediaButton: '',
          confirmRemove: '',
          noImage: ''
        };

  var repeaters = Array.prototype.slice.call(document.querySelectorAll('[data-repeater]'));

  if (!repeaters.length) {
    return;
  }

  function reindex(repeater) {
    var group = repeater.getAttribute('data-repeater');
    var rows = Array.prototype.slice.call(repeater.querySelectorAll('[data-repeater-row]'));

    rows.forEach(function (row, index) {
      Array.prototype.slice.call(row.querySelectorAll('input, textarea, select')).forEach(function (field) {
        var name = field.getAttribute('name');

        if (name) {
          field.setAttribute(
            'name',
            name.replace(new RegExp('^themegallery_' + group + '\\[[^\\]]*\\]'), 'themegallery_' + group + '[' + index + ']')
          );
        }

        var id = field.getAttribute('id');

        if (id) {
          var updated = id.replace(new RegExp('^themegallery-' + group + '-[^-]*-'), 'themegallery-' + group + '-' + index + '-');

          field.setAttribute('id', updated);

          var label = row.querySelector('label[for="' + id + '"]');

          if (label) {
            label.setAttribute('for', updated);
          }
        }
      });
    });
  }

  function chooseImage(row) {
    if (!window.wp || !window.wp.media) {
      return;
    }

    var field = row.querySelector('[data-repeater-image-id]');
    var preview = row.querySelector('[data-repeater-image-preview]');

    if (!field) {
      return;
    }

    var frame = window.wp.media({
      title: strings.mediaTitle,
      button: { text: strings.mediaButton },
      library: { type: 'image' },
      multiple: false
    });

    frame.on('select', function () {
      var attachment = frame.state().get('selection').first().toJSON();

      field.value = attachment.id;

      if (preview) {
        var url =
          attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;

        preview.textContent = '';

        var image = document.createElement('img');
        image.setAttribute('src', url);
        image.setAttribute('alt', attachment.alt || '');
        preview.appendChild(image);
      }
    });

    frame.open();
  }

  repeaters.forEach(function (repeater) {
    var rowsHost = repeater.querySelector('[data-repeater-rows]');
    var template = repeater.querySelector('[data-repeater-template]');
    var addButton = repeater.querySelector('[data-repeater-add]');

    if (!rowsHost || !template) {
      return;
    }

    if (addButton) {
      addButton.addEventListener('click', function () {
        var group = repeater.getAttribute('data-repeater');
        var index = rowsHost.querySelectorAll('[data-repeater-row]').length;
        var markup = template.innerHTML
          .split('[__INDEX__]')
          .join('[' + index + ']')
          .split('-__INDEX__-')
          .join('-' + index + '-');

        var holder = document.createElement('div');
        holder.innerHTML = markup;

        var row = holder.querySelector('[data-repeater-row]');

        if (!row) {
          return;
        }

        rowsHost.appendChild(row);
        reindex(repeater);

        var firstField = row.querySelector('input:not([type="hidden"]), textarea, select');

        if (firstField) {
          firstField.focus();
        }
      });
    }

    repeater.addEventListener('click', function (event) {
      var row = event.target.closest('[data-repeater-row]');

      if (!row) {
        return;
      }

      if (event.target.closest('[data-repeater-remove]')) {
        if (strings.confirmRemove && !window.confirm(strings.confirmRemove)) {
          return;
        }

        row.parentNode.removeChild(row);
        reindex(repeater);

        return;
      }

      var move = event.target.closest('[data-repeater-move]');

      if (move) {
        var direction = move.getAttribute('data-repeater-move');
        var sibling = 'up' === direction ? row.previousElementSibling : row.nextElementSibling;

        if (!sibling) {
          return;
        }

        if ('up' === direction) {
          row.parentNode.insertBefore(row, sibling);
        } else {
          row.parentNode.insertBefore(sibling, row);
        }

        reindex(repeater);
        move.focus();

        return;
      }

      if (event.target.closest('[data-repeater-image-select]')) {
        event.preventDefault();
        chooseImage(row);
      }
    });
  });
})();
