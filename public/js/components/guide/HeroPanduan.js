/**
 * Komponen HeroPanduan (pencarian langsung dengan debounce + kontrol reset pencarian)
 */
(function (global) {
    'use strict';

    let searchTimer = null;

    function init(onSearch) {
        const input = document.getElementById('guideSearchInput');
        const clearBtn = document.getElementById('btnClearGuideSearch');
        if (!input) return;

        const updateClearBtn = () => {
            if (clearBtn) clearBtn.style.display = input.value.trim() ? 'inline-flex' : 'none';
        };

        input.addEventListener('input', () => {
            updateClearBtn();
            if (searchTimer) clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                if (typeof onSearch === 'function') onSearch(input.value);
            }, 140);
        });

        updateClearBtn();
    }

    function clearSearch(onSearch) {
        const input = document.getElementById('guideSearchInput');
        const clearBtn = document.getElementById('btnClearGuideSearch');
        if (input) {
            input.value = '';
            input.focus();
        }
        if (clearBtn) clearBtn.style.display = 'none';
        if (typeof onSearch === 'function') onSearch('');
    }

    global.GuideComponents = global.GuideComponents || {};
    global.GuideComponents.HeroPanduan = { init, clearSearch };
})(typeof window !== 'undefined' ? window : globalThis);
