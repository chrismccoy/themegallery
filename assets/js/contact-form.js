/**
 * Contact form submission over the REST API.
 */

(function () {
  'use strict';

  if ('undefined' === typeof window.themegalleryContact || !window.fetch) {
    return;
  }

  var config = window.themegalleryContact;
  var form = document.querySelector('[data-contact-form]');

  if (!form) {
    return;
  }

  var submit = form.querySelector('[data-contact-submit]');
  var submitLabel = form.querySelector('[data-contact-submit-label]');
  var success = document.querySelector('[data-contact-success]');
  var error = document.querySelector('[data-contact-error]');
  var errorFields = Array.prototype.slice.call(document.querySelectorAll('[data-field-error]'));

  function setHidden(element, hidden) {
    if (!element) {
      return;
    }

    if (hidden) {
      element.setAttribute('hidden', '');
    } else {
      element.removeAttribute('hidden');
    }
  }

  function clearFieldErrors() {
    errorFields.forEach(function (element) {
      var name = element.getAttribute('data-field-error');
      var field = form.querySelector('[name="' + name + '"]');

      element.textContent = '';
      setHidden(element, true);

      if (field) {
        field.removeAttribute('aria-invalid');
      }
    });
  }

  function showFieldErrors(names) {
    var focused = false;

    names.forEach(function (name) {
      var element = form.querySelector('[data-field-error="' + name + '"]');
      var field = form.querySelector('[name="' + name + '"]');

      if (element) {
        element.textContent = config.strings.required;
        setHidden(element, false);
      }

      if (field) {
        field.setAttribute('aria-invalid', 'true');

        if (!focused) {
          field.focus();
          focused = true;
        }
      }
    });
  }

  function setSending(sending) {
    if (!submit) {
      return;
    }

    submit.disabled = sending;
    submit.setAttribute('aria-busy', sending ? 'true' : 'false');

    if (submitLabel) {
      submitLabel.textContent = sending ? config.strings.sending : config.strings.send;
    }
  }

  form.addEventListener('submit', function (event) {
    event.preventDefault();

    clearFieldErrors();
    setHidden(success, true);
    setHidden(error, true);
    setSending(true);

    var payload = new URLSearchParams();

    new FormData(form).forEach(function (value, key) {
      payload.append(key, value);
    });

    fetch(config.endpoint, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'X-WP-Nonce': config.nonce,
        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
      },
      body: payload.toString()
    })
      .then(function (response) {
        return response.json().then(function (body) {
          return { ok: response.ok, body: body };
        });
      })
      .then(function (result) {
        setSending(false);

        if (result.ok && result.body && result.body.success) {
          form.reset();
          success.textContent = result.body.message;
          setHidden(success, false);
          success.focus();

          return;
        }

        var message = result.body && result.body.message ? result.body.message : config.strings.network;
        var fields = result.body && result.body.data && result.body.data.fields ? result.body.data.fields : [];

        error.textContent = message;
        setHidden(error, false);

        if (fields.length) {
          showFieldErrors(fields);
        }
      })
      .catch(function () {
        setSending(false);
        error.textContent = config.strings.network;
        setHidden(error, false);
      });
  });

  if (success) {
    success.setAttribute('tabindex', '-1');
  }
})();
