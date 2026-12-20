importScripts('https://www.gstatic.com/firebasejs/10.9.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/10.9.0/firebase-messaging-compat.js');

// Konfigurasi Firebase dari pengguna
const firebaseConfig = {
    apiKey: "AIzaSyDAMUGg-o72j-egvDYd7Oyrqp3nHuAKyQI",
    authDomain: "web-desa-2.firebaseapp.com",
    projectId: "web-desa-2",
    storageBucket: "web-desa-2.firebasestorage.app",
    messagingSenderId: "657616649021",
    appId: "1:657616649021:web:8e482d65d1a8e6fde2e354",
    measurementId: "G-3SYY9V1RKY"
};

// Initialize Firebase
firebase.initializeApp(firebaseConfig);

// Initialize Firebase Messaging
const messaging = firebase.messaging();

messaging.onBackgroundMessage(function (payload) {
    // Jika payload sudah memiliki blok `notification`, FCM SDK menampilkan notifikasi otomatis.
    if (payload.notification) {
        return;
    }

    const title = payload.data?.title || 'Pemberitahuan Baru';
    const options = {
        body: payload.data?.message || payload.data?.body || 'Anda memiliki pemberitahuan baru.',
        icon: '/img/logo/logo.png',
        data: payload.data || {},
    };

    return self.registration.showNotification(title, options);
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();
    const targetUrl = event.notification.data?.url || '/';

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (clientList) {
            for (const client of clientList) {
                if (client.url === targetUrl && 'focus' in client) {
                    return client.focus();
                }
            }
            if (clients.openWindow) {
                return clients.openWindow(targetUrl);
            }
        })
    );
});
