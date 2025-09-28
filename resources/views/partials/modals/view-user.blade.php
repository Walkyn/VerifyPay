<!-- Modal para Ver Información del Usuario -->
<div id="view-user-modal" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-9999999999 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <!-- Overlay de fondo -->
    <div class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm transition-opacity"></div>
    
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <div class="relative bg-white rounded-2xl shadow-2xl dark:bg-gray-800">
            <!-- Header del modal con gradiente -->
            <div class="px-6 py-4 rounded-t-2xl" style="background: linear-gradient(to right, #003249, #004a6b)">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-white/20">
                            <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white">Información del Usuario</h3>
                            <p class="text-white/70 text-sm">Detalles completos del usuario del sistema</p>
                        </div>
                    </div>
                    <button type="button" class="text-white/80 bg-transparent hover:bg-white/20 hover:text-white rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center transition-all duration-200" onclick="closeViewUserModal()">
                        <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                        <span class="sr-only">Cerrar modal</span>
                    </button>
                </div>
            </div>
            
            <!-- Contenido del modal -->
            <div class="p-4 space-y-4">
                <!-- Información Personal Principal -->
                <div class="p-4 border border-gray-200 rounded-2xl dark:border-gray-700">
                    <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">
                        <div class="flex flex-col items-center w-full gap-6 xl:flex-row">
                            <div class="w-20 h-20 overflow-hidden border border-gray-200 rounded-full dark:border-gray-700">
                                <div id="view-user-avatar" class="w-full h-full bg-gradient-to-br from-slate-600 to-slate-800 border-2 border-slate-500 flex items-center justify-center shadow-lg">
                                    <span id="view-user-initials" class="text-white font-semibold text-xl"></span>
                                </div>
                            </div>
                            <div class="order-3 xl:order-2">
                                <h4 id="view-user-name" class="mb-2 text-lg font-semibold text-center text-gray-800 dark:text-white/90 xl:text-left"></h4>
                                <div class="flex flex-col items-center gap-1 text-center xl:flex-row xl:gap-3 xl:text-left">
                                    <p id="view-user-email" class="text-sm text-gray-500 dark:text-gray-400"></p>
                                    <div class="hidden h-3.5 w-px bg-gray-300 dark:bg-gray-700 xl:block"></div>
                                    <span id="view-user-status" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información del Sistema -->
                <div class="p-4 border border-gray-200 rounded-2xl dark:border-gray-700">
                    <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                        <div>
                            <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-6">
                                Información del Sistema
                            </h4>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-4">
                                <div>
                                    <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">
                                        Rol del Sistema
                                    </p>
                                    <div id="view-user-role" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400 border border-blue-200 dark:border-blue-700">
                                        <div class="w-2 h-2 bg-blue-500 rounded-full mr-2"></div>
                                        <span id="view-user-role-text"></span>
                                    </div>
                                </div>

                                <div>
                                    <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">
                                        Fecha de Registro
                                    </p>
                                    <p id="view-user-created" class="text-sm font-medium text-gray-800 dark:text-white/90 whitespace-nowrap"></p>
                                </div>

                                <div>
                                    <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">
                                        Última Actualización
                                    </p>
                                    <p id="view-user-updated" class="text-sm font-medium text-gray-800 dark:text-white/90 whitespace-nowrap"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información del Creador (Google Account) -->
                <div id="view-user-creator-section" class="hidden">
                    <div class="p-4 border border-gray-200 rounded-2xl dark:border-gray-700">
                        <h5 class="text-sm font-semibold text-gray-800 dark:text-white/90 mb-3 flex items-center pt-3 gap-2">
                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                </path>
                            </svg>
                            Creado por Usuario de Google
                        </h5>

                        <div class="w-full sm:w-1/2 md:w-1/2 lg:w-1/2 xl:w-1/2 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-xl border border-blue-200 dark:border-blue-700">
                            <div class="flex items-center gap-3">
                                <div class="relative flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100/80 dark:bg-blue-700/60">
                                    <div id="view-creator-avatar" class="h-8 w-8 overflow-hidden rounded-full bg-gradient-to-br from-slate-600 to-slate-800 border-2 border-slate-500 flex items-center justify-center shadow-lg">
                                        <span id="view-creator-initials" class="text-white font-semibold text-xs"></span>
                                    </div>
                                </div>

                                <div class="flex-1 min-w-0">
                                    <h6 id="view-creator-name" class="text-sm font-semibold text-gray-900 dark:text-gray-100 truncate">
                                        Cargando...
                                    </h6>
                                    <p id="view-creator-email" class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                        Cargando...
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer del modal -->
            <div class="flex items-center justify-end p-4 border-t border-gray-200 rounded-b-2xl dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                <button type="button" onclick="closeViewUserModal()" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-4 focus:outline-none focus:ring-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:text-white dark:focus:ring-gray-700 transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Función para mostrar el modal de información del usuario
