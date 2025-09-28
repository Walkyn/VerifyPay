// PWA Service Worker Registration
if ('serviceWorker' in navigator) {
  console.log('Cargando PWA...');
  
  // Registrar Service Worker
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('/laravel-sw.js')
      .then((registration) => {
        console.log('Service Worker registrado:', registration.scope);
        
        registration.addEventListener('updatefound', () => {
          const newWorker = registration.installing;
          newWorker.addEventListener('statechange', () => {
            if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
              showUpdateAvailable(() => window.location.reload());
            }
          });
        });
      })
      .catch((error) => {
        console.log('Error al registrar Service Worker:', error);
      });
  });
}

// Función para mostrar toast notifications
function showToast(message, duration = 3000) {
  const toast = document.createElement('div');
  toast.className = 'pwa-toast';
  toast.textContent = message;
  
  document.body.appendChild(toast);
  
  setTimeout(() => {
    toast.style.opacity = '0';
    setTimeout(() => toast.remove(), 300);
  }, duration);
}

// Función para mostrar notificación de actualización disponible
function showUpdateAvailable(updateSW) {
  const updateBanner = document.createElement('div');
  updateBanner.innerHTML = `
    <div style="
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      background: #1f2937;
      color: white;
      padding: 1rem;
      text-align: center;
      z-index: 9999;
      box-shadow: 0 2px 10px rgba(0,0,0,0.3);
    ">
      <p style="margin: 0 0 0.5rem 0; font-size: 14px;">
        Nueva versión disponible de Cash App
      </p>
      <button onclick="updateApp()" style="
        background: #3b82f6;
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 4px;
        cursor: pointer;
        margin-right: 0.5rem;
      ">
        Actualizar
      </button>
      <button onclick="this.parentElement.parentElement.remove()" style="
        background: transparent;
        color: white;
        border: 1px solid white;
        padding: 0.5rem 1rem;
        border-radius: 4px;
        cursor: pointer;
      ">
        Después
      </button>
    </div>
  `;
  
  document.body.appendChild(updateBanner);
  
  window.updateApp = () => {
    updateSW();
  };
}

// Detectar si la app está siendo ejecutada como PWA
function isPWA() {
  return window.matchMedia('(display-mode: standalone)').matches ||
         window.navigator.standalone ||
         document.referrer.includes('android-app://');
}

// Añadir clase CSS si es PWA
if (isPWA()) {
  document.documentElement.classList.add('pwa-mode');
}

// Manejar el evento beforeinstallprompt para el banner de instalación
let deferredPrompt;

window.addEventListener('beforeinstallprompt', (e) => {
  // Prevenir que Chrome 67 y anteriores muestren automáticamente el prompt
  e.preventDefault();
  // Guardar el evento para poder dispararlo después
  deferredPrompt = e;
  
  // Mostrar botón de instalación personalizado
  showInstallButton();
});

function showInstallButton() {
  // Solo mostrar si no está ya instalado
  if (!isPWA()) {
    const installButton = document.createElement('div');
    installButton.className = 'pwa-install-button';
    installButton.innerHTML = `
      <button style="
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: #1f2937;
        color: white;
        padding: 12px 20px;
        border-radius: 25px;
        border: none;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        z-index: 9999;
        transition: all 0.3s ease;
        pointer-events: auto;
        will-change: transform;
        transform: translateZ(0);
      " onmouseover="this.style.transform='scale(1.05) translateZ(0)'" onmouseout="this.style.transform='scale(1) translateZ(0)'">
        📱 Instalar App
      </button>
    `;
    
    const button = installButton.querySelector('button');
    button.addEventListener('click', async () => {
      if (deferredPrompt) {
        // Mostrar el prompt de instalación
        deferredPrompt.prompt();
        // Esperar la respuesta del usuario
        const { outcome } = await deferredPrompt.userChoice;
        console.log(`Usuario ${outcome} la instalación`);
        // Limpiar el prompt
        deferredPrompt = null;
        // Remover el botón
        installButton.remove();
      }
    });
    
    // Agregar el botón sin afectar el layout
    document.body.appendChild(installButton);
    
    // Asegurar que no afecte el scroll
    installButton.style.position = 'fixed';
    installButton.style.pointerEvents = 'none';
    button.style.pointerEvents = 'auto';
    
    // Auto-ocultar después de 10 segundos
    setTimeout(() => {
      if (installButton.parentNode) {
        installButton.style.opacity = '0';
        setTimeout(() => installButton.remove(), 300);
      }
    }, 10000);
  }
}

// Manejar el evento de instalación exitosa
window.addEventListener('appinstalled', (evt) => {
  console.log('PWA instalada exitosamente');
});

// Detectar cambios de conectividad
window.addEventListener('online', () => {
  console.log('Conexión restaurada');
  // Opcional: mostrar notificación de conexión restaurada
});

window.addEventListener('offline', () => {
  console.log('Sin conexión - modo offline activado');
  // Opcional: mostrar notificación de modo offline
});

// Función para compartir (Web Share API)
export function shareContent(title, text, url) {
  if (navigator.share) {
    navigator.share({
      title: title,
      text: text,
      url: url,
    })
    .then(() => console.log('Contenido compartido exitosamente'))
    .catch((error) => console.log('Error al compartir:', error));
  } else {
    // Fallback para navegadores que no soportan Web Share API
    if (navigator.clipboard) {
      navigator.clipboard.writeText(url)
        .then(() => alert('Enlace copiado al portapapeles'))
        .catch(() => console.log('Error al copiar al portapapeles'));
    }
  }
}

// Exportar funciones para uso global
window.CashAppPWA = {
  isPWA,
  shareContent,
  showInstallButton
}; 