/**
 * Login PasswordField Component
 * Extends InputField with accessible show/hide toggle and Caps Lock warning.
 */
(function (root) {
  'use strict';

  function getEl(id) {
    return (typeof document !== 'undefined' && id) ? document.getElementById(id) : null;
  }

  function toggleVisibility(inputId, btnId, iconId) {
    var input = getEl(inputId || 'loginPass');
    var btn = getEl(btnId || 'togglePasswordBtn');
    var icon = getEl(iconId || 'togglePasswordIcon');
    if (!input) return false;

    var willShow = (input.type === 'password');
    input.type = willShow ? 'text' : 'password';

    if (icon) {
      icon.classList.toggle('fa-eye', !willShow);
      icon.classList.toggle('fa-eye-slash', willShow);
    }
    if (btn) {
      btn.setAttribute('aria-pressed', willShow ? 'true' : 'false');
      btn.setAttribute('aria-label', willShow ? 'Sembunyikan password' : 'Tampilkan password');
    }
    return willShow;
  }

  function updateCapsLockState(event, warnId) {
    var warnEl = getEl(warnId || 'loginCapsLockWarn');
    if (!warnEl || !event || typeof event.getModifierState !== 'function') return false;
    var active = !!event.getModifierState('CapsLock');
    warnEl.classList.toggle('d-none', !active);
    return active;
  }

  function bind(opts) {
    var cfg = opts || {};
    var inputField = (root.LoginComponents && root.LoginComponents.InputField) || null;
    if (inputField) {
      inputField.bind({
        inputId: cfg.inputId || 'loginPass',
        wrapId: cfg.wrapId || 'loginPassWrap',
        errorId: cfg.errorId || 'loginPassError',
        onEnter: cfg.onEnter,
        onInput: cfg.onInput
      });
    }

    var input = getEl(cfg.inputId || 'loginPass');
    var warnId = cfg.capsWarnId || 'loginCapsLockWarn';
    if (input && (!input.dataset || input.dataset.capsBound !== '1')) {
      if (input.dataset) input.dataset.capsBound = '1';
      var onKeyEvent = function (e) { updateCapsLockState(e, warnId); };
      input.addEventListener('keydown', onKeyEvent);
      input.addEventListener('keyup', onKeyEvent);
      input.addEventListener('blur', function () {
        var warnEl = getEl(warnId);
        if (warnEl) warnEl.classList.add('d-none');
      });
    }

    var btn = getEl(cfg.toggleBtnId || 'togglePasswordBtn');
    if (btn && (!btn.dataset || btn.dataset.toggleBound !== '1')) {
      if (btn.dataset) btn.dataset.toggleBound = '1';
      btn.addEventListener('click', function () {
        toggleVisibility(cfg.inputId || 'loginPass', cfg.toggleBtnId || 'togglePasswordBtn', cfg.iconId || 'togglePasswordIcon');
      });
    }
  }

  var api = {
    toggleVisibility: toggleVisibility,
    updateCapsLockState: updateCapsLockState,
    bind: bind
  };

  root.LoginComponents = root.LoginComponents || {};
  root.LoginComponents.PasswordField = api;
  if (typeof module !== 'undefined' && module.exports) {
    module.exports = api;
  }
})(typeof window !== 'undefined' ? window : globalThis);
