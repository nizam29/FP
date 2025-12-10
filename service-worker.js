// /login/service-worker.js
self.addEventListener('push', function (event) {
  let data = { title: 'Notifikasi', body: 'Pesan kosong', icon: '/login/icon-192.png' };
  if (event.data) {
    try {
      data = event.data.json();
    } catch (e) {
      data = { title: 'Notifikasi', body: event.data.text() };
    }
  }

  const title = data.title || 'Notifikasi';
  const options = {
    body: data.body || '',
    icon: data.icon || '/login/icon-192.png',
    data: data.data || {},
    badge: data.badge || '/login/icon-192.png'
  };

  event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener('notificationclick', function (event) {
  event.notification.close();
  let url = '/login/index.php';
  if (event.notification.data && event.notification.data.url) {
    url = event.notification.data.url;
  }
  event.waitUntil(clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (clientList) {
    for (let i = 0; i < clientList.length; i++) {
      const client = clientList[i];
      if (client.url === url && 'focus' in client) return client.focus();
    }
    if (clients.openWindow) return clients.openWindow(url);
  }));
});
