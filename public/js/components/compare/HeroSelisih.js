/**
 * Komponen HeroSelisih (Hero gradient maroon: selisih besar 76px count-up, verdict pill, 2+1 kartu kaca, ringkasan kategori)
 */
(function (global) {
    'use strict';

    function animateSignedCount(el, targetVal) {
        const CU = global.CompareUtils;
        if (!el) return;
        const reduced = global.matchMedia && global.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduced || typeof global.requestAnimationFrame !== 'function' || targetVal === 0) {
            el.textContent = CU.fmtIdSignedInt(targetVal);
            return;
        }
        const duration = 380;
        const start = performance.now();
        function tick(now) {
            const t = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - t, 3);
            const cur = Math.round(targetVal * eased);
            el.textContent = CU.fmtIdSignedInt(cur);
            if (t < 1) global.requestAnimationFrame(tick);
            else el.textContent = CU.fmtIdSignedInt(targetVal);
        }
        global.requestAnimationFrame(tick);
    }

    function buildMonthSubline(valAll, valSgh, valNet, statusSgh, CU) {
        if (statusSgh === 'net') {
            return `Awal ${CU.fmtIdInt(valAll)} · Sanggahan -${CU.fmtIdInt(valSgh)}`;
        }
        if (statusSgh === 'only_sanggahan') {
            return `Dari ${CU.fmtIdInt(valAll)} temuan awal (${CU.fmtIdInt(valNet)} bersih)`;
        }
        return `Bersih ${CU.fmtIdInt(valNet)} · Sanggahan -${CU.fmtIdInt(valSgh)}`;
    }

    function render(params) {
        const CU = global.CompareUtils;
        const {
            statusSgh,
            dayStart,
            dayEnd,
            bulanA,
            bulanB,
            totalA,
            totalB,
            totalA_All,
            totalB_All,
            totalA_Sanggahan,
            totalB_Sanggahan,
            totalA_Net,
            totalB_Net,
            netTickets,
            growthPct,
            statusKey,
            dailyAvgA,
            dailyAvgB,
            catResults
        } = params;

        const basisMeta = CU.getBasisMeta(statusSgh);
        const kickerEl = document.getElementById('cmpHeroKicker');
        if (kickerEl) {
            kickerEl.textContent = `${basisMeta.heroKickerPrefix} · TGL ${dayStart}-${dayEnd}`;
        }

        const growthEl = document.getElementById('cmpGrowthValue');
        animateSignedCount(growthEl, netTickets);

        const chipRow = document.getElementById('cmpHeroChipRow');
        if (chipRow) {
            let verdictClass = 'is-verdict-flat';
            let verdictText = '● Stabil 0%';
            const absPct = Math.abs(growthPct);
            if (statusSgh === 'only_sanggahan') {
                if (netTickets > 0) verdictText = `▲ +${absPct}% Sanggahan`;
                else if (netTickets < 0) verdictText = `▼ -${absPct}% Sanggahan`;
            } else if (statusKey === 'turun') {
                verdictClass = 'is-verdict-down';
                verdictText = `▼ Improve -${absPct}%`;
            } else if (statusKey === 'naik') {
                verdictClass = 'is-verdict-up';
                verdictText = `▲ Not improve +${absPct}%`;
            }

            const formulaText = `${CU.fmtIdInt(totalB)} - ${CU.fmtIdInt(totalA)} = ${CU.fmtIdSignedInt(netTickets)}`;
            chipRow.innerHTML = `
                <span class="hero-stat-pill ${verdictClass}">${CU.escHtml(verdictText)}</span>
                <span class="hero-stat-pill tabular">${CU.escHtml(formulaText)}</span>
            `;
        }

        const elLabelA = document.getElementById('cmpLabelA');
        const elLabelB = document.getElementById('cmpLabelB');
        const elTotalA = document.getElementById('cmpTotalA');
        const elTotalB = document.getElementById('cmpTotalB');
        const elPillsA = document.getElementById('cmpPillsA');
        const elPillsB = document.getElementById('cmpPillsB');
        const elAvg = document.getElementById('execDailyAvg');
        const elAvgSub = document.getElementById('execDailyAvgSub');

        if (elLabelA) elLabelA.textContent = `${bulanA} (tgl ${dayStart}-${dayEnd})`;
        if (elLabelB) elLabelB.textContent = `${bulanB} (tgl ${dayStart}-${dayEnd})`;
        if (elTotalA) elTotalA.textContent = `${CU.fmtIdInt(totalA)} tiket`;
        if (elTotalB) elTotalB.textContent = `${CU.fmtIdInt(totalB)} tiket`;
        if (elPillsA) elPillsA.textContent = buildMonthSubline(totalA_All, totalA_Sanggahan, totalA_Net, statusSgh, CU);
        if (elPillsB) elPillsB.textContent = buildMonthSubline(totalB_All, totalB_Sanggahan, totalB_Net, statusSgh, CU);
        if (elAvg) elAvg.textContent = `${dailyAvgB} / hari`;
        if (elAvgSub) elAvgSub.textContent = `dari ${dailyAvgA} / hari pada ${bulanA}`;

        const catFootEl = document.getElementById('cmpHeroCatList');
        if (catFootEl) {
            const topCats = [...(catResults || [])]
                .sort((x, y) => Math.abs((y.b - y.a)) - Math.abs((x.b - x.a)))
                .slice(0, 4);
            if (topCats.length === 0) {
                catFootEl.textContent = 'Tidak ada perubahan kategori.';
            } else {
                catFootEl.innerHTML = topCats.map(c => {
                    const diff = c.b - c.a;
                    const arrow = diff > 0 ? '▲' : (diff < 0 ? '▼' : '●');
                    return `<span>${arrow} ${CU.escHtml(c.label)} <strong>${CU.fmtIdSignedInt(diff)}</strong></span>`;
                }).join(' · ');
            }
        }
    }

    global.CompareComponents = global.CompareComponents || {};
    global.CompareComponents.HeroSelisih = { render };
})(typeof window !== 'undefined' ? window : globalThis);
