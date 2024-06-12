// Verifico si el elemento con id "map" existe en la página
if ($("#map").length > 0) {

  // Configuro las opciones del SearchBox del mapa de TomTom
  var options = {
    searchOptions: {
      key: "B2qg5FQtz73DS4URxQl6Z47CyC5OWny0",
      language: "es-ES",
      limit: 6, // Límite máximo de resultados de búsqueda
    },
    autocompleteOptions: {
      key: "B2qg5FQtz73DS4URxQl6Z47CyC5OWny0",
      language: "es-ES",
    },
  };

  // Inicializo el SearchBox con las opciones configuradas
  var ttSearchBox = new tt.plugins.SearchBox(tt.services, options);
  // Creo una instancia para manejar los marcadores de búsqueda en el mapa
  var searchMarkersManager = new SearchMarkersManager(map);

  // Defino los eventos para el SearchBox
  ttSearchBox.on("tomtom.searchbox.resultsfound", handleResultsFound);
  ttSearchBox.on("tomtom.searchbox.resultselected", handleResultSelection);
  ttSearchBox.on("tomtom.searchbox.resultfocused", handleResultSelection);
  ttSearchBox.on("tomtom.searchbox.resultscleared", handleResultClearing);

  // Añado el SearchBox al mapa en la posición "top-left"
  map.addControl(ttSearchBox, "top-left");

  // Manejo el evento de resultados encontrados
  function handleResultsFound(event) {
    var results = event.data.results.fuzzySearch.results;

    // Si no hay resultados, limpio los marcadores
    if (results.length === 0) {
      searchMarkersManager.clear();
    }

    // Dibujo los resultados en el mapa y ajusto la vista
    searchMarkersManager.draw(results);
    fitToViewport(results);
  }

  // Manejo la selección de un resultado
  function handleResultSelection(event) {
    var result = event.data.result;

    // Si el resultado es de tipo "category" o "brand", no hago nada
    if (result.type === "category" || result.type === "brand") {
      return;
    }

    // Dibujo el marcador del resultado seleccionado y ajusto la vista
    searchMarkersManager.draw([result]);
    fitToViewport(result);
  }

  // Ajusto la vista del mapa para incluir todos los marcadores
  function fitToViewport(markerData) {
    if (!markerData || (markerData instanceof Array && !markerData.length)) {
      return;
    }
    var bounds = new tt.LngLatBounds();
    if (markerData instanceof Array) {
      markerData.forEach(function (marker) {
        bounds.extend(getBounds(marker));
      });
    } else {
      bounds.extend(getBounds(markerData));
    }
    map.fitBounds(bounds, { padding: 100, linear: true });
  }

  // Obtengo los límites geográficos de los datos del marcador
  function getBounds(data) {
    var btmRight;
    var topLeft;
    if (data.viewport) {
      btmRight = [
        data.viewport.btmRightPoint.lng,
        data.viewport.btmRightPoint.lat,
      ];
      topLeft = [
        data.viewport.topLeftPoint.lng,
        data.viewport.topLeftPoint.lat,
      ];
    }
    return [btmRight, topLeft];
  }

  // Manejo el evento de limpiar resultados
  function handleResultClearing() {
    searchMarkersManager.clear();
  }

  // Constructor para gestionar los marcadores de búsqueda
  function SearchMarkersManager(map, options) {
    this.map = map;
    this._options = options || {};
    this._poiList = undefined;
    this.markers = {};
  }

  // Dibujo los marcadores en el mapa
  SearchMarkersManager.prototype.draw = function (poiList) {
    this._poiList = poiList;
    this.clear(); // Limpio los marcadores existentes
    this._poiList.forEach(function (poi) {
      var markerId = poi.id;
      var poiOpts = {
        name: poi.poi ? poi.poi.name : undefined,
        address: poi.address ? poi.address.freeformAddress : "",
        distance: poi.dist,
        classification: poi.poi ? poi.poi.classifications[0].code : undefined,
        position: poi.position,
        entryPoints: poi.entryPoints,
      };
      var marker = new SearchMarker(poiOpts, this._options);
      marker.addTo(this.map);
      this.markers[markerId] = marker;
    }, this);
  };

  // Limpio todos los marcadores del mapa
  SearchMarkersManager.prototype.clear = function () {
    for (var markerId in this.markers) {
      var marker = this.markers[markerId];
      marker.remove();
    }
    this.markers = {};
    this._lastClickedMarker = null;
  };

  // Constructor para crear un marcador de búsqueda
  function SearchMarker(poiData, options) {
    this.poiData = poiData;
    this.options = options || {};
    this.marker = new tt.Marker({
      element: this.createMarker(),
      anchor: "bottom",
    });
    var lon = this.poiData.position.lng || this.poiData.position.lon;
    this.marker.setLngLat([lon, this.poiData.position.lat]);
  }

  // Añado el marcador al mapa
  SearchMarker.prototype.addTo = function (map) {
    this.marker.addTo(map);
    this._map = map;
    return this;
  };

  // Creo el elemento HTML para el marcador
  SearchMarker.prototype.createMarker = function () {
    var elem = document.createElement("div");
    elem.className = "tt-icon-marker-black tt-search-marker";
    if (this.options.markerClassName) {
      elem.className += " " + this.options.markerClassName;
    }
    var innerElem = document.createElement("div");
    innerElem.setAttribute(
      "style",
      "background: white; width: 10px; height: 10px; border-radius: 50%; border: 3px solid black;"
    );

    elem.appendChild(innerElem);
    return elem;
  };

  // Remuevo el marcador del mapa
  SearchMarker.prototype.remove = function () {
    this.marker.remove();
    this._map = null;
  };

  // Configuro opciones adicionales para el SearchBox
  ttSearchBox.updateOptions({
    minNumberOfCharacters: 5, // Número mínimo de caracteres antes de buscar
    showSearchButton: false, // No mostrar el botón de búsqueda
    labels: {
      placeholder: "Busca un lugar...", // Texto del placeholder
    },
  });

  // Ejecuto una consulta inicial vacía
  ttSearchBox.query();
}

