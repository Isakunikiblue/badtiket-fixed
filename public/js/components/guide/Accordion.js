/**
 * Komponen Accordion (FAQ yang dapat dibuka/tutup via klik atau keyboard, terbuka saat cetak & saat kata cocok dicari)
 */
(function (global) {
    'use strict';

    function render(faqs, searchQuery) {
        const GD = global.GuideData;
        const Chip = global.GuideComponents.ChipTombol;
        const hasSearch = Boolean(String(searchQuery || '').trim());
        const qLower = String(searchQuery || '').trim().toLowerCase();

        if (!Array.isArray(faqs) || faqs.length === 0) return '';

        return `
            <div class="guide-faq-list">
                ${faqs.map((faq, idx) => {
                    const panelId = `guideFaqPanel_${idx}`;
                    const triggerId = `guideFaqBtn_${idx}`;
                    const matchedFaq = hasSearch && GD.stripFormattingTokens(faq.q + ' ' + faq.a).toLowerCase().includes(qLower);
                    const isOpen = matchedFaq;
                    return `
                        <div class="guide-acc-item">
                            <button type="button"
                                class="guide-acc-trigger"
                                id="${triggerId}"
                                aria-expanded="${isOpen ? 'true' : 'false'}"
                                aria-controls="${panelId}"
                                onclick="toggleGuideFaqItem(this)">
                                <span>${GD.highlightText(GD.escHtml(faq.q), searchQuery)}</span>
                                <i class="fa-solid fa-chevron-down guide-acc-icon" aria-hidden="true"></i>
                            </button>
                            <div id="${panelId}"
                                class="guide-acc-panel"
                                role="region"
                                aria-labelledby="${triggerId}"
                                ${isOpen ? '' : 'hidden'}>
                                ${Chip.formatRichText(faq.a, searchQuery)}
                            </div>
                        </div>
                    `;
                }).join('')}
            </div>
        `;
    }

    function toggle(btnEl) {
        if (!btnEl) return;
        const panelId = btnEl.getAttribute('aria-controls');
        const panel = panelId ? document.getElementById(panelId) : null;
        if (!panel) return;
        const isExpanded = btnEl.getAttribute('aria-expanded') === 'true';
        btnEl.setAttribute('aria-expanded', isExpanded ? 'false' : 'true');
        if (isExpanded) panel.setAttribute('hidden', '');
        else panel.removeAttribute('hidden');
    }

    global.GuideComponents = global.GuideComponents || {};
    global.GuideComponents.Accordion = { render, toggle };
})(typeof window !== 'undefined' ? window : globalThis);
