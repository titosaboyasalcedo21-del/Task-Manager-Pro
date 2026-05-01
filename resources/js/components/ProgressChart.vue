<template>
  <div class="relative w-32 h-32">
    <Doughnut :data="chartData" :options="chartOptions" />
    <div class="absolute inset-0 flex items-center justify-center">
      <span class="text-lg font-medium text-gray-800 dark:text-gray-100">{{ progress }}%</span>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { Doughnut } from 'vue-chartjs'
import { Chart as ChartJS, ArcElement, Tooltip } from 'chart.js'

ChartJS.register(ArcElement, Tooltip)

const props = defineProps({
  progress: { type: Number, default: 0 },
  color:    { type: String, default: '#10b981' },
})

const chartData = computed(() => ({
  datasets: [{
    data: [props.progress, 100 - props.progress],
    backgroundColor: [props.color, '#f3f4f6'],
    borderWidth: 0,
    cutout: '75%',
  }],
}))

const chartOptions = {
  responsive: true,
  maintainAspectRatio: true,
  plugins: { tooltip: { enabled: false } },
}
</script>
