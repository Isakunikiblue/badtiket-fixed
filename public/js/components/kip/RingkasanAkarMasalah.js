/**
 * Komponen RingkasanAkarMasalah (narasi otomatis + detail kesalahan berulang + catatan solver)
 */
(function (global) {
    'use strict';

    function render(params) {
        const KF = global.KipFormat;
        const container = document.getElementById('kipNarrativeText');
        if (!container) return;

        const {
            statusSgh,
            totalTickets,
            scopeAll,
            scopeSgh,
            scopeNet,
            totalUniqueKips,
            sortedKips,
            topKatDisplay,
            topKatPctText,
            detailSummary,
            notesSummary
        } = params;

        if (!totalTickets || totalTickets === 0) {
            container.innerHTML = '<p class="kip-narrative-text" style="color:var(--ok);">Tidak ada temuan KIP pada filter yang dipilih.</p>';
            return;
        }

        const top3Text = sortedKips.slice(0, 3)
            .map(([name, cnt]) => `<strong>${KF.escHtml(name)}</strong> (${KF.fmtIdInt(cnt)} tiket, ${KF.fmtIdPct(cnt, totalTickets)})`)
            .join(', ');

        let leadSentence = '';
        if (statusSgh === 'net') {
            leadSentence = `Sebanyak <strong>${KF.fmtIdInt(totalTickets)} bad tiket bersih</strong> tersebar di <strong>${KF.fmtIdInt(totalUniqueKips)} KIP</strong> (dari ${KF.fmtIdInt(scopeAll)} total temuan setelah ${KF.fmtIdInt(scopeSgh)} sanggahan diterima), dengan konsentrasi terbesar pada ${top3Text}.`;
        } else if (statusSgh === 'only_sanggahan') {
            leadSentence = `Sebanyak <strong>${KF.fmtIdInt(totalTickets)} sanggahan diterima</strong> tersebar di <strong>${KF.fmtIdInt(totalUniqueKips)} KIP</strong> (dari ${KF.fmtIdInt(scopeAll)} total temuan), dengan konsentrasi terbesar pada ${top3Text}.`;
        } else {
            leadSentence = `Sebanyak <strong>${KF.fmtIdInt(totalTickets)} total temuan awal</strong> tersebar di <strong>${KF.fmtIdInt(totalUniqueKips)} KIP</strong> (${KF.fmtIdInt(scopeNet)} bad tiket bersih setelah ${KF.fmtIdInt(scopeSgh)} sanggahan diterima), dengan konsentrasi terbesar pada ${top3Text}.`;
        }

        const formatList = (res) => {
            if (!res || !res.items || res.items.length === 0) {
                return '<li>Tidak ada catatan tersedia</li>';
            }
            const rows = res.items.map(it => {
                const cntHtml = it.count > 1 ? ` <strong class="kip-repeat-count">(${KF.fmtIdInt(it.count)}x)</strong>` : '';
                return `<li>${KF.escHtml(it.phrase)}${cntHtml}</li>`;
            });
            if (res.remaining > 0) {
                rows.push(`<li style="color:var(--muted);">+${KF.fmtIdInt(res.remaining)} pola lainnya</li>`);
            }
            return rows.join('');
        };

        container.innerHTML = `
            <p class="kip-narrative-text">${leadSentence} Kategori paling dominan adalah <strong>${KF.escHtml(topKatDisplay)}</strong> (${KF.escHtml(topKatPctText)}).</p>
            <div>
                <p class="kip-narrative-group-title">Detail kesalahan yang paling berulang</p>
                <ul class="kip-narrative-list">${formatList(detailSummary)}</ul>
            </div>
            <div>
                <p class="kip-narrative-group-title">Catatan solver</p>
                <ul class="kip-narrative-list">${formatList(notesSummary)}</ul>
            </div>
        `;
    }

    global.KipComponents = global.KipComponents || {};
    global.KipComponents.RingkasanAkarMasalah = { render };
})(typeof window !== 'undefined' ? window : globalThis);
