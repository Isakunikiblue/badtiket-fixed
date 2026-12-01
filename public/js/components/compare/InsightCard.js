/**
 * Komponen InsightCard (narasi otomatis perbandingan antarperiode)
 */
(function (global) {
    'use strict';

    function render(params) {
        const CU = global.CompareUtils;
        const container = document.getElementById('execNarrativeText');
        if (!container) return;

        const {
            statusSgh,
            dayStart,
            dayEnd,
            bulanA,
            bulanB,
            totalA,
            totalB,
            netTickets,
            growthPct,
            statusKey,
            naikList,
            turunList
        } = params;

        const basisMeta = CU.getBasisMeta(statusSgh);
        const absDelta = CU.fmtIdInt(Math.abs(netTickets));
        const absPct = Math.abs(growthPct);
        let text = '';

        if (statusKey === 'turun') {
            text = `Pada tanggal ${dayStart} hingga ${dayEnd}, ${basisMeta.focusWord} di <strong>${CU.escHtml(bulanB)} (${CU.fmtIdInt(totalB)} tiket)</strong> turun <strong>${absDelta} tiket (-${absPct}%)</strong> dibandingkan ${CU.escHtml(bulanA)} (${CU.fmtIdInt(totalA)} tiket).`;
        } else if (statusKey === 'naik') {
            text = `Pada tanggal ${dayStart} hingga ${dayEnd}, ${basisMeta.focusWord} di <strong>${CU.escHtml(bulanB)} (${CU.fmtIdInt(totalB)} tiket)</strong> naik <strong>+${absDelta} tiket (+${absPct}%)</strong> dibandingkan ${CU.escHtml(bulanA)} (${CU.fmtIdInt(totalA)} tiket).`;
        } else {
            text = `Pada tanggal ${dayStart} hingga ${dayEnd}, volume ${basisMeta.focusWord} di <strong>${CU.escHtml(bulanA)}</strong> dan <strong>${CU.escHtml(bulanB)}</strong> sama (${CU.fmtIdInt(totalA)} tiket).`;
        }

        if (statusSgh !== 'only_sanggahan') {
            if (naikList && naikList.length > 0) {
                text += ` Penyumbang kenaikan terbesar adalah <strong>${CU.escHtml(naikList[0].label)}</strong> (+${CU.fmtIdInt(naikList[0].b - naikList[0].a)} tiket).`;
            }
            if (turunList && turunList.length > 0) {
                text += ` Penurunan paling baik terjadi pada <strong>${CU.escHtml(turunList[0].label)}</strong> (-${CU.fmtIdInt(turunList[0].a - turunList[0].b)} tiket).`;
            }
        }

        container.innerHTML = text;
    }

    global.CompareComponents = global.CompareComponents || {};
    global.CompareComponents.InsightCard = { render };
})(typeof window !== 'undefined' ? window : globalThis);
