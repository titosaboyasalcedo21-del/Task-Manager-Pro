<template>
  <div
    @click="$emit('open', project)"
    class="group relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6 cursor-pointer hover:shadow-xl hover:shadow-emerald-500/10 hover:-translate-y-1 transition-all duration-300"
  >
    <!-- Background Gradient Subtil -->
    <div 
      class="absolute top-0 right-0 w-32 h-32 opacity-[0.03] pointer-events-none group-hover:opacity-[0.07] transition-opacity"
      :style="{ background: `radial-gradient(circle, ${project.color} 0%, transparent 70%)` }"
    ></div>

    <div class="flex items-start justify-between mb-4">
      <div 
        class="w-10 h-10 rounded-xl flex items-center justify-center text-white shadow-lg shadow-current/20"
        :style="{ background: project.color }"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
        </svg>
      </div>
      
      <div class="flex gap-1">
        <button @click.stop="$emit('edit', project)" class="p-2 text-gray-400 hover:text-emerald-500 hover:bg-emerald-50 dark:hover:bg-emerald-500/10 rounded-lg transition-colors">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
          </svg>
        </button>
        <button @click.stop="$emit('delete', project)" class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg transition-colors">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
          </svg>
        </button>
      </div>
    </div>

    <h3 class="font-semibold text-gray-900 dark:text-gray-100 text-lg mb-1 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">
      {{ project.name }}
    </h3>
    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6 line-clamp-2 leading-relaxed">
      {{ project.description || 'Sin descripción' }}
    </p>

    <div class="space-y-3">
      <div class="flex justify-between items-end">
        <span class="text-xs font-medium text-gray-400 uppercase tracking-wider">Progreso</span>
        <span class="text-sm font-bold" :style="{ color: project.color }">{{ project.progress }}%</span>
      </div>
      <div class="h-2 bg-gray-100 dark:bg-gray-700/50 rounded-full overflow-hidden">
        <div 
          class="h-full rounded-full transition-all duration-1000 ease-out" 
          :style="{ width: project.progress + '%', background: project.color }"
        ></div>
      </div>
      <div class="flex items-center gap-2 text-xs text-gray-400">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        {{ project.tasks_count }} tareas totales
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({ project: Object })
defineEmits(['open', 'edit', 'delete'])
</script>
