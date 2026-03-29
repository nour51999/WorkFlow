<template>
  <AdminLayout :authUser="authUser" :notifications="notifications">
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

      <!-- TITRE -->
      <h1 class="text-3xl font-bold text-gray-800 tracking-tight mb-6  text-indigo-600">
         Mon profil
      </h1>

      <!-- Mettre à jour les informations du profil -->
      <div
        class="group relative bg-white shadow-lg rounded-2xl p-6 sm:p-8 border border-gray-200
               hover:shadow-2xl hover:-translate-y-1 transition duration-300 overflow-hidden"
      >
        <div class="absolute top-4 right-4 opacity-10 group-hover:opacity-20 transition">
          <svg class="w-12 h-12 text-indigo-400" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10 2a8 8 0 108 8 8 8 0 00-8-8zm1 12H9v-2h2zm0-4H9V6h2z"/>
          </svg>
        </div>

        <h2 class="text-xl font-semibold text-gray-700 mb-4 flex items-center gap-2">
          <svg class="w-5 h-5 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10 2a8 8 0 108 8 8 8 0 00-8-8zm1 12H9v-2h2zm0-4H9V6h2z"/>
          </svg>
          Mettre à jour mes informations
        </h2>

        <UpdateProfileInformationForm
          :must-verify-email="mustVerifyEmail"
          :status="status"
          class="max-w-xl"
        />
      </div>

      <!-- Changer le mot de passe -->
      <div
        class="group relative bg-white shadow-lg rounded-2xl p-6 sm:p-8 border border-gray-200
               hover:shadow-2xl hover:-translate-y-1 transition duration-300 overflow-hidden"
      >
        <div class="absolute top-4 right-4 opacity-10 group-hover:opacity-20 transition">
          <svg class="w-12 h-12 text-green-400" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10 2a8 8 0 108 8 8 8 0 00-8-8zm1 12H9v-2h2zm0-4H9V6h2z"/>
          </svg>
        </div>

        <h2 class="text-xl font-semibold text-gray-700 mb-4 flex items-center gap-2">
          <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10 2a8 8 0 108 8 8 8 0 00-8-8zm1 12H9v-2h2zm0-4H9V6h2z"/>
          </svg>
          Changer le mot de passe
        </h2>

        <UpdatePasswordForm class="max-w-xl" />
      </div>

      <!-- Supprimer le compte -->
      <div
        class="group relative bg-white shadow-lg rounded-2xl p-6 sm:p-8 border border-gray-200
               hover:shadow-2xl hover:-translate-y-1 transition duration-300 overflow-hidden"
      >
        <div class="absolute top-4 right-4 opacity-10 group-hover:opacity-20 transition">
          <svg class="w-12 h-12 text-red-400" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10 2a8 8 0 108 8 8 8 0 00-8-8zm1 12H9v-2h2zm0-4H9V6h2z"/>
          </svg>
        </div>

        <h2 class="text-xl font-semibold text-gray-700 mb-4 flex items-center gap-2">
          <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10 2a8 8 0 108 8 8 8 0 00-8-8zm1 12H9v-2h2zm0-4H9V6h2z"/>
          </svg>
          Supprimer mon compte
        </h2>

        <DeleteUserForm class="max-w-xl" />
      </div>

    </div>
  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue'
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue'
import DeleteUserForm from './Partials/DeleteUserForm.vue'

defineProps({
  mustVerifyEmail: Boolean,
  status: String,
  authUser: Object,
  notifications: Array
})
</script>

<style>
/* Optionnel : effets hover supplémentaires pour le glow */
.group:hover {
  transition: all 0.3s ease;
}
</style>
