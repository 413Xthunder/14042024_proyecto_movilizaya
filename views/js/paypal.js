var precio = 0.0;

function EstablecerPrecioDinamico(valor) {
  precio = valor;
}

paypal
  .Buttons({
    createOrder: function (data, actions) {
      return actions.order.create({
        purchase_units: [
          {
            amount: {
              value: precio, // Monto del pago
            },
          },
        ],
      });
    },
    onApprove: function (data, actions) {

        
        
        return actions.order.capture().then(function (details) {
            
            $("#visor-paypal")
                        .text("Pago realizado. Puedes continuar.")
                        .removeClass("text-danger")
                        .addClass("text-success");

            $("#pagado").prop("checked", true);

           $("#paypal-button-container").fadeOut(1000)
      });
    },
    onCancel: function (data) {
      //   console.log("Pago cancelado por el usuario");

      $("#visor-paypal")
                .text("Se ha cancelado el pago... El pago es necesario para continuar.")
                .removeClass("text-success")
                .addClass("text-danger");
    },
    onError: function (err) {
        $("#visor-paypal")
        .text("El pago no se pudo realizar porque ha ocurrido un error.")
        .removeClass("text-success")
        .addClass("text-danger");

      console.error("Error durante el proceso de pago:", err);
    },
  })
  .render("#paypal-button-container");
