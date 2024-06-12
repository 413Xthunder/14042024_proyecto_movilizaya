function MostrarFormulario(formulario_a_mostrar) {
  //   console.log(formulario_a_mostrar);

  // Html del formulario de registro
  var html_formulario_registro = `
        <form class="p-5 formulario-registro-login" action="#" method="post">

            <div class="mb-3">
                <h2 class="titulo">¡Registrate ya!</h2>
            </div>
            <p class="text-danger visor-de-error-general"></p>

            <div class="mb-3">
                <label for="usuario" class="form-label">Usuario</label>
                <input data-codigo="0" type="text" class="form-control" name="usuario" id="usuario">
                <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="0"></ul>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input data-codigo="1" type="password" class="form-control" name="password" id="password" autocomplete="current-password">
                <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="1"></ul>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input data-codigo="2" type="text" class="form-control" name="email" id="email" autocomplete="username">
                <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="2"></ul>
            </div>

            <div class="mb-3">
                <label for="tlf" class="form-label">Teléfono</label>
                <input data-codigo="3" type="text" class="form-control" name="tlf" id="tlf">
                <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="3"></ul>
            </div>

            <div class="mb-3">

                <button type="button" id="btn-registrase" class="btn bg-secondary">Registrarse</button>
                <button type="button" class="btn bg-secondary" data-bs-dismiss="modal">Close</button>

            </div>

        </form>
    `;

  // Html del formulario de login
  var html_formulario_login = `
    <form id="formulario-login" class="p-5 formulario-registro-login" action="#" method="post">

        <div class="mb-3">
            <h2 class="titulo">Bienvenido</h2>
        </div>
        <p class="text-danger visor-de-error-general"></p>


        <div class="mb-3">
            <label for="usuario" class="form-label">Usuario</label>
            <input data-codigo="0" type="text" class="form-control" name="usuario" id="usuario" autocomplete="username">
            <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="0"></ul>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input data-codigo="1" type="password" class="form-control" name="password" id="password" autocomplete="current-password">
            <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="1"></ul>
        </div>

        <div class="mb-3">

            <button type="button" id="btn-login" class="btn bg-secondary">Iniciar sesión</button>
            <button type="button" class="btn bg-secondary" data-bs-dismiss="modal">Close</button>

        </div>


    </form>
`;

  var formularios = {
    0: html_formulario_registro,
    1: html_formulario_login,
  };

  // Obtengo la sección donde irá el formulario
  var formulario = $("#formularios_registro_y_login");

  formulario.html(formularios[formulario_a_mostrar]);

  if (formulario_a_mostrar == 0) {
    // Cambio los estilos de los botones
    $("#btn_pestaña_0")
      .removeClass("bg-outline-secondary")
      .addClass("bg-secondary");
    $("#btn_pestaña_1")
      .removeClass("bg-secondary")
      .addClass("bg-outline-secondary");
    //   Vuelvo a añadir eñ evento al nuevo botón
    $("#btn-registrase").on("click", Registrase);
  } else {
    // Cambio el estilo de los botones
    $("#btn_pestaña_0")
      .removeClass("bg-secondary")
      .addClass("bg-outline-secondary");
    $("#btn_pestaña_1")
      .removeClass("bg-outline-secondary")
      .addClass("bg-secondary");
    //   Vuelvo a añadir eñ evento al nuevo botón
    $("#btn-login").on("click", Loguearse);
  }
}

// Se añade el evento al botón de registrarse
$(document).ready(function () {
  $("#btn-registrase").on("click", Registrase);
});

// Función que determina el formulario que se va a mostrar por defecto
$(document).ready(function () {
  MostrarFormulario(1);
});

