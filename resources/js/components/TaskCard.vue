<template>
  <div class="bg-white rounded-lg border border-gray-200 p-3 cursor-grab active:cursor-grabbing hover:border-gray-300 transition">
    <p class="text-sm text-gray-800 mb-2 leading-snug">{{ task.title }}</p>
    <div class="flex items-center justify-between">
      <span :class="priorityClass" class="text-xs px-2 py-0.5 rounded-full font-medium">
        {{ priorityLabel }}
      </span>
      <div class="flex items-center gap-2">
        <span v-if="task.due_date" :class="task.is_overdue ? 'text-red-500' : 'text-gray-400'" class="text-xs">
          {{ formattedDate }}
        </span>
        <button @click.stop="$emit('edit', task)" class="text-gray-300 hover:text-gray-500 transition">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
          </svg>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({ task: Object })
defineEmits(['edit', 'delete'])

const priorityClass = computed(() => ({
  low:    'bg-green-100 text-green-700',
  medium: 'bg-amber-100 text-amber-700',
  high:   'bg-red-100 text-red-700',
}[props.task.priority]))

const priorityLabel = computed(() => ({
  low: 'baja', medium: 'media', high: 'alta',
}[props.task.priority]))

const formattedDate = computed(() => {
  if (!props.task.due_date) return ''
  return new Date(props.task.due_date).toLocaleDateString('es', { month: 'short', day: 'numeric' })
})
</script>
