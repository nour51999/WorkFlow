<template>
<UserLayout :authUser="$page.props.auth.user" :notifications="notifications">

<!-- ================= HEADER ================= -->
<header class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">

<div>
<h1 class="text-xl sm:text-2xl font-bold text-indigo-600">
{{ project.titre }}
</h1>
<p class="text-sm text-gray-500">Mes tâches assignées</p>
</div>

<Link
href="/projects"
class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 w-full sm:w-auto text-center"
>
← Retour
</Link>

</header>


<!-- ================= FILTRES ================= -->
<section class="bg-white p-4 rounded-lg shadow mb-6 flex flex-col sm:flex-row gap-3">

<input
v-model="search"
type="text"
placeholder="Rechercher tâche..."
class="border rounded-lg px-4 py-2 w-full sm:flex-1"
/>

<select
v-model="priorityFilter"
class="border rounded-lg px-4 py-2 w-full sm:w-52"
>
<option value="">Toutes priorités</option>
<option value="faible">Faible</option>
<option value="moyenne">Moyenne</option>
<option value="elevee">Élevée</option>
</select>

<button
@click="resetFilters"
class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 w-full sm:w-auto"
>
Réinitialiser
</button>

</section>


<!-- ================= SECTIONS ================= -->
<section
v-for="section in filteredSections"
:key="section"
class="bg-white shadow rounded-lg p-4 sm:p-5 mb-6"
>

<h2 class="text-base sm:text-lg font-semibold text-gray-700 mb-4 bg-gray-100 px-4 py-2 rounded">
{{ section }}
</h2>


<!-- ================= MOBILE ================= -->
<div class="sm:hidden space-y-4">

<div
v-for="task in filteredTasksBySection(section)"
:key="task.id"
class="border rounded-lg p-4 shadow-sm"
>

<h3 class="font-semibold text-gray-800 mb-2">
{{ task.titre }}
</h3>

<div class="text-sm text-gray-600 space-y-1">

<p>
<span class="font-medium">Priorité :</span>
<span :class="priorityClass(task.priorite)" class="px-2 py-1 rounded text-xs ml-1">
{{ task.priorite }}
</span>
</p>

<p>
<span class="font-medium">Statut :</span>
<span :class="statusClass(task.statut)" class="px-2 py-1 rounded text-xs ml-1">
{{ task.statut.replace('_',' ') }}
</span>
</p>

<p>
<span class="font-medium">Échéance :</span>
<span :class="dueDateClass(task.date_fin)">
{{ formatDate(task.date_fin) }}
</span>
</p>

</div>

<div class="mt-3 flex flex-col gap-2">

<select
v-model="task.statut"
@change="updateTaskStatus(task)"
class="border rounded px-2 py-1 text-xs"
>
<option value="a_faire">À faire</option>
<option value="en_cours">En cours</option>
<option value="en_attente">En attente</option>
<option value="terminee">Terminée</option>
<option value="annulee">Annulée</option>
<option value="en_retard">En retard</option>
</select>

<button
@click="reportTask(task)"
class="text-red-600 text-xs underline text-left"
>
Signaler un problème
</button>

</div>

</div>

</div>


<!-- ================= DESKTOP TABLE ================= -->
<div class="hidden sm:block overflow-x-auto">

<table class="w-full text-sm border-collapse min-w-[650px]">

<thead class="bg-gray-50 text-gray-600 uppercase border-b">
<tr>
<th class="px-4 py-2 text-left">Tâche</th>
<th class="px-4 py-2 text-left">Priorité</th>
<th class="px-4 py-2 text-left">Statut</th>
<th class="px-4 py-2 text-left">Échéance</th>
<th class="px-4 py-2 text-left">Problème</th>
</tr>
</thead>

<tbody>

<tr
v-for="task in filteredTasksBySection(section)"
:key="task.id"
class="hover:bg-gray-50 transition"
>

<td class="px-4 py-3 font-medium text-gray-800">
{{ task.titre }}
</td>

<td class="px-4 py-3">
<span
:class="priorityClass(task.priorite)"
class="px-2 py-1 rounded-full text-xs font-semibold"
>
{{ task.priorite }}
</span>
</td>

<td class="px-4 py-3">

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
class="px-3 py-1 rounded-full text-xs font-bold"
:class="statusClass(task.statut)"
>
{{ task.statut.replace('_',' ') }}
</span>

</div>

</td>

<td class="px-4 py-3" :class="dueDateClass(task.date_fin)">
{{ formatDate(task.date_fin) }}
</td>

<td class="px-4 py-3">

<button
@click="reportTask(task)"
class="text-red-600 hover:underline text-sm"
>
Signaler un problème
</button>

