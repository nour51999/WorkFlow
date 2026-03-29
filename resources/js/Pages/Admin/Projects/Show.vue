<template>
  <AdminLayout
    :authUser="authUser"
    :users="allUsers"
    :projects="[project]"
    :notifications="notifications"
  >
    <h1 class="text-3xl font-bold mb-6 text-indigo-700">
      Projet : {{ project.titre }}

               
    </h1>

    <!-- SECTIONS -->
    
    <div v-for="section in sections" :key="section.key" class="mb-10">
      <div class="flex justify-between items-center mb-3">
        <h2 class="text-lg font-semibold text-indigo-700">{{ section.label }}</h2>
        <button @click="deleteSection(section.key)" class="text-red-500">
          <Trash2 class="w-4 h-4" />
        </button>
      </div>

      <!-- TÂCHES -->
      <div class="space-y-2">
        <!-- EXISTANTES -->
        <div
          v-for="task in tasksBySection(section.key)"
          :key="task.id"
          class="task-row relative"
        >
          <input
            v-model="task.titre"
            @change="updateTask(task)"
            placeholder="… + Ajouter tâche"
            class="task-input"
          />

          <!-- Assigné custom dropdown -->
          <div class="relative w-full">
            <button
              @click="toggleTaskDropdown(task.id)"
              class="task-select flex items-center gap-2 w-full"
            >
              <span
                v-if="task.assigned_to"
                :style="{ backgroundColor: userColor(task.assigned_to) }"
                class="user-badge"
              >
                {{ userInitials(task.assigned_to) }}
              </span>
              <span class="text-sm">
                {{ assignedUserName(task.assigned_to) || 'Assigné' }}
              </span>
            </button>

            <ul
              v-if="openTaskId === task.id"
              class="absolute z-20 bg-white border rounded shadow left-0 top-full mt-1 min-w-[140px]"
            >
              <li
                v-for="u in allUsers"
                :key="u.id"
                @click="selectUser(task, u.id)"
                class="px-3 py-2 hover:bg-indigo-100 cursor-pointer flex items-center gap-2"
              >
                <span
                  :style="{ backgroundColor: userColor(u.id) }"
                  class="user-badge"
                >
                  {{ userInitials(u.id) }}
                </span>
                {{ u.name }}
              </li>
            </ul>
          </div>

          <!-- Priorité -->
          <select
            v-model="task.priorite"
            @change="updateTask(task)"
            class="task-select"
            :class="priorityClass(task.priorite)"
          >
            <option value="faible">Faible</option>
            <option value="moyenne">Moyenne</option>
            <option value="elevee">Élevée</option>
          </select>

          <!-- Statut -->
          <select
            v-model="task.statut"
            @change="updateTask(task)"
            class="task-select"
            :class="statusClass(task.statut)"
          >
            <option value="a_faire">À faire</option>
            <option value="en_cours">En cours</option>
            <option value="en_attente">En attente</option>
            <option value="terminee">Terminée</option>
            <option value="annulee">Annulée</option>
            <option value="en_retard">En retard</option>
          </select>

          <!-- Date fin -->
          <input
            type="date"
            v-model="task.date_fin"
            :min="today"
            @change="updateTask(task)"
            class="task-select"
          />

          <button @click="deleteTask(task.id)" class="text-red-500">
            <Trash2 class="w-4 h-4" />
          </button>
        </div>

        <!-- NOUVELLES TÂCHES -->
        <div
          v-for="(taskInput, index) in newTask[section.key]"
          :key="'new-' + index"
          class="task-row new-task-row relative"
        >
          <input
            v-model="taskInput.titre"
            placeholder="… + Ajouter tâche"
            class="task-input" 
            @input="ensureEmptyRow(section.key)"
          />

          <!-- Assigné custom dropdown pour nouvelle tâche -->
          <div class="relative w-full">
            <button
              @click="toggleTaskDropdown('new-' + index)"
              class="task-select flex items-center gap-2 w-full"
            >
              <span
                v-if="taskInput.assigned_to"
                :style="{ backgroundColor: userColor(taskInput.assigned_to) }"
                class="user-badge"
              >
                {{ userInitials(taskInput.assigned_to) }}
              </span>
              <span class="text-sm">
                {{ assignedUserName(taskInput.assigned_to) || 'Assigné' }}
              </span>
            </button>

            <ul
              v-if="openTaskId === 'new-' + index"
              class="absolute z-20 bg-white border rounded shadow left-0 top-full mt-1 min-w-[140px]"
            >
              <li
                v-for="u in allUsers"
                :key="u.id"
                @click="selectUserNewTask(taskInput, u.id)"
                class="px-3 py-2 hover:bg-indigo-100 cursor-pointer flex items-center gap-2"
              >
                <span
                  :style="{ backgroundColor: userColor(u.id) }"
                  class="user-badge"
                >
                  {{ userInitials(u.id) }}
                </span>
                {{ u.name }}
              </li>
            </ul>
          </div>

          <!-- Priorité -->
          <select
            v-model="taskInput.priorite"
            class="task-select"
            :class="priorityClass(taskInput.priorite)"
          >
            <option value="faible">Faible</option>
            <option value="moyenne">Moyenne</option>
            <option value="elevee">Élevée</option>
          </select>

          <!-- Statut -->
          <select
            v-model="taskInput.statut"
            class="task-select"
            :class="statusClass(taskInput.statut)"
          >
            <option value="a_faire">À faire</option>
            <option value="en_cours">En cours</option>
            <option value="en_attente">En attente</option>
            <option value="terminee">Terminée</option>
              <option value="annulee">Annulée</option>
            <option value="en_retard">En retard</option>
          </select>

          <!-- Date fin -->
          <input
            type="date"
            v-model="taskInput.date_fin"
            :min="today"
            class="task-select"
            @change="onLastFieldChange(section.key, index)"
          />

          <div></div>
        </div>
      </div>
    </div>

    <!-- AJOUT SECTION -->
    <input
      v-model="newSectionLabel"
      @keyup.enter="addSection"
      placeholder="+ Ajouter une section"
      class="w-full mt-6 px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500"
    />

      
  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { reactive, ref, onMounted } from 'vue'
