// Si existe el contenedor donde se debería renderizar el mapa...
if ($("#map").length > 0) {
  // INTEGRACIÓN Y CONFIGURACIÓN BASE DE TOMTOM
  //   Longitud y Latitud de inicio (Centrada en España, Madrid)
  let center = [-3.7, 40.4];

  //   Configuración de la instancia de tt (precreada)
  tt.setProductInfo("key_mapas_rutas_tomtom_api", "6.15.0");
  map = tt.map({
    key: "B2qg5FQtz73DS4URxQl6Z47CyC5OWny0", // API Key
    container: "map", // Id del contenedor (<div>)
    center: center, // Array que determina la Longitud y Latitud de inicio
    zoom: 4.7, // Zomm de inicio
    style:
      "https://api.tomtom.com/style/1/style/*?map=2/basic_street-satellite&poi_dynamic-satellite&key=B2qg5FQtz73DS4URxQl6Z47CyC5OWny0", // Estilo de satélite
    });
    // console.log("AAAAAAAAAAAA");
  // FIN DE INTEGRACIÓN BASE DE TOMTOM
}
// Si no existe...
else {

  // Se inicia la variable a fin de evitar errores
  const map = null

}