function Registrase() {
  // console.log(this.form.usuario.value);
  // Recojo el formulario...
  var formulario = this.form;

  // Función para validar el formulario. Se le pasa el formulario, los nombres de los campos y los nombres (inventados por mi) de las reglas que se quiera aplicar
  var validacion = ValidarFormulario(
    this.form,
    ["usuario", "password", "email", "tlf"],
    [
      ["texto_y_numeros", "requerido"],
      ["texto_y_numeros", "sin_espacios", "requerido"],
      ["email", "requerido"],
      ["telefono"],
    ]
  );

  // Función que imprime los errores del formulario si hay.
  ImprimirErroresEnInputs(formulario, validacion);

  // Si el estado de la validación es true, y por lo tanto no hay errores...
  if (validacion.estado) {
    //   Recojo los datos del formulario
    var formData = {
      usuario: formulario.usuario.value,
      password: formulario.password.value,
      email: formulario.email.value,
      tlf: formulario.tlf.value.trim() != "" ? formulario.tlf.value : null,
    };

    //   Paso los datos a cadena
    var formDataJSON = JSON.stringify(formData);

    //   Petición para registrase
    $.ajax({
      url: "views/ajax/RegistrarUsuario.php",
      contentType: "application/json; charset=utf-8",
      type: "POST",
      data: formDataJSON,
      success: function (data) {
        // console.log(data);

        // Quito cualquier emnsaje de error que pueda haber
        $(formulario).find("p.visor-de-error-general").html("");

        // Si el estado es true, y por lo tanto no hay error...
        if (data.respuesta.estado) {
          // vacío los inputs del formulario
          $(formulario).find(":input").val("");

          // Se cambia el formulario de registro por el de login...
          MostrarFormulario(1);

          Swal.fire({
            title: "Éxito",
            text: "Te has registrado correctamente",
            icon: "success",
          });

          // Muestro el formulario de inicio de sesión
          MostrarFormulario(1);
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
        console.log("Error al obtener datos", error);
      },
    });
  }
}

function Loguearse() {
  // Recojo el formulario en una variable, ya dentro de la petición ajax this cambia de significado
  var formulario = this.form;

  // Función para validar el formulario. Se le pasa el formulario, los nombres de los campos y los nombres (inventados por mi) de las reglas que se quiera aplicar
  var validacion = ValidarFormulario(
    formulario,
    ["usuario", "password"],
    [
      ["texto_y_numeros", "requerido"],
      ["texto_y_numeros", "sin_espacios", "requerido"],
    ]
  );

  // Función que imprime los errores del formulario si hay.
  ImprimirErroresEnInputs(formulario, validacion);

  // Si el estado de la validación es true, y por lo tanto no hay errores...
  if (validacion.estado) {
    //   Recojo los datos del formulario
    var formData = {
      usuario: formulario.usuario.value,
      password: formulario.password.value,
    };

    //   Paso los datos a cadena
    var formDataJSON = JSON.stringify(formData);

    //   Petición para registrase
    $.ajax({
      url: "views/ajax/Loguarse.php",
      contentType: "application/json; charset=utf-8",
      type: "POST",
      data: formDataJSON,
      success: function (data) {
        // Quito cualquier emnsaje de error que pueda haber
        $(formulario).find("p.visor-de-error-general").html("");

        // Si el estado es true, y por lo tanto no hay error...
        if (data.respuesta.estado) {
          if (data.respuesta.rol != null) {
            window.location = "inicio";
          } else {
            var html_boton_modal_selector_de_rol = `
              <button type="button" class="border-0 bg-transparent col-6 d-block m-auto" data-bs-toggle="modal" data-bs-target="#SelecciónRolUsuario">
                  <div class="card border border-dark text-center card-rol" style="width:100%">
                      <img style="width:8vw; padding-top: 20px" src="https://cdn-icons-png.flaticon.com/256/6101/6101519.png" class="card-img-top m-auto" alt="...">
                      <div class="card-body">
                          <h3 class="titulo p-2">Elegir rol</h3> 
                      </div>
                  </div>
              </button>
            `;

            // Cambio el formulario por un botón que habrirá el modal, ya que en este punto el usuario estará logueado
            $("#registro-login").html(html_boton_modal_selector_de_rol);

            // Cambio el contenido del navbar
            $("#navbar-list").html(
              `
              <li class="nav-item"> <a class="nav-link nav-bar-item px-0" href="#conecta-con-otros" title="conecta-con-otros">Conecta con otros</a></li>
              <li class="nav-item"> <a class="nav-link nav-bar-item px-0" href="#sobre-nosotros" title="sobre-nosotros">Sobre nosotros</a></li>
              <li class="nav-item"> <a class="nav-link nav-bar-item px-0" onclick="$('#SelecciónRolUsuario').modal('show')" title="registro-login">Seleccionar rol</a></li>
              <li class="nav-item"> <a class="nav-link nav-bar-item px-0" href="cerrar-sesion">Cerrar sesión</a></li>
              <li class="nav-item"> <a class="nav-link nav-bar-item px-0" href="#page-top"><span style="color:#e8a474;">${formData.usuario}</span></a></li>
              `
            );

            // Elimina el atributo onclick del botón, por lo que se elimina el evento
            $("#btn-entrar").removeAttr("onclick");

            // Le añado el nuevo evento para abrir el modal de rol
            $("#btn-entrar").on("click", function () {
              $("#SelecciónRolUsuario").modal("show");
            });

            // Se esconde el modal de logueo/registro
            $("#Registro-Logueo").modal("hide");

            // Se muestra el modal de selección de rol
            $("#SelecciónRolUsuario").modal("show");
          }
        }
        // Si es false...
        else {
          // Se imprime el error.
          $(formulario)
            .find("p.visor-de-error-general")
            .html(data.respuesta.error);
        }
      },
      error: function (error) {
        Swal.fire({
          title: "Error",
          text: "No se pudo iniciar sesión",
          icon: "error",
        });
        console.log("Error al obtener datos", error);
      },
    });
  }
}

function ValidarFormulario(formulario, inputs_names, ids_expresiones) {
  var validacion = {
    estado: true,
    errores: [],
  };

  var i = 0;

  // Recorro los arrays de grupos de ids de validacion
  ids_expresiones.forEach((ids) => {
    // Obtengo el código de cada input, ya que si los campos de formulario fueran variables se perdería la referencia a estos...
    codigo = formulario[inputs_names[i]].getAttribute("data-codigo");

    // Inicio un array de errores vacío
    validacion.errores[codigo] = [];

    // Recorro cada id de validación
    ids.forEach((id) => {
      if (id == "texto") {
        if (
          formulario[inputs_names[i]].value != "" &&
          !/^[a-zA-ZáéíóúÁÈÌÒÙñÑ.,;-¿?¡!() ]*$/.test(
            formulario[inputs_names[i]].value
          )
        ) {
          validacion.estado = false;
          validacion.errores[codigo].push(
            "El campo " +
              inputs_names[i].replace("_", " ") +
              " solo puede contener letras"
          );
        }
      }

      if (id == "numeros") {
        if (
          formulario[inputs_names[i]].value != "" &&
          !/^[0-9. ]*$/.test(formulario[inputs_names[i]].value)
        ) {
          validacion.estado = false;
          validacion.errores[codigo].push(
            "El campo " +
              inputs_names[i].replace("_", " ") +
              " solo puede contener números"
          );
        }
      }

      // No admite ningún espacio en blanco
      if (id == "sin_espacios") {
        if (
          formulario[inputs_names[i]].value != "" &&
          !/^\S+$/.test(formulario[inputs_names[i]].value)
        ) {
          validacion.estado = false;
          validacion.errores[codigo].push(
            "El campo " +
              inputs_names[i].replace("_", " ") +
              " no admite espacios en blanco"
          );
        }
      }

      // Texto y números
      if (id == "texto_y_numeros") {
        if (
          formulario[inputs_names[i]].value != "" &&
          !/^[a-zA-Z0-9áéíóúÁÈÌÒÙñÑ.,;-¿?¡!() ]*$/.test(
            formulario[inputs_names[i]].value
          )
        ) {
          validacion.estado = false;
          validacion.errores[codigo].push(
            "El campo " +
              inputs_names[i].replace("_", " ") +
              " solo puede contener letras y números"
          );
        }
      }

      // Texto y números
      if (id == "email") {
        if (
          formulario[inputs_names[i]].value != "" &&
          !/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(
            formulario[inputs_names[i]].value
          )
        ) {
          validacion.estado = false;
          validacion.errores[codigo].push(
            "El campo " +
              inputs_names[i].replace("_", " ") +
              " no es un email válido"
          );
        }
      }

      // Requerido
      if (id == "requerido") {
        if (formulario[inputs_names[i]].value == "") {
          validacion.estado = false;
          validacion.errores[codigo].push(
            "El campo " + inputs_names[i].replace("_", " ") + " es requerido"
          );
        }
      }

      // Teléfono
      if (id == "telefono") {
        if (
          formulario[inputs_names[i]].value != "" &&
          !/^[0-9]{9}$/.test(formulario[inputs_names[i]].value)
        ) {
          validacion.estado = false;
          validacion.errores[codigo].push(
            "El campo " +
              inputs_names[i].replace("_", " ") +
              " no es un teléfono válido"
          );
        }
      }

      if (id == "fecha") {
        if (
          formulario[inputs_names[i]].value != "" &&
          new Date(formulario[inputs_names[i]].value) == "Invalid Date"
        ) {
          validacion.estado = false;
          validacion.errores[codigo].push(
            "El campo " +
              inputs_names[i].replace("_", " ") +
              " no es una fecha válida"
          );
        }
      }

      if (id == "imagen") {
        if (
          formulario[inputs_names[i]].value != "" &&
          formulario[inputs_names[i]].files[0].type.slice(0, 5) != "image"
        ) {
          validacion.estado = false;
          validacion.errores[codigo].push(
            "El campo " +
              inputs_names[i].replace("_", " ") +
              " no es una imagen válida"
          );
        }
      }

      if (id == "hora") {
        var hora = formulario[inputs_names[i]].value;
        var horaRegex = /^([01]\d|2[0-3]):([0-5]\d)$/;

        if (hora != "" && !horaRegex.test(hora)) {
          validacion.estado = false;
          validacion.errores[codigo].push(
            "El campo " +
              inputs_names[i].replace("_", " ") +
              " no es una hora válida"
          );
        }
      }
    });

    i++;
  });

  // console.log(validacion)

  return validacion;
}

// TRABAJA SOBRE TODO CON EL OBJETO DEVUELTO POR LA FUNCIÓN ValidarFormulario()
function ImprimirErroresEnInputs(formulario, validacion) {
  validacion.errores.forEach(function (errores_campo, codigo) {
    $(formulario)
      .find("ul[data-para-el-codigo='" + codigo + "']")
      .html("");

    errores_campo.forEach((error) => {
      $(formulario)
        .find("ul[data-para-el-codigo='" + codigo + "']")
        .append("<li>" + error + "</li>");
    });
  });
}

function FijarRol(rol) {
  $("#card-rol-" + rol).addClass("fijar-card-rol");
  $("#rol-" + rol).prop("checked", true);

  if (rol == 0) {
    $("#card-rol-" + (rol + 1)).removeClass("fijar-card-rol");
    $("#rol_id").val("1");
  } else {
    $("#card-rol-" + (rol - 1)).removeClass("fijar-card-rol");
    $("#rol_id").val("2");
  }
}

// Función que alterna estre habilitar o inhabilitar el input "fecha_ultima_revision" del formulario de registro de vehículos
$(document).ready(function () {
  $("#registrarvehiculo-switch").on("click", function () {
    // Si el checkbox está marcado...
    if ($(this).prop("checked")) {
      // Se oculta el bloque correspondiente del formulario
      $("#registrarvehiculo-contenedor").removeClass("d-none");
    }
    // Si no lo está...
    else {
      // Se muestra el bloque correspondiente del formulario
      $("#registrarvehiculo-contenedor").addClass("d-none");
    }

    // Si el checkbox está marcado activa el input, si no lo desactiva
    $("#fecha_ultima_revision").prop("disabled", !$(this).prop("checked"));
  });
});

function PrevisualizarImagen(formulario, codigo_visor, imageUrl = null) {
  // console.log(formulario);

  // Si no se ha pasado la ruta de la imagen se intenta sacr de un input file del mismo formulario...
  // Obtengo la imagen cargada en el input file
  var file = $(formulario).find(".registrarvehiculo-file").prop("files")[0];
  // console.log(file);

  // Si se ha cargado la image...
  if (file && file.type.slice(0, 4)) {
    // Crear un objeto de archivo URL para la imagen seleccionada
    var imageUrl = URL.createObjectURL(file);

    // console.log(imageUrl);
  }

  // Se inprime la imagen y su descriptción en el div de previsualización que tenga su mismo codigo_visor
  $(formulario)
    .find("div[data-visor-preview='" + codigo_visor + "']")
    .html(
      "<img class='previe-visor' src='" +
        imageUrl +
        "'> <p class='titulo'>" +
        file.name +
        " (" +
        (file.size / (1024 * 1024)).toFixed(2) +
        " Mb)</p>"
    );
  //  Se cambia el texto y fondo del botón de subir una imagen
  $("#registrarvehiculo-boton-file").html("Cambiar foto...");
  $("#registrarvehiculo-boton-file")
    .removeClass("bg-outline-secondary")
    .addClass("bg-secondary");

  // console.log(file);
}

// Función para registrar un vehículo
$(document).ready(function () {
  $("#btn-registrar-vehiculo").on("click", function () {
    // Guardo el formulario en una variable
    var formulario = this.form;
    // Calculo los campos en función de si el input fecha_ultima_revision está desactivado o no
    var campos = formulario.fecha_ultima_revision.disabled
      ? ["matricula", "tipo", "descripcion", "fecha_matriculacion", "imagen"]
      : [
          "matricula",
          "tipo",
          "descripcion",
          "fecha_ultima_revision",
          "fecha_matriculacion",
          "imagen",
        ];
    // Calculo las reglas a aplicar en función de si el input fecha_ultima_revision está desactivado o no
    var reglas = formulario.fecha_ultima_revision.disabled
      ? [
          ["requerido", "texto_y_numeros"],
          ["requerido", "texto"],
          ["requerido", "texto_y_numeros"],
          ["requerido", "fecha"],
          ["requerido", "imagen"],
        ]
      : [
          ["requerido", "texto_y_numeros"],
          ["requerido", "texto"],
          ["requerido", "texto_y_numeros"],
          ["requerido", "fecha"],
          ["requerido", "fecha"],
          ["requerido", "imagen"],
        ];

    var validacion = ValidarFormulario(formulario, campos, reglas);

    ImprimirErroresEnInputs(formulario, validacion);

    if (validacion.estado) {
      //   Recojo los datos del formulario
      var formData = new FormData();

      formData.append("matricula", formulario.matricula.value);
      formData.append("tipo", formulario.tipo.value);
      formData.append("descripcion", formulario.descripcion.value);
      formData.append(
        "fecha_matriculacion",
        formulario.fecha_matriculacion.value
      );
      formData.append("imagen", formulario.imagen.files[0]);

      if (!formulario.fecha_ultima_revision.disabled) {
        formData.append(
          "fecha_ultima_revision",
          formulario.fecha_ultima_revision.value
        );
      }

      // Cojo los valores (ids) de las especificaciones seleccionadas
      var especificaciones = $(formulario)
        .find("input[name='especificaciones[]']")
        .map((index, elemento) => {
          // El index por algún motivo es importante (No quitar)
          if (elemento.checked) {
            return elemento.value;
          }
        })
        .get(); // get() pasa de un objeto JQuery a un array de JS puro

      formData.append("especificaciones", especificaciones);

      //   Petición para registrase
      $.ajax({
        url: "views/ajax/RegistrarVehiculo.php",
        contentType: false,
        processData: false,
        type: "POST",
        data: formData,
        success: function (data) {
          // console.log(data);

          // Quito cualquier emnsaje de error que pueda haber
          $(formulario).find("p.visor-de-error-general").html("");

          var fecha_estima_siguiente_revision = calcularFechaSiguienteRevision(
            formulario.tipo.value,
            formulario.fecha_ultima_revision.value,
            formulario.fecha_matriculacion.value
          );

          // Si el estado es true, y por lo tanto no hay error...
          if (data.respuesta.estado) {
            var html_acordeon_vehiculo = `
              <div id="acordeon-${
                data.respuesta.requeridos.last_insert_vehiculo_id
              }" class="accordion-item mb-3 rounded-4">
                  <h2 class="accordion-header rounded-top-4">
                      <button class="accordion-button bg-primary rounded-top-4" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapse-${
                        data.respuesta.requeridos.last_insert_vehiculo_id
                      }" aria-expanded="true" aria-controls="panelsStayOpen-collapse-${
              data.respuesta.requeridos.last_insert_vehiculo_id
            }">
                          <img style="width:6vw" class="rounded-circle" src="views/img/vehiculos/${
                            data.respuesta.requeridos.nombre_archivo
                          }" alt="" />
                          <h4 class="ms-2"><b>Matrícula:</b> ${
                            formulario.matricula.value
                          }</h4>
                      </button>
                  </h2>
                  <div id="panelsStayOpen-collapse-${
                    data.respuesta.requeridos.last_insert_vehiculo_id
                  }" class="accordion-collapse collapse">
                      <div class="accordion-body rounded-bottom-4" style="border: 2px solid #fce2af">

                          <div class="row">

                              <div class="col-6">

                                  <p><b>Descripcion: </b>${
                                    formulario.descripcion.value
                                  }</p>
                                  <p><b>Tipo: </b>${formulario.tipo.value}</p>
                                  <p><b>Fecha matriculación:</b> ${formaterFecha(
                                    new Date(
                                      formulario.fecha_matriculacion.value
                                    )
                                  )}</p>
                                  <p><b>Fecha última revisión:</b> `;

            if (!formulario.fecha_ultima_revision.disabled) {
              html_acordeon_vehiculo += formaterFecha(
                new Date(formulario.fecha_ultima_revision.value)
              );
            }

            html_acordeon_vehiculo += `</p>
                                  <p><b>Fecha estimada de la siguiente ITV:</b> ${formaterFecha(
                                    fecha_estima_siguiente_revision
                                  )} </p>
                                  
                              </div>
                              
                              <div class="col-6">

                                  <p><b>Especificaciones (${
                                    especificaciones.length
                                  }):</b> </p> `;

            especificaciones.forEach(function (id) {
              // console.log($("#btn-check-" + id).text());

              html_acordeon_vehiculo += `<button style="cursor: default" type="button" class="btn bg-secondary m-1 col-5">${$(
                formulario
              )
                .find("label[for='btn-check-" + id + "']")
                .text()}</button> `;
            });

            html_acordeon_vehiculo += `</div>

                              <button class="col mx-2 my-2 btn btn-warning" onclick="AbrirFormularioEdicionVehiculo('${data.respuesta.requeridos.last_insert_vehiculo_id}')">Editar</button>
                              <button class="col mx-2 my-2 btn btn-danger" onclick="EliminarVehiculo('${data.respuesta.requeridos.last_insert_vehiculo_id}')">Eliminar</button>

                              <p class="visor-de-error-general"></p>

                          </div>

                      </div>
                  </div>
              </div>
            `;

            // Si hay algún elemento con este id se reemplaza...
            if ($("#sin-vehiculo").length > 0) {
              $("#sin-vehiculo").replaceWith(
                '<div class="accordion" id="AcordeonVehiculos"></div>'
              );

              $("#txt-new-post").text(`¡Aun no has publicado nada!`);

              $("#botonera-new-post").html(`
                <button class="btn btn-gradient fs-8 d-inline-flex" id="btn-publicacion-in" onclick="AlternarFormularioNuevaPublicacion(true)"><span>Nueva publicación</span></button>
                <button class="btn btn-gradient fs-8 d-none" id="btn-publicacion-out" onclick="AlternarFormularioNuevaPublicacion(false)"><span>Cancelar publicación</span></button>
                `);
            }

            $("#AcordeonVehiculos").append(html_acordeon_vehiculo);

            $("#new-post-imgs_car")
              .append(`<img id="new-post-img_car-${data.respuesta.requeridos.last_insert_vehiculo_id}" onclick="
                $('#formularioNuevaPublicacion').find('#vehiculo_img').val('${data.respuesta.requeridos.nombre_archivo}');
                $('#formularioNuevaPublicacion').find('input[name='+'vehiculo'+']').val('${data.respuesta.requeridos.last_insert_vehiculo_id}');
                $('#formularioNuevaPublicacion').find('.selected').removeClass('selected');
                $(this).addClass('selected')" style="width:10vw" class="rounded-circle p-0 ms-3 me-3 select-vehiculo" src="views/img/vehiculos/${data.respuesta.requeridos.nombre_archivo}" alt="" />`);

            $(formulario)
              .find("input:not([type='checkbox']), select, textarea")
              .each(function () {
                $(this).val(""); // Establece el valor de los inputs, menos de los checkbox ya que si no su value sería "" y daría error, a vacío,
              });

            $(formulario).find(":input").checked = false;

            // Se vacía el visor de previsualización de imagen
            $(formulario).find("div[data-visor-preview='0']").html("");

            //  Se cambia el texto y fondo del botón de subir una imagen
            $("#registrarvehiculo-boton-file").html(
              "¡Selecciona una foto de tu vehiculo!"
            );
            $("#registrarvehiculo-boton-file")
              .removeClass("bg-secondary")
              .addClass("bg-outline-secondary");

            // Se quitan las especificaciones marcadas
            especificaciones.forEach((especificacion) => {
              $("#btn-check-" + especificacion).prop("checked", false);
            });

            $("#registro-vehiculo").modal("hide");

            Swal.fire({
              title: "Éxito",
              text: "Tu vehículo se ha registrado",
              icon: "success",
            });
          }
          // Si es false...
          else {
            // Se imprime el error.
            $(formulario)
              .find("p.visor-de-error-general")
              .html(data.respuesta.error);
          }
        },
        error: function (error) {
          Swal.fire({
            title: "Error",
            text: "No se pudo iniciar sesión",
            icon: "error",
          });
          console.log("Error al obtener datos", error);
        },
      });
    }
  });
});

function EliminarVehiculo(vehiculo_id) {
  // console.log(vehiculo_id);

  var formData = new FormData();

  formData.append("vehiculo_id", vehiculo_id);

  //   Petición para registrase
  $.ajax({
    url: "views/ajax/EliminarVehiculo.php",
    contentType: false,
    processData: false,
    type: "POST",
    data: formData,
    success: function (data) {
      console.log(data);

      $("#tus-vehiculo").find("p.visor-de-error-general").html("");

      // Si el estado es true, y por lo tanto no hay error...
      if (data.respuesta.estado) {
        $("#acordeon-" + vehiculo_id).remove();

        if ($("[id^='acordeon-']").length == 0) {
          $("#AcordeonVehiculos").replaceWith(`
            <div class="d-inline-block" id="sin-vehiculo">
              <h4 class="text-center">No tienes ningún vehículo...</h4>
              <img class="d-block mx-auto" style="width: 20%" src="views/img/gato_amarillo_sin_registros_1.png" alt="">
            </div>
          `);

          $("#txt-new-post").text(`No puedes públicar sin no tienes vehículos`);

          $("#botonera-new-post").html("");
        }

        $("#new-post-img_car-" + vehiculo_id).remove();

        Swal.fire({
          title: "Éxito",
          text: "Tu vehículo se ha borrado",
          icon: "success",
        });
      }
      // Si es false...
      else {
        // Se imprime el error.
        $("#tus-vehiculo")
          .find("p.visor-de-error-general")
          .html(data.respuesta.error);
      }
    },
    error: function (error) {
      Swal.fire({
        title: "Error",
        text: "No se pudo iniciar sesión",
        icon: "error",
      });
      console.log("Error al obtener datos", error);
    },
  });
}

function AbrirFormularioEdicionVehiculo(vehiculo_id) {
  var formData = new FormData();

  formData.append("vehiculo_id", vehiculo_id);

  //   Petición para registrase
  $.ajax({
    url: "views/ajax/GetVehiculoYEspecificacionesPorVehiculoId.php",
    contentType: false,
    processData: false,
    type: "POST",
    data: formData,
    success: function (data) {
      console.log(data);

      // Si el estado es true, y por lo tanto no hay error...
      if (data.respuesta.estado) {
        var formulario = $("#formularioEdicionVehiculo");

        // console.log(data.respuesta.data[vehiculo_id].matricula);

        formulario
          .find("[name='matricula']")
          .val(data.respuesta.data[vehiculo_id].matricula);
        formulario
          .find("[name='tipo']")
          .val(data.respuesta.data[vehiculo_id].tipo);
        formulario
          .find("[name='descripcion']")
          .val(data.respuesta.data[vehiculo_id].descripcion);
        formulario
          .find("[name='fecha_ultima_revision']")
          .val(data.respuesta.data[vehiculo_id].fecha_ultima_revision);
        formulario
          .find("[name='fecha_matriculacion']")
          .val(data.respuesta.data[vehiculo_id].fecha_matriculacion);
        formulario
          .find("[name='matricula']")
          .val(data.respuesta.data[vehiculo_id].matricula);
        formulario
          .find("[name='matricula']")
          .val(data.respuesta.data[vehiculo_id].matricula);

        formulario
          .find("div[data-visor-preview='0']")
          .html(
            "<img class='previe-visor' src='views/img/vehiculos/" +
              data.respuesta.data[vehiculo_id].imagen +
              "'> <p class='titulo'>" +
              data.respuesta.data[vehiculo_id].nombre_imagen +
              " (" +
              data.respuesta.data[vehiculo_id].tamaño_imagen.toFixed(2) +
              " Mb)</p>"
          );

        data.respuesta.data[vehiculo_id].especificaciones.forEach(function (
          elemento
        ) {
          formulario.find("#btn-edit-check-" + elemento).prop("checked", true);
        });

        formulario.find("[name='vehiculo_id']").val(vehiculo_id);

        formulario
          .find("[name='imagen_original']")
          .val(data.respuesta.data[vehiculo_id].imagen);

        // formulario.matricula.val(data.data.matricula);

        $("#edicion-vehiculo").modal("show");
      }
      // Si es false...
      else {
        // Se imprime el error.
        $(formulario)
          .find("p.visor-de-error-general")
          .html(data.respuesta.error);
      }
    },
    error: function (error) {
      Swal.fire({
        title: "Error",
        text: "No se pudo iniciar sesión",
        icon: "error",
      });
      console.log("Error al obtener datos", error);
    },
  });

  // console.log(vehiculo_id);
}

// Función para editar un vehículo
$(document).ready(function () {
  $("#btn-editar-vehiculo").on("click", function () {
    // Guardo el formulario en una variable
    var formulario = this.form;
    // console.log(formulario);
    // Calculo los campos en función de si el input fecha_ultima_revision está desactivado o no
    var campos =
      formulario.fecha_ultima_revision.value == ""
        ? ["matricula", "tipo", "descripcion", "fecha_matriculacion", "imagen"]
        : [
            "matricula",
            "tipo",
            "descripcion",
            "fecha_ultima_revision",
            "fecha_matriculacion",
            "imagen",
          ];
    // Calculo las reglas a aplicar en función de si el input fecha_ultima_revision está desactivado o no
    var reglas =
      formulario.fecha_ultima_revision.value == ""
        ? [
            ["requerido", "texto_y_numeros"],
            ["requerido", "texto"],
            ["requerido", "texto_y_numeros"],
            ["requerido", "fecha"],
          ]
        : [
            ["requerido", "texto_y_numeros"],
            ["requerido", "texto"],
            ["requerido", "texto_y_numeros"],
            ["requerido", "fecha"],
            ["requerido", "fecha"],
          ];

    var validacion = ValidarFormulario(formulario, campos, reglas);

    ImprimirErroresEnInputs(formulario, validacion);

    // console.log(especificaciones);

    if (validacion.estado) {
      //   Recojo los datos del formulario
      var formData = new FormData();

      formData.append("matricula", formulario.matricula.value);
      formData.append("tipo", formulario.tipo.value);
      formData.append("descripcion", formulario.descripcion.value);
      formData.append(
        "fecha_matriculacion",
        formulario.fecha_matriculacion.value
      );
      formData.append("imagen", formulario.imagen.files[0]);

      if (!formulario.fecha_ultima_revision.value == "") {
        formData.append(
          "fecha_ultima_revision",
          formulario.fecha_ultima_revision.value
        );
      }

      formData.append("vehiculo_id", formulario.vehiculo_id.value);

      formData.append("imagen_original", formulario.imagen_original.value);

      // Cojo los valores (ids) de las especificaciones seleccionadas
      var especificaciones = $(formulario)
        .find("input[name='especificaciones[]']")
        .map((index, elemento) => {
          // El index por algún motivo es importante (No quitar)
          if (elemento.checked) {
            return elemento.value;
          }
        })
        .get(); // get() pasa de un objeto JQuery a un array de JS puro

      formData.append("especificaciones", especificaciones);

      //   Petición para registrase
      $.ajax({
        url: "views/ajax/EditarVehiculo.php",
        contentType: false,
        processData: false,
        type: "POST",
        data: formData,
        success: function (data) {
          console.log(data);

          // Quito cualquier emnsaje de error que pueda haber
          $(formulario).find("p.visor-de-error-general").html("");

          var fecha_estima_siguiente_revision = calcularFechaSiguienteRevision(
            formulario.tipo.value,
            formulario.fecha_ultima_revision.value,
            formulario.fecha_matriculacion.value
          );

          console.log(formulario.fecha_ultima_revision.value);

          // Si el estado es true, y por lo tanto no hay error...
          if (data.respuesta.estado) {
            var html_acordeon_vehiculo = `
              <div id="acordeon-${
                formulario.vehiculo_id.value
              }" class="accordion-item mb-3 rounded-4">
                  <h2 class="accordion-header rounded-top-4">
                      <button class="accordion-button bg-primary rounded-top-4" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapse-${
                        formulario.vehiculo_id.value
                      }" aria-expanded="true" aria-controls="panelsStayOpen-collapse-${
              formulario.vehiculo_id.value
            }">
                          <img style="width:6vw" class="rounded-circle" src="views/img/vehiculos/${
                            data.respuesta.requeridos.nombre_archivo
                          }" alt="" />
                          <h4 class="ms-2"><b>Matrícula:</b> ${
                            formulario.matricula.value
                          }</h4>
                      </button>
                  </h2>
                  <div id="panelsStayOpen-collapse-${
                    formulario.vehiculo_id.value
                  }" class="accordion-collapse collapse">
                      <div class="accordion-body rounded-bottom-4" style="border: 2px solid #fce2af">

                          <div class="row">

                              <div class="col-6">

                                  <p><b>Descripcion: </b>${
                                    formulario.descripcion.value
                                  }</p>
                                  <p><b>Tipo: </b>${formulario.tipo.value}</p>
                                  <p><b>Fecha matriculación:</b> ${formaterFecha(
                                    new Date(
                                      formulario.fecha_matriculacion.value
                                    )
                                  )}</p>
                                  <p><b>Fecha última revisión:</b> `;

            if (formulario.fecha_ultima_revision.value != "") {
              html_acordeon_vehiculo += formaterFecha(
                new Date(formulario.fecha_ultima_revision.value)
              );
            }

            html_acordeon_vehiculo += `</p>
                                  <p><b>Fecha estimada de la siguiente ITV:</b> ${formaterFecha(
                                    fecha_estima_siguiente_revision
                                  )} </p>

                              </div>

                              <div class="col-6">

                                  <p><b>Especificaciones (${
                                    especificaciones.length
                                  }):</b> </p> `;

            especificaciones.forEach(function (id) {
              console.log($("#btn-check-" + id).text());

              html_acordeon_vehiculo += `<button style="cursor: default" type="button" class="btn bg-secondary m-1 col-5">${$(
                formulario
              )
                .find("label[for='btn-edit-check-" + id + "']")
                .text()}</button> `;
            });

            html_acordeon_vehiculo += `</div>

                              <button class="col mx-2 my-2 btn btn-warning" onclick="AbrirFormularioEdicionVehiculo('${formulario.vehiculo_id.value}')">Editar</button>
                              <button class="col mx-2 my-2 btn btn-danger" onclick="EliminarVehiculo('${formulario.vehiculo_id.value}')">Eliminar</button>

                              <p class="visor-de-error-general"></p>

                          </div>

                      </div>
                  </div>
              </div>
            `;

            $("#acordeon-" + formulario.vehiculo_id.value).replaceWith(
              html_acordeon_vehiculo
            );

            $(formulario)
              .find("input:not([type='checkbox']), select, textarea")
              .each(function () {
                $(this).val(""); // Establece el valor de los inputs, menos de los checkbox ya que si no su value sería "" y daría error, a vacío,
              });

            $(formulario).find(":input").checked = false;

            // Se vacía el visor de previsualización de imagen
            $(formulario).find("div[data-visor-preview='0']").html("");

            // Se quitan las especificaciones marcadas
            especificaciones.forEach((especificacion) => {
              $("#btn-check-" + especificacion).prop("checked", false);
            });

            $("#edicion-vehiculo").modal("hide");

            Swal.fire({
              title: "Éxito",
              text: "Tu vehículo se ha editado",
              icon: "success",
            });
          }
          // Si es false...
          else {
            // Se imprime el error.
            $(formulario)
              .find("p.visor-de-error-general")
              .html(data.respuesta.error);
          }
        },
        error: function (error) {
          Swal.fire({
            title: "Error",
            text: "No se pudo iniciar sesión",
            icon: "error",
          });
          console.log("Error al obtener datos", error);
        },
      });
    }
  });
});

function formaterFecha(fecha) {
  var dd = String(fecha.getDate()).padStart(2, "0");
  var mm = String(fecha.getMonth() + 1).padStart(2, "0"); // El mes es indexado desde 0
  var yyyy = fecha.getFullYear();

  return dd + "/" + mm + "/" + yyyy;
}

function calcularFechaSiguienteRevision(
  tipo,
  fecha_ultima_revision,
  fecha_matriculacion
) {
  var fecha_estima_siguiente_revision = "";

  if (tipo === "Turismo") {
    if (fecha_ultima_revision) {
      if (
        new Date(
          new Date(fecha_matriculacion).setFullYear(
            new Date(fecha_matriculacion).getFullYear() + 10
          )
        ) > new Date()
      ) {
        fecha_estima_siguiente_revision = new Date(
          new Date(fecha_ultima_revision).setFullYear(
            new Date(fecha_ultima_revision).getFullYear() + 2
          )
        );
      } else {
        fecha_estima_siguiente_revision = new Date(
          new Date(fecha_ultima_revision).setFullYear(
            new Date(fecha_ultima_revision).getFullYear() + 1
          )
        );
      }
    } else {
      fecha_estima_siguiente_revision = new Date(
        new Date(fecha_matriculacion).setFullYear(
          new Date(fecha_matriculacion).getFullYear() + 4
        )
      );
    }
  } else {
    if (fecha_ultima_revision) {
      if (
        new Date(
          new Date(fecha_matriculacion).setFullYear(
            new Date(fecha_matriculacion).getFullYear() + 6
          )
        ) > new Date()
      ) {
        fecha_estima_siguiente_revision = new Date(
          new Date(fecha_ultima_revision).setFullYear(
            new Date(fecha_ultima_revision).getFullYear() + 2
          )
        );
      } else if (
        new Date(
          new Date(fecha_matriculacion).setFullYear(
            new Date(fecha_matriculacion).getFullYear() + 10
          )
        ) > new Date()
      ) {
        fecha_estima_siguiente_revision = new Date(
          new Date(fecha_ultima_revision).setFullYear(
            new Date(fecha_ultima_revision).getFullYear() + 1
          )
        );
      } else {
        fecha_estima_siguiente_revision = new Date(
          new Date(fecha_ultima_revision).setMonth(
            new Date(fecha_ultima_revision).getMonth() + 6
          )
        );
      }
    } else {
      fecha_estima_siguiente_revision = new Date(
        new Date(fecha_matriculacion).setFullYear(
          new Date(fecha_matriculacion).getFullYear() + 2
        )
      );
    }
  }

  return fecha_estima_siguiente_revision;
}

function RegistrarPublicacion(formulario, usuario) {
  // console.log(formulario);

  var campos = ["origen", "destino", "fecha", "hora", "vehiculo", "precio"];

  var reglas = [
    ["requerido"],
    ["requerido"],
    ["requerido", "fecha"],
    ["requerido", "hora"],
    ["requerido", "numeros"],
    ["requerido", "numeros"],
  ];

  var validacion = ValidarFormulario(formulario, campos, reglas);

  ImprimirErroresEnInputs(formulario, validacion);

  if (validacion.estado) {
    // Recojo algunos datos del formulario que serán tulizados posteriormente
    var vehiculo_img = formulario.vehiculo_img.value;
    var info_adicional = formulario.info_adicional.value;
    var origen = formulario.origen.value;
    var destino = formulario.destino.value;
    var fecha = formulario.fecha.value;
    var hora = formulario.hora.value;
    var precio = formulario.precio.value;
    var vehiculo_id = formulario.vehiculo.value;

    //   Recojo los datos del formulario
    var formData = new FormData();

    formData.append("origen", formulario.origen.value);
    formData.append("destino", formulario.destino.value);
    formData.append("x_origen", formulario.x_origen.value);
    formData.append("y_origen", formulario.y_origen.value);
    formData.append("x_destino", formulario.x_destino.value);
    formData.append("y_destino", formulario.y_destino.value);
    formData.append("fecha", formulario.fecha.value);
    formData.append("hora", formulario.hora.value);
    formData.append("precio", formulario.precio.value);
    formData.append("info_adicional", formulario.info_adicional.value);
    formData.append("vehiculo", formulario.vehiculo.value);
    formData.append("usuario", formulario.usuario.value);

    //   Petición para registrase
    $.ajax({
      url: "views/ajax/RegistrarPublicacion.php",
      contentType: false,
      processData: false,
      type: "POST",
      data: formData,
      success: function (data) {
        // console.log(data);

        // Quito cualquier emnsaje de error que pueda haber
        $(formulario).find("p.visor-de-error-general").html("");

        // Si el estado es true, y por lo tanto no hay error...
        if (data.respuesta.estado) {
          $("#registrar-publicacion").fadeOut("slow");
          $("#btn-publicacion-out")
            .removeClass("d-inline-flex")
            .addClass("d-none");
          $("#btn-publicacion-in").removeClass("d-none").addClass("d-block");

          var card_html = `
          <div id="card-publicacion-${data.respuesta.requerido.last_insert_post}" class="product-card swiper-slide col-xl-3 col-lg-5 col-md-12 mx-5 p-0" style="background:cornsilk; min-height: 35vh">
          <div class="product-card-top pb-1" style="min-height: 35vh">
              <img style="width: 90%; height:27vh" class="rounded-3 my-auto mx-auto" src="views/img/vehiculos/${vehiculo_img}" alt="">
              <div class="d-flex bg-secondary justify-content-center p-2 ps-3 pe-3"> 

                <a style="font-size: 100%;" onclick="$('#${data.respuesta.requerido.last_insert_post}').modal('show')" class="titulo-hover cursor-pointer text-light fw-bolder d-flex mx-auto"><span style="font-size: 100%;" class="uil uil-info-circle me-1 align-middle"></span>+info</a>
                <a style="font-size: 100%;" class="titulo-hover cursor-pointer text-light fw-bolder d-flex mx-auto" onclick="EliminarPublicacion('${data.respuesta.requerido.last_insert_post}')"><span style="font-size: 100%;" class="uil uil-trash-alt me-1 align-middle"></span>Eliminar</a>

              </div>
          </div>
          <div style="min-height: 0" class="d-flex flex-column h-fit-content product-card-body">
          <h6 class="text-success  text-center fs-8 fs-md-11 fs-xxl-7"> `;

          var date = new Date(fecha);
          var [horas, minutos] = hora.split(":");

          // Establecer la hora y los minutos en el objeto Date
          date.setHours(horas);
          date.setMinutes(minutos);

          var aux_origen = origen.substring(
            origen.indexOf(",") + 1,
            origen.indexOf(",", origen.indexOf(",") + 1)
          );
          var aux_destino = destino.substring(
            destino.indexOf(",") + 1,
            destino.indexOf(",", destino.indexOf(",") + 1)
          );

          if (aux_origen != aux_destino) {
            card_html +=
              '<span style="font-size: 60%"> ' +
              truncarTexto(13, aux_origen) +
              " - " +
              truncarTexto(13, aux_destino) +
              " (" +
              date.getDate().toString().padStart(2, "0") +
              "-" +
              (date.getMonth() + 1).toString().padStart(2, "0") +
              ") </span><br> ";
          } else {
            card_html +=
              '<span style="font-size: 60%"> ' +
              truncarTexto(13, aux_origen) +
              " (" +
              date.getDate().toString().padStart(2, "0") +
              "-" +
              (date.getMonth() + 1).toString().padStart(2, "0") +
              ") </span><br> ";
          }

          card_html += `</h6> 

      <div class="modal modal-xl fade" style="margin-top:30vh" id="${
        data.respuesta.requerido.last_insert_post
      }" tabindex="-1" aria-labelledby="${
            data.respuesta.requerido.last_insert_post
          }Label" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body p-3">

                    <div class="row">

                        <div class="col" style="width:fit-content ;border-right: 1px black solid">

                            <p class="ms-5 m-3"><b class="titulo">Origen: </b> ${origen} </p>
                            <hr class="ms-3">
                            <p class="ms-5 m-3"><b class="titulo">Destino: </b> ${destino} </p>
                            <hr class="ms-3">
                            <p class="ms-5 m-3"><b class="titulo">Fecha: </b> ${
                              date.getDate().toString().padStart(2, "0") +
                              "/" +
                              (date.getMonth() + 1)
                                .toString()
                                .padStart(2, "0") +
                              "/" +
                              date.getFullYear()
                            } </p>
                            <hr class="ms-3">
                            <p class="ms-5 m-3"><b class="titulo">Hora: </b> ${
                              date.getHours().toString().padStart(2, "0") +
                              ":" +
                              date.getMinutes().toString().padStart(2, "0")
                            } </p>
                            <hr class="ms-3">
                            <p class="ms-5 m-3"><b class="titulo">Precio: </b> ${precio} € </p>

                        </div>

                        <div class="col">

                            <p class="ms-5 m-3"><b class="titulo">Publicado por: </b> ${usuario} </p>
                            <hr class="ms-3">
                            <p class="ms-5 m-3">
                                <b class="titulo">Vehiculo: </b> <br>
                                <img style="width: 75%; height:27vh" class="rounded-3 d-block mx-auto mt-3" src="views/img/vehiculos/${vehiculo_img}" alt="">

                            </p>

                        </div>

                        <div class="col-12">

                            <hr class="border border-dark">
                            <p class="ms-5 m-3"><b class="titulo">Información adicional: </b> ${info_adicional} </p>

                        </div>


                    </div>

                </div>
                <div class="modal-footer p-1">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

            </div>
          </div>
          `;

          // Si hay algún elemento con este id se reemplaza...
          if ($("#sin-publicacion").length > 0) {
            $("#sin-publicacion").remove();
          }

          $("#publicaciones-cards").append(card_html);

          // vacío los inputs del formulario
          $(formulario).find(":input:not([type='hidden'])").val("");
          BorrarRuta();
          $("#formularioNuevaPublicacion")
            .find(".selected")
            .removeClass("selected");

          Swal.fire({
            title: "Éxito",
            text: "Publicación subida",
            icon: "success",
          });
        }
        // Si es false...
        else {
          // Se imprime el error.
          $(formulario)
            .find("p.visor-de-error-general")
            .html(data.respuesta.error);
        }
      },
      error: function (error) {
        Swal.fire({
          title: "Error",
          text: "No se pudo registrar la publicación",
          icon: "error",
        });
        console.log("Error al obtener datos", error);
      },
    });
  }
}

function EliminarPublicacion(post_id) {
  var formData = new FormData();

  formData.append("post_id", post_id);

  $.ajax({
    url: "views/ajax/EliminarPublicacion.php",
    contentType: false,
    processData: false,
    type: "POST",
    data: formData,

    success: function (data) {
      // console.log(data);

      if (data.estado) {
        $("#card-publicacion-" + post_id).remove();

        // Si hay algún elemento con este id se reemplaza...
        if ($(document).find("[id^='card-publicacion-']").length == 0) {
          $("#publicaciones-cards").append(`
            <div class="d-inline-block" id="sin-publicacion">
                <h4 class="text-center">¡Aun no has publicado nada!</h4>
                <img class="d-block mx-auto" style="width: 22%" src="views/img/gato_amarillo_sin_registros_2.png" alt="">
            </div>
          `);
        }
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
        text: "No se pudo eliminar la publicación",
        icon: "error",
      });
      console.log("Error al obtener datos", error);
    },
  });
}

