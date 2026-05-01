<template>
  <div class="min-h-screen flex items-center justify-center">
    <div class="w-full max-w-sm bg-white rounded-xl border border-gray-200 p-8">
      <!-- Logo -->
      <div class="text-center mb-6">
        <div class="w-10 h-10 bg-emerald-500 rounded-xl flex items-center justify-center mx-auto mb-3">
          <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
            <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM14 11a1 1 0 011 1v1h1a1 1 0 110 2h-1v1a1 1 0 11-2 0v-1h-1a1 1 0 110-2h1v-1a1 1 0 011-1z"/>
          </svg>
        </div>
        <h1 class="text-xl font-medium text-gray-900">Bienvenido</h1>
        <p class="text-sm text-gray-500 mt-1">Inicia sesión en Task Manager Pro</p>
      </div>

      <!-- Errores -->
      <div v-if="auth.error?.email" class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">
        {{ auth.error.email[0] }}
      </div>

      <!-- Formulario -->
      <div class="space-y-4">
        <div>
          <label class="block text-sm text-gray-600 mb-1">Correo electrónico</label>
          <input
            v-model="form.email"
            type="email"
            placeholder="juan@ejemplo.com"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
          />
        </div>
        <div>
          <label class="block text-sm text-gray-600 mb-1">Contraseña</label>
          <input
            v-model="form.password"
            type="password"
            placeholder="••••••••"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
            @keyup.enter="handleLogin"
          />
        </div>
        <button
          @click="handleLogin"
          :disabled="auth.loading"
          class="w-full py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg text-sm font-medium transition disabled:opacity-50"
        >
          {{ auth.loading ? 'Ingresando...' : 'Iniciar sesión' }}
        </button>
      </div>

      <p class="text-center text-sm text-gray-500 mt-5">
        ¿No tienes cuenta?
        <RouterLink to="/register" class="text-emerald-600 font-medium">Regístrate gratis</RouterLink>
      </p>
    </div>
  </div>
</template>

<script setup>
import { reactive } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const auth   = useAuthStore()
const router = useRouter()

const form = reactive({ email: '', password: '' })

async function handleLogin() {
  const ok = await auth.login(form)
  if (ok) router.push('/')
}
</script>
