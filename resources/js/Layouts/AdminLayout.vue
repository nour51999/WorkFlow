<template>
  <div class="flex min-h-screen bg-gray-50 overflow-hidden">

    <!-- SIDEBAR -->
    <transition name="slide">
      <Sidebar
        v-if="sidebarOpen"
        class="fixed inset-y-0 left-0 w-64 z-50 bg-white shadow-xl"
      />
    </transition>

    <!-- OVERLAY (mobile seulement) -->
    <div
      v-if="sidebarOpen"
      class="fixed inset-0 bg-black/30 z-40 md:hidden"
      @click="sidebarOpen = false"
    ></div>


    <!-- MAIN -->
    <div
      class="flex-1 flex flex-col transition-all duration-300"
      :class="{ 'md:ml-64': sidebarOpen }"
    >
      <!-- HEADER -->
      <Header @toggle-sidebar="toggleSidebar" />

      <!-- PAGE -->
      <main class="flex-1 p-6 overflow-auto">
        <slot />
      </main>
      <!-- FOOTER -->
  <footer class="border-t border-gray-200 bg-white p-4 text-center text-gray-400 text-xs">
    © 2025 TechSysMedia
  </footer>

    </div>

  </div>
</template>

<script setup>
import { ref } from 'vue'
import Sidebar from '@/Components/Sidebar.vue'
import Header from '@/Components/Header.vue'

const sidebarOpen = ref(true) // ouvert par défaut desktop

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
