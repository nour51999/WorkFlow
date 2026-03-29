<template>
  <AdminLayout :authUser="authUser" :notifications="notifications">
    <div class="max-w-xl mx-auto bg-white shadow-lg rounded-xl p-6">
      <h1 class="text-2xl font-bold mb-6">Créer un utilisateur</h1>
      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <label class="block text-gray-700 font-medium mb-1">Nom</label>
          <input v-model="form.name" type="text" placeholder="Nom complet"
            class="w-full border border-gray-300 rounded-xl px-4 py-2
                   focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                   transition duration-200 ease-in-out" />
          <p v-if="errors.name" class="text-red-500 text-sm">{{ errors.name }}</p>
        </div>
 <!-- Email -->
        <div>
          <label class="block text-gray-700 font-medium mb-1">Email</label>
          <input v-model="form.email" type="email" 
            placeholder="Email"
            class="w-full border border-gray-300 rounded-xl px-4 py-2
                   focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                   transition duration-200 ease-in-out">
                     <p v-if="errors.email" class="text-red-500 text-sm">{{ errors.email }}</p>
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

        

          <div class="flex justify-end gap-3 mt-4">
          <Link href="/admin/users" class="px-4 py-2 rounded-xl border">Annuler</Link>
          <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-xl">Enregistrer</button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { reactive } from 'vue'
import { Inertia } from '@inertiajs/inertia'
import { Link } from '@inertiajs/inertia-vue3'

const props = defineProps({
  authUser: Object,
  notifications: Array,
  user: Object // le projet existant
})

const form = reactive({
  name: props.user.name,
  email: props.user.email,
  password: "",
  role: props.user.role,
  
})

const errors = reactive({})


function submit() {
  Inertia.put(`/admin/users/${props.user.id}`, form, {
    onError: (e) => Object.assign(errors, e),
    // NE PAS mettre preserveState: true ici, sinon Inertia reste sur la même page
  });
}



</script>