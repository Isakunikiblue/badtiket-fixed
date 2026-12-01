/**
 * Komponen FilterPerbandingan (validasi, dashed empty state, basis pill, pintasan periode)
 */
(function (global) {
    'use strict';

    function updateFilterVisualState(inputs, hasComparedResult) {
        const CU = global.CompareUtils;
        const statusSgh = inputs.fStatusSgh || 'all';
        const basisMeta = CU.getBasisMeta(statusSgh);

        const basisEl = document.getElementById('cmpBasisBadge');
        if (basisEl) basisEl.textContent = basisMeta.pillLabel;

        const noticeEl = document.getElementById('cmpFilterNotice');
        if (noticeEl) {
            if (hasComparedResult) {
                noticeEl.innerHTML = '';
                noticeEl.style.display = 'none';
            } else {
                noticeEl.style.display = '';
                noticeEl.innerHTML = `Belum ada periode yang dipilih. Isi kolom bertanda <span class="cmp-req-star">*</span> untuk membandingkan <strong>${CU.escHtml(basisMeta.noticeName)}</strong>.`;
            }
        }

        const headerSub = document.getElementById('cmpHeaderSubtitle');
        if (headerSub) {
            if (hasComparedResult && inputs.bulanA && inputs.bulanB && inputs.dayStart && inputs.dayEnd) {
                const cmpUnits = inputs.cmpUnits || [];
                const unitText = cmpUnits.length === 1 && cmpUnits[0] !== '__NONE_SELECTED__'
                    ? cmpUnits[0]
                    : (cmpUnits.length > 1 ? `${cmpUnits.length} unit` : 'semua unit');
                headerSub.textContent = `${inputs.bulanA} vs ${inputs.bulanB} · tanggal ${inputs.dayStart}-${inputs.dayEnd} · ${unitText}`;
            } else {
                headerSub.textContent = 'Pilih rentang tanggal dan dua bulan untuk dibandingkan';
            }
        }

        const validation = CU.validateCompareInputs({
            tglAwal: inputs.tglAwal,
            tglAkhir: inputs.tglAkhir,
            bulanA: inputs.bulanA,
            bulanB: inputs.bulanB
        });

        const fieldIds = ['cmpTglAwal', 'cmpTglAkhir', 'cmpBulanA', 'cmpBulanB'];
        fieldIds.forEach(id => {
            const el = document.getElementById(id);
            if (!el) return;
            const isEmpty = !el.value;
            el.classList.toggle('is-empty', isEmpty);
            const isMonthHighlight = hasComparedResult && (id === 'cmpBulanA' || id === 'cmpBulanB') && !isEmpty;
            el.classList.toggle('is-cmp-highlighted', isMonthHighlight);
        });

        const statusSel = document.getElementById('cmpStatusSanggahan');
        if (statusSel) statusSel.classList.add('is-cmp-highlighted');

        const msgEl = document.getElementById('cmpValidationMsg');
        if (msgEl) {
            if (validation.error) {
                msgEl.textContent = validation.error;
                msgEl.className = 'cmp-validation-msg is-error';
                msgEl.style.display = 'block';
            } else if (validation.info) {
                msgEl.textContent = validation.info;
                msgEl.className = 'cmp-validation-msg is-info';
                msgEl.style.display = 'block';
            } else {
                msgEl.textContent = '';
                msgEl.style.display = 'none';
            }
        }

        const btnSubmit = document.getElementById('btnCariCompareRange');
        if (btnSubmit) {
            btnSubmit.disabled = !validation.valid;
        }

        const btnPrint = document.getElementById('btnPrintComparePdf');
        if (btnPrint) {
            btnPrint.disabled = !hasComparedResult;
        }

        return validation;
    }

    global.CompareComponents = global.CompareComponents || {};
    global.CompareComponents.FilterPerbandingan = { updateFilterVisualState };
})(typeof window !== 'undefined' ? window : globalThis);
