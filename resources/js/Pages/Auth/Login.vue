<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthLayout from '@/Layouts/AuthLayout.vue';

const props = defineProps({
    canResetPassword: { type: Boolean },
    status: { type: String },
});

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
  <AuthLayout>
    <Head title="Log in" />
    <form @submit.prevent="submit">
      <VTextField v-model="form.email" label="Email" type="email" required autofocus />
      <VTextField v-model="form.password" label="Password" type="password" required class="mt-4" />
      <div class="d-flex justify-space-between mt-4">
        <VCheckbox v-model="form.remember" label="Remember me" />
        <Link v-if="canResetPassword" :href="route('password.request')">Forgot password?</Link>
      </div>
      <VBtn type="submit" block class="mt-4" :loading="form.processing">Log in</VBtn>
    </form>
  </AuthLayout>
</template>
