/**
 * MATA Agent Coaching Table Component:
 * - Period Progress Summary Cards (Improve / Not improve / Belum ada data)
 * - 10-Column Table with Category Pill, Mini Stacked Composition Bar + Hover Tooltip,
 *   Sanggahan Diterima, Bad Tiket Bersih, Total Temuan, Previous Month & Status
 * - Sorting & Client-Side Pagination
 */
(function (global) {
    'use strict';

    let enrichedAgentRows = [];
    let filteredStatusRows = [];
    let currentStatusMode = 'all';
    let currentPage = 1;
    let pageSize = 15;
    let sortDirection = 'desc'; // 'desc' | 'asc'
    let activeStatusFilter = 'all'; // 'all' | 'improve' | 'not_improve' | 'no_data'
    let maxCompositionAll = 1;

    const MONTH_SEQ = [
        'JANUARI', 'FEBRUARI', 'MARET', 'APRIL', 'MEI', 'JUNI',
        'JULI', 'AGUSTUS', 'SEPTEMBER', 'OKTOBER', 'NOVEMBER', 'DESEMBER'
    ];
    const MONTH_SHORT = {
        JANUARI: 'Jan', FEBRUARI: 'Feb', MARET: 'Mar', APRIL: 'Apr',
        MEI: 'Mei', JUNI: 'Jun', JULI: 'Jul', AGUSTUS: 'Agu',
        SEPTEMBER: 'Sep', OKTOBER: 'Okt', NOVEMBER: 'Nov', DESEMBER: 'Des'
    };

    function getComparisonPeriodContext(allRecs) {
        const fTgl = (document.getElementById('filTanggal')?.value || '').trim();
        const fBln = (document.getElementById('filBulan')?.value || '').trim().toUpperCase();
        const fThn = (document.getElementById('filTahun')?.value || '').trim();
        const fUnits = typeof getSelectedUnits === 'function' ? getSelectedUnits('filUnit') : [];
        const fKatL = (document.getElementById('filKategoriL')?.value || '').trim().toUpperCase();
        const fSrc = (document.getElementById('filSourceBy')?.value || '').trim();
        const sSIAD = (document.getElementById('searchSIAD')?.value || '').toLowerCase().trim();
        const fAgentKatL = (document.getElementById('filAgentKategoriL')?.value || '').trim().toUpperCase();
        const fAgentUnit = (document.getElementById('filAgentUnit')?.value || '').trim().toUpperCase();
        const sAgentName = (document.getElementById('searchAgentName')?.value || '').toLowerCase().trim();
        const fStatus = (document.getElementById('filStatusSanggahan')?.value || 'all').trim();

        const populatedMonths = MONTH_SEQ.filter(m =>
            allRecs.some(r => String(r[1] || '').trim().toUpperCase() === m)
        );

        let currMonth = '';
        let prevMonth = '';
        if (fBln) {
            currMonth = fBln;
            const idx = MONTH_SEQ.indexOf(currMonth);
            if (idx > 0) prevMonth = MONTH_SEQ[idx - 1];
        } else if (populatedMonths.length >= 2) {
            currMonth = populatedMonths[populatedMonths.length - 1];
            prevMonth = populatedMonths[populatedMonths.length - 2];
        } else if (populatedMonths.length === 1) {
            currMonth = populatedMonths[0];
        }

        let maxDay = 31;
        if (fTgl) {
            const parsed = parseInt(fTgl, 10);
            if (!isNaN(parsed) && parsed >= 1 && parsed <= 31) maxDay = parsed;
        } else if (currMonth) {
            let maxObserved = 0;
            allRecs.forEach(r => {
                if (String(r[1] || '').trim().toUpperCase() !== currMonth) return;
                const d = parseInt(r[0], 10);
                if (!isNaN(d) && d > maxObserved) maxObserved = d;
            });
            if (maxObserved > 0) maxDay = maxObserved;
        }

        const currYearLabel = fThn ? ` ${fThn}` : '';
        const currLabel = currMonth ? `${maxDay} ${MONTH_SHORT[currMonth] || currMonth}${currYearLabel}` : 'Periode ini';
        const prevLabel = prevMonth ? `${maxDay} ${MONTH_SHORT[prevMonth] || prevMonth}${currYearLabel}` : 'Bulan lalu';

        const currCompCounts = {};
        const prevCompCounts = {};
        const hasHistoryBeforePrev = {};
        const prevIdx = prevMonth ? MONTH_SEQ.indexOf(prevMonth) : -1;

        allRecs.forEach(r => {
            const ag = String(r[6] || '').trim();
            if (!ag) return;
            const m = String(r[1] || '').trim().toUpperCase();
            if (fThn && String(r[2] || '').trim() !== fThn) return;

            const mIdx = MONTH_SEQ.indexOf(m);
            if (prevIdx > 0 && mIdx !== -1 && mIdx < prevIdx) {
                hasHistoryBeforePrev[ag] = true;
            }

            if (m !== currMonth && m !== prevMonth) return;

            const d = parseInt(r[0], 10);
            if (isNaN(d) || d < 1 || d > maxDay) return;

            const u = String(r[9] || '').trim().toUpperCase();
            if (fUnits.length > 0 && !fUnits.includes(u)) return;
            if (fAgentUnit && u !== fAgentUnit) return;

            const kat = String(r[11] || '').trim().toUpperCase();
            if (fKatL && kat !== fKatL) return;
            if (fAgentKatL && kat !== fAgentKatL) return;

            if (fSrc && String(r[15] || '').trim() !== fSrc) return;
            if (sSIAD && !(r[5] != null && String(r[5]).toLowerCase().includes(sSIAD))) return;
            if (sAgentName && !ag.toLowerCase().includes(sAgentName)) return;

            const isSgh = typeof isSanggahanDiterima === 'function' && isSanggahanDiterima(r);
            if (fStatus === 'net' && isSgh) return;
            if (fStatus === 'only_sanggahan' && !isSgh) return;

            if (m === currMonth) currCompCounts[ag] = (currCompCounts[ag] || 0) + 1;
            else if (m === prevMonth) prevCompCounts[ag] = (prevCompCounts[ag] || 0) + 1;
        });

        return {
            currLabel,
            prevLabel,
            hasExplicitMonth: Boolean(fBln),
            hasPrevMonthData: Boolean(prevMonth && allRecs.some(r => String(r[1] || '').trim().toUpperCase() === prevMonth)),
            currCompCounts,
            prevCompCounts,
            hasHistoryBeforePrev
        };
    }

    function showCompTooltip(targetEl, clientX, clientY) {
        const tip = document.getElementById('agentCompTooltip');
        if (!tip || !targetEl) return;
        const name = targetEl.getAttribute('data-agent') || '-';
        const net = parseInt(targetEl.getAttribute('data-net') || '0', 10);
        const sgh = parseInt(targetEl.getAttribute('data-sgh') || '0', 10);
        const all = parseInt(targetEl.getAttribute('data-all') || '0', 10);
        const pct = all > 0 ? ((sgh / all) * 100).toFixed(1).replace('.', ',') : '0,0';
        const esc = typeof escapeHtml === 'function' ? escapeHtml : (s => String(s || ''));

        tip.innerHTML = `
            <div class="act-tip-title">${esc(name)}</div>
            <div class="act-tip-row"><span class="act-tip-dot is-net"></span> Bad tiket bersih: ${net.toLocaleString('id-ID')}</div>
            <div class="act-tip-row"><span class="act-tip-dot is-sgh"></span> Sanggahan diterima: ${sgh.toLocaleString('id-ID')}</div>
            <div class="act-tip-sep"></div>
            <div class="act-tip-foot">Total temuan: ${all.toLocaleString('id-ID')} tiket</div>
            <div class="act-tip-foot">Bad tiket bersih: ${net.toLocaleString('id-ID')} tiket</div>
            <div class="act-tip-foot">Sanggahan diterima: ${sgh.toLocaleString('id-ID')} tiket (${pct}%)</div>
        `;
        tip.style.display = 'block';
        positionCompTooltip(clientX, clientY);
    }

    function positionCompTooltip(clientX, clientY) {
        const tip = document.getElementById('agentCompTooltip');
        if (!tip || tip.style.display === 'none') return;
        const pad = 14;
        const tw = tip.offsetWidth || 230;
        const th = tip.offsetHeight || 130;
        let left = clientX + pad;
        let top = clientY - th / 2;
        if (left + tw > window.innerWidth - 10) left = clientX - tw - pad;
        if (top < 10) top = 10;
        if (top + th > window.innerHeight - 10) top = window.innerHeight - th - 10;
        tip.style.left = left + 'px';
        tip.style.top = top + 'px';
    }

    function hideCompTooltip() {
        const tip = document.getElementById('agentCompTooltip');
        if (tip) tip.style.display = 'none';
    }

    function bindCompTooltipEvents() {
        const tbody = document.getElementById('topAgentTable');
        if (!tbody) return;
        tbody.querySelectorAll('.agent-comp-cell').forEach(cell => {
            cell.addEventListener('mouseenter', e => showCompTooltip(cell, e.clientX, e.clientY));
            cell.addEventListener('mousemove', e => positionCompTooltip(e.clientX, e.clientY));
            cell.addEventListener('mouseleave', hideCompTooltip);
        });
    }

    function applyStatusAndSort() {
        let rows = activeStatusFilter === 'all'
            ? enrichedAgentRows.slice()
            : enrichedAgentRows.filter(r => r.statusKey === activeStatusFilter);

        rows.sort((a, b) => {
            if (sortDirection === 'asc') {
                return a.activeCount - b.activeCount || b.all - a.all || a.name.localeCompare(b.name);
            }
            return b.activeCount - a.activeCount || b.all - a.all || a.name.localeCompare(b.name);
        });
        filteredStatusRows = rows;
    }

    function renderSummaryCards(ctxInfo) {
        const metaEl = document.getElementById('agentProgressMeta');
        const cardsEl = document.getElementById('agentStatusSummaryCards');
        if (metaEl) {
            metaEl.innerHTML = `<span class="agent-progress-title">Perkembangan agent: ${ctxInfo.currLabel} vs ${ctxInfo.prevLabel}</span>`;
        }
        if (!cardsEl) return;

        let cntImp = 0, cntNot = 0, cntNoData = 0;
        enrichedAgentRows.forEach(r => {
            if (r.statusKey === 'improve') cntImp++;
            else if (r.statusKey === 'not_improve') cntNot++;
            else cntNoData++;
        });
        const totalAgents = enrichedAgentRows.length;
        const metricDesc = currentStatusMode === 'net'
            ? 'bad tiket bersih turun'
            : (currentStatusMode === 'only_sanggahan' ? 'sanggahan turun' : 'total temuan turun');

        cardsEl.innerHTML = `
            <button type="button" class="agent-status-card is-improve${activeStatusFilter === 'improve' ? ' is-selected' : ''}" onclick="setAgentStatusFilter('improve')">
                <span class="agent-status-card-num">${cntImp.toLocaleString('id-ID')}</span>
                <div>
                    <div class="agent-status-card-title">&#9660; Improve</div>
                    <div class="agent-status-card-sub">${metricDesc}</div>
                </div>
            </button>
            <button type="button" class="agent-status-card is-not-improve${activeStatusFilter === 'not_improve' ? ' is-selected' : ''}" onclick="setAgentStatusFilter('not_improve')">
                <span class="agent-status-card-num">${cntNot.toLocaleString('id-ID')}</span>
                <div>
                    <div class="agent-status-card-title">&#9650; Not improve</div>
                    <div class="agent-status-card-sub">tetap atau naik</div>
                </div>
            </button>
            <button type="button" class="agent-status-card is-nodata${activeStatusFilter === 'no_data' ? ' is-selected' : ''}" onclick="setAgentStatusFilter('no_data')">
                <span class="agent-status-card-num">${cntNoData.toLocaleString('id-ID')}</span>
                <div>
                    <div class="agent-status-card-title">Belum ada data</div>
                    <div class="agent-status-card-sub">dari seluruh ${totalAgents.toLocaleString('id-ID')} agent</div>
                </div>
            </button>
        `;
    }

    function renderPaginationControls(totalRows) {
        const bar = document.getElementById('topAgentPagination');
        if (!bar) return;

        if (totalRows === 0) {
            bar.innerHTML = '';
            return;
        }

        const effectiveSize = pageSize === 0 ? totalRows : pageSize;
        const totalPages = Math.max(1, Math.ceil(totalRows / effectiveSize));
        if (currentPage > totalPages) currentPage = totalPages;

        const startIdx = (currentPage - 1) * effectiveSize + 1;
        const endIdx = Math.min(totalRows, currentPage * effectiveSize);

        let pageButtons = '';
        const windowSize = 5;
        let startPage = Math.max(1, currentPage - Math.floor(windowSize / 2));
        let endPage = Math.min(totalPages, startPage + windowSize - 1);
        if (endPage - startPage + 1 < windowSize) {
            startPage = Math.max(1, endPage - windowSize + 1);
        }

        for (let p = startPage; p <= endPage; p++) {
            pageButtons += `<button type="button" class="mata-page-btn${p === currentPage ? ' is-active' : ''}" onclick="setTopAgentPage(${p})">${p}</button>`;
        }

        bar.innerHTML = `
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="tabular">Menampilkan <strong>${startIdx}-${endIdx}</strong> dari <strong>${totalRows.toLocaleString('id-ID')}</strong> agent</span>
                <select class="mata-page-size-select" aria-label="Jumlah baris per halaman" onchange="setTopAgentPageSize(this.value)">
                    <option value="15"${pageSize === 15 ? ' selected' : ''}>15 / hal</option>
                    <option value="30"${pageSize === 30 ? ' selected' : ''}>30 / hal</option>
                    <option value="50"${pageSize === 50 ? ' selected' : ''}>50 / hal</option>
                    <option value="0"${pageSize === 0 ? ' selected' : ''}>Semua</option>
                </select>
            </div>
            <div class="mata-pagination-controls">
                <button type="button" class="mata-page-btn" onclick="setTopAgentPage(${currentPage - 1})" ${currentPage <= 1 ? 'disabled' : ''}>Sebelumnya</button>
                ${pageButtons}
                <button type="button" class="mata-page-btn" onclick="setTopAgentPage(${currentPage + 1})" ${currentPage >= totalPages ? 'disabled' : ''}>Berikutnya</button>
            </div>
        `;
    }

    function paintTopAgentRows() {
        const tbody = document.getElementById('topAgentTable');
        if (!tbody) return;
        hideCompTooltip();

        const sortArrow = document.getElementById('topAgentSortArrow');
        if (sortArrow) sortArrow.innerHTML = sortDirection === 'asc' ? '&#9652;' : '&#9662;';

        if (filteredStatusRows.length === 0) {
            tbody.innerHTML = `<tr><td colspan="10" class="text-center py-4 text-muted">Tidak ada agent dengan temuan pada filter ini</td></tr>`;
            renderPaginationControls(0);
            return;
        }

        const effectiveSize = pageSize === 0 ? filteredStatusRows.length : pageSize;
        const totalPages = Math.max(1, Math.ceil(filteredStatusRows.length / effectiveSize));
        if (currentPage > totalPages) currentPage = 1;
        const offset = (currentPage - 1) * effectiveSize;
        const slice = filteredStatusRows.slice(offset, offset + effectiveSize);

        const esc = typeof escapeHtml === 'function' ? escapeHtml : (s => String(s || ''));
        const escAttr = typeof escapeJsAttr === 'function' ? escapeJsAttr : (s => String(s || ''));
        const fmtCat = typeof formatCategoryDisplay === 'function' ? formatCategoryDisplay : (s => String(s || '-'));

        tbody.innerHTML = slice.map((item, idx) => {
            const globalIndex = offset + idx + 1;
            const meta = typeof getCategoryAccentMeta === 'function'
                ? getCategoryAccentMeta(item.dominantCatRaw, idx)
                : { color: 'var(--maroon)', tint: 'var(--bad-tint)' };
            const catLabel = item.dominantCatRaw ? fmtCat(item.dominantCatRaw) : '-';
            const extraCats = item.extraCatCount > 0 ? `<span class="agent-cat-extra">+${item.extraCatCount}</span>` : '';

            const fillPct = maxCompositionAll > 0 ? Math.max((item.all / maxCompositionAll) * 100, 5) : 0;
            const netShare = item.all > 0 ? (item.net / item.all) * 100 : 0;
            const sghShare = item.all > 0 ? (item.sgh / item.all) * 100 : 0;

            const sghDisplay = item.sgh > 0
                ? `<span style="color:var(--ok); font-weight:700;" class="tabular">-${item.sgh.toLocaleString('id-ID')}</span>`
                : `<span style="color:var(--muted);" class="tabular">0</span>`;

            const prevDisplay = item.hasComparablePrev
                ? `<span class="tabular" style="font-weight:500;" title="${item.prevCount === 0 ? 'Agent aktif (ada riwayat sebelumnya) dengan 0 temuan di bulan pembanding' : 'Jumlah temuan pada periode pembanding'}">${item.prevCount.toLocaleString('id-ID')}</span>`
                : `<span style="color:var(--muted);" title="Belum ada riwayat temuan pada atau sebelum bulan pembanding">&mdash;</span>`;

            let statusPill = `<span class="agent-status-pill is-nodata">Belum ada data</span>`;
            if (item.statusKey === 'improve') {
                statusPill = `<span class="agent-status-pill is-improve">&#9660; Improve ${item.diff}</span>`;
            } else if (item.statusKey === 'not_improve') {
                statusPill = `<span class="agent-status-pill is-not-improve">&#9650; Not improve +${item.diff}</span>`;
            }

            return `
                <tr>
                    <td class="tabular text-center" style="color:var(--muted); font-weight:600;">${globalIndex}</td>
                    <td style="font-weight:700;">${esc(item.name)}</td>
                    <td><span class="mata-badge-unit">${esc(item.unit || '-')}</span></td>
                    <td>
                        <span class="agent-cat-pill" style="--cat-accent:${meta.color}; --cat-tint:${meta.tint};" title="${esc(item.allCatsTitle)}">
                            <span class="agent-cat-dot" aria-hidden="true"></span>
                            <span>${esc(catLabel)}</span>
                            ${extraCats}
                        </span>
                    </td>
                    <td class="agent-comp-cell" data-agent="${esc(item.name)}" data-net="${item.net}" data-sgh="${item.sgh}" data-all="${item.all}">
                        <div class="agent-comp-track">
                            <div class="agent-comp-fill" style="width:${fillPct.toFixed(1)}%;">
                                <span class="agent-comp-net" style="width:${netShare.toFixed(1)}%;"></span>
                                <span class="agent-comp-sgh" style="width:${sghShare.toFixed(1)}%;"></span>
                            </div>
                        </div>
                    </td>
                    <td class="text-center">${sghDisplay}</td>
                    <td class="text-center tabular" style="font-weight:700;">${item.net.toLocaleString('id-ID')}</td>
                    <td class="text-center">
                        <button type="button" class="mata-table-link" onclick="showAgentPopupDetail('${escAttr(item.name)}')">
                            ${item.activeCount.toLocaleString('id-ID')} tiket
                        </button>
                    </td>
                    <td class="text-center">${prevDisplay}</td>
                    <td class="text-center">${statusPill}</td>
                </tr>
            `;
        }).join('');

        bindCompTooltipEvents();
        renderPaginationControls(filteredStatusRows.length);
    }

    function renderPaginatedAgentTable(data, rawBaseAgentData) {
        const selStatusSgh = document.getElementById('filStatusSanggahan');
        currentStatusMode = selStatusSgh ? selStatusSgh.value : 'all';

        const baseMap = {};
        (rawBaseAgentData || []).forEach(row => {
            const agent = String(row[6] || '').trim();
            if (!agent) return;
            if (!baseMap[agent]) baseMap[agent] = { all: 0, sgh: 0, net: 0, unit: String(row[9] || '').trim(), cats: {} };
            baseMap[agent].all++;
            if (typeof isSanggahanDiterima === 'function' && isSanggahanDiterima(row)) baseMap[agent].sgh++;
            else baseMap[agent].net++;
            const katRaw = String(row[11] || '').trim();
            if (katRaw) baseMap[agent].cats[katRaw] = (baseMap[agent].cats[katRaw] || 0) + 1;
        });

        const activeMap = {};
        (data || []).forEach(row => {
            const agent = String(row[6] || '').trim();
            const unit = String(row[9] || '').trim();
            if (!agent) return;
            if (!activeMap[agent]) activeMap[agent] = { count: 0, unit: unit, cats: {} };
            activeMap[agent].count++;
            const katRaw = String(row[11] || '').trim();
            if (katRaw) activeMap[agent].cats[katRaw] = (activeMap[agent].cats[katRaw] || 0) + 1;
        });

        const allRecs = typeof allRecords !== 'undefined' && Array.isArray(allRecords) ? allRecords : (rawBaseAgentData || []);
        const cmpCtx = getComparisonPeriodContext(allRecs);

        maxCompositionAll = 1;
        enrichedAgentRows = Object.entries(activeMap).map(([agentName, act]) => {
            const b = baseMap[agentName] || { all: act.count, sgh: 0, net: act.count, unit: act.unit, cats: act.cats };
            if (b.all > maxCompositionAll) maxCompositionAll = b.all;

            const catEntries = Object.entries(Object.keys(act.cats).length > 0 ? act.cats : b.cats).sort((x, y) => y[1] - x[1]);
            const dominantCatRaw = catEntries[0] ? catEntries[0][0] : '';
            const extraCatCount = Math.max(0, catEntries.length - 1);
            const allCatsTitle = catEntries.map(([k, v]) => `${k}: ${v}`).join(', ');

            const currCompVal = cmpCtx.hasExplicitMonth ? act.count : (cmpCtx.currCompCounts[agentName] || 0);
            const prevVal = cmpCtx.prevCompCounts[agentName] || 0;
            const hadPriorHistory = Boolean(cmpCtx.hasHistoryBeforePrev && cmpCtx.hasHistoryBeforePrev[agentName]);
            const hasComparablePrev = cmpCtx.hasPrevMonthData && (
                prevVal > 0 || (hadPriorHistory && (currCompVal > 0 || cmpCtx.hasExplicitMonth))
            );

            let statusKey = 'no_data';
            let diff = 0;
            if (hasComparablePrev && (currCompVal > 0 || prevVal > 0 || cmpCtx.hasExplicitMonth)) {
                diff = currCompVal - prevVal;
                statusKey = diff < 0 ? 'improve' : 'not_improve';
            }

            return {
                name: agentName,
                unit: act.unit || b.unit,
                dominantCatRaw,
                extraCatCount,
                allCatsTitle,
                all: b.all,
                sgh: b.sgh,
                net: b.net,
                activeCount: act.count,
                prevCount: prevVal,
                hasComparablePrev,
                diff,
                statusKey
            };
        });

        activeStatusFilter = 'all';
        currentPage = 1;
        renderSummaryCards(cmpCtx);
        applyStatusAndSort();
        paintTopAgentRows();
    }

    function setAgentStatusFilter(status) {
        activeStatusFilter = (activeStatusFilter === status) ? 'all' : status;
        currentPage = 1;
        applyStatusAndSort();
        paintTopAgentRows();
        // Refresh card active rings
        const cardsEl = document.getElementById('agentStatusSummaryCards');
        if (cardsEl) {
            cardsEl.querySelectorAll('.agent-status-card').forEach(btn => btn.classList.remove('is-selected'));
            const cls = activeStatusFilter === 'improve' ? '.is-improve' : (activeStatusFilter === 'not_improve' ? '.is-not-improve' : (activeStatusFilter === 'no_data' ? '.is-nodata' : ''));
            if (cls) {
                const targetBtn = cardsEl.querySelector(cls);
                if (targetBtn) targetBtn.classList.add('is-selected');
            }
        }
    }

    function toggleTopAgentSort() {
        sortDirection = (sortDirection === 'desc') ? 'asc' : 'desc';
        currentPage = 1;
        applyStatusAndSort();
        paintTopAgentRows();
    }

    function setTopAgentPage(page) {
        currentPage = Math.max(1, parseInt(page, 10) || 1);
        paintTopAgentRows();
    }

    function setTopAgentPageSize(val) {
        const n = parseInt(val, 10);
        pageSize = isNaN(n) ? 15 : n;
        currentPage = 1;
        paintTopAgentRows();
    }

    global.renderPaginatedAgentTable = renderPaginatedAgentTable;
    global.setTopAgentPage = setTopAgentPage;
    global.setTopAgentPageSize = setTopAgentPageSize;
    global.setAgentStatusFilter = setAgentStatusFilter;
    global.toggleTopAgentSort = toggleTopAgentSort;
})(window);
