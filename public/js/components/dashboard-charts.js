/**
 * MATA Trend Charts Component:
 * - Unit Accent Palette Horizontal/Monthly Chart
 * - Smooth Daily Area Chart with Translucent Gradient Fill, Thin Grid & Chip Legend
 * - Active Category Area Lines & Dual Month Comparison
 */
(function (global) {
    'use strict';

    global.dashDailyChartMode = global.dashDailyChartMode || 'area_net'; // 'area_net' (Komposisi Harian Stacked) | 'area_unit' (Per Unit Area)
    global.dashMonthlyChartMode = global.dashMonthlyChartMode || 'unit_cards'; // 'unit_cards' (Grafik masing-masing unit) | 'multi_line' (Gabungan multi-garis)

    const MONTH_KEYS = ["JANUARI", "FEBRUARI", "MARET", "APRIL", "MEI", "JUNI", "JULI", "AGUSTUS", "SEPTEMBER", "OKTOBER", "NOVEMBER", "DESEMBER"];
    const MONTH_LABELS = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
    const MONTH_SHORT = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
    const ALLOWED_UNITS = ["CC SEMARANG", "CC BANDUNG", "ECARE SEMARANG", "ECARE BANDUNG"];

    function normalizeValidUnitName(rawUnit) {
        const norm = String(rawUnit || '').trim().toUpperCase();
        return ALLOWED_UNITS.indexOf(norm) !== -1 ? norm : '';
    }

    function fmtIdInt(v) {
        return Math.round(Number(v) || 0).toLocaleString('id-ID');
    }

    function fmtIdDec(v) {
        return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 }).format(Number(v) || 0);
    }

    function scrollToTrendSection(sectionId, btnEl, navContainerId) {
        const el = document.getElementById(sectionId);
        if (!el) return;
        const containerSel = navContainerId ? `#${navContainerId} .trend-nav-chip` : (btnEl && btnEl.closest('.trend-nav-chips') ? null : '#trendNavChips .trend-nav-chip');
        const chips = containerSel
            ? document.querySelectorAll(containerSel)
            : (btnEl && btnEl.closest('.trend-nav-chips') ? btnEl.closest('.trend-nav-chips').querySelectorAll('.trend-nav-chip') : []);
        chips.forEach(c => c.classList.remove('is-active'));
        if (btnEl) btnEl.classList.add('is-active');
        const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        el.scrollIntoView({ behavior: prefersReduced ? 'auto' : 'smooth', block: 'start' });
    }

    function observeChipNav(containerId, sectionIds) {
        const container = document.getElementById(containerId);
        if (!container || container.getAttribute('data-observed') === '1') return;
        const targets = sectionIds.map(id => document.getElementById(id)).filter(Boolean);
        if (targets.length === 0) return;
        container.setAttribute('data-observed', '1');

        const setActiveChip = (id) => {
            container.querySelectorAll('.trend-nav-chip').forEach(btn => {
                btn.classList.toggle('is-active', btn.getAttribute('data-trend-target') === id);
            });
        };

        if (typeof IntersectionObserver !== 'undefined') {
            const ratioMap = {};
            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    ratioMap[entry.target.id] = entry.isIntersecting ? entry.intersectionRatio : 0;
                });
                let bestId = '';
                let bestRatio = 0;
                Object.keys(ratioMap).forEach(id => {
                    if (ratioMap[id] > bestRatio) {
                        bestRatio = ratioMap[id];
                        bestId = id;
                    }
                });
                if (bestId) setActiveChip(bestId);
            }, { threshold: [0.12, 0.35, 0.65], rootMargin: '-80px 0px -25% 0px' });
            targets.forEach(t => io.observe(t));
        }
    }

    function initTrendSectionObserver() {
        observeChipNav('trendNavChips', ['monthlySection', 'dailySection', 'vsComparisonSection']);
    }

    function initAdvSectionObserver() {
        observeChipNav('advNavChips', ['categoryTrendSection', 'spvTlSummarySection', 'spvVsSection', 'tlVsSection']);
    }

    function initBdSectionObserver() {
        observeChipNav('bdPriorityNavChips', ['bdCatDistSection', 'bdTopKipSection']);
    }

    function createVerticalGradient(ctx, chartArea, hexColor, topAlpha, bottomAlpha) {
        if (!chartArea) return hexToRgba(hexColor, topAlpha);
        const grad = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
        grad.addColorStop(0, hexToRgba(hexColor, topAlpha));
        grad.addColorStop(1, hexToRgba(hexColor, bottomAlpha));
        return grad;
    }

    function setDashDailyChartMode(mode) {
        global.dashDailyChartMode = (mode === 'area_unit') ? 'area_unit' : 'area_net';
        const btnNet = document.getElementById('btnDailyModeNet');
        const btnUnit = document.getElementById('btnDailyModeUnit');
        if (btnNet) btnNet.classList.toggle('is-active', global.dashDailyChartMode === 'area_net');
        if (btnUnit) btnUnit.classList.toggle('is-active', global.dashDailyChartMode === 'area_unit');
        if (typeof hasSearched !== 'undefined' && hasSearched && typeof filterAndRender === 'function') {
            filterAndRender();
        }
    }

    function setDashMonthlyChartMode(mode) {
        global.dashMonthlyChartMode = (mode === 'multi_line') ? 'multi_line' : 'unit_cards';
        const btnCards = document.getElementById('btnMonthlyModeCards');
        const btnMulti = document.getElementById('btnMonthlyModeMulti');
        if (btnCards) btnCards.classList.toggle('is-active', global.dashMonthlyChartMode === 'unit_cards');
        if (btnMulti) btnMulti.classList.toggle('is-active', global.dashMonthlyChartMode === 'multi_line');
        if (typeof hasSearched !== 'undefined' && hasSearched && typeof filterAndRender === 'function') {
            filterAndRender();
        }
    }

    function destroyMonthlyUnitCharts() {
        if (typeof activeCharts !== 'object' || !activeCharts) return;
        Object.keys(activeCharts).forEach(k => {
            if (k.indexOf('monthly_unit_') === 0) {
                if (typeof destroyChart === 'function') {
                    destroyChart(k);
                } else if (activeCharts[k] && typeof activeCharts[k].destroy === 'function') {
                    activeCharts[k].destroy();
                    delete activeCharts[k];
                }
            }
        });
    }

    function buildMonthlyUnitBreakdown(data) {
        const monthTotals = new Array(12).fill(0);
        const unitMap = {};

        (data || []).forEach(row => {
            const bln = String(row[1] || '').trim().toUpperCase();
            const mIdx = MONTH_KEYS.indexOf(bln);
            if (mIdx === -1) return;

            const unitName = normalizeValidUnitName(row[9]);
            if (!unitName) return;

            monthTotals[mIdx]++;
            if (!unitMap[unitName]) {
                unitMap[unitName] = new Array(12).fill(0);
            }
            unitMap[unitName][mIdx]++;
        });

        const activeIndices = [];
        monthTotals.forEach((total, idx) => {
            if (total > 0) activeIndices.push(idx);
        });

        if (activeIndices.length === 0) {
            return { activeIndices: [], spanMonths: [], units: [] };
        }

        const firstIdx = activeIndices[0];
        const lastIdx = activeIndices[activeIndices.length - 1];
        const spanMonths = [];
        for (let i = firstIdx; i <= lastIdx; i++) {
            spanMonths.push({
                idx: i,
                key: MONTH_KEYS[i],
                label: MONTH_LABELS[i],
                shortLabel: MONTH_SHORT[i],
                total: monthTotals[i]
            });
        }

        const units = Object.entries(unitMap)
            .map(([name, counts]) => {
                const series = spanMonths.map(m => counts[m.idx] || 0);
                const total = series.reduce((a, b) => a + b, 0);
                return { name, series, total };
            })
            .filter(u => u.total > 0)
            .sort((a, b) => b.total - a.total || a.name.localeCompare(b.name));

        return { activeIndices, spanMonths, units };
    }

    function getExtendedUnitColors(tk, basePalette) {
        return [
            ...basePalette,
            tk.maroon,
            tk.accents.pink,
            tk.accents.slate,
            tk.accents.limeText || tk.accents.lime
        ];
    }

    function buildUnitDeltaBadgeHtml(series) {
        if (!series || series.length < 2) {
            return '<span class="mata-trend-chip" style="background:var(--cmp-flat-bg);color:var(--cmp-flat-fg);">&#9679; Stabil</span>';
        }
        const curr = series[series.length - 1];
        const prev = series[series.length - 2];
        const diff = curr - prev;
        if (prev === 0 && curr === 0) {
            return '<span class="mata-trend-chip" style="background:var(--cmp-flat-bg);color:var(--cmp-flat-fg);">&#9679; 0%</span>';
        }
        if (diff === 0) {
            return '<span class="mata-trend-chip" style="background:var(--cmp-flat-bg);color:var(--cmp-flat-fg);">&#9679; Stabil</span>';
        }
        const pct = prev > 0 ? Math.round((Math.abs(diff) / prev) * 100) : 100;
        if (diff < 0) {
            return `<span class="mata-trend-chip" style="background:var(--cmp-down-bg);color:var(--cmp-down-fg);">&#9660; Improve ${pct}%</span>`;
        }
        return `<span class="mata-trend-chip" style="background:var(--cmp-up-bg);color:var(--cmp-up-fg);">&#9650; Not improve +${pct}%</span>`;
    }

    function renderMonthlyOrUnitChart(data) {
        if (typeof destroyChart === 'function') destroyChart('monthly');
        destroyMonthlyUnitCharts();

        const canvas = document.getElementById('chartMonthly');
        const canvasWrap = document.getElementById('monthlyChartCanvasWrap');
        const unitGrid = document.getElementById('monthlyUnitGrid');
        const modeToggle = document.getElementById('monthlyUnitModeToggle');
        const inlineKey = document.getElementById('monthlyInlineKey');
        if (!canvas || typeof Chart === 'undefined') return;

        const tk = getMataTokens();
        const colors = getExtendedUnitColors(tk, getUnitAccentPalette());
        const breakdown = buildMonthlyUnitBreakdown(data);
        const { activeIndices, spanMonths, units } = breakdown;

        const titleEl = document.getElementById('monthlyChartTitle');
        const subEl = document.getElementById('monthlyChartSub');

        if (activeIndices.length <= 1) {
            if (modeToggle) modeToggle.classList.add('d-none');
            if (inlineKey) { inlineKey.classList.add('d-none'); inlineKey.innerHTML = ''; }
            if (unitGrid) { unitGrid.classList.add('d-none'); unitGrid.innerHTML = ''; }
            if (canvasWrap) canvasWrap.classList.remove('d-none');

            const singleLabel = activeIndices.length === 1 ? MONTH_LABELS[activeIndices[0]] : 'periode terpilih';
            if (titleEl) titleEl.textContent = `Sebaran bad tiket per unit pada ${singleLabel}`;

            const unitCounts = {};
            data.forEach(row => {
                const u = normalizeValidUnitName(row[9]);
                if (u) unitCounts[u] = (unitCounts[u] || 0) + 1;
            });
            const sortedUnits = Object.entries(unitCounts).sort((a, b) => b[1] - a[1]);
            const values = sortedUnits.map(x => x[1]);
            const avgUnit = values.length > 0 ? values.reduce((a, b) => a + b, 0) / values.length : 0;
            const maxUnit = Math.max(...values, 0);

            if (subEl) {
                subEl.textContent = activeIndices.length === 1
                    ? `Data terisi pada ${singleLabel} dengan rata-rata ${fmtIdDec(avgUnit)} tiket per unit`
                    : 'Belum ada data untuk ditampilkan';
            }

            activeCharts['monthly'] = new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: sortedUnits.map(x => x[0]),
                    datasets: [{
                        label: 'Bad tiket',
                        data: values,
                        backgroundColor: tk.maroon,
                        borderRadius: 6,
                        borderSkipped: false,
                        maxBarThickness: 28
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: { right: 56, top: 18 } },
                    plugins: {
                        legend: { display: false },
                        mataAverageLine: {
                            value: avgUnit,
                            label: `Rata-rata ${fmtIdDec(avgUnit)}`,
                            color: tk.avg
                        },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => ` ${ctx.dataset.label}: ${fmtIdInt(ctx.parsed.x)} tiket`
                            }
                        },
                        datalabels: {
                            display: true,
                            anchor: 'end',
                            align: 'right',
                            offset: 6,
                            color: tk.ink,
                            font: { family: tk.font, weight: '700', size: 11.5 },
                            formatter: (v) => fmtIdInt(v)
                        }
                    },
                    scales: {
                        x: {
                            suggestedMax: maxUnit > 0 ? Math.ceil(maxUnit * 1.15) : 10,
                            ticks: {
                                color: tk.muted,
                                font: { family: tk.font, size: 11 },
                                precision: 0,
                                callback: (v) => fmtIdInt(v)
                            },
                            grid: { color: tk.grid, drawBorder: false },
                            border: { display: false },
                            beginAtZero: true
                        },
                        y: {
                            ticks: { color: tk.ink, font: { family: tk.font, size: 11.5, weight: '600' } },
                            grid: { display: false },
                            border: { display: false }
                        }
                    }
                }
            });
            return;
        }

        const firstMonthLabel = spanMonths[0].label;
        const lastMonthLabel = spanMonths[spanMonths.length - 1].label;
        const esc = typeof escapeHtml === 'function' ? escapeHtml : (s => String(s || ''));

        if (modeToggle) {
            modeToggle.classList.toggle('d-none', units.length <= 1);
        }
        const btnCards = document.getElementById('btnMonthlyModeCards');
        const btnMulti = document.getElementById('btnMonthlyModeMulti');
        if (btnCards) btnCards.classList.toggle('is-active', global.dashMonthlyChartMode !== 'multi_line');
        if (btnMulti) btnMulti.classList.toggle('is-active', global.dashMonthlyChartMode === 'multi_line');

        // Default multi-month mode: individual monthly trend card per unit (Januari -> terbaru)
        if (global.dashMonthlyChartMode !== 'multi_line' && unitGrid) {
            if (canvasWrap) canvasWrap.classList.add('d-none');
            if (inlineKey) { inlineKey.classList.add('d-none'); inlineKey.innerHTML = ''; }
            unitGrid.classList.remove('d-none');
            unitGrid.classList.toggle('is-single', units.length === 1);

            if (titleEl) {
                titleEl.textContent = units.length === 1
                    ? `Tren bad tiket bulanan ${units[0].name} (${firstMonthLabel} \u2013 ${lastMonthLabel})`
                    : `Tren bad tiket bulanan per unit (${firstMonthLabel} \u2013 ${lastMonthLabel})`;
            }
            if (subEl) {
                const totalTickets = units.reduce((acc, u) => acc + u.total, 0);
                subEl.textContent = `Menampilkan grafik masing-masing unit (${units.length} unit, total ${fmtIdInt(totalTickets)} tiket) dari ${firstMonthLabel} hingga ${lastMonthLabel}`;
            }

            unitGrid.innerHTML = units.map((unit, idx) => {
                const col = colors[idx % colors.length];
                const avgVal = unit.series.reduce((a, b) => a + b, 0) / unit.series.length;
                const peakVal = Math.max(...unit.series, 0);
                const peakIdx = unit.series.indexOf(peakVal);
                const peakMonth = spanMonths[peakIdx] ? spanMonths[peakIdx].shortLabel : '-';
                const deltaHtml = buildUnitDeltaBadgeHtml(unit.series);
                return `
                    <article class="monthly-unit-card" data-unit-name="${esc(unit.name)}">
                        <div class="monthly-unit-head">
                            <div>
                                <div class="monthly-unit-title-row">
                                    <span class="monthly-unit-dot" style="background:${col};"></span>
                                    <h4 class="monthly-unit-name">${esc(unit.name)}</h4>
                                </div>
                                <div class="monthly-unit-sub">Rata-rata ${fmtIdDec(avgVal)}/bulan &middot; Puncak ${esc(peakMonth)} (${fmtIdInt(peakVal)})</div>
                            </div>
                            <div class="monthly-unit-badges">
                                <span class="monthly-unit-total-pill">${fmtIdInt(unit.total)} tiket</span>
                                ${deltaHtml}
                            </div>
                        </div>
                        <div class="monthly-unit-canvas-wrap">
                            <canvas id="chartMonthlyUnit_${idx}"></canvas>
                        </div>
                    </article>
                `;
            }).join('');

            units.forEach((unit, idx) => {
                const uCanvas = document.getElementById(`chartMonthlyUnit_${idx}`);
                if (!uCanvas) return;
                const col = colors[idx % colors.length];
                const avgVal = unit.series.reduce((a, b) => a + b, 0) / unit.series.length;
                const maxVal = Math.max(...unit.series, 1);

                activeCharts[`monthly_unit_${idx}`] = new Chart(uCanvas, {
                    type: 'line',
                    data: {
                        labels: spanMonths.map(m => m.shortLabel),
                        datasets: [{
                            label: unit.name,
                            data: unit.series,
                            borderColor: col,
                            backgroundColor: (ctx) => createVerticalGradient(ctx.chart.ctx, ctx.chart.chartArea, col, 0.25, 0.02),
                            fill: true,
                            tension: 0.35,
                            borderWidth: 2.3,
                            pointRadius: 3.5,
                            pointHoverRadius: 5.5,
                            pointBackgroundColor: col,
                            pointBorderColor: tk.surface,
                            pointBorderWidth: 1.5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        layout: { padding: { top: 24, right: 20, left: 4 } },
                        plugins: {
                            legend: { display: false },
                            mataAverageLine: {
                                value: avgVal,
                                label: `Rata-rata ${fmtIdDec(avgVal)}`,
                                color: tk.avg
                            },
                            tooltip: {
                                callbacks: {
                                    title: (items) => {
                                        const i = items[0] ? items[0].dataIndex : 0;
                                        return spanMonths[i] ? spanMonths[i].label : '';
                                    },
                                    label: (ctx) => ` ${unit.name}: ${fmtIdInt(ctx.parsed.y)} tiket`
                                }
                            },
                            datalabels: {
                                display: true,
                                anchor: 'end',
                                align: 'top',
                                offset: 3,
                                color: tk.ink,
                                font: { family: tk.font, weight: '700', size: 10.5 },
                                formatter: (v) => fmtIdInt(v)
                            }
                        },
                        scales: {
                            y: {
                                suggestedMax: Math.ceil(maxVal * 1.24),
                                ticks: {
                                    color: tk.muted,
                                    font: { family: tk.font, size: 10 },
                                    precision: 0,
                                    maxTicksLimit: 5,
                                    callback: (v) => fmtIdInt(v)
                                },
                                grid: { color: tk.grid, drawBorder: false },
                                border: { display: false },
                                beginAtZero: true
                            },
                            x: {
                                ticks: { color: tk.ink, font: { family: tk.font, size: 10.5, weight: '600' } },
                                grid: { display: false },
                                border: { display: false }
                            }
                        }
                    }
                });
            });
            return;
        }

        // Combined multi-line chart per unit on single canvas
        if (unitGrid) { unitGrid.classList.add('d-none'); unitGrid.innerHTML = ''; }
        if (canvasWrap) canvasWrap.classList.remove('d-none');

        if (titleEl) {
            titleEl.textContent = units.length > 1
                ? `Perbandingan tren bulanan antarunit (${firstMonthLabel} \u2013 ${lastMonthLabel})`
                : 'Tren bad tiket bulanan';
        }
        const totalSeries = spanMonths.map(m => m.total);
        const avgMonthly = totalSeries.reduce((a, b) => a + b, 0) / totalSeries.length;
        if (subEl) {
            subEl.textContent = `Menampilkan ${spanMonths.length} bulan (${firstMonthLabel} \u2013 ${lastMonthLabel}) lintas ${units.length} unit, rata-rata total ${fmtIdDec(avgMonthly)} tiket/bulan`;
        }

        const datasets = units.map((unit, idx) => {
            const col = colors[idx % colors.length];
            return {
                label: unit.name,
                data: unit.series,
                borderColor: col,
                backgroundColor: (ctx) => createVerticalGradient(ctx.chart.ctx, ctx.chart.chartArea, col, idx === 0 ? 0.20 : 0.08, 0.01),
                fill: idx === 0,
                tension: 0.35,
                borderWidth: 2.4,
                pointRadius: 3.5,
                pointHoverRadius: 6,
                pointBackgroundColor: col,
                pointBorderColor: tk.surface,
                pointBorderWidth: 1.5
            };
        });

        if (inlineKey) {
            inlineKey.classList.remove('d-none');
            inlineKey.innerHTML = units.map((unit, idx) => {
                const col = colors[idx % colors.length];
                return `<button type="button" class="dash-key-item" data-unit-ds-idx="${idx}" style="cursor:pointer;"><span class="dash-key-swatch" style="background:${col};"></span> ${esc(unit.name)} <strong class="tabular">(${fmtIdInt(unit.total)})</strong></button>`;
            }).join('');
        }

        const chartInst = new Chart(canvas, {
            type: 'line',
            data: {
                labels: spanMonths.map(m => m.label),
                datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                layout: { padding: { top: 22, right: 14 } },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ` ${ctx.dataset.label}: ${fmtIdInt(ctx.parsed.y)} tiket`
                        }
                    },
                    datalabels: {
                        display: (ctx) => units.length === 1 || ctx.datasetIndex === 0,
                        anchor: 'end',
                        align: 'top',
                        offset: 3,
                        color: tk.ink,
                        font: { family: tk.font, weight: '700', size: 11 },
                        formatter: (v) => fmtIdInt(v)
                    }
                },
                scales: {
                    y: {
                        ticks: {
                            color: tk.muted,
                            font: { family: tk.font, size: 11 },
                            precision: 0,
                            callback: (v) => fmtIdInt(v)
                        },
                        grid: { color: tk.grid, drawBorder: false },
                        border: { display: false },
                        beginAtZero: true
                    },
                    x: {
                        ticks: { color: tk.ink, font: { family: tk.font, size: 11.5, weight: '600' } },
                        grid: { display: false },
                        border: { display: false }
                    }
                }
            }
        });

        activeCharts['monthly'] = chartInst;

        if (inlineKey) {
            inlineKey.querySelectorAll('[data-unit-ds-idx]').forEach(btn => {
                btn.addEventListener('click', function () {
                    const dsIdx = parseInt(this.getAttribute('data-unit-ds-idx'), 10);
                    const vis = chartInst.isDatasetVisible(dsIdx);
                    chartInst.setDatasetVisibility(dsIdx, !vis);
                    chartInst.update();
                    this.style.opacity = vis ? '0.45' : '1';
                });
            });
        }
    }

    function renderDailySmoothAreaChart(data, rawBaseData, timelineSlots, isAllMonths, fBln, fStatusSgh) {
        if (typeof destroyChart === 'function') destroyChart('unitCategory');
        const canvas = document.getElementById('chartUnitCategory');
        const keyContainer = document.getElementById('dailyInlineKey');
        if (!canvas || typeof Chart === 'undefined') return;

        const tk = getMataTokens();
        const palette = getUnitAccentPalette();
        const subFilterL = (document.getElementById('filGraphKolomL')?.value || '').trim().toUpperCase();
        let baseForDaily = (rawBaseData && rawBaseData.length > 0) ? rawBaseData : data;
        if (subFilterL !== '') {
            baseForDaily = baseForDaily.filter(row => String(row[11]).trim().toUpperCase() === subFilterL);
        }

        const countsNet = {}, countsSgh = {}, countsAll = {};
        const unitMap = {};
        timelineSlots.forEach(s => {
            countsNet[s.key] = 0; countsSgh[s.key] = 0; countsAll[s.key] = 0;
        });

        baseForDaily.forEach(row => {
            const rTgl = parseInt(row[0], 10);
            const rBln = String(row[1] || '').trim().toUpperCase();
            const key = isAllMonths ? (rBln + '_' + rTgl) : (fBln.toUpperCase() + '_' + rTgl);
            if (countsAll[key] === undefined) return;
            const isSgh = typeof isSanggahanDiterima === 'function' && isSanggahanDiterima(row);
            countsAll[key]++;
            if (isSgh) countsSgh[key]++;
            else countsNet[key]++;

            const includeInActive = (fStatusSgh === 'all') || (fStatusSgh === 'net' && !isSgh) || (fStatusSgh === 'only_sanggahan' && isSgh);
            if (includeInActive) {
                const unit = normalizeValidUnitName(row[9]);
                if (unit) {
                    if (!unitMap[unit]) {
                        unitMap[unit] = { total: 0, slots: {} };
                        timelineSlots.forEach(s => { unitMap[unit].slots[s.key] = 0; });
                    }
                    unitMap[unit].total++;
                    unitMap[unit].slots[key]++;
                }
            }
        });

        const netSeries = timelineSlots.map(s => countsNet[s.key]);
        const sghSeries = timelineSlots.map(s => countsSgh[s.key]);
        const allSeries = timelineSlots.map(s => countsAll[s.key]);
        const activeSeries = fStatusSgh === 'only_sanggahan' ? sghSeries : (fStatusSgh === 'net' ? netSeries : allSeries);
        const avgDaily = activeSeries.length > 0 ? activeSeries.reduce((a, b) => a + b, 0) / activeSeries.length : 0;
        const avgText = fmtIdDec(avgDaily);

        const totalAll = allSeries.reduce((a, b) => a + b, 0);
        const totalNet = netSeries.reduce((a, b) => a + b, 0);
        const totalSgh = sghSeries.reduce((a, b) => a + b, 0);
        const sghPct = totalAll > 0 ? fmtIdDec((totalSgh / totalAll) * 100) : '0,0';

        let datasets = [];
        let chartType = 'bar';
        let isStacked = false;
        const sortedUnits = Object.entries(unitMap).sort((a, b) => b[1].total - a[1].total).slice(0, 6);
        const esc = typeof escapeHtml === 'function' ? escapeHtml : (s => String(s || ''));

        if (global.dashDailyChartMode === 'area_unit' && sortedUnits.length > 0) {
            chartType = 'line';
            isStacked = false;
            datasets = sortedUnits.map(([unitName, info], idx) => {
                const col = palette[idx % palette.length];
                return {
                    label: unitName,
                    data: timelineSlots.map(s => info.slots[s.key] || 0),
                    borderColor: col,
                    backgroundColor: (ctx) => createVerticalGradient(ctx.chart.ctx, ctx.chart.chartArea, col, idx === 0 ? 0.24 : 0.14, 0.01),
                    fill: true,
                    tension: 0.36,
                    borderWidth: 2.2,
                    pointRadius: 2.5,
                    pointHoverRadius: 5,
                    pointBackgroundColor: col,
                    pointBorderColor: tk.surface,
                    pointBorderWidth: 1.5
                };
            });
            if (keyContainer) {
                keyContainer.innerHTML = sortedUnits.map(([unitName, info], idx) => {
                    const col = palette[idx % palette.length];
                    return `<span class="dash-key-item"><span class="dash-key-swatch" style="background:${col};"></span> ${esc(unitName)} <strong class="tabular">(${fmtIdInt(info.total)})</strong></span>`;
                }).join('') + `<span class="dash-key-item"><span class="dash-key-swatch is-avg"></span> Rata-rata: <strong class="tabular">${avgText}/hari</strong></span>`;
            }
        } else {
            chartType = 'bar';
            if (fStatusSgh === 'only_sanggahan') {
                isStacked = false;
                datasets = [{
                    label: 'Sanggahan diterima',
                    data: sghSeries,
                    backgroundColor: tk.accents.teal,
                    borderRadius: { topLeft: 4, topRight: 4 },
                    borderSkipped: false,
                    maxBarThickness: 26
                }];
                if (keyContainer) {
                    keyContainer.innerHTML = `
                        <span class="dash-key-item"><span class="dash-key-swatch is-ok"></span> Sanggahan diterima: <strong class="tabular">${fmtIdInt(totalSgh)}</strong></span>
                        <span class="dash-key-item"><span class="dash-key-swatch is-avg"></span> Rata-rata: <strong class="tabular">${avgText}/hari</strong></span>
                    `;
                }
            } else {
                isStacked = true;
                datasets = [
                    {
                        label: 'Bad tiket bersih',
                        data: netSeries,
                        backgroundColor: tk.maroon,
                        borderRadius: (ctx) => (sghSeries[ctx.dataIndex] || 0) === 0 ? { topLeft: 4, topRight: 4 } : 0,
                        borderSkipped: false,
                        maxBarThickness: 26,
                        stack: 'dailyStack'
                    },
                    {
                        label: 'Sanggahan diterima',
                        data: sghSeries,
                        backgroundColor: tk.accents.teal,
                        borderRadius: { topLeft: 4, topRight: 4 },
                        borderSkipped: false,
                        maxBarThickness: 26,
                        stack: 'dailyStack'
                    }
                ];
                if (keyContainer) {
                    keyContainer.innerHTML = `
                        <span class="dash-key-item"><span class="dash-key-swatch" style="background:${tk.ink};"></span> Total: <strong class="tabular">${fmtIdInt(totalAll)}</strong></span>
                        <span class="dash-key-item"><span class="dash-key-swatch is-bad"></span> Bad tiket bersih: <strong class="tabular">${fmtIdInt(totalNet)}</strong></span>
                        <span class="dash-key-item"><span class="dash-key-swatch is-ok"></span> Sanggahan diterima: <strong class="tabular">${fmtIdInt(totalSgh)} (${sghPct}%)</strong></span>
                        <span class="dash-key-item"><span class="dash-key-swatch is-avg"></span> Rata-rata: <strong class="tabular">${avgText}/hari</strong></span>
                    `;
                }
            }
        }

        const maxStackVal = Math.max(...allSeries, ...activeSeries, 1);
        const maxDailyIdx = activeSeries.indexOf(Math.max(...activeSeries, 0));

        activeCharts['unitCategory'] = new Chart(canvas, {
            type: chartType,
            data: {
                labels: timelineSlots.map(s => s.label),
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                layout: { padding: { top: 26, right: 12 } },
                plugins: {
                    legend: { display: false },
                    datalabels: {
                        display: function (ctx) {
                            if (chartType !== 'bar') return false;
                            if (ctx.datasetIndex !== datasets.length - 1) return false;
                            const i = ctx.dataIndex;
                            const tot = fStatusSgh === 'only_sanggahan' ? sghSeries[i] : allSeries[i];
                            if (tot <= 0) return false;
                            if (timelineSlots.length > 35) return i === maxDailyIdx;
                            return true;
                        },
                        anchor: 'end',
                        align: 'top',
                        offset: 3,
                        color: (ctx) => ctx.dataIndex === maxDailyIdx ? tk.maroon : tk.ink,
                        font: { family: tk.font, weight: '700', size: 10 },
                        formatter: (_val, ctx) => {
                            const i = ctx.dataIndex;
                            const tot = fStatusSgh === 'only_sanggahan' ? sghSeries[i] : allSeries[i];
                            return tot > 0 ? fmtIdInt(tot) : '';
                        }
                    },
                    mataAverageLine: {
                        value: avgDaily,
                        label: ' ',
                        color: tk.avg
                    },
                    tooltip: {
                        callbacks: {
                            title: function (ctx) {
                                const idx = ctx[0].dataIndex;
                                const s = timelineSlots[idx];
                                return isAllMonths ? `Tanggal ${s.label}` : `Tanggal ${s.tgl} ${fBln}`;
                            },
                            label: (ctx) => ` ${ctx.dataset.label}: ${fmtIdInt(ctx.parsed.y)}`,
                            footer: function (ctx) {
                                const idx = ctx[0].dataIndex;
                                const key = timelineSlots[idx].key;
                                const total = countsAll[key];
                                const net = countsNet[key];
                                const sgh = countsSgh[key];
                                const pct = total > 0 ? fmtIdDec((sgh / total) * 100) : '0,0';
                                return `Total temuan: ${fmtIdInt(total)} tiket\nBad tiket bersih: ${fmtIdInt(net)} tiket\nSanggahan diterima: ${fmtIdInt(sgh)} tiket (${pct}%)`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        stacked: isStacked,
                        suggestedMax: chartType === 'bar' ? Math.ceil(maxStackVal * 1.15) : undefined,
                        ticks: {
                            color: tk.muted,
                            font: { family: tk.font, size: 10.5 },
                            precision: 0,
                            callback: (v) => fmtIdInt(v)
                        },
                        grid: { color: tk.grid, drawBorder: false },
                        border: { display: false },
                        beginAtZero: true
                    },
                    x: {
                        stacked: isStacked,
                        ticks: {
                            color: tk.muted,
                            font: { family: tk.font, size: timelineSlots.length > 40 ? 9.5 : (timelineSlots.length > 22 ? 9.5 : 10.5) },
                            maxRotation: timelineSlots.length > 40 ? 40 : 0,
                            minRotation: 0,
                            autoSkip: timelineSlots.length > 40,
                            maxTicksLimit: timelineSlots.length > 40 ? 25 : 40
                        },
                        grid: { display: false },
                        border: { display: false }
                    }
                }
            }
        });
        initTrendSectionObserver();
    }

    global.setDashDailyChartMode = setDashDailyChartMode;
    global.setDashMonthlyChartMode = setDashMonthlyChartMode;
    global.buildMonthlyUnitBreakdown = buildMonthlyUnitBreakdown;
    global.normalizeValidUnitName = normalizeValidUnitName;
    global.scrollToTrendSection = scrollToTrendSection;
    global.initTrendSectionObserver = initTrendSectionObserver;
    global.initAdvSectionObserver = initAdvSectionObserver;
    global.initBdSectionObserver = initBdSectionObserver;
    global.renderMonthlyOrUnitChart = renderMonthlyOrUnitChart;
    global.renderDailySmoothAreaChart = renderDailySmoothAreaChart;
    global.createVerticalGradient = createVerticalGradient;
})(window);
