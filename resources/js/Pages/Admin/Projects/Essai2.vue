<template>
  <AdminLayout
    :authUser="authUser"
    :users="allUsers"
    :projects="[]"
    :tasks="[]"
    :notifications="notifications"
  >
    <h1 class="text-2xl font-bold mb-6 text-gray-700">Projet : {{ project.titre }}</h1>

    <div class="bg-white p-4 md:p-6 shadow-md rounded-xl border">

      <!-- --- FORMULAIRE AJOUT TÂCHE --- -->
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-6 gap-3 mb-5 items-center">
        <input 
          v-model="newTask.titre"
          placeholder="Nouvelle tâche (titre)"
          class="col-span-1 sm:col-span-2 border rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-300 w-full"
        />

        <select v-model="newTask.assigne_a_id" class="border rounded-xl px-3 py-2 w-full">
          <option value="">Assigner à...</option>
          <option v-for="m in project.membres" :key="m.id" :value="m.user_id">
            {{ m.user.name }}
          </option>
        </select>

        <select v-model="newTask.priorite" class="border rounded-xl px-3 py-2 w-full">
          <option value="faible">Faible</option>
          <option value="moyenne">Moyenne</option>
          <option value="elevee">Élevée</option>
        </select>

        <!-- Nouveau select pour choisir le statut/section -->
        <select v-model="newTask.statut" class="border rounded-xl px-3 py-2 w-full">
          <option v-for="status in statuts" :key="status.key" :value="status.key">{{ status.label }}</option>
        </select>

        <button 
          @click="createTask"
          class="bg-indigo-600 text-white rounded-xl px-4 py-2 shadow hover:bg-indigo-700 transform transition hover:-translate-y-0.5 w-full"
        >
          Ajouter
        </button>
      </div>

      <!-- --- SECTIONS PAR STATUT --- -->
      <div v-for="status in statuts" :key="status.key" class="mb-8">
        <h3 class="font-bold text-lg mb-3">{{ status.label }}</h3>

        <!-- TABLEAU DESKTOP -->
        <div class="hidden md:block overflow-x-auto rounded-md border">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Tâche</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Assignée à</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Rôle</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Priorité</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
              <tr v-for="t in tasksByStatus(status.key)" :key="t.id" class="hover:bg-gray-50 transition">
                <td class="px-4 py-3">
                  <div class="font-medium text-gray-800">{{ t.titre }}</div>
                  <div class="text-xs text-gray-500">{{ t.description || '' }}</div>
                </td>
                <td class="px-4 py-3">
                  <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-sm text-indigo-700">
                      {{ t.assignee ? t.assignee.name.charAt(0).toUpperCase() : '?' }}
                    </div>
                    <div class="text-sm text-gray-700">{{ t.assignee?.name || 'Non assigné' }}</div>
                  </div>
                </td>
                <td class="px-4 py-3 text-sm text-gray-600">{{ memberRoleForTask(t) || '-' }}</td>
                <td class="px-4 py-3">
                  <span :class="priorityBadge(t.priorite)" class="px-3 py-1 rounded-full text-xs font-semibold">
                    {{ (t.priorite || '').replace('elevee','élevée') }}
                  </span>
                </td>
                <td class="px-4 py-3 text-sm flex gap-3">
                  <button @click="editTask(t)" class="text-indigo-600 hover:text-indigo-800">Modifier</button>
                  <button @click="deleteTask(t.id)" class="text-red-600 hover:text-red-800">Supprimer</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- VERSION MOBILE : CARTES -->
        <div class="md:hidden space-y-4">
          <div v-for="t in tasksByStatus(status.key)" :key="t.id" class="bg-white p-4 shadow rounded-xl">
            <div class="font-medium text-gray-800">{{ t.titre }}</div>
            <div class="text-xs text-gray-500">{{ t.description || '' }}</div>
            <div class="flex items-center gap-3 mt-2">
              <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-sm text-indigo-700">
                {{ t.assignee ? t.assignee.name.charAt(0).toUpperCase() : '?' }}
              </div>
              <div class="text-sm text-gray-700">{{ t.assignee?.name || 'Non assigné' }}</div>
            </div>
            <div class="text-sm text-gray-600 mt-1">Rôle : {{ memberRoleForTask(t) || '-' }}</div>
            <div class="mt-2">
              <span :class="priorityBadge(t.priorite)" class="px-3 py-1 rounded-full text-xs font-semibold">
                {{ (t.priorite || '').replace('elevee','élevée') }}
              </span>
            </div>
            <div class="flex gap-2 mt-3">
              <button @click="editTask(t)" class="text-indigo-600 hover:text-indigo-800 text-xs">Modifier</button>
              <button @click="deleteTask(t.id)" class="text-red-600 hover:text-red-800 text-xs">Supprimer</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Membres et ajout membres restent identiques -->

    </div>
  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { ref } from 'vue'
