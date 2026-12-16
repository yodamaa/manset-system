<script setup>
import { Head, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: { type: Boolean },
    status: { type: String },
});

const form = useForm({
    token: route().current.query.token,
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('password.update'), {
        onFinish: () => alert('Password berhasil diubah. Silakan login kembali.'),
    });
};
</script>

<template>
  <AuthLayout>
    <Head title="Reset Password" />
    <form @submit.prevent="submit">
      <VTextField v-model="form.email" label="Email" type="email" required />
      <VTextField v-model="form.password" label="Password" type="password" required />
      <VTextField v-model="form.password_confirmation" label="Konfirmasi Password" required />
      <VBtn type="submit" block :loading="form.processing">Perbarui Password</VBtn>
    </form>
  </AuthLayout>
</template>
