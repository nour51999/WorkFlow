<template>
  <UserLayout :authUser="$page.props.auth.user" :notifications="notifications">
    <h1 class="text-2xl font-bold mb-6">Mes Projets</h1>

    <!-- RECHERCHE ET FILTRE -->
     <div class="bg-white p-4 rounded-lg shadow mb-6 flex flex-wrap gap-4 items-center">
      <input
        v-model="search"
        type="text"
        placeholder="Rechercher un projet ou une tâche..."
         class="border rounded-lg px-4 py-2 flex-1 min-w-[200px]"
      />
      <select v-model="priorityFilter"  class="border rounded-lg px-4 py-2 min-w-[200px]">
        <option value="">Toutes priorités</option>
        <option value="faible">Faible</option>
        <option value="moyenne">Moyenne</option>
        <option value="elevee">Élevée</option>
      </select>

      <button
    @click="resetFilters"
    class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400"
  >
    Réinitialiser
  </button>
    </div>

    <!-- BOUCLE SUR LES PROJETS FILTRÉS -->
    <div v-for="project in filteredProjects" :key="project.id" class="mb-8">
      <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold">{{ project.titre }}</h2>
        <button @click="openAddTaskModal(project.id)" class="px-4 py-2 bg-indigo-500 text-white rounded-lg hover:bg-indigo-600">
          Ajouter Tâche
        </button>
      </div>

      <!-- TABLEAU DESKTOP -->
      <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="overflow-x-auto w-full">
          <table class="w-full text-sm border-collapse">
            <thead class="bg-gray-50 text-gray-600 uppercase border-b">
              <tr>
                <th class="px-5 py-3 text-left">Tâche</th>
                <th class="px-5 py-3 text-left">Priorité</th>
                <th class="px-5 py-3 text-left">Statut</th>
                <th class="px-5 py-3 text-left">Créée le</th>
              </tr>
            </thead>
            <tbody>
              <tr 
                v-for="task in limitedTasks(project)" 
                :key="task.id" 
                class="border-b hover:bg-gray-50 transition"
              >
                <td class="px-5 py-4 font-medium text-gray-900">{{ task.titre }}</td>
                <td class="px-5 py-4">
                  <span :class="priorityClass(task.priorite)" class="px-2 py-1 rounded-full text-xs font-semibold">
                    {{ task.priorite }}
                  </span>
                </td>
                <td class="px-5 py-4 flex items-center gap-2">
                  <select v-model="task.statut" @change="updateTaskStatus(task)" class="border rounded px-2 py-1 text-xs font-bold">
                    <option value="a_faire">À faire</option>
                    <option value="en_cours">En cours</option>
                    <option value="en_attente">En attente</option>
                    <option value="terminee">Terminée</option>
                    <option value="annulee">Annulée</option>
                  </select>
                  <span :class="statusClass(task.statut)" class="px-3 py-1 rounded text-xs font-bold whitespace-nowrap">
                    {{ task.statut.replace('_', ' ') }}
                  </span>
                </td>
                <td class="px-5 py-4 text-gray-500">{{ formatDate(task.created_at) }}</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- BOUTON "Voir plus" -->
        <div v-if="project.taches.length > maxTasks" class="text-right p-2">
          <button @click="showAllTasks(project)" class="text-indigo-600 hover:text-indigo-800 text-sm">
            {{ project.showAll ? 'Voir moins' : 'Voir plus' }}
          </button>
        </div>
      </div>
    </div>

    <!-- MODAL AJOUT TACHE -->
    <div v-if="showAddTaskModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
      <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h3 class="text-lg font-bold mb-4">Ajouter une tâche</h3>
        <input v-model="newTaskTitre" type="text" placeholder="Titre de la tâche" class="w-full border rounded px-3 py-2 mb-3" />
        <select v-model="newTaskPriorite" class="w-full border rounded px-3 py-2 mb-3">
          <option value="faible">Faible</option>
          <option value="moyenne">Moyenne</option>
          <option value="elevee">Élevée</option>
        </select>
        <div class="flex justify-end gap-2">
          <button @click="closeAddTaskModal" class="px-4 py-2 border rounded">Annuler</button>
          <button @click="addTask" class="px-4 py-2 bg-indigo-500 text-white rounded hover:bg-indigo-600">Ajouter</button>
        </div>
      </div>
    </div>
  </UserLayout>
</template>

<script setup>
import UserLayout from '@/Layouts/UserLayout.vue'
import { ref, computed } from 'vue'
import { Inertia } from '@inertiajs/inertia'

const props = defineProps({ projects: Array, notifications: Array })

// Recherche et filtre
const search = ref('')
const priorityFilter = ref('')

function resetFilters() {
 search.value = ''
  priorityFilter.value = ''
  
  Inertia.get('/projects', {}, { preserveState: false })
}


const maxTasks = 10
const showAddTaskModal = ref(false)
const newTaskTitre = ref('')
const newTaskPriorite = ref('faible')
let currentProjectId = null

function openAddTaskModal(projectId) { currentProjectId = projectId; showAddTaskModal.value = true }
function closeAddTaskModal() { showAddTaskModal.value = false; newTaskTitre.value = ''; newTaskPriorite.value = 'faible' }
function addTask() {
  if (!newTaskTitre.value) return
  Inertia.post(`/projects/${currentProjectId}/tasks`, { titre: newTaskTitre.value, priorite: newTaskPriorite.value }, { preserveState: true })
  closeAddTaskModal()
}
function updateTaskStatus(task) { Inertia.put(`/tasks/${task.id}/status`, { statut: task.statut }, { preserveState: true }) }

function statusClass(statut) {
  return {
    'a_faire': 'bg-gray-300 text-gray-800',
    'en_cours': 'bg-blue-200 text-blue-800',
    'en_attente': 'bg-yellow-200 text-yellow-800',
    'terminee': 'bg-green-300 text-green-800',
    'annulee': 'bg-red-300 text-red-800',
  }[statut] || 'bg-gray-100 text-gray-800'
}

function priorityClass(priorite) {
  return { 'faible':'bg-green-100 text-green-700','moyenne':'bg-yellow-100 text-yellow-700','elevee':'bg-red-100 text-red-700' }[priorite] || 'bg-gray-100 text-gray-800'
}

function formatDate(dateStr) { return new Date(dateStr).toLocaleDateString() }

// Limiter les tâches
function limitedTasks(project) { return project.showAll ? project.taches : project.taches.slice(0, maxTasks) }
function showAllTasks(project) { project.showAll = !project.showAll }

// PROJET FILTRÉ
const filteredProjects = computed(() => {
  return props.projects
    .filter(p => !search.value || p.titre.toLowerCase().includes(search.value.toLowerCase()) || p.taches.some(t => t.titre.toLowerCase().includes(search.value.toLowerCase())))
    .map(p => {
      const tasks = p.taches.filter(t => !priorityFilter.value || t.priorite === priorityFilter.value)
      return { ...p, taches: tasks }
    })
})
</script>
