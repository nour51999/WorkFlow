<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Head } from '@inertiajs/vue3'
import { User, FolderKanban, CheckCircle } from 'lucide-vue-next'
import { ref, onMounted } from 'vue'

const props = defineProps({
  stats: Object,
  lastProjects: Array,
  lastUsers: Array,
  lastTasks: Array
})

// Compteurs animés
const usersCount = ref(0)
const projectsCount = ref(0)
const tasksCount = ref(0)

function animate(target, variable) {
  let current = 0
  const step = Math.ceil(target / 50)

  const interval = setInterval(() => {
    current += step
    if (current >= target) {
      variable.value = target
      clearInterval(interval)
    } else {
      variable.value = current
    }
  }, 20)
}

onMounted(() => {
  animate(props.stats.users, usersCount)
  animate(props.stats.projects, projectsCount)
  animate(props.stats.tasks, tasksCount)
})
</script>

<template>
  <Head title="Dashboard Admin" />

  <AdminLayout>
    <div class="space-y-10">

      <h1 class="text-4xl font-bold text-gray-800 tracking-tight text-indigo-600">
         Tableau de bord Administrateur
      </h1>

      <!-- ===== STAT CARDS ===== -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- USERS -->
        <div
          class="group relative bg-white border border-gray-200 shadow-lg rounded-2xl p-6
                 hover:shadow-2xl hover:-translate-y-1 transition duration-300 overflow-hidden">
          <div class="absolute inset-0 opacity-0 group-hover:opacity-30 
                      bg-gradient-to-br from-indigo-200/30 to-indigo-400/30 blur-xl transition"></div>
          <User class="absolute top-0 right-0 w-28 h-28 text-indigo-600 opacity-10
                       group-hover:opacity-20 rotate-12 transition" />

          <div class="flex items-center gap-4 relative">
            <div class="bg-indigo-600 text-white p-3 rounded-xl shadow group-hover:scale-110 transition">
              <User class="w-7 h-7" />
            </div>
            <div>
              <h2 class="text-gray-500 text-sm">Utilisateurs</h2>
              <p class="text-4xl font-extrabold text-indigo-700">{{ usersCount }}</p>
            </div>
          </div>
        </div>

        <!-- PROJECTS -->
        <div
          class="group relative bg-white border border-gray-200 shadow-lg rounded-2xl p-6
                 hover:shadow-2xl hover:-translate-y-1 transition duration-300 overflow-hidden">
          <div class="absolute inset-0 opacity-0 group-hover:opacity-30 
                      bg-gradient-to-br from-green-200/30 to-green-400/30 blur-xl transition"></div>
          <FolderKanban class="absolute top-0 right-0 w-28 h-28 text-green-600 opacity-10
                              group-hover:opacity-20 rotate-12 transition" />

          <div class="flex items-center gap-4 relative">
            <div class="bg-green-600 text-white p-3 rounded-xl shadow group-hover:scale-110 transition">
              <FolderKanban class="w-7 h-7" />
            </div>
            <div>
              <h2 class="text-gray-500 text-sm">Projets</h2>
              <p class="text-4xl font-extrabold text-green-700">{{ projectsCount }}</p>
            </div>
          </div>
        </div>

        <!-- TASKS -->
        <div
          class="group relative bg-white border border-gray-200 shadow-lg rounded-2xl p-6
                 hover:shadow-2xl hover:-translate-y-1 transition duration-300 overflow-hidden">
          <div class="absolute inset-0 opacity-0 group-hover:opacity-30 
                      bg-gradient-to-br from-purple-200/30 to-purple-400/30 blur-xl transition"></div>
          <CheckCircle class="absolute top-0 right-0 w-28 h-28 text-purple-600 opacity-10
                              group-hover:opacity-20 rotate-12 transition" />

          <div class="flex items-center gap-4 relative">
            <div class="bg-purple-600 text-white p-3 rounded-xl shadow group-hover:scale-110 transition">
              <CheckCircle class="w-7 h-7" />
            </div>
            <div>
              <h2 class="text-gray-500 text-sm">Tâches</h2>
              <p class="text-4xl font-extrabold text-purple-700">{{ tasksCount }}</p>
            </div>
          </div>
        </div>

      </div>

      <!-- ===== LISTES ANIMÉES ===== -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- PROJETS -->
        <div
          class="group relative bg-white shadow-xl p-6 rounded-2xl border hover:shadow-2xl hover:-translate-y-1 transition duration-300 overflow-hidden">
          <div class="absolute inset-0 opacity-0 group-hover:opacity-30 
                      bg-gradient-to-br from-green-200/30 to-green-400/30 blur-xl transition"></div>
          <div class="flex items-center gap-2 mb-4">
            <FolderKanban class="w-6 h-6 text-green-600" />
            <h2 class="text-xl font-semibold text-gray-700">Derniers projets</h2>
          </div>

          <div v-for="p in lastProjects" :key="p.id"
               class="flex items-center justify-between border-b py-3 hover:bg-gray-50 rounded-md transition">
            <div>
              <p class="font-medium">{{ p.titre }}</p>
              <p class="text-sm text-gray-500">Priorité : {{ p.priorite }}</p>
            </div>
            <FolderKanban class="w-5 h-5 text-green-500 opacity-70" />
          </div>
        </div>

        <!-- USERS -->
        <div
          class="group relative bg-white shadow-xl p-6 rounded-2xl border hover:shadow-2xl hover:-translate-y-1 transition duration-300 overflow-hidden">
          <div class="absolute inset-0 opacity-0 group-hover:opacity-30 
                      bg-gradient-to-br from-indigo-200/30 to-indigo-400/30 blur-xl transition"></div>
          <div class="flex items-center gap-2 mb-4">
            <User class="w-6 h-6 text-indigo-600" />
            <h2 class="text-xl font-semibold text-gray-700">Derniers utilisateurs</h2>
          </div>

          <div v-for="u in lastUsers" :key="u.id"
               class="flex items-center justify-between border-b py-3 hover:bg-gray-50 rounded-md transition">
            <div>
              <p class="font-medium">{{ u.name }}</p>
              <p class="text-sm text-gray-500">{{ u.email }}</p>
            </div>
            <User class="w-5 h-5 text-indigo-500 opacity-70" />
          </div>
        </div>

        <!-- TASKS -->
        <div
          class="group relative bg-white shadow-xl p-6 rounded-2xl border hover:shadow-2xl hover:-translate-y-1 transition duration-300 overflow-hidden">
          <div class="absolute inset-0 opacity-0 group-hover:opacity-30 
                      bg-gradient-to-br from-purple-200/30 to-purple-400/30 blur-xl transition"></div>
          <div class="flex items-center gap-2 mb-4">
            <CheckCircle class="w-6 h-6 text-purple-600" />
            <h2 class="text-xl font-semibold text-gray-700">Dernières tâches</h2>
          </div>

          <div v-for="t in lastTasks" :key="t.id"
               class="flex items-center justify-between border-b py-3 hover:bg-gray-50 rounded-md transition">
            <div>
              <p class="font-medium">{{ t.titre }}</p>
              <p class="text-sm text-gray-500">{{ t.statut }}</p>
            </div>
            <CheckCircle class="w-5 h-5 text-purple-500 opacity-70" />
          </div>
        </div>

      </div>

    </div>
  </AdminLayout>
</template>
