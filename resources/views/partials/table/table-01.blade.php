<!-- Tabla de Transacciones con Diseño Fintech Moderno -->
<div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-white/[0.03]"
    x-data="transaccionesTable()">

    <!-- Header de la Tabla -->
    <div class="px-6 py-4" style="background: linear-gradient(to right, #003249, #004a6b)">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <!-- Texto lado izquierdo -->
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-white/20">
                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                        </path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white">Transacciones Recientes</h3>
                    <p class="text-white/70 text-sm">Transacciones en tiempo real</p>
                </div>
            </div>

            <!-- Buscador y Botones alineados -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 w-full sm:w-auto sm:justify-end">

                <!-- Buscador -->
                <div class="relative w-full sm:w-64">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                        <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M9.5 16q-2.725 0-4.612-1.888T3 9.5t1.888-4.612T9.5 3t4.613 1.888T16 9.5q0 1.1-.35 2.075T14.7 13.3l5.6 5.6q.275.275.275.7t-.275.7t-.7.275t-.7-.275l-5.6-5.6q-.75.6-1.725.95T9.5 16m0-2q1.875 0 3.188-1.312T14 9.5t-1.312-3.187T9.5 5T6.313 6.313T5 9.5t1.313 3.188T9.5 14" />
                        </svg>
                    </div>
                    <input type="text" x-model="searchTerm" @input="filterTransactions()" placeholder="Buscar..."
                        class="block w-full pl-10 pr-10 py-2.5 border-0 bg-white/10 text-white placeholder-white/60 rounded-lg focus:ring-2 focus:ring-white/20 focus:bg-white/20 transition-all duration-200 text-sm backdrop-blur-sm">
                    <div x-show="searchTerm" class="absolute inset-y-0 right-0 pr-3 flex items-center z-10">
                        <button @click="searchTerm = ''; filterTransactions();"
                            class="text-white/60 hover:text-white transition-colors">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Botón Opciones -->
                <div class="relative w-full sm:w-auto" x-data="{ open: false }">
                    <button @click="open = !open"
                        class="flex items-center justify-center gap-2 px-3 py-2 bg-white/10 text-white rounded-lg hover:bg-white/20 transition-all duration-200 text-sm backdrop-blur-sm w-full sm:w-auto">
                        <span>Opciones</span>
                        <svg class="w-4 h-4 transform transition-transform" :class="open ? 'rotate-180' : ''"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>

                    <!-- Dropdown Opciones -->
                    <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform scale-100"
                        x-transition:leave-end="opacity-0 transform scale-95"
                        class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-50">
                        <div class="py-2">
                            <button @click="filterByPeriod('today'); open = false"
                                class="w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                Hoy
                            </button>
                            <button @click="filterByPeriod('week'); open = false"
                                class="w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                Esta Semana
                            </button>
                            <button @click="filterByPeriod('month'); open = false"
                                class="w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                Este Mes
                            </button>
                            <button @click="filterByPeriod('year'); open = false"
                                class="w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                Este Año
                            </button>
                            <div class="border-t border-gray-200 dark:border-gray-600 my-2"></div>
                            <button @click="clearFilters(); open = false"
                                class="w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                Todos
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Botón Filtros -->
                <div class="relative w-full sm:w-auto" x-data="{ open: false }">
                    <button @click="open = !open"
                        class="flex items-center justify-center gap-2 px-3 py-2 bg-white/10 text-white rounded-lg hover:bg-white/20 transition-all duration-200 text-sm backdrop-blur-sm w-full sm:w-auto">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                            </path>
                        </svg>
                        <span>Filtros</span>
                        <svg class="w-4 h-4 transform transition-transform" :class="open ? 'rotate-180' : ''"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>

                    <!-- Dropdown Filtros -->
                    <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform scale-100"
                        x-transition:leave-end="opacity-0 transform scale-95"
                        class="absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-50">
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-sm font-medium text-gray-900 dark:text-white">Filtros Avanzados</h3>
                                <button @click="clearAllFilters(); open = false"
                                    class="text-xs text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300">
                                    Limpiar todo
                                </button>
                            </div>

                            <!-- Filtro por Fecha -->
                            <div class="mb-4">
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Rango de Fechas
                                </label>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="date" x-model="dateFrom" @change="applyDateFilter()"
                                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    <input type="date" x-model="dateTo" @change="applyDateFilter()"
                                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                </div>
                            </div>

                            <!-- Filtro por Monto -->
                            <div class="mb-4">
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Rango de Monto
                                </label>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="number" x-model="amountFrom" @input="applyAmountFilter()"
                                        placeholder="Mínimo"
                                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    <input type="number" x-model="amountTo" @input="applyAmountFilter()"
                                        placeholder="Máximo"
                                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>


    <!-- Tabla -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Transacción
                    </th>
                    <th
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Monto
                    </th>
                    <th
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Código
                    </th>
                    <th
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Fecha
                    </th>
                    <th
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Hora
                    </th>
                    <th
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        <div class="flex items-center gap-2">
                            <img src="{{ asset('images/icons/google-icon.svg') }}" 
                                 width="24" height="24" 
                                 alt="Google Icon" 
                                 class="opacity-70" />
                            <span>Emisor Google</span>
                        </div>
                    </th>
                </tr>
            </thead>
            <tbody id="transacciones-tbody"
                class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                <!-- Estado de carga -->
                <tr x-show="!isInitialized" x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0 transform scale-95"
                    x-transition:enter-end="opacity-100 transform scale-100">
                    <td colspan="6" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600"></div>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Cargando transacciones...</p>
                        </div>
                    </td>
                </tr>

                <!-- Transacciones paginadas -->
                <template x-for="transaccion in (paginatedTransactions || [])" :key="transaccion.id">
                    <tr :class="isNewTransaction(transaccion.id) ?
                        'bg-gradient-to-r from-green-50 to-blue-50 dark:from-green-900/20 dark:to-blue-900/20 hover:from-green-100 hover:to-blue-100 dark:hover:from-green-800/30 dark:hover:to-blue-800/30 border-l-4 border-green-400 shadow-md animate-pulse-slow' :
                        'hover:bg-gray-50 dark:hover:bg-gray-700'"
                        class="transition-all duration-500 ease-in-out"
                        x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0 transform translate-y-4 scale-95"
                        x-transition:enter-end="opacity-100 transform translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 transform translate-y-0"
                        x-transition:leave-end="opacity-0 transform -translate-y-2"
                        @mouseenter="if(isNewTransaction(transaccion.id)) highlightNewTransaction(transaccion.id)"
                        @mouseleave="if(isNewTransaction(transaccion.id)) removeHighlight(transaccion.id)"
                        @click="if(isNewTransaction(transaccion.id)) markTransactionAsViewed(transaccion.id)">

                        <!-- Información de la Transacción -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12">
                                    <div class="h-12 w-12 overflow-hidden rounded-lg">
                                        <img src="{{ asset('images/icons/yape.svg') }}" alt="Yape"
                                            class="h-full w-full object-cover" />
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white"
                                        x-text="transaccion.descripcion">
                                    </div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400"
                                        x-text="transaccion.nombre_transferidor">
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Monto -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-gray-900 dark:text-white">
                                <span class="text-success-600 dark:text-success-500">S/ </span>
                                <span x-text="parseFloat(transaccion.monto).toFixed(2)"></span>
                            </div>
                        </td>

                        <!-- Código de Seguridad -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-brand-100 text-brand-800 dark:bg-brand-900 dark:text-brand-200"
                                x-text="transaccion.codigo_seguridad">
                            </span>
                        </td>

                        <!-- Fecha -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 dark:text-white"
                                x-text="formatDate(transaccion.fecha_transaccion)">
                            </div>
                        </td>

                        <!-- Hora -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-500 dark:text-gray-400"
                                x-text="formatTime(transaccion.hora_transaccion)">
                            </div>
                        </td>

                        <!-- Emisor -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8">
                                    <div class="h-8 w-8 overflow-hidden rounded-full border-2 border-gray-300 dark:border-gray-600">
                                        <template x-if="transaccion.emisor_avatar">
                                            <img :src="transaccion.emisor_avatar" :alt="transaccion.emisor_nombre"
                                                class="h-full w-full object-cover" />
                                        </template>
                                        <template x-if="!transaccion.emisor_avatar">
                                            <div class="h-full w-full bg-gradient-to-br from-slate-600 to-slate-800 flex items-center justify-center shadow-lg">
                                                <span class="text-white font-semibold text-xs" x-text="getInitials(transaccion.emisor_nombre, transaccion.emisor_apellido)"></span>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white whitespace-nowrap"
                                        x-text="transaccion.emisor_nombre + ' ' + transaccion.emisor_apellido">
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap"
                                        x-text="transaccion.emisor_email">
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                </template>

                <!-- Mensaje cuando no hay resultados -->
                <tr x-show="showNoResults" x-transition:enter="transition ease-out duration-500 delay-200"
                    x-transition:enter-start="opacity-0 transform scale-95"
                    x-transition:enter-end="opacity-100 transform scale-100"
                    x-transition:leave="transition ease-in duration-300"
                    x-transition:leave-start="opacity-100 transform scale-100"
                    x-transition:leave-end="opacity-0 transform scale-95">
                    <td colspan="6" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center animate-fade-in">
                            <div class="relative">
                                <svg class="w-16 h-16 text-gray-300 dark:text-gray-600" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="mt-4 text-lg font-semibold text-gray-900 dark:text-white">
                                <span x-show="isSearching">No se encontraron transacciones</span>
                                <span x-show="!isSearching">No hay transacciones registradas</span>
                            </h3>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 max-w-sm">
                                <span x-show="isSearching">
                                    No hay transacciones que coincidan con "<span x-text="searchTerm"
                                        class="font-medium text-brand-600 dark:text-brand-400"></span>"
                                </span>
                                <span x-show="!isSearching">
                                    Las transacciones aparecerán aquí cuando los usuarios envíen datos desde la app
                                </span>
                            </p>
                            <div class="mt-4" x-show="isSearching">
                                <button @click="searchTerm = ''; filterTransactions();"
                                    class="inline-flex items-center gap-2 px-3 py-2 text-sm text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300 hover:bg-brand-50 dark:hover:bg-brand-900/20 rounded-lg transition-all duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    Limpiar búsqueda
                                </button>
                            </div>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Footer con Paginación -->
    <div class="bg-gray-50 px-3 py-4 dark:bg-gray-900/50 sm:px-6">
        <div x-show="totalTransactions > 0"
            class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <!-- Información de registros -->
            <div
                class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-3 text-sm text-gray-600 dark:text-gray-400">
                <div class="flex flex-wrap items-center gap-1 text-xs sm:text-sm">
                    <span>Mostrando</span>
                    <span class="font-semibold text-brand-600 dark:text-brand-400" x-text="startRecord"></span>
                    <span>al</span>
                    <span class="font-semibold text-brand-600 dark:text-brand-400" x-text="endRecord"></span>
                    <span>de</span>
                    <span class="font-bold text-gray-900 dark:text-white" x-text="totalTransactions"></span>
                    <span>registros</span>
                    <span x-show="searchTerm" class="text-xs text-gray-500 ml-1 sm:ml-2">
                        (filtrado por: "<span x-text="searchTerm"
                            class="font-medium text-brand-600 dark:text-brand-400"></span>")
                    </span>
                </div>
            </div>

            <!-- Navegación del paginador -->
            <nav class="flex items-center justify-center gap-1 sm:justify-end" aria-label="Navegación de páginas">
                <!-- Botón Anterior -->
                <button x-show="currentPage > 1" @click="goToPage(currentPage - 1)"
                    class="inline-flex items-center justify-center w-8 h-8 sm:w-10 sm:h-10 rounded-lg border border-gray-300 bg-white text-gray-700 shadow-sm hover:bg-brand-50 hover:border-brand-300 hover:text-brand-700 transition-all duration-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-brand-900/20 dark:hover:border-brand-700 dark:hover:text-brand-400">
                    <svg class="h-3 w-3 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                </button>
                <span x-show="currentPage <= 1"
                    class="inline-flex items-center justify-center w-8 h-8 sm:w-10 sm:h-10 rounded-lg border border-gray-200 bg-gray-100 text-gray-400 cursor-not-allowed dark:border-gray-700 dark:bg-gray-800">
                    <svg class="h-3 w-3 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                </span>

                <!-- Números de página -->
                <template x-for="page in visiblePages" :key="page">
                    <button @click="goToPage(page)"
                        :class="page === currentPage ?
                            'inline-flex items-center justify-center w-8 h-8 sm:w-10 sm:h-10 text-xs sm:text-sm font-bold text-white bg-gradient-to-r from-brand-600 to-brand-700 border border-brand-600 rounded-lg shadow-lg ring-2 ring-brand-500/20' :
                            'inline-flex items-center justify-center w-8 h-8 sm:w-10 sm:h-10 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-brand-50 hover:border-brand-300 hover:text-brand-700 hover:shadow-md transition-all duration-200 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-brand-900/20 dark:hover:border-brand-700 dark:hover:text-brand-400'"
                        x-text="page">
                    </button>
                </template>

                <!-- Botón Siguiente -->
                <button x-show="currentPage < totalPages" @click="goToPage(currentPage + 1)"
                    class="inline-flex items-center justify-center w-8 h-8 sm:w-10 sm:h-10 rounded-lg border border-gray-300 bg-white text-gray-700 shadow-sm hover:bg-brand-50 hover:border-brand-300 hover:text-brand-700 transition-all duration-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-brand-900/20 dark:hover:border-brand-700 dark:hover:text-brand-400">
                    <svg class="h-3 w-3 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                        </path>
                    </svg>
                </button>
                <span x-show="currentPage >= totalPages"
                    class="inline-flex items-center justify-center w-8 h-8 sm:w-10 sm:h-10 rounded-lg border border-gray-200 bg-gray-100 text-gray-400 cursor-not-allowed dark:border-gray-700 dark:bg-gray-800">
                    <svg class="h-3 w-3 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                        </path>
                    </svg>
                </span>
            </nav>
        </div>

        <!-- Footer informativo -->
        <div x-show="totalTransactions > 0" class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
            <div
                class="flex flex-col gap-3 text-xs text-gray-500 dark:text-gray-400 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-4">
                    <div class="flex items-center gap-1">
                        <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                        <span>Actualizaciones en tiempo real</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <svg class="w-3 h-3 text-brand-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span>Información segura</span>
                    </div>
                </div>
                <div class="text-left sm:text-right">
                    <span>Sistema VerifyPay • <span x-text="currentDateTime"></span></span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes pulse-slow {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.8;
        }
    }

    .animate-pulse-slow {
        animation: pulse-slow 2s ease-in-out infinite;
    }

    @keyframes shimmer {
        0% {
            background-position: -200px 0;
        }

        100% {
            background-position: calc(200px + 100%) 0;
        }
    }

    .animate-shimmer {
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        background-size: 200px 100%;
        animation: shimmer 1.5s infinite;
    }

    .new-transaction-glow {
        box-shadow: 0 0 20px rgba(34, 197, 94, 0.3);
    }
