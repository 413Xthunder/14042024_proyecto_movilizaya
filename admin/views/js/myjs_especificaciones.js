$(document).ready(function () {
  // Ocultar el menú contextual al iniciar la página
  $(".dropdown").hide();

  // Cierra el menú contextual al hacer click izquierdo en una fila (por defecto se cierra también cuando haces click fuera de la tabla)
  $("#datatable_usuarios tbody").on("click", "tr", function (e) {
    $(".dropdown").hide();
  });

  // Mostrar menú contextual al hacer clic derecho en una fila
  $("#datatable_usuarios tbody").on("contextmenu", "tr", function (e) {
    // Evitar el menú contextual del navegador
    e.preventDefault();

    // Obtener la posición del click en relación con la tabla
    var relativeX = e.pageX;
    var relativeY = e.pageY;

    // Ajustar la posición vertical del menú contextual en función de la altura de la tabla
    var tableHeight = $("#datatable_usuarios").outerHeight();

    // Mostrar el menú contextual en la posición del click
    // Como el menú contextual está abajo de la página tengo que compensar quitandole una cantidad fija a las coordenadas
    // console.log(e.pageY);
    $("#context-menu")
      .css({
        top: relativeY - tableHeight - 280,
        left: relativeX - 420,
        "z-index": 9999, // Me aseguro de que se encuantra por encima de la tabla y de todo
      })
      .show();

    // Guardar la fila seleccionada
    // var selectedRow = $(this);

    // Guardar el id de la fila seleccionada
    var selectId = $(this).find("td:eq(0)").text();
    // console.log(selectId);

    // Ver carnet de un usuario...
    $("#view").on("click", function () {
      // Ocultar el menú contextual
      $(".dropdown").hide();
    });

    // editar...
    $("#edit").on("click", function () {
      var formData = new FormData();

      formData.append("id", selectId);

      // Recuperar datos mediante AJAX
      $.ajax({
        url: "views/ajax/GetEspecificacion.php",
        contentType: false,
        processData: false,
        type: "POST",
        data: formData,
        success: function (data) {
          console.log(data);

          if (data.state) {
            // Relleno cada input con la información recuperada
            $("input[name='id']").val(data.especifications.id);
            $("input[name='especificacion']").val(
              data.especifications.especificacion
            );

            console.log("GG");

            // Abro el modal de edición
            $.magnificPopup.open({
              items: {
                src: "#editEspecificationFormModal",
                type: "inline",
              },
            });
          } else {
            Swal.fire({
              title: "Error",
              text: "No se pudo obtener la información del usuario",
              icon: "error",
            });
          }
        },
        error: function (error) {
          Swal.fire({
            title: "Error",
            text: "No se pudo editar el usuario",
            icon: "error",
          });
          console.log("Error completo:", error);
        },
      });

      // Ocultar el menú contextual
      $(".dropdown").hide();
    });

    // eliminar...
    $("#delete").on("click", function () {
      var formData = new FormData();

      formData.append("id", selectId);

      ActualizarTablaEspecificacion(
        "datatable_usuarios",
        "DeleteEspecificacion.php",
        formData
      );

      Swal.fire({
        title: "Éxito",
        text: "Borrado éxitoso",
        icon: "success",
      });

      // Ocultar el menú contextual
      $(".dropdown").hide();
    });
  });

  // Ocultar el menú contextual al hacer clic fuera de él
  $(document).on("click", function (e) {
    if (
      !$(e.target).closest(".dropdown").length &&
      !$(e.target).closest("tr").length
    ) {
      $(".dropdown").hide();
    }
  });
});

function EditEspecificacion(formulario) {
  var formData = new FormData();

  formData.append("id", formulario.id.value);
  formData.append("especificacion", formulario.especificacion.value);

  // Recuperar datos mediante AJAX
  $.ajax({
    url: "views/ajax/EditEspecificacion.php",
    contentType: false,
    processData: false,
    type: "POST",
    data: formData,
    success: function (data) {
      if (data.state) {
        $.magnificPopup.close();

        Swal.fire({
          title: "Éxito",
          text: "Actualización éxitosa",
          icon: "success",
        });
      } else {
        Swal.fire({
          title: "Error",
          text: data.error,
          icon: "error",
        });
      }
    },
    error: function (error) {
      Swal.fire({
        title: "Error",
        text: "No se pudo editar el usuario",
        icon: "error",
      });
      console.log("Error completo:", error);
    },
  });
}

function InsertarEspecificacion(formulario) {
  var formData = new FormData();

  formData.append("especificacion", formulario.especificacion.value);

  ActualizarTablaEspecificacion(
    "datatable_usuarios",
    "InsertEspecificacion.php",
    formData
  );

  $(formulario).find(":input").val("");

  $.magnificPopup.close();

  Swal.fire({
    title: "Éxito",
    text: "Inserción éxitosa",
    icon: "success",
  });
}

function ActualizarTablaEspecificacion(
  id_tabla,
  fichero_consulta,
  formData = new FormData(),
) {
  $.ajax({
    url: "views/ajax/" + fichero_consulta, // Ruta al archivo PHP que obtiene los datos
    contentType: false,
    processData: false,
    type: "POST",
    data: formData,
    success: function (data) {
      // console.log(data);

      if (data.state) {
        // Variable para recuperar la página activa y no vuelva a la primera
        var paginaActiva = 0;

        // Obtengo la tabla
        var tabla = $("#" + id_tabla).DataTable();
        // Obtengo la página activa de la tabla antigua
        paginaActiva = tabla.page();
        // Borro la tabla
        tabla.destroy();

        // Crear nuevamente el DataTable con los nuevos datos
        $("#" + id_tabla).DataTable({
          data: data.especifications,
          columns: [
            { data: "id" },
            { data: "especificacion" },
            { data: "numero_asignado" },
          ],
          bLengthChange: false,
          dom: "Bfrtip",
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
                // console.log("Botón de modal clickeado");
                $.magnificPopup.open({
                  items: {
                    src: "#newUserFormModal",
                    type: "inline",
                  },
                });
              },
              className: "bg-secondary rounded-4",
            },
          ],
          language: language.spanish,
        });

        // Obtengo los registros por páginas (igual que en la antigua) y los registros totales de la nueva tabla
        var newtabla = $("#" + id_tabla).DataTable();
        var registrosPorPagina = newtabla.page.info().length;
        var registrosTotales = newtabla.page.info().recordsTotal;

        // console.log(registrosTotales + " <= " + paginaActiva + " * " + registrosPorPagina);

        // Si la página actual no era la primera, y si los registros totales son insuficientes para ocupar la antigua página activa
        // Se va a la página anterior.
        if (
          paginaActiva > 0 &&
          registrosTotales <= paginaActiva * registrosPorPagina
        ) {
          paginaActiva -= 1;
        }
        // console.log(paginaActiva);
        $("#" + id_tabla)
          .DataTable()
          .page(paginaActiva)
          .draw(false);

      }
      else {

        Swal.fire({
          title: "Error",
          text: data.error,
          icon: "error",
        });

      }
    },
    error: function (error) {
      Swal.fire({
        title: "Error",
        text: "No se pudo recargar la tabla",
        icon: "error",
      });
      console.log("Error al obtener datos", error);
    },
  });
}