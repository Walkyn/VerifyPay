import ApexCharts from "apexcharts";

// ===== chartThree
const chart03 = () => {
  let chartThreeInstance = null;
  let currentPeriod = 'mes';

  const initializeChart = (data) => {
    
    const chartThreeOptions = {
      series: [
        {
          name: "Total Transacciones",
          data: data.map(item => item.transactions),
        },
        {
          name: "Total Monto (S/)",
          data: data.map(item => item.amount),
        },
      ],
    legend: {
      show: true,
      position: "top",
      horizontalAlign: "right",
      fontSize: "12px",
      fontFamily: "Outfit, sans-serif",
    },
    colors: ["#465FFF", "#9CB9FF"],
    chart: {
      fontFamily: "Outfit, sans-serif",
      height: 310,
      type: "area",
      toolbar: {
        show: false,
      },
    },
    fill: {
      gradient: {
        enabled: true,
        opacityFrom: 0.55,
        opacityTo: 0,
      },
    },
    stroke: {
      curve: "straight",
      width: ["2", "2"],
    },

    markers: {
      size: 0,
    },
    labels: {
      show: false,
      position: "top",
    },
    grid: {
      xaxis: {
        lines: {
          show: false,
        },
      },
      yaxis: {
        lines: {
          show: true,
        },
      },
    },
    dataLabels: {
      enabled: false,
    },
    tooltip: {
      x: {
        show: false,
      },
      y: {
        formatter: function (val, { seriesIndex }) {
          if (seriesIndex === 0) {
            return val + " transacciones";
          } else {
            return "S/ " + val.toLocaleString('es-PE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
          }
        },
      },
    },
    xaxis: {
      type: "category",
      categories: data.map(item => item.period),
      axisBorder: {
        show: false,
      },
      axisTicks: {
        show: false,
      },
      tooltip: false,
    },
    yaxis: [
      {
        title: {
          text: "Transacciones",
          style: {
            fontSize: "12px",
            fontWeight: 600,
            color: "#64748b"
          }
        },
      },
      {
        opposite: true,
        title: {
          text: "Monto (S/)",
          style: {
            fontSize: "12px",
            fontWeight: 600,
            color: "#64748b"
          }
        },
      }
    ],
  };

  return chartThreeOptions;
  };

  const updateChart = async (period) => {
    try {
      
      const response = await fetch(`/chart-three-data?period=${period}`, {
        method: 'GET',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content'),
          'Content-Type': 'application/json'
        }
      });

      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }

      const responseData = await response.json();
      
      if (!responseData.success) {
        throw new Error(responseData.error || 'Error al obtener datos');
      }
      
      const chartOptions = initializeChart(responseData.data);
      
      if (chartThreeInstance) {
        chartThreeInstance.updateOptions(chartOptions, true, true);
      } else {
        chartThreeInstance = new ApexCharts(
          document.querySelector("#chartThree"),
          chartOptions
        );
        chartThreeInstance.render();
      }
      
      currentPeriod = period;
    } catch (error) {
    }
  };

  const setupFilterButtons = () => {
    // Usar delegación de eventos para manejar clics dinámicos
    document.addEventListener('click', (e) => {
      const button = e.target.closest('button');
      if (!button) return;
      
      const text = button.textContent.toLowerCase().trim();
      if (text === 'semana' || text === 'mes' || text === 'año') {
        // Verificar que el botón esté en el gráfico 3
        const chartCard = button.closest('.rounded-2xl');
        if (chartCard && chartCard.querySelector('#chartThree')) {
          e.preventDefault();
          e.stopPropagation();
          updateChart(text);
        }
      }
    });
  };

  const chartSelector = document.querySelectorAll("#chartThree");

  if (chartSelector.length) {
    // Inicializar con datos por defecto (mes)
    const initialData = window.chartThreeData || { data: [] };
    const chartOptions = initializeChart(initialData.data);
    
    chartThreeInstance = new ApexCharts(
      document.querySelector("#chartThree"),
      chartOptions
    );
    chartThreeInstance.render();
    
    // Configurar botones de filtro
    setupFilterButtons();
  }
};

export default chart03;