import { Inertia } from '@inertiajs/inertia'

const props = defineProps({
  project: Object,
  authUser: Object,
  notifications: Array,
  allUsers: Array
})

const newTask = ref({ titre: '', assigne_a_id: '', priorite: 'moyenne', statut: 'a_faire' })
const newMemberId = ref('')
const newMemberType = ref('developer')

// --- Statuts pour sections ---
const statuts = [
  { key: 'a_faire', label: 'À faire' },
  { key: 'en_cours', label: 'En cours' },
  { key: 'en_attente', label: 'En attente' },
  { key: 'terminee', label: 'Terminée' },
  { key: 'annulee', label: 'Annulée' },
]

// --- Actions ---
function createTask() {
  if (!newTask.value.titre) return
  Inertia.post(`/admin/projects/${props.project.id}/tasks`, {
    titre: newTask.value.titre,
    assigned_to: newTask.value.assigne_a_id || null,
    priorite: newTask.value.priorite,
    statut: newTask.value.statut // maintenant défini par l'utilisateur
  }).then(() => {
    newTask.value = { titre: '', assigne_a_id: '', priorite: 'moyenne', statut: 'a_faire' }
  })
}

// Suppression et édition restent identiques
function deleteTask(taskId) {
  if (!confirm('Supprimer cette tâche ?')) return
  Inertia.delete(`/admin/tasks/${taskId}`)
}

function editTask(task) {
  const newTitle = prompt('Modifier le titre', task.titre)
  if (!newTitle || newTitle === task.titre) return
  Inertia.put(`/admin/tasks/${task.id}`, { titre: newTitle })
}

// Membres
function addMember() {
  if (!newMemberId.value) return
  Inertia.post(`/admin/projects/${props.project.id}/members`, {
    user_id: newMemberId.value,
    type: newMemberType.value
  }).then(() => {
    newMemberId.value = ''
    newMemberType.value = 'developer'
  })
}

function removeMember(memberId) {
  if (!confirm('Supprimer ce membre ?')) return
  Inertia.delete(`/admin/members/${memberId}`)
}

// Utils
function memberRoleForTask(task) {
  const assigneeId = task.assignee?.id ?? task.assignee?.user?.id ?? task.assigned_to
  const m = props.project.membres.find(x => x.user_id === assigneeId)
  return m ? m.type : '-'
}

function priorityBadge(priority) {
  if (!priority) return 'bg-gray-300 text-gray-800'
  if (priority === 'faible') return 'bg-green-100 text-green-700'
  if (priority === 'moyenne') return 'bg-yellow-100 text-yellow-700'
  if (priority === 'elevee' || priority === 'élevée') return 'bg-red-100 text-red-700'
  return 'bg-gray-100 text-gray-800'
}

// Computed
function tasksByStatus(statusKey) {
  return props.project.taches.filter(t => t.statut === statusKey)
}
</script>
