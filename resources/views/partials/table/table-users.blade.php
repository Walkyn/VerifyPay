<!-- Tabla de Usuarios con Diseño Fintech Moderno -->
<div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-white/[0.03]"
    x-data="systemUsersTable()">

    <!-- Header de la Tabla -->
    <div class="px-6 py-4" style="background: linear-gradient(to right, #003249, #004a6b)">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <!-- Texto lado izquierdo -->
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-white/20">
                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z">
                        </path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white">Usuarios</h3>
                    <p class="text-white/70 text-sm">Gestión de usuarios del sistema</p>
                </div>
            </div>

            <!-- Buscador y Botones alineados -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 w-full sm:w-auto sm:justify-end">

                <!-- Buscador -->
                <div class="relative w-full sm:w-64">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                        <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9.5 16q-2.725 0-4.612-1.888T3 9.5t1.888-4.612T9.5 3t4.613 1.888T16 9.5q0 1.1-.35 2.075T14.7 13.3l5.6 5.6q.275.275.275.7t-.275.7t-.7.275t-.7-.275l-5.6-5.6q-.75.6-1.725.95T9.5 16m0-2q1.875 0 3.188-1.312T14 9.5t-1.312-3.187T9.5 5T6.313 6.313T5 9.5t1.313 3.188T9.5 14"/>
                        </svg>
                    </div>
                    <input type="text" x-model="searchTerm" @input="filterSystemUsers()" placeholder="Buscar..."
                        class="block w-full pl-10 pr-10 py-2.5 border-0 bg-white/10 text-white placeholder-white/60 rounded-lg focus:ring-2 focus:ring-white/20 focus:bg-white/20 transition-all duration-200 text-sm backdrop-blur-sm">
                    <div x-show="searchTerm" class="absolute inset-y-0 right-0 pr-3 flex items-center z-10">
                        <button @click="searchTerm = ''; filterSystemUsers();"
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <!-- Dropdown Opciones -->
                    <div x-show="open" @click.away="open = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform scale-100"
                        x-transition:leave-end="opacity-0 transform scale-95"
                        class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-50">
                        <div class="py-2">
                            <button @click="filterByStatus('activo'); open = false"
                                class="w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                Activos
                            </button>
                            <button @click="filterByStatus('inactivo'); open = false"
                                class="w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                Inactivos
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
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        <span>Filtros</span>
                        <svg class="w-4 h-4 transform transition-transform" :class="open ? 'rotate-180' : ''"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <!-- Dropdown Filtros -->
                    <div x-show="open" @click.away="open = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform scale-100"
                        x-transition:leave-end="opacity-0 transform scale-95"
                        class="absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-50">
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-sm font-medium text-gray-900 dark:text-white">Filtros Avanzados</h3>
                                <button @click="clearAllFiltersUsers(); open = false"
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

                            <!-- Filtro por Rol -->
                            <div class="mb-4">
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Filtrar por Rol
                                </label>
                                <select x-model="roleFilter" @change="filterSystemUsers()"
                                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    <option value="">Todos los roles</option>
                                    <option value="super-usuario">Super Usuario</option>
                                    <option value="administrador">Administrador</option>
                                    <option value="empleado">Empleado</option>
                                </select>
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
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                        Usuario
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                        Email
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                        Rol
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                        Estado
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                        Creado por
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                        Acciones
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                <template x-for="user in paginatedUsers" :key="user.id">
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                        <!-- Usuario -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 overflow-hidden rounded-full bg-gradient-to-br from-slate-600 to-slate-800 border-2 border-slate-500 flex items-center justify-center shadow-lg">
                                        <span class="text-white font-semibold text-sm" x-text="(user.nombre || '').charAt(0).toUpperCase() + (user.apellido || '').charAt(0).toUpperCase()"></span>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white" x-text="user.nombre + ' ' + user.apellido"></div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400" x-text="user.dni"></div>
                                </div>
                            </div>
                        </td>

                        <!-- Email -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 dark:text-white" x-text="user.email"></div>
                        </td>

                        <!-- Rol -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                :class="user.role && user.role.nombre === 'super-usuario' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200' :
                                        user.role && user.role.nombre === 'administrador' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' :
                                        'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'"
                                x-text="user.role ? user.role.nombre.charAt(0).toUpperCase() + user.role.nombre.slice(1) : 'Sin rol'">
                            </span>
                        </td>

                        <!-- Estado -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span x-show="user.activo"
                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                Activo
                            </span>
                            <span x-show="!user.activo"
                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                Inactivo
                            </span>
                        </td>

                        <!-- Creado por -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div x-show="user.google_account && user.google_account.email" class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <!-- Avatar de Google si está disponible -->
                                    <div x-show="user.google_account && user.google_account.avatar_url" class="h-10 w-10 overflow-hidden rounded-full">
                                        <img :src="user.google_account ? user.google_account.avatar_url : ''" 
                                            :alt="(user.google_account && user.google_account.nombre ? user.google_account.nombre : '') + ' ' + (user.google_account && user.google_account.apellido ? user.google_account.apellido : '')"
                                            class="h-full w-full object-cover" />
                                    </div>
                                    <!-- Avatar por defecto si no hay URL -->
                                    <div x-show="!user.google_account || !user.google_account.avatar_url" class="h-10 w-10 overflow-hidden rounded-full bg-gradient-to-br from-slate-600 to-slate-800 border-2 border-slate-500 flex items-center justify-center shadow-lg">
                                        <span class="text-white font-semibold text-sm" x-text="(user.google_account && user.google_account.nombre ? user.google_account.nombre.charAt(0).toUpperCase() : '') + (user.google_account && user.google_account.apellido ? user.google_account.apellido.charAt(0).toUpperCase() : '')"></span>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white" x-text="(user.google_account && user.google_account.nombre ? user.google_account.nombre : '') + ' ' + (user.google_account && user.google_account.apellido ? user.google_account.apellido : '')"></div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400" x-text="user.google_account ? user.google_account.email : ''"></div>
                                </div>
                            </div>
                            <div x-show="!user.google_account || !user.google_account.email" class="text-sm text-gray-400">
                                Sin cuenta Google
                            </div>
                        </td>

                        <!-- Acciones -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center gap-2">
                                <button @click="viewUser(user)"
                                    class="text-brand-600 hover:text-brand-900 dark:text-brand-400 dark:hover:text-brand-300 transition-colors"
                                    title="Ver información">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                </button>
                                <button @click="deleteUser(user)"
                                    class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 transition-colors"
                                    title="Eliminar usuario">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>

    <!-- No Results -->
    <div x-show="showNoResults" class="text-center py-12">
        <div class="flex flex-col items-center justify-center space-y-4">
            <div class="w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z">
                    </path>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">No se encontraron usuarios</h3>
                <p class="text-gray-500 dark:text-gray-400">Intenta ajustar los filtros de búsqueda</p>
            </div>
        </div>
    </div>

    <!-- Footer con Paginación -->
    <div class="bg-gray-50 px-3 py-4 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600 sm:px-6">
        <div x-show="totalUsers > 0"
            class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <!-- Información de registros -->
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-3 text-sm text-gray-600 dark:text-gray-400">
                <div class="flex flex-wrap items-center gap-1 text-xs sm:text-sm">
                    <span>Mostrando</span>
                    <span class="font-semibold text-brand-600 dark:text-brand-400" x-text="Math.min((currentPage - 1) * itemsPerPage + 1, totalUsers)"></span>
                    <span>al</span>
                    <span class="font-semibold text-brand-600 dark:text-brand-400" x-text="Math.min(currentPage * itemsPerPage, totalUsers)"></span>
                    <span>de</span>
                    <span class="font-bold text-gray-900 dark:text-white" x-text="totalUsers"></span>
                    <span>usuarios</span>
                </div>
            </div>

            <!-- Navegación del paginador -->
            <nav class="flex items-center justify-center gap-1 sm:justify-end" aria-label="Navegación de páginas">
                <!-- Botón Anterior -->
                <button @click="previousPage()" :disabled="currentPage === 1"
                    class="inline-flex items-center justify-center w-8 h-8 sm:w-10 sm:h-10 rounded-lg border border-gray-300 bg-white text-gray-700 shadow-sm hover:bg-brand-50 hover:border-brand-300 hover:text-brand-700 transition-all duration-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-brand-900/20 dark:hover:border-brand-700 dark:hover:text-brand-400 disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg class="h-3 w-3 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                </button>
                <span :disabled="currentPage === 1"
                    class="inline-flex items-center justify-center w-8 h-8 sm:w-10 sm:h-10 rounded-lg border border-gray-200 bg-gray-100 text-gray-400 cursor-not-allowed dark:border-gray-700 dark:bg-gray-800">
                    <svg class="h-3 w-3 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                </span>

                <!-- Información de página -->
                <div class="flex items-center px-3 py-1 text-xs sm:text-sm text-gray-700 dark:text-gray-300">
                    <span>Página <span x-text="currentPage"></span> de <span x-text="totalPages"></span></span>
                </div>

                <!-- Botón Siguiente -->
                <button @click="nextPage()" :disabled="currentPage === totalPages"
                    class="inline-flex items-center justify-center w-8 h-8 sm:w-10 sm:h-10 rounded-lg border border-gray-300 bg-white text-gray-700 shadow-sm hover:bg-brand-50 hover:border-brand-300 hover:text-brand-700 transition-all duration-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-brand-900/20 dark:hover:border-brand-700 dark:hover:text-brand-400 disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg class="h-3 w-3 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                        </path>
                    </svg>
                </button>
                <span :disabled="currentPage === totalPages"
                    class="inline-flex items-center justify-center w-8 h-8 sm:w-10 sm:h-10 rounded-lg border border-gray-200 bg-gray-100 text-gray-400 cursor-not-allowed dark:border-gray-700 dark:bg-gray-800">
                    <svg class="h-3 w-3 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                        </path>
                    </svg>
                </span>
            </nav>
        </div>

        <!-- Footer informativo -->
        <div x-show="totalUsers > 0" class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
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

