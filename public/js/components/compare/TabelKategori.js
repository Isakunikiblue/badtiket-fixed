/**
 * Komponen TabelKategori (Bad Tiket per kategori: bar perbandingan mini skala sama, badge status & 3 kartu insight)
 */
(function (global) {
    'use strict';

    function buildSubLine(valAll, valSgh, valNet, statusSgh, CU) {
        if (statusSgh === 'net') {
            return valSgh > 0
                ? `Awal ${CU.fmtIdInt(valAll)} · <span class="cmp-sub-ok">Sanggahan -${CU.fmtIdInt(valSgh)}</span>`
                : `Awal ${CU.fmtIdInt(valAll)}`;
        }
        if (statusSgh === 'only_sanggahan') {
            return `Dari ${CU.fmtIdInt(valAll)} temuan awal`;
        }
        return valSgh > 0
            ? `Bersih ${CU.fmtIdInt(valNet)} · <span class="cmp-sub-ok">Sanggahan -${CU.fmtIdInt(valSgh)}</span>`
            : `Bersih ${CU.fmtIdInt(valNet)}`;
    }

    function buildCategoryInsightCards(catResults, statusSgh, CU) {
        const cards = [];
        const isNeutralBasis = statusSgh === 'only_sanggahan';
        const turunSorted = [...catResults]
            .filter(c => c.status === 'turun')
            .sort((x, y) => (y.a - y.b) - (x.a - x.b) || Math.abs(y.pct) - Math.abs(x.pct));
        const naikSorted = [...catResults]
            .filter(c => c.status === 'naik')
            .sort((x, y) => (y.b - y.a) - (x.b - x.a) || y.pct - x.pct);

        if (turunSorted.length > 0) {
            const c = turunSorted[0];
            const diffAbs = CU.fmtIdInt(c.a - c.b);
            cards.push(`<div class="cmp-cat-insight-card ${isNeutralBasis ? 'is-flat' : 'is-down'}"><strong>Perbaikan ${CU.escHtml(c.label)}:</strong> berkurang ${diffAbs} tiket (-${Math.abs(c.pct)}%) dari ${CU.fmtIdInt(c.a)} menjadi ${CU.fmtIdInt(c.b)} tiket.</div>`);
        }
        if (turunSorted.length > 1) {
            const c = turunSorted[1];
            const diffAbs = CU.fmtIdInt(c.a - c.b);
            cards.push(`<div class="cmp-cat-insight-card ${isNeutralBasis ? 'is-flat' : 'is-down'}"><strong>Penurunan ${CU.escHtml(c.label)}:</strong> ditekan ${diffAbs} tiket (-${Math.abs(c.pct)}%) dari ${CU.fmtIdInt(c.a)} menjadi ${CU.fmtIdInt(c.b)} tiket.</div>`);
        }
        if (naikSorted.length > 0 && cards.length < 3) {
            const c = naikSorted[0];
            const diffAbs = CU.fmtIdInt(c.b - c.a);
            cards.push(`<div class="cmp-cat-insight-card ${isNeutralBasis ? 'is-flat' : 'is-up'}"><strong>Kenaikan ${CU.escHtml(c.label)}:</strong> bertambah ${diffAbs} tiket (+${c.pct}%) dari ${CU.fmtIdInt(c.a)} menjadi ${CU.fmtIdInt(c.b)} tiket.</div>`);
        }
        if (cards.length < 3 && turunSorted.length > 2) {
            const c = turunSorted[2];
            const diffAbs = CU.fmtIdInt(c.a - c.b);
            cards.push(`<div class="cmp-cat-insight-card ${isNeutralBasis ? 'is-flat' : 'is-down'}"><strong>Penurunan ${CU.escHtml(c.label)}:</strong> berkurang ${diffAbs} tiket (-${Math.abs(c.pct)}%) dari ${CU.fmtIdInt(c.a)} menjadi ${CU.fmtIdInt(c.b)} tiket.</div>`);
        }
        if (cards.length === 0) {
            cards.push('<div class="cmp-cat-insight-card is-flat">Tidak ada perubahan signifikan pada kategori untuk rentang tanggal yang dibandingkan.</div>');
        }
        return cards.slice(0, 3).join('');
    }

    function render(params) {
        const CU = global.CompareUtils;
        const { catResults, statusSgh, bulanA, bulanB, dayStart, dayEnd } = params;
        const rangeLabel = `TGL ${dayStart}-${dayEnd}`;

        const thA = document.getElementById('cmpCatThA');
        const thB = document.getElementById('cmpCatThB');
        if (thA) thA.textContent = `${bulanA} (${rangeLabel})`;
        if (thB) thB.textContent = `${bulanB} (${rangeLabel})`;

        const tbody = document.getElementById('compareCategoryTable');
        if (!tbody) return;

        const maxAcrossAllRows = Math.max(1, ...(catResults || []).flatMap(c => [c.a || 0, c.b || 0]));
        const isNeutralBasis = statusSgh === 'only_sanggahan';

        tbody.innerHTML = (catResults || []).map((c, idx) => {
            const accent = typeof global.getCategoryAccentMeta === 'function'
                ? global.getCategoryAccentMeta(c.label, idx)
                : { color: '#8B1A3A', tint: 'rgba(139,26,58,0.09)' };

            const widthA = c.a > 0 ? Math.max((c.a / maxAcrossAllRows) * 100, 1.5) : 0;
            const widthB = c.b > 0 ? Math.max((c.b / maxAcrossAllRows) * 100, 1.5) : 0;
            const subA = buildSubLine(c.a_all, c.a_sgh, c.a_net, statusSgh, CU);
            const subB = buildSubLine(c.b_all, c.b_sgh, c.b_net, statusSgh, CU);
            const changeHtml = CU.buildTrendBadgeHtml(c.a, c.b, {
                neutralMode: isNeutralBasis,
                withArrowInNeutral: true,
                unitSuffix: 'tiket'
            });

            return `
                <tr>
                    <td>
                        <span class="cmp-cat-name-cell" style="--cat-accent:${accent.color};">
                            <span class="cmp-cat-dot" aria-hidden="true"></span>
                            <span>${CU.escHtml(c.label)}</span>
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="cmp-cat-main is-month-a tabular">${CU.fmtIdInt(c.a)}</div>
                        <div class="cmp-cat-sub">${subA}</div>
                    </td>
                    <td class="text-center">
                        <div class="cmp-cat-main is-month-b tabular">${CU.fmtIdInt(c.b)}</div>
                        <div class="cmp-cat-sub">${subB}</div>
                    </td>
                    <td>
                        <div class="cmp-cat-bars-col" aria-label="Perbandingan batang ${CU.escHtml(c.label)}: ${CU.escHtml(bulanA)} ${CU.fmtIdInt(c.a)} berbanding ${CU.escHtml(bulanB)} ${CU.fmtIdInt(c.b)}">
                            <div class="cmp-mini-track" title="${CU.escHtml(bulanA)}: ${CU.fmtIdInt(c.a)}">
                                <div class="cmp-mini-fill-a" style="width:${widthA.toFixed(1)}%;"></div>
                            </div>
                            <div class="cmp-mini-track" title="${CU.escHtml(bulanB)}: ${CU.fmtIdInt(c.b)}">
                                <div class="cmp-mini-fill-b" style="width:${widthB.toFixed(1)}%; background:${accent.color};"></div>
                            </div>
                        </div>
                    </td>
                    <td class="text-center">${changeHtml}</td>
                </tr>
            `;
        }).join('');

        const insightBox = document.getElementById('compareCategoryInsight');
        if (insightBox) {
            insightBox.innerHTML = buildCategoryInsightCards(catResults || [], statusSgh, CU);
        }
    }

    global.CompareComponents = global.CompareComponents || {};
    global.CompareComponents.TabelKategori = { render, buildCategoryInsightCards };
})(typeof window !== 'undefined' ? window : globalThis);
