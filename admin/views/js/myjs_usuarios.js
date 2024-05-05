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

// DATATABLES ADMIN/USUARIO --->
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
          $("#usuarios-adminbutton-" + id).html(
            "<i class='fa-solid fa-circle' style='color: #ff0000;'></i>"
          );

          premium_buttom.removeClass("d-none").addClass("d-inline");
          premium_disabled_buttom.removeClass("d-inline").addClass("d-none");
          activo_buttom.removeClass("d-none").addClass("d-inline");
          activo_disabled_buttom.removeClass("d-inline").addClass("d-none");

          // Se cambia el valor del input hidden a false
          $("#usuarios-admin-" + id).val("1");
        }
      } else {
        if (data.update) {
          $("#usuarios-adminbutton-" + id).html(
            "<i class='fa-solid fa-circle' style='color: #00ff00;'></i>"
          );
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
      Swal.fire({
        title: "Error",
        text: "No se pudo cambiar el estado",
        icon: "error",
      });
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
          $("#usuarios-premiumbutton-" + id).html(
            "<i class='fa-solid fa-circle' style='color: #ff0000;'></i>"
          );
          $("#usuarios-premium-" + id).val("1");
        } else {
          $("#usuarios-premiumbutton-" + id).html(
            "<i class='fa-solid fa-circle' style='color: #00ff00;'></i>"
          );
          $("#usuarios-premium-" + id).val("0");
        }
      }
    },
    error: function (error) {
      Swal.fire({
        title: "Error",
        text: "No se pudo cambiar el estado",
        icon: "error",
      });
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
          // console.log(data);
          $("#usuarios-activobutton-" + id).html(
            "<i class='fa-solid fa-circle' style='color: #ff0000;'></i>"
          );
          $("#usuarios-activo-" + id).val("1");
          premium_buttom.removeClass("d-inline").addClass("d-none");
          premium_disabled_buttom.removeClass("d-none").addClass("d-inline");
          admin_buttom.removeClass("d-inline").addClass("d-none");
          admin_disabled_buttom.removeClass("d-none").addClass("d-inline");
        } else {
          $("#usuarios-activobutton-" + id).html(
            "<i class='fa-solid fa-circle' style='color: #00ff00;'></i>"
          );
          $("#usuarios-activo-" + id).val("0");
          premium_buttom.removeClass("d-none").addClass("d-inline");
          premium_disabled_buttom.removeClass("d-inline").addClass("d-none");
          admin_buttom.removeClass("d-none").addClass("d-inline");
          admin_disabled_buttom.removeClass("d-inline").addClass("d-none");
        }
      }
    },
    error: function (error) {
      Swal.fire({
        title: "Error",
        text: "No se pudo cambiar el estado",
        icon: "error",
      });
      console.log("Error completo:", error);
    },
  });
}

// Insertar un usuario desde la administración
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

    // Recojo el formulario en una variable
    var formulario = this;

    // console.log(formulario);

    // Función para validar el formulario. Se le pasa el formulario, los nombres de los campos y los nombres (inventados por mi) de las reglas que se quiera aplicar
    var validacion = ValidarFormulario(
      formulario,
      ["usuario", "password", "email", "tlf"],
      [
        ["texto_y_numeros", "requerido"],
        ["texto_y_numeros", "sin_espacios", "requerido"],
        ["email"],
        ["telefono"],
      ]
    );

    // Función que imprime los errores del formulario si hay.
    ImprimirErroresEnInputs(formulario, validacion);

    if (validacion.estado) {
      var formDataJSON = JSON.stringify(formData);

      // console.log(formData);

      // Enviar datos mediante AJAX
      $.ajax({
        url: "views/ajax/InsertNewUser.php",
        contentType: "application/json; charset=utf-8",
        type: "POST",
        data: formDataJSON,
        success: function (data) {
          // console.log(data);

          // Quito cualquier emnsaje de error que pueda haber
          $(formulario).find("p.visor-de-error-general").html("");

          // Si el estado es true, y por lo tanto no hay error...
          if (data.respuesta.estado) {
            // Vacío los inputs
            $("input[name=usuario]").val("");
            $("input[name=password]").val("");
            $("input[name=email]").val("");
            $("input[name=tlf]").val("");
            // Cierro el modal
            $.magnificPopup.close();
            // Función que "Actualiza" el datatable de usuarios
            ActualizarTablaUsuarios(
              "datatable_usuarios",
              "ActualizarTablaUsuario.php"
            );
            Swal.fire({
              title: "Éxito",
              text: "Usuario añadido",
              icon: "success",
            });
          } else {
            // Se imprime el error.
            $(formulario)
              .find("p.visor-de-error-general")
              .html(data.respuesta.error);
          }
        },
        error: function (error) {
          Swal.fire({
            title: "Error",
            text: "No se pudo añadir el usuario",
            icon: "error",
          });
          console.log("Error completo:", error);
        },
      });
    }
  });
});

