import axios from 'axios'

// En producción: VITE_API_URL = "https://alm-crm.onrender.com" → baseURL = "https://alm-crm.onrender.com/api"
// En local:      VITE_API_URL no definida → baseURL = "/api" (el proxy de Vite lo redirige)
const baseURL = import.meta.env.VITE_API_URL
  ? `${import.meta.env.VITE_API_URL.replace(/\/$/, '')}/api`
  : '/api'

const api = axios.create({
  baseURL,
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
  withCredentials: true,
})

// Request interceptor: adjunta el token Sanctum desde localStorage
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('alm_token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

// Response interceptor: manejo global de errores 401/403
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      // Token expirado o inválido → limpiar sesión y redirigir al login
      localStorage.removeItem('alm_token')
      window.location.href = '/login'
    }
    if (error.response?.status === 403) {
      // Sin permisos → no redirigir, dejar que el componente maneje el error
      console.warn('Acceso denegado (403)')
    }
    return Promise.reject(error)
  }
)

export default api
