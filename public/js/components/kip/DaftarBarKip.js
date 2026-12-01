/**
 * Komponen DaftarBarKip (Sepuluh KIP dengan temuan terbanyak - titik dan bar maroon)
 */
(function (global) {
    'use strict';

    function render(params) {
        const KF = global.KipFormat;
        const {
            kipTotalMap,
            kipBaseStats,
            statusSgh,
            activeKipFilter,
            allKipTotalForScale
        } = params;

        const subEl = document.getElementById('kipTop10Sub');
        const container = document.getElementById('kipTopRankList');
        const meta = KF.getBasisMeta(statusSgh);

        if (subEl) {
            subEl.textContent = `${meta.shortLabel} · pilih salah satu KIP untuk memfokuskan tabel di bawah`;
        }
        if (!container) return;

        const sortedAll = KF.sortEntriesDesc(kipTotalMap);
        const totalAll = sortedAll.reduce((sum, [, v]) => sum + v, 0);
        const topKips = sortedAll.slice(0, 10);

        if (topKips.length === 0) {
            container.innerHTML = '<span class="text-muted small">Tidak ada data KIP</span>';
            return;
        }

        const scaleMax = Math.max(Number(allKipTotalForScale) || 0, ...sortedAll.map(([, v]) => v), 1);
        const escAttr = typeof global.escapeJsAttr === 'function' ? global.escapeJsAttr : KF.escHtml;

        container.innerHTML = topKips.map(([kipName, cnt]) => {
            const pctText = KF.fmtIdPct(cnt, totalAll);
            const barWidth = cnt > 0 ? Math.max((cnt / scaleMax) * 100, 1.5) : 0;
            const isActive = Boolean(activeKipFilter && activeKipFilter === kipName);
            const isZero = cnt === 0;
            const subHtml = KF.buildBasisSubline(kipBaseStats[kipName], statusSgh);

            return `
                <button type="button"
                    class="cat-rank-row${isActive ? ' is-active' : ''}${isZero ? ' is-zero' : ''}"
                    onclick="toggleKipRankFilter('${escAttr(kipName)}')"
                    aria-pressed="${isActive ? 'true' : 'false'}"
                    aria-label="Fokuskan tabel ke KIP ${KF.escHtml(kipName)}: ${KF.fmtIdInt(cnt)} tiket (${pctText})">
                    <span class="cat-rank-dot" aria-hidden="true"></span>
                    <span class="cat-rank-label-col">
                        <span class="cat-rank-name" title="${KF.escHtml(kipName)}">${KF.escHtml(kipName)}</span>
                        ${subHtml ? `<span class="cmp-cat-sub">${subHtml}</span>` : ''}
                    </span>
                    <span class="cat-rank-bar-wrap" role="progressbar" aria-valuenow="${cnt}" aria-valuemin="0" aria-valuemax="${scaleMax}" aria-label="${KF.escHtml(kipName)}">
                        <span class="cat-rank-bar-fill" style="width:${barWidth.toFixed(1)}%;"></span>
                    </span>
                    <span class="cat-rank-metrics">
                        <span class="cat-rank-count">${KF.fmtIdInt(cnt)}</span>
                        <span class="cat-rank-pct">${pctText}</span>
                    </span>
                </button>
            `;
        }).join('');
    }

    global.KipComponents = global.KipComponents || {};
    global.KipComponents.DaftarBarKip = { render };
})(typeof window !== 'undefined' ? window : globalThis);
