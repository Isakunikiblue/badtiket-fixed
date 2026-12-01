/**
 * Komponen ChipTombol (merender chip nama tombol/menu/filter + penekanan istilah & sorot pencarian)
 */
(function (global) {
    'use strict';

    function formatRichText(rawText, searchQuery) {
        const GD = global.GuideData;
        if (!rawText) return '';
        let html = GD.escHtml(rawText);

        // Parse {{label chip}}, **bold**, and `code` inline tokens cleanly
        html = html.replace(/\{\{([^}]+)\}\}/g, (_, inner) => {
            return `<span class="guide-ui-chip">${GD.highlightText(inner, searchQuery)}</span>`;
        });
        html = html.replace(/\*\*([^*]+)\*\*/g, (_, inner) => {
            return `<strong>${GD.highlightText(inner, searchQuery)}</strong>`;
        });
        html = html.replace(/`([^`]+)`/g, (_, inner) => {
            return `<span class="guide-ui-chip">${GD.highlightText(inner, searchQuery)}</span>`;
        });

        // Highlight outside HTML tags
        const q = String(searchQuery || '').trim();
        if (q) {
            const parts = html.split(/(<[^>]+>)/g);
            let insideMark = 0;
            html = parts.map(part => {
                if (part.startsWith('<')) {
                    if (/^<mark\b/i.test(part)) insideMark++;
                    else if (/^<\/mark>/i.test(part)) insideMark = Math.max(0, insideMark - 1);
                    return part;
                }
                return insideMark > 0 ? part : GD.highlightText(part, q);
            }).join('');
        }
        return html;
    }

    global.GuideComponents = global.GuideComponents || {};
    global.GuideComponents.ChipTombol = { formatRichText };
})(typeof window !== 'undefined' ? window : globalThis);
