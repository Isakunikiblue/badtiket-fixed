/**
 * Komponen TindakanKorektif (kartu beraksen maroon kiri dengan langkah lingkaran gradient)
 */
(function (global) {
    'use strict';

    function render(params) {
        const CU = global.CompareUtils;
        const container = document.getElementById('execRecommendations');
        if (!container) return;

        const { bulanB, naikList, turunList, catResults } = params;
        const steps = [];

        if (naikList && naikList.length > 0) {
            steps.push(`Prioritaskan pendampingan pada kategori <strong>${CU.escHtml(naikList[0].label)}</strong> yang bertambah ${CU.fmtIdInt(naikList[0].b - naikList[0].a)} tiket.`);
        } else if (catResults && catResults.length > 0) {
            const topCat = [...catResults].sort((x, y) => y.b - x.b)[0];
            steps.push(`Pertahankan pengendalian kategori dominan <strong>${CU.escHtml(topCat.label)}</strong> agar tidak terjadi lonjakan ulang di ${CU.escHtml(bulanB)}.`);
        }

        if (turunList && turunList.length > 0) {
            steps.push(`Pertahankan pola pemeriksaan kategori <strong>${CU.escHtml(turunList[0].label)}</strong> yang berhasil menekan ${CU.fmtIdInt(turunList[0].a - turunList[0].b)} tiket.`);
        } else {
            steps.push(`Lakukan sampling kualitas input tiket bersama team leader pada periode berjalan di ${CU.escHtml(bulanB)}.`);
        }

        steps.push(`Pantau tren harian bersama supervisor dan team leader hingga akhir siklus ${CU.escHtml(bulanB)}.`);

        container.innerHTML = `
            <ol class="kip-step-list">
                ${steps.map((html, i) => `
                    <li class="kip-step-item">
                        <span class="kip-step-num" aria-hidden="true">${i + 1}</span>
                        <span>${html}</span>
                    </li>
                `).join('')}
            </ol>
        `;
    }

    global.CompareComponents = global.CompareComponents || {};
    global.CompareComponents.TindakanKorektif = { render };
})(typeof window !== 'undefined' ? window : globalThis);
