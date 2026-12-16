<script setup>
import { Head, useForm } from '@inertiajs/vue3';

defineProps({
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
    <Head title="Register" />
    <form @submit.prevent="submit">
      <VTextField v-model="form.name" label="Nama Lengkap" required />
      <VTextField v-model="form.email" label="Email" type="email" required />
      <VTextField v-model="form.password" label="Password" type="password" required />
      <VTextField v-model="form.password_confirmation" label="Konfirmasi Password" required />
      <VBtn type="submit" block :loading="form.processing">Daftar</VBtn>
    </form>
  </AuthLayout>
</template>
