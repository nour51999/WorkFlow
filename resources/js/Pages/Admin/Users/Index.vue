<template>
  <AdminLayout
    :authUser="authUser"
    :users="users"
    :projects="projects"
    :tasks="tasks"
    :notifications="notifications"
  >
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-semibold text-gray-700 text-indigo-600 text-indigo-600">Liste des utilisateurs</h1>
      <Link
        href="/admin/users/create"
        class="bg-indigo-600 text-white px-4 py-2 rounded-xl shadow-lg
               transition transform hover:-translate-y-1 hover:scale-105 hover:bg-indigo-700"
      >
        Ajouter un utilisateur
      </Link>
    </div>

    <div class="overflow-x-auto bg-white shadow-lg rounded-xl border border-gray-200">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-indigo-100">
          <tr>
            <th class="px-6 py-3 text-left text-indigo-600 font-semibold">Nom</th>
            <th class="px-6 py-3 text-left text-indigo-600 font-semibold">Email</th>
            <th class="px-6 py-3 text-left text-indigo-600 font-semibold">Role</th>
            <th class="px-6 py-3 text-center text-indigo-600 font-semibold">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr v-for="user in users" :key="user.id"
              class="hover:bg-indigo-50 hover:shadow-md rounded-lg transition transform duration-300 ease-in-out hover:-translate-x-1 hover:scale-[1.01]">
            <td class="px-6 py-3" :data-label="'Nom'">{{ user.name }}</td>
            <td class="px-6 py-3" :data-label="'Email'">{{ user.email }}</td>
            <td class="px-6 py-3 capitalize" :data-label="'Role'">{{ user.role }}</td>
            <td class="px-6 py-3 text-center flex justify-center items-center gap-6" :data-label="'Actions'">
        
            
              
  <!-- Modifier -->
  <div class="relative group">
    <Link :href="`/admin/users/${user.id}/edit`" class="text-yellow-500 hover:text-yellow-700">
      <Edit2 class="w-6 h-6 transition-transform transform group-hover:scale-110" />
    </Link>
    <div class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 rounded bg-gray-800 text-white text-xs opacity-0 group-hover:opacity-100 transition-opacity">
      Modifier
    </div>
  </div>

  <!-- Supprimer -->
  <div class="relative group">
    <button @click="deleteUser(user.id)" class="text-red-500 hover:text-red-700">
      <Trash2 class="w-6 h-6 transition-transform transform group-hover:scale-110" />
    </button>
    <div class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 rounded bg-gray-800 text-white text-xs opacity-0 group-hover:opacity-100 transition-opacity">
      Supprimer
    </div>
  </div>
            </td>
            
          </tr>
        </tbody>
      </table>
    </div>
  </AdminLayout>
</template>

<script>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Link } from '@inertiajs/inertia-vue3';
import { Inertia } from '@inertiajs/inertia';
import { Edit2, Trash2 } from 'lucide-vue-next';
import Swal from 'sweetalert2'

export default {
  props: ['authUser', 'users', 'projects', 'tasks', 'notifications'],
  components: { AdminLayout, Link, Edit2, Trash2 },

  methods: {
 deleteUser(id){
  Swal.fire({
    title: 'Voulez-vous vraiment supprimer User',
   
    showCancelButton: true,
    confirmButtonText: 'Oui, supprimer',
    cancelButtonText: 'Annuler',
    customClass: {
      popup: 'max-w-sm rounded-l shadow-lg border border-gray-200 p-3', // largeur réduite + padding
      title: 'text-indigo-700 text-lg font-semibold text-center',
      confirmButton: 'bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg',
      cancelButton: 'bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg',
      actions: 'flex justify-between mt-4 gap-4' // espace entre les boutons
    },
    buttonsStyling: false,
    reverseButtons: true
  }).then((result) => {
    if (result.isConfirmed) {
     Inertia.delete(`/admin/users/${id}`);
       
      
    }
  })
}











    
  }
};
</script>


<style scoped>
/* Mobile responsive avec data-label */
@media (max-width: 640px) {
  table thead { display: none; }
  table tbody tr { display: block; margin-bottom: 1rem; }
  table tbody tr td {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem;
    border-bottom: 1px solid #e5e7eb;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  table tbody tr td::before {
    content: attr(data-label);
    font-weight: 600;
    text-transform: uppercase;
    color: #4b5563;
  }
  table tbody tr td:last-child { border-bottom: 0; }
}
</style>
