/**
 * Komponen DaftarTopik (daftar topik sticky di kiri 250px, lompat mobile & scroll spy)
 */
(function (global) {
    'use strict';

    let guideSpyObserver = null;

    function render(topics, activeTopicId) {
        const GD = global.GuideData;
        const tocEl = document.getElementById('guideTocNav');
        const mobileSel = document.getElementById('guideMobileJump');
        const mobileChips = document.getElementById('guideMobileChips');

        if (!Array.isArray(topics)) return;
        const firstId = activeTopicId || (topics[0] ? topics[0].id : '');

        if (tocEl) {
            tocEl.innerHTML = `
                <div class="guide-toc-label">DAFTAR TOPIK</div>
                ${topics.map(t => `
                    <button type="button"
                        class="guide-toc-link${t.id === firstId ? ' is-active' : ''}"
                        data-guide-target="${GD.escHtml(t.id)}"
                        onclick="scrollToGuideSection('${GD.escHtml(t.id)}', this)">
                        <span class="guide-toc-num" aria-hidden="true">${t.number}</span>
                        <span>${GD.escHtml(t.title)}</span>
                    </button>
                `).join('')}
            `;
        }

        if (mobileSel) {
            mobileSel.innerHTML = '<option value="">Lompat ke topik...</option>' + topics.map(t =>
                `<option value="${GD.escHtml(t.id)}"${t.id === firstId ? ' selected' : ''}>${t.number}. ${GD.escHtml(t.title)}</option>`
            ).join('');
        }

        if (mobileChips) {
            mobileChips.innerHTML = topics.map(t => `
                <button type="button"
                    class="guide-mobile-chip${t.id === firstId ? ' is-active' : ''}"
                    data-guide-target="${GD.escHtml(t.id)}"
                    onclick="scrollToGuideSection('${GD.escHtml(t.id)}', this)">
                    ${t.number}. ${GD.escHtml(t.title)}
                </button>
            `).join('');
        }
    }

    function setActive(sectionId) {
        if (!sectionId) return;
        document.querySelectorAll('#page-user-guide .guide-toc-link').forEach(btn => {
            btn.classList.toggle('is-active', btn.getAttribute('data-guide-target') === sectionId);
        });
        document.querySelectorAll('#page-user-guide .guide-mobile-chip').forEach(btn => {
            btn.classList.toggle('is-active', btn.getAttribute('data-guide-target') === sectionId);
        });
        const mobileSel = document.getElementById('guideMobileJump');
        if (mobileSel && mobileSel.value !== sectionId) {
            mobileSel.value = sectionId;
        }
    }

    function initScrollSpy() {
        if (guideSpyObserver && typeof guideSpyObserver.disconnect === 'function') {
            guideSpyObserver.disconnect();
            guideSpyObserver = null;
        }
        if (typeof global.IntersectionObserver === 'undefined') return;

        const cards = document.querySelectorAll('#guideTopicsContainer .guide-topic-card');
        if (!cards || cards.length === 0) return;

        guideSpyObserver = new global.IntersectionObserver((entries) => {
            const visible = entries
                .filter(e => e.isIntersecting)
                .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);
            if (visible.length > 0 && visible[0].target && visible[0].target.id) {
                setActive(visible[0].target.id);
            }
        }, {
            rootMargin: '-90px 0px -60% 0px',
            threshold: 0.05
        });

        cards.forEach(c => guideSpyObserver.observe(c));
    }

    global.GuideComponents = global.GuideComponents || {};
    global.GuideComponents.DaftarTopik = { render, setActive, initScrollSpy };
})(typeof window !== 'undefined' ? window : globalThis);
