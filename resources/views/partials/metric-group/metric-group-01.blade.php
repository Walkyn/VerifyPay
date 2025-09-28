<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6">
  <!-- Transacciones Diarias -->
  <div
    class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6"
  >
    <div class="flex items-center gap-4 mb-2">
      <div
        class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 dark:bg-blue-900/30"
      >
        <svg
          class="text-blue-600 dark:text-blue-400"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path
            fill="currentColor"
            d="M12 23q-2.8 0-5.15-1.288T3 18.3V20H1v-5h5v2H4.55q1.2 1.8 3.15 2.9T12 21q1.875 0 3.513-.713t2.85-1.924q1.212-1.213 1.925-2.85T21 12h2q0 2.275-.863 4.275t-2.362 3.5q-1.5 1.5-3.5 2.363T12 23ZM7.35 4.325l-.85-1.85q1.275-.725 2.588-1.1T12 1q2.8 0 5.15 1.288T21 5.7V4h2v5h-5V7h1.45q-1.2-1.8-3.15-2.9T12 3q-1.325 0-2.463.362t-2.187.963ZM4 12L2.75 9.25L0 8l2.75-1.25L4 4l1.25 2.75L8 8L5.25 9.25L4 12Zm3.8 4l3.4-9h1.6l3.4 9h-1.55l-.8-2.3H10.2L9.4 16H7.8Zm2.85-3.6h2.7l-1.3-3.75h-.1l-1.3 3.75Z"
          />
        </svg>
      </div>

      <span class="text-sm text-gray-500 dark:text-gray-400">Ingresos Diarios</span>
    </div>

    <div class="flex items-end justify-between">
      <div>
        <h4
          class="mt-2 text-title-sm font-bold text-gray-800 dark:text-white/90 whitespace-nowrap overflow-hidden text-ellipsis"
          style="font-size: clamp(0.875rem, 2.5vw, 1.25rem);"
        >
          S/{{ number_format($metrics['daily']['amount'], 2) }}
        </h4>
        <div class="mt-1 flex items-center gap-2">
          <span class="text-xs text-gray-400 dark:text-gray-500">{{ number_format($metrics['daily']['count']) }} transacciones</span>
          <div class="h-1 w-1 bg-gray-300 dark:bg-gray-600 rounded-full"></div>
          <span class="text-xs text-gray-400 dark:text-gray-500">Hoy</span>
        </div>
      </div>

      <span
        class="flex items-center gap-1 rounded-full py-0.5 pl-2 pr-2.5 text-sm font-medium {{ $metrics['daily']['is_positive'] ? 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500' : 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500' }}"
      >
        <svg
          class="fill-current"
          width="12"
          height="12"
          viewBox="0 0 12 12"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
        >
          @if($metrics['daily']['is_positive'])
          <path
            fill-rule="evenodd"
            clip-rule="evenodd"
            d="M5.56462 1.62393C5.70193 1.47072 5.90135 1.37432 6.12329 1.37432C6.1236 1.37432 6.12391 1.37432 6.12422 1.37432C6.31631 1.37415 6.50845 1.44731 6.65505 1.59381L9.65514 4.5918C9.94814 4.88459 9.94831 5.35947 9.65552 5.65246C9.36273 5.94546 8.88785 5.94562 8.59486 5.65283L6.87329 3.93247L6.87329 10.125C6.87329 10.5392 6.53751 10.875 6.12329 10.875C5.70908 10.875 5.37329 10.5392 5.37329 10.125L5.37329 3.93578L3.65516 5.65282C3.36218 5.94562 2.8873 5.94547 2.5945 5.65248C2.3017 5.35949 2.30185 4.88462 2.59484 4.59182L5.56462 1.62393Z"
            fill=""
          />
          @else
          <path
            fill-rule="evenodd"
            clip-rule="evenodd"
            d="M5.31462 10.3761C5.45194 10.5293 5.65136 10.6257 5.87329 10.6257C5.8736 10.6257 5.8739 10.6257 5.87421 10.6257C6.0663 10.6259 6.25845 10.5527 6.40505 10.4062L9.40514 7.4082C9.69814 7.11541 9.69831 6.64054 9.40552 6.34754C9.11273 6.05454 8.63785 6.05438 8.34486 6.34717L6.62329 8.06753L6.62329 1.875C6.62329 1.46079 6.28751 1.125 5.87329 1.125C5.45908 1.125 5.12329 1.46079 5.12329 1.875L5.12329 8.06422L3.40516 6.34719C3.11218 6.05439 2.6373 6.05454 2.3445 6.34752C2.0517 6.64051 2.05185 7.11538 2.34484 7.40818L5.31462 10.3761Z"
            fill=""
          />
          @endif
        </svg>

        {{ abs($metrics['daily']['change']) }}%
      </span>
    </div>
  </div>
  <!-- Transacciones Diarias End -->

  <!-- Transacciones Semanales -->
  <div
    class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6"
  >
    <div class="flex items-center gap-4 mb-2">
      <div
        class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-100 dark:bg-green-900/30"
      >
        <svg
          class="text-green-600 dark:text-green-500"
          width="24"
          height="24"
          viewBox="0 0 24 24"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path
            fill="currentColor"
            d="M13.5 16a1.5 1.5 0 1 1-3 0a1.5 1.5 0 0 1 3 0"
          />
          <path
            fill="currentColor"
            d="m14.347.66l3.18 4.456l2.097-.715L21.538 10h.962v12h-21V10h.51v-.01l.648.006zM9.397 10h10.028l-1.037-3.033l-1.522.487zM7.839 8.417L15.55 5.79l-1.604-2.25zM5.5 12h-2v2a2 2 0 0 0 2-2m10 4a3.5 3.5 0 1 0-7 0a3.5 3.5 0 0 0 7 0m5 4v-2a2 2 0 0 0-2 2zm-2-8a2 2 0 0 0 2 2v-2zm-15 8h2a2 2 0 0 0-2-2z"
          />
        </svg>
      </div>

      <span class="text-sm text-gray-500 dark:text-gray-400">Ingresos Semanales</span>
    </div>

    <div class="flex items-end justify-between">
      <div>
        <h4
          class="mt-2 text-title-sm font-bold text-gray-800 dark:text-white/90 whitespace-nowrap overflow-hidden text-ellipsis"
          style="font-size: clamp(0.875rem, 2.5vw, 1.25rem);"
        >
          S/{{ number_format($metrics['weekly']['amount'], 2) }}
        </h4>
        <div class="mt-1 flex items-center gap-2">
          <span class="text-xs text-gray-400 dark:text-gray-500">{{ number_format($metrics['weekly']['count']) }} transacciones</span>
          <div class="h-1 w-1 bg-gray-300 dark:bg-gray-600 rounded-full"></div>
          <span class="text-xs text-gray-400 dark:text-gray-500">Esta semana</span>
        </div>
      </div>

      <span
        class="flex items-center gap-1 rounded-full py-0.5 pl-2 pr-2.5 text-sm font-medium {{ $metrics['weekly']['is_positive'] ? 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500' : 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500' }}"
      >
        <svg
          class="fill-current"
          width="12"
          height="12"
          viewBox="0 0 12 12"
          fill="none"

          xmlns="http://www.w3.org/2000/svg"
        >
          @if($metrics['weekly']['is_positive'])
          <path
            fill-rule="evenodd"
            clip-rule="evenodd"
            d="M5.56462 1.62393C5.70193 1.47072 5.90135 1.37432 6.12329 1.37432C6.1236 1.37432 6.12391 1.37432 6.12422 1.37432C6.31631 1.37415 6.50845 1.44731 6.65505 1.59381L9.65514 4.5918C9.94814 4.88459 9.94831 5.35947 9.65552 5.65246C9.36273 5.94546 8.88785 5.94562 8.59486 5.65283L6.87329 3.93247L6.87329 10.125C6.87329 10.5392 6.53751 10.875 6.12329 10.875C5.70908 10.875 5.37329 10.5392 5.37329 10.125L5.37329 3.93578L3.65516 5.65282C3.36218 5.94562 2.8873 5.94547 2.5945 5.65248C2.3017 5.35949 2.30185 4.88462 2.59484 4.59182L5.56462 1.62393Z"
            fill=""
          />
          @else
          <path
            fill-rule="evenodd"
            clip-rule="evenodd"
            d="M5.31462 10.3761C5.45194 10.5293 5.65136 10.6257 5.87329 10.6257C5.8736 10.6257 5.8739 10.6257 5.87421 10.6257C6.0663 10.6259 6.25845 10.5527 6.40505 10.4062L9.40514 7.4082C9.69814 7.11541 9.69831 6.64054 9.40552 6.34754C9.11273 6.05454 8.63785 6.05438 8.34486 6.34717L6.62329 8.06753L6.62329 1.875C6.62329 1.46079 6.28751 1.125 5.87329 1.125C5.45908 1.125 5.12329 1.46079 5.12329 1.875L5.12329 8.06422L3.40516 6.34719C3.11218 6.05439 2.6373 6.05454 2.3445 6.34752C2.0517 6.64051 2.05185 7.11538 2.34484 7.40818L5.31462 10.3761Z"
            fill=""
          />
          @endif
        </svg>

        {{ abs($metrics['weekly']['change']) }}%
      </span>
    </div>
  </div>
  <!-- Transacciones Semanales End -->
</div>
