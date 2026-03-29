<template>
  <AdminLayout>
<header>
  <!-- TITRE -->
    <h1 class="text-2xl font-bold mb-6 text-indigo-600">Toutes les Tâches</h1>

    <!-- FILTRES + RECHERCHE -->
    <div class="bg-white p-4 rounded-lg shadow mb-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">

      <input
        v-model="filters.search"
        @input="applyFilters"
        type="text"
        placeholder="Rechercher une tâche..."
        class="border rounded-lg px-4 py-2 w-full"
      />

      <select 
        v-model="filters.user_id" 
        @change="applyFilters"
        class="border rounded-lg px-4 py-2 w-full"
      >
        <option value="">Tous les utilisateurs</option>
        <option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }}</option>
      </select>

      <select 
        v-model="filters.statut" 
        @change="applyFilters"
        class="border rounded-lg px-4 py-2 w-full"
      >
        <option value="">Tous les statuts</option>
        <option value="a_faire">À faire</option>
        <option value="en_cours">En cours</option>
        <option value="en_attente">En attente</option>
        <option value="terminee">Terminée</option>
        <option value="annulee">Annulée</option>
        <option value="en_retard">En retard</option>
      </select>

      <button
        @click="resetFilters"
        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 w-full"
      >
        Réinitialiser
      </button>
    </div>
</header>
    

   
<div v-if="loading" class="hidden md:flex justify-center py-10">
  <div class="flex flex-col items-center">
    <div class="animate-spin h-9 w-9 border-4 border-indigo-600 border-t-transparent rounded-full mb-3"></div>
    <p class="text-indigo-600 font-medium">Chargement des tâches...</p>
  </div>
</div>
      
    <!-- TABLEAU DESKTOP -->
    <div v-else class="hidden md:block bg-white shadow rounded-lg overflow-hidden">
      <div class="overflow-x-auto w-full">
        <table class="w-full text-sm">
          
          <thead class="bg-gray-50 text-gray-600 uppercase border-b">
            <tr>
              <th class="px-5 py-3 text-left">Tâche</th>
              <th class="px-5 py-3 text-left">Section</th>
              <th class="px-5 py-3 text-left">Projet</th>
              <th class="px-5 py-3 text-left">Assignée à</th>
              <th class="px-5 py-3 text-left">Priorité</th>
              <th class="px-5 py-3 text-left">Statut</th>
              <th class="px-5 py-3 text-left">Créée le</th>
              <th class="px-5 py-3 text-left">Échéance</th>
            </tr>
          </thead>

          <tbody>
            <tr 
              v-for="task in tasks.data"
              :key="task.id"
              class="border-b hover:bg-gray-50 transition"
            >
              <td class="px-5 py-4 font-medium text-gray-900">{{ task.titre }}</td>
              <td class="px-5 py-4 font-medium text-gray-900">{{ task.section }}</td>
              <td class="px-5 py-4 text-gray-700">{{ task.projet?.titre ?? "—" }}</td>
              <td class="px-5 py-4 text-gray-600">{{ task.assigneA?.name ?? "—" }}</td>
              <td class="px-5 py-4">
                <span
                  class="px-2 py-1 rounded-full text-xs font-semibold"
                  :class="{
                    'bg-green-100 text-green-700': task.priorite === 'faible',
                    'bg-yellow-100 text-yellow-700': task.priorite === 'moyenne',
                    'bg-red-100 text-red-700': task.priorite === 'elevee',
                  }"
                >
                  {{ task.priorite }}
                </span>
              </td>
              <td class="px-5 py-4">
                <span
                  class="px-3 py-1 rounded-full text-xs font-bold"
                  :class="{
                    'bg-gray-300 text-gray-800': task.statut === 'a_faire',
                    'bg-blue-200 text-blue-800': task.statut === 'en_cours',
                    'bg-yellow-200 text-yellow-800': task.statut === 'en_attente',
                    'bg-green-300 text-green-800': task.statut === 'terminee',
                    'bg-pink-300 text-pink-800': task.statut === 'annulee',
                    'bg-red-300 text-red-800': task.statut === 'en_retard',
                  }"
                >
                  {{ task.statut.replace('_', ' ') }}
                </span>
              </td>
              <td class="px-5 py-4 text-gray-500">{{ new Date(task.created_at).toLocaleDateString() }}</td>
              <td class="px-4 py-2">
                <span :class="dueDateClass(task.date_fin)" class="px-2 py-1 rounded text-xs">
                  {{ formatDate(task.date_fin) }}
                </span>
              </td>
            </tr>
          </tbody>

        </table>
      </div>
    </div>

    <!-- VERSION MOBILE -->
    <div class="md:hidden space-y-4 mt-4">
      <div 
        v-for="task in tasks.data"
        :key="task.id"
        class="bg-white p-4 shadow rounded-lg"
      >
        <div class="font-bold text-lg">{{ task.titre }}</div>
        <div class="text-sm text-gray-600">Projet : <span class="font-medium">{{ task.projet?.titre ?? "—" }}</span></div>
        <div class="text-sm text-gray-600">Assignée à : <span class="font-medium">{{ task.assigneA?.name ?? "—" }}</span></div>

        <div class="mt-2">
          <span
            class="px-2 py-1 rounded-full text-xs font-semibold"
            :class="{
              'bg-green-100 text-green-700': task.priorite === 'faible',
              'bg-yellow-100 text-yellow-700': task.priorite === 'moyenne',
              'bg-red-100 text-red-700': task.priorite === 'elevee',
            }"
          >
            {{ task.priorite }}
          </span>
        </div>

        <div class="mt-2">
          <span
            class="px-3 py-1 rounded-full text-xs font-bold"
            :class="{
              'bg-gray-300 text-gray-800': task.statut === 'a_faire',
              'bg-blue-200 text-blue-800': task.statut === 'en_cours',
              'bg-yellow-200 text-yellow-800': task.statut === 'en_attente',
              'bg-green-300 text-green-800': task.statut === 'terminee',
              'bg-pink-300 text-pink-800': task.statut === 'annulee',
              'bg-red-300 text-red-800': task.statut === 'en_retard',
            }"
          >
            {{ task.statut.replace('_', ' ') }}
          </span>
        </div>

        <div class="text-xs text-gray-500 mt-2">Créée le : {{ new Date(task.created_at).toLocaleDateString() }}</div>
      </div>
    </div>

    <!-- PAGINATION -->
    <div class="mt-4 flex flex-wrap justify-center md:justify-end gap-2">
      <button
        v-for="page in tasks.last_page"
        :key="page"
        @click="changePage(page)"
        :class="{
          'font-bold bg-indigo-500 text-white px-4 py-2 rounded shadow': page === tasks.current_page,
          'border px-4 py-2 rounded': page !== tasks.current_page
        }"
      >
        {{ page }}
      </button>
    </div>

  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { reactive, ref ,onMounted} from 'vue'