function AlternarFormularioNuevaPublicacion(mostrar_formulario) {
  if (mostrar_formulario) {
    $("#registrar-publicacion").fadeIn("slow");
    $("#btn-publicacion-in").removeClass("d-inline-flex").addClass("d-none");
    $("#btn-publicacion-out").removeClass("d-none").addClass("d-inline-flex");
    map.resize();
  } else {
    $("#registrar-publicacion").fadeOut("slow");
    $("#btn-publicacion-out").removeClass("d-inline-flex").addClass("d-none");
    $("#btn-publicacion-in").removeClass("d-none").addClass("d-block");
    BorrarRuta();
    $("#formularioNuevaPublicacion").find(":input").val("");
    $("#formularioNuevaPublicacion").find(".selected").removeClass("selected");
  }
}

// Función para truncar una cadena
function truncarTexto(limite, texto) {
  if (texto.length > limite) {
    return texto.substring(0, limite) + "...";
  } else {
    return texto;
  }
}

function InsertarReserva(formulario) {
  // console.log(formulario)

  if ($("#pagado").prop("checked") == false) {
    $(formulario)
      .find("p.visor-de-error-general")
      .html("Primero debes realizar el pago");
  } else {
    // Reseteo todo lo relacionado con la lógica de paypal
    $("#visor-paypal").text("");
    $("#pagado").prop("checked", false);
    $("#paypal-button-container").fadeIn(1000);

    var campos = ["numero_personas"];

    var reglas = [["requerido", "numeros"]];

    var validacion = ValidarFormulario(formulario, campos, reglas);

    ImprimirErroresEnInputs(formulario, validacion);

    if (validacion.estado) {
      // Recojo los datos que serán utilizados dentro del bloque success de la petición ajax
      var publicacion_id = formulario.publicacion.value;
      var publicador_id = formulario.publicador_id.value;
      var publicador = formulario.publicador.value;
      var precio = formulario.precio.value;

      //   Recojo los datos del formulario
      var formData = new FormData();

      formData.append("numero_personas", formulario.numero_personas.value);
      formData.append("info_adicional", formulario.info_adicional.value);
      formData.append("publicacion", formulario.publicacion.value);
      formData.append("usuario", formulario.usuario.value);

      //   Petición para registrase
      $.ajax({
        url: "views/ajax/RegistrarReserva.php",
        contentType: false,
        processData: false,
        type: "POST",
        data: formData,
        success: function (data) {
          // console.log(data);

          // Quito cualquier emnsaje de error que pueda haber
          $(formulario).find("p.visor-de-error-general").html("");

          // Si el estado es true, y por lo tanto no hay error...
          if (data.estado) {
            $(formulario).find(":input:not([type='hidden'])").val("");

            $("#registro-reserva").modal("hide");

            $("#card-publicacion-" + publicacion_id).remove();

            if ($("[id^='card-publicacion-']").length == 0) {
              $("#publicaciones-cards").html(`
                <div class="d-inline-block" id="sin-publicacion">
                  <h4 class="text-center">¡Aun no hay publicaciones!</h4>
                  <img class="d-block mx-auto" style="width: 18%" src="views/img/gato_amarillo_sin_registros_3.png" alt="">
                </div>
              `);
            }

            var card_reserva = `
            <div id="card-reserva-${data.bookin[0].reserva_id}" class="product-card swiper-slide col-xl-3 col-lg-5 col-md-12 mx-5 p-0" style="background:cornsilk; min-height: 35vh">
            <span id="card-publicaciones-mensajes-sin-leer-${publicador_id}"> </span>
              <div class="product-card-top pb-1" style="min-height: 35vh">
                  <img style="width: 90%; height:27vh" class="rounded-3 my-auto mx-auto" src="views/img/vehiculos/${data.bookin[0].vehiculo_imagen}" alt="">
                  <div class="d-flex bg-secondary justify-content-center p-2 ps-3 pe-3">
  
                  <form id="btn-open-chat-${data.bookin[0].reserva_id}" target="blank" class="d-inline-block mx-auto" action="chat" method="post">
                      <input type="hidden" name="receptor" value="${publicador_id}">
                      <input type="hidden" name="receptor_usuario" value="${publicador}">
                      <a style="font-size: 100%;" onclick="$('#btn-open-chat-${data.bookin[0].reserva_id}').submit()" class="titulo-hover cursor-pointer text-light fw-bolder d-flex mx-auto"><span style="font-size: 100%;" class="uil uil-chat me-1"></span>Chat</a>
                  </form>
  
                      <a style="font-size: 100%;" onclick="$('#modal-info-${data.bookin[0].reserva_id}').modal('show')" class="titulo-hover cursor-pointer text-light fw-bolder d-flex mx-auto"><span style="font-size: 100%;" class="uil uil-info-circle me-1"></span>+info</a>
  
                  </div>
              </div>
              <div style="min-height: 0" class="d-flex flex-column h-fit-content product-card-body">
                  <h6 class="text-success  text-center fs-8 fs-md-11 fs-xxl-7"> `;

            var date = new Date(data.bookin[0].fecha);
            var [horas, minutos] = data.bookin[0].hora.split(":");

            // Establecer la hora y los minutos en el objeto Date
            date.setHours(horas);
            date.setMinutes(minutos);

            var aux_origen = data.bookin[0].origen.substring(
              data.bookin[0].origen.indexOf(",") + 1,
              data.bookin[0].origen.indexOf(
                ",",
                data.bookin[0].origen.indexOf(",") + 1
              )
            );
            var aux_destino = data.bookin[0].destino.substring(
              data.bookin[0].destino.indexOf(",") + 1,
              data.bookin[0].destino.indexOf(
                ",",
                data.bookin[0].destino.indexOf(",") + 1
              )
            );

            if (aux_origen != aux_destino) {
              card_reserva +=
                '<span style="font-size: 60%"> ' +
                truncarTexto(13, aux_origen) +
                " - " +
                truncarTexto(13, aux_destino) +
                " (" +
                date.getDate().toString().padStart(2, "0") +
                "-" +
                (date.getMonth() + 1).toString().padStart(2, "0") +
                ") </span><br> ";
            } else {
              card_reserva +=
                '<span style="font-size: 60%"> ' +
                truncarTexto(13, aux_origen) +
                " (" +
                date.getDate().toString().padStart(2, "0") +
                "-" +
                (date.getMonth() + 1).toString().padStart(2, "0") +
                ") </span><br> ";
            }

            card_reserva += `</h6>
  
  
                  <div class="modal modal-xl fade" style="margin-top:30vh" id="${
                    "modal-info-" + data.bookin[0].reserva_id
                  }" tabindex="-1" aria-labelledby="${
              data.bookin[0].reserva_id
            }Label" aria-hidden="true">
                      <div class="modal-dialog">
                          <div class="modal-content">
                              <div class="modal-body p-3">
  
                                  <div class="row">
  
                                      <div class="col" style="width:fit-content ;border-right: 1px black solid">
  
                                          <p class="ms-5 m-3"><b class="titulo">Origen: </b> ${
                                            data.bookin[0].origen
                                          } </p>
                                          <hr class="ms-3">
                                          <p class="ms-5 m-3"><b class="titulo">Destino: </b> ${
                                            data.bookin[0].destino
                                          } </p>
                                          <hr class="ms-3">
                                          <p class="ms-5 m-3"><b class="titulo">Fecha: </b> ${
                                            date
                                              .getDate()
                                              .toString()
                                              .padStart(2, "0") +
                                            "/" +
                                            (date.getMonth() + 1)
                                              .toString()
                                              .padStart(2, "0") +
                                            "/" +
                                            date.getFullYear()
                                          } </p>
                                          <hr class="ms-3">
                                          <p class="ms-5 m-3"><b class="titulo">Hora: </b> ${
                                            date
                                              .getHours()
                                              .toString()
                                              .padStart(2, "0") +
                                            ":" +
                                            date
                                              .getMinutes()
                                              .toString()
                                              .padStart(2, "0")
                                          } </p>
                                          <hr class="ms-3">
                                          <p class="ms-5 m-3"><b class="titulo">Precio: </b> ${precio} € </p>
                                          <hr class="border border-dark">
                                          <p class="ms-5 m-3"><b class="titulo">Número de personas: </b> ${
                                            data.bookin[0].numero_personas
                                          } </p>
                                          <p class="ms-5 m-3"><b class="titulo">Información de la reserva: </b> ${
                                            data.bookin[0].info_reserva
                                          } </p>
  
                                      </div>
  
                                      <div class="col">
  
                                          <p class="ms-5 m-3"><b class="titulo">Publicado por: </b> ${
                                            data.bookin[0].usuario
                                          } </p>
                                          <hr class="ms-3">
                                          <p class="ms-5 m-3">
                                              <b class="titulo">Vehiculo: </b> <br>
                                              <img style="width: 75%; height:27vh" class="rounded-3 d-block mx-auto mt-3" src="views/img/vehiculos/${
                                                data.bookin[0].vehiculo_imagen
                                              }" alt="">
  
                                          </p>
  
                                      </div>
  
                                      <div class="col-12">
  
                                          <hr class="border border-dark">
                                          <p class="ms-5 m-3"><b class="titulo">Información adicional: </b> ${
                                            data.bookin[0].info_adicional
                                          } </p>
  
                                      </div>
  
  
                                  </div>
  
                              </div>
                              <div class="modal-footer p-1">
                                  <button type="button" onclick="DeleteReserva('${
                                    data.bookin[0].reserva_id
                                  }')" class="btn bg-secondary">Cancelar reserva</button>
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                              </div>
                          </div>
                      </div>
                  </div>
  
  
  
              </div>
          </div>
            `;

            if ($("[id^='card-reserva-']").length == 0) {
              $("#reservas-sin-publicacion").remove();
            }

            $("#reservas-cards").append(card_reserva);

            Swal.fire({
              title: "Éxito",
              text: "Reservado",
              icon: "success",
            });
          }
          // Si es false...
          else {
            // Se imprime el error.
            $(formulario).find("p.visor-de-error-general").html(data.error);
          }
        },
        error: function (error) {
          Swal.fire({
            title: "Error",
            text: "No se pudo reservar",
            icon: "error",
          });
          console.log("Error al obtener datos", error);
        },
      });
    }
  }
}

