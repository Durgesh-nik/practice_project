import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

const token = localStorage.getItem('access_token');

// Better token validation
const validToken = token && token !== 'null' && token !== 'undefined' && token.trim() !== '' ? token : null;

// Debug logging
console.log('Echo Auth Token:', validToken ? 'Token exists' : 'No valid token found');

const echoinstance = new Echo({
  broadcaster: 'reverb',
  key: import.meta.env.VITE_REVERB_APP_KEY,
  wsHost: import.meta.env.VITE_REVERB_HOST,
  wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,
  wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
  forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
  enabledTransports: ['ws', 'wss'],
  auth: {
    headers: {
      'Authorization': validToken ? `Bearer ${validToken}` : '',
      'Accept': 'application/json',
      'Content-Type': 'application/json',
    },
  },
  authEndpoint: '/api/broadcasting/auth',
  // Add CSRF token if needed
  csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
});

// Add connection event listeners for debugging
echoinstance.connector.pusher.connection.bind('connected', () => {
  console.log('Echo connected successfully');
});

echoinstance.connector.pusher.connection.bind('error', (error) => {
  console.error('Echo connection error:', error);
});

echoinstance.connector.pusher.connection.bind('disconnected', () => {
  console.log('Echo disconnected');
});

// Add authentication event listeners
echoinstance.connector.pusher.connection.bind('message', (message) => {
  console.log('Echo message received:', message);
});

export default echoinstance;
