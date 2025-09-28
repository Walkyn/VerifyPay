<!-- Modal de Confirmación para Eliminar Usuario del Sistema -->
<div id="delete-user-modal" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-9999999999 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <!-- Overlay de fondo -->
    <div class="fixed inset-0 bg-gray-900/80 transition-opacity"></div>
    
    <div class="relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
            <!-- Botón de cerrar -->
            <button type="button" class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" onclick="closeDeleteUserModal()">
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                </svg>
                <span class="sr-only">Cerrar modal</span>
            </button>
            
            <div class="p-4 md:p-5 text-center">
                <!-- Icono de advertencia -->
                <svg class="mx-auto mb-4 text-red-500 w-12 h-12" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                
                <!-- Título del modal -->
                <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">
                    ¿Estás seguro de que quieres eliminar este usuario del sistema?
                </h3>
                
                <!-- Información del usuario -->
                <div class="mb-5 p-3 bg-gray-50 dark:bg-gray-600 rounded-lg">
                    <div class="text-sm text-gray-600 dark:text-gray-300">
                        <div class="font-medium" id="delete-user-name"></div>
                        <div class="text-xs text-gray-500 dark:text-gray-400" id="delete-user-email"></div>
                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-1" id="delete-user-role"></div>
                    </div>
                </div>
                
                <!-- Botones de acción -->
                <div class="flex justify-center gap-3">
                    <button type="button" onclick="confirmDeleteUser()" class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Sí, eliminar
                    </button>
                    <button type="button" onclick="closeDeleteUserModal()" class="py-2.5 px-5 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700 transition-colors duration-200">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Variable global para almacenar el usuario a eliminar
let userToDelete = null;

// Función para mostrar el modal de eliminación
function showDeleteUserModal(user) {
    
    if (!user || !user.id) {
        console.error('Usuario inválido:', user);
        showNotificationModal('Error', 'Datos de usuario inválidos', 'error');
        return;
    }
    
    userToDelete = user;
    
    // Llenar la información del usuario
    document.getElementById('delete-user-name').textContent = `${user.nombre} ${user.apellido}`;
    document.getElementById('delete-user-email').textContent = user.email;
    
    // Mostrar rol
    const roleText = user.role ? 
        (user.role.nombre.charAt(0).toUpperCase() + user.role.nombre.slice(1)) : 
        'Sin rol asignado';
    document.getElementById('delete-user-role').textContent = `Rol: ${roleText}`;
    
    // Mostrar el modal
    const modal = document.getElementById('delete-user-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    // Prevenir scroll del body
    document.body.style.overflow = 'hidden';
}

// Función para cerrar el modal
function closeDeleteUserModal() {
    const modal = document.getElementById('delete-user-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    
    // Restaurar scroll del body
    document.body.style.overflow = 'auto';
    
    // Limpiar variable
    userToDelete = null;
}

// Función para confirmar la eliminación
async function confirmDeleteUser() {
    if (!userToDelete) {
        console.error('No hay usuario para eliminar');
        return;
    }
    
    // Guardar el usuario antes de cerrar el modal
    const userToDeleteCopy = { ...userToDelete };
    
    // Cerrar el modal
    closeDeleteUserModal();
    
    // Buscar la instancia de la tabla de usuarios
    const tableElement = document.querySelector('[x-data*="systemUsersTable"]');
    if (tableElement && typeof Alpine !== 'undefined') {
        try {
            const tableInstance = Alpine.$data(tableElement);
            if (tableInstance && typeof tableInstance.performDelete === 'function') {
                // Usar la función de la tabla para mantener consistencia
                await tableInstance.performDelete(userToDeleteCopy);
            } else {
                // Fallback si no se encuentra la instancia
                await performDeleteUserDirectly(userToDeleteCopy);
            }
        } catch (error) {
            console.error('Error al obtener instancia de la tabla:', error);
            await performDeleteUserDirectly(userToDeleteCopy);
        }
    } else {
        // Fallback si Alpine.js no está disponible
        await performDeleteUserDirectly(userToDeleteCopy);
    }
}

// Función de fallback para eliminar directamente
async function performDeleteUserDirectly(user) {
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

// Cerrar modal con Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeDeleteUserModal();
    }
});

// Cerrar modal al hacer clic en el backdrop
document.getElementById('delete-user-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteUserModal();
    }
});
</script>
