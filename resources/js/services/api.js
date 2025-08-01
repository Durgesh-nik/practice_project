import axios from 'axios';

const api = axios.create({
  baseURL: 'http://localhost:8000/api/admin/', // adjust to your Laravel API URL
  headers: {
    Accept: 'application/json',
    Authorization: `Bearer ${localStorage.getItem('access_token')}`,
  },
});

// Add token from localStorage if available
api.interceptors.request.use(config => {
  const token = localStorage.getItem('auth_token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

export default api;
