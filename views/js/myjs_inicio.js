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
                <input data-codigo="2" type="text" class="form-control" name="email" id="email" autocomplete="username>
                <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="2"></ul>
            </div>

            <div class="mb-3">
                <label for="tlf" class="form-label">Teléfono</label>
                <input data-codigo="3" type="text" class="form-control" name="tlf" id="tlf">
                <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="3"></ul>
            </div>

            <div class="mb-3">

                <button type="button" id="btn-registrase" class="btn bg-secondary">Registrarse</button>

            </div>

        </form>
    `;

  // Html del formulario de login
  var html_formulario_login = `
    <form id="formulario-login" class="p-5 formulario-registro-login" action="#" method="post">

        <div class="mb-3">
            <h2 class="titulo">Biembenido</h2>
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
      ["telefono", "requerido"],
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
      tlf: formulario.tlf.value,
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
  // console.log(this.form.usuario);

  // Le envio this.form
  // Puedo enviar el nombre para construir el objeto inputs
  // Le envio las expresones regulares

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
        // console.log(data);

        // Quito cualquier emnsaje de error que pueda haber
        $(formulario).find("p.visor-de-error-general").html("");

        // Si el estado es true, y por lo tanto no hay error...
        if (data.respuesta.estado) {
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

          $("#navbar-list").html(
            '<li class="nav-item"> <a class="nav-link nav-bar-item px-0" href="cerrar-sesion">Cerrar sesión</a></li>'
          );

          // Se muestra el modal de selección de rol
          $("#SelecciónRolUsuario").modal("show");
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

  // console.log(validacion);
}

function ValidarFormulario(formulario, inputs_names, ids_expresiones) {
  // console.log(formulario[inputs_names[0]].value)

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
          !/^[a-zA-ZáéíóúÁÈÌÒÙ ]*$/.test(formulario[inputs_names[i]].value)
        ) {
          validacion.estado = false;
          validacion.errores[codigo].push(
            "El campo " + inputs_names[i] + " solo puede contener letras"
          );
        }
      }

      if (id == "numeros") {
        if (
          formulario[inputs_names[i]].value != "" &&
          !/^[0-9 ]*$/.test(formulario[inputs_names[i]].value)
        ) {
          validacion.estado = false;
          validacion.errores[codigo].push(
            "El campo " + inputs_names[i] + " solo puede contener números"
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
            "El campo " + inputs_names[i] + " no admite espacios en blanco"
          );
        }
      }

      // Texto y números
      if (id == "texto_y_numeros") {
        if (
          formulario[inputs_names[i]].value != "" &&
          !/^[a-zA-Z0-9áéíóúÁÈÌÒÙ ]*$/.test(formulario[inputs_names[i]].value)
        ) {
          validacion.estado = false;
          validacion.errores[codigo].push(
            "El campo " +
              inputs_names[i] +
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
            "El campo " + inputs_names[i] + " no es un email válido"
          );
        }
      }

      // Requerido
      if (id == "requerido") {
        if (formulario[inputs_names[i]].value == "") {
          validacion.estado = false;
          validacion.errores[codigo].push(
            "El campo " + inputs_names[i] + " es requerido"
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
            "El campo " + inputs_names[i] + " no es un teléfono válido"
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
            "El campo " + inputs_names[i] + " no es una fecha válida"
          );
        }
      }

      if (id == "imagen") {
        if (
          formulario[inputs_names[i]].value != "" &&
          formulario[inputs_names[i]].files[0].type.slice(0, 4) != "image"
        ) {
          validacion.estado = false;
          validacion.errores[codigo].push(
            "El campo " + inputs_names[i] + " no es una imagen válida"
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
  } else {
    $("#card-rol-" + (rol - 1)).removeClass("fijar-card-rol");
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

function PrevisualizarImagen(formulario, codigo_visor) {
  // console.log(formulario);

  // Obtengo la imagen cargada en el input file
  var file = $("#registrarvehiculo-file").prop("files")[0];

  // Si se ha cargado la image...
  if (file && file.type.slice(0, 4)) {
    // Crear un objeto de archivo URL para la imagen seleccionada
    var imageUrl = URL.createObjectURL(file);

    // console.log(imageUrl);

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
  }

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
          ["requerido,'imagen"],
        ];

    var validacion = ValidarFormulario(formulario, campos, reglas);

    ImprimirErroresEnInputs(formulario, validacion);

    console.log(validacion);

    if (validacion.estado) {
      //   Recojo los datos del formulario
      var formData = formulario.fecha_ultima_revision.disabled
        ? {
            matricula: formulario.matricula.value,
            tipo: formulario.tipo.value,
            descripcion: formulario.descripcion.value,
            fecha_matriculacion: formulario.fecha_matriculacion.value,
            imagen: formulario.imagen.files[0],
          }
        : {
            matricula: formulario.matricula.value,
            tipo: formulario.tipo.value,
            descripcion: formulario.descripcion.value,
            fecha_ultima_revision: formulario.fecha_ultima_revision.value,
            fecha_matriculacion: formulario.fecha_matriculacion.value,
            imagen: formulario.imagen.files[0],
          };

      console.log(formData.imagen.type);

      //   Paso los datos a cadena
      var formDataJSON = JSON.stringify(formData);

      //   Petición para registrase
      // $.ajax({
      //   url: "views/ajax/Loguarse.php",
      //   contentType: "application/json; charset=utf-8",
      //   type: "POST",
      //   data: formDataJSON,
      //   success: function (data) {
      //     // console.log(data);

      //     // Quito cualquier emnsaje de error que pueda haber
      //     $(formulario).find("p.visor-de-error-general").html("");

      //     // Si el estado es true, y por lo tanto no hay error...
      //     if (data.respuesta.estado) {
      //       var html_boton_modal_selector_de_rol = `
      //       <button type="button" class="border-0 bg-transparent col-6 d-block m-auto" data-bs-toggle="modal" data-bs-target="#SelecciónRolUsuario">
      //           <div class="card border border-dark text-center card-rol" style="width:100%">
      //               <img style="width:8vw; padding-top: 20px" src="https://cdn-icons-png.flaticon.com/256/6101/6101519.png" class="card-img-top m-auto" alt="...">
      //               <div class="card-body">
      //                   <h3 class="titulo p-2">Elegir rol</h3>
      //               </div>
      //           </div>
      //       </button>
      //     `;

      //       // Cambio el formulario por un botón que habrirá el modal, ya que en este punto el usuario estará logueado
      //       $("#registro-login").html(html_boton_modal_selector_de_rol);

      //       $("#navbar-list").html(
      //         '<li class="nav-item"> <a class="nav-link nav-bar-item px-0" href="cerrar-sesion">Cerrar sesión</a></li>'
      //       );

      //       // Se muestra el modal de selección de rol
      //       $("#SelecciónRolUsuario").modal("show");
      //     }
      //     // Si es false...
      //     else {
      //       // Se imprime el error.
      //       $(formulario)
      //         .find("p.visor-de-error-general")
      //         .html(data.respuesta.error);
      //     }
      //   },
      //   error: function (error) {
      //     Swal.fire({
      //       title: "Error",
      //       text: "No se pudo iniciar sesión",
      //       icon: "error",
      //     });
      //     console.log("Error al obtener datos", error);
      //   },
      // });
    }
  });
});
