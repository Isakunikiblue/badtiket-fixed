/**
 * Komponen EmptyState (kondisi awal sebelum Bandingkan periode ditekan)
 */
(function (global) {
    'use strict';

    function render(isVisible) {
        const box = document.getElementById('compareEmptyState');
        if (!box) return;
        box.style.display = isVisible ? 'block' : 'none';
    }

    global.CompareComponents = global.CompareComponents || {};
    global.CompareComponents.EmptyState = { render };
})(typeof window !== 'undefined' ? window : globalThis);
