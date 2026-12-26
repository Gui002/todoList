import { isAxiosError } from 'axios'

export interface ApiError {
  message: string
  fields: Record<string, string[]>
}

export function readApiError(e: unknown): ApiError {
  if (isAxiosError(e)) {
    const data = e.response?.data
    return {
      message: data?.message ?? 'Não foi possível contactar o servidor.',
      fields: data?.errors ?? {},
    }
  }
  return { message: 'Ocorreu um erro inesperado.', fields: {} }
}