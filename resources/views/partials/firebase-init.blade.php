@auth
<script src="https://www.gstatic.com/firebasejs/10.9.0/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/10.9.0/firebase-messaging-compat.js"></script>
<script>
    const firebaseConfig = {
        apiKey: "AIzaSyDAMUGg-o72j-egvDYd7Oyrqp3nHuAKyQI",
        authDomain: "web-desa-2.firebaseapp.com",
        projectId: "web-desa-2",
        storageBucket: "web-desa-2.firebasestorage.app",
        messagingSenderId: "657616649021",
        appId: "1:657616649021:web:8e482d65d1a8e6fde2e354",
        measurementId: "G-3SYY9V1RKY"
    };

    firebase.initializeApp(firebaseConfig);
    const messaging = firebase.messaging();

    function initFirebaseMessaging() {
        Notification.requestPermission().then((permission) => {
            if (permission === 'granted') {
                console.log('Notification permission granted.');
                
                // PENTING: Ganti 'YOUR_VAPID_KEY_HERE' dengan VAPID Key dari Firebase Console -> Project Settings -> Cloud Messaging -> Web Configuration
                messaging.getToken({ vapidKey: 'BFpwFu42pMkQ0K0PcXAVvvp6-llb5waQ33fuTr2yuVZt_IIdF0wKoHrcbR3Pw8nAlaAkdZNvLDgnJyF8qSNYx7Y' }).then((currentToken) => {
                    if (currentToken) {
                        saveTokenToServer(currentToken);
                    } else {
                        console.log('No registration token available. Request permission to generate one.');
                    }
                }).catch((err) => {
                    console.log('An error occurred while retrieving token. ', err);
                });
            } else {
                console.log('Unable to get permission to notify.');
            }
        });
    }

    function saveTokenToServer(token) {
        fetch('/save-token', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ token: token })
        }).then(response => {
            console.log('Token saved on server');
        }).catch(err => {
            console.error('Error saving token to server', err);
        });
    }

    messaging.onMessage((payload) => {
        console.log('Message received. ', payload);
        const title = payload.notification?.title || 'Pemberitahuan Baru';
        const options = {
            body: payload.notification?.body || 'Anda memiliki pesan baru.',
            icon: '/img/logo/logo.png'
        };
        new Notification(title, options);
    });

    initFirebaseMessaging();
</script>
@endauth
