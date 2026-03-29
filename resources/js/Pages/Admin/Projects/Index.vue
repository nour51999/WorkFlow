<template>
  <AdminLayout :authUser="authUser" :notifications="notifications">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
      <h1 class="text-2xl font-bold text-gray-700 text-indigo-600">Projets</h1>
      <Link href="/admin/projects/create" 
            class="px-4 py-2 bg-indigo-600 text-white rounded-xl shadow hover:bg-indigo-700 transition w-full md:w-auto text-center">
        Nouveau projet
      </Link>
    </div>

    <!-- FILTRES + RECHERCHE -->
    <div class="bg-white p-4 rounded-lg shadow mb-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">

      <input
        v-model="filters.search"
        @input="applyFilters"
        type="text"
        placeholder="Rechercher un projet..."
        class="border rounded-lg px-4 py-2 w-full"
      />

      <select v-model="filters.priorite" @change="applyFilters" class="border rounded-lg px-4 py-2 w-full">
        <option value="">Toutes les priorités</option>
        <option value="faible">Faible</option>
        <option value="moyenne">Moyenne</option>
        <option value="elevee">Élevée</option>
      </select>

      <button @click="resetFilters"
              class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 w-full">
        Réinitialiser
      </button>
    </div>

   <div v-if="loading" class="hidden md:flex justify-center py-10">
  <div class="flex flex-col items-center">
    <div class="animate-spin h-9 w-9 border-4 border-indigo-600 border-t-transparent rounded-full mb-3"></div>
    <p class="text-indigo-600 font-medium">Chargement des projets...</p>
  </div>
</div>
      

    <!-- TABLEAU DESKTOP -->
    <div v-else class="hidden md:block overflow-x-auto bg-white shadow-lg rounded-xl border">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-indigo-100">
          <tr>
            <th class="px-6 py-3 text-left text-indigo-600 font-semibold">Titre</th>
            <th class="px-6 py-3 text-left text-indigo-600 font-semibold">Créateur</th>
            <th class="px-6 py-3 text-left text-indigo-600 font-semibold">Priorité</th>
            <th class="px-6 py-3 text-left text-indigo-600 font-semibold">Créé le</th>
             <th class="px-6 py-3 text-left text-indigo-600 font-semibold">Echérance</th>
             <th class="px-6 py-3 text-left text-indigo-600 font-semibold">État</th>

            <th class="px-6 py-3 text-center text-indigo-600 font-semibold">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr v-for="p in projects.data" :key="p.id" class="hover:bg-indigo-50 transition">
            <td class="px-6 py-3">{{ p.titre }}</td>
            <td class="px-6 py-3">{{ p.createur.name }}</td>
            <td class="px-6 py-3 capitalize">{{ p.priorite }}</td>
            <td class="px-6 py-3 capitalize">{{ formatDate(p.date_debut) }}</td>
             <td class="px-6 py-3 capitalize">{{ formatDate(p.date_fin) }}</td>
             <td class="px-6 py-3">
  <span
    class="px-2 py-1 rounded-full text-xs font-semibold"
    :class="{
      'bg-green-100 text-green-700': p.etat === 'termine',
      'bg-blue-100 text-blue-700': p.etat === 'en_cours',
      'bg-red-100 text-red-700': p.etat === 'en_retard'
    }"
  >
    {{ p.etat.replace('_',' ') }}
  </span>
</td>

         <td class="px-6 py-3 text-center flex justify-center items-center gap-6">






<!-- Planification -->
<div class="relative group">
  <Link :href="`/admin/projects/${p.id}/planning`" class="text-pink-500 hover:text-pink-800">
    <Calendar class="w-6 h-6 transition-transform transform group-hover:scale-110" />
  </Link>
  <div class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 rounded bg-gray-800 text-white text-xs opacity-0 group-hover:opacity-100 transition-opacity">
    Planifier
  </div>
</div>
<!-- Détails du projet -->
<div class="relative group">
  <Link
    :href="`/admin/projects/${p.id}/details`"
    class="text-green-600 hover:text-green-800"
  >
    <Info class="w-6 h-6 transition-transform transform group-hover:scale-110" />
  </Link>

  <div
    class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2
           px-2 py-1 rounded bg-gray-800 text-white text-xs
           opacity-0 group-hover:opacity-100 transition-opacity"
  >
    Détails
  </div>
</div>




  <!-- Voir -->
  <div class="relative group">
  <Link :href="`/admin/projects/${p.id}`" class="text-indigo-600 hover:text-indigo-800">
    <Clipboard class="w-6 h-6 transition-transform transform group-hover:scale-110" />
  </Link>
  <div class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 rounded bg-gray-800 text-white text-xs opacity-0 group-hover:opacity-100 transition-opacity">
    Affecter
  </div>
</div>


  <!-- Modifier -->
  <div class="relative group">
    <Link :href="`/admin/projects/${p.id}/edit`" class="text-yellow-500 hover:text-yellow-700">
      <Edit2 class="w-6 h-6 transition-transform transform group-hover:scale-110" />
    </Link>
    <div class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 rounded bg-gray-800 text-white text-xs opacity-0 group-hover:opacity-100 transition-opacity">
      Modifier
    </div>
  </div>

  <!-- Supprimer -->
  <div class="relative group">
    <button @click="deleteProject(p.id)" class="text-red-500 hover:text-red-700">
      <Trash2 class="w-6 h-6 transition-transform transform group-hover:scale-110" />
    </button>
    <div class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 rounded bg-gray-800 text-white text-xs opacity-0 group-hover:opacity-100 transition-opacity">
      Supprimer
    </div>
  </div>