function DeleteReserva(reserva_id) {
  //   Recojo los datos del formulario
  var formData = new FormData();

  formData.append("reserva_id", reserva_id);

  //   Petición para registrase
  $.ajax({
    url: "views/ajax/BorrarReserva.php",
    contentType: false,
    processData: false,
    type: "POST",
    data: formData,
    success: function (data) {
      // console.log(data);

      // Si el estado es true, y por lo tanto no hay error...
      if (data.estado) {
        console.log(reserva_id);

        $("#modal-info-" + reserva_id).modal("hide");

        $("#card-reserva-" + reserva_id).remove();

        if ($("[id^='card-reserva-']").length == 0) {
          $("#reservas-cards").html(`
              <div class="d-inline-block" id="reservas-sin-publicacion">
                <h4 class="text-center">No tienes reservas</h4>
                <img class="d-block mx-auto" style="width: 18%" src="views/img/gato_amarillo_sin_registros_4.png" alt="">
              </div>
           `);
        }

        Swal.fire({
          title: "Éxito",
          text: "Reserva cancelada",
          icon: "success",
        });
      }
      // Si es false...
      else {
        // Se imprime el error.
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
        text: "No se pudo reservar",
        icon: "error",
      });
      console.log("Error al obtener datos", error);
    },
  });
}

