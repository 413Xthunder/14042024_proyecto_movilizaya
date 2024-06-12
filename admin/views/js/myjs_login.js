function Loguearse(formulario) {
    // console.log(this.form.usuario);

    // Evito que se envie el formulario
    event.preventDefault()
  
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

        formulario.submit();

    }
  
    // console.log(validacion);
  }