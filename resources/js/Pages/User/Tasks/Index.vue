<template>
<UserLayout :authUser="$page.props.auth.user" :notifications="notifications">

<!-- HEADER -->
<header class="mb-6">

<h1 class="text-xl md:text-2xl font-bold text-indigo-600 mb-4">
Toutes les Tâches
</h1>

<!-- FILTRES -->
<div class="bg-white p-4 rounded-lg shadow flex flex-col md:flex-row gap-3">

<input
v-model="filters.search"
@input="applyFilters"
type="text"
placeholder="Rechercher une tâche..."
class="border rounded-lg px-4 py-2 w-full md:flex-1"
/>

<select
v-model="filters.statut"
@change="applyFilters"
class="border rounded-lg px-4 py-2 w-full md:w-48"
>
<option value="">Tous les statuts</option>
<option value="a_faire">À faire</option>
<option value="en_cours">En cours</option>
<option value="en_attente">En attente</option>
<option value="terminee">Terminée</option>
<option value="annulee">Annulée</option>
</select>

<button
@click="resetFilters"
class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 w-full md:w-auto"
>
Réinitialiser
</button>

</div>
</header>

<!-- LOADER -->
<div v-if="loading" class="flex justify-center py-10">
<div class="flex flex-col items-center">
<div class="animate-spin h-9 w-9 border-4 border-indigo-600 border-t-transparent rounded-full mb-3"></div>
<p class="text-indigo-600 font-medium">Chargement des tâches...</p>
</div>
</div>

<!-- ================= MOBILE CARDS ================= -->
<section v-if="!loading" class="md:hidden space-y-4">

<div
v-for="task in tasks.data"
:key="task.id"
class="bg-white p-4 rounded-lg shadow"
>

<h3 class="font-semibold text-gray-800 mb-2">
{{ task.titre }}
</h3>

<div class="text-sm text-gray-600 space-y-1">

<p>
<span class="font-medium">Projet :</span>
{{ task.projet?.titre ?? "—" }}
</p>

<p>
<span class="font-medium">Section :</span>
{{ task.section }}
</p>

<p>
<span class="font-medium">Assignée :</span>
{{ task.assigneA?.name ?? "—" }}
</p>

<p>
<span class="font-medium">Créée :</span>
{{ new Date(task.created_at).toLocaleDateString() }}
</p>

<p>
<span class="font-medium">Échéance :</span>
{{ formatDate(task.date_fin) }}
</p>

</div>

<div class="flex flex-wrap gap-2 mt-3">

<span
class="px-2 py-1 rounded-full text-xs font-semibold"
:class="priorityClass(task.priorite)"
>
{{ task.priorite }}
</span>

<span
class="px-3 py-1 rounded-full text-xs font-bold"
:class="statusClass(task.statut)"
>
{{ task.statut.replace('_',' ') }}
</span>

</div>

</div>

</section>

<!-- ================= DESKTOP TABLE ================= -->
<section v-if="!loading" class="hidden md:block">

<div class="bg-white shadow rounded-lg overflow-x-auto">

<table class="w-full text-sm min-w-[900px]">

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

<td class="px-5 py-4 font-medium text-gray-900">
{{ task.titre }}
</td>

<td class="px-5 py-4">
{{ task.section }}
</td>

<td class="px-5 py-4">
{{ task.projet?.titre ?? "—" }}
</td>

<td class="px-5 py-4">
{{ task.assigneA?.name ?? "—" }}
</td>

<td class="px-5 py-4">

<span
class="px-2 py-1 rounded-full text-xs font-semibold"
:class="priorityClass(task.priorite)"
>
{{ task.priorite }}
</span>

</td>

<td class="px-5 py-4">

<span
class="px-3 py-1 rounded-full text-xs font-bold"
:class="statusClass(task.statut)"
>
{{ task.statut.replace('_',' ') }}
</span>

</td>

<td class="px-5 py-4 text-gray-500">
{{ new Date(task.created_at).toLocaleDateString() }}
</td>

<td class="px-6 py-3">
{{ formatDate(task.date_fin) }}
</td>

</tr>

</tbody>

</table>

</div>

</section>

<!-- PAGINATION -->
<footer class="mt-6 flex justify-center md:justify-end gap-2 flex-wrap">

<button
v-for="page in tasks.last_page"
:key="page"
@click="changePage(page)"
:class="{
'font-bold bg-indigo-500 text-white px-4 py-2 rounded shadow': page === tasks.current_page,
'border px-4 py-2 rounded bg-white': page !== tasks.current_page
}"
>
{{ page }}
</button>

</footer>

</UserLayout>
</template>

<script setup>
import UserLayout from '@/Layouts/UserLayout.vue'
import { reactive, ref, onMounted } from 'vue'
import { Inertia } from '@inertiajs/inertia'

const props = defineProps({
  tasks: Object,
  users: Array,
  notifications: Array,
  filters: Object
})

// 🔹 Loader initial
const loading = ref(true)
onMounted(() => {
  // garde le loader 200-300ms au minimum pour le voir
  setTimeout(() => {
    loading.value = false
  }, 200)
})

// 🔹 Filtres
const filters = reactive({
  statut: props.filters.statut || '',
  search: props.filters.search || ''
})

// 🔹 Appliquer les filtres
function applyFilters() {
  loading.value = true
  Inertia.get('/tasks', filters, { 
    preserveState: true, 
    replace: true,   
    onFinish: () => loading.value = false 
  })
}

// 🔹 Réinitialiser les filtres
function resetFilters() {
  loading.value = true
  filters.statut = ''
  filters.search = ''
  Inertia.get('/tasks', {}, {
    preserveState: true,
    replace: true,
    onFinish: () => loading.value = false
  })
}

// 🔹 Pagination
function changePage(page) {
  loading.value = true
  Inertia.get('/tasks', { ...filters, page }, { 
    preserveState: true, 
    replace: true,    
    onFinish: () => loading.value = false 
  })
}

// 🔹 Format date
function formatDate(date) {
  if (!date) return '-'
  const d = new Date(date)
  const day = String(d.getDate()).padStart(2, '0')
  const month = String(d.getMonth() + 1).padStart(2, '0')
  const year = d.getFullYear()
  return `${day}/${month}/${year}`
}

function priorityClass(p) {
return {
faible:'bg-green-100 text-green-700',
moyenne:'bg-yellow-100 text-yellow-700',
elevee:'bg-red-100 text-red-700'
}[p]
}

function statusClass(s){
return{
a_faire:'bg-gray-300 text-gray-800',
en_cours:'bg-blue-200 text-blue-800',
en_attente:'bg-yellow-200 text-yellow-800',
terminee:'bg-green-300 text-green-800',
annulee:'bg-pink-300 text-pink-800',
en_retard:'bg-red-300 text-red-800'
}[s]
}
</script>

