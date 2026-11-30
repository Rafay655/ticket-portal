@php
  $firebaseWeb = config('services.firebase.web', []);
  $firebaseConfigJson = json_encode([
    'apiKey' => $firebaseWeb['api_key'] ?? '',
    'authDomain' => $firebaseWeb['auth_domain'] ?? '',
    'projectId' => $firebaseWeb['project_id'] ?? '',
    'storageBucket' => $firebaseWeb['storage_bucket'] ?? '',
    'messagingSenderId' => $firebaseWeb['messaging_sender_id'] ?? '',
    'appId' => $firebaseWeb['app_id'] ?? '',
    'measurementId' => $firebaseWeb['measurement_id'] ?? '',
  ], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
@endphp
@if(auth()->check() && !empty($firebaseWeb['vapid_key']) && !empty($firebaseWeb['api_key']) && !empty($firebaseWeb['app_id']))
  <script src="https://www.gstatic.com/firebasejs/10.13.2/firebase-app-compat.js"></script>
  <script src="https://www.gstatic.com/firebasejs/10.13.2/firebase-messaging-compat.js"></script>
  <script>
    (() => {
      const firebaseConfig = {!! $firebaseConfigJson !!};
      const vapidKey = {!! json_encode($firebaseWeb['vapid_key'] ?? '') !!};
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

      const startWebPush = async () => {
        if (!('serviceWorker' in navigator) || !('Notification' in window)) return;
        if (!window.isSecureContext) return;

        let permission = Notification.permission;
        if (permission === 'default') {
          permission = await Notification.requestPermission();
        }
        if (permission !== 'granted') return;

        const registration = await navigator.serviceWorker.register('{{ route('firebase.messaging.sw') }}');
        const messaging = firebase.messaging();
        const token = await messaging.getToken({ vapidKey, serviceWorkerRegistration: registration });
        if (!token || !csrf) return;

        const response = await fetch('{{ route('notifications.web-token') }}', {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrf,
            'X-Requested-With': 'XMLHttpRequest',
          },
          body: JSON.stringify({ token, platform: 'web', device_name: 'web' }),
        });
        if (!response.ok) {
          throw new Error(`Web token registration failed (${response.status})`);
        }
        console.info('Firebase web notification token registered.');
      };

      try {
        if (!firebase.apps.length) firebase.initializeApp(firebaseConfig);
        if (Notification.permission === 'granted') {
          startWebPush().catch((error) => console.warn('Web push registration skipped:', error));
        } else if (Notification.permission === 'default') {
          // Permission prompts must be tied to a user gesture in some browsers.
          window.addEventListener('pointerdown', () => {
            startWebPush().catch((error) => console.warn('Web push registration skipped:', error));
          }, { once: true, capture: true });
        }
      } catch (error) {
        console.warn('Web push configuration is invalid:', error);
      }
    })();
  </script>
@endif
