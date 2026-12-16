<script setup>
import { Head, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: { type: Boolean },
    status: { type: String },
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'), {
        onFinish: () => alert('Link reset password telah dikirim ke email Anda'),
    });
};
</script>

<template>
  <AuthLayout>
    <Head title="Lupa Password" />
    <form @submit.prevent="submit">
      <VTextField v-model="form.email" label="Email" type="email" required />
      <VBtn type="submit" block :loading="form.processing">Kirim Link Reset</VBtn>
    </form>
  </AuthLayout>
</template>
