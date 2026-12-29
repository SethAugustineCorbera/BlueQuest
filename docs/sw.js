const CACHE_NAME = 'blue-quest-v1';
const URLS_TO_CACHE = [
  '/',
  '/offline.html',
  '/images/hero4.jpg',
  '/images/river.png',
  '/images/octu.png',
  '/images/walk.png',
  '/images/deep.png',
  '/images/LogoW/GamesLogo.png',
  '/images/LogoW/TriviaLogo.png',
  '/images/LogoW/PlacesLogo.png',
  // external resources (will be cached when first requested)
  'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap',
  'https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then((cache) => cache.addAll(URLS_TO_CACHE))
      .then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) => Promise.all(
      keys.map((k) => {
        if (k !== CACHE_NAME) return caches.delete(k);
      })
    ))
  );
  self.clients.claim();
});

// A simple cache-first strategy for navigation and static assets, network-first for API calls
self.addEventListener('fetch', (event) => {
  const req = event.request;
  const url = new URL(req.url);

  // Don't try to cache API form submissions (login/register)
  if (req.method !== 'GET') return; // let POSTs go to network

  // If navigation, prefer network but fallback to cache/offline
  if (req.mode === 'navigate') {
    event.respondWith(
      fetch(req).then((res) => {
        // put a copy in the cache
        const copy = res.clone();
        caches.open(CACHE_NAME).then(cache => cache.put(req, copy));
        return res;
      }).catch(() => caches.match(req).then((r) => r || caches.match('/offline.html')))
    );
    return;
  }

  // For same-origin static assets, try cache-first
  event.respondWith(
    caches.match(req).then((cached) => {
      if (cached) return cached;
      return fetch(req).then((res) => {
        // Save a copy for later
        if (res && res.status === 200 && res.type !== 'opaque') {
          const copy = res.clone();
          caches.open(CACHE_NAME).then(cache => cache.put(req, copy));
        }
        return res;
      }).catch(() => {
        // fallback for fonts/styles from Google or CDN if previously cached
        return caches.match(req);
      });
    })
  );
});
