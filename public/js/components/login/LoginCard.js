/**
 * Login LoginCard Controller
 * Initializes PanelBrand, FormLogin, field bindings, and top-right theme switcher.
 */
(function (root) {
  'use strict';

  function syncThemeButton() {
    if (typeof document === 'undefined') return;
    var theme = document.documentElement.getAttribute('data-theme') || 'light';
    if (typeof root.updateThemeToggleButton === 'function') {
      root.updateThemeToggleButton(theme);
      return;
    }
    var btn = document.getElementById('btnLoginThemeToggle');
    if (!btn) return;
    var isDark = (theme === 'dark');
    btn.innerHTML = isDark
      ? '<i class="fa-solid fa-sun" aria-hidden="true"></i><span>Mode terang</span>'
      : '<i class="fa-solid fa-moon" aria-hidden="true"></i><span>Mode gelap</span>';
    btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
  }

  function handleThemeToggle() {
    if (typeof root.toggleMataTheme === 'function') {
      root.toggleMataTheme();
      return;
    }
    if (typeof document === 'undefined') return;
    var current = document.documentElement.getAttribute('data-theme') || 'light';
    var next = (current === 'dark') ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    try { localStorage.setItem('mata_ui_theme', next); } catch (e) {}
    syncThemeButton();
  }

  function init(callbacks) {
    var cb = callbacks || {};
    var comps = root.LoginComponents || {};

    try {
      var saved = localStorage.getItem('mata_ui_theme');
      if (saved === 'dark' || saved === 'light') {
        document.documentElement.setAttribute('data-theme', saved);
      }
    } catch (e) {}
    syncThemeButton();

    var themeBtn = typeof document !== 'undefined' ? document.getElementById('btnLoginThemeToggle') : null;
    if (themeBtn && (!themeBtn.dataset || themeBtn.dataset.themeBound !== '1')) {
      if (themeBtn.dataset) themeBtn.dataset.themeBound = '1';
      themeBtn.addEventListener('click', handleThemeToggle);
    }

    if (comps.PanelBrand) {
      comps.PanelBrand.initQuotes('loginQuote');
    }

    var onSubmit = function () {
      if (typeof cb.onLogin === 'function') {
        cb.onLogin();
      } else if (comps.FormLogin) {
        comps.FormLogin.submit(cb);
      }
    };

    if (comps.InputField) {
      comps.InputField.bind({
        inputId: 'loginUser',
        wrapId: 'loginUserWrap',
        errorId: 'loginUserError',
        onEnter: onSubmit
      });
    }

    if (comps.PasswordField) {
      comps.PasswordField.bind({
        inputId: 'loginPass',
        wrapId: 'loginPassWrap',
        errorId: 'loginPassError',
        toggleBtnId: 'togglePasswordBtn',
        iconId: 'togglePasswordIcon',
        capsWarnId: 'loginCapsLockWarn',
        onEnter: onSubmit
      });
    }
  }

  var api = {
    init: init,
    syncThemeButton: syncThemeButton,
    handleThemeToggle: handleThemeToggle
  };

  root.LoginComponents = root.LoginComponents || {};
  root.LoginComponents.LoginCard = api;
  if (typeof module !== 'undefined' && module.exports) {
    module.exports = api;
  }
})(typeof window !== 'undefined' ? window : globalThis);
