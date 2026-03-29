<template>
  <AdminLayout :authUser="authUser" :notifications="notifications">

    <h1 class="text-xl md:text-2xl font-bold text-indigo-700 mb-4">
      Planning du projet : {{ project.titre }}
    </h1>

    <div class="border rounded-lg overflow-auto shadow">

      <!-- HEADER JOURS -->
      <div class="flex bg-gray-100 border-b min-w-[500px]">
        <div class="w-40 md:w-56 p-2 font-semibold text-xs md:text-sm">Tâches</div>
        <div class="flex">
          <div
            v-for="day in days"
            :key="day.toISOString()"
            class="w-[50px] md:w-[70px] text-center text-xs border-r py-2"
          >
            {{ day.getDate() }}/{{ day.getMonth() + 1 }}
          </div>
        </div>
      </div>

      <!-- LIGNES DES TÂCHES -->
      <div
        v-for="task in tasks"
        :key="task.id"
        class="flex border-b h-16 min-w-[500px]"
      >

        <!-- NOM TÂCHE -->
        <div class="w-40 md:w-56 px-2 md:px-3 flex flex-col justify-center text-xs md:text-sm truncate">
          <span class="font-semibold truncate">{{ task.titre }}</span>
          <span class="text-[10px] md:text-xs text-gray-500 truncate">
            {{ userName(task.assigned_to) }}
          </span>
        </div>

        <!-- TIMELINE -->
        <div class="relative flex-1">

          <!-- BARRE PRÉVUE (gris clair) -->
          <div
            class="absolute bg-gray-200 rounded-md h-6 md:h-8"
            :style="plannedBarStyle(task)"
          ></div>

          <!-- BARRE CONSOMMÉE (colorée) -->
          <div
            class="absolute rounded-md h-6 md:h-8 text-white text-[10px] md:text-[12px] px-1 md:px-2 flex items-center justify-center shadow font-semibold truncate"
            :style="usedBarStyle(task)"
          >
            {{ isOverdue(task) ? 'En retard' : statusLabel(task.statut) }}
          </div>

        </div>
      </div>

    </div>
  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { computed } from 'vue'

const props = defineProps({
  project: Object,
  tasks: { type: Array, default: () => [] },
  allUsers: { type: Array, default: () => [] },
  authUser: Object,
  notifications: Array
})

const DAY_WIDTH = 50 // largeur d’un jour (réduit pour mobile)

// Parse une date "YYYY-MM-DD" en objet Date
function parseDate(d) {
  if (!d) return new Date()
  const [y, m, day] = d.split('-')
  return new Date(y, m - 1, day)
}

// Différence de jours (inclus le dernier jour)
function diffDays(start, end) {
  const s = new Date(start)
  const e = new Date(end)
  s.setHours(0,0,0,0)
  e.setHours(0,0,0,0)
  return Math.max(1, Math.round((e - s) / (1000*60*60*24)) + 1)
}

// Nom de l'utilisateur
function userName(userId) {
  if (!userId) return 'Non assigné'
  const u = props.allUsers.find(u => u.id === userId)
  return u ? u.name : 'Non assigné'
}

// Label de statut
function statusLabel(statut) {
  return statut === 'terminee'
    ? 'Terminée'
    : statut === 'en_cours'
    ? 'En cours'
    : statut === 'en_attente'
    ? 'En attente'
    : statut === 'annulee'
    ? 'Annulée'
    : 'À faire'
}

// Vérifie si la tâche est en retard
function isOverdue(task) {
  const today = new Date()
  const end = parseDate(task.date_fin)
  return task.statut !== 'terminee' && end < today
}

// Dates globales du planning
const startDate = computed(() => {
  if (!props.tasks.length) return new Date()
  return new Date(Math.min(...props.tasks.map(t => parseDate(t.date_debut))))
})

const endDate = computed(() => {
  if (!props.tasks.length) return new Date()
  return new Date(Math.max(...props.tasks.map(t => parseDate(t.date_fin))))
})

// Jours affichés
const days = computed(() => {
  const res = []
  const cur = new Date(startDate.value)
  cur.setHours(0,0,0,0)
  const last = new Date(endDate.value)
  last.setHours(0,0,0,0)
  while (cur <= last) {
    res.push(new Date(cur))
    cur.setDate(cur.getDate() + 1)
  }
  return res
})

// Durée prévue (en jours, incluant dernier jour)
function plannedDays(task) {
  const start = parseDate(task.date_debut)
  const end = parseDate(task.date_fin)
  return diffDays(start, end)
}

// Durée consommée (ne dépasse pas la durée prévue)
function usedDays(task) {
  const start = parseDate(task.date_debut)
  let end
  if (task.statut === 'terminee') {
    end = task.updated_at ? new Date(task.updated_at) : new Date()
  } else {
    end = new Date()
  }
  const used = diffDays(start, end)
  return Math.min(plannedDays(task), used)
}

// Style barre prévue (gris clair)
function plannedBarStyle(task) {
  const start = parseDate(task.date_debut)
  return {
    left: diffDays(startDate.value, start) * DAY_WIDTH + 'px',
    width: plannedDays(task) * DAY_WIDTH + 'px',
    top: '50%',
    transform: 'translateY(-50%)'
  }
}

// Style barre consommée (colorée selon statut)
function usedBarStyle(task) {
  const start = parseDate(task.date_debut)
  let color = ''
  if (task.statut === 'annulee') color = '#6b7280'
  else if (isOverdue(task)) color = '#ef4444'
  else
    color =
      task.statut === 'terminee'
        ? '#22c55e'
        : task.statut === 'en_cours'
        ? '#3b82f6'
        : task.statut === 'en_attente'
        ? '#f97316'
        : '#f59e0b'

  return {
    left: diffDays(startDate.value, start) * DAY_WIDTH + 'px',
    width: usedDays(task) * DAY_WIDTH + 'px',
    top: '50%',
    transform: 'translateY(-50%)',
    backgroundColor: color
  }
}
</script>

<style scoped>
/* Scroll horizontal sur mobile */
div.overflow-auto {
  -webkit-overflow-scrolling: touch;
}
</style>
