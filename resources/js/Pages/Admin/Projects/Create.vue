<template>
  <AdminLayout :authUser="authUser" :notifications="notifications">
    <div class="max-w-xl mx-auto bg-white rounded-xl p-6 shadow-indigo transition-all duration-300 hover:shadow-2xl">
      <h1 class="text-2xl font-bold mb-6 text-indigo-600">Créer un projet</h1>

      <form @submit.prevent="submit" class="space-y-4">
        <div class="fade-card">
          <label class="block text-gray-700 font-medium mb-1">Titre</label>
          <input v-model="form.titre" type="text" class="w-full border rounded-xl px-4 py-2"/>
          <p v-if="errors.titre" class="text-red-500 text-sm">{{ errors.titre }}</p>
        </div>

        <div class="fade-card">
          <label class="block text-gray-700 font-medium mb-1">Description</label>
          <textarea v-model="form.description" class="w-full border rounded-xl px-4 py-2"></textarea>
        </div>

        <div class="grid grid-cols-2 gap-4 fade-card">
          <div>
            <label class="block text-gray-700 font-medium mb-1">Date début</label>
            <input v-model="form.date_debut" type="date" class="w-full border rounded-xl px-4 py-2"/>
          </div>
          <div>
            <label class="block text-gray-700 font-medium mb-1">Date fin</label>
            <input v-model="form.date_fin" type="date" class="w-full border rounded-xl px-4 py-2"/>
          </div>
        </div>

        <div class="fade-card">
          <label class="block text-gray-700 font-medium mb-1">Priorité</label>
          <select v-model="form.priorite" class="w-full border rounded-xl px-4 py-2">
            <option value="faible">Faible</option>
            <option value="moyenne">Moyenne</option>
            <option value="elevee">Élevée</option>
          </select>
        </div>

        <div class="flex justify-end gap-3 mt-4 fade-card">
          <Link href="/admin/projects" class="px-4 py-2 rounded-xl border hover:bg-gray-100 transition">Annuler</Link>
          <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-xl hover:scale-105 transform transition-all duration-300">
            Créer
          </button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Inertia } from '@inertiajs/inertia';
import { reactive } from 'vue';
import { Link } from '@inertiajs/inertia-vue3';

const props = defineProps({
  authUser: Object,
  notifications: Array
});

const form = reactive({
  titre: '',
  description: '',
  date_debut: '',
  date_fin: '',
  priorite: 'faible'
});

const errors = reactive({});

function submit() {
  Inertia.post('/admin/projects', form, {
    onError: (e) => Object.assign(errors, e)
  });
}
</script>

<style scoped>
/* Shadow indigo et hover */
.shadow-indigo {
  box-shadow: 0 4px 15px rgba(99,102,241,0.3);
  transition: all 0.3s ease;
}
.shadow-indigo:hover {
  box-shadow: 0 10px 30px rgba(99,102,241,0.5);
}

/* Animation cascade des champs */
.fade-card {
  opacity: 0;
  transform: translateY(20px);
  animation: fadeUp 0.5s forwards;
  animation-delay: 0.1s;
}
@keyframes fadeUp {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
