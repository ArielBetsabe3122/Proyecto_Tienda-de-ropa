// =====================================================
// CONFIGURACION CENTRAL DE AXIOS
// Este archivo crea una "instancia" de axios con la URL
// de tu backend Laravel. Asi todas las llamadas usan la
// misma configuracion sin repetirla en cada componente.
// =====================================================

import axios from 'axios';

// La URL del backend se lee del archivo .env
// (ahi puedes cambiarla cuando tu compañero te pase la suya)
const baseURL = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api';

const api = axios.create({
  baseURL,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
  // Importante para que Laravel Sanctum/sesiones funcionen
  withCredentials: true,
});

// Interceptor: agrega automaticamente el token de autenticacion
// si el usuario ya inicio sesion (lo guardamos en localStorage)
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('auth_token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

// Interceptor de respuesta: si el backend dice que el token expiro,
// borramos los datos del usuario y mandamos al login.
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('auth_token');
      localStorage.removeItem('auth_user');
      // No redirigimos automatico para no romper paginas publicas
    }
    return Promise.reject(error);
  }
);

export default api;
