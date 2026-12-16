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
const requests = page.props.requests ?? [];
const vendors = page.props.vendors ?? [];

const form = useForm({
    po_number: '',
    procurement_request_id: null,
    vendor_id: null,
    total_amount: 0,
    status: 'pending',
});
</script>

<template>
  <MaterioLayout>
    <Head title="Buat PO" />
    <PageHeader title="Buat Purchase Order" :actions="[
      { label: 'Batal', to: route('orders.index'), variant: 'tonal' }
    ]" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200 p-6">
          <FormCard title="Detail PO">
            <VRow>
              <VCol cols="12">
                <VTextField v-model="form.po_number" label="PO Number *" required />
              </VCol>
              <VCol cols="12">
                <VSelect :items="requests" item-label="request_number" item-value="id" label="Request" required />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12">
                <VSelect :items="vendors" item-label="name" item-value="id" label="Vendor" required />
              </VCol>
              <VCol cols="12">
                <VTextField v-model="form.total_amount" label="Total Amount" type="number" />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12">
                <VSelect v-model="form.status" :items="[{ label: 'Pending', value: 'pending' }, { label: 'Completed', value: 'completed' }]" item-label="label" item-value="value" label="Status" />
              </VCol>
            </VRow>
          </FormCard>

          <FormActions :cancel-href="route('orders.index')" @submit="form.post(route('orders.store'))">
            <template #actions>
              <VBtn type="submit">Simpan</VBtn>
            </template>
          </FormActions>
        </div>
      </div>
    </div>
  </MaterioLayout>
</template>
