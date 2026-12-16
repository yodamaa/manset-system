<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/components/App/PageHeader.vue';
import FormCard from '@/components/App/FormCard.vue';
import FormActions from '@/components/App/FormActions.vue';
import FlashSnackbar from '@/components/App/FlashSnackbar.vue';
import { useForm } from '@inertiajs/vue3';

const page = usePage();
const locations = page.props.locations ?? [];
const users = page.props.users ?? [];

const form = useForm({
    code: '',
    name: '',
    location_id: null,
    head_id: null,
    description: '',
});
</script>

<template>
  <MaterioLayout>
    <Head title="Tambah Departemen" />
    <PageHeader title="Tambah Departemen" :actions="[
      { label: 'Batal', to: route('departments.index'), variant: 'tonal' }
    ]" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <FormCard title="Informasi Departemen">
          <VRow>
            <VCol cols="12">
              <VTextField v-model="form.code" label="Kode Departemen *" required />
            </VCol>
            <VCol cols="12">
              <VTextField v-model="form.name" label="Nama Departemen *" required />
            </VCol>
            <VCol cols="12">
              <VSelect v-model="form.location_id" :items="locations" item-label="name" item-value="id" label="Lokasi" clearable />
            </VCol>
            <VCol cols="12">
              <VSelect v-model="form.head_id" :items="users" item-label="name" item-value="id" label="Kepala Departemen" clearable />
            </VCol>
            <VCol cols="12">
              <VTextarea v-model="form.description" label="Deskripsi" />
            </VCol>
          </VRow>
        </FormCard>

        <FormActions :cancel-href="route('departments.index')" @submit="form.post(route('departments.store'))">
          <template #actions>
            <VBtn type="submit">Simpan</VBtn>
          </template>
        </FormActions>
      </div>
    </div>
  </MaterioLayout>
</template>
