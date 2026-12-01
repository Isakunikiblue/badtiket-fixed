/**
 * Komponen TindakanKorektif (kartu beraksen garis maroon kiri + langkah lingkaran gradient 24px)
 */
(function (global) {
    'use strict';

    function render(params) {
        const KF = global.KipFormat;
        const container = document.getElementById('kipActionGrid');
        if (!container) return;

        const { totalTickets, topKipName, topKatDisplay } = params;
        if (!totalTickets || totalTickets === 0) {
            container.innerHTML = '<p class="text-muted small mb-0">Tidak ada tindakan korektif mendesak karena temuan nihil pada filter aktif.</p>';
            return;
        }

        container.innerHTML = `
            <ol class="kip-step-list">
                <li class="kip-step-item">
                    <span class="kip-step-num" aria-hidden="true">1</span>
                    <span>Review bersama agent khusus KIP <strong>${KF.escHtml(topKipName)}</strong></span>
                </li>
                <li class="kip-step-item">
                    <span class="kip-step-num" aria-hidden="true">2</span>
                    <span>Perketat pemeriksaan kelengkapan validasi pada kategori <strong>${KF.escHtml(topKatDisplay)}</strong> sebelum eskalasi tiket.</span>
                </li>
                <li class="kip-step-item">
                    <span class="kip-step-num" aria-hidden="true">3</span>
                    <span>Lakukan sampling berkala oleh team leader pada tiga KIP dengan temuan tertinggi untuk memastikan arahan solver dijalankan.</span>
                </li>
            </ol>
        `;
    }

    global.KipComponents = global.KipComponents || {};
    global.KipComponents.TindakanKorektif = { render };
})(typeof window !== 'undefined' ? window : globalThis);
