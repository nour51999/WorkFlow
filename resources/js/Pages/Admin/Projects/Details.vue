<template>
  <AdminLayout :authUser="authUser" :notifications="notifications" :projects="[project]">

    <h1 class="text-2xl md:text-3xl font-bold text-indigo-600 mb-6">
      Détails du projet : {{ project.titre }}
    </h1>

    <div class="p-4 md:p-6 space-y-6">

      <!-- INFOS PROJET -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div v-for="(info, index) in infos" :key="index" class="card">
          <div class="label">{{ info.label }}</div>
          <div class="value">{{ info.value }}</div>
        </div>
      </div>

      <!-- PARTICIPANTS -->
      <div class="card">
        <h2 class="section-title">Participants ({{ participants.length }})</h2>
        <ul class="list-disc ml-6">
          <li v-for="u in participants" :key="u.id">{{ u.name }}</li>
        </ul>
      </div>

      <!-- TEMPS PAR UTILISATEUR -->
      <div class="card overflow-x-auto">
        <h2 class="section-title">Temps total par utilisateur</h2>
        <table class="w-full text-sm border mt-4 min-w-[400px]">
          <thead class="bg-gray-100">
            <tr>
              <th class="th">Utilisateur</th>
              <th class="th">Heures utilisées</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(hours, userId) in timeByUser" :key="userId">
              <td class="td">{{ userName(userId) }}</td>
              <td class="td font-semibold">{{ hours }} h</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- TÂCHES -->
      <div class="card overflow-x-auto">
        <h2 class="section-title">Détails des tâches</h2>
        <table class="w-full text-sm border mt-4 min-w-[700px]">
          <thead class="bg-indigo-100">
            <tr>
              <th class="th">Tâche</th>
              <th class="th">Assigné</th>
              <th class="th">Statut</th>
              <th class="th">Priorité</th>
              <th class="th">Jours consommés</th>
              <th class="th">Jours restants</th>
              <th class="th">Heures</th>
              <th class="th">Progression</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="t in project.taches" :key="t.id">
              <td class="td">{{ t.titre }}</td>
              <td class="td">{{ t.assignee?.name || '-' }}</td>

              <td class="td">
                <span :class="statusBadge(t.statut)">
                  {{ t.statut.replace('_',' ') }}
                </span>
              </td>

              <td class="td">
                <span :class="priorityBadge(t.priorite)">
                  {{ t.priorite }}
                </span>
              </td>

              <td class="td">{{ usedDays(t) }}</td>
              <td class="td">{{ remainingDays(t) }}</td>
              <td class="td">{{ usedHours(t) }} h</td>

              <td class="td w-48">
                <div class="h-3 bg-gray-200 rounded overflow-hidden">
                  <div
                    class="h-full"
                    :class="progressBarColor(t.statut)"
                    :style="{ width: progressPercent(t) + '%' }"
                  ></div>
                </div>
                <div class="text-xs text-right mt-1">
                  {{ progressPercent(t) }} %
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

    </div>
  </AdminLayout>
</template>


<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { computed } from 'vue'

const props = defineProps({
  project: Object,
  authUser: Object,
  notifications: Array
})

/* ===== PROJET ===== */

function formatDate(d) {
  return d ? new Date(d).toLocaleDateString() : '-'
}

const infos = computed(() => [
  { label: 'Début', value: formatDate(props.project.date_debut) },
  { label: 'Fin', value: formatDate(props.project.date_fin) },
])

/* ===== PARTICIPANTS ===== */

const participants = computed(() => {
  const map = new Map()
  props.project.taches.forEach(t => {
    if (t.assignee) map.set(t.assignee.id, t.assignee)
  })
  return [...map.values()]
})

function userName(id) {
  return participants.value.find(u => u.id === Number(id))?.name || '—'
}

/* ===== LOGIQUE MÉTIER TÂCHES ===== */

