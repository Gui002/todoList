export interface User {
  id: number
  name: string
  email: string
}

export interface AuthResponse {
  token_type: string
  access_token: string
  user: User
}

export interface Credentials {
  email: string
  password: string
}

export interface RegisterPayload extends Credentials {
  name: string
  password_confirmation: string
}