// Función para sacar los mensajes sin leer del usuario
$(document).ready(function () {
  //   Recojo los datos del formulario
  var formData = new FormData();

  setInterval(function () {
    if (
      $(document).find("span[id^='card-publicaciones-mensajes-sin-leer-']")
        .length > 0
    ) {
      //   Petición para registrase
      $.ajax({
        url: "views/ajax/GetMensajesSinLeer.php",
        contentType: false,
        processData: false,
        type: "POST",
        data: formData,
        success: function (data) {
          // console.log(data);

          var aux = {};
          data.forEach(function (elemento) {
            if (!(elemento.usuario_id in aux)) {
              aux[elemento.usuario_id] = 0;
            }

            if (elemento.visto == 0) {
              aux[elemento.usuario_id]++;
            }
          });

          console.log(aux);

          for (let usuario_id in aux) {
            // console.log(usuario_id, aux[usuario_id])

            if (aux[usuario_id] > 0) {
              // console.log(usuario_id)

              $("#card-publicaciones-mensajes-sin-leer-" + usuario_id).html(
                `<b class="text-light rounded-3 bg-danger ms-3 p-1 float-end position-absolute" style="width:fit-content"> Mensajes sin leer (${aux[usuario_id]})</b>`
              );
            } else {
              $("#card-publicaciones-mensajes-sin-leer-" + usuario_id).html(``);
            }
          }
        },
        error: function (error) {
          console.log("Error al obtener los mensajes sin leer", error);
        },
      });
    }
  }, 1000);
});

