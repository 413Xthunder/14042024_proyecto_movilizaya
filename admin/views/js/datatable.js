// TRADUCCIÓN DATATABLE
var language = {
  spanish: {
    processing: "Procesando...",
    search: "",
    searchPlaceholder: 'Buscar...',
    lengthMenu: "Mostrar _MENU_ elementos",
    info: "Mostrando elementos del _START_ al _END_ de un total de _TOTAL_",
    infoEmpty: "Mostrando elementos del 0 al 0 de un total de 0",
    infoFiltered: "(filtrado de _MAX_ elementos en total)",
    infoPostFix: "",
    loadingRecords: "Cargando...",
    zeroRecords: "No se encontraron elementos",
    emptyTable: "No hay datos disponibles en la tabla",
    paginate: {
      first: "Primero",
      previous: "Anterior",
      next: "Siguiente",
      last: "Último",
    },
  },
};

// FIN TRADUCCIÓN DATATABLE

$(document).ready(function () {
  // DATATABLE USUARIOS
  var datatable_usuarios = $("#datatable_usuarios").DataTable({
    // Botones...
    dom: 'Bfrtip',
    buttons: [
        {
            text: '<span style="font-size: 1.5em"><i class="fas fa-file-excel"></i></span>',
            extend: "excelHtml5",
            title: "Exportar a exel",
            filename: "Usuarios",
            className: "bg-secondary rounded-4",
        },
        {
            text: '<span style="font-size: 1.5em"><i class="fas fa-file-pdf"></i></span>',
            extend: "pdfHtml5",
            title: "Usuarios en MovilizaYa",
            filename: "Usuarios",
            className: "bg-secondary rounded-4",
        },
        {
            text: '<span><i class="fas fa-copy"></i></span>',
            extend: "copyHtml5",
            className: "bg-secondary rounded-4",
        },
        {
            text: '<span><i class="fas fa-plus"></i></span>',
            action: function (e, dt, node, config) {
              console.log("Botón de modal clickeado");
              $.magnificPopup.open({
                items: {
                    src: '#newUserFormModal',
                    type: 'inline'
                }
            });
            },
            className: "bg-secondary rounded-4",
        },
    ],
    // Determina si aparece el input "Mostrando X elementos"
    bLengthChange: false,
    // Determina si aparece "Mostrando elementos del X al Y de un total de Z"
    bInfo: true,
    // Determina si se hace paginación
    paging: true,
    // Traducción
    language: language.spanish,
  });
  // FIN DATATABLE USUARIOS
});
