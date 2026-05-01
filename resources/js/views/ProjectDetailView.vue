<template>
  <div>
    <div class="flex items-center justify-between mb-6">
      <div>
        <RouterLink to="/projects" class="text-sm text-gray-400 hover:text-gray-600 mb-1 block">← Proyectos</RouterLink>
        <h1 class="text-xl font-medium text-gray-900 dark:text-gray-100">{{ projects.current?.name }}</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">{{ projects.current?.tasks_count }} tareas · {{ projects.current?.progress }}% completado</p>
      </div>
      <button @click="openTaskModal(null, 'pending')" class="px-4 py-2 bg-emerald-500 text-white text-sm font-medium rounded-lg hover:bg-emerald-600 transition">
        + Nueva tarea
      </button>
    </div>

    <!-- Barra de búsqueda y filtros -->
    <div class="flex gap-3 mb-4">
      <input
        v-model="search"
        type="text"
        placeholder="Buscar tarea..."
        class="flex-1 px-3 py-1.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
      />
      <select v-model="filterPriority" class="px-3 py-1.5 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 rounded-lg text-sm">
        <option value="">Todas las prioridades</option>
        <option value="high">Alta</option>
        <option value="medium">Media</option>
        <option value="low">Baja</option>
      </select>
    </div>

    <!-- Kanban -->
    <div class="grid grid-cols-3 gap-4">
      <KanbanColumn
        v-for="col in columns" :key="col.status"
        :title="col.title"
        :status="col.status"
        :tasks="filteredByStatus(col.status)"
        @add-task="openTaskModal(null, col.status)"
        @edit-task="openTaskModal"
        @delete-task="handleDeleteTask"
        @drop-task="handleDrop"
      />
    </div>

    <!-- Modal tarea -->
    <TaskModal
      v-if="showTaskModal"
      :task="editingTask"
      :default-status="defaultStatus"
      @save="handleSaveTask"
      @close="showTaskModal = false"
    />
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute }         from 'vue-router'
import { useProjectsStore } from '@/stores/projects'
import { useTasksStore }    from '@/stores/tasks'
import KanbanColumn         from '@/components/KanbanColumn.vue'
import TaskModal            from '@/components/TaskModal.vue'

const route    = useRoute()
const projects = useProjectsStore()
const tasks    = useTasksStore()

const showTaskModal = ref(false)
const editingTask   = ref(null)
const defaultStatus = ref('pending')

const search         = ref('')
const filterPriority = ref('')

const filteredByStatus = computed(() => {
  return (status) => tasks.byStatus[status].filter(task => {
    const matchSearch   = !search.value || task.title.toLowerCase().includes(search.value.toLowerCase())
    const matchPriority = !filterPriority.value || task.priority === filterPriority.value
    return matchSearch && matchPriority
  })
})

const columns = [
  { title: 'Pendiente',   status: 'pending' },
  { title: 'En progreso', status: 'in_progress' },
  { title: 'Completado',  status: 'done' },
]

function openTaskModal(task, status = 'pending') {
  editingTask.value   = task
  defaultStatus.value = status
  showTaskModal.value = true
}

async function handleSaveTask(form) {
  if (editingTask.value) {
    await tasks.update(editingTask.value.id, form)
  } else {
    await tasks.create(route.params.id, form)
  }
  showTaskModal.value = false
}

async function handleDeleteTask(task) {
  if (confirm(`¿Eliminar "${task.title}"?`)) {
    await tasks.remove(task.id)
  }
}

async function handleDrop({ taskId, newStatus }) {
  await tasks.updateStatus(taskId, newStatus)
}

onMounted(async () => {
  await projects.fetchOne(route.params.id)
  await tasks.fetchByProject(route.params.id)
})
</script>
