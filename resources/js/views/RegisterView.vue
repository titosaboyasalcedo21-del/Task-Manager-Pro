<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50 dark:bg-gray-900">
    <div class="w-full max-w-sm bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-8 shadow-sm">
      <!-- Logo -->
      <div class="text-center mb-6">
        <div class="w-10 h-10 bg-emerald-500 rounded-xl flex items-center justify-center mx-auto mb-3">
          <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
            <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM14 11a1 1 0 011 1v1h1a1 1 0 110 2h-1v1a1 1 0 11-2 0v-1h-1a1 1 0 110-2h1v-1a1 1 0 011-1z"/>
          </svg>
        </div>
        <h1 class="text-xl font-medium text-gray-900 dark:text-gray-100">Crear cuenta</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Empieza a gestionar tus proyectos gratis</p>
      </div>

      <!-- Error general -->
      <div v-if="auth.error?.general" class="mb-4 p-3 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-lg text-sm text-red-700 dark:text-red-400">
        {{ auth.error.general[0] }}
      </div>

      <!-- Formulario -->
      <div class="space-y-4">
        <!-- Nombre -->
        <div>
          <label class="block text-sm text-gray-600 dark:text-gray-400 mb-1">Nombre completo</label>
          <input
            v-model="form.name"
            type="text"
            placeholder="Juan García"
            :class="['w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:bg-gray-900 dark:text-gray-100',
              auth.error?.name ? 'border-red-400' : 'border-gray-300 dark:border-gray-600']"
          />
          <p v-if="auth.error?.name" class="text-xs text-red-500 mt-1">{{ auth.error.name[0] }}</p>
        </div>

        <!-- Email -->
        <div>
          <label class="block text-sm text-gray-600 dark:text-gray-400 mb-1">Correo electrónico</label>
          <input
            v-model="form.email"
            type="email"
            placeholder="juan@ejemplo.com"
            :class="['w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:bg-gray-900 dark:text-gray-100',
              auth.error?.email ? 'border-red-400' : 'border-gray-300 dark:border-gray-600']"
          />
          <p v-if="auth.error?.email" class="text-xs text-red-500 mt-1">{{ auth.error.email[0] }}</p>
        </div>

        <!-- Contraseña -->
        <div>
          <label class="block text-sm text-gray-600 dark:text-gray-400 mb-1">Contraseña</label>
          <input
            v-model="form.password"
            type="password"
            placeholder="Mínimo 8 caracteres"
            :class="['w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:bg-gray-900 dark:text-gray-100',
              auth.error?.password ? 'border-red-400' : 'border-gray-300 dark:border-gray-600']"
          />
          <p v-if="auth.error?.password" class="text-xs text-red-500 mt-1">{{ auth.error.password[0] }}</p>
        </div>

        <!-- Confirmar contraseña -->
        <div>
          <label class="block text-sm text-gray-600 dark:text-gray-400 mb-1">Confirmar contraseña</label>
          <input
            v-model="form.password_confirmation"
            type="password"
            placeholder="Repite tu contraseña"
            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:bg-gray-900 dark:text-gray-100"
            @keyup.enter="handleRegister"
          />
        </div>

        <button
          @click="handleRegister"
          :disabled="auth.loading"
          class="w-full py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg text-sm font-medium transition disabled:opacity-50"
        >
          {{ auth.loading ? 'Creando cuenta...' : 'Crear cuenta' }}
        </button>
      </div>

      <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-5">
        ¿Ya tienes cuenta?
        <RouterLink to="/login" class="text-emerald-600 font-medium hover:underline">Inicia sesión</RouterLink>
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

const form = reactive({
  name:                  '',
  email:                 '',
  password:              '',
  password_confirmation: '',
})

async function handleRegister() {
  const ok = await auth.register(form)
  if (ok) router.push('/')
}
</script>
