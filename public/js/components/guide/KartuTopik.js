/**
 * Komponen KartuTopik (render seluruh 8 topik kartu 16px, tabel Status sanggahan, kategori & rumus id-ID)
 */
(function (global) {
    'use strict';

    function renderWorkflowBody(topic, query) {
        const GD = global.GuideData;
        const Chip = global.GuideComponents.ChipTombol;
        const Tips = global.GuideComponents.KotakTips;

        const cardsHtml = `
            <div class="guide-workflow">
                ${topic.steps.map(st => `
                    <div class="guide-step-card">
                        <div class="guide-step-card-top">
                            <span class="guide-step-badge-num" aria-hidden="true">${st.step}</span>
                            <span class="guide-step-kicker">LANGKAH ${st.step}</span>
                        </div>
                        <h3 class="guide-step-title">${GD.highlightText(GD.escHtml(st.title), query)}</h3>
                        <p class="guide-step-desc">${Chip.formatRichText(st.desc, query)}</p>
                        <button type="button" class="guide-step-open" onclick="showPage('${GD.escHtml(st.pageKey)}')">Buka halaman &rarr;</button>
                    </div>
                `).join('')}
            </div>
        `;
        return cardsHtml + Tips.render(topic.tip, query);
    }

    function renderColorsBody(topic, query) {
        const GD = global.GuideData;
        const Chip = global.GuideComponents.ChipTombol;
        const Tips = global.GuideComponents.KotakTips;
        const fmt = (n) => (Number(n) || 0).toLocaleString('id-ID');

        const legendsHtml = `
            <div class="guide-color-grid">
                ${topic.legends.map(lg => `
                    <div class="guide-color-box ${lg.variant}">
                        <h3 class="guide-color-title"><span class="guide-swatch ${lg.swatchClass}" aria-hidden="true"></span> ${GD.highlightText(GD.escHtml(lg.title), query)}</h3>
                        <p class="guide-prose">${Chip.formatRichText(lg.desc, query)}</p>
                    </div>
                `).join('')}
            </div>
        `;

        const catChipsHtml = (topic.categories || []).map((catName, idx) => {
            const accent = typeof global.getCategoryAccentMeta === 'function'
                ? global.getCategoryAccentMeta(catName, idx)
                : { color: '#E11D48', textColor: '#E11D48', tint: 'rgba(225,29,72,0.10)' };
            return `
                <span class="agent-cat-pill" style="--cat-accent:${accent.color}; --cat-tint:${accent.tint}; color:${accent.textColor || accent.color};">
                    <span class="agent-cat-dot" aria-hidden="true"></span>
                    <span>${GD.highlightText(GD.escHtml(catName), query)}</span>
                </span>
            `;
        }).join('');

        const badgesAndCatsHtml = `
            <div class="guide-grid-2">
                <div class="guide-subcard">
                    <h3 class="guide-subcard-title">Badge perubahan</h3>
                    <div class="guide-badge-list">
                        ${topic.statusBadges.map(b => `<span class="cmp-trend-tag ${b.cls}">${GD.highlightText(GD.escHtml(b.text), query)}</span>`).join('')}
                    </div>
                    <p class="guide-prose">Ikon arah dan warna selalu berpasangan: hijau <strong>Turun</strong> berarti perbaikan, merah <strong>Naik</strong> perlu pembinaan.</p>
                </div>
                <div class="guide-subcard">
                    <h3 class="guide-subcard-title">Warna kategori</h3>
                    <div class="guide-badge-list">${catChipsHtml}</div>
                    <p class="guide-prose">Enam warna kategori di seluruh halaman memakai token warna yang sama dengan Dashboard.</p>
                </div>
            </div>
        `;

        const f = topic.formula;
        const formulaHtml = `
            <div class="guide-formula-box">
                <h3 class="guide-subcard-title">Contoh membaca rumus</h3>
                <div class="guide-formula-row">
                    <div class="guide-formula-pill">
                        <span class="guide-formula-num">${fmt(f.awal)}</span>
                        <span class="guide-formula-caption">total temuan awal</span>
                    </div>
                    <span class="guide-formula-op" aria-hidden="true">&minus;</span>
                    <div class="guide-formula-pill is-teal">
                        <span class="guide-formula-num">${fmt(f.sanggahan)}</span>
                        <span class="guide-formula-caption">sanggahan diterima</span>
                    </div>
                    <span class="guide-formula-op" aria-hidden="true">=</span>
                    <div class="guide-formula-pill is-result">
                        <span class="guide-formula-num">${fmt(f.bersih)}</span>
                        <span class="guide-formula-caption">bad tiket bersih</span>
                    </div>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-2" style="border-top:1px solid var(--line);">
                    <span class="guide-prose">Contoh perubahan kategori: <strong>${fmt(f.beforeCat)}</strong> &rarr; <strong>${fmt(f.afterCat)}</strong></span>
                    <span class="cmp-trend-tag is-down">${GD.highlightText(GD.escHtml(f.catBadge), query)}</span>
                </div>
            </div>
        `;

        const tableHtml = `
            <div class="mata-table-wrap mt-3">
                <table class="mata-table">
                    <thead>
                        <tr>
                            <th width="30%">Pilihan filter Status sanggahan</th>
                            <th width="22%">Default di halaman</th>
                            <th>Artinya</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${topic.statusRows.map(r => `
                            <tr>
                                <td style="font-weight:700;">${GD.highlightText(GD.escHtml(r.option), query)}</td>
                                <td><span class="cmp-trend-tag ${r.badgeCls}">${GD.highlightText(GD.escHtml(r.defaultBadge), query)}</span></td>
                                <td>${Chip.formatRichText(r.meaning, query)}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        `;

        return legendsHtml + badgesAndCatsHtml + formulaHtml + tableHtml + Tips.render(topic.tip, query);
    }

    function renderProductsBody(topic, query) {
        const GD = global.GuideData;
        const Chip = global.GuideComponents.ChipTombol;
        return `
            <div class="guide-grid-2" style="margin-top:0;">
                ${topic.products.map(p => `
                    <div class="guide-product-card ${p.variant}">
                        <h3 class="guide-subcard-title">${GD.highlightText(GD.escHtml(p.title), query)}</h3>
                        <p class="guide-prose">${Chip.formatRichText(p.desc, query)}</p>
                    </div>
                `).join('')}
            </div>
        `;
    }

    function renderSecurityFaqBody(topic, query) {
        const GD = global.GuideData;
        const Chip = global.GuideComponents.ChipTombol;
        const Acc = global.GuideComponents.Accordion;

        const cardsHtml = `
            <div class="guide-grid-2" style="margin-top:0;">
                ${topic.securityCards.map(sc => `
                    <div class="guide-subcard">
                        <h3 class="guide-subcard-title">${GD.highlightText(GD.escHtml(sc.title), query)}</h3>
                        <p class="guide-prose">${Chip.formatRichText(sc.desc, query)}</p>
                    </div>
                `).join('')}
            </div>
        `;
        return cardsHtml + Acc.render(topic.faqs, query);
    }

    function renderAll(topics, totalTopicCount, query) {
        const GD = global.GuideData;
        const Rows = global.GuideComponents.BarisLangkah;
        const container = document.getElementById('guideTopicsContainer');
        const emptyBox = document.getElementById('guideNoSearchResults');
        const backTopWrap = document.getElementById('guideBackTopWrap');
        if (!container) return;

        if (!Array.isArray(topics) || topics.length === 0) {
            container.innerHTML = '';
            if (emptyBox) emptyBox.style.display = 'block';
            if (backTopWrap) backTopWrap.style.display = 'none';
            return;
        }

        if (emptyBox) emptyBox.style.display = 'none';
        if (backTopWrap) backTopWrap.style.display = 'flex';

        container.innerHTML = topics.map(topic => {
            let bodyHtml = '';
            if (topic.kind === 'workflow') bodyHtml = renderWorkflowBody(topic, query);
            else if (topic.kind === 'colors') bodyHtml = renderColorsBody(topic, query);
            else if (topic.kind === 'products') bodyHtml = renderProductsBody(topic, query);
            else if (topic.kind === 'rows') bodyHtml = Rows.render(topic.rows, query);
            else if (topic.kind === 'security_faq') bodyHtml = renderSecurityFaqBody(topic, query);

            return `
                <section class="mata-stage guide-topic-card" id="${GD.escHtml(topic.id)}" aria-labelledby="${GD.escHtml(topic.id)}_title">
                    <div class="guide-topic-head">
                        <span class="guide-topic-circle" aria-hidden="true">${topic.number}</span>
                        <div>
                            <p class="guide-topic-kicker">TOPIK ${topic.number} DARI ${totalTopicCount}</p>
                            <h2 class="guide-topic-title" id="${GD.escHtml(topic.id)}_title">${GD.highlightText(GD.escHtml(topic.title), query)}</h2>
                            <p class="guide-topic-sub">${GD.highlightText(GD.escHtml(topic.subtitle), query)}</p>
                        </div>
                    </div>
                    ${bodyHtml}
                </section>
            `;
        }).join('');
    }

    global.GuideComponents = global.GuideComponents || {};
    global.GuideComponents.KartuTopik = { renderAll };
})(typeof window !== 'undefined' ? window : globalThis);
