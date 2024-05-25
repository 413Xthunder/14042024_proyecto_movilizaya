if ($("#map").length > 0) {
  var startPoint = null;
  var endPoint = null;
  var lineLayerId = "line"; // ID base para la capa de la línea
  var lineCounter = 0; // Contador para generar IDs únicos de capa de línea
  var markers = []; // Lista para almacenar los marcadores agregados al mapa

  // Función para manejar el clic en el mapa
  function handleMapClick(event) {
    var clickedPoint = event.lngLat;

    if (!startPoint) {
      // Si no hay un punto de inicio, establecer el punto clicado como punto de inicio
      startPoint = addMarker(clickedPoint);
      // console.log("Punto de inicio establecido en:", startPoint.getLngLat());

      let JsonDatosCiudadOrigen =
        "https://api.openrouteservice.org/geocode/reverse?api_key=5b3ce3597851110001cf62489e58b976cac14020908ab15d726b2545&point.lon=" +
        startPoint.getLngLat().lng.toFixed(5) +
        "&point.lat=" +
        startPoint.getLngLat().lat.toFixed(5);

      fetch(JsonDatosCiudadOrigen)
        .then((response) => response.json())
        .then((data) => {
          // console.log(data);

          if (!("locality" in data.features[0].properties)) {
            startPoint = null;
            markers[0].remove();
            markers.pop();
          } else {
            $("#formularioNuevaPublicacion")
              .find("#x_origen")
              .val(startPoint.getLngLat().lng.toFixed(5));

            $("#formularioNuevaPublicacion")
              .find("#y_origen")
              .val(startPoint.getLngLat().lat.toFixed(5));

            $("#formularioNuevaPublicacion")
              .find("#origen")
              .val(data.features[0].properties.label);
          }
        })
        .catch((error) => {
          console.error("Error al obtener la ruta:", error);

          Swal.fire({
            title: "Error",
            text: "Algo no ha salido como se esperaba, intentelo de nuevo",
            icon: "error",
          });

          // Quitar los datos de destino y origen del formulario
          $("#formularioNuevaPublicacion").find("#x_destino").val("");

          $("#formularioNuevaPublicacion").find("#y_destino").val("");

          $("#formularioNuevaPublicacion").find("#destino").val("");

          $("#formularioNuevaPublicacion").find("#x_origen").val("");

          $("#formularioNuevaPublicacion").find("#y_origen").val("");

          $("#formularioNuevaPublicacion").find("#origen").val("");
        });
    } else if (!endPoint) {
      // Si hay un punto de inicio pero no hay un punto final, establecer el punto clicado como punto final
      endPoint = addMarker(clickedPoint);
      // console.log("Punto final establecido en:", endPoint.getLngLat());

      let JsonDatosCiudadOrigen =
        "https://api.openrouteservice.org/geocode/reverse?api_key=5b3ce3597851110001cf62489e58b976cac14020908ab15d726b2545&point.lon=" +
        endPoint.getLngLat().lng.toFixed(5) +
        "&point.lat=" +
        endPoint.getLngLat().lat.toFixed(5);

      fetch(JsonDatosCiudadOrigen)
        .then((response) => response.json())
        .then((data) => {
          // console.log(data);

          if (!("locality" in data.features[0].properties)) {
            endPoint = null;
            markers[1].remove();
            // console.log(markers);
            markers.pop();
            // console.log(markers);
          } else {
            // console.log(markers);

            $("#formularioNuevaPublicacion")
              .find("#x_destino")
              .val(endPoint.getLngLat().lng.toFixed(5));

            $("#formularioNuevaPublicacion")
              .find("#y_destino")
              .val(endPoint.getLngLat().lat.toFixed(5));

            $("#formularioNuevaPublicacion")
              .find("#destino")
              .val(data.features[0].properties.label);

            // let JsonDatosRuta = "http://router.project-osrm.org/route/v1/driving/" + startPoint.getLngLat().lng.toFixed(5) + "," + startPoint.getLngLat().lat.toFixed(5) + ";" + endPoint.getLngLat().lng.toFixed(5) + "," + endPoint.getLngLat().lat.toFixed(5) + "?geometries=geojson&steps=true"
            let JsonDatosRuta =
              "https://api.openrouteservice.org/v2/directions/driving-car?api_key=5b3ce3597851110001cf62489e58b976cac14020908ab15d726b2545&start=" +
              startPoint.getLngLat().lng.toFixed(5) +
              "," +
              startPoint.getLngLat().lat.toFixed(5) +
              "&end=" +
              endPoint.getLngLat().lng.toFixed(5) +
              "," +
              endPoint.getLngLat().lat.toFixed(5) +
              "";

            fetch(JsonDatosRuta)
              .then((response) => response.json())
              .then((data) => {
                // console.log(data);
                // Obtener las coordenadas de la ruta original
                var coordenadas = data.features[0].geometry.coordinates;

                // Generar un ID único para la capa de la línea
                var uniqueLineLayerId = lineLayerId + "_" + lineCounter++;

                // Agregar la línea al mapa con los puntos interpolados
                map.addLayer({
                  id: uniqueLineLayerId,
                  type: "line",
                  source: {
                    type: "geojson",
                    data: {
                      type: "Feature",
                      properties: {},
                      geometry: {
                        type: "LineString",
                        coordinates: coordenadas,
                      },
                    },
                  },
                  layout: {
                    "line-join": "round",
                    "line-cap": "round",
                  },
                  paint: {
                    "line-color": "#78b49c", // Color de la línea
                    "line-width": 5, // Grosor de la línea
                  },
                });
              })
              .catch((error) => {
                console.error("Error al obtener la ruta:", error);

                Swal.fire({
                  title: "Error",
                  text: "No ha sido posible establecer una ruta, por favor vuelve a intentarlo",
                  icon: "error",
                });

                $("#formularioNuevaPublicacion").find("#x_origen").val("");

                $("#formularioNuevaPublicacion").find("#y_origen").val("");

                $("#formularioNuevaPublicacion").find("#x_destino").val("");

                $("#formularioNuevaPublicacion").find("#y_destino").val("");

                $("#formularioNuevaPublicacion").find("#origen").val("");

                $("#formularioNuevaPublicacion").find("#destino").val("");

                // Limpiar los puntos de inicio y final
                startPoint = null;
                endPoint = null;

                // Remover todos los marcadores del mapa
                markers.forEach(function (marker) {
                  marker.remove();
                });

                markers = []; // Vaciar la lista de marcadores
              });
          }
        })
        .catch((error) => {
          console.error("Error al obtener la ruta:", error);

          Swal.fire({
            title: "Error",
            text: "Algo no ha salido como se esperaba, intentelo de nuevo",
            icon: "error",
          });

          $("#formularioNuevaPublicacion").find("#y_destino").val("");
          // Quitar los datos de destino y origen del formulario
          $("#formularioNuevaPublicacion").find("#x_destino").val("");

          $("#formularioNuevaPublicacion").find("#y_destino").val("");

          $("#formularioNuevaPublicacion").find("#destino").val("");

          $("#formularioNuevaPublicacion").find("#x_origen").val("");

          $("#formularioNuevaPublicacion").find("#y_origen").val("");

          $("#formularioNuevaPublicacion").find("#origen").val("");
        });
    }
  }

  // Manejar el clic en el mapa
  map.on("click", handleMapClick);

  function BorrarRuta() {
    // Limpiar los puntos de inicio y final
    startPoint = null;
    endPoint = null;

    // Remover todos los marcadores del mapa
    markers.forEach(function (marker) {
      marker.remove();
    });

    markers = [];

    // Remover todas las líneas del mapa
    for (var i = 0; i < lineCounter; i++) {
      removeLayer(lineLayerId + "_" + i);
    }

    // Quitar los datos de destino y origen del formulario
    $("#formularioNuevaPublicacion").find("#x_destino").val("");

    $("#formularioNuevaPublicacion").find("#y_destino").val("");

    $("#formularioNuevaPublicacion").find("#destino").val("");

    $("#formularioNuevaPublicacion").find("#x_origen").val("");

    $("#formularioNuevaPublicacion").find("#y_origen").val("");

    $("#formularioNuevaPublicacion").find("#origen").val("");

    // console.log("Marcadores y líneas limpiados");
  }

  // Manejar clic en el botón para limpiar marcadores y la línea
  document
    .getElementById("clearMarkersButton")
    .addEventListener("click", BorrarRuta);

  function addMarker(coordinates) {
    var element = document.createElement("div");
    element.id = "marker";

    var marker = new tt.Marker({ element: element })
      .setLngLat(coordinates)
      .addTo(map);
    markers.push(marker); // Agrega el marcador a la lista de marcadores
    return marker;
  }

  function removeLayer(layerId) {
    if (map.getLayer(layerId)) {
      map.removeLayer(layerId);
    }
  }
}
