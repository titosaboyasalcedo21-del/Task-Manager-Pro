<template>
  <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-3 min-h-[400px]">
    <div class="flex items-center gap-2 mb-3">
      <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">{{ title }}</span>
      <span class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-xs text-gray-500 dark:text-gray-400 px-2 py-0.5 rounded-full">{{ tasks.length }}</span>
    </div>

    <draggable
      :list="localTasks"
      group="tasks"
      item-key="id"
      ghost-class="opacity-30"
      drag-class="rotate-1 scale-105"
      @change="onChange"
      class="space-y-2 min-h-[200px]"
    >
      <template #item="{ element }">
        <TaskCard
          :task="element"
          @edit="$emit('edit-task', element)"
          @delete="$emit('delete-task', element)"
        />
      </template>
    </draggable>

    <button
      @click="$emit('add-task')"
      class="w-full mt-2 py-2 text-sm text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 hover:bg-white dark:hover:bg-gray-700 rounded-lg transition flex items-center justify-center gap-1"
    >
      + Agregar tarea
    </button>
  </div>
</template>

<script setup>
import { ref, watch }   from 'vue'
import draggable        from 'vuedraggable'
import TaskCard         from '@/components/TaskCard.vue'

const props = defineProps({
  title:  String,
  status: String,
  tasks:  { type: Array, default: () => [] },
})

const emit = defineEmits(['add-task', 'edit-task', 'delete-task', 'drop-task'])

const localTasks = ref([...props.tasks])
watch(() => props.tasks, val => { localTasks.value = [...val] })

function onChange(event) {
  if (event.added) {
    emit('drop-task', {
      taskId:    event.added.element.id,
      newStatus: props.status,
    })
  }
}
</script>
