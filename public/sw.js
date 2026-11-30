/*
 * Service worker do Tem em Jarinu.
 *
 * - Páginas públicas: rede primeiro; sem internet, a última versão vista ou /offline.
 * - CSS/JS do build, ícones e fotos: cache primeiro (os arquivos do build têm hash no nome).
 * - Admin, conta, login e qualquer envio de formulário nunca passam pelo cache.
 *
 * Mude VERSION quando alterar este arquivo para descartar os caches antigos.
 */
const VERSION = 'tem-v1';
const STATIC_CACHE = `${VERSION}-static`;
const PAGES_CACHE = `${VERSION}-pages`;
const MAX_PAGES = 40;

const PRECACHE = ['/offline', '/favicon.svg', '/icon-192.png', '/site.webmanifest'];

const PRIVATE_PATHS = [
    '/admin',
    '/dashboard',
    '/profile',
    '/login',
    '/logout',
    '/register',
    '/verify-email',
    '/email',
    '/forgot-password',
    '/reset-password',
    '/confirm-password',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(STATIC_CACHE).then((cache) => cache.addAll(PRECACHE)).then(() => self.skipWaiting()),
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches
            .keys()
            .then((keys) => Promise.all(keys.filter((key) => !key.startsWith(VERSION)).map((key) => caches.delete(key))))
            .then(() => self.clients.claim()),
    );
});

function isPrivate(pathname) {
    return PRIVATE_PATHS.some((path) => pathname === path || pathname.startsWith(`${path}/`));
}

function isStaticAsset(pathname) {
    return pathname.startsWith('/build/') || pathname.startsWith('/storage/') || /\.(?:png|jpe?g|webp|gif|svg|ico|woff2?)$/i.test(pathname);
}

async function trimCache(name, max) {
    const cache = await caches.open(name);
    const keys = await cache.keys();
    await Promise.all(keys.slice(0, Math.max(0, keys.length - max)).map((key) => cache.delete(key)));
}

async function cacheFirst(request) {
    const cached = await caches.match(request);
    if (cached) {
        return cached;
    }

    const response = await fetch(request);
    if (response.ok && response.type === 'basic') {
        const cache = await caches.open(STATIC_CACHE);
        cache.put(request, response.clone());
    }

    return response;
}

async function networkFirstPage(request) {
    try {
        const response = await fetch(request);
        if (response.ok && response.type === 'basic' && !response.redirected) {
            const cache = await caches.open(PAGES_CACHE);
            await cache.put(request, response.clone());
            trimCache(PAGES_CACHE, MAX_PAGES);
        }

        return response;
    } catch (error) {
        return (await caches.match(request)) || (await caches.match('/offline'));
    }
}

self.addEventListener('fetch', (event) => {
    const { request } = event;

    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);
    if (url.origin !== self.location.origin || isPrivate(url.pathname)) {
        return;
    }

    if (isStaticAsset(url.pathname)) {
        event.respondWith(cacheFirst(request));

        return;
    }

    if (request.mode === 'navigate') {
        event.respondWith(networkFirstPage(request));
    }
});