// Ver si puedo generalizar esta función para que actualice cualquier tabla
function ActualizarTablaUsuarios(
  id_tabla,
  fichero_consulta,
  formData = {},
  botones_adicionales_data = { columna: "Ninguna", valor: 0 }
) {
  var formDataJSON = JSON.stringify(formData);

  $.ajax({
    url: "views/ajax/" + fichero_consulta, // Ruta al archivo PHP que obtiene los datos
    contentType: "application/json; charset=utf-8",
    type: "POST",
    data: formDataJSON,
    success: function (data) {
      // Aquí puedes actualizar la tabla con los datos recibidos
      // Por ejemplo, si estás utilizando DataTables:
      // console.log(data);
      // Destruir el DataTable existente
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

      // Vuelvo a imprimir los botones adicionales pasandole la columna y el valor seleccionados para que persitan
      ImprimirBotonesAdicionalesDatatableUsuarios(botones_adicionales_data);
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

// FIN DATATABLES ADMIN/USUARIO <---

// MENÚ CONTEXTUAL (VIEW/EDIT/DELETE) ADMIN/USUARIO --->

// Función que me permite mostrar/ocultar el menú y ver,editar o borrar un usuario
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
      // Construyo un objeto por el cual cada valor va a tener una clave
      var formData = {
        id: selectId,
      };

      // Lo paso a formato JSON
      var formDataJSON = JSON.stringify(formData);

      // Recuperar datos mediante AJAX
      $.ajax({
        url: "views/ajax/GetUserById.php",
        contentType: "application/json; charset=utf-8",
        type: "POST",
        data: formDataJSON,
        success: function (response) {
          var user = response.user[0];
          // console.log(user);

          // Relleno cada input con la información recuperada
          $("input[name=usuario]").val(user.usuario);
          $("input[name=password]").val(user.password);
          $("input[name=email]").val(user.email);
          $("input[name=tlf]").val(user.tlf);
          $("input[name=id]").val(user.id);

          // Abro el modal de edición
          $.magnificPopup.open({
            items: {
              src: "#editUserFormModal",
              type: "inline",
            },
          });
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
      // Construyo un objeto por el cual cada valor va a tener una clave
      var formData = {
        id: selectId,
      };

      // Lo paso a formato JSON
      var formDataJSON = JSON.stringify(formData);

      // Recuperar datos mediante AJAX
      $.ajax({
        url: "views/ajax/DeleteUser.php",
        contentType: "application/json; charset=utf-8",
        type: "POST",
        data: formDataJSON,
        success: function (response) {
          // console.log(response);

          // Función que "Actualiza" el datatable de usuarios
          ActualizarTablaUsuarios(
            "datatable_usuarios",
            "ActualizarTablaUsuario.php"
          );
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

// Funció que recoge los datos del formulario de editar un usuario y los inserta en la BD
$(document).ready(function () {
  $("#editUserForm").submit(function (e) {
    e.preventDefault(); // Prevenir el envío del formulario

    // Obtener datos del formulario
    var formData = {
      id: $("input[name=id]").val(),
      usuario: $("input[name=usuario]").val(),
      password: $("input[name=password]").val(),
      email: $("input[name=email]").val(),
      tlf: $("input[name=tlf]").val(),
    };

    // Recojo el formulario en una variable
    var formulario = this;

    // console.log(formulario);

    // Función para validar el formulario. Se le pasa el formulario, los nombres de los campos y los nombres (inventados por mi) de las reglas que se quiera aplicar
    var validacion = ValidarFormulario(
      formulario,
      ["usuario", "password", "email", "tlf"],
      [
        ["texto_y_numeros", "requerido"],
        ["texto_y_numeros", "sin_espacios", "requerido"],
        ["email"],
        ["telefono"],
      ]
    );

    // Función que imprime los errores del formulario si hay.
    ImprimirErroresEnInputs(formulario, validacion);

    if (validacion.estado) {
      var formDataJSON = JSON.stringify(formData);

      // console.log(formData);

      // Enviar datos mediante AJAX
      $.ajax({
        url: "views/ajax/UpdateUser.php",
        contentType: "application/json; charset=utf-8",
        type: "POST",
        data: formDataJSON,
        success: function (data) {
          // console.log(data);

          // Quito cualquier emnsaje de error que pueda haber
          $(formulario).find("p.visor-de-error-general").html("");

          // Si el estado es true, y por lo tanto no hay error...
          if (data.respuesta.estado) {
            // Cierro el modal
            $.magnificPopup.close();
            // Función que "Actualiza" el datatable de usuarios
            ActualizarTablaUsuarios(
              "datatable_usuarios",
              "ActualizarTablaUsuario.php"
            );
            Swal.fire({
              title: "Éxito",
              text: "Usuario editado",
              icon: "success",
            });
          } else {
            // Se imprime el error.
            $(formulario)
              .find("p.visor-de-error-general")
              .html(data.respuesta.error);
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
  });
});

// FIN MENÚ CONTEXTUAL (VIEW/EDIT/DELETE) ADMIN/USUARIO <---

// FILTRADO ADICIONAL DE DATATABLE ADMIN/USUARIO --->

function ImprimirBotonesAdicionalesDatatableUsuarios(
  botones_adicionales_data = { columna: "Ninguna", valor: 0 }
) {
  // Obtengo los botones del datatable
  var btns_datatable = $(".dt-buttons");
  // console.log(btns_datatable);

  // Pongo la primera letra de la columna en mayúsculas
  botones_adicionales_data.columna =
    botones_adicionales_data.columna.charAt(0).toUpperCase() +
    botones_adicionales_data.columna.slice(1);
  // Le pongo un estilo al botón en función del que tuvise anteriormente
  botones_adicionales_data.estilo =
    botones_adicionales_data.columna != "Ninguna"
      ? "bg-secondary"
      : "bg-outline-secondary";

  // html del botón de seleccion de columna (su valor por defecto)
  var btn_columna_html = `
    <button id="btn_columna" class="dt-button  ms-5 ${botones_adicionales_data.estilo} rounded-4" tabindex="0" aria-controls="datatable_usuarios" type="button">
    <span><span>${botones_adicionales_data.columna}</span></span>
    </button>
  `;

  // html de los radios de valor de columna (su valor por defecto)
  var btns_valor_columna_html = '<span id="btn_valor_columna"></span>';

  // Si la columna es diferente de Ninguna se carga el valor antes de reimprimir los botones
  if (botones_adicionales_data.columna != "Ninguna") {
    btns_valor_columna_html = `
        <span id="btn_valor_columna">
          <input onclick="FiltrarPorColumna('${botones_adicionales_data.columna.toLowerCase()}',0)" type="radio" class="btn-check" name="valor_columna" id="success-outlined" autocomplete="off">
          <label class="btn btn-${
            botones_adicionales_data.valor != 0 ? "outline-success" : "success"
          }" for="success-outlined">Activo</label>

          <input onclick="FiltrarPorColumna('${botones_adicionales_data.columna.toLowerCase()}',1)" type="radio" class="btn-check" name="valor_columna" id="danger-outlined" autocomplete="off">
          <label class="btn btn-${
            botones_adicionales_data.valor != 1 ? "outline-danger" : "danger"
          }" for="danger-outlined">Inactivo</label>

          <input onclick="FiltrarPorColumna('${botones_adicionales_data.columna.toLowerCase()}',2)" type="radio" class="btn-check" name="valor_columna" id="warning-outlined" autocomplete="off">
          <label class="btn btn-${
            botones_adicionales_data.valor != 2 ? "outline-warning" : "warning"
          }" for="warning-outlined">Deshabilitado</label>
        </span>
      `;
  }

  // Añado los botones
  btns_datatable.append(btn_columna_html + btns_valor_columna_html);

  // Elimino el evento en caso de que exista, y así no acumularlos
  $(document).off("click", "#btn_columna");

  // Cuando se hace click sobre el botón de selección de columna
  $(document).on("click", "#btn_columna", function () {
    // Selecciono el botón que acabo de crear
    var btn_columna = $("#btn_columna");

    // Creo un objeto para acceder a las partes variable de los botones (Van rotando)
    var btns_columnas = {
      Ninguna: {
        txt: "Ninguna", // Texto del botón
        color: "bg-outline-secondary", // Color del botón
        next: "Admin", // Indice del siguiente botón
      },
      Admin: {
        txt: "Admin",
        color: "bg-secondary",
        next: "Premium",
      },
      Premium: {
        txt: "Premium",
        color: "bg-secondary",
        next: "Activo",
      },
      Activo: {
        txt: "Activo",
        color: "bg-secondary",
        next: "Ninguna",
      },
    };

    // Recojo el texto del botón actual
    var columna_actual = btn_columna.text().trim();
    // console.log(btns_columnas[columna_actual].next);

    var columna_siguiente = btns_columnas[btns_columnas[columna_actual].next];
    // console.log(columna_siguiente);

    // html del botón de seleccion de columna (su valor por defecto)
    var btn_columna_html =
      `
      <button id="btn_columna" class="dt-button  ms-5 ` +
      columna_siguiente.color +
      ` rounded-4" tabindex="0" aria-controls="datatable_usuarios" type="button">
      <span><span>` +
      columna_siguiente.txt +
      `</span></span>
      </button>
    `;

    // html de los radios de valor de columna (su valor por defecto)
    var btns_valor_columna_html = '<span id="btn_valor_columna"></span>';

    // Si el objeto columna_siguiente es distinto del objeto btns_columnas.Ninguna...
    if (columna_siguiente != btns_columnas.Ninguna) {
      // Se machaca el html para que aparezcan los botones
      btns_valor_columna_html = `
        <span id="btn_valor_columna">
          <input onclick="FiltrarPorColumna('${columna_siguiente.txt.toLowerCase()}',0)" type="radio" class="btn-check" name="valor_columna" id="success-outlined" autocomplete="off">
          <label class="btn btn-outline-success" for="success-outlined">Activo</label>

          <input onclick="FiltrarPorColumna('${columna_siguiente.txt.toLowerCase()}',1)" type="radio" class="btn-check" name="valor_columna" id="danger-outlined" autocomplete="off">
          <label class="btn btn-outline-danger" for="danger-outlined">Inactivo</label>

          <input onclick="FiltrarPorColumna('${columna_siguiente.txt.toLowerCase()}',2)" type="radio" class="btn-check" name="valor_columna" id="warning-outlined" autocomplete="off">
          <label class="btn btn-outline-warning" for="warning-outlined">Deshabilitado</label>
        </span>
      `;
    } else {
      ActualizarTablaUsuarios(
        "datatable_usuarios",
        "ActualizarTablaUsuario.php"
      );
    }

    btn_columna.replaceWith(btn_columna_html);
    $("#btn_valor_columna").replaceWith(btns_valor_columna_html);
  });
}

// Se encarga de inicializar los botones adicionales al datatable de admin/usuario
$(document).ready(function () {
  ImprimirBotonesAdicionalesDatatableUsuarios();
});

function FiltrarPorColumna(columna, valor) {
  // console.log(columna,valor);

  // Obtener datos del formulario
  var formData = {
    columna: columna,
    valor: valor,
  };
  // console.log(formData);

  var botones_adicionales_data = {
    columna: columna,
    valor: valor,
  };

  ActualizarTablaUsuarios(
    "datatable_usuarios",
    "GetUsuariosFiltradosPorColumna.php",
    formData,
    botones_adicionales_data
  );
}

// FIN FILTRADO ADICIONAL DE DATATABLE ADMIN/USUARIO <---
