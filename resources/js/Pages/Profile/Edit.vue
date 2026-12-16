<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';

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
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200 p-6">
          <FormCard title="Informasi Profil">
            <VRow>
              <VCol cols="12">
                <VTextField v-model="form.name" label="Nama Lengkap" required />
              </VCol>
              <VCol cols="12">
                <VTextField v-model="form.email" label="Email" type="email" required />
              </VCol>
            </VRow>
          </FormCard>

          <FormActions :cancel-href="route('profile.index')" @submit="form.patch(route('profile.update'), { preserveState: true, preserveScroll: true })">
            <template #actions>
              <VBtn type="submit">Perbarui</VBtn>
              <Link :href="cancelHref" class="text-slate-600 hover underline">Batal</Link>
            </template>
          </FormActions>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>
