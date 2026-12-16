<script setup>
import { Head, useForm } from '@inertiajs/vue3';

defineProps({
    status: { type: String },
});

const form = useForm({
    token: route().current.query.token,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('password.confirm'), {
        onFinish: () => alert('Password berhasil diatur. Silakan login kembali.'),
    });
};
</script>

<template>
  <AuthLayout>
    <Head title="Konfirmasi Password" />
    <form @submit.prevent="submit">
      <VTextField v-model="form.password" label="Password" type="password" required />
      <VTextField v-model="form.password_confirmation" label="Konfirmasi Password" type="password" required />
      <VBtn type="submit" block :loading="form.processing">Konfirmasi</VBtn>
    </form>
  </AuthLayout>
</template>
