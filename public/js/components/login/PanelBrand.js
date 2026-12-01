/**
 * Login PanelBrand Component
 * Controls the left brand showcase panel and adaptive motivational quote rotation.
 */
(function (root) {
  'use strict';

  var DEFAULT_QUOTES = [
    'Perubahan adalah satu-satunya hal yang pasti. Yang membedakan adalah seberapa cepat kita beradaptasi.',
    'Bukan yang terkuat yang bertahan, melainkan yang paling adaptif terhadap perubahan.',
    'Data yang akurat hari ini adalah keputusan yang tepat untuk esok hari.',
    'Setiap tiket yang kita pantau adalah satu langkah menuju layanan yang lebih baik.',
    'Konsistensi kecil setiap hari menghasilkan perubahan besar dalam jangka panjang.',
    'Ketelitian hari ini mencegah kesalahan berulang di kemudian hari.',
    'Progres terbaik lahir dari kebiasaan memeriksa, bukan sekadar berharap.'
  ];

  var FEATURE_PILLARS = [
    { id: 'identify', title: 'Identify', desc: 'Deteksi kesalahan', icon: 'fa-solid fa-magnifying-glass' },
    { id: 'correct', title: 'Correct', desc: 'Perbaiki tiket', icon: 'fa-regular fa-circle-check' },
    { id: 'prevent', title: 'Prevent', desc: 'Cegah berulang', icon: 'fa-solid fa-shield-halved' }
  ];

  var quoteTimer = null;
  var quoteIndex = 0;

  function initQuotes(quoteElId, quotesList) {
    var quotes = (Array.isArray(quotesList) && quotesList.length > 0) ? quotesList : DEFAULT_QUOTES;
    var el = typeof document !== 'undefined' ? document.getElementById(quoteElId || 'loginQuote') : null;
    if (!el) return null;

    quoteIndex = 0;
    el.textContent = '\u201C' + quotes[0].replace(/^["\u201C]|["\u201D]$/g, '') + '\u201D';

    if (quoteTimer) {
      clearInterval(quoteTimer);
      quoteTimer = null;
    }

    var reducedMotion = (typeof window !== 'undefined' && window.matchMedia &&
      window.matchMedia('(prefers-reduced-motion: reduce)').matches);
    if (reducedMotion || quotes.length < 2) return el;

    quoteTimer = setInterval(function () {
      var target = document.getElementById(quoteElId || 'loginQuote');
      if (!target) return;
      target.classList.add('fading');
      setTimeout(function () {
        quoteIndex = (quoteIndex + 1) % quotes.length;
        target.textContent = '\u201C' + quotes[quoteIndex].replace(/^["\u201C]|["\u201D]$/g, '') + '\u201D';
        target.classList.remove('fading');
      }, 420);
    }, 8000);

    return el;
  }

  function stopQuotes() {
    if (quoteTimer) {
      clearInterval(quoteTimer);
      quoteTimer = null;
    }
  }

  var api = {
    DEFAULT_QUOTES: DEFAULT_QUOTES,
    FEATURE_PILLARS: FEATURE_PILLARS,
    initQuotes: initQuotes,
    stopQuotes: stopQuotes
  };

  root.LoginComponents = root.LoginComponents || {};
  root.LoginComponents.PanelBrand = api;
  if (typeof module !== 'undefined' && module.exports) {
    module.exports = api;
  }
})(typeof window !== 'undefined' ? window : globalThis);
