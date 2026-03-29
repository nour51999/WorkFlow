<template>
  <AdminLayout
    :authUser="authUser"
    :users="[]"
    :projects="[]"
    :tasks="[]"
    :notifications="[]"
  >
    <div class="max-w-xl mx-auto bg-white shadow-lg rounded-xl p-6">
      <h1 class="text-2xl font-semibold text-gray-700 mb-6">Créer un utilisateur</h1>

      <form @submit.prevent="submit" class="space-y-4">
        <!-- Nom -->
        <div>
          <label class="block text-gray-700 font-medium mb-1">Nom</label>
          <input
            v-model="form.name"
            type="text"
            placeholder="Nom complet"
            class="w-full border border-gray-300 rounded-xl px-4 py-2
                   focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                   transition duration-200 ease-in-out"
          />
          <p v-if="errors.name" class="text-red-500 text-sm mt-1">{{ errors.name }}</p>
        </div>

        <!-- Email -->
        <div>
          <label class="block text-gray-700 font-medium mb-1">Email</label>
          <input
            v-model="form.email"
            type="email"
            placeholder="Email"
            class="w-full border border-gray-300 rounded-xl px-4 py-2
                   focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                   transition duration-200 ease-in-out"
          />
          <p v-if="errors.email" class="text-red-500 text-sm mt-1">{{ errors.email }}</p>
        </div>

        <!-- Password -->
        <div>
          <label class="block text-gray-700 font-medium mb-1">Mot de passe</label>
          <input
            v-model="form.password"
            type="password"
            placeholder="Mot de passe"
            class="w-full border border-gray-300 rounded-xl px-4 py-2
                   focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                   transition duration-200 ease-in-out"
          />
          <p v-if="errors.password" class="text-red-500 text-sm mt-1">{{ errors.password }}</p>
        </div>

        <!-- Role -->
        <div>
          <label class="block text-gray-700 font-medium mb-1">Role</label>
          <select
            v-model="form.role"
            class="w-full border border-gray-300 rounded-xl px-4 py-2
                   focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                   transition duration-200 ease-in-out"
          >
            <option value="user">Utilisateur</option>
            <option value="admin">Admin</option>
          </select>
          <p v-if="errors.role" class="text-red-500 text-sm mt-1">{{ errors.role }}</p>
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-3 mt-4">
          <Link
            href="/admin/users"
            class="px-4 py-2 rounded-xl border border-gray-300 shadow-sm
                   hover:bg-gray-100 transition transform hover:-translate-y-1 hover:scale-105"
          >
            Annuler
          </Link>
          <button
            type="submit"
            class="px-4 py-2 rounded-xl bg-indigo-600 text-white shadow-lg
                   hover:bg-indigo-700 transition transform hover:-translate-y-1 hover:scale-105"
          >
            Créer
          </button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Link } from '@inertiajs/inertia-vue3';
import { Inertia } from '@inertiajs/inertia';

export default {
  props: ['authUser'],
  components: { AdminLayout, Link },
  data() {
    return {
      form: {
         name: '',
          email: '', 
          password: '',
           role: 'user' },
      errors: {},
    };
  },
  methods: {
    submit() {
      this.errors = {};
      Inertia.post('/admin/users', this.form, {
        onError: (errors) => this.errors = errors,
        onSuccess: () => {
          this.form = { name: '', email: '', password: '', role: 'user' };
        },
      });
    },
  },
};
</script>

<style scoped>
/* Optional: transitions supplémentaires pour mobile */
input, select {
  transition: all 0.2s ease-in-out;
}
</style>
