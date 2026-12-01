/**
 * Komponen GrafikHarianBandingkan (grafik harian dual stacked skala Y sama + grafik gabungan)
 */
(function (global) {
    'use strict';

    function render(params) {
        const CU = global.CompareUtils;
        const {
            data,
            cmpCurrentChartMetric,
            activeCharts,
            destroyChart,
            getMataTokens
        } = params;

        if (!data) return;
        const tk = typeof getMataTokens === 'function'
            ? getMataTokens()
            : {
                ink: '#1F1419', muted: '#7A6B72', maroon: '#8B1A3A',
                badSolid: '#8B1A3A', compare: '#B9A9B0', okFill: '#0D9488',
                grid: 'rgba(31,20,25,0.07)', tooltipBg: '#1F1419',
                tooltipInk: '#FFFFFF', tooltipMuted: '#E4D5DA',
                accents: { teal: '#0D9488' }
            };

        const {
            dateRange, bulanA, bulanB,
            countsAAll, countsBAll,
            countsASanggahan, countsBSanggahan,
            countsANet, countsBNet,
            totalA_All, totalB_All,
            totalA_Sanggahan, totalB_Sanggahan,
            totalA_Net, totalB_Net
        } = data;

        const titleA = document.getElementById('cmpChartTitleA');
        const titleB = document.getElementById('cmpChartTitleB');
        if (titleA) titleA.textContent = bulanA;
        if (titleB) titleB.textContent = bulanB;

        const sumAEl = document.getElementById('cmpDualSummaryA');
        const sumBEl = document.getElementById('cmpDualSummaryB');
        if (sumAEl) {
            sumAEl.innerHTML = `<strong>${CU.fmtIdInt(totalA_All)}</strong> temuan awal (${CU.fmtIdInt(totalA_Net)} bersih, ${CU.fmtIdInt(totalA_Sanggahan)} sanggahan)`;
        }
        if (sumBEl) {
            sumBEl.innerHTML = `<strong>${CU.fmtIdInt(totalB_All)}</strong> temuan awal (${CU.fmtIdInt(totalB_Net)} bersih, ${CU.fmtIdInt(totalB_Sanggahan)} sanggahan)`;
        }

        const totalsSeriesA = dateRange.map(d => countsAAll[d] || 0);
        const totalsSeriesB = dateRange.map(d => countsBAll[d] || 0);
        const sharedScale = CU.computeSharedYMax(totalsSeriesA, totalsSeriesB);

        const updatePeakCaption = (elId, bulan, otherBulan, totalsSeries) => {
            const el = document.getElementById(elId);
            if (!el) return;
            const maxVal = Math.max(...totalsSeries, 0);
            if (maxVal <= 0) {
                el.textContent = `Belum ada temuan pada ${bulan}. Skala sumbu sama dengan grafik ${otherBulan}.`;
                return;
            }
            const peakIdx = totalsSeries.indexOf(maxVal);
            const peakDate = dateRange[peakIdx] || '-';
            el.textContent = `Puncak ${peakDate} ${bulan} (${CU.fmtIdInt(maxVal)} tiket). Skala sumbu sama dengan grafik ${otherBulan}.`;
        };
        updatePeakCaption('cmpDualCaptionA', bulanA, bulanB, totalsSeriesA);
        updatePeakCaption('cmpDualCaptionB', bulanB, bulanA, totalsSeriesB);

        const buildAvgLinePlugin = (avgVal) => ({
            id: 'cmpAvgLine',
            afterDatasetsDraw(chart) {
                if (!avgVal || avgVal <= 0) return;
                const { ctx, chartArea, scales } = chart;
                if (!chartArea || !scales.y) return;
                const yPos = scales.y.getPixelForValue(avgVal);
                ctx.save();
                ctx.beginPath();
                ctx.setLineDash([4, 4]);
                ctx.lineWidth = 1;
                ctx.strokeStyle = tk.muted;
                ctx.moveTo(chartArea.left, yPos);
                ctx.lineTo(chartArea.right, yPos);
                ctx.stroke();
                ctx.setLineDash([]);
                ctx.fillStyle = tk.muted;
                ctx.font = '600 10.5px "Plus Jakarta Sans", "Poppins", sans-serif';
                ctx.textAlign = 'right';
                ctx.fillText('Rata-rata ' + CU.fmtIdDecimal1(avgVal), chartArea.right, yPos - 6);
                ctx.restore();
            }
        });

        const createStackedTooltip = (blnName, totalsByDay, netMap, sghMap) => ({
            backgroundColor: tk.tooltipBg || '#1F1419',
            titleColor: tk.tooltipInk || '#FFFFFF',
            bodyColor: tk.tooltipInk || '#FFFFFF',
            footerColor: tk.tooltipMuted || '#E4D5DA',
            usePointStyle: true,
            padding: 10,
            callbacks: {
                title: (items) => items && items[0] ? `Tanggal ${items[0].label} ${blnName}` : blnName,
                label: (context) => {
                    const name = context.datasetIndex === 0 ? 'Bad tiket bersih' : 'Sanggahan diterima';
                    return ` ${name}: ${CU.fmtIdInt(context.parsed.y)}`;
                },
                footer: (items) => {
                    if (!items || !items.length) return [];
                    const d = String(items[0].label);
                    const totalAwal = totalsByDay[d] !== undefined ? totalsByDay[d] : 0;
                    const netVal = netMap[d] || 0;
                    const sghVal = sghMap[d] || 0;
                    return [
                        `Total temuan: ${CU.fmtIdInt(totalAwal)} tiket`,
                        `Bad tiket bersih: ${CU.fmtIdInt(netVal)} tiket`,
                        `Sanggahan diterima: ${CU.fmtIdInt(sghVal)} tiket (${CU.fmtIdPct(sghVal, totalAwal)})`
                    ];
                }
            }
        });

        const buildStackedChart = (canvasId, chartKey, blnName, allMap, netMap, sghMap, barColor, avgVal) => {
            const canvas = document.getElementById(canvasId);
            if (!canvas || typeof global.Chart === 'undefined') return;
            destroyChart(chartKey);

            const totalsPerDay = dateRange.map(d => allMap[d] || 0);
            const maxVal = Math.max(...totalsPerDay, 0);
            const peakIdx = maxVal > 0 ? totalsPerDay.indexOf(maxVal) : -1;
            const sghColor = (tk.accents && tk.accents.teal) ? tk.accents.teal : (tk.okFill || '#0D9488');

            canvas.setAttribute(
                'aria-label',
                `Grafik harian ${blnName}: ${CU.fmtIdInt(totalsPerDay.reduce((a, b) => a + b, 0))} temuan awal dalam ${dateRange.length} hari`
            );

            activeCharts[chartKey] = new global.Chart(canvas, {
                type: 'bar',
                plugins: [buildAvgLinePlugin(avgVal)],
                data: {
                    labels: dateRange,
                    datasets: [
                        {
                            label: 'Tetap bad tiket',
                            data: dateRange.map(d => netMap[d] || 0),
                            backgroundColor: barColor,
                            stack: chartKey,
                            maxBarThickness: 20,
                            borderRadius: 2
                        },
                        {
                            label: 'Sanggahan diterima',
                            data: dateRange.map(d => sghMap[d] || 0),
                            backgroundColor: sghColor,
                            stack: chartKey,
                            maxBarThickness: 20,
                            borderRadius: { topLeft: 3, topRight: 3 },
                            borderSkipped: false
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    layout: { padding: { top: 20 } },
                    plugins: {
                        legend: { display: false },
                        tooltip: createStackedTooltip(blnName, allMap, netMap, sghMap),
                        datalabels: {
                            display: (ctx) => {
                                if (ctx.datasetIndex !== 1) return false;
                                const val = totalsPerDay[ctx.dataIndex] || 0;
                                if (val <= 0) return false;
                                const width = (ctx.chart && ctx.chart.width) ? ctx.chart.width : 400;
                                const tooDense = (typeof global.innerWidth === 'number' && global.innerWidth < 768) || width < dateRange.length * 14;
                                if (tooDense) return false;
                                return true;
                            },
                            anchor: 'end',
                            align: 'top',
                            offset: 2,
                            color: (ctx) => (ctx.dataIndex === peakIdx ? tk.maroon : tk.muted),
                            font: (ctx) => ({
                                family: '"Plus Jakarta Sans", "Poppins", sans-serif',
                                size: ctx.dataIndex === peakIdx ? 10 : 9.5,
                                weight: ctx.dataIndex === peakIdx ? '700' : '600'
                            }),
                            formatter: (_v, ctx) => {
                                const total = totalsPerDay[ctx.dataIndex] || 0;
                                return total > 0 ? CU.fmtIdInt(total) : '';
                            }
                        }
                    },
                    scales: {
                        y: {
                            stacked: true,
                            beginAtZero: true,
                            suggestedMax: sharedScale.ySuggestedMax,
                            ticks: {
                                color: tk.muted,
                                font: { family: '"Plus Jakarta Sans", "Poppins", sans-serif', size: 11 },
                                precision: 0
                            },
                            grid: { color: tk.grid, drawBorder: false },
                            border: { display: false }
                        },
                        x: {
                            stacked: true,
                            ticks: {
                                color: tk.muted,
                                font: { family: '"Plus Jakarta Sans", "Poppins", sans-serif', size: 11 },
                                autoSkip: true,
                                maxTicksLimit: 15
                            },
                            grid: { display: false },
                            border: { display: false }
                        }
                    }
                }
            });
        };

        const avgA = dateRange.length > 0 ? totalA_All / dateRange.length : 0;
        const avgB = dateRange.length > 0 ? totalB_All / dateRange.length : 0;

        buildStackedChart('chartCompareRangeA', 'compareRangeA', bulanA, countsAAll, countsANet, countsASanggahan, tk.compare, avgA);
        buildStackedChart('chartCompareRangeB', 'compareRangeB', bulanB, countsBAll, countsBNet, countsBSanggahan, tk.badSolid, avgB);

        // Grafik Gabungan (paired bars per tanggal)
        const canvasCombined = document.getElementById('chartCompareRange');
        if (canvasCombined && typeof global.Chart !== 'undefined') {
            let dataA, dataB, labelMetric, subTitleText;
            const isSghMetric = cmpCurrentChartMetric === 'sanggahan';

            if (cmpCurrentChartMetric === 'all') {
                dataA = dateRange.map(d => countsAAll[d] || 0);
                dataB = dateRange.map(d => countsBAll[d] || 0);
                labelMetric = 'Temuan awal';
                subTitleText = `Perbandingan temuan awal per tanggal antara ${bulanA} dan ${bulanB}.`;
            } else if (isSghMetric) {
                dataA = dateRange.map(d => countsASanggahan[d] || 0);
                dataB = dateRange.map(d => countsBSanggahan[d] || 0);
                labelMetric = 'Sanggahan diterima';
                subTitleText = `Perbandingan sanggahan diterima per tanggal antara ${bulanA} dan ${bulanB}.`;
            } else {
                dataA = dateRange.map(d => countsANet[d] || 0);
                dataB = dateRange.map(d => countsBNet[d] || 0);
                labelMetric = 'Bad tiket bersih';
                subTitleText = `Perbandingan bad tiket bersih per tanggal antara ${bulanA} dan ${bulanB}.`;
            }

            const subTitleEl = document.getElementById('cmpChartSubTitle');
            if (subTitleEl) subTitleEl.textContent = subTitleText;

            const combKeyA = document.getElementById('cmpCombKeyA');
            const combKeyB = document.getElementById('cmpCombKeyB');
            const combSwatchB = document.getElementById('cmpCombSwatchB');
            if (combKeyA) combKeyA.textContent = bulanA;
            if (combKeyB) combKeyB.textContent = bulanB;
            if (combSwatchB) {
                combSwatchB.classList.toggle('is-bad', !isSghMetric);
                combSwatchB.classList.toggle('is-ok', isSghMetric);
            }

            const avgComb = dateRange.length > 0 ? dataB.reduce((s, v) => s + v, 0) / dateRange.length : 0;
            const maxB = Math.max(...dataB, 0);
            const peakBIdx = maxB > 0 ? dataB.indexOf(maxB) : -1;
            const combBColor = isSghMetric ? ((tk.accents && tk.accents.teal) || '#0D9488') : tk.badSolid;

            canvasCombined.setAttribute('aria-label', `Grafik gabungan harian ${bulanA} vs ${bulanB} (${labelMetric})`);

            destroyChart('compareRange');
            activeCharts['compareRange'] = new global.Chart(canvasCombined, {
                type: 'bar',
                plugins: [buildAvgLinePlugin(avgComb)],
                data: {
                    labels: dateRange,
                    datasets: [
                        {
                            label: `${bulanA} (${labelMetric})`,
                            data: dataA,
                            backgroundColor: tk.compare,
                            borderRadius: 3,
                            maxBarThickness: 18
                        },
                        {
                            label: `${bulanB} (${labelMetric})`,
                            data: dataB,
                            backgroundColor: combBColor,
                            borderRadius: 3,
                            maxBarThickness: 18
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    layout: { padding: { top: 20 } },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: tk.tooltipBg || '#1F1419',
                            titleColor: tk.tooltipInk || '#FFFFFF',
                            bodyColor: tk.tooltipInk || '#FFFFFF',
                            usePointStyle: true,
                            callbacks: {
                                title: (items) => items && items[0] ? `Tanggal ${items[0].label}` : '',
                                label: (ctx) => ` ${ctx.dataset.label}: ${CU.fmtIdInt(ctx.parsed.y)} tiket`
                            }
                        },
                        datalabels: {
                            display: (ctx) => ctx.datasetIndex === 1 && ctx.dataIndex === peakBIdx && ctx.dataset.data[ctx.dataIndex] > 0,
                            anchor: 'end',
                            align: 'top',
                            offset: 2,
                            color: tk.maroon,
                            font: { family: '"Plus Jakarta Sans", "Poppins", sans-serif', size: 10.5, weight: '700' },
                            formatter: (val) => val > 0 ? CU.fmtIdInt(val) : ''
                        }
                    },
                    scales: {
                        y: {
                            ticks: { color: tk.muted, font: { family: '"Plus Jakarta Sans", "Poppins", sans-serif', size: 11 }, precision: 0 },
                            grid: { color: tk.grid, drawBorder: false },
                            border: { display: false },
                            beginAtZero: true
                        },
                        x: {
                            ticks: { color: tk.muted, font: { family: '"Plus Jakarta Sans", "Poppins", sans-serif', size: 11 }, autoSkip: true, maxTicksLimit: 16 },
                            grid: { display: false },
                            border: { display: false }
                        }
                    }
                }
            });
        }
    }

    global.CompareComponents = global.CompareComponents || {};
    global.CompareComponents.GrafikHarianBandingkan = { render };
})(typeof window !== 'undefined' ? window : globalThis);
