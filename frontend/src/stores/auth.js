import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '@/services/api'
import router from '@/router'

export const useAuthStore = defineStore('auth', () => {
  // ─── Estado ─────────────────────────────────────────────────────
  const user  = ref(null)
  const token = ref(localStorage.getItem('alm_token') || null)
  const loading = ref(false)
  const error   = ref(null)

  // ─── Getters ────────────────────────────────────────────────────
  const isAuthenticated = computed(() => !!token.value && !!user.value)
  const userRole        = computed(() => user.value?.role || null)
  const isGerente       = computed(() => userRole.value === 'gerente')
  const isOperaciones   = computed(() => userRole.value === 'operaciones')
  const isAdministracion= computed(() => userRole.value === 'administracion')

  // ─── Acciones ───────────────────────────────────────────────────

  async function login(credentials) {
    loading.value = true
    error.value   = null
    try {
      const { data } = await api.post('/login', credentials)
      token.value = data.token
      user.value  = data.user
      localStorage.setItem('alm_token', data.token)
      router.push('/dashboard')
    } catch (err) {
      error.value = err.response?.data?.message || 'Credenciales incorrectas.'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function logout() {
    try {
      await api.post('/logout')
    } catch {
      // Si el token ya expiró, igualmente limpiamos
    } finally {
      user.value  = null
      token.value = null
      localStorage.removeItem('alm_token')
      router.push('/login')
    }
  }

  async function fetchMe() {
    if (!token.value) return
    try {
      const { data } = await api.get('/me')
      user.value = data
    } catch {
      // Token inválido → limpiar
      user.value  = null
      token.value = null
      localStorage.removeItem('alm_token')
    }
  }

  return {
    user,
    token,
    loading,
    error,
    isAuthenticated,
    userRole,
    isGerente,
    isOperaciones,
    isAdministracion,
    login,
    logout,
    fetchMe,
  }
})
