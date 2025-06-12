/*
Template Name: Velzon - Admin & Dashboard Template
Author: Themesbrand
Website: https://Themesbrand.com/
Contact: Themesbrand@gmail.com
File: datatables init js
*/

// DataTable utilisé dans la plupart des CRUD
document.addEventListener('DOMContentLoaded', function () {
    let table = new DataTable('#example', {
        language: {
            url: 'https://cdn.datatables.net/plug-ins/2.0.7/i18n/fr-FR.json'
        },
        columnDefs: [
            {
                targets: -1, // Cible la dernière colonne
                orderable: false // Désactive le tri
            }
        ],
        initComplete: function() {
            // Injecter les deux CSS directement
            $('<style>')
                .text(`
                    .dataTables_length select { width: 65px !important; padding-left:0rem !}
                    
                    /* Style pour les icônes de tri */
                    table.dataTable thead th.sorting:before,
                    table.dataTable thead th.sorting_asc:before,
                    table.dataTable thead th.sorting_desc:before,
                    table.dataTable thead th.sorting:after,
                    table.dataTable thead th.sorting_asc:after,
                    table.dataTable thead th.sorting_desc:after {
                        margin: 0 !important;
                        padding: 0 !important;
                        top: 50% !important;
                        transform: translateY(-50%) !important;
                    }
                `)
                .appendTo('head');
        }

    });
});



document.addEventListener('DOMContentLoaded', function () {
  let table = new DataTable('#scroll-vertical', {
      "scrollY":        "210px",
      "scrollCollapse": true,
      "paging":         false
    });
    
});

document.addEventListener('DOMContentLoaded', function () {
  let table = new DataTable('#scroll-horizontal', {
      "scrollX": true
    });
});

document.addEventListener('DOMContentLoaded', function () {
  let table = new DataTable('#alternative-pagination', {
      "pagingType": "full_numbers"
    });
});

$(document).ready(function() {
    var t = $('#add-rows').DataTable();
    var counter = 1;
 
    $('#addRow').on( 'click', function () {
        t.row.add( [
            counter +'.1',
            counter +'.2',
            counter +'.3',
            counter +'.4',
            counter +'.5',
            counter +'.6',
            counter +'.7',
            counter +'.8',
            counter +'.9',
            counter +'.10',
            counter +'.11',
            counter +'.12'
        ] ).draw( false );
 
        counter++;
    } );
 
    // Automatically add a first row of data
    $('#addRow').click();
});


//fixed header
document.addEventListener('DOMContentLoaded', function () {
  let table = new DataTable('#fixed-header', {
      "fixedHeader": true
    });
    
}); 

//modal data datables
document.addEventListener('DOMContentLoaded', function () {
  let table = new DataTable('#model-datatables', {
      responsive: {
            details: {
                display: $.fn.dataTable.Responsive.display.modal( {
                    header: function ( row ) {
                        var data = row.data();
                        return 'Details for '+data[0]+' '+data[1];
                    }
                } ),
                renderer: $.fn.dataTable.Responsive.renderer.tableAll( {
                    tableClass: 'table'
                } )
            }
        }
    });
    
}); 

//Datatable avec les boutons de modification
document.addEventListener('DOMContentLoaded', function () {
  let table = new DataTable('#buttons-datatables', {
        language: {
            url: 'https://cdn.datatables.net/plug-ins/2.0.7/i18n/fr-FR.json'
        },
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'copy',
                className: 'btn btn-sm btn-outline-secondary',
                text: '<i class="fas fa-copy"></i> Copier'
            },
            {
                extend: 'csv',
                className: 'btn btn-sm btn-outline-primary',
                text: '<i class="fas fa-file-csv"></i> CSV'
            },
            {
                extend: 'excel',
                className: 'btn btn-sm btn-outline-success',
                text: '<i class="fas fa-file-excel"></i> Excel'
            },
            {
                extend: 'pdf',
                className: 'btn btn-sm btn-outline-danger',
                text: '<i class="fas fa-file-pdf"></i> PDF'
            },
            {
                extend: 'print',
                className: 'btn btn-sm btn-outline-info',
                text: '<i class="fas fa-print"></i> Imprimer'
            }
            // 'copy', 'csv', 'excel', 'print', 'pdf'
        ]
    });
}); 

//buttons exmples
document.addEventListener('DOMContentLoaded', function () {
  let table = new DataTable('#ajax-datatables', {
        "ajax": 'assets/json/datatable.json'
    });
}); 