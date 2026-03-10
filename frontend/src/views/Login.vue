<template>
  <section class="login-page min-h-[60vh] flex flex-col items-center justify-center py-8 px-6 bg-gradient-to-br from-indigo-100 via-slate-100 to-slate-200">
    <div class="w-full max-w-[400px] bg-card rounded-radius shadow-card-md p-8">
      <h1 class="text-2xl font-bold text-center mb-1 text-text">Client Portal</h1>
      <p class="text-center text-text-muted mb-6 text-[0.95rem]">Sign in to continue</p>
      <form class="my-4" @submit.prevent="submit">
        <label class="block mt-4 font-medium text-sm text-text">
          Email
          <input
            v-model="email"
            type="email"
            autocomplete="email"
            required
            class="block w-full mt-1.5 px-2.5 py-2 border border-border rounded-radius-sm font-inherit text-[0.95rem] focus:outline-none focus:border-primary focus:ring-[3px] focus:ring-primary/15"
          />
        </label>
        <label class="block mt-4 font-medium text-sm text-text">
          Password
          <input
            v-model="password"
            type="password"
            autocomplete="current-password"
            required
            class="block w-full mt-1.5 px-2.5 py-2 border border-border rounded-radius-sm font-inherit text-[0.95rem] focus:outline-none focus:border-primary focus:ring-[3px] focus:ring-primary/15"
          />
        </label>
        <button
          type="submit"
          class="w-full mt-5 py-2.5 rounded-radius-sm border border-primary bg-primary text-white font-medium cursor-pointer transition-colors hover:bg-primary-hover disabled:opacity-60 disabled:cursor-not-allowed"
          :disabled="loading"
        >
          Sign in
        </button>
        <p v-if="error" class="text-danger text-sm mt-2">{{ error }}</p>
      </form>
      <p class="mt-6 text-sm text-text-muted text-center max-w-[400px]">
        Demo: manager@example.com / client@example.com — password: <code class="bg-page px-1.5 py-0.5 rounded-radius-sm text-[0.85rem]">password</code>
      </p>
    </div>
  </section>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { useAuth } from '../composables/useAuth';
import { useNotifications } from '../composables/useNotifications';

const router = useRouter();
const route = useRoute();
const { login } = useAuth();
const { notify } = useNotifications();
const email = ref('manager@example.com');
const password = ref('password');
const loading = ref(false);
const error = ref('');

async function submit() {
  error.value = '';
  loading.value = true;
  try {
    await login(email.value, password.value);
    notify({ type: 'success', message: 'Signed in successfully.' });
    router.push(route.query.redirect || '/');
  } catch (e) {
    error.value = e.message || 'Login failed';
    notify({ type: 'error', message: error.value });
  } finally {
    loading.value = false;
  }
}
</script>
