/**
 * Komponen FilterPanel untuk halaman KIP Insights
 */
(function (global) {
    'use strict';

    function buildPeriodText(f) {
        if (f.fTgl && f.fBln && f.fThn) return `tanggal 1 s.d. ${f.fTgl} ${f.fBln} ${f.fThn}`;
        if (f.fTgl && f.fBln) return `tanggal 1 s.d. ${f.fTgl} ${f.fBln}`;
        if (f.fBln && f.fThn) return `bulan ${f.fBln} ${f.fThn}`;
        if (f.fBln) return `bulan ${f.fBln}`;
        if (f.fThn) return `tahun ${f.fThn}`;
        if (f.fTgl) return `tanggal 1 s.d. ${f.fTgl}`;
        return 'semua periode';
    }

    function buildUnitText(units) {
        if (!Array.isArray(units) || units.length === 0) return 'semua unit';
        if (units.length === 1 && units[0] !== '__NONE_SELECTED__') return `unit ${units[0]}`;
        if (units[0] === '__NONE_SELECTED__') return 'tanpa unit terpilih';
        return `${units.length} unit terpilih`;
    }

    function render(filters, onRemoveChip) {
        const KF = global.KipFormat;
        const meta = KF.getBasisMeta(filters.fStatusSgh);
        const periodText = buildPeriodText(filters);
        const unitText = buildUnitText(filters.kipUnits);

        const headerSubEl = document.getElementById('kipHeaderSubtitle');
        if (headerSubEl) {
            headerSubEl.textContent = `${meta.subtitleBasis} · ${periodText} · ${unitText}`;
        }

        const basisEl = document.getElementById('kipBasisBadge');
        if (basisEl) {
            basisEl.textContent = meta.basisBadge;
        }

        const summaryEl = document.getElementById('kipFilterSummary');
        if (summaryEl) {
            summaryEl.innerHTML = `Menampilkan <strong>${KF.escHtml(meta.summaryStatus)}</strong> pada <strong>${KF.escHtml(periodText)}</strong> di <strong>${KF.escHtml(unitText)}</strong>.`;
        }

        const chips = [];
        if (filters.fTgl) chips.push({ key: 'tanggal', label: 'Tanggal s.d.', value: filters.fTgl });
        if (filters.fBln) chips.push({ key: 'bulan', label: 'Bulan', value: filters.fBln });
        if (filters.fThn) chips.push({ key: 'tahun', label: 'Tahun', value: filters.fThn });
        if (filters.kipUnits.length === 1 && filters.kipUnits[0] !== '__NONE_SELECTED__') {
            chips.push({ key: 'unit', label: 'Unit', value: filters.kipUnits[0] });
        } else if (filters.kipUnits.length > 1 && filters.kipUnits[0] !== '__NONE_SELECTED__') {
            chips.push({ key: 'unit', label: 'Unit', value: `${filters.kipUnits.length} unit` });
        }
        if (filters.fSrc) chips.push({ key: 'sumber', label: 'Sumber', value: filters.fSrc });
        if (filters.fKatL) {
            const fmtKat = typeof global.formatCategoryDisplay === 'function'
                ? global.formatCategoryDisplay(filters.fKatL)
                : filters.fKatL;
            chips.push({ key: 'kategori', label: 'Kategori', value: fmtKat, primary: true });
        }
        if (filters.fKip) chips.push({ key: 'kip', label: 'KIP', value: filters.fKip, primary: true });
        if (filters.fSearch) chips.push({ key: 'keyword', label: 'Kata kunci', value: filters.fSearch });

        if (typeof global.renderActiveFilterChips === 'function') {
            global.renderActiveFilterChips('kipActiveFilterChips', chips, onRemoveChip);
        }

        const chipsWrap = document.getElementById('kipActiveFilterChipsWrap');
        if (chipsWrap) {
            chipsWrap.style.display = chips.length > 0 ? 'flex' : 'none';
        }

        const resetBtn = document.getElementById('btnQuickResetKipFilter');
        if (resetBtn) {
            resetBtn.style.display = 'inline-flex';
        }

        const btnCopy = document.getElementById('btnCopyKipSummary');
        const btnExport = document.getElementById('btnExportKipExcel');
        if (btnCopy) btnCopy.disabled = false;
        if (btnExport) btnExport.disabled = false;
    }

    global.KipComponents = global.KipComponents || {};
    global.KipComponents.FilterPanel = { render };
})(typeof window !== 'undefined' ? window : globalThis);
