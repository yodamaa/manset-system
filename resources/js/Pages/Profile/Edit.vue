<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import FormCard from '@/Components/App/FormCard.vue';
import FormActions from '@/Components/App/FormActions.vue';
import FlashSnackbar from '@/Components/App/FlashSnackbar.vue';

const props = defineProps({ user: Object });

const form = useForm({
    name: props.user.name,
    email: props.user.email,
    avatar: props.user.avatar,
});

const submit = () => {
    form.patch(route('profile.update'), { preserveState: true, preserveScroll: true });
};
</script>

<template>
  <MaterioLayout>
    <Head title="Profil" />
    <PageHeader title="Profil Saya" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form @submit.prevent="submit">
          <FormCard title="Informasi Profil">
            <VRow>
              <VCol cols="12">
                <VTextField v-model="form.name" label="Nama Lengkap" required :error-messages="form.errors.name" />
              </VCol>
              <VCol cols="12">
                <VTextField v-model="form.email" label="Email" type="email" required :error-messages="form.errors.email" />
              </VCol>
            </VRow>
          </FormCard>

          <FormActions cancel-href="/dashboard" :processing="form.processing" />
        </form>
      </div>
    </div>
  </MaterioLayout>
</template>
