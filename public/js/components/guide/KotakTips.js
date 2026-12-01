/**
 * Komponen KotakTips (kotak tips ringkas beraksen kiri maroon)
 */
(function (global) {
    'use strict';

    function render(text, searchQuery) {
        if (!text) return '';
        const Chip = global.GuideComponents.ChipTombol;
        return `
            <div class="guide-tips-box" role="note">
                <span class="guide-tips-icon" aria-hidden="true"><i class="fa-solid fa-lightbulb"></i></span>
                <div><strong>Tips:</strong> ${Chip.formatRichText(text, searchQuery)}</div>
            </div>
        `;
    }

    global.GuideComponents = global.GuideComponents || {};
    global.GuideComponents.KotakTips = { render };
})(typeof window !== 'undefined' ? window : globalThis);
