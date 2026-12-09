(function () {
  'use strict';

  var config = window.awmData;

  if (!config) {
    return;
  }

  var strings = config.strings || {};
  var forms = document.querySelectorAll('form[data-awm-form]');

  if (!forms.length) {
    return;
  }

  var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  var phonePattern = /^[0-9+\-\s]{6,20}$/;
  var requiredMessages = {
    nama: strings.namaEmpty,
    nama_depan: strings.namaDepanEmpty,
    nama_belakang: strings.namaBelakangEmpty,
    perusahaan: strings.companyEmpty,
    judul: strings.titleEmpty,
    pesan: strings.pesanEmpty,
  };

  function errorBox(form, name) {
    return form.querySelector('[data-error-for="' + name + '"]');
  }

  function showError(input, message) {
    input.setAttribute('aria-invalid', 'true');
    var box = errorBox(input.form, input.name);
    if (box) {
      box.textContent = message;
    }
  }

  function clearError(input) {
    input.removeAttribute('aria-invalid');
    var box = errorBox(input.form, input.name);
    if (box) {
      box.textContent = '';
    }
  }

  function validate(input) {
    if (!input.name || input.type === 'hidden' || input.name === 'awm_website') {
      return true;
    }

    var value = input.value.trim();
    var required = input.hasAttribute('required');
    var message = '';

    if (input.name === 'email') {
      if (!value) {
        message = strings.emailEmpty;
      } else if (!emailPattern.test(value)) {
        message = strings.emailFormat;
      }
    } else if (input.name === 'hp') {
      if (!value) {
        message = strings.phoneEmpty;
      } else if (!phonePattern.test(value)) {
        message = strings.phoneFormat;
      }
    } else if (input.name === 'jumlah') {
      if (!value) {
        message = strings.amountEmpty;
      } else if (!Number.isInteger(Number(value)) || Number(value) < 1) {
        message = strings.amountFormat;
      }
    } else if (required && !value) {
      message = requiredMessages[input.name] || strings.required;
    }

    if (message) {
      showError(input, message);
      return false;
    }

    clearError(input);
    return true;
  }

  function validateScope(scope, form) {
    var first = null;

    scope.querySelectorAll('input, textarea, select').forEach(function (control) {
      if (!validate(control) && !first) {
        first = control;
      }
    });

    return { ok: !first, first: first };
  }

  function setStatus(form, message) {
    var status = form.querySelector('[data-awm-status]');
    if (status) {
      status.textContent = message;
    }
  }

  function handleFieldErrors(form, payload) {
    var errors = payload && payload.errors ? payload.errors : {};

    Object.keys(errors).forEach(function (name) {
      var input = form.querySelector('[name="' + name + '"]');
      if (input) {
        showError(input, errors[name]);
      }
    });

    var message = payload && payload.message ? payload.message : strings.genericError;
    window.awmToast(message, 'error');
    setStatus(form, message);

    var first = form.querySelector('[aria-invalid="true"]');
    if (first) {
      first.focus();
    }
  }

  function resetForm(form) {
    form.reset();
    form.querySelectorAll('[aria-invalid="true"]').forEach(function (input) {
      clearError(input);
    });
    form.querySelectorAll('[data-error-for]').forEach(function (box) {
      box.textContent = '';
    });
  }

  function handleSuccess(form, payload) {
    resetForm(form);
    var message = payload && payload.message ? payload.message : strings.success;
    window.awmToast(message, 'success');
    setStatus(form, message);
  }

  function send(form, button) {
    var data = new FormData(form);
    data.set('action', config.action || 'awm_pendaftaran');
    data.set('nonce', config.nonce);

    var original = button ? button.innerHTML : '';

    if (button) {
      button.disabled = true;
      button.textContent = strings.sending;
    }

    setStatus(form, strings.sending);

    return fetch(config.ajaxUrl, {
      method: 'POST',
      body: data,
      credentials: 'same-origin',
    })
      .then(function (response) {
        return response
          .json()
          .catch(function () {
            return null;
          })
          .then(function (payload) {
            if (!response.ok || !payload || !payload.success) {
              handleFieldErrors(form, payload);
              return null;
            }
            return payload;
          });
      })
      .catch(function () {
        handleFieldErrors(form, null);
        return null;
      })
      .finally(function () {
        if (button) {
          button.disabled = false;
          button.innerHTML = original;
        }
      });
  }

  function bindLiveValidation(form) {
    form.querySelectorAll('input, textarea, select').forEach(function (input) {
      input.addEventListener('input', function () {
        if (input.getAttribute('aria-invalid') === 'true') {
          validate(input);
        }
      });
    });
  }

  document.querySelectorAll('form[data-awm-form="samping"]').forEach(function (form) {
    bindLiveValidation(form);

    form.addEventListener('submit', function (event) {
      event.preventDefault();

      var result = validateScope(form, form);
      if (!result.ok) {
        result.first.focus();
        window.awmToast(strings.required, 'error');
        return;
      }

      send(form, form.querySelector('[data-awm-submit]')).then(function (payload) {
        if (payload) {
          handleSuccess(form, payload);
        }
      });
    });
  });

  document.querySelectorAll('form[data-awm-form="kontak"]').forEach(function (form) {
    bindLiveValidation(form);

    form.addEventListener('submit', function (event) {
      event.preventDefault();

      var result = validateScope(form, form);
      if (!result.ok) {
        result.first.focus();
        window.awmToast(strings.required, 'error');
        return;
      }

      send(form, form.querySelector('[data-awm-submit]')).then(function (payload) {
        if (payload) {
          handleSuccess(form, payload);
        }
      });
    });
  });

  document.querySelectorAll('form[data-awm-form="bertahap"]').forEach(function (form) {
    var panels = Array.prototype.slice.call(form.querySelectorAll('[data-awm-step]'));

    if (!panels.length) {
      return;
    }

    var dots = Array.prototype.slice.call(document.querySelectorAll('[data-awm-progress] .awm-step-dot'));
    var count = document.querySelector('[data-awm-step-count]');
    var name = document.querySelector('[data-awm-step-name]');
    var current = 0;

    function updateSummary() {
      form.querySelectorAll('[data-awm-summary]').forEach(function (target) {
        var key = target.getAttribute('data-awm-summary');
        var input = form.querySelector('[name="' + key + '"]');
        var value = input ? input.value.trim() : '';
        target.textContent = value || '-';
      });
    }

    function show(index) {
      current = index;

      panels.forEach(function (panel, position) {
        var active = position === index;
        panel.hidden = !active;
        panel.classList.remove('is-entering');
        if (active) {
          void panel.offsetWidth;
          panel.classList.add('is-entering');
        }
      });

      dots.forEach(function (dot, position) {
        dot.setAttribute('data-active', position <= index ? 'true' : 'false');
      });

      if (count) {
        count.textContent = String(index + 1);
      }

      if (name && panels[index]) {
        var heading = panels[index].querySelector('h3');
        if (heading) {
          name.textContent = heading.textContent.trim();
        }
      }
    }

    function focusFirst(panel) {
      var control = panel.querySelector('input, textarea, select');
      if (control) {
        control.focus();
      }
    }

    form.querySelectorAll('[data-awm-next]').forEach(function (button) {
      button.addEventListener('click', function () {
        var result = validateScope(panels[current], form);
        if (!result.ok) {
          result.first.focus();
          return;
        }

        if (current < panels.length - 1) {
          current += 1;
          if (current === panels.length - 1) {
            updateSummary();
          }
          show(current);
          focusFirst(panels[current]);
        }
      });
    });

    form.querySelectorAll('[data-awm-back]').forEach(function (button) {
      button.addEventListener('click', function () {
        if (current > 0) {
          show(current - 1);
          focusFirst(panels[current]);
        }
      });
    });

    bindLiveValidation(form);

    form.addEventListener('submit', function (event) {
      event.preventDefault();

      for (var index = 0; index < panels.length; index += 1) {
        var result = validateScope(panels[index], form);
        if (!result.ok) {
          show(index);
          result.first.focus();
          window.awmToast(strings.required, 'error');
          return;
        }
      }

      updateSummary();

      send(form, form.querySelector('[data-awm-submit]')).then(function (payload) {
        if (!payload) {
          var invalid = form.querySelector('[aria-invalid="true"]');
          if (invalid) {
            var panel = invalid.closest('[data-awm-step]');
            var position = panels.indexOf(panel);
            if (position !== -1) {
              show(position);
            }
          }
          return;
        }

        handleSuccess(form, payload);
        current = 0;
        updateSummary();
        show(0);
      });
    });
  });
})();