function showViewUserModal(user) {
    
    if (!user || !user.id) {
        console.error('Usuario inválido:', user);
        showNotificationModal('Error', 'Datos de usuario inválidos', 'error');
        return;
    }
    
    // Llenar información personal
    document.getElementById('view-user-name').textContent = `${user.nombre} ${user.apellido}`;
    document.getElementById('view-user-email').textContent = user.email;
    
    // Avatar con iniciales
    const initials = (user.nombre ? user.nombre.charAt(0).toUpperCase() : '') + 
                    (user.apellido ? user.apellido.charAt(0).toUpperCase() : '');
    document.getElementById('view-user-initials').textContent = initials;
    
    // Estado principal (en el header)
    const statusElement = document.getElementById('view-user-status');
    if (user.activo) {
        statusElement.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 border border-green-200 dark:border-green-700';
        statusElement.innerHTML = '<div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>Activo';
    } else {
        statusElement.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 border border-red-200 dark:border-red-700';
        statusElement.innerHTML = '<div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>Inactivo';
    }
    
    
    // Rol
    const roleElement = document.getElementById('view-user-role-text');
    if (user.role) {
        const roleName = user.role.nombre.charAt(0).toUpperCase() + user.role.nombre.slice(1);
        roleElement.textContent = roleName;
    } else {
        roleElement.textContent = 'Sin rol asignado';
    }
    
    // Fechas
    document.getElementById('view-user-created').textContent = formatDate(user.created_at);
    document.getElementById('view-user-updated').textContent = formatDate(user.updated_at);
    
    // Información del creador (Google Account)
    const creatorSection = document.getElementById('view-user-creator-section');
    if (user.google_account && user.google_account.email) {
        creatorSection.classList.remove('hidden');
        
        const creatorName = `${user.google_account.nombre || ''} ${user.google_account.apellido || ''}`.trim();
        const creatorEmail = user.google_account.email;
        const creatorInitials = (user.google_account.nombre ? user.google_account.nombre.charAt(0).toUpperCase() : '') + 
                               (user.google_account.apellido ? user.google_account.apellido.charAt(0).toUpperCase() : '');
        
        document.getElementById('view-creator-name').textContent = creatorName || 'Usuario Google';
        document.getElementById('view-creator-email').textContent = creatorEmail;
        document.getElementById('view-creator-initials').textContent = creatorInitials || 'G';
    } else {
        creatorSection.classList.add('hidden');
    }
    
    // Mostrar el modal
    const modal = document.getElementById('view-user-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    // Prevenir scroll del body
    document.body.style.overflow = 'hidden';
}

// Función para cerrar el modal
function closeViewUserModal() {
    const modal = document.getElementById('view-user-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    
    // Restaurar scroll del body
    document.body.style.overflow = 'auto';
}

// Función para formatear fechas
function formatDate(dateString) {
    if (!dateString) return 'No disponible';
    const date = new Date(dateString);
    return date.toLocaleDateString('es-PE', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Cerrar modal con Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeViewUserModal();
    }
});

// Cerrar modal al hacer clic en el backdrop
document.getElementById('view-user-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeViewUserModal();
    }
});
</script>
