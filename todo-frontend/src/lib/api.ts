import axios from 'axios'
import { tokenStorage } from './tokenStorage'

export const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL,
  headers: { Accept: 'application/json' },
})

// Antes de cada pedido: se houver token, junta o cabeçalho Authorization
api.interceptors.request.use((config) => {
  const token = tokenStorage.get()
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

// Depois de cada resposta: se a API disser 401, o token deixou de valer
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      tokenStorage.clear()
      // mais tarde, aqui, redirecionamos para /login
    }
    return Promise.reject(error)
  },
)