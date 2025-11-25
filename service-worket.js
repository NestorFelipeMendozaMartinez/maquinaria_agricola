const CACHE_NAME = 'maquinaria-app-v1';
const STATIC_FILES = [
  '/',
  '/index.php',
  '/dashboard.php',
  '/maquinaria/index.php',
  '/assets/css/bootstrap.min.css',
  '/assets/js/app.js',
  '/assets/icons/icon-192.png',
  '/offline.html'
];

// Instalar y cachear
self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME).then(cache => {
      return cache.addAll(STATIC_FILES);
    })
  );
});

// Activar y limpiar caché vieja
self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(keys => {
      return Promise.all(
        keys.filter(key => key !== CACHE_NAME).map(key => caches.delete(key))
      );
    })
  );
});

// Interceptar peticiones (modo offline)
self.addEventListener('fetch', event => {
  event.respondWith(
    caches.match(event.request).then(response => {
      return response || fetch(event.request).catch(() => caches.match('/offline.html'));
    })
  );
});
