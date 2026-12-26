import { computed, ref } from 'vue'
import { defineStore } from 'pinia'
import { api } from '@/lib/api'
import { tokenStorage } from '@/lib/tokenStorage'
import type { AuthResponse, Credentials, RegisterPayload, User } from '@/types/auth'

export const useAuthStore = defineStore('auth', () => {
  const user = ref<User | null>(null)
  const token = ref<string | null>(tokenStorage.get())
  const isAuthenticated = computed(() => token.value !== null)

  function setSession(data: AuthResponse) {
    token.value = data.access_token
    user.value = data.user
    tokenStorage.set(data.access_token)
  }

  function clear() {
    token.value = null
    user.value = null
    tokenStorage.clear()
  }

  async function register(payload: RegisterPayload) {
    const { data } = await api.post<AuthResponse>('/auth/register', payload)
    setSession(data)
  }

  async function login(payload: Credentials) {
    const { data } = await api.post<AuthResponse>('/auth/login', payload)
    setSession(data)
  }

  async function fetchMe() {
    const { data } = await api.get<{ data: User }>('/auth/me')
    user.value = data.data
  }

  async function logout() {
    try {
      await api.post('/auth/logout')
    } finally {
      clear()
    }
  }

  return { user, token, isAuthenticated, register, login, fetchMe, logout, clear }
})