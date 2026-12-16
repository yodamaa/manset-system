<script setup>
import { Head, useForm } from '@inertiajs/vue3';

defineProps({
    status: { type: String },
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('verification.verify'), {
        onFinish: () => alert('Email berhasil diverifikasi.'),
    });
};
</script>

<template>
  <AuthLayout>
    <Head title="Verifikasi Email" />
    <form @submit.prevent="submit">
      <VTextField v-model="form.email" label="Email" type="email" required />
      <VBtn type="submit" block :loading="form.processing">Verifikasi</VBtn>
    </form>
  </AuthLayout>
</template>
