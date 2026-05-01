import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '@/utils/axios'
import { useToast } from 'vue-toastification'

export const useProjectsStore = defineStore('projects', () => {
  const toast    = useToast()
  const projects = ref([])
  const loading  = ref(false)
  const current  = ref(null)
  const error    = ref(null)

  const total = computed(() => projects.value.length)

  async function fetchAll() {
    loading.value = true
    error.value   = null
    try {
      const { data } = await api.get('/projects')
      projects.value = data.data
    } catch (e) {
      error.value = e.response?.data?.message || 'Error al cargar proyectos'
      toast.error(error.value)
    } finally {
      loading.value = false
    }
  }

  async function fetchOne(id) {
    loading.value = true
    error.value   = null
    try {
      const { data } = await api.get(`/projects/${id}`)
      current.value = data.data
      // Sincronizar en la lista global también
      const idx = projects.value.findIndex(p => p.id === data.data.id)
      if (idx !== -1) projects.value[idx] = data.data
    } catch (e) {
      error.value = e.response?.data?.message || 'Error al cargar el proyecto'
      toast.error(error.value)
    } finally {
      loading.value = false
    }
  }

  async function create(form) {
    error.value = null
    try {
      const { data } = await api.post('/projects', form)
      projects.value.unshift(data.data)
      toast.success('Proyecto creado correctamente')
      return data.data
    } catch (e) {
      error.value = e.response?.data?.message || 'Error al crear el proyecto'
      toast.error(error.value)
      return null
    }
  }

  async function update(id, form) {
    error.value = null
    try {
      const { data } = await api.put(`/projects/${id}`, form)
      const idx = projects.value.findIndex(p => p.id === id)
      if (idx !== -1) projects.value[idx] = data.data
      if (current.value?.id === id) current.value = data.data
      toast.success('Proyecto actualizado')
      return data.data
    } catch (e) {
      error.value = e.response?.data?.message || 'Error al actualizar el proyecto'
      toast.error(error.value)
      return null
    }
  }

  async function remove(id) {
    error.value = null
    try {
      await api.delete(`/projects/${id}`)
      projects.value = projects.value.filter(p => p.id !== id)
      if (current.value?.id === id) current.value = null
      toast.info('Proyecto eliminado')
    } catch (e) {
      error.value = e.response?.data?.message || 'Error al eliminar el proyecto'
      toast.error(error.value)
    }
  }

  return { projects, loading, current, total, error, fetchAll, fetchOne, create, update, remove }
})
