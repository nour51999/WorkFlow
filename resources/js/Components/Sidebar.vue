<template>
  <div class="flex flex-col h-full bg-white shadow-xl border-r border-gray-200">

  <!-- HEADER LOGO + NOM -->
    <div class="p-6 flex flex-col items-center">
      <!-- Logo entreprise -->
      <img
        class="h-12 w-12 rounded-full object-cover shadow-md border border-gray-300 dark:border-gray-600 mb-2 transform hover:scale-110 transition-all"
        src="/logo-techsys.png"
        alt="Logo de l'entreprise"
      />
      <!-- Nom de l'application -->
      <div class="text-center">
        <span class="text-xl font-extrabold text-gray-800">Work</span>
        <span class="text-xl font-extrabold text-indigo-600">Flow</span>
      </div>
    </div>

    <!-- NAVIGATION -->
    <nav class="mt-4 flex-1 px-4 space-y-1">
      <Link
        v-for="item in menu"
        :key="item.label"
        :href="item.href"
        class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 cursor-pointer
               hover:bg-indigo-50 hover:translate-x-2"
        :class="{ 
          'bg-indigo-100 font-semibold shadow-sm border border-indigo-200': $page.url.startsWith(item.href)
        }"
      >
        <component :is="item.icon"
                   class="w-5 h-5 text-indigo-600 transition-transform duration-300 group-hover:scale-125" />
        <span class="text-gray-700 group-hover:text-indigo-700">
          {{ item.label }}
        </span>
      </Link>
    </nav>

  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import { Home, FolderKanban, CheckCircle, Bell,  UsersRound, Users ,Calendar } from 'lucide-vue-next'

const menu = [
  { label: "Dashboard", href: "/admin/dashboard", icon: Home },
  { label: "Utilisateurs", href: "/admin/users", icon: Users },
  { label: "Projets", href: "/admin/projects", icon: FolderKanban },
  { label: "Tâches", href: "/admin/tasks", icon: CheckCircle },
  { label: "Boite de Réception", href: "admin/notifications", icon: Bell }, 
  // { label: "Équipe", href: "admin/members", icon:  UsersRound },
   // Nouveau menu Planification
  // { label: "Planification", href: "/projects/planning", icon: Calendar },
 
 
]
</script>
