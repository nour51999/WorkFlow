<template>
  <div>
    <h1>Résultats pour "{{ query }}"</h1>

    <div v-if="projects.length">
      <h2>Projets</h2>
      <ul>
        <li v-for="p in projects" :key="p.id">{{ p.titre }}</li>
      </ul>
    </div>

    <div v-if="tasks.length">
      <h2>Tâches</h2>
      <ul>
        <li v-for="t in tasks" :key="t.id">{{ t.titre }}</li>
      </ul>
    </div>

    <div v-if="users.length">
      <h2>Utilisateurs</h2>
      <ul>
        <li v-for="u in users" :key="u.id">{{ u.name }}</li>
      </ul>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  query: String,
  projects: Array,
  tasks: Array,
  users: Array,
})
</script>
