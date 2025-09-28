// Service Worker para Laravel
const CACHE_NAME = 'verifypay-app-v1';
const STATIC_CACHE = 'verifypay-static-v1';
const DYNAMIC_CACHE = 'verifypay-dynamic-v1';

// Archivos estáticos para cachear
const STATIC_FILES = [
  '/',
  '/manifest.json',
  '/images/logo/sidebar-logo-dark.png',
  '/images/logo/sidebar-logo-white.png'
];


// Función para filtrar requests válidos
function isValidRequest(request) {
  const url = request.url;
  
  // Ignorar extensiones del navegador
  if (url.startsWith('chrome-extension://') || 
      url.startsWith('moz-extension://') ||
      url.startsWith('safari-extension://')) {
    return false;
  }
  
  // Ignorar esquemas no HTTP
  if (!url.startsWith('http://') && !url.startsWith('https://')) {
    return false;
  }
  
  return true;
}

// Instalar Service Worker
self.addEventListener('install', (event) => {
  console.log('Service Worker instalando...');
  event.waitUntil(
    caches.open(STATIC_CACHE)
      .then((cache) => {
        console.log('Cacheando archivos estáticos...');
        return cache.addAll(STATIC_FILES);
      })
      .then(() => {
        console.log('Service Worker instalado');
        return self.skipWaiting();
      })
  );
});

// Activar Service Worker
self.addEventListener('activate', (event) => {
  console.log('Service Worker activando...');
  event.waitUntil(
    caches.keys().then((cacheNames) => {
      return Promise.all(
        cacheNames.map((cacheName) => {
          if (cacheName !== STATIC_CACHE && cacheName !== DYNAMIC_CACHE) {
            console.log('Eliminando cache antiguo:', cacheName);
            return caches.delete(cacheName);
          }
        })
      );
    }).then(() => {
      console.log('Service Worker activado');
      return self.clients.claim();
    })
  );
});

// Interceptar requests
self.addEventListener('fetch', (event) => {
  if (!isValidRequest(event.request)) {
    return;
  }

  const request = event.request;
  const url = new URL(request.url);

  // Estrategia para archivos estáticos (CSS, JS, imágenes)
  if (request.destination === 'style' || 
      request.destination === 'script' || 
      request.destination === 'image' ||
      url.pathname.includes('/build/') ||
      url.pathname.includes('/images/')) {
    
    event.respondWith(
      caches.match(request)
        .then((response) => {
          if (response) {
            return response;
          }
          return fetch(request).then((response) => {
            if (response.status === 200) {
              const responseClone = response.clone();
              caches.open(STATIC_CACHE).then((cache) => {
                cache.put(request, responseClone);
              });
            }
            return response;
          });
        })
    );
  }
  // Estrategia para páginas HTML (solo red, no cache)
  else if (request.destination === 'document') {
    event.respondWith(
      fetch(request).catch(() => {
        return caches.match('/');
      })
    );
  }
  // Estrategia para API calls
  else if (url.pathname.startsWith('/api/')) {
    event.respondWith(
      fetch(request).catch(() => {
        return new Response(JSON.stringify({ error: 'Sin conexión' }), {
          status: 503,
          headers: { 'Content-Type': 'application/json' }
        });
      })
    );
  }
});

// Manejar errores globalmente
self.addEventListener('error', (event) => {
  console.log('Service Worker error:', event.error);
});

self.addEventListener('unhandledrejection', (event) => {
  console.log('Service Worker unhandled rejection:', event.reason);
  event.preventDefault();
}); 