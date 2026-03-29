<template>
  <header class="h-16 bg-white shadow flex items-center px-6 sticky top-0 z-30">

    <!-- ☰ MENU (visible desktop & mobile) -->
    <button
      @click="$emit('toggle-sidebar')"
      class="text-gray-600 hover:text-indigo-600 transition-transform hover:scale-110"
    >
      <svg xmlns="http://www.w3.org/2000/svg"
           class="h-7 w-7"
           fill="none"
           viewBox="0 0 24 24"
           stroke="currentColor">
        <path stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </button>

    <!--  RECHERCHE (desktop uniquement) -->
    <div class="relative w-96 mx-6 hidden md:block">
      <input
        v-model="query"
        @input="search"
        placeholder="Rechercher tâches, projets, utilisateurs..."
        class="w-full px-4 py-2 rounded-xl border border-gray-300
               focus:ring-2 focus:ring-indigo-500 focus:outline-none text-sm"
      />
      <div v-if="resultsOpen"
           class="absolute mt-2 w-full bg-white shadow-xl rounded-xl border z-50 max-h-96 overflow-y-auto">
        <div v-if="loading" class="p-4 text-sm text-gray-500">Recherche...</div>

        <div v-else>
          <!-- Projets -->
          <template v-if="results.projects.length">
            <p class="px-4 py-2 text-xs font-semibold text-gray-400">Projets</p>
            <div v-for="p in results.projects"
                 :key="p.id"
                 @click="goToProject(p.id)"
                 class="px-4 py-2 hover:bg-indigo-50 cursor-pointer text-sm">
              {{ p.titre }}
            </div>
          </template>

          <!-- Tâches -->
          <template v-if="results.tasks.length">
            <p class="px-4 py-2 text-xs font-semibold text-gray-400">Tâches</p>
            <div v-for="t in results.tasks"
                 :key="t.id"
                 @click="goToTask(t.project_id)"
                 class="px-4 py-2 hover:bg-indigo-50 cursor-pointer text-sm">
              {{ t.titre }}
            </div>
          </template>

          <!-- Utilisateurs -->
          <template v-if="results.users.length">
            <p class="px-4 py-2 text-xs font-semibold text-gray-400">Utilisateurs</p>
            <div v-for="u in results.users"
                 :key="u.id"
                 @click="goToUser(u.id)"
                 class="px-4 py-2 hover:bg-indigo-50 cursor-pointer text-sm">
              {{ u.name }}
            </div>
          </template>

          <div v-if="!results.projects.length && !results.tasks.length && !results.users.length"
               class="p-4 text-sm text-gray-500">
            Aucun résultat
          </div>
        </div>
      </div>
    </div>

    <!-- DROITE : notifications + user -->
    <div class="ml-auto flex items-center gap-4">

      <!-- Notifications -->
      <div class="relative">
        <button @click="notifOpen = !notifOpen" class="relative text-indigo-600 hover:text-indigo-700">
          <Bell class="w-6 h-6"/>
          <span v-if="notifications.length"
                class="absolute -top-1 -right-1 bg-red-600 text-white text-xs rounded-full px-1 animate-pulse">
            {{ notifications.length }}
          </span>
        </button>
        <transition name="fade-slide">
          <!-- <div v-if="notifOpen" class="absolute right-0 mt-3 w-72 bg-white shadow-xl rounded-xl p-3 border z-50">
            <p class="text-gray-700 font-semibold mb-2">Notifications</p>
            <div v-if="notifications.length === 0" class="text-gray-500 text-sm">Aucune notification</div>
            <div v-for="n in notifications"
                 :key="n.id"
                 @click="markAsRead(n.id)"
                 class="cursor-pointer p-2 border-b last:border-none text-sm hover:bg-indigo-50 rounded-lg">
              <div>{{ n.message }}</div>
              <div class="text-xs text-gray-400">{{ new Date(n.created_at).toLocaleString() }}</div>
            </div>
          </div> -->
          <div v-if="notifOpen" class="absolute right-0 mt-3 w-80 bg-white shadow-xl rounded-xl border z-50">
  
  <p class="text-gray-700 font-semibold px-4 py-3 border-b">Notifications</p>

  <!-- CONTENU SCROLLABLE -->
  <div class="max-h-80 overflow-y-auto">
    <div v-if="notifications.length === 0" class="text-gray-500 text-sm p-4">
      Aucune notification
    </div>

    <div v-for="n in notifications"
         :key="n.id"
         @click="markAsRead(n.id)"
         class="cursor-pointer p-3 border-b last:border-none text-sm hover:bg-indigo-50">
      <div>{{ n.message }}</div>
      <div class="text-xs text-gray-400">
        {{ new Date(n.created_at).toLocaleString() }}
      </div>
    </div>
  </div>

  <!-- VOIR PLUS -->
  <div class="border-t">
    <button
      @click="goToNotifications"
      class="w-full text-center py-2 text-indigo-600 hover:bg-indigo-50 text-sm font-medium">
      Voir plus
    </button>
  </div>