// Durée prévue
function totalPlannedDays(t) {
  if (!t.created_at || !t.date_fin) return 1
  const start = new Date(t.created_at)
  const end = new Date(t.date_fin)
  const diff = Math.ceil((end - start) / (1000*60*60*24))
  
  return diff <= 0 ? 1 : diff
}

// Jours consommés (selon statut)
function usedDays(t) {
  if (!t.created_at) return 0

  const start = new Date(t.created_at)
  const end = t.statut === 'terminee'
    ? new Date(t.updated_at)
    : new Date()

  const diff = Math.ceil((end - start) / (1000*60*60*24))
  return diff <= 0 ? 1 : diff
}

// Jours restants
function remainingDays(t) {
  const remaining = totalPlannedDays(t) - usedDays(t)
  return remaining > 0 ? remaining : 0
}

// Heures
function usedHours(t) {
  return usedDays(t) * 24
}

// Progression
function progressPercent(t) {
  const total = totalPlannedDays(t)
  return Math.min(100, Math.round((usedDays(t) / total) * 100))
}

/* ===== TEMPS PAR UTILISATEUR ===== */

const timeByUser = computed(() => {
  const res = {}
  props.project.taches.forEach(t => {
    if (!t.assigned_to) return
    res[t.assigned_to] = (res[t.assigned_to] || 0) + usedHours(t)
  })
  return res
})

/* ===== BADGES ===== */

function priorityBadge(p) {
  return p === 'elevee'
    ? 'bg-red-100 text-red-600 px-2 py-1 rounded-full text-xs font-semibold'
    : p === 'moyenne'
    ? 'bg-yellow-100 text-yellow-600 px-2 py-1 rounded-full text-xs font-semibold'
    : 'bg-green-100 text-green-600 px-2 py-1 rounded-full text-xs font-semibold'
}

function statusBadge(s) {
  return s === 'terminee'
    ? 'bg-green-100 text-green-600 px-2 py-1 rounded-full text-xs font-semibold'
    : s === 'en_cours'
    ? 'bg-blue-100 text-blue-600 px-2 py-1 rounded-full text-xs font-semibold'
    : 'bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs font-semibold'
}

function progressBarColor(s) {
  return s === 'terminee'
    ? 'bg-green-500'
    : s === 'en_cours'
    ? 'bg-blue-500'
    : 'bg-orange-500'
}
</script>



<style scoped>
.card {
  background: #eef2ff; /* indigo clair */
  border-radius:1rem;
  padding:1rem;
  box-shadow:0 6px 15px rgba(99,9,41,0.25);
  opacity:0;
  transform:translateY(30px) scale(0.95);
  animation:fadeInCard 0.6s forwards;
  transition:all 0.3s ease;
  position:relative;
  overflow:hidden;
}
.card::before {
  content:'';
  position:absolute;
  inset:0;
  background:radial-gradient(circle at top left,rgba(99,102,241,0.2),transparent 70%);
  opacity:0;
  transition:opacity 0.3s ease;
}
.card:hover {
  transform:translateY(-5px) scale(1.03);
  box-shadow:0 12px 30px rgba(99,102,241,0.4);
}
.card:hover::before { opacity:1; }

@keyframes fadeInCard {
  0%{opacity:0;transform:translateY(30px) scale(0.95);}
  60%{opacity:1;transform:translateY(-5px) scale(1.02);}
  100%{opacity:1;transform:translateY(0) scale(1);}
}

.label{font-size:0.75rem;color:#6b7280;}
.value{font-size:1.1rem;font-weight:600;color:#111827;}
.section-title{font-size:1.1rem;font-weight:600;color:#4338ca;margin-bottom:0.5rem;}
.th{padding:0.5rem;border:1px solid #e5e7eb;text-align:left;font-weight:600;}
.td{padding:0.5rem;border:1px solid #e5e7eb;vertical-align:middle;}
</style>
