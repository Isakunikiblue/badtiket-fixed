/**
 * Utilitas format id-ID dan aturan basis angka bersama untuk KIP Insights
 */
(function (global) {
    'use strict';

    function fmtIdInt(value) {
        return Math.round(Number(value) || 0).toLocaleString('id-ID');
    }

    function fmtIdPct(part, total) {
        const num = Number(part) || 0;
        const den = Number(total) || 0;
        const pct = den > 0 ? (num / den) * 100 : 0;
        return pct.toFixed(1).replace('.', ',') + '%';
    }

    function escHtml(str) {
        if (typeof global.escapeHtml === 'function') return global.escapeHtml(str);
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function getBasisMeta(statusSgh) {
        if (statusSgh === 'net') {
            return {
                heroKicker: 'BAD TIKET BERSIH KIP',
                basisBadge: 'Basis: Bad tiket bersih',
                subtitleBasis: 'Bad tiket bersih per KIP',
                summaryStatus: 'bad tiket bersih (setelah sanggahan diterima)',
                shortLabel: 'Bad tiket bersih',
                tableBasis: 'bad tiket bersih'
            };
        }
        if (statusSgh === 'only_sanggahan') {
            return {
                heroKicker: 'SANGGAHAN DITERIMA KIP',
                basisBadge: 'Basis: Sanggahan diterima',
                subtitleBasis: 'Sanggahan diterima per KIP',
                summaryStatus: 'hanya sanggahan diterima',
                shortLabel: 'Sanggahan diterima',
                tableBasis: 'sanggahan diterima'
            };
        }
        return {
            heroKicker: 'TOTAL TEMUAN AWAL KIP',
            basisBadge: 'Basis: Temuan awal',
            subtitleBasis: 'Total temuan awal per KIP',
            summaryStatus: 'semua temuan awal (sebelum sanggahan)',
            shortLabel: 'Total temuan awal',
            tableBasis: 'total temuan awal'
        };
    }

    function sortEntriesDesc(mapObj) {
        return Object.entries(mapObj || {}).sort((a, b) => (b[1] || 0) - (a[1] || 0));
    }

    function buildBasisSubline(stats, statusSgh) {
        if (!stats || !stats.sgh || stats.sgh <= 0 || statusSgh === 'only_sanggahan') {
            return '';
        }
        if (statusSgh === 'net') {
            return `Awal: ${fmtIdInt(stats.all)} · <span class="kip-sgh-ok">Sanggahan: -${fmtIdInt(stats.sgh)}</span>`;
        }
        return `Bersih: ${fmtIdInt(stats.net)} · <span class="kip-sgh-ok">Sanggahan: -${fmtIdInt(stats.sgh)}</span>`;
    }

    function buildTableRowSubline(cAll, cSgh, cNet, statusSgh) {
        if (!cSgh || cSgh <= 0 || statusSgh === 'only_sanggahan') {
            return '';
        }
        if (statusSgh === 'net') {
            return `Awal ${fmtIdInt(cAll)} · <span class="kip-sgh-ok">Sanggahan -${fmtIdInt(cSgh)}</span>`;
        }
        return `Bersih ${fmtIdInt(cNet)} · <span class="kip-sgh-ok">Sanggahan -${fmtIdInt(cSgh)}</span>`;
    }

    const api = {
        fmtIdInt,
        fmtIdPct,
        escHtml,
        getBasisMeta,
        sortEntriesDesc,
        buildBasisSubline,
        buildTableRowSubline
    };

    if (typeof module !== 'undefined' && module.exports) {
        module.exports = api;
    }
    global.KipFormat = api;
})(typeof window !== 'undefined' ? window : globalThis);
