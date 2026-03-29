<template>
  <UserLayout :authUser="$page.props.auth.user" :notifications="notifications">

    <!-- TITRE -->
    <header class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold text-indigo-600">Mes Projets</h1>
    </header>

    <!-- FILTRES -->
    <section class="bg-white p-4 rounded-lg shadow mb-6 flex flex-wrap gap-4 items-center">

      <!-- Recherche -->
      <input
        v-model="search"
        type="text"
        placeholder="Rechercher projet ou tâche..."
        class="border rounded-lg px-4 py-2 flex-1 min-w-[200px]"
      />

      <!-- Priorité -->
      <select 
        v-model="priorityFilter"
        class="border rounded-lg px-4 py-2 min-w-[200px]"
      >
        <option value="">Toutes priorités</option>
        <option value="faible">Faible</option>
        <option value="moyenne">Moyenne</option>
        <option value="elevee">Élevée</option>
      </select>

      <!-- Reset -->
      <button
        @click="resetFilters"
        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400"
      >
        Réinitialiser
      </button>

    </section>

    <!-- LISTE DES PROJETS -->
    <section v-for="project in filteredProjects" :key="project.id" class="mb-10">

      <div class="bg-white shadow rounded-lg p-4">

        <!-- HEADER PROJET -->
        <header class="flex flex-wrap justify-between items-center mb-4">
          <h2 class="text-xl font-semibold text-indigo-600 flex items-center gap-2">
            Projet : {{ project.titre }}
            <!-- Icône verte si toutes les tâches sont terminées -->
            <svg 
              v-if="project.taches.length > 0 && project.taches.every(t => t.statut === 'terminee')" 
              class="w-5 h-5 text-green-500" 
              fill="currentColor" 
              viewBox="0 0 20 20"
            >
              <path d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 5.707 8.293a1 1 0 00-1.414 1.414l4 4a1 1 0 001.414 0l7-7a1 1 0 000-1.414z"/>
            </svg>
          </h2>

          <Link
            :href="`/projects/${project.id}`"
            class="px-3 py-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 text-sm"
          >
            Détails
          </Link>
        </header>

        <!-- SECTIONS -->
        <article
          v-for="section in projectSections(project)"
          :key="section"
          class="mb-6"
        >

          <h3 class="text-lg font-semibold text-gray-700 mb-2 bg-gray-100 px-4 py-2 rounded">
            {{ section }}
          </h3>

          <div class="overflow-x-auto">

            <table class="w-full text-sm border-collapse">

              <thead class="bg-gray-50 text-gray-600 uppercase border-b">
                <tr>
                  <th class="px-4 py-2 text-left">Tâche</th>
                  <th class="px-4 py-2 text-left">Priorité</th>
                  <th class="px-4 py-2 text-left">Statut</th>
                </tr>
              </thead>

              <tbody>
                <tr
                  v-for="task in visibleTasks(project, section)"
                  :key="task.id"
                  class="hover:bg-gray-50 transition"
                >
                  <td class="px-4 py-2 font-medium">{{ task.titre }}</td>

                  <!-- Priorité -->
                  <td class="px-4 py-2">
                    <span
                      :class="priorityClass(task.priorite)"
                      class="px-2 py-1 rounded-full text-xs font-semibold"
                    >{{ task.priorite }}</span>
                  </td>

                  <!-- Statut -->
                  <td class="px-4 py-2">
                    <div class="flex items-center gap-2">

                      <select
                        v-model="task.statut"
                        @change="updateTaskStatus(task)"
                        class="border rounded px-2 py-1 text-xs font-semibold"
                      >
                        <option value="a_faire">À faire</option>
                        <option value="en_cours">En cours</option>
                        <option value="en_attente">En attente</option>
                        <option value="terminee">Terminée</option>
                        <option value="annulee">Annulée</option>
                        <option value="en_retard">En retard</option>
                      </select>

                      <span
                        :class="statusClass(task.statut)"
                        class="px-3 py-1 rounded-full text-xs font-bold whitespace-nowrap"
                      >
                        {{ task.statut.replace('_', ' ') }}
                      </span>
                    </div>
                  </td>

                </tr>

                <!-- Aucune tâche -->
                <tr v-if="visibleTasks(project, section).length === 0">
                  <td colspan="3" class="text-center text-gray-400 py-3">
                    Aucune tâche trouvée
                  </td>
                </tr>

              </tbody>
            </table>
          </div>

        </article>

        <!-- Si aucune section -->
        <div v-if="projectSections(project).length === 0" class="text-center text-gray-400 py-3">
          Aucune tâche assignée dans ce projet
        </div>

      </div>

    </section>

    <!-- PAGINATION NUMÉROTÉE RESPONSIVE -->
    <div class="mt-4 flex flex-wrap justify-center md:justify-end gap-2">
      <button
        v-for="page in projects.last_page"
        :key="page"
        @click="changePage(page)"
        :class="{
          'font-bold bg-indigo-500 text-white px-4 py-2 rounded shadow': page === projects.current_page,
          'border px-4 py-2 rounded': page !== projects.current_page
        }"
      >
        {{ page }}
      </button>
    </div>

  </UserLayout>
</template>

<script setup>
import UserLayout from '@/Layouts/UserLayout.vue'
import { ref, computed } from 'vue'
import { Inertia } from '@inertiajs/inertia'
import { Link } from '@inertiajs/inertia-vue3'

const props = defineProps({
  projects: Object, // objet paginé
  notifications: Array
})

/* ───────────── STATE ───────────── */
const search = ref('')
const priorityFilter = ref('')

/* ───────────── HELPERS ───────────── */

// Reset filtres
function resetFilters() {
  search.value = ''
  priorityFilter.value = ''
  Inertia.get('/projects', {}, { preserveState: false })
}

// Sections dynamiques
function projectSections(project) {
  return [...new Set(project.taches.map(t => t.section).filter(Boolean))]
}

// Tâches visibles (limite 4 par section)
function visibleTasks(project, section) {
  let tasks = project.taches.filter(t => t.section === section)
  if (search.value) tasks = tasks.filter(t => t.titre.toLowerCase().includes(search.value.toLowerCase()))
  if (priorityFilter.value) tasks = tasks.filter(t => t.priorite === priorityFilter.value)
  return tasks.slice(0, 4)
}

// Update statut API
function updateTaskStatus(task) {
  Inertia.put(`/tasks/${task.id}/status`, { statut: task.statut }, { preserveState: true })
}

// Classes pour badges
function priorityClass(p) {
  return { faible:'bg-green-100 text-green-700', moyenne:'bg-yellow-100 text-yellow-700', elevee:'bg-red-100 text-red-700' }[p] || 'bg-gray-200 text-gray-700'
}
function statusClass(s) {
  return {
    a_faire:'bg-gray-300 text-gray-800',
    en_cours:'bg-blue-200 text-blue-800',
    en_attente:'bg-yellow-200 text-yellow-800',
    terminee:'bg-green-300 text-green-800',
    annulee:'bg-pink-300 text-pink-800',
    en_retard:'bg-red-300 text-red-800'
  }[s] || 'bg-gray-100 text-gray-800'
}

// Pagination numérotée
function changePage(page) {
  Inertia.get('/projects', { page, search: search.value, priority: priorityFilter.value }, { preserveState: true })
}

// Filtrage projets côté Vue (déjà paginé)
const filteredProjects = computed(() => props.projects.data)
</script>