</td>

</tr>

<tr v-if="filteredTasksBySection(section).length === 0">
<td colspan="5" class="text-center text-gray-400 py-4">
Aucune tâche dans cette section
</td>
</tr>

</tbody>

</table>

</div>


<!-- ================= AJOUT TACHE ================= -->
<input
v-model="newTask[section]"
@keyup.enter="addTask(section)"
type="text"
placeholder="+ Nouvelle tâche (Entrée pour ajouter)"
class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm sm:text-base mt-4"
/>

</section>

</UserLayout>
</template>

<script setup>

import UserLayout from '@/Layouts/UserLayout.vue'
import { ref, computed, reactive } from 'vue'
import { Inertia } from '@inertiajs/inertia'
import { Link } from '@inertiajs/inertia-vue3'
import Swal from 'sweetalert2'

const props = defineProps({
  project: Object,
  notifications: Array
})

const search = ref('')
const priorityFilter = ref('')

/* sections dynamiques */
const sections = computed(() => {
  const set = new Set()
  props.project.taches.forEach(t => {
    if (t.section) set.add(t.section)
  })
  return Array.from(set)
})

/* nouvelles tâches */
const newTask = reactive({})
sections.value.forEach(section => newTask[section] = '')

/* sections filtrées */
const filteredSections = computed(() => {
  return sections.value.filter(section =>
    props.project.taches.some(t =>
      t.section === section &&
      (!search.value || t.titre.toLowerCase().includes(search.value.toLowerCase())) &&
      (!priorityFilter.value || t.priorite === priorityFilter.value)
    )
  )
})

function filteredTasksBySection(section) {
  return props.project.taches.filter(t =>
    t.section === section &&
    (!search.value || t.titre.toLowerCase().includes(search.value.toLowerCase())) &&
    (!priorityFilter.value || t.priorite === priorityFilter.value)
  )
}

/* ajouter tâche */
function addTask(section) {

  const titre = newTask[section].trim()
  if (!titre) return

  Inertia.post(`/projects/${props.project.id}/tasks`, {
    titre,
    priorite: 'moyenne',
    section
  }, {
    preserveScroll: true,
    onSuccess: () => {
      newTask[section] = ''
      Inertia.reload({ only: ['project'] })
    }
  })
}

/* update statut */
function updateTaskStatus(task) {
  Inertia.put(`/tasks/${task.id}/status`,
    { statut: task.statut },
    { preserveState: true }
  )
}

/* priorité badge */
function priorityClass(p) {
  return {
    faible: 'bg-green-100 text-green-700',
    moyenne: 'bg-yellow-100 text-yellow-700',
    elevee: 'bg-red-100 text-red-700'
  }[p] || 'bg-gray-100 text-gray-800'
}

/* statut badge */
function statusClass(s) {
  return {
    a_faire: 'bg-gray-300 text-gray-800',
    en_cours: 'bg-blue-200 text-blue-800',
    en_attente: 'bg-yellow-200 text-yellow-800',
    terminee: 'bg-green-300 text-green-800',
    annulee: 'bg-pink-300 text-pink-800',
    en_retard: 'bg-red-300 text-red-800'
  }[s] || 'bg-gray-100 text-gray-800'
}

/* couleur date */
function dueDateClass(date) {

  if (!date) return 'text-gray-400'

  const diff = (new Date(date) - new Date()) / 86400000

  if (diff < 0) return 'text-red-600 font-semibold'
  if (diff <= 3) return 'text-yellow-600 font-semibold'

  return 'text-gray-600'
}

/* format date */
function formatDate(date) {
  if (!date) return '-'
  return new Date(date).toLocaleDateString()
}

/* reset filtres */
function resetFilters() {
  search.value = ''
  priorityFilter.value = ''
  Inertia.reload({ only: ['project'] })
}

/* signaler problème */
function reportTask(task) {

  Swal.fire({
    title: 'Signaler un problème',
    input: 'textarea',
    inputPlaceholder: 'Décrivez le problème rencontré...',
    showCancelButton: true,
    confirmButtonText: 'Envoyer',
    cancelButtonText: 'Annuler',
    preConfirm: (message) => {
      if (!message) {
        Swal.showValidationMessage('Le message est obligatoire')
      }
      return message
    }
  }).then((result) => {

    if (result.isConfirmed) {

      Inertia.post(`/tasks/${task.id}/report`, {
        message: result.value
      }, {
        onSuccess: () => {
          Swal.fire({
            icon: 'success',
            title: 'Envoyé',
            text: 'Le problème a été transmis à l’admin',
            timer: 2000,
            showConfirmButton: false
          })
        }
      })

    }

  })
}

</script>