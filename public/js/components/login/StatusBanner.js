/**
 * Login StatusBanner Component
 * Renders accessible error (#FDECEF/#BE123C) and info (#FBF1F4/#5C0F28) alerts.
 */
(function (root) {
  'use strict';

  function escHtml(text) {
    return String(text || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function render(bannerId, type, message) {
    var el = typeof document !== 'undefined' ? document.getElementById(bannerId || 'loginAlert') : null;
    if (!el) return null;
    var isInfo = (type === 'info');
    el.className = 'login-status-banner ' + (isInfo ? 'is-info' : 'is-error');
    el.setAttribute('role', 'alert');
    el.setAttribute('aria-live', isInfo ? 'polite' : 'assertive');
    var iconCls = isInfo ? 'fa-solid fa-circle-info' : 'fa-solid fa-circle-exclamation';
    el.innerHTML = '<i class="' + iconCls + '" aria-hidden="true" style="margin-top:2px;flex-shrink:0;"></i>' +
      '<span>' + escHtml(message) + '</span>';
    return el;
  }

  function showError(message, bannerId) {
    return render(bannerId || 'loginAlert', 'error', message);
  }

  function showInfo(message, bannerId) {
    return render(bannerId || 'loginAlert', 'info', message);
  }

  function clear(bannerId) {
    var el = typeof document !== 'undefined' ? document.getElementById(bannerId || 'loginAlert') : null;
    if (!el) return null;
    el.className = 'login-status-banner d-none';
    el.textContent = '';
    return el;
  }

  var api = {
    showError: showError,
    showInfo: showInfo,
    clear: clear
  };

  root.LoginComponents = root.LoginComponents || {};
  root.LoginComponents.StatusBanner = api;
  if (typeof module !== 'undefined' && module.exports) {
    module.exports = api;
  }
})(typeof window !== 'undefined' ? window : globalThis);
