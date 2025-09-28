import ApexCharts from "apexcharts";

// ===== chartOne
const chart01 = () => {
  // Obtener datos del servidor
  const chartData = window.chartData || { monthly: [] };
  const monthlyData = chartData.monthly || [];
  
  const chartOneOptions = {
    series: [
      {
        name: "Ingresos (S/)",
        data: monthlyData.map(month => month.amount),
      },
    ],
    colors: ["#465fff"],
    chart: {
      fontFamily: "Outfit, sans-serif",
      type: "bar",
      height: 180,
      toolbar: {
        show: false,
      },
    },
    plotOptions: {
      bar: {
        horizontal: false,
        columnWidth: "39%",
        borderRadius: 5,
        borderRadiusApplication: "end",
      },
    },
    dataLabels: {
      enabled: false,
    },
    stroke: {
      show: true,
      width: 4,
      colors: ["transparent"],
    },
    xaxis: {
      categories: monthlyData.map(month => month.month),
      axisBorder: {
        show: false,
      },
      axisTicks: {
        show: false,
      },
    },
    legend: {
      show: true,
      position: "top",
      horizontalAlign: "left",
      fontFamily: "Outfit",

      markers: {
        radius: 99,
      },
    },
    yaxis: {
      title: {
        text: "Monto (S/)",
        style: {
          fontSize: "12px",
          fontWeight: 600,
          color: "#64748b"
        }
      },
    },
    grid: {
      yaxis: {
        lines: {
          show: true,
        },
      },
    },
    fill: {
      opacity: 1,
    },

    tooltip: {
      x: {
        show: false,
      },
      y: {
        formatter: function (val) {
          return "S/ " + val.toLocaleString('es-PE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        },
      },
    },
  };

  const chartSelector = document.querySelectorAll("#chartOne");

  if (chartSelector.length) {
    const chartFour = new ApexCharts(
      document.querySelector("#chartOne"),
      chartOneOptions,
    );
    chartFour.render();
  }
};

export default chart01;