import { Inertia } from '@inertiajs/inertia'

const props = defineProps({
  tasks: Object,
  users: Array,
  filters: Object
})

const loading = ref(true)
// 🔹 Loader initial simulé
onMounted(() => {
  // garde le loader 200-300ms au minimum pour le voir
  setTimeout(() => {
    loading.value = false
  }, 200)
})

const filters = reactive({
  user_id: props.filters.user_id || '',
  statut: props.filters.statut || '',
  search: props.filters.search || ''
})

function applyFilters() {
  loading.value = true
  Inertia.get('/admin/tasks', filters, { 
    preserveState: true, replace: true,
    onFinish: () => loading.value = false
  })
}

function resetFilters() {
  loading.value = true
  filters.user_id = ''
  filters.statut = ''
  filters.search = ''
  Inertia.get('/admin/tasks', {}, { 
    preserveState: false,
    onFinish: () => loading.value = false
  })
}

function changePage(page) {
  loading.value = true
  Inertia.get('/admin/tasks', { ...filters, page }, { 
    preserveState: true, replace: true,
    onFinish: () => loading.value = false
  })
}

function dueDateClass(date) {
  if (!date) return 'text-gray-500'
  const today = new Date()
  const due = new Date(date)
  const diff = (due - today) / (1000 * 60 * 60 * 24)
  if (diff < 0) return 'text-red-600 font-semibold'
  if (diff <= 3) return 'text-yellow-600 font-semibold'
  return 'text-gray-700'
}

function formatDate(date) {
  if (!date) return '-'
  const d = new Date(date)
  const day = String(d.getDate()).padStart(2, '0')
  const month = String(d.getMonth() + 1).padStart(2, '0')
  const year = d.getFullYear()
  return `${day}/${month}/${year}`
}



</script>
