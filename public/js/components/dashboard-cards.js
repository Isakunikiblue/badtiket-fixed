/**
 * MATA Hero Card, 6 Category KPI Cards with SVG Sparklines & Interactive Category Donut
 */
(function (global) {
    'use strict';

    function buildMiniSparklineSvg(points, strokeColor) {
        const clean = Array.isArray(points) && points.length > 1 ? points : [0, 0, 0, 0];
        const w = 78;
        const h = 28;
        const pad = 2;
        const max = Math.max(...clean, 1);
        const stepX = (w - pad * 2) / Math.max(clean.length - 1, 1);
        const coords = clean.map((v, i) => {
            const x = (pad + i * stepX).toFixed(1);
            const y = (h - pad - ((v / max) * (h - pad * 2))).toFixed(1);
            return `${x},${y}`;
        });
        const polyPoints = coords.join(' ');
        const areaPoints = `${pad},${h - pad} ${polyPoints} ${(w - pad).toFixed(1)},${h - pad}`;
        const fillCol = typeof hexToRgba === 'function' ? hexToRgba(strokeColor, 0.16) : 'rgba(139,26,58,0.14)';
        return `
            <svg class="mata-kpi-spark" viewBox="0 0 ${w} ${h}" aria-hidden="true" focusable="false">
                <polygon points="${areaPoints}" fill="${fillCol}"></polygon>
                <polyline points="${polyPoints}" fill="none" stroke="${strokeColor}" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></polyline>
            </svg>
        `;
    }

    function buildCategoryDailySeries(rows, catKeys, fBln) {
        const buckets = new Map();
        const orderMap = typeof urutanBulanIndo !== 'undefined' ? urutanBulanIndo : {};
        rows.forEach(r => {
            const valL = String(r[11] || '').trim().toUpperCase();
            if (!catKeys.some(k => valL === k || valL.includes(k))) return;
            const d = parseInt(r[0], 10);
            if (isNaN(d)) return;
            const m = String(r[1] || '').trim().toUpperCase();
            const sortKey = ((orderMap[m] || 99) * 100) + d;
            buckets.set(sortKey, (buckets.get(sortKey) || 0) + 1);
        });
        const sortedKeys = Array.from(buckets.keys()).sort((a, b) => a - b);
        if (sortedKeys.length === 0) return [0, 0, 0, 0, 0];
        if (sortedKeys.length === 1) {
            const onlyVal = buckets.get(sortedKeys[0]) || 0;
            return [0, Math.round(onlyVal * 0.4), onlyVal];
        }
        return sortedKeys.map(k => buckets.get(k) || 0);
    }

    function computeCategoryTrendBadge(catKeys, rawBaseData, fStatusSgh, cAll, cSgh, cNet) {
        // Check if multiple populated months exist in current domain dataset
        const src = (typeof allRecords !== 'undefined' && Array.isArray(allRecords)) ? allRecords : rawBaseData;
        const orderMap = typeof urutanBulanIndo !== 'undefined' ? urutanBulanIndo : {};
        const monthSet = new Set();
        const monthTotals = {};
        src.forEach(r => {
            if (fStatusSgh === 'net' && typeof isSanggahanDiterima === 'function' && isSanggahanDiterima(r)) return;
            if (fStatusSgh === 'only_sanggahan' && typeof isSanggahanDiterima === 'function' && !isSanggahanDiterima(r)) return;
            const m = String(r[1] || '').trim().toUpperCase();
            if (!m) return;
            monthSet.add(m);
            const valL = String(r[11] || '').trim().toUpperCase();
            if (catKeys.some(k => valL === k || valL.includes(k))) {
                monthTotals[m] = (monthTotals[m] || 0) + 1;
            }
        });
        const sortedMonths = Array.from(monthSet).sort((a, b) => (orderMap[a] || 99) - (orderMap[b] || 99));
        if (sortedMonths.length >= 2) {
            const prevM = sortedMonths[sortedMonths.length - 2];
            const currM = sortedMonths[sortedMonths.length - 1];
            const prevV = monthTotals[prevM] || 0;
            const currV = monthTotals[currM] || 0;
            const diff = currV - prevV;
            const pct = prevV > 0 ? Math.round((diff / prevV) * 100) : (currV > 0 ? 100 : 0);
            if (diff > 0) return { cls: 'is-up', html: `<i class="fa-solid fa-arrow-trend-up"></i> +${pct}%` };
            if (diff < 0) return { cls: 'is-down', html: `<i class="fa-solid fa-arrow-trend-down"></i> ${pct}%` };
            return { cls: 'is-flat', html: 'Stabil 0%' };
        }
        // Single populated month: show real sanggahan reduction delta
        if (cSgh > 0) {
            return { cls: 'is-down', html: `-${cSgh.toLocaleString('id-ID')} sgh` };
        }
        return { cls: 'is-flat', html: cAll > 0 ? '0 sanggahan' : 'Nihil' };
    }

    function renderCategoryDonutChart(sortedCats, counts, totalCount, activeKatFilter) {
        const canvas = document.getElementById('chartCategoryDonut');
        const centerNum = document.getElementById('categoryDonutCenterTotal');
        const centerSub = document.getElementById('categoryDonutCenterSub');
        if (!canvas || typeof Chart === 'undefined') return;

        if (centerNum) centerNum.textContent = totalCount.toLocaleString('id-ID');
        if (centerSub) {
            if (activeKatFilter) {
                const matched = sortedCats.find(c => c.keys.some(k => activeKatFilter === k));
                centerSub.textContent = matched ? matched.label : 'Terfilter';
            } else {
                centerSub.textContent = 'Total tiket';
            }
        }

        if (typeof destroyChart === 'function') destroyChart('categoryDonut');
        const tk = getMataTokens();
        const nonZeroCats = sortedCats.filter(c => (counts[c.id] || 0) > 0);
        const labels = nonZeroCats.length > 0 ? nonZeroCats.map(c => c.label) : ['Tidak ada data'];
        const values = nonZeroCats.length > 0 ? nonZeroCats.map(c => counts[c.id] || 0) : [1];
        const colors = nonZeroCats.length > 0
            ? nonZeroCats.map((c, idx) => getCategoryAccentMeta(c.raw, idx).color)
            : [tk.track];

        activeCharts['categoryDonut'] = new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: colors,
                    borderColor: tk.surface,
                    borderWidth: 3,
                    hoverOffset: 8,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                onClick: function (_evt, elements) {
                    if (!elements || elements.length === 0 || nonZeroCats.length === 0) return;
                    const idx = elements[0].index;
                    const targetCat = nonZeroCats[idx];
                    if (targetCat && typeof filterDashboardByKategori === 'function') {
                        filterDashboardByKategori(targetCat.raw);
                    }
                },
                plugins: {
                    legend: { display: false },
                    datalabels: { display: false },
                    tooltip: {
                        enabled: nonZeroCats.length > 0,
                        callbacks: {
                            label: function (ctx) {
                                const val = ctx.parsed || 0;
                                const pct = totalCount > 0 ? ((val / totalCount) * 100).toFixed(1).replace('.', ',') : '0,0';
                                return ` ${ctx.label}: ${val.toLocaleString('id-ID')} (${pct}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    function renderDashboardHeroAndCategories(data, rawBaseData) {
        const selStatusSgh = document.getElementById('filStatusSanggahan');
        const fStatusSgh = selStatusSgh ? selStatusSgh.value : 'all';
        const fBln = (document.getElementById('filBulan')?.value || '').trim();
        const activeKatFilter = (document.getElementById('filKategoriL')?.value || '').trim().toUpperCase();

        const kickerEl = document.getElementById('dashHeroKicker');
        const elTotal = document.getElementById('kpiTotalBadTiket');
        const badgeRow = document.getElementById('heroBadgeRow');

        if (kickerEl) {
            kickerEl.textContent = fStatusSgh === 'only_sanggahan'
                ? 'Total sanggahan diterima'
                : (fStatusSgh === 'all' ? 'Total temuan awal' : 'Total bad tiket bersih');
        }
        if (elTotal) {
            if (typeof animateCountUp === 'function') animateCountUp(elTotal, data.length);
            else elTotal.textContent = data.length.toLocaleString('id-ID');
        }

        const base = rawBaseData || [];
        let totAll = 0, totSgh = 0, totNet = 0;
        base.forEach(r => {
            totAll++;
            if (typeof isSanggahanDiterima === 'function' && isSanggahanDiterima(r)) totSgh++;
            else totNet++;
        });

        if (badgeRow) {
            badgeRow.innerHTML = `
                <span class="hero-stat-pill is-ok">
                    <i class="fa-solid fa-shield-check" aria-hidden="true"></i>
                    Sanggahan: -${totSgh.toLocaleString('id-ID')}
                </span>
                <span class="hero-stat-pill is-net">
                    <i class="fa-solid fa-ticket" aria-hidden="true"></i>
                    Net bad tiket: ${totNet.toLocaleString('id-ID')}
                </span>
            `;
        }

        const eqEl = document.getElementById('kpiTotalBadTiketPills');
        if (eqEl) {
            eqEl.innerHTML = `<strong>${totAll.toLocaleString('id-ID')}</strong> total temuan dikurangi <strong>${totSgh.toLocaleString('id-ID')}</strong> sanggahan diterima sama dengan <strong>${totNet.toLocaleString('id-ID')}</strong> bad tiket bersih.`;
        }

        // Categories to display
        let categoriesToDisplay = [];
        const dom = typeof currentDomain !== 'undefined' ? currentDomain : 'fixed';
        if (dom === 'fixed') {
            categoriesToDisplay = [
                { id: 'kpiKip', raw: 'KIP TIDAK SESUAI', label: 'KIP tidak sesuai', keys: ['KIP TIDAK SESUAI'] },
                { id: 'kpiMandatory', raw: 'MANDATORY TICKET', label: 'Mandatory ticket', keys: ['MANDATORY TICKET'] },
                { id: 'kpiNoEscalate', raw: 'CASE TIDAK PERLU DIESKALASI', label: 'Case tidak perlu dieskalasi', keys: ['CASE TIDAK PERLU DIESKALASI'] },
                { id: 'kpiSalahTujuan', raw: 'SALAH TUJUAN', label: 'Salah tujuan', keys: ['SALAH TUJUAN'] },
                { id: 'kpiDouble', raw: 'DOUBLE TICKET', label: 'Double ticket', keys: ['DOUBLE TICKET'] },
                { id: 'kpiDummy', raw: 'PENGGUNAAN NOMER DUMMY', label: 'Penggunaan nomer dummy', keys: ['PENGGUNAAN NOMER DUMMY', 'NOMER DUMMY'] }
            ];
        } else {
            const recs = typeof allRecords !== 'undefined' ? allRecords : [];
            const distinctL = [...new Set(recs.map(r => r[11]).filter(x => x && String(x).trim() !== ''))].sort();
            categoriesToDisplay = distinctL.map((cName, idx) => ({
                id: 'kpiMobile_' + idx,
                raw: cName,
                label: typeof formatCategoryDisplay === 'function' ? formatCategoryDisplay(cName) : cName,
                keys: [cName.toUpperCase()]
            }));
        }

        const counts = {}, catAllCounts = {}, catSghCounts = {}, catNetCounts = {};
        categoriesToDisplay.forEach(c => {
            counts[c.id] = 0; catAllCounts[c.id] = 0; catSghCounts[c.id] = 0; catNetCounts[c.id] = 0;
        });

        base.forEach(row => {
            const valL = String(row[11] || '').toUpperCase().trim();
            for (let i = 0; i < categoriesToDisplay.length; i++) {
                const c = categoriesToDisplay[i];
                if (c.keys.some(k => valL === k || valL.includes(k))) {
                    catAllCounts[c.id]++;
                    if (typeof isSanggahanDiterima === 'function' && isSanggahanDiterima(row)) catSghCounts[c.id]++;
                    else catNetCounts[c.id]++;
                    break;
                }
            }
        });

        const unitCounts = {}, dayCounts = {}, uniqueAgents = new Set();
        data.forEach(row => {
            const valL = String(row[11] || '').toUpperCase().trim();
            for (let i = 0; i < categoriesToDisplay.length; i++) {
                const c = categoriesToDisplay[i];
                if (c.keys.some(k => valL === k || valL.includes(k))) {
                    counts[c.id]++;
                    break;
                }
            }
            const u = String(row[9] || '').trim();
            if (u) unitCounts[u] = (unitCounts[u] || 0) + 1;
            const d = parseInt(row[0], 10);
            const m = String(row[1] || '').trim();
            if (!isNaN(d)) {
                const dk = m ? `${d} ${m}` : `tanggal ${d}`;
                dayCounts[dk] = (dayCounts[dk] || 0) + 1;
            }
            const ag = String(row[6] || '').trim();
            if (ag) uniqueAgents.add(ag);
        });

        const findingEl = document.getElementById('dashHeroFinding');
        if (findingEl) {
            if (data.length === 0) {
                findingEl.textContent = 'Tidak ada temuan yang cocok dengan filter yang sedang diterapkan.';
            } else {
                const topCat = [...categoriesToDisplay].sort((a, b) => counts[b.id] - counts[a.id])[0];
                const topUnitEntry = Object.entries(unitCounts).sort((a, b) => b[1] - a[1])[0];
                const topDayEntry = Object.entries(dayCounts).sort((a, b) => b[1] - a[1])[0];
                const parts = [];
                if (topCat && counts[topCat.id] > 0) {
                    const pct = ((counts[topCat.id] / data.length) * 100).toFixed(1).replace('.', ',');
                    parts.push(`Mayoritas dari ${topCat.label} (${counts[topCat.id].toLocaleString('id-ID')} tiket / ${pct}%)`);
                }
                if (topUnitEntry) {
                    parts.push(`tertinggi di ${topUnitEntry[0]} (${topUnitEntry[1].toLocaleString('id-ID')} tiket)`);
                }
                const tail = topDayEntry ? `, puncak pada ${topDayEntry[0]} (${topDayEntry[1].toLocaleString('id-ID')} tiket)` : '';
                findingEl.textContent = `${parts.join(', ')}${tail}, melibatkan ${uniqueAgents.size.toLocaleString('id-ID')} agen.`;
            }
        }

        const totalCount = data.length;
        const sortedCats = [...categoriesToDisplay].sort((a, b) => counts[b.id] - counts[a.id]);
        const maxCatCount = sortedCats.length > 0 ? Math.max(...sortedCats.map(c => counts[c.id]), 1) : 1;
        const esc = typeof escapeHtml === 'function' ? escapeHtml : (s => String(s || ''));
        const escAttr = typeof escapeJsAttr === 'function' ? escapeJsAttr : (s => String(s || ''));

        // Render 6 KPI Category Cards (Icon Box + Number + % + Trend Chip + Mini Sparkline)
        const kpiCardsEl = document.getElementById('dashboardCategoryKpiCards');
        if (kpiCardsEl) {
            kpiCardsEl.innerHTML = sortedCats.map((c, idx) => {
                const val = counts[c.id] || 0;
                const cAll = catAllCounts[c.id] || 0;
                const cSgh = catSghCounts[c.id] || 0;
                const cNet = catNetCounts[c.id] || 0;
                const pctOfTotal = totalCount > 0 ? ((val / totalCount) * 100).toFixed(1).replace('.', ',') : '0,0';
                const isZero = val === 0;
                const isActive = activeKatFilter !== '' && c.keys.some(k => activeKatFilter === k);
                const meta = getCategoryAccentMeta(c.raw, idx);
                const series = buildCategoryDailySeries(data, c.keys, fBln);
                const sparkSvg = buildMiniSparklineSvg(series, meta.color);
                const trend = computeCategoryTrendBadge(c.keys, rawBaseData, fStatusSgh, cAll, cSgh, cNet);

                return `
                    <button type="button"
                        class="mata-kpi-card${isZero ? ' is-zero' : ''}${isActive ? ' is-active' : ''}"
                        style="--cat-accent:${meta.color}; --cat-tint:${meta.tint};"
                        onclick="filterDashboardByKategori('${escAttr(c.raw)}')"
                        aria-pressed="${isActive ? 'true' : 'false'}">
                        <div class="mata-kpi-head">
                            <span class="mata-kpi-icon-box" aria-hidden="true">
                                <i class="fa-solid ${meta.icon}"></i>
                            </span>
                            <span class="mata-kpi-label" title="${esc(c.label)}">${esc(c.label)}</span>
                        </div>
                        <div class="mata-kpi-body">
                            <span class="mata-kpi-val">${val.toLocaleString('id-ID')}</span>
                            ${sparkSvg}
                        </div>
                        <div class="mata-kpi-foot">
                            <span class="mata-kpi-share">${pctOfTotal}% porsi</span>
                            <span class="mata-trend-chip ${trend.cls}">${trend.html}</span>
                        </div>
                    </button>
                `;
            }).join('');
        }

        // Render Colored Progress Bars List + Interactive Donut Chart
        const rankListEl = document.getElementById('dashboardCategoryCardsContainer');
        if (rankListEl) {
            rankListEl.innerHTML = sortedCats.map((c, idx) => {
                const val = counts[c.id] || 0;
                const cAll = catAllCounts[c.id] || 0;
                const cSgh = catSghCounts[c.id] || 0;
                const cNet = catNetCounts[c.id] || 0;
                const pctOfTotal = totalCount > 0 ? ((val / totalCount) * 100).toFixed(1).replace('.', ',') : '0,0';
                const barWidth = val > 0 ? Math.max((val / maxCatCount) * 100, 2) : 0;
                const isZero = val === 0;
                const isActive = activeKatFilter !== '' && c.keys.some(k => activeKatFilter === k);
                const meta = getCategoryAccentMeta(c.raw, idx);

                let sghSub = '';
                if (cSgh > 0) {
                    if (fStatusSgh === 'net') {
                        sghSub = `<span class="cmp-cat-sub">All bad tiket: ${cAll.toLocaleString('id-ID')}, <span class="cmp-sub-ok">Sanggahan: -${cSgh.toLocaleString('id-ID')}</span></span>`;
                    } else if (fStatusSgh === 'all') {
                        sghSub = `<span class="cmp-cat-sub">Bersih: ${cNet.toLocaleString('id-ID')}, <span class="cmp-sub-ok">Sanggahan: -${cSgh.toLocaleString('id-ID')}</span></span>`;
                    } else {
                        sghSub = `<span class="cmp-cat-sub">Dari ${cAll.toLocaleString('id-ID')} all bad tiket</span>`;
                    }
                }

                return `
                    <button type="button"
                        class="cat-rank-row${isZero ? ' is-zero' : ''}${isActive ? ' is-active' : ''}"
                        style="--cat-accent:${meta.color}; --cat-tint:${meta.tint};"
                        onclick="filterDashboardByKategori('${escAttr(c.raw)}')"
                        aria-pressed="${isActive ? 'true' : 'false'}">
                        <span class="cat-rank-dot" aria-hidden="true"></span>
                        <span class="cat-rank-label-col">
                            <span class="cat-rank-name" title="${esc(c.label)}">${esc(c.label)}</span>
                            ${sghSub}
                        </span>
                        <span class="cat-rank-bar-wrap" aria-hidden="true">
                            <span class="cat-rank-bar-fill" style="width:${barWidth.toFixed(1)}%;"></span>
                        </span>
                        <span class="cat-rank-metrics">
                            <span class="cat-rank-count">${val.toLocaleString('id-ID')}</span>
                            <span class="cat-rank-pct">${pctOfTotal}%</span>
                        </span>
                    </button>
                `;
            }).join('');
        }

        renderCategoryDonutChart(sortedCats, counts, totalCount, activeKatFilter);
    }

    global.renderDashboardHeroAndCategories = renderDashboardHeroAndCategories;
})(window);
