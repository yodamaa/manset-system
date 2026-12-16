<script setup>
import { defineProps } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import MaterioLayout from '@/Layouts/MaterioLayout.vue';
import PageHeader from '@/components/App/PageHeader.vue';
import FormCard from '@/components/App/FormCard.vue';
import FormActions from '@/components/App/FormActions.vue';
import FlashSnackbar from '@/components/App/FlashSnackbar.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({ asset: Object });

const form = useForm({
    name: props.asset.name,
    category_id: props.asset.category_id,
    location_id: props.asset.location_id,
    department_id: props.asset.department_id,
    brand_manufacturer: props.asset.brand_manufacturer,
    model_type: props.asset.model_type,
    serial_number: props.asset.serial_number,
    purchase_date: props.asset.purchase_date,
    purchase_price: props.asset.purchase_price,
    supplier: props.asset.supplier,
    warranty_period: props.asset.warranty_period,
    warranty_expiry_date: props.asset.warranty_expiry_date,
    condition: props.asset.condition || 'new',
    status: props.asset.status || 'available',
    photos: props.asset.photos || [],
    attachments: props.asset.attachments || [],
});
</script>

<template>
  <MaterioLayout>
    <Head :title="`Ubah Aset: ${asset.asset_code}`" />
    <PageHeader title="Ubah Aset" :actions="[
      { label: 'Batal', to: route('assets.index'), variant: 'tonal' }
    ]" />
    <FlashSnackbar />

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <FormCard title="Informasi Dasar">
          <VRow>
            <VCol cols="12" sm="6">
              <VTextField v-model="form.name" label="Nama Aset *" type="text" required />
            </VCol>
            <VCol cols="12" sm="6">
              <VSelect :items="categories" item-label="name" item-value="id" label="Kategori" />
            </VCol>
          </VRow>
          <VRow>
            <VCol cols="12" sm="6">
              <VSelect :items="locations" item-label="name" item-value="id" label="Lokasi" />
            </VCol>
            <VCol cols="12" sm="6">
              <VSelect :items="departments" item-label="name" item-value="id" label="Departemen" />
            </VCol>
          </VRow>
          <VRow>
            <VCol cols="12">
              <VTextField v-model="form.serial_number" label="Serial Number" />
            </VCol>
          </VRow>
        </FormCard>

        <FormCard title="Detail">
          <VRow>
            <VCol cols="12" sm="6">
              <VTextField v-model="form.brand_manufacturer" label="Brand Manufacturer" />
            </VCol>
            <VCol cols="12" sm="6">
              <VTextField v-model="form.model_type" label="Model Type" />
            </VCol>
          </VRow>
          <VRow>
            <VCol cols="12">
              <VTextField v-model="form.purchase_date" label="Purchase Date" type="date" />
            </VCol>
            <VCol cols="12">
              <VTextField v-model="form.purchase_price" label="Purchase Price" />
            </VCol>
          </VRow>
          <VRow>
            <VCol cols="12">
              <VTextField v-model="form.supplier" label="Supplier" />
            </VCol>
          </VRow>
          <VRow>
            <VCol cols="12">
              <VSelect :items="[{ label: '1 tahun', value: '1' }, { label: '2 tahun', value: '2' }]" item-label="label" item-value="value" label="Warranty Period" />
            </VCol>
            <VCol cols="12">
              <VTextField v-model="form.warranty_expiry_date" label="Warranty Expiry Date" type="date" />
            </VCol>
          </VRow>
        </FormCard>

        <FormCard title="Kondisi & Status">
          <VRow>
            <VCol cols="12">
              <VSelect v-model="form.condition" :items="[{ label: 'New', value: 'new' }, { label: 'Good', value: 'good' }, { label: 'Fair', value: 'fair' }, { label: 'Poor', value: 'poor' }, { label: 'Damaged', value: 'damaged' }]" item-label="label" item-value="value" />
            </VCol>
            <VCol cols="12">
              <VSelect v-model="form.status" :items="[{ label: 'Available', value: 'available' }, { label: 'Assigned', value: 'assigned' }, { label: 'Under Maintenance', value: 'under_maintenance' }, { label: 'Retired', value: 'retired' }]" item-label="label" item-value="value" />
            </VCol>
          </VRow>
        </FormCard>

        <FormActions :cancel-href="route('assets.index')" :processing="false" @submit="form.patch(route('assets.update', props.asset.id), { preserveState: true, preserveScroll: true })">
          <template #actions>
            <VBtn type="submit" :loading="false">Perbarui</VBtn>
            <Link :href="cancelHref" class="text-slate-600 hover underline">Batal</Link>
          </template>
        </FormActions>
      </div>
    </div>
  </MaterioLayout>
</template>