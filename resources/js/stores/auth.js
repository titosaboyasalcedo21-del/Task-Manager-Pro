import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '@/utils/axios'

export const useAuthStore = defineStore('auth', () => {
  const user  = ref(null)
  const token = ref(localStorage.getItem('token') || null)
  const loading = ref(false)
  const error = ref(null)

  const isLoggedIn = computed(() => !!token.value)

  async function register(form) {
    loading.value = true
    error.value = null
    try {
      const { data } = await api.post('/register', form)
      _setSession(data)
      return true
    } catch (e) {
      error.value = e.response?.data?.errors || { general: ['Error al registrarse'] }
      return false
    } finally {
      loading.value = false
    }
  }

  async function login(credentials) {
    loading.value = true
    error.value = null
    try {
      const { data } = await api.post('/login', credentials)
      _setSession(data)
      return true
    } catch (e) {
      error.value = e.response?.data?.errors || { general: ['Credenciales incorrectas'] }
      return false
    } finally {
      loading.value = false
    }
  }

  async function logout() {
    try {
      await api.post('/logout')
    } finally {
      _clearSession()
    }
  }

  async function fetchUser() {
    if (!token.value) return
    try {
      const { data } = await api.get('/user')
      user.value = data
    } catch {
      _clearSession()
    }
  }

  function _setSession(data) {
    token.value = data.token
    user.value  = data.data
    localStorage.setItem('token', data.token)
  }

  function _clearSession() {
    token.value = null
    user.value  = null
    localStorage.removeItem('token')
  }

  return { user, token, loading, error, isLoggedIn, register, login, logout, fetchUser }
})
