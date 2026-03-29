<template>
  <div class="flex min-h-screen bg-gray-50 overflow-hidden">

    <!-- SIDEBAR -->
    <transition name="slide">
      <Sidebar
        v-if="sidebarOpen"
        class="fixed inset-y-0 left-0 w-64 z-50 bg-white shadow-xl"
        :authUser="authUser"
        :notifications="notifications"
      />
    </transition>

    <!-- OVERLAY MOBILE -->
    <div
      v-if="sidebarOpen && isMobile"
      class="fixed inset-0 bg-black/30 z-40 md:hidden"
      @click="sidebarOpen = false"
    ></div>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col transition-all duration-300" :class="{ 'md:ml-64': sidebarOpen }">
      <Header
        @toggle-sidebar="toggleSidebar"
        :authUser="authUser"
        :notifications="notifications"
      />

      <main class="flex-1 p-6 overflow-auto">
        <slot />
      </main>
      <!-- footer -->
  <footer class="border-t border-gray-200 bg-gray-50 p-4 text-center text-gray-500 text-sm">
  © {{ new Date().getFullYear() }} <span class="font-semibold text-gray-700">TechSysMedia</span>.  
  Tous droits réservés.
</footer>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount, watch } from 'vue'
import Sidebar from '@/Components/User/Sidebar.vue'
import Header from '@/Components/User/Header.vue'

const props = defineProps({
  authUser: Object,
  notifications: Array
})

const sidebarOpen = ref(true)
const isMobile = ref(window.innerWidth < 768)

function handleResize() {
  isMobile.value = window.innerWidth < 768
}

onMounted(() => {
  window.addEventListener('resize', handleResize)
})
onBeforeUnmount(() => {
  window.removeEventListener('resize', handleResize)
})

watch(isMobile, (val) => {
  if (val) sidebarOpen.value = false // mobile fermé
  else sidebarOpen.value = true     // desktop ouvert
})

function toggleSidebar() {
  sidebarOpen.value = !sidebarOpen.value
}
</script>
<style>
.slide-enter-active,
.slide-leave-active {
  transition: transform 0.3s ease;
}
.slide-enter-from,
.slide-leave-to {
  transform: translateX(-100%);
}
</style>
