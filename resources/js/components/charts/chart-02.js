import ApexCharts from "apexcharts";

// ===== chartTwo
const chart02 = () => {
  // Obtener datos del servidor
  const chartData = window.chartData || { growth_percentage: 0 };
  const growthPercentage = Math.abs(chartData.growth_percentage || 0);
  
  const chartTwoOptions = {
    series: [Math.min(growthPercentage, 100)],
    colors: [chartData.growth_percentage >= 0 ? "#10B981" : "#EF4444"],
    chart: {
      fontFamily: "Outfit, sans-serif",
      type: "radialBar",
      height: window.innerWidth < 640 ? 250 : 330,
      sparkline: {
        enabled: true,
      },
    },
    plotOptions: {
      radialBar: {
        startAngle: -90,
        endAngle: 90,
        hollow: {
          size: "80%",
        },
        track: {
          background: "#E4E7EC",
          strokeWidth: "100%",
          margin: 5, // margin is in pixels
        },
        dataLabels: {
          name: {
            show: false,
          },
          value: {
            fontSize: window.innerWidth < 640 ? "28px" : "36px",
            fontWeight: "600",
            offsetY: window.innerWidth < 640 ? 45 : 60,
            color: "#1D2939",
            formatter: function (val) {
              return val.toFixed(1) + "%";
            },
          },
        },
      },
    },
    fill: {
      type: "solid",
      colors: [chartData.growth_percentage >= 0 ? "#10B981" : "#EF4444"],
    },
    stroke: {
      lineCap: "round",
    },
    labels: ["Crecimiento"],
  };

  const chartSelector = document.querySelectorAll("#chartTwo");

  if (chartSelector.length) {
    const chartFour = new ApexCharts(
      document.querySelector("#chartTwo"),
      chartTwoOptions,
    );
    chartFour.render();
  }
};

export default chart02;
