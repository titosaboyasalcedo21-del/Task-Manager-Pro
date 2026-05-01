<template>
  <div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
      <div>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 tracking-tight">Mis proyectos</h1>
        <p class="text-gray-500 dark:text-gray-400 mt-1">Gestiona y organiza tus flujos de trabajo</p>
      </div>
      
      <div class="flex items-center gap-3">
        <div class="hidden sm:flex bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-1 shadow-sm">
          <div class="px-3 py-1.5 text-xs font-medium bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 rounded-lg">
            {{ projects.total }} Proyectos
          </div>
        </div>
        <button 
          @click="openModal()" 
          class="flex items-center gap-2 px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold rounded-xl shadow-lg shadow-emerald-500/25 transition-all active:scale-95"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          Nuevo proyecto
        </button>
      </div>
    </div>

    <!-- Empty State -->
    <div v-if="!projects.loading && !projects.projects.length" class="flex flex-col items-center justify-center py-20 text-center">
      <div class="w-20 h-20 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-4">
        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
        </svg>
      </div>
      <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">No hay proyectos todavía</h3>
      <p class="text-gray-500 dark:text-gray-400 max-w-xs mt-2">Crea tu primer proyecto para empezar a organizar tus tareas de forma profesional.</p>
      <button @click="openModal()" class="mt-6 text-emerald-600 dark:text-emerald-400 font-medium hover:underline flex items-center gap-1">
        Crear ahora <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </button>
    </div>

    <!-- Loading State -->
    <div v-else-if="projects.loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="i in 3" :key="i" class="h-64 bg-gray-100 dark:bg-gray-800 animate-pulse rounded-2xl border border-gray-200 dark:border-gray-700"></div>
    </div>

    <!-- Content -->
    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <ProjectCard
        v-for="p in projects.projects"
        :key="p.id"
        :project="p"
        @open="goToProject"
        @edit="openModal"
        @delete="handleDelete"
      />
    </div>

    <!-- Modal -->
    <ProjectModal
      v-if="showModal"
      :project="editing"
      @save="handleSave"
      @close="showModal = false"
    />
  </div>
</template>

<script setup>
import { ref, onMounted }   from 'vue'
import { useRouter }        from 'vue-router'
import { useProjectsStore } from '@/stores/projects'
import ProjectCard          from '@/components/ProjectCard.vue'
import ProjectModal         from '@/components/ProjectModal.vue'

const router   = useRouter()
const projects = useProjectsStore()
const showModal = ref(false)
const editing   = ref(null)

function openModal(project = null) {
  editing.value  = project
  showModal.value = true
}

function goToProject(project) {
  router.push(`/projects/${project.id}`)
}

async function handleSave(form) {
  if (editing.value) {
    await projects.update(editing.value.id, form)
  } else {
    await projects.create(form)
  }
  showModal.value = false
}

async function handleDelete(project) {
  if (confirm(`¿Eliminar "${project.name}"? Esta acción no se puede deshacer.`)) {
    await projects.remove(project.id)
  }
}

onMounted(() => projects.fetchAll())
</script>
