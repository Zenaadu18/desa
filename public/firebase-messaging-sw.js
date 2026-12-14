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

messaging.onBackgroundMessage(function(payload) {
  console.log('[firebase-messaging-sw.js] Received background message ', payload);
  const notificationTitle = payload.notification.title;
  const notificationOptions = {
    body: payload.notification.body,
    icon: '/img/logo/logo.png', // Ganti dengan path logo Anda jika berbeda
    data: payload.data,
  };

  self.registration.showNotification(notificationTitle, notificationOptions);
});
