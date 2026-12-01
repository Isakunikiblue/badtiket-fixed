/**
 * Login InputField Component
 * Handles inline validation error messages, aria-invalid state, and Enter submit.
 */
(function (root) {
  'use strict';

  function getEl(id) {
    return (typeof document !== 'undefined' && id) ? document.getElementById(id) : null;
  }

  function setInvalid(inputId, wrapId, errorId, message) {
    var input = getEl(inputId);
    var wrap = getEl(wrapId);
    var err = getEl(errorId);
    if (input) {
      input.setAttribute('aria-invalid', 'true');
      if (errorId) input.setAttribute('aria-describedby', errorId);
    }
    if (wrap) wrap.classList.add('is-invalid');
    if (err) {
      if (message) {
        err.textContent = message;
        err.classList.remove('d-none');
      } else {
        err.textContent = '';
        err.classList.add('d-none');
      }
    }
  }

  function clearInvalid(inputId, wrapId, errorId) {
    var input = getEl(inputId);
    var wrap = getEl(wrapId);
    var err = getEl(errorId);
    if (input) {
      input.removeAttribute('aria-invalid');
      input.removeAttribute('aria-describedby');
    }
    if (wrap) wrap.classList.remove('is-invalid');
    if (err) {
      err.textContent = '';
      err.classList.add('d-none');
    }
  }

  function bind(opts) {
    var cfg = opts || {};
    var input = getEl(cfg.inputId);
    if (!input) return null;

    if (input.dataset && input.dataset.loginFieldBound === '1') return input;
    if (input.dataset) input.dataset.loginFieldBound = '1';

    input.addEventListener('input', function () {
      clearInvalid(cfg.inputId, cfg.wrapId, cfg.errorId);
      if (typeof cfg.onInput === 'function') cfg.onInput(input.value);
    });

    input.addEventListener('keydown', function (e) {
      if (e && e.key === 'Enter' && typeof cfg.onEnter === 'function') {
        e.preventDefault();
        cfg.onEnter(e);
      }
    });

    return input;
  }

  var api = {
    setInvalid: setInvalid,
    clearInvalid: clearInvalid,
    bind: bind
  };

  root.LoginComponents = root.LoginComponents || {};
  root.LoginComponents.InputField = api;
  if (typeof module !== 'undefined' && module.exports) {
    module.exports = api;
  }
})(typeof window !== 'undefined' ? window : globalThis);
