/**
 * Komponen TabelKipKategori (Daftar ketidaksesuaian KIP dan kategori + pagination)
 */
(function (global) {
    'use strict';

    function renderSummaryCell(res, KF) {
        if (!res || !res.items || res.items.length === 0) {
            return '<span style="color:var(--muted);">-</span>';
        }
        const parts = res.items.map(it => {
            const cnt = it.count > 1 ? ` <strong class="kip-repeat-count">(${KF.fmtIdInt(it.count)}x)</strong>` : '';
            const fullText = it.count > 1 ? `${it.phrase} (${KF.fmtIdInt(it.count)}x)` : it.phrase;
            return `<div class="kip-summarize-item kip-line-clamp" tabindex="0" title="${KF.escHtml(fullText)}" aria-label="${KF.escHtml(fullText)}">${KF.escHtml(it.phrase)}${cnt}</div>`;
        });
        if (res.remaining > 0) {
            parts.push(`<div class="small" style="color:var(--muted); margin-top:4px;">+${KF.fmtIdInt(res.remaining)} catatan lainnya</div>`);
        }
        return parts.join('');
    }

    function render(params) {
        const KF = global.KipFormat;
        const {
            displayedData,
            allAggregatedData,
            totalFilteredTickets,
            currentPage,
            pageSize,
            statusSgh,
            summarizeEntriesFn
        } = params;

        const tbody = document.getElementById('bodyKipBreakdown');
        const infoText = document.getElementById('kipTableCountInfo');
        const pagText = document.getElementById('kipPaginationText');
        const pagUl = document.getElementById('kipPaginationUl');
        if (!tbody) return;

        const totalRows = displayedData.length;
        if (infoText) {
            infoText.textContent = 'Menampilkan ringkasan detil temuan dan catatan solver';
        }

        if (totalRows === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada data yang cocok dengan filter atau pencarian.</td></tr>';
            if (pagText) pagText.textContent = 'Menampilkan 0 dari 0 data';
            if (pagUl) pagUl.innerHTML = '';
            return;
        }

        const totalPages = Math.ceil(totalRows / pageSize) || 1;
        const safePage = Math.min(Math.max(currentPage, 1), totalPages);
        const startIdx = (safePage - 1) * pageSize;
        const endIdx = Math.min(startIdx + pageSize, totalRows);
        const pageData = displayedData.slice(startIdx, endIdx);

        const maxPool = (allAggregatedData && allAggregatedData.length > 0) ? allAggregatedData : displayedData;
        const maxRowCount = Math.max(...maxPool.map(x => x.count || 0), 1);
        const denomTickets = totalFilteredTickets > 0 ? totalFilteredTickets : 1;

        const fmtCat = typeof global.formatCategoryDisplay === 'function'
            ? global.formatCategoryDisplay
            : (s => String(s || '-'));
        const escAttr = typeof global.escapeJsAttr === 'function' ? global.escapeJsAttr : KF.escHtml;

        tbody.innerHTML = pageData.map((row, idx) => {
            const globalIdx = startIdx + idx + 1;
            const pctText = KF.fmtIdPct(row.count, denomTickets);
            const barWidth = Math.max((row.count / maxRowCount) * 100, 2);

            const detailsHtml = renderSummaryCell(summarizeEntriesFn(row.details, 2), KF);
            const notesHtml = renderSummaryCell(summarizeEntriesFn(row.notes, 2), KF);

            const katDisplay = fmtCat(row.kategoriL);
            const accent = typeof global.getCategoryAccentMeta === 'function'
                ? global.getCategoryAccentMeta(row.kategoriL, idx)
                : { color: '#E11D48', textColor: '#E11D48', tint: 'rgba(225,29,72,0.10)' };

            const cAll = row.countAll != null ? row.countAll : row.count;
            const cSgh = row.countSgh || 0;
            const cNet = row.countNet != null ? row.countNet : row.count;
            const subHtml = KF.buildTableRowSubline(cAll, cSgh, cNet, statusSgh);

            return `
                <tr>
                    <td class="tabular" style="color:var(--muted); font-weight:600;">${globalIdx}</td>
                    <td style="font-weight:600;">${KF.escHtml(row.kip)}</td>
                    <td>
                        <span class="agent-cat-pill" style="--cat-accent:${accent.color}; --cat-tint:${accent.tint}; color:${accent.textColor || accent.color};">
                            <span class="agent-cat-dot" aria-hidden="true"></span>
                            <span>${KF.escHtml(katDisplay)}</span>
                        </span>
                    </td>
                    <td class="text-end" style="min-width:160px;">
                        <div class="cmp-cat-main tabular">${KF.fmtIdInt(row.count)} <span class="small" style="color:var(--muted); font-weight:500;">(${pctText})</span></div>
                        <span class="kip-mini-bar-wrap" role="progressbar" aria-valuenow="${row.count}" aria-valuemin="0" aria-valuemax="${maxRowCount}" aria-label="Jumlah ${KF.escHtml(row.kip)}: ${KF.fmtIdInt(row.count)}">
                            <span class="kip-mini-bar-fill" style="width:${barWidth.toFixed(1)}%;"></span>
                        </span>
                        ${subHtml ? `<div class="cmp-cat-sub text-end">${subHtml}</div>` : ''}
                    </td>
                    <td>${detailsHtml}</td>
                    <td>${notesHtml}</td>
                    <td class="text-end">
                        <button type="button" class="kip-action-pill" onclick="showKipPopupDetail('${escAttr(row.kip)}', '${escAttr(row.kategoriL)}')" aria-label="Lihat tiket untuk ${KF.escHtml(row.kip)}">Lihat tiket</button>
                    </td>
                </tr>
            `;
        }).join('');

        if (pagText) {
            pagText.textContent = `Menampilkan ${KF.fmtIdInt(startIdx + 1)} sampai ${KF.fmtIdInt(endIdx)} dari ${KF.fmtIdInt(totalRows)} data`;
        }

        if (pagUl) {
            let pagHtml = '';
            pagHtml += `<li class="mata-page-item ${safePage === 1 ? 'disabled' : ''}">
                <a class="mata-page-link" href="#" onclick="goToKipPage(${safePage - 1}); return false;" aria-label="Halaman sebelumnya">&lsaquo;</a>
            </li>`;

            const startPage = Math.max(1, safePage - 2);
            const endPage = Math.min(totalPages, startPage + 4);
            for (let p = startPage; p <= endPage; p++) {
                pagHtml += `<li class="mata-page-item ${p === safePage ? 'active' : ''}">
                    <a class="mata-page-link" href="#" onclick="goToKipPage(${p}); return false;">${p}</a>
                </li>`;
            }

            pagHtml += `<li class="mata-page-item ${safePage === totalPages ? 'disabled' : ''}">
                <a class="mata-page-link" href="#" onclick="goToKipPage(${safePage + 1}); return false;" aria-label="Halaman berikutnya">&rsaquo;</a>
            </li>`;
            pagUl.innerHTML = pagHtml;
        }
    }

    global.KipComponents = global.KipComponents || {};
    global.KipComponents.TabelKipKategori = { render };
})(typeof window !== 'undefined' ? window : globalThis);
