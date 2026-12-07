import Alpine from 'alpinejs';
window.Alpine = Alpine;

import $ from 'jquery';
window.$ = $;
window.jQuery = $;

import DataTable from 'datatables.net-bs5';

window.DataTable = DataTable;

Alpine.start();

if (document.getElementById('dashboard-chart-data')) {
    import('./dashboard.js');
}