/**
 * MATA Theme, Design Tokens Helper, Accent Palette & Active Filter Chips UI
 */
(function (global) {
    'use strict';

    function getMataTokens() {
        const s = getComputedStyle(document.documentElement);
        const g = (name, fb) => (s.getPropertyValue(name) || '').trim() || fb;
        return {
            bg: g('--bg', '#FAF7F8'),
            surface: g('--surface', '#FFFFFF'),
            surfaceSoft: g('--surface-soft', '#FDFBFC'),
            ink: g('--ink', '#1F1419'),
            guideBody: g('--guide-body', '#4A3A41'),
            muted: g('--muted', '#7A6B72'),
            line: g('--line', '#F0E6E9'),
            maroon: g('--maroon', '#8B1A3A'),
            bad: g('--bad', '#8B1A3A'),
            badSolid: g('--bad-solid', '#8B1A3A'),
            ok: g('--ok', '#0F766E'),
            okFill: g('--ok-fill', '#0D9488'),
            grid: g('--chart-grid', 'rgba(31, 20, 25, 0.07)'),
            avg: g('--chart-avg', '#7A6B72'),
            compare: g('--chart-compare', '#B9A9B0'),
            cmpDownFg: g('--cmp-down-fg', '#15803D'),
            cmpUpFg: g('--cmp-up-fg', '#BE123C'),
            cmpFlatFg: g('--cmp-flat-fg', '#6B5B63'),
            accents: {
                rose: g('--accent-rose', '#E11D48'),
                amber: g('--accent-amber-fill', '#F59E0B'),
                teal: g('--accent-teal', '#0D9488'),
                indigo: g('--accent-indigo', '#6366F1'),
                sky: g('--accent-sky-fill', '#0EA5E9'),
                violet: g('--accent-violet', '#8B5CF6'),
                pink: g('--accent-pink', '#EC4899'),
                slate: g('--accent-slate', '#64748B'),
                lime: g('--accent-lime', '#84CC16'),
                limeText: g('--accent-lime-text', '#4D7C0F')
            },
            kipOk: g('--kip-ok', '#15803D'),
            font: "'Plus Jakarta Sans', 'Poppins', sans-serif"
        };
    }

    function getCategoryAccentMeta(rawName, fallbackIndex) {
        const tk = getMataTokens();
        const u = String(rawName || '').trim().toUpperCase();
        if (u.includes('TUJUAN ESKALASI')) {
            return { color: tk.accents.lime, textColor: tk.accents.limeText, tint: 'var(--accent-lime-tint)', icon: 'fa-share-nodes' };
        }
        if (u.includes('SYMPTOM')) {
            return { color: tk.accents.slate, textColor: tk.accents.slate, tint: 'var(--accent-slate-tint)', icon: 'fa-stethoscope' };
        }
        if (u.includes('CASE ID') || u.includes('PANDUAN SOLUSI')) {
            return { color: tk.accents.pink, textColor: tk.accents.pink, tint: 'var(--accent-pink-tint)', icon: 'fa-file-circle-exclamation' };
        }
        if (u.includes('KIP')) {
            return { color: tk.accents.rose, textColor: tk.accents.rose, tint: 'var(--accent-rose-tint)', icon: 'fa-clipboard-list' };
        }
        if (u.includes('MANDATORY')) {
            return { color: tk.accents.amber, textColor: gAmberText(), tint: 'var(--accent-amber-tint)', icon: 'fa-triangle-exclamation' };
        }
        if (u.includes('ESKALASI')) {
            return { color: tk.accents.teal, textColor: tk.accents.teal, tint: 'var(--accent-teal-tint)', icon: 'fa-ban' };
        }
        if (u.includes('TUJUAN')) {
            return { color: tk.accents.indigo, textColor: tk.accents.indigo, tint: 'var(--accent-indigo-tint)', icon: 'fa-compass' };
        }
        if (u.includes('DOUBLE')) {
            return { color: tk.accents.sky, textColor: gSkyText(), tint: 'var(--accent-sky-tint)', icon: 'fa-copy' };
        }
        if (u.includes('DUMMY')) {
            return { color: tk.accents.violet, textColor: tk.accents.violet, tint: 'var(--accent-violet-tint)', icon: 'fa-phone-slash' };
        }
        function gAmberText() {
            return (getComputedStyle(document.documentElement).getPropertyValue('--accent-amber') || '').trim() || '#D97706';
        }
        function gSkyText() {
            return (getComputedStyle(document.documentElement).getPropertyValue('--accent-sky') || '').trim() || '#0284C7';
        }
        const pool = [
            { color: tk.accents.rose, textColor: tk.accents.rose, tint: 'var(--accent-rose-tint)', icon: 'fa-tag' },
            { color: tk.accents.amber, textColor: gAmberText(), tint: 'var(--accent-amber-tint)', icon: 'fa-bolt' },
            { color: tk.accents.teal, textColor: tk.accents.teal, tint: 'var(--accent-teal-tint)', icon: 'fa-layer-group' },
            { color: tk.accents.indigo, textColor: tk.accents.indigo, tint: 'var(--accent-indigo-tint)', icon: 'fa-circle-nodes' },
            { color: tk.accents.sky, textColor: gSkyText(), tint: 'var(--accent-sky-tint)', icon: 'fa-chart-pie' },
            { color: tk.accents.violet, textColor: tk.accents.violet, tint: 'var(--accent-violet-tint)', icon: 'fa-asterisk' }
        ];
        return pool[(fallbackIndex || 0) % pool.length];
    }

    function getUnitAccentPalette() {
        const tk = getMataTokens();
        return [
            tk.accents.rose,
            tk.accents.sky,
            tk.accents.teal,
            tk.accents.indigo,
            tk.accents.amber,
            tk.accents.violet
        ];
    }

    function hexToRgba(hex, alpha) {
        const clean = String(hex || '').replace('#', '').trim();
        if (clean.length === 3) {
            const r = parseInt(clean[0] + clean[0], 16);
            const g = parseInt(clean[1] + clean[1], 16);
            const b = parseInt(clean[2] + clean[2], 16);
            return `rgba(${r}, ${g}, ${b}, ${alpha})`;
        }
        if (clean.length === 6) {
            const r = parseInt(clean.slice(0, 2), 16);
            const g = parseInt(clean.slice(2, 4), 16);
            const b = parseInt(clean.slice(4, 6), 16);
            return `rgba(${r}, ${g}, ${b}, ${alpha})`;
        }
        return `rgba(139, 26, 58, ${alpha})`;
    }

    function setDashboardSkeleton(isLoading) {
        const page = document.getElementById('page-dashboard');
        if (!page) return;
        if (isLoading) page.setAttribute('data-loading', 'true');
        else page.removeAttribute('data-loading');
    }

    function setTeamInsightsSkeleton(isLoading) {
        const page = document.getElementById('page-breakdown-agent');
        if (!page) return;
        if (isLoading) page.setAttribute('data-loading', 'true');
        else page.removeAttribute('data-loading');
    }

    function setKipInsightsSkeleton(isLoading) {
        const page = document.getElementById('page-breakdown-kip');
        if (!page) return;
        if (isLoading) page.setAttribute('data-loading', 'true');
        else page.removeAttribute('data-loading');
    }

    function setCompareSkeleton(isLoading) {
        const page = document.getElementById('page-compare-range');
        if (!page) return;
        if (isLoading) page.setAttribute('data-loading', 'true');
        else page.removeAttribute('data-loading');
    }

    function setGuideSkeleton(isLoading) {
        const page = document.getElementById('page-user-guide');
        if (!page) return;
        if (isLoading) page.setAttribute('data-loading', 'true');
        else page.removeAttribute('data-loading');
    }

    /**
     * Render removable active filter chips strip
     * @param {string} containerId
     * @param {Array<{key:string, label:string, value:string, primary?:boolean}>} chips
     * @param {function(string):void} onRemove
     */
    function renderActiveFilterChips(containerId, chips, onRemove) {
        const el = document.getElementById(containerId);
        if (!el) return;
        if (!chips || chips.length === 0) {
            el.innerHTML = '';
            return;
        }
        const esc = typeof escapeHtml === 'function' ? escapeHtml : (s => String(s || ''));
        el.innerHTML = chips.map((c, idx) => `
            <span class="mata-chip${c.primary ? ' is-primary' : ''}">
                <span class="mata-chip-label">${esc(c.label)}:</span>
                <span>${esc(c.value)}</span>
                <button type="button" class="mata-chip-remove" data-chip-idx="${idx}" aria-label="Hapus filter ${esc(c.label)}" title="Hapus filter ${esc(c.label)}">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </span>
        `).join('');

        el.querySelectorAll('.mata-chip-remove').forEach(btn => {
            btn.addEventListener('click', function () {
                const i = parseInt(this.getAttribute('data-chip-idx'), 10);
                const target = chips[i];
                if (target && typeof onRemove === 'function') {
                    onRemove(target.key);
                }
            });
        });
    }

    function updateThemeToggleButton(theme) {
        const isDark = (theme === 'dark');
        const html = isDark
            ? '<i class="fa-solid fa-sun" aria-hidden="true"></i><span>Mode terang</span>'
            : '<i class="fa-solid fa-moon" aria-hidden="true"></i><span>Mode gelap</span>';
        ['btnMataThemeToggle', 'btnLoginThemeToggle'].forEach(function (id) {
            const btn = document.getElementById(id);
            if (!btn) return;
            btn.innerHTML = html;
            btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            btn.setAttribute('title', isDark ? 'Beralih ke Mode terang' : 'Beralih ke Mode gelap');
        });
    }

    function toggleMataTheme() {
        const root = document.documentElement;
        const current = root.getAttribute('data-theme') || 'light';
        const next = (current === 'dark') ? 'light' : 'dark';
        root.setAttribute('data-theme', next);
        try { localStorage.setItem('mata_ui_theme', next); } catch (e) {}
        updateThemeToggleButton(next);
        if (typeof activeAppPage !== 'undefined' && typeof allRecords !== 'undefined' && allRecords.length > 0) {
            if (activeAppPage === 'dashboard' && typeof filterAndRender === 'function') filterAndRender();
            else if (activeAppPage === 'compare' && typeof cmpLastFilteredData !== 'undefined' && cmpLastFilteredData && typeof renderCompareRangeChart === 'function') renderCompareRangeChart();
            else if (activeAppPage === 'breakdown' && typeof filterBreakdownAgent === 'function') filterBreakdownAgent();
            else if (activeAppPage === 'breakdownKip' && typeof filterAndRenderBreakdownKip === 'function') filterAndRenderBreakdownKip();
        }
    }

    function initMataTheme() {
        let saved = 'light';
        try {
            const pref = localStorage.getItem('mata_ui_theme');
            if (pref === 'dark' || pref === 'light') saved = pref;
        } catch (e) {}
        document.documentElement.setAttribute('data-theme', saved);
        if (document.readyState === 'loading') {
            window.addEventListener('DOMContentLoaded', () => updateThemeToggleButton(saved));
        } else {
            updateThemeToggleButton(saved);
        }
    }

    initMataTheme();

    if (window.matchMedia) {
        try {
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function () {
                if (typeof activeAppPage !== 'undefined' && activeAppPage === 'dashboard' && typeof filterAndRender === 'function' && typeof allRecords !== 'undefined' && allRecords.length > 0) {
                    filterAndRender();
                }
            });
        } catch (e) {}
    }

    function getDatasetFreshnessInfo(records) {
        if (!Array.isArray(records) || records.length === 0) {
            return { dateText: 'Belum ada data', totalRows: 0 };
        }
        const mMap = {
            JANUARI: 1, FEBRUARI: 2, MARET: 3, APRIL: 4, MEI: 5, JUNI: 6,
            JULI: 7, AGUSTUS: 8, SEPTEMBER: 9, OKTOBER: 10, NOVEMBER: 11, DESEMBER: 12
        };
        const mTitle = {
            JANUARI: 'Januari', FEBRUARI: 'Februari', MARET: 'Maret', APRIL: 'April',
            MEI: 'Mei', JUNI: 'Juni', JULI: 'Juli', AGUSTUS: 'Agustus',
            SEPTEMBER: 'September', OKTOBER: 'Oktober', NOVEMBER: 'November', DESEMBER: 'Desember'
        };
        let best = null;
        records.forEach(r => {
            const day = parseInt(r && r[0], 10);
            const mRaw = String((r && r[1]) || '').trim().toUpperCase();
            const mNum = mMap[mRaw] || 0;
            const year = parseInt(r && r[2], 10) || 0;
            if (!mNum || isNaN(day) || day < 1 || day > 31) return;
            const score = (year * 10000) + (mNum * 100) + day;
            if (!best || score > best.score) {
                best = { score, day, mRaw, year };
            }
        });
        if (!best) return { dateText: 'Belum ada data', totalRows: records.length };
        const yrText = best.year > 0 ? ` ${best.year}` : '';
        return {
            dateText: `${best.day} ${mTitle[best.mRaw] || best.mRaw}${yrText}`,
            totalRows: records.length
        };
    }

    function getDatasetFreshnessLabel(records) {
        const info = getDatasetFreshnessInfo(records);
        return info.dateText === 'Belum ada data' ? 'Belum ada data' : `Update data s.d. ${info.dateText}`;
    }

    function updateDatasetFreshnessBadges(records, domainName) {
        const info = getDatasetFreshnessInfo(records);
        const dateEl = document.getElementById('sidebarFreshnessDate');
        const subEl = document.getElementById('sidebarFreshnessSub');
        const domLabel = (domainName === 'mobile') ? 'db_Mobile' : 'db_Fixed';
        if (dateEl) dateEl.textContent = info.dateText;
        if (subEl) subEl.textContent = `${domLabel} (${info.totalRows.toLocaleString('id-ID')} baris)`;
    }

    global.getMataTokens = getMataTokens;
    global.getCategoryAccentMeta = getCategoryAccentMeta;
    global.getUnitAccentPalette = getUnitAccentPalette;
    global.hexToRgba = hexToRgba;
    global.setDashboardSkeleton = setDashboardSkeleton;
    global.setTeamInsightsSkeleton = setTeamInsightsSkeleton;
    global.setKipInsightsSkeleton = setKipInsightsSkeleton;
    global.setCompareSkeleton = setCompareSkeleton;
    global.setGuideSkeleton = setGuideSkeleton;
    global.renderActiveFilterChips = renderActiveFilterChips;
    global.toggleMataTheme = toggleMataTheme;
    global.updateThemeToggleButton = updateThemeToggleButton;
    global.getDatasetFreshnessInfo = getDatasetFreshnessInfo;
    global.getDatasetFreshnessLabel = getDatasetFreshnessLabel;
    global.updateDatasetFreshnessBadges = updateDatasetFreshnessBadges;
})(window);
