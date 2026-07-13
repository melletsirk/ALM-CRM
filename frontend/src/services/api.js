import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || '/api',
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