<script>
    function systemUsersTable() {
        return {
            // Datos
            allUsers: @json($users ?? []),
            filteredUsers: [],
            paginatedUsers: [],

            // Búsqueda
            searchTerm: '',

            // Filtros
            activeFilter: 'all',
            dateFrom: '',
            dateTo: '',
            roleFilter: '',

            // Paginación
            currentPage: 1,
            itemsPerPage: 10,
            totalPages: 0,
            totalUsers: 0,

            // Estados
            isSearching: false,
            showNoResults: false,
            currentDateTime: '',

            init() {
                this.updateDateTime();
                this.filterSystemUsers();
                setInterval(() => {
                    this.updateDateTime();
                }, 60000);
            },

            updateDateTime() {
                const now = new Date();
                this.currentDateTime = now.toLocaleString('es-ES', {
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
            },

            filterSystemUsers() {
                this.isSearching = this.searchTerm.length > 0;
                let filtered = [...this.allUsers];

                // Aplicar filtro de búsqueda
                if (this.searchTerm !== '') {
                    const term = this.searchTerm.toLowerCase();
                    filtered = filtered.filter(user => {
                        return (
                            user.nombre.toLowerCase().includes(term) ||
                            user.apellido.toLowerCase().includes(term) ||
                            user.email.toLowerCase().includes(term) ||
                            user.dni.toLowerCase().includes(term) ||
                            (user.role && user.role.nombre.toLowerCase().includes(term))
                        );
                    });
                }

                // Aplicar filtro de estado
                if (this.activeFilter !== 'all') {
                    filtered = filtered.filter(user => {
                        if (this.activeFilter === 'activo') return user.activo;
                        if (this.activeFilter === 'inactivo') return !user.activo;
                        return true;
                    });
                }

                // Aplicar filtro de fecha personalizada
                if (this.dateFrom || this.dateTo) {
                    filtered = this.applyCustomDateFilter(filtered);
                }

                // Aplicar filtro por rol
                if (this.roleFilter !== '') {
                    filtered = filtered.filter(user => {
                        return user.role && user.role.nombre === this.roleFilter;
                    });
                }

                this.filteredUsers = filtered;
                this.totalUsers = this.filteredUsers.length;
                this.showNoResults = this.totalUsers === 0;
                this.calculatePagination();
                this.currentPage = 1;
                this.updatePaginatedUsers();
            },

            applyCustomDateFilter(users) {
                return users.filter(user => {
                    const userDate = new Date(user.created_at);
                    const fromDate = this.dateFrom ? new Date(this.dateFrom) : null;
                    const toDate = this.dateTo ? new Date(this.dateTo) : null;

                    if (fromDate && toDate) {
                        return userDate >= fromDate && userDate <= toDate;
                    } else if (fromDate) {
                        return userDate >= fromDate;
                    } else if (toDate) {
                        return userDate <= toDate;
                    }
                    return true;
                });
            },

            applyDateFilter() {
                this.filterSystemUsers();
            },

            filterByStatus(status) {
                this.activeFilter = status;
                this.filterSystemUsers();
            },

            clearFilters() {
                this.activeFilter = 'all';
                this.dateFrom = '';
                this.dateTo = '';
                this.roleFilter = '';
                this.filterSystemUsers();
            },

            clearAllFiltersUsers() {
                this.searchTerm = '';
                this.clearFilters();
            },

            calculatePagination() {
                this.totalPages = Math.ceil(this.totalUsers / this.itemsPerPage);
            },

            updatePaginatedUsers() {
                const start = (this.currentPage - 1) * this.itemsPerPage;
                const end = start + this.itemsPerPage;
                this.paginatedUsers = this.filteredUsers.slice(start, end);
            },

            nextPage() {
                if (this.currentPage < this.totalPages) {
                    this.currentPage++;
                    this.updatePaginatedUsers();
                }
            },

            previousPage() {
                if (this.currentPage > 1) {
                    this.currentPage--;
                    this.updatePaginatedUsers();
                }
            },

            viewUser(user) {
                // Mostrar el modal de información del usuario
                if (typeof showViewUserModal === 'function') {
                    showViewUserModal(user);
                } else {
                }
            },

            deleteUser(user) {
                
                // Mostrar el modal de confirmación de eliminación
                if (typeof showDeleteUserModal === 'function') {
                    showDeleteUserModal(user);
                } else {
                    // Fallback si el modal no está disponible
                    if (confirm(`¿Estás seguro de que quieres eliminar al usuario ${user.nombre} ${user.apellido}? Esta acción no se puede deshacer.`)) {
                        this.performDelete(user);
                    }
                }
            },

            async performDelete(user) {
                try {
                    const response = await fetch('/api/delete-user', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            user_id: user.id
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        // Mostrar mensaje de éxito (la página se recargará al cerrar el modal)
                        showNotificationModal('¡Éxito!', 'Usuario eliminado correctamente', 'success');
                    } else {
                        showNotificationModal('Error', 'Error al eliminar usuario: ' + (data.message || 'Error desconocido'), 'error');
                    }
                } catch (error) {
                    showNotificationModal('Error', 'Error al eliminar usuario: ' + error.message, 'error');
                }
            }
        }
    }
</script>

<script>
// Verificar que las funciones estén disponibles después de cargar la página
document.addEventListener('DOMContentLoaded', function() {
});
</script>