import { Inertia } from '@inertiajs/inertia'
import { Trash2 } from 'lucide-vue-next'

import Swal from 'sweetalert2'


const props = defineProps({
  project: Object,
  authUser: Object,
  notifications: Array,
  allUsers: Array
})

const today = new Date().toISOString().slice(0, 10)
const sections = reactive([])
const newSectionLabel = ref('')
const newTask = reactive({})

onMounted(() => {
  const map = new Map()
  props.project.taches.forEach(t => {
    if (!map.has(t.section)) map.set(t.section, { key: t.section, label: t.section })
  })
  map.forEach(section => {
    sections.push(section)
    newTask[section.key] = [emptyTask()]
  })
})

function emptyTask() {
  return { titre: '', assigned_to: '', priorite: 'moyenne', statut: 'a_faire', date_fin: today }
}

function tasksBySection(key) {
  return props.project.taches.filter(t => t.section === key)
}

function ensureEmptyRow(sectionKey) {
  const tasks = newTask[sectionKey]
  const last = tasks[tasks.length - 1]
  if (last && last.titre.trim() !== '') tasks.push(emptyTask())
}

function onLastFieldChange(sectionKey, index) {
  const tasks = newTask[sectionKey]
  ensureEmptyRow(sectionKey)
  if (index !== tasks.length - 2) return
  const task = tasks[index]
  if (!task.titre.trim()) return
  autoSendTasks(sectionKey)
}

function autoSendTasks(sectionKey) {
  const tasksToSend = newTask[sectionKey].filter(t => t.titre.trim() !== '')
  if (!tasksToSend.length) return

  Inertia.post(
    `/admin/projects/${props.project.id}/tasks/bulk`,
    { section: sectionKey, tasks: tasksToSend },
    { preserveScroll: true, onSuccess: () => { newTask[sectionKey] = [emptyTask()] } }
  )
}

function addSection() {
  if (!newSectionLabel.value.trim()) return
  sections.push({ key: newSectionLabel.value, label: newSectionLabel.value })
  newTask[newSectionLabel.value] = [emptyTask()]
  newSectionLabel.value = ''
}

function deleteSection(key) {
  const index = sections.findIndex(s => s.key === key)
  if (index !== -1) sections.splice(index, 1)
  delete newTask[key]
}

// function deleteTask(id) {
//   Swal.fire({
//     title: 'Supprimer cette tâche ?',
//     showCancelButton: true,
//     confirmButtonText: 'Supprimer',
//     cancelButtonText: 'Annuler'
//   }).then(r => { if (r.isConfirmed) Inertia.delete(`/admin/tasks/${id}`) })
// }




