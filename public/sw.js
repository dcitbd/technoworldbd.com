const CACHE = 'twbd-cache-v1';
self.addEventListener('install', (e) => {
  e.waitUntil(caches.open(CACHE).then(c => c.addAll(['/public/css/app.css', '/public/js/app.js', '/public/images/logo.jpg']).catch(() => {})));
});
self.addEventListener('fetch', (e) => {
  if (e.request.method !== 'GET') return;
  e.respondWith(fetch(e.request).catch(() => caches.match(e.request)));
});
