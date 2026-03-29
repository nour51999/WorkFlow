import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useDarkModeStore = defineStore('darkMode', () => {
    const dark = ref(false) // état dark mode
    function toggle() {
        dark.value = !dark.value
    }
    return { dark, toggle }
})
