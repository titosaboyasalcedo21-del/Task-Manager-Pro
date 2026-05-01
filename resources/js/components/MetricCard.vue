<template>
  <div class="group bg-white dark:bg-gray-800 rounded-2xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-md transition-all duration-300">
    <div class="flex items-center justify-between mb-3">
      <div 
        class="p-2.5 rounded-xl bg-opacity-10 dark:bg-opacity-20"
        :class="iconBgClass"
      >
        <component :is="icon" class="w-5 h-5" :class="iconTextClass" />
      </div>
      <span v-if="badge" :class="badgeClass" class="text-[10px] uppercase tracking-wider px-2 py-0.5 rounded-full font-bold">
        {{ badge }}
      </span>
    </div>
    
    <div>
      <p class="text-sm font-medium text-gray-400 dark:text-gray-500 mb-1">{{ label }}</p>
      <p class="text-2xl font-bold text-gray-900 dark:text-gray-100 tabular-nums">
        {{ value }}
      </p>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { 
  BriefcaseIcon, 
  CheckCircleIcon, 
  ExclamationCircleIcon, 
  ListBulletIcon 
} from '@heroicons/vue/24/outline'

const props = defineProps({
  label: String,
  value: [String, Number],
  badge: String,
  type: { type: String, default: 'info' }, // 'success' | 'warning' | 'danger' | 'info'
})

// Mapear iconos según el tipo
const icon = computed(() => {
  if (props.type === 'success') return CheckCircleIcon
  if (props.type === 'danger')  return ExclamationCircleIcon
  if (props.type === 'info' && props.label.toLowerCase().includes('proyecto')) return BriefcaseIcon
  return ListBulletIcon
})

const iconBgClass = computed(() => ({
  'bg-emerald-500 text-emerald-600': props.type === 'success',
  'bg-amber-500 text-amber-600':     props.type === 'warning',
  'bg-red-500 text-red-600':         props.type === 'danger',
  'bg-blue-500 text-blue-600':       props.type === 'info',
}))

const iconTextClass = computed(() => ({
  'text-emerald-600 dark:text-emerald-400': props.type === 'success',
  'text-amber-600 dark:text-amber-400':     props.type === 'warning',
  'text-red-600 dark:text-red-400':         props.type === 'danger',
  'text-blue-600 dark:text-blue-400':       props.type === 'info',
}))

const badgeClass = computed(() => ({
  'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400': props.type === 'success',
  'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400':     props.type === 'warning',
  'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400':         props.type === 'danger',
  'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400':       props.type === 'info',
}))
</script>
