<!-- Modal de Notificación -->
<div id="notification-modal" class="fixed inset-0 z-9999999999 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-gray-900/80 transition-opacity" onclick="handleBackdropClick()"></div>
        
        <!-- Modal Panel -->
        <div class="relative transform overflow-hidden rounded-lg bg-white dark:bg-gray-800 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
            <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <!-- Icono de éxito -->
                    <div class="mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-green-500/10 sm:mx-0 sm:size-10">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="size-6 text-green-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 id="modal-title" class="text-base font-semibold text-gray-900 dark:text-white">¡Éxito!</h3>
                        <div class="mt-2">
                            <p id="modal-message" class="text-sm text-gray-600 dark:text-gray-400">La licencia ha sido actualizada correctamente.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700/25 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                <button type="button" onclick="handleNotificationClose()" class="inline-flex w-full justify-center rounded-md bg-green-600 hover:bg-green-700 px-3 py-2 text-sm font-semibold text-white sm:ml-3 sm:w-auto">
                    Entendido
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Variable para controlar si debe recargar la página
    let shouldReloadOnClose = false;

    function showNotificationModal(title, message, type = 'success') {
        const modal = document.getElementById('notification-modal');
        const modalTitle = document.getElementById('modal-title');
        const modalMessage = document.getElementById('modal-message');
        const iconContainer = modal.querySelector('[class*="bg-green-500"]') || modal.querySelector('[class*="bg-red-500"]');
        const icon = modal.querySelector('svg');
        const button = modal.querySelector('button');
        
        // Configurar contenido
        modalTitle.textContent = title;
        modalMessage.textContent = message;
        
        // Detectar si es una notificación de eliminación exitosa
        shouldReloadOnClose = (type === 'success' && message.includes('eliminado correctamente'));
        
        // Configurar colores según el tipo
        if (type === 'success') {
            iconContainer.className = 'mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-green-500/10 sm:mx-0 sm:size-10';
            icon.className = 'size-6 text-green-600';
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />';
            button.className = 'inline-flex w-full justify-center rounded-md bg-green-600 hover:bg-green-700 px-3 py-2 text-sm font-semibold text-white sm:ml-3 sm:w-auto';
            button.textContent = 'Entendido';
        } else if (type === 'error') {
            iconContainer.className = 'mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-red-500/10 sm:mx-0 sm:size-10';
            icon.className = 'size-6 text-red-600';
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />';
            button.className = 'inline-flex w-full justify-center rounded-md bg-red-600 hover:bg-red-700 px-3 py-2 text-sm font-semibold text-white sm:ml-3 sm:w-auto';
            button.textContent = 'Cerrar';
        }
        
        // Mostrar modal
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    
    function closeNotificationModal() {
        const modal = document.getElementById('notification-modal');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
    
    function handleNotificationClose() {
        closeNotificationModal();
        
        // Si es una notificación de eliminación exitosa, recargar la página
        if (shouldReloadOnClose) {
            setTimeout(() => {
                window.location.reload();
            }, 300); // Pequeño delay para que se cierre el modal suavemente
        }
    }
    
    function handleBackdropClick() {
        // Solo permitir cerrar haciendo clic fuera si NO es una notificación de eliminación
        if (!shouldReloadOnClose) {
            closeNotificationModal();
        }
        // Si es una notificación de eliminación, no hacer nada (no cerrar)
    }
    
    // Cerrar con Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            // Solo permitir cerrar con Escape si NO es una notificación de eliminación
            if (!shouldReloadOnClose) {
                closeNotificationModal();
            }
        }
    });
</script>
