import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

import DataTable from 'datatables.net-bs5';
window.DataTable = DataTable;

// Predvolené slovenské texty pre všetky inštancie DataTables 3 na webe
Object.assign(DataTable.defaults, {
    language: {
        search: 'Hľadať:',
        lengthMenu: 'Zobraziť _MENU_ záznamov',
        info: 'Zobrazujem _START_ až _END_ z _TOTAL_ záznamov',
        infoEmpty: 'Zobrazujem 0 až 0 z 0 záznamov',
        infoFiltered: '(filtrované z celkového počtu _MAX_ záznamov)',
        zeroRecords: 'Nenašli sa žiadne vyhovujúce záznamy',
        emptyTable: 'V tabuľke nie sú k dispozícii žiadne dáta',
        paginate: {
            first: 'Prvá',
            previous: 'Predchádzajúca',
            next: 'Ďalšia',
            last: 'Posledná',
        },
    },
});

import Chart from 'chart.js/auto';
window.Chart = Chart;
