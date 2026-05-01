<template>
  <div class="max-w-7xl mx-auto">
    <!-- Welcome Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
      <div>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 tracking-tight">
          Buen día, <span class="text-emerald-600 dark:text-emerald-400">{{ auth.user?.name }}</span>
        </h1>
        <p class="text-gray-500 dark:text-gray-400 mt-1 flex items-center gap-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002-2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Hoy es {{ currentDate }} · Tienes {{ overdueCount }} tareas que requieren atención
        </p>
      </div>
      
      <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm flex items-center gap-4">
        <div class="text-right">
          <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Progreso Global</p>
          <p class="text-xl font-black text-gray-900 dark:text-gray-100">{{ donePercent }}%</p>
        </div>
        <ProgressChart :progress="donePercent" color="#10b981" size="60" />
      </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
      <MetricCard 
        label="Proyectos activos" 
        :value="projects.total" 
        badge="Sincronizado" 
        type="info" 
      />
      <MetricCard 
        label="Tareas totales" 
        :value="totalTasks" 
        badge="En progreso" 
        type="info" 
      />
      <MetricCard 
        label="Completadas" 
        :value="doneTasks" 
        :badge="donePercent + '% total'" 
        type="success" 
      />
      <MetricCard 
        label="Vencidas" 
        :value="overdueCount" 
        :badge="overdueCount > 0 ? 'Prioritario' : 'Al día'" 
        :type="overdueCount > 0 ? 'danger' : 'success'" 
      />
    </div>

    <!-- Bottom Section -->
    <div class="grid lg:grid-cols-3 gap-8">
      <!-- Projects Progress -->
      <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-3xl border border-gray-100 dark:border-gray-700 p-8 shadow-sm">
        <div class="flex items-center justify-between mb-8">
          <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Estado de Proyectos</h3>
          <RouterLink to="/projects" class="text-sm font-semibold text-emerald-600 dark:text-emerald-400 hover:underline">Ver todos</RouterLink>
        </div>
        
        <div v-if="projects.loading" class="space-y-6">
          <div v-for="i in 3" :key="i" class="h-12 bg-gray-50 dark:bg-gray-900 animate-pulse rounded-xl"></div>
        </div>
        
        <div v-else class="space-y-6">
          <div v-for="p in projects.projects" :key="p.id" class="group flex items-center gap-5">
            <div class="w-12 h-12 rounded-2xl flex-shrink-0 flex items-center justify-center text-white font-bold shadow-lg shadow-current/10" :style="{ background: p.color || '#10b981' }">
              {{ p.name.charAt(0) }}
            </div>
            
            <div class="flex-1 min-w-0">
              <div class="flex justify-between mb-2">
                <span class="text-sm font-bold text-gray-700 dark:text-gray-200 truncate group-hover:text-emerald-600 transition-colors">{{ p.name }}</span>
                <span class="text-xs font-black text-gray-400">{{ p.progress }}%</span>
              </div>
              <div class="h-2 bg-gray-50 dark:bg-gray-900 rounded-full overflow-hidden">
                <div 
                  class="h-full rounded-full transition-all duration-1000" 
                  :style="{ width: p.progress + '%', background: p.color || '#10b981' }"
                ></div>
              </div>
            </div>
          </div>
          
          <div v-if="!projects.projects.length" class="text-center py-10">
            <p class="text-gray-400 text-sm italic">Comienza creando un proyecto para ver su progreso aquí.</p>
          </div>
        </div>
      </div>

      <!-- Upcoming Tasks -->
      <div class="bg-gray-900 dark:bg-emerald-950/20 rounded-3xl p-8 text-white shadow-xl shadow-emerald-900/20">
        <h3 class="text-lg font-bold mb-6 flex items-center gap-2">
          <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Próximas Tareas
        </h3>
        
        <div class="space-y-4">
          <div 
            v-for="task in allPendingTasks.slice(0, 5)" 
            :key="task.id" 
            class="group bg-white/5 hover:bg-white/10 p-4 rounded-2xl transition-all cursor-pointer border border-white/5"
          >
            <div class="flex items-start gap-3">
              <div class="w-5 h-5 rounded-full border-2 border-emerald-500/50 flex-shrink-0 mt-0.5 group-hover:border-emerald-400 transition-colors"></div>
              <div>
                <p class="text-sm font-medium text-gray-100 group-hover:text-white transition-colors line-clamp-2 mb-2">{{ task.title }}</p>
                <div class="flex items-center gap-2">
                  <span 
                    class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-md"
                    :class="priorityDarkClass(task.priority)"
                  >
                    {{ task.priority }}
                  </span>
                </div>
              </div>
            </div>
          </div>
          
          <div v-if="!allPendingTasks.length" class="text-center py-10 text-emerald-300/50">
            <p class="text-sm italic">¡Todo al día! No tienes tareas pendientes.</p>
          </div>
        </div>
        
        <button class="w-full mt-6 py-3 bg-emerald-500 hover:bg-emerald-400 text-emerald-950 font-bold rounded-2xl transition-all active:scale-95 shadow-lg shadow-emerald-500/20">
          Nueva Tarea
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted } from 'vue'
import { useAuthStore }        from '@/stores/auth'
import { useProjectsStore }    from '@/stores/projects'
import MetricCard              from '@/components/MetricCard.vue'
import ProgressChart           from '@/components/ProgressChart.vue'

const auth     = useAuthStore()
const projects = useProjectsStore()

const currentDate = computed(() => {
  return new Intl.DateTimeFormat('es-ES', { weekday: 'long', day: 'numeric', month: 'long' }).format(new Date())
})

const allTasks        = computed(() => projects.projects.flatMap(p => p.tasks || []))
const totalTasks      = computed(() => allTasks.value.length)
const doneTasks       = computed(() => allTasks.value.filter(t => t.status === 'done').length)
const donePercent     = computed(() => totalTasks.value ? Math.round((doneTasks.value / totalTasks.value) * 100) : 0)
const overdueCount    = computed(() => allTasks.value.filter(t => t.is_overdue).length)
const allPendingTasks = computed(() => allTasks.value.filter(t => t.status === 'pending'))

function priorityDarkClass(p) {
  return {
    high:   'bg-red-500/20 text-red-300',
    medium: 'bg-amber-500/20 text-amber-300',
    low:    'bg-emerald-500/20 text-emerald-300',
  }[p] || 'bg-white/10 text-gray-300'
}

onMounted(() => projects.fetchAll())
</script>
