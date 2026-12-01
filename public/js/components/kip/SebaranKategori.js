/**
 * Komponen SebaranKategori (warna kategori sama persis dengan Dashboard)
 */
(function (global) {
    'use strict';

    function render(params) {
        const KF = global.KipFormat;
        const {
            categoryTotalMap,
            catBaseStats,
            statusSgh,
            baseCategories,
            activeKatFilter,
            allCatMaxForScale
        } = params;

        const subEl = document.getElementById('kipCategoryDistSub');
        const container = document.getElementById('kipCategoryRankList');

        if (subEl) {
            subEl.textContent = 'Menampilkan kategori ketidaksesuaian beserta jumlah Total Bad Ticket, Bad Ticket Bersih, dan Sanggahan Diterima.';
        }
        if (!container) return;

        const allCatKeys = [...new Set([...(baseCategories || []), ...Object.keys(categoryTotalMap || {})])];
        const catEntries = allCatKeys
            .map(k => [k, (categoryTotalMap && categoryTotalMap[k]) || 0])
            .sort((a, b) => b[1] - a[1]);

        const totalAll = catEntries.reduce((sum, [, v]) => sum + v, 0);

        if (catEntries.length === 0 || totalAll === 0) {
            container.innerHTML = '<span class="text-muted small">Tidak ada data kategori</span>';
            return;
        }

        const scaleMax = Math.max(Number(allCatMaxForScale) || 0, ...catEntries.map(([, v]) => v), 1);
        const fmtCat = typeof global.formatCategoryDisplay === 'function'
            ? global.formatCategoryDisplay
            : (s => String(s || '-'));

        container.innerHTML = catEntries.map(([katName, cnt], idx) => {
            const pctText = KF.fmtIdPct(cnt, totalAll);
            const barWidth = cnt > 0 ? Math.max((cnt / scaleMax) * 100, 1.5) : 0;
            const isZero = cnt === 0;
            const isActive = Boolean(activeKatFilter && activeKatFilter === katName);
            const label = fmtCat(katName);
            const accent = typeof global.getCategoryAccentMeta === 'function'
                ? global.getCategoryAccentMeta(katName, idx)
                : { color: 'var(--maroon)', tint: 'var(--bad-tint)' };
            const subHtml = KF.buildBasisSubline(catBaseStats[katName], statusSgh);

            return `
                <div class="cat-rank-row is-static${isActive ? ' is-active' : ''}${isZero ? ' is-zero' : ''}"
                    style="--cat-accent:${accent.color}; --cat-tint:${accent.tint};">
                    <span class="cat-rank-dot" aria-hidden="true"></span>
                    <span class="cat-rank-label-col">
                        <span class="cat-rank-name" title="${KF.escHtml(label)}">${KF.escHtml(label)}</span>
                        ${subHtml ? `<span class="cmp-cat-sub">${subHtml}</span>` : ''}
                    </span>
                    <span class="cat-rank-bar-wrap" role="progressbar" aria-valuenow="${cnt}" aria-valuemin="0" aria-valuemax="${scaleMax}" aria-label="${KF.escHtml(label)}">
                        <span class="cat-rank-bar-fill" style="width:${barWidth.toFixed(1)}%;"></span>
                    </span>
                    <span class="cat-rank-metrics">
                        <span class="cat-rank-count">${KF.fmtIdInt(cnt)}</span>
                        <span class="cat-rank-pct">${pctText}</span>
                    </span>
                </div>
            `;
        }).join('');
    }

    global.KipComponents = global.KipComponents || {};
    global.KipComponents.SebaranKategori = { render };
})(typeof window !== 'undefined' ? window : globalThis);
