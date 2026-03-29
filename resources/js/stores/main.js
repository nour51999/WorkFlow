// resources/js/stores/main.js
import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useMainStore = defineStore('main', () => {
  const darkMode = ref(false)
  function toggleDarkMode() {
    darkMode.value = !darkMode.value
  }
  return { darkMode, toggleDarkMode }
})
