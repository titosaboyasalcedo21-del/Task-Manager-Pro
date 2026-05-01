import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '@/utils/axios'
import { useToast } from 'vue-toastification'

export const useTasksStore = defineStore('tasks', () => {
  const toast   = useToast()
  const tasks   = ref([])
  const loading = ref(false)
  const error   = ref(null)

  // Tareas agrupadas por status (para el kanban)
  const byStatus = computed(() => ({
    pending:     tasks.value.filter(t => t.status === 'pending'),
    in_progress: tasks.value.filter(t => t.status === 'in_progress'),
    done:        tasks.value.filter(t => t.status === 'done'),
  }))

  const overdue = computed(() =>
    tasks.value.filter(t => t.is_overdue)
  )

  async function fetchByProject(projectId) {
    loading.value = true
    error.value   = null
    try {
      const { data } = await api.get(`/projects/${projectId}/tasks`)
      tasks.value = data.data
    } catch (e) {
      error.value = e.response?.data?.message || 'Error al cargar tareas'
      toast.error(error.value)
    } finally {
      loading.value = false
    }
  }

  async function create(projectId, form) {
    error.value = null
    try {
      const { data } = await api.post(`/projects/${projectId}/tasks`, form)
      tasks.value.push(data.data)
      toast.success('Tarea creada correctamente')
      return data.data
    } catch (e) {
      error.value = e.response?.data?.message || 'Error al crear la tarea'
      toast.error(error.value)
      return null
    }
  }

  async function update(id, form) {
    error.value = null
    try {
      const { data } = await api.put(`/tasks/${id}`, form)
      const idx = tasks.value.findIndex(t => t.id === id)
      if (idx !== -1) tasks.value[idx] = data.data
      toast.success('Tarea actualizada')
      return data.data
    } catch (e) {
      error.value = e.response?.data?.message || 'Error al actualizar la tarea'
      toast.error(error.value)
      return null
    }
  }

  async function updateStatus(id, status) {
    error.value = null
    try {
      const { data } = await api.patch(`/tasks/${id}/status`, { status })
      const idx = tasks.value.findIndex(t => t.id === id)
      if (idx !== -1) tasks.value[idx] = data.data
      // Recargar el proyecto actual para actualizar su progreso
      return data.data
    } catch (e) {
      error.value = e.response?.data?.message || 'Error al mover la tarea'
      toast.error(error.value)
      return null
    }
  }

  async function remove(id) {
    error.value = null
    try {
      await api.delete(`/tasks/${id}`)
      tasks.value = tasks.value.filter(t => t.id !== id)
      toast.info('Tarea eliminada')
    } catch (e) {
      error.value = e.response?.data?.message || 'Error al eliminar la tarea'
      toast.error(error.value)
    }
  }

  // Limpiar al salir del proyecto
  function clear() {
    tasks.value = []
  }

  return { tasks, loading, byStatus, overdue, error, fetchByProject, create, update, updateStatus, remove, clear }
})
