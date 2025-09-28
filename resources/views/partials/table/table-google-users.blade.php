<!-- Tabla de Usuarios Google con Diseño Fintech Moderno -->
<div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-white/[0.03]"
    x-data="googleUsersTable()">

    <!-- Header de la Tabla -->
    <div class="px-6 py-4" style="background: linear-gradient(to right, #003249, #004a6b)">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <!-- Texto lado izquierdo -->
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-white/20">
                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                        </path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white">Usuarios de Google</h3>
                    <p class="text-white/70 text-sm">Gestión de cuentas Google</p>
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
                    <input type="text" x-model="searchTerm" @input="filterUsers()" placeholder="Buscar..."
                        class="block w-full pl-10 pr-10 py-2.5 border-0 bg-white/10 text-white placeholder-white/60 rounded-lg focus:ring-2 focus:ring-white/20 focus:bg-white/20 transition-all duration-200 text-sm backdrop-blur-sm">
                    <div x-show="searchTerm" class="absolute inset-y-0 right-0 pr-3 flex items-center z-10">
                        <button @click="searchTerm = ''; filterUsers();"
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
                        Usuario
                    </th>
                    <th
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Email
                    </th>
                    <th
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Estado
                    </th>
                    <th
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Registro
                    </th>
                    <th
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Licencia
                    </th>
                    <th
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Accion
                    </th>
                </tr>
            </thead>
            <tbody id="google-users-tbody"
                class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                <!-- Usuarios Google paginados -->
                <template x-for="user in paginatedUsers" :key="user.id">
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-all duration-200"
                        x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0 transform translate-y-4 scale-95"
                        x-transition:enter-end="opacity-100 transform translate-y-0 scale-100">

                        <!-- Información del Usuario -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12">
                                    <!-- Avatar de Google si está disponible -->
                                    <div x-show="user.avatar_url" class="h-12 w-12 overflow-hidden rounded-full">
                                        <img :src="user.avatar_url" :alt="user.nombre + ' ' + user.apellido"
                                            class="h-full w-full object-cover" />
                                    </div>
                                    <!-- Avatar por defecto si no hay URL -->
                                    <div x-show="!user.avatar_url"
                                        class="h-12 w-12 overflow-hidden rounded-full bg-gradient-to-br from-slate-600 to-slate-800 border-2 border-slate-500 flex items-center justify-center shadow-lg">
                                        <span class="text-white font-semibold text-lg"
                                            x-text="user.nombre.charAt(0).toUpperCase()"></span>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white"
                                        x-text="user.nombre + ' ' + user.apellido">
                                    </div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400"
                                        x-text="'ID: ' + user.google_id">
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Email -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 dark:text-white" x-text="user.email"></div>
                        </td>

                        <!-- Estado - Toggle Switch -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div x-data="{
                                isActive: user.estado === 'activo',
                                updating: false,
                                async toggleStatus() {
                                    this.updating = true;
                                    const newStatus = this.isActive ? 'inactivo' : 'activo';
                            
                                    try {
                                        const response = await fetch('/api/update-google-user-status', {
                                            method: 'POST',
                                            headers: {
                                                'Content-Type': 'application/json',
                                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content')
                                            },
                                            body: JSON.stringify({
                                                user_id: user.id,
                                                estado: newStatus
                                            })
                                        });
                            
                                        const data = await response.json();
                            
                                        if (data.success) {
                                            this.isActive = newStatus === 'activo';
                                            user.estado = newStatus;
                                        } else {
                                            // Revertir el cambio si falla
                                            this.isActive = user.estado === 'activo';
                                        }
                                    } catch (error) {
                                        this.isActive = user.estado === 'activo';
                                    } finally {
                                        this.updating = false;
                                    }
                                }
                            }">
                                <div class="flex items-center gap-3">
                                    <!-- Toggle Switch -->
                                    <label class="inline-flex items-center cursor-pointer"
                                        :class="{ 'opacity-50': updating }">
                                        <input type="checkbox" class="sr-only peer" :checked="isActive"
                                            @change="toggleStatus()" :disabled="updating" />
                                        <div
                                            class="relative w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-focus:ring-4 peer-focus:ring-green-300 dark:peer-focus:ring-green-800 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-green-600 dark:peer-checked:bg-green-600">
                                        </div>
                                    </label>

                                    <!-- Texto del estado con fondo -->
                                    <div class="flex items-center gap-2">
                                        <!-- Estado Activo -->
                                        <div x-show="isActive && !updating"
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 border border-green-200 dark:border-green-700 w-[84px] h-[24px] justify-center whitespace-nowrap">
                                            <div class="w-2 h-2 bg-green-700 rounded-full mr-2"></div>
                                            Activo
                                        </div>

                                        <!-- Estado Inactivo -->
                                        <div x-show="!isActive && !updating"
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 border border-red-200 dark:border-red-700 w-[84px] h-[24px] justify-center whitespace-nowrap">
                                            <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                                            Inactivo
                                        </div>

                                        <!-- Loading spinner dentro del fondo -->
                                        <div x-show="updating"
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400 border border-gray-200 dark:border-gray-700 w-[84px] h-[24px] justify-center whitespace-nowrap">
                                            <div
                                                class="animate-spin rounded-full h-3 w-3 border-2 border-gray-400 border-t-gray-600 dark:border-gray-500 dark:border-t-gray-300">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Fecha de Registro -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 dark:text-white" x-text="formatDate(user.created_at)">
                            </div>
                        </td>

                        <!-- Licencia -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center justify-between gap-2">
                                <!-- Sin licencia -->
                                <div x-show="!user.dias_licencia || user.dias_licencia <= 0"
                                    class="flex items-center justify-between w-full" x-data="{
                                        insertando: false,
                                        nuevosDias: 0,
                                        actualizando: false,
                                        userId: user.id,
                                        iniciarInsercion() {
                                            this.insertando = true;
                                            this.nuevosDias = 30; // Valor por defecto
                                        },
                                        cancelarInsercion() {
                                            this.insertando = false;
                                            this.nuevosDias = 0;
                                        },
                                        async confirmarInsercion() {
                                            // Verificar que tenemos un valor válido
                                            if (!this.nuevosDias || this.nuevosDias <= 0) {
                                                alert('Por favor ingresa un número de días válido (mayor a 0)');
                                                return;
                                            }
                                    
                                            this.actualizando = true;
                                    
                                            try {
                                                // Obtener el token CSRF
                                                const csrfToken = document.querySelector('meta[name=csrf-token]')?.getAttribute('content');
                                    
                                                const requestData = {
                                                    user_id: this.userId,
                                                    dias_licencia: parseInt(this.nuevosDias)
                                                };
                                    
                                                const response = await fetch('/api/asignar-licencia-usuario', {
                                                    method: 'POST',
                                                    headers: {
                                                        'Content-Type': 'application/json',
                                                        'X-CSRF-TOKEN': csrfToken || ''
                                                    },
                                                    body: JSON.stringify(requestData)
                                                });
                                    
                                                const data = await response.json();
                                    
                                                if (data.success) {
                                                    // Actualizar los datos del usuario con los datos exactos del servidor
                                                    user.dias_licencia = data.data.dias_licencia;
                                                    user.fecha_inicio_licencia = data.data.fecha_inicio;
                                                    user.fecha_fin_licencia = data.data.fecha_fin;
                                    
                                                    this.insertando = false;
                                                    this.nuevosDias = 0;
                                    
                                                    // Mostrar mensaje de éxito
                                                    showNotificationModal('¡Éxito!', 'Licencia asignada correctamente', 'success');
                                                } else {
                                                    showNotificationModal('Error', 'Error al asignar licencia: ' + (data.message || 'Error desconocido'), 'error');
                                                }
                                            } catch (error) {
                                                showNotificationModal('Error', 'Error al asignar licencia: ' + error.message, 'error');
                                            } finally {
                                                this.actualizando = false;
                                            }
                                        }
                                    }">

                                    <!-- Estado sin licencia -->
                                    <div
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400 border border-gray-200 dark:border-gray-700">
                                        <div class="w-2 h-2 bg-gray-400 rounded-full mr-2"></div>
                                        Sin licencia
                                    </div>

                                    <!-- Botones de acción -->
                                    <div class="flex items-center gap-1">
                                        <!-- Botón de insertar licencia -->
                                        <button x-show="!insertando" @click="iniciarInsercion()"
                                            class="p-1 text-gray-400 hover:text-green-600 transition-colors"
                                            title="Insertar licencia">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                        </button>


                                        <!-- Modo inserción -->
                                        <div x-show="insertando" class="flex items-center gap-2">
                                            <div class="relative">
                                                <input type="number" x-model="nuevosDias" min="1"
                                                    class="w-16 px-2 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-1 focus:ring-green-500 focus:border-green-500 transition-all duration-200"
                                                    placeholder="30">
                                            </div>

                                            <!-- Botón confirmar -->
                                            <button @click="confirmarInsercion()" :disabled="actualizando"
                                                class="p-1 text-green-600 hover:text-green-700 disabled:opacity-50 transition-colors"
                                                title="Confirmar">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </button>

                                            <!-- Botón cancelar -->
                                            <button @click="cancelarInsercion()" :disabled="actualizando"
                                                class="p-1 text-gray-400 hover:text-red-600 disabled:opacity-50 transition-colors"
                                                title="Cancelar">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Con licencia - Calcular días restantes -->
                                <div x-show="user.dias_licencia > 0" class="flex items-center justify-between w-full"
                                    x-data="{
                                        diasRestantes: 0,
                                        licenciaActiva: false,
                                        editando: false,
                                        nuevosDias: 0,
                                        actualizando: false,
                                        tiempoRestante: {
                                            dias: 0,
                                            horas: 0,
                                            minutos: 0,
                                            segundos: 0,
                                            total_segundos: 0
                                        },
                                        init() {
                                            this.calcularDiasRestantes();
                                    
                                            // Iniciar contador en tiempo real si es necesario
                                            this.iniciarContadorTiempoReal();
                                        },
                                    
                                        iniciarContadorTiempoReal() {
                                            // Solo iniciar contador si hay tiempo restante
                                            if (this.licenciaActiva && this.tiempoRestante.total_segundos > 0) {
                                                // Contador visual cada segundo
                                                setInterval(() => {
                                                    if (this.licenciaActiva && this.tiempoRestante.total_segundos > 0) {
                                                        this.tiempoRestante.total_segundos--;
                                    
                                                        // Recalcular horas, minutos y segundos
                                                        const totalSegundos = this.tiempoRestante.total_segundos;
                                                        this.tiempoRestante.dias = Math.floor(totalSegundos / 86400);
                                                        this.tiempoRestante.horas = Math.floor((totalSegundos % 86400) / 3600);
                                                        this.tiempoRestante.minutos = Math.floor((totalSegundos % 3600) / 60);
                                                        this.tiempoRestante.segundos = totalSegundos % 60;
                                    
                                                        // Si se acabó el tiempo, actualizar estado
                                                        if (totalSegundos <= 0) {
                                                            this.licenciaActiva = false;
                                                            this.diasRestantes = 0;
                                                        }
                                                    }
                                                }, 1000);
                                    
                                            }
                                        },
                                        calcularDiasRestantes() {
                                            if (!this.user.fecha_inicio_licencia) {
                                                this.diasRestantes = 0;
                                                this.licenciaActiva = false;
                                                this.tiempoRestante = { dias: 0, horas: 0, minutos: 0, segundos: 0, total_segundos: 0 };
                                                return;
                                            }
                                    
                                            try {
                                                // Usar fecha_fin_licencia si está disponible, sino calcularla
                                                let fechaFin;
                                                if (this.user.fecha_fin_licencia) {
                                                    fechaFin = new Date(this.user.fecha_fin_licencia);
                                                } else {
                                                    const fechaInicio = new Date(this.user.fecha_inicio_licencia);
                                                    fechaFin = new Date(fechaInicio.getTime() + (this.user.dias_licencia * 24 * 60 * 60 * 1000));
                                                }
                                    
                                                const ahora = new Date();
                                                const diffTime = fechaFin.getTime() - ahora.getTime();
                                                const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));
                                    
                                                // Los días restantes deben ser exactos: si tengo 3 días de licencia y acabo de asignarla, debo tener 3 días restantes
                                                this.diasRestantes = Math.max(0, diffDays);
                                                this.licenciaActiva = diffTime > 0;
                                    
                                                // Calcular tiempo restante detallado
                                                if (diffTime > 0) {
                                                    const totalSegundos = Math.floor(diffTime / 1000);
                                                    const dias = Math.floor(totalSegundos / 86400);
                                                    const horas = Math.floor((totalSegundos % 86400) / 3600);
                                                    const minutos = Math.floor((totalSegundos % 3600) / 60);
                                                    const segundos = totalSegundos % 60;
                                    
                                                    this.tiempoRestante = {
                                                        dias: dias,
                                                        horas: horas,
                                                        minutos: minutos,
                                                        segundos: segundos,
                                                        total_segundos: totalSegundos
                                                    };
                                                } else {
                                                    this.tiempoRestante = { dias: 0, horas: 0, minutos: 0, segundos: 0, total_segundos: 0 };
                                                }
                                    
                                            } catch (error) {
                                                this.diasRestantes = 0;
                                                this.licenciaActiva = false;
                                                this.tiempoRestante = { dias: 0, horas: 0, minutos: 0, segundos: 0, total_segundos: 0 };
                                            }
                                        },
                                        iniciarEdicion() {
                                            this.editando = true;
                                            this.nuevosDias = this.user.dias_licencia;
                                        },
                                        cancelarEdicion() {
                                            this.editando = false;
                                            this.nuevosDias = 0;
                                        },
                                        async confirmarEdicion() {
                                            if (this.nuevosDias <= 0) {
                                                alert('Los días deben ser mayor a 0');
                                                return;
                                            }
                                    
                                            this.actualizando = true;
                                    
                                            try {
                                                const requestData = {
                                                    user_id: user.id, // Este es el ID de la tabla google_accounts
                                                    dias_licencia: parseInt(this.nuevosDias)
                                                };
                                    
                                                const response = await fetch('/api/actualizar-licencia-usuario', {
                                                    method: 'POST',
                                                    headers: {
                                                        'Content-Type': 'application/json'
                                                    },
                                                    body: JSON.stringify(requestData)
                                                });
                                    
                                                const data = await response.json();
                                    
                                                if (data.success) {
                                                    // Actualizar los datos del usuario con los datos exactos del servidor
                                                    user.dias_licencia = data.data.dias_licencia;
                                                    user.fecha_inicio_licencia = data.data.fecha_inicio;
                                                    user.fecha_fin_licencia = data.data.fecha_fin;
                                    
                                                    // Usar los días restantes calculados por el servidor
                                                    this.diasRestantes = data.data.dias_restantes;
                                                    this.licenciaActiva = data.data.dias_restantes > 0;
                                    
                                                    this.editando = false;
                                                    this.nuevosDias = 0;
                                    
                                                    // Mostrar mensaje de éxito
                                                    showNotificationModal('¡Éxito!', 'Licencia actualizada correctamente', 'success');
                                                } else {
                                                    showNotificationModal('Error', 'Error al actualizar licencia: ' + (data.message || 'Error desconocido'), 'error');
                                                }
                                            } catch (error) {
                                                showNotificationModal('Error', 'Error al actualizar licencia: ' + error.message, 'error');
                                            } finally {
                                                this.actualizando = false;
                                            }
                                        }
                                    }" x-init="calcularDiasRestantes()">

                                    <!-- Estados de licencia -->
                                    <div class="flex items-center justify-between w-full">
                                        <!-- Licencia vencida -->
                                        <div x-show="!licenciaActiva && diasRestantes === 0"
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 border border-red-200 dark:border-red-700">
                                            <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                                            Vencida
                                        </div>

                                        <!-- Licencia activa - Pocos días (1-7 días) -->
                                        <div x-show="licenciaActiva && diasRestantes <= 7 && diasRestantes > 0"
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 border border-yellow-200 dark:border-yellow-700">
                                            <div class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></div>
                                            <span x-text="diasRestantes + ' días restantes'"></span>
                                        </div>

                                        <!-- Licencia activa - Mismo día (menos de 24 horas) -->
                                        <div x-show="licenciaActiva && diasRestantes === 0 && tiempoRestante.total_segundos > 0"
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-400 border border-orange-200 dark:border-orange-700">
                                            <div class="w-2 h-2 bg-orange-500 rounded-full mr-2 animate-pulse"></div>
                                            <span
                                                x-text="tiempoRestante.horas + 'h ' + tiempoRestante.minutos + 'm ' + tiempoRestante.segundos + 's'"></span>
                                        </div>

                                        <!-- Licencia activa - Normal (más de 7 días) -->
                                        <div x-show="licenciaActiva && diasRestantes > 7"
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 border border-green-200 dark:border-green-700">
                                            <div class="w-2 h-2 bg-green-700 rounded-full mr-2"></div>
                                            <span x-text="diasRestantes + ' días restantes'"></span>
                                        </div>

                                        <!-- Botones de edición -->
                                        <div class="flex items-center gap-1">
                                            <!-- Botón de editar -->
                                            <button x-show="!editando" @click="iniciarEdicion()"
                                                class="p-1 text-gray-400 hover:text-blue-600 transition-colors"
                                                title="Editar licencia">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                    </path>
                                                </svg>
                                            </button>

                                            <!-- Modo edición -->
                                            <div x-show="editando" class="flex items-center gap-2">
                                                <div class="relative">
                                                    <input type="number" x-model="nuevosDias" min="1"
                                                        class="w-16 px-2 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                                                        placeholder="30">
                                                </div>

                                                <!-- Botón confirmar -->
                                                <button @click="confirmarEdicion()" :disabled="actualizando"
                                                    class="p-1 text-green-600 hover:text-green-700 disabled:opacity-50 transition-colors"
                                                    title="Confirmar">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                </button>

                                                <!-- Botón cancelar -->
                                                <button @click="cancelarEdicion()" :disabled="actualizando"
                                                    class="p-1 text-gray-400 hover:text-red-600 disabled:opacity-50 transition-colors"
                                                    title="Cancelar">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Acciones -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center gap-2">
                                <button @click="deleteGoogleUser(user)"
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
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="mt-4 text-lg font-semibold text-gray-900 dark:text-white">
                                <span x-show="isSearching">No se encontraron usuarios</span>
                                <span x-show="!isSearching">No hay usuarios Google registrados</span>
                            </h3>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 max-w-sm">
                                <span x-show="isSearching">
                                    No hay usuarios que coincidan con "<span x-text="searchTerm"
                                        class="font-medium text-brand-600 dark:text-brand-400"></span>"
                                </span>
                                <span x-show="!isSearching">
                                    Los usuarios Google aparecerán aquí cuando se registren
                                </span>
                            </p>
                            <div class="mt-4" x-show="isSearching">
                                <button @click="searchTerm = ''; filterUsers();"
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
        <div x-show="totalUsers > 0" class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <!-- Información de registros -->
            <div
                class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-3 text-sm text-gray-600 dark:text-gray-400">
                <div class="flex flex-wrap items-center gap-1 text-xs sm:text-sm">
                    <span>Mostrando</span>
                    <span class="font-semibold text-brand-600 dark:text-brand-400" x-text="startRecord"></span>
                    <span>al</span>
                    <span class="font-semibold text-brand-600 dark:text-brand-400" x-text="endRecord"></span>
                    <span>de</span>
                    <span class="font-bold text-gray-900 dark:text-white" x-text="totalUsers"></span>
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
    // Datos de usuarios Google desde el servidor
    window.googleAccountsData = @json($googleAccounts ?? []);

    function googleUsersTable() {
        return {
            // Datos
            allUsers: window.googleAccountsData,
            filteredUsers: [],
            paginatedUsers: [],

            // Búsqueda
            searchTerm: '',

            // Filtros
            activeFilter: 'all',
            dateFrom: '',
            dateTo: '',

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
                this.filterUsers();

                // Actualizar fecha/hora cada minuto
                setInterval(() => {
                    this.updateDateTime();
                }, 60000);
            },

            filterUsers() {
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
                            user.google_id.toLowerCase().includes(term)
                        );
                    });
                }

                // Aplicar filtro de estado
                if (this.activeFilter !== 'all') {
                    filtered = filtered.filter(user => user.estado === this.activeFilter);
                }

                // Aplicar filtro de fecha personalizada
                if (this.dateFrom || this.dateTo) {
                    filtered = this.applyCustomDateFilter(filtered);
                }

                this.filteredUsers = filtered;
                this.totalUsers = this.filteredUsers.length;
                this.showNoResults = this.totalUsers === 0;
                this.calculatePagination();
                this.currentPage = 1;
                this.updatePaginatedUsers();
            },

            // Filtros por estado
            filterByStatus(status) {
                this.activeFilter = status;
                this.filterUsers();
            },

            // Filtros personalizados
            applyDateFilter() {
                this.activeFilter = 'custom';
                this.filterUsers();
            },

            applyCustomDateFilter(users) {
                return users.filter(user => {
                    const userDate = new Date(user.created_at);
                    let matchesFrom = true;
                    let matchesTo = true;

                    if (this.dateFrom) {
                        const fromDate = new Date(this.dateFrom);
                        matchesFrom = userDate >= fromDate;
                    }

                    if (this.dateTo) {
                        const toDate = new Date(this.dateTo);
                        toDate.setHours(23, 59, 59, 999); // Final del día
                        matchesTo = userDate <= toDate;
                    }

                    return matchesFrom && matchesTo;
                });
            },

            // Limpiar filtros
            clearFilters() {
                this.activeFilter = 'all';
                this.dateFrom = '';
                this.dateTo = '';
                this.filterUsers();
            },

            clearAllFilters() {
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

            goToPage(page) {
                if (page >= 1 && page <= this.totalPages) {
                    this.currentPage = page;
                    this.updatePaginatedUsers();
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
                if (this.totalUsers === 0) return 0;
                return (this.currentPage - 1) * this.itemsPerPage + 1;
            },

            get endRecord() {
                const end = this.currentPage * this.itemsPerPage;
                return Math.min(end, this.totalUsers);
            },

            formatDate(dateString) {
                const date = new Date(dateString);
                return date.toLocaleDateString('es-PE', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric'
                });
            },

            updateDateTime() {
                this.currentDateTime = new Date().toLocaleString('es-PE', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            },

            deleteGoogleUser(user) {
                // Mostrar el modal de confirmación
                if (typeof showDeleteUserGoogleModal === 'function') {
                    showDeleteUserGoogleModal(user);
                } else {
                    // Fallback si el modal no está disponible
                    if (confirm(
                            `¿Estás seguro de que quieres eliminar al usuario ${user.nombre} ${user.apellido}? Esta acción no se puede deshacer.`
                            )) {
                        this.performDelete(user);
                    }
                }
            },

            async performDelete(user) {
                try {
                    const response = await fetch('/api/delete-google-user', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute(
                                'content')
                        },
                        body: JSON.stringify({
                            user_id: user.id
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        // Remover el usuario de la lista local
                        this.allUsers = this.allUsers.filter(u => u.id !== user.id);
                        this.filterUsers();

                        // Mostrar mensaje de éxito
                        showNotificationModal('¡Éxito!', 'Usuario eliminado correctamente', 'success');
                    } else {
                        showNotificationModal('Error', 'Error al eliminar usuario: ' + (data.message ||
                            'Error desconocido'), 'error');
                    }
                } catch (error) {
                    showNotificationModal('Error', 'Error al eliminar usuario: ' + error.message, 'error');
                }
            }

        }
    }

    // Sistema de actualización automática de licencias
    class LicenciaUpdater {
        constructor() {
            this.updateInterval = 30 * 1000; // 30 segundos en milisegundos
            this.isRunning = false;
            this.init();
        }

        init() {
            this.startAutoUpdate();
        }

        startAutoUpdate() {
            if (this.isRunning) return;

            this.isRunning = true;

            // Actualizar inmediatamente al cargar
            this.updateFromDatabase();

            // Luego cada 30 segundos para sincronizar con la DB
            setInterval(() => {
                this.updateFromDatabase();
            }, this.updateInterval);
        }

        async updateFromDatabase() {
            try {
                // Consultar la base de datos para obtener datos actualizados
                const response = await fetch('/api/google-users-licencias');
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                const result = await response.json();

                if (result.success && result.data) {
                    // Actualizar los datos de Alpine.js con los datos de la DB
                    this.updateAlpineData(result.data);
                }
            } catch (error) {
                // Error silencioso para no spamear la consola
            }
        }

        updateAlpineData(usuarios) {
            // Buscar todos los elementos de licencia en la tabla
            const licenciaElements = document.querySelectorAll('[x-data*="calcularDiasRestantes"]');

            licenciaElements.forEach((element) => {
                try {
                    // Obtener la instancia de Alpine.js
                    const alpineData = Alpine.$data(element);
                    if (alpineData && alpineData.user) {
                        // Buscar el usuario correspondiente en los datos actualizados
                        const usuarioActualizado = usuarios.find(u => u.id === alpineData.user.id);
                        if (usuarioActualizado) {
                            // Verificar si el estado cambió
                            const estadoAnterior = alpineData.user.estado;
                            const estadoNuevo = usuarioActualizado.estado;

                            // Actualizar los datos del usuario con los datos exactos de la DB
                            alpineData.user.fecha_fin_licencia = usuarioActualizado.fecha_fin_licencia;
                            alpineData.user.fecha_inicio_licencia = usuarioActualizado
                            .fecha_inicio_licencia;
                            alpineData.user.dias_licencia = usuarioActualizado.dias_licencia;
                            alpineData.user.estado = usuarioActualizado.estado;

                            // Calcular días restantes usando los datos actualizados de la DB
                            this.calcularDiasRestantesConDatos(alpineData, usuarioActualizado);

                            // Si el estado cambió, actualizar el toggle switch
                            if (estadoAnterior !== estadoNuevo) {
                                // Buscar el elemento del toggle switch y actualizarlo
                                const toggleElement = element.querySelector('input[type="checkbox"]');
                                if (toggleElement) {
                                    const isActive = estadoNuevo === 'activo';
                                    toggleElement.checked = isActive;

                                    // Actualizar el estado visual del toggle
                                    const toggleData = Alpine.$data(toggleElement.closest('[x-data]'));
                                    if (toggleData) {
                                        toggleData.isActive = isActive;
                                    }
                                }
                            }
                        }
                    }
                } catch (error) {
                    // Error silencioso para no spamear la consola
                }
            });
        }

        calcularDiasRestantesConDatos(alpineData, usuario) {
            try {
                if (!usuario.fecha_inicio_licencia) {
                    alpineData.diasRestantes = 0;
                    alpineData.licenciaActiva = false;
                    alpineData.tiempoRestante = {
                        dias: 0,
                        horas: 0,
                        minutos: 0,
                        segundos: 0,
                        total_segundos: 0
                    };
                    return;
                }

                // Usar fecha_fin_licencia si está disponible, sino calcularla
                let fechaFin;
                if (usuario.fecha_fin_licencia) {
                    fechaFin = new Date(usuario.fecha_fin_licencia);
                } else {
                    const fechaInicio = new Date(usuario.fecha_inicio_licencia);
                    fechaFin = new Date(fechaInicio.getTime() + (usuario.dias_licencia * 24 * 60 * 60 * 1000));
                }

                const ahora = new Date();
                const diffTime = fechaFin.getTime() - ahora.getTime();
                const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));

                // Actualizar con los datos exactos de la DB
                alpineData.diasRestantes = Math.max(0, diffDays);
                alpineData.licenciaActiva = diffTime > 0;

                // Calcular tiempo restante detallado
                if (diffTime > 0) {
                    const totalSegundos = Math.floor(diffTime / 1000);
                    const dias = Math.floor(totalSegundos / 86400);
                    const horas = Math.floor((totalSegundos % 86400) / 3600);
                    const minutos = Math.floor((totalSegundos % 3600) / 60);
                    const segundos = totalSegundos % 60;

                    alpineData.tiempoRestante = {
                        dias: dias,
                        horas: horas,
                        minutos: minutos,
                        segundos: segundos,
                        total_segundos: totalSegundos
                    };
                } else {
                    alpineData.tiempoRestante = {
                        dias: 0,
                        horas: 0,
                        minutos: 0,
                        segundos: 0,
                        total_segundos: 0
                    };
                }


            } catch (error) {
                alpineData.diasRestantes = 0;
                alpineData.licenciaActiva = false;
                alpineData.tiempoRestante = {
                    dias: 0,
                    horas: 0,
                    minutos: 0,
                    segundos: 0,
                    total_segundos: 0
                };
            }
        }
    }

    // Inicializar el actualizador automático de licencias
    window.licenciaUpdater = new LicenciaUpdater();
</script>

<!-- Incluir Modal de Notificación -->
@include('partials.modals.notification-modal')
