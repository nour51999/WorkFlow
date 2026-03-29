<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineProps({
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
  <GuestLayout>
    <Head title="Forgot Password" />

   

      <!-- Forgot Password Card -->
      <div class="w-full max-w-md bg-white shadow-lg rounded-2xl border border-gray-200 p-8">
        
        <!-- Title -->
        <h1 class="text-2xl font-bold text-center text-gray-800 mb-4">
          Forgot Password
        </h1>
        <p class="text-sm text-gray-600 text-center mb-6">
          Enter your email and we’ll send a password reset link.
        </p>

        <!-- Status message -->
        <div v-if="status" class="mb-4 font-medium text-sm text-green-600 text-center">
          {{ status }}
        </div>

        <!-- Form -->
        <form @submit.prevent="submit" class="space-y-4">

          <!-- Email Input -->
          <div class="relative">
            <Mail class="absolute top-3 left-3 w-5 h-5 text-indigo-400" />
            <TextInput
              id="email"
              type="email"
              placeholder="Email"
              v-model="form.email"
              required
              autofocus
              class="pl-12 pr-3 py-3 w-full rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:outline-none shadow-sm hover:shadow-md transition"
            />
            <InputError class="mt-2" :message="form.errors.email" />
          </div>

          <!-- Submit Button -->
          <div class="flex justify-center mt-4">
            <PrimaryButton
              :class="['flex items-center justify-center gap-2 w-full sm:w-auto bg-gradient-to-r from-indigo-500 to-indigo-600 text-white px-6 py-3 rounded-xl shadow-lg hover:shadow-2xl transition font-semibold', { 'opacity-25': form.processing }]"
              :disabled="form.processing"
            >
              Email Password Reset Link
            </PrimaryButton>
          </div>

        </form>
      </div>
   
  </GuestLayout>
</template>
