import { Calendar } from "@fullcalendar/core";
import dayGridPlugin from "@fullcalendar/daygrid";
import listPlugin from "@fullcalendar/list";
import timeGridPlugin from "@fullcalendar/timegrid";
import interactionPlugin from "@fullcalendar/interaction";
import esLocale from '@fullcalendar/core/locales/es';

/*========Calendario de Préstamos=========*/
/*=======================================*/

document.addEventListener("DOMContentLoaded", function () {
  const calendarWrapper = document.querySelector("#calendar");

  if (calendarWrapper) {
    /*=================*/
    //  Variables de fecha del calendario
    /*=================*/
    const newDate = new Date();
    const getDynamicMonth = () => {
      const month = newDate.getMonth() + 1;
      return month < 10 ? `0${month}` : `${month}`;
    };

    /*=================*/
    // Elementos del Modal del Calendario
    /*=================*/
    const calendarsEvents = {
      "Préstamo 7 días": "danger",
      "Préstamo 30 días": "success",
      "Pago Pendiente": "warning",
      "Pago Completado": "primary",
    };

    /*=====================*/
    // Elementos y opciones del calendario
    /*=====================*/
    const calendarEl = document.querySelector("#calendar");

    const calendarHeaderToolbar = {
      left: "prev,next",
      center: "title",
      right: "dayGridMonth,timeGridWeek,timeGridDay",
    };

    // Eventos de prueba para préstamos con información detallada
    const calendarEventsList = [
      {
        id: 1,
        title: "Préstamo 7 días - Juan Pérez",
        start: `${newDate.getFullYear()}-${getDynamicMonth()}-01`,
        end: `${newDate.getFullYear()}-${getDynamicMonth()}-08`,
        extendedProps: { 
          calendar: "Préstamo 7 días",
          cliente: "Juan Pérez",
          codigo: "PREST-001",
          monto: "$1,000.00",
          tipo: "Préstamo 7 días",
          interes: "15%",
          total: "$1,150.00",
          fechaInicio: "01/12/2024",
          fechaVencimiento: "08/12/2024",
          estado: "Pendiente",
          diasRestantes: "3 días"
        },
      },
      {
        id: 2,
        title: "Préstamo 30 días - María García",
        start: `${newDate.getFullYear()}-${getDynamicMonth()}-05`,
        end: `${newDate.getFullYear()}-${getDynamicMonth()}-05`,
        extendedProps: { 
          calendar: "Préstamo 30 días",
          cliente: "María García",
          codigo: "PREST-002",
          monto: "$2,500.00",
          tipo: "Préstamo 30 días",
          interes: "20%",
          total: "$3,000.00",
          fechaInicio: "05/12/2024",
          fechaVencimiento: "05/01/2025",
          estado: "Pendiente",
          diasRestantes: "25 días"
        },
      },
      {
        id: 3,
        title: "Pago Pendiente - Carlos López",
        start: `${newDate.getFullYear()}-${getDynamicMonth()}-10`,
        extendedProps: { 
          calendar: "Pago Pendiente",
          cliente: "Carlos López",
          codigo: "PREST-003",
          monto: "$800.00",
          tipo: "Préstamo 7 días",
          interes: "15%",
          total: "$920.00",
          fechaInicio: "03/12/2024",
          fechaVencimiento: "10/12/2024",
          estado: "Vence Hoy",
          diasRestantes: "0 días"
        },
      },
      {
        id: 4,
        title: "Pago Completado - Ana Rodríguez",
        start: `${newDate.getFullYear()}-${getDynamicMonth()}-12`,
        extendedProps: { 
          calendar: "Pago Completado",
          cliente: "Ana Rodríguez",
          codigo: "PREST-004",
          monto: "$1,200.00",
          tipo: "Préstamo 7 días",
          interes: "15%",
          total: "$1,380.00",
          fechaInicio: "05/12/2024",
          fechaVencimiento: "12/12/2024",
          estado: "Pagado",
          diasRestantes: "Pagado"
        },
      },
      {
        id: 5,
        title: "Préstamo 7 días - Luis Martínez",
        start: `${newDate.getFullYear()}-${getDynamicMonth()}-15`,
        end: `${newDate.getFullYear()}-${getDynamicMonth()}-22`,
        extendedProps: { 
          calendar: "Préstamo 7 días",
          cliente: "Luis Martínez",
          codigo: "PREST-005",
          monto: "$1,500.00",
          tipo: "Préstamo 7 días",
          interes: "15%",
          total: "$1,725.00",
          fechaInicio: "15/12/2024",
          fechaVencimiento: "22/12/2024",
          estado: "Pendiente",
          diasRestantes: "5 días"
        },
      },
      {
        id: 6,
        title: "Préstamo 30 días - Carmen Silva",
        start: `${newDate.getFullYear()}-${getDynamicMonth()}-18`,
        end: `${newDate.getFullYear()}-${getDynamicMonth()}-18`,
        extendedProps: { 
          calendar: "Préstamo 30 días",
          cliente: "Carmen Silva",
          codigo: "PREST-006",
          monto: "$3,000.00",
          tipo: "Préstamo 30 días",
          interes: "20%",
          total: "$3,600.00",
          fechaInicio: "18/12/2024",
          fechaVencimiento: "18/01/2025",
          estado: "Pendiente",
          diasRestantes: "28 días"
        },
      },
      {
        id: 7,
        title: "Pago Pendiente - Roberto Díaz",
        start: `${newDate.getFullYear()}-${getDynamicMonth()}-20`,
        extendedProps: { 
          calendar: "Pago Pendiente",
          cliente: "Roberto Díaz",
          codigo: "PREST-007",
          monto: "$900.00",
          tipo: "Préstamo 7 días",
          interes: "15%",
          total: "$1,035.00",
          fechaInicio: "13/12/2024",
          fechaVencimiento: "20/12/2024",
          estado: "Vence Hoy",
          diasRestantes: "0 días"
        },
      },
      {
        id: 8,
        title: "Préstamo 7 días - Patricia Vega",
        start: `${newDate.getFullYear()}-${getDynamicMonth()}-25`,
        end: `${newDate.getFullYear()}-${getDynamicMonth()}-02`,
        extendedProps: { 
          calendar: "Préstamo 7 días",
          cliente: "Patricia Vega",
          codigo: "PREST-008",
          monto: "$1,100.00",
          tipo: "Préstamo 7 días",
          interes: "15%",
          total: "$1,265.00",
          fechaInicio: "25/12/2024",
          fechaVencimiento: "02/01/2025",
          estado: "Pendiente",
          diasRestantes: "8 días"
        },
      },
      {
        id: 9,
        title: "Pago Completado - Fernando Ruiz",
        start: `${newDate.getFullYear()}-${getDynamicMonth()}-28`,
        extendedProps: { 
          calendar: "Pago Completado",
          cliente: "Fernando Ruiz",
          codigo: "PREST-009",
          monto: "$1,800.00",
          tipo: "Préstamo 30 días",
          interes: "20%",
          total: "$2,160.00",
          fechaInicio: "28/11/2024",
          fechaVencimiento: "28/12/2024",
          estado: "Pagado",
          diasRestantes: "Pagado"
        },
      },
      {
        id: 10,
        title: "Préstamo 30 días - Isabel Torres",
        start: `${newDate.getFullYear()}-${getDynamicMonth()}-30`,
        end: `${newDate.getFullYear()}-${getDynamicMonth()}-30`,
        extendedProps: { 
          calendar: "Préstamo 30 días",
          cliente: "Isabel Torres",
          codigo: "PREST-010",
          monto: "$2,200.00",
          tipo: "Préstamo 30 días",
          interes: "20%",
          total: "$2,640.00",
          fechaInicio: "30/12/2024",
          fechaVencimiento: "30/01/2025",
          estado: "Pendiente",
          diasRestantes: "30 días"
        },
      },
    ];

    /*=====================*/
    // Funciones del Modal
    /*=====================*/
    const openModal = () => {
      document.getElementById("eventModal").style.display = "flex";
    };

    const closeModal = () => {
      document.getElementById("eventModal").style.display = "none";
    };

    // Cerrar modal al hacer clic fuera de él
    window.onclick = function (event) {
      const modal = document.getElementById("eventModal");
      if (event.target === modal) {
        closeModal();
      }
    };



    /*=====================*/
    // Función de clic en evento del calendario
    /*=====================*/
    const calendarEventClick = (info) => {
      const eventObj = info.event;
      const extendedProps = eventObj._def.extendedProps;

      // Llenar el modal con la información del préstamo
      document.getElementById("modal-cliente").textContent = extendedProps.cliente;
      document.getElementById("modal-codigo").textContent = extendedProps.codigo;
      document.getElementById("modal-monto").textContent = extendedProps.monto;
      document.getElementById("modal-tipo").textContent = extendedProps.tipo;
      document.getElementById("modal-interes").textContent = extendedProps.interes;
      document.getElementById("modal-total").textContent = extendedProps.total;
      document.getElementById("modal-fecha-inicio").textContent = extendedProps.fechaInicio;
      document.getElementById("modal-fecha-vencimiento").textContent = extendedProps.fechaVencimiento;
      document.getElementById("modal-estado").textContent = extendedProps.estado;
      document.getElementById("modal-dias-restantes").textContent = extendedProps.diasRestantes;

      // Cambiar el color del estado según el tipo
      const estadoElement = document.getElementById("modal-estado");
      estadoElement.className = "inline-flex items-center px-3 py-1 rounded-full text-xs font-medium";
      
      if (extendedProps.estado === "Pagado") {
        estadoElement.className += " bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400";
      } else if (extendedProps.estado === "Vence Hoy") {
        estadoElement.className += " bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400";
      } else {
        estadoElement.className += " bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400";
      }

      openModal();
    };

    /*=====================*/
    // Calendario Activo
    /*=====================*/
    const calendar = new Calendar(calendarEl, {
      plugins: [dayGridPlugin, timeGridPlugin, listPlugin, interactionPlugin],
      selectable: false, // Deshabilitar selección de fechas
      initialView: "dayGridMonth",
      initialDate: `${newDate.getFullYear()}-${getDynamicMonth()}-07`,
      headerToolbar: calendarHeaderToolbar,
      events: calendarEventsList,
      eventClick: calendarEventClick,
      locale: esLocale, // Configurar idioma español
      eventClassNames({ event: calendarEvent }) {
        const getColorValue =
          calendarsEvents[calendarEvent._def.extendedProps.calendar];
        return [`event-fc-color`, `fc-bg-${getColorValue}`];
      },
    });

    /*=====================*/
    // Inicializar Calendario
    /*=====================*/
    calendar.render();

    // Cerrar modal al hacer clic en botón de cerrar o fuera del modal
    document.querySelectorAll(".modal-close-btn").forEach((btn) => {
      btn.addEventListener("click", closeModal);
    });

    window.addEventListener("click", (event) => {
      if (event.target === document.getElementById("eventModal")) {
        closeModal();
      }
    });
  }
});
