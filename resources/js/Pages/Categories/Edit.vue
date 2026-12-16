<script setup>
import { defineProps } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/components/App/PageHeader.vue';
import FormCard from '@/components/App/FormCard.vue';
import FormActions from '@/components/App/FormActions.vue';
import FlashSnackbar from '@/components/App/FlashSnackbar.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({ category: Object });

const form = useForm({
    code: props.category.code,
    name: props.category.name,
    depreciation_rate: props.category.depreciation_rate,
    description: props.category.description,
});
</script>

<template>
  <MaterioLayout>
    <Head :title="`Ubah Kategori: ${category.name}`" />
    <PageHeader title="Ubah Kategori" :actions="[
      { label: 'Batal', to: route('categories.index'), variant: 'tonal' }
    ]" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <FormCard title="Informasi Kategori">
          <VRow>
            <VCol cols="12">
              <VTextField v-model="form.code" label="Kode Kategori *" required />
            </VCol>
            <VCol cols="12">
              <VTextField v-model="form.name" label="Nama Kategori *" required />
            </VCol>
            <VCol cols="12">
              <VTextField v-model="form.depreciation_rate" label="Depresiasi (%)" type="number" />
            </VCol>
            <VCol cols="12">
              <VTextarea v-model="form.description" label="Deskripsi" />
            </VCol>
          </VRow>
        </FormCard>

        <FormActions :cancel-href="route('categories.index')" @submit="form.patch(route('categories.update', category.id))">
          <template #actions>
            <VBtn type="submit">Perbarui</VBtn>
          </template>
        </FormActions>
      </div>
    </div>
  </MaterioLayout>
</template>
