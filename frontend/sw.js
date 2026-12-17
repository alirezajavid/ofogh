// Only immutable build assets. Never store student URLs, API results or manifests.
const cacheName = 'ofogh-assets-__VERSION__'
const files = new Set(__FILES__.map(file => '/' + file))

self.addEventListener('install', event => {
  event.waitUntil((async () => {
    const cache = await caches.open(cacheName)
    await cache.addAll([...files].map(path => new Request(path, { credentials: 'omit' })))
    await self.skipWaiting()
  })())
})

self.addEventListener('activate', event => {
  event.waitUntil((async () => {
    // Keep the preceding release for tabs finishing a game during deployment.
    const keys = (await caches.keys()).filter(k => k.startsWith('ofogh-assets-') && k < cacheName)
    await Promise.all(keys.sort().slice(0, -1).map(k => caches.delete(k)))
    await self.clients.claim()
  })())
})

self.addEventListener('fetch', event => {
  const request = event.request
  const url = new URL(request.url)
  if (request.method !== 'GET' || url.origin !== self.location.origin) return
  if (request.mode === 'navigate' && url.pathname.startsWith('/play/')) {
    event.respondWith(fetch(request, { cache: 'no-store' }).catch(() =>
      new Response('<!doctype html><html dir="rtl" lang="fa"><meta name="viewport" content="width=device-width"><title>افق</title><body style="text-align:center;padding:15vh 1rem;font:20px/2 sans-serif;background:#f0f6f5">برای بازی به اینترنت وصل شو.<br><button style="font:inherit" onclick="location.reload()">تلاش دوباره</button></body></html>',
        { headers: { 'Content-Type': 'text/html; charset=utf-8', 'Cache-Control': 'no-store' } })))
  } else if (files.has(url.pathname) || /^\/assets\/.+\.(js|css)$/.test(url.pathname)) {
    event.respondWith(caches.match(request).then(hit => hit || fetch(request)))
  }
})