</td>


          </tr>
        </tbody>
      </table>
    </div>

    <!-- VERSION MOBILE : CARTES -->
    <div class="md:hidden space-y-4">
      <div v-for="p in projects.data" :key="p.id" class="bg-white p-4 shadow rounded-xl">
        <div class="flex justify-between items-start">
          <div>
            <div class="font-medium text-gray-800">{{ p.titre }}</div>
            <div class="text-xs text-gray-500">{{ p.createur.name }} - {{ p.date_debut }}</div>
            <div class="mt-1 text-xs capitalize">
              Priorité : <span class="font-semibold">{{ p.priorite }}</span>
            </div>
          </div>
          <div class="flex flex-col gap-1 ml-2">
            <!-- <Link :href="`/admin/projects/${p.id}`" class="text-indigo-600 hover:text-indigo-800 text-sm">Voir</Link> -->
              <div class="relative group">
  <Link :href="`/admin/projects/${p.id}`" class="text-indigo-600 hover:text-indigo-800">
    <Clipboard class="w-6 h-6 transition-transform transform group-hover:scale-110" />
  </Link>
  <div class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 rounded bg-gray-800 text-white text-xs opacity-0 group-hover:opacity-100 transition-opacity">
    Affecter
  </div>
</div>
<!-- <Link :href="`/admin/projects/${p.id}/edit`" class="text-indigo-600 hover:text-indigo-800 text-sm">Modifier</Link> -->
  <div class="relative group">
    <Link :href="`/admin/projects/${p.id}/edit`" class="text-yellow-500 hover:text-yellow-700">
      <Edit2 class="w-6 h-6 transition-transform transform group-hover:scale-110" />
    </Link>
    <div class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 rounded bg-gray-800 text-white text-xs opacity-0 group-hover:opacity-100 transition-opacity">
      Modifier
    </div>
  </div>
           
            <!-- <button @click="deleteProject(p.id)" class="text-red-500 hover:text-red-700 text-sm">Supprimer</button> -->
             <div class="relative group">
    <button @click="deleteProject(p.id)" class="text-red-500 hover:text-red-700">
      <Trash2 class="w-6 h-6 transition-transform transform group-hover:scale-110" />
    </button>
    <div class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 rounded bg-gray-800 text-white text-xs opacity-0 group-hover:opacity-100 transition-opacity">
      Supprimer
    </div>
  </div>
            <!-- Planification -->
<div class="relative group">
  <Link :href="`/admin/projects/${p.id}/planning`" class="text-pink-500 hover:text-pink-800">
    <Calendar class="w-6 h-6 transition-transform transform group-hover:scale-110" />
  </Link>
  <div class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 rounded bg-gray-800 text-white text-xs opacity-0 group-hover:opacity-100 transition-opacity">
    Planifier
  </div>
</div>
<!-- Détails du projet -->
<div class="relative group">
  <Link
    :href="`/admin/projects/${p.id}/details`"
    class="text-green-600 hover:text-green-800"
  >
    <Info class="w-6 h-6 transition-transform transform group-hover:scale-110" />
  </Link>

  <div
    class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2
           px-2 py-1 rounded bg-gray-800 text-white text-xs
           opacity-0 group-hover:opacity-100 transition-opacity"
  >
    Détails
  </div>
</div>


          </div>
        </div>
      </div>
    </div>
 <!-- PAGINATION -->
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

  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Clipboard , Edit2, Trash2 , Calendar, Info } from 'lucide-vue-next';
import { Link } from '@inertiajs/inertia-vue3';
import { Inertia } from '@inertiajs/inertia';
import { reactive, onMounted, ref,watch } from 'vue';
import Swal from 'sweetalert2';

const props = defineProps({
  authUser: Object,
  projects: Array,
  notifications: Array,
  filters: Object
});

const loading = ref(true)

//  Loader initial simulé
onMounted(() => {
  // garde le loader 200-300ms au minimum pour le voir
  setTimeout(() => {
    loading.value = false
  }, 200)
})

// FILTRES
const filters = reactive({
  priorite: props.filters.priorite || '',
  search: props.filters.search || ''
})

function applyFilters() {
    loading.value = true
  Inertia.get('/admin/projects', filters, { preserveState: true,
    replace: true, 
    onFinish: () => loading.value = false })
}

function resetFilters() {
    loading.value = true
  filters.priorite = ''
  filters.search = ''
  Inertia.get('/admin/projects', {}, { preserveState: true,
    replace: true,
  onFinish: () => loading.value = false })
}


// FORMAT DATE
function formatDate(date) {
  if (!date) return '-'
  return new Date(date).toLocaleDateString()
}

// SUPPRESSION PROJET
function deleteProject(id){
  Swal.fire({
    title: 'Voulez-vous vraiment supprimer ce projet',
    showCancelButton: true,
    confirmButtonText: 'Oui, supprimer',
    cancelButtonText: 'Annuler',
    customClass: {
      popup: 'max-w-sm rounded-l shadow-lg border border-gray-200 p-3',
      title: 'text-indigo-700 text-lg font-semibold text-center',
      confirmButton: 'bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg',
      cancelButton: 'bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg',
      actions: 'flex justify-between mt-4 gap-4'
    },
    buttonsStyling: false,
    reverseButtons: true
  }).then((result) => {
    if (result.isConfirmed) {
      Inertia.delete(`/admin/projects/${id}`);
    }
  })
}

function changePage(page) {
  loading.value = true
  Inertia.get('/admin/projects', { ...filters, page }, { 
 preserveState: true,
    replace: true,
    onFinish: () => loading.value = false
  })
}
</script>

