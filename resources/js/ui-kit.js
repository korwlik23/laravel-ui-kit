/*
 * laravel-ui-kit — behaviour for the kit layouts. Import once from the app's resources/js/app.js:
 *
 *   import '../../vendor/korwlik23/laravel-ui-kit/resources/js/ui-kit.js';
 *
 * Components use Alpine (x-data); the app imports and starts Alpine itself.
 * The dark-mode / large-text classes are applied before paint by layouts/base.blade.php.
 */

window.toggleDarkMode = function () {
    const dark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('darkMode', String(dark));
};

window.toggleLargeText = function () {
    const root = document.documentElement;
    if (root.dataset.forceLargeText === 'true') {
        return; // forced on by the server (e.g. senior users) — the toggle cannot switch it off
    }
    const enabled = root.classList.toggle('large-text');
    localStorage.setItem('largeTextMode', String(enabled));
    syncLargeTextButton();
};

window.toggleSidebar = function () {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    if (!sidebar) {
        return;
    }
    sidebar.classList.toggle('-translate-x-full');
    if (overlay) {
        overlay.classList.toggle('hidden');
    }
};

function syncLargeTextButton() {
    const button = document.getElementById('large-text-toggle');
    if (button) {
        button.setAttribute('aria-pressed', String(document.documentElement.classList.contains('large-text')));
    }
}

// <x-sidebar-group>: open/closed state per group survives page loads; a group holding the
// active link always starts open.
const SIDEBAR_GROUPS_KEY = 'sidebar-groups';

function readSidebarGroups() {
    try {
        return JSON.parse(localStorage.getItem(SIDEBAR_GROUPS_KEY)) || {};
    } catch {
        return {};
    }
}

function initSidebarGroups(root = document) {
    root.querySelectorAll('[data-sidebar-group]').forEach((group) => {
        if (group.dataset.sidebarGroupReady === 'true') {
            return;
        }
        group.dataset.sidebarGroupReady = 'true';

        const id = group.getAttribute('data-sidebar-group');
        const button = group.querySelector('[data-group-toggle]');
        const panel = group.querySelector('[data-group-panel]');
        const chevron = group.querySelector('[data-chevron]');
        const saved = readSidebarGroups()[id];
        let open = group.getAttribute('data-active') === '1' || saved === undefined || saved === true;

        const apply = () => {
            panel.style.gridTemplateRows = open ? '1fr' : '0fr';
            button.setAttribute('aria-expanded', String(open));
            chevron?.classList.toggle('rotate-90', open);
        };
        apply();

        button.addEventListener('click', () => {
            open = !open;
            apply();
            const state = readSidebarGroups();
            state[id] = open;
            try {
                localStorage.setItem(SIDEBAR_GROUPS_KEY, JSON.stringify(state));
            } catch {
                // storage blocked — the group still toggles for this page
            }
        });
    });
}

// <x-ui.table mobile-cards>: give each cell its column header as data-label unless set.
function labelResponsiveTableCells(root = document) {
    root.querySelectorAll('table.table-responsive-cards').forEach((table) => {
        if (table.dataset.responsiveLabeled === 'true') {
            return;
        }
        const headers = Array.from(table.querySelectorAll('thead th')).map((th) => th.textContent.trim());
        if (headers.length === 0) {
            return;
        }
        table.querySelectorAll('tbody tr').forEach((row) => {
            row.querySelectorAll(':scope > td').forEach((td, i) => {
                if (headers[i] && !td.hasAttribute('data-label') && !td.hasAttribute('colspan')) {
                    td.setAttribute('data-label', headers[i]);
                }
            });
        });
        table.dataset.responsiveLabeled = 'true';
    });
}

function init() {
    syncLargeTextButton();
    initSidebarGroups();
    labelResponsiveTableCells();
    document.getElementById('sidebar-overlay')?.addEventListener('click', window.toggleSidebar);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}

export { initSidebarGroups, labelResponsiveTableCells };
