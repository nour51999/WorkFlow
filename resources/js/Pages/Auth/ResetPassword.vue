<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    email: {
        type: String,
        required: true,
    },
    token: {
        type: String,
        required: true,
    },
});

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('password.store'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
  <GuestLayout>
    <Head title="Reset Password" />

    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-100 via-white to-green-100 relative overflow-hidden">

      <!-- Floating gradient shapes -->
      <div class="absolute -top-16 -left-16 w-44 h-44 bg-indigo-300 rounded-full opacity-30 animate-pulse"></div>
      <div class="absolute -bottom-20 -right-16 w-52 h-52 bg-green-300 rounded-full opacity-30 animate-pulse"></div>
      <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-purple-300 rounded-full opacity-10 animate-pulse"></div>

      <!-- Reset Password Card -->
      <div class="w-full max-w-md z-10 relative">
        <div class="bg-white/90 backdrop-blur-md shadow-2xl rounded-3xl border border-gray-200 hover:shadow-3xl transition p-10 overflow-hidden">

          <!-- Logo -->
          <div class="flex flex-col items-center mb-6">
            <img src="/logo-techsys.png" alt="Logo" class="h-20 w-20 rounded-full shadow-lg border border-gray-300 hover:scale-110 transition-all"/>
            <h1 class="mt-4 text-3xl sm:text-4xl font-extrabold text-gray-800 tracking-tight text-center">
              <span class="text-indigo-600">Work</span>Flow
            </h1>
          </div>

          <!-- Form -->
          <form @submit.prevent="submit" class="space-y-6">

            <!-- Email -->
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

            <!-- Password -->
            <div class="relative">
              <Lock class="absolute top-3 left-3 w-5 h-5 text-green-400" />
              <TextInput
                id="password"
                type="password"
                placeholder="Password"
                v-model="form.password"
                required
                class="pl-12 pr-3 py-3 w-full rounded-xl border border-gray-300 focus:ring-2 focus:ring-green-500 focus:outline-none shadow-sm hover:shadow-md transition"
              />
              <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <!-- Password Confirmation -->
            <div class="relative">
              <Lock class="absolute top-3 left-3 w-5 h-5 text-green-400" />
              <TextInput
                id="password_confirmation"
                type="password"
                placeholder="Confirm Password"
                v-model="form.password_confirmation"
                required
                class="pl-12 pr-3 py-3 w-full rounded-xl border border-gray-300 focus:ring-2 focus:ring-green-500 focus:outline-none shadow-sm hover:shadow-md transition"
              />
              <InputError class="mt-2" :message="form.errors.password_confirmation" />
            </div>

            <!-- Submit Button -->
            <div class="flex justify-center mt-6">
              <PrimaryButton
                :class="['flex items-center justify-center gap-2 w-full sm:w-auto bg-gradient-to-r from-indigo-500 to-indigo-600 text-white px-6 py-3 rounded-xl shadow-lg hover:shadow-2xl hover:from-indigo-600 hover:to-indigo-700 transition font-semibold', { 'opacity-25': form.processing }]"
                :disabled="form.processing"
              >
                Reset Password
              </PrimaryButton>
            </div>

          </form>

        </div>
      </div>

    </div>
  </GuestLayout>
</template>