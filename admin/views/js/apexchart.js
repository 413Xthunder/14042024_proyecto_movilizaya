// SCRIPTS PARA LAS GRÁFICAS

// GRÁFICA USUARIOS X MES DE ADMIN/INICIO --->

if (document.querySelector("#datos_chart_usuarios_por_mes")) {
  var datos_usuarios_por_mes_JSON = document.querySelector(
    "#datos_chart_usuarios_por_mes"
  ).value;
  var datos_usuarios_por_mes = JSON.parse(datos_usuarios_por_mes_JSON);

  // console.log(datos_usuarios_por_mes_JSON);
  // console.log(datos_usuarios_por_mes);

  var date = new Date();

  var options = {
    series: [
      {
        name: "Usuarios",
        data: datos_usuarios_por_mes.map(function (element) {
          return element.total_usuarios;
        }),
      },
    ],
    chart: {
      height: 350,
      type: "line",
      zoom: {
        enabled: false,
      },
    },
    dataLabels: {
      enabled: false,
    },
    stroke: {
      curve: "straight",
    },
    title: {
      text: "Usuarios registrados en cada mes (" + date.getFullYear() + ")",
      align: "left",
    },
    grid: {
      row: {
        colors: ["#DDFFFF", "#CCFFFF"], // takes an array which will be repeated on columns
        opacity: 0.5,
      },
    },
    xaxis: {
      categories: datos_usuarios_por_mes.map(function (element) {
        return element.mes;
      }),
    },
    yaxis: {
      forceNiceScale: true,
      labels: {
        formatter: function (value) {
          return Math.round(value); // Redondea el valor al número entero más cercano
        },
      },
    },
  };

  var chart = new ApexCharts(
    document.querySelector("#chart_usuarios_por_mes"),
    options
  );
  chart.render();
}

// FIN GRÁFICA USUARIOS X MES DE ADMIN/INICIO <---

// GRÁFICA USUARIOS PREMIUM DE ADMIN/INICIO --->

if (document.querySelector("#datos_chart_usuarios_normales_y_premium")) {
  var datos_usuarios_normales_y_premium_JSON = document.querySelector(
    "#datos_chart_usuarios_normales_y_premium"
  ).value;

  var datos_usuarios_normales_y_premium = JSON.parse(
    datos_usuarios_normales_y_premium_JSON
  );

  // console.log(datos_usuarios_normales_y_premium_JSON);
  // console.log(datos_usuarios_normales_y_premium);

  var options = {
    series: datos_usuarios_normales_y_premium.map(function (element) {
      return element.cantidad;
    }),
    chart: {
      width: "100%",
      height: "200%",
      type: "pie",
    },
    labels: datos_usuarios_normales_y_premium.map(function (element) {
      return element.tipo_usuario;
    }),
    colors: ['#00FF00','#FF0000','#FFC107'],
    title: {
      text: "Usuarios Premium",
      align: "center",
    },
    responsive: [
      {
        breakpoint: 480,
        options: {
          chart: {
            width: 200,
          },
          legend: {
            position: "bottom",
          },
        },
      },
    ],
  };

  var chart = new ApexCharts(document.querySelector("#chart_usuarios_normales_y_premium"), options);
  chart.render();
}

// FIN GRÁFICA USUARIOS PREMIUM DE ADMIN/INICIO <---

// GRÁFICA USUARIOS ACTIVOS DE ADMIN/INICIO --->

if (document.querySelector("#datos_chart_usuarios_activos")) {
  var datos_usuarios_normales_y_premium_JSON = document.querySelector(
    "#datos_chart_usuarios_activos"
  ).value;

  var datos_usuarios_normales_y_premium = JSON.parse(
    datos_usuarios_normales_y_premium_JSON
  );

  // console.log(datos_usuarios_normales_y_premium_JSON);
  // console.log(datos_usuarios_normales_y_premium);

  var options = {
    series: datos_usuarios_normales_y_premium.map(function (element) {
      return element.cantidad;
    }),
    chart: {
      width: "100%",
      height: "200%",
      type: "pie",
    },
    labels: datos_usuarios_normales_y_premium.map(function (element) {
      return element.tipo_usuario;
    }),
    colors: ['#00FF00','#FF0000','#FFC107'],
    title: {
      text: "Usuarios Activos",
      align: "center",
    },
    responsive: [
      {
        breakpoint: 480,
        options: {
          chart: {
            width: 200,
          },
          legend: {
            position: "bottom",
          },
        },
      },
    ],
  };

  var chart = new ApexCharts(document.querySelector("#chart_usuarios_activos"), options);
  chart.render();
}

// FIN GRÁFICA USUARIOS ACTIVOS DE ADMIN/INICIO <---