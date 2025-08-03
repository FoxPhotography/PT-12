const CACHE_NAME = 'PT12-cache-v1';

const urlsToCache = [
  '/index.html',
  '/styles.css',
  '/theme.js',
  'https://cdn.glitch.global/641315de-b736-4c10-9921-b7ef77a18ea5/397240113_301020326197169_7111457397789404322_n.png?v=1729593139813'
];

// install
self.addEventListener('install', function(event) {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => {
        return cache.addAll(urlsToCache);
      })
      .catch(err => {
        console.error("❌ Failed to cache files during install:", err);
      })
  );
});

// fetch
self.addEventListener('fetch', function(event) {
  event.respondWith(
    caches.match(event.request)
      .then(response => response || fetch(event.request))
  );
});