</div>
        </transition>
      </div>

      <!-- User -->
      <div class="relative">
        <button @click="menuOpen=!menuOpen" class="flex items-center gap-2 text-indigo-600 hover:text-indigo-700">
          <img :src="`https://ui-avatars.com/api/?name=${user.name}&background=6366F1&color=fff`"
               class="w-10 h-10 rounded-full border border-indigo-500 shadow-sm"/>
        </button>
        <transition name="fade-slide">
          <div v-if="menuOpen" class="absolute right-0 mt-3 w-48 bg-white shadow-xl rounded-xl p-2 border">
            <p class="px-3 py-2 text-gray-700 font-semibold border-b">{{ user.name }}</p>
            <button @click="goToProfile" class="w-full text-left px-3 py-2 text-indigo-600 hover:bg-indigo-50 rounded-lg">Profil</button>
            <button @click="logout" class="w-full text-left px-3 py-2 text-red-600 hover:bg-red-50 rounded-lg">Déconnexion</button>
          </div>
        </transition>
      </div>

    </div>

  </header>
</template>

<script setup>
import { ref } from 'vue'
import { Inertia } from '@inertiajs/inertia'
import { usePage } from '@inertiajs/vue3'
import { Bell } from 'lucide-vue-next'
import axios from 'axios'

const page = usePage()
const user = page.props.auth.user
const notifications = page.props.notifications || []

const notifOpen = ref(false)
const menuOpen = ref(false)

// Recherche
const query = ref('')
const loading = ref(false)
const resultsOpen = ref(false)
const results = ref({ tasks: [], projects: [], users: [] })
let timeout = null

function search() {
  if (!query.value.trim()) { resultsOpen.value = false; return }
  clearTimeout(timeout)
  timeout = setTimeout(async () => {
    loading.value = true
    resultsOpen.value = true
    const res = await axios.get('/search', { params: { q: query.value } })
    results.value = res.data
    loading.value = false
  }, 300)
}

function goToProject(id) { reset(); Inertia.get(`/admin/projects/${id}`) }
function goToTask(id) { reset(); Inertia.get(`/admin/projects/${id}`) }
function goToUser(id) { reset(); Inertia.get(`/users/${id}`) }
function reset() { query.value=''; resultsOpen.value=false; }

function markAsRead(id) { Inertia.post(`/notifications/${id}/read`, {}, { preserveScroll:true, preserveState:true }) }
function logout() { Inertia.post('/logout') }
function goToProfile() { menuOpen.value=false; Inertia.get(route('profile.edit')) }
function goToNotifications() {
  notifOpen.value = false
  Inertia.get('/admin/notifications') 
}
</script>

<style>
.fade-slide-enter-active, .fade-slide-leave-active { transition: all 0.25s ease; }
.fade-slide-enter-from { opacity:0; transform:translateY(-8px); }
.fade-slide-leave-to { opacity:0; transform:translateY(-6px); }
.max-h-80::-webkit-scrollbar {
  width: 6px;
}
.max-h-80::-webkit-scrollbar-thumb {
  background: #6366f1;
  border-radius: 10px;
}
</style>
