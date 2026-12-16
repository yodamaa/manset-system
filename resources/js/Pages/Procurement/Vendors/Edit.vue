<script setup>
import { defineProps } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/components/App/PageHeader.vue';
import FormCard from '@/components/App/FormCard.vue';
import FormActions from '@/components/App/FormActions.vue';
import FlashSnackbar from '@/components/App/FlashSnackbar.vue';

const props = defineProps({ vendor: Object });

const form = useForm({
    name: props.vendor.name,
    contact_person: props.vendor.contact_person,
    email: props.vendor.email,
    phone: props.vendor.phone,
    address: props.vendor.address,
    terms: props.vendor.terms,
    status: props.vendor.status,
});
</script>

<template>
  <MaterioLayout>
    <Head title="Ubah Vendor" />
    <PageHeader title="Ubah Vendor" :actions="[
      { label: 'Batal', to: route('vendors.index'), variant: 'tonal' }
    ]" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200 p-6">
          <FormCard title="Informasi Vendor">
            <VRow>
              <VCol cols="12">
                <VTextField v-model="form.name" label="Nama Vendor *" required />
              </VCol>
              <VCol cols="12">
                <VTextField v-model="form.contact_person" label="Kontak Person" />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12">
                <VTextField v-model="form.email" label="Email" type="email" />
              </VCol>
              <VCol cols="12">
                <VTextField v-model="form.phone" label="Telepon" />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12">
                <VTextarea v-model="form.address" label="Alamat" />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12">
                <VTextField v-model="form.terms" label="Terms" />
              </VCol>
              <VCol cols="12">
                <VSelect v-model="form.status" :items="[{ label: 'Active', value: 'active' }, { label: 'Inactive', value: 'inactive' }]" item-label="label" item-value="value" label="Status" />
              </VCol>
            </VRow>
          </FormCard>

          <FormActions :cancel-href="route('vendors.index')" @submit="form.patch(route('vendors.update', vendor.id))">
            <template #actions>
              <VBtn type="submit">Perbarui</VBtn>
            </template>
          </FormActions>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>
