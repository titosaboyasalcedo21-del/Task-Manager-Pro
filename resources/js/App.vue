<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors">
    <AppNav v-if="auth.isLoggedIn" />
    <main :class="auth.isLoggedIn ? 'max-w-7xl mx-auto px-4 py-6' : ''">
      <RouterView />
    </main>
  </div>
</template>

<script setup>
import { RouterView }    from 'vue-router'
import { useAuthStore }  from '@/stores/auth'
import { useThemeStore } from '@/stores/theme'
import AppNav            from '@/components/AppNav.vue'

const auth  = useAuthStore()
const theme = useThemeStore() // inicializa el watcher de dark mode antes del primer render
</script>
