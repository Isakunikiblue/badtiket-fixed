/**
 * Komponen PengaruhSanggahan (bar bertumpuk skala sama + tabel 3 baris status tiket)
 */
(function (global) {
    'use strict';

    function render(params) {
        const CU = global.CompareUtils;
        const {
            statusSgh,
            bulanA,
            bulanB,
            totalA_All,
            totalA_Sanggahan,
            totalA_Net,
            totalB_All,
            totalB_Sanggahan,
            totalB_Net
        } = params;

        const barsEl = document.getElementById('cmpSanggahanBars');
        if (barsEl) {
            const scaleMax = Math.max(totalA_All, totalB_All, 1);

            const renderMonthBar = (bulan, totalAll, totalNet, totalSgh, barClass) => {
                const totalScalePct = totalAll > 0 ? Math.max((totalAll / scaleMax) * 100, 3) : 0;
                const netShareInAll = totalAll > 0 ? (totalNet / totalAll) * totalScalePct : 0;
                const sghShareInAll = totalAll > 0 ? (totalSgh / totalAll) * totalScalePct : 0;
                const netLabel = netShareInAll >= 13 ? `${CU.fmtIdInt(totalNet)} bersih` : (netShareInAll >= 7 ? CU.fmtIdInt(totalNet) : '');
                const sghLabel = sghShareInAll >= 6 ? CU.fmtIdInt(totalSgh) : '';

                return `
                    <div class="cmp-sgh-bar-block">
                        <div class="cmp-sgh-bar-head">${CU.escHtml(bulan)} · ${CU.fmtIdInt(totalAll)} temuan awal</div>
                        <div class="cmp-sgh-track" role="img" aria-label="${CU.escHtml(bulan)}: ${CU.fmtIdInt(totalAll)} temuan awal, ${CU.fmtIdInt(totalNet)} bersih, ${CU.fmtIdInt(totalSgh)} sanggahan diterima">
                            ${totalNet > 0 ? `<div class="cmp-sgh-seg ${barClass}" style="width:${netShareInAll.toFixed(2)}%;" title="${CU.fmtIdInt(totalNet)} bersih">${CU.escHtml(netLabel)}</div>` : ''}
                            ${totalSgh > 0 ? `<div class="cmp-sgh-seg is-sgh" style="width:${sghShareInAll.toFixed(2)}%;" title="${CU.fmtIdInt(totalSgh)} sanggahan diterima">${CU.escHtml(sghLabel)}</div>` : ''}
                        </div>
                    </div>
                `;
            };

            barsEl.innerHTML = `
                ${renderMonthBar(bulanA, totalA_All, totalA_Net, totalA_Sanggahan, 'is-month-a')}
                ${renderMonthBar(bulanB, totalB_All, totalB_Net, totalB_Sanggahan, 'is-month-b')}
                <div class="cmp-sgh-legend-note">
                    <span class="cmp-sgh-legend-dot" aria-hidden="true"></span>
                    <span>Sanggahan diterima (${CU.escHtml(bulanA)} ${CU.fmtIdInt(totalA_Sanggahan)}, ${CU.escHtml(bulanB)} ${CU.fmtIdInt(totalB_Sanggahan)}). Panjang bar mengikuti skala yang sama.</span>
                </div>
            `;
        }

        const thAEl = document.getElementById('thSanggahanA');
        const thBEl = document.getElementById('thSanggahanB');
        if (thAEl) thAEl.textContent = bulanA;
        if (thBEl) thBEl.textContent = bulanB;

        const tbody = document.getElementById('compareSanggahanTableBody');
        if (tbody) {
            const rowAllClass = statusSgh === 'all' ? ' class="is-active-basis"' : '';
            const rowSghClass = statusSgh === 'only_sanggahan' ? ' class="is-active-basis"' : '';
            const rowNetClass = statusSgh === 'net' ? ' class="is-active-basis"' : '';

            tbody.innerHTML = `
                <tr${rowAllClass}>
                    <td>Temuan awal (sebelum sanggahan)</td>
                    <td class="text-center cmp-cat-main is-month-a">${CU.fmtIdInt(totalA_All)}</td>
                    <td class="text-center cmp-cat-main is-month-b">${CU.fmtIdInt(totalB_All)}</td>
                    <td class="text-center">${CU.buildTrendBadgeHtml(totalA_All, totalB_All, { neutralMode: false })}</td>
                </tr>
                <tr${rowSghClass}>
                    <td style="color:var(--muted);">Sanggahan diterima</td>
                    <td class="text-center cmp-cat-main" style="color:var(--cmp-down-fg);">-${CU.fmtIdInt(totalA_Sanggahan)}</td>
                    <td class="text-center cmp-cat-main" style="color:var(--cmp-down-fg);">-${CU.fmtIdInt(totalB_Sanggahan)}</td>
                    <td class="text-center">${CU.buildTrendBadgeHtml(totalA_Sanggahan, totalB_Sanggahan, { neutralMode: true, withArrowInNeutral: false })}</td>
                </tr>
                <tr${rowNetClass}>
                    <td>Bad tiket bersih</td>
                    <td class="text-center cmp-cat-main is-month-a">${CU.fmtIdInt(totalA_Net)}</td>
                    <td class="text-center cmp-cat-main is-month-b">${CU.fmtIdInt(totalB_Net)}</td>
                    <td class="text-center">${CU.buildTrendBadgeHtml(totalA_Net, totalB_Net, { neutralMode: false })}</td>
                </tr>
            `;
        }
    }

    global.CompareComponents = global.CompareComponents || {};
    global.CompareComponents.PengaruhSanggahan = { render };
})(typeof window !== 'undefined' ? window : globalThis);
