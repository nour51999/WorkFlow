<template>
  <UserLayout :authUser="$page.props.auth.user" :notifications="notifications">

    <h1 class="text-2xl font-bold text-gray-700 mb-6 text-indigo-600">Mon Tableau de bord</h1>

    <!-- Cards statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

      <!-- Projets -->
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
            <p class="text-4xl font-extrabold text-green-700">{{ stats.projects }}</p>
          </div>
        </div>
      </div>

      <!-- Tâches -->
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
            <p class="text-4xl font-extrabold text-purple-700">{{ stats.tasks }}</p>
          </div>
        </div>
      </div>

      <!-- Notifications -->
      <div
        class="group relative bg-white border border-gray-200 shadow-lg rounded-2xl p-6
               hover:shadow-2xl hover:-translate-y-1 transition duration-300 overflow-hidden">
        <div class="absolute inset-0 opacity-0 group-hover:opacity-30 
                    bg-gradient-to-br from-purple-200/30 to-purple-400/30 blur-xl transition"></div>
        <Bell class="absolute top-0 right-0 w-28 h-28 text-purple-600 opacity-10
                        group-hover:opacity-20 rotate-12 transition" />
        <Bell class="w-8 h-8 text-yellow-500 animate-ping absolute top-2 right-2 opacity-20" />
        <div>
          <h2 class="text-gray-500 text-sm">Notifications</h2>
          <p class="text-3xl font-bold text-yellow-600">{{ notifications.length }}</p>
        </div>
      </div>

    </div>

    <!-- Derniers projets, dernières tâches et tâches en retard -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-10">

      <!-- Derniers projets -->
      <div
        class="group relative bg-white shadow-xl p-6 rounded-2xl border hover:shadow-2xl hover:-translate-y-1 transition duration-300 overflow-hidden">
        <div class="absolute inset-0 opacity-0 group-hover:opacity-30 
                    bg-gradient-to-br from-green-200/30 to-green-400/30 blur-xl transition"></div>
        <div class="flex items-center gap-2 mb-4">
          <FolderKanban class="w-6 h-6 text-green-600" />
          <h2 class="text-xl font-semibold text-gray-700">Derniers projets</h2>
        </div>
        <div v-for="p in lastProjects" :key="p.id"
             class="flex items-center justify-between border-b py-3 px-2 cursor-pointer
                    hover:bg-indigo-50 hover:scale-105 hover:shadow-md rounded-xl
                    transition-all duration-300 transform">
          <div class="flex items-center gap-3">
            <FolderKanban class="w-5 h-5 text-green-500 opacity-70" />
            <div>
              <p class="font-medium text-gray-700">{{ p.titre }}</p>
              <p class="text-sm text-gray-500 capitalize">Priorité : {{ p.priorite }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Dernières tâches -->
      <div
        class="group relative bg-white shadow-xl p-6 rounded-2xl border hover:shadow-2xl hover:-translate-y-1 transition duration-300 overflow-hidden">
        <div class="absolute inset-0 opacity-0 group-hover:opacity-30 
                    bg-gradient-to-br from-purple-200/30 to-purple-400/30 blur-xl transition"></div>
        <div class="flex items-center gap-2 mb-4">
          <CheckCircle class="w-6 h-6 text-purple-600" />
          <h2 class="text-xl font-semibold text-gray-700">Dernières tâches</h2>
        </div>
        <div v-for="t in lastTasks" :key="t.id"
             class="flex items-center justify-between border-b py-3 px-2 cursor-pointer
                    hover:bg-green-50 hover:scale-105 hover:shadow-md rounded-xl
                    transition-all duration-300 transform">
          <div class="flex items-center gap-3">
            <CheckCircle class="w-5 h-5 text-purple-500 opacity-70" />
            <div>
              <p class="font-medium text-gray-700">{{ t.titre }}</p>
              <p class="text-sm text-gray-500 capitalize">{{ t.statut }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Tâches en retard -->
      <div
        class="group relative bg-white shadow-xl p-6 rounded-2xl border hover:shadow-2xl hover:-translate-y-1 transition duration-300 overflow-hidden">
        <div class="absolute inset-0 opacity-0 group-hover:opacity-30 
                    bg-gradient-to-br from-red-200/30 to-red-400/30 blur-xl transition"></div>
        <div class="flex items-center gap-2 mb-4">
          <CheckCircle class="w-6 h-6 text-red-600" />
          <h2 class="text-xl font-semibold text-gray-700">Tâches en retard</h2>
        </div>
        <div v-for="t in overdueTasks" :key="t.id"
             class="flex items-center justify-between border-b py-3 px-2 cursor-pointer
                    hover:bg-red-50 hover:scale-105 hover:shadow-md rounded-xl
                    transition-all duration-300 transform">
          <div class="flex items-center gap-3">
            <CheckCircle class="w-5 h-5 text-red-500 opacity-70" />
            <div>
              <p class="font-medium text-gray-700">{{ t.titre }}</p>
              <p class="text-sm text-red-600 capitalize">{{ t.statut }}</p>
            </div>
          </div>
        </div>
      </div>

    </div>

  </UserLayout>
</template>

<script setup>
import UserLayout from '@/Layouts/UserLayout.vue';
import { FolderKanban, CheckCircle, Bell } from 'lucide-vue-next';

const props = defineProps({
  stats: Object,
  lastProjects: Array,
  lastTasks: Array,
  overdueTasks: Array,
  notifications: Array
});
</script>

<style>
/* Animations supplémentaires */
.animate-ping {
  animation: ping 1s cubic-bezier(0, 0, 0.2, 1) infinite;
}
.animate-bounce {
  animation: bounce 1s infinite;
}
.animate-pulse {
  animation: pulse 1.5s infinite;
}
</style>
