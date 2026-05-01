<template>
  <div class="flex flex-col items-center justify-center min-h-[70vh] text-center p-6">
    <div class="relative mb-8">
      <div class="text-[12rem] font-black text-gray-100 dark:text-gray-800/50 leading-none select-none">
        404
      </div>
      <div class="absolute inset-0 flex items-center justify-center">
        <div class="w-24 h-24 bg-emerald-500 rounded-3xl rotate-12 flex items-center justify-center shadow-xl shadow-emerald-500/20">
          <svg class="w-12 h-12 text-white -rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
          </svg>
        </div>
      </div>
    </div>
    
    <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-3">Página no encontrada</h1>
    <p class="text-gray-500 dark:text-gray-400 max-w-md mb-8 leading-relaxed">
      Lo sentimos, la página que intentas buscar no existe o ha sido movida. Verifica la URL e inténtalo de nuevo.
    </p>
    
    <div class="flex flex-col sm:flex-row gap-3">
      <RouterLink 
        to="/" 
        class="px-8 py-3 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-2xl shadow-lg shadow-emerald-500/20 transition-all active:scale-95"
      >
        Volver al Panel
      </RouterLink>
      <button 
        @click="$router.go(-1)" 
        class="px-8 py-3 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 font-bold rounded-2xl border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-all active:scale-95"
      >
        Regresar
      </button>
    </div>
  </div>
</template>

<script setup>
// No logic needed
</script>