// Función para actualizar periodicamente los contadores de la página de inicio
$(document).ready(function () {
  setInterval(function () {
    // Si existe los contenedores de los contadores...
    if ($("#contador-viajes-totales").length > 0) {
      $.ajax({
        url: "views/ajax/GetContadores.php",
        contentType: false,
        processData: false,
        success: function (data) {
          // console.log(data);

          // Si el estado es true, y por lo tanto no hay error...
          if (data.estado) {
            $("#contador-viajes-totales").text(data.contadores[0].contadores);
            $("#contador-usuarios").text(data.contadores[1].contadores);
            $("#contador-vehiculos").text(data.contadores[2].contadores);
          }
          // Si es false...
          else {
            console.log(data.error);
          }
        },
        error: function (error) {
          console.log("Error al obtener datos", error);
        },
      });
    }
  }, 10000);
});

function VerMas(id_elemento_padre) {
  // Selecciono todos los elementos que queden sin mostrar
  var elementos_restantes = $("#" + id_elemento_padre).find(".limitado.d-none");

  for (var i = 0; i < 3; i++) {
    $(elementos_restantes[i]).removeClass("d-none");
  }

  console.log(i);

  if (elementos_restantes.length <= 3) {
    $("#" + id_elemento_padre)
      .find(".btn-vermas")
      .fadeOut();
  }
}
