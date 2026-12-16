<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/components/App/PageHeader.vue';
import FormCard from '@/components/App/FormCard.vue';
import FormActions from '@/components/App/FormActions.vue';
import FlashSnackbar from '@/components/App/FlashSnackbar.vue';

const page = usePage();
const assets = page.props.assets ?? [];
const locations = page.props.locations ?? [];

const form = useForm({
    asset_id: '',
    from_location_id: null,
    to_location_id: null,
    from_department_id: null,
    to_department_id: null,
    transfer_date: '',
    transfer_reason: '',
    transfer_document: null,
});
</script>

<template>
  <MaterioLayout>
    <Head title="Transfer Aset Baru" />
    <PageHeader title="Transfer Aset Baru" :actions="[
      { label: 'Batal', to: route('asset-transfers.index'), variant: 'tonal' }
    ]" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200 p-6">
          <FormCard title="Detail Transfer">
            <VRow>
              <VCol cols="12">
                <VSelect :items="assets" item-label="name" item-value="id" label="Aset" required />
              </VCol>
              <VCol cols="12">
                <VSelect :items="locations" item-label="name" item-value="id" label="Lokasi Dari" required />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12">
                <VSelect :items="locations" item-label="name" item-value="id" label="Lokasi Ke" required />
              </VCol>
              <VCol cols="12">
                <VSelect :items="[{ label: 'Departemen A', value: '1' }, { label: 'Departemen B', value: '2' }]" item-label="label" item-value="value" label="Departemen Ke" />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12">
                <VTextField v-model="form.transfer_date" label="Tanggal Transfer" type="date" required />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12">
                <VTextarea v-model="form.transfer_reason" label="Alasan Transfer" />
              </VCol>
            </VRow>
          </FormCard>

          <FormActions :cancel-href="route('asset-transfers.index')" @submit="form.post(route('asset-transfers.store'))">
            <template #actions>
              <VBtn type="submit">Simpan</VBtn>
            </template>
          </FormActions>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>
