// TRADUCCIÓN DATATABLE
var language = {
  spanish: {
    processing: "Procesando...",
    search: "",
    searchPlaceholder: "Buscar...",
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

function AlternarAdmin(id) {
  // Obtengo el valor actual de la columna (true o false)
  // el cual está en un input hidden, ya que este debe actualizarse con el fin de no tener que recargar la página
  var valor_actual = parseInt($("#usuarios-admin-" + id).val());

  // console.log(id + ": " + valor_actual);

  var premium_buttom = $("#usuarios-premiumbutton-" + id);
  var premium_disabled_buttom = $("#usuarios-disabled-premiumbutton-" + id);
  var activo_buttom = $("#usuarios-activobutton-" + id);
  var activo_disabled_buttom = $("#usuarios-disabled-activobutton-" + id);

  // Petición ajax
  $.ajax({
    // url a la va a atacar la petición ajax
    url:
      "views/ajax/AlternarAdmin.php?id=" + id + "&valor_actual=" + valor_actual,
    // Cabecera
    contentType: "json; charset=utf-8",
    // Protocolo
    type: "POST",
    dataType: "json",
    // Si la petición tiene exito...
    success: function (data) {
      // console.log(data);

      // Si el valor actual es true...
      if (valor_actual == 0) {
        // Se cuenta la cantidad de usuarios que son de tipo admin
        // Si solo hay 1...
        if (data.count == 1) {
          // Salta un error porque la aplicación no puede quedarse sin admin...
          Swal.fire({
            title: "Error",
            text: "No se puede eliminar todos los usuarios de tipo admin",
            icon: "error",
          });
          // Si hay al menos 2...
        } else {
          // Se cambia el texto del botón pulsado a rojo, lo cual indica que el usuario deja de ser admin.
          $("#usuarios-adminbutton-" + id).text("🔴");

          premium_buttom.removeClass("d-none").addClass("d-inline");
          premium_disabled_buttom.removeClass("d-inline").addClass("d-none");
          activo_buttom.removeClass("d-none").addClass("d-inline");
          activo_disabled_buttom.removeClass("d-inline").addClass("d-none");

          // Se cambia el valor del input hidden a false
          $("#usuarios-admin-" + id).val("1");
        }
      } else {
        if (data.update) {
          $("#usuarios-adminbutton-" + id).text("🟢");
          premium_buttom.removeClass("d-inline").addClass("d-none");
          premium_disabled_buttom.removeClass("d-none").addClass("d-inline");
          activo_buttom.removeClass("d-inline").addClass("d-none");
          activo_disabled_buttom.removeClass("d-none").addClass("d-inline");

          $("#usuarios-admin-" + id).val("0");
        } else {
          Swal.fire({
            title: "Error",
            text: "No se puede actualizar el usuario",
            icon: "error",
          });
        }
      }
    },
    error: function (error) {
      console.error("Error al obtener el número de usuarios admin = 0:", error);
      console.log("Error completo:", error);
    },
  });
}

function AlternarPremium(id) {
  // Obtengo el valor del input hidden, el cual tiene el estado actual del usuario (true o false)
  var valor_actual = parseInt($("#usuarios-premium-" + id).val());

  // console.log(id + ": " + valor_actual);

  $.ajax({
    url:
      "views/ajax/AlternarPremium.php?id=" +
      id +
      "&valor_actual=" +
      valor_actual,
    contentType: "json; charset=utf-8",
    type: "POST",
    dataType: "json",
    success: function (data) {
      // console.log(data);

      // console.log("conteo: " + data.count);
      if (data.update) {
        if (valor_actual == 0) {
          $("#usuarios-premiumbutton-" + id).text("🔴");
          $("#usuarios-premium-" + id).val("1");
        } else {
          $("#usuarios-premiumbutton-" + id).text("🟢");
          $("#usuarios-premium-" + id).val("0");
        }
      }
    },
    error: function (error) {
      console.error("Error al obtener el número de usuarios admin = 0:", error);
      console.log("Error completo:", error);
    },
  });
}

function AlternarActivo(id) {
  // Obtengo el valor del input hidden, el cual tiene el estado actual del usuario (true o false)
  var valor_actual = parseInt($("#usuarios-activo-" + id).val());

  // console.log(id + ": " + valor_actual);

  var premium_buttom = $("#usuarios-premiumbutton-" + id);
  var premium_disabled_buttom = $("#usuarios-disabled-premiumbutton-" + id);
  var admin_buttom = $("#usuarios-adminbutton-" + id);
  var admin_disabled_buttom = $("#usuarios-disabled-adminbutton-" + id);

  $.ajax({
    url:
      "views/ajax/AlternarActivo.php?id=" +
      id +
      "&valor_actual=" +
      valor_actual,
    contentType: "json; charset=utf-8",
    type: "POST",
    dataType: "json",
    success: function (data) {
      // console.log("conteo: " + data.count);
      if (data.update) {
        if (valor_actual == 0) {
          console.log(data);
          $("#usuarios-activobutton-" + id).text("🔴");
          $("#usuarios-activo-" + id).val("1");
          premium_buttom.removeClass("d-inline").addClass("d-none");
          premium_disabled_buttom.removeClass("d-none").addClass("d-inline");
          admin_buttom.removeClass("d-inline").addClass("d-none");
          admin_disabled_buttom.removeClass("d-none").addClass("d-inline");
        } else {
          $("#usuarios-activobutton-" + id).text("🟢");
          $("#usuarios-activo-" + id).val("0");
          premium_buttom.removeClass("d-none").addClass("d-inline");
          premium_disabled_buttom.removeClass("d-inline").addClass("d-none");
          admin_buttom.removeClass("d-none").addClass("d-inline");
          admin_disabled_buttom.removeClass("d-inline").addClass("d-none");
        }
      }
    },
    error: function (error) {
      console.error("Error al obtener el número de usuarios admin = 0:", error);
      console.log("Error completo:", error);
    },
  });
}

$(document).ready(function () {
  $("#newUserForm").submit(function (e) {
    e.preventDefault(); // Prevenir el envío del formulario

    // Obtener datos del formulario
    var formData = {
      usuario: $("input[name=usuario]").val(),
      password: $("input[name=password]").val(),
      email: $("input[name=email]").val(),
      tlf: $("input[name=tlf]").val(),
    };

    var formDataJSON = JSON.stringify(formData);

    console.log(formData);

    // Enviar datos mediante AJAX
    $.ajax({
      url: "views/ajax/InsertNewUser.php",
      contentType: "application/json; charset=utf-8",
      type: "POST",
      data: formDataJSON,
      success: function (response) {
        alert(response.insert); // Mostrar mensaje de éxito
        ActualizarTabla("datatable_usuarios", "GetAllUsers.php");
      },
      error: function (error) {
        console.log("Error completo:", error);
        alert("Error al enviar datos");
      },
    });
  });
});

function ActualizarTabla(id_tabla, fichero_consulta) {
  $.ajax({
    type: "GET",
    url: "views/ajax/" + fichero_consulta, // Ruta al archivo PHP que obtiene los datos
    dataType: "json",
    success: function (data) {
      // Aquí puedes actualizar la tabla con los datos recibidos
      // Por ejemplo, si estás utilizando DataTables:
      console.log(data);
      // Destruir el DataTable existente
      var tabla = $("#" + id_tabla).DataTable();
      tabla.destroy();

      // Crear nuevamente el DataTable con los nuevos datos
      $("#" + id_tabla).DataTable({
        data: data.users,
        columns: [
          { data: "id" },
          { data: "usuario" },
          { data: "email" },
          { data: "tlf" },
          { data: "puntos_regalos" },
          { data: "fecha_inicio" },
          { data: "admin" },
          { data: "premium" },
          { data: "activo" },
          // Agrega aquí las demás columnas si es necesario
        ],
        bLengthChange: false,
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
    },
    error: function (error) {
      console.log("Error al obtener datos", error);
    },
  });

}
