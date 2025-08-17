<script setup lang="ts">
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';

const form = useForm({
  email: '',
  password: '',
  remember: false,
});

const submit = () => {
  form.post(route('login'), {
    onFinish: () => form.reset('password'),
  });
};
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-blue-400">
    <div class="bg-blue-400 p-8 w-full max-w-md text-center">
      <h2 class="text-white text-2xl font-bold mb-8">LOAN MANAGEMENT SYSTEM</h2>

      <form @submit.prevent="submit" class="space-y-6">
        <div class="flex items-center justify-center space-x-4">
          <label for="name" class="text-black font-medium">EMAIL</label>
          <input
            id="name"
            type="text"
            v-model="form.email"
            required
            class="w-60 px-3 py-2 border border-green-400 text-center"
            placeholder="manager@gmail.com"
          />
        </div>

        <div class="flex items-center justify-center space-x-4">
          <label for="password" class="text-black font-medium">PASSWORD</label>
          <input
            id="password"
            type="password"
            v-model="form.password"
            required
            class="w-60 px-3 py-2 border border-green-400 text-center"
            placeholder="#mgr2015"
          />
        </div>

        <div class="flex justify-center">
          <button
            type="submit"
            class="px-8 py-2 bg-gray-300 text-black font-semibold shadow"
            :disabled="form.processing"
          >
            LOGIN
          </button>
        </div>
      </form>
    </div>
  </div>
</template>