function deleteTask(id) {
  Swal.fire({
    title: 'Voulez-vous vraiment supprimer cette tâche ?',
    showCancelButton: true,
    confirmButtonText: 'Oui, supprimer',
    cancelButtonText: 'Annuler',
    customClass: {
      popup: 'max-w-sm rounded-lg shadow-lg border border-gray-200 p-4',
      title: 'text-indigo-700 text-lg font-semibold text-center',
      confirmButton: 'bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg',
      cancelButton: 'bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg',
      actions: 'flex justify-between mt-4 gap-4'
    },
    buttonsStyling: false,
    reverseButtons: true
  }).then((result) => {
    if (result.isConfirmed) {
      Inertia.delete(`/admin/tasks/${id}`)
    }
  })
}




function updateTask(task) {
  Inertia.put(`/admin/tasks/${task.id}`, task, { preserveScroll: true })
}

function priorityClass(p) {
  return p === 'elevee' ? 'bg-elevee'
       : p === 'moyenne' ? 'bg-moyenne'
       : 'bg-faible'
}

function statusClass(s) {
  return s === 'terminee' ? 'bg-terminee'
       : s === 'en_cours' ? 'bg-en_cours'
       : s === 'en_attente' ? 'bg-en_attente'
        : s === 'annulee' ? 'bg-annulee'
       : s === 'en_retard' ? 'bg-en_retard'
       : 'bg-a_faire'
}

function userInitials(userId) {
  const user = props.allUsers.find(u => u.id === userId)
  if (!user) return ''
  return user.name.split(' ').map(n => n[0].toUpperCase()).join('')
}

function userColor(userId) {
  const colors = ['#f87171', '#34d399', '#60a5fa', '#facc15', '#a78bfa', '#f472b6']
  const index = props.allUsers.findIndex(u => u.id === userId)
  return colors[index % colors.length]
}

// Ref pour gérer le dropdown ouvert
const openTaskId = ref(null)
function toggleTaskDropdown(taskId) {
  openTaskId.value = openTaskId.value === taskId ? null : taskId
}

// Sélection utilisateur tâche existante
function selectUser(task, userId) {
  task.assigned_to = userId
  openTaskId.value = null
  updateTask(task)
}

// Sélection utilisateur nouvelle tâche
function selectUserNewTask(taskInput, userId) {
  taskInput.assigned_to = userId
  openTaskId.value = null
}

// Nom complet utilisateur
function assignedUserName(id) {
  const u = props.allUsers.find(u => u.id === id)
  return u?.name
}
</script>

<style scoped>
.task-row {
  display: grid;
  grid-template-columns: minmax(140px, 1.5fr) repeat(4, minmax(140px, 1fr)) 32px;
  gap: 8px;
  align-items: center;
  padding: 6px 12px;
  border-radius: 0.75rem;
  transition: background-color 0.2s ease;
  position: relative;
}

.task-input {
  height: 36px;
  background: transparent;
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
  outline: none;
  padding: 0 8px;
  font-size: 0.875rem;
  color: #111827;
  transition: border-color 0.2s;
}
.task-input::placeholder { color: #9ca3af; }
.task-input:focus { border-color: #6366f1;
   box-shadow: 0 0 0 2px rgba(99,102,241,0.2); }

.task-select {
  height: 36px;
  border-radius: 0.5rem;
  border: 1px solid #e5e7eb;
  padding: 0 8px;
  font-size: 0.75rem;
  outline: none;
  width: 100%;
  background-color: #f9fafb;
  transition: border-color 0.2s, box-shadow 0.2s;
}
.task-select:hover { border-color: #6366f1;
background-color: #f3f4ff; }
.task-select:focus { border-color: #6366f1;
box-shadow: 0 0 0 2px rgba(99,102,241,0.2); }

.new-task-row { background-color: #f3f4f6; }
.new-task-row .task-input { color: #6b7280; }

.bg-faible { background-color: #dcfce7; color: #15803d; }
.bg-moyenne { background-color: #fef9c3; color: #ca8a04; }
.bg-elevee { background-color: #fee2e2; color: #b91c4b; }

.bg-a_faire { background-color: #f3f4f6; color: #374151; }
.bg-en_cours { background-color: #dbeafe; color: #1d4ed8; }
.bg-en_attente { background-color: #fef3c7; color: #b45309;}
.bg-terminee { background-color: #dcfce7; color: #15803d; }
.bg-annulee { background-color: #dcfce7; color: #c596b0; }
.bg-en_retard { background-color: #dcfce7; color: #801539; }

@media (max-width: 768px) {
  .task-row, .new-task-row { grid-template-columns: 1fr; gap: 4px; }
}

.user-badge {
  display: inline-flex;
  justify-content: center;
  align-items: center;
  width: 24px;
  height: 24px;
  border-radius: 9999px;
  color: white;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;}
</style>
