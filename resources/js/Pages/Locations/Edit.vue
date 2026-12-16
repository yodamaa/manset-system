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

const props = defineProps({ location: Object });
const page = usePage();
const locations = page.props.locations ?? [];

const form = useForm({
    code: props.location.code,
    name: props.location.name,
    parent_id: props.location.parent_id,
    description: props.location.description,
});
</script>

<template>
  <MaterioLayout>
    <Head :title="`Ubah Lokasi: ${location.name}`" />
    <PageHeader title="Ubah Lokasi" :actions="[
      { label: 'Batal', to: route('locations.index'), variant: 'tonal' }
    ]" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <FormCard title="Informasi Lokasi">
          <VRow>
            <VCol cols="12">
              <VTextField v-model="form.code" label="Kode Lokasi *" required />
            </VCol>
            <VCol cols="12">
              <VTextField v-model="form.name" label="Nama Lokasi *" required />
            </VCol>
            <VCol cols="12">
              <VSelect v-model="form.parent_id" :items="locations" item-label="name" item-value="id" label="Parent Lokasi" clearable />
            </VCol>
            <VCol cols="12">
              <VTextarea v-model="form.description" label="Deskripsi" />
            </VCol>
          </VRow>
        </FormCard>

        <FormActions :cancel-href="route('locations.index')" @submit="form.patch(route('locations.update', location.id))">
          <template #actions>
            <VBtn type="submit">Perbarui</VBtn>
          </template>
        </FormActions>
      </div>
    </div>
  </MaterioLayout>
</template>
