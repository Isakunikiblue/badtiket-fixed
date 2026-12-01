/**
 * Utilitas bersama & logika perhitungan halaman Perbandingan Periode
 */
(function (global) {
    'use strict';

    const MONTH_DAYS_MAP = {
        JANUARI: 31, JANUARY: 31,
        FEBRUARI: 28, FEBRUARY: 28,
        MARET: 31, MARCH: 31,
        APRIL: 30,
        MEI: 31, MAY: 31,
        JUNI: 30, JUNE: 30,
        JULI: 31, JULY: 31,
        AGUSTUS: 31, AUGUST: 31,
        SEPTEMBER: 30,
        OKTOBER: 31, OCTOBER: 31,
        NOVEMBER: 30,
        DESEMBER: 31, DECEMBER: 31
    };

    const BASIS_META = {
        all: {
            key: 'all',
            pillLabel: 'Basis: Temuan awal',
            noticeName: 'semua temuan awal (sebelum sanggahan)',
            heroKickerPrefix: 'SELISIH TEMUAN AWAL',
            focusWord: 'temuan awal',
            metricName: 'Temuan awal'
        },
        net: {
            key: 'net',
            pillLabel: 'Basis: Bad tiket bersih',
            noticeName: 'bad tiket bersih (setelah sanggahan diterima)',
            heroKickerPrefix: 'SELISIH BAD TIKET BERSIH',
            focusWord: 'bad tiket bersih',
            metricName: 'Bad tiket bersih'
        },
        only_sanggahan: {
            key: 'only_sanggahan',
            pillLabel: 'Basis: Sanggahan diterima',
            noticeName: 'hanya sanggahan diterima',
            heroKickerPrefix: 'SELISIH SANGGAHAN DITERIMA',
            focusWord: 'sanggahan diterima',
            metricName: 'Sanggahan diterima'
        }
    };

    function fmtIdInt(val) {
        const num = Number(val) || 0;
        return Math.round(num).toLocaleString('id-ID');
    }

    function fmtIdSignedInt(val) {
        const num = Math.round(Number(val) || 0);
        if (num > 0) return '+' + num.toLocaleString('id-ID');
        if (num < 0) return '-' + Math.abs(num).toLocaleString('id-ID');
        return '0';
    }

    function fmtIdDecimal1(val) {
        const num = Number(val) || 0;
        return num.toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
    }

    function fmtIdPct(num, den) {
        if (!den || den <= 0) return '0,0%';
        return ((num / den) * 100).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 }) + '%';
    }

    function escHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function getBasisMeta(statusSgh) {
        return BASIS_META[statusSgh] || BASIS_META.all;
    }

    function getMaxDaysInMonth(monthName, year) {
        const key = String(monthName || '').trim().toUpperCase();
        if (!key) return 31;
        if ((key === 'FEBRUARI' || key === 'FEBRUARY') && year) {
            const y = parseInt(year, 10);
            if (!isNaN(y) && ((y % 4 === 0 && y % 100 !== 0) || y % 400 === 0)) return 29;
        }
        return MONTH_DAYS_MAP[key] || 31;
    }

    /**
     * Hitung selisih & persen perubahan dari bulan acuan (a) ke pembanding (b)
     */
    function computeDeltaAndPct(aVal, bVal) {
        const a = Number(aVal) || 0;
        const b = Number(bVal) || 0;
        const delta = b - a;
        if (a === 0 && b === 0) {
            return { a, b, delta: 0, pct: 0, status: 'stabil' };
        }
        if (a === 0 && b > 0) {
            return { a, b, delta, pct: 100, status: 'naik' };
        }
        if (b === a) {
            return { a, b, delta: 0, pct: 0, status: 'stabil' };
        }
        const pct = Math.round(((b - a) / a) * 100);
        return {
            a,
            b,
            delta,
            pct,
            status: delta > 0 ? 'naik' : 'turun'
        };
    }

    function buildTrendBadgeHtml(aVal, bVal, opts) {
        const o = opts || {};
        const stats = computeDeltaAndPct(aVal, bVal);
        const unitSuffix = o.unitSuffix ? ' ' + escHtml(o.unitSuffix) : '';
        const absPct = Math.abs(stats.pct).toLocaleString('id-ID');
        const absDelta = Math.abs(stats.delta).toLocaleString('id-ID');

        if (stats.delta === 0) {
            return '<span class="cmp-trend-tag is-flat">● Stabil <span class="cmp-trend-delta">(0)</span></span>';
        }

        if (o.neutralMode) {
            const sign = stats.delta > 0 ? '+' : '-';
            const icon = o.withArrowInNeutral ? (stats.delta > 0 ? '▲ ' : '▼ ') : '';
            return `<span class="cmp-trend-tag is-flat">${icon}${sign}${absPct}% <span class="cmp-trend-delta">(${sign}${absDelta}${unitSuffix})</span></span>`;
        }

        if (stats.delta > 0) {
            return `<span class="cmp-trend-tag is-up">▲ Naik ${absPct}% <span class="cmp-trend-delta">(+${absDelta}${unitSuffix})</span></span>`;
        }
        return `<span class="cmp-trend-tag is-down">▼ Turun ${absPct}% <span class="cmp-trend-delta">(-${absDelta}${unitSuffix})</span></span>`;
    }

    function validateCompareInputs(inputs) {
        const tglAwalStr = String(inputs.tglAwal || '').trim();
        const tglAkhirStr = String(inputs.tglAkhir || '').trim();
        const bulanA = String(inputs.bulanA || '').trim();
        const bulanB = String(inputs.bulanB || '').trim();

        if (!tglAwalStr || !tglAkhirStr || !bulanA || !bulanB) {
            return { valid: false, complete: false, error: '', info: '', dayStart: null, dayEnd: null };
        }

        const dayStart = parseInt(tglAwalStr, 10);
        const dayEnd = parseInt(tglAkhirStr, 10);

        if (isNaN(dayStart) || isNaN(dayEnd) || dayEnd < dayStart) {
            return {
                valid: false,
                complete: true,
                error: 'Sampai tanggal harus lebih besar atau sama dengan Dari tanggal.',
                info: '',
                dayStart,
                dayEnd
            };
        }

        if (bulanA.toUpperCase() === bulanB.toUpperCase()) {
            return {
                valid: false,
                complete: true,
                error: 'Bulan pertama (acuan) dan Bulan pembanding harus berbeda.',
                info: '',
                dayStart,
                dayEnd
            };
        }

        const maxA = getMaxDaysInMonth(bulanA, inputs.yearA);
        const maxB = getMaxDaysInMonth(bulanB, inputs.yearB);
        const effEndA = Math.min(dayEnd, maxA);
        const effEndB = Math.min(dayEnd, maxB);
        let infoMsgs = [];
        if (dayEnd > maxA) {
            infoMsgs.push(`${bulanA} memiliki ${maxA} hari (menggunakan tgl akhir ${maxA})`);
        }
        if (dayEnd > maxB) {
            infoMsgs.push(`${bulanB} memiliki ${maxB} hari (menggunakan tgl akhir ${maxB})`);
        }

        return {
            valid: true,
            complete: true,
            error: '',
            info: infoMsgs.length > 0 ? 'Penyesuaian akhir bulan: ' + infoMsgs.join('; ') + '.' : '',
            dayStart,
            dayEnd,
            effEndA,
            effEndB
        };
    }

    function computeSharedYMax(seriesA, seriesB) {
        const allVals = [...(seriesA || []), ...(seriesB || [])].map(v => Number(v) || 0);
        const rawMax = Math.max(1, ...allVals);
        return {
            rawMax,
            ySuggestedMax: Math.max(5, Math.ceil(rawMax * 1.15))
        };
    }

    function aggregateComparePeriod(records, params) {
        const {
            dayStart, dayEnd, effEndA, effEndB,
            bulanA, bulanB, cmpUnits, fKatL, fSourceBy,
            isSanggahanFn, warnIfMismatch
        } = params;

        const dateRange = [];
        for (let d = dayStart; d <= dayEnd; d++) dateRange.push(String(d));

        const countsAAll = {};
        const countsBAll = {};
        const countsASanggahan = {};
        const countsBSanggahan = {};
        const countsANet = {};
        const countsBNet = {};

        dateRange.forEach(d => {
            countsAAll[d] = 0; countsBAll[d] = 0;
            countsASanggahan[d] = 0; countsBSanggahan[d] = 0;
            countsANet[d] = 0; countsBNet[d] = 0;
        });

        const upperA = bulanA.trim().toUpperCase();
        const upperB = bulanB.trim().toUpperCase();
        const maxDayA = effEndA || dayEnd;
        const maxDayB = effEndB || dayEnd;

        (records || []).forEach(row => {
            const rowDayNum = parseInt(row[0], 10);
            if (isNaN(rowDayNum) || rowDayNum < dayStart || rowDayNum > dayEnd) return;
            const rowTgl = String(rowDayNum);
            const rowBlnUpper = String(row[1] || '').trim().toUpperCase();
            const rowUnitUpper = String(row[9] || '').trim().toUpperCase();
            const rowL = String(row[11] || '').trim();
            const rowSourceBy = String(row[15] || '').trim();

            if (cmpUnits && cmpUnits.length > 0 && !cmpUnits.includes(rowUnitUpper)) return;
            if (fKatL && rowL !== fKatL) return;
            if (fSourceBy && rowSourceBy !== fSourceBy) return;

            const isSgh = typeof isSanggahanFn === 'function' ? isSanggahanFn(row) : false;

            if (rowBlnUpper === upperA && rowDayNum <= maxDayA) {
                countsAAll[rowTgl]++;
                if (isSgh) countsASanggahan[rowTgl]++;
                else countsANet[rowTgl]++;
            }
            if (rowBlnUpper === upperB && rowDayNum <= maxDayB) {
                countsBAll[rowTgl]++;
                if (isSgh) countsBSanggahan[rowTgl]++;
                else countsBNet[rowTgl]++;
            }
        });

        if (warnIfMismatch) {
            dateRange.forEach(d => {
                if (countsAAll[d] !== countsANet[d] + countsASanggahan[d]) {
                    console.warn(`[MATA Compare] Konsistensi total awal ${bulanA} tgl ${d}: total=${countsAAll[d]} != bersih+sanggahan=${countsANet[d] + countsASanggahan[d]}`);
                }
                if (countsBAll[d] !== countsBNet[d] + countsBSanggahan[d]) {
                    console.warn(`[MATA Compare] Konsistensi total awal ${bulanB} tgl ${d}: total=${countsBAll[d]} != bersih+sanggahan=${countsBNet[d] + countsBSanggahan[d]}`);
                }
            });
        }

        const sumMap = (m) => dateRange.reduce((acc, d) => acc + (m[d] || 0), 0);
        return {
            dateRange,
            countsAAll,
            countsBAll,
            countsASanggahan,
            countsBSanggahan,
            countsANet,
            countsBNet,
            totalA_All: sumMap(countsAAll),
            totalA_Sanggahan: sumMap(countsASanggahan),
            totalA_Net: sumMap(countsANet),
            totalB_All: sumMap(countsBAll),
            totalB_Sanggahan: sumMap(countsBSanggahan),
            totalB_Net: sumMap(countsBNet)
        };
    }

    global.CompareUtils = {
        fmtIdInt,
        fmtIdSignedInt,
        fmtIdDecimal1,
        fmtIdPct,
        escHtml,
        getBasisMeta,
        getMaxDaysInMonth,
        computeDeltaAndPct,
        buildTrendBadgeHtml,
        validateCompareInputs,
        computeSharedYMax,
        aggregateComparePeriod
    };
})(typeof window !== 'undefined' ? window : globalThis);
