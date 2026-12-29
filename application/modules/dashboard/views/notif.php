<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Push Notification with CodeIgniter</title>
</head>

<body>
    <h1>Contoh Notifikasi Push dengan CodeIgniter</h1>
    <button onclick="sendNotification()">Kirim Notifikasi</button>

    <script>
        // Definisikan URL sw.js menggunakan PHP
        const serviceWorkerURL = "<?php echo base_url('/assets/sw.js'); ?>";

        // Memeriksa apakah browser mendukung Notification API dan Service Worker
        if ('Notification' in window && 'serviceWorker' in navigator) {
            // Meminta izin untuk menampilkan notifikasi
            Notification.requestPermission().then(permission => {
                if (permission === 'granted') {
                    // Mendaftarkan Service Worker dengan site_url path
                    navigator.serviceWorker.register(serviceWorkerURL).then(registration => {
                        console.log('Service Worker terdaftar:', registration);
                    }).catch(error => {
                        console.error('Pendaftaran Service Worker gagal:', error);
                    });
                } else {
                    alert('Notifikasi tidak diizinkan');
                }
            });
        } else {
            alert('Browser Anda tidak mendukung notifikasi');
        }

        // Fungsi untuk mengirim notifikasi
        function sendNotification() {
            if (Notification.permission === 'granted') {
                fetch("<?php echo site_url('dashboard/dashboard/sendNotification'); ?>")
                    .then(response => response.json())
                    .then(data => {
                        navigator.serviceWorker.ready.then(registration => {
                            registration.showNotification(data.title, {
                                body: data.body,
                                requireInteraction: true, // Opsional, menjaga notifikasi tetap ada
                                vibrate: [200, 100, 200], // Mengaktifkan getaran
                            });
                        });
                    })
                    .catch(error => {
                        console.error('Gagal mengambil data notifikasi:', error);
                    });
            } else {
                alert('Notifikasi tidak diizinkan');
            }
        }
    </script>
</body>

</html>