</style>

<script>
    function transaccionesTable() {
        return {
            // Datos
            allTransactions: @json($transacciones ?? []),
            filteredTransactions: [],
            paginatedTransactions: [],

            // Búsqueda
            searchTerm: '',

            // Filtros
            activeFilter: 'all',
            dateFrom: '',
            dateTo: '',
            amountFrom: '',
            amountTo: '',

            // Paginación
            currentPage: 1,
            itemsPerPage: 10,
            totalPages: 0,
            totalTransactions: 0,

            // Estados
            isSearching: false,
            showNoResults: false,
            currentDateTime: '',

            // Actualizaciones en tiempo real
            newTransactionIds: new Set(),
            highlightedTransactions: new Set(),
            viewedTransactionIds: new Set(),

            // Inicialización de datos
            isInitialized: false,
            userGoogleAccountId: null,

            async init() {
                // Obtener el ID de la cuenta de Google del usuario autenticado
                await this.getUserGoogleAccountId();
                
                // Cargar transacciones vistas desde el servidor
                await this.loadViewedTransactions();
                
                // Inicializar datos primero
                this.initializeData();

                this.updateDateTime();
                this.filterTransactions();
                this.syncWithGlobalUpdater();
                this.setupEventListeners();

                // Actualizar fecha/hora cada minuto
                setInterval(() => {
                    this.updateDateTime();
                }, 60000);
            },

            async getUserGoogleAccountId() {
                try {
                    
                    const response = await fetch('/api/user-google-account-id', {
                        method: 'GET',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content'),
                            'Content-Type': 'application/json'
                        }
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();

                    if (data.success && data.google_account_id) {
                        this.userGoogleAccountId = data.google_account_id;
                        return true;
                    } else {
                        return false;
                    }
                } catch (error) {
                    console.error('❌ [TABLA] Error al obtener cuenta Google:', error);
                    return false;
                }
            },

            async loadViewedTransactions() {
                try {
                    const response = await fetch('/api/notificaciones', {
                        method: 'GET',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content'),
                            'Content-Type': 'application/json'
                        }
                    });
                    
                    const data = await response.json();
                    if (data.success) {
                        // Obtener IDs de transacciones del header vistas
                        const viewedIds = data.data
                            .filter(notification => notification.vista)
                            .map(notification => notification.id);
                        
                        this.viewedTransactionIds = new Set(viewedIds);
                    }
                } catch (error) {
                }
            },

            initializeData() {
                // Asegurar que los arrays estén inicializados
                if (!this.allTransactions) {
                    this.allTransactions = [];
                }
                if (!this.filteredTransactions) {
                    this.filteredTransactions = [];
                }
                if (!this.paginatedTransactions) {
                    this.paginatedTransactions = [];
                }

                // Asegurar que todas las transacciones tengan IDs únicos
                this.allTransactions = this.allTransactions.map((transaction, index) => ({
                    ...transaction,
                    id: transaction.id || `temp-${Date.now()}-${index}`
                }));

                this.isInitialized = true;
            },

            setupEventListeners() {
                // Escuchar eventos de nuevas transacciones desde el sistema global
                document.addEventListener('newTransactions', (event) => {
                    const newTransactions = event.detail.transactions;
                    if (newTransactions && newTransactions.length > 0) {
                        newTransactions.forEach(transaction => {
                            this.addNewTransactionWithEffects(transaction);
                        });
                    }
                });
            },

            filterTransactions() {
                this.isSearching = this.searchTerm.length > 0;
                let filtered = [...this.allTransactions];

                // Aplicar filtro de búsqueda
                if (this.searchTerm !== '') {
                    const term = this.searchTerm.toLowerCase();
                    filtered = filtered.filter(transaction => {
                        return (
                            transaction.descripcion.toLowerCase().includes(term) ||
                            transaction.nombre_transferidor.toLowerCase().includes(term) ||
                            transaction.codigo_seguridad.toLowerCase().includes(term)
                        );
                    });
                }

                // Aplicar filtro de período
                if (this.activeFilter !== 'all') {
                    filtered = this.applyPeriodFilter(filtered);
                }

                // Aplicar filtro de fecha personalizada
                if (this.dateFrom || this.dateTo) {
                    filtered = this.applyCustomDateFilter(filtered);
                }

                // Aplicar filtro de monto
                if (this.amountFrom || this.amountTo) {
                    filtered = this.applyCustomAmountFilter(filtered);
                }

                this.filteredTransactions = filtered;
                this.totalTransactions = this.filteredTransactions.length;
                this.showNoResults = this.totalTransactions === 0;
                this.calculatePagination();
                this.currentPage = 1;
                this.updatePaginatedTransactions();
            },

            // Filtros por período
            filterByPeriod(period) {
                this.activeFilter = period;
                this.clearCustomFilters();
                this.filterTransactions();
            },

            applyPeriodFilter(transactions) {
                const now = new Date();
                const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());

                return transactions.filter(transaction => {
                    const transactionDate = new Date(transaction.fecha_transaccion);

                    switch (this.activeFilter) {
                        case 'today':
                            return transactionDate >= today;
                        case 'week':
                            const weekAgo = new Date(today);
                            weekAgo.setDate(weekAgo.getDate() - 7);
                            return transactionDate >= weekAgo;
                        case 'month':
                            const monthAgo = new Date(today);
                            monthAgo.setMonth(monthAgo.getMonth() - 1);
                            return transactionDate >= monthAgo;
                        case 'year':
                            const yearAgo = new Date(today);
                            yearAgo.setFullYear(yearAgo.getFullYear() - 1);
                            return transactionDate >= yearAgo;
                        default:
                            return true;
                    }
                });
            },

            // Filtros personalizados
            applyDateFilter() {
                this.activeFilter = 'custom';
                this.filterTransactions();
            },

            applyCustomDateFilter(transactions) {
                return transactions.filter(transaction => {
                    const transactionDate = new Date(transaction.fecha_transaccion);
                    let matchesFrom = true;
                    let matchesTo = true;

                    if (this.dateFrom) {
                        const fromDate = new Date(this.dateFrom);
                        matchesFrom = transactionDate >= fromDate;
                    }

                    if (this.dateTo) {
                        const toDate = new Date(this.dateTo);
                        toDate.setHours(23, 59, 59, 999); // Final del día
                        matchesTo = transactionDate <= toDate;
                    }

                    return matchesFrom && matchesTo;
                });
            },

            applyAmountFilter() {
                this.filterTransactions();
            },

            applyCustomAmountFilter(transactions) {
                return transactions.filter(transaction => {
                    const amount = parseFloat(transaction.monto);
                    let matchesFrom = true;
                    let matchesTo = true;

                    if (this.amountFrom !== '') {
                        matchesFrom = amount >= parseFloat(this.amountFrom);
                    }

                    if (this.amountTo !== '') {
                        matchesTo = amount <= parseFloat(this.amountTo);
                    }

                    return matchesFrom && matchesTo;
                });
            },

            // Limpiar filtros
            clearFilters() {
                this.activeFilter = 'all';
                this.clearCustomFilters();
                this.filterTransactions();
            },

            clearCustomFilters() {
                this.dateFrom = '';
                this.dateTo = '';
                this.amountFrom = '';
                this.amountTo = '';
            },

            clearAllFilters() {
                this.searchTerm = '';
                this.clearFilters();
            },

            calculatePagination() {
                this.totalPages = Math.ceil(this.totalTransactions / this.itemsPerPage);
            },

            updatePaginatedTransactions() {
                const start = (this.currentPage - 1) * this.itemsPerPage;
                const end = start + this.itemsPerPage;
                this.paginatedTransactions = this.filteredTransactions.slice(start, end);
            },

            goToPage(page) {
                if (page >= 1 && page <= this.totalPages) {
                    this.currentPage = page;
                    this.updatePaginatedTransactions();
                }
            },

            get visiblePages() {
                const pages = [];
                const maxVisible = 5;
                let start = Math.max(1, this.currentPage - Math.floor(maxVisible / 2));
                let end = Math.min(this.totalPages, start + maxVisible - 1);

                if (end - start + 1 < maxVisible) {
                    start = Math.max(1, end - maxVisible + 1);
                }

                for (let i = start; i <= end; i++) {
                    pages.push(i);
                }

                return pages;
            },

            get startRecord() {
                if (this.totalTransactions === 0) return 0;
                return (this.currentPage - 1) * this.itemsPerPage + 1;
            },

            get endRecord() {
                const end = this.currentPage * this.itemsPerPage;
                return Math.min(end, this.totalTransactions);
            },

            formatDate(dateString) {
                const date = new Date(dateString);
                return date.toLocaleDateString('es-PE', {
                    timeZone: 'America/Lima',
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric'
                });
            },

            formatTime(timeString) {
                // Si ya es solo hora (formato HH:MM:SS), devolverla tal como está
                if (timeString && timeString.match(/^\d{2}:\d{2}:\d{2}$/)) {
                    return timeString;
                }

                // Si es una fecha completa o timestamp, extraer solo la hora
                try {
                    const date = new Date(timeString);
                    if (!isNaN(date.getTime())) {
                        // Usar zona horaria de Perú (America/Lima)
                        return date.toLocaleTimeString('es-PE', {
                            timeZone: 'America/Lima',
                            hour: '2-digit',
                            minute: '2-digit',
                            second: '2-digit',
                            hour12: true
                        });
                    }
                } catch (error) {
                    // Si hay error, intentar parsear como hora simple
                }

                // Fallback: si es string de hora simple
                if (timeString && typeof timeString === 'string') {
                    const timeParts = timeString.match(/(\d{1,2}):(\d{2}):(\d{2})/);
                    if (timeParts) {
                        return `${timeParts[1].padStart(2, '0')}:${timeParts[2]}:${timeParts[3]}`;
                    }
                }

                return timeString || '--:--:--';
            },

            updateDateTime() {
                this.currentDateTime = new Date().toLocaleString('es-PE', {
                    timeZone: 'America/Lima',
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            },

            getInitials(nombre, apellido) {
                if (!nombre) return 'U';
                const firstInitial = nombre ? nombre.charAt(0).toUpperCase() : '';
                const lastInitial = apellido ? apellido.charAt(0).toUpperCase() : '';
                return firstInitial + lastInitial;
            },

            // Sincronizar con el sistema global de actualizaciones
            syncWithGlobalUpdater() {
                if (window.syncTransaccionesTable) {
                    window.syncTransaccionesTable(this);
                }
            },

            // Método para actualizar transacciones desde el sistema global
            updateTransactions(newTransactions) {
                // NO sobrescribir los datos iniciales, solo agregar transacciones nuevas del día actual
                if (newTransactions && newTransactions.length > 0) {
                    // Filtrar solo transacciones del día actual
                    const today = new Date().toISOString().split('T')[0];
                    const todayTransactions = newTransactions.filter(transaction => {
                        const transactionDate = new Date(transaction.fecha_transaccion).toISOString().split('T')[0];
                        return transactionDate === today;
                    });
                    
                    // Agregar solo transacciones nuevas que no existan ya
                    todayTransactions.forEach(newTransaction => {
                        const exists = this.allTransactions.some(t => t.id === newTransaction.id);
                        if (!exists) {
                            this.allTransactions.unshift(newTransaction);
                        }
                    });
                }
                this.filterTransactions();
            },

            // Métodos para manejar nuevas transacciones
            isNewTransaction(transactionId) {
                // Una transacción es nueva si:
                // 1. Está en el conjunto de nuevas transacciones (recientemente agregada)
                // 2. Y NO está en el conjunto de transacciones vistas (no ha sido vista por el usuario)
                return this.newTransactionIds.has(transactionId) && !this.viewedTransactionIds.has(transactionId);
            },

            markAsNewTransaction(transactionId) {
                this.newTransactionIds.add(transactionId);
                // Remover el marcado después de 10 segundos
                setTimeout(() => {
                    this.newTransactionIds.delete(transactionId);
                }, 10000);
            },

            highlightNewTransaction(transactionId) {
                this.highlightedTransactions.add(transactionId);
            },

            removeHighlight(transactionId) {
                this.highlightedTransactions.delete(transactionId);
            },

            // Marcar transacción del header como vista
            async markTransactionAsViewed(transactionId) {
                try {
                    const response = await fetch('/api/notificaciones/marcar-vistas', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content'),
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            transaction_ids: [transactionId]
                        })
                    });
                    
                    const data = await response.json();
                    if (data.success) {
                        // Actualizar el estado local
                        this.viewedTransactionIds.add(transactionId);
                    }
                } catch (error) {
                }
            },

            // Agregar nueva transacción con efectos
            addNewTransactionWithEffects(transaction) {
                // Verificar que la transacción pertenezca al usuario autenticado
                // Esto es una verificación adicional de seguridad
                if (transaction.google_account_id && this.userGoogleAccountId && 
                    transaction.google_account_id != this.userGoogleAccountId) {
                    return;
                }

                // Verificar que la transacción sea del día actual
                const today = new Date().toISOString().split('T')[0];
                const transactionDate = new Date(transaction.fecha_transaccion).toISOString().split('T')[0];
                if (transactionDate !== today) {
                    return;
                }

                // Asegurar que la transacción tenga un ID único
                if (!transaction.id) {
                    transaction.id = `new-${Date.now()}-${Math.random().toString(36).substr(2, 9)}`;
                }

                // Verificar que no exista ya
                const exists = this.allTransactions.some(t => t.id === transaction.id);
                if (exists) {
                    return;
                }

                // Agregar al inicio de la lista
                this.allTransactions.unshift(transaction);

                // Marcar como nueva
                this.markAsNewTransaction(transaction.id);

                // Actualizar filtros y paginación
                this.filterTransactions();

                // La notificación ya se muestra desde el sistema global
                // No necesitamos mostrar otra notificación aquí
            },

        }
    }
</script>
