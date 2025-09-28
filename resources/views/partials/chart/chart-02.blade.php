<div
  class="rounded-2xl border border-gray-200 bg-gray-100 dark:border-gray-800 dark:bg-white/[0.03]"
>
  <div
    class="shadow-default rounded-2xl bg-white px-5 pb-11 pt-5 dark:bg-gray-900 sm:px-6 sm:pt-6"
  >
    <div class="flex justify-between">
      <div>
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
          Estadísticas Generales
        </h3>
        <p class="mt-1 text-theme-sm text-gray-500 dark:text-gray-400">
          Resumen de transacciones y rendimiento
        </p>
      </div>
    </div>
    <div class="relative max-h-[400px] sm:max-h-[400px]">
      <div id="chartTwo" class="h-full"></div>
      <span
        class="absolute left-1/2 top-[80%] sm:top-[85%] -translate-x-1/2 -translate-y-[80%] sm:-translate-y-[85%] rounded-full px-2 py-1 text-xs font-medium {{ $chartData['growth_percentage'] >= 0 ? 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500' : 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500' }}"
        >{{ $chartData['growth_percentage'] >= 0 ? '+' : '' }}{{ $chartData['growth_percentage'] }}%</span
      >
    </div>
    <p
      class="mx-auto mt-1 w-full max-w-[280px] sm:max-w-[320px] text-center text-xs text-gray-500"
    >
      @if($chartData['max_month'])
        Mejor mes: {{ $chartData['max_month']['month'] }} - S/ {{ number_format($chartData['max_month']['amount'], 0) }} ({{ $chartData['max_month']['count'] }} transacciones.)
      @else
        No hay datos disponibles.
      @endif
    </p>
  </div>

  <div
    class="flex flex-col gap-3 px-4 py-3 sm:flex-row sm:items-center sm:justify-center sm:gap-4 sm:px-6 sm:py-4"
  >
    <div class="flex-1 text-center">
      <p
        class="mb-1 text-xs text-gray-500 dark:text-gray-400"
      >
        Total Transacciones
      </p>
      <p
        class="flex items-center justify-center gap-1 text-xs font-semibold text-gray-800 dark:text-white/90 sm:text-sm"
      >
        {{ number_format($chartData['totals']['transactions']) }}
        <svg
          width="12"
          height="12"
          viewBox="0 0 16 16"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path
            fill-rule="evenodd"
            clip-rule="evenodd"
            d="M8 1a7 7 0 1 0 0 14A7 7 0 0 0 8 1zM3 8a5 5 0 1 1 10 0A5 5 0 0 1 3 8z"
            fill="#3B82F6"
          />
        </svg>
      </p>
    </div>

    <div class="hidden h-7 top-20 w-px bg-gray-200 dark:bg-gray-800 sm:block"></div>

    <div class="flex-1 text-center">
      <p
        class="mb-1 text-xs text-gray-500 dark:text-gray-400"
      >
        Ingresos Totales
      </p>
      <p
        class="flex items-center justify-center gap-1 text-xs font-semibold text-gray-800 dark:text-white/90 sm:text-sm"
      >
        S/ {{ number_format($chartData['totals']['amount'], 0) }}
        <svg
          width="12"
          height="12"
          viewBox="0 0 16 16"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path
            fill-rule="evenodd"
            clip-rule="evenodd"
            d="M8 1a7 7 0 1 0 0 14A7 7 0 0 0 8 1zM3 8a5 5 0 1 1 10 0A5 5 0 0 1 3 8z"
            fill="#10B981"
          />
        </svg>
      </p>
    </div>

    <div class="hidden h-7 w-px bg-gray-200 dark:bg-gray-800 sm:block"></div>

    <div class="flex-1 text-center">
      <p
        class="mb-1 text-xs text-gray-500 dark:text-gray-400"
      >
        Promedio por Transacción
      </p>
      <p
        class="flex items-center justify-center gap-1 text-xs font-semibold text-gray-800 dark:text-white/90 sm:text-sm"
      >
        S/ {{ number_format($chartData['totals']['average'], 2) }}
        <svg
          width="12"
          height="12"
          viewBox="0 0 16 16"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path
            fill-rule="evenodd"
            clip-rule="evenodd"
            d="M8 1a7 7 0 1 0 0 14A7 7 0 0 0 8 1zM3 8a5 5 0 1 1 10 0A5 5 0 0 1 3 8z"
            fill="#F59E0B"
          />
        </svg>
      </p>
    </div>
  </div>
</div>
