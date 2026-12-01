/**
 * Komponen HeroKip (kartu gradien maroon + badge basis + komposisi kategori bertumpuk)
 */
(function (global) {
    'use strict';

    function render(params) {
        const KF = global.KipFormat;
        const {
            statusSgh,
            totalTickets,
            scopeAll,
            scopeSgh,
            scopeNet,
            totalUniqueKips,
            topKipEntry,
            topKatEntry,
            sortedCategories
        } = params;

        const meta = KF.getBasisMeta(statusSgh);
        const kickerEl = document.getElementById('kipHeroKicker');
        const totalEl = document.getElementById('kipKpiTotalTiket');
        const badgeRowEl = document.getElementById('kipHeroBadgeRow');
        const totalKipEl = document.getElementById('kipKpiTotalKip');
        const topKipNameEl = document.getElementById('kipKpiTopKipName');
        const topKipStatEl = document.getElementById('kipKpiTopKipStat');
        const topKatNameEl = document.getElementById('kipKpiTopKategoriName');
        const topKatStatEl = document.getElementById('kipKpiTopKategoriStat');
        const compBarEl = document.getElementById('kipHeroCompBar');
        const compLegendEl = document.getElementById('kipHeroCompLegend');

        if (kickerEl) kickerEl.textContent = meta.heroKicker;

        if (totalEl) {
            totalEl.classList.toggle('is-ok', statusSgh === 'only_sanggahan' && totalTickets > 0);
            totalEl.classList.toggle('is-zero', totalTickets === 0);
            if (typeof global.animateCountUp === 'function') {
                global.animateCountUp(totalEl, totalTickets);
            } else {
                totalEl.textContent = KF.fmtIdInt(totalTickets);
            }
        }

        if (badgeRowEl) {
            if (statusSgh === 'net') {
                badgeRowEl.innerHTML = `
                    <span class="hero-stat-pill">Sanggahan diterima -${KF.fmtIdInt(scopeSgh)}</span>
                    <span class="hero-stat-pill is-white-maroon">Total temuan ${KF.fmtIdInt(scopeAll)}</span>
                `;
            } else if (statusSgh === 'only_sanggahan') {
                badgeRowEl.innerHTML = `
                    <span class="hero-stat-pill">Total temuan ${KF.fmtIdInt(scopeAll)}</span>
                    <span class="hero-stat-pill is-white-maroon">Bad tiket bersih ${KF.fmtIdInt(scopeNet)}</span>
                `;
            } else {
                badgeRowEl.innerHTML = `
                    <span class="hero-stat-pill">Sanggahan diterima -${KF.fmtIdInt(scopeSgh)}</span>
                    <span class="hero-stat-pill is-white-maroon">Bad tiket bersih ${KF.fmtIdInt(scopeNet)}</span>
                `;
            }
        }

        const hasData = totalTickets > 0;
        const fmtCat = typeof global.formatCategoryDisplay === 'function'
            ? global.formatCategoryDisplay
            : (s => String(s || '-'));

        if (totalKipEl) totalKipEl.textContent = hasData ? `${KF.fmtIdInt(totalUniqueKips)} KIP` : '0 KIP';
        if (topKipNameEl) {
            topKipNameEl.textContent = hasData ? topKipEntry[0] : '-';
            topKipNameEl.title = hasData ? topKipEntry[0] : '-';
        }
        if (topKipStatEl) {
            topKipStatEl.textContent = hasData
                ? `${KF.fmtIdInt(topKipEntry[1])} tiket (${KF.fmtIdPct(topKipEntry[1], totalTickets)})`
                : '0 tiket (0,0%)';
        }
        if (topKatNameEl) {
            const topKatDisp = hasData ? fmtCat(topKatEntry[0]) : '-';
            topKatNameEl.textContent = topKatDisp;
            topKatNameEl.title = topKatDisp;
        }
        if (topKatStatEl) {
            topKatStatEl.textContent = hasData
                ? `${KF.fmtIdInt(topKatEntry[1])} tiket (${KF.fmtIdPct(topKatEntry[1], totalTickets)})`
                : '0 tiket (0,0%)';
        }

        if (compBarEl) {
            if (!hasData || !Array.isArray(sortedCategories) || sortedCategories.length === 0) {
                compBarEl.innerHTML = '';
            } else {
                const nonZero = sortedCategories.filter(([, cnt]) => cnt > 0);
                compBarEl.innerHTML = nonZero.map(([katName, cnt], idx) => {
                    const widthPct = totalTickets > 0 ? ((cnt / totalTickets) * 100) : 0;
                    const accent = typeof global.getCategoryAccentMeta === 'function'
                        ? global.getCategoryAccentMeta(katName, idx)
                        : { color: '#E11D48' };
                    const disp = fmtCat(katName);
                    return `<span class="kip-hero-comp-seg" style="width:${widthPct.toFixed(2)}%; background:${accent.color};" title="${KF.escHtml(disp)}: ${KF.fmtIdInt(cnt)} (${KF.fmtIdPct(cnt, totalTickets)})"></span>`;
                }).join('');
            }
        }

        if (compLegendEl) {
            if (!hasData || !Array.isArray(sortedCategories) || sortedCategories.length === 0) {
                compLegendEl.textContent = 'Belum ada data komposisi kategori';
            } else {
                const top3 = sortedCategories.filter(([, cnt]) => cnt > 0).slice(0, 3);
                compLegendEl.textContent = top3
                    .map(([katName, cnt]) => `${fmtCat(katName)} ${KF.fmtIdPct(cnt, totalTickets)}`)
                    .join(' · ');
            }
        }
    }

    global.KipComponents = global.KipComponents || {};
    global.KipComponents.HeroKip = { render };
})(typeof window !== 'undefined' ? window : globalThis);
