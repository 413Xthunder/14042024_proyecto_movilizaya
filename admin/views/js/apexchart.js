// SCRIPTS PARA LAS GRÁFICAS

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
