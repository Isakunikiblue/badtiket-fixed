/**
 * Komponen BarisLangkah (daftar baris bernomor dengan lingkaran gradient maroon)
 */
(function (global) {
    'use strict';

    function render(rows, searchQuery) {
        const GD = global.GuideData;
        const Chip = global.GuideComponents.ChipTombol;
        if (!Array.isArray(rows) || rows.length === 0) return '';

        const listCls = rows.length === 3 ? 'guide-row-list is-cols-3' : 'guide-row-list';
        return `
            <div class="${listCls}">
                ${rows.map((row, idx) => `
                    <div class="guide-step-row">
                        <span class="guide-row-circle" aria-hidden="true">${idx + 1}</span>
                        <div class="guide-step-row-body">
                            <p class="guide-row-title">${GD.highlightText(GD.escHtml(row.title), searchQuery)}</p>
                            <p class="guide-prose">${Chip.formatRichText(row.desc, searchQuery)}</p>
                        </div>
                    </div>
                `).join('')}
            </div>
        `;
    }

    global.GuideComponents = global.GuideComponents || {};
    global.GuideComponents.BarisLangkah = { render };
})(typeof window !== 'undefined' ? window : globalThis);
