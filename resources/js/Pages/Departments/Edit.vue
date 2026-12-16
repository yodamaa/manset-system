<script setup>
import { defineProps } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/components/App/PageHeader.vue';
import FormCard from '@/components/App/FormCard.vue';
import FormActions from '@/components/App/FormActions.vue';
import FlashSnackbar from '@/components/App/FlashSnackbar.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({ department: Object });
const page = usePage();
const locations = page.props.locations ?? [];
const users = page.props.users ?? [];

const form = useForm({
    code: props.department.code,
    name: props.department.name,
    location_id: props.department.location_id,
    head_id: props.department.head_id,
    description: props.department.description,
});
</script>

<template>
  <MaterioLayout>
    <Head :title="`Ubah Departemen: ${department.name}`" />
    <PageHeader title="Ubah Departemen" :actions="[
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

        <FormActions :cancel-href="route('departments.index')" @submit="form.patch(route('departments.update', department.id))">
          <template #actions>
            <VBtn type="submit">Perbarui</VBtn>
          </template>
        </FormActions>
      </div>
    </div>
  </MaterioLayout>
</template>
