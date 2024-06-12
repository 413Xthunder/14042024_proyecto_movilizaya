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
          if (!/^\S+$/.test(formulario[inputs_names[i]].value) && formulario[inputs_names[i]].value != "") {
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