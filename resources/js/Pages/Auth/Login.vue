<script setup>
import { Lock, Mail, LogIn } from 'lucide-vue-next'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    canResetPassword: { type: Boolean, default: true }, // active le lien par défaut
    status: String
})

const form = useForm({
    email: '',
    password: '',
    remember: false
})

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password')
    })
}
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-100 via-white to-green-100 relative overflow-hidden">

    <!-- Floating gradient shapes -->
    <div class="absolute -top-16 -left-16 w-44 h-44 bg-indigo-300 rounded-full opacity-30 animate-pulse"></div>
    <div class="absolute -bottom-20 -right-16 w-52 h-52 bg-green-300 rounded-full opacity-30 animate-pulse"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-purple-300 rounded-full opacity-10 animate-pulse"></div>

    <!-- Login Card -->
    <div class="w-full max-w-md z-10 relative">
      <div class="bg-white/90 backdrop-blur-md shadow-2xl rounded-3xl border border-gray-200 hover:shadow-3xl transition p-10 overflow-hidden">
        
        <!-- Logo + App Name -->
        <div class="flex flex-col items-center mb-6">
          <img src="/logo-techsys.png" alt="Logo" class="h-20 w-20 rounded-full shadow-lg border border-gray-300 hover:scale-110 transition-all"/>
          <h1 class="mt-4 text-3xl sm:text-4xl font-extrabold text-gray-800 tracking-tight text-center">
            <span class="text-indigo-600">Work</span>Flow
          </h1>
        </div>

        <!-- Status message -->
        <div v-if="status" class="text-green-600 text-center font-medium mb-4">
          {{ status }}
        </div>

        <form @submit.prevent="submit" class="space-y-6">

          <!-- Email -->
          <div class="relative">
            <Mail class="absolute top-3 left-3 w-5 h-5 text-indigo-400" />
            <input
              type="email"
              placeholder="Email"
              v-model="form.email"
              required
              autofocus
              class="pl-12 pr-3 py-3 w-full rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:outline-none shadow-sm hover:shadow-md transition"
            />
            <p v-if="form.errors.email" class="text-red-500 text-sm mt-1">{{ form.errors.email }}</p>
          </div>

          <!-- Password -->
          <div class="relative">
            <Lock class="absolute top-3 left-3 w-5 h-5 text-green-400" />
            <input
              type="password"
              placeholder="Mot de passe"
              v-model="form.password"
              required
              class="pl-12 pr-3 py-3 w-full rounded-xl border border-gray-300 focus:ring-2 focus:ring-green-500 focus:outline-none shadow-sm hover:shadow-md transition"
            />
            <p v-if="form.errors.password" class="text-red-500 text-sm mt-1">{{ form.errors.password }}</p>
          </div>

          <!-- Remember Me -->
          <div class="flex items-center gap-2">
            <input type="checkbox" v-model="form.remember"
                   class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
            <label class="text-gray-600 text-sm">Se souvenir de moi</label>
          </div>

          <!-- Submit + Forgot Password -->
          <div class="flex flex-col sm:flex-row sm:justify-between items-center gap-3 mt-6">
            <!-- Bouton centré responsive -->
            <button
            type="submit"
            class="flex items-center justify-center gap-2 w-full sm:w-auto 
            bg-gradient-to-r from-indigo-500 to-indigo-600 text-white px-6 py-3 rounded-xl shadow-lg hover:shadow-2xl hover:from-indigo-600 hover:to-indigo-700 transition font-semibold"
            >
              <LogIn class="w-5 h-5" /> Connexion
            </button>

            <!-- Lien Mot de passe oublié -->
            <a
              v-if="canResetPassword"
              :href="route('password.request')"
              class="text-sm text-gray-500 hover:text-gray-700 transition mt-2 sm:mt-0"
            >
              Mot de passe oublié ?
            </a>
          </div>

        </form>
      </div>
    </div>

  </div>
</template>

<style>
.animate-pulse {
  animation: pulse 4s ease-in-out infinite;
}
</style>