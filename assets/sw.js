self.addEventListener("push", function (event) {
  let data = {};
  if (event.data) {
    data = event.data.json(); // Mengambil payload dalam format JSON
  }

  const options = {
    body: data.body || "Pesan notifikasi",
    icon: data.icon || "/path/to/default/icon.png", // Ganti dengan path ikon yang sesuai
    vibrate: [200, 100, 200],
    data: {
      url: data.url || "/", // URL yang akan dibuka jika notifikasi diklik
    },
  };

  event.waitUntil(
    self.registration.showNotification(data.title || "Notifikasi", options)
  );
});

self.addEventListener("notificationclick", function (event) {
  event.notification.close();
  event.waitUntil(clients.openWindow(event.notification.data.url));
});
