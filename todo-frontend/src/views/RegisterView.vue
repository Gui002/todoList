<script setup lang="ts">
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { readApiError } from '@/lib/errors'

const auth = useAuthStore()
const router = useRouter()

const form = reactive({ name: '', email: '', password: '', password_confirmation: '' })
const errors = ref<Record<string, string[]>>({})
const message = ref('')
const loading = ref(false)

async function submit() {
  loading.value = true
  errors.value = {}
  message.value = ''
  try {
    await auth.register(form)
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
    <h1>Criar conta</h1>

    <form @submit.prevent="submit">
      <label>
        Nome
        <input v-model="form.name" type="text" autocomplete="name" required />
        <small v-if="errors.name">{{ errors.name[0] }}</small>
      </label>

      <label>
        Email
        <input v-model="form.email" type="email" autocomplete="email" required />
        <small v-if="errors.email">{{ errors.email[0] }}</small>
      </label>

      <label>
        Palavra-passe
        <input v-model="form.password" type="password" autocomplete="new-password" required />
        <small v-if="errors.password">{{ errors.password[0] }}</small>
      </label>

      <label>
        Confirmar palavra-passe
        <input v-model="form.password_confirmation" type="password" autocomplete="new-password" required />
      </label>

      <p v-if="message" class="error">{{ message }}</p>

      <button type="submit" :disabled="loading">
        {{ loading ? 'A criar...' : 'Criar conta' }}
      </button>
    </form>

    <p>Já tens conta? <RouterLink :to="{ name: 'login' }">Entrar</RouterLink></p>
  </main>
</template>