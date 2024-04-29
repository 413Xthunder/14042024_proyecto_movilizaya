function MostrarFormulario(formulario_a_mostrar) {
  //   console.log(formulario_a_mostrar);

  // Html del formulario de registro
  var html_formulario_registro = `
        <form class="p-5 formulario-registro-login" action="#" method="post">

            <div class="mb-3">
                <h2>¡Registrate ya!</h2>
            </div>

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
            <h2>Biembenido</h2>
        </div>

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
      ["email"],
      ["telefono"],
    ]
  );

  if (!validacion.estado) {
    // Función que imprime los errores del formulario
    ImprimirErroresEnFormulario(this.form, validacion);
  } else {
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

        // vacío los inputs del formulario
        $(formulario).find(":input").val("");

        Swal.fire({
          title: "Éxito",
          text: "Te has registrado correctamente",
          icon: "success",
        });

        // Muestro el formulario de inicio de sesión
        MostrarFormulario(1);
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

  // Función para validar el formulario. Se le pasa el formulario, los nombres de los campos y los nombres (inventados por mi) de las reglas que se quiera aplicar
  var validacion = ValidarFormulario(
    this.form,
    ["usuario", "password"],
    [
      ["texto_y_numeros", "requerido"],
      ["texto_y_numeros", "sin_espacios", "requerido"],
    ]
  );

  if (!validacion.estado) {
    // Función que imprime los errores del formulario
    ImprimirErroresEnFormulario(this.form, validacion);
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

  ids_expresiones.forEach((ids) => {
    validacion.errores[i] = [];

    ids.forEach((id) => {
      if (id == "texto") {
        if (!/^[a-zA-Z ]*$/.test(formulario[inputs_names[i]].value)) {
          validacion.estado = false;
          validacion.errores[i].push(
            "El campo " + inputs_names[i] + " solo puede contener letras"
          );
        }
      }

      if (id == "numeros") {
        if (!/^[0-9 ]*$/.test(formulario[inputs_names[i]].value)) {
          validacion.estado = false;
          validacion.errores[i].push(
            "El campo " + inputs_names[i] + " solo puede contener números"
          );
        }
      }

      // No admite ningún espacio en blanco
      if (id == "sin_espacios") {
        if (!/^\S+$/.test(formulario[inputs_names[i]].value)) {
          validacion.estado = false;
          validacion.errores[i].push(
            "El campo " + inputs_names[i] + " no admite espacios en blanco"
          );
        }
      }

      // Texto y números
      if (id == "texto_y_numeros") {
        if (!/^[a-zA-Z0-9 ]*$/.test(formulario[inputs_names[i]].value)) {
          validacion.estado = false;
          validacion.errores[i].push(
            "El campo " +
              inputs_names[i] +
              " solo puede contener letras y números"
          );
        }
      }

      // Texto y números
      if (id == "email") {
        if (
          !/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(
            formulario[inputs_names[i]].value
          )
        ) {
          validacion.estado = false;
          validacion.errores[i].push(
            "El campo " + inputs_names[i] + " no es un email válido"
          );
        }
      }

      // Requerido
      if (id == "requerido") {
        if (formulario[inputs_names[i]].value == "") {
          validacion.estado = false;
          validacion.errores[i].push(
            "El campo " + inputs_names[i] + " es requerido"
          );
        }
      }

      // Teléfono
      if (id == "telefono") {
        if (!/^[0-9]{9}$/.test(formulario[inputs_names[i]].value)) {
          validacion.estado = false;
          validacion.errores[i].push(
            "El campo " + inputs_names[i] + " no es un teléfono válido"
          );
        }
      }
    });

    i++;
  });

  // console.log(validacion)

  return validacion;
}

function ImprimirErroresEnFormulario(formulario, validacion) {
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
