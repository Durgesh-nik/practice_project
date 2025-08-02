import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

// const token = localStorage.getItem('access_token');

// Better token validation
// const validToken = token && token !== 'null' && token !== 'undefined' && token.trim() !== '' ? token : null;

// Debug logging
// console.log('Echo Auth Token:', validToken ? 'Token exists' : 'No valid token found');

export default function createEchoInstance(token) {
  const validToken = token && token.trim() !== '' ? token : null
  console.log('Echo Auth Token:', validToken ? 'Token exists' : 'No valid token found')

  const instance = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST,
    wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,
    wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
    forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
    enabledTransports: ['ws', 'wss'],
    authEndpoint: 'http://127.0.0.1:8000/api/broadcasting/auth',
    auth: {
      headers: {
        'Authorization': `Bearer ${validToken}`,
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
    },
  })

  // Debug logs
  instance.connector.pusher.connection.bind('connected', () => {
    console.log('Echo connected successfully')
  })
  instance.connector.pusher.connection.bind('error', error => {
    console.error('Echo connection error:', error)
  })

  return instance
}
