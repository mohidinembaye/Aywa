const CACHE_NAME = 'aywa-pwa-v2';

const CORE_ASSETS = [
  '/manifest.webmanifest',
  '/favicon.svg',
  '/icons.svg',
  '/icons/icon-192.png',
  '/icons/icon-512.png',
];

const EXCLUDED_PREFIXES = [
  '/api/',
  '/sanctum/',
  '/agent/',
  '/admin/',
  '/host/',
  '/tickets/',
];

const STATIC_PREFIXES = ['/css/', '/js/', '/icons/'];
const STATIC_EXACT = ['/icons.svg', '/favicon.svg', '/manifest.webmanifest'];

function isExcluded(pathname) {
  return EXCLUDED_PREFIXES.some((prefix) => pathname.startsWith(prefix));
}

function isStaticAsset(pathname) {
  return (
    STATIC_EXACT.includes(pathname) ||
    STATIC_PREFIXES.some((prefix) => pathname.startsWith(prefix))
  );
}

function offlineResponse() {
  const html = `<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#0F151D">
  <title>Hors ligne · AYWA</title>
  <style>
    body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;background:#0F151D;color:#F8FAFC;font-family:system-ui,-apple-system,sans-serif;text-align:center}
    .card{max-width:400px;width:100%;padding:28px 24px;border-radius:20px;background:#151D27;border:1px solid rgba(255,255,255,.12)}
    h1{margin:0 0 10px;font-size:1.35rem}
    p{margin:0 0 20px;color:#94A3B8;line-height:1.5;font-size:.95rem}
    button{min-height:44px;padding:12px 20px;border:0;border-radius:12px;background:#E17052;color:#fff;font:inherit;font-weight:700;cursor:pointer}
  </style>
</head>
<body>
  <main class="card">
    <h1>Connexion indisponible</h1>
    <p>Vous êtes actuellement hors ligne. Vérifiez votre connexion réseau puis réessayez.</p>
    <button type="button" onclick="window.location.reload()">Réessayer</button>
  </main>
</body>
</html>`;

  return new Response(html, {
    status: 503,
    statusText: 'Service Unavailable',
    headers: { 'Content-Type': 'text/html; charset=utf-8' },
  });
}

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(CORE_ASSETS)).catch(() => {})
  );
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k)))
    )
  );
  self.clients.claim();
});

self.addEventListener('fetch', (event) => {
  if (event.request.method !== 'GET') return;

  const url = new URL(event.request.url);
  if (url.origin !== self.location.origin) return;

  // Network-Only for API, Sanctum, and authenticated/dynamic routes
  if (isExcluded(url.pathname)) {
    if (event.request.mode === 'navigate') {
      event.respondWith(fetch(event.request).catch(() => offlineResponse()));
    }
    return;
  }

  // Network-First for HTML navigations (never serve stale authenticated pages)
  if (event.request.mode === 'navigate') {
    event.respondWith(fetch(event.request).catch(() => offlineResponse()));
    return;
  }

  // Only cache static assets
  if (!isStaticAsset(url.pathname)) {
    return;
  }

  event.respondWith(
    caches.match(event.request).then((cached) => {
      const network = fetch(event.request)
        .then((res) => {
          if (res && res.ok && res.type === 'basic') {
            const copy = res.clone();
            caches.open(CACHE_NAME).then((c) => c.put(event.request, copy)).catch(() => {});
          }
          return res;
        })
        .catch(() => cached);

      return cached || network;
    })
  );
});
