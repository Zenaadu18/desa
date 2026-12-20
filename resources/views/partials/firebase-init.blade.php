@auth
<script src="https://www.gstatic.com/firebasejs/10.9.0/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/10.9.0/firebase-messaging-compat.js"></script>
<script>
    (function () {
        try {
            if (
                typeof firebase === 'undefined' ||
                !('Notification' in window) ||
                !('serviceWorker' in navigator) ||
                !firebase.messaging ||
                (typeof firebase.messaging.isSupported === 'function' && !firebase.messaging.isSupported())
            ) {
                return;
            }

            const firebaseConfig = {
                apiKey: "AIzaSyDAMUGg-o72j-egvDYd7Oyrqp3nHuAKyQI",
                authDomain: "web-desa-2.firebaseapp.com",
                projectId: "web-desa-2",
                storageBucket: "web-desa-2.firebasestorage.app",
                messagingSenderId: "657616649021",
                appId: "1:657616649021:web:8e482d65d1a8e6fde2e354",
                measurementId: "G-3SYY9V1RKY"
            };

            if (!firebase.apps.length) {
                firebase.initializeApp(firebaseConfig);
            }

            const messaging = firebase.messaging();
        const vapidKey = 'BFpwFu42pMkQ0K0PcXAVvvp6-llb5waQ33fuTr2yuVZt_IIdF0wKoHrcbR3Pw8nAlaAkdZNvLDgnJyF8qSNYx7Y';
        const tokenStorageKey = 'fcm_token_user_{{ Auth::id() }}';
        let swRegistration = null;

        async function initFirebaseMessaging() {
            try {
                swRegistration = await navigator.serviceWorker.register('{{ asset('firebase-messaging-sw.js') }}');
                const permission = await Notification.requestPermission();
                if (permission !== 'granted') {
                    return;
                }

                const currentToken = await messaging.getToken({
                    vapidKey: vapidKey,
                    serviceWorkerRegistration: swRegistration,
                });

                if (currentToken && localStorage.getItem(tokenStorageKey) !== currentToken) {
                    await saveTokenToServer(currentToken);
                }
            } catch (err) {
                console.warn('Firebase messaging init skipped:', err?.message || err);
            }
        }

        async function saveTokenToServer(token) {
            try {
                const response = await fetch('{{ route('save-token') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ token: token })
                });

                if (response.ok) {
                    localStorage.setItem(tokenStorageKey, token);
                }
            } catch (err) {
                console.error('Error saving FCM token to server', err);
            }
        }

        messaging.onMessage((payload) => {
            const title = payload.notification?.title || payload.data?.title || 'Pemberitahuan Baru';
            const body = payload.notification?.body || payload.data?.message || 'Anda memiliki pemberitahuan baru.';
            const targetUrl = payload.data?.url || '/';
            const options = {
                body: body,
                icon: '{{ asset('img/logo/logo.png') }}',
                data: { url: targetUrl }
            };

            if (swRegistration && typeof swRegistration.showNotification === 'function') {
                swRegistration.showNotification(title, options);
            } else if (Notification.permission === 'granted') {
                const notif = new Notification(title, options);
                notif.onclick = () => {
                    window.focus();
                    window.location.href = targetUrl;
                };
            }
        });

            initFirebaseMessaging();
        } catch (err) {
            console.warn('Firebase messaging disabled on this browser:', err?.message || err);
        }
    })();
</script>
@endauth
