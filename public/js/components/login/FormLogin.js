/**
 * Login FormLogin Component
 * Coordinates validation, generic auth errors, loading state, and rate limiting.
 */
(function (root) {
  'use strict';

  var MAX_FAILED_ATTEMPTS = 5;
  var DEFAULT_LOCK_MS = 60 * 1000;
  var DEFAULT_BTN_HTML = '<span>Login</span> <span aria-hidden="true" style="font-size:1.05rem; line-height:1;">&rarr;</span>';

  var failedAttempts = 0;
  var lockedUntilMs = 0;
  var countdownTimer = null;

  function getEl(id) {
    return (typeof document !== 'undefined' && id) ? document.getElementById(id) : null;
  }

  function getDeps() {
    var comps = root.LoginComponents || {};
    return {
      StatusBanner: comps.StatusBanner,
      InputField: comps.InputField,
      PasswordField: comps.PasswordField
    };
  }

  function validateInputs(username, password) {
    var u = String(username || '').trim();
    var p = String(password || '').trim();
    var errors = {};
    if (!u) errors.username = 'Username wajib diisi.';
    if (!p) errors.password = 'Password wajib diisi.';
    return {
      valid: !errors.username && !errors.password,
      username: u,
      password: p,
      errors: errors
    };
  }

  function formatLockoutMessage(remainingMs) {
    var mins = Math.max(1, Math.ceil(Math.max(0, remainingMs) / 60000));
    return 'Terlalu banyak percobaan. Coba lagi dalam ' + mins + ' menit.';
  }

  function extractRetryMs(result) {
    if (!result) return 0;
    if (result.retryAfterMinutes) return Number(result.retryAfterMinutes) * 60000;
    if (result.retryAfterSeconds) return Number(result.retryAfterSeconds) * 1000;
    if (typeof result.error === 'string') {
      var mSec = result.error.match(/tunggu\s+(\d+)\s*detik/i);
      if (mSec) return Math.max(1000, parseInt(mSec[1], 10) * 1000);
      var mMin = result.error.match(/(\d+)\s*menit/i);
      if (mMin) return Math.max(60000, parseInt(mMin[1], 10) * 60000);
    }
    return 0;
  }

  function resolveFailureMessage(result) {
    if (result && result.pending) {
      return 'Akun Anda masih menunggu persetujuan Superadmin.';
    }
    if (result && (result.rateLimited || result.rate_limited || result.retryAfterSeconds || result.retryAfterMinutes)) {
      var ms = extractRetryMs(result) || 60000;
      return formatLockoutMessage(ms);
    }
    if (result && typeof result.error === 'string' && /terlalu banyak/i.test(result.error)) {
      return result.error;
    }
    return 'Username atau password salah';
  }

  function isLocked(nowMs) {
    var now = typeof nowMs === 'number' ? nowMs : Date.now();
    return lockedUntilMs > now;
  }

  function getRemainingLockMs(nowMs) {
    var now = typeof nowMs === 'number' ? nowMs : Date.now();
    return Math.max(0, lockedUntilMs - now);
  }

  function setButtonLoading(loading) {
    var btn = getEl('btnLogin');
    if (!btn) return;
    if (loading) {
      btn.disabled = true;
      btn.setAttribute('aria-busy', 'true');
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i><span>Memproses...</span>';
    } else {
      btn.removeAttribute('aria-busy');
      if (!isLocked()) {
        btn.disabled = false;
      }
      btn.innerHTML = DEFAULT_BTN_HTML;
    }
  }

  function clearCountdown() {
    if (countdownTimer) {
      clearInterval(countdownTimer);
      countdownTimer = null;
    }
  }

  function startLockout(durationMs) {
    var deps = getDeps();
    lockedUntilMs = Date.now() + Math.max(1000, durationMs || DEFAULT_LOCK_MS);
    var btn = getEl('btnLogin');
    if (btn) {
      btn.disabled = true;
      btn.innerHTML = DEFAULT_BTN_HTML;
    }
    if (deps.StatusBanner) {
      deps.StatusBanner.showError(formatLockoutMessage(getRemainingLockMs()));
    }

    clearCountdown();
    countdownTimer = setInterval(function () {
      var rem = getRemainingLockMs();
      if (rem <= 0) {
        clearCountdown();
        lockedUntilMs = 0;
        failedAttempts = 0;
        var b = getEl('btnLogin');
        if (b) b.disabled = false;
        if (deps.StatusBanner) deps.StatusBanner.clear();
      } else if (deps.StatusBanner) {
        deps.StatusBanner.showError(formatLockoutMessage(rem));
      }
    }, 1000);
  }

  function resetRateLimitState() {
    clearCountdown();
    failedAttempts = 0;
    lockedUntilMs = 0;
  }

  function resetFormState(options) {
    var opts = options || {};
    var deps = getDeps();
    var userEl = getEl('loginUser');
    var passEl = getEl('loginPass');
    if (userEl) userEl.value = '';
    if (passEl) {
      passEl.value = '';
      passEl.type = 'password';
    }
    var toggleBtn = getEl('togglePasswordBtn');
    var toggleIcon = getEl('togglePasswordIcon');
    if (toggleBtn) {
      toggleBtn.setAttribute('aria-pressed', 'false');
      toggleBtn.setAttribute('aria-label', 'Tampilkan password');
    }
    if (toggleIcon) {
      toggleIcon.classList.add('fa-eye');
      toggleIcon.classList.remove('fa-eye-slash');
    }
    var capsWarn = getEl('loginCapsLockWarn');
    if (capsWarn) capsWarn.classList.add('d-none');

    if (deps.InputField) {
      deps.InputField.clearInvalid('loginUser', 'loginUserWrap', 'loginUserError');
      deps.InputField.clearInvalid('loginPass', 'loginPassWrap', 'loginPassError');
    }

    if (opts.clearBanner !== false && !isLocked() && deps.StatusBanner) {
      deps.StatusBanner.clear();
    }

    setButtonLoading(false);
  }

  function submit(callbacks) {
    var cb = callbacks || {};
    var deps = getDeps();

    if (isLocked()) {
      if (deps.StatusBanner) {
        deps.StatusBanner.showError(formatLockoutMessage(getRemainingLockMs()));
      }
      setButtonLoading(false);
      return false;
    }

    var userEl = getEl('loginUser');
    var passEl = getEl('loginPass');
    var check = validateInputs(userEl ? userEl.value : '', passEl ? passEl.value : '');

    if (deps.InputField) {
      if (check.errors.username) {
        deps.InputField.setInvalid('loginUser', 'loginUserWrap', 'loginUserError', check.errors.username);
      } else {
        deps.InputField.clearInvalid('loginUser', 'loginUserWrap', 'loginUserError');
      }
      if (check.errors.password) {
        deps.InputField.setInvalid('loginPass', 'loginPassWrap', 'loginPassError', check.errors.password);
      } else {
        deps.InputField.clearInvalid('loginPass', 'loginPassWrap', 'loginPassError');
      }
    }

    if (!check.valid) {
      if (deps.StatusBanner) {
        deps.StatusBanner.showError('Lengkapi username dan password untuk masuk.');
      }
      if (check.errors.username && userEl && typeof userEl.focus === 'function') userEl.focus();
      else if (check.errors.password && passEl && typeof passEl.focus === 'function') passEl.focus();
      return false;
    }

    if (deps.StatusBanner) deps.StatusBanner.clear();
    setButtonLoading(true);

    var rpc = (typeof google !== 'undefined' && google.script && google.script.run) ? google.script.run : null;
    if (!rpc) {
      setButtonLoading(false);
      if (deps.StatusBanner) {
        deps.StatusBanner.showError('Koneksi ke server belum siap. Silakan muat ulang halaman.');
      }
      return false;
    }

    rpc
      .withSuccessHandler(function (result) {
        if (result && result.success) {
          resetRateLimitState();
          if (typeof cb.onSuccess === 'function') {
            cb.onSuccess(result, check.username);
          }
          return;
        }

        if (result && (result.rateLimited || result.rate_limited || result.retryAfterSeconds || result.retryAfterMinutes)) {
          var srvMs = extractRetryMs(result) || 60000;
          setButtonLoading(false);
          startLockout(srvMs);
          return;
        }

        if (!result || !result.pending) {
          failedAttempts += 1;
        }

        if (deps.InputField && (!result || !result.pending)) {
          deps.InputField.setInvalid('loginUser', 'loginUserWrap', 'loginUserError', '');
          deps.InputField.setInvalid('loginPass', 'loginPassWrap', 'loginPassError', '');
        }

        setButtonLoading(false);

        if (failedAttempts >= MAX_FAILED_ATTEMPTS) {
          startLockout(DEFAULT_LOCK_MS);
          return;
        }

        if (deps.StatusBanner) {
          deps.StatusBanner.showError(resolveFailureMessage(result));
        }
      })
      .withFailureHandler(function () {
        failedAttempts += 1;
        setButtonLoading(false);
        if (failedAttempts >= MAX_FAILED_ATTEMPTS) {
          startLockout(DEFAULT_LOCK_MS);
          return;
        }
        if (deps.StatusBanner) {
          deps.StatusBanner.showError('Username atau password salah');
        }
      })
      .validateLogin(check.username, check.password);

    return true;
  }

  var api = {
    MAX_FAILED_ATTEMPTS: MAX_FAILED_ATTEMPTS,
    DEFAULT_LOCK_MS: DEFAULT_LOCK_MS,
    validateInputs: validateInputs,
    formatLockoutMessage: formatLockoutMessage,
    resolveFailureMessage: resolveFailureMessage,
    isLocked: isLocked,
    getRemainingLockMs: getRemainingLockMs,
    getFailedAttempts: function () { return failedAttempts; },
    startLockout: startLockout,
    resetRateLimitState: resetRateLimitState,
    resetFormState: resetFormState,
    submit: submit
  };

  root.LoginComponents = root.LoginComponents || {};
  root.LoginComponents.FormLogin = api;
  if (typeof module !== 'undefined' && module.exports) {
    module.exports = api;
  }
})(typeof window !== 'undefined' ? window : globalThis);
