var ultimaActualizacion = Date.now();

// Función para cargar los mensajes al inicio
$(document).ready(function () {
  setInterval(function () {
    var receptor = $("#receptor").val();
    var receptor_usuario = $("#receptor_usuario").val();
    var emisor_usuario = $("#emisor_usuario").val();

    var formData = new FormData();
    formData.append("receptor", receptor);

    $.ajax({
      url: "views/ajax/obtener_mensajes.php",
      contentType: false,
      processData: false,
      type: "POST",
      data: formData,
      success: function (data) {
        // console.log(data);

        $("#mensaje-container").empty();

        var html = "";

        data.mensaje.forEach(function (elemento) {
          var fecha = elemento.fecha.toString().substring(0, 10);

          var hora = elemento.fecha.toString().substring(16, 11);
          var [hour, minute] = hora.split(":");

          date = new Date(fecha);
          date.setHours(hour);
          date.setMinutes(minute);

          console.log(date);

          html = "";

          if (elemento.receptor == receptor) {
            html = `
                <div class="bg-primary p-2 ps-3 rounded-bottom-4 rounded-end-4 my-4 me-10 me-auto" style="width: 40vw">
                    <b class="titulo">${emisor_usuario}: </b>
                    <p>${elemento.mensaje}</p>
                    <b class="titulo d-block" style="text-align: right !important;"> `

                    if (elemento.visto) {

                      html += `<span class="uil uil-eye me-1 align-middle"></span> `;
                      
                    }
                    else {
                      
                      html += `<span class="uil uil-eye-slash me-1 align-middle"></span> `;

                    }

                      html += `${date.getHours().toString().padStart(2,"0") + ":" + date.getMinutes().toString().padStart(2,"0")} 
                    </b>
                </div>
                `;
          } else {
            html = `
                <div class="bg-outline-primary p-2 ps-3 rounded-bottom-4 rounded-start-4 my-4 ms-10 ms-auto" style="width: 40vw">
                    <b class="titulo">${receptor_usuario}: </b>
                    <p>${elemento.mensaje}</p>
                    <b class="titulo d-block" style="text-align: right !important;">${date.getHours() + ":" + date.getMinutes()} </b>
                </div>
                `;
          }

          $("#mensaje-container").append(html);
        });
      },
      error: function (error) {
        // Swal.fire({
        //   title: "Error",
        //   text: "No se pudo recuperar los mensajes",
        //   icon: "error",
        // });
        console.log("Error al obtener datos", error);
      },
    });
  }, 1000);
});

// Función para enviar un mensaje
function enviarMensaje(formulario) {
  if (formulario.mensaje.value) {
    var formData = new FormData();
    formData.append("mensaje", formulario.mensaje.value);
    formData.append("receptor", formulario.receptor.value);

    $.ajax({
      url: "views/ajax/InsertarMensaje.php",
      contentType: false,
      processData: false,
      type: "POST",
      data: formData,
      success: function (data) {
        // console.log(data);

        $("#mensaje").val("");
      },
      error: function (error) {
        Swal.fire({
          title: "Error",
          text: "No se pudo enviar el mensaje",
          icon: "error",
        });
        console.log("Error al obtener datos", error);
      },
    });
  }
}

// Agregar un listener al input para el evento keypress
$("#mensaje").keypress(function (event) {
  // Verificar si la tecla presionada es Enter (código 13)
  if (event.which === 13) {
    // Evitar el comportamiento predeterminado de enviar el formulario
    event.preventDefault();
    // Ejecutar la función para enviar el mensaje
    enviarMensaje(this.form);
  }
});
