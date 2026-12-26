<script setup lang="ts">
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { readApiError } from  '@/lib/errors'

const auth = useAuthStore()
const router = useRouter()

const form = reactive({ email: '', password: '' })
const errors = ref<Record<string, string[]>>({})
const message = ref('')
const loading = ref(false)

async function submit() {
  loading.value = true
  errors.value = {}
  message.value = ''
  try {
    await auth.login(form)
    await router.push({ name: 'notes' })
  } catch (e) {
    const err = readApiError(e)
    message.value = err.message
    errors.value = err.fields
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <main class="auth">
    <h1>Entrar</h1>

    <form @submit.prevent="submit">
      <label>
        Email
        <input v-model="form.email" type="email" autocomplete="email" required />
        <small v-if="errors.email">{{ errors.email[0] }}</small>
      </label>

      <label>
        Palavra-passe
        <input v-model="form.password" type="password" autocomplete="current-password" required />
        <small v-if="errors.password">{{ errors.password[0] }}</small>
      </label>

      <p v-if="message" class="error">{{ message }}</p>

      <button type="submit" :disabled="loading">
        {{ loading ? 'A entrar...' : 'Entrar' }}
      </button>
    </form>

    <p>Ainda não tens conta? <RouterLink :to="{ name: 'register' }">Criar conta</RouterLink></p>
  </main>
</template>