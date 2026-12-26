<script setup lang="ts">
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const router = useRouter()

async function sair() {
  await auth.logout()
  await router.push({ name: 'login' })
}
</script>

<template>
  <main>
    <h1>As minhas notas</h1>
    <p>Sessão iniciada como <strong>{{ auth.user?.name }}</strong> ({{ auth.user?.email }})</p>
    <button @click="sair">Sair</button>
  </main>
</template>