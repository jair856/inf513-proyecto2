/* AUPFICH - Service Worker para Notificaciones Web Push (Móviles y Computadoras) */
const SW_VERSION = 'aupfich-push-v1';
const DEFAULT_ICON = '/images/logo-aup.png';
const DEFAULT_BADGE = '/images/logo-emblema.png';

self.addEventListener('install', (event) => {
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(self.clients.claim());
});

self.addEventListener('push', (event) => {
  let payload = {
    title: 'AUPFICH',
    body: 'Tienes una nueva notificación en el portal institucional.',
    icon: DEFAULT_ICON,
    badge: DEFAULT_BADGE,
    url: '/dashboard',
    tag: 'aupfich-notif',
    timestamp: Date.now(),
    requireInteraction: false,
  };

  if (event.data) {
    try {
      const parsed = event.data.json();
      if (parsed && typeof parsed === 'object') {
        payload = {
          ...payload,
          ...parsed,
        };
      }
    } catch {
      try {
        const text = event.data.text();
        if (text) {
          payload.body = text;
        }
      } catch {}
    }
  }

  const rawUrl = typeof payload.url === 'string' && payload.url.startsWith('/') && !payload.url.startsWith('//')
    ? payload.url
    : '/dashboard';

  const options = {
    body: payload.body || '',
    icon: payload.icon || DEFAULT_ICON,
    badge: payload.badge || DEFAULT_BADGE,
    tag: payload.tag || 'aupfich-notif',
    renotify: true,
    vibrate: [180, 80, 180],
    timestamp: payload.timestamp || Date.now(),
    requireInteraction: Boolean(payload.requireInteraction),
    data: {
      url: rawUrl,
    },
  };

  event.waitUntil(
    Promise.all([
      self.registration.showNotification(payload.title || 'AUPFICH', options),
      self.clients
        .matchAll({ type: 'window', includeUncontrolled: true })
        .then((clientList) => {
          for (const client of clientList) {
            client.postMessage({
              type: 'AUPFICH_PUSH_RECEIVED',
              payload: {
                title: payload.title,
                body: payload.body,
                url: rawUrl,
              },
            });
          }
        }),
    ])
  );
});

self.addEventListener('notificationclick', (event) => {
  event.notification.close();

  const rawPath = event.notification?.data?.url;
  const relativePath =
    typeof rawPath === 'string' && rawPath.startsWith('/') && !rawPath.startsWith('//')
      ? rawPath
      : '/dashboard';
  const targetUrl = new URL(relativePath, self.location.origin).href;

  event.waitUntil(
    self.clients
      .matchAll({ type: 'window', includeUncontrolled: true })
      .then(async (clientList) => {
        for (const client of clientList) {
          if (client.url.startsWith(self.location.origin) && 'focus' in client) {
            client.postMessage({
              type: 'AUPFICH_NAVIGATE',
              url: relativePath,
            });
            return client.focus();
          }
        }

        if (self.clients.openWindow) {
          return self.clients.openWindow(targetUrl);
        }

        return null;
      })
  );
});

self.addEventListener('pushsubscriptionchange', (event) => {
  event.waitUntil(
    (async () => {
      try {
        const appServerKey = event.oldSubscription?.options?.applicationServerKey;
        if (!appServerKey) return;

        const newSubscription = await self.registration.pushManager.subscribe({
          userVisibleOnly: true,
          applicationServerKey: appServerKey,
        });

        const clientsList = await self.clients.matchAll({
          type: 'window',
          includeUncontrolled: true,
        });

        for (const client of clientsList) {
          client.postMessage({
            type: 'AUPFICH_PUSH_SUB_CHANGED',
            subscription: newSubscription.toJSON(),
          });
        }
      } catch {}
    })()
  );
});